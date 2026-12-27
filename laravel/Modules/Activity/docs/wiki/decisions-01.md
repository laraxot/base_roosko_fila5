# decisions-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/adr/0000-template.md`

---
status: proposed            # proposed | accepted | rejected | deprecated | superseded by NNNN
date: YYYY-MM-DD
decision-makers:
qmd: "0000 template adr MADR harness NNNN-slug"
---

<!-- File: docs/adr/NNNN-titolo-con-trattini.md · formato MADR breve (harness).
     Il basename DEVE iniziare con NNNN- (es. 0001-...). Eccezioni: README.md, INDEX.md, 0000-template.md.
     Scrivi un ADR solo se la decisione è difficile da invertire, sorprendente e frutto di un trade-off reale. -->

# <!-- Titolo: il problema risolto e la soluzione scelta -->

## Context and Problem Statement

<!-- 2-3 frasi. Chiudi con la domanda a cui la decisione risponde. -->

## Decision Drivers

- <!-- forza o vincolo che pesa sulla scelta -->

## Considered Options

- <!-- opzione 1 -->
- <!-- opzione 2 -->

## Decision Outcome

Scelta: **<!-- opzione -->**, perché <!-- driver che la giustifica -->.

### Consequences

- Buono, perché <!-- … -->
- Cattivo, perché <!-- … -->

### Confirmation

<!-- Come si controlla che il codice rispetti la decisione: un test, un controllo automatico, una voce di revisione. -->


---

## Fonte: `docs/adr/0001-activity-audit-is-append-oriented.md`

---
status: accepted
module: Activity
title: "ADR — L'audit delle attività è append-oriented"
type: decision
status: accepted
module: Activity
tags: [adr, activity, audit]
created: 2026-11-23
updated: 2026-12-09
qmd: "activity adr audit attività append-oriented contesto decisione driver alternative scartate conseguenze conferma verifica activity-audit-is-append-oriented"
---

# L'audit delle attività è append-oriented

## Contesto

Activity conserva eventi, snapshot e attività per ricostruire cosa è accaduto a un soggetto.

## Decisione

Le registrazioni di audit si producono tramite le Actions e i recorder del modulo; la cronologia non viene riscritta per correggere una visualizzazione.

## Driver della decisione

- Conservare una cronologia verificabile.

## Alternative scartate

- Usare il log applicativo come unica fonte.
- Aggiornare gli eventi storici quando cambia una label.

## Conseguenze

La cronologia resta affidabile e interrogabile; le viste devono interpretare gli eventi senza mutare la fonte storica.

## Conferma

Verificare recorder, policy e test di registrazione prima di cambiare lo schema dell'audit.

- `cd laravel && vendor/bin/pest Modules/Activity/tests/Unit/Actions/LogActivityActionTest.php` e i test gemelli
  `LogModelCreatedActionTest.php`, `LogModelUpdatedActionTest.php`, `LogModelDeletedActionTest.php`,
  `LogUserLoginActionTest.php` nella stessa cartella (`Modules/Activity/tests/Unit/Actions/LogActivityActionTest.php`,
  `Modules/Activity/tests/Unit/Actions/LogModelUpdatedActionTest.php`): coprono la registrazione tramite le Action.
- Policy: `Modules/Activity/tests/Unit/ActivityPolicyTest.php` (permessi `activity.update`, `activity.delete`, `activity.restore`).
- Solo revisione, nessun test lo dimostra: `rg -n '(->|::)(update|upsert|save)\(' laravel/Modules/Activity/app --glob '*.php'`
  trova solo `LogoutListener` (un `save()` su un `Activity` appena creato) e `RestoreActivityAction`, che aggiorna il record
  del soggetto con `properties.old`, non la riga del log. Ogni nuovo punto che modifica una riga di `activity_log` va giustificato qui.
- La pulizia per anzianita' (`Modules/Activity/app/Actions/ActivityMaintenanceAction.php`) cancella righe vecchie: e' retention,
  non riscrittura della cronologia.


---

## Fonte: `docs/adr/0002-activity-models-on-dedicated-connection.md`

