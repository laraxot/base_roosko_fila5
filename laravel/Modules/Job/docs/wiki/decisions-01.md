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

## Fonte: `docs/adr/0001-artisan-commands-from-ui-exact-match-allowlist.md`

---
title: "ADR — Comandi Artisan dalla UI: solo super-admin, allowlist a match esatto, autorizzazione ripetuta nel metodo"
type: decision
status: accepted
created: 2026-11-16
updated: 2026-11-26
module: Job
tags: [adr, artisan, filament, livewire, security, super-admin]
related:
  - ../contracts/assert-allowed-artisan-command-action.md
qmd: "artisan commands from ui exact match"
decision-makers: [team back office]
---

# ADR: comandi Artisan dalla UI con allowlist a match esatto

## Contesto

Job espone pulsanti che lanciano comandi Artisan dal pannello: `Filament/Pages/JobStatus.php::artisan(string $cmd)`
(`Artisan::call($cmd)`), `Filament/Widgets/JobStatusWidget.php::artisan()` (`Artisan::call('queue:'.$cmd)`) e
`saveEnv()` che riscrive la riga `QUEUE_CONNECTION` di `.env`. Il nome del comando arriva dal client Livewire:
un metodo pubblico di un componente è richiamabile anche se la vista non mostra il pulsante, e `canAccess()`
protegge solo l'apertura della pagina, non le chiamate su un componente già montato. Senza filtro, chi apre la
pagina può chiedere `migrate:fresh --force` o `db:wipe`. Il decision log D-1 (nota `docs/bmad/decision-log.md`, cancellata nel commit `9079fb5a` e recuperabile con `git -C laravel/Modules/Job show 9079fb5a^:docs/bmad/decision-log.md`) registra
questo come pattern da estendere a tutti i widget. Come si lancia un comando Artisan scelto da un pulsante senza
trasformare la pagina in una shell remota?

## Driver della decisione

- Il nome del comando arriva dal client Livewire: un metodo pubblico di un componente è richiamabile anche se la vista non mostra
  il pulsante.
- `canAccess()` protegge solo l'apertura della pagina, non le chiamate su un componente già montato.
- Senza filtro, chi apre la pagina può chiedere comandi distruttivi (`migrate:fresh --force`, `db:wipe`): la pagina diventerebbe una
  shell remota.
- Ogni pacchetto installato aggiunge comandi, quindi l'insieme dei comandi pericolosi non si può elencare in modo completo.
- Nessun pulsante esistente richiede argomenti o opzioni liberi.
- Il decision log D-1 (nota `decision-log.md` cancellata nel commit `9079fb5a`) chiede di estendere lo stesso schema a tutti i widget.

## Alternative scartate

- **Solo `canAccess()`**: non copre le chiamate Livewire dirette su un componente montato (vedi docblock di
  `JobStatus::artisan()`).
- **Blocklist dei comandi pericolosi** (`migrate:fresh`, `db:wipe`…): incompleta per costruzione, ogni pacchetto
  installato aggiunge comandi.
- **Match per prefisso o con parsing degli argomenti**: `route:list --json` o `queue:flush --force` passerebbero;
  il guadagno (parametri dalla UI) non serve a nessun pulsante esistente.
- **Policy Laravel per pagina**: le pagine non hanno un model; il trait condiviso di Xot è già lo standard.

## Decisione

- La pagina o il widget usa `Modules\Xot\Filament\Traits\SuperAdminOnlyTrait` (`canAccess()` = ruolo `super-admin`).
- Ogni metodo pubblico che esegue o scrive **ripete** il controllo: `JobStatus::artisan()` lancia
  `AuthorizationException` se `! static::canAccess()`; `JobStatusWidget::authorizeSuperAdmin()` fa lo stesso per
  `artisan()`, `saveEnv()` e `dummyAction()`.
- Il comando passa solo se è **identico** (`in_array(..., true)`) a una voce dell'elenco dei pulsanti: per
  `JobStatus` l'elenco è derivato da `getActs()` (`getAllowedCommands()`), e il controllo è
  `Actions/Console/AssertAllowedArtisanCommandAction`. Niente argomenti né opzioni liberi: `queue:flush --force`
  non è `queue:flush`.
- `saveEnv()` accetta solo chiavi di `config('queue.connections')` fatte di `[A-Za-z0-9_-]` e sostituisce solo la
  riga `QUEUE_CONNECTION=<vecchio>`.

## Conseguenze

- Buono: aggiungere un comando = aggiungere un pulsante in `getActs()`; non esiste un secondo elenco da allineare.
- Cattivo: i comandi che vogliono parametri (`queue:forget <id>`, `queue:retry-batch`) restano fuori (commentati in
  `getActs()`).
