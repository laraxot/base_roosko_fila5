# domain-31

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/resource-table-columns.md`

---
title: "resource table columns"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "resource table columns"
issues: []
discussions: []
---

# Colonne delle Resource — verifica 2026-09-10

## Evidenze e decisioni

TranslationFile usa Sushi: getRows produce id, key, name, path, content; nessuna data di creazione. Distinguere file omonimi mediante key e path.

## Contratto e verifica

Ogni getTableColumns restituisce array<string, Column>. Le colonne primarie supportano lettura e ricerca; metadati tecnici restano selezionabili. Nessun campo aggiunto senza evidenza nel modello e nello schema/produttore Sushi. QMD search tentato prima delle modifiche: indisponibile per incompatibilità ABI better-sqlite3 (127/147); consultati direttamente sorgenti e documentazione.


---

## Fonte: `docs/wiki/rules/index.md`

---
title: "Rules Index"
type: "index"
tags: [rules, lang, translations, localization]
module: "Lang"
created: 2026-05-12
updated: 2026-12-24
qmd: "Lang rules translation governance factory auto increment id pest sqlite"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/345"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
---

# Rules — Lang Module Wiki

> Regole ricorrenti del modulo Lang. Load on-demand.

## Available Rules
- [context-overflow-prevention](../../../../../docs/wiki/rules/context-overflow-prevention.md) — prevenzione 262K token overflow; file vietati; tool output compression

- [translation-key-governance](domain-31.md) — ownership delle chiavi, struttura semantica e divieto di `->label()`/stringhe inline
- [translation-factory-auto-increment-id](domain-14.md#translation-factory-auto-increment-id-77057f93d9) — factory Lang: non impostare `id` manuale su colonne auto-increment
- [laravel12-lang-path-rule](domain-09.md#laravel12-lang-path-rule-fc6a31d3bd) — il path canonico resta `lang/` e non `resources/lang/`
- [schema-conventions](../../../../Notify/docs/schema-conventions-2.md) — convenzioni globali per label e traduzioni gestite da `LangServiceProvider`
- [filament-rules-summary](../../../../../docs/wiki/rules/filament-rules-summary.md) — guardrail Filament che impattano anche il modulo Lang

## Usage

```bash
qmd search "Lang module rule translation key" --limit 5
```

---

**Upstream:** [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)


---

## Fonte: `docs/wiki/rules/translation-key-governance.md`

---
qmd: "translation key governance"
issues: []
discussions: []
title: "Translation Key Governance"
type: "rule"
tags: [translations, lang, filament, governance]
module: "Lang"
created: 2026-05-12
updated: 2026-05-12
---

# Translation Key Governance

## Regola

Nel progetto Laraxot le traduzioni devono restare:

- nel modulo owner della business logic
- sotto `lang/{locale}/...`, non `resources/lang/...`
- richiamate con chiavi semantiche, non con frasi inline

## Conseguenze operative

- **mai** usare frasi complete come chiavi di traduzione
- **mai** usare `->label()` come sorgente primaria delle label Filament
- le label devono essere risolte dal `LangServiceProvider` e dai file lingua
- se una funzionalita' appartiene a un modulo, la copy deve vivere nel modulo, non nel tema

## Pattern minimo corretto

```text
module::context.collection.element.type
```

Esempi:

- `user::auth.login.form.email.label`
- `user::auth.login.form.password.placeholder`
- `lang::translations.audit.summary.label`

## Path canonico

Per i moduli il path valido resta:

```text
laravel/Modules/<Module>/lang/<locale>/...
```

Non documentare come standard:

```text
laravel/Modules/<Module>/resources/lang/...
```

## Filament

Nei componenti Filament:

- evitare `->label()`, `->placeholder()`, `->tooltip()` hardcoded
- preferire chiavi modulo e risoluzione automatica via `LangServiceProvider`

## Vedi anche

- [laravel12-lang-path-rule](domain-09.md#laravel12-lang-path-rule-fc6a31d3bd)
- [schema-conventions](../../../../../docs/wiki/rules/schema-conventions.md)
- [filament-rules-summary](../../../../../docs/wiki/rules/filament-rules-summary.md)


---

## Fonte: `docs/wiki/schema.md`

---
type: note
updated: 2026-12-24
qmd: "Schema"
issues: []
discussions: []
title: Wiki Schema
description: Schema e convenzioni per la manutenzione della wiki
tags:
  - schema
  - conventions
  - llm-instructions
created: 2026-04-15
---

# Wiki Schema - Lang

Istruzioni per l'LLM su come mantenere questa wiki.

## Struttura

```
docs/
├── wiki/
│   ├── index.md           # Catalogo
│   ├── log.md             # Registro
│   ├── schema.md          # Questo file
│   ├── concepts/          # Pattern, architettura
│   ├── entities/          # Modelli, azioni
│   ├── sources/           # Doc esterna
│   └── comparisons/       # Tabelle comparative
└── raw/                   # Sorgenti immutable
```

## Convenzioni

- File: kebab-case (es. `entity-user.md`)
- Frontmatter: title, description, tags, created
- Cross-ref: `[Link](../concepts/name.md)`
- NON modificare mai `docs/raw/`


---

## Fonte: `docs/wiki/topics/00-index.md`

---
title: "Topic 00-index"
type: digest
status: active
qmd: "digest ceiling 100 00-index"
---

# Topic 00-index

Sintesi automatica di 5 documenti (chiave `00-index`).

## 📚 **Indice Documentazione Modulo Lang**

_Fonte: `00-index.md`_

# 📚 **Indice Documentazione Modulo Lang**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 1.5.0

## 🎯 **Lettura Essenziale**
1. [readme.md](domain-31.md) - Panoramica del sistema di internazionalizzazione.
2. [roadmap.md](./roadmap.md) - Evoluzione 2026: Traduzioni AI e centralizzazione.
3. [philosophy.md](./philosophy.md) - La lingua come infrastruttura: filosofia Laraxot.

## 🏗️ **Configurazione e Setup**
- 🌍 **[Locale Management](./locale-management.md)** - Gestione delle lingue attive e default.
- 🛣️ **[Route Localization](domain-18.md#laravel-localization-folio-integration-9652cdcea5)** - Integrazione con Folio e Volt per URL localizzati.
- ⚙️ **[Service Provider](domain-17.md#lang-service-provider-improvements-11c10aa31b)** - Architettura del caricamento dinamico delle traduzioni.

## 🏷️ **Naming & Standards**
- 🚫 **[No Hardcoded Labels](domain-03.md)** - Perché non usiamo mai `->label()` o `->placeholder()`.
- 🗂️ **[Translation Keys](domain-15.md#translation-keys-best-practices-beb0767b93)** - Convenzioni per la struttura delle chiavi (module::file.key).
- 📜 **[Enum Translation](./enum-translation-pattern-implementation.md)** - Pattern per la traduzione automatica degli Enum.

## 🚀 **Funzionalità Avanzate**
- ⚡ **[Auto-Registration](./autoregistration-commands.md)** - Comandi Artisan per scoprire e registrare nuove chiavi.
- 🤖 **[Automatic Translations](./automatic-translations.md)** - (DAB) Integrazione con motori di traduzione esterna.
- 📝 **[Translation File Editor](domain-06.md)** - UI

## Indice BMAD — Lang

_Fonte: `bmad/00-index.md`_

# Indice BMAD — Lang

- [Purpose](domain-31.md)
- [Audit](./audit.md)
- [Audit dettagliato](product-stories-01.md)
- [Architettura](architecture-01.md)
- [Decision log](./decision-log.md)
- [Epics](./epics.md)
- [Brainstorming](./brainstorming.md)
- [Piano di miglioramento](product-stories-01.md)
- [ECC audit](domain-03.md)
- [Story audit modulo](./stories/0031-module-bmad-audit.story.md)
- [ECC](../ecc/00-index.md)
- [Purpose root](domain-07.md)

## Lang Module - Roadmap

_Fonte: `roadmap/00-index.md`_

# Lang Module - Roadmap

> Gestione linguistica: traduzioni, multilingue, AI content generation.

## Indice

- [Visione](vision.md)
- [Fasi di sviluppo](phases.md)
- [Checklist qualità](quality.md)

## Metriche rapide

| Metrica | Valore |
|---------|--------|
| PHPStan Level 10 | ✅ |
| Hardcoded strings | Da eliminare |

## Collegamenti

- [00-index modulo](domain-06.md)

## 📚 **Indice Documentazione Modulo Lang**

_Fonte: `wiki/00-index.md`_

# 📚 **Indice Documentazione Modulo Lang**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 1.5.0

## 🎯 **Lettura Essenziale**
1. [readme.md](domain-31.md) - Panoramica del sistema di internazionalizzazione.
2. [roadmap.md](./roadmap.md) - Evoluzione 2026: Traduzioni AI e centralizzazione.
3. [philosophy-3.md](../philosophy-3.md) - La lingua come infrastruttura: filosofia Laraxot.

## 🏗️ **Configurazione e Setup**
- 🌍 **[Locale Management](./locale-management.md)** - Gestione delle lingue attive e default.
- 🛣️ **[Route Localization](../laravel-localization-folio-integration-2.md)** - Integrazione con Folio e Volt per URL localizzati.
- ⚙️ **[Service Provider](../lang-service-provider-improvements-2.md)** - Architettura del caricamento dinamico delle traduzioni.

## 🏷️ **Naming & Standards**
- 🚫 **[No Hardcoded Labels](../filament-label-2.md)** - Perché non usiamo mai `->label()` o `->placeholder()`.
- 🗂️ **[Translation Keys](../translation-keys-best-practices-3.md)** - Convenzioni per la struttura delle chiavi (module::file.key).
- 📜 **[Enum Translation](./enum-translation-pattern-implementation.md)** - Pattern per la traduzione automatica degli Enum.

## 🚀 **Funzionalità Avanzate**
- ⚡ **[Auto-Registration](./autoregistration-commands.md)** - Comandi Artisan per scoprire e registrare nuove chiavi.
- 🤖 **[Automatic Translations](./automatic-translations.md)** - (DAB) Integrazione con motori di traduzione esterna.
- 📝 **[Translation File Editor](../translation-file

## 📚 **Indice Documentazione Modulo Lang**

_Fonte: `wiki/integrations/_da-riconciliare/00-index.md`_

# 📚 **Indice Documentazione Modulo Lang**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 1.5.0

## 🎯 **Lettura Essenziale**
1. [readme.md](domain-31.md) - Panoramica del sistema di internazionalizzazione.
2. [roadmap.md](./roadmap.md) - Evoluzione 2026: Traduzioni AI e centralizzazione.
3. [philosophy-3.md](../../../philosophy-3.md) - La lingua come infrastruttura: filosofia Laraxot.

## 🏗️ **Configurazione e Setup**
- 🌍 **[Locale Management](./locale-management.md)** - Gestione delle lingue attive e default.
- 🛣️ **[Route Localization](../../../laravel-localization-folio-integration-2.md)** - Integrazione con Folio e Volt per URL localizzati.
- ⚙️ **[Service Provider](../../../lang-service-provider-improvements-2.md)** - Architettura del caricamento dinamico delle traduzioni.

## 🏷️ **Naming & Standards**
- 🚫 **[No Hardcoded Labels](../../../filament-label-2.md)** - Perché non usiamo mai `->label()` o `->placeholder()`.
- 🗂️ **[Translation Keys](../../../translation-keys-best-practices-3.md)** - Convenzioni per la struttura delle chiavi (module::file.key).
- 📜 **[Enum Translation](./enum-translation-pattern-implementation.md)** - Pattern per la traduzione automatica degli Enum.

## 🚀 **Funzionalità Avanzate**
- ⚡ **[Auto-Registration](./autoregistration-commands.md)** - Comandi Artisan per scoprire e registrare nuove chiavi.
- 🤖 **[Automatic Translations](./automatic-translations.md)** - (DAB) Integrazione con motori di traduzione esterna.
- 📝 **[Translation Fi


---

## Fonte: `docs/wiki/topics/agent-edit.md`

---
title: "Topic agent-edit"
type: digest
status: active
qmd: "digest ceiling 100 agent-edit"
---

# Topic agent-edit

Sintesi automatica di 3 documenti (chiave `agent-edit`).

## Disciplina edit e qualità (puntatore)

_Fonte: `wiki/agent-edit-discipline.md`_

# Disciplina edit e qualità (puntatore)

Stub **DRY**: policy nella wiki di progetto; discussioni GitHub issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124) e [#138](https://github.com/provtv/base_ptv_fila5_mono/issues/138).

## Link operativi

- Regola canonica: [../../../../docs/wiki/rules/validation-post-edit-rule.md](../../../../docs/wiki/rules/validation-post-edit-rule.md)
- How-to issue ↔ wiki: [../../../../docs/wiki/how-to/github-issue-agent-discipline.md](../../../../docs/wiki/how-to/github-issue-agent-discipline.md)
- Context overflow / Autocompact: [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)
- Deduplica docs: [../../../../docs/wiki/how-to/module-docs-deduplication.md](../../../../docs/wiki/how-to/module-docs-deduplication.md)
- Prompt LLM: [../../../../bashscripts/tools/prompts/llm-wiki.txt](../../../../bashscripts/tools/prompts/llm-wiki.txt) §2.1
- Autocompact thrashing (recovery): [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)

## Divergenza: `agent-edit-discipline.md`

_Fonte: `wiki/integrations/_da-riconciliare/agent-edit-discipline.divergenza.md`_

# Divergenza: `agent-edit-discipline.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/agent-edit-discipline.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/agent-edit-discipline.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/agent-edit-discipline.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

## Disciplina edit e qualità (puntatore)

_Fonte: `wiki/integrations/_da-riconciliare/agent-edit-discipline.md`_

# Disciplina edit e qualità (puntatore)

