---
title: "Notify Module: Document"
type: docs/bmad
status: active
module: Notify
scope: documentation
bmad_version: 1.0
updated: 2026-11-23
tags: [docs, notify, bmad]
qmd: "**indice documentazione modulo notify** notify"
created: 2026-11-23
updated: 2026-10-06
tags: [docs, notify, bmad]
qmd: "**indice documentazione modulo notify** notify"
---

# 📚 **Indice Documentazione Modulo Notify**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.1.0

## 🎯 **Lettura Essenziale**
1. [README.md](./readme.md) - Panoramica completa e Quick Start.
2. [roadmap.md](../../roadmap.md) - Evoluzione 2026: Multi-channel API e AI Templates.
3. [philosophy.md](../../wiki/reference/raccolta-conoscenza.md#philosophy-7b0270b522) - "Essere Connessi": filosofia delle notifiche in tempo reale.

## 🏗️ **Architettura & Canali**
- 📧 **[Email System](../../wiki/reference/raccolta-storie-e-requisiti.md#email-templates-b55803d8cb)** - Gestione template dinamici e stagionali (Spatie integration).
- 💬 **[SMS & WhatsApp](../../wiki/reference/raccolta-storie-e-requisiti.md#whatsapp-integration-6113a4bcae)** - Integrazione con NetFun e altri provider.
- 🚀 **[Bulk Notifications](./send-notification-bulk-action.md)** - Azioni massive per migliaia di utenti.
- 🧱 **[Base Templates](../../wiki/reference/raccolta-funzionalita.md#base-templates-82b0cc55ae)** - Struttura HTML responsive per messaggi transazionali.

## ⚙️ **Configurazione Avanzata**
- 📦 **[Composer Dependencies](../../wiki/reference/raccolta-funzionalita.md#composer-dependencies-315a810885)** - Firebase, FCM, Telegram: package nel modulo Notify, mai nel root.
- 📦 **[Riferimento pacchetti](../../../../docs/composer-packages-reference.md)** | [Inventario 312 pacchetti](../../../../docs/architecture/composer-packages-full-inventory.md) - AWS, Telegram, Postmark, Spatie mail templates
- 🛠️ **[Channel Provider](../../wiki/reference/raccolta-storie-e-requisiti.md#provider-actions-architecture-469d22ab0c)** - Come estendere il modulo con nuovi driver.
- 🏷️ **[Acronym Naming](../../wiki/reference/raccolta-storie-e-requisiti.md#acronym-naming-conventions-a011b8eded)** - Standard per la denominazione dei driver e canali.
- 🔄 **[Queue Management](./monitoring.md)** - Monitoraggio delle code e dei fallback.

## 🧪 **Qualità e Sviluppo**
- ✅ **[PHPStan Analysis](./phpstan-fixes.md)** - Report di conformità Level 10.
- 🚨 **[PHPStan Cluster 2026-03-10](./phpstan-cluster-2026-03-10.md)** - Modelli canonici mancanti per log/canali e impatto su factory/controller.
- 🧭 **[No Orphan Http Controllers](./no-orphan-http-controllers.md)** - I controller web senza route o boundary chiaro non devono restare nel modulo.
- 🚫 **[No NotificationTrackingController](./no-notification-tracking-controller.md)** - Il tracking notifiche non deve vivere in un controller HTTP legacy.
- 🔄 **[Queue Management](../../wiki/reference/raccolta-funzionalita.md#monitoring-5ca05a10f7)** - Monitoraggio delle code e dei fallback.
- 📧 **[Email System](../../wiki/reference/raccolta-funzionalita.md#email-templates-a56a7312f2)** - Gestione template dinamici e stagionali (Spatie integration).
- 💬 **[SMS & WhatsApp](../../wiki/reference/raccolta-funzionalita.md#whatsapp-integration-5127228c33)** - Integrazione con NetFun e altri provider.
- 🚀 **[Bulk Notifications](../../wiki/reference/raccolta-architettura.md#send-notification-bulk-action-569569250f)** - Azioni massive per migliaia di utenti.
- 🧱 **[Base Templates](../../wiki/reference/raccolta-funzionalita.md#base-templates-82b0cc55ae)** - Struttura HTML responsive per messaggi transazionali.

## ⚙️ **Configurazione Avanzata**
- 📦 **[Composer Dependencies](../../wiki/reference/raccolta-funzionalita.md#composer-dependencies-315a810885)** - Firebase, FCM, Telegram: package nel modulo Notify, mai nel root.
- 📦 **[Riferimento pacchetti](../../../../docs/composer-packages-reference.md)** | [Inventario 312 pacchetti](../../../../docs/architecture/composer-packages-full-inventory.md) - AWS, Telegram, Postmark, Spatie mail templates
- 🛠️ **[Channel Provider](../../wiki/reference/raccolta-architettura.md#provider-actions-architecture-df4db26ef7)** - Come estendere il modulo con nuovi driver.
- 🏷️ **[Acronym Naming](../../wiki/reference/raccolta-funzionalita.md#acronym-naming-conventions-e90255b763)** - Standard per la denominazione dei driver e canali.
- 🔄 **[Queue Management](../../wiki/reference/raccolta-funzionalita.md#monitoring-5ca05a10f7)** - Monitoraggio delle code e dei fallback.

## 🧪 **Qualità e Sviluppo**
- ✅ **[PHPStan Analysis](phpstan-fixes.md)** - Report di conformità Level 10.
- 🚨 **[PHPStan Cluster 2026-03-10](../../phpstan-cluster.md)** - Modelli canonici mancanti per log/canali e impatto su factory/controller.
- 🧭 **[No Orphan Http Controllers](../../wiki/reference/raccolta-funzionalita.md#no-orphan-http-controllers-7d7baa3473)** - I controller web senza route o boundary chiaro non devono restare nel modulo.
- 🚫 **[No NotificationTrackingController](../../wiki/reference/raccolta-funzionalita.md#no-notification-tracking-controller-7ab09dbf7d)** - Il tracking notifiche non deve vivere in un controller HTTP legacy.
- 🔬 **[Testing Guidelines](./testing.md)** - Mocking dei canali e verifica invio.
- 📘 **[Docs-First Workflow](../../wiki/reference/raccolta-funzionalita.md#docs-first-workflow-6d85cd30cd)** - Sequenza obbligatoria docs -> codice -> tracking GitHub.
- 🧪 **PSR-4 Test Helpers** - Nei file Pest usare helper anonimi o support file dedicati; evitare classi top-level extra che rompono `composer dump-autoload`.

## 🪮 **Ponytail audit**
- 📋 **[Over-engineering audit](../../wiki/reference/raccolta-interfaccia.md#ponytail-audit-over-engineering-3b0962b141)** - SMS multi-driver, policy stub, remediation `.bak`.
- 🧾 **[SMS Actions consolidation decision](../../wiki/reference/raccolta-architettura.md#sms-actions-consolidation-ec083325ef)** - Cosa è stato consolidato in `.bak`, cosa resta attivo (netfun/smsfactor raggiungibili da Filament `SendSmsPage`) e perché.

## 🧹 **Manutenzione**
- 🗑️ **[Cleanup Plan](../../wiki/reference/raccolta-storie-e-requisiti.md#translation-cleanup-plan-0fef21f627)** - Rimozione dei 500+ file obsoleti accumulati.
- 🛡️ **[Security Analysis](../../wiki/reference/raccolta-storie-e-requisiti.md#security-analysis-4abd7623e9)** - Protezione dei webhook dei provider (es. WhatsApp).

## 🔗 **Moduli Correlati**
- [Xot](../../xot/docs/readme.md) - Dispatcher centrale.
- [User](../../user/docs/readme.md) - Definizione dei destinatari e preferenze.
- 🧭 **[No Orphan Http Controllers](../../wiki/reference/raccolta-funzionalita.md#no-orphan-http-controllers-7d7baa3473)** - I controller web senza route o boundary chiaro non devono restare nel modulo.
- 🚫 **[No NotificationTrackingController](../../wiki/reference/raccolta-funzionalita.md#no-notification-tracking-controller-7ab09dbf7d)** - Il tracking notifiche non deve vivere in un controller HTTP legacy.
- 🔬 **[Testing Guidelines](../../wiki/reference/raccolta-interfaccia.md#testing-c7f6993de0)** - Mocking dei canali e verifica invio.
- 📘 **[Docs-First Workflow](../../wiki/reference/raccolta-funzionalita.md#docs-first-workflow-6d85cd30cd)** - Sequenza obbligatoria docs -> codice -> tracking GitHub.
- 🧪 **PSR-4 Test Helpers** - Nei file Pest usare helper anonimi o support file dedicati; evitare classi top-level extra che rompono `composer dump-autoload`.

## 🪮 **Ponytail audit**
- 📋 **[Over-engineering audit](../../wiki/reference/raccolta-interfaccia.md#ponytail-audit-over-engineering-3b0962b141)** - SMS multi-driver, policy stub, remediation `.bak`.
- 🧾 **[SMS Actions consolidation decision](../../wiki/reference/raccolta-architettura.md#sms-actions-consolidation-ec083325ef)** - Cosa è stato consolidato in `.bak`, cosa resta attivo (netfun/smsfactor raggiungibili da Filament `SendSmsPage`) e perché.

## 🧹 **Manutenzione**
- 🗑️ **[Cleanup Plan](../../wiki/reference/raccolta-funzionalita.md#translation-cleanup-plan-8f3443778d)** - Rimozione dei 500+ file obsoleti accumulati.
- 🛡️ **[Security Analysis](../../wiki/reference/raccolta-interfaccia.md#security-analysis-411d019828)** - Protezione dei webhook dei provider (es. WhatsApp).

## 🔗 **Moduli Correlati**
- [Xot](../../../../Xot/docs/README.md) - Dispatcher centrale.
- [User](../../../../User/docs/README.md) - Definizione dei destinatari e preferenze.

---
*Documentazione conforme agli standard Laraxot - DRY + KISS + SOLID*

## Dependency Intelligence

- [Dependency intelligence](../../wiki/reference/raccolta-funzionalita.md#dependency-intelligence-535a24e29f)
- [Dependency intelligence](../../wiki/reference/raccolta-funzionalita.md#dependency-intelligence-535a24e29f)
- [Dependency intelligence](../../wiki/reference/raccolta-funzionalita.md#dependency-intelligence-535a24e29f)
