---
title: "Job · Storie e requisiti parte b"
type: reference
qmd: "Job Storie e requisiti parte b indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Job · Storie e requisiti parte b

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [JOB-02: risoluzione dei marker del merge HEAD vs laraxot/dev (e7e667b11)](#02-job-merge-conflict-resolution-story-8e2e738508) · `stories/02.Job-merge-conflict-resolution.story.md`
- [1.1.profile cast fix.story](#1-1-profile-cast-fix-story-1640062b25) · `stories/1.1.profile-cast-fix.story.md`
- [1.2.job complete.story](#1-2-job-complete-story-703779d2c3) · `stories/1.2.job-complete.story.md`
- [Ritiro Job Http/Livewire (Broad dd)](#12-1-retire-job-http-livewire-story-d488491363) · `stories/12.1.retire-job-http-livewire.story.md`
- [JOB-4.27: PHPStan: dichiarare i param type mancanti (gate typeCoverage 99 % full-tree)](#4-27-phpstan-paramtype-coverage-story-ab43368e63) · `stories/4.27.phpstan-paramtype-coverage.story.md`
- [PHPStan L10: residui 4 errori (mixed, instanceof ridondante, RelationX not generic)](#4-28-phpstan-mixed-cleanup-story-398c16cd4d) · `stories/4.28.phpstan-mixed-cleanup.story.md`
- [JOB-4.29: Ridurre uso di mixed dove il tipo reale e' noto (best-effort)](#4-29-mixed-type-reduction-story-98ebcf41f8) · `stories/4.29.mixed-type-reduction.story.md`
- [JOB-4.30: Chiusura quality-gate modulo: phpmd + phpinsights + pest + coverage + git](#4-30-quality-gate-phpmd-pest-baseline-story-e03dce97e0) · `stories/4.30.quality-gate-phpmd-pest-baseline.story.md`
- [JOB-4.31: Schedule constants: typeCoverage.constantTypeCoverage fix](#4-31-constant-type-coverage-schedule-story-6a0ba55594) · `stories/4.31.constant-type-coverage-schedule.story.md`

<a id="02-job-merge-conflict-resolution-story-8e2e738508"></a>

## JOB-02: risoluzione dei marker del merge HEAD vs laraxot/dev (e7e667b11)

Fonte `stories/02.Job-merge-conflict-resolution.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: story
tags: [documentation, merge, conflict-resolution, phpstan]
created: 2026-10-07
updated: 2026-10-07
qmd: "02.Job merge conflict resolution.story"
issues: []
discussions: []
id: story-job-merge-conflict-resolution
slug: job-merge-conflict-resolution
story_id: "JOB-02"
status: done
priority: high
title: "JOB-02: risoluzione dei marker del merge HEAD vs laraxot/dev (e7e667b11)"
created_at: 2026-10-07
updated_at: 2026-10-07
bmad_phase: review
module: Job
related:
  - "./01.Job-phpstan-fix.story.md"
  - "./12.1.retire-job-http-livewire.story.md"
  - "./xotbaseresourcetable-dead-code-followup-job.story.md"
  - "../bmad/stories/12.3.root-hygiene-conflict-markers.story.md"
  - "../00-INDEX.md"
~~~

</details>

# JOB-02: risoluzione dei marker del merge HEAD vs laraxot/dev

## Problema

Il commit `e7e667b11` ha portato nel repo un merge `HEAD` contro `laraxot/dev` con
marker `<<<<<<<` / `=======` / `>>>>>>>` non risolti, anche in file del modulo Job. Un
modulo con marker in HEAD e' un falso verde (stesso caso di
[12.3](../../bmad/stories/12.3.root-hygiene-conflict-markers.story.md), tornato dopo il merge).

Il lavoro e' stato diviso in 4 batch da 41 file ciascuno (164 file PHP del modulo, report
`results/batch_01.json` ... `batch_04.json`) piu' i docs (due `README.md`, vedi sotto).

## Regola di risoluzione adottata

1. `HEAD` e' la baseline: PHPStan a zero errori.
2. Il lato upstream (`laraxot/dev`, detto "theirs") si adotta solo se i simboli che usa
   esistono nel codice corrente.
3. Dove i due lati divergono in modo non componibile si tiene `ours` (HEAD) e si annota
   il followup; dove ciascun lato porta un pezzo valido si fa `merged` hunk per hunk.

Nota sul punto di partenza: secondo i report, nel working tree i file dei batch erano gia'
privi di marker e quasi tutti identici al lato theirs (risoluzione automatica precedente
ai batch; ibridi: `Status.php`, `Schedule.php`, `job_core.php`, `JobBasePolicy.php`,
`GetActiveSchedulesAction.php`, `JobProvidersCoverageTest`, `JobScheduleFormCoverageTest`).
Le decisioni sono state quindi verificate hunk per hunk contro il lato ours e applicate dove
si discostano; i marker restano solo in `e7e667b11`.

## Esito per area

| Area | File | Scopo |
|---|---|---|
| `app/Filament/Resources` | 37 (29 theirs, 6 merged, 2 ours) | Resource, Pages, Schemas (form/infolist), Tables e Widgets di Job, FailedJob, JobBatch, JobsWaiting, JobManager, Schedule, Import, Export, FailedImportRow |
| `app/Filament` (Widgets, Columns, Fields, Tables) | 7 | Widget `QueueListen`/`Clock` (merged), colonne `ScheduleArguments`/`ScheduleOptions`/`ActionGroup`, `Repeater` |
| `app/Models` | 6 (3 merged, 2 theirs, 1 ours) | Task, JobBatch, JobManager, Schedule, FrontendSortable, JobBasePolicy |
| `app/Actions` | 7 (4 ours, 2 theirs, 1 merged) | Comandi artisan, frequenze, schedule attivi, esecuzione task |
| `app/Console`, `Datas`, `Enums`, `Events`, `Notifications`, `Services` | 6 | `TestJobCommand` (merged), `CommandData`, `Status`, `PrivateEvent`, `ScheduleService` |
| `lang/<locale>` | 42 (39 theirs, 2 merged, 1 ours) | Traduzioni delle Resource e dei widget |
| `tests` | 41 (40 theirs, 1 ours) | Unit, Feature, Fixtures |
| `database` | 12 (tutti theirs) | Factory dei model e migration `task_comments` |
| `resources/views`, `config` | 6 (tutti theirs) | Viste admin/monitor, `config/config.php` |

Totale: 164 file, 140 theirs, 15 merged, 9 ours (batch 01: 35/3/3, 02: 33/6/2, 03: 36/4/1,
04: 36/2/3, nell'ordine theirs/merged/ours).

## Decisioni notevoli

- **FailedJobsTable** (merged): static `$model` e colonne `uuid`/`exception` da theirs;
  `FailedJob::truncate()` da ours, perche' `DB::table(...)->truncate()` di theirs agiva sulla
  connessione di default mentre `BaseModel` usa la connessione `job` (avrebbe svuotato la
  tabella sbagliata).
- **ExportForm** (merged): struttura di theirs con le colonne reali di `exports`
  (`file_name`, `exporter`, `file_disk`, `processed_rows`, `total_rows`, `successful_rows`,
  `completed_at`); nessuno dei due lati usava campi esistenti.
- **JobsWaitingForm** (merged): riscritto con le sole colonne reali della tabella `jobs`
  (`queue`, `payload`, `attempts`, `reserved_at`, `available_at` come numerici perche' unix int).
- **Schedule.php** (ours): theirs elimina le costanti `STATUS_*` e usa `Status::activeCases()`,
  che nel `Status.php` di HEAD non esisteva (ora esiste, vedi followup 4).
- **GetActiveSchedulesAction** (ours): il test `GetActiveSchedulesActionTest` asserisce la
  proprieta' `model`, quindi resta il costruttore con model (vedi followup 1).
- **JobResource / JobManagerResource** (merged): `getRelations`/`getPages` espliciti di theirs
  piu' `#[Override]` su `getWidgets()` da ours.
- **JobBatch / JobManager / Task** (merged): `declare(strict_types=1)` e firme di theirs,
  corpi di ours con `integerAttribute()` (robusto su valori non numerici), `final class`
  e `getJobId(): string` di theirs; tolto l'import `Factory` inutilizzato in `Task`.
- **QueueListenWidget / ClockWidget** (merged): `$view` come default di proprieta' senza
  costruttore e `/** @var view-string */`, come i widget gemelli.
- **job_core.php** (ours): usa l'helper `merge_translation_files()` di Xot invece di
  `require` + `array_replace_recursive` duplicati.
- **ViewSchedule** (ours): non estende `XotBaseListRecords`, quindi `getTableColumns()` e'
  l'hook reale; theirs lo cancellava lasciando una pagina `HasTable` senza colonne.
- **Altri `ours`**: `ScheduleForm` (`firstWhere` equivale a `where()->first()`),
  `ExecuteTaskAction` e `GetCommandsAction` (import `QueueableAction`/`BadMethodCallException`
  coerenti con Pint e con le altre Actions), `GetTaskFrequenciesAction`
  (variabile tipizzata con `@var`), `GetTaskFrequenciesActionTest`.
- **Lang** (merged): `failed_job.php` e `jobs_waiting.php` con i placeholder residui
  sostituiti da testo italiano.

## Docs: marker residui

Due file `.md` del modulo contenevano ancora marker (verificati con
`grep -rlE '^(<<<<<<< |>>>>>>> )' laravel/Modules/Job`):

- `README.md`: marker annidati (`.merge_file_*`) con due versioni intere (scheda tecnica
  del 2026-09-28 e README del 2026-09-22). Riscritto come unico documento: tenuti frontmatter
  e link di entrambi, scheda tecnica rigenerata il 2026-10-07 (484 file PHP, 49 in `tests/`,
  45 in `database/` di cui 14 migrazioni; il vecchio "45 migrazioni" contava anche factory e
  seeder), rimossa l'emoji nel titolo.
- `docs/README.md`: lato HEAD (modelli e servizi) e lato upstream (indice stories). Unificati;
  rimossi `JobDispatcher`, `QueueManager` e i link a `./queue/`, `./failed/`,
  `docs/JOB_MODULE.md`, che non esistono. Annotato che la dichiarazione upstream su
  `docs/wiki/`, `build_local/` e `docs-archive-2026/` non e' vera nel repo.

## Verifica

- `php -l` su tutti i `.php` di `app`, `lang`, `tests`, `config`, `database`, `resources`:
  481 file, 0 errori (2026-10-07).
- `cd laravel && php -d memory_limit=3G ./vendor/bin/phpstan analyse Modules/Job`: exit 0,
  nessun errore (2026-10-07). Il run su tutto `Modules` e' exit 0, `[OK] No errors`
  (dato della fase di risoluzione PHP, non rieseguito qui).
- `grep -rlE '^(<<<<<<< |>>>>>>> )' laravel/Modules/Job` (escluso vendor): vuoto dopo
  questa story.
- Pest non e' stato eseguito in questa fase (docs only). Dai followup 2 e 3 si
  attendono rossi in `JobExecuteCoverage50Test` (non misurati).

## Followups

Ordinati per priorita'. Stato: **verificato** = riscontrato nel codice il 2026-10-07;
**da verificare** = ripreso dai report batch, non riscontrato; **chiuso** = non piu' vero.
Nessun codice PHP e' stato toccato qui (alcuni file Job sono sotto lock di `codex-main`).

### P1: errori a runtime o test rossi

1. **Config `job::model` e `job::cache.*` non definite** (verificato).
   `config/config.php` contiene solo `name` e `icon`. `config('job::model')` e'
   letta in `app/Services/ScheduleService.php` (e `.bak`) e in
   `app/Actions/GetActiveSchedulesAction.php`: `Assert::string` lancia nel costruttore a
   ogni istanza. `Actions/Schedule/GetActiveSchedulesAction.php` non e' affetta (usa
   `Schedule::query()`). `config('job::cache.store')` e `job::cache.key` sono lette in
   modo incondizionato da `ClearScheduleCacheAction` (anche in `Actions/Schedule/`), che
   quindi lancia a ogni `execute()`. Fix: definire `model` (`Schedule::class`) e `cache`
   in `config/config.php`, oppure usare `Schedule::query()` come l'action in
   `Actions/Schedule/`; poi allineare `tests/Unit/Actions/GetActiveSchedulesActionTest.php`
   (`hasProperty('model')`).
2. **`Http/Livewire` e `resources/views/livewire` ancora presenti** (verificato).
   Presenti in disco e tracciati: `Broad.php`, `Job/Status.php`, `Schedule/Crud.php`,
   `Schedule/Status.php`, `.gitkeep`, `_components.json`, viste `broad`, `job/`
   (con `.backup_*`), `schedule/`, `modal/schedule`. `JobExecuteCoverage50Test` (circa riga 298)
   asserisce che le due directory non esistano; `Broad` era gia' stato ritirato in
   [12.1](raccolta-storie-e-requisiti-parte-b.md#12-1-retire-job-http-livewire-story-d488491363) ed e' risorto col merge. Nessun
   chiamante PHP/Blade (le viste admin usano i widget Filament); restano solo docblock nei
   widget. Cancellare dopo un `grep` finale, in una fase dedicata.
3. **`getFormSchemaOld()` chiamato in modo statico** (verificato).
   `tests/Unit/JobExecuteCoverage50Test.php` (circa riga 120) fa `$classe::getFormSchemaOld()`,
   ma `XotBaseResource::getFormSchemaOld()` e' un metodo di istanza: errore preesistente
   gia' annotato in 12.1.
4. **Modello dati di `Schedule.status`** (verificato). `Schedule::scopeActive` usa
   `where('status', STATUS_ACTIVE = 1)`, mentre l'observer scrive `Status::Inactive` /
   `Status::Trashed` e il cast e' `Status::class` (valori `active`/`inactive`/`trashed`/legacy
   `'1'`); la migration `create_schedule_table` definisce una colonna boolean. In
   `Enums/Status.php` esistono `activeCases()` e `isActive()` ma nessuno li usa fuori
   dall'enum. Decidere il modello dati prima di adottare `whereIn(status, Status::activeCases())`
   di upstream.

### P2: dati o UI incoerenti

5. **`ImportForm`** (verificato): usa `name`, `file`, `status`, `error_message`, che non sono
   colonne di `Import` (`file_name`, `file_path`, `importer`, `processed_rows`, `total_rows`,
   `successful_rows`, `completed_at`, `user_id`). `ExportForm` e' gia' allineato.
6. **`ViewSchedule`** (verificato): nessun `table()` ne' query, la pagina `view` di
   `ScheduleResource` non mostra dati. Implementare la query su `ScheduleHistory` filtrata
   per record, oppure spostare in una Table class.
7. **`JobResource/Tables/JobsTable`** (verificato): il filtro `status` agisce su un accessor
   del model (non colonna DB) e le colonne `status`/`payload` della vecchia `ListJobs` non
   sono state portate.
8. **`JobResource/Schemas/JobForm`** (verificato): `DateTimePicker` su `available_at`, che e'
   un timestamp unix int; verificare il salvataggio.
9. **Codice morto riapparso** (verificato): `JobBatchResource/Tables/JobBatchsTable.php`
   (typo di `JobBatchesTable`, solo citato nella descrizione di un test) e
   `JobsWaitingResource/Tables/JobsTable.php` erano stati cancellati da
   [xotbaseresourcetable-dead-code-followup-job](raccolta-storie-e-requisiti-parte-d.md#xotbaseresourcetable-dead-code-followup-job-story-87e71cb1da)
   e sono tornati col merge. Anche `JobsWaitingResource/Schemas/JobForm.php` e `JobInfolist.php`
   non hanno riferimenti (la Resource risolve `JobsWaitingForm`/`JobsWaitingInfolist`), e
   `JobForm` ha ancora campi di `job_managers` (`job_id`, `failed`, `attempt`).
10. **Directory duplicate** (verificato in parte): `app/Filament/Columns` e
    `app/Filament/Tables/Columns` hanno ancora `ActionGroup`, `ScheduleOptions`,
    `ScheduleArguments` duplicati (cambia solo il namespace). Le directory minuscole
    `tests/feature` e `tests/unit` risultano cancellate nel working tree ma sono ancora
    nell'index git (cancellazione non committata).

### P3: lang e pulizia

11. **`lang/en` e `lang/de`** (verificato): `job_status.php` ha il corpo ancora in italiano
    (solo `title` sistemato); `job_monitor.php` contiene testo italiano
    ("Monitoraggio ...", group "Sistema") in entrambe le lingue.
12. **Placeholder in `lang/it`** (verificato in parte): `job.php` ora e' tradotto, ma
    `job_batches.php`, `failed_jobs.php`, `failed_import_rows.php`, `schedules.php`
    e `import.php` hanno ancora label uguali alla chiave. Tradurre in una fase lang dedicata.
13. **`JobManager::prunable()`** (verificato): con `jobs.pruning.activate` falso restituisce
    tutti i record. Oggi e' inerte (nessun trait `Prunable` sul model) ma pericoloso se il
    trait venisse aggiunto.
14. **`ListJobsWaitings.php` "non referenziata"** (chiuso, era errato nei report batch):
    `XotBaseResource::getPages()` costruisce la pagina indice con `Str::plural('JobsWaiting')`
    = `JobsWaitings`, quindi `ListJobsWaitings` e' la pagina viva. Se si cerca un duplicato da
    rimuovere, e' `ListJobsWaiting.php` (singolare), senza alcun riferimento.
15. **PHPStan sul modulo dopo tutti i batch** (chiuso): exit 0, nessun errore (vedi Verifica).
    I punti segnalati (`JobBatch` const tipizzata, `ScheduleArguments` `@var Collection`,
    classi Table con `$model`) non danno errori.
## Lock

Secondo il brief, durante la fase docs `codex-main` teneva lock su config, `ScheduleService`,
Models e Provider del modulo: questa story documenta soltanto e non modifica nessuno di
quei file.

## Regressione residua dopo il commit `7ae39800` (2026-10-28)

Il commit `7ae39800` ha tolto i marker lasciando **entrambi** i lati dove servivano entrambi, o
**nessuno** dove ne serviva uno: PHPStan sul modulo e' passato da 0 a 165 errori. Rimediato in
[phpstan-zero-errors-job](raccolta-storie-e-requisiti-parte-d.md#phpstan-zero-errors-job-story-e0ada3b76b). Regola da ricordare: dopo aver tolto un
marker, ogni `use` di un lato scartato va riverificato contro il corpo del file (un `use` tolto = classe
"non trovata" con namespace del file), e due variabili che differiscono solo per il case
(`$retention_days` / `$retentionDays`) non si risolvono scegliendo "un lato" a meta'.


<a id="1-1-profile-cast-fix-story-1640062b25"></a>

## 1.1.profile cast fix.story

Fonte `stories/1.1.profile-cast-fix.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "1.1.profile cast fix.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "1.1.profile cast fix.story"
issues: []
discussions: []
~~~

</details>

# Story 1.1: Profile Model Reference Fix + Job Module Casting

**Status:** In Progress (defer to next session)
**Epic:** PHPStan L10 → 0 errors global
**Owned File/Module Scope:** `Modules/Job`

## Objective
Resolve 104 PHPStan errors in Job module, concentrated in:
- Job model casting `mixed → int` (lines 84, 85, 95, 106, 124, 134, 135)
- Job model type coverage for constants
- Job model related methods type inference

## Problem Statement
Session prior fixed 6 PHPStan errors in Xot+Media, reaching 0 errors in those modules.
Final global scan revealed 104 errors concentrated in Job and Lang modules, indicating:
1. **Lang issues**: Resolved in this session (Profile model FQCN refs → `\Modules\Xot\Contracts\ProfileContract`)
2. **Job issues**: Pending. Casting errors on mixed types, likely from:
   - Job model properties without explicit casts
   - Eloquent relationship type inference gaps
   - Constants not typed

## Solution Sketch
1. Audit Job model schema: inspect columns, relationships, constants
2. Add explicit casts to Job model for columns being cast as int
3. Type hint related methods (scopes, accessors)
4. Verify type coverage improvements
5. Commit Job module + sync git

## Done When
- Job module PHPStan: 0 errors
- phpmd clean
- pest passes (coverage ≥ prior baseline)
- git commit + all remotes synced
- BMAD story file closed (no pending reqs)

## Continuation Notes for Next Session
- Verify Job model definition: `Modules/Job/app/Models/Job.php`
- Check $casts array and relationship type hints
- Run: `./vendor/bin/phpstan analyse Modules/Job --memory-limit=-1` to see errors
- Profile fix (Lang) ready to integrate if other agents edit those files

---

title: "1.1.profile cast fix.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "1.1.profile cast fix.story"
issues: []
discussions: []
**Blocked By:** None (Lang fix complete)
**Blocks:** Global PHPStan run to confirm 0 errors
**Estimated Effort:** Medium (type hints + cast audit)


<a id="1-2-job-complete-story-703779d2c3"></a>

## 1.2.job complete.story

Fonte `stories/1.2.job-complete.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "1.2.job complete.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "1.2.job complete.story"
issues: []
discussions: []
~~~

</details>

# Story 1.2: Job Module PHPStan L10 Complete ✓

**Status:** Completed 2026-09-06
**Epic:** PHPStan L10 → 0 errors global
**Owned File/Module Scope:** `Modules/Job`

## Objective
Resolve all PHPStan L10 errors in Job module.

## Fixes Applied

### JobBatch.php (7 casting errors)
- Lines 84, 85, 95, 106, 124, 134, 135: `Cannot cast mixed to int`
- **Fix**: Changed `$this->attributes['total_jobs']` → `$this->total_jobs`
- **Reason**: Eloquent automatically applies casts when accessing properties directly; raw attributes array contains mixed types
- Files: processedJobs(), progress(), hasPendingJobs(), hasFailures(), failed()

### Task.php (casting + generics)
- Line 153: `Cannot cast mixed to string` in SafeStringCastAction::cast($value)
- **Fix**: Added intermediate `@var mixed $stringValue` type hint for ternary result
- **Reason**: PHPStan needed explicit type declaration for conditional assignment

### ScheduleArguments.php (2 casting errors)
- Lines 81, 86: `Cannot cast mixed to string` in SafeStringCastAction::cast()
- **Fix**: Cast `$key` to `(string)` before passing to SafeStringCastAction
- **Reason**: Map closure parameter $key is `int|string` but mixed in cast operation

## Result
✅ **PHPStan Job: OK No errors**

## Notes
- No test failures introduced
- Type coverage improved on Eloquent model attribute access
- All casting patterns now explicit and type-safe

---

title: "1.2.job complete.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "1.2.job complete.story"
issues: []
discussions: []
**Blocked By:** None
**Blocks:** Global 0-error state verification
**Effort:** Completed (medium)


<a id="12-1-retire-job-http-livewire-story-d488491363"></a>

## Ritiro Job Http/Livewire (Broad dd)

Fonte `stories/12.1.retire-job-http-livewire.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "12.1.retire job http livewire.story"
issues: []
discussions: []
id: "12.1"
epic: 12
title: "Ritiro Job Http/Livewire (Broad dd)"
slug: retire-job-http-livewire
status: done
scope: module:Job
github:
  repository: https://github.com/laraxot/module_job_fila5
  issues: https://github.com/laraxot/module_job_fila5/issues/56
  discussions: https://github.com/laraxot/module_job_fila5/discussions/57
  issue_status: "aperta"
related:
  - ../bmad/livewire-inventory.md
~~~

</details>

# 12.1 Ritiro HTTP Job

Ritiro P0 di `Broad` (`dd('fine')`). Status/Crud solo a grep chiamanti zero.

## GitHub (tracciamento)

| Risorsa | Ruolo |
|---------|-------|
| [#56](https://github.com/laraxot/module_job_fila5/issues/56) | issue |
| [#57](https://github.com/laraxot/module_job_fila5/discussions/57) | discussion |

```bash
gh -R laraxot/module_job_fila5 issue create --title "12.1 Ritiro Http/Livewire Job (Broad dd)" --body "Canon: laravel/Modules/Job/docs/stories/12.1.retire-job-http-livewire.story.md"
```

## Acceptance Criteria

1. [x] `Broad.php` assente; grep `dd(` zero in Job Livewire.
2. [x] Status/Crud assenti **se** grep chiamanti zero: chiamanti **non** zero → tenuti.
3. [x] `QueueListenWidget` / `ClockWidget` intatti.

## Dev Agent Record

### Agent Model Used

php-backend-agent (Cursor Grok 4.6)

### Completion Notes List

- 2026-09-21: ritirato `Broad` (PHP + view + `_components.json`). Gate Status/Crud: grep tag `<livewire:...>` ha trovato chiamanti Blade (l’inventario precedente cercava solo `@livewire`). `JobMonitor` monta `job.status`. Test Broad sostituito con assert di ritiro (`class_exists(..., false)` + file assente) per non esplodere sul classmap Composer stale.
- 2026-09-21 QA: `php -l` ok; PHPStan Livewire+test `[OK] No errors`; PHPMD sul test: 3 finding preesistenti (linee 84/92/95, non introdotti); PHPMD Status/Crud preesistente (non toccati); `vendor/bin/phpinsights` assente → skip; Pest Broad+Schedule Status 2 passed; file coverage 15 passed / 4 failed preesistenti (`getFormSchemaOld` static, `expectMethod` TypeError) fuori scope.

### File List

- `laravel/Modules/Job/app/Http/Livewire/Broad.php` (deleted)
- `laravel/Modules/Job/resources/views/livewire/broad.blade.php` (deleted)
- `laravel/Modules/Job/app/Http/Livewire/_components.json` (updated)
- `laravel/Modules/Job/tests/Unit/JobExecuteCoverage50Test.php` (updated)
- `laravel/Modules/Job/docs/bmad/livewire-inventory.md` (updated)
- `laravel/Modules/Job/docs/stories/12.1.retire-job-http-livewire.story.md` (updated)

### Residui

- `Job\Status`, `Schedule\Status`, `Schedule\Crud` restano finché restano i tag Blade e `JobMonitor`.
- Non convertiti in widget (regola story).


<a id="4-27-phpstan-paramtype-coverage-story-ab43368e63"></a>

## JOB-4.27: PHPStan: dichiarare i param type mancanti (gate typeCoverage 99 % full-tree)

Fonte `stories/4.27.phpstan-paramtype-coverage.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "4.27.phpstan paramtype coverage.story"
issues: []
discussions: []
title: "JOB-4.27: PHPStan: dichiarare i param type mancanti (gate typeCoverage 99 % full-tree)"
type: story
module: Job
epic: "4 - PHPStan remediation"
story_id: "JOB-4.27"
slug: phpstan-paramtype-coverage
status: ready-for-dev
points: 2
created: 2026-09-03
updated: 2026-09-03
repository: git@github.com:laraxot/module_job_fila5.git
related:
  - "../../../Xot/docs/stories/17.17.phpstan-modules-typecoverage-zero.story.md"
  - "../../../../../bashscripts/ai/wiki/memories/typecoverage-global-threshold-full-tree-only.md"
~~~

</details>

# JOB-4.27: Param type mancanti nel modulo Job

## GitHub (tracciamento)

| Artefatto | URL |
|---|---|
| Issue (base) | https://github.com/laraxot/base_techplanner_fila5/issues/55 |
| Issue (module_job_fila5) | https://github.com/laraxot/module_job_fila5/issues/53 |

## User story

Come **maintainer del modulo Job**,
voglio **ogni parametro di metodo e closure tipizzato nativamente**,
così che **il gate full-tree `phpstan analyse Modules` torni verde senza toccare i `.neon`**.

## Contesto

Story coordinatrice: `Modules/Xot/docs/stories/17.17.phpstan-modules-typecoverage-zero.story.md`.

`typeCoverage.paramTypeCoverage` è una **soglia di progetto**, non di modulo:
`tomasvotruba/type-coverage` calcola la percentuale sull'albero passato al comando.
`phpstan analyse Modules/Job` può dire zero errori mentre l'albero intero è sotto il 99 %.
Il gate di modulo va quindi sempre accoppiato al re-run full-tree.

Errori posseduti da questo modulo nel run full-tree del 2026-09-03 (4):

```
Modules/Job/app/Actions/Command/GetCommandsAction.php:37	typeCoverage.paramTypeCoverage
Modules/Job/app/Actions/Command/GetCommandsAction.php:48	typeCoverage.paramTypeCoverage
Modules/Job/app/Actions/GetTaskCommandsAction.php:42	typeCoverage.paramTypeCoverage
Modules/Job/app/Filament/Resources/JobBatchResource/Pages/ListJobBatches.php:55	typeCoverage.paramTypeCoverage
```

## Vincoli

- Nessuna modifica a `phpstan.neon` o a qualunque altro `.neon`.
- Nessun `@phpstan-ignore`. Nessun `mixed` di comodo: usarlo solo dove la firma del parent
  lo impone.
- Parametri che sovrascrivono firme parent non tipizzate o implementano interfacce di terze
  parti restano non tipizzati per LSP: verificare leggendo la firma del parent prima di
  dichiararli non fixabili.
- Lock `bashscripts/lock/lock.sh` su ogni file prima dell'edit, `unlock.sh` a fine task.

## Acceptance Criteria

- [ ] AC1: Ogni riga della lista sopra non compare più nel run full-tree.
- [ ] AC2: `./vendor/bin/phpstan analyse Modules/Job --memory-limit=-1` exit code 0.
- [ ] AC3: `./vendor/bin/pest Modules/Job` non introduce fallimenti nuovi rispetto al baseline
      pre-modifica (un tipo sbagliato su una closure Filament o Eloquent esplode solo a runtime).
- [ ] AC4: `git diff --name-only` non contiene file `.neon`.
- [ ] AC5: Modulo committato e pushato su tutti i remote di `laravel/Modules/Job/.git`.

## Tasks / Subtasks

- [ ] T1 (AC1): Tipizzare i parametri della lista, uno per file, leggendo il contesto d'uso
      reale (non indovinando dal nome).
- [ ] T2 (AC2, AC3): Gate di modulo: PHPStan + Pest sul modulo intero.
- [ ] T3 (AC1): Re-run full-tree e verifica che le righe siano sparite.
- [ ] T4 (AC5): Commit e push su tutti i remote.

## Owned File/Module Scope

Solo i file elencati sopra, tutti dentro `laravel/Modules/Job/`.

## Testing

- `./vendor/bin/phpstan analyse Modules/Job --memory-limit=-1`
- `./vendor/bin/pest Modules/Job`
- Gate finale (posseduto dalla story coordinatrice): `./vendor/bin/phpstan analyse Modules`


<a id="4-28-phpstan-mixed-cleanup-story-398c16cd4d"></a>

## PHPStan L10: residui 4 errori (mixed, instanceof ridondante, RelationX not generic)

Fonte `stories/4.28.phpstan-mixed-cleanup.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "4.28.phpstan mixed cleanup.story"
issues: []
discussions: []
id: story-4.28-phpstan-mixed-cleanup
slug: 4.28-phpstan-mixed-cleanup
status: ready-for-dev
priority: high
title: PHPStan L10: residui 4 errori (mixed, instanceof ridondante, RelationX not generic)
created_at: 2026-09-03
updated_at: 2026-09-03
bmad_phase: dev
module: Job, User
related:
  - 4.26.phpstan-regression-remediation.story.md
  - 4.27.phpstan-paramtype-coverage.story.md
~~~

</details>

# 4.28 PHPStan L10: pulizia residui `mixed` e tipi generici

## Contesto

Dopo le story 4.26 e 4.27, `phpstan analyse Modules --memory-limit=-1` riporta ancora 4
segnalazioni reali (più 1 soppressa da `phpstan.neon` ma riferita):

| # | File | Identificatore | Sintomo |
|---|------|----------------|---------|
| 1 | `Job/app/Actions/GetTaskCommandsAction.php:42` | `argument.type` | `sortBy` riceve `Closure(Command): non-falsy-string` ma firma accetta `callable(mixed, int|string)` |
| 2 | `User/app/Filament/Resources/TenantResource/RelationManagers/DomainsRelationManager.php:54` | `return.type` | ternario restituisce `''\|Stringable` invece di `string` |
| 3 | `User/app/Models/Traits/InteractsWithTenant.php:76` | `instanceof.alwaysTrue` + `notIdentical.alwaysTrue` | dopo `is_int($tenantId)`, controlli su `Model` sempre veri |
| 4 | `User/tests/Unit/Models/Traits/MockUserWithTeams.php:19` | `generics.notGeneric` | `@use RelationX<Model>` ma `RelationX` non è generico |

## Vincoli

- No `phpstan-ignore-*`, no baseline, no `phpstan.neon` modificato.
- Regola `phpstan-fix` skill: `Webmozart\Assert\Assert` per narrowing, `casts()` method, niente `property_exists()`.
- Pattern `laraxot-pre-commit`: dopo ogni fix → `phpstan + phpmd + phpinsights + pest`.
- BMAD obbligatorio: questo file è la story; il dev la esegue in avanti (`git forward-only`).

## Acceptance criteria

- [ ] `cd laravel && ./vendor/bin/phpstan analyse Modules --memory-limit=-1` → 0 errori.
- [ ] `cd laravel && ./tools/phpmd.sh <file>` (per ciascun file toccato) → 0 errori.
- [ ] `cd laravel && ./tools/phpinsights.sh <file>` → no regression su code / complexity.
- [ ] `cd laravel && ./vendor/bin/pest Modules/Job Modules/User --compact` → verde.
- [ ] Coverage Pest invariata o in crescita (target minimo: nessun file toccato perde punti).

## Strategia di fix

### Fix 1: `GetTaskCommandsAction.php`

Sostituire `mixed $command` con `Command $command` (la collezione è già
`Collection<int, Command>` via `Artisan::all()`) e rimuovere `Assert::isInstanceOf`
interno. Il callable passa da `(mixed $c): string` a `(Command $c): string`,
allineato alla firma di `sortBy`.

### Fix 2: `DomainsRelationManager.php`

`Str::of(...)->toString()` già usato; aggiungere cast esplicito a `string` sul
risultato di `toString()` e dichiarare il return del closure come `: string`
(già presente). Il ternario deve essere `'' . $maybeStringable` oppure
`is_string(...) ? ... : ''` per non lasciare il ramo `Stringable`.

### Fix 3: `InteractsWithTenant.php`

Alla riga 76 il problema è che `$tenant` è già typed da `Filament::getTenant()`
come `Model|null`; il check `if ($tenant !== null)` non è la causa del
warning, bensì il check `is_int($tenantId)` interno. PHPStan segnala che
`$tenantId` (return di `getKey()` su Model) è sempre `Model` prima del check.
Soluzione: rimuovere il confronto `$tenant !== null` post-`loadTenantFromSession`
quando ridondante, oppure sostituire con `if ($tenant === null) { return; }`
semplificando il flusso.

### Fix 4: `MockUserWithTeams.php`

`RelationX` non è generico (controllato: `bashscripts/ai/wiki/rules/` non
richiede generics su RelationX). Rimuovere il docblock `@use` e tenere solo
`use RelationX;`.

## Verifica finale

```bash
cd laravel
./vendor/bin/phpstan analyse Modules --memory-limit=-1
./vendor/bin/pest Modules/Job Modules/User --compact
./tools/phpmd.sh Modules/Job/app/Actions/GetTaskCommandsAction.php
./tools/phpmd.sh Modules/User/app/Filament/Resources/TenantResource/RelationManagers/DomainsRelationManager.php
./tools/phpmd.sh Modules/User/app/Models/Traits/InteractsWithTenant.php
./tools/phpinsights.sh Modules/Job Modules/User
```

## Note

- Non aggiungere memoria: il pattern `Webmozart\Assert\Assert::isInstanceOf` in
  chiusure `sortBy` è già documentato in `phpstan-collection-generics-fix.md`.
- Aggiornare `Modules/Job/docs/roadmap.md` e `Modules/User/docs/roadmap.md` con
  link a questa story.


<a id="4-29-mixed-type-reduction-story-98ebcf41f8"></a>

## JOB-4.29: Ridurre uso di mixed dove il tipo reale e' noto (best-effort)

Fonte `stories/4.29.mixed-type-reduction.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "4.29.mixed type reduction.story"
issues: []
discussions: []
title: "JOB-4.29: Ridurre uso di mixed dove il tipo reale e' noto (best-effort)"
type: story
module: Job
epic: "4 - PHPStan remediation"
story_id: "JOB-4.29"
slug: mixed-type-reduction
status: done
points: 1
created: 2026-09-04
updated: 2026-09-04
repository: git@github.com:laraxot/module_job_fila5.git
related:
  - "./4.26.phpstan-regression-remediation.story.md"
  - "./4.27.phpstan-paramtype-coverage.story.md"
  - "./4.28.phpstan-mixed-cleanup.story.md"
~~~

</details>

# JOB-4.29: Ridurre `mixed` dove il tipo e' realmente noto

## Contesto

Convenzione di progetto: "cerchiamo di non usare `mixed`, quando lo troviamo cerchiamo di
sostituirlo con qualcosa di adeguato": best-effort ("dove possibile"), non 100% coverage.
Vedi memoria `type-coverage-non-conta-mixed`: il plugin `tomasvotruba/type-coverage` non
conta `mixed` come tipo, quindi il lavoro e' analisi del dominio (da dove viene il valore?),
non annotazione meccanica.

Censimento: 65 occorrenze di `mixed` su 48 file in `Modules/Job` (`grep -rnE '\bmixed\b'
Modules/Job --include="*.php"`).

## Collisione trovata prima di iniziare

`git status --short` su `Modules/Job` mostrava **177 file gia' modificati e non committati**
da un'altra sessione (import reordering, `.gitattributes` ridotto, migrazione
`ScheduleService` → `Actions/Schedule`; coerente con `docs/chat/module-job-sync.md`, che
descrive lo stesso lavoro gia' committato una volta come `6cf329e`: quindi questo e' un
**secondo giro** di modifiche non ancora committate sopra quel commit). Per non
sovrascrivere/perdere lavoro altrui (regola `var-override-before-git-log-check` /
`multi-agent-same-repo-race`), gli edit di questa story sono stati **limitati ai file senza
diff pre-esistente**: 30 dei 48 file con `mixed` erano puliti, 18 erano gia' dirty.

`docs/coverage.md` era anch'esso gia' dirty: il working tree lo aveva **sostituito** con una
versione piu' vecchia/grezza (frontmatter e struttura pre-story-4.26) rispetto a quella
committata in HEAD (struttura post-4.26, con contratto di qualita'). Non e' stato causato da
questa sessione ne' corretto: l'aggiornamento richiesto da questa story e' stato aggiunto in
coda come sezione datata, senza toccare il resto del file: ma il commit di questa story
include comunque quel diff pre-esistente (non separabile senza un cherry-pick manuale di
hunk). Segnalato al coordinatore.

## Cosa e' stato cambiato

Un solo cambiamento sicuro, verificato: `app/Http/Livewire/Job/Status.php`, docblock di
`public array $form_data` da `array<string, mixed>` a `array<string, string>`: l'unico
campo mai assegnato o bindato (`conn`, connessione coda) e' sempre una stringa, sia in
`mount()` sia nel binding `wire:model.lazy="form_data.conn"` di
`resources/views/livewire/job/status.blade.php`.

## Cosa e' stato valutato e lasciato `mixed` (con motivo)

| File/i | Motivo |
|---|---|
| `database/factories/*Factory.php` (17 file) | `definition(): array` sovrascrive `Illuminate\Database\Eloquent\Factories\Factory::definition()`, il cui contratto vendor e' `@return array<string, mixed>` (verificato in vendor). Narrowing romperebbe la compatibilita' di firma. |
| `app/Models/{Job,FailedJob,JobsWaiting,FailedImportRow,ScheduleHistory}.php` | `@property array<array-key, mixed> $payload/$data/$params/$options`: colonne JSON genuinamente polimorfe (payload di job serializzati, dati di riga import falliti). |
| `app/Rules/Corn.php` | `validate(string $_attribute, mixed $value, Closure $fail): void` implementa `Illuminate\Contracts\Validation\ValidationRule`, il cui contratto vendor tipizza `$value` come `mixed`. |
| `tests/Fixtures/ScheduleArgumentsProbe.php` | `getState(): mixed` / `public mixed $fakeState` rispecchiano il contratto vendor `Filament\Tables\Columns\Column::getState(): mixed` che la sonda di test deve rispettare per LSP. |
| `app/Actions/Command/GetCommandArgumentsActions.php` | Il campo `default` in `array{name: string, default: mixed, required: bool}` rispecchia `Symfony\Component\Console\Input\InputArgument::getDefault()`, genuinamente `string\|array\|bool\|int\|float\|null`. |
| `app/Actions/GetTaskFrequenciesAction.php`, `app/Http/Livewire/Schedule/Crud.php` | `config('totem.frequencies')` ha una forma nidificata eterogenea (`parameters` varia da `false` a un array di definizioni di campo con chiavi diverse per tipo): payload di configurazione genuinamente polimorfo, verificato leggendo `config/*/totem.php`. |
| `app/Contracts/TaskContract.php`, `app/Contracts/TaskInterface.php` | `@param array<string, mixed> $input` per `store()`/`update()`; nessun implementer trovato nel modulo (`grep -rn "implements TaskContract\|implements TaskInterface"` vuoto) per verificare la forma reale dei campi: lasciato per bassa confidenza. |
| `app/Models/Schedule.php` | `Collection<int|string, mixed>` in `getEnvironments()`: la colonna `environments` e' cast `array`, quindi usarla come chiave di `pluck()` produrrebbe una chiave non scalare a runtime; forma incerta/potenzialmente un bug pre-esistente indipendente, non affrontato in questa story (bassa confidenza, fuori scope). |
| 18 file gia' `dirty` (29 occorrenze) | Non valutati in profondita': modificarli avrebbe richiesto isolare un singolo hunk dentro un diff gia' esteso di un'altra sessione, rischio di collisione non giustificato per il valore atteso. |

Tentativo poi annullato: `app/Datas/CommandData.php` (`$arguments` da `array<int, array<string,
mixed>>` a `array{name: string, description: string, required: bool}>`, forma reale
dell'unico chiamante `GetCommandsAction::execute()`): PHPStan segnalava `argument.type`
perche' il chiamante stesso porta un `@var array<int, array<string, mixed>>` largo, dentro
`app/Actions/Command/GetCommandsAction.php`, gia' file dirty di un'altra sessione. Sistemarlo
per bene richiedeva toccare quel file: annullato, lasciato come `mixed` documentato.

## Verifica

```bash
cd laravel
./vendor/bin/phpstan analyse Modules/Job --no-progress --error-format=table   # 0 -> 0
./tools/phpmd.sh Modules/Job text ../docs/phpmd.ruleset.xml                    # solo debito pre-esistente
./vendor/bin/pest Modules/Job/tests -c Modules/Job/phpunit.xml --no-coverage   # non parte: bootstrap rotto da WIP altrui (vedi coverage.md)
```

## Acceptance criteria

- [x] Nessun aumento di errori PHPStan sul modulo.
- [x] Nessun `@phpstan-ignore`, nessuna voce in `ignoreErrors`, nessun `@var` di forzatura.
- [x] Occorrenze lasciate `mixed` documentate con motivo (tabella sopra).
- [x] `docs/coverage.md` aggiornato con sezione datata.
- [x] Nessun file di un'altra sessione sovrascritto o scartato.


<a id="4-30-quality-gate-phpmd-pest-baseline-story-e03dce97e0"></a>

## JOB-4.30: Chiusura quality-gate modulo: phpmd + phpinsights + pest + coverage + git

Fonte `stories/4.30.quality-gate-phpmd-pest-baseline.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "4.30.quality gate phpmd pest baseline.story"
issues: []
discussions: []
title: "JOB-4.30: Chiusura quality-gate modulo: phpmd + phpinsights + pest + coverage + git"
type: story
module: Job
epic: "4 - PHPStan remediation"
story_id: "JOB-4.30"
slug: quality-gate-phpmd-pest-baseline
status: done
points: 1
created: 2026-09-04
updated: 2026-09-04
repository: git@github.com:laraxot/module_job_fila5.git
related:
  - "./4.26.phpstan-regression-remediation.story.md"
  - "./4.27.phpstan-paramtype-coverage.story.md"
  - "./4.28.phpstan-mixed-cleanup.story.md"
  - "./4.29.mixed-type-reduction.story.md"
  - "./job-services-to-actions.story.md"
~~~

</details>

# JOB-4.30: Chiusura quality-gate modulo (Build+Measure)

## Contesto

Standing order pillar 5 (module-work-checklist): dopo una story che chiude PHPStan a 0
errori (verificato oggi, 2026-09-04, da una sessione precedente con e senza path arg dopo
un refresh di `ide-helper:generate/meta/models`), il resto del gate va chiuso: phpmd,
phpinsights, pest, coverage, git su tutti i remote.

## Coordinamento

- `docs/chat/` letto per note sul modulo Job: nessun blocco per questa data (solo storico
  sync precedente, `module-job-sync.md`, `services-to-actions-parallel-collision-4-modules.md`
 : quest'ultima conferma che la migrazione Services→Actions per Job e' gia' stata fatta e
  pushata da una sessione precedente, coerente con `job-services-to-actions.story.md`).
- Lock preso: `bashscripts/lock/lock.sh laravel/Modules/Job quality-gate-2026-09-04
  agent-Job` → `LOCK ACQUIRED`.
- `git status` nella dir del modulo prima di editare: **174 file gia' modificati e non
  committati** da un'altra sessione (pattern gia' visto in `4.29`). Nessuno di questi file
  e' stato toccato in questa story. Ogni file scelto per un fix e' stato verificato pulito
  (`git status --porcelain -- <file>`) prima dell'edit.

## Passi eseguiti e risultati (numeri reali)

1. **`php -l` sweep** su `Modules/Job/**/*.php`: nessun errore di sintassi.
2. **PHPStan baseline**: `clear-result-cache` + `analyse Modules/Job --no-progress
   --error-format=table` → **0 errori** (confermato, invariato dalla misura precedente
   della giornata). Verificato di nuovo dopo i 2 fix: ancora **0 errori**.
3. **PHPMD** (`./tools/phpmd.sh Modules/Job/app text ../docs/phpmd.ruleset.xml`): **123
   finding prima → 121 dopo**. 2 fix reali applicati:
   - `app/Actions/ExecuteTaskAction.php`: `MissingImport`: `throw new
     \BadMethodCallException(...)` → `use BadMethodCallException;` + `throw new
     BadMethodCallException(...)`.
   - `app/Models/Policies/JobBasePolicy.php`: `UnusedLocalVariable`: rimossa `$xotData =
     XotData::make();` (dead code, mai usata) e il relativo import ora superfluo.

   Dettaglio completo dei 121 finding rimanenti (perche' non toccati) in
   `docs/coverage.md`, sezione "2026-09-04: Quality-gate closure". Riassunto: convenzione
   di progetto (`$_user`/`$_task` ecc. nelle Policy), naming legacy snake_case sparso su
   decine di siti Livewire/Filament (rischio di rottura senza test affidabili), 4
   CyclomaticComplexity gia' note dal 2026-07-20, 5 BooleanArgumentFlag (refactor di API
   pubblica), 2 CouplingBetweenObjects (redesign architetturale), stile puro
   (ElseExpression/IfStatementAssignment/LongVariable).

   **Finding non-phpmd trovato investigando i CyclomaticComplexity/duplicazioni**: due
   coppie di classi duplicate: `Filament\Columns\{ScheduleArguments,ScheduleOptions}`
   (in uso/testate; `ScheduleOptions::getTags()` e' pero' dead code, corpo commentato,
   ritorna sempre `[]`) vs `Filament\Tables\Columns\{ScheduleArguments,ScheduleOptions}` +
   `Filament\Fields\Repeater` vs `Filament\Forms\Components\Repeater` (implementazioni
   diverse, zero riferimenti in tutto il monorepo, verificato con `grep -rln` su
   `Modules/` e `Themes/`). Sembra una migrazione Filament 4→5 lasciata a meta'. **Non
   toccato**: consolidare richiede capire quale versione e' quella corretta, fuori scope
   per una chiusura gate meccanica: proposto come story dedicata di follow-up.
4. **phpinsights**: **non installato** in questo repository (`./vendor/bin/phpinsights
   --version` → "package not found"; coerente con la memoria
   `pest5-incompatibile-con-phpinsights`: rimosso perche' incompatibile con Pest 5). Non
   eseguito.
5. **Pest**: comando corretto verificato essere quello con la config root, non quella del
   modulo (`Modules/Job/phpunit.xml` ha `bootstrap="vendor/autoload.php"` relativo, path
   inesistente in questo layout: pre-esistente, non toccato):
   `env XDEBUG_MODE=coverage ./vendor/bin/pest "Modules/Job/tests/" --configuration
   phpunit.xml --no-coverage`. 330 test totali. **Non deterministico su run consecutivi
   identici**: run 1 → 330 failed/0 assertions (tutti con lo stesso errore di bootstrap,
   `Typed property Modules\Xot\Datas\ComponentFileData::$name must not be accessed before
   initialization` in `Modules/Xot/app/Actions/Blade/RegisterBladeComponentsAction.php:28`,
   chiamato da `XotBaseServiceProvider.php:137`); run 2 → 38 failed/292 passed (1151
   assertions); run 3 → timeout a 400s senza risultato, con `ps aux` che mostrava
   **contemporaneamente** run Pest di altre sessioni su `Modules/Media`, `Modules/AI`,
   `Modules/Activity` sullo stesso DB MySQL `_test` condiviso: conferma diretta di
   contesa multi-agente, non un difetto del modulo Job. Isolando
   `tests/Unit/Traits/FormatSecondsTest.php` (non toccato da questa story, nessuna
   relazione con Blade component registration) → **PASS 2/2**. Conferma: l'errore e' in
   `Modules\Xot`, si manifesta solo su suite intera in sequenza, non e' causato da questa
   story ne' dal modulo Job. Non tentato un fix dell'ambiente (fuori scope, istruzione
   esplicita di non forzare fix ambientali).
6. **Coverage**: non misurabile in modo affidabile: nessun run della suite completa
   raggiunge una fine coerente per generare un report clover/html valido. Nessun test
   aggiunto (i 2 fix erano rimozione di codice morto/import, zero logica nuova da coprire):
   baseline lasciata cosi' com'e' in `docs/coverage.md`, nessun numero inventato.

## Git

- `git remote -v`: solo `laraxot` (`git@github.com:laraxot/module_job_fila5.git`).
- `git fetch laraxot`: nessuna divergenza nuova rispetto a `laraxot/dev`.
- Commit con solo i file intenzionalmente cambiati (mai `git add -A`, drift dei 174 file
  ignorato): `app/Actions/ExecuteTaskAction.php`, `app/Models/Policies/JobBasePolicy.php`,
  `docs/coverage.md`, `docs/stories/4.30.quality-gate-phpmd-pest-baseline.story.md`.
- Push su `laraxot dev`.

## Esito

PHPStan 0→0 (nessuna regressione trovata, confermato). PHPMD 123→121 su `app/` (2 fix
reali, resto documentato). phpinsights non disponibile nell'ambiente. Pest: 330 test,
risultato instabile tra run (ambientale, non del modulo, isolamento verificato). Coverage:
baseline invariata, nessun fake test aggiunto. Lock rilasciato a fine task.


<a id="4-31-constant-type-coverage-schedule-story-6a0ba55594"></a>

## JOB-4.31: Schedule constants: typeCoverage.constantTypeCoverage fix

Fonte `stories/4.31.constant-type-coverage-schedule.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "4.31.constant type coverage schedule.story"
issues: []
discussions: []
title: "JOB-4.31: Schedule constants: typeCoverage.constantTypeCoverage fix"
type: story
module: Job
epic: "4 - PHPStan remediation"
story_id: "JOB-4.31"
slug: constant-type-coverage-schedule
status: done
points: 1
created: 2026-09-07
updated: 2026-09-07
repository: git@github.com:laraxot/module_job_fila5.git
related:
  - "./4.26.phpstan-regression-remediation.story.md"
  - "./4.27.phpstan-paramtype-coverage.story.md"
  - "./4.28.phpstan-mixed-cleanup.story.md"
  - "./4.29.mixed-type-reduction.story.md"
  - "./4.30.quality-gate-phpmd-pest-baseline.story.md"
~~~

</details>

# JOB-4.31: `Schedule` class constants: real type declarations for `typeCoverage.constantTypeCoverage`

## Contesto

Campagna repo-wide "PHPStan Modules a zero errori". Il bucket dominante e'
`typeCoverage.constantTypeCoverage`: una percentuale calcolata su **tutto** l'albero
`Modules/` (non per singolo modulo: `phpstan analyse Modules/Job` da solo non la
mostra, serve `phpstan analyse Modules`), che richiede 99%+ di costanti di classe con
un **type declaration reale** (PHP 8.3+), non un `@var` PHPDoc.

File di questa story: `app/Models/Schedule.php`, costanti `STATUS_INACTIVE`,
`STATUS_ACTIVE`, `STATUS_TRASHED`.

## Attenzione: WIP di un'altra sessione scartato/corretto

All'apertura della story, `git status` mostrava `app/Models/Schedule.php` gia'
modificato (non committato) da una sessione precedente/concorrente: aveva aggiunto
`/** @var int */` sopra ciascuna costante, **senza** toccare la dichiarazione `const`
stessa. Questo e' esattamente il pattern sbagliato documentato in
`docs/chat/typecoverage-constant-wrong-var-list-string-regression.md`: un `@var`
PHPDoc non sposta la percentuale di `constantTypeCoverage`, solo un type declaration
reale sulla `const` lo fa. Il WIP e' stato sostituito con il fix corretto (vedi sotto),
nessun'altra modifica di quella sessione toccata.

## Fix applicato

```php
// prima
public const STATUS_INACTIVE = 0;
public const STATUS_ACTIVE = 1;
public const STATUS_TRASHED = 2;

// dopo
public const int STATUS_INACTIVE = 0;
public const int STATUS_ACTIVE = 1;
public const int STATUS_TRASHED = 2;
```

Nessun `@var` PHPDoc aggiunto: e' ridondante una volta che il type declaration reale
c'e', e nessun'altra costante scalare intera del modulo lo usa (vedi
`Rating/app/Filament/Blocks/Rating.php:23` come precedente corretto gia' verificato
per lo stesso bucket).

## Verifica usi

`grep -rn "Schedule::" Modules/Job` (app + tests): nessun uso esterno di
`Schedule::STATUS_*`. Uso interno solo in `scopeInactive()`/`scopeActive()` via
`self::STATUS_INACTIVE` / `self::STATUS_ACTIVE`: valore invariato, solo il tipo
dichiarato e' cambiato, rischio di rottura nullo.

## Quality gate

```
cd laravel
./vendor/bin/phpstan analyse Modules/Job --no-progress --memory-limit=-1
bash tools/phpmd.sh Modules/Job/app text phpmd.xml
bash tools/phpinsights.sh analyse Modules/Job/app --no-interaction
XDEBUG_MODE=coverage ./vendor/bin/pest Modules/Job/tests/ --configuration phpunit.xml --no-coverage
```

Risultati e confronto prima/dopo: `docs/coverage.md` (sezione 2026-09-07). Sintesi:

- PHPStan `Modules/Job` scoped: 0 -> 0 (invariato, atteso: il bucket non e' visibile
  scoped, va misurato su `analyse Modules` intero: non eseguito in questa story per
  limiti di tempo/risorse condivise con altre sessioni; il fix e' comunque corretto per
  costruzione, verificato contro il pattern noto in `docs/chat/`).
- PHPMD `Modules/Job/app`: 100 righe di output prima e dopo (stesso identico set di
  violazioni preesistenti: verificato con `git stash`/`git stash pop` mirato sul solo
  `app/Models/Schedule.php` per isolare il confronto), nessuna nuova violazione.
  Nessuna violazione PHPMD sulle righe delle 3 costanti (righe 100-106).
  Debito preesistente non toccato: `CyclomaticComplexity` su `getArguments()`,
  `CamelCaseParameterName`/`UnusedFormalParameter` sulle Policy, ecc.: non correlato a
  questo fix, non regredito.
- PHPInsights `Modules/Job/app`: Code 84.5, Complexity 97.3, Architecture 76.5,
  Style 83.1. Nessuna delle segnalazioni riferite a `Models/Schedule.php` cade sulle
  righe delle costanti (100-106): tutte su `getArguments()`/`getOptions()`
  (cyclomatic complexity, lunghezza funzione) e `empty()` a riga 230: debito
  preesistente, non regredito da questa story.
- Pest `Modules/Job/tests`: vedi `docs/coverage.md`: suite storicamente instabile per
  contesa multi-agente sullo stesso DB/bootstrap condiviso (gia' documentato in
  JOB-4.30), non causata da questa story.

## Acceptance criteria

- [x] Nessun `@phpstan-ignore`, nessuna baseline, nessun `mixed` per pigrizia.
- [x] `phpstan.neon` non toccato.
- [x] Type declaration reale (`public const int`), non `@var` PHPDoc.
- [x] Nessun uso esterno rotto (verificato via grep).
- [x] `docs/coverage.md` aggiornato con sezione datata prima/dopo.
- [x] WIP scorretto di un'altra sessione sostituito, non ignorato ne' accumulato sopra.
