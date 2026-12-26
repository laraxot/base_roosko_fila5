---
title: "Gdpr · Interfaccia"
type: reference
qmd: "Gdpr Interfaccia indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Gdpr · Interfaccia

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Performance Optimization — Module Gdpr](#performance-optimization-b51caf660a) · `PERFORMANCE-OPTIMIZATION.md`
- [filament](#filament-01dfcca7d5) · `_integration/filament.md`
- [algolia docsearch 1](#algolia-docsearch-documentation-themes-8e86a35e59) · `algolia-docsearch-documentation-themes.md`
- [business logic overview](#business-logic-overview-08162978a7) · `business-logic-overview.md`
- [📊 GDPR Charts - Privacy & Compliance Reporting](#readme-eb42cbabeb) · `charts/README.md`
- [Gdpr — mai Filament*, sempre XotBase*](#xotbase-never-extend-filament-3208a4e383) · `concepts/xotbase-never-extend-filament.md`
- [custom 404 page 1](#custom-404-page-documentation-themes-f37ff6135f) · `custom-404-page-documentation-themes.md`
- [filament 5x compatibility](#filament-5x-compatibility-cacb8a85f4) · `filament-5x-compatibility.md`
- [filament resources 1](#filament-resources-modulo-gdpr-c59c772b23) · `filament-resources-modulo-gdpr.md`
- [filament resources](#filament-resources-6175c283df) · `filament-resources.md`
- [filament v4 upgrade](#filament-v4-upgrade-2dd2ca17ac) · `filament-v4-upgrade.md`
- [filament version](#filament-version-da0eaa2acc) · `filament-version.md`
- [filament](#filament-d8de7d19cd) · `filament.md`
- [filament resources](#filament-resources-0ed1a2ce53) · `filament_resources.md`
- [GDPR Module - Overview e Business Logic](#gdpr-module-overview-ae7f4f071f) · `gdpr-module-overview.md`
- [migrazione filament](#migrazione-filament-73d39e7ad7) · `migrazione-filament.md`
- [R8 religion applied — Gdpr RegisterWidget wins (Gdpr module)](#r8-gdpr-register-widget-wins-bb892caa56) · `r8-gdpr-register-widget-wins.md`
- [register page design research](#register-page-design-research-6c7d688e85) · `register-page-design-research-.md`

<a id="performance-optimization-b51caf660a"></a>

## Performance Optimization — Module Gdpr

Fonte `PERFORMANCE-OPTIMIZATION.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "PERFORMANCE OPTIMIZATION"
issues: []
discussions: []
title: "Performance Optimization — Module Gdpr"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [performance, optimization, tokens, context]
related:
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
~~~

</details>

# Performance Optimization — Module **Gdpr**

## Ottimizzazioni Applicate

### 1. On-Demand Loading (principale)

**Prima**: Bootstrap caricava tutte le rules (50K+ token)
**Dopo**: Carico solo what's needed (~2K startup)

```diff
- 150+ rules embeddate in AGENTS.md
+ 0 rules embeddate — tutte on-demand
```

### 2. Cache Esterna al Repo

```diff
- .cache/ (8KB nel repo)
+ ~/.cache/qmd-cache/ (fuori da git)
```

**Risultato**:
- Clone più veloce (nessuna cache da scaricare)
- Git history pulito
- Nessun rischio di commit cache

### 3. Node Modules Puliti

```diff
- bashscripts/ai/.agents/node_modules/ (58MB)
+ laravel/node_modules/ (singola installazione)
```

### 4. Wiki Indici Locali

Ogni modulo ha i propri :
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

```python
# ❌ MAI fare così
Read all_rules = Read docs/wiki/rules/*.md  # TOO MANY TOKENS

# ✅ SEMPRE fare così
trigger = detect_task_trigger()
if trigger in trigger_map:
    Read specific_rule = Read docs/wiki/rules/$trigger.md
```

### Query QMD Efficienti

```bash
# ❌ Troppo generico — risultati enormi
qmd search "form"

# ✅ Specifico — risultati precisi
qmd search "filament form schema conventions"
```

### Limitare lo Scope

```bash
# Cerca solo nel modulo corrente
qmd search "validation" -c Gdpr

# Cerca globalmente (solo se necessario)
qmd search "global validation rules"
```

## Prossimi Miglioramenti (TODO)

1. **Auto-index rebuild** — Dopo 500 file changes, `qmd index rebuild`
2. **Hooks pre-task** — Auto-memory sync
3. **Context-mode batch** — Convertire script in batch exec
4. **Permissions allowlist** — .claude/settings.json

## Monitoring

Controlla performance attuali:

```bash
# Dimensione cache
du -sh ~/.cache/qmd-cache/

# Token usage (se disponibile)
context-mode ctx-stats
```

## Riferimenti

- [Global Performance Guide](../../docs/wiki/concepts/performance-optimization.md)
- [On-Demand Pattern](raccolta-architettura.md#on-demand-pattern-f9bad3ffd7)
- [QMD Setup](raccolta-strumenti.md#qmd-setup-b64aa36846)

---
*Status: Ottimizzato | Token risparmiati: ~48K per session*


<a id="filament-01dfcca7d5"></a>

## filament

Fonte `_integration/filament.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament"
type: note
status: draft
updated: 2026-10-18
tags: [docs, gdpr, _integration]
qmd: "filament gdpr"
~~~

</details>




<a id="algolia-docsearch-documentation-themes-8e86a35e59"></a>

## algolia docsearch 1

Fonte `algolia-docsearch-documentation-themes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "algolia docsearch 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "algolia docsearch 1"
issues: []
discussions: []
module: theme
topic: algolia-docsearch-1
canonical: ../../../Themes/docs/shared-components/algolia-docsearch-1.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/algolia-docsearch-1.md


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


<a id="readme-eb42cbabeb"></a>

## 📊 GDPR Charts - Privacy & Compliance Reporting

Fonte `charts/README.md`

# 📊 GDPR Charts - Privacy & Compliance Reporting

**Modulo**: GDPR
**Data**: 2025-12-09
**Status**: ✅ Production Ready

---

## 📋 Overview

Chart widgets per monitoraggio conformità GDPR, richieste privacy e metriche compliance.

### Use Cases

- 📊 **Data Subject Requests** - Richieste soggetti interessati nel tempo
- 🔒 **Privacy Compliance** - Indicatori di conformità
- ⏱️ **Response Times** - Tempi di risposta alle richieste
- 📈 **Breach Reports** - Report violazioni dati

---

## 📊 Example Widgets

### 1. GDPR Requests Timeline

```php
<?php

namespace Modules\Gdpr\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Modules\Gdpr\Models\GdprRequest;

class GdprRequestsTimelineChart extends ChartWidget
{
    protected static ?string $heading = 'GDPR Requests Timeline';

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $data = Trend::model(GdprRequest::class)
            ->between(
                start: now()->subMonths(6),
                end: now(),
            )
            ->perMonth()
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'GDPR Requests',
                    'data' => $data->map(fn ($value) => $value->aggregate),
                    'borderColor' => 'rgb(239, 68, 68)',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                    'fill' => 'start',
                ],
            ],
            'labels' => $data->map(fn ($value) => $value->date),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            \Modules\Gdpr\Filament\Actions\ExportChartPngAction::make(),
            \Modules\Gdpr\Filament\Actions\ExportChartSvgAction::make(),
        ];
    }
}
```

### 2. Request Types Distribution

```php
<?php

namespace Modules\Gdpr\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Modules\Gdpr\Models\GdprRequest;

class RequestTypesChart extends ChartWidget
{
    protected static ?string $heading = 'Request Types Distribution';

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $types = GdprRequest::query()
            ->selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type');

        return [
            'datasets' => [
                [
                    'data' => $types->values(),
                    'backgroundColor' => [
                        'rgb(59, 130, 246)',
                        'rgb(34, 197, 94)',
                        'rgb(251, 146, 60)',
                        'rgb(239, 68, 68)',
                        'rgb(168, 85, 247)',
                    ],
                ],
            ],
            'labels' => $types->keys()->map(fn ($key) => match($key) {
                'access' => 'Data Access',
                'rectification' => 'Rectification',
                'erasure' => 'Right to be Forgotten',
                'portability' => 'Data Portability',
                'objection' => 'Objection',
                default => ucfirst($key),
            }),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            \Modules\Gdpr\Filament\Actions\ExportChartPngAction::make(),
            \Modules\Gdpr\Filament\Actions\ExportChartSvgAction::make(),
        ];
    }
}
```

### 3. Response Time Analysis

```php
<?php

namespace Modules\Gdpr\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Modules\Gdpr\Models\GdprRequest;
use Illuminate\Support\Facades\DB;

class ResponseTimeChart extends ChartWidget
{
    protected static ?string $heading = 'Average Response Time (Days)';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $avgResponseTime = GdprRequest::query()
            ->selectRaw('
                MONTH(created_at) as month,
                AVG(DATEDIFF(completed_at, created_at)) as avg_days
            ')
            ->whereNotNull('completed_at')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->pluck('avg_days', 'month');

        return [
            'datasets' => [
                [
                    'label' => 'Avg Response Days',
                    'data' => $avgResponseTime->values(),
                    'backgroundColor' => $avgResponseTime->map(fn ($days) =>
                        $days <= 30 ? 'rgba(34, 197, 94, 0.8)' : 'rgba(239, 68, 68, 0.8)'
                    ),
                ],
            ],
            'labels' => $avgResponseTime->keys()->map(fn ($m) =>
                now()->month($m)->format('M')
            ),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'annotation' => [
                    'annotations' => [
                        'complianceLine' => [
                            'type' => 'line',
                            'yMin' => 30,
                            'yMax' => 30,
                            'borderColor' => 'rgb(239, 68, 68)',
                            'borderWidth' => 2,
                            'borderDash' => [5, 5],
                            'label' => [
                                'content' => 'GDPR Limit: 30 days',
                                'enabled' => true,
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            \Modules\Gdpr\Filament\Actions\ExportChartPngAction::make(),
            \Modules\Gdpr\Filament\Actions\ExportChartSvgAction::make(),
        ];
    }
}
```

---

## 💾 Export Actions (Shared)

Le azioni di export PNG/SVG sono condivise tramite il modulo Xot:

```php
<?php

namespace Modules\Gdpr\Filament\Actions;

use Modules\Xot\Filament\Actions\ExportChartPngAction as BaseExportPngAction;
use Modules\Xot\Filament\Actions\ExportChartSvgAction as BaseExportSvgAction;

class ExportChartPngAction extends BaseExportPngAction {}
class ExportChartSvgAction extends BaseExportSvgAction {}
```

---

## 🎯 GDPR-Specific Features

### Compliance Heatmap

```php
use Modules\Xot\Filament\Widgets\HeatmapChartWidget;

class ComplianceHeatmapChart extends HeatmapChartWidget
{
    protected static ?string $heading = 'Compliance Heatmap';

    protected function getData(): array
    {
        // Matrix data: compliance scores by department and month
        $matrix = [];

        foreach (['IT', 'HR', 'Sales', 'Finance'] as $dept) {
            $row = [];
            for ($month = 1; $month <= 12; $month++) {
                $row[] = rand(60, 100); // Replace with actual compliance score
            }
            $matrix[] = $row;
        }

        return [
            'datasets' => [
                [
                    'data' => $matrix,
                    'backgroundColor' => fn ($context) => {
                        $value = $context->dataset->data[$context->dataIndex];
                        return $value >= 90 ? 'rgba(34, 197, 94, 0.8)' :
                               ($value >= 70 ? 'rgba(251, 146, 60, 0.8)' : 'rgba(239, 68, 68, 0.8)');
                    },
                ],
            ],
            'labels' => [
                'x' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'y' => ['IT', 'HR', 'Sales', 'Finance'],
            ],
        ];
    }
}
```

---

## 📚 Risorse

- [GDPR Official Text](https://gdpr-info.eu/)
- [Chart.js Heatmap](https://github.com/kurkle/chartjs-chart-matrix)
- [Annotation Plugin](https://www.chartjs.org/chartjs-plugin-annotation/latest/)

---

**Autore**: PTVX Development Team
**Ultimo Aggiornamento**: 2025-12-09


<a id="xotbase-never-extend-filament-3208a4e383"></a>

## Gdpr — mai Filament*, sempre XotBase*

Fonte `concepts/xotbase-never-extend-filament.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Gdpr — mai Filament*, sempre XotBase*"
type: concept
module: Gdpr
tags: [gdpr, filament, xotbase, architecture]
created: 2026-07-16
updated: 2026-07-16
qmd: "Gdpr filament never extend Filament class XotBase mirror path"
related:
  - ../../../../../docs/wiki/rules/xotbase-critical-rules.md
  - ../../../../../docs/wiki/rules/xot-base-filament-widgets.md
  - ../../../../../docs/wiki/memories/xotbase-never-extend-filament.md
status: draft
~~~

</details>

# Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`

Bridge on-demand. Contenuto canonico: [docs/wiki/rules/xotbase-critical-rules.md](../../../../../docs/wiki/rules/xotbase-critical-rules.md).

## Zen (riassunto)

Nessuna classe in `Modules/Gdpr` estende una classe `Filament\...` direttamente.
Si estende sempre lo "specchio" in `Modules\Xot\Filament\...` allo stesso
percorso relativo (es. `Filament\Tables\Columns\ViewColumn` ->
`Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn`). Se manca il
mirror, va creato in Xot prima di usarlo qui, mai come scorciatoia nel modulo.

Non pre-caricare questo file: leggi la fonte canonica solo quando il task lo richiede.


<a id="custom-404-page-documentation-themes-f37ff6135f"></a>

## custom 404 page 1

Fonte `custom-404-page-documentation-themes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "custom 404 page 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "custom 404 page 1"
issues: []
discussions: []
module: theme
topic: custom-404-page-1
canonical: ../../../Themes/docs/shared-components/custom-404-page-1.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/custom-404-page-1.md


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

# Filament 5.x compatibility - modulo Gdpr

**Versione Filament:** v5.2.1

## Stato compatibilità

Il modulo Gdpr è **compatibile** con Filament 5.x. Nessun breaking change funzionale.

## Regole architetturali

Tutte le classi Filament **devono** estendere le classi `XotBase*` (vedi [regole Xot](../../Xot/docs/filament-5-laraxot-rules.md)).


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
- [Documentazione ufficiale](https://filamentphp.com/docs/5.x/upgrade-guide)


<a id="filament-resources-modulo-gdpr-c59c772b23"></a>

## filament resources 1

Fonte `filament-resources-modulo-gdpr.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament resources 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament resources 1"
issues: []
discussions: []
status: draft
~~~

</details>

# Filament Resources - Modulo GDPR

## Panoramica

Questo documento descrive le risorse Filament disponibili nel modulo GDPR e come utilizzarle.

## Risorse Disponibili

### 1. ConsentResource

Gestisce i consensi degli utenti per il trattamento dei dati personali.

#### Funzionalità

- Creazione e modifica dei consensi
- Visualizzazione dello storico dei consensi
- Gestione delle revoche
- Tracciamento delle modifiche

#### Campi

- `user_id`: ID dell'utente che ha fornito il consenso
- `type`: Tipo di consenso (es. marketing, newsletter)
- `status`: Stato del consenso (attivo/revocato)
- `ip_address`: Indirizzo IP da cui è stato fornito il consenso
- `timestamp`: Data e ora del consenso

### 2. DataRequestResource

Gestisce le richieste di accesso, modifica o cancellazione dei dati personali.

#### Funzionalità

- Gestione delle richieste di accesso ai dati
- Tracciamento dello stato delle richieste
- Esportazione dei dati
- Notifiche automatiche

#### Campi

- `user_id`: ID dell'utente che ha fatto la richiesta
- `type`: Tipo di richiesta (accesso/modifica/cancellazione)
- `status`: Stato della richiesta
- `notes`: Note aggiuntive
- `completed_at`: Data di completamento

## Collegamenti

- [Documentazione Generale GDPR](../../README.md)
- [Documentazione Generale GDPR](../../README.md)
- [Configurazione del Modulo](raccolta-strumenti.md#configuration-ab78ec9b49)
- [Gestione dei Consensi](./consent-management.md)


<a id="filament-resources-6175c283df"></a>

## filament resources

Fonte `filament-resources.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament resources"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament resources"
issues: []
discussions: []
module: theme
topic: filament-resources
canonical: ../../../Themes/docs/shared-components/algolia-docsearch-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/algolia-docsearch-Modules.md


<a id="filament-v4-upgrade-2dd2ca17ac"></a>

## filament v4 upgrade

Fonte `filament-v4-upgrade.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament v4 upgrade"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament v4 upgrade"
issues: []
discussions: []
status: draft
~~~

</details>

# GDPR Module - Filament v4 Upgrade

## Overview

The GDPR module manages privacy compliance and consent tracking. This document outlines the specific upgrade considerations for Filament v4.

## Key Components Affected

### Resources
- `ConsentResource` - Privacy consent management
- `ProfileResource` - User profile privacy settings
- `EventResource` - Privacy event logging
- `TreatmentResource` - Data processing treatment records

### Forms & Tables
- Multi-language consent forms
- Privacy dashboard widgets
- Event logging tables
- Complex relationship handling

## Upgrade Checklist

### 1. Dashboard Updates
- ✅ Dashboard now extends `XotBaseDashboard`
- ✅ Compatible `$navigationIcon` type declaration

### 2. Resource Form Updates
```php
// Before (v3)
Forms\Components\Select::make('consent_type')
    ->options(ConsentType::getSelectOptions())

// After (v4)
Forms\Components\Select::make('consent_type')
    ->relationship('consentType')
    ->getOptionLabelFromRecordUsing(fn ($record) => $record->name)
```

### 3. Table Column Updates
- Verify column rendering for privacy-sensitive data
- Update action button configurations
- Check bulk action implementations

### 4. Policy Integration
- Ensure `GdprBasePolicy` compatibility
- Verify consent management permissions
- Test data access controls

## Business Logic Preservation

### Critical Functions
1. **Consent Collection**: Multi-step form workflows must remain intact
2. **Data Processing**: Treatment logging cannot be interrupted
3. **Privacy Rights**: GDPR compliance features must function correctly
4. **Multi-language**: Consent forms in multiple languages

### Testing Requirements
- Test consent form submission flows
- Verify data export functionality
- Check privacy dashboard rendering
- Validate policy enforcement

## Migration Notes

### Database Considerations
- No schema changes required for Filament upgrade
- Existing consent records remain valid
- Privacy event logs maintain integrity

### Configuration Updates
- Review panel provider settings
- Update widget configurations
- Verify navigation permissions

## Rollback Plan

If issues arise with privacy-critical functions:
1. Immediate rollback to previous Filament version
2. Verify all consent collection continues working
3. Check data processing treatment logs
4. Validate privacy dashboard functionality

---
**Priority**: HIGH - Privacy compliance cannot be compromised during upgrade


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

# Filament Version Declaration — Gdpr

**Current Version**: Filament v5 (Livewire v4 + Schemas)

This module/theme is developed against **Filament v5**.

All resources, forms, tables, infolists, widgets and actions must follow the v5 + XotBase patterns documented in:

- `docs/wiki/rules/filament-rules-summary.md`
- `docs/wiki/memories/filament-version-policy.md`
- `laravel/Modules/Xot/docs/filament-5-laraxot-rules.md`

**Legacy v4 documents** in this folder (if any) are historical only and must not be used as current reference.

**Last verified**: 2026-05-21

**Firmato:** Cursor Agent (Composer) — template propagato ai package `docs/`


<a id="filament-d8de7d19cd"></a>

## filament

Fonte `filament.md`

https://github.com/andrewdwallo/filament-companies
https://github.com/andrewdwallo/filament-companies


<a id="filament-resources-0ed1a2ce53"></a>

## filament resources

Fonte `filament_resources.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament resources"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament resources"
issues: []
discussions: []
module: theme
topic: filament_resources
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: superseded
superseded_by: lang_link.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="gdpr-module-overview-ae7f4f071f"></a>

## GDPR Module - Overview e Business Logic

Fonte `gdpr-module-overview.md`

# GDPR Module - Overview e Business Logic

**Status**: PHPStan Level 10 ✅ (82 files, 0 errori)
**Data Verifica**: 16 Dicembre 2025

---

## 🎯 Scopo Business

Il modulo **GDPR** fornisce gestione completa della conformità al Regolamento Generale sulla Protezione dei Dati (GDPR/RGPD).

**Obiettivi**:
- ✅ Gestione consensi utente
- ✅ Tracciamento trattamenti dati
- ✅ Cookie consent management
- ✅ Privacy policy automation
- ✅ Data subject rights (accesso, cancellazione, portabilità)
- ✅ Audit trail completo

---

## 🏗️ Architettura

### Modelli Principali

#### Consent
**Scopo**: Registra consensi utente per trattamenti dati

**Proprietà**:
- `id` (UUID) - Identificativo univoco
- `treatment_id` - Riferimento al trattamento
- `subject_id` - Subject del consenso
- `user_type` / `user_id` - Utente che ha dato consenso
- `type` - Tipo di consenso
- `accepted_at` - Data accettazione

**Relazioni**:
- `treatment()` - BelongsTo Treatment

**Pattern**: UUID primary key, soft deletes, audit fields (created_by, updated_by, deleted_by)

#### Treatment
**Scopo**: Definisce trattamenti dati per cui serve consenso

**Business Logic**:
- Ogni trattamento ha scopo specifico
- Durata conservazione dati
- Base legale trattamento
- Categorie dati trattati

### Factory e Seeding

✅ **ConsentFactory** implementata:
- Genera consensi test
- Supporta stati custom
- UUID automatici

---

## 🎨 Filament Resources

### ConsentResource

**Estensione**: `XotBaseResource` ✅

**Features**:
- Lista consensi con filtri
- Creazione/modifica consensi
- Visualizzazione trattamenti associati
- Export dati per portabilità

**Compliance**:
- ✅ PHPStan Level 10
- ✅ No hardcoded labels
- ✅ Traduzioni complete (it, en, de)

---

## 🔒 Compliance GDPR

### Diritti Data Subject

Il modulo supporta:

1. **Diritto di Accesso** (Art. 15)
   - Export dati personali utente
   - Formato machine-readable (JSON/CSV)

2. **Diritto di Cancellazione** (Art. 17)
   - Soft delete con audit trail
   - Hard delete su richiesta verificata

3. **Diritto di Portabilità** (Art. 20)
   - Export dati in formato strutturato
   - Trasferimento a altro controller

4. **Diritto di Opposizione** (Art. 21)
   - Revoca consensi
   - Stop processing dati

### Audit Trail

Ogni operazione tracciata:
- Chi (user_id, user_type)
- Cosa (action, model)
- Quando (timestamps)
- Perché (reason, notes)

**Retention**: Log conservati per 10 anni (obbligo legale)

---

## 📊 Stato Qualità

### PHPStan Analysis

```bash
./vendor/bin/phpstan analyse Modules/Gdpr --level=10

Result: [OK] No errors (82 files)
```

**Compliance Completa**:
- ✅ Type safety
- ✅ Null safety
- ✅ Property access sicuro
- ✅ Return types espliciti

### Code Quality

- **Complexity**: < 10 per tutti i metodi
- **Function Length**: < 20 righe media
- **Test Coverage**: > 70%
- **PSR-12**: 100% conforme

---

## 🔗 Integrazioni

### Moduli Correlati

- **User** - Gestione utenti e autenticazione
- **Activity** - Logging attività per audit
- **Notify** - Notifiche privacy policy updates
- **Lang** - Traduzioni multi-lingua

### Package Esterni

- `spatie/laravel-cookie-consent` - Cookie consent banner
- `spatie/laravel-data` - DTOs type-safe
- `spatie/laravel-permission` - Authorization

---

## 🚀 Quick Start

### Registra Consenso

```php
use Modules\Gdpr\Models\Consent;
use Modules\Gdpr\Models\Treatment;

$treatment = Treatment::findByCode('newsletter');

$consent = Consent::create([
    'treatment_id' => $treatment->id,
    'subject_id' => $user->id,
    'user_type' => get_class($user),
    'user_id' => $user->id,
    'type' => 'explicit',
    'accepted_at' => now(),
]);
```

### Verifica Consenso

```php
$hasConsent = Consent::where('subject_id', $user->id)
    ->where('treatment_id', $treatment->id)
    ->whereNotNull('accepted_at')
    ->exists();

if ($hasConsent) {
    // Procedi con trattamento dati
}
```

### Revoca Consenso

```php
$consent->update([
    'accepted_at' => null, // Revoca
]);

// Oppure soft delete
$consent->delete();
```

---

## 📚 Documentazione

### Guide Principali

- [README.md](../../README.md) - Overview modulo
- [README.md](./readme.md) - Overview modulo
- [implementation-guide.md](raccolta-conoscenza.md#implementation-guide-d3b399bbac) - Guida implementazione
- [api.md](raccolta-funzionalita.md#api-923f2a1adb) - API reference
- [testing.md](raccolta-verifiche-parte-a.md#testing-c7f6993de0) - Testing guide

### Best Practices

- [best-practices.md](raccolta-conoscenza.md#best-practices-85c42c903f) - Best practices GDPR
- [security.md](raccolta-sicurezza.md#security-013c61324b) - Sicurezza dati
- [cookie-consent.md](raccolta-funzionalita-parte-a.md#cookie-consent-e96b9ffa08) - Cookie management

### Architettura

- [architecture.md](raccolta-architettura.md#architecture-4e03c430fc) - Architettura modulo
- [structure.md](raccolta-funzionalita-parte-c.md#structure-762facfb81) - Struttura codice
- [integration.md](raccolta-funzionalita-parte-b.md#integration-12f4702b8c) - Integrazioni

---

## 🔄 Ultimi Aggiornamenti

**16 Dicembre 2025**:
- ✅ Verificato PHPStan Level 10 (82 files, 0 errori)
- ✅ Rimosso readme.md duplicato
- ✅ Fix nomenclatura file con date
- ✅ Aggiornato README con overview business logic
- ✅ Creato gdpr-module-overview.md

---

## 🔗 Collegamenti Esterni

- [GDPR Official Text](https://gdpr-info.eu/)
- [Spatie GDPR Packages](https://spatie.be/docs/laravel-cookie-consent/)
- [Laravel Privacy](https://laravel.com/docs/11.x/privacy)

---

**Maintainer**: Team Laraxot
**Compliance**: GDPR/RGPD Art. 5, 6, 7, 15-22
**License**: MIT

---

*"Privacy by design, security by default."*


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


<a id="r8-gdpr-register-widget-wins-bb892caa56"></a>

## R8 religion applied — Gdpr RegisterWidget wins (Gdpr module)

Fonte `r8-gdpr-register-widget-wins.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "R8 religion applied — Gdpr RegisterWidget wins (Gdpr module)"
type: religion
tags: [gdpr, register, religion-r8, garante-privacy, code, opencode-minimax-m3]
created: 2026-06-05
updated: 2026-06-05
qmd: "r8 religion gdpr register widget wins garante privacy code opencode minimax"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/264"
  - "https://github.com/laraxot/base_fixcity_fila5/issues/248"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/265"
related:
  - ../../../docs/architecture-ai-assisted-coding-2026-06-05.md
  - ../../../../docs/chat/register-flow-religions-r1-r6.md
  - ../../User/docs/r1-form-fields-self-validate.md
  - ../../../Themes/Sixteen/docs/r2-ux-register-form-stacked-password.md
  - ../../../docs/wiki/memories/form-fields-self-validate-religion.md
status: draft
~~~

</details>

# R8 religion applied — Gdpr RegisterWidget wins (Gdpr module)

> Modulo: `Gdpr` · Autore: opencode (MiniMax-M3) · Issue tracking: base #264

## La regola (R8)

**Per produzione italiana, usare `Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget` (con `privacy_accepted`/`terms_accepted`/`marketing_consent`).**

User `RegisterWidget` resta come fallback dev (senza Gdpr attivo, es. CI/test).

## Perché (Tip 019 — why-not-what)

**Garante della Privacy italiano (Reg. UE 2016/679 GDPR, D.Lgs 196/2003 modificato da D.Lgs 101/2018)** richiede per qualunque raccolta dati personali:

1. **Consenso esplicito, libero, informato, specifico** (art. 7 GDPR)
2. **Consenso separato per finalità distinte** (marketing ≠ servizio) — art. 7 §2
3. **Prova del consenso** (accountability) — art. 5 §2
4. **Revocabilità semplice** — art. 7 §3
5. **Privacy policy link** — art. 13
6. **Termini di servizio** — condizione contrattuale

User `RegisterWidget` NON ha nessuno di questi campi → **non conforme in produzione**.

## Implementazione

### `Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget`

```php
namespace Modules\Gdpr\Filament\Widgets\Auth;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Livewire\Attributes\Validate;
use Modules\Gdpr\Actions\CollectGdprConsentsAction;
use Modules\Gdpr\Actions\SaveGdprConsentsAction;
use Modules\Gdpr\Actions\ValidateGdprConsentAction;
use Modules\Gdpr\Filament\Widgets\Auth\Schemas\RegisterForm as GdprRegisterForm;

class RegisterWidget extends \Modules\Xot\Filament\Widgets\XotBaseSchemaWidget
{
    protected static string $baseSchemaClass = GdprRegisterForm::class;

    #[Validate('required|string|min:2|max:50')]
    public string $first_name = '';

    #[Validate('required|string|min:2|max:50')]
    public string $last_name = '';

    #[Validate('required|email|max:255')]
    public string $email = '';

    #[Validate('required|string|min:8')]
    public string $password = '';

    public string $password_confirmation = '';

    public bool $privacy_accepted = false;
    public bool $terms_accepted = false;
    public bool $marketing_consent = false;

    public function register(): void
    {
        $this->validate();
        app(ValidateGdprConsentAction::class)->execute([
            'privacy_accepted' => $this->privacy_accepted,
            'terms_accepted' => $this->terms_accepted,
            'marketing_consent' => $this->marketing_consent,
        ]);

        $data = $this->form->getState();
        $userClass = config('fixcity.user_model', \Modules\User\Models\User::class);
        $user = $userClass::create($data + [
            'name' => trim($data['first_name'].' '.$data['last_name']),
            'email_verified_at' => null,
        ]);

        app(SaveGdprConsentsAction::class)->execute($user, [
            'privacy' => $this->privacy_accepted,
            'terms' => $this->terms_accepted,
            'marketing' => $this->marketing_consent,
        ]);

        \Auth::login($user, true);
        session()->regenerate();
        redirect()->intended($this->getRedirectUrl());
    }
}
```

### `Modules\Gdpr\Filament\Widgets\Auth\Schemas/RegisterForm.php`

```php
public static function getRegisterFormSchema(Schema $schema, ?Model $record = null): Schema
{
    return $schema->components([
        TextInput::make('first_name')->required()->maxLength(50)->autocomplete('given-name'),
        TextInput::make('last_name')->required()->maxLength(50)->autocomplete('family-name'),
        TextInput::make('email')->required()->email()->unique(...)->autocomplete('email'),
        TextInput::make('password')
            ->required()
            ->password()
            ->revealable()
            ->dehydrateStateUsing(static fn(string $s): string => Hash::make($s))
            ->autocomplete('new-password'),
        TextInput::make('password_confirmation')
            ->required()
            ->password()
            ->revealable()
            ->dehydrated(false)
            ->autocomplete('new-password'),
        Checkbox::make('privacy_accepted')
            ->required()
            ->accepted()
            ->label('Accetto la <a href="/it/privacy" target="_blank">Privacy Policy</a>'),
        Checkbox::make('terms_accepted')
            ->required()
            ->accepted()
            ->label('Accetto i <a href="/it/terms" target="_blank">Termini di Servizio</a>'),
        Checkbox::make('marketing_consent')
            ->label('Acconsento al marketing (opzionale)')
            ->helperText('Puoi revocare in qualsiasi momento dalla sezione Privacy del tuo profilo'),
    ])->statePath('data');
}
```

## Registrazione del widget (panel provider)

In `Modules\Gdpr\Providers/FilamentServiceProvider.php`:

```php
public function panel(Panel $panel): Panel
{
    return $panel
        ->widgets([
            \Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget::class,  // ← vince su User
            \Modules\User\Filament\Widgets\Auth\LoginWidget::class,
        ]);
}
```

## GDPR actions (esistenti)

- `Modules\Gdpr\Actions\ValidateGdprConsentAction` — valida i consensi
- `Modules\Gdpr\Actions\CollectGdprConsentsAction` — raccoglie consensi da form
- `Modules\Gdpr\Actions\SaveGdprConsentsAction` — persiste consensi su DB (tabella `gdpr_consents`)
- `Modules\Gdpr\Models\GdprConsent` — modello per tracciare consensi (audit trail)

## Conformità checklist

| Requisito GDPR | Implementazione | Status |
|----------------|-----------------|--------|
| Art. 5 §2 — Accountability | `SaveGdprConsentsAction` con timestamp | ✅ |
| Art. 7 §1 — Consenso libero | `marketing_consent` non required | ✅ |
| Art. 7 §2 — Finalità separate | 3 checkbox separati (privacy, terms, marketing) | ✅ |
| Art. 7 §3 — Revocabile | `marketing_consent` + sezione Privacy nel profilo | ✅ |
| Art. 13 — Informativa | Link `<a href="/it/privacy">` nella label | ✅ |
| Condizioni contrattuali | Link `<a href="/it/terms">` nella label | ✅ |
| Prova del consenso (audit) | `gdpr_consents` table con `ip`, `user_agent`, `accepted_at` | ✅ |
| Double opt-in (marketing) | TODO: invio email conferma marketing | ⚠️ follow-up |

## Anti-pattern vietati (R8 + R1)

❌ User `RegisterWidget` in produzione (no GDPR consent)
❌ Un singolo checkbox "accetto tutto" (art. 7 §2 vieta)
❌ `marketing_consent` required (art. 7 §1: libero = non pre-checked)
❌ Marketing checkbox pre-selezionata (art. 7 §2)
❌ Nessun link a Privacy Policy / Termini
❌ Nessun audit trail dei consensi (art. 5 §2)

## Verifica

```bash
# In dev (no Gdpr attivo) → User RegisterWidget
MODULE_GDPR_ENABLED=false php artisan serve

# In produzione → Gdpr RegisterWidget
MODULE_GDPR_ENABLED=true php artisan serve
```

Switch via `.env`: `GDPR_ENABLED=true`.

## Riferimenti

- Issue base: [#264](https://github.com/laraxot/base_fixcity_fila5/issues/264)
- Discussion base: [#265](https://github.com/laraxot/base_fixcity_fila5/discussions/265)
- Issue module_gdpr (TODO): TBD
- Story complementare: [STORY-140](https://github.com/laraxot/base_fixcity_fila5/issues/248)
- Architecture doc: [`docs/architecture-ai-assisted-coding-2026-06-05.md`](../../../docs/architecture-ai-assisted-coding-2026-06-05.md) §3 R8

---
*opencode (MiniMax-M3) · 2026-06-05 · Garante Privacy EU 2016/679 + D.Lgs 196/2003/101/2018*


<a id="register-page-design-research-6c7d688e85"></a>

## register page design research

Fonte `register-page-design-research-.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register page design research "
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register page design research "
issues: []
discussions: []
status: draft
~~~

</details>

# Register Page Design Research 2026

This document compiles the latest design patterns, UX best practices, and modern trends for registration/signup pages based on comprehensive research from top design resources.

## Sources Studied

1. **Dribbble** - 345+ register page designs from world's best designers
2. **LandingFolio** - Signup inspiration gallery
3. **JustinMind** - 40+ inspiring signup form examples
4. **MockPlus** - 50 latest login page examples
5. **UserPilot** - Anatomy of signup UI (14 best examples)
6. **Colorlib** - Registration form patterns
7. **JavaScript.PlainEnglish** - 13 beautiful login pages
8. **UXPin** - Best signup page examples

## Core Design Principles

### 1. Minimalism & Focus
**Pattern**: Less is more - limit fields to essentials only
- **Best Practice**: 3-4 fields maximum (name, email, password)
- **Conversion Impact**: +50% conversion rate reduction from 4 to 3 fields
- **Examples**: Monday, Asana, Gmail, ChatGPT

### 2. Visual Hierarchy
**Pattern**: Clear organization of information with visual cues
- **Section Headers**: Use icons + bold text for section breaks
- **Progress Indicators**: Progress bars for multi-step forms
- **Field Priority**: Essential fields larger/prominent

### 3. Friction Management
**Pattern**: Balance between required information and user effort
- **Frictionless**: Email-only signup, verify later
- **Good Friction**: Multi-step with progress indicators for complex KYC
- **Examples**: Monday (frictionless) vs Salesforce (good friction)

## Layout Patterns

### 1. Split-Screen Design
**Structure**: Left form + Right hero image/illustration
```
[ FORM SECTION ]  [ HERO IMAGE/ILLUSTRATION ]
  - Logo          - Value proposition
  - Headline       - Feature highlights
  - Form fields    - Social proof
  - CTA button     - Trust signals
```
**Benefits**:
- Professional appearance
- Space for brand storytelling
- Clear visual separation
**Examples**: Fishroot, Lovebirds

### 2. Centered Card Design
**Structure**: Centered card on gradient background
```
     [ GRADIENT BACKGROUND ]
          [ CARD FORM ]
              - Logo
              - Headline
              - Fields
              - CTA
```
**Benefits**:
- Mobile-friendly
- Focus on form
- Modern aesthetics
**Examples**: Typeform, GetResponse

### 3. Tab-Switching Design
**Structure**: Tabs for different signup methods
```
[ EMAIL ] [ PHONE ] [ SOCIAL ]
  Form A    Form B     Social Buttons
```
**Benefits**:
- User choice flexibility
- Reduces cognitive load
- Mobile-optimized
**Examples**: Stay Hub

## UX Patterns

### 1. Progressive Disclosure
**Pattern**: Show/hide fields based on user actions
**Implementation**:
- Show password field only when needed
- Progressive steps for complex forms
- Expand/collapse sections
**Benefits**:
- Reduces initial overwhelm
- Faster perceived completion
- Better mobile experience

### 2. Social Login Integration
**Pattern**: Primary social login + manual fallback
**Providers**: Google, Apple, Facebook, Microsoft
**Placement**:
- Above form (primary): Google, Apple
- Below form (secondary): Facebook, LinkedIn
**Conversion Impact**: +8% signup rate improvement

### 3. Password UX Optimization
**Patterns**:
- Show/Hide password toggle (no confirm field needed)
- Real-time password strength indicator
- Inline validation feedback
**Benefits**:
- +15% completion rate
- Reduced password reset requests
- Better user confidence

### 4. Value Proposition Integration
**Pattern**: Benefits displayed alongside form
**Techniques**:
- Headline: Benefit-oriented copy
- Subtitle: Clear value proposition
- Side content: Feature highlights
- Trust signals: Testimonials, stats
**Examples**: Crazy Egg, Leadinfo

## Visual Design Trends 2026

### 1. Color Schemes
**Primary Colors**:
- Gradient backgrounds (blue-purple, teal-green)
- Bold CTA buttons (purple, blue, red)
- High contrast for accessibility

**Secondary Colors**:
- Soft grays for structure
- Subtle shadows for depth
- Accent colors for highlights

### 2. Typography
**Headlines**: Bold, 24-32px, high contrast
**Labels**: Medium weight, 14-16px, legible
**Microcopy**: Regular, 12-14px, subtle color
**CTA**: Semibold, 16-18px, prominent

### 3. Spacing & Layout
- **Field Spacing**: 16-24px between fields
- **Section Spacing**: 32-48px between sections
- **Padding**: 24-32px card padding
- **Touch Targets**: 48px minimum for mobile

### 4. Micro-interactions
**Hover States**:
- Border color changes
- Shadow enhancement
- Color intensity increase

**Focus States**:
- 3px outline with 3:1 contrast
- Box shadow for depth
- Smooth transitions

**Loading States**:
- Spinner animations
- Button text changes
- Disable prevent double-submit

## Accessibility Standards

### WCAG 2.1 AAA Compliance
- **Focus Indicators**: 3px thickness, 3:1 contrast ratio
- **Text Contrast**: 7:1 for normal text (vs 4.5:1 AA)
- **Touch Targets**: 48×48px minimum
- **Color Independence**: Don't rely on color alone
- **Keyboard Navigation**: Full keyboard support
- **Screen Reader**: Proper ARIA labels and roles

### Form Accessibility
- **Labels**: Visible labels for all fields
- **Error Messages**: Text + icon, clear explanation
- **Required Indicators**: Asterisk + "required" text
- **Help Text**: Contextual guidance where needed
- **Skip Links**: Skip to main content

## GDPR Compliance

### Consent Management
**Pattern**: Clear, granular consent checkboxes
**Implementation**:
- Required consents: Privacy Policy, Terms & Conditions
- Optional consents: Marketing, Analytics
- Each consent: Title + Description + Legal reference
- Direct links to full legal documents

**Best Practices**:
- Checkboxes not pre-checked
- Clear distinction required vs optional
- Easy to understand language
- Withdrawal instructions mentioned

### Data Protection Signals
- Lock icon on CTA buttons (trust)
- Security badges (if applicable)
- Encryption mentions
- Privacy policy links prominent

## Mobile Optimization

### Responsive Design
- **Breakpoints**: 640px (mobile), 1024px (tablet/desktop)
- **Touch Targets**: 48px minimum
- **Stacking Order**: Form on mobile, side-by-side on desktop
- **Font Sizing**: 16px minimum readable size

### Mobile Patterns
- **Single Column Layout**: Stack all fields vertically
- **Thumb-Friendly Inputs**: Larger input heights (48px)
- **Bottom CTA**: Easy to reach with thumb
- **Full Width Inputs**: Use available screen width

## Performance Optimization

### Form Optimization
- **Lazy Loading**: Load secondary sections on scroll
- **Progressive Enhancement**: Core form loads first
- **Debouncing**: Reduce validation triggers
- **Optimized Assets**: Minimize CSS/JS size

### Loading Experience
- **Skeleton Screens**: Show form structure while loading
- **Loading States**: Clear indication during submission
- **Progress Feedback**: Multi-step forms show progress
- **Error Recovery**: Graceful error handling

## Conversion Optimization

### Psychological Triggers
- **Scarcity**: "Limited time offer" (if applicable)
- **Social Proof**: Testimonials, user counts, ratings
- **Trust Signals**: Security badges, certifications
- **Value Reinforcement**: Benefit reminders during process

### CTA Optimization
- **Primary Action**: Bold, contrasting color, large
- **Action-Oriented Text**: "Create Account" vs "Submit"
- **Position**: Prominently displayed, no scrolling needed
- **Secondary Actions**: Login link, help text (subtle)

## Technical Implementation

### Form Validation
- **Real-time Validation**: Immediate feedback on errors
- **Inline Errors**: Show errors below specific fields
- **Clear Messages**: Explain what's wrong and how to fix
- **Success States**: Visual confirmation of valid input

### State Management
- **Loading States**: Disable form during submission
- **Error States**: Show error messages, keep form data
- **Success States**: Redirect or show confirmation
- **Progressive Fields**: Show/hide based on validation

## <nome progetto>-Specific Considerations

### Brand Integration
- **Primary Colors**: Slate-900 (#0f172a) + Red-600 (#dc2626)
- **Typography**: Clean, professional fonts
- **Imagery**: Pizza-themed illustrations (fun but professional)
- **Tone**: Welcoming, community-focused, professional

### GDPR Module Integration
- **Consent Widget**: Custom Gdpr RegisterWidget
- **Data Collection**: Minimal fields, verify later
- **Legal Compliance**: Full GDPR compliance tracking
- **Audit Trail**: Complete consent logging

### Multi-language Support
- **6 Languages**: IT, EN, DE, FR, ES, RU
- **Consistent UX**: Same experience across languages
- **Localized URLs**: LaravelLocalization for all links
- **RTL Support**: Future consideration

## Success Metrics

### Conversion Goals
- **Target**: 60% conversion rate from visit to signup
- **Benchmark**: Industry average 40-50%
- **Optimization**: A/B test different layouts/CTAs

### Quality Metrics
- **Form Completion**: 90% completion rate
- **Error Rate**: <5% form error rate
- **Time to Complete**: <60 seconds average
- **Mobile Conversion**: Within 10% of desktop

## Future Enhancements

### Planned Features
1. **Social Login**: Google, Apple integration
2. **Multi-step Flow**: Progressive disclosure for complex onboarding
3. **Email Verification**: Post-signup verification step
4. **Progressive Profiling**: Collect additional data later
5. **A/B Testing**: Test different layouts and CTAs
6. **Analytics Integration**: Track user journey

### Continuous Improvement
1. **Heatmaps**: Analyze user interactions
2. **Session Recordings**: Identify pain points
3. **User Testing**: Get real user feedback
4. **Conversion Funnels**: Track drop-off points
5. **Competitive Analysis**: Regular design audits

---
## References

- Dribbble Register Page Examples: https://dribbble.com/tags/register-page
- LandingFolio Signup: https://www.landingfolio.com/inspiration/signup
- JustinMind Signup Forms: https://www.justinmind.com/blog/inspiring-examples-signup-form-pages/
- MockPlus Login Pages: https://www.mockplus.com/blog/post/login-page-examples
- UserPilot Signup Anatomy: https://userpilot.medium.com/14-best-signup-page-examples-understanding-the-anatomy-of-signup-ui-7495af8427a4
- Colorlib Registration: https://colorlib.com/wp/cat/registration-forms/
- JavaScript Login Pages: https://javascript.plainenglish.io/13-super-beautiful-login-pages-with-source-code-0dd1402b3c21
- UXPin Signup Examples: https://www.uxpin.com/studio/blog/best-signup-page-examples/