Stub **DRY**: policy nella wiki di progetto; discussioni GitHub issue [#124](https://github.com/provtv/<nome repository>/issues/138).

## Link operativi

- Regola canonica: [../../../../docs/wiki/rules/validation-post-edit-rule.md](../../../../docs/wiki/rules/validation-post-edit-rule.md)
- How-to issue ↔ wiki: [../../../../docs/wiki/how-to/github-issue-agent-discipline.md](../../../../docs/wiki/how-to/github-issue-agent-discipline.md)
- Context overflow / Autocompact: [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)
- Deduplica docs: [../../../../docs/wiki/how-to/module-docs-deduplication.md](../../../../docs/wiki/how-to/module-docs-deduplication.md)
- Prompt LLM: [../../../../bashscripts/tools/prompts/llm-wiki.txt](../../../../bashscripts/tools/prompts/llm-wiki.txt) §2.1
- Autocompact thrashing (recovery): [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)


---

## Fonte: `docs/wiki/topics/bottlenecks.md`

---
title: "Topic bottlenecks"
type: digest
status: active
qmd: "digest ceiling 100 bottlenecks"
---

# Topic bottlenecks

Sintesi automatica di 3 documenti (chiave `bottlenecks`).

## Analisi Bottlenecks Modulo Lang

_Fonte: `bottlenecks.md`_

# Analisi Bottlenecks Modulo Lang

## Performance

### Translation System
1. **Translation Loading**
   - Problema: Caricamento lento
   - Soluzione: Cache system
   - Impatto: Riduzione latenza 40%

2. **Translation Cache**
   - Problema: Cache invalidation
   - Soluzione: Cache tags
   - Impatto: Miglioramento 35%

3. **Translation Validation**
   - Problema: Validazione lenta
   - Soluzione: Validation cache
   - Impatto: Riduzione tempo 30%

### File System
1. **File Loading**
   - Problema: Caricamento lento
   - Soluzione: File cache
   - Impatto: Miglioramento 40%

2. **File Validation**
   - Problema: Validazione lenta
   - Soluzione: Validation cache
   - Impatto: Riduzione tempo 35%

## Lang Module Performance Bottlenecks

_Fonte: `performance/bottlenecks.md`_

# Lang Module Performance Bottlenecks

## Translation Management

### 1. AutoLabelAction
File: `app/Actions/Filament/AutoLabelAction.php`

**Bottlenecks:**
- Generazione ripetitiva di chiavi di traduzione
- Lookup inefficiente nei file di traduzione
- Cache non utilizzato per chiavi frequenti

**Soluzioni:**
```php
// 1. Cache per chiavi frequenti
public function execute($object_class) {
    $cacheKey = "translation_key_".md5($object_class);
    return Cache::tags(['translations'])
        ->remember($cacheKey, now()->addDay(),
            fn() => $this->generateTransKey($object_class)
        );
}

// 2. Ottimizzare lookup
protected function findTranslation($key) {
    return LazyCollection::make(function() {
        yield from $this->getTranslationFiles();
    })->first(fn($file) =>
        isset($file[$key])
    );

## Analisi Bottlenecks Modulo Lang

_Fonte: `wiki/bottlenecks.md`_

# Analisi Bottlenecks Modulo Lang

## Performance

### Translation System
1. **Translation Loading**
   - Problema: Caricamento lento
   - Soluzione: Cache system
   - Impatto: Riduzione latenza 40%

2. **Translation Cache**
   - Problema: Cache invalidation
   - Soluzione: Cache tags
   - Impatto: Miglioramento 35%

3. **Translation Validation**
   - Problema: Validazione lenta
   - Soluzione: Validation cache
   - Impatto: Riduzione tempo 30%

### File System
1. **File Loading**
   - Problema: Caricamento lento
   - Soluzione: File cache
   - Impatto: Miglioramento 40%

2. **File Validation**
   - Problema: Validazione lenta
   - Soluzione: Validation cache
   - Impatto: Riduzione tempo 35%


---

## Fonte: `docs/wiki/topics/case-variant.md`

---
title: "Topic case-variant"
type: digest
status: active
qmd: "digest ceiling 100 case-variant"
---

# Topic case-variant

Sintesi automatica di 3 documenti (chiave `case-variant`).

## Collisioni di nome per sola differenza di maiuscole

_Fonte: `case-variant-collisions.md`_

# Collisioni di nome per sola differenza di maiuscole

**Misurato**: 2026-08-31
**Regola violata**: `no-case-variations`, `case_sensitive_naming_critical`
**Quadro generale**: [Modules/Xot/docs/stato-qualita-progetto-2026-08-31.md](../../Xot/docs/stato-qualita-progetto.md)

## Il problema

In questo modulo esistono percorsi che differiscono solo per maiuscole. Su Linux
convivono. Su filesystem case-insensitive, cioe' macOS di default e Windows, i due
percorsi sono lo stesso percorso: al clone uno dei due file sovrascrive l'altro, in
modo non deterministico. Il repository risulta corrotto senza che nulla segnali
l'errore.

Riproduzione:

```bash
cd laravel && find Modules/Lang -name '*.php' -not -path '*/vendor/*' \
  | awk '{print tolower($0)}' | sort | uniq -d
```

## Coppie a contenuto identico (15)

Pura duplicazione. Si tiene la variante conforme a PSR-4 e si cancella l'altra.

```
Modules/Lang/tests/feature/LangBusinessLogicTest.php
Modules/Lang/tests/Feature/LangBusinessLogicTest.php

## Collisioni di nome per sola differenza di maiuscole

_Fonte: `wiki/case-variant-collisions.md`_

# Collisioni di nome per sola differenza di maiuscole

**Misurato**: 2026-08-31
**Regola violata**: `no-case-variations`, `case_sensitive_naming_critical`
**Quadro generale**: [Modules/Xot/docs/stato-qualita-progetto-2026-08-31.md](../../../Xot/docs/stato-qualita-progetto.md)

## Il problema

In questo modulo esistono percorsi che differiscono solo per maiuscole. Su Linux
convivono. Su filesystem case-insensitive, cioe' macOS di default e Windows, i due
percorsi sono lo stesso percorso: al clone uno dei due file sovrascrive l'altro, in
modo non deterministico. Il repository risulta corrotto senza che nulla segnali
l'errore.

Riproduzione:

```bash
cd laravel && find Modules/Lang -name '*.php' -not -path '*/vendor/*' \
  | awk '{print tolower($0)}' | sort | uniq -d
```

## Coppie a contenuto identico (15)

Pura duplicazione. Si tiene la variante conforme a PSR-4 e si cancella l'altra.

```
Modules/Lang/tests/feature/LangBusinessLogicTest.php
Modules/Lang/tests/Feature/LangBusinessLogicTest.php

Modules/Lang/tests/unit/actions/GetAllTranslationActionTest.php

## Collisioni di nome per sola differenza di maiuscole

_Fonte: `wiki/reference/case-variant-collisions.md`_

# Collisioni di nome per sola differenza di maiuscole

**Misurato**: 2026-08-31
**Regola violata**: `no-case-variations`, `case_sensitive_naming_critical`
**Quadro generale**: [Modules/Xot/docs/stato-qualita-progetto-2026-08-31.md](../../../../Xot/docs/wiki/reference/raccolta-verifiche.md#stato-qualita-progetto-292c3d1272)

## Il problema

In questo modulo esistono percorsi che differiscono solo per maiuscole. Su Linux
convivono. Su filesystem case-insensitive, cioe' macOS di default e Windows, i due
percorsi sono lo stesso percorso: al clone uno dei due file sovrascrive l'altro, in
modo non deterministico. Il repository risulta corrotto senza che nulla segnali
l'errore.

Riproduzione:

```bash
cd laravel && find Modules/Lang -name '*.php' -not -path '*/vendor/*' \
  | awk '{print tolower($0)}' | sort | uniq -d
```

## Coppie a contenuto identico (15)

Pura duplicazione. Si tiene la variante conforme a PSR-4 e si cancella l'altra.

```
Modules/Lang/tests/feature/LangBusinessLogicTest.php
Modules/Lang/tests/Feature/LangBusinessLogicTest.php

Modules/Lang/tests/unit/actions/GetAllTranslationActionTest.php


---

## Fonte: `docs/wiki/topics/cms-link.md`

---
title: "Topic cms-link"
type: digest
status: active
qmd: "digest ceiling 100 cms-link"
---

# Topic cms-link

Sintesi automatica di 3 documenti (chiave `cms-link`).

## Collegamento al Modulo Cms

_Fonte: `bmad/cms-link.md`_

# Collegamento al Modulo Cms

Questo documento descrive le relazioni e i collegamenti tra il modulo Lang e il modulo Cms per quanto riguarda le traduzioni e l'internazionalizzazione.

## Traduzioni nei Componenti Filament

Il modulo Lang fornisce il sistema di traduzione utilizzato dal modulo Cms nei suoi componenti Filament. È fondamentale seguire le [regole per le traduzioni in Filament](../filament-translations-2.md) quando si lavora con i componenti nel modulo Cms.

## Convenzioni di Namespace e Struttura

Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../../Cms/docs/convenzioni-namespace-filament-2.md) che si integrano con il sistema di traduzioni di questo modulo.
Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../../Cms/docs/convenzioni-namespace-filament-2.md) che si integrano con il sistema di traduzioni di questo modulo.
Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../../Cms/docs/convenzioni-namespace-filament-2.md) che si integrano con il sistema di traduzioni di questo modulo.

## Punti di Integrazione

- **LangServiceProvider**: Gestisce automaticamente le etichette dei componenti Filament nel modulo Cms
- **File di traduzione**: I file di traduzione in `Modules/Cms/lang/<lingua>/` seguono la struttura definita da questo modulo
- **AutoLabelAction**: Applicata automaticamente ai compon

## Collegamento al Modulo Cms

_Fonte: `cms-link.md`_

# Collegamento al Modulo Cms

Questo documento descrive le relazioni e i collegamenti tra il modulo Lang e il modulo Cms per quanto riguarda le traduzioni e l'internazionalizzazione.

## Traduzioni nei Componenti Filament

Il modulo Lang fornisce il sistema di traduzione utilizzato dal modulo Cms nei suoi componenti Filament. È fondamentale seguire le [regole per le traduzioni in Filament](domain-25.md#filament-translations-75ae805fd0) quando si lavora con i componenti nel modulo Cms.

## Convenzioni di Namespace e Struttura

Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../Cms/docs/convenzioni-namespace-filament-2.md) che si integrano con il sistema di traduzioni di questo modulo.
Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../Cms/docs/convenzioni-namespace-filament-2.md) che si integrano con il sistema di traduzioni di questo modulo.
Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../Cms/docs/convenzioni-namespace-filament-2.md) che si integrano con il sistema di traduzioni di questo modulo.

## Punti di Integrazione

- **LangServiceProvider**: Gestisce automaticamente le etichette dei componenti Filament nel modulo Cms
- **File di traduzione**: I file di traduzione in `Modules/Cms/lang/<lingua>/` seguono la struttura definita da questo modulo
- **AutoLabelAction**: Applicata automaticamente ai componenti Filamen

## Collegamento al Modulo Cms

_Fonte: `wiki/reference/cms-link.md`_

# Collegamento al Modulo Cms

Questo documento descrive le relazioni e i collegamenti tra il modulo Lang e il modulo Cms per quanto riguarda le traduzioni e l'internazionalizzazione.

## Traduzioni nei Componenti Filament

Il modulo Lang fornisce il sistema di traduzione utilizzato dal modulo Cms nei suoi componenti Filament. È fondamentale seguire le [regole per le traduzioni in Filament](../../filament-translations-2.md) quando si lavora con i componenti nel modulo Cms.

## Convenzioni di Namespace e Struttura

Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../../../Cms/docs/convenzioni-namespace-filament-2.md) che si integrano con il sistema di traduzioni di questo modulo.
Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../../../Cms/docs/convenzioni-namespace-filament-2.md) che si integrano con il sistema di traduzioni di questo modulo.
Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../../../Cms/docs/convenzioni-namespace-filament-2.md) che si integrano con il sistema di traduzioni di questo modulo.

## Punti di Integrazione

- **LangServiceProvider**: Gestisce automaticamente le etichette dei componenti Filament nel modulo Cms
- **File di traduzione**: I file di traduzione in `Modules/Cms/lang/<lingua>/` seguono la struttura definita da questo modulo
- **AutoLabelAction**: Applicata automaticamen


---

## Fonte: `docs/wiki/topics/code-quality.md`

---
title: "Topic code-quality"
type: digest
status: active
qmd: "digest ceiling 100 code-quality"
---

# Topic code-quality

Sintesi automatica di 3 documenti (chiave `code-quality`).

## Code Quality Improvement Report — Lang

_Fonte: `bmad/code-quality-improvement-report.md`_

# Code Quality Improvement Report — Lang

> Baseline statica riproducibile per orientare il miglioramento. I conteggi sono segnali, non sostituiscono PHPStan, Pest o la review del flusso reale.


## GitHub (repo del componente)

```bash
cd laravel/Modules/Lang && git remote -v
# atteso: laraxot/module_lang_fila5
```

**Lezione grave:** in un conflitto Git, *entrambe* le parti possono essere sbagliate (`base_project_*` vs `base_workorder_*`). Non scegliere a caso: `git remote -v` nella cartella del modulo/tema.

## Baseline

| Indicatore | Valore |
|---|---:|
| File PHP applicativi/database/route | 72 |
| File di test PHP | 18 |
| Rapporto test/file PHP | 25% |
| Candidati senza strict types | 72 |
| Marker TODO/FIXME/HACK/XXX | 1 |
| Estensioni Filament potenzialmente dirette | 0 |
| Controller da classificare FO/BO | 0 |
| Classi in app/Services o app/Support | 0 |
| Priorità iniziale | **media** |

Rilevazione del 17 luglio 2026 sul working tree locale; esclusi vendor e dipendenze esterne.

## Code Quality Improvement Report — Lang

_Fonte: `code-quality-improvement-report.md`_

# Code Quality Improvement Report — Lang

> Baseline statica riproducibile per orientare il miglioramento. I conteggi sono segnali, non sostituiscono PHPStan, Pest o la review del flusso reale.


## GitHub (repo del componente)

```bash
cd laravel/Modules/Lang && git remote -v
# atteso: laraxot/module_lang_fila5
```

**Lezione grave:** in un conflitto Git, *entrambe* le parti possono essere sbagliate (`base_project_*` vs `base_workorder_*`). Non scegliere a caso: `git remote -v` nella cartella del modulo/tema.

## Baseline

| Indicatore | Valore |
|---|---:|
| File PHP applicativi/database/route | 72 |
| File di test PHP | 18 |
| Rapporto test/file PHP | 25% |
| Candidati senza strict types | 72 |
| Marker TODO/FIXME/HACK/XXX | 1 |
| Estensioni Filament potenzialmente dirette | 0 |
| Controller da classificare FO/BO | 0 |
| Classi in app/Services o app/Support | 0 |
| Priorità iniziale | **media** |

Rilevazione del 17 luglio 2026 sul working tree locale; esclusi vendor e dipendenze esterne.

## Code quality — modulo Lang

_Fonte: `code-quality-report.md`_

# Code quality — modulo Lang

Report locale (2026-07-17). Metodo: `phpstan analyse` livello max, `phpmd` (ruleset codesize+unusedcode), grep mirati (TODO/FIXME/@deprecated, dd()/dump(), facade in app/Actions, extends Filament diretto), rapporto file test/app.

## Numeri

- File in `app/`: 60
- File di test: 18 — rapporto test/app: 30%
- File con TODO/FIXME/@deprecated: 1
- PHPStan: 0 errori (livello max, sweep repo-wide 2026-07-16/17)
- Violazioni PHPMD (codesize+unusedcode): 15
- File in `app/Actions/` che importano Facade Laravel direttamente (violazione pattern QueueableAction, vedi skill `queueable-action-trait`): 3

### File con Facade in Actions da convertire

- Modules/Lang/app/Actions/SaveTransAction.php
- Modules/Lang/app/Actions/SyncTranslationsAction.php
- Modules/Lang/app/Actions/WriteTranslationFileAction.php

### Complessità / dimensione classi da rivedere

- Modules/Lang/app/Actions/Filament/AutoLabelAction.php:32                                          CyclomaticComplexity      The method execute() has a Cyclomatic Complexity of 34. The configured cyclomatic complexity threshold is 10.
- Modules/Lang/app/Actions/Filament/AutoLabelAction.php:32                                          ExcessiveMethodLength     The method execute() has 133 lines of code. Current threshold is set to 100. Avoid really long methods.
- Modules/Lang/app/Filament/Forms/Components/NationalFlagSelect.php:82                              CyclomaticComplexity      The method getFilteredCo


---

## Fonte: `docs/wiki/topics/documentation-link.md`

---
title: "Topic documentation-link"
type: digest
status: active
qmd: "digest ceiling 100 documentation-link"
---

# Topic documentation-link

Sintesi automatica di 3 documenti (chiave `documentation-link`).

## Convenzioni per i Link nella Documentazione

_Fonte: `best-practices/documentation-link-conventions.md`_

# Convenzioni per i Link nella Documentazione

## Regole Fondamentali per i Link Markdown

### 1. Utilizzare Sempre Percorsi Relativi

I collegamenti nei file di documentazione devono **sempre** utilizzare percorsi relativi, mai percorsi assoluti.

✅ **CORRETTO**:
```markdown
[Regole Generali](../../Xot/docs/translations.md)
[Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
[Regole Generali](../../xot/docs/translations.md)
[Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
```

❌ **ERRATO**:
```markdown
[Regole Generali](Modules/Xot/docs/translations.md)
[Best Practices](Modules/Lang/docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](modules/xot/docs/translations.md)
[Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
```

### 2. Navigazione Tra Cartelle

Per navigare nella struttura delle cartelle, utilizzare:
- `../` per salire di un livello
- `../../` per salire di due livelli
- E così via...

## Convenzioni per i Link nella Documentazione

_Fonte: `documentation-link-conventions.md`_

# Convenzioni per i Link nella Documentazione

## Collegamenti correlati
- [Composer merge plugin](composer-merge-plugin.md)

## Regole Fondamentali per i Link Markdown

### 1. Utilizzare Sempre Percorsi Relativi

I collegamenti nei file di documentazione devono **sempre** utilizzare percorsi relativi, mai percorsi assoluti.

✅ **CORRETTO**:
```markdown
[Regole Generali](../../Xot/project_docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](../../Xot/project_docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](../../Xot/project_docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
```

❌ **ERRATO**:
```markdown
[Regole Generali](Modules/Xot/project_docs/translations.md)
[Best Practices](Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](Modules/Xot/project_docs/translations.md)
[Best Practices](Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](Modules/Xot/project_docs/translations.md)
[Best Practices](Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
```

## Convenzioni per i Link nella Documentazione

_Fonte: `wiki/integrations/_da-riconciliare/documentation-link-conventions.md`_

# Convenzioni per i Link nella Documentazione

## Collegamenti correlati
- [Composer merge plugin](composer-merge-plugin.md)

## Regole Fondamentali per i Link Markdown

### 1. Utilizzare Sempre Percorsi Relativi

I collegamenti nei file di documentazione devono **sempre** utilizzare percorsi relativi, mai percorsi assoluti.

✅ **CORRETTO**:
```markdown
[Regole Generali](../../Xot/project_docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](../../Xot/project_docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](../../Xot/project_docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
---
```

❌ **ERRATO**:
```markdown
[Regole Generali](Modules/Xot/project_docs/translations.md)
[Best Practices](Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](Modules/Xot/project_docs/translations.md)
[Best Practices](Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](Modules/Xot/project_docs/translations.md)
[Best Practices](Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)


---

## Fonte: `docs/wiki/topics/enum-translation.md`

---
title: "Topic enum-translation"
type: digest
status: active
qmd: "digest ceiling 100 enum-translation"
---

# Topic enum-translation

Sintesi automatica di 3 documenti (chiave `enum-translation`).

## Enum Translation Pattern - Implementazione Regola Critica

_Fonte: `enum-translation-pattern-implementation.md`_

# Enum Translation Pattern - Implementazione Regola Critica

## Data: 27 Gennaio 2025

## Panoramica del Lavoro

Ho implementato e documentato la regola critica per le traduzioni degli enum usando `transClass()`, creando un sistema completo di regole, memorie e documentazione per garantire la conformità del progetto.

## Regola Critica Implementata

### ⚠️ REGOLA ASSOLUTA PER ENUM ⚠️

**SEMPRE** usare `transClass()` negli enum per le traduzioni. MAI usare `__()` o `trans()` direttamente.

### Pattern Corretto
```php
use Modules\Xot\Filament\Traits\TransTrait;

enum MyEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case VALUE1 = 'value1';
    case VALUE2 = 'value2';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value.'.label');
    }

## Enum Translation Pattern - Regola Critica

_Fonte: `enum-translation.md`_

# Enum Translation Pattern - Regola Critica

## ⚠️ REGOLA CRITICA: SEMPRE USARE transClass() NEGLI ENUM ⚠️

**SEMPRE** usare `transClass()` negli enum per le traduzioni. MAI usare `__()` o `trans()` direttamente.

## Pattern Corretto

### ✅ CORRETTO - SEMPRE USARE QUESTO PATTERN

```php
<?php

declare(strict_types=1);

namespace Modules\UI\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Filament\Traits\TransTrait;

enum TableLayoutEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case LIST = 'list';
    case GRID = 'grid';

    public function getLabel(): string

## Enum Translation Pattern - Implementazione Regola Critica

_Fonte: `wiki/integrations/_da-riconciliare/enum-translation-pattern-implementation.md`_

# Enum Translation Pattern - Implementazione Regola Critica

## Data: 27 Gennaio 2025

## Panoramica del Lavoro

Ho implementato e documentato la regola critica per le traduzioni degli enum usando `transClass()`, creando un sistema completo di regole, memorie e documentazione per garantire la conformità del progetto.

## Regola Critica Implementata

### ⚠️ REGOLA ASSOLUTA PER ENUM ⚠️

**SEMPRE** usare `transClass()` negli enum per le traduzioni. MAI usare `__()` o `trans()` direttamente.

### Pattern Corretto
```php
use Modules\Xot\Filament\Traits\TransTrait;

enum MyEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;
    
    case VALUE1 = 'value1';
    case VALUE2 = 'value2';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value.'.label');
    }


---

## Fonte: `docs/wiki/topics/fixes-syntax.md`

---
title: "Topic fixes-syntax"
type: digest
status: active
qmd: "digest ceiling 100 fixes-syntax"
---

# Topic fixes-syntax

Sintesi automatica di 3 documenti (chiave `fixes-syntax`).

## Fix Errore Sintassi TransArrayAction

_Fonte: `fixes-syntax-error-transarrayaction.md`_

# Fix Errore Sintassi TransArrayAction

## Data: 2025-01-27
## Data: 2025-01-27
## Data: [DATE]

## Problema Identificato

Errore di sintassi PHP nel file `Modules/Lang/app/Actions/TransArrayAction.php`:

```
Syntax error, unexpected '<', expecting ';' or '{' on line 30
Syntax error, unexpected '}', expecting EOF on line 38
```

## Causa

Trailing comma non supportata nei parametri di funzione alla riga 29:

```php
public function execute(
    array $array,
    ?string $transKey,  // ← Virgola finale non supportata
): array {
```

## Soluzione Implementata

Rimossa la virgola finale dai parametri di funzione:

## Correzioni Errori Sintassi File Traduzione - Gennaio 2025

_Fonte: `fixes-syntax-errors.md`_

# Correzioni Errori Sintassi File Traduzione - Gennaio 2025

## Riepilogo Problemi Risolti

### Errori Critici Identificati

1. **Dichiarazione `declare(strict_types=1)` posizionata erroneamente**
   - **File**: `laravel/Modules/Chart/lang/it/mixed_chart.php`
   - **Problema**: `declare(strict_types=1);` posizionato dopo `return`
   - **Soluzione**: Spostato prima di `return`

2. **Traduzioni non tradotte (chiavi inglesi)**
   - **File**: Tutti i file corretti
   - **Problema**: Valori impostati a chiavi non tradotte (es. `'label' => 'id'`)
   - **Soluzione**: Sostituite con traduzioni appropriate in italiano

3. **Struttura array non conforme**
   - **Problema**: Indentazione inconsistente e struttura non standard
   - **Soluzione**: Standardizzata struttura con indentazione coerente

## File Corretti

### 1. Chart/lang/it/chart.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'id'` → `'label' => 'ID'`)
- ✅ Aggiunta struttura espansa completa per tutti i campi
- ✅ Migliorata indentazione e organizzazione
- ✅ Aggiunte traduzioni appropriate per contesto grafici

**Campi corretti**:

## Fix Errore Sintassi TransArrayAction

_Fonte: `fixes-syntax-transarrayaction.md`_

# Fix Errore Sintassi TransArrayAction

## Data: [DATE]

## Problema Identificato

Errore di sintassi PHP nel file `Modules/Lang/app/Actions/TransArrayAction.php`:

```
Syntax error, unexpected '<', expecting ';' or '{' on line 30
Syntax error, unexpected '}', expecting EOF on line 38
```

## Causa

Trailing comma non supportata nei parametri di funzione alla riga 29:

```php
public function execute(
    array $array,
    ?string $transKey,  // ← Virgola finale non supportata
): array {
```

## Soluzione Implementata

Rimossa la virgola finale dai parametri di funzione:

```php
public function execute(


---

## Fonte: `docs/wiki/topics/git-multi.md`

---
title: "Topic git-multi"
type: digest
status: active
qmd: "digest ceiling 100 git-multi"
---

# Topic git-multi

Sintesi automatica di 3 documenti (chiave `git-multi`).

## Handoff — multi-org sync (STORY-003)

_Fonte: `git-multi-org-sync-handoff.md`_

# Handoff — multi-org sync (STORY-003)

## Scopo

Allineare questo owner ai remote raggiungibili (**0 0**, working tree clean) e documentare decisioni di sessione 2026-07-21.

## Perché

Un tree dirty o un remote dietro/avanti **non** è sincronizzato, anche se l’altro org è a posto. Su PTVX i path vivono in `gitmodules.ini` con org `provtv` (+ `laraxot` se esiste).

## Link

| Tipo | URL |
|------|-----|
| Issue owner | https://github.com/provtv/module_lang_fila5/issues/16 |
| Discussion | https://github.com/provtv/base_ptv_fila5/discussions/204 |
| Hub base issue | https://github.com/provtv/base_ptv_fila5/issues/203 |
| Hub base discussion | https://github.com/provtv/base_ptv_fila5/discussions/204 |
| Story monorepo | `docs/stories/STORY-003-multi-org-sync-geo-boundary-bashscripts.md` |

## Regole rapide

1. `cd` owner → `git remote -v` → fetch tutti → merge senza force → push tutti
2. Dopo edit PHP: phpstan/phpmd/phpinsights scoped (prompt `02-gitmodules-sync.md`)
3. Mai `git restore` — forward-only
4. UI: non reintrodurre `InteractiveMap` (dominio Geo)

## Note owner

## Divergenza: `git-multi-org-sync-handoff.md`

_Fonte: `wiki/integrations/_da-riconciliare/git-multi-org-sync-handoff.divergenza.md`_

# Divergenza: `git-multi-org-sync-handoff.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/git-multi-org-sync-handoff.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/git-multi-org-sync-handoff.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/git-multi-org-sync-handoff.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

## Handoff — multi-org sync (STORY-003)

_Fonte: `wiki/integrations/_da-riconciliare/git-multi-org-sync-handoff.md`_

# Handoff — multi-org sync (STORY-003)

## Scopo

Allineare questo owner ai remote raggiungibili (**0 0**, working tree clean) e documentare decisioni di sessione 2026-07-21.

## Perché

Un tree dirty o un remote dietro/avanti **non** è sincronizzato, anche se l’altro org è a posto. Su PTVX i path vivono in `gitmodules.ini` con org `provtv` (+ `laraxot` se esiste).

## Link

| Tipo | URL |
|------|-----|
| Issue owner | https://github.com/provtv/module_lang_fila5/issues/16 |
| Discussion | https://github.com/provtv/<nome repository>/discussions/204 |
| Hub base issue | https://github.com/provtv/<nome repository>/issues/203 |
| Hub base discussion | https://github.com/provtv/<nome repository>/discussions/204 |
| Story monorepo | `docs/stories/STORY-003-multi-org-sync-geo-boundary-bashscripts.md` |

## Regole rapide

1. `cd` owner → `git remote -v` → fetch tutti → merge senza force → push tutti
2. Dopo edit PHP: phpstan/phpmd/phpinsights scoped (prompt `02-gitmodules-sync.md`)
3. Mai `git restore` — forward-only
4. UI: non reintrodurre `InteractiveMap` (dominio Geo)

## Note owner


---

## Fonte: `docs/wiki/topics/index.md`

---
title: "Topic index"
type: digest
status: active
qmd: "digest ceiling 100 index"
---

# Topic index

Sintesi automatica di 19 documenti (chiave `index`).

## Lang — indice BMAD

_Fonte: `bmad/index.md`_

# Lang — indice BMAD

## Canonico

- [Entry point audit 2026-11-16](domain-31.md): [purpose](domain-31.md), [architecture](architecture-01.md), [decision-log](./decision-log.md), [epics](./epics.md), [brainstorming](./brainstorming.md), [audit](./audit.md), [piano](product-stories-01.md), [story](./stories/0031-module-bmad-audit.story.md)
- [README BMAD](domain-31.md)
- [Architettura](./architecture/)
- [Brainstorming](./brainstorming/)
- [Epiche](./epics/)
- [Stories](./stories/)
- [Wiki del modulo](../wiki/)

## Legacy da consultare, non da estendere

- [Integration](../integration/)
- [Integration storiche](../_integration/)
- [Raw/import](../raw/)
- [Roadmap](../roadmap/)
- [Chat](../chat/)
- [Traduzioni archiviate](../translations/archive/)
- [Traduzioni legacy](../translations/legacy/)

