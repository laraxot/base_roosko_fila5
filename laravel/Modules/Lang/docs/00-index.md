---
title: "Indice Documentazione Modulo Lang"
module: "Lang"
type: concept
tags: [lang, i18n, translations]
created: 2026-07-14
updated: 2026-11-05
qmd: "lang module documentation index"
related:
  - "./italian-text-refined-audit-report.md"
---
> **Indice canonico del modulo: [index.md](./index.md).** Questo file e' un indice storico tenuto per i link esistenti; i nuovi documenti vanno registrati solo in `index.md` (audit qualita', issue #64).

# 📚 **Indice Documentazione Modulo Lang**

# Indice Documentazione Modulo Lang

Modulo Lang: internazionalizzazione e traduzioni per Laravel 13 / Filament 5 (locale `it/en/de/es`).
Documentazione ridotta a <=100 file: solo canonica e corrente. Il materiale storico e' in
[`archive/docs-legacy/`](../archive/docs-legacy/README.md).

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 1.5.0

## Architettura e contratti

| Documento | Contenuto |
|---|---|
| [architecture.md](./architecture.md) | Architettura del modulo |
| [architecture/](./architecture/) | Flusso AutoLabel, struttura traduzioni |
| [adr/](./adr/) | Decisioni architetturali (ADR 0001-0007 + indice) |
| [contracts/](./contracts/) | Contratti delle Action e dei componenti (SSoT comportamentale) |
| [best-practices/](./best-practices/) | Convenzioni link documentazione |
| [critical-rules/](./critical-rules/) | Regole critiche (campo `fields` obbligatorio) |
| [concepts/](./concepts/) | Concetti (mai estendere classi Filament direttamente) |
| [lessons-learned/](./lessons-learned/) | lezioni durevoli (namespace widget, array PHP) |
| [translatable/](./translatable/) | Traduzione contenuti: best practice e implementazione |

## Guide