- Debito: `Filament/Widgets/ScheduleStatusWidget.php` ha l'allowlist a match esatto ma **non** usa
  `SuperAdminOnlyTrait` né ripete l'autorizzazione in `artisan()`; `JobStatusWidget` ha un elenco proprio invece
  di `AssertAllowedArtisanCommandAction`. Chi li tocca li allinea a questo ADR.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Job/tests/Unit/Filament/JobStatusAuthorizationTest.php`: fallisce se un non super-admin esegue un comando, se un comando distruttivo (`migrate:fresh --force`, `queue:flush --force`, `QUEUE:CLEAR`, ` queue:clear`) raggiunge `Kernel::call`, o se l'allowlist contiene `migrate`, `db:wipe`, `tinker`.
- `cd laravel && vendor/bin/pest Modules/Job/tests/Unit/Filament/JobStatusWidgetEnvWriteTest.php`: fallisce se `saveEnv()` scrive per un non super-admin, accetta un nome con a capo o `=`, o tocca righe diverse da `QUEUE_CONNECTION`.
- `cd laravel && vendor/bin/pest Modules/Job/tests --group=JOB-ARTISAN-INV-1` e `--group=JOB-ARTISAN-INV-2`: contratto di [AssertAllowedArtisanCommandAction](../contracts/assert-allowed-artisan-command-action.md).
- Fuori dalla conferma automatica resta il debito di `ScheduleStatusWidget` (Conseguenze): finché non è allineato, chi lo tocca lo controlla a mano.


---

## Fonte: `docs/adr/0002-jobs-table-read-only-in-admin.md`

---
title: "ADR — La tabella jobs nel pannello è in sola lettura: niente create/edit su JobResource"
type: decision
status: accepted
created: 2026-11-16
updated: 2026-11-26
module: Job
tags: [adr, filament, queue, jobs, resource]
related: []
qmd: "jobs table read only admin tabella"
decision-makers: [team back office]
---

# ADR: `JobResource` senza create ed edit

## Contesto

La tabella `jobs` è la coda `database` di Laravel: la scrive `dispatch()` e la consuma `queue:work`. Una riga
contiene un `payload` serializzato (classe, comando, tentativi). `JobResource` era nata dallo scaffolding standard
con `CreateJob`, `EditJob` e un form sul payload: una persona poteva creare o modificare un job a mano, cioè
iniettare un comando serializzato che il worker avrebbe eseguito. Decision log D-3 (nota `docs/bmad/decision-log.md`, cancellata nel commit `9079fb5a` e recuperabile con `git -C laravel/Modules/Job show 9079fb5a^:docs/bmad/decision-log.md`).
Il pannello deve permettere di scrivere sulla coda?

## Driver della decisione

- Una riga di `jobs` contiene un `payload` serializzato che il worker esegue: scriverla a mano equivale a iniettare un comando.
- Il rischio non dipende da chi clicca (anche un super-admin) ma dal contenuto del payload.
- Nessun caso d'uso reale richiede di creare o modificare un job dal pannello (decision log D-3, nota `decision-log.md` cancellata nel commit `9079fb5a`).
- Le azioni sulla coda esistono già come comandi `queue:*` in allowlist (ADR 0001).

## Alternative scartate

- **Create/Edit solo per super-admin**: il rischio non è chi clicca ma il contenuto (un payload serializzato
  arbitrario); nessun caso d'uso reale lo richiede.
- **Edit limitato a `queue`/`available_at`**: riprogrammare un job si fa con `queue:retry` o rilanciando il
  dispatch, non riscrivendo la riga.

## Decisione

`app/Filament/Resources/JobResource.php::getPages()` registra solo `index` (`ListJobs`) e `board` (`BoardJobs`),
con il commento `D-3`. Le azioni sulla coda passano dai comandi `queue:*` in allowlist
(`0001-artisan-commands-from-ui-exact-match-allowlist.md`), mai dalla modifica diretta delle righe.

## Conseguenze

- Buono: la coda resta scritta solo dal codice; nessun form da mantenere sul payload.
- Debito: i file `JobResource/Pages/CreateJob.php` e `EditJob.php` esistono ancora ma non sono registrati; non vanno
  ricollegati.

## Stato attuale

Il codice di oggi è più restrittivo della decisione scritta, e il test che la dovrebbe confermare è fermo a una versione precedente (verificato per lettura il 2026-11-26, Pest non eseguito):

- `app/Filament/Resources/JobResource.php::getPages()` restituisce solo `index` (`ListJobs`); il commento in codice dice che `BoardJobs` non esiste più. La Decisione sopra elenca ancora `board`.
- `tests/Unit/Filament/Resources/JobResourceReadOnlyTest.php` (riga 15) si aspetta `['index', 'board']` con `toEqualCanonicalizing`: con il codice attuale non può passare. Va corretto in `['index']`.
- `JobResource/Pages/CreateJob.php` e `EditJob.php` esistono ancora e non sono registrati, come dice Conseguenze.

## Conferma

Nessuna conferma automatica valida oggi: `Modules/Job/tests/Unit/Filament/Resources/JobResourceReadOnlyTest.php` è il controllo previsto (fallisce se `getPages()` registra create o edit) ma la sua attesa `['index', 'board']` non corrisponde più al codice (vedi Stato attuale).

Proposta: cambiare l'attesa in `['index']`; poi `cd laravel && vendor/bin/pest Modules/Job/tests/Unit/Filament/Resources/JobResourceReadOnlyTest.php` torna la conferma. Nel frattempo vale la review: una pagina `create` o `edit` in `JobResource::getPages()` viola questo ADR.


---

## Fonte: `docs/adr/0003-queue-worker-flags-from-tenant-settings.md`

---
title: "ADR — I flag del worker di coda vengono dalle impostazioni del tenant, solo come interi"
type: decision
status: accepted
created: 2026-11-24
updated: 2026-11-26
module: Job
tags: [adr, queue, worker, settings, tenant, shell]
related:
  - ../contracts/build-queue-worker-command-action.md
qmd: "queue worker flags from tenant settings"
decision-makers: [team back office]
---

# ADR: flag del worker dalle impostazioni del tenant

## Contesto

`Console/Commands/WorkerCheck.php` (`worker:check`, lanciato anche dal pulsante di `JobStatus`) avvia il worker con
`Safe\exec()` di una riga di shell `php artisan queue:work ... > /dev/null & echo $!` e salva il PID in
`queue.pid` sul disco `cache`. I valori `--timeout=60 --sleep=5 --tries=3` erano scritti nel comando. Servivano
diversi per tenant (job lunghi, code lente), ma qualunque valore che arriva in una riga passata a `exec()` è un
punto di iniezione. Come si rendono configurabili i flag senza aprire la shell a un testo scelto da un utente?

## Driver della decisione

- La riga di shell passa a `Safe\exec()` (`Console/Commands/WorkerCheck.php`, `startQueueListener()`): qualunque testo scelto da un utente è un punto di iniezione.
- Tenant diversi hanno carichi diversi (job lunghi, code lente) e vogliono flag diversi senza un deploy.
- Senza impostazioni salvate il comando deve restare identico a quello storico, così il cambio non tocca i tenant esistenti.
- Il worker deve restare in background con `& echo $!`: `WorkerCheck` controlla il PID salvato in `queue.pid`.

## Alternative scartate

- **Valori in `config/job.php` o `.env`**: uguali per tutti i tenant, e modificabili solo con un deploy.
- **Campo testo libero "argomenti aggiuntivi"**: andrebbe in `exec()` così com'è.
- **`Process` con array di argomenti invece della stringa**: più sicuro in astratto, ma il worker deve restare in
  background con `& echo $!` per ricavare il PID che `WorkerCheck` controlla; cambiare il meccanismo di avvio è una
  decisione separata.

## Decisione

- I flag stanno in `app/Datas/JobConfigData.php` (`MakesFromTenantConfig`, file di config `job` del tenant) come
  proprietà **`int`**: `max_attempts` (3), `timeout_seconds` (60), `sleep_seconds` (5). I default sono i valori di
  prima, quindi finché nessuno salva il comando è identico byte per byte.
- La riga di shell la costruisce solo `app/Actions/BuildQueueWorkerCommandAction.php`; `WorkerCheck` la usa così
  com'è. Si modificano da `Filament/Pages/SettingPage.php`, il cui form espone esattamente le proprietà della Data.
- Le chiavi `cache.*` e `jobs.pruning.*` restano fuori dalla pagina di proposito (nessun lettore reale, vedi il
  docblock di `JobConfigData`).

## Conseguenze

- Buono: ogni tenant regola il worker dal pannello; il tipo `int` della Data è la sanificazione.
- Cattivo: il percorso `/usr/local/bin/php` resta scritto nell'Action (vale per l'immagine attuale).
- Vincolo: `timeout_seconds` deve restare sotto `retry_after` della connessione di coda; nessun controllo lo impone.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Job/tests/Unit/Datas/JobConfigDataTest.php`: fallisce se senza impostazioni
  salvate il comando cambia anche di un byte, se i flag salvati non arrivano nel comando, se `WorkerCheck` non usa
  l'Action o se la pagina espone campi diversi dalle proprietà della Data.