La documentazione nuova va in `docs/bmad/`; i duplicati con underscore, maiuscole o suffissi restano referenziati finché una story ne decide la migrazione.

## Lang Module Wiki Index

_Fonte: `llm-wiki/index.md`_

# Lang Module Wiki Index

> **Module**: Lang
> **Purpose**: Module-specific knowledge catalog
> **Created**: 2026-04-15

---

## Concepts

_No concept pages created yet_

## Entities

_No entity pages created yet_

## Sources

_No source summaries created yet_

## Patterns

_No pattern pages created yet_

## Decisions

_No architecture decision records yet_

## Troubleshooting

## Lang Module - Roadmap

_Fonte: `roadmap/index.md`_

# Lang Module - Roadmap

> Gestione linguistica: traduzioni, multilingue, AI content generation.

## Indice

- [Visione](vision.md)
- [Fasi di sviluppo](phases.md)
- [Checklist qualità](quality.md)

## Metriche rapide

| Metrica | Valore |
|---------|--------|
| PHPStan Level 10 | ✅ |
| Hardcoded strings | Da eliminare |

## Collegamenti

- [00-index modulo](domain-06.md)

## Lang Module Wiki

_Fonte: `wiki/INDEX.md`_

- "https://github.com/laraxot/base_fixcity_fila5/issues/272"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md
  - ../../../../docs/wiki/bmad/architecture.md
  - ../../../../docs/wiki/rules/wiki-markdown-frontmatter-mandatory.md
  - ../../docs/wiki/concepts/ai-harness-module-discipline.md
---

# Lang Module Wiki
## AI / second brain

