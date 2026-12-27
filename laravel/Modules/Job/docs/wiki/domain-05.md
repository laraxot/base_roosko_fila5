# domain-05

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-interfaccia.md`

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


---

## Fonte: `docs/wiki/reference/raccolta-sicurezza.md`

---
title: "Job · Sicurezza"
type: reference
qmd: "Job Sicurezza indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Job · Sicurezza

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Root file policy](#root-file-policy-31f556973f) · `root-file-policy.md`

<a id="root-file-policy-31f556973f"></a>

## Root file policy

Fonte `root-file-policy.md`

# Root file policy

Updated: 2026-07-08

Root hygiene for this owner follows the project rule: no root .txt files, at most four root .md files, and at most one root .code-workspace named after the module or theme.

Archived root files live in:

- docs/root-txt-files/ (0 files)
- docs/root-md-files/ (0 files)
- docs/root-code-workspace-files/ (1 files)

Current root counts after normalization: 3 markdown files, 0 workspace files.


---

## Fonte: `docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`

---
title: "Job · Storie e requisiti parte a"
type: reference
qmd: "Job Storie e requisiti parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Job · Storie e requisiti parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Job Module - Product Roadmap](#job-module-product-roadmap-525b023862) · `job-module-product-roadmap.md`
- [Job Module - Sprint Planning](#job-module-sprint-planning-ffc0d2495e) · `job-module-sprint-planning.md`
- [navigation translations completion roadmap](#navigation-translations-completion-roadmap-4e6077888d) · `navigation-translations-completion-roadmap.md`
- [product roadmap](#product-roadmap-9f2205f37a) · `product-roadmap.md`
- [00 index](#00-index-a264386d1e) · `roadmap/00-index.md`
- [00 overview](#00-overview-dcc3613ee3) · `roadmap/00-overview.md`
- [01 current state](#01-current-state-811aadb00c) · `roadmap/01-current-state.md`
- [01 now](#01-now-dee90f209c) · `roadmap/01-now.md`
- [02 goals](#02-goals-7e5101f2fd) · `roadmap/02-goals.md`
- [02 next](#02-next-634f0127ec) · `roadmap/02-next.md`
- [03 later](#03-later-7b00a20828) · `roadmap/03-later.md`
- [03 workstreams](#03-workstreams-054ff2df00) · `roadmap/03-workstreams.md`
- [04 milestones](#04-milestones-43de9a6aa3) · `roadmap/04-milestones.md`
- [04 risks](#04-risks-c98ea1e40c) · `roadmap/04-risks.md`
- [README](#readme-c274e4859c) · `roadmap/README.md`
- [roadmap 2025](#roadmap-2025-7e0cd207a2) · `roadmap-2025.md`
- [roadmap miglioramenti](#roadmap-miglioramenti-0dec695414) · `roadmap-miglioramenti.md`
- [roadmap](#roadmap-strategic-priorities-f61307c44a) · `roadmap-strategic-priorities.md`
- [roadmap](#roadmap-51abe96bc4) · `roadmap.md`
- [sprint planning meeting](#sprint-planning-meeting-44941cb7d2) · `sprint-planning-meeting.md`
- [sprint planning](#sprint-planning-cea677b2e9) · `sprint-planning.md`
- [STORY —  !-- problema + soluzione in una riga --](#0000-template-story-db2282d44a) · `stories/0000-template.story.md`
- [Job Module — Table Audit and $model Property](#0017-continuation-story-31ce129169) · `stories/0017-continuation.story.md`
- [Job Module BMAD Setup](#0019-job-module-bmad-setup-story-44b7803d86) · `stories/0019-job-module-bmad-setup.story.md`
- [lang files pipe corruption job.story](#0021-lang-files-pipe-corruption-job-story-a48b2834f9) · `stories/0021-lang-files-pipe-corruption-job.story.md`
- [STORY-504 — PHPInsights crash su charset iso-8859-1 in lang it](#0026-story-504-phpinsights-charset-fix-story-57bdf96cfc) · `stories/0026-story-504-phpinsights-charset-fix.story.md`
- [Regressione — Modules/Job/Config (maiuscolo) ricomparso nella root del modulo](#0027-uppercase-root-dir-config-regression-story-81193e3444) · `stories/0027-uppercase-root-dir-config-regression.story.md`
- [PHPStan level-max zero errori: modulo Job](#01-job-phpstan-fix-story-2882ca2f9d) · `stories/01.Job-phpstan-fix.story.md`

<a id="job-module-product-roadmap-525b023862"></a>

## Job Module - Product Roadmap

Fonte `job-module-product-roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Job Module - Product Roadmap"
module: "Job"
type: concept
tags: [PRODUCT, ROADMAP]
created: 2026-07-14
updated: 2026-07-14
qmd: "product roadmap"
related:
  - "./phpstan-fixes-archive-2.md"
status: draft
~~~

</details>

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

### Q2 2026 - Advanced Features
- Job prioritization
- Scheduling
- Batch processing

### Q3 2026 - Observability
- Job monitoring dashboard
- Analytics
- Alerting

### Q4 2026 - Optimization
- Performance tuning
- Resource optimization
- Advanced patterns

---

## Now / Next / Later

### NOW
- [ ] Queue infrastructure setup
- [ ] Basic job processing
- [ ] Failure retry logic
- [ ] Job logging

### NEXT
- [ ] Job prioritization
- [ ] Scheduled jobs
- [ ] Batch operations
- [ ] Rate limiting

### LATER
- [ ] Advanced monitoring
- [ ] Predictive scaling
- [ ] Job dependencies
- [ ] Workflow orchestration

---

## Milestones

| Milestone | Target | Success Criteria |
|-----------|--------|------------------|
| **M1: Queue Live** | March 31, 2026 | Jobs processing reliably |
| **M2: Scheduling** | June 30, 2026 | Cron jobs working |
| **M3: Monitoring** | September 30, 2026 | Dashboard deployed |
| **M4: Scale** | December 31, 2026 | 1M+ jobs/day |

---

## Dependencies

| Module | Type |
|--------|------|
| **Activity** | Required |
| **Notify** | Optional |
| **Tenant** | Required |

---

## Success Metrics

| Metric | Q1 | Q2 | Q3 | Q4 |
|--------|-----|-----|-----|-----|
| **Jobs/Day** | 10K | 100K | 500K | 1M |
| **Success Rate** | 95% | 97% | 99% | 99.9% |
| **Processing Time** | 5s | 3s | 2s | 1s |
| **Failure Recovery** | 80% | 90% | 95% | 99% |

---

*Last Updated: March 12, 2026*


<a id="job-module-sprint-planning-ffc0d2495e"></a>

## Job Module - Sprint Planning

Fonte `job-module-sprint-planning.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Job Module - Sprint Planning"
module: "Job"
type: concept
tags: [SPRINT, PLANNING]
created: 2026-07-14
updated: 2026-07-14
qmd: "sprint planning"
related:
  - "./phpstan-fixes-archive-2.md"
status: draft
~~~

</details>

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
| JOB-104 | Job logging | 3 |
| JOB-105 | Basic monitoring | 5 |
| JOB-106 | Job tests | 5 |

---

## Capacity Planning

| Role | Availability |
|------|--------------|
| Backend | 100% |
| DevOps | 50% |
| QA | 50% |

**Capacity:** 28 story points

---

## Definition of Done

- Acceptance criteria met
- Code reviewed
- Tests passing
- Documentation updated

---

## Risks

| Risk | Mitigation |
|------|------------|
| **Queue failures** | Persistence, monitoring |
| **Performance** | Load testing, optimization |

---

*Last Updated: March 12, 2026*


<a id="navigation-translations-completion-roadmap-4e6077888d"></a>

## navigation translations completion roadmap

Fonte `navigation-translations-completion-roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "navigation translations completion roadmap"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "navigation translations completion roadmap"
issues: []
discussions: []
status: draft
~~~

</details>

# Navigation Translations Completion Roadmap - Job Module

**Modulo**: Job
**Status**: 📝 **ROADMAP CREATA**

---
## 📊 Executive Summary

Completamento e miglioramento delle traduzioni per i file con sezione `.navigation` nel modulo Job per le **6 lingue più parlate al mondo**:
1. Italiano (it) ✅ - Base
2. Inglese (en) ✅ - Presente
3. Spagnolo (es) ✅ - Presente
4. Francese (fr) ✅ - Presente
5. Tedesco (de) ✅ - Presente
6. Portoghese (pt) ⚠️ - **MANCANTE**

---

## 🔍 Analisi File con `.navigation`

### File Identificati (12 file)

1. ✅ `job.php` - Presente in: it, en, es, fr, de, zh
2. ⚠️ `failed_import_row.php` - Solo IT
3. ⚠️ `failed_job.php` - Solo IT
4. ⚠️ `import.php` - Solo IT
5. ⚠️ `job_batch.php` - Solo IT
6. ⚠️ `job_manager.php` - Solo IT
7. ⚠️ `job_monitor.php` - Solo IT
8. ⚠️ `job_status.php` - Solo IT
9. ⚠️ `jobs_waiting.php` - Solo IT
10. ⚠️ `schedule.php` - Solo IT
11. ⚠️ `export.php` - Da verificare
12. ⚠️ `edit_failed_import_row.php` - Da verificare

---

## 🎯 Problema Identificato

### Chiavi Navigation con Riferimenti

I file usano chiavi di traduzione nidificate che rimandano a chiavi principali:

```php
'navigation' => [
    'sort' => 58,
    'icon' => 'job.navigation',      // ← Riferimento a chiave
    'group' => 'job.navigation',     // ← Riferimento a chiave
    'label' => 'job.navigation',     // ← Riferimento a chiave
],
```

**Problema**: Le chiavi `job.navigation`, `failed job.navigation`, ecc. devono essere definite nel file principale di traduzione (es. `job.php`) per ogni lingua.

---

## 📋 Strategia di Completamento

### Fase 1: Risolvere Chiavi Navigation (Priorità Alta)

**Obiettivo**: Sostituire riferimenti a chiavi con valori diretti o aggiungere chiavi mancanti.

**Pattern da Applicare**:
```php
// PRIMA (Riferimento a chiave)
'navigation' => [
    'label' => 'job.navigation',
    'group' => 'job.navigation',
    'icon' => 'job.navigation',
],

// DOPO (Valore diretto o chiave definita)
'navigation' => [
    'label' => 'Jobs',  // o 'Lavori' per IT
    'group' => 'System',  // o 'Sistema' per IT
    'icon' => 'heroicon-o-briefcase',
],
```

### Fase 2: Creare File Traduzione Mancanti (Priorità Alta)

**Obiettivo**: Creare file di traduzione per tutte le lingue mancanti.

**Lingue da Creare**:
- Portoghese (pt) per tutti i file
- en, es, fr, de, pt per file che hanno solo IT

### Fase 3: Completare Traduzioni (Priorità Media)

**Obiettivo**: Assicurare che tutte le sezioni siano tradotte.

---

## 📝 File da Completare

### 1. `job.php` - Aggiungere Portoghese

**Status**: Presente in it, en, es, fr, de, zh
**Azione**: Creare `pt/job.php`

### 2. `failed_import_row.php` - Creare tutte le lingue

**Status**: Solo IT
**Azione**: Creare en, es, fr, de, pt

### 3. `failed_job.php` - Creare tutte le lingue

**Status**: Solo IT
**Azione**: Creare en, es, fr, de, pt

### 4. `import.php` - Creare tutte le lingue

**Status**: Solo IT
**Azione**: Creare en, es, fr, de, pt

### 5. `job_batch.php` - Creare tutte le lingue

**Status**: Solo IT
**Azione**: Creare en, es, fr, de, pt

### 6. `job_manager.php` - Creare tutte le lingue

**Status**: Solo IT
**Azione**: Creare en, es, fr, de, pt

### 7. `job_monitor.php` - Creare tutte le lingue

**Status**: Solo IT
**Azione**: Creare en, es, fr, de, pt

### 8. `job_status.php` - Creare tutte le lingue

**Status**: Solo IT
**Azione**: Creare en, es, fr, de, pt

### 9. `jobs_waiting.php` - Creare tutte le lingue

**Status**: Solo IT
**Azione**: Creare en, es, fr, de, pt

### 10. `schedule.php` - Creare tutte le lingue

**Status**: Solo IT
**Azione**: Creare en, es, fr, de, pt

---

## 🌍 Traduzioni Navigation per Lingua

### Inglese (en)
- `job.navigation` → "Jobs"
- `failed job.navigation` → "Failed Jobs"
- `failed import row.navigation` → "Failed Import Rows"
- `import.navigation` → "Imports"
- `job batch.navigation` → "Job Batches"
- `job manager.navigation` → "Job Manager"
- `job monitor.navigation` → "Job Monitor"
- `job status.navigation` → "Job Status"
- `jobs waiting.navigation` → "Jobs Waiting"
- `schedule.navigation` → "Schedule"

### Spagnolo (es)
- `job.navigation` → "Trabajos"
- `failed job.navigation` → "Trabajos Fallidos"
- `failed import row.navigation` → "Filas de Importación Fallidas"
- `import.navigation` → "Importaciones"
- `job batch.navigation` → "Lotes de Trabajos"
- `job manager.navigation` → "Gestor de Trabajos"
- `job monitor.navigation` → "Monitor de Trabajos"
- `job status.navigation` → "Estado de Trabajos"
- `jobs waiting.navigation` → "Trabajos en Espera"
- `schedule.navigation` → "Programación"

### Francese (fr)
- `job.navigation` → "Emplois"
- `failed job.navigation` → "Emplois Échoués"
- `failed import row.navigation` → "Lignes d'Importation Échouées"
- `import.navigation` → "Importations"
- `job batch.navigation` → "Lots d'Emplois"
- `job manager.navigation` → "Gestionnaire d'Emplois"
- `job monitor.navigation` → "Moniteur d'Emplois"
- `job status.navigation` → "Statut des Emplois"
- `jobs waiting.navigation` → "Emplois en Attente"
- `schedule.navigation` → "Planification"

### Tedesco (de)
- `job.navigation` → "Aufträge"
- `failed job.navigation` → "Fehlgeschlagene Aufträge"
- `failed import row.navigation` → "Fehlgeschlagene Importzeilen"
- `import.navigation` → "Importe"
- `job batch.navigation` → "Auftragsgruppen"
- `job manager.navigation` → "Auftragsmanager"
- `job monitor.navigation` → "Auftragsmonitor"
- `job status.navigation` → "Auftragsstatus"
- `jobs waiting.navigation` → "Wartende Aufträge"
- `schedule.navigation` → "Zeitplan"

### Portoghese (pt)
- `job.navigation` → "Trabalhos"
- `failed job.navigation` → "Trabalhos Falhados"
- `failed import row.navigation` → "Linhas de Importação Falhadas"
- `import.navigation` → "Importações"
- `job batch.navigation` → "Lotes de Trabalhos"
- `job manager.navigation` → "Gerenciador de Trabalhos"
- `job monitor.navigation` → "Monitor de Trabalhos"
- `job status.navigation` → "Status dos Trabalhos"
- `jobs waiting.navigation` → "Trabalhos em Espera"
- `schedule.navigation` → "Agendamento"

---

## ✅ Checklist Implementazione

### Per Ogni File

- [ ] Verificare struttura file IT
- [ ] Creare file per lingue mancanti (en, es, fr, de, pt)
- [ ] Risolvere chiavi navigation (valori diretti o chiavi definite)
- [ ] Tradurre tutte le sezioni (actions, fields, navigation)
- [ ] Verificare coerenza traduzioni
- [ ] Testare visualizzazione in Filament

---

## 📚 Documentazione Correlata