- `--group=JOB-WORKER-CMD-INV-1` e `--group=JOB-WORKER-CMD-INV-2` (contratto di `BuildQueueWorkerCommandAction`).
- Solo revisione: una proprietà nuova di `JobConfigData` che finisce nella riga di shell deve essere `int` o `bool`.


---

## Fonte: `docs/adr/README.md`

---
title: "ADR del modulo Job"
type: index
module: Job
status: active
tags: [adr, decisioni, job]
created: 2026-11-18
updated: 2026-12-08
qmd: "Job adr architecture decision records madr formato"
---

# ADR del modulo Job

Le scelte di Job che sembrano eccessive o strane finché non si vede il rischio: comandi Artisan e `.env` scritti dal
pannello, una riga di shell passata a `exec()`, una tabella che il pannello non deve poter scrivere.

Un ADR registra una scelta difficile da invertire, sorprendente o frutto di un trade-off reale, e il suo perche'.
Non e' un diario ne' una spiegazione retroattiva: se la decisione non e' dimostrabile dal codice o da una story/doc del repo, non si scrive.
Il nome del file e' `NNNN-<argomento>.md` in kebab-case, senza date (la data sta nella frontmatter).

**Quando leggerli**: prima di aggiungere un pulsante che lancia un comando, un campo alle impostazioni del worker, o
una pagina a `JobResource`; e prima di "semplificare" un controllo di autorizzazione che sembra doppio.

