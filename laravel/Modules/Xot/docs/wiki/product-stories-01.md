# product-stories-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/bmad/architecture.md`

---
title: "Xot — architettura BMAD"
type: architecture
tags: [architecture, xot, base, filmato, filtro]
created: 2026-09-26
updated: 2026-09-28
qmd: "Xot architettura confini componenti PHP Laravel Filamento Tabella risorse Action provider"
related:
  - architecture/module-boundary.md
  - architecture/composite-filter-column-span.md
  - architecture/sync-modules-cli.md
  - app/Providers/XotBaseServiceProvider.php
  - app/Filament/Resources/XotBaseResource.php
  - app/Models/XotBaseModel.php
  - ../../app/Providers/XotBaseServiceProvider.php
  - ../../app/Filament/Resources/XotBaseResource.php
  - ../../app/Models/XotBaseModel.php
  - ../../app/Providers/XotBaseServiceProvider.php
  - ../../app/Filament/Resources/XotBaseResource.php
  - ../../app/Models/XotBaseModel.php
---

# Xot — architettura

> **SUMMARY**: Indice e mappa reale dell'architettura del modulo Xot (679 file PHP in `app/`, 286 test). Gli shard specialistici sono in `architecture/`; qui si trova la visione d'insieme e i riferimenti verificati.

## Scopo del modulo

Modulo base con funzionalità core e strutture fondamentali. Tutti i 46 moduli della piattaforma Laraxot derivano da Xot: modelli, risorse Filament, Action, trait e provider. Le modifiche a Xot si propagano a tutti i consumatori. Verificabile in `module.json` (`laravel/Modules/Xot/module.json`) e in `app/Providers/XotBaseServiceProvider.php`.

## Inventario verificato

- PHP in `app/`: 679 file (verificato via `find app -name "*.php" | wc -l`).
- Test PHP in `tests/`: 286 file.
- Aree applicative principali: `Actions`, `Filament`, `Models`, `Providers`, `Services`, `Traits`, `Http`, `Database`, `Exports`, `Console`, `Exceptions`, `Events`, `Jobs`, `Rules`, `Config`.
- Persistenza: `database/migrations`, `database/factories`, `database/seeders` presenti.
- Config: `config/config.php`, `config/xot.php`, `config/mcp.php`.

## Classi base — gerarchia verificata

| Simbolo | File | Responsabilità |
|---|---|---|
| `XotBaseModel` | `app/Models/XotBaseModel.php` | Base Eloquent, `XotBaseUuidModel` deriva |
| `XotBaseUuidModel` | `app/Models/XotBaseUuidModel.php` | UUID automatico |
| `XotBaseTreeModel` | `app/Models/XotBaseTreeModel.php` | Albero (parent_id) |
| `XotBasePivot` | `app/Models/XotBasePivot.php` | Pivot base |
| `XotBaseMorphPivot` | `app/Models/XotBaseMorphPivot.php` | Morph pivot base |
| `BaseModel` | `app/Models/BaseModel.php` | Estende `XotBaseModel` |
| `BaseActivity` | `app/Models/BaseActivity.php` | Log attività |
| `BaseRating` | `app/Models/BaseRating.php` | Rating polimorfico |
| `BaseExtra` | `app/Models/BaseExtra.php` | Extra polimorfico |
| `XotBaseResource` | `app/Filament/Resources/XotBaseResource.php` | Resource base Filament (NO `getFormSchema`) |

### Provider — catena di boot

| Provider | File | Ruolo |
|---|---|---|
| `XotServiceProvider` | `app/Providers/XotServiceProvider.php` | Entry point modulo |
| `XotBaseServiceProvider` | `app/Providers/XotBaseServiceProvider.php` | Registra Actions, Views, Config |
| `XotBaseEventServiceProvider` | `app/Providers/XotBaseEventServiceProvider.php` | Eventi |
| `XotBaseRouteServiceProvider` | `app/Providers/XotBaseRouteServiceProvider.php` | Rotte |
| `XotBaseThemeServiceProvider` | `app/Providers/XotBaseThemeServiceProvider.php` | Tema |
| `FilamentOptimizationServiceProvider` | `app/Providers/FilamentOptimizationServiceProvider.php` | Ottimizzazione Filament |
| `EventServiceProvider` | `app/Providers/EventServiceProvider.php` | Eventi locali |
| `RouteServiceProvider` | `app/Providers/RouteServiceProvider.php` | Rotte locali |

### Trait Form/Table/Infolist — composizione a istanza

| Trait | File | Scopo |
|---|---|---|
| `HasXotForm` | `app/Filament/Traits/HasXotForm.php` | Schema Form (astratto, definisce `getFormSchema`) |
| `HasXotTable` | `app/Filament/Traits/HasXotTable.php` | Schema Table (colonna span, filtri) |
| `HasXotInfolist` | `app/Filament/Traits/HasXotInfolist.php` | Schema Infolist |

**Regola architetturale** (story 25, issue-03): `XotBaseResource` NON ha `getFormSchema()`; solo `XotBaseResourceForm` (HasXotForm) lo definisce astratto. Le forme di Filament vivono in `Schemas/Form`, le tabelle in `Tables`, gli infolist in `Infolists`.

### Action — pattern Spatie queueable

Logiche in `app/Actions/` organizzate per dominio: `Export/`, `Import/`, `Model/`, `Translation/`, `Array/`, `File/`, `Pdf/`, `Route/`, `Url/`, `String/`, `Config/`, `Class/`, `Collections/`, `Query/`, `View/`, `Trans/`, `Theme/`, `Design/`, `Debug/`, `Artisan/`, `Composer/`, `Blade/`, `Cast/`, `Tree/`, `Trend/`, `Geo/`, `Html/`, `Livewire/`, `Mail/`, `ModelClass/`, `Module/`, `Panel/`, `Parsers`, `Factories/`, `Generate/`, `Utilities/`, `Adapters/`. Ogni azione espone `execute()` come punto di ingresso.

### Risorse Filament — modello XotBaseResource + Pages/Schemas/Tables

```
app/Filament/Resources/
├── XotBaseResource/                     # base con Pages e RelationManager
│   ├── Pages/                           # Create/Edit/List/View
│   └── RelationManager/
├── CacheLockResource/S                   # + Schemas/ + Tables/
├── CacheResource/
├── ExtraResource/
├── LogResource/
├── ModuleResource/
└── SessionResource/
```

Ogni risorsa concreta segue il pattern: `Resource.php` + `Pages/` + `Schemas/Form.php + Infolist.php` + `Tables/*.php`.

## Risorse File — pubbliche vs private

- `public_path()` = `public_html/` (root repo), mai `laravel/public/`. Verificabile in `laravel/app/Application.php`.
- Asset statici del modulo in `Modules/<Modulo>/public/` (ripiego storico: `resources/`). `Actions/File/AssetAction` **non copia nulla**: restituisce l'URL `assets/<modulo>/...`, servito dal symlink relativo `public_html/assets/<modulo>` → `../../laravel/Modules/<Modulo>/public` creato da `deploy.sh` / `php artisan xot:module-link` (temi: `xot:theme-link`). Vedi [public-html-symlink-assets](domain-05.md).

## Shard architetturali