| Documento | Contenuto |
|---|---|
| [README.md](./README.md) | Panoramica del sistema di traduzioni |
| [quick-reference.md](./quick-reference.md) | Riferimento rapido |
| [TRANSLATION-PROCESS.md](wiki/reference/raccolta-funzionalita-parte-f.md#translation-process-d768ca5c7f) | Processo di traduzione |
| [translation_strategies.md](wiki/reference/raccolta-funzionalita-parte-f.md#translation-strategies-0de8a85b89) | Strategie di traduzione |
| [translations-system.md](wiki/reference/raccolta-funzionalita-parte-g.md#translations-system-8c630b8497) | Architettura sistema traduzioni |
| [LOCALE-MANAGEMENT.md](wiki/reference/raccolta-funzionalita-parte-b.md#locale-management-07e6c8320e) | Gestione lingue attive/default |
| [migrations.md](./migrations.md) | Migrazioni del modulo |
| [mcamara_implementation_guide.md](./mcamara_implementation_guide.md) | Integrazione mcamara/laravel-localization |
| [performance-optimization.md](./performance-optimization.md) | Ottimizzazione prestazioni |
| [filament-integration.md](./filament-integration.md) | Integrazione Filament |
| [livewire-integration.md](wiki/reference/raccolta-interfaccia.md#livewire-integration-dae815ba16) | Integrazione Livewire/Volt |
| [laravel-localization.md](wiki/reference/raccolta-funzionalita-parte-b.md#laravel-localization-4945cbf47f) | URL e routing localizzati |
| [language-switcher-and-flags.md](./language-switcher-and-flags.md) | Language switcher e bandiere |
| [api-reference.md](./api-reference.md) | Riferimento API |
| [console-commands.md](wiki/reference/raccolta-funzionalita.md#console-commands-8fe50b3d6c) | Comandi Artisan |
| [testing.md](./testing.md) | Testing del modulo |
| [translation-file-editor.md](./translation-file-editor.md) | Editor file traduzioni |
| [troubleshooting.md](./troubleshooting.md) | Risoluzione problemi |

## Guide per dominio

| Documento | Contenuto |
|---|---|
| [enum-translation.md](wiki/reference/raccolta-funzionalita-parte-a.md#enum-translation-78804b69e5) | Traduzione Enum |
| [translation-keys.md](wiki/reference/raccolta-funzionalita-parte-e.md#translation-keys-a0a503acc5) | Convenzioni chiavi di traduzione |
| [translation-preservation.md](wiki/reference/raccolta-funzionalita-parte-f.md#translation-preservation-5aa5c68e6d) | Preservazione traduzioni esistenti |
| [pluralization-and-localization.md](./pluralization-and-localization.md) | Plurali e localizzazione |
| [localizing-dates-and-currencies.md](wiki/reference/raccolta-funzionalita-parte-b.md#localizing-dates-and-currencies-d9eac4f5f1) | Date e valute localizzate |

## Link aggiuntivi (indice legacy)

Documenti referenziati dall'indice precedente non coperti dalle tabelle sopra:

### Lettura essenziale
- [roadmap.md](./roadmap.md) - Evoluzione 2026: Traduzioni AI e centralizzazione.
- [philosophy.md](./philosophy.md) - La lingua come infrastruttura: filosofia Laraxot.
- [italian-text-refined-audit-report.md](./italian-text-refined-audit-report.md)

### Configurazione e Setup
- 🌍 **[Locale Management](./locale-management.md)** - Gestione delle lingue attive e default.
- 🛣️ **[Route Localization](wiki/reference/raccolta-funzionalita-parte-b.md#laravel-localization-folio-integration-9652cdcea5)** - Integrazione con Folio e Volt per URL localizzati.
- ⚙️ **[Service Provider](wiki/reference/raccolta-funzionalita-parte-a.md#lang-service-provider-improvements-11c10aa31b)** - Architettura del caricamento dinamico delle traduzioni.

### Naming & Standards
- 🚫 **[No Hardcoded Labels](./filament-label.md)** - Perché non usiamo mai `->label()` o `->placeholder()`.
- 🗂️ **[Translation Keys](wiki/reference/raccolta-conoscenza.md#translation-keys-best-practices-beb0767b93)** - Convenzioni per la struttura delle chiavi (module::file.key).
- 📜 **[Enum Translation](./enum-translation-pattern-implementation.md)** - Pattern per la traduzione automatica degli Enum.

### Funzionalità Avanzate
- ⚡ **[Auto-Registration](wiki/reference/raccolta-funzionalita.md#autoregistration-commands-8ac89f03bc)** - Comandi Artisan per scoprire e registrare nuove chiavi.
- 🤖 **[Automatic Translations](wiki/reference/raccolta-funzionalita.md#automatic-translations-9a0d497e10)** - (DAB) Integrazione con motori di traduzione esterna.

### Qualità e Testing
- 🔬 **[Testing Guidelines](./testing.md)** - Verifica della presenza delle chiavi di traduzione.
- 🐒 **[Chaos Monkey Translation Fallbacks](wiki/reference/raccolta-funzionalita.md#chaos-monkey-translation-fallbacks-0215337ba3)** - Protocollo di recovery su regressioni i18n.
- ✅ **[PHPStan Analysis](./phpstan-analysis-lang.md)** - Report di conformità Level 10.

### Manutenzione e dipendenze
- 🗑️ **[Cleanup Plan](./docs-naming-convention-fix.md)** - Rimozione dei 260+ file obsoleti.
- [Dependency intelligence](wiki/reference/raccolta-funzionalita.md#dependency-intelligence-535a24e29f)
- [Package Dependency Chaos Map](wiki/reference/raccolta-funzionalita-parte-c.md#package-dependency-chaos-map-726eb1c339)
- [Riferimento composer packages](../../../../bashscripts/ai/wiki/memories/composer-packages-reference.md)

## Lavoro in corso

- [stories/](./stories/) — solo story attive (proposed/in-progress/review/ready-for-dev).
  Le story completate sono in `archive/docs-legacy/stories/`.

## Moduli correlati

- `Modules/Xot` — classi base `XotBase*`, convenzioni comuni.
- `Modules/User`, `Modules/Cms`, `Modules/Notify`, `Modules/UI` — consumatori delle traduzioni.

---
*Documentazione conforme agli standard Laraxot — DRY + KISS + SOLID.*
