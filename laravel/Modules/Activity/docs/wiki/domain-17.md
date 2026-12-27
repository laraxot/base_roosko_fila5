# domain-17

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-sicurezza.md`

---
title: "Activity · Sicurezza"
type: reference
qmd: "Activity Sicurezza indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Activity · Sicurezza

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Security Documentation](#security-f6ed156e4b) · `SECURITY.md`
- [docs archive policy — puntatore](#docs-archive-policy-722a700dca) · `docs-archive-policy.md`
- [html2pdf security: puntatore](#security-dec9d5b1ab) · `html2pdf/security.md`
- [Migration Policy](#migration-policy-79fd031a57) · `migration-policy.md`
- [Analisi Modelli, Factory e Seeder - Moduli Activity, Gdpr, Tenant, UI,  nome progetto , Xot](#modelli-factory-seeder-analisi-moduli-activity-gdpr-tenant-dad8cfef55) · `modelli-factory-seeder-analisi-moduli-activity-gdpr-tenant.md`
- [Root file policy](#root-file-policy-31f556973f) · `root-file-policy.md`
- [Security Documentation](#security-013c61324b) · `security.md`
- [Security Guide - Activity](#security-guide-0751018263) · `tasks/documentation/security-guide.md`
- [Security Alerts - Activity](#security-alerts-5dda5e4942) · `tasks/features/security-alerts.md`
- [Security Violation Detection - Activity](#security-violation-detection-9e36cb8f2a) · `tasks/features/security-violation-detection.md`

<a id="security-f6ed156e4b"></a>

## Security Documentation

Fonte `SECURITY.md`

# Security Documentation

## Security Overview

This document outlines security considerations, best practices, and compliance requirements for the Activity module.

## Security Standards

### 1. Input Validation

All external inputs must be validated using Laravel's built-in validation mechanisms:

```php
// Example: User input validation
public function store(Request $request)
{
    $validated = $request->validate([
        'activity_type' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string', 'max:1000'],
        'ip_address' => ['nullable', 'ip'],
    ]);
}
```

### 2. Authentication & Authorization

- **Authentication**: Use Laravel Sanctum for API authentication
- **Authorization**: Apply Blade directives `@role` and `@permission`
- **Session Security**: Implement CSRF protection, secure cookies

### 3. Data Protection

- **Encryption**: Encrypt sensitive data at rest
- **Logging**: Secure log files with proper permissions
- **Error Handling**: Prevent information leakage in error messages

### 4. Network Security

- **HTTPS**: Enforce HTTPS in production
- **Content Security Policy**: Implement CSP headers
- **Rate Limiting**: Prevent abuse with rate limiting

### 5. Compliance Requirements

- **GDPR**: Handle personal data according to GDPR
- **CCPA**: Comply with California Consumer Privacy Act
- **Data Retention**: Implement appropriate data retention policies

## Security Testing

### Security Tests
- Access control tests (`tests/security/AccessControlTest.php`)
- Authentication tests (`tests/security/AuthenticationTest.php`)
- Data encryption tests (`tests/security/DataEncryptionTest.php`)
- Vulnerability scanning tests (`tests/security/VulnerabilityScanTest.php`)

### Testing Commands
```bash
# Run security tests
cd /var/www/_bases/base_ptv_fila5/laravel/Modules/Activity
./vendor/bin/pest tests/security/

# Run security linting
./vendor/bin/phpinsights --severity=high
./vendor/bin/phpstan analyse --level=7
```

## Security Best Practices

### 1. Password Handling

- Never hardcode passwords (as identified in the audit)
- Use environment variables for secrets
- Implement strong password policies

### 2. Session Management

```php
// Secure session configuration
'session' => [
    'lifetime' => 120,
    'cookie' => 'secure',
    'http_only' => true,
    'same_site' => 'strict',
],
```

### 3. API Security

```php
// API security middleware
Route::middleware(['auth:sanctum'])->group(function () {
    // Secure API routes
});
```

### 4. File Upload Security

```php
// Secure file upload validation
'profile_image' => [
    'required',
    'image',
    'mimes:jpeg,png,jpg,gif',
    'max:2048', // 2MB max
],
```

## Incident Response

### Security Incident Workflow

1. **Detection**: Monitor logs and system alerts
2. **Containment**: Isolate affected systems
3. **Investigation**: Determine scope and impact
4. **Remediation**: Apply patches and fixes
5. **Recovery**: Restore systems safely
6. **Post-incident**: Review and improve

### Emergency Contacts

- **Security Team**: security@company.com
- **IT Support**: it-support@company.com
- **DevOps**: devops@company.com

## Documentation

### Security Documentation List

1. **Security Policy**: [`SECURITY-POLICY.md`](#security-policy)
2. **Vulnerability Management**: [`VULNERABILITY-MANAGEMENT.md`](#vulnerability-management)
3. **Compliance Documentation**: [`COMPLIANCE.md`](#compliance)
4. **Security Training**: [`SECURITY-TRAINING.md`](#security-training)

## Related Files

- [`phpstan.md`](#phpstan) - PHPStan security configuration
- [`CODE_QUALITY_ANALYSIS.md`](domain-29.md#code-quality-analysis-3c577cd1e6) - Code quality standards
- [`TESTING.md`](#testing) - Testing procedures


<a id="docs-archive-policy-722a700dca"></a>

## docs archive policy — puntatore

Fonte `docs-archive-policy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: docs archive policy — puntatore
type: reference
updated: 2026-05-21
~~~

</details>

# Docs archive policy (puntatore)

Policy globale: [../../../../docs/wiki/concepts/second-brain-continuous-improvement.md](../../../../docs/wiki/concepts/second-brain-continuous-improvement.md).

`docs/legacy/` è solo scratch locale; non fonte canonica. Vedi [module-docs-deduplication](../../../../docs/wiki/how-to/module-docs-deduplication.md).


<a id="security-dec9d5b1ab"></a>

## html2pdf security: puntatore

Fonte `html2pdf/security.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "html2pdf security: puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../Media/docs/html2pdf/security.md"
status: draft
tags: [docs, activity, html2pdf]
qmd: "html2pdf   security activity"
~~~

</details>

# Html2Pdf: security

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [security.md](../../../../Media/docs/wiki/reference/raccolta-sicurezza.md#security-dec9d5b1ab)


<a id="migration-policy-79fd031a57"></a>

## Migration Policy

Fonte `migration-policy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Migration Policy"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "migration policy activity"
~~~

</details>

# Migration Policy

Regola canonica di progetto: [`docs/wiki/concepts/no-legacy-folders-code.md`](../../../../docs/wiki/concepts/no-legacy-folders-code.md)
- vietate cartelle `Legacy/`, `Old/`, `Deprecated/`, `Archive/`, e in generale
qualunque albero parallelo per "codice vecchio" (anche `_bak/`, anche se il
guard automatico controlla solo i nomi espliciti `legacy|deprecated|archive|old`).
La logica: un albero parallelo raddoppia la superficie da mantenere e rende
ambiguo cosa sia la SSoT. La cronologia vive in Git, non in cartelle.

## Principi

1. **Una sola migration owner per modello**: tutte le modifiche consolidate nel file `create_*` più recente
2. **Niente prefissi `add_*`, `fix_*`, `update_*`**: usare sempre il pattern `create_*` con `XotBaseMigration`
3. **Mai cancellare**: i file obsoleti si marcano `.php.old`, stesso path, nessuna sottocartella
4. **Nessuna cartella `_bak/` / `archive/`**: è stata rimossa il 2026-07-12: i 7 file al suo interno
   duplicavano 4 migration ancora attive alla radice (il consolidamento non era mai avvenuto realmente).
   Tutti i file dismessi ora vivono in `database/migrations/`, stesso path, suffisso `.php.old`.

## Convenzione `.old`

- Il suffisso `.php.old` impedisce a Laravel di caricare il file (lo scanner cerca `*.php`)
- Il suffisso `.old` è auto-esplicativo per chiunque legga la directory
- Nessuna cartella `archive/`: i file restano dov'erano, solo disabilitati
- Canon attivo: `2026_06_10_141000_create_activity_table.php` (`XotBaseMigration`, consolida
  `add_attribute_changes` + `fix_causer` + `update_schema`)


<a id="modelli-factory-seeder-analisi-moduli-activity-gdpr-tenant-dad8cfef55"></a>

## Analisi Modelli, Factory e Seeder - Moduli Activity, Gdpr, Tenant, UI,  nome progetto , Xot

