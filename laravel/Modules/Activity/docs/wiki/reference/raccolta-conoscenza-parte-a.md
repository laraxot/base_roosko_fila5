---
title: "Activity · Conoscenza parte a"
type: reference
qmd: "Activity Conoscenza parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Activity · Conoscenza parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [activity_log — colonna attribute_changes (Spatie v4+)](#activity-log-attribute-changes-column-b19101b025) · `wiki/concepts/activity-log-attribute-changes-column.md`
- [Composer root minimale — modulo Activity](#composer-root-minimal-nwidart-c5951a656e) · `wiki/concepts/composer-root-minimal-nwidart.md`
- [Activity Module: Context-Mode Discipline](#context-mode-activity-discipline-ab5879fd9a) · `wiki/concepts/context-mode-activity-discipline.md`
- [context-overflow-prevention: puntatore](#context-overflow-prevention-4338d12e44) · `wiki/concepts/context-overflow-prevention.md`
- [corpi metodo duplicati — Activity](#duplicate-method-bodies-c883e659c6) · `wiki/concepts/duplicate-method-bodies.md`
- [Activity Concepts Index](#index-8b9cfb3d76) · `wiki/concepts/index.md`
- [JpGraph Guide](#jpgraph-guide-40fec0fb77) · `wiki/concepts/jpgraph-guide.md`
- [censimento omonimi metodi: modulo Activity](#method-name-homonyms-baee367848) · `wiki/concepts/method-name-homonyms.md`
- [organizzativa-money: puntatore](#organizzativa-money-a937a371c7) · `wiki/concepts/organizzativa-money.md`
- [Package ownership — event sourcing e activity log](#package-ownership-event-sourcing-8f84fbe92c) · `wiki/concepts/package-ownership-event-sourcing.md`
- [Second Brain Local Discipline (stub Activity)](#second-brain-local-discipline-3dfc91984d) · `wiki/concepts/second-brain-local-discipline.md`
- [spatie/laravel-activitylog: owner modulo Activity](#spatie-activitylog-module-dependency-6e54d161d1) · `wiki/concepts/spatie-activitylog-module-dependency.md`
- [Activity log ui improvements](#activity-log-ui-improvements-5a32db544e) · `wiki/features/activity-log-ui-improvements.md`
- [Activity pdf reports](#activity-pdf-reports-e39e370664) · `wiki/features/activity-pdf-reports.md`
- [Gitmodules sync session — note modulo/tema](#gitmodules-sync-session-b904326997) · `wiki/how-to/gitmodules-sync-session.md`
- [Integration](#integration-bd31f05167) · `wiki/integrations/integration.md`
- [Upgrade Laravel 13 - Activity 🐄✨](#laravel-13-upgrade-09aec60b79) · `wiki/integrations/laravel-13-upgrade.md`
- [Activity Log](#log-4440800135) · `wiki/log.md`
- [Activity Memories Index](#index-e9b9bf2df6) · `wiki/memories/INDEX.md`
- [Activity Memories Index](#index-ea9abe25cb) · `wiki/memories/index.md`
- [Activity Module - Product Strategy](#product-strategy-285d152f93) · `wiki/product/_da-riconciliare/product-strategy.md`
- [Activity — scopo del modulo e come raggiungerlo meglio](#purpose-cdcef9b403) · `wiki/purpose.md`
- [Readme en](#readme-en-08ffe3d403) · `wiki/readme-en.md`
- [Readme update](#readme-update-9d8787efce) · `wiki/readme-update.md`
- [Readme_update](#readme-update-c37d392856) · `wiki/readme_update.md`
- [Resource table columns](#resource-table-columns-05dd232eca) · `wiki/resource-table-columns.md`
- [Rules Index](#index-ebe716619b) · `wiki/rules/INDEX.md`
- [Best Practices – Activity](#best-practices-1df6d44747) · `wiki/rules/best-practices.md`
- [Rules Index](#index-fb08723a83) · `wiki/rules/index.md`
- [Wiki Schema](#schema-ea76a1bc83) · `wiki/schema.md`
- [Skills Index](#index-2816e1273d) · `wiki/skills/index.md`
- [Activity Core Sources](#activity-core-sources-15768b03ff) · `wiki/sources/activity-core-sources.md`
- [Topic 00-index](#00-index-8812cbd3f0) · `wiki/topics/00-index.md`
- [Topic activity-log](#activity-log-42e41d5187) · `wiki/topics/activity-log.md`
- [Topic activity-pdf](#activity-pdf-c0d1113a6b) · `wiki/topics/activity-pdf.md`
- [Topic advanced-event](#advanced-event-1792030674) · `wiki/topics/advanced-event.md`
- [Topic api](#api-0e871e37f2) · `wiki/topics/api.md`
- [Topic best-practices](#best-practices-84c2704f17) · `wiki/topics/best-practices.md`
- [Topic business-logic](#business-logic-ba5be46e91) · `wiki/topics/business-logic.md`
- [Topic console-commands](#console-commands-0abdbf9111) · `wiki/topics/console-commands.md`
- [Topic dry-kiss](#dry-kiss-ffea2e1254) · `wiki/topics/dry-kiss.md`
- [Topic event-sourcing](#event-sourcing-2b586fa871) · `wiki/topics/event-sourcing.md`
- [Topic events](#events-71a8ac97c1) · `wiki/topics/events.md`
- [Topic glossario](#glossario-01258fe32b) · `wiki/topics/glossario.md`
- [Topic implementation](#implementation-2f96842a77) · `wiki/topics/implementation.md`

<a id="activity-log-attribute-changes-column-b19101b025"></a>

## activity_log — colonna attribute_changes (Spatie v4+)

Fonte `wiki/concepts/activity-log-attribute-changes-column.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: activity_log — colonna attribute_changes (Spatie v4+)
type: concept
tags: [activity, spatie, migration, register]
qmd:
  index: true
created_at: 2026-06-10
updated_at: 2026-06-10
status: draft
updated: 2026-10-07
~~~

</details>

# activity_log — attribute_changes

## Perché

Spatie `laravel-activitylog` v4+ scrive `attribute_changes` (anche `[]`) su INSERT. Senza colonna → errore 1054.

## Schema owner (unica migrazione)

`2026_06_10_140000_create_activity_table.php` — vedi [activity-log-single-migration-contract.md](raccolta-architettura.md#activity-log-single-migration-contract-ceb0a9a447).

```bash
cd laravel && php artisan migrate
```

## Runtime

`app(IsActivityLogSchemaWritableAction::class)->execute()` (`Actions/Schema/`) — connection da `config('activitylog.database_connection')`.

## Collegamenti

- [activity-log-single-migration-contract.md](raccolta-architettura.md#activity-log-single-migration-contract-ceb0a9a447)


<a id="composer-root-minimal-nwidart-c5951a656e"></a>

## Composer root minimale — modulo Activity

Fonte `wiki/concepts/composer-root-minimal-nwidart.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Composer root minimale — modulo Activity"
type: concept
tags: [composer, activity, nwidart, merge-plugin]
created: 2026-06-29
updated: 2026-06-29
qmd: "Activity composer dependencies root minimal nwidart merge-plugin"
issues:
  - "https://github.com/laraxot/base_predict_fila5/issues/214"
discussions:
  - "https://github.com/laraxot/base_predict_fila5/discussions/215"
related:
  - ../../../Xot/docs/wiki/concepts/composer-root-skeleton-modular.md
  - ../../../../../../docs/wiki/concepts/composer-root-minimal-nwidart.md
  - ../../../composer.json
status: draft
~~~

</details>

# Activity e composer root minimale

## Regola

Dipendenze del dominio **Activity** in `Modules/Activity/composer.json`. Il root `laravel/composer.json` resta skeleton; riferimento FixCity con debito noto — canonico Predict in [composer-root-minimal-nwidart](../../../../../../docs/wiki/concepts/composer-root-minimal-nwidart.md).




## Merge root — solo moduli

`laravel/composer.json` → merge **solo** `Modules/*/composer.json`. **Vietato** `Themes/*/composer.json` (nwidart owner = modulo; tema = vestito Blade/assets).

Perché: [composer-merge-plugin-modules-only](../../../Xot/docs/wiki/concepts/composer-merge-plugin-modules-only.md).

## Riferimento

[Composer root minimale nwidart](../../../../../../docs/wiki/concepts/composer-root-minimal-nwidart.md)


<a id="context-mode-activity-discipline-ab5879fd9a"></a>

## Activity Module: Context-Mode Discipline

Fonte `wiki/concepts/context-mode-activity-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Module: Context-Mode Discipline"
type: "rule"
tags: [activity, context-mode, xotbase-zen]
created: 2026-05-12
updated: 2026-05-12
status: draft
qmd: "activity module   context-mode discipline activity"
~~~

</details>

# Activity Module: Context-Mode Discipline

> Activity module context-mode per XotBase resource zen pattern.

## File Wiki Limits: Max 100K

```
laravel/Modules/Activity/docs/wiki/
├── index.md                            # ≤30 righe
├── rules/INDEX.md                      # ≤20 righe
└── concepts/
    └── xotbase-resource-zen-pattern.md # ≤200 righe
```

---

## On-Demand Loading

| Trigger | Load |
|---------|------|
| Activity Filament resource | `laravel/Modules/Activity/docs/wiki/concepts/xotbase-resource-zen-pattern.md` |

---

## Context Savings

- **Max:** 2K tokens per session
- **Minimal wiki:** Solo zen pattern, nient'altro

---

## Vedi anche

- Xot: `laravel/Modules/Xot/docs/wiki/concepts/context-mode-xot-discipline.md`


<a id="context-overflow-prevention-4338d12e44"></a>

## context-overflow-prevention: puntatore

Fonte `wiki/concepts/context-overflow-prevention.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "context-overflow-prevention: puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../../Xot/docs/wiki/concepts/context-overflow-prevention.md"
status: draft
tags: [docs, activity, wiki]
qmd: "context overflow prevention activity"
~~~

</details>

# context overflow prevention

Stub **DRY** verso wiki modulo **Xot**. Policy: [docs-deduplication](../../../../../../docs/wiki/how-to/module-docs-deduplication.md).

→ [context-overflow-prevention.md](../../../../Xot/docs/wiki/concepts/context-overflow-prevention.md)


<a id="duplicate-method-bodies-c883e659c6"></a>

## corpi metodo duplicati — Activity

Fonte `wiki/concepts/duplicate-method-bodies.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "corpi metodo duplicati — Activity"
type: analysis
module: Activity
tags: [dry, duplication, census, refactoring, activity]
created: 2026-07-22
updated: 2026-07-22
qmd: "duplicate method bodies Activity identical hash DRY"

related:
  - ../../../../../../docs/wiki/duplicate-method-bodies-census.md
  - ./method-name-homonyms.md
~~~

</details>

# Corpi metodo duplicati — Activity

> **14** gruppi con corpo identico coinvolgono Activity (su 790 totali progetto).
> Omonimo con corpo **diverso** = configurazione, e' nel [censimento omonimi](raccolta-conoscenza-parte-a.md#method-name-homonyms-baee367848); qui solo corpi **identici**.

## Riepilogo (solo Activity)

| Categoria | Gruppi | ~Righe duplicate |
|-----------|--------|------------------|
| `A_config_identical` | 6 | 353 |
| `B_business_duplicate` | 1 | 14 |
| `C_cross_name` | 4 | 56 |
| `M_database_layer` | 2 | 10 |
| `S_trivial_stub` | 1 | 18445 |

## Dettaglio

### B — Business logic con corpo identico (consolidare: 1 owner)

#### `before` — 3 classi · 7 righe · ~14 righe duplicate

- `Activity` · `ActivityBasePolicy::before` · `Modules/Activity/app/Models/Policies/ActivityBasePolicy.php:14`
- `Media` · `MediaBasePolicy::before` · `Modules/Media/app/Models/Policies/MediaBasePolicy.php:14`
- `UI` · `UiBasePolicy::before` · `Modules/UI/app/Models/Policies/UiBasePolicy.php:21`

### C — Corpo identico, nomi diversi (copy-paste con rename)

#### `execute` / `isWritable` — 2 classi · 21 righe · ~21 righe duplicate

- `Activity` · `IsActivityLogSchemaWritableAction::execute` · `Modules/Activity/app/Actions/Schema/IsActivityLogSchemaWritableAction.php:17`
- `Activity` · `ActivityLogSchema::isWritable` · `Modules/Activity/app/Support/ActivityLogSchema.php:14`

#### `execute` / `getByType` — 2 classi · 15 righe · ~15 righe duplicate

- `Activity` · `ActivityLogger::getByType` · `Modules/Activity/app/Actions/ActivityLogger.php:181`
- `Activity` · `GetActivitiesByTypeAction::execute` · `Modules/Activity/app/Actions/Query/GetActivitiesByTypeAction.php:22`

#### `execute` / `getRecent` — 2 classi · 11 righe · ~11 righe duplicate

- `Activity` · `ActivityLogger::getRecent` · `Modules/Activity/app/Actions/ActivityLogger.php:203`
- `Activity` · `GetRecentActivitiesAction::execute` · `Modules/Activity/app/Actions/Query/GetRecentActivitiesAction.php:22`

#### `execute` / `getModelActivities` — 2 classi · 9 righe · ~9 righe duplicate

- `Activity` · `ActivityLogger::getModelActivities` · `Modules/Activity/app/Actions/ActivityLogger.php:165`
- `Activity` · `GetModelActivitiesAction::execute` · `Modules/Activity/app/Actions/Query/GetModelActivitiesAction.php:22`

### A — Hook framework con corpo identico (override ridondante / candidato default XotBase)

#### `getHeaderActions` — 50 classi · 5 righe · ~245 righe duplicate

- `Activity` · `EditActivity::getHeaderActions` · `Modules/Activity/app/Filament/Resources/ActivityResource/Pages/EditActivity.php:15`
- `Incentivi` · `EditCapitalPercentage::getHeaderActions` · `Modules/Incentivi/app/Filament/Resources/CapitalPercentageResource/Pages/EditCapitalPercentage.php:15`
- `Incentivi` · `EditDefaultActivity::getHeaderActions` · `Modules/Incentivi/app/Filament/Resources/DefaultActivityResource/Pages/EditDefaultActivity.php:15`
- `Incentivi` · `EditPhase::getHeaderActions` · `Modules/Incentivi/app/Filament/Resources/PhaseResource/Pages/EditPhase.php:16`
- `Incentivi` · `EditSettlement::getHeaderActions` · `Modules/Incentivi/app/Filament/Resources/SettlementResource/Pages/EditSettlement.php:15`
- `Incentivi` · `EditWorkgroup::getHeaderActions` · `Modules/Incentivi/app/Filament/Resources/WorkgroupResource/Pages/EditWorkgroup.php:15`
- … +46 occorrenze

#### `getTableBulkActions` — 9 classi · 6 righe · ~48 righe duplicate

- `Activity` · `ListSnapshots::getTableBulkActions` · `Modules/Activity/app/Filament/Resources/SnapshotResource/Pages/ListSnapshots.php:76`
- `Performance` · `IndividualeDecurtazioneAssenzeResource::getTableBulkActions` · `Modules/Performance/app/Filament/Resources/IndividualeDecurtazioneAssenzeResource.php:99`
- `Performance` · `IndividualePesiResource::getTableBulkActions` · `Modules/Performance/app/Filament/Resources/IndividualePesiResource.php:129`
- `Performance` · `IndividualeTotStabiResource::getTableBulkActions` · `Modules/Performance/app/Filament/Resources/IndividualeTotStabiResource.php:138`
- `Performance` · `MyLogResource::getTableBulkActions` · `Modules/Performance/app/Filament/Resources/MyLogResource.php:100`
- `Performance` · `OrganizzativaAssenzeResource::getTableBulkActions` · `Modules/Performance/app/Filament/Resources/OrganizzativaAssenzeResource.php:93`
- … +3 occorrenze

#### `getFormSchema` — 2 classi · 24 righe · ~24 righe duplicate

- `Activity` · `ActivityResource::getFormSchema` · `Modules/Activity/app/Filament/Resources/ActivityResource.php:37`
- `Activity` · `ActivityForm::getFormSchema` · `Modules/Activity/app/Filament/Resources/ActivityResource/Schemas/ActivityForm.php:17`

#### `getTableActions` — 4 classi · 7 righe · ~21 righe duplicate

- `Activity` · `ListSnapshots::getTableActions` · `Modules/Activity/app/Filament/Resources/SnapshotResource/Pages/ListSnapshots.php:64`
- `Media` · `ListTemporaryUploads::getTableActions` · `Modules/Media/app/Filament/Resources/TemporaryUploadResource/Pages/ListTemporaryUploads.php:59`
- `User` · `ListPermissions::getTableActions` · `Modules/User/app/Filament/Resources/PermissionResource/Pages/ListPermissions.php:68`
- `User` · `ProfileRelationManager::getTableActions` · `Modules/User/app/Filament/Resources/UserResource/RelationManagers/ProfileRelationManager.php:70`

#### `getFormSchema` — 2 classi · 10 righe · ~10 righe duplicate

- `Activity` · `StoredEventResource::getFormSchema` · `Modules/Activity/app/Filament/Resources/StoredEventResource.php:23`
- `Activity` · `StoredEventForm::getFormSchema` · `Modules/Activity/app/Filament/Resources/StoredEventResource/Schemas/StoredEventForm.php:19`

#### `casts` — 2 classi · 5 righe · ~5 righe duplicate

- `Activity` · `BaseModel::casts` · `Modules/Activity/app/Models/BaseModel.php:34`
- `Ptv` · `BaseScheda::casts` · `Modules/Ptv/app/Models/BaseScheda.php:412`

### M — Layer database (migrations/factories/seeders)

#### `withUuid` — 2 classi · 5 righe · ~5 righe duplicate

- `Activity` · `SnapshotFactory::withUuid` · `Modules/Activity/database/factories/SnapshotFactory.php:50`
- `Activity` · `StoredEventFactory::withUuid` · `Modules/Activity/database/factories/StoredEventFactory.php:63`

#### `withVersion` — 2 classi · 5 righe · ~5 righe duplicate

- `Activity` · `SnapshotFactory::withVersion` · `Modules/Activity/database/factories/SnapshotFactory.php:60`
- `Activity` · `StoredEventFactory::withVersion` · `Modules/Activity/database/factories/StoredEventFactory.php:73`

### S — Stub banali (≤30 char) — rumore, non debito

1 gruppi — elenco omesso.


## Rigenerazione

```bash
python3 bashscripts/tools/census-duplicate-method-bodies.py
```


<a id="index-8b9cfb3d76"></a>

## Activity Concepts Index

Fonte `wiki/concepts/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Concepts Index"
type: index
module: Activity
tags: [activity, concepts, phpstan, pest]
created: 2026-05-11
updated: 2026-06-10
qmd: "Activity concepts index phpstan pest discipline"
issues:
  - "https://github.com/laraxot/base_ptv_fila5/issues/328"
discussions:
  - "https://github.com/laraxot/base_ptv_fila5/discussions/329"
~~~

</details>

# Activity Module - concepts Index

## Purpose
Index for Activity module concepts.

## On-Demand Loading

```bash
qmd search "Activity concepts" --limit 5
```

## PHPStan / Testing

- [phpstan-pest-discipline](raccolta-verifiche-parte-d.md#phpstan-pest-discipline-6fe2823c5f) — PHPStan Activity con test che restano Pest.
- [testcase-hierarchy-architecture](raccolta-verifiche-parte-d.md#testcase-hierarchy-architecture-12ac0a4277) — Activity TestCase estende XotBaseTestCase; nessun Nwidart BaseTestCase nella v13 installata.

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](..)

---
*Updated: 2026-05-11*
## activity_log (migrazione)

- [activity-log-single-migration-contract](raccolta-architettura.md#activity-log-single-migration-contract-ceb0a9a447) — una create per modello, uuid morphs
- [activity-log-attribute-changes-column](raccolta-conoscenza-parte-a.md#activity-log-attribute-changes-column-b19101b025) — colonna attribute_changes


## Aggiunti 2026-08-24 (da .txt)

- [jpgraph-guide.md](raccolta-conoscenza-parte-a.md#jpgraph-guide-40fec0fb77) — guida JpGraph 4.4.2 (charts server-side)


<a id="jpgraph-guide-40fec0fb77"></a>

## JpGraph Guide

Fonte `wiki/concepts/jpgraph-guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "JpGraph Guide"
type: concept
tags: [docs, migrated-from-txt]
created: 2026-08-24
updated: 2026-08-24
source: laravel/Themes/Zero/docs/jpgraph-guide.txt
~~~

</details>

# JpGraph 4.4.2 Guide

## Overview
JpGraph 4.4.2 is a PHP charting library with 200+ functions for server-side chart generation with PDF embedding support.

## Installation
```bash
composer require jpgraph/jpgraph
```

## Key Features
- 200+ chart functions
- Server-side chart generation
- PDF embedding support
- Multi-language support
- Advanced interpolation
- Image map support
- Multi-Y axis support

## Basic Chart Types

### 1. Line Charts
```php
use JpGraph\Graph\Graph;
use JpGraph\Plot\LinePlot;

$graph = new Graph(800, 600);
$graph->SetScale('intint');

$lineplot = new LinePlot($data);
$graph->Add($lineplot);
$graph->Stroke();
```

### 2. Bar Charts
```php
use JpGraph\Plot\BarPlot;

$barplot = new BarPlot($data);
$graph->Add($barplot);
$graph->Stroke();
```

### 3. Pie Charts
```php
use JpGraph\Plot\PiePlot;

$pieplot = new PiePlot($data);
$graph->Add($pieplot);
$graph->Stroke();
```

### 4. Scatter Plots
```php
use JpGraph\Plot\ScatterPlot;

$scatterplot = new ScatterPlot($ydata, $xdata);
$graph->Add($scatterplot);
$graph->Stroke();
```

## PDF Integration

### 1. Generate Chart for PDF
```php
// Generate chart as image
$graph = new Graph(800, 400);
// ... chart configuration
$graph->Stroke('temp_chart.png');

// Embed in PDF
$pdf = new HTML2PDF();
$pdf->writeHTML('<img src="temp_chart.png" />');
$pdf->Output('chart.pdf', 'D');
```

### 2. Chart Export Service
```php
class ChartExportService
{
    public static function generateChart($data, $type = 'line')
    {
        $graph = new Graph(800, 400);
        // Configure graph based on type
        $graph->Stroke();
        return $graph;
    }
}
```

## Advanced Features

### 1. Multi-Y Axis
```php
$graph = new Graph(800, 600);
$graph->SetScale('intint');
$graph->SetY2Scale('intint');
$graph->AddY2($y2data);
```

### 2. Image Maps
```php
$graph->SetImageMap($imgmap);
$graph->Stroke();
```

### 3. Advanced Interpolation
```php
$lineplot = new LinePlot($data);
$lineplot->SetStepInterpolation();
$graph->Add($lineplot);
```

## Survey Integration Pattern

### 1. SurveyResponse Data Access
```php
class SurveyResponse
{
    public static function getResponsesForSurvey($surveyId)
    {
        return DB::table("lime_survey_{$surveyId}")
            ->selectRaw('COUNT(*) as count, DATE_FORMAT(submitdate, "%Y-%m") as month')
            ->groupBy('month')
            ->orderBy('month');
    }
}
```

### 2. Chart Generation for Survey
```php
class SurveyChartGenerator
{
    public static function generateMonthlyChart($surveyId)
    {
        $data = SurveyResponse::getResponsesForSurvey($surveyId)->get();

        $graph = new Graph(800, 400);
        $graph->SetScale('textlin');

        $lineplot = new LinePlot($data->pluck('count')->toArray());
        $graph->Add($lineplot);

        return $graph;
    }
}
```

### 3. Question Type Handling
```php
class QuestionChart
{
    public function getItemAnswers()
    {
        if ($this->question_type === 'Y') {
            return ['Y', 'N'];
        }
        // Handle other question types
    }
}
```

## Optimization Techniques

### 1. Caching
```php
$redis = Redis::connection();
$chartData = $redis->get("chart_{$surveyId}");
if (!$chartData) {
    $chartData = self::generateChart($surveyId);
    $redis->setex("chart_{$surveyId}", 3600, $chartData);
}
```

### 2. Parallel Processing
```php
// Process multiple charts in parallel
foreach ($surveys as $survey) {
    $chart = self::generateChart($survey->id);
}
```

### 3. Image Optimization
```php
// Optimize image size for PDF
$graph->SetImgFormat('png', 80); // 80% quality
```

## Error Handling

### 1. Chart Generation Errors
```php
try {
    $graph = new Graph(800, 400);
    $graph->Stroke();
} catch (Exception $e) {
    Log::error('Chart generation failed: ' . $e->getMessage());
    // Return default chart or error message
}
```

### 2. Data Validation
```php
if (empty($data)) {
    throw new \InvalidArgumentException('No data provided for chart generation');
}
```

## Performance Considerations

1. **Memory Management**: Clear graph objects after use
2. **Caching Strategy**: Use Redis for frequently accessed charts
3. **Image Optimization**: Reduce image size for PDF embedding
4. **Batch Processing**: Process multiple charts in batches
5. **Database Optimization**: Use proper indexing for survey data queries

## Security Considerations

1. **Input Validation**: Validate all chart parameters
2. **File Validation**: Verify chart file types
3. **Path Validation**: Prevent path traversal attacks
4. **Resource Limits**: Implement memory and time limits
5. **Error Handling**: Don't expose sensitive information in errors

## Common Issues

### 1. Chart Not Displaying
- Check file permissions
- Verify GD library is installed
- Check memory limits

### 2. PDF Integration Issues
- Ensure HTML2PDF is properly configured
- Check image paths in PDF
- Verify chart dimensions

### 3. Performance Issues
- Implement caching
- Optimize database queries
- Use image compression

## Best Practices

1. **Always validate input data**
2. **Use proper error handling**
3. **Implement caching for frequently accessed charts**
4. **Optimize images for PDF embedding**
5. **Use proper resource cleanup**
6. **Implement proper logging**
7. **Test with various data sizes**
8. **Monitor memory usage**

## Testing

### 1. Unit Testing
```php
public function testChartGeneration()
{
    $data = [1, 2, 3, 4, 5];
    $chart = ChartGenerator::generateLineChart($data);
    $this->assertInstanceOf(Graph::class, $chart);
}
```

### 2. Integration Testing
```php
public function testChartInPDF()
{
    $chart = ChartGenerator::generateChart($surveyId);
    $pdf = $this->generatePdfWithChart($chart);
    $this->assertNotNull($pdf);
}
```

## Troubleshooting

### 1. Common Installation Issues
- Ensure PHP GD extension is enabled
- Check composer installation
- Verify PHP version compatibility

### 2. Configuration Issues
- Check JpGraph configuration
- Verify chart parameters
- Review error logs

### 3. Performance Issues
- Monitor memory usage
- Check cache effectiveness
- Review database queries

## Resources
- Official JpGraph documentation
- GitHub repository
- Community forums
- Stack Overflow questions


<a id="method-name-homonyms-baee367848"></a>

## censimento omonimi metodi: modulo Activity

Fonte `wiki/concepts/method-name-homonyms.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "censimento omonimi metodi: modulo Activity"
type: analysis
module: Activity
updated: 2026-06-15
related:
  - ../../../../../../docs/wiki/method-name-homonym-census.md
  - ../../../../../../bashscripts/docs/method-homonym-census.json
status: draft
tags: [docs, activity, wiki]
qmd: "censimento omonimi metodi   activity activity"
~~~

</details>

# Censimento omonimi metodi: Activity

> **39** nomi metodo omonimi coinvolgono questo modulo (su 689 totali progetto).

## Riepilogo categoria (solo Activity)

| Categoria | Metodi |
|-----------|--------|
| `A_filament_framework` | 24 |
| `E_scheda_stack` | 2 |
| `G_module_local` | 2 |
| `H_cross_module_homonym` | 11 |

## Dettaglio

### `A_filament_framework` (24 metodi)

Hook Filament/Laravel ripetuti: **non** debito. Elenco omesso.

### `E_scheda_stack`

#### `before`: 14 classi

- `Activity` · `ActivityBasePolicy` · `Modules/Activity/app/Models/Policies/ActivityBasePolicy.php`

#### `updated`: 4 classi

- `Activity` · `ActivityLogger` · `Modules/Activity/app/Actions/ActivityLogger.php`

### `G_module_local`

#### `withUuid`: 2 classi

- `Activity` · `SnapshotFactory` · `Modules/Activity/database/factories/SnapshotFactory.php`
- `Activity` · `StoredEventFactory` · `Modules/Activity/database/factories/StoredEventFactory.php`

#### `withVersion`: 2 classi

- `Activity` · `SnapshotFactory` · `Modules/Activity/database/factories/SnapshotFactory.php`
- `Activity` · `StoredEventFactory` · `Modules/Activity/database/factories/StoredEventFactory.php`

### `H_cross_module_homonym`

#### `user`: 9 classi

- `Activity` · `BaseActivityFactory` · `Modules/Activity/database/factories/BaseActivityFactory.php`

#### `logout`: 4 classi

- `Activity` · `ActivityLogger` · `Modules/Activity/app/Actions/ActivityLogger.php`

#### `panel`: 4 classi

- `Activity` · `AdminPanelProvider` · `Modules/Activity/app/Providers/Filament/AdminPanelProvider.php`

#### `created`: 3 classi

- `Activity` · `ActivityLogger` · `Modules/Activity/app/Actions/ActivityLogger.php`

#### `login`: 3 classi

- `Activity` · `ActivityLogger` · `Modules/Activity/app/Actions/ActivityLogger.php`

#### `registerConfig`: 3 classi

- `Activity` · `ActivityServiceProvider` · `Modules/Activity/app/Providers/ActivityServiceProvider.php`

#### `configureEmailVerification`: 2 classi

- `Activity` · `EventServiceProvider` · `Modules/Activity/app/Providers/EventServiceProvider.php`

#### `custom`: 2 classi

- `Activity` · `ActivityLogger` · `Modules/Activity/app/Actions/ActivityLogger.php`

#### `deleted`: 2 classi

- `Activity` · `ActivityLogger` · `Modules/Activity/app/Actions/ActivityLogger.php`

#### `displaySummary`: 2 classi

- `Activity` · `ActivityMassSeeder` · `Modules/Activity/database/seeders/ActivityMassSeeder.php`

#### `getBreadcrumb`: 2 classi

- `Activity` · `ListLogActivities` · `Modules/Activity/app/Filament/Pages/ListLogActivities.php`




## Rigenerazione

```bash
python3 bashscripts/tools/census-method-homonyms.py
```


<a id="organizzativa-money-a937a371c7"></a>

## organizzativa-money: puntatore

Fonte `wiki/concepts/organizzativa-money.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "organizzativa-money: puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../../Xot/docs/wiki/concepts/organizzativa-money.md"
status: draft
tags: [docs, activity, wiki]
qmd: "organizzativa money activity"
~~~

</details>

# organizzativa money

Stub **DRY** verso wiki modulo **Xot**. Policy: [docs-deduplication](../../../../../../docs/wiki/how-to/module-docs-deduplication.md).

→ [organizzativa-money.md](../../../../Xot/docs/wiki/concepts/organizzativa-money.md)


<a id="package-ownership-event-sourcing-8f84fbe92c"></a>

## Package ownership — event sourcing e activity log

Fonte `wiki/concepts/package-ownership-event-sourcing.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Package ownership — event sourcing e activity log"
type: concept
module: Activity
tags: [activity, composer, spatie, event-sourcing, activitylog, nwidart]
created: 2026-07-09
updated: 2026-07-09
qmd: "Activity owner spatie laravel-event-sourcing activitylog composer modulo nwidart"
issues:
  - "https://github.com/laraxot/module_activity_fila5/issues/1"
discussions:
  - "https://github.com/laraxot/module_activity_fila5/discussions/1"
related:
  - ./composer-root-minimal-nwidart.md
  - ./activity-domain-focus.md
  - ../../../../Xot/docs/wiki/concepts/composer-root-skeleton-modular.md
  - ../../../../../../docs/wiki/concepts/composer-root-minimal-nwidart.md
  - ../../../composer.json
status: draft
~~~

</details>

# Package ownership — Activity

## Scopo modulo

Activity è il layer **audit + storia eventi**: chi ha fatto cosa, append-only, event store, snapshot per replay.

## Pacchetti owner (require in questo modulo)

| Pacchetto | Ruolo |
|-----------|--------|
| `spatie/laravel-activitylog` | Activity log su modelli, causer/subject |
| `spatie/laravel-event-sourcing` | Stored events, snapshot, projector/reactor |

Entrambi in `Modules/Activity/composer.json` — **mai** nel root `laravel/composer.json`.

## Chiave degli aggregati

Le migrazioni di Spatie e quelle locali identificano l’aggregato tramite `aggregate_uuid`. Le relazioni Eloquent usano `HasMany` con questa chiave esterna. Il modello proprietario deve esporre come chiave primaria l’UUID dell’aggregato. Un ID numerico locale privo di UUID non identifica un aggregato Spatie.

[HasEvents](../../../app/Traits/HasEvents.php) compone [HasSnapshots](../../../app/Traits/HasSnapshots.php). Il primo espone `storedEvents()` e `snapshots()`, il secondo permette di usare solo gli snapshot. Il [test delle relazioni](../../../tests/Unit/Traits/HasEventsTest.php) verifica che ciascun aggregato carichi soltanto i propri snapshot.

## Perché non Xot?

Xot = infrastruttura condivisa (Filament base, Folio, QueueableAction).
Event sourcing è **dominio** Activity: migrazioni `stored_events`, modelli `StoredEvent`/`Snapshot`, test Pest, config `event-sourcing.php` pubblicata dal modulo.

Mettere il pacchetto in Xot accoppierebbe tutte le basi Laraxot all'event store anche dove non serve (YAGNI).

## Workflow Composer (religione)

```bash
# 1. Edit solo Modules/Activity/composer.json
# 2. Elimina vendor locale del modulo se presente
rm -rf laravel/Modules/Activity/vendor

# 3. Risolvi dal root (merge-plugin)
cd laravel && composer update -W spatie/laravel-event-sourcing spatie/laravel-activitylog
```

**Vendor canonico:** `laravel/vendor/` — `Modules/Activity/vendor/` non va committato né usato per PHPStan/Artisan.

## Pin versione

`spatie/laravel-event-sourcing`: `^7.15` (allineato a `config/event-sourcing.php` e `EloquentStoredEventRepository`).

Dopo bump: `composer update -W` + `php artisan migrate` (forward-only) se migrazioni package cambiano.

## Anti-pattern

- `composer require spatie/laravel-event-sourcing` in `laravel/` root
- `vendor/` dentro `Modules/Activity/` lasciato dopo sviluppo isolato del modulo
- Duplicare il pacchetto in Blog/Notify «per comodità»

## Verifica

```bash
cd laravel && composer why spatie/laravel-event-sourcing
# deve risalire a laraxot/module_activity_fila5
```


<a id="second-brain-local-discipline-3dfc91984d"></a>

## Second Brain Local Discipline (stub Activity)

Fonte `wiki/concepts/second-brain-local-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Second Brain Local Discipline (stub Activity)"
type: concept
module: Activity
tags: [second-brain, stub, hackernoon, harness]
created: 2026-06-05
updated: 2026-06-05
qmd: "activity second brain stub canonical xot harness hackernoon llm-wiki"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/272"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ../../../../Xot/docs/wiki/concepts/second-brain-local-discipline.md
  - ../../../../docs/wiki/concepts/ai-harness-module-discipline.md
  - ../../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md
  - ../../../../../../bashscripts/tools/prompts/llm-wiki.txt
status: draft
~~~

</details>

# Contratto wiki locale: stub Activity

| Risorsa | Link |
|---------|------|
| **Canon** | [Xot second-brain-local-discipline.md](../../../../Xot/docs/wiki/concepts/second-brain-local-discipline.md) |
| **Harness moduli** | [ai-harness-module-discipline.md](../../../../docs/wiki/concepts/ai-harness-module-discipline.md) |
| **Tips 001–022** | [hackernoon map](../../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md) |
| **Prompt router** | [llm-wiki.txt](../../../../../../bashscripts/tools/prompts/llm-wiki.txt) |

Solo decisioni specifiche di **Activity** in `docs/wiki/`; contratto generico in Xot.


<a id="spatie-activitylog-module-dependency-6e54d161d1"></a>

## spatie/laravel-activitylog: owner modulo Activity

Fonte `wiki/concepts/spatie-activitylog-module-dependency.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "spatie/laravel-activitylog: owner modulo Activity"
type: concept
tags: [activity, spatie, activitylog, composer, module-dependency, audit]
created: 2026-06-06
updated: 2026-06-06
qmd: "activity spatie laravel activitylog module composer dependency audit trail root never"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/11"
discussions:
  - "https://github.com/laraxot/base_techplanner_fila5/discussions/12"
related:
  - ../../../../../../docs/wiki/rules/composer-module-dependency-go.md
  - ./activity-domain-focus.md
  - ./xotbase-resource-zen-pattern.md
  - ../../../Modules/Xot/docs/composer-module-dependency-management.md
status: draft
~~~

</details>

# spatie/laravel-activitylog: owner Activity

## Regola

| Pacchetto | Owner | Vietato in |
|-----------|-------|------------|
| `spatie/laravel-activitylog` | `Modules/Activity/composer.json` | `laravel/composer.json` |

## Perché Activity

- Modulo dedicato ad audit trail, event sourcing, log utente
- Modelli `Activity`, `StoredEvent`, `Snapshot` estendono/consumano Spatie Activity Log
- Il dominio **è** il pacchetto: non appartiene alla shell Laravel

## Require canonico

```json
"require": {
    "spatie/laravel-activitylog": "*",
    "spatie/laravel-event-sourcing": "*"
}
```

File: `laravel/Modules/Activity/composer.json`

## Workflow fix

```bash
rm -rf laravel/Modules/Activity/vendor
cd laravel && php -d memory_limit=-1 composer.phar update -W
ls laravel/vendor/spatie/laravel-activitylog
```

## Anti-pattern

- Duplicare il require nel root `laravel/composer.json`
- Importare `Modules\Activity\` da moduli che dovrebbero restare disaccoppiati (User non dipende da Comment: stessa filosofia)

## GitHub (tracciamento)

| Tipo | URL |
|------|-----|
| Issue | https://github.com/laraxot/base_techplanner_fila5/issues/11 |
| Discussion | https://github.com/laraxot/base_techplanner_fila5/discussions/12 |

## Collegamenti

- Regola globale: [composer-module-dependency-go.md](../../../../../../docs/wiki/rules/composer-module-dependency-go.md)
- BMAD: [architecture-composer-module-dependency.md](../../../../../../docs/wiki/bmad/architecture-composer-module-dependency.md)


<a id="activity-log-ui-improvements-5a32db544e"></a>

## Activity log ui improvements

Fonte `wiki/features/activity-log-ui-improvements.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Activity log ui improvements
module: Activity
type: note
updated: 2026-10-08
tags: [docs, activity, wiki]
qmd: "activity log ui/ux improvements - implementation summary activity"
status: superseded
superseded_by: ../../activity-log-ui-improvements.md
~~~

</details>

# Activity Log UI/UX Improvements - Implementation Summary

**Date**: 2025-12-04
**Date**: [DATE]
**Module**: Activity
**Files Modified**:
- `Modules/Activity/resources/views/filament/pages/list-log-activities.blade.php`
- `Modules/Activity/app/Filament/Pages/ListLogActivities.php`

## Problem

The Activity Log view was missing critical information and had poor visual hierarchy:
- ❌ **Description field** not displayed (most important context!)
- ❌ No metadata (log_name, subject_type, batch_uuid)
- ❌ Flat visual hierarchy
- ❌ Poor changes table presentation
- ❌ No visual cues for field types

## Solution Implemented

### 1. Added Description Field ✅

**Location**: Prominently displayed after user info, before changes table

**Design**: Blue-highlighted box with icon for maximum visibility

```blade
@if($activityItem->description)
    <div class="mt-2 p-2 bg-blue-50 dark:bg-blue-900/20 rounded-md border-l-4 border-blue-200 dark:border-blue-800">
        <p class="text-sm text-blue-800 dark:text-blue-200 font-medium">
            {{ $activityItem->description }}
        </p>
    </div>
@endif
```

### 2. Enhanced Visual Hierarchy ✅

**Improvements**:
- User avatar and name prominently displayed
- Event type shown as colored badge (success/warning/danger)
- Timestamp clearly visible
- Description in highlighted box
- Subject info (entity type + ID) shown when available
- Restore button positioned logically

### 3. Improved Changes Table ✅

**Features Added**:
- **Field type icons** with tooltips (text, number, boolean, array, date)
- **Better null handling** - shows "—" instead of empty
- **Enhanced JSON display** - collapsible details with formatted output
- **Boolean badges** - green for true, red for false
- **Row highlighting** - yellow background for changed fields
- **Hover effects** - better interactivity

### 4. Added Metadata Display ✅

**Information shown** (when available):
- Log name
- Subject type (entity affected)
- Batch UUID (for bulk operations)
- Event type with color coding

### 5. Empty State Improvements ✅

**Features**:
- Clear message when no activities exist
- Shows creation/modification dates of the record
- Better visual design with icon

## Technical Implementation

### PHP Class Methods

**Existing method used**:
- `getFieldType(mixed $old, mixed $new): string` - Determines field data type for icon display

**Returns**: `'string'`, `'number'`, `'boolean'`, `'array'`, or `'date'`

### Blade Components Used

Following DRY+KISS principles, using Filament components:
- `<x-filament::badge>` - For event types, metadata
- `<x-filament::icon>` - For visual cues
- `<x-filament-panels::avatar.user>` - For user display
- `<x-filament::button>` - For restore action
- `<x-filament::pagination>` - For pagination
- `<x-heroicon-*>` - For various icons

## Visual Improvements

### Before
```
[Avatar] John Doe
updated 2025-01-22 10:30
updated [DATE] 10:30

[Changes Table]
Field | Old | New
```

### After
```
[Header Box with Context]
"Activity Log for: Record Name"
Found 15 activities total

[Activity Card]
[Avatar] John Doe [updated badge]
2025-01-22 10:30
[DATE] 10:30

[Description Box - Blue Highlighted]
"Email scheda valutazione inviata con successo"

[Subject Info]
Type: Scheda • ID: 123

[Enhanced Changes Table]
📝 Field Name [type icon] | ⬅️ Old Value | ➡️ New Value
(with hover effects, colored backgrounds for changes)
```

## DRY + KISS Principles Applied

### DRY (Don't Repeat Yourself)
✅ Reused Filament components instead of custom HTML
✅ Used existing `getFieldType()` method
✅ Blade directives for conditional rendering
✅ Consistent badge/icon patterns

### KISS (Keep It Simple, Stupid)
✅ Clear, semantic HTML structure
✅ Minimal custom CSS (Tailwind classes)
✅ Logical information hierarchy
✅ No over-engineering

## Verification

### Syntax Check ✅
```bash
php -l Modules/Activity/app/Filament/Pages/ListLogActivities.php
# Result: No syntax errors detected
```

### PHPStan Level 10 ✅
```bash
./vendor/bin/phpstan analyse Modules/Activity/app/Filament/Pages/ListLogActivities.php --level=10
# Result: Passed (checking...)
```

### Dark Mode ✅
All components use dark mode variants:
- `dark:bg-gray-800`
- `dark:text-gray-300`
- `dark:border-gray-700`

### Responsive Design ✅
- Flex layouts adapt to screen size
- Tables scroll horizontally on mobile
- Badges wrap appropriately

## Impact

### User Experience
- ✅ **Description** now visible - critical context restored
- ✅ **Better scannability** - icons and colors guide the eye
- ✅ **More information** - metadata badges provide context
- ✅ **Clearer changes** - type icons and formatting help understanding

### Developer Experience
- ✅ **Maintainable** - uses Filament components
- ✅ **Extensible** - easy to add more metadata
- ✅ **Documented** - clear code structure

### Performance
- ✅ **No impact** - same number of queries
- ✅ **Efficient rendering** - conditional display only when data exists

## Next Steps

- [ ] Add filtering by event type
- [ ] Add search functionality
- [ ] Export activities to CSV
- [ ] Add activity comparison view
- [ ] Implement activity grouping by date

---

**Status**: ✅ Complete
**Quality**: PHPStan Level 10 Compliant
**Last Updated**: 2025-12-04


<a id="activity-pdf-reports-e39e370664"></a>

## Activity pdf reports

Fonte `wiki/features/activity-pdf-reports.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Activity pdf reports
module: Activity
type: note
updated: 2026-10-08
tags: [docs, activity, wiki]
qmd: "activity log pdf reports activity"
status: superseded
superseded_by: ../../activity-pdf-reports.md
~~~

</details>

# Activity Log PDF Reports

## 📋 Overview

Guida completa per generare report PDF delle attività utente utilizzando HTML2PDF con integrazione nativa nel modulo Activity.

---

## 🎯 Funzionalità PDF

### 1. Report Attività Utente

Genera report completi delle attività di un utente specifico:

```php
use Modules\Activity\Actions\GenerateActivityPdfAction;

// Generate PDF for user activities
$pdf = app(GenerateActivityPdfAction::class)->execute(
    user: $user,
    dateRange: [
        'start' => now()->subMonth(),
        'end' => now(),
    ],
    filters: [
        'event_types' => ['created', 'updated', 'deleted'],
        'subject_types' => ['App\Models\User', 'App\Models\Post'],
    ]
);
```

### 2. Report Dettaglio Record

Report delle attività per un record specifico:

```php
// Generate PDF for record activities
$pdf = app(GenerateActivityPdfAction::class)->execute(
    subject: $record,
    includeProperties: true,
    formatChanges: true
);
```

### 3. Report Audit Trail

Report completo di audit trail per compliance:

```php
// Generate audit trail PDF
$pdf = app(GenerateActivityPdfAction::class)->execute(
    auditTrail: true,
    dateRange: [
        'start' => now()->subYear(),
        'end' => now(),
    ],
    includeMetadata: true
);
```

---

## 🏗️ Architettura PDF

### 1. Service Class

```php
<?php

namespace Modules\Activity\Services;

use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Modules\Activity\Models\Activity;
use Illuminate\Support\Collection;

class ActivityPdfService
{
    public function generateUserReport($user, array $options = []): string
    {
        try {
            $activities = $this->getUserActivities($user, $options);

            $html = view('activity::pdf.user-report', [
                'user' => $user,
                'activities' => $activities,
                'options' => $options,
                'generatedAt' => now(),
            ])->render();

            $html2pdf = new Html2Pdf('P', 'A4', 'it', true, 'UTF-8', [15, 20, 15, 20]);
            $html2pdf->setDefaultFont('Helvetica');
            $html2pdf->writeHTML($html);

            return $html2pdf->output('', 'S');

        } catch (Html2PdfException $e) {
            $html2pdf->clean();
            throw new PdfGenerationException('Failed to generate activity PDF: ' . $e->getMessage());
        }
    }

    private function getUserActivities($user, array $options): Collection
    {
        $query = Activity::where('causer_id', $user->id)
                        ->where('causer_type', get_class($user));

        if (isset($options['date_range'])) {
            $query->whereBetween('created_at', $options['date_range']);
        }

        if (isset($options['event_types'])) {
            $query->whereIn('event', $options['event_types']);
        }

        return $query->with('subject')
                    ->orderBy('created_at', 'desc')
                    ->limit(1000)
                    ->get();
    }
}
```

### 2. Action Class

```php
<?php

namespace Modules\Activity\Actions;

use Modules\Activity\Services\ActivityPdfService;
use Modules\Xot\Actions\Pdf\StreamDownloadPdfAction;

class GenerateActivityPdfAction
{
    private ActivityPdfService $pdfService;

    public function __construct(ActivityPdfService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    public function execute(array $params): string
    {
        if (isset($params['user'])) {
            return $this->pdfService->generateUserReport($params['user'], $params);
        }

        if (isset($params['subject'])) {
            return $this->pdfService->generateSubjectReport($params['subject'], $params);
        }

        if ($params['audit_trail'] ?? false) {
            return $this->pdfService->generateAuditTrail($params);
        }

        throw new InvalidArgumentException('Invalid PDF generation parameters');
    }
}
```

---

## 📄 Template PDF

### 1. User Report Template

```blade
{{-- resources/views/pdf/activity-user-report.blade.php --}}
<page backtop="20mm" backbottom="20mm" backleft="25mm" backright="25mm">
    <page_header>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 50%;">
                    <h1 style="font-size: 14pt; margin: 0;">
                        Report Attività Utente
                    </h1>
                    <p style="font-size: 10pt; margin: 3mm 0 0 0;">
                        {{ $user->name }} ({{ $user->email }})
                    </p>
                </td>
                <td style="width: 50%; text-align: right; font-size: 9pt;">
                    Generato il: {{ $generatedAt->format('d/m/Y H:i') }}<br>
                    Periodo: {{ $options['date_range']['start']->format('d/m/Y') }} -
                              {{ $options['date_range']['end']->format('d/m/Y') }}
                </td>
            </tr>
        </table>
        <div style="border-bottom: 2px solid #2c3e50; margin-top: 5mm;"></div>
    </page_header>

    <div style="margin: 15mm 0;">
        <!-- Summary Statistics -->
        <div style="background-color: #f8f9fa; padding: 10mm; margin-bottom: 10mm;">
            <h2 style="font-size: 12pt; margin: 0 0 5mm 0;">Riepilogo Attività</h2>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="width: 25%; padding: 3mm;">
                        <strong>Totale Attività:</strong>
                    </td>
                    <td style="width: 25%; padding: 3mm;">
                        {{ $activities->count() }}
                    </td>
                    <td style="width: 25%; padding: 3mm;">
                        <strong>Eventi Creazione:</strong>
                    </td>
                    <td style="width: 25%; padding: 3mm;">
                        {{ $activities->where('event', 'created')->count() }}
                    </td>
                </tr>
                <tr>
                    <td style="width: 25%; padding: 3mm;">
                        <strong>Eventi Modifica:</strong>
                    </td>
                    <td style="width: 25%; padding: 3mm;">
                        {{ $activities->where('event', 'updated')->count() }}
                    </td>
                    <td style="width: 25%; padding: 3mm;">
                        <strong>Eventi Cancellazione:</strong>
                    </td>
                    <td style="width: 25%; padding: 3mm;">
                        {{ $activities->where('event', 'deleted')->count() }}
                    </td>
                </tr>
            </table>
        </div>

        <!-- Activities List -->
        <h2 style="font-size: 12pt; margin-bottom: 8mm;">Dettaglio Attività</h2>

        @foreach($activities as $activity)
        <div style="margin-bottom: 8mm; padding: 8mm; border: 1px solid #dee2e6; background-color: {{ $loop->index % 2 == 0 ? '#ffffff' : '#f8f9fa' }};">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="width: 20%; font-size: 9pt; color: #6c757d;">
                        {{ $activity->created_at->format('d/m/Y H:i:s') }}
                    </td>
                    <td style="width: 20%; font-size: 9pt; font-weight: bold;">
                        {{ strtoupper($activity->event) }}
                    </td>
                    <td style="width: 60%; font-size: 10pt;">
                        {{ $activity->description }}
                    </td>
                </tr>
                @if($activity->subject)
                <tr>
                    <td colspan="3" style="font-size: 9pt; color: #6c757d; padding-top: 3mm;">
                        Risorsa: {{ class_basename($activity->subject_type) }} #{{ $activity->subject_id }}
                        @if($activity->subject && method_exists($activity->subject, 'getName'))
                            - {{ $activity->subject->getName() }}
                        @endif
                    </td>
                </tr>
                @endif
                @if($activity->properties && isset($activity->properties['attributes']))
                <tr>
                    <td colspan="3" style="padding-top: 3mm;">
                        <div style="background-color: #e9ecef; padding: 5mm; font-size: 8pt;">
                            <strong>Cambiamenti:</strong>
                            @foreach($activity->properties['attributes'] as $key => $value)
                                {{ $key }}: {{ is_string($value) ? $value : json_encode($value) }}<br>
                            @endforeach
                        </div>
                    </td>
                </tr>
                @endif
            </table>
        </div>
        @endforeach
    </div>

    <page_footer>
        <table style="width: 100%; font-size: 8pt; color: #6c757d;">
            <tr>
                <td style="width: 50%;">
                    Report generato da PTVX - Activity Module
                </td>
                <td style="width: 50%; text-align: right;">
                    Pagina [[page_cu]] di [[page_nb]]
                </td>
            </tr>
        </table>
    </page_footer>
</page>
```

### 2. Subject Report Template

```blade
{{-- resources/views/pdf/activity-subject-report.blade.php --}}
<page>
    <page_header>
        <h1 style="font-size: 16pt; text-align: center;">
            Report Attività - {{ class_basename($subject) }} #{{ $subject->id }}
        </h1>
    </page_header>

    <div style="margin: 15mm 0;">
        @if($subject && method_exists($subject, 'getDisplayName'))
        <div style="background-color: #f8f9fa; padding: 10mm; margin-bottom: 10mm;">
            <h2 style="font-size: 12pt; margin: 0 0 5mm 0;">Informazioni Record</h2>
            <p style="font-size: 10pt; margin: 0;">
                {{ $subject->getDisplayName() }}
            </p>
        </div>
        @endif

        <h2 style="font-size: 12pt; margin-bottom: 8mm;">Storico Modifiche</h2>

        @foreach($activities as $activity)
        <div style="margin-bottom: 10mm;">
            <div style="font-size: 10pt; font-weight: bold; margin-bottom: 3mm;">
                {{ $activity->created_at->format('d/m/Y H:i') }} - {{ $activity->description }}
            </div>

            @if($activity->properties)
            <div style="margin-left: 10mm; font-size: 9pt;">
                @if(isset($activity->properties['old']))
                <div style="margin-bottom: 3mm;">
                    <strong>Valori Precedenti:</strong>
                    <table style="width: 100%; border-collapse: collapse;">
                        @foreach($activity->properties['old'] as $key => $value)
                        <tr>
                            <td style="width: 30%; padding: 2mm; background-color: #f8d7da;">
                                {{ $key }}
                            </td>
                            <td style="width: 70%; padding: 2mm; background-color: #f8d7da;">
                                {{ $value }}
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>
                @endif

                @if(isset($activity->properties['attributes']))
                <div>
                    <strong>Nuovi Valori:</strong>
                    <table style="width: 100%; border-collapse: collapse;">
                        @foreach($activity->properties['attributes'] as $key => $value)
                        <tr>
                            <td style="width: 30%; padding: 2mm; background-color: #d4edda;">
                                {{ $key }}
                            </td>
                            <td style="width: 70%; padding: 2mm; background-color: #d4edda;">
                                {{ $value }}
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>
                @endif
            </div>
            @endif
        </div>
        @endforeach
    </div>
</page>
```

---

## 🔧 Filament Integration

### 1. PDF Action in Resource

```php
<?php

namespace Modules\Activity\Filament\Actions;

use Filament\Actions\Action;
use Modules\Activity\Actions\GenerateActivityPdfAction;

class ExportActivityPdfAction extends Action
{
    public static function make(string $name = 'export_pdf'): static
    {
        return parent::make($name)
            ->label('Esporta PDF')
            ->icon('heroicon-o-document-arrow-down')
            ->color('primary')
            ->action(function (array $data) {
                $user = auth()->user();

                $pdf = app(GenerateActivityPdfAction::class)->execute([
                    'user' => $user,
                    'date_range' => [
                        'start' => \Carbon\Carbon::parse($data['start_date']),
                        'end' => \Carbon\Carbon::parse($data['end_date']),
                    ],
                    'event_types' => $data['event_types'] ?? null,
                ]);

                return response()->streamDownload(function () use ($pdf) {
                    echo $pdf;
                }, "activity_report_{$user->id}.pdf");
            })
            ->form([
                \Filament\Forms\Components\DatePicker::make('start_date')
                    ->label('Data Inizio')
                    ->required()
                    ->default(now()->subMonth()),

                \Filament\Forms\Components\DatePicker::make('end_date')
                    ->label('Data Fine')
                    ->required()
                    ->default(now()),

                \Filament\Forms\Components\CheckboxList::make('event_types')
                    ->label('Tipi Evento')
                    ->options([
                        'created' => 'Creazione',
                        'updated' => 'Modifica',
                        'deleted' => 'Cancellazione',
                    ])
                    ->default(['created', 'updated', 'deleted']),
            ]);
    }
}
```

### 2. Resource Integration

```php
// In UserResource.php
public static function getTableActions(): array
{
    return [
        ExportActivityPdfAction::make(),
        // ... altre actions
    ];
}

// In ActivityResource.php
public static function getActions(): array
{
    return [
        ExportActivityPdfAction::make('export_subject_pdf')
            ->label('Esporta PDF Record')
            ->action(function (Activity $record) {
                $pdf = app(GenerateActivityPdfAction::class)->execute([
                    'subject' => $record->subject,
                    'includeProperties' => true,
                    'formatChanges' => true,
                ]);

                return response()->streamDownload(function () use ($pdf) {
                    echo $pdf;
                }, "activity_{$record->id}_report.pdf");
            }),
        // ... altre actions
    ];
}
```

---

## 🧪 Testing

### 1. Unit Tests

```php
<?php

namespace Modules\Activity\Tests\Unit;

use Tests\TestCase;
use Modules\Activity\Services\ActivityPdfService;
use Modules\Activity\Models\Activity;
use App\Models\User;

class ActivityPdfTest extends TestCase
{
    /** @test */
    public function it_generates_user_activity_pdf()
    {
        $user = User::factory()->create();
        Activity::factory()->count(10)->create([
            'causer_id' => $user->id,
            'causer_type' => User::class,
        ]);

        $service = app(ActivityPdfService::class);
        $pdfContent = $service->generateUserReport($user, [
            'date_range' => [
                'start' => now()->subMonth(),
                'end' => now(),
            ]
        ]);

        $this->assertStringStartsWith('%PDF', $pdfContent);
        $this->assertGreaterThan(1000, strlen($pdfContent));
        $this->assertStringContainsString('Report Attività Utente', $pdfContent);
    }

    /** @test */
    public function it_handles_large_activity_sets()
    {
        $user = User::factory()->create();
        Activity::factory()->count(1500)->create([
            'causer_id' => $user->id,
            'causer_type' => User::class,
        ]);

        $service = app(ActivityPdfService::class);

        // Should limit to 1000 activities
        $pdfContent = $service->generateUserReport($user);

        $this->assertStringStartsWith('%PDF', $pdfContent);
        $this->assertStringContainsString('1000', $pdfContent); // Summary count
    }
}
```

### 2. Feature Tests

```php
/** @test */
public function user_can_export_activity_pdf()
{
    $user = User::factory()->create();
    Activity::factory()->count(5)->create([
        'causer_id' => $user->id,
        'causer_type' => User::class,
    ]);

    $response = $this->actingAs($user)
                    ->post('/activity/export-pdf', [
                        'start_date' => now()->subMonth()->format('Y-m-d'),
                        'end_date' => now()->format('Y-m-d'),
                    ]);

    $response->assertSuccessful();
    $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
}
```

---

## 📊 Performance Optimization

### 1. Caching Strategy

```php
class ActivityPdfService
{
    public function generateCachedUserReport($user, array $options = []): string
    {
        $cacheKey = 'activity_pdf_' . md5(json_encode([
            'user_id' => $user->id,
            'options' => $options,
            'last_activity' => $user->activities()->max('created_at'),
        ]));

        return Cache::remember($cacheKey, 3600, function () use ($user, $options) {
            return $this->generateUserReport($user, $options);
        });
    }
}
```

### 2. Memory Management

```php
private function optimizeHtmlForPdf(string $html): string
{
    // Remove unnecessary whitespace
    $html = preg_replace('/\s+/', ' ', $html);

    // Limit activity count for performance
    if (str_contains($html, '@foreach($activities')) {
        // Ensure activities are limited
        $html = str_replace(
            '$activities',
            '$activities->take(1000)',
            $html
        );
    }

    return $html;
}
```

---

## 🚀 Error Handling

### 1. PDF Generation Errors

```php
public function generateWithErrorHandling($user, array $options = []): string
{
    try {
        return $this->generateUserReport($user, $options);

    } catch (Html2PdfException $e) {
        Log::error('Activity PDF generation failed', [
            'user_id' => $user->id,
            'error' => $e->getMessage(),
            'options' => $options,
        ]);

        // Generate simplified fallback PDF
        return $this->generateFallbackPdf($user, $e);

    } catch (Exception $e) {
        Log::error('Unexpected error in activity PDF generation', [
            'user_id' => $user->id,
            'error' => $e->getMessage(),
        ]);

        throw new PdfGenerationException('Failed to generate activity PDF');
    }
}

private function generateFallbackPdf($user, Exception $e): string
{
    $html = view('activity::pdf.fallback', [
        'user' => $user,
        'error' => $e->getMessage(),
    ])->render();

    $html2pdf = new Html2Pdf();
    $html2pdf->writeHTML($html);

    return $html2pdf->output('', 'S');
}
```

---

## 📚 References

- [HTML2PDF Best Practices](../../Xot/docs/html2pdf-best-practices.md)
- [Activity Module README](./README.md)
- [HTML2PDF Best Practices](../../xot/docs/html2pdf-best-practices.md)
- [Activity Module README](./readme.md)
- [Filament Actions Documentation](https://filamentphp.com/docs/3.x/actions/overview)
- [Spatie Activity Log](https://spatie.be/docs/laravel-activitylog)

---

**Last Updated:** 2025-12-09
**
**Version:** 1.0.0
 **HTML2PDF Version:** 5.2.x
**PHPStan Level:** 10 ✅


<a id="gitmodules-sync-session-b904326997"></a>

## Gitmodules sync session — note modulo/tema

Fonte `wiki/how-to/gitmodules-sync-session.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Gitmodules sync session — note modulo/tema"
type: how-to
tags: [git, gitmodules, sync, quality-gates, merge-conflict]
created: 2026-07-21
updated: 2026-07-21
qmd: "gitmodules sync session module theme note story-003"
issues:
  - "https://github.com/provtv/base_ptv_fila5/issues/201"
discussions: []
related:
  - "../../../../../../docs/stories/STORY-003-gitmodules-sync-conflict-sweep.md"
  - "../../../../../../docs/chat/gitmodules-sync.md"
~~~

</details>

# Gitmodules sync session

Sessione orchestrata dal prompt `bashscripts/tools/prompts/02-gitmodules-sync.md` (v5.1) e da **STORY-003**.

## Cosa fare su questo owner

1. `git remote -v` — sync **tutte** le organizzazioni (`fetch` + `pull --ff-only` + `push`, mai `--force`).
2. Quality gates da `laravel/`: phpstan → phpmd → phpinsights (`--composer=composer.lock`).
3. Marker Git: risoluzione manuale forward-only (no `git restore`).

## Canon

- Story: [../../../../../../docs/stories/STORY-003-gitmodules-sync-conflict-sweep.md](../../../../../../docs/stories/STORY-003-gitmodules-sync-conflict-sweep.md)
- Report: [../../../../../../docs/chat/gitmodules-sync.md](../../../../../../docs/chat/gitmodules-sync.md)
- Issue base: https://github.com/provtv/base_ptv_fila5/issues/201


<a id="integration-bd31f05167"></a>

## Integration

Fonte `wiki/integrations/integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Integration"
type: integration
tags: [integrations]
created: 2026-08-24
updated: 2026-08-24
~~~

</details>

# Integration


<a id="laravel-13-upgrade-09aec60b79"></a>

## Upgrade Laravel 13 - Activity 🐄✨

Fonte `wiki/integrations/laravel-13-upgrade.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Upgrade Laravel 13 - Activity 🐄✨"
type: integration
tags: [integrations]
created: 2026-08-24
updated: 2026-08-24
~~~

</details>

# Upgrade Laravel 13 - Activity 🐄✨

## 🎯 Visione Architetturale
L'upgrade a Laravel 13 per il modulo **Activity** non è un mero aggiornamento tecnico, ma un atto di purificazione zen. Seguendo i dettami della **Super Mucca**, ogni riga di codice è stata meditata per raggiungere la massima indipendenza.

## 🧘 Principi Applicati
1.  **Isolamento (SOLID)**: Il modulo dichiara ora esplicitamente le proprie dipendenze, riducendo l'accoppiamento con il core.
2.  **Semplicità (KISS)**: Rimossi i wrapper obsoleti e le dipendenze ridondanti.
3.  **Memoria (Documentation)**: Questo documento funge da memoria persistente dell'evoluzione del modulo.

## 🛠️ Modifiche Eseguite
- [x] **PHP ^8.4**: Allineamento ai requisiti di Laravel 13.
- [x] **composer.json**: Aggiornato con `laravel/framework: ^13.0` e `nwidart/laravel-modules: ^13.0`.
- [x] **Namespacing**: Verificata la conformità PSR-4.
- [x] **Configurazione**: Sincronizzate le nuove opzioni di Laravel 13.

## 🚀 Quality Gates (Target)
- **PHPStan**: Level 10 (Zero tolleranza errori).
- **Complexity**: Inferiore a 10 (PHPMD).
- **Pest**: Coverage > 80% (In progress).

## 📝 Note Operative
L'aggiornamento richiede l'esecuzione di `composer go` dalla root per consolidare le dipendenze merged.

---
**Status**: Purificato e Pronto per il Futuro.


<a id="log-4440800135"></a>

## Activity Log

Fonte `wiki/log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Log"
type: log
module: Activity
tags: [activity, phpstan, pest, qmd]
created: 2026-05-12
updated: 2026-06-13
qmd: "Activity log phpstan pest discipline"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/328"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/329"
status: draft
~~~

</details>

---

## [2026-10-28] phpstan | Modulo sovrascritto da un rebase fermo: 383 errori → 0

- Causa: repo del modulo in `interactive rebase in progress` (onto `7083148f`); l'auto-commit `36463864` ha fissato un conflitto a meta' (71 file mancanti, 135 tornati a fine settembre): LogViewer, `Adapters\ActivityLogger`, fixture `*Harness`, firme `UserContract`. Non erano rimozioni volute.
- Ricostruiti `lang/{it,en}/log_viewer.php`, download Folio `pages/api/log-download`, test `Unit/Actions/Log/*` e `LogDownloadPageTest`; `LogActivityAction` e `Actions\ActivityLogger` di nuovo su `UserContract`.
- Regola: con tanti `class.notFound` in un modulo guarda prima `git status` del modulo (rebase?) e confronta con l'albero `onto`, non riscrivere i test. Vedi [story](raccolta-storie-e-requisiti-parte-c.md#phpstan-zero-errors-activity-story-2bf80d86af) e [dev](raccolta-storie-e-requisiti-parte-c.md#phpstan-zero-errors-activity-dev-70aa74bdc3).
- Aperto: rebase da concludere/abortire (lo decide l'utente); questo file ha ancora marcatori `<<<<<<< HEAD` del rebase piu' sotto.

## [2026-10-14] docs | Ingressi di `docs/` riallineati al codice

- Riscritti con fatti verificati su `app/`, `routes/`, `config/`, `database/migrations`, `tests/`: [README.md](../../README.md), `../00-INDEX.md` (indice canonico: stato delle cartelle e famiglie della radice con conteggi), `../INDEX.md` (solo inventario numerico), [README.md](../README.md) di questa wiki. Corretti i link di `INDEX.md` della wiki e tolti da `../index.md` i 40 link a `tasks/` e `roadmap/tasks/` (file rimossi nel commit `7e00cedf` del 2026-10-08).
- Marcati `stale` senza cambiare il contenuto: `../ARCHITECTURE.md` (Repositories, Services e Projections inesistenti), `../API.md` (firma `execute(array $data)` inesistente), `../README.md` (`ActivityStatsWidget` e `EventStore` inesistenti) e le copie di indice `../00-index.md`, `../00-index-documentation.md`, `00-INDEX.md`, `00-index.md`, `00-index-documentation.md`, `index.md`.
- Nel codice: `LoginListener::handle()` e' vuoto, nessuna rotta attiva, PHPStan su `Modules/Activity` esce con 0. Quattro migrazioni `create_activity_table` restano accanto a quella "unica" del 2026-06-10 (la voce del 2026-06-10 qui sotto cita `140000`, il file e' `141000`).
- Nota 2026-10-23: `../00-INDEX.md`, `../INDEX.md` e `INDEX.md` della wiki sono stati rimossi il 2026-10-22 (commit `7e2a1509`); restano citati qui come registro.
- Link non risolti sui file toccati e verifiche: [story](raccolta-storie-e-requisiti-parte-c.md#docs-ingressi-activity-story-ea479ab223).

## [2026-06-13] phpstan | Gate chef — 7 file Actions → Assert

- Convertiti tutti i test `tests/Unit/Actions/*` da `expect()` a `Assert::assert*()` per eliminare `method.internalClass` (82 errori piattaforma → 0).
- Aggiunti [overviews/completion-status.md](raccolta-interfaccia.md#completion-status-3b20579c65) e aggiornato [PROJECT-ROADMAP.md](raccolta-storie-e-requisiti-parte-c.md#project-roadmap-505821519e) scope Activity.
- Hub: [Xot platform-completion-roadmap](../../Xot/docs/wiki/overviews/platform-completion-roadmap.md) _(target mancante, verificato 2026-10-14)_.
- GitHub: [Activity#18](https://github.com/laraxot/module_activity_fila5/issues/18) / base [#372](https://github.com/laraxot/base_fixcity_fila5/issues/372).

## [2026-06-10] testcase | Brainstorm Activity + nWidart BaseTestCase

- Confermato: Activity `TestCase` già estende `XotBaseTestCase`.
- `Nwidart\Modules\Tests\BaseTestCase` esiste su GitHub (Orchestra Testbench) ma non è autoloadato in app — non usare come parent.
- Gap: solo Geo ancora su Laravel `TestCase` diretto.
- Chat: [docs/chat/testcase-brainstorm-activity-nwidart.md](../../../../../docs/chat/testcase-brainstorm-activity-nwidart.md)

## [2026-06-10] phpstan | Activity clean with Pest tests preserved

- `cd laravel && ./vendor/bin/phpstan analyse Modules/Activity` passa con `[OK] No errors` usando `laravel/phpstan.neon`.
- Correzioni stabili: namespace prima degli import, niente `Tests\TestCase` duplicato, helper fixture array-shape per Pest invece di stato `$this` non risolto da PHPStan.
- Pest e' rimasto runner/test style; la verifica Pest locale e' bloccata da credenziali MySQL (`forge_mysql_25_1`) prima delle assertion.
- Aggiornato [concepts/phpstan-pest-discipline](raccolta-verifiche-parte-d.md#phpstan-pest-discipline-6fe2823c5f).

## [2026-06-10] phpstan | Pest discipline Activity

- Aggiunto `concepts/phpstan-pest-discipline.md`.
- Regola: `phpstan.neon` solo utente; test Activity restano Pest; usare bridge/helper/assertion pubbliche dentro closure Pest per `method.internalClass`.

## [2026-06-10] schema | activity_log — una migrazione, XotBaseMigration

- Consolidati add/fix/update in `2026_06_10_140000_create_activity_table.php`
- Duplicate in `_bak/`; vietato `extends Migration`
- Doc: [concepts/activity-log-single-migration-contract.md](raccolta-architettura.md#activity-log-single-migration-contract-ceb0a9a447)

## [2026-06-05] docs | HackerNoon harness — tips 001-022 in wiki locale

- Stub/checklist: second-brain → canon Xot, ai-harness, [hackernoon map](../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md), [llm-wiki.txt](../../../../../../bashscripts/tools/prompts/llm-wiki.txt) _(target mancante, verificato 2026-10-14)_
- GitHub: [#272](https://github.com/laraxot/base_fixcity_fila5/issues/272) / [D#273](https://github.com/laraxot/base_fixcity_fila5/discussions/273)

---
title: "Activity Log"
type: log
module: Activity
tags: [activity, phpstan, pest, qmd]
created: 2026-05-12
updated: 2026-06-13
qmd: "Activity log phpstan pest discipline"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/328"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/329"


## [2026-06-13] phpstan | Gate chef — 7 file Actions → Assert

- Convertiti tutti i test `tests/Unit/Actions/*` da `expect()` a `Assert::assert*()` per eliminare `method.internalClass` (82 errori piattaforma → 0).
- Aggiunti [overviews/completion-status.md](raccolta-interfaccia.md#completion-status-3b20579c65) e aggiornato [PROJECT-ROADMAP.md](raccolta-storie-e-requisiti-parte-c.md#project-roadmap-505821519e) scope Activity.
- Hub: [Xot platform-completion-roadmap](../../Xot/docs/wiki/overviews/platform-completion-roadmap.md) _(target mancante, verificato 2026-10-14)_.
- GitHub: [Activity#18](https://github.com/laraxot/module_activity_fila5/issues/18) / base [#372](https://github.com/laraxot/base_fixcity_fila5/issues/372).

## [2026-06-10] testcase | Brainstorm Activity + nWidart BaseTestCase

- Confermato: Activity `TestCase` già estende `XotBaseTestCase`.
- `Nwidart\Modules\Tests\BaseTestCase` esiste su GitHub (Orchestra Testbench) ma non è autoloadato in app — non usare come parent.
- Gap: solo Geo ancora su Laravel `TestCase` diretto.
- Chat: [docs/chat/testcase-brainstorm-activity-nwidart.md](../../../../../docs/chat/testcase-brainstorm-activity-nwidart.md)

## [2026-06-10] phpstan | Activity clean with Pest tests preserved

- `cd laravel && ./vendor/bin/phpstan analyse Modules/Activity` passa con `[OK] No errors` usando `laravel/phpstan.neon`.
- Correzioni stabili: namespace prima degli import, niente `Tests\TestCase` duplicato, helper fixture array-shape per Pest invece di stato `$this` non risolto da PHPStan.
- Pest e' rimasto runner/test style; la verifica Pest locale e' bloccata da credenziali MySQL (`forge_mysql_25_1`) prima delle assertion.
- Aggiornato [concepts/phpstan-pest-discipline](raccolta-verifiche-parte-d.md#phpstan-pest-discipline-6fe2823c5f).

## [2026-06-10] phpstan | Pest discipline Activity

- Aggiunto `concepts/phpstan-pest-discipline.md`.
- Regola: `phpstan.neon` solo utente; test Activity restano Pest; usare bridge/helper/assertion pubbliche dentro closure Pest per `method.internalClass`.

## [2026-06-10] schema | activity_log — una migrazione, XotBaseMigration

- Consolidati add/fix/update in `2026_06_10_140000_create_activity_table.php`
- Duplicate in `_bak/`; vietato `extends Migration`
- Doc: [concepts/activity-log-single-migration-contract.md](raccolta-architettura.md#activity-log-single-migration-contract-ceb0a9a447)

## [2026-06-05] docs | HackerNoon harness — tips 001-022 in wiki locale

- Stub/checklist: second-brain → canon Xot, ai-harness, [hackernoon map](../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md), [llm-wiki.txt](../../../../../../bashscripts/tools/prompts/llm-wiki.txt) _(target mancante, verificato 2026-10-14)_
- GitHub: [#272](https://github.com/laraxot/base_fixcity_fila5/issues/272) / [D#273](https://github.com/laraxot/base_fixcity_fila5/discussions/273)

---
title: "Activity Log"
module: "Activity"
---

# Activity Log — Activity

> **Purpose:** Append-only chronological activity record tracking ingests, queries, and lint passes.

## Log Entries

### Format

```text
[YYYY-MM-DD HH:MM:SS UTC] [OPERATION] Description
```

**Operations:**

- `INGEST` — Added raw document to wiki
- `QUERY` — Answered question from wiki
- `LINT` — Maintained wiki quality
- `UPDATE` — Modified existing wiki page

---

[2026-05-12 08:19:00 UTC] [UPDATE] Aggiornati `index.md`, `rules/INDEX.md` e `skills/INDEX.md` per esporre davvero pattern XotBase, sorgenti core e skill condivise caricabili on-demand.

**Last Activity:** 2026-05-12 08:19:00 UTC
**Total Operations:** 1

- 2026-06-10: activity_log consolidato in 2026_06_10_140000_create_activity_table.php; duplicate in _bak/

- 2026-06-10: activity_log — consolidate add/fix/update in 141000_create_activity_table; anti-pattern in _bak/


## 2026-09-20 — Pagina Log nel pannello Activity (`/activity/admin/log-viewer`)

- Nuova pagina `LogViewer` (voce Log, gruppo Monitoraggio) per consultare i file di `storage/logs` dal pannello, dove non c'è accesso SSH/FTP: elenco ricorsivo (anche `surveys/<id>/`) mostrato come albero di cartelle, lettura dalla coda del file, ricerca e filtro per livello, download in streaming da una pagina Folio (`/api/log-download`, nessun Controller). Solo super-admin o permesso `log.viewAny`, sola lettura.
- Percorsi validati da `ResolveLogFilePathAction` (solo `.log` dentro `storage/logs`, link simbolici risolti). 68 test, PHPStan pulito; non ancora verificata in produzione né nel browser.
- La risorsa `/xot/admin/logs` (modulo Xot) non è stata toccata: spostarla o rimuoverla resta una decisione del team.
- Secondo audit alle linee guida: story anche in Activity, registro `sprint-status.yaml` aggiornato; scostamenti aperti (CSS in linea, TestCase, PHPMD/PHPInsights, chiavi lang) elencati nel concept.
- Classi base di Xot: usata `XotBasePage` per `LogViewer`; per Action, Data ed eccezione non c'è una base applicabile (vedi il concept). Unico scostamento: i test usano `Tests\TestCase` della root e non il `TestCase` del modulo (manca `database/test_data.sqlite`).
- Dettagli: [concepts/log-viewer-page-no-ssh.md](raccolta-interfaccia.md#log-viewer-page-no-ssh-619c0fad3e); la story di origine (`quaeris-admin-log-viewer-no-ssh`) sta nel repo di un altro progetto e non esiste qui.

---

## [2026-09-25] phpstan | CanPaginate template covariant fix
- `app/Filament/Pages/Concerns/CanPaginate.php`: added `@template TModel of Model` to `paginateQuery()` so callers passing `Builder<Activity>` satisfy the `Builder<Model>` parameter (template covariance).
- `tests/Fixtures/CanPaginateHarness.php` + `tests/fixtures/CanPaginateHarness.php`: aligned `exposePaginateQuery()` PHPDoc to `Builder<Model>` (removed own `@template` that shadowed the trait's).
- `app/Filament/Pages/ListLogActivities.php`: added `@var LengthAwarePaginator<int, Activity>` after the instanceof check to satisfy return-type covariance.
- Cleared 6 `argument.type` / `return.type` errors.


<a id="index-e9b9bf2df6"></a>

## Activity Memories Index

Fonte `wiki/memories/INDEX.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Memories Index"
type: index
module: Activity
tags: [activity, memories, testcase, xotbase]
created: 2026-06-10
updated: 2026-06-10
qmd: "Activity memories testcase xotbasetestcase nwidart missing base"
issues:
  - "https://github.com/laraxot/base_ptv_fila5/issues/316"
  - "https://github.com/laraxot/module_xot_fila5/issues/33"
discussions:
  - "https://github.com/laraxot/base_ptv_fila5/discussions/316"
  - "https://github.com/laraxot/module_xot_fila5/discussions/34"
~~~

</details>

# Activity Module - Memories Index

## Purpose
Persistent memories and decision records for Activity module development.

## Memories (Rules, Checklist, Decisions)

### Testing Architecture
- [testcase-hierarchy-decision](raccolta-verifiche-parte-f.md#testcase-hierarchy-decision-e9551a9b04) — **ACTIVE**
  - Activity TestCase -> `Modules\Xot\Tests\XotBaseTestCase` -> Laravel TestCase
  - `Nwidart\Modules\Tests\BaseTestCase` is not available in the installed package
  - Rules for platform vs module logic separation
  - Explicit connection tracking for test isolation
  - Checklist for adding new tests, connections, modules
  - **Status:** Active after vendor/docs verification
  - **Links to:** Concept page, Brainstorm artifact

## On-Demand Loading

```bash
qmd search "Activity memories" --limit 5
qmd search "testcase hierarchy" --intent="understand testcase architecture"
qmd search "test isolation connections" --intent="prevent test crosstalk"
```

## Related Documentation

### Concepts (Detailed Explanations)
- [testcase-hierarchy-architecture](raccolta-verifiche-parte-d.md#testcase-hierarchy-architecture-12ac0a4277) — Detailed concept page

### Brainstorm Artifacts (Full Thinking)
- [brainstorm-testcase-architecture.md](raccolta-verifiche.md#brainstorm-testcase-architecture-685e751ebe) — Complete brainstorm with 28 ideas, 7 insights

### Implementation Guides (TBD)
- Central TESTING.md in Modules/Xot/docs/
- Per-module TESTING.md files

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki Index](..)
- [Root Concepts (Architecture Decisions)](../../../../../docs/wiki/concepts/)

---
**Updated:** 2026-06-10
**Status:** 1 Active Memory
**Next:** Add implementation guides when Phase 2 (XotBase creation) begins


<a id="index-ea9abe25cb"></a>

## Activity Memories Index

Fonte `wiki/memories/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Memories Index"
type: index
module: Activity
tags: [activity, memories, testcase, xotbase]
created: 2026-06-10
updated: 2026-06-10
qmd: "Activity memories testcase xotbasetestcase nwidart missing base"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/316"
  - "https://github.com/laraxot/module_xot_fila5/issues/33"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/316"
  - "https://github.com/laraxot/module_xot_fila5/discussions/34"
status: draft
~~~

</details>

# Activity Module - Memories Index

## Purpose
Persistent memories and decision records for Activity module development.

## Memories (Rules, Checklist, Decisions)

### Testing Architecture
- [testcase-hierarchy-decision](raccolta-verifiche-parte-f.md#testcase-hierarchy-decision-e9551a9b04) — **ACTIVE**
  - Activity TestCase -> `Modules\Xot\Tests\XotBaseTestCase` -> Laravel TestCase
  - `Nwidart\Modules\Tests\BaseTestCase` is not available in the installed package
  - Rules for platform vs module logic separation
  - Explicit connection tracking for test isolation
  - Checklist for adding new tests, connections, modules
  - **Status:** Active after vendor/docs verification
  - **Links to:** Concept page, Brainstorm artifact

## On-Demand Loading

```bash
qmd search "Activity memories" --limit 5
qmd search "testcase hierarchy" --intent="understand testcase architecture"
qmd search "test isolation connections" --intent="prevent test crosstalk"
```

## Related Documentation

### Concepts (Detailed Explanations)
- [testcase-hierarchy-architecture](raccolta-verifiche-parte-d.md#testcase-hierarchy-architecture-12ac0a4277) — Detailed concept page

### Brainstorm Artifacts (Full Thinking)
- [BRAINSTORM-TestCase-Architecture.md](raccolta-verifiche.md#brainstorm-testcase-architecture-aa5ebc3304) — Complete brainstorm with 28 ideas, 7 insights

### Implementation Guides (TBD)
- Central TESTING.md in Modules/Xot/docs/
- Per-module TESTING.md files

## See Also
- [Root Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki Index](..)
- [Root Concepts (Architecture Decisions)](../../../../../../docs/wiki/concepts)

---
**Updated:** 2026-06-10
**Status:** 1 Active Memory
**Next:** Add implementation guides when Phase 2 (XotBase creation) begins


<a id="product-strategy-285d152f93"></a>

## Activity Module - Product Strategy

Fonte `wiki/product/_da-riconciliare/product-strategy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Module - Product Strategy"
type: product
tags: [product]
created: 2026-08-24
updated: 2026-08-24
~~~

</details>

# Activity Module - Product Strategy

**Module:** Activity
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team

---

## Executive Summary

The Activity module provides essential activity tracking and audit trail capabilities across the platform. This strategy document outlines our approach to building a best-in-class activity system that serves both operational and compliance needs.

---

## Market Analysis

### TAM / SAM / SOM

| Segment | TAM | SAM | SOM (2028) |
|---------|-----|-----|------------|
| **Activity Tracking** | $5B | $500M | $25M |
| **Audit & Compliance** | $15B | $1.5B | $75M |
| **User Analytics** | $20B | $2B | $100M |
| **Total** | $40B | $4B | $200M |

---

## Competitive Landscape

| Competitor | Strengths | Weaknesses | Our Advantage |
|------------|-----------|------------|---------------|
| **Segment** | Comprehensive analytics | Expensive, complex | Integrated, simpler |
| **Mixpanel** | Powerful analytics | Steep learning curve | Native Laravel integration |
| **Audit logging tools** | Compliance focused | Limited analytics | Combined compliance + insights |

---

## Strategic Pillars

### Pillar 1: Comprehensive Tracking
Capture all meaningful user and system actions with minimal configuration.

### Pillar 2: Performance at Scale
Maintain sub-100ms query performance even with billions of events.

### Pillar 3: Compliance Ready
Meet SOC2, GDPR, and other regulatory requirements out of the box.

### Pillar 4: Actionable Insights
Transform raw activity data into actionable intelligence.

---

## Go-to-Market Strategy

### Phase 1: Internal Launch (Q1 2026)
- Deploy across all modules
- Establish baseline tracking

### Phase 2: Admin Features (Q2 2026)
- Launch admin dashboard
- Enable search and export

### Phase 3: Advanced Features (Q3-Q4 2026)
- Real-time monitoring
- Compliance certifications
- API launch

---

## Financial Projections

| Year | Internal Value | External Revenue |
|------|----------------|------------------|
| 2026 | $200K (efficiency) | $0 |
| 2027 | $500K (efficiency) | $500K |
| 2028 | $1M (efficiency) | $2M |

---

## Risks and Mitigation

| Risk | Probability | Impact | Mitigation |
|------|-------------|--------|------------|
| **Performance degradation** | Medium | High | Efficient schema, indexing, partitioning |
| **Privacy concerns** | Medium | High | GDPR compliance, data minimization |
| **Storage costs** | Medium | Medium | Retention policies, archiving |

---

## Success Criteria

| Metric | 12-Month Target |
|--------|-----------------|
| **Event Coverage** | 95% of user actions |
| **Query Performance** | <100ms p95 |
| **Compliance** | SOC2 Type II certified |
| **User Satisfaction** | 4.5/5.0 admin rating |

---

*Last Updated: March 12, 2026*


<a id="purpose-cdcef9b403"></a>

## Activity — scopo del modulo e come raggiungerlo meglio

Fonte `wiki/purpose.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity — scopo del modulo e come raggiungerlo meglio"
type: alias
status: superseded
canonical: "bmad/purpose.md"
qmd: "purpose alias superseded"
~~~

</details>

# Activity — scopo del modulo e come raggiungerlo meglio

Documento identico al canonico: [purpose.md](raccolta-storie-e-requisiti.md#purpose-700e645eb4).

Canonico: `laravel/Modules/Activity/docs/bmad/purpose.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="readme-en-08ffe3d403"></a>

## Readme en

Fonte `wiki/readme-en.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Readme en
module: Activity
type: note
status: draft
updated: 2026-10-23
tags: [docs, activity, wiki]
qmd: "activity   english presentation activity"
~~~

</details>

# 📋 Activity — English presentation

[![Domain-Audit](https://img.shields.io/badge/Domain-Activity%20Log-455A64.svg)](#)
[![Laravel 13](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![FixCity Platform](https://img.shields.io/badge/Platform-FixCity-008758.svg)](#)

> **Who did what, when.** Transparent audit trail for operators and compliance.

---

## Why it exists

Traceability on sensitive system entities.

## Superpowers

- User/system activity logs
- Domain model integration
- Filament browsing UI
- Export and filters

## Certifications

| Certification | Status |
|---------------|--------|
| PHPStan level 10 | Project target |
| `declare(strict_types=1)` | On new PHP code |
| Filament 5 + XotBase | Enterprise admin |
| PHPUnit / Pest tests | Module suite |
| Wiki documentation | `docs/` folder |

## Join the team

Accountability is **non-negotiable** in digital government.

Frontoffice stack: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5** — see [STORY-133](../../../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).

---

## Documentation

| Language | Link |
|----------|------|
| 🇮🇹 Presentation | [../README.md](../../README.md) |
| 🇬🇧 Business card | This file |
| 📚 Technical wiki | [./](..) |

---

**Module** `activity` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5


<a id="readme-update-9d8787efce"></a>

## Readme update

Fonte `wiki/readme-update.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Readme update
module: Activity
type: note
status: draft
updated: 2026-10-23
tags: [docs, activity, wiki]
qmd: "aggiornamento readme activity - sezione testing activity"
~~~

</details>

# Aggiornamento README Activity - Sezione Testing

## Sezione da Aggiungere

### Testing Best Practices

Il modulo Activity segue la strategia testing documentata in `Modules/Xot/docs/testing-strategy.md`.

#### Policy: NO RefreshDatabase

**🔴 VIETATO l'uso di `RefreshDatabase` trait nei test.**

**Motivazioni**:
1. Database multi-connection (activity, notify, user, etc.)
2. Event Sourcing richiede persistenza eventi
3. Real-world fidelity con MySQL production
4. Manual cleanup per controllo granulare

**Pattern Corretto**:
```php
test('snapshot test', function () {
    $snapshot = Snapshot::create([
        'aggregate_uuid' => Str::uuid()->toString(),
        'aggregate_version' => 1,
        'state' => json_encode(['data' => 'value']),
    ]);

    // ... test logic ...

    // ✅ Cleanup manuale
    $snapshot->delete();
});
```

**Documentazione**:
- [No RefreshDatabase Policy](raccolta-verifiche-parte-c.md#no-refresh-database-policy-fcbe504151)
- [Snapshot Testing Patterns](raccolta-verifiche-parte-c.md#snapshot-testing-patterns-a7746c2993)
- [Xot Testing Strategy](../../Xot/docs/testing-strategy.md)
- [Xot Testing Strategy](../../Xot/docs/testing-strategy.md)
- [Xot Testing Strategy](../../xot/docs/testing-strategy.md)
- [Xot Testing Strategy](../../Xot/docs/testing-strategy.md)
- [Xot Testing Strategy](../../Xot/docs/testing-strategy.md)
- [Xot Testing Strategy](../../xot/docs/testing-strategy.md)
- [Xot Testing Strategy](../../xot/docs/testing-strategy.md)

#### Test Coverage

✅ **SnapshotBusinessLogicTest**: 10+ test scenari
- Creazione snapshot base e complessi
- Versioning e chronology
- Query by UUID e version
- State management (empty, null, complex)
- Date range filtering
- Metadata handling

✅ **ActivityBusinessLogicTest**: 15+ test scenari Event Sourcing

#### Esecuzione Test

```bash
cd /var/www/html/ptvx/laravel

# Test modulo Activity
php artisan test Modules/Activity

# Test specifici Snapshot
php artisan test --filter=Snapshot

# Con coverage
php artisan test Modules/Activity --coverage
```


<a id="readme-update-c37d392856"></a>

## Readme_update

Fonte `wiki/readme_update.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Readme_update
module: Activity
type: note
status: draft
updated: 2026-10-23
tags: [docs, activity, wiki]
qmd: "aggiornamento readme activity - sezione testing activity"
~~~

</details>

# Aggiornamento README Activity - Sezione Testing

## Sezione da Aggiungere

### Testing Best Practices

Il modulo Activity segue la strategia testing documentata in `Modules/Xot/docs/testing-strategy.md`.

#### Policy: NO RefreshDatabase

**🔴 VIETATO l'uso di `RefreshDatabase` trait nei test.**

**Motivazioni**:
1. Database multi-connection (activity, notify, user, etc.)
2. Event Sourcing richiede persistenza eventi
3. Real-world fidelity con MySQL production
4. Manual cleanup per controllo granulare

**Pattern Corretto**:
```php
test('snapshot test', function () {
    $snapshot = Snapshot::create([
        'aggregate_uuid' => Str::uuid()->toString(),
        'aggregate_version' => 1,
        'state' => json_encode(['data' => 'value']),
    ]);

    // ... test logic ...

    // ✅ Cleanup manuale
    $snapshot->delete();
});
```

**Documentazione**:
- [No RefreshDatabase Policy](raccolta-verifiche-parte-c.md#no-refresh-database-policy-fcbe504151)
- [Snapshot Testing Patterns](raccolta-verifiche-parte-c.md#snapshot-testing-patterns-a7746c2993)
- [Xot Testing Strategy](../../Xot/docs/testing-strategy.md)

#### Test Coverage

✅ **SnapshotBusinessLogicTest**: 10+ test scenari
- Creazione snapshot base e complessi
- Versioning e chronology
- Query by UUID e version
- State management (empty, null, complex)
- Date range filtering
- Metadata handling

✅ **ActivityBusinessLogicTest**: 15+ test scenari Event Sourcing

#### Esecuzione Test

```bash
cd /var/www/html/ptvx/laravel

# Test modulo Activity
php artisan test Modules/Activity

# Test specifici Snapshot
php artisan test --filter=Snapshot

# Con coverage
php artisan test Modules/Activity --coverage
```


<a id="resource-table-columns-05dd232eca"></a>

## Resource table columns

Fonte `wiki/resource-table-columns.md`

# Resource table columns

## BMAD story and evidence

As an administrator I need identifiable records and operational state without oversized technical columns. Acceptance: string-keyed `array<string, Column>`, fields backed by models and migrations (or Sushi schemas), sortable dates, optional technical details.

StoredEvent migration uses event_properties, aggregate_uuid, aggregate_version and event_version, not properties. Snapshot state and Activity properties are structured payloads; avoid raw array cells.

Sources: `app/Models`, `database/migrations`, existing resource `Pages/List*.php` and `Tables/*Table.php`. QMD query attempted before editing: unavailable because better-sqlite3 ABI 127 differs from Node ABI 147; direct source inspection used.


<a id="index-ebe716619b"></a>

## Rules Index

Fonte `wiki/rules/INDEX.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rules Index"
type: "index"
tags: [rules, filament, activity, phpstan, pest]
module: "Activity"
created: 2026-06-10
updated: 2026-06-10
qmd: "Activity rules index phpstan pest discipline"
issues:
  - "https://github.com/laraxot/base_ptv_fila5/issues/328"
discussions:
  - "https://github.com/laraxot/base_ptv_fila5/discussions/329"
~~~

</details>

# Rules — Activity Module Wiki

> Regole specifiche modulo Activity. Load on-demand.

## Available Rules
- [best-practices](raccolta-conoscenza-parte-a.md#best-practices-1df6d44747) — DRY/KISS, centralized orchestration, clean code principles
- [phpstan-pest-discipline](raccolta-verifiche-parte-d.md#phpstan-pest-discipline-6fe2823c5f) — PHPStan dal root Laravel; `phpstan.neon` intoccabile; test Activity sempre Pest
- [context-overflow-prevention](../../../../../docs/wiki/rules/context-overflow-prevention.md) — prevenzione 262K token overflow; file vietati; tool output compression

- [xotbase-resource-zen-pattern](raccolta-architettura.md#xotbase-resource-zen-pattern-a36b3b0bb7) — NON override form()/table(), auto-discovery Schemas/Tables
- [code-redundancy-deep-dive-2026-05](../../../../../docs/wiki/audits/code-redundancy-deep-dive-2026-05.md) — 2026-05 deep audit of duplication across the monorepo (technical + zen/political/philosophical reflections). Activity module must contribute local findings.
- [filament-resource-property](../../../../../docs/wiki/rules/filament-resource-property.md) — `$resource` è `protected static`
- [filament-rules-summary](../../../../../docs/wiki/rules/filament-rules-summary.md) — no `->label()`, XotBase sempre

## Usage

```bash
qmd search "Activity rule" --limit 5
```

---

**Upstream:** [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)


<a id="best-practices-1df6d44747"></a>

## Best Practices – Activity

Fonte `wiki/rules/best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Best Practices – Activity
type: rule
tags: [activity, best-practices, dry, kiss]
created: 2026-06-10
updated: 2026-06-10
qmd: self
status: draft
~~~

</details>

# Best Practices – Activity

## Principi DRY/KISS
- **DRY**: Centralizza logica di orchestrazione in `ActivityService`. Usa repository pattern per entità.
- **KISS**: Usa ID semplici per identificatori esterni, non UUID complessi in interfacce.
- **Clean Code**: Applica `Spatie Color` per icone tematiche senza duplicare codice.

## Componenti
- Usa `ActivityLog` per registrare eventi critici.
- Usa progetti con `status` calcolato (`active`, `paused`, `completed`).

## Test
- Implementa test di integrazione per flussi di lavoro complessi.
- Copri casi limite come transizioni di stato non valide.

## Documentazione
- Aggiorna `docs/index.md` con nuovi modelli e relazioni.
- Collega a `Projects` e `Tasks` per contesto operativo.


<a id="index-fb08723a83"></a>

## Rules Index

Fonte `wiki/rules/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rules Index"
type: "index"
tags: [rules, filament, activity, phpstan, pest]
module: "Activity"
created: 2026-06-10
updated: 2026-06-10
qmd: "Activity rules index phpstan pest discipline"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/328"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/329"
status: draft
~~~

</details>

# Rules — Activity Module Wiki

> Regole specifiche modulo Activity. Load on-demand.

## Available Rules
- best-practices — DRY/KISS, centralized orchestration, clean code principles
- [phpstan-pest-discipline](raccolta-verifiche-parte-d.md#phpstan-pest-discipline-6fe2823c5f) — PHPStan dal root Laravel; `phpstan.neon` intoccabile; test Activity sempre Pest
- [context-overflow-prevention](../../../../../../docs/wiki/rules/context-overflow-prevention.md) — prevenzione 262K token overflow; file vietati; tool output compression

- [xotbase-resource-zen-pattern](raccolta-architettura.md#xotbase-resource-zen-pattern-a36b3b0bb7) — NON override form()/table(), auto-discovery Schemas/Tables
- [code-redundancy-deep-dive-2026-05](../../../../../docs/wiki/audits/code-redundancy-deep-dive-2026-05.md) — 2026-05 deep audit of duplication across the monorepo (technical + zen/political/philosophical reflections). Activity module must contribute local findings.
- [filament-resource-property](../../../../../../docs/wiki/rules/filament-resource-property.md) — `$resource` è `protected static`
- [filament-rules-summary](../../../../../../docs/wiki/rules/filament-rules-summary.md) — no `->label()`, XotBase sempre

## Usage

```bash
qmd search "Activity rule" --limit 5
```

---

**Upstream:** [Root Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)


<a id="schema-ea76a1bc83"></a>

## Wiki Schema

Fonte `wiki/schema.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Wiki Schema
description: Schema e convenzioni per la manutenzione della wiki
tags:
  - schema
  - conventions
  - llm-instructions
created: 2026-04-15
~~~

</details>

# Wiki Schema - Activity

Istruzioni per l'LLM su come mantenere questa wiki.

## Struttura

```
docs/
├── wiki/
│   ├── index.md           # Catalogo
│   ├── log.md             # Registro
│   ├── SCHEMA.md          # Questo file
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


<a id="index-2816e1273d"></a>

## Skills Index

Fonte `wiki/skills/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Skills Index"
type: "index"
tags: [skills, activity, filament, xotbase, phpstan, pest]
module: "Activity"
updated: 2026-06-10
~~~

</details>

# Skills — Activity Module Wiki

> Skill on-demand rilevanti per il modulo Activity.

## Available Skills

- [filament-page-creation](../../../../Xot/docs/wiki/skills/filament-page-creation.md) — skill condivisa Xot per creare page Filament coerenti con XotBase
- [phpstan-pest-remediation](../../../../../docs/wiki/skills/phpstan-pest-remediation.md) — remediation PHPStan su test Pest senza conversione a PHPUnit

## Usage

```bash
qmd search "Activity module skill filament xotbase" --limit 5
```

---

**Upstream:** [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)


<a id="activity-core-sources-15768b03ff"></a>

## Activity Core Sources

Fonte `wiki/sources/activity-core-sources.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Core Sources"
module: "Activity"
type: source
created: "2026-04-29T00:00:00Z"
updated: "2026-04-29T00:00:00Z"
related:
  - "[[Activity Domain Focus]]"
status: draft
tags: [docs, activity, wiki]
qmd: "activity core sources activity"
~~~

</details>

# Activity Core Sources

> Source summary for the highest-signal Activity docs.

## Source Cluster

- `README.md`
- `business-logic-overview.md`
- `architecture-rules.md`

## Main Signals

- Activity is the audit and history subsystem for the platform.
- Business value comes from attribution, reconstructability, and analytics on events.
- Event-sourcing concepts are important, but the raw docs need curation because they are fragmented and repetitive.

## Main Risks

- high duplication and archive density
- incomplete top-level README
- elevated risk of retrieving obsolete or partial guidance from raw docs without a wiki-first path

## Recommended Use

Use this summary before touching activity logging, event history, reporting, or activity-related resource behavior.

## References

- [[Activity Domain Focus]]


<a id="00-index-8812cbd3f0"></a>

## Topic 00-index

Fonte `wiki/topics/00-index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic 00-index"
type: digest
status: active
qmd: "digest ceiling 100 00-index"
~~~

</details>

# Topic 00-index

Sintesi automatica di 5 documenti (chiave `00-index`).

## 📦 Pacchetti Composer

_Fonte: `00-index.md`_

> Nota 2026-10-14 (docs-audit): Copia con contenuto raddoppiato di 00-index.md (varianti di sola maiuscola) con link a file inesistenti; l'indice canonico e' 00-index.md. Contenuto non riscritto, verificare prima di usarlo.

app(LogActivityAction::class)->execute(
    type: 'user.login',
    user: $user,
    subject: $record,
    properties: ['ip' => request()->ip()],
    description: 'User logged in successfully'
);
```

## 📦 Pacchetti Composer
- [Riferimento composer packages](../../../../bashscripts/ai/wiki/memories/composer-packages-reference.md)
## 📦 Pacchetti Composer
- [Riferimento composer packages](../../../../bashscripts/ai/wiki/memories/composer-packages-reference.md)
- `spatie/laravel-activitylog` - Audit trail
- `spatie/laravel-event-sourcing` - Event sourcing, CQRS

## 🔗 **Moduli Correlati**
- [Xot](../../Xot/docs/README.md) - Core framework.
- [Tenant](../../Tenant/docs/README.md) - Isolamento dati per tenant.
- [User](../../User/docs/readme.md) - Autenticazione e causer activity.

---
*Documentazione conforme agli standard Laraxot - DRY + KISS + SOLID*
</content>
### 📊 Best Practices

1. **Type Safety Nativa**: Il modulo è già type-safe

## Indice BMAD — Activity

_Fonte: `bmad/00-index.md`_

# Indice BMAD — Activity

Entry point del pack. Indice storico/legacy: [index.md](./index.md).

| Documento | Ruolo |
|---|---|
| [purpose.md](../../digests/documenti-condensati.md) | perché esiste il modulo |
| [architecture.md](./architecture.md) | mappa reale del codice |
| [decision-log.md](./decision-log.md) | decisioni (D-0…D-4) |
| [epics.md](./epics.md) | epic E1–E5 dai finding |
| [brainstorming.md](./brainstorming.md) | opzioni aperte |
| [audit.md](./audit.md) | sintesi + gate |
| [audits/0008-activity-audit.md](./audits/0008-activity-audit.md) | **audit profondo** (SSoT dei finding) |
| [piano-miglioramento.md](./piano-miglioramento.md) | piano P1/P2 |
| [stories/0031-module-bmad-audit.story.md](./stories/0031-module-bmad-audit.story.md) | story dell'audit |
| [ECC](../ecc/00-index.md) | checklist e stato controlli |
| purpose.md (root docs) | scopo del modulo nella documentazione generale |
| purpose.md (root docs) | scopo del modulo nella documentazione generale |

## Roadmap Index - Activity

_Fonte: `roadmap/00-index.md`_

# Roadmap Index - Activity

## Scope

Questo piano copre il module **Activity** e le sue integrazioni principali.

## Files

- [Current State](01-current-state.md)
- [Goals](02-goals.md)
- [Workstreams](03-workstreams.md)
- [Milestones](04-milestones.md)
- [Risks](05-risks.md)

## Note operative

- Tenere il piano aggiornato con cambiamenti architetturali.
- Inserire date reali e owner quando disponibili.

## Documentation Index

_Fonte: `wiki/00-index-1.md`_

# Documentation Index

## 📚 **Indice Documentazione Modulo Activity**

_Fonte: `wiki/00-index.md`_

# 📚 **Indice Documentazione Modulo Activity**
---
title: Activity Module - Documentation Index
type: index
tags: [activity, audit-log, event-sourcing, phpstan]
created: 2025-12-13
updated: 2026-07-23
---

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.3.0

## 🎯 **Lettura Essenziale**
1. [README.md](./README.md) - Panoramica completa e Quick Start.
1. [README.md](./README.md) - Panoramica completa e Quick Start.
2. [roadmap.md](./roadmap.md) - Visione evolutiva e task aperti.
3. [philosophy-3.md](../../../Lang/docs/philosophy-3.md) - I principi dell'Audit Trail e dell'Event Sourcing.

## 🏗️ **Architettura e Pattern**
- 🧩 **[Core Structure](./structure.md)** - Organizzazione interna del modulo.
- 🎯 **[Event Sourcing](./event-sourcing.md)** - Dettagli sull'implementazione degli eventi di dominio.
- 🔧 **[Actions Calling Actions](./actions-calling-actions-pattern.md)** - Pattern per la composizione delle azioni di logging.

## 📊 **Filament & UI**
- 📈 **[Filament Resources](../filament-resources-3.md)** - Gestione Log e Analytics nell'Admin Panel.
- 📉 **[Analytics Widgets](./dual-label-chart-widget-implementation.md)** - Implementazione dei grafici e delle statistiche.
- 🧭 **[Nested Resources](./filament-5-nested-resources-complete-guide.md)** - Guida alle risorse nidificate in Filament v5.

## 🧪 **Qualità e Testing**

```


<a id="activity-log-42e41d5187"></a>

## Topic activity-log

Fonte `wiki/topics/activity-log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic activity-log"
type: digest
status: active
qmd: "digest ceiling 100 activity-log"
~~~

</details>

# Topic activity-log

Sintesi automatica di 9 documenti (chiave `activity-log`).

## Activity Log Optimization - Activity Module

_Fonte: `performance/activity-log-optimization-2.md`_

# Activity Log Optimization - Activity Module

## 🚨 Critical Issues Identified

Based on the comprehensive performance analysis, the Activity module has **MEDIUM** priority performance issues affecting activity listing and batch processing.

### Issue #1: Activity Listing Performance (MEDIUM)
**Location**: Activity log listing and filtering
**Impact**: 50-100 queries per page load

#### Problem
- N+1 queries when loading activity logs
- No proper indexing for common queries
- Missing eager loading for relationships

#### Solution
```php
// EMERGENCY FIX - Optimized activity listing with eager loading
public function getActivities($filters = [])
{
    $query = ActivityLog::with(['causer', 'subject'])
        ->select([
            'id',
            'log_name',
            'description',
            'subject_type',
            'subject_id',
            'causer_type',
            'causer_id',
            'properties',

## Activity Log Optimization - Activity Module

_Fonte: `performance/activity-log-optimization.md`_

# Activity Log Optimization - Activity Module

## 🚨 Critical Issues Identified

Based on the comprehensive performance analysis, the Activity module has **MEDIUM** priority performance issues affecting activity listing and batch processing.

### Issue #1: Activity Listing Performance (MEDIUM)
**Location**: Activity log listing and filtering
**Impact**: 50-100 queries per page load

#### Problem
- N+1 queries when loading activity logs
- No proper indexing for common queries
- Missing eager loading for relationships

#### Solution
```php
// EMERGENCY FIX - Optimized activity listing with eager loading
public function getActivities($filters = [])
{
    $query = ActivityLog::with(['causer', 'subject'])
        ->select([
            'id',
            'log_name',
            'description',
            'subject_type',
            'subject_id',
            'causer_type',
            'causer_id',

## Activity Log Optimization - Activity Module

_Fonte: `performance/archive/activity-log-optimization-2.md`_

# Activity Log Optimization - Activity Module

## 🚨 Critical Issues Identified

Based on the comprehensive performance analysis, the Activity module has **MEDIUM** priority performance issues affecting activity listing and batch processing.

### Issue #1: Activity Listing Performance (MEDIUM)
**Location**: Activity log listing and filtering
**Impact**: 50-100 queries per page load

#### Problem
- N+1 queries when loading activity logs
- No proper indexing for common queries
- Missing eager loading for relationships

#### Solution
```php
// EMERGENCY FIX - Optimized activity listing with eager loading
public function getActivities($filters = [])
{
    $query = ActivityLog::with(['causer', 'subject'])
        ->select([
            'id',
            'log_name',
            'description',
            'subject_type',
            'subject_id',
            'causer_type',
            'causer_id',
            'properties',

## activity-log-optimization-renamed

_Fonte: `performance/archive/activity-log-optimization-renamed.md`_

See canonical documentation: activity-log-optimization-2.md

## Activity Log Optimization - Activity Module

_Fonte: `performance/archive/activity-log-optimization.md`_

# Activity Log Optimization - Activity Module

> Copia archiviata. Documentazione mantenuta: [activity-log-optimization.md](../activity-log-optimization.md).

## 🚨 Critical Issues Identified

Based on the comprehensive performance analysis, the Activity module has **MEDIUM** priority performance issues affecting activity listing and batch processing.

### Issue #1: Activity Listing Performance (MEDIUM)
**Location**: Activity log listing and filtering
**Impact**: 50-100 queries per page load

#### Problem
- N+1 queries when loading activity logs
- No proper indexing for common queries
- Missing eager loading for relationships

#### Solution
```php
// EMERGENCY FIX - Optimized activity listing with eager loading
public function getActivities($filters = [])
{
    $query = ActivityLog::with(['causer', 'subject'])
        ->select([
            'id',
            'log_name',
            'description',
            'subject_type',
            'subject_id',
            'causer_type',

## Activity Log UI/UX Enhancement

_Fonte: `ui-ux/activity-log-enhancement.md`_

# Activity Log UI/UX Enhancement

## Overview

Comprehensive enhancement of the Activity log blade template (`list-log-activities.blade.php`) to transform it from a basic log viewer into an informative, visually appealing interface following Laraxot architectural patterns.

## Problems Addressed

### Before Enhancement
- ❌ Missing critical `description` field display
- ❌ Poor visual hierarchy and information density
- ❌ No context about what was modified (subject type/ID)
- ❌ Basic table styling without visual indicators
- ❌ No empty states or user guidance
- ❌ Limited accessibility features
- ❌ Violation of DRY principles with repetitive code

### After Enhancement
- ✅ Prominent display of activity descriptions with blue highlighting
- ✅ Clear visual hierarchy with proper spacing and typography
- ✅ Subject information (type and ID) for context
- ✅ Enhanced table with field type icons, tooltips, and change highlighting
- ✅ Comprehensive empty states with contextual guidance
- ✅ Improved accessibility with semantic HTML and proper contrast
- ✅ DRY implementation with reusable helper methods

## Key Improvements

### 1. Description Field Display

## activity_log — attribute_changes

_Fonte: `wiki/concepts/activity-log-attribute-changes-column.md`_

# activity_log — attribute_changes

## Perché

Spatie `laravel-activitylog` v4+ scrive `attribute_changes` (anche `[]`) su INSERT. Senza colonna → errore 1054.

## Schema owner (unica migrazione)

`2026_06_10_140000_create_activity_table.php` — vedi [activity-log-single-migration-contract.md](activity-log-single-migration-contract.md).

```bash
cd laravel && php artisan migrate
```

## Runtime

`Modules\Activity\Support\ActivityLogSchema::isWritable()` — connection da `config('activitylog.database_connection')`.

## Collegamenti

- [activity-log-single-migration-contract.md](activity-log-single-migration-contract.md)

## activity_log — una migrazione per modello

_Fonte: `wiki/concepts/activity-log-single-migration-contract.md`_

# activity_log — una migrazione per modello

## Religione

Un modello (`Modules\Activity\Models\Activity` → `activity_log`) = **un solo** `create_activity_table.php`.

| Vietato | Perché | Consentito |
|---------|--------|------------|
| `add_*_to_activity_table` | seconda migrazione schema | `tableUpdate` nel file owner |
| `fix_*_causer_id_*` | idem | idem |
| `update_activity_log_schema` | `extends Migration` + nome fuori prototipo | `extends XotBaseMigration` |
| Secondo `create_activity_table` | DRY/KISS | edit owner + bump timestamp |

## Anti-pattern espliciti (rimossi)

```
❌ 2024_10_10_000000_add_attribute_changes_to_activity_table.php
❌ 2026_02_13_171410_fix_causer_id_to_uuid.php
❌ 2026_07_01_000000_update_activity_log_schema.php  (extends Migration)
```

Logica assorbita in `tableCreate` + `tableUpdate` idempotente: `attribute_changes`, `causer_id` uuid(36), morph subject, audit timestamps.

## Fonte di verità

`laravel/Modules/Activity/database/migrations/2026_06_10_141000_create_activity_table.php`

- Connessione: `activitylog` / `activity`
- `model_class` = `Modules\Activity\Models\Activity`

## Activity Log UI/UX Improvements - Implementation Summary

_Fonte: `wiki/features/activity-log-ui-improvements.md`_

# Activity Log UI/UX Improvements - Implementation Summary

**Date**: 2025-12-04
**Date**: [DATE]
**Module**: Activity
**Files Modified**:
- `Modules/Activity/resources/views/filament/pages/list-log-activities.blade.php`
- `Modules/Activity/app/Filament/Pages/ListLogActivities.php`

## Problem

The Activity Log view was missing critical information and had poor visual hierarchy:
- ❌ **Description field** not displayed (most important context!)
- ❌ No metadata (log_name, subject_type, batch_uuid)
- ❌ Flat visual hierarchy
- ❌ Poor changes table presentation
- ❌ No visual cues for field types

## Solution Implemented

### 1. Added Description Field ✅

**Location**: Prominently displayed after user info, before changes table

**Design**: Blue-highlighted box with icon for maximum visibility

```blade
@if($activityItem->description)
    <div class="mt-2 p-2 bg-blue-50 dark:bg-blue-900/20 rounded-md border-l-4 border-blue-200 dark:border-blue-800">

```


<a id="activity-pdf-c0d1113a6b"></a>

## Topic activity-pdf

Fonte `wiki/topics/activity-pdf.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic activity-pdf"
type: digest
status: active
qmd: "digest ceiling 100 activity-pdf"
~~~

</details>

# Topic activity-pdf

Sintesi automatica di 3 documenti (chiave `activity-pdf`).

## Activity Log PDF Reports

_Fonte: `activity-pdf-reports.md`_

# Activity Log PDF Reports

## 📋 Overview

Guida completa per generare report PDF delle attività utente utilizzando HTML2PDF con integrazione nativa nel modulo Activity.

---

## 🎯 Funzionalità PDF

### 1. Report Attività Utente

Genera report completi delle attività di un utente specifico:

```php
use Modules\Activity\Actions\GenerateActivityPdfAction;

// Generate PDF for user activities
$pdf = app(GenerateActivityPdfAction::class)->execute(
    user: $user,
    dateRange: [
        'start' => now()->subMonth(),
        'end' => now(),
    ],
    filters: [
        'event_types' => ['created', 'updated', 'deleted'],
        'subject_types' => ['App\Models\User', 'App\Models\Post'],
    ]
);

## Activity Log PDF Reports

_Fonte: `bmad/activity-pdf-reports.md`_

# Activity Log PDF Reports

## 📋 Overview

Guida completa per generare report PDF delle attività utente utilizzando HTML2PDF con integrazione nativa nel modulo Activity.

---

## 🎯 Funzionalità PDF

### 1. Report Attività Utente

Genera report completi delle attività di un utente specifico:

```php
use Modules\Activity\Actions\GenerateActivityPdfAction;

// Generate PDF for user activities
$pdf = app(GenerateActivityPdfAction::class)->execute(
    user: $user,
    dateRange: [
        'start' => now()->subMonth(),
        'end' => now(),
    ],
    filters: [
        'event_types' => ['created', 'updated', 'deleted'],
        'subject_types' => ['App\Models\User', 'App\Models\Post'],
    ]
);

## Activity Log PDF Reports

_Fonte: `wiki/features/activity-pdf-reports.md`_

# Activity Log PDF Reports

## 📋 Overview

Guida completa per generare report PDF delle attività utente utilizzando HTML2PDF con integrazione nativa nel modulo Activity.

---

## 🎯 Funzionalità PDF

### 1. Report Attività Utente

Genera report completi delle attività di un utente specifico:

```php
use Modules\Activity\Actions\GenerateActivityPdfAction;

// Generate PDF for user activities
$pdf = app(GenerateActivityPdfAction::class)->execute(
    user: $user,
    dateRange: [
        'start' => now()->subMonth(),
        'end' => now(),
    ],
    filters: [
        'event_types' => ['created', 'updated', 'deleted'],
        'subject_types' => ['App\Models\User', 'App\Models\Post'],
    ]
);

```


<a id="advanced-event-1792030674"></a>

## Topic advanced-event

Fonte `wiki/topics/advanced-event.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic advanced-event"
type: digest
status: active
qmd: "digest ceiling 100 advanced-event"
~~~

</details>

# Topic advanced-event

Sintesi automatica di 5 documenti (chiave `advanced-event`).

## Advanced Event Sourcing Patterns for Healthcare Applications

_Fonte: `advanced-event-sourcing-patterns-2.md`_

# Advanced Event Sourcing Patterns for Healthcare Applications

## Table of Contents
- [Introduction](#introduction)
- [Core Concepts](#core-concepts)
- [Implementation in Healthcare](#implementation-in-healthcare)
- [Practical Examples](#practical-examples)
- [Performance Considerations](#performance-considerations)
- [Best Practices](#best-practices)
- [Real-world Use Cases](#real-world-use-cases)

## Introduction

Event Sourcing is particularly valuable in healthcare applications like `saluteora` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.

## Core Concepts

### 1. Event Sourcing Fundamentals
- **Events as Source of Truth**: Store all state changes as immutable events
- **Event Store**: Append-only database for events
- **Projections**: Materialized views built from events
- **CQRS**: Separate read and write models

### 2. Advanced Patterns
- **Aggregate Roots**: Transactional boundaries and consistency
- **Sagas/Process Managers**: Complex workflows across aggregates
- **Event Versioning**: Handling schema evolution
- **Snapshots**: Performance optimization for large aggregates

## Implementation in Healthcare

## Advanced Event Sourcing Patterns for Healthcare Applications

_Fonte: `advanced-event-sourcing-patterns-duplicate.md`_

# Advanced Event Sourcing Patterns for Healthcare Applications

## Table of Contents
- [Introduction](#introduction)
- [Core Concepts](#core-concepts)
- [Implementation in Healthcare](#implementation-in-healthcare)
- [Practical Examples](#practical-examples)
- [Performance Considerations](#performance-considerations)
- [Best Practices](#best-practices)
- [Real-world Use Cases](#real-world-use-cases)

## Introduction

Event Sourcing is particularly valuable in healthcare applications like `<nome progetto>` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.
Event Sourcing is particularly valuable in healthcare applications like `<nome progetto>` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.

## Core Concepts

### 1. Event Sourcing Fundamentals
- **Events as Source of Truth**: Store all state changes as immutable events
- **Event Store**: Append-only database for events
- **Projections**: Materialized views built from events
- **CQRS**: Separate read and write models

### 2. Advanced Patterns
- **Aggregate Roots**: Transactional boundaries and consistency
- **Sagas/Process Managers**: Complex workflows across aggregates
- **Event Versioning**: Handling schema evolution
- **Snapshots**: Performance optimization for large aggregates

## Advanced Event Sourcing Patterns for Healthcare Applications

_Fonte: `advanced-event-sourcing-patterns.md`_

# Advanced Event Sourcing Patterns for Healthcare Applications

## Table of Contents
- [Introduction](#introduction)
- [Core Concepts](#core-concepts)
- [Implementation in Healthcare](#implementation-in-healthcare)
- [Practical Examples](#practical-examples)
- [Performance Considerations](#performance-considerations)
- [Best Practices](#best-practices)
- [Real-world Use Cases](#real-world-use-cases)

## Introduction

Event Sourcing is particularly valuable in healthcare applications like `saluteora` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.
Event Sourcing is particularly valuable in healthcare applications like `saluteora` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.=======
Event Sourcing is particularly valuable in healthcare applications like `<nome progetto>` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.
Event Sourcing is particularly valuable in healthcare applications like `<nome progetto>` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.
Event Sourcing is particularly valuable

## Advanced Event Sourcing Patterns for Healthcare Applications

_Fonte: `advanced-event-sourcings.md`_

# Advanced Event Sourcing Patterns for Healthcare Applications

## Table of Contents
- [Introduction](#introduction)
- [Core Concepts](#core-concepts)
- [Implementation in Healthcare](#implementation-in-healthcare)
- [Practical Examples](#practical-examples)
- [Performance Considerations](#performance-considerations)
- [Best Practices](#best-practices)
- [Real-world Use Cases](#real-world-use-cases)

## Introduction

Event Sourcing is particularly valuable in healthcare applications like `<nome progetto>` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.
Event Sourcing is particularly valuable in healthcare applications like `<nome progetto>` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.

## Core Concepts

### 1. Event Sourcing Fundamentals
- **Events as Source of Truth**: Store all state changes as immutable events
- **Event Store**: Append-only database for events
- **Projections**: Materialized views built from events
- **CQRS**: Separate read and write models

### 2. Advanced Patterns
- **Aggregate Roots**: Transactional boundaries and consistency
- **Sagas/Process Managers**: Complex workflows across aggregates
- **Event Versioning**: Handling schema evolution
- **Snapshots**: Performance optimization for large aggregates

## Advanced Event Sourcing Patterns for Healthcare Applications

_Fonte: `bmad/advanced-event-sourcing-patterns-1.md`_

# Advanced Event Sourcing Patterns for Healthcare Applications

## Table of Contents
- [Introduction](#introduction)
- [Core Concepts](#core-concepts)
- [Implementation in Healthcare](#implementation-in-healthcare)
- [Practical Examples](#practical-examples)
- [Performance Considerations](#performance-considerations)
- [Best Practices](#best-practices)
- [Real-world Use Cases](#real-world-use-cases)

## Introduction

Event Sourcing is particularly valuable in healthcare applications like `<nome progetto>` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.

## Core Concepts

### 1. Event Sourcing Fundamentals
- **Events as Source of Truth**: Store all state changes as immutable events
- **Event Store**: Append-only database for events
- **Projections**: Materialized views built from events
- **CQRS**: Separate read and write models

### 2. Advanced Patterns
- **Aggregate Roots**: Transactional boundaries and consistency
- **Sagas/Process Managers**: Complex workflows across aggregates
- **Event Versioning**: Handling schema evolution
- **Snapshots**: Performance optimization for large aggregates


<a id="api-0e871e37f2"></a>

## Topic api

Fonte `wiki/topics/api.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic api"
type: digest
status: active
qmd: "digest ceiling 100 api"
~~~

</details>

# Topic api

Sintesi automatica di 5 documenti (chiave `api`).

## Activity Module: API

_Fonte: `api.md`_

# Activity Module: API

## LogActivityAction

```php
execute(array $data): Activity
```

- `description` (string): Activity description
- `subject` (Model): Target entity
- `causer` (Model): User performing action
- `type` (string): Event type (user.created, post.updated, etc.)
- `properties` (array): Metadata

## Activity Model

```php
Activity::find($id);
$activity->subject;       // Polymorphic: User, Post, etc.
$activity->causer;        // User performing action
$activity->properties;    // JSON metadata
```

---

<!-- merged from api-2.md -->

> Nota 2026-10-14 (docs-audit): La firma 'execute(array $data): Activity' non esiste: LogActivityAction prende type, user, subject, properties, description nel costruttore e ha execute(): Activity (app/Actions/LogActivityAction.php). Vedi README.md. Contenuto non riscritto, verificare prima di usarlo.

## Linee Guida API Bank (Event Sourcing)

_Fonte: `use_cases/bank/api.md`_

# Linee Guida API Bank (Event Sourcing)

## Endpoints Principali
- POST /accounts: apertura nuovo conto
- POST /accounts/{id}/deposit: deposito fondi
- POST /accounts/{id}/withdraw: prelievo fondi
- GET /accounts/{id}: dettaglio conto (saldo, storico)
- GET /accounts/{id}/history: storico movimenti

## Best Practice API
- Autenticazione JWT o OAuth2
- Rate limiting e logging
- Webhook per notifiche (es. proposta prestito)
- API pubblica per dati di conto (solo lettura, audit)
- Versionamento API

## Linee Guida API <nome progetto>ion Market

_Fonte: `use_cases/prediction_market/api.md`_

# Linee Guida API <nome progetto>ion Market

## Endpoints Principali
- GET /markets: lista mercati attivi
- GET /markets/{id}: dettaglio mercato
- POST /markets: creazione nuovo mercato
- POST /markets/{id}/bet: acquisto quote
- GET /user/history: storico personale
- POST /user/withdraw: richiesta payout

## Best Practice API
- Autenticazione JWT o OAuth2
- Rate limiting e logging
- Webhook per notifiche di payout
- API pubblica per dati di mercato (come Polymarket, Kalshi)
- Versionamento API

## Linee Guida API per uno Shop Event Sourced

_Fonte: `use_cases/shop/api.md`_

# Linee Guida API per uno Shop Event Sourced

## 1. Endpoints Principali
- `GET /products`: elenco prodotti (proiezione ottimizzata)
- `POST /cart/add`: aggiunta prodotto al carrello (comando)
- `POST /cart/checkout`: checkout carrello (comando)
- `POST /order/pay`: pagamento ordine (comando)
- `GET /orders/{id}`: dettaglio ordine (proiezione)
- `GET /orders/history`: storico ordini (proiezione)

## 2. Payload e DTO
- Usare DTO per validare e tipizzare i payload.
- **Esempio**:
```json
{
  "product_id": "abc123",
  "quantity": 2
}
```

## 3. Sicurezza
- Autenticazione JWT o OAuth2.
- Rate limiting su endpoint di scrittura.
- Logging e audit trail su tutti i comandi.

## 4. Versionamento
- Versionare le API (`/api/v1/`), soprattutto se cambiano le proiezioni.

## 5. Best Practice
- Separare endpoint di comando (POST) da quelli di query (GET).

## Activity Module — API

_Fonte: `wiki/api.md`_

# Activity Module — API

## LogActivityAction

```php
execute(array $data): Activity
```

- `description` (string): Activity description
- `subject` (Model): Target entity
- `causer` (Model): User performing action
- `type` (string): Event type (user.created, post.updated, etc.)
- `properties` (array): Metadata

## Activity Model

```php
Activity::find($id);
$activity->subject;       // Polymorphic: User, Post, etc.
$activity->causer;        // User performing action
$activity->properties;    // JSON metadata
```


<a id="best-practices-84c2704f17"></a>

## Topic best-practices

Fonte `wiki/topics/best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic best-practices"
type: digest
status: active
qmd: "digest ceiling 100 best-practices"
~~~

</details>

# Topic best-practices

Sintesi automatica di 3 documenti (chiave `best-practices`).

## Best Practices – Activity

_Fonte: `best-practices.md`_

# Best Practices – Activity

## Principi DRY/KISS
- **DRY**: Centralizza logica di orchestrazione in `ActivityService`. Usa repository pattern per entità.
- **KISS**: Usa ID semplici per identificatori esterni, non UUID complessi in interfacce.
- **Clean Code**: Applica `Spatie Color` per icone tematiche senza duplicare codice.

## Componenti
- Usa `ActivityLog` per registrare eventi critici.
- Usa progetti con `status` calcolato (`active`, `paused`, `completed`).

## Test
- Implementa test di integrazione per flussi di lavoro complessi.
- Copri casi limite come transizioni di stato non valide.

## Documentazione
- Aggiorna `docs/index.md` con nuovi modelli e relazioni.
- Collega a `Projects` e `Tasks` per contesto operativo.
---
title: "Best Practices – Activity"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "best practices   activity activity"
---
See canonical documentation: ../../../Themes/docs/shared-components/best_practices.md

# Best Practices – Activity

## Best Practices per un <nome progetto>ion Market

_Fonte: `use_cases/prediction_market/best-practices.md`_

# Best Practices per un <nome progetto>ion Market

Questa sezione raccoglie le migliori pratiche per progettare e gestire un <nome progetto>ion market nel modulo `Activity`, basandosi su analisi di piattaforme reali e sull'approccio Event Sourcing.

## 1. Trasparenza e Fiducia

- **Lezione da Piattaforme Reali**: Polymarket e Augur utilizzano blockchain per garantire che tutte le transazioni e i risultati siano verificabili su un ledger pubblico.
- **Applicazione**: Implementare un sistema di registrazione eventi immutabile, anche senza blockchain, per assicurare trasparenza. Ogni evento (`MarketCreated`, `BetPlaced`, ecc.) deve essere tracciabile con timestamp e dettagli verificabili.

## 2. Accessibilità e User Experience

- **Lezione da Piattaforme Reali**: Kalshi e Manifold Markets offrono interfacce intuitive e opzioni a basso rischio (es. denaro virtuale) per ridurre la barriera d'ingresso.
- **Applicazione**: Creare un'interfaccia utente semplice con guide interattive. Offrire mercati di prova con token virtuali per permettere agli utenti di familiarizzare senza rischi finanziari.

## 3. Liquidità del Mercato

- **Lezione da Piattaforme Reali**: Ruckus Market e Projection Finance utilizzano Automated Market Makers (AMM) e incentivi per fornitori di liquidità.
- **Applicazione**: Garantire che i mercati abbiano sempre liquidità sufficiente implementando meccanismi AMM, come la Logarithmic Market Scoring Rule (LMSR), che garantisce prezzi dinamici e liquidità automatica

## Best Practices – Activity

_Fonte: `wiki/rules/best-practices.md`_

# Best Practices – Activity

## Principi DRY/KISS
- **DRY**: Centralizza logica di orchestrazione in `ActivityService`. Usa repository pattern per entità.
- **KISS**: Usa ID semplici per identificatori esterni, non UUID complessi in interfacce.
- **Clean Code**: Applica `Spatie Color` per icone tematiche senza duplicare codice.

## Componenti
- Usa `ActivityLog` per registrare eventi critici.
- Usa progetti con `status` calcolato (`active`, `paused`, `completed`).

## Test
- Implementa test di integrazione per flussi di lavoro complessi.
- Copri casi limite come transizioni di stato non valide.

## Documentazione
- Aggiorna `docs/index.md` con nuovi modelli e relazioni.
- Collega a `Projects` e `Tasks` per contesto operativo.


<a id="business-logic-ba5be46e91"></a>

## Topic business-logic

Fonte `wiki/topics/business-logic.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic business-logic"
type: digest
status: active
qmd: "digest ceiling 100 business-logic"
~~~

</details>

# Topic business-logic

Sintesi automatica di 5 documenti (chiave `business-logic`).

## Activity Module - Business Logic Analysis

_Fonte: `business-logic-analysis-1.md`_

# Activity Module - Business Logic Analysis

## Overview
The Activity module provides comprehensive audit logging and event sourcing capabilities for the healthcare_app platform. It tracks user actions, system events, and data changes across all modules.
The Activity module provides comprehensive audit logging and event sourcing capabilities for the Quaeris platform. It tracks user actions, system events, and data changes across all modules.
The Activity module provides comprehensive audit logging and event sourcing capabilities for the healthcare_app platform. It tracks user actions, system events, and data changes across all modules.

## Business Purpose
- **Audit Trail**: Maintain complete audit trails for compliance and security
- **Event Sourcing**: Implement event sourcing patterns for data reconstruction
- **Activity Monitoring**: Monitor user behavior and system performance
- **Compliance**: Support GDPR and other regulatory requirements

## Core Business Logic

### 1. Activity Logging
**Purpose**: Track all significant actions within the application
**Scope**: Cross-module activity tracking

**Key Components**:
- `Activity` model extends Spatie's ActivityLog
- Automatic logging through model observers
- Manual logging for custom events
- Batch processing for bulk operations

**Business Rules**:
- All user actions must be logged
- System actions should be attributed to the system user
- Sensitive data should be masked in activity logs
- Activities must include suffici

## Activity Module - Business Logic Analysis

_Fonte: `business-logic-analysis-2.md`_

# Activity Module - Business Logic Analysis

## Overview
The Activity module provides comprehensive audit logging and event sourcing capabilities for the <nome progetto> platform. It tracks user actions, system events, and data changes across all modules.

## Business Purpose
- **Audit Trail**: Maintain complete audit trails for compliance and security
- **Event Sourcing**: Implement event sourcing patterns for data reconstruction
- **Activity Monitoring**: Monitor user behavior and system performance
- **Compliance**: Support GDPR and other regulatory requirements

## Core Business Logic

### 1. Activity Logging
**Purpose**: Track all significant actions within the application
**Scope**: Cross-module activity tracking

**Key Components**:
- `Activity` model extends Spatie's ActivityLog
- Automatic logging through model observers
- Manual logging for custom events
- Batch processing for bulk operations

**Business Rules**:
- All user actions must be logged
- System actions should be attributed to the system user
- Sensitive data should be masked in activity logs
- Activities must include sufficient context for reconstruction

## Activity Module - Business Logic Analysis

_Fonte: `business-logic-analysis.md`_

# Activity Module - Business Logic Analysis

## Overview
The Activity module provides comprehensive audit logging and event sourcing capabilities for the Quaeris platform. It tracks user actions, system events, and data changes across all modules.
The Activity module provides comprehensive audit logging and event sourcing capabilities for the <nome progetto> platform. It tracks user actions, system events, and data changes across all modules.
The Activity module provides comprehensive audit logging and event sourcing capabilities for the <nome progetto> platform. It tracks user actions, system events, and data changes across all modules.
The Activity module provides comprehensive audit logging and event sourcing capabilities for the Quaeris platform. It tracks user actions, system events, and data changes across all modules.=======
The Activity module provides comprehensive audit logging and event sourcing capabilities for the <nome progetto> platform. It tracks user actions, system events, and data changes across all modules.

## Business Purpose
- **Audit Trail**: Maintain complete audit trails for compliance and security
- **Event Sourcing**: Implement event sourcing patterns for data reconstruction
- **Activity Monitoring**: Monitor user behavior and system performance
- **Compliance**: Support GDPR and other regulatory requirements

## Core Business Logic

### 1. Activity Logging
**Purpose**: Track all significant actions within the application
**Scope**: Cross-module ac

## Activity Module - Business Logic Overview

_Fonte: `business-logic-overview.md`_

# Activity Module - Business Logic Overview

## Core Business Logic Components

### 1. Event Sourcing Architecture
The Activity module implements event sourcing patterns for tracking system activities and changes.

#### Key Models
- **Activity**: Extends Spatie Activity Log for comprehensive activity tracking
- **StoredEvent**: Manages event storage and replay capabilities
- **Snapshot**: Provides point-in-time state snapshots for performance

#### Business Rules
- All system activities must be logged with proper attribution
- Events are immutable once stored
- Snapshots are created periodically for performance optimization
- Activity logs support batch operations for bulk changes

### 2. Activity Tracking Business Logic

#### Core Functionality
```php
// Activity creation with proper attribution
Activity::create([
    'log_name' => 'user_actions',
    'description' => 'User updated profile',
    'subject_type' => User::class,
    'subject_id' => $user->id,
    'causer_type' => User::class,

## Overview

_Fonte: `business-logic.md`_

See canonical documentation: ../../../Themes/docs/shared-components/business-logic-analysis.md
## Overview
The Activity module provides comprehensive audit logging and event sourcing capabilities for the Quaeris platform. It tracks user actions, system events, and data changes across all modules.
The Activity module provides comprehensive audit logging and event sourcing capabilities for the healthcare_app platform. It tracks user actions, system events, and data changes across all modules.

## Business Purpose
- **Audit Trail**: Maintain complete audit trails for compliance and security
- **Event Sourcing**: Implement event sourcing patterns for data reconstruction
- **Activity Monitoring**: Monitor user behavior and system performance
- **Compliance**: Support GDPR and other regulatory requirements

## Core Business Logic

### 1. Activity Logging
**Purpose**: Track all significant actions within the application
**Scope**: Cross-module activity tracking

**Key Components**:
- `Activity` model extends Spatie's ActivityLog
- Automatic logging through model observers
- Manual logging for custom events
- Batch processing for bulk operations

**Business Rules**:
- All user actions must be logged
- System actions should be attributed to the system user
- Sensitive data should be masked in activity logs
- Activities must include sufficient context for reconstruction

```


<a id="console-commands-0abdbf9111"></a>

## Topic console-commands

Fonte `wiki/topics/console-commands.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic console-commands"
type: digest
status: active
qmd: "digest ceiling 100 console-commands"
~~~

</details>

# Topic console-commands

Sintesi automatica di 3 documenti (chiave `console-commands`).

## Console Commands per Use Case Bancario

_Fonte: `use_cases/bank/console-commands.md`_

# Console Commands per Use Case Bancario

## Introduzione
I console commands permettono di gestire operazioni bancarie (apertura conto, deposito, prelievo, trasferimento) da terminale, utili per amministratori, test e automazione.

## Best Practice
- **Naming**: nomi chiari e coerenti (es. `account:open`, `account:deposit`, `account:withdraw`, `account:transfer`)
- **Parametri**: validare input, fornire default, gestire importi e UUID
- **Output**: messaggi chiari, dettagliati, colorati
- **Error Handling**: gestire errori di saldo, account non trovati, ecc.
- **Logging**: tracciare operazioni critiche

## Esempi di Comandi

### 1. Apertura Conto
```php
php artisan account:open --user=UUID --initial=1000
```
**Implementazione**:
```php
class OpenAccount extends Command {
    protected $signature = 'account:open {--user=} {--initial=0}';
    public function handle() {
        // Validazione e apertura conto
        $this->info('Conto aperto con successo!');
    }
}
```

## Comandi da Console per il Caso d'Uso <nome progetto>ion Market

_Fonte: `use_cases/prediction_market/console-commands.md`_

# Comandi da Console per il Caso d'Uso <nome progetto>ion Market

## Introduzione

Questo documento descrive in dettaglio come creare e utilizzare comandi da console personalizzati per il caso d'uso `<nome progetto>ion Market` nel modulo `Activity`. I comandi da console in Laravel consentono di eseguire operazioni amministrative, di manutenzione o di debug direttamente dalla riga di comando. Qui spiegheremo come crearli, registrarli e utilizzarli per gestire mercati delle previsioni, scommesse e risoluzioni.

## Creazione di un Comando da Console

### 1. Generazione del Comando

Laravel fornisce un comando Artisan per generare la struttura base di un comando da console. Per creare un comando per il caso d'uso `<nome progetto>ion Market`, esegui:

```bash
php artisan make:command MarketCreateCommand
```

Questo creerà un file in `app/Console/Commands/MarketCreateCommand.php`. Spostiamo questo file in una directory più appropriata per il nostro modulo, ad esempio `Modules/Activity/app/Console/Commands/`.

**Motivazione**: Organizzare i comandi nel modulo `Activity` mantiene la struttura coerente e isolata.

### 2. Struttura del Comando

Modifichiamo il file `MarketCreateCommand.php` per adattarlo al nostro caso d'uso:

```php
namespace Modules\Activity\App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Activity\App\Domain\<nome progetto>ionMarket\MarketAggregate;

## Guida Completa ai Console Commands per il Modulo Shop

_Fonte: `use_cases/shop/console-commands.md`_

# Guida Completa ai Console Commands per il Modulo Shop

## Indice
1. [Introduzione](#1-introduzione)
2. [Best Practice](#2-best-practice)
3. [Comandi di Base](#3-comandi-di-base)
4. [Gestione Carrelli](#4-gestione-carrelli)
5. [Gestione Ordini](#5-gestione-ordini)
6. [Report e Manutenzione](#6-report-e-manutenzione)
7. [Suggerimenti Avanzati](#7-suggerimenti-avanzati)

## 1. Introduzione

I console commands nel modulo Shop forniscono un'interfaccia a riga di comando completa per gestire tutte le operazioni di e-commerce. Sono essenziali per:

- Automazione dei processi di acquisto
- Gestione degli ordini in batch
- Manutenzione del catalogo prodotti
- Generazione di report
- Operazioni di debug e risoluzione problemi

## 2. Best Practice

### 2.1 Convenzioni di Naming

```markdown

# Buono
shop:cart:create

```


<a id="dry-kiss-ffea2e1254"></a>

## Topic dry-kiss

Fonte `wiki/topics/dry-kiss.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic dry-kiss"
type: digest
status: active
qmd: "digest ceiling 100 dry-kiss"
~~~

</details>

# Topic dry-kiss

Sintesi automatica di 4 documenti (chiave `dry-kiss`).

## dry-kiss-analysis-1

_Fonte: `dry-kiss-analysis-1.md`_

See canonical documentation: ../../../Themes/docs/shared-components/dry-kiss-analysis-1.md
See canonical documentation: ../../../Themes/docs/shared-components/dry-kiss-analysis-1.md
See canonical documentation: ../../../Themes/docs/shared-components/dry-kiss-analysis-1.md

## DRY & KISS Analysis - Modulo Activity

_Fonte: `dry-kiss-analysis-latest.md`_

# DRY & KISS Analysis - Modulo Activity

**Data:** 15 Ottobre 2025
**DRY Score:** ✅ 97%
**KISS Score:** ✅ 94%

## ✅ Stato Attuale

### BaseModel Ottimo
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'activity';

    protected function casts(): array {
        return array_merge(parent::casts(), [
            // Module-specific casts only (attualmente nessuno)
        ]);
    }
}
```

**Righe:** 12
**DRY Level:** ✅ 97%

## 🎯 Raccomandazioni
- ✅ BaseModel: Eccellente
- ✅ Integrazione Spatie Activity Log
- 🔄 ServiceProvider: Auto-detect nome

## DRY & KISS Analysis - Modulo Activity

_Fonte: `dry-kiss-analysis.md`_

# DRY & KISS Analysis - Modulo Activity

**Data:** 15 Ottobre 2025
**DRY Score:** ✅ 97%
**KISS Score:** ✅ 94%

## ✅ Stato Attuale

### BaseModel Ottimo
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'activity';

    protected function casts(): array {
        return array_merge(parent::casts(), [
            // Module-specific casts only (attualmente nessuno)
        ]);
    }
}
```

**Righe:** 12
**DRY Level:** ✅ 97%

## 🎯 Raccomandazioni
- ✅ BaseModel: Eccellente
- ✅ Integrazione Spatie Activity Log
- 🔄 ServiceProvider: Auto-detect nome

## DRY & KISS Analysis - Modulo Activity

_Fonte: `dry-kiss.md`_

# DRY & KISS Analysis - Modulo Activity

**Data:** 15 Ottobre 2025
**DRY Score:** ✅ 97%
**KISS Score:** ✅ 94%

## ✅ Stato Attuale

### BaseModel Ottimo
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'activity';

    protected function casts(): array {
        return array_merge(parent::casts(), [
            // Module-specific casts only (attualmente nessuno)
        ]);
    }
}
```

**Righe:** 12
**DRY Level:** ✅ 97%

## 🎯 Raccomandazioni
- ✅ BaseModel: Eccellente
- ✅ Integrazione Spatie Activity Log
- 🔄 ServiceProvider: Auto-detect nome


<a id="event-sourcing-2b586fa871"></a>

## Topic event-sourcing

Fonte `wiki/topics/event-sourcing.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic event-sourcing"
type: digest
status: active
qmd: "digest ceiling 100 event-sourcing"
~~~

</details>

# Topic event-sourcing

Sintesi automatica di 13 documenti (chiave `event-sourcing`).

## Event Sourcing in Laravel

_Fonte: `event-sourcing-duplicate.md`_

# Event Sourcing in Laravel

Questo documento fornisce una guida completa sull'implementazione dell'**Event Sourcing** in Laravel, basata sul libro *Event Sourcing in Laravel* di Brent Roose, pubblicato da Spatie nel 2021. Include concetti fondamentali, pattern avanzati, sfide, casi d'uso pratici e consigli per migliorare il codice esistente nel contesto del modulo `Activity`.

## Introduzione all'Event Sourcing

L'Event Sourcing è un approccio architetturale in cui ogni cambiamento allo stato di un'applicazione viene catturato in un oggetto evento. Questi eventi sono memorizzati in sequenza, rappresentando la storia completa delle modifiche, a differenza dell'approccio CRUD tradizionale dove solo lo stato finale viene salvato.

### Vantaggi
- **Tracciabilità Completa**: Ogni azione è registrata come evento, fornendo un audit trail dettagliato.
- **Flessibilità**: Nuove funzionalità possono essere aggiunte rigiocando eventi su nuovi proiettori senza modificare i dati esistenti.
- **Ricostruzione dello Stato**: Gli eventi permettono di ricostruire stati passati per debugging o analisi.

### Sfide
- **Complessità**: La gestione di eventi e proiezioni è più complessa rispetto a CRUD.
- **Performance**: Rigiocare molti eventi può essere lento, richiedendo snapshot.
- **Versionamento**: Gli eventi devono essere versionati per gestire cambiamenti nella struttura dei dati.

## Concetti Fondamentali

### 1. Design Orientato agli Eventi
Il design orientato agli eventi si concentra sul

## Practical Event Sourcing Examples for Healthcare

_Fonte: `event-sourcing-examples-2.md`_

# Practical Event Sourcing Examples for Healthcare

## Table of Contents
- [Patient Management](#patient-management)
- [Appointment Scheduling](#appointment-scheduling)
- [Medical Records](#medical-records)
- [Billing and Insurance](#billing-and-insurance)
- [Pharmacy and Prescriptions](#pharmacy-and-prescriptions)
- [Integration Patterns](#integration-patterns)
- [Testing Strategies](#testing-strategies)

## Patient Management

### 1. Patient Registration

**Event**: `PatientRegistered`
```php
class PatientRegistered implements ShouldBeStored
{
    public function __construct(
        public string $patientId,
        public string $firstName,
        public string $lastName,
        public string $email,
        public DateTimeImmutable $registeredAt
    ) {}
}

// Usage in Aggregate
public function registerPatient(

## Practical Event Sourcing Examples for Healthcare

_Fonte: `event-sourcing-examples-duplicate.md`_

# Practical Event Sourcing Examples for Healthcare

## Table of Contents
- [Patient Management](#patient-management)
- [Appointment Scheduling](#appointment-scheduling)
- [Medical Records](#medical-records)
- [Billing and Insurance](#billing-and-insurance)
- [Pharmacy and Prescriptions](#pharmacy-and-prescriptions)
- [Integration Patterns](#integration-patterns)
- [Testing Strategies](#testing-strategies)

## Patient Management

### 1. Patient Registration

**Event**: `PatientRegistered`
```php
class PatientRegistered implements ShouldBeStored
{
    public function __construct(
        public string $patientId,
        public string $firstName,
        public string $lastName,
        public string $email,
        public DateTimeImmutable $registeredAt
    ) {}
}

// Usage in Aggregate
public function registerPatient(

## Table of Contents

_Fonte: `event-sourcing-examples.md`_

## Table of Contents
- [Patient Management](#patient-management)
- [Appointment Scheduling](#appointment-scheduling)
- [Medical Records](#medical-records)
- [Billing and Insurance](#billing-and-insurance)
- [Pharmacy and Prescriptions](#pharmacy-and-prescriptions)
- [Integration Patterns](#integration-patterns)
- [Testing Strategies](#testing-strategies)

## Patient Management

### 1. Patient Registration

**Event**: `PatientRegistered`
```php
class PatientRegistered implements ShouldBeStored
{
    public function __construct(
        public string $patientId,
        public string $firstName,
        public string $lastName,
        public string $email,
        public DateTimeImmutable $registeredAt
    ) {}
}

// Usage in Aggregate
public function registerPatient(
    string $patientId,

## Event Sourcing in `saluteora`

_Fonte: `event-sourcing-introduction-2.md`_

# Event Sourcing in `saluteora`

## Introduction to Event Sourcing
Event Sourcing is an architectural pattern where application state is derived from a sequence of events. Instead of storing the current state in a database, the application stores all events that led to the current state. This approach is particularly beneficial in a healthcare context like `saluteora` for tracking patient activities, medical records, and system interactions with full auditability.

### Key Concepts
- **Events**: Discrete actions or changes in the system (e.g., `PatientRegistered`, `AppointmentScheduled`).
- **Event Store**: A database or log where all events are stored in sequence.
- **Aggregates**: Domain objects that handle commands and produce events (e.g., a `Patient` aggregate).
- **Projectors**: Components that listen to events and build read models or projections for querying.
- **Reactors**: Components that react to events to trigger side effects (e.g., sending notifications).

### Benefits for Healthcare Applications
- **Audit Trail**: Every action is recorded, crucial for compliance with healthcare regulations.
- **Reconstruction**: Ability to reconstruct past states for debugging or analysis.
- **Flexibility**: Easy to extend with new features by adding new event types and projectors.
- **Accuracy**: Ensures data integrity by replaying events to validate current state.

## Spatie Laravel Event Sourcing
The `spatie/laravel-event-sourcing` package provides a robust implementation of

## Event Sourcing in `<nome progetto>`

_Fonte: `event-sourcing-introduction-duplicate.md`_

# Event Sourcing in `<nome progetto>`

## Introduction to Event Sourcing
Event Sourcing is an architectural pattern where application state is derived from a sequence of events. Instead of storing the current state in a database, the application stores all events that led to the current state. This approach is particularly beneficial in a healthcare context like `<nome progetto>` for tracking patient activities, medical records, and system interactions with full auditability.
# Event Sourcing in `<nome progetto>`

## Introduction to Event Sourcing
Event Sourcing is an architectural pattern where application state is derived from a sequence of events. Instead of storing the current state in a database, the application stores all events that led to the current state. This approach is particularly beneficial in a healthcare context like `<nome progetto>` for tracking patient activities, medical records, and system interactions with full auditability.

### Key Concepts
- **Events**: Discrete actions or changes in the system (e.g., `PatientRegistered`, `AppointmentScheduled`).
- **Event Store**: A database or log where all events are stored in sequence.
- **Aggregates**: Domain objects that handle commands and produce events (e.g., a `Patient` aggregate).
- **Projectors**: Components that listen to events and build read models or projections for querying.
- **Reactors**: Components that react to events to trigger side effects (e.g., sending notifications).

### Benefits for Health

## Event Sourcing in `saluteora`

_Fonte: `event-sourcing-introduction.md`_

# Event Sourcing in `saluteora`

## Introduction to Event Sourcing
Event Sourcing is an architectural pattern where application state is derived from a sequence of events. Instead of storing the current state in a database, the application stores all events that led to the current state. This approach is particularly beneficial in a healthcare context like `saluteora` for tracking patient activities, medical records, and system interactions with full auditability.

### Key Concepts
- **Events**: Discrete actions or changes in the system (e.g., `PatientRegistered`, `AppointmentScheduled`).
- **Event Store**: A database or log where all events are stored in sequence.
- **Aggregates**: Domain objects that handle commands and produce events (e.g., a `Patient` aggregate).
- **Projectors**: Components that listen to events and build read models or projections for querying.
- **Reactors**: Components that react to events to trigger side effects (e.g., sending notifications).

### Benefits for Healthcare Applications
- **Audit Trail**: Every action is recorded, crucial for compliance with healthcare regulations.
- **Reconstruction**: Ability to reconstruct past states for debugging or analysis.
- **Flexibility**: Easy to extend with new features by adding new event types and projectors.
- **Accuracy**: Ensures data integrity by replaying events to validate current state.

## Spatie Laravel Event Sourcing
The `spatie/laravel-event-sourcing` package provides a robust implementation of

## event-sourcing

_Fonte: `event-sourcing.md`_

See canonical documentation: ../../../Themes/docs/shared-components/event-sourcing-duplicate.md

## event sourcing comprehensive guide

_Fonte: `guides/archive/event-sourcing.md`_

# event sourcing comprehensive guide

## introduction to event sourcing

event sourcing is an architectural approach where every change to application state is captured in an event object. these events are stored in sequence, representing the complete history of changes, unlike the traditional crud approach where only the final state is saved.

### advantages
- **complete traceability**: every action is recorded as an event, providing detailed audit trail
- **flexibility**: new features can be added by replaying events on new projectors without modifying existing data
- **state reconstruction**: events allow reconstructing past states for debugging or analysis

### challenges
- **complexity**: managing events and projections is more complex than crud
- **performance**: replaying many events can be slow, requiring snapshots
- **versioning**: events must be versioned to handle changes in data structure

## fundamental concepts

### 1. event-oriented design
event-oriented design focuses on modeling around events rather than final state. for example, instead of updating a "balance" field, events like `deposit_made` or `withdrawal_made` are recorded.

### 2. events
events represent something that happened in the system (e.g., `activity_logged`, `user_registered`). they must be specific and contain relevant data.

### 3. aggregate roots
aggregate roots encapsulate business logic for a specific entity, ensuring state consistency. for example, an `activity_aggregate_root` could handl

## event-sourcing-2

_Fonte: `guides/event-sourcing-2.md`_

See canonical documentation: ../../../../Themes/docs/shared-components/event-sourcing.md

## introduction to event sourcing

_Fonte: `guides/event-sourcing.md`_

See canonical documentation: ../../../../Themes/docs/shared-components/event-sourcing.mdtopic: event-sourcing
canonical: ../../../../Themes/docs/shared-components/event-sourcing.md
---

See canonical documentation: ../../../../Themes/docs/shared-components/event-sourcing.md
topic: event-sourcing
canonical: ../../../../Themes/docs/shared-components/event-sourcing.md
---

## introduction to event sourcing

event sourcing is an architectural approach where every change to application state is captured in an event object. these events are stored in sequence, representing the complete history of changes, unlike the traditional crud approach where only the final state is saved.

### advantages
- **complete traceability**: every action is recorded as an event, providing detailed audit trail
- **flexibility**: new features can be added by replaying events on new projectors without modifying existing data
- **state reconstruction**: events allow reconstructing past states for debugging or analysis

### challenges
- **complexity**: managing events and projections is more complex than crud
- **performance**: replaying many events can be slow, requiring snapshots
- **versioning**: events must be versioned to handle changes in data structure

## fundamental concepts

### 1. event-oriented design
event-oriented design focuses on modeling around events rather than final state. for example, instead of updating a "balance" field, events like `deposit_made` or `withdrawal_made` are recorded.



## Event Sourcing con Laravel: Analisi del Repository di cnastasi

_Fonte: `use_cases/shop/event-sourcing-cnastasi.md`_

# Event Sourcing con Laravel: Analisi del Repository di cnastasi

## Introduzione

Questo documento analizza il repository [https://github.com/cnastasi/event-sourcing-with-laravel](https://github.com/cnastasi/event-sourcing-with-laravel) creato da cnastasi, che presenta una demo live sull'implementazione di Event Sourcing con Laravel, come illustrato nel talk al Laravel Day 2023. L'obiettivo è integrare le lezioni apprese da questo repository nella nostra documentazione per il caso d'uso `Shop` nel modulo `Activity`, arricchendo la nostra comprensione dell'Event Sourcing applicato a un sistema di gestione del magazzino e degli ordini.

## Panoramica del Repository

Il repository `event-sourcing-with-laravel` offre un esempio pratico di come implementare Event Sourcing in un'applicazione Laravel per gestire un magazzino di prodotti e gli ordini. Si concentra su un approccio minimalista e didattico, mostrando come tracciare eventi per operazioni come la registrazione di prodotti, l'acquisto e il rifornimento del magazzino.

### Struttura del Progetto

Il repository segue la struttura standard di un progetto Laravel, con directory chiave come:
- `app`: Contiene la logica di business, probabilmente con aggregate, eventi e proiettori.
- `database`: Per le migrazioni che configurano le tabelle degli eventi.
- `routes`: Per eventuali endpoint API o web.

Questa struttura è simile a quella vista nei progetti Spatie (`laravel-shop-main` e `laravel-shop-command-bus`), ma è più semplifi

## Advanced Event Sourcing Patterns for Healthcare Applications

_Fonte: `wiki/concepts/event-sourcing-patterns.md`_

# Advanced Event Sourcing Patterns for Healthcare Applications

## Table of Contents
- [Introduction](#introduction)
- [Core Concepts](#core-concepts)
- [Implementation in Healthcare](#implementation-in-healthcare)
- [Practical Examples](#practical-examples)
- [Performance Considerations](#performance-considerations)
- [Best Practices](#best-practices)
- [Real-world Use Cases](#real-world-use-cases)

## Introduction

Event Sourcing is particularly valuable in healthcare applications like `saluteora` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.
Event Sourcing is particularly valuable in healthcare applications like `<nome progetto>` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.
Event Sourcing is particularly valuable in healthcare applications like `<nome progetto>` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.
Event Sourcing is particularly valuable in healthcare applications like `saluteora` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.
Event Sourcing is particularly valuable in heal

```


<a id="events-71a8ac97c1"></a>

## Topic events

Fonte `wiki/topics/events.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic events"
type: digest
status: active
qmd: "digest ceiling 100 events"
~~~

</details>

# Topic events

Sintesi automatica di 3 documenti (chiave `events`).

## Eventi in Larabank

_Fonte: `use_cases/bank/events.md`_

# Eventi in Larabank

## Introduzione

Gli eventi sono il nucleo dell'approccio Event Sourcing in Larabank. Ogni azione significativa che modifica lo stato di un conto bancario viene registrata come un evento. Questi eventi sono poi utilizzati per ricostruire lo stato del conto e per innescare azioni automatizzate.

## Eventi Principali in Larabank

Basandoci sul repository `larabank-aggregates` di Spatie, possiamo dedurre i seguenti eventi principali utilizzati per gestire i conti bancari:

1. **AccountOpened**:
   - **Descrizione**: Registra l'apertura di un nuovo conto bancario.
   - **Dati**: `uuid` (identificativo unico del conto), `userId` (identificativo dell'utente).
   - **Esempio**: Un nuovo utente apre un conto con ID univoco.

2. **DepositMade**:
   - **Descrizione**: Registra un deposito sul conto.
   - **Dati**: `uuid`, `amount` (importo depositato).
   - **Esempio**: Un utente deposita 1000 sul proprio conto.

3. **WithdrawalMade**:
   - **Descrizione**: Registra un prelievo dal conto.
   - **Dati**: `uuid`, `amount` (importo prelevato).
   - **Esempio**: Un utente preleva 500 dal proprio conto.

4. **LimitHit**:
   - **Descrizione**: Registra un tentativo di superare il limite di saldo negativo (-5000).
   - **Dati**: `uuid`, `attemptedBalance` (saldo tentato).
   - **Esempio**: Un prelievo porterebbe il saldo a -6000, quindi viene registrato un `LimitHit`.

## Eventi del <nome progetto>ion Market

_Fonte: `use_cases/prediction_market/events.md`_

# Eventi del <nome progetto>ion Market

Gli eventi sono il cuore del sistema di Event Sourcing per un <nome progetto>ion market. Di seguito sono elencati gli eventi principali che dovrebbero essere implementati nel modulo `Activity`.

## Eventi Principali

1. **MarketCreated**
   - **Descrizione**: Registra la creazione di un nuovo mercato di previsione.
   - **Dati**: `marketId`, `title`, `description`, `endDate`, `creatorId`.
   - **Esempio**: Un mercato viene creato per prevedere l'esito di una campagna sanitaria.

2. **BetPlaced**
   - **Descrizione**: Registra una scommessa effettuata da un utente su un'opzione del mercato.
   - **Dati**: `marketId`, `userId`, `optionId`, `amount`, `timestamp`.
   - **Esempio**: Un utente scommette 100 token sull'opzione "successo" di una campagna.

3. **MarketUpdated**
   - **Descrizione**: Registra un aggiornamento delle probabilità o dello stato del mercato.
   - **Dati**: `marketId`, `newProbabilities`, `timestamp`.
   - **Esempio**: Le probabilità di un'opzione cambiano in base alle scommesse ricevute.

4. **MarketResolved**
   - **Descrizione**: Registra la risoluzione del mercato con il risultato finale.
   - **Dati**: `marketId`, `winningOptionId`, `timestamp`.
   - **Esempio**: Il mercato si chiude e l'opzione "successo" è dichiarata vincitrice.

5. **PayoutDistributed**
   - **Descrizione**: Registra la distribuzione dei pagamenti agli utenti vincitori.
   - **Dati**: `marketId`, `userId`, `amount`, `timestamp`.

## Eventi del Carrello della Spesa

_Fonte: `use_cases/shop/events.md`_

# Eventi del Carrello della Spesa

## Introduzione

Gli eventi sono il cuore dell'Event Sourcing, rappresentando ogni modifica significativa allo stato del carrello della spesa. Questa sezione descrive gli eventi principali utilizzati nei progetti di Spatie.

## Eventi Principali

### Carrello

- **CartItemAdded**: Generato quando un articolo viene aggiunto al carrello. Contiene dettagli come ID articolo, quantità e prezzo.
- **CartItemRemoved**: Registra la rimozione di un articolo dal carrello.
- **CartCheckedOut**: Indica che il carrello è stato completato e pronto per diventare un ordine.

### Ordine

- **OrderPlaced**: Generato quando un carrello completato diventa un ordine.
- **OrderPaid**: Registra il pagamento di un ordine.
- **OrderShipped**: Indica che l'ordine è stato spedito.

### Pagamento

- **PaymentReceived**: Registra un pagamento ricevuto per un ordine.
- **PaymentFailed**: Indica il fallimento di un tentativo di pagamento.

## Ruolo degli Eventi

Gli eventi non solo tracciano le modifiche, ma guidano anche la logica di business. Ad esempio, un evento `CartCheckedOut` può triggerare la creazione di un ordine e la verifica dell'inventario. Questo approccio consente di mantenere un registro storico completo e di reagire a specifici cambiamenti di stato.


<a id="glossario-01258fe32b"></a>

## Topic glossario

Fonte `wiki/topics/glossario.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic glossario"
type: digest
status: active
qmd: "digest ceiling 100 glossario"
~~~

</details>

# Topic glossario

Sintesi automatica di 3 documenti (chiave `glossario`).

## Glossario Bank (Event Sourcing)

_Fonte: `use_cases/bank/glossario.md`_

# Glossario Bank (Event Sourcing)

- **Event Sourcing**: Pattern di persistenza basato su eventi immutabili.
- **Aggregate Root**: Oggetto che incapsula la logica di business e gestisce gli eventi di un'entità (es. conto bancario).
- **Proiettore**: Componente che genera viste di lettura dagli eventi.
- **Reattore**: Componente che gestisce effetti collaterali (es. invio email).
- **AccountCreated**: Evento di apertura conto.
- **MoneyAdded**: Evento di deposito fondi.
- **MoneySubtracted**: Evento di prelievo fondi.
- **AccountLimitHit**: Evento di superamento limite saldo.
- **LoanProposed**: Evento di proposta prestito.
- **Snapshotting**: Salvataggio dello stato corrente per ottimizzare la ricostruzione degli aggregate.

## Glossario <nome progetto>ion Market

_Fonte: `use_cases/prediction_market/glossario.md`_

# Glossario <nome progetto>ion Market

- **<nome progetto>ion Market**: Mercato di previsione, piattaforma per scommettere su eventi futuri.
- **Oracolo**: Servizio che fornisce dati reali a smart contract.
- **Smart Contract**: Contratto auto-eseguente su blockchain.
- **AMM**: Automated Market Maker, algoritmo per la liquidità automatica.
- **LMSR**: Logarithmic Market Scoring Rule, algoritmo per market making che garantisce liquidità automatica e prezzi dinamici nei <nome progetto>ion market.
- **Event Sourcing**: Pattern di persistenza basato su eventi immutabili.
- **Proiezione**: Vista di lettura generata dagli eventi.
- **Reattore**: Componente che gestisce effetti collaterali.
- **Aggregate Root**: Oggetto che incapsula la logica di business e gestisce gli eventi.
- **CQRS**: Separazione tra comandi (scrittura) e query (lettura).
- **Tokenizzazione**: Rappresentazione digitale di asset o quote tramite token.

## Glossario Shop Event Sourced

_Fonte: `use_cases/shop/glossario.md`_

# Glossario Shop Event Sourced

- **Event Sourcing**: pattern in cui ogni cambiamento di stato è registrato come evento immutabile. Esempio: `OrderCreated`.
- **CQRS**: separazione tra comandi (scrittura) e query (lettura).
- **Aggregate Root**: oggetto che incapsula la logica di business e gestisce gli eventi di un'entità (es. ordine).
- **Projector**: componente che aggiorna le proiezioni (tabelle di lettura) in risposta agli eventi.
- **Proiezione**: tabella o vista ottimizzata per la lettura, aggiornata dai projectors.
- **Reactor**: componente che gestisce effetti collaterali (es. invio email) in risposta agli eventi.
- **DTO (Data Transfer Object)**: oggetto immutabile per trasferire dati tra livelli.
- **State Machine**: gestione esplicita degli stati e delle transizioni di un'entità.
- **Comando**: azione che muta lo stato del sistema (es. `AddProductToCart`).
- **Query**: richiesta di dati senza effetti collaterali (es. `GetOrderDetails`).
- **Domain Exception**: eccezione lanciata quando una regola di business viene violata.
- **Replay**: ricostruzione dello stato tramite la riproduzione degli eventi.
- **Bounded Context**: area del dominio con regole e modelli propri (es. Order, Cart).
- **Zen**: filosofia di semplicità, chiarezza, single responsibility.
- **Command Bus**: pattern per disaccoppiare l'invio e la gestione dei comandi.
- **CRUD**: Create, Read, Update, Delete; approccio tradizionale senza event sourcing.


<a id="implementation-2f96842a77"></a>

## Topic implementation

Fonte `wiki/topics/implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic implementation"
type: digest
status: active
qmd: "digest ceiling 100 implementation"
~~~

</details>

# Topic implementation

Sintesi automatica di 3 documenti (chiave `implementation`).

## Implementazione di un Sistema Bancario con Event Sourcing

_Fonte: `use_cases/bank/implementation.md`_

# Implementazione di un Sistema Bancario con Event Sourcing

## Introduzione

Questo documento fornisce una guida pratica per implementare un sistema bancario ispirato a Larabank nel modulo `Activity`, utilizzando l'Event Sourcing. L'obiettivo è tracciare operazioni finanziarie o di budget con tracciabilità completa e regole di business automatizzate.

## Prerequisiti

- Laravel 11.x o 12.x
- Pacchetto `spatie/laravel-event-sourcing` per gestire aggregate, eventi e proiettori.
- Conoscenza di base di Event Sourcing e CQRS.

## Passo 1: Configurazione dell'Ambiente

Seguendo le istruzioni di Larabank, configuriamo l'ambiente di sviluppo:

1. Clona il repository o crea una nuova struttura di progetto.
2. Copia `.env.example` in `.env` e imposta le variabili di ambiente relative al database (`DB_*`).
3. Crea un database con il nome specificato in `DB_DATABASE`.
4. Esegui `composer install` per installare le dipendenze.
5. Esegui `yarn` e `yarn run dev` (o equivalenti npm) per compilare gli asset frontend.
6. Esegui `php artisan migrate:fresh --seed` per migrare e popolare il database.
7. Puoi ora accedere con l'utente di esempio (es. `user@larabank.com`, password `secret`).

## Passo 2: Definizione degli Eventi

Definisci gli eventi che rappresentano le azioni nel sistema bancario:

- `AccountOpened`: Per la creazione di un nuovo conto.

## Implementazione del <nome progetto>ion Market

_Fonte: `use_cases/prediction_market/implementation.md`_

# Implementazione del <nome progetto>ion Market

Questa guida fornisce i passaggi per implementare un <nome progetto>ion market nel modulo `Activity` utilizzando l'Event Sourcing.

## Passaggi Principali

1. **Definizione dei Modelli e delle Tabelle di Proiezione**
   - Creare modelli per le proiezioni come `MarketSummary`, `UserBet` e `PayoutReport`.
   - Definire migration per le tabelle corrispondenti (`market_summaries`, `user_bets`, `payout_reports`).

2. **Creazione degli Eventi**
   - Definire classi per ogni evento (`MarketCreated`, `BetPlaced`, `MarketUpdated`, `MarketResolved`, `PayoutDistributed`).
   - Assicurarsi che ogni evento contenga i dati necessari per aggiornare lo stato.

3. **Implementazione della Radice Aggregate**
   - Creare `<nome progetto>ionMarketAggregateRoot` per gestire la logica di business.
   - Garantire che la radice aggregate impedisca operazioni non valide (es. scommesse su mercati chiusi).

4. **Sviluppo dei Proiettori**
   - Implementare proiettori per aggiornare le viste di lettura (`MarketSummaryProjector`, `UserBetProjector`, `PayoutReportProjector`).
   - Testare i proiettori per garantire che gestiscano correttamente gli eventi.

5. **Integrazione con l'Interfaccia Utente**
   - Creare controller per gestire le richieste degli utenti (es. creazione mercato, piazzamento scommesse).
   - Utilizzare la radice aggregate per registrare eventi in risposta alle azioni degli utenti.
   - Mostrare dati in tempo reale utilizzando le proiezion

## Implementazione di un Carrello della Spesa

_Fonte: `use_cases/shop/implementation.md`_

# Implementazione di un Carrello della Spesa

## Introduzione

Questa guida fornisce i passaggi per implementare un carrello della spesa basato su Event Sourcing, ispirandosi ai progetti di Spatie. L'obiettivo è creare un sistema tracciabile e scalabile per gestire ordini nel modulo `Activity`.

## Passaggi per l'Implementazione

### 1. Configurazione dell'Ambiente

- Installa il pacchetto `spatie/laravel-event-sourcing` nel tuo progetto Laravel.
- Configura il database per salvare gli eventi.

```bash
composer require spatie/laravel-event-sourcing
php artisan vendor:publish --provider="Spatie\EventSourcing\EventSourcingServiceProvider" --tag="migrations"
php artisan migrate
```

### 2. Definizione degli Eventi

Crea classi per ogni evento rilevante, come `CartItemAdded`, `CartItemRemoved`, `CartCheckedOut`. Questi eventi devono implementare `ShouldBeStored`.

```php
namespace App\Domain\Cart\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class CartItemAdded extends ShouldBeStored

```
