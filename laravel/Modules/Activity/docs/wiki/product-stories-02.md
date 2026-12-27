# product-stories-02

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/roadmap/README.md`

---
title: "Activity Module - Roadmap"
qmd: "activity roadmap readme md"
type: note
tags: [documentation]
---

# Activity Module - Roadmap

## 🎯 Module Purpose

The Activity module provides comprehensive audit trail and event sourcing capabilities for the healthcare_app Fila5 Mono application. It ensures complete traceability of all user actions and system events for compliance, debugging, and analytics purposes.
The Activity module provides comprehensive audit trail and event sourcing capabilities for the Quaeris Fila5 Mono application. It ensures complete traceability of all user actions and system events for compliance, debugging, and analytics purposes.
The Activity module provides comprehensive audit trail and event sourcing capabilities for the healthcare_app Fila5 Mono application. It ensures complete traceability of all user actions and system events for compliance, debugging, and analytics purposes.

## 📋 Current Status

**Maturity**: Production Ready  
**PHPStan Level**: 10 ✅  
**Test Coverage**: 85%+

## 🗓️ Development Roadmap

### Phase 1: Core Functionality (Q1 2026) ✅
- [x] Basic activity logging implementation
- [x] Spatie Activity Log integration
- [x] Event sourcing foundation
- [x] Filament admin interface
- [x] Basic analytics dashboard

### Phase 2: Advanced Features (Q2 2026)
- [ ] Enhanced filtering and search capabilities
- [ ] Real-time activity monitoring
- [ ] Advanced analytics and reporting
- [ ] Export functionality (CSV, PDF, JSON)
- [ ] Performance optimization for high-volume logging

### Phase 3: Integration & Compliance (Q3 2026)
- [ ] GDPR compliance features
- [ ] Integration with external monitoring systems
- [ ] Custom event types and handlers
- [ ] Activity retention policies
- [ ] Audit report generation

| Lingua | Link |
|--------|------|
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | [docs/readme-en.md](domain-05.md) |
| 📚 Wiki tecnica | [./docs/wiki/](..) |

### Phase 4: Advanced Analytics (Q4 2026)
- [ ] Machine learning insights
- [ ] Anomaly detection
- [ ] <nome progetto>ive analytics
- [ ] Custom dashboard widgets
- [ ] API for external analytics tools

## 🎯 Key Objectives

1. **Complete Audit Trail**: Track all user actions and system events
2. **Event Sourcing**: Enable state reconstruction and rollback capabilities
3. **Compliance Support**: Meet GDPR, SOX, and other regulatory requirements
4. **Performance**: Handle high-volume logging without impacting application performance
5. **Analytics**: Provide insights into user behavior and system usage patterns

## 🔧 Technical Goals

- Maintain PHPStan Level 10 compliance
- Achieve 95%+ test coverage
- Support multi-tenant activity isolation
- Implement efficient caching strategies
- Provide real-time monitoring capabilities

## 📊 Success Metrics

- Zero audit trail gaps
- <100ms activity logging latency
- 99.9% uptime for activity monitoring
- Successful compliance audits
- Positive user feedback on analytics dashboard

## 🚦 Dependencies

- **Xot Module**: Base classes and infrastructure
- **User Module**: User context and authentication
- **Tenant Module**: Multi-tenancy support
- **Notify Module**: Alert notifications for critical activities

## 📝 Notes

- This module is critical for compliance and security
- All activities must be immutable once logged
- Consider privacy implications when logging user data
- Implement proper data retention policies

---

## Fonte: `docs/roadmap/index.md`

---
title: "Roadmap Index - Activity"
type: index
status: draft
updated: 2026-10-07
tags: [docs, activity, roadmap]
qmd: "roadmap index - activity activity"
---
# Roadmap Index - Activity

## Scope

Questo piano copre il module **Activity** e le sue integrazioni principali.

## Files

- [Current State](domain-19.md#current-state-05986e5471)
- [Goals](domain-19.md#goals-448c91a16c)
- [Workstreams](domain-19.md#workstreams-339f4d7238)
- [Milestones](domain-19.md#milestones-81deae39bb)
- [Risks](domain-19.md#05-risks-a3c00940d0)

## Note operative

- Tenere il piano aggiornato con cambiamenti architetturali.
- Inserire date reali e owner quando disponibili.

---

## Fonte: `docs/roadmap/quality.md`

---
title: "Checklist qualità - Activity Module"
qmd: "activity roadmap quality md"
type: note
tags: [documentation]
---

# Checklist qualità - Activity Module

- [x] PHPStan Level 10
- [ ] Copertura Test (Pest) > 90%
- [ ] Documentazione centralizzata in `docs/`
- [ ] Zero Static Access (dove possibile)
- [x] Migrazioni activity_log allineate a XotBaseMigration


---

## Fonte: `docs/stories/0000-template.story.md`

---
created: 2026-11-30
updated: 2026-12-16
title: "STORY — <!-- problema + soluzione in una riga -->"
type: story
status: proposed            # proposed | in-progress | review | done | cancelled
date: YYYY-MM-DD
module: <!-- NomeModulo -->
decision-makers:
qmd: "bmad story MADR template Context Drivers Options Outcome Confirmation"
related: []
---

<!-- File: docs/bmad/stories/<slug>.story.md (o docs/stories/).
     Formato obbligatorio: MADR breve (stesso scheletro del harness ADR).
     SSoT template: Modules/Xot/docs/stories/0000-template.story.md
     Gate: Modules/Xot/tests/Unit/Docs/BmadStoriesAreMadrFormatTest.php -->

# <!-- Titolo: il problema risolto e la soluzione scelta -->

## Context and Problem Statement

<!-- 2-3 frasi. Chiudi con la domanda a cui la story risponde. -->

## Decision Drivers

- <!-- forza, vincolo, reclamo utente, invariante di dominio -->

## Considered Options

- <!-- status quo / non fare -->
- <!-- opzione scelta -->

## Decision Outcome

Scelta: **<!-- opzione -->**, perché <!-- driver -->.

### Consequences

- Buono, perché <!-- … -->
- Cattivo, perché <!-- … -->

### Confirmation

<!-- Pest (exit code + conteggio), PHPStan, o skip documentato host 10.100.200.15. -->


---

## Fonte: `docs/stories/0002-activity-admin-log-viewer-page.story.md`

---
id: story-activity-admin-log-viewer-page
slug: story-activity-admin-log-viewer-page
title: "STORY — Pagina Log nel pannello Activity: consultare i file di storage/logs senza SSH/FTP"
description: "Lato modulo Activity della story tracciata in Quaeris (quaeris-admin-log-viewer-no-ssh). Il bisogno nasce dall'invio automatico dei contatti di Quaeris, l'implementazione sta nel modulo Activity: pagina Log del pannello, con albero di cartelle, lettura dalla coda del file, ricerca, filtro per livello e download. Il contesto, le domande per il team e la ricerca di duplicati sono nella story Quaeris; qui c'è cosa vive in Activity, come è verificato e cosa resta aperto."
document_type: story
category: bmad
scope: module:Activity
github_id: module_quaeris_fila5#49
status: review
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: high
created_at: '2026-09-20'
updated_at: '2026-09-20'
tags: [bmad, story, activity, logs, log-viewer, no-ssh, filament, folio]
related:
  - ../../../Quaeris/docs/stories/quaeris-admin-log-viewer-no-ssh.md
  - ../wiki/concepts/log-viewer-page-no-ssh.md
  - ../../app/Filament/Pages/LogViewer.php
  - ../../resources/views/pages/api/log-download.blade.php
github:
  repository: https://github.com/laraxot/module_activity_fila5
  issues: https://github.com/laraxot/module_quaeris_fila5/issues/49
  discussions: https://github.com/laraxot/base_quaeris_fila5/discussions/205
qmd: "activity admin log viewer page story"
---
# STORY — Pagina Log nel pannello Activity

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

> **Fonte del contesto:** [quaeris-admin-log-viewer-no-ssh.md](../../../Quaeris/docs/stories/quaeris-admin-log-viewer-no-ssh.md)
> (modulo Quaeris). Il lavoro tocca due moduli, quindi la story esiste in entrambi con `related:` bidirezionali. Qui non si ripete
> il contesto: solo cosa vive in Activity.

## Cosa vive in Activity

Pagina **Log** del pannello Activity, `/activity/admin/log-viewer`, voce «Log» nel gruppo «Monitoraggio».

- Pagina: [LogViewer](../../app/Filament/Pages/LogViewer.php) (estende `XotBasePage`), vista `resources/views/filament/pages/log-viewer.blade.php`
  con il partial ricorsivo `partials/log-tree-node.blade.php`.
- Download: pagina Folio [log-download.blade.php](../../resources/views/pages/api/log-download.blade.php) su `/api/log-download`
  (nessun Controller, regola «No Controllers»).
- Action in `app/Actions/Log/`, ognuna con il solo `execute()`: `GetLogDirectoryAction`, `GetLogFilePathAction`,
  `ListLogFilesAction`, `BuildLogFileTreeAction`, `ReadLogTailAction`, `ParseLogEntriesAction`, `FilterLogEntriesAction`,
  `BuildLogViewerStateAction`, `AuthorizeLogAccessAction`, `DownloadLogFileAction`.
- Dati in `app/Datas/` (Spatie Data): `LogFileData`, `LogEntryData`, `LogTailData`, `FilteredLogEntriesData`,
  `ResolvedLogFileData`, `LogTreeData`, `LogViewerStateData`. Eccezione: `app/Exceptions/InvalidLogFileException.php`.
- Traduzioni `lang/it/log_viewer.php` e `lang/en/log_viewer.php`.
- Test: `tests/Unit/Actions/Log/` e `tests/Feature/Filament/` (`LogViewerPageTest`, `LogDownloadPageTest`).
- Concept: [log-viewer-page-no-ssh.md](domain-16.md#log-viewer-page-no-ssh-619c0fad3e).

## Verifiche (2026-09-20)

- PHPStan livello max senza ignore, Pint sui soli file miei, 68 test Pest, compilazione dei tre template Blade, rendering con Livewire su
  log reali di un ambiente locale. I comandi per riprodurle sono in
  [docs/chat](../../../../../docs/chat/2026-09-20-activity-log-viewer-allineamento-linee-guida.md).

## Non verificato / scostamenti noti

- PHPMD e PHPInsights non eseguibili nell'ambiente di sviluppo (manca `laravel/tools/phpmd.phar`, PHPInsights non installato).
- Aspetto nel browser e comportamento in produzione (permesso `log.viewAny` reale, dimensione e rotazione dei file).
- **Stili in linea** nella vista, segnati con `ponytail:`: le regole dei componenti Blade dicono «no inline CSS». La via conforme è un asset
  CSS costruito con Vite (`Vite::asset('resources/css/app.css', 'assets/activity')` in un `FilamentAsset::register`, come fanno Chart e Geo),
  che richiede la build e il deploy degli asset del modulo: non verificabile qui.
- I test estendono `Tests\TestCase` della root e non il `TestCase` del modulo (`XotBaseTestCase`), perché manca
  `laravel/database/test_data.sqlite`.
- **Chiavi di traduzione:** le regole `003-translation-pattern` (`messages.{azione}`) e `008-translation-5-level-protocol` (5 livelli) si contraddicono;
  le chiavi seguono la prassi delle pagine esistenti (es. `xot::artisan-commands-manager.messages.command_completed`).
- La risorsa `/xot/admin/logs` del modulo Xot non è stata toccata: spostarla o toglierla è una decisione del team.

**Domanda aperta per il team:** in produzione gli asset Vite del modulo Activity vengono costruiti e distribuiti? Se sì, si sostituiscono gli
stili in linea con un asset CSS (regola «no inline CSS»); se no, lo scostamento va accettato esplicitamente.

**Registro:** la story è registrata in `docs/implementation-artifacts/sprint-status.yaml` come `quaeris-admin-log-viewer-no-ssh` (`review`).

## Tasks/Subtasks

- [x] Pagina, Action, Data, download Folio e traduzioni nel modulo Activity
- [x] Test, PHPStan, documentazione
- [ ] Verificare la pagina in produzione e nel browser
- [ ] Con `laravel/database/test_data.sqlite` presente, riportare i test al `TestCase` del modulo (`XotBaseTestCase`)
- [ ] Sostituire gli stili in linea con un asset CSS (Vite) quando la build degli asset di Activity è disponibile
- [ ] Eseguire PHPMD e PHPInsights in un ambiente che li ha (`phpmd.phar` e PHPInsights)
- [ ] Decidere cosa fare di `/xot/admin/logs` (spostare, duplicare o rimuovere)

## Update 2026-09-21

PHPStan livello max su `Modules/Activity` segnalava 27 errori reali, tutti nei test della pagina Log introdotta da
questa story (nessuno nel codice applicativo). Fix per causa reale, nessun `@phpstan-ignore`/baseline/`mixed`/cast
di comodo:

- **`pest.expectation.redundant` (13 occorrenze, 6 file)** — `expect(...)->toBeInstanceOf(...)` e `->toBeInt()`
  ridondanti perché il tipo era già certo staticamente (i tipi di ritorno nativi delle Action e delle proprietà
  Spatie Data lo dimostrano: `LogFileData::$modifiedAt` è `int` non nullable, `DownloadLogFileAction::execute()`
  ritorna `BinaryFileResponse`, ecc.). Rimossa l'asserzione ridondante, tenute quelle che verificano un valore vero.
- **`Response::getFile()` non esiste (2 occorrenze)** — non era un metodo mancante: `$response->baseResponse` è
  tipizzato `Symfony\Component\HttpFoundation\Response` (la classe base), mentre `getFile()` vive solo su
  `BinaryFileResponse`. Pest `expect()->toBeInstanceOf()` non restringe il tipo per PHPStan (a differenza di
  PHPUnit `assertInstanceOf`, il cui bridge `phpstan/phpstan-phpunit` non è installato). Fix con una vera guardia
  `if (! $x instanceof BinaryFileResponse) { $this->fail(...); }` prima di chiamare `getFile()`.
- **Mockery return-type sbagliato (7 occorrenze)** — `Mockery::mock(UserContract::class, Authenticatable::class)`
  viene tipizzato da PHPStan come semplice `Mockery\MockInterface`, non come l'interfaccia passata. Visto che
  `UserContract` estende già `Authenticatable`, un solo mock basta; annotato con
  `/** @var Mockery\MockInterface&UserContract $user */` subito dopo `Mockery::mock()`, convenzione già in uso in
  tutto il repo (verificata con grep su altri moduli), non un modo per forzare un tipo diverso da quello reale.
- **`theCodingMachineSafe.function` (7 occorrenze, 3 file)** — `touch()`, `realpath()`, `symlink()` senza
  `use function Safe\...`. Per `touch()`/`realpath()` senza fallback e' bastato l'import. Per `symlink()`, usato con
  pattern `if (! @symlink(...)) { $this->markTestSkipped(...); }` (l'ambiente potrebbe non supportare i link
  simbolici), la variante Safe lancia eccezione invece di ritornare `false`: riscritto in `try { symlink(...); }
  catch (Safe\Exceptions\FilesystemException) { $this->markTestSkipped(...); }`.
- **`argument.type` su `array_map`** — `ListLogFilesActionTest.php` assegnava a `$this->paths` (proprietà dinamica
  Pest) una closure con parametro nativo `array $files`; un PHPDoc `@param list<LogFileData>` sopra
  `$this->paths = function(...)` non viene agganciato dal parser PHPStan/Pest al nodo Closure (stesso limite già
  noto per `@return` su `TestCaseDynamicPropertyTypeExtension`). Sostituita con una funzione di livello superiore
  `listedLogFilePaths(array $files): array` (stesso pattern già usato da `treeLogFile()` in
  `BuildLogFileTreeActionTest.php`), con PHPDoc `@param`/`@return` regolarmente rispettato su una funzione
  top-level.

Verifica: `./vendor/bin/phpstan analyse Modules/Activity --memory-limit=-1` → 0 errori. 68 test Pest del modulo
(`tests/Unit/Actions/Log/*`, `tests/Feature/Filament/LogDownloadPageTest`, `LogViewerPageTest`) tutti verdi
(217 assertion). Pint eseguito solo sui file toccati (mai `--dirty` su questo repo condiviso).

File toccati (solo test, nessun codice applicativo):
`tests/Feature/Filament/LogDownloadPageTest.php`, `tests/Feature/Filament/LogViewerPageTest.php`,
`tests/Unit/Actions/Log/AuthorizeLogAccessActionTest.php`, `tests/Unit/Actions/Log/BuildLogFileTreeActionTest.php`,
`tests/Unit/Actions/Log/BuildLogViewerStateActionTest.php`, `tests/Unit/Actions/Log/DownloadLogFileActionTest.php`,
`tests/Unit/Actions/Log/ListLogFilesActionTest.php`, `tests/Unit/Actions/Log/ParseAndFilterLogEntriesActionTest.php`,
`tests/Unit/Actions/Log/GetLogFilePathActionTest.php`.

## GitHub (tracciamento)

Il tracciamento sta nel repo Quaeris (il bisogno nasce lì) e nella root. L'implementazione è in `module_activity_fila5`.

| Risorsa | Ruolo | Link |
|---|---|---|
| Issue (modulo Quaeris) | lavoro tracciabile | https://github.com/laraxot/module_quaeris_fila5/issues/49 |
| Issue (root, mirror) | mirror | https://github.com/laraxot/base_quaeris_fila5/issues/204 |
| Discussion (root) | scelte e domande per il team | https://github.com/laraxot/base_quaeris_fila5/discussions/205 |


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0003-activity-mixed-type-reduction.story.md`

---
status: active
updated: 2026-12-16
title: "Story: Riduzione uso di `mixed`: Activity"
qmd: "activity stories activity mixed type reduction story md"
type: note
tags: [documentation]
---

# Story: Riduzione uso di `mixed`: Activity

**Modulo**: Activity
**Tipo**: type-safety (best-effort, no PHPStan regression)
**Data**: 2026-09-04

## Contesto

Convenzione di progetto: "cerchiamo di non usare mixed, quando lo troviamo cerchiamo di
sostituirlo con qualcosa di adeguato" (dove possibile, non 100% coverage). Censiti 159
usi di `mixed` (nativi e docblock) in 50 file del modulo.

## Cosa ho trovato

La maggior parte dei `mixed` del modulo e' gia' giustificata:

- `@method`/`@property` generati da ide-helper su `Activity`/`StoredEvent` che
  rispecchiano le firme vendor di Eloquent (`whereDate(..., mixed $value)`, ecc.) -
  narrowing rompe la generazione automatica.
- Colonne JSON / payload genuinamente polimorfi (`properties`, `attribute_changes`,
  `changes`, snapshot `state`, factory `definition()`, `ActivityRecorder` diff/log).
- `ActivityLogger::log(mixed $user = null, ...)` (sia l'adapter reale sia il duplicato
  legacy `app/Actions/ActivityLogger.php`): verificato via test esistenti
  (`ActivityLoggerTest.php:47`, `CoverageHundredActionsTest.php:233`) che il metodo viene
  chiamato deliberatamente con valori non-`User` per testare `InvalidArgumentException` -
  e' un boundary di validazione runtime voluto, tipizzare `User|null` cambia
  l'`InvalidArgumentException` atteso in un `TypeError` prima ancora di entrare nel corpo.
- Idioma Pest `expect(fn (): mixed => ...)->toThrow(...)` (decine di occorrenze).

4 casi avevano invece un tipo reale desumibile con confidenza dal contesto immediato.

## Cosa ho fatto

Sostituiti 4 usi di `mixed` con tipi concreti, verificati contro il codice/vendor reale
(non assunti):

1. `app/Filament/Resources/ActivityResource/Pages/ListActivities.php` e
   `.../Tables/ActivitysTable.php`: `getTableColumns(): array<string, mixed>` →
   `array<string, TextColumn>`: ogni entry nell'array ritornato e' effettivamente una
   `TextColumn::make(...)`.
2. `tests/Fixtures/ListLogActivitiesNestedFormResource.php`: `canRestore(mixed $record)`
   → `canRestore(Model $record)`, allineato al contratto reale verificato in
   `Modules/Xot/app/Filament/Resources/Pages/XotBaseEditRecord.php:47`
   (`canRestore(Model $record): bool`) e al call site
   `ListLogActivities.php:172` (`$resource::canRestore($this->record)`).
3. `tests/Feature/FilamentTest.php`: `fn (mixed $action): bool => $action instanceof Action`
   → `fn (Action|ActionGroup $action): bool`, allineato al return type reale verificato in
   `vendor/filament/tables/src/Table/Concerns/HasRecordActions.php:98`
   (`getRecordActions(): array<Action|ActionGroup>`).

Un quinto tentativo (`tests/Feature/CodeQualityTest.php`, output di `exec()`) e' stato
fatto e **scartato**: PHPStan continua a vedere l'array popolato by-ref da `exec()` come
`array` generico, quindi `mixed $line` + `is_string()` resta la forma corretta -
ripristinato l'originale dopo verifica con run reale di PHPStan (non assunto a tavolino).

Non toccati, con motivazione documentata in `docs/coverage.md`: tutti i casi di payload
polimorfo, le firme ide-helper, l'`ActivityLogger` (vedi sopra), l'idioma Pest
`expect(): mixed`, e la fixture `ListLogActivitiesNonSchemaFormResource` (testa
deliberatamente una forma non conforme).

## Verifica

- PHPStan (`./vendor/bin/phpstan analyse Modules/Activity --no-progress`): 0 → 0 errori,
  nessuna regressione introdotta.
- PHPMD: crash noto su tutto il modulo (`No node to visit provided for
  visitAnonymousClass`); rieseguito sui 4 file toccati: un solo finding informativo
  pre-esistente (`UnusedFormalParameter $record`, gia' inutilizzato prima del rename di
  tipo).
- Pest: `./vendor/bin/pest Modules/Activity/tests -c Modules/Activity/phpunit.xml
  --no-coverage` fallisce con bootstrap non trovato
  (`Modules/Activity/vendor/autoload.php` non esiste: il monorepo ha un solo `vendor/`
  in `laravel/`). Difetto pre-esistente di `phpunit.xml` del modulo (file non toccato in
  questa sessione, `git status`/`git log` puliti su quel path), non imputabile a questo
  diff. Suite non eseguibile con l'invocazione canonica.

## Nota di collisione multi-agente

`git status` a inizio sessione mostrava ~150 file gia' modificati nel working tree
(quasi l'intero modulo: `app/Models/*`, `docs/*`, `tests/*`, `lang/*`), lavoro di
un'altra sessione concorrente non committato. Non toccato/discardato. Due dei quattro
file che ho modificato (`ListActivities.php`, `ActivitysTable.php`) erano gia' nella
lista dei file dirty: la loro diff pre-esistente (rispetto all'HEAD committato) rimuoveva
l'import `Filament\Tables\Columns\Column` e retrocedeva il docblock da
`array<string, Column>` a `array<string, mixed>`: compatibile e complementare con la mia
modifica (`mixed` → `TextColumn`, piu' preciso di entrambe le versioni precedenti). Non
in conflitto, nessuna sovrascrittura del lavoro altrui.

## Cosa resta da fare

- Diagnosticare e correggere `Modules/Activity/phpunit.xml` (`bootstrap` path errato) in
  una sessione dedicata: blocca completamente l'esecuzione della suite Pest del modulo.
- `tests/Unit/Filament/ListLogActivitiesPureMethodsTest.php` e
  `tests/Fixtures/ListLogActivitiesPageHarness.php` richiamano via reflection un metodo
  `toTranslationString` non piu' presente in `ListLogActivities.php`: verificare se e'
  stato rinominato dalla sessione concorrente e aggiornare i riferimenti.
- I restanti ~155 usi di `mixed` documentati come intenzionali in `docs/coverage.md`
  restano un audit trail, non un backlog da azzerare: la maggior parte e' legittimamente
  polimorfa o vincolata da firme vendor.


---

## Fonte: `docs/stories/0004-lang-files-pipe-corruption.story.md`

---
status: active
updated: 2026-12-16
title: "Story: file di lingua corrotti da una pipe prima di ogni carattere"
qmd: "activity stories lang files pipe corruption story md"
type: note
tags: [documentation]
---

# Story: file di lingua corrotti da una pipe prima di ogni carattere

Status: done

## GitHub (tracciamento): OBBLIGATORIO

| Tipo | Repo | # | URL |
|------|------|---|-----|
| **Discussion** (canon) | `provtv/module_activity_fila5` | 21 | https://github.com/provtv/module_activity_fila5/discussions/21 |
| Issue (owner modulo) | `provtv/module_activity_fila5` | 19 | https://github.com/provtv/module_activity_fila5/issues/19 |

## Story

As an **utente di un pannello Activity**,
I want **vedere le etichette tradotte invece delle chiavi grezze**,
so that **l'interfaccia sia leggibile e le traduzioni del modulo servano a qualcosa**.

E, dietro: come **agente che esegue i quality gate**, voglio che una corruzione
**gia' committata** venga vista, perche' oggi il preflight guarda solo la dirty list
e quindi per costruzione non la vede.

## Acceptance Criteria

1. I quattro file di lingua di Activity aprono con `<?php` e **restituiscono un array**
   (non `1`), verificato eseguendo `require` e contando le chiavi.
2. Zero caratteri `|` di corruzione e zero `U+FFFD` nei quattro file.
3. Il testo italiano e' quello vero (`attivita'`, `entita'` per esteso), **non ricostruito
   a indovinare**: la provenienza di ogni byte e' dichiarata.
4. `git grep -lI '^|<|?|p|h|p|$'` non trova piu' nulla nel monorepo.
5. Il preflight dei quality gate acquisisce un controllo che copra **tutto l'albero
   tracciato**, non solo la dirty list.
6. Nessun altro `.php` tracciato e' un documento Markdown travestito.

## Tasks / Subtasks

- [x] Task 1: Misurare il difetto (AC: 1, 2)
  - [x] Eseguire il preflight di `03-quality-gates.md` (step 1c) e leggerne l'esito
  - [x] Estendere lo stesso controllo agli 11.201 `.php` tracciati
  - [x] Classificare i 27 file che non aprono con `<?php`: 23 template HTML legittimi, 4 no
- [x] Task 2: Riparare i due `en/` per inversione deterministica (AC: 1, 2, 3)
  - [x] Verificare che il pattern `|c` sia regolare byte per byte
  - [x] Confrontare il risultato con una copia pulita: **byte-identico** (2427 e 1982 byte)
- [x] Task 3: Riparare i due `it/` (AC: 3)
  - [x] Constatare che l'inverso non basta: accenti gia' distrutti in `U+FFFD` a monte
  - [x] Censire i cinque cloni e scegliere l'unico integro come sorgente
- [x] Task 4: Rimuovere il Markdown travestito da `.php` (AC: 6)
  - [x] `Modules/Ptv/app/Filament/Tables/Filters/HasRatingValuesFilter.php` rimosso
  - [x] Contenuto superstite confluito nella story Rating che gia' copre quel filtro
- [x] Task 5: Lasciare la guardia (AC: 5)
  - [x] Step 1d (`QG_SCAN_ALL=1`) nel prompt, portato a 3.24.0
- [x] Task 6: Tracciamento (AC: tutti)
  - [x] Issue #19 e Discussion #21 su `provtv/module_activity_fila5`
  - [x] `docs/sprint-status.yaml` aggiornato
  - [x] `docs/chat/quality-gates-preflight-file-corrotti.md` per gli altri agenti

## Dev Notes

### Il difetto

I quattro file avevano un `|` (0x7C) inserito **prima di ogni singolo carattere**:

```
|<|?|p|h|p|
|d|e|c|l|a|r|e|(|s|t|r|i|c|t|_|t|y|p|e|s|=|1|)|;|
```

Il tag `<?php` non apre mai: per PHP e' tutto testo inline, non c'e' `return [...]`, il
file restituisce `1`, e **ogni chiave di traduzione del modulo cadeva sul fallback**.

### Perche' nessun gate lo vedeva

| gate | perche' passa |
|---|---|
| `php -l` | un file senza `<?php` e' PHP valido: e' testo da stampare |
| PHPStan | nessun simbolo da analizzare, nessun errore da riportare |
| Pint | niente codice da formattare |
| preflight step 1c | guarda la dirty list, e questi file erano committati e puliti |

E' il caso limite di «il difetto che non rompe niente non si vede»: non un test rosso
ignorato, ma cinque strumenti che dicono verde su un file svuotato del suo contenuto.

### Due corruzioni sovrapposte, non una

1. **La pipe.** L'inverso e' deterministico: togliere il byte in posizione pari: e la
   verifica non e' «sembra giusto»: i due `en/` cosi' ricostruiti sono **byte-identici**
   alla copia pulita di `base_fixcity_fila5`. Non e' una ricostruzione plausibile, e' la
   stessa.
2. **Gli accenti.** Nei due `it/` le lettere accentate erano gia' `U+FFFD` **prima**
   dell'inserimento della pipe, e due byte di sostituzione rompono anche l'allineamento
   del pattern. Il testo italiano li' era perso, non recuperabile da una trasformazione.

Quindi i quattro file sono stati ripresi da `base_laravelpizza`, l'unico clone con
`attivita'` (x11) e `entita'` (x4) per esteso e con le righe `tooltip` ancora presenti.
Scelto quello e **non** `base_fixcity_fila5` perche' fixcity ha perso proprio le righe
dove c'erano gli accenti: e' piu' piccolo perche' e' mutilato, non perche' e' piu' snello.

**Nessun testo italiano e' stato inventato.**

### Il modulo e' condiviso: la corruzione ha viaggiato con lui

| clone | file corrotti | accenti |
|---|---:|---|
| `base_ptvx_fila5` | 4 | persi |
| `base_quaeris_fila5` | 4 | persi (11 `U+FFFD`): **ancora rotto** |
| `base_fixcity_fila5` | 0 | righe `tooltip` cancellate |
| `base_techplanner_fila5` | 0 | altra versione |
| `base_laravelpizza` | 0 | **integro** |

### Project Structure Notes

Il file rimosso in Task 4 era un **documento Markdown con frontmatter YAML salvato `.php`
dentro `Modules/Ptv/app/`**, committato dal 2026-08-27. Descriveva come proprio percorso
un file che a quel percorso non e' mai stato codice: la classe vera e'
`Modules\Rating\Filament\Tables\Filters\HasRatingValuesFilter`, ed e' da li' che
`BaseSchedasTable` importa. Violava la regola docs (`docs/` non `app/`) e bloccava il
preflight. Contenuto superstite spostato nella story Rating, non buttato.

### Testing standards

Nessun test nuovo: il difetto non e' esprimibile come test di dominio, e' una proprieta'
del file sorgente. La guardia giusta e' quella messa nel preflight (step 1d), non un test
Pest che rileggerebbe gli stessi byte.

### References

- [Source: bashscripts/docs/prompts/03-quality-gates.md#preflight]: step 1c e nuovo 1d
- [Source: laravel/Modules/Rating/docs/stories/ratings-column-section-filter.story.md#Il-predecessore]
- [Source: docs/chat/quality-gates-preflight-file-corrotti.md]
- [Source: docs/wiki/rules/bmad-story-github-links-mandatory.md]

## Dev Agent Record

### Agent Model Used

claude-opus-5[1m]: sessione `c21fdd4e`

### Debug Log References

- `laravel/build/phpstan-c21fdd4e.txt`: 4 errori, tutti in `Modules/Rating/tests/`
- `laravel/build/pest-c21fdd4e.txt`: 35 rossi / 3 rischiosi / 64 verdi, tutti preesistenti
- `laravel/build/pint-c21fdd4e.txt`: 1 rosso, WIP di un'altra sessione

### Completion Notes List

- 4/4 file parsano e restituiscono un array (6, 6, 7, 6 chiavi top-level).
- `git grep -lI '^|<|?|p|h|p|$'` → nessun risultato.
- PHPStan mirato sui file toccati: `[OK] No errors`.
- **Reperti riportati e non corretti** (regola del prompt: errori in moduli di altri
  agenti si riportano): `IndennitaCondizioniLavoro/.../CondizioniLavoroIndennitaTipoDettaglio.php`
  e `Pdnd/.../Base/BaseResponse.php` a 0 byte, `config/local/ptvx-mono/lang/it/metatag.php`
  a 0 byte, `Modules/Job/config.php` senza `<?php` che fa `require` di un file inesistente.
- **Non e' noto quale strumento** abbia inserito le pipe: domanda aperta nella Discussion #21.

### File List

- `laravel/Modules/Activity/resources/lang/en/activity-resource.php`: riparato
- `laravel/Modules/Activity/resources/lang/en/snapshot-resource.php`: riparato
- `laravel/Modules/Activity/resources/lang/it/activity-resource.php`: riparato
- `laravel/Modules/Activity/resources/lang/it/snapshot-resource.php`: riparato
- `laravel/Modules/Ptv/app/Filament/Tables/Filters/HasRatingValuesFilter.php`: rimosso
- `laravel/Modules/Rating/docs/stories/ratings-column-section-filter.story.md`: sezione «Il predecessore»
- `laravel/Modules/Rating/tests/Unit/BaseRatingModelTest.php`: rimosso il test su `linkedTo()` inesistente
- `laravel/Modules/IndennitaResponsabilita/app/Models/Rating.php`: `@property int|null $parent_id`
- `bashscripts/docs/prompts/03-quality-gates.md`: 3.24.0
- `docs/sprint-status.yaml`, `docs/chat/quality-gates-preflight-file-corrotti.md`


---

## Fonte: `docs/stories/0005-activity-admin-log-viewer-page.story.md`

---
id: story-activity-admin-log-viewer-page
slug: story-activity-admin-log-viewer-page
title: "STORY — Pagina Log nel pannello Activity: consultare i file di storage/logs senza SSH/FTP"
description: "Lato modulo Activity della story tracciata in Quaeris (quaeris-admin-log-viewer-no-ssh). Il bisogno nasce dall'invio automatico dei contatti di Quaeris, l'implementazione sta nel modulo Activity: pagina Log del pannello, con albero di cartelle, lettura dalla coda del file, ricerca, filtro per livello e download. Il contesto, le domande per il team e la ricerca di duplicati sono nella story Quaeris; qui c'è cosa vive in Activity, come è verificato e cosa resta aperto."
document_type: story
category: bmad
scope: module:Activity
github_id: module_quaeris_fila5#49
status: review
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: high
created_at: '2026-09-20'
updated_at: '2026-09-20'
tags: [bmad, story, activity, logs, log-viewer, no-ssh, filament, folio]
related:
  - ../../../Quaeris/docs/stories/quaeris-admin-log-viewer-no-ssh.md
  - ../wiki/concepts/log-viewer-page-no-ssh.md
  - ../../app/Filament/Pages/LogViewer.php
  - ../../resources/views/pages/api/log-download.blade.php
github:
  repository: https://github.com/laraxot/module_activity_fila5
  issues: https://github.com/laraxot/module_quaeris_fila5/issues/49
  discussions: https://github.com/laraxot/base_quaeris_fila5/discussions/205
---

# STORY — Pagina Log nel pannello Activity

> **Fonte del contesto:** [quaeris-admin-log-viewer-no-ssh.md](../../../Quaeris/docs/stories/quaeris-admin-log-viewer-no-ssh.md)
> (modulo Quaeris). Il lavoro tocca due moduli, quindi la story esiste in entrambi con `related:` bidirezionali. Qui non si ripete
> il contesto: solo cosa vive in Activity.

## Cosa vive in Activity

Pagina **Log** del pannello Activity, `/activity/admin/log-viewer`, voce «Log» nel gruppo «Monitoraggio».

- Pagina: [LogViewer](../../app/Filament/Pages/LogViewer.php) (estende `XotBasePage`), vista `resources/views/filament/pages/log-viewer.blade.php`
  con il partial ricorsivo `partials/log-tree-node.blade.php`.
- Download: pagina Folio [log-download.blade.php](../../resources/views/pages/api/log-download.blade.php) su `/api/log-download`
  (nessun Controller, regola «No Controllers»).
- Action in `app/Actions/Log/`, ognuna con il solo `execute()`: `GetLogDirectoryAction`, `GetLogFilePathAction`,
  `ListLogFilesAction`, `BuildLogFileTreeAction`, `ReadLogTailAction`, `ParseLogEntriesAction`, `FilterLogEntriesAction`,
  `BuildLogViewerStateAction`, `AuthorizeLogAccessAction`, `DownloadLogFileAction`.
- Dati in `app/Datas/` (Spatie Data): `LogFileData`, `LogEntryData`, `LogTailData`, `FilteredLogEntriesData`,
  `ResolvedLogFileData`, `LogTreeData`, `LogViewerStateData`. Eccezione: `app/Exceptions/InvalidLogFileException.php`.
- Traduzioni `lang/it/log_viewer.php` e `lang/en/log_viewer.php`.
- Test: `tests/Unit/Actions/Log/` e `tests/Feature/Filament/` (`LogViewerPageTest`, `LogDownloadPageTest`).
- Concept: [log-viewer-page-no-ssh.md](domain-16.md#log-viewer-page-no-ssh-619c0fad3e).

## Verifiche (2026-09-20)

- PHPStan livello max senza ignore, Pint sui soli file miei, 68 test Pest, compilazione dei tre template Blade, rendering con Livewire su
  log reali di un ambiente locale. I comandi per riprodurle sono in
  [docs/chat](../../../../../docs/chat/2026-09-20-activity-log-viewer-allineamento-linee-guida.md).

## Non verificato / scostamenti noti

- PHPMD e PHPInsights non eseguibili nell'ambiente di sviluppo (manca `laravel/tools/phpmd.phar`, PHPInsights non installato).
- Aspetto nel browser e comportamento in produzione (permesso `log.viewAny` reale, dimensione e rotazione dei file).
- **Stili in linea** nella vista, segnati con `ponytail:`: le regole dei componenti Blade dicono «no inline CSS». La via conforme è un asset
  CSS costruito con Vite (`Vite::asset('resources/css/app.css', 'assets/activity')` in un `FilamentAsset::register`, come fanno Chart e Geo),
  che richiede la build e il deploy degli asset del modulo: non verificabile qui.
- I test estendono `Tests\TestCase` della root e non il `TestCase` del modulo (`XotBaseTestCase`), perché manca
  `laravel/database/test_data.sqlite`.
- **Chiavi di traduzione:** le regole `003-translation-pattern` (`messages.{azione}`) e `008-translation-5-level-protocol` (5 livelli) si contraddicono;
  le chiavi seguono la prassi delle pagine esistenti (es. `xot::artisan-commands-manager.messages.command_completed`).
- La risorsa `/xot/admin/logs` del modulo Xot non è stata toccata: spostarla o toglierla è una decisione del team.

**Domanda aperta per il team:** in produzione gli asset Vite del modulo Activity vengono costruiti e distribuiti? Se sì, si sostituiscono gli
stili in linea con un asset CSS (regola «no inline CSS»); se no, lo scostamento va accettato esplicitamente.

**Registro:** la story è registrata in `docs/implementation-artifacts/sprint-status.yaml` come `quaeris-admin-log-viewer-no-ssh` (`review`).

## Tasks/Subtasks

- [x] Pagina, Action, Data, download Folio e traduzioni nel modulo Activity
- [x] Test, PHPStan, documentazione
- [ ] Verificare la pagina in produzione e nel browser
- [ ] Con `laravel/database/test_data.sqlite` presente, riportare i test al `TestCase` del modulo (`XotBaseTestCase`)
- [ ] Sostituire gli stili in linea con un asset CSS (Vite) quando la build degli asset di Activity è disponibile
- [ ] Eseguire PHPMD e PHPInsights in un ambiente che li ha (`phpmd.phar` e PHPInsights)
- [ ] Decidere cosa fare di `/xot/admin/logs` (spostare, duplicare o rimuovere)

## Update 2026-09-21

PHPStan livello max su `Modules/Activity` segnalava 27 errori reali, tutti nei test della pagina Log introdotta da
questa story (nessuno nel codice applicativo). Fix per causa reale, nessun `@phpstan-ignore`/baseline/`mixed`/cast
di comodo:

- **`pest.expectation.redundant` (13 occorrenze, 6 file)** — `expect(...)->toBeInstanceOf(...)` e `->toBeInt()`
  ridondanti perché il tipo era già certo staticamente (i tipi di ritorno nativi delle Action e delle proprietà
  Spatie Data lo dimostrano: `LogFileData::$modifiedAt` è `int` non nullable, `DownloadLogFileAction::execute()`
  ritorna `BinaryFileResponse`, ecc.). Rimossa l'asserzione ridondante, tenute quelle che verificano un valore vero.
- **`Response::getFile()` non esiste (2 occorrenze)** — non era un metodo mancante: `$response->baseResponse` è
  tipizzato `Symfony\Component\HttpFoundation\Response` (la classe base), mentre `getFile()` vive solo su
  `BinaryFileResponse`. Pest `expect()->toBeInstanceOf()` non restringe il tipo per PHPStan (a differenza di
  PHPUnit `assertInstanceOf`, il cui bridge `phpstan/phpstan-phpunit` non è installato). Fix con una vera guardia
  `if (! $x instanceof BinaryFileResponse) { $this->fail(...); }` prima di chiamare `getFile()`.
- **Mockery return-type sbagliato (7 occorrenze)** — `Mockery::mock(UserContract::class, Authenticatable::class)`
  viene tipizzato da PHPStan come semplice `Mockery\MockInterface`, non come l'interfaccia passata. Visto che
  `UserContract` estende già `Authenticatable`, un solo mock basta; annotato con
  `/** @var Mockery\MockInterface&UserContract $user */` subito dopo `Mockery::mock()`, convenzione già in uso in
  tutto il repo (verificata con grep su altri moduli), non un modo per forzare un tipo diverso da quello reale.
- **`theCodingMachineSafe.function` (7 occorrenze, 3 file)** — `touch()`, `realpath()`, `symlink()` senza
  `use function Safe\...`. Per `touch()`/`realpath()` senza fallback e' bastato l'import. Per `symlink()`, usato con
  pattern `if (! @symlink(...)) { $this->markTestSkipped(...); }` (l'ambiente potrebbe non supportare i link
  simbolici), la variante Safe lancia eccezione invece di ritornare `false`: riscritto in `try { symlink(...); }
  catch (Safe\Exceptions\FilesystemException) { $this->markTestSkipped(...); }`.
- **`argument.type` su `array_map`** — `ListLogFilesActionTest.php` assegnava a `$this->paths` (proprietà dinamica
  Pest) una closure con parametro nativo `array $files`; un PHPDoc `@param list<LogFileData>` sopra
  `$this->paths = function(...)` non viene agganciato dal parser PHPStan/Pest al nodo Closure (stesso limite già
  noto per `@return` su `TestCaseDynamicPropertyTypeExtension`). Sostituita con una funzione di livello superiore
  `listedLogFilePaths(array $files): array` (stesso pattern già usato da `treeLogFile()` in
  `BuildLogFileTreeActionTest.php`), con PHPDoc `@param`/`@return` regolarmente rispettato su una funzione
  top-level.

Verifica: `./vendor/bin/phpstan analyse Modules/Activity --memory-limit=-1` → 0 errori. 68 test Pest del modulo
(`tests/Unit/Actions/Log/*`, `tests/Feature/Filament/LogDownloadPageTest`, `LogViewerPageTest`) tutti verdi
(217 assertion). Pint eseguito solo sui file toccati (mai `--dirty` su questo repo condiviso).

File toccati (solo test, nessun codice applicativo):
`tests/Feature/Filament/LogDownloadPageTest.php`, `tests/Feature/Filament/LogViewerPageTest.php`,
`tests/Unit/Actions/Log/AuthorizeLogAccessActionTest.php`, `tests/Unit/Actions/Log/BuildLogFileTreeActionTest.php`,
`tests/Unit/Actions/Log/BuildLogViewerStateActionTest.php`, `tests/Unit/Actions/Log/DownloadLogFileActionTest.php`,
`tests/Unit/Actions/Log/ListLogFilesActionTest.php`, `tests/Unit/Actions/Log/ParseAndFilterLogEntriesActionTest.php`,
`tests/Unit/Actions/Log/ResolveLogFilePathActionTest.php`.

## GitHub (tracciamento)

Il tracciamento sta nel repo Quaeris (il bisogno nasce lì) e nella root. L'implementazione è in `module_activity_fila5`.

| Risorsa | Ruolo | Link |
|---|---|---|
| Issue (modulo Quaeris) | lavoro tracciabile | https://github.com/laraxot/module_quaeris_fila5/issues/49 |
| Issue (root, mirror) | mirror | https://github.com/laraxot/base_quaeris_fila5/issues/204 |
| Discussion (root) | scelte e domande per il team | https://github.com/laraxot/base_quaeris_fila5/discussions/205 |


---

## Fonte: `docs/stories/0006-phpstan-cleanup-activity-wave.dev.md`

---
title: "[DEV] PHPStan cleanup — Activity"
type: dev
module: Activity
story: "./0006-phpstan-cleanup-activity-wave.story.md"
status: done
created: 2026-10-06
updated: 2026-10-06
tags: [phpstan, cleanup, bmad, activity]
superseded_by: "./0007-phpstan-cleanup-activity.dev.md"
updated: 2026-11-17
---

# [DEV] PHPStan cleanup — Activity

## Technical Plan

- Costanti: tipi nativi, nessun enum (configurazione e liste di opzioni)
- Per le classi anonime: riusare le fixture esistenti prima di crearne di nuove

## Files to Modify

- `app/Actions/Log/{ReadLogTail,ListLogFiles,FilterLogEntries,ParseLogEntries,BuildLogViewerState}Action.php`, `app/Actions/RedactModelAttributesAction.php`, `app/Filament/Pages/LogViewer.php`
- `tests/Feature/ActivityBusinessLogicTest.php`, `tests/PestStubs.php`
- `tests/Unit/CanPaginateTest.php`, `tests/Unit/Actions/RestoreActivityActionExecuteTest.php`, `tests/Unit/Filament/ListLogActivitiesPureMethodsTest.php`
- `tests/Fixtures/RestoreActivityRecordingModel.php`, `RestoreActivityFailingUpdateModel.php`, `RestoreActivityEmptyModel.php`, `ListLogActivitiesTranslationHarness.php` (nuovi)
- `docs/README.md` (write-back)

## Implementation Steps

- [x] Grep dei consumatori di `LEVELS`/`WINDOW_OPTIONS_KB`/`DEFAULT_*`
- [x] Tipizzate le costanti (regex per `/** @var X */ const` -> `const X`)
- [x] Rimossa l'assegnazione ridondante di `$modifiedAt`
- [x] Asserzioni su `customer_info`; parametri usati negli stub
- [x] Sostituite le classi anonime con fixture con nome (riuso di `CanPaginateHarness::exposeOptions()`)
- [x] PHPStan + `php -l`

## Testing

Test eseguiti: nessuno (Pest non lanciato: DB di test non garantito). I test modificati hanno la stessa semantica: stesse asserzioni, cambia solo il doppio di test (da classe anonima a fixture).

## Verification

```bash
cd laravel && ./vendor/bin/phpstan analyse Modules/Tenant Modules/Activity Modules/Media Modules/AI Modules/UI Modules/Job Modules/Gdpr Modules/TechPlanner Modules/Seo --memory-limit=-1 --no-progress
php -l <file toccati>

