---
title: "Product Requirements Document (PRD) - Activity Module"
module: "Activity"
type: concept
tags: [PRD, activity, audit, logging]
created: 2026-08-04
updated: 2026-12-24
---

# Product Requirements Document (PRD) - Activity Module

**Module**: Activity
**Version**: 1.0
**Status**: Draft
**Author**: Product Team

## Executive Summary
Activity tracking and audit logging module for Laraxot platform.

## Functional Requirements
- Audit trail for all user actions
- Activity logging with Spatie Laravel Activity Log
- Filament resource for activity browsing
- Integration with all modules

## Technical Specifications
- PHPStan Level 10 compliance
- Pest test coverage >90%
- Integration with Xot base models

# PRD - Activity Module

## 1. Executive Summary
The Activity module is responsible for tracking and logging all system actions, audit trails, and user interactions across the PTVX platform. It provides a centralized repository for observability and compliance.

## 2. Target Personas
- **System Administrators:** Monitor system health and audit logs.
- **Security Officers:** Review access logs for compliance and security investigations.
- **Internal Developers:** Integrate activity logging into other modules.

## 3. Functional Requirements

### P0 (Critical)
- **Agnostic Audit Trail**: Log CRUD operations for any model extending `XotBaseModel`.
- **Event Sourcing Support**: Provide standard resources for `StoredEvent` and `Snapshot` management.
- **Filament Integration**: Refactored resources using the `Schemas/Tables` pattern for better maintainability.

### P1 (High Priority)
- **Search & Filter**: Advanced filtering by `causer`, `subject`, and `batch_uuid`.
- **JSON Properties**: Support for schemaless attributes in log properties for flexible metadata storage.

### P2 (Nice to Have)
- **PDF Reporting**: Export activity summaries as institutional-grade PDF reports.
- **Retention Policies**: Automatic cleanup of old logs based on configurable thresholds.

## 7. Release Criteria
- 100% PHPStan Level 10 compliance.
- 100% Test coverage (Pest) for all business logic and models.
- 100% Autonomous CI/CD Monitoring: The AI agent is responsible for fixing any workflow failure.
- API documentation completed.

## 8. Testing Strategy (Laraxot Standard)
- **Framework**: Pest PHP.
- **Isolation**: Use `DatabaseTransactions` with `protected array $connectionsToTransact = ['mysql', 'activity', 'user'];`.
- **Database**: Must use `.env.testing` pointing to `_test` suffixed databases.
- **No Refresh**: `RefreshDatabase` and `migrate:fresh` are strictly forbidden.
- **Migrations**: Run `php artisan migrate --env=testing` once before the test suite.

## Testing & Coverage

Il modulo $(basename $(dirname $(dirname "$prd"))) segue la **Metodologia "Super Mucca" (Laraxot Zen)**:
- **XotBaseTestCase**: Tutti i test estendono `Modules\Xot\Tests\XotBaseTestCase`.
- **MySQL Only**: Test eseguiti contro MySQL (.env.testing).
- **No RefreshDatabase**: Utilizzo di `DatabaseTransactions`.
- **Obiettivo**: 100% di coverage. Se un test fallisce, va sistemato o eliminato se il sito è funzionale.
- **Obiettivo**: 100% di coverage. Se un test fallisce, va sistemato o eliminato se il sito è funzionale.

## PRD 2025-2026 (Lean Standard)

### 1. Executive Summary
The Activity module is responsible for tracking and logging all system actions, audit trails, and user interactions across the PTVX platform. It provides a centralized repository for observability and compliance.

### 2. Target Personas
- **System Administrators:** Monitor system health and audit logs.
- **Security Officers:** Review access logs for compliance and security investigations.
- **Internal Developers:** Integrate activity logging into other modules.

### 🎯 Goals & Success Metrics
- **Goal 1:** 100% PHPStan L10 compliance.
- **Goal 2:** Seamless integration with XotBase.


## PRD - Activity Module (2025-2026 Lean Standard)

### 1. Problem Statement
System observability and audit trails are fragmented and lack a unified, type-safe implementation. There is a need for a centralized, agnostic module that handles logging and event sourcing across all platform modules without creating circular dependencies.

### 2. KPIs (Key Performance Indicators)
- **Compliance**: 100% PHPStan Level 10 across all module files.
- **Performance**: < 5ms overhead for log generation (using asynchronous queues).
- **Quality**: 0 issues reported by PHPMD and PHPInsights.
- **Coverage**: > 80% test coverage for core logging actions.

### 3. Functional Requirements

#### P0 (Critical)
- **Agnostic Audit Trail**: Log CRUD operations for any model extending `XotBaseModel`.
- **Event Sourcing Support**: Provide standard resources for `StoredEvent` and `Snapshot` management.
- **Filament Integration**: Refactored resources using the `Schemas/Tables` pattern for better maintainability.

#### P1 (High Priority)
- **Search & Filter**: Advanced filtering by `causer`, `subject`, and `batch_uuid`.
- **JSON Properties**: Support for schemaless attributes in log properties for flexible metadata storage.

#### P2 (Nice to Have)
- **PDF Reporting**: Export activity summaries as institutional-grade PDF reports.
- **Retention Policies**: Automatic cleanup of old logs based on configurable thresholds.

### 7. Release Criteria
- 100% PHPStan Level 10 compliance.
- Test coverage > 80% for logging logic.
- API documentation completed.
### 4. Technical Specifications

#### Agnostic Design
- The module must NOT depend on domain-specific modules (e.g., Ptv, Fixcity).
- Use `UserContract` for causer identification to remain auth-provider agnostic.

#### Data Schema
- **activities**: Standard Spatie Activity Log schema with `batch_uuid` and `event` columns.
- **snapshots**: State capture for event sourcing.
- **stored_events**: Immutable event log for domain state reconstruction.

### 5. Success Criteria
- All Filament resources are refactored into the `Schemas/Tables` structure.
- Full quality pipeline (PHPStan, PHPMD, PHPInsights, Pest) passes without errors.
- Documentation in `docs/wiki/` is updated and ingested.
- Log user actions (create, update, delete).
- Track system events (login, logout, errors).
- Search and filter activity logs by module, user, and date.
- Retention policy management for logs.

### 4. Service Interface (The Contract)
- **API Endpoints:**
  - `POST /api/activity/log`: Submit a new activity entry.
  - `GET /api/activity/search`: Retrieve filtered logs.
- **Events:**
  - `ActivityLogged`: Dispatched whenever a new activity is recorded.

### 5. System Architecture & Dependencies
- **Data Ownership:** Owns the `activities` table.
- **Downstream Dependencies:** Depends on the `User` module for user identification.

### 6. Non-Functional Requirements
- **Performance:** Logging must be asynchronous to avoid blocking main requests.
- **Observability:** Must expose metrics for logging rate and failure rate.
- **Security:** Logs must be immutable and access-controlled.
