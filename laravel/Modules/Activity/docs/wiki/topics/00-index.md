---
title: "Topic 00-index"
type: digest
status: active
qmd: "digest ceiling 100 00-index"
---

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
| [purpose.md](./purpose.md) | perché esiste il modulo |
| [architecture.md](./architecture.md) | mappa reale del codice |
| [decision-log.md](./decision-log.md) | decisioni (D-0…D-4) |
| [epics.md](./epics.md) | epic E1–E5 dai finding |
| [brainstorming.md](./brainstorming.md) | opzioni aperte |
| [audit.md](./audit.md) | sintesi + gate |
| [audits/0008-activity-audit.md](../../stories/0008-activity-audit.md) | **audit profondo** (SSoT dei finding) |
| [piano-miglioramento.md](../../bmad/piano-miglioramento.md) | piano P1/P2 |
| [stories/0031-module-bmad-audit.story.md](../../stories/0031-module-bmad-audit.story.md) | story dell'audit |
| [ECC](../ecc/00-index.md) | checklist e stato controlli |
| [purpose.md (root docs)](../purpose.md) | scopo del modulo nella documentazione generale |
| [purpose.md (root docs)](../purpose.md) | scopo del modulo nella documentazione generale |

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
- [Risks](../reference/raccolta-storie-e-requisiti-parte-b.md#05-risks-a3c00940d0)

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
- 🎯 **[Event Sourcing](../reference/raccolta-conoscenza-parte-a.md#event-sourcing-2b586fa871)** - Dettagli sull'implementazione degli eventi di dominio.
- 🔧 **[Actions Calling Actions](./actions-calling-actions-pattern.md)** - Pattern per la composizione delle azioni di logging.

## 📊 **Filament & UI**
- 📈 **[Filament Resources](../filament-resources-3.md)** - Gestione Log e Analytics nell'Admin Panel.
- 📉 **[Analytics Widgets](../reference/raccolta-interfaccia.md#dual-label-chart-widget-implementation-bb57a3d079)** - Implementazione dei grafici e delle statistiche.
- 🧭 **[Nested Resources](../reference/raccolta-interfaccia.md#filament-5-nested-resources-complete-guide-48dfa34323)** - Guida alle risorse nidificate in Filament v5.

## 🧪 **Qualità e Testing**