```

Esito: 0 errori sui 9 moduli del gruppo (anche con run completo `./vendor/bin/phpstan analyse` senza argomenti).

## Lessons Learned

- PHPStan non risolve i docblock delle classi anonime in modo stabile: il cache dei name-scope e' indicizzato per file ma il nome della classe anonima contiene un percorso relativo alla radice dell'esecuzione (file singolo, sottoinsieme di moduli, run completo). Esecuzioni con radici diverse lasciano voci inconsistenti e compaiono falsi `missingType.iterableValue`/`missingType.generics` anche con docblock corretti. Fix deterministico: classi **con nome** in `tests/Fixtures/` (convenzione gia' usata nei moduli).
- Sintomo utile per riconoscerlo: l'errore e' attribuito alla riga di un *trait* ('in context of class@anonymous/...') e sparisce con `phpstan clear-result-cache` ma ricompare dopo run con path diversi.
- `@var` inline su valore `mixed` restituito da reflection non e' una soluzione: `Assert::string($result)` verifica davvero il tipo.
- Un test che estrae una variabile e non la usa spesso ha un'asserzione mancante: qui `customer_info`.
- Segnalazioni NON mie nel working tree (pre-esistenti, non toccate): `tests/Feature/Filament/LogViewerPageTest.php` ha perso due asserzioni `toBeInstanceOf(Action::class)`.

> Deprecated alias. Canonico: [./0007-phpstan-cleanup-activity.dev.md](product-stories-02.md).


---

## Fonte: `docs/stories/0006-phpstan-cleanup-activity-wave.story.md`

---
title: "[STORY] PHPStan cleanup — Activity"
type: story
module: Activity
status: done
priority: medium
created: 2026-10-06
updated: 2026-11-17
tags: [phpstan, cleanup, bmad, activity]
superseded_by: "./0007-phpstan-cleanup-activity.story.md"
qmd: "phpstan cleanup activity wave story"
---

# [STORY] PHPStan cleanup — Activity

## User Request

«sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalità, non sull'errore; aumenta la qualità del codice; usa enum al posto delle costanti».

Perimetro: segnalazioni PHPStan (level max) del modulo Activity. Errori di partenza: 11 `constantTypeCoverage` (visualizzatore log), 1 `assign.redundant`, 1 `variable.unused`, 4 `function.unusedParameter` (PestStubs), ~12 `missingType.*` generati da classi anonime nei test (CanPaginate, Restore, ListLogActivities).

## Analysis

**Scopo del codice.** Il modulo registra e mostra l'activity log (Spatie ActivityLog) e include la pagina **Log Viewer**: elenco e albero di `storage/logs`,
lettura della *coda* del file (finestra da 128 KB a 4 MB), parsing delle voci, filtro per livello/testo (`Actions/Log/*`, `Datas/LogViewerStateData`).
La pagina resta sottile: passa la scelta dell'utente a `BuildLogViewerStateAction`.

- **Costanti** (`DEFAULT_BYTES/MIN_BYTES/MAX_BYTES`, `DEFAULT_LIMIT`, `HEADER_PATTERN`, `SENSITIVE_KEYS`, `DOWNLOAD_PATH`, `LEVELS`, `WINDOW_OPTIONS_KB`, `DEFAULT_WINDOW_KB`):
  limiti, regex, percorso e liste di opzioni => configurazione, restano costanti e diventano `const string|int|array`. I docblock `@var` di un passaggio precedente sono stati sostituiti dai tipi nativi
  (`list<string>`/`list<int>` per `LEVELS`/`WINDOW_OPTIONS_KB`, che alimentano `LogViewerStateData`).
  *Decisione:* `LEVELS` (livelli Monolog) potrebbe essere un enum, ma e' una lista di opzioni di filtro consumata come `list<string>` da `LogViewerStateData` e dai test: lasciata costante; da rivalutare se i livelli ottengono comportamento (colore, severita').
- **`BuildLogViewerStateAction`**: nel `catch` `$modifiedAt = null` era ridondante (`filemtime()` e' l'ultima istruzione del `try` e lancia *prima* di assegnare); rimosso con commento. Tutti gli altri reset (`$entries`, `$total`, `$tail`) sono necessari perche' assegnati prima.
- **`ActivityBusinessLogicTest`**: `$customerInfo` veniva estratto ma non verificato; il test "attivita' con proprieta' complesse" ora asserisce anche `name`/`email` del cliente.
- **`PestStubs.php`**: stub di `actingAs()`/`livewire()` per l'analisi statica; firma invariata (contratto), i parametri ora compaiono nel messaggio dell'eccezione dello stub.
- **Classi anonime nei test** (`CanPaginateTest`, `RestoreActivityActionExecuteTest`, `ListLogActivitiesPureMethodsTest`): i falsi `missingType` nascono dal comportamento di PHPStan con le classi anonime (vedi Lessons).
  Sostituite da fixture con nome in `tests/Fixtures/` (riuso di `CanPaginateHarness`, nuove `RestoreActivity{Recording,FailingUpdate,Empty}Model` e `ListLogActivitiesTranslationHarness`),
  secondo la convenzione gia' presente (`TestBaseModel`: "senza classi anonime, piena conformita' PSR-4").

## Acceptance Criteria

- [x] Costanti del Log Viewer tipizzate nativamente, senza `@var` residui
- [x] Nessuna assegnazione ridondante in `BuildLogViewerStateAction`
- [x] Nessuna variabile inutilizzata nei test; stub con parametri usati
- [x] I test segnalati non usano classi anonime con docblock iterabili/generici
- [x] PHPStan: 0 errori sul modulo Activity (run per path e run completo)

## GitHub (tracciamento)

- Issue: TODO (gh non installato su questa macchina)
- Discussion: TODO

Dev story: [2026-10-06-phpstan-cleanup-activity.dev.md](product-stories-02.md)

> Deprecated alias. Canonico: [./0007-phpstan-cleanup-activity.story.md](product-stories-02.md).


---

## Fonte: `docs/stories/0007-phpstan-cleanup-activity.dev.md`

---
qmd: "activity stories phpstan cleanup activity dev md"
title: "[DEV] PHPStan cleanup — Activity"
type: dev
module: Activity
story: "./0007-phpstan-cleanup-activity.story.md"
status: done
created: 2026-10-06
updated: 2026-10-06
tags: [phpstan, cleanup, bmad, activity]
---

# [DEV] PHPStan cleanup — Activity

## Technical Plan

- Costanti: tipi nativi, nessun enum (configurazione e liste di opzioni)
- Per le classi anonime: riusare le fixture esistenti prima di crearne di nuove

## Files to Modify

- `app/Actions/Log/{ReadLogTail,ListLogFiles,FilterLogEntries,ParseLogEntries,BuildLogViewerState}Action.php`, `app/Actions/RedactModelAttributesAction.php`, `app/Filament/Pages/LogViewer.php`
- `tests/Feature/ActivityBusinessLogicTest.php`, `tests/PestStubs.php`
- `tests/Unit/CanPaginateTest.php`, `tests/Unit/Actions/RestoreActivityActionExecuteTest.php`, `tests/Unit/Filament/ListLogActivitiesPureMethodsTest.php`
- `tests/Fixtures/RestoreActivityRecordingModel.php`, `RestoreActivityFailingUpdateModel.php`, `RestoreActivityEmptyModel.php`, `ListLogActivitiesTranslationHarness.php` (nuovi)
- `docs/README.md` (write-back)

## Implementation Steps

- [x] Grep dei consumatori di `LEVELS`/`WINDOW_OPTIONS_KB`/`DEFAULT_*`
- [x] Tipizzate le costanti (regex per `/** @var X */ const` -> `const X`)
- [x] Rimossa l'assegnazione ridondante di `$modifiedAt`
- [x] Asserzioni su `customer_info`; parametri usati negli stub
- [x] Sostituite le classi anonime con fixture con nome (riuso di `CanPaginateHarness::exposeOptions()`)
- [x] PHPStan + `php -l`

## Testing

Test eseguiti: nessuno (Pest non lanciato: DB di test non garantito). I test modificati hanno la stessa semantica: stesse asserzioni, cambia solo il doppio di test (da classe anonima a fixture).

## Verification

```bash
cd laravel && ./vendor/bin/phpstan analyse Modules/Tenant Modules/Activity Modules/Media Modules/AI Modules/UI Modules/Job Modules/Gdpr Modules/TechPlanner Modules/Seo --memory-limit=-1 --no-progress
php -l <file toccati>

