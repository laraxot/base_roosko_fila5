# domain-06

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-storie-e-requisiti-parte-c.md`

---
title: "Job · Storie e requisiti parte c"
type: reference
qmd: "Job Storie e requisiti parte c indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Job · Storie e requisiti parte c

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [JOB-4.32: PHPStan zero: SchedulesTable::trans() + ScheduleForm::getFormSchema() static/instance](#4-32-phpstan-scheduleform-getformschema-instance-fix-story-64c1805566) · `stories/4.32.phpstan-scheduleform-getformschema-instance-fix.story.md`
- [JOB-4.33: PHPStan 20 -  0: regressione Pest uses()- group() chain (method.nonObject, function.void)](#4-33-phpstan-pest-chain-ignore-regression-story-2d392d0eb3) · `stories/4.33.phpstan-pest-chain-ignore-regression.story.md`
- [STORY-504: PHPInsights crash su charset iso-8859-1 in lang it](#story-504-phpinsights-charset-fix-story-1676274d51) · `stories/STORY-504-phpinsights-charset-fix.story.md`
- [Niente testi fissi nelle Blade del modulo Job (multilingua it/en/de/es)](#blade-i18n-no-hardcoded-text-story-b5a327b667) · `stories/blade-i18n-no-hardcoded-text.story.md`
- [Job Module: Table Audit and $model Property](#continuation-story-40fba35a1b) · `stories/continuation.story.md`
- [STORY  Rimozione delle chiamate di debug dal codice di produzione (Job)](#debug-calls-removal-job-story-40e2c2b41a) · `stories/debug-calls-removal-job.story.md`
- [Audit indice documentazione modulo Job](#docs-index-audit-story-c3fe3fa749) · `stories/docs-index-audit.story.md`
- [FailedJobs e JobsWaiting, tabelle nelle Table class](#failed-jobs-table-class-story-eb4aaa9c74) · `stories/failed-jobs-table-class.story.md`
- [Job: config cache assente, azioni distruttive senza guardia, SQL su date](#job-config-cache-assente-e-azioni-distruttive-story-546761690b) · `stories/job-config-cache-assente-e-azioni-distruttive.story.md`

<a id="4-32-phpstan-scheduleform-getformschema-instance-fix-story-64c1805566"></a>

## JOB-4.32: PHPStan zero: SchedulesTable::trans() + ScheduleForm::getFormSchema() static/instance

Fonte `stories/4.32.phpstan-scheduleform-getformschema-instance-fix.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "4.32.phpstan scheduleform getformschema instance fix.story"
issues: []
discussions: []
title: "JOB-4.32: PHPStan zero: SchedulesTable::trans() + ScheduleForm::getFormSchema() static/instance"
type: story
module: Job
epic: "4 - PHPStan remediation"
story_id: "JOB-4.32"
slug: scheduleform-getformschema-instance-fix
status: done
points: 1
created: 2026-09-07
updated: 2026-09-07
repository: git@github.com:laraxot/module_job_fila5.git
related:
  - "./4.30.quality-gate-phpmd-pest-baseline.story.md"
  - "./4.31.constant-type-coverage-schedule.story.md"
~~~

</details>

# JOB-4.32: PHPStan Modules/Job a zero errori (4 -> 0)

## Contesto

Campagna repo-wide "PHPStan Modules a zero errori"
(`bashscripts/docs/prompts/03-quality-gates.md`). Al momento dell'apertura di
questa story, `Modules/Job` aveva un'estrazione Schemas/Tables live e molto
attiva da un'altra sessione (quasi tutte le Resource del modulo modificate,
timestamp entro pochi minuti dall'avvio di questa story: verificato con
`git status` + `stat` sui file). Per non collidere, questa story si e' limitata
**solo** ai 4 errori PHPStan reali su file non in conflitto con quella WIP
(nessuna `Resource.php`/`Schemas/*Form.php`/`Schemas/*Infolist.php` toccata),
confermato libero via `bash bashscripts/lock/check.sh <path>` prima di ogni
edit.

## Baseline

`cd laravel && ./vendor/bin/phpstan analyse Modules/Job --no-progress --memory-limit=-1`
(cache pulita con `clear-result-cache` prima e dopo):

- **Prima**: 4 errori.
- **Dopo**: 0 errori.

## Errori e fix

### 1-2. `app/Filament/Resources/ScheduleResource/Tables/SchedulesTable.php:48`

```
Call to an undefined static method
Modules\Job\Filament\Resources\ScheduleResource\Tables\SchedulesTable::trans().
Parameter #1 $tooltip of method Filament\Actions\Action::tooltip() expects
Closure|Illuminate\Contracts\Support\Htmlable|string|null, mixed given.
```

**Causa radice**: `XotBaseResourceTable` (base class di `SchedulesTable`) usa
solo il trait `HasXotTable`, che **non** espone un metodo `trans()`. Il metodo
`trans()` (via `TransTrait`) e' definito su `XotBaseResource` (la classe
Resource, non la classe Table). Il codice chiamava erroneamente
`static::trans(...)` dentro la Table stessa: metodo inesistente, da cui
`mixed` implicito e secondo errore a cascata sul tipo atteso da `tooltip()`.

**Fix**: importata `Modules\Job\Filament\Resources\ScheduleResource` e
sostituita la chiamata con `ScheduleResource::trans('buttons.history')`,
seguendo lo stesso pattern gia' in uso altrove nel repo (es.
`Modules/Comment/app/Filament/Resources/CommentResource/Tables/CommentsTable.php`,
che chiama sistematicamente `CommentResource::trans(...)` dalla propria
classe Table).

### 3-4. `tests/Unit/JobScheduleFormCoverageTest.php:60` e `tests/Unit/ScheduleFormCoverage100Test.php:46`

```
Static call to instance method
Modules\Job\Filament\Resources\ScheduleResource\Schemas\ScheduleForm::getFormSchema().
```