- [hackernoon-ai-coding-tips-progetto corrente-map](../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-progetto corrente-map.md)
---
- [hackernoon-ai-coding-tips-fixcity-map](../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md)
- [bmad/architecture](../../../../docs/wiki/bmad/architecture.md)
- [frontmatter + GitHub](../../../../docs/wiki/rules/wiki-markdown-frontmatter-mandatory.md)
- [ai-harness-module-discipline](../../docs/wiki/concepts/ai-harness-module-discipline.md)
- [second-brain-local-discipline](domain-09.md#second-brain-local-discipline-3dfc91984d) → canon Xot


## Indices

- [Rules](rules/INDEX.md)
- [Skills](skills/INDEX.md)
- [Commands](commands/INDEX.md)
- [Memories](memories/INDEX.md)
- [Concepts](concepts/INDEX.md)

## Lang Module - commands Index

_Fonte: `wiki/commands/INDEX.md`_

# Lang Module - commands Index

## Purpose
Index for Lang module commands.

## On-Demand Loading

```bash
qmd search "Lang commands" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
title: "INDEX"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "INDEX"
issues: []
discussions: []
*Updated: 2026-05-11*

## Lang Module - commands Index

_Fonte: `wiki/commands/index.md`_

# Lang Module - commands Index

## Purpose
Index for Lang module commands.

## On-Demand Loading

```bash
qmd search "Lang commands" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
*Updated: 2026-05-11*

## Contenuto fuso (origine: INDEX)

---

## Lang Module - concepts Index

_Fonte: `wiki/concepts/INDEX.md`_

# Lang Module - concepts Index

## Purpose
Index for Lang module concepts.

## On-Demand Loading

```bash
qmd search "Lang concepts" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
title: "INDEX"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "INDEX"
issues: []
discussions: []
*Updated: 2026-05-11*

## Lang Module - concepts Index

_Fonte: `wiki/concepts/index.md`_

# Lang Module - concepts Index

## Purpose
Index for Lang module concepts.

## On-Demand Loading

```bash
qmd search "Lang concepts" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
title: "index"

title: "INDEX"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"

qmd: "INDEX"
issues: []
discussions: []
*Updated: 2026-05-11*

## Lang Module Wiki

_Fonte: `wiki/index.md`_

# Lang Module Wiki
## AI / second brain

- [hackernoon-ai-coding-tips-progetto corrente-map](../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-progetto corrente-map.md)
- [bmad/architecture](../../../../docs/wiki/bmad/architecture.md)
- [frontmatter + GitHub](../../../../docs/wiki/rules/wiki-markdown-frontmatter-mandatory.md)
- [ai-harness-module-discipline](../../docs/wiki/concepts/ai-harness-module-discipline.md)
- [second-brain-local-discipline](domain-09.md#second-brain-local-discipline-3dfc91984d) → canon Xot


## Indices

- [Rules](rules/index.md)
- [Skills](skills/index.md)
- [Commands](commands/index.md)
- [Memories](memories/index.md)
- [Concepts](concepts/index.md)

## On-Demand Focus

- [translation-key-governance](domain-31.md) — regola canonica su chiavi, path e ownership delle traduzioni
- [translation-factory-auto-increment-id](domain-14.md#translation-factory-auto-increment-id-77057f93d9) — `TranslationFactory` non imposta `id` quando la migration usa `$table->id()`
- [translation-key-audit](skills/translation-key-audit.md) — skill operativa per audit rapido tra modulo, tema e Filament
- [laravel12-lang-path-rule](domain-09.md#laravel12-lang-path-rule-fc6a31d3bd) — promemoria locale sul path `lang/`

## On-Demand Workflow

```bash
qmd search "Lang <topic>" --limit 5

## lang — integrations

_Fonte: `wiki/integrations/_da-riconciliare/INDEX.md`_

# lang — integrations

Documentation for `lang` module categorized as **integrations**.

## Files

- [`00-INDEX.md`](domain-31.md)
- [`00-index.md`](domain-31.md)
- [`INDEX.md`](domain-31.md)
- [`LOCALE_MANAGEMENT.md`](./LOCALE_MANAGEMENT.md)
- [`MCAMARA_IMPLEMENTATION_GUIDE.md`](./MCAMARA_IMPLEMENTATION_GUIDE.md)
- [`METODI_DUPLICATI_ANALISI.md`](./METODI_DUPLICATI_ANALISI.md)
- [`MIGRATIONS.md`](./MIGRATIONS.md)
- [`ON-DEMAND-PATTERN.md`](./ON-DEMAND-PATTERN.md)
- [`PERFORMANCE-OPTIMIZATION.md`](./PERFORMANCE-OPTIMIZATION.md)
- [`PHPSTAN-FIXES.md`](./PHPSTAN-FIXES.md)
- [`PHPSTAN_L10.md`](./PHPSTAN_L10.md)
- [`PHPSTAN_STATUS.md`](./PHPSTAN_STATUS.md)
- [`PRODUCT_LAUNCH_PLAN.md`](./PRODUCT_LAUNCH_PLAN.md)
- [`PRODUCT_STRATEGY.md`](./PRODUCT_STRATEGY.md)
- [`PROJECT-STRUCTURE.md`](./PROJECT-STRUCTURE.md)
- [`QMD-SETUP.md`](operations-01.md)
- [`QUICK_REFERENCE.md`](./QUICK_REFERENCE.md)
- [`REDUNDANCY_ANALYSIS.md`](./REDUNDANCY_ANALYSIS.md)
- [`SPRINT_PLANNING.md`](./SPRINT_PLANNING.md)
- [`TRANSLATION_PROCESS.md`](./TRANSLATION_PROCESS.md)
- [`TRANSLATION_STRATEGIES.md`](./TRANSLATION_STRATEGIES.md)
- [`USER_RESEARCH.md`](./USER_RESEARCH.md)
- [`advanced-language-switching.md`](./advanced-language-switching.md)

## lang — integrations

_Fonte: `wiki/integrations/_da-riconciliare/index.md`_

# lang — integrations

Documentation for `lang` module categorized as **integrations**.

## Files

- [`00-index.md`](domain-31.md)
- [`00-index.md`](domain-31.md)
- [`index.md`](domain-31.md)
- [`LOCALE_MANAGEMENT.md`](domain-18.md#locale-management-07e6c8320e)
- [`MCAMARA_IMPLEMENTATION_GUIDE.md`](domain-03.md)
- [`metodi_duplicati_analisi.md`](domain-04.md)
- [`migrations-3.md`](../../../migrations-3.md)
- [`on-demand-pattern.md`](./on-demand-pattern.md)
- [`performance-optimization.md`](./performance-optimization.md)
- [`phpstan-fixes-2.md`](phpstan-fixes-2.md)
- [`phpstan-l10-2.md`](../phpstan-l10-2.md)
- [`phpstan-status-2.md`](../phpstan-status-2.md)
- [`product-launch-plan.md`](domain-04.md)
- [`product-strategy.md`](domain-04.md)
- [`project-structure.md`](./project-structure.md)
- [`qmd-setup-3.md`](../../../qmd-setup-3.md)
- [`QUICK_REFERENCE.md`](domain-05.md)
- [`redundancy_analysis.md`](./redundancy_analysis.md)
- [`sprint-planning.md`](domain-05.md)
- [`TRANSLATION_PROCESS.md`](domain-22.md#translation-process-d768ca5c7f)
- [`TRANSLATION_STRATEGIES.md`](domain-22.md#translation-strategies-0de8a85b89)
- [`user-research.md`](domain-06.md)
- [`advanced-language-switching.md`](./advanced-language-switching.md)

## Lang Module - memories Index

_Fonte: `wiki/memories/INDEX.md`_

# Lang Module - memories Index

## Purpose
Index for Lang module memories.

## On-Demand Loading

```bash
qmd search "Lang memories" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
title: "INDEX"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "INDEX"
issues: []
discussions: []
*Updated: 2026-05-11*

## Lang Module - memories Index

_Fonte: `wiki/memories/index.md`_

# Lang Module - memories Index

## Purpose
Index for Lang module memories.

## On-Demand Loading

```bash
qmd search "Lang memories" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
title: "index"

title: "INDEX"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"

qmd: "INDEX"
issues: []
discussions: []
*Updated: 2026-05-11*

## lang — product

_Fonte: `wiki/product/_da-riconciliare/INDEX.md`_

# lang — product

Documentation for `lang` module categorized as **product**.

## Files

- [`INDEX.md`](domain-31.md)
- [`product-strategy.md`](domain-04.md)
- [`strategy.md`](./strategy.md)

---
*Generated by Phase 2e wiki consolidation*

## lang — product

_Fonte: `wiki/product/_da-riconciliare/index.md`_

# lang — product

Documentation for `lang` module categorized as **product**.

## Files

- [`index-3.md`](domain-31.md)

- [`index.md`](domain-31.md)
- [`product-strategy.md`](domain-04.md)
- [`strategy.md`](./strategy.md)

---
*Generated by Phase 2e wiki consolidation*

## Rules — Lang Module Wiki

_Fonte: `wiki/rules/INDEX.md`_

# Rules — Lang Module Wiki

> Regole ricorrenti del modulo Lang. Load on-demand.

## Available Rules
- [context-overflow-prevention](../../../../../docs/wiki/rules/context-overflow-prevention.md) — prevenzione 262K token overflow; file vietati; tool output compression

- [translation-key-governance](domain-31.md) — ownership delle chiavi, struttura semantica e divieto di `->label()`/stringhe inline
- [translation-factory-auto-increment-id](domain-14.md#translation-factory-auto-increment-id-77057f93d9) — factory Lang: non impostare `id` manuale su colonne auto-increment
- [laravel12-lang-path-rule](domain-09.md#laravel12-lang-path-rule-fc6a31d3bd) — il path canonico resta `lang/` e non `resources/lang/`
- [schema-conventions](../../../../../docs/wiki/rules/schema-conventions.md) — convenzioni globali per label e traduzioni gestite da `LangServiceProvider`
- [filament-rules-summary](../../../../../docs/wiki/rules/filament-rules-summary.md) — guardrail Filament che impattano anche il modulo Lang

## Usage

```bash
qmd search "Lang module rule translation key" --limit 5
```

---

**Upstream:** [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)

## Rules — Lang Module Wiki

_Fonte: `wiki/rules/index.md`_

# Rules — Lang Module Wiki

> Regole ricorrenti del modulo Lang. Load on-demand.

## Available Rules
- [context-overflow-prevention](../../../../../docs/wiki/rules/context-overflow-prevention.md) — prevenzione 262K token overflow; file vietati; tool output compression

- [translation-key-governance](domain-31.md) — ownership delle chiavi, struttura semantica e divieto di `->label()`/stringhe inline
- [translation-factory-auto-increment-id](domain-14.md#translation-factory-auto-increment-id-77057f93d9) — factory Lang: non impostare `id` manuale su colonne auto-increment
- [laravel12-lang-path-rule](domain-09.md#laravel12-lang-path-rule-fc6a31d3bd) — il path canonico resta `lang/` e non `resources/lang/`
- [schema-conventions](../../../../Notify/docs/schema-conventions-2.md) — convenzioni globali per label e traduzioni gestite da `LangServiceProvider`
- [filament-rules-summary](../../../../../docs/wiki/rules/filament-rules-summary.md) — guardrail Filament che impattano anche il modulo Lang

## Usage

```bash
qmd search "Lang module rule translation key" --limit 5
```

---

**Upstream:** [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)

## Skills — Lang Module Wiki

_Fonte: `wiki/skills/INDEX.md`_

# Skills — Lang Module Wiki

> Skill operative del modulo Lang. Load on-demand.

## Available Skills

- [translation-key-audit](./translation-key-audit.md) — audit di chiavi, path e ownership delle traduzioni modulo/tema/Filament

## Usage

```bash
qmd search "Lang module skill translation audit" --limit 5
```

---

**Upstream:** [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)

## Topic index

_Fonte: `wiki/topics/index.md`_

# Topic index

Sintesi automatica di 3 documenti (chiave `index`).

## Html2Pdf — index

_Fonte: `html2pdf/index.md`_

# Html2Pdf — index

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [index.md](../../../Media/docs/html2pdf/index.md)

## 📚 **Indice Documentazione Modulo Lang - Laraxot**

_Fonte: `legacy/historical/index.md`_

# 📚 **Indice Documentazione Modulo Lang - Laraxot**

## 🎯 **Panoramica**

Questo indice fornisce una mappa completa della documentazione del modulo Lang, organizzata per argomenti e livelli di competenza. Segue i principi **DRY**, **KISS**, **SOLID**, **Robust** e **Laraxot**.

---

## 🚀 **Inizio Rapido**

### **Per Sviluppatori**


---

## Fonte: `docs/wiki/topics/italian-text.md`

---
title: "Topic italian-text"
type: digest
status: active
qmd: "digest ceiling 100 italian-text"
---

# Topic italian-text

Sintesi automatica di 4 documenti (chiave `italian-text`).

## Italian Text in Non-Italian Translation Files - Audit Report

_Fonte: `italian-text-audit-report.md`_

# Italian Text in Non-Italian Translation Files - Audit Report

**Data**: 2025-08-08 11:19:40
**Data**: 2025-08-08 11:19:40

## Problemi Identificati

### File: `auth.php` (English)

**Path completo**: `resources/lang/en/auth.php`

- **Linea 8**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

- **Linea 20**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

- **Linea 43**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

- **Linea 49**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

## Refined Italian Text Audit Report

_Fonte: `italian-text-refined-audit-report.md`_

# Refined Italian Text Audit Report

**Data**: 2025-08-08 11:20:44
**Data**: 2025-08-08 11:20:44
**Scope**: Identificazione di VERI testi italiani in file non italiani (escludendo falsi positivi)

## ✅ Risultato Audit

**Nessun testo italiano reale trovato nei file di traduzione non italiani!**

Tutti i file di traduzione sono conformi e non contengono testi italiani residui.

## Riepilogo

- **File con problemi reali**: 0
- **Problemi reali totali**: 0

## Metodologia

Questo audit esclude falsi positivi come:
- Termini internazionali: `email`, `password`, `admin`, `login`, ecc.
- Termini tecnici comuni in più lingue
- Nomi di proprietà o chiavi tecniche

Si concentra su:
- Frasi chiaramente italiane
- Articoli e preposizioni italiane
- Verbi coniugati in italiano
- Caratteri accentati italiani
- Sostantivi tipicamente italiani

## Refined Italian Text Audit Report

_Fonte: `italian-text-refined.md`_

# Refined Italian Text Audit Report

**Scope**: Identificazione di VERI testi italiani in file non italiani (escludendo falsi positivi)

## ✅ Risultato Audit

**Nessun testo italiano reale trovato nei file di traduzione non italiani!**

Tutti i file di traduzione sono conformi e non contengono testi italiani residui.

## Riepilogo

- **File con problemi reali**: 0
- **Problemi reali totali**: 0

## Metodologia

Questo audit esclude falsi positivi come:
- Termini internazionali: `email`, `password`, `admin`, `login`, ecc.
- Termini tecnici comuni in più lingue
- Nomi di proprietà o chiavi tecniche

Si concentra su:
- Frasi chiaramente italiane
- Articoli e preposizioni italiane
- Verbi coniugati in italiano
- Caratteri accentati italiani
- Sostantivi tipicamente italiani

## Regola Applicata

## Italian Text in Non-Italian Translation Files - Audit Report

_Fonte: `italian-text.md`_

# Italian Text in Non-Italian Translation Files - Audit Report


## Problemi Identificati

### File: `auth.php` (English)

**Path completo**: `resources/lang/en/auth.php`

- **Linea 8**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

- **Linea 20**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

- **Linea 43**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

- **Linea 49**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

- **Linea 9**: Pattern italiano `password` trovato


---

## Fonte: `docs/wiki/topics/lang-service.md`

---
title: "Topic lang-service"
type: digest
status: active
qmd: "digest ceiling 100 lang-service"
---

# Topic lang-service

Sintesi automatica di 10 documenti (chiave `lang-service`).

## lang-service-helper-text-fix

_Fonte: `fixes/lang-service-helper-text-fix.md`_



## lang-service-helper-text-fix

_Fonte: `lang-service-helper-text-fix.md`_



## lang-service-helper-text

_Fonte: `lang-service-helper-text.md`_



## LangServiceProvider

_Fonte: `lang-service-provider-backlink.md`_

# LangServiceProvider

## Panoramica

Il LangServiceProvider è un componente fondamentale di <nome progetto> che gestisce automaticamente le traduzioni per i componenti Filament senza richiedere l'uso esplicito del metodo `->label()`.

## Documentazione Dettagliata

La documentazione completa del LangServiceProvider è disponibile nel modulo Lang:

- [Analisi e Proposte di Miglioramento](domain-17.md#lang-service-provider-f93d9299c5)
- [Analisi e Proposte di Miglioramento](domain-17.md#lang-service-provider-f93d9299c5)
- [Analisi e Proposte di Miglioramento](domain-17.md#lang-service-provider-f93d9299c5)

## Caratteristiche Principali

- Gestione automatica delle etichette dei componenti Filament
- Centralizzazione delle traduzioni nei file di lingua
- Creazione automatica delle chiavi di traduzione mancanti
- Supporto per diversi tipi di componenti Filament

## Utilizzo Corretto

```php
// CORRETTO: Non specificare label, viene gestito automaticamente
TextInput::make('name')
    ->required()
    ->maxLength(255)

// ERRATO: Non utilizzare ->label() nei componenti

## Miglioramenti LangServiceProvider

_Fonte: `lang-service-provider-improvements.md`_

# Miglioramenti LangServiceProvider

## Analisi Attuale

Il LangServiceProvider attuale gestisce le traduzioni in modo base, ma può essere migliorato per:
- Gestione più efficiente delle traduzioni
- Supporto multilingua avanzato
- Caching delle traduzioni
- Validazione delle chiavi di traduzione

## Proposte di Miglioramento

### 1. Caching delle Traduzioni
```php
class LangServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'lang');
        
        
        // Cache delle traduzioni
        if ($this->app->runningInConsole()) {
            $this->commands([
                CacheTranslationsCommand::class,
                ClearTranslationsCacheCommand::class,
            ]);
        }
    }
}

## LangServiceProvider: Analisi e Proposte di Miglioramento

_Fonte: `lang-service-provider.md`_

# LangServiceProvider: Analisi e Proposte di Miglioramento

## Analisi dell'Implementazione Attuale

Il `LangServiceProvider` è un componente fondamentale di  che gestisce automaticamente le traduzioni per i componenti Filament senza richiedere l'uso esplicito del metodo `->label()`. Questo approccio garantisce:

1. **Coerenza**: Tutte le etichette seguono lo stesso pattern di traduzione
2. **Manutenibilità**: Le traduzioni sono centralizzate nei file di lingua
3. **Automazione**: Le chiavi di traduzione mancanti vengono create automaticamente

### Architettura Attuale

```mermaid
graph TD
    A[LangServiceProvider] --> B[translatableComponents]
    A --> C[registerFilamentLabel]
    C --> D[Field::configureUsing]
    C --> E[BaseFilter::configureUsing]
    C --> F[Column::configureUsing]
    C --> G[Step::configureUsing]
    C --> H[Action::configureUsing]
    C --> I[TableAction::configureUsing]
    D --> J[AutoLabelAction]
    E --> J
    F --> J
    G --> J
    H --> J
    I --> J
    J --> K[GetTransKeyAction]
    J --> L[SaveTransAction]

## Aggiornamento File di Traduzione Lang Service - 2025-01-06

_Fonte: `lang-service-translation-updates.md`_

# Aggiornamento File di Traduzione Lang Service - 2025-01-06
# Aggiornamento File di Traduzione Lang Service - 2025-01-06
# Aggiornamento File di Traduzione Lang Service - [DATE]
# Aggiornamento File di Traduzione Lang Service - [DATE]
# Aggiornamento File di Traduzione Lang Service - [DATE]
# Aggiornamento File di Traduzione Lang Service - [DATE]
# Aggiornamento File di Traduzione Lang Service - 2025-01-06
# Aggiornamento File di Traduzione Lang Service - 2025-01-06

## Panoramica
Aggiornamento completo dei file di traduzione per il servizio lingue del modulo Lang, applicando la regola critica per `helper_text` e implementando la struttura espansa completa.

## Modifiche Apportate

### 1. File Italiano (`lang/it/lang_service.php`)
- **Aggiunto** `declare(strict_types=1);`
- **Convertito** da sintassi `array()` a sintassi breve `[]`
- **Applicata** regola helper_text: dove uguale alla chiave padre, impostato a `''`
- **Implementata** struttura espansa completa per tutti i campi
- **Aggiunti** campi mancanti: `key`, `locale`
- **Espanse** sezioni actions con struttura completa
- **Aggiunte** sezioni: `navigation`, `page`, `messages`, `validation`

### 2. File Inglese (`lang/en/lang_service.php`)
- **Sincronizzato** con la struttura italiana
- **Corrette** traduzioni incomplete
- **Sostituito** `help` con `helper_text` per coerenza
- **Aggiunti** tutti i campi e sezioni mancanti
- **Mantenuta** coerenza terminologica

## lang-service-helper-text-fix

_Fonte: `wiki/integrations/_da-riconciliare/lang-service-helper-text-fix.md`_



## Aggiornamento File di Traduzione Lang Service - 2025-01-06

_Fonte: `wiki/integrations/_da-riconciliare/lang-service-translation-updates-.md`_

# Aggiornamento File di Traduzione Lang Service - 2025-01-06

## Panoramica
Aggiornamento completo dei file di traduzione per il servizio lingue del modulo Lang, applicando la regola critica per `helper_text` e implementando la struttura espansa completa.

## Modifiche Apportate

### 1. File Italiano (`lang/it/lang_service.php`)
- **Aggiunto** `declare(strict_types=1);`
- **Convertito** da sintassi `array()` a sintassi breve `[]`
- **Applicata** regola helper_text: dove uguale alla chiave padre, impostato a `''`
- **Implementata** struttura espansa completa per tutti i campi
- **Aggiunti** campi mancanti: `key`, `locale`
- **Espanse** sezioni actions con struttura completa
- **Aggiunte** sezioni: `navigation`, `page`, `messages`, `validation`

### 2. File Inglese (`lang/en/lang_service.php`)
- **Sincronizzato** con la struttura italiana
- **Corrette** traduzioni incomplete
- **Sostituito** `help` con `helper_text` per coerenza
- **Aggiunti** tutti i campi e sezioni mancanti
- **Mantenuta** coerenza terminologica

### 3. File Tedesco (`lang/de/lang_service.php`)
- **Completamente riformattato** per il servizio lingue
- **Rimosse** traduzioni non pertinenti (erano generiche)
- **Implementate** traduzioni complete in tedesco
- **Aggiunto** `declare(strict_types=1);`
- **Applicata** struttura espansa coerente

## Aggiornamento File di Traduzione Lang Service - 2025-01-06

_Fonte: `wiki/integrations/_da-riconciliare/lang-service-translation-updates.md`_

# Aggiornamento File di Traduzione Lang Service - 2025-01-06

## Panoramica
Aggiornamento completo dei file di traduzione per il servizio lingue del modulo Lang, applicando la regola critica per `helper_text` e implementando la struttura espansa completa.

## Modifiche Apportate

### 1. File Italiano (`lang/it/lang_service.php`)
- **Aggiunto** `declare(strict_types=1);`
- **Convertito** da sintassi `array()` a sintassi breve `[]`
- **Applicata** regola helper_text: dove uguale alla chiave padre, impostato a `''`
- **Implementata** struttura espansa completa per tutti i campi
- **Aggiunti** campi mancanti: `key`, `locale`
- **Espanse** sezioni actions con struttura completa
- **Aggiunte** sezioni: `navigation`, `page`, `messages`, `validation`

### 2. File Inglese (`lang/en/lang_service.php`)
- **Sincronizzato** con la struttura italiana
- **Corrette** traduzioni incomplete
- **Sostituito** `help` con `helper_text` per coerenza
- **Aggiunti** tutti i campi e sezioni mancanti
- **Mantenuta** coerenza terminologica

### 3. File Tedesco (`lang/de/lang_service.php`)
- **Completamente riformattato** per il servizio lingue
- **Rimosse** traduzioni non pertinenti (erano generiche)
- **Implementate** traduzioni complete in tedesco
- **Aggiunto** `declare(strict_types=1);`
- **Applicata** struttura espansa coerente


---

## Fonte: `docs/wiki/topics/links.md`

---
title: "Topic links"
type: digest
status: active
qmd: "digest ceiling 100 links"
---

# Topic links

Sintesi automatica di 6 documenti (chiave `links`).

## links

_Fonte: `.github/links.md`_

https://gist.github.com/milon/5173255b58564a0e50548cfbe879181e

## links

_Fonte: `_integration/links.md`_

# links

<!-- Contenuto migrato da _docs/links.txt -->

///---
https://freek.dev/593-a-laravel-package-to-store-language-lines-in-the-database
https://github.com/spatie/laravel-translation-loader
//----

https://github.com/statikbe/laravel-filament-chained-translation-manager

-----------------

https://github.com/barryvdh/laravel-translation-manager

---

https://github.com/tanmuhittin/laravel-google-translate

----

https://github.com/Astrotomic/laravel-translatable

https://github.com/dimsav/laravel-translatable#step-1-install-package

## Links — risorse esterne

_Fonte: `github/github-temp/links.md`_

# Links — risorse esterne

> Fonti raccolte durante lo studio dell'argomento. Una fonte vale quando la si
> collega a un punto del codice: leggila, poi trova dove è già applicata.

## Riferimenti

- <https://gist.github.com/milon/5173255b58564a0e50548cfbe879181e>

## links

_Fonte: `github/links.md`_

https://gist.github.com/milon/5173255b58564a0e50548cfbe879181e

## Gestione delle Traduzioni in Laravel

_Fonte: `links.md`_

# Gestione delle Traduzioni in Laravel

## Pacchetti Raccomandati

### Gestione Base delle Traduzioni
- [spatie/laravel-translation-loader](https://github.com/spatie/laravel-translation-loader)
  > Pacchetto avanzato per la gestione delle traduzioni che permette di memorizzare le stringhe nel database. Ottimo per progetti che richiedono gestione dinamica delle traduzioni.

- [barryvdh/laravel-translation-manager](https://github.com/barryvdh/laravel-translation-manager)
  > Interfaccia web per gestire le traduzioni. Ideale per team che necessitano di un'interfaccia user-friendly per gestire le stringhe di traduzione.

### Traduzioni Automatiche
- [tanmuhittin/laravel-google-translate](https://github.com/tanmuhittin/laravel-google-translate)
  > Integrazione con Google Translate per traduzioni automatiche. Utile per progetti che necessitano di traduzioni rapide e automatizzate.

### Gestione Modelli Multilingua
- [Astrotomic/laravel-translatable](https://github.com/Astrotomic/laravel-translatable)
  > Soluzione moderna per gestire modelli multilingua. Offre un'API pulita e funzionalità avanzate per la gestione dei contenuti tradotti.

### Gestione UI Multilingua
- [statikbe/laravel-filament-chained-translation-manager](https://github.com/statikbe/laravel-filament-chained-translation-manager)
  > Manager delle traduzioni integrato con Filament. Perfetto per progetti che utilizzano Filament come pannello amministrativo.

## Risorse di Apprendimento

### Tutorial e Guide
- [Larave

## links

_Fonte: `wiki/_integration/links.md`_

# links

<!-- Contenuto migrato da _docs/links.txt -->

///---
https://freek.dev/593-a-laravel-package-to-store-language-lines-in-the-database
https://github.com/spatie/laravel-translation-loader
//----

https://github.com/statikbe/laravel-filament-chained-translation-manager

-----------------

https://github.com/barryvdh/laravel-translation-manager

---

https://github.com/tanmuhittin/laravel-google-translate

----

https://github.com/Astrotomic/laravel-translatable

https://github.com/dimsav/laravel-translatable#step-1-install-package

## Fonti fuse (2026-10-05, agente-2 docs-merge)

Da `links01.md` (fuso qui):

https://github.com/JoggApp/laravel-google-translate


---

## Fonte: `docs/wiki/topics/livewire-widget.md`

---
title: "Topic livewire-widget"
type: digest
status: active
qmd: "digest ceiling 100 livewire-widget"
---

# Topic livewire-widget

Sintesi automatica di 10 documenti (chiave `livewire-widget`).

## Architecture Lang

_Fonte: `bmad/livewire-widget-architecture.md`_

# Architecture Lang

```
UI components/headernav/simple.blade.php:60 → <livewire:lang.change> (HTTP, ancora attivo)
Http/Livewire/Lang/Switcher → file ritirato (21/09), alias stale in _components.json
Http/Livewire/Lang/Change → ancora presente: swap tag → poi delete (ordine in story 12.1)
Filament/Widgets/LanguageSwitcherWidget → pronto (LaravelLocalization, righe 70-128), non montato
View\Components\LanguageSwitcher → wrapper inerte (registrazione commentata, LangServiceProvider.php:42)
```

ADR: non creare `LangChangeWidget`. Dettaglio e citazioni: [livewire-inventory.md](product-stories-01.md) — stato volatile, rieseguire i grep prima di agire.

## Brainstorming

_Fonte: `bmad/livewire-widget-brainstorming.md`_

# Brainstorming

Change e Switcher erano copy-paste (stesso `mount()`, stessa vista `lang::livewire.lang.change`). Tenerne uno HTTP sarebbe comunque un gemello del widget.

**Stato (21/09, verificato):** `Switcher.php` ritirato; `Change.php` ancora montato in `UI headernav:60`; `LanguageSwitcherWidget` corretto ma senza consumatori. Ritiro di `Change` subordinato allo swap del tag — ordine e AC in story 12.1 (`blocked`).

## Lang — canone

_Fonte: `bmad/livewire-widget-conversion.md`_

# Lang — canone

SSoT: [livewire-inventory.md](product-stories-01.md). Story 12.1 `blocked`: `Switcher` ritirato, `Change` ancora montato via `<livewire:lang.change>` in `Modules/UI/.../headernav/simple.blade.php:60`. SSoT futuro: `LanguageSwitcherWidget` (già allineato a `LaravelLocalization`, non ancora montato). Non creare un terzo switcher.

## Decision log

_Fonte: `bmad/livewire-widget-decision-log.md`_

# Decision log

## [2026-09-21] Widget SSoT, HTTP duplicati fuori

Docs only.

## [2026-09-21] Stato intermedio verificato: story 12.1 a metà (`blocked`)

Una campagna concorrente ha: cancellato `Switcher.php`, riscritto `LanguageSwitcherWidget` su `LaravelLocalization` (righe 70-128), tipizzato i docblock di `Change.php`. Non fatto: swap del tag in `UI headernav:60` (ancora `<livewire:lang.change>`), delete di `Change.php`, pulizia `_components.json` (voce `lang.switcher` stale su classe mancante), migrazione dei 3 test che importano `Switcher` (ora rotti). Verdetto invariato (ritiro su gemello), esecuzione parziale. Citazioni: [livewire-inventory.md](product-stories-01.md) + story 12.1.

## Epic 12

_Fonte: `bmad/livewire-widget-epics.md`_

# Epic 12

| ID | Intent | Status |
|----|--------|--------|
| 12.1 | Ritiro Change+Switcher HTTP su widget | **blocked** — Switcher ritirato, Change ancora montato (`UI headernav:60`), widget pronto ma non agganciato; residui e ordine in [livewire-inventory.md](product-stories-01.md) |

## PRD Lang

_Fonte: `bmad/livewire-widget-prd.md`_

# PRD Lang

### FR-L001 [MUST] HTTP Switcher e Change assenti. — **parziale**: `Switcher.php` cancellato (alias `lang.switcher` stale in `_components.json`); `Change.php` presente e montato (`UI headernav:60`).
### FR-L002 [MUST] Widget + Blade wrapper restano. Nessuna terza classe. — soddisfatto; wrapper inerte (registrazione commentata).
### FR-L003 [SHOULD] Parità URL localizzati. — **chiuso nel codice**: widget usa `LaravelLocalization::getSupportedLocales()`/`getLocalizedURL()` (righe 73, 118) + redirect 303. Manca solo lo swap del mount.

## Brief

_Fonte: `bmad/livewire-widget-product-brief.md`_

# Brief

`LanguageSwitcherWidget` unico (obiettivo). Stato 21/09: `Switcher` ritirato; `Change` ancora vivo in `UI headernav:60`; widget pronto (`LaravelLocalization`) ma non montato. Metrica: `app/Http/Livewire` vuoto quando `Change.php` esce e `_components.json` è `[]`.

## Context Lang

_Fonte: `bmad/livewire-widget-project-context.md`_

# Context Lang

Un selettore lingua. Destinazione: `LanguageSwitcherWidget` (`$isDiscovered = false`, `LaravelLocalization`). Oggi il mount vivo è ancora l'HTTP `lang.change` in `UI headernav:60`; `Switcher` è già uscito (alias stale da ripulire). Copie Jet in ritiro.

## Tech spec Lang

_Fonte: `bmad/livewire-widget-tech-spec.md`_

# Tech spec Lang

Stato verificato 21/09 (story 12.1 `blocked`, ordine obbligato):

1. Swap `Modules/UI/.../headernav/simple.blade.php:60`: `<livewire:lang.change>` → `@livewire(\Modules\Lang\Filament\Widgets\LanguageSwitcherWidget::class)`.
2. Delete `app/Http/Livewire/Lang/Change.php` (+ vista orfana `livewire/lang/change.blade.php` a valle).
3. `_components.json` → `[]` (oggi elenca `lang.change` + `lang.switcher` stale su classe cancellata).
4. Migrare i test che importano `Switcher` (`LangHundredPercentCoverageTest`, `LangFinalGapsTest`, `LangCoverageGaps`) — oggi rotti per class-not-found.

Parità già nel codice widget: `getSupportedLocales()` riga 73, `getLocalizedURL()` riga 118, redirect 303 righe 101-108. Grep di verifica: `grep -rn "lang\.change\|lang\.switcher\|livewire:lang" .` deve dare zero hit attivi.

## UX

_Fonte: `bmad/livewire-widget-ux.md`_

# UX

Stesso dropdown, stesso punto dell'header FO (`headernav/simple.blade.php:60`): lo swap da `<livewire:lang.change>` al widget FQCN non deve cambiare markup né interazione. Nessun secondo controllo nel panel.


---

## Fonte: `docs/wiki/topics/localizing-dates.md`

---
title: "Topic localizing-dates"
type: digest
status: active
qmd: "digest ceiling 100 localizing-dates"
---

# Topic localizing-dates

Sintesi automatica di 3 documenti (chiave `localizing-dates`).

## Localizzazione di Date e Valute

_Fonte: `localizing-dates-and-currencies.md`_

# Localizzazione di Date e Valute

## Introduzione

La localizzazione di date e valute è un aspetto cruciale per un'applicazione multilingue come `<nome progetto>`. Tradurre manualmente mesi, giorni e simboli di valuta per ogni lingua sarebbe un lavoro enorme. Fortunatamente, Laravel e PHP offrono strumenti potenti come Carbon per le date e `NumberFormatter` per le valute, che gestiscono automaticamente la formattazione in base alla lingua. Questa documentazione, basata sul corso di Laravel Daily, esplora come implementare queste funzionalità nel progetto `<nome progetto>`.

## Localizzazione di Date con Carbon

Carbon, la libreria di gestione delle date integrata in Laravel, rende la localizzazione delle date estremamente semplice. È sufficiente impostare il locale di Carbon in base alla lingua corrente dell'applicazione.

**Configurazione in `AppServiceProvider`**:
```php
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // ...
        Carbon::setLocale(app()->getLocale());
        // ...
    }
}
```

Con questa configurazione, Carbon formatterà automaticamente le date in base al locale corrente. Ad esempio, in una vista Blade:
```blade
{{ now()->isoFormat('dddd, D MMMM YYYY') }}
```

## Divergenza: `localizing_dates_and_currencies.md`

_Fonte: `wiki/integrations/_da-riconciliare/localizing-dates-and-currencies.divergenza.md`_

# Divergenza: `localizing_dates_and_currencies.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/localizing_dates_and_currencies.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/localizing_dates_and_currencies.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/localizing_dates_and_currencies.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

## Divergenza: `localizing_dates_currencies.md`

_Fonte: `wiki/integrations/_da-riconciliare/localizing-dates-currencies.divergenza.md`_

# Divergenza: `localizing_dates_currencies.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/localizing_dates_currencies.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/localizing_dates_currencies.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/localizing_dates_currencies.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


---

## Fonte: `docs/wiki/topics/merge-conflict.md`

---
title: "Topic merge-conflict"
type: digest
status: active
qmd: "digest ceiling 100 merge-conflict"
---

# Topic merge-conflict

Sintesi automatica di 3 documenti (chiave `merge-conflict`).

## Merge Conflict Files List

_Fonte: `merge-conflict-files-list.md`_

# Merge Conflict Files List

This file contains a comprehensive list of files with merge conflict markers (`<` or `<<<< .merge_file`) that need to be resolved.

## Total Files Found: 96

## Files by Module/Theme:

### Core Modules (16 files)
- ./.planning/debug/knowledge-base.md
- ./.planning/debug/resolved/sqlite-model-contract-fix.md
- ./_bmad/bmm/4-implementation/bmad-create-story/stories/1-1-segnalazione-ui-ux-improvement.md
- ./bashscripts/ai/.agents/projects/-var-www--bases-base-ptvx-fila4-mono/77bfad8e-8a4c-4b6d-a3f8-f82002ebfe74/session-memory/summary.md
- ./bashscripts/ai/.agents/projects/-var-www--bases-base-fila4-mono/9882f009-bf64-44ad-992e-e6c36de2142c/session-memory/summary.md
- ./bashscripts/ai/.agents/projects/-var-www--bases-base-fila4-mono/b370da1e-b6d8-4a5a-a4bf-9597f57425ee/session-memory/summary.md
- ./bashscripts/ai/.agents/skills/directory-structure/SKILL.md
- ./bashscripts/ai/.agents/skills/module-roadmap/SKILL.md
- ./bashscripts/ai/.agents/todos/0607894a-18a3-4b7e-a867-cf1d0ceecac0-agent-0607894a-18a3-4b7e-a867-cf1d0ceecac0.json
- ./bashscripts/ai/.agents/todos/705a5446-baea-4f45-923e-fe7358d13721-agent-705a5446-baea-4f45-923e-fe7358d13721.json
- ./bashscripts/ai/.agents/todos/77bfad8e-8a4c-4b6d-a3f8-f82002ebfe74-agent-77bfad8e-8a4c-4b6d-a3f8-f82002ebfe74.json
- ./bashscripts/ai/.agents/todos/b26fa754-634c-4cfa-a8c4-d91800a82785-agent-b26fa754-634c-4cfa-a8c4-d91800a82785.json
- ./bashscripts/ai/.agents/todos/d9137a96-37be-463e-a0f0-547a53d2d86c-agent-

## Divergenza: `merge-conflict-files-list.md`

_Fonte: `wiki/integrations/_da-riconciliare/merge-conflict-files-list.divergenza.md`_

# Divergenza: `merge-conflict-files-list.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/merge-conflict-files-list.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/merge-conflict-files-list.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/merge-conflict-files-list.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

## Merge Conflict Files List

_Fonte: `wiki/integrations/_da-riconciliare/merge-conflict-files-list.md`_

# Merge Conflict Files List

This file contains a comprehensive list of files with merge conflict markers (`<` or `<<<< .merge_file`) that need to be resolved.

## Total Files Found: 96

## Files by Module/Theme:

### Core Modules (16 files)
- ./.planning/debug/knowledge-base.md
- ./.planning/debug/resolved/sqlite-model-contract-fix.md
- ./_bmad/bmm/4-implementation/bmad-create-story/stories/1-1-segnalazione-ui-ux-improvement.md
- ./bashscripts/ai/.agents/projects/-var-www--bases-base-ptvx-fila4-mono/77bfad8e-8a4c-4b6d-a3f8-f82002ebfe74/session-memory/summary.md
- ./bashscripts/ai/.agents/projects/-var-www--bases-base-techplanner-fila4-mono/9882f009-bf64-44ad-992e-e6c36de2142c/session-memory/summary.md
- ./bashscripts/ai/.agents/projects/-var-www--bases-base-techplanner-fila4-mono/b370da1e-b6d8-4a5a-a4bf-9597f57425ee/session-memory/summary.md
- ./bashscripts/ai/.agents/projects/-var-www--bases-base-fila4-mono/9882f009-bf64-44ad-992e-e6c36de2142c/session-memory/summary.md
- ./bashscripts/ai/.agents/projects/-var-www--bases-base-fila4-mono/b370da1e-b6d8-4a5a-a4bf-9597f57425ee/session-memory/summary.md
- ./bashscripts/ai/.agents/skills/directory-structure/SKILL.md
- ./bashscripts/ai/.agents/skills/module-roadmap/SKILL.md
- ./bashscripts/ai/.agents/todos/0607894a-18a3-4b7e-a867-cf1d0ceecac0-agent-0607894a-18a3-4b7e-a867-cf1d0ceecac0.json
- ./bashscripts/ai/.agents/todos/705a5446-baea-4f45-923e-fe7358d13721-agent-705a5446-baea-4f45-923e-fe7358d13721.json
- ./bashscripts/ai/.agents


---

## Fonte: `docs/wiki/topics/merge-conflicts.md`

---
title: "Topic merge-conflicts"
type: digest
status: active
qmd: "digest ceiling 100 merge-conflicts"
---

# Topic merge-conflicts

Sintesi automatica di 3 documenti (chiave `merge-conflicts`).

## Merge conflict markers — file list

_Fonte: `merge-conflicts-list.md`_

# Merge conflict markers — file list

Elenco dei file trovati contenenti marker di merge (<<<<<<<, >>>>>>>, .merge_file). Seguire la lista per assegnare task agli agenti.

## Lista (auto-generata)

- memory/MEMORY.md
- _bmad/bmm/4-implementation/bmad-create-story/stories/1-1-segnalazione-ui-ux-improvement.md
- laravel/Themes/Sixteen/public/manifest.json
- bashscripts/ai/wiki/concepts/modules-structure-rules.md#no-docs-archive-rule
- docs/wiki/index.md
- docs/wiki/log.md
- laravel/Themes/Sixteen/docs/wiki/index.md
- laravel/Themes/Sixteen/docs/wiki/log.md
- laravel/Modules/Lang/docs/module-analysis.md
- laravel/Modules/Lang/docs/translatable/json-content-translation.md
- laravel/Modules/Lang/docs/module.md
- laravel/Modules/Notify/docs/wiki/index.md
- laravel/Modules/Geo/resources/js/components/coordinate-picker-styles.js
- laravel/Modules/Geo/docs/wiki/index.md
- laravel/Modules/Geo/docs/wiki/log.md
- laravel/Modules/Geo/docs/wiki/AGENTS.md
- laravel/Modules/Project/docs/wiki/index.md
- laravel/Modules/Project/docs/wiki/log.md
- laravel/Modules/Project/docs/wiki/readme.md
- laravel/Modules/Xot/docs/phpstan-fixes.md
- laravel/Modules/Project/resources/views/filament/widgets/ticket-create-wizard.blade.php
- laravel/Modules/Xot/docs/phpstan-audit.md
- laravel/Modules/Xot/docs/filament-4-laraxot-e5a872.md
- laravel/Modules/Xot/docs/mcp-database-tools.md

## Divergenza: `merge-conflicts-list.md`

_Fonte: `wiki/integrations/_da-riconciliare/merge-conflicts-list.divergenza.md`_

# Divergenza: `merge-conflicts-list.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/merge-conflicts-list.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/merge-conflicts-list.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/merge-conflicts-list.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

## Merge conflict markers — file list

_Fonte: `wiki/integrations/_da-riconciliare/merge-conflicts-list.md`_

# Merge conflict markers — file list

Elenco dei file trovati contenenti marker di merge (<<<<<<<, >>>>>>>, .merge_file). Seguire la lista per assegnare task agli agenti.

## Lista (auto-generata)

- memory/MEMORY.md
- _bmad/bmm/4-implementation/bmad-create-story/stories/1-1-segnalazione-ui-ux-improvement.md
- laravel/Themes/Sixteen/public/manifest.json
- bashscripts/ai/wiki/concepts/modules-structure-rules.md#no-docs-archive-rule
- docs/wiki/index.md
- docs/wiki/log.md
- laravel/Themes/Sixteen/docs/wiki/index.md
- laravel/Themes/Sixteen/docs/wiki/log.md
- laravel/Modules/Lang/docs/module-analysis.md
- laravel/Modules/Lang/docs/translatable/json-content-translation.md
- laravel/Modules/Lang/docs/module.md
- laravel/Modules/Notify/docs/wiki/index.md
- laravel/Modules/Geo/resources/js/components/coordinate-picker-styles.js
- laravel/Modules/Geo/docs/wiki/index.md
- laravel/Modules/Geo/docs/wiki/log.md
- laravel/Modules/Geo/docs/wiki/AGENTS.md
- laravel/Modules/<nome progetto>/docs/wiki/index.md
- laravel/Modules/<nome progetto>/docs/wiki/log.md
- laravel/Modules/<nome progetto>/docs/wiki/readme.md
- laravel/Modules/Xot/docs/phpstan-fixes.md
- laravel/Modules/<nome progetto>/resources/views/filament/widgets/ticket-create-wizard.blade.php
- laravel/Modules/Project/docs/wiki/index.md
- laravel/Modules/Project/docs/wiki/log.md
- laravel/Modules/Project/docs/wiki/readme.md


---

## Fonte: `docs/wiki/topics/modelli-factory.md`

---
title: "Topic modelli-factory"
type: digest
status: active
qmd: "digest ceiling 100 modelli-factory"
---

# Topic modelli-factory

Sintesi automatica di 4 documenti (chiave `modelli-factory`).

## Analisi Modelli, Factory e Seeder - Modulo Lang

_Fonte: `modelli-factory-seeder-analisi.md`_

# Analisi Modelli, Factory e Seeder - Modulo Lang

## Panoramica
Questo documento analizza tutti i modelli del modulo Lang verificando la presenza di factory e seeder corrispondenti, identificando modelli non utilizzati nella business logic principale.

## Modelli Attivi e Business Logic

### Modelli Core Translation (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Translation** | ✅ TranslationFactory | ✅ LangDatabaseSeeder | Core - Traduzioni dinamiche |
| **TranslationFile** | ✅ TranslationFileFactory | ❌ | Core - File traduzioni |
| **Post** | ✅ PostFactory | ❌ | Content - Contenuti multilingua |

### Modelli Base (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **BaseModel** | ❌ | ❌ | Abstract - Non necessita factory/seeder |
| **BaseModelLang** | ❌ | ❌ | Abstract - Base modelli multilingua |
| **BaseMorphPivot** | ❌ | ❌ | Abstract - Non necessita factory/seeder |

## Modelli Obsoleti/Problematici

### File Duplicati/Backup
| File | Stato | Motivazione |
|------|-------|-------------|
| **post.php.fixed** | 🗑️ Backup | File backup da rimuovere |
| **Post.php.fixed** | 🗑️ Backup | File backup da rimuovere |

## Divergenza: `modelli_factory_seeder_analisi.md`

_Fonte: `wiki/integrations/_da-riconciliare/modelli-factory-seeder-analisi.divergenza.md`_

# Divergenza: `modelli_factory_seeder_analisi.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/modelli_factory_seeder_analisi.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/modelli-factory-seeder-analisi-2.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/modelli-factory-seeder-analisi-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

## Divergenza: `modelli_factory_seeder_analisi.md`

_Fonte: `wiki/integrations/_da-riconciliare/modelli-factory-seeder-analisi.divergenza.md`_

# Divergenza: `modelli_factory_seeder_analisi.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/modelli_factory_seeder_analisi.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/modelli-factory-seeder-analisi.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/modelli_factory_seeder_analisi.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

## Analisi Modelli, Factory e Seeder - Modulo Lang

_Fonte: `wiki/integrations/_da-riconciliare/modelli-factory-seeder-analisi.md`_

# Analisi Modelli, Factory e Seeder - Modulo Lang

## Panoramica
Questo documento analizza tutti i modelli del modulo Lang verificando la presenza di factory e seeder corrispondenti, identificando modelli non utilizzati nella business logic principale.

## Modelli Attivi e Business Logic

### Modelli Core Translation (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Translation** | ✅ TranslationFactory | ✅ LangDatabaseSeeder | Core - Traduzioni dinamiche |
| **TranslationFile** | ✅ TranslationFileFactory | ❌ | Core - File traduzioni |
| **Post** | ✅ PostFactory | ❌ | Content - Contenuti multilingua |

### Modelli Base (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **BaseModel** | ❌ | ❌ | Abstract - Non necessita factory/seeder |
| **BaseModelLang** | ❌ | ❌ | Abstract - Base modelli multilingua |
| **BaseMorphPivot** | ❌ | ❌ | Abstract - Non necessita factory/seeder |

## Modelli Obsoleti/Problematici

### File Duplicati/Backup
| File | Stato | Motivazione |
|------|-------|-------------|
| **post.php.fixed** | 🗑️ Backup | File backup da rimuovere |
| **Post.php.fixed** | 🗑️ Backup | File backup da rimuovere |

## Analisi Dettagliata Modelli


---

## Fonte: `docs/wiki/topics/on-demand.md`

---
title: "Topic on-demand"
type: digest
status: active
qmd: "digest ceiling 100 on-demand"
---

# Topic on-demand

Sintesi automatica di 3 documenti (chiave `on-demand`).

## Divergenza: `on-demand-pattern-3.md`

_Fonte: `wiki/integrations/_da-riconciliare/on-demand-pattern-2.divergenza.md`_

# Divergenza: `on-demand-pattern-3.md`

Questo file veniva da `on-demand-pattern-3.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/on-demand-pattern-2.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/on-demand-pattern-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

## Divergenza: `on-demand-pattern.md`

_Fonte: `wiki/integrations/_da-riconciliare/on-demand-pattern.divergenza.md`_

# Divergenza: `on-demand-pattern.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/on-demand-pattern.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/on-demand-pattern.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/on-demand-pattern.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

## On-Demand Pattern — Module **Lang**

_Fonte: `wiki/integrations/_da-riconciliare/on-demand-pattern.md`_

# On-Demand Pattern — Module **Lang**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../docs/wiki/rules/on-demand-pattern.md)

## Principio

Questo module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki** — ../../docs/wiki/
- ✅ **Caricati on-demand** — via trigger map o `qmd search`
- ❌ **NON pre-caricati** — mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione** — wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo** — Carico solo le regole pertinenti al task corrente
2. **Token efficient** — Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile** — Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile** — Una sola fonte di verità (wiki)

## Come Funziona

### Step-by-Step

\`\`\`bash
# 1. Identifico il trigger nel task
# 2. Consulto la trigger map globale
Read ../../docs/wiki/rules/00-TRIGGER_MAP.md


---

## Fonte: `docs/wiki/topics/purpose.md`

---
title: "Topic purpose"
type: digest
status: active
qmd: "digest ceiling 100 purpose"
---

# Topic purpose

Sintesi automatica di 3 documenti (chiave `purpose`).

## Scopo BMAD — Lang

_Fonte: `bmad/purpose.md`_

# Scopo BMAD — Lang

## Lo scopo in una frase

**Lang tiene fuori dal codice ogni parola che un utente legge: nessuna etichetta si scrive dentro una classe, si dichiara in un file di lingua.**

Il perché esteso (regola «niente `->label()`», chiave come ponte, direzioni di miglioramento) è nella SSoT del modulo: [../purpose.md](domain-07.md). Qui solo la sintesi BMAD e il confronto con il codice.

## Perché conta in una PA

I testi di un'applicazione pubblica li rivede chi non programma. Se l'etichetta vive nella classe, ogni correzione di una parola è una modifica di codice; se vive in un file di lingua, è una modifica di contenuto.

## Confini

- Lang **risolve e custodisce** le chiavi; il significato del testo è del modulo che lo usa.
- La scrittura dei file di lingua passa da `SaveTransAction`/`SaveArrayAction` (Xot), mai da codice di dominio.

## Stato del codice rispetto allo scopo (verificato 2026-11-16)

| Promessa | Stato | Evidenza |
|---|---|---|
| Etichette risolte da chiave | **mantenuta** | `LangServiceProvider.php:48-125` (`configureUsing` su Field, Entry, Section, Column, Action, Filter, Step) → `AutoLabelAction` |
| Testi modificabili senza toccare il codice | **mantenuta** | `TranslationFileResource` + `EditTranslationFile` → `SaveTransAction::persist` |
| Il salvataggio non rompe le pagine | **mantenuta** | `SaveTransAction.php:68-75`: file illeggibile non riscritto; scrittura automatica solo in `local` (`:33`) |
| Chiave mancante visibile e non persa | **p

## Lang — perche' esiste

_Fonte: `purpose.md`_

# Lang — perche' esiste

## Lo scopo in una frase

**Lang tiene fuori dal codice ogni parola che un utente legge: nessuna etichetta si
scrive dentro una classe, si dichiara in un file di lingua.**

## L'evidenza

- `LangBase`, `TranslationFile`: i file di traduzione sono **gestibili**, non solo
  presenti su disco.
- 14 Action, 1 Widget, 62 file PHP — e **704 documenti** in `docs/`.

Quel rapporto (62 file di codice, 704 di documentazione) e' il segnale piu' onesto del
modulo: il problema che risolve e' fatto di regole e convenzioni molto piu' che di
codice.

## La regola che genera tutto il resto

In questo progetto e' **vietato** usare `->label()`, `->placeholder()` e
`->helperText()` nelle classi Filament. Il testo si risolve per convenzione dalla
chiave del campo nel file di lingua del modulo.

Non e' pedanteria. Tre conseguenze concrete:

1. Un'etichetta scritta inline e' invisibile a chi cura le traduzioni.
2. La stessa cosa finisce chiamata in due modi in due schermate.
3. Nessuno puo' rivedere i testi senza toccare il codice — e in una PA i testi li
   rivede chi non programma.

## Lang — perche' esiste

_Fonte: `wiki/purpose.md`_

# Lang — perche' esiste

## Lo scopo in una frase

**Lang tiene fuori dal codice ogni parola che un utente legge: nessuna etichetta si
scrive dentro una classe, si dichiara in un file di lingua.**

## L'evidenza

- `LangBase`, `TranslationFile`: i file di traduzione sono **gestibili**, non solo
  presenti su disco.
- 14 Action, 1 Widget, 62 file PHP — e **704 documenti** in `docs/`.

Quel rapporto (62 file di codice, 704 di documentazione) e' il segnale piu' onesto del
modulo: il problema che risolve e' fatto di regole e convenzioni molto piu' che di
codice.

## La regola che genera tutto il resto

In questo progetto e' **vietato** usare `->label()`, `->placeholder()` e
`->helperText()` nelle classi Filament. Il testo si risolve per convenzione dalla
chiave del campo nel file di lingua del modulo.

Non e' pedanteria. Tre conseguenze concrete:

1. Un'etichetta scritta inline e' invisibile a chi cura le traduzioni.
2. La stessa cosa finisce chiamata in due modi in due schermate.
3. Nessuno puo' rivedere i testi senza toccare il codice — e in una PA i testi li
   rivede chi non programma.


---

## Fonte: `docs/wiki/topics/quick-reference.md`

---
title: "Topic quick-reference"
type: digest
status: active
qmd: "digest ceiling 100 quick-reference"
---

# Topic quick-reference

Sintesi automatica di 3 documenti (chiave `quick-reference`).

## Lang — quick reference

_Fonte: `bmad/quick-reference.md`_

# Lang — quick reference

> **SUMMARY**: riferimento rapido per lo sviluppo su `Modules\Lang`:
> modelli, action traduzione, adapter, resource Filament, widget e config.
> Tutto derivato da file reali del modulo.

## Namespace e providers

- Namespace: `Modules\Lang`
- Provider principale: `Modules\Lang\Providers\LangServiceProvider`
  (`app/Providers/LangServiceProvider.php:25`, estende `XotBaseServiceProvider`)

## Modelli principali

| Modello | File | Estende | Tabella |
|---|---|---|---|
| `LanguageLine` | `app/Models/LanguageLine.php` | `BaseModel` | `language_lines` |
| `Translation` | `app/Models/Translation.php` | `BaseModel` | `translations` |
| `TranslationFile` | `app/Models/TranslationFile.php` | `BaseModel` | — |
| `Post` | `app/Models/Post.php` | `BaseModel` | `posts` |
| `BaseModel` | `app/Models/BaseModel.php` | `XotBaseModel` | — |
| `BaseModelLang` | `app/Models/BaseModelLang.php` | `BaseModel` | — |
| `BaseMorphPivot` | `app/Models/BaseMorphPivot.php` | — | — |

## Traits modello

| Trait | File |
|---|---|
| `HasStrictTranslations` | `app/Models/Traits/HasStrictTranslations.php` |

## Guida Rapida alle Traduzioni

_Fonte: `quick-reference.md`_

# Guida Rapida alle Traduzioni

## Struttura Base

```
lang/
├── it/                 # Traduzioni in italiano
│   ├── auth.php        # Testi di autenticazione
│   ├── validation.php  # Messaggi di validazione
│   └── modules/        # Moduli personalizzati
│       ├── patient.php
│       └── doctor.php
└── en/                 # Traduzioni in inglese
    └── ...
```

## Utilizzo Base

### Nei File Blade
```blade
{{ __('Benvenuto, :name', ['name' => $user->name]) }}

{{ __('patient.profile.title') }}
```

### Nei Controller/Classi PHP
```php
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;

## Guida Rapida alle Traduzioni

_Fonte: `wiki/integrations/_da-riconciliare/quick-reference.md`_

# Guida Rapida alle Traduzioni

## Struttura Base

```
lang/
├── it/                 # Traduzioni in italiano
│   ├── auth.php        # Testi di autenticazione
│   ├── validation.php  # Messaggi di validazione
│   └── modules/        # Moduli personalizzati
│       ├── patient.php
│       └── doctor.php
└── en/                 # Traduzioni in inglese
    └── ...
```

## Utilizzo Base

### Nei File Blade
```blade
{{ __('Benvenuto, :name', ['name' => $user->name]) }}

{{ __('patient.profile.title') }}
```

### Nei Controller/Classi PHP
```php
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;


---

## Fonte: `docs/wiki/topics/readme.md`

---
title: "Topic readme"
type: digest
status: active
qmd: "digest ceiling 100 readme"
---

# Topic readme

Sintesi automatica di 3 documenti (chiave `readme`).

## Graphify Knowledge Graph

_Fonte: `graphify/readme.md`_

# Graphify Knowledge Graph

## Overview

This directory contains the knowledge graph for the **Lang** module, generated using [Graphify](https://graphify.dev/). The graph provides a comprehensive visualization of code dependencies, architecture, and relationships within the module.

## Quick Start

### View the Graph

1. **Open in Graphify Visualizer**
   ```bash
   cd graphify-out
   graphify visualize .
   ```

2. **Analyze Graph Statistics**
   - **Nodes**: 658 (code entities: classes, functions, types)
   - **Edges**: 857 (dependencies and relationships)
   - **Communities**: 116 (logical clusters of related code)

### Key Files

- **graph.json** — Full knowledge graph in JSON format
- **.graphify_analysis.json** — Analysis metadata and statistics
- **GRAPH_REPORT.md** — Generated community names and cluster analysis

## Graph Interpretation

## LLM Wiki Outputs

_Fonte: `outputs/readme.md`_

# LLM Wiki Outputs

Persistent answers, research reports, and generated summaries derived from this package wiki belong here.

Outputs should cite the wiki or raw files they used, so later agents can audit the reasoning.

## readme

_Fonte: `wiki/_integration/readme.md`_

# readme

<!-- Contenuto migrato da _docs/readme.txt -->

https://github.com/dimsav/laravel-translatable

https://github.com/Astrotomic/laravel-translatable !!

https://github.com/spatie/laravel-translatable

https://blog.quickadminpanel.com/10-best-laravel-packages-for-multi-language-translations/


---

## Fonte: `docs/wiki/topics/static-text.md`

---
title: "Topic static-text"
type: digest
status: active
qmd: "digest ceiling 100 static-text"
---

# Topic static-text

Sintesi automatica di 3 documenti (chiave `static-text`).

## Traduzione di Testi Statici in Laravel

_Fonte: `static-text-translation.md`_

# Traduzione di Testi Statici in Laravel

## Introduzione

La traduzione di testi statici in Laravel può essere gestita utilizzando due approcci principali: file PHP e file JSON. Questa documentazione, basata sul corso di Laravel Daily, analizza entrambi i metodi, evidenziando vantaggi e svantaggi, e propone un'implementazione per il progetto `<nome progetto>`.

## Opzioni di Archiviazione delle Traduzioni

### File PHP

I file PHP sono stati il metodo predefinito per lungo tempo. Le traduzioni sono organizzate in file separati per lingua e funzionalità.

**Esempio**:
In un file Blade come `resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `/var/www/html/<nome progetto>/laravel/resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `/var/www/html/<nome progetto>/laravel/resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `/var/www/html/<nome progetto>/laravel/resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `/var/www/html/<nome progetto>/laravel/resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `resources/views/auth/register.blade.php`, potremmo avere:
In un file Blade come `resources/views/auth/register.blade.php`, potremmo avere:
```php
<!-- Nome -->
<div>
    <x-input-label for="name" :value="__('auth.register.name')" />
    <x-text-input id="name" cla

## Divergenza: `static-text-translation-2.md`

_Fonte: `wiki/integrations/_da-riconciliare/static-text-translation.divergenza.md`_

# Divergenza: `static-text-translation-2.md`

Questo file veniva da `../../../static-text-translation-2.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/static-text-translation-2.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/static-text-translation-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

## Traduzione di Testi Statici in Laravel

_Fonte: `wiki/integrations/_da-riconciliare/static-text-translation.md`_

# Traduzione di Testi Statici in Laravel

## Introduzione

La traduzione di testi statici in Laravel può essere gestita utilizzando due approcci principali: file PHP e file JSON. Questa documentazione, basata sul corso di Laravel Daily, analizza entrambi i metodi, evidenziando vantaggi e svantaggi, e propone un'implementazione per il progetto `<nome progetto>corrente`.

## Opzioni di Archiviazione delle Traduzioni

### File PHP

I file PHP sono stati il metodo predefinito per lungo tempo. Le traduzioni sono organizzate in file separati per lingua e funzionalità.

**Esempio**:
In un file Blade come `[project-root]/laravel/resources/views/auth/register.blade.php`, potremmo avere:
```php
<!-- Nome -->
<div>
    <x-input-label for="name" :value="__('auth.register.name')" />
    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>
```

La traduzione corrispondente sarebbe in `[project-root]/laravel/lang/it/auth.php`:
```php
return [
    'register' => [
        'name' => 'Nome',
        'email' => 'Email',
        // ...


---

## Fonte: `docs/wiki/topics/translation-files.md`

---
title: "Topic translation-files"
type: digest
status: active
qmd: "digest ceiling 100 translation-files"
---

# Topic translation-files

Sintesi automatica di 3 documenti (chiave `translation-files`).

## Aggiornamento File di Traduzione - Gennaio 2025

_Fonte: `translation-files-update-conflict-67b1d4.md`_

# Aggiornamento File di Traduzione - Gennaio 2025

## Data Aggiornamento
2025-01-27
[DATE]

## File Modificati

### 1. `Modules/Notify/lang/it/test_smtp.php`
### 2. `Modules/Notify/lang/it/send_email.php`
### 3. `Modules/Lang/lang/it/lang_service.php`

## Modifiche Apportate

### 1. Sintassi Array Moderna
- **Prima**: Utilizzo di `array()` syntax
- **Dopo**: Utilizzo di sintassi array breve `[]`
- **Motivazione**: Conformità alle best practice Laraxot e PSR-12

### 2. Dichiarazione Strict Types
- **Aggiunto**: `declare(strict_types=1);` all'inizio di tutti i file
- **Motivazione**: Tipizzazione rigorosa per PHPStan livello 9+

### 3. Risoluzione Conflitti di Merge
- **Risolti**: Tutti i conflitti di merge non risolti
- **Migliorato**: Struttura coerente e pulita

### 4. Rimozione Duplicazioni e Campi Vuoti
- **Rimossi**: Campi `helper_text` e `description` vuoti

## Aggiornamento File di Traduzione - Gennaio 2025

_Fonte: `translation-files-update.md`_

# Aggiornamento File di Traduzione - Gennaio 2025

## Data Aggiornamento
2025-01-27

## File Modificati

### 1. `Modules/Notify/lang/it/test_smtp.php`
### 2. `Modules/Notify/lang/it/send_email.php`
### 3. `Modules/Lang/lang/it/lang_service.php`

## Modifiche Apportate

### 1. Sintassi Array Moderna
- **Prima**: Utilizzo di `array()` syntax
- **Dopo**: Utilizzo di sintassi array breve `[]`
- **Motivazione**: Conformità alle best practice Laraxot e PSR-12

### 2. Dichiarazione Strict Types
- **Aggiunto**: `declare(strict_types=1);` all'inizio di tutti i file
- **Motivazione**: Tipizzazione rigorosa per PHPStan livello 9+

### 3. Risoluzione Conflitti di Merge
- **Risolti**: Tutti i conflitti di merge non risolti
- **Migliorato**: Struttura coerente e pulita

### 4. Rimozione Duplicazioni e Campi Vuoti
- **Rimossi**: Campi `helper_text` e `description` vuoti
- **Rimossi**: Campi di test duplicati (`test`, `test_date`, `outcome`, `action`)
- **Migliorato**: Testi dei campi duplicati con etichette più specifiche

## Aggiornamento File di Traduzione - Gennaio 2025

_Fonte: `wiki/integrations/_da-riconciliare/translation-files-update.md`_

# Aggiornamento File di Traduzione - Gennaio 2025

## Data Aggiornamento
2025-01-27

## File Modificati

### 1. `Modules/Notify/lang/it/test_smtp.php`
### 2. `Modules/Notify/lang/it/send_email.php`
### 3. `Modules/Lang/lang/it/lang_service.php`

## Modifiche Apportate

### 1. Sintassi Array Moderna
- **Prima**: Utilizzo di `array()` syntax
- **Dopo**: Utilizzo di sintassi array breve `[]`
- **Motivazione**: Conformità alle best practice Laraxot e PSR-12

### 2. Dichiarazione Strict Types
- **Aggiunto**: `declare(strict_types=1);` all'inizio di tutti i file
- **Motivazione**: Tipizzazione rigorosa per PHPStan livello 9+

### 3. Risoluzione Conflitti di Merge
- **Risolti**: Tutti i conflitti di merge non risolti 
- **Migliorato**: Struttura coerente e pulita

### 4. Rimozione Duplicazioni e Campi Vuoti
- **Rimossi**: Campi `helper_text` e `description` vuoti
- **Rimossi**: Campi di test duplicati (`test`, `test_date`, `outcome`, `action`)


---

## Fonte: `docs/wiki/topics/working-with.md`

---
title: "Topic working-with"
type: digest
status: active
qmd: "digest ceiling 100 working-with"
---

# Topic working-with

Sintesi automatica di 3 documenti (chiave `working-with`).

## Divergenza: `working-with-locales-2.md`

_Fonte: `wiki/integrations/_da-riconciliare/working-with-locales.divergenza.md`_

# Divergenza: `working-with-locales-2.md`

Questo file veniva da `../../../working-with-locales-2.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/working-with-locales-2.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/working-with-locales-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

## Gestione delle Lingue (Locales) in Laravel

_Fonte: `wiki/integrations/_da-riconciliare/working-with-locales.md`_

# Gestione delle Lingue (Locales) in Laravel

## Introduzione

In Laravel, la gestione delle lingue (locales) è fondamentale per determinare quale lingua utilizzare per le traduzioni. Ogni progetto Laravel ha una lingua predefinita e una di fallback. Questa documentazione, basata sul corso di Laravel Daily, esplora come configurare queste impostazioni e propone modifiche per il progetto `<nome progetto>corrente`.

## Configurazione della Lingua Predefinita

Per impostare la lingua predefinita dell'applicazione, modificare il file `config/app.php`:

```php
'locale' => 'it',
// Deve corrispondere al nome della cartella in `lang/FOLDER` o al nome del file `lang/KEY.json`.
```

Questa sarà la lingua predefinita per tutti gli utenti dell'applicazione. È importante non lasciare il valore predefinito 'en' se l'applicazione è destinata a un pubblico con una lingua diversa.

## Configurazione della Lingua di Fallback

La lingua di fallback viene utilizzata quando una traduzione non è disponibile nella lingua predefinita. Configurarla in `config/app.php`:

```php
'fallback_locale' => 'en',
```

Quando una traduzione manca nella lingua predefinita, Laravel cercherà la traduzione nella lingua di fallback. Ad esempio, se la lingua predefinita è 'it' e manca una traduzione per 'register', Laravel utilizzerà la traduzione da `lang/en/auth.php`:

```php
return [
    // ...

## Gestione delle Lingue (Locales) in Laravel

_Fonte: `working-with-locales.md`_

# Gestione delle Lingue (Locales) in Laravel

## Introduzione

In Laravel, la gestione delle lingue (locales) è fondamentale per determinare quale lingua utilizzare per le traduzioni. Ogni progetto Laravel ha una lingua predefinita e una di fallback. Questa documentazione, basata sul corso di Laravel Daily, esplora come configurare queste impostazioni e propone modifiche per il progetto `<nome progetto>`.

## Configurazione della Lingua Predefinita

Per impostare la lingua predefinita dell'applicazione, modificare il file `config/app.php`:

```php
'locale' => 'it',
// Deve corrispondere al nome della cartella in `lang/FOLDER` o al nome del file `lang/KEY.json`.
```

Questa sarà la lingua predefinita per tutti gli utenti dell'applicazione. È importante non lasciare il valore predefinito 'en' se l'applicazione è destinata a un pubblico con una lingua diversa.

## Configurazione della Lingua di Fallback

La lingua di fallback viene utilizzata quando una traduzione non è disponibile nella lingua predefinita. Configurarla in `config/app.php`:

```php
'fallback_locale' => 'en',
```

Quando una traduzione manca nella lingua predefinita, Laravel cercherà la traduzione nella lingua di fallback. Ad esempio, se la lingua predefinita è 'it' e manca una traduzione per 'register', Laravel utilizzerà la traduzione da `lang/en/auth.php`:

```php
return [
    // ...
