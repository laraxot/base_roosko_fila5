---
issues: []
discussions: []
title: "📚 **Indice Documentazione Modulo Lang**"
module: "Lang"
type: concept
tags: [lang, service, helper, text]
created: 2026-07-14
updated: 2026-07-14
qmd: "lang service helper text"
related:
  - "./italian-text-refined-audit-report.md"
---
# 📚 **Indice Documentazione Modulo Lang**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 1.5.0

## 🎯 **Lettura Essenziale**
1. [readme.md](./readme.md) - Panoramica del sistema di internazionalizzazione.
2. [roadmap.md](./roadmap.md) - Evoluzione 2026: Traduzioni AI e centralizzazione.
3. [philosophy.md](./philosophy.md) - La lingua come infrastruttura: filosofia Laraxot.

## 🏗️ **Configurazione e Setup**
- 🌍 **[Locale Management](./locale-management.md)** - Gestione delle lingue attive e default.
- 🛣️ **[Route Localization](../../reference/raccolta-funzionalita-parte-b.md#laravel-localization-folio-integration-9652cdcea5)** - Integrazione con Folio e Volt per URL localizzati.
- ⚙️ **[Service Provider](../../reference/raccolta-funzionalita-parte-a.md#lang-service-provider-improvements-11c10aa31b)** - Architettura del caricamento dinamico delle traduzioni.

## 🏷️ **Naming & Standards**
- 🚫 **[No Hardcoded Labels](../../../filament-label.md)** - Perché non usiamo mai `->label()` o `->placeholder()`.
- 🗂️ **[Translation Keys](../../reference/raccolta-conoscenza.md#translation-keys-best-practices-beb0767b93)** - Convenzioni per la struttura delle chiavi (module::file.key).
- 📜 **[Enum Translation](./enum-translation-pattern-implementation.md)** - Pattern per la traduzione automatica degli Enum.

## 🚀 **Funzionalità Avanzate**
- ⚡ **[Auto-Registration](./autoregistration-commands.md)** - Comandi Artisan per scoprire e registrare nuove chiavi.
- 🤖 **[Automatic Translations](./automatic-translations.md)** - (DAB) Integrazione con motori di traduzione esterna.
- 📝 **[Translation File Editor](../../../translation-file-editor.md)** - UI per la modifica dei file `.php` di lingua.

## 🧪 **Qualità e Testing**
- ✅ **[PHPStan Analysis](./phpstan-analysis-lang.md)** - Report di conformità Level 10.
- 🔬 **[Testing Guidelines](./testing.md)** - Verifica della presenza delle chiavi di traduzione.
- 🐒 **[Chaos Monkey Translation Fallbacks](./chaos-monkey-translation-fallbacks.md)** - Protocollo di recovery su regressioni i18n.

## 🧹 **Manutenzione**
- 🗑️ **[Cleanup Plan](./docs-naming-convention-fix.md)** - Rimozione dei 260+ file obsoleti.

## 🔗 **Moduli Correlati**
- [Xot](../../xot/docs/readme.md) - Base framework e classi `XotBaseChartWidget`.
- [UI](../../ui/docs/readme.md) - Componenti Blade e Filament che consumano le traduzioni.

- [Xot](../../xot/docs/readme.md) - Base framework e classi `XotBaseChartWidget`.
- [UI](../../ui/docs/readme.md) - Componenti Blade e Filament che consumano le traduzioni.

---
*Documentazione conforme agli standard Laraxot - DRY + KISS + SOLID*
# Documentation Index
## 📋 **Documenti Prodotto & Sviluppo**

### Product
| File | Scopo |
|------|-------|
| PRD.md | Product Requirements |
| product-roadmap.md | Roadmap |
| product-strategy.md | Strategy |
| product-launch-plan.md | Launch Plan |

### Development
| File | Scopo |
|------|-------|
| gsd_workflow.md | GSD Workflow |
| sprint-planning.md | Sprint Planning |
| user-research.md | User Research |

## 📦 **Pacchetti Composer**
- [Riferimento composer packages](../../../../bashscripts/ai/wiki/memories/composer-packages-reference.md)
- [Package Dependency Chaos Map](../../reference/raccolta-funzionalita-parte-c.md#package-dependency-chaos-map-726eb1c339)
- `mcamara/laravel-localization` - URL localizzati
- `lara-zeus/spatie-translatable` - Campi Filament tradotti
- `rinvex/countries` - Dati paesi
- `spatie/laravel-sluggable` - Slug multilingua

## 🔗 **Moduli Correlati**
- [Xot](../../Xot/docs/readme.md) - Base framework e classi `XotBaseChartWidget`.
- [UI](../../UI/docs/readme.md) - Componenti Blade e Filament che consumano le traduzioni.
- [agents.md](../../../../agents.md) - Project guidelines

- [AGENTS.md](../../../../AGENTS.md) - Project guidelines

---
*Documentazione conforme agli standard Laraxot - DRY + KISS + SOLID*

## Dependency Intelligence

- [Dependency intelligence](../../reference/raccolta-funzionalita.md#dependency-intelligence-535a24e29f)

---

<!-- Merged from 00-index.md, which collided with this file on case-insensitive filesystems. -->

---
title: "📚 **Indice Documentazione Modulo Lang**"
module: "Lang"
type: concept
tags: [filament4, migration]
created: 2026-07-14
updated: 2026-07-14
qmd: "filament4 migration"
related:
  - "./italian-text-refined-audit-report.md"
---
# 📚 **Indice Documentazione Modulo Lang**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 1.5.0

## 🎯 **Lettura Essenziale**
1. [readme.md](./readme.md) - Panoramica del sistema di internazionalizzazione.
2. [roadmap.md](./roadmap.md) - Evoluzione 2026: Traduzioni AI e centralizzazione.
3. [philosophy.md](./philosophy.md) - La lingua come infrastruttura: filosofia Laraxot.

## 🏗️ **Configurazione e Setup**
- 🌍 **[Locale Management](./locale-management.md)** - Gestione delle lingue attive e default.
- 🛣️ **[Route Localization](../../reference/raccolta-funzionalita-parte-b.md#laravel-localization-folio-integration-9652cdcea5)** - Integrazione con Folio e Volt per URL localizzati.
- ⚙️ **[Service Provider](../../reference/raccolta-funzionalita-parte-a.md#lang-service-provider-improvements-11c10aa31b)** - Architettura del caricamento dinamico delle traduzioni.

## 🏷️ **Naming & Standards**
- 🚫 **[No Hardcoded Labels](../../../filament-label.md)** - Perché non usiamo mai `->label()` o `->placeholder()`.
- 🗂️ **[Translation Keys](../../reference/raccolta-conoscenza.md#translation-keys-best-practices-beb0767b93)** - Convenzioni per la struttura delle chiavi (module::file.key).
- 📜 **[Enum Translation](./enum-translation-pattern-implementation.md)** - Pattern per la traduzione automatica degli Enum.

## 🚀 **Funzionalità Avanzate**
- ⚡ **[Auto-Registration](./autoregistration-commands.md)** - Comandi Artisan per scoprire e registrare nuove chiavi.
- 🤖 **[Automatic Translations](./automatic-translations.md)** - (DAB) Integrazione con motori di traduzione esterna.
- 📝 **[Translation File Editor](../../../translation-file-editor.md)** - UI per la modifica dei file `.php` di lingua.

## 🧪 **Qualità e Testing**
- ✅ **[PHPStan Analysis](./phpstan-analysis-lang.md)** - Report di conformità Level 10.
- 🔬 **[Testing Guidelines](./testing.md)** - Verifica della presenza delle chiavi di traduzione.
- 🐒 **[Chaos Monkey Translation Fallbacks](./chaos-monkey-translation-fallbacks.md)** - Protocollo di recovery su regressioni i18n.

## 🧹 **Manutenzione**
- 🗑️ **[Cleanup Plan](./docs-naming-convention-fix.md)** - Rimozione dei 260+ file obsoleti.
- 📁 **[Path canonico migrazioni](../../concepts/migration-path-canonical.md)** — solo `database/migrations/`; mai `Migrations/` annidata.

## 🔗 **Moduli Correlati**
- [Xot](../../xot/docs/readme.md) - Base framework e classi `XotBaseChartWidget`.
- [UI](../../ui/docs/readme.md) - Componenti Blade e Filament che consumano le traduzioni.

- [Xot](../../xot/docs/readme.md) - Base framework e classi `XotBaseChartWidget`.
- [UI](../../ui/docs/readme.md) - Componenti Blade e Filament che consumano le traduzioni.

---
*Documentazione conforme agli standard Laraxot - DRY + KISS + SOLID*

## Dependency Intelligence

- [Dependency intelligence](../../reference/raccolta-funzionalita.md#dependency-intelligence-535a24e29f)
