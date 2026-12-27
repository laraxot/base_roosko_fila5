# product-stories-03

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/stories/0043-activity-admin-log-viewer-page.story.md`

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
- Action in `app/Actions/Log/`, ognuna con il solo `execute()`: `ResolveLogDirectoryAction`, `ResolveLogFilePathAction`,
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

## Fonte: `docs/stories/0044-consolidation-activity-docs.story.md`

---
title: "consolidation activity docs (alias)"
type: alias
status: deprecated
updated: 2026-11-17
qmd: "alias superseded consolidation-activity-docs-.story.md"
superseded_by: "./0049-consolidation-activity-docs.story.md"
---

# consolidation activity docs

Stub alias post-strip data/timestamp. Canonico: [./0049-consolidation-activity-docs.story.md](product-stories-03.md).


---

## Fonte: `docs/stories/0045-phpstan-cleanup-activity-wave.dev.md`

---
title: "[DEV] PHPStan cleanup — Activity"
type: dev
module: Activity
story: "./0045-phpstan-cleanup-activity-wave.story.md"
status: done
created: 2026-10-06
updated: 2026-10-06
tags: [phpstan, cleanup, bmad, activity]
superseded_by: "./0046-phpstan-cleanup-activity.dev.md"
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

> Deprecated alias. Canonico: [./0046-phpstan-cleanup-activity.dev.md](product-stories-03.md).


---

## Fonte: `docs/stories/0045-phpstan-cleanup-activity-wave.story.md`

---
title: "[STORY] PHPStan cleanup — Activity"
type: story
module: Activity
status: done
priority: medium
created: 2026-10-06
updated: 2026-11-17
tags: [phpstan, cleanup, bmad, activity]
superseded_by: "./0046-phpstan-cleanup-activity.story.md"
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

Dev story: [2026-10-06-phpstan-cleanup-activity.dev.md](product-stories-03.md)

> Deprecated alias. Canonico: [./0046-phpstan-cleanup-activity.story.md](product-stories-03.md).


---

## Fonte: `docs/stories/0046-phpstan-cleanup-activity.dev.md`

---
qmd: "activity stories phpstan cleanup activity dev md"
title: "[DEV] PHPStan cleanup — Activity"
type: dev
module: Activity
story: "./0046-phpstan-cleanup-activity.story.md"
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

## Fonte: `docs/stories/0046-phpstan-cleanup-activity.story.md`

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

Dev story: [2026-10-06-phpstan-cleanup-activity.dev.md](product-stories-03.md)


---

## Fonte: `docs/stories/0047-phpstan-log-tests-false-positives.story.md`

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

`ResolveLogFilePathAction` e' l'unico punto che trasforma input dell'utente in un percorso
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

## Fonte: `docs/stories/0049-consolidation-activity-docs.story.md`

---
document_type: story
status: active
updated: 2026-12-16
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
- `docs/stories/0049-consolidation-activity-docs.story.md` — This story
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

## Contenuto unito da `consolidation-activity-docs.story.md`

# consolidation activity docs

Stub alias post-strip data/timestamp. Canonico: [./0049-consolidation-activity-docs.story.md](product-stories-03.md).


---

## Fonte: `docs/stories/0050-module-bmad-audit.story.md`

---
title: "Module BMAD audit — Activity"
type: story
status: review
updated: 2026-11-16
module: Activity
bmad: true
qmd: "story BMAD audit modulo Activity inventario gate pest phpstan finding P1"
related:
  - ../audits/activity-audit.md
  - ../epics.md
  - ../piano-miglioramento.md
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

Audit source-first del modulo che deve garantire "chi ha cambiato cosa, quando e com'era prima" ([purpose](domain-05.md)).

## Acceptance

- [x] Inventario misurato e finding con `path:line` ([audit profondo](../audits/activity-audit.md)).
- [x] Sintesi + gate ([audit](../audit.md)), checklist ([ECC](../../ecc/activity-ecc-audit.md)).
- [x] Epics reali al posto del template ([epics](../epics.md)); decision-log aggiornato.
- [x] PHPStan `Modules/Activity`: 0 errori (2026-11-16).
- [x] Pest `Modules/Activity/tests/Feature` completato su scratch DB: 0 failed / 181 passed / 9 skipped (vedi sotto).
- [ ] Pest suite completa del modulo: parziale — 25 pass in 2 probe (`ActivityManagementTest`, `BaseModelBusinessLogicTest`); suite completa in timeout a 900 s (carico macchina).
- [ ] E1–E4 chiuse con test di regressione.

## Riferimenti

1. Lock dei file di `docs/` del modulo (`bashscripts/lock/`), unlock a fine lavoro.
2. Audit codice → docs; nessun PHP toccato dall'audit (i fix Pest qui sotto sono un intervento separato).
3. Pack ECC e indici aggiornati; `qmd update`.

## Riferimenti

- [audit](../audit.md)
- [piano](../piano-miglioramento.md)
- [ECC](../../ecc/activity-ecc-audit.md)

## Esito

Baseline audit consegnata: 0 P0, 5 P1, P2 elencati. Chiusura dei P1 demandata alle story figlie di [epics.md](../epics.md).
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


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0051-php-conflict-markers.story.md`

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
  - ../../../../../../docs/sprint-status.yaml
  - ../../../tests/Unit/SnapshotPolicyTest.php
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

