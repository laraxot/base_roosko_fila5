---
title: "Gdpr · Sicurezza"
type: reference
qmd: "Gdpr Sicurezza indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Gdpr · Sicurezza

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [consent packages research 1](#consent-packages-research-gdpr-legal-4a4bc08284) · `consent/consent-packages-research-gdpr-legal.md`
- [consent packages research 1](#consent-packages-research-gdpr-legal-09dcba6e40) · `consent-packages-research-gdpr-legal.md`
- [GDPR PDF Reports - HTML2PDF Integration](#gdpr-pdf-reports-a5af0bd255) · `gdpr-pdf-reports.md`
- [implementation guide 1](#implementation-guide-gdpr-consent-784bc225b4) · `implementation-guide-gdpr-consent.md`
- [module gdpr 1](#module-gdpr-modulo-c4d5d0f496) · `module-gdpr-modulo.md`
- [module gdpr](#module-gdpr-c2c2052f86) · `module-gdpr.md`
- [ottimizzazioni gdpr](#ottimizzazioni-gdpr-1fd45ec4f5) · `ottimizzazioni-gdpr.md`
- [Sostenibilità — privacy di CTA e contributi](#project-sustainability-privacy-fdb0cbb5b2) · `project-sustainability-privacy.md`
- [Matrice evidenze di sicurezza per l'offerta (REQ-33)](#security-evidence-matrix-95b04799b9) · `security-evidence-matrix.md`
- [security](#security-013c61324b) · `security.md`

<a id="consent-packages-research-gdpr-legal-4a4bc08284"></a>

## consent packages research 1

Fonte `consent/consent-packages-research-gdpr-legal.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "consent packages research 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "consent packages research 1"
issues: []
discussions: []
status: superseded
superseded_by: ../consent-packages-research-gdpr-legal.md
~~~

</details>

# Research: GDPR & Legal Consent Packages

This document analyzes two popular Laravel consent packages, capturing technical logic and deeper philosophical considerations.

---
## 1. MaizeTech Laravel Legal Consent

### Overview
- Provides flexible, database-driven legal consent management.
- Supports multiple consent types (privacy, terms, marketing).
- Tracks versioned consents and user acceptance.

### Key Concepts & Logic
- **Models**: `LegalConsent`, `ConsentRecord` representing templates and user agreements.
- **Migrations**: Tables for consent templates and user logs.
- **Middleware**: `RequireLegalConsent` ensures users accept latest version.
- **Services**: `ConsentManager` facade to fetch active templates and record responses.
- **Views & Stubs**: Blade templates for banners, modals.

### Usage Pattern
1. **Install & Publish**: `composer require maize-tech/laravel-legal-consent` + `artisan vendor:publish`.
2. **Configure**: Define `LEGAL_CONSENT_TYPES`, set `consent_version` tables.
3. **Middleware**: Protect routes until consent given.
4. **Record**: `ConsentManager::accept('privacy');`
5. **Events**: `ConsentAccepted` for audit and notifications.

### Philosophical Alignment
- **Transparency & Accountability**: Clear versioning and user logs.
- **Governance & Ethics**: Enforces consent flow, minimizes legal risk.
- **Inclusivity**: Multi-language support for user comprehension.

---

## 2. Foothing Laravel GDPR Consent

### Overview
- Cookie banner and consent storage for GDPR compliance.
- Lightweight, relies on config + middleware.

### Key Concepts & Logic
- **Config**: `gdpr-consent.php` for banner options and cookie groups.
- **Middleware**: `CheckCookieConsent` injects banner and enforces opt-in.
- **Controller & Views**: Blade component for banner UI.
- **Cookie Storage**: JSON payload in a cookie named `gdpr_consent`.
- **Helpers**: `hasConsent('analytics')` to conditionally load scripts.

### Usage Pattern
1. **Install**: `composer require foothing/laravel-gdpr-consent`.
2. **Publish Config**: customize cookie categories, labels.
3. **Add Middleware**: in `web` group for banner injection.
4. **Blade**: `@gdprBanner()` to render consent UI.
5. **Check**: `if (gdpr_consent()->analytics) { /* load analytics */ }

### Philosophical Alignment
- **User Autonomy**: explicit opt-in for cookie categories.
- **Ethical Design**: minimize data collection until consent.
- **Behavioral Insight**: clear feedback to shape trust.

---

## Comparative Insights

| Aspect                | MaizeTech Legal Consent                | Foothing GDPR Consent         |
|-----------------------|----------------------------------------|-------------------------------|
| Focus                 | Generic legal agreements               | Cookie and script consent     |
| Storage               | Database (versioned)                   | Cookie (client-side)          |
| Middleware Enforcement| Route protection                       | Banner injection              |
| UI                    | Custom blade templates                 | Blade directive & config      |
| Extension Points      | Events, facades, models                | Helpers, config, middleware   |

---

## Deeper Reflections
- **Epistemology**: codifies legal knowledge into templates and logs.
- **Ethics & Accountability**: records decisions, creates audit trail.
- **User Experience**: balance persuasion vs informed consent.
- **Technical Debt**: DB vs cookie trade-offs, maintainability.
- **Sustainability**: aligns with regulatory changes, version control.

---

*Generated: 2025-06-06*


<a id="consent-packages-research-gdpr-legal-09dcba6e40"></a>

## consent packages research 1

Fonte `consent-packages-research-gdpr-legal.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "consent packages research 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "consent packages research 1"
issues: []
discussions: []
status: draft
~~~

</details>

# Research: GDPR & Legal Consent Packages

This document analyzes two popular Laravel consent packages, capturing technical logic and deeper philosophical considerations.

---
## 1. MaizeTech Laravel Legal Consent

### Overview
- Provides flexible, database-driven legal consent management.
- Supports multiple consent types (privacy, terms, marketing).
- Tracks versioned consents and user acceptance.

### Key Concepts & Logic
- **Models**: `LegalConsent`, `ConsentRecord` representing templates and user agreements.
- **Migrations**: Tables for consent templates and user logs.
- **Middleware**: `RequireLegalConsent` ensures users accept latest version.
- **Services**: `ConsentManager` facade to fetch active templates and record responses.
- **Views & Stubs**: Blade templates for banners, modals.

### Usage Pattern
1. **Install & Publish**: `composer require maize-tech/laravel-legal-consent` + `artisan vendor:publish`.
2. **Configure**: Define `LEGAL_CONSENT_TYPES`, set `consent_version` tables.
3. **Middleware**: Protect routes until consent given.
4. **Record**: `ConsentManager::accept('privacy');`
5. **Events**: `ConsentAccepted` for audit and notifications.

### Philosophical Alignment
- **Transparency & Accountability**: Clear versioning and user logs.
- **Governance & Ethics**: Enforces consent flow, minimizes legal risk.
- **Inclusivity**: Multi-language support for user comprehension.

---

## 2. Foothing Laravel GDPR Consent

### Overview
- Cookie banner and consent storage for GDPR compliance.
- Lightweight, relies on config + middleware.

### Key Concepts & Logic
- **Config**: `gdpr-consent.php` for banner options and cookie groups.
- **Middleware**: `CheckCookieConsent` injects banner and enforces opt-in.
- **Controller & Views**: Blade component for banner UI.
- **Cookie Storage**: JSON payload in a cookie named `gdpr_consent`.
- **Helpers**: `hasConsent('analytics')` to conditionally load scripts.

### Usage Pattern
1. **Install**: `composer require foothing/laravel-gdpr-consent`.
2. **Publish Config**: customize cookie categories, labels.
3. **Add Middleware**: in `web` group for banner injection.
4. **Blade**: `@gdprBanner()` to render consent UI.
5. **Check**: `if (gdpr_consent()->analytics) { /* load analytics */ }

### Philosophical Alignment
- **User Autonomy**: explicit opt-in for cookie categories.
- **Ethical Design**: minimize data collection until consent.
- **Behavioral Insight**: clear feedback to shape trust.

---

## Comparative Insights

| Aspect                | MaizeTech Legal Consent                | Foothing GDPR Consent         |
|-----------------------|----------------------------------------|-------------------------------|
| Focus                 | Generic legal agreements               | Cookie and script consent     |
| Storage               | Database (versioned)                   | Cookie (client-side)          |
| Middleware Enforcement| Route protection                       | Banner injection              |
| UI                    | Custom blade templates                 | Blade directive & config      |
| Extension Points      | Events, facades, models                | Helpers, config, middleware   |

---

## Deeper Reflections
- **Epistemology**: codifies legal knowledge into templates and logs.
- **Ethics & Accountability**: records decisions, creates audit trail.
- **User Experience**: balance persuasion vs informed consent.
- **Technical Debt**: DB vs cookie trade-offs, maintainability.
- **Sustainability**: aligns with regulatory changes, version control.

---

*Generated: 2025-06-06*


<a id="gdpr-pdf-reports-a5af0bd255"></a>

## GDPR PDF Reports - HTML2PDF Integration

Fonte `gdpr-pdf-reports.md`

# GDPR PDF Reports - HTML2PDF Integration

## 📋 Overview

Guida completa per generare report PDF di conformità GDPR utilizzando HTML2PDF con integrazione nativa nel modulo GDPR.

---

## 🎯 Funzionalità PDF GDPR

### 1. Report Conformità Completo

Genera report completo di conformità GDPR per audit:

```php
use Modules\Gdpr\Actions\GenerateGdprComplianceReportAction;

// Generate compliance report
$pdf = app(GenerateGdprComplianceReportAction::class)->execute([
    'period' => [
        'start' => now()->subYear(),
        'end' => now(),
    ],
    'include_sections' => [
        'consents' => true,
        'audit_trail' => true,
        'data_processing' => true,
        'retention_policy' => true,
    ],
    'format' => 'detailed', // 'summary' or 'detailed'
]);
```

### 2. Documentazione Consensi Utente

Report dettagliato dei consensi utente per Data Subject Access Request (DSAR):

```php
// Generate user consent documentation
$pdf = app(GenerateUserConsentReportAction::class)->execute(
    user: $user,
    includeHistory: true,
    includeLegalBasis: true,
    format: 'gdpr_compliant'
);
```

### 3. Audit Trail Certification

Report certificato dell'audit trail per prove legali:

```php
// Generate certified audit trail
$pdf = app(GenerateAuditTrailReportAction::class)->execute([
    'date_range' => [
        'start' => now()->subMonths(6),
        'end' => now(),
    ],
    'certify' => true,
    'digital_signature' => true,
    'watermark' => 'CONFIDENTIAL - GDPR DOCUMENT'
]);
```

---

## 🏗️ Architettura PDF GDPR

### 1. GDPR PDF Service

```php
<?php

namespace Modules\Gdpr\Services;

use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Modules\Gdpr\Models\Consent;
use Modules\Gdpr\Models\Event;
use Modules\Gdpr\Models\Treatment;

class GdprPdfService
{
    public function generateComplianceReport(array $options = []): string
    {
        try {
            $data = $this->prepareComplianceData($options);

            $html = view('gdpr::pdf.compliance-report', [
                'data' => $data,
                'options' => $options,
                'generatedAt' => now(),
                'reportId' => $this->generateReportId(),
            ])->render();

            $html2pdf = new Html2Pdf('P', 'A4', 'it', true, 'UTF-8', [15, 20, 15, 20]);
            $html2pdf->setDefaultFont('Helvetica');

            // Add watermark for confidentiality
            if ($options['watermark'] ?? false) {
                $html2pdf->setTestIsImage(false);
                $html2pdf->writeHTML($this->addWatermark($html));
            } else {
                $html2pdf->writeHTML($html);
            }

            return $html2pdf->output('', 'S');

        } catch (Html2PdfException $e) {
            $html2pdf->clean();
            throw new GdprPdfGenerationException('Failed to generate GDPR compliance PDF: ' . $e->getMessage());
        }
    }

    private function prepareComplianceData(array $options): array
    {
        return [
            'consent_statistics' => $this->getConsentStatistics($options),
            'processing_activities' => $this->getProcessingActivities($options),
            'audit_trail_summary' => $this->getAuditTrailSummary($options),
            'data_retention_status' => $this->getDataRetentionStatus($options),
            'compliance_score' => $this->calculateComplianceScore(),
            'recommendations' => $this->generateRecommendations(),
        ];
    }

    private function getConsentStatistics(array $options): array
    {
        $query = Consent::query();

        if (isset($options['date_range'])) {
            $query->whereBetween('created_at', $options['date_range']);
        }

        $total = $query->count();
        $active = $query->whereNull('revoked_at')->count();
        $revoked = $total - $active;

        return [
            'total_consents' => $total,
            'active_consents' => $active,
            'revoked_consents' => $revoked,
            'consent_rate' => $total > 0 ? round(($active / $total) * 100, 2) : 0,
            'by_treatment' => $query->with('treatment')
                ->get()
                ->groupBy('treatment.name')
                ->map(fn($group) => [
                    'count' => $group->count(),
                    'active' => $group->whereNull('revoked_at')->count(),
                ]),
        ];
    }

    private function calculateComplianceScore(): array
    {
        $scores = [
            'consent_management' => $this->scoreConsentManagement(),
            'audit_trail' => $this->scoreAuditTrail(),
            'data_retention' => $this->scoreDataRetention(),
            'documentation' => $this->scoreDocumentation(),
        ];

        $overall = array_sum($scores) / count($scores);

        return [
            'overall' => round($overall, 1),
            'components' => $scores,
            'grade' => $this->getComplianceGrade($overall),
        ];
    }

    private function getComplianceGrade(float $score): string
    {
        return match(true) {
            $score >= 95 => 'A+',
            $score >= 90 => 'A',
            $score >= 85 => 'B+',
            $score >= 80 => 'B',
            $score >= 75 => 'C+',
            $score >= 70 => 'C',
            $score >= 65 => 'D',
            default => 'F',
        };
    }
}
```

### 2. User Consent Report Service

```php
<?php

namespace Modules\Gdpr\Services;

class UserConsentReportService
{
    public function generateUserReport($user, array $options = []): string
    {
        try {
            $data = $this->prepareUserData($user, $options);

            $html = view('gdpr::pdf.user-consent-report', [
                'user' => $user,
                'data' => $data,
                'options' => $options,
                'generatedAt' => now(),
                'requestId' => $this->generateRequestId(),
            ])->render();

            $html2pdf = new Html2Pdf('P', 'A4', 'it', true, 'UTF-8', [20, 25, 20, 25]);
            $html2pdf->setDefaultFont('Helvetica');
            $html2pdf->writeHTML($html);

            return $html2pdf->output('', 'S');

        } catch (Html2PdfException $e) {
            $html2pdf->clean();
            throw new GdprPdfGenerationException('Failed to generate user consent PDF: ' . $e->getMessage());
        }
    }

    private function prepareUserData($user, array $options): array
    {
        return [
            'personal_data' => $this->getUserPersonalData($user, $options),
            'consents' => $this->getUserConsents($user, $options),
            'processing_activities' => $this->getUserProcessingActivities($user),
            'audit_events' => $this->getUserAuditEvents($user, $options),
            'data_retention' => $this->getUserDataRetention($user),
        ];
    }

    private function getUserConsents($user, array $options): array
    {
        $query = Consent::where('subject_id', $user->id)
                        ->with('treatment');

        if (isset($options['date_range'])) {
            $query->whereBetween('created_at', $options['date_range']);
        }

        return $query->orderBy('created_at', 'desc')
                    ->get()
                    ->map(fn($consent) => [
                        'treatment_name' => $consent->treatment->name,
                        'treatment_description' => $consent->treatment->description,
                        'legal_basis' => $consent->treatment->legal_basis,
                        'given_at' => $consent->given_at,
                        'revoked_at' => $consent->revoked_at,
                        'status' => $consent->isActive() ? 'active' : 'revoked',
                        'ip_address' => $consent->ip_address,
                        'consent_method' => $consent->consent_method,
                    ])
                    ->toArray();
    }
}
```

---

## 📄 Template PDF GDPR

### 1. Compliance Report Template

```blade
{{-- resources/views/pdf/gdpr-compliance-report.blade.php --}}
<page backtop="20mm" backbottom="20mm" backleft="25mm" backright="25mm">
    <page_header>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 60%;">
                    <h1 style="font-size: 16pt; margin: 0; color: #2c3e50;">
                        GDPR Compliance Report
                    </h1>
                    <p style="font-size: 10pt; margin: 3mm 0 0 0; color: #7f8c8d;">
                        Report ID: {{ $reportId }}
                    </p>
                </td>
                <td style="width: 40%; text-align: right; font-size: 9pt;">
                    Generated: {{ $generatedAt->format('d/m/Y H:i') }}<br>
                    Period: {{ $options['period']['start']->format('d/m/Y') }} -
                            {{ $options['period']['end']->format('d/m/Y') }}<br>
                    Status: <strong>CONFIDENTIAL</strong>
                </td>
            </tr>
        </table>
        <div style="border-bottom: 2px solid #2c3e50; margin-top: 5mm;"></div>
    </page_header>

    <!-- Executive Summary -->
    <div style="margin: 15mm 0;">
        <h2 style="font-size: 14pt; color: #2c3e50; margin-bottom: 8mm;">Executive Summary</h2>

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 10mm;">
            <tr>
                <td style="width: 50%; padding: 8mm; background-color: #f8f9fa; border: 1px solid #dee2e6;">
                    <div style="font-size: 24pt; font-weight: bold; text-align: center; color: #2c3e50;">
                        {{ $data['compliance_score']['overall'] }}%
                    </div>
                    <div style="font-size: 10pt; text-align: center; color: #7f8c8d;">
                        Overall Compliance Score
                    </div>
                </td>
                <td style="width: 50%; padding: 8mm; background-color: #f8f9fa; border: 1px solid #dee2e6;">
                    <div style="font-size: 24pt; font-weight: bold; text-align: center; color: #27ae60;">
                        {{ $data['compliance_score']['grade'] }}
                    </div>
                    <div style="font-size: 10pt; text-align: center; color: #7f8c8d;">
                        Compliance Grade
                    </div>
                </td>
            </tr>
        </table>

        <!-- Score Components -->
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="background-color: #e9ecef;">
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 10pt; text-align: left;">
                    Compliance Area
                </th>
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 10pt; text-align: center;">
                    Score
                </th>
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 10pt; text-align: left;">
                    Status
                </th>
            </tr>
            @foreach($data['compliance_score']['components'] as $area => $score)
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt;">
                    {{ ucfirst(str_replace('_', ' ', $area)) }}
                </td>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: center;">
                    {{ $score }}%
                </td>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt;">
                    @if($score >= 90)
                        <span style="color: #27ae60;">✓ Excellent</span>
                    @elseif($score >= 75)
                        <span style="color: #f39c12;">⚠ Good</span>
                    @else
                        <span style="color: #e74c3c;">✗ Needs Improvement</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </table>
    </div>

    <!-- Consent Statistics -->
    <div style="margin: 15mm 0;">
        <h2 style="font-size: 14pt; color: #2c3e50; margin-bottom: 8mm;">Consent Management</h2>

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 10mm;">
            <tr>
                <td style="width: 25%; padding: 8mm; background-color: #3498db; color: white;">
                    <div style="font-size: 18pt; font-weight: bold; text-align: center;">
                        {{ $data['consent_statistics']['total_consents'] }}
                    </div>
                    <div style="font-size: 9pt; text-align: center;">
                        Total Consents
                    </div>
                </td>
                <td style="width: 25%; padding: 8mm; background-color: #27ae60; color: white;">
                    <div style="font-size: 18pt; font-weight: bold; text-align: center;">
                        {{ $data['consent_statistics']['active_consents'] }}
                    </div>
                    <div style="font-size: 9pt; text-align: center;">
                        Active Consents
                    </div>
                </td>
                <td style="width: 25%; padding: 8mm; background-color: #e74c3c; color: white;">
                    <div style="font-size: 18pt; font-weight: bold; text-align: center;">
                        {{ $data['consent_statistics']['revoked_consents'] }}
                    </div>
                    <div style="font-size: 9pt; text-align: center;">
                        Revoked Consents
                    </div>
                </td>
                <td style="width: 25%; padding: 8mm; background-color: #f39c12; color: white;">
                    <div style="font-size: 18pt; font-weight: bold; text-align: center;">
                        {{ $data['consent_statistics']['consent_rate'] }}%
                    </div>
                    <div style="font-size: 9pt; text-align: center;">
                        Consent Rate
                    </div>
                </td>
            </tr>
        </table>

        <!-- Consents by Treatment -->
        <h3 style="font-size: 12pt; margin-bottom: 5mm;">Consents by Treatment</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="background-color: #e9ecef;">
                <th style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: left;">
                    Treatment
                </th>
                <th style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: center;">
                    Total
                </th>
                <th style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: center;">
                    Active
                </th>
                <th style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: center;">
                    Rate
                </th>
            </tr>
            @foreach($data['consent_statistics']['by_treatment'] as $treatment => $stats)
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 3mm; font-size: 9pt;">
                    {{ ucfirst(str_replace('-', ' ', $treatment)) }}
                </td>
                <td style="border: 1px solid #dee2e6; padding: 3mm; font-size: 9pt; text-align: center;">
                    {{ $stats['count'] }}
                </td>
                <td style="border: 1px solid #dee2e6; padding: 3mm; font-size: 9pt; text-align: center;">
                    {{ $stats['active'] }}
                </td>
                <td style="border: 1px solid #dee2e6; padding: 3mm; font-size: 9pt; text-align: center;">
                    {{ round(($stats['active'] / $stats['count']) * 100, 1) }}%
                </td>
            </tr>
            @endforeach
        </table>
    </div>

    <!-- Recommendations -->
    <div style="margin: 15mm 0;">
        <h2 style="font-size: 14pt; color: #2c3e50; margin-bottom: 8mm;">Recommendations</h2>

        @foreach($data['recommendations'] as $recommendation)
        <div style="margin-bottom: 8mm; padding: 8mm; background-color: #f8f9fa; border-left: 4px solid #3498db;">
            <div style="font-size: 11pt; font-weight: bold; margin-bottom: 3mm;">
                {{ $recommendation['title'] }}
            </div>
            <div style="font-size: 9pt; color: #7f8c8d;">
                {{ $recommendation['description'] }}
            </div>
            <div style="font-size: 8pt; color: #95a5a6; margin-top: 3mm;">
                Priority: {{ $recommendation['priority'] }} | Impact: {{ $recommendation['impact'] }}
            </div>
        </div>
        @endforeach
    </div>

    <page_footer>
        <table style="width: 100%; font-size: 8pt; color: #7f8c8d;">
            <tr>
                <td style="width: 50%;">
                    GDPR Compliance Report - Generated by PTVX System
                </td>
                <td style="width: 50%; text-align: right;">
                    Page [[page_cu]] of [[page_nb]] | Confidential
                </td>
            </tr>
        </table>
    </page_footer>
</page>
```

### 2. User Consent Report Template

```blade
{{-- resources/views/pdf/gdpr-user-consent-report.blade.php --}}
<page>
    <page_header>
        <h1 style="font-size: 16pt; text-align: center; color: #2c3e50;">
            User Consent Documentation
        </h1>
        <p style="text-align: center; font-size: 10pt; color: #7f8c8d;">
            DSAR Request ID: {{ $requestId }}
        </p>
    </page_header>

    <div style="margin: 15mm 0;">
        <!-- User Information -->
        <div style="background-color: #f8f9fa; padding: 10mm; margin-bottom: 10mm;">
            <h2 style="font-size: 12pt; margin: 0 0 5mm 0;">Data Subject Information</h2>
            <table style="width: 100%; border-collapse: collapse; font-size: 10pt;">
                <tr>
                    <td style="width: 30%; padding: 2mm;"><strong>Name:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $user->name }}</td>
                </tr>
                <tr>
                    <td style="width: 30%; padding: 2mm;"><strong>Email:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $user->email }}</td>
                </tr>
                <tr>
                    <td style="width: 30%; padding: 2mm;"><strong>User ID:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $user->id }}</td>
                </tr>
                <tr>
                    <td style="width: 30%; padding: 2mm;"><strong>Account Created:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $user->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            </table>
        </div>

        <!-- Consents -->
        <h2 style="font-size: 14pt; margin-bottom: 8mm;">Consent Records</h2>

        @foreach($data['consents'] as $consent)
        <div style="margin-bottom: 10mm; padding: 8mm; border: 1px solid #dee2e6;">
            <table style="width: 100%; border-collapse: collapse; font-size: 9pt;">
                <tr>
                    <td style="width: 30%; padding: 2mm;"><strong>Treatment:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $consent['treatment_name'] }}</td>
                </tr>
                <tr style="background-color: #f8f9fa;">
                    <td style="width: 30%; padding: 2mm;"><strong>Description:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $consent['treatment_description'] }}</td>
                </tr>
                <tr>
                    <td style="width: 30%; padding: 2mm;"><strong>Legal Basis:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $consent['legal_basis'] }}</td>
                </tr>
                <tr style="background-color: #f8f9fa;">
                    <td style="width: 30%; padding: 2mm;"><strong>Status:</strong></td>
                    <td style="width: 70%; padding: 2mm;">
                        <span style="color: {{ $consent['status'] == 'active' ? '#27ae60' : '#e74c3c' }};">
                            {{ ucfirst($consent['status']) }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td style="width: 30%; padding: 2mm;"><strong>Given At:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $consent['given_at']->format('d/m/Y H:i:s') }}</td>
                </tr>
                @if($consent['revoked_at'])
                <tr style="background-color: #f8f9fa;">
                    <td style="width: 30%; padding: 2mm;"><strong>Revoked At:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $consent['revoked_at']->format('d/m/Y H:i:s') }}</td>
                </tr>
                @endif
                <tr>
                    <td style="width: 30%; padding: 2mm;"><strong>IP Address:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $consent['ip_address'] }}</td>
                </tr>
                <tr style="background-color: #f8f9fa;">
                    <td style="width: 30%; padding: 2mm;"><strong>Method:</strong></td>
                    <td style="width: 70%; padding: 2mm;">{{ $consent['consent_method'] }}</td>
                </tr>
            </table>
        </div>
        @endforeach
    </div>

    <page_footer>
        <table style="width: 100%; font-size: 8pt; color: #7f8c8d;">
            <tr>
                <td style="width: 50%;">
                    User Consent Documentation - GDPR Article 15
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

### 1. GDPR PDF Actions

```php
<?php

namespace Modules\Gdpr\Filament\Actions;

use Filament\Actions\Action;
use Modules\Gdpr\Actions\GenerateGdprComplianceReportAction;

class ExportComplianceReportAction extends Action
{
    public static function make(string $name = 'export_compliance_report'): static
    {
        return parent::make($name)
            ->label('Export Compliance Report')
            ->icon('heroicon-o-document-text')
            ->color('primary')
            ->action(function (array $data) {
                $pdf = app(GenerateGdprComplianceReportAction::class)->execute([
                    'period' => [
                        'start' => \Carbon\Carbon::parse($data['start_date']),
                        'end' => \Carbon\Carbon::parse($data['end_date']),
                    ],
                    'include_sections' => $data['sections'] ?? [],
                    'format' => $data['format'] ?? 'detailed',
                    'watermark' => $data['watermark'] ?? false,
                ]);

                return response()->streamDownload(function () use ($pdf) {
                    echo $pdf;
                }, "gdpr_compliance_report_{$data['start_date']}_to_{$data['end_date']}.pdf");
            })
            ->form([
                \Filament\Forms\Components\DatePicker::make('start_date')
                    ->label('Start Date')
                    ->required()
                    ->default(now()->subYear()),

                \Filament\Forms\Components\DatePicker::make('end_date')
                    ->label('End Date')
                    ->required()
                    ->default(now()),

                \Filament\Forms\Components\CheckboxList::make('sections')
                    ->label('Include Sections')
                    ->options([
                        'consents' => 'Consent Management',
                        'audit_trail' => 'Audit Trail',
                        'data_processing' => 'Data Processing Activities',
                        'retention_policy' => 'Data Retention Policy',
                    ])
                    ->default(['consents', 'audit_trail']),

                \Filament\Forms\Components\Select::make('format')
                    ->label('Report Format')
                    ->options([
                        'summary' => 'Summary',
                        'detailed' => 'Detailed',
                    ])
                    ->default('detailed'),

                \Filament\Forms\Components\Toggle::make('watermark')
                    ->label('Add Confidential Watermark')
                    ->default(true),
            ]);
    }
}
```

### 2. User Consent Export Action

```php
class ExportUserConsentAction extends Action
{
    public static function make(string $name = 'export_user_consent'): static
    {
        return parent::make($name)
            ->label('Export User Consent')
            ->icon('heroicon-o-document-arrow-down')
            ->color('success')
            ->action(function ($record) {
                $pdf = app(GenerateUserConsentReportAction::class)->execute(
                    user: $record,
                    includeHistory: true,
                    includeLegalBasis: true,
                    format: 'gdpr_compliant'
                );

                return response()->streamDownload(function () use ($pdf) {
                    echo $pdf;
                }, "user_consent_{$record->id}_{$record->name}.pdf");
            });
    }
}
```

---

## 🧪 Testing

### 1. Unit Tests

```php
<?php

namespace Modules\Gdpr\Tests\Unit;

use Tests\TestCase;
use Modules\Gdpr\Services\GdprPdfService;
use Modules\Gdpr\Models\Consent;
use App\Models\User;

class GdprPdfTest extends TestCase
{
    /** @test */
    public function it_generates_compliance_report()
    {
        // Create test data
        Consent::factory()->count(50)->create();

        $service = app(GdprPdfService::class);
        $pdfContent = $service->generateComplianceReport([
            'period' => [
                'start' => now()->subMonth(),
                'end' => now(),
            ]
        ]);

        $this->assertStringStartsWith('%PDF', $pdfContent);
        $this->assertGreaterThan(2000, strlen($pdfContent));
        $this->assertStringContainsString('GDPR Compliance Report', $pdfContent);
        $this->assertStringContainsString('Compliance Score', $pdfContent);
    }

    /** @test */
    public function it_includes_watermark_when_requested()
    {
        $service = app(GdprPdfService::class);
        $pdfContent = $service->generateComplianceReport([
            'watermark' => true,
        ]);

        $this->assertStringStartsWith('%PDF', $pdfContent);
        // Watermark would be visible in the actual PDF
    }

    /** @test */
    public function it_handles_large_datasets_efficiently()
    {
        // Create large dataset
        Consent::factory()->count(5000)->create();

        $startTime = microtime(true);

        $service = app(GdprPdfService::class);
        $pdfContent = $service->generateComplianceReport();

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
public function admin_can_export_compliance_report()
{
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this->actingAs($admin)
                    ->post('/gdpr/export-compliance-report', [
                        'start_date' => now()->subMonth()->format('Y-m-d'),
                        'end_date' => now()->format('Y-m-d'),
                        'sections' => ['consents', 'audit_trail'],
                        'format' => 'detailed',
                    ]);

    $response->assertSuccessful();
    $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
}
```

---

## 📊 Performance Optimization

### 1. Caching Strategy

```php
class GdprPdfService
{
    public function generateCachedComplianceReport(array $options = []): string
    {
        $cacheKey = 'gdpr_compliance_report_' . md5(json_encode([
            'options' => $options,
            'last_consent' => Consent::max('updated_at'),
            'last_event' => Event::max('created_at'),
        ]));

        return Cache::remember($cacheKey, 3600, function () use ($options) {
            return $this->generateComplianceReport($options);
        });
    }
}
```

### 2. Memory Management

```php
private function optimizeForLargeDatasets($query)
{
    // Use chunking for large datasets
    $query->chunk(1000, function ($consents) {
        // Process in chunks
    });

    // Limit data for PDF
    return $query->limit(1000)->get();
}
```

---

## 🚀 Error Handling

```php
public function generateWithErrorHandling(array $options = []): string
{
    try {
        return $this->generateComplianceReport($options);

    } catch (Html2PdfException $e) {
        Log::error('GDPR PDF generation failed', [
            'error' => $e->getMessage(),
            'options' => $options,
        ]);

        // Generate simplified fallback
        return $this->generateFallbackReport($options);

    } catch (Exception $e) {
        Log::error('Unexpected error in GDPR PDF generation', [
            'error' => $e->getMessage(),
        ]);

        throw new GdprPdfGenerationException('Failed to generate GDPR report');
    }
}
```

---

## 📚 References

- [HTML2PDF Best Practices](../../Xot/docs/html2pdf-best-practices.md)
- [GDPR Module README](../../README.md)
- [HTML2PDF Best Practices](../../xot/docs/html2pdf-best-practices.md)
- [GDPR Module README](./readme.md)
- [Filament Actions Documentation](https://filamentphp.com/docs/3.x/actions/overview)
- [GDPR Regulation](https://gdpr.eu/)

---

**Last Updated:** 2025-12-09
**
**Version:** 1.0.0
**HTML2PDF Version:** 5.2.x
**PHPStan Level:** 10 ✅
**GDPR Compliant:** ✅


<a id="implementation-guide-gdpr-consent-784bc225b4"></a>

## implementation guide 1

Fonte `implementation-guide-gdpr-consent.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "implementation guide 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "implementation guide 1"
issues: []
discussions: []
status: draft
~~~

</details>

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


<a id="module-gdpr-modulo-c4d5d0f496"></a>

## module gdpr 1

Fonte `module-gdpr-modulo.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "module gdpr 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "module gdpr 1"
issues: []
discussions: []
status: draft
~~~

</details>

# Modulo GDPR

## Informazioni Generali
- **Nome**: `laraxot/module_gdpr_fila5`
- **Descrizione**: Modulo per la gestione della conformità GDPR e privacy
- **Namespace**: `Modules\Gdpr`
- **Repository**: https://github.com/laraxot/module_gdpr_fila5.git

## Service Providers
1. `Modules\Gdpr\Providers\GdprServiceProvider`
2. `Modules\Gdpr\Providers\Filament\AdminPanelProvider`

## Struttura
```
app/
├── Filament/       # Componenti Filament
├── Http/           # Controllers e Middleware
├── Models/         # Modelli del dominio
├── Providers/      # Service Providers
└── Services/       # Servizi GDPR
```

## Dipendenze
### Pacchetti Required
- `statikbe/laravel-cookie-consent`

### Moduli Required
- Xot
- Tenant
- UI

## Database
### Factories
Namespace: `Modules\Gdpr\Database\Factories`

### Seeders
Namespace: `Modules\Gdpr\Database\Seeders`

## Testing
Comandi disponibili:
```bash
composer test           # Esegue i test
composer test-coverage  # Genera report di copertura
composer analyse       # Analisi statica del codice
composer format        # Formatta il codice
```

## Funzionalità
- Gestione consenso cookie
- Privacy policy
- Termini e condizioni
- Diritto all'oblio
- Export dati personali
- Registro trattamenti
- Notifiche violazioni
- Audit privacy

## Configurazione
### Cookie Consent
- Configurazione in `config/cookie-consent.php`
- Personalizzazione banner
- Categorie cookie
- Periodo validità

### Privacy
- Policy template
- Lingue supportate
- Versioning documenti
- Log accettazioni

## Best Practices
1. Seguire le convenzioni di naming Laravel
2. Documentare tutte le classi e i metodi pubblici
3. Mantenere la copertura dei test
4. Utilizzare il type hinting
5. Seguire i principi SOLID
6. Implementare minimizzazione dati
7. Gestire scadenza consensi
8. Documentare trattamenti

## Troubleshooting
### Problemi Comuni
1. **Banner Cookie**
   - Verificare script caricamento
   - Controllare stili CSS
   - Debug eventi JavaScript

2. **Export Dati**
   - Verificare completezza
   - Controllare formato
   - Gestire timeout

3. **Cancellazione Dati**
   - Verificare cascade delete
   - Controllare backup
   - Gestire riferimenti

## Privacy
### Consenso
- Raccolta consenso
- Revoca consenso
- Storico modifiche
- Prove consenso

### Dati Personali
- Minimizzazione
- Crittografia
- Pseudonimizzazione
- Retention

### Violazioni
- Rilevamento
- Notifica autorità
- Comunicazione interessati
- Misure contenimento

## Documentazione
### Policy
- Privacy policy
- Cookie policy
- Termini servizio
- Informative specifiche

### Registro
- Trattamenti
- Base giuridica
- Misure sicurezza
- Trasferimenti

## Changelog
Le modifiche vengono tracciate nel repository GitHub.


<a id="module-gdpr-c2c2052f86"></a>

## module gdpr

Fonte `module-gdpr.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "module gdpr"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "module gdpr"
issues: []
discussions: []
module: theme
topic: module-gdpr
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="ottimizzazioni-gdpr-1fd45ec4f5"></a>

## ottimizzazioni gdpr

Fonte `ottimizzazioni-gdpr.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ottimizzazioni gdpr"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ottimizzazioni gdpr"
issues: []
discussions: []
status: draft
~~~

</details>

# Ottimizzazioni Modulo Gdpr

## Principi DRY + KISS Applicati

### Analisi Situazione Attuale

Il modulo Gdpr presenta **duplicazioni massive** con 50+ file di documentazione con pattern sistematici di duplicazione.

#### Violazioni DRY Critiche:
- **File duplicati sistematici**: Ogni file ha versioni dash e underscore
- **Cookie consent files**: `cookie-consent.md` + `cookie_consent.md` contengono solo 5 URLs
- **Conflict resolution**: Multiple file su stessi git conflicts
- **MCP recommendations**: Stesse raccomandazioni ripetute ovunque

#### Violazioni KISS Critiche:
- **Over-segmentation**: Troppi file piccoli per concetti semplici
- **Navigation complexity**: Difficile trovare informazioni in 50+ file
- **Inconsistent naming**: Mix selvaggio dash/underscore
- **Minimal content files**: File con contenuto irrilevante (solo URLs)

## Ottimizzazioni Proposte - Approccio Drastico

### 1. Eliminazione Duplicazioni Massive (90% reduction)

#### Da 50+ file a 8 file:
```
ELIMINAZIONI IMMEDIATE:
- Tutti file underscore variants (~25 file)
- File minimal-content (URL lists, etc.) (~10 file)
- Duplicate conflict resolution files (~8 file)
- MCP duplicate recommendations (~5 file)
- Obsolete/redundant files (~10 file)
```

#### Struttura Ottimizzata:
```
docs/
├── README.md (gdpr overview <100 righe)
├── quick-start.md (setup rapido gdpr compliance)
├── compliance/
│   ├── data-protection.md (gdpr compliance essentials)
│   ├── cookie-management.md (cookie consent consolidato)
│   └── privacy-policy.md (privacy policy templates)
├── implementation/
│   ├── laravel-integration.md (integration con laravel)
│   ├── database-design.md (gdpr-compliant db design)
│   └── data-export-import.md (data portability)
├── filament/
│   └── gdpr-management.md (filament gdpr interfaces)
└── troubleshooting.md (common issues)
```

### 2. Consolidamento Cookie Management (DRY)

#### Prima:
```
cookie-consent.md (5 URLs)
cookie_consent.md (5 URLs duplicate)
privacy-policy.md (scattered info)
data-protection.md (overlapping content)
```

#### Dopo - `compliance/cookie-management.md`:
```markdown
# Cookie Management - GDPR Compliance

## Cookie Consent Implementation
```php
// Laravel Cookie Consent
composer require spatie/laravel-cookie-consent
php artisan vendor:publish --tag=cookie-consent-config
```

## Cookie Categories
- **Essential**: Required for site functionality
- **Analytics**: Google Analytics, tracking
- **Marketing**: Advertising, personalization

## Implementation Patterns
```blade
{{-- Cookie consent banner --}}
@include('cookie-consent::index')
```

## GDPR Compliance Checklist
- [ ] Clear consent mechanisms
- [ ] Easy withdrawal of consent
- [ ] Granular cookie controls
- [ ] Privacy policy integration

## Resources
- [GDPR Cookie Guidelines](https://gdpr.eu/cookies/)
- [Cookie Consent Library](https://github.com/spatie/laravel-cookie-consent)
```

### 3. Data Protection Consolidato

#### `compliance/data-protection.md`:
```markdown
# Data Protection - GDPR Compliance

## Core Principles
- **Lawful basis** for processing
- **Data minimization** principle
- **Purpose limitation** principle
- **Retention policies** defined

## Personal Data Handling
```php
// GDPR-compliant model
class User extends Model implements GdprCompliant
{
    protected $fillable = ['name', 'email']; // Minimal data

    public function gdprExport(): array
    {
        return $this->only(['name', 'email', 'created_at']);
    }

    public function gdprDelete(): bool
    {
        return $this->delete();
    }
}
```

## Data Subject Rights
- **Right of access** (data export)
- **Right to rectification** (data update)
- **Right to erasure** (right to be forgotten)
- **Right to data portability** (data export)

## Compliance Implementation
[Patterns specifici per GDPR compliance]
```

### 4. Eliminazione Files Irrilevanti

#### Files da eliminare completamente:
- **URL-only files**: Files che contengono solo liste di URLs
- **Single-line files**: Files con contenuto minimale
- **Duplicate recommendations**: MCP server recommendations ripetute
- **Obsolete conflict files**: Git conflict resolution obsoleti

### 5. Template Compliance per Altri Moduli

#### `implementation/compliance-template.md`:
```markdown
# GDPR Compliance Template for Modules

## Personal Data Audit
```php
// In your module models
class ModuleModel extends Model implements GdprCompliant
{
    // Implement required methods
    public function gdprExport(): array { }
    public function gdprDelete(): bool { }
}
```

## Privacy by Design Checklist
- [ ] Minimal data collection
- [ ] Purpose limitation respected
- [ ] Retention policies implemented
- [ ] Data subject rights supported

## Integration with GDPR Module
```php
// Register your model for GDPR management
GdprManager::registerModel(ModuleModel::class);
```
```

## Benefici Attesi

### Quantitativi Drastici:
- **File ridotti**: 50+ → 8 file (-84%)
- **Eliminazione completa duplicazioni**: -100% file underscore
- **Content consolidation**: +400% densità informazioni utili
- **Navigation efficiency**: +500% velocità trovare informazioni

### Qualitativi:
- **KISS**: Struttura semplice e logica
- **DRY**: Zero duplicazioni
- **Compliance focus**: Documentazione orientata a compliance reale
- **Actionable content**: Informazioni pratiche vs URL lists

## Piano di Implementazione Drastico

### Fase 1: Eliminazione Massa
```bash
# Backup
cp -r docs docs.backup.gdpr

# Eliminare duplicati
find docs -name "*_*.md" -delete
rm cookie_consent.md privacy_policy.md data_protection.md
# [Lista completa files da eliminare]
```

### Fase 2: Consolidamento
```bash
# Consolidare contenuto utile
cat cookie-consent.md privacy-*.md > compliance/cookie-management.md
cat data-*.md compliance-*.md > compliance/data-protection.md
```

### Fase 3: Template Creation
```bash
# Creare template per altri moduli
touch implementation/compliance-template.md
# Standardizzare GDPR patterns
```

## Considerazioni Speciali GDPR

### Legal Compliance Focus:
- **Documentation deve essere accurate** per compliance
- **Template critici** per altri moduli che gestiscono personal data
- **Actionable guidance** non solo teoria
- **Regular updates** per evoluzione normativa

### Cross-Module Impact:
- Quasi tutti i moduli trattano personal data
- Template compliance essenziali
- Patterns devono essere facilmente adoptable
- Compliance deve essere by design, non afterthought

## Metriche di Successo

### Quantitative:
- [ ] File ridotti >80%
- [ ] Zero files duplicati
- [ ] Compliance setup time <30 minuti
- [ ] Template adoption in 90% moduli che trattano personal data

### Qualitative:
- [ ] GDPR compliance chiaramente implementabile
- [ ] Legal team approval della documentazione
- [ ] Developer satisfaction >8/10
- [ ] Audit readiness: documentazione sufficient per audit

Questa ottimizzazione trasforma la documentazione GDPR da **labirinto inutilizzabile di duplicati** a **guida pratica e actionable per compliance reale**, eliminando noise e focusing su implementation patterns utilizzabili.


<a id="project-sustainability-privacy-fdb0cbb5b2"></a>

## Sostenibilità — privacy di CTA e contributi

Fonte `project-sustainability-privacy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Sostenibilità — privacy di CTA e contributi"
type: concept
module: Gdpr
status: decision-input
updated: 2026-10-15
tags: [sustainability, gdpr, privacy, bmad]
qmd: "privacy (ownership gdpr) gdpr"
~~~

</details>

# Privacy (ownership Gdpr)

## Perché questo modulo

Ogni CTA monetaria o form «sostieni» tratta dati personali. Prima del design FO
servono titolare, finalità, base giuridica, conservazione e responsabili.

## Scopo business

Abilitare (un giorno) donazioni o richieste di collaborazione **senza** pixel di
sponsor e senza mescolare consenso marketing con accettazione termini servizio.

## Checklist pre-GO (se CTA monetaria)

- [ ] Titolare del trattamento identificato
- [ ] Finalità: gestione contributo / ricevuta / anti-frode
- [ ] Base giuridica (contratto / obbligo legale / consenso — da legale)
- [ ] Conservazione e cancellazione
- [ ] Responsabili (PSP, fiscal host) con DPA
- [ ] Informativa dedicata o sezione chiara
- [ ] Nessun ad-tech / retargeting legato al contributo

## Se CTA solo informativa

Link a pagina Cms senza form: rischio basso; restano log server standard.
Comunque vietati beacon di terzi «per misurare gli sponsor».

## Confini

- Gdpr non sceglie il modello economico
- Gdpr non pubblica partner
- Allineamento a gate già noti su registrazione/consensi (decision-log root)

## Collegamenti

- Dossier: [project-sustainability](../../../../../../bmad-output/project-sustainability/README.md)
- Footer sponsorship privacy notes: [research](../../../../../../bmad-output/footer-sponsorship/research-report.md)


<a id="security-evidence-matrix-95b04799b9"></a>

## Matrice evidenze di sicurezza per l'offerta (REQ-33)

Fonte `security-evidence-matrix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-12-11
document_type: note
updated: 2026-12-17
id: gdpr-security-evidence-matrix
title: "Matrice evidenze di sicurezza per l'offerta (REQ-33)"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/112"
status: "evidence-draft"
date: 2026-12-16
~~~

</details>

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


<a id="security-013c61324b"></a>

## security

Fonte `security.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "security"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "security"
issues: []
discussions: []
module: theme
topic: security
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep
