# domain-08

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-verifiche.md`

---
title: "Job · Verifiche"
type: reference
qmd: "Job Verifiche indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Job · Verifiche

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Code Quality Improvement Report: Job](#code-quality-improvement-report-60ee276c3c) · `code-quality-improvement-report.md`
- [code quality report](#code-quality-report-8a6fa1e0a7) · `code-quality-report.md`
- [Code redundancy audit: Job](#code-redundancy-audit-a490640bbe) · `code-redundancy-audit.md`
- [copilot redundancy audit](#copilot-redundancy-audit-62abfb03e3) · `copilot-redundancy-audit.md`
- [coverage](#coverage-24dc28a0db) · `coverage.md`
- [model factory seeder audit](#model-factory-seeder-audit-4aea3aa282) · `model-factory-seeder-audit.md`
- [no phpstan probe policy](#no-phpstan-probe-policy-27ab24eef6) · `no-phpstan-probe-policy.md`
- [phpstan](#phpstan-5f25bad4ca) · `phpstan.md`
- [ponytail audit over engineering](#ponytail-audit-over-engineering-3b0962b141) · `ponytail-audit-over-engineering.md`
- [Audit di qualita: modulo Job](#quality-audit-4f847766f7) · `quality-audit.md`
- [Quality Report: Job](#quality-report-3893cbc165) · `quality-report.md`
- [Quality Report: Job](#quality-report-e625377a2f) · `quality_report.md`
- [Job redundancy audit 2026-05-21](#redundancy-audit-job-e2df09a752) · `redundancy-audit-job.md`
- [Job redundancy audit 2026-05-21](#redundancy-audit-f3b78cc8fc) · `redundancy-audit.md`
- [rules testing no migrate fresh](#rules-testing-no-migrate-fresh-3afe183566) · `rules-testing-no-migrate-fresh.md`
- [schedule test conversion](#schedule-test-conversion-ce1e5b695d) · `schedule-test-conversion.md`
- [schedule test wrong schema](#schedule-test-wrong-schema-56e6a0e307) · `schedule-test-wrong-schema.md`
- [testing philosophy refactor](#testing-philosophy-refactor-47ea8f3b84) · `testing-philosophy-refactor.md`
- [testing](#testing-c7f6993de0) · `testing.md`
- [⚙️ Job Module - Code Quality Analysis Report](#code-quality-analysis-1a3cf30eb6) · `wiki/analysis/archive/code-quality-analysis-.md`
- [⚙️ Job Module - Code Quality Analysis Report](#code-quality-analysis-d2206dd610) · `wiki/analysis/archive/code-quality-analysis.md`
- [code quality analysis](#code-quality-analysis-ae6b4a2551) · `wiki/analysis/legacy/code-quality-analysis.md`
- [ponytail audit](#ponytail-audit-d481ec70c6) · `wiki/concepts/ponytail-audit.md`

<a id="code-quality-improvement-report-60ee276c3c"></a>

## Code Quality Improvement Report: Job

Fonte `code-quality-improvement-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Code Quality Improvement Report: Job"
type: report
tags: [code-quality, phpstan, pest, maintainability]
module: "Job"
created: 2026-07-17
updated: 2026-07-17
qmd: "code quality baseline PHPStan Pest strict types Laraxot Job"
story: STORY-001
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/46"
discussions:
  - "https://github.com/laraxot/base_techplanner_fila5/discussions/47"
related:
  - "../../../../docs/stories/STORY-001-code-quality-moduli-temi.md"
status: draft
~~~

</details>

# Code Quality Improvement Report: Job

> Baseline statica riproducibile per orientare il miglioramento. I conteggi sono segnali, non sostituiscono PHPStan, Pest o la review del flusso reale.

## Baseline

| Indicatore | Valore |
|---|---:|
| File PHP applicativi/database/route | 202 |
| File di test PHP | 33 |
| Rapporto test/file PHP | 16% |
| Candidati senza strict types | 202 |
| Marker TODO/FIXME/HACK/XXX | 3 |
| Estensioni Filament potenzialmente dirette | 0 |
| Controller da classificare FO/BO | 0 |
| Classi in app/Services o app/Support | 0 |
| Priorità iniziale | **media** |

Rilevazione del 17 luglio 2026 sul working tree locale; esclusi vendor e dipendenze esterne.

## Rischi e priorità

1. **Type safety:** verificare i candidati e introdurre strict types nei file toccati, con tipi concreti e senza nuovi mixed.
2. **Regressioni:** il rapporto file/test non misura copertura. Proteggere prima autorizzazioni, scritture DB, business rule e bug noti.
3. **Laraxot:** confrontare ogni estensione Filament segnalata con XotBase/LangBase. Classificare i controller: vietati nel front office.
4. **Debito:** ogni marker residuo deve avere owner, motivazione e criterio di rimozione.
5. **Boundary:** non aggiungere business logic in Service/Support; riusare Actions con QueueableAction.

## Piano

### P0: baseline affidabile

- Eseguire PHPStan L10 e Pest sul solo componente, senza modificare phpstan.neon per occultare errori.
- Classificare gli esiti come errore reale, dipendenza, test fragile o falso positivo documentato.
- Conservare comando ed esito ripetibile per ogni correzione.

### P1: rischio di regressione

- Aggiungere il test minimo che fallisce per ogni flusso critico scoperto.
- Correggere la causa nel punto condiviso dopo aver verificato tutti i caller.
- Sostituire estensioni Filament dirette con la base Laraxot omologa.

### P2: manutenibilità

- Eliminare codice morto, duplicati e wrapper senza valore prima di nuove astrazioni.
- Riportare business logic dispersa nelle Actions owner già esistenti.
- Separare metodi solo lungo responsabilità osservabili.

### P3: continuità

- Gate CI scoped: PHPStan L10, Pest, formattazione e audit architetturali già presenti.
- Aggiornare il report solo con metriche ripetibili e tracciamento pertinente.

## Modifiche effettive da fare

2. **resources/views/livewire/modal/schedule/create.blade.php:247:                    class="uk-input" placeholder="e.g. https://hooks.slack.com/TXXXXX/BXXXXX/XXXXXXXXXX">: debito eseguibile.** Verificare il caller e scegliere una sola uscita: implementare il comportamento con un test che fallisce prima della patch, oppure eliminare ramo e marker se non raggiungibili. Non lasciare il TODO come documentazione.
6. **app/Actions/ExecuteTaskAction.php:15.** Implementare davvero l’esecuzione del task o impedire che l’Action sia risolta; aggiungere test su successo, eccezione e stato finale. Uno stub callable è più rischioso dell’assenza della feature.


- [ ] PHPStan L10 scoped senza errori non giustificati.
- [ ] Pest scoped verde sui flussi critici.
- [ ] Nessuna nuova estensione Filament diretta o controller FO.
- [ ] Nessuna nuova business logic in Services/Support.
- [ ] File PHP modificati con strict types e tipi concreti.
- [ ] Debito residuo con owner e criterio di rimozione.

## Criteri di uscita

## Verifica

Dalla cartella laravel/:

    ./vendor/bin/phpstan analyse Modules/Job --memory-limit=-1
    ./vendor/bin/pest Modules/Job/tests

Limite deliberato: niente coverage, mutation score o metriche di complessità finché PHPStan, Pest e review mirata bastano a decidere.


<a id="code-quality-report-8a6fa1e0a7"></a>

## code quality report

Fonte `code-quality-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "code quality report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "code quality report"
issues: []
discussions: []
status: draft
~~~

</details>

# Code quality: modulo Job

Report locale (2026-07-17). Metodo: `phpstan analyse` livello max, `phpmd` (ruleset codesize+unusedcode), grep mirati (TODO/FIXME/@deprecated, dd()/dump(), facade in app/Actions, extends Filament diretto), rapporto file test/app.

## Numeri

- File in `app/`: 156
- File di test: 33: rapporto test/app: 21%
- File con TODO/FIXME/@deprecated: 1
- PHPStan: 0 errori (livello max, sweep repo-wide 2026-07-16/17)
- Violazioni PHPMD (codesize+unusedcode): 38
- File in `app/Actions/` che importano Facade Laravel direttamente (violazione pattern QueueableAction, vedi skill `queueable-action-trait`): 3

### File con Facade in Actions da convertire

- Modules/Job/app/Actions/ClearScheduleCacheAction.php
- Modules/Job/app/Actions/GetTaskCommandsAction.php
- Modules/Job/app/Actions/GetActiveSchedulesAction.php

### Complessità / dimensione classi da rivedere

- Modules/Job/app/Filament/Columns/ScheduleArguments.php:58                                         CyclomaticComplexity      The method formatArrayTags() has a Cyclomatic Complexity of 10. The configured cyclomatic complexity threshold is 10.
- Modules/Job/app/Filament/Tables/Columns/ScheduleArguments.php:56                                  CyclomaticComplexity      The method formatArrayTags() has a Cyclomatic Complexity of 10. The configured cyclomatic complexity threshold is 10.
- Modules/Job/app/Models/Schedule.php:182                                                           CyclomaticComplexity      The method getArguments() has a Cyclomatic Complexity of 13. The configured cyclomatic complexity threshold is 10.
- Modules/Job/app/Traits/FormatSeconds.php:13                                                       CyclomaticComplexity      The method formatSeconds() has a Cyclomatic Complexity of 11. The configured cyclomatic complexity threshold is 10.

## Stato architetturale

- Nessuna violazione `extends \Filament\...` diretto rilevata (regola XotBase rispettata).

## Azioni consigliate

- Convertire le 3 Action con Facade dirette al pattern QueueableAction (niente facade nella cartella Actions).
- Rifattorizzare i metodi/classi elencati sopra (complessità ciclomatica/NPath oltre soglia).

## Confronto con gli altri moduli (rapporto test/app)

| Modulo | app | test | % | facade-in-Actions |
|---|---|---|---|---|
| Activity | - | - | 127% | 5 |
| AI | - | - | 42% | 2 |
| Blog | - | - | 0% | 2 |
| Cms | - | - | 102% | 1 |
| Comment | - | - | 26% | 2 |
| Employee | - | - | 26% | 1 |
| Gdpr | - | - | 52% | 4 |
| Geo | - | - | 41% | 34 |
| Job | - | - | 21% | 3 |
| Lang | - | - | 30% | 3 |
| Media | - | - | 11% | 10 |
| Notify | - | - | 61% | 21 |
| Rating | - | - | 7% | 0 |
| Seo | - | - | 100% | 0 |
| TechPlanner | - | - | 2% | 0 |
| Tenant | - | - | 75% | 6 |
| UI | - | - | 34% | 4 |
| User | - | - | 23% | 4 |
| Xot | - | - | 28% | 57 |



## Come migliorare: modifiche effettive da fare

### 1. Rimuovere le Facade da `app/Actions/`

Regola del progetto (skill `queueable-action-trait`): nelle Action **niente Facade**, le dipendenze si iniettano nel costruttore: il container le risolve automaticamente quando l'Action viene chiamata con `app(XxxAction::class)->execute(...)`.

Facade usate in questo modulo e relativa dipendenza da iniettare al loro posto:

| Facade | Inietta invece |
|---|---|
| `Artisan::` | `Illuminate\Contracts\Console\Kernel` |
| `Cache::` | `Illuminate\Contracts\Cache\Repository` |

**Esempio concreto**: `Modules/Job/app/Actions/ClearScheduleCacheAction.php`:

```php
// PRIMA
use Illuminate\Support\Facades\Http;

class XxxAction
{
    use QueueableAction;

    public function execute(string $arg): mixed
    {
        $response = Http::get($url);
        // ...
    }
}

// DOPO
use Illuminate\Http\Client\Factory as HttpFactory;

class XxxAction
{
    use QueueableAction;

    public function __construct(private readonly HttpFactory $http)
    {
    }

    public function execute(string $arg): mixed
    {
        $response = $this->http->get($url);
        // ...
    }
}
```

Vantaggio pratico: l'Action diventa testabile senza `Http::fake()` globale: nei test Pest si passa un mock/fake del client via `app()->instance(HttpFactory::class, $fakeClient)` o via binding nel service provider di test.

File da convertire in questo modulo (elenco sopra in "Numeri"), uno alla volta, con `php -l` + PHPStan L max sul singolo file dopo ogni modifica.

### 2. Ridurre la complessità ciclomatica

Metodi/classi oltre soglia (10 per metodo, 50 per classe) in questo modulo:

- Modules/Job/app/Filament/Columns/ScheduleArguments.php:58                                         CyclomaticComplexity      The method formatArrayTags() has a Cyclomatic Complexity of 10. The configured cyclomatic complexity threshold is 10.
- Modules/Job/app/Filament/Tables/Columns/ScheduleArguments.php:56                                  CyclomaticComplexity      The method formatArrayTags() has a Cyclomatic Complexity of 10. The configured cyclomatic complexity threshold is 10.
- Modules/Job/app/Models/Schedule.php:182                                                           CyclomaticComplexity      The method getArguments() has a Cyclomatic Complexity of 13. The configured cyclomatic complexity threshold is 10.
- Modules/Job/app/Traits/FormatSeconds.php:13                                                       CyclomaticComplexity      The method formatSeconds() has a Cyclomatic Complexity of 11. The configured cyclomatic complexity threshold is 10.

Tecnica di refactoring consigliata: **estrarre ogni ramo condizionale in un metodo privato dedicato**, o sostituire lunghe catene if/elseif con una `match()` che delega a metodi/Action più piccoli. Esempio:

```php
// PRIMA: un metodo con 15+ rami
public function resolveType(string $type): string
{
    if ($type === "a") { /* ... */ }
    elseif ($type === "b") { /* ... */ }
    // ... altri 10+ rami
}

// DOPO: dispatch table, ogni ramo è un metodo testabile singolarmente
public function resolveType(string $type): string
{
    return match ($type) {
        "a" => $this->resolveA(),
        "b" => $this->resolveB(),
        default => throw new \InvalidArgumentException("Unknown type: {$type}"),
    };
}
```

Ogni `resolveX()` estratto scende sotto soglia 10 e diventa testabile in isolamento con un test Pest dedicato.


<a id="code-redundancy-audit-a490640bbe"></a>

## Code redundancy audit: Job

Fonte `code-redundancy-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "code redundancy audit"
issues: []
discussions: []
title: "Code redundancy audit: Job"
type: source
status: draft
tags: [code-audit, redundancy, dry, second-brain, module]
created: "2026-05-26"
updated: "2026-05-26"
owner: "Job"
issue: "https://github.com/provtv/base_ptv_fila5_mono/issues/150"
~~~

</details>

# Code redundancy audit: Job

## Scopo

Ridurre rumore, duplicazione e ambiguita' nel codice di questo module, senza perdere conoscenza storica.

## Metriche

| Voce | Valore |
|---|---:|
| File PHP analizzati | 289 |
| Rischio ridondanza | high |
| Basename duplicati locali | 12 |
| Hash normalizzati duplicati cross-owner | 3 |
| Class/trait/interface name ripetuti nel monorepo | 12 |
| File grandi >=350 righe | 1 |
| File PHP con marker Git | 0 |

## Evidenze

### Basename duplicati locali
- `Status.php` x3
- `ScheduleOptions.php` x2
- `ScheduleArguments.php` x2
- `ActionGroup.php` x2
- `JobStatsOverview.php` x2
- `item.blade.php` x2
- `schedule_manager.blade.php` x2
- `create.blade.php` x2
- `status.blade.php` x2
- `failed_import_row.php` x7
- `schedule.php` x7
- `jobs_waiting.php` x7

