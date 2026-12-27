# domain-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/00-index.md`

---
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "00 index"
title: "Gdpr — indice della documentazione"
description: "Documentazione del modulo Gdpr: funzionalita del modulo."
module: Gdpr
tags: [gdpr, documentazione, modulo, laraxot]
status: active
repository: https://github.com/laraxot/module_gdpr_fila5
related:
  - ./00-index.md
  - ./index.md
  - ../../../../docs/wiki/audits/docs-redundancy-audit.md
issues: https://github.com/laraxot/module_gdpr_fila5/issues
discussions: https://github.com/laraxot/module_gdpr_fila5/discussions
---

# 📚 **Indice Documentazione Modulo Gdpr**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.3.0

## 🎯 **Lettura Essenziale**
1. [README.md](domain-01.md) - Panoramica completa e Business Logic dei consensi.
2. [roadmap.md](domain-05.md#roadmap-51abe96bc4) - Qualità del codice e obiettivi di conformità.
3. [philosophy.md](domain-01.md#philosophy-7b0270b522) - Privacy by Design e Commandment della compliance.

## 🏗️ **Compliance & Consensi**
- 🗳️ **[Consent Management](./consent-management.md)** - Gestione del ciclo di vita del consenso.
- 📜 **[Treatments Definition](domain-04.md#gdpr-module-overview-ae7f4f071f)** - Configurazione dei trattamenti dati.
- 🕒 **[Audit Trail](domain-04.md#gdpr-pdf-reports-a5af0bd255)** - Generazione report e tracciabilità eventi.

## 📊 **Filament & UI**
- 🛡️ **[Gdpr Resources](domain-04.md#filament-resources-6175c283df)** - Gestione trattamenti e consensi nell'admin panel.
- 🍪 **[Cookie Consent](domain-06.md)** - Implementazione del banner e della preferenza cookie.

## 🧪 **Qualità e Sviluppo**
- ✅ **[PHPStan Level 10](domain-05.md#phpstan-analysis-gdpr-ed5311ebcb)** - Statistiche di conformità e fix.
- 🔬 **[Testing Strategy](domain-05.md#testing-c7f6993de0)** - Approccio Pest per la verifica della compliance.
- 🧹 **[PHPMD Analysis](./phpmd-report.txt)** - Risoluzione della complessità nei modelli di privacy.

## 📦 **Pacchetti Composer**
- [Riferimento composer packages](../../../../bashscripts/ai/wiki/memories/composer-packages-reference.md)
- `statikbe/laravel-cookie-consent` - Banner cookie consent

## 📊 Documenti Product & Development

### Product
| File | Scopo |
|------|-------|
| [PRD.md](./PRD.md) | Product Requirements |
| [PRODUCT_ROADMAP.md](domain-05.md#product-roadmap-fbc086303a) | Roadmap |
| [PRODUCT_STRATEGY.md](domain-03.md#product-strategy-a97632f58f) | Strategy |
| [PRODUCT_LAUNCH_PLAN.md](domain-03.md#product-launch-plan-6cdedae209) | Launch Plan |
| [PRD.md](domain-01.md) | Product Requirements |
| [product_roadmap.md](domain-05.md#product-roadmap-fbc086303a) | Roadmap |
| [product_strategy.md](domain-03.md#product-strategy-a97632f58f) | Strategy |
| [product_launch_plan.md](domain-03.md#product-launch-plan-6cdedae209) | Launch Plan |

### Development
| File | Scopo |
|------|-------|
| [GSD_WORKFLOW.md](./GSD_WORKFLOW.md) | GSD Workflow |
| [SPRINT_PLANNING.md](domain-05.md#sprint-planning-cdbcc9006c) | Sprint Planning |
| [USER_RESEARCH.md](domain-03.md#user-research-dd82419ae9) | User Research |
| [gsd_workflow.md](./gsd_workflow.md) | GSD Workflow |
| [sprint_planning.md](domain-05.md#sprint-planning-cdbcc9006c) | Sprint Planning |
| [user_research.md](domain-03.md#user-research-dd82419ae9) | User Research |

## 🔗 **Moduli Correlati**
- [User](../../User/docs/README.md) - Soggetti dei consensi.
- [Activity](../../Activity/docs/README.md) - Log di sistema integrato.
- [Xot](../../Xot/docs/README.md) - Base framework e trait UUID.
# Documentation Index
- [AGENTS.md](../../../../AGENTS.md) - Project guidelines

---
*Documentazione conforme agli standard Laraxot - DRY + KISS + SOLID*

## Dependency Intelligence

- [Dependency intelligence](domain-02.md#dependency-intelligence-535a24e29f)


---

## Fonte: `docs/README.md`

---
qmd: "README"
issues: ["https://github.com/laraxot/base_techplanner_fila5/issues/64"]
discussions: []
title: "Gdpr Module Documentation"
type: documentation
tags: [module, documentation, index]
created: 2026-06-05
updated: 2026-11-19
module: Gdpr
---

# Modulo Gdpr

Punto di ingresso della documentazione del modulo. L'elenco completo, file per file,
è in [index.md](domain-01.md); qui ci sono solo le aree principali.
Prova dei consensi, cookie banner, registrazione con consensi e cancellazione dell'account (GDPR artt. 7, 17 e 13-14) per i
progetti Laraxot. Pacchetto Composer `laraxot/module_gdpr_fila5`, namespace `Modules\Gdpr`, provider `GdprServiceProvider` e
`Providers\Filament\AdminPanelProvider` (pannello `gdpr::admin`).

Il modulo e' condiviso tra progetti: possiede i **meccanismi** (tabelle, Action, banner, form di registrazione), non i testi
legali, i recapiti del titolare o le scelte di conservazione, che sono del progetto ospite (config del tenant, traduzioni, tema).

## Cosa fa oggi (verificato sul codice)

Il modulo **Gdpr** gestisce la conformità privacy dell'ecosistema Laraxot:

- **Consensi** (`Models/Consent`, `Models/Treatment`, `Models/Event`): trattamenti, consensi
  dati/revocati, storico eventi; salvataggio tramite `Actions/SaveGdprConsentsAction` e
  `Actions/UpdateGdprConsentsAction` (listener `Listeners/SaveGdprConsents` sulla registrazione).
- **Cookie** (`Actions/Cookie`, `Datas/CookieData`, `Datas/CookieInventoryData`,
  `Enums/CookieCategory`): inventario cookie, banner e guardia sui cookie impostati.
- **Account** (`Actions/Account`): cancellazione account ed esportazione dati dell'interessato.
- **Pannello Filament** (`Filament/`): risorse per trattamenti, consensi ed eventi.

## Mappa della documentazione

| Area | Dove |
|------|------|
| Indice completo dei file | [index.md](domain-01.md) |
| Panoramica e business logic | [gdpr-module-overview.md](domain-04.md#gdpr-module-overview-ae7f4f071f), [business-logic-overview.md](domain-04.md#business-logic-overview-08162978a7) |
| Architettura | [architecture.md](domain-01.md#architecture-4e03c430fc), [architecture-rules.md](domain-01.md#architecture-rules-0166b43811), [architecture/](./architecture/) |
| Consensi e cookie | [consents.md](domain-02.md#consents-4dfe1a24ec), [cookie-consent.md](domain-06.md), [consent/](./consent/), [_integration/](./_integration/) |
| Pacchetti integrati | [packages/](./packages/) |
| Generazione PDF | [html2pdf/README.md](domain-01.md), [gdpr-pdf-reports.md](domain-04.md#gdpr-pdf-reports-a5af0bd255) |
| Modelli e migrazioni | [data-models.md](domain-01.md#data-models-597474d653), [models/](./models/), [migrations.md](domain-01.md#migrations-e1c370534d) |
| Test | [testing.md](domain-05.md#testing-c7f6993de0), [testing/](./testing/) |
| Qualità (PHPStan, DRY/KISS) | [phpstan-fixes.md](testing-quality-01.md), [analysis/](./analysis/), [code-quality-report.md](domain-05.md#code-quality-report-8a6fa1e0a7) |
| Roadmap | [roadmap/README.md](product-stories-01.md), [development/](./development/) |
| Story BMAD | [stories/](./stories/), [bmad/README.md](product-stories-01.md) — audit corrente: [stories/0020-audit-qualita.story.md](./stories/0020-audit-qualita.story.md) |
| Task | [tasks/](./tasks/) |
| Wiki / second brain | [wiki/README.md](domain-01.md), [llm-wiki/](./llm-wiki/) |
| Materiale importato (non canonico) | [raw/README.md](./raw/README.md), [root-md-files/](./root-md-files/) |

## Guide operative

- [Getting Started](domain-02.md#getting-started-f007f6cb65) — installazione e configurazione
- [Contributing](domain-02.md#contributing-0b82d9a8fc) — workflow di sviluppo e checklist
- [On-Demand Pattern](domain-01.md#on-demand-pattern-f9bad3ffd7) — caricamento efficiente della documentazione
- [QMD Setup](domain-05.md#qmd-setup-b64aa36846) — ricerca locale
- [Performance](domain-04.md#performance-optimization-b51caf660a) — metriche e best practice
- [Project Structure](domain-03.md#project-structure-0bdeee35a5) — layout delle cartelle
- [AI Methodologies](domain-03.md#ai-methodologies-10cbe47840)
- Link di ricerca: [cloudflare](domain-02.md#cloudflare-bb58ee4203), [filament](domain-04.md#filament-d8de7d19cd), [google-analytics](domain-02.md#google-analytics-c21d128884), [links](domain-01.md), [repo](domain-03.md#repo-3efbeeee5b)

## Dipendenze

- [Xot](../../Xot/docs/README.md) — classi base XotBase
- [User](../../User/docs/README.md) — soggetti dei consensi
- [Activity](../../Activity/docs/README.md) — log attività

## Convenzioni dei nomi

Niente date nei nomi di file e cartelle (la data va nel frontmatter `created:`),
kebab-case minuscolo. Vedi [file-naming-rules.md](domain-02.md#file-naming-rules-775b95674a).
| Funzione | Dove | Pagina |
|---|---|---|
| Prova dei consensi: una riga `consents` per scelta, revoca con `revoked_at` | `Actions/SaveGdprConsentsAction`, `Actions/Consent/*`, trait `HasGdpr` | [consents.md](domain-02.md#consents-4dfe1a24ec) |
| Registrazione con tre consensi (privacy, termini, marketing) | `Filament/Widgets/Auth/RegisterWidget` | [registration.md](registration.md), [register-widget-copy-ownership.md](domain-01.md) |
| Cancellazione dell'account (soft delete + revoca) | `Actions/Account/DeleteAccountAction`, rotta `account.delete` | [account-deletion.md](account-deletion.md) |
| Banner cookie e inventario dei cookie | `GdprServiceProvider`, `Http/Middleware/InjectCookieBanner`, `Actions/Cookie/GetCookieInventoryAction` | [cookie-banner.md](domain-02.md#cookie-banner-e6a6a958e3) |
| Colori del banner cookie (marchio del progetto o tema) | `Actions/Cookie/GetCookieBannerColorsAction` | [cookie-banner-colors.md](domain-01.md) |
| Back office di trattamenti, consensi, eventi, profili | `Filament/Resources/*`, `Filament/Pages/SettingPage` | [admin-panel.md](admin-panel.md) |

Non c'e' ancora: export dei dati dell'interessato, registro delle richieste, job di purga, DPIA, procedura di violazione
(vedi [data-subject-rights.md](data-subject-rights.md) e [roadmap.md](domain-05.md#roadmap-51abe96bc4)).

## Dipendenze

- Pacchetto: `statikbe/laravel-cookie-consent` (il modulo ne sostituisce traduzioni e vista del banner).
- Moduli: `Xot` (base: `XotBaseServiceProvider`, `XotBaseResource`, `XotBaseMigration`), `Tenant` (config per tenant),
  `User` (utente, `CreateUserAction`, token), `UI`. `Activity` e' opzionale (cancellazione dell'account).

## Dove leggere

- Mappa di tutti i documenti: [00-index.md](domain-01.md).
- Perche' il codice e' fatto cosi': [adr/README.md](decisions-01.md). Cosa promettono le Action: [contracts/README.md](contracts-01.md).
- Regole per chi tocca il modulo: [conventions.md](conventions.md). Debito noto: [code-quality.md](code-quality.md).


---

## Fonte: `docs/charts/README.md`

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

# 📊 GDPR Charts - Privacy & Compliance Reporting

**Modulo**: GDPR
**Status**: ✅ Production Ready

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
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


---

## Fonte: `docs/cookie-banner-colors.md`

---
title: "Colori del banner dei cookie: marchio del progetto o tema"
type: reference
module: Gdpr
status: active
created: 2026-12-26
updated: 2026-12-26
issue: "https://github.com/laraxot/base_roosko_fila5/issues/35"
qmd: "banner cookie colore primario marchio filament_primary gdpr-primary bs-primary contrasto AA GetCookieBannerColorsAction"
---

# Colori del banner dei cookie

Il banner (`resources/views/cookie-consent/index.blade.php`) usa tre variabili CSS:

| Variabile | Dove | Ripiego |
|---|---|---|
| `--gdpr-primary` | sfondo e bordo dei pulsanti, bordo della barra, casella spuntata | `--bs-primary` del tema, poi `#0057ad` |
| `--gdpr-on-primary` | testo sui pulsanti pieni | `#fff` |
| `--gdpr-primary-text` | link e pulsante a contorno su fondo bianco | `--bs-primary`, poi `#0057ad` |

## Chi le imposta

`Actions/Cookie/GetCookieBannerColorsAction` le ricava dal **marchio dichiarato dal progetto**, la chiave `filament_primary` di
`config/local/<tenant>/metatag.php`: è la stessa che colora i pulsanti dei pannelli Filament (`MetatagData::getFilamentColors()`).

- **Nessun `filament_primary`:** l'Action restituisce `null` e il banner resta com'era: blu di Bootstrap Italia (`--bs-primary`)
  nei temi che lo definiscono, blu istituzionale altrove. FixCity, Quaeris e gli altri progetti PA non cambiano.
- **Con `filament_primary`:** `--gdpr-primary` è lo shade 600 della palette, come i pulsanti dei pannelli. `--gdpr-on-primary` è
  bianco se raggiunge il contrasto AA (4,5:1), altrimenti `#1a1a1a`. `--gdpr-primary-text` è il primo shade dal 600 in giù
  leggibile su bianco. Il marchio vale sopra `--bs-primary`: il progetto l'ha dichiarato.

I valori finiscono nel blocco `<style>` del banner (non in un attributo `style`, così una CSP con nonce resta possibile) e sono
accettati solo come esadecimali o funzioni colore (`oklch(...)`, `rgb(...)`).

Esempio: Roosko dichiara la palette teal con `#0f766e` (colore del logo) sullo shade 600; banner e pulsanti dei pannelli hanno lo
stesso verde petrolio, con testo chiaro a 5,2:1.

## Testo nascosto

Il link «Maggiori informazioni» ha un testo per gli screen reader («(Cookie policy)»). Il banner definisce da sé la classe
`.visually-hidden` dentro `.gdpr-cookiebar`: nelle pagine senza le classi del tema (pagine d'errore, ingressi pubblici minimi)
il testo si vedeva.

## Test

`tests/Unit/Actions/GetCookieBannerColorsActionTest.php`: nessun marchio = `null`; marchio scuro = testo bianco; marchio chiaro
(`yellow`) = testo scuro e link su uno shade più scuro; i token arrivano nel banner.


---

## Fonte: `docs/digests/overflow-history.md`

---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 2 file oltre target 100.

### `note-codice/Console/Commands/fix.md` — fix



### `testing.md` — Testing Documentation


# Testing Documentation

## Overview

This document provides testing guidelines and examples for the GDPR module in Laraxot.

## Test Structure

### Directory Structure

```
Modules/Gdpr/tests/
├── Feature/
│   ├── (feature tests)
├── Unit/
│   └── (unit tests)
├── TestCase.php
└── Pest.php
```


---

## Fonte: `docs/html2pdf/README.md`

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

# Html2Pdf - Panoramica e Installazione

Questa sezione fornisce una panoramica generale della libreria Html2Pdf, le novità dell'ultima versione, le istruzioni per l'installazione e l'architettura di integrazione nel progetto.

**Menu di Navigazione:**
*   [Utilizzo Base e Layout](./usage.md)
*   [Guida agli Stili](./styling.md)
*   [Funzionalità Avanzate](./advanced.md)
*   [Integrazione con Laravel e Best Practices](./laravel.md)
*   [Configurazione della Sicurezza](./security.md)

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
## 📋 Panoramica

**Html2Pdf** è una libreria PHP per convertire HTML in PDF, utilizzata in Laraxot/PTVX per generare documenti PDF da template Blade. Basata su TCPDF, supporta PHP 7.2-8.4.

**Repository:** https://github.com/spipu/html2pdf
**Versione utilizzata:** ^5.2 → **Aggiornato a 5.3.3** (Giugno 2025)
**Licenza:** OSL-3.0

---

## 🆕 **Novità Versione 5.3.x (2025)**

### 🔒 **Security Service Avanzato**
Html2Pdf 5.3+ include un [servizio di sicurezza](./security.md) configurabile per proteggere da accessi non autorizzati.

### 📝 **Supporto Readonly Attributes**
Nuovo supporto per attributi `readonly` negli elementi input e textarea.

### 📄 **Classe html2pdf-same-page**
Previene la divisione di tabelle tra pagine multiple.

### 🎨 **CSS con Variabili di Pagina**
Utilizzo di `[[page_cu]]` nei nomi delle classi CSS.

### 🏷️ **Nuovi Tag HTML Supportati**
- `<strike>` - Testo barrato
- `<figure>` - Contenitori di figure

### 🔧 **Miglioramenti Tecnici**
- **PHP 8.4 Full Support**
- **TCPDF Updated**
- **Performance e Memory Usage migliorati**

---

## 🚀 Installazione e Configurazione

### Composer Installation
```bash
composer require spipu/html2pdf
```

### Dipendenze Richieste
```json
{
    "require": {
        "php": ">=7.2",
        "spipu/html2pdf": "^5.2",
        "tecnickcom/tcpdf": "^6.6"
    }
}
```

### Estensioni PHP Necessarie
```ini
extension=gd
extension=mbstring
```

---

## 🏗️ Architettura nel Progetto

### Struttura di Integrazione
```
Modules/Xot/
├── app/
│   ├── Actions/
│   │   ├── Pdf/
│   │   │   ├── GetPdfContentByRecordAction.php    # PDF da record
│   │   │   ├── ContentPdfAction.php               # PDF da HTML/view
│   │   │   ├── StreamDownloadPdfAction.php        # Download diretto
│   │   │   └── Engine/
│   │   │       ├── SpipuPdfByHtmlAction.php       # Engine spipu
│   │   │       └── SpatiePdfByHtmlAction.php      # Engine spatie
│   └── Datas/
│       └── PdfData.php                            # DTO PDF
```

### Engine Supportati
```php
enum PdfEngineEnum
{
    case SPIPU;    // spipu/html2pdf (default)
    case SPATIE;   // spatie/laravel-pdf (alternative)
}
```


---

## Fonte: `docs/index.md`

---
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-26
qmd: "index"
issues: []
discussions: []
---

# Gdpr — Indice documentazione

Indice dei file `.md` presenti sotto `Modules/Gdpr/docs/` dopo la consolidazione docs (unione dei due lati del merge: file mantenuti da entrambi i lati, link generati sui soli file esistenti).


## (root)

- [00-index.md](domain-01.md)
- [CHANGELOG.md](CHANGELOG.md)
- [README.md](domain-01.md)
- [REDUNDANCY_ANALYSIS.md](domain-03.md#redundancy-analysis-2c2f4dd79f)
- [actions.md](domain-01.md#actions-b8f50ab98d)
- [faq.md](domain-02.md#faq-08c93eef77)
- [gdpr-module-overview.md](domain-04.md#gdpr-module-overview-ae7f4f071f)
- [links.md](domain-02.md#links-53870392a0)
- [metodi_duplicati_analisi.md](domain-02.md#metodi-duplicati-analisi-e3cac28e62)
- [phpmd.md](domain-05.md#phpmd-dc0316b07a)
- [prd.md](domain-02.md#prd-6e41214146)
- [register-widget-copy-ownership.md](domain-01.md)
- [repo.md](domain-03.md#repo-3efbeeee5b)
- [schema.md](domain-03.md#schema-f52e28bb16)

## adr

- [README.md](decisions-01.md)
- [0001-account-deletion-deactivates-and-keeps-proof.md](decisions-01.md)
- [0002-consent-proof-is-append-only.md](decisions-01.md)
- [0003-cookie-banner-wired-by-the-module.md](decisions-01.md)

## analysis

- [dry-kiss-analysis.md](domain-03.md#dry-kiss-analysis-0c21a2e743)

## architecture

- [architecture.md](architecture/architecture.md)

## bmad

- [README.md](product-stories-01.md)

## charts

- [README.md](domain-04.md#readme-eb42cbabeb)

## contracts

- [README.md](contracts-01.md)

## digests

- [archive-raw.md](domain-02.md#archive-raw-bb1010fc52)
- [archive-root-md-files.md](domain-02.md#archive-root-md-files-0f89cbf4ec)
- [overflow-history.md](domain-05.md#overflow-history-551bb2d4b6)

## html2pdf

- [README.md](domain-02.md#readme-9d3d56c4ff)

## llm-wiki

- [agents.md](domain-05.md#agents-5697e42d78)

## manuals

- [manuale-utente.md](manuals-extended-01.md)

## note-codice

- [README.md](domain-02.md#readme-b1b399617f)

## outputs

- [README.md](outputs/README.md)

## roadmap

- [README.md](domain-05.md#readme-c274e4859c)
- [index.md](domain-05.md#index-acff0ed550)

## stories

- [01.gdpr-phpstan-fix.story.md](stories/01.gdpr-phpstan-fix.story.md)
- [0002-gdpr-phpstan-attribute-regression-fix.story.md](stories/0002-gdpr-phpstan-attribute-regression-fix.story.md)
- [0004-gdpr-owns-legal-pages.story.md](product-stories-01.md)
- [0005-continuation.story.md](stories/0005-continuation.story.md)
- [0010-dcp-135-registrazione-documenti-accettati-termini-e-consensi-registrati.story.md](stories/0010-dcp-135-registrazione-documenti-accettati-termini-e-consensi-registrati.story.md)
- [0011-dcp-136-cookie-inventario-informazione-e-guardia-sui-cookie-impostati.story.md](stories/0011-dcp-136-cookie-inventario-informazione-e-guardia-sui-cookie-impostati.story.md)
- [0015-dcp-136a-cookie-banner-stato-reale-audit-visivo.story.md](product-stories-01.md)
- [0012-dcp-140-diritti-dellinteressato-procedura-e-strumenti.story.md](stories/0012-dcp-140-diritti-dellinteressato-procedura-e-strumenti.story.md)
- [0013-dcp-141-conservazione-log-e-minimizzazione-tecnica.story.md](stories/0013-dcp-141-conservazione-log-e-minimizzazione-tecnica.story.md)
- [0014-dcp-142-accountability-registro-trattamenti-dpia-dpa-e-violazioni.story.md](stories/0014-dcp-142-accountability-registro-trattamenti-dpia-dpa-e-violazioni.story.md)
- [0018-dcp-445-guardia-del-cablaggio-del-banner-cookie.story.md](product-stories-01.md)
- [0019-dcp-454-terze-parti-prima-del-consenso-gravatar-e-openstreetmap.story.md](product-stories-01.md)
- [0006-docs-index-audit.story.md](stories/0006-docs-index-audit.story.md)
- [0007-gdpr-mixed-type-reduction.story.md](stories/0007-gdpr-mixed-type-reduction.story.md)
- [0016-gdpr-module-bmad-setup.story.md](stories/0016-gdpr-module-bmad-setup.story.md)
- [0008-gdpr-sync-phpstan-complete.story.md](stories/0008-gdpr-sync-phpstan-complete.story.md)
- [0009-phpstan-cleanup-gdpr.story.md](stories/0009-phpstan-cleanup-gdpr.story.md)
- [0017-placeholder-translations-cleanup.story.md](product-stories-01.md)
- [0021-register-copy-project-agnostic.story.md](product-stories-01.md)
- [0003-xotbaseresourcetable-model-audit-gdpr-batch.story.md](product-stories-01.md)

## wiki

- [README.md](domain-01.md)
- [agents.md](domain-05.md#agents-254792b8f5)
- [bmad-method.md](domain-05.md#bmad-method-58f06866a8)
- [index.md](domain-01.md)
- [log.md](domain-01.md)
- [overview.md](domain-01.md)
- [resource-table-columns.md](domain-06.md)
- [schema.md](wiki/schema.md)
- [scopo.md](domain-06.md)

## wiki/_templates

- [concept.md](domain-01.md#concept-edb7cbf03a)
- [entity.md](domain-01.md#entity-922e32c903)
- [source.md](domain-01.md#source-5f481e8442)

## wiki/commands

- [index.md](domain-01.md#index-a9e785de64)

## wiki/concepts

- [composer-root-minimal-nwidart.md](domain-01.md)
- [context-overflow-prevention.md](domain-01.md#context-overflow-prevention-4338d12e44)
- [index.md](domain-01.md#index-8b9cfb3d76)
- [method-name-homonyms.md](domain-01.md)
- [no-app-support-queueable-actions.md](domain-01.md)
- [no-services-no-support-queueable-actions.md](domain-01.md)
- [organizzativa-money.md](domain-01.md)
- [ponytail-audit.md](domain-05.md#ponytail-audit-d481ec70c6)
- [second-brain-local-discipline.md](domain-01.md)

## wiki/memories

- [index.md](domain-01.md#index-ea9abe25cb)

## wiki/rules

- [index.md](domain-01.md#index-fb08723a83)

## wiki/skills

- [index.md](domain-01.md#index-2816e1273d)


## wiki/troubleshooting

- [git-merge-conflict-inventory.md](operations-01.md)


---

## Fonte: `docs/links.md`

---
title: "links"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "links"
issues: []
discussions: []
---

https://github.com/maize-tech/laravel-legal-consent
https://github.com/foothing/laravel-gdpr-consent



---

## Fonte: `docs/llm-wiki/AGENTS.md`

---
title: "Agenti: wiki Gdpr"
type: reference
created: 2026-09-26
updated: 2026-12-16
---

# AGENTS.md — wiki Gdpr

Fonte canonica: [istruzioni per le wiki di moduli e temi](../../../Xot/docs/wiki/AGENTS.md).


---

## Fonte: `docs/note-codice/README.md`

---
title: "Note di codice — Gdpr"
document_type: index
category: documentation
module: Gdpr
status: active
updated_at: '2026-11-12'
---

# Note di codice

Appunti che stavano dentro `app/`, spostati qui il 2026-11-12
([module_quaeris_fila5#64](https://github.com/laraxot/module_quaeris_fila5/issues/64)).

## Perche' si sono spostati

In `app/` sta solo codice che gira. Questi file erano note utili — in gran
parte raccolte di link di riferimento messe accanto alla classe che
riguardavano — ma in un posto dove nessuno le cerca: chi guarda nei `docs/`
non le trovava, e chi legge `app/` le trovava senza cercarle.

Il nome di ogni file dice da quale cartella di `app/` viene, cosi' il legame
col codice non si perde: `console-commands-links.md` stava in
`../links-2.md`.

## Non sono stati cancellati

Perche' non erano spazzatura. Dentro ci sono link a documentazione e ad
articoli che qualcuno ha raccolto lavorando su quelle classi. Tre file senza
contenuto — due vuoti e un indice auto-generato di una cartella vuota — sono
stati cancellati; questi no.

## Se aggiungi una nota nuova

Va qui, non accanto alla classe. Se serve che chi legge il codice la trovi,
basta un `@see` nel docblock.

## Aggiunta del 2026-12-01

Altri file spostati qui da `app/` ([base_quaeris_fila5#286](https://github.com/laraxot/base_quaeris_fila5/issues/286)),
quando il job `guard` ha girato per la prima volta e ne ha contati 49 in sette moduli.
Quelli che erano coppie maiuscolo/minuscolo identiche sono stati ridotti a uno; i gemelli
divergenti portano il suffisso `.variante-minuscola` e **sono mutilati** — vanno letti per
intero prima di fidarsene.


---

## Fonte: `docs/phpstan.md`

---
title: "phpstan"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan"
issues: []
discussions: []
module: theme
topic: phpstan
canonical: ../../../Themes/docs/shared-components/phpstan-report.txt
---

See canonical documentation: ../../../Themes/docs/shared-components/phpstan-report.txt


---

## Fonte: `docs/prd.md`

---
title: "prd"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "prd"
issues: []
discussions: []
---

# PRD: Gdpr Module

## 📋 Overview
- **Author:** Gemini CLI
- **Status:** Draft
- **Target Release:** 1.0.0

## ❓ Problem Statement
Specialized logic for Gdpr needs a dedicated, type-safe Module to ensure maintainability.

## 🎯 Goals & Success Metrics
- **Goal 1:** 100% PHPStan L10 compliance.
- **Goal 2:** Seamless integration with XotBase.


---

## Fonte: `docs/register-widget-copy-ownership.md`

---
title: "RegisterWidget: cosa possiede il modulo e cosa il tema"
type: note
tags: [registrazione, traduzioni, test, project-agnostic]
created: 2026-11-19
updated: 2026-12-23
qmd: "register widget copy ownership"
related:
  - "register-widget.md"
  - "stories/0021-register-copy-project-agnostic.story.md"
---

# RegisterWidget: cosa possiede il modulo e cosa il tema

Il modulo Gdpr e' condiviso tra progetti (repo `laraxot/module_gdpr_fila5`). Possiede il **modulo di registrazione**
(campi, consensi, validazione, salvataggio), non la **pagina** che lo ospita. Titoli, sottotitoli, vantaggi, numeri,
link al login e meta SEO sono del progetto ospite e stanno nel suo tema o nelle sue traduzioni.

## Quale vista viene resa

`Filament\Widgets\Widget::render()` usa `$this->view`. `XotBaseWidget::resolveView()` la riempie con il primo nome
esistente fra:

1. `pub_theme::filament.widgets.auth.register` — la vista del tema attivo (es. `Themes/Sixteen`);
2. `gdpr::filament.widgets.auth.register` — la vista di riserva del modulo.

`RegisterWidget` non ridefinisce `getView()`: lo faceva restituendo `filament.widgets.auth.register` senza
namespace, metodo che nessuno chiamava e che funzionava solo perche' la cartella del tema e' nel percorso viste di
default.

## Il contratto che ogni vista rispetta

Tema o modulo, la vista del widget deve rendere:

| Elemento | Valore |
|---|---|
| form | `wire:submit="submit"` |
| campi | `wire:model` su `first_name`, `last_name`, `email`, `password`, `password_confirmation` |
| etichette dei campi | `gdpr::register.fields.<campo>.label` — le stesse di `RegisterWidget::validationAttributes()` |
| consensi | `wire:model` su `privacy_accepted`, `terms_accepted`, `marketing_consent` |
| testi dei consensi | `gdpr::register.consents.privacy_policy_label` / `terms_label` / `marketing_label` |
| link ai documenti | `consents.privacy_policy_link`, `consents.terms_link`, con `consents.opens_new_tab` per i lettori di schermo |

Il pulsante di invio non fa parte del contratto: la vista del modulo usa `gdpr::register.form.submit`, il tema puo'
usare la propria chiave (Sixteen usa `user::registration.actions.register.label`).

## Testi neutri

`lang/<lingua>/register.php` ha le stesse chiavi in it, en, de, es (le voci `navigation`, `label`, `plural_label`
sono impalcatura e restano escluse dal confronto). Nessuna frase nomina un prodotto, una comunita', un prezzo o un
servizio di un progetto. Un progetto che vuole un testo diverso lo sovrascrive in
`laravel/lang/vendor/gdpr/<lingua>/register.php`, senza toccare il modulo.

Rimosse il 2026-11-19 perche' descrivevano un altro prodotto e nessun codice le leggeva: `stats.*`, `benefits.*`,
`social_proof`, `clickbait.*`, `seo.*`, `sections.trust_badges`, `sections.benefits`, e tutti i file
`lang/*/new-keys.php`. Un tema che le usava deve portarle nelle proprie traduzioni.

## Cosa provano i test

- Pagina `/<lingua>/auth/register`: risponde, ha `lang` giusto, contiene il widget e i testi del contratto sopra;
  non contiene chiavi grezze `gdpr::register.`. Non controlla titolo, sottotitolo o link al login della pagina.
- Vista di riserva del modulo resa da sola, in ogni lingua: stesso contratto.
- Traduzioni: stesse chiavi in it/en/de/es, ogni chiave letterale usata dal codice del modulo esiste in ogni lingua,
  nessuna parola di un progetto nei file di lingua.

Guardia: `Modules/Gdpr/tests/Feature/RegisterWidgetContractTest.php`.

## Interruttore della registrazione pubblica

Il modulo User e' owner della decisione `IsPublicRegistrationEnabledAction` (`auth.registration_enabled`): il middleware Folio e i widget User/Gdpr la consultano. Il controllo si ripete in `submit()` **prima** di throttling, validazione, creazione account e consensi: nascondere il form o negare il GET non basta se il browser ha gia' caricato il componente. Un utente autenticato non puo' inviare nuovamente la registrazione pubblica.

Quaeris imposta `registration_enabled => false` nella configurazione radice per VIV-NT-A06-01 (REQ-01); la creazione autorizzata da parte del fornitore/amministratore e la decisione SSO restano indipendenti. La semantica condivisa esplicita `true` o assente/null rimane compatibile. Le fixture dedicate alla registrazione aperta la abilitano esplicitamente, mai nell'intero TestCase. La prova di regressione in `tests/Feature/RegisterPageTest.php` carica il form con switch aperto, chiude lo switch e controlla HTTP 404 e assenza dell'utente sintetico. La verifica runtime e' ancora da eseguire.

Vedi [checkpoint di verifica](../../../../docs/stories/phpstan-toolchain-verification.story.md#registrazione-pubblica-viv-nt-a06-01).


---

## Fonte: `docs/security-evidence-matrix.md`

---
created: 2026-12-11
document_type: note
updated: 2026-12-17
id: gdpr-security-evidence-matrix
title: "Matrice evidenze di sicurezza per l'offerta (REQ-33)"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/112"
status: "evidence-draft"
date: 2026-12-16
---

# Matrice evidenze di sicurezza — dichiarabile / non dichiarabile / da fare

REQ-33 chiede «sistemi di sicurezza coerenti con le migliori pratiche» e non nomina
cifratura a riposo, WAF, penetration test, ISO 27001, SOC 2: li nomina la checklist.
Regola (discussione #108): si dichiara solo ciò che il repo prova o che il fornitore
attesta per iscritto; il resto è «da fare» o tace. Una voce dichiarata e falsa è peggio
di una voce assente.

## Matrice (stato misurato 2026-12-16)

| Voce | Dichiarabile | Evidenza |
|---|---|---|
| TLS in transito | **da attestare, con riserva** | `URL::forceScheme('https')` solo se `XotData::forceSSL()` (`Modules/Xot/app/Providers/XotServiceProvider.php:347-349`): dipende dalla configurazione del tenant. `SecurityHeadersMiddleware.php:46` manda HSTS solo su richieste già HTTPS. Il redirect HTTP→HTTPS non è nel codice (commentato sotto in `XotServiceProvider.php`, «da fare in htaccess»): dipende dal server. Chiedere conferma scritta (vedi template sotto). |
| Cifratura a riposo DB/disco/backup | **da attestare** | DB e disco non visibili dal repo: dipendono dall'hosting (#105/#166). L'archivio backup e' cifrato solo se `BACKUP_ARCHIVE_PASSWORD` e' impostata nell'ambiente vivo (`laravel/config/backup.php:103-105`, #73/#170): dal repo non si sa se lo sia, quindi non si dichiara finche' non e' verificato sul server. |
| Cifratura applicativa puntuale | **sì, circoscritta — due punti** | `Crypt::encrypt` in `Modules/Gdpr/app/Models/Event.php:178` (`payload`) e `:207` (`ip`); cast `'client_secret' => 'encrypted'` in `Modules/User/app/Models/SsoProvider.php:945` (segreto OAuth, non dato personale). Nessun altro. Non contare `LimeQuestion::$encrypted`/`LimeParticipantAttributeName::$encrypted`: sono colonne LimeSurvey, non cifratura fatta da noi. |
| Vulnerabilità note delle dipendenze | **sì, il gate; gate verde alla rimisura 2026-12-17** | `.github/workflows/test.yml:230` esegue `composer audit --locked --abandoned=report --format=plain` come passo **bloccante**. Rimisura 2026-12-17 su `dev` attuale (quinto giro #112): **2 righe di avviso (1 advisoryId unici) su 1 pacchetti** (audit exit 0): avvisi valinor e guzzle chiusi: `cuyz/valinor` e' a 2.8.1 nel lock, `guzzlehttp/guzzle` e' a 7.19.1 nel lock; resta solo `tecnickcom/tcpdf` medium ignorato con eccezione firmata fino al 2027-03-16 (html2pdf resta su ^6.11), contato in due righe perche' l'eccezione e' dichiarata in entrambi i blocchi ignore di `composer.json` (composer vecchie e nuove), ma l'advisoryId unico e' uno; piu' un pacchetto abbandonato di sviluppo senza sostituto (`symplify/rule-doc-generator-contracts`, in report con `--abandoned=report`, non blocca). In offerta si dichiara il gate e la data, mai dipendenze pulite. |
| Avvisi su vulnerabilità scoperte dopo il rilascio | **sì, con riserva** | Dependabot alerts acceso sui tre repo (rimisurato via API la sera del 2026-12-16, #68): base 2 aperti nel manifest legacy Geo, module_quaeris e module_xot zero. La riserva e' il manifest legacy, non l'accensione. |
| Header CSP/HSTS | **sì, con riserva** | `SecurityMiddleware` registrato su `web` (`laravel/bootstrap/app.php:28`), `SecurityHeadersMiddleware` su API (`:33`) e pannelli (`XotBasePanelProvider.php:134`). HSTS (solo su HTTPS) e CSP provati in suite (`Modules/Xot/tests/Unit/Http/SecurityHeadersTest.php`), throttle 429 provato (`SecurityMiddlewareThrottleTest.php`), `style-src` ammette unpkg per leaflet.css (#76 al 90%). Residuo #76: giro browser su staging/sito reale e cookie di sessione in produzione: in offerta si dice «configurati e provati in suite», non «verificati in produzione». |
| WAF | **non dichiarabile** | Nessuna riga in codice/config/rotte: promessa del fornitore di hosting o lavoro da fare. |
| Penetration test periodici | **non dichiarabile** | Nessun test eseguito. Il registro evidenze #191 (`Modules/Quaeris/app/Actions/SecurityOperations/BuildSecurityEvidenceRegisterAction.php`) predispone tipi VA/pen test con scadenza annuale, timer incidenti 24h senza invio e pacchetto audit 20 giorni, ma e' spento di difetto (`security_operations.enabled` falso, `evidence` vuota in `Modules/Quaeris/config/config.php`): predisposizione, non evidenza. Da fare con fornitore se la gara lo richiede (decisione commerciale). |
| Certificazioni hosting (ISO 27001, SOC 2…) | **da attestare** | Esistono come parole in documenti di roadmap: valgono solo le attestazioni del fornitore. |
| Certificazioni nostre | **non dichiarabile** | Nessuna. Il registro #191 prevede il tipo ISO 27001 o equivalente, oggi senza evidenze dichiarate: finché non esistono, non si dichiarano. |
| Password policy | **sì** | Policy attiva forte (min 8, maiuscole/minuscole/numeri/simboli, password non compromesse, scadenza 60 giorni provata per esecuzione in `PasswordExpiryFlowTest`). Dettaglio in #76. |
| Throttle login/API | **sì** | Filament rateLimit su login/reset/registrazione; limiter API Quaeris per client OAuth (`GetRateLimitKeyAction`, #162); 429 provato in suite (#76). |
| MFA | **sì, il vincolo; no, la prova operativa** | TOTP obbligatoria sui pannelli e sulle rotte Quaeris fuori dal pannello (`EnsureMultiFactorChallengePassedMiddleware`, `Modules/Quaeris/routes/web.php`, #84: recovery privilegiati fail-closed, SSO senza MFA locale bloccato se non concordato). Enrollment/recovery su account privilegiati veri e accordo SSO per gestore restano da provare (#191, registro spento di difetto). |

## Domanda GDPR aperta (un solo punto, #112 ultimo bullet)

`Modules/Gdpr/app/Models/Event.php` e il cast su `SsoProvider.client_secret` sono gli unici
due punti che cifrano: restano in chiaro nel database i campi di dominio con dati
personali — candidati dalle tabelle: `contacts.email`, `contacts.mobile_phone`,
`contacts.token` (`Modules/Quaeris/app/Models/Contact.php:183-186`), usati in ricerche e
join (`Contact.php:320,324,341-342,358,438`: `where('email',…)`, `where('token',…)`).
Cifrarli a livello applicativo li renderebbe non cercabili: è una decisione di progetto
del DPO/titolare, non un fix di questa issue. Va posta una volta sola, con esito scritto,
prima di dichiarare qualsiasi cifratura oltre i due punti sopra.

## Template — richiesta formale al fornitore di hosting

Oggetto: attestazioni di sicurezza per offerta gara Viveracqua (programma piattaforma).

> In relazione alla piattaforma ospitata presso la vostra infrastruttura, ai fini della
> risposta alla gara Viveracqua Vi chiediamo conferma scritta, con riferimento all'ambiente
> di produzione e, ove esistente, di staging:
>
> 1. **TLS in transito**: versione minima e cifrari supportati; dove avviene la
>    terminazione TLS; eventuale HSTS forzato a livello di edge.
> 2. **Cifratura a riposo**: database, dischi/volume e backup (algoritmo e gestione chiavi);
>    regione di conservazione dei dati e dei backup.
> 3. **WAF**: presenza, modalità (rilevamento/blocco), copertura delle rotte applicative.
> 4. **Penetration test**: esiti degli ultimi test sull'infrastruttura ospitante e cadenza.
> 5. **Certificazioni**: ISO/IEC 27001, SOC 2 o equivalenti vigenti, con ente certificatore e
>    data di emissione; elenco dei sub-processor coinvolti nel trattamento.
> 6. **Schermatura e monitoraggio**: rilevamento intrusioni/log applicativi e tempi di
>    notifica in caso di incidente (#105, #166, #167).
>
> La risposta scritta (non una pagina di marketing) verrà allegata alla documentazione di
> gara come evidenza. In mancanza di un punto, Vi chiediamo di dichiararlo esplicitamente:
> una voce assente è negoziabile, una voce falsa no.

Nota (#112, rimisura 2026-12-16): le voci 1-5 sono gia' fuse nella **stessa email** delle
cinque domande su regioni/sub-processor in
`Modules/Quaeris/docs/gara/richieste-scritte-hosting-e-github.md` (#166, punti 6-9), e la
voce 6 e' il punto 10 dello stesso testo: una sola richiesta da inviare, non due.

## Cosa resta da fare

- Inviare la richiesta, archiviare la risposta scritta e allineare questa matrice e lo
  stato REQ-33 in `docs/contracts/002-matrice-requisiti-gara.md`.
- Chiudere il residuo #76 (10%): giro browser CSP/HSTS su staging/sito reale e cookie di sessione in produzione; i test in suite sono gia' verdi.
- Decisione DPO sulla cifratura applicativa oltre `Event` (punto sopra).
- Aprire issue di codice solo per le voci «da fare» che la gara richiede davvero.
- Mantenere verde il gate `composer audit` rimisurato il 2026-12-17 su `dev` attuale (**2 righe di avviso (1 advisoryId unici) su 1 pacchetti** (audit exit 0), #68, valinor a 2.8.1 nel lock, solo tcpdf eccepite fino al 2027-03-16): nessuna frase in offerta puo' dire che le dipendenze sono pulite finche' resta tcpdf eccepite.


---

## Fonte: `docs/wiki/AGENTS.md`

---
title: "Agenti: wiki Gdpr"
type: reference
created: 2026-09-26
updated: 2026-12-16
---

# AGENTS.md — wiki Gdpr

Fonte canonica: [istruzioni per le wiki di moduli e temi](../../../Xot/docs/wiki/AGENTS.md). Indice di questa wiki: [index.md](domain-01.md).


---

## Fonte: `docs/wiki/README.md`

---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
module: theme
topic: README
canonical: ../../../../Themes/docs/shared-components/README-Modules.md
---

See canonical documentation: ../../../../Themes/docs/shared-components/README-Modules.md


---

## Fonte: `docs/wiki/_templates/concept.md`

---
title: "concept"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "concept"
issues: []
discussions: []
module: theme
topic: concept
canonical: ../../../../../Themes/docs/shared-components/concept.md
---

See canonical documentation: ../../../../../Themes/docs/shared-components/concept.md


---

## Fonte: `docs/wiki/_templates/entity.md`

---
title: "entity"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "entity"
issues: []
discussions: []
module: theme
topic: entity
canonical: ../../../../../Themes/docs/shared-components/entity-Modules.md
---

See canonical documentation: ../../../../../Themes/docs/shared-components/entity-Modules.md


---

## Fonte: `docs/wiki/_templates/source.md`

---
title: "source"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "source"
issues: []
discussions: []
module: theme
topic: source
canonical: ../../../../../Themes/docs/shared-components/source.md
---

See canonical documentation: ../../../../../Themes/docs/shared-components/source.md


---

## Fonte: `docs/wiki/concepts/composer-root-minimal-nwidart.md`

---
title: "Composer root minimale — modulo Gdpr"
type: concept
tags: [composer, gdpr, nwidart, merge-plugin]
created: 2026-06-29
updated: 2026-06-29
qmd: "Gdpr composer dependencies root minimal nwidart merge-plugin"
issues:
  - "https://github.com/laraxot/base_predict_fila5/issues/214"
discussions:
  - "https://github.com/laraxot/base_predict_fila5/discussions/215"
related:
  - ../../../Xot/docs/wiki/concepts/composer-root-skeleton-modular.md
  - ../../../../../../docs/wiki/concepts/composer-root-minimal-nwidart.md
  - ../../composer.json
---

# Gdpr e composer root minimale

## Regola

Dipendenze del dominio **Gdpr** in `Modules/Gdpr/composer.json`. Il root `laravel/composer.json` resta skeleton come [base_fixcity_fila5](https://github.com/laraxot/base_fixcity_fila5/blob/dev/laravel/composer.json).




## Merge root — solo moduli

`laravel/composer.json` → merge **solo** `Modules/*/composer.json`. **Vietato** `Themes/*/composer.json` (nwidart owner = modulo; tema = vestito Blade/assets).

Perché: [composer-merge-plugin-modules-only](../../../Xot/docs/wiki/concepts/composer-merge-plugin-modules-only.md).

## Riferimento

[Composer root minimale nwidart](../../../../../../docs/wiki/concepts/composer-root-minimal-nwidart.md)


---

## Fonte: `docs/wiki/concepts/index.md`

---
qmd: "Index"
issues: []
discussions: []
title: "Index"
type: index
tags: [concepts, Gdpr]
created: 2026-05-11
updated: 2026-05-11
---

# concepts Index — Gdpr

Concetti specifici del modulo Gdpr. Carica on-demand via `qmd search` o consulta il [trigger map root](/docs/wiki/rules/00-TRIGGER_MAP.md).


---

## Fonte: `docs/wiki/concepts/method-name-homonyms.md`

---
tags: [documentation]
created: 2026-09-26
qmd: "method name homonyms"
issues: []
discussions: []
title: "censimento omonimi metodi — modulo Gdpr"
type: analysis
module: Gdpr
updated: 2026-06-15
related:
  - ../../../../../../docs/wiki/method-name-homonym-census.md
  - ../../../../../../bashscripts/docs/method-homonym-census.json
---

# Censimento omonimi metodi — Gdpr

> **25** nomi metodo omonimi coinvolgono questo modulo (su 689 totali progetto).

## Riepilogo categoria (solo Gdpr)

| Categoria | Metodi |
|-----------|--------|
| `A_filament_framework` | 17 |
| `E_scheda_stack` | 2 |
| `G_module_local` | 1 |
| `H_cross_module_homonym` | 5 |

## Dettaglio

### `A_filament_framework` (17 metodi)

Hook Filament/Laravel ripetuti — **non** debito. Elenco omesso.

### `E_scheda_stack`

#### `before` — 14 classi

- `Gdpr` · `GdprBasePolicy` · `Modules/Gdpr/app/Models/Policies/GdprBasePolicy.php`

#### `getView` — 11 classi

- `Gdpr` · `GdprConsentForm` · `Modules/Gdpr/app/Filament/Widgets/Auth/GdprConsentForm.php`
- `Gdpr` · `RegisterWidget` · `Modules/Gdpr/app/Filament/Widgets/Auth/RegisterWidget.php`

### `G_module_local`

#### `logRegistrationAttempt` — 2 classi

- `Gdpr` · `GdprConsentForm` · `Modules/Gdpr/app/Filament/Widgets/Auth/GdprConsentForm.php`
- `Gdpr` · `RegisterWidget` · `Modules/Gdpr/app/Filament/Widgets/Auth/RegisterWidget.php`

### `H_cross_module_homonym`

#### `canView` — 6 classi

- `Gdpr` · `GdprConsentForm` · `Modules/Gdpr/app/Filament/Widgets/Auth/GdprConsentForm.php`
- `Gdpr` · `RegisterWidget` · `Modules/Gdpr/app/Filament/Widgets/Auth/RegisterWidget.php`

#### `panel` — 4 classi

- `Gdpr` · `AdminPanelProvider` · `Modules/Gdpr/app/Providers/Filament/AdminPanelProvider.php`

#### `submit` — 4 classi

- `Gdpr` · `GdprConsentForm` · `Modules/Gdpr/app/Filament/Widgets/Auth/GdprConsentForm.php`
- `Gdpr` · `RegisterWidget` · `Modules/Gdpr/app/Filament/Widgets/Auth/RegisterWidget.php`

#### `configureEmailVerification` — 2 classi

- `Gdpr` · `EventServiceProvider` · `Modules/Gdpr/app/Providers/EventServiceProvider.php`

#### `registerMyMiddleware` — 2 classi

- `Gdpr` · `GdprServiceProvider` · `Modules/Gdpr/app/Providers/GdprServiceProvider.php`




## Rigenerazione

```bash
python3 bashscripts/tools/census-method-homonyms.py
```


---

## Fonte: `docs/wiki/concepts/no-app-support-queueable-actions.md`

---
title: "no app/Support — Gdpr (mai presente)"
type: concept
tags: [gdpr, actions, queueable-action, support]
created: 2026-07-12
updated: 2026-07-12
qmd: "Gdpr module no app Support never had Support Actions only"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/372"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ../../../../docs/wiki/concepts/no-app-support-monorepo-migration.md
---

# Gdpr — nessun `app/Support/`

Il modulo Gdpr **non ha mai** avuto cartella `app/Support/`. Business logic GDPR (consensi, export, purge) vive già in `app/Actions/`.

Regola standing: non introdurre `Support/` — seguire [no-app-support-monorepo-migration](../../../../docs/wiki/concepts/no-app-support-monorepo-migration.md).


---

## Fonte: `docs/wiki/concepts/no-services-no-support-queueable-actions.md`

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "no services no support queueable actions"
issues: []
discussions: []
title: No Services/No Support — QueueableAction
---

# Regola

`app/Services/` e `app/Support/` non esistono in questo modulo (verificato 2026-07-20). Ogni logica di dominio vive in `app/Actions/{Contesto}/FooAction.php`, con `use Spatie\QueueableAction\QueueableAction;` e unico metodo pubblico `execute()`, chiamata via `app(FooAction::class)->execute(...)`.

## Struttura reale

Sottocartelle per contesto: `Actions/Registration/`, `Actions/Validation/`, `Actions/Consent/`.

## Perché

Coerenza con la policy Laraxot: nessun layer Service, azioni a singola responsabilità, chiamabili via `app()->execute()`.


---

## Fonte: `docs/wiki/concepts/organizzativa-money.md`

---
title: "organizzativa money"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "organizzativa money"
issues: []
discussions: []
---

## Organizzativa Money

### URL
`/performance/admin/performance-fondos/{id}/organizzativa-money`

### Scopo
Pagina che esegue il calcolo e la ripartizione della quota organizzativa
("Organizzativa Money") per un fondo performance, anno 2024 (tipo 'dip').

### Pipeline di calcolo (getViewData)
1. UpdateAssenzeAction — aggiorna assenze del personale
2. UpdateQuotaTeoricaAction — calcola quota teorica
3. UpdateBudgetAssegnatoAction — calcola budget assegnato
4. UpdateQuotaEffettivaAction — calcola quota effettiva
5. UpdateRestiAction — calcola i resti
6. UpdateTotValutatoreIdAction — aggiorna totali per valutatore
7. UpdateRestiPondByValutatoreIdAction — resti ponderati per valutatore
8. UpdateImportoTotaleByValutatoreIdAction — importo totale per valutatore
9. CheckSumAction — verifica somme

### Route
Registrata in PerformanceFondoResource::getPages():
- Path: '/{record}/organizzativa-money'
- Page: OrganizzativaMoney (XotBasePage)
- View: 'performance::performance_fondo.pages.organizzativa_money'

### Trigger
Action `OrganizzativaSpreadMoneyAction` nella tabella PerformanceFondo,
collegamento via `PerformanceFondoResource::getUrl('organizzativa-money', ...)`.

### Files chiave
- Pages: Modules/Performance/app/Filament/Resources/PerformanceFondoResource/Pages/OrganizzativaMoney.php
- Action: Modules/Performance/app/Filament/Actions/Table/OrganizzativaSpreadMoneyAction.php
- Resource: Modules/Performance/app/Filament/Resources/PerformanceFondoResource.php



---

## Fonte: `docs/wiki/concepts/second-brain-local-discipline.md`

---
title: "Second Brain Local Discipline (stub Gdpr)"
type: concept
module: Gdpr
tags: [second-brain, stub, hackernoon, harness]
created: 2026-06-05
updated: 2026-06-05
qmd: "gdpr second brain stub canonical xot harness hackernoon llm-wiki"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/272"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ../../../../Xot/docs/wiki/concepts/second-brain-local-discipline.md
  - ../../../../docs/wiki/concepts/ai-harness-module-discipline.md
  - ../../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md
  - ../../../../../../bashscripts/tools/prompts/llm-wiki.txt
---

# Contratto wiki locale — stub Gdpr

| Risorsa | Link |
|---------|------|
| **Canon** | [Xot second-brain-local-discipline.md](../../../../Xot/docs/wiki/concepts/second-brain-local-discipline.md) |
| **Harness moduli** | [ai-harness-module-discipline.md](../../../../docs/wiki/concepts/ai-harness-module-discipline.md) |
| **Tips 001–022** | [hackernoon map](../../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md) |
| **Prompt router** | [llm-wiki.txt](../../../../../../bashscripts/tools/prompts/llm-wiki.txt) |

Solo decisioni specifiche di **Gdpr** in `docs/wiki/`; contratto generico in Xot.


---

## Fonte: `docs/wiki/index.md`

---
title: "Gdpr Module Wiki Index"
type: index
module: Gdpr
tags: [gdpr, wiki, index, privacy]
created: 2026-04-15
updated: 2026-06-05
qmd: "gdpr module wiki index privacy second brain"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/272"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md
  - ../../../../docs/wiki/bmad/architecture.md
  - ../../../../docs/wiki/rules/wiki-markdown-frontmatter-mandatory.md
  - ../../docs/wiki/concepts/ai-harness-module-discipline.md
---

# Gdpr Module LLM Wiki

## AI / second brain

- [hackernoon-ai-coding-tips-fixcity-map](../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md)
- [bmad/architecture](../../../../docs/wiki/bmad/architecture.md)
- [frontmatter + GitHub](../../../../docs/wiki/rules/wiki-markdown-frontmatter-mandatory.md)
- [ai-harness-module-discipline](../../docs/wiki/concepts/ai-harness-module-discipline.md)
- [second-brain-local-discipline](domain-01.md) → canon Xot


Indice operativo del wiki Gdpr.

## Struttura canonica (sacred)

- [concepts/](./concepts/): Pattern architetturali e metodologie GDPR.
- [entities/](./entities/): Modelli e componenti chiave.
- [sources/](./sources/): Dati di ricerca e link esterni.
- [comparisons/](./comparisons/): Implementazioni alternative.
- [decisions/](./decisions/): ADL (Architectural Decision Log).
- [troubleshooting/](./troubleshooting/): Problemi noti e soluzioni.
- [_archive/](./_archive/): Documentazione legacy.
- [_templates/](./_templates/): Template standard.

## Regole collegate

- [forbidden-folders-rule](../../../../docs/wiki/concepts/forbidden-folders.md): Vincoli strutturali strict.
- [llm-wiki-standard](../../../../docs/project/karpathy-llm-wiki-adoption.md): Mapping repository e ciclo di vita conoscenza.
- [laravel-security-audit](../../../../docs/wiki/concepts/laravel-security-audit.md): Audit sicurezza Laravel.

## Scopo Gdpr Module

Gestione conformità GDPR, privacy policy, consensi utente e cookie.

## Compiled Pages

| Pagina | Tipo | Argomento | Data |
|--------|------|-----------|------|
| [.gitkeep](./concepts/.gitkeep) | Concept | - | 2026-04-21 |

## Best Practices

- Usare Actions per privacy logic (vedi [actions-over-services-governance](../../../../docs/wiki/concepts/actions-over-services-governance.md))
- Implementare `casts()` method non `$casts` property (vedi [model-casts-phpstan](../../../../docs/wiki/concepts/model-casts-phpstan.md))
- Usare Enums per stati consenso (vedi [laravel-enums](../../../../docs/wiki/concepts/laravel-enums.md))

## Bad Practices

- NON creare Service classes - usare Actions (vedi [actions-over-services-governance](../../../../docs/wiki/concepts/actions-over-services-governance.md))
- NON usare `dehydrated(false)` nei trait - blocca salvataggio (vedi Geo CoordinatePicker fix)
- NON hardcodare privacy text - usare translation files (vedi [laravel-localization](../../../Lang/docs/laravel-localization-2.md))

## False Friends

- `dehydrated(false)` sembra mantenere il campo nei dati ma blocca il salvataggio (vedi [coordinate-picker-filament5-save-pattern](../../Geo/docs/wiki/concepts/coordinate-picker-filament5-save-pattern.md))
- `live()` in Filament non rende il campo sempre live - serve `$applyStateBindingModifiers()` (vedi [coordinate-picker-state-binding-rule](../../Geo/docs/wiki/concepts/coordinate-picker-state-binding-rule.md))

## Troubleshooting

| Pagina | Tipo | Argomento |
|--------|------|-----------|
| [.gitkeep](./concepts/.gitkeep) | Concept | Template iniziale |

Aggiornato: 2026-04-28

## Raccolte tematiche

- [Architettura](domain-01.md) · 11 fonti
- [Conoscenza](domain-01.md) · 21 fonti
- [Diagnostica](domain-01.md) · 5 fonti
- [Funzionalita](domain-03.md) · 25 fonti
- [Funzionalita parte a](domain-02.md) · 37 fonti
- [Funzionalita parte b](domain-02.md) · 41 fonti
- [Funzionalita parte c](domain-03.md) · 17 fonti
- [Interfaccia](domain-04.md) · 18 fonti
- [Interfaccia parte a](domain-04.md) · 7 fonti
- [Sicurezza](domain-04.md) · 10 fonti
- [Storie e requisiti](domain-05.md) · 33 fonti
- [Strumenti](domain-05.md) · 10 fonti
- [Verifiche](domain-05.md) · 16 fonti
- [Verifiche parte a](domain-05.md) · 16 fonti


---

## Fonte: `docs/wiki/log.md`

---
title: "log"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "log"
issues: []
discussions: []
---

## [2026-06-05] docs | HackerNoon harness — tips 001-022 in wiki locale

- Stub/checklist: second-brain → canon Xot, ai-harness, [hackernoon map](../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md), [llm-wiki.txt](../../../../../bashscripts/tools/prompts/llm-wiki.txt)
- GitHub: [#272](https://github.com/laraxot/base_fixcity_fila5/issues/272) / [D#273](https://github.com/laraxot/base_fixcity_fila5/discussions/273)

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "log"
issues: []
discussions: []
title: "Gdpr Wiki Activity Log"
module: "Gdpr"
---

# Gdpr - Wiki Activity Log

## [2026-05-11] Wiki Structure Created

- Created wiki structure: rules/, skills/, commands/, memories/, concepts/
- Created index.md for each section
- Created module index.md
- Ready for on-demand loading via QMD



---

## Fonte: `docs/wiki/memories/index.md`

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

# Gdpr Module - memories Index

## Purpose
Index for Gdpr module memories.

## On-Demand Loading

```bash
qmd search "Gdpr memories" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
*Updated: 2026-05-11*


---

## Fonte: `docs/wiki/overview.md`

---
tags: [documentation]
qmd: "overview"
issues: []
discussions: []
title: "Wiki Overview"
module: "Gdpr"
type: overview
created: "2026-04-15T08:28:42Z"
updated: "2026-04-15T08:28:42Z"
---

# Gdpr Wiki Overview

> **Based on:** Andrej Karpathy's LLM Knowledge Base pattern  
> **Created:** 2026-04-15T08:28:42Z

## What This Wiki Is

This is a **self-maintaining knowledge base** for the Gdpr module. AI agents ingest raw documents, synthesize wiki pages, and keep everything organized.

## How to Use

### For Humans

1. **Drop raw documents** in `raw/articles/`, `raw/code-examples/`, etc.
2. **Tell AI:** "Ingest docs/raw/articles/{filename}"
3. **Ask questions:** "Based on the wiki, how does {feature} work?"
4. **Search:** `qmd search "your question"` (in docs/ folder)

### For AI Agents

1. **Read** `wiki/index.md` for overview
2. **Ingest** raw documents → create wiki pages with YAML frontmatter
3. **Update** `wiki/index.md` and `wiki/log.md` after each operation
4. **Link** related pages in frontmatter `related:` field
5. **Commit** after each ingest/query/lint

## Structure

```
docs/
├── wiki/           # LLM-generated knowledge
│   ├── index.md    # Content catalog
│   ├── log.md      # Activity log
│   ├── overview.md # This file
│   ├── concepts/   # Topics and themes
│   ├── entities/   # People, orgs, models
│   ├── sources/    # Raw file summaries
│   └── comparisons/# Synthesized analyses
├── raw/            # Immutable source material
│   ├── articles/
│   ├── papers/
│   ├── code-examples/
│   └── decisions/
└── schema.md       # Module-specific schema
```

## Quick Stats

- **Wiki Pages:** 0
- **Raw Sources:** 0
- **Last Ingest:** None
- **Last Query:** None
- **Last Lint:** None

---

**Status:** 🟢 Initialized, ready for ingest  
**Maintained By:** All AI agents working on Gdpr


---

## Fonte: `docs/wiki/reference/raccolta-architettura.md`

---
title: "Gdpr · Architettura"
type: reference
qmd: "Gdpr Architettura indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Gdpr · Architettura

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [On-Demand Pattern — Module Gdpr](#on-demand-pattern-f9bad3ffd7) · `ON-DEMAND-PATTERN.md`
- [actions](#actions-b8f50ab98d) · `actions.md`
- [Architectural Rules & Guidelines](#architecture-rules-0166b43811) · `architecture-rules.md`
- [architecture](#architecture-4e03c430fc) · `architecture.md`
- [data models](#data-models-597474d653) · `data-models.md`
- [migration patterns](#migration-patterns-737c68f22d) · `migration-patterns.md`
- [migrations](#migrations-e1c370534d) · `migrations.md`
- [models factory seeder analysis](#models-factory-seeder-analysis-54cbe33bc4) · `models-factory-seeder-analysis.md`
- [nestedset migration best practices](#nestedset-migration-best-practices-fa92d045a3) · `nestedset-migration-best-practices.md`
- [Queueable Actions — Gdpr Module](#queueable-actions-c2ff2aa791) · `queueable-actions.md`
- [register action refactoring](#register-action-refactoring-1884ab1362) · `register-action-refactoring.md`

<a id="on-demand-pattern-f9bad3ffd7"></a>

## On-Demand Pattern — Module Gdpr

Fonte `ON-DEMAND-PATTERN.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ON DEMAND PATTERN"
issues: []
discussions: []
title: "On-Demand Pattern — Module Gdpr"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [on-demand, pattern, wiki, qmd]
related:
  - ../../../../docs/wiki/rules/on-demand-pattern.md
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
~~~

</details>

# On-Demand Pattern — Module **Gdpr**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../../../docs/wiki/rules/on-demand-pattern.md)

## Principio

Questo Module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki** — ../../docs/wiki/
- ✅ **Caricati on-demand** — via trigger map o
- ❌ **NON pre-caricati** — mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione** — wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo** — Carico solo le regole pertinenti al task corrente
2. **Token efficient** — Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile** — Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile** — Una sola fonte di verità (wiki)

## Come Funziona

### Step-by-Step

```bash
# 1. Identifico il trigger nel task
# 2. Consulto la trigger map globale
Read ../../docs/wiki/rules/00-TRIGGER_MAP.md

# 3. Carico on-demand la risorsa
Read docs/wiki/rules/<file>.md
# OPPURE
qmd search "<topic>"

# 4. Applico la regola/skill/command/memory
```

### Local vs Global

- **Locali** → Usa  (module-specific)
- **Globali** → Usa  (project-wide)

## Struttura di Questo Modulo

```
./laravel/Modules/Gdpr/docs/
├── wiki/                    # Knowledge base locale
│   ├── rules/INDEX.md      # Indice rules modulo-specifiche
│   ├── skills/INDEX.md     # Indice skills modulo-specifiche
│   ├── commands/INDEX.md   # Indici commands
│   └── memories/INDEX.md   # Indice memories
└── ON-DEMAND-PATTERN.md     # Questo file
```

## Quick Reference

| Bisogno | Azione |
|---------|--------|
| Trigger map globale | `Read ../../docs/wiki/rules/00-TRIGGER_MAP.md` |
| Pattern on-demand | `Read ../../docs/wiki/rules/on-demand-pattern.md` |
| Ricerca locale | `qmd search "topic" -c Gdpr` |
| Wiki locale | `Read ./laravel/Modules/Gdpr/docs/wiki/index.md` |

## Regole Critiche per Module

1. **Nessun bootstrap pesante** — Non elencare rules in AGENTS.md o CLAUDE.md
2. **Carica only what you need** — Ogni task carica max 3-5 file
3. **Mantieni la wiki aggiornata** — Dopo ogni task, aggiorna ./laravel/Modules/Gdpr/docs/wiki/log.md
4. **Rispetta la trigger map** — Se esiste, usala; altrimenti usa qmd search

## Eccezioni

- **Emergency fixes**: Puoi caricare regole aggiuntive se bloccante
- **Cross-module**: Quando un task tocca più moduli, carica i rispettivi local wiki

## Riferimenti

- [Global On-Demand Pattern](../../../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](domain-01.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*


<a id="actions-b8f50ab98d"></a>

## actions

Fonte `actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "actions"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "actions"
issues: []
discussions: []
status: draft
~~~

</details>

# GDPR Actions

## Overview

The `Gdpr` module uses Spatie Queueable Actions to handle privacy-related logic, ensuring data persistence is robust and decoupled from UI components.

## Actions

### SaveGdprConsentsAction

- **Namespace**: `Modules\Gdpr\Actions`
- **Responsibility**: Maps Livewire consent properties to `Treatment` records and persists them as `Consent` entries.
- **Queueable**: Yes.

#### Usage

```php
app(SaveGdprConsentsAction::class)->execute($user, $consents);
```

#### Parameters
- `$user`: The `User` model instance.
- `$consents`: An associative array of consent flags (e.g., `['privacy_accepted' => true, ...]`).


<a id="architecture-rules-0166b43811"></a>

## Architectural Rules & Guidelines

Fonte `architecture-rules.md`

# Architectural Rules & Guidelines

This module adheres to the **Laraxot Architecture** and **Super Cow Methodology**.

For strict coding standards, Filament extension rules, and PHPStan guidelines, please refer to the central documentation in the **Xot Module**:

-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../Xot/docs/filament_extension_rules.md)
-   [Super Cow Methodology](../../xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../xot/docs/filament_extension_rules.md)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.


<a id="architecture-4e03c430fc"></a>

## architecture

Fonte `architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "architecture"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "architecture"
issues: []
discussions: []
module: theme
topic: architecture
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="data-models-597474d653"></a>

## data models

Fonte `data-models.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "data models"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "data models"
issues: []
discussions: []
module: theme
topic: data-models
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="migration-patterns-737c68f22d"></a>

## migration patterns

Fonte `migration-patterns.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "migration patterns"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "migration patterns"
issues: []
discussions: []
module: theme
topic: migration-patterns
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="migrations-e1c370534d"></a>

## migrations

Fonte `migrations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "migrations"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "migrations"
issues: []
discussions: []
status: draft
~~~

</details>

# Migrazioni Modulo GDPR

## Panoramica
Il modulo GDPR utilizza migrazioni per gestire la struttura del database necessaria per il tracciamento dei consensi, l'esportazione dei dati e altre funzionalità GDPR.

## Struttura Database

### Tabella Consensi
```php
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    public function up(): void
    {
        Schema::create('gdpr_consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('type');
            $table->boolean('value');
            $table->timestamp('expires_at');
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'type']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gdpr_consents');
    }
};
```

### Tabella Esportazioni
```php
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    public function up(): void
    {
        Schema::create('gdpr_data_exports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('format');
            $table->json('data_types');
            $table->string('status');
            $table->string('file_path')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'status']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gdpr_data_exports');
    }
};
```

### Tabella Richieste
```php
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    public function up(): void
    {
        Schema::create('gdpr_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('type');
            $table->string('status');
            $table->json('data');
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gdpr_requests');
    }
};
```

## Seeders

### ConsentSeeder
```php
namespace Modules\Gdpr\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Gdpr\Models\Consent;
use Modules\User\Models\User;

class ConsentSeeder extends Seeder
{
    public function run(): void
    {
        User::all()->each(function (User $user) {
            Consent::factory()
                ->count(2)
                ->create([
                    'user_id' => $user->id,
                ]);
        });
    }
}
```

### DataExportSeeder
```php
namespace Modules\Gdpr\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Gdpr\Models\DataExport;
use Modules\User\Models\User;

class DataExportSeeder extends Seeder
{
    public function run(): void
    {
        User::all()->each(function (User $user) {
            DataExport::factory()
                ->count(1)
                ->create([
                    'user_id' => $user->id,
                ]);
        });
    }
}
```

## Factories

### ConsentFactory
```php
namespace Modules\Gdpr\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Gdpr\Models\Consent;

class ConsentFactory extends Factory
{
    protected $model = Consent::class;

    public function definition(): array
    {
        return [
            'type' => $this->faker->randomElement(['marketing', 'analytics']),
            'value' => $this->faker->boolean,
            'expires_at' => now()->addDays(30),
            'metadata' => [
                'ip_address' => $this->faker->ipv4,
                'user_agent' => $this->faker->userAgent,
            ],
        ];
    }

    public function expired(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'expires_at' => now()->subDays(1),
            ];
        });
    }
}
```

### DataExportFactory
```php
namespace Modules\Gdpr\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Gdpr\Models\DataExport;

class DataExportFactory extends Factory
{
    protected $model = DataExport::class;

    public function definition(): array
    {
        return [
            'format' => $this->faker->randomElement(['json', 'csv', 'pdf']),
            'data_types' => ['profile', 'consents'],
            'status' => 'pending',
            'expires_at' => now()->addDays(7),
        ];
    }

    public function completed(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'completed',
                'processed_at' => now(),
                'file_path' => 'exports/data.zip',
            ];
        });
    }
}
```

## Indici e Performance

### Indici Chiave
- `user_id, type` per ricerche frequenti di consensi
- `expires_at` per pulizia automatica
- `status` per monitoraggio esportazioni
- `type, status` per filtraggio richieste

### Ottimizzazioni
- Soft deletes per mantenere storico
- JSON per dati flessibili
- Indici composti per query comuni
- Timestamps per audit trail

## Classe anonima e merge (XotBaseMigration)

Ogni file di migrazione deve dichiarare **una sola** classe anonima: `return new class extends XotBaseMigration` seguito dalla graffa di apertura del blocco. Un merge Git mal risolto può duplicare l'intera riga `return new class...` (prima con `{` e poi di nuovo senza), generando `ParseError: unexpected token "return"` e impedendo a PHPStan di analizzare `Modules`. La correzione consiste nel lasciare un solo `return` e un solo blocco `class extends XotBaseMigration { ... }`.

Per lo stato dell'analisi statica condivisa tra agenti si veda [phpstan-analysis](../../../../docs/chat/phpstan-analysis.txt) nella cartella `docs/chat` del repository.

## Collegamenti Bidirezionali

### Collegamenti ad Altri Moduli
- [Migrazioni User](../../../../User/docs/wiki/reference/raccolta-strumenti.md#migrations-e1c370534d)
- [Migrazioni Activity](../../../../Activity/docs/wiki/reference/raccolta-architettura.md#migrations-cb9d5b8565)
- [Migrazioni Xot](../../../../Xot/docs/wiki/reference/raccolta-architettura.md#migrations-e1c370534d)

### Collegamenti Interni
- [README Principale](domain-01.md)
- [Implementazione](domain-02.md#implementation-9f74c1a0c7)
- [Configurazione](domain-05.md#configuration-ab78ec9b49)
- [Testing](domain-05.md#testing-c7f6993de0)
## Collegamenti tra versioni di migrations.md
* [migrations.md](../../../../Notify/docs/wiki/reference/raccolta-architettura.md#migrations-e1c370534d)
* [migrations.md](../../../../Activity/docs/wiki/reference/raccolta-architettura.md#migrations-9e8d56dc1b)


<a id="models-factory-seeder-analysis-54cbe33bc4"></a>

## models factory seeder analysis

Fonte `models-factory-seeder-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "models factory seeder analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "models factory seeder analysis"
issues: []
discussions: []
module: theme
topic: models-factory-seeder-analysis
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="nestedset-migration-best-practices-fa92d045a3"></a>

## nestedset migration best practices

Fonte `nestedset-migration-best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "nestedset migration best practices"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "nestedset migration best practices"
issues: []
discussions: []
status: draft
~~~

</details>

# NestedSet Migration Best Practices - GDPR Module

## Overview

Questo documento descrive le best practices per implementare migrazioni con strutture ad albero (nested sets) nel modulo GDPR utilizzando il pacchetto `kalnoy/laravel-nestedset`.

## Pattern per Categorie di Trattamento

```php
<?php

use Illuminate\Database\Schema\Blueprint;
use Kalnoy\Nestedset\NestedSet;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Gdpr\Models\TreatmentCategory::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi categoria trattamento
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia categorie
            NestedSet::columns($table);

            // Campi GDPR specifici
            $table->string('legal_basis'); // consent, contract, legal_obligation, vital_interests, public_task, legitimate_interests
            $table->string('purpose')->nullable();
            $table->text('retention_policy')->nullable();
            $table->integer('retention_days')->nullable();

            // Metadati
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Pattern per Tipi di Dati Personali

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Gdpr\Models\PersonalDataType::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi tipo dato personale
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia tipi
            NestedSet::columns($table);

            // Classificazione sensibilità
            $table->string('sensitivity_level'); // low, medium, high, special
            $table->boolean('is_special_category')->default(false);

            // Regole di trattamento
            $table->json('processing_rules')->nullable();
            $table->json('storage_requirements')->nullable();
            $table->json('encryption_requirements')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Pattern per Struttura Organizzativa GDPR

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Gdpr\Models\GdprOrganizationalUnit::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi unità organizzativa
            $table->string('name');
            $table->string('type'); // controller, processor, dpo, data_protection_officer
            $table->string('contact_email');

            // NestedSet per gerarchia organizzativa GDPR
            NestedSet::columns($table);

            // Responsabilità
            $table->text('responsibilities')->nullable();
            $table->json('data_categories_processed')->nullable();
            $table->json('subprocessors')->nullable();

            // Certificazioni
            $table->string('certification')->nullable();
            $table->date('certification_expiry')->nullable();

            // Contatti
            $table->string('dpo_name')->nullable();
            $table->string('dpo_email')->nullable();

            $table->timestamps();
        });
    }
};
```

## Pattern per Policy Privacy Gerarchiche

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Gdpr\Models\PrivacyPolicy::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi policy
            $table->string('title');
            $table->string('version');
            $table->text('summary')->nullable();

            // NestedSet per gerarchia policy
            NestedSet::columns($table);

            // Contenuto
            $table->longText('content')->nullable();
            $table->json('sections')->nullable();

            // Metadati
            $table->string('language', 5)->default('it');
            $table->date('effective_date');
            $table->boolean('is_current')->default(false);

            $table->timestamps();
        });
    }
};
```

## Integrazione con AddressItemEnum per Dati di Contatto

```php
<?php

use Illuminate\Database\Schema\Blueprint;
use Modules\Geo\Enums\AddressItemEnum;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Gdpr\Models\DataSubject::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Identificazione soggetto
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->unique();

            // Dati di contatto usando AddressItemEnum::columns()
            AddressItemEnum::columns($table, withLegacy: false);

            // Dati GDPR specifici
            $table->string('tax_code')->nullable();
            $table->string('passport_number')->nullable();
            $table->date('birth_date')->nullable();

            // Preferenze privacy
            $table->json('privacy_preferences')->nullable();
            $table->json('consents')->nullable();
            $table->timestamp('consent_updated_at')->nullable();

            // Stato
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_activity_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }
};
```

## Pattern per Data Processing Activities

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Gdpr\Models\DataProcessingActivity::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi attività
            $table->string('name');
            $table->text('description')->nullable();

            // NestedSet per gerarchia attività
            NestedSet::columns($table);

            // Dettagli trattamento
            $table->string('purpose');
            $table->string('legal_basis');
            $table->text('data_subjects')->nullable();
            $table->json('data_categories')->nullable();

            // Sicurezza
            $table->json('security_measures')->nullable();
            $table->string('risk_level')->nullable();

            // Controller/Processor
            $table->unsignedBigInteger('controller_id')->nullable();
            $table->unsignedBigInteger('processor_id')->nullable();

            $table->timestamps();

            // Foreign keys
            $table->foreign('controller_id')->references('id')->on('gdpr_organizational_units');
            $table->foreign('processor_id')->references('id')->on('gdpr_organizational_units');
        });
    }
};
```

## Integrazione con Modelli GDPR

```php
<?php

namespace Modules\Gdpr\Models;

use Illuminate\Database\Eloquent\Model;
use Kalnoy\Nestedset\NodeTrait;

class TreatmentCategory extends Model
{
    use NodeTrait;

    protected $fillable = [
        'name',
        'code',
        'description',
        'legal_basis',
        'purpose',
        'retention_policy',
        'retention_days',
        'metadata',
        'is_active',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_active' => 'boolean',
        'retention_days' => 'integer',
    ];

    // Relazioni
    public function treatments()
    {
        return $this->hasMany(DataProcessingActivity::class, 'category_id');
    }

    // Scopes specifici GDPR
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByLegalBasis($query, $basis)
    {
        return $query->where('legal_basis', $basis);
    }

    // Metodi helper
    public function getAllTreatments()
    {
        return $this->descendants()->with('treatments')
            ->get()
            ->pluck('treatments')
            ->flatten();
    }

    public function getRetentionPeriodDays(): ?int
    {
        if ($this->retention_days) {
            return $this->retention_days;
        }

        return $this->ancestors()
            ->whereNotNull('retention_days')
            ->first()
            ?->retention_days;
    }
}
```

## Best Practices Specifiche per GDPR

### 1. Nomenclatura Coerente

- `TreatmentCategory`: Categorie gerarchiche di trattamenti
- `PersonalDataType`: Tipi di dati personali con sensibilità
- `GdprOrganizationalUnit`: Struttura responsabilità GDPR
- `PrivacyPolicy`: Policy gerarchiche per area

### 2. Validazioni Compliance

```php
// Validazione base giuridica
public function setLegalBasisAttribute($value)
{
    $validBases = [
        'consent',
        'contract',
        'legal_obligation',
        'vital_interests',
        'public_task',
        'legitimate_interests'
    ];

    if (!in_array($value, $validBases)) {
        throw new \Exception('Invalid legal basis');
    }

    $this->attributes['legal_basis'] = $value;
}
```

### 3. Audit Trail Automatico

```php
// Tracciamento modifiche categorie
protected static function boot()
{
    parent::boot();

    static::updated(function ($category) {
        AuditLog::create([
            'model_type' => static::class,
            'model_id' => $category->id,
            'action' => 'updated',
            'changes' => $category->getDirty(),
            'user_id' => auth()->id(),
        ]);
    });
}
```

### 4. Indici per Performance GDPR

```php
// Indici ottimizzati per query GDPR
$table->index(['parent_id', 'is_active']);
$table->index('legal_basis');
$table->index('code');
$table->index(['sensitivity_level', 'is_special_category']);
$table->index('effective_date');
```

## Pattern per Report GDPR

```php
// Query ottimizzate per report compliance
public function getComplianceReport()
{
    return $this->with(['treatments', 'ancestors'])
        ->active()
        ->get()
        ->map(function ($category) {
            return [
                'category' => $category->name,
                'treatments_count' => $category->treatments->count(),
                'legal_basis' => $category->legal_basis,
                'retention_days' => $category->getRetentionPeriodDays(),
                'risk_level' => $category->calculateRiskLevel(),
            ];
        });
}
```

## Riferimenti

- [Documentazione principale](/docs/migration/nestedset-best-practices.md)
- [GDPR Module Architecture](/docs/architecture/gdpr-module.md)
- [AddressItemEnum Integration](/docs/address-item-enum-integration.md)


<a id="queueable-actions-c2ff2aa791"></a>

## Queueable Actions — Gdpr Module

Fonte `queueable-actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "queueable actions"
issues: []
discussions: []
title: "Queueable Actions — Gdpr Module"
type: concept
created: 2026-07-12
updated: 2026-07-12
confidence: high
tags: [queueable-action, spatie, architecture, laraxot, gdpr]
related:
  - Modules/Xot/docs/queueable-actions.md
status: draft
~~~

</details>

# Queueable Actions — Gdpr Module Doctrine

> The full doctrine lives in `Modules/Xot/docs/queueable-actions.md`.
> This module follows the same rules.

## Rules

1. Every class under `app/Actions/` is a [Spatie Laravel Queueable Action](https://github.com/spatie/laravel-queueable-action).
2. The only public entry point is `execute()`.
3. No repository pattern — no `*Repository` classes, no repository injection.
4. No inline `new ...Action` or `new ...Repository` in constructor default parameters.
5. Retire files by renaming with `.old` suffix; do not `rm` and do not create `archive/` directories.
6. YAGNI: reuse existing code, prefer stdlib/native Laravel, keep it minimal.

## Example

```php
<?php

declare(strict_types=1);

namespace Modules\Gdpr\Actions;

use Spatie\QueueableAction\QueueableAction;

class DoSomethingAction
{
    use QueueableAction;

    public function execute(): void
    {
        // business logic
    }
}
```

## Calling Convention

```php
app(DoSomethingAction::class)->execute();
```

## Verification

After every change:

```bash
cd laravel
php -d memory_limit=2048M vendor/bin/phpstan analyse Modules/Gdpr --no-progress
vendor/bin/pint Modules/Gdpr/app/Actions
```


<a id="register-action-refactoring-1884ab1362"></a>

## register action refactoring

Fonte `register-action-refactoring.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register action refactoring"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register action refactoring"
issues: []
discussions: []
status: draft
~~~

</details>

# Architectural Refactoring: Implementing Spatie Queueable Actions

This document outlines the strategy and implementation plan for refactoring various methods into Spatie Queueable Actions across the application, with an initial focus on the `Gdpr` module, particularly the `RegisterWidget`. This refactoring adheres to the Laraxot principle of preferring Queueable Actions over traditional service classes or complex methods within Livewire components or controllers.

## Objective

The primary objective is to enhance code organization, improve testability, promote single responsibility, and enable asynchronous execution (queueing) for long-running or non-critical operations. By converting specific methods into dedicated Queueable Actions, we align with modern Laravel best practices and the Laraxot methodology.

## What are Spatie Queueable Actions?

Spatie's `laravel-queueable-action` package allows defining simple PHP classes that encapsulate a single, discrete action. These actions can be executed synchronously or asynchronously (via Laravel's queue system), making them ideal for tasks that might take time or should not block the user interface.

## Strategy for Conversion

1.  **Identify Candidate Methods:** Review existing methods within Livewire components, controllers, and other service-like classes that perform specific, independent tasks. Methods involving database writes, API calls, email sending, or complex calculations are prime candidates.
2.  **Create Action Class:** For each identified method, create a new PHP class within the appropriate module's `app/Actions` directory (e.g., `Modules/{ModuleName}/app/Actions/{Category}/{ActionName}Action.php`).
3.  **Implement `execute()` Method:** Move the logic of the original method into a public `execute()` method within the new Action class.
4.  **Add `QueueableAction` Trait:** Include `use Spatie\QueueableAction\QueueableAction;` in the Action class.
5.  **Inject Dependencies:** If the Action requires dependencies (e.g., other services, repositories), inject them via the constructor.
6.  **Replace Original Call:** In the original location, replace the method call with an instantiation and execution of the new Action (e.g., `app(MyAction::class)->execute($data)`).
7.  **Consider Queueing:** Determine if the action should be queued (`->onQueue()`, `->onConnection()`) or dispatched immediately (`->dispatchSync()`). For the `RegisterWidget`, initial actions will be dispatched synchronously for immediate feedback, but the architecture allows for easy future queuing.

## Initial Focus: `Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget.php`

The following methods within `RegisterWidget.php` have been converted into dedicated Queueable Actions:

*   **`validateGDPRConsent()` -> `Modules\Gdpr\Actions\Validation\ValidateGdprConsentAction`**
*   **`validateUserData()` -> `Modules\Gdpr\Actions\Validation\ValidateUserDataAction`**
*   **`collectGdprConsents()` -> `Modules\Gdpr\Actions\Consent\CollectGdprConsentsAction`**
*   **`handleSuccessfulRegistration()` -> `Modules\Gdpr\Actions\Registration\HandleSuccessfulRegistrationAction`**
*   **`handleRegistrationError()` -> `Modules\Gdpr\Actions\Registration\HandleRegistrationErrorAction`**

*Note: `CreateUserAction` and `LogRegistrationAction` (for `logRegistrationAttempt()`) were already implemented as actions.*

## Documentation Updates

*   This `register-action-refactoring.md` document serves as the primary reference for this refactoring initiative.
*   Other module/theme `docs` might be updated if relevant actions are created within them.

## Verification

After implementation, ensure that:
*   The registration process continues to function correctly without regressions.
*   All tests pass.
*   Static analysis tools (PHPStan, PHPMD, PHP Insights) report zero errors.

## Next Steps

The `RegisterWidget.php` within the `Gdpr` module has been fully refactored to utilize Queueable Actions. Further refactoring efforts will extend to other modules and themes as identified.


---

## Fonte: `docs/wiki/reference/raccolta-conoscenza.md`

---
title: "Gdpr · Conoscenza"
type: reference
qmd: "Gdpr Conoscenza indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Gdpr · Conoscenza

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [best practices](#best-practices-85c42c903f) · `best-practices.md`
- [confidence guidelines](#confidence-guidelines-610b14ddfd) · `confidence-guidelines.md`
- [confidence guidelines](#confidence-guidelines-84640a1bd6) · `confidence_guidelines.md`
- [Decision Log — Gdpr](#decision-log-bb8b5a454e) · `decision-log.md`
- [folio volt best practices](#folio-volt-best-practices-c484da2994) · `folio-volt-best-practices.md`
- [guida migrazione step by step](#guida-migrazione-step-by-step-43b16640f8) · `guida-migrazione-step-by-step.md`
- [GDPR Consent Implementation Guide](#implementation-guide-d3b399bbac) · `implementation-guide.md`
- [implementation guide](#implementation-guide-a613c39493) · `implementation_guide.md`
- [multi language translation guidelines](#multi-language-translation-guidelines-94e5759b4a) · `multi-language-translation-guidelines.md`
- [GDPR Module Philosophy](#philosophy-religion-cbc0b11f52) · `philosophy-religion.md`
- [philosophy](#philosophy-7b0270b522) · `philosophy.md`
- [concept](#concept-edb7cbf03a) · `wiki/_templates/concept.md`
- [entity](#entity-922e32c903) · `wiki/_templates/entity.md`
- [source](#source-5f481e8442) · `wiki/_templates/source.md`
- [index](#index-a9e785de64) · `wiki/commands/index.md`
- [context overflow prevention](#context-overflow-prevention-4338d12e44) · `wiki/concepts/context-overflow-prevention.md`
- [Index](#index-8b9cfb3d76) · `wiki/concepts/index.md`
- [index](#index-ea9abe25cb) · `wiki/memories/index.md`
- [index](#index-fb08723a83) · `wiki/rules/index.md`
- [index](#index-2816e1273d) · `wiki/skills/index.md`
- [Topic algolia-docsearch](#algolia-docsearch-2e10ad9a78) · `wiki/topics/algolia-docsearch.md`

<a id="best-practices-85c42c903f"></a>

## best practices

Fonte `best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "best practices"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "best practices"
issues: []
discussions: []
status: draft
~~~

</details>

# GDPR Best Practices

## Table of Contents
1. [Consent Management](#consent-management)
2. [Data Protection](#data-protection)
3. [Implementation Guidelines](#implementation-guidelines)
4. [Documentation Standards](#documentation-standards)
5. [Testing Strategy](#testing-strategy)

## Consent Management

### 1. Explicit Consent
- Always obtain explicit user consent before collecting personal data
- Implement granular consent options
- Store consent with timestamp and version
- Allow easy withdrawal of consent

### 2. User Rights
- Implement the right to be forgotten
- Provide data portability
- Allow access to collected data
- Enable data rectification

## Data Protection

### 1. Storage
```php
// Store sensitive data with encryption
$user->consents()->create([
    'type' => 'marketing',
    'data' => encrypt($consentData),
]);
```

### 2. Data Minimization
- Only collect necessary data
- Implement data retention policies
- Regularly audit stored data

## Implementation Guidelines

### 1. Middleware
```php
// Web routes with GDPR consent check
Route::middleware(['web', 'gdpr.consent'])->group(function () {
    // Protected routes
});
```

### 2. Form Requests
```php
public function rules()
{
    return [
        'consent' => ['required', 'accepted'],
        // Other validation rules
    ];
}
```

## Documentation Standards

### 1. Data Flow
- Document all data collection points
- Map data flows
- Document third-party data sharing

### 2. Consent Records
- Version control for policies
- Document consent purposes
- Maintain audit trails

## Testing Strategy

### 1. Unit Tests
- Test consent acceptance
- Verify data access controls
- Test consent withdrawal

### 2. Feature Tests
```php
public function test_user_can_withdraw_consent()
{
    $user = User::factory()->create();
    $consent = $user->consents()->create([/* ... */]);

    $this->actingAs($user)
         ->delete(route('gdpr.consent.destroy', $consent))
         ->assertStatus(204);

    $this->assertDatabaseMissing('consents', ['id' => $consent->id]);
}
```

## Compliance Monitoring
- Regular privacy impact assessments
- Document compliance measures
- Maintain records of processing activities

## Incident Response
- Implement data breach notification
- Document incident response procedures
- Regular staff training

## Continuous Improvement
- Regular policy reviews
- Stay updated with regulations
- Solicit user feedback


<a id="confidence-guidelines-610b14ddfd"></a>

## confidence guidelines

Fonte `confidence-guidelines.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "confidence guidelines"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "confidence guidelines"
issues: []
discussions: []
status: draft
~~~

</details>

# Massimizzare il livello di confidenza

1. **Test automatizzati**: copertura >90%, includi test unitari, integrazione, e fine‑to‑end.
2. **CI/CD**: esegui tutti i test su ogni commit, blocca merge se falliscono.
3. **Analisi statica**: PHPStan, Psalm e Laravel Pint al livello massimo.
4. **Revisione del codice**: code‑review obbligatoria con checklist di qualità.
5. **Monitoraggio in produzione**: New Relic / Sentry per errori e performance.
6. **Documentazione**: mantieni aggiornati doc e changelog.
7. **Rollback rapido**: feature flags e versioni per tornare indietro.


<a id="confidence-guidelines-84640a1bd6"></a>

## confidence guidelines

Fonte `confidence_guidelines.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "confidence guidelines"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "confidence guidelines"
issues: []
discussions: []
status: superseded
superseded_by: confidence-guidelines.md
~~~

</details>

# Massimizzare il livello di confidenza

1. **Test automatizzati**: copertura >90%, includi test unitari, integrazione, e fine‑to‑end.
2. **CI/CD**: esegui tutti i test su ogni commit, blocca merge se falliscono.
3. **Analisi statica**: PHPStan, Psalm e Laravel Pint al livello massimo.
4. **Revisione del codice**: code‑review obbligatoria con checklist di qualità.
5. **Monitoraggio in produzione**: New Relic / Sentry per errori e performance.
6. **Documentazione**: mantieni aggiornati doc e changelog.
7. **Rollback rapido**: feature flags e versioni per tornare indietro.


<a id="decision-log-bb8b5a454e"></a>

## Decision Log — Gdpr

Fonte `decision-log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: decision-log
title: "Decision Log — Gdpr"
links: {github_issue: "#XXX", discussion: "#XXX"}
status: draft
updated: 2026-10-08
tags: [docs, gdpr]
qmd: "decision log   gdpr gdpr"
~~~

</details>

# Decision Log — Gdpr

## Decisions

### 2026-10-08: Riallineamento dell'intero modulo all'ultimo commit buono `27eb453`
- **Choose**: Confronto a tre vie dell'intero modulo (app, config, routes, resources, lang, database, tests) con `27eb453` (07/10 06:36), l'ultimo commit prima degli eventi del 07/10 (copia vecchia fusa e re-import).
- **Over**: Tenere le versioni portate dagli eventi, o il commit `949342f` di Marco dell'08/10 sui 2 test che tocca.
- **Because**: Ogni contenuto sovrascritto e' stato verificato come gia' esistente prima del 07/10 (139 su 139).
  - 139 toccati solo dagli eventi: contenuto da `27eb453`.
  - 2 toccati da `949342f` (`GdprBusinessLogicTest`, `RegisterWidgetTest`): contenuto da `27eb453`. Il commit era solo la rimozione meccanica di variabili "inutilizzate" fatta sulla copia vecchia, con istruzioni unite sulla stessa riga e un'asserzione sul consenso ai termini tolta.
- **Verifica**: `php -l` pulito; PHPStan su `Modules/Gdpr` senza errori. Pest prima/dopo a blocchi con lo stesso `vendor/`, confronto JUnit: 0 peggiorati, 68 migliorati (prima quasi tutti i test Gdpr fallivano).

## Open Questions


<a id="folio-volt-best-practices-c484da2994"></a>

## folio volt best practices

Fonte `folio-volt-best-practices.md`

2025-11-29
---
module: theme
topic: folio-volt-best-practices
canonical: ../../../Themes/docs/shared-components/folio-volt-best-practices.md
---

See canonical documentation: ../../../Themes/docs/shared-components/folio-volt-best-practices.md


<a id="guida-migrazione-step-by-step-43b16640f8"></a>

## guida migrazione step by step

Fonte `guida-migrazione-step-by-step.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "guida migrazione step by step"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "guida migrazione step by step"
issues: []
discussions: []
module: theme
topic: guida-migrazione-step-by-step
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="implementation-guide-d3b399bbac"></a>

## GDPR Consent Implementation Guide

Fonte `implementation-guide.md`

# GDPR Consent Implementation Guide

## Overview
This guide outlines the implementation of GDPR consent management in the application, following the project's architectural patterns and requirements.

## Prerequisites

- Laravel 10.x
- PHP 8.2+
- MySQL 8.0+ or PostgreSQL 13+

## Installation

### 1. Install the Package

```bash
composer require maize-tech/laravel-legal-consent
```

### 2. Publish Assets

```bash
php artisan vendor:publish --provider="Maize\LegalConsent\LegalConsentServiceProvider" --tag="migrations"
php artisan vendor:publish --provider="Maize\LegalConsent\LegalConsentServiceProvider" --tag="config"
php artisan vendor:publish --provider="Maize\LegalConsent\LegalConsentServiceProvider" --tag="views"
```

### 3. Run Migrations

```bash
php artisan migrate
```

## Configuration

### 1. Update `config/legal-consent.php`

```php
return [
    'models' => [
        'user' => \Modules\User\Models\User::class,
    ],
    'tables' => [
        'users' => 'users',
    ],
];
```

### 2. Update User Model

```php
use Maize\LegalConsent\CanConsent;

class User extends Authenticatable
{
    use CanConsent;
    // ...
}
```

## Usage

### 1. Middleware

Add the middleware to web routes:

```php
Route::middleware(['web', 'legal.consent'])->group(function () {
    // Protected routes
});
```

### 2. Blade Components

Use the provided Blade components:

```blade
<x-legal-consent-banner />
```

## Customization

### 1. Translations

Publish and modify language files:

```bash
php artisan vendor:publish --tag=lang --force
```

### 2. Views

Customize views in `resources/views/vendor/legal-consent/`

## Testing

Run the test suite:

```bash
composer test
```

## Documentation

For more details, refer to the [official documentation](https://github.com/maize-tech/laravel-legal-consent).
---
module: theme
topic: implementation-guide
canonical: ../../../Themes/docs/shared-components/implementation-guide-1.md
---

See canonical documentation: ../../../Themes/docs/shared-components/implementation-guide-1.md


<a id="implementation-guide-a613c39493"></a>

## implementation guide

Fonte `implementation_guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "implementation guide"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "implementation guide"
issues: []
discussions: []
module: theme
topic: implementation_guide
canonical: ../../../Themes/docs/shared-components/implementation-guide-gdpr-consent.md
status: superseded
superseded_by: implementation.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/implementation-guide-gdpr-consent.md


<a id="multi-language-translation-guidelines-94e5759b4a"></a>

## multi language translation guidelines

Fonte `multi-language-translation-guidelines.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "multi language translation guidelines"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "multi language translation guidelines"
issues: []
discussions: []
status: draft
~~~

</details>

# Multi-Language Translation Guidelines for Laravel Pizza

## Overview
Complete guide for implementing and maintaining multi-language translations in the Laravel Pizza project following Laraxot patterns.

## Philosophy
- **No Hardcoded Strings:** All text must use translation keys
- **Consistent Structure:** Follow Laraxot translation key patterns
- **6 Languages:** Italian (it), English (en), German (de), French (fr), Spanish (es), Russian (ru)
- **Target Language Content:** Translation files must contain content in the target language, NOT English

## Translation Key Pattern

### Standard Format
```
{module}::{widget}.fields.{field}.{type}
```

### Examples
```php
// Register Widget
gdpr::register.fields.email.label
gdpr::register.fields.email.placeholder
gdpr::register.fields.email.helper_text

// Benefits Section
gdpr::register.benefits.community.title
gdpr::register.benefits.community.description

// Clickbait Marketing
gdpr::register.clickbait.active_developers
gdpr::register.clickbait.free_access

// SEO Keywords
gdpr::register.seo.laravel_meetup
gdpr::register.seo.laravel_community
```

## File Structure

### Translation Files Location
```
Modules/{ModuleName}/lang/{locale}/{widget}.php
```

### Example
```
Modules/Gdpr/
├── lang/
│   ├── it/
│   │   ├── register.php
│   │   ├── login.php
│   │   └── consent.php
│   ├── en/
│   │   ├── register.php
│   │   ├── login.php
│   │   └── consent.php
│   └── de/
│       ├── register.php
│       ├── login.php
│       └── consent.php
```

## Best Practices

### 1. Group Related Translations
```php
// ✅ CORRECT - Structured
return [
    'register' => [
        'title' => '...',
        'subtitle' => '...',
        'fields' => [
            'email' => [
                'label' => '...',
                'placeholder' => '...',
                'helper_text' => '...',
            ],
        ],
    ],
];

// ❌ WRONG - Flat structure
return [
    'register_title' => '...',
    'register_subtitle' => '...',
    'email_label' => '...',
];
```

### 2. Use Descriptive Keys
```php
// ✅ CORRECT
gdpr::register.clickbait.free_access
gdpr::register.benefits.community.title

// ❌ WRONG
gdpr::register.btn1
gdpr::register.text1
```

### 3. Support HTML in Translations
```php
// With placeholders
'terms_checkbox_html' => 'Accetto i <a href=":terms_url" class="...">Termini</a>',

// Usage in Blade
{{ __('gdpr::register.terms_checkbox_html', ['terms_url' => route('terms')]) }}
```

### 4. Keep Consistent Across All Languages
```php
// Italian
'clickbait' => [
    'active_developers' => 'Sviluppatori Attivi',
    'free_access' => 'Accesso GRATUITO immediato',
    // ...
],

// English
'clickbait' => [
    'active_developers' => 'Active Developers',
    'free_access' => 'FREE access immediately',
    // ...
],

// German
'clickbait' => [
    'active_developers' => 'Aktive Entwickler',
    'free_access' => 'KOSTENLOSER Zugriff sofort',
    // ...
],
```

## Supported Languages

### 1. Italian (it) - Primary Language
- Used for development and reference
- Primary content language
- Cultural: Pizza, community, informal but professional

### 2. English (en) - Secondary Language
- International standard
- Used for technical documentation
- Cultural: Professional, direct, action-oriented

### 3. German (de)
- Target audience: DACH region (Germany, Austria, Switzerland)
- Cultural: Formal, precise, structured
- Notes: Use "Sie" form for formal address

### 4. French (fr)
- Target audience: France, Belgium, Switzerland
- Cultural: Elegant, sophisticated
- Notes: Accents are critical (é, è, à, ê)

### 5. Spanish (es)
- Target audience: Spain, Latin America
- Cultural: Warm, inviting, passionate
- Notes: Use neutral Spanish for broad appeal

### 6. Russian (ru)
- Target audience: Russia, CIS countries
- Cultural: Serious, trustworthy
- Notes: Cyrillic alphabet support required

## Common Translation Categories

### 1. Form Fields
```php
'fields' => [
    'field_name' => [
        'label' => 'Display Label',
        'placeholder' => 'Placeholder text',
        'helper_text' => 'Helper description',
    ],
],
```

### 2. Buttons and Actions
```php
'actions' => [
    'submit' => 'Submit',
    'cancel' => 'Cancel',
    'delete' => 'Delete',
],
```

### 3. Messages and Alerts
```php
'messages' => [
    'success' => 'Success message',
    'error' => 'Error message',
    'warning' => 'Warning message',
],
```

### 4. Navigation
```php
'navigation' => [
    'home' => 'Home',
    'about' => 'About',
    'contact' => 'Contact',
],
```

### 5. Marketing/Clickbait
```php
'clickbait' => [
    'active_developers' => '5,000+ Active Developers',
    'free_access' => 'FREE access immediately',
    'join_now' => 'Join NOW',
],
```

### 6. SEO
```php
'seo' => [
    'laravel_meetup' => 'meetup Laravel',
    'laravel_community' => 'comunità Laravel',
    'php_developer_community' => 'comunità sviluppatori PHP',
],
```

## Integration with Blade Templates

### Basic Usage
```php
{{ __('gdpr::register.register.title') }}
```

### With Parameters
```php
{{ __('gdpr::register.welcome', ['name' => $user->name]) }}
```

### With HTML
```php
{!! __('gdpr::register.terms_html', ['terms_url' => $termsUrl]) !!}
```

### With Pluralization
```php
{{ trans_choice('gdpr::register.users_count', $count, ['count' => $count]) }}
```

## Automatic Translation System

### LangServiceProvider
The Laraxot framework automatically handles translations via:
- `LangServiceProvider` - Configures all Filament components
- `AutoLabelAction` - Generates translation keys automatically

### Filament Form Components
```php
// ✅ CORRECT - No manual label()
TextInput::make('email')->required()

// ❌ WRONG - Manual label
TextInput::make('email')->label('Email')->placeholder('Enter email')
```

### Translation Key Generation
The system automatically generates keys based on class names:
- Class: `Modules\Gdpr\Filament\Widgets\Auth\Register`
- Key: `gdpr::register.fields.email.label`

## Validation and Quality Assurance

### 1. Check for Hardcoded Strings
```bash
# Search for hardcoded strings in Blade files
grep -r "['\"]Italian\|English\|German" laravel/Themes/Meetup/resources/views/
```

### 2. Verify All Languages Have Keys
```php
// Check if key exists in all languages
foreach (['it', 'en', 'de', 'fr', 'es', 'ru'] as $locale) {
    $translation = __("gdpr::register.clickbait.free_access", [], $locale);
    if ($translation === "gdpr::register.clickbait.free_access") {
        echo "Missing key for $locale\n";
    }
}
```

### 3. Run Translation Tests
```bash
# Test all translation files
php artisan test --filter TranslationTest
```

## Common Mistakes

### 1. Hardcoded Strings
```php
// ❌ WRONG
<h1>Welcome to <nome progetto></h1>

// ✅ CORRECT
<h1>{{ __('gdpr::register.welcome') }}</h1>
```

### 2. English Content in Language Files
```php
// ❌ WRONG - German file with English content
// Modules/Gdpr/lang/de/register.php
'title' => 'Welcome to <nome progetto>',

// ✅ CORRECT - German file with German content
'title' => 'Willkommen bei <nome progetto>',
```

### 3. Inconsistent Key Names
```php
// ❌ WRONG
it: 'register_title'
en: 'registration_title'
de: 'titel_registrierung'

// ✅ CORRECT
it: 'register.title'
en: 'register.title'
de: 'register.title'
```

### 4. Missing Translations
```php
// ❌ WRONG - Only 4 languages
- it/register.php
- en/register.php
- de/register.php
- fr/register.php

// ✅ CORRECT - All 6 languages
- it/register.php
- en/register.php
- de/register.php
- fr/register.php
- es/register.php
- ru/register.php
```

## Translation Management Workflow

### Adding New Translations
1. **Add to all 6 language files** simultaneously
2. **Use consistent key structure**
3. **Write content in target language** (not English)
4. **Test in all locales**
5. **Update documentation**

### Updating Existing Translations
1. **Review context and usage**
2. **Update all 6 language files**
3. **Verify no hardcoded strings remain**
4. **Test functionality**
5. **Commit changes together**

### Removing Translations
1. **Check for dependencies**
2. **Remove from all 6 language files**
3. **Search for usage in codebase**
4. **Update tests**
5. **Document the removal**

## Tools and Resources

### Laravel Translation Commands
```bash
# Create translation files
php artisan lang:publish

# Clear translation cache
php artisan cache:clear
php artisan config:clear

# Find missing translations
php artisan trans:missing
```

### External Tools
- **Laravel Translation Manager:** https://github.com/barryvdh/laravel-translation-manager
- **Laravel Language Files:** https://github.com/caouecs/Laravel-lang
- **POEditor:** https://poeditor.com/ (collaborative translation)

## Related Documentation
- [Laraxot Auto-Label System](/laravel/Modules/Xot/docs/)
- [Register Page Improvements](/laravel/themes/meetup/docs/register-page-improvements.md)
- [Laravel Localization](https://laravel.com/docs/localization)
- [LaravelLocalization Package](https://github.com/mcamara/laravel-localization)

## Credits
- Translation System: Laraxot Framework
- Supported Languages: 6 (it, en, de, fr, es, ru)
- Translation Philosophy: No hardcoded strings, consistent structure
- Quality Assurance: Automated checks and manual review


<a id="philosophy-religion-cbc0b11f52"></a>

## GDPR Module Philosophy

Fonte `philosophy-religion.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "PHILOSOPHY"
issues: []
discussions: []
title: "GDPR Module Philosophy"
description: "Core principles, architecture, and compliance philosophy of the FixCity GDPR module"
type: philosophy
domain: gdpr
tags: [gdpr, privacy, compliance, consent, philosophy]
created: 2026-09-06
updated: 2026-09-06
status: draft
~~~

</details>

# GDPR Module Philosophy

> Privacy is not a checkbox. It is an infrastructure decision, a code pattern, and a cultural commitment. This module embodies that belief.

---

## Religione (Core Dogmas)

### Commandment 1: Consent is Sovereign

Every use of personal data must rest on explicit, documented consent. Not "we have a privacy policy" — actual proof that the data subject accepted the specific treatment at a specific moment.

- Consent is granular: each "treatment" (marketing, analytics, profiling) has its own consent.
- Consent is revocable: a user can withdraw it at any time.
- Consent is timestamped and audited: when, where (IP), what device (user agent), who approved.
- Consent is refused by default: opt-in, never opt-out.

### Commandment 2: Privacy by Design is Non-Negotiable

Privacy must be engineered into the system from day one. Not a post-hoc compliance layer.

- Collect only what you need.
- Encrypt sensitive metadata (IP, payload) at rest.
- Audit every access and modification.
- Separate data minimisation from data retention.
- Make deletion irreversible and complete.

### Commandment 3: The Audit Trail is Sacred

If a regulator (or a citizen) asks "prove you had their consent," you must produce that proof. This module builds that proof automatically.

- Every consent decision is an immutable Event.
- Event contains: timestamp, treatment, acceptance state, IP, user agent, payload.
- Events are encrypted to prevent casual inspection.
- Events survive soft deletes (consents can be withdrawn, events remain).

### Commandment 4: Data Subject Rights Must Be Code

GDPR Article 15–21 (access, rectification, erasure, restriction, portability, objection) are not legal abstractions. They are methods on models.

- Users can see every treatment they consented to.
- Users can request a portable copy of all data linked to them.
- Users can revoke consent with one click.
- Operators can purge historical records within retention windows.

### Commandment 5: Separation of Concerns

GDPR compliance logic lives here, in a dedicated, testable, upgradeable module. Not scattered across User, Auth, or other domains.

- Treatment (what data is used for).
- Consent (proof the subject allowed it).
- Event (audit trail).
- Profile (consent holder identity).

---

## Filosofia (Design & Architecture)

### Why a Separate Module?

Because privacy is a **cross-cutting concern** that touches every other module but belongs to no single one.

- User module handles identity.
- Activity module handles system events.
- Gdpr module handles the consent and compliance layer that governs how User and Activity data can be used.

This is **privacy by architecture**: force all access to personal data through consent checks, not as an afterthought.

### Privacy by Design in Practice

1. **Minimise at Source**
   - Only collect data that unlocks a feature.
   - The registration form asks for {name, email} because authentication needs it — not because we want a database.

2. **Encrypt Sensitive Metadata**
   - IP addresses are encrypted at rest (Consent.ip_address, Event.ip).
   - Event payloads are encrypted (Event.payload).
   - Prevents casual inspection by junior developers or leaked backups.

3. **Audit Immutability**
   - Events are append-only.
   - Consent can be withdrawn (logical delete), but the Event record remains.
   - "We had their consent on 2025-03-15" cannot be erased retroactively.

4. **Separation of Consent Logic from Feature Logic**
   - SaveGdprConsentsAction is independent of AuthController.
   - Email campaigns check Consent.where('type', 'marketing_email')->whereNotNull('accepted_at').
   - No magic; no implicit assumptions about what "consent" means.

### Relationship to FixCity

In FixCity (a public digital services platform):

- Users trust the system with location data (reports), contact info, device info.
- That trust is governed by transparent consent.
- If FixCity uses location data for analytics, the user must have accepted "analytics".
- If FixCity shares reports with municipal departments, the user must have accepted "data_transfer".
- If a user wants their data deleted, FixCity must delete it (with a retention window for audit).

This module makes that governance **testable** and **auditable**.

---

## Politica (GDPR Compliance Rules)

### Pillars of Gdpr Compliance (Simplified)

| Article | Rule | Implementation |
|---------|------|-----------------|
| **Art. 4–5** | Lawfulness, fairness, transparency | ConsentType enum, Treatment configuration, cookie banner |
| **Art. 6** | Legal basis for processing | Consent model tracks accepted_at per Treatment |
| **Art. 13–14** | Data subject information | Privacy policy URL in Treatment.documentUrl, Profile resource in Filament |
| **Art. 15** | Right of access (SAR) | ProfileResource in Filament, export API (planned) |
| **Art. 17** | Right to be forgotten (erasure) | Soft delete on Consent, purge Events within retention window |
| **Art. 18** | Right to restrict processing | Consent revocation (accepted_at = null) |
| **Art. 19** | Duty to notify | Activity module logs consent changes (planned integration) |
| **Art. 20** | Right to data portability | Export user data + consents as JSON (planned) |
| **Art. 21** | Right to object | Revoke consent endpoint |
| **Art. 32** | Security measures | Encryption of IP + payload, signed consents, audit trail |
| **Art. 33–34** | Breach notification | Activity logs provide audit trail for breach investigation |

### Consent Types and Requirements

```php
ConsentType enum defines:
- MARKETING_EMAIL, MARKETING_SMS, MARKETING_PHONE → optional
- PRIVACY_POLICY, COOKIES, ANALYTICS → depends on use case
- PERSONALIZATION, PROFILING, AUTOMATED_DECISION_MAKING → optional but high-trust
- TERMS_AND_CONDITIONS, AGE_VERIFICATION → required for registration
- DATA_TRANSFER, THIRD_PARTY_SHARING → required if applicable
```

Each Treatment is a row in config/consent.php with:
- name: machine-readable identifier
- description: user-facing text (translated)
- required: bool (show checkbox, block registration if not accepted)
- active: bool (allow new consents for this treatment)
- documentVersion: v1.0, v1.1 (track policy changes)
- documentUrl: link to full text (legal cover)
- weight: UI sort order

### Data Retention and Deletion

**Retention Windows** (configurable per treatment):
- PRIVACY_POLICY: permanent (must show we had consent for core feature)
- MARKETING_EMAIL: 2 years (GDPR recital 32 guidance)
- ANALYTICS: 12 months (Google Analytics default)
- EVENT audit trail: 3 years (PA audit requirements in Italy)

**Deletion Cascade** (when user requests erasure):
1. Soft-delete Profile records (retain for 90 days if disputed).
2. Soft-delete Consent records (retain Event history).
3. Keep Event records encrypted for audit.
4. Purge Activity logs older than retention window.
5. Purge user-identifiable data from Device, DeviceUser.

**Immutability Rule**: Once a retention window expires, data is hard-deleted and unrecoverable.

### Consent Mechanics

**Registration Flow** (via Filament RegisterWidget):
1. User checks "I accept privacy policy" (required).
2. User checks "I accept marketing emails" (optional).
3. SaveGdprConsentsAction creates Consent records for each treatment.
4. Event audit trail records the timestamp, IP, user agent.

**Revocation Flow**:
1. User clicks "Withdraw consent for marketing emails" in profile.
2. Consent.accepted_at is set to null (soft revoke, not delete).
3. Event records "revoked" action with timestamp, IP.
4. Email system checks whereNotNull('accepted_at'); revoked consents are excluded.

**Consent Validation**:
- ValidateGdprConsentAction verifies Treatment exists and is active.
- ValidateUserDataAction ensures Treatment is applicable to user's profile (e.g., no SMS consent for users without phone).
- These run on registration and on admin actions.

---

## Scopo (Purpose in FixCity)

### What This Module Achieves

1. **Trust at Scale**
   - Citizens trust FixCity with their location (pothole reports), contact info, preferences.
   - Explicit consent UI makes that trust visible and revocable.

2. **Operational Compliance**
   - Operators (city admin) can prove they had consent if audited by GDPR enforcement.
   - Filament admin panel shows Consent and Event logs.
   - Reports can be generated for data protection impact assessments (DPIA).

3. **Feature Governance**
   - Analytics feature only works if users consented to analytics.
   - Municipal data sharing only works if users consented to data_transfer.
   - Transparent, enforceable, testable.

4. **Data Subject Empowerment**
   - Users see what they consented to (ConsentResource in Filament).
   - Users can revoke at any time.
   - Users can request data deletion (with retention windows respected).

---

## Zen (The Essence)

Privacy, here, is not a burden. It is a feature.

- **For users**: "I control what data this system uses."
- **For operators**: "I can prove we had consent."
- **For developers**: "Consent is a first-class concept; it lives in code, not in assumptions."
- **For auditors**: "The audit trail is complete, encrypted, immutable."

The module embodies a simple belief: **If you are going to collect data, you must collect consent first. And you must keep both as sacred records.**

---

## Librerie da Installare (Libraries & Tools)

### Currently Integrated

| Package | Use | Rationale |
|---------|-----|-----------|
| **statikbe/laravel-cookie-consent** | Cookie banner widget | Lightweight, GDPR-friendly, integrates with middleware |
| **spatie/laravel-schemaless-attributes** | flexible metadata (Profile.extra) | Store custom profile fields without schema migration |
| **spatie/media-library** | Profile avatar, document uploads | Isolate media concerns, version media |
| **spatie/laravel-permission** | Role-based access (Filament admin) | Control who can view/edit consents and treatments |

### Recommended Additions (Future)

| Tool | Purpose | Maturity |
|------|---------|----------|
| **spatie/laravel-activitylog** | Automatic audit logging for all GDPR model changes | Production-ready; already used in Activity module |
| **spatie/laravel-export** | Export user data as portable JSON (GDPR Art. 20) | Production-ready |
| **barryvdh/laravel-dompdf** | Generate PDF reports (DPIA, consent audit) | Production-ready |
| **league/csv** | Bulk consent import/export for admin | Production-ready |

### Compliance & Best-of-Breed

- **OneTrust** (enterprise GDPR platform): Too expensive for FixCity; we build consent layer ourselves.
- **TrustArc**: Cookie management + DPIA automation; useful for large orgs.
- **Compli** (compliance automation): UK-focused; not ideal for Italian PA.
- **CookieBot**: SaaS cookie consent; not needed here (using statikbe/laravel-cookie-consent).

**Rationale for in-house**: FixCity is a public digital service. Outsourcing consent to a SaaS vendor introduces dependency risk and multi-tenancy concerns. Building it locally (with open-source libraries) gives transparency and control.

---

## Future Implementazioni (Roadmap)

### Phase 1: Foundation (Done)

- [x] Consent model with Treatment relationship.
- [x] Event audit trail with encryption.
- [x] Filament resources (ConsentResource, TreatmentResource, EventResource).
- [x] Registration widget with consent checkboxes.
- [x] ConsentType enum with required/optional logic.

### Phase 2: Data Subject Rights (Next)

- [ ] Export endpoint: return all user data + consents as JSON (Art. 20).
- [ ] Erasure flow: soft-delete with retention window (Art. 17).
- [ ] Rectification UI: allow users to correct their Profile (Art. 16).
- [ ] Restrict processing: pause features for withdrawn consents (Art. 18).
- [ ] Objection endpoint: revoke marketing consents in bulk (Art. 21).

### Phase 3: Operator Tools (6 months)

- [ ] Bulk consent import (CSV upload for migrations from legacy systems).
- [ ] DPIA wizard: automated data protection impact assessment.
- [ ] Consent dashboard: visualize coverage by treatment, by user cohort.
- [ ] Breach investigation tool: filtered Event queries (by IP, user, timestamp).
- [ ] Retention automation: scheduled purge of expired consents and events.

### Phase 4: Integration (12 months)

- [ ] Activity module hooks: auto-log all consent changes.
- [ ] Notification module: send "your consent is about to expire" reminders.
- [ ] Email module: check consent before sending marketing emails.
- [ ] Analytics module: only track users who consented to analytics.
- [ ] Webhook support: notify external DPOs of consent changes.

---

## Competitors & Inspirazioni

### Market Solutions

| Solution | Pros | Cons | Verdict |
|----------|------|------|---------|
| **OneTrust** | Comprehensive, audited, insurance-backed | $50k+/year, SaaS dependency, US vendor (data residency) | Not for FixCity |
| **TrustArc** | Good for multinational compliance | Overkill for single-nation public service | Overkill |
| **CookieBot** | Excellent cookie detection + consent | SaaS; doesn't handle registration-level consents | Partial use case |
| **In-house (this module)** | Transparent, control, no vendor lock-in | Requires ongoing maintenance, audit-ready but not pre-audited | Best for FixCity |

### Design Inspiration Sources

- **EU edpb.europa.eu guidelines on consent**: Clarity, granularity, revocation.
- **Italian Garante della Privacy (Autorità Garante per la Protezione dei Dati Personali)**: Privacy by design mandate, consent documentation requirements.
- **Spatie Laravel packages**: Audit logging, encryption, trait-based patterns.
- **Filament Admin**: Resource-based CRUD + form/table DSL for compliance UIs.
- **Laravel Actions pattern**: Reusable business logic (SaveGdprConsentsAction).

---

## Best Practices

### For Developers

1. **Always validate consent before processing**
   ```php
   // Correct:
   $canEmail = Consent::where('user_id', $user->id)
       ->where('type', 'marketing_email')
       ->whereNotNull('accepted_at')
       ->exists();

   if ($canEmail) {
       SendMarketingEmailJob::dispatch($user);
   }
   ```

2. **Use Treatment names consistently**
   - Define all treatments in config/consent.php once.
   - Reference by Treatment.id in Consent records, not by string.
   - Prevents typos; enables migration tracking.

3. **Encrypt IPs and sensitive metadata**
   - Event model auto-encrypts payload and ip.
   - Do not store plain-text IP in audit logs.
   - Decrypt only in admin UI; never in APIs.

4. **Audit every consent change**
   - SaveGdprConsentsAction logs to Activity (via listener).
   - UpdateGdprConsentsAction creates Event for revocation.
   - Never bulk-update consents without logging.

5. **Test consent flows**
   - Pest tests cover registration with/without consent (example in module tests).
   - Integration tests verify Event records are created.
   - Verify deletion cascade (Consent soft-delete → Event preserved).

6. **Document your treatments clearly**
   ```php
   'treatments' => [
       [
           'name' => 'marketing_email',
           'description' => 'gdpr.marketing_email.description',
           'documentUrl' => 'https://fixcity.example.com/legal/marketing',
           'required' => false,
           'active' => true,
           'weight' => 10,
       ],
   ],
   ```

### For Operators

1. **Review consents monthly**
   - Filament ConsentResource shows all active consents.
   - Filter by treatment type, date range, acceptance state.
   - Spot anomalies (e.g., bulk rejections of a treatment).

2. **Keep treatments versioned**
   - If you change privacy policy, create a new Treatment (v2.0) and deactivate v1.0.
   - Consents remain tied to the version users accepted.
   - Supports GDPR audit: "what policy version did they consent to?"

3. **Respect retention windows**
   - Don't manually delete Events older than retention period.
   - Use retention automation (when available) to purge at scheduled times.
   - Keep deletion audit log.

4. **Investigate breaches with Events**
   - EventResource in Filament allows filtering by subject_id, timestamp, action.
   - Decrypt Event.payload to see what consent state was accepted.
   - Generate report for data protection officer.

### For Legal / DPO

1. **Maintain audit trail evidence**
   - Export Event records monthly for archive.
   - Encrypt archive with DPO's GPG key.
   - Store in secure vault (not on web server).

2. **Document treatment purposes**
   - Every Treatment must have a documentUrl.
   - That URL should link to the current privacy policy / treatment terms.
   - Update version number when policy changes.

3. **Track user requests**
   - Log all erasure requests (Art. 17), portability requests (Art. 20), objections (Art. 21).
   - Timestamp the request, action taken, completion date.
   - Keep requests for 3+ years (Italian PA audit).

---

## Bad Practices (Anti-Patterns)

### Never Do This

1. **Store IP addresses in plain text**
   ```php
   // WRONG:
   $consent->ip_address = request()->ip();
   $consent->save();

   // Correct:
   // Event model auto-encrypts; Consent model also should.
   ```

2. **Assume consent without checking**
   ```php
   // WRONG:
   $user = Auth::user();
   SendMarketingEmail::dispatch($user); // NO CONSENT CHECK!

   // Correct:
   if ($user->hasConsent('marketing_email')) {
       SendMarketingEmail::dispatch($user);
   }
   ```

3. **Hard-delete Event records**
   ```php
   // WRONG:
   Event::destroy($id);

   // Correct:
   // Events are append-only; never delete.
   // Use soft delete (Event extends BaseModel with timestamps) if needed.
   // Better: let retention automation handle expiration.
   ```

4. **Reuse the same Treatment for different purposes**
   ```php
   // WRONG:
   'name' => 'consent', // Too vague

   // Correct:
   'name' => 'marketing_email', // Granular, specific
   'name' => 'analytics', // Separate treatment
   ```

5. **Make consent required without legal basis**
   ```php
   // WRONG:
   'name' => 'newsletter',
   'required' => true, // NO! Marketing is optional.

   // Correct:
   'required' => false, // Opt-in, not opt-out.
   ```

6. **Ignore retention windows**
   ```php
   // WRONG:
   Event::whereCreatedAt('<', now()->subMonths(12))->delete();

   // Correct:
   // Respect configured retention windows per treatment.
   // Let automation handle deletion (when implemented).
   ```

---

## False Friends (Common Confusions)

### GDPR vs. CCPA

| Aspect | GDPR (EU) | CCPA (USA/California) |
|--------|-----------|----------------------|
| **Scope** | Anyone, anywhere (extraterritorial) | Residents of California only |
| **Consent Default** | Opt-in required | Opt-in for sensitive; opt-out for sales |
| **Enforcement** | €20M or 4% of revenue | $7.5k per violation |
| **Right to be Forgotten** | Yes, unless legal obligation to retain | Limited (no deletion for compliance data) |

**Implication for FixCity**: Primarily GDPR (Italian/EU). If expansion to USA, add CCPA logic (separate Treatment for "sale of personal information" with opt-out mechanism).

---

### Consent vs. Legitimate Interest

| Basis | Use Case | Requirement |
|-------|----------|-------------|
| **Consent** | Marketing, analytics, personalization | Explicit, documented, revocable |
| **Legitimate Interest** | Fraud detection, system security, product improvement | Balancing test (necessity vs. user expectation) |
| **Contract** | Service delivery (e.g., email confirmation) | Necessary to fulfill contract |
| **Legal Obligation** | Tax records, court orders | No choice required |

**This module handles**: Consent (explicit) and legal obligations (log retention). Legitimate interest and contractual processing are documented separately (in privacy policy).

---

### Consent vs. Preference

| Concept | Definition | Binding |
|---------|-----------|---------|
| **Consent** | "I agree to you processing my data for X" | Legal; must be honored; must be revocable |
| **Preference** | "I prefer not to receive emails on Saturdays" | UX-friendly but not legally binding |

**Gdpr module handles**: Consent. Preferences are stored in Profile.extra (schemaless) or a separate Preference table (future).

---

### Cookie Consent vs. Consent Form

| Mechanism | Purpose | Coverage |
|-----------|---------|----------|
| **Cookie Banner** | Disclose + get consent for tracking cookies | Covers Analytics, Personalization (cookies) |
| **Registration Form Checkboxes** | Get consent for all treatments at signup | Covers all: Privacy, Terms, Marketing, etc. |

**This module**: Handles both. CookieConsentMiddleware (statikbe) shows banner. RegisterWidget shows checkboxes. Events unify the audit trail.

---

## Come Usarlo (Practical Implementation)

### Step 1: Define Your Treatments

Edit config/consent.php:

```php
'treatments' => [
    [
        'name' => 'privacy_policy',
        'description' => 'We need your agreement to our privacy policy',
        'required' => true,
        'active' => true,
        'documentUrl' => 'https://fixcity.example.com/legal/privacy',
        'documentVersion' => '2.0',
        'weight' => 0,
    ],
    [
        'name' => 'marketing_email',
        'description' => 'Allow us to send you news and updates (optional)',
        'required' => false,
        'active' => true,
        'documentUrl' => 'https://fixcity.example.com/legal/marketing',
        'documentVersion' => '1.0',
        'weight' => 10,
    ],
],
```

### Step 2: Show Consent UI at Registration

The RegisterWidget (Filament\Widgets\Auth\RegisterWidget) displays checkboxes for each Treatment. On submit, SaveGdprConsentsAction is triggered.

```php
// In your registration flow:
SaveGdprConsentsAction::dispatch($user, [
    'privacy_accepted' => $request->privacy_accepted,
    'terms_accepted' => $request->terms_accepted,
    'marketing_consent' => $request->marketing_consent,
], $request->ip(), $request->userAgent());
```

### Step 3: Check Consent Before Action

Before sending marketing emails:

```php
use Modules\Gdpr\Models\Consent;

$user = User::find($userId);
$hasMarketingConsent = Consent::where('user_id', $user->id)
    ->where('type', 'marketing_email')
    ->whereNotNull('accepted_at')
    ->where('accepted_at', '<', now()) // Exclude future-dated consents
    ->exists();

if ($hasMarketingConsent) {
    SendMarketingEmail::dispatch($user);
}
```

### Step 4: Allow Users to Revoke Consent

In user profile page or Filament ConsentResource:

```php
// User revokes marketing consent
$consent = Consent::where('user_id', auth()->id())
    ->where('type', 'marketing_email')
    ->first();

if ($consent) {
    UpdateGdprConsentsAction::dispatch($consent, ['accepted_at' => null]);
    // Event records the revocation
}
```

### Step 5: Audit and Report

Filament ConsentResource, EventResource, TreatmentResource provide admin interface:
- View all consents per user.
- Filter by treatment, date, acceptance state.
- Export as CSV for audits.
- Inspect Event logs (encrypted, decrypted in UI).

---

## Come Installarlo (Installation & Setup)

### Prerequisites

- Laravel 13
- Filament 5
- PHP 8.4+
- Module is auto-discovered in Laravel 13

### 1. Publish Config

```bash
php artisan vendor:publish --provider="Modules\Gdpr\Providers\GdprServiceProvider"
```

This creates config/gdpr.php (if custom config exists in module).

### 2. Publish Migrations

```bash
php artisan migrate --path=Modules/Gdpr/database/migrations
```

This creates tables: gdpr_profiles, gdpr_consents, gdpr_treatments, gdpr_events.

### 3. Seed Initial Treatments

```bash
php artisan db:seed --class="Modules\Gdpr\Database\Seeders\TreatmentSeeder"
```

Or manually insert via Filament TreatmentResource.

### 4. Enable Cookie Consent Middleware

In GdprServiceProvider (already done):
```php
if ($gdpr->cookie_banner_on) {
    $router->pushMiddlewareToGroup('web', CookieConsentMiddleware::class);
}
```

Set GDPR_COOKIE_BANNER_ON=true in .env to enable banner.

### 5. Publish Language Files

```bash
php artisan vendor:publish --tag="gdpr-translations"
```

Provides Italian (it) and English (en) translations for consent UI.

### 6. Register Filament Resources (if not auto-discovered)

In app/Providers/FilamentServiceProvider or AdminPanelProvider:

```php
use Modules\Gdpr\Filament\Resources\ConsentResource;
use Modules\Gdpr\Filament\Resources\TreatmentResource;

->resources([
    ConsentResource::class,
    TreatmentResource::class,
    EventResource::class,
    ProfileResource::class,
])
```

### 7. Run Tests

```bash
php artisan test --filter="Gdpr"
```

Verifies:
- Consent creation and relationships.
- Event encryption/decryption.
- Soft delete cascades.
- Action dispatch logic.

### 8. Check PHPStan Compliance

```bash
./vendor/bin/phpstan analyse Modules/Gdpr --memory-limit=-1 --level=10
```

Must be 0 errors (Level 10 requirement).

---

## Coverage Analysis (What's Implemented)

### ✅ Implemented

| Feature | Location | Status |
|---------|----------|--------|
| **Consent Model** | Models/Consent.php | Complete; traits + relationships |
| **Treatment Model** | Models/Treatment.php | Complete; versioning support |
| **Event Audit Trail** | Models/Event.php | Complete; encrypted payload + IP |
| **Profile Model** | Models/Profile.php | Extends BaseProfile; GDPR-specific fields |
| **SaveGdprConsentsAction** | Actions/SaveGdprConsentsAction.php | Complete; used in registration |
| **UpdateGdprConsentsAction** | Actions/UpdateGdprConsentsAction.php | Complete; handles revocation |
| **ConsentType Enum** | Enums/ConsentType.php | Complete; 13 types, required/optional logic |
| **Filament ConsentResource** | Filament/Resources/ConsentResource.php | Complete; CRUD + filtering |
| **Filament TreatmentResource** | Filament/Resources/TreatmentResource.php | Complete; manage treatments |
| **Filament EventResource** | Filament/Resources/EventResource.php | Complete; audit log viewer |
| **RegisterWidget** | Filament/Widgets/Auth/RegisterWidget.php | Complete; consent checkboxes |
| **Cookie Banner Middleware** | Via statikbe/laravel-cookie-consent | Complete; auto-integrated |
| **Policies** | Models/Policies/*.php | Complete; role-based access |
| **Listeners** | Listeners/SaveGdprConsents.php | Hooks registration events |
| **Tests** | tests/Feature, tests/Unit | Complete; Pest suite |
| **Migrations** | database/migrations | Complete; all 4 tables |

### ⏳ Planned (Phase 2–4)

| Feature | Purpose | Status |
|---------|---------|--------|
| **Data Export Endpoint** | Art. 20 (portability) | Design pending |
| **Erasure Automation** | Art. 17 (right to be forgotten) | Design pending |
| **Retention Purge** | Scheduled cleanup of expired events | Design pending |
| **DPIA Wizard** | Data protection impact assessment tool | Roadmap |
| **Breach Investigation UI** | Filter events by IP, user, timerange | Roadmap |
| **Consent Dashboard** | Coverage metrics by treatment | Roadmap |
| **Activity Integration** | Auto-log all consent changes | Awaiting Activity module |
| **Notification Integration** | Send "consent expiring" reminders | Awaiting Notification module |
| **Email Consent Checking** | Prevent unsolicited marketing mail | Awaiting Email module |

### ❌ Out of Scope

| Feature | Reason |
|---------|--------|
| **CCPA Compliance** | US-only; FixCity is EU/Italy-focused |
| **PIPEDA (Canada)** | Different jurisdiction; separate module if needed |
| **SaaS Multi-tenancy** | FixCity is single-tenant public service |
| **Blockchain Attestation** | Unnecessary complexity; encrypted DB suffices |
| **3rd-party Cookie Sync** | Contradicts privacy-by-design philosophy |

---

## Appendix: Key Data Structures

### Consent (Model)

```
id (UUID)
treatment_id (FK → Treatment)
subject_id (string) — who gave consent (usually user_id)
user_id (string) — who is the user
user_type (string) — full class name (App\Models\User)
type (enum → ConsentType) — specific consent type
accepted_at (timestamp|null) — when accepted (null = withdrawn)
ip_address (encrypted)
user_agent (encrypted)
metadata (json) — extensible field
created_at, updated_at, deleted_at (soft-delete)
created_by, updated_by, deleted_by (audit)
```

### Event (Model)

```
id (UUID)
consent_id (FK → Consent)
treatment_id (FK → Treatment)
subject_id (string) — who the event is about
action (string) — "created", "revoked", "expired"
ip (encrypted) — where consent was given/revoked
payload (encrypted JSON) — full consent state at time of event
created_at, updated_at, deleted_at
created_by, updated_by, deleted_by
```

### Treatment (Model)

```
id (UUID)
name (string) — machine-readable; unique
description (string) — user-facing text (translated)
active (bool) — allow new consents for this version
required (bool) — block registration without consent
documentVersion (string) — v1.0, v2.0 (track policy versions)
documentUrl (string) — link to full policy text
weight (int) — UI sort order
created_at, updated_at, deleted_at
created_by, updated_by, deleted_by
```

---

## Conclusion

This module is a bet on **transparency and auditability**.

Privacy is not something you bolt onto an app after launch. It is a structural decision: where data flows, who can access it, when it expires. By embodying consent as a first-class concept — in the database, in the code, in the admin UI — FixCity signals to its users: "Your data is treated with respect."

That is the philosophy.

---

**Module Version**: 2.3.0
**PHPStan Level**: 10
**Last Updated**: 2026-09-06
**Maintained By**: FixCity GDPR Team


<a id="philosophy-7b0270b522"></a>

## philosophy

Fonte `philosophy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "philosophy"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "philosophy"
issues: []
discussions: []
status: draft
~~~

</details>

# Gdpr Module: Privacy & Compliance

> **Data Protection & Cookie Consent** — GDPR, CCPA, consent tracking, data export/deletion.

---
## Zen

**"User owns their data. Ask permission, log the answer, enable deletion."**

---

## Quick

### Models (7)
- **Consent** — User consent record (type: analytics, marketing, essential, version, granted_at)
- **Event** — Audit log of consent changes (user, type, action: granted/withdrawn)
- **ConsentCategory** — Categories (essential, optional, marketing)

### Pattern
```
Page load
  ↓
Check Consent.latest('type')
  ↓
If missing: show banner
  ↓
User checks/unchecks
  ↓
Save Consent + Event (immutable log)
  ↓
Fire analytics/tracking only if granted
```

### Actions (2)
- `SaveGdprConsentsAction` — Batch save user choices
- `UpdateGdprConsentsAction` — Update after init

### Dependencies
- Spatie Cookie Consent (UI helpers)

---

## Integrations

- User (export, deletion)
- Notify (consent withdrawal notification)
- Activity (log all consent changes)

---

## Best/Bad

✓ Immutable consent log (never delete Event, only new Consent)
✓ Granular categories (essential vs optional)
✓ Export on demand (User download)
❌ Ignoring withdrawal (user unchecks, still track)

---

## Compliance Checklist

✓ GDPR Art. 7 (consent proof)
✓ GDPR Art. 17 (right to deletion)
✓ GDPR Art. 20 (data portability)
✓ CCPA (opt-out default in CA)
❌ Not yet: erasure timeline (30-day queue)

---

## Roadmap

- Erasure jobs (User deletion scheduled, not instant)
- Consent analytics dashboard
- Auto-banner language detection

---

```
┌──────────────────────────┐
│ Gdpr (Privacy)           │
├──────────────────────────┤
│ Models: 7                │
│ Migrations: 4            │
│ Status: Stable           │
│ Compliance: GDPR, CCPA   │
└──────────────────────────┘
```

---

- **Generated**: 2026-09-06
- **Last Verified**: 2026-09-06 (module closure merge + quality baseline established)


<a id="concept-edb7cbf03a"></a>

## concept

Fonte `wiki/_templates/concept.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "concept"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "concept"
issues: []
discussions: []
module: theme
topic: concept
canonical: ../../../../../Themes/docs/shared-components/concept.md
status: stub
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/concept.md


<a id="entity-922e32c903"></a>

## entity

Fonte `wiki/_templates/entity.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "entity"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "entity"
issues: []
discussions: []
module: theme
topic: entity
canonical: ../../../../../Themes/docs/shared-components/entity-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/entity-Modules.md


<a id="source-5f481e8442"></a>

## source

Fonte `wiki/_templates/source.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "source"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "source"
issues: []
discussions: []
module: theme
topic: source
canonical: ../../../../../Themes/docs/shared-components/source.md
status: stub
~~~

</details>

See canonical documentation: ../../../../../Themes/docs/shared-components/source.md


<a id="index-a9e785de64"></a>

## index

Fonte `wiki/commands/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
~~~

</details>

# Gdpr Module - commands Index

## Purpose
Index for Gdpr module commands.

## On-Demand Loading

```bash
qmd search "Gdpr commands" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](..)

---
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
*Updated: 2026-05-11*


<a id="context-overflow-prevention-4338d12e44"></a>

## context overflow prevention

Fonte `wiki/concepts/context-overflow-prevention.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "context overflow prevention"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "context overflow prevention"
issues: []
discussions: []
status: draft
~~~

</details>

## Context Overflow Prevention

context-mode MCP v1.0.121 comprime il 98% del contesto automaticamente.

- Canonical doc: `docs/wiki/concepts/context-overflow-prevention.md`
- Rule: `bashscripts/ai/rules/context-compression-discipline.md`
- Comandi: `ctx doctor`, `ctx stats`, `ctx purge`, `ctx upgrade`
- Install: `npm install -g context-mode@latest`
- AGENTS.md deve essere ≤50 righe stub (mai 200KB!)

*Riferimento: contesto >262K tokens causa API Error 400 durante compaction.*


<a id="index-8b9cfb3d76"></a>

## Index

Fonte `wiki/concepts/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "Index"
issues: []
discussions: []
title: "Index"
type: index
tags: [concepts, Gdpr]
created: 2026-05-11
updated: 2026-05-11
~~~

</details>

# concepts Index — Gdpr

Concetti specifici del modulo Gdpr. Carica on-demand via `qmd search` o consulta il [trigger map root](/docs/wiki/rules/00-TRIGGER_MAP.md).


<a id="index-ea9abe25cb"></a>

## index

Fonte `wiki/memories/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
status: draft
~~~

</details>

# Gdpr Module - memories Index

## Purpose
Index for Gdpr module memories.

## On-Demand Loading

```bash
qmd search "Gdpr memories" --limit 5
```

## See Also
- [Wiki di progetto](../../../../../../docs/wiki/index.md)
*Updated: 2026-05-11*


<a id="index-fb08723a83"></a>

## index

Fonte `wiki/rules/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
status: draft
~~~

</details>

# Gdpr Module - rules Index

## Purpose
Index for Gdpr module rules.

## On-Demand Loading

```bash
qmd search "Gdpr rules" --limit 5
```

## See Also
- [Wiki di progetto](../../../../../../docs/wiki/index.md)
*Updated: 2026-05-11*


<a id="index-2816e1273d"></a>

## index

Fonte `wiki/skills/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
status: draft
~~~

</details>

# Gdpr Module - skills Index

## Purpose
Index for Gdpr module skills.

## On-Demand Loading

```bash
qmd search "Gdpr skills" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](..)

---
*Updated: 2026-05-11*


<a id="algolia-docsearch-2e10ad9a78"></a>

## Topic algolia-docsearch

Fonte `wiki/topics/algolia-docsearch.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic algolia-docsearch"
type: digest
status: active
qmd: "digest ceiling 100 algolia-docsearch"
~~~

</details>

# Topic algolia-docsearch

Sintesi automatica di 3 documenti (chiave `algolia-docsearch`).

## algolia-docsearch-1

_Fonte: `algolia-docsearch-1.md`_

See canonical documentation: ../../../Themes/docs/shared-components/algolia-docsearch-1.md

## algolia-docsearch-duplicate

_Fonte: `algolia-docsearch-duplicate.md`_

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

## algolia-docsearch

_Fonte: `algolia-docsearch.md`_


---

## Fonte: `docs/wiki/reference/raccolta-diagnostica.md`

---
title: "Gdpr · Diagnostica"
type: reference
qmd: "Gdpr Diagnostica indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Gdpr · Diagnostica

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [codex error fix](#codex-error-fix-f27ee691d0) · `codex-error-fix.md`
- [conflict resolution](#conflict-resolution-a4141ba3a2) · `conflict-resolution.md`
- [conflict resolution](#conflict-resolution-ac46eb1e09) · `merge-conflicts/conflict-resolution.md`
- [solutions](#solutions-7578726ada) · `solutions.md`
- [troubleshooting](#troubleshooting-4fdfa57f3f) · `troubleshooting.md`

<a id="codex-error-fix-f27ee691d0"></a>

## codex error fix

Fonte `codex-error-fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "codex error fix"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "codex error fix"
issues: []
discussions: []
module: theme
topic: codex-error-fix
canonical: ../../../Themes/docs/shared-components/codex-error-fix.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/codex-error-fix.md


<a id="conflict-resolution-a4141ba3a2"></a>

## conflict resolution

Fonte `conflict-resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "conflict resolution"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflict resolution"
issues: []
discussions: []
status: draft
~~~

</details>

# Conflict Resolution — Module Gdpr

## Summary
- **Files resolved**: 1
- **Strategy**: Keep HEAD/local (ours) side
- **Root cause**: Nested stash-on-merge conflicts

## Documentation Files
- docs/nestedset-migration-best-practices.md

## Backlinks
- [Root conflict resolution report](../../../../../../docs/conflict-resolution-report.md)


<a id="conflict-resolution-ac46eb1e09"></a>

## conflict resolution

Fonte `merge-conflicts/conflict-resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "conflict resolution"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflict resolution"
issues: []
discussions: []
status: superseded
superseded_by: ../conflict-resolution.md
~~~

</details>

# Conflict Resolution — Module Gdpr

## Summary
- **Files resolved**: 1
- **Strategy**: Keep HEAD/local (ours) side
- **Root cause**: Nested stash-on-merge conflicts

## Documentation Files
- docs/nestedset-migration-best-practices.md

## Backlinks
- [Root conflict resolution report](../../../../docs/conflict-resolution-report.md)


<a id="solutions-7578726ada"></a>

## solutions

Fonte `solutions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "solutions"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "solutions"
issues: []
discussions: []
module: theme
topic: solutions
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="troubleshooting-4fdfa57f3f"></a>

## troubleshooting

Fonte `troubleshooting.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "troubleshooting"
type: note
status: draft
updated: 2026-10-18
tags: [docs, gdpr]
qmd: "troubleshooting gdpr"
~~~

</details>