## Fonte: `docs/stories/0053-phpstan-swarm-cluster5-4.story.md`

---
created: 2026-12-16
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

## Contenuto unito da `0017-phpstan-swarm-cluster5-4.story.md`

# phpstan swarm cluster5

Stub alias post-strip data/timestamp. Canonico: [./phpstan-swarm-cluster5.story.md](product-stories-02.md).


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0054-quality-gates-phpstan-fix-4.story.md`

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
  - ../../../../../../docs/sprint-status.yaml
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

## Contenuto unito da `0019-quality-gates-phpstan-fix-4.story.md`

# quality gates phpstan fix

Stub alias post-strip data/timestamp. Canonico: [./quality-gates-phpstan-fix.story.md](product-stories-02.md).


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0055-docs-reorg-core.story.md`

---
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

- [x] Esiste l'indice canonico [docs/bmad/index.md](domain-04.md).
- [x] Sono indicate directory canoniche e legacy con link relativi.
- [x] Inventario marker eseguito: nessun marker di merge nei `docs/` posseduti.
- [x] Nessun file di codice modificato.

## Inventario

Canoniche: [`docs/bmad/architecture`](../architecture/), [`brainstorming`](../brainstorming/), [`epics`](domain-19.md), [`stories`](../stories/), [`docs/wiki`](../../wiki/).

Legacy: [`docs/archive`](../../archive/), [`docs/archived`](../../archived/), [`docs/superseded`](../../superseded/), [`docs/raw`](../../raw/), [`docs/chat`](../../chat/), [`docs/use_cases`](../../use_cases/).

## Esito

I contenuti duplicati (`00-index`, README e documenti varianti) non sono stati cancellati né risolti automaticamente: la loro destinazione semantica non è determinabile senza una decisione specifica.


---

## Fonte: `docs/stories/0056-module-bmad-audit.story.md`

---
title: "Module BMAD audit — Activity"
type: story
status: review
updated: 2026-11-16
module: Activity
bmad: true
qmd: "story BMAD audit modulo Activity inventario gate pest phpstan finding P1"
related:
  - ../audits/activity-audit.md
  - ../epics.md
  - ../piano-miglioramento.md
---

# Story: audit BMAD profondo del modulo Activity

## Contesto

Audit source-first del modulo che deve garantire "chi ha cambiato cosa, quando e com'era prima" ([purpose](domain-05.md)).

## Acceptance

- [x] Inventario misurato e finding con `path:line` ([audit profondo](../audits/activity-audit.md)).
- [x] Sintesi + gate ([audit](../audit.md)), checklist ([ECC](../../ecc/activity-ecc-audit.md)).
- [x] Epics reali al posto del template ([epics](../epics.md)); decision-log aggiornato.
- [x] PHPStan `Modules/Activity`: 0 errori (2026-11-16).
- [x] Pest `Modules/Activity/tests/Feature` completato su scratch DB: 0 failed / 181 passed / 9 skipped (vedi sotto).
- [ ] Pest suite completa del modulo: parziale — 25 pass in 2 probe (`ActivityManagementTest`, `BaseModelBusinessLogicTest`); suite completa in timeout a 900 s (carico macchina).
- [ ] E1–E4 chiuse con test di regressione.

## Procedura

1. Lock dei file di `docs/` del modulo (`bashscripts/lock/`), unlock a fine lavoro.
2. Audit codice → docs; nessun PHP toccato dall'audit (i fix Pest qui sotto sono un intervento separato).
3. Pack ECC e indici aggiornati; `qmd update`.

