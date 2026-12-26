---
title: "Notify Module Documentation"
type: index
tags: [notify, docs]
module: Notify
created: 2026-07-20
updated: 2026-12-24
qmd: "notify documentazione index module documentation notifiche canali contratti ADR"
issues:
  - "https://github.com/laraxot/module_notify_fila5/issues/56"
  - "https://github.com/laraxot/module_notify_fila5/issues/81"
discussions:
  - "https://github.com/laraxot/module_notify_fila5/discussions/57"
related:
  - ../README.md
  - notifications/README.md
  - contracts/index.md
  - adr/index.md
---

  - contracts/index.md
  - adr/index.md
---

# Notify Module Documentation

Indice canonico della documentazione del modulo Notify: notifiche multi-canale
(email, SMS, WhatsApp, Telegram e push), template, provider e contratti delle
Action.

## Scopo e principi

- **Modularità:** il modulo resta riusabile tra progetti e tenant.
- **Estensibilità:** nuovi provider entrano tramite le astrazioni esistenti,
  senza duplicare la logica dei canali.
- **Affidabilità:** error handling, logging e queueing sono parte del contratto
  di consegna.

## Architettura e configurazione

- [Scopo](wiki/reference/raccolta-funzionalita.md#scopo-5d013d0bdc)
- [Architettura](./architecture.md)
- [Struttura del progetto](./project-structure.md)
- [Sistema mail su database](wiki/reference/raccolta-architettura.md#database-mail-system-3365cd9b5f)
- [Provider di notifica](./notification-providers-guide.md)
- [Layout mail](./mail-layouts-guide.md)
- [Migrazione dei template mail](./mail-template-migration-guide.md)
- [Design moderno delle email](./modern-email-design-patterns.md)
- [Configurazione SMS](wiki/reference/raccolta-strumenti.md#sms-config-structure-b742ed8089)
- [Traduzioni Notify](./notify-translation-guide.md)

## Canali

- [Panoramica notifiche](./notifications/README.md)
- [Notifiche multi-canale](wiki/reference/raccolta-funzionalita.md#multi-channel-notifications-6303ec5d66)
- [Implementazione SMS](wiki/reference/raccolta-funzionalita.md#sms-implementation-details-29a6d27ffb)
- [Guida Telegram](wiki/reference/raccolta-conoscenza.md#telegram-notifications-guide-5f0cc74639)

## Contratti, decisioni e lavoro corrente

- [Contratti delle Action](./contracts/index.md)
- [Indice dei contratti](./contracts/index.md)
- [Decisioni architetturali](./adr/index.md)
- [Story BMAD](./stories/)
- [Funzionalità mancanti](wiki/reference/raccolta-funzionalita.md#missing-features-6d3ac5c262)
- [Roadmap dei miglioramenti](./roadmap-miglioramenti.md)
- [Changelog](./CHANGELOG.md)

## Regola di manutenzione

Questo file è un indice, non un archivio di sessioni. Le decisioni durature
vanno in ADR o nella wiki del modulo; gli esiti di lavoro vanno nelle story
BMAD. La documentazione storica resta in `archive/docs-legacy/` quando esiste,
senza duplicare il contenuto nell'indice corrente.

## Altre voci

- [Purpose](./purpose.md)
- [BMAD](./bmad/00-index.md)
- [ECC](./ecc/00-index.md)
- [Troubleshooting](wiki/reference/raccolta-interfaccia.md#troubleshooting-4fdfa57f3f)
- [Documentazione Generale SaluteOra](../../../../docs/README.md)
- [Modulo Xot](../../Xot/docs/README.md)
- [Modulo Lang](../../Lang/docs/README.md)
- [Modulo UI](../../UI/docs/README.md)
- [Convenzioni di Naming](testing/naming-conventions.md) - Standard per i nomi di file e classi
- [Index](./mail-templates/index.md) - Indice della documentazione sui template email
- [Index](./notifications/index.md) - Indice della documentazione sulle notifiche
