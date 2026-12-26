---
title: "Job · Interfaccia"
type: reference
qmd: "Job Interfaccia indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Job · Interfaccia

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [bottlenecks detailed 1](#bottlenecks-detailed-documentation-themes-d76813da40) · `bottlenecks-detailed-documentation-themes.md`
- [business logic overview](#business-logic-overview-08162978a7) · `business-logic-overview.md`
- [Job: mai Filament*, sempre XotBase*](#xotbase-never-extend-filament-3208a4e383) · `concepts/xotbase-never-extend-filament.md`
- [conflict resolution 1](#conflict-resolution-documentation-themes-d3efb5b59f) · `conflict-resolution-documentation-themes.md`
- [filament 4x compatibility](#filament-4x-compatibility-535cd21325) · `filament-4x-compatibility.md`
- [filament 5x compatibility](#filament-5x-compatibility-cacb8a85f4) · `filament-5x-compatibility.md`
- [filament best practices 1](#filament-best-practices-documentation-themes-f1918a4fcc) · `filament-best-practices-documentation-themes.md`
- [filament best practices](#filament-best-practices-390db8a19d) · `filament-best-practices.md`
- [Dove si configura la tabella di una Resource Filament](#filament-table-architecture-6fd8db3506) · `filament-table-architecture.md`
- [filament version](#filament-version-da0eaa2acc) · `filament-version.md`
- [filament widget implementation](#filament-widget-implementation-3962cf7733) · `filament-widget-implementation.md`
- [filament](#filament-d8de7d19cd) · `filament.md`
- [filament 4x compatibility](#filament-4x-compatibility-38a0b13578) · `filament_4x_compatibility.md`
- [lang link 1](#lang-link-documentation-themes-7c2a95d7b3) · `lang-link-documentation-themes.md`
- [migration filament](#migration-filament-c0862b262b) · `migration-filament.md`
- [migrazione filament](#migrazione-filament-73d39e7ad7) · `migrazione-filament.md`
- [module job 1](#module-job-documentation-themes-c49784e019) · `module-job-documentation-themes.md`
- [performance](#performance-4bbada0061) · `packages/performance.md`
- [bottlenecks](#bottlenecks-47e430327f) · `performance/bottlenecks.md`
- [Performance Optimization: Module Job](#performance-optimization-8c37e64ed5) · `performance-optimization.md`
- [Filament dup: risorse esterne](#filament-dup-8c2658686e) · `raw/notes/filament-dup.md`
- [schedule 1](#schedule-documentation-themes-shared-2c93588b49) · `schedule-documentation-themes-shared.md`
- [schedule 1 1](#schedule-documentation-themes-4c9b6677fd) · `schedule-documentation-themes.md`
- [storage server 1](#storage-server-documentation-themes-c789231cc9) · `storage-server-documentation-themes.md`
- [bottlenecks detailed 1](#bottlenecks-detailed-documentation-themes-d0be067a63) · `wiki/bottlenecks-detailed-documentation-themes.md`

<a id="bottlenecks-detailed-documentation-themes-d76813da40"></a>

## bottlenecks detailed 1

Fonte `bottlenecks-detailed-documentation-themes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "bottlenecks detailed 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "bottlenecks detailed 1"
issues: []
discussions: []
module: theme
topic: bottlenecks-detailed-1
canonical: ../../../Themes/docs/shared-components/bottlenecks-detailed-1.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/bottlenecks-detailed-1.md


<a id="business-logic-overview-08162978a7"></a>

## business logic overview

Fonte `business-logic-overview.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "business logic overview"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "business logic overview"
issues: []
discussions: []
module: theme
topic: business-logic-overview
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="xotbase-never-extend-filament-3208a4e383"></a>

## Job: mai Filament*, sempre XotBase*

Fonte `concepts/xotbase-never-extend-filament.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Job: mai Filament*, sempre XotBase*"
type: concept
module: Job
tags: [job, filament, xotbase, architecture]
created: 2026-07-16
updated: 2026-07-16
qmd: "Job filament never extend Filament class XotBase mirror path"
related:
  - ../../../../../docs/wiki/rules/xotbase-critical-rules.md
  - ../../../../../docs/wiki/rules/xot-base-filament-widgets.md
  - ../../../../../docs/wiki/memories/xotbase-never-extend-filament.md
status: draft
~~~

</details>

# Mai `Filament\*`: sempre `Modules\Xot\Filament\...\XotBase*`

Bridge on-demand. Contenuto canonico: [docs/wiki/rules/xotbase-critical-rules.md](../../../../../docs/wiki/rules/xotbase-critical-rules.md).

## Zen (riassunto)

Nessuna classe in `Modules/Job` estende una classe `Filament\...` direttamente.
Si estende sempre lo "specchio" in `Modules\Xot\Filament\...` allo stesso
percorso relativo (es. `Filament\Tables\Columns\ViewColumn` ->
`Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn`). Se manca il
mirror, va creato in Xot prima di usarlo qui, mai come scorciatoia nel modulo.

Non pre-caricare questo file: leggi la fonte canonica solo quando il task lo richiede.


<a id="conflict-resolution-documentation-themes-d3efb5b59f"></a>

## conflict resolution 1

Fonte `conflict-resolution-documentation-themes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "conflict resolution 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflict resolution 1"
issues: []
discussions: []
module: theme
topic: conflict-resolution-1
canonical: ../../../Themes/docs/shared-components/conflict-resolution-1.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/conflict-resolution-1.md


<a id="filament-4x-compatibility-535cd21325"></a>

## filament 4x compatibility

Fonte `filament-4x-compatibility.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament 4x compatibility"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament 4x compatibility"
issues: []
discussions: []
module: theme
topic: filament-4x-compatibility
canonical: ../../../Themes/docs/shared-components/algolia-docsearch-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/algolia-docsearch-Modules.md


<a id="filament-5x-compatibility-cacb8a85f4"></a>

## filament 5x compatibility

Fonte `filament-5x-compatibility.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament 5x compatibility"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament 5x compatibility"
issues: []
discussions: []
status: draft
~~~

</details>

# Filament 5.x compatibility - modulo Job

**Versione Filament:** v5.2.1

## Stato compatibilità

Il modulo Job è **compatibile** con Filament 5.x. Nessun breaking change funzionale rispetto a Filament 4.x.

## Regole architetturali

Tutte le classi Filament **devono** estendere le classi `XotBase*`:

| Tipo | Classe base |
|------|------------|
| Resource | `XotBaseResource` |
| ListRecords | `XotBaseListRecords` |
| CreateRecord | `XotBaseCreateRecord` |
| EditRecord | `XotBaseEditRecord` |
| ViewRecord | `XotBaseViewRecord` |
| Widget | `XotBaseWidget` |
## Inclusione nei Blade View

Per includere un widget Filament (che è un componente Livewire) all'interno di una vista Blade o di una pagina Folio, **non** usare la sintassi del tag `<livewire:module::widget-name />` a meno che non sia esplicitamente registrato.

La sintassi corretta e sicura per Filament 5.x è l'uso diretto della classe:

```blade
@livewire(\Modules\User\Filament\Widgets\Auth\LoginWidget::class)
```

Questo evita errori di `ComponentNotFoundException` nelle architetture modulari.


## Checklist modulo

- [x] Nessun import diretto da `Filament\*` base classes
- [ ] Verificare compatibilità con Livewire 4.x dopo upgrade
- [ ] Verificare Tailwind CSS 4.1+ dopo upgrade

## Riferimenti

- [Guida upgrade Filament 5 (Xot)](../../Xot/docs/filament-5-upgrade-guide.md)
- [Regole Laraxot per Filament 5 (Xot)](../../Xot/docs/filament-5-laraxot-rules.md)
- [Documentazione ufficiale](https://filamentphp.com/docs/5.x/upgrade-guide)


<a id="filament-best-practices-documentation-themes-f1918a4fcc"></a>

## filament best practices 1

Fonte `filament-best-practices-documentation-themes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament best practices 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament best practices 1"
issues: []
discussions: []
module: theme
topic: filament-best-practices-1
canonical: ../../../Themes/docs/shared-components/filament-best-practices-1.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/filament-best-practices-1.md


<a id="filament-best-practices-390db8a19d"></a>

## filament best practices

Fonte `filament-best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament best practices"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament best practices"
issues: []
discussions: []
module: theme
topic: filament-best-practices
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="filament-table-architecture-6fd8db3506"></a>

## Dove si configura la tabella di una Resource Filament

Fonte `filament-table-architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
title: "Dove si configura la tabella di una Resource Filament"
type: guideline
module: Job
updated: 2026-09-01
qmd: "tabella filament resource table class getTableFilters XotBaseResourceTable HasXotTable list page job"
status: draft
~~~

</details>

# La tabella si configura nella Table class, non nella pagina

Vale per ogni Resource di questo modulo.

## La regola

Colonne, filtri e azioni di una Resource stanno in
`app/Filament/Resources/<Nome>Resource/Tables/<Plurale>Table.php`, che estende
`Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable`.

**Non** nella pagina `Pages/List<Plurale>.php`. Quello che scrivi li' dentro non viene
letto da nessuno.

```php
namespace Modules\Job\Filament\Resources\FooResource\Tables;

use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

class FoosTable extends XotBaseResourceTable
{
    /** @return array<string, Column> */
    public function getTableColumns(): array { return [...]; }

    /** @return array<string|int, BaseFilter> */
    public function getTableFilters(): array { return [...]; }
}
```

## Il percorso, per intero

```
List<Plurale>  (estende XotBaseListRecords)
  -> Filament: ListRecords::table()
    -> <Nome>Resource::table()            (XotBaseResource)
      -> ::getTableClass()                risolve <Plurale>Table
        -> XotBaseResourceTable::configure()
          -> HasXotTable::table()          legge getTableColumns/Filters/Actions
```

`XotBaseListRecords` **non usa** `HasXotTable`. Se lo usasse, definirebbe `table()` sulla
pagina, e in Filament il `table()` della pagina vince su quello della Resource: la Table
class non verrebbe mai eseguita. E' esattamente quello che succedeva fino al 1 settembre
2026, con 166 classi `*Table` scritte e mai chiamate.

## I nomi dei metodi non hanno prefisso

Si chiamano `getTableColumns()`, `getTableFilters()`, `getTableActions()`,
`getTableBulkActions()`, `getTableHeaderActions()`, `getTableHeading()`,
`getTableEmptyStateActions()`, `getTableFiltersLayout()`,
`getTableRecordActionsPosition()`, e: sulla sola `XotBaseResourceTable` -
`getTableSortColumn()` / `getTableSortDirection()`.

**Il nome dell'hook decide quanta impalcatura serve.** Tre casi:

| Il nome è… | Esito | Esempio |
|---|---|---|
| libero in Filament | `table()` lo chiama e basta | `getTableFiltersLayout()` |
| occupato da un metodo `@deprecated` | serve un resolver a reflection, per non far scattare `method.deprecated` | `getTableFilters()`, `getTableActions()` |
| occupato da un metodo **vivo del contratto** `HasTable` | dichiararlo nel trait rompe il framework | `getTableSortColumn()` |

Il terzo caso è il più insidioso: i metodi di un trait vincono su quelli ereditati dalla
classe padre, quindi un `getTableSortColumn()` nel trait sostituirebbe l'accessor che
Filament usa per leggere lo stato di sort corrente (`$tableSort`), e il click
sull'intestazione di colonna smetterebbe di funzionare. Per questo quei due hook stanno
**solo su `XotBaseResourceTable`**, che non implementa `HasTable`; relation manager e
widget, che invece lo implementano, usano il default privato del trait.

**Niente costanti hardcoded dentro `table()`.** Ogni scelta di configurazione passa da un
hook: il trait fornisce il default, la Table class lo cambia sovrascrivendo il metodo,
senza dover riscrivere `table()`. Un `->filtersLayout(FiltersLayout::AboveContent)` scritto
inline non e' un default, e' un muro: obbliga a duplicare tutto `table()` per cambiare una
riga.

**Niente `array_values()` sui risultati degli hook.** Filament reindicizza da solo
(`foreach (Arr::wrap($actions) as $action) { ...[] = $action; }`), quindi le chiavi
stringa degli array associativi non danno fastidio: normalizzare al chiamante e' rumore
ripetuto a ogni riga.

**`getXotTableFilters()` e i suoi fratelli non esistono piu'.** Erano nati per non
collidere con i metodi omonimi e deprecati di `Filament\Resources\Pages\ListRecords`,
quando il trait stava sulla pagina. Da quando sta solo su `XotBaseResourceTable`: che e'
una classe normale, non una pagina Filament: la collisione non c'e' e il prefisso non ha
piu' ragione di esistere.

Il prefisso non era neutro: `table()` chiamava il nome prefissato mentre le sottoclassi
overridavano quello semplice, quindi ogni override veniva **ignorato in silenzio**. Nessun
errore, nessun warning, nessun test rosso: solo filtri che non compaiono.

## Il nome della Table class

`getTableClass()` prova due candidati, in quest'ordine:

1. dal **model**: `Str::plural(class_basename(getModel())).'Table'`;
2. dalla **Resource**: `Str::plural(<Resource senza il suffisso Resource>).'Table'`.

Il secondo esiste perche' i file seguono la Resource e non sempre il model: `PesiResource`
ha `PesisTable` ma il suo model e' `Peso`, e `SettlementResource` non dichiara `$model`
affatto. Senza quel candidato si finiva nel fallback per model, che su alcune Resource
restituiva la Table class **di un altro modulo**.

Se nessuno dei due esiste, `getTableClass()` alza `LogicException`: una Resource senza
Table class non degrada a tabella vuota, va in errore. Il contratto e' tenuto da
`Modules/Xot/tests/Unit/ListPageHasTableClassTest.php`, che percorre tutte le list page
concrete del progetto.

## Come accorgersi che si sta sbagliando

Il sintomo e' sempre lo stesso: **la pagina si apre, la tabella c'e', i filtri no**.
Nessun errore da nessuna parte.

```bash
# la Table class che verra' usata davvero
php artisan tinker --execute="echo <Nome>Resource::getTableClass();"
```

Se quello che vedi a schermo non corrisponde a quel file, stai modificando il file
sbagliato.

## Storia, per non ripeterla

- **19 agosto 2026**: rename da `getTableX()` a `getXotTableX()` per schivare la
  deprecazione Filament. Fatto solo dentro `table()`: le sottoclassi restano al nome
  vecchio e diventano mute. `getTableColumns` fu l'unico salvato, con un adapter a
  reflection.
- **1 settembre 2026**: segnalazione utente: i filtri non compaiono su
  `/indennitaresponsabilita/admin/scheda-dips`. La catena reale passava per
  `BaseListSchedas::getTableFilters()`, col nome vecchio.
- **1 settembre 2026**: `use HasXotTable;` tolto da `XotBaseListRecords`, prefisso `Xot`
  rimosso dai nomi, candidato per-Resource in `getTableClass()`, test di regressione.


<a id="filament-version-da0eaa2acc"></a>

## filament version

Fonte `filament-version.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament version"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament version"
issues: []
discussions: []
status: draft
~~~

</details>

# Filament Version Declaration: Job

**Current Version**: Filament v5 (Livewire v4 + Schemas)

This module/theme is developed against **Filament v5**.

All resources, forms, tables, infolists, widgets and actions must follow the v5 + XotBase patterns documented in:

- `docs/wiki/rules/filament-rules-summary.md`
- `docs/wiki/memories/filament-version-policy.md`
- `laravel/Modules/Xot/docs/filament-5-laraxot-rules.md`

**Legacy v4 documents** in this folder (if any) are historical only and must not be used as current reference.

**Last verified**: 2026-05-21

**Firmato:** Cursor Agent (Composer): template propagato ai package `docs/`


<a id="filament-widget-implementation-3962cf7733"></a>

## filament widget implementation

Fonte `filament-widget-implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament widget implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament widget implementation"
issues: []
discussions: []
module: theme
topic: filament-widget-implementation
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="filament-d8de7d19cd"></a>

## filament

Fonte `filament.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament"
issues: []
discussions: []
status: draft
~~~

</details>

https://gitlab.com/amvisor/filament-failed-jobs/-/blob/master/src/FilamentFailedJobsServiceProvider.php

https://github.com/croustibat/filament-jobs-monitor

https://medium.com/@laravelprotips/laravel-filament-top-12-plugins-simplified-with-demonstrations-a87aa3b63a6d


<a id="filament-4x-compatibility-38a0b13578"></a>

## filament 4x compatibility

Fonte `filament_4x_compatibility.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament 4x compatibility"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament 4x compatibility"
issues: []
discussions: []
module: theme
topic: filament_4x_compatibility
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="lang-link-documentation-themes-7c2a95d7b3"></a>

## lang link 1

Fonte `lang-link-documentation-themes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "lang link 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang link 1"
issues: []
discussions: []
module: theme
topic: lang-link-1
canonical: ../../../Themes/docs/shared-components/lang-link-1-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/lang-link-1-Modules.md


<a id="migration-filament-c0862b262b"></a>

## migration filament

Fonte `migration-filament.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "migration filament"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "migration filament"
issues: []
discussions: []
module: theme
topic: migration-filament
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="migrazione-filament-73d39e7ad7"></a>

## migrazione filament

Fonte `migrazione-filament.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "migrazione filament"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "migrazione filament"
issues: []
discussions: []
module: theme
topic: migrazione-filament
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="module-job-documentation-themes-c49784e019"></a>

## module job 1

Fonte `module-job-documentation-themes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "module job 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "module job 1"
issues: []
discussions: []
module: theme
topic: module-job-1
canonical: ../../../Themes/docs/shared-components/module-job-documentation-themes.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/module-job-documentation-themes.md


<a id="performance-4bbada0061"></a>

## performance

Fonte `packages/performance.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "performance"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "performance"
issues: []
discussions: []
status: draft
~~~

</details>

### Versione HEAD

### Versione HEAD

## Collegamenti tra versioni di performance.md
* [performance.md](laravel/vendor/spatie/laravel-data/docs/advanced-usage/performance.md)
* [performance.md](../../../xot/docs/features/performance.md)
* [performance.md](../../../xot/docs/packages/performance.md)
* [performance.md](../../../xot/docs/roadmap/architecture/performance.md)
* [performance.md](../../../ui/docs/standards/performance.md)
* [performance.md](../../../../Lang/docs/wiki/reference/raccolta-interfaccia.md#performance-4bbada0061)
* [performance.md](../../../job/docs/packages/performance.md)
* [performance.md](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-b.md#performance-37a628175c)

### Versione Incoming

---
### Versione Incoming

---


<a id="bottlenecks-47e430327f"></a>

## bottlenecks

Fonte `performance/bottlenecks.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "bottlenecks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "bottlenecks"
issues: []
discussions: []
status: draft
~~~

</details>

# Job Module Performance Bottlenecks

## Queue Management

### 1. Job Dispatching
File: `app/Services/JobDispatchService.php`

**Bottlenecks:**
- Dispatching non ottimizzato
- Code non bilanciate
- Priorità non gestite

**Soluzioni:**
```php
// 1. Dispatch intelligente
public function dispatchJob($job) {
    return $job->onQueue(
            $this->determineOptimalQueue($job)
        )->delay(
            $this->calculateDelay($job)
        );
}

// 2. Queue balancing
protected function balanceQueues() {
    return $this->queues
        ->sortByDesc('load')
        ->each(fn($queue) =>
            $this->redistributeJobs($queue)
        );
}
```

### 2. Job Processing
File: `app/Services/JobProcessingService.php`

**Bottlenecks:**
- Processing sincrono
- Memoria eccessiva
- Retry logic non ottimizzata

**Soluzioni:**
```php
// 1. Processing ottimizzato
class BatchJobProcessor implements ShouldQueue {
    public function handle() {
        return $this->jobs
            ->chunk(100)
            ->each(fn($chunk) =>
                $this->processJobChunk($chunk)
            );
    }
}

// 2. Retry intelligente
protected function handleFailedJob($job) {
    return retry(3, function() use ($job) {
        return $this->processJob($job);
    }, $this->calculateBackoff($job));
}
```

## Job Monitoring

### 1. Job Tracking
File: `app/Services/JobTrackingService.php`

**Bottlenecks:**
- Tracking continuo
- Storage inefficiente
- Query non ottimizzate

**Soluzioni:**
```php
// 1. Tracking ottimizzato
public function trackJob($job) {
    return Cache::tags(['job_tracking'])
        ->remember("job_{$job->id}",
            now()->addMinutes(30),
            fn() => $this->getJobStatus($job)
        );
}

// 2. Storage efficiente
protected function storeJobMetrics($metrics) {
    return DB::table('job_metrics')
        ->insertOrIgnore(
            collect($metrics)
                ->chunk(100)
                ->all()
        );
}
```

## Failed Jobs

### 1. Failed Job Handling
File: `app/Services/FailedJobService.php`

**Bottlenecks:**
- Retry sincrono
- Cleanup non ottimizzato
- Notifiche bloccanti

**Soluzioni:**
```php
// 1. Retry asincrono
public function retryFailedJobs() {
    return DB::table('failed_jobs')
        ->lazyById(1000)
        ->through(fn($job) =>
            $this->queueJobRetry($job)
        );
}

// 2. Cleanup efficiente
protected function cleanupOldJobs() {
    return DB::table('failed_jobs')
        ->where('failed_at', '<', now()->subDays(7))
        ->lazyById(1000)
        ->each(fn($job) =>
            $this->removeJob($job)
        );
}
```

## Monitoring Recommendations

### 1. Performance Metrics
Monitorare:
- Queue length
- Processing time
- Failure rate
- Memory usage

### 2. Alerting
Alert per:
- Queue backup
- High failure rate
- Memory issues
- Stuck jobs

### 3. Logging
Implementare:
- Job logging
- Error tracking
- Performance profiling
- Queue monitoring

## Immediate Actions

1. **Implementare Caching:**
   ```php
   // Cache per job status
   public function getJobStatus($id) {
       return Cache::tags(['jobs'])
           ->remember("status_{$id}",
               now()->addMinutes(5),
               fn() => $this->fetchStatus($id)
           );
   }
   ```

2. **Ottimizzare Code:**
   ```php
   // Code ottimizzate
   public function optimizeQueues() {
       return $this->queues
           ->each(fn($queue) =>
               $this->balanceQueue($queue)
           );
   }
   ```

3. **Gestione Memoria:**
   ```php
   // Gestione efficiente memoria
   public function processJobBatch() {
       return LazyCollection::make(function () {
           yield from $this->getPendingJobs();
       })->chunk(100)
         ->each(fn($chunk) =>
             $this->processChunk($chunk)
         );
   }
   ```
### Versione HEAD

### Versione HEAD

## Collegamenti tra versioni di bottlenecks.md
* [bottlenecks.md](../../../Gdpr/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../xot/docs/bottlenecks.md)
* [bottlenecks.md](../../../xot/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../xot/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../../User/docs/wiki/reference/raccolta-storie-e-requisiti.md#bottlenecks-0674073caf)
* [bottlenecks.md](../../../ui/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../../../Lang/docs/wiki/reference/raccolta-interfaccia.md#bottlenecks-47e430327f)
* [bottlenecks.md](../../../job/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../../../Media/docs/wiki/reference/raccolta-interfaccia.md#bottlenecks-47e430327f)
* [bottlenecks.md](../../../patient/docs/roadmap/bottlenecks.md)

### Versione Incoming

---
### Versione Incoming

---


<a id="performance-optimization-8c37e64ed5"></a>

## Performance Optimization: Module Job

Fonte `performance-optimization.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "performance optimization"
issues: []
discussions: []
title: "Performance Optimization: Module Job"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [performance, optimization, tokens, context]
related:
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
~~~

</details>

# Performance Optimization: Module **Job**

## Ottimizzazioni Applicate

### 1. On-Demand Loading (principale)

**Prima**: Bootstrap caricava tutte le rules (50K+ token)
**Dopo**: Carico solo what's needed (~2K startup)

\`\`\`diff
- 150+ rules embeddate in AGENTS.md
+ 0 rules embeddate: tutte on-demand
\`\`\`

### 2. Cache Esterna al Repo

\`\`\`diff
- .cache/ (8KB nel repo)
+ ~/.cache/qmd-cache/ (fuori da git)
\`\`\`

**Risultato**:
- Clone più veloce (nessuna cache da scaricare)
- Git history pulito
- Nessun rischio di commit cache

### 3. Node Modules Puliti

\`\`\`diff
- bashscripts/ai/.agents/node_modules/ (58MB)
+ laravel/node_modules/ (singola installazione)
\`\`\`

### 4. Wiki Indici Locali

Ogni modulo ha i propri `rules/skills/commands/memories/INDEX.md`:
- Ricerca più rapida (scope limitato)
- Context rilevante per il modulo
- Non mischia contenuti eterogenei

## Metriche Attuali

| Metric | Before | After |
|--------|--------|-------|
| **Token startup** | ~50,000 | ~2,000 |
| **Context usage** | 90% | 60-70% |
| **Ricerca regole** | 500ms (grep) | 30ms (qmd) |
| **Repo size** | +58MB | -58MB |
| **Cache in git** | 8KB tracked | 0KB |

## Best Practice per Sviluppatori

### Caricamento Efficiente

\`\`\`python
# ❌ MAI fare così
Read all_rules = Read docs/wiki/rules/*.md  # TOO MANY TOKENS

# ✅ SEMPRE fare così
trigger = detect_task_trigger()
if trigger in trigger_map:
    Read specific_rule = Read docs/wiki/rules/$trigger.md
\`\`\`

### Query QMD Efficienti

\`\`\`bash
# ❌ Troppo generico: risultati enormi
qmd search "form"

# ✅ Specifico: risultati precisi
qmd search "filament form schema conventions"
\`\`\`

### Limitare lo Scope

\`\`\`bash
# Cerca solo nel modulo corrente
qmd search "validation" -c job

# Cerca globalmente (solo se necessario)
qmd search "global validation rules"
\`\`\`

## Prossimi Miglioramenti (TODO)

1. **Auto-index rebuild**: Dopo 500 file changes, `qmd index rebuild`
2. **Hooks pre-task**: Auto-memory sync
3. **Context-mode batch**: Convertire script in batch exec
4. **Permissions allowlist**: .claude/settings.json

## Monitoring

Controlla performance attuali:

\`\`\`bash
# Dimensione cache
du -sh ~/.cache/qmd-cache/

# Token usage (se disponibile)
context-mode ctx-stats
\`\`\`

## Riferimenti

- [Global Performance Guide](../../docs/wiki/concepts/performance-optimization.md)
- [On-Demand Pattern](./ON-DEMAND-PATTERN.md)
- [QMD Setup](./QMD-SETUP.md)

---
*Status: Ottimizzato | Token risparmiati: ~48K per session*


<a id="filament-dup-8c2658686e"></a>

## Filament dup: risorse esterne

Fonte `raw/notes/filament-dup.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "filament dup"
issues: []
discussions: []
title: 'Filament dup: risorse esterne'
module: Job
type: reference
slug: filament-dup
description: 'Elenco di 3 riferimenti esterni raccolti per filament dup, deduplicati e convertiti da un dump di link.'
tags: [migrato-da-txt, job]
converted_from: filament-dup.txt
created: 2026-08-24
updated: 2026-08-24
~~~

</details>

# Filament dup: risorse esterne

> Fonti raccolte durante lo studio dell'argomento. Una fonte vale quando la si
> collega a un punto del codice: leggila, poi trova dove è già applicata.

## Riferimenti

- <https://gitlab.com/amvisor/filament-failed-jobs/-/blob/master/src/FilamentFailedJobsServiceProvider.php>
- <https://github.com/croustibat/filament-jobs-monitor>
- <https://medium.com/@laravelprotips/laravel-filament-top-12-plugins-simplified-with-demonstrations-a87aa3b63a6d>


<a id="schedule-documentation-themes-shared-2c93588b49"></a>

## schedule 1

Fonte `schedule-documentation-themes-shared.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "schedule 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "schedule 1"
issues: []
discussions: []
module: theme
topic: schedule-1
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="schedule-documentation-themes-4c9b6677fd"></a>

## schedule 1 1

Fonte `schedule-documentation-themes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "schedule 1 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "schedule 1 1"
issues: []
discussions: []
module: theme
topic: schedule-1-1
canonical: ../../../Themes/docs/shared-components/schedule-documentation-themes.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/schedule-documentation-themes.md


<a id="storage-server-documentation-themes-c789231cc9"></a>

## storage server 1

Fonte `storage-server-documentation-themes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "storage server 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "storage server 1"
issues: []
discussions: []
module: theme
topic: storage-server-1
canonical: ../../../Themes/docs/shared-components/storage-server-1.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/storage-server-1.md


<a id="bottlenecks-detailed-documentation-themes-d0be067a63"></a>

## bottlenecks detailed 1

Fonte `wiki/bottlenecks-detailed-documentation-themes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: bottlenecks-detailed-1
canonical: ../../../Themes/docs/shared-components/bottlenecks-detailed-1.md
title: "bottlenecks detailed 1"
type: note
updated: 2026-10-08
tags: [docs, job, wiki]
qmd: "bottlenecks detailed 1 job"
status: superseded
superseded_by: ../bottlenecks-detailed-documentation-themes.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/bottlenecks-detailed-1.md