---
title: "ADR — I modelli di Activity usano la connessione 'activity', mai quella di default"
type: decision
status: accepted
module: Activity
tags: [adr, activity, database, connection, multi-tenant, testing]
created: 2026-11-24
updated: 2026-12-22
related:
  - ../../app/Models/BaseModel.php
  - ../../app/Models/Activity.php
  - ../../../Tenant/app/Providers/TenantServiceProvider.php
  - ../../tests/Unit/BaseModelTest.php
qmd: "activity models on dedicated connection modelli"
decision-makers: [team back office]
---

# ADR: i modelli di Activity usano la connessione `activity`

## Contesto

- Ogni modulo ha una connessione col proprio nome: `TenantServiceProvider::aliasModuleConnectionsToDefault()` registra
  `DB::extend('<modulo>')`, che è un alias della connessione di default finché la configurazione è la stessa e apre un
  database separato quando il progetto lo configura.
- Il log delle attività cresce più di ogni altra tabella (una riga per create/update/delete, login, logout) e contiene
  dati personali: un progetto può volerlo in un database a parte.
- I test transazionali annullano solo le connessioni elencate: `tests/TestCase.php` ha
  `$connectionsToTransact = ['sqlite', 'activity', 'user']`.
- Un agente che "semplifica" vede `protected $connection = 'activity'` come ridondante e lo toglie o lo mette a `null`
  (documentato in nota `docs/basemodel-connection-why-activity-not-null.md`, cancellata nel commit `ff38a275` del repo del modulo e recuperabile con `git -C laravel/Modules/Activity show ff38a275^:docs/basemodel-connection-why-activity-not-null.md`).

Domanda: su quale connessione stanno `Activity`, `Snapshot`, `StoredEvent` e i modelli del modulo?

## Driver della decisione

- Il log delle attività cresce più di ogni altra tabella e contiene dati personali: un progetto può volerlo in un database a parte.
- Ogni modulo ha una connessione col proprio nome, alias della default finché la configurazione coincide (`TenantServiceProvider::aliasModuleConnectionsToDefault()`).
- I test transazionali annullano solo le connessioni elencate: `tests/TestCase.php` riga 61 ha `['sqlite', 'activity', 'user']`.
- Chi «semplifica» vede `protected $connection = 'activity'` come ridondante e lo toglie (documentato nella nota `basemodel-connection-why-activity-not-null.md`, cancellata nel commit `ff38a275`).

## Alternative scartate

- `$connection = null`: tutto sulla default; si perde la possibilità di separare il log e, nei test, le scritture su
  una connessione non transatta restano nel database.
- Connessione letta da config (`activitylog.database_connection`): è la via di Spatie, ma vale solo per i suoi modelli e
  il default (`ACTIVITY_LOGGER_DB_CONNECTION` vuoto) è la connessione di default, non quella del modulo.

## Decisione

- `app/Models/BaseModel.php`, `Activity.php`, `Snapshot.php`, `StoredEvent.php` dichiarano `protected $connection = 'activity'`.
- Nessun modello del modulo usa `null` (= default): un modello nuovo estende `BaseModel` ed eredita la connessione.

## Conseguenze

- Pro: separare il log in un altro database è solo configurazione; rollback dei test coerente.
- Contro: due vie di scrittura possono divergere. `config/activitylog.php` del progetto ha
  `activity_model = Spatie\Activitylog\Models\Activity` e `database_connection` da env (vuoto = default): il trait
  `LogsActivity` e l'helper `activity()` (usato per esempio nella registrazione utente) scrivono sulla connessione di
  default con il modello di Spatie, mentre il pannello legge con `Modules\Activity\Models\Activity` su `activity`. Finché
  `activity` è un alias della default è la stessa tabella; con un database separato non lo è più.
- Debito: `IsActivityLogSchemaWritableAction` controlla la connessione di `activitylog.database_connection`, non `activity`.

## Stato attuale

Il codice distingue la configurazione del tenant dalla connessione dichiarata sul modello.