Fonte `modelli-factory-seeder-analisi-moduli-activity-gdpr-tenant.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Analisi Modelli, Factory e Seeder - Moduli Activity, Gdpr, Tenant, UI, <nome progetto>, Xot"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "analisi modelli, factory e seeder - moduli activity, gdpr, tenant, ui, <nome progetto>, xot activity"
~~~

</details>

# Analisi Modelli, Factory e Seeder - Moduli Activity, Gdpr, Tenant, UI, <nome progetto>, Xot

## Modulo Activity

### Modelli Attivi e Business Logic
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Activity** | ✅ ActivityFactory | ✅ ActivityDatabaseSeeder | Core - Log attività sistema |
| **Snapshot** | ✅ SnapshotFactory | ❌ | Core - Snapshot stati |
| **StoredEvent** | ✅ StoredEventFactory | ❌ | Core - Eventi archiviati |
| **BaseModel** | ❌ | ❌ | Abstract |
| **BaseActivity** | ❌ | ❌ | Abstract |
| **BaseSnapshot** | ❌ | ❌ | Abstract |
| **BaseStoredEvent** | ❌ | ❌ | Abstract |

### Modelli Obsoleti
- **BaseActivity.php.no** - 🗑️ File backup da rimuovere

### Seeder Mancanti
1. **SnapshotSeeder** - Per snapshot esempio
2. **StoredEventSeeder** - Per eventi archiviati

---

## Modulo Gdpr

### Modelli Attivi e Business Logic
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Consent** | ✅ ConsentFactory | ✅ GdprDatabaseSeeder | Core - Consensi GDPR |
| **Event** | ✅ EventFactory | ❌ | Core - Eventi privacy |
| **Profile** | ✅ ProfileFactory | ❌ | Core - Profili privacy |
| **Treatment** | ✅ TreatmentFactory | ❌ | Core - Trattamenti dati |
| **BaseModel** | ❌ | ❌ | Abstract |
| **BasePivot** | ❌ | ❌ | Abstract |
| **BaseMorphPivot** | ❌ | ❌ | Abstract |

### Seeder Mancanti
1. **EventSeeder** - Per eventi privacy
2. **ProfileSeeder** - Per profili privacy
3. **TreatmentSeeder** - Per trattamenti dati

---

## Modulo Tenant

### Modelli Attivi e Business Logic
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Domain** | ✅ DomainFactory | ✅ TenantDatabaseSeeder | Core - Domini tenant |
| **BaseModel** | ❌ | ❌ | Abstract |
| **BaseModelJsons** | ❌ | ❌ | Abstract |

### Modelli Obsoleti
- **tenant.php.no** - 🗑️ File disabilitato
- **Tenant.php.no** - 🗑️ File disabilitato

### Seeder Mancanti
Nessuno - Modulo minimale con solo Domain

---

## Modulo UI

### Modelli Attivi e Business Logic
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| Nessun modello presente | - | - | Modulo solo componenti UI |

### Note
Il modulo UI contiene solo componenti Blade e risorse frontend, nessun modello Eloquent.

---

## Modulo <nome progetto>

### Modelli Attivi e Business Logic
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **BaseModel** | ❌ | ❌ | Abstract |
| **BasePivot** | ❌ | ❌ | Abstract |

### Modelli Obsoleti
- **Patient.php.old** - 🗑️ Paziente specifico Modena (obsoleto)

### Factory Obsolete
- **PatientFactory.php.old** - 🗑️ Da rimuovere

### Seeder Obsoleti
- **PatientSeeder.php.old** - 🗑️ Da rimuovere
- **<nome progetto>DatabaseSeeder.php** - ✅ Mantiene struttura

### Note
Modulo specifico per Modena, attualmente non utilizzato attivamente.

---

## Modulo Xot

### Modelli Attivi e Business Logic
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Cache** | ✅ CacheFactory | ✅ XotDatabaseSeeder | System - Cache sistema |
| **CacheLock** | ✅ CacheLockFactory | ❌ | System - Lock cache |
| **Extra** | ✅ ExtraFactory | ❌ | System - Metadati extra |
| **Feed** | ✅ FeedFactory | ❌ | System - Feed RSS |
| **HealthCheckResultHistoryItem** | ✅ HealthCheckResultHistoryItemFactory | ❌ | System - Health check |
| **InformationSchemaTable** | ✅ InformationSchemaTableFactory | ❌ | System - Schema DB |
| **Log** | ✅ LogFactory | ❌ | System - Log sistema |
| **Module** | ✅ ModuleFactory | ❌ | System - Moduli |
| **PulseAggregate** | ✅ PulseAggregateFactory | ❌ | System - Metriche Pulse |
| **PulseEntry** | ✅ PulseEntryFactory | ❌ | System - Entry Pulse |
| **PulseValue** | ✅ PulseValueFactory | ❌ | System - Valori Pulse |
| **Session** | ✅ SessionFactory | ❌ | System - Sessioni |

### Modelli Base
- **BaseModel** - Abstract base
- **XotBaseModel** - Abstract base Xot
- **XotBaseUuidModel** - Abstract base UUID
- **BaseComment** - Abstract commenti
- **BaseExtra** - Abstract metadati
- **BaseMorphPivot** - Abstract pivot
- **BaseRating** - Abstract rating
- **BaseRatingMorph** - Abstract rating morph
- **BaseTreeModel** - Abstract tree

### Seeder Mancanti
1. **CacheLockSeeder** - Per lock cache
2. **ExtraSeeder** - Per metadati
3. **FeedSeeder** - Per feed RSS
4. **HealthCheckSeeder** - Per health check
5. **LogSeeder** - Per log sistema
6. **ModuleSeeder** - Per moduli
7. **PulseSeeder** - Per metriche Pulse
8. **SessionSeeder** - Per sessioni

---

## Riepilogo Generale

### Totale Modelli Analizzati
- **<nome progetto>**: 20 modelli attivi, 7 obsoleti
- **<nome progetto>**: 20 modelli attivi, 7 obsoleti
- **User**: 35+ modelli attivi
- **Geo**: 12 modelli attivi, 1 obsoleto
- **Media**: 4 modelli attivi
- **Notify**: 10 modelli attivi, 4 file backup
- **Job**: 15 modelli attivi, 2 disabilitati
- **Lang**: 6 modelli, 2 file backup
- **Cms**: 9 modelli
- **Activity**: 6 modelli, 1 backup
- **Gdpr**: 7 modelli
- **Tenant**: 3 modelli, 2 obsoleti
- **UI**: 0 modelli (solo componenti)
- **<nome progetto>**: 2 modelli base, 1 obsoleto
- **Xot**: 12+ modelli sistema, molti base abstract

### Factory Coverage
- **✅ Completa**: Tutti i modelli attivi hanno factory
- **❌ Mancanti**: Nessuna factory mancante per modelli concreti

### Seeder Coverage
- **✅ Parziale**: Molti seeder principali presenti
- **❌ Mancanti**: ~50 seeder da creare per copertura completa

### Azioni Prioritarie
1. **Pulizia file obsoleti**: ~15 file .old, .no, .up, .fixed da rimuovere
2. **Creazione seeder mancanti**: ~50 seeder da implementare
3. **Validazione PHPStan**: Tutti i file factory livello 9
4. **Documentazione**: Aggiornare documentazione moduli

### Moduli Critici per Business Logic
1. **<nome progetto>** - Core sanitario ✅ Completo
1. **<nome progetto>** - Core sanitario ✅ Completo
2. **User** - Autenticazione ✅ Completo
3. **Notify** - Comunicazioni ✅ Completo
4. **Media** - File management ✅ Completo
5. **Geo** - Localizzazione ✅ Completo

### Moduli di Supporto
1. **Job** - Processing asincrono ✅ Completo
2. **Lang** - Traduzioni ✅ Completo
3. **Cms** - Contenuti ✅ Completo
4. **Activity** - Audit trail ✅ Completo
5. **Gdpr** - Compliance privacy ✅ Completo
6. **Xot** - Framework base ✅ Completo

*Ultimo aggiornamento: Gennaio 2025*
*Analisi completa sistema <nome progetto>: 150+ modelli, 14 moduli*
*Analisi completa sistema <nome progetto>: 150+ modelli, 14 moduli*=======
See canonical documentation: ../../../Themes/docs/shared-components/modelli-factory-seeder-analisi-1.md
See canonical documentation: ../../../Themes/docs/shared-components/modelli-factory-seeder-analisi-1.md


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


<a id="security-013c61324b"></a>

## Security Documentation

Fonte `security.md`

# Security Documentation

## Security Overview

This document outlines security considerations, best practices, and compliance requirements for the Activity module.

## Security Standards

### 1. Input Validation

All external inputs must be validated using Laravel's built-in validation mechanisms:

```php
// Example: User input validation
public function store(Request $request)
{
    $validated = $request->validate([
        'activity_type' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string', 'max:1000'],
        'ip_address' => ['nullable', 'ip'],
    ]);
}
```

### 2. Authentication & Authorization

- **Authentication**: Use Laravel Sanctum for API authentication
- **Authorization**: Apply Blade directives `@role` and `@permission`
- **Session Security**: Implement CSRF protection, secure cookies

### 3. Data Protection

- **Encryption**: Encrypt sensitive data at rest
- **Logging**: Secure log files with proper permissions
- **Error Handling**: Prevent information leakage in error messages

### 4. Network Security

- **HTTPS**: Enforce HTTPS in production
- **Content Security Policy**: Implement CSP headers
- **Rate Limiting**: Prevent abuse with rate limiting

### 5. Compliance Requirements

- **GDPR**: Handle personal data according to GDPR
- **CCPA**: Comply with California Consumer Privacy Act
- **Data Retention**: Implement appropriate data retention policies

## Security Testing

### Security Tests
- Access control tests (`tests/security/AccessControlTest.php`)
- Authentication tests (`tests/security/AuthenticationTest.php`)
- Data encryption tests (`tests/security/DataEncryptionTest.php`)
- Vulnerability scanning tests (`tests/security/VulnerabilityScanTest.php`)

### Testing Commands
```bash
# Run security tests
cd /var/www/_bases/base_fixcity_fila5/laravel/Modules/Activity
./vendor/bin/pest tests/security/

