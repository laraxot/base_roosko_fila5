# product-stories-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/bmad/00-index.md`

---
title: "Indice BMAD — Job"
type: index
status: active
updated: 2026-11-16
module: Job
qmd: "indice BMAD Job audit purpose piano stories"
---

# Indice BMAD — Job

- [Purpose](./purpose.md)
- [Audit](./audit.md)
- [Audit dettagliato](./audits/job-audit.md)
- [Architettura](domain-07.md#architecture-93fb08bfac)
- [Decision log](./decision-log.md)
- [Epics](./epics.md)
- [Brainstorming](./brainstorming.md)
- [Piano di miglioramento](./piano-miglioramento.md)
- [ECC audit](domain-01.md)
- [Story audit modulo](product-stories-01.md)
- [ECC](domain-01.md)
- [Purpose root](../purpose.md)


---

## Fonte: `docs/bmad/README.md`

---
title: "Job — BMAD dossier"
type: bmad-module-dossier
module: Job
status: baseline
updated: 2026-10-07
tags: [bmad, queues, scheduler, operations]
qmd: "Job module purpose architecture PRD epics gaps release"
issues: ["https://github.com/laraxot/base_fixcity_fila5/issues/383"]
discussions: ["https://github.com/laraxot/base_fixcity_fila5/discussions/392"]
---
# Job BMAD dossier
**Purpose / product brief:** run and observe asynchronous work, imports, exports, retries and schedules without losing domain transactions.
**Architecture:** Laravel queues/jobs/actions with idempotency and after-commit dispatch; Job must not own Fixcity semantics.
**PRD:** queue health, retry/backoff, failed-job replay, scheduler visibility, import/export progress and safe cancellation.
**Epics:** worker reliability; operations dashboard; replay/retention.
**Discovered gaps:** candidate worker/failed_jobs/alerts are unverified; define idempotency keys, retention, replay ownership and RPO/RTO.
**Release gate:** injected failure, replay without duplication, queue-depth alert and runbook evidence.


---

## Fonte: `docs/bmad/filament-blueprint.md`

---
title: "Filament Blueprint: Job"
type: filament-blueprint
status: active
module: Job
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, filament, blueprint, job]
qmd: "filament blueprint job xotbase resource widget"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
---

# Scopo

Contratto Filament del modulo **Job**: chrome BO e/o widget FO senza violare
i confini di dominio.

## Regole non negoziabili

1. Estendere solo `XotBaseResource` / `XotBaseWidget` / basi Xot: mai classi Filament dirette.
2. Nessun `->label()` hardcoded: chiavi in `lang/<locale>/` del modulo.
3. Business logic nelle Actions del modulo, non nei form hooks grassi.
4. FO: widget montati esplicitamente; non abusare `discoverWidgets` per chrome.

## Resource / widget

- `JobResource`
- `FailedJobResource`
- `ImportResource`
- `ExportResource`

## Form / Table / Infolist

Preferire triad schema dedicati (`*Form`, `*Table`, `*Infolist`) quando la Resource
cresce oltre pochi campi. Enum tipizzati al posto di option array.

## Policy e tenant

Ogni query Filament rispetta tenant + policy del modello owner. Nessun elenco
cross-tenant per comodita admin.

## Related