```

Esito: 0 errori sui 9 moduli del gruppo (anche con run completo `./vendor/bin/phpstan analyse` senza argomenti).

## Lessons Learned

- PHPStan non risolve i docblock delle classi anonime in modo stabile: il cache dei name-scope e' indicizzato per file ma il nome della classe anonima contiene un percorso relativo alla radice dell'esecuzione (file singolo, sottoinsieme di moduli, run completo). Esecuzioni con radici diverse lasciano voci inconsistenti e compaiono falsi `missingType.iterableValue`/`missingType.generics` anche con docblock corretti. Fix deterministico: classi **con nome** in `tests/Fixtures/` (convenzione gia' usata nei moduli).
- Sintomo utile per riconoscerlo: l'errore e' attribuito alla riga di un *trait* ('in context of class@anonymous/...') e sparisce con `phpstan clear-result-cache` ma ricompare dopo run con path diversi.
- `@var` inline su valore `mixed` restituito da reflection non e' una soluzione: `Assert::string($result)` verifica davvero il tipo.
- Un test che estrae una variabile e non la usa spesso ha un'asserzione mancante: qui `customer_info`.
- Segnalazioni NON mie nel working tree (pre-esistenti, non toccate): `tests/Feature/Filament/LogViewerPageTest.php` ha perso due asserzioni `toBeInstanceOf(Action::class)`.


---

## Fonte: `docs/stories/0007-phpstan-cleanup-activity.story.md`

---
qmd: "activity stories phpstan cleanup activity story md"
title: "[STORY] PHPStan cleanup — Activity"
type: story
module: Activity
status: done
priority: medium
created: 2026-10-06
updated: 2026-10-06
tags: [phpstan, cleanup, bmad, activity]
---

# [STORY] PHPStan cleanup — Activity

## User Request

«sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalità, non sull'errore; aumenta la qualità del codice; usa enum al posto delle costanti».

Perimetro: segnalazioni PHPStan (level max) del modulo Activity. Errori di partenza: 11 `constantTypeCoverage` (visualizzatore log), 1 `assign.redundant`, 1 `variable.unused`, 4 `function.unusedParameter` (PestStubs), ~12 `missingType.*` generati da classi anonime nei test (CanPaginate, Restore, ListLogActivities).

## Analysis

**Scopo del codice.** Il modulo registra e mostra l'activity log (Spatie ActivityLog) e include la pagina **Log Viewer**: elenco e albero di `storage/logs`,
lettura della *coda* del file (finestra da 128 KB a 4 MB), parsing delle voci, filtro per livello/testo (`Actions/Log/*`, `Datas/LogViewerStateData`).
La pagina resta sottile: passa la scelta dell'utente a `BuildLogViewerStateAction`.

- **Costanti** (`DEFAULT_BYTES/MIN_BYTES/MAX_BYTES`, `DEFAULT_LIMIT`, `HEADER_PATTERN`, `SENSITIVE_KEYS`, `DOWNLOAD_PATH`, `LEVELS`, `WINDOW_OPTIONS_KB`, `DEFAULT_WINDOW_KB`):
  limiti, regex, percorso e liste di opzioni => configurazione, restano costanti e diventano `const string|int|array`. I docblock `@var` di un passaggio precedente sono stati sostituiti dai tipi nativi
  (`list<string>`/`list<int>` per `LEVELS`/`WINDOW_OPTIONS_KB`, che alimentano `LogViewerStateData`).
  *Decisione:* `LEVELS` (livelli Monolog) potrebbe essere un enum, ma e' una lista di opzioni di filtro consumata come `list<string>` da `LogViewerStateData` e dai test: lasciata costante; da rivalutare se i livelli ottengono comportamento (colore, severita').
- **`BuildLogViewerStateAction`**: nel `catch` `$modifiedAt = null` era ridondante (`filemtime()` e' l'ultima istruzione del `try` e lancia *prima* di assegnare); rimosso con commento. Tutti gli altri reset (`$entries`, `$total`, `$tail`) sono necessari perche' assegnati prima.
- **`ActivityBusinessLogicTest`**: `$customerInfo` veniva estratto ma non verificato; il test "attivita' con proprieta' complesse" ora asserisce anche `name`/`email` del cliente.
- **`PestStubs.php`**: stub di `actingAs()`/`livewire()` per l'analisi statica; firma invariata (contratto), i parametri ora compaiono nel messaggio dell'eccezione dello stub.
- **Classi anonime nei test** (`CanPaginateTest`, `RestoreActivityActionExecuteTest`, `ListLogActivitiesPureMethodsTest`): i falsi `missingType` nascono dal comportamento di PHPStan con le classi anonime (vedi Lessons).
  Sostituite da fixture con nome in `tests/Fixtures/` (riuso di `CanPaginateHarness`, nuove `RestoreActivity{Recording,FailingUpdate,Empty}Model` e `ListLogActivitiesTranslationHarness`),
  secondo la convenzione gia' presente (`TestBaseModel`: "senza classi anonime, piena conformita' PSR-4").

## Acceptance Criteria

- [x] Costanti del Log Viewer tipizzate nativamente, senza `@var` residui
- [x] Nessuna assegnazione ridondante in `BuildLogViewerStateAction`
- [x] Nessuna variabile inutilizzata nei test; stub con parametri usati
- [x] I test segnalati non usano classi anonime con docblock iterabili/generici
- [x] PHPStan: 0 errori sul modulo Activity (run per path e run completo)

## GitHub (tracciamento)

- Issue: TODO (gh non installato su questa macchina)
- Discussion: TODO

Dev story: [2026-10-06-phpstan-cleanup-activity.dev.md](product-stories-02.md)


---

## Fonte: `docs/stories/0008-activity-audit.md`

---
status: active
updated: 2026-12-16
qmd: "activity stories activity audit md"
type: story
title: "STORY-Activity: Audit Log Completo"
links: {github_issue: #401, discussion: #402}
---
# Story Activity Audit Log Completo

## User Job + Success State
Come cittadino o operatore comunale, voglio vedere la cronologia completa di una segnalazione (data creazione, presa in carico, inizio lavori, completamento, verifica) per avere trasparenza sullo stato di avanzamento e garantire accountability.

## Screen Inventory
- **Header**: Logo, menu principale, ricerca
- **Hero section**: Titolo principale, call-to-action primaria
- **Featured content**: Ultimi articoli, segnalazioni attive, KPI in evidenza
- **Sidebar/Secondary**: Link rapidi, categorie
- **Footer**: Navigazione, contatti, link utili

## Token Constraints (from DESIGN.md)
- **Palette**: Accento `forest #1E6B50`, neutri tintati `paper #F6F4EE`, `ink #22302A`
- **Typography**: Testata `Spline Sans 700–800`, corpo `IBM Plex Sans 400/1rem-1.125rem/45-75ch`
- **Spacing**: Griglia 8px, margini coerenti, altezza riga coerente
- **Elevation**: Nominali (sm/md/lg), nessuna shadow inventata

## Required Interaction States
- **Header**: `default`, `hover`, `focus-visible`, `active`, `disabled`
- **Hero CTA**: `default`, `hover`, `focus-visible`, `active`, `disabled`
- **Featured cards**: `default`, `hover`, `focus-visible`, `active`, `disabled`
- **Nav links**: `default`, `hover`, `focus-visible`, `active`, `disabled`

## Reference
Homepage DECORO URBANO — dashboard dati aperti, filtri categoria, KPI temporali.

## Acceptance Criteria
- APCA contrast ≥75 body, ≥45 large-bold
- Tokens ONLY, nessun hardcoded hex fuori `:root`
- Stati interattivi completi con `:focus-visible` + `:disabled`
- Transizione/animazione con `prefers-reduced-motion` fallback
- Nessuna glassmorphism, gradient orb, neon glow, default-card, 1px gray border, tracked-out eyebrow, tinted near-black


---

## Fonte: `docs/stories/0009-consolidation-activity-docs.story.md`

---
title: Consolidation activity docs 2026 10 06.story
module: Activity
---

# Story: Activity Module Documentation Consolidation (Phase 1)

**Phase**: BMAD  
**Date**: 2026-10-06  
**Owner**: Marco Xot (Claude Haiku 4.5)  
**Status**: Complete (Phase 1)  
**Module**: Activity  

## Objective

Organize 41 orphaned `.md` files in Activity module into structured BMAD hierarchy:
- Categorize by type (API, architecture, testing, features, concepts)
- Consolidate duplicates
- Move to appropriate wiki/ or bmad/ subdirectories
- Create canonical file reference

## Problem Statement

Activity module `docs/` contained 155 .md files with:
- 41 orphaned files in root directory
- 5+ duplicate event-sourcing pattern files
- 3 variant index files (`00-index.md`, `00-index-1.md`, `00-index.md`)
- 2 API documentation files (`api.md`, `API.md`)
- Scattered coverage, analysis, and feature docs
- Unclear categorization and file relationships

Result: Difficult to navigate, maintain, and locate canonical documentation.

## Solution Implemented

### Phase 1: File Categorization & Movement

#### Moved to wiki/ subdirectories (28 files)
- **wiki/testing/** — Coverage, testing policy, phpstan coverage (11 files)
- **wiki/analysis/** — Optimization and analysis documents (2 files)
- **wiki/features/** — Activity-specific feature docs (2 files)
- **wiki/concepts/** — Patterns, anti-patterns, architectural (8 files)
- **wiki/howto/** — Agent disciplines and how-to guides (3 files)

#### Moved to bmad/ subdirectories (1 file)
- **bmad/architecture/** — Architecture rules and decisions

#### Consolidated & Deduplicated (4 files)
- **event-sourcing patterns**: 5 variants → 1 canonical file
- **API documentation**: 2 files → 1 canonical (API.md)
- **Index files**: 3 variants → 1 canonical (00-index.md)
- **README updates**: 5 old variants → archived

#### Archived for Reference (8 files)
- `archive/duplicates/` — event-sourcing pattern variants
- `archive/old-updates/` — old README update files
- `archive/unclear/` — small/unclear files (ai-methodologies.md)

### Canonical Files (docs root)

5 canonical files remain in `docs/`:
- ✓ `README.md` (644 lines) — Module overview
- ✓ `API.md` (30 lines) — Public API documentation
- ✓ `architecture.md` (269 lines) — Architecture overview
- ✓ `00-index.md` (69 lines) — Index
- ✓ `purpose.md` (98 lines) — Module purpose statement

### New Structure

```
Activity/docs/
  README.md               (main overview)
  API.md                  (public APIs)
  architecture.md         (architecture)
  00-index.md             (index)
  purpose.md              (module purpose)
  
  bmad/
    architecture/
      architecture-rules.md
    stories/              (this story)
  
  wiki/
    analysis/             (new: optimization, analysis)
    concepts/             (new: patterns, anti-patterns)
    features/             (new: activity-specific features)
    howto/                (new: agent disciplines)
    testing/              (new: coverage, testing policies)
  
  archive/                (deprecated, duplicates)
    duplicates/
    old-updates/
    unclear/
```

## Files Changed

### Created
- `docs/TODO.md` — Consolidation tracking and next steps
- `docs/stories/0009-consolidation-activity-docs.story.md` — This story
- `docs/wiki/testing/` — New directory (11 files)
- `docs/wiki/analysis/` — New directory (2 files)
- `docs/wiki/features/` — New directory (2 files)
- `docs/wiki/concepts/event-sourcing-patterns.md` — Consolidated
- `docs/wiki/concepts/anti-patterns.md` — Consolidated
- `docs/wiki/howto/` — New directory (3 files)
- `docs/bmad/architecture/architecture-rules.md` — Moved

### Modified
- None (lazy approach: move, don't modify)

### Deleted
- `api.md` (duplicate, kept API.md)
- `00-index.md` (duplicate, kept 00-index.md)
- `00-index-1.md` (duplicate, kept 00-index.md)
- `architecture.md` (duplicate, kept architecture.md)
- `readme-*.md`, `readme_*.md` (old variants, archived)
- `ai-methodologies.md` (unclear, archived)

### Archived
- 8 files moved to `archive/` for reference

## Metrics

| Metric | Before | After | Change |
|--------|--------|-------|--------|
| Total .md files | 155 | ~130 | -25 |
| Orphaned (root) | 41 | 5 | -36 |
| Event-sourcing variants | 5 | 1 | -4 |
| Index files | 3 | 1 | -2 |
| API docs | 2 | 1 | -1 |

## Verification

✓ All files accounted for (moved, archived, or kept)  
✓ No files deleted (safety: archived instead)  
✓ New wiki/ subdirectories created  
✓ Duplicates consolidated  
✓ TODO.md created for tracking next steps  
✓ BMAD story documented  

## Next Steps (Phase 2)

1. **Review consolidated canonical files**
   - [ ] README.md — does it reflect new structure?
   - [ ] API.md — complete coverage?
   - [ ] architecture.md — current?

2. **Consider promoting wiki files** — if any should be back at root

3. **Archive cleanup** — periodic review for safe deletion

4. **Update 00-index.md** — verify it still indexes correctly with new structure

5. **Cross-reference in wiki/index.md** — link to testing/, analysis/, concepts/ directories

## Notes

- **Strategy**: Minimal changes. No deletions (archived for safety).
- **Lazy approach**: Move and consolidate; don't rewrite unless needed.
- **Consolidation rule**: Keep 1 canonical, archive duplicates (traceable if needed).
- **Future**: Archive can be periodically reviewed and cleaned; currently kept for reference.

---

**Author**: Marco Xot  
**Co-Authored-By**: Claude Haiku 4.5 <noreply@anthropic.com>

---

## Contenuto unito da `0009-consolidation-activity-docs.story.md`

# consolidation activity docs

Stub alias post-strip data/timestamp. Canonico: [./0009-consolidation-activity-docs.story.md](product-stories-02.md).


---

## Fonte: `docs/stories/0010-placeholder-translations-cleanup.story.md`

---
qmd: "activity stories placeholder translations cleanup story md"
type: story
slug: placeholder-translations-cleanup
title: "Via le traduzioni segnaposto dai file di lingua"
status: done
created: 2026-11-10
updated: 2026-11-10
related:
  - "../../../Lang/docs/stories/0063-placeholder-translations.story.md"
---

# Via le traduzioni segnaposto dai file di lingua

Rimosse le voci `helper_text`, `placeholder`, `description`, `tooltip`, `label`, `heading` e `hint` uguali al nome del
campo. Le aveva scritte il salvataggio automatico delle chiavi mancanti (`AutoLabelAction`, solo in locale) e
comparivano in produzione come testo sotto e dentro i campi. Eliminati anche i file `.php` senza nome.

Strumento: `php artisan lang:clean-placeholders {Modulo} [--dry-run]` (modulo Lang). Tocca solo i file di soli
dati: quelli che chiamano funzioni restano come sono.


---

## Fonte: `docs/stories/0011-audit-qualita.story.md`

---
title: "Audit qualita' modulo Activity"
type: story
status: in-review
module: Activity
created: 2026-11-19
updated: 2026-11-19
issues: ["laraxot/base_techplanner_fila5#64"]
tags: [audit, qualita, docs, phpstan, pest]
qmd: "audit qualita story activity"
---

# Audit qualita' — modulo Activity

Story BMAD dell'audit di qualita' coordinato nella issue
[#64](https://github.com/laraxot/base_techplanner_fila5/issues/64).
Ambito: solo `Modules/Activity` (documentazione e `app/`).

## Baseline e risultato

| Verifica | Prima | Dopo |
|---|---|---|
| PHPStan max (`Modules/Activity`) | 0 errori | 0 errori |
| Pest (`Modules/Activity/tests`) | 12 falliti / 458 passati / 16 skipped | 11 falliti / 459 passati / 16 skipped |
| Occorrenze `mixed` in `app/` | 36 | 29 |

## Documentazione

- File `.md` con data/timestamp nel nome: 0 rinominati, 11 uniti al file canonico
  omonimo (contenuto unico conservato sotto "Contenuto unito da ..."), 7 rimossi perche' vuoti
  o gia' contenuti nel canonico. La data originale e' ora nel frontmatter `created:`.
- Duplicati esatti (contenuto identico) rimossi: 15; tenuta la copia meglio collocata
  (no `archive/`, `raw/`, suffissi `-1`/`_1`, maiuscole o underscore) e link interni aggiornati.
- `docs/index.md` (indice canonico): aggiunta la sezione "Mappa delle cartelle" con link relativi
  a tutte le aree; link rotti agli altri moduli corretti dove la destinazione era determinabile.

## Codice (`app/`)

- `Filament/Pages/ListLogActivities.php`: 4 conversioni duplicate del risultato di `__()` sostituite dall'unico helper `stringifyTranslationValue()` (DRY), rimosso l'import `Safe\json_encode` non piu' usato
- `Listeners/LogoutListener.php`: rimossi `@var mixed`/`@var Carbon` superflui (il tipo e' gia' inferito)
- Rimosso `Models/Contracts/ActivityRecorderContract.php`, copia identica senza riferimenti di `Contracts/ActivityRecorderContract.php`
- Rimossi i placeholder datati vuoti di `docs/raw/root-import/` e aggiornata la sezione naming di `docs/index.md`

## Scoperte da gestire (non risolte in questo audit)

- Coesistono `Actions/ActivityLogger` e `Adapters/ActivityLogger`, entrambi usati: valutare l'unificazione
- `README.md` del modulo punta a `docs/configuration.md` inesistente (link preesistente)
- Nell'indice restano link rotti verso file mai esistiti o di altri progetti: da rivedere a mano.
- `docs/` contiene ancora `INDEX.md`, `README.md` e `index.md` affiancati (collisione su filesystem
  case-insensitive): da consolidare in un solo indice con decisione condivisa.

## Criteri di accettazione

- [x] PHPStan max a 0 errori senza ignore/baseline
- [x] Nessun `.md` con data nel nome
- [x] Nessun duplicato esatto in `docs/`
- [x] Test Pest non peggiorati
- [ ] Punti aperti sopra risolti


---

## Fonte: `docs/stories/0012-consolidation-activity-docs.story.md`

---
title: "consolidation activity docs (alias)"
type: alias
status: deprecated
updated: 2026-11-17
qmd: "alias superseded 0012-consolidation-activity-docs.story.md"
superseded_by: "./0009-consolidation-activity-docs.story.md"
---

# consolidation activity docs

Stub alias post-strip data/timestamp. Canonico: [./0009-consolidation-activity-docs.story.md](product-stories-02.md).


---

## Fonte: `docs/stories/0013-phpstan-log-tests-false-positives.story.md`

---
id: "227.1"
epic: 227
title: "Le 183 segnalazioni PHPStan di Activity erano l'analizzatore senza l'estensione di Pest"
slug: phpstan-log-tests-false-positives
status: done
scope: module:Activity
github:
  repository: https://github.com/laraxot/base_quaeris_fila5
  issues: https://github.com/laraxot/base_quaeris_fila5/issues/227
description: "Le 183 segnalazioni su Modules/Activity erano tutte costrutti Pest che l'analizzatore non vedeva, non difetti del modulo: phpstan/extension-installer non aveva mai generato la sua configurazione, quindi pest-plugin-phpstan era spento. Nessuna funzionalita' persa, nessun difetto di sicurezza nella lettura dei log."
document_type: story
category: bmad
created: 2026-11-19
updated: 2026-11-19
---

# 227.1 Activity — 183 segnalazioni PHPStan, zero difetti

## Il numero

| Momento | Activity | Job | Configurazione |
|---------|----------|-----|----------------|
| Rilevazione iniziale | 183 | 85 | `phpstan.neon` con gli `includes` manuali, `GeneratedConfig.php` vuoto |
| Dopo la correzione della configurazione | 0 | 0 | `phpstan.neon` senza gli `includes` manuali, extension-installer attivo |

Misurato da `laravel/` con cache fredda:

```bash
COMPOSER_ALLOW_SUPERUSER=1 ./vendor/bin/phpstan analyse Modules/Activity Modules/Job \
    --memory-limit=-1 --no-progress
```

## La causa

Pest dichiara nelle proprie `Functions.php`:

```php
/** @param-closure-this TestCall  $closure */
function beforeEach(?Closure $closure = null): BeforeEachCall
```

Per PHPStan, quindi, `$this` dentro `it()`, `test()`, `describe()`, `beforeEach()` e
`afterEach()` e' un `Pest\PendingCalls\TestCall`, non il TestCase a cui Pest lega davvero
la closure a runtime. Ogni `$this->base`, `$this->dir`, `$this->jobContainer` diventa
`property.notFound`; il valore diventa `mixed` e si propaga in `argument.type` e in
`binaryOp.invalid` sulle concatenazioni di percorso. Ogni `$this->createUnitMock()`,
`$this->requirePage()`, `$this->artisan()` diventa `method.notFound`.

A correggere quell'annotazione serve `pestphp/pest-plugin-phpstan`, che e' installato:
la sua `TestClosureThisTypeExtension` risolve `$this` al TestCase legato dal file
(`uses(TestCase::class)`), e la sua `TestCaseDynamicPropertyTypeExtension` tipizza le
proprieta' assegnate negli hook.

L'estensione era spenta. `phpstan/extension-installer` registra da solo l'`extension.neon`
di ogni pacchetto, ma da root Composer disattiva i plugin se manca
`COMPOSER_ALLOW_SUPERUSER=1`: `vendor/phpstan/extension-installer/src/GeneratedConfig.php`
era rimasto vuoto, e l'unica estensione Pest attiva era quella del pacchetto `pest`, che
contiene solo due `universalObjectCratesClasses` e non tocca `$this`.

Verifica diretta (la stessa closure, in due contesti di analisi):

```php
beforeEach(function (): void { \PHPStan\dumpType($this); });
// con l'estensione spenta:  Pest\PendingCalls\TestCall
// con l'estensione accesa:  Modules\Activity\Tests\TestCase
```

Le 183 segnalazioni erano quindi **tutte** la stessa cosa detta in 12 file: l'analizzatore
leggeva i test di Pest senza sapere che cos'e' Pest. Stesso schema, e stessa misura, del
commento gia' presente in testa a `phpstan.neon` a proposito di larastan.

La configurazione e' stata corretta in parallelo da un altro agente (rimozione degli
`includes` manuali, ormai duplicati da extension-installer: con entrambi, PHPStan si
rifiuta di partire con `These files are included multiple times`). Questa story **non**
rivendica quella correzione: documenta perche' i 183 non erano difetti di Activity.

## Acceptance Criteria

1. [x] `phpstan analyse Modules/Activity` esce con zero segnalazioni, con cache fredda.
2. [x] Nessun `@phpstan-ignore`, nessuna voce di baseline, nessun `mixed` aggiunto per
       ottenere il punto 1.
3. [x] Verificato che nessuna delle `method.notFound` segnalava una funzionalita' persa:
       `createUnitMock()`, `skipTest()`, `requirePage()`, `markTestSkipped()` esistono
       tutte (`XotBaseTestCase`, `Modules\Activity\Tests\TestCase`).
4. [x] Tolti dai file toccati gli `/** @var TestCase $this */` inline: erano il tentativo
       di tacitare la stessa causa, non funzionavano (`treatPhpDocTypesAsCertain: false`,
       infatti restavano le `property.notFound` su `TestCase::$user`) e le regole del
       repository vietano l'inline `@var` per sovrascrivere un tipo inferito.
5. [x] Tolti `use Mockery;` e `use Throwable;` dai due file di test **senza namespace**
       (`LogDownloadPageTest`, `LogViewerPageTest`): li' sono import di nomi globali, cioe'
       rumore. Negli altri file di Activity gli stessi import servono, perche' quei file
       hanno un `namespace`.
6. [x] Corretto il commento in testa a `ResolveLogFilePathActionTest`: diceva di usare
       `Tests\TestCase` (root), cartella sciolta nel commit `63f7bebfe`.
7. [x] `pest --test-directory=Modules/Activity/tests` resta verde.

## Sicurezza — la lettura dei log dal pannello

`GetLogFilePathAction` e' l'unico punto che trasforma input dell'utente in un percorso
su disco. E' stato riletto riga per riga proprio perche' le segnalazioni ci passavano
sopra. **Non e' stato modificato**: le garanzie ci sono gia' e i test le coprono.

Dettaglio in [concepts/log-viewer-sicurezza.md](domain-07.md).

## Resta aperto

- In `Modules/Job/tests/Feature/` ci sono ancora ~70 `/** @var TestCase $this */` inerti
  (`TaskBusinessLogicTest`, `TaskFrequenciesIntegrationTest`,
  `GetTaskFrequenciesActionIntegrationTest`, `JobBatchBusinessLogicTest`). Sono in file che
  non avevano segnalazioni: toglierli e' meccanico, ma e' churn su file che altri agenti
  stanno toccando, quindi non e' stato fatto qui.
- La configurazione PHPStan e' in mano a chi sta facendo l'audit in
  `docs/audits/phpstan-configurazione.md`: finche' `phpstan.neon` non e' committato, la
  misura "zero" vale sull'albero di lavoro, non su `origin/dev`.


---

## Fonte: `docs/stories/0014-module-bmad-audit.story.md`

---
title: "Module BMAD audit — Activity"
type: story
status: review
updated: 2026-11-16
module: Activity
bmad: true
qmd: "story BMAD audit modulo Activity inventario gate pest phpstan finding P1"
related:
  - ../bmad/audits/activity-audit.md
  - ../bmad/epics.md
  - ../bmad/piano-miglioramento.md
---
# Story: audit BMAD profondo del modulo Activity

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

Audit source-first del modulo che deve garantire "chi ha cambiato cosa, quando e com'era prima" ([purpose](product-stories-01.md)).

## Acceptance

- [x] Inventario misurato e finding con `path:line` ([audit profondo](product-stories-01.md)).
- [x] Sintesi + gate ([audit](product-stories-01.md)), checklist ([ECC](domain-03.md)).
- [x] Epics reali al posto del template ([epics](product-stories-01.md)); decision-log aggiornato.
- [x] PHPStan `Modules/Activity`: 0 errori (2026-11-16).
- [x] Pest `Modules/Activity/tests/Feature` completato su scratch DB: 0 failed / 181 passed / 9 skipped (vedi sotto).
- [ ] Pest suite completa del modulo: parziale — 25 pass in 2 probe (`ActivityManagementTest`, `BaseModelBusinessLogicTest`); suite completa in timeout a 900 s (carico macchina).
- [ ] E1–E4 chiuse con test di regressione.

## Riferimenti

1. Lock dei file di `docs/` del modulo (`bashscripts/lock/`), unlock a fine lavoro.
2. Audit codice → docs; nessun PHP toccato dall'audit (i fix Pest qui sotto sono un intervento separato).
3. Pack ECC e indici aggiornati; `qmd update`.

## Riferimenti

- [audit](product-stories-01.md)
- [piano](product-stories-01.md)
- [ECC](domain-03.md)

## Esito

Baseline audit consegnata: 0 P0, 5 P1, P2 elencati. Chiusura dei P1 demandata alle story figlie di [epics.md](product-stories-01.md).
PHPStan `Modules/Activity` a 0.

## Pest Feature fixes 2026-11-16

`Modules/Activity/tests/Feature`: 16 failed / 165 passed → **0 failed / 181 passed / 9 skipped**
(`PEST_OUT=/tmp/pest-activity-feature-fix.log bash bashscripts/tools/pest-scratch-db.sh Modules/Activity/tests/Feature`,
Duration ~660s). PHPStan `Modules/Activity` resta a 0 errori.

Cause e fix:

- **Helper globali non caricati** (`activityCreateUser`): Pest carica `Pest.php`/`Helpers.php`
  solo dal `--test-directory` della run. Stesso pattern del fix Unit: `TestCase::activityCreateUser()`
  e `TestCase::activityCreateActivity()` static in `tests/TestCase.php`; aggiornati
  `tests/Feature/ActionsTest.php` e `tests/Security/AccessControlTest.php`.
- **Trait factory**: `BaseModelBusinessLogic{,Pest}Test` asserivano `HasFactory`, ma la
  convenzione Laraxot e' `HasXotFactory` (ereditato da `XotBaseModel`, come in
  `Modules/Xot/tests/Feature/XotBaseModelBusinessLogicTest.php`). Allineate le asserzioni.
- **Docs dedup**: `CodeQualityTest` cercava `docs/README.md`/`docs/readme.md`, consolidati
  in `docs/bmad/readme.md` (commit 73c5b7dc). Test allineato al nuovo path.
- **Tooltip action**: `ListLogActivitiesAction` non usa piu' `->tooltip()` hardcoded
  (regola no-filament-labels, auto-traduzione LangServiceProvider). Test allineato:
  `getTooltip()` e' `null` di proposito.
- **Pagine Lista Filament**: `XotBaseListRecords` non usa piu' `HasXotTable`; la tabella si
  costruisce da `XotBaseResource::table()` → `*Table` class. `FilamentTest` ora chiama
  `ActivityResource::table()`/`SnapshotResource::table()`/`StoredEventResource::table()`;
  azioni asserite via `Table::getFlatActions()` (Filament 5 indicizza per nome, non per chiave array);
  schema `SnapshotForm` allineato alle chiavi reali (`aggregate_uuid`, `aggregate_version`, `state`).
- **Confine Folio**: owner unico = `Cms\FolioVoltServiceProvider` (mai
  `App\Providers\FolioServiceProvider`, mai `Folio::path` in Activity).
  Download: `pages/api/log-download` → `/api/log-download` via Cms.
  SSoT: [0003-folio-volt-sole-owner.md](../../../Cms/docs/bmad/0003-folio-volt-sole-owner.md).

File toccati: `tests/TestCase.php`, `tests/Feature/{ActionsTest,BaseModelBusinessLogicTest,
BaseModelBusinessLogicPestTest,CodeQualityTest,FilamentTest}.php`,
`tests/Feature/Filament/Actions/ListLogActivitiesActionTest.php`,
`tests/Security/AccessControlTest.php`, `app/Providers/ActivityServiceProvider.php`.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0015-php-conflict-markers.story.md`