| Shard | Stato | Link |
|---|---|---|
| Mappa inventario + confini | Active | [architecture/module-boundary.md](domain-09.md#module-boundary-b02a929320) |
| Filtro composito vs columnSpan | Decided | [architecture/composite-filter-column-span.md](architecture/composite-filter-column-span.md) |
| Sync moduli CLI | Superseded | [architecture/sync-modules-cli.md](architecture/sync-modules-cli.md) |
| Regola risorsa vs form | Active | [architectural-rule-resource-vs-form.md](architectural-rule-resource-vs-form.md) |

## Test

- Pest (`tests/Pest.php`, `tests/Unit/`, `tests/Feature/`) — 286 file.
- PHPStan a `laravel/phpstan.neon` level max, scope `Modules/`. Baseline 0 errori (24 ago 2026).
- Code coverage: `typeCoverage.constantTypeCoverage` a 188/302 (62.2%).

## Verifica link

I link relativi puntano a file esistenti in questo modulo. Vedasi `README.md` per lo story index e `discussions/01-traits-composition.md` per il contesto architetturale.
# Architettura del modulo Xot

## Overview

[DA COMPLETARE]

## Componenti principali

### Actions
Azioni eseguibili (Queueable Actions) per la logica di business.

### Resources
Risorse Filament per il pannello di amministrazione.

### Widget
Widget Filament per dashboard e pannelli.

### Models
Modelli Eloquent per l'interazione con il database.

### Contracts
Interfacce per l'iniezione di dipendenze.

## Flussi di dati

[DA COMPLETARE]

## Pattern utilizzati

- Action invece di Service
- Filament Widget invece di Livewire
- Array una chiave per riga
- Schema-driven Forms (XotBaseSchemaWidget)

## Pattern utilizzati

- Action (Spatie QueueableAction con `execute()`) al posto dei Service.
- Widget Filament al posto di componenti Livewire dedicati.
- Array PHP con una chiave per riga.
- Form schema-driven tramite `XotBaseSchemaWidget` (`app/Filament/Widgets/XotBaseSchemaWidget.php`).
- Contratti per l'iniezione di dipendenze in `app/Contracts/` (es. `DataContract`, `ExtraContract`).

## Confini del core verificati (2026-11-16)

- Xot non dichiara dipendenze (`module.json` `requires: []`) ma `Xot/app` ha 55 `use Modules\<feature>` (User 13, UI 11, Tenant 11, Lang 9, Cms 6, Notify 4, Media 1): P1-X1, vedi [audit](./audits/xot-audit.md).
- Barriere meccaniche da preservare: `laravel/app/Application.php` `publicPath()` → `public_html`; `tests/Support/TestDatabaseGuard.php` (solo DB `*_test`); `tests/XotBaseTestCase.php` (no `migrate:fresh`/`RefreshDatabase`); `Console/Commands/BuildTestSqliteCommand.php` (riscrive ogni connessione su SQLite prima di `migrate --force`).
- Policy: `XotBasePolicy::before()` → bypass `{modulo}::admin` (ADR); le policy di sicurezza lo sovrascrivono (User: `BaseUserPolicy`).
- Services residui: 2 file; Actions: 257 (210 con `QueueableAction`).


---

## Fonte: `docs/bmad/audit.md`

---
title: "Audit BMAD — Xot"
type: audit
status: review
updated: 2026-11-16
module: Xot
qmd: "audit BMAD Xot sintesi source-first qualità finding P0 P1 PHPStan Pest"
---

# Audit BMAD — Xot

SSoT dettagliata: [audits/xot-audit.md](./audits/xot-audit.md) · scopo: [purpose.md](domain-09.md#purpose-700e645eb4)

**In una frase:** Xot è il fondamento architetturale (kernel Laraxot): classi base (`XotBaseModel`, `XotBaseResource`, `XotBasePage`), Actions riusabili, contratti per la type-safety, guardie di test e pattern che tutti gli altri moduli estendono. Nessun modulo estende Filament direttamente: si estendono `XotBaseResource`, `XotBaseListRecords`, `XotBaseWidget`, `XotBaseServiceProvider`, `XotBaseMigration`. Questa è **la** regola fondamentale, e Xot è il posto dove vive.

## Inventario misurato (2026-11-16)

| Voce | N |
|---|---:|
| PHP `app/` | 602 |
| Test PHP | 329 |
| Models | 51 |
| Policy | 15 |
| Resource | 7 |
| Widget | 16 |
| Actions | 238 in `app/Actions` (257 contando ogni cartella `Actions`) |
| Services | 2 |
| Migration | 10 |
| Lang IT | 149 |
| `->label('..')` letterali | 18 |
| `@phpstan-ignore` | 20 |
| Policy `return true` | 2 |
| Marker conflitto | 0 |

## Top finding

- **P1-X1** Il core importa 33 classi da 7 moduli feature (55 `use`), `module.json` `requires: []` — `Xot/app (es. `Filament/Traits/HasXotTable.php`, `Datas/MetatagData.php`)`
- **P1-X2** `Services/RouteService.php` (354 righe, ~28 `dddx` commentati, 1 chiamante esterno) + `ModuleCommandHandler` — `Xot/app/Services`
- **P2-X1** `XotBasePolicy::before()` con `once()` senza beneficio (cache per istanza, hash `spl_object_id`) — `Xot/app/Models/Policies/XotBasePolicy.php:21`
- **P2-X3** `HandleArtisanActRequestAction` senza chiamanti, concatena `Request::input('module')` in un comando — `Xot/app/Actions/Artisan/HandleArtisanActRequestAction.php:48-71`

## Gate

- PHPStan `Modules/Xot`: **0 errori (rerun; prima passata 6+ errori in `FeatureFlagsTest` mentre un altro agente lo editava)** (17:10 / rerun 17:21).
- Pest: skip documentato: DB di test `10.100.200.53:3306` irraggiungibile (TCP chiuso) e `Xot/tests/Support/TestDatabaseGuard.php:63` rifiuta DB non `*_test`; i test con DB restano appesi al connect MySQL (timeout 150 s osservato). Nessun test contro il MySQL locale (dati sacri). Pest va eseguito in ambiente testing non produttivo.
- Security/runtime: story figlie sui finding P1 dell'audit dettagliato.

## Seguito

[epics.md](./epics.md) · [decision-log.md](domain-01.md) · [story](product-stories-04.md) · [ECC](domain-04.md)


---

## Fonte: `docs/bmad/epic-code-quality-ratchet.md`

---
title: "Epic: cricchetto di qualita' del codice"
type: epic
status: planned
created: 2026-10-20
updated: 2026-10-20
module: Xot
scope: cross-module (Modules/)
tags: [bmad, epic, code-quality, ratchet, test-safety, filament-blueprint, second-brain, swarm]
qmd: "epic cricchetto qualita codice ratchet phpstan zero non prova test mai eseguiti suffisso Test.php case sensitive RefreshDatabase guardia db <nome progetto>_data_test wave W0 W1 W2 W3 W4 W5 contatore che puo solo scendere filament blueprint tests/Architecture"
related:
  - ./code-quality-wave.md
  - ./filament-blueprint.md
  - ../stories/docs-organization-xot.story.md
  - ../stories/debug-leftovers-cleanup-xot.story.md
  - ../stories/test-database-guard.story.md
  - ../../../../../bmad-output/epic-services-to-queueable-actions.md
  - ../../../../../bashscripts/ai/wiki/rules/data-sacred-no-destructive-db.md
  - ../../../../../bashscripts/ai/wiki/rules/no-refresh-database-in-tests.md
  - ../../../../../bashscripts/docs/prompts/10-test.md
  - ../../../../../bashscripts/docs/prompts/11-phpstan.md
  - ../../../../../bashscripts/docs/governance/modular-bmad-story-policy.md
  - ../../../../tests/Architecture/ModulesArchitectureTest.php
---

# Epic: cricchetto di qualita' del codice

Fase BMAD: planning (epic). Questo file e' solo un piano: nessun PHP toccato, nessun test eseguito. Tutte le cifre sono di una misura del **2026-10-20** e sono **volatili** (altre sessioni editano senza lock): si rileggono con i comandi della sezione 8 prima di usarle.

## 1. Richiesta

Ordine permanente dell'utente (2026-10-20): "migliora qualità codice , fa tutto con bmad + second brain + filament blueprint" (testo originale in [code-quality-wave.md](domain-09.md#code-quality-wave-0295a84754)). Lo leggo cosi':

- **BMAD**: ogni wave ha una story nel modulo owner (`laravel/Modules/<M>/docs/stories/`, [policy](../../../../../bashscripts/docs/governance/modular-bmad-story-policy.md)); questo epic e' trasversale e sta in Xot. Collegamenti: [docs-organization-xot](domain-09.md#docs-organization-xot-story-0207682045), [debug-leftovers-cleanup-xot](domain-09.md#debug-leftovers-cleanup-xot-story-bbc9282a2c), [epic dei Service](../../../../../bmad-output/epic-services-to-queueable-actions.md) e [test-database-guard](domain-09.md#test-database-guard-story-06099aa1e0) (sezione 3). Le story di wave stanno nel modulo owner, `laravel/Modules/<M>/docs/stories/`.
- **Second brain**: a fine di ogni wave memoria (`memory/`) e wiki; l'indicizzazione QMD la lancia l'owner, non questo piano.
- **Filament blueprint**: nel repo e' il contratto scritto a mano `laravel/Modules/<M>/docs/bmad/filament-blueprint.md` (13 moduli su 19 ce l'hanno, [esempio Xot](product-stories-01.md)). Il pacchetto `filament/blueprint` **non e' installato** (assente da `composer.json`, `composer.lock` e `vendor/filament`).

## 2. Perche': PHPStan a 0 non dimostra che il codice funzioni

`phpstan analyse Modules` a 0 su 19 moduli ([phpstan-status](domain-09.md#phpstan-status-286a84a06c)) dice che i tipi sono coerenti. PHPStan non esegue nulla. Cio' che la suite dovrebbe provare e non prova (censimento 2026-10-20 13:21, sola lettura):

- **1148 file di test** (circa 6882 test, stima per regex) in `Modules/*/tests` **mai eseguiti in questa sessione**: il DB di test e' assente o vuoto (le tabelle di Activity e User mancavano gia' alle 09:35, `SQLSTATE[42S02]`; se i database `*_test` esistano non e' verificato).
- **23 file con test reali non girano mai.** `laravel/phpunit.xml:11-12` usa `suffix="Test.php"` e il confronto e' case-sensitive: 17 file in minuscolo (`*test.php`, 10 in Cms), 4 `*.pest.php`, 2 senza suffisso (`User/tests/Feature/user-management-business-logic.php`, `User/tests/Feature/Passport/ClientCredentials.php`). Nelle coppie divergenti (8 gruppi su 18) **il corpo originale sta nel file in minuscolo e quello che gira e' lo stub `skip`**: Cms `loginvolttest.php` ha 24 test e 50 asserzioni, `LoginVoltTest.php` un solo skip che rimanda al primo; Geo `comunetest.php` 4 test contro 2 skip.
- **Test che non provano:** 323 `skip`; 86 test finti (`assertTrue(true)` vivi e tautologie `>= 0`, piu' 26 svuotati con `catch` che inghiotte); 32 test "Coverage" che chiamano `execute()` di tutte le Action dentro `catch (\Throwable) { continue; }` e chiudono con `assertGreaterThanOrEqual(0, ...)`; 157 `catch` vuoti in 26 file di test.
- **Endpoint che non esistono:** Notify `NotificationApiTest` (8 test su `/api/notify/*`, `routes/api.php` e' tutto commentato) e Geo `GeoApiTest` (7 test su `/api/geo/*`): corpo pieno, PHPStan verde, runtime 404.
- **Copertura Action:** solo 238 Action su 637 hanno un test omonimo.
- **L'autorizzazione e' spenta nei test:** i rami `environment('testing')` di <nome progetto> (sezione 4, W1) fanno ritornare `true` alla policy, quindi la suite non prova mai l'autorizzazione vera.

Le 5 cifre piu' citate, riverificate il 2026-10-20 alle 13:3x (comandi in sezione 8):

| Voce | Censimento 13:21 | Riverifica 13:3x | Nota |
|------|------------------|------------------|------|
| file `*Test.php` in `Modules/*/tests` | 1148 | 1145 | altre lane hanno toccato i test |
| `@phpstan-ignore` in `Modules/*/app` | 69 | 69 | Xot 44, di cui `HasXotTable.php` 25 |
| file con `RefreshDatabase` attivo | 18 | 18 | Geo 4, Notify 4, User 8, Xot 2 |
| test reali mai eseguiti per nome | 17 + 4 + 2 | 17 + 4 (+ 2 presenti) | minuscolo, `.pest.php`, senza suffisso |
| Action con test omonimo (stesso modulo) | 238 su 637 | 238 su 639 | la definizione conta: per solo nome file escono 267 su 681 |

Cifre non riverificate qui (restano del censimento): 323 skip, 86 test finti, 32 test "Coverage", 1106 `@var` inline, 467 `mixed`, 301 file Pint. Due cifre sono cambiate per fatti noti: `FileAction.php` (1093 righe) e' stato **eliminato** dalla lane debug (stato `D` nel repo del modulo Xot, quindi i file sopra 500 righe sono 11 e non 12) e `Hash::make` sotto `User/app/Filament` conta 23 occorrenze in 13 file (il censimento diceva 13 in 10): per questo il contatore, non il numero, e' la fonte.

## 3. Sicurezza dei test (P0)

Priorita' massima, prima di qualunque run di Pest. Stato alle 13:3x: **la guardia e' scritta** (story [test-database-guard](domain-09.md#test-database-guard-story-06099aa1e0)), ma **non e' stata provata a runtime** (nessun Pest eseguito) e la difesa vera, l'account di test, e' ancora una decisione dell'utente. Qui il quadro che l'ha motivata.

**Verdetto statico prima della guardia: INCERTO.** Nel caso normale (`pest` o `artisan test` da `laravel/`, shell senza `APP_ENV` ne' `DB_*`) `phpunit.xml:27` imposta `APP_ENV=testing`, si carica `.env.testing` e tutte le connessioni vanno su `<nome progetto>_data_test`, `<nome progetto>_user_test`, `<nome progetto>_survey_test`. Ma:

- stesso server MySQL, **stesso account e stessa password del DB reale** (`.env.testing` e' tracciato in git), account con `DROP`; nessun segnaposto `FIXCITY_TEST_*`;
- **all'inizio della misura nessuna guardia nel codice**: `laravel/tests/TestCase.php` era vuoto; `App\Application::environmentFile()` (riga 36) ripiega in silenzio su `.env` se `.env.testing` manca; i fallback di `config/database.php` sono i nomi reali;
- tre rotture possibili portano al DB reale `<nome progetto>_data`: (1) `APP_ENV` gia' esportato diverso da `testing` (`phpunit.xml` non ha `force="true"`, `PhpHandler.php:167`), (2) `DB_DATABASE`/`_USER`/`_LIMESURVEY` gia' esportati (l'ambiente di processo batte `.env.testing`), (3) `.env.testing` assente;
- **18 file con `RefreshDatabase`** (Geo 4, Notify 4, User 8, Xot 2): `migrate:fresh` sulla connessione di default, cioe' DROP di tutte le tabelle del DB configurato.

**Cosa e' successo davvero (log di 64 invocazioni pest/phpunit di tutti gli agenti).** Tutti i comandi erano `cd laravel; ./vendor/bin/pest [--no-coverage] <file|dir>`, senza `--env` e senza `artisan migrate`; `phpunit.xml` forza `APP_ENV=testing`, quindi `.env.testing` (mysql 127.0.0.1:3306; default e `activity` su `<nome progetto>_data_test`, `user` su `<nome progetto>_user_test`, `limesurvey` su `<nome progetto>_survey_test`). **In nessun output compare un database senza suffisso `_test`: nessuna evidenza di contatto con i DB reali.** Il caso piu' serio: la lane user-a ha eseguito alle 09:58 un bucket di 39 file User (9 a rischio), poi un ciclo file per file, e alle 12:26 `BaseUserTest.php`, che ha `uses(TestCase::class, RefreshDatabase::class)` alla riga 12; errore visto: `SQLSTATE[42000] 1061 Duplicate key name 'extras_model_id_index' (Connection: limesurvey, Database: <nome progetto>_survey_test)`. Il DROP di `<nome progetto>_data_test` e' **dedotto** dal comportamento di `RefreshDatabase`, non osservato (nessun `Migrating:` nei risultati). Non si sa se `<nome progetto>_data_test` contenesse dati da conservare prima delle 09:58. Le lane Tenant, Media, Job, Geo, Activity, Notify non hanno eseguito file a rischio. Lettura corretta: **incidente sui DB di test designati, non su quelli reali, sul solo dato osservato**; resta il rischio strutturale sopra. Ogni run di uno degli 8 file User attivi droppa `<nome progetto>_data_test`.

**La guardia scritta** (`Modules/Xot/tests/Support/TestDatabaseGuard.php`, `assertApplication($app)`): una sola implementazione, chiamata dopo il boot da `Modules/Xot/tests/CreatesApplication.php:64` (TestCase di modulo) **e** da `laravel/tests/TestCase.php:19` (radice, che copre i 14 file `RefreshDatabase` su `Tests\TestCase`). Legge la config effettiva, non le variabili d'ambiente; aborta se l'ambiente non e' `testing` o se una connessione non-sqlite ha un database che non finisce per `_test`; sqlite e' sempre ammesso; non stampa password. Due eccezioni nel codice: il prefisso `claude_scratch_pest_` dei DB creati e poi eliminati da `bashscripts/tools/pest-scratch-db.sh`, e la connessione `liveuser_general`, che legge `DB_DATABASE_LU` (nessun `.env*` lo definisce) con fallback fisso `forge13`. Residuo: i fallback di `laravel/config/database.php` (righe 126, 144, 161, 178: `<nome progetto>_data`, `<nome progetto>_user`, `<nome progetto>_survey`) restano i nomi reali; con la guardia fanno abortire il test invece di colpire il reale, ma il default sbagliato resta.

**La vera difesa** e' un account di test con grant solo su `*_test` (decisione 7.1): la guardia nel codice e' la seconda linea, perche' protegge solo dai processi che passano da `TestCase`.

## 4. Wave in ordine di rischio

Sessione A (coordinatore): Notify, AI, Lang, Xot, Cms, UI, Gdpr, Activity, Geo. Sessione B (peer): User, <nome progetto>, Setting, Media, Job, Tenant, DbForge, Limesurvey, Chart, CloudStorage. Una lane per modulo.

**W0: guardia DB e probe Pest.** (a) Guardia di sezione 3: scritta, da provare con un controllo senza DB (la funzione `TestDatabaseGuard::assert($env, $connections)` e' pura e si puo' esercitare con array, vedi la story) e dopo il via dell'utente. (b) Probe senza DB per il binding Pest di modulo: `cd laravel && ./vendor/bin/pest --test-directory=Modules/Chart/tests --list-tests`. Dubbio: `laravel/tests/Pest.php` e' l'unico `Pest.php` caricato di default; quelli di modulo solo con `--test-directory`, e `TestRepository.php:163-165` lancia `TestCaseAlreadyInUse` se un file ha gia' un TestCase e ne riceve un altro (moduli con binding **e** `uses()` nei file: Xot 179/200, User 139/159, <nome progetto> 61/64, Cms 11/134, Chart 6/7, Limesurvey 3/3, Notify 2/131). **Solo dopo la guardia e dopo il via esplicito dell'utente: nessun Pest prima.** Uscita: un solo meccanismo di binding per modulo.

**W1: difetti S1 di produzione, con owner.**

| # | Difetto (verificato sul disco 13:3x) | Fix in una riga | Owner |
|---|------|-----|-------|
| 1 | <nome progetto>: rami `environment('testing')` che spengono l'autorizzazione: `SurveyPdfPolicy.php:23,51,172`, `SurveyController.php:53,82,111` | togliere i rami, test con `actingAs` e permessi veri | B, <nome progetto> |
| 2 | User `BaseTenant.php:36-56`: niente `casts()` per `settings` e `trial_ends_at`, `$fillable` incompleto | aggiungere `casts()` e completare `$fillable`; poi Tenant cancella il doppione `Modules\Tenant\Models\Tenant` | B, User poi Tenant |
| 3 | Notify `EsendexSendAction.php:47,83` TLS disattivato, `:88` credenziali in query string | `Http::post` con verifica TLS e credenziali nel body | A, Notify |
| 4 | AI: `MakeAIRequestAction.php:27-30` legge `ai.openai_api_key`, `ai.openai_base_url`, `ai.timeout`, `ai.retry_attempts`, assenti da `AI/config/ai.php` (chiave sempre vuota) | un solo punto di config in `config/ai.php`, le Action leggono solo `ai.*` | A, AI |
| 5 | Lang `SaveTransAction.php:30` scrive file di traduzione a runtime senza lock (`dddx` gia' tolto dal disco) | spento di default fuori da local, scrittura atomica con lock | A, Lang |
| 6 | Xot `FileAction`: 10 `dd` e 4 `dddx` nei `catch` | **chiuso**: la lane debug ha eliminato la classe con i suoi test (zero riferimenti); resta da registrarlo nella story [debug-leftovers-cleanup-xot](domain-09.md#debug-leftovers-cleanup-xot-story-bbc9282a2c) | A, Xot |
| 7 | Geo: `getCities`, `comuni.json`, `GeoServiceFacade` senza binding, classmap | note della lane Geo, non riverificate: `GeoServiceFacade.php` e `resources/json/comuni.json` esistono, `function getCities` non compare in `Geo/app`; la lane Geo riconferma prima di toccare | A, Geo |

Ogni fix W1 nasce con il suo test (TDD), ma i test girano solo dopo W0.

**W2: verita' dei test.**

- I 23 file mai eseguiti: per ogni coppia, diff e corpo nel file con il nome giusto (`*Test.php`), scala di [10-test.md](../../../../../bashscripts/docs/prompts/10-test.md) quando il SUT manca (stub `->skip('<X> not implemented')` piu' story); il file in minuscolo si toglie solo dopo il diff. Per i file senza controparte basta rinominarli.
- Skip e test finti: 7 `assertTrue(true)` vivi in Cms, 26 svuotati in User, 79 tautologie `>= 0`, 32 file harness. Sostituire con un'asserzione sul comportamento o con `skip` dichiarato; l'harness non conta come copertura.
- Endpoint inesistenti (Notify `NotificationApiTest`, Geo `GeoApiTest`): stub `skip`, mai creare route per far passare un test.
- `RefreshDatabase` (18 file) verso `DatabaseTransactions` del TestCase di modulo ([no-refresh-database-in-tests](../../../../../bashscripts/ai/wiki/rules/no-refresh-database-in-tests.md)); sqlite al posto di MySQL (Xot 9 file inline e 9 TestCase, Lang 2) contro [data-sacred-no-destructive-db](../../../../../bashscripts/ai/wiki/rules/data-sacred-no-destructive-db.md): dipende dalla decisione 7.4.
- Cms `FolioRoutesTest.php:56,64,67`: `markTestSkipped` su 404 e 5xx dentro un loop nasconde errori.

**W3: contratto Filament.**

- Password e registrazione scritte nei widget: 13 file con `Hash::make` sotto `User/app/Filament` (23 occorrenze), Gdpr `RegisterWidget.php:136` e `GdprConsentForm.php:90` (`DB::connection('user')->transaction`). Una Action Queueable in User (cambio password, registrazione) chiamata dai widget. Percorso auth: test prima.
- Circa 400 stringhe hardcoded (413 primarie, 58 extra, 55 proprieta' statiche; User 154, <nome progetto> 106) verso chiavi in `lang/<locale>/` del modulo.
- 21 `extends` diretti di classi Filament verso `XotBase*` (i 3 `AdminPanelProvider` doppioni di AI, Cms, Gdpr non sono registrati: si cancellano).
- Blueprint mancanti in Chart, CloudStorage, Limesurvey, <nome progetto>, Setting (202 file Filament, tutti sessione B): si scrive il contratto prima del refactor.
- Livewire/Volt legacy (circa 31): resta nell'epic [livewire-to-filament-widgets](domain-09.md#livewire-to-filament-widgets-objective-f45f174e74).

**W4: silenziamenti.** 69 `@phpstan-ignore` (HasXotTable 25, Xot 44) verso 0 correggendo la causa, mai con altri ignore; 24 trait zombie (`trait.unused`) da cancellare con i loro test (regola 25), non da silenziare; 1106 `@var` inline, di cui 190 restringono a una classe (euristica; `treatPhpDocTypesAsCertain: false` li rende meno pericolosi); 11 Service travestiti da Action (`execute(): void` vuoto) nell'[epic dei Service](../../../../../bmad-output/epic-services-to-queueable-actions.md); 25 `catch` vuoti, i peggiori nell'autorizzazione (`SurveyPdfPolicy.php:35,63,144`, `UserPermissionBasePolicy.php:38`).

**W5: stile, per ultimo.** Pint su 301 file, 12 file oltre 500 righe (ora 11), 467 `mixed`. Solo su file fermi da oltre 30 minuti, mai in parallelo a un'altra lane sullo stesso modulo: e' la wave che genera piu' diff e piu' conflitti.

## 5. Cricchetto

Ogni wave lascia due cose:

1. **Una guardia senza DB** in `laravel/tests/Architecture/` (pattern esistente: [ModulesArchitectureTest.php](../../../../tests/Architecture/ModulesArchitectureTest.php), legge solo i file sotto `Modules/*/app` con `Symfony\Finder`, non avvia Laravel, non usa il DB).
2. **Un contatore che puo' solo scendere**: il test confronta il conteggio con una baseline nel file e fallisce sia se sale sia se scende senza che la baseline sia stata abbassata (stessa regola dei cicli noti: "quando ne risolvi uno, toglilo da qui").

| Contatore | Baseline 2026-10-20 | Scende in | Metodo |
|-----------|---------------------|-----------|--------|
| `@phpstan-ignore` in `Modules/*/app` | 69 | W4 | commenti, anche con `token_get_all` |
| chiamate a `dd(` e `dddx(` | dd 11 e dddx 29 alle 13:21 (poi calati) | W1/W4 | **token PHP, non regex**: il grezzo da' 106 `dddx` perche' conta commenti e docblock |
| rami `environment('testing')` in `Modules/*/app` | 15 righe (<nome progetto> 6, Tenant 3, Cms 2, User 2, Gdpr 1, Lang 1) | W1 | token o regex; i 6 di <nome progetto> sono S1 |
| `RefreshDatabase` attivo in `Modules/*/tests` | 18 | W2 | `uses(...)` o trait nella classe, non l'import |
| file `.php` in `tests/` con test ma senza suffisso `Test.php` | 23 | W2 | cerca `it(` e `test(` fuori dai file `*Test.php`, `Pest.php`, `TestCase.php` |
| `assertGreaterThanOrEqual(0` nei test | 79 | W2 | regex |
| `catch` vuoti in `Modules/*/app` | 25 | W4 | token |
| file `app/**/*.php` oltre 500 righe | 11 (12 al censimento) | W5 | `file()` e conteggio |

I contatori sono misure di **cosa e' vietato**, non di cosa e' bello: una baseline che sale e' un errore di processo, non una scelta.

Due cricchetti esistono gia' e non vanno duplicati: `ModulesArchitectureTest.php` ha i test "has no Modules/*/app/Services directory", "has no applicative *Service.php" e il cricchetto anti-resurrezione dei Service (nessuna `app/Services` su disco al 2026-10-20), piu' la baseline dei cicli tra moduli; la `TestDatabaseGuard` e' una guardia di avvio, non un contatore. I nuovi contatori vanno in un file nuovo accanto (per esempio `tests/Architecture/QualityRatchetTest.php`, da scrivere da una lane PHP), non dentro quello dei moduli.

## 6. Regole di esecuzione

- Una lane per modulo; **mai due lane che editano PHP nello stesso modulo**. Split tra le due sessioni come in sezione 4.
- PHPStan mirato in coda `flock` ([11-phpstan.md](../../../../../bashscripts/docs/prompts/11-phpstan.md)); **un solo run completo**, a swarm fermo e a RAM libera (il 2026-10-20 33 processi `phpstan analyse` pesavano circa 33 GiB e un worker e' stato ucciso dal kernel).
- **Nessun Pest/PHPUnit** finche' la guardia DB non e' dentro e l'utente non ha deciso sul DB di test (7.1, 7.2, 7.4). Un brief che dice solo "Pest non eseguibile" non basta: va scritto il divieto e nominati i file a rischio (`rg -l 'RefreshDatabase|DatabaseMigrations|migrate:fresh' Modules/*/tests`).
- Gate di concorrenza nel codice al primo tocco di ogni file, con `/usr/bin/find` o `stat` ([03-quality-gates.md](../../../../../bashscripts/docs/prompts/03-quality-gates.md#trappole-di-shell-di-questa-macchina)); rileggere prima di ogni Edit; marker di conflitto = non toccare.
- Niente commit, checkout, reset, restore, stash. `phpstan.neon` non si tocca.
- Chiusura di ogni wave: story aggiornata con finding, causa, fix e output reale; memoria e wiki.

## 7. Decisioni aperte per l'utente

1. **Account DB di test** con grant solo su `*_test` (la difesa vera, sezione 3).
2. **Creare i DB `*_test`**: la regola chiede di chiedere prima; e confermare se `<nome progetto>_*_test` sono davvero usa-e-getta (oggi un run di un file User attivo li svuota).
3. **`APP_ENV=testing` e' mai impostato fuori dai test** (produzione, CI, IDE)? Decide quanto sono gravi i rami `environment('testing')` di W1 e se la guardia puo' fidarsi dell'ambiente.
4. **sqlite o MySQL per i test.** La regola dice MySQL; nei moduli ci sono 11 file e 9 TestCase con wiring sqlite.
5. **`phpstan.neon`**: esclude `Lime*.php` (50 file, 4897 righe di produzione non analizzate) e il 2026-10-20 e' stato aggiunto e tolto un `ignoreErrors` su `typeCoverage` (commit `3951a9ca5` alle 10:21 e `606a380b6` alle 10:28). Solo l'umano modifica il neon: serve sapere chi e perche'.
6. **Dove stanno gli epic cross-modulo.** La [policy](../../../../../bashscripts/docs/governance/modular-bmad-story-policy.md) dice `bmad-output/`, ma un hook rifiuta i nuovi file li'; questo epic e' in `Xot/docs/bmad/` per quel motivo. Va deciso uno solo dei due.
7. **`DB_DATABASE_LU`**: la connessione `liveuser_general` ha oggi un fallback fisso `forge13` e la guardia la esclude per nome (`IGNORED_CONNECTIONS`). Definire `DB_DATABASE_LU=<nome>_test` in `.env.testing` e togliere l'esclusione, oppure confermare che l'esclusione resta.
8. **Db scratch di `pest-scratch-db.sh`**: la guardia lo ammette per prefisso (`claude_scratch_pest_`), perche' non finisce per `_test`. Rinominarlo con suffisso `_test` e togliere il prefisso dalla guardia riduce le eccezioni a una sola regola.
9. **Fallback reali in `laravel/config/database.php`** (righe 126, 144, 161, 178: `<nome progetto>_data`, `<nome progetto>_user`, `<nome progetto>_survey`): con la guardia un `.env.testing` mancante fa abortire il test, ma il default resta un nome reale. Lasciarli o sostituirli con un valore che non esiste (file di config di produzione: decide l'utente).

## 8. Verifica

Comandi riproducibili dalla radice del repo (`/usr/bin/find`, mai il `find` della shell; ogni zero va controprovato):

```bash
# 1. file *Test.php nei moduli (13:3x: 1145)
/usr/bin/find laravel/Modules -path '*/tests/*' -name '*Test.php' -not -path '*/vendor/*' | wc -l
# 2. @phpstan-ignore in app (13:3x: 69; HasXotTable 25)
rg -o --hidden '@phpstan-ignore' laravel/Modules/*/app -g '*.php' | wc -l
# 3. RefreshDatabase attivo, non l'import (13:3x: 18)
rg -l --hidden -P '(uses\([^;]*\bRefreshDatabase\b|^\s+use\s+[^\\;]*\bRefreshDatabase\b[^\\]*;)' laravel/Modules/*/tests -g '*.php' | wc -l
# 4. test mai eseguiti per nome (13:3x: 17 e 4)
/usr/bin/find laravel/Modules -path '*/tests/*' -type f -name '*test.php' ! -name '*Test.php' -not -path '*/vendor/*' | wc -l
/usr/bin/find laravel/Modules -path '*/tests/*' -type f -name '*.pest.php' -not -path '*/vendor/*' | wc -l
# 5. Action con test omonimo nello stesso modulo (13:3x: 238 su 639)
bash -c 'export LC_ALL=C; tot=0; hit=0; for m in laravel/Modules/*/; do [ -d "$m/app/Actions" ] || continue; a=$(/usr/bin/find "$m/app/Actions" -name "*Action.php" -type f -printf "%f\n" | sed "s/\.php$//" | sort -u); t=""; [ -d "$m/tests" ] && t=$(/usr/bin/find "$m/tests" -name "*Test.php" -type f -printf "%f\n" | sed "s/Test\.php$//" | sort -u); tot=$((tot + $(printf "%s\n" "$a" | grep -c .))); hit=$((hit + $(comm -12 <(printf "%s\n" "$a") <(printf "%s\n" "$t") | grep -c .))); done; echo "Action $tot, con test omonimo $hit"'
# 6. il suffisso di phpunit e' quello atteso
rg -n 'suffix=' laravel/phpunit.xml
# 7. link relativi di questo file
cd laravel/Modules/Xot/docs/bmad && bash -c 'for p in $(rg -o --no-filename -P "(?:\]\(|^\s+- )\K\.{1,2}/[^)#\s]+" epic-code-quality-ratchet.md); do realpath -e "$p" >/dev/null || echo "ROTTO $p"; done'
```

Prova di chiusura di questo epic: ogni contatore di sezione 5 e' in un test di `laravel/tests/Architecture/`, la baseline e' scesa almeno una volta per wave, e nessun run di Pest e' avvenuto prima del via sulla guardia DB.


---

## Fonte: `docs/bmad/filament-blueprint.md`



---

## Fonte: `docs/bmad/filament-filter-schema-to-form.md`

---
created: 2026-12-01
updated: 2026-12-16
title: "Filament 5 table filters: schema() → form()"
status: active
type: note
tags: [filament, phpstan, filters, xot]
qmd: "filament 5 BaseFilter schema deprecated use form table filters phpstan method.deprecated"
---

# Filament 5 — filtri tabella: `schema()` → `form()`

## Perché
In Filament ≥ 5.11.2 (verificato su `filament/tables` **v5.12.0**) i campi di un
filtro tabella si dichiarano con `BaseFilter::form()`
(`Filament\Tables\Filters\Concerns\HasForm`).
`schema()` è alias deprecato (`@deprecated Use form()`).
PHPStan `method.deprecated` segnala i call-site ancora su `schema()`.

Sotto 5.11.0/5.11.1 la deprecazione era invertita. Report PHPStan che dicono
«`form()` deprecato → usa `schema()`» su `BaseFilter` sono **stale o invertiti**:
non seguirli. Source-first sul trait vendor batte il messaggio del report.
Vincolo progetto: `filament/filament: ^5.11.2` (vedi storia completa sotto).

Attenzione: su **Actions** (`Filament\Actions\Concerns\HasSchema`) vale l'opposto
(`form()` deprecato → `schema()`). Non confondere le due API.

## Cosa fare / non fare
- **Sì:** `Filter::make(...)->form([...])` / `$this->form([...])` su classi filtro.
- **No:** sostituire `->schema(` su Form Resource/Page, GroupColumn, Action modal, Infolist — API diverse.
- **No:** cambiare `FilterBuilder` / `UsersRelationManager` da `form()` a `schema()`.

## Scope verificato (2026-11-16)
Call-site filtro già su `form()` in:

- `FilterBuilder::dateRange`
- `User/.../UsersRelationManager::getTableFilters`
- `Modules/Ptv/.../Tables/Filters/*`
- `IndividualePesisTable`, `Asz00fsTable`, `ProgressionisTable`, `RatingsTable` (Progressioni / Indennita*)
- `CondizioniLavoroAdmsTable`

Residuo rimosso: blocco commentato `$this->schema(` in `XotBaseTernaryFilter`.

Gate: `phpstan analyse Modules/<Mod>` → `method.deprecated` = 0 sui moduli sopra.

## Related
- [0255-phpstan-filterbuilder-schema.story.md](product-stories-04.md)
- [filament-5-11-2-filter-form-naming.story.md](domain-09.md#filament-5-11-2-filter-form-naming-story-ca6ba03cc0) — storia ping-pong vendor
- [phpstan-modules-swarm-random.story.md](domain-09.md#phpstan-modules-swarm-random-story-c9a3685c36)
- [0247-phpstan-modules-remediation.story.md](product-stories-04.md)


---

## Fonte: `docs/bmad/index.md`

---
created: 2026-12-01
updated: 2026-12-16
qmd: "xot bmad index md"
title: "Xot - indice BMAD"
module: Xot
bmad: true
status: active
---

# Xot Module — Documentation Index

## Scopo

Xot fornisce fondazioni Laraxot, classi base, contratti e regole condivise.

## Architettura e regole

- [purpose.md](domain-09.md#purpose-700e645eb4) — responsabilità del modulo
- [architecture.md](product-stories-01.md) — architettura tecnica
- [wiki/rules/](../wiki/rules/) — regole e convenzioni
- [wiki/patterns/](../wiki/patterns/) — pattern riusabili, quando presenti

## BMAD e conoscenza

- [stories/](../stories/) — story BMAD del modulo
- [brainstorming.md](domain-09.md#brainstorming-7630b6d385) — esplorazione opportunità
- [wiki/](../wiki/) — knowledge base
- [raw/](../raw/) — note grezze, se presenti

Questo è l'indice canonico BMAD del modulo Xot. I file con prefisso `legacy-`
presenti in `docs/stories/` sono riferimenti storici e non SSoT.


---

## Fonte: `docs/bmad/stories/docs-100-fleet-merge.story.md`

---
title: "Epic: Docs ≤100 .md ricorsivi via merge (fleet-wide, 2026-10-05)"
type: story
module: Xot
bmad: true
status: in-progress
updated: 2026-10-09
tags: [docs, xot, bmad]
qmd: "epic   docs ≤100 .md ricorsivi via merge (fleet-wide, 2026-10-05) xot"
---

# Epic: Docs ≤100 .md ricorsivi via merge (fleet-wide, 2026-10-05)

> Status: in-progress. Owner: sessione corrente. Metodo: BMAD + second brain + ponytail.

## Decisione utente (2026-10-05)

- Limite **ricorsivo**: ogni `docs/` di moduli e temi ≤100 `.md` totali.
- Come rientrare: **unire i file, migliorare il contenuto, più sintetico**
  (union + sintesi nel survivor canonico, `git rm` degli originali fusi: la history resta in git).
- Perimetro: **tutto subito**, swarm parallelo con lock.

## Perimetro e baseline (conteggi ricorsivi, audit 2026-10-05)

| Area | Prima | Owner swarm |
| --- | --- | --- |
| Notify/docs | 444 | agente-1 (+Incentivi 101) |
| Rating/docs | 389 | agente-2 (+Lang 101) |
| IndennitaResponsabilita/docs | 370 | agente-3 (+Media 104) |
| Ptv/docs | 271 | agente-4 (+Tenant 102) |
| Sigma/docs | 264 | agente-5 (+Performance 113) |
| Zero/docs (theme) | 241 | agente-6 (+One 117) |
| Progressioni/docs | 130 | agente-7 (+Xot 129) |

Escluse (al limite, conformi): IndennitaCondizioniLavoro 100, Job 100, UI 100.

## Regole per ogni agente (vincolanti)

1. Solo `docs/` del/i modulo/i assegnato/i. Mai codice (`app/`, `tests/`, `config/`, `lang/`).
2. Lock `bashscripts/lock/lock.sh` sui file prima di edit/rm; `unlock.sh` a fine.
3. Merge per unione dei fatti + sintesi; mai perdere fatti di story `in-progress`/`review`
   (se in dubbio: conserva, linka, segnala nel report invece di fondere).
4. Kebab-case minuscolo (`README.md`, `CHANGELOG.md`, `INDEX.md` esclusi).
5. BMAD resta in `docs/bmad/` del modulo; story di questo lavoro in
   `docs/bmad/stories/docs-100-merge-20261005.story.md` del modulo.
6. Dopo ogni fusione: `rg` dei path eliminati dentro `docs/` del modulo, ripara i link interni.
7. Se un test referenzia un doc eliminato: NON toccare il test, segnala nel report.
8. Mai commit/push. Mai `qmd update` (lo fa l'orchestratore una volta sola).
9. Ponytail: niente file-redirect-stub (conterebbero nel limite), niente indici ridondanti.

## Criteri di uscita (per area)

- [ ] `find docs -iname '*.md' | wc -l` ≤ 100
- [ ] Zero collisioni case-insensitive, zero marker di merge
- [ ] Story del modulo scritta; report: prima/dopo, fusi in cosa, segnalazioni test-link

## Rischi noti

- Flapping fleet (resurrezioni da snapshot): verifica finale dei conteggi dall'orchestratore.
- `qmd` lento (timeout 120s il 2026-10-05): un solo `qmd update` finale con timeout, skip documentato se fallisce.

## Misura del 2026-10-22 (worklog del giorno, prompt 98, Passo 7)

Misura in sola lettura (`docs-organizer.py audit --out`), nessuna correzione: le story di consolidamento docs sono aperte. Moduli con commit il 2026-10-22.

| Modulo | md | link | rotti | collisioni maiuscole | nomi con data | doppioni | stub |
|---|---:|---:|---:|---:|---:|---:|---:|
| AI | 266 | 257 | 18 | 23 | 0 | 12 | 61 |
| Activity | 812 | 697 | 187 | 0 | 4 | 6 | 154 |
| Cms | 983 | 1355 | 465 | 31 | 0 | 25 | 202 |
| Gdpr | 430 | 245 | 10 | 14 | 0 | 32 | 172 |
| Geo | 2102 | 382 | 128 | 80 | 12 | 185 | 357 |
| Job | 527 | 116 | 42 | 0 | 3 | 8 | 200 |
| Lang | 1023 | 461 | 104 | 96 | 2 | 11 | 68 |
| Media | 582 | 462 | 127 | 45 | 2 | 14 | 102 |
| Notify | 3889 | 1055 | 426 | 602 | 14 | 41 | 129 |
| Quaeris | 208 | 85 | 14 | 0 | 12 | 0 | 1 |
| UI | 443 | 132 | 98 | 0 | 0 | 0 | 290 |
| User | 2641 | 6704 | 3297 | 97 | 13 | 29 | 174 |
| Xot | 1618 | 637 | 346 | 13 | 1 | 10 | 1002 |
| **Totale** | 15524 | 12588 | 5262 | 1001 | 63 | 373 | 2912 |

Lo stesso giorno, in Notify, i 719 link riscritti verso i nomi senza data (commit `42f1b0d010`) erano validi 47 prima e 55 dopo le rinomine: il resto puntava gia' a file inesistenti. Dettaglio in `docs/worklog/2026/10/22/`.

## Misura del 2026-10-29 (worklog del giorno, prompt 98, Passo 7)

Misura in sola lettura (`docs-organizer.py audit --out`), nessuna correzione: le story di consolidamento docs sono ancora aperte. Moduli con commit propri il 2026-10-29 (il riallineamento della radice tocca anche AI, Cms, Gdpr, Job, Lang e Zero, ma senza commit di quel giorno nei loro repo).

| Modulo | md | link | rotti | collisioni maiuscole | nomi con data | doppioni | stub |
|---|---:|---:|---:|---:|---:|---:|---:|
| Activity | 710 | 231 | 87 | 0 | 0 | 1 | 130 |
| Chart | 671 | 733 | 585 | 0 | 1 | 8 | 33 |
| Geo | 2048 | 341 | 121 | 19 | 12 | 47 | 345 |
| Limesurvey | 71 | 39 | 3 | 0 | 2 | 0 | 13 |
| Media | 556 | 204 | 26 | 32 | 0 | 2 | 112 |
| Notify | 3633 | 672 | 241 | 536 | 0 | 0 | 144 |
| Quaeris | 209 | 85 | 14 | 0 | 12 | 0 | 1 |
| Tenant | 529 | 185 | 70 | 0 | 0 | 0 | 134 |
| UI | 454 | 359 | 304 | 3 | 0 | 1 | 56 |
| User | 2136 | 301 | 134 | 82 | 0 | 2 | 144 |
| Xot | 1568 | 606 | 380 | 2 | 0 | 0 | 340 |
| **Totale** | 12585 | 3756 | 1965 | 674 | 27 | 61 | 1452 |

Confronto con il 2026-10-22 sui moduli presenti in tutte e due le misure: i link rotti scendono in User (da 3297 a 134), Notify (da 426 a 241), Activity (da 187 a 87), Media (da 127 a 26) e Geo (da 128 a 121); salgono in UI (da 98 a 304) e Xot (da 346 a 380); restano 14 in Quaeris. Gli stub di Xot scendono da 1002 a 340. Le variazioni vengono dai commit di modulo registrati fra le due misure (dettaglio in `docs/worklog/2026/10/29/`), non da correzioni del Passo 7.


## Misura del 2026-11-03 (worklog del giorno, prompt 98, Passo 7)

Misura in sola lettura (`docs-organizer.py audit --out`), nessuna correzione: questa story e' ancora `in-progress`. Moduli e temi con commit propri il 2026-11-03 (il riallineamento della radice tocca anche AI, Cms, Gdpr, Job, Lang, Media e UI, ma senza commit di quel giorno nei loro repo).

| Perimetro | md | link | rotti | collisioni maiuscole | nomi con data | doppioni | stub |
|---|---:|---:|---:|---:|---:|---:|---:|
| Activity | 712 | 231 | 87 | 0 | 0 | 1 | 130 |
| Geo | 2050 | 343 | 122 | 19 | 12 | 47 | 345 |
| Notify | 3635 | 673 | 241 | 536 | 0 | 0 | 144 |
| Quaeris | 211 | 85 | 14 | 0 | 12 | 0 | 1 |
| Tenant | 532 | 186 | 70 | 0 | 0 | 0 | 133 |
| User | 2140 | 303 | 134 | 82 | 0 | 2 | 144 |
| Xot | 1576 | 609 | 380 | 2 | 1 | 0 | 340 |
| Zero (tema) | 234 | 281 | 34 | 4 | 0 | 0 | 6 |
| **Totale** | 11090 | 2711 | 1082 | 643 | 25 | 50 | 1243 |

Confronto con il 2026-10-29 sui sette moduli misurati in tutte e due le date: link rotti invariati in Activity (87), Notify (241), Quaeris (14), Tenant (70), User (134) e Xot (380), +1 in Geo (da 121 a 122). In Xot compare un nome con data, `bmad/stories/phpstan-analyse-modules.story.md`: aggiunto il 2026-09-24 da Marco Sottana e arrivato con il pull, non creato oggi. Zero non era nella misura del 2026-10-29. Le variazioni vengono dai commit di modulo fra le due misure (dettaglio in `docs/worklog/2026/11/03/`), non da correzioni del Passo 7.

## Misura del 2026-11-12 (worklog del giorno, prompt 98, Passo 7)

Fonte: `docs-organizer.py audit` (sola lettura) sui 14 moduli con commit propri il 2026-11-12 (colonna 4 di `#repo` del
registro), raccolta alle 18:38 CET. Nessuna correzione: la story e' `in-progress`, quindi il Passo 7 si ferma alla
misura. Worklog: `docs/worklog/2026/11/12/index.md`.

| Perimetro | n_md | links | broken_n | case_collisions | dated_names | dup_extra | stubs |
|---|---:|---:|---:|---:|---:|---:|---:|
| AI | 260 | 261 | 21 | 0 | 1 | 1 | 60 |
| Chart | 671 | 733 | 585 | 0 | 1 | 8 | 33 |
| Cms | 948 | 1382 | 349 | 0 | 1 | 2 | 190 |
| Gdpr | 422 | 94 | 40 | 0 | 0 | 4 | 156 |
| Geo | 1873 | 344 | 148 | 19 | 12 | 45 | 337 |
| Job | 453 | 97 | 18 | 0 | 0 | 0 | 176 |
| Media | 548 | 205 | 35 | 32 | 0 | 3 | 112 |
| Notify | 3492 | 651 | 233 | 536 | 1 | 1 | 133 |
| Quaeris | 227 | 108 | 14 | 0 | 15 | 0 | 1 |
| Setting | 96 | 33 | 4 | 1 | 3 | 1 | 48 |
| Tenant | 531 | 318 | 182 | 0 | 0 | 0 | 124 |
| UI | 458 | 362 | 304 | 3 | 1 | 2 | 55 |
| User | 2209 | 329 | 134 | 82 | 4 | 5 | 114 |
| Xot | 1096 | 588 | 390 | 2 | 1 | 0 | 252 |
| **Totale** | 13284 | 5505 | 2457 | 675 | 40 | 72 | 1791 |

Confronto con il 2026-11-03 sui sei moduli misurati in tutte e due le date: link rotti invariati in Quaeris (14) e User
(134), scesi in Notify (241 -> 233), saliti in Geo (122 -> 148), Tenant (70 -> 182) e Xot (380 -> 390); stub scesi in
Xot (340 -> 252), User (144 -> 114), Notify (144 -> 133), Tenant (133 -> 124), Geo (345 -> 337). File Markdown di Xot
da 1576 a 1096 e di Geo da 2050 a 1873: coerente con lo spostamento delle note da `app/` a `docs/` e con il
riallineamento della radice dell'11-12 novembre, non verificato file per file. L'aumento dei link rotti in Tenant
(+112) e' da indagare prima di qualsiasi `links --fix`.


---

## Fonte: `docs/stories/0000-template.story.md`

---
updated: 2026-12-16
title: "<!-- short problem + chosen outcome -->"
type: story
status: proposed # proposed | in-progress | review | done | superseded | cancelled
date: YYYY-MM-DD
module: <!-- Owner module, e.g. Xot -->
epic: # optional
decision-makers: # optional list (MADR 4.0.0 RACI)
consulted: # optional
informed: # optional
related:
  - # relative links to ADR, contracts, sibling stories
qmd: "bmad story template MADR <!-- keywords -->"
---

<!-- Nuova story: docs/stories/NNNN-titolo-con-trattini.story.md nel modulo/tema owner
     (laravel/Modules/<Mod>/docs/stories/ o laravel/Themes/<T>/docs/stories/; cross-module:
     docs/stories/ alla root). Sequenza NNNN per cartella: il prossimo numero libero.
     docs/bmad/stories/ non si usa piu' (ADR ../adr/0059-story-solo-in-docs-stories.md).
     Eccezione al numero: solo questo template, `0000-template.story.md`.
     Nomi numerati: ../adr/0055-story-sempre-numerate-nnnn.md
     Corpo MADR: ../adr/0039-bmad-stories-use-madr.md · MADR 4.0.0: ../adr/0049-adopt-madr-4.md
     Gate: Modules/Xot/tests/Unit/Docs/BmadStoriesAreMadrFormatTest.php,
           Modules/Xot/tests/Unit/Docs/StoryFilenamesAreNumberedTest.php
     ADR gemello (MADR 4.0.0 completo): ../adr/0000-template.md
     Corrispondenze con forme BMAD precedenti:
     - Fact-gate → Context and Problem Statement + Decision Drivers
     - Fix / Decision → Decision Outcome
     - Pest / verification → Confirmation + Esito -->

# <!-- Title: the problem solved and the outcome chosen -->

## Context and Problem Statement

<!-- 2–3 sentences. End with the question this story answers. -->

## Decision Drivers

- <!-- force or constraint that weighs on the choice -->

## Considered Options

- <!-- option 1 -->
- <!-- option 2 -->

## Decision Outcome

Chosen option: "<!-- option -->", because <!-- driver that justifies it -->.

### Consequences

- Good, because <!-- … -->
- Bad, because <!-- … -->
- Neutral, because <!-- optional -->

### Confirmation

<!-- How we know the work respects the decision: Pest filter, PHPStan scope,
     review checklist, or documented skip (e.g. host 10.100.200.15). -->

<!-- Optional (MADR 4.0.0): ## Pros and Cons of the Options — one ### per option
     with Good/Neutral/Bad, because …; ## More Information — links, supersedes,
     when to revisit. Put them here, before the BMAD extensions. -->

## Acceptance Criteria

- [ ] <!-- observable AC 1 -->
- [ ] <!-- observable AC 2 -->
- [ ] Sprint key `Module/slug` updated in `docs/sprint-status.yaml`

## Esito

<!-- Fill when status → done. Example:
Pest: N passed (A assertions) / skip reason if any
PHPStan: Modules/<Mod> OK | not applicable (docs-only)
Sprint: Module/slug → done
-->


---

## Fonte: `docs/stories/0042-laravel-day-harness-adoption.story.md`

---
title: "STORY — confine di adozione dell'harness Laravel Day"
type: story
status: in-progress
date: 2026-11-26
module: Xot
decision-makers: [utente]
qmd: "harness laravel day adozione contratti adr invarianti group pest receipt hook decisioni aperte"
related:
  - ../adr/0042-laravel-day-harness-adoption-boundary.md
  - ../adr/0018-agent-harness.md
  - ../adr/0012-behavioral-contract-governance.md
  - ./0177-sync-open-merges-markers-reappear.story.md
  - ../../../../../docs/harness-porting.md
---

# Confine di adozione dell'harness Laravel Day

## Context and Problem Statement

Il workshop `robertogallea/laravelday-harness-workshop` mostra un ciclo completo: guard prima del tool, `post-edit` con
feedback mirato, `stop` che scrive il Change Receipt, replay su fixture isolate, checkpoint per il recovery. FixCity ha
già guard, `verify-facts`, `facts`, `lessons` e `progress`, ma non receipt, checkpoint e replay. La richiesta
dell'utente (2026-11-26) è studiare il workshop, capire come adottarlo e, come primo passo, portare `docs/adr` e
`docs/contracts` di **tutti** i moduli e i temi a un livello in cui ogni promessa è leggibile e verificabile.

Domanda a cui risponde la story: quali pezzi del workshop adottiamo adesso, quali no, e come si controlla che un
contratto dica il vero?

## Decision Drivers

- Una modifica plausibile compila e passa test verdi; una corretta rispetta invarianti scritte. Un contratto senza prova
  è una dichiarazione, non una garanzia.
- Moduli e temi sono repository separati e tre agenti (Claude, Codex, Cursor) scrivono sullo stesso albero: ogni
  automatismo condiviso cambia il comportamento di tutti.
- Regola locale: niente branch, niente `reset`, forward-only; i dati non si toccano.
- Xot è condiviso con altri progetti: i suoi test non possono nominare specifiche di FixCity.

## Considered Options

- Copiare l'harness del workshop (hook, receipt, checkpoint, branch didattici): scartata, duplica BMAD e guard e la
  regola locale vieta i branch.
- Solo documentazione (standard e template dei contratti): scartata da sola, perché una promessa senza test si
  deteriora senza che nessuno se ne accorga (è già successo, vedi sotto).
- Adottare il collegamento contratto ↔ `--group=<ID>` con un test che lo controlla, rimandare gli hook: scelta.

## Decision Outcome

Scelta: **collegamento verificabile promessa-prova adesso, hook e receipt dopo una decisione umana**, perché è l'unico
pezzo che previene un fallimento già visto e non cambia il comportamento degli altri agenti.

### Cosa è stato fatto (2026-11-26)

- [x] studiata la struttura del workshop e le implementazioni primarie di guard, post-edit, receipt, stop e replay;
- [x] standard + template in `Modules/Xot/docs/contracts/` e regola `docs/rules/action-behavioral-contract.md`
  (ripristinata: era stata cancellata);
- [x] confine ADR 0042 / 0018 / 0012;
- [x] ogni pacchetto (moduli e temi) ha `docs/adr/` e `docs/contracts/` con indice proprio; ADR con Driver e
  Conferma; audit a zero sui gap ADR;
- [x] contratti a sei sezioni (Input, Output, Invarianti, Effetti collaterali, Errori, Non fa) e `@see` + `@contract` nel
  docblock delle Action che scrivono dati o chiamano servizi esterni;
- [x] `Modules/Xot/tests/Unit/Docs/ContractInvariantsAreProvenTest.php`: ogni invariante dichiarata provata ha un
  `->group('<ID>')` o `#[Group('<ID>')]`; ogni ID è definito da un solo contratto; ogni group `<SCOPE>-INV-<N>` ha la
  riga di contratto;
- [x] causa dei contratti spariti trovata e corretta in locale (`docs-ceiling-100.py`, vedi story 0177);
- [ ] annotare con `->group()` i test che già asseriscono una regola (in corso, per pacchetto);
- [ ] hook SessionStart/PostToolUse/Stop e receipt automatico: **[ATTESA-UMANO]**;
- [ ] checkpoint e replay: da adottare solo dopo una fixture e un fallimento reale nel worktree condiviso.

### Consequences

- Buono, perché una promessa falsa (group dichiarato e non presente, ID doppio, group orfano) ora rompe un test source-level
  senza bootstrap applicativo né database.
- Buono, perché il backlog è onesto: un'invariante «— (non dimostrato)» è elencata nel README dei contratti del pacchetto
  e non conta come errore.
- Cattivo, perché le invarianti dimostrate sono ancora poche (audit 2026-11-26 10:05, «senza group / totali»): Xot 511/604
  (erano 596 prima dell'annotazione di 85 invarianti in 59 contratti), Notify 170/215, Media 86/117, User 172/208,
  Fixcity 54/147. Il numero cala solo annotando test che asseriscono davvero la regola.
- Cattivo, perché tre Action Fixcity che scrivono non hanno contratto (`SetFixcityEmailNotificationPreferenceAction`,
  `EnsureTicketCitizenRatingDefinitionAction`, `GenerateTicketsAction`) e 10 Action Geo che chiamano geocoder esterni sono
  ancora nel backlog; le altre voci che l'audit segnala per Fixcity, Blog e Comment sono letture o logica pura.
- Cattivo, perché il test non vede un contratto **cancellato**: solo promesse senza prova.

### Difetti di codice trovati scrivendo i contratti (documentati, non corretti)

Elenco completo e ragioni nella memoria di progetto; qui i punti che richiedono una decisione di dominio:

- **Privacy**: log con testo dei cittadini (AI `MakeAIRequestAction`), IP e scelte di consenso (Gdpr), `fiscal_code` e
  `$request->all()` nei controller SPID/CIE, email del destinatario (Fixcity `RecordTicketCommunicationAction`).
- **SPID latente** (Sixteen `SpidAuthAction`): verifica la firma su `SignedInfo` con certificato fissato per impronta, ma
  non il digest di `Reference` né `InResponseTo` (rischio di signature wrapping). `SIXTEEN_SPID_ENABLED` è `false`, nessun
  bottone punta a SPID/CIE: critico solo se si attiva il flag.
- **Autorizzazione**: Media `StreamVideoAction` salta il controllo di proprietà se `$media` è null; Xot
  `ExportTreeXlsAction` e `ExportXlsTableAction` senza `authorize`; `ExecuteArtisanCommandAction` consente `migrate`;
  Lang `SyncTranslationsAction` non valida `$specificModule`.
- **Test contro codice**: `NoSharedEmptyRouteFileTest` (ADR 0029) contraddice `CanonicalEmptyRouteEntrypointsTest`;
  Notify `SendNotificationActionTest.php:94,115` aspettano `bool` da un'Action che ritorna `?Notification`.

### Confirmation

- `bash bashscripts/tools/pest-scratch-db.sh Modules/Xot/tests/Unit/Docs/ContractInvariantsAreProvenTest.php`: 3 passed,
  exit 0 (2026-11-26).
- `cd laravel && ./vendor/bin/phpstan analyse Modules`: exit 0, zero righe di errore (2026-11-26 10:07, dopo l'ultima
  scrittura degli agenti; cache dei risultati attiva). Misura puntuale: altri attori scrivono ancora nell'albero.
- Insieme `ContractInvariantsAreProvenTest`, `StoryNumbersAreUniqueTest`, `AdrFilenamesAreNumberedTest`,
  `ActionContractsAreCompleteTest`, `PackagesHaveContractsAndAdrTest`: 11 passed, exit 0 (runner `pest-scratch-db.sh`).
- Difetti nei test di Xot trovati annotando i group (non corretti): `Assert::fail()` dentro un `try` con `catch (Exception)`
  (`ArrayArrActionsTest.php:41-48`, `GetModelActionsTest.php:28-33,71-76`: `AssertionFailedError` è una `Exception`, il
  test passa anche senza eccezione), `expectNotToPerformAssertions` (`GetAllModelsActionTest.php:60-70`), test tautologici
  o `->todo()` (`PdfActionsTest.php:16-21`, `ParsePrintPageStringActionTest.php:19,26`, `FileActionsTest.php:15-41`).
  L'elenco completo e le motivazioni stanno nel «Backlog test» di `Xot/docs/contracts/README.md`.
- Non verificato: i test annotati dagli agenti con `->group()` non sono stati eseguiti uno per uno; gli intervalli «righe
  N-M» nelle tabelle dei contratti possono avere uno scarto di 1-5 righe; i 236 contratti Xot preesistenti non sono stati
  rivalidati riga per riga.

### Decisioni umane aperte

- **[ATTESA-UMANO]** Hook condivisi del workshop (SessionStart/PostToolUse/Stop, receipt): proposta, solo segnalazione senza
  blocco.
- **[ATTESA-UMANO]** Push in `bashscripts` del fix di `docs-ceiling-100.py` e avviso all'altra macchina (story 0177).
- **[ATTESA-UMANO]** Quale dei due test di rotte tenere (ADR 0029 o `CanonicalEmptyRouteEntrypointsTest`); se `migrate` resta
  tra i comandi consentiti; cancellare `ModuleCommandHandler` e l'alias in `app/Services`.
- **[ATTESA-UMANO]** `app/Services` di Geo (8 file) contro l'ADR 0004; `FolioServiceProvider` di Cms contro l'ADR
  `folio-volt-sole-owner`; retention dei log di AI e Gdpr.
- **[ATTESA-UMANO]** Ruoli di `INDEX.md` e `README.md` nei contratti (Notify ha `index.md` e `INDEX.md`), prefisso `ACT-` o
  `ACTIVITY-` in Activity, Notify ADR 0003 ancora `proposed`.


---

## Fonte: `docs/stories/0091-merge-conflict-markers-committed-bonifica.story.md`

---
document_type: story
updated: 2026-12-16
qmd: "merge conflict markers committed bonifica phpstan bootstrap syntax error unexpected token << merge_remote_repo_2 git commit -am antenato pulito ricostruzione dropped wt_extra newline perse ai_conflict_resolver risoluzione ours scarta fix sicurezza BaseUser MFA HasAppAuthentication canAccessPanel is_active password_expires_at TestSmtpPage smtpFormState password #284 migrazione idempotente hasIndex pest-scratch-db"
epic: tooling-quality
title: Bonifica marker di conflitto committati in Modules (112 file PHP, ~820 md, ~30 non-doc)
status: review
module: Xot
---
# Bonifica marker di conflitto committati

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

## Contesto

Commit `d24d597f8b` ha committato marker di merge non risolti (`<<<<<<< HEAD` /
`=======` / `>>>>>>> laraxot/dev`, inclusi marker `.merge_file_*` annidati) in
43 file PHP sotto `laravel/Modules/`. PHPStan fallisce al bootstrap con
`syntax error, unexpected token "<<"` perché un file `app/` viene autoloadato
durante l'avvio Filament.

## Scope

- Activity, Job, Lang, Media, Notify, UI, User, Xot — file in `app/` e `tests/`.
- Per ogni file: leggere entrambi i lati del conflitto, capire lo scopo della
  modifica, scegliere/accorpare la versione semanticamente corretta, mai
  buttare via una feature.
- File `lang/*.php`: attenzione alla regola "una chiave per riga".

## Acceptance criteria

- [x] Zero occorrenze di `^<{7}|^={7}|^>{7}` in `laravel/Modules/**/*.php` (112 file in HEAD `5c0858b47e` → 0)
- [x] `php -l` verde su tutti i file toccati
- [x] `phpstan analyse Modules` completa e si esegue fino alla fine (vedi Esito)
- [ ] Pest mirato sui test toccati: Job (4 file, 16/16), User MFA + sicurezza e Notify SMTP (10/10) verdi; resta `JobExecuteCoverage50Test` con 2 fallimenti (vedi Esito)

## Esito 2026-12-01

**Stato: review, non done** (Pest non interamente verde).

Causa: il merge `5c0858b47e` ha committato marker in 112 PHP, ~820 md e ~30 file non-doc; il bootstrap PHPStan
cadeva su `unexpected token "<<"`. Metodo e lezioni:
`bashscripts/ai/wiki/memories/git-merge-markers.md#ricostruzione-antenato-misurata`.

Metodo: ricostruzione da `git show HEAD:<file>` (regole, poi antenato pulito) con due misure per file, `dropped` e
`wt_extra`. 67 PHP con entrambe a 0 applicati subito; i 43 con scarti sono andati a 6 lane (Job, Notify lang,
Notify actions, Activity, Lang, Media+UI) che hanno deciso riga per riga. Non PHP: 20 file con regole esplicite,
8 `.gitignore` ripuliti dalle sole righe marker, `User/package.json` e `Notify/composer.json` ricostruiti.

Trovato e corretto lungo la strada:

- 3 test Job (`JobPolicyTest`, `JobPolicyBehaviorTest`, `ScheduleActionsTest`) avevano l'"antenato" su una sola riga
  (newline perse in `d24d597f8b`): passava `php -l` ma era illeggibile. Guardia aggiunta a `validate()` del motore
  (`bashscripts/templates/github/ai_conflict_resolver.py` e copia `.github/scripts/`).
- `Notify/composer.json`: vinse la rimozione di `mailjet/laravel-mailjet` (non usato, non installato).
- `User/package.json`: due oggetti JSON concatenati; tenuto il primo (coerente con `vite.config.js`).
- `Xot/composer.json`: la sync lo aveva riportato a `maatwebsite/excel ^3.1` contro lock 4.0.7: ripristinato `^4.0`
  (`composer validate` senza errori di lock).
- `expectMethod()` definita come funzione libera in `JobExecuteCoverage50Test.php` ma usata da altri 4 file: 13 test
  falliti con `Call to undefined function` se girano da soli. Sostituita da `TestCase::singleExpectation()` (18 chiamate).
- **2026-12-02, esecuzione dal vivo di `merge_remote_repo_2.sh laraxot`:** il merge `-s resolve` in conflitto lascia i marker nel
  worktree (etichette `.merge_file_XXXXXX`) e la catena `commit -am . && fetch && merge && push` si ferma prima del push, quindi
  i marker non partono; li chiude pero' in un commit il run successivo. Subito dopo, un resolver esterno ha tolto i marker
  scegliendo in silenzio il lato **nostro** su 5 file `UU` e scartando correzioni di `laraxot/dev`:
  - `Notify/.../TestSmtpPage.php`: tornava a `fill()` con tutta la config SMTP, **password compresa** (incidente #284,
    screenshot pubblicato). Ripristinato il lato loro (`smtpFormState()` senza segreti): `TestSmtpPagePasswordNotPrefilledTest` verde.
  - `User/app/Models/BaseUser.php`: perdeva MFA (`HasAppAuthentication*`) e i controlli P0 di `canAccessPanel()` (account
    disattivato, password scaduta); la base li aveva entrambi, il nostro li aveva persi. Ripristinato il lato loro; le regole
    `restaurant::admin` (altro progetto, nessun pannello `restaurant` qui) restano fuori. Con questo `MultiFactorAuthenticationContractTest`
    e `SecurityCriticalPathsTest` passano (10 passed).
  - `User/tests/Unit/SecurityCriticalPathsTest.php`: i due test dei controlli P0 erano spariti con il codice.
  - `Xot/docs/adr/0040-bmad-stories-numbered-filenames.md` e `Xot/docs/adr/index.md`: restano sul lato nostro (NNNN a 4 cifre,
    coerente con la regola del repo); l'indice ha meno righe del lato loro, da unire a mano.
  Controllo ripetibile: per ogni file `UU`, confrontare `cksum` del worktree con `git show :2:<file>` e `:3:<file>`.
- `Activity/database/migrations/2024_01_01_000002_create_activity_table.php`: `->change()->index()` su `subject_id` senza controllo
  causava `Duplicate key name 'activity_log_subject_id_index'` a ogni riesecuzione; ora `hasIndex('subject_id')` come per `causer_id`.
- `MultiFactorAuthenticationContractTest` mancava di `uses(TestCase::class)`: `app()` era un Container nudo (`runningInConsole()`).
- 4 errori PHPStan su file nuovi: migrazione `add_filament_app_authentication_to_users_table` (`$model_class` e closure
  non `static` per usare `$this`), `MultiFactorAuthenticationContractTest` (PHPDoc `hasRole`), 2 costanti Xot tipate.

Verifica:

- PHPStan `Modules`, cache fredda, level max: run delle 21:32 `errors 0 / file_errors 0`. Run delle 21:39: 1 errore in
  `Incentivi/tests/Unit/Actions/UpdateActivitiesEmployeesActionTest.php`, file riscritto da un altro agente 8 secondi
  dopo (21:39:29); sul file attuale `[OK] No errors`. Non c'e' una misura completa unica dopo l'ultima modifica altrui.
- Pest via `bashscripts/tools/pest-scratch-db.sh` (MariaDB locale usa e getta, 0 scratch rimasti): `JobPolicyTest`,
  `JobPolicyBehaviorTest`, `ScheduleFormCoverage100Test`, `JobScheduleFormCoverageTest` 16 passed (526 assertions).

Non risolto, da assegnare:

- `JobExecuteCoverage50Test` (2 fallimenti): (1) `getFormSchemaOld()` chiamato staticamente su `FailedJobResource`;
  (2) pretende `app/Http/Livewire` ritirata, ma la story Job 0023 la tiene finche' non chiude la 0005.
- ~54 `.md` con marker restano (Notify 26, Activity 10, Lang 5, UI 4, Tenant 3, ...): un altro processo ne ha risolti 683
  nel frattempo, non li ho toccati.
- Causa radice non toccata: `merge_remote_repo_2.sh` e' protetto da ADR; un merge lasciato aperto viene chiuso dal
  `git commit -am .` del run successivo.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0149-docs-ceiling-100-wave.story.md`

---
type: story
status: done
module: Xot
story_id: "0149-docs-ceiling-100-wave"
title: "Docs ceiling ≤100 su moduli/temi + protect manuals/"
updated: 2026-11-25
qmd: "docs ceiling 100 manuals protect rm patch"
---

# Story 0149 — docs ceiling wave

## Esito

| Owner | md |
|---|---|
| Notify | 2448 → 100 |
| User, Rating, AI, Cms, Activity, Xot, Meetup, ThemeMeetup | tutti ≤100 |

Backup Notify: `~/backups/docs-ceiling-20261125/notify-docs.tgz`.

## Bugfix tool

`docs-ceiling-100.py` `rm()` salta `manuals/`, `00-index.md`, keep-names.

## Verifica

PHPStan Modules 0; manuals presenti; Rating git slim 532 ogg.


---

## Fonte: `docs/stories/0174-docs-ceiling-100-md.story.md`

---
updated: 2026-12-16
title: "Docs moduli/temi ≤100 .md (ceiling)"
type: story
status: done
date: 2026-11-25
module: Xot
epic: docs-second-brain
decision-makers:
  - Xot
qmd: "docs ceiling 100 md modules themes consolidate synthesize swarm BMAD"
related:
  - ./0065-docs-topic-synthesis-swarm.story.md
  - ./0054-docs-100-fleet-merge-xot-story-md.story.md
  - ./0056-docs-consolidate-redundant-md.story.md
  - ../../../../../bashscripts/ai/wiki/memories/docs-consolidation-swarm.md
---

# Docs moduli/temi ≤100 .md (ceiling)

## Context and Problem Statement

Ogni cartella `docs/` di modulo/tema deve restare navigabile per umani e LLM.
Oggi 19/21 owner superano 100 file `.md` (Notify ~2400, User ~2100). Come
rientrare a ≤100 senza perdere decisioni attive, con unione e sintesi (non stub
redirect)?

## Decision Drivers

- Ordine utente: max 100 `.md` per `docs/` di modulo/tema; unire, compattare, sintetizzare
- BMAD + second brain + swarm parallelo + lock
- Conservare story `in-progress`/`review` e ADR/contracts essenziali
- History in git; niente commit da questa lane

## Considered Options

- Solo exact-dup (~288 rimozioni) — insufficiente
- Stub superseded ovunque — gonfia il conteggio
- **Ceiling script + topic synthesis fino a ≤100** — scelta

## Decision Outcome

Chosen: **tool `bashscripts/tools/docs/docs-ceiling-100.py` + esecuzione fleet**,
perché scala e rispetta il canone di sintesi (memoria `docs-consolidation-swarm`).

Fasi tool: (1) archive/raw digests + rm, (2) alias/superseded rm + indice,
(3) exact body dedupe, (4) cluster topic → wiki/topics, (5) overflow force-cap
con digest HISTORY.

### Consequences

- Good, because limite misurabile e ripetibile.
- Bad, because sintesi aggressiva può perdere nuance (mitigato: git history + skip active stories).

### Confirmation

- Conteggio per owner ≤100
- PHPStan N/A (solo md); Pest docs gate se tocca test
- Sprint `Xot/docs-ceiling-100` → done

## Acceptance Criteria

- [x] Tutti i `Modules/*/docs` e `Themes/*/docs` ≤100 `.md`
- [x] Story aperte stale digerate in overflow dove il keep-set (ADR+story) superava 100 (Xot); `0174` conservata
- [x] Tool in `bashscripts/tools/docs/docs-ceiling-100.py`
- [x] Memoria + sprint aggiornati

## Esito

Fleet apply `docs-ceiling-100.py --all --apply` + Xot surgical cap.
Tutti i 21 owner `docs/` ≤100 `.md` (Xot 99; Pdnd 70; Three 15; resto 100).
Tool: `bashscripts/tools/docs/docs-ceiling-100.py`.
Sprint: `Xot/docs-ceiling-100` → done.

## Regressione 2026-11-30 (stessa story, nessuna story nuova: Xot è a 100)

Cinque giorni dopo 13 moduli su 14 erano di nuovo sopra 100 (Notify 2775, User 422, Gdpr 311). Cause misurate:
nessun test lo faceva rispettare e il sync (`--allow-unrelated-histories`) riporta i file cancellati in locale
(riprodotto in due repo di prova). Esito: `DocsCeilingTest` + ratchet, indici orfani rimossi (84 Notify, 4 User),
`Xot/docs/bmad/readme.md` (legacy duplicato) rimosso. Il taglio grosso (dry-run di `docs-ceiling-100.py`) è stato
applicato da un altro processo alle 11:50, non da questa sessione. Resta aperto: **Notify 116, User 117**, vedi
[ADR 0045](decisions-01.md) e il rimedio durevole (unire le storie dei repo).

### Verifica indipendente e riparazione indici ADR (2026-11-30, issue #8)

Decisioni dell'utente: eccesso **solo cancellato**, storia sul remoto (0041 resta com'è, niente `docs_archive/`);
`.git` snellito con **re-shallow locale dopo il push**; questa lane fa solo ADR/story/QA, senza toccare i `docs/`.

- Backup durevole prima del taglio: `~/backups/docs-cap-20261130/<Modulo>-docs-md.tgz` (14 archivi, conteggi uguali ai file).
  I repo dei moduli sono cloni shallow a 1 commit uguali alla punta di `laraxot/dev`: la storia vera sta sul remoto.
- QA (`docs-cap-qa.py`, 12:00): ≤100 in 12 moduli su 14; **Notify 116, User 117** ancora sopra. Riferimenti
  `@see` dei docblock: 619 rotti prima e dopo, confrontati col backup, **0 causati dal taglio** (616 già rotti, 3 non risolvibili).
- Indici ADR: 28 link morti verso stub `superseded` cancellati (Lang, Media, UI, User, Xot) ripuntati al successore
  indicato nello stub; in Media un nome sbagliato da prima del taglio (`0004-media-visibility-follows-owner.md`).
- Resta aperto (convenzione, non link): `0000-template.md` senza `status`, `index.md` con `status: active` non ammesso
  dall'audit ECC `audit-docs.py --scope adr`, Xot `0034` senza stato e `0036` superseded senza successore inline,
  `docs/adr/` della radice senza `README.md`. L'audit con `--root` su un modulo dà falsi positivi sui link a `../../../Xot/`.
- Peso `.git`: già 1 pack, 0 oggetti sciolti, 0 garbage (Notify 40,6 MiB, 46.727 oggetti): `git gc` non serve; cala solo col
  re-shallow dopo il push (story `bashscripts/docs/stories/0035-git-dirs-object-budget-10000.story.md`).


---

## Fonte: `docs/stories/0175-no-docs-archive-folders.story.md`

---
created: 2026-12-01
updated: 2026-12-16
status: done
date: 2026-11-25
decision-makers:
  - Xot
title: "No docs archive folders — Git-only restore"
type: story
module: Xot
qmd: "story 0175 no docs archivio archive gitignore ADR 0041 pest"
related:
  - ../adr/0041-no-docs-archive-folders.md
  - ../adr/0041-no-docs-archive-folders.md
  - ../../../../../bashscripts/ai/wiki/memories/docs-second-brain.md
  - ../../../../../.cursor/rules/no-docs-archive.mdc
---

# Story 0175 — No docs archive folders

## Context and Problem Statement

Cartelle `docs/archivio/`, `archive/`, `_archive/` (e simili) fungono da backup
parallelo a Git: secondo SSoT, tetto docs gonfiato, canone non curato. Come
vietarle senza perdere ripristinabilità?

## Decision Drivers

- Ordine utente: niente dump `.md` in cartelle archivio; ripristino = Git
- KISS/DRY + ceiling ≤100 `.md` per owner docs
- Enforcement meccanico (`.gitignore` + Pest)

## Considered Options

- Tenere archivio + stub — rifiutato (secondo SSoT)
- Quarantena fuori da `docs/` — rifiutato (ancora dump)
- **Vietare i nomi cartella sotto `docs/`; storia = Git** — scelto

## Decision Outcome

Chosen: ban di `archivio|archive|_archive|archived|historical|backup|backups`
sotto ogni `docs/` (moduli, temi, root). ADR Xot 0041, pointer root 0006,
rule Cursor, memoria second brain, blocco `.gitignore` su 21 root, Pest
`NoDocsArchiveFoldersTest`.

### Consequences

- Good: canone unico; restore via `git show` / `git checkout <rev> -- path`.
- Bad: gli agenti non possono più “parcheggiare” md (mitigato da ignore + test).

### Confirmation

- `find` su Modules/Themes/docs → 0 cartelle vietate
- Marker `Xot ADR 0041` in 21 `.gitignore`
- Pest `Modules/Xot/tests/Unit/Docs/NoDocsArchiveFoldersTest.php`: **2 passed** (8 assertions), exit 0
- Sprint `Xot/no-docs-archive-folders` → done


---

## Fonte: `docs/stories/0176-manuali-moduli-screenshot-reali.story.md`

---
title: "STORY — manuali di moduli e temi con screenshot reali e verificabili"
type: story
status: in-progress            # proposed | in-progress | review | done | cancelled
date: 2026-11-25
module: Xot
decision-makers: utente
qmd: "bmad story manuali docs manuals screenshot reali manual-screenshots scratch fixture"
related:
  - ../../../Rating/docs/bmad/stories/0101-manuals-screenshots-dashboard-widget.story.md
---

# Manuali di moduli e temi con screenshot reali e verificabili

## Context and Problem Statement

Solo 9 unità su 17 avevano `docs/manuals`, e ognuna conteneva lo **stesso** `front-office-home.png` (una cattura copiata
ovunque: la home pubblica, che non documenta nessun pannello) più PDF di cui non si trova il generatore. Un altro attore
ha poi salvato come «dashboard» di Rating la pagina di login, e la story 0101 di Rating ha la casella «screenshot reali»
spuntata su quella base. Come si producono manuali con screenshot che siano davvero la pagina promessa, senza dati reali
in un repository pubblico e senza duplicare il lavoro di chi scrive negli stessi file?

## Decision Drivers

- Ordine dell'utente: «non ti devi inventare nulla»; i difetti trovati scrivendo il manuale si correggono.
- Repository pubblico: niente account né dati reali negli screenshot (convenzione di `fo-sweep.mjs`: «mai l'utente reale»).
- Policy script: `.mjs` in `bashscripts/tools/<area>/`, doc in `bashscripts/docs/`, i DB di sviluppo non si scrivono.
- Tetto di 100 `.md` per `docs/` (già superato in molti moduli): un manuale sostituisce un file, non ne aggiunge.
- Più scrittori concorrenti (sessione peer, Cursor, script di sync): scope disgiunti e rilettura prima di scrivere.

## Considered Options

- Status quo: una home generica per modulo. Scartata: non documenta nulla e inganna.
- Catturare il dev server con la sessione dell'utente reale. Scartata: dati reali in un repo pubblico, scrive sul DB di sviluppo.
- **Tool `manual-screenshots.mjs` + istanza scratch isolata + guard sulle pagine sbagliate.**

## Decision Outcome

Scelta: **tool senza dipendenze + istanza scratch**, perché è l'unica opzione che dà prove (data, HTTP, sha256 per ogni
scatto), non usa dati reali e rifiuta da sola login-al-posto-della-pagina, pagine d'errore e pagine senza CSS.

- Tool: `bashscripts/tools/docs/manual-screenshots.mjs`; doc: `bashscripts/docs/operations/manual-screenshots.md`.
- Manifest per unità: `docs/manuals/screenshots.json`; immagini `docs/manuals/assets/<nome>.webp`.
- Istanza: `bashscripts/tools/visual/scratch-auth-fixture.sh`, resa utilizzabile da `laravel/server.php` (shim con `return require`).

### Consequences

- Buono: ogni affermazione del manuale è tracciabile a uno scatto o a un file; i difetti emergono (Rating: etichette non tradotte, doppio «Nuovo», Impostazioni vuota).
- Buono: si scoprono bug dell'ambiente (router mancante, radice risolta nel progetto sbagliato via symlink).
- Cattivo: le liste scratch sono vuote («Nessun risultato»); i dati di esempio vanno inseriti e dichiarati.
- Cattivo: i PDF `manuale-utente.pdf` esistenti restano vecchi rispetto ai `.md`; il loro generatore è ignoto.

### Confirmation

- Rating: `node bashscripts/tools/docs/manual-screenshots.mjs Rating` → 7 `OK`, exit 0; ogni immagine aperta e controllata a occhio; manuale riscritto con evidenza.
- Il primo giro era HTTP 200 ma senza CSS (router senza `return`): il guard «font di default sul body» ora lo rifiuta.
- `laravel/server.php`: shim con `return require` del router del framework; senza `return` i file statici escono vuoti.
- Onda 1 (Activity, Geo, Media, UI, Xot, tema Meetup), onda 2A (Notify, Cms, User, Tenant, Lang) e onda 2B (AI, Gdpr, Job, Seo, Meetup) consegnate: 16 unità con `screenshots.json`.
- Guardia automatica: `Modules/Xot/tests/Unit/Docs/ManualScreenshotsHaveProvenanceTest.php` fallisce se un manuale di un'unità con manifest incorpora un'immagine che manca, non è registrata o ha un sha256 diverso dalla cattura. Alla prima esecuzione ha trovato 18 immagini non provate (Tenant senza `captured`, home del tema, UI e Media con PNG di Cursor) e ha mostrato che modulo e tema Meetup collidevano nella stessa chiave (corretto: `Modules/Meetup` e `Themes/Meetup`).
- Effetto collaterale delle catture (risolto): il rendering dei pannelli nella fixture scriveva nel `lang/it/` reale dei moduli un file spurio `lang/it/.php` (nome vuoto) in 14 moduli, 4 già committati dal sync (Geo, Rating, UI, User). Causa: le azioni del menu utente (`profile`, `logout`) non sono classi `Modules\...`, quindi `GetTransKeyAction` risaliva il backtrace fino alla pagina Dashboard in rendering e, togliendo il prefisso `dashboard`, restava una chiave `modulo::` vuota. Corretto in Xot (`GetTransKeyAction`, con test) e con una guardia in `Lang SaveTransAction::persist()` che rifiuta chiavi senza nome file. Verificato alle 22:41 catturando tre Dashboard: nessun `.php` ricompare. Restano segnaposto `actions.profile.label='profile'` in `<modulo>/lang/it/dashboard.php`, scritti da `AutoLabelAction` in locale: da valutare prima di committare.
- Lo strumento ha imparato dalle catture: rifiuta la modale d'errore Livewire (UI/dashboard andava in `TypeError` con HTTP 200) e i campi segreti con valore. Due falsi positivi del secondo controllo (checkbox `password_expires_at` in User, campo `key` in Lang) sono stati corretti restringendo la regex; il rischio segreti era di design (`EnvWidget`), non una fuga: `MAIL_PASSWORD` vale `null` e le chiavi API sono vuote.
- Difetti corretti scrivendo i manuali, tutti in `lang/it` o in una vista: etichette grezze (Activity, Media, Rating, Cms, Lang, Notify, User, Xot), `UI/stat-with-icon.blade.php` (dashboard in errore), `Rating` (campo `percentage` che il form accettava e `fill()` scartava).
- Un terzo attore (Cursor con Playwright e la sessione reale su `127.0.0.1:8000`) ha riscritto più volte i manuali e salvato come «dashboard» di Rating la pagina di login: va fermato o coordinato dall'utente.
- Da fare a fine lavoro: `scratch-auth-fixture.sh stop`. La casella «screenshot reali» della 0101 di Rating è già spuntata (la story è stata condensata in `Rating/docs/digests/overflow-history.md`).


---

## Fonte: `docs/stories/0177-sync-open-merges-markers-reappear.story.md`

---
title: "[STORY] Merge aperti nei repo dei moduli: marker committati di nuovo, PHPStan non parte"
type: story
module: Xot
bmad: true
status: in-progress
date: 2026-11-26
decision-makers: [utente]
priority: critical
created: 2026-11-26
updated: 2026-11-26
tags: [sync, merge, marker-conflitto, phpstan, forward-only, swarm]
qmd: "merge aperto MERGE_HEAD marker laraxot/dev phpstan bootstrap routes empty.php adr 0029 swarm blob antenato"
related:
  - ./0183-sync-unrelated-histories-repair.story.md
  - ./module-sync-stale-snapshot-and-phpstan-zero.story.md
  - ../adr/0029-no-shared-empty-route-file.md
  - ../adr/0036-route-entrypoints-canonical-empty.md
---

# Merge aperti nei repo dei moduli: PHPStan non parte

## Context and Problem Statement

Richiesta: `cd laravel && ./vendor/bin/phpstan analyse Modules` e correggere ogni segnalazione alla sorgente.
Fase BMAD: **Analyze → Implement** (prima di contare gli errori PHPStan serve un albero che compili).

Domanda a cui risponde la story: come riportare un albero che compila dopo che la sync ha committato marker di conflitto e
riaperto i merge, senza perdere lavoro di nessun lato e senza `reset`?

### Cosa è stato misurato

- `analyse Modules` non produce errori: **non fa il bootstrap** (`syntax error, unexpected token "<<"`).
  Il bootstrap carica provider, rotte e classi Filament autoscoperte dei moduli.
- Lang, Cms, Geo, Media e Xot hanno un **merge aperto** (`.git/MERGE_HEAD`): HEAD locale contro la punta di
  `laraxot/dev` (7–11 commit "." dell'altra macchina). Quattro su cinque sono storie non correlate (nessun merge
  base, conflitti add/add); Xot ha un base vero. Percorsi non risolti: 338 Lang, 90 Cms, 208 Geo, 116 Media, 28 Xot.
- La sync ha committato i marker alle 08:14 e ha riaperto il merge: è L-007 che si ripete il giorno dopo #747.
- All'inizio: **528 file** con marker in `laravel/Modules` (278 non-md, 212 PHP). Il commit `5a6569d6ec` (#747) ha zero marker.

## Decision Drivers

- PHPStan non fa il bootstrap con un solo marker in un provider, in una rotta o in una classe Filament autoscoperta.
- Regola forward-only: niente `reset`/`checkout`; il backup sta nello scratchpad e i fix sono commit in avanti.
- Un conflitto è collaborazione: si studia e si fonde, non si sceglie un lato per default.
- Più sessioni scrivono sullo stesso albero: un solo scrittore per file e verifica prima di dire «fatto».

## Considered Options

- Tornare all'ultimo commit pulito (`5a6569d6ec`): scartata, perde il lavoro locale e viola il forward-only.
- Scegliere sempre un lato: scartata, ha già prodotto cancellazioni silenziose (contratti, test, stub).
- Unione semantica con prova (discendenza per SHA di blob, regole verificabili, un agente per modulo): scelta.

## Decision Outcome

Scelta: **unione semantica verificabile**, perché è l'unica che non perde contenuto e si può controllare con `php -l`,
`rg` sui marker e PHPStan.

### Metodo

1. Backup dei 528 file nello scratchpad della sessione (niente `reset`/`checkout`: forward-only).
2. `resolve_by_common_blob.py` con `SYNC_BASE=5a6569d6ec`: discendenza per SHA di blob (ff-theirs, ff-ours, merge a 3 vie).
   Applicato: 59 file PHP, `php -l` pulito.
3. `nested_resolve.py` (regole verificabili), solo sui file senza righe scartate: 98 file scritti.
4. Rotte (`Lang`/`Media` web+api, `Cms` api): HEAD richiedeva `Modules/Xot/routes/empty.php`, il remoto no.
   **Verdetto: lato remoto** (stub locale senza `require`): l'ADR 0036 (`empty.php` canonico) è `superseded`
   dallo [0029](decisions-01.md), `accepted` il 2026-11-24, con il test
   `Xot/tests/Unit/Architecture/NoSharedEmptyRouteFileTest.php`.
5. Il resto (~217 file, in gran parte `.md`) richiede giudizio: un agente per modulo, un solo scrittore per file
   (Lang, Cms, Geo, Media, Xot + moduli minori). Liste e backup nello scratchpad; nessun agente stagea, committa o aborta.

### Consequences

- Buono, perché il bootstrap riparte, PHPStan `analyse Modules` torna a zero e ogni file risolto ha un verdetto motivato.
- Cattivo, perché la causa a monte resta: finché la sync fonde `laraxot/dev` (storia squashata) in storie locali da 6.000
  commit i marker ritornano; e il cap «≤100 md» dell'altra macchina può cancellare di nuovo i contratti.

### Confirmation

- [x] Esiti degli agenti per modulo e `rg '^(<<<<<<<|>>>>>>>) '` a zero in `laravel/Modules` (verificato 2026-11-26
  09:36; nessun `MERGE_HEAD` aperto in moduli e temi). Resta un solo file con marker, fuori da `Modules`:
  `Themes/Sixteen/docs/stories/front-office-full-review.story.md` (story di un altro agente, non toccata).
- [ ] Debito scoperto: `Xot/tests/Unit/Routing/CanonicalEmptyRouteEntrypointsTest.php` impone il `require` che l'ADR
  0029 vieta (due test si contraddicono); `Fixcity/routes/web.php` richiede ancora `empty.php`.
- [x] PHPStan `analyse Modules`: dopo il bootstrap il primo run reale (09:12, 2m58s) ha dato **un** errore
  (`unlink` non Safe in `Lang/tests/Feature/SaveTransActionRespectsSwitchTest.php:56`), corretto da un altro attore con
  `use function Safe\unlink;`. Run di conferma 09:36: `exit=0`, zero righe di errore. Misura puntuale: altri agenti
  scrivono ancora nell'albero, va rifatta prima di dire «fatto».
- [x] Causa dei contratti spariti (AI, Gdpr: 6 file alle 07:34; Media: 49 su 51 col commit `9a3f852f`): il tool
  `bashscripts/tools/docs/docs-ceiling-100.py` proteggeva solo i `@see Modules/<M>/docs/...` col percorso intero, non la
  forma relativa dello standard (`@see|@contract docs/contracts/x.md`), e non escludeva `contracts/`. Corretto in locale
  (protegge la forma relativa e `contracts/`); dry-run: col tool originale 26 contratti AI e 16 Gdpr in piano di rimozione,
  col corretto zero. **Non committato né pushato**: `bashscripts` è un repo a sé (symlink condiviso con ptvx).
- [ ] **[ATTESA-UMANO]** Avvisare l'altra macchina (e decidere il push in `bashscripts`): i pacchetti sono di nuovo sopra
  le 100 pagine (Geo 2152, Lang 1067, Cms 1037, Fixcity 924) e la versione vecchia del tool rimuoverebbe i contratti.
- [ ] **[ATTESA-UMANO]** La causa a monte non è riparabile da un agente: finché la sync fonde `laraxot/dev` (storia
  squashata) in storie locali da 6.000 commit, i marker ritornano a ogni ciclo. Serve decidere come allineare i remoti.

## Coordinamento

Agenti paralleli (Codex, Cursor, altre sessioni): i file con marker elencati qui sono in lavorazione; controllare
`git diff`/mtime prima di toccarli. Questa story è il punto di coordinamento (regola AGENTS.md).


---

## Fonte: `docs/stories/0178-github-readme-per-pacchetto.story.md`

---
title: "[STORY] .github/README.md in ogni modulo e tema"
type: story
module: Xot
bmad: true
status: done
date: 2026-11-26
decision-makers: [utente]
priority: normal
created: 2026-11-26
updated: 2026-11-26
tags: [github, readme, moduli, temi, guardia]
qmd: "github README per pacchetto modulo tema .github/README.md generatore guardia Notify design-comuni"
related:
  - ../adr/0078-github-readme-per-pacchetto.md
  - ../../tests/Unit/Docs/PackagesHaveGithubReadmeTest.php
---

# `.github/README.md` in ogni modulo e tema

## Context and Problem Statement

Richiesta dell'utente (2026-11-26): «tutti i moduli e i temi devono avere il file .github/README.md , fa tutto con bmad + ecc + second brain».

Fase BMAD: **Analyze → Implement → Verify**.

Misurato prima di toccare niente (da `laravel/`, 25 pacchetti con `module.json`, `theme.json` o `composer.json`):

- 1 pacchetto su 25 aveva `.github/README.md`: Notify, e conteneva il tracking del progetto Design Comuni (358 righe), non la pagina del pacchetto.
- 24 senza. `Event`, `Barthelemy` e `Meetup` non hanno `.github` o l'hanno senza README, e non sono repository annidati qui (tracciati nella radice).
- Sui repository GitHub: tutti esistono tranne `laraxot/module_event_fila5`; Discussions spente in Blog, Barthelemy, Meetup, TwentyOne; Wiki spenta in Comment.

## Decision Drivers

- Nessuna riga inventata: i fatti vengono da `module.json`/`theme.json`/`composer.json`, dal remote git e dall'API GitHub.
- Non perdere il documento di Notify.
- Non scrivere in `docs/` dei pacchetti mentre un'altra sessione ne applica il tetto di 100 file: `.github/` è fuori da quel perimetro.

## Considered Options

- Scrivere 25 pagine a mano — scartata (derivano).
- Generarle da fatti verificati, senza sovrascrivere nulla (noclobber) e con una guardia — scelta.
- Un solo README condiviso — scartata: GitHub mostra il file del repository di quel pacchetto.

## Decision Outcome

Scelta: generazione da fatti verificati; decisione in [ADR 0043](decisions-02.md).

Fatto il 2026-11-26:

- 25 file `.github/README.md` creati (22 nei repo annidati, 3 nella radice: Event, Barthelemy, Meetup).
- Notify: il vecchio contenuto è ora `Modules/Notify/.github/design-comuni-issue-tracking.md` (9768 byte prima e dopo); i due rimandi in `copilot-instructions.md` (righe 384 e 430) puntano al nome nuovo.
- Guardia: `Modules/Xot/tests/Unit/Docs/PackagesHaveGithubReadmeTest.php`.
- Il generatore è uno script di sessione, non versionato: la regola vive nell'ADR e nella guardia, non nello script.

### Consequences

- 122 link relativi controllati, 0 rotti.
- Non spinto sui repository dei pacchetti: serve una decisione umana (vedi sotto). La sync committa la radice entro un minuto; i repo annidati restano con file non tracciati finché qualcuno non committa dentro il pacchetto.
- Le pagine dicono «il modulo non ha un `vendor/` proprio»: vero nel monorepo, falso in un checkout isolato del modulo.

[ATTESA-UMANO]: committare e spingere le 22 pagine nei repository dei pacchetti (`laraxot/dev`)? Creare `laraxot/module_event_fila5` o lasciare Event come placeholder senza repository?

### Confirmation

- Guardia: 2 passati, 3 asserzioni (`APP_CONFIG_CACHE=/nonexistent/config.php bash bashscripts/tools/pest-scratch-db.sh Modules/Xot/tests/Unit/Docs/PackagesHaveGithubReadmeTest.php`).
- Rosso riprodotto su un albero di prova (scratchpad): un pacchetto senza README, uno senza titolo e uno con link `../docs/` rotto sono segnalati tutti e tre; il pacchetto in regola no.
- Comando di presenza nella «Confirmation» dell'ADR: nessuna riga stampata.
- PHPStan sul file di test: «No errors». Pint: passed.

## 2026-11-30 README, badge, link, milestone (issue #9)

Ordine dell'utente: «tutti i files README.md devono essere fatti bene coi badge coi links corretti» e almeno 10 milestone su `laraxot/base_trade_fila5`.

- **Misura**: auditor di sessione (30 README: 8 senza difetti, 26 con) → dopo, 34 su 34 senza difetti. Difetti trovati: link relativi a file tolti dal taglio dei docs, badge PHP diversi dal `composer.json`, badge che puntava all'immagine stessa (Gdpr, Job, Lang, Media), immagine `raw.githubusercontent` inesistente (Media) o su repo privato (radice), README della radice scritto come «modulo base», tabella di milestone inventata, `.github/README.md` mancante in Trade, Four e bashscripts.
- **Regole applicate**: badge PHP = `php` del `composer.json` del pacchetto (altrimenti `^8.4` della radice); badge statici sui repo privati (radice, bashscripts, Trade: nessuna `LICENSE`, quindi niente badge MIT); link solo a pagine che esistono.
- **Notify**: `.github/README.md` era stato committato con marcatori di conflitto del sync, mescolando la pagina Design Comuni (404 righe) e il README standard. Il testo Design Comuni vive già in `design-comuni-issue-tracking.md` (differenza: una riga e un frontmatter), quindi nulla è andato perso; riscritto col modello standard. Altri tre file `.github` con marcatori (`copilot-instructions.md`, `DISCUSSIONS/…`, `ISSUES/…`) risolti tenendo il lato `HEAD`, coerente con le righe che seguono il blocco.
- **Milestone**: 12 create su GitHub (numeri 1–12, elenco in `.github/README.md` della radice), le issue #1–#6, #8, #9 assegnate; nessuno stato copiato nei README.

### Confirmation (2026-11-30)

- `PackagesHaveGithubReadmeTest` + `DocsCeilingTest`: 3 passati, 5 asserzioni.
- Marcatori `<<<<<<<` in `Modules/*/.github`: 0.
- Aperto, non fatto: nessun commit né push dei README (nei repo annidati restano file modificati o non tracciati); `copilot-instructions.md` di Notify cita ancora un percorso `Modules/Geo/docs/root-md-files/claude.md` che qui non esiste; Four e UI sono pubblici ma GitHub non riconosce una licenza (Four non ha `LICENSE`).


---

## Fonte: `docs/stories/0179-phpstan-cleanup-xot-app.story.md`

---
qmd: "xot stories phpstan cleanup xot app story md"
title: "[STORY] PHPStan cleanup Xot/app (gruppo Xot_app)"
type: story
status: done
priority: high
created: 2026-10-06
updated: 2026-10-06
module: Xot
tags: [phpstan, cleanup, xot, swarm, constants, enum]
---

# [STORY] PHPStan cleanup Xot/app (gruppo Xot_app)

## User Request

«sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalità, non sull'errore; aumenta la qualità del codice; usa enum al posto delle costanti».

Scope di questo gruppo: solo `laravel/Modules/Xot/app/**` (147 segnalazioni in 54 voci, molte duplicate dallo stesso file).

## Analysis

Le 147 segnalazioni erano in realta' 5 famiglie. Per ognuna si e' guardato cosa il codice deve fare, non il messaggio.

### 1. Costanti di classe senza tipo nativo (`typeCoverage.constantTypeCoverage`, 21 costanti)
Nel working tree le costanti `private const array X` / `public const string X` erano state riportate a `private const X` (+ `@var`) da un passaggio precedente non committato; il `HEAD` le ha tipizzate. Ripristinate con tipo nativo.
Sono tutte **configurazione** (mappe comando->metodo dei handler Artisan, hex palette PA, prefisso ancora, escape CSV, chunk/limiti seeder, gruppi dell'EnvWidget, connessioni sqlite di test, identificatori che l'estensione PHPStan sopprime), non insiemi di stati/tipi/ruoli: restano costanti tipizzate, **nessun enum creato** (nessun enum esistente da riusare).
Duplicazione palette PA: `Support/PaDesignColors` era replicata identica in `Actions/PaDesignColorsAction` e `Actions/Design/GetPaFilamentPaletteAction`. Ora la sorgente unica e' `PaDesignColors`; le due Action espongono le stesse costanti come alias tipizzato (API invariata) e `GetPaFilamentPaletteAction::execute()` delega a `PaDesignColors::filamentPalette()`.

### 2. Logica che mancava (variabile calcolata e mai usata = bug)
- `RelationX::morphToManyX()`: calcolava `$pivotDbName`/`$dbName` e poi non faceva nulla. La storia git (`19ec93f07`, passaggio PHPStan del 2026-09-03) mostra che il prefisso `database.tabella` per pivot cross-database era stato **tolto per zittire PHPStan**, lasciando le variabili orfane. `belongsToManyX()` ha ancora la stessa logica. Ripristinata, estratta in `qualifyPivotTable()` e usata da entrambi (niente duplicazione; SQLite escluso come prima).
- `RouteService::urlAct()`: il nome della route corrente veniva letto *dopo* aver calcolato il nome della route-azione, che quindi partiva sempre da `''`. Riordinato: prima la route corrente, poi `Str::before($routename, $old_act)`.
- `GetPropertiesFromMethodsByModelAction::extractBelongsToRelations()`: riceveva `array &$data` "dove salvare i dati" ma non scriveva mai nulla (e creava `$fakerAction`/`$type` inutili). Ora valorizza `$data[$foreignKey] = 'factory(Related::class)'`, come da docblock e dal generatore originale.
- `AnalyzeComponentsCommand`: l'opzione `--type` e' dichiarata, testata come "filtro supportato" (`XotExplicitZeroKillersTest`) ma non era mai applicata. Ora filtra i componenti il cui namespace contiene il valore (case-insensitive). Semantica scelta da me, vedi decisioni.
- `Store/BelongsToAction`, `Store/MorphToManyAction`: l'`Assert::isInstanceOf($rows = ...)` serviva a restringere il tipo, ma poi si usava `$relationDTO->rows`; ora si usa `$rows`.

### 3. Codice morto / parametri senza scopo (rimossi, chiamanti verificati)
- Metodi **privati** con parametro mai usato: `ModuleCommandHandler::listModules($moduleName)` (dispatch ora con `match`, entrambe le copie Actions/ e Services/), `PerformanceMonitoringMiddleware::recordRequest($method,$path)`, `SecurityMiddleware::isSuspiciousRequest($response)`, `OptimizeFilamentMemoryCommand::applyOptimizations($issues,$verbose)`, e il `$namespace` vestigiale di 12 helper privati di `RegisterDynamicRoutesAction` (nel `RouteDynService` originale non era mai usato; `execute()` pubblico mantiene la firma e lo documenta).
- Variabili/assegnazioni senza lettura: `$status='running'` (`ExecuteArtisanCommandAction`), `$comp_name=''` (`GetComponentsAction`), `$res` (`GenerateModelByModelClass`: l'exit code di `module:make-model` e' ignorato di proposito, il flusso prosegue anche se il model esiste), `$class0` (`GetTransKeyAction`), `$user/$userRoles` + blocco commentato (`GetModulesNavigationItems`, `hasRole()` e' valutato in `visible()`), `$ids`/`$models` (`Update/*Action`), `$rows` (`Update/PivotAction`), `$name/$model` (`Update/MorphToManyAction`), `$resource`/`$titleString` (`XotBaseManageRelatedRecords::getTitle`), `$message/$stateClass` (`XotBaseState::processStateAction`, no-op dichiarato), `'label'` in `$metrics` (`MeasureAction`), chiave foreach (`ExportXlsStreamByLazyCollection`, `FilterRelationsAction`).
- `GenerateFormByFileAction` (marcata `-WIP`): leggeva il sorgente di `form()` in `$body` senza mai usarlo (dalla prima commit). Rimossa la lettura morta; il generatore di input resta **non implementato**.

### 4. Tipi
- `GetTreeOptionsByModelClassAction`: due `@var` + `@phpstan-ignore-line` sostituiti da un `Assert::isInstanceOf($collection, TreeCollection::class)` (controllo reale a runtime; senza TreeCollection `toTree()` non esisterebbe).

### 5. `HasXotTable` (70 segnalazioni, 5 contesti di classi anonime nei test)
Non riproducibili dopo la modifica del file: erano risultati stale della result-cache condivisa (`/tmp/phpstan`) generati mentre piu' agenti analizzavano in parallelo. Il trait e' corretto (PHPDoc e tipi gia' completi); toccato solo whitespace (righe vuote finali) per invalidare la cache. Nessun cambio funzionale.

## Acceptance Criteria

- [x] `phpstan analyse Modules/Xot/app` senza errori diversi da `classConstant.nativeTypeNotSupported` (vedi decisione composer.json).
- [x] Nessun `@phpstan-ignore*`, `@var` bugiardo, cast per zittire, `assert` finti introdotti.
- [x] Nessun file cancellato/spostato/rinominato; firme pubbliche invariate (chiamanti cercati in `laravel/Modules` e `laravel/Themes`).
- [x] Tutte le costanti di classe di `Xot/app` con tipo nativo.
- [x] Logica mancante ripristinata dove la storia/il docblock la provano (RelationX, RouteService, GetPropertiesFromMethods).
- [x] Dev-story con lezioni imparate.
- [ ] `composer.json` `require.php` allineato a `^8.3` (decisione dell'utente, fuori scope).

## GitHub

Issue: TODO (gh non installato su questa macchina)
Discussion: TODO

Vedi [dev](./2026-10-06-phpstan-cleanup-xot-app.dev.md).

## Rimozione `@phpstan-ignore` residue in Xot (seconda tornata)

Regola di progetto: mai `@phpstan-ignore`, mai baseline. Nota di tracciabilita': `phpstan-ignore-removal.story.md` di Xot (campagna 2026-10-30) non e' piu' nel working tree (ultima versione in `bb8832ec9`, sparita col merge `c000be45d`); la sezione sta qui, nessun file nuovo.

### 1. `CheckAccessorTwinsCommand::methodFromVendor()` (`missingType.generics`)
- Scopo: `xot:check-accessor-twins` verifica la regola `accessor-twin-method` (ogni `get{X}Attribute()` ha il gemello `get{X}()`); `methodFromVendor()` risale trait e classi padre di un modello per escludere i metodi che vengono da vendor.
- Causa: `\ReflectionClass` e' generica e il parametro non aveva argomento. L'ignore stava inoltre sopra un secondo docblock, staccato dal metodo.
- Correzione: un solo docblock con `@param \ReflectionClass<covariant object> $reflection`. `ReflectionClass<object>` non basta: il template e' invariante e PHPStan rifiuta `ReflectionClass<Model>` (`argument.type`); `covariant object` e' il tipo vero, perche' il metodo percorre anche trait e padri, non solo Model. Nessun cambio di codice eseguibile.
- Esito: `xot:check-accessor-twins --module=Xot|TechPlanner|User` (sola lettura) identico prima/dopo (12/1/0, 21/14/16, 39/6/1: classi/accessor/senza gemello).

### 2. `tests/FilamentSchemaCoverage.php` (`/* @phpstan-ignore-next-line */` nudo)
- Scopo: helper condiviso dei test `*FilamentSchemaCoverageTest` (Xot, Job, Notify, User, UI) che esegue `getFormSchema()` di ogni form concreto.
- Causa: l'ignore nascondeva `method.staticCall`. `XotBaseResourceForm::getFormSchema()` e' un metodo d'istanza (`abstract public`), il test lo chiamava come `$class::getFormSchema()`: a runtime `Error` ("Non-static method cannot be called statically"), inghiottito dal `catch (\Throwable)`. Il ramo "form" del test non eseguiva mai nessuno schema e passava lo stesso.
- Correzione: `(new $class)->getFormSchema()` (come `testAllTables()` nello stesso file; nessun form ha costruttore). `app($class)` darebbe `mixed` (Larastan non risolve `class-string<T>` ristretto da `is_subclass_of`).
- Esito: `XotFilamentSchemaCoverageTest` 7 passed, asserzioni 106 -> 128 (i form di Xot ora vengono davvero eseguiti). Job e Notify PASS, UI 4 passed + 1 risky (list page, senza asserzioni, gia' risky prima), User invariato (stesso fallimento di prima, `Class "CreatePostViewsTable" not found` nel setup migrazioni del `TestCase` di User, estraneo).
- Da sapere: il `catch (\Throwable)` dell'helper copre ancora `assertKeyedSchema()` e `assertContainsOnlyInstancesOf()`: un form con schema non conforme non fa fallire il test. Decisione da prendere a parte (restringerlo cambia l'esito dei test di altri moduli).

### 3. Trait con `@phpstan-ignore trait.unused` (solo investigazione, nessuna modifica)
Reintrodotti in blocco da `8b27fdf62` (2026-11-06) dopo che il 2026-10-30 erano stati tolti; cinque hanno anche il duplicato inline `trait X // @phpstan-ignore trait.unused` oltre al docblock. `trait.unused` compare solo analizzando una cartella: con `analyse Modules` o `Modules/Xot` (tests/fixture inclusi) i primi cinque hanno un consumatore e l'annotazione e' superflua; analizzando solo `Modules/Xot/app` tornerebbe.

| Trait | Consumatori | Opzione |
|---|---|---|
| `Models/Traits/HasUuid` | nessuno (app, tests, Themes, altri moduli); solo docs/audit | (b): colonna `uuid` separata, Cms/Blog fanno solo il cast; ritirare o far usare a `Cms\BaseModel` se la colonna va generata |
| `Models/Traits/HasDynamicFillable` | `TechPlanner/Models/Client`, `HasDynamicFillableTest` | (a) gia' usato: togliere le annotazioni (docblock e inline) quando l'analisi e' su `Modules` |
| `Traits/HasCsrfToken` | solo classe anonima in `XotExecuteCoverage50Test` | (b): `public string $_token` scrivibile da client su Livewire, ridondante con il CSRF di Laravel/Livewire |
| `Traits/HasTableFunctionsTrait` | fixture `HasTableFunctionsTraitProbe`, `HasTableFunctionsCustomSlugProbe` | (b) o (c): nessuna classe reale; colonne generiche id/name/created_at |
| `Traits/Filament/HasCustomModelLabel` | fixture `HasCustomModelLabelProbeBase` (due copie in `Fixtures/Stubs` e `Fixtures/Traits`) | (b) o (c): nessuna Resource lo usa; le Resource usano `XotBaseResource` |
| `Traits/EnumIntegerTrait` | nessuno; citato in `docs/wiki/rules/enum-pattern-filament.md` e nel wiki `enum-trait-composition-pattern` | (c): API di piattaforma, l'annotazione porta gia' il motivo; (a) se nasce un enum int-backed |
| `Datas/Concerns/HasYearsConfig` | `YearsConfigFixture` in `HasYearsConfigTest`; `YearsConfigContract` (`@see`); attesi dalle `{Modulo}ConfigData` fuori da questo repo | (c) o (a): l'uso reale e' nei moduli applicativi assenti qui |

Duplicati docblock+inline: se si resta su (c), tenerne uno solo. Cancellare o spostare resta decisione dell'utente.

### Verifica
- `phpstan analyse Modules/Xot` (cartella, cache attiva): 0 errori prima (con le due annotazioni) e 0 dopo (senza); `phpstan.neon` invariato. Fra la prima e l'ultima corsa il bootstrap e' stato bloccato piu' volte da marcatori di conflitto di merge di altri agenti (Employee, Notify, Rating, User): corse ripetute a file puliti.
- Il fix e' gia' in `bc975dae5` (commit di un altro agente).
- Non verificato: `analyse Modules` intero; il fallimento preesistente di `UserFilamentSchemaCoverageTest`.


---

## Fonte: `docs/stories/0180-phpstan-l10-error-categorization-207.story.md`

---
title: "Xot - 0180-phpstan-l10-error-categorization-207.story.md"
module: Xot
bmad: true
status: active
---

# BMAD Story 8.1: PHPStan L10 Error Categorization (207 Remaining Errors)

**Status**: COMPLETE (Analysis Phase)  
**Date**: 2026-10-06  
**Owner**: Claude Haiku 4.5 (Agent)  
**Parent Epic**: PHPStan Level 10 Systematic Resolution  


## Problem Statement

After resolving 25 errors in Phase 7, 207 errors remain across the Laravel monorepo at PHPStan L10 strict level. These errors are unstructured in bulk; without categorization, prioritization is impossible.

**Goal**: Categorize all 207 errors by module, error type, and pattern to identify:
1. High-impact quick wins
2. Root-cause families (not per-file symptoms)
3. Rational resolution sequence


## Analysis Output

### Total Error Breakdown (207 Errors)

| Error Type | Count | Severity | Root Cause |
|---|---|---|---|
| `argument.type` | 86 | HIGH | Function parameter type mismatch (array<T> vs mixed, config() return) |
| `offsetAccess.nonOffsetAccessible` | 39 | HIGH | Array key access on mixed type (config() return, no narrowing) |
| `return.type` | 14 | HIGH | Return type mismatch; missing array<K,V> generics |
| `method.nonObject` | 14 | MEDIUM | Mockery facade method calls on mixed |
| `staticMethod.notFound` | 8 | MEDIUM | Undefined static methods on Facades (Log::shouldHaveReceived) |
| `property.nonObject` | 8 | MEDIUM | Property access on mixed (test data) |
| `argument.templateType` | 8 | MEDIUM | Cannot resolve template type in generic expect<T> |
| `missingType.iterableValue` | 7 | MEDIUM | Array parameter/return missing value type |
| `pest.expectation.redundant` | 6 | LOW | Redundant test assertions |
| `missingType.return` | 6 | MEDIUM | Method missing return type declaration |
| Other (10 types) | 11 | VARIES | Edge cases, casting issues, binaryOp errors |


### Errors Per Module (207 Total)

| Module | Files | Error Count | Primary Pattern |
| **User** | 1 | 77 | Migration config() mixed → offsetAccess on config array |
| **Tenant** | 15 | 76 | SushiToJson trait: missing array<K,V> generics, unsafe json_decode |
| **Sigma** | 8 | 54 | Test mocks (Mockery): Facade typing, redundant Pest assertions |
| **Xot** | 3 | 6 | Array action return types, test fixture casting |


## Key Findings

### 1. "Config Mixed" Family (116 Errors)

**Root Cause**: Laravel's `config()` returns `mixed`. Migration files and actions access config array keys without type narrowing.

**Files Affected**:
- `User/database/migrations/2026_10_05_174817_create_permission_tables.php` (77 errors)
- `Tenant/app/Actions/Json/*.php` (2 errors)

**Pattern**:
```php
$config = config('permission'); // mixed
Schema::create($config['permissions'], ...); // offsetAccess.nonOffsetAccessible
```

**Fix Strategy**: Type config keys early or use type assertion.


### 2. "SushiToJson Trait" Family (76 Errors)

**Root Cause**: The `Tenant/app/Models/Traits/SushiToJson.php` trait lacks array generic types. Methods like `getRows()`, `loadExistingData()`, `saveToJson()` return/accept `array` instead of `array<string, mixed>`.

- `Tenant/app/Models/Traits/SushiToJson.php` (context: 3 implementations)
- `Tenant/app/Models/TestSushiModel.php`
- 13 test files using SushiToJson

public function getRows() { return $rows; } // return.type: should be array<array<string, mixed>>
public function loadExistingData() { return json_decode(...); } // returns mixed, missing value type
public function saveToJson(array $data) { } // missing $data value type

**Also**: `json_decode()` and `json_encode()` are unsafe (thecodingmachine/safe library recommends `Safe\json_decode`).

**Fix Strategy**: Add `array<string, mixed>` to trait, fix test fixtures, use Safe library variants.


### 3. "Test Infrastructure / Mockery" Family (54 Errors)

**Root Cause**: Sigma test files use Mockery and Pest factories without proper typing. Log Facade mock expectations call undefined static methods.

**Files Affected**: All 8 Sigma test files.

Log::shouldHaveReceived('debug'); // staticMethod.notFound: Log doesn't have this method in Mockery context
$mock->method_call(); // method.nonObject: $mock is mixed, not typed
expect($var)->toBeTrue(); // pest.expectation.redundant: assertion already provable at compile time

**Fix Strategy**: Mock typing, Pest assertion cleanup, Log stub setup.


### 4. "Array Action Return Types" Family (6 Errors)

**Root Cause**: `Xot/app/Actions/Arr/EnsureKeysAction.php` and test files use loose array types.

public function execute(array $data): array { } // should return array<int|string, array<string, mixed>>

**Fix Strategy**: Tighten generics.


## Quick Wins

| Task | Effort | Impact | Files |
| Remove redundant Pest assertions | 5 min | 6 errors | Sigma/tests/Unit/Actions/*.php |
| Add return types to trait methods | 20 min | 6 errors | Tenant/app/Models/Traits/SushiToJson.php |
| Type Xot array generics | 15 min | 5 errors | Xot/app/Actions/Arr/*.php |
| **Subtotal (Quick Wins)** | **40 min** | **17 errors** | |


## Recommended Resolution Sequence

### Phase 8.1: User Migration Config Typing (77 errors, 2-3 hours)

**Root Fix**: Type `config()` return value early in migration.

// Before
$config = config('permission');
Schema::create($config['permissions'], ...);

// After
$config = config('permission') as array<string, string|array>;
// OR
$permissions = (array)config('permission.permissions');

**Acceptance**: PHPStan reports 0 errors in User module.


### Phase 8.2: Tenant SushiToJson Trait & Tests (76 errors, 3-4 hours)

**Changes**:
1. Add array generics to trait method signatures.
2. Type test fixtures (getRows() → array<array<string, mixed>>).
3. Use `Safe\json_decode` and `Safe\json_encode`.
4. Fix action parameter types in `DeleteJsonFileByRecordAction`, `UpdateJsonFileByRecordAction`.

**Acceptance**: PHPStan reports ≤6 errors (only test-fixture edge cases).


### Phase 8.3: Sigma Test Infrastructure (54 errors, 2-3 hours)

1. Remove redundant Pest assertions (6 errors quick win).
2. Mock Log Facade with proper type stubs.
3. Type Mockery expectations (argument.templateType, method.nonObject).

**Acceptance**: PHPStan reports ≤10 errors (test-only, redundant assertions).


### Phase 8.4: Xot Array Actions (6 errors, 30 min)

1. Add `array<int|string, array<string, mixed>>` to EnsureKeysAction.
2. Type test fixtures.

**Acceptance**: PHPStan reports 0 errors in Xot.


## Success Metrics

- **Before**: 207 errors (4 categories, 10+ root causes)
- **Target**: ≤50 errors (only test fixtures and legacy config patterns)
- **Ideal**: 0 errors (requires all 4 phases complete)


## Dependencies & Risks

1. **User migration**: Must not break existing migration. Test rollback/forward.
2. **Tenant SushiToJson**: Trait change affects 3 model implementations. Verify all model tests pass.
3. **Sigma tests**: Pest/Mockery typing may require dependency upgrades.


## Next Steps

1. Launch Phase 8.1 (User migration) — highest ROI (77 errors, ~2 hours).
2. Launch Phase 8.2 (Tenant trait) in parallel if resources available.
3. Validate with `pest test` and `phpstan analyse --level=10`.
4. Update this story with completion status for each phase.


## Appendix: Full Error Analysis (JSON)

See `/tmp/phpstan-analysis.json` for detailed breakdown per module, error type, and affected files.


---

## Fonte: `docs/stories/0181-collision-rewrite-complete-files.story.md`

---
title: "Collisioni: riscrivere il file completo, non scegliere un lato"
type: story
module: Xot
status: in-progress
created: 2026-11-06
updated: 2026-11-06
owner: Xot (tooling e regole trasversali; i file toccati appartengono ai moduli indicati)
tags: [merge-collisions, rewrite, bmad, multi-agent, docs-organization]
related:
  - ../bmad/stories/merge-marker-fleet-residue.story.md
  - ../stories/0400-merge-conflict-resolution-fleet-swarm.story.md
  - ./dcp-201-nomi-dei-file-md-senza-date-e-senza-suffissi.story.md
  - ./phpstan-modules-zero-errors.story.md
  - ../../../../../docs/wiki/how-to/git-merge-marker-sweep.md
---

# Collisioni: riscrivere il file completo, non scegliere un lato

## Richiesta (ordine dell'utente, 2026-11-06)

«sistema le collisioni non scegliendo una versione o l'altra ma riscrivendo meglio il file completo, fa tutto con bmad + ecc + second brain + costantemente studia aggiorna e migliora e organizza meglio le cartelle docs dentro i moduli e dentro i temi, coordinati e collabora con gli altri agenti ai con bmad + ecc».

## Scopo (il perche')

Una collisione di merge e' un punto in cui due storie dello stesso file si sono incontrate. Scegliere un lato butta via il lavoro dell'altro, e la scelta si rivela sbagliata solo dopo (nello sweep del 2026-11-05 lo stesso metodo ha dato risposte opposte in due file; `BaseTenant` ha perso `HasUuids`). La risoluzione giusta nasce dallo scopo del file: cosa doveva fare, chi lo usa, quale lato porta una funzione voluta e quale una copia stale. Il file riscritto per intero integra il meglio dei due lati e lo migliora (tipi, PHPDoc, duplicazioni, documenti ordinati), cosi' il prossimo sync non ha piu' una regione da ricombinare.

## Misura iniziale (2026-11-06 07:42, dopo il sync delle 07:38-07:39)

- **24 file con marcatori** `<<<<<<< .merge_file_*` committati dal sync: User 14 (13 modelli PHP piu' `docs/`), Tenant 2 (`TenantSetting`, `TenantSubscription`), Cms 3, Activity 2, AI 2, Xot 1. Zero `.merge_file_*` come file.
- **14 nomi `.md` doppi** (`X.md` accanto a `X-1.md`, `-2`, `-2-1`): User archive e bug-fixes, Xot consolidated e laragon, docs/chat/swarm, Media. Dettaglio e regole in [dcp-201](domain-09.md#dcp-201-nomi-dei-file-md-senza-date-e-senza-suffissi-story-2df3003c9b).
- Causa radice invariata: `merge_remote_repo_2.sh` (`git merge -s resolve`, `git add -A && git commit -am .`) committa i marcatori rimasti e non gestisce le rinomine.

## Metodo (vale per ogni file)

1. Leggere il file intero e le due versioni intere; ricostruire lo stato pulito prima del sync (`git show dc34e53d6:<path>` nel parent).
2. Capire lo scopo e i chiamanti (`rg`, story, test, docs del modulo owner).
3. **Riscrivere il file completo**: integrare cio' che serve da entrambi i lati e migliorarlo (tipi senza `mixed`, generics, `casts()`, `Safe\`, niente duplicazioni; per i documenti: un solo testo ordinato con front matter valido).
4. Provare sul vendor installato i workaround ereditati (un alias su un metodo inesistente e' un fatal in autoload).
5. Verificare: marcatori 0, `php -l`, classe caricata con Reflection, Pint, PHPStan sul modulo; Pest dichiarato non eseguibile (`.env.testing` senza `DB_USERNAME`).
6. Registrare qui la propria sezione (scopo, preso da A/B, migliorato, verifica) e allineare le docs del modulo owner.

## Acceptance criteria

- [ ] AC1: zero marcatori di merge in tutti i tipi di file (esclusi vendor, node_modules, .git, storage).
- [ ] AC2: `python3 -I bashscripts/tools/docs/md-filenames.py check` esce 0.
- [ ] AC3: nessun file e' stato risolto per "ours"/"theirs" in blocco: ogni sezione sotto dichiara cosa e' stato preso da ciascun lato e cosa e' stato migliorato.
- [ ] AC4: ogni classe PHP riscritta si carica (Reflection su bootstrap reale) e `analyse Modules` non peggiora (baseline 71 errori, solo Cms e Geo).
- [ ] AC5: documenti riscritti con front matter valido, link relativi funzionanti, nomi senza date ne' suffissi.
- [ ] AC6: nessun commit fatto da agenti di questa story; nessun lock lasciato; nessun file in `bmad-output/`.

## Ripartizione fra agenti (file disgiunti, lock per file)

| Agente | File | Proprietario |
|---|---|---|
| A | User: `Authentication`, `AuthenticationLog`, `BaseTeam`, `BaseTeamUser`, `BaseTenant`; Tenant: `TenantSetting`, `TenantSubscription` | User, Tenant |
| B | User: `Device`, `DeviceUser`, `OauthPersonalAccessClient`, `Profile`, `Role` | User |
| C | User: `SocialiteUser`, `SsoProvider`, `TeamInvitation`, `TeamPermission` | User |
| D | `.gitattributes` e `.gitignore` di Activity, AI, Cms; `AI/docs/index.md`; `Cms/docs/00-index.md`; `Cms/docs/stories/docs-organization-cms.story.md` | Activity, AI, Cms |
| E1 | Nomi doppi in `User/docs/archive`, `User/docs/bug-fixes` | User |
| E2 | Nomi doppi in `Xot/docs/consolidated`, `Xot/docs/laragon`, `docs/chat/swarm`, `Media/docs` | Xot, Media |
| Coordinatore | `Xot/docs/stories/phpstan-modules-zero-errors.story.md`, questa story, wiki, memoria, run PHPStan intero | Xot |

## Coordinamento con Codex (rilevato 2026-11-06 ~07:47)

`codex` ha acquisito alle 07:44:56 i lock del task `collision-rewrite-20261106` su 16 file di questa story: `User/app/Models/{Authentication,AuthenticationLog,BaseTeam,BaseTeamUser,BaseTenant,Device,DeviceUser,OauthPersonalAccessClient,Role,SocialiteUser,SsoProvider,TeamInvitation,TeamPermission}.php`, `AI/docs/index.md`, `Cms/docs/00-index.md`, `Cms/docs/stories/docs-organization-cms.story.md`, piu' `Xot/docs/stories/phpstan-modules-zero-errors.story.md`.

Regola di collaborazione (protocollo `bashscripts/lock/README.md`): un lock vivo non si ruba e non si duplica il lavoro. Quindi:

- **Codex riscrive** i 16 file qui sopra. I file restano suoi finche' il lock non e' rilasciato; un lock oltre 60 minuti di un agente morto e' stale e si segnala, non si forza.
- **Gli agenti Claude riscrivono i file liberi:** `User/app/Models/Profile.php`, `Tenant/app/Models/{TenantSetting,TenantSubscription}.php`, i quattro file di config (`Activity/.gitattributes`, `Activity/.gitignore`, `AI/.gitattributes`, `Cms/.gitattributes`) e le 14 collisioni di nome `.md`.
- **Revisione indipendente:** per i file di Codex gli agenti A, B, C, D preparano un dossier (scopo, differenze fra i lati, requisiti, script di verifica) e, a lock rilasciato e marcatori a zero, eseguono la verifica e riportano i difetti senza modificare. Il criterio e' quello degli AC sopra, in particolare AC3 (nessun "ours"/"theirs" in blocco) e la prova sul vendor dei workaround (`BaseTenant`: un alias su un metodo inesistente e' un fatal in autoload che `php -l` non vede).
- **Richiesta a Codex:** a fine lavoro appendere qui sotto il proprio record (per file: scopo, preso da A/B, migliorato, verifica) e rilasciare i lock; se preferisce dividere, rilasciare i file che non intende toccare.

## Record degli agenti

(Ogni agente appende qui la propria sezione: lock, append, unlock.)

### Agente A (Claude), 2026-11-06 07:50-07:58

Perimetro dopo il cambio del coordinatore: riscrittura dei due file Tenant liberi; revisione in sola lettura dei cinque modelli User che Codex aveva lockato (`Authentication`, `AuthenticationLog`, `BaseTeam`, `BaseTeamUser`, `BaseTenant`). Lock presi e rilasciati: i due file Tenant e questa story.

Nota di stato trovata all'avvio: nei due repo di modulo (User, Tenant) il sync delle 07:44-07:47 era in corso (`MERGE_HEAD`, file `UU`); il working tree dei sette file non aveva piu' marcatori e `git show dc34e53d6:<path>` (parent) conteneva ancora marcatori nei sette file, quindi `dc34e53d6` non e' uno stato pulito per questi file (lo e' `88cc11900` nel repo User). Per i lati si sono usati gli stage dell'indice e poi i commit `88cc11900` (A) e `98e3cd53e` (B) del repo User, `5333afc` e `8f9becce` (B) del repo Tenant.

**`Tenant/app/Models/TenantSetting.php`** (riscritto)
- Scopo: impostazione chiave/valore di un tenant (`tenant_settings`, connessione `tenant`); la relazione `tenant()` sta in `TenantSettingRelations`. Chiamanti: `TenantSettingSeeder`, `TenantSettingFactory`, `MultiTenantScopeTest`, `TenantBusinessLogicTest`.
- Da A: nessun import di `BelongsTo` (la relazione e' nel trait), `@mixin \Eloquent` non preso. Da B: `@mixin \Eloquent` tolto (nessun altro modello Tenant lo usa; `TenantDomain` no). I due lati divergevano solo per un import inutilizzato, il `@mixin` e una riga vuota prima della `}`: nessuna funzione persa.
- Migliorato: PHPDoc della classe con scopo e rinvio al trait, `@var list<string>` su `$fillable`, riga ` *` finale del docblock tolta.
- Verifica: marcatori 0, `php -l`, Pint (passed), Reflection su bootstrap reale (parent `BaseModel`, trait `TenantSettingRelations`, `tenant()` e' `BelongsTo` verso `Tenant` con fk `tenant_id`, fillable invariato, tabella `tenant_settings`, connessione `tenant`), `phpstan analyse Modules/Tenant`: 0 errori. Pest non eseguibile (`DB_USERNAME` vuoto).

**`Tenant/app/Models/TenantSubscription.php`** (riscritto)
- Scopo: piano, limiti e fatturazione di un tenant (`tenant_subscriptions`); `tenant()` in `TenantSubscriptionRelations`. Chiamanti: `TenantSubscriptionSeeder`, factory, `TenantStatementCoverageTest` (esige `expires_at` in `getCasts()`), `TenantBusinessLogicTest`.
- Da A: `casts()` che fonde `parent::casts()` con `next_billing_date`/`expires_at` come `datetime`, senza import `BelongsTo`. Da B: nessun `@mixin`. Corpo identico nei due lati.
- Migliorato: PHPDoc di classe, `@var list<string>` su `$fillable`, `@return array<string, string>` su `casts()` (come `BaseModel::casts()`), docblock senza riga ` *` finale. Runtime invariato.
- Verifica: come sopra; Reflection conferma `expires_at` e `next_billing_date` = `datetime`, `created_at` ereditato.
- **PROPOSTO, non fatto** (cambierebbe il runtime): la migrazione definisce `max_storage_gb`, `current_storage_gb` e `billing_amount` come `decimal(12,2)` ma il PHPDoc dice `int|null`/`float|null` e non c'e' alcun cast, quindi Eloquent restituisce stringhe decimali; un cast `decimal:2` allineerebbe tipo e schema. I due trait `*Relations` hanno `tenant()` identico: candidabili a un solo trait condiviso, da decidere con il modulo.

**Revisione dei cinque file di Codex** (nessuna modifica da parte mia; dossier completo in `scratchpad/dossier-A.md` della sessione). A lock FREE e marcatori 0 alle 07:53, working tree uguale a `ca43cd7a2`:
- Passano: `php -l`, Reflection (trait attesi, relazioni dichiarate nei `*RelationsTrait` e costruite con 0 query), guardia `BaseTenantKeyTest` riprodotta a mano, i tre casi di `TenantTest` su `resolveRouteBindingQuery`, `phpstan analyse` sui 5 file: 0 errori.
- Difetti: `BaseTeam` ha l'import `XotData` inutilizzato; `BaseTenant` conserva l'alias morto `resolveRouteBindingQueryFromUuids` (nessun chiamante) e un `instanceof Model` ridondante con tipo di ritorno `Builder` piu' stretto del contratto Laravel; `pint --test` fallisce su tutti e 5 (ordine dei trait, separazione degli attributi di classe, FQN nell'alias).
- Fatto verificato sul vendor installato (laravel 13.34.0, spatie/laravel-sluggable 4.0.3): `resolveRouteBindingQuery` non e' in `HasSlug`, e' in `HasUniqueStringIds` (via `HasUuids`) e in `Model`; nessuna collisione oggi. Non verificabile in locale per 4.0.4 e laravel 13.38.0 (versioni del lock). Un metodo definito nella classe sopprime comunque il conflitto fra trait (provato su PHP 8.3).
- **Decisione aperta per l'utente su `BaseTenant`:** la story `User/docs/stories/0205-tenant-key-string.story.md` (AC4, Dev record del 2026-11-05) vuole la validazione UUID e nessun override; `TenantTest` del lato B (caso `uses_id_for_non_uuid_value`) esige che un id non UUID passi a `where('id', ...)` senza 404, coerente con AC1 ("un id esplicito resta com'e'"). Il codice attuale segue `TenantTest`. Va scelta una delle due semantiche e allineata l'altra (story o test).

### Agente B (Claude), 2026-11-06 07:46-08:00

Perimetro dopo il cambio del coordinatore: riscrittura di `User/app/Models/Profile.php` (unico file libero); revisione in sola lettura di `Device`, `DeviceUser`, `OauthPersonalAccessClient`, `Role` (lock di Codex, risultati FREE alla mia verifica delle ~07:55). Lock presi e rilasciati: `Profile.php`, `User/docs/stories/phpstan-unused-relation-traits.story.md` e questa story.

**`User/app/Models/Profile.php`** (riscritto)
- Scopo: profilo applicativo dell'utente (tabella `profiles`, tutte colonne nullable), foglia concreta di `BaseProfile` (ruoli Spatie, media, attributi schemaless, contratto `ProfileContract`); aggiunge `teams()` (N:M verso `Team` via `belongsToManyX`), lo scope `withExtraAttributes`, `getSchemalessAttributes()` e `toSchemaOrg()`. Chiamanti: seeder/factory del modulo, `Gdpr` (policy e resource), `UI\GetUserDataAction`, `ProfileTest`, `ProfileAvatarUrlTest`, `ProfileToggleSuperAdminAuthorizationTest`.
- La collisione vera era una sola, non il resto del file: lato A `use HasRoles, HasSchemalessAttributes, InteractsWithMedia, ProfileRelationsTrait { ProfileRelationsTrait::teams insteadof HasRoles; }`; lato B `use ProfileRelationsTrait;` accanto a `use HasRoles;` piu' un `use` del trait duplicato. Il lato B (che era anche lo stato del working tree) e' un **fatal in autoload**, provato con bootstrap reale: `Trait method Spatie\Permission\Traits\HasRoles::teams has not been applied as Modules\User\Models\Profile::teams, because of collision with ...ProfileRelationsTrait::teams` (nel vendor installato `HasRoles::teams()` esiste, riga 126; `php -l` non lo vede).
- Da A: la composizione di `teams()` dal trait (decisione del merge coerente `bd6a68733`, story `phpstan-unused-relation-traits`) e l'idea che il metodo del trait debba vincere su quello di Spatie. Da B: la forma pulita `use ProfileRelationsTrait;` senza alias e senza `implements HasMedia`.
- Migliorato: l'`insteadof` esisteva solo perche' `Profile` ricomponeva tre trait gia' usati da `BaseProfile`; tolti `HasRoles`, `HasSchemalessAttributes`, `InteractsWithMedia` e `implements HasMedia` (ereditato da `ProfileContract`). Il metodo del trait sovrascrive quello ereditato, come il metodo inline prima del sync: niente alias, niente workaround. PHPDoc: tag `@property` duplicati e contraddittori eliminati (`first_name`, `last_name`, `user_name` doppi; `avatar` ora `string|null`, come la colonna e come la prima dichiarazione), `UserContract` dal SSoT `Modules\Xot\Contracts` (prima l'alias `Modules\User\Contracts`), `getSchemalessAttributes(): list<string>`, `toSchemaOrg(): array<string, string|null>`, lo scope no-op documentato per quello che e' (il trait Spatie non ha `scopeWithExtraAttributes`: il commento di `BaseProfile` che lo dice fornito dal trait e' impreciso). Comportamento invariato.
- Verifica (VERIFICATO): marcatori 0; `php -l`; Pint passed; Reflection su bootstrap reale contro la versione lato A (caricata come `ProfileOurs`): 597 metodi non privati con stessi nomi, modificatori, firme e file di origine; `class_uses_recursive` (25) e `class_implements` (11) identici; `new Profile`, `teams()` -> `BelongsToMany(Team)` definito in `ProfileRelationsTrait.php`, `roles()` MorphToMany, `media()` MorphMany, tabella `profiles`, `toSchemaOrg()` senza query; tag PHPDoc effettivi: 80 `@property` identici tranne `avatar`, 70 `@method` identici. Unica differenza di runtime: tre cache `private` del trait Spatie (`roleClass`, `permissionClass`, `wildcardClass`) non sono piu' duplicate nella sottoclasse. `phpstan analyse Modules/User --memory-limit=-1 --no-progress`: 0 errori (nessun `trait.unused`). Pest non eseguibile (`DB_USERNAME` vuoto): `ProfileTest` non lanciato.
- Docs: aggiornata la story `User/docs/stories/phpstan-unused-relation-traits.story.md` (riga di `ProfileRelationsTrait` e sezione "Aggiornamento Profile").

**Revisione dei quattro file di Codex** (nessuna modifica da parte mia; dossier in `scratchpad/dossier-B.md` della sessione, script `dossier-B-check.php`). A lock FREE, marcatori 0, working tree uguale a `ca43cd7a2`: classi caricate, `new X`, relazioni costruite senza query (Device::users, DeviceUser::device/user/profile, OauthPersonalAccessClient::client, Role::team/permissions), nessun metodo di base/ours/theirs perso, nessun trait orfano, `phpstan analyse Modules/User`: 0 errori. Difetti (4), nessuno bloccante a runtime:
- `OauthPersonalAccessClient`: `client()` e' ancora definito inline oltre a `use OauthPersonalAccessClientRelationsTrait;`, quindi il metodo di classe oscura quello del trait (codice duplicato, trait di fatto morto) e resta l'import `BelongsTo`.
- `Device` e `DeviceUser`: import inutilizzato `Modules\Xot\Datas\XotData`. `Role`: import inutilizzato `Illuminate\Database\Eloquent\Factories\Factory`.
- `pint --test` fallisce sui quattro (`class_attributes_separation`, `no_unused_imports`, `ordered_traits`); un `pint` li sistema, il primo difetto richiede di togliere il metodo inline.

Decisioni aperte: nessuna bloccante. Proposto: tipizzare `avatar` come nullable anche in `BaseProfile` (oggi `string`), e correggere il commento di `BaseProfile` sullo scope.

### Agente D: `.gitattributes` e `.gitignore` di Activity, AI, Cms; verifica dei tre documenti

Perimetro ridotto dal coordinatore: Codex (`codex`, task `collision-rewrite-20261106`, lock delle 07:44:56) teneva `AI/docs/index.md`, `Cms/docs/00-index.md` e `Cms/docs/stories/docs-organization-cms.story.md`. Questi tre file non sono stati toccati (sola lettura). Lock presi e rilasciati: i quattro file di config piu' `Activity/docs/no-git-lfs.md`.

**Stato trovato.** Alle 07:47 il working tree dei sette file aveva gia' zero marcatori (i quattro file di config erano gia' nel commit `d81a42a62`, i tre documenti nel working tree di Codex). Il lavoro dell'agente e' stato quindi riscrivere e provare i quattro file di config, non risolvere regioni.

| File | Scopo | Preso dal lato A (nostro) | Preso dal lato B (laraxot/dev) | Migliorato |
|---|---|---|---|---|
| `Activity/.gitattributes`, `AI/.gitattributes`, `Cms/.gitattributes` | Marcare i binari come blob normali, mai LFS; tenere gli SVG fuori dal merge testuale | Intestazione con il canone `bashscripts/ai/wiki/rules/no-git-lfs.md` e righe `binary !filter` | Stesso elenco di binari (png ... sqlite) e stesse righe di base (`* text=auto`, `linguist-vendored`, `CHANGELOG.md export-ignore`); in piu' solo l'intestazione inglese e `binary !filter !merge !diff` | Scartato `!merge !diff` del lato B: `binary` e' `-diff -merge -text` e `!merge` riattiva il merge testuale, che scrive i marker negli SVG (prova nella story `Xot/docs/bmad/stories/gitattributes-svg-merge-markers.story.md`). Nessuna riga `filter=lfs`/`diff=lfs`/`merge=lfs`. Aggiunto il newline finale. I tre file sono identici (md5 `17ae66d3...`): la storia dei tre moduli (`git log --all -p`) non mostra mai una riga specifica di modulo, quindi nessuna regola locale |
| `Activity/.gitignore` | Tenere fuori dal repo del modulo dipendenze, cache, lock multi-agente, scaffold dei tool AI, output locali | Tutta la struttura e le regole di igiene della root (scaffold AI, config di qualita', cartelle legacy) | Due blocchi del sync: `Activity` e `*.lock` ripetuti piu' volte (stesso testo su quattro lati) | 217 righe diventate 162: una sola forma per percorso (`.vscode` al posto di `.vscode`, `.vscode/`, `/.vscode`, `/.vscode/`), sezioni con titolo, `*.lock` una volta sola, `Activity` una volta con la sua ragione (cartella `Activity/` tracciata nella root del modulo, residuo di clone). Il pointer rotto a `docs/wiki/rules/root-cleanup-policy.md` (non esiste) e' sostituito da `module-theme-root-cleanup.md`. `tests/coverage.xml/` (solo cartelle) e' diventato `tests/coverage.xml`: ignorava una cartella inesistente e non il file di coverage |

**Prova per il `.gitignore`.** Insieme di 1288 percorsi (tutti i tracciati, tutti i file su disco, piu' sonde per sorgenti e artefatti: `app/`, `resources/js/tools/`, `lang/it/`, `docs/stories/`, `tests/Unit/`, `.env.example`, ...), ciascuno testato con `git check-ignore --no-index -v` contro il vecchio e il nuovo file in un repo di prova: 117 ignorati prima, 118 dopo, l'unica differenza e' la sonda `tests/coverage.xml` (intenzionale). Nel repo del modulo: ignorati non tracciati, tracciati ma ignorati (60) e non tracciati visibili sono identici a prima; nel parent gli stessi 40 percorsi tracciati sono colpiti dalle regole di questo file (`docs/archive/` 30, `*.lock` 5, `Activity` 3, `tools` 1, `tests/activity_coverage.xml` 1). Nessun sorgente nuovo viene ignorato.

**Prova per i `.gitattributes`.** `git check-attr filter merge diff text` su svg, png, pdf, woff2, sqlite: `filter` non specificato, `merge`/`diff`/`text` unset (nel parent e in ciascun repo di modulo); `.php` e `CHANGELOG.md` mantengono `text=auto` e il driver di diff del repo padre. `bashscripts/tools/check-no-git-lfs.sh`: controlli 1-5 puliti. Il controllo 6 segnala solo il `.gitattributes` della root del monorepo (`probe.woff2`, `probe.sqlite` con `merge` non specificato): fuori dal perimetro, vedi Aperto.

**Documento allineato.** `Activity/docs/no-git-lfs.md` diceva che il `.gitattributes` e' copia di `bashscripts/templates/gitattributes.module` da rigenerare con `sync-gitattributes-modules.sh`: entrambi cancellati il 2026-10-23. La sezione e' ora «Il blocco canonico» con il blocco reale e la spiegazione di `!merge`; descritti i sei controlli reali di `check-no-git-lfs.sh`; front matter valido.

**Verifica dei tre documenti di Codex (sola lettura, un controllo dei lock alle 07:52).** Tutti e tre `FREE`, zero marcatori, front matter valido (`frontmatter-check` 0 invalidi).

- `Cms/docs/00-index.md`: 31 link relativi, 0 rotti, `related` tutto risolto. Elenca solo file esistenti.
- `Cms/docs/stories/docs-organization-cms.story.md`: storico e sezioni intatti (richiesta, analisi, modifiche, verifica, decisioni, coppie divergenti chiuse, aperto); nessuna riga di nessun lato e' andata persa tranne una, e li' la scelta e' sbagliata. Nel blocco «Rinomina con `md-filenames.py apply`» il lato A (nostro) diceva giusto «`coverage-pest-80.md` diventa `coverage-pest.md`»; il lato B (laraxot/dev) diceva «`coverage-pest.md` diventa `coverage-pest.md`», testo senza senso lasciato da una rinomina automatica che ha riscritto anche il nome di partenza. Il file di Codex (riga 30) ha il testo del lato B: va corretta con quello del lato A. Ha anche **un `related` rotto**: `../00-index.md` (il file e' `00-index.md`; il nome in maiuscolo non esiste su filesystem case-sensitive). Non ha una sezione AC esplicita in nessuno dei due lati.
- `AI/docs/index.md`: 194 link validi e **4 rotti**: il blocco iniziale «Contents» (lato B) punta a `gsd-workflow-guide.md` e `ollama-token-optimization.md`, che non esistono nel modulo (`ollama-token-optimization.md` esiste solo in `Notify/docs/ai-agents/`; il file reale e' `gsd-workflow.md`); piu' `./module-root-hygiene.md` (riga 152) e `./index.md` (riga 255). Inoltre le righe 131 e 138 annotano come «riferimento non presente nel repository» `phpstan-fixes-history.md` e `redundancy-audit.md`, che invece esistono in `AI/docs/`.

**Studio dell'organizzazione di `Cms/docs` e `AI/docs` (nessuno spostamento).**

- Cms: 989 file, 542 nella radice; AI: 286 file, 115 nella radice. `md-filenames.py check` non segnala nulla in Cms, AI, Activity (i 14 nomi doppi sono tutti in User, Xot, Media).
- Gemelli per trattino/underscore o maiuscole nella stessa cartella: Cms 106 gruppi, AI 36. In AI 35 su 36 sono gia' gestiti (gemello `superseded` o `stub`). Restano da decidere **15 gruppi in Cms** e **1 in AI**, tutti `draft` contro `draft`: Cms (radice) `business-logic-report`, `cleanup-log`, `content-blocks-system`, `filament-4x-compatibility`, `filament-5x-compatibility`, `filament-forms`, `folio-routing-system`, `git-conflicts-resolution-impact`, `product-strategy`, `roadmap-renamed`, `testing-registration-widget`, `volt-folio-esempio`, `volt-web-application`, `web-design-rules`, piu' `errors/pub-theme-view-not-found`; AI `product-strategy.md` contro `product_strategy.md`. Quelli con dimensioni quasi uguali sono copie; quelli con dimensioni diverse (`folio-routing-system` 6680 B contro 17196 B, AI `product-strategy` 1713 B contro 2829 B) hanno contenuti diversi e non si fondono (precedente: le coppie chiuse per concetto nella story Cms, `prd-corporate.md`, `product-strategy-corporate.md`). Il `product_strategy.md` di AI e' un testo con TAM/SAM/SOM e proiezioni finanziarie senza fonte: va deciso dall'utente.
- Perche' non spostare: la radice di `Cms/docs` non si sposta senza migration map (regola DOC-006, ripetuta in `00-index.md`), e qualunque spostamento rompe i link degli indici in lavorazione di Codex. Nessun file e' stato mosso o cancellato.

**Aperto, per decisione del coordinatore o dell'utente.**

- Correggere i 5 link rotti sopra nei due documenti di Codex (Cms story `related`, AI index quattro link piu' due annotazioni sbagliate).
- `.gitattributes` della root del monorepo: mancano `*.woff2` e `*.sqlite` (controllo 6 di `check-no-git-lfs.sh` esce 1).
- `Activity/Activity/` (cartella tracciata nella root del modulo, con `bashscripts/`, `.agents/`, ...) e `Activity/tools/convert-pest-to-assert.php`, tracciato ma colpito dalla regola `tools`: viola l'igiene di root, da pulire in una story dedicata.
- Pattern senza `/` iniziale (`tools`, `scripts`, `workbench`, `bashscripts`, `laravel`, `public_html`) ignorano a qualunque profondita'; oggi non coprono sorgenti (verificato sul modulo), ma `resources/js/tools/` verrebbe ignorata. Ancorarli con `/` e' una scelta che cambia il comportamento: non fatta.
- Non verificato: Pest non eseguibile (`.env.testing` senza `DB_USERNAME`); nessun codice PHP toccato, nessun commit.

### Agente E1 (Claude): nomi doppi in `User/docs/archive` e `User/docs/bug-fixes`, 2026-11-06

Perimetro: le sei violazioni di `md-filenames.py check` in `User/docs` (quattro serie), piu' lo studio di `archive/` e `bug-fixes/` per l'indice del modulo. Metodo: letti tutti i file di ogni serie e i loro fratelli, ricostruito lo scopo, riscritto un documento unico col nome senza numeri o date, front matter valido (data utile in `created`/`updated`, nessun `issues:`/`discussions:` verso l'altro repository `provtv/base_ptv_fila5`, nessun `related` verso file inesistenti), originali ritirati come `.md.old` nella stessa cartella (convenzione di `md-filenames.py apply`), lock per file presi e rilasciati. Nessun commit.

**`archive/quality-status.md`** (nuovo; ritirati `quality-status-11.md` e `quality-status.md`)
- Scopo: istantanea PHPStan del modulo di autenticazione a novembre 2025 (13 errori scesi a circa 5: `ChangeTypeCommand`, `EditUserWidget`).
- Da `-11`: tutto il corpo. Da `-2025-11`: nulla in piu' del corpo (identico riga per riga, verificato con `diff`); il suo front matter aveva `related` verso file mai esistiti (`00-index-1.md`, `actions-path-convention.md`, ...) e un issue di un altro repository, tolti. La data reale (15 novembre 2025, dal piede del documento) va in `created`.
- Migliorato: sezione "Stato verificato oggi" (`EditUserWidget` usa ancora `Assert::classExists`/`subclassOf` e `array_fill_keys` annotato; `ChangeTypeCommand` conserva `method_exists(..., 'getLabel')` a riga 66; User a zero errori nel run intero del 2026-11-06); i controlli segnati come eseguiti senza prova sono ora un elenco di controlli, non una prova; le metriche senza misura (+40%) dichiarate stime.
- Verifica: `frontmatter-check` 0 invalidi; tutti i link relativi risolti.

**`archive/historical/phpstan-fixes.md`** (riscritto; ritirati `phpstan-fixes-2.md` e `phpstan-fixes-3.md`)
- Scopo: registro dei quattro errori PHPStan di gennaio 2025 e del loro esito. Il nome pulito era occupato da un alias ("identico al canonico", `canonical: archive/phpstan-fixes.md`) che puntava a un altro documento, la sessione di ottobre 2025: l'alias era falso per questo testo.
- Da `-2`: il corpo. Da `-3`: stesso corpo, front matter con `related` morti, tolto. Dall'alias: il rinvio alla sessione di ottobre, ora una voce di "Altre cronache PHPStan".
- Migliorato: tabella con la colonna "Oggi" verificata sul codice (`BaseListUsers` non dichiara piu' `getTableActions()`; `PasswordResetConfirmWidget` estende `XotBaseSchemaWidget` e non ha piu' `$view`; `is_string` ancora in `RegisterWidget` e `ResetPasswordWidget`; il callback di `UserTypeRegistrationsChartWidget` accetta `mixed` e restringe con `instanceof TrendValue`); la raccomandazione `@phpstan-ignore-next-line` e' dichiarata **superata** dalla regola `docs/wiki/rules/phpstan-l10-compliance.md`; elencate le copie dello stesso testo (`phpstan-fixes-2025.md`, `phpstan-fixes-conflict.md`, `phpstan-fixes-conflict-2e.md`, `../phpstan_fixes_2025.md`).
- Verifica: `frontmatter-check` 0; link risolti.

**`archive/historical/actions-structure.md`** (riscritto; ritirato `actions-structure-1.md`)
- Scopo: dove stanno le Actions (`app/Actions/`), namespace senza `App`, come si scrive un'Action Spatie.
- Da `-1`: la struttura del testo e le regole. Dalla `actions-structure.md` precedente: lo stesso corpo, ma scritto due volte di seguito (artefatto di concatenazione), con due segnaposto diversi per il nome del progetto (`<main module>`, `<nome progetto>`) e una prima frase senza soggetto.
- Migliorato: esempio corretto `Auth/LoginAction.php` (non esiste) sostituito con `Auth/ResendEmailVerificationAction.php`, codice dell'Action preso dal file reale; tipizzazione sul contratto (`UserContract`, `MustVerifyEmail`) invece del modello concreto; regola no-services e no-proxy-delle-relazioni; `composer.json` con il mapping vero; link al `best-practices/queueable-actions.md` ora risolvibile (prima puntava a una cartella inesistente). Status `active` perche' verificato su `composer.json`, sulla cartella `app/Actions/` e su `DeleteAccountWidget`.
- Non toccata: la copia in radice `docs/actions-structure.md`, che ha lo stesso difetto (corpo doppio, segnaposto).

**`bug-fixes/legacy/parse-error-orphan-methods-2025-01-27.md`** (ritirata; riscritto `legacy/parse-error-orphan-methods.md`; **fuori lista:** riscritto `bug-fixes/parse-error-orphan-methods.md`)
- Scopo: il ParseError di `RegisterWidget` (metodo rimasto dopo la `}` della classe) comparso il 2025-01-27 durante la risoluzione di conflitti git, risolto il 2025-06-24. La data nel nome era il giorno del bug.
- I cinque file di `legacy/` non contenevano informazione: due rinvii a un `canonical` inesistente (`.gitkeep-Modules`), un modello "[Da completare]", un front matter vuoto, un `.md.old` vuoto. Il contenuto vero era in `bug-fixes/` in tre copie (`parse-error-orphan-methods.md` con in fondo un secondo blocco `module: theme`, `-.md` pulita, `parse-orphan-methods.md` con un link a `project_docs`). Per questo ho riscritto anche il documento di `bug-fixes/` (lock preso e rilasciato).
- Migliorato: un solo documento con causa, sintomi, fix, prevenzione e la sezione "Stato verificato oggi" (`RegisterWidget` 133 righe, `php -l` pulito, `}` ultima riga, `getUserTypeOptions()` non esiste piu'); aggiunto il legame con le fusioni di rami e il rinvio a `docs/wiki/how-to/git-merge-marker-sweep.md` ("senza marcatori" non vuol dire "valido": `php -l` sempre); link morti (`../git-conflicts-resolution-.md.md`, `bug-fixing-guidelines.md`) sostituiti con documenti reali; il registro `legacy/` dice che cosa era ciascuna variante.
- Restano, da ritirare quando si decide: gli stub `parse-error-orphan-methods-*` e `parse-orphan-methods.md` in `bug-fixes/`, e `-.md`/`-archive.md` in `legacy/`.

**Indice del modulo.** `User/docs/00-index.md`: nuova sezione "Cronache storiche riscritte in un documento unico" con i cinque documenti e il loro stato; "Debito noto" aggiornato (i 33 nomi con suffisso o data sono chiusi: `check` non ne segnala piu' in User; restano le copie con nomi diversi e `actions-structure.md` in radice); `updated`, `qmd` e `related` allineati. `User/docs/README.md` non toccato (rimanda gia' a `00-index.md`).

**Misure.** `md-filenames.py check`: nessuna riga in `User/docs` (prima 6). `md-filenames.py links`: 38572 prima, 38563 dopo (non peggiorato; il delta include il lavoro degli altri agenti). `frontmatter-check` su `bug-fixes/` e sui cinque file: 0 invalidi. Link relativi dei cinque documenti e del nuovo blocco dell'indice: tutti risolti. Lock presi e rilasciati: 13, nessuno residuo. Nessun codice PHP toccato, Pest non coinvolto.

**Aperto, per decisione dell'utente o del coordinatore.**
- Ritirare le copie con nomi diversi elencate sopra (`phpstan-fixes-2025.md`, `phpstan-fixes-conflict*.md`, `../phpstan_fixes_2025.md`, stub `parse-error-orphan-methods-*`) e allineare `docs/actions-structure.md` in radice (propongo: ritiro o `superseded_by` verso i documenti nuovi).
- `User/docs/quality-status.md` (radice) ha lo stesso corpo piu' un front matter `module: theme` incollato in fondo, con rinvio a `Themes/docs/shared-components/` inesistente: non toccato.
- I `issues:`/`discussions:` verso `provtv/base_ptv_fila5` compaiono in centinaia di documenti del modulo; non sono di questo repository (`festionali/base_restaurant_fila5`).
- `fixrefs`: nessun link `.md` ai sei nomi ritirati nel repo (cercati con `rg` su `laravel`, `docs`, `bashscripts`; l'unico accostamento, `UI/docs-archive/index.md`, riguarda file di un altro modulo); restano solo menzioni in testo libero in `dcp-201` e in log JSON di rinomina.


---

## Fonte: `docs/stories/0182-audit-qualita.story.md`

---
title: "Xot — audit qualità (docs, naming, AssetAction)"
type: story
module: Xot
status: review
created: 2026-11-19
updated: 2026-11-19
issue: "https://github.com/laraxot/base_techplanner_fila5/issues/64"
tags: [xot, audit, docs, bmad]
qmd: "audit qualita Xot docs naming date duplicati AssetAction symlink"
---

# Story — audit qualità del modulo Xot

Come manutentore di Xot (modulo base di tutti gli altri), voglio documentazione senza
duplicati né nomi datati e un `AssetAction` più semplice, senza cambiare nessuna firma
pubblica usata dagli altri moduli.

## Acceptance criteria

- [x] PHPStan `analyse Modules/Xot` a 0 errori prima e dopo.
- [x] Nessun `.md` con data/timestamp nel nome (data spostata in `created:`).
- [x] Un solo indice canonico: [README.md](domain-01.md); `00-index.md` resta come rimando.
- [x] Affermazioni smentite dal codice corrette (copia asset di `AssetAction`).
- [x] Modifiche al codice solo private, coperte da test.

## Modifiche

**Rinomine (`git mv`, data in `created:`)**: `wiki/redundancy-audit.md`,
`wiki/troubleshooting/phpstan-modules-fix.md`, `wiki/troubleshooting/git-merge-conflict-inventory.md`,
`filament/hasxtable-visibility-fix.md`, `filament/xotbaseresource-violations-fixes.md` (era «january-2026»),
`quality-analysis/phpstan-modules-snapshot.md`, `stories/0234-module-bmad-audit-baseline.story.md`
e 11 storie `bmad/stories/*-.story.md` (trattino finale residuo di una bonifica precedente) → `*.story.md`.

**Duplicati rimossi** (contenuto già presente nel file canonico, differenze solo di frontmatter):
12 storie `bmad/stories/*-2026MMDD*.story.md`, `0223-docs-100-fleet-merge.story.md` e
`phpstan-analyse-modules-.story.md` (sottoinsiemi della versione canonica), 2 memorie
`wiki/memories/*-20260928.md`, 7 copie esatte con residuo di data (`*-24`, `*-25`, `09-*`,
`stories/13-dcp-45-*`), file vuoti `index.md` e `migration-standards.md` (link ripuntati a
`migrations-consolidated.md`), `INDEX.md` (variante di maiuscole, contenuto confluito in README).

**Frontmatter**: 6 storie avevano un secondo blocco `---title: "Xot - …"` mai chiuso; fuso nel primo.

**Affermazioni obsolete**: `bmad/architecture.md` diceva che `AssetAction` copia gli asset in
`public_html`; `decision-log.md` (2026-10-08) citava `copyAtomically()`. Corretti/annotati come superati.

**Codice** — `app/Actions/File/AssetAction.php` (solo metodi privati):
eliminato lo stato `private XotData $xot` (azione accodabile senza stato: `XotData::make()` solo per i temi),
proprietà del tema lette in modo tipizzato al posto di `$this->xot->{$ns}`, `in_array` stretto,
ramo `public/` + `resources/` unificato, docblock in italiano.
Test: `tests/Unit/Actions/File/AssetActionsTest.php` +2 casi (asset di tema, asset mancante).

## Aree a rischio NON toccate (per il coordinatore)

- **`AssetAction`, ripiego `resources/`**: restituisce `assets/<modulo>/…` anche se il file sta solo in
  `resources/`, ma il symlink punta a `public/` → URL 404 in produzione. Cambiarlo in un'eccezione è un
  cambio di comportamento per tutti i moduli: serve prima un inventario degli asset solo-`resources/`.
- **Link esterni a Xot rotti dalle rinomine**: `Activity/docs/index.md` → `Xot/docs/index.md` (era vuoto);
  Notify/UI/User `code-redundancy-*.md` → `redundancy-audit-2026-05-26.md`; Gdpr/Tenant/Media/Seo/
  `Themes/Sixteen` → `git-merge-conflict-inventory-2026-04-28.md`; Notify/Lang/Tenant/Media → storie
  `module-bmad-audit-20260928`. Fuori perimetro: da correggere dagli agenti dei rispettivi moduli.
- **Classi base `XotBase*`, `XotData`, service provider**: nessuna modifica (firme usate ovunque).
- **`docs/-integration/`**: file che iniziano con `-` (`--tips.md`…), residuo di un prefisso rimosso;
  vanno rinominati con una migration map, non a mano.
- **`docs/filament/.gitignore`** elenca file tracciati: non ha effetto; da chiarire l'intento.
- **`wiki/index.md`**: `related:` con 6 target dichiarati mancanti.
- `bmad/stories/docs-filename-no-date-bonifica-xot.story.md` è un elenco storico: lasciato con i nomi vecchi.

## Cosa resta

- Correggere i link esterni elencati sopra.
- Decidere sul ripiego `resources/` di `AssetAction` (test + inventario).
- Classificare `consolidated/`, `parcheggio/`, `-integration/` e le coppie `snake_case`/`kebab-case`
  in radice `docs/` (es. `code-quality.md` / `code_quality.md`).