### File grandi
- `resources/views/livewire/modal/schedule/create.blade.php`: 372 righe

### Nomi classe ripetuti
- `RouteServiceProvider`
- `EventServiceProvider`
- `extends`
- `BaseModel`
- `Dashboard`
- `AdminPanelProvider`
- `BaseMorphPivot`
- `Event`
- `Status`
- `ScheduleOptions`
- `ScheduleArguments`
- `ActionGroup`

## Consigli

- Unificare codice uguale in classi base Xot, trait o action riusabili.
- Prima di estrarre astrazioni, verificare se la duplicazione rappresenta differenze di dominio reali.
- Spostare decisioni stabili nel wiki owner; lasciare nei docs solo puntatori DRY.

## Dubbi e perplessita

- Alcuni duplicati possono essere intenzionali per isolamento modulare.
- I file grandi non sono automaticamente sbagliati: sono priorita' di review, non condanne.
- Evitare refactor globali senza test o issue dedicata.

## Zen, politica, religione, filosofia

- Zen: togliere il superfluo prima di inventare architettura.
- Politica: ogni modulo deve custodire il proprio confine; la base comune non deve diventare dominio nascosto.
- Religione: DRY e KISS sono dogmi utili solo se servono lo scopo.
- Filosofia: il codice e' memoria operativa; la documentazione spiega perche' esiste.

## Second Brain 2026: note operative

- Markdown locale + Git restano la base piu' portabile: gli agenti leggono/scrivono file senza database esterni.
- AGENTS.md/SKILL.md devono restare manifest leggeri, con YAML/front matter e routing on-demand.
- I descrittori architetturali navigabili riducono i passi di localizzazione: ogni owner dovrebbe avere mappa scopo -> file chiave.
- AI utile = recupero mirato, non pre-caricamento: report atomici, QMD, issue e log.

## Prossimo passo

Aprire issue mirata per i primi 3 file grandi o per il duplicato cross-owner piu' evidente, poi validare con PHPStan/PHPMD/PHPInsights se si modifica codice.


<a id="copilot-redundancy-audit-62abfb03e3"></a>

## copilot redundancy audit

Fonte `copilot-redundancy-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "copilot redundancy audit"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "copilot redundancy audit"
issues: []
discussions: []
status: draft
~~~

</details>

Copilot Redundancy Audit: 2026-05-25

Sintesi
- Template e job-related docs ripetuti (job.txt, worker.txt, queue patterns).

Raccomandazioni
- Consolidare pratiche raccomandate per queue/jobs in un unico documento di riferimento e usare link canonical.
- Documentare convenzioni di naming per classi Job e per i file di configurazione.

Autore: Copilot CLI


<a id="coverage-24dc28a0db"></a>

## coverage

Fonte `coverage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "coverage"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "coverage"
issues: []
discussions: []
status: draft
~~~

</details>

# Code Coverage: Job

**Lines Coverage:** N/A (Failed to parse)
**Test Exit Code:** 2

## Output

```text
▕             }
    1119▕         }
    1120▕
    1121▕         try {
  ➜ 1122▕             $reflector = new ReflectionClass($concrete);
    1123▕         } catch (ReflectionException $e) {
    1124▕             throw new BindingResolutionException("Target class [$concrete] does not exist.", 0, $e);
    1125▕         }
    1126▕

      [2m+7 vendor frames [22m
  8   Modules/Job/tests/Feature/TaskFrequenciesIntegrationTest.php:204

  ──────────────────────────────────────────────────────────────────────────────────────
   FAILED  Modules\Job\tests\Feature\TaskFrequenciesIntegr…  BindingResolutionException
  Target class [config] does not exist.

  at vendor/laravel/framework/src/Illuminate/Container/Container.php:1122
    1118▕             }
    1119▕         }
    1120▕
    1121▕         try {
  ➜ 1122▕             $reflector = new ReflectionClass($concrete);
    1123▕         } catch (ReflectionException $e) {
    1124▕             throw new BindingResolutionException("Target class [$concrete] does not exist.", 0, $e);
    1125▕         }
    1126▕

      [2m+7 vendor frames [22m
  8   Modules/Job/tests/Feature/TaskFrequenciesIntegrationTest.php:211

  ──────────────────────────────────────────────────────────────────────────────────────
   FAILED  Modules\Job\tests\Feature\TaskFrequenciesIntegr…  BindingResolutionException
  Target class [config] does not exist.

  at vendor/laravel/framework/src/Illuminate/Container/Container.php:1122
    1118▕             }
    1119▕         }
    1120▕
    1121▕         try {
  ➜ 1122▕             $reflector = new ReflectionClass($concrete);
    1123▕         } catch (ReflectionException $e) {
    1124▕             throw new BindingResolutionException("Target class [$concrete] does not exist.", 0, $e);
    1125▕         }
    1126▕

      [2m+7 vendor frames [22m
  8   Modules/Job/tests/Feature/TaskFrequenciesIntegrationTest.php:229

  ──────────────────────────────────────────────────────────────────────────────────────
   FAILED  Modules\Job\tests\Unit\Models\BaseModelTest > b…  BindingResolutionException
  Unresolvable dependency resolving [Parameter #0 [ <required> string $storedEventRepository ]] in class Spatie\EventSourcing\StoredEvents\EventSubscriber

  at vendor/laravel/framework/src/Illuminate/Container/Container.php:1429
    1425▕     protected function unresolvablePrimitive(ReflectionParameter $parameter)
    1426▕     {
    1427▕         $message = "Unresolvable dependency resolving [$parameter] in class {$parameter->getDeclaringClass()->getName()}";
    1428▕
  ➜ 1429▕         throw new BindingResolutionException($message);
    1430▕     }
    1431▕
    1432▕     /**
    1433▕      * Register a new before resolving callback for all types.

      [2m+15 vendor frames [22m
  16  Modules/Job/app/Models/BaseModel.php:72
  17  Modules/Job/tests/Unit/Models/BaseModelTest.php:11


  Tests:    26 failed, 11 warnings, 38 skipped, 20 passed (47 assertions)
  Duration: 9.72s


```


<a id="model-factory-seeder-audit-4aea3aa282"></a>

## model factory seeder audit

Fonte `model-factory-seeder-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "model factory seeder audit"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "model factory seeder audit"
issues: []
discussions: []
module: theme
topic: model-factory-seeder-audit
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="no-phpstan-probe-policy-27ab24eef6"></a>

## no phpstan probe policy

Fonte `no-phpstan-probe-policy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "no phpstan probe policy"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "no phpstan probe policy"
issues: []
discussions: []
description: Divieto di creare cartelle o file probe per PHPStan in questo modulo.
status: draft
~~~

</details>

# No PHPStan probe files in Job

## Regola

Nel modulo `Job` non devono esistere:

- directory `app/Phpstan`
- file che finiscono per `PhpstanProbeModel.php`
- file che finiscono per `PhpstanTraitProbe.php` o nomi simili (probe fittizi)

## Perché

Questi file sono modelli o classi artificiali create solo per far passare PHPStan. Se un trait risulta non usato nel modulo, si aggiunge `@phpstan-ignore trait.unused` nel docblock del trait. Se un test deve esercitare un trait, si usa una classe anonima all'interno del test.

## Riferimento

Vedi anche:

- `@/var/www/_bases/base_ptvx_fila5/.windsurf/rules/no-phpstan-probe-models.md`
- `@/var/www/_bases/base_ptvx_fila5/laravel/Modules/Xot/docs/phpstan-modules-fix-log.md`


<a id="phpstan-5f25bad4ca"></a>

## phpstan

Fonte `phpstan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "phpstan"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan"
issues: []
discussions: []
status: draft
~~~

</details>

# PHPStan Level 10 Roadmap - Job Module

**Status**: ✅ Completato
**Errori Totali**: 1

## Errori Identificati

### Filament Pages

- [x] `app/Filament/Resources/ScheduleResource/Pages/EditSchedule.php:28` - `return.type` - Method `getformSchema()` should return `array<int, Component>` but returns `array`.

  - **Nota**: Il metodo dovrebbe probabilmente chiamarsi `getFormSchema()` (camelCase) e restituire `array<string, mixed>` secondo le regole Laraxot.

## Pattern di Correzione

- **return.type**: Rinominare il metodo in `getFormSchema` se necessario, aggiornare il return type hint in PHPDoc e assicurarsi che restituisca un array associativo con chiavi stringa.

## Prossimi Passi

- [x] Correggere `EditSchedule.php`
- [x] Verificare con PHPStan
- [x] Verifica PHPStan Level 10

## Verifica

- [x] `./vendor/bin/phpstan analyse Modules --level=10`


<a id="ponytail-audit-over-engineering-3b0962b141"></a>

## ponytail audit over engineering

Fonte `ponytail-audit-over-engineering.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ponytail audit over engineering"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ponytail audit over engineering"
issues: []
discussions: []
status: draft
~~~

</details>

# Ponytail audit: Job (over-engineering)