- Conseguenze descrive `config/activitylog.php` di root (`activity_model = Spatie\Activitylog\Models\Activity`, riga 3 e 40). Il tenant del progetto lo sovrascrive: `config/local/fixcity/activitylog.php` ha `use Modules\Activity\Models\Activity` (riga 3) e `activity_model => Activity::class` (riga 41), e `TenantServiceProvider::mergeConfigs()` applica la config del tenant sopra le altre. In FixCity `LogsActivity` e `activity()` scrivono quindi con il modello del modulo, sulla connessione `activity`: le «due vie di scrittura» valgono solo per un tenant senza un proprio `activitylog.php`. `database_connection` resta `env('ACTIVITY_LOGGER_DB_CONNECTION')` in entrambi.
- `Snapshot::getConnectionName()` e il costruttore di `StoredEvent` ripiegano su `database.default` quando l'ambiente è `testing`.

## Conferma

Da `laravel/`, dopo aver verificato le connessioni secondo la [guida ai test](../../../../../docs/rules/eseguire-i-test-rule.md), eseguire `vendor/bin/pest --test-directory=Modules/Activity/tests Modules/Activity/tests/Unit`.

- [BaseModelTest](../../tests/Unit/BaseModelTest.php) verifica la connessione del modello base.
- [PestExtendBootstrapTest](../../tests/Unit/Bootstrap/PestExtendBootstrapTest.php) verifica che `Activity`, `Snapshot` e `StoredEvent` dichiarino `activity` prima delle sostituzioni in ambiente di test.
- [RedactModelAttributesActionTest](../../tests/Unit/Actions/RedactModelAttributesActionTest.php) verifica le connessioni effettive in `testing`. Solo `Activity` conserva `activity`.
- Review: l'allineamento tra `config/activitylog.php`, la config del tenant e la connessione `activity` non ha test.


---

## Fonte: `docs/adr/0003-log-viewer-single-path-resolver.md`

---
title: "ADR — Visualizzatore dei log: un solo risolutore di percorsi, una sola regola di accesso, download a blocchi"
type: decision
status: accepted
module: Activity
tags: [adr, activity, log-viewer, security, filesystem, filament]
created: 2026-11-24
updated: 2026-12-15
related:
  - ../../app/Filament/Pages/LogViewer.php
  - ../contracts/get-log-file-path-action.md
  - ../contracts/authorize-log-access-action.md
  - ../contracts/download-log-file-action.md
qmd: "log viewer single path resolver visualizzatore"
decision-makers: [team back office]
---

# ADR: visualizzatore dei log con un solo risolutore di percorsi

## Contesto

- La pagina `app/Filament/Pages/LogViewer.php` mostra i file di `storage/logs` (anche in sottocartelle) dove non c'è
  accesso SSH/FTP. Il file da leggere o scaricare lo sceglie l'utente: è un input che diventa un percorso su disco.
- I file di log possono superare centinaia di MB; un download Livewire legge tutto il file in memoria e lo codifica in base64.
- I log contengono dati personali e segreti (stack trace, query): l'accesso va ristretto.

Domanda: come si legge e si scarica un file scelto dall'utente senza aprire la strada a path traversal o a esaurimento
di memoria?

## Driver della decisione

- Il file da leggere o scaricare lo sceglie l'utente: è un input che diventa un percorso su disco (path traversal, link simbolici).
- I file di log possono superare centinaia di MB: un download Livewire leggerebbe il file intero in memoria.
- I log contengono dati personali e segreti (stack trace, query): l'accesso va ristretto a una regola sola.
- Un solo punto da rivedere per la sicurezza dei percorsi, invece di una validazione in ogni punto che li usa.

## Alternative scartate

- Pacchetti log-viewer di terze parti: rotte e permessi propri da allineare al pannello, e una superficie in più da
  aggiornare.
- Validare il percorso in ogni punto che lo usa: è il modo in cui un punto se ne dimentica.
- Download con `Livewire` / `streamDownload` nel componente: file intero in memoria.
- Leggere il file intero e paginare in PHP: tempi e memoria proporzionali alla dimensione del log.

## Decisione