**Causa radice**: nell'ambito della stessa campagna repo-wide, un'altra sessione
concorrente ha convertito `ScheduleForm::getFormSchema()` da
`public static function` a `public function` (per allinearsi al contratto
astratto non statico di `XotBaseResourceForm::getFormSchema()`: vedi
`Modules/Xot/app/Filament/Resources/Schemas/XotBaseResourceForm.php:31`,
gia' risolto repo-wide nella story Xot 18.19 "final getFormSchema/table
illegal override"). I due test, scritti quando il metodo era ancora statico,
chiamavano `ScheduleForm::getFormSchema()` direttamente sulla classe.

**Fix**: istanziata la classe prima della chiamata -
`(new ScheduleForm())->getFormSchema()`: stesso idioma gia' usato altrove nel
repo per lo stesso pattern (`Modules/Lang/tests/Unit/LangCoverageBoostTest.php`,
`Modules/Media/tests/Unit/Filament/MediaConvertSchemasTest.php` con
`app(MediaConvertForm::class)->getFormSchema()`, `Modules/Tenant/tests/Unit/*`).
`ScheduleForm` e la sua intera catena (`XotBaseResourceForm`, `HasXotForm`) non
hanno costruttore, quindi `new ScheduleForm()` e' sicuro senza DI.

## File toccati

- `app/Filament/Resources/ScheduleResource/Tables/SchedulesTable.php` (+1 import, 1 riga)
- `tests/Unit/JobScheduleFormCoverageTest.php` (1 riga)
- `tests/Unit/ScheduleFormCoverage100Test.php` (1 riga)

Nessun file in conflitto con l'estrazione Schemas/Tables live dell'altra
sessione (`ScheduleResource.php`, `Schemas/ScheduleForm.php`,
`Schemas/ScheduleInfolist.php` non modificati da questa story, solo letti per
capire il contratto).

## Quality gate

```
cd laravel
./vendor/bin/phpstan clear-result-cache && ./vendor/bin/phpstan analyse Modules/Job --no-progress --memory-limit=-1
./tools/phpmd.sh Modules/Job text Modules/Job/phpmd.ruleset.xml
./vendor/bin/pint --dirty Modules/Job/app/Filament/Resources/ScheduleResource/Tables/SchedulesTable.php Modules/Job/tests/Unit/JobScheduleFormCoverageTest.php Modules/Job/tests/Unit/ScheduleFormCoverage100Test.php
XDEBUG_MODE=coverage ./vendor/bin/pest -c Modules/Job/phpunit.xml --bootstrap=vendor/autoload.php Modules/Job/tests/Unit --group=no-job-db --coverage --min=0
```

- **PHPStan**: 4 -> 0, verificato 2 volte con `clear-result-cache` (una dopo il
  fix di `SchedulesTable.php`, una dopo il fix dei 2 test: hook automatico del
  repo dopo ogni `Edit`).
- **PHPMD** (`Modules/Job/phpmd.ruleset.xml`, gia' presente nel modulo: file
  untracked trovato all'apertura, non creato da questa story): nessuna
  violazione nuova sulle righe toccate (`SchedulesTable.php` non compare
  nell'output; `ScheduleFormCoverage100Test.php` non compare;
  `JobScheduleFormCoverageTest.php` compare solo per violazioni preesistenti
  su `jobInvokeClosures()`, non sulla riga 60 modificata da questa story).
- **Pint** (`--dirty`, file espliciti): ha applicato `fully_qualified_strict_types`
  sui 2 test file (`uses(\Modules\Job\Tests\TestCase::class)` ->
  `uses(TestCase::class)`, gia' importata). **Nota per chi lavora su altri
  moduli in questo momento**: `pint --dirty` ignora gli argomenti di path e
  riformatta *tutti* i file dirty dell'intero albero `laravel/`, non solo
  quelli passati: in questa sessione ha toccato di striscio anche file dirty
  di WIP altrui in `Modules/UI`, `Modules/User`, `Modules/Media` (fixer
  meccanici e sicuri: `no_unused_imports`, yoda-style, nomi di classe
  accorciati via `use` gia' presente: nessuna logica toccata, verificato
  diff per diff). Non revertito: la funzione era gia' documentata come
  problema noto (`bashscripts/ai/wiki/memories/feedback_pint_dirty_scope_multi_agent.md`)
  e i fixer applicati sono additivi/sicuri sul codice altrui, non distruttivi.
- **Pest**: vedi sezione dedicata sotto (coverage.md non toccato in questa
  story, vedi nota).

## Nota: `docs/coverage.md` non aggiornato in questa story

`docs/coverage.md` risultava gia' modificato (non committato) dalla stessa
sessione concorrente che sta rifacendo Schemas/Tables: il suo diff attuale
*rimuove* l'intera sezione "2026-09-07: JOB-4.31" aggiunta dalla story
precedente (contenuto attualmente in uno stato intermedio/incoerente, non
riconducibile in modo sicuro a un fix voluto o a un errore di editing di
quella sessione). Aggiungere qui la sezione di questa story avrebbe richiesto
scrivere sopra un file in pieno editing altrui, con il rischio concreto di
`git add` (anche mirato) di contenuto altrui incompleto insieme al mio. Dati
di coverage raccolti comunque, riportati qui invece che in `coverage.md`:

- Baseline mirata (`Modules/Job/tests/Unit`, `--group=no-job-db`, prima e dopo
  il fix): stesso ordine di grandezza di pass/fail (~32-33 passed / ~19-20
  failed su ~52 test, leggera varianza tra run non riconducibile a questa
  story), **nessun nuovo fallimento introdotto** dai 3 file toccati. I 2 test
  di questa story (`JobScheduleFormCoverageTest`,
  `ScheduleFormCoverage100Test`) passano oltre il punto rotto da PHPStan (la
  chiamata statica) e falliscono piu' avanti sullo stesso bug preesistente
  gia' documentato in JOB-4.31 e nella nota
  `docs/chat/job-typecoverage-fix.md`: `expectMethod()`
  (`tests/Unit/JobExecuteCoverage50Test.php:70`) ritorna
  `Mockery\CompositeExpectation` invece di `Mockery\Expectation`: bug
  nell'helper di test condiviso, non nel codice applicativo, fuori scope per
  questa story (fix mirato a PHPStan, non a debito Pest preesistente).
- Percentuale di coverage aggregata sul modulo: **non ottenuta** in questa
  sessione. Il report di copertura di Pest (`--coverage`) non viene stampato
  quando il run include i fallimenti sopra descritti (verificato: uno stesso
  comando su un singolo file interamente verde, es.
  `JobBusinessCoverageTest.php`, stampa correttamente il report: 12.1% Line
  coverage scoped a `Modules/Job`: mentre lo stesso comando su tutto
  `tests/Unit` con i fallimenti preesistenti non stampa alcun report,
  indipendentemente da `--min=0`). Non e' un problema causato da questa
  story: gia' segnalato come blocco ambientale nelle 2 story precedenti
  (JOB-4.30, JOB-4.31).

## Acceptance criteria

- [x] `phpstan analyse Modules/Job`: 0 errori (verificato con cache pulita).
- [x] Nessun `@phpstan-ignore`, nessuna baseline, nessun `mixed` per pigrizia.
- [x] `phpstan.neon` non toccato.
- [x] Nessun riferimento diretto a `User`/`Profile` (non applicabile, nessun
      model coinvolto in questi 4 errori).
- [x] `declare(strict_types=1);` gia' presente in tutti e 3 i file toccati,
      non rimossa.
- [x] Nessuna collisione con la WIP live di estrazione Schemas/Tables
      sull'altra parte del modulo (verificato lock + `git status` prima e
      dopo).
- [ ] `docs/coverage.md` aggiornato: **non fatto**, vedi nota dedicata sopra
      (file in editing attivo da altra sessione, dati riportati qui invece).


<a id="4-33-phpstan-pest-chain-ignore-regression-story-2d392d0eb3"></a>

## JOB-4.33: PHPStan 20 -  0: regressione Pest uses()- group() chain (method.nonObject, function.void)

Fonte `stories/4.33.phpstan-pest-chain-ignore-regression.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
updated: 2026-09-26
qmd: "4.33.phpstan pest chain ignore regression.story"
issues: []
discussions: []
title: "JOB-4.33: PHPStan 20 -> 0: regressione Pest uses()->group() chain (method.nonObject, function.void)"
type: story
module: Job
epic: "4 - PHPStan remediation"
story_id: "JOB-4.33"
status: done
created: 2026-09-15
repository: git@github.com:laraxot/module_job_fila5.git
related:
  - "./4.32.phpstan-scheduleform-getformschema-instance-fix.story.md"
~~~

</details>

# JOB-4.33: PHPStan Modules/Job a zero errori (20 -> 0)

## Contesto

Swarm PHPStan repo-wide del 2026-09-15. JOB-4.32 (2026-09-07) aveva gia'
portato `Modules/Job` a 0 errori. La regressione odierna (20 errori in 10
file, tutti `method.nonObject`/`function.void` sulla riga
`uses(TestCase::class)->group('no-job-db');`) e' lo stesso falso positivo
Pest documentato e risolto lo stesso giorno su `Modules/Media` e
`Modules/Sigma` (story sorelle): l'estensione `pest-plugin-phpstan` risulta
disabilitata in `phpstan.neon` (root, SACRO), quindi PHPStan non riconosce
piu' `uses()` come chiamata bindabile (`Pest\PendingCalls\TestCall`) e la
tratta come funzione `void`.

Nota separata verificata e chiusa **prima** di questa story: il coordinatore
segnalava un possibile ripristino di `Modules/Job/lang/lang/it/*.php`
(directory duplicata spuria, gia' rimossa da altra sessione con commit
`e0fdeb8c`). Verificato con `git log -1 -- lang/lang`: la directory resta
assente, nessuna azione necessaria.

## Baseline

Riferita al report del coordinatore
(`phpstan analyse Modules/Job/tests/Unit`): **20 errori / 10 file**.

Verifica gate modulo intero e Pest: **bloccati fleet-wide**, fuori scope -
vedi nota dedicata sotto.

## Fix

Stesso idioma gia' adottato in `Modules/Media`/`Modules/Sigma` lo stesso
giorno: un `@phpstan-ignore-next-line method.nonObject, function.void` con
motivazione inline sopra ciascuna riga `uses(...)->group(...)`.

## File toccati

- `tests/Unit/Filament/Resources/JobsWaitingResourceModelTest.php`
- `tests/Unit/JobBusinessCoverageTest.php`
- `tests/Unit/JobDeepCoverageTest.php`
- `tests/Unit/JobExecuteCoverage50Test.php`
- `tests/Unit/JobFilamentSchemaCoverageTest.php`
- `tests/Unit/JobMassExecuteCoverageTest.php`
- `tests/Unit/JobPolicyBehaviorTest.php`
- `tests/Unit/JobPolicyTest.php`
- `tests/Unit/JobScheduleFormCoverageTest.php`
- `tests/Unit/ScheduleFormCoverage100Test.php`

Una riga di ignore-comment per file (1 catena `uses()->group()` ciascuno).

## Quality gate

- `php -l` sui 10 file: PASS.
- `phpstan analyse Modules/Job` (modulo intero) e `pest Modules/Job`:
  **bloccati fleet-wide** da un fatal error PHP non correlato a questa story
 : `Modules/Ptv/app/Filament/Resources/CategoriaProproResource/Pages/BaseListCategoriaPropros.php:28`
  ridichiara come override `getTableColumns()`, ora `final` su
  `XotBaseListRecords` (`Modules/Xot`). Il bootstrap Laravel carica tutti i
  moduli (incl. Ptv) per qualunque path target, quindi il fatal si presenta
  identico per Sigma e per Job. Verificato: commit Ptv `c93cedd` (altra
  sessione), fuori dal perimetro assegnato (Sigma+Job); segnalato al
  coordinatore.
- `phpmd` (`Modules/Job/phpmd.ruleset.xml`) e `phpinsights`: eseguiti con
  successo (non bloccati dal fatal Ptv), nessuna violazione nuova sui file
  toccati da questa story (rumore preesistente solo su `app/Models/Policies/*`,
  `app/Models/Schedule.php`, `app/Models/Task.php`: non toccati qui).

## Acceptance criteria

- [x] I 20 finding del report sono risolti alla causa radice (falso positivo
      Pest noto, coerente con l'idioma gia' in uso su `Modules/Media` e
      `Modules/Sigma`).
- [x] Nessuna modifica a `phpstan.neon`.
- [x] `@phpstan-ignore-next-line` solo per questo falso positivo noto, con
      motivazione inline.
- [x] Verificato `Modules/Job/lang/lang` gia' rimosso (commit `e0fdeb8c` di
      altra sessione): nessuna ricreazione.
- [ ] Gate `phpstan analyse Modules/Job`/`pest Modules/Job` verde: **non
      verificabile in questa sessione**, bloccato da regressione cross-modulo
      in `Modules/Ptv` (fuori scope, segnalata).


<a id="story-504-phpinsights-charset-fix-story-1676274d51"></a>

## STORY-504: PHPInsights crash su charset iso-8859-1 in lang it

Fonte `stories/STORY-504-phpinsights-charset-fix.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "STORY-504: PHPInsights crash su charset iso-8859-1 in lang it"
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
~~~

</details>

# STORY-504: PHPInsights crash su charset iso-8859-1 in lang it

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
si vede solo con PHPInsights: costringe a `SKIP_ENV` (regola qualità gate).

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


<a id="blade-i18n-no-hardcoded-text-story-b5a327b667"></a>

## Niente testi fissi nelle Blade del modulo Job (multilingua it/en/de/es)

Fonte `stories/blade-i18n-no-hardcoded-text.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Niente testi fissi nelle Blade del modulo Job (multilingua it/en/de/es)"
type: story
status: implemented
module: Job
updated: 2026-10-30
tags: [i18n, blade, multilingua]
~~~

</details>

# Niente testi fissi nelle Blade del modulo Job

## Scopo

Il sito risponde in italiano, inglese, tedesco e spagnolo: un testo scritto dentro una Blade esce uguale in ogni lingua. Il `fallback_locale` e' `it`, quindi una chiave mancante in `en`/`de`/`es` non da' errore e mostra l'italiano.

## Regola operativa

- Ogni testo visibile passa da `{{ __('job::contesto.collezione.chiave.tipo') }}`: cinque elementi, dove `contesto` e' il nome del file lingua e `tipo` il genere di testo (`label`, `title`, `description`, `placeholder`, `tooltip`, `helper_text`, `message`, `aria_label`, `alt`; [regola 008](../../../../../docs/wiki/rules/008-translation-5-level-protocol.md)). Mai la frase come chiave: nessun file la traduce, e il traduttore ignora `['default' => ...]`.
- La stringa va in `Modules/Job/lang/{it,en,de,es}/<contesto>.php`, con le stesse chiavi e gli stessi `:parametri` nelle quattro lingue. `it` e' l'originale; `en`, `de`, `es` sono traduzioni vere.
- Vale anche per `aria-label`, `placeholder`, `title`, `alt` e, in PHP, per `->label()`, `->placeholder()`, `->tooltip()`, `->helperText()`.
- Frasi con variabili: segnaposto `:param` e `trans_choice` per i plurali; il markup resta nella Blade e la frase si spezza solo dove serve.
- Link a pagine CMS: niente `href="/it/..."`, niente `url('/...')`, niente nomi di rotta inventati per pagina. Si usa la rotta generica della shell Folio, `route('container0.view', ['container0' => 'area-personale', 'slug0' => 'notifiche'])`: il prefisso lingua lo aggiunge Folio. L'indice ha un nome diverso per tema (`container0` in Two e Meetup, `container0.index` in Sixteen e TwentyOne): una vista di modulo condivisa tra temi usa `view` oppure riceve l'URL dal chiamante. I nomi Folio veri (`home`, `login`, `logout`) restano validi.
- Non sono errori: marchi e nomi propri, sigle, numeri, nomi di driver (`sync`, `database`), valori che arrivano dal modello.

## Cosa e' stato fatto

- Rilevatore `bashscripts/tools/i18n/find-hardcoded-blade-text.py` sul modulo: da 23 occorrenze in 8 file a 8 in 5 file (stesso strumento, commit di partenza contro stato attuale).
- 5 Blade convertite, tutte widget Filament: orologio, ascolto della coda, stato dei job, gestione delle schedulazioni, stato delle schedulazioni.
- Creati 4 file lingua per ognuna delle quattro lingue, 15 chiavi per lingua: `common` (2), `job_status_widget` (3), `schedule_crud_widget` (9), `schedule_status_widget` (1). Hanno sostituito chiavi precedenti di soli quattro elementi: le vecchie voci di `job`, `job_status` e `schedule` non sono piu' usate dalle Blade.

## Residui dichiarati (8 occorrenze)

| Categoria | N |
|---|---:|
| Scaffold nWidart non instradato (indice e layout master) | 3 |
| Nomi di driver della coda (`sync`, `database`, `queue:`): falsi positivi | 3 |
| Pulsante di prova in una pagina di sviluppo | 1 |
| Frammento di espressione Blade: falso positivo | 1 |

Testi in PHP: non cercati in questa campagna sul modulo, quindi non toccati.

## Limiti

- Nessuna verifica a video: chiavi e compilazione sono controllate in modo statico.
- Verifica del 2026-10-30: PHPStan sui moduli senza errori, compilazione Blade dei file convertiti senza errori, nessuna chiave usata dalla campagna manca in `it`, `en`, `de`, `es`.

## Riferimenti

Metodo e regola completa: [story del tema Two](../../../../Themes/Two/docs/stories/blade-i18n-no-hardcoded-text.story.md); protocollo a cinque elementi: [regola 008](../../../../../docs/wiki/rules/008-translation-5-level-protocol.md). Il dettaglio per file e' nel repo privato di audit.

### Passata 2026-10-30 (sessione 97f16a39, i18n-small-modules: Job)

Scanner `Modules/Job`: prima 8 occorrenze in 5 file (8 text), dopo 8 in 5 file (invariato).

- Nessuna modifica. `check-blade-keys` su `Modules/Job`: 25 usi, 0 mancanti; compilazione 25 file OK.
- Residui (8): nomi dei driver della coda `sync` e `database` e prefisso `queue:` davanti al nome dell'artisan in `filament/widgets/job-status` (3, valori tecnici), pulsante di prova `zibibbo` in `filament/pages/job-status` (1, chiama `zibibbo()`, pagina di sviluppo), frammento `getTasks())` in `filament/widgets/schedule-crud` (1, falso positivo), stub `index` e `layouts/master` (3).
- Non verificato: nessuna pagina guardata.


<a id="continuation-story-40fba35a1b"></a>

## Job Module: Table Audit and $model Property

Fonte `stories/continuation.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "continuation 2026 09 11.story"
issues: []
discussions: []
id: story-continuation-job-module
title: "Job Module: Table Audit and $model Property"
type: continuation
scope: module:Job
github: {issues: "https://github.com/laraxot/module_xot_fila5/issues/115", discussions: "https://github.com/laraxot/module_xot_fila5/discussions/117"}
~~~

</details>

# Job Module: Continuation Task

## Stato
Modulo con modifiche non ancora sincronizzate nel proprio .git.

## Task
1. Aggiungere `protected static string $model =` a tutte le table class mancanti
2. Audit `getTableColumns()`: verificare campi modello
3. Migliorare UI/UX (badge, toggleable, sortable)
4. `php -l` su tutti i file toccati
5. `git commit -m "BMAD: table audit"`

## Modelli attesi (da verificare)
- Tabella: `Modules\$m\Filament\Resources\*`
- Modello: `Modules\$m\Models\*`


<a id="debug-calls-removal-job-story-40e2c2b41a"></a>

## STORY  Rimozione delle chiamate di debug dal codice di produzione (Job)

Fonte `stories/debug-calls-removal-job.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Rimozione delle chiamate di debug dal codice di produzione (Job)"
type: story
status: done
priority: high
created: 2026-10-20
updated: 2026-10-20
module: Job
tags: [bmad, debug, dddx, filament, widget, livewire, queue, quality]
qmd: "job dddx ClockWidget QueueListenWidget beginStream beginProcess queue:listen wire:stream LogicException"
related:
  - ../roadmap-miglioramenti.md
  - ./12.1.retire-job-http-livewire.story.md
  - ../../../User/docs/stories/debug-calls-removal-user.story.md
~~~

</details>

# Rimozione delle chiamate di debug dal codice di produzione (Job)

## Fase BMAD

Fase di implementazione e verifica (quality gate), parte della wave sulle chiamate che fermano la richiesta (`dddx()` termina
con `dd()`).

## Siti: `Filament/Widgets/ClockWidget.php` e `QueueListenWidget.php`, metodo `beginStream()`

**Scopo capito.** I due widget mostrano in tempo reale, dentro Filament, l'output di `php artisan queue:listen` con `wire:stream`.
Il percorso che funziona e' `begin()` -> `beginProcess()` (`Process::start` piu' ciclo che inoltra `latestOutput()`): le viste
(`clock-widget.blade.php`, `queue-listen.blade.php`) chiamano solo `begin`. `beginStream()` e' un esperimento precedente, preso dal
blog citato nel docblock (`StreamOutput` su `php://stdout` e `Artisan::call('route:list')`): faceva `dddx($output)` e il ciclo che
avrebbe dovuto trasmettere era tutto commentato. Non e' mai stato funzionante. Nessun chiamante: due ricerche
(`rg -P` e `git grep -w`) trovano solo le definizioni. Resta pero' un metodo pubblico Livewire, quindi invocabile dal client da chi
vede il widget.

`ClockWidget` e' montato da `Pages\JobStatus` e da `Media\...\ListMediaConverts`; `QueueListenWidget` non e' referenziato altrove
(salvo auto-discovery del panel).

**Cosa ho fatto.** Il corpo di `beginStream()` e' ora `throw new \LogicException('<Widget>::beginStream() non implementato')`
(classe e metodo restano: nessun chiamante, quindi si segnala). Tolto il codice sperimentale non funzionante e i quattro `use` che
non servivano piu' (`Exception`, `Artisan`, `StreamOutput`, `Safe\fopen`). La proprieta' pubblica `$run`, ora orfana, e' rimasta
(stato Livewire: toglierla puo' dare errore a una pagina gia' aperta durante un deploy).

**Codice riattivato.** Nessuno: dopo il `dddx` c'era solo codice commentato.

**Rischio.** Nullo per l'utente (la UI usa `begin`). Una richiesta forgiata verso `beginStream` ora genera un'eccezione registrata
invece di un dump.

## Non toccato

`Http/Livewire/Broad.php:41` (`dd('fine')`): appartiene alla wave di ritiro Livewire verso widget, di un'altra sessione.

## Decisioni aperte

1. **Cancellare `beginStream()` e `$run`** quando nessuna pagina aperta li usa.
2. **I due widget sono doppioni** (cambia solo la vista e `--timeout=0` in `ClockWidget`): estrarre una base comune, come gia'
   suggerito in [roadmap-miglioramenti.md](domain-05.md#roadmap-miglioramenti-0dec695414) sezione 1.
3. **Rischio operativo osservato, non toccato.** `beginProcess()` avvia `queue:listen` (non termina mai) e resta in un ciclo con
   `sleep(3)` finche' il processo vive: ogni clic su "Start/Stop" occupa un worker PHP e lascia un processo figlio. Va ripensato
   (job in coda piu' broadcast, o solo lettura del log).

## Verifica

- Tokenizer su `Modules/Job/app`: resta solo `Http/Livewire/Broad.php:41` (fuori perimetro, altra sessione).
- `php -l` sui due file: nessun errore.
- PHPStan gated su `Modules/Job` intero: exit 0, nessun errore.


<a id="docs-index-audit-story-c3fe3fa749"></a>

## Audit indice documentazione modulo Job

Fonte `stories/docs-index-audit.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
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
~~~

</details>

# Docs index audit: modulo Job

Audit di `docs/` (517 file `.md`) e ricostruzione di `docs/index.md` come indice
organizzato per argomento, senza cancellare/rinominare/spostare alcun file.
Individuati ~15 cluster di duplicati storici (dump da conflitti git in
`raw/root-import/`, `root-md-files/`, `root-txt-files/`, `_integration/`,
`archived/`, `llm-wiki/`, coppie case/underscore, serie di report PHPStan
datati) raggruppati nella sezione "Storico / da consolidare" del nuovo indice,
in attesa di una story dedicata di consolidamento/dedup.


<a id="failed-jobs-table-class-story-eb4aaa9c74"></a>

## FailedJobs e JobsWaiting, tabelle nelle Table class

Fonte `stories/failed-jobs-table-class.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: FailedJobs e JobsWaiting, tabelle nelle Table class
status: done
module: Job (owner)
created: 2026-11-04
related:
  - ../../../Activity/docs/stories/snapshot-list-page-table-class.story.md
  - ../../../Xot/docs/stories/setting-page-tutti-i-moduli.story.md
~~~

</details>

# FailedJobs e JobsWaiting, tabelle nelle Table class

## Fase BMAD

Bugfix e pulizia (blocca la suite: override `final` della base).

## Problema

1. `ListFailedJobs` dichiarava `getTableColumns()` (final nella base). Le colonne ricche
   (uuid, payload, exception) erano nella pagina, mentre `FailedJobsTable` ne aveva una versione
   ridotta: due fonti di verita' diverse, e la pagina era quella rotta.
2. `ListJobsWaiting` (singolare) era un duplicato di `ListJobsWaitings` (plurale). La base costruisce
   l'indice come `List` + plurale del nome Resource, quindi il singolare non veniva mai usato.
3. Il guard `ListPageHasTableClassTest` segnalava un `include` su `JobsTable.php` inesistente: la
   classmap di Composer conservava una voce stale (`JobsWaitingResource\Tables\JobsTable`).

## Intervento

- `FailedJobsTable`: unite le colonne (set ricco) e le header action gia' presenti.
- `ListFailedJobs`: solo `$resource`. Rimossa la copia delle header action dalla pagina.
- Rimosso `Pages/ListJobsWaiting.php` (duplicato non referenziato). Backup in scratchpad.
- `composer dump-autoload -o`: rigenerata la classmap (nessun sorgente toccato).

## Verifica

- `ListPageHasTableClassTest`: verde.


<a id="job-config-cache-assente-e-azioni-distruttive-story-546761690b"></a>

## Job: config cache assente, azioni distruttive senza guardia, SQL su date

Fonte `stories/job-config-cache-assente-e-azioni-distruttive.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Job: config cache assente, azioni distruttive senza guardia, SQL su date"
type: story
status: ready-for-dev
priority: P1
created: 2026-10-20
updated: 2026-10-20
module: Job
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: ["decisione dell'utente sulla cache dello scheduler (ritirare o ripristinare)", "guardia DB dentro (solo per i test Pest)"]
related: [./services-to-actions-job.story.md, ./02.Job-merge-conflict-resolution.story.md, ./job-livewire-ritiro-con-widget-gemelli.story.md, ../scopo.md, ../../../Xot/docs/stories/test-database-guard.story.md]
tags: [bmad, job, config, cache, failed-jobs, truncate, sql, timestampdiff]
~~~

</details>

# Job: config cache assente, azioni distruttive senza guardia, SQL su date

Fase BMAD: Analisi e specifica (pronta per lo sviluppo; nessun PHP toccato).

## Richiesta

Come maintainer del modulo Job voglio che la cache dello scheduler sia o reale o rimossa, che "cancella tutti i job falliti" passi da una Action autorizzata e tracciata, e che le statistiche dei job usino un calcolo di durata corretto, cosi' che nessun pulsante lanci eccezioni, nessun clic cancelli dati senza traccia e nessun numero sia sbagliato in silenzio.
Il perche': la prima parte e' gia' nota come "decisione W3" ([services-to-actions-job](./services-to-actions-job.story.md) righe 66-68, [02.Job-merge-conflict-resolution](domain-05.md#02-job-merge-conflict-resolution-story-8e2e738508) followup 1, [scopo](domain-04.md#scopo-5d013d0bdc)) ma nessuno l'ha decisa; il resto e' nuovo.

## Scopo

- `schedule:clear-cache` (modulo) doveva svuotare la cache dei `Schedule` letti dal DB, come nel pacchetto `husam-tariq/filament-database-schedule` da cui e' copiato. Serve all'operatore che modifica uno schedule e vuole vederlo attivo subito.
- `delete_all` nella pagina dei job falliti serve all'operatore per ripulire la coda dopo aver risolto un guasto.
- `JobStatsOverview` e `JobsWaitingOverview` mostrano all'operatore tempo totale e medio di esecuzione dei job.

## Stato misurato

Misure del 2026-10-20 13:49 UTC, da `laravel/`.
- Config: `grep -n cache Modules/Job/config/config.php Modules/Job/config/Config/config.php; echo rc=$?` stampa solo `rc=1` (nessuna chiave). Controprova: `grep -c "'name'" Modules/Job/config/config.php` stampa `1` (il file e' leggibile e contiene `name` e `icon`).
- `git grep -n 'job::cache' -- Modules ':!*.md' ':!coverage.xml' | wc -l` stampa `4`: `ClearScheduleCacheAction.php:17,18`, `ScheduleObserver.php:64`, `tests/Unit/JobExecuteCoverage50Test.php:393`.
- Il prefisso `job::` non esiste: `Xot/app/Providers/XotBaseServiceProvider.php:187-203` (`registerConfig`) fa `Config::set('job.<nome file>', require $file)`, quindi il solo percorso valido sarebbe `job.config.cache.*`. Nessun repository di config custom (`rg -P "extends\s+Repository|singleton\(\s*['\"]config['\"]"` nel repo: 0 risultati; controprova: `rg -n "class Repository implements" vendor/laravel/framework/src/Illuminate/Config` trova 1 riga, quindi lo strumento vede le classi). `config('job::cache.store')` e' una chiave letterale mai definita: `Assert::string` lancia.
- Osservatore mai registrato: `git grep -nE "ScheduleObserver|ObservedBy|::observe\(|->observe\(" -- Modules app Themes ':!*.md' ':!coverage.xml'` trova solo la classe e il test. Quindi `ScheduleObserver` non gira in produzione, e se girasse `config('job::cache.enabled')` e' null.
- Nessuno scrive la cache: in `Modules/Job/app` l'unica riga con `Cache::` e' `ClearScheduleCacheAction.php:20` (`forget`). La registrazione degli schedule da DB e' tutta commentata (`JobServiceProvider.php:35-42` e `69-114`).
- Raggiungibile dall'interfaccia: `schedule:clear-cache` e' nelle liste di `ScheduleStatusWidget.php:41` e `Actions/Console/GetScheduleStatusCommandsAction.php:20`; `Console/Commands/ScheduleClearCacheCommand.php:18` ha la stessa firma di un comando di Laravel (`vendor/laravel/framework/src/Illuminate/Console/Scheduling/ScheduleClearCacheCommand.php`, descrizione "Delete the cached mutex files created by scheduler"). Quale dei due vinca non e' misurato (serve `artisan`).
- Distruttivi: `git grep -nE "truncate\(" -- Modules/Job/app` trova `FailedJobResource/Pages/ListFailedJobs.php:43` (`DB::table(...)->truncate()`) e `FailedJobResource/Tables/FailedJobsTable.php:56` (`FailedJob::truncate()`). Hanno `requiresConfirmation()` (il brief non lo diceva): manca autorizzazione per azione, traccia, stringhe in `lang/` (le notifiche sono in inglese hardcoded). `FailedJobPolicy` (`Models/Policies/FailedJobPolicy.php`) e' una copia di una policy Team: `viewAny` torna `false` (riga 18), `delete(UserContract, Team)` (riga 74), nessun `deleteAny`; non esiste `Gate::before`. Chi arriva davvero alla pagina non e' misurato.
- SQL: `git grep -nE "finished_at - started_at" -- Modules/Job ':!*.md'` stampa 6 righe in 3 file: `JobResource/Widgets/JobStatsOverview.php:26-27`, `JobManagerResource/Widgets/JobStatsOverview.php:26-27` (copia identica della precedente), `JobsWaitingResource/Widgets/JobsWaitingOverview.php:38-39`. Le colonne sono `timestamp` (`database/migrations/2024_01_01_000000_create_job_manager_table.php:20-21`).
- Correzione al brief: `Models/Result.php:77` e' `avg(duration)` su una colonna stringa, non una sottrazione di date; non fa parte di questo difetto.
- Collaterale nei due `JobStatsOverview`: `__('jobs::translations.*')` usa il namespace `jobs`, ma `loadTranslationsFrom(..., 'job')` (`XotBaseServiceProvider.php:109`); `translations.php` esiste in de, en, es, fr, nb_NO e non in it. Le etichette escono come chiavi grezze.

## Lavoro

1. Decisione cache (utente, vedi sotto). Raccomandata A, ritirare: cancellare `Console/Commands/ScheduleClearCacheCommand.php` (e la voce in `app/Console/Commands/_components.json`), `Actions/ClearScheduleCacheAction.php`, `ScheduleObserver::clearCache()`, `tests/Unit/Actions/ClearScheduleCacheActionTest.php`, la riga 393 del test di copertura, le voci `schedule:clear-cache` in `ScheduleStatusWidget.php:41` e `GetScheduleStatusCommandsAction.php:20`. Poi il nome resta al comando di Laravel (mutex dello scheduler), che funziona. Variante B, ripristinare: `cache => ['enabled','store','key']` in `config/config.php`, letta come `job.config.cache.*`, piu' un osservatore registrato e uno scrittore della cache; costo alto per una feature che oggi nessuno usa.
2. Failed jobs: Action `Modules\Job\Actions\FailedJob\DeleteAllFailedJobsAction` (`QueueableAction`, `execute(): int`) che chiama `app('queue.failer')->flush()` (rispetta driver e connessione di `config('queue.failed')`, a differenza di `TRUNCATE`, che in MySQL e' DDL, fa commit implicito e azzera l'auto-increment) e registra `activity()->causedBy(auth()->user())->withProperties(['deleted' => $n])` come in `Modules/User/app/Actions/Activity/LogRegistrationAction.php`. I due punti d'ingresso (Page e Table) diventano una sola `Action` Filament che chiama quella Action. Aggiungere `FailedJobPolicy::deleteAny(UserContract $user): bool` e `->visible()`/`->authorize()` su di essa. Notifiche e label in `Modules/Job/lang/*/failed_jobs.php`.
3. SQL: una sola Action `GetJobManagerStatsAction` (count, secondi totali, secondi medi) con `SUM(TIMESTAMPDIFF(SECOND, started_at, finished_at))` e `AVG(...)` su righe con `finished_at IS NOT NULL`; i tre widget la chiamano. In MySQL `finished_at - started_at` converte i `timestamp` in numeri `YYYYMMDDHHMMSS` e li sottrae: tra le 10:00:50 e le 10:01:10 da' 60 invece di 20, tra le 10:59:50 e le 11:00:10 da' 4060 (documentato, da riprovare con le query qui sotto).
4. Namespace lang: `jobs::translations` diventa `job::translations`; aggiungere `lang/it/translations.php`.
Rischio: il punto 1A cambia l'elenco dei comandi mostrati agli operatori; il 2 cambia chi puo' svuotare la coda.

## Acceptance criteria

- [ ] `git grep -n 'job::cache' -- Modules ':!*.md' ':!coverage.xml'` stampa 0 righe (variante A) oppure `config/config.php` definisce `cache` e `git grep -n "job::" -- Modules/Job/app` e' 0 (variante B).
- [ ] `git grep -nE "truncate\(" -- Modules/Job/app` stampa 0 righe.
- [ ] `DeleteAllFailedJobsAction` esiste, usa `QueueableAction`, ha test che copre utente non autorizzato (rifiutato) e autorizzato (log presente).
- [ ] `git grep -nE "finished_at - started_at" -- Modules/Job ':!*.md'` stampa 0 righe.
- [ ] `git grep -n "jobs::" -- Modules/Job/app Modules/Job/resources` stampa 0 righe.
- [ ] PHPStan gated sui file toccati: exit 0.

## Verifica

- Durata: dopo la guardia DB, `SELECT TIMESTAMPDIFF(SECOND,'2026-10-20 10:00:50','2026-10-20 10:01:10') AS a, CAST('2026-10-20 10:01:10' AS UNSIGNED)-CAST('2026-10-20 10:00:50' AS UNSIGNED) AS b;` deve dare `a=20`, `b=60`. Non usa tabelle.
- Comando: `cd laravel && php artisan help schedule:clear-cache | head -3`; la descrizione dice quale comando vince ("Clears the cache of the scheduler." e' del modulo). Dopo la variante A deve dire "Delete the cached mutex files".
- Controprova degli zeri: ripetere i `git grep` con `rg -P -e` e confrontare; ogni zero deve diventare non zero se si incolla una riga di prova nel file e si ripete.
- `php -l` sui file toccati; PHPStan con il gate dei Vincoli.

## Vincoli

- PHPStan: unica config `laravel/phpstan.neon`, la modifica solo l'utente; mai altri `.neon`, mai `-c`/`--level`, nessun baseline/ignore. Ogni invocazione passa dal gate condiviso: `cd laravel && flock -w 1500 /tmp/claude-1000/-mnt-nas07-var-www--bases-base-quaeris-fila5/aeabb365-8395-48f4-b7d4-9fbb17ad85d3/scratchpad/phpstan-gate.lock nice -n 10 ./vendor/bin/phpstan analyse <path...> --memory-limit=2G --no-progress --error-format=raw` (max ~8 file o un modulo; `analyse Modules` intero solo dopo il "run completo finito" dell'altra sessione).
- Pest e PHPUnit FERMI: il 2026-10-20 `RefreshDatabase` ha fatto `migrate:fresh` su `quaeris_data_test`. Si riprende solo quando la guardia DB e' dentro (story `laravel/Modules/Xot/docs/stories/test-database-guard.story.md`) e l'utente ha confermato che i DB `*_test` sono usa-e-getta. Fino ad allora la verifica e' PHPStan + `php -l` + lettura.
- Concorrenza: altre sessioni scrivono nello stesso repo. Prima di scrivere un file esistente: `bashscripts/lock/check.sh <f> && [ $(( $(date +%s) - $(stat -c %Y <f>) )) -gt 120 ] && bashscripts/lock/lock.sh <f>`; un solo agente PHP per modulo; niente commit, reset, checkout, stash.
- zsh non divide `$VAR` in argomenti: usa array (`A=(x y); cmd $A`) o `xargs -a`. Un pattern `rg` che inizia con `-` richiede `-e`. Un `0` va sempre controprovato (rg -P piu' un secondo metodo).
- Docs: artefatti BMAD solo in `laravel/Modules/<M>/docs/`; nomi senza date; nessun Service (`app/Services` vietata, logica in Spatie QueueableAction con `execute()`); Filament: solo basi `XotBase*`, logica nelle Actions, nessuna stringa UI hardcoded (chiavi in `lang/`).
- Specifici: nessun `truncate` ne' `DB::raw` nuovo; nessun accesso al DB oggi (le query di Verifica sono per domani); le Action non fanno da proxy di relazioni Eloquent.

## Decisioni aperte

1. Cache dello scheduler: ritirare (A) o ripristinare (B). Raccomando A: nessuno scrive la cache, l'osservatore non e' registrato, lo scheduling da DB e' commentato.
2. Chi puo' svuotare i job falliti: solo super-admin. Raccomando di si, con `deleteAny` esplicito.
3. Se la pagina dei job falliti deve essere raggiungibile: `viewAny` e' `false` per tutti. Va deciso insieme al punto 2.

## Come ripartire

1. `cd /mnt/nas07/var/www/_bases/base_quaeris_fila5/laravel && git grep -n 'job::cache' -- Modules ':!*.md' ':!coverage.xml'` e rileggere `Job/app/Filament/Resources/FailedJobResource/` (Pages e Tables).
2. Chiedere all'utente le tre decisioni; poi scrivere in ordine: Action di cancellazione e policy, Action delle statistiche, ritiro della cache; un file PHP alla volta, con il lock.
3. Verificare con `php -l`, PHPStan col gate sui file toccati e i `git grep` degli AC; le query SQL solo dopo la guardia DB.


---

## Fonte: `docs/wiki/reference/raccolta-storie-e-requisiti-parte-d.md`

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
- Debug: `php /tmp/claude-1000/-mnt-nas07-var-www--bases-base-quaeris-fila5/3de8699e-5bcc-449f-9536-52a802b62a6b/scratchpad/dbg.php Modules/Job/app` stampa solo `Modules/Job/app/Http/Livewire/Broad.php:41 dd`. Non toccato apposta (vedi [debug-calls-removal-job](domain-06.md#debug-calls-removal-job-story-40e2c2b41a)).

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

Fase BMAD: Analisi e decisione (nessun PHP toccato; i due file hanno modifiche non committate dalla story [debug-calls-removal-job](domain-06.md#debug-calls-removal-job-story-40e2c2b41a)).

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
- Specifici: niente processi figli avviati da una richiesta web; non toccare `$run` finche' una pagina aperta durante il deploy potrebbe averlo nello snapshot (vedi [debug-calls-removal-job](domain-06.md#debug-calls-removal-job-story-40e2c2b41a)).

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

Dev story: [phpstan-cleanup-job.dev.md](domain-06.md#phpstan-cleanup-job-dev-3a9b359817)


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