- Planning: [bmad-planning.md](../bmad-planning.md)
- Brainstorming: [bmad-brainstorming.md](domain-07.md#bmad-brainstorming-e796c49dcf)


---

## Fonte: `docs/bmad/index.md`

---
created: 2026-12-01
status: active
updated: 2026-12-16
title: Job — indice BMAD
type: index
tags: [docs, bmad, job]
qmd: "Job indice BMAD documentazione"
---

# Job — indice BMAD

## Canonico

- [Entry point audit 2026-11-16](product-stories-01.md): [purpose](./purpose.md), [architecture](../architecture.md), [decision-log](./decision-log.md), [epics](./epics.md), [brainstorming](./brainstorming.md), [audit](./audit.md), [piano](./piano-miglioramento.md), [story](product-stories-01.md)
- [README BMAD](product-stories-01.md)
- Story in `stories/`:
  - [0005-e1-job-policy-create-deny.story.md](product-stories-01.md) — policy di creazione job negata (E1).
  - [0006-module-bmad-audit.story.md](product-stories-01.md) — audit BMAD del modulo (quella senza prefisso era un duplicato ed e' stata rimossa).
  - [0000-template.story.md](product-stories-01.md) — template.
- [Wiki del modulo](../wiki/)

## Legacy da consultare, non da estendere

- [Integration storiche](../_integration/)
- [Chat](../chat/)
- [Raw/import](../raw/)
- [Roadmap storiche](../roadmap/)
- [Epiche duplicate](../epics/)

La documentazione nuova va in `docs/bmad/`; i documenti legacy restano referenziati finché una story dedicata non ne decide la migrazione.


---

## Fonte: `docs/bmad/stories/12.3.root-hygiene-conflict-markers.story.md`

---
id: "12.3"
epic: 12
story: "3"
title: "Job: marker conflitto in README + igiene root"
slug: root-hygiene-conflict-markers
status: done
scope: module:Job
created: 2026-09-22
updated: 2026-09-22
qmd: "job conflict markers readme architecture untitled backup hygiene phpstan"
github:
  repository: https://github.com/laraxot/module_job_fila5
  issues: https://github.com/laraxot/module_job_fila5/issues/59
  discussions: https://github.com/laraxot/module_job_fila5/discussions/55
  issue_status: "aperto #59: 2026-09-22"
related:
  - ../livewire-inventory.md
  - ../livewire-widget-epics.md
  - ../../stories/12.1.retire-job-http-livewire.story.md
  - ../../stories/uppercase-root-dir-config-regression.story.md
  - ../../ARCHITECTURE.md
  - ../../../README.md
type: story
tags: [docs, job, bmad]
---

# 12.3: marker conflitto in README + igiene root Job

**Perché.** `git status` sul modulo era pulito rispetto al working tree iniziale, ma **HEAD** aveva marker `<<<<<<<` committati in `README.md` e `.github/contributing.md`. La root teneva file vietati dalle regole naming/igiene. Un modulo "clean" con marker in HEAD è un falso verde.

## GitHub (tracciamento)

| Risorsa | Ruolo |
|---------|-------|
| [issue #59](https://github.com/laraxot/module_job_fila5/issues/59) | 12.3 igiene |
| [issue #54](https://github.com/laraxot/module_job_fila5/issues/54) | README frontmatter |
| [discussion #55](https://github.com/laraxot/module_job_fila5/discussions/55) | README docs |
| [issue #56](https://github.com/laraxot/module_job_fila5/issues/56) | 12.1 Broad |
| [discussion #57](https://github.com/laraxot/module_job_fila5/discussions/57) | 12.1 architettura |

```bash
gh -R laraxot/module_job_fila5 issue create --title "12.3 README conflict markers + root hygiene" --body "Canon: laravel/Modules/Job/docs/bmad/stories/12.3.root-hygiene-conflict-markers.story.md"
```

## Acceptance Criteria

1. [x] Zero `<<<<<<<` / `=======` / `>>>>>>>` in `README.md` e `.github/contributing.md` (working tree).
2. [x] Root senza `ARCHITECTURE.md`, `Untitled`, `README.md.backup_*` (date nel filename vietate).
3. [x] Un solo architecture in docs: `docs/architecture.md` (kebab-case); `docs/ARCHITECTURE.md` rimosso (duplicato case).
4. [x] Backup datati `.php`/`.blade.php` in app/resources rimossi.
5. [x] `lang/it/.php` (stub orfano) rimosso.
6. [x] PHPStan max su `Modules/Job`: 0 errori.
7. [x] Inventario Livewire allineato al disco: Broad assente.

## Fuori scope (annotato)

- `lang/lang/it/` (8 file, `include()` = array) **non** è il path canonico `lang/it/`; contenuto diverso da `lang/it/*.php`. Non fuso in questo giro.
- Cluster B: `Job\Status` + `JobMonitor` restano (story 12.2).
- Pest: `DB_HOST=10.100.200.53` unreachable: skip, documentato.

## File

- `README.md` (marker rimossi, no FixCity, related kebab-case)
- `.github/contributing.md` (marker rimossi)
- `docs/architecture.md` (frontmatter)
- `docs/bmad/livewire-inventory.md`, `livewire-widget-epics.md`, `livewire-widget-prd.md`
- delete: `ARCHITECTURE.md`, `docs/ARCHITECTURE.md`, `Untitled`, backup datati, `lang/it/.php`

## Dev Agent Record

PHPStan `analyse Modules/Job` → `[OK] No errors`. Verifica Broad: file assente, `_components.json` 3 alias.

---

## Fonte: `docs/bmad/stories/12.4.git-hygiene-queue-pid-graphify-out-aaa.story.md`

---
id: "12.4"
epic: 12
story: "4"
title: "Job: untrack queue.pid/graphify-out, rimozione .aaa morti, verifica marker README/contributing"
slug: git-hygiene-queue-pid-graphify-out-aaa
status: done
scope: module:Job
created: 2026-09-22
updated: 2026-09-22
qmd: "job queue.pid graphify-out aaa dead files gitignore conflict markers concurrent agent"
related:
  - ./12.3.root-hygiene-conflict-markers.story.md
  - ../../coverage.md
  - ../../../../Xot/docs/bmad/stories/graphify-out-gitignore-all-modules.story.md
type: story
tags: [docs, job, bmad]
---

# 12.4: igiene git residua (queue.pid, graphify-out, .aaa) + incidente agente concorrente

**Perché.** Incarico esplicito: ripulire i residui del rebase abortito su `dev`
(`git reflog`: `rebase (abort): returning to refs/heads/dev`, HEAD@{1}→{0} `2f146e72`→
`aa0956f3`). Elenco atteso: marker annidati in `README.md`/`.github/contributing.md`,
due file `.aaa` sospetti, `queue.pid` tracciato, 8 file `graphify-out/` tracciati
nonostante `.gitignore` (riga `graphify-out`, funzionalmente equivalente a
`graphify-out/`, non duplicata).

## Incidente: collisione con agente concorrente (evidenza)

Appena iniziato l'intervento, `git diff README.md` è fallito con "File has been
modified since read": il working tree stava cambiando sotto i piedi. Verifica:

```
$ cat laravel/Modules/Job.lock
LOCKED at 2026-09-22T18:14:33+02:00
Task: fix-rebase-conflict-job-module
Agent: unknown

$ cat laravel/Modules/Job/README.md.lock   # (presente alle 18:18, rilasciato ~18:23)
LOCKED at 2026-09-22T18:18:23+02:00
Task: job-12.3-hygiene
Agent: cursor-grok
```

Un secondo agente (`cursor-grok`, via il lock-holder "unknown" di `Job.lock`) stava
eseguendo **lo stesso identico task** in parallelo, ed è l'autore reale della story
[12.3](product-stories-01.md) (marker README/contributing,
rimozione `ARCHITECTURE.md`/`Untitled`/backup datati/`lang/it/.php`, PHPStan verificato
`[OK] No errors`). Applicando lo standing order "non forzare, segnala e salta" (pilastro
4), questa story **non duplica** il lavoro di 12.3: si limita a (a) verificare
indipendentemente il risultato di 12.3 sui due file marker, (b) coprire gli item **non
in scope di 12.3**: `queue.pid`, `graphify-out/`, `.aaa`.

Per evitare l'`index git condiviso` (memoria `feedback-git-index-is-shared-between-agents`),
non è mai stato usato `git add -A`/`commit -a`: solo `git add <path>` mirato sui file di
competenza di questa story, lasciando intatti nel working tree i file ancora
unstaged dell'altro agente (`docs/bmad/*`, backup, `ARCHITECTURE.md`, nuove story).

## Verifica indipendente marker (non duplicare il lavoro, verificarlo)

```
$ grep -cE '^(<{7}|={7}|>{7})' README.md .github/contributing.md
README.md:0
.github/contributing.md:0
$ grep -c '^```' README.md .github/contributing.md   # parità fence
README.md:2
.github/contributing.md:0
```

Contenuto confrontato con il template standard già adottato in Xot/Activity/Tenant
(frontmatter `id/title/type/.../issues/discussions`, sezioni `## Confini
architetturali` → `## Integrazione rapida` → `## Documentazione` → `## Qualità e
manutenzione`, chiusura `**Modulo** \`xxx\` · **Laraxot ecosystem** ·
**Project-agnostic**`): la risoluzione di `cursor-grok` è coerente con la convenzione
di repo, non un "tieni sempre HEAD" meccanico: verificato riga per riga contro
`git show HEAD:README.md` (3 livelli di marker annidati, doppio merge non risolto
prima di essere ricommittato, coerente con la firma nota del daemon auto-commit,
memoria `project-local-autocommit-daemon-per-module.md`).

## `.aaa`: evidenza per la rimozione (non rinomina)

```
$ git log --all --diff-filter=A --oneline -- '*MonitoredScheduledTask*' | tail -1
b5fb9107 .   # commit INIZIALE del repo (2026-01-20), file già .aaa da subito
$ grep -rn "MonitoredScheduledTask" app/ database/ tests/ config/ routes/ | grep -v '\.aaa:'
(nessun risultato: zero riferimenti fuori dai due file stessi)
$ grep -n "schedule-monitor" ../../composer.json ../../composer.lock
(nessun risultato: dipendenza spatie/laravel-schedule-monitor non installata)
```

Contenuto: classi stub (`class MonitoredScheduledTask extends BaseModel {}`) col vero
`extends \Spatie\ScheduleMonitor\Models\...` commentato. **Non esiste evidenza che il
nome originale fosse `.php`**: contrariamente all'ipotesi di partenza, la storia mostra
`.aaa` fin dal commit iniziale. Verdetto: codice morto/mai attivato (dipendenza
assente, zero riferimenti, mai valido come `.php`) → **rimozione** (`git rm`, non
`--cached`), non rinomina: rinominare avrebbe "reinventato" un file mai esistito come
`.php` funzionante.

## Fix applicati (commit separato da 12.3)

1. `git rm --cached app/Console/Commands/queue.pid` + `*.pid` in `.gitignore` (assente
   prima; il file conteneva un PID runtime, `9252`, mtime coincidente con l'avvio
   dell'agente concorrente: probabilmente rigenerato da un worker in esecuzione).
2. `git rm --cached` sugli 8 file `graphify-out/` tracciati (restano su disco,
   rigenerabili con `graphify update .`); `.gitignore` riga 152 `graphify-out` lasciata
   com'è (equivalente a `graphify-out/`, nessuna duplicazione).
3. `git rm app/Models/MonitoredScheduledTask.aaa app/Models/MonitoredScheduledTaskLogItem.aaa`
   (rimozione reale, evidenza sopra).
4. Verifica indipendente marker README/contributing (nessuna modifica necessaria,
   già corretti da 12.3) + staging nello stesso commit per non lasciarli esposti a
   un futuro `dummy_push()`/merge automatico del daemon (memoria
   `project-local-autocommit-daemon-per-module.md`).

## Gate qualità

- PHPStan `analyse Modules/Job` → `[OK] No errors` (dopo la rimozione dei due `.aaa`;
  nessun impatto perché mai autoloadati).
- PHPMD (`tools/phpmd.sh Modules/Job`): 124 righe di finding, debito pre-esistente,
  non toccato (fuori scope, rischio collisione). Dettaglio in
  `../../coverage.md`.
- PHPInsights: CODE 90.6, COMPLEXITY 100, ARCHITECTURE 71.4, MISC 87.7. Debito
  pre-esistente, non toccato. Dettaglio in `../../coverage.md`.
- Pest: DB `10.100.200.53:3306` **non raggiungibile** (`nc -z -w3` fallito prima del
  lancio) → suite in hang, terminata da timeout esterno. Nessun coverage number
  producibile in questa sessione (nessun baseline pre-esistente in `docs/coverage.md`,
  che non esisteva: creato ora con stato onesto).

## Push

`git push laraxot dev` -> `aa0956f3..0e6bf4ff  dev -> dev` (fast-forward, riuscito,
0 tentativi di force/pull/rebase/merge). Al momento del push il branch remoto era
allineato (0 ahead/0 behind): la divergenza "1990 commit" del contesto iniziale
era stale, superata dall'attivita' dell'agente concorrente nel frattempo.

## Fuori scope (annotato, non toccato)

- Debito PHPMD/PHPInsights pre-esistente (124 finding / punteggi 90.6-71.4): non è
  git-hygiene, richiederebbe una story dedicata e collide col lock di modulo attivo.
- Contenuto di `docs/bmad/livewire-inventory.md` e affini: proprietà dell'altro agente
  (story 12.3/12.1), non verificato né toccato qui.

## Dev Agent Record

- Commit: `0e6bf4ff` "fix(Job): risolvi marker di conflitto annidati residui
  (README/contributing), rimuovi queue.pid tracciato, rimuovi file .aaa morti,
  untrack graphify-out/" (2026-09-22T18:27:54+02:00).
- Staging mirato (mai `-A`/`-a`): `.gitignore`, `app/Console/Commands/queue.pid`
  (rimosso dall'indice), `app/Models/MonitoredScheduledTask.aaa` +
  `MonitoredScheduledTaskLogItem.aaa` (rimossi), `README.md`, `.github/contributing.md`
  (verificati, gia' risolti da 12.3/cursor-grok), 8 file `graphify-out/` (rimossi
  dall'indice, mantenuti su disco).
- Push: `git push laraxot dev` -> `aa0956f3..0e6bf4ff  dev -> dev`, fast-forward,
  nessun rifiuto, nessun force. Verifica post-push: `git status -b` ->
  `dev...laraxot/dev` senza ahead/behind (0/0).
- Working tree residuo dopo il mio commit: modifiche NON mie, in corso dall'agente
  concorrente (story 12.3): `.gitignore` (ulteriore riga), delete di `ARCHITECTURE.md`,
  `README.md.backup_20251210_092006`, `Untitled`: non toccate, fuori dal mio staging.
- Story madre `../../../Xot/docs/bmad/stories/graphify-out-gitignore-all-modules.story.md`:
  **nessuna tabella "Esito swarm" ne' cella "BLOCCATO" trovata nel file** (35 righe
  totali, verificato per intero): la premessa del task su questo punto era stale/errata,
  come gia' accaduto per la stima "1990 commit divergenti". Il file ha solo una sezione
  "Stato" testuale (`in-progress -> vedi docs/sprint-status.yaml`); il file NON e' stato
  modificato per evitare di inventare contenuto assente. `docs/sprint-status.yaml` riga
  1543 (`Xot/graphify-out-gitignore-all-modules`) e' gia' `done` con nota aggregata
  "zero mancanti e zero file tracciati": coerente ora anche per Job dopo questo commit.


---

## Fonte: `docs/bmad/stories/continuazione-domani.md`

---
title: "Continuazione BMAD: Domani (Job)"
type: module-fix
scope: Job
epic: "12"
bmad_version: v3.30.1
updated_at: '2026-09-22'
status: in-progress
related:
  - ./12.3.root-hygiene-conflict-markers.story.md
  - ./12.4.git-hygiene-queue-pid-graphify-out-aaa.story.md
  - ../../roadmap-miglioramenti.md
  - ../livewire-widget-epics.md
  - ../livewire-inventory.md
updated: 2026-10-15
tags: [docs, job, bmad]
qmd: "job   continuazione domani job"
---

# Job: Continuazione Domani

## Stato verificato ora (sessione 2026-09-22)

- `12.1-retire-job-http-livewire` (**done**, riverificato indipendentemente
  oggi): `app/Http/Livewire/Broad.php` e `resources/views/livewire/broad.blade.php`
  assenti, `_components.json` senza entry `broad` (verificato `find`/`grep`
  diretti: solo `job.status`, `schedule.crud`, `schedule.status` registrati),
  zero `dd(` in `app/Http/Livewire/`. La regressione del 21/09 documentata in
  `livewire-inventory.md` risulta risolta.
- `12.3-root-hygiene-conflict-markers` (**done**): marker annidati in
  `README.md`/`.github/contributing.md` risolti da un agente concorrente
  (`cursor-grok`, via lock `Job/README.md.lock` 18:18–18:23), poi
  formalizzato/committato in `02ac30c0` (rimozione `ARCHITECTURE.md`,
  `README.md.backup_20251210_092006`, `Untitled`, 2 blade/php backup datati,
  `lang/it/.php` stub). PHPStan 0 errori.
- `12.4-git-hygiene-queue-pid-graphify-out-aaa` (**done**): `queue.pid`
  untracked (+`*.pid` in `.gitignore`), 8 file `graphify-out/` untracked,
  2 classi stub morte `.aaa` rimosse (`MonitoredScheduledTask*`, zero
  riferimenti, dipendenza `spatie/laravel-schedule-monitor` mai installata).
  Commit `0e6bf4ff`, push `laraxot dev`: `aa0956f3..0e6bf4ff` fast-forward,
  verificato pulito.
- `git status`/`git fetch laraxot`: pulito, `dev` e `laraxot/dev` allineati
  (0 ahead/0 behind): tutto il lavoro sopra è già sul remoto.
- `docs/roadmap-miglioramenti.md` (analisi qualitativa del 2026-09-01, non
  una story, ma con backlog concreto): ririverificata oggi riga per riga,
  **tutti i problemi elencati sono ancora presenti sul disco**, nessuno
  risolto dalle story 12.3/12.4 (che erano su scope diverso, git-hygiene):
  duplicati case-sensitive in `docs/` (`00-index.md`/`00-INDEX.md`,
  `actions.md`/`ACTIONS.md`, e non menzionato dal doc ma trovato ora anche
  `index-generated.md`/`index_generated.md`/`INDEX_GENERATED.md`, tripli),
  relitto submodule `docs/a.git` (66 byte, punta a
  `../../../../.git/modules/laravel/Modules/Job/modules/docs`),
  `composer.json` con `require-dev: {}` (nessun `larastan`/`pest` locale al
  modulo), `dddx()` vivi/commentati nei due widget, TODO in
  `ExecuteTaskAction`.

## Continuazione: priorità, in ordine

1. **Bug reale, non solo debito**: `app/Actions/ExecuteTaskAction.php:13-19`
   ha `execute()` che lancia sempre `BadMethodCallException` ("not
   implemented yet"): e non è codice morto: è chiamata live da
   `app/Http/Livewire/Schedule/Crud.php:114`
   (`app(ExecuteTaskAction::class)->execute($task_id)`). Qualunque path che
   invoca quell'azione da `Schedule\Crud` fallisce sempre in produzione.
   Decidere: implementare l'esecuzione reale del task o rimuovere il call
   site finché non c'è un'implementazione (vedi `docs/roadmap-miglioramenti.md`
   §1 e `tests/Unit/Actions/ExecuteTaskActionTest.php`, che testa solo
   reflection/struttura della classe, non il comportamento di `execute()`).
2. **`dddx($output)` live (non commentato) in
   `app/Filament/Widgets/ClockWidget.php:89`**, dentro `beginStream()`, un
   metodo pubblico Livewire raggiungibile dalla pagina `JobStatus` (verificato:
   `JobStatus.php` monta `ClockWidget::make()`). Il metodo fa
   `Artisan::call('route:list', [], $output)` (comando non pertinente al
   nome del widget, quasi certamente residuo di copia-incolla da un
   esperimento) seguito da un `dddx()` non guardato: da rimuovere o
   completare secondo l'idea originale (streaming dell'output di
   `queue:listen`, vedi il resto del metodo commentato sotto). Stessa
   sequenza `dddx()` gemella (commentata) in
   `app/Filament/Widgets/QueueListenWidget.php:68-92`, ma quel widget
   **non risulta montato da nessuna parte** (`grep -rn QueueListenWidget`
   trova solo la propria definizione): verificare se è dead code da
   ritirare o se manca solo il mount.
3. **`docs/12.2` (Cluster B, proposta "candidate", non ancora una story
   vera)**: `livewire-widget-epics.md:17` propone il ritiro di `Job\Status`
   + `JobMonitor`/`job-monitor.blade.php` verso una pagina nativa
   `JobStatus`, con un gap esplicito da decidere prima
   (`saveEnv`/`dummyAction`). Non c'è ancora un file `12.2.*.story.md` -
   se si procede, crearlo seguendo il formato di 12.3/12.4 invece di
   lasciarlo come riga di tabella.
4. **Duplicati case-sensitive in `docs/`** (rischio concreto su filesystem
   case-insensitive, non solo estetico): `00-index.md`/`00-INDEX.md`,
   `actions.md`/`ACTIONS.md`, `index-generated.md`/`index_generated.md`/
   `INDEX_GENERATED.md` (tris, non solo doppio). Verificare quale versione è
   aggiornata con `git log -p` su ciascuna coppia prima di eliminare (non
   assumere che la maiuscola vinca: memoria
   `feedback-case-collision-decide-per-pair.md`).
5. **Relitto submodule `docs/a.git`**: contenuto
   `gitdir: ../../../../.git/modules/laravel/Modules/Job/modules/docs` -
   verificare se quel path in `.git/modules/` esiste ancora prima di
   cancellare il file (`docs/roadmap-miglioramenti.md` §2 lo segnala,
   non ancora verificato se il target esiste).
6. **`composer.json` `require-dev: {}`**: il modulo non può certificarsi da
   solo fuori dal monorepo (nessun `larastan/larastan`, `pestphp/pest`
   locale). Basso rischio/priorità ma a costo quasi zero se allineato ad
   altri moduli satellite.
7. **Debito PHPMD/PHPInsights pre-esistente**, non toccato da 12.3/12.4
   (`docs/coverage.md`): 124 righe di finding PHPMD (`UnusedFormalParameter`
   su parametri Policy prefissati `_`, `CyclomaticComplexity` su
   `Schedule::getArguments()` 13/10 e `FormatSeconds::formatSeconds()` 11/10),
   PHPInsights style/architecture da rivedere. Pest **non eseguibile**
   in questa sessione: `10.100.200.53:3306` irraggiungibile: nessun
   baseline di coverage reale esiste ancora per il modulo, va creato alla
   prima occasione con DB raggiungibile.

## Second brain

`qmd query` su "Job ExecuteTaskAction ClockWidget dddx Broad regression"
prima di riprendere; `qmd update` dopo ogni chiusura.


---

## Fonte: `docs/roadmap/README.md`

---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
---

# Job Module Roadmap

> "Job queue and background processing system for the Laraxot ecosystem with job management and monitoring."

## 🎯 Vision

Provide a **robust job processing** system that includes:

- ✅ Job queue management
- ✅ Job scheduling
- ✅ Job monitoring
- ✅ Job retries
- ✅ Job analytics
- ✅ Failed job handling

## 📊 Current Status

### Overall Progress: 75% Complete

| Category | Status | Progress |
|----------|--------|----------|
| Job Queue | ✅ Complete | 100% |
| Job Scheduling | ✅ Complete | 100% |
| Job Monitoring | 🔄 In Progress | 70% |
| Job Retries | ✅ Complete | 100% |
| Job Analytics | 🔄 In Progress | 50% |
| Failed Job Handling | 🔄 In Progress | 60% |

## 🏗️ Key Features

### 1. Job Queue
- Queue management
- Job dispatching
- Job priorities
- Queue monitoring
- Queue scaling

### 2. Job Scheduling
- Cron jobs
- Scheduled tasks
- Job chains
- Job dependencies
- Job batching

### 3. Job Monitoring
- Real-time monitoring
- Job status tracking
- Performance metrics
- Error tracking
- Alert system

### 4. Job Analytics
- Job performance
- Queue statistics
- Failure analysis
- Throughput metrics
- Resource usage

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []


---

## Fonte: `docs/roadmap/index.md`

---
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
---

# Job Module - Roadmap

> Infrastruttura robusta per code e processi in background.

## Indice

- [Visione](vision.md)
- [Fasi di sviluppo](phases.md)
- [Checklist qualità](quality.md)
- [Current State](domain-05.md#01-current-state-811aadb00c)
- [Goals](domain-05.md#02-goals-7e5101f2fd)
- [Workstreams](domain-05.md#03-workstreams-054ff2df00)
- [Milestones](domain-05.md#04-milestones-43de9a6aa3)
- [Risks](05-risks.md)

## Metriche rapide

| Metrica | Valore |
|---------|--------|
| PHPStan Level 10 | ✅ |
| Test coverage | Target > 85% |
| Affidabilità job | Target > 99.9% |

## Collegamenti

- [00-index modulo](../00-index.md)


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

## Fonte: `docs/stories/0005-e1-job-policy-create-deny.story.md`

---
title: "E1 — Job policy create deny + JobResource senza create"
type: story
status: review
updated: 2026-11-16
module: Job
bmad: true
qmd: "story E1 JobPolicy FailedJobPolicy JobBatchPolicy deny-default JobResource senza Create Edit payload Livewire allowlist"
related:
  - ../epics.md
  - ../piano-miglioramento.md
  - ../audits/job-audit.md
  - ../decision-log.md
---
# Story: E1 — chiudere P0 policy create + payload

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

L'audit BMAD ([job-audit](../audits/job-audit.md)) ha trovato `create() = true` su `Job`/`FailedJob`/`JobBatch` e `CreateJob` con campo `payload` sulla tabella consumata dal worker.

## Acceptance

- [x] Tre policy estendono `JobBasePolicy`, deny-default, senza metodi Team (D-5).
- [x] `JobResource::getPages()` senza `create`/`edit` (D-3).
- [x] Pest unit: `create` false per utente senza ruolo; `before` true per `job::admin`/`super-admin`.
- [x] Livewire legacy `Schedule/Status` e `Job/Status`: allowlist a match esatto (mitigazione P1 finché E3 non cancella).
- [x] `ScheduleStatusWidgetTest`: kernel mock `->never()` su `migrate:fresh`.
- [x] PHPStan file toccati = 0.
- [x] Assert puri senza DB (create false + before admin + JobResource senza create/edit + allowlist Livewire).
- [ ] Pest via `Job\\Tests\\TestCase` **skip documentato**: `.env.testing` punta a `10.100.200.53` (hang); ripetere su scratch `127.0.0.1`.

## Task

1. Lock `Job` (`bashscripts/lock/`).
2. Riscrivere le 3 policy; togliere Create/Edit da `JobResource`.
3. Allowlist Livewire + mock kernel nel test widget.
4. Aggiornare epics/decision-log/piano/audit + `docs/sprint-status.yaml`.

## Esito

P0-1 chiuso in codice. P0-2 (scheduler D-2) resta aperto. Livewire non cancellato (E3); solo allowlist.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0006-module-bmad-audit.story.md`

---
title: "Module BMAD audit — Job"
type: story
status: review
updated: 2026-11-16
module: Job
bmad: true
qmd: "story BMAD audit modulo Job inventario gate"
---
# Story: audit BMAD del modulo Job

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

## Acceptance

- [x] Inventario source-first (2026-11-16).
- [x] Audit + piano in `docs/bmad/`.
- [x] Pack ECC in `docs/ecc/`.
- [ ] Pest modulo eseguito in ambiente testing stabile.
- [ ] Finding P0/P1 chiusi con regressione.

## Riferimenti

- [audit](../audit.md)
- [piano](../piano-miglioramento.md)
- [ECC](domain-01.md)

## Esito

Baseline audit aggiornata. PHPStan tree `Modules` a 0. Pest e chiusura P0/P1 aperti.
qmd: "story BMAD audit modulo Job inventario gate pest phpstan finding P0 policy scheduler"
related:
  - ../audits/job-audit.md
  - ../epics.md
  - ../piano-miglioramento.md
---

# Story: audit BMAD profondo del modulo Job

## Contesto

Audit source-first del modulo che deve rendere governabile il lavoro asincrono e i suoi fallimenti ([purpose](../purpose.md)).

## Acceptance

- [x] Inventario misurato e finding con `path:line` ([audit profondo](../audits/job-audit.md)).
- [x] Sintesi + gate ([audit](../audit.md)), checklist ([ECC](domain-01.md)).
- [x] Gap-fill: [purpose](../purpose.md), [architecture](../architecture.md), [decision-log](domain-02.md#decision-log-bb8b5a454e), [epics](../epics.md), [brainstorming](../brainstorming.md).
- [x] Story 12.1 riaperta nel decision-log (D-4): il codice smentisce `done`.
- [x] PHPStan `Modules/Job`: 0 errori (exit 0).
- [ ] Pest modulo: parziale — 17 pass (`JobStatusAuthorizationTest`); suite completa non eseguita (carico macchina, load ≈ 50).
- [ ] E1–E5 chiuse con test di regressione.

## Task

1. Lock dei file di `docs/` del modulo (`bashscripts/lock/`), unlock a fine lavoro.
2. Audit codice → docs; nessun PHP toccato.
3. Pack ECC e indici aggiornati; `qmd update`.

## Riferimenti

- [audit](../audit.md)
- [piano](../piano-miglioramento.md)
- [ECC](domain-01.md)

## Esito

E1 (P0-1) chiuso in follow-up: [e1-job-policy-create-deny](product-stories-01.md). Baseline originale: 2 P0, 4 P1, P2 elencati. Chiusura demandata alle story figlie di [epics.md](../epics.md); i P0 sono da chiudere per primi (E1, E2).
E1 (P0-1) chiuso in follow-up: [e1-job-policy-create-deny](product-stories-01.md). Baseline originale: 2 P0, 4 P1, P2 elencati. Chiusura demandata alle story figlie di [epics.md](../epics.md); i P0 sono da chiudere per primi (E1, E2).


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0007-job-sync-marker-repair.story.md`

---
qmd: "job sync marker repair story"
issues: []
discussions: []
title: "Job: marcatori di conflitto committati dal sync in un test"
type: story
scope: module:Job
module: Job
story_id: "JOB-SYNC-MARKERS"
slug: job-sync-marker-repair
status: review
created: 2026-11-24
updated: 2026-11-24
tags: [sync, git, conflitti, test]
related:
  - "../conflicts.md"
---
# Job: marcatori di conflitto committati dal sync in un test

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

## Obiettivo

`tests/Unit/Services/ScheduleServiceTest.php` conteneva marcatori annidati committati da `merge_remote_repo_2.sh` (PHP non valido: PHPStan non parte
e Pest non carica il file).

## Perimetro

Solo `laravel/Modules/Job/tests/Unit/Services/ScheduleServiceTest.php`.

## File, scopo e risoluzione

| File | Scopo | Risoluzione | Righe scartate |
|---|---|---|---|
| `tests/Unit/Services/ScheduleServiceTest.php` | verifica per riflessione che `Modules\Job\Services\ScheduleService` abbia `getActives`, `clearCache`, `getFromCache` (privato), la proprieta' `model` e il namespace giusto | un blocco: i due lati sono lo stesso test, uno con `use Modules\Job\Tests\TestCase` + `uses(TestCase::class)`, l'altro con `uses(\Modules\Job\Tests\TestCase::class)`; tenuta la forma con l'import | `uses(\Modules\Job\Tests\TestCase::class);` (stesso effetto) |

`ScheduleService` esiste ancora in `app/Services/ScheduleService.php`, quindi il test ha ancora un bersaglio. `docs/scopo.md` propone di riscriverlo sulle Action
superstiti o cancellarlo: decisione a parte, non di questa story.

## Nota di processo

All'avvio della lane i marcatori risultavano gia' tolti nel working tree (file modificati tra le 20:59:21 e le 21:00:15 del 24/11/2026 da un'altra
passata, prima di qualsiasi scrittura di questa lane; `git diff HEAD` mostrava solo cancellazioni, cioe' il primo lato di ogni blocco). Questa lane non ha
sovrascritto quel lavoro: ha verificato **ogni file** contro lo scopo (chiamanti, test, contratto) e contro il riferimento buono (commit root `6e32612c`),
poi ha completato cio' che mancava (docblock `@see` nel formato di progetto, documentazione, verifica). Backup dello stato di partenza
prima delle scritture: archivio nello scratchpad della sessione (18 file). Lo stato con i marcatori resta leggibile con `git show 6291f121d:<percorso>`.

## Verifica

- `grep -rlE '^(<<<<<<<|>>>>>>>|=======$)' Modules/Job --include='*.php'`: 0 file (prima 1).
- `php -l`: nessun errore. `pest Modules/Job/tests/Unit/Services/ScheduleServiceTest.php`: 7 test verdi.
- Il file e' un test: nessuna classe o metodo di produzione toccato, quindi nessun `@see` richiesto dal controllo di `18-struttura-file-php.md`.

## Residui fuori perimetro

- `Modules/Job/docs/contracts/clear-schedule-cache-action.md`: `ActionContractsAreCompleteTest` segnala che il docblock di `ClearScheduleCacheAction`
  non contiene `@contract docs/contracts/clear-schedule-cache-action.md`, e che altri contratti Job hanno sezioni doppie (docs).


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

- `grep -rlE '^(<<<<<<<|>>>>>>>|=======$)' Modules/Job --include='*.php'`: 0 file (prima 1).
- `php -l`: nessun errore. `pest Modules/Job/tests/Unit/Services/ScheduleServiceTest.php`: 7 test verdi.
- Il file e' un test: nessuna classe o metodo di produzione toccato, quindi nessun `@see` richiesto dal controllo di `18-struttura-file-php.md`.


---

## Fonte: `docs/stories/0008-phpstan-regression-remediation.story.md`

---
tags: [documentation]
qmd: "4.26.phpstan regression remediation.story"
issues: []
discussions: []
title: "Story 4.26: PHPStan regression remediation — Job"
type: story
module: Job
epic: "4 - Quality / Pest / PHPStan"
story_id: "4.26"
slug: phpstan-regression-remediation
status: review
created: 2026-08-24
updated: 2026-08-24
repository: "https://github.com/laraxot/module_job_fila5.git"
github_issue: ""
github_discussion: ""
related: ["../../../../../docs/bmad/context/sharding-context-phpstan-2026-08-24.md"]
---
# 4.26: PHPStan regression remediation — Job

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

## Story

As a maintainer, I want Job's command and scheduling tests made type-safe and meaningful, so that the module closes its part of the global regression.

## Acceptance Criteria

<!-- LOCKED -->
1. All 77 Job findings (1 production, 76 test) are resolved at root cause without suppressions or edits outside Job.
2. `TestJobCommand.php` and retained scheduling/policy tests preserve real behaviour; protected/internal APIs are not exposed solely for tests.
3. Tautological and imaginary-API tests are removed or rewritten, with disposition counts recorded.
4. The canonical full PHPStan run attributes zero findings to Job with clean bootstrap/stderr.
5. Existing Job coverage/testing docs are updated DRY.

## Tasks / Subtasks

- [x] Triage G32/B18/H3/E6/F5/D4/tail9 by real command/policy/schedule contracts (AC: #1, #2)
- [x] Fix the production command finding semantically (AC: #2)
- [x] Rewrite/delete affected coverage tests (AC: #1, #3)
- [ ] Validate focused tests and global PHPStan (AC: #4)
- [x] Update existing Job coverage or PHPStan roadmap docs (AC: #5)

## Dev Notes

<!-- LOCKED -->
- Hotspots: `JobExecuteCoverage50Test.php` (15), `JobBusinessCoverageTest.php` (11), `JobGapAttackCoverageTest.php` (10), `JobDeepCoverageTest.php` (9), `ModuleCoverageBoostTest.php` (8). [Source: sharding-context-phpstan-2026-08-24.md#mappa-delle-story]
- Protected/internal APIs remain protected; test observable public effects instead of weakening encapsulation. [Inference]
- H-family symbols must be checked against history before removal or replacement. [Source: sharding-context-phpstan-2026-08-24.md#le-sette-famiglie-e-la-ricetta-di-correzione]
- The final gate is full-scope `analyse Modules`. [Source: sharding-context-phpstan-2026-08-24.md#regole-di-misura-apprese-e-da-non-ripetere]

## Testing

<!-- LOCKED -->
- **Approach:** offline command/policy/schedule unit tests, targeted analysis, then cold global analysis.
- **Per-AC verification:** AC1/2 diagnostics plus public behaviour; AC3 inventory; AC4 global JSON; AC5 docs diff.
- **Fixtures:** command input/output doubles and real policy/schedule DTO/model contracts.
- **Edge cases:** protected/internal APIs, unused results, missing classes, `mixed` iterables, safe-function failures.

## Dependency Maps

- **Blocked by:** none module-local; Xot only if a diagnostic is proven shared-origin.
- **Blocks:** final global zero-regression certification.
- **External:** Pest, PHPStan/Larastan.

## Owned File/Module Scope

- `laravel/Modules/Job/app/Console/Commands/TestJobCommand.php`
- `laravel/Modules/Job/tests/TestCase.php`
- `laravel/Modules/Job/tests/Unit/Job*Test.php`
- `laravel/Modules/Job/tests/Unit/ModuleCoverageBoostTest.php`
- one existing `laravel/Modules/Job/docs/coverage.md`, `docs/archived/phpstan-roadmap.md`, or `docs/testing*.md`

## Learnings from Previous Stories

- Job's typed model properties must be preferred over raw attribute access (from 5.7).
- Coverage percentage does not justify tests that only execute code (from 5.26/5.27).

## Dev Agent Record

### Implementation

- Cold baseline reproduced **76 findings**, all in tests; the formerly reported production
  finding was already fixed concurrently by the concrete
  `Illuminate\Support\Facades\Log` import in `TestJobCommand`.
- Retained and corrected **8 files** covering public command, policy, schedule/schema and
  discovery behaviour. Deleted **4 coverage-farming sweeps**:
  `JobCoverage100RemainingTest.php`, `JobGapAttackCoverageTest.php`,
  `JobGapCloserCoverageTest.php`, and `ModuleCoverageBoostTest.php`.
- No protected API was exposed. Tautologies were replaced with exact outcomes; imaginary
  widget references disappeared with the non-semantic sweep after history verification.
- `docs/coverage.md` is now the DRY second-brain contract and records the 8/4 disposition.

### Verification

- `php -l` on all retained changed PHP files: **pass**.
- cold `phpstan analyse Modules/Job`: **0 errors, 0 file errors**.
- focused Pest (7 retained Unit files): **51 passed, 727 assertions**.
- PHPMD: unavailable because its bundled `pdepend` fatals against the installed Symfony
  `ExtensionInterface::load(...): void` signature before analysing source.
- Insights: command is not installed.
- `graphify update .` started after code changes; the shared workspace already had other
  concurrent Graphify updates.
- The canonical global run was deliberately stopped to avoid competing full analyses. Its
  final certification belongs to meta-story Xot 5.23. Therefore this story is `review`, not
  `done`, until AC4 is certified there.

### Files changed

- `tests/TestCase.php`
- `tests/Unit/JobBusinessCoverageTest.php`
- `tests/Unit/JobDeepCoverageTest.php`
- `tests/Unit/JobExecuteCoverage50Test.php`
- `tests/Unit/JobFilamentSchemaCoverageTest.php`
- `tests/Unit/JobPolicyBehaviorTest.php`
- `tests/Unit/JobPolicyTest.php`
- `tests/Unit/JobScheduleFormCoverageTest.php`
- deleted four sweep files listed above
- `docs/coverage.md`


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

- `php -l` on all retained changed PHP files: **pass**.
- cold `phpstan analyse Modules/Job`: **0 errors, 0 file errors**.
- focused Pest (7 retained Unit files): **51 passed, 727 assertions**.
- PHPMD: unavailable because its bundled `pdepend` fatals against the installed Symfony
  `ExtensionInterface::load(...): void` signature before analysing source.
- Insights: command is not installed.
- `graphify update .` started after code changes; the shared workspace already had other
  concurrent Graphify updates.
- The canonical global run was deliberately stopped to avoid competing full analyses. Its
  final certification belongs to meta-story Xot 5.23. Therefore this story is `review`, not
  `done`, until AC4 is certified there.


---

## Fonte: `docs/stories/0017-continuation.story.md`

---
id: story-continuation-job-module
title: "Job Module — Table Audit and $model Property"
type: continuation
scope: module:Job
github: {issues: "https://github.com/laraxot/module_xot_fila5/issues/115", discussions: "https://github.com/laraxot/module_xot_fila5/discussions/117"}
qmd: "continuation story table audit model property"
---
# Job Module — Continuation Task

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

## Stato
Modulo con modifiche non ancora sincronizzate nel proprio .git.

## Task
1. Aggiungere `protected static string $model =` a tutte le table class mancanti
2. Audit `getTableColumns()` — verificare campi modello
3. Migliorare UI/UX (badge, toggleable, sortable)
4. `php -l` su tutti i file toccati
5. `git commit -m "BMAD: table audit"`

## Modelli attesi (da verificare)
- Tabella: `Modules\$m\Filament\Resources\*`
- Modello: `Modules\$m\Models\*`


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0018-docs-index-audit.story.md`

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "docs index audit.story"
issues: []
discussions: []
id: story-docs-index-audit
slug: docs-index-audit
status: done
priority: low
title: Audit indice documentazione modulo Job
created_at: 2026-09-03
updated_at: 2026-09-03
bmad_phase: dev
module: Job
---
# Docs index audit — modulo Job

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

Audit di `docs/` (517 file `.md`) e ricostruzione di `docs/index.md` come indice
organizzato per argomento, senza cancellare/rinominare/spostare alcun file.
Individuati ~15 cluster di duplicati storici (dump da conflitti git in
`raw/root-import/`, `root-md-files/`, `root-txt-files/`, `_integration/`,
`archived/`, `llm-wiki/`, coppie case/underscore, serie di report PHPStan
datati) raggruppati nella sezione "Storico / da consolidare" del nuovo indice,
in attesa di una story dedicata di consolidamento/dedup.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0019-job-module-bmad-setup.story.md`

---
type: epic-story
title: Job Module BMAD Setup
status: ready-for-dev
links:
  github_issue: 0
  module: Job
qmd: "job bmad setup story"
---
# Job Module BMAD Setup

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

## Overview
Initial BMAD documentation setup for the Job module.

## Acceptance Criteria
- [ ] All BMAD docs created in `Modules/Job/docs/`
- [ ] decision-log.md updated
- [ ] PHPStan passes on Job module
- [ ] Pint --dirty passes

## Notes
Module has 4 Service directories that may need refactoring to Spatie Queuable Actions.

### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0020-job-services-to-actions.story.md`

---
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
  - "../../../../bashscripts/ai/wiki/rules/actions-business-logic.md"
  - "../../../Tenant/docs/concepts/tenant-service-to-actions-migration.md"
  - "../../../../docs/chat/module-job-sync.md"
---
# JOB — Services → Actions

## Context and Problem Statement

Il modulo Job ha altre classi sotto `app/Actions/**` che sono Strategy/Handler (es.
`app/Actions/Console/GetScheduleStatusCommandsAction.php`, che ha gia' `execute()` — non
sotto scrutinio qui) ma **nessuna** di queste viveva sotto `app/Services/`: il censimento
iniziale ha trovato un solo file, gia' classificato sopra. Non c'era quindi nessun caso
Kind B da valutare in questa story.

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

## Contesto

Regola "RELIGION" (`bashscripts/ai/wiki/rules/actions-business-logic.md`): nessuna classe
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
2. Un minuto dopo, `git status --short` lo mostrava `D` (deleted) — l'altra sessione lo
   aveva rimosso mentre verificavo i call site.
3. Al `git log`, la coppia `app/Actions/Schedule/GetActiveSchedulesAction.php` +
   `app/Actions/Schedule/ClearScheduleCacheAction.php` risultava **gia' committata** in
   HEAD (`634d334 chore: checkpoint repository cleanup`), con trait `QueueableAction` e
   `execute()` corretti, praticamente identica (a meno di stile: costruttore vs metodo
   privato `getModel()`) a `app/Actions/GetActiveSchedulesAction.php` /
   `ClearScheduleCacheAction.php` (flat, root di `Actions/`) — **anch'esse gia' committate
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
| `app/Actions/ClearScheduleCacheAction.php` (flat, duplicato) | n/a | **Rimosso**, caller aggiornati | Duplicato non raggruppato di `Actions/Schedule/ClearScheduleCacheAction.php`; era l'unica versione con call site reali (`ScheduleClearCacheCommand`, `ScheduleObserver`) — migrati alla versione raggruppata |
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
  ".../Modules/Job/vendor/autoload.php"`) — causa pre-esistente e non correlata
  (`phpunit.xml` fa parte del WIP non committato di un'altra sessione, gia' documentato in
  `docs/coverage.md` § 2026-09-04 mixed-type-reduction). Non risolto, non nello scope di
  questa story.

## Perche' non e' stata forzata una Action anche per le classi Kind B

Il modulo Job ha altre classi sotto `app/Actions/**` che sono Strategy/Handler (es.
`app/Actions/Console/GetScheduleStatusCommandsAction.php`, che ha gia' `execute()` — non
sotto scrutinio qui) ma **nessuna** di queste viveva sotto `app/Services/`: il censimento
iniziale ha trovato un solo file, gia' classificato sopra. Non c'era quindi nessun caso
Kind B da valutare in questa story.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

- `php -l` pulito su tutti i file toccati.
- `./vendor/bin/phpstan clear-result-cache && ./vendor/bin/phpstan analyse Modules/Job
  --no-progress --error-format=table`: **0 errori prima → 0 errori dopo**.
- `./tools/phpmd.sh Modules/Job text ../docs/phpmd.ruleset.xml`: nessun finding nuovo;
  `ScheduleObserver.php` mostra solo `CamelCaseParameterName`/`UnusedFormalParameter` su
  `$_schedule`, pre-esistente, riga non toccata da questa story (solo lo `use` in testa al
  file e' cambiato).
- `./vendor/bin/pest Modules/Job/tests -c Modules/Job/phpunit.xml --no-coverage`: fallisce
  al bootstrap (`Cannot open bootstrap script
  ".../Modules/Job/vendor/autoload.php"`) — causa pre-esistente e non correlata
  (`phpunit.xml` fa parte del WIP non committato di un'altra sessione, gia' documentato in
  `docs/coverage.md` § 2026-09-04 mixed-type-reduction). Non risolto, non nello scope di
  questa story.


---

## Fonte: `docs/stories/0021-lang-files-pipe-corruption-job.story.md`

---
title: "lang files pipe corruption job.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang files pipe corruption job.story"
issues: []
discussions: []
---
# Story: file di lingua Job corrotti da una pipe prima di ogni carattere

## Context and Problem Statement

Stesso motivo di Activity: senza `<?php` contiguo, PHP tratta il file come testo
inline, non come codice — `php -l` dice "No syntax errors" a vuoto, non perche' il file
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

- [Source: laravel/Modules/Activity/docs/stories/0004-lang-files-pipe-corruption.story.md] — pattern gemello, stesso meccanismo di corruzione
- [Source: laravel/Modules/User/docs/stories/lang-files-empty-stub-corruption.story.md] — trovato nella stessa sessione, meccanismo diverso, stesso crash live

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

Status: done

## GitHub (tracciamento)

| Artefatto | URL |
|---|---|
| Issue (module_job_fila5) | https://github.com/laraxot/module_job_fila5/issues/58 |

Pattern gemello di [`Modules/Activity/docs/stories/0004-lang-files-pipe-corruption.story.md`](../../Activity/docs/stories/0009-lang-files-pipe-corruption.story.md)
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
inline, non come codice — `php -l` dice "No syntax errors" a vuoto, non perche' il file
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

- [Source: laravel/Modules/Activity/docs/stories/0004-lang-files-pipe-corruption.story.md] — pattern gemello, stesso meccanismo di corruzione
- [Source: laravel/Modules/User/docs/stories/lang-files-empty-stub-corruption.story.md] — trovato nella stessa sessione, meccanismo diverso, stesso crash live

## Dev Agent Record

### Completion Notes List

- 8/8 file parsano e restituiscono un array con i conteggi sopra.
- Nessun altro file corrotto trovato in `Modules/Job/lang/` durante questa sessione
  (scan non esaustivo, mirato al crash live).

### File List

- `laravel/Modules/Job/lang/lang/it/jobs_waiting.php` — riparato
- `laravel/Modules/Job/lang/lang/it/job_manager.php` — riparato
- `laravel/Modules/Job/lang/lang/it/edit_failed_import_row.php` — riparato
- `laravel/Modules/Job/lang/lang/it/import.php` — riparato
- `laravel/Modules/Job/lang/lang/it/failed_job.php` — riparato
- `laravel/Modules/Job/lang/lang/it/job_batch.php` — riparato
- `laravel/Modules/Job/lang/lang/it/job.php` — riparato
- `laravel/Modules/Job/lang/lang/it/failed_import_row.php` — riparato


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0022-phpstan-cleanup-job.story.md`

---
title: "[STORY] PHPStan cleanup — Job"
type: story
module: Job
status: done
priority: medium
created: 2026-10-06
updated: 2026-10-06
tags: [phpstan, cleanup, bmad, job]
qmd: "phpstan cleanup job story"
---
# [STORY] PHPStan cleanup — Job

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

Dev story: [2026-10-06-phpstan-cleanup-job.dev.md](./2026-10-06-phpstan-cleanup-job.dev.md)


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0023-phpstan-merge-bootstrap.story.md`

---
updated: 2026-12-16
title: "PHPStan merge bootstrap — Job"
type: story
module: Job
status: done
priority: high
tags: [phpstan, merge, conflict-resolution, bootstrap, job]
qmd: "job phpstan merge bootstrap conflict markers Status livewire schedule"
related:
  - "./02.job-merge-conflict-resolution.story.md"
  - "./01.job-phpstan-fix.story.md"
  - "./12.1.retire-job-http-livewire.story.md"
  - "../../../TechPlanner/docs/stories/phpstan-merge-bootstrap.story.md"
---
# PHPStan merge bootstrap — Job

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

## Scopo

Chiudere i residui di marker merge nei PHP Job che bloccavano il bootstrap qualità
(PHPStan / lint) dopo collisioni forward-only. Story canonica per questo batch;
storico ampio già in [02.job-merge-conflict-resolution.story.md](0002-job-merge-conflict-resolution.story.md).

## Perimetro risolto

| File | Decisione |
|------|-----------|
| `app/Http/Livewire/Schedule/Status.php` | **theirs-short**: `@return Collection<int, Event>` — `Event` già importato; FQCN ridondante |

## Acceptance

- [x] Zero marker `<<<<<<<` nel PHP Job toccato
- [x] `php -l` verde su `Status.php`
- [x] Themes: nessuno marker PHP (scan condiviso)

## Note

`phpstan.neon` non toccato. Livewire Schedule Status resta in `Http/Livewire` finché
non chiude [12.1](0005-retire-job-http-livewire.story.md).


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0024-placeholder-translations-cleanup.story.md`

---
type: story
slug: placeholder-translations-cleanup
title: "Via le traduzioni segnaposto dai file di lingua"
status: done
created: 2026-11-10
updated: 2026-11-10
related:
  - "../../../Lang/docs/stories/0063-placeholder-translations.story.md"
qmd: "placeholder translations cleanup story traduzioni segnaposto"
---
# Via le traduzioni segnaposto dai file di lingua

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

Rimosse le voci `helper_text`, `placeholder`, `description`, `tooltip`, `label`, `heading` e `hint` uguali al nome del
campo. Le aveva scritte il salvataggio automatico delle chiavi mancanti (`AutoLabelAction`, solo in locale) e
comparivano in produzione come testo sotto e dentro i campi. Eliminati anche i file `.php` senza nome.

Strumento: `php artisan lang:clean-placeholders {Modulo} [--dry-run]` (modulo Lang). Tocca solo i file di soli
dati: quelli che chiamano funzioni restano come sono.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0025-services-to-actions-job.story.md`

---
title: "[STORY] Services -> Actions nel modulo Job (ScheduleService)"
type: story
status: done
priority: medium
created: 2026-10-08
updated: 2026-10-08
module: Job
tags: [bmad, services, queueable-actions, no-services-rule, schedule, cleanup]
qmd: "job ScheduleService residuo GetActiveSchedulesAction ClearScheduleCacheAction duplicati Actions Schedule"
related:
  - ./0020-job-services-to-actions.story.md
  - ../../../../bmad-output/epic-code-standards-services-mixed-const.md
  - ../../../../bashscripts/ai/wiki/rules/actions-business-logic.md
---
# Services -> Actions nel modulo Job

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

## Richiesta

Ordine permanente (2026-10-08): nessun `app/Services` ne' classe `*Service`; ogni use case e' una Queueable Action con
tutti i chiamanti aggiornati.

## Analisi (lo scopo, non il messaggio)

`Services/ScheduleService` (commit `431b5e66`, 2026-10-07) risolve il model da `config('job::model')` e offre due use
case: elenco dei `Schedule` attivi (con cache opzionale `job::cache.*`) e svuotamento di quella cache. La story di
settembre [`job-services-to-actions`](product-stories-01.md) li aveva gia' spostati sulle Action; il
file e' ricomparso.

| Metodo del Service | Action che lo copre gia' | Chiamanti di produzione |
|---|---|---|
| `getActives()` / `getFromCache()` | `Actions/GetActiveSchedulesAction` (identica, stesso `config('job::model')`) | nessuno (solo test) |
| `clearCache()` | `Actions/ClearScheduleCacheAction` | `Observers/ScheduleObserver`, `Console/Commands/ScheduleClearCacheCommand` |

`ScheduleService` non aveva alcun chiamante nel codice (`rg` su Modules, Themes, app, config, resources, anche Blade): l'unico
riferimento era `tests/Unit/Services/ScheduleServiceTest.php`, che controllava via reflection che la classe fosse
istanziabile, avesse un certo namespace e un metodo privato: nessun comportamento.

## Modifiche

- Eliminati (recuperabili da `HEAD` di `Modules/Job`): `app/Services/ScheduleService.php` (+ `.php.bak` tracciato),
  `tests/Unit/Services/ScheduleServiceTest.php` (+ `.php.bak` tracciato); directory `app/Services/` rimossa.
- Nessun chiamante da aggiornare; nessuna `const` nel perimetro.

## Verifica

- `rg ScheduleService` / `Modules\Job\Services` su `laravel/Modules`, `Themes`, `app`, `config`, `routes`,
  `resources`, `tests` (esclusi docs/vendor): zero risultati.
- PHPStan (`phpstan.neon`, da `laravel/`) su `Modules/Job/app/Actions`: `[OK] No errors` (esecuzione unica per i cinque moduli, dettaglio nella story Media).

## Aperto

- Duplicati dentro `app/Actions`: `GetActiveSchedulesAction` e `ClearScheduleCacheAction` esistono due volte, in
  `Actions/` e in `Actions/Schedule/`. Il codice e' uguale tranne che la copia in `Schedule/` ignora `config('job::model')`
  e usa `Schedule::query()`. Le produzioni (`ScheduleObserver`, `ScheduleClearCacheCommand`) usano la copia in `Actions/`.
  Fuori perimetro di questa story: consolidare in una sola (quella con `config('job::model')`) aggiornando
  `tests/Unit/Actions/Schedule/ScheduleActionsTest.php`.
- `GetActiveSchedulesAction` non ha chiamanti di produzione: chi pianifica gli `Schedule` attivi non la usa. Verificare
  che il caricamento degli schedule attivi non ignori la cache configurata.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

- `rg ScheduleService` / `Modules\Job\Services` su `laravel/Modules`, `Themes`, `app`, `config`, `routes`,
  `resources`, `tests` (esclusi docs/vendor): zero risultati.
- PHPStan (`phpstan.neon`, da `laravel/`) su `Modules/Job/app/Actions`: `[OK] No errors` (esecuzione unica per i cinque moduli, dettaglio nella story Media).


---

## Fonte: `docs/stories/0026-story-504-phpinsights-charset-fix.story.md`

---
title: "STORY-504 — PHPInsights crash su charset iso-8859-1 in lang it"
type: story
status: draft
tags: [phpinsights, charset, encoding, quality-gate, job, bmad]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpinsights charset iso-8859-1 iconv strlen crash quality gate job lang"
module: Job
story: STORY-504
issues:
  - "https://github.com/laraxot/module_job_fila5/issues/31"
discussions:
  - "https://github.com/laraxot/module_job_fila5/discussions/32"
related:
  - ../../docs/phpstan-syntax-fixes.md
  - ../../docs/phpstan-corrections.md
---
# STORY-504 — PHPInsights crash su charset iso-8859-1 in lang it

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

## User story

Come maintainer voglio che PHPInsights specchi il codebase senza crash
su file di traduzione, così il quality gate PHPInsights è eseguibile
e bloccante come indicato in `bashscripts/docs/prompts/11-phpinsights.md`.

## Problema verificato

`laravel/Modules/Job/lang/lang/it/job.php` dichiara `charset=iso-8859-1`
nella sua intestazione PHP (riga `@charset` o `Content-Type`), ma contiene
byte UTF-8. PHPInsights (PHP-CS-Finder + `iconv_strlen`) va in errore su
`iconv_strlen(): Detected an illegal character in input string` e termina
con exit-code ≠ 0, bloccando il gate.

PHPStan non è interessato (analizza AST, non encoding), quindi la issue
si vede solo con PHPInsights — costringe a `SKIP_ENV` (regola qualità gate).

## Acceptance criteria

- [ ] Il file `laravel/Modules/Job/lang/lang/it/job.php` usa `charset=utf-8`.
- [ ] Nessun byte iso-8859-1 rimane nel file (verifica con `iconv -f UTF-8`).
- [ ] PHPInsights (`vendor/bin/phpinsights` se disponibile) completa
      l'analisi del modulo Job senza crash su questo file,
      oppure il gate registra `SKIP_ENV` con giustificazione.
- [ ] PHPStan resta verde (0 errori) sul modulo Job.
- [ ] La traduzione italiana carica comunque (stringhe non rotte a runtime).

## Piano tecnico

- Converte l'intestazione `@charset`/`Content-Type` a `utf-8`.
- Normalizza il file con `iconv -f UTF-8 -t UTF-8//IGNORE` o `recode`.
- Verifica: `php -r "var_dump(iconv_strlen(file_get_contents('...')));"`
  restituisce la lunghezza corretta senza avvisi.
- Aggiunge `SKIP_ENV` nel report se PHPInsights non è installato.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0027-uppercase-root-dir-config-regression.story.md`

---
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
title: Regressione — Modules/Job/Config (maiuscolo) ricomparso nella root del modulo
created_at: 2026-09-22
updated_at: 2026-09-22
bmad_phase: analysis
module: Job
---
# Regressione naming: Modules/Job/Config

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

Audit trasversale (2026-09-22, swarm parallelo su tutti i Moduli/Temi) per la
regola "nessuna cartella con maiuscole nella root di un modulo" — SSoT:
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

- `Modules/Job/config/config.php` — **canonico**, contenuto reale
  (`'name' => 'Job', 'icon' => 'job-icon'`), nessun riferimento rotto.
- `Modules/Job/Config/config.php` — **stub vuoto** (`return [];`), nessun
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
(`00-index.md`, `00-index.md`, `index-2.md`, `index-generated-2.md`,
`index-generated-2.md`, `index-2.md`, `index-generated-2.md`, `rules-index.md`):
candidato per una story di consolidamento dedicata (pattern già visto in
`0018-docs-index-audit.story.md`, 2026-09-03).


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0028-xotbaseresourcetable-dead-code-followup-job.story.md`

---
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
title: "Follow-up — Table class dead code + $model bug (JobBatchResource, JobsWaitingResource)"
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
---
# Follow-up — Table class dead code + `$model` bug (`JobBatchResource`, `JobsWaitingResource`)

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

Task assegnato dall'orchestratore per risolvere, nel modulo Job, i 2 item
segnalati (non ancora agiti) dalla story root
`xotbaseresourcetable-dead-code-duplicate-table-classes-followup.story.md`, che a
sua volta deriva dall'epic `xotbaseresourcetable-model-property-and-column-audit`.
La story di modulo `0029-xotbaseresourcetable-model-audit-job-batch-a.story.md`
(status `done`, stessa data) aveva già documentato entrambi i casi come dead code
ma esplicitamente **non** li aveva risolti ("non è un errore da correggere in
questo batch, la Resource è la fonte autorevole, per istruzioni task" — task
diverso, solo audit). Questo follow-up chiude quel lavoro lasciato in sospeso.

## Item 1 — `JobBatchResource/Tables/JobBatchsTable.php` (typo di pluralizzazione)

**Verifica prima di cancellare** (`git log --follow`):
`JobBatchsTable.php` e `JobBatchesTable.php` sono stati creati **nello stesso
commit** (`a1d95ea2`, 2026-09-10), non in commit separati — quindi non è un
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

## Item 2 — `JobsWaitingResource` usa `Job::class` invece di `JobsWaiting::class`

**Diagnosi**: è un bug reale, non un caso di "model non più esistente". Evidenze:

1. `Modules\Job\Models\JobsWaiting extends Job {}` esiste, è un model concreto
   (stessa tabella di `Job`, nessun override — coerente con "vista dedicata sullo
   stesso storage").
2. Ha una `JobsWaitingFactory` dedicata (`database/factories/JobsWaitingFactory.php`)
   e una `JobsWaitingPolicy` dedicata (`app/Models/Policies/JobsWaitingPolicy.php`,
   estende `JobBasePolicy`) — infrastruttura costruita apposta, mai raggiunta.
3. Verificato via tinker **prima del fix**: `Gate::getPolicyFor(JobsWaiting::class)`
   risolve comunque `JobsWaitingPolicy` (binding per classe target, indipendente dal
   bug), ma la Resource, usando `Job::class` come `$model`, autorizzava le sue azioni
   con `JobPolicy` (quella di `Job`, non quella di `JobsWaiting`) — la policy
   dedicata restava scritta ma inerte rispetto a questa Resource.
4. `JobResource` esiste già e possiede legittimamente `Job::class` con CRUD
   completo (`BoardJobs`, `CreateJob`, `EditJob`, `ListJobs`,
   `JobStatsOverview`). Far puntare anche `JobsWaitingResource` a `Job::class`
   la rendeva un doppione accidentale di `JobResource`, non una vista filtrata
   sulle sole "waiting jobs".
5. Le 4 Pages di `JobsWaitingResource` (`CreateJobsWaiting`, `EditJobsWaiting`,
   `ListJobsWaiting`, `ListJobsWaitings`) sono già nominate per `JobsWaiting`, non
   per `Job` — ulteriore segnale che l'intento originale era `JobsWaiting::class`.

**Fix applicato**: `JobsWaitingResource::$model = JobsWaiting::class` (era
`Job::class`).

**Conseguenza verificata via tinker** (prima/dopo):

| | Prima | Dopo |
|---|---|---|
| `JobsWaitingResource::getModel()` | `Job` | `JobsWaiting` |
| `JobsWaitingResource::getTableClass()` | `JobsWaitingResource\Tables\JobsTable` | `JobsWaitingResource\Tables\JobsWaitingsTable` |
| `Gate::getPolicyFor()` per la Resource | `JobPolicy` | `JobsWaitingPolicy` |

Il fix rende **vivo** `JobsWaitingsTable.php` (prima dead code) e rende
**morto** `JobsWaitingResource/Tables/JobsTable.php` — verificato con
`git log --follow` che è stato creato nello stesso commit di
`JobsWaitingsTable.php` (`a1d95ea2`), contenuto byte-identico a parte il nome
della classe e byte-identico anche a `JobResource/Tables/JobsTable.php`
(namespace diverso, nessuna collisione PHP, ma stesso identico scopo — puro
doppione, non un refactor in corso). Nessun riferimento nel codice
(`grep -rn "JobsWaitingResource\\\\Tables\\\\JobsTable"`: zero). **Cancellato**
insieme al fix, stessa logica dell'Item 1.

Aggiornato anche `JobsWaitingsTable::$model` da `Job::class` a
`JobsWaiting::class` (proprietà non letta da `XotBaseResourceTable` — verificato
`grep -n model` sulla classe base, zero occorrenze — ma lasciata sbagliata
sarebbe stata fuorviante ora che la classe è quella effettivamente risolta).

## Guard test

`tests/Unit/Filament/Resources/JobsWaitingResourceModelTest.php` (nuovo, 4
assert, gruppo `no-job-db`): fissa `getModel()`/`getTableClass()` per entrambe
le Resource, per lo stesso motivo documentato in memoria di progetto
("guard-test-beats-code-reading-multiagent" — questa classe di bug, `$model`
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
  pre-esistenti, non toccati da questo diff — dettaglio completo in
  `docs/coverage.md` (2026-09-11): incompatibilità Mockery in un helper
  condiviso (`JobExecuteCoverage50Test.php:70`) + un bug indipendente
  (chiamata statica a un metodo non statico) + asserzioni su `Task`/`Status`
  scollegate da `JobBatch`/`JobsWaiting`. Il nuovo guard test (4/4) e i test
  preesistenti che toccano `JobBatch`/le Table (`JobBatchBusinessLogicTest` —
  12/13 passano, l'unico fallimento è un'asserzione su dati DB condivisi non
  collegata al codice toccato) non mostrano regressioni introdotte da questo
  fix.

## GitHub

Nessuna issue aperta oggi in `laraxot/module_job_fila5` per questo audit
(`gh issue list --search "model-audit" --state all`: nessun risultato). Non
inventato un numero — nessun commento postato, come da istruzione esplicita
del task.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

- `cd laravel && vendor/bin/phpstan analyse Modules/Job --no-progress`: **[OK] No errors**.
- `cd laravel/Modules/Job && bash ../../tools/phpmd.sh <file> text ../../../docs/phpmd.ruleset.xml`
  sui 4 file toccati: **0 violazioni** (unico finding, pre-esistente e non
  toccato da questo diff: `JobsWaitingResource.php:24 LongVariable
  $shouldRegisterNavigation`, proprietà standard Filament).
- `cd laravel && XDEBUG_MODE=coverage vendor/bin/pest Modules/Job`: **323
  passed, 27 failed** (976 assertions, 180.23s). I 27 fallimenti sono
  pre-esistenti, non toccati da questo diff — dettaglio completo in
  `docs/coverage.md` (2026-09-11): incompatibilità Mockery in un helper
  condiviso (`JobExecuteCoverage50Test.php:70`) + un bug indipendente
  (chiamata statica a un metodo non statico) + asserzioni su `Task`/`Status`
  scollegate da `JobBatch`/`JobsWaiting`. Il nuovo guard test (4/4) e i test
  preesistenti che toccano `JobBatch`/le Table (`JobBatchBusinessLogicTest` —
  12/13 passano, l'unico fallimento è un'asserzione su dati DB condivisi non
  collegata al codice toccato) non mostrano regressioni introdotte da questo
  fix.


---

## Fonte: `docs/stories/0029-xotbaseresourcetable-model-audit-job-batch-a.story.md`

---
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
title: "Audit $model + colonne + UX — XotBaseResourceTable del modulo Job"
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
---
# Modulo Job — audit `$model` + colonne reali + UX sulle XotBaseResourceTable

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

Batch di audit coordinato su tutte le classi `*Table extends XotBaseResourceTable`
del modulo Job (11 file), come da task orchestratore
`xotbaseresourcetable-model-audit`. Nessuna issue/discussion GitHub dedicata è stata
richiesta per questo batch: il coordinamento è avvenuto solo via lock file
(`bashscripts/lock/lock.sh`) sul singolo file toccato, coerente con la convenzione
locale "story a mano, niente skill bmad-*" già in memoria di progetto.

## Task 1 — `protected static string $model`

Alla presa in carico di questo batch, **tutti gli 11 file avevano già** la property
`protected static string $model = X::class;` impostata correttamente (probabilmente
un'altra sessione/batch aveva già eseguito questo stesso task in parallelo — i file
risultavano `M` in `git status` fin dall'inizio). Verifica di autorevolezza fatta
comunque leggendo ogni Resource sorella e/o il fallback `XotBaseResource::getModel()`:

| Table file | Model autorevole | Fonte |
|---|---|---|
| `ExportResource/Tables/ExportsTable.php` | `Export::class` | `ExportResource::$model` esplicito |
| `FailedImportRowResource/Tables/FailedImportRowsTable.php` | `FailedImportRow::class` | `FailedImportRowResource::$model` esplicito |
| `FailedJobResource/Tables/FailedJobsTable.php` | `FailedJob::class` | `FailedJobResource::$model` esplicito |
| `ImportResource/Tables/ImportsTable.php` | `Import::class` | `ImportResource::$model` esplicito |
| `JobBatchResource/Tables/JobBatchesTable.php` | `JobBatch::class` | `JobBatchResource::$model` è **commentato** (`// protected static ?string $model = JobBatch::class;`); risolto da `XotBaseResource::getModel()` per convenzione `Modules\Job\Models\JobBatch` (verificato: la classe esiste ed estende `Model`) |
| `JobBatchResource/Tables/JobBatchsTable.php` | `JobBatch::class` | idem sopra — vedi nota dead-code |
| `JobManagerResource/Tables/JobManagersTable.php` | `JobManager::class` | `JobManagerResource::$model` esplicito |
| `JobResource/Tables/JobsTable.php` | `Job::class` | `JobResource::$model` esplicito |
| `JobsWaitingResource/Tables/JobsTable.php` | `Job::class` | `JobsWaitingResource::$model` esplicito — **non** `JobsWaiting::class`, vedi nota sotto |
| `JobsWaitingResource/Tables/JobsWaitingsTable.php` | `Job::class` | idem sopra — vedi nota dead-code |
| `ScheduleResource/Tables/SchedulesTable.php` | `Schedule::class` | `ScheduleResource::$model` esplicito |

### Nota — `JobsWaitingResource` usa `Job::class`, non `JobsWaiting::class`

Esiste un model dedicato `Modules\Job\Models\JobsWaiting extends Job` (stessa tabella,
nessun override), ma `JobsWaitingResource` dichiara esplicitamente
`protected static ?string $model = Job::class;`. Non è un errore da correggere in
questo batch (la Resource è la fonte autorevole, per istruzioni task): segnalato qui
perché spiega anche il dead code sotto.

### Dead code rilevato (non toccato, solo segnalato — regola disciplina §7)

`XotBaseResource::getTableClass()` costruisce il nome della classe Table come
`Str::plural(class_basename(getModel())) . 'Table'`, quindi la Table realmente
usata a runtime dipende dal `$model` della Resource, non dal nome del file:

- `JobBatchResource`: `getModel()` risolve a `JobBatch` → `Str::plural('JobBatch')`
  = `JobBatches` (verificato via tinker) → classe attesa `JobBatchesTable`.
  **`JobBatchesTable.php` è quella referenziata a runtime.**
  `JobBatchsTable.php` (senza "e", typo di pluralizzazione) **non è mai referenziata
  da `getTableClass()`** — contenuto quasi identico a `JobBatchesTable.php` (stesse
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

## Task 2 — verifica colonne reali

Colonne reali ottenute in sola lettura via
`Schema::connection($conn)->getColumnListing($table)` (connessione `job` per tutti
i model di questo modulo). Per ognuna delle 11 classi, tutte le chiavi dirette
(senza punto) di `getTableColumns()` esistono nella tabella reale. Nessuna colonna
sospetta/rinominata/rimossa trovata — verifica: `ok` per tutti gli 11 file.

Dettaglio (colonne dirette usate vs colonne reali, sottoinsieme sempre verificato):

- `Export` (tabella `exports`): `file_name, processed_rows, total_rows,
  successful_rows, completed_at, created_at` — tutte presenti. OK.
- `FailedImportRow` (tabella `failed_import_rows`): `import_id, validation_error,
  created_at` — tutte presenti. OK.
- `FailedJob` (tabella `failed_jobs`): `id, connection, queue, exception,
  failed_at` — tutte presenti. OK. Rilevata inoltre colonna reale `uuid`
  (identificatore usato da `php artisan queue:retry {uuid}`) mai mostrata in
  tabella — vedi Task 3.
- `Import` (tabella `imports`): stesse chiavi di `Export`. OK.
- `JobBatch` (tabella `job_batches`): `name, total_jobs, pending_jobs,
  failed_jobs, created_at, finished_at, cancelled_at, id` — tutte presenti. OK
  (in entrambi i file, vivo e dead-code).
- `JobManager` (tabella `job_managers`): `name, queue, failed, attempt, progress,
  started_at, finished_at` — tutte presenti. OK.
- `Job` (tabella `jobs`, config `queue.connections.database.table`): `id, queue,
  attempts, available_at, reserved_at, created_at` — tutte presenti. OK (in
  entrambi i namespace `JobResource` e `JobsWaitingResource`, e nel dead-code
  `JobsWaitingsTable`).
- `Schedule` (tabella `schedules`): `command, expression, status, command_custom,
  created_at, updated_at` — tutte presenti. OK.

Nessun `git log -S` necessario: zero chiavi sospette da investigare.

## Task 3 — miglioria UX (unica, mirata, basso rischio)

Unica modifica applicata: `FailedJobResource/Tables/FailedJobsTable.php`.

1. Aggiunta colonna `uuid` (`TextColumn::make('uuid')->searchable()->copyable()
   ->toggleable(isToggledHiddenByDefault: true)`): la tabella reale `failed_jobs`
   ha `id` auto-increment (`$table->id()`) e `uuid` come identificatore stabile
   — è il valore che serve per `php artisan queue:retry {uuid}`. Prima di questa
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
  — non era un problema di questi 11 file (confermato anche da `php -l` isolato,
  passato subito).

## File toccati in questo batch

Solo `app/Filament/Resources/FailedJobResource/Tables/FailedJobsTable.php` ha
ricevuto un diff da questa sessione. Gli altri 10 file dell'`owned_scope` erano già
modificati nel working tree prima dell'avvio di questa sessione (property `$model`
già presente, colonne già verificate come corrette, UX già coerente) — inclusi qui
solo a scopo di tracciamento/verifica, non ri-editati.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

- `php -l` su `FailedJobsTable.php`: nessun errore di sintassi.
- `vendor/bin/phpstan analyse <11 file elencati in owned_scope> --no-progress` da
  `/var/www/_bases/base_quaeris_fila5/laravel`: **`[OK] No errors`**.
  Un primo tentativo è fallito con un errore di bootstrap Filament
  (`syntax error, unexpected token "<<"`) causato da un file di un altro modulo in
  edit concorrente da un'altra sessione (pattern noto, vedi memoria
  "misurare mentre un altro scrive"); il retry pochi secondi dopo è passato pulito
  — non era un problema di questi 11 file (confermato anche da `php -l` isolato,
  passato subito).


---

## Fonte: `docs/stories/0030-failed-jobs-e-batch-leggibili.story.md`

---
title: "Failed jobs e job batches leggibili: che job, per chi, che errore, dove, cosa fare"
type: story
module: Job
status: done
updated: 2026-12-14
issue: 437
---

# Failed jobs e job batches leggibili

## Richiesta (Marco, 14/12/2026)

«Controlla e migliora /job/admin/failed-jobs per capire meglio l'errore; capisci che errore fosse e come correggerlo.»
Poi: «migliora anche /job/admin/job-batches».

## L'errore (unico failed job, #194)

- Job: `Filament\Notifications\DatabaseNotification` «Importazione completata — 691 rows imported», destinata all'utente
  che aveva lanciato l'**import clienti** (batch `9ddf78aa…`, 7 job, 0 falliti: l'import era riuscito, si è persa solo la
  notifica nella campanella). Server di allora: vecchio hosting.
- Causa: `SQLSTATE 1265 Data truncated for column 'notifiable_id'`: gli utenti hanno ID UUID, la colonna allora non lo era.
- Oggi: `user.notifications.notifiable_id` è `char(36)` (migrazione User `2026_06_10_134000_create_notifications_table`).
  Verificato con un invio vero in transazione annullata: la riga si salva con l'UUID. **Già corretto alla fonte.**
- Riprovarlo non serve: l'utente destinatario non esiste più e il payload ha la chiave `uuid` rinominata `char(36)`
  (un vecchio cerca-sostituisci sui dati), per cui il record non ha UUID e `queue:retry` non lo trova. Va eliminato (scelta di Marco).
- Coda: due `queue:work database` attivi (verificato), quindi le notifiche in coda oggi partono.

## Prima

Lista con chiavi al posto delle etichette (`failed_at`, `retry_all`), payload (array) e eccezione grezzi troncati con il percorso
del server, nessun nome del job, nessun destinatario, nessun dettaglio; batch Filament senza nome (riga vuota), opzioni
serializzate illeggibili, nessuno stato.

## Decisione

- `DescribeFailedJobAction`: job, oggetto (titolo della notifica), destinatario (classe + ID dal ModelIdentifier), tipo di
  eccezione, messaggio senza percorso, punto (percorso dalla radice dell'app), righe del codice dell'app nello stack (senza vendor
  e entry point), **suggerimento** per errori noti (1265, 1062, 1054, 1146, 2002, ModelNotFound, timeout). Non deserializza:
  le classi del payload possono non esistere più.
- Lista failed jobs: «Fallito» relativo con data in tooltip; «Job → per chi»; «Errore e cosa fare»; tipo in badge; cerca nel
  payload e nell'eccezione; «Riprova» per riga (solo se c'è l'UUID), «Riprova tutti» / «Elimina tutti» con conferma che spiega.
- Scheda: «Cosa è successo» (diagnosi) e «Dettagli tecnici» chiusi (eccezione completa e payload formattati).
- `DescribeJobBatchAction` + lista batch: nome ricavato («Importazione #1»), stato in badge, avanzamento `fatti / totali (%)`,
  falliti in rosso, durata; scheda senza le opzioni serializzate.
- Comandi Artisan: fissi (`queue:retry`, `queue:prune-batches`), argomento letto dal record lato server: coerente con ADR 0001.

## Segnalato, non toccato

- Connessione `mariadb` in config: non si apre su MySQL 8.4 (`Unknown collation utf8mb4_uca1400_ai_ci`); non usata (import su `mysql`).
- `JobBatchResource/Tables/JobBatchsTable.php`: codice morto (la risorsa risolve `JobBatchesTable`).
- File lang `it` riscritti in automatico dal LangServiceProvider con chiavi-etichetta (`submit`, `logout`…): non committati.

## Verifica

- `tests/Unit/Actions/DescribeFailedJobActionTest.php`, `DescribeJobBatchActionTest.php` + test Filament del modulo: 64 verdi.
- PHPStan 0 sui file toccati.
- Smoke Livewire in sola lettura: lista failed jobs con etichette, job, oggetto, errore e suggerimento; scheda #194 completa;
  batch «Importazione #1 · Completato · 7 / 7 (100%)»; nessuna chiave grezza nel testo visibile.


---

## Fonte: `docs/stories/0031-module-bmad-audit.story.md`

---
title: "Module BMAD audit — Job"
type: story
status: review
updated: 2026-11-16
module: Job
bmad: true
qmd: "story BMAD audit modulo Job inventario gate"
---

# Story: audit BMAD del modulo Job

## Acceptance

- [x] Inventario source-first (2026-11-16).
- [x] Audit + piano in `docs/bmad/`.
- [x] Pack ECC in `docs/ecc/`.
- [ ] Pest modulo eseguito in ambiente testing stabile.
- [ ] Finding P0/P1 chiusi con regressione.

## Riferimenti

- [audit](../audit.md)
- [piano](../piano-miglioramento.md)
- [ECC](domain-01.md)

## Esito

Baseline audit aggiornata. PHPStan tree `Modules` a 0. Pest e chiusura P0/P1 aperti.
qmd: "story BMAD audit modulo Job inventario gate pest phpstan finding P0 policy scheduler"
related:
  - ../audits/job-audit.md
  - ../epics.md
  - ../piano-miglioramento.md
---

# Story: audit BMAD profondo del modulo Job

## Contesto

Audit source-first del modulo che deve rendere governabile il lavoro asincrono e i suoi fallimenti ([purpose](../purpose.md)).

## Acceptance

- [x] Inventario misurato e finding con `path:line` ([audit profondo](../audits/job-audit.md)).
- [x] Sintesi + gate ([audit](../audit.md)), checklist ([ECC](domain-01.md)).
- [x] Gap-fill: [purpose](../purpose.md), [architecture](../architecture.md), [decision-log](domain-02.md#decision-log-bb8b5a454e), [epics](../epics.md), [brainstorming](../brainstorming.md).
- [x] Story 12.1 riaperta nel decision-log (D-4): il codice smentisce `done`.
- [x] PHPStan `Modules/Job`: 0 errori (exit 0).
- [ ] Pest modulo: parziale — 17 pass (`JobStatusAuthorizationTest`); suite completa non eseguita (carico macchina, load ≈ 50).
- [ ] E1–E5 chiuse con test di regressione.

## Task

1. Lock dei file di `docs/` del modulo (`bashscripts/lock/`), unlock a fine lavoro.
2. Audit codice → docs; nessun PHP toccato.
3. Pack ECC e indici aggiornati; `qmd update`.

## Riferimenti

- [audit](../audit.md)
- [piano](../piano-miglioramento.md)
- [ECC](domain-01.md)

## Esito

E1 (P0-1) chiuso in follow-up: [e1-job-policy-create-deny](./e1-job-policy-create-deny.story.md). Baseline originale: 2 P0, 4 P1, P2 elencati. Chiusura demandata alle story figlie di [epics.md](../epics.md); i P0 sono da chiudere per primi (E1, E2). PHPStan sul tree `Modules` a 0. Pest e chiusura P0/P1 aperti.


---

## Fonte: `docs/stories/0033-stati-coda-enum.story.md`

---
updated: 2026-12-23
title: "Job: gli stati della coda sono un enum"
type: story
status: review
date: 2026-12-23
module: Job
related:
  - ../README.md
qmd: "job coda QueuedJobState enum stati running expired waiting delayed DescribeQueuedJobAction const"
---

# Job: gli stati della coda sono un enum

## Context and Problem Statement

`DescribeQueuedJobAction` esponeva quattro costanti stringa (`STATE_*`). Elenco, etichette, colori e filtri erano ricomposti a
mano in tabella, lista d'attesa e scheda, e la scheda mostrava lo stato senza colore. Quale forma tiene insieme questi dati?

## Decision Drivers

- Insieme chiuso di valori con etichetta e colore: e' la definizione di enum Filament (`HasLabel`, `HasColor`).
- Le traduzioni esistono gia' in `job::jobs.states`: non duplicarle.

## Considered Options

- Lasciare le costanti.
- Enum con `EnumTrait` e un nuovo file di lingua.
- Enum che legge `job::jobs.states`.

## Decision Outcome

Chosen option: "enum che legge `job::jobs.states`", because toglie i `match` ripetuti senza spostare traduzioni.

Le altre costanti dei moduli (239) sono state scorse: limiti, regex, prefissi, nomi di colonna, `DEFAULT_NAME`. Restano costanti:
sono valori singoli, non insiemi chiusi con comportamento.

### Consequences

- Good, because `match` esaustivo: uno stato nuovo senza query o colore e' un errore PHPStan, non un `default` silenzioso.
- Good, because la scheda del job ora ha lo stesso colore della tabella.
- Neutral, because i valori (`running`, ...) non cambiano: gli URL con filtri restano validi.

### Confirmation

`DescribeQueuedJobActionTest` 6 passed, `QueueAndScheduleListsTest` 13 passed (uno nuovo sui filtri), MySQL locale temporaneo.