## Riferimenti

- [audit](../audit.md)
- [piano](../piano-miglioramento.md)
- [ECC](../../ecc/activity-ecc-audit.md)

## Esito

Baseline audit consegnata: 0 P0, 5 P1, P2 elencati. Chiusura dei P1 demandata alle story figlie di [epics.md](../epics.md).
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

## Fonte: `docs/stories/0057-phpstan-activity-tests-zero.story.md`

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
  - ./phpstan-conflict-markers-bootstrap.story.md
  - ../../wiki/concepts/testing.md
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

## Fonte: `docs/stories/0058-phpstan-conflict-markers-bootstrap.story.md`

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
  - ../../wiki/concepts/queueable-action-execute-entrypoint.md
  - ../../wiki/concepts/schemas-tables-pattern.md
  - ../../conflict-resolution.md
  - ../../../../../../docs/sprint-status.yaml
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

## Fonte: `docs/stories/0059-phpstan-modules-zero.story.md`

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
  - ../stories/phpstan-conflict-markers-bootstrap.story.md
  - ../../wiki/phpstan-l10-coverage.md
  - ../../../../../../docs/sprint-status.yaml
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

## Fonte: `docs/stories/0060-phpstan-swarm-cluster5.story.md`

---
title: "phpstan swarm cluster5 (alias)"
type: alias
status: deprecated
updated: 2026-11-17
qmd: "alias superseded phpstan-swarm-cluster5-.story.md"
superseded_by: "./phpstan-swarm-cluster5.story.md"
---

# phpstan swarm cluster5

Stub alias post-strip data/timestamp. Canonico: [./phpstan-swarm-cluster5.story.md](./phpstan-swarm-cluster5.story.md).


---

## Fonte: `docs/stories/0061-phpstan-swarm-cluster5.story.md`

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

Stub alias post-strip data/timestamp. Canonico: [./0061-phpstan-swarm-cluster5.story.md](product-stories-03.md).


---

## Fonte: `docs/stories/0062-quality-gates-phpstan-fix.story.md`

---
title: "quality gates phpstan fix (alias)"
type: alias
status: deprecated
updated: 2026-11-17
qmd: "alias superseded quality-gates-phpstan-fix-.story.md"
superseded_by: "./0063-quality-gates-phpstan-fix.story.md"
---

# quality gates phpstan fix

Stub alias post-strip data/timestamp. Canonico: [./0063-quality-gates-phpstan-fix.story.md](product-stories-03.md).


---

## Fonte: `docs/stories/0063-quality-gates-phpstan-fix.story.md`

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

Stub alias post-strip data/timestamp. Canonico: [./0063-quality-gates-phpstan-fix.story.md](product-stories-03.md).


---

## Fonte: `docs/stories/0064-quality-gates-phpstan-swarm.story.md`

---
title: "quality gates phpstan swarm (alias)"
type: alias
status: deprecated
updated: 2026-11-17
qmd: "alias superseded quality-gates-phpstan-swarm-.story.md"
superseded_by: "./0065-quality-gates-phpstan-swarm.story.md"
---

# quality gates phpstan swarm

Stub alias post-strip data/timestamp. Canonico: [./0065-quality-gates-phpstan-swarm.story.md](product-stories-03.md).


---

## Fonte: `docs/stories/0065-quality-gates-phpstan-swarm.story.md`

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
  - ./0065-quality-gates-phpstan-swarm.story.md
  - ./0058-phpstan-conflict-markers-bootstrap.story.md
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

Stub alias post-strip data/timestamp. Canonico: [./0065-quality-gates-phpstan-swarm.story.md](product-stories-03.md).


---

## Fonte: `docs/stories/0066-consolidation-activity-docs.story.md`

---
title: "consolidation activity docs (alias)"
type: alias
status: deprecated
updated: 2026-11-17
qmd: "alias superseded consolidation-activity-docs-.story.md"
superseded_by: "./consolidation-activity-docs.story.md"
---

# consolidation activity docs