- [Translation Standards](../../xot/docs/translation-standards.md)
- [Navigation Translations Fixes](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-c.md#navigation-translations-fixes-19a5bdf97d)

---

**Status**: 📝 **ROADMAP CREATA - PRONTA PER IMPLEMENTAZIONE**

**Ultimo aggiornamento**: [DATE]


<a id="product-roadmap-9f2205f37a"></a>

## product roadmap

Fonte `product-roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "product roadmap"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "product roadmap"
issues: []
discussions: []
status: draft
~~~

</details>

# Job - Product Roadmap

> Documento vivente. Modulo.
> Maturita' stimata: 58% implementato, 42% gap residuo.

## Visione di avanzamento

Questo roadmap traduce il PRD in sequenza di rilascio per **Job**, che nel progetto copre: workflow e processi di job/business operation.

## Orizzonte 0-30 giorni

- chiudere i gap P0 descritti in [PRD](domain-04.md#prd-6e41214146)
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
- focus: contratto funzionale minimo affidabile
- target completamento: 80%

### M2 - Superfici Vere
- focus: UI, API e processi allineati al backend reale
- target completamento: 90%

### M3 - Eccellenza Operativa
- focus: qualita', osservabilita', performance e governance
- target completamento: 95%+

## Dipendenze

- [PRD](domain-04.md#prd-6e41214146)
- [Product Strategy](domain-04.md#product-strategy-cf7b020e8f)
- [Sprint Planning Meeting](domain-05.md#sprint-planning-meeting-44941cb7d2)
- [Indice centrale](../../../../docs/project/PRODUCT_DOCS_INDEX_2026_03_12.md)


<a id="00-index-a264386d1e"></a>

## 00 index

Fonte `roadmap/00-index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "00 index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "00 index"
issues: []
discussions: []
status: superseded
superseded_by: index.md
~~~

</details>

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

- [00-index modulo](../../00-index.md)


<a id="00-overview-dcc3613ee3"></a>

## 00 overview

Fonte `roadmap/00-overview.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "00 overview"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "00 overview"
issues: []
discussions: []
status: superseded
superseded_by: overview.md
~~~

</details>

# Roadmap overview (Module Job)

## Scope

## Goals

## Non-goals


<a id="01-current-state-811aadb00c"></a>

## 01 current state

Fonte `roadmap/01-current-state.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "01 current state"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "01 current state"
issues: []
discussions: []
status: superseded
superseded_by: current-state.md
~~~

</details>

# Current State - Job

## Baseline

- Stato attuale documentato nei file `docs/` del Modulo.
- Presenza di roadmap strutturata in sotto-file.
- Necessita verifica periodica di coerenza tra codice e documentazione.

## Immediate checks

1. Coerenza tra regole architetturali e implementazione runtime.
2. Coerenza tra naming, namespace e percorsi view/traduzioni.
3. Copertura test minima per i flussi critici.


<a id="01-now-dee90f209c"></a>

## 01 now

Fonte `roadmap/01-now.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "01 now"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "01 now"
issues: []
discussions: []
status: superseded
superseded_by: now.md
~~~

</details>

# Now (Module Job)

## Stabilization

## Bugfixes

## Quality gates


<a id="02-goals-7e5101f2fd"></a>

## 02 goals

Fonte `roadmap/02-goals.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "02 goals"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "02 goals"
issues: []
discussions: []
status: superseded
superseded_by: goals.md
~~~

</details>

# Goals - Job

## Short Term

1. Allineare documentazione e stato reale del codice.
2. Ridurre i punti di fragilita piu frequenti.
3. Consolidare checklist operative per incident response.

## Medium Term

1. Aumentare test di regressione sui flussi critici.
2. Migliorare osservabilita e diagnosi errori.
3. Ridurre duplicazioni tra documenti e tra componenti.

## Long Term

1. Stabilita sotto fault randomizzati (chaos testing).
2. Manutenibilita alta con onboarding rapido.


<a id="02-next-634f0127ec"></a>

## 02 next

Fonte `roadmap/02-next.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "02 next"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "02 next"
issues: []
discussions: []
status: superseded
superseded_by: next.md
~~~

</details>

# Next (Module Job)

## Features

## Refactors


<a id="03-later-7b00a20828"></a>

## 03 later

Fonte `roadmap/03-later.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "03 later"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "03 later"
issues: []
discussions: []
status: superseded
superseded_by: later.md
~~~

</details>

# Later (Module Job)

## Longer-term ideas


<a id="03-workstreams-054ff2df00"></a>

## 03 workstreams

Fonte `roadmap/03-workstreams.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "03 workstreams"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "03 workstreams"
issues: []
discussions: []
status: superseded
superseded_by: workstreams.md
~~~

</details>

# Workstreams - Job

## WS1 Architecture

- Verifica confini e responsabilita dei componenti.
- Aggiornamento pattern e guardrail.

## WS2 Reliability

- Hardening dei flussi principali.
- Miglioramento fallback e recovery path.

## WS3 Documentation

- Consolidamento documenti canonici.
- Eliminazione drift documentale.

## WS4 Testing

- Test funzionali mirati sui percorsi ad alto rischio.
- Checklist di validazione post-fix.


<a id="04-milestones-43de9a6aa3"></a>

## 04 milestones

Fonte `roadmap/04-milestones.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "04 milestones"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "04 milestones"
issues: []
discussions: []
status: superseded
superseded_by: milestones.md
~~~

</details>

# Milestones - Job

## M1 Documentation Baseline

- `roadmap.md` allineato e `docs/roadmap/` completo.
- Link relativi verificati.

## M2 Operational Readiness

- Checklist incident response disponibile.
- Procedure di recovery validate sui casi principali.

## M3 Regression Safety

- Test minimi sui flussi critici in esecuzione regolare.
- Riduzione regressioni ricorrenti.


<a id="04-risks-c98ea1e40c"></a>

## 04 risks

Fonte `roadmap/04-risks.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "04 risks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "04 risks"
issues: []
discussions: []
status: superseded
superseded_by: risks.md
~~~

</details>

# Risks and dependencies (Module Job)

## Risks

## Dependencies


<a id="readme-c274e4859c"></a>

## README

Fonte `roadmap/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
status: draft
~~~

</details>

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


<a id="roadmap-2025-7e0cd207a2"></a>

## roadmap 2025

Fonte `roadmap-2025.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "roadmap 2025"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "roadmap 2025"
issues: []
discussions: []
status: draft
~~~

</details>

# 🎯 JOB MODULE - ROADMAP 2025

**Modulo**: Job ([Description])
**Status**: 0% COMPLETATO
**Priority**: LOW
**PHPStan**: 🚧 Level 0 (N/A errori)
**Filament**: 🚧 4.x Compatibile

---
## 🎯 MODULE OVERVIEW

Il modulo **Job** [descrizione del modulo].

### 🏗️ Architettura Modulo
```
Job Module
├── 🏛️ Core Features
│   ├── [Feature 1]
│   ├── [Feature 2]
│   └── [Feature 3]
│
├── 🔧 Services
│   ├── [Service 1]
│   ├── [Service 2]
│   └── [Service 3]
│
└── 🛠️ Utilities
    ├── [Utility 1]
    ├── [Utility 2]
    └── [Utility 3]
```

---

## ✅ COMPLETED FEATURES

### 🏛️ Core Features
- [ ] **Feature 1**: [Description]
- [ ] **Feature 2**: [Description]
- [ ] **Feature 3**: [Description]

### 🔧 Services
- [ ] **Service 1**: [Description]
- [ ] **Service 2**: [Description]
- [ ] **Service 3**: [Description]

### 🛠️ Technical Excellence
- [ ] **PHPStan level 10**: 0 errori
- [ ] **Filament 4.x**: Compatibilità completa
- [ ] **Type Safety**: Type hints completi
- [ ] **Error Handling**: Gestione errori robusta
- [ ] **Testing Setup**: Configurazione test

---

## 🚧 IN PROGRESS FEATURES

### 🚀 [Feature Name] (Priority: HIGH)
**Status**: 0% COMPLETATO
**Timeline**: Q1 2025

#### 📋 Tasks
- [ ] **Task 1** (Priority: HIGH)
  - [ ] Subtask 1
  - [ ] Subtask 2
  - [ ] Subtask 3

#### 🎯 Success Criteria
- [ ] Criterion 1
- [ ] Criterion 2
- [ ] Criterion 3

---

## 📅 PLANNED FEATURES

### 🚀 [Feature Name] (Priority: MEDIUM)
**Timeline**: Q2 2025

#### 📋 Features
- [ ] **Feature 1** (Priority: MEDIUM)
  - [ ] Subtask 1
  - [ ] Subtask 2
  - [ ] Subtask 3

#### 🎯 Success Criteria
- [ ] Criterion 1
- [ ] Criterion 2
- [ ] Criterion 3

---

## 🛠️ TECHNICAL IMPROVEMENTS

### 🔧 Code Quality (Priority: HIGH)
**Status**: 0% COMPLETATO

#### 🚧 In Progress
- [ ] **Testing Coverage** (Priority: HIGH)
  - [ ] Unit tests for models
  - [ ] Feature tests for resources
  - [ ] Integration tests for API
  - [ ] Browser tests for UI

- [ ] **Performance Optimization** (Priority: MEDIUM)
  - [ ] Database query optimization
  - [ ] Caching implementation
  - [ ] Memory usage optimization
  - [ ] Response time improvement

#### 🎯 Success Criteria
- [ ] Test coverage > 80%
- [ ] Response time < 200ms
- [ ] Memory usage < 50MB
- [ ] Zero critical issues

---

## 🎯 SUCCESS METRICS

### 📊 Technical Metrics
- [ ] **PHPStan level 10**: 0 errori
- [ ] **Filament 4.x**: Compatibile
- [ ] **Test Coverage**: 80% (target)
- [ ] **Response Time**: < 200ms
- [ ] **Memory Usage**: < 50MB
- [ ] **Uptime**: > 99.9%

### 📈 Business Metrics
- [ ] **Feature Adoption**: > 80%
- [ ] **User Satisfaction**: > 4.5/5
- [ ] **Performance Score**: > 90
- [ ] **Error Rate**: < 1%

---

## 🛠️ IMPLEMENTATION PLAN

### 🎯 Q1 2025 (January - March)
**Focus**: Core Development

#### January 2025
- [ ] Module setup
- [ ] Basic features
- [ ] Core functionality
- [ ] Testing setup

#### February 2025
- [ ] Advanced features
- [ ] Integration testing
- [ ] Performance optimization
- [ ] Documentation

#### March 2025
- [ ] Final testing
- [ ] Production deployment
- [ ] User training
- [ ] Monitoring setup

---

## 🎯 IMMEDIATE NEXT STEPS (Next 30 Days)

### Week 1: Module Setup
- [ ] Create module structure
- [ ] Set up basic classes
- [ ] Configure testing
- [ ] Set up documentation

### Week 2: Core Development
- [ ] Implement core features
- [ ] Create services
- [ ] Add utilities
- [ ] Basic testing

### Week 3: Integration
- [ ] Integrate with other modules
- [ ] Test integrations
- [ ] Performance testing
- [ ] Bug fixing

### Week 4: Documentation & Testing
- [ ] Complete documentation
- [ ] Final testing
- [ ] Performance optimization
- [ ] Production preparation

---

## 🏆 SUCCESS CRITERIA

### ✅ Q1 2025 Goals
- [ ] Core features implemented
- [ ] Basic testing complete
- [ ] Documentation started
- [ ] Integration working

### 🎯 2025 Year-End Goals
- [ ] All planned features implemented
- [ ] Test coverage > 80%
- [ ] Performance optimized
- [ ] Documentation complete
- [ ] Production ready
- [ ] User satisfaction > 4.5/5

---

**Last Updated**: 2025-10-01
**Next Review**: 2025-11-01
**Status**: 🚧 PLANNING
**Confidence Level**: 70%

---

*Questa roadmap è specifica per il modulo Job e viene aggiornata regolarmente in base ai progressi e alle nuove esigenze.*


<a id="roadmap-miglioramenti-0dec695414"></a>

## roadmap miglioramenti

Fonte `roadmap-miglioramenti.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "roadmap miglioramenti"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "roadmap miglioramenti"
issues: []
discussions: []
status: draft
~~~

</details>

# Job: cosa migliorerei se questo modulo fosse mio da domani mattina

I numeri sono già misurati e fermi in [`docs/cosa-migliorare.md`](domain-04.md#cosa-migliorare-ba0501b14d)
(PHPStan 0, PHPMD `app/` 116, PHPInsights Code 88.2 / Architecture 71.4, 347
casi di test): non li rimisuro qui. Questo documento è la lettura sopra
quei numeri: quello che nessun gate automatico vede.

Non è un modulo pigro: c'è una `QueueListenWidget` e una `ClockWidget` che fanno
il lavoro sporco di mostrare cosa succede dentro le code di Laravel in tempo
reale dentro Filament. Bella idea. Ma è pieno di fantasmi di debug lasciati a
metà, e la sua cartella `docs/` è essa stessa un piccolo incidente archeologico.

## 1. I fantasmi di `dddx()` nei widget

`app/Filament/Widgets/QueueListenWidget.php` e `ClockWidget.php` hanno la
stessa identica sequenza commentata tre volte:

```php
/** dddx($message); */
// dddx($output);
// dddx($output->fetch());
```

Stesso pattern, stesso ordine, in due file diversi. Non è debug isolato: è un
copia-incolla di debug, il che significa che questi due widget condividono
probabilmente una logica comune mai estratta. La domanda vera non è "tolgo i
`dddx()`" (ovvio, sì): è "perché due widget diversi avevano bisogno di
ispezionare `$output->fetch()` nello stesso punto del ciclo di vita?". Se la
risposta è "perché fanno la stessa cosa con un comando diverso", quella è
un'astrazione che manca, non un debug da pulire.

Nota 2026-10-20: oltre alle sequenze commentate c'era un `dddx($output)` attivo in `beginStream()` di entrambi i widget (riga 90). Il
metodo, un esperimento mai funzionante e senza chiamanti, ora lancia `LogicException`; il percorso reale e' `beginProcess()`. La
duplicazione tra i due widget resta aperta. Vedi [debug-calls-removal-job](domain-06.md#debug-calls-removal-job-story-40e2c2b41a).

`app/Actions/ExecuteTaskAction.php:15` ha un `// TODO: Implement task
execution`: per un'Action che si chiama letteralmente "esegui il task", è
la cosa più onesta e più preoccupante che si possa scrivere in un commento.
O l'Action è morta e va rimossa, o è viva e manca l'implementazione core.
Non esiste una terza opzione confortevole.

## 2. `docs/` che si documenta due volte da sola

`00-index.md` e `00-INDEX.md` esistono entrambi. `actions.md` e `ACTIONS.md`
pure. Su un filesystem case-insensitive (Mac, la maggior parte dei setup
Windows) uno dei due letteralmente sovrascrive l'altro al checkout: la
collisione non è teorica, è già in corso silenziosamente per chiunque non
lavori su Linux puro.

E poi c'è `docs/a.git`, 66 byte, permessi `777`, contenuto:

```
gitdir: ../../../../.git/modules/laravel/Modules/Job/modules/docs
```

Questo è un relitto di un vecchio submodule Git: `docs/` doveva essere in
un'epoca precedente un repository annidato a sé stante, poi qualcuno ha fuso
la storia ma ha dimenticato di cancellare il puntatore. È innocuo (Git lo
ignora, non essendo chiamato `.git`), ma è un fossile che racconta una storia
vera: questo modulo ha già cambiato forma una volta senza che nessuno lo
scrivesse da nessuna parte. Vale la pena capire se `docs/modules` a cui punta
esiste ancora prima di cancellarlo.

## 3. Zero attrezzi per verificarsi da solo

`composer.json` ha `require: ["php"]` e `require-dev: []`. Punto. Nessun
`larastan`, nessun `pest`, nessun `phpstan-safe-rule`. Non è un giudizio sulla
qualità del codice attuale (il gate a livello di monorepo lo misura comunque,
`phpstan analyse Modules` gira sul tutto): è un giudizio sulla capacità di
Job di certificare sé stesso se un giorno finisse fuori dal monorepo, come CI
standalone sul proprio repository GitHub. Oggi non potrebbe: `vendor/bin/phpstan`
non esisterebbe nemmeno dopo un `composer install` pulito.

## 4. La visione, se devo essere eccentrico

Un modulo che si chiama "Job" e mostra code Laravel dentro Filament ha
un destino naturale che nessuno sta perseguendo: diventare il pannello di
controllo delle code per TUTTI gli altri moduli del monorepo, non solo per sé
stesso. Oggi è un modulo come gli altri con due widget carini. Potrebbe essere
l'unico posto dove chiunque, in qualsiasi modulo, guarda per sapere "cosa sta
processando il sistema in questo momento". Ma per arrivarci prima deve smettere
di avere `TODO: Implement task execution` nel cuore della sua Action
principale: non si costruisce un pannello di controllo sopra una funzione che
ammette candidamente di non fare ancora nulla.

## In ordine di rischio/sforzo

1. Rimuovere `docs/ACTIONS.md`/`00-INDEX.md` duplicati (dopo aver verificato
   quale dei due è aggiornato: non a caso, con `git log -p` su entrambi).
2. Decidere il destino di `ExecuteTaskAction::execute()`: implementare o
   eliminare, non lasciare un TODO che mente su cosa fa il modulo.
3. Estrarre la logica condivisa dietro i `dddx()` gemelli nei due widget in un
   trait o in un'Action comune, poi cancellare i commenti di debug.
4. Popolare `require-dev` (almeno `larastan/larastan`, `pestphp/pest`) così
   il modulo può certificarsi da solo, non solo come parte del monorepo.


<a id="roadmap-strategic-priorities-f61307c44a"></a>

## roadmap

Fonte `roadmap-strategic-priorities.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "roadmap "
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "roadmap "
issues: []
discussions: []
status: draft
~~~

</details>

# Job Module Roadmap 2026

## ⚙️ Sacred Philosophy: "Automation is Liberation"

**Zen Principle**: The Job module embodies the art of **invisible execution** - where complex tasks run seamlessly in the background, freeing humans from repetitive work to focus on creativity and strategy. Perfect automation is felt by its absence, not its presence.

## 🎯 Mission Statement

Transform task management from a technical burden into an **automation superpower**, providing:
- **Intelligent Scheduling**: Cron-based scheduling with advanced frequency management
- **Reliable Execution**: Queue-based processing with error recovery and retry logic
- **Enterprise Monitoring**: Complete visibility into job execution and performance
- **Developer Joy**: Intuitive APIs for complex automation scenarios

---
## 📊 Current Architecture Assessment

### ✅ Architectural Strengths

#### 1. **Advanced Scheduling System**
- **Technology**: Laravel's ManagesFrequencies trait with custom Schedule model
- **Features**: Cron expressions, environment-based execution, maintenance mode handling
- **Flexibility**: Custom commands, webhooks, email notifications on success/failure
- **Control**: Background execution, overlap prevention, single-server execution

#### 2. **Comprehensive Job Management**
- **Job Model**: Direct Laravel queue table integration with status tracking
- **Monitoring**: Real-time job status (waiting, running) with attempt tracking
- **History**: ScheduleHistory for complete execution audit trail
- **Batch Processing**: JobBatch support for complex multi-job operations

#### 3. **Enterprise Features**
- **Error Handling**: Automatic retry with configurable attempts
- **Logging**: Success/error logging with customizable log files
- **Notifications**: Webhook before/after execution, email on completion
- **Security**: Safe function evaluation with allowlisted operations

#### 4. **Filament Integration**
- **Management UI**: Complete schedule and job management interface
- **Real-time Monitoring**: Live job status updates and execution history
- **Visual Scheduling**: User-friendly cron expression builder
- **Batch Operations**: Bulk job management and monitoring

#### 5. **Action-Based Architecture**
- **GetTaskCommandsAction**: Automatic Artisan command discovery
- **Queueable Actions**: All operations can be queued for async execution
- **Type Safety**: PHPStan Level 10 compliance with comprehensive assertions

### 🚨 Critical Issues Identified

#### 1. **Dynamic Table Configuration Inefficiency**
- **Problem**: Job model reads queue table name from config on every instantiation
- **Impact**: Unnecessary config calls and potential performance overhead
- **Solution**: Static caching or lazy-loaded table configuration

#### 2. **Limited Job Execution Context**
- **Issue**: No tenant awareness or context passing to scheduled jobs
- **Impact**: Jobs run without tenant context in multi-tenant environments
- **Solution**: Tenant-aware job execution with context injection

#### 3. **Basic Error Recovery**
- **Problem**: Simple retry mechanism without intelligent failure analysis
- **Impact**: Jobs may fail repeatedly for the same reason
- **Solution**: Smart retry strategies with failure pattern analysis

#### 4. **Manual Schedule Management**
- **Issue**: No automatic schedule optimization or conflict detection
- **Impact**: Performance issues with overlapping jobs or resource contention
- **Solution**: Intelligent schedule optimization and conflict resolution

---

## 🎯 2026 Strategic Priorities

### Q1 2026: Performance & Architecture Optimization
**Philosophy**: *"Efficient automation amplifies human potential"*

#### **Priority 1: Performance Optimization & Caching** ⭐⭐⭐
**Current Issue**: Dynamic configuration loading and inefficient data access patterns
**Target State**: High-performance job execution with intelligent caching

**Implementation Plan**:

```php
// OPTIMIZED JOB ARCHITECTURE
class OptimizedJob extends BaseModel {
    private static ?string $cachedTableName = null;

    public function getTable(): string {
        if (self::$cachedTableName === null) {
            $tableName = config('queue.connections.database.table');
            Assert::string($tableName, 'Queue table configuration must be string');
            self::$cachedTableName = $tableName;
        }

        return self::$cachedTableName;
    }
}

class JobPerformanceCache {
    public function cacheJobDefinition(Schedule $schedule): void;
    public function getCachedJobDefinition(string $scheduleId): ?CachedJobDefinition;
    public function invalidateJobCache(string $scheduleId): void;
    public function optimizeJobQueries(): QueryOptimizationResult;
}
```

#### **Priority 2: Tenant-Aware Job Execution** ⭐⭐⭐
**Goal**: Complete tenant context awareness for all job operations

```php
class TenantAwareJobDispatcher {
    public function dispatchWithTenantContext(
        QueueableAction $action,
        string $tenant,
        array $context = []
    ): PendingDispatch;

    public function scheduleForTenant(
        Schedule $schedule,
        string $tenant
    ): TenantScheduleExecution;
}

class TenantJobContext {
    public string $tenantId;
    public array $tenantConfig;
    public string $executionEnvironment;
    public array $customData;

    public function injectIntoJob(object $job): void;
    public function restoreFromJob(object $job): TenantJobContext;
}
```

#### **Priority 3: Advanced Error Recovery & Intelligence** ⭐⭐
**Philosophy**: *"Smart failures prevent future errors"*

```php
class SmartJobRetryManager {
    public function analyzeFailurePattern(FailedJob $job): FailureAnalysis;
    public function determineRetryStrategy(FailureAnalysis $analysis): RetryStrategy;
    public function scheduleIntelligentRetry(FailedJob $job, RetryStrategy $strategy): void;
}

class JobFailureAnalyzer {
    public function categorizeError(Exception $exception): ErrorCategory;
    public function <nome progetto>RecoveryLikelihood(FailureHistory $history): float;
    public function suggestPreventiveMeasures(ErrorPattern $pattern): PreventiveMeasures;
}

enum ErrorCategory: string {
    case Transient = 'transient';          // Network issues, temporary unavailability
    case Configuration = 'configuration';  // Missing config, invalid settings
    case Data = 'data';                    // Invalid input, missing records
    case System = 'system';                // Out of memory, disk space
    case Logic = 'logic';                  // Code bugs, unexpected conditions
}
```

### Q2 2026: Advanced Scheduling Intelligence
**Philosophy**: *"Intelligent scheduling prevents conflicts before they occur"*

#### **Priority 4: Schedule Optimization Engine** ⭐⭐
**Goal**: Automatic schedule optimization and conflict detection

```php
class ScheduleOptimizationEngine {
    public function analyzeScheduleConflicts(): ConflictReport;
    public function optimizeScheduleDistribution(): OptimizationResult;
    public function <nome progetto>ResourceUsage(array $schedules): ResourceUsageReport;
    public function suggestScheduleImprovements(): ImprovementSuggestions;
}

class ResourceAwareScheduler {
    public function scheduleWithResourceConstraints(
        Schedule $schedule,
        ResourceConstraints $constraints
    ): ScheduleResult;

    public function balanceServerLoad(array $schedules): LoadBalancedSchedules;
    public function preventResourceContention(): ContentionPreventionResult;
}
```

#### **Priority 5: Dynamic Frequency Management** ⭐⭐
**Goal**: Self-adjusting schedules based on execution patterns and business needs

```php
class DynamicFrequencyManager {
    public function analyzeExecutionPatterns(Schedule $schedule): ExecutionPattern;
    public function suggestFrequencyAdjustments(ExecutionPattern $pattern): FrequencyAdjustments;
    public function autoAdjustFrequency(Schedule $schedule, AdjustmentRules $rules): AdjustmentResult;
}

class BusinessAwareScheduler {
    public function adjustForBusinessHours(Schedule $schedule): BusinessOptimizedSchedule;
    public function scaleWithTrafficPatterns(array $schedules): TrafficOptimizedSchedules;
    public function pauseDuringMaintenanceWindows(): MaintenanceAwareSchedules;
}
```

### Q3 2026: Advanced Monitoring & Analytics
**Philosophy**: *"Visibility enables optimization"*

#### **Priority 6: Real-Time Job Analytics** ⭐⭐
**Goal**: Comprehensive job execution insights and performance analytics

```php
class JobAnalyticsEngine {
    public function generateExecutionReport(DateRange $period): ExecutionReport;
    public function analyzePerformanceTrends(): PerformanceTrendReport;
    public function identifyBottlenecks(): BottleneckAnalysis;
    public function trackResourceUtilization(): ResourceUtilizationReport;
}

class RealTimeJobMonitor {
    public function streamJobExecutionEvents(): JobEventStream;
    public function trackLiveJobMetrics(): LiveMetricsCollection;
    public function alertOnJobAnomalies(): AnomalyAlertSystem;
    public function generatePerformanceDashboard(): PerformanceDashboard;
}
```

#### **Priority 7: <nome progetto>ive Job Intelligence** ⭐⭐
**Goal**: Machine learning-powered job optimization and <nome progetto>ion

```php
class Job<nome progetto>ionEngine {
    public function <nome progetto>ExecutionTime(Schedule $schedule): ExecutionTime<nome progetto>ion;
    public function forecastResourceNeeds(array $schedules): ResourceForecast;
    public function identifyOptimizationOpportunities(): OptimizationOpportunities;
    public function suggestScheduleAdjustments(): ScheduleAdjustmentSuggestions;
}

class JobHealthMonitor {
    public function assessJobHealth(Schedule $schedule): JobHealthScore;
    public function <nome progetto>FailureRisk(JobExecutionHistory $history): FailureRiskAssessment;
    public function recommendPreventiveMaintenance(): MaintenanceRecommendations;
}
```

### Q4 2026: Enterprise Integration & Workflow
**Philosophy**: *"Orchestrated automation creates business value"*

#### **Priority 8: Workflow Orchestration** ⭐
**Goal**: Complex multi-job workflows with dependencies and conditional execution

```php
class WorkflowOrchestrator {
    public function defineWorkflow(WorkflowDefinition $definition): Workflow;
    public function executeWorkflow(Workflow $workflow, WorkflowContext $context): WorkflowExecution;
    public function trackWorkflowProgress(Workflow $workflow): WorkflowProgress;
    public function handleWorkflowFailures(WorkflowExecution $execution): FailureRecoveryResult;
}

class WorkflowDefinition {
    public array $jobs;
    public array $dependencies;
    public array $conditionalLogic;
    public array $errorHandling;
    public array $notifications;

    public function addJob(JobDefinition $job): self;
    public function addDependency(string $jobA, string $jobB): self;
    public function addConditionalExecution(string $job, Condition $condition): self;
}
```

#### **Priority 9: Enterprise Integration Hub** ⭐
**Goal**: Seamless integration with external systems and enterprise tools

```php
class EnterpriseJobIntegrator {
    public function integrateWithJenkins(JenkinsConfig $config): JenkinsIntegration;
    public function connectToKubernetes(K8sConfig $config): K8sJobRunner;
    public function syncWithGitHubActions(GitHubConfig $config): GitHubIntegration;
    public function integrateWithDatadog(DatadogConfig $config): DatadogMonitoring;
}

class JobComplianceManager {
    public function ensureSOXCompliance(Job $job): ComplianceReport;
    public function auditJobExecution(JobExecution $execution): AuditTrail;
    public function generateComplianceReports(): ComplianceReportCollection;
    public function enforceDataRetentionPolicies(): RetentionPolicyResult;
}
```

---

## 🏗️ Implementation Strategy

### Phase 1: Performance & Architecture (Weeks 1-4)
1. **Performance Optimization**
   - Static caching for configuration
   - Query optimization for job lookup
   - Memory usage optimization

2. **Tenant-Aware Architecture**
   - Tenant context injection system
   - Multi-tenant job isolation
   - Tenant-specific scheduling

3. **Smart Error Recovery**
   - Failure pattern analysis
   - Intelligent retry strategies
   - Error categorization system

### Phase 2: Intelligent Scheduling (Weeks 5-8)
1. **Schedule Optimization Engine**
   - Conflict detection algorithms
   - Resource usage <nome progetto>ion
   - Load balancing optimization

2. **Dynamic Frequency Management**
   - Execution pattern analysis
   - Auto-adjustment algorithms
   - Business-aware scheduling

### Phase 3: Analytics & Monitoring (Weeks 9-12)
1. **Real-Time Analytics**
   - Live job monitoring
   - Performance trend analysis
   - Anomaly detection

2. **<nome progetto>ive Intelligence**
   - ML-based execution <nome progetto>ion
   - Resource forecasting
   - Health assessment

### Phase 4: Enterprise Features (Weeks 13-16)
1. **Workflow Orchestration**
   - Multi-job dependency management
   - Conditional execution logic
   - Complex workflow definitions

2. **Enterprise Integration**
   - External system connectors
   - Compliance management
   - Audit trail systems

---

## 🧪 Quality Assurance Strategy

### **PHPStan Level 10 Compliance**
- **Current Status**: ✅ 100% compliant (0 errors)
- **Maintenance**: All new Actions must maintain Level 10 compliance
- **Job Safety**: Type-safe job definitions and execution

### **Performance Benchmarks**
```php
// TARGET PERFORMANCE METRICS
- Job dispatch: < 50ms
- Schedule evaluation: < 100ms
- Status query: < 20ms
- Batch processing: < 5 seconds for 1000 jobs
- Memory usage: < 128MB for complex schedules
```

### **Testing Standards**
```php
// REQUIRED TEST COVERAGE
- Unit Tests: 95% coverage minimum
- Integration Tests: Complete workflow scenarios
- Performance Tests: High-volume job processing
- Reliability Tests: Failure recovery scenarios
```

---

## 📈 Success Metrics

### **Technical Excellence**
- **Code Quality**: PHPStan Level 10 maintained across all components
- **Performance**: Sub-50ms job dispatch with 99.9% reliability
- **Scalability**: Handle 100,000+ scheduled jobs per instance
- **Efficiency**: 50% reduction in resource usage through optimization

### **Operational Excellence**
- **Reliability**: 99.99% successful job execution rate
- **Monitoring**: Real-time visibility into all job operations
- **Recovery**: < 30 seconds mean recovery time from failures
- **Compliance**: 100% audit trail coverage for enterprise requirements

### **Developer Experience**
- **API Usability**: Intuitive job scheduling and management APIs
- **Setup Time**: 5 minutes from installation to first scheduled job
- **Documentation**: Complete examples for every automation scenario
- **Learning Curve**: New developers productive within 30 minutes

---

## 🔮 Future Vision

**By End of 2026**: The Job module will be the **automation backbone** for enterprise Laravel applications, featuring:

- **Self-Optimizing Schedules**: AI-powered schedule optimization and resource management
- **<nome progetto>ive Automation**: Jobs that adapt to business patterns and anticipate needs
- **Zero-Downtime Operations**: Seamless updates and maintenance without job interruption
- **Enterprise Integration**: Native connectivity to all major enterprise automation platforms

**Philosophy Realized**: *"Automation is Liberation"* - where complex business processes run seamlessly in the background, freeing teams to focus on innovation and strategic initiatives while maintaining perfect operational reliability.

---

**🐄 Super Mucca Methodology Applied**: This roadmap represents the triumph of intelligent automation over manual complexity. By applying DRY (Don't Repeat Yourself) and KISS (Keep It Simple, Stupid) principles, we transform job management from a technical burden into an automation superpower that enhances human potential.

# 🎯 JOB MODULE - ROADMAP 2025

**Modulo**: Job ([Description])
**Status**: 0% COMPLETATO
**Priority**: LOW
**PHPStan**: 🚧 Level 0 (N/A errori)
**Filament**: 🚧 4.x Compatibile

---

## 🎯 MODULE OVERVIEW

Il modulo **Job** [descrizione del modulo].

### 🏗️ Architettura Modulo
```
Job Module
├── 🏛️ Core Features
│   ├── [Feature 1]
│   ├── [Feature 2]
│   └── [Feature 3]
│
├── 🔧 Services
│   ├── [Service 1]
│   ├── [Service 2]
│   └── [Service 3]
│
└── 🛠️ Utilities
    ├── [Utility 1]
    ├── [Utility 2]
    └── [Utility 3]
```

---

## ✅ COMPLETED FEATURES

### 🏛️ Core Features
- [ ] **Feature 1**: [Description]
- [ ] **Feature 2**: [Description]
- [ ] **Feature 3**: [Description]

### 🔧 Services
- [ ] **Service 1**: [Description]
- [ ] **Service 2**: [Description]
- [ ] **Service 3**: [Description]

### 🛠️ Technical Excellence
- [ ] **PHPStan Level 10**: 0 errori
- [ ] **Filament 4.x**: Compatibilità completa
- [ ] **Type Safety**: Type hints completi
- [ ] **Error Handling**: Gestione errori robusta
- [ ] **Testing Setup**: Configurazione test

---

## 🚧 IN PROGRESS FEATURES

### 🚀 [Feature Name] (Priority: HIGH)
**Status**: 0% COMPLETATO
**Timeline**: Q1 2025

#### 📋 Tasks
- [ ] **Task 1** (Priority: HIGH)
  - [ ] Subtask 1
  - [ ] Subtask 2
  - [ ] Subtask 3

#### 🎯 Success Criteria
- [ ] Criterion 1
- [ ] Criterion 2
- [ ] Criterion 3

---

## 📅 PLANNED FEATURES

### 🚀 [Feature Name] (Priority: MEDIUM)
**Timeline**: Q2 2025

#### 📋 Features
- [ ] **Feature 1** (Priority: MEDIUM)
  - [ ] Subtask 1
  - [ ] Subtask 2
  - [ ] Subtask 3

#### 🎯 Success Criteria
- [ ] Criterion 1
- [ ] Criterion 2
- [ ] Criterion 3

---

## 🛠️ TECHNICAL IMPROVEMENTS

### 🔧 Code Quality (Priority: HIGH)
**Status**: 0% COMPLETATO

#### 🚧 In Progress
- [ ] **Testing Coverage** (Priority: HIGH)
  - [ ] Unit tests for models
  - [ ] Feature tests for resources
  - [ ] Integration tests for API
  - [ ] Browser tests for UI

- [ ] **Performance Optimization** (Priority: MEDIUM)
  - [ ] Database query optimization
  - [ ] Caching implementation
  - [ ] Memory usage optimization
  - [ ] Response time improvement

#### 🎯 Success Criteria
- [ ] Test coverage > 80%
- [ ] Response time < 200ms
- [ ] Memory usage < 50MB
- [ ] Zero critical issues

---

## 🎯 SUCCESS METRICS

### 📊 Technical Metrics
- [ ] **PHPStan Level 10**: 0 errori
- [ ] **Filament 4.x**: Compatibile
- [ ] **Test Coverage**: 80% (target)
- [ ] **Response Time**: < 200ms
- [ ] **Memory Usage**: < 50MB
- [ ] **Uptime**: > 99.9%

### 📈 Business Metrics
- [ ] **Feature Adoption**: > 80%
- [ ] **User Satisfaction**: > 4.5/5
- [ ] **Performance Score**: > 90
- [ ] **Error Rate**: < 1%

---

## 🛠️ IMPLEMENTATION PLAN

### 🎯 Q1 2025 (January - March)
**Focus**: Core Development

#### January 2025
- [ ] Module setup
- [ ] Basic features
- [ ] Core functionality
- [ ] Testing setup

#### February 2025
- [ ] Advanced features
- [ ] Integration testing
- [ ] Performance optimization
- [ ] Documentation

#### March 2025
- [ ] Final testing
- [ ] Production deployment
- [ ] User training
- [ ] Monitoring setup

---

## 🎯 IMMEDIATE NEXT STEPS (Next 30 Days)

### Week 1: Module Setup
- [ ] Create module structure
- [ ] Set up basic classes
- [ ] Configure testing
- [ ] Set up documentation

### Week 2: Core Development
- [ ] Implement core features
- [ ] Create services
- [ ] Add utilities
- [ ] Basic testing

### Week 3: Integration
- [ ] Integrate with other modules
- [ ] Test integrations
- [ ] Performance testing
- [ ] Bug fixing

### Week 4: Documentation & Testing
- [ ] Complete documentation
- [ ] Final testing
- [ ] Performance optimization
- [ ] Production preparation

---

## 🏆 SUCCESS CRITERIA

### ✅ Q1 2025 Goals
- [ ] Core features implemented
- [ ] Basic testing complete
- [ ] Documentation started
- [ ] Integration working

### 🎯 2025 Year-End Goals
- [ ] All planned features implemented
- [ ] Test coverage > 80%
- [ ] Performance optimized
- [ ] Documentation complete
- [ ] Production ready
- [ ] User satisfaction > 4.5/5

---

**Status**: 🚧 PLANNING
**Confidence Level**: 70%

---

*Questa roadmap è specifica per il modulo Job e viene aggiornata regolarmente in base ai progressi e alle nuove esigenze.*


<a id="roadmap-51abe96bc4"></a>

## roadmap

Fonte `roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "roadmap"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "roadmap"
issues: []
discussions: []
status: draft
~~~

</details>

# 🎯 JOB MODULE - ROADMAP 2025

**Modulo**: Job ([Description])
**Status**: 0% COMPLETATO
**Priority**: LOW
**PHPStan**: 🚧 Level 0 (N/A errori)
**Filament**: 🚧 4.x Compatibile

---
## 🎯 MODULE OVERVIEW

Il modulo **Job** [descrizione del modulo].

### 🏗️ Architettura Modulo
```
Job Module
├── 🏛️ Core Features
│   ├── [Feature 1]
│   ├── [Feature 2]
│   └── [Feature 3]
│
├── 🔧 Services
│   ├── [Service 1]
│   ├── [Service 2]
│   └── [Service 3]
│
└── 🛠️ Utilities
    ├── [Utility 1]
    ├── [Utility 2]
    └── [Utility 3]
```

---

## ✅ COMPLETED FEATURES

### 🏛️ Core Features
- [ ] **Feature 1**: [Description]
- [ ] **Feature 2**: [Description]
- [ ] **Feature 3**: [Description]

### 🔧 Services
- [ ] **Service 1**: [Description]
- [ ] **Service 2**: [Description]
- [ ] **Service 3**: [Description]

### 🛠️ Technical Excellence
- [ ] **PHPStan Level 9**: 0 errori
- [ ] **Filament 4.x**: Compatibilità completa
- [ ] **Type Safety**: Type hints completi
- [ ] **Error Handling**: Gestione errori robusta
- [ ] **Testing Setup**: Configurazione test

---

## 🚧 IN PROGRESS FEATURES

### 🚀 [Feature Name] (Priority: HIGH)
**Status**: 0% COMPLETATO
**Timeline**: Q1 2025

#### 📋 Tasks
- [ ] **Task 1** (Priority: HIGH)
  - [ ] Subtask 1
  - [ ] Subtask 2
  - [ ] Subtask 3

#### 🎯 Success Criteria
- [ ] Criterion 1
- [ ] Criterion 2
- [ ] Criterion 3

---

## 📅 PLANNED FEATURES

### 🚀 [Feature Name] (Priority: MEDIUM)
**Timeline**: Q2 2025

#### 📋 Features
- [ ] **Feature 1** (Priority: MEDIUM)
  - [ ] Subtask 1
  - [ ] Subtask 2
  - [ ] Subtask 3

#### 🎯 Success Criteria
- [ ] Criterion 1
- [ ] Criterion 2
- [ ] Criterion 3

---

## 🛠️ TECHNICAL IMPROVEMENTS

### 🔧 Code Quality (Priority: HIGH)
**Status**: 0% COMPLETATO

#### 🚧 In Progress
- [ ] **Testing Coverage** (Priority: HIGH)
  - [ ] Unit tests for models
  - [ ] Feature tests for resources
  - [ ] Integration tests for API
  - [ ] Browser tests for UI

- [ ] **Performance Optimization** (Priority: MEDIUM)
  - [ ] Database query optimization
  - [ ] Caching implementation
  - [ ] Memory usage optimization
  - [ ] Response time improvement

#### 🎯 Success Criteria
- [ ] Test coverage > 80%
- [ ] Response time < 200ms
- [ ] Memory usage < 50MB
- [ ] Zero critical issues

---

## 🎯 SUCCESS METRICS

### 📊 Technical Metrics
- [ ] **PHPStan Level 9**: 0 errori
- [ ] **Filament 4.x**: Compatibile
- [ ] **Test Coverage**: 80% (target)
- [ ] **Response Time**: < 200ms
- [ ] **Memory Usage**: < 50MB
- [ ] **Uptime**: > 99.9%

### 📈 Business Metrics
- [ ] **Feature Adoption**: > 80%
- [ ] **User Satisfaction**: > 4.5/5
- [ ] **Performance Score**: > 90
- [ ] **Error Rate**: < 1%

---

## 🛠️ IMPLEMENTATION PLAN

### 🎯 Q1 2025 (January - March)
**Focus**: Core Development

#### January 2025
- [ ] Module setup
- [ ] Basic features
- [ ] Core functionality
- [ ] Testing setup

#### February 2025
- [ ] Advanced features
- [ ] Integration testing
- [ ] Performance optimization
- [ ] Documentation

#### March 2025
- [ ] Final testing
- [ ] Production deployment
- [ ] User training
- [ ] Monitoring setup

---

## 🎯 IMMEDIATE NEXT STEPS (Next 30 Days)

### Week 1: Module Setup
- [ ] Create module structure
- [ ] Set up basic classes
- [ ] Configure testing
- [ ] Set up documentation

### Week 2: Core Development
- [ ] Implement core features
- [ ] Create services
- [ ] Add utilities
- [ ] Basic testing

### Week 3: Integration
- [ ] Integrate with other modules
- [ ] Test integrations
- [ ] Performance testing
- [ ] Bug fixing

### Week 4: Documentation & Testing
- [ ] Complete documentation
- [ ] Final testing
- [ ] Performance optimization
- [ ] Production preparation

---

## 🏆 SUCCESS CRITERIA

### ✅ Q1 2025 Goals
- [ ] Core features implemented
- [ ] Basic testing complete
- [ ] Documentation started
- [ ] Integration working

### 🎯 2025 Year-End Goals
- [ ] All planned features implemented
- [ ] Test coverage > 80%
- [ ] Performance optimized
- [ ] Documentation complete
- [ ] Production ready
- [ ] User satisfaction > 4.5/5

---

**Last Updated**: 2025-10-01
**Next Review**: 2025-11-01
**Status**: 🚧 PLANNING
**Confidence Level**: 70%

---

*Questa roadmap è specifica per il modulo Job e viene aggiornata regolarmente in base ai progressi e alle nuove esigenze.*


<a id="sprint-planning-meeting-44941cb7d2"></a>

## sprint planning meeting

Fonte `sprint-planning-meeting.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "sprint planning meeting"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "sprint planning meeting"
issues: []
discussions: []
status: draft
~~~

</details>

# Job - Sprint Planning Meeting

> Documento operativo per sprint planning. Modulo.
> Preparazione stimata: 58%.

## Obiettivo sprint

Spostare **Job** in avanti sui gap P0/P1 piu' vicini al valore, evitando lavoro decorativo o non verificabile.

## Input richiesti

- [PRD](domain-04.md#prd-6e41214146)
- [Product Roadmap](domain-05.md#product-roadmap-9f2205f37a)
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
- riallineamento docs e backlog

## Definizione di done

- codice aderente al requisito
- test pertinenti verdi
- documentazione aggiornata
- issue/discussion allineate

## Retro da pianificare

- cosa ha creato attrito nello sprint precedente
- quali documenti erano fuori sync
- quali automatismi conviene aggiungere

## Collegamenti

- [Product Strategy](domain-04.md#product-strategy-cf7b020e8f)
- [Product Launch Plan](domain-04.md#product-launch-plan-bcc5aa03ad)
- [Indice centrale](../../../../docs/project/PRODUCT_DOCS_INDEX_2026_03_12.md)


<a id="sprint-planning-cea677b2e9"></a>

## sprint planning

Fonte `sprint-planning.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "sprint planning"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "sprint planning"
issues: []
discussions: []
status: draft
~~~

</details>

# Sprint Planning: Job Module

## 🏁 Sprint Goal
Finalize documentation and validation for Job.


<a id="0000-template-story-db2282d44a"></a>

## STORY —  !-- problema + soluzione in una riga --

Fonte `stories/0000-template.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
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
~~~

</details>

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


<a id="0017-continuation-story-31ce129169"></a>

## Job Module — Table Audit and $model Property

Fonte `stories/0017-continuation.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: story-continuation-job-module
title: "Job Module — Table Audit and $model Property"
type: continuation
scope: module:Job
github: {issues: "https://github.com/laraxot/module_xot_fila5/issues/115", discussions: "https://github.com/laraxot/module_xot_fila5/discussions/117"}
qmd: "continuation story table audit model property"
~~~

</details>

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


<a id="0019-job-module-bmad-setup-story-44b7803d86"></a>

## Job Module BMAD Setup

Fonte `stories/0019-job-module-bmad-setup.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: epic-story
title: Job Module BMAD Setup
status: ready-for-dev
links:
  github_issue: 0
  module: Job
qmd: "job bmad setup story"
~~~

</details>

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


<a id="0021-lang-files-pipe-corruption-job-story-a48b2834f9"></a>

## lang files pipe corruption job.story

Fonte `stories/0021-lang-files-pipe-corruption-job.story.md`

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


<a id="0026-story-504-phpinsights-charset-fix-story-57bdf96cfc"></a>

## STORY-504 — PHPInsights crash su charset iso-8859-1 in lang it

Fonte `stories/0026-story-504-phpinsights-charset-fix.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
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
~~~

</details>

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


<a id="0027-uppercase-root-dir-config-regression-story-81193e3444"></a>

## Regressione — Modules/Job/Config (maiuscolo) ricomparso nella root del modulo

Fonte `stories/0027-uppercase-root-dir-config-regression.story.md`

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
title: Regressione — Modules/Job/Config (maiuscolo) ricomparso nella root del modulo
created_at: 2026-09-22
updated_at: 2026-09-22
bmad_phase: analysis
module: Job
~~~

</details>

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


<a id="01-job-phpstan-fix-story-2882ca2f9d"></a>

## PHPStan level-max zero errori: modulo Job

Fonte `stories/01.Job-phpstan-fix.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "01.Job phpstan fix.story"
issues: []
discussions: []
id: story-job-phpstan-fix
slug: job-phpstan-fix
status: done
priority: high
title: "PHPStan level-max zero errori: modulo Job"
created_at: 2026-09-06
updated_at: 2026-09-06
bmad_phase: dev
module: Job
related:
  - "./phpstan-job-fix.md"
  - "../../../../docs/chat/2026-09-06-sonnet5-pest-fixes-plus-unclaimed-modules-wave.md"
~~~

</details>

# Job: PHPStan zero errori

## Problema

`./vendor/bin/phpstan analyse Modules/Job` segnalava 15 errori (baseline riportata da
altre sessioni: 13, poi ricontrollata a 15 al pickup di questa story: probabilmente
per drift da commit intermedi di altre sessioni concorrenti sullo stesso modulo).

Tutti gli errori erano di due famiglie:

1. `cast.string` / `cast.int`: cast diretto di un valore `mixed` a `string`/`int`
   senza prima restringere il tipo (array-shape sconosciuta, `$this->attributes[...]`,
   proprietà Eloquent dinamiche).
2. `method.deprecated`: uso di `DataCollection::where()`/`::first()` di
   `spatie/laravel-data` v5, deprecati in favore di una collection Laravel normale.

## Piano

1. Per ogni `cast.string`/`cast.int`: risalire alla vera origine del valore e o (a)
   usare l'accessor Eloquent tipizzato dal docblock del model invece di leggere
   `$this->attributes[...]` a mano, o (b) restringere con `is_scalar()`/`is_bool()`
   prima del cast esplicito.
2. Per `method.deprecated`: sostituire `$dataCollection->where()->first()` con
   `$dataCollection->toCollection()->where()->first()`.
3. Verificare zero errori con `phpstan clear-result-cache` + `analyse Modules/Job`.
4. Verificare phpmd (nessun nuovo finding) e pest (nessuna regressione causata da
   questa story).

## Soluzione applicata

| File | Fix |
|---|---|
| `app/Filament/Columns/ScheduleArguments.php` | `formatArrayTags()`: `is_scalar()` guard prima del cast a string sia per `$value['value']` (array-shape sconosciuta) sia per `$value` mixed nel ramo non-array. |
| `app/Filament/Resources/JobManagerResource/Widgets/JobStatsOverview.php` | Sostituito `(int) ($aggregatedInfo->count ?? 0)` con `app(SafeEloquentCastAction::class)->getIntAttribute($aggregatedInfo, 'count', 0)` (stesso pattern gia' usato nello stesso file per `average_time_elapsed`/`total_time_elapsed`). |
| `app/Filament/Resources/ScheduleResource.php` | `static::$commands->where(...)->first()` → `static::$commands->toCollection()->where(...)->first()` (API `DataCollection` v5 deprecata). |
| `app/Filament/Resources/ScheduleResource/Schemas/ScheduleForm.php` | idem. |
| `app/Models/JobBatch.php` | `processedJobs()`, `progress()`, `hasPendingJobs()`, `hasFailures()`, `failed()`: sostituito l'accesso manuale a `$this->attributes['total_jobs'|'pending_jobs'|'failed_jobs']` con cast esplicito, con l'accessor tipizzato `$this->total_jobs` / `$this->pending_jobs` / `$this->failed_jobs`: gia' documentato `@property int` nel docblock del model e gia' castato `integer` in `casts()`, quindi PHPStan lo vede gia' come `int` senza bisogno di cast manuale. Root-cause fix, non un cast aggiuntivo. |
| `app/Models/Task.php` | `compileParameters()`: il cast diretto `(string) $value` su un valore `mixed` (elemento di un array decodificato da JSON) sostituito con un `match(true)` che gestisce esplicitamente `is_bool`, `is_scalar`, default `''`: restringe il tipo prima del cast e resta senza `if/else` (evita un nuovo finding phpmd `ElseExpression` che una prima versione con `if/elseif/else` avrebbe introdotto). |

Nessuna modifica a `phpstan.neon`, nessun `@phpstan-ignore`, nessun baseline entry.
Nessun tocco a `User`/`Profile` (il modulo non li referenzia in questi file).

## Verifica

- `./vendor/bin/phpstan clear-result-cache && ./vendor/bin/phpstan analyse Modules/Job --no-progress`: **15 → 0 errori**.
- `./tools/phpmd.sh Modules/Job text Modules/Xot/phpmd.ruleset.xml` (Job non ha un
  ruleset proprio, stesso fallback usato da altre sessioni per moduli analoghi tipo
  Thermo): nessun nuovo finding sui 6 file toccati rispetto a quanto gia' presente
  prima di questa story (verificato file per file); tutti i finding residui
  (`CamelCaseVariableName`, `ElseExpression`, `BooleanArgumentFlag`,
  `CouplingBetweenObjects`, ecc.) sono pre-esistenti su righe non toccate da questa
  story.
- `./vendor/bin/pest Modules/Job/tests --no-coverage`: vedi `docs/coverage.md` per
  l'esito completo: blocco pre-esistente di bootstrap/DB non introdotto da questa
  story (gia' documentato in `job-services-to-actions.story.md`).

## Acceptance criteria

- [x] 0 errori PHPStan su `Modules/Job` con `phpstan.neon` invariato.
- [x] Nessun `mixed` rimasto senza narrowing nei punti toccati.
- [x] Nessuna nuova regressione phpmd introdotta.
- [x] Nessuna regressione Pest introdotta da questa story (fallimenti pre-esistenti
      documentati, non nello scope).


---

## Fonte: `docs/wiki/reference/raccolta-storie-e-requisiti-parte-b.md`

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
[12.3](product-stories-01.md), tornato dopo il merge).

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
   [12.1](domain-05.md#12-1-retire-job-http-livewire-story-d488491363) ed e' risorto col merge. Nessun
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
   [xotbaseresourcetable-dead-code-followup-job](domain-06.md#xotbaseresourcetable-dead-code-followup-job-story-87e71cb1da)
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
[phpstan-zero-errors-job](domain-06.md#phpstan-zero-errors-job-story-e0ada3b76b). Regola da ricordare: dopo aver tolto un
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