- Ogni percorso passa da `GetLogFilePathAction`: solo `.log` (su input e file risolto), `realpath()` che risolve `..`
  e link simbolici, file obbligatoriamente dentro la cartella base. Lettura (`BuildLogViewerStateAction`) e download
  (`DownloadLogFileAction`) lo chiamano; la pagina tiene solo lo stato della scelta.
- Una sola regola di accesso, `AuthorizeLogAccessAction` (`super-admin` o `log.viewAny`), usata da `canAccess()` e
  dalla pagina Folio di download (`GET /api/log-download`). Il bottone della pagina è il link a quella GET.
- La pagina legge solo la coda del file (`ReadLogTailAction`, con limite rigido); il download restituisce il file intero
  come `BinaryFileResponse`, letto a blocchi.
- Sola lettura: nessuna cancellazione o modifica dei file dal pannello.

## Conseguenze

- Pro: un solo punto da rivedere per la sicurezza dei percorsi, coperto da test su traversal, percorsi assoluti, link
  simbolici e estensioni.
- Contro: ricerca e filtro valgono solo sulla parte letta (la coda), non sull'intero file.
- Debito: il permesso `log.viewAny` va creato e assegnato a mano; senza, vedono i log solo i super-admin.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Activity/tests/Unit/Actions/Log`: contiene i test dei group `ACTIVITY-LOGFILE-INV-1` … `-5` (risolutore), `ACTIVITY-LOGACCESS-INV-1` … `-3` (accesso) e `ACTIVITY-LOGDOWNLOAD-INV-1` e `-2` (download).
- `--group=ACT-LOGSTATE-INV-2`: `BuildLogViewerStateActionTest.php`, test «returns a generic error and no entries for paths that try to leave the log directory».
- Solo review: nessun nuovo punto del modulo apre un file di log senza passare da `GetLogFilePathAction`; `cd laravel && rg -n 'storage_path\(.logs|file_get_contents|fopen' Modules/Activity/app --glob '*.php'` deve trovare solo `Actions/Log/ReadLogTailAction.php` (apre il file già risolto) e `Actions/Log/GetLogDirectoryAction.php` (risolve la cartella base).


---

## Fonte: `docs/adr/README.md`

---
title: "ADR del modulo Activity"
type: index
module: Activity
status: active
created: 2026-11-18
updated: 2026-12-08
qmd: "Activity adr architecture decision records madr formato"
tags: [adr, decisioni, activity]
---

# ADR del modulo Activity

Un ADR registra una scelta difficile da invertire, sorprendente o frutto di un trade-off reale, e il suo perche'.
Non e' un diario ne' una spiegazione retroattiva: se la decisione non e' dimostrabile dal codice o da una story/doc del repo, non si scrive.
Il nome del file e' `NNNN-argomento.md` (kebab-case, prefisso numerico come negli ADR di Xot), senza date: la data sta nella frontmatter. Eccezioni al prefisso: `README.md`, `index.md`, `0000-template.md`.

Il **perche'** delle forme di Activity che sembrano eccessive: i modelli su una connessione dedicata (`activity`) invece
della default, il visualizzatore dei log che fa passare ogni percorso scelto dall'utente da un solo risolutore, e la
cronologia di audit che non si riscrive. Una decisione per file, con le alternative scartate.

Leggili prima di: cambiare `$connection` di un modello del modulo o la configurazione `activitylog`, aggiungere un modo di
leggere o scaricare file da `storage/logs`, toccare i permessi del visualizzatore, o modificare righe di `activity_log` gia' scritte.

## Metodo

Le decisioni si
verificano contro codice e test correnti. Chi cambia una decisione scrive un nuovo ADR e segna il precedente `superseded`
o `deprecated` (`superseded by <file>`). Regole: [behavioral-contract-governance](../../../Xot/docs/adr/0012-behavioral-contract-governance.md)
e [ADR di Xot](../../../Xot/docs/adr/README.md).

## Formato (MADR breve)

Frontmatter: `title`, `type: decision`, `status` (`proposed` | `accepted` | `superseded` | `deprecated`), `module`, `created`, `updated`, `qmd`; opzionali `tags`, `related`, `issues`, `decision-makers`.

```markdown
---
title: "ADR — <decisione in una riga>"
type: decision
status: proposed | accepted | superseded | deprecated
module: Activity
created: AAAA-MM-GG
updated: AAAA-MM-GG
decision-makers: [team back office]
issues: []
---