## Formato

Sei titoli, in quest'ordine: `## Contesto`, `## Driver della decisione`, `## Alternative scartate`, `## Decisione`,
`## Conseguenze`, `## Conferma`. La Conferma è un test (percorso e `--group` se c'è), un comando eseguibile da `laravel/`
o una regola di review; se non esiste una conferma automatica si scrive «Nessuna conferma automatica oggi; proposta: …».
Se il codice contraddice la decisione, prima della Conferma c'è `## Stato attuale`. Frontmatter: `title`, `type: decision`,
`status`, `created`, `updated`, `module`, `decision-makers`.

Template: [0000-template.md](decisions-01.md).
Guard: `Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php`.
Chi cambia una decisione scrive un nuovo ADR e segna il precedente `superseded by <file>`.

## Decisioni

| ADR | Stato | Perché | Conferma |
|---|---|---|---|
| [0001-artisan-commands-from-ui-exact-match-allowlist](decisions-01.md) | accepted | Comandi Artisan dalla UI: solo super-admin, match esatto con i pulsanti, controllo ripetuto nel metodo Livewire, nessun argomento libero. | Sì: `JobStatusAuthorizationTest.php`, `--group=JOB-ARTISAN-INV-1` |
| [0002-jobs-table-read-only-in-admin](decisions-01.md) | accepted | La tabella `jobs` nel pannello è in sola lettura: niente create/edit su `JobResource`, la coda la scrive il codice. | No: il test esiste ma è stale (Stato attuale) |
| [0003-queue-worker-flags-from-tenant-settings](decisions-01.md) | accepted | Flag del worker (`timeout/sleep/tries`) dalle impostazioni del tenant, solo interi nella riga di shell. | Sì: `JobConfigDataTest.php`, `--group=JOB-WORKER-CMD-INV-1`, `JOB-WORKER-CMD-INV-2` |

Elenco con stato: index.md.

## Stato di copertura

ADR: 3. Con conferma automatica (test o comando eseguibile da `laravel/`): 2. ADR 0002 ha una sezione «Stato attuale»: il codice registra solo `index` e il test si aspetta anche `board`.

## Backlog

- Correggere l'attesa di `tests/Unit/Filament/Resources/JobResourceReadOnlyTest.php` da `['index', 'board']` a `['index']`.
- Allineare `ScheduleStatusWidget` e `JobStatusWidget` all'ADR 0001 (debito dichiarato nelle Conseguenze).
- `0000-template.md` è il modello, non una decisione.

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Job** (repository Git `module_job_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](contracts-01.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.


---

## Fonte: `docs/adr/index.md`

---
title: "Indice degli ADR — Job"
type: index
module: Job
status: active
updated: 2026-11-26
---

# Indice degli ADR — Job

| ADR | Stato | Perché | Conferma |
|---|---|---|---|
| [0001-artisan-commands-from-ui-exact-match-allowlist](decisions-01.md) | accepted | Comandi Artisan dalla UI: solo super-admin, match esatto con i pulsanti, controllo ripetuto nel metodo Livewire. | Sì: `JobStatusAuthorizationTest.php`, `--group=JOB-ARTISAN-INV-1` |
| [0002-jobs-table-read-only-in-admin](decisions-01.md) | accepted | La tabella `jobs` nel pannello è in sola lettura: niente create/edit su `JobResource`. | No: il test esiste ma è stale (Stato attuale) |
| [0003-queue-worker-flags-from-tenant-settings](decisions-01.md) | accepted | Flag del worker dalle impostazioni del tenant, solo interi nella riga di shell. | Sì: `JobConfigDataTest.php`, `--group=JOB-WORKER-CMD-INV-1`, `JOB-WORKER-CMD-INV-2` |

Formato e regole: [README](decisions-01.md).
