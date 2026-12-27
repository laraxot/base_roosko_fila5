# contracts-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/contracts/README.md`

---
title: "Contratti del modulo Job"
type: index
module: Job
status: active
tags: [contracts, actions, job]
created: 2026-11-18
updated: 2026-12-23
---

# Contratti del modulo Job

Cosa promettono le Action che costruiscono la riga shell del worker o dichiarano uno stub
di esecuzione task. Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`.

## Contratti

Verificato il 2026-12-08: nessuno dei file di contratto elencati è in `docs/contracts/`. Le voci restano come inventario (sono citate
da `@contract` nel codice); il testo si recupera dalla storia Git del modulo. Template: [_template.md](contracts-01.md).

- `AssertAllowedArtisanCommandAction` (`assert-allowed-artisan-command-action.md`) — rifiuta ogni comando Artisan della UI che non sia identico a una voce dell'allowlist (2 invarianti, 2 dimostrate).
- `BuildQueueWorkerCommandAction` (`build-queue-worker-command-action.md`) — costruisce la riga di shell con cui `worker:check` avvia `queue:work`, con soli interi dalle impostazioni (3 invarianti, 2 dimostrate).
- `ExecuteTaskAction` (`execute-task-action.md`) — segnaposto: dovrebbe eseguire un task schedulato per id, oggi lancia sempre (1 invarianti, 0 dimostrate).
- `DummyAction` (`dummy-action.md`) — segnaposto che stampa «hello»; usato dai pulsanti di prova di JobStatus (1 invarianti, 0 dimostrate).
- `Schedule\ClearScheduleCacheAction` (`clear-schedule-cache-action.md`) — svuota la cache dei task attivi dopo una modifica agli schedule; legacy, chiavi di config assenti (2 invarianti, 0 dimostrate).
- `Schedule\GetActiveSchedulesAction` (`get-active-schedules-action.md`) — elenco dei task schedulati attivi, con cache opzionale (3 invarianti, 0 dimostrate).
- `GetTaskCommandsAction` (`get-task-commands-action.md`) — elenco ordinato dei comandi Artisan registrati (2 invarianti, 0 dimostrate).
- `GetTaskFrequenciesAction` (`get-task-frequencies-action.md`) — restituisce le frequenze di schedulazione da `config('totem.frequencies')` (2 invarianti, 2 dimostrate).
- `GetCommandArgumentsActions` (`get-command-arguments-actions.md`) — elenca gli argomenti di un comando Artisan (nome, default, obbligatorio) (2 invarianti, 1 dimostrate).
- `GetCommandOptionsActions` (`get-command-options-actions.md`) — separa le opzioni di un comando Artisan in con valore e senza valore (2 invarianti, 1 dimostrate).
- `GetCommandsAction` (`get-commands-action.md`) — elenca tutti i comandi Artisan registrati come `CommandData` per il form degli schedule (3 invarianti, 0 dimostrate).
- `GetJobStatusCommandsAction` (`get-job-status-commands-action.md`) — elenco fisso dei comandi di coda per JobStatus (1 invarianti, 0 dimostrate).
- `GetQueueSubcommandsAction` (`get-queue-subcommands-action.md`) — elenco fisso dei sottocomandi `queue:*` per il widget della coda (1 invarianti, 0 dimostrate).
- `GetScheduleStatusCommandsAction` (`get-schedule-status-commands-action.md`) — elenco fisso dei comandi di schedulazione per ScheduleStatus (1 invarianti, 0 dimostrate).

Indici: index (registro operativo: operazione, classe, invarianti, copertura, comando) e INDEX.

## Stato di copertura

Contratti: 14. Invarianti: 26, dimostrate da un test `->group('<ID>')`: 8 (conteggio del 2026-11-26 con `rg "group\(" tests`). Le altre portano «— (non dimostrato)» nella colonna Group.

## Backlog contract

Al 2026-11-26 nessuno: ogni Action in `app/Actions` aveva un contratto (per i file presenti oggi vedi la nota in «Contratti»). Quelle senza chiamanti (i tre elenchi `Console/*`, `GetTask*`, `GetCommandArgumentsActions`, `GetCommandOptionsActions`; i duplicati flat radice sono stati rimossi il 2026-12-23, #1286) sono documentate come tali: candidate a rimozione con decisione del proprietario del modulo.

## Backlog test

Invarianti senza test con group (da scrivere o da annotare quando un test esistente le prova davvero):

- `JOB-WORKER-CMD-INV-3` (build-queue-worker-command-action)
- `JOB-EXEC-INV-1` (execute-task-action)
- `JOB-DUMMY-INV-1` (dummy-action)
- `JOB-SCHEDCACHE-INV-1` (clear-schedule-cache-action)
- `JOB-SCHEDCACHE-INV-2` (clear-schedule-cache-action)
- `JOB-ACTIVESCHED-INV-1` (get-active-schedules-action)
- `JOB-ACTIVESCHED-INV-2` (get-active-schedules-action)
- `JOB-ACTIVESCHED-INV-3` (get-active-schedules-action)
- `JOB-TASKCMD-INV-1` (get-task-commands-action)
- `JOB-TASKCMD-INV-2` (get-task-commands-action)
- `JOB-CMDARGS-INV-1` (get-command-arguments-actions)
- `JOB-CMDOPTS-INV-2` (get-command-options-actions)
- `JOB-CMDLIST-INV-1` (get-commands-action)
- `JOB-CMDLIST-INV-2` (get-commands-action)
- `JOB-CMDLIST-INV-3` (get-commands-action)
- `JOB-JSTATCMD-INV-1` (get-job-status-commands-action)
- `JOB-QSUB-INV-1` (get-queue-subcommands-action)
- `JOB-SSTATCMD-INV-1` (get-schedule-status-commands-action)

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Job** (repository Git `module_job_fila5`, potenzialmente indipendente). I contratti restano accanto alle Action, interfacce o superfici di questo package: root e Xot definiscono lo standard, non copiano le promesse. Per Action che persistono, chiamano servizi o producono side effect servono le sei sezioni Input, Output, Invarianti, Effetti collaterali, Errori, Non fa, e il docblock della classe rimanda al file con `@see` e `@contract`. Ogni ID di invariante è stabile e punta a un `->group('<ID>')` Pest effettivo, oppure è segnato `non dimostrata`; senza classe PHP non si inventano Action o contratti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [standard di authoring Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [ADR del package](decisions-01.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie dei contratti.


---

## Fonte: `docs/contracts/_template.md`

---
type: contract
status: proposed
action: <FQCN>
qmd: "template operazione contratto comportamento job"
---

# <operazione> — contratto comportamentale

Classe o superficie: `<FQCN>`  
Riferimento nel codice: `@contract docs/contracts/<file>.md`

## Input

- <input e validazione>

## Output

- <risultato osservabile>

## Invarianti

| ID | Regola | Verifica |
|---|---|---|
| `JOB-<AREA>-INV-1` | <regola che deve restare vera> | <test o controllo ripetibile> |

Gli ID sono stabili: un test Pest li usa come `group` (`--group=JOB-<AREA>-INV-1`).

## Effetti collaterali

- <scritture, eventi, chiamate esterne o nessuno>

## Errori

- `<eccezione/status>` — <condizione>

## Non fa

- <confine esplicito del contratto>


---

## Fonte: `docs/contracts/index.md`

---
title: "Indice operativo dei contratti — Job"
type: index
module: Job
status: active
updated: 2026-12-24
---

# Indice operativo dei contratti — Job

Registro generato dai contratti presenti in questa cartella (ADR 0012 di Xot). Copertura = invarianti con `->group('<ID>')` in `tests/` del modulo, contate il 2026-11-26. Comandi da `laravel/`; un gruppo = una promessa: `vendor/bin/pest Modules/Job/tests --group=<ID>`.

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| AssertAllowedArtisanCommandAction | [assert-allowed-artisan-command-action](assert-allowed-artisan-command-action.md) | `Modules\Job\Actions\Console\AssertAllowedArtisanCommandAction` | JOB-ARTISAN-INV-1..2 | dimostrate 2/2 | `vendor/bin/pest Modules/Job/tests --group=JOB-ARTISAN-INV-1` |
| BuildQueueWorkerCommandAction | [build-queue-worker-command-action](build-queue-worker-command-action.md) | `Modules\Job\Actions\BuildQueueWorkerCommandAction` | JOB-WORKER-CMD-INV-1..3 | dimostrate 2/3 | `vendor/bin/pest Modules/Job/tests --group=JOB-WORKER-CMD-INV-1` |
| ExecuteTaskAction | [execute-task-action](execute-task-action.md) | `Modules\Job\Actions\ExecuteTaskAction` | JOB-EXEC-INV-1 | dimostrate 0/1 | `vendor/bin/pest Modules/Job/tests --group=JOB-EXEC-INV-1` |
| DummyAction | [dummy-action](dummy-action.md) | `Modules\Job\Actions\DummyAction` | JOB-DUMMY-INV-1 | dimostrate 0/1 | `vendor/bin/pest Modules/Job/tests --group=JOB-DUMMY-INV-1` |
| Schedule\ClearScheduleCacheAction | [clear-schedule-cache-action](clear-schedule-cache-action.md) | `Modules\Job\Actions\Schedule\ClearScheduleCacheAction` | JOB-SCHEDCACHE-INV-1..2 | dimostrate 0/2 | `vendor/bin/pest Modules/Job/tests --group=JOB-SCHEDCACHE-INV-1` |
| Schedule\GetActiveSchedulesAction | [get-active-schedules-action](get-active-schedules-action.md) | `Modules\Job\Actions\Schedule\GetActiveSchedulesAction` | JOB-ACTIVESCHED-INV-1..3 | dimostrate 0/3 | `vendor/bin/pest Modules/Job/tests --group=JOB-ACTIVESCHED-INV-1` |
| GetTaskCommandsAction | [get-task-commands-action](get-task-commands-action.md) | `Modules\Job\Actions\GetTaskCommandsAction` | JOB-TASKCMD-INV-1..2 | dimostrate 0/2 | `vendor/bin/pest Modules/Job/tests --group=JOB-TASKCMD-INV-1` |
| GetTaskFrequenciesAction | [get-task-frequencies-action](get-task-frequencies-action.md) | `Modules\Job\Actions\GetTaskFrequenciesAction` | JOB-FREQ-INV-1..2 | dimostrate 2/2 | `vendor/bin/pest Modules/Job/tests --group=JOB-FREQ-INV-1` |
| GetCommandArgumentsActions | [get-command-arguments-actions](get-command-arguments-actions.md) | `Modules\Job\Actions\Command\GetCommandArgumentsActions` | JOB-CMDARGS-INV-1..2 | dimostrate 1/2 | `vendor/bin/pest Modules/Job/tests --group=JOB-CMDARGS-INV-1` |
| GetCommandOptionsActions | [get-command-options-actions](get-command-options-actions.md) | `Modules\Job\Actions\Command\GetCommandOptionsActions` | JOB-CMDOPTS-INV-1..2 | dimostrate 1/2 | `vendor/bin/pest Modules/Job/tests --group=JOB-CMDOPTS-INV-1` |
| GetCommandsAction | [get-commands-action](get-commands-action.md) | `Modules\Job\Actions\Command\GetCommandsAction` | JOB-CMDLIST-INV-1..3 | dimostrate 0/3 | `vendor/bin/pest Modules/Job/tests --group=JOB-CMDLIST-INV-1` |
| GetJobStatusCommandsAction | [get-job-status-commands-action](get-job-status-commands-action.md) | `Modules\Job\Actions\Console\GetJobStatusCommandsAction` | JOB-JSTATCMD-INV-1 | dimostrate 0/1 | `vendor/bin/pest Modules/Job/tests --group=JOB-JSTATCMD-INV-1` |
| GetQueueSubcommandsAction | [get-queue-subcommands-action](get-queue-subcommands-action.md) | `Modules\Job\Actions\Console\GetQueueSubcommandsAction` | JOB-QSUB-INV-1 | dimostrate 0/1 | `vendor/bin/pest Modules/Job/tests --group=JOB-QSUB-INV-1` |
| GetScheduleStatusCommandsAction | [get-schedule-status-commands-action](get-schedule-status-commands-action.md) | `Modules\Job\Actions\Console\GetScheduleStatusCommandsAction` | JOB-SSTATCMD-INV-1 | dimostrate 0/1 | `vendor/bin/pest Modules/Job/tests --group=JOB-SSTATCMD-INV-1` |

Totale: 26 invarianti, 8 dimostrate da un test con group.

## Altre voci

- e il template [_template.md](contracts-01.md). Il comportamento legacy e' documentato cosi'
