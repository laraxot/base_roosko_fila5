---
title: "Job · Funzionalita parte b"
type: reference
qmd: "Job Funzionalita parte b indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Job · Funzionalita parte b

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [integration](#integration-12f4702b8c) · `integration.md`
- [Investigation Multi-Agency Job Board Sync](#investigation-0eabc71487) · `investigation/investigation.md`
- [Job Module - Product Launch Plan](#job-module-product-launch-plan-4b34dda237) · `job-module-product-launch-plan.md`
- [Job Module - Product Strategy](#job-module-product-strategy-10072f0455) · `job-module-product-strategy.md`
- [Job Module - User Research](#job-module-user-research-b2a7b286d9) · `job-module-user-research.md`
- [job reports](#job-reports-277145588a) · `job-reports.md`
- [lang link](#lang-link-321cd99265) · `lang-link.md`
- [lang link](#lang-link-26a01fd54d) · `lang_link.md`
- [laravel 13 upgrade](#laravel-13-upgrade-9bdb8658fb) · `laravel-13-upgrade.md`
- [launch plan](#launch-plan-022a725e18) · `launch-plan.md`
- [links](#links-53870392a0) · `links.md`
- [merge conflict files list](#merge-conflict-files-list-28bba57276) · `merge-conflict-files-list.md`
- [merge conflicts list](#merge-conflicts-list-f2fe391da4) · `merge-conflicts-list.md`
- [metodi duplicati analisi](#metodi-duplicati-analisi-job-a7a8d25dc5) · `metodi-duplicati-analisi-job.md`
- [metodi duplicati analisi](#metodi-duplicati-analisi-aba23186d4) · `metodi-duplicati-analisi.md`
- [module analysis](#module-analysis-987766f69c) · `module-analysis.md`
- [module job](#module-job-c98bd115fc) · `module-job.md`
- [Sincronizzazione multi-organizzazione (laraxot + provtv)](#multi-org-sync-laraxot-provtv-95a6ff3265) · `multi-org-sync-laraxot-provtv.md`

<a id="integration-12f4702b8c"></a>

## integration

Fonte `integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "integration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "integration"
issues: []
discussions: []
status: draft
~~~

</details>

# Integrazione Documentazione

## Documentazione Collegata

### Filament
- [Risorse Filament](../../docs/filament-risorse.md)
- [Personalizzazioni Avanzate](../../docs/filament-personalizzazioni-avanzate.md)
- [Gestione Contenuti](../../docs/gestione-contenuti-json.md)

### Struttura e Convenzioni
- [Namespace Convention](../../docs/namespace-convention.md)
- [Namespace Structure](../../docs/namespace-structure.md)
- [Namespace Rules](../../../../docs/namespace-rules.md)

### Implementazione
- [Standard Codice](../../docs/standard-codice.md)
- [Traduzioni](../../docs/traduzioni.md)
- [Componenti e Blocchi](../../docs/componenti-blocchi-contenuto.md)

## Best Practices

### Sviluppo
- Seguire le convenzioni di namespace
- Implementare correttamente le risorse
- Gestire le traduzioni
- Documentare il codice

### Performance
- Ottimizzare le query
- Implementare cache
- Monitorare le performance
- Gestire i job in coda

### Manutenzione
- Aggiornare le dipendenze
- Verificare la compatibilità
- Testare le modifiche
- Documentare i cambiamenti

## Configurazione

### Ambiente
- Configurare le code
- Impostare i permessi
- Configurare le notifiche
- Impostare le traduzioni

### Filament
- Personalizzare le risorse
- Implementare i filtri
- Gestire i permessi
- Configurare le traduzioni

## Manutenzione

### Monitoraggio
- Monitorare le code
- Verificare i job
- Controllare i log
- Aggiornare le policy

### Aggiornamenti
- Aggiornare le dipendenze
- Verificare la compatibilità
- Testare le modifiche
- Documentare i cambiamenti
### Versione HEAD

### Versione HEAD

## Collegamenti tra versioni di integration.md
* [integration.md](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-b.md#integration-12f4702b8c)
* [integration.md](../../../xot/docs/integration.md)
* [integration.md](../../../job/docs/integration.md)

### Versione Incoming

---
### Versione Incoming

---


<a id="investigation-0eabc71487"></a>

## Investigation Multi-Agency Job Board Sync

Fonte `investigation/investigation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: investigation
title: "Investigation Multi-Agency Job Board Sync"
links: {github_issue: "#XXX"}
status: draft
updated: 2026-10-08
tags: [docs, job, investigation]
qmd: "investigation: multi-agency job board sync job"
~~~

</details>

# Investigation: Multi-Agency Job Board Sync

## Problem Statement
Analisi delle feature mancanti nel modulo Job.

## Current State
- Documentazione esistente: 26 stories
- Architettura: Actions,Console,Contracts,Datas,Entities,Enums,Events,Filament,Http,Models,Notifications,Observers,Phpstan,Providers,Rules,Services,Traits,View,entities,

## Feature Missing
1. Feature A - descrizione
2. Feature B - descrizione
3. Feature C - descrizione

## Proposed Solution
- Implementare le feature A/B/C usando le regole BMAD
- Seguire: no controller, no services layer, module providers manifest

## Acceptance Criteria
- [ ] APCA contrast ≥75 body, ≥45 large-bold
- [ ] Tokens ONLY, nessun hardcoded hex
- [ ] Stati interattivi completi
- [ ] Prefers-reduced-motion fallback

## Next Steps
1. Completare decision-log
2. Implementare le feature
3. Eseguire audit ux_audit + PHPStan


<a id="job-module-product-launch-plan-4b34dda237"></a>

## Job Module - Product Launch Plan

Fonte `job-module-product-launch-plan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Job Module - Product Launch Plan"
module: "Job"
type: concept
tags: [PRODUCT, LAUNCH, PLAN]
created: 2026-07-14
updated: 2026-07-14
qmd: "product launch plan"
related:
  - "./phpstan-fixes-archive-2.md"
status: draft
~~~

</details>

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

### T-4 Weeks
- [ ] Load testing complete
- [ ] Monitoring configured
- [ ] Documentation written

### T-2 Weeks
- [ ] Go/No-Go decision
- [ ] Runbook prepared
- [ ] Team trained

### T-1 Week
- [ ] Production deployment verified
- [ ] Smoke tests passed

---

## Launch Day Activities

| Time | Activity |
|------|----------|
| 9:00 AM | Enable queue processing |
| 10:00 AM | Verify job execution |
| 2:00 PM | Monitor metrics |
| 4:00 PM | Review and adjust |

---

## Post-Launch Activities

### T+1 Week
- [ ] Review success rates
- [ ] Analyze performance
- [ ] Address issues

### T+4 Weeks
- [ ] Month 1 metrics review
- [ ] Capacity planning
- [ ] Feature prioritization

---

## Success Criteria

| Metric | Target |
|--------|--------|
| **Job Success Rate** | 95%+ |
| **Daily Capacity** | 10K+ jobs |
| **Queue Latency** | <5s |
| **Critical Issues** | 0 |

---

*Last Updated: March 12, 2026*


<a id="job-module-product-strategy-10072f0455"></a>

## Job Module - Product Strategy

Fonte `job-module-product-strategy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Job Module - Product Strategy"
module: "Job"
type: concept
tags: [PRODUCT, STRATEGY]
created: 2026-07-14
updated: 2026-07-14
qmd: "product strategy"
related:
  - "./phpstan-fixes-archive-2.md"
status: draft
~~~

</details>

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
Never lose a job.

### Pillar 2: Scale
Handle any volume.

### Pillar 3: Visibility
Complete observability.

### Pillar 4: Simplicity
Easy to use and operate.

---

## Go-to-Market Strategy

### Phase 1: Internal (Q1-Q2 2026)
- Core queue system
- Essential job types

### Phase 2: Enhanced (Q3 2026)
- Monitoring dashboard
- Advanced features

### Phase 3: Platform (Q4 2026)
- API exposure
- External integrations

---

## Financial Projections

| Year | Efficiency Gain | Infrastructure Savings | Total |
|------|-----------------|----------------------|-------|
| 2026 | $300K | $100K | $400K |
| 2027 | $800K | $300K | $1.1M |
| 2028 | $2M | $500K | $2.5M |

---

## Risks and Mitigation

| Risk | Mitigation |
|------|------------|
| **Job loss** | Persistence, redundancy |
| **Backlog buildup** | Auto-scaling, monitoring |
| **Complexity** | Simple abstractions |

---

## Success Criteria

| Metric | 12-Month Target |
|--------|-----------------|
| **Job Success Rate** | 99.9% |
| **Daily Capacity** | 1M+ jobs |
| **Mean Time to Recovery** | <5 minutes |
| **Operator Satisfaction** | 4.5/5.0 |

---

*Last Updated: March 12, 2026*


<a id="job-module-user-research-b2a7b286d9"></a>

## Job Module - User Research

Fonte `job-module-user-research.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Job Module - User Research"
module: "Job"
type: concept
tags: [USER, RESEARCH]
created: 2026-07-14
updated: 2026-07-14
qmd: "user research"
related:
  - "./phpstan-fixes-archive-2.md"
status: draft
~~~

</details>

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

- **Interviews:** 10 developers/operators
- **System Analysis:** Current job patterns
- **Surveys:** 50+ engineering team members
- **Observation:** Operations workflows

---

## Participant Profiles

### Developer
- **Needs:** Simple job creation
- **Concerns:** Debugging, testing
- **Frequency:** Daily

### Operator
- **Needs:** Visibility, control
- **Concerns:** Failures, backlogs
- **Frequency:** Daily

### Business User
- **Needs:** Reliable processing
- **Concerns:** Delays, data loss
- **Frequency:** As needed

---

## Key Findings

### Finding 1: Visibility Critical
Operators need real-time job status.

### Finding 2: Retry Logic Important
Automatic retry reduces manual work.

### Finding 3: Debugging Challenging
Developers need better job debugging tools.

### Finding 4: Alerts Valued
Proactive failure notification appreciated.

---

## Recommendations

### Immediate
- Build monitoring dashboard
- Implement smart retry logic
- Add job logging

### Long-Term
- Create job debugging tools
- Develop predictive alerting
- Build workflow visualization

---

*Last Updated: March 12, 2026*


<a id="job-reports-277145588a"></a>

## job reports

Fonte `job-reports.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "job reports"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "job reports"
issues: []
discussions: []
status: draft
~~~

</details>

# Job Module PDF Reports

## 📋 Overview

Guida completa per generare report PDF del sistema di code e job utilizzando HTML2PDF con integrazione nativa nel modulo Job.

---
## 🎯 Tipi di Report Disponibili

### 1. Queue System Report

Report completo dello stato del sistema di code:

```php
use Modules\Job\Actions\GenerateQueueReportAction;

// Generate queue system report
$pdf = app(GenerateQueueReportAction::class)->execute([
    'period' => [
        'start' => now()->subDay(),
        'end' => now(),
    ],
    'include_sections' => [
        'statistics' => true,
        'health_status' => true,
        'job_history' => true,
        'performance_metrics' => true,
    ],
    'queue_filter' => ['default', 'high', 'low'],
]);
```

### 2. Job Performance Report

Report analitico delle performance dei job:

```php
// Generate performance report
$pdf = app(GeneratePerformanceReportAction::class)->execute([
    'date_range' => [
        'start' => now()->subWeek(),
        'end' => now(),
    ],
    'job_types' => ['ProcessDataJob', 'SendEmailJob', 'GenerateReportJob'],
    'include_charts' => true,
    'include_failures' => true,
]);
```

### 3. Failed Jobs Analysis Report

Report dettagliato dei job falliti:

```php
// Generate failed jobs report
$pdf = app(GenerateFailedJobsReportAction::class)->execute([
    'date_range' => [
        'start' => now()->subMonth(),
        'end' => now(),
    ],
    'group_by' => 'exception_class', // 'queue', 'job_class', 'exception_class'
    'include_stack_traces' => false,
    'resolution_status' => 'all', // 'resolved', 'unresolved', 'all'
]);
```

---

## 🏗️ Architettura Report PDF

### 1. Job Report Service

```php
<?php

namespace Modules\Job\Services;

use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Modules\Job\Models\Job;
use Modules\Job\Models\FailedJob;
use Modules\Job\Models\Task;
use Modules\Job\Models\Result;

class JobReportService
{
    public function generateQueueReport(array $options = []): string
    {
        try {
            $data = $this->prepareQueueData($options);

            $html = view('job::pdf.queue-system-report', [
                'data' => $data,
                'options' => $options,
                'generatedAt' => now(),
                'reportId' => $this->generateReportId(),
            ])->render();

            $html2pdf = new Html2Pdf('P', 'A4', 'it', true, 'UTF-8', [15, 20, 15, 20]);
            $html2pdf->setDefaultFont('Helvetica');
            $html2pdf->writeHTML($html);

            return $html2pdf->output('', 'S');

        } catch (Html2PdfException $e) {
            $html2pdf->clean();
            throw new JobReportException('Failed to generate queue report: ' . $e->getMessage());
        }
    }

    private function prepareQueueData(array $options): array
    {
        $monitor = app(QueueMonitorService::class);

        return [
            'queue_statistics' => $this->getQueueStatistics($options),
            'health_status' => $monitor->getHealthStatus(),
            'job_history' => $this->getJobHistory($options),
            'performance_metrics' => $this->getPerformanceMetrics($options),
            'failed_jobs_analysis' => $this->getFailedJobsAnalysis($options),
            'recommendations' => $this->generateRecommendations($options),
        ];
    }

    private function getQueueStatistics(array $options): array
    {
        $query = Job::query();

        if (isset($options['queue_filter'])) {
            $query->whereIn('queue_name', $options['queue_filter']);
        }

        if (isset($options['period'])) {
            $query->whereBetween('created_at', $options['period']);
        }

        $jobs = $query->get();

        return [
            'total_jobs' => $jobs->count(),
            'by_queue' => $jobs->groupBy('queue_name')
                           ->map(fn($group) => [
                               'count' => $group->count(),
                               'pending' => $group->whereNull('reserved_at')->count(),
                               'processing' => $group->whereNotNull('reserved_at')->count(),
                               'failed' => $group->where('attempts', '>', 0)->count(),
                           ]),
            'by_status' => [
                'pending' => $jobs->whereNull('reserved_at')->count(),
                'processing' => $jobs->whereNotNull('reserved_at')->count(),
                'failed' => $jobs->where('attempts', '>', 0)->count(),
            ],
            'avg_attempts' => round($jobs->avg('attempts'), 2),
            'max_attempts' => $jobs->max('attempts'),
        ];
    }

    private function getPerformanceMetrics(array $options): array
    {
        $query = Result::query();

        if (isset($options['period'])) {
            $query->whereBetween('created_at', $options['period']);
        }

        $results = $query->get();

        return [
            'total_executions' => $results->count(),
            'successful_executions' => $results->where('status', 'success')->count(),
            'failed_executions' => $results->where('status', 'failed')->count(),
            'success_rate' => $results->count() > 0
                ? round(($results->where('status', 'success')->count() / $results->count()) * 100, 2)
                : 0,
            'avg_execution_time' => round($results->avg('execution_time'), 2),
            'max_execution_time' => $results->max('execution_time'),
            'min_execution_time' => $results->min('execution_time'),
            'memory_usage' => [
                'avg' => round($results->avg('memory_usage') / 1024 / 1024, 2), // MB
                'max' => round($results->max('memory_usage') / 1024 / 1024, 2), // MB
            ],
        ];
    }

    private function getFailedJobsAnalysis(array $options): array
    {
        $query = FailedJob::query();

        if (isset($options['period'])) {
            $query->whereBetween('failed_at', $options['period']);
        }

        $failedJobs = $query->get();

        return [
            'total_failed' => $failedJobs->count(),
            'by_queue' => $failedJobs->groupBy('queue')
                              ->map(fn($group) => $group->count()),
            'by_exception' => $failedJobs->groupBy('exception')
                                ->map(fn($group) => $group->count()),
            'by_job_class' => $failedJobs->map(fn($job) => json_decode($job->payload, true)['displayName'] ?? 'Unknown')
                                ->groupBy(fn($name) => $name)
                                ->map(fn($group) => $group->count()),
            'retry_rate' => $this->calculateRetryRate($failedJobs),
        ];
    }

    private function generateRecommendations(array $options): array
    {
        $recommendations = [];

        $stats = $this->getQueueStatistics($options);
        $performance = $this->getPerformanceMetrics($options);

        // Queue size recommendations
        foreach ($stats['by_queue'] as $queue => $data) {
            if ($data['pending'] > 1000) {
                $recommendations[] = [
                    'type' => 'queue_size',
                    'priority' => 'high',
                    'message' => "Queue '{$queue}' has {$data['pending']} pending jobs. Consider adding more workers.",
                    'action' => 'Scale queue workers',
                ];
            }
        }

        // Failure rate recommendations
        if ($performance['success_rate'] < 90) {
            $recommendations[] = [
                'type' => 'success_rate',
                'priority' => 'high',
                'message' => "Success rate is {$performance['success_rate']}%. Review failing jobs.",
                'action' => 'Investigate job failures',
            ];
        }

        // Performance recommendations
        if ($performance['avg_execution_time'] > 30) {
            $recommendations[] = [
                'type' => 'performance',
                'priority' => 'medium',
                'message' => "Average execution time is {$performance['avg_execution_time']}s. Consider optimization.",
                'action' => 'Optimize slow jobs',
            ];
        }

        return $recommendations;
    }
}
```

### 2. Performance Report Service

```php
class PerformanceReportService
{
    public function generatePerformanceReport(array $options = []): string
    {
        try {
            $data = $this->preparePerformanceData($options);

            $html = view('job::pdf.performance-report', [
                'data' => $data,
                'options' => $options,
                'generatedAt' => now(),
            ])->render();

            $html2pdf = new Html2Pdf('L', 'A4', 'it', true, 'UTF-8', [15, 20, 15, 20]); // Landscape for charts
            $html2pdf->setDefaultFont('Helvetica');
            $html2pdf->writeHTML($html);

            return $html2pdf->output('', 'S');

        } catch (Html2PdfException $e) {
            $html2pdf->clean();
            throw new JobReportException('Failed to generate performance report: ' . $e->getMessage());
        }
    }

    private function preparePerformanceData(array $options): array
    {
        return [
            'execution_trends' => $this->getExecutionTrends($options),
            'job_type_performance' => $this->getJobTypePerformance($options),
            'hourly_distribution' => $this->getHourlyDistribution($options),
            'resource_usage' => $this->getResourceUsage($options),
        ];
    }

    private function getExecutionTrends(array $options): array
    {
        $query = Result::query();

        if (isset($options['date_range'])) {
            $query->whereBetween('created_at', $options['date_range']);
        }

        return $query->selectRaw('DATE(created_at) as date, COUNT(*) as total, SUM(CASE WHEN status = "success" THEN 1 ELSE 0 END) as successful')
                  ->groupBy('date')
                  ->orderBy('date')
                  ->get()
                  ->toArray();
    }

    private function getJobTypePerformance(array $options): array
    {
        $query = Result::query();

        if (isset($options['job_types'])) {
            $query->whereIn('job_type', $options['job_types']);
        }

        if (isset($options['date_range'])) {
            $query->whereBetween('created_at', $options['date_range']);
        }

        return $query->selectRaw('job_type, COUNT(*) as total, AVG(execution_time) as avg_time, MAX(execution_time) as max_time')
                  ->groupBy('job_type')
                  ->orderBy('avg_time', 'desc')
                  ->get()
                  ->toArray();
    }
}
```

---

## 📄 Template PDF

### 1. Queue System Report Template

```blade
{{-- resources/views/pdf/queue-system-report.blade.php --}}
<page backtop="20mm" backbottom="20mm" backleft="25mm" backright="25mm">
    <page_header>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 60%;">
                    <h1 style="font-size: 16pt; margin: 0; color: #2c3e50;">
                        Queue System Report
                    </h1>
                    <p style="font-size: 10pt; margin: 3mm 0 0 0; color: #7f8c8d;">
                        Report ID: {{ $reportId }}
                    </p>
                </td>
                <td style="width: 40%; text-align: right; font-size: 9pt;">
                    Generated: {{ $generatedAt->format('d/m/Y H:i') }}<br>
                    Period: {{ $options['period']['start']->format('d/m/Y') }} -
                            {{ $options['period']['end']->format('d/m/Y') }}
                </td>
            </tr>
        </table>
        <div style="border-bottom: 2px solid #2c3e50; margin-top: 5mm;"></div>
    </page_header>

    <!-- Health Status -->
    <div style="margin: 15mm 0;">
        <h2 style="font-size: 14pt; color: #2c3e50; margin-bottom: 8mm;">System Health</h2>

        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 50%; padding: 8mm; background-color: {{ $data['health_status'] == 'healthy' ? '#d4edda' : ($data['health_status'] == 'warning' ? '#fff3cd' : '#f8d7da') }}; border: 1px solid #dee2e6;">
                    <div style="font-size: 18pt; font-weight: bold; text-align: center; color: #2c3e50;">
                        {{ ucfirst($data['health_status']) }}
                    </div>
                    <div style="font-size: 10pt; text-align: center; color: #7f8c8d;">
                        System Status
                    </div>
                </td>
                <td style="width: 50%; padding: 8mm; background-color: #f8f9fa; border: 1px solid #dee2e6;">
                    <div style="font-size: 18pt; font-weight: bold; text-align: center; color: #2c3e50;">
                        {{ $data['queue_statistics']['total_jobs'] }}
                    </div>
                    <div style="font-size: 10pt; text-align: center; color: #7f8c8d;">
                        Total Jobs
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Queue Statistics -->
    <div style="margin: 15mm 0;">
        <h2 style="font-size: 14pt; color: #2c3e50; margin-bottom: 8mm;">Queue Statistics</h2>

        <table style="width: 100%; border-collapse: collapse;">
            <tr style="background-color: #e9ecef;">
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 10pt; text-align: left;">
                    Queue
                </th>
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 10pt; text-align: center;">
                    Total
                </th>
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 10pt; text-align: center;">
                    Pending
                </th>
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 10pt; text-align: center;">
                    Processing
                </th>
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 10pt; text-align: center;">
                    Failed
                </th>
            </tr>
            @foreach($data['queue_statistics']['by_queue'] as $queue => $stats)
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt;">
                    {{ $queue }}
                </td>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: center;">
                    {{ $stats['count'] }}
                </td>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: center;">
                    {{ $stats['pending'] }}
                </td>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: center;">
                    {{ $stats['processing'] }}
                </td>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: center;">
                    {{ $stats['failed'] }}
                </td>
            </tr>
            @endforeach
        </table>
    </div>

    <!-- Performance Metrics -->
    <div style="margin: 15mm 0;">
        <h2 style="font-size: 14pt; color: #2c3e50; margin-bottom: 8mm;">Performance Metrics</h2>

        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 33%; padding: 8mm; background-color: #f8f9fa; border: 1px solid #dee2e6; vertical-align: top;">
                    <div style="font-size: 16pt; font-weight: bold; text-align: center; color: #2c3e50;">
                        {{ $data['performance_metrics']['success_rate'] }}%
                    </div>
                    <div style="font-size: 9pt; text-align: center; color: #7f8c8d;">
                        Success Rate
                    </div>
                </td>
                <td style="width: 33%; padding: 8mm; background-color: #f8f9fa; border: 1px solid #dee2e6; vertical-align: top;">
                    <div style="font-size: 16pt; font-weight: bold; text-align: center; color: #2c3e50;">
                        {{ $data['performance_metrics']['avg_execution_time'] }}s
                    </div>
                    <div style="font-size: 9pt; text-align: center; color: #7f8c8d;">
                        Avg Execution Time
                    </div>
                </td>
                <td style="width: 33%; padding: 8mm; background-color: #f8f9fa; border: 1px solid #dee2e6; vertical-align: top;">
                    <div style="font-size: 16pt; font-weight: bold; text-align: center; color: #2c3e50;">
                        {{ $data['performance_metrics']['memory_usage']['avg'] }}MB
                    </div>
                    <div style="font-size: 9pt; text-align: center; color: #7f8c8d;">
                        Avg Memory Usage
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Recommendations -->
    <div style="margin: 15mm 0;">
        <h2 style="font-size: 14pt; color: #2c3e50; margin-bottom: 8mm;">Recommendations</h2>

        @foreach($data['recommendations'] as $recommendation)
        <div style="margin-bottom: 8mm; padding: 8mm; background-color: #f8f9fa; border-left: 4px solid {{ $recommendation['priority'] == 'high' ? '#e74c3c' : '#f39c12' }};">
            <div style="font-size: 11pt; font-weight: bold; margin-bottom: 3mm;">
                {{ $recommendation['message'] }}
            </div>
            <div style="font-size: 9pt; color: #7f8c8d;">
                Action: {{ $recommendation['action'] }} | Priority: {{ $recommendation['priority'] }}
            </div>
        </div>
        @endforeach
    </div>

    <page_footer>
        <table style="width: 100%; font-size: 8pt; color: #7f8c8d;">
            <tr>
                <td style="width: 50%;">
                    Job Module Report - Generated by PTVX System
                </td>
                <td style="width: 50%; text-align: right;">
                    Page [[page_cu]] of [[page_nb]]
                </td>
            </tr>
        </table>
    </page_footer>
</page>
```

### 2. Performance Report Template

```blade
{{-- resources/views/pdf/performance-report.blade.php --}}
<page orientation="L" backtop="15mm" backbottom="15mm" backleft="20mm" backright="20mm">
    <page_header>
        <h1 style="font-size: 14pt; text-align: center; color: #2c3e50;">
            Job Performance Report
        </h1>
    </page_header>

    <div style="margin: 10mm 0;">
        <!-- Job Type Performance Table -->
        <h2 style="font-size: 12pt; margin-bottom: 5mm;">Job Type Performance</h2>

        <table style="width: 100%; border-collapse: collapse; font-size: 8pt;">
            <tr style="background-color: #e9ecef;">
                <th style="border: 1px solid #dee2e6; padding: 3mm; text-align: left;">Job Type</th>
                <th style="border: 1px solid #dee2e6; padding: 3mm; text-align: center;">Total</th>
                <th style="border: 1px solid #dee2e6; padding: 3mm; text-align: center;">Avg Time (s)</th>
                <th style="border: 1px solid #dee2e6; padding: 3mm; text-align: center;">Max Time (s)</th>
                <th style="border: 1px solid #dee2e6; padding: 3mm; text-align: center;">Success Rate</th>
            </tr>
            @foreach($data['job_type_performance'] as $job)
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 2mm;">{{ $job['job_type'] }}</td>
                <td style="border: 1px solid #dee2e6; padding: 2mm; text-align: center;">{{ $job['total'] }}</td>
                <td style="border: 1px solid #dee2e6; padding: 2mm; text-align: center;">{{ round($job['avg_time'], 2) }}</td>
                <td style="border: 1px solid #dee2e6; padding: 2mm; text-align: center;">{{ round($job['max_time'], 2) }}</td>
                <td style="border: 1px solid #dee2e6; padding: 2mm; text-align: center;">
                    {{ round(($job['successful'] / $job['total']) * 100, 1) }}%
                </td>
            </tr>
            @endforeach
        </table>
    </div>

    <page_footer>
        <table style="width: 100%; font-size: 7pt; color: #7f8c8d;">
            <tr>
                <td style="width: 50%;">
                    Performance Report - Job Module
                </td>
                <td style="width: 50%; text-align: right;">
                    Page [[page_cu]] of [[page_nb]]
                </td>
            </tr>
        </table>
    </page_footer>
</page>
```

---

## 🔧 Filament Integration

### 1. Queue Report Action

```php
<?php

namespace Modules\Job\Filament\Actions;

use Filament\Actions\Action;
use Modules\Job\Actions\GenerateQueueReportAction;

class ExportQueueReportAction extends Action
{
    public static function make(string $name = 'export_queue_report'): static
    {
        return parent::make($name)
            ->label('Export Queue Report')
            ->icon('heroicon-o-document-arrow-down')
            ->color('primary')
            ->action(function (array $data) {
                $pdf = app(GenerateQueueReportAction::class)->execute([
                    'period' => [
                        'start' => \Carbon\Carbon::parse($data['start_date']),
                        'end' => \Carbon\Carbon::parse($data['end_date']),
                    ],
                    'include_sections' => $data['sections'] ?? [],
                    'queue_filter' => $data['queues'] ?? [],
                ]);

                return response()->streamDownload(function () use ($pdf) {
                    echo $pdf;
                }, "queue_report_{$data['start_date']}_to_{$data['end_date']}.pdf");
            })
            ->form([
                \Filament\Forms\Components\DatePicker::make('start_date')
                    ->label('Start Date')
                    ->required()
                    ->default(now()->subDay()),

                \Filament\Forms\Components\DatePicker::make('end_date')
                    ->label('End Date')
                    ->required()
                    ->default(now()),

                \Filament\Forms\Components\CheckboxList::make('sections')
                    ->label('Include Sections')
                    ->options([
                        'statistics' => 'Queue Statistics',
                        'health_status' => 'Health Status',
                        'job_history' => 'Job History',
                        'performance_metrics' => 'Performance Metrics',
                    ])
                    ->default(['statistics', 'health_status', 'performance_metrics']),

                \Filament\Forms\Components\CheckboxList::make('queues')
                    ->label('Queue Filter')
                    ->options([
                        'default' => 'Default Queue',
                        'high' => 'High Priority Queue',
                        'low' => 'Low Priority Queue',
                        'notifications' => 'Notifications Queue',
                    ])
                    ->default(['default', 'high', 'low']),
            ]);
    }
}
```

### 2. Performance Report Action

```php
class ExportPerformanceReportAction extends Action
{
    public static function make(string $name = 'export_performance_report'): static
    {
        return parent::make($name)
            ->label('Export Performance Report')
            ->icon('heroicon-o-chart-bar')
            ->color('success')
            ->action(function (array $data) {
                $pdf = app(GeneratePerformanceReportAction::class)->execute([
                    'date_range' => [
                        'start' => \Carbon\Carbon::parse($data['start_date']),
                        'end' => \Carbon\Carbon::parse($data['end_date']),
                    ],
                    'job_types' => $data['job_types'] ?? [],
                    'include_charts' => $data['include_charts'] ?? false,
                    'include_failures' => $data['include_failures'] ?? true,
                ]);

                return response()->streamDownload(function () use ($pdf) {
                    echo $pdf;
                }, "performance_report_{$data['start_date']}_to_{$data['end_date']}.pdf");
            })
            ->form([
                \Filament\Forms\Components\DatePicker::make('start_date')
                    ->label('Start Date')
                    ->required()
                    ->default(now()->subWeek()),

                \Filament\Forms\Components\DatePicker::make('end_date')
                    ->label('End Date')
                    ->required()
                    ->default(now()),

                \Filament\Forms\Components\CheckboxList::make('job_types')
                    ->label('Job Types')
                    ->options([
                        'ProcessDataJob' => 'Data Processing',
                        'SendEmailJob' => 'Email Sending',
                        'GenerateReportJob' => 'Report Generation',
                        'ImportDataJob' => 'Data Import',
                    ]),

                \Filament\Forms\Components\Toggle::make('include_charts')
                    ->label('Include Charts')
                    ->default(true),

                \Filament\Forms\Components\Toggle::make('include_failures')
                    ->label('Include Failures Analysis')
                    ->default(true),
            ]);
    }
}
```

---

## 🧪 Testing

### 1. Unit Tests

```php
<?php

namespace Modules\Job\Tests\Unit;

use Tests\TestCase;
use Modules\Job\Services\JobReportService;
use Modules\Job\Models\Job;
use Modules\Job\Models\FailedJob;

class JobReportTest extends TestCase
{
    /** @test */
    public function it_generates_queue_report()
    {
        // Create test data
        Job::factory()->count(100)->create();
        FailedJob::factory()->count(10)->create();

        $service = app(JobReportService::class);
        $pdfContent = $service->generateQueueReport([
            'period' => [
                'start' => now()->subDay(),
                'end' => now(),
            ]
        ]);

        $this->assertStringStartsWith('%PDF', $pdfContent);
        $this->assertGreaterThan(2000, strlen($pdfContent));
        $this->assertStringContainsString('Queue System Report', $pdfContent);
        $this->assertStringContainsString('System Health', $pdfContent);
    }

    /** @test */
    public function it_includes_performance_metrics()
    {
        Job::factory()->count(50)->create();

        $service = app(JobReportService::class);
        $pdfContent = $service->generateQueueReport([
            'include_sections' => ['performance_metrics'],
        ]);

        $this->assertStringStartsWith('%PDF', $pdfContent);
        $this->assertStringContainsString('Performance Metrics', $pdfContent);
    }

    /** @test */
    public function it_handles_large_datasets_efficiently()
    {
        // Create large dataset
        Job::factory()->count(5000)->create();

        $startTime = microtime(true);

        $service = app(JobReportService::class);
        $pdfContent = $service->generateQueueReport();

        $duration = microtime(true) - $startTime;

        // Should generate within reasonable time
        $this->assertLessThan(10, $duration);
        $this->assertStringStartsWith('%PDF', $pdfContent);
    }
}
```

### 2. Feature Tests

```php
/** @test */
public function admin_can_export_queue_report()
{
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this->actingAs($admin)
                    ->post('/job/export-queue-report', [
                        'start_date' => now()->subDay()->format('Y-m-d'),
                        'end_date' => now()->format('Y-m-d'),
                        'sections' => ['statistics', 'health_status'],
                        'queues' => ['default', 'high'],
                    ]);

    $response->assertSuccessful();
    $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
}
```

---

## 📊 Performance Optimization

### 1. Caching Strategy

```php
class JobReportService
{
    public function generateCachedQueueReport(array $options = []): string
    {
        $cacheKey = 'job_queue_report_' . md5(json_encode([
            'options' => $options,
            'last_job' => Job::max('updated_at'),
            'last_failed' => FailedJob::max('failed_at'),
        ]));

        return Cache::remember($cacheKey, 1800, function () use ($options) { // 30 minutes
            return $this->generateQueueReport($options);
        });
    }
}
```

### 2. Memory Management

```php
private function optimizeForLargeReports($query)
{
    // Use chunking for large datasets
    $query->chunk(500, function ($jobs) {
        // Process in chunks
    });

    // Limit data for PDF
    return $query->limit(2000)->get();
}
```

---

## 🚀 Error Handling

```php
public function generateWithErrorHandling(array $options = []): string
{
    try {
        return $this->generateQueueReport($options);

    } catch (Html2PdfException $e) {
        Log::error('Job PDF generation failed', [
            'error' => $e->getMessage(),
            'options' => $options,
        ]);

        // Generate simplified fallback
        return $this->generateFallbackReport($options);

    } catch (Exception $e) {
        Log::error('Unexpected error in job PDF generation', [
            'error' => $e->getMessage(),
        ]);

        throw new JobReportException('Failed to generate job report');
    }
}
```

---

## 📚 References

- [HTML2PDF Best Practices](../xot/docs/html2pdf-best-practices.md)
- [Job Module README](./readme.md)
- [Laravel Queue Documentation](https://laravel.com/docs/queues)
- [Filament Actions Documentation](https://filamentphp.com/docs/3.x/actions/overview)

---

**
**Version:** 1.0.0
**HTML2PDF Version:** 5.2.x
**PHPStan Level:** 10 ✅


<a id="lang-link-321cd99265"></a>

## lang link

Fonte `lang-link.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "lang link"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang link"
issues: []
discussions: []
status: draft
~~~

</details>

# Collegamento alle Traduzioni del Modulo Job

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../../../Lang/docs).

Consulta la documentazione delle traduzioni:
- [Introduzione alle Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-a.md#introduction-f90b081e51)
- [Struttura delle Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-d.md#structure-762facfb81)
- [Gestione dei File di Lingua](../../lang/docs/module_lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../../../Lang/docs).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](../../../chart/docs/lang-link.md)
* [lang-link.md](../../../reporting/docs/lang-link.md)
* [lang-link.md](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#lang-link-321cd99265)
* [lang-link.md](../../../xot/docs/lang-link.md)
* [lang-link.md](../../../dental/docs/lang-link.md)
* [lang-link.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#lang-link-321cd99265)
* [lang-link.md](../../../ui/docs/lang-link.md)
* [lang-link.md](../../../job/docs/lang-link.md)
* [lang-link.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
* [lang-link.md](../../Tenant/docs/lang-link.md)
* [lang-link.md](../../../../Activity/docs/wiki/reference/raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
* [lang-link.md](../../../patient/docs/lang-link.md)
* [lang-link.md](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-c.md#lang-link-321cd99265)
# Collegamento alle Traduzioni del Modulo Job

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../../../Lang/docs).

Consulta la documentazione delle traduzioni:

- [Introduzione alle Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-a.md#introduction-f90b081e51)
- [Struttura delle Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-d.md#structure-762facfb81)
- [Gestione dei File di Lingua](../../lang/docs/module_lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../../../Lang/docs).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Versione HEAD

### Collegamenti tra versioni di lang-link.md

- [lang-link.md](../../../chart/docs/lang-link.md)
- [lang-link.md](../../../reporting/docs/lang-link.md)
- [lang-link.md](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
- [lang-link.md](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#lang-link-321cd99265)
- [lang-link.md](../../../xot/docs/lang-link.md)
- [lang-link.md](../../../dental/docs/lang-link.md)
- [lang-link.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#lang-link-321cd99265)
- [lang-link.md](../../../ui/docs/lang-link.md)
- [lang-link.md](../../../job/docs/lang-link.md)
- [lang-link.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
- [lang-link.md](../../Tenant/docs/lang-link.md)
- [lang-link.md](../../../../Activity/docs/wiki/reference/raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
- [lang-link.md](../../../patient/docs/lang-link.md)
- [lang-link.md](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-c.md#lang-link-321cd99265)

## Versione Incoming

La versione incoming coincide con la versione HEAD ed eredita gli stessi collegamenti e linee guida.


<a id="lang-link-26a01fd54d"></a>

## lang link

Fonte `lang_link.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "lang link"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang link"
issues: []
discussions: []
status: draft
~~~

</details>

# Collegamento alle Traduzioni del Modulo Job

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../../../Lang/docs).

Consulta la documentazione delle traduzioni:

- [Introduzione alle Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-a.md#introduction-f90b081e51)
- [Struttura delle Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-d.md#structure-762facfb81)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../../../Lang/docs).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Versione HEAD

### Collegamenti tra versioni di lang-link.md

- [lang-link.md](../../../Chart/docs/lang-link.md)
- [lang-link.md](../../../Reporting/docs/lang-link.md)
- [lang-link.md](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
- [lang-link.md](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#lang-link-321cd99265)
- [lang-link.md](../../../Xot/docs/lang-link.md)
- [lang-link.md](../../../Dental/docs/lang-link.md)
- [lang-link.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#lang-link-321cd99265)
- [lang-link.md](../../../UI/docs/lang-link.md)
- [lang-link.md](raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
- [lang-link.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#lang-link-321cd99265)
- [lang-link.md](../../Tenant/docs/lang-link.md)
- [lang-link.md](../../../../Activity/docs/wiki/reference/raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
- [lang-link.md](../../../Patient/docs/lang-link.md)
- [lang-link.md](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-c.md#lang-link-321cd99265)

## Versione Incoming

La versione incoming coincide con la versione HEAD ed eredita gli stessi collegamenti e linee guida.


<a id="laravel-13-upgrade-9bdb8658fb"></a>

## laravel 13 upgrade

Fonte `laravel-13-upgrade.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "laravel 13 upgrade"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "laravel 13 upgrade"
issues: []
discussions: []
status: draft
~~~

</details>

# Upgrade Laravel 13 - Job 🐄✨

## 🎯 Visione Architetturale
L'upgrade a Laravel 13 per il modulo **Job** non è un mero aggiornamento tecnico, ma un atto di purificazione zen. Seguendo i dettami della **Super Mucca**, ogni riga di codice è stata meditata per raggiungere la massima indipendenza.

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


<a id="launch-plan-022a725e18"></a>

## launch plan

Fonte `launch-plan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "launch plan"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "launch plan"
issues: []
discussions: []
status: draft
~~~

</details>

# Product Launch Plan: Job Module

## 🚀 Launch Overview
- **Launch Date:** Q2 2026
- **Launch Lead:** @CoreTeam

## 🎯 Launch Goals
- Deploy stable version of Job Module.


<a id="links-53870392a0"></a>

## links

Fonte `links.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "links"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "links"
issues: []
discussions: []
status: draft
~~~

</details>

https://betterprogramming.pub/laravel-fail-retry-or-delay-a-queued-job-from-itself-41e0bb14440c


https://www.section.io/engineering-education/managing-queues-beanstalkd/


https://www.honeybadger.io/blog/job-queues-and-workers-in-laravel-apps/


https://websolutionstuff.com/post/laravel-9-cron-job-task-scheduling-tutorial  !!


 php artisan queue:listen --queue=sendemail



 https://github.com/brendt/aggregate.stitcher.io/tree/v2/app/Jobs  !!!!


<a id="merge-conflict-files-list-28bba57276"></a>

## merge conflict files list

Fonte `merge-conflict-files-list.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "merge conflict files list"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "merge conflict files list"
issues: []
discussions: []
module: theme
topic: merge-conflict-files-list
canonical: ../../../Themes/docs/shared-components/merge-conflict-files-list.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/merge-conflict-files-list.md


<a id="merge-conflicts-list-f2fe391da4"></a>

## merge conflicts list

Fonte `merge-conflicts-list.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "merge conflicts list"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "merge conflicts list"
issues: []
discussions: []
module: theme
topic: merge-conflicts-list
canonical: ../../../Themes/docs/shared-components/merge-conflicts-list.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/merge-conflicts-list.md


<a id="metodi-duplicati-analisi-job-a7a8d25dc5"></a>

## metodi duplicati analisi

Fonte `metodi-duplicati-analisi-job.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "metodi duplicati analisi"
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "metodi duplicati analisi"
issues: []
discussions: []
module: Job
topic: METODI_DUPLICATI_ANALISI
tags: [metodi-duplicati, refactoring]
canonical: ../../../Themes/One/docs/shared-components/METODI_DUPLICATI_ANALISI.md
status: stub
~~~

</details>

# Metodi Duplicati: Analisi Job

Elenco dei metodi duplicati (cross-file e cross-modulo) che coinvolgono il modulo **Job**, estratti dal report globale generato da `/tmp/metodi_duplicati_domain_report.md`.

## Metodo: `via` (14 occorrenze)

**Moduli coinvolti:** Job, Notify, Progressioni, Ptv, User

**File in Job:**

- `./laravel/Modules/Job/app/Notifications/TaskCompleted.php`

[Riflessione: Presente in 5 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `before` (14 occorrenze)

**Moduli coinvolti:** Activity, Gdpr, Job, Lang, Media, Performance, Progressioni, Setting, Sigma, Tenant, UI, User, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/Policies/JobBasePolicy.php`

[Riflessione: Presente in 13 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `getWidgets` (13 occorrenze)

**Moduli coinvolti:** IndennitaCondizioniLavoro, Job, Ptv, Sigma, User, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Resources/JobManagerResource.php`
- `./laravel/Modules/Job/app/Filament/Resources/JobResource.php`
- `./laravel/Modules/Job/app/Filament/Resources/JobsWaitingResource.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `getHeaderWidgets` (13 occorrenze)

**Moduli coinvolti:** Job, Media, Notify, Ptv, UI, User, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Pages/JobStatus.php`
- `./laravel/Modules/Job/app/Filament/Resources/JobsWaitingResource/Pages/ListJobsWaiting.php`
- `./laravel/Modules/Job/app/Filament/Resources/JobsWaitingResource/Pages/ListJobsWaitings.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `user` (10 occorrenze)

**Moduli coinvolti:** Activity, Job, Rating, User, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/TaskComment.php`

[Riflessione: Presente in 5 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `toMail` (10 occorrenze)

**Moduli coinvolti:** Job, Notify, Progressioni, Ptv, User

**File in Job:**

- `./laravel/Modules/Job/app/Notifications/TaskCompleted.php`

[Riflessione: Presente in 5 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `validate` (9 occorrenze)

**Moduli coinvolti:** IndennitaResponsabilita, Job, Pdnd, Progressioni, UI, User

**File in Job:**

- `./laravel/Modules/Job/app/Rules/Corn.php`

[Riflessione: Presente in 6 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `getActions` (9 occorrenze)

**Moduli coinvolti:** IndennitaResponsabilita, Job, Progressioni, Rating

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Columns/ActionGroup.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ActionGroup.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `failed` (8 occorrenze)

**Moduli coinvolti:** DbForge, Job, Notify, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/JobBatch.php`

[Riflessione: Presente in 4 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `status` (7 occorrenze)

**Moduli coinvolti:** Job, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/Job.php`
- `./laravel/Modules/Job/app/Models/JobManager.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `rules` (6 occorrenze)

**Moduli coinvolti:** Job, Media, Performance, Progressioni, Sigma

**File in Job:**

- `./laravel/Modules/Job/app/Http/Requests/ScheduleRequest.php`

[Riflessione: Presente in 5 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `removeTeamMember` (6 occorrenze)

**Moduli coinvolti:** Job, User

**File in Job:**

- `./laravel/Modules/Job/app/Models/Policies/FailedJobPolicy.php`
- `./laravel/Modules/Job/app/Models/Policies/JobBatchPolicy.php`
- `./laravel/Modules/Job/app/Models/Policies/JobPolicy.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `destroy` (6 occorrenze)

**Moduli coinvolti:** Job, Performance, Progressioni, Sigma, User

**File in Job:**

- `./laravel/Modules/Job/app/Contracts/TaskInterface.php`

[Riflessione: Presente in 5 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `broadcastOn` (6 occorrenze)

**Moduli coinvolti:** IndennitaResponsabilita, Job, User, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Events/BroadcastingEvent.php`
- `./laravel/Modules/Job/app/Events/PrivateEvent.php`
- `./laravel/Modules/Job/app/Events/PublicEvent.php`

[Riflessione: Presente in 4 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `addTeamMember` (6 occorrenze)

**Moduli coinvolti:** Job, User

**File in Job:**

- `./laravel/Modules/Job/app/Models/Policies/FailedJobPolicy.php`
- `./laravel/Modules/Job/app/Models/Policies/JobBatchPolicy.php`
- `./laravel/Modules/Job/app/Models/Policies/JobPolicy.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `updateTeamMember` (5 occorrenze)

**Moduli coinvolti:** Job, User

**File in Job:**

- `./laravel/Modules/Job/app/Models/Policies/FailedJobPolicy.php`
- `./laravel/Modules/Job/app/Models/Policies/JobBatchPolicy.php`
- `./laravel/Modules/Job/app/Models/Policies/JobPolicy.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `messages` (5 occorrenze)

**Moduli coinvolti:** IndennitaResponsabilita, Job, Media, Progressioni

**File in Job:**

- `./laravel/Modules/Job/app/Http/Requests/ScheduleRequest.php`

[Riflessione: Presente in 4 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `getCards` (5 occorrenze)

**Moduli coinvolti:** Job, Ptv, UI

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Resources/JobManagerResource/Widgets/JobStatsOverview.php`
- `./laravel/Modules/Job/app/Filament/Resources/JobResource/Widgets/JobStatsOverview.php`
- `./laravel/Modules/Job/app/Filament/Resources/JobsWaitingResource/Widgets/JobsWaitingOverview.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `withValue` (4 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Columns/ScheduleArguments.php`
- `./laravel/Modules/Job/app/Filament/Columns/ScheduleOptions.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ScheduleArguments.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ScheduleOptions.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `updated` (4 occorrenze)

**Moduli coinvolti:** Activity, Job, Performance, Ptv

**File in Job:**

- `./laravel/Modules/Job/app/Observers/ScheduleObserver.php`

[Riflessione: Presente in 4 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `task` (4 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Models/Frequency.php`
- `./laravel/Modules/Job/app/Models/Parameter.php`
- `./laravel/Modules/Job/app/Models/Result.php`
- `./laravel/Modules/Job/app/Models/TaskComment.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `scopeActive` (4 occorrenze)

**Moduli coinvolti:** Job, Notify, Sigma, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/Schedule.php`

[Riflessione: Presente in 4 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `getTags` (4 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Columns/ScheduleArguments.php`
- `./laravel/Modules/Job/app/Filament/Columns/ScheduleOptions.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ScheduleArguments.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ScheduleOptions.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `getTable` (4 occorrenze)

**Moduli coinvolti:** Job, User, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/Job.php`

[Riflessione: Metodo getter/setter: possibile trait o interfaccia condivisa]

---

## Metodo: `begin` (4 occorrenze)

**Moduli coinvolti:** Job, Media, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Widgets/ClockWidget.php`
- `./laravel/Modules/Job/app/Filament/Widgets/QueueListenWidget.php`

[Riflessione: Presente in 3 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `created` (3 occorrenze)

**Moduli coinvolti:** Activity, Job, User

**File in Job:**

- `./laravel/Modules/Job/app/Observers/ScheduleObserver.php`

[Riflessione: Presente in 3 moduli diversi: forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `clearCache` (3 occorrenze)

**Moduli coinvolti:** Job, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Observers/ScheduleObserver.php`
- `./laravel/Modules/Job/app/Services/ScheduleService.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `artisan` (3 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Pages/JobStatus.php`
- `./laravel/Modules/Job/app/Http/Livewire/Job/Status.php`
- `./laravel/Modules/Job/app/Http/Livewire/Schedule/Status.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `try` (2 occorrenze)

**Moduli coinvolti:** Job, Notify

**File in Job:**

- `./laravel/Modules/Job/app/Http/Livewire/Broad.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `scopeInactive` (2 occorrenze)

**Moduli coinvolti:** Job, Xot

**File in Job:**

- `./laravel/Modules/Job/app/Models/Schedule.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `onValidationError` (2 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Resources/ScheduleResource/Pages/CreateSchedule.php`
- `./laravel/Modules/Job/app/Filament/Resources/ScheduleResource/Pages/EditSchedule.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `formatArrayTags` (2 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Columns/ScheduleArguments.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ScheduleArguments.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `filterEmptyTags` (2 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Columns/ScheduleArguments.php`
- `./laravel/Modules/Job/app/Filament/Tables/Columns/ScheduleArguments.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `deleted` (2 occorrenze)

**Moduli coinvolti:** Activity, Job

**File in Job:**

- `./laravel/Modules/Job/app/Observers/ScheduleObserver.php`

[Riflessione: Presente in 2 moduli: valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `beginStream` (2 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Widgets/ClockWidget.php`
- `./laravel/Modules/Job/app/Filament/Widgets/QueueListenWidget.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Metodo: `beginProcess` (2 occorrenze)

**Moduli coinvolti:** Job

**File in Job:**

- `./laravel/Modules/Job/app/Filament/Widgets/ClockWidget.php`
- `./laravel/Modules/Job/app/Filament/Widgets/QueueListenWidget.php`

[Riflessione: Duplicato interno al modulo Job: valutare estrazione in trait di modulo o classe base]

---

## Riflessioni per Job

- **Totale metodi duplicati che coinvolgono Job:** 36
- **Di cui cross-modulo:** 27
- **Di cui interni al modulo:** 9

### Pattern di riflessione

- **refactoring in trait/classe base/helper:** 28 metodi
- **altro:** 8 metodi

### Moduli con maggiori duplicazioni incrociate

- **User:** 27 metodi in comune
- **Notify:** 21 metodi in comune
- **Xot:** 20 metodi in comune
- **Progressioni:** 8 metodi in comune
- **Ptv:** 7 metodi in comune
- **Performance:** 7 metodi in comune
- **IndennitaResponsabilita:** 7 metodi in comune
- **Media:** 6 metodi in comune
- **Activity:** 5 metodi in comune
- **Sigma:** 5 metodi in comune

---
_Report generato automaticamente: fonte: `/tmp/metodi_duplicati_domain_report.md`_


<a id="metodi-duplicati-analisi-aba23186d4"></a>

## metodi duplicati analisi

Fonte `metodi-duplicati-analisi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "metodi duplicati analisi"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "metodi duplicati analisi"
issues: []
discussions: []
module: theme
topic: metodi-duplicati-analisi
canonical: ../../../Themes/docs/shared-components/duplicate-methods-analysis-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/duplicate-methods-analysis-Modules.md


<a id="module-analysis-987766f69c"></a>

## module analysis

Fonte `module-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "module analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "module analysis"
issues: []
discussions: []
status: draft
~~~

</details>

# Job Module - Comprehensive Analysis

## Module Overview
**Module Name**: Job
**Type**: Queue & Job Processing Module
**Status**: ✅ Active
**Framework**: Laravel 12.x + Filament 4.x
**Queue System**: Laravel Queue with multiple drivers
**Language**: Multi-language (IT/EN/DE)

## Purpose
The Job module provides comprehensive queue and background job processing:

- Background job execution and management
- Queue monitoring and administration
- Scheduled job and task management
- Job failure handling and retry mechanisms
- Performance optimization for job processing
- Queue analytics and monitoring
- Integration with other modules for async operations

## Architecture
- **Job System**: Laravel queue implementation with multiple drivers
- **Monitoring**: Queue and job performance monitoring
- **Scheduling**: Task scheduling and cron-like functionality
- **Filament Interface**: Job monitoring and administration dashboard
- **Failure Handling**: Job failure detection and retry mechanisms

## Current Implementation Status
### ✅ Fully Implemented Features
- Queue job processing system
- Job monitoring and administration
- Multiple queue driver support
- Job failure and retry handling
- Scheduled task management
- Filament-based job administration
- Multi-language support (IT/EN/DE)
- Performance monitoring
- PHPStan compliance improvements

### ⚠️ Partially Implemented Features
- Advanced queue performance analytics
- Complex job dependency management
- Performance optimization for high-volume queues
- Advanced job prioritization patterns

### ❌ Missing Features
- Real-time job monitoring dashboard
- Advanced queue analytics and insights
- Job performance <nome progetto>ion
- Automated queue scaling
- Advanced job scheduling patterns
- Job dependency visualization
- Advanced failure analysis and debugging
- Integration with external monitoring systems
- Automated queue optimization
- Advanced queue security features

## Integration with Other Modules
- **Quaeris**: Background PDF generation and report processing
- **Limesurvey**: Survey data processing jobs
- **Notify**: Notification queue management
- **Media**: Media processing jobs
- **Xot**: Base job infrastructure
- **Filament**: Job monitoring interface

## Critical Dependencies
- Xot module (for base classes)
- Laravel queue system
- Queue drivers (database, redis, etc.)
- Filament 4.x (monitoring interface)
- Database for job storage

## Key Metrics
| Aspect | Status | Details |
|--------|--------|---------|
| **Queue Drivers** | ✅ Multiple | Database, Redis support |
| **Monitoring** | ✅ Basic | Job tracking system |
| **Scheduling** | ✅ Included | Task scheduling |
| **Failure Handling** | ✅ Complete | Retry mechanisms |
| **Admin Interface** | ✅ Filament | Management dashboard |
| **Performance** | ⚠️ Optimizing | Ongoing improvements |

## Future Enhancements
- Real-time monitoring
- Advanced analytics
- Automated scaling
- Job dependency management
- Performance <nome progetto>ion
- Advanced debugging tools
- External system integration
- Queue optimization
- Security enhancements
- Workflow management


<a id="module-job-c98bd115fc"></a>

## module job

Fonte `module-job.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "module job"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "module job"
issues: []
discussions: []
module: theme
topic: module-job
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="multi-org-sync-laraxot-provtv-95a6ff3265"></a>

## Sincronizzazione multi-organizzazione (laraxot + provtv)

Fonte `multi-org-sync-laraxot-provtv.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "multi org sync laraxot provtv"
issues: []
discussions: []
title: "Sincronizzazione multi-organizzazione (laraxot + provtv)"
type: concept
tags: [git, sync, multi-org, laraxot, provtv, quality-gates]
created: "2026-07-21"
updated: "2026-07-29"
related:
  - "../../../bashscripts/tools/prompts/02-gitmodules-sync.md"
status: draft
~~~

</details>

# Sincronizzazione multi-organizzazione (laraxot + provtv)

## Cosa è stato fatto

Questo repository è tracciato da due remote GitHub (`laraxot` = org upstream canonica,
`provtv` = org operativa del progetto ptvx). Il 2026-07-21 è stata eseguita una
sincronizzazione completa seguendo `bashscripts/tools/prompts/02-gitmodules-sync.md`:
fetch di tutti i remote, quality gates (PHPStan L10, PHPMD), risincronizzazione dopo ogni modifica.

## Problemi riscontrati e risolti

- **Clone shallow**: il repo era stato clonato con storia troncata, causando push
  respinti (`did not receive expected object`). Fix: `git fetch --unshallow` su tutti i remote.
- **Storie scollegate ("unrelated histories")**: alcuni repo avevano un branch `dev`
  remoto rigenerato senza antenato comune con la storia locale. Risolto con
  `git merge --allow-unrelated-histories`, verificando caso per caso i conflitti
  "add/add" (nella maggior parte dei casi contenuto identico, differenze reali
  risolte a mano confrontando i diff).

  è andato perso (404 anche su laraxot, remote canonico). Non risolvibile da
  CLI: serve intervento amministrativo su `provtv` (disabilitare l'enforcement

## Regola per il futuro

Prima di un merge/rebase su questo repo, controllare sempre `git remote -v` e
sincronizzare **tutti** i remote elencati, non solo `origin`/`provtv`. Mai forzare
push distruttivi su storie scollegate: preferire `--allow-unrelated-histories` e
revisione manuale dei conflitti reali.

### Playbook push dual-remote (2026-07-22, canon UI)

Se `unpack failed` / `did not receive expected object` → `git push --no-thin`.
Se `unpack failed` / `did not receive expected object` → `git push --no-thin`.
Niente reset/squash/force: sempre forward-only.


### Caso User 2026-07-23 (unrelated)

`module_user_fila5`: `laraxot` tip `3ea7273a` (`0 0`); `provtv` **merge-base vuoto** → STOP (no merge/force).
Canon: [../User/docs/wiki/troubleshooting/git-push-dual-remote-unrelated.md](../../../../User/docs/wiki/reference/raccolta-strumenti.md#git-push-dual-remote-unrelated-2632fe1fef).