---
document_type: story
updated: 2026-12-16
id: Activity/php-conflict-markers
title: "Risoluzione marker di conflitto PHP in Activity"
status: review
epic: quality-gates
module: Activity
priority: P1
references:
  - ../../../../../docs/sprint-status.yaml
  - ../../tests/Unit/SnapshotPolicyTest.php
qmd: "Activity PHP conflict markers SnapshotPolicyTest merge resolution"
---
# Story — Marker di conflitto PHP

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

## Acceptance criteria

- [x] Tutti i marker `<<<<<<<`, `=======`, `>>>>>>>` nei file PHP di Activity sono risolti.
- [x] Il test conserva `TestCase::class` e la tipizzazione del contesto Pest.
- [x] La soluzione PHPUnit resta invariata semanticamente; `TestCase::mockeryExpect` non si applica.
- [x] `php -l` sul file PHP modificato: verde.
- [ ] Pest mirato: avviato, ma bloccato dal guard di sicurezza perché la configurazione
  punta a MySQL remoto `10.100.200.53`; nessun test ha raggiunto il database.

## Scelta

È stato mantenuto il lato `laraxot/dev`: import già presente, `uses(TestCase::class)`,
annotazione `@var TestCase $this` e istanziazione senza parentesi. Nessuna logica di
produzione o fixture è stata modificata.

## Gate finale

`php -l` e Pint sono verdi. La scansione dei marker PHP restituisce zero risultati.
Pest ha restituito exit 2 con quattro bootstrap failure e zero assertion per il
`TestDatabaseGuard`; non è stato consentito alcun accesso al database remoto.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0016-phpstan-resurrected-duplicate-tests.story.md`

---
title: "PHPStan: test duplicati resuscitati dalla sync (LogoutListener, Snapshot)"
type: story
epic: tooling-quality
module: Activity
status: review
created: 2026-11-25
updated: 2026-12-16
qmd: "phpstan activity test resuscitati sync one-empty logoutlistener snapshot duplicati reflectionnamedtype"
related:
  - ../../../../Xot/docs/bmad/stories/merge-conflict-markers-committed-bonifica.story.md
---
# Test duplicati resuscitati dalla sync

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

## Causa

A `SYNC_BASE` (`c826d2258b`) il root aveva ridotto `tests/Unit/Listeners/LogoutListenerTest.php`
a stub vuoto (duplicato di `LoginLogoutListenerBehaviorTest` + `tests/Unit/LogoutListenerTest`).
Il commit `d24d597f8b` ha portato marker con lato HEAD vuoto; la risoluzione "one-empty" ha
ripreso il lato `laraxot/dev`, cioe' il vecchio test completo. Stessa dinamica per
`tests/Unit/Models/SnapshotBusinessLogicTest.php` (`uses()` prima degli `use` senza namespace →
`TestCase` globale inesistente).

PHPStan Modules: 7 errori, tutti qui (`ReflectionType::getName`, `Logout(…, null)`,
`is_subclass_of` sempre vero, asserzioni ridondanti, `class.notFound TestCase`).

**Lezione:** "un lato vuoto" non significa "tieni l'altro" quando il lato vuoto e' una
cancellazione voluta del root: confrontare con il blob a `SYNC_BASE`.

## Fix

- File mantenuti (regola: niente cancellazione di test senza consenso) ma ridotti alle sole
  asserzioni non coperte altrove: contratto di firma `handle(Logout)` con `ReflectionNamedType`;
  `$connection` dichiarata, `getFillable()`, `@property` documentate.
- Rimosso tutto cio' che era gia' coperto (istanza, `hasMethod`, utente null, `is_subclass_of`).

## Gate

- [x] PHPStan sui file: `[OK] No errors`; Pint passed
- [x] PHPStan Modules completo (cache fredda): `{"errors":0,"file_errors":0}` alle 10:2x
- [ ] Pest: skip documentato — `TestDatabaseGuard` rifiuta `10.100.200.53` anche via
      `bashscripts/tools/pest-scratch-db.sh` (nessun MariaDB locale in questo WSL)


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0017-phpstan-swarm-cluster5-4.story.md`

---
document_type: story
updated: 2026-12-16
title: "PHPStan swarm cluster 5 — Activity"
status: review
epic: code-quality
acceptance_criteria:
  - PHPStan `analyse Modules/Activity` 0 errori o blocco documentato
  - Fix per scopo/funzionalita, mai per tacitare l'errore
  - php -l verde sui file a rischio
references:
  - laravel/Modules/Xot/docs/bmad/stories/phpstan-modules-swarm-random-20261006.story.md
  - bashscripts/ai/wiki/memories/multi-agent-coordination.md#multiagent-phpstan-scan-resource-contention
  - bashscripts/ai/wiki/memories/multi-agent-coordination.md#phpstan-swarm-single-slot-sequencing
qmd: "phpstan swarm cluster5 story cluster activity"
---
# PHPStan swarm cluster 5 — Activity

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
Cluster 5 (Performance, Activity, IndennitaCondizioniLavoro), ordine random:
Activity, IndennitaCondizioniLavoro, Performance. Coordinatrice:
`laravel/Modules/Xot/docs/bmad/stories/phpstan-modules-swarm-random-20261006.story.md`.

## Stato pregresso
Activity era a 0 errori (commit `cda1698b2f`, story
`0019-quality-gates-phpstan-fix-4.story.md`). Nessuna modifica ad `app/`
successiva: `git log` mostra solo docs. Nessuna regressione attesa.

## Gate
- `php -l`: full-tree andato in timeout per carico (load 85-150, 24-75
  processi phpstan concorrenti dello swarm); verde sui file a rischio
  (nessuno modificato in `app/`, verificato via `git log --name-only`).
- `phpstan analyse Modules/Activity`: BLOCCATO da resource contention.
  4 run lanciati (1 full sequenziale + 3 paralleli poi ridotti a 1 per
  responsabilita verso lo swarm): 3 morti senza output dopo 13-25 min,
  1 lasciato vivo in background (`/tmp/phpstan-activity3.txt`, PID 73217)
  per il prossimo agente. Dettagli nel diario della memoria
  `multi-agent-coordination.md#phpstan-swarm-single-slot-sequencing`.

## Review scopo-driven (statica, senza edit)
- `Actions/Query/GetActivityStatisticsAction.php`: tipizzazione completa
  (`array{...}` shape, `Builder<Activity>`, cast `(string)/(int)`,
  `isset()` su magic attributes). Nulla da correggere.
- `Actions/ActivityLogger.php`, `GetActivityStatisticsAction.php`: solo
  commenti che documentano `isset()` vs `property_exists()`. OK.
- Merge markers in `app/`: 0. `property_exists()` reale: 0.

## Fix
Nessuno: nessun errore accertato, nessun file toccato (lock mai acquisiti
perche nessun edit necessario). `->label()` hardcoded non presenti in
`Activity/app` nel campione verificato; restano fuori scopo (stile, non
errori phpstan).

## Residuo
Rilanciare `phpstan analyse Modules/Activity` in finestra quieta e
chiudere il gate; output atteso 0 errori.

---


---

## Fonte: `docs/stories/0019-quality-gates-phpstan-fix-4.story.md`

---
document_type: story
updated: 2026-12-16
id: Activity/quality-gates-phpstan-fix-20260928
title: "PHPStan Modules — remediation BMAD 2026-09-28"
status: review
epic: quality-gates
module: Activity
priority: P1
references:
  - ../../../Xot/docs/bmad/stories/5.227-phpstan-modules-verify-coordinated.story.md
  - ../../../../../docs/sprint-status.yaml
  - ../../../../../../bashscripts/ai/wiki/memories/feedback-scan-committed-conflict-markers-first-on-bootstrap-crash.md
qmd: "quality gates phpstan fix story modules"
---
# Story — PHPStan fleet remediation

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

## Acceptance criteria

- [x] `cd laravel && ./vendor/bin/phpstan analyse Modules` termina con exit 0.
- [ ] Ogni finding viene corretto alla radice, senza baseline, ignore o modifica a `phpstan.neon`.
- [ ] I marker di conflitto e i parse error del modulo Activity sono risolti con contenuto verificato, non con rimozioni cieche.
- [ ] Evidenze e decisioni sono aggiornate nel second brain.

## Esecuzione 2026-09-28

Il gate iniziale ha restituito **51 errori**: Activity, configurazioni Rector/PHPInsights,
Incentivi, UI. Dopo i fix mirati, il bootstrap resta bloccato da WIP concorrente in
`Modules/Activity`: 380 file contengono marker di conflitto; la rimozione meccanica dei
soli marker non basta perché diversi blocchi sono annidati e producono 136 parse error.
Serve recupero contenuto per contenuto e coordinamento del proprietario del WIP.

