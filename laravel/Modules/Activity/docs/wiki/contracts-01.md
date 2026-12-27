# contracts-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/contracts/README.md`

---
title: "Contratti del modulo Activity"
type: index
module: Activity
status: active
tags: [contracts, actions, interfaces, activity, audit, log-viewer]
created: 2026-11-18
updated: 2026-12-16
qmd: "activity contracts readme formato contratto di comportamento azioni invarianti marker contract docblock"
---

# Contratti del modulo Activity

Un contratto descrive il comportamento promesso da una singola operazione pubblica con effetti collaterali, chiamate esterne o invarianti di dominio: cosa riceve, cosa restituisce, cosa garantisce, cosa tocca, quando fallisce e cosa **non** fa, senza trasformare ogni metodo interno in un contratto. La superficie del pacchetto sono le Action che scrivono dati, chiamano servizi esterni o hanno effetti collaterali, e le interfacce (`app/Contracts`). Regola e governance: `Modules/Xot/docs/rules/action-behavioral-contract.md`.

Leggili prima di chiamare, modificare o imitare una di queste Action. Le invarianti con group si verificano con
`cd laravel && vendor/bin/pest Modules/Activity/tests --group=<ID>`; `—` è debito dichiarato.

## Formato

Un file per Action, nome in kebab-case della classe (`log-activity-action.md`), frontmatter con `type: contract` e `action: "Modules\\Activity\\Actions\\..."`, e queste sei sezioni nell'ordine:

```markdown
## Input
## Output
## Invarianti
## Effetti collaterali
## Errori
## Non fa
```

Gli invarianti hanno ID stabili `<SCOPE>-INV-<N>` (oggi con due sigle, `ACT-…` e `ACTIVITY-…`: non si rinominano, gli ID sono già citati nei test) e il test Pest che li verifica usa lo stesso ID come `->group('<ID>')`. Il docblock dell'Action rimanda al file con `@contract docs/contracts/<file>.md` (la riga legacy `Contratto di comportamento: docs/contracts/<file>.md` può restare); chi cambia il comportamento aggiorna contratto, codice e test nello stesso commit. Il test `Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php` controlla che ogni file `type: contract` abbia le sei sezioni, un'`action:` esistente e il `@contract` nel docblock di quella classe.

## Quali Action hanno un file

Ogni Action del modulo che scrive il registro, legge i file di log o ha invarianti di dominio ha un file proprio:
l'inventario completo è in [index.md](contracts-01.md). Se una Action
acquisisce effetti collaterali rilevanti (dati personali, servizi esterni), si estrae in un file qui e si aggiorna
il docblock con `@contract docs/contracts/<file>.md`. Template minimo, `type: contract` con `action: <FQCN>` e le
sei sezioni: [_template.md](contracts-01.md). Le decisioni dietro i contratti stanno negli [ADR](decisions-01.md).

## Contratti

- [activity-logger](contracts-01.md) — Facciata di scrittura e lettura del log attività: registra eventi generici e del modello e offre le query e la pulizia.
- [activity-maintenance-action](contracts-01.md) — Cancella le attivita' piu' vecchie di N giorni, a blocchi.
- [apply-activity-config-action](contracts-01.md) — Copia nella configurazione runtime `activitylog.*` le impostazioni salvate dal tenant.
- [authorize-log-access-action](contracts-01.md) — Chi puo' consultare e scaricare i file di log.
- [build-log-file-tree-action](contracts-01.md) — Trasforma l'elenco piatto dei file di log in un albero di cartelle per la pagina Log.
- [build-log-viewer-state-action](contracts-01.md) — Compone lo stato completo della pagina Log per un render: elenco e albero dei file e, per il file scelto, le voci della coda filtrate.
- [check-activity-log-writable-action](contracts-01.md) — Dice se la tabella del log attività esiste ed è nello schema atteso (colonna `attribute_changes`).
- [download-log-file-action](contracts-01.md) — Risposta HTTP di download per un file di log scelto dall'utente.
- [filter-log-entries-action](contracts-01.md) — Filtra le voci di un log per livello e testo e le restituisce dalla più recente alla più vecchia, con un tetto.
- [get-activities-by-type-action](contracts-01.md) — Restituisce le attività recenti con un dato `event`, con causer e soggetto caricati.
- [get-activity-statistics-action](contracts-01.md) — Statistiche del log attività (totale, per tipo, oggi, settimana, mese) per la dashboard, con cache di 5 minuti per utente.
- [get-log-directory-action](contracts-01.md) — Restituisce il percorso reale della cartella dei log, `storage/logs` salvo indicazione diversa.
- [get-log-file-path-action](contracts-01.md) — Punto in cui il file scelto dall'utente diventa un percorso su disco, sempre dentro la cartella dei log (`ACTIVITY-LOGFILE-INV-1`…`5`); la usano `BuildLogViewerStateAction`, `DownloadLogFileAction` e la pagina `LogViewer` (verificato il 2026-12-16, dopo il merge del sync).
- [get-model-activities-action](contracts-01.md) — Restituisce le attività recenti il cui soggetto è un dato modello Eloquent.
- [get-recent-activities-action](contracts-01.md) — Restituisce le ultime attività registrate, senza filtri.
- [get-subject-activity-log-action](contracts-01.md) — Restituisce il log di un soggetto identificato da classe e id, come array, senza bisogno di un'istanza del modello.
- [get-user-activities-action](contracts-01.md) — Restituisce le attività causate da un utente.
- [is-activity-log-schema-writable-action](contracts-01.md) — Verifica che la tabella `activity_log` esista e abbia la colonna `attribute_changes`, richiesta da Spatie activitylog v4+.
- [list-log-files-action](contracts-01.md) — Elenca in modo ricorsivo i file `*.log` sotto la cartella dei log, dal più recente al più vecchio.
- [log-activity-action](contracts-01.md) — Scrive una riga in `activity_log` (modello `Modules\Activity\Models\Activity`, connessione `activity`).
- [log-model-created-action](contracts-01.md) — Registra l'evento `created` di un modello Eloquent con i suoi attributi.
- [log-model-deleted-action](contracts-01.md) — Registra l'evento `deleted` di un modello Eloquent con i suoi attributi.
- [log-model-updated-action](contracts-01.md) — Registra l'evento `updated` di un modello Eloquent con valori precedenti, nuovi e modificati.
- [log-user-login-action](contracts-01.md) — Registra il login di un utente.
- [log-user-logout-action](contracts-01.md) — Registra il logout di un utente.
- [parse-log-entries-action](contracts-01.md) — Divide il testo di un log nel formato Monolog di Laravel in voci.
- [read-log-tail-action](contracts-01.md) — Legge solo gli ultimi N byte di un file di log, senza caricarlo intero in memoria.
- [record-subject-activity-action](contracts-01.md) — Registra un evento su un soggetto identificato da classe e id, senza bisogno di un'istanza del modello.
- [redact-model-attributes-action](contracts-01.md) — Rimuove dagli attributi di un modello le chiavi sensibili prima della persistenza nel log attività.
- [restore-activity-action](contracts-01.md) — Riporta un record ai valori che aveva prima di una modifica, presi dalle `properties.old` di un'attivita'.

## Stato di copertura

Contratti: 30 (uno per Action in `app/Actions`, tutte con `@contract` nel docblock). Invarianti: 96, dimostrate da un test `->group('<ID>')`: 51 (conteggio del 2026-11-26 con `rg "group\(" tests`). Le altre portano «— (non dimostrato)» nella colonna Group. Il contratto vivo del percorso log è solo [get-log-file-path-action.md](contracts-01.md) (2026-12-22).

## Backlog contract

Nessuna Action di `app/Actions` è senza contratto. Fuori dalla regola (non sono Action) ma scrivono righe di `activity_log`; candidate a contratto se si decide di estenderlo oltre le Action:

- `app/Adapters/ActivityLogger.php` e `app/Adapters/ActivityRecorder.php`: facciate che delegano alle Action `LogModel*`, `LogUser*`, `RecordSubjectActivityAction` (scrittura di righe di audit).
- `app/Listeners/LoginListener.php` e `app/Listeners/LogoutListener.php`: scrivono le attività di accesso; `LogoutListener` fa un `save()` su un `Activity` appena creato (`LogoutListener.php:64`, vedi ADR 0001).

## Backlog test

Invarianti senza test con group (da scrivere o da annotare quando un test esistente le prova davvero). Dopo l'ID, la nota del contratto precedente sul test più vicino, dove c'era:

- `ACT-LOGGER-INV-3` (activity-logger)
- `ACT-LOGGER-INV-4` (activity-logger) — `ActivityLoggerTest.php` (~riga 174)
- `ACT-LOGGER-INV-5` (activity-logger) — `ActivityLoggerTest.php` (~righe 179, 190)
- `ACT-LOGGER-INV-6` (activity-logger)
- `ACT-CLEAN-INV-1` (activity-maintenance-action)
- `ACT-CLEAN-INV-2` (activity-maintenance-action)
- `ACT-CFG-INV-1` (apply-activity-config-action)
- `ACT-CFG-INV-2` (apply-activity-config-action) — `ActivityConfigDataTest.php` (chiamate a `execute()`, non verificate riga per riga)
- `ACT-SCHEMA-CHK-INV-1` (check-activity-log-writable-action)
- `ACT-SCHEMA-CHK-INV-2` (check-activity-log-writable-action)
- `ACT-SCHEMA-CHK-INV-3` (check-activity-log-writable-action)
- `ACT-QTYPE-INV-1` (get-activities-by-type-action)
- `ACT-QTYPE-INV-2` (get-activities-by-type-action)
- `ACT-QTYPE-INV-3` (get-activities-by-type-action) — `CoverageHundredActionsTest.php` (percorso positivo, non verificato riga per riga)
- `ACT-QSTATS-INV-1` (get-activity-statistics-action)
- `ACT-QSTATS-INV-2` (get-activity-statistics-action)
- `ACT-QSTATS-INV-3` (get-activity-statistics-action) — `AdapterActivityLoggerDelegationTest.php` (verifica la chiave `total`)
- `ACT-QSTATS-INV-4` (get-activity-statistics-action)
- `ACT-QMODEL-INV-1` (get-model-activities-action) — `CoverageHundredActionsTest.php` (percorso positivo, non verificato riga per riga)
- `ACT-QRECENT-INV-1` (get-recent-activities-action)
- `ACT-QRECENT-INV-2` (get-recent-activities-action) — `QueryAndValidationTest.php` (richiama l'Action, non verificato)
- `ACT-QSUBJECT-INV-1` (get-subject-activity-log-action) — `CoverageHundredActionsTest.php`, `QueryAndValidationTest.php`, `AdapterActivityRecorderTest.php` (percorsi, non verificati riga per riga)
- `ACT-QSUBJECT-INV-2` (get-subject-activity-log-action)
- `ACT-QUSER-INV-1` (get-user-activities-action)
- `ACT-QUSER-INV-2` (get-user-activities-action)
- `ACT-QUSER-INV-3` (get-user-activities-action)
- `ACT-SCHEMA-IS-INV-2` (is-activity-log-schema-writable-action)
- `ACT-SCHEMA-IS-INV-3` (is-activity-log-schema-writable-action)
- `ACTIVITY-LOG-INV-3` (log-activity-action)
- `ACTIVITY-LOG-INV-4` (log-activity-action)
- `ACT-MCREATE-INV-1` (log-model-created-action)
- `ACT-MCREATE-INV-2` (log-model-created-action) — `CoverageHundredActionsTest.php` (~riga 177, `event = 'created'`)
- `ACT-MCREATE-INV-3` (log-model-created-action)
- `ACT-MDELETE-INV-1` (log-model-deleted-action)
- `ACT-MDELETE-INV-2` (log-model-deleted-action) — `ActivityActionsUnitTest.php`, `CoverageHundredActionsTest.php` (percorso, non verificato nel dettaglio)
- `ACT-MDELETE-INV-3` (log-model-deleted-action)
- `ACTIVITY-MODEL-LOG-INV-2` (log-model-updated-action) — `LogModelUpdatedActionTest.php`, senza group
- `ACTIVITY-MODEL-LOG-INV-3` (log-model-updated-action)
- `ACT-LOGIN-INV-1` (log-user-login-action) — `ActivityActionsUnitTest.php`, `LogActionsTest.php` (percorsi, non verificati nel dettaglio)
- `ACT-LOGIN-INV-2` (log-user-login-action)
- `ACT-LOGOUT-INV-1` (log-user-logout-action) — `LogUserLogoutActionTest.php`, `ActivityActionsUnitTest.php` (percorsi, non verificati nel dettaglio)
- `ACT-LOGOUT-INV-2` (log-user-logout-action)
- `ACT-RECSUBJ-INV-1` (record-subject-activity-action) — `CoverageHundredActionsTest.php`, `QueryAndValidationTest.php`, `AdapterActivityRecorderTest.php` (percorsi, non verificati nel dettaglio)
- `ACT-RECSUBJ-INV-2` (record-subject-activity-action)
- `ACT-REDACT-INV-2` (redact-model-attributes-action)

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Activity** (repository Git `module_activity_fila5`, potenzialmente indipendente). I contratti restano accanto alle Action, interfacce o superfici di questo package: root e Xot definiscono lo standard, non copiano le promesse. Il formato dei contratti è quello descritto sopra. Ogni ID di invariante è stabile e punta a un `->group('<ID>')` Pest effettivo, oppure è segnato `non dimostrata`; senza classe PHP non si inventano Action o contratti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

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
qmd: "template operazione contratto comportamentale"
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
| `<MODULE>-INV-1` | <regola che deve restare vera> | <test o controllo ripetibile> |

Gli ID sono stabili: un test Pest li usa come `group` (`--group=<MODULE>-INV-1`).

## Effetti collaterali

- <scritture, eventi, chiamate esterne o nessuno>

## Errori

- `<eccezione/status>` — <condizione>

## Non fa

- <confine esplicito del contratto>



---

## Fonte: `docs/contracts/activity-logger.md`

---
title: "Contratto — ActivityLogger"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\ActivityLogger"
qmd: "contract ActivityLogger activity scrittura log login logout modello custom cleanOld statistiche ACT-LOGGER"
---

# ActivityLogger

Facciata di scrittura e lettura del log attività: registra eventi generici e del modello e offre le query e la pulizia. La facciata pubblica è `Adapters/ActivityLogger` (`app/Adapters/ActivityLogger.php`), che delega qui.

## Input

- `log(string $type, mixed $user, ?Model $subject, ?array $properties, ?string $description)`: `$user` deve essere `UserContract` o `null`.
- `created|updated|deleted(Model $model, ?UserContract $user)`.
- `login|logout(UserContract $user)`.
- `custom(string $type, string $description, ?Model $subject, ?array $properties)`.
- `getUserActivities(UserContract, int $limit=50)`, `getModelActivities(Model, int $limit=50)`, `getByType(string, int $limit=50)`, `getRecent(int $limit=50)`.
- `cleanOld(int $days=90)`, `getStatistics(?UserContract)`.

## Output

- Eventi: `Activity` (creata). Query: `Collection<int, Activity>`. `cleanOld`: `int` (righe cancellate). `getStatistics`: array come `GetActivityStatisticsAction`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGGER-INV-1 | In `log()`, un `$user` non null che non è `UserContract` lancia `InvalidArgumentException('User must implement UserContract')`. Limite noto: il test asserisce il tipo di eccezione, non il messaggio (asserito solo per l'Adapter, `CoverageHundredActionsTest.php` riga 250). | ACT-LOGGER-INV-1 |
| ACT-LOGGER-INV-2 | `created()` produce un'attività con `event = 'created'`. | ACT-LOGGER-INV-2 |
| ACT-LOGGER-INV-3 | `cleanOld($days)` con `$days <= 0` lancia `InvalidArgumentException('Days must be positive')` prima di toccare il database. | — (non dimostrato) |
| ACT-LOGGER-INV-4 | `cleanOld()` cancella con una singola `DELETE` (non a blocchi) e restituisce il numero di righe. | — (non dimostrato) |
| ACT-LOGGER-INV-5 | `getStatistics()` calcola senza cache, a differenza di `GetActivityStatisticsAction`. | — (non dimostrato) |
| ACT-LOGGER-INV-6 | `getUserActivities`, `getByType`, `getRecent` rifiutano `limit <= 0`; `getModelActivities` non lo fa. | — (non dimostrato) |

## Effetti collaterali

- `log()`: `INSERT` in `activity_log` con `log_name = 'default'`, poi `Log::debug('Activity logged', ...)`. Il `causer_id` ricade su `Auth::id()` se non c'è utente, ma `causer_type` resta `null` (vedi `log-activity-action.md`).
- `created|updated|deleted`: delegano a `LogModelCreatedAction` / `LogModelUpdatedAction` / `LogModelDeletedAction`, quindi a `LogActivityAction`.
- `login|logout`: delegano a `LogUserLoginAction` / `LogUserLogoutAction`.
- `cleanOld()`: `DELETE` diretto, poi `Log::debug('Old activities cleaned', ...)`. Nessuna transazione, nessuna chunk.
- Nessun evento dispatchato dall'Action; gli eventi Eloquent di `Activity::create` restano quelli del modello.

## Errori

- `InvalidArgumentException`: utente non `UserContract` (`log`), `days <= 0` (`cleanOld`), limite non positivo nelle query che lo validano.
- Errori di database si propagano.

## Non fa

- Non redige gli attributi sensibili: `RedactModelAttributesAction` non è usata (vedi `redact-model-attributes-action.md`).
- Non valida il soggetto.
- Non è la stessa logica di `ActivityMaintenanceAction` (che cancella a blocchi) né di `GetActivityStatisticsAction` (che usa la cache): `cleanOld()` e `getStatistics()` sono duplicati divergenti.
- Anomalia: `causer_id` da `Auth::id()` senza `causer_type` (vedi `log-activity-action.md`).



---

## Fonte: `docs/contracts/activity-maintenance-action.md`

---
title: "Contratto — ActivityMaintenanceAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\ActivityMaintenanceAction"
qmd: "contract ActivityMaintenanceAction activity cleanup cancellazione vecchie attivita ACT-CLEAN-INV"
---

# ActivityMaintenanceAction

Cancella le attivita' piu' vecchie di N giorni, a blocchi. Raggiunta da `Adapters/ActivityLogger::cleanOld()` (`app/Adapters/ActivityLogger.php:124`).
Tensione da notare con l'[ADR append-oriented](decisions-01.md): questa e' l'unica operazione che rimuove righe di audit.


## Input

- `int $days` (default 90): soglia di anzianita' in giorni.

## Output

- `int`: numero di attivita' cancellate.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-CLEAN-INV-1 | `$days <= 0` lancia `InvalidArgumentException('Days must be positive')` prima di toccare il database. | — (non dimostrato) |
| ACT-CLEAN-INV-2 | Vengono cancellate solo le attività con `created_at < now() - $days giorni`, a blocchi di 1000 (`chunkById`), per evitare lock lunghi. | — (non dimostrato) |

## Effetti collaterali

- `DELETE` fisico sulle righe selezionate: né `Activity` né il modello Spatie da cui estende usano `SoftDeletes` (`rg SoftDeletes` su `Modules/Activity/app` e sul vendor Spatie, 2026-11-26).
- `Log::debug('Old activities cleaned', ['deleted_count', 'older_than_days'])`.
- Nessuna transazione unica: un errore a meta' lascia cancellati i blocchi precedenti.

## Errori

- `InvalidArgumentException` (INV-1); le eccezioni del database si propagano.

## Non fa

- Non archivia ne' esporta le righe prima di cancellarle.
- Non filtra per `log_name`, soggetto o causer.
- Non tocca `StoredEvent` ne' `Snapshot`.


---

## Fonte: `docs/contracts/apply-activity-config-action.md`

---
title: "Contratto — ApplyActivityConfigAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Config\\ApplyActivityConfigAction"
qmd: "contract ApplyActivityConfigAction activity configurazione tenant config activitylog runtime boot ACT-CFG"
---

# ApplyActivityConfigAction

Copia nella configurazione runtime `activitylog.*` le impostazioni salvate dal tenant. Chiamata al boot da `ActivityServiceProvider` (riga 65).

## Input

- Nessuno. Legge il file di configurazione del tenant `ActivityConfigData::tenantConfigName()` tramite `GetTenantConfigArrayAction` (modulo Tenant).

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-CFG-INV-1 | Se il file del tenant è vuoto, `config()` non cambia. | — (non dimostrato) |
| ACT-CFG-INV-2 | Sono copiate solo le chiavi presenti nel file salvato, con i valori di `ActivityConfigData`. Le chiavi assenti restano quelle di prima (es. `ACTIVITY_LOGGER_ENABLED`). | — (non dimostrato) |

## Effetti collaterali

- Scrive la configurazione runtime del processo (`config([...])`). Non scrive su disco né nel database.
- Legge il file di configurazione del tenant.

## Errori

- Nessuno dichiarato. Eccezioni della lettura del tenant si propagano.

## Non fa

- Non legge `config()` per le impostazioni salvate: legge il file, perché con `config:cache` un salvataggio non sarebbe visibile.
- Non valida i valori.



---

## Fonte: `docs/contracts/authorize-log-access-action.md`

---
title: "Contratto: AuthorizeLogAccessAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-12-15
action: "Modules\\Activity\\Actions\\Log\\AuthorizeLogAccessAction"
qmd: "contract AuthorizeLogAccessAction activity log viewer permesso log.viewAny super-admin"
related:
  - ../adr/0003-log-viewer-single-path-resolver.md
  - ../../app/Actions/Log/AuthorizeLogAccessAction.php
  - ../../app/Filament/Pages/LogViewer.php
  - ../../tests/Unit/Actions/Log/AuthorizeLogAccessActionTest.php
---

# AuthorizeLogAccessAction

Chi puo' consultare e scaricare i file di log. Regola unica usata da `LogViewer::canAccess()` e dalla pagina Folio `pages/api/log-download` (`GET /api/log-download`), che è l'ingresso del file intero. Il bottone download della pagina è il link a quella GET.

## Input

- `?Authenticatable $user`.

## Output

- `bool`: `true` se l'utente ha il ruolo `super-admin`; il permesso `log.viewAny` basta solo con `activity.log_viewer.access = super_admin_or_permission` (decisione D12, #49; default `super_admin_only`, valore ignoto = default stretto).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACTIVITY-LOGACCESS-INV-1 | Accesso al ruolo `super-admin`; `log.viewAny` solo in modo esplicito `super_admin_or_permission` (D12). | ACTIVITY-LOGACCESS-INV-1 |
| ACTIVITY-LOGACCESS-INV-2 | Ospiti (`null`), utenti senza ruolo ne' permesso e utenti che non implementano `UserContract` sono respinti. | ACTIVITY-LOGACCESS-INV-2 |
| ACTIVITY-LOGACCESS-INV-3 | Se il permesso `log.viewAny` non esiste nel database l'accesso e' negato senza errore (`PermissionDoesNotExist` catturata). | ACTIVITY-LOGACCESS-INV-3 |

## Effetti collaterali

- Nessuno: legge ruoli e permessi tramite Spatie Permission.

## Errori

- Nessuno verso il chiamante: `PermissionDoesNotExist` diventa `false`; altre eccezioni si propagano.

## Non fa

- Non protegge il percorso dei file: lo fa [GetLogFilePathAction](contracts-01.md).
- Non crea il permesso mancante (va creato e assegnato dall'amministrazione dei ruoli) e non registra i tentativi negati.
- Non usa una Policy Laravel: la pagina non ha un modello.

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Log/AuthorizeLogAccessAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/contracts/build-log-file-tree-action.md`

---
title: "Contratto — BuildLogFileTreeAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Log\\BuildLogFileTreeAction"
qmd: "contract BuildLogFileTreeAction activity log albero cartelle file ordinamento naturale ACT-LOGTREE"
---

# BuildLogFileTreeAction

Trasforma l'elenco piatto dei file di log in un albero di cartelle per la pagina Log. Funzione pura.

## Input

- `list<LogFileData> $files`: file prodotti da `ListLogFilesAction`, con `path` relativo a `storage/logs` e separatori `/`.

## Output

- `LogTreeData`: nodo radice (`name=''`, `path=''`) con `count`, `folders` (sottonodi ricorsivi) e `files` (file diretti).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGTREE-INV-1 | Ogni file compare solo nel nodo della sua cartella: i file diretti in `files`, gli altri nel sottoalbero. | ACT-LOGTREE-INV-1 |
| ACT-LOGTREE-INV-2 | Le cartelle sono in ordine naturale senza distinguere maiuscole (`9` prima di `10`, `252` prima di `1000`). Limite noto: che il confronto ignori le maiuscole non è asserito da nessun test. | ACT-LOGTREE-INV-2 |
| ACT-LOGTREE-INV-3 | I file di ogni cartella sono dal più recente al più vecchio (`modifiedAt` decrescente, poi nome). Limite noto: l'ordine per nome a parità di data non è asserito da nessun test. | ACT-LOGTREE-INV-3 |
| ACT-LOGTREE-INV-4 | `count` di un nodo = numero di file della cartella, sottocartelle incluse. | ACT-LOGTREE-INV-4 |
| ACT-LOGTREE-INV-5 | Il prefisso del percorso termina con `/`: la cartella `a` non cattura i file di `ab`. | ACT-LOGTREE-INV-5 |

## Effetti collaterali

Nessuno. Non legge il disco, non scrive, non dispatcha eventi.

## Errori

- Nessuno. Input vuoto produce una radice con `count=0`.

## Non fa

- Non filtra e non limita i file: il limite è di `ListLogFilesAction`.
- Non verifica che i percorsi esistano.



---

## Fonte: `docs/contracts/build-log-viewer-state-action.md`

---
title: "Contratto — BuildLogViewerStateAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Log\\BuildLogViewerStateAction"
qmd: "contract BuildLogViewerStateAction activity log viewer stato pagina finestra lettura livello ricerca errore generico ACT-LOGSTATE"
---

# BuildLogViewerStateAction

Compone lo stato completo della pagina Log per un render: elenco e albero dei file e, per il file scelto, le voci della coda filtrate. Non sostituisce l'autorizzazione, che resta al chiamante.

## Input

- `string $file`: percorso relativo a `storage/logs` del file scelto; `''` se nessuno.
- `string $level = ''`: livello da filtrare; se non è un `LogLevelEnum` valido diventa `''` (nessun filtro).
- `string $search = ''`: testo cercato nel corpo delle voci.
- `string $window = '256'`: finestra di lettura in KB, come stringa; se non è in `WINDOW_OPTIONS_KB` diventa 256 KB.

## Output

- `LogViewerStateData`: `files`, `tree`, `levels`, `windows`, `entries` (massimo 200), `total`, `tail` (`LogTailData|null`), `modifiedAt` (int|null), `error` (string|null), `piiMasked` (bool).
- Le `entries` sono mascherate PII/segreti ([mask-log-pii-action.md](contracts-01.md)) prima di filtro e ricerca, salvo disattivazione esplicita: la ricerca sul valore grezzo non conferma la sua presenza.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGSTATE-INV-1 | Senza file scelto non si legge nessun file: `entries=[]`, `total=0`, `tail=null`, `modifiedAt=null`, `error=null`. L'elenco e l'albero sono comunque costruiti. Limite noto: `total=0` e `modifiedAt=null` vengono dal codice; il test non li asserisce. | ACT-LOGSTATE-INV-1 |
| ACT-LOGSTATE-INV-2 | File non valido, non leggibile, fuori da `storage/logs` o con errore Safe: nessuna eccezione verso il chiamante; `error` è il messaggio tradotto `activity::log_viewer.messages.file_unavailable` (null se la traduzione non è una stringa); `entries` vuote, `modifiedAt=null`. Limite noto: il test asserisce errore valorizzato, nessuna voce, `tail=null` e messaggio senza il percorso richiesto; non asserisce il testo tradotto né `modifiedAt=null`. | ACT-LOGSTATE-INV-2 |
| ACT-LOGSTATE-INV-3 | Una finestra non ammessa usa 256 KB senza fallire. Limite noto: il test prova solo che non fallisce; il valore 256 non è asserito. | ACT-LOGSTATE-INV-3 |
| ACT-LOGSTATE-INV-4 | Un livello non ammesso equivale a nessun filtro sul livello. | ACT-LOGSTATE-INV-4 |
| ACT-LOGSTATE-INV-5 | Il file scelto è letto con `ReadLogTailAction` e filtrato con `FilterLogEntriesAction`; `modifiedAt` viene da `filemtime`. Limite noto: il test asserisce voci dalla più recente, `total`, `tail` e `modifiedAt` positivo; l'uso delle due Action non è asserito. | ACT-LOGSTATE-INV-5 |

## Effetti collaterali

- Lettura del disco: elenco di `storage/logs` (ricorsivo), coda del file scelto, `filemtime`.
- Nessuna scrittura, nessun evento, nessuna coda, nessun servizio esterno.
- Risolve le dipendenze con `app()` (service locator), non per iniezione.

## Errori

- Non propaga `InvalidLogFileException`, `RuntimeException` né `SafeExceptionInterface`: le converte nel messaggio generico di INV-2.
- Altre eccezioni non previste si propagano (non verificato nel dettaglio).

## Non fa

- Non verifica l'autorizzazione: la pagina usa `AuthorizeLogAccessAction`.
- Non mostra il messaggio originale dell'eccezione, che contiene il percorso richiesto.
- Non cerca oltre la finestra letta (massimo 4 MiB, vedi `ReadLogTailAction`).



---

## Fonte: `docs/contracts/check-activity-log-writable-action.md`

---
title: "Contratto — CheckActivityLogWritableAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Schema\\CheckActivityLogWritableAction"
qmd: "contract CheckActivityLogWritableAction activity log tabella scrivibile colonna attribute_changes connessione schema ACT-SCHEMA-CHK"
---

# CheckActivityLogWritableAction

Dice se la tabella del log attività esiste ed è nello schema atteso (colonna `attribute_changes`). Logica uguale a `IsActivityLogSchemaWritableAction`, con risoluzione di connessione e tabella in metodi separati.

## Input

- Nessuno. Legge `activitylog.enabled`, `activitylog.database_connection`, `activitylog.table_name`, `database.default`.

## Output

- `bool`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-SCHEMA-CHK-INV-1 | Con `activitylog.enabled` falso restituisce `false` senza interrogare lo schema. | — (non dimostrato) |
| ACT-SCHEMA-CHK-INV-2 | Restituisce `true` solo se la tabella esiste e ha la colonna `attribute_changes`, sulla connessione risolta. | — (non dimostrato) |
| ACT-SCHEMA-CHK-INV-3 | Connessione vuota o non stringa: si usa `database.default`, o `mysql`. Tabella vuota: `activity_log`. | — (non dimostrato) |

## Effetti collaterali

Sola lettura dello schema (`hasTable`, `hasColumn`). Nessuna scrittura.

## Errori

- Nessuno dichiarato; errori di connessione si propagano.

## Non fa

- Nessun chiamante di produzione trovato: il lavoro è svolto da `IsActivityLogSchemaWritableAction`. Candidato alla rimozione o al consolidamento (vedi report).



---

## Fonte: `docs/contracts/download-log-file-action.md`

---
title: "Contratto — DownloadLogFileAction"
type: contract
module: Activity
owner: Activity
status: accepted
created: 2026-11-24
updated: 2026-12-16
action: "Modules\Activity\Actions\Log\DownloadLogFileAction"
tags: [contract, action, log-viewer, download, filesystem]
qmd: "contract DownloadLogFileAction activity log download file BinaryFileResponse streaming storage logs folio /api/log-download"
related:
  - ../adr/0003-log-viewer-single-path-resolver.md
  - get-log-file-path-action.md
  - authorize-log-access-action.md
  - ../../app/Actions/Log/DownloadLogFileAction.php
  - ../../app/Filament/Pages/LogViewer.php
  - ../../resources/views/pages/api/log-download.blade.php
  - ../../tests/Unit/Actions/Log/DownloadLogFileActionTest.php
  - ../../tests/Feature/Filament/LogViewerPageTest.php
  - ../../tests/Feature/Filament/LogDownloadPageTest.php
---

# DownloadLogFileAction

Risposta HTTP del file di log intero. La chiama solo la pagina Folio [log-download.blade.php](../../resources/views/pages/api/log-download.blade.php): `GET /api/log-download?file=` con `file` percorso relativo a `storage/logs`. Il bottone download di [LogViewer](../../app/Filament/Pages/LogViewer.php) è il link a quella GET (`file` = percorso tenuto dalla pagina) e resta disabilitato se il percorso è vuoto. Il percorso passa da `GetLogFilePathAction`.

Il mount è quello già usato dalle pagine `pages/api` dei moduli: Cms `FolioVoltServiceProvider` monta la cartella su `/api` con il middleware `web`. `ActivityServiceProvider` non chiama `Folio::path`.

Test: `cd laravel && vendor/bin/pest Modules/Activity/tests/Unit/Actions/Log/DownloadLogFileActionTest.php Modules/Activity/tests/Feature/Filament/LogViewerPageTest.php Modules/Activity/tests/Feature/Filament/LogDownloadPageTest.php`.

## Input

- `string $file`: percorso relativo alla cartella dei log (`storage/logs`), come lo tiene la pagina.

## Output

- Nome file = percorso relativo con `/` sostituito da `_` (`reports/252/daily.log` diventa `reports_252_daily.log`), `Content-Type: text/plain; charset=UTF-8`.
- Con mascheramento PII attivo (difetto fail-closed, `activity.log_viewer.mask_pii`, vedi [mask-log-pii-action.md](contracts-01.md)): `StreamedResponse` con contenuto mascherato riga per riga, mai il file grezzo.
- Solo con mascheramento esplicitamente disattivato: `BinaryFileResponse` grezza.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACTIVITY-LOGDOWNLOAD-INV-1 | Di difetto il download e' mascherato PII in streaming (`StreamedResponse`, riga per riga), `text/plain`, nome senza barre; il grezzo `BinaryFileResponse` esce solo con mascheramento esplicitamente disattivato. | ACTIVITY-LOGDOWNLOAD-INV-1 |
| ACTIVITY-LOGDOWNLOAD-INV-2 | Il percorso passa da `GetLogFilePathAction`: file fuori dalla cartella dei log, inesistenti, non `.log`, vuoti o assoluti sono rifiutati con `InvalidLogFileException`. | ACTIVITY-LOGDOWNLOAD-INV-2 |

## Effetti collaterali

- Nessuna scrittura. Il file viene letto quando la risposta e' inviata, non in questa Action.

## Errori

- `InvalidLogFileException`, propagata da `GetLogFilePathAction` e non catturata: la pagina Folio risponde 404.

## Non fa

- Non verifica l'autorizzazione: la verifica la pagina Folio con [AuthorizeLogAccessAction](contracts-01.md) (403). `LogViewer::canAccess()` usa la stessa Action per mostrare la pagina.
- Non passa da Livewire `SupportFileDownloads`: quel tratto fa `sendContent` e `base64_encode` dell'intero file. Il bottone della pagina è un URL, e il file esce da questa Action come `BinaryFileResponse` sulla GET Folio.
- Non comprime e non taglia il file: il download e' sempre il file intero (la pagina ne mostra solo la coda), mascherato salvo disattivazione esplicita.
- Se il file sparisce tra la risoluzione e l'invio vale il comportamento di Symfony (non verificato).

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Log/DownloadLogFileAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


Terzo giro (#49): anche il nome del file scaricato e' mascherato (un percorso
con email o token non finisce nell'header `Content-Disposition`), i blocchi
PEM sono mascherati a stato riga per riga e una riga oltre 256 KiB esce come
`[masked-long-line]` scartando il resto fino al newline: memoria limitata e
mai grezzo, anche con una singola riga enorme.


---

## Fonte: `docs/contracts/filter-log-entries-action.md`

---
title: "Contratto — FilterLogEntriesAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Log\\FilterLogEntriesAction"
qmd: "contract FilterLogEntriesAction activity log filtro livello ricerca testo voci piu recenti limite ACT-LOGFILTER"
---

# FilterLogEntriesAction

Filtra le voci di un log per livello e testo e le restituisce dalla più recente alla più vecchia, con un tetto. Funzione pura.

## Input

- `list<LogEntryData> $entries`: voci in ordine di file (dalla più vecchia alla più recente).
- `string $level = ''`: livello, normalizzato in maiuscolo e `trim`; `''` non filtra.
- `string $search = ''`: testo, `trim`; cercato senza distinguere maiuscole nel corpo intero della voce.
- `int $limit = 200`: tetto di voci restituite; il valore effettivo è `max(1, $limit)`.

## Output

- `FilteredLogEntriesData`: `entries` (al massimo `limit`), `total` (voci corrispondenti prima del taglio).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGFILTER-INV-1 | Il livello è confronto esatto con `entry->level` dopo il maiuscolo; senza livello non c'è filtro. | ACT-LOGFILTER-INV-1 |
| ACT-LOGFILTER-INV-2 | Il testo è cercato nel corpo intero della voce, stack trace incluso, senza distinguere maiuscole. | ACT-LOGFILTER-INV-2 |
| ACT-LOGFILTER-INV-3 | Le voci sono restituite dalla più recente. | ACT-LOGFILTER-INV-3 |
| ACT-LOGFILTER-INV-4 | `total` conta tutte le voci corrispondenti; `entries` non supera il limite. | ACT-LOGFILTER-INV-4 |
| ACT-LOGFILTER-INV-5 | Livello e testo si combinano in AND. | ACT-LOGFILTER-INV-5 |

## Effetti collaterali

Nessuno.

## Errori

- Nessuno.

## Non fa

- Non pagina per offset: il limite è fisso per richiesta (commento `ponytail` nella classe).
- Non valida il livello: lo fa `BuildLogViewerStateAction`.
- Una voce senza livello (riga grezza) non corrisponde a nessun livello esplicito.



---

## Fonte: `docs/contracts/get-activities-by-type-action.md`

---
title: "Contratto — GetActivitiesByTypeAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Query\\GetActivitiesByTypeAction"
qmd: "contract GetActivitiesByTypeAction activity query attivita per tipo evento limite recenti ACT-QTYPE"
---

# GetActivitiesByTypeAction

Restituisce le attività recenti con un dato `event`, con causer e soggetto caricati.

## Input

- `string $type`: tipo evento, non vuoto.
- `int $limit = 50`: numero massimo di righe, positivo.

## Output

- `Collection<int, Activity>`: dalla più recente, con `causer` e `subject` eager-loaded.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-QTYPE-INV-1 | `$type === ''` lancia `InvalidArgumentException('Type cannot be empty')` prima di interrogare il database. | — (non dimostrato) |
| ACT-QTYPE-INV-2 | `$limit <= 0` lancia `InvalidArgumentException('Limit must be positive')`. | — (non dimostrato) |
| ACT-QTYPE-INV-3 | Filtro `event = $type`, ordine `created_at` decrescente, massimo `$limit` righe. | — (non dimostrato) |

## Effetti collaterali

Sola lettura: una query con eager loading di `causer` e `subject`. Nessuna scrittura.

## Errori

- `InvalidArgumentException` per tipo vuoto (INV-1) o limite non positivo (INV-2).

## Non fa

- Non filtra per causer o soggetto.
- Non pagina.



---

## Fonte: `docs/contracts/get-activity-statistics-action.md`

---
title: "Contratto — GetActivityStatisticsAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Query\\GetActivityStatisticsAction"
qmd: "contract GetActivityStatisticsAction activity statistiche totale per tipo oggi settimana mese cache cinque minuti ACT-QSTATS"
---

# GetActivityStatisticsAction

Statistiche del log attività (totale, per tipo, oggi, settimana, mese) per la dashboard, con cache di 5 minuti per utente.

## Input

- `?UserContract $user = null`: se valorizzato, statistiche limitate alle attività causate da quell'utente.

## Output

- `array{total: int, by_type: array<string, int>, today: int, this_week: int, this_month: int}`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-QSTATS-INV-1 | Il risultato è in cache per 5 minuti sotto la chiave `activity.statistics.<id utente>` o `activity.statistics.global`. Utenti diversi non condividono la cache. | — (non dimostrato) |
| ACT-QSTATS-INV-2 | Un utente che non è un Eloquent `Model` lancia `InvalidArgumentException('User must be an Eloquent model')`, ma solo al calcolo: con cache calda non viene lanciata. | — (non dimostrato) |
| ACT-QSTATS-INV-3 | La forma del risultato è fissa; `by_type` ignora gli `event` vuoti. | — (non dimostrato) |
| ACT-QSTATS-INV-4 | Valori non numerici della cache sono normalizzati a `0`. | — (non dimostrato) |

## Effetti collaterali

- Scrittura nello store di cache applicativo (`Cache::remember`).
- Sei query di conteggio/aggregazione al primo accesso (totale, gruppo per tipo, oggi, settimana, mese).
- Nessuna invalidazione alla scrittura di nuove attività: i numeri possono restare vecchi fino a 5 minuti.

## Errori

- `InvalidArgumentException` (INV-2).

## Non fa

- Non invalida la cache quando si registra un'attività.
- La settimana segue `startOfWeek()`, quindi la configurazione locale dell'app (non verificata qui).
- `ActivityLogger::getStatistics()` calcola gli stessi numeri senza cache (vedi `activity-logger.md`).



---

## Fonte: `docs/contracts/get-log-directory-action.md`

---
title: "Contratto — GetLogDirectoryAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Log\\GetLogDirectoryAction"
qmd: "contract GetLogDirectoryAction activity log cartella base storage logs realpath ACT-LOGDIR"
---

# GetLogDirectoryAction

Restituisce il percorso reale della cartella dei log, `storage/logs` salvo indicazione diversa.

## Input

- `?string $directory = null`: cartella da risolvere; `null` usa `storage_path('logs')`.

## Output

- `string`: percorso reale (link simbolici risolti) della cartella.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGDIR-INV-1 | Il risultato è il percorso reale, con i link simbolici risolti. | ACT-LOGDIR-INV-1 |
| ACT-LOGDIR-INV-2 | Cartella inesistente o non directory: `InvalidLogFileException::baseDirectoryMissing`. | ACT-LOGDIR-INV-2 |

## Effetti collaterali

Nessuno. Non crea la cartella.

## Errori

- `InvalidLogFileException` se la cartella non esiste o `realpath` fallisce.

## Non fa

- Non verifica i permessi di lettura della cartella.



---

## Fonte: `docs/contracts/get-log-file-path-action.md`

---
title: "Contratto: GetLogFilePathAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Log\\GetLogFilePathAction"
qmd: "contract GetLogFilePathAction activity log viewer path traversal realpath estensione log ex ResolveLogFilePathAction"
related:
  - ../adr/0003-log-viewer-single-path-resolver.md
  - authorize-log-access-action.md
  - ../../app/Actions/Log/GetLogFilePathAction.php
  - ../../tests/Unit/Actions/Log/GetLogFilePathActionTest.php
---

# GetLogFilePathAction

Unico punto in cui l'input dell'utente del visualizzatore di log (`LogViewer`) diventa un percorso su disco; lettura (`BuildLogViewerStateAction`) e download (`DownloadLogFileAction`) passano da qui. Si chiamava `ResolveLogFilePathAction`, rinominata per la regola "get, non resolve" (ADR Xot 0016). Perche' uno solo: [ADR 0003](decisions-01.md).

## Input

- `string $relativePath`: percorso relativo scelto dall'utente.
- `?string $baseDirectory`: cartella dei log; se `null` e' `storage/logs` (`GetLogDirectoryAction`, che applica `realpath`).

## Output

- `ResolvedLogFileData(absolutePath, relativePath)`: percorso reale e percorso relativo normalizzato con `/`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACTIVITY-LOGFILE-INV-1 | Il file risolto sta dentro la cartella base (confronto con il separatore finale): `..` e percorsi assoluti che ne escono sono rifiutati, anche se puntano a un `.log` reale. | ACTIVITY-LOGFILE-INV-1 |
| ACTIVITY-LOGFILE-INV-2 | Solo estensione `.log`, controllata sull'input e sul file risolto (un link `x.log` verso un file non `.log` e' rifiutato); percorsi vuoti, con byte nullo o inesistenti sono rifiutati. | ACTIVITY-LOGFILE-INV-2 |
| ACTIVITY-LOGFILE-INV-3 | `realpath()` risolve i link simbolici: un link dentro la cartella che punta fuori e' rifiutato. | ACTIVITY-LOGFILE-INV-3 |
| ACTIVITY-LOGFILE-INV-4 | Un file valido, anche in sottocartelle, e' risolto con il suo percorso relativo normalizzato con `/`. | ACTIVITY-LOGFILE-INV-4 |
| ACTIVITY-LOGFILE-INV-5 | Cartella base mancante: errore esplicito (`baseDirectoryMissing`), non un percorso vuoto. | ACTIVITY-LOGFILE-INV-5 |

## Effetti collaterali

- Solo lettura del filesystem (`realpath`, `is_file`); non apre ne' legge il contenuto del file.

## Errori

- `InvalidLogFileException`: `invalidPath`, `notALogFile`, `notFound`, `outsideLogDirectory`, `baseDirectoryMissing`. I chiamanti mostrano un messaggio generico che non ripete il percorso.

## Non fa

- Non verifica i permessi: li verifica [AuthorizeLogAccessAction](contracts-01.md).
- Non legge il file (coda in `ReadLogTailAction`, download in `DownloadLogFileAction`) e non elenca i file (`ListLogFilesAction`).
- Non accetta altre estensioni (`.txt`, `.gz`): allargare la lista e' una decisione di sicurezza.
- Non limita la dimensione del file.


---

## Fonte: `docs/contracts/get-model-activities-action.md`

---
title: "Contratto — GetModelActivitiesAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Query\\GetModelActivitiesAction"
qmd: "contract GetModelActivitiesAction activity query attivita di un modello soggetto subject_type subject_id ACT-QMODEL"
---

# GetModelActivitiesAction

Restituisce le attività recenti il cui soggetto è un dato modello Eloquent.

## Input

- `Model $model`: modello soggetto; la classe è `$model::class`, la chiave `getKey()`.
- `int $limit = 50`: numero massimo di righe.

## Output

- `Collection<int, Activity>`: dalla più recente, con `causer` eager-loaded.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-QMODEL-INV-1 | Filtro esatto su `subject_type = FQCN del modello` e `subject_id = chiave`, ordine `created_at` decrescente, massimo `$limit` righe. | — (non dimostrato) |

## Effetti collaterali

Sola lettura.

## Errori

- Nessuno proprio; le eccezioni del database si propagano.

## Non fa

- Non valida `$limit`: un valore `<= 0` non è rifiutato, a differenza di `GetRecentActivitiesAction`. Un limite negativo potrebbe non applicare il tetto (da verificare con la versione di Laravel in uso).
- Non normalizza la classe del soggetto: confronta il FQCN esatto.



---

## Fonte: `docs/contracts/get-recent-activities-action.md`

---
title: "Contratto — GetRecentActivitiesAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Query\\GetRecentActivitiesAction"
qmd: "contract GetRecentActivitiesAction activity query attivita recenti ultime limite ACT-QRECENT"
---

# GetRecentActivitiesAction

Restituisce le ultime attività registrate, senza filtri.

## Input

- `int $limit = 50`: numero massimo di righe, positivo.

## Output

- `Collection<int, Activity>`: dalla più recente, con `causer` e `subject` eager-loaded.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-QRECENT-INV-1 | `$limit <= 0` lancia `InvalidArgumentException('Limit must be positive')` prima della query. | — (non dimostrato) |
| ACT-QRECENT-INV-2 | Nessun filtro, ordine `created_at` decrescente, massimo `$limit` righe. | — (non dimostrato) |

## Effetti collaterali

Sola lettura.

## Errori

- `InvalidArgumentException` (INV-1).

## Non fa

- Non filtra per utente, tipo o soggetto.



---

## Fonte: `docs/contracts/get-subject-activity-log-action.md`

---
title: "Contratto — GetSubjectActivityLogAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Query\\GetSubjectActivityLogAction"
qmd: "contract GetSubjectActivityLogAction activity log soggetto classe e id array attivita ACT-QSUBJECT"
---

# GetSubjectActivityLogAction

Restituisce il log di un soggetto identificato da classe e id, come array, senza bisogno di un'istanza del modello.

## Input

- `string $modelClass`: FQCN del soggetto, usato così com'è (non verificato come classe esistente).
- `int|string $modelId`: chiave del soggetto.
- `int $limit = 500`: numero massimo di righe; non validato.

## Output

- `array<int, array<string, mixed>>`: per ogni attività, `toArray()` con le sole chiavi stringa, reindicizzato.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-QSUBJECT-INV-1 | Filtro `subject_type = $modelClass` e `subject_id = $modelId`, ordine `created_at` decrescente, massimo `$limit` righe. | — (non dimostrato) |
| ACT-QSUBJECT-INV-2 | Il risultato è un array indicizzato da zero, non una Collection. | — (non dimostrato) |

## Effetti collaterali

Sola lettura. Nessuna relazione caricata (nessun `with`).

## Errori

- Nessuno dichiarato; le eccezioni del database si propagano.

## Non fa

- Non valida `$modelClass` né `$limit`.
- Il risultato include tutti gli attributi di `Activity`, `properties` comprese, senza redazione (vedi `redact-model-attributes-action.md`).



---

## Fonte: `docs/contracts/get-user-activities-action.md`

---
title: "Contratto — GetUserActivitiesAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Query\\GetUserActivitiesAction"
qmd: "contract GetUserActivitiesAction activity query attivita causate da utente causer_id causer_type ACT-QUSER"
---

# GetUserActivitiesAction

Restituisce le attività causate da un utente.

## Input

- `UserContract $user`: deve essere anche un Eloquent `Model`.
- `int $limit = 50`: numero massimo di righe, positivo.

## Output

- `Collection<int, Activity>`: dalla più recente, con `subject` eager-loaded.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-QUSER-INV-1 | Un utente che non è un `Model` lancia `InvalidArgumentException('User must be an Eloquent model')`. | — (non dimostrato) |
| ACT-QUSER-INV-2 | `$limit <= 0` lancia `InvalidArgumentException('Limit must be positive')`. | — (non dimostrato) |
| ACT-QUSER-INV-3 | Un'attività è dell'utente solo se `causer_id` e `causer_type` coincidono entrambi. Attività con solo `causer_id` (fallback su `Auth::id()`, vedi `log-activity-action.md`) sono escluse. | — (non dimostrato) |

## Effetti collaterali

Sola lettura.

## Errori

- `InvalidArgumentException` (INV-1, INV-2).

## Non fa

- Non filtra per tipo evento.
- INV-3 è una conseguenza da segnalare: un'attività scritta con l'utente autenticato ma senza `$user` esplicito non appare qui.



---

## Fonte: `docs/contracts/index.md`

---
title: "INDEX contratti — Activity"
type: index
module: Activity
status: active
created: 2026-11-23
updated: 2026-12-24
qmd: "activity contracts index copertura invarianti log viewer audit"
---

# Indice dei contratti — Activity

Ogni file `type: contract` descrive una Action del modulo con le sei sezioni canoniche
(`Input`, `Output`, `Invarianti`, `Effetti collaterali`, `Errori`, `Non fa`) e il marker
`action: <FQCN>` nella frontmatter. La classe implementatrice rimanda al file con
`@contract docs/contracts/<file>.md` nel docblock.

## Audit e registro delle attività

| Contratto | Action | File |
|---|---|---|
| [LogActivityAction](contracts-01.md) | `Modules\Activity\Actions\LogActivityAction` | [log-activity-action.md](contracts-01.md) |
| [ActivityLogger](contracts-01.md) | `Modules\Activity\Actions\ActivityLogger` | [activity-logger.md](contracts-01.md) |
| [RecordSubjectActivityAction](contracts-01.md) | `Modules\Activity\Actions\RecordSubjectActivityAction` | [record-subject-activity-action.md](contracts-01.md) |
| [RedactModelAttributesAction](contracts-01.md) | `Modules\Activity\Actions\RedactModelAttributesAction` | [redact-model-attributes-action.md](contracts-01.md) |
| [LogModelCreatedAction](contracts-01.md) | `Modules\Activity\Actions\LogModelCreatedAction` | [log-model-created-action.md](contracts-01.md) |
| [LogModelUpdatedAction](contracts-01.md) | `Modules\Activity\Actions\LogModelUpdatedAction` | [log-model-updated-action.md](contracts-01.md) |
| [LogModelDeletedAction](contracts-01.md) | `Modules\Activity\Actions\LogModelDeletedAction` | [log-model-deleted-action.md](contracts-01.md) |
| [LogUserLoginAction](contracts-01.md) | `Modules\Activity\Actions\LogUserLoginAction` | [log-user-login-action.md](contracts-01.md) |
| [LogUserLogoutAction](contracts-01.md) | `Modules\Activity\Actions\LogUserLogoutAction` | [log-user-logout-action.md](contracts-01.md) |
| [RestoreActivityAction](contracts-01.md) | `Modules\Activity\Actions\RestoreActivityAction` | [restore-activity-action.md](contracts-01.md) |
| [ActivityMaintenanceAction](contracts-01.md) | `Modules\Activity\Actions\ActivityMaintenanceAction` | [activity-maintenance-action.md](contracts-01.md) |
| [ApplyActivityConfigAction](contracts-01.md) | `Modules\Activity\Actions\Config\ApplyActivityConfigAction` | [apply-activity-config-action.md](contracts-01.md) |

## Query del registro

| Contratto | Action | File |
|---|---|---|
| [GetUserActivitiesAction](contracts-01.md) | `Modules\Activity\Actions\Query\GetUserActivitiesAction` | [get-user-activities-action.md](contracts-01.md) |
| [GetActivitiesByTypeAction](contracts-01.md) | `Modules\Activity\Actions\Query\GetActivitiesByTypeAction` | [get-activities-by-type-action.md](contracts-01.md) |
| [GetRecentActivitiesAction](contracts-01.md) | `Modules\Activity\Actions\Query\GetRecentActivitiesAction` | [get-recent-activities-action.md](contracts-01.md) |
| [GetActivityStatisticsAction](contracts-01.md) | `Modules\Activity\Actions\Query\GetActivityStatisticsAction` | [get-activity-statistics-action.md](contracts-01.md) |
| [GetSubjectActivityLogAction](contracts-01.md) | `Modules\Activity\Actions\Query\GetSubjectActivityLogAction` | [get-subject-activity-log-action.md](contracts-01.md) |
| [GetModelActivitiesAction](contracts-01.md) | `Modules\Activity\Actions\Query\GetModelActivitiesAction` | [get-model-activities-action.md](contracts-01.md) |

## Schema e pulizia

| Contratto | Action | File |
|---|---|---|
| [CheckActivityLogWritableAction](contracts-01.md) | `Modules\Activity\Actions\Schema\CheckActivityLogWritableAction` | [check-activity-log-writable-action.md](contracts-01.md) |
| [IsActivityLogSchemaWritableAction](contracts-01.md) | `Modules\Activity\Actions\Schema\IsActivityLogSchemaWritableAction` | [is-activity-log-schema-writable-action.md](contracts-01.md) |

## Visualizzatore e download dei log

| Contratto | Action | File |
|---|---|---|
| [AuthorizeLogAccessAction](contracts-01.md) | `Modules\Activity\Actions\Log\AuthorizeLogAccessAction` | [authorize-log-access-action.md](contracts-01.md) |
| [GetLogDirectoryAction](contracts-01.md) | `Modules\Activity\Actions\Log\GetLogDirectoryAction` | [get-log-directory-action.md](contracts-01.md) |
| [GetLogFilePathAction](contracts-01.md) | `Modules\Activity\Actions\Log\GetLogFilePathAction` | [get-log-file-path-action.md](contracts-01.md) |
| [BuildLogViewerStateAction](contracts-01.md) | `Modules\Activity\Actions\Log\BuildLogViewerStateAction` | [build-log-viewer-state-action.md](contracts-01.md) |
| [ListLogFilesAction](contracts-01.md) | `Modules\Activity\Actions\Log\ListLogFilesAction` | [list-log-files-action.md](contracts-01.md) |
| [BuildLogFileTreeAction](contracts-01.md) | `Modules\Activity\Actions\Log\BuildLogFileTreeAction` | [build-log-file-tree-action.md](contracts-01.md) |
| [ReadLogTailAction](contracts-01.md) | `Modules\Activity\Actions\Log\ReadLogTailAction` | [read-log-tail-action.md](contracts-01.md) |
| [ParseLogEntriesAction](contracts-01.md) | `Modules\Activity\Actions\Log\ParseLogEntriesAction` | [parse-log-entries-action.md](contracts-01.md) |
| [FilterLogEntriesAction](contracts-01.md) | `Modules\Activity\Actions\Log\FilterLogEntriesAction` | [filter-log-entries-action.md](contracts-01.md) |
| [DownloadLogFileAction](contracts-01.md) | `Modules\Activity\Actions\Log\DownloadLogFileAction` | [download-log-file-action.md](contracts-01.md) |

## Note

- Le decisioni dietro i contratti stanno in [../adr/](decisions-01.md).
- Il template per un nuovo contratto e' [_template.md](contracts-01.md); il formato e' descritto in [README.md](contracts-01.md).


---

## Fonte: `docs/contracts/is-activity-log-schema-writable-action.md`

---
title: "Contratto — IsActivityLogSchemaWritableAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Schema\\IsActivityLogSchemaWritableAction"
qmd: "contract IsActivityLogSchemaWritableAction activity log schema scrivibile attribute_changes Spatie v4 registrazione utente ACT-SCHEMA-IS"
---

# IsActivityLogSchemaWritableAction

Verifica che la tabella `activity_log` esista e abbia la colonna `attribute_changes`, richiesta da Spatie activitylog v4+. Usata dalla registrazione utente per decidere se scrivere il log.

## Input

- Nessuno. Legge `activitylog.enabled`, `activitylog.database_connection`, `activitylog.table_name`, `database.default`.

## Output

- `bool`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-SCHEMA-IS-INV-1 | Con `activitylog.enabled` falso restituisce `false` senza interrogare lo schema. Limite noto: il test asserisce `false`; che lo schema non sia interrogato non è asserito. | ACT-SCHEMA-IS-INV-1 |
| ACT-SCHEMA-IS-INV-2 | `true` solo se la tabella esiste e ha `attribute_changes` sulla connessione risolta. | — (non dimostrato) |
| ACT-SCHEMA-IS-INV-3 | Connessione vuota o non stringa: `database.default`, o `mysql`. Tabella vuota: `activity_log`. | — (non dimostrato) |

## Effetti collaterali

Sola lettura dello schema. Nessuna scrittura.

## Errori

- Nessuno dichiarato; errori di connessione si propagano.

## Non fa

- Non crea né migra la tabella.
- Duplica la logica di `CheckActivityLogWritableAction` (vedi report).



---

## Fonte: `docs/contracts/list-log-files-action.md`

---
title: "Contratto — ListLogFilesAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Log\\ListLogFilesAction"
qmd: "contract ListLogFilesAction activity log elenco file ricorsivo storage logs symlink limite 1000 ACT-LOGLIST"
---

# ListLogFilesAction

Elenca in modo ricorsivo i file `*.log` sotto la cartella dei log, dal più recente al più vecchio.

## Input

- `?string $baseDirectory = null`: cartella da esplorare; `null` usa `storage/logs`.
- `int $limit = 1000`: numero massimo di file; il valore effettivo è `max(1, $limit)`.

## Output

- `list<LogFileData>`: `path` relativo con `/`, `name`, `directory`, `size`, `modifiedAt`; ordinati per `modifiedAt` decrescente, poi per `path`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGLIST-INV-1 | Solo file il cui nome corrisponde a `*.log`; file nascosti (dot) ignorati. | ACT-LOGLIST-INV-1 |
| ACT-LOGLIST-INV-2 | Un file il cui percorso reale (link risolti) non inizia con la cartella base è scartato. | ACT-LOGLIST-INV-2 |
| ACT-LOGLIST-INV-3 | Se la cartella base non esiste, l'Action restituisce `[]` senza eccezione. | ACT-LOGLIST-INV-3 |
| ACT-LOGLIST-INV-4 | Sono restituiti al massimo `limit` file. Limite noto: che il taglio tenga i più recenti non è asserito (il test del limite non fissa le date; l'ordine per data è provato a parte, senza limite). | ACT-LOGLIST-INV-4 |

## Effetti collaterali

- Lettura ricorsiva del filesystem. Nessuna scrittura.

## Errori

- Nessuno verso il chiamante: `InvalidLogFileException` diventa `[]`.

## Non fa

- Non filtra per nome o cartella e non pagina (commento `ponytail`).
- Un elenco vuoto non distingue "nessun log" da "cartella mancante".



---

## Fonte: `docs/contracts/log-activity-action.md`

---
title: "Contratto — LogActivityAction"
type: contract
module: Activity
owner: Activity
status: accepted
created: 2026-11-24
updated: 2026-11-26
action: "Modules\Activity\Actions\LogActivityAction"
tags: [contract, action, activity-log, audit]
qmd: "contract LogActivityAction activity activity_log causer subject properties type description"
related:
  - ../adr/0002-activity-models-on-dedicated-connection.md
  - ../../app/Actions/LogActivityAction.php
  - ../../tests/Unit/Actions/LogActivityActionConstructorTest.php
  - ../../tests/Unit/Actions/LogActivityActionExecuteValidationTest.php
---

# LogActivityAction

Scrive una riga in `activity_log` (modello `Modules\Activity\Models\Activity`, connessione `activity`). E' il mattone di `LogModel*Action`, `LogUser*Action` e dell'adapter `ActivityLogger`. Si costruisce con `new`, non con `app()`.

Test: `cd laravel && vendor/bin/pest Modules/Activity/tests/Unit/Actions/LogActivityActionConstructorTest.php Modules/Activity/tests/Unit/Actions/LogActivityActionExecuteValidationTest.php`.

## Input

- Costruttore: `string $type` (non vuoto), `?Model $user` (il causer, deve essere `UserContract`), `?Model $subject`, `?array $properties`, `?string $description`.
- `execute()`: nessun argomento.

## Output

- L'`Activity` creata.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACTIVITY-LOG-INV-1 | `$type` vuoto lancia `InvalidArgumentException('Type cannot be empty')` nel costruttore. | ACTIVITY-LOG-INV-1 |
| ACTIVITY-LOG-INV-2 | Un `$user` non nullo che non e' `UserContract` lancia `InvalidArgumentException('User must implement UserContract')` in `execute()`. | ACTIVITY-LOG-INV-2 |
| ACTIVITY-LOG-INV-3 | `causer_id` e' l'id dell'utente passato; senza utente e' `Auth::id()` solo se int o stringa. `causer_type` e' la classe dell'utente passato, altrimenti `null`. | — (non dimostrato) |
| ACTIVITY-LOG-INV-4 | `description` di default `Activity: <type>`; `log_name` e `event` valgono il tipo. | — (non dimostrato) |

## Effetti collaterali

- `INSERT` in `activity_log` tramite `Activity::typedQuery()->create()`. Nessuna transazione esplicita, nessun evento dispatchato dall'Action.

## Errori

- `InvalidArgumentException` (INV-1, INV-2). Gli errori di database si propagano.
- Errori del DB (tabella mancante, colonna `attribute_changes` assente con Spatie v4+) escono: chi scrive in un contesto che non deve fallire (registrazione utente) verifica prima con `IsActivityLogSchemaWritableAction`.

## Non fa

- Non redige le `properties` (lo fanno le Action `LogModel*`; `RedactModelAttributesAction` esiste ma nessuna Action la chiama oggi: debito — `LogModelUpdatedAction` passa `getOriginal()` e `getAttributes()` interi, password e token compresi).
- Non verifica che la classe del subject esista.
- Non controlla `activitylog.enabled` e non accoda: scrive in modo sincrono nella richiesta corrente.
- Incoerenze note: `causer_id` puo' valorizzarsi da `Auth::id()` con `causer_type = null` (INV-3), e l'attivita' non compare in `GetUserActivitiesAction`; `log_name` vale il tipo qui mentre `Actions\ActivityLogger::log()` e `RecordSubjectActivityAction` usano `default`.

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/LogActivityAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/contracts/log-model-created-action.md`

---
title: "Contratto — LogModelCreatedAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\LogModelCreatedAction"
qmd: "contract LogModelCreatedAction activity evento created modello attributi non redatti password ACT-MCREATE"
---

# LogModelCreatedAction

Registra l'evento `created` di un modello Eloquent con i suoi attributi.

## Input

- Costruttore: `?Model $model`, `?Model $user`. `execute(?Model $model = null)`: se passato, prevale sul costruttore.

## Output

- `Activity` con `event = 'created'`, `description = '<Basename> created'`, `properties = ['attributes' => getAttributes()]`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-MCREATE-INV-1 | Senza modello lancia `InvalidArgumentException('A model is required')`. | — (non dimostrato) |
| ACT-MCREATE-INV-2 | Il tipo è `created`; l'utente è considerato solo se è un `Model`. | — (non dimostrato) |
| ACT-MCREATE-INV-3 | Gli attributi sono salvati così come sono in `getAttributes()`, senza redazione. | — (non dimostrato) |

## Effetti collaterali

- Un `INSERT` in `activity_log` tramite `LogActivityAction`.

## Errori

- `InvalidArgumentException` (INV-1).

## Non fa

- Non redige password, `remember_token` o campi 2FA: `RedactModelAttributesAction` non è chiamata. Gli attributi finiscono in `properties` in chiaro (vedi report).



---

## Fonte: `docs/contracts/log-model-deleted-action.md`

---
title: "Contratto — LogModelDeletedAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\LogModelDeletedAction"
qmd: "contract LogModelDeletedAction activity evento deleted modello attributi non redatti ACT-MDELETE"
---

# LogModelDeletedAction

Registra l'evento `deleted` di un modello Eloquent con i suoi attributi.

## Input

- Costruttore: `?Model $model`, `?Model $user`. `execute(?Model $model = null)`: se passato, prevale sul costruttore.

## Output

- `Activity` con `event = 'deleted'`, `description = '<Basename> deleted'`, `properties = ['attributes' => getAttributes()]`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-MDELETE-INV-1 | Senza modello lancia `InvalidArgumentException('A model is required')`. | — (non dimostrato) |
| ACT-MDELETE-INV-2 | Il tipo è `deleted`; l'utente è considerato solo se è un `Model`. | — (non dimostrato) |
| ACT-MDELETE-INV-3 | Gli attributi sono salvati senza redazione. | — (non dimostrato) |

## Effetti collaterali

- Un `INSERT` in `activity_log` tramite `LogActivityAction`. Il modello non viene modificato.

## Errori

- `InvalidArgumentException` (INV-1).

## Non fa

- Non distingue cancellazione soft da fisica.
- Non redige gli attributi sensibili (vedi `redact-model-attributes-action.md`).



---

## Fonte: `docs/contracts/log-model-updated-action.md`

---
title: "Contratto — LogModelUpdatedAction"
type: contract
module: Activity
owner: Activity
status: accepted
created: 2026-11-24
updated: 2026-11-26
action: "Modules\Activity\Actions\LogModelUpdatedAction"
tags: [contract, action, activity, gdpr]
qmd: "contratto log model updated action activity evento updated modello old new changes redazione segreti"
related:
  - ../../app/Actions/LogModelUpdatedAction.php
  - ../../tests/Unit/Actions/LogModelUpdatedActionTest.php
  - ../../tests/Unit/Actions/LogModelActionsRedactSecretsTest.php
---

# LogModelUpdatedAction

Registra l'evento `updated` di un modello Eloquent con valori precedenti, nuovi e modificati. Le sorelle `LogModelCreatedAction` e `LogModelDeletedAction` seguono la stessa regola sui segreti. Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`.

## Input

- Costruttore: `?Model $model`, `?Model $user` (il causer, facoltativo). `execute(?Model $model = null)`: se passato, prevale sul costruttore; senza modello: `InvalidArgumentException`.

## Output

- `Activity` con `event = 'updated'`, `description = '<ClasseBase> updated'`, `properties = ['old' => ..., 'new' => ..., 'changes' => ...]` (da `getOriginal()`, `getAttributes()`, `getChanges()`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACTIVITY-MODEL-LOG-INV-1 | `old`, `new` e `changes` passano da `RedactModelAttributesAction`: mai `password`, `remember_token`, `two_factor_secret`, `two_factor_recovery_codes`. Vale anche per created e deleted. | ACTIVITY-MODEL-LOG-INV-1 |
| ACTIVITY-MODEL-LOG-INV-2 | Senza modello lancia `InvalidArgumentException('A model is required')`. Limite noto: `LogModelUpdatedActionTest.php` non asserisce questa eccezione. | — (non dimostrato) |
| ACTIVITY-MODEL-LOG-INV-3 | `changes` e' quello che il modello espone al momento della chiamata: l'Action e' valida se chiamata dopo il `save()`. | — (non dimostrato) |

## Effetti collaterali

- Un `INSERT` in `activity_log` tramite `LogActivityAction` (connessione `activity`). Il modello non viene modificato.

## Errori

- `InvalidArgumentException('A model is required')` (INV-2).

## Non fa

- Non decide quando viene chiamata ne' quali modelli loggare: lo fa chi la invoca (observer, listener).
- Non toglie altri dati personali oltre ai segreti elencati (email e nome restano); per aggiungerne si estende `RedactModelAttributesAction`, non si filtra qui.

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/LogModelUpdatedAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/contracts/log-user-login-action.md`

---
title: "Contratto — LogUserLoginAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\LogUserLoginAction"
qmd: "contract LogUserLoginAction activity evento login utente causer subject ACT-LOGIN"
---

# LogUserLoginAction

Registra il login di un utente. Il soggetto e il causer sono l'utente stesso.

## Input

- Costruttore: `?UserContract $user`. `execute(?UserContract $user = null)`: se passato, prevale sul costruttore.

## Output

- `Activity` con `event = 'login'`, `description = 'User logged in'`, `subject` e `causer` = l'utente.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGIN-INV-1 | Se l'utente risolto non è un `Model` lancia `InvalidArgumentException('User must implement UserContract and extend Model')`. | — (non dimostrato) |
| ACT-LOGIN-INV-2 | Il tipo è `login`; `subject_type` è la classe dell'utente. | — (non dimostrato) |

## Effetti collaterali

- Un `INSERT` in `activity_log` tramite `LogActivityAction`.

## Errori

- `InvalidArgumentException` (INV-1).

## Non fa

- Non verifica le credenziali né decide se l'accesso è avvenuto: registra soltanto.
- Il listener che la chiama non è in questo contract.



---

## Fonte: `docs/contracts/log-user-logout-action.md`

---
title: "Contratto — LogUserLogoutAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\LogUserLogoutAction"
qmd: "contract LogUserLogoutAction activity evento logout utente causer subject ACT-LOGOUT"
---

# LogUserLogoutAction

Registra il logout di un utente. Il soggetto e il causer sono l'utente stesso.

## Input

- Costruttore: `?UserContract $user`. `execute(?UserContract $user = null)`: se passato, prevale sul costruttore.

## Output

- `Activity` con `event = 'logout'`, `description = 'User logged out'`, `subject` e `causer` = l'utente.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGOUT-INV-1 | Se l'utente risolto non è un `Model` lancia `InvalidArgumentException('User must implement UserContract and extend Model')`. | — (non dimostrato) |
| ACT-LOGOUT-INV-2 | Il tipo è `logout`; `subject_type` è la classe dell'utente. | — (non dimostrato) |

## Effetti collaterali

- Un `INSERT` in `activity_log` tramite `LogActivityAction`.

## Errori

- `InvalidArgumentException` (INV-1).

## Non fa

- Non invalida la sessione.
- Il listener che la chiama non è in questo contract.



---

## Fonte: `docs/contracts/mask-log-pii-action.md`

---
title: "Contratto — MaskLogPiiAction"
type: contract
module: Activity
owner: Activity
status: accepted
created: 2026-12-16
updated: 2026-12-16
action: "Modules\\Activity\\Actions\\Log\\MaskLogPiiAction"
tags: [contract, action, log-viewer, pii, privacy]
qmd: "contract MaskLogPiiAction activity log viewer mascheramento PII fail-closed email telefoni token issue 49"
related:
  - build-log-viewer-state-action.md
  - download-log-file-action.md
  - ../../app/Actions/Log/MaskLogPiiAction.php
  - ../../tests/Unit/Actions/Log/MaskLogPiiActionTest.php
---

# MaskLogPiiAction

Maschera dati personali e segreti nel testo dei log prima che esca dal server
(pagina LogViewer e download), issue laraxot/module_quaeris_fila5#49.

## Configurazione fail-closed

- `activity.log_viewer.mask_pii`, env `ACTIVITY_LOG_MASK_PII`, difetto attivo.
- Solo un falso esplicito disattiva: `false`, `0`, `'false'`, `'0'`, `'no'`, `'off'`.
- Refuso, chiave assente, `null`, tipo inatteso: resta mascherato.
- Se una regex fallisce, l'intero testo diventa `[masked]`: mai il grezzo.

## Cosa maschera

Valori di `password`/`secret`/`token`/`api_key`/`authorization` (incluso
`Bearer`), email, IBAN, codice fiscale, carte a 4 gruppi, telefoni
internazionali e italiani (con e senza separatori), IPv4.

Terzo giro (QA avversaria, test negativi prima del fix): la primitiva vive
in `Modules\Xot\Actions\Log\MaskLogPiiAction` e Activity la estende,
perche' anche `Xot\LogResource` mostra contenuto di log e col grezzo era la
scorciatoia che vanificava il mascheramento. Coperti anche: chiavi composte
(`access_token`, `client_secret`, `x-api-key`, camelCase, `session_id`,
cookie di sessione), `Authorization: Basic` e Digest, segreti tra
virgolette con spazi, credenziali in URL, email URL-encoded, IBAN
minuscolo, carte continue e Amex, IPv6, JWT, chiavi con prefisso noto
(AWS/GitHub/Slack/Stripe/Google), blocchi PEM, telefoni continui con
prefisso e fissi senza separatori. Ripiego config per host senza Activity:
`xot.log_viewer.mask_pii`.

## Limiti dichiarati

Filtro su pattern, non anonimizzazione: nomi propri, indirizzi postali e
formati esotici possono restare. L'accesso resta limitato
(`AuthorizeLogAccessAction`). Rovescio fail-closed: un id di 10 cifre che
inizia per 3 e' mascherato come cellulare. Timestamp, livelli e stack trace
restano leggibili (test dedicato).

## Segregazione

Il mascheramento avviene prima di ricerca e filtro in
`BuildLogViewerStateAction` (niente oracolo sulla presenza di un valore
grezzo), vale per il download completo (`DownloadLogFileAction`, streaming
riga per riga, nome file scaricato mascherato, riga oltre 256 KiB come
segnaposto) e per la coda mostrata da `Xot\LogResource`
(`LogMutators::getFileContent()`). Lo stato della pagina non porta il
contenuto grezzo della coda, solo i metadati. Nessuna via restituisce il
grezzo con la configurazione di difetto.

Residuo dichiarato: i nomi dei file nell'albero della pagina restano nel
payload Livewire (servono a selezionare il file); mascherare solo il testo
visibile non li toglierebbe dalla sorgente HTML. Servirebbero id opachi:
decisione separata.


---

## Fonte: `docs/contracts/parse-log-entries-action.md`

---
title: "Contratto — ParseLogEntriesAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Log\\ParseLogEntriesAction"
qmd: "contract ParseLogEntriesAction activity log parsing voci Monolog formato data livello stack trace ACT-LOGPARSE"
---

# ParseLogEntriesAction

Divide il testo di un log nel formato Monolog di Laravel in voci. Funzione pura.

## Input

- `string $text`: testo grezzo, per esempio la coda letta da `ReadLogTailAction`.

## Output

- `list<LogEntryData>`: per ogni voce `timestamp`, `environment`, `level`, `message`, `body` (corpo con `rtrim`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGPARSE-INV-1 | Ogni riga `[data ora] ambiente.LIVELLO:` apre una voce; le righe successive (stack trace, contesto) restano nella stessa voce. | ACT-LOGPARSE-INV-1 |
| ACT-LOGPARSE-INV-2 | Le righe iniziali senza intestazione formano una voce grezza con `timestamp`, `environment`, `level` null. | ACT-LOGPARSE-INV-2 |
| ACT-LOGPARSE-INV-3 | Testo vuoto o solo righe vuote iniziali: nessuna voce vuota; righe finali vuote rimosse. | ACT-LOGPARSE-INV-3 |
| ACT-LOGPARSE-INV-4 | `\r\n` e `\r` sono normalizzati a `\n`. | ACT-LOGPARSE-INV-4 |
| ACT-LOGPARSE-INV-5 | Il livello è salvato in maiuscolo. | ACT-LOGPARSE-INV-5 |

## Effetti collaterali

Nessuno.

## Errori

- Nessuno dichiarato. `Safe\preg_match` lancerebbe in caso di errore della regex (non atteso con il pattern fisso).

## Non fa

- Non decodifica il JSON del contesto.
- Non valida la data né distingue gli ambienti.



---

## Fonte: `docs/contracts/read-log-tail-action.md`

---
title: "Contratto — ReadLogTailAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Log\\ReadLogTailAction"
qmd: "contract ReadLogTailAction activity log lettura coda file byte limite 4 MiB UTF-8 riga parziale ACT-LOGTAIL"
---

# ReadLogTailAction

Legge solo gli ultimi N byte di un file di log, senza caricarlo intero in memoria.

## Input

- `string $absolutePath`: percorso assoluto già risolto da `GetLogFilePathAction`.
- `int $maxBytes = 262144` (256 KiB): richiesta; il valore effettivo è limitato tra 1024 byte e 4 MiB.

## Output

- `LogTailData`: `content` (UTF-8 valido), `size` (dimensione del file), `bytesRead`, `truncated` (true se la coda è solo una parte del file).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGTAIL-INV-1 | Non si legge mai più di `min(max(maxBytes, 1024), 4 MiB)` byte, anche se richiesto di più. | ACT-LOGTAIL-INV-1 |
| ACT-LOGTAIL-INV-2 | Se il file è più grande della finestra si legge la coda; se il blocco contiene un a capo, la prima riga parziale è scartata. | ACT-LOGTAIL-INV-2 |
| ACT-LOGTAIL-INV-3 | File vuoto: `content=''`, `size=0`, `truncated=false`, nessuna lettura. | ACT-LOGTAIL-INV-3 |
| ACT-LOGTAIL-INV-4 | I byte non UTF-8 sono ripuliti con `mb_scrub`. | ACT-LOGTAIL-INV-4 |
| ACT-LOGTAIL-INV-5 | File inesistente o non leggibile: `RuntimeException` con messaggio generico, prima di qualsiasi lettura. Limite noto: il test asserisce solo il tipo `RuntimeException`, non il messaggio. | ACT-LOGTAIL-INV-5 |

## Effetti collaterali

- Lettura del file (`filesize`, `fopen` in `rb`, `fseek`, `stream_get_contents`); handle chiuso in `finally`.
- Nessuna scrittura.

## Errori

- `RuntimeException` per file mancante, non leggibile o non posizionabile. Il messaggio non contiene il percorso.

## Non fa

- Non cerca nel file intero: ricerca e filtri valgono solo sulla finestra letta.
- Se il blocco letto non contiene alcun a capo, la prima riga resta parziale (il codice tiene il blocco così com'è).
- `bytesRead` è la lunghezza del contenuto dopo il taglio della prima riga, non dei byte letti dal disco.



---

## Fonte: `docs/contracts/record-subject-activity-action.md`

---
title: "Contratto — RecordSubjectActivityAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\RecordSubjectActivityAction"
qmd: "contract RecordSubjectActivityAction activity registrazione evento soggetto classe id senza istanza modello ACT-RECSUBJ"
---

# RecordSubjectActivityAction

Registra un evento su un soggetto identificato da classe e id, senza bisogno di un'istanza del modello.

## Input

- `class-string $subjectType`, `int|string $subjectId`, `string $event`, `?array $properties = null`, `?string $description = null`.

## Output

- `Activity` creata.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-RECSUBJ-INV-1 | Crea una riga con `subject_type`, `subject_id`, `event`, `properties`, `log_name = 'default'`; la descrizione di default è `<Basename> <event>`. | — (non dimostrato) |
| ACT-RECSUBJ-INV-2 | Non valorizza `causer_type` né `causer_id`, anche se c'è un utente autenticato. | — (non dimostrato) |

## Effetti collaterali

- Un `INSERT` in `activity_log` tramite `Activity::typedQuery()->create()`.

## Errori

- Nessuno dichiarato; errori di database si propagano.

## Non fa

- Non verifica che `$subjectType` sia una classe esistente né che `$subjectId` appartenga a un modello.
- Non redige `properties`.



---

## Fonte: `docs/contracts/redact-model-attributes-action.md`

---
title: "Contratto — RedactModelAttributesAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\RedactModelAttributesAction"
qmd: "contract RedactModelAttributesAction activity redazione attributi sensibili password remember_token two_factor non applicata ACT-REDACT"
---

# RedactModelAttributesAction

Rimuove dagli attributi di un modello le chiavi sensibili prima della persistenza nel log attività.

## Input

- `array<string, mixed> $attributes`.

## Output

- `array<string, mixed>`: l'array senza le chiavi `password`, `remember_token`, `two_factor_secret`, `two_factor_recovery_codes`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-REDACT-INV-1 | Rimuove esattamente le quattro chiavi di primo livello, con confronto case-sensitive. Limite noto: nessun test prova che il confronto sia case-sensitive. | ACT-REDACT-INV-1 |
| ACT-REDACT-INV-2 | Non modifica l'array in ingresso. | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- Nessuno.

## Non fa

- Stato: nessun chiamante di produzione. `LogModelCreatedAction`, `LogModelUpdatedAction` e `LogModelDeletedAction` salvano gli attributi senza passare da qui, quindi le chiavi sensibili finiscono in `activity_log.properties`. Da correggere o da confermare come scelta (vedi report).
- Non redige chiavi annidate (es. dentro `properties` o JSON).



---

## Fonte: `docs/contracts/restore-activity-action.md`

---
title: "Contratto — RestoreActivityAction"
type: contract
module: Activity
owner: Activity
status: accepted
created: 2026-11-24
updated: 2026-11-26
action: "Modules\Activity\Actions\RestoreActivityAction"
tags: [contract, action, activity-log, restore]
qmd: "contract RestoreActivityAction activity ripristino record valori precedenti update fillable pagina log"
related:
  - ../../app/Actions/RestoreActivityAction.php
  - ../../app/Filament/Pages/ListLogActivities.php
  - ../../tests/Unit/Actions/RestoreActivityActionExecuteTest.php
---

# RestoreActivityAction

Riporta un record ai valori che aveva prima di una modifica, presi dalle `properties.old` di un'attivita'. Chiamata dalla pagina `ListLogActivities` (`app/Filament/Pages/ListLogActivities.php`, azione «ripristina» sulla cronologia di un record; sorgente `app/Actions/RestoreActivityAction.php`).

Test: `cd laravel && vendor/bin/pest Modules/Activity/tests/Unit/Actions/RestoreActivityActionExecuteTest.php`.

## Input

- `Model $record`: il record da aggiornare.
- `array<string, mixed> $oldProperties`: i valori da riportare, non vuoto.

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACTIVITY-RESTORE-INV-1 | Il record riceve un solo `update()` con esattamente i valori passati: valgono `$fillable` e `$guarded` del modello. | ACTIVITY-RESTORE-INV-1 |
| ACTIVITY-RESTORE-INV-2 | Valori vuoti: eccezione prima di toccare il record (`Assert::notEmpty`). | ACTIVITY-RESTORE-INV-2 |
| ACTIVITY-RESTORE-INV-3 | Un errore dell'update esce come `Exception('Restore failed: <messaggio>')`, con codice `(int) getCode()` e l'eccezione originale come `previous`. | ACTIVITY-RESTORE-INV-3 |

## Effetti collaterali

- `UPDATE` del record di dominio: scattano eventi Eloquent, observer e, se il modello usa `LogsActivity`, una nuova attivita'. Nessuna transazione esplicita.

## Errori

- `Webmozart\Assert\InvalidArgumentException` per valori vuoti.
- `Exception('Restore failed: ...')` per errori di update (un codice SQL stringa diventa `0`).

## Non fa

- Non controlla i permessi: li controlla la pagina (`canRestoreActivity()`).
- Non filtra i campi: campi sensibili presenti nelle `properties` (password, token) verrebbero riscritti; l'`update` rispetta solo `$fillable`/`$guarded` del modello. La pulizia è del chiamante.
- Non apre transazioni.
- Non ripristina record cancellati con SoftDeletes: aggiorna solo record esistenti.

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/RestoreActivityAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).