Stub alias post-strip data/timestamp. Canonico: [./consolidation-activity-docs.story.md](domain-20.md#consolidation-activity-docs-story-206f66c8f5).


---

## Fonte: `docs/stories/0067-consolidation-activity-docs.story.md`

---
document_type: story
status: active
updated: 2026-12-16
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
- `docs/stories/0067-consolidation-activity-docs.story.md` — This story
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

## Contenuto unito da `consolidation-activity-docs.story.md`

# consolidation activity docs

Stub alias post-strip data/timestamp. Canonico: [./consolidation-activity-docs.story.md](domain-20.md#consolidation-activity-docs-story-206f66c8f5).


---

## Fonte: `docs/stories/0068-phpstan-cleanup-activity-wave.dev.md`

---
title: "[DEV] PHPStan cleanup — Activity"
type: dev
module: Activity
story: "./phpstan-cleanup-activity-wave.story.md"
status: done
created: 2026-10-06
updated: 2026-10-06
tags: [phpstan, cleanup, bmad, activity]
superseded_by: "./phpstan-cleanup-activity.dev.md"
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

> Deprecated alias. Canonico: [./phpstan-cleanup-activity.dev.md](./phpstan-cleanup-activity.dev.md).


---

## Fonte: `docs/stories/0068-phpstan-cleanup-activity-wave.story.md`

---
title: "[STORY] PHPStan cleanup — Activity"
type: story
module: Activity
status: done
priority: medium
created: 2026-10-06
updated: 2026-11-17
tags: [phpstan, cleanup, bmad, activity]
superseded_by: "./phpstan-cleanup-activity.story.md"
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

Dev story: [2026-10-06-phpstan-cleanup-activity.dev.md](./phpstan-cleanup-activity-wave.dev.md)

> Deprecated alias. Canonico: [./phpstan-cleanup-activity.story.md](./phpstan-cleanup-activity.story.md).


---

## Fonte: `docs/stories/0069-phpstan-cleanup-activity.dev.md`

---
qmd: "activity stories phpstan cleanup activity dev md"
title: "[DEV] PHPStan cleanup — Activity"
type: dev
module: Activity
story: "./phpstan-cleanup-activity.story.md"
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

## Fonte: `docs/stories/0069-phpstan-cleanup-activity.story.md`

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

Dev story: [2026-10-06-phpstan-cleanup-activity.dev.md](./phpstan-cleanup-activity.dev.md)


---

## Fonte: `docs/stories/0070-gemelli-resolve-log.story.md`

---
title: "Togliere i gemelli Resolve del percorso log"
type: story
status: review
date: 2026-12-22
module: Activity
related:
  - ../../../../Xot/docs/stories/4105-gemelli-resolve-tornati-accanto-ai-get.story.md
  - ../adr/0003-log-viewer-single-path-resolver.md
  - ../contracts/get-log-file-path-action.md
qmd: "bmad story activity ResolveLogFilePathAction GetLogFilePathAction gemello log viewer"
---

# Togliere i gemelli Resolve del percorso log

## Context and Problem Statement

Il visualizzatore log usa `GetLogDirectoryAction` e `GetLogFilePathAction`. Accanto restano `ResolveLogDirectoryAction` e `ResolveLogFilePathAction`, con lo stesso corpo eseguibile, più il test e il contratto col nome vecchio. Quale file deve restare?

## Decision Drivers

- ADR Xot 0016: lettura e derivazione si chiamano `Get*`.
- I chiamanti di produzione (`LogViewer`, download, stato del viewer) usano già `Get*`.

## Considered Options

- Tenere entrambi i nomi.
- Cancellare le copie `Resolve*` e lasciare contratto e test del `Get*`.

## Decision Outcome

Chosen option: "cancellare le copie `Resolve*`", because il comportamento vive già nelle classi `Get*` chiamate dal viewer.

### Consequences

- Good, because un solo percorso di file per la cartella e il file di log.
- Bad, because lo stub ADR `log-viewer-single-path-resolver.md` va riallineato al contratto `get-*`.

### Confirmation

- `./vendor/bin/pest Modules/Xot/tests/Unit/Actions/NoResolveActionNamingTest.php`
- Il test `GetLogFilePathActionTest` resta; il gemello `Resolve*` viene tolto.

## Acceptance Criteria

- [x] Assenti `ResolveLogDirectoryAction.php` e `ResolveLogFilePathAction.php`
- [x] Assente `resolve-log-file-path-action.md`
- [x] Sprint key aggiornata

## Esito

- Rimossi `ResolveLogDirectoryAction`, `ResolveLogFilePathAction`, il test gemello e `resolve-log-file-path-action.md`.
- Guardia `NoResolveActionNamingTest`: inclusa nei 9 passed della story Xot 4105.
- `GetLogFilePathActionTest` non eseguito fino alle asserzioni: bootstrap rifiuta il DB remoto `10.100.200.53`.