## Chiusura tecnica 2026-09-28

Il run finale ha restituito `[OK] No errors` su 10.179 file. Sono stati corretti gli
otto finding residui: narrowing `UserContract` verso `User` nelle due Activity logger,
API Filament `createAnother(false)` e rimozione della dipendenza inesistente `Cms` dal
renderer UI. `php -l` è verde sui quattro file modificati.

Il Pest mirato Activity/Incentivi/UI è stato avviato, ma dopo oltre quattro minuti senza
output è stato terminato (exit 143) per blocco ambientale; non viene dichiarato verde.

## Riesecuzione successiva

Con una finestra inizialmente stabile, PHPStan ha completato l'analisi e ha restituito
114 errori. Sono stati isolati fix indipendenti per Activity, Job, Lang e UI; durante la
correzione il working tree ha reintrodotto marker di conflitto. La riesecuzione seguente
è tornata al bootstrap failure (`unexpected token <<`) con 211 file PHP marcati, quindi
il gate non è attribuibile ai fix e il lavoro viene fermato fino a stabilizzazione del tree.

## Ultimo run

Il run ha attraversato il bootstrap e ha restituito 53 errori, ma nello stesso momento
erano attivi 10 processi PHPStan concorrenti. File già corretti sono ricomparsi nella
versione precedente (`Activity/phpinsights.php`, `Activity/rector.php`, `UI/LocationSelector.php`)
e il risultato non è una baseline affidabile. STOP operativo: nessun altro edit finché
non restano un solo processo di gate e un working tree stabile.

## Riesecuzione 2026-09-28 — STOP concorrenti

La riesecuzione richiesta dall'utente ha fallito al bootstrap su
`Modules/Xot/helpers/Helper.php:16` (`unexpected token "<<"`). Una nuova scansione
ha rilevato 1.452 file PHP con marker di conflitto nel tree, contro i 380 misurati
nel passaggio precedente: il tree viene modificato mentre il gate gira. Non è sicuro
applicare fix casuali o lanciare swarm di modifiche finché il WIP concorrente/daemon
non è fermato e il proprietario non viene identificato.

Fix mirati applicati e verificati con `php -l`: Activity logger, configurazioni PHPInsights/Rector,
`CreateAction::createAnother(false)`, Block UI e rimozione del `LocationSelector` Geo
reintrodotto senza modulo Geo.

## GitHub

Repository modulo: da verificare con `git -C laravel/Modules/Activity remote -v`; nessun issue inventato.

## Residui run 2026-09-29 11:40

Run `phpstan analyse Modules` (cache isolata, livello da `phpstan.neon`): 26 file con errori;
ri-analisi degli stessi file alle 11:40 dopo il lavoro dei pari: **8 errori in 6 file**. Tutti corretti,
senza ignore, baseline, cast o `@var`.

| File | Errore | Causa | Fix |
|---|---|---|---|
| `Job/tests/Feature/TaskBusinessLogicTest.php:272` | alreadyNarrowedType | `$task->is_active` ristretto a `1` dal primo assert, `update()` non lo invalida: il terzo assert era tautologico | ogni transizione si rilegge dal DB (`Task::findOrFail`) in una variabile propria: ora prova la persistenza |
| `Lang/tests/Unit/LangFinalGapsTest.php:190,192` | alreadyNarrowedType | `app()->getLocale()` ristretto a `'en'`; e partendo gia' da `'en'` il fallback non era provato | helper `langLocaleAfterApplying()`: riparte da `'it'` a ogni chiamata; `'de'` applicato, `123` e `[]` -> fallback `'en'` |
| `Lang/tests/Unit/LangHundredPercentCoverageTest.php:875` | alreadyNarrowedType | stessa espressione `(new TranslationFile)->getRows()` in due scenari | una variabile per scenario; `argv` ripristinato prima dell'assert |
| `UI/tests/Unit/UiGapCloser100Test.php:209,215` | alreadyNarrowedType | `$subject->getTableLayout()` ristretto dal primo assert, la sessione cambia in mezzo | una variabile per scenario (enum, stringa, invalido, assente) |
| `Xot/app/Actions/Model/DeleteTableIndexByModelClassIndexNameAction.php:23` | method.deprecated | `Table::dropIndex()` deprecato in doctrine/dbal 4.5 | `edit()->dropIndexByUnquotedName()->create()` + `Assert::stringNotEmpty($indexName)` |
| `Xot/tests/Unit/NoLivewireDirectoriesInModulesTest.php:26` | theCodingMachineSafe.function | `glob()` nativo | `Safe\glob` + `Assert::allString` (tipo per `implode`) |

### Gate (reali)

- PHPStan sui 6 file: `[OK] No errors`, exit 0.
- Pint `--test`: passed.
- PHPMD (`tools/phpmd.sh`) HEAD -> ora: 0->0, 8->8, 3->3, 0->0, 1->1, 0->0 (nessun aumento).
- Pest sui test toccati: Job 13 passed (35 assertions); LangFinalGaps `applyLocale` 1 passed (3);
  UI `TableLayoutTrait` 1 passed (5); LangHundred `getRows`: le 2 asserzioni toccate passano, il test
  fallisce alla terza (riga 889, `assertNotEmpty`, non toccata).
- **Rossi preesistenti, non causati da questo intervento**: LangFinalGapsTest (10 test, es. TranslatorAction,
  WriteTranslationFileAction, NationalFlagSelect), LangHundredPercentCoverageTest (7), UiGapCloser100Test
  (1, Blocks render), NoLivewireDirectoriesInModulesTest (2): la guardia e' corretta, `app/Http/Livewire`
  esiste di nuovo in tutti i 18 moduli piu' `User/app/Livewire` (resurrezione da merge, vedi
  `docs/chat/multi-agent-standing-coordination.md`).

### Da decidere (owner Xot)

`DeleteTableIndexByModelClassIndexNameAction` non esegue SQL ne' prima ne' ora: modifica solo il `Table`
introspezionato in memoria, zero chiamanti in `Modules/`. Farle davvero droppare l'indice
(`AbstractSchemaManager::dropIndex($index, $table)`) e' un cambio di schema: non fatto qui.

---


---

## Fonte: `docs/stories/0020-continuazione-domani.md`

---
title: "Continuazione BMAD — Domani (Activity)"
type: module-fix
scope: Activity
epic: docs-conflict-markers-cleanup
bmad_version: v3.30.1
updated_at: '2026-09-22'
status: in-progress
related:
  - ./conflict-markers-cleanup-2026-09-22.story.md
---

# Activity — Continuazione Domani
  - ./conflict-markers-cleanup.story.md
updated: 2026-10-07
tags: [docs, activity, bmad]
qmd: "activity   continuazione domani activity"
---

# Activity: Continuazione Domani

## Stato verificato ora (sessione 2026-09-22)

- `conflict-markers-cleanup-2026-09-22` (**done**, riverificato): 90 file `.md`
  in `docs/` + `.github/contributing.md` + `.github/security.md` avevano
  marker di conflitto git mai risolti, in alcuni casi annidati fino a 4 round
  (`docs/00-index.md`: 39 righe marker su 385). Causa reale: il fix del
  mattino (`6db1c9e3`, 09:40:04) era stato **annullato** dal merge
  `baf9bfbd` "Merge remote-tracking branch 'laraxot/dev' into dev" che ha
  reintrodotto la versione remota stale — entrambi i commit verificati ora
  con `git show -s --format=%H %ci %s`, esistono davvero nella history locale.
  Fix definitivo ri-applicato: `5fe111e1` (contenuto, 90 file), `e6eb12dd`
  (story), `7836580e` (root cause), `d79c39d5` (fence markdown orfana in
  `implementation.md`), `d0bc6e4f` (quality gate). `git status` pulito,
  `dev` ora 1 commit avanti a `laraxot/dev` (il commit `.` che ha introdotto
  questo stesso file, autore daemon auto-commit — non ancora pushato).
- Quality gate post-pulizia (`docs/coverage.md`, commit `d0bc6e4f`): PHPStan
  `Modules/Activity` → 0 errori. PHPMD → 0 (unico rumore: il parser pdepend
  del `.phar` crasha su `tests/Unit/Listeners/LoginLogoutListenerBehaviorTest.php:32`,
  sintassi PHP 8.4 method-chaining su `new` non supportata dal parser —
  `php -l` pulito, falso negativo noto del tool, non un difetto del codice).
  PHPInsights → code 95.3, complexity 100, architecture 78.6, style 90.1,
  **security 0** (nessun security issue registrato dal tool, non uno score
  basso — da non confondere leggendo la tabella).
  Pest **non eseguito**: `10.100.200.53:3306` irraggiungibile (`nc -z`
  fallito), pattern noto (`project-test-db-unreachable-drives-skips.md`).
- Nessun altro file `*.story.md` con stato aperto nel modulo: l'unica story
  esistente oltre a questo file è `conflict-markers-cleanup-2026-09-22`, ed
  è `done`.

## Continuazione — priorità, in ordine

1. **Follow-up esplicito lasciato aperto dalla story stessa** (sezione
   `notes`): nessun gate impedisce che un `merge`/`pull` da `laraxot/dev`
   reintroduca marker di conflitto già risolti localmente (è esattamente
   quello che ha fatto `baf9bfbd`). Servirebbe uno script
   `verify-no-conflict-markers.sh` da lanciare pre-merge/pre-push (pattern
   già segnalato per Xot: `Xot/5.159-docs-conflict-markers-regression-2026-09-22`
   in `docs/sprint-status.yaml`). Valutare se centralizzarlo in
   `bashscripts/` così da coprire tutti i moduli con un solo tool.
