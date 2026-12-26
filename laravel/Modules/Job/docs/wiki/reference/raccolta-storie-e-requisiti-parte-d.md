---
title: "Job · Storie e requisiti parte d"
type: reference
qmd: "Job Storie e requisiti parte d indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Job · Storie e requisiti parte d

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Job: ritiro dei 4 componenti Livewire con i widget gemelli](#job-livewire-ritiro-con-widget-gemelli-story-3b775f7a93) · `stories/job-livewire-ritiro-con-widget-gemelli.story.md`
- [Convertire app/Services in QueueableAction sotto app/Actions (modulo Job)](#job-services-to-actions-story-c9568ed8f0) · `stories/job-services-to-actions.story.md`
- [Job: widget ClockWidget e QueueListenWidget, doppione con processo bloccante](#job-widget-clock-queuelisten-e-processo-bloccante-story-94eff2bcfc) · `stories/job-widget-clock-queuelisten-e-processo-bloccante.story.md`
- [lang files pipe corruption job.story](#lang-files-pipe-corruption-job-story-53d18f347f) · `stories/lang-files-pipe-corruption-job.story.md`
- [DEV  PHPStan cleanup: Job](#phpstan-cleanup-job-dev-3a9b359817) · `stories/phpstan-cleanup-job.dev.md`
- [STORY  PHPStan cleanup: Job](#phpstan-cleanup-job-story-0b3508f0da) · `stories/phpstan-cleanup-job.story.md`
- [DEV  PHPStan zero errori - modulo Job](#phpstan-zero-errors-job-dev-7cfceb2d08) · `stories/phpstan-zero-errors-job.dev.md`
- [STORY  PHPStan zero errori - modulo Job](#phpstan-zero-errors-job-story-e0ada3b76b) · `stories/phpstan-zero-errors-job.story.md`
- [Regressione: Modules/Job/Config (maiuscolo) ricomparso nella root del modulo](#uppercase-root-dir-config-regression-story-49029e2c2f) · `stories/uppercase-root-dir-config-regression.story.md`
- [Follow-up: Table class dead code + $model bug (JobBatchResource, JobsWaitingResource)](#xotbaseresourcetable-dead-code-followup-job-story-87e71cb1da) · `stories/xotbaseresourcetable-dead-code-followup-job.story.md`
- [Audit $model + colonne + UX: XotBaseResourceTable del modulo Job](#xotbaseresourcetable-model-audit-job-batch-a-story-ac1b55b317) · `stories/xotbaseresourcetable-model-audit-job-batch-a.story.md`

<a id="job-livewire-ritiro-con-widget-gemelli-story-3b775f7a93"></a>

## Job: ritiro dei 4 componenti Livewire con i widget gemelli

Fonte `stories/job-livewire-ritiro-con-widget-gemelli.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Job: ritiro dei 4 componenti Livewire con i widget gemelli"
type: story
status: ready-for-dev
priority: P1
created: 2026-10-20
updated: 2026-10-20
module: Job
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: ["decisione dell'utente su saveEnv, dummyAction e comandi Artisan (sezione Decisioni aperte)", "guardia DB dentro (solo per i test Pest)"]
related: [./12.1.retire-job-http-livewire.story.md, ./debug-calls-removal-job.story.md, ./job-widget-clock-queuelisten-e-processo-bloccante.story.md, ./job-config-cache-assente-e-azioni-distruttive.story.md, ../../../Xot/docs/stories/livewire-widgets-w1-job.story.md, ../../../Xot/docs/bmad/stories/livewire-to-filament-widgets-fleet.story.md, ../../../Xot/docs/bmad/livewire-to-filament-widgets-inventory.md, ../../../Xot/docs/bmad/livewire-widget-parallelization-plan.md]
tags: [bmad, job, livewire, filament-widgets, retire, allowlist, env, artisan]
~~~

</details>

# Job: ritiro dei 4 componenti Livewire con i widget gemelli

Fase BMAD: Specifica (gli esiti per componente sono pronti; la sola parte da decidere e' la sicurezza delle capacita' pericolose).

## Richiesta

Come maintainer voglio che nel modulo Job non resti nessun componente Livewire custom e che ogni capacita' pericolosa (scrittura di `.env`, esecuzione di comandi Artisan, accodare 1000 job) abbia una lista consentita e un'autorizzazione, cosi' che il ritiro non sposti un buco di sicurezza da un file all'altro.
Il perche': l'utente ha ordinato "non usiamo piu' componenti Livewire ma Filament widget". Il piano panel-first e' della wave W1/W2 dell'altra sessione ([fleet](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#livewire-to-filament-widgets-fleet-story-777239ec79), [lane W1 Job](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#livewire-widgets-w1-job-story-ed481d1891)): qui c'e' il dettaglio del solo modulo Job.

## Scopo

I quattro componenti erano il pannello operativo del modulo: stato della coda e scelta della connessione (`Job\Status`), stato e comandi dello scheduler (`Schedule\Status`), elenco dei `Task` con "esegui ora" (`Schedule\Crud`), prova di broadcasting (`Broad`). Servono a chi amministra code e schedulazioni. Tre hanno gia' un gemello widget; `Broad` era una prova.

## Stato misurato

Misure del 2026-10-20 13:52 UTC, da `laravel/`.
- Componenti: `/usr/bin/find Modules/Job \( -path '*/Http/Livewire/*.php' -o -path '*/app/Livewire/*.php' \) ! -path '*/tests/*'` stampa 4 file (45, 189, 118, 101 righe): `Http/Livewire/Broad.php`, `Job/Status.php`, `Schedule/Crud.php`, `Schedule/Status.php`. Dato dell'altra sessione confermato. Cartelle `app/Http/Livewire` presenti: 1 (piu' 2 sottocartelle); `app/Livewire`: 0. File tracciati in `resources/views/livewire`: `git ls-files Modules/Job/resources/views/livewire | wc -l` stampa `6`, piu' `app/Http/Livewire/.gitkeep` e `_components.json` (contenuto `[]`).
- Chiamanti di produzione: 0. Due metodi concordi: `git grep -nE "livewire:(job\.status|schedule\.(status|crud)|broad)|@livewire\(.(job\.status|schedule\.|broad)" -- Modules Themes app resources routes config ':!*.md'` e `rg -n -P` equivalente trovano solo 5 righe di docblock nei tre widget (`JobStatusWidget.php:21,25`, `ScheduleCrudWidget.php:18,21`, `ScheduleStatusWidget.php:11`) e 4 righe di `JobExecuteCoverage50Test.php:299-302`. Controprova: `git grep -nE "<livewire:" -- Modules Themes ':!*.md' | wc -l` stampa `22` (il pattern vede i tag altrove).
- Il gate della story 12.1 (tag `<livewire:job.status>` in `JobMonitor`) e' caduto: `resources/views/filament/pages/job-monitor.blade.php:6` monta `JobStatusWidget`.
- Il test `JobExecuteCoverage50Test.php:292-303` pretende che `Modules/Job/app/Http/Livewire` e `resources/views/livewire` NON esistano: oggi esistono, quindi (per lettura, non eseguito) e' rosso. La guardia `Modules/Xot/tests/Unit/NoLivewireDirectoriesInModulesTest.php` (glob `Modules/*/app/Http/Livewire`) idem.
- Debug: `php /tmp/claude-1000/-mnt-nas07-var-www--bases-base-quaeris-fila5/3de8699e-5bcc-449f-9536-52a802b62a6b/scratchpad/dbg.php Modules/Job/app` stampa solo `Modules/Job/app/Http/Livewire/Broad.php:41 dd`. Non toccato apposta (vedi [debug-calls-removal-job](raccolta-storie-e-requisiti-parte-c.md#debug-calls-removal-job-story-40e2c2b41a)).

Matrice per componente (righe di codice reali):

| Componente | Gemello | Chiamanti widget | Differenze rilevanti | Rischio |
|---|---|---|---|---|
| `Job\Status` (189) | `Widgets/JobStatusWidget` (126) | `Pages/JobMonitor` vista riga 6; `views/admin/home.blade.php:8` | il widget ha la lista consentita (7 comandi `queue:`), il Livewire accetta qualunque `queue:<x>` (`Status.php:173-179`); il widget escapa l'output con `e()`; le etichette dei comandi sono perse | medio |
| `Schedule\Status` (101) | `Widgets/ScheduleStatusWidget` (49) | `views/admin/home.blade.php:11`, `admin/acts/schedule_manager.blade.php:8`, `admin/acts/schedule_status.blade.php:8` | il Livewire esegue QUALUNQUE comando (`Status.php:73-79`, per es. `migrate:fresh`); il widget ha 7 comandi, senza `schedule:work`; `getScheduledJobs()` non e' ripreso e nessuna vista lo usa | basso |
| `Schedule\Crud` (118) | `Widgets/ScheduleCrudWidget` (96) | `views/admin/home/acts/task.blade.php:7` | il widget aggiunge `getTasks()` e `getCommands()` (tutti i comandi, senza filtro: il filtro `totem.artisan.*` del Livewire era codice morto); `executeTask` chiama `ExecuteTaskAction::execute()` che lancia `BadMethodCallException` (`Actions/ExecuteTaskAction.php`, "not implemented"); `taskCreate` emette `modal.open` che nessuno ascolta | basso (stesso difetto nei due) |
| `Broad` (45) | nessuno | nessuno | `dd('fine')` alla riga 41; `PublicEvent` (`ShouldBroadcast`) resta con il suo test | basso |

Capacita' pericolose e gate attuale:

| Capacita' | Dove | Gate oggi |
|---|---|---|
| Scrivere `.env` (`QUEUE_CONNECTION`) | `Job\Status::saveEnv` righe 154-171; `JobStatusWidget::saveEnv` righe 80-97 | nessuna validazione: `form_data` e `old_value` sono proprieta' pubbliche modificabili dal client; la vista offre solo `sync` e `database` (`job-status.blade.php:13-16`) ma il valore non e' controllato; un valore con a capo scrive altre righe in `.env` |
| Comandi Artisan | Livewire sopra; `Pages/JobStatus.php:24-29` (`Artisan::call($cmd)` senza lista); widget con lista | i widget si; la pagina `JobStatus` e i due Livewire no |
| Distruttivi dei pulsanti | `queue:clear`, `queue:flush`, `queue:prune-*`, `queue:restart` nella lista di `JobStatusWidget.php:114-125` | un clic, nessuna conferma (`job-status.blade.php:25`), nessuna traccia |
| Accodare 1000 job | `dummyAction` in `JobStatusWidget.php:99-106` | nessuno |

Esiste `Xot/app/Actions/ExecuteArtisanCommandAction.php` con una lista privata (Passport, `migrate`, `queue:restart`): non copre i comandi Job e usa `Process`; non e' riusabile cosi' com'e'.

## Lavoro

1. `Pages/JobStatus.php:24-29`: aggiungere la lista consentita (stessa forma di `ScheduleStatusWidget::artisan`) oppure ritirare la pagina; togliere `zibibbo` dalla vista. Test come `tests/Unit/Filament/ScheduleStatusWidgetTest.php`, esteso a `JobStatusWidget` e `JobStatus`.
2. `JobStatusWidget`: `#[Locked]` su `old_value`; in `saveEnv` accettare solo chiavi di `config('queue.connections')`; spostare la scrittura di `.env` in una Action (`Actions/Env/SetQueueConnectionAction`); conferma e autorizzazione (super-admin) per `clear` e `flush`; `dummyAction` dietro autorizzazione o rimossa; `mount()` legge `config('queue.default')` invece di `getenv` che puo' tornare `false` e lanciare.
3. Ritiro, a gate verde, in questo ordine: cancellare `Http/Livewire/Job/Status.php`, `Schedule/Status.php`, `Schedule/Crud.php`, `Broad.php`, `_components.json`, `.gitkeep`; cancellare i 6 file di `resources/views/livewire`; togliere le due righe di docblock che citano il tag; poi la cartella `Http/Livewire` risulta assente. `Http/Livewire` non va ricreata da `GetComponentsAction` (vedi nota nel [fleet](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#livewire-to-filament-widgets-fleet-story-777239ec79), W5).
4. Aggiornare 12.1 e `docs/bmad/livewire-inventory.md` con "ritirati", e le righe Job della matrice dell'altra sessione.
Rischio: le viste `views/admin/*` sono montate da nessuno che io abbia trovato (nessuna route esplicita): non cancellarle in questa story.

## Acceptance criteria

- [ ] `/usr/bin/find Modules/Job -type d \( -path '*/app/Http/Livewire' -o -path '*/app/Livewire' \) | wc -l` stampa `0` (oggi `1`); controprova `/usr/bin/find Modules/Job -type d -path '*/app/Http' | wc -l` stampa `1`.
- [ ] `git ls-files Modules/Job/resources/views/livewire | wc -l` stampa `0` (oggi `6`).
- [ ] `php /tmp/claude-1000/-mnt-nas07-var-www--bases-base-quaeris-fila5/3de8699e-5bcc-449f-9536-52a802b62a6b/scratchpad/dbg.php Modules/Job/app` non stampa piu' righe.
- [ ] `Pages/JobStatus::artisan`, `JobStatusWidget::artisan` e `ScheduleStatusWidget::artisan` hanno una lista e un test che rifiuta `migrate:fresh`.
- [ ] `JobStatusWidget` non scrive `.env` per un valore fuori da `config('queue.connections')`; `old_value` e' `#[Locked]`.
- [ ] PHPStan gated su `Modules/Job`: exit 0.

## Verifica

- I tre comandi degli AC, ciascuno con controprova indicata; `git grep` dei tag dopo la cancellazione deve restare a 0 fuori da `docs/`.
- Dopo la guardia DB: Pest sul solo `Modules/Job/tests/Unit/Filament` e su `JobExecuteCoverage50Test.php` (il test di ritiro deve passare).
- `php -l` sui file toccati e PHPStan col gate dei Vincoli.

## Vincoli

- PHPStan: unica config `laravel/phpstan.neon`, la modifica solo l'utente; mai altri `.neon`, mai `-c`/`--level`, nessun baseline/ignore. Ogni invocazione passa dal gate condiviso: `cd laravel && flock -w 1500 /tmp/claude-1000/-mnt-nas07-var-www--bases-base-quaeris-fila5/aeabb365-8395-48f4-b7d4-9fbb17ad85d3/scratchpad/phpstan-gate.lock nice -n 10 ./vendor/bin/phpstan analyse <path...> --memory-limit=2G --no-progress --error-format=raw` (max ~8 file o un modulo; `analyse Modules` intero solo dopo il "run completo finito" dell'altra sessione).
- Pest e PHPUnit FERMI: il 2026-10-20 `RefreshDatabase` ha fatto `migrate:fresh` su `quaeris_data_test`. Si riprende solo quando la guardia DB e' dentro (story `laravel/Modules/Xot/docs/stories/test-database-guard.story.md`) e l'utente ha confermato che i DB `*_test` sono usa-e-getta. Fino ad allora la verifica e' PHPStan + `php -l` + lettura.
- Concorrenza: altre sessioni scrivono nello stesso repo. Prima di scrivere un file esistente: `bashscripts/lock/check.sh <f> && [ $(( $(date +%s) - $(stat -c %Y <f>) )) -gt 120 ] && bashscripts/lock/lock.sh <f>`; un solo agente PHP per modulo; niente commit, reset, checkout, stash.
- zsh non divide `$VAR` in argomenti: usa array (`A=(x y); cmd $A`) o `xargs -a`. Un pattern `rg` che inizia con `-` richiede `-e`. Un `0` va sempre controprovato (rg -P piu' un secondo metodo).
- Docs: artefatti BMAD solo in `laravel/Modules/<M>/docs/`; nomi senza date; nessun Service (`app/Services` vietata, logica in Spatie QueueableAction con `execute()`); Filament: solo basi `XotBase*`, logica nelle Actions, nessuna stringa UI hardcoded (chiavi in `lang/`).
- Specifici: nessun ritiro con un chiamante vivo (rimisurare i chiamanti il giorno stesso); non ricreare cartelle Livewire; `Broad.php` si cancella, non si ripara.

## Decisioni aperte

1. Cosa fare di `saveEnv`: tenerlo con validazione (raccomando, e solo super-admin) o toglierlo e lasciare la connessione ai deploy.
2. `dummyAction` (1000 job): raccomando di rimuoverlo; era una prova.
3. "Esegui ora" e "Nuovo" del `ScheduleCrudWidget` oggi non funzionano nei due gemelli: nasconderli finche' `ExecuteTaskAction` non e' implementata (raccomando) o lasciarli.
4. Le viste `views/admin/*` (7 file) sono ancora vive? Serve una conferma dell'utente prima di toccarle.

## Come ripartire

1. `cd /mnt/nas07/var/www/_bases/base_quaeris_fila5/laravel && /usr/bin/find Modules/Job \( -path '*/Http/Livewire/*.php' -o -path '*/app/Livewire/*.php' \) ! -path '*/tests/*'` e i due `git grep` dei chiamanti: devono dare ancora 4 file e 0 chiamanti.
2. Ottenere le risposte alle decisioni 1-3, poi fare i punti 1 e 2 del Lavoro (sicurezza) prima del ritiro.
3. Ritirare i file nell'ordine del punto 3, verificare gli AC, aggiornare 12.1 e l'inventario dell'altra sessione.


<a id="job-services-to-actions-story-c9568ed8f0"></a>

## Convertire app/Services in QueueableAction sotto app/Actions (modulo Job)

Fonte `stories/job-services-to-actions.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "job services to actions.story"
issues: []
discussions: []
id: story-job-services-to-actions
slug: job-services-to-actions
status: done
priority: high
title: "Convertire app/Services in QueueableAction sotto app/Actions (modulo Job)"
created_at: 2026-09-04
updated_at: 2026-09-04
bmad_phase: dev
module: Job
related:
  - "../../../../bashscripts/ai/wiki/rules/no-services-rule.md"
  - "../../../Tenant/docs/concepts/tenant-service-to-actions-migration.md"
  - "../../../../docs/chat/module-job-sync.md"
~~~

</details>

# JOB: Services → Actions

## Contesto

Regola "RELIGION" (`bashscripts/ai/wiki/rules/no-services-rule.md`): nessuna classe
`app/Services/*Service` per business logic, tutto deve essere una
`Spatie\QueueableAction\QueueableAction` con un unico entrypoint `execute(...)` sotto
`app/Actions/<Contesto>/`.

Censimento iniziale (`find Modules/Job/app/Services -name "*.php"`): **un solo file**,
`app/Services/ScheduleService.php` (59 righe, 2 metodi pubblici: `getActives()`,
`clearCache()`, + `getFromCache()` privato).

## Collisione trovata prima di iniziare (importante per chi legge dopo)

`git status --short` mostrava gia' ~177 file modificati non committati da altre sessioni
(vedi `docs/chat/module-job-sync.md`, `docs/stories/4.29.mixed-type-reduction.story.md`).
**Durante l'esecuzione di questo stesso task**, un'altra sessione concorrente stava
lavorando esattamente sullo stesso file (`ScheduleService.php`) in tempo reale:

1. Al primo `find`/`cat`, `app/Services/ScheduleService.php` esisteva ancora con contenuto
   completo (statico, non-QueueableAction).
2. Un minuto dopo, `git status --short` lo mostrava `D` (deleted): l'altra sessione lo
   aveva rimosso mentre verificavo i call site.
3. Al `git log`, la coppia `app/Actions/Schedule/GetActiveSchedulesAction.php` +
   `app/Actions/Schedule/ClearScheduleCacheAction.php` risultava **gia' committata** in
   HEAD (`634d334 chore: checkpoint repository cleanup`), con trait `QueueableAction` e
   `execute()` corretti, praticamente identica (a meno di stile: costruttore vs metodo
   privato `getModel()`) a `app/Actions/GetActiveSchedulesAction.php` /
   `ClearScheduleCacheAction.php` (flat, root di `Actions/`): **anch'esse gia' committate
   in HEAD**, insieme ai relativi test in `tests/Unit/Actions/*Test.php` E
   `tests/Unit/Actions/Schedule/ScheduleActionsTest.php`.

Cioe': due sessioni concorrenti avevano gia' fatto la stessa migrazione due volte, in due
posizioni diverse (`Actions/` flat e `Actions/Schedule/` raggruppata), entrambe committate
in HEAD, con la Service class ancora presente accanto a entrambe finche' la seconda
sessione non l'ha rimossa mentre questa story era in corso.

## Cosa e' stato fatto in questa story (consolidamento)

La regola e' esplicita: "Le Actions sono raggruppate per attore o contesto
(`Actions/Config/`, `Actions/Article/`), non accumulate nella root." → la versione
corretta e' `app/Actions/Schedule/*`, non la copia flat in `app/Actions/`.

| File | Kind | Origine → Destinazione | Motivazione |
|---|---|---|---|
| `app/Services/ScheduleService.php` | A (god-service in miniatura, 2 metodi) | Rimosso (gia' rimosso da sessione concorrente durante questo task; nessun caller residuo verificato via grep repo-wide) | Sostituito 1:1 da `GetActiveSchedulesAction` + `ClearScheduleCacheAction` |
| `ScheduleService::getActives()` | A | → `Modules\Job\Actions\Schedule\GetActiveSchedulesAction::execute()` | Un metodo = una Action, stessa logica (cache-aware get), grouped by context |
| `ScheduleService::clearCache()` | A | → `Modules\Job\Actions\Schedule\ClearScheduleCacheAction::execute()` | idem |
| `app/Actions/GetActiveSchedulesAction.php` (flat, duplicato) | n/a | **Rimosso** | Duplicato non raggruppato di `Actions/Schedule/GetActiveSchedulesAction.php`; zero call site reali oltre al proprio test |
| `app/Actions/ClearScheduleCacheAction.php` (flat, duplicato) | n/a | **Rimosso**, caller aggiornati | Duplicato non raggruppato di `Actions/Schedule/ClearScheduleCacheAction.php`; era l'unica versione con call site reali (`ScheduleClearCacheCommand`, `ScheduleObserver`): migrati alla versione raggruppata |
| `tests/Unit/Actions/GetActiveSchedulesActionTest.php` | n/a | **Rimosso** | Ridondante con `tests/Unit/Actions/Schedule/ScheduleActionsTest.php` (stessa asserzione: instantiable + `execute()` + trait `QueueableAction`) |
| `tests/Unit/Actions/ClearScheduleCacheActionTest.php` | n/a | **Rimosso** | idem |
| `tests/Unit/Services/ScheduleServiceTest.php` | n/a | Rimosso (gia' rimosso dalla sessione concorrente) | Testava la classe ormai retired |
| `app/Services/ScheduleService.php.bak`, `tests/Unit/Services/ScheduleServiceTest.php.bak` | n/a | **Rimossi** | Backup stray tracciati in git della classe/test ritirati, cruft diretto del task |

Nessun altro file sotto `app/Services/` esisteva nel modulo (verificato: `find
Modules/Job/app/Services -name "*.php"` → un solo risultato prima dell'intervento).
`app/Services/` e' ora vuota (solo `.php.bak` rimosso).

## Call site aggiornati

- `app/Console/Commands/ScheduleClearCacheCommand.php`: `use
  Modules\Job\Actions\ClearScheduleCacheAction;` → `use
  Modules\Job\Actions\Schedule\ClearScheduleCacheAction;`
- `app/Observers/ScheduleObserver.php`: idem.

Nessun call site cross-modulo: `grep -rn "ScheduleService\|Modules\\\\Job\\\\Services"
Modules --include="*.php"` su tutto `Modules/` → zero risultati (anche prima
dell'intervento: la Service era gia' de facto morta, zero caller oltre se stessa).

## Verifica

- `php -l` pulito su tutti i file toccati.
- `./vendor/bin/phpstan clear-result-cache && ./vendor/bin/phpstan analyse Modules/Job
  --no-progress --error-format=table`: **0 errori prima → 0 errori dopo**.
- `./tools/phpmd.sh Modules/Job text ../docs/phpmd.ruleset.xml`: nessun finding nuovo;
  `ScheduleObserver.php` mostra solo `CamelCaseParameterName`/`UnusedFormalParameter` su
  `$_schedule`, pre-esistente, riga non toccata da questa story (solo lo `use` in testa al
  file e' cambiato).
- `./vendor/bin/pest Modules/Job/tests -c Modules/Job/phpunit.xml --no-coverage`: fallisce
  al bootstrap (`Cannot open bootstrap script
  ".../Modules/Job/vendor/autoload.php"`): causa pre-esistente e non correlata
  (`phpunit.xml` fa parte del WIP non committato di un'altra sessione, gia' documentato in
  `docs/coverage.md` § 2026-09-04 mixed-type-reduction). Non risolto, non nello scope di
  questa story.

## Perche' non e' stata forzata una Action anche per le classi Kind B

Il modulo Job ha altre classi sotto `app/Actions/**` che sono Strategy/Handler (es.
`app/Actions/Console/GetScheduleStatusCommandsAction.php`, che ha gia' `execute()`: non
sotto scrutinio qui) ma **nessuna** di queste viveva sotto `app/Services/`: il censimento
iniziale ha trovato un solo file, gia' classificato sopra. Non c'era quindi nessun caso
Kind B da valutare in questa story.


<a id="job-widget-clock-queuelisten-e-processo-bloccante-story-94eff2bcfc"></a>

## Job: widget ClockWidget e QueueListenWidget, doppione con processo bloccante

Fonte `stories/job-widget-clock-queuelisten-e-processo-bloccante.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Job: widget ClockWidget e QueueListenWidget, doppione con processo bloccante"
type: story
status: ready-for-dev
priority: P2
created: 2026-10-20
updated: 2026-10-20
module: Job
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: ["decisione dell'utente: ritirare, unificare o ripristinare (vedi Decisioni aperte)"]
related: [./debug-calls-removal-job.story.md, ./job-livewire-ritiro-con-widget-gemelli.story.md, ./12.1.retire-job-http-livewire.story.md, ../roadmap-miglioramenti.md]
tags: [bmad, job, widget, filament, queue-listen, process, livewire-stream]
~~~

</details>

# Job: widget ClockWidget e QueueListenWidget, doppione con processo bloccante

Fase BMAD: Analisi e decisione (nessun PHP toccato; i due file hanno modifiche non committate dalla story [debug-calls-removal-job](raccolta-storie-e-requisiti-parte-c.md#debug-calls-removal-job-story-40e2c2b41a)).

## Richiesta

Come operatore voglio vedere dalla pagina di Filament che cosa fa la coda, cosi' che un lavoro bloccato si noti senza aprire un terminale; come maintainer voglio che per farlo non serva occupare un worker PHP per sempre a ogni clic.
Il perche': i due widget sono copie quasi identiche, uno e' montato in due pagine, l'altro in nessuna, e il metodo che li fa funzionare avvia un processo che non termina mai.

## Scopo

`Filament/Widgets/ClockWidget.php` e `QueueListenWidget.php` mostrano in una sezione l'output di `php artisan queue:listen` mentre scorre (`wire:stream="count"`), a partire da un pulsante "Start/Stop". Sono per chi amministra il pannello Job e per chi guarda le conversioni media. Lo scopo e' osservare la coda. Il nome "Clock" e' un residuo: il testo "Time:" mostra l'output del listener, non l'ora.

## Stato misurato

Misure del 2026-10-20 13:50 UTC, da `laravel/`.
- Duplicazione: `cmp Modules/Job/resources/views/filament/widgets/clock-widget.blade.php Modules/Job/resources/views/filament/widgets/queue-listen.blade.php` stampa `IDENTICAL`. `diff` dei due PHP (58 righe ciascuno) differisce in 8 righe di diff, cioe' 4 coppie: nome classe, nome della vista, riga 32 (`queue:listen --timeout=0` contro `queue:listen`) e il messaggio di `beginStream`.
- Chiamanti, due metodi concordi. `git grep -nwE "ClockWidget|QueueListenWidget" -- Modules Themes ':!*.md' ':!coverage.xml'` e `rg -n -P "\b(ClockWidget|QueueListenWidget)\b"` (stessa esclusione) danno 4 righe fuori dai file dei widget: `Job/app/Filament/Pages/JobStatus.php:8,20` (`getHeaderWidgets`) e `Media/app/Filament/Resources/MediaConvertResource/Pages/ListMediaConverts.php:7,21` (`getHeaderWidgets`). `QueueListenWidget`: 0 chiamanti.
- Il pannello Job scopre i widget (`XotBasePanelProvider.php:138` `discoverWidgets`) ma `XotBaseDashboard::getWidgets()` torna `[]`: nessuno dei due appare da solo in dashboard; compaiono solo dove montati.
- `beginStream()`: `git grep -nw beginStream -- Modules ':!*.md'` trova solo le due definizioni (`ClockWidget.php:54`, `QueueListenWidget.php:54`), ora `LogicException`.
- Processo: `git grep -n "Process::" -- Modules/Job/app` stampa 2 righe (`ClockWidget.php:32`, `QueueListenWidget.php:32`). Il ciclo `while ($process->running())` con `sleep(3)` (righe 33-45) non esce finche' `queue:listen` vive, cioe' mai. `queue:listen` non osserva soltanto: lancia `queue:work` per ogni job, quindi un clic avvia un secondo consumatore in concorrenza col worker vero. Non esiste "Stop": il pulsante richiama `begin()`. `$time` e' una proprieta' pubblica Livewire che accumula tutto l'output e viaggia nello snapshot a ogni risposta.
- Lo `stream()` invia `$this->time` prima di accodare `latestOutput()`: ogni emissione e' in ritardo di un ciclo (righe 35-44).
- Collaterale: `resources/views/filament/pages/job-status.blade.php:25` ha `wire:click="zibibbo()"` e `git grep -n "function zibibbo" -- Modules | wc -l` stampa `0`: il pulsante, nella pagina che monta `ClockWidget`, lancia un errore.
- Test: `git grep -nlE "ClockWidget|QueueListenWidget" -- 'Modules/*/tests' | wc -l` stampa `0`. Controprova: lo stesso comando con `ScheduleStatusWidget` trova `Modules/Job/tests/Unit/Filament/ScheduleStatusWidgetTest.php`.
- Non misurato: cosa succede al processo figlio quando PHP interrompe la richiesta per `max_execution_time`. Da provare in staging con `pgrep -af queue:listen` prima e dopo.

## Lavoro

1. Decisione (utente). Raccomandata A: ritirare entrambi.
2. Ritiro (A): in `Job`, cancellare `ClockWidget.php`, `QueueListenWidget.php` e le due viste; togliere `getHeaderWidgets()` da `Pages/JobStatus.php` (righe 17-22) e il bottone `zibibbo` da `job-status.blade.php`; in `Media`, togliere `getHeaderWidgets()` da `ListMediaConverts.php` (file di un altro modulo: farlo con l'agente Media, un solo agente per modulo). La visibilita' dello stato della coda resta a `JobStatusWidget` (`queue:monitor`, `worker:check`, conteggi di `Job`, `FailedJob`, `JobBatch`).
3. Alternativa B, unificare in sola lettura: un solo `QueueActivityWidget` con `wire:poll.5s` che legge le ultime righe di `JobManager` (colonne `started_at`, `finished_at`) tramite una Action `GetQueueActivityAction`; nessun `Process::`. Costo: una Action, una vista, chiavi in `lang/`, un test.
4. Alternativa C, ripristinare lo streaming: avviare il listener in un job in coda con `--max-time`, scrivere l'output su cache, pulsante Stop che ferma il pid. Costo alto e un compromesso operativo (chi puo' avviare worker dal web) che spetta all'utente; sconsigliata.
Rischio: A elimina la sola vista live, che pero' non consegna output affidabile (ritardo di un ciclo, nessuno Stop).

## Acceptance criteria

- [ ] A: `git grep -nwE "ClockWidget|QueueListenWidget" -- Modules Themes ':!*.md' ':!coverage.xml'` stampa 0 righe.
- [ ] `git grep -n "Process::" -- Modules/Job/app` stampa 0 righe.
- [ ] `git grep -nw beginStream -- Modules ':!*.md'` stampa 0 righe.
- [ ] `git grep -n zibibbo -- Modules/Job` stampa 0 righe.
- [ ] `ls Modules/Job/resources/views/filament/widgets/clock-widget.blade.php Modules/Job/resources/views/filament/widgets/queue-listen.blade.php` fallisce con due "No such file".
- [ ] `Media` ListMediaConverts non referenzia piu' Job `ClockWidget`; PHPStan gated su `Modules/Job` e sui file Media toccati: exit 0.

## Verifica

- I quattro `git grep` degli AC; controprova di ciascuno 0 con `rg -P -e` e, per i `Process::`, una riga di prova incollata temporaneamente (deve comparire e poi sparire).
- `php -l` sui file toccati; PHPStan col gate dei Vincoli.
- Stato dopo la modifica: `JobStatus` e `ListMediaConverts` restano raggiungibili (lettura del codice; niente browser oggi).

## Vincoli

- PHPStan: unica config `laravel/phpstan.neon`, la modifica solo l'utente; mai altri `.neon`, mai `-c`/`--level`, nessun baseline/ignore. Ogni invocazione passa dal gate condiviso: `cd laravel && flock -w 1500 /tmp/claude-1000/-mnt-nas07-var-www--bases-base-quaeris-fila5/aeabb365-8395-48f4-b7d4-9fbb17ad85d3/scratchpad/phpstan-gate.lock nice -n 10 ./vendor/bin/phpstan analyse <path...> --memory-limit=2G --no-progress --error-format=raw` (max ~8 file o un modulo; `analyse Modules` intero solo dopo il "run completo finito" dell'altra sessione).
- Pest e PHPUnit FERMI: il 2026-10-20 `RefreshDatabase` ha fatto `migrate:fresh` su `quaeris_data_test`. Si riprende solo quando la guardia DB e' dentro (story `laravel/Modules/Xot/docs/stories/test-database-guard.story.md`) e l'utente ha confermato che i DB `*_test` sono usa-e-getta. Fino ad allora la verifica e' PHPStan + `php -l` + lettura.
- Concorrenza: altre sessioni scrivono nello stesso repo. Prima di scrivere un file esistente: `bashscripts/lock/check.sh <f> && [ $(( $(date +%s) - $(stat -c %Y <f>) )) -gt 120 ] && bashscripts/lock/lock.sh <f>`; un solo agente PHP per modulo; niente commit, reset, checkout, stash.
- zsh non divide `$VAR` in argomenti: usa array (`A=(x y); cmd $A`) o `xargs -a`. Un pattern `rg` che inizia con `-` richiede `-e`. Un `0` va sempre controprovato (rg -P piu' un secondo metodo).
- Docs: artefatti BMAD solo in `laravel/Modules/<M>/docs/`; nomi senza date; nessun Service (`app/Services` vietata, logica in Spatie QueueableAction con `execute()`); Filament: solo basi `XotBase*`, logica nelle Actions, nessuna stringa UI hardcoded (chiavi in `lang/`).
- Specifici: niente processi figli avviati da una richiesta web; non toccare `$run` finche' una pagina aperta durante il deploy potrebbe averlo nello snapshot (vedi [debug-calls-removal-job](raccolta-storie-e-requisiti-parte-c.md#debug-calls-removal-job-story-40e2c2b41a)).

## Decisioni aperte

1. Ritirare (A), unificare in sola lettura (B) o ripristinare lo streaming (C). Raccomando A ora e B solo se qualcuno chiede la vista live.
2. Se la modifica a `Media/.../ListMediaConverts.php` va fatta in questa story o in una lane Media separata. Raccomando una riga di coordinamento con l'agente Media, stessa sessione.

## Come ripartire

1. `cd /mnt/nas07/var/www/_bases/base_quaeris_fila5/laravel && git grep -nwE "ClockWidget|QueueListenWidget" -- Modules Themes ':!*.md' ':!coverage.xml'` per rimisurare i chiamanti; leggere `Job/app/Filament/Pages/JobStatus.php`.
2. Dopo la risposta dell'utente alla decisione 1, eseguire il ritiro nell'ordine: Media (togliere il montaggio), Job pagina, widget e viste.
3. `git grep` degli AC, `php -l`, PHPStan col gate; aggiornare questa story con lo stato e `debug-calls-removal-job` con il collegamento.


<a id="lang-files-pipe-corruption-job-story-53d18f347f"></a>

## lang files pipe corruption job.story

Fonte `stories/lang-files-pipe-corruption-job.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "lang files pipe corruption job.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang files pipe corruption job.story"
issues: []
discussions: []
~~~

</details>

# Story: file di lingua Job corrotti da una pipe prima di ogni carattere

Status: done

## GitHub (tracciamento)

| Artefatto | URL |
|---|---|
| Issue (module_job_fila5) | https://github.com/laraxot/module_job_fila5/issues/58 |

Pattern gemello di [`Modules/Activity/docs/stories/lang-files-pipe-corruption.story.md`](../../Activity/docs/stories/lang-files-pipe-corruption.story.md)
(issue https://github.com/laraxot/module_job_fila5/issues/58 rimanda a
`laraxot/module_activity_fila5` per il precedente). Story separata perche' `Modules/Job`
e' un submodule con ownership/repo propri, non lo stesso repo di Activity.

## Story

Come agente che esegue root-cause di un crash live (`/user/admin`,
`array_replace_recursive(): Argument #2 must be of type array, int given`), voglio che
gli 8 file di lingua di Job tornino a restituire un array vero, cosi' il loader di
traduzioni Laravel smette di ricevere `int(1)` da uno di essi.

## Acceptance Criteria

1. Gli 8 file in `Modules/Job/lang/lang/it/` aprono con `<?php` e restituiscono un array
   (non `1`), verificato con `include()` + `gettype()`, non solo `php -l`.
2. Zero caratteri `|` di corruzione nei file.
3. Provenienza dichiarata: contenuto ripreso da un commit reale del submodule, non
   ricostruito a mano.

## Tasks / Subtasks

- [x] Individuare gli 8 file corrotti durante lo scan del crash live (AC: 1, 2)
- [x] Confermare il pattern: byte `0x7C` prima di ogni carattere, `<?php` mai contiguo,
      `include()` restituisce `int(1)` (identico a Activity)
- [x] Recuperare da `git -C Modules/Job show a081589c:lang/lang/it/<nome>.php`, scrivere
      nel working tree (AC: 3)
- [x] Verificare via `include()` che ognuno restituisca `array` (AC: 1)
- [x] Lock protocol (check/lock/unlock) sugli 8 path durante l'edit

## Dev Notes

### Perche' `php -l` non basta

Stesso motivo di Activity: senza `<?php` contiguo, PHP tratta il file come testo
inline, non come codice: `php -l` dice "No syntax errors" a vuoto, non perche' il file
sia un array valido.

### File e conteggio chiavi verificato

| file | chiavi top-level |
|---|---:|
| `jobs_waiting.php` | 1 |
| `job_manager.php` | 2 |
| `edit_failed_import_row.php` | 1 |
| `import.php` | 2 |
| `failed_job.php` | 1 |
| `job_batch.php` | 2 |
| `job.php` | 10 |
| `failed_import_row.php` | 1 |

### Origine non determinata

Come per Activity, non e' noto quale strumento abbia inserito le pipe. Non
approfondito in questa sessione (era root-cause del crash live, non un audit dedicato).
Se serve, vale la stessa domanda aperta nella Discussion #21 di Activity.

### Testing standards

Nessun test nuovo, stesso ragionamento di Activity: e' una proprieta' del file
sorgente, non un comportamento di dominio esprimibile in Pest.

### References

- [Source: laravel/Modules/Activity/docs/stories/lang-files-pipe-corruption.story.md]: pattern gemello, stesso meccanismo di corruzione
- [Source: laravel/Modules/User/docs/stories/lang-files-empty-stub-corruption.story.md]: trovato nella stessa sessione, meccanismo diverso, stesso crash live

## Dev Agent Record

### Completion Notes List

- 8/8 file parsano e restituiscono un array con i conteggi sopra.
- Nessun altro file corrotto trovato in `Modules/Job/lang/` durante questa sessione
  (scan non esaustivo, mirato al crash live).

### File List

- `laravel/Modules/Job/lang/lang/it/jobs_waiting.php`: riparato
- `laravel/Modules/Job/lang/lang/it/job_manager.php`: riparato
- `laravel/Modules/Job/lang/lang/it/edit_failed_import_row.php`: riparato
- `laravel/Modules/Job/lang/lang/it/import.php`: riparato
- `laravel/Modules/Job/lang/lang/it/failed_job.php`: riparato
- `laravel/Modules/Job/lang/lang/it/job_batch.php`: riparato
- `laravel/Modules/Job/lang/lang/it/job.php`: riparato
- `laravel/Modules/Job/lang/lang/it/failed_import_row.php`: riparato


<a id="phpstan-cleanup-job-dev-3a9b359817"></a>

## DEV  PHPStan cleanup: Job

Fonte `stories/phpstan-cleanup-job.dev.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[DEV] PHPStan cleanup: Job"
type: dev
module: Job
story: "./phpstan-cleanup-job.story.md"
status: done
created: 2026-10-06
updated: 2026-10-06
tags: [phpstan, cleanup, bmad, job]
~~~

</details>

# [DEV] PHPStan cleanup: Job

## Technical Plan

- Valutato il riuso di `Status`: e' gia' il cast del model, le costanti intere sono residuo
- Non toccare i dati: nessuna migration, nessuna scrittura; solo la lettura (scope) viene allineata al cast

## Files to Modify

- `app/Enums/Status.php` (`isActive()`, `activeCases()`)
- `app/Models/Schedule.php` (costanti rimosse, scope)
- `app/Actions/Schedule/GetActiveSchedulesAction.php` (usa `->active()`)
- `app/Models/Policies/JobBasePolicy.php`
- `app/Filament/Columns/ActionGroup.php`, `app/Filament/Tables/Columns/ActionGroup.php` (duplicati: `public const string ICON_BUTTON_VIEW`, entrambi corretti, nessuno cancellato)
- `app/Models/JobBatch.php` (`public const ?string UPDATED_AT = null`)
- `tests/Unit/Providers/JobProvidersCoverageTest.php`, `tests/Unit/JobScheduleFormCoverageTest.php`, `tests/Fixtures/StubGetCommandsAction.php` (nuovo)

## Implementation Steps

- [x] Mappati i consumatori delle costanti (solo `Schedule` e `Schedule/GetActiveSchedulesAction`)
- [x] Aggiunti `activeCases()`/`isActive()` all'enum; sostituito l'uso delle costanti
- [x] Rimossa la variabile `$xotData` inutilizzata (storia git: aggiunta meccanicamente, mai letta)
- [x] Test provider: usata l'istanza; test form: fixture con nome
- [x] Tipizzate le costanti non segnalate ma ancora con `@var` (ActionGroup x2, JobBatch)
- [x] PHPStan + `php -l`

## Testing

Test eseguiti: nessuno (Pest non lanciato: `.env.testing` punta a MySQL, sqlite in-memory non garantito). `ScheduleBusinessLogicTest::_can_scope_active_and_inactive_schedules` copre gia' gli scope con `Status::Active`/`Status::Inactive` (prima, sul filtro `status = 1`/`0`, un record creato con `Status::Active` non poteva essere trovato dallo scope).

## Verification

```bash
cd laravel && ./vendor/bin/phpstan analyse Modules/Tenant Modules/Activity Modules/Media Modules/AI Modules/UI Modules/Job Modules/Gdpr Modules/TechPlanner Modules/Seo --memory-limit=-1 --no-progress
php -l <file toccati>

```

Esito: 0 errori sui 9 moduli del gruppo (anche con run completo `./vendor/bin/phpstan analyse` senza argomenti).

## Lessons Learned

- Quando esiste gia' un enum per il dominio, le costanti vecchie vanno eliminate **e** le query allineate: il cast e il `where` su costanti intere erano due verita' diverse.
- Le colonne con default booleano legacy (`'1'`) vanno modellate nell'enum (`One`), non nascoste: `activeCases()` rende esplicita l'equivalenza.
- Una variabile 'mai letta' puo' essere un residuo meccanico (qui `XotData::make()`): confermarlo con `git log -p` prima di eliminarla.
- Duplicati lasciati intatti: `Actions/GetActiveSchedulesAction.php` e `Actions/Schedule/GetActiveSchedulesAction.php`; i due `ActionGroup`.
- Da decidere (utente): la colonna `status` e' `boolean` nella migration `create_schedule_table` ma il cast e' un enum a stringa (`active/inactive/trashed`); su MySQL strict la scrittura di `'active'` fallirebbe. Inoltre un eventuale `0` legacy non ha un case (`Status::from('0')` solleva `ValueError`): valutare un case `Zero` o una migrazione dei dati.
- PHPStan non risolve i docblock delle classi anonime in modo stabile: il cache dei name-scope e' indicizzato per file ma il nome della classe anonima contiene un percorso relativo alla radice dell'esecuzione (file singolo, sottoinsieme di moduli, run completo). Esecuzioni con radici diverse lasciano voci inconsistenti e compaiono falsi `missingType.iterableValue`/`missingType.generics` anche con docblock corretti. Fix deterministico: classi **con nome** in `tests/Fixtures/` (convenzione gia' usata nei moduli).


<a id="phpstan-cleanup-job-story-0b3508f0da"></a>

## STORY  PHPStan cleanup: Job

Fonte `stories/phpstan-cleanup-job.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] PHPStan cleanup: Job"
type: story
module: Job
status: done
priority: medium
created: 2026-10-06
updated: 2026-10-06
tags: [phpstan, cleanup, bmad, job]
~~~

</details>

# [STORY] PHPStan cleanup: Job

## User Request

«sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalità, non sull'errore; aumenta la qualità del codice; usa enum al posto delle costanti».

Perimetro: segnalazioni PHPStan (level max) del modulo Job. Errori di partenza: 3 `constantTypeCoverage` (`Schedule::STATUS_*`), 1 `variable.unused` (JobBasePolicy), 1 `variable.unused` (test provider), 2 `missingType.generics` (test con classe anonima).

## Analysis

**Scopo del codice.** `Schedule` e' una voce di scheduler (comando + espressione cron) gestita da Filament; `GetActiveSchedulesAction`/`ScheduleService`
leggono le voci *attive* per registrarle. Lo stato e' gia' un enum (`Modules\Job\Enums\Status`, cast in `Schedule::casts()`, usato da
`ScheduleObserver`, dai test e dalla tabella), ma le tre costanti intere `STATUS_INACTIVE=0/ACTIVE=1/TRASHED=2` erano rimaste e **contraddicevano il cast**:
`scopeActive()` cercava `status = 1` mentre il codice scrive `'active'`/`'inactive'`/`'trashed'`. Nessun consumatore esterno (grep su `Modules`/`Themes`).

Soluzione: riuso di `Status` (nessun enum nuovo), costanti rimosse.
- `Status::activeCases()` / `isActive()`: `Active` **e** `One` (il valore legacy `'1'`, default booleano della colonna nella migration) rendono lo Schedule eseguibile.
- `scopeActive()` -> `whereIn('status', Status::activeCases())`; `scopeInactive()` -> `Status::Inactive`; `Actions/Schedule/GetActiveSchedulesAction` usa lo scope invece di ripetere il `where`.

`JobBasePolicy::before()` assegnava `$xotData = XotData::make()` senza leggerlo (aggiunto da un commit meccanico "migrate to instance-based schema"): la logica reale e' solo il bypass `super-admin`. Rimosso.

`JobProvidersCoverageTest` istanziava `AdminPanelProvider` senza usarlo: ora l'istanza e' verificata (valore reale della proprieta' `module`, non solo il default).
`JobScheduleFormCoverageTest` usava una classe anonima con `DataCollection<int, CommandData>`: sostituita da `tests/Fixtures/StubGetCommandsAction` (classe con nome, vedi Lessons).

## Acceptance Criteria

- [x] Nessuna costante `STATUS_*` in `Schedule`; lo stato e' sempre `Status` (cast, scope, action, observer)
- [x] `scopeActive()` include `Status::Active` e il legacy `One`
- [x] `JobBasePolicy` senza variabile morta; test che usano le variabili dichiarate
- [x] Nessuna classe anonima con tipi iterabili/generici nei test segnalati
- [x] PHPStan: 0 errori sul modulo Job (run per path e run completo)

## GitHub (tracciamento)

- Issue: TODO (gh non installato su questa macchina)
- Discussion: TODO

Dev story: [phpstan-cleanup-job.dev.md](raccolta-storie-e-requisiti-parte-d.md#phpstan-cleanup-job-dev-3a9b359817)


<a id="phpstan-zero-errors-job-dev-7cfceb2d08"></a>

## DEV  PHPStan zero errori - modulo Job

Fonte `stories/phpstan-zero-errors-job.dev.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[DEV] PHPStan zero errori - modulo Job"
type: dev-story
status: done
created: 2026-10-28
updated: 2026-10-28
tags: [phpstan, job, lessons-learned]
~~~

</details>

# Dev Story - Job 165 -> 0

## Implementation Steps
1. [x] Raggruppo per causa: import persi da `7ae39800`, typo `$retentionDays`, chiavi lang duplicate, test con variabile sbagliata, closure senza tipo
2. [x] Ripristino import (`git show 7ae39800^` solo lettura) e `XotBaseTextColumn` per `ScheduleArguments`
3. [x] `JobManager::prunable()`, `lang/it/job.php`, `FormatSecondsTest`, tipi closure
4. [x] `phpstan analyse Modules/Job` = 0

## Lessons Learned
- Un errore `class.notFound ... Modules\X\Filament\Resources\TextInput` = `use` mancante, non classe cancellata.
- Risolvere i marker di merge tenendo "un lato" scarta anche i suoi `use`: riverificare gli import.
- Chiavi duplicate in un array `lang` = merge che ha riaggiunto lo stesso blocco: confrontare i valori, tenere la forma estesa.

## Decisioni aperte
- **`Schedule.status`**: migrazione `boolean('status')->default(true)` ma cast `Status::class` (backed enum string `active|inactive|trashed|1`). `1` -> `Status::One`, `0` -> `Status::from('0')` = `ValueError`. Non toccato (nessun errore PHPStan; serve decidere se la colonna diventa string o se l'enum ha un case `'0'`).
- `JobManager::prunable()`: `config('jobs.pruning.retention_days')` da env arriva spesso come stringa -> `is_int` fallisce e ricade su 365. Non toccato.
- Docs `dry-kiss-analysis-conflict.md`, `dry-kiss-analysis-job-module.md`, `dry-kiss.md` contengono ancora marker di merge; `dry-kiss-analysis-modulo-job.md` e `dry-kiss-analysis-modulo-job-scores.md` hanno lo stesso contenuto (duplicato, da unire senza cancellare).


<a id="phpstan-zero-errors-job-story-e0ada3b76b"></a>

## STORY  PHPStan zero errori - modulo Job

Fonte `stories/phpstan-zero-errors-job.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] PHPStan zero errori - modulo Job"
type: story
status: done
priority: high
created: 2026-10-28
updated: 2026-10-28
tags: [phpstan, job, merge-conflict, filament, bmad]
~~~

</details>

# Story: PHPStan zero errori - modulo Job

## User Request
Swarm PHPStan Modules: azzerare gli errori di `laravel/Modules/Job` risolvendo la causa, non l'errore (brief condiviso del 2026-10-28).

## Analysis
Baseline: **165 errori** in 10 file (120 in `app/`). Una sola causa maggiore: il commit `7ae39800` ("." - rimozione dei marker di merge) ha lasciato file senza i `use` del lato scartato.
- `ScheduleArguments extends TextColumn` senza import, `ImportResource`, `FailedImportRowResource`, `ScheduleResource` senza gli import Filament (`TextInput`, `Select`, `Section`, `Get`, `Set`, `Repeater`, ...), `GetCommandsAction`, `Corn`, `Assert`: classi risolte nel namespace del file (`Modules\Job\Filament\Resources\TextInput`) -> `class.notFound` e, a cascata, ~65 `method.nonObject` (tipo `mixed` da classe sconosciuta). Ripristinati gli import come in `git show 7ae39800^`; la colonna estende `XotBaseTextColumn` (regola Xot: mai Filament nudo).
- `ScheduleArgumentsProbe::make()` (11) e le proprieta' `$fakeState` (mixed): stessa causa, la fixture eredita da `ScheduleArguments` che era rotta.
- `JobManager::prunable()`: il merge teneva `$retentionDays` (HEAD) nell'uso e `$retention_days` (theirs) nell'assegnazione -> variabile mai definita, e **la retention configurata veniva ignorata** (`Undefined variable` = `null` -> `subDays(null)`). Unificata su `$retentionDays`.
- `lang/it/job.php`: 6 chiavi duplicate (`scheduled_at`, `started_at`, `finished_at`, `error_message`, `retry_count`, `max_retries`) reintrodotte dal lato HEAD con contenuto identico al blocco esteso gia' presente; tenuto il blocco esteso, mantenuta la sola chiave nuova `value`.
- `FormatSecondsTest`: `$probe` assegnato ma letto `$formatter` (variabile mai definita): test che non asseriva nulla. Rinominata; aspettative verificate a mano sul trait (`1 m 30 s`, `2 h 0 m 0 s`).
- `typeCoverage.paramTypeCoverage`: closure senza tipo in `GetCommandsAction` (`InputArgument`/`InputOption`) e `GetTaskCommandsAction` (`Command`, tolto il `@var` che mentiva).

## Result
`./vendor/bin/phpstan analyse Modules/Job --memory-limit=-1` : **165 -> 0 errori** (exit 0). `php -l` pulito sui file toccati. **Pest non eseguito** (`.env.testing` = MySQL).

## Acceptance Criteria
- [x] PHPStan Modules/Job = 0 errori, senza ignore/baseline/`phpstan.neon` toccato
- [x] Nessun file cancellato; nessun commit
- [x] `docs/dry-kiss-analysis-storico.md` rinominato `dry-kiss-analysis-modulo-job-scores.md` (data in frontmatter)
- [ ] Pest `ScheduleArgumentsTest` / `FormatSecondsTest` in sqlite
- [ ] Decisione su `Schedule.status` (vedi dev-story)

## GitHub
### Issues
- TODO (gh non installato)
### Discussions
- TODO


<a id="uppercase-root-dir-config-regression-story-49029e2c2f"></a>

## Regressione: Modules/Job/Config (maiuscolo) ricomparso nella root del modulo

Fonte `stories/uppercase-root-dir-config-regression.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "uppercase root dir config regression.story"
issues: []
discussions: []
id: story-uppercase-root-dir-config-regression
slug: uppercase-root-dir-config-regression
status: investigated
priority: medium
title: Regressione: Modules/Job/Config (maiuscolo) ricomparso nella root del modulo
created_at: 2026-09-22
updated_at: 2026-09-22
bmad_phase: analysis
module: Job
~~~

</details>

# Regressione naming: Modules/Job/Config

## Contesto

Audit trasversale (2026-09-22, swarm parallelo su tutti i Moduli/Temi) per la
regola "nessuna cartella con maiuscole nella root di un modulo": SSoT:
`Modules/Xot/docs/case-sensitivity-rules.md`. Trovata `Modules/Job/Config/`
(maiuscolo) nella root, accanto alla `Modules/Job/config/` (minuscolo) già
corretta.

## Storia pregressa (git log -S / --follow)

- `d2d396cd73` (2026-07-07, "Fix module directory naming convention: remove
  capitals from root") aveva già risolto il caso, spostando
  `Job/Config/{.gitkeep,config.php}` dentro `Job/config/Config/...`.
- `a54cefa9e0` (2026-08-18, "fix: remove case-insensitive duplicate paths
  with identical content") ha ulteriormente ripulito 318 coppie
  case-duplicate a livello repo.
- `4d7c57c209` (2026-09-15, "feat(ptv): fix getTableColumns final +
  quality-gates update + random-parallel-correction (swarm/bmad/second-brain)")
  ha **ri-creato** `Modules/Job/Config/.gitkeep` e
  `Modules/Job/Config/config.php` (contenuto `return [];`) come side-effect
  non intenzionale di un lavoro non correlato (verosimilmente uno swarm/agent
  che ha girato `php artisan module:make-config` o simile, che per default
  nwidart-modules genera lo stub in `Config/` PascalCase).

## Stato attuale

- `Modules/Job/config/config.php`: **canonico**, contenuto reale
  (`'name' => 'Job', 'icon' => 'job-icon'`), nessun riferimento rotto.
- `Modules/Job/Config/config.php`: **stub vuoto** (`return [];`), nessun
  riferimento nel codice (grep su `Modules/Job` e su `composer.json` /
  `module.json`: zero hit), quasi certamente scaffolding morto rigenerato per
  errore.

## Raccomandazione

Eliminare `Modules/Job/Config/` (intera directory, stub vuoto e non
referenziato). Nessun merge necessario: `config/config.php` è già completo e
canonico. Rischio: basso (nessuna referenza trovata), ma verificare con
`grep -r` post-fix + un `php artisan config:clear` / avvio smoke test del
modulo prima di committare, per escludere autoload cache stantio.

## Follow-up non in scope (annotato, non eseguito)

`Modules/Job/docs/` ha ~5 varianti quasi duplicate di indice
(`00-INDEX.md`, `00-index.md`, `INDEX.md`, `INDEX_GENERATED.md`,
`index-generated.md`, `index.md`, `index_generated.md`, `rules-index.md`):
candidato per una story di consolidamento dedicata (pattern già visto in
`docs-index-audit.story.md`, 2026-09-03).


<a id="xotbaseresourcetable-dead-code-followup-job-story-87e71cb1da"></a>

## Follow-up: Table class dead code + $model bug (JobBatchResource, JobsWaitingResource)

Fonte `stories/xotbaseresourcetable-dead-code-followup-job.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "xotbaseresourcetable dead code followup job.story"
issues: []
discussions: []
id: story-job-xotbaseresourcetable-dead-code-followup
slug: xotbaseresourcetable-dead-code-followup-job
status: done
priority: medium
title: "Follow-up: Table class dead code + $model bug (JobBatchResource, JobsWaitingResource)"
created_at: 2026-09-11
updated_at: 2026-09-11
bmad_phase: dev
module: Job
owned_scope:
  - app/Filament/Resources/JobBatchResource/Tables/JobBatchsTable.php (deleted)
  - app/Filament/Resources/JobsWaitingResource.php
  - app/Filament/Resources/JobsWaitingResource/Tables/JobsWaitingsTable.php
  - app/Filament/Resources/JobsWaitingResource/Tables/JobsTable.php (deleted)
  - tests/Unit/Filament/Resources/JobsWaitingResourceModelTest.php (new)
  - docs/coverage.md
github_issue: null
github_discussion: null
related:
  - "../../../../docs/stories/xotbaseresourcetable-dead-code-duplicate-table-classes-followup.story.md"
  - "./xotbaseresourcetable-model-audit-job-batch-a.story.md"
~~~

</details>

# Follow-up: Table class dead code + `$model` bug (`JobBatchResource`, `JobsWaitingResource`)

## Contesto

Task assegnato dall'orchestratore per risolvere, nel modulo Job, i 2 item
segnalati (non ancora agiti) dalla story root
`xotbaseresourcetable-dead-code-duplicate-table-classes-followup.story.md`, che a
sua volta deriva dall'epic `xotbaseresourcetable-model-property-and-column-audit`.
La story di modulo `xotbaseresourcetable-model-audit-job-batch-a.story.md`
(status `done`, stessa data) aveva già documentato entrambi i casi come dead code
ma esplicitamente **non** li aveva risolti ("non è un errore da correggere in
questo batch, la Resource è la fonte autorevole, per istruzioni task": task
diverso, solo audit). Questo follow-up chiude quel lavoro lasciato in sospeso.

## Item 1: `JobBatchResource/Tables/JobBatchsTable.php` (typo di pluralizzazione)

**Verifica prima di cancellare** (`git log --follow`):
`JobBatchsTable.php` e `JobBatchesTable.php` sono stati creati **nello stesso
commit** (`a1d95ea2`, 2026-09-10), non in commit separati: quindi non è un
refactor a metà con un file "vecchio" e uno "nuovo": sono stati generati insieme,
uno come sottoinsieme dell'altro (`JobBatchsTable` non ha mai avuto
`getTableHeaderActions()`/`getTableBulkActions()`, `JobBatchesTable` sì fin
dall'inizio). `XotBaseResource::getTableClass()` su `JobBatchResource` risolve
`Str::plural('JobBatch')` = `'JobBatches'` → **`JobBatchesTable`**, mai
`JobBatchsTable` (typo, manca la "e"). `grep -rn JobBatchsTable` sull'intero
repo: zero riferimenti in codice, solo in documentazione (che descrive il dead
code, non lo usa).

**Azione**: cancellato `app/Filament/Resources/JobBatchResource/Tables/JobBatchsTable.php`
(`git rm`).

## Item 2: `JobsWaitingResource` usa `Job::class` invece di `JobsWaiting::class`

**Diagnosi**: è un bug reale, non un caso di "model non più esistente". Evidenze:

1. `Modules\Job\Models\JobsWaiting extends Job {}` esiste, è un model concreto
   (stessa tabella di `Job`, nessun override: coerente con "vista dedicata sullo
   stesso storage").
2. Ha una `JobsWaitingFactory` dedicata (`database/factories/JobsWaitingFactory.php`)
   e una `JobsWaitingPolicy` dedicata (`app/Models/Policies/JobsWaitingPolicy.php`,
   estende `JobBasePolicy`): infrastruttura costruita apposta, mai raggiunta.
3. Verificato via tinker **prima del fix**: `Gate::getPolicyFor(JobsWaiting::class)`
   risolve comunque `JobsWaitingPolicy` (binding per classe target, indipendente dal
   bug), ma la Resource, usando `Job::class` come `$model`, autorizzava le sue azioni
   con `JobPolicy` (quella di `Job`, non quella di `JobsWaiting`): la policy
   dedicata restava scritta ma inerte rispetto a questa Resource.
4. `JobResource` esiste già e possiede legittimamente `Job::class` con CRUD
   completo (`BoardJobs`, `CreateJob`, `EditJob`, `ListJobs`,
   `JobStatsOverview`). Far puntare anche `JobsWaitingResource` a `Job::class`
   la rendeva un doppione accidentale di `JobResource`, non una vista filtrata
   sulle sole "waiting jobs".
5. Le 4 Pages di `JobsWaitingResource` (`CreateJobsWaiting`, `EditJobsWaiting`,
   `ListJobsWaiting`, `ListJobsWaitings`) sono già nominate per `JobsWaiting`, non
   per `Job`: ulteriore segnale che l'intento originale era `JobsWaiting::class`.

**Fix applicato**: `JobsWaitingResource::$model = JobsWaiting::class` (era
`Job::class`).

**Conseguenza verificata via tinker** (prima/dopo):

| | Prima | Dopo |
|---|---|---|
| `JobsWaitingResource::getModel()` | `Job` | `JobsWaiting` |
| `JobsWaitingResource::getTableClass()` | `JobsWaitingResource\Tables\JobsTable` | `JobsWaitingResource\Tables\JobsWaitingsTable` |
| `Gate::getPolicyFor()` per la Resource | `JobPolicy` | `JobsWaitingPolicy` |

Il fix rende **vivo** `JobsWaitingsTable.php` (prima dead code) e rende
**morto** `JobsWaitingResource/Tables/JobsTable.php`: verificato con
`git log --follow` che è stato creato nello stesso commit di
`JobsWaitingsTable.php` (`a1d95ea2`), contenuto byte-identico a parte il nome
della classe e byte-identico anche a `JobResource/Tables/JobsTable.php`
(namespace diverso, nessuna collisione PHP, ma stesso identico scopo: puro
doppione, non un refactor in corso). Nessun riferimento nel codice
(`grep -rn "JobsWaitingResource\\\\Tables\\\\JobsTable"`: zero). **Cancellato**
insieme al fix, stessa logica dell'Item 1.

Aggiornato anche `JobsWaitingsTable::$model` da `Job::class` a
`JobsWaiting::class` (proprietà non letta da `XotBaseResourceTable`: verificato
`grep -n model` sulla classe base, zero occorrenze: ma lasciata sbagliata
sarebbe stata fuorviante ora che la classe è quella effettivamente risolta).

## Guard test

`tests/Unit/Filament/Resources/JobsWaitingResourceModelTest.php` (nuovo, 4
assert, gruppo `no-job-db`): fissa `getModel()`/`getTableClass()` per entrambe
le Resource, per lo stesso motivo documentato in memoria di progetto
("guard-test-beats-code-reading-multiagent": questa classe di bug, `$model`
sbagliato che rompe la risoluzione per convenzione, si è già vista ripetersi in
altri moduli durante l'audit `xotbaseresourcetable-model-property-and-column-audit`).

## Verifica

- `cd laravel && vendor/bin/phpstan analyse Modules/Job --no-progress`: **[OK] No errors**.
- `cd laravel/Modules/Job && bash ../../tools/phpmd.sh <file> text ../../../docs/phpmd.ruleset.xml`
  sui 4 file toccati: **0 violazioni** (unico finding, pre-esistente e non
  toccato da questo diff: `JobsWaitingResource.php:24 LongVariable
  $shouldRegisterNavigation`, proprietà standard Filament).
- `cd laravel && XDEBUG_MODE=coverage vendor/bin/pest Modules/Job`: **323
  passed, 27 failed** (976 assertions, 180.23s). I 27 fallimenti sono
  pre-esistenti, non toccati da questo diff: dettaglio completo in
  `docs/coverage.md` (2026-09-11): incompatibilità Mockery in un helper
  condiviso (`JobExecuteCoverage50Test.php:70`) + un bug indipendente
  (chiamata statica a un metodo non statico) + asserzioni su `Task`/`Status`
  scollegate da `JobBatch`/`JobsWaiting`. Il nuovo guard test (4/4) e i test
  preesistenti che toccano `JobBatch`/le Table (`JobBatchBusinessLogicTest` -
  12/13 passano, l'unico fallimento è un'asserzione su dati DB condivisi non
  collegata al codice toccato) non mostrano regressioni introdotte da questo
  fix.

## GitHub

Nessuna issue aperta oggi in `laraxot/module_job_fila5` per questo audit
(`gh issue list --search "model-audit" --state all`: nessun risultato). Non
inventato un numero: nessun commento postato, come da istruzione esplicita
del task.


<a id="xotbaseresourcetable-model-audit-job-batch-a-story-ac1b55b317"></a>

## Audit $model + colonne + UX: XotBaseResourceTable del modulo Job

Fonte `stories/xotbaseresourcetable-model-audit-job-batch-a.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "xotbaseresourcetable model audit job batch a.story"
issues: []
discussions: []
id: story-job-xotbaseresourcetable-model-audit-batch-a
slug: xotbaseresourcetable-model-audit-job-batch-a
status: done
priority: medium
title: "Audit $model + colonne + UX: XotBaseResourceTable del modulo Job"
created_at: 2026-09-11
updated_at: 2026-09-11
bmad_phase: dev
module: Job
owned_scope:
  - app/Filament/Resources/ExportResource/Tables/ExportsTable.php
  - app/Filament/Resources/FailedImportRowResource/Tables/FailedImportRowsTable.php
  - app/Filament/Resources/FailedJobResource/Tables/FailedJobsTable.php
  - app/Filament/Resources/ImportResource/Tables/ImportsTable.php
  - app/Filament/Resources/JobBatchResource/Tables/JobBatchesTable.php
  - app/Filament/Resources/JobBatchResource/Tables/JobBatchsTable.php
  - app/Filament/Resources/JobManagerResource/Tables/JobManagersTable.php
  - app/Filament/Resources/JobResource/Tables/JobsTable.php
  - app/Filament/Resources/JobsWaitingResource/Tables/JobsTable.php
  - app/Filament/Resources/JobsWaitingResource/Tables/JobsWaitingsTable.php
  - app/Filament/Resources/ScheduleResource/Tables/SchedulesTable.php
github_issue: null
github_discussion: null
~~~

</details>

# Modulo Job: audit `$model` + colonne reali + UX sulle XotBaseResourceTable

## Contesto

Batch di audit coordinato su tutte le classi `*Table extends XotBaseResourceTable`
del modulo Job (11 file), come da task orchestratore
`xotbaseresourcetable-model-audit`. Nessuna issue/discussion GitHub dedicata è stata
richiesta per questo batch: il coordinamento è avvenuto solo via lock file
(`bashscripts/lock/lock.sh`) sul singolo file toccato, coerente con la convenzione
locale "story a mano, niente skill bmad-*" già in memoria di progetto.

## Task 1: `protected static string $model`

Alla presa in carico di questo batch, **tutti gli 11 file avevano già** la property
`protected static string $model = X::class;` impostata correttamente (probabilmente
un'altra sessione/batch aveva già eseguito questo stesso task in parallelo: i file
risultavano `M` in `git status` fin dall'inizio). Verifica di autorevolezza fatta
comunque leggendo ogni Resource sorella e/o il fallback `XotBaseResource::getModel()`:

| Table file | Model autorevole | Fonte |
|---|---|---|
| `ExportResource/Tables/ExportsTable.php` | `Export::class` | `ExportResource::$model` esplicito |
| `FailedImportRowResource/Tables/FailedImportRowsTable.php` | `FailedImportRow::class` | `FailedImportRowResource::$model` esplicito |
| `FailedJobResource/Tables/FailedJobsTable.php` | `FailedJob::class` | `FailedJobResource::$model` esplicito |
| `ImportResource/Tables/ImportsTable.php` | `Import::class` | `ImportResource::$model` esplicito |
| `JobBatchResource/Tables/JobBatchesTable.php` | `JobBatch::class` | `JobBatchResource::$model` è **commentato** (`// protected static ?string $model = JobBatch::class;`); risolto da `XotBaseResource::getModel()` per convenzione `Modules\Job\Models\JobBatch` (verificato: la classe esiste ed estende `Model`) |
| `JobBatchResource/Tables/JobBatchsTable.php` | `JobBatch::class` | idem sopra: vedi nota dead-code |
| `JobManagerResource/Tables/JobManagersTable.php` | `JobManager::class` | `JobManagerResource::$model` esplicito |
| `JobResource/Tables/JobsTable.php` | `Job::class` | `JobResource::$model` esplicito |
| `JobsWaitingResource/Tables/JobsTable.php` | `Job::class` | `JobsWaitingResource::$model` esplicito: **non** `JobsWaiting::class`, vedi nota sotto |
| `JobsWaitingResource/Tables/JobsWaitingsTable.php` | `Job::class` | idem sopra: vedi nota dead-code |
| `ScheduleResource/Tables/SchedulesTable.php` | `Schedule::class` | `ScheduleResource::$model` esplicito |

### Nota: `JobsWaitingResource` usa `Job::class`, non `JobsWaiting::class`

Esiste un model dedicato `Modules\Job\Models\JobsWaiting extends Job` (stessa tabella,
nessun override), ma `JobsWaitingResource` dichiara esplicitamente
`protected static ?string $model = Job::class;`. Non è un errore da correggere in
questo batch (la Resource è la fonte autorevole, per istruzioni task): segnalato qui
perché spiega anche il dead code sotto.

### Dead code rilevato (non toccato, solo segnalato: regola disciplina §7)

`XotBaseResource::getTableClass()` costruisce il nome della classe Table come
`Str::plural(class_basename(getModel())) . 'Table'`, quindi la Table realmente
usata a runtime dipende dal `$model` della Resource, non dal nome del file:

- `JobBatchResource`: `getModel()` risolve a `JobBatch` → `Str::plural('JobBatch')`
  = `JobBatches` (verificato via tinker) → classe attesa `JobBatchesTable`.
  **`JobBatchesTable.php` è quella referenziata a runtime.**
  `JobBatchsTable.php` (senza "e", typo di pluralizzazione) **non è mai referenziata
  da `getTableClass()`**: contenuto quasi identico a `JobBatchesTable.php` (stesse
  colonne, stesso `$model`) ma senza `getTableHeaderActions()`/`getTableBulkActions()`.
  Dead code, non cancellato.
- `JobsWaitingResource`: `getModel()` = `Job::class` → `Str::plural('Job')` = `Jobs`
  (verificato via tinker) → classe attesa `JobsTable`.
  **`JobsWaitingResource/Tables/JobsTable.php` è quella referenziata a runtime.**
  `JobsWaitingsTable.php` (che pluralizza `JobsWaiting`, coerente con un vecchio
  `$model = JobsWaiting::class` mai committato o già rimosso) **non è mai
  referenziata**. Contenuto identico a `JobsTable.php` dello stesso namespace.
  Dead code, non cancellato.

Entrambi i casi sono coerenti con un refactor storico (rinominazione plurale o
cambio di `$model`) che ha lasciato il vecchio file orfano. Nessuna Resource li
referenzia con `getTableClass()`; verificato leggendo la funzione in
`Modules/Xot/app/Filament/Resources/XotBaseResource.php` e confermando la
pluralizzazione via `php artisan tinker`.

## Task 2: verifica colonne reali

Colonne reali ottenute in sola lettura via
`Schema::connection($conn)->getColumnListing($table)` (connessione `job` per tutti
i model di questo modulo). Per ognuna delle 11 classi, tutte le chiavi dirette
(senza punto) di `getTableColumns()` esistono nella tabella reale. Nessuna colonna
sospetta/rinominata/rimossa trovata: verifica: `ok` per tutti gli 11 file.

Dettaglio (colonne dirette usate vs colonne reali, sottoinsieme sempre verificato):

- `Export` (tabella `exports`): `file_name, processed_rows, total_rows,
  successful_rows, completed_at, created_at`: tutte presenti. OK.
- `FailedImportRow` (tabella `failed_import_rows`): `import_id, validation_error,
  created_at`: tutte presenti. OK.
- `FailedJob` (tabella `failed_jobs`): `id, connection, queue, exception,
  failed_at`: tutte presenti. OK. Rilevata inoltre colonna reale `uuid`
  (identificatore usato da `php artisan queue:retry {uuid}`) mai mostrata in
  tabella: vedi Task 3.
- `Import` (tabella `imports`): stesse chiavi di `Export`. OK.
- `JobBatch` (tabella `job_batches`): `name, total_jobs, pending_jobs,
  failed_jobs, created_at, finished_at, cancelled_at, id`: tutte presenti. OK
  (in entrambi i file, vivo e dead-code).
- `JobManager` (tabella `job_managers`): `name, queue, failed, attempt, progress,
  started_at, finished_at`: tutte presenti. OK.
- `Job` (tabella `jobs`, config `queue.connections.database.table`): `id, queue,
  attempts, available_at, reserved_at, created_at`: tutte presenti. OK (in
  entrambi i namespace `JobResource` e `JobsWaitingResource`, e nel dead-code
  `JobsWaitingsTable`).
- `Schedule` (tabella `schedules`): `command, expression, status, command_custom,
  created_at, updated_at`: tutte presenti. OK.

Nessun `git log -S` necessario: zero chiavi sospette da investigare.

## Task 3: miglioria UX (unica, mirata, basso rischio)

Unica modifica applicata: `FailedJobResource/Tables/FailedJobsTable.php`.

1. Aggiunta colonna `uuid` (`TextColumn::make('uuid')->searchable()->copyable()
   ->toggleable(isToggledHiddenByDefault: true)`): la tabella reale `failed_jobs`
   ha `id` auto-increment (`$table->id()`) e `uuid` come identificatore stabile
  : è il valore che serve per `php artisan queue:retry {uuid}`. Prima di questa
   modifica non era mai mostrato in tabella. Aggiunta additiva, nessuna colonna
   rimossa, `toggleable` nascosta di default per non alterare la vista corrente.
2. Aggiunto `->searchable()` alla colonna `exception` (prima solo `wrap()->limit(120)`):
   permette di cercare i job falliti per messaggio d'errore, colonna testuale
   ovviamente cercabile e non ancora coperta.

Nessun'altra Table del batch ha ricevuto modifiche: tutte le altre avevano già
`searchable()`/`sortable()`/`dateTime()`/`badge()` applicati in modo coerente sulle
colonne di testo/data/enum pertinenti (probabile esito di un batch precedente sullo
stesso task, dato che tutti gli 11 file risultavano già `M` in git status all'avvio
di questa sessione). Non è stata creata nessuna nuova classe Column condivisa;
dove esisteva un candidato a colonna aggregata "persona" (`Export`/`Import` hanno
`user_id`/`user_type`, `Export` eredita anche una relation `user()` da
`Filament\Actions\Exports\Models\Export`) si è scelto di **non** aggiungerla in
questo batch per rischio di collisione con altri batch paralleli sugli stessi file
e per restare nel perimetro "basso rischio" richiesto.

## Verifica

- `php -l` su `FailedJobsTable.php`: nessun errore di sintassi.
- `vendor/bin/phpstan analyse <11 file elencati in owned_scope> --no-progress` da
  `/var/www/_bases/base_quaeris_fila5/laravel`: **`[OK] No errors`**.
  Un primo tentativo è fallito con un errore di bootstrap Filament
  (`syntax error, unexpected token "<<"`) causato da un file di un altro modulo in
  edit concorrente da un'altra sessione (pattern noto, vedi memoria
  "misurare mentre un altro scrive"); il retry pochi secondi dopo è passato pulito
 : non era un problema di questi 11 file (confermato anche da `php -l` isolato,
  passato subito).

## File toccati in questo batch

Solo `app/Filament/Resources/FailedJobResource/Tables/FailedJobsTable.php` ha
ricevuto un diff da questa sessione. Gli altri 10 file dell'`owned_scope` erano già
modificati nel working tree prima dell'avvio di questa sessione (property `$model`
già presente, colonne già verificate come corrette, UX già coerente): inclusi qui
solo a scopo di tracciamento/verifica, non ri-editati.
