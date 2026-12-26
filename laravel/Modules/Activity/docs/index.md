---
title: "Indice documentazione — Modulo Activity"
type: index
status: active
updated: 2026-12-24
tags: [docs, activity]
qmd: "indice documentazione modulo activity architecture naming debt kebab-case"
---

# Indice documentazione — Modulo Activity

Indice per argomento sotto `Modules/Activity/docs/` (755 file `.md` al 2026-09-03). Vedi [docs-health.md](wiki/reference/raccolta-funzionalita.md#docs-health-886fe905e7).
Nomi: kebab-case, senza date nel filename ([55-md-conventions](../../../../bashscripts/docs/prompts/55-md-conventions.md)).

Punti di ingresso: [README.md](README.md) (panoramica e quick start), [purpose.md](purpose.md) (perche' il modulo esiste), [philosophy.md](philosophy.md) (audit trail, event sourcing), [rules-index.md](wiki/reference/raccolta-funzionalita-parte-b.md#rules-index-f0aca9f681) (regole operative), [wiki/index.md](wiki/index.md) (second brain: concetti, regole, memorie), [glossary.md](glossary.md) (termini e classi).

## Key Features
- **Activity Logging**: Automatic logging of user and system activities
- **Audit Trails**: Complete history of changes and actions
- **Event Tracking**: Real-time monitoring of system events
- **Reporting**: Activity reports and analytics
- **Filtering**: Advanced filtering and search capabilities

## Architecture
The module follows the Laraxot architecture principles:
- Extends Xot base classes
- Uses Filament for admin interface
- Implements proper service providers
- Follows DRY/KISS principles

## Core Components

### Models
- `Activity` - Main activity model
- `ActivityLog` - Detailed activity logging

- [architecture.md](architecture.md) — architettura generale del modulo.
- [architecture/structure.md](architecture/structure.md) — organizzazione interna dettagliata.
- [structure.md](structure.md) — nota: contenuto quasi identico a `architecture/structure.md` (stesso titolo "Modulo Activity", 414 vs 413 righe); vedi Storico.
- [architecture-rules.md](architecture-rules.md) — puntatore alle regole architetturali generali.
- [architecture/dedicated-connection.md](architecture/dedicated-connection.md) — pattern corretto per la connessione DB dedicata.
- [contracts-naming.md](wiki/reference/raccolta-architettura.md#contracts-naming-8570a3aea6) — naming e posizionamento dei Contracts.
- [patterns.md](patterns.md) — pattern architetturali del modulo (PATTERNS.md e' un duplicato per sola maiuscola, vedi Storico).
- [accessor-delegation-pattern.md](accessor-delegation-pattern.md) — pattern "sacro" di delega degli accessor.
- [actions-convention.md](wiki/reference/raccolta-architettura.md#actions-convention-cc2493b974) — convenzione Actions (Spatie QueueableAction).
- [queueable-actions.md](queueable-actions.md) — dottrina Queueable Actions nel modulo.
- [actions/list-log-activities-action.md](wiki/reference/raccolta-architettura.md#list-log-activities-action-6c8a67fd3c) — documentazione completa di `ListLogActivitiesAction`.
- [model-classification.md](wiki/reference/raccolta-architettura.md#model-classification-7fb745de86) — classificazione dei modelli del modulo.
- [model-factory-seeder-audit.md](model-factory-seeder-audit.md) — audit modelli/factory/seeder.
- [third-party-model-patterns.md](wiki/reference/raccolta-architettura.md#third-party-model-patterns-87f4543169) — pattern per modelli di terze parti.
- [business-logic-overview.md](wiki/reference/raccolta-interfaccia.md#business-logic-overview-08162978a7) — panoramica sintetica della business logic.
- [business-logic-analysis.md](business-logic-analysis.md) — analisi estesa (392 righe, versione piu' completa; varianti in Storico).
- [module.md](module.md) — "Modulo Activity - Logging e Event Sourcing" (vedi nota Storico su `module_analysis.md`).
- [module-analysis.md](module-analysis.md) — analisi comprensiva del modulo (contenuto diverso da `module.md`/`module_analysis.md` nonostante il nome simile — collisione di naming, non duplicato di contenuto).
- [module-root-hygiene.md](wiki/reference/raccolta-funzionalita-parte-a.md#module-root-hygiene-ef8f5449d8) — perche' la root del modulo resta pulita.
- [module-path-assets-resolution.md](wiki/reference/raccolta-diagnostica.md#module-path-assets-resolution-71a5d700b0) — risoluzione path/assets del modulo.
- [anti-pattern-model-env-hack.md](anti-pattern-model-env-hack.md) — anti-pattern: logica env-specifica nei model.
- [anti-pattern-redundant-property-override.md](wiki/reference/raccolta-architettura.md#anti-pattern-redundant-property-override-3c168bc221) — anti-pattern: override ridondante di proprieta'.
- [concepts/xotbase-never-extend-filament.md](wiki/reference/raccolta-interfaccia.md#xotbase-never-extend-filament-3208a4e383) — mai estendere `Filament\*` direttamente, sempre `XotBase*`.
- [_integration/filament.md](wiki/reference/raccolta-interfaccia.md#filament-01dfcca7d5) — nota minima con link esterno di confronto pacchetti activity log.
- [domain-logic.md](wiki/reference/raccolta-funzionalita.md#domain-logic-5dd1b3efa7), [data-models.md](wiki/reference/raccolta-architettura.md#data-models-597474d653), [validation.md](validation.md), [integration.md](wiki/reference/raccolta-funzionalita-parte-a.md#integration-12f4702b8c), [workflows.md](wiki/reference/raccolta-funzionalita-parte-c.md#workflows-56644bf197), [troubleshooting.md](wiki/reference/raccolta-diagnostica.md#troubleshooting-4fdfa57f3f) — placeholder vuoti (solo titolo, nessun contenuto); non cancellati, da popolare o rimuovere in un task dedicato.

### Services
- `ActivityService` - Core activity management logic
- `ActivityLogger` - Activity logging service

## Implementation Guide

### Basic Usage
```php
// Log an activity
activity()->log('User logged in');

- [filament.md](wiki/reference/raccolta-interfaccia.md#filament-d8de7d19cd) — nota minima (2 righe).
- [filament-resources.md](filament-resources.md) — risorse Filament nel modulo (versione piu' estesa, 339 righe; `filament_resources.md` duplicato in Storico).
- [filament-resource-guidelines.md](filament-resource-guidelines.md) — linee guida risorse (versione piu' estesa, 221 righe; varianti in Storico).
- [filament-5-nested-resources-complete-guide.md](wiki/reference/raccolta-interfaccia.md#filament-5-nested-resources-complete-guide-48dfa34323) — guida completa risorse annidate Filament 5.x.
- [filament-5-nested-resources.md](wiki/reference/raccolta-interfaccia.md#filament-5-nested-resources-3e7a5637b0) — guida piu' breve, stesso argomento (da valutare fusione con la guida completa, non e' un duplicato letterale).
- [nested-resources.md](wiki/reference/raccolta-funzionalita-parte-a.md#nested-resources-86d5902fb4) — guida implementazione risorse annidate.
- [filament-table-architecture.md](filament-table-architecture.md) — la tabella si configura nella classe Table, non nella Page.
- [filament-actions-usage.md](wiki/reference/raccolta-interfaccia.md#filament-actions-usage-aa6ebdd4db) — uso delle Filament Actions nel modulo.
- [filament5-pattern-migration.md](wiki/reference/raccolta-interfaccia.md#filament5-pattern-migration-898bc69744) — migrazione pattern verso Filament 5.
- [migration-filament.md](migration-filament.md) / [migration-filament-4.md](migration-filament.md) / [migrazione-filament.md](migrazione-filament.md) / [migrazione-filament-4.md](migrazione-filament.md) — stub quasi vuoti (6-7 righe) su migrazione Filament 4; contenuto reale nella guida `guida-migrazione-step-by-step.md`.
- [guida-migrazione-step-by-step.md](wiki/reference/raccolta-conoscenza.md#guida-migrazione-step-by-step-43b16640f8) — guida step-by-step migrazione Filament 4.
- [filament-version.md](filament-version.md) — dichiarazione versione Filament del modulo.
- [filament-errors.md](filament-errors.md) — errori comuni Filament (versione piu' estesa, 330 righe; varianti in Storico).
- [filament/errors/label-usage-error.md](wiki/reference/raccolta-interfaccia.md#label-usage-error-7c898b6f6b) — mai usare `->label()` nei componenti Filament.
- [filament/errors/static-instance-method-incompatibility.md](wiki/reference/raccolta-interfaccia.md#static-instance-method-incompatibility-a1f0f3bdcf) — incompatibilita' metodi statici/istanza in Filament.
- [bugfix-filament-facade-namespace.md](wiki/reference/raccolta-interfaccia.md#bugfix-filament-facade-namespace-a3b8c38b12) — bugfix namespace facade Filament.
- [bugfix-getTablePage-mixed-return.md](bugfix-gettablepage-mixed-return.md) — bugfix `getTablePage()` ritorna `mixed` (PHPStan).
- [bugfix-getUrl-signature-mismatch.md](bugfix-geturl-signature-mismatch.md) — bugfix signature `getUrl()` + drift enum/colonne.
- [filament/filament-v4-icon-size-fix.md](filament/filament-v4-icon-size-fix.md) — fix dimensione icone Filament v4 (versione piu' estesa 138 righe; varianti in Storico).
- [filament/filament-v4-upgrade-documentation.md](filament/filament-v4-upgrade-documentation.md) — upgrade Filament v4 (varianti in Storico).
- [filament/archive/filament-v4-icon-size-fix.md](filament/filament-v4-icon-size-fix.md), [filament/archive/filament-v4-upgrade.md](wiki/reference/raccolta-interfaccia.md#filament-v4-upgrade-7cbe068361) — copie archiviate degli stessi documenti (vedi Storico).
- [list-log-activities-improvements.md](wiki/reference/raccolta-funzionalita-parte-a.md#list-log-activities-improvements-4f68f8b8a2) — miglioramenti UI/UX di `ListLogActivities` (2025-12-04).
- [activity-log-ui-improvements.md](activity-log-ui-improvements.md) — riepilogo miglioramenti UI/UX log attivita' (documento distinto dal precedente, sovrapposizione di argomento non di contenuto).
- [ui-ux/activity-log-enhancement.md](wiki/reference/raccolta-funzionalita-parte-b.md#activity-log-enhancement-551cbaba5c) — enhancement UI/UX log attivita'.

## Report PDF e grafici (JpGraph / html2pdf / chart widget)

- [activity-pdf-reports.md](wiki/reference/raccolta-funzionalita.md#activity-pdf-reports-d7810a19ab) — report PDF del log attivita'.
- [html2pdf/index.md](html2pdf/index.md) — indice pacchetto html2pdf.
- [html2pdf/usage.md](html2pdf/usage.md), [html2pdf/advanced.md](html2pdf/advanced.md), [html2pdf/laravel.md](html2pdf/laravel.md), [html2pdf/SECURITY.md](html2pdf/security.md), [html2pdf/styling.md](html2pdf/styling.md) — guide specifiche html2pdf.
- [charts/README.md](charts/README.md) — integrazione widget Filament per i grafici.
- [dual-label-chart-widget-implementation.md](wiki/reference/raccolta-interfaccia.md#dual-label-chart-widget-implementation-bb57a3d079) — analisi qualita' `SimpleChartWidget` a doppia etichetta.
- [simplechartwidget-problems-analysis.md](wiki/reference/raccolta-interfaccia.md#simplechartwidget-problems-analysis-8f98de9ee1) — analisi problemi/miglioramenti UI/UX `SimpleChartWidget`.
- [simplechartwidget-quality-analysis.md](simplechartwidget-quality-analysis.md) — stub puntatore a documentazione condivisa Themes (vedi sezione puntatori).
- [jpgraph-guide.md](wiki/reference/raccolta-conoscenza.md#jpgraph-guide-e18a25a590) — guida JpGraph 4.4.2.
- [jpgraph-class-reference-comprehensive-analysis.md](wiki/reference/raccolta-architettura.md#jpgraph-class-reference-comprehensive-analysis-45639cae85) — riferimento classi JpGraph.
- [jpgraph.md](wiki/reference/raccolta-funzionalita-parte-a.md#jpgraph-f919268e2f) — stub puntatore a documentazione condivisa Themes.

## Event sourcing — teoria e pattern generali

- [module.md](module.md) — vedi sopra (logging + event sourcing).
- [event-sourcing-duplicate.md](event-sourcing-duplicate.md) — "Event Sourcing in Laravel" (nome storico "duplicate" ma e' l'unica versione con contenuto reale; `event-sourcing.md` e' uno stub puntatore, vedi Storico).
- [event_sourcing_examples.md](wiki/reference/raccolta-funzionalita-parte-a.md#event-sourcing-examples-21613d9513) — esempi pratici di event sourcing per healthcare (`event-sourcing-examples-duplicate.md` identico, vedi Storico).
- [event_sourcing_introduction.md](wiki/reference/raccolta-funzionalita-parte-a.md#event-sourcing-introduction-3c57e53df0) — introduzione event sourcing (`event-sourcing-introduction-duplicate.md` variante, vedi Storico).
- [advanced-event-sourcing-patterns.md](advanced-event-sourcing-patterns.md) — pattern avanzati per applicazioni healthcare (versione piu' estesa 224 righe; 4 varianti quasi identiche in Storico).
- [advanced-event-sourcings.md](wiki/reference/raccolta-funzionalita.md#advanced-event-sourcings-4e3026aee9) — variante con titolo identico ma nome file diverso (non intercettata dal raggruppamento automatico; contenuto da confrontare con `advanced-event-sourcing-patterns.md`).
- [guides/archive/event-sourcing.md](guides/archive/event-sourcing.md) — guida completa event sourcing, archiviata (`guides/event-sourcing.md` e `guides/event_sourcing.md` sono stub puntatori vuoti, vedi Storico).

## Casi d'uso Event Sourcing (approfondimenti didattici)

Tre alberi di documentazione paralleli e autoconclusivi, ciascuno con proprio indice.
Ogni albero ha una **doppia serie di file**: una numerata (`01-introduzione.md`,
`02-architettura.md`, ...) pensata come ordine di lettura, e una serie di alias senza
numero con contenuto quasi identico (`introduzione.md`, `architettura.md`, ...). La
serie numerata e' quella da considerare canonica per la lettura sequenziale; gli alias
sono elencati nello Storico.

- [use_cases/bank/README.md](use_cases/bank/README.md) e [use_cases/bank/index.md](use_cases/bank/index.md) — Larabank: caso d'uso bancario con event sourcing (aggregate, projectors, eventsauce).
- [use_cases/prediction_market/README.md](use_cases/prediction_market/README.md) e [use_cases/prediction_market/index.md](use_cases/prediction_market/index.md) — prediction market, LMSR, architettura a moduli vs domain.
- [use_cases/shop/README.md](use_cases/shop/README.md) e [use_cases/shop/index.md](use_cases/shop/index.md) — carrello della spesa event sourced, confronto `laravel-shop-main` vs `command-bus`.
- [use-cases/tracking-email-sent-schede.md](wiki/reference/raccolta-funzionalita-parte-b.md#tracking-email-sent-schede-5e531aebd7) — caso d'uso: tracking invio email per schede di valutazione (nota: cartella singolare `use-cases/`, distinta da `use_cases/`).

## Testing

- [testing.md](testing.md) — documentazione testing generale del modulo.
- [testing-guidelines.md](testing-guidelines.md) — linee guida testing.
- [testing-rules.md](testing-rules.md) — riepilogo regole di testing.
- [testing-coverage-policy.md](wiki/reference/raccolta-verifiche-parte-c.md#testing-coverage-policy-cea5b8c103) — policy di coverage.
- [testing-strategy-implementation.md](wiki/reference/raccolta-verifiche-parte-d.md#testing-strategy-implementation-ccb60761db) — implementazione strategia di test.
- [testcase.md](testcase.md) — configurazione TestCase.
- [testing/no-refresh-database-policy.md](wiki/reference/raccolta-verifiche-parte-c.md#no-refresh-database-policy-fcbe504151) — policy: mai `RefreshDatabase` nei test.
- [testing/snapshot-testing-patterns.md](wiki/reference/raccolta-verifiche-parte-c.md#snapshot-testing-patterns-a7746c2993) — pattern di snapshot testing.
- [testing/testing-connection-hack.md](wiki/reference/raccolta-verifiche-parte-c.md#testing-connection-hack-2df9969402) — hack di connessione nei test dei model Activity.
- [testing/test-naming-convention.md](wiki/reference/raccolta-verifiche-parte-c.md#test-naming-convention-e7c33f9a06) — convenzione di naming dei file di test.
- [architecture/testing-structure-login-analysis.md](wiki/reference/raccolta-verifiche.md#testing-structure-login-analysis-6cb21277c1) — analisi struttura test di login (contenuto quasi identico a `testing-structure-login-analysis.md` in root, vedi Storico).
- [brainstorm-testcase-architecture.md](brainstorm-testcase-architecture.md) — brainstorm architettura TestCase per moduli Laravel (variante `-2026-06-10` in Storico).
- [testcase-sqlite-to-mysql-fix.md](wiki/reference/raccolta-verifiche-parte-c.md#testcase-sqlite-to-mysql-fix-8e21309e55) — fix passaggio SQLite→MySQL nei test.
- [testing-testcase-database-connection-fix.md](wiki/reference/raccolta-verifiche-parte-d.md#testing-testcase-database-connection-fix-e9bff7812a) — fix configurazione connessione DB in TestCase.
- [aws-test-vs-database-connection.md](aws-test-vs-database-connection.md) — bugfix test AWS vs configurazione connessione DB.
- [snapshot-test-fix.md](wiki/reference/raccolta-verifiche-parte-c.md#snapshot-test-fix-b28ad82142) — fix test di business logic su snapshot.
- [stored-event-test-fix.md](wiki/reference/raccolta-verifiche-parte-c.md#stored-event-test-fix-78ed54ea19) — fix test business logic su `StoredEvent`.
- [test-errors.md](test-errors.md) / [testing-errors-fixes.md](wiki/reference/raccolta-verifiche-parte-d.md#testing-errors-fixes-ada1cb5193) — errori di test e correzioni.
- [testing-phpstan-progress.md](wiki/reference/raccolta-verifiche-parte-d.md#testing-phpstan-progress-a1645d1d0d) — avanzamento PHPStan lato test.
- [tests/phpstan-pest-fixes.md](tests/phpstan-pest-fixes.md) — risoluzione errori PHPStan nei test Pest.
- [factory-coverage-report.md](wiki/reference/raccolta-verifiche-parte-b.md#factory-coverage-report-7f4ca4332f) — copertura delle factory.
- [coverage-analysis.md](wiki/reference/raccolta-verifiche.md#coverage-analysis-b15066dfa2), [coverage-plan.md](coverage-plan.md), [coverage-status.md](wiki/reference/raccolta-verifiche-parte-b.md#coverage-status-354bae70c1), [coverage-coordination-workflow.md](wiki/reference/raccolta-verifiche.md#coverage-coordination-workflow-a93d6cc006) — analisi, piano e stato coverage.
- [coverage.md](coverage.md) — nota di sessione PHPStan 2026-09-02 (contiene anche un puntatore boilerplate a Themes; il contenuto rilevante e' la nota di sessione in fondo al file).
- [coverage-full.md](coverage-full.md) — output esteso (2930 righe) di una run di coverage/PHPStan; da trattare come log grezzo, non come guida.
- [coverage-clean.md](wiki/reference/raccolta-verifiche.md#coverage-clean-986e892a42) / [coverage_clean.md](wiki/reference/raccolta-verifiche-parte-b.md#coverage-clean-cebbcbcd71) — varianti dello stesso log ripulito (vedi Storico).
- [login-test-implementation-summary.md](wiki/reference/raccolta-verifiche-parte-b.md#login-test-implementation-summary-8f3c0acef6) — login test implementation summary (versione piu' estesa 429 righe; 4 varianti in Storico).
- [testing-structure-login-analysis.md](wiki/reference/raccolta-verifiche-parte-d.md#testing-structure-login-analysis-6c5f1c85a9) — vedi sopra.

## Qualita' del codice, PHPStan, PHPMD

- [phpstan-compliance.md](phpstan-compliance.md) e [wiki/concepts/phpstan-compliance.md](wiki/concepts/phpstan-compliance.md) — stato compliance Level 10 (due documenti distinti, uno nel wiki con piu' dettaglio tipizzazione).
- [phpstan-compliance-status.md](phpstan-compliance-status.md) — stato compliance Level 10.
- [phpstan-quality-rules.md](phpstan-quality-rules.md) — regole di qualita' PHPStan.
- [phpstan-analysis.md](phpstan-analysis.md) — analisi PHPStan generale del modulo.
- [phpstan-analysis-activity.md](phpstan-analysis-activity.md) — analisi PHPStan specifica Activity.
- [phpstan-ignore-audit.md](phpstan-ignore-audit.md) — audit degli `@phpstan-ignore`.
- [phpstan-errors.md](phpstan-errors.md), [phpstan-findings.md](phpstan-findings.md) — errori e findings PHPStan.
- [phpstan-errors-activitylogger-analysis.md](phpstan-errors-activitylogger-analysis.md), [phpstan-errors-activitylogger.md](phpstan-errors-activitylogger.md), [phpstan-errors-activitylogger-reasoning.md](phpstan-errors-activitylogger-reasoning.md) — tre documenti distinti (analisi, sintesi, ragionamento) sugli stessi errori in `ActivityLogger.php`.
- [phpstan-syntax-fixes.md](phpstan-syntax-fixes.md), [phpstan-baseline-fixes.md](phpstan-baseline-fixes.md), [phpstan-complete-fixes.md](phpstan-complete-fixes.md), [phpstan-tests-corrections.md](phpstan-tests-corrections.md) — correzioni per area.
- [phpstan-override-fix-roadmap.md](phpstan-override-fix-roadmap.md), [phpstan-roadmap.md](phpstan-roadmap.md), [phpstan-stabilization.md](phpstan-stabilization.md) — roadmap di stabilizzazione.
- [wiki/concepts/phpstan-module-config-zero.md](wiki/concepts/phpstan-module-config-zero.md), [wiki/concepts/phpstan-pest-discipline.md](wiki/concepts/phpstan-pest-discipline.md) — regole PHPStan modulo/config e disciplina Pest.
- [wiki/concepts/pest-bootstrap-extend-ignore.md](wiki/reference/raccolta-verifiche-parte-d.md#pest-bootstrap-extend-ignore-7242c43c76) — bootstrap Pest con `pest()->extend()` e ignore inline.
- Cronologia interventi PHPStan (snapshot puntuali, non duplicati tra loro): [phpstan-activity-fix.md](phpstan-activity-fix.md), [phpstan-analysis-november.md](phpstan-analysis-november.md), [phpstan-compliance-dec.md](phpstan-compliance-dec.md), [phpstan-corrections-january.md](phpstan-corrections-january.md), [phpstan-corrections.md](phpstan-corrections.md), [phpstan-fixes.md](phpstan-fixes.md), [phpstan-fixes-1.md](phpstan-fixes-correzioni-modulo-activity.md), [phpstan-fixes-activity.md](wiki/reference/raccolta-verifiche-parte-c.md#phpstan-fixes-activity-eb871c5d19), [phpstan-fixes-activity-1.md](phpstan-fixes-activity-correzioni-modulo.md).
- [phpmd-analysis.md](wiki/reference/raccolta-verifiche-parte-b.md#phpmd-analysis-0b5f6ff266) — analisi e fix PHPMD (PHPMD-ANALYSIS.md duplicato maiuscolo, vedi Storico).
- [phpmd-fixes.md](wiki/reference/raccolta-verifiche-parte-b.md#phpmd-fixes-9f4c35e87d), [phpmd-errors.md](wiki/reference/raccolta-verifiche-parte-b.md#phpmd-errors-7a22ebb6fa) — fix ed errori PHPMD.
- [phpinsights-errors.md](wiki/reference/raccolta-verifiche-parte-b.md#phpinsights-errors-7cd89d4a01) — errori PHPInsights.
- [cyclomatic-complexity-report.md](wiki/reference/raccolta-funzionalita.md#cyclomatic-complexity-report-021c74e22e) — report complessita' ciclomatica.
- [code-quality-analysis.md](code-quality-analysis.md) — analisi qualita' del codice (versione piu' estesa 818 righe; varianti in Storico).
- [code-quality-improvement-report.md](code-quality-improvement-report.md), [code-quality-report.md](code-quality-report.md) — report di miglioramento qualita'.
- [code-redundancy-audit.md](code-redundancy-audit.md) — audit ridondanza codice.
- [duplicate-methods-analysis.md](wiki/reference/raccolta-funzionalita.md#duplicate-methods-analysis-2ce5b65c3c) — analisi metodi duplicati (documento principale in inglese).
- [metodi-duplicati-analisi.md](metodi-duplicati-analisi.md) — "SUPER MUCCA EDITION", 1098 righe, versione piu' estesa dell'analisi in italiano (varianti in Storico).
- [duplicate_methods.md](duplicate_methods.md), [duplicate-methods-report.md](duplicate-methods-report.md) — report correlati su metodi con nome duplicato nei moduli/temi.
- [wiki/concepts/duplicate-method-bodies.md](wiki/concepts/duplicate-method-bodies.md), [wiki/concepts/method-name-homonyms.md](wiki/concepts/method-name-homonyms.md) — censimento corpi/metodi omonimi (wiki, piu' recenti).
- [redundancy-audit.md](redundancy-audit.md) — audit ridondanza 2026-05-21 (`redundancy-audit-activity.md` e' lo stesso contenuto con nome datato, vedi Storico).
- [copilot-redundancy-audit.md](copilot-redundancy-audit.md) — audit ridondanza (variante `-2026-05-25` identica, vedi Storico).
- [consolidation-analysis.md](consolidation-analysis.md) — analisi di consolidamento (CONSOLIDATION_ANALYSIS.md duplicato maiuscolo, vedi Storico).
- [dry-kiss-analysis.md](dry-kiss-analysis.md) — analisi DRY & KISS (varianti `-latest`/`-.md` identiche, vedi Storico).
- [dry-kiss.md](dry-kiss.md) — versione piu' corta, stesso argomento.
- [ottimizzazioni-dry-kiss.md](ottimizzazioni-dry-kiss.md) — ottimizzazioni DRY+KISS (documento distinto, piu' esteso).
- [optimization-analysis.md](wiki/reference/raccolta-funzionalita-parte-a.md#optimization-analysis-ef2845b0e8), [analisi-ottimizzazioni.md](analisi-ottimizzazioni.md), [ottimizzazioni-correzioni.md](wiki/reference/raccolta-funzionalita-parte-a.md#ottimizzazioni-correzioni-7ef73e62af), [modules-optimization-analysis.md](wiki/reference/raccolta-funzionalita-parte-a.md#modules-optimization-analysis-c0f55b25c0) — quattro audit di ottimizzazione distinti nel tempo, forte sovrapposizione tematica ma non identici: candidati a consolidamento futuro (vedi `task-consolidare-documentazione.md`).
- [bottlenecks.md](bottlenecks.md) — colli di bottiglia e soluzioni.
- [query-optimization-analysis.md](query-optimization-analysis.md) — nota: file quasi vuoto (7 righe); il contenuto reale (316 righe) e' in `query_optimization_analysis.md` (vedi Storico).
- [logging-optimization.md](logging-optimization.md) — ottimizzazione logging (`logging_optimization.md` e' uno stub puntatore vuoto, vedi Storico).
- [quality-analysis/activity-module-quality-report.md](wiki/reference/raccolta-verifiche-parte-c.md#activity-module-quality-report-dc85b431aa) — report qualita' modulo.
- [quality-audit.md](quality-audit.md) — audit di qualita'.
- [quality_report.md](quality_report.md) — quality report (QUALITY_REPORT.md duplicato maiuscolo, vedi Storico).
- [quality-status.md](quality-status.md) — stato qualita' novembre 2025 (`quality-status-.md` identico, `quality-status-activity-module-november.md` quasi identico, `quality-status-nov.md` e' stub puntatore vuoto; vedi Storico).
- [psr4-autoloading-fix.md](psr4-autoloading-fix.md) — fix compliance PSR-4.
- [case-variant-collisions.md](wiki/reference/raccolta-funzionalita.md#case-variant-collisions-c048a665e8) — collisioni di nome file per sola differenza di maiuscole nel codice PHP del modulo (documento gemello di questo problema, ma sui sorgenti, non sui docs).
- [ponytail-audit-over-engineering.md](ponytail-audit-over-engineering.md) e [wiki/concepts/ponytail-audit.md](wiki/concepts/ponytail-audit.md) — audit over-engineering.

## Errori noti e troubleshooting

- [errors-and-fixes.md](errors-and-fixes.md) — errori rilevati e soluzioni.
- [errori/attributerawvalues-null-firstorcreate.md](errori/attributerawvalues-null-firstorcreate.md) — errore `attributeRawValues` null durante `firstOrCreate`.
- [errori/duplicate-entry-accessor-save.md](errori/duplicate-entry-accessor-save.md) — errore duplicate entry durante l'activity log.
- [errori/modulo-disabilitato.md](errori/modulo-disabilitato.md) — errore modulo Activity disabilitato.
- [errori/no-hint-path-defined.md](wiki/reference/raccolta-diagnostica.md#no-hint-path-defined-52f4bfed30) — errore "No hint path defined for [activity]".
- [errori/route-method-does-not-exist.md](errori/route-method-does-not-exist.md) — errore `::route` non esiste.
- [troubleshooting/properties-vuote-activity-log.md](troubleshooting/properties-vuote-activity-log.md) — troubleshooting properties vuote nel log.
- [filament-errors.md](filament-errors.md) — vedi sezione Filament.
- [codex-error-fix.md](wiki/reference/raccolta-diagnostica.md#codex-error-fix-f27ee691d0) — stub puntatore a documentazione condivisa Themes.
- [wiki/troubleshooting/git-push-dual-remote.md](wiki/troubleshooting/git-push-dual-remote.md) — troubleshooting push su doppio remote.

## Roadmap e prodotto

- [roadmap/README.md](roadmap/README.md) — roadmap del modulo (entry point principale).
- [roadmap.md](roadmap.md) — "Roadmap Modulo Activity - Audit Trail & Intelligence" (documento distinto).
- [roadmap-vision.md](roadmap-vision.md) — roadmap completa 2026 (527 righe).
- [roadmap-miglioramenti.md](roadmap-miglioramenti.md), [cosa-migliorare.md](cosa-migliorare.md) — cosa migliorare (visione).
- [roadmap-and-issues.md](roadmap-and-issues.md) — roadmap e ottimizzazioni.
- [roadmap/index.md](roadmap/index.md) — indice della serie numerata `roadmap/01-current-state.md` … `roadmap/05-risks.md` (`roadmap/00-index.md` e' duplicato, vedi Storico). La serie numerata ha alias senza numero con contenuto identico (`roadmap/current-state.md`, `roadmap/goals.md`, `roadmap/workstreams.md`, `roadmap/milestones.md`, `roadmap/risks.md`, `roadmap/now.md`, `roadmap/next.md`, `roadmap/later.md`, `roadmap/overview.md`) — vedi Storico.
- [roadmap/legacy-roadmap.md](wiki/reference/raccolta-storie-e-requisiti-parte-b.md#legacy-roadmap-9e5b0f5a5c) — roadmap legacy, gia' marcata come tale.
- [roadmap/acceptance-criteria.md](wiki/reference/raccolta-storie-e-requisiti-parte-b.md#acceptance-criteria-74aafe3c5f), [roadmap/dependencies.md](wiki/reference/raccolta-storie-e-requisiti-parte-b.md#dependencies-2a44bdd0ac), [roadmap/metrics.md](wiki/reference/raccolta-storie-e-requisiti-parte-b.md#metrics-385ed1e6f5), [roadmap/phases.md](wiki/reference/raccolta-storie-e-requisiti-parte-b.md#phases-81f59e1e87), [roadmap/quality.md](roadmap/quality.md), [roadmap/vision.md](wiki/reference/raccolta-storie-e-requisiti-parte-b.md#vision-319851775c) — sezioni tematiche della roadmap.
- `roadmap/tasks/` (enhanced-activity-filtering, gdpr-compliance-enhancement, realtime-monitoring-dashboard): i tre file non esistono piu' (rimossi nel commit `7e00cedf` del 2026-10-08, verificato 2026-10-14); recuperabili con `git show 7e00cedf^:docs/roadmap/tasks/<nome>.md`.
- [development/roadmap.md](development/roadmap.md) — roadmap orientata allo sviluppo (documento distinto da `roadmap/README.md`).
- [stabilization-roadmap.md](stabilization-roadmap.md) — roadmap di stabilizzazione.
- [prd.md](prd.md) — PRD del modulo.
- [product-requirements.md](wiki/reference/raccolta-funzionalita-parte-b.md#product-requirements-5109dfdff4) — product requirements document esteso.
- [product-roadmap.md](product-roadmap.md) — product roadmap (product_roadmap.md/product_roadmap.md duplicati, vedi Storico).
- [product-strategy.md](product-strategy.md) — product strategy (varianti maiuscole/underscore in Storico).
- [product-launch-plan.md](product-launch-plan.md) — piano di lancio (varianti in Storico).
- [launch-plan.md](wiki/reference/raccolta-funzionalita-parte-a.md#launch-plan-022a725e18) — piano di lancio sintetico (documento distinto, molto piu' corto).
- [tech-spec.md](wiki/reference/raccolta-funzionalita-parte-b.md#tech-spec-f13ef1e743) — technical specification (TECH_SPEC.md duplicato maiuscolo, vedi Storico).
- [sprint-planning-meeting.md](sprint-planning-meeting.md) — verbale sprint planning.
- [sprint_planning.md](sprint_planning.md) — sprint planning esteso (sprint_planning.md duplicato, `sprint-planning.md` e' una versione molto piu' corta dello stesso argomento, vedi Storico).
- [user-research.md](user-research.md) / [user_research.md](user_research.md) — user research (versione estesa in underscore, 101 righe; vedi Storico).
- [release-marketing-standard.md](release-marketing-standard.md) — standard release/README marketing.
- [readme-en.md](readme-en.md) — presentazione in inglese del modulo.
- [readme-update.md](readme-update.md) — aggiornamento README, sezione testing (readme_update.md duplicato, vedi Storico).

## BMAD — Epic e Story

- [epics/activity-epics-and-stories.md](wiki/reference/raccolta-storie-e-requisiti-parte-b.md#activity-epics-and-stories-382b968c79) — epic e user story del modulo.
- [stories/01.08.connection-property-safety.story.md](stories/01.08.connection-property-safety.story.md)
- [stories/16-3-restore-corrupted-var-docblocks.md](stories/16-3-restore-corrupted-var-docblocks.md)
- [stories/3.7.gdpr-export.story.md](stories/3.7.gdpr-export.story.md)
- [stories/3.10.activity-pest-extend-bootstrap.story.md](stories/3.10.activity-pest-extend-bootstrap.story.md)
- [stories/4.1.immutable-activity-log.story.md](stories/4.1.immutable-activity-log.story.md)
- [stories/4.2.activity-retention-archive.story.md](stories/4.2.activity-retention-archive.story.md)
- [stories/4.6.dpo-signoff-evidence.story.md](stories/4.6.dpo-signoff-evidence.story.md)
- [stories/6.4.cleanup-policy-archive-scheduling.story.md](stories/6.4.cleanup-policy-archive-scheduling.story.md)
- [stories/7.1.phpstan-activity-contracts.story.md](stories/7.1.phpstan-activity-contracts.story.md)
- [stories/0035-phpstan-test-harness-contracts.story.md](stories/0035-phpstan-test-harness-contracts.story.md)
- [stories/9.1.fix-connection-property-removed.story.md](stories/9.1.fix-connection-property-removed.story.md)
- [stories/0001-docs-index-audit.story.md](stories/0001-docs-index-audit.story.md) — questo task (audit indice docs).
- [stories/0009-blade-i18n-no-hardcoded-text.story.md](stories/0009-blade-i18n-no-hardcoded-text.story.md) — niente testi fissi nelle Blade: chiavi `activity::` in it, en, de, es.

## Task e backlog dettagliato

- `tasks/` (36 file: `tasks-index.md`, `001`..`005`, `activity-ai-detection`, `activity-filament-v5`, `cleanup-activity-docs`, `documentation/*`, `features/*`, `refactoring/*`, `testing/*`): la cartella non contiene piu' nessun `.md` (rimossa nel commit `7e00cedf` del 2026-10-08, verificato 2026-10-14; resta un solo file `.lock`). Ogni file e' recuperabile con `git show 7e00cedf^:docs/tasks/<percorso>`. I link a questi file sono stati tolti da questo elenco.
- [task-consolidare-documentazione.md](wiki/reference/raccolta-funzionalita-parte-b.md#task-consolidare-documentazione-1646e9da81) — task gemello nella root di `docs/` (30% completo secondo il file stesso).
- [task-migliorare-report-pdf.md](wiki/reference/raccolta-funzionalita-parte-b.md#task-migliorare-report-pdf-0693d0cc5f), [task-ridurre-phpstan-test.md](wiki/reference/raccolta-verifiche-parte-c.md#task-ridurre-phpstan-test-657daf689c) — altri task nella root di `docs/`.

Le voci `tasks/` rimosse sopra avevano lo stesso template ma contenuto distinto; i tre file `task-*.md` della radice di `docs/` esistono ancora.

## Wiki (second brain del modulo)

Il modulo mantiene un "second brain" strutturato sotto `wiki/`, con proprio indice
tematico gia' mantenuto: [wiki/index.md](wiki/index.md) (concetti, regole, memorie,
troubleshooting, integrazioni, fonti). Punti di rilievo:

- [wiki/README.md](wiki/README.md) — introduzione al wiki di modulo.
- [wiki/overview.md](wiki/reference/raccolta-interfaccia.md#overview-a7c4ded483), [wiki/overviews/completion-status.md](wiki/overviews/completion-status.md) — panoramica e stato di completamento.
- [wiki/concepts/index.md](wiki/concepts/index.md) — indice dei concetti (index.md duplicato maiuscolo, vedi Storico).
- [wiki/concepts/xotbase-resource-zen-pattern.md](wiki/reference/raccolta-architettura.md#xotbase-resource-zen-pattern-a36b3b0bb7), [wiki/concepts/queueable-action-execute-entrypoint.md](wiki/concepts/queueable-action-execute-entrypoint.md), [wiki/concepts/queueable-action-trait-mandatory.md](wiki/concepts/queueable-action-trait-mandatory.md) — pattern architetturali chiave.
- [wiki/concepts/activity-domain-focus.md](wiki/reference/raccolta-conoscenza.md#activity-domain-focus-38490dd38b), [wiki/concepts/activity-migration-ownership.md](wiki/reference/raccolta-architettura.md#activity-migration-ownership-94aad52f3b), [wiki/concepts/activity-log-attribute-changes-column.md](wiki/concepts/activity-log-attribute-changes-column.md), [wiki/concepts/activity-log-single-migration-contract.md](wiki/concepts/activity-log-single-migration-contract.md) — regole di dominio specifiche Activity.
- [wiki/concepts/spatie-activitylog-module-dependency.md](wiki/concepts/spatie-activitylog-module-dependency.md), [wiki/concepts/package-ownership-event-sourcing.md](wiki/reference/raccolta-conoscenza-parte-a.md#package-ownership-event-sourcing-8f84fbe92c) — ownership pacchetti.
- [wiki/concepts/testcase-hierarchy-architecture.md](wiki/concepts/testcase-hierarchy-architecture.md), [wiki/memories/testcase-hierarchy-decision.md](wiki/memories/testcase-hierarchy-decision.md) — decisione architetturale TestCase (variante datata `-2026-06-10` identica in Storico).
- [wiki/concepts/no-app-support-queueable-actions.md](wiki/concepts/no-app-support-queueable-actions.md), [wiki/concepts/no-services-no-support-queueable-actions.md](wiki/reference/raccolta-architettura.md#no-services-no-support-queueable-actions-5a3c50107f) — divieto `Services`/`Support`, solo Actions.
- [wiki/concepts/schemas-tables-pattern.md](wiki/concepts/schemas-tables-pattern.md), [wiki/concepts/model-migration-seeder-rule.md](wiki/concepts/model-migration-seeder-rule.md) — regola 1 modello = 1 migration + 1 seeder.
- [wiki/concepts/second-brain-local-discipline.md](wiki/concepts/second-brain-local-discipline.md), [wiki/concepts/context-mode-activity-discipline.md](wiki/concepts/context-mode-activity-discipline.md), [wiki/concepts/context-overflow-prevention.md](wiki/reference/raccolta-conoscenza-parte-a.md#context-overflow-prevention-4338d12e44) — disciplina agente e contesto.
- [wiki/concepts/claude-audit-static.md](wiki/concepts/claude-audit-static.md), [wiki/concepts/ponytail-audit.md](wiki/concepts/ponytail-audit.md) — audit statici.
- [wiki/concepts/composer-root-minimal-nwidart.md](wiki/reference/raccolta-conoscenza-parte-a.md#composer-root-minimal-nwidart-c5951a656e), [wiki/concepts/organizzativa-money.md](wiki/reference/raccolta-conoscenza-parte-a.md#organizzativa-money-a937a371c7), [wiki/concepts/jpgraph-guide.md](wiki/reference/raccolta-conoscenza-parte-a.md#jpgraph-guide-40fec0fb77) (variante di `jpgraph-guide.md` in root), [wiki/concepts/duplicate-method-bodies.md](wiki/concepts/duplicate-method-bodies.md), [wiki/concepts/method-name-homonyms.md](wiki/concepts/method-name-homonyms.md), [wiki/concepts/phpstan-compliance.md](wiki/concepts/phpstan-compliance.md), [wiki/concepts/phpstan-module-config-zero.md](wiki/concepts/phpstan-module-config-zero.md), [wiki/concepts/phpstan-pest-discipline.md](wiki/concepts/phpstan-pest-discipline.md), [wiki/concepts/pest-bootstrap-extend-ignore.md](wiki/reference/raccolta-verifiche-parte-d.md#pest-bootstrap-extend-ignore-7242c43c76), [wiki/concepts/testing.md](wiki/concepts/testing.md) — vari concetti puntuali.
- [wiki/rules/index.md](wiki/rules/index.md) (index.md duplicato, Storico), [wiki/rules/best-practices.md](wiki/rules/best-practices.md), [wiki/rules/queueable-action-execute-entrypoint.md](wiki/reference/raccolta-architettura.md#queueable-action-execute-entrypoint-f4f685020c).
- [wiki/skills/index.md](wiki/skills/index.md), [wiki/commands/index.md](wiki/commands/index.md), [wiki/memories/index.md](wiki/memories/index.md) — indici delle rispettive sotto-sezioni (ognuno con gemello index.md maiuscolo, vedi Storico).
- [wiki/sources/activity-core-sources.md](wiki/reference/raccolta-conoscenza-parte-a.md#activity-core-sources-15768b03ff) — fonti primarie del modulo.
- [wiki/how-to/gitmodules-sync-session.md](wiki/how-to/gitmodules-sync-session.md), [wiki/troubleshooting/git-merge-conflict-inventory.md](wiki/troubleshooting/git-merge-conflict-inventory.md), [wiki/troubleshooting/git-push-dual-remote.md](wiki/troubleshooting/git-push-dual-remote.md), [wiki/integrations/integration.md](wiki/reference/raccolta-conoscenza-parte-a.md#integration-bd31f05167), [wiki/integrations/laravel-13-upgrade.md](wiki/integrations/laravel-13-upgrade.md).
- [wiki/schema.md](wiki/schema.md), [wiki/log.md](wiki/log.md), [wiki/AGENTS.md](wiki/agents.md), [wiki/bmad-method.md](wiki/reference/raccolta-storie-e-requisiti-parte-c.md#bmad-method-58f06866a8) (stub puntatore), [wiki/project-roadmap.md](wiki/project-roadmap.md).
- [wiki/product/_da-riconciliare/product-strategy.md](wiki/product/_da-riconciliare/product-strategy.md) — gia' esplicitamente marcato "da riconciliare" dal path stesso.
- [wiki/_templates/concept.md](wiki/_templates/concept.md), [wiki/_templates/entity.md](wiki/_templates/entity.md), [wiki/_templates/source.md](wiki/_templates/source.md) — template per nuove pagine wiki, non contenuto.

`llm-wiki/` e' uno scaffold parallelo, in gran parte vuoto: [llm-wiki/index.md](llm-wiki/index.md)
dichiara esplicitamente "no concept/entity/source pages created yet". Contenuto reale
solo in [llm-wiki/AGENTS.md](llm-wiki/agents.md) e [llm-wiki/log.md](llm-wiki/log.md)
(`llm-wiki/AGENTS.md` duplicato maiuscolo, vedi Storico). I template
`llm-wiki/_templates/*.md` sono stub identici a quelli di `wiki/_templates/`.

## Governance, regole del modulo e igiene della documentazione

- [rules-index.md](wiki/reference/raccolta-funzionalita-parte-b.md#rules-index-f0aca9f681) — indice regole.
- [docs-health.md](wiki/reference/raccolta-funzionalita.md#docs-health-886fe905e7) — stato di salute della documentazione (gia' segnalava 190 file "top-level" prima di questo audit; ora sono 755).
- `docs-archive-policy.md`: file rimosso nel commit `a871d44e` del 2026-10-08 (verificato 2026-10-14); non esiste piu' in `docs/`.
- [module-root-hygiene.md](module-root-hygiene.md), [root-file-policy.md](root-file-policy.md), [root-files-hygiene.md](root-files-hygiene.md) — igiene della root del modulo (tre documenti distinti ma tematicamente sovrapposti).
- [no-ai-tool-scaffold-dirs.md](no-ai-tool-scaffold-dirs.md) — perche' certe cartelle scaffold da tool AI non devono esistere qui.
- [no-git-lfs.md](no-git-lfs.md) — Git LFS non si usa in questo progetto.
- [case-variant-collisions.md](wiki/reference/raccolta-funzionalita.md#case-variant-collisions-c048a665e8) — collisioni di nome per sola differenza di maiuscole (nel codice sorgente; vedi anche la sezione Storico di questo stesso indice per il fenomeno equivalente nei `.md`).
- [second-brain.md](wiki/reference/raccolta-funzionalita-parte-b.md#second-brain-b687e71ed3) — nota sul second brain di modulo.
- [agent-confidence-discipline.md](wiki/reference/raccolta-strumenti.md#agent-confidence-discipline-48e1c9807b), [agent-confidence-protocol.md](wiki/reference/raccolta-strumenti.md#agent-confidence-protocol-90e3946804), [confidence-guidelines.md](wiki/reference/raccolta-conoscenza.md#confidence-guidelines-610b14ddfd) — tre documenti quasi gemelli sulla disciplina di confidenza dell'agente (contenuto simile ma non identico, candidati a fusione futura).
- [agent-edit-discipline.md](wiki/reference/raccolta-strumenti.md#agent-edit-discipline-b255247561) — puntatore a disciplina edit/qualita'.
- [architecture-rules.md](architecture-rules.md) — puntatore regole architetturali.
- [dependencies.md](wiki/reference/raccolta-funzionalita.md#dependencies-1bdc56ae5b), [dependency-intelligence.md](wiki/reference/raccolta-funzionalita.md#dependency-intelligence-535a24e29f) — dipendenze del modulo.
- [gestionale-platform-activity-audit.md](gestionale-platform-activity-audit.md), [gestionale-platform-audit-mapping.md](wiki/reference/raccolta-verifiche-parte-b.md#gestionale-platform-audit-mapping-e9aa747630) — mappatura Activity vs Platform.AuditLog.

## Traduzioni

- [translations.md](translations.md) — traduzioni del modulo.
- [lang-link.md](lang-link.md) — collegamento alle traduzioni (versione piu' estesa 121 righe; varianti in Storico).

## Sicurezza

- [SECURITY.md](security.md) — documentazione di sicurezza (SECURITY.md duplicato maiuscolo, vedi Storico).

## Ambiente, tooling, MCP e QMD

- [env-development-configuration.md](env-development-configuration.md) — configurazione ambiente di sviluppo.
- [mcp-configuration.md](mcp-configuration.md) — configurazione server MCP.
- [mcp-server-recommended.md](mcp-server-recommended.md) — MCP consigliati per il modulo (MCP-SERVER-RECOMMENDED.md duplicato maiuscolo; `mcp_server_recommended.md`/`mcp-server-recommended.md` sono invece stub puntatori a Themes, vedi Storico — attenzione: 4 file quasi omonimi con due ruoli diversi).
- [qmd-setup.md](qmd-setup.md) — setup QMD per il modulo (qmd-setup.md duplicato maiuscolo, vedi Storico).
- [boost-skill-fix-summary.md](boost-skill-fix-summary.md) — fix skill Boost (`boost_skill_fix_summary.md` e' invece uno stub puntatore Themes, vedi Storico).
- [laravel-13-upgrade.md](laravel-13-upgrade.md) — upgrade Laravel 13 (contenuto simile a `wiki/integrations/laravel-13-upgrade.md`, non identico).

## Git, conflitti e sync multi-organizzazione

- [git-conflicts-resolution-summary.md](git-conflicts-resolution-summary.md) — risoluzione conflitti Git (`git-conflicts-resolution-sumy.md` e' uno stub puntatore Themes con refuso nel nome, vedi Storico).
- [conflict-resolution.md](conflict-resolution.md) — nota generale di conflict resolution.
- [merge-conflicts-list.md](merge-conflicts-list.md) — elenco file con marker di conflitto (`merge-conflict-files-list.md` e' uno stub puntatore Themes, nome quasi omonimo, vedi Storico).
- [git-multi-org-sync-handoff.md](wiki/reference/raccolta-strumenti.md#git-multi-org-sync-handoff-caa8b356a5) — handoff sync multi-org (STORY-003).
- [multi-org-sync-laraxot-provtv.md](wiki/reference/raccolta-funzionalita-parte-a.md#multi-org-sync-laraxot-provtv-95a6ff3265) — sincronizzazione laraxot + provtv.
- [wiki/how-to/gitmodules-sync-session.md](wiki/how-to/gitmodules-sync-session.md) — sessione di sync `.gitmodules`.
- [wiki/troubleshooting/git-merge-conflict-inventory.md](wiki/troubleshooting/git-merge-conflict-inventory.md) — inventario conflitti (variante datata `-2026-04-28` identica in Storico).
- [wiki/troubleshooting/git-push-dual-remote.md](wiki/troubleshooting/git-push-dual-remote.md) — push su doppio remote.

## Prompt operativi

- [prompts/fix.md](wiki/reference/raccolta-strumenti.md#fix-c7c111792a), [prompts/fix01.md](wiki/reference/raccolta-strumenti.md#fix01-3e19755bd8), [prompts/fix02.md](wiki/reference/raccolta-strumenti.md#fix02-4523ca5534), [prompts/fix03.md](prompts/fix03.md) — prompt di fix su connessione DB `activity`.
- [prompts/test01.md](wiki/reference/raccolta-verifiche-parte-c.md#test01-5eb92c738f) — prompt di test.

## Analisi storiche di dominio / modelli

- [modelli-factory-seeder-analisi.md](wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-b248e73702) — analisi modelli/factory/seeder multi-modulo (versione piu' estesa 373 righe; varianti in Storico).
- [models-analysis.md](wiki/reference/raccolta-architettura.md#models-analysis-fc6afa5bd5), [models-factory-seeder-analysis.md](wiki/reference/raccolta-architettura.md#models-factory-seeder-analysis-54cbe33bc4) — analisi equivalenti in inglese, scope solo Activity.
- [folio-volt-best-practices.md](wiki/reference/raccolta-conoscenza.md#folio-volt-best-practices-c484da2994) — best practice Folio + Volt.
- [frameworks.md](frameworks.md) — note di integrazione framework (FRAMEWORKS.md duplicato maiuscolo, vedi Storico).
- [project-structure.md](project-structure.md) — struttura di progetto (project-structure.md duplicato, vedi Storico).
- [quick-start.md](quick-start.md) — quick start (quick-start.md duplicato, vedi Storico).
- [on-demand-pattern.md](on-demand-pattern.md) — pattern on-demand del modulo (on-demand-pattern.md duplicato, vedi Storico).
- [performance-optimization.md](performance-optimization.md) — performance optimization (performance-optimization.md duplicato, vedi Storico).
- [performance/activity-log-optimization.md](performance/activity-log-optimization.md) — ottimizzazione log attivita' (versione piu' estesa 567 righe; 3 varianti + 3 copie in `performance/archive/` in Storico).
- [pandoc_guide.md](pandoc_guide.md) — generazione documentazione con Pandoc (PANDOC_GUIDE.md duplicato maiuscolo, vedi Storico).
- [tecnico/laraxot/module-activity.md](wiki/reference/raccolta-funzionalita-parte-b.md#module-activity-e1121f749a) — overview tecnica modulo (contiene anche un puntatore Themes in testa; `tecnico/laraxot/archive/module-activity.md` e' una versione archiviata piu' corta, vedi Storico).
- [CHANGELOG.md](CHANGELOG.md) — changelog del modulo (CHANGELOG.md e' un "documento unificato" diverso, non lo stesso changelog: verificarne il ruolo prima di consolidare).

## Storico / da consolidare

Questa sezione raccoglie i cluster di file quasi identici individuati con un confronto
automatico (nome normalizzato + conteggio righe) piu' alcuni duplicati trovati a mano.
**Nessuno di questi file e' stato toccato.** Per ciascun cluster e' indicato quale
variante e' collegata come riferimento primario nelle sezioni sopra.

### Varianti di sola maiuscola/minuscola o underscore/trattino (stesso contenuto)

`api.md`/`API.md` · `architecture.md`/`architecture.md` · `bad_practices.md`/`bad_practices.md` ·
`best_practices.md`/`best_practices.md` · `business_logic_analysis.md`/`business_logic_analysis.md` ·
`code_quality_analysis.md`/`CODE_QUALITY_ANALYSIS.md` · `consolidation-analysis.md`/`CONSOLIDATION_ANALYSIS.md` ·
`critical-migration-constraints.md`/`CRITICAL_MIGRATION_CONSTRAINTS.md` · `database-schema.md`/`database-schema.md` ·
`frameworks.md`/`FRAMEWORKS.md` · `index.md`/`index.md` · `migrations.md`/`MIGRATIONS.md` ·
`metodi_duplicati_analisi.md`/`metodi_duplicati_analisi.md` · `on-demand-pattern.md`/`on-demand-pattern.md` ·
`pandoc_guide.md`/`PANDOC_GUIDE.md` · `patterns.md`/`PATTERNS.md` · `performance-optimization.md`/`performance-optimization.md` ·
`phpmd-analysis.md`/`PHPMD-ANALYSIS.md` (+ stub `phpmd_analysis.md`/`PHPMD_ANALYSIS.md`) ·
`product_launch_plan.md`/`product_launch_plan.md` · `product_roadmap.md`/`product_roadmap.md` ·
`product_strategy.md`/`product_strategy.md` · `project-structure.md`/`project-structure.md` ·
`qmd-setup.md`/`qmd-setup.md` · `quality_report.md`/`QUALITY_REPORT.md` ·
`query_optimization_analysis.md`/`QUERY_OPTIMIZATION_ANALYSIS.md` (+ stub quasi vuoto `query-optimization-analysis.md`) ·
`quick-start.md`/`quick-start.md` · `SECURITY.md`/`SECURITY.md` · `sprint_planning.md`/`sprint_planning.md` ·
`tech-spec.md`/`TECH_SPEC.md` · `user_research.md`/`user_research.md` · `readme-update.md`/`readme_update.md` ·
`redundancy_analysis.md`/`redundancy_analysis.md` (entrambi stub vuoti) ·
`filament/filament-v4-icon-size-fix.md` (+ `filament-v4-icon-size-fix-attribute.md`, ex `-2.md`, `FILAMENT_V4_ICON_SIZE_FIX.md`, `filament_v4_icon_size_fix.md`) ·
`filament/filament-v4-upgrade.md` (+ `filament-v4-upgrade-documentation.md`, ex `-2.md`, `FILAMENT_V4_UPGRADE.md`, `filament_v4_upgrade.md`) ·
`filament/archive/filament-v4-icon-size-fix.md` (+ maiuscolo/underscore) ·
`filament/archive/filament-v4-upgrade.md` (+ maiuscolo/underscore) ·
`guides/event-sourcing.md`/`guides/event_sourcing.md` (stub) ·
`guides/archive/event-sourcing.md`/`guides/archive/event_sourcing.md` ·
`llm-wiki/agents.md`/`llm-wiki/AGENTS.md` ·
`performance/activity-log-optimization.md` (+ `activity-log-optimization-module.md`, ex `-2.md`, `ACTIVITY_LOG_OPTIMIZATION.md`, `activity_log_optimization.md`) ·
`performance/archive/activity-log-optimization.md` (+ maiuscolo/underscore/`-renamed.md`) ·
`roadmap/00-index.md`/`roadmap/00-index.md` · `wiki/AGENTS.md`/`wiki/AGENTS.md` ·
`wiki/PROJECT-ROADMAP.md`/`wiki/project-roadmap.md` · `wiki/schema.md`/`wiki/schema.md` ·
`wiki/commands/index.md`/`wiki/commands/index.md` · `wiki/concepts/index.md`/`wiki/concepts/index.md` ·
`wiki/memories/index.md`/`wiki/memories/index.md` · `wiki/rules/index.md`/`wiki/rules/index.md` ·
`wiki/skills/index.md`/`wiki/skills/index.md` · `tecnico/laraxot/archive/module-activity.md`/`module_activity.md` ·
`use_cases/shop/archive/console-commands.md`/`console_commands.md` (entrambi stub vuoti) ·
`00-index.md`/`00-index.md` (+ `00-index-documentation.md` quasi vuoto).

**Nota**: `bad-practices.md`, `best-practices.md`, `code-quality.md`, `mcp_server_recommended.md`/`mcp-server-recommended.md`,
`boost_skill_fix_summary.md`, `phpmd_analysis.md`/`PHPMD_ANALYSIS.md` non sono duplicati del contenuto reale:
sono stub con frontmatter `canonical:` che puntano a `Themes/docs/shared-components/...` (vedi sezione dedicata
sotto). Coesistono per coincidenza di nome con le varianti che invece hanno contenuto reale — non vanno confusi.

### Numerazioni progressive (`-1`, `-2`, `-duplicate`, `-latest`) con contenuto quasi identico

`advanced-event-sourcing-patterns.md` (+ `-1.md`, `-duplicate.md`, `advanced_event_sourcing_patterns.md`, e imparentato `advanced-event-sourcings.md`) ·
`business-logic-analysis.md` (+ `-1.md`) · `dry-kiss-analysis.md` (+ `-latest.md`, `-.md`) ·
`errori-migrazione-activity-table-lezioni.md` (+ `-1.md`, `errori_migrazione_activity_table_lezioni.md`) ·
`filament-errors.md` (+ `-duplicate.md`, `filament_errors.md`) ·
`filament-resource-guidelines.md` (+ `-1.md`, maiuscolo, underscore) ·
`lang-link.md` (+ `-1.md`, `-duplicate.md`, `lang_link.md`) ·
`login-test-implementation-summary.md` (+ `-1.md`, underscore) ·
`login-test-implementation-sumy.md` (+ `-1.md`, refuso di "summary") ·
`metodi-duplicati-analisi.md` (+ maiuscolo/underscore) · `modelli-factory-seeder-analisi.md` (+ `-1.md`, underscore) ·
`phpstan-analysis-november.md`/`phpstan-analysis-november-2025.md` · `phpstan-fixes.md` (+ `-1.md`, stub underscore) ·
`phpstan-fixes-activity.md` (+ `-1.md`, underscore) · `quality-status.md` (+ `-.md`, `-2025-11.md`; `-nov.md` e' stub) ·
`event-sourcing-examples-duplicate.md`/`event_sourcing_examples.md` (+ stub `event-sourcing-examples.md`) ·
`event-sourcing-introduction-duplicate.md`/`event_sourcing_introduction.md` (+ stub `event-sourcing-introduction.md`) ·
`test-archive-1.md`/`test-archive-2.md` (entrambi vuoti).

### Collisione di naming con contenuto diverso (attenzione, non fondere alla cieca)

- `module-analysis.md` (87 righe, "Comprehensive Analysis") vs `module_analysis.md` (319 righe, "Modulo Activity - Logging e Event Sourcing"): nomi quasi identici, contenuto diverso. `module_analysis.md` e' invece un quasi-duplicato di `module.md` (320 righe, stesso titolo).
- `structure.md` (root, 414 righe) vs `architecture/structure.md` (413 righe): stesso titolo "Modulo Activity", da verificare a mano se sono la stessa cosa copiata in due posti o se sono divergenti.
- `testing-structure-login-analysis.md` (root, 186 righe) vs `architecture/testing-structure-login-analysis.md` (174 righe): stesso titolo "Struttura Corretta dei Test di Login - Analisi Completa".
- `mcp-server-recommended.md`/`MCP-SERVER-RECOMMENDED.md` (contenuto reale, 23 righe) vs `mcp_server_recommended.md`/`mcp-server-recommended.md` (stub puntatore Themes, 7 righe): quattro file quasi omonimi, due ruoli diversi.
- `bad-practices.md`/`best-practices.md` (trattino, stub puntatore Themes) vs `bad_practices.md`/`best_practices.md` (underscore, contenuto reale locale): stesso schema del punto precedente.
- `git-conflicts-resolution-summary.md` (contenuto reale) vs `git-conflicts-resolution-sumy.md` (stub puntatore Themes, refuso "sumy" per "summary").
- `merge-conflicts-list.md` (contenuto reale) vs `merge-conflict-files-list.md` (stub puntatore Themes, nome simile ma non identico).

### Duplicazione sistemica: serie numerata + alias senza numero

Interessa `docs/roadmap/` e i tre alberi `docs/use_cases/{bank,prediction_market,shop}/`:
ogni sezione ha sia un file numerato (`01-introduzione.md`, `02-architettura.md`, ...) sia
un alias omonimo senza numero (`introduzione.md`, `architettura.md`, ...) con contenuto
quasi identico. La serie numerata e' quella collegata come riferimento di lettura nelle
sezioni sopra; gli alias non sono cancellati. Esempio verificabile:

```bash
find Modules/Activity/docs/use_cases Modules/Activity/docs/roadmap -regextype posix-extended \
  -regex '.*/[0-9]{2}-[a-z-]+\.md'
```

### Configuration
The module can be configured through the `config/activity.php` file:
- Log retention policies
- Activity types to track
- Database connection settings

63 file sotto `docs/` sono stub minimi (6-7 righe) con frontmatter `module: theme` +
`canonical: ../../../Themes/docs/shared-components/...` (pattern architetturale
intenzionale di "on-demand", non un incidente di duplicazione): `ai-methodologies.md`,
`aws_test_vs_database_connection.md`, `bad-practices.md`, `best-practices.md`,
`boost_skill_fix_summary.md`, `business-logic.md`, `code-quality.md`, `codex-error-fix.md`,
`event-sourcing-examples.md`, `event-sourcing-introduction.md`, `event-sourcing.md`,
`filament/filament-v4-upgrade.md`, `filaments.md`, `file-naming-rules.md`,
`git-conflicts-resolution-sumy.md`, `guides/event-sourcing.md`, `guides/event_sourcing.md`,
`jpgraph.md`, `logging_optimization.md`, `login-test-implementation.md`,
`mcp_server_recommended.md`, `mcp-server-recommended.md`, `merge-conflict-files-list.md`,
`metodiuplicati-analisi.md`, `migration-filament.md`, `migration-filament.md`,
`migrazione-filament.md`, `migrazione-filament.md`, `outputs/README.md`,
`performance/archive/activity_log_optimization-renamed.md`, `phpinsightss.md`,
`phpmd.md`, `phpmd.md`, `phpmd_analysis.md`, `PHPMD_ANALYSIS.md`, `phpmds.md`,
`phpstan.md`, `phpstan_fixes.md`, `quality-status-nov.md`, `query-optimization.md`,
`query-optimization-analysis.md`, `raw/README.md`, `redundancy_analysis.md`,
`redundancy_analysis.md`, `simplechartwidget-quality-analysis.md`,
`tecnico/laraxot/module_activity.md`, `wiki/bmad-method.md`, e le varianti "best-practice"/
"analysis"/"flusso-utente"/"console-commands" dentro `use_cases/bank/`,
`use_cases/prediction_market/` e `use_cases/shop/` (incluso `use_cases/shop/archive/`).
Non richiedono consolidamento: sono puntatori voluti, non copie accidentali.

## Related Modules
- [User Module](../User/docs/README.md) - User authentication and management
- [Notify Module](../Notify/docs/index.md) - Notification system
- [Xot Module](../Xot/docs/index.md) - Core base classes
- [User Module](../user/docs/readme.md) - User authentication and management
- [Notify Module](../notify/docs/index.md) - Notification system
- [Xot Module](../xot/docs/index.md) - Core base classes

## Related Modules

## Related Modules
- [User Module](../User/docs/README.md) - User authentication and management
- [Notify Module](../Notify/docs/index.md) - Notification system
- [Xot Module](../Xot/docs/index.md) - Core base classes
- [User Module](../user/docs/README.md) - User authentication and management
- [Notify Module](../notify/docs/index.md) - Notification system
- [Xot Module](../xot/docs/index.md) - Core base classes

Quattro copie parallele dello stesso lotto di file di test/placeholder, quasi tutte a
0-3 righe (`archived-note.md`, `documentation*.md`, `2024-03-27.md`, `test*.md`,

Quattro copie parallele dello stesso lotto di file di test/placeholder, quasi tutte a
0-3 righe (`archived-note.md`, `documentation*.md`, `test*.md`,
`import-placeholder*.md`, `filament*.md`, `changelog*.md`): presenti sia direttamente
in `docs/` (es. `test02.md`, `test-archive-1.md`, `archived-note.md`), sia in
`docs/root-md-files/`, `docs/root-txt-files/` e `docs/raw/root-import/`. Non collegati
individualmente in questo indice perche' privi di contenuto informativo; elencabili con:

```bash
find Modules/Activity/docs/root-md-files Modules/Activity/docs/root-txt-files \
  Modules/Activity/docs/raw/root-import -name '*.md'
```

Questi 4 gruppi restano come testimonianza storica di un import automatico mal riuscito
(vedi anche `docs/no-ai-tool-scaffold-dirs.md` per la policy su cartelle-scaffold).

### File placeholder vuoti (solo titolo H1, zero contenuto)

`domain-logic.md`, `data-models.md`, `validation.md`, `integration.md`, `workflows.md`,
cartelle di import grezzo sopra citate (49 file a 0 righe in tutto il modulo).

## Numeri di questo audit

- File `.md` totali sotto `docs/`: 755.
- Cluster di duplicati quasi identici individuati (nome normalizzato + confronto righe): 92, per 227 file coinvolti.
- File completamente vuoti (0 righe): 49.
- File stub con puntatore `canonical:` verso `Themes/docs/shared-components/`: 73 (di cui 6 template `_templates/`, 4 ibridi con contenuto reale aggiuntivo, 63 stub puri).
- File indicizzati esplicitamente per argomento in questo documento: la quasi totalita' dei restanti file con contenuto reale; le eccezioni (import grezzo/placeholder vuoti) sono referenziate per gruppo con comando `find` riproducibile, non singolarmente.
## Naming dei file (nessuna data nel nome)

Audit qualita' #64: tutti i `.md` con data/timestamp nel nome sono stati rinominati
(la data e' ora nel frontmatter `created:`) oppure uniti al file canonico omonimo;
i placeholder vuoti datati di `raw/root-import/` sono stati rimossi.
Dettagli: [stories/0011-audit-qualita.story.md](stories/0011-audit-qualita.story.md). Verifica:

```bash
python3 -I bashscripts/tools/docs/md-filenames.py check --paths laravel/Modules/Activity/docs
```

Esempi ancora presenti: `documentation-2024-03-27.md`, `quality-status-2025-11.md`,
`stories/0007-phpstan-cleanup-activity.story.md`,
`bmad/stories/*-20260928*.story.md`, `wiki/troubleshooting/git-merge-conflict-inventory-april.md`,
`raw/root-import/*2024*`. Procedura: [docs-clean.md](../../../../bashscripts/docs/prompts/docs-clean.md).

## Troubleshooting

- Performance log grandi, entry mancanti, config: vedi wiki troubleshooting del modulo.
- File vuoti/import grezzo: referenziati per gruppo sopra, non cancellare a tappeto.

## Mappa delle cartelle

Elenco generato dall'audit qualita' (issue #64): ogni cartella di `docs/` con il numero di file `.md`.
Le cartelle di import grezzo (`raw/`, `root-*-files/`), immagini e log sono escluse.

| Cartella | File .md |
|---|---|
| [`actions/`](actions/) | 1 |
| [`architecture/`](architecture/) | 3 |
| [`archive/`](archive/) | 34 |
| [`bmad/`](bmad/index.md) | 56 |
| [`charts/`](charts/README.md) | 1 |
| [`concepts/`](concepts/) | 1 |
| [`database/`](database/) | 1 |
| [`development/`](development/) | 1 |
| [`ecc/`](ecc/) | 2 |
| [`epics/`](epics/) | 1 |
| [`errori/`](errori/) | 7 |
| [`filament/`](filament/) | 10 |
| [`guides/`](guides/) | 4 |
| [`investigation/`](investigation/) | 2 |
| [`llm-wiki/`](llm-wiki/index.md) | 6 |
| [`performance/`](performance/) | 4 |
| [`prompts/`](prompts/) | 6 |
| [`quality-analysis/`](quality-analysis/) | 1 |
| [`roadmap/`](roadmap/index.md) | 32 |
| [`stories/`](stories/) | 9 |
| [`tasks/`](tasks/) | 36 |
| [`tecnico/`](tecnico/) | 4 |
| [`testing/`](testing/) | 4 |
| [`troubleshooting/`](troubleshooting/) | 1 |
| [`ui-ux/`](ui-ux/) | 1 |
| [`use-cases/`](use-cases/) | 1 |
| [`use_cases/`](use_cases/) | 116 |
| [`wiki/`](wiki/index.md) | 105 |