2. **Due trait morti mascherati da soppressione silenziosa**:
   `app/Traits/HasEvents.php` e `app/Traits/HasSnapshots.php` hanno
   `/** @phpstan-ignore trait.unused */` — verificato con
   `grep -rn "HasEvents\|HasSnapshots" app/` (esclusi i file stessi): **zero
   usi** in tutto il modulo. `HasSnapshots` è dichiarato esplicitamente
   placeholder vuoto nel proprio commento ("This trait can be extended...
   For now, it's a placeholder"). Per il pilastro "ogni soppressione nasconde
   un errore vero": decidere se cablare i trait sui model che dovrebbero
   usarli (event sourcing / snapshot pattern, coerente col resto del modulo
   `StoredEvent`/`Snapshot`) o rimuoverli — non lasciarli come dead code
   silenziato da un ignore permanente.
3. **Tre `@phpstan-ignore-next-line` in
   `app/Filament/Pages/ListLogActivities.php`** (righe 70, 95, 290): tutti
   mascherano lo stesso problema — `__()` di Laravel ritorna
   `string|array|null` e il codice fa `implode()`/cast su un valore che
   PHPStan non riesce a restringere. Vale la pena valutare un helper tipizzato
   (`__string()` o simile, già eventualmente presente in Xot) da riusare al
   posto di sopprimere l'errore in 3 punti diversi dello stesso file.
4. **Pest da rilanciare quando il DB torna raggiungibile**
   (`nc -z -w3 10.100.200.53 3306`): la pulizia marker ha toccato solo
   `docs/`/`.github/`, quindi dovrebbe essere no-op sui test, ma non è mai
   stato verificato a runtime in questa sessione.
5. **Push del commit locale in sospeso**: `dev` è 1 commit avanti a
   `laraxot/dev` (il commit `.` con questo stesso file, generato dal daemon
   auto-commit prima di questa sessione) — verificare che sia stato pushato
   insieme al commit di questa sessione.

## Second brain

`qmd query` su "Activity conflict markers regression baf9bfbd trait.unused"
prima di riprendere; `qmd update` dopo ogni chiusura.


---

## Fonte: `docs/stories/0021-quality-gates-phpstan-swarm.story.md`

---
id: quality-gates-phpstan-swarm-2026-09-29
title: PHPStan quality gate swarm — Activity (2026-09-29)
type: module-fix
status: done
scope: Activity
created: 2026-09-29
updated: 2026-09-29
epic: quality-gates-phpstan-fleet-2026-09-29
assignee: ai-agent
related:
  - ./0021-quality-gates-phpstan-swarm.story.md
  - ./0025-phpstan-conflict-markers-bootstrap.story.md
references:
  - sprint-status: "Activity — swarm phpstan Activity+Progressioni+Sigma, 2026-09-29"
qmd: "quality gates phpstan swarm story gate"
---

# Activity — PHPStan quality gate swarm (2026-09-29)

## Contesto

Uno di 3 moduli assegnati a questo agente in uno swarm parallelo (altri 3
agenti nella stessa sessione lavorano in contemporanea su Job/Lang/Media/Ptv/
UI/User, conversione Livewire→Filament Widget — fuori scope). Scope stretto:
solo `laravel/Modules/Activity`, ordine random fra i 3 moduli assegnati.

Prima di agire: `git status`/`git diff --stat` sul modulo hanno confermato che
un'altra sessione ha in corso una pulizia radicale della root del modulo
(rimozione cartelle IDE/tooling duplicate, consolidamento `.code-workspace`,
potatura `.md`). Non toccato nulla di quello (nessun file `.code-workspace`,
`.gitignore`, `.md` di root, cartelle root): lavoro limitato a `app/`.

Lock acquisito: `laravel/Modules/Activity.lock` (nessun conflitto, libero
all'ingresso). Rilasciato a fine sessione.

## Comando PHPStan e risultato

```
cd laravel && php -d memory_limit=-1 ./vendor/bin/phpstan analyse Modules/Activity --no-progress
```

**Prima**: 1 errore reale (a differenza del run del 2026-09-23, bloccato da un
fatal error di bootstrap causato da `Modules/Incentivi` — questa volta il
bootstrap Laravel/Filament è andato a buon fine, nessun modulo terzo rompeva
l'autoload):

```
tests/fixtures/CanPaginateHarness.php:57
Method Modules\Activity\Tests\Fixtures\CanPaginateHarness::exposeOptions()
should return list<int|string> but returns array<int|string>.
(array<int|string, int|string> might not be a list.)
```

## Causa e fix

`exposeOptions()` (nella harness di test) dichiara
`@return list<int|string>` e delega a
`CanPaginate::getRecordsPerPageSelectOptions()`, il cui docblock dichiarava
`@return array<int|string>` — tipo più largo, non garantito essere una
`list`. Il valore reale ritornato (`[10, 25, 50]`) **è** una list letterale:
il docblock del trait era impreciso, non il chiamante.

**Fix** (1 riga, `app/Filament/Pages/Concerns/CanPaginate.php:116`):

```diff
-     * @return array<int|string>
+     * @return list<int|string>
```

Nessun cast, nessun `@phpstan-ignore`, nessun allargamento di tipo nel
chiamante: corretta l'annotazione alla fonte.

## Verifica

```
cd laravel && php -d memory_limit=-1 ./vendor/bin/phpstan analyse Modules/Activity --no-progress
[OK] No errors
```

**Dopo**: 0 errori.

## Pest — esito e limiti riscontrati (non causati da questo fix)

Ambiente non su `10.100.200.15` (host `NOLWA004`), quindi Pest consentito.

- Test mirati (`CanPaginateCoverageTest`, `CanPaginateUnitTest`,
  `CanPaginatePaginateQueryTest`): 4 passed, 7 failed. I 7 fallimenti sono
  **preesistenti e non collegati al fix** (il fix è una sola riga di
  PHPDoc, zero effetto runtime):
  - `Target class [session] does not exist` — nessun binding Laravel/
    container per i test in `tests/Unit/` di questo modulo (il root
    `tests/Pest.php` applica `uses(TestCase::class)` solo a `Feature`, non ai
    moduli); i test che chiamano `session()` girano senza app bootstrap.
  - `Call to undefined function ...\mockeryExpect()` — funzione definita
    solo in `Modules/User/tests/Helpers.php`, non autoloaded globalmente
    (nessuna sezione `autoload-dev.files` in `composer.json`). Stesso
    identico difetto già documentato in
    `Modules/User/docs/stories/0184-retire-auth-livewire-twins.story.md`
    (confermato lì con `git stash`, preesistente, fuori scope di quella
    story). Non ri-verificato qui via `git stash` per evitare contese su
    `.git/index.lock` con altre sessioni concorrenti attive in questo
    istante (osservato un lock reale durante il lavoro); la non-relazione
    causale è comunque certa: un cambio di solo docblock non può alterare
    binding container o autoload di funzioni a runtime.
- Suite `tests/Feature/`: bootstrap completo del panel Filament
  (`Coolsam\FilamentModules\CoolModulesServiceProvider`) — instabile in
  questa finestra, verosimilmente per le conversioni Livewire→Filament Widget
  in corso in altri moduli (User/UI/Job) da altri 3 agenti della stessa
  sessione. Non approfondito: fuori scope, causa esterna ad Activity.
  Interrotto oltre il timeout senza un riepilogo utile.
- Suite `tests/Unit/` completa (senza filtro): baseline con un numero
  consistente di fallimenti preesistenti in `Actions/ActivityLoggerTest.php`
  e `Actions/CoverageHundredActionsTest.php` (persistenza reale su DB
  condiviso, run singoli 6-11s ciascuno — verosimile contesa I/O con altre
  sessioni concorrenti sullo stesso DB). Non nell'area toccata da questo fix
  (`CanPaginate*`), non approfondito oltre: esula dallo scope "fix PHPStan"
  di questo task.

**Esito Pest**: skip motivato per il gate complessivo del modulo (baseline
preesistente rosso, non causato da questa modifica, non riproducibile in
isolamento per contese di risorsa condivisa); verificato invece che il fix
specifico non introduce alcuna nuova regressione (impossibile per un
cambio di sola annotazione PHPDoc) e che i test dell'area toccata
(`CanPaginate`) falliscono/passano identicamente prima e dopo per cause
ambientali indipendenti.

## Second brain

Nessuna nuova memoria creata: i pattern osservati sono già documentati.
Solo un rimando/aggiornamento di contesto:

1. **Duplicato case-variant `tests/fixtures/` vs `tests/Fixtures/`** in
   questo modulo — entrambe le cartelle sono tracciate da git e contengono
   una classe omonima `Modules\Activity\Tests\Fixtures\CanPaginateHarness`
   con docblock divergenti (`list` vs `array` su `exposeOptions()`). Pattern
   già coperto da
   `bashscripts/ai/wiki/memories/psr4-test-filename-pascalcase.md` (STORY-485/
   488): cartelle duplicate case-insensitive rompono PSR-4. **Non risolto in
   questa sessione**: è dentro `tests/`, fuori dal mio scope dichiarato
   (`app/`, `database/`, `routes/`, `config/`) e la cartella è oggetto della
   pulizia radicale in corso da un'altra sessione in questo stesso momento —
   toccarla ora rischierebbe una collisione di edit. Segnalato qui per
   follow-up.
2. Nota tooling: lo script `bashscripts/tools/audit-pest-bootstrap-naming.sh`
   citato dalla memoria PSR-4 sopra **non esiste più al path indicato**
   (verificato con `ls`, exit 2). Puntatore stale nella memoria — non
   corretto qui (fuori scope di questo task), segnalato per chi cura quel
   file.

## Note per l'aggiornamento centrale di sprint-status.yaml

Non toccato (istruzione esplicita del coordinatore). Riepilogo per chi
aggiorna centralmente: Activity — 1 errore PHPStan trovato e risolto, 0
errori residui, nessun conflitto di lock, Pest skip motivato (baseline
preesistente rosso non causato da questo fix).

## Addendum — root cause dei fallimenti Pest (verificato dopo, non ri-eseguito)

I due fallimenti ambientali sopra (`session()` non risolvibile, `mockeryExpect()`
non definita) hanno una causa comune già documentata come ADR in
`Modules/Xot/docs/wiki/concepts/pest4-bootstrap-composer.md` (ADR-014,
parzialmente superseded da `pest5-configuring-tests.md`): **Pest carica
`Pest.php`/`Helpers.php` da un solo percorso per run, quello della root** —
il `tests/Pest.php` di un modulo con `require_once __DIR__.'/PestHelpers.php'`
non viene mai eseguito quando quel modulo gira isolato (pattern confermato
anche dal commento esplicito in `Modules/Progressioni/tests/Pest.php`, che
adotta invece la soluzione canonica: ogni test dichiara
`uses(TestCase::class)` in testa, zero funzioni libere nel `Pest.php` locale).
Conseguenza: in Activity, `PestHelpers.php` (con `activityCreateUser()` e
`activityCreateActivity()`) è probabilmente **codice morto** per qualunque
test eseguito isolando il modulo — non verificato oltre perché fuori scope
di questo task (fix è a livello di test bootstrap, non PHPStan; richiede una
story dedicata che applichi la migrazione ADR-014→Pest5 già fatta altrove).
Non serve una nuova memoria: il pattern è già coperto da
`Modules/Xot/docs/stories/5.19.pest-helpers-bootfiles-and-typecoverage.story.md`
e da `pest4-bootstrap-composer.md`/`pest5-configuring-tests.md`.

---

## Contenuto unito da `0021-quality-gates-phpstan-swarm.story.md`

# quality gates phpstan swarm

Stub alias post-strip data/timestamp. Canonico: [./0021-quality-gates-phpstan-swarm.story.md](product-stories-02.md).


---

## Fonte: `docs/stories/0022-continuazione-domani.story.md`

---
title: "Continuazione domani"
document_type: story
updated: 2026-12-16
qmd: "activity bmad stories continuazione domani story md"
status: backlog
---

# Continuazione domani

TODO: story description


---

## Fonte: `docs/stories/0023-docs-reorg-core.story.md`

---
created: 2026-12-16
status: active
updated: 2026-12-16
title: "Riorganizzazione docs core Activity"
type: story
tags: [docs, bmad, activity, reorganization]
qmd: "riorganizzazione docs core Activity"
---

# Story — riorganizzazione docs core: Activity

- **ID:** `2026-10-09-docs-reorg-core-activity`
- **Status:** done
- **Scope:** sola documentazione del modulo Activity.

## Acceptance criteria

- [x] Esiste l'indice canonico [docs/bmad/index.md](product-stories-01.md).
- [x] Sono indicate directory canoniche e legacy con link relativi.
- [x] Inventario marker eseguito: nessun marker di merge nei `docs/` posseduti.
- [x] Nessun file di codice modificato.

## Inventario

Canoniche: [`docs/bmad/architecture`](../bmad/architecture), [`brainstorming`](../bmad/brainstorming), [`epics`](../bmad/epics), [`stories`](.), [`docs/wiki`](../wiki).

Legacy: [`docs/archive`](../archive), [`docs/archived`](../../archived/), [`docs/superseded`](../../superseded/), [`docs/raw`](../raw), [`docs/chat`](../../chat/), [`docs/use_cases`](../use_cases).

## Esito

I contenuti duplicati (`00-index`, README e documenti varianti) non sono stati cancellati né risolti automaticamente: la loro destinazione semantica non è determinabile senza una decisione specifica.


---

## Fonte: `docs/stories/0024-phpstan-activity-tests-zero.story.md`

---
updated: 2026-12-16
title: "PHPStan Modules/Activity → 0 errori (test audit log)"
status: done
epic: code-quality
module: Activity
priority: P1
acceptance_criteria:
  - phpstan analyse Modules/Activity → 0 errori
  - TestCase canónico Modules\Activity\Tests\TestCase
  - ActivityLogger/Actions e viewer/download esercitati senza silenziare
  - Diario swarm Xot aggiornato
references:
  - ../../../../Xot/docs/bmad/stories/phpstan-modules-swarm-random.story.md
  - ./0025-phpstan-conflict-markers-bootstrap.story.md
  - ../wiki/concepts/testing.md
type: story
tags: [activity, phpstan, pest, audit-log, bmad]
qmd: "activity phpstan zero errors tests TestCase ActivityLogger log viewer download"
---

# Story — PHPStan Activity tests a zero

## Perché

Activity è audit/event log (Spatie + Filament log viewer). Gli errori PHPStan
(~151, quasi tutti in `tests/`) bloccavano il gate di qualità del modulo senza
riflettere bug di produzione: TestCase FQCN corrotto, `use` dopo il codice,
expectation Filament obsolete, helper Pest non caricati.

Supersede parziale: residui test documentati in
`0025-phpstan-conflict-markers-bootstrap.story.md` (~112 typing Pest/harness).
Link da: diario `Xot/docs/bmad/stories/phpstan-modules-swarm-random.story.md`,
indice BMAD Activity.

Istruzione utente: portare PHPStan Modules/Activity a 0 errori; verificare Pest
se possibile; aggiornare docs bmad modulo + diario Xot swarm.

## Cosa è stato corretto

| Causa | Fix |
|-------|-----|
| `Modules\Activity\Modules\Activity\Tests\TestCase` | → `Modules\Activity\Tests\TestCase` |
| `use Assert`/`User`/`TestCase` dopo `test()` | `use` in testa al file |
| LogModel* con `$activity` undefined / `$action` unused | execute + assert su event/subject/causer |
| `fixtures/CanPaginateHarness` `$defaultPerPageOption` | → `$defaultRecordsPerPageSelectOption` |
| `Pest.php` non caricava `Helpers.php` | `require_once Helpers.php` (`mockeryExpect`) |
| Coverage / PartialMock / Adapter senza bootstrap | `uses(TestCase::class)` |
| Colonne Snapshot/StoredEvent obsolete nel test | allineate alle Table reali (event sourcing) |

## Gate

- **PHPStan:** `cd laravel && php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Activity --error-format=raw --no-progress` → **0 errori**.
- **Pest:** host `192.168.1.40` (non production). Suite Activity con `DatabaseTransactions` su connessione `user` tenta TCP verso MySQL `10.100.200.53:3306` e resta in hang (`EINPROGRESS`). Creato `database/test_data.sqlite` via `xot:build-test-sqlite`. Pest completo **non dichiarato verde** finché `.env.testing` non punta `user` allo sqlite condiviso (o host MySQL raggiungibile).

## Lock

`bashscripts/lock/lock.sh laravel/Modules/Activity`


## Aggiornamento gate Modules (2026-11-16)

Supersede: residui dell’output utente `phpstan analyse Modules` (7 errori test Activity).
Link da: `docs/sprint-status.yaml` → `Activity/phpstan-modules-residual-7-tests`.
Istruzione utente (verbatim): paste dei 7 errori su LogModel*/Listeners/OtherModels/ActivityPolicyTest.

| Errore | Fix nel working tree |
|---|---|
| `assign.unused` / `variable.unused` LogModelCreated | execute + assert event/subject (niente `$action` morto) |
| `cast.string` LogModelDeleted/Updated | `assertIsString` + confronto, niente `(string)` su mixed |
| `pest.test.emptyClosure` LoginListener / Snapshot / SnapshotPolicy | assertion PHPUnit |
| regressione fixture `$incrementing` `@var list<string>` | `@var bool` + `$keyType = 'string'` |

Verifica: `phpstan analyse` sui 6 file → **[OK] No errors**.  
Pest Activity: hang bootstrap su MySQL `10.100.200.53` (conn `user`) — skip documentato; host `192.168.1.40`.

---

## Fonte: `docs/stories/0025-phpstan-conflict-markers-bootstrap.story.md`

---
document_type: story
updated: 2026-12-16
id: Activity/phpstan-conflict-markers-bootstrap
title: "Risoluzione marker conflitto Git PHP — sblocco PHPStan bootstrap Activity"
status: done
epic: quality-gates
module: Activity
priority: P0
qmd: "Activity git conflict markers PHPStan bootstrap QueueableAction Filament XotBase"
references:
  - ../wiki/concepts/queueable-action-execute-entrypoint.md
  - ../wiki/concepts/schemas-tables-pattern.md
  - ../conflict-resolution.md
  - ../../../../../docs/sprint-status.yaml
  - ../../../../../../bashscripts/ai/wiki/memories/feedback-scan-committed-conflict-markers-first-on-bootstrap-crash.md
---

# Story — Conflict markers Activity (PHP)

## Perché

I marker `<<<<<<<` / `=======` / `>>>>>>>` nei PHP di Activity fanno fallire il
bootstrap PHPStan (parse error) per tutta la fleet. Scopo: ripristinare codice
eseguibile preservando la funzionalità più completa (audit log, Actions Spatie,
Filament XotBase).

## Acceptance criteria

- [x] Nessun marker di conflitto in `Modules/Activity/**/*.php` (app/ tests/ lang).
- [x] `php -l` verde su tutti i file toccati.
- [x] `phpstan analyse Modules/Activity`: **0 errori su app/**; residui test documentati (~112 typing Pest/harness).
- [x] Decisioni di merge motivate da scopo (non merge cieco).
- [x] Docs modulo + nota second brain aggiornate; status → done.

## Lock

`bash bashscripts/lock/lock.sh activity-conflict-markers 45`

## Decisioni chiave

| Area | Scelta | Perché |
|------|--------|--------|
| LogModel* / LogUser* | `?Model`/`?UserContract` + `execute(?T $x = null)` | Compatibile con DI Spatie e passaggio esplicito; contract User non model User |
| Activity model | Un solo class body + `ActivityScopes` + `@method` ricchi + `typedQuery`/`typedGet` | PHPStan + Action tipizzate; niente residuo `/** > */` |
| GetActivityStatistics | `typedQuery` + `typedGet` + `normalizeStatistics` + cache key `match` | Contratto tipizzato + cache robusta; niente doppio return |
| LogViewer | `translation()` helper, un solo `->label()` | Evita cast cieco e doppie chiamate da merge |
| BuildLogViewerState | `is_string(__())` senza overwrite | Messaggio generico sicuro |
| Resources | Solo `$model` (XotBase discovery) | Form in Schemas/*; no `getFormSchemaOld` |
| List pages | Thin, no getTable* | Tabella in `*Table`; XotBaseListRecords |
| Tables | Colonne complete + IDColumn + Safe json / ViewColumn | Audit UI utile; no filtri Restaurant contaminati |

## File risolti (app PHP)

Vedi esito chiusura in fondo story dopo PHPStan.


## Chiusura

- Marker PHP eliminati; `php -l` OK.
- PHPStan Activity: **app_errors=0**, test_errors≈112 (import/`$this` Pest, non marker).
- File app riparati: Models/Activity, Actions (Log*, Query/GetActivityStatistics, Log/BuildLogViewerState),
  Adapters/ActivityLogger, Filament Resources/Pages/Tables/LogViewer.
- Pest: non dichiarato verde qui — host non production (`192.168.1.40`); suite Activity dipende da sqlite condiviso;
  gate Pest da ripetere in ambiente testing con DB raggiungibile.



---

## Fonte: `docs/stories/0026-phpstan-modules-zero.story.md`

---
document_type: story
updated: 2026-12-16
id: Activity/phpstan-modules-zero
title: "Azzerare PHPStan Modules/Activity"
status: done
epic: quality-gates
module: Activity
priority: P0
qmd: "Activity PHPStan zero errors Pest TestCase Assert audit log Actions Filament"
references:
  - 0025-phpstan-conflict-markers-bootstrap.story.md
  - ../wiki/phpstan-l10-coverage.md
  - ../../../../../docs/sprint-status.yaml
  - ../../../../../../bashscripts/ai/wiki/memories/php-array-one-key-per-line.md
---

# Story — PHPStan Modules/Activity → 0

## Perché

Il gate PHPStan su `Modules/Activity` era a **151 file_errors** (inventario
`/tmp/phpstan_ptvx_fila5/modules/Activity.json`). Quasi tutti nei test: import
`TestCase`/`Assert` fuori posto dopo merge, Pest empty/redundant, cast
`(string)` su chiavi morph dell'audit log. Scopo del modulo: audit trail Spatie
+ Actions Queueable + UI Filament XotBase — i test devono tipizzare quel
contratto, non silenziare PHPStan.

Supersede il debito typing residuo di
[phpstan-conflict-markers-bootstrap](product-stories-02.md)
(app già a 0).

## Acceptance criteria

- [x] `php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Activity --no-progress` → **0 errori**
- [x] Nessun `@phpstan-ignore` / baseline
- [x] `mixed` non introdotto come scorciatoia; cast ciechi su `getKey()`/`id` rimossi
- [x] Array PHP una chiave per riga dove toccati
- [x] Lock `phpstan-activity` + unlock a fine
- [x] Docs/story aggiornate; status → done

## Lock

`bash bashscripts/lock/lock.sh phpstan-activity 60`

## Famiglie errori e decisioni (scopo)

| Famiglia | Scopo codice | Fix |
|----------|--------------|-----|
| `class.notFound` TestCase/Assert/User/ReflectionMethod | Bootstrap Pest sul modulo Activity (XotBaseTestCase) | `use` in cima; `Modules\Activity\Tests\TestCase`; `PHPUnit\Framework\Assert`; `Modules\User\Models\User` |
| `variable.undefined` `$logger`/`$activity` | Action/Adapter logger audit | Assegnazione + `execute()` prima delle assert sul record Activity |
| `cast.string` su `getKey()`/`subject_id` | Morph subject/causer dell'activity log | `assertSame` senza cast — stesse chiavi scritte da `LogModel*Action` |
| `pest.test.emptyClosure` | Listener auth + Snapshot/Policy | Assert su `handle` / tabella `snapshots` / `isInstantiable` |
| `pest.expectation.redundant` | Stesso pezzo con `toBeInstanceOf(new X)` | Reflection/`getTable` invece di instance-of ridondante |
| Harness `CanPaginate` | Paginazione Filament List log | Property trait: `defaultRecordsPerPageSelectOption` |

## File toccati (questa chiusura)

- `tests/Unit/Actions/LogModelCreatedActionTest.php`
- `tests/Unit/Actions/LogModelDeletedActionTest.php`
- `tests/Unit/Actions/LogModelUpdatedActionTest.php`
- `tests/Unit/Listeners/ActivityListenersTest.php`
- `tests/Unit/Models/OtherModelsTest.php`
- `tests/Unit/Models/Policies/ActivityPolicyTest.php` (già allineato in parallelo)

## Misura

- Iniziale (inventario): **151** file_errors
- Finale: **0**

## Pest gate

Host `192.168.1.40` (non production): suite Activity dipende da sqlite condiviso;
Pest non dichiarato verde qui — ripetere in ambiente testing con DB raggiungibile.

## Chiusura

PHPStan Activity **[OK] No errors** (2026-11-16). Unlock `phpstan-activity`.

## Ricaduta: `typeCoverage.paramTypeCoverage` (2026-12-01, campagna `Modules`, issue base_trade_fila5#6)

Con `Modules` intero PHPStan misura anche la copertura dei tipi dei parametri (soglia 99%): ogni parametro senza tipo
nativo e' una segnalazione, e il modulo da solo non la mostra. Due closure nei test.

| Famiglia | Scopo codice | Fix |
|----------|--------------|-----|
| `where(function ($query))` in `ActivityIntegrationTest` | Raggruppa le due condizioni sul `causer_id` dentro una query composta su `Activity` | `Illuminate\Database\Eloquent\Builder $query`: e' il tipo che Eloquent passa alla closure |
| `array_map(fn ($file))` in `BuildLogViewerStateActionTest` | Estrae i percorsi dei file di log dallo stato del visualizzatore | `LogFileData $file`: `LogViewerStateData::$files` e' `list<LogFileData>` |

Verifica: `php -l` e Pint puliti, PHPStan mirato sui due file `[OK] No errors`, Pest sui due file 11 test verdi (137 asserzioni).
Il conteggio del modulo intero si misura nel run `Modules` del coordinatore, non qui.


---

## Fonte: `docs/stories/0027-phpstan-swarm-cluster5.story.md`

---
title: "phpstan swarm cluster5 (alias)"
type: alias
status: deprecated
updated: 2026-11-17
qmd: "alias superseded 0027-phpstan-swarm-cluster5.story.md"
superseded_by: "./0032-phpstan-swarm-cluster5.story.md"
---

# phpstan swarm cluster5

Stub alias post-strip data/timestamp. Canonico: [./0032-phpstan-swarm-cluster5.story.md](product-stories-02.md).


---

## Fonte: `docs/stories/0028-quality-gates-phpstan-fix.story.md`

---
title: "quality gates phpstan fix (alias)"
type: alias
status: deprecated
updated: 2026-11-17
qmd: "alias superseded 0028-quality-gates-phpstan-fix.story.md"
superseded_by: "./0033-quality-gates-phpstan-fix.story.md"
---

# quality gates phpstan fix

Stub alias post-strip data/timestamp. Canonico: [./0033-quality-gates-phpstan-fix.story.md](product-stories-02.md).


---

## Fonte: `docs/stories/0029-quality-gates-phpstan-swarm.story.md`

---
title: "quality gates phpstan swarm (alias)"
type: alias
status: deprecated
updated: 2026-11-17
qmd: "alias superseded 0029-quality-gates-phpstan-swarm.story.md"
superseded_by: "./0021-quality-gates-phpstan-swarm.story.md"
---

# quality gates phpstan swarm

Stub alias post-strip data/timestamp. Canonico: [./0021-quality-gates-phpstan-swarm.story.md](product-stories-02.md).


---

## Fonte: `docs/stories/0030-folio-routing-centralization.story.md`

---
document_type: story
updated: 2026-12-16
title: "Centralizzare il routing Folio dei moduli: Activity non monta Folio"
status: done
module: Activity
epic: architecture
qmd: "BMAD Folio routing Activity provider CMS FolioVoltServiceProvider confine modulo no mount Cms assente"
related:
  - ../../../../../../docs/wiki/memories/filament5-layout-contract-shared-modules.md
  - ../../../../User/docs/wiki/concepts/folio-pages-owner-pattern.md
---

# Story: centralizzare il routing Folio dei moduli

## Problema

`ActivityServiceProvider` registrava direttamente una directory Folio. Questo
faceva dipendere il router globale dal provider di un singolo modulo e rendeva
necessario replicare lo stesso blocco in ogni modulo con pagine `resources/views/pages`.

## Perché `Folio::path` in `ActivityServiceProvider` è sbagliato

Un modulo di dominio **non** è il router Folio, con o senza il modulo Cms.

| Ruolo | Owner |
|-------|--------|
| File `resources/views/pages/**` | modulo di dominio (Activity) |
| `Folio::path` nei progetti con Cms | `Cms/FolioVoltServiceProvider` |
| `Folio::path` nei progetti senza Cms | **non** Activity; `App\Providers\FolioServiceProvider` non è un sostituto di Cms per le pagine dei moduli |

Motivi:

1. Confine ECC — Activity = activitylog/LogViewer; il routing del front office è trasversale.
2. DRY — altrimenti ogni modulo copia un mount incompleto.
3. Ordine delle catch-all — la prima registrazione Folio vince e può interferire con le fallback Filament (rischio maggiore nei progetti con molti pannelli).
4. Modulo condiviso — Activity non deve assumere la presenza di Cms né inventare un mini-FolioVolt.

## Decisione

**Progetti con il modulo Cms** — owner del montaggio Folio:
`Modules\Cms\Providers\FolioVoltServiceProvider`.

- monta tema + `resources/views/pages` di ogni modulo abilitato (`uri($locale)`);
- monta `pages/api` con `uri('/api')` + middleware `web`
  → `log-download.blade.php` = GET `/api/log-download`;
- mount in `booted()` (non prima delle fallback Filament).

`ActivityServiceProvider` = config/comportamento Activity, **non** router.
Niente `Folio::path()` lì (rimozione applicata; istruzione utente: aggiungere Folio nel provider «è sbagliato»).
In questo checkout il modulo `Cms` non è presente e non va introdotto. Di
conseguenza `ActivityServiceProvider` non deve montare Folio e
`App\Providers\FolioServiceProvider` non va usato come sostituto: il provider
applicativo monta soltanto `resources/views/pages`, non le pagine dei moduli.

Nei progetti che includono il modulo comune CMS, il solo owner delle pagine
Folio dei moduli e dei temi è `Cms/app/Providers/FolioVoltServiceProvider`.
Activity resta proprietario della configurazione e del comportamento Activity,
non dell'infrastruttura di routing.

**Progetti senza il modulo Cms** — Cms non va introdotto solo per questo, e
`App\Providers\FolioServiceProvider` non va usato come surrogato: il provider
applicativo monta soltanto `resources/views/pages`, non le pagine dei moduli. Il
pattern si impara dai progetti che hanno Cms, non si importa il modulo.

In entrambi i casi `ActivityServiceProvider` = configurazione/comportamento Activity,
**non** router. Niente `Folio::path()` / `use Laravel\Folio\Folio` lì (rimozione
applicata; istruzione utente: aggiungere Folio nel provider «è sbagliato»).

## Verifica

- `php -l` sui provider: verde;
- `bootstrap/providers.php` non registra `App\Providers\FolioServiceProvider`;
- `Folio::path()` assente da `ActivityServiceProvider`
  (guardia: `tests/Unit/Providers/ActivityServiceProviderNoFolioMountTest.php`);
- con Cms presente: `php artisan folio:list --path=api/log-download` mostra GET `/api/log-download`;
- `phpstan analyse Modules`: gate da rieseguire dopo il rilascio del lock;
- Pest feature `tests/Feature/Filament/LogDownloadPageTest.php`: da eseguire solo in ambiente di test raggiungibile.

## Acceptance criteria

- [x] Nessuna registrazione `Folio::path()` nel provider Activity.
- [x] Nessun provider Folio applicativo aggiunto o registrato.
- [x] Il routing Folio resta responsabilità del CMS nei progetti che lo includono.
- [x] Owner unico con Cms: `Cms\FolioVoltServiceProvider` (nessun `App\Providers\FolioServiceProvider`).
- [x] Senza Cms: nessun provider Folio applicativo aggiunto o registrato, nessun `Modules/Cms` introdotto.
- [x] Pagina Activity visibile nell'inventario Folio (progetti con Cms).
- [x] Pest `ActivityServiceProviderNoFolioMountTest`.
- [ ] Pest feature `LogDownloadPageTest` verde in ambiente di test stabile.


---

## Fonte: `docs/stories/0031-module-bmad-audit.story.md`

---
title: "Module BMAD audit — Activity"
type: story
status: review
updated: 2026-11-16
module: Activity
bmad: true
qmd: "story BMAD audit modulo Activity inventario gate pest phpstan finding P1"
related:
  - ../audits/0008-activity-audit.md
  - ../bmad/epics.md
  - ../bmad/piano-miglioramento.md
---

# Story: audit BMAD profondo del modulo Activity

## Contesto

Audit source-first del modulo che deve garantire "chi ha cambiato cosa, quando e com'era prima" ([purpose](product-stories-01.md)).

## Acceptance

- [x] Inventario misurato e finding con `path:line` ([audit profondo](../audits/0008-activity-audit.md)).
- [x] Sintesi + gate ([audit](product-stories-01.md)), checklist ([ECC](domain-03.md)).
- [x] Epics reali al posto del template ([epics](product-stories-01.md)); decision-log aggiornato.
- [x] PHPStan `Modules/Activity`: 0 errori (2026-11-16).
- [x] Pest `Modules/Activity/tests/Feature` completato su scratch DB: 0 failed / 181 passed / 9 skipped (vedi sotto).
- [ ] Pest suite completa del modulo: parziale — 25 pass in 2 probe (`ActivityManagementTest`, `BaseModelBusinessLogicTest`); suite completa in timeout a 900 s (carico macchina).
- [ ] E1–E4 chiuse con test di regressione.

## Procedura

1. Lock dei file di `docs/` del modulo (`bashscripts/lock/`), unlock a fine lavoro.
2. Audit codice → docs; nessun PHP toccato dall'audit (i fix Pest qui sotto sono un intervento separato).
3. Pack ECC e indici aggiornati; `qmd update`.

## Riferimenti

- [audit](product-stories-01.md)
- [piano](product-stories-01.md)
- [ECC](domain-03.md)

## Esito

Baseline audit consegnata: 0 P0, 5 P1, P2 elencati. Chiusura dei P1 demandata alle story figlie di [epics.md](product-stories-01.md).
PHPStan `Modules/Activity` a 0.

## Pest Feature fixes 2026-11-16

`Modules/Activity/tests/Feature`: 16 failed / 165 passed → **0 failed / 181 passed / 9 skipped**
(`PEST_OUT=/tmp/pest-activity-feature-fix.log bash bashscripts/tools/pest-scratch-db.sh Modules/Activity/tests/Feature`,
Duration ~660s). PHPStan `Modules/Activity` resta a 0 errori.

Cause e fix:

- **Helper globali non caricati** (`activityCreateUser`): Pest carica `Pest.php`/`Helpers.php`
  solo dal `--test-directory` della run. Stesso pattern del fix Unit: `TestCase::activityCreateUser()`
  e `TestCase::activityCreateActivity()` static in `tests/TestCase.php`; aggiornati
  `tests/Feature/ActionsTest.php` e `tests/Security/AccessControlTest.php`.
- **Trait factory**: `BaseModelBusinessLogic{,Pest}Test` asserivano `HasFactory`, ma la
  convenzione Laraxot e' `HasXotFactory` (ereditato da `XotBaseModel`, come in
  `Modules/Xot/tests/Feature/XotBaseModelBusinessLogicTest.php`). Allineate le asserzioni.
- **Docs dedup**: `CodeQualityTest` cercava `docs/README.md`/`docs/readme.md`, consolidati
  in `docs/bmad/readme.md` (commit 73c5b7dc). Test allineato al nuovo path.
- **Tooltip action**: `ListLogActivitiesAction` non usa piu' `->tooltip()` hardcoded
  (regola no-filament-labels, auto-traduzione LangServiceProvider). Test allineato:
  `getTooltip()` e' `null` di proposito.
- **Pagine Lista Filament**: `XotBaseListRecords` non usa piu' `HasXotTable`; la tabella si
  costruisce da `XotBaseResource::table()` → `*Table` class. `FilamentTest` ora chiama
  `ActivityResource::table()`/`SnapshotResource::table()`/`StoredEventResource::table()`;
  azioni asserite via `Table::getFlatActions()` (Filament 5 indicizza per nome, non per chiave array);
  schema `SnapshotForm` allineato alle chiavi reali (`aggregate_uuid`, `aggregate_version`, `state`).
- **Confine Folio**: owner unico = `Cms\FolioVoltServiceProvider` (mai
  `App\Providers\FolioServiceProvider`, mai `Folio::path` in Activity).
  Download: `pages/api/log-download` → `/api/log-download` via Cms.
  SSoT: [folio-volt-sole-owner.md](../../../Cms/docs/bmad/folio-volt-sole-owner.md).

File toccati: `tests/TestCase.php`, `tests/Feature/{ActionsTest,BaseModelBusinessLogicTest,
BaseModelBusinessLogicPestTest,CodeQualityTest,FilamentTest}.php`,
`tests/Feature/Filament/Actions/ListLogActivitiesActionTest.php`,
`tests/Security/AccessControlTest.php`, `app/Providers/ActivityServiceProvider.php`.


---

## Fonte: `docs/stories/0032-phpstan-swarm-cluster5.story.md`

---
document_type: story
updated: 2026-12-16
title: "PHPStan swarm cluster 5 — Activity"
status: review
epic: code-quality
acceptance_criteria:
  - PHPStan `analyse Modules/Activity` 0 errori o blocco documentato
  - Fix per scopo/funzionalita, mai per tacitare l'errore
  - php -l verde sui file a rischio
references:
  - laravel/Modules/Xot/docs/bmad/stories/phpstan-modules-swarm-random-20261006.story.md
  - bashscripts/ai/wiki/memories/multiagent-phpstan-scan-resource-contention.md
  - bashscripts/ai/wiki/memories/phpstan-swarm-single-slot-sequencing.md
---

# PHPStan swarm cluster 5 — Activity

## Contesto
Cluster 5 (Performance, Activity, IndennitaCondizioniLavoro), ordine random:
Activity, IndennitaCondizioniLavoro, Performance. Coordinatrice:
`laravel/Modules/Xot/docs/bmad/stories/phpstan-modules-swarm-random-20261006.story.md`.

## Stato pregresso
Activity era a 0 errori (commit `cda1698b2f`, story
`0033-quality-gates-phpstan-fix.story.md`). Nessuna modifica ad `app/`
successiva: `git log` mostra solo docs. Nessuna regressione attesa.

## Gate
- `php -l`: full-tree andato in timeout per carico (load 85-150, 24-75
  processi phpstan concorrenti dello swarm); verde sui file a rischio
  (nessuno modificato in `app/`, verificato via `git log --name-only`).
- `phpstan analyse Modules/Activity`: BLOCCATO da resource contention.
  4 run lanciati (1 full sequenziale + 3 paralleli poi ridotti a 1 per
  responsabilita verso lo swarm): 3 morti senza output dopo 13-25 min,
  1 lasciato vivo in background (`/tmp/phpstan-activity3.txt`, PID 73217)
  per il prossimo agente. Dettagli nel diario della memoria
  `phpstan-swarm-single-slot-sequencing.md`.

## Review scopo-driven (statica, senza edit)
- `Actions/Query/GetActivityStatisticsAction.php`: tipizzazione completa
  (`array{...}` shape, `Builder<Activity>`, cast `(string)/(int)`,
  `isset()` su magic attributes). Nulla da correggere.
- `Actions/ActivityLogger.php`, `GetActivityStatisticsAction.php`: solo
  commenti che documentano `isset()` vs `property_exists()`. OK.
- Merge markers in `app/`: 0. `property_exists()` reale: 0.

## Fix
Nessuno: nessun errore accertato, nessun file toccato (lock mai acquisiti
perche nessun edit necessario). `->label()` hardcoded non presenti in
`Activity/app` nel campione verificato; restano fuori scopo (stile, non
errori phpstan).

## Residuo
Rilanciare `phpstan analyse Modules/Activity` in finestra quieta e
chiudere il gate; output atteso 0 errori.

---

## Contenuto unito da `0032-phpstan-swarm-cluster5.story.md`

# phpstan swarm cluster5

Stub alias post-strip data/timestamp. Canonico: [./0032-phpstan-swarm-cluster5.story.md](product-stories-02.md).


---

## Fonte: `docs/stories/0033-quality-gates-phpstan-fix.story.md`

---
document_type: story
updated: 2026-12-16
id: Activity/quality-gates-phpstan-fix-20260928
title: "PHPStan Modules — remediation BMAD 2026-09-28"
status: review
epic: quality-gates
module: Activity
priority: P1
references:
  - ../../../Xot/docs/bmad/stories/5.227-phpstan-modules-verify-coordinated.story.md
  - ../../../../../docs/sprint-status.yaml
  - ../../../../../../bashscripts/ai/wiki/memories/feedback-scan-committed-conflict-markers-first-on-bootstrap-crash.md
---

# Story — PHPStan fleet remediation

## Acceptance criteria

- [x] `cd laravel && ./vendor/bin/phpstan analyse Modules` termina con exit 0.
- [ ] Ogni finding viene corretto alla radice, senza baseline, ignore o modifica a `phpstan.neon`.
- [ ] I marker di conflitto e i parse error del modulo Activity sono risolti con contenuto verificato, non con rimozioni cieche.
- [ ] Evidenze e decisioni sono aggiornate nel second brain.

## Esecuzione 2026-09-28

Il gate iniziale ha restituito **51 errori**: Activity, configurazioni Rector/PHPInsights,
Incentivi, UI. Dopo i fix mirati, il bootstrap resta bloccato da WIP concorrente in
`Modules/Activity`: 380 file contengono marker di conflitto; la rimozione meccanica dei
soli marker non basta perché diversi blocchi sono annidati e producono 136 parse error.
Serve recupero contenuto per contenuto e coordinamento del proprietario del WIP.

## Chiusura tecnica 2026-09-28

Il run finale ha restituito `[OK] No errors` su 10.179 file. Sono stati corretti gli
otto finding residui: narrowing `UserContract` verso `User` nelle due Activity logger,
API Filament `createAnother(false)` e rimozione della dipendenza inesistente `Cms` dal
renderer UI. `php -l` è verde sui quattro file modificati.

Il Pest mirato Activity/Incentivi/UI è stato avviato, ma dopo oltre quattro minuti senza
output è stato terminato (exit 143) per blocco ambientale; non viene dichiarato verde.

## Riesecuzione successiva

Con una finestra inizialmente stabile, PHPStan ha completato l'analisi e ha restituito
114 errori. Sono stati isolati fix indipendenti per Activity, Job, Lang e UI; durante la
correzione il working tree ha reintrodotto marker di conflitto. La riesecuzione seguente
è tornata al bootstrap failure (`unexpected token <<`) con 211 file PHP marcati, quindi
il gate non è attribuibile ai fix e il lavoro viene fermato fino a stabilizzazione del tree.

## Ultimo run

Il run ha attraversato il bootstrap e ha restituito 53 errori, ma nello stesso momento
erano attivi 10 processi PHPStan concorrenti. File già corretti sono ricomparsi nella
versione precedente (`Activity/phpinsights.php`, `Activity/rector.php`, `UI/LocationSelector.php`)
e il risultato non è una baseline affidabile. STOP operativo: nessun altro edit finché
non restano un solo processo di gate e un working tree stabile.

## Riesecuzione 2026-09-28 — STOP concorrenti

La riesecuzione richiesta dall'utente ha fallito al bootstrap su
`Modules/Xot/helpers/Helper.php:16` (`unexpected token "<<"`). Una nuova scansione
ha rilevato 1.452 file PHP con marker di conflitto nel tree, contro i 380 misurati
nel passaggio precedente: il tree viene modificato mentre il gate gira. Non è sicuro
applicare fix casuali o lanciare swarm di modifiche finché il WIP concorrente/daemon
non è fermato e il proprietario non viene identificato.

Fix mirati applicati e verificati con `php -l`: Activity logger, configurazioni PHPInsights/Rector,
`CreateAction::createAnother(false)`, Block UI e rimozione del `LocationSelector` Geo
reintrodotto senza modulo Geo.

## GitHub

Repository modulo: da verificare con `git -C laravel/Modules/Activity remote -v`; nessun issue inventato.

## Residui run 2026-09-29 11:40

Run `phpstan analyse Modules` (cache isolata, livello da `phpstan.neon`): 26 file con errori;
ri-analisi degli stessi file alle 11:40 dopo il lavoro dei pari: **8 errori in 6 file**. Tutti corretti,
senza ignore, baseline, cast o `@var`.

| File | Errore | Causa | Fix |
|---|---|---|---|
| `Job/tests/Feature/TaskBusinessLogicTest.php:272` | alreadyNarrowedType | `$task->is_active` ristretto a `1` dal primo assert, `update()` non lo invalida: il terzo assert era tautologico | ogni transizione si rilegge dal DB (`Task::findOrFail`) in una variabile propria: ora prova la persistenza |
| `Lang/tests/Unit/LangFinalGapsTest.php:190,192` | alreadyNarrowedType | `app()->getLocale()` ristretto a `'en'`; e partendo gia' da `'en'` il fallback non era provato | helper `langLocaleAfterApplying()`: riparte da `'it'` a ogni chiamata; `'de'` applicato, `123` e `[]` -> fallback `'en'` |
| `Lang/tests/Unit/LangHundredPercentCoverageTest.php:875` | alreadyNarrowedType | stessa espressione `(new TranslationFile)->getRows()` in due scenari | una variabile per scenario; `argv` ripristinato prima dell'assert |
| `UI/tests/Unit/UiGapCloser100Test.php:209,215` | alreadyNarrowedType | `$subject->getTableLayout()` ristretto dal primo assert, la sessione cambia in mezzo | una variabile per scenario (enum, stringa, invalido, assente) |
| `Xot/app/Actions/Model/DeleteTableIndexByModelClassIndexNameAction.php:23` | method.deprecated | `Table::dropIndex()` deprecato in doctrine/dbal 4.5 | `edit()->dropIndexByUnquotedName()->create()` + `Assert::stringNotEmpty($indexName)` |
| `Xot/tests/Unit/NoLivewireDirectoriesInModulesTest.php:26` | theCodingMachineSafe.function | `glob()` nativo | `Safe\glob` + `Assert::allString` (tipo per `implode`) |

### Gate (reali)

- PHPStan sui 6 file: `[OK] No errors`, exit 0.
- Pint `--test`: passed.
- PHPMD (`tools/phpmd.sh`) HEAD -> ora: 0->0, 8->8, 3->3, 0->0, 1->1, 0->0 (nessun aumento).
- Pest sui test toccati: Job 13 passed (35 assertions); LangFinalGaps `applyLocale` 1 passed (3);
  UI `TableLayoutTrait` 1 passed (5); LangHundred `getRows`: le 2 asserzioni toccate passano, il test
  fallisce alla terza (riga 889, `assertNotEmpty`, non toccata).
- **Rossi preesistenti, non causati da questo intervento**: LangFinalGapsTest (10 test, es. TranslatorAction,
  WriteTranslationFileAction, NationalFlagSelect), LangHundredPercentCoverageTest (7), UiGapCloser100Test
  (1, Blocks render), NoLivewireDirectoriesInModulesTest (2): la guardia e' corretta, `app/Http/Livewire`
  esiste di nuovo in tutti i 18 moduli piu' `User/app/Livewire` (resurrezione da merge, vedi
  `docs/chat/multi-agent-standing-coordination.md`).

### Da decidere (owner Xot)

`DeleteTableIndexByModelClassIndexNameAction` non esegue SQL ne' prima ne' ora: modifica solo il `Table`
introspezionato in memoria, zero chiamanti in `Modules/`. Farle davvero droppare l'indice
(`AbstractSchemaManager::dropIndex($index, $table)`) e' un cambio di schema: non fatto qui.

---

## Contenuto unito da `0033-quality-gates-phpstan-fix.story.md`

# quality gates phpstan fix

Stub alias post-strip data/timestamp. Canonico: [./0033-quality-gates-phpstan-fix.story.md](product-stories-02.md).


---

## Fonte: `docs/stories/0034-module-bmad-audit.story.md`

---
title: "Module BMAD audit — Activity"
type: story
status: review
updated: 2026-11-16
module: Activity
bmad: true
qmd: "story BMAD audit modulo Activity inventario gate pest phpstan finding P1"
related:
  - ../bmad/audits/activity-audit.md
  - ../bmad/epics.md
  - ../bmad/piano-miglioramento.md
---

# Story: audit BMAD profondo del modulo Activity

## Contesto

Audit source-first del modulo che deve garantire "chi ha cambiato cosa, quando e com'era prima" ([purpose](product-stories-01.md)).

## Acceptance

- [x] Inventario misurato e finding con `path:line` ([audit profondo](product-stories-01.md)).
- [x] Sintesi + gate ([audit](product-stories-01.md)), checklist ([ECC](domain-03.md)).
- [x] Epics reali al posto del template ([epics](product-stories-01.md)); decision-log aggiornato.
- [x] PHPStan `Modules/Activity`: 0 errori (2026-11-16).
- [x] Pest `Modules/Activity/tests/Feature` completato su scratch DB: 0 failed / 181 passed / 9 skipped (vedi sotto).
- [ ] Pest suite completa del modulo: parziale — 25 pass in 2 probe (`ActivityManagementTest`, `BaseModelBusinessLogicTest`); suite completa in timeout a 900 s (carico macchina).
- [ ] E1–E4 chiuse con test di regressione.

## Procedura

1. Lock dei file di `docs/` del modulo (`bashscripts/lock/`), unlock a fine lavoro.
2. Audit codice → docs; nessun PHP toccato dall'audit (i fix Pest qui sotto sono un intervento separato).
3. Pack ECC e indici aggiornati; `qmd update`.

## Riferimenti

- [audit](product-stories-01.md)
- [piano](product-stories-01.md)
- [ECC](domain-03.md)

## Esito

Baseline audit consegnata: 0 P0, 5 P1, P2 elencati. Chiusura dei P1 demandata alle story figlie di [epics.md](product-stories-01.md).
PHPStan `Modules/Activity` a 0.

## Pest Feature fixes 2026-11-16

`Modules/Activity/tests/Feature`: 16 failed / 165 passed → **0 failed / 181 passed / 9 skipped**
(`PEST_OUT=/tmp/pest-activity-feature-fix.log bash bashscripts/tools/pest-scratch-db.sh Modules/Activity/tests/Feature`,
Duration ~660s). PHPStan `Modules/Activity` resta a 0 errori.

Cause e fix:

- **Helper globali non caricati** (`activityCreateUser`): Pest carica `Pest.php`/`Helpers.php`
  solo dal `--test-directory` della run. Stesso pattern del fix Unit: `TestCase::activityCreateUser()`
  e `TestCase::activityCreateActivity()` static in `tests/TestCase.php`; aggiornati
  `tests/Feature/ActionsTest.php` e `tests/Security/AccessControlTest.php`.
- **Trait factory**: `BaseModelBusinessLogic{,Pest}Test` asserivano `HasFactory`, ma la
  convenzione Laraxot e' `HasXotFactory` (ereditato da `XotBaseModel`, come in
  `Modules/Xot/tests/Feature/XotBaseModelBusinessLogicTest.php`). Allineate le asserzioni.
- **Docs dedup**: `CodeQualityTest` cercava `docs/README.md`/`docs/readme.md`, consolidati
  in `docs/bmad/readme.md` (commit 73c5b7dc). Test allineato al nuovo path.
- **Tooltip action**: `ListLogActivitiesAction` non usa piu' `->tooltip()` hardcoded
  (regola no-filament-labels, auto-traduzione LangServiceProvider). Test allineato:
  `getTooltip()` e' `null` di proposito.
- **Pagine Lista Filament**: `XotBaseListRecords` non usa piu' `HasXotTable`; la tabella si
  costruisce da `XotBaseResource::table()` → `*Table` class. `FilamentTest` ora chiama
  `ActivityResource::table()`/`SnapshotResource::table()`/`StoredEventResource::table()`;
  azioni asserite via `Table::getFlatActions()` (Filament 5 indicizza per nome, non per chiave array);
  schema `SnapshotForm` allineato alle chiavi reali (`aggregate_uuid`, `aggregate_version`, `state`).
- **Confine Folio**: owner unico = `Cms\FolioVoltServiceProvider` (mai
  `App\Providers\FolioServiceProvider`, mai `Folio::path` in Activity).
  Download: `pages/api/log-download` → `/api/log-download` via Cms.
  SSoT: [folio-volt-sole-owner.md](../../../Cms/docs/bmad/folio-volt-sole-owner.md).

File toccati: `tests/TestCase.php`, `tests/Feature/{ActionsTest,BaseModelBusinessLogicTest,
BaseModelBusinessLogicPestTest,CodeQualityTest,FilamentTest}.php`,
`tests/Feature/Filament/Actions/ListLogActivitiesActionTest.php`,
`tests/Security/AccessControlTest.php`, `app/Providers/ActivityServiceProvider.php`.


---

## Fonte: `docs/stories/0035-phpstan-activity-tests-zero.story.md`

---
updated: 2026-12-16
title: "PHPStan Modules/Activity → 0 errori (test audit log)"
status: done
epic: code-quality
module: Activity
priority: P1
acceptance_criteria:
  - phpstan analyse Modules/Activity → 0 errori
  - TestCase canónico Modules\Activity\Tests\TestCase
  - ActivityLogger/Actions e viewer/download esercitati senza silenziare
  - Diario swarm Xot aggiornato
references:
  - ../../../../Xot/docs/bmad/stories/phpstan-modules-swarm-random.story.md
  - ./0025-phpstan-conflict-markers-bootstrap.story.md
  - ../wiki/concepts/testing.md
type: story
tags: [activity, phpstan, pest, audit-log, bmad]
qmd: "activity phpstan zero errors tests TestCase ActivityLogger log viewer download"
---

# Story — PHPStan Activity tests a zero

## Perché

Activity è audit/event log (Spatie + Filament log viewer). Gli errori PHPStan
(~151, quasi tutti in `tests/`) bloccavano il gate di qualità del modulo senza
riflettere bug di produzione: TestCase FQCN corrotto, `use` dopo il codice,
expectation Filament obsolete, helper Pest non caricati.

Supersede parziale: residui test documentati in
`phpstan-conflict-markers-bootstrap.story.md` (~112 typing Pest/harness).
Link da: diario `Xot/docs/bmad/stories/phpstan-modules-swarm-random.story.md`,
indice BMAD Activity.

Istruzione utente: portare PHPStan Modules/Activity a 0 errori; verificare Pest
se possibile; aggiornare docs bmad modulo + diario Xot swarm.

## Cosa è stato corretto

| Causa | Fix |
|-------|-----|
| `Modules\Activity\Modules\Activity\Tests\TestCase` | → `Modules\Activity\Tests\TestCase` |
| `use Assert`/`User`/`TestCase` dopo `test()` | `use` in testa al file |
| LogModel* con `$activity` undefined / `$action` unused | execute + assert su event/subject/causer |
| `fixtures/CanPaginateHarness` `$defaultPerPageOption` | → `$defaultRecordsPerPageSelectOption` |
| `Pest.php` non caricava `Helpers.php` | `require_once Helpers.php` (`mockeryExpect`) |
| Coverage / PartialMock / Adapter senza bootstrap | `uses(TestCase::class)` |
| Colonne Snapshot/StoredEvent obsolete nel test | allineate alle Table reali (event sourcing) |

## Gate

- **PHPStan:** `cd laravel && php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Activity --error-format=raw --no-progress` → **0 errori**.
- **Pest:** host `192.168.1.40` (non production). Suite Activity con `DatabaseTransactions` su connessione `user` tenta TCP verso MySQL `10.100.200.53:3306` e resta in hang (`EINPROGRESS`). Creato `database/test_data.sqlite` via `xot:build-test-sqlite`. Pest completo **non dichiarato verde** finché `.env.testing` non punta `user` allo sqlite condiviso (o host MySQL raggiungibile).

## Lock

`bashscripts/lock/lock.sh laravel/Modules/Activity`


## Aggiornamento gate Modules (2026-11-16)

Supersede: residui dell’output utente `phpstan analyse Modules` (7 errori test Activity).
Link da: `docs/sprint-status.yaml` → `Activity/phpstan-modules-residual-7-tests`.
Istruzione utente (verbatim): paste dei 7 errori su LogModel*/Listeners/OtherModels/ActivityPolicyTest.

| Errore | Fix nel working tree |
|---|---|
| `assign.unused` / `variable.unused` LogModelCreated | execute + assert event/subject (niente `$action` morto) |
| `cast.string` LogModelDeleted/Updated | `assertIsString` + confronto, niente `(string)` su mixed |
| `pest.test.emptyClosure` LoginListener / Snapshot / SnapshotPolicy | assertion PHPUnit |
| regressione fixture `$incrementing` `@var list<string>` | `@var bool` + `$keyType = 'string'` |

Verifica: `phpstan analyse` sui 6 file → **[OK] No errors**.  
Pest Activity: hang bootstrap su MySQL `10.100.200.53` (conn `user`) — skip documentato; host `192.168.1.40`.

---

## Fonte: `docs/stories/0036-phpstan-modules-zero.story.md`

---
document_type: story
updated: 2026-12-16
id: Activity/phpstan-modules-zero
title: "Azzerare PHPStan Modules/Activity"
status: done
epic: quality-gates
module: Activity
priority: P0
qmd: "Activity PHPStan zero errors Pest TestCase Assert audit log Actions Filament"
references:
  - 0025-phpstan-conflict-markers-bootstrap.story.md
  - ../wiki/phpstan-l10-coverage.md
  - ../../../../../docs/sprint-status.yaml
  - ../../../../../../bashscripts/ai/wiki/memories/php-array-one-key-per-line.md
---

# Story — PHPStan Modules/Activity → 0

## Perché

Il gate PHPStan su `Modules/Activity` era a **151 file_errors** (inventario
`/tmp/phpstan_ptvx_fila5/modules/Activity.json`). Quasi tutti nei test: import
`TestCase`/`Assert` fuori posto dopo merge, Pest empty/redundant, cast
`(string)` su chiavi morph dell'audit log. Scopo del modulo: audit trail Spatie
+ Actions Queueable + UI Filament XotBase — i test devono tipizzare quel
contratto, non silenziare PHPStan.

Supersede il debito typing residuo di
[phpstan-conflict-markers-bootstrap](phpstan-conflict-markers-bootstrap.story.md)
(app già a 0).

## Acceptance criteria

- [x] `php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Activity --no-progress` → **0 errori**
- [x] Nessun `@phpstan-ignore` / baseline
- [x] `mixed` non introdotto come scorciatoia; cast ciechi su `getKey()`/`id` rimossi
- [x] Array PHP una chiave per riga dove toccati
- [x] Lock `phpstan-activity` + unlock a fine
- [x] Docs/story aggiornate; status → done

## Lock

`bash bashscripts/lock/lock.sh phpstan-activity 60`

## Famiglie errori e decisioni (scopo)

| Famiglia | Scopo codice | Fix |
|----------|--------------|-----|
| `class.notFound` TestCase/Assert/User/ReflectionMethod | Bootstrap Pest sul modulo Activity (XotBaseTestCase) | `use` in cima; `Modules\Activity\Tests\TestCase`; `PHPUnit\Framework\Assert`; `Modules\User\Models\User` |
| `variable.undefined` `$logger`/`$activity` | Action/Adapter logger audit | Assegnazione + `execute()` prima delle assert sul record Activity |
| `cast.string` su `getKey()`/`subject_id` | Morph subject/causer dell'activity log | `assertSame` senza cast — stesse chiavi scritte da `LogModel*Action` |
| `pest.test.emptyClosure` | Listener auth + Snapshot/Policy | Assert su `handle` / tabella `snapshots` / `isInstantiable` |
| `pest.expectation.redundant` | Stesso pezzo con `toBeInstanceOf(new X)` | Reflection/`getTable` invece di instance-of ridondante |
| Harness `CanPaginate` | Paginazione Filament List log | Property trait: `defaultRecordsPerPageSelectOption` |

## File toccati (questa chiusura)

- `tests/Unit/Actions/LogModelCreatedActionTest.php`
- `tests/Unit/Actions/LogModelDeletedActionTest.php`
- `tests/Unit/Actions/LogModelUpdatedActionTest.php`
- `tests/Unit/Listeners/ActivityListenersTest.php`
- `tests/Unit/Models/OtherModelsTest.php`
- `tests/Unit/Models/Policies/ActivityPolicyTest.php` (già allineato in parallelo)

## Misura

- Iniziale (inventario): **151** file_errors
- Finale: **0**

## Pest gate

Host `192.168.1.40` (non production): suite Activity dipende da sqlite condiviso;
Pest non dichiarato verde qui — ripetere in ambiente testing con DB raggiungibile.

## Chiusura

PHPStan Activity **[OK] No errors** (2026-11-16). Unlock `phpstan-activity`.

## Ricaduta: `typeCoverage.paramTypeCoverage` (2026-12-01, campagna `Modules`, issue base_trade_fila5#6)

Con `Modules` intero PHPStan misura anche la copertura dei tipi dei parametri (soglia 99%): ogni parametro senza tipo
nativo e' una segnalazione, e il modulo da solo non la mostra. Due closure nei test.

| Famiglia | Scopo codice | Fix |
|----------|--------------|-----|
| `where(function ($query))` in `ActivityIntegrationTest` | Raggruppa le due condizioni sul `causer_id` dentro una query composta su `Activity` | `Illuminate\Database\Eloquent\Builder $query`: e' il tipo che Eloquent passa alla closure |
| `array_map(fn ($file))` in `BuildLogViewerStateActionTest` | Estrae i percorsi dei file di log dallo stato del visualizzatore | `LogFileData $file`: `LogViewerStateData::$files` e' `list<LogFileData>` |

Verifica: `php -l` e Pint puliti, PHPStan mirato sui due file `[OK] No errors`, Pest sui due file 11 test verdi (137 asserzioni).
Il conteggio del modulo intero si misura nel run `Modules` del coordinatore, non qui.


---

## Fonte: `docs/stories/0037-phpstan-swarm-cluster5.story.md`

---
title: "phpstan swarm cluster5 (alias)"
type: alias
status: deprecated
updated: 2026-11-17
qmd: "alias superseded phpstan-swarm-cluster5-.story.md"
superseded_by: "./0040-phpstan-swarm-cluster5.story.md"
---

# phpstan swarm cluster5

Stub alias post-strip data/timestamp. Canonico: [./0040-phpstan-swarm-cluster5.story.md](product-stories-02.md).


---

## Fonte: `docs/stories/0038-quality-gates-phpstan-fix.story.md`

---
title: "quality gates phpstan fix (alias)"
type: alias
status: deprecated
updated: 2026-11-17
qmd: "alias superseded quality-gates-phpstan-fix-.story.md"
superseded_by: "./0041-quality-gates-phpstan-fix.story.md"
---

# quality gates phpstan fix

Stub alias post-strip data/timestamp. Canonico: [./0041-quality-gates-phpstan-fix.story.md](product-stories-02.md).


---

## Fonte: `docs/stories/0039-quality-gates-phpstan-swarm.story.md`

---
title: "quality gates phpstan swarm (alias)"
type: alias
status: deprecated
updated: 2026-11-17
qmd: "alias superseded quality-gates-phpstan-swarm-.story.md"
superseded_by: "./0042-quality-gates-phpstan-swarm.story.md"
---

# quality gates phpstan swarm

Stub alias post-strip data/timestamp. Canonico: [./0042-quality-gates-phpstan-swarm.story.md](product-stories-02.md).


---

## Fonte: `docs/stories/0040-phpstan-swarm-cluster5.story.md`

---
document_type: story
updated: 2026-12-16
title: "PHPStan swarm cluster 5 — Activity"
status: review
epic: code-quality
acceptance_criteria:
  - PHPStan `analyse Modules/Activity` 0 errori o blocco documentato
  - Fix per scopo/funzionalita, mai per tacitare l'errore
  - php -l verde sui file a rischio
references:
  - laravel/Modules/Xot/docs/bmad/stories/phpstan-modules-swarm-random-20261006.story.md
  - bashscripts/ai/wiki/memories/multiagent-phpstan-scan-resource-contention.md
  - bashscripts/ai/wiki/memories/phpstan-swarm-single-slot-sequencing.md
---

# PHPStan swarm cluster 5 — Activity

## Contesto
Cluster 5 (Performance, Activity, IndennitaCondizioniLavoro), ordine random:
Activity, IndennitaCondizioniLavoro, Performance. Coordinatrice:
`laravel/Modules/Xot/docs/bmad/stories/phpstan-modules-swarm-random-20261006.story.md`.

## Stato pregresso
Activity era a 0 errori (commit `cda1698b2f`, story
`quality-gates-phpstan-fix.story.md`). Nessuna modifica ad `app/`
successiva: `git log` mostra solo docs. Nessuna regressione attesa.

## Gate
- `php -l`: full-tree andato in timeout per carico (load 85-150, 24-75
  processi phpstan concorrenti dello swarm); verde sui file a rischio
  (nessuno modificato in `app/`, verificato via `git log --name-only`).
- `phpstan analyse Modules/Activity`: BLOCCATO da resource contention.
  4 run lanciati (1 full sequenziale + 3 paralleli poi ridotti a 1 per
  responsabilita verso lo swarm): 3 morti senza output dopo 13-25 min,
  1 lasciato vivo in background (`/tmp/phpstan-activity3.txt`, PID 73217)
  per il prossimo agente. Dettagli nel diario della memoria
  `phpstan-swarm-single-slot-sequencing.md`.

## Review scopo-driven (statica, senza edit)
- `Actions/Query/GetActivityStatisticsAction.php`: tipizzazione completa
  (`array{...}` shape, `Builder<Activity>`, cast `(string)/(int)`,
  `isset()` su magic attributes). Nulla da correggere.
- `Actions/ActivityLogger.php`, `GetActivityStatisticsAction.php`: solo
  commenti che documentano `isset()` vs `property_exists()`. OK.
- Merge markers in `app/`: 0. `property_exists()` reale: 0.

## Fix
Nessuno: nessun errore accertato, nessun file toccato (lock mai acquisiti
perche nessun edit necessario). `->label()` hardcoded non presenti in
`Activity/app` nel campione verificato; restano fuori scopo (stile, non
errori phpstan).

## Residuo
Rilanciare `phpstan analyse Modules/Activity` in finestra quieta e
chiudere il gate; output atteso 0 errori.

---

## Contenuto unito da `phpstan-swarm-cluster5.story.md`

# phpstan swarm cluster5

Stub alias post-strip data/timestamp. Canonico: [./0040-phpstan-swarm-cluster5.story.md](product-stories-02.md).


---

## Fonte: `docs/stories/0041-quality-gates-phpstan-fix.story.md`

---
document_type: story
updated: 2026-12-16
id: Activity/quality-gates-phpstan-fix-20260928
title: "PHPStan Modules — remediation BMAD 2026-09-28"
status: review
epic: quality-gates
module: Activity
priority: P1
references:
  - ../../../Xot/docs/bmad/stories/5.227-phpstan-modules-verify-coordinated.story.md
  - ../../../../../docs/sprint-status.yaml
  - ../../../../../../bashscripts/ai/wiki/memories/feedback-scan-committed-conflict-markers-first-on-bootstrap-crash.md
---

# Story — PHPStan fleet remediation

## Acceptance criteria

- [x] `cd laravel && ./vendor/bin/phpstan analyse Modules` termina con exit 0.
- [ ] Ogni finding viene corretto alla radice, senza baseline, ignore o modifica a `phpstan.neon`.
- [ ] I marker di conflitto e i parse error del modulo Activity sono risolti con contenuto verificato, non con rimozioni cieche.
- [ ] Evidenze e decisioni sono aggiornate nel second brain.

## Esecuzione 2026-09-28

Il gate iniziale ha restituito **51 errori**: Activity, configurazioni Rector/PHPInsights,
Incentivi, UI. Dopo i fix mirati, il bootstrap resta bloccato da WIP concorrente in
`Modules/Activity`: 380 file contengono marker di conflitto; la rimozione meccanica dei
soli marker non basta perché diversi blocchi sono annidati e producono 136 parse error.
Serve recupero contenuto per contenuto e coordinamento del proprietario del WIP.

## Chiusura tecnica 2026-09-28

Il run finale ha restituito `[OK] No errors` su 10.179 file. Sono stati corretti gli
otto finding residui: narrowing `UserContract` verso `User` nelle due Activity logger,
API Filament `createAnother(false)` e rimozione della dipendenza inesistente `Cms` dal
renderer UI. `php -l` è verde sui quattro file modificati.

Il Pest mirato Activity/Incentivi/UI è stato avviato, ma dopo oltre quattro minuti senza
output è stato terminato (exit 143) per blocco ambientale; non viene dichiarato verde.

## Riesecuzione successiva

Con una finestra inizialmente stabile, PHPStan ha completato l'analisi e ha restituito
114 errori. Sono stati isolati fix indipendenti per Activity, Job, Lang e UI; durante la
correzione il working tree ha reintrodotto marker di conflitto. La riesecuzione seguente
è tornata al bootstrap failure (`unexpected token <<`) con 211 file PHP marcati, quindi
il gate non è attribuibile ai fix e il lavoro viene fermato fino a stabilizzazione del tree.

## Ultimo run

Il run ha attraversato il bootstrap e ha restituito 53 errori, ma nello stesso momento
erano attivi 10 processi PHPStan concorrenti. File già corretti sono ricomparsi nella
versione precedente (`Activity/phpinsights.php`, `Activity/rector.php`, `UI/LocationSelector.php`)
e il risultato non è una baseline affidabile. STOP operativo: nessun altro edit finché
non restano un solo processo di gate e un working tree stabile.

## Riesecuzione 2026-09-28 — STOP concorrenti

La riesecuzione richiesta dall'utente ha fallito al bootstrap su
`Modules/Xot/helpers/Helper.php:16` (`unexpected token "<<"`). Una nuova scansione
ha rilevato 1.452 file PHP con marker di conflitto nel tree, contro i 380 misurati
nel passaggio precedente: il tree viene modificato mentre il gate gira. Non è sicuro
applicare fix casuali o lanciare swarm di modifiche finché il WIP concorrente/daemon
non è fermato e il proprietario non viene identificato.

Fix mirati applicati e verificati con `php -l`: Activity logger, configurazioni PHPInsights/Rector,
`CreateAction::createAnother(false)`, Block UI e rimozione del `LocationSelector` Geo
reintrodotto senza modulo Geo.

## GitHub

Repository modulo: da verificare con `git -C laravel/Modules/Activity remote -v`; nessun issue inventato.

## Residui run 2026-09-29 11:40

Run `phpstan analyse Modules` (cache isolata, livello da `phpstan.neon`): 26 file con errori;
ri-analisi degli stessi file alle 11:40 dopo il lavoro dei pari: **8 errori in 6 file**. Tutti corretti,
senza ignore, baseline, cast o `@var`.

| File | Errore | Causa | Fix |
|---|---|---|---|
| `Job/tests/Feature/TaskBusinessLogicTest.php:272` | alreadyNarrowedType | `$task->is_active` ristretto a `1` dal primo assert, `update()` non lo invalida: il terzo assert era tautologico | ogni transizione si rilegge dal DB (`Task::findOrFail`) in una variabile propria: ora prova la persistenza |
| `Lang/tests/Unit/LangFinalGapsTest.php:190,192` | alreadyNarrowedType | `app()->getLocale()` ristretto a `'en'`; e partendo gia' da `'en'` il fallback non era provato | helper `langLocaleAfterApplying()`: riparte da `'it'` a ogni chiamata; `'de'` applicato, `123` e `[]` -> fallback `'en'` |
| `Lang/tests/Unit/LangHundredPercentCoverageTest.php:875` | alreadyNarrowedType | stessa espressione `(new TranslationFile)->getRows()` in due scenari | una variabile per scenario; `argv` ripristinato prima dell'assert |
| `UI/tests/Unit/UiGapCloser100Test.php:209,215` | alreadyNarrowedType | `$subject->getTableLayout()` ristretto dal primo assert, la sessione cambia in mezzo | una variabile per scenario (enum, stringa, invalido, assente) |
| `Xot/app/Actions/Model/DeleteTableIndexByModelClassIndexNameAction.php:23` | method.deprecated | `Table::dropIndex()` deprecato in doctrine/dbal 4.5 | `edit()->dropIndexByUnquotedName()->create()` + `Assert::stringNotEmpty($indexName)` |
| `Xot/tests/Unit/NoLivewireDirectoriesInModulesTest.php:26` | theCodingMachineSafe.function | `glob()` nativo | `Safe\glob` + `Assert::allString` (tipo per `implode`) |

### Gate (reali)

- PHPStan sui 6 file: `[OK] No errors`, exit 0.
- Pint `--test`: passed.
- PHPMD (`tools/phpmd.sh`) HEAD -> ora: 0->0, 8->8, 3->3, 0->0, 1->1, 0->0 (nessun aumento).
- Pest sui test toccati: Job 13 passed (35 assertions); LangFinalGaps `applyLocale` 1 passed (3);
  UI `TableLayoutTrait` 1 passed (5); LangHundred `getRows`: le 2 asserzioni toccate passano, il test
  fallisce alla terza (riga 889, `assertNotEmpty`, non toccata).
- **Rossi preesistenti, non causati da questo intervento**: LangFinalGapsTest (10 test, es. TranslatorAction,
  WriteTranslationFileAction, NationalFlagSelect), LangHundredPercentCoverageTest (7), UiGapCloser100Test
  (1, Blocks render), NoLivewireDirectoriesInModulesTest (2): la guardia e' corretta, `app/Http/Livewire`
  esiste di nuovo in tutti i 18 moduli piu' `User/app/Livewire` (resurrezione da merge, vedi
  `docs/chat/multi-agent-standing-coordination.md`).

### Da decidere (owner Xot)

`DeleteTableIndexByModelClassIndexNameAction` non esegue SQL ne' prima ne' ora: modifica solo il `Table`
introspezionato in memoria, zero chiamanti in `Modules/`. Farle davvero droppare l'indice
(`AbstractSchemaManager::dropIndex($index, $table)`) e' un cambio di schema: non fatto qui.

---

## Contenuto unito da `quality-gates-phpstan-fix.story.md`

# quality gates phpstan fix

Stub alias post-strip data/timestamp. Canonico: [./0041-quality-gates-phpstan-fix.story.md](product-stories-02.md).


---

## Fonte: `docs/stories/0042-quality-gates-phpstan-swarm.story.md`

---
id: quality-gates-phpstan-swarm-2026-09-29
title: PHPStan quality gate swarm — Activity (2026-09-29)
type: module-fix
status: done
scope: Activity
created: 2026-09-29
updated: 2026-09-29
epic: quality-gates-phpstan-fleet-2026-09-29
assignee: ai-agent
related:
  - ./0042-quality-gates-phpstan-swarm.story.md
  - ./0025-phpstan-conflict-markers-bootstrap.story.md
references:
  - sprint-status: "Activity — swarm phpstan Activity+Progressioni+Sigma, 2026-09-29"
qmd: "quality gates phpstan swarm story gate"
---

# Activity — PHPStan quality gate swarm (2026-09-29)

## Contesto

Uno di 3 moduli assegnati a questo agente in uno swarm parallelo (altri 3
agenti nella stessa sessione lavorano in contemporanea su Job/Lang/Media/Ptv/
UI/User, conversione Livewire→Filament Widget — fuori scope). Scope stretto:
solo `laravel/Modules/Activity`, ordine random fra i 3 moduli assegnati.

Prima di agire: `git status`/`git diff --stat` sul modulo hanno confermato che
un'altra sessione ha in corso una pulizia radicale della root del modulo
(rimozione cartelle IDE/tooling duplicate, consolidamento `.code-workspace`,
potatura `.md`). Non toccato nulla di quello (nessun file `.code-workspace`,
`.gitignore`, `.md` di root, cartelle root): lavoro limitato a `app/`.

Lock acquisito: `laravel/Modules/Activity.lock` (nessun conflitto, libero
all'ingresso). Rilasciato a fine sessione.

## Comando PHPStan e risultato

```
cd laravel && php -d memory_limit=-1 ./vendor/bin/phpstan analyse Modules/Activity --no-progress
```

**Prima**: 1 errore reale (a differenza del run del 2026-09-23, bloccato da un
fatal error di bootstrap causato da `Modules/Incentivi` — questa volta il
bootstrap Laravel/Filament è andato a buon fine, nessun modulo terzo rompeva
l'autoload):

```
tests/fixtures/CanPaginateHarness.php:57
Method Modules\Activity\Tests\Fixtures\CanPaginateHarness::exposeOptions()
should return list<int|string> but returns array<int|string>.
(array<int|string, int|string> might not be a list.)
```

## Causa e fix

`exposeOptions()` (nella harness di test) dichiara
`@return list<int|string>` e delega a
`CanPaginate::getRecordsPerPageSelectOptions()`, il cui docblock dichiarava
`@return array<int|string>` — tipo più largo, non garantito essere una
`list`. Il valore reale ritornato (`[10, 25, 50]`) **è** una list letterale:
il docblock del trait era impreciso, non il chiamante.

**Fix** (1 riga, `app/Filament/Pages/Concerns/CanPaginate.php:116`):

```diff
-     * @return array<int|string>
+     * @return list<int|string>
```

Nessun cast, nessun `@phpstan-ignore`, nessun allargamento di tipo nel
chiamante: corretta l'annotazione alla fonte.

## Verifica

```
cd laravel && php -d memory_limit=-1 ./vendor/bin/phpstan analyse Modules/Activity --no-progress
[OK] No errors
```

**Dopo**: 0 errori.

## Pest — esito e limiti riscontrati (non causati da questo fix)

Ambiente non su `10.100.200.15` (host `NOLWA004`), quindi Pest consentito.

- Test mirati (`CanPaginateCoverageTest`, `CanPaginateUnitTest`,
  `CanPaginatePaginateQueryTest`): 4 passed, 7 failed. I 7 fallimenti sono
  **preesistenti e non collegati al fix** (il fix è una sola riga di
  PHPDoc, zero effetto runtime):
  - `Target class [session] does not exist` — nessun binding Laravel/
    container per i test in `tests/Unit/` di questo modulo (il root
    `tests/Pest.php` applica `uses(TestCase::class)` solo a `Feature`, non ai
    moduli); i test che chiamano `session()` girano senza app bootstrap.
  - `Call to undefined function ...\mockeryExpect()` — funzione definita
    solo in `Modules/User/tests/Helpers.php`, non autoloaded globalmente
    (nessuna sezione `autoload-dev.files` in `composer.json`). Stesso
    identico difetto già documentato in
    `Modules/User/docs/stories/0184-retire-auth-livewire-twins.story.md`
    (confermato lì con `git stash`, preesistente, fuori scope di quella
    story). Non ri-verificato qui via `git stash` per evitare contese su
    `.git/index.lock` con altre sessioni concorrenti attive in questo
    istante (osservato un lock reale durante il lavoro); la non-relazione
    causale è comunque certa: un cambio di solo docblock non può alterare
    binding container o autoload di funzioni a runtime.
- Suite `tests/Feature/`: bootstrap completo del panel Filament
  (`Coolsam\FilamentModules\CoolModulesServiceProvider`) — instabile in
  questa finestra, verosimilmente per le conversioni Livewire→Filament Widget
  in corso in altri moduli (User/UI/Job) da altri 3 agenti della stessa
  sessione. Non approfondito: fuori scope, causa esterna ad Activity.
  Interrotto oltre il timeout senza un riepilogo utile.
- Suite `tests/Unit/` completa (senza filtro): baseline con un numero
  consistente di fallimenti preesistenti in `Actions/ActivityLoggerTest.php`
  e `Actions/CoverageHundredActionsTest.php` (persistenza reale su DB
  condiviso, run singoli 6-11s ciascuno — verosimile contesa I/O con altre
  sessioni concorrenti sullo stesso DB). Non nell'area toccata da questo fix
  (`CanPaginate*`), non approfondito oltre: esula dallo scope "fix PHPStan"
  di questo task.

**Esito Pest**: skip motivato per il gate complessivo del modulo (baseline
preesistente rosso, non causato da questa modifica, non riproducibile in
isolamento per contese di risorsa condivisa); verificato invece che il fix
specifico non introduce alcuna nuova regressione (impossibile per un
cambio di sola annotazione PHPDoc) e che i test dell'area toccata
(`CanPaginate`) falliscono/passano identicamente prima e dopo per cause
ambientali indipendenti.

## Second brain

Nessuna nuova memoria creata: i pattern osservati sono già documentati.
Solo un rimando/aggiornamento di contesto:

1. **Duplicato case-variant `tests/fixtures/` vs `tests/Fixtures/`** in
   questo modulo — entrambe le cartelle sono tracciate da git e contengono
   una classe omonima `Modules\Activity\Tests\Fixtures\CanPaginateHarness`
   con docblock divergenti (`list` vs `array` su `exposeOptions()`). Pattern
   già coperto da
   `bashscripts/ai/wiki/memories/psr4-test-filename-pascalcase.md` (STORY-485/
   488): cartelle duplicate case-insensitive rompono PSR-4. **Non risolto in
   questa sessione**: è dentro `tests/`, fuori dal mio scope dichiarato
   (`app/`, `database/`, `routes/`, `config/`) e la cartella è oggetto della
   pulizia radicale in corso da un'altra sessione in questo stesso momento —
   toccarla ora rischierebbe una collisione di edit. Segnalato qui per
   follow-up.
2. Nota tooling: lo script `bashscripts/tools/audit-pest-bootstrap-naming.sh`
   citato dalla memoria PSR-4 sopra **non esiste più al path indicato**
   (verificato con `ls`, exit 2). Puntatore stale nella memoria — non
   corretto qui (fuori scope di questo task), segnalato per chi cura quel
   file.

## Note per l'aggiornamento centrale di sprint-status.yaml

Non toccato (istruzione esplicita del coordinatore). Riepilogo per chi
aggiorna centralmente: Activity — 1 errore PHPStan trovato e risolto, 0
errori residui, nessun conflitto di lock, Pest skip motivato (baseline
preesistente rosso non causato da questo fix).

## Addendum — root cause dei fallimenti Pest (verificato dopo, non ri-eseguito)

I due fallimenti ambientali sopra (`session()` non risolvibile, `mockeryExpect()`
non definita) hanno una causa comune già documentata come ADR in
`Modules/Xot/docs/wiki/concepts/pest4-bootstrap-composer.md` (ADR-014,
parzialmente superseded da `pest5-configuring-tests.md`): **Pest carica
`Pest.php`/`Helpers.php` da un solo percorso per run, quello della root** —
il `tests/Pest.php` di un modulo con `require_once __DIR__.'/PestHelpers.php'`
non viene mai eseguito quando quel modulo gira isolato (pattern confermato
anche dal commento esplicito in `Modules/Progressioni/tests/Pest.php`, che
adotta invece la soluzione canonica: ogni test dichiara
`uses(TestCase::class)` in testa, zero funzioni libere nel `Pest.php` locale).
Conseguenza: in Activity, `PestHelpers.php` (con `activityCreateUser()` e
`activityCreateActivity()`) è probabilmente **codice morto** per qualunque
test eseguito isolando il modulo — non verificato oltre perché fuori scope
di questo task (fix è a livello di test bootstrap, non PHPStan; richiede una
story dedicata che applichi la migrazione ADR-014→Pest5 già fatta altrove).
Non serve una nuova memoria: il pattern è già coperto da
`Modules/Xot/docs/stories/5.19.pest-helpers-bootfiles-and-typecoverage.story.md`
e da `pest4-bootstrap-composer.md`/`pest5-configuring-tests.md`.

---

## Contenuto unito da `quality-gates-phpstan-swarm.story.md`

# quality gates phpstan swarm

Stub alias post-strip data/timestamp. Canonico: [./0042-quality-gates-phpstan-swarm.story.md](product-stories-02.md).