# Run security linting
./vendor/bin/phpinsights --severity=high
./vendor/bin/phpstan analyse --level=7
```

## Security Best Practices

### 1. Password Handling

- Never hardcode passwords (as identified in the audit)
- Use environment variables for secrets
- Implement strong password policies

### 2. Session Management

```php
// Secure session configuration
'session' => [
    'lifetime' => 120,
    'cookie' => 'secure',
    'http_only' => true,
    'same_site' => 'strict',
],
```

### 3. API Security

```php
// API security middleware
Route::middleware(['auth:sanctum'])->group(function () {
    // Secure API routes
});
```

### 4. File Upload Security

```php
// Secure file upload validation
'profile_image' => [
    'required',
    'image',
    'mimes:jpeg,png,jpg,gif',
    'max:2048', // 2MB max
],
```

## Incident Response

### Security Incident Workflow

1. **Detection**: Monitor logs and system alerts
2. **Containment**: Isolate affected systems
3. **Investigation**: Determine scope and impact
4. **Remediation**: Apply patches and fixes
5. **Recovery**: Restore systems safely
6. **Post-incident**: Review and improve

### Emergency Contacts

- **Security Team**: security@company.com
- **IT Support**: it-support@company.com
- **DevOps**: devops@company.com

## Documentation

### Security Documentation List

1. **Security Policy**: [`SECURITY-POLICY.md`](#security-policy)
2. **Vulnerability Management**: [`VULNERABILITY-MANAGEMENT.md`](#vulnerability-management)
3. **Compliance Documentation**: [`COMPLIANCE.md`](#compliance)
4. **Security Training**: [`SECURITY-TRAINING.md`](#security-training)

## Related Files

- [`phpstan.md`](#phpstan) - PHPStan security configuration
- [`CODE_QUALITY_ANALYSIS.md`](domain-29.md#code-quality-analysis-144e33a162) - Code quality standards
- [`TESTING.md`](#testing) - Testing procedures


<a id="security-guide-0751018263"></a>

## Security Guide - Activity

Fonte `tasks/documentation/security-guide.md`

# Security Guide - Activity

**Task ID**: ACTIVITY-DOC-002
**Module**: Activity
**Priority**: Medium
**Percentage Complete**: 60%
**Estimated Completion**: 2026-04-15
**Status**: In Progress

## Description
Create comprehensive security documentation for the Activity module, covering security best practices, access control, data protection, and vulnerability prevention.

## Requirements
- [ ] Write security best practices guide
- [ ] Document access control
- [ ] Document data protection
- [ ] Document vulnerability prevention
- [ ] Document security monitoring
- [ ] Create security checklist

## Acceptance Criteria
- [ ] Security features are documented
- [ ] Best practices are clear
- [ ] Security checklist exists
- [ ] Vulnerability prevention is covered
- [ ] Code examples are provided
- [ ] Documentation is up-to-date

## Dependencies
- Security Monitoring Service (Completed)
- Security Events (Completed)
- Security Violation Detection (In Progress)

## Implementation Notes
- Use OWASP guidelines
- Include security code examples
- Add security configuration examples
- Create security audit checklist
- Add security FAQ

## Progress Checklist
- [ ] Outline documentation - 100%
- [ ] Write security basics - 80%
- [ ] Write best practices - 60%
- [ ] Create checklist - 50%
- [ ] Add examples - 40%

## Notes
Consider adding security workshop materials. Implement security code review guidelines.


<a id="security-alerts-5dda5e4942"></a>

## Security Alerts - Activity

Fonte `tasks/features/security-alerts.md`

# Security Alerts - Activity

**Task ID**: ACTIVITY-FEATURE-012
**Module**: Activity
**Priority**: High
**Percentage Complete**: 60%
**Estimated Completion**: 2026-03-15
**Status**: In Progress

## Description
Implement real-time security alerting system to notify administrators and users of security events, violations, and potential threats via multiple channels.

## Requirements
- [ ] Create SecurityAlert model
- [ ] Implement alert notification system
- [ ] Add multiple notification channels
- [ ] Create alert escalation policies
- [ ] Build alert management dashboard
- [ ] Add alert aggregation and deduplication

## Acceptance Criteria
- [ ] Security alerts trigger in real-time
- [ ] Alerts send via multiple channels
- [ ] Alerts are properly categorized and prioritized
- [ ] Escalation policies work correctly
- [ ] Alert history is tracked
- [ ] False positives can be marked

## Dependencies
- Security Monitoring Service (Completed)
- Security Events (Completed)
- Security Violation Detection (In Progress)
- Notify Module

## Implementation Notes
- Use Laravel notification system
- Implement alert severity levels
- Create alert templates
- Add alert scheduling and rate limiting
- Implement alert acknowledgment workflow

## Progress Checklist
- [ ] Design alert system - 100%
- [ ] Create alert models - 80%
- [ ] Build notification engine - 60%
- [ ] Create management UI - 40%
- [ ] Write tests - 30%

## Notes
Consider adding alert summary reports. Implement alert snooze and delay features.


<a id="security-violation-detection-9e36cb8f2a"></a>

## Security Violation Detection - Activity

Fonte `tasks/features/security-violation-detection.md`

# Security Violation Detection - Activity

**Task ID**: ACTIVITY-FEATURE-011
**Module**: Activity
**Priority**: High
**Percentage Complete**: 70%
**Estimated Completion**: 2026-02-28
**Status**: In Progress

## Description
Implement automatic detection of security violations based on activity patterns, including suspicious login attempts, unusual access patterns, and potential security breaches.

## Requirements
- [ ] Create SecurityViolation model
- [ ] Implement violation detection rules engine
- [ ] Add pattern recognition algorithms
- [ ] Create anomaly detection system
- [ ] Build violation management UI
- [ ] Implement automated response actions

## Acceptance Criteria
- [ ] Security violations are detected automatically
- [ ] Detection rules are customizable
- [ ] Violations are categorized by severity
- [ ] Automated responses trigger on violations
- [ ] False positives are minimized
- [ ] Detection performance is acceptable

## Dependencies
- Security Monitoring Service (Completed)
- Security Events (Completed)
- Security Alerts (In Progress)

## Implementation Notes
- Use machine learning for pattern recognition
- Implement rule scoring and thresholding
- Create violation severity levels
- Add whitelist/blacklist functionality
- Implement violation feedback loop for learning

## Progress Checklist
- [ ] Design detection engine - 100%
- [ ] Create violation models - 80%
- [ ] Build rule engine - 60%
- [ ] Add ML pattern recognition - 40%
- [ ] Create management UI - 30%

## Notes
Consider adding geolocation-based detection. Implement violation correlation across multiple users.