**Ultimo run:** 2026-06-30 (re-run #2)
**Modulo:** code, schedule, import/export job.
**Hub:** [../../../../docs/audit/ponytail-audit.md](../../../../../../docs/audit/ponytail-audit.md)
**Remediation:** [../../../../docs/project/ponytail-audit-remediation.md](../../../../../../docs/project/ponytail-audit-remediation.md)
**GitHub monorepo:** [Issue #221](https://github.com/laraxot/base_predict_fila5/issues/221) · [Discussion #222](https://github.com/laraxot/base_predict_fila5/discussions/222) · [Discussion #228](https://github.com/laraxot/base_predict_fila5/discussions/228)

## Findings

| # | Tag | Cosa | Path | Stato |
|---|-----|------|------|-------|
| J2 | `delete`→`.bak` | `Config.bak` se presente | `Config.bak/` | ✅ assente su disco |

## ⛔ Fuori perimetro audit (non tagliare)

| Area | Motivo |
|------|--------|
| `app/Models/Policies/*Policy.php` | Contratto Laravel/Filament: una policy per modello (`ExportPolicy`, `ImportPolicy`, …). Anche `class XPolicy extends JobBasePolicy {}` senza metodi è **valida**: la logica può stare in `JobBasePolicy::before()` o nei metodi ability del singolo file. **Mai delete.** |

Vedi [wiki/concepts/model-policy-laravel-contract.md](domain-01.md).

## Collegamenti

- [00-INDEX.md](./00-INDEX.md)
- [Xot audit](../../Xot/docs/ponytail-audit-over-engineering.md)
- [model-policy-laravel-contract.md](domain-01.md)
- [policy-restoration-incident.md](domain-01.md)


<a id="quality-audit-4f847766f7"></a>

## Audit di qualita: modulo Job

Fonte `quality-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
title: "Audit di qualita: modulo Job"
type: report
module: Job
updated: 2026-09-01
qmd: "audit qualita job phpstan phpmd phpinsights pest coverage soppressioni collisioni case"
status: draft
~~~

</details>

# Audit di qualita: modulo Job

Misurato il 1 settembre 2026 a tree fermo. Ogni numero viene da un comando
eseguito, non da una stima; i comandi sono in fondo, cosi la misura si puo
rifare e contestare.

## Stato misurato

| Metrica | Valore |
|---|---:|
| File PHP | 475 |
| Righe di codice | 29972 |
| File di test `*Test.php` | 43 |
| Casi di test | 347 |
| Casi di test per file PHP | 0.73 |
| `@phpstan-ignore` nel codice | 0 |
| Rilievi PHPMD su `app/` | 116 |
| PHPInsights: Code | 88.2 % |
| PHPInsights: Complexity | 100.0 % |
| PHPInsights: Architecture | 71.4 % |
| PHPInsights: Style | 90.1 % |
| File `.md` sotto `docs/` | 484 |
| `TODO`/`FIXME`/`HACK` | 1 |
| Test con casi che non girano (senza suffisso `Test.php`) | 0 |
| Collisioni di case nel codice | 2 |
| Collisioni di case nei docs | 13 |
| Marker di conflitto | 0 |
| File `.lock` committati | 0 |
| File `.code-workspace` | 1 |

PHPStan su tutto `Modules/` e a **0 errori, exit 0**, con `ignoreErrors` vuoto in
`phpstan.neon` e `reportUnmatchedIgnoredErrors: true`. Quello zero pero non copre le
soppressioni scritte nel codice come commenti `@phpstan-ignore`: quelle non passano
da `ignoreErrors` e non vengono contate da nessun gate.

## Cosa non va

### 2 collisioni di case nel codice

Due percorsi che differiscono solo per maiuscole convivono su Linux e si
fondono su macOS e Windows. Quando sono file di test, uno dei due non viene
nemmeno raccolto: due file con lo stesso basename generano la stessa classe.

Percorsi coinvolti:

- `.github/SECURITY.md`
- `.github/contributing.md`

### 13 collisioni di case nei docs

Coppie tipo `INDEX.md` e `index.md`. Sono documenti che divergono in silenzio:
nessun linter le segnala e chi legge non sa quale delle due e la buona.

## Coverage

La misura sta in [`coverage.md`](domain-08.md#coverage-24dc28a0db), che va aggiornato a ogni run e non
sostituito.

## Cosa questa misura non vede

- **Il database di test non risponde.** `10.100.200.53:3306` e irraggiungibile: i
  test che scrivono vengono saltati, non falliti. Un conteggio di test verdi qui
  dentro non dice quanti test hanno davvero girato.
- **PHPStan e a zero, ma le soppressioni inline non sono contate da nessun gate.**
  `reportUnmatchedIgnoredErrors` controlla `ignoreErrors` nel neon, non i commenti
  `@phpstan-ignore` sparsi nel codice.
- **PHPMD misurato su `app/`, non sulla root del modulo.** Puntandolo alla root,
  una singola classe anonima nei test fa abortire tutta l'analisi e stampare zero
  rilievi. Uno zero PHPMD sulla root non e una prova di pulizia.
- **I file sotto `tests/` senza suffisso `Test.php` non sono tutti test.** Una
  prima passata ne aveva contati 62 come "test che non girano": verificati uno a uno,
  47 sono stub, fake, helper e classi base che correttamente non hanno il suffisso.
  Il conteggio qui sopra riporta solo i file che contengono davvero casi di test.
- **PHPInsights `Complexity 100 %` su tutte e 22 le unita.** Un valore identico
  ovunque non sta discriminando niente: va trattato come non informativo finche
  non se ne capisce la configurazione.

## Come rifare la misura

```bash
cd laravel
php -d memory_limit=-1 ./vendor/bin/phpstan analyse Modules/Job
./tools/phpmd.sh Modules/Job/app          # non la root: aborta sulle classi anonime
./tools/phpinsights.sh Modules/Job
XDEBUG_MODE=coverage ./vendor/bin/pest Modules/Job/tests -c Modules/Job/phpunit.xml --coverage --min=0
grep -rc "@phpstan-ignore" --include=*.php Modules/Job | grep -v ":0$"
```

Prima di fidarsi di qualunque numero: verificare che nessun altro agente stia
scrivendo sul tree, altrimenti la misura e falsa e diversa a ogni run.

```bash
/usr/bin/find Modules -newermt '-70 seconds' -type f | wc -l   # deve dare 0
```

Audit complessivo e confronto fra tutte le unita: [`docs/quality-audit.md`](../../../../docs/quality-audit.md) nella root del progetto.


<a id="quality-report-3893cbc165"></a>

## Quality Report: Job

Fonte `quality-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Quality Report: Job"
type: report
tags: [quality, phpstan, pest, coverage]
module: Job
created: 2026-08-24
updated: 2026-08-24
qmd: "Job quality report phpstan pest coverage test ratio"
status: draft
~~~

</details>

# Quality Report: Job

Aggiornato: 2026-08-24. Rigenera con: `bashscripts/tools/quality-report.sh Job`

| Metrica | Valore |
|---|---|
| File PHP (app/) | 160 |
| LOC app/ | 8518 |
| File test | 45 |
| LOC test | 5023 |
| Test/App LOC ratio | 59.0% |
| PHPStan (level max) |  |

## Come misurare la coverage Pest

```bash
cd laravel
XDEBUG_MODE=coverage php -d memory_limit=2G ./vendor/bin/pest Modules/Job/tests \
  --coverage-text --colors=never
```

## Note

- PHPStan gira a level max su tutto `Modules/`: il valore sopra è quello del singolo modulo.
- Il coverage completo per tutti i moduli è costoso (~2 min/modulo con Xdebug): da eseguire selettivamente o via CI.


<a id="quality-report-e625377a2f"></a>

## Quality Report: Job

Fonte `quality_report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Quality Report: Job"
type: report
tags: [quality, phpstan, pest, coverage]
module: Job
created: 2026-08-24
updated: 2026-08-24
qmd: "Job quality report phpstan pest coverage test ratio"
status: superseded
superseded_by: quality-report.md
~~~

</details>

# Quality Report: Job

Aggiornato: 2026-08-24. Rigenera con: `bashscripts/tools/quality-report.sh Job`

| Metrica | Valore |
|---|---|
| File PHP (app/) | 160 |
| LOC app/ | 8518 |
| File test | 45 |
| LOC test | 5023 |
| Test/App LOC ratio | 59.0% |
| PHPStan (level max) |  |

## Come misurare la coverage Pest

```bash
cd laravel
XDEBUG_MODE=coverage php -d memory_limit=2G ./vendor/bin/pest Modules/Job/tests \
  --coverage-text --colors=never
```

## Note

- PHPStan gira a level max su tutto `Modules/`: il valore sopra è quello del singolo modulo.
- Il coverage completo per tutti i moduli è costoso (~2 min/modulo con Xdebug): da eseguire selettivamente o via CI.


<a id="redundancy-audit-job-e2df09a752"></a>

## Job redundancy audit 2026-05-21

Fonte `redundancy-audit-job.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-09-26
qmd: "redundancy audit 2026 05 21"
issues: []
discussions: []
title: "Job redundancy audit 2026-05-21"
type: audit
module: Job
tags: [redundancy, duplicate-code, docs]
created: 2026-05-21
related:
  - https://github.com/laraxot/base_fixcity_fila5/issues/89
status: superseded
superseded_by: redundancy-audit.md
~~~

</details>

# Job redundancy audit 2026-05-21

Static metrics: 956 files scanned, 6 case-only groups, 49 duplicate hash groups, 0 duplicate FQCN.

Findings:
- `Config/` and `config/` contain case-only duplicate config files.
- Docs include duplicate active/archive pages for Filament migration, schedules, optimization, PHPStan fixes, and integration notes.
- `artisan.md` exists at module root and under `docs/`.
- `.github` files have case-only duplicates.

Risk:
- Config case duplication can confuse package publishing and service provider loading.
- Documentation duplication makes operational job/schedule instructions unreliable.

Suggested cleanup order:
1. Confirm provider loads lowercase `config/`, then remove uppercase mirror in a dedicated issue.
2. Pick active schedule/optimization docs and collapse archive duplicates.
3. Keep root docs only if they are bootstrap pointers; otherwise move into `docs/`.

Evidence commands:
- Per-owner static scan for case-only paths, byte-identical files, and duplicate FQCN.
- GitHub tracker: issue #89.


<a id="redundancy-audit-f3b78cc8fc"></a>

## Job redundancy audit 2026-05-21

Fonte `redundancy-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-09-26
qmd: "redundancy audit"
issues: []
discussions: []
title: "Job redundancy audit 2026-05-21"
type: audit
module: Job
tags: [redundancy, duplicate-code, docs]
created: 2026-05-21
related:
  - https://github.com/laraxot/base_fixcity_fila5/issues/89
status: draft
~~~

</details>

# Job redundancy audit 2026-05-21

Static metrics: 956 files scanned, 6 case-only groups, 49 duplicate hash groups, 0 duplicate FQCN.

Findings:
- `Config/` and `config/` contain case-only duplicate config files.
- Docs include duplicate active/archive pages for Filament migration, schedules, optimization, PHPStan fixes, and integration notes.
- `artisan.md` exists at module root and under `docs/`.
- `.github` files have case-only duplicates.

Risk:
- Config case duplication can confuse package publishing and service provider loading.
- Documentation duplication makes operational job/schedule instructions unreliable.

Suggested cleanup order:
1. Confirm provider loads lowercase `config/`, then remove uppercase mirror in a dedicated issue.
2. Pick active schedule/optimization docs and collapse archive duplicates.
3. Keep root docs only if they are bootstrap pointers; otherwise move into `docs/`.

Evidence commands:
- Per-owner static scan for case-only paths, byte-identical files, and duplicate FQCN.
- GitHub tracker: issue #89.


<a id="rules-testing-no-migrate-fresh-3afe183566"></a>

## rules testing no migrate fresh

Fonte `rules-testing-no-migrate-fresh.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "rules testing no migrate fresh"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "rules testing no migrate fresh"
issues: []
discussions: []
module: theme
topic: rules-testing-no-migrate-fresh
canonical: ../../../Themes/docs/shared-components/rules-testing-no-migrate-fresh.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/rules-testing-no-migrate-fresh.md


<a id="schedule-test-conversion-ce1e5b695d"></a>

## schedule test conversion

Fonte `schedule-test-conversion.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "schedule test conversion"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "schedule test conversion"
issues: []
discussions: []
status: draft
~~~

</details>

# ScheduleBusinessLogicTest Conversion - PHPUnit to Pest

## Problem

File `tests/Feature/ScheduleBusinessLogicTest.php` was mixing Pest and PHPUnit syntax:

```php
// ✅ Pest syntax (correct)
it('can create schedule with basic information', function () { ... });

// ❌ PHPUnit syntax (WRONG!)
/** @test */
public function it_can_handle_schedule_cron_expressions(): void { ... }
```

**Error**: `ParseError: unexpected token "public"`

## Rule

From `docs/testing-rules.md`:
- **SEMPRE** usare Pest functional syntax (`test()`, `it()`)
- **MAI** usare PHPUnit class-based

## Conversion Pattern

### PHPUnit → Pest

```php
// BEFORE (PHPUnit)
/** @test */
public function it_can_do_something(): void
{
    $result = doSomething();
    $this->assertEquals('expected', $result);
    $this->assertCount(3, $items);
    $this->assertTrue($condition);
    $this->assertNotNull($value);
}

// AFTER (Pest)
it('can do something', function () {
    $result = doSomething();
    expect($result)->toBe('expected');
    expect($items)->toHaveCount(3);
    expect($condition)->toBeTrue();
    expect($value)->not->toBeNull();
});
```

### Assertion Mapping

| PHPUnit | Pest |
|---------|------|
| `$this->assertEquals($expected, $actual)` | `expect($actual)->toBe($expected)` |
| `$this->assertCount($count, $array)` | `expect($array)->toHaveCount($count)` |
| `$this->assertTrue($bool)` | `expect($bool)->toBeTrue()` |
| `$this->assertFalse($bool)` | `expect($bool)->toBeFalse()` |
| `$this->assertNotNull($value)` | `expect($value)->not->toBeNull()` |

## Tests Converted

1. ✅ `it('can create schedule with basic information')` - already Pest
2. ✅ `it('can manage schedule activation and deactivation')` - already Pest
3. ✅ `it('can handle schedule cron expressions')` - converted
4. ✅ `it('can manage schedule execution limits')` - converted
5. ✅ `it('can handle schedule priority management')` - converted
6. ✅ `it('can manage schedule timezone handling')` - converted
7. ✅ `it('can handle schedule status transitions')` - converted
8. ✅ `it('can manage schedule history and logging')` - converted
9. ✅ `it('can handle schedule retry logic')` - converted
10. ✅ `it('can handle schedule execution tracking')` - converted
11. ✅ `it('can handle schedule validation and constraints')` - converted
12. ✅ `it('can handle schedule batch operations')` - converted

Total: 12 tests, 10 converted from PHPUnit to Pest

---
**Date**: [DATE]
**Status**: Complete


<a id="schedule-test-wrong-schema-56e6a0e307"></a>

## schedule test wrong schema

Fonte `schedule-test-wrong-schema.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "schedule test wrong schema"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "schedule test wrong schema"
issues: []
discussions: []
status: draft
~~~

</details>

# ScheduleBusinessLogicTest - Wrong Database Schema

## Problem Discovery

The test `ScheduleBusinessLogicTest.php` was testing against a **COMPLETELY DIFFERENT** database schema than what exists in reality.

## The Reality (from Migration)

File: `database/migrations/2023_02_26_172600_create_schedule_table.php`

```php
$table->id();
$table->string('command');                          // ✅ EXISTS
$table->string('expression');                        // ✅ EXISTS (NOT cron_expression!)
$table->boolean('status')->default(true);            // ✅ EXISTS (boolean true/false)
$table->boolean('even_in_maintenance_mode');
$table->boolean('without_overlapping');
$table->boolean('on_one_server');
$table->boolean('run_in_background');
$table->string('webhook_before')->nullable();
$table->string('webhook_after')->nullable();
$table->string('email_output')->nullable();
$table->boolean('sendmail_error');
$table->boolean('sendmail_success');
$table->boolean('log_success');
$table->boolean('log_error');
$table->string('log_filename')->nullable();
$table->text('params')->nullable();
$table->text('options')->nullable();
$table->text('options_with_value')->nullable();
$table->string('environments')->nullable();
```

## What The Test Was Trying To Use

```php
$schedule = Schedule::create([
    'name' => '...',                    // ❌ DOESN'T EXIST!
    'description' => '...',             // ❌ DOESN'T EXIST!
    'cron_expression' => '0 2 * * *',   // ❌ WRONG NAME (should be 'expression')
    'timezone' => 'Europe/Rome',        // ❌ DOESN'T EXIST!
    'is_active' => 1,                   // ❌ DOESN'T EXIST! (there's 'status' boolean)
    'max_executions' => 1000,           // ❌ DOESN'T EXIST!
    'retry_attempts' => 3,              // ❌ DOESN'T EXIST!
    'retry_delay' => 300,               // ❌ DOESN'T EXIST!
    'priority' => 'medium',             // ❌ DOESN'T EXIST!
    'status' => 'active',               // ❌ WRONG TYPE! (boolean, not string)
]);
```

## Field Mapping Errors

| Test Uses | Reality | Status |
|-----------|---------|--------|
| `name` | - | ❌ DOESN'T EXIST |
| `description` | - | ❌ DOESN'T EXIST |
| `cron_expression` | `expression` | ❌ WRONG COLUMN NAME |
| `timezone` | - | ❌ DOESN'T EXIST |
| `is_active` | - | ❌ DOESN'T EXIST (use `status` boolean) |
| `priority` | - | ❌ DOESN'T EXIST |
| `max_executions` | - | ❌ DOESN'T EXIST |
| `retry_attempts` | - | ❌ DOESN'T EXIST |
| `retry_delay` | - | ❌ DOESN'T EXIST |
| `status` (string) | `status` (boolean) | ❌ WRONG TYPE |

## Root Cause

The test was written against a **hypothetical schema** that doesn't match the actual database structure. This is likely because:

1. Someone wrote tests without looking at the migration
2. Tests were copied from another project with different schema
3. Schema changed but tests weren't updated

## User's Rule

> "il sito funziona! percio' se un test dice che manca qualcosa e' il test che sbaglia"

The site works. The database works. The test is wrong.

## Solution

**Option 1: Delete the test** (RECOMMENDED)
- The test is testing a model that doesn't exist
- Keeping wrong tests is worse than having no tests

**Option 2: Skip the test**
- Mark with `skip()` and document why
- Come back when someone needs this functionality

**Option 3: Fix the test to use real schema**
- Rewrite completely using actual columns
- `expression` instead of `cron_expression`
- `status` as boolean instead of string enum
- Remove all non-existent fields

## Decision: DELETE

File `tests/Feature/ScheduleBusinessLogicTest.php` will be DELETED because:

1. Tests against non-existent schema
2. Would give false confidence
3. Maintaining wrong tests is technical debt
4. When/if these features are needed, write NEW tests against REAL schema

---
**Date**: [DATE]
**Status**: Test File Deleted
**Reason**: Complete schema mismatch - test was fiction, not reality


<a id="testing-philosophy-refactor-47ea8f3b84"></a>

## testing philosophy refactor

Fonte `testing-philosophy-refactor.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "testing philosophy refactor"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "testing philosophy refactor"
issues: []
discussions: []
status: draft
~~~

</details>

# Job Module Testing Refactor - The Journey to Zen

## The Problem (Before Refactor)

### Original TestCase.php: 192 Lines of Pain

The original `Modules/Job/tests/TestCase.php` was a masterclass in what NOT to do:

```php
// ❌ WRONG - 192 lines total

protected function configureTestConnections(): void
{
    // 30 lines of hardcoded SQLite config
    // Completely ignores .env.testing
}

protected function configureQueueSystem(): void
{
    // 16 lines of queue config
}

protected function runModuleMigrations(): void
{
    // 74 lines with manual Schema::create for:
    // - jobs table (15 lines)
    // - tasks table (20 lines)
    // - results table (15 lines)
    // WHY?! Migrations already exist!
}
```

### Why This Was Wrong

1. **Violates DRY**: Duplicates config from `.env.testing`
2. **Violates KISS**: Complex when simple would work
3. **Ignores User Intent**: `.env.testing` says MySQL, code uses SQLite
4. **Manual Table Creation**: Why Schema::create when migrations exist?
5. **Unmaintainable**: Every migration change requires TestCase update

## The Philosophy (After Deep Study)

### Key Discovery

The project has TWO philosophies in conflict:

**Philosophy A (Documentation Says)**:
- Use MySQL for testing (production parity)
- Avoid SQLite/MySQL dialect issues
- Documented in `Modules/Xot/docs/testing-strategy.md`

**Philosophy B (Code Does)**:
- Hardcode SQLite in-memory in every TestCase
- Override `.env.testing` completely
- Ignore what documentation says

**Result**: CONTRADICTION and 192-line TestCases trying to fix it.

### The Zen Solution

**Stop fighting. Respect `.env.testing`. Use migrations. Be minimal.**

```php
// ✅ CORRECT - <30 lines

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();

        // Respect .env.testing - it already knows what to do!

        // Only add job connection if missing
        if (!config('database.connections.job')) {
            $this->app['config']->set('database.connections.job', [
                'driver' => env('DB_CONNECTION', 'mysql'),
                'host' => env('DB_HOST', '127.0.0.1'),
                'database' => env('DB_DATABASE_JOB', env('DB_DATABASE')),
                'username' => env('DB_USERNAME'),
                'password' => env('DB_PASSWORD'),
            ]);
        }

        // Let migrations do their job!
        $this->artisan('migrate', ['--database' => 'job']);
    }
}
```

**From 192 lines to <30 lines.**

## The Refactor Plan

### Step 1: Update .env.testing

```ini
# Add Job module connection
DB_CONNECTION=mysql
DB_DATABASE=<nome progetto>_data_test