# ADR: <decisione>

## Contesto
Fatti e vincoli che hanno reso necessaria la scelta (misure, norme, policy, incidenti).

## Driver della decisione
Le forze che pesano sulla scelta, in elenco; ogni voce verificabile nel codice o in un documento del repo.

## Alternative scartate
Ogni alternativa seria, con il motivo per cui non è stata scelta.

## Decisione
Cosa si fa, in concreto, e dove sta nel codice.

## Conseguenze
Pro, contro, debito che resta, cosa misurare. Chi cambia la decisione scrive un nuovo ADR e segna questo `superseded`.

## Conferma
Test (percorso e, se c'è, `--group`), comando eseguibile da `laravel/` o regola di review che falliscono se la decisione viene violata. Se non esiste una conferma automatica: «Nessuna conferma automatica oggi; proposta: …». Se il codice contraddice la decisione, prima di Conferma c'è `## Stato attuale`.
```

Ogni ADR ha i sei titoli sopra, in quest'ordine.

Template: [0000-template.md](decisions-01.md). Guard: `Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php`.

## Decisioni

| ADR | Stato | Perché | Conferma |
|---|---|---|---|
| [0001-activity-audit-is-append-oriented](decisions-01.md) | accepted | L'audit non si riscrive: le viste interpretano la cronologia, la retention per età è l'unica cancellazione. | Parziale: test di registrazione; che le righe non siano riscritte solo da review |
| [0002-activity-models-on-dedicated-connection](decisions-01.md) | accepted | I modelli di Activity usano la connessione `activity`, mai quella di default. | Sì: `BaseModelTest.php`, `RedactModelAttributesActionTest.php` |
| [0003-log-viewer-single-path-resolver](decisions-01.md) | accepted | Visualizzatore dei log: un solo risolutore di percorsi, una regola di accesso, download a blocchi. | Sì: `--group=ACTIVITY-LOGFILE-INV-1` … `-5`, `ACTIVITY-LOGACCESS-INV-1` … `-3`, `ACTIVITY-LOGDOWNLOAD-INV-1`, `-2` |
| [activity-audit-is-append-oriented](decisions-01.md) | accepted | Copia senza numero di 0001. | — |
| [activity-models-on-dedicated-connection](decisions-01.md) | accepted | Copia senza numero di 0002. | — |
| [log-viewer-single-path-resolver](decisions-01.md) | accepted | Copia senza numero di 0003. | — |

Elenco con stato: [index.md](decisions-01.md); indice precedente, rimasto in cartella: [index-2.md](decisions-01.md).

## Stato di copertura

ADR: 3. Con conferma automatica (test o comando eseguibile da `laravel/`): 2. ADR 0002 ha una sezione «Stato attuale» con due scarti tra decisione e codice/test; ADR 0001 dichiara in Conferma che `ActivityPolicy` non è coperta oltre `view`.

## Backlog

- Riconciliare `tests/Unit/Bootstrap/PestExtendBootstrapTest.php` (riga 23) con `RedactModelAttributesActionTest.php` (riga 39) sulla connessione di `Snapshot` e `StoredEvent` in testing (ADR 0002, «Stato attuale»).
- Test che scandisce `Modules/Activity/app` per `update/upsert/save` su `activity_log` con allowlist delle eccezioni note (ADR 0001, Conferma).
- Le copie senza numero della tabella risultavano cancellate il 2026-11-26 (`git status`); il 2026-12-08 sono di nuovo in `docs/adr`. Il numerato resta l'ADR canonico; rimuovere le copie e `index-2.md` è una decisione del proprietario del modulo.
- `0000-template.md` è il modello, non una decisione.

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Activity** (repository Git `module_activity_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](contracts-01.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.

## Altri ADR della cartella

Voci aggiunte il 2026-12-18 perché l'indice non le citava (gate `PackagesHaveContractsAndAdrTest`). Le copie `superseded` rimandano al file numerato.

- [ADR — L'audit delle attività è append-oriented](decisions-01.md) — superseded
- [ADR — I modelli di Activity usano la connessione 'activity', mai quella di default](decisions-01.md) — superseded
- [INDEX ADR — Activity](decisions-01.md) — superseded
- [ADR — Visualizzatore dei log: un solo risolutore di percorsi, una sola regola di accesso, download a blocchi](decisions-01.md) — superseded


---

## Fonte: `docs/adr/activity-audit-is-append-oriented.md`

---
title: "ADR — L'audit delle attività è append-oriented"
type: stub
status: superseded
module: Activity
tags: [adr, activity, audit]
created: 2026-11-23
updated: 2026-11-24
superseded_by: ./0001-activity-audit-is-append-oriented.md
---

Superseded da [0001-activity-audit-is-append-oriented.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# L'audit delle attività è append-oriented

## Contesto

Activity conserva eventi, snapshot e attività per ricostruire cosa è accaduto a un soggetto.

## Decisione

Le registrazioni di audit si producono tramite le Actions e i recorder del modulo; la cronologia non viene riscritta per correggere una visualizzazione.

## Driver della decisione

- Conservare una cronologia verificabile.

## Alternative scartate

- Usare il log applicativo come unica fonte.
- Aggiornare gli eventi storici quando cambia una label.

## Conseguenze

La cronologia resta affidabile e interrogabile; le viste devono interpretare gli eventi senza mutare la fonte storica.

## Conferma

Verificare recorder, policy e test di registrazione prima di cambiare lo schema dell'audit.

## Verifica

- `cd laravel && vendor/bin/pest Modules/Activity/tests/Unit/Actions/LogActivityActionTest.php` e i test gemelli
  `LogModelCreatedActionTest.php`, `LogModelUpdatedActionTest.php`, `LogModelDeletedActionTest.php`,
  `LogUserLoginActionTest.php` nella stessa cartella (`Modules/Activity/tests/Unit/Actions/LogActivityActionTest.php`,
  `Modules/Activity/tests/Unit/Actions/LogModelUpdatedActionTest.php`): coprono la registrazione tramite le Action.
- Policy: `Modules/Activity/tests/Unit/ActivityPolicyTest.php` (permessi `activity.update`, `activity.delete`, `activity.restore`).
- Solo revisione, nessun test lo dimostra: `rg -n '(->|::)(update|upsert|save)\(' laravel/Modules/Activity/app --glob '*.php'`
  trova solo `LogoutListener` (un `save()` su un `Activity` appena creato) e `RestoreActivityAction`, che aggiorna il record
  del soggetto con `properties.old`, non la riga del log. Ogni nuovo punto che modifica una riga di `activity_log` va giustificato qui.
- La pulizia per anzianita' (`Modules/Activity/app/Actions/ActivityMaintenanceAction.php`) cancella righe vecchie: e' retention,
  non riscrittura della cronologia.


---

## Fonte: `docs/adr/activity-models-on-dedicated-connection.md`

---
title: "ADR — I modelli di Activity usano la connessione 'activity', mai quella di default"
type: stub
status: superseded
module: Activity
tags: [adr, activity, database, connection, multi-tenant, testing]
created: 2026-11-24
updated: 2026-11-24
related:
  - ../../app/Models/BaseModel.php
  - ../../app/Models/Activity.php
  - ../../../Tenant/app/Providers/TenantServiceProvider.php
  - ../../tests/Unit/BaseModelTest.php
  - ../basemodel-connection-why-activity-not-null.md
superseded_by: ./0002-activity-models-on-dedicated-connection.md
---

Superseded da [0002-activity-models-on-dedicated-connection.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: i modelli di Activity usano la connessione `activity`

## Contesto

- Ogni modulo ha una connessione col proprio nome: `TenantServiceProvider::aliasModuleConnectionsToDefault()` registra
  `DB::extend('<modulo>')`, che è un alias della connessione di default finché la configurazione è la stessa e apre un
  database separato quando il progetto lo configura.
- Il log delle attività cresce più di ogni altra tabella (una riga per create/update/delete, login, logout) e contiene
  dati personali: un progetto può volerlo in un database a parte.
- I test transazionali annullano solo le connessioni elencate: `tests/TestCase.php` ha
  `$connectionsToTransact = ['sqlite', 'activity', 'user']`.
- Un agente che "semplifica" vede `protected $connection = 'activity'` come ridondante e lo toglie o lo mette a `null`
  (documentato in [basemodel-connection-why-activity-not-null](domain-01.md)).

Domanda: su quale connessione stanno `Activity`, `Snapshot`, `StoredEvent` e i modelli del modulo?

## Decisione

- `app/Models/BaseModel.php`, `Activity.php`, `Snapshot.php`, `StoredEvent.php` dichiarano `protected $connection = 'activity'`.
- Nessun modello del modulo usa `null` (= default): un modello nuovo estende `BaseModel` ed eredita la connessione.

## Alternative scartate

- `$connection = null`: tutto sulla default; si perde la possibilità di separare il log e, nei test, le scritture su
  una connessione non transatta restano nel database.
- Connessione letta da config (`activitylog.database_connection`): è la via di Spatie, ma vale solo per i suoi modelli e
  il default (`ACTIVITY_LOGGER_DB_CONNECTION` vuoto) è la connessione di default, non quella del modulo.

## Conseguenze

- Pro: separare il log in un altro database è solo configurazione; rollback dei test coerente.
- Contro: due vie di scrittura possono divergere. `config/activitylog.php` del progetto ha
  `activity_model = Spatie\Activitylog\Models\Activity` e `database_connection` da env (vuoto = default): il trait
  `LogsActivity` e l'helper `activity()` (usato per esempio nella registrazione utente) scrivono sulla connessione di
  default con il modello di Spatie, mentre il pannello legge con `Modules\Activity\Models\Activity` su `activity`. Finché
  `activity` è un alias della default è la stessa tabella; con un database separato non lo è più.
- Debito: `IsActivityLogSchemaWritableAction` controlla la connessione di `activitylog.database_connection`, non `activity`.

## Verifica

- `cd laravel && vendor/bin/pest Modules/Activity/tests/Unit/BaseModelTest.php` (test «base model uses activity
  connection») e `Modules/Activity/tests/Unit/Actions/RedactModelAttributesActionTest.php` (test «Activity espone
  connection…» e «modelli event-sourcing usano…»): falliscono se la connessione cambia.
- Solo revisione: l'allineamento tra `config/activitylog.php` e la connessione `activity` (nessun test).


---

## Fonte: `docs/adr/index-2.md`

---
title: "INDEX ADR — Activity"
type: index
module: Activity
status: superseded
created: 2026-11-23
updated: 2026-11-24
qmd: "Activity adr index stato decisioni"
superseded_by: ./index.md
---

Superseded da [index.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# Indice ADR — Activity

Stato letto dalla frontmatter di ciascun file. Formato e regole: [README.md](decisions-01.md).

| ADR | Stato | Titolo |
|---|---|---|
| [activity-audit-is-append-oriented](decisions-01.md) | accepted | L'audit delle attivita' e' append-oriented |


---

## Fonte: `docs/adr/index.md`

---
title: "Indice degli ADR — Activity"
type: index
module: Activity
status: active
updated: 2026-11-26
---

# Indice degli ADR — Activity

| ADR | Stato | Perché | Conferma |
|---|---|---|---|
| [0001-activity-audit-is-append-oriented](decisions-01.md) | accepted | L'audit non si riscrive: le viste interpretano la cronologia, la retention per età è l'unica cancellazione. | Parziale: test di registrazione; che le righe non siano riscritte solo da review |
| [0002-activity-models-on-dedicated-connection](decisions-01.md) | accepted | I modelli di Activity usano la connessione `activity`, mai quella di default. | Sì: `BaseModelTest.php`, `RedactModelAttributesActionTest.php` |
| [0003-log-viewer-single-path-resolver](decisions-01.md) | accepted | Visualizzatore dei log: un solo risolutore di percorsi, una regola di accesso, download a blocchi. | Sì: `--group=ACTIVITY-LOGFILE-INV-1` … `-5`, `ACTIVITY-LOGACCESS-INV-1` … `-3`, `ACTIVITY-LOGDOWNLOAD-INV-1`, `-2` |

Formato e regole: [README](decisions-01.md).


---

## Fonte: `docs/adr/log-viewer-single-path-resolver.md`

---
title: "ADR — Visualizzatore dei log: un solo risolutore di percorsi, una sola regola di accesso, download a blocchi"
type: stub
status: superseded
module: Activity
tags: [adr, activity, log-viewer, security, filesystem, filament]
created: 2026-11-24
updated: 2026-11-24
related:
  - ../../app/Filament/Pages/LogViewer.php
  - ../contracts/get-log-file-path-action.md
  - ../contracts/authorize-log-access-action.md
  - ../contracts/download-log-file-action.md
superseded_by: ./0003-log-viewer-single-path-resolver.md
---

Superseded da [0003-log-viewer-single-path-resolver.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: visualizzatore dei log con un solo risolutore di percorsi

## Contesto

- La pagina `app/Filament/Pages/LogViewer.php` mostra i file di `storage/logs` (anche in sottocartelle) dove non c'è
  accesso SSH/FTP. Il file da leggere o scaricare lo sceglie l'utente: è un input che diventa un percorso su disco.
- I file di log possono superare centinaia di MB; un download Livewire legge tutto il file in memoria e lo codifica in base64.
- I log contengono dati personali e segreti (stack trace, query): l'accesso va ristretto.

Domanda: come si legge e si scarica un file scelto dall'utente senza aprire la strada a path traversal o a esaurimento
di memoria?

## Decisione

- Ogni percorso passa da `GetLogFilePathAction`: solo `.log` (su input e file risolto), `realpath()` che risolve `..`
  e link simbolici, file obbligatoriamente dentro la cartella base. Lettura (`BuildLogViewerStateAction`) e download
  (`DownloadLogFileAction`) lo chiamano; la pagina tiene solo lo stato della scelta.
- Una sola regola di accesso, `AuthorizeLogAccessAction` (`super-admin` o `log.viewAny`), usata da `canAccess()` e
  ripetuta nel corpo dell'azione di download.
- La pagina legge solo la coda del file (`ReadLogTailAction`, con limite rigido); il download restituisce il file intero
  come `BinaryFileResponse`, letto a blocchi.
- Sola lettura: nessuna cancellazione o modifica dei file dal pannello.

## Alternative scartate

- Pacchetti log-viewer di terze parti: rotte e permessi propri da allineare al pannello, e una superficie in più da
  aggiornare.
- Validare il percorso in ogni punto che lo usa: è il modo in cui un punto se ne dimentica.
- Download con `Livewire` / `streamDownload` nel componente: file intero in memoria.
- Leggere il file intero e paginare in PHP: tempi e memoria proporzionali alla dimensione del log.

## Conseguenze

- Pro: un solo punto da rivedere per la sicurezza dei percorsi, coperto da test su traversal, percorsi assoluti, link
  simbolici e estensioni.
- Contro: ricerca e filtro valgono solo sulla parte letta (la coda), non sull'intero file.
- Debito: il permesso `log.viewAny` va creato e assegnato a mano; senza, vedono i log solo i super-admin.

## Verifica

- `cd laravel && vendor/bin/pest Modules/Activity/tests/Unit/Actions/Log`: in particolare i group
  `ACTIVITY-LOGFILE-INV-1` … `-5`, `ACTIVITY-LOGACCESS-INV-1` … `-3`, `ACTIVITY-LOGDOWNLOAD-INV-1` e `-2`, e
  `BuildLogViewerStateActionTest` («returns a generic error and no entries for paths that try to leave…»).
- Solo revisione: che nessun nuovo punto del modulo apra un file di log senza passare dal risolutore.