JOB_DB_CONNECTION=mysql
JOB_DB_HOST=127.0.0.1
JOB_DB_PORT=3306
JOB_DB_DATABASE=<nome progetto>_job_test
JOB_DB_USERNAME=marco
JOB_DB_PASSWORD=[segreto locale, non nel repo]
```

### Step 2: Update config/database.php

```php
'job' => [
    'driver' => env('JOB_DB_CONNECTION', env('DB_CONNECTION', 'mysql')),
    'host' => env('JOB_DB_HOST', env('DB_HOST', '127.0.0.1')),
    'port' => env('JOB_DB_PORT', env('DB_PORT', '3306')),
    'database' => env('JOB_DB_DATABASE', env('DB_DATABASE')),
    'username' => env('JOB_DB_USERNAME', env('DB_USERNAME')),
    'password' => env('JOB_DB_PASSWORD', env('DB_PASSWORD')),
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => '',
],
```

### Step 3: Simplify TestCase.php

**BEFORE (192 lines)**:
- configureTestConnections() - 30 lines
- configureQueueSystem() - 16 lines
- runModuleMigrations() - 74 lines
- Manual table creation - 50+ lines

**AFTER (<30 lines)**:
- Check if connection exists
- Set connection config from env()
- Run migrations
- Done!

### Step 4: Remove Manual Table Creation

**BEFORE**:
```php
// ❌ Manual table creation in TestCase
Schema::connection('job')->create('jobs', function (Blueprint $table) {
    $table->bigIncrements('id');
    // ... 15 lines
});
```

**AFTER**:
```php
// ✅ Use migrations that already exist!
$this->artisan('migrate', ['--database' => 'job']);
```

## Why This Approach Wins

### Technical Benefits

1. **Single Source of Truth**: `.env.testing` controls everything
2. **DRY**: No config duplication
3. **KISS**: Simple, minimal code
4. **Maintainable**: Migration changes don't require TestCase updates
5. **Flexible**: Change DB driver in `.env.testing`, not in code

### Philosophical Benefits

1. **Respects User Intent**: User configured MySQL → we use MySQL
2. **<nome progetto>able**: Developers expect `.env.testing` to work
3. **Honest**: Code matches documentation
4. **Robust**: Uses battle-tested migration system

### Business Benefits

1. **Less Code**: 192 lines → 30 lines = 162 lines less to maintain
2. **Faster Development**: No manual table creation
3. **Fewer Bugs**: Migrations are tested, manual Schema::create isn't
4. **Better Onboarding**: New devs understand `.env.testing`

## Comparison Table

| Aspect | BEFORE (192 lines) | AFTER (<30 lines) |
|--------|-------------------|-------------------|
| Lines of code | 192 | <30 |
| Config source | Hardcoded | .env.testing |
| Table creation | Manual Schema::create | Migrations |
| DB driver | Hardcoded SQLite | Configurable (MySQL/SQLite) |
| Maintainability | Low | High |
| DRY | Violated | Respected |
| KISS | Violated | Respected |
| Documentation match | No | Yes |

## Lessons Learned

### What NOT to Do

1. ❌ **Don't hardcode database config** - use `.env.testing`
2. ❌ **Don't create tables manually** - use migrations
3. ❌ **Don't write 192-line TestCases** - keep them minimal
4. ❌ **Don't ignore user configuration** - respect `.env.testing`
5. ❌ **Don't duplicate logic** - inherit from XotBase

### What TO Do

1. ✅ **Respect `.env.testing`** - it's the single source of truth
2. ✅ **Use migrations** - they exist for a reason
3. ✅ **Keep TestCases minimal** - inherit and extend only when needed
4. ✅ **Follow DRY + KISS** - always
5. ✅ **Document philosophy** - help future developers

## The Zen of Testing

```
Configuration lies in .env
Migrations create the tables
TestCase just coordinates

When you need MySQL, configure it
When you need SQLite, configure it
Code doesn't care - it just reads config

Simple is better than complex
Configurable is better than hardcoded
Migrations are better than manual Schema::create

Trust the configuration
Use the migrations
Keep it simple

This is the way.
```

## Next Steps

1. ✅ Document philosophy (this file)
2. ✅ Create unified testing philosophy (`Modules/Xot/docs/testing-philosophy-unified.md`)
3. ⏳ Refactor `Modules/Job/tests/TestCase.php`
4. ⏳ Update `.env.testing` with Job connection
5. ⏳ Verify with PHPStan
6. ⏳ Apply same pattern to other modules

## References

- `Modules/Xot/docs/testing-philosophy-unified.md` - The canonical testing philosophy
- `Modules/Xot/docs/testing-strategy.md` - Original MySQL-based strategy
- `Modules/Xot/docs/test-structure-philosophy.md` - Test structure rules
- `.env.testing` - Single source of truth for test configuration

---
**Date**: [DATE]
**Author**: Claude Sonnet 4.5
**Status**: Implementation Ready


<a id="testing-c7f6993de0"></a>

## testing

Fonte `testing.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "testing"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "testing"
issues: []
discussions: []
status: draft
~~~

</details>

# Testing Documentation

## Overview

This document provides testing guidelines and examples for the Job module in Laraxot.

## Test Structure

### Directory Structure

```
Modules/Job/tests/
├── Feature/
│   ├── (feature tests)
├── Unit/
│   └── (unit tests)
├── TestCase.php
└── Pest.php
```

### Test Files

- **TestCase.php** - Base test case with database configuration
- **Pest.php** - Pest configuration and extensions
- **Feature/** - Feature tests for Job functionality
- **Unit/** - Unit tests for Job components

## Testing Configuration

### TestCase Configuration

The Job TestCase extends the base testing configuration and provides:
- Database connection setup
- Module-specific configuration
- Test environment setup

### Database Configuration

Job module uses the following database connections:
- `job` - Main Job module connection
- `mysql` - Default connection
- All connections configured to use test database

## Testing Best Practices

### 1. Database Transactions

Use database transactions for test isolation:

```php
use Illuminate\Foundation\Testing\DatabaseTransactions;
```

### 2. Test Isolation

Each test should be independent:

```php
protected function tearDown(): void
{
    parent::tearDown();
    // Clean up test data
}
```

### 3. Module Configuration

Configure Job-specific settings:

```php
protected function setUp(): void
{
    parent::setUp();

    // Configure Job module
    config(['job.default_queue' => 'default']);
    config(['job.max_attempts' => 3]);
    config(['job.timeout' => 60]);
}
```

## Test Examples

### Basic Job Test

```php
test('job can be created', function () {
    $job = \Modules\Job\Models\Job::create([
        'title' => 'Test Job',
        'description' => 'Test job description',
        'queue' => 'default',
        'payload' => ['key' => 'value'],
        'attempts' => 0,
        'status' => 'pending',
    ]);

    expect($job)->toBeInstanceOf(\Modules\Job\Models\Job::class);
    expect($job->title)->toBe('Test Job');
});
```

### Configuration Test

```php
test('job configuration is loaded', function () {
    $jobConfig = config('job');

    expect($jobConfig['default_queue'])->toBe('default');
    expect($jobConfig['max_attempts'])->toBe(3);
    expect($jobConfig['timeout'])->toBe(60);
});
```

### Service Provider Test

```php
test('job service provider is registered', function () {
    $app = app();

    expect($app->bound(\Modules\Job\Providers\JobServiceProvider::class))->toBeTrue();
});
```

## Testing Commands

### Running Tests

```bash
# Run all Job module tests
./vendor/bin/pest Modules/Job/tests

# Run tests with coverage
./vendor/bin/pest Modules/Job/tests --coverage

# Run tests with verbose output
./vendor/bin/pest Modules/Job/tests --verbose
```

### Quality Checks

```bash
# Run PHPStan on Job module
./vendor/bin/phpstan analyze Modules/Job

# Run PHPMD on Job module
./vendor/bin/phpmd Modules/Job/src

# Run PHPInsights on Job module
./vendor/bin/phpinsights analyse Modules/Job
```

## Testing Issues and Solutions

### 1. Configuration Issues

**Problem**: Job configuration not loaded

**Solution**: Ensure proper configuration in TestCase:

```php
protected function setUp(): void
{
    parent::setUp();

    config(['job.default_queue' => 'default']);
    config(['job.max_attempts' => 3]);
    config(['job.timeout' => 60]);
}
```

### 2. Database Issues

**Problem**: Database connection issues

**Solution**: Configure database connections properly:

```php
protected function createApplication()
{
    $app = parent::createApplication();

    $app['config']->set([
'database.connections.job.database' => 'Quaeris_data_test',
    ]);

    return $app;
}
```

## Testing Goals

### Coverage Requirements

- Aim for 100% code coverage
- Test all public methods
- Test all edge cases
- Test all error scenarios

### Performance Requirements

- Tests should run in <200ms each
- Use database transactions for isolation
- Optimize database queries
- Minimize test data

### Quality Requirements

- All tests must pass PHPStan level 9+
- All tests must follow DRY, KISS, SOLID principles
- All tests must be maintainable
- All tests must be robust

## Testing Workflow

### 1. Setup Phase

1. Configure testing environment
2. Set up database connections
3. Install testing dependencies
4. Verify configuration

### 2. Development Phase

1. Write tests for new features
2. Update existing tests
3. Add regression tests
4. Maintain test coverage

### 3. Quality Assurance

1. Run tests
2. Run quality checks
3. Fix any issues
4. Update documentation

### 4. Deployment Phase

1. Ensure all tests pass
2. Verify coverage requirements
3. Update documentation
4. Commit changes

## Testing Documentation

### Module Documentation

- Update this file when adding new tests
- Document any special testing requirements
- Add examples for new test types
- Keep documentation current

### Root Documentation

- Update root documentation when module testing changes
- Add backlinks to this file
- Keep documentation consistent
- Update troubleshooting guides

## Testing Resources

### External Resources

- [Laravel 12.x Testing Documentation](https://laravel.com/docs/12.x/testing)
- [Pest Installation Guide](https://pestphp.com/docs/installation)
- [PHPStan Documentation](https://phpstan.org/user-guide/getting-started)

### Internal Resources

- [Testing Setup Guide](../../../docs/testing-setup.md)
- [Testing Best Practices](../../../docs/testing-best-practices.md)
- [Troubleshooting Guide](../../../../../../docs/troubleshooting.md)

## Testing Examples

### Model Tests

```php
test('job can be created', function () {
    $job = \Modules\Job\Models\Job::create([
        'title' => 'Test Job',
        'description' => 'Test job description',
        'queue' => 'default',
        'payload' => ['key' => 'value', 'data' => 'test'],
        'attempts' => 0,
        'status' => 'pending',
        'priority' => 1,
        'timeout' => 60,
    ]);

    expect($job)->toBeInstanceOf(\Modules\Job\Models\Job::class);
    expect($job->title)->toBe('Test Job');
    expect($job->description)->toBe('Test job description');
    expect($job->queue)->toBe('default');
    expect($job->payload)->toBe(['key' => 'value', 'data' => 'test']);
    expect($job->attempts)->toBe(0);
    expect($job->status)->toBe('pending');
    expect($job->priority)->toBe(1);
    expect($job->timeout)->toBe(60);
});
```

### Service Tests

```php
test('job service can dispatch job', function () {
    $service = new \Modules\Job\Services\JobService();

    $job = $service->dispatchJob([
        'title' => 'Test Job',
        'description' => 'Test job description',
        'queue' => 'default',
        'payload' => ['key' => 'value'],
    ]);

    expect($job)->toBeInstanceOf(\Modules\Job\Models\Job::class);
    expect($job->status)->toBe('pending');
});
```

### Queue Tests

```php
test('job can be processed', function () {
    $job = \Modules\Job\Models\Job::create([
        'title' => 'Test Job',
        'description' => 'Test job description',
        'queue' => 'default',
        'payload' => ['key' => 'value'],
        'status' => 'pending',
    ]);

    // Simulate job processing
    $job->status = 'completed';
    $job->save();

    expect($job->status)->toBe('completed');
});
```

### API Tests

```php
test('job api can create job', function () {
    $jobData = [
        'title' => 'Test Job',
        'description' => 'Test job description',
        'queue' => 'default',
        'payload' => ['key' => 'value'],
    ];

    $response = $this->post('/api/jobs', $jobData);
    $response->assertStatus(201);
    $response->assertJson([
        'title' => 'Test Job',
        'description' => 'Test job description',
        'queue' => 'default',
        'status' => 'pending',
    ]);
});
```

## Testing Checklist

### Before Writing Tests

- [ ] Understand the feature to test
- [ ] Review existing tests
- [ ] Plan test scenarios
- [ ] Prepare test data

### While Writing Tests

- [ ] Use descriptive test names
- [ ] Use proper assertions
- [ ] Clean up test data
- [ ] Document tests

### After Writing Tests

- [ ] Run tests
- [ ] Check coverage
- [ ] Run quality checks
- [ ] Update documentation

### Before Committing

- [ ] All tests pass
- [ ] Coverage requirements met
- [ ] Quality checks pass
- [ ] Documentation updated

## Testing Conclusion

Following these guidelines will ensure your Job module tests are:
- Fast and reliable
- Maintainable and scalable
- Comprehensive and thorough
- Consistent and robust

Remember: Good tests are the foundation of reliable software development.

---
*


<a id="code-quality-analysis-1a3cf30eb6"></a>

## ⚙️ Job Module - Code Quality Analysis Report

Fonte `wiki/analysis/archive/code-quality-analysis-.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "⚙️ Job Module - Code Quality Analysis Report"
module: "Job"
type: concept
tags: [code, quality, analysis]
created: 2026-07-14
updated: 2026-07-14
qmd: "code quality analysis "
related:
  - "./phpstan-fixes-archive-2.md"
status: draft
~~~

</details>

# ⚙️ Job Module - Code Quality Analysis Report

**Date**: 2025-11-11
**Tools Used**: PHPStan Level 10, PHPMD
**Status**: **CRITICAL** - Syntax errors preventing analysis

## Executive Summary

The Job module has **severe syntax errors** in policy files that prevent both PHPStan and PHPMD from running. These errors must be fixed immediately before any meaningful code quality analysis can be performed.

## Critical Issues Found

### 1. **Syntax Errors Blocking Analysis**
- **PHPStan**: 14 syntax errors in `FrequencyPolicy.php`
- **PHPMD**: Syntax error in `TaskCommentPolicy.php`
- Both tools unable to complete analysis due to parsing failures

### 2. **Known Issues from Partial PHPMD Analysis**
- **Static Access Violations**: Artisan facade, Webmozart assertions
- **Naming Convention Issues**: Non-camelCase variables, short variable names
- **Design Pattern Issues**: Boolean flags, if statement assignments

## Root Cause Analysis

### 1. **Policy File Corruption**
- Multiple `public` keywords in unexpected positions
- Malformed method declarations
- Possible git merge conflicts or file corruption

### 2. **Common Patterns in Partial Analysis**
```php
// ❌ Problematic patterns found
Static access to \Illuminate\Support\Facades\Artisan
Boolean flag arguments indicating SRP violations
If statement assignments (variable assignment in condition)
```

## Immediate Actions Required

### Critical Priority (Blocking)
1. **Fix Syntax Errors** in policy files:
   - `FrequencyPolicy.php`
   - `TaskCommentPolicy.php`
2. **Verify File Integrity** - Check for merge conflicts
3. **Run Basic Syntax Check** on all policy files

### High Priority (After Syntax Fixes)
1. **Address Static Access Violations**
2. **Fix Naming Convention Issues**
3. **Refactor Boolean Flags**
4. **Clean Up If Statement Assignments**

## Technical Debt Assessment

| Category | Severity | Effort Required | Priority |
|----------|----------|-----------------|----------|
| Syntax Errors | **CRITICAL** | Low | **Immediate** |
| Static Access | High | Medium | High |
| Naming Standards | Medium | Low | Medium |
| Design Patterns | Medium | Medium | Medium |

## Success Metrics

- **PHPStan**: Eliminate all syntax errors
- **PHPMD**: Complete analysis without parsing failures
- **Code Quality**: Address all identified violations
- **Maintainability**: Enable proper code analysis

## Next Steps

1. **Fix Critical Syntax Errors First** - Make policy files parseable
2. **Re-run Analysis Tools** - Get complete code quality assessment
3. **Address Identified Issues** - Based on complete analysis
4. **Update Documentation** - Document the fixes and improvements

## Warning

**⚠️ This module cannot be properly analyzed until syntax errors are fixed.**
The current analysis is incomplete and only shows partial results from PHPMD before it encountered parsing errors.

---

**Report Generated**: 2025-11-11
**Next Review**: After fixing syntax errors
**Target Completion**: 2025-11-15


<a id="code-quality-analysis-d2206dd610"></a>

## ⚙️ Job Module - Code Quality Analysis Report

Fonte `wiki/analysis/archive/code-quality-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "⚙️ Job Module - Code Quality Analysis Report"
module: "Job"
type: concept
tags: [code, quality, analysis]
created: 2026-07-14
updated: 2026-07-14
qmd: "code quality analysis"
related:
  - "./phpstan-fixes-archive-2.md"
status: draft
~~~

</details>

# ⚙️ Job Module - Code Quality Analysis Report

**Date**: 2025-11-11
**Tools Used**: PHPStan Level 10, PHPMD
**Status**: **CRITICAL** - Syntax errors preventing analysis

## Executive Summary

The Job module has **severe syntax errors** in policy files that prevent both PHPStan and PHPMD from running. These errors must be fixed immediately before any meaningful code quality analysis can be performed.

## Critical Issues Found

### 1. **Syntax Errors Blocking Analysis**
- **PHPStan**: 14 syntax errors in `FrequencyPolicy.php`
- **PHPMD**: Syntax error in `TaskCommentPolicy.php`
- Both tools unable to complete analysis due to parsing failures

### 2. **Known Issues from Partial PHPMD Analysis**
- **Static Access Violations**: Artisan facade, Webmozart assertions
- **Naming Convention Issues**: Non-camelCase variables, short variable names
- **Design Pattern Issues**: Boolean flags, if statement assignments

## Root Cause Analysis

### 1. **Policy File Corruption**
- Multiple `public` keywords in unexpected positions
- Malformed method declarations
- Possible git merge conflicts or file corruption

### 2. **Common Patterns in Partial Analysis**
```php
// ❌ Problematic patterns found
Static access to \Illuminate\Support\Facades\Artisan
Boolean flag arguments indicating SRP violations
If statement assignments (variable assignment in condition)
```

## Immediate Actions Required

### Critical Priority (Blocking)
1. **Fix Syntax Errors** in policy files:
   - `FrequencyPolicy.php`
   - `TaskCommentPolicy.php`
2. **Verify File Integrity** - Check for merge conflicts
3. **Run Basic Syntax Check** on all policy files

### High Priority (After Syntax Fixes)
1. **Address Static Access Violations**
2. **Fix Naming Convention Issues**
3. **Refactor Boolean Flags**
4. **Clean Up If Statement Assignments**

## Technical Debt Assessment

| Category | Severity | Effort Required | Priority |
|----------|----------|-----------------|----------|
| Syntax Errors | **CRITICAL** | Low | **Immediate** |
| Static Access | High | Medium | High |
| Naming Standards | Medium | Low | Medium |
| Design Patterns | Medium | Medium | Medium |

## Success Metrics

- **PHPStan**: Eliminate all syntax errors
- **PHPMD**: Complete analysis without parsing failures
- **Code Quality**: Address all identified violations
- **Maintainability**: Enable proper code analysis

## Next Steps

1. **Fix Critical Syntax Errors First** - Make policy files parseable
2. **Re-run Analysis Tools** - Get complete code quality assessment
3. **Address Identified Issues** - Based on complete analysis
4. **Update Documentation** - Document the fixes and improvements

## Warning

**⚠️ This module cannot be properly analyzed until syntax errors are fixed.**
The current analysis is incomplete and only shows partial results from PHPMD before it encountered parsing errors.

---

**Report Generated**: 2025-11-11
**Target Completion**: 2025-11-15


<a id="code-quality-analysis-ae6b4a2551"></a>

## code quality analysis

Fonte `wiki/analysis/legacy/code-quality-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "code quality analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "code quality analysis"
issues: []
discussions: []
status: superseded
superseded_by: ../../../analysis/legacy/code-quality-analysis.md
~~~

</details>

# ⚙️ Job Module - Code Quality Analysis Report

**Date**: 2025-11-11
**Tools Used**: PHPStan Level 10, PHPMD
**Status**: **CRITICAL** - Syntax errors preventing analysis

## Executive Summary

The Job module has **severe syntax errors** in policy files that prevent both PHPStan and PHPMD from running. These errors must be fixed immediately before any meaningful code quality analysis can be performed.

## Critical Issues Found

### 1. **Syntax Errors Blocking Analysis**
- **PHPStan**: 14 syntax errors in `FrequencyPolicy.php`
- **PHPMD**: Syntax error in `TaskCommentPolicy.php`
- Both tools unable to complete analysis due to parsing failures

### 2. **Known Issues from Partial PHPMD Analysis**
- **Static Access Violations**: Artisan facade, Webmozart assertions
- **Naming Convention Issues**: Non-camelCase variables, short variable names
- **Design Pattern Issues**: Boolean flags, if statement assignments

## Root Cause Analysis

### 1. **Policy File Corruption**
- Multiple `public` keywords in unexpected positions
- Malformed method declarations
- Possible git merge conflicts or file corruption

### 2. **Common Patterns in Partial Analysis**
```php
// ❌ Problematic patterns found
Static access to \Illuminate\Support\Facades\Artisan
Boolean flag arguments indicating SRP violations
If statement assignments (variable assignment in condition)
```

## Immediate Actions Required

### Critical Priority (Blocking)
1. **Fix Syntax Errors** in policy files:
   - `FrequencyPolicy.php`
   - `TaskCommentPolicy.php`
2. **Verify File Integrity** - Check for merge conflicts
3. **Run Basic Syntax Check** on all policy files

### High Priority (After Syntax Fixes)
1. **Address Static Access Violations**
2. **Fix Naming Convention Issues**
3. **Refactor Boolean Flags**
4. **Clean Up If Statement Assignments**

## Technical Debt Assessment

| Category | Severity | Effort Required | Priority |
|----------|----------|-----------------|----------|
| Syntax Errors | **CRITICAL** | Low | **Immediate** |
| Static Access | High | Medium | High |
| Naming Standards | Medium | Low | Medium |
| Design Patterns | Medium | Medium | Medium |

## Success Metrics

- **PHPStan**: Eliminate all syntax errors
- **PHPMD**: Complete analysis without parsing failures
- **Code Quality**: Address all identified violations
- **Maintainability**: Enable proper code analysis

## Next Steps

1. **Fix Critical Syntax Errors First** - Make policy files parseable
2. **Re-run Analysis Tools** - Get complete code quality assessment
3. **Address Identified Issues** - Based on complete analysis
4. **Update Documentation** - Document the fixes and improvements

## Warning

**⚠️ This module cannot be properly analyzed until syntax errors are fixed.**
The current analysis is incomplete and only shows partial results from PHPMD before it encountered parsing errors.

---
**Report Generated**: 2025-11-11
**Target Completion**: 2025-11-15


<a id="ponytail-audit-d481ec70c6"></a>

## ponytail audit

Fonte `wiki/concepts/ponytail-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ponytail audit"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ponytail audit"
issues: []
discussions: []
status: draft
~~~

</details>

# Ponytail audit: Job

**Delta modulo only here.** Ranked list, gate e remediation globale negli hub progetto.

- [Hub audit](../../../../../../docs/audit/ponytail-audit.md)
- [Remediation](../../../../../../docs/project/ponytail-audit-remediation.md)
- [Findings Job](domain-08.md#ponytail-audit-over-engineering-3b0962b141)

Aggiornare solo finding e stato specifici di questo modulo.


---

## Fonte: `docs/wiki/resource-table-columns.md`

---
title: "resource table columns"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "resource table columns"
issues: []
discussions: []
---

# Resource table columns

## BMAD story and evidence

As an administrator I need identifiable records and operational state without oversized technical columns. Acceptance: string-keyed `array<string, Column>`, fields backed by models and migrations (or Sushi schemas), sortable dates, optional technical details.

Imports/exports use file_name and row counts; waiting jobs use queue and attempts; failed imports expose validation_error; schedules expose command/expression/status. Jobs available_at and reserved_at are UNIX integer timestamps.

Sources: `app/Models`, `database/migrations`, existing resource `Pages/List*.php` and `Tables/*Table.php`. QMD query attempted before editing: unavailable because better-sqlite3 ABI 127 differs from Node ABI 147; direct source inspection used.


---

## Fonte: `docs/wiki/rules/index.md`

---
title: "Job Module - rules Index"
type: rule
qmd: "rules"
---
# Job Module - rules Index

## Purpose
Index for Job module rules.

## On-Demand Loading

```bash
qmd search "Job rules" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-05-11*

- [context-overflow-prevention](../../../../../docs/wiki/rules/context-overflow-prevention.md) — prevenzione 262K token overflow; file vietati; tool output compression


---

## Fonte: `docs/wiki/schema.md`

---
type: note
updated: 2026-09-26
qmd: "schema"
issues: []
discussions: []
title: Wiki Schema
description: Schema e convenzioni per la manutenzione della wiki
tags:
  - schema
  - conventions
  - llm-instructions
created: 2026-04-15
---

# Wiki Schema - Job

Istruzioni per l'LLM su come mantenere questa wiki.

## Struttura

```
docs/
├── wiki/
│   ├── index.md           # Catalogo
│   ├── log.md             # Registro
│   ├── schema.md          # Questo file
│   ├── concepts/          # Pattern, architettura
│   ├── entities/          # Modelli, azioni
│   ├── sources/           # Doc esterna
│   └── comparisons/       # Tabelle comparative
└── raw/                   # Sorgenti immutable
```

## Convenzioni

- File: kebab-case (es. `entity-user.md`)
- Frontmatter: title, description, tags, created
- Cross-ref: `[Link](../concepts/name.md)`
- NON modificare mai `docs/raw/`


---

## Fonte: `docs/wiki/topics/00-index.md`

---
title: "Topic 00-index"
type: digest
status: active
qmd: "digest ceiling 100 00-index"
---

# Topic 00-index

Sintesi automatica di 4 documenti (chiave `00-index`).

## 📚 **Indice Documentazione Modulo Job**

_Fonte: `00-index.md`_

# 📚 **Indice Documentazione Modulo Job**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.3.0

## 🎯 **Lettura Essenziale**
1. [README.md](./README.md) - Panoramica completa, Multi-Queue e Scheduling.
2. [roadmap.md](./roadmap.md) - Visione evolutiva e obiettivi 2026.
3. [philosophy.md](./philosophy.md) - La gestione "Zen" dei flussi asincroni.

## 🏗️ **Core Logic & Services**
- ⚡ **[Queue Management](./queueable-action.md)** - Guida alla gestione delle code e dei worker.
- 🕒 **[Scheduling System](domain-08.md)** - Configurazione di cron job e task pianificati.
- 🧬 **[Batch Processing](./analysis.md)** - Elaborazione massiva di job concatenati.

## 📊 **Monitoring & Reports**
- 📈 **[Job Monitor UI](./filament.md)** - Dashboard di monitoraggio in Filament.
- 📄 **[PDF Reports](./job-reports.md)** - Generazione di log e statistiche in PDF (HTML2PDF).
- 🔗 **[Soketi & Socket.io](./soketi.md)** - Real-time monitoring tramite websocket.

## 🧪 **Qualità e Sviluppo**
- ✅ **[PHPStan Level 10](./phpstan-level-10-compliance.md)** - Conformità e fix specifici.
- 🔬 **[Testing Strategy](./testing.md)** - Approccio Pest per i flussi di coda.
- 🧹 **[PHPMD & Complexity](./cyclomatic-complexity-report.md)** - Analisi della pulizia del codice.

## 📦 **Pacchetti Composer**
- [Riferimento](../../../../docs/composer-packages-reference.md) | [Inventario 312 pacchetti](../../../../docs/architecture/composer-packages-full-inventory.md) - Nessuna dipendenza diretta; usa Xot, spipu/html2pd

## Indice BMAD — Job

_Fonte: `bmad/00-index.md`_

# Indice BMAD — Job

- [Purpose](domain-08.md)
- [Audit](./audit.md)
- [Audit dettagliato](./audits/job-audit.md)
- [Architettura](./architecture.md)
- [Decision log](./decision-log.md)
- [Epics](./epics.md)
- [Brainstorming](./brainstorming.md)
- [Piano di miglioramento](./piano-miglioramento.md)
- [ECC audit](domain-01.md)
- [Story audit modulo](product-stories-01.md)
- [ECC](../ecc/00-index.md)
- [Purpose root](../purpose.md)

## Job Module - Roadmap

_Fonte: `roadmap/00-index.md`_

# Job Module - Roadmap

> Infrastruttura robusta per code e processi in background.

## Indice

- [Visione](vision.md)
- [Fasi di sviluppo](phases.md)
- [Checklist qualità](quality.md)
- [Current State](01-current-state.md)
- [Goals](02-goals.md)
- [Workstreams](03-workstreams.md)
- [Milestones](04-milestones.md)
- [Risks](05-risks.md)

## Metriche rapide

| Metrica | Valore |
|---------|--------|
| PHPStan Level 10 | ✅ |
| Test coverage | Target > 85% |
| Affidabilità job | Target > 99.9% |

## Collegamenti

- [00-index modulo](../00-index.md)

## 📚 **Indice Documentazione Modulo Job**

_Fonte: `wiki/00-index.md`_

# 📚 **Indice Documentazione Modulo Job**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.3.0

## 🎯 **Lettura Essenziale**
1. [README.md](README.md) - Panoramica completa, Multi-Queue e Scheduling.
2. [roadmap.md](./roadmap.md) - Visione evolutiva e obiettivi 2026.
3. [philosophy.md](./philosophy.md) - La gestione "Zen" dei flussi asincroni.

## 🏗️ **Core Logic & Services**
- ⚡ **[Queue Management](./queueable-action.md)** - Guida alla gestione delle code e dei worker.
- 🕒 **[Scheduling System](domain-08.md)** - Configurazione di cron job e task pianificati.
- 🧬 **[Batch Processing](./analysis.md)** - Elaborazione massiva di job concatenati.

## 📊 **Monitoring & Reports**
- 📈 **[Job Monitor UI](./filament.md)** - Dashboard di monitoraggio in Filament.
- 📄 **[PDF Reports](./job-reports.md)** - Generazione di log e statistiche in PDF (HTML2PDF).
- 🔗 **[Soketi & Socket.io](./soketi.md)** - Real-time monitoring tramite websocket.

## 🧪 **Qualità e Sviluppo**
- ✅ **[PHPStan Level 10](./phpstan-level-10-compliance.md)** - Conformità e fix specifici.
- 🔬 **[Testing Strategy](./testing.md)** - Approccio Pest per i flussi di coda.
- 🧹 **[PHPMD & Complexity](./cyclomatic-complexity-report.md)** - Analisi della pulizia del codice.

## 📦 **Pacchetti Composer**
- [Riferimento composer packages](../../../../bashscripts/ai/wiki/memories/composer-packages-reference.md) - Nessuna dipendenza diretta; usa Xot, spipu/html2pdf (via Xot)

## 🔗 **Moduli Correlati**
- [Xot](../../xot


---

## Fonte: `docs/wiki/topics/code-quality.md`

---
title: "Topic code-quality"
type: digest
status: active
qmd: "digest ceiling 100 code-quality"
---

# Topic code-quality

Sintesi automatica di 8 documenti (chiave `code-quality`).

## ⚙️ Job Module - Code Quality Analysis Report

_Fonte: `analysis/archive/code-quality-analysis.md`_

# ⚙️ Job Module - Code Quality Analysis Report

**Date**: 2025-11-11
**Tools Used**: PHPStan Level 10, PHPMD
**Status**: **CRITICAL** - Syntax errors preventing analysis

## Executive Summary

The Job module has **severe syntax errors** in policy files that prevent both PHPStan and PHPMD from running. These errors must be fixed immediately before any meaningful code quality analysis can be performed.

## Critical Issues Found

### 1. **Syntax Errors Blocking Analysis**
- **PHPStan**: 14 syntax errors in `FrequencyPolicy.php`
- **PHPMD**: Syntax error in `TaskCommentPolicy.php`
- Both tools unable to complete analysis due to parsing failures

### 2. **Known Issues from Partial PHPMD Analysis**
- **Static Access Violations**: Artisan facade, Webmozart assertions
- **Naming Convention Issues**: Non-camelCase variables, short variable names
- **Design Pattern Issues**: Boolean flags, if statement assignments

## Root Cause Analysis

### 1. **Policy File Corruption**
- Multiple `public` keywords in unexpected positions
- Malformed method declarations
- Possible git merge conflicts or file corruption

### 2. **Common Patterns in Partial Analysis**

## ⚙️ Job Module - Code Quality Analysis Report

_Fonte: `analysis/code-quality-analysis.md`_

# ⚙️ Job Module - Code Quality Analysis Report

**Date**: 2025-11-11
**Tools Used**: PHPStan Level 10, PHPMD
**Status**: **CRITICAL** - Syntax errors preventing analysis

## Executive Summary

The Job module has **severe syntax errors** in policy files that prevent both PHPStan and PHPMD from running. These errors must be fixed immediately before any meaningful code quality analysis can be performed.

## Critical Issues Found

### 1. **Syntax Errors Blocking Analysis**
- **PHPStan**: 14 syntax errors in `FrequencyPolicy.php`
- **PHPMD**: Syntax error in `TaskCommentPolicy.php`
- Both tools unable to complete analysis due to parsing failures

### 2. **Known Issues from Partial PHPMD Analysis**
- **Static Access Violations**: Artisan facade, Webmozart assertions
- **Naming Convention Issues**: Non-camelCase variables, short variable names
- **Design Pattern Issues**: Boolean flags, if statement assignments

## Root Cause Analysis

### 1. **Policy File Corruption**
- Multiple `public` keywords in unexpected positions
- Malformed method declarations
- Possible git merge conflicts or file corruption

## Code quality — modulo Job

_Fonte: `code-quality-report.md`_

# Code quality — modulo Job

Report locale (2026-07-17). Metodo: `phpstan analyse` livello max, `phpmd` (ruleset codesize+unusedcode), grep mirati (TODO/FIXME/@deprecated, dd()/dump(), facade in app/Actions, extends Filament diretto), rapporto file test/app.

## Numeri

- File in `app/`: 156
- File di test: 33 — rapporto test/app: 21%
- File con TODO/FIXME/@deprecated: 1
- PHPStan: 0 errori (livello max, sweep repo-wide 2026-07-16/17)
- Violazioni PHPMD (codesize+unusedcode): 38
- File in `app/Actions/` che importano Facade Laravel direttamente (violazione pattern QueueableAction, vedi skill `queueable-action-trait`): 3

### File con Facade in Actions da convertire

- Modules/Job/app/Actions/ClearScheduleCacheAction.php
- Modules/Job/app/Actions/GetTaskCommandsAction.php
- Modules/Job/app/Actions/GetActiveSchedulesAction.php

### Complessità / dimensione classi da rivedere

- Modules/Job/app/Filament/Columns/ScheduleArguments.php:58                                         CyclomaticComplexity      The method formatArrayTags() has a Cyclomatic Complexity of 10. The configured cyclomatic complexity threshold is 10.
- Modules/Job/app/Filament/Tables/Columns/ScheduleArguments.php:56                                  CyclomaticComplexity      The method formatArrayTags() has a Cyclomatic Complexity of 10. The configured cyclomatic complexity threshold is 10.
- Modules/Job/app/Models/Schedule.php:182                                                           CyclomaticComplexity     

## ⚙️ Job Module - Code Quality Analysis Report

_Fonte: `wiki/analysis/archive/code-quality-analysis-2.md`_

# ⚙️ Job Module - Code Quality Analysis Report

**Date**: 2025-11-11
**Tools Used**: PHPStan Level 10, PHPMD
**Status**: **CRITICAL** - Syntax errors preventing analysis

## Executive Summary

The Job module has **severe syntax errors** in policy files that prevent both PHPStan and PHPMD from running. These errors must be fixed immediately before any meaningful code quality analysis can be performed.

## Critical Issues Found

### 1. **Syntax Errors Blocking Analysis**
- **PHPStan**: 14 syntax errors in `FrequencyPolicy.php`
- **PHPMD**: Syntax error in `TaskCommentPolicy.php`
- Both tools unable to complete analysis due to parsing failures

### 2. **Known Issues from Partial PHPMD Analysis**
- **Static Access Violations**: Artisan facade, Webmozart assertions
- **Naming Convention Issues**: Non-camelCase variables, short variable names
- **Design Pattern Issues**: Boolean flags, if statement assignments

## Root Cause Analysis

### 1. **Policy File Corruption**
- Multiple `public` keywords in unexpected positions
- Malformed method declarations
- Possible git merge conflicts or file corruption

### 2. **Common Patterns in Partial Analysis**

## ⚙️ Job Module - Code Quality Analysis Report

_Fonte: `wiki/analysis/archive/code-quality-analysis.md`_

# ⚙️ Job Module - Code Quality Analysis Report

**Date**: 2025-11-11
**Tools Used**: PHPStan Level 10, PHPMD
**Status**: **CRITICAL** - Syntax errors preventing analysis

## Executive Summary

The Job module has **severe syntax errors** in policy files that prevent both PHPStan and PHPMD from running. These errors must be fixed immediately before any meaningful code quality analysis can be performed.

## Critical Issues Found

### 1. **Syntax Errors Blocking Analysis**
- **PHPStan**: 14 syntax errors in `FrequencyPolicy.php`
- **PHPMD**: Syntax error in `TaskCommentPolicy.php`
- Both tools unable to complete analysis due to parsing failures

### 2. **Known Issues from Partial PHPMD Analysis**
- **Static Access Violations**: Artisan facade, Webmozart assertions
- **Naming Convention Issues**: Non-camelCase variables, short variable names
- **Design Pattern Issues**: Boolean flags, if statement assignments

## Root Cause Analysis

### 1. **Policy File Corruption**
- Multiple `public` keywords in unexpected positions
- Malformed method declarations
- Possible git merge conflicts or file corruption

### 2. **Common Patterns in Partial Analysis**

## ⚙️ Job Module - Code Quality Analysis Report

_Fonte: `wiki/analysis/code-quality-analysis.md`_

# ⚙️ Job Module - Code Quality Analysis Report

**Date**: 2025-11-11
**Tools Used**: PHPStan Level 10, PHPMD
**Status**: **CRITICAL** - Syntax errors preventing analysis

## Executive Summary

The Job module has **severe syntax errors** in policy files that prevent both PHPStan and PHPMD from running. These errors must be fixed immediately before any meaningful code quality analysis can be performed.

## Critical Issues Found

### 1. **Syntax Errors Blocking Analysis**
- **PHPStan**: 14 syntax errors in `FrequencyPolicy.php`
- **PHPMD**: Syntax error in `TaskCommentPolicy.php`
- Both tools unable to complete analysis due to parsing failures

### 2. **Known Issues from Partial PHPMD Analysis**
- **Static Access Violations**: Artisan facade, Webmozart assertions
- **Naming Convention Issues**: Non-camelCase variables, short variable names
- **Design Pattern Issues**: Boolean flags, if statement assignments

## Root Cause Analysis

### 1. **Policy File Corruption**
- Multiple `public` keywords in unexpected positions
- Malformed method declarations
- Possible git merge conflicts or file corruption

## ⚙️ Job Module - Code Quality Analysis Report

_Fonte: `wiki/analysis/legacy/code-quality-analysis.md`_

# ⚙️ Job Module - Code Quality Analysis Report

**Date**: 2025-11-11
**Tools Used**: PHPStan Level 10, PHPMD
**Status**: **CRITICAL** - Syntax errors preventing analysis

## Executive Summary

The Job module has **severe syntax errors** in policy files that prevent both PHPStan and PHPMD from running. These errors must be fixed immediately before any meaningful code quality analysis can be performed.

## Critical Issues Found

### 1. **Syntax Errors Blocking Analysis**
- **PHPStan**: 14 syntax errors in `FrequencyPolicy.php`
- **PHPMD**: Syntax error in `TaskCommentPolicy.php`
- Both tools unable to complete analysis due to parsing failures

### 2. **Known Issues from Partial PHPMD Analysis**
- **Static Access Violations**: Artisan facade, Webmozart assertions
- **Naming Convention Issues**: Non-camelCase variables, short variable names
- **Design Pattern Issues**: Boolean flags, if statement assignments

## Root Cause Analysis

### 1. **Policy File Corruption**
- Multiple `public` keywords in unexpected positions
- Malformed method declarations
- Possible git merge conflicts or file corruption

## Code Quality Improvement Report — Job

_Fonte: `wiki/code-quality-improvement-report.md`_

# Code Quality Improvement Report — Job

> Baseline statica riproducibile per orientare il miglioramento. I conteggi sono segnali, non sostituiscono PHPStan, Pest o la review del flusso reale.

## Baseline

| Indicatore | Valore |
|---|---:|
| File PHP applicativi/database/route | 202 |
| File di test PHP | 33 |
| Rapporto test/file PHP | 16% |
| Candidati senza strict types | 202 |
| Marker TODO/FIXME/HACK/XXX | 3 |
| Estensioni Filament potenzialmente dirette | 0 |
| Controller da classificare FO/BO | 0 |
| Classi in app/Services o app/Support | 0 |
| Priorità iniziale | **media** |

Rilevazione del 17 luglio 2026 sul working tree locale; esclusi vendor e dipendenze esterne.

## Rischi e priorità

1. **Type safety:** verificare i candidati e introdurre strict types nei file toccati, con tipi concreti e senza nuovi mixed.
2. **Regressioni:** il rapporto file/test non misura copertura. Proteggere prima autorizzazioni, scritture DB, business rule e bug noti.
3. **Laraxot:** confrontare ogni estensione Filament segnalata con XotBase/LangBase. Classificare i controller: vietati nel front office.
4. **Debito:** ogni marker residuo deve avere owner, motivazione e criterio di rimozione.
5. **Boundary:** non aggiungere business logic in Service/Support; riusare Actions con QueueableAction.

## Piano


---

## Fonte: `docs/wiki/topics/dry-kiss.md`

---
title: "Topic dry-kiss"
type: digest
status: active
qmd: "digest ceiling 100 dry-kiss"
---

# Topic dry-kiss

Sintesi automatica di 4 documenti (chiave `dry-kiss`).

## DRY & KISS Analysis - Modulo Job

_Fonte: `dry-kiss-analysis-conflict.md`_

# DRY & KISS Analysis - Modulo Job

**Data:** 15 Ottobre 2025
**DRY Score:** ✅ 93%
**KISS Score:** ✅ 88%

## ✅ Stato Attuale

### BaseModel con Feature Specifico
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'job';
    protected $prefix;  // Dynamic table prefix

    public function __construct(array $attributes = [])
    {
        if (isset($this->prefix)) {
            $this->table = $this->prefix.$this->table;
        }
        parent::__construct($attributes);
    }
}
```

**Righe:** 17
**DRY Level:** ✅ 92%
**Caratteristica:** Dynamic table prefix

## DRY & KISS Analysis - Modulo Job

_Fonte: `dry-kiss-analysis-job-module.md`_

# DRY & KISS Analysis - Modulo Job

**Data:** 15 Ottobre 2025
**DRY Score:** ✅ 93%
**KISS Score:** ✅ 88%

## ✅ Stato Attuale

### BaseModel con Feature Specifico
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'job';
    protected $prefix;  // Dynamic table prefix

    public function __construct(array $attributes = [])
    {
        if (isset($this->prefix)) {
            $this->table = $this->prefix.$this->table;
        }
        parent::__construct($attributes);
    }
}
```

**Righe:** 17
**DRY Level:** ✅ 92%
**Caratteristica:** Dynamic table prefix

## DRY & KISS Analysis - Modulo Job

_Fonte: `dry-kiss-analysis.md`_

# DRY & KISS Analysis - Modulo Job

**Data:** 15 Ottobre 2025  
**DRY Score:** ✅ 93%  
**KISS Score:** ✅ 88%

## ✅ Stato Attuale

### BaseModel con Feature Specifico
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'job';
    protected $prefix;  // Dynamic table prefix
    
    public function __construct(array $attributes = [])
    {
        if (isset($this->prefix)) {
            $this->table = $this->prefix.$this->table;
        }
        parent::__construct($attributes);
    }
}
```

**Righe:** 17  
**DRY Level:** ✅ 92%  
**Caratteristica:** Dynamic table prefix

## 🎯 Raccomandazioni

## DRY & KISS Analysis - Modulo Job

_Fonte: `dry-kiss.md`_

# DRY & KISS Analysis - Modulo Job

**Data:** 15 Ottobre 2025  
**DRY Score:** ✅ 93%  
**KISS Score:** ✅ 88%

## ✅ Stato Attuale

### BaseModel con Feature Specifico
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'job';
    protected $prefix;  // Dynamic table prefix
    
    public function __construct(array $attributes = [])
    {
        if (isset($this->prefix)) {
            $this->table = $this->prefix.$this->table;
        }
        parent::__construct($attributes);
    }
}
```

**Righe:** 17  
**DRY Level:** ✅ 92%  
**Caratteristica:** Dynamic table prefix


---

## Fonte: `docs/wiki/topics/duplicate-methods.md`

---
title: "Topic duplicate-methods"
type: digest
status: active
qmd: "digest ceiling 100 duplicate-methods"
---

# Topic duplicate-methods

Sintesi automatica di 3 documenti (chiave `duplicate-methods`).

## Analisi Metodi Duplicati - Modulo Job

_Fonte: `duplicate-methods-analysis.md`_

# Analisi Metodi Duplicati - Modulo Job

**Totale Gruppi di Duplicati**:

## Sommario Esecutivo

Questo documento identifica i metodi duplicati nel modulo **Job** che potrebbero beneficiare di refactoring.

### Statistiche

| Tipo Refactoring | Conteggio |
|------------------|----------:|
| **Trait** | 0 |
| **Base Class** | 2 |
| **Interface** | 6 |
| **Altro** | 2 |

## Dettaglio Metodi Duplicati

### 1. Metodo: `scopeActive`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ✅ 75%

**Trovato in  file4 file**:

- `Category::scopeActive` - [Modules/Fixcity/app/Models/Category.php:155](Modules/Fixcity/app/Models/Category.php) (Modulo: Fixcity)
- `FaqCategory::scopeActive` - [Modules/Fixcity/app/Models/FaqCategory.php:94](Modules/Fixcity/app/Models/FaqCategory.php) (Modulo: Fixcity)
- `Schedule::scopeActive` - [Modules/Job/app/Models/Schedule.php:254](Modules/Job/app/Models/Schedule.php)
- `NotificationTemplate::scopeActive` - [Modules/Notify/app/Models/NotificationTemplate.php:239](Modules/Notify/app/Models/NotificationTemplate.php) (Modulo: Notify)

## Report: Metodi con nome duplicato nei moduli e nei temi

_Fonte: `duplicate-methods-report.md`_

# Report: Metodi con nome duplicato nei moduli e nei temi

## Introduzione
Questo documento elenca i metodi PHP presenti nei sotto‑directory `laravel/Modules` e `laravel/Themes` che compaiono più di una volta nel codicebase.  
L’analisi è stata effettuata mediante **grep** ricorsivo sui file `.php` e il conteggio delle occorrenze è mostrato per ciascun metodo.

## Metodologia
```bash
grep -rhE "function\s+[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" laravel/Modules --include="*.php" | \
  grep -oE "[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" | \
  sed 's/($//' | \
  sort | \
  uniq -c | \
  sort -rn
```

Il comando restituisce il numero di occorrenze di ogni firma di metodo (`function nome()`).  
Sono stati considerati tutti i metodi pubblici, protetti e privati dichiarati all’interno dei file PHP dei moduli e dei temi.

## Risultati
Di seguito la classifica dei metodi più frequenti (solo quelli con più di una occorrenza).

| Conteggio | Nome metodo |
|---------|-------------|
| 500 | `up` |
| 467 | `definition` |
| 463 | `execute` |
| 320 | `down` |
| 257 | `getFormSchema` |
| 208 | `__construct` |

## Metodi duplicati — Job

_Fonte: `duplicate-methods.md`_

# Metodi duplicati — Job

Analisi sintetica dei metodi PHP con lo stesso nome all’interno di questo ambito.

- File PHP analizzati: **211**
- Metodi duplicati trovati: **45**

## Metodi duplicati

| Metodo | Occorrenze | Note |
|--------|----------|------|
| `getTableColumns` | 21 | candidato a trait/helper |
| `getFormSchema` | 19 | candidato a trait/helper |
| `casts` | 15 | candidato a trait/helper |
| `definition` | 15 | candidato a trait/helper |
| `up` | 13 | candidato a trait/helper |
| `update` | 11 | candidato a trait/helper |
| `__construct` | 10 | candidato a trait/helper |
| `getInfolistSchema` | 9 | candidato a trait/helper |
| `execute` | 8 | candidato a trait/helper |
| `create` | 7 | candidato a trait/helper |
| `delete` | 7 | candidato a trait/helper |
| `view` | 7 | candidato a trait/helper |
| `viewAny` | 7 | candidato a trait/helper |
| `getRelations` | 6 | candidato a trait/helper |
| `getHeaderActions` | 5 | candidato a trait/helper |
| `getPages` | 5 | candidato a trait/helper |
| `forceDelete` | 4 | candidato a trait/helper |
| `getTableActions` | 4 | candidato a trait/helper |
| `getTableBulkActions` | 4 | candidato a trait/helper |


---

## Fonte: `docs/wiki/topics/job-module.md`

---
title: "Topic job-module"
type: digest
status: active
qmd: "digest ceiling 100 job-module"
---

# Topic job-module

Sintesi automatica di 3 documenti (chiave `job-module`).

## Architecture Job

_Fonte: `bmad/architecture/job-module.md`_

# Architecture Job

SSoT modulo: [../../architecture.md](../../architecture.md)

SSoT Livewire → Filament: [../livewire-widget-architecture.md](../livewire-widget-architecture.md)

## Job Module Philosophy

_Fonte: `job-module-philosophy.md`_

# Job Module Philosophy

**Last updated:** 2026-09-06

---

## RELIGIONE

Why does the Job module have 19 model files (Task, Schedule, Job, JobBatch, Frequency, Parameter, Result, ScheduleHistory, FailedJob, Import, Export, FailedImportRow, TaskComment, JobManager, JobsWaiting, and others)?

### The Religion: Async Task Processing is Sacred

The Job module exists for one sacred reason: **keep the user interface fast by moving heavy work outside the request-response cycle.**

A user clicks "export 100,000 geocoded locations" or "send notifications to 50,000 residents". The request must return immediately. The work happens later, in background processes. The UI shows progress. Failures are tracked. Retries are automatic. Everything is observable.

### Model Rationale

The models exist in layers:

**Domain Layer (Task, Schedule, Frequency, Parameter, TaskComment):**
- Task: The abstract unit of work ("send emails", "generate PDF", "process geocoding")
- Schedule: When and how often Task runs (cron expression)
- Frequency: Temporal patterns (every Monday, every 5 minutes, monthly on 15th)
- Parameter: Arguments passed to tasks
- TaskComment: Collaboration on task configuration

**Execution Layer (Job, JobBatch, FailedJob, JobsWaiting):**
- Job: Single queued job (Laravel queue native)

## ⚠️ Job Module Troubleshooting Guide

_Fonte: `job-module-troubleshooting-guide.md`_

# ⚠️ Job Module Troubleshooting Guide

**Last updated:** 2026-07-28

---

## Overview

This guide covers common errors, root causes, solutions, and prevention strategies for the Job module's async processing system.

---

## Error Category 1: Dispatch Failures

**Symptoms:** Job never appears in queue, immediate error when calling `.dispatch()`

### Error Pattern

```
BadMethodCallException: Call to undefined method dispatch()
Queue driver error: Connection refused
Serialization failed: Object could not be serialized
```

### Root Causes

1. Action doesn't implement `ShouldQueue` interface
2. Queue driver misconfigured (Redis/Database not accessible)
3. Object contains non-serializable properties (closures, streams)


---

## Fonte: `docs/wiki/topics/livewire-widget.md`

---
title: "Topic livewire-widget"
type: digest
status: active
qmd: "digest ceiling 100 livewire-widget"
---

# Topic livewire-widget

Sintesi automatica di 10 documenti (chiave `livewire-widget`).

## Architecture Job

_Fonte: `bmad/livewire-widget-architecture.md`_

# Architecture Job

```
QueueListenWidget / ClockWidget → restano (XotBaseWidget, discoverWidgets)
JobStatus (Filament Page)      → gemello nativo di Job\Status (Cluster B)
Http/Livewire/*                → ritiro: Broad (dd), Schedule\*, Job\Status via 12.x
Futuro monitor Artisan         → Filament Page + policy, non discoverWidgets
```

Zero candidati Cluster A: vedi [livewire-inventory.md](./livewire-inventory.md).

## Brainstorming

_Fonte: `bmad/livewire-widget-brainstorming.md`_

# Brainstorming

Scartato: dashboard card `queue:clear`. Scelto: ritiro orfani; tool pericolosi = Page + policy. Audit 2026-09-21: `JobStatus` Page già replica gli acts di `Job\Status` → Cluster B (ritiro, non conversione). Zero Cluster A.

## Job — canone

_Fonte: `bmad/livewire-widget-conversion.md`_

# Job — canone

SSoT: [livewire-inventory.md](./livewire-inventory.md). Verdetto audit 2026-09-21: **zero candidati Cluster A** — nessun componente Job è montato in uno slot widget del chrome Filament. `Job\Status` è Cluster B (gemello parziale: Filament Page `JobStatus`, non widget). `Broad` è di nuovo presente su disco con `dd('fine')` (regressione story 12.1). Non montare Artisan `queue:clear` in un widget scoperto.

## Decision log

_Fonte: `bmad/livewire-widget-decision-log.md`_

# Decision log

## [2026-09-21] Ritiro Broad per `dd`

Docs only.

## [2026-09-21] Audit inventario: zero Cluster A, Broad regredito

Verifica repo-wide ([livewire-inventory.md](./livewire-inventory.md)): `Job\Status` montato solo nel body di `JobMonitor` (gemello pagina `JobStatus` → Cluster B); `Schedule\Status`/`Schedule\Crud` solo in viste `admin/**` irraggiungibili (Cluster C); `Broad` presente su disco nonostante story 12.1 `done`. Nessuna conversione in widget: Artisan-runner + scrittura `.env` non sono materiale da `XotBaseWidget`.

## Epic 12

_Fonte: `bmad/livewire-widget-epics.md`_

# Epic 12

Nessuna story di conversione: zero candidati Cluster A (vedi [livewire-inventory.md](./livewire-inventory.md)).

| ID | Intent | Status |
|----|--------|--------|
| 12.1 | Ritiro Broad + gate orfani Status/Crud | **done (ri-verificato 2026-09-22):** `Broad.php` assente, `_components.json` senza `broad`, `dd(` zero in Livewire |
| 12.2 (proposta, docs only) | Ritiro Cluster B: `Job\Status` + `JobMonitor`/`job-monitor.blade.php` → pagina nativa `JobStatus` (decidere gap `saveEnv`/`dummyAction`) | candidate |
| 12.3 | Marker conflitto README + igiene root | **done** — [story](./stories/12.3.root-hygiene-conflict-markers.story.md) |

## PRD Job

_Fonte: `bmad/livewire-widget-prd.md`_

# PRD Job

### FR-J001 [MUST] `Broad.php` assente (contiene `dd`). **Verificato 2026-09-22:** file assente, alias `broad` assente da `_components.json`, `dd(` zero in `Http/Livewire`.
### FR-J002 [MUST] `Schedule\Status`/`Schedule\Crud` assenti: grep chiamanti vivi = zero (solo viste `admin/**` irraggiungibili). `Job\Status` ha un chiamante vivo (`job-monitor.blade.php:7`): ritiro subordinato al gemello `JobStatus` (Cluster B, FR-J005).
### FR-J003 [SHOULD] Se il prodotto vuole di nuovo queue monitor: pagina Filament, non widget KPI, auth super-admin.
### FR-J004 [MUST] Non copiare `putenv` / `queue:clear` in un widget scoperto in dashboard.
### FR-J005 [SHOULD] Cluster B: ritirare `Job\Status`+`JobMonitor` a favore della pagina nativa `JobStatus`, dopo decisione su `saveEnv`/`dummyAction`.

## Brief

_Fonte: `bmad/livewire-widget-product-brief.md`_

# Brief

Togliere `Broad` (di nuovo presente con `dd`) e gli HTTP orfani `Schedule\Status`/`Schedule\Crud`. `Job\Status` va ritirato verso la pagina Filament `JobStatus` già esistente (Cluster B), non convertito in widget. Queue live resta `QueueListenWidget`. Metrica: `Http/Livewire` vuoto; zero `dd(` nei componenti UI; zero tag `<livewire:*>` residui in viste `admin/**` morte.

## Context Job

_Fonte: `bmad/livewire-widget-project-context.md`_

# Context Job

Job è code asincrono. L’UI admin è Filament (code, schedule). HTTP che lancia Artisan è un admin tool, non un fragment menu. `dd()` in Broad è un incidente in attesa — ed è di nuovo su disco (regressione 12.1, vedi [livewire-inventory.md](./livewire-inventory.md)). Registro alias Livewire piatto e globale (`XotBaseServiceProvider::registerLivewireComponents`, prefix `''`): un file in `Http/Livewire` è sempre esposto anche senza mount.

## Tech spec Job

_Fonte: `bmad/livewire-widget-tech-spec.md`_

# Tech spec Job

Stato verificato (audit [livewire-inventory.md](./livewire-inventory.md)):

1. `Broad.php` + `livewire/broad.blade.php` + entry `broad` in `_components.json`: **presenti di nuovo** — ritiro 12.1 da rieseguire e committare.
2. Alias reali (registro piatto, prefix `''`): `broad`, `job.status`, `schedule.crud`, `schedule.status`. Grep temi/base su questi nomi, non su `job.broad`.
3. Chiamanti vivi: solo `job.status` in `filament/pages/job-monitor.blade.php:7` → Cluster B, ritiro condizionato a `JobStatus` Page. `Schedule\*`: solo viste `admin/**` irraggiungibili → rimozione viste + classi.
4. Aggiornare `tests/Unit/JobExecuteCoverage50Test.php` (righe 35, 303, 400 referenziano le classi).
5. PHPStan sui file toccati. Non toccare neon.

## UX

_Fonte: `bmad/livewire-widget-ux.md`_

# UX

Unico impatto visivo possibile: `job.status` è il body della pagina `JobMonitor` (`job::admin`). Il ritiro Cluster B sostituisce quel contenuto con la pagina nativa `JobStatus` (stessa tabella acts `queue:*`, stesso chrome Filament) → nessuna regressione percepita. `Schedule\*` e `Broad` non sono montati in nessuna UI raggiungibile: rimozione invisibile. Queue UI resta `QueueListenWidget`/`ClockWidget`.


---

## Fonte: `docs/wiki/topics/product-launch.md`

---
title: "Topic product-launch"
type: digest
status: active
qmd: "digest ceiling 100 product-launch"
---

# Topic product-launch

Sintesi automatica di 3 documenti (chiave `product-launch`).

## Job Module - Product Launch Plan

_Fonte: `product-launch-plan-2.md`_

# Job Module - Product Launch Plan

**Module:** Job  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

title: "PRODUCT LAUNCH PLAN"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PRODUCT LAUNCH PLAN"
issues: []
discussions: []
## Launch Objectives

1. **Product:** Deploy queue infrastructure
2. **Reliability:** 99%+ job success rate
3. **Capacity:** Handle 10K jobs/day
4. **Observability:** Basic monitoring in place

---

## Pre-Launch Checklist

### T-8 Weeks

## Job Module - Product Launch Plan

_Fonte: `product-launch-plan-3.md`_

# Job Module - Product Launch Plan

**Module:** Job  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

## Launch Objectives

1. **Product:** Deploy queue infrastructure
2. **Reliability:** 99%+ job success rate
3. **Capacity:** Handle 10K jobs/day
4. **Observability:** Basic monitoring in place

---

## Pre-Launch Checklist

### T-8 Weeks
- [ ] Queue backend selected
- [ ] Architecture designed
- [ ] Requirements documented

### T-6 Weeks
- [ ] Queue infrastructure deployed
- [ ] Basic job processing working
- [ ] Retry logic implemented

## Job - Product Launch Plan

_Fonte: `product-launch-plan.md`_

# Job - Product Launch Plan

> Piano di lancio. Modulo.
> Launch readiness stimata: 58%.

## Obiettivo del lancio

Rilasciare **Job** in modo controllato, misurabile e coerente con il suo ruolo: workflow e processi di job/business operation.

## Audience interna

- owner di modulo o tema
- admin/operatori
- sviluppatori che dipendono dal componente

## Criteri di readiness

- PRD e roadmap aggiornati
- test critici verdi
- smoke test del runtime completato
- gap P0 documentati o chiusi

## Piano di rilascio

### Fase 1 - Internal readiness
- confermare scope
- verificare quality gates
- aggiornare docs e issue


---

## Fonte: `docs/wiki/topics/product-roadmap.md`

---
title: "Topic product-roadmap"
type: digest
status: active
qmd: "digest ceiling 100 product-roadmap"
---

# Topic product-roadmap

Sintesi automatica di 3 documenti (chiave `product-roadmap`).

## Job Module - Product Roadmap

_Fonte: `product-roadmap-2.md`_

# Job Module - Product Roadmap

**Module:** Job  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team  
**Status:** In Development

---

title: "PRODUCT ROADMAP"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PRODUCT ROADMAP"
issues: []
discussions: []
## Vision Statement

To build a **comprehensive job queue and background processing system** that ensures reliable, scalable, and observable asynchronous task execution across the platform.

### Vision Pillars

1. **Reliability:** Guaranteed job execution
2. **Scalability:** Handle millions of jobs daily
3. **Observability:** Complete visibility into job status
4. **Flexibility:** Support diverse job types
5. **Efficiency:** Optimal resource utilization

## Job Module - Product Roadmap

_Fonte: `product-roadmap-3.md`_

# Job Module - Product Roadmap

**Module:** Job  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team  
**Status:** In Development

---

## Vision Statement

To build a **comprehensive job queue and background processing system** that ensures reliable, scalable, and observable asynchronous task execution across the platform.

### Vision Pillars

1. **Reliability:** Guaranteed job execution
2. **Scalability:** Handle millions of jobs daily
3. **Observability:** Complete visibility into job status
4. **Flexibility:** Support diverse job types
5. **Efficiency:** Optimal resource utilization

---

## Quarterly Timeline (2026)

### Q1 2026 - Core Queue System
- Job queue infrastructure
- Basic job types
- Failure handling

## Job - Product Roadmap

_Fonte: `product-roadmap.md`_

# Job - Product Roadmap

> Documento vivente. Modulo.
> Maturita' stimata: 58% implementato, 42% gap residuo.

## Visione di avanzamento

Questo roadmap traduce il PRD in sequenza di rilascio per **Job**, che nel progetto copre: workflow e processi di job/business operation.

## Orizzonte 0-30 giorni

- chiudere i gap P0 descritti in [PRD](prd.md)
- riallineare codice, test e documentazione
- rimuovere le ambiguita' tra stato reale e stato percepito

## Orizzonte 30-90 giorni

- consolidare test, osservabilita' e metriche
- completare le superfici utente o admin critiche
- ridurre le dipendenze manuali o i fallback fragili

## Orizzonte 90-180 giorni

- estendere le capacita' avanzate solo dopo convergenza del core
- migliorare UX, automazioni e operativita'

## Milestone

### M1 - Convergenza Core


---

## Fonte: `docs/wiki/topics/product-strategy.md`

---
title: "Topic product-strategy"
type: digest
status: active
qmd: "digest ceiling 100 product-strategy"
---

# Topic product-strategy

Sintesi automatica di 3 documenti (chiave `product-strategy`).

## Job Module - Product Strategy

_Fonte: `product-strategy-2.md`_

# Job Module - Product Strategy

**Module:** Job  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

title: "PRODUCT STRATEGY"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PRODUCT STRATEGY"
issues: []
discussions: []
## Executive Summary

The Job module provides essential background processing capabilities, enabling reliable asynchronous task execution for all platform operations.

---

## Market Analysis

### TAM / SAM / SOM

| Segment | TAM | SAM | SOM (2028) |
|---------|-----|-----|------------|

## Job Module - Product Strategy

_Fonte: `product-strategy-3.md`_

# Job Module - Product Strategy

**Module:** Job  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

## Executive Summary

The Job module provides essential background processing capabilities, enabling reliable asynchronous task execution for all platform operations.

---

## Market Analysis

### TAM / SAM / SOM

| Segment | TAM | SAM | SOM (2028) |
|---------|-----|-----|------------|
| **Queue Systems** | $5B | $500M | $25M |
| **Workflow Orchestration** | $10B | $1B | $50M |
| **Total** | $15B | $1.5B | $75M |

---

## Strategic Pillars

### Pillar 1: Reliability

## Job - Product Strategy

_Fonte: `product-strategy.md`_

# Job - Product Strategy

> Strategia prodotto. Modulo.
> Allineamento strategico stimato: 58%.

## Missione

Portare **Job** a uno stato in cui il progetto ottiene un vantaggio netto e misurabile su questa area: workflow e processi di job/business operation.

## Problema da risolvere

- chiarire il ruolo del componente nel sistema
- evitare sovrapposizioni con altri moduli o temi
- rendere il valore del componente esplicito e verificabile

## Principi strategici

- DRY: riuso prima di duplicare
- KISS: superfici semplici e veritiere
- truth over demo: nessuna feature solo apparente
- docs come interscambio tra agenti AI

## Scelte strategiche

- concentrare gli investimenti sui gap P0 e P1
- misurare il progresso con percentuali e quality gates
- collegare ogni evoluzione a issue, discussion e test

## Cosa non fare


---

## Fonte: `docs/wiki/topics/purpose.md`

---
title: "Topic purpose"
type: digest
status: active
qmd: "digest ceiling 100 purpose"
---

# Topic purpose

Sintesi automatica di 3 documenti (chiave `purpose`).

## Scopo BMAD — Job

_Fonte: `bmad/purpose.md`_

# Scopo BMAD — Job

## Lo scopo in una frase

**Job rende visibile e governabile tutto ciò che accade fuori dalla richiesta HTTP — code, importazioni, esportazioni, lavori pianificati — e soprattutto i loro fallimenti.**

Il perché esteso (valore rispetto a Laravel nudo, cinque direzioni di miglioramento, confini) è nella SSoT del modulo: [../purpose.md](../purpose.md). Qui solo la sintesi BMAD e il confronto con il codice.

## Perché conta in una PA

Un lavoro asincrono che fallisce in silenzio è peggio di uno mai partito: chi lo ha chiesto crede che sia andato a buon fine. Il valore non è la coda (Laravel ce l'ha) ma la **superficie** in cui un funzionario, non un sistemista, vede che l'import di ieri si è fermato alla riga 4.312 e perché (`FailedImportRow`).

## Confini

- Job **esegue e osserva**; il contenuto del lavoro è del dominio.
- L'invio delle notifiche è di Notify; la validazione delle righe importate è del modulo che possiede il dato.

## Stato del codice rispetto allo scopo (verificato 2026-11-16)

| Promessa | Stato | Evidenza |
|---|---|---|
| Vedere code, batch, fallimenti | **mantenuta** | 9 Resource; `FailedJobResource`, `FailedImportRowResource` |
| Operare sulla coda in sicurezza | **mantenuta per `JobStatus`**, violata dal legacy e da 4 widget | [audit P1-1, P1-2](./audits/job-audit.md#finding) |
| Lavori pianificati che girano | **non mantenuta** — scheduler su DB non cablato | `JobServiceProvider.php:38,48-66`, `ExecuteTaskAction.php:18` |
| Accorgers

## Job — perche' esiste

_Fonte: `purpose.md`_

# Job — perche' esiste

## Lo scopo in una frase

**Job rende visibile e governabile tutto cio' che accade fuori dalla richiesta HTTP:
code, importazioni, esportazioni, lavori pianificati — e soprattutto i loro
fallimenti.**

## L'evidenza

Le Resource dicono esattamente qual e' la priorita' del modulo:

`Job`, `JobsWaiting`, `JobBatch`, `JobManager`, `Schedule`, `Import`, `Export`,
**`FailedJob`**, **`FailedImportRow`**.

Due delle nove riguardano il fallimento. Non e' un caso: **un lavoro asincrono che
fallisce in silenzio e' peggio di un lavoro che non e' mai partito**, perche' chi lo ha
richiesto crede che sia andato a buon fine.

15 Action e 2 Widget: il modulo amministra, e mostra lo stato.

## Il valore che aggiunge rispetto a Laravel nudo

Laravel ha code, batch e `failed_jobs`. Quello che non ha e' una **superficie** in cui
un funzionario — non un sistemista — possa vedere che l'importazione di ieri sera si e'
fermata alla riga 4.312 e perche'. `FailedImportRow` esiste per questo: non "l'import e'
fallito", ma **quale riga** e **quale errore**.

## Come raggiungerlo **meglio**

## Job — perche' esiste

_Fonte: `wiki/purpose.md`_

# Job — perche' esiste

## Lo scopo in una frase

**Job rende visibile e governabile tutto cio' che accade fuori dalla richiesta HTTP:
code, importazioni, esportazioni, lavori pianificati — e soprattutto i loro
fallimenti.**

## L'evidenza

Le Resource dicono esattamente qual e' la priorita' del modulo:

`Job`, `JobsWaiting`, `JobBatch`, `JobManager`, `Schedule`, `Import`, `Export`,
**`FailedJob`**, **`FailedImportRow`**.

Due delle nove riguardano il fallimento. Non e' un caso: **un lavoro asincrono che
fallisce in silenzio e' peggio di un lavoro che non e' mai partito**, perche' chi lo ha
richiesto crede che sia andato a buon fine.

15 Action e 2 Widget: il modulo amministra, e mostra lo stato.

## Il valore che aggiunge rispetto a Laravel nudo

Laravel ha code, batch e `failed_jobs`. Quello che non ha e' una **superficie** in cui
un funzionario — non un sistemista — possa vedere che l'importazione di ieri sera si e'
fermata alla riga 4.312 e perche'. `FailedImportRow` esiste per questo: non "l'import e'
fallito", ma **quale riga** e **quale errore**.

## Come raggiungerlo **meglio**


---

## Fonte: `docs/wiki/topics/schedule.md`

---
title: "Topic schedule"
type: digest
status: active
qmd: "digest ceiling 100 schedule"
---

# Topic schedule

Sintesi automatica di 3 documenti (chiave `schedule`).

## schedule

_Fonte: `_integration/archive/schedule.md`_



## schedule

_Fonte: `schedule.md`_

https://healthchecks.io/

Simple and Effective Cron Job Monitoring
We notify you when your nightly backups, weekly reports, cron jobs, and scheduled tasks don't run on time.

------------------------------
https://cronhub.io/

The fastest way to schedule and monitor cron jobs
Cronhub helps you to easily run any command or script on schedule without managing servers, DevOps, and infrastructure.

-----------------------------
https://github.com/spatie/laravel-schedule-monitor

----------------------------
https://inspector.dev/laravel/


-------------------------------
https://simple-web.dev/the-laravel-scheduler-without-cronjobs

---------------------------------
TIME !!
https://www.thisprogrammingthing.com/what-the-f-ck-is-with-all-the-artisan-commands-schedules/

--------------------------------
https://github.com/robersonfaria/laravel-database-schedule
https://github.com/spatie/laravel-schedule-monitor
https://github.com/hmazter/laravel-schedule-list

## schedule

_Fonte: `wiki/_integration/archive/schedule.md`_


---

## Fonte: `docs/wiki/topics/sprint-planning.md`

---
title: "Topic sprint-planning"
type: digest
status: active
qmd: "digest ceiling 100 sprint-planning"
---

# Topic sprint-planning

Sintesi automatica di 4 documenti (chiave `sprint-planning`).

## Job Module - Sprint Planning

_Fonte: `sprint-planning-2.md`_

# Job Module - Sprint Planning

**Module:** Job  
**Sprint:** Sprint 1 (March 12-25, 2026)  
**Version:** 1.0.0

---

title: "SPRINT PLANNING"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "SPRINT PLANNING"
issues: []
discussions: []
## Sprint Goal

Implement core job queue infrastructure with basic processing and retry capabilities.

**Success Criteria:**
- ✅ Queue infrastructure deployed
- ✅ Jobs process successfully
- ✅ Retry logic working
- ✅ Basic logging in place
- ✅ Test coverage >80%

---

## Job Module - Sprint Planning

_Fonte: `sprint-planning-3.md`_

# Job Module - Sprint Planning

**Module:** Job  
**Sprint:** Sprint 1 (March 12-25, 2026)  
**Version:** 1.0.0

---

## Sprint Goal

Implement core job queue infrastructure with basic processing and retry capabilities.

**Success Criteria:**
- ✅ Queue infrastructure deployed
- ✅ Jobs process successfully
- ✅ Retry logic working
- ✅ Basic logging in place
- ✅ Test coverage >80%

---

## Sprint Backlog

### User Stories

| ID | Story | Points |
|----|-------|--------|
| JOB-101 | Queue infrastructure | 8 |
| JOB-102 | Job processing | 5 |
| JOB-103 | Retry logic | 5 |

## Job - Sprint Planning Meeting

_Fonte: `sprint-planning-meeting.md`_

# Job - Sprint Planning Meeting

> Documento operativo per sprint planning. Modulo.
> Preparazione stimata: 58%.

## Obiettivo sprint

Spostare **Job** in avanti sui gap P0/P1 piu' vicini al valore, evitando lavoro decorativo o non verificabile.

## Input richiesti

- [PRD](prd.md)
- [Product Roadmap](domain-08.md)
- issue e discussion aperte
- quality gates del componente

## Proposta agenda

1. Stato attuale e percentuali
2. Gap bloccanti
3. Decisioni di scope
4. Task candidati per sprint
5. Rischi e dipendenze
6. Definizione di done

## Candidate stories

- chiusura gap P0
- aggiornamento test e smoke test

## Sprint Planning: Job Module

_Fonte: `sprint-planning.md`_

# Sprint Planning: Job Module

## 🏁 Sprint Goal
Finalize documentation and validation for Job.


---

## Fonte: `docs/wiki/topics/storage-server.md`

---
title: "Topic storage-server"
type: digest
status: active
qmd: "digest ceiling 100 storage-server"
---

# Topic storage-server

Sintesi automatica di 3 documenti (chiave `storage-server`).

## storage-server

_Fonte: `_integration/archive/storage-server.md`_



## storage-server

_Fonte: `storage-server.md`_

Wasabi Hot Cloud Storage

Rabata.io Cloud Storage

Backblaze B2 Cloud Storage
-----------------------------------------------------
Google Cloud Storage
github superbalist/laravel-google-cloud-storage
-----------------------------------------------------
Microsoft Azure Blob Storage

DigitalOcean Spaces

Backblaze B2

Storj DCS

Telnyx Storage
-----------------------------------------
Cloudflare R2
https://medium.com/@antoine.lame/cloudflare-r2-storage-with-laravel-in-5-minutes-553a5403c6f8#:~:text=Cloudflare%20R2%20is%20an%20S3,disk%20that%20uses%20Cloudflare%20R2.
----------------------------------------

IBM Cloud Object Storage

Oracle (OCI) Object Storage

Impossible Cloud Object Storage

## storage-server

_Fonte: `wiki/_integration/archive/storage-server.md`_


---

## Fonte: `docs/wiki/topics/user-research.md`

---
title: "Topic user-research"
type: digest
status: active
qmd: "digest ceiling 100 user-research"
---

# Topic user-research

Sintesi automatica di 3 documenti (chiave `user-research`).

## Job Module - User Research

_Fonte: `user-research-2.md`_

# Job Module - User Research

**Module:** Job  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

title: "USER RESEARCH"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "USER RESEARCH"
issues: []
discussions: []
## Research Goals

1. Understand job processing pain points
2. Identify monitoring needs
3. Validate reliability requirements
4. Determine operational workflows

---

## Research Questions

| ID | Question | Priority |

## Job Module - User Research

_Fonte: `user-research-3.md`_

# Job Module - User Research

**Module:** Job  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

## Research Goals

1. Understand job processing pain points
2. Identify monitoring needs
3. Validate reliability requirements
4. Determine operational workflows

---

## Research Questions

| ID | Question | Priority |
|----|----------|----------|
| RQ1 | What are current queue pain points? | P0 |
| RQ2 | What monitoring is needed? | P0 |
| RQ3 | What reliability level is required? | P1 |
| RQ4 | How should failures be handled? | P1 |

---

## Methodology

## User Research: Job Module

_Fonte: `user-research.md`_

# User Research: Job Module

## 🔬 Research Goals
Identify user needs for Job functionality.
