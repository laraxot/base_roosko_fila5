---
title: "Lang · Architettura"
type: reference
qmd: "Lang Architettura indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Lang · Architettura

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Lang: alias ARCHITECTURE (UPPERCASE)](#architecture-8f6366fd8e) · `ARCHITECTURE.md`
- [MIGRATIONS — puntatore legacy](#migrations-cb9d5b8565) · `MIGRATIONS.md`
- [On-Demand Pattern: Module Lang](#on-demand-pattern-f9bad3ffd7) · `ON-DEMAND-PATTERN.md`
- [AutoLabel Flow - Analisi Completa del Flusso](#autolabel-flow-complete-b29fab0fd3) · `architecture/autolabel-flow-complete.md`
- [Modulo Lang](#structure-21124eb80b) · `architecture/structure.md`
- [Struttura Completa dei Campi di Traduzione - Standard Laraxot  nome progetto](#translation-field-structure-complete-5263cb00a1) · `architecture/translation-field-structure-complete.md`
- [Struttura Espansa per File di Traduzione - Progetto  nome progetto](#translation-structure-expanded-999d11a904) · `architecture/translation-structure-expanded.md`
- [Architectural Rules & Guidelines](#architecture-rules-0166b43811) · `architecture-rules.md`
- [Risoluzione Conflitto AutoLabelAction](#conflict-resolution-autolabelaction-baa1f111d3) · `conflict-resolution-autolabelaction.md`
- [Risoluzione Conflitto ReadTranslationFileAction](#conflict-resolution-readtranslationfileaction-d97ac9508f) · `conflict-resolution-readtranslationfileaction.md`
- [Risoluzione Conflitto WriteTranslationFileAction](#conflict-resolution-writetranslationfileaction-094d11f1fa) · `conflict-resolution-writetranslationfileaction.md`
- [Risoluzione Conflitto AutoLabelAction](#conflict-resolution-autolabelaction-86b03c421a) · `conflict_resolution_autolabelaction.md`
- [Risoluzione Conflitto ReadTranslationFileAction](#conflict-resolution-readtranslationfileaction-0dbf7035ab) · `conflict_resolution_readtranslationfileaction.md`
- [Risoluzione Conflitto WriteTranslationFileAction](#conflict-resolution-writetranslationfileaction-adbd99e7a7) · `conflict_resolution_writetranslationfileaction.md`
- [Risoluzione Conflitto nel Modello Translation](#translation-model-resolution-82dad69048) · `conflicts/translation-model-resolution.md`
- [Correzioni Pattern '.navigation' - Gennaio 2025](#correzioni-navigation-pattern-2025-f275795834) · `correzioni-navigation-pattern-2025.md`
- [Correzioni Pattern '.navigation' - Gennaio 2025](#correzioni-navigation-pattern-a122e9f5de) · `correzioni-navigation-pattern.md`
- [Enum Translation Pattern - Implementazione Regola Critica](#enum-translation-pattern-implementation-d851021b28) · `enum-translation-pattern-implementation-.md`
- [Enum Translation Pattern - Implementazione Regola Critica](#enum-translation-pattern-implementation-implementazione-rego-5d7ea49b5e) · `enum-translation-pattern-implementation-implementazione-regola-critica.md`
- [Enum Translation Pattern - Implementazione Regola Critica](#enum-translation-pattern-implementation-e34d1e5c47) · `enum-translation-pattern-implementation.md`
- [Enum Translation Pattern - Regola Critica](#enum-translation-pattern-8ff930a277) · `enum-translation-pattern.md`
- [Fix Errore Sintassi TransArrayAction](#fixes-syntax-error-transarrayaction-f3d5ba88c3) · `fixes-syntax-error-transarrayaction.md`
- [Fix Errore Sintassi TransArrayAction](#fixes-syntax-transarrayaction-b78a8e03ad) · `fixes-syntax-transarrayaction.md`
- [ide helper sushi pattern](#ide-helper-sushi-pattern-e62deab3cf) · `ide-helper-sushi-pattern.md`
- [Best Practices per le Migrazioni - Modulo Lang](#migration-best-practices-becb589147) · `migration-best-practices.md`
- [Correzioni Migrazione - Modulo Lang](#migration-corrections-summary-108348ef71) · `migration-corrections-summary.md`
- [Correzioni Migrazione - Modulo Lang](#migration-corrections-sumy-d37c3a6cf9) · `migration-corrections-sumy.md`
- [Correzioni Migrazione - Modulo Lang](#migration-corrections-49158275f0) · `migration-corrections.md`
- [Migration patterns — puntatore canonico Lang](#migration-patterns-737c68f22d) · `migration-patterns.md`
- [Best Practices per le Migrazioni - Modulo Lang](#migration-best-practices-1dc75c8877) · `migration_best_practices.md`
- [Correzioni Migrazione - Modulo Lang](#migration-corrections-summary-9826aab01c) · `migration_corrections_summary.md`
- [Migration patterns — puntatore storico](#migration-patterns-4f62f6b483) · `migration_patterns.md`
- [migrations](#migrations-e1c370534d) · `migrations.md`
- [Model/Factory/Seeder Audit](#model-factory-seeder-bec6ea8dce) · `model-factory-seeder.md`
- [Model Translations in `saluteora`](#model-translations-2ccb2b831e) · `model_translations.md`
- [Analisi Modelli, Factory e Seeder - Modulo Lang](#modelli-factory-seeder-analisi-b248e73702) · `modelli-factory-seeder-analisi.md`
- [Analisi Modelli, Factory e Seeder - Modulo Lang](#modelli-factory-seeder-analisi-c46c4fa77f) · `modelli_factory_seeder_analisi.md`
- [Analisi Modelli, Factory e Seeder - Modulo Lang](#models-factory-seeder-analysis-54cbe33bc4) · `models-factory-seeder-analysis.md`
- [Analisi Modelli, Factory e Seeder - Modulo Lang](#models-factory-seeder-f1030d4238) · `models-factory-seeder.md`
- [Correzioni Pattern '.navigation' - Gennaio 2025](#navigation-pattern-corrections-86ba49d92a) · `navigation-pattern-corrections.md`
- [NestedSet Migration Best Practices - Lang Module](#nestedset-migration-best-practices-fa92d045a3) · `nestedset-migration-best-practices.md`
- [On-Demand Pattern: Module Lang](#on-demand-pattern-1df90351a0) · `on-demand-pattern.md`
- [Queueable Actions: Lang Module](#queueable-actions-c2ff2aa791) · `queueable-actions.md`
- [AutoLabel Flow - Analisi Completa del Flusso](#autolabel-flow-complete-8664b76570) · `wiki/architecture/autolabel-flow-complete.md`
- [Struttura dei metodi del modello Post](#model-trait-inventory-907349f728) · `wiki/architecture/model-trait-inventory.md`
- [Modulo Lang](#structure-79b465e5df) · `wiki/architecture/structure.md`
- [Struttura Completa dei Campi di Traduzione - Standard Laraxot  nome progetto](#translation-field-structure-complete-0fe0e5989c) · `wiki/architecture/translation-field-structure-complete.md`
- [Struttura Espansa per File di Traduzione - Progetto  nome progetto](#translation-structure-expanded-be3723c5d7) · `wiki/architecture/translation-structure-expanded.md`
- [Architectural Rules & Guidelines](#architecture-rules-4d0dbdfda3) · `wiki/architecture-rules.md`
- [Lang Services → Actions](#lang-services-to-actions-bf9c85b963) · `wiki/concepts/lang-services-to-actions.md`
- [Path canonico migrazioni Lang](#migration-path-canonical-44ac5f43c5) · `wiki/concepts/migration-path-canonical.md`
- [no app/Support: business logic in QueueableAction](#no-app-support-queueable-actions-1051fd06fd) · `wiki/concepts/no-app-support-queueable-actions.md`
- [No Services / No Support: QueueableAction only](#no-services-no-support-queueable-actions-5a3c50107f) · `wiki/concepts/no-services-no-support-queueable-actions.md`
- [Translator: Adapter invece di Service](#translator-adapter-migration-167a5da403) · `wiki/concepts/translator-adapter-migration.md`
- [Divergenza da riconciliare: ON-DEMAND-PATTERN.md](#on-demand-pattern-divergenza-8c77df1310) · `wiki/integrations/_da-riconciliare/ON-DEMAND-PATTERN.DIVERGENZA.md`
- [On-Demand Pattern: Module Lang](#on-demand-pattern-c0e38ba040) · `wiki/integrations/_da-riconciliare/ON-DEMAND-PATTERN.md`
- [Enum Translation Pattern - Implementazione Regola Critica](#enum-translation-pattern-implementation-f7fa46c2d0) · `wiki/integrations/_da-riconciliare/enum-translation-pattern-implementation.md`
- [Divergenza da riconciliare: model_translations.md](#model-translations-divergenza-18741aa5cb) · `wiki/integrations/_da-riconciliare/model-translations.divergenza.md`
- [Divergenza da riconciliare: model_translations.md](#model-translations-divergenza-8cde3e64c8) · `wiki/integrations/_da-riconciliare/model_translations.DIVERGENZA.md`
- [Divergenza da riconciliare: model_translations.md](#model-translations-divergenza-70344c521b) · `wiki/integrations/_da-riconciliare/model_translations.divergenza.md`
- [Model Translations in ` nome progetto corrente`](#model-translations-225a96713c) · `wiki/integrations/_da-riconciliare/model_translations.md`
- [Divergenza da riconciliare: modelli_factory_seeder_analisi.md](#modelli-factory-seeder-analisi-divergenza-83a00fd386) · `wiki/integrations/_da-riconciliare/modelli-factory-seeder-analisi.divergenza.md`
- [Divergenza da riconciliare: modelli_factory_seeder_analisi.md](#modelli-factory-seeder-analisi-divergenza-805c59ef75) · `wiki/integrations/_da-riconciliare/modelli_factory_seeder_analisi.DIVERGENZA.md`
- [Divergenza da riconciliare: modelli_factory_seeder_analisi.md](#modelli-factory-seeder-analisi-divergenza-d6d65fe06e) · `wiki/integrations/_da-riconciliare/modelli_factory_seeder_analisi.divergenza.md`
- [Analisi Modelli, Factory e Seeder - Modulo Lang](#modelli-factory-seeder-analisi-9b72f8902c) · `wiki/integrations/_da-riconciliare/modelli_factory_seeder_analisi.md`
- [Divergenza da riconciliare: ON-DEMAND-PATTERN.md](#on-demand-pattern-divergenza-875989e189) · `wiki/integrations/_da-riconciliare/on-demand-pattern.divergenza.md`
- [On-Demand Pattern: Module Lang](#on-demand-pattern-8d986d4a41) · `wiki/integrations/_da-riconciliare/on-demand-pattern.md`

<a id="architecture-8f6366fd8e"></a>

## Lang: alias ARCHITECTURE (UPPERCASE)

Fonte `ARCHITECTURE.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Lang: alias ARCHITECTURE (UPPERCASE)"
type: alias
module: Lang
status: superseded
superseded_by: bmad/architecture.md
canonical: ./bmad/architecture.md
updated: 2026-10-20
qmd: "alias ARCHITECTURE uppercase lang verso bmad architecture"
tags: [docs, lang]
~~~

</details>

<!-- gateguard: rewrite existing UPPERCASE ARCHITECTURE.md as stub. Supersedes root draft; body fused in bmad/architecture.md. Linked from PRD.md. Why stub not new topic: Fix UPPERCASE md. User: "Fix UPPERCASE md except README in those trees if easy" -->

# Alias: ARCHITECTURE Lang

Canonico: [bmad/architecture.md](raccolta-storie-e-requisiti.md#architecture-93fb08bfac). Regole brevi: [architecture.md](../../architecture.md). Indice: [00-INDEX.md](./00-INDEX.md).


<a id="migrations-cb9d5b8565"></a>

## MIGRATIONS — puntatore legacy

Fonte `MIGRATIONS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "MIGRATIONS — puntatore legacy"
type: pointer
module: Lang
status: superseded
created: 2026-09-26
updated: 2026-11-05
tags: [migration, pointer, superseded]
qmd: "MIGRATIONS legacy Lang canonical migrations.md"
superseded_by: migrations.md
related:
  - ./migrations.md
~~~

</details>

# Migrazioni Lang

Documento storico mantenuto per compatibilità con i link esistenti. La matrice
aggiornata, i pattern XotBaseMigration e il naming dei file sono in
[migrations.md](raccolta-architettura.md#migrations-e1c370534d). La regola condivisa è posseduta da
[Xot](../../../../Xot/docs/wiki/reference/raccolta-architettura.md#migration-filename-from-model-name-a7d2ce613a).


<a id="on-demand-pattern-f9bad3ffd7"></a>

## On-Demand Pattern: Module Lang

Fonte `ON-DEMAND-PATTERN.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ON DEMAND PATTERN"
issues: []
discussions: []
title: "On-Demand Pattern: Module Lang"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [on-demand, pattern, wiki, qmd]
related:
  - ../../../../docs/wiki/rules/on-demand-pattern.md
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
  - ../../../../docs/wiki/rules/on-demand-pattern.md
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: superseded
superseded_by: on-demand-pattern.md
~~~

</details>

# On-Demand Pattern: Module **Lang**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../../../docs/wiki/rules/on-demand-pattern.md)
**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../../../docs/wiki/rules/on-demand-pattern.md)

## Principio

Questo module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki**: ../../docs/wiki/
- ✅ **Caricati on-demand**: via trigger map o `qmd search`
- ❌ **NON pre-caricati**: mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione**: wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo**: Carico solo le regole pertinenti al task corrente
2. **Token efficient**: Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile**: Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile**: Una sola fonte di verità (wiki)

## Come Funziona

### Step-by-Step

\`\`\`bash
# 1. Identifico il trigger nel task
# 2. Consulto la trigger map globale
Read ../../docs/wiki/rules/00-TRIGGER_MAP.md

# 3. Carico on-demand la risorsa
Read docs/wiki/rules/<file>.md
# OPPURE
qmd search "<topic>"

# 4. Applico la regola/skill/command/memory
\`\`\`

### Local vs Global

- **Locali** → Usa `docs/wiki/<type>/<file>.md` (module-specific)
- **Globali** → Usa `../../docs/wiki/<type>/<file>.md` (project-wide)

## Struttura di Questo Module

\`\`\`
./laravel/Modules/Lang/docs/
└── wiki/                    # Knowledge base locale
    ├── rules/INDEX.md      # Indice rules modulo-specifiche
    ├── skills/INDEX.md     # Indice skills modulo-specifiche
    ├── commands/INDEX.md   # Indici commands
    └── memories/INDEX.md   # Indice memories
\`\`\`

## Quick Reference

| Bisogno | Azione |
|---------|--------|
| Trigger map globale | `Read ../../docs/wiki/rules/00-TRIGGER_MAP.md` |
| Pattern on-demand | `Read ../../docs/wiki/rules/on-demand-pattern.md` |
| Ricerca locale | `qmd search "topic" -c lang` |
| Wiki locale | `Read ./laravel/Modules/Lang/docs/wiki/index.md` |

## Regole Critiche per Module

1. **Nessun bootstrap pesante**: Non elencare rules in AGENTS.md o CLAUDE.md
2. **Carica only what you need**: Ogni task carica max 3-5 file
3. **Mantieni la wiki aggiornata**: Dopo ogni task, aggiorna ./laravel/Modules/Lang/docs/wiki/log.md
4. **Rispetta la trigger map**: Se esiste, usala; altrimenti usa qmd search

## Riferimenti

- [Global On-Demand Pattern](../../../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Global On-Demand Pattern](../../../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](../index.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*


<a id="autolabel-flow-complete-b29fab0fd3"></a>

## AutoLabel Flow - Analisi Completa del Flusso

Fonte `architecture/autolabel-flow-complete.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "AutoLabel Flow - Analisi Completa del Flusso"
module: "Lang"
type: concept
tags: [test, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "test 1"
related:
  - "../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# AutoLabel Flow - Analisi Completa del Flusso

**Data**: 2026-01-09
**Data**: 2026-01-09
**Tipo**: Documentazione Tecnica Approfondita
**Audience**: Sviluppatori che devono comprendere il meccanismo interno

---

## 📋 Indice

1. [Overview](#overview)
2. [Flusso Step-by-Step](#flusso-step-by-step)
3. [Componenti Coinvolti](#componenti-coinvolti)
4. [Esempio Pratico Completo](#esempio-pratico-completo)
5. [Edge Cases e Fallback](#edge-cases-e-fallback)
6. [Performance e Caching](#performance-e-caching)

---

## Overview

Il sistema AutoLabel intercetta OGNI componente Filament creato e:
1. Estrae il backtrace per identificare la classe che lo ha creato
2. Genera una chiave di traduzione strutturata
3. Cerca la traduzione nei file del modulo
4. Se mancante, la crea automaticamente
5. Applica la traduzione al componente

**Tutto questo avviene AUTOMATICAMENTE, senza intervento dello sviluppatore.**

---

## Flusso Step-by-Step

### Step 1: Registrazione Interceptor

**File**: `LangServiceProvider.php` (boot method)

```php
public function boot(): void
{
    parent::boot();

    // Registra interceptor per Field
    Field::configureUsing(function (Field $component) {
        // label
        $component = app(AutoLabelAction::class)->execute($component);

        // validation messages (required, email, ecc.)
        $component = $this->setValidMessages($component);

        // placeholder
        $component = app(AutoLabelAction::class)->execute($component, 'placeholder');

        // helperText
        $component = app(AutoLabelAction::class)->execute($component, 'helperText');

        // description
        return app(AutoLabelAction::class)->execute($component, 'description');
    });

    // Registra interceptor per Section
    Section::configureUsing(function (Section $component) {
        $component = app(AutoLabelAction::class)->execute($component);
        return app(AutoLabelAction::class)->execute($component, 'heading');
    });

    // Registra interceptor per Column
    Column::configureUsing(function (Column $component) {
        $component = app(AutoLabelAction::class)->execute($component);
        return $component->wrapHeader()->verticallyAlignStart()->grow();
    });

    // Registra interceptor per Action
    Action::configureUsing(function (Action $component) {
        $component = app(AutoLabelAction::class)->execute($component);
        $component = app(AutoLabelAction::class)->execute($component, 'icon');
        return app(AutoLabelAction::class)->execute($component, 'tooltip');
    });
}
```

**Quando avviene**: All'avvio dell'applicazione, nel boot del ServiceProvider.

**Cosa fa**: Registra delle callback che Filament chiamerà per OGNI componente creato.

---

### Step 2: Intercettazione Componente

**Quando**: Ogni volta che viene creato un `TextInput::make('name')` o altro componente.

**File**: `AutoLabelAction.php` (execute method)

```php
public function execute(
    Field|BaseFilter|Column|Step|Action|Section $component,
    string $type = 'label'
): Field|BaseFilter|Column|Step|Action|Section
{
    // Il componente appena creato viene passato qui
    // $type indica quale attributo stiamo gestendo: label, placeholder, helperText, ecc.

    // Continua al passo successivo...
}
```

---

### Step 3: Estrazione Backtrace

**File**: `AutoLabelAction.php` (riga 31-60)

```php
// Ottiene il backtrace completo
$backtrace = debug_backtrace(DEBUG_BACKTRACE_PROVIDE_OBJECT, 10);

// Filtra per trovare la prima classe in Modules\ che ha creato il componente
$backtrace_slice = array_slice($backtrace, 3, 7);

$class = Arr::first($backtrace_slice, function ($item) use ($component) {
    if (! isset($item['object'])) {
        return false;
    }

    // Cerca classe che inizia con 'Modules\'
    if (Str::startsWith($item['object']::class, 'Modules\\')) {
        // Ma non il component stesso
        if (get_class($component) !== get_class($item['object'])) {
            return true;
        }
    }

    return false;
});
```

**Risultato esempio**:
```php
$class = [
    'object' => PageResource instance,
    'class' => 'Modules\Cms\Filament\Resources\PageResource',
    'function' => 'getFormSchema',
    ...
];
```

---

### Step 4: Generazione Namespace

**File**: `AutoLabelAction.php` (riga 62-68)

```php
if (is_array($class)) {
    $object_class = $class['object']::class;
    $trans_key = app(GetTransKeyAction::class)->execute($object_class);
} else {
    // Fallback se non trova classe
    $trans_key = 'lang::txt';
}
```

**File**: `GetTransKeyAction.php`

```php
public function execute(string $class = ''): string
{
    // Input: 'Modules\Cms\Filament\Resources\PageResource'

    $arr = explode('\\', $class);
    // ['Modules', 'Cms', 'Filament', 'Resources', 'PageResource']

    $module = $arr[1];  // 'Cms'
    $module_low = mb_strtolower($module);  // 'cms'

    $type = Str::singular($arr[count($arr) - 2]);  // 'Resource'
    $class_name = $arr[count($arr) - 1];  // 'PageResource'

    // Rimuove suffisso 'Resource'
    if (Str::endsWith($class_name, $type)) {
        $class_name = Str::beforeLast($class_name, $type);  // 'Page'
    }

    $class_snake = Str::of($class_name)->snake()->toString();  // 'page'

    return $module_low.'::'.$class_snake;  // 'cms::page'
}
```

**Risultato**: `'cms::page'`

---

### Step 5: Determinazione Tipo Componente

**File**: `AutoLabelAction.php` (riga 70-100)

```php
// Estrae il valore del componente (es: 'title' per TextInput::make('title'))
$val = null;

if ($component instanceof Step) {
    $val = $component->getId();  // Per wizard steps
    $label_tkey = $trans_key.'.steps.'.$val.'';
}

if ($label_tkey === null && $component instanceof Section) {
    // Section può avere heading
    $label_tkey = $trans_key.'.sections.'.$val.'';
}

if ($label_tkey === null && method_exists($component, 'getName')) {
    $val = $component->getName();  // 'title'

    // ← QUI È CRITICO: hardcoded '.fields.'
    $label_tkey = $trans_key.'.fields.'.$val.'';
    // Risultato: 'cms::page.fields.title'
}

if ($component instanceof Action) {
    $val = $component->getName();
    $label_tkey = $trans_key.'.actions.'.$val.'';
}
```

**Risultato esempio**: `'cms::page.fields.title'`

---

### Step 6: Aggiunta Attributo

**File**: `AutoLabelAction.php` (riga 133)

```php
// Aggiunge il tipo di attributo alla chiave
$label_key = $label_tkey.'.'.Str::snake($type);

// $type può essere: 'label', 'placeholder', 'helperText', 'description', 'tooltip'
// Str::snake('helperText') → 'helper_text'
```

**Risultato finale**:
```php
// Per label:
'cms::page.fields.title.label'

// Per placeholder:
'cms::page.fields.title.placeholder'

// Per helperText:
'cms::page.fields.title.helper_text'
```

---

### Step 7: Caricamento Traduzione

**File**: `AutoLabelAction.php` (riga 135-150)

```php
// Usa la funzione trans() di Laravel
$label = trans($label_key);

// Se la traduzione non esiste, trans() ritorna la chiave stessa
if (is_string($label) && $label_key === $label) {
    // Traduzione mancante → Salvala automaticamente
    app(SaveTransAction::class)->execute($label_key, $val);

    // Riprova a caricarla
    $label = trans($label_key);
}
```

**File**: `SaveTransAction.php` (per traduzioni mancanti)

```php
public function execute(string $key, int|string|array|Htmlable|null $data): void
{
    // Input: 'cms::page.fields.title.label', 'title'

    // 1. Determina il file da modificare
    $filename = app(GetTransPathAction::class)->execute($key);
    // Risultato: 'Modules/Cms/lang/it/fields.php'

    // 2. Carica il contenuto attuale
    if (! File::exists($filename)) {
        // Crea il file se non esiste
        app(SaveArrayAction::class)->execute([], $filename);
    }

    $cont = File::getRequire($filename);
    // Ottiene l'array da fields.php

    // 3. Estrae il path della chiave (rimuove namespace e nome file)
    $piece = implode('.', array_slice(explode('.', $key), 1));
    // 'cms::page.fields.title.label' → 'page.fields.title.label'
    // Ma poi rimuove 'fields' (nome file) → 'title.label'

    // 4. Imposta il valore nell'array
    Arr::set($cont, $piece, $data);
    // $cont['title']['label'] = 'title';

    // 5. Salva il file
    app(SaveArrayAction::class)->execute($cont, $filename);
}
```

**Risultato**: Se mancante, aggiunge in `fields.php`:
```php
'title' => [
    'label' => 'title',  // Valore fallback
],
```

---

### Step 8: Applicazione al Componente

**File**: `AutoLabelAction.php` (riga 152-160)

```php
// Applica la traduzione al componente
if (strip_tags($label) !== $label && in_array($type, ['helperText'])) {
    // Se contiene HTML (es: helperText con tag), usa HtmlString
    $component->{$type}(new HtmlString($label));
} else {
    // Altrimenti applica come stringa normale
    $component->{$type}($label);
}

return $component;
```

**Risultato**: Il componente ora ha il suo attributo impostato:
```php
// Prima:
TextInput::make('title')

// Dopo AutoLabelAction:
TextInput::make('title')->label('Titolo')->placeholder('Inserisci il titolo')
```

---

## Componenti Coinvolti

### 1. LangServiceProvider

**Ruolo**: Registra gli interceptor per ogni tipo di componente Filament

**File**: `Modules/Lang/app/Providers/LangServiceProvider.php`

**Metodi chiave**:
- `boot()`: Registrazione interceptor
- `registerFilamentLabel()`: Setup callback configureUsing
- `translatableComponents()`: Componenti custom aggiuntivi

---

### 2. AutoLabelAction

**Ruolo**: Core del sistema - gestisce l'intero flusso di auto-label

**File**: `Modules/Lang/app/Actions/Filament/AutoLabelAction.php`

**Metodi chiave**:
- `execute()`: Flusso principale
- Estrae backtrace
- Genera chiave traduzione
- Carica o crea traduzione
- Applica al componente

---

### 3. GetTransKeyAction

**Ruolo**: Genera il namespace della traduzione dal backtrace

**File**: `Modules/Xot/app/Actions/GetTransKeyAction.php`

**Input**: `'Modules\Cms\Filament\Resources\PageResource'`
**Output**: `'cms::page'`

**Logica**:
1. Estrae il nome del modulo (arr[1])
2. Estrae il nome della classe (ultimo elemento)
3. Rimuove il suffisso 'Resource', 'Widget', ecc.
4. Converte in snake_case
5. Combina: `{module}::{class}`

---

### 4. GetTransPathAction

**Ruolo**: Localizza il file di traduzione da modificare

**File**: `Modules/Lang/app/Actions/GetTransPathAction.php`

**Input**: `'cms::page.fields.title.label'`
**Output**: `'Modules/Cms/lang/it/fields.php'`

**Logica**:
1. Estrae namespace (`cms`)
2. Estrae nome file (primo elemento dopo `::` → `fields`)
3. Costruisce path: `Modules/{Module}/lang/{locale}/{file}.php`

---

### 5. SaveTransAction

**Ruolo**: Salva traduzioni mancanti automaticamente

**File**: `Modules/Lang/app/Actions/SaveTransAction.php`

**Input**:
- Chiave: `'cms::page.fields.title.label'`
- Valore: `'title'` (fallback)

**Output**: Aggiorna `fields.php` con la nuova chiave

**Logica**:
1. Localizza il file con GetTransPathAction
2. Carica contenuto attuale
3. Aggiunge chiave nidificata con Arr::set()
4. Salva il file aggiornato

---

### 6. TranslatorService

**Ruolo**: Traccia chiavi mancanti nel database

**File**: `Modules/Lang/app/Services/TranslatorService.php`

**Estende**: `Illuminate\Translation\Translator`

**Override**: `get()` method

**Logica**:
1. Chiama parent::get()
2. Se traduzione mancante (ritorna la chiave)
3. Crea record nel database Translation
4. Riprova con fallback

**Beneficio**: Visibilità completa sulle traduzioni mancanti tramite admin panel

---

## Esempio Pratico Completo

### Scenario: Creare PageResource nel modulo Cms

#### Step 1: Developer Scrive il Resource

```php
<?php
// File: Modules/Cms/app/Filament/Resources/PageResource.php

namespace Modules\Cms\Filament\Resources;

use Modules\Xot\Filament\Resources\XotBaseResource;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class PageResource extends XotBaseResource
{
    protected static ?string $model = Page::class;

    public function getFormSchema(): array
    {
        return [
            TextInput::make('title')->required(),
            TextInput::make('slug')->required(),
            Textarea::make('content'),
        ];
    }
}
```

**Nota**: Nessuna label definita!

---

#### Step 2: Filament Crea il Form

Quando l'utente visita la pagina, Filament esegue:
```php
$schema = PageResource::getFormSchema();
```

Questo crea 3 componenti:
1. `TextInput::make('title')`
2. `TextInput::make('slug')`
3. `Textarea::make('content')`

---

#### Step 3: AutoLabelAction Intercetta

Per ogni componente, Filament chiama:
```php
Field::configureUsing(function (Field $component) {
    return app(AutoLabelAction::class)->execute($component);
});
```

---

#### Step 4: Primo Campo 'title'

**AutoLabelAction riceve**: `TextInput` con name='title'

**Estrae backtrace**: Trova `PageResource`

**Genera namespace**: `'cms::page'` (da `GetTransKeyAction`)

**Determina tipo**: È un Field → usa `.fields.`

**Costruisce chiave**: `'cms::page.fields.title.label'`

**Cerca traduzione**: `trans('cms::page.fields.title.label')`

**Risultato iniziale**: Traduzione non esiste (ritorna la chiave)

**SaveTransAction**: Crea automaticamente in `Modules/Cms/lang/it/fields.php`:
```php
'title' => [
    'label' => 'title',  // Fallback
],
```

**Applica al componente**: `->label('title')`

---

#### Step 5: Developer Migliora la Traduzione

Developer apre `Modules/Cms/lang/it/fields.php` e migliora:
```php
<?php
declare(strict_types=1);

return [
    'title' => [
        'label' => 'Titolo',
        'placeholder' => 'Inserisci il titolo della pagina',
        'help' => 'Il titolo apparirà nell\'elenco',
    ],
    'slug' => [
        'label' => 'Slug',
        'placeholder' => 'slug-url-friendly',
        'help' => 'URL univoco per la pagina',
    ],
    'content' => [
        'label' => 'Contenuto',
        'placeholder' => 'Scrivi qui il contenuto...',
        'help' => 'Supporta Markdown',
    ],
];
```

---

#### Step 6: Refresh Pagina

Filament riesegue AutoLabelAction:

**Per 'title'**:
- Cerca: `trans('cms::page.fields.title.label')`
- Trova: `'Titolo'` ✅
- Applica: `->label('Titolo')`

**Per 'title' placeholder**:
- Cerca: `trans('cms::page.fields.title.placeholder')`
- Trova: `'Inserisci il titolo della pagina'` ✅
- Applica: `->placeholder('Inserisci il titolo della pagina')`

**Risultato finale**: Form completamente tradotto senza toccare il Resource!

---

## Edge Cases e Fallback

### Case 1: File fields.php Mancante

**Scenario**: Modulo nuovo, nessun file traduzione

**Comportamento**:
1. `GetTransPathAction` ritorna path: `Modules/NewModule/lang/it/fields.php`
2. `SaveTransAction` verifica con `File::exists()` → false
3. `SaveTransAction` crea il file vuoto
4. Aggiunge la prima chiave
5. Salva il file

**Risultato**: File creato automaticamente!

---

### Case 2: Struttura Nidificata Profonda

**Scenario**: Field nidificato come `author.email`

**Comportamento**:
```php
TextInput::make('author.email')

// AutoLabelAction genera:
'cms::page.fields.author.email.label'

// In fields.php cerca:
$translations['author']['email']['label']

// Se manca, SaveTransAction usa Arr::set():
Arr::set($cont, 'author.email.label', 'author.email');

// Risultato in fields.php:
'author' => [
    'email' => [
        'label' => 'author.email',
    ],
],
```

---

### Case 3: Componente Senza getName()

**Scenario**: Componente custom che non ha il metodo `getName()`

**Comportamento**:
```php
if ($label_tkey === null && method_exists($component, 'getName')) {
    // Salta questo blocco
}

// Fallback: usa 'lang::txt'
$trans_key = 'lang::txt';
```

**Risultato**: Cerca traduzione in modulo Lang generico

---

### Case 4: HTML in Traduzione

**Scenario**: helperText con tag HTML

```php
'content' => [
    'help' => 'Supporta <strong>Markdown</strong>',
],
```

**Comportamento**:
```php
$label = 'Supporta <strong>Markdown</strong>';

if (strip_tags($label) !== $label && in_array($type, ['helperText'])) {
    // Contiene HTML → Usa HtmlString per renderizzare
    $component->helperText(new HtmlString($label));
}
```

**Risultato**: HTML renderizzato correttamente

---

### Case 5: Traduzione Non Stringa

**Scenario**: Valore traduzione è array invece di stringa

```php
'title' => [
    'label' => ['it' => 'Titolo', 'en' => 'Title'],  // Array!
],
```

**Comportamento**:
```php
$label = trans('cms::page.fields.title.label');
// Risultato: ['it' => 'Titolo', 'en' => 'Title']

if (is_string($label) && $label_key === $label) {
    // Non è stringa → Salta
}

// Tenta di applicare array al componente
$component->label($label);
// Filament converte array in stringa → errore o fallback
```

**Soluzione**: Evitare array in traduzioni per label - usare solo stringhe

---

## Performance e Caching

### Caching Traduzioni

Laravel cached automaticamente le traduzioni:
```php
// config/cache.php
'stores' => [
    'translations' => [
        'driver' => 'file',
        'path' => storage_path('framework/cache/translations'),
    ],
],
```

**Lifetime**: Fino a `php artisan cache:clear`

---

### Optimizzazione Backtrace

Il backtrace può essere costoso:
```php
$backtrace = debug_backtrace(DEBUG_BACKTRACE_PROVIDE_OBJECT, 10);
//                           ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^   ^
//                           Fornisce oggetti, max 10 livelli
```

**Perché limitare a 10**: Bilancia tra trovare la classe giusta e performance

---

### Lazy Loading File Traduzione

Laravel carica file traduzione on-demand:
```php
$label = trans('cms::page.fields.title.label');
// Solo ora Laravel carica Modules/Cms/lang/it/fields.php
```

Non carica tutti i file all'avvio → Performance migliori

---

### SaveTransAction - Scrittura Minimale

Quando salva una nuova chiave:
```php
// Carica solo il file necessario
$cont = File::getRequire($filename);

// Modifica solo la chiave
Arr::set($cont, $piece, $data);

// Salva solo quel file
app(SaveArrayAction::class)->execute($cont, $filename);
```

Non tocca altri file → Performance ottimali

---

## Troubleshooting

### Issue 1: Label Non Appare

**Sintomi**: Campo form senza label

**Cause possibili**:
1. File `fields.php` mancante
2. Struttura nidificata errata
3. Cache traduzione vecchia
4. ServiceProvider non registrato

**Debug**:
```php
// 1. Verifica file esiste
ls Modules/{Module}/lang/it/fields.php

// 2. Verifica struttura
cat Modules/{Module}/lang/it/fields.php

// 3. Pulisci cache
php artisan cache:clear

// 4. Verifica provider registrato
php artisan about
```

---

### Issue 2: Label Sbagliata

**Sintomi**: Label mostra valore errato o chiave

**Cause possibili**:
1. Chiave nidificata errata in fields.php
2. Namespace sbagliato (modulo errato)
3. Cache vecchia

**Debug**:
```php
// 1. Traccia chiave generata
dd(trans('cms::page.fields.title.label'));

// 2. Controlla namespace
// In AutoLabelAction, aggiungi:
dd($trans_key);  // Dovrebbe essere 'cms::page'

// 3. Pulisci cache
php artisan cache:clear
php artisan config:clear
```

---

### Issue 3: Traduzioni Non Salvate

**Sintomi**: SaveTransAction non crea/aggiorna fields.php

**Cause possibili**:
1. Permessi file/directory
2. Directory `lang/` mancante
3. SaveArrayAction failure

**Debug**:
```bash
# 1. Verifica permessi
ls -la Modules/{Module}/lang/it/

# 2. Crea directory se manca
mkdir -p Modules/{Module}/lang/it/

# 3. Test manuale SaveTransAction
php artisan tinker
>>> app(\Modules\Lang\app\Actions\SaveTransAction::class)
    ->execute('cms::page.fields.test.label', 'Test');
```

---

## Conclusione

Il sistema AutoLabel è un **meccanismo sofisticato ma elegante** che:

1. ✅ **Elimina boilerplate** - Zero label hardcoded
2. ✅ **Auto-discovery** - Trova automaticamente il modulo
3. ✅ **Auto-creation** - Crea traduzioni mancanti
4. ✅ **Flessibile** - Supporta nesting, HTML, fallback
5. ✅ **Performante** - Caching, lazy loading, scrittura minimale
6. ✅ **Tracciabile** - Database tracking chiavi mancanti

**Il file `fields.php` è il cuore del sistema** - contiene la struttura gerarchica che AutoLabel cerca per ogni campo.

**Senza `fields.php`, il sistema fallisce completamente.**

---

**Versione**: 1.0
**Data**: 2026-01-09
**Data**: 2026-01-09
**Autore**: System Architect
**Ultima Revisione**: 2026-01-09


<a id="structure-21124eb80b"></a>

## Modulo Lang

Fonte `architecture/structure.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Modulo Lang"
module: "Lang"
type: concept
tags: [test, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "test 1"
related:
  - "../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Modulo Lang

Data: 2025-04-23 19:09:56

## Informazioni generali

- **Namespace principale**: Modules\\Lang
Modules\\Lang\\Database\\Factories
Modules\\Lang\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_lang_fila5
Marco Sottana
- **Dipendenze**: mcamara/laravel-localization ^2.2 spatie/laravel-sluggable * repositories type path url ../Xot type path url ../Tenant type path url ../UI autoload psr-4
- **Totale file PHP**: 103
- **Totale classi/interfacce**: 50

## Struttura delle directory

```

.git
.git/branches
.git/hooks
.git/info
.git/logs
.git/logs/refs
.git/logs/refs/heads
.git/logs/refs/remotes
.git/logs/refs/remotes/aurmich
.git/objects
.git/objects/00
.git/objects/01
.git/objects/02
.git/objects/03
.git/objects/04
.git/objects/06
.git/objects/08
.git/objects/0b
.git/objects/0c
.git/objects/0d
.git/objects/0e
.git/objects/0f
.git/objects/10
.git/objects/11
.git/objects/12
.git/objects/13
.git/objects/14
.git/objects/15
.git/objects/16
.git/objects/17
.git/objects/18
.git/objects/19
.git/objects/1a
.git/objects/1b
.git/objects/1c
.git/objects/1d
.git/objects/1e
.git/objects/1f
.git/objects/20
.git/objects/21
.git/objects/22
.git/objects/23
.git/objects/24
.git/objects/25
.git/objects/26
.git/objects/27
.git/objects/28
.git/objects/29
.git/objects/2a
.git/objects/2c
.git/objects/2d
.git/objects/2e
.git/objects/2f
.git/objects/31
.git/objects/32
.git/objects/33
.git/objects/34
.git/objects/35
.git/objects/36
.git/objects/37
.git/objects/38
.git/objects/39
.git/objects/3b
.git/objects/3c
.git/objects/3d
.git/objects/3f
.git/objects/40
.git/objects/41
.git/objects/42
.git/objects/43
.git/objects/44
.git/objects/45
.git/objects/46
.git/objects/47
.git/objects/48
.git/objects/49
.git/objects/4a
.git/objects/4b
.git/objects/4c
.git/objects/4d
.git/objects/4e
.git/objects/4f
.git/objects/50
.git/objects/51
.git/objects/53
.git/objects/56
.git/objects/59
.git/objects/5a
.git/objects/5b
.git/objects/5c
.git/objects/5d
.git/objects/5e
.git/objects/5f
.git/objects/60
.git/objects/61
.git/objects/62
.git/objects/64
.git/objects/65
.git/objects/67
.git/objects/68
.git/objects/6a
.git/objects/6b
.git/objects/6c
.git/objects/6e
.git/objects/6f
.git/objects/70
.git/objects/71
.git/objects/72
.git/objects/73
.git/objects/75
.git/objects/76
.git/objects/77
.git/objects/78
.git/objects/79
.git/objects/7a
.git/objects/7b
.git/objects/7c
.git/objects/7d
.git/objects/7e
.git/objects/7f
.git/objects/80
.git/objects/81
.git/objects/82
.git/objects/83
.git/objects/84
.git/objects/85
.git/objects/86
.git/objects/87
.git/objects/88
.git/objects/89
.git/objects/8a
.git/objects/8b
.git/objects/8c
.git/objects/8d
.git/objects/8e
.git/objects/8f
.git/objects/90
.git/objects/91
.git/objects/94
.git/objects/95
.git/objects/96
.git/objects/97
.git/objects/98
.git/objects/99
.git/objects/9a
.git/objects/9b
.git/objects/9c
.git/objects/9e
.git/objects/9f
.git/objects/a0
.git/objects/a1
.git/objects/a2
.git/objects/a3
.git/objects/a4
.git/objects/a5
.git/objects/a6
.git/objects/a7
.git/objects/a8
.git/objects/a9
.git/objects/ab
.git/objects/ac
.git/objects/ad
.git/objects/af
.git/objects/b0
.git/objects/b1
.git/objects/b2
.git/objects/b3
.git/objects/b4
.git/objects/b5
.git/objects/b6
.git/objects/b7
.git/objects/b8
.git/objects/b9
.git/objects/ba
.git/objects/bb
.git/objects/bc
.git/objects/bd
.git/objects/be
.git/objects/bf
.git/objects/c0
.git/objects/c1
.git/objects/c2
.git/objects/c3
.git/objects/c4
.git/objects/c5
.git/objects/c6
.git/objects/c7
.git/objects/c8
.git/objects/c9
.git/objects/ca
.git/objects/cb
.git/objects/cc
.git/objects/cd
.git/objects/ce
.git/objects/cf
.git/objects/d0
.git/objects/d1
.git/objects/d3
.git/objects/d4
.git/objects/d5
.git/objects/d6
.git/objects/d7
.git/objects/d8
.git/objects/d9
.git/objects/da
.git/objects/db
.git/objects/dc
.git/objects/dd
.git/objects/de
.git/objects/df
.git/objects/e0
.git/objects/e1
.git/objects/e2
.git/objects/e3
.git/objects/e4
.git/objects/e5
.git/objects/e6
.git/objects/e7
.git/objects/e8
.git/objects/e9
.git/objects/ea
.git/objects/eb
.git/objects/ec
.git/objects/ed
.git/objects/ee
.git/objects/ef
.git/objects/f0
.git/objects/f1
.git/objects/f2
.git/objects/f4
.git/objects/f5
.git/objects/f6
.git/objects/f7
.git/objects/f8
.git/objects/f9
.git/objects/fa
.git/objects/fb
.git/objects/fd
.git/objects/fe
.git/objects/ff
.git/objects/info
.git/objects/pack
.git/refs
.git/refs/heads
.git/refs/remotes
.git/refs/remotes/aurmich
.git/refs/tags
.github
.github/ISSUE_TEMPLATE
.github/workflows
.vscode
Database_old
Database_old/Migrations
Lang_old
Lang_old/.github
Lang_old/.github/ISSUE_TEMPLATE
Lang_old/.github/workflows
Lang_old/.vscode
Lang_old/View
Lang_old/View/Components
Lang_old/_docs
Lang_old/app
Lang_old/app/Actions
Lang_old/app/Actions/Filament
Lang_old/app/Casts
Lang_old/app/Console
Lang_old/app/Console/Commands
Lang_old/app/Datas
Lang_old/app/Filament
Lang_old/app/Filament/Forms
Lang_old/app/Filament/Forms/Components
Lang_old/app/Filament/Pages
Lang_old/app/Http
Lang_old/app/Http/Controllers
Lang_old/app/Http/Livewire
Lang_old/app/Http/Livewire/Lang
Lang_old/app/Http/Middleware
Lang_old/app/Http/Requests
Lang_old/app/Models
Lang_old/app/Models/Contracts
Lang_old/app/Models/Traits
Lang_old/app/Models/Traits/Extras
Lang_old/app/Models/Traits/Mutators
Lang_old/app/Models/Traits/Relationships
Lang_old/app/Models/Traits/Scopes
Lang_old/app/Providers
Lang_old/app/Providers/Filament
Lang_old/app/Providers/Traits
Lang_old/app/Services
Lang_old/app/View
Lang_old/app/View/Components
Lang_old/app/View/Composers
Lang_old/bashscripts
Lang_old/config
Lang_old/database
Lang_old/database/factories
Lang_old/database/migrations
Lang_old/database/seeders
Lang_old/docs
Lang_old/docs/.github
Lang_old/docs/.github/workflows
Lang_old/docs/performance
Lang_old/lang
Lang_old/lang/it
Lang_old/lang/lang
Lang_old/lang/lang/it
Lang_old/resources
Lang_old/resources/assets
Lang_old/resources/assets/js
Lang_old/resources/assets/sass
Lang_old/resources/css
Lang_old/resources/img
Lang_old/resources/js
Lang_old/resources/lang
Lang_old/resources/lang/it
Lang_old/resources/svg
Lang_old/resources/svg/flag
Lang_old/resources/views
Lang_old/resources/views/admin
Lang_old/resources/views/admin/dashboard
Lang_old/resources/views/components
Lang_old/resources/views/filament
Lang_old/resources/views/filament/pages
Lang_old/resources/views/layouts
Lang_old/resources/views/livewire
Lang_old/resources/views/livewire/lang
Lang_old/resources_old
Lang_old/routes
Lang_old/tests
Lang_old/tests/Feature
Lang_old/tests/Unit
View
View/Components
_docs
app
app/Actions
app/Actions/Filament
app/Casts
app/Console
app/Console/Commands
app/Datas
app/Filament
app/Filament/Forms
app/Filament/Forms/Components
app/Filament/Pages
app/Http
app/Http/Controllers
app/Http/Livewire
app/Http/Livewire/Lang
app/Http/Middleware
app/Http/Requests
app/Models
app/Models/Contracts
app/Models/Traits
app/Models/Traits/Extras
app/Models/Traits/Mutators
app/Models/Traits/Relationships
app/Models/Traits/Scopes
app/Providers
app/Providers/Filament
app/Providers/Traits
app/Services
app/View
app/View/Components
app/View/Composers
bashscripts
config
database
database/factories
database/migrations
database/seeders
docs
docs/.github
docs/.github/workflows
docs/conflicts
docs/packages
docs/performance
docs/phpstan
lang
lang/it
lang/lang
lang/lang/it
resources
resources/assets
resources/assets/js
resources/assets/sass
resources/css
resources/img
resources/js
resources/lang
resources/lang/it
resources/svg
resources/svg/flag
resources/views
resources/views/admin
resources/views/admin/dashboard
resources/views/components
resources/views/filament
resources/views/filament/pages
resources/views/layouts
resources/views/livewire
resources/views/livewire/lang
resources_old
routes
tests
tests/Feature
tests/Unit
```

## Namespace e autoload

```json
    "autoload": {
        "psr-4": {
            "Modules\\Lang\\": "app/",
            "Modules\\Lang\\Database\\Factories\\": "database/factories/",
            "Modules\\Lang\\Database\\Seeders\\": "database/seeders/"
        }
    },
    "scripts": {
        "post-autoload-dump": [],
        "post-update-cmd": [],
        "analyse": "vendor/bin/phpstan analyse",
        "test": "./vendor/bin/pest --no-coverage",
        "test-coverage": "vendor/bin/pest --coverage-html coverage",
        "format": "vendor/bin/php-cs-fixer fix --allow-risky=yes"
    },
    "config": {
        "sort-packages": true,
        "allow-plugins": {
            "phpstan/extension-installer": true,
            "pestphp/pest-plugin": true
        }
    },
    "extra": {
        "laravel": {
```

## Dipendenze da altri moduli

-       8 Modules\Xot\Traits\Updater;
-       4 Modules\Xot\Actions\Factory\GetFactoryAction;
-       4 Modules\Xot\Actions\Array\SaveArrayAction;
-       2 Modules\Xot\Services\BladeService;
-       2 Modules\Xot\Providers\XotBaseServiceProvider;
-       2 Modules\Xot\Providers\XotBaseRouteServiceProvider;
-       2 Modules\Xot\Providers\Filament\XotBasePanelProvider;
-       2 Modules\Xot\Actions\GetViewAction;
-       2 Modules\Xot\Actions\GetTransKeyAction;

## Collegamenti alla documentazione generale

- [Analisi strutturale complessiva](/docs/phpstan/modules_structure_analysis.md)
- [Report PHPStan](/docs/phpstan/)

## Collegamenti tra versioni di structure.md
* [structure.md](bashscripts/docs/structure.md)
* [structure.md](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-c.md#structure-762facfb81)
* [structure.md](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#structure-762facfb81)
* [structure.md](../../../xot/docs/structure.md)
* [structure.md](../../../xot/docs/base/structure.md)
* [structure.md](../../../xot/docs/config/structure.md)
* [structure.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#structure-762facfb81)
* [structure.md](../../../ui/docs/structure.md)
* [structure.md](raccolta-funzionalita-parte-d.md#structure-762facfb81)
* [structure.md](../../../../Job/docs/wiki/reference/raccolta-funzionalita-parte-c.md#structure-762facfb81)
* [structure.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#structure-762facfb81)
* [structure.md](../../../Tenant/docs/structure.md)
* [structure.md](../../../../Activity/docs/wiki/reference/raccolta-funzionalita-parte-b.md#structure-762facfb81)
* [structure.md](../../../cms/docs/structure.md)
* [structure.md](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-c.md#structure-2200f7bb08)
* [structure.md](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-a.md#structure-ea3521961a)
* [structure.md](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-c.md#structure-762facfb81)
* [structure.md](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#structure-762facfb81)
* [structure.md](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#structure-762facfb81)
* [structure.md](../../../Xot/docs/base/structure.md)
* [structure.md](../../../../Xot/docs/wiki/reference/raccolta-strumenti.md#structure-9779617b16)
* [structure.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#structure-762facfb81)
* [structure.md](../../../../UI/docs/wiki/reference/raccolta-funzionalita-parte-c.md#structure-762facfb81)
* [structure.md](raccolta-funzionalita-parte-d.md#structure-762facfb81)
* [structure.md](../../../../Job/docs/wiki/reference/raccolta-funzionalita-parte-c.md#structure-762facfb81)
* [structure.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#structure-762facfb81)
* [structure.md](../../../Tenant/docs/structure.md)
* [structure.md](../../../../Activity/docs/wiki/reference/raccolta-funzionalita-parte-b.md#structure-762facfb81)
* [structure.md](../../../Cms/docs/structure.md)
* [structure.md](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-c.md#structure-2200f7bb08)
* [structure.md](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-a.md#structure-ea3521961a)

## Struttura della Registrazione dei Console Commands

- Tutti i comandi console sono autoregistrati tramite la struttura di XotBaseServiceProvider.
- Non aggiungere mai manualmente $this->commands([...]) nei provider.
- Perché? Vedi [lang-service-provider.md](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5) e [PHILOSOPHY.md](./PHILOSOPHY.md)
- Perché? Vedi [lang-service-provider.md](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5) e [PHILOSOPHY.md](./philosophy.md)


<a id="translation-field-structure-complete-5263cb00a1"></a>

## Struttura Completa dei Campi di Traduzione - Standard Laraxot  nome progetto

Fonte `architecture/translation-field-structure-complete.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Struttura Completa dei Campi di Traduzione - Standard Laraxot <nome progetto>"
module: "Lang"
type: concept
tags: [test, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "test 1"
related:
  - "../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Struttura Completa dei Campi di Traduzione - Standard Laraxot <nome progetto>

## Principi Fondamentali DRY + KISS

### Struttura Obbligatoria per Ogni Campo
Ogni campo di traduzione DEVE includere tutti questi elementi:

```php
<?php

declare(strict_types=1);

return [
    'fields' => [
        'field_name' => [
            'label' => 'Campo Label',                    // OBBLIGATORIO
            'placeholder' => 'Inserisci valore',        // OBBLIGATORIO
            'tooltip' => 'Suggerimento breve',          // OBBLIGATORIO
            'helper_text' => 'Testo di aiuto dettagliato', // OBBLIGATORIO
            'description' => 'Descrizione completa del campo', // OBBLIGATORIO
            'icon' => 'heroicon-o-icon-name',           // OBBLIGATORIO
            'color' => 'primary|secondary|success|danger|warning|info', // OBBLIGATORIO
        ],
    ],
];
```

## Regole Specifiche per Campi Geografici

### Campo "Città"

### Italiano (Riferimento)
```php
'city' => [
    'label' => 'Città',
    'placeholder' => 'Inserisci la città',
    'tooltip' => 'Città di residenza o ubicazione',
    'helper_text' => 'Inserisci il nome della città dove ti trovi o dove si trova lo studio',
    'description' => 'Campo per specificare la città di residenza del paziente o ubicazione dello studio medico',
    'icon' => 'heroicon-o-map-pin',
    'color' => 'primary',
],
```

### Tedesco (Standard)
```php
'city' => [
    'label' => 'Stadt',
    'placeholder' => 'Stadt eingeben',
    'tooltip' => 'Stadt des Wohnsitzes oder Standorts',
    'helper_text' => 'Geben Sie den Namen der Stadt ein, in der Sie sich befinden oder in der sich die Praxis befindet',
    'description' => 'Feld zur Angabe der Wohnsitzstadt des Patienten oder des Standorts der Arztpraxis',
    'icon' => 'heroicon-o-map-pin',
    'color' => 'primary',
],
```

### Inglese (Standard)
```php
'city' => [
    'label' => 'City',
    'placeholder' => 'Enter city',
    'tooltip' => 'City of residence or location',
    'helper_text' => 'Enter the name of the city where you are located or where the practice is located',
    'description' => 'Field to specify the patient\'s city of residence or medical practice location',
    'icon' => 'heroicon-o-map-pin',
    'color' => 'primary',
],
```

### Campo "Provincia/Province"

#### Italiano (Riferimento)
```php
'province' => [
    'label' => 'Provincia',
    'placeholder' => 'Inserisci la provincia',
    'tooltip' => 'Provincia di residenza o ubicazione',
    'helper_text' => 'Inserisci il nome della provincia dove risiedi o dove si trova lo studio',
    'description' => 'Campo per specificare la provincia di residenza del paziente o ubicazione dello studio medico',
    'icon' => 'heroicon-o-map',
    'color' => 'secondary',
],
```

#### Tedesco (Standard)
```php
'province' => [
    'label' => 'Provinz',
    'placeholder' => 'Provinz eingeben',
    'tooltip' => 'Provinz des Wohnsitzes oder Standorts',
    'helper_text' => 'Geben Sie den Namen der Provinz ein, in der Sie wohnen oder in der sich die Praxis befindet',
    'description' => 'Feld zur Angabe der Wohnsitzprovinz des Patienten oder des Standorts der Arztpraxis',
    'icon' => 'heroicon-o-map',
    'color' => 'secondary',
],
```

#### Inglese (Standard)
```php
'province' => [
    'label' => 'Province',
    'placeholder' => 'Enter province',
    'tooltip' => 'Province of residence or state',
    'helper_text' => 'Enter the name of your province or state of residence',
    'description' => 'Field to specify the user\'s province or state for registration and location purposes',
    'icon' => 'heroicon-o-map',
    'color' => 'secondary',
],
```

### Campo "Regione/Region"

#### Italiano (Riferimento)
```php
'region' => [
    'label' => 'Regione',
    'placeholder' => 'Seleziona la regione',
    'tooltip' => 'Regione amministrativa di appartenenza',
    'helper_text' => 'Seleziona la regione amministrativa dove risiedi o dove si trova lo studio',
    'description' => 'Campo per specificare la regione amministrativa per la localizzazione geografica',
    'icon' => 'heroicon-o-globe-europe-africa',
    'color' => 'info',
],
```

#### Tedesco (Standard)
```php
'region' => [
    'label' => 'Region',
    'placeholder' => 'Region auswählen',
    'tooltip' => 'Verwaltungsregion der Zugehörigkeit',
    'helper_text' => 'Wählen Sie die Verwaltungsregion aus, in der Sie wohnen oder in der sich die Praxis befindet',
    'description' => 'Feld zur Angabe der Verwaltungsregion für die geografische Lokalisierung',
    'icon' => 'heroicon-o-globe-europe-africa',
    'color' => 'info',
],
```

#### Inglese (Standard)
```php
'region' => [
    'label' => 'Region',
    'placeholder' => 'Select region',
    'tooltip' => 'Administrative region of belonging',
    'helper_text' => 'Select the administrative region where you reside or where the practice is located',
    'description' => 'Field to specify the administrative region for geographical localization',
    'icon' => 'heroicon-o-globe-europe-africa',
    'color' => 'info',
],
```

### Campo "Accedi/Login"

#### Italiano (Riferimento)
```php
'login' => [
    'label' => 'Accedi',
    'placeholder' => 'Clicca per accedere',
    'tooltip' => 'Accedi al tuo account personale',
    'helper_text' => 'Clicca qui per accedere alla tua area riservata con le tue credenziali',
    'description' => 'Pulsante per accedere al sistema con le proprie credenziali di autenticazione',
    'icon' => 'heroicon-o-arrow-right-on-rectangle',
    'color' => 'success',
],
```

#### Tedesco (Standard)
```php
'login' => [
    'label' => 'Anmelden',
    'placeholder' => 'Klicken Sie zum Anmelden',
    'tooltip' => 'Melden Sie sich in Ihrem persönlichen Konto an',
    'helper_text' => 'Klicken Sie hier, um sich mit Ihren Anmeldedaten in Ihren reservierten Bereich einzuloggen',
    'description' => 'Schaltfläche zum Anmelden im System mit den eigenen Authentifizierungsdaten',
    'icon' => 'heroicon-o-arrow-right-on-rectangle',
    'color' => 'success',
],
```

#### Inglese (Standard)
```php
'login' => [
    'label' => 'Login',
    'placeholder' => 'Click to login',
    'tooltip' => 'Access your personal account',
    'helper_text' => 'Click here to access your reserved area with your credentials',
    'description' => 'Button to access the system with your authentication credentials',
    'icon' => 'heroicon-o-arrow-right-on-rectangle',
    'color' => 'success',
],
```

## Regola Critica: helper_text Normalizzazione

**Se il valore di `helper_text` è uguale alla chiave del campo padre, DEVE essere impostato a stringa vuota (`''`).**

### Esempio Errato
```php
'province' => [
    'description' => 'province',
    'helper_text' => 'province', // ❌ ERRATO
    'placeholder' => 'province',
    'label' => 'province',
],
```

### Esempio Corretto
```php
'province' => [
    'description' => 'province',
    'helper_text' => '', // ✅ CORRETTO
    'placeholder' => 'province',
    'label' => 'province',
],
```

### Motivazione
- Evita ridondanza inutile nell'interfaccia utente
- Migliora la leggibilità e l'esperienza utente
- Mantiene coerenza nella struttura delle traduzioni
- Segue principi DRY (Don't Repeat Yourself)

## Terminologia Medica Standard

### Tedesco
- **Stadt**: Città
- **Praxis**: Studio medico/odontoiatrico
- **Arzt**: Medico
- **Zahnarzt**: Dentista
- **Patient**: Paziente
- **Termin**: Appuntamento
- **Behandlung**: Trattamento
- **Wohnsitz**: Residenza
- **Standort**: Ubicazione
- **eingeben**: inserire
- **auswählen**: selezionare

### Inglese
- **City**: Città
- **Practice**: Studio medico/odontoiatrico
- **Doctor**: Medico
- **Dentist**: Dentista
- **Patient**: Paziente
- **Appointment**: Appuntamento
- **Treatment**: Trattamento
- **Residence**: Residenza
- **Location**: Ubicazione
- **Enter**: inserire
- **Select**: selezionare

## Icone Standard per Contesti

### Geografici
- `heroicon-o-map-pin`: Città, indirizzo, ubicazione
- `heroicon-o-globe-alt`: Paese, nazione
- `heroicon-o-building-office`: Edificio, studio

### Medici
- `heroicon-o-user`: Paziente, utente
- `heroicon-o-user-group`: Team medico
- `heroicon-o-calendar`: Appuntamenti
- `heroicon-o-clipboard-document-list`: Documentazione medica

### Comunicazione
- `heroicon-o-phone`: Telefono
- `heroicon-o-envelope`: Email
- `heroicon-o-chat-bubble-left-right`: Messaggi

## Colori Standard per Contesti

### Priorità
- `primary`: Campi principali (nome, città, email)
- `secondary`: Campi secondari (note, descrizioni)
- `success`: Conferme, stati positivi
- `danger`: Errori, eliminazioni, stati critici
- `warning`: Attenzioni, stati intermedi
- `info`: Informazioni aggiuntive, aiuti

## Checklist di Verifica

### Per Ogni File di Traduzione
- [ ] Include `declare(strict_types=1);`
- [ ] Utilizza sintassi breve `[]`
- [ ] Ogni campo ha tutti i 7 elementi obbligatori
- [ ] Terminologia coerente con la lingua
- [ ] Icone appropriate al contesto
- [ ] Colori coerenti con la funzione
- [ ] Nessun testo in italiano nei file non italiani

### Per Ogni Campo "Città"
- [ ] Label tradotta correttamente
- [ ] Placeholder con verbo appropriato ("eingeben", "enter", "inserisci")
- [ ] Tooltip conciso e descrittivo
- [ ] Helper_text dettagliato e contestuale
- [ ] Description completa del campo
- [ ] Icona `heroicon-o-map-pin`
- [ ] Colore `primary`

## File da Aggiornare (Priorità)

### Alta Priorità - Tedeschi
1. `/laravel/Modules/<nome progetto>/lang/de/patient-resource.php`
2. `/laravel/Modules/User/lang/de/registration.php`
3. `/laravel/Modules/User/lang/de/register_tenant.php`

### Media Priorità - Inglesi
1. `/laravel/Modules/User/lang/en/registration.php`
2. `/laravel/Modules/User/lang/en/register_tenant.php`

## Collegamenti Bidirezionali

- [<nome progetto> Translation Audit](../Modules/<nome progetto>/docs/translation_audit_city_fields.md)
- [User Module Translation Rules](../../../../User/docs/wiki/reference/raccolta-interfaccia.md#widget-translation-rules-b811beb475)
- [<nome progetto> Translation Audit](../modules/<nome progetto>/docs/translation_audit_city_fields.md)
- [User Module Translation Rules](../../../../User/docs/wiki/reference/raccolta-interfaccia.md#widget-translation-rules-b811beb475)
- [Translation Syntax Fixes](raccolta-funzionalita-parte-f.md#translation-syntax-fixes-a32eae9dc9)
- [Windsurf Translation Rules](../.windsurf/rules/translation-complete-structure.mdc)

## Implementazione

### Script di Verifica
```bash
# Verifica struttura campi traduzione
grep -r "label.*Città" laravel/Modules/*/lang/de/ laravel/Modules/*/lang/en/
```

### Comando PHPStan
```bash
cd laravel && ./vendor/bin/phpstan analyze Modules/*/lang/ --level=9
```

*Ultimo aggiornamento: 2025-08-08 - Struttura completa standardizzata*


<a id="translation-structure-expanded-999d11a904"></a>

## Struttura Espansa per File di Traduzione - Progetto  nome progetto

Fonte `architecture/translation-structure-expanded.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Struttura Espansa per File di Traduzione - Progetto <nome progetto>"
module: "Lang"
type: concept
tags: [test, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "test 1"
related:
  - "../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Struttura Espansa per File di Traduzione - Progetto <nome progetto>

## Scopo
Definizione della struttura standard espansa per tutti i file di traduzione del progetto, seguendo i principi DRY/KISS per massima usabilità e manutenibilità.

## Principi DRY/KISS Applicati

### DRY (Don't Repeat Yourself)
- **Template standardizzato** per tutti i moduli
- **Struttura coerente** tra lingue diverse
- **Riutilizzo pattern** per campi simili

### KISS (Keep It Simple, Stupid)
- **Struttura prevedibile** e facile da navigare
- **Naming consistente** per tutte le proprietà
- **Documentazione chiara** per ogni elemento

## Struttura Standard Espansa

### Template Base per Campi
Ogni campo deve avere la seguente struttura completa:

```php
'field_name' => [
    'label' => 'Etichetta Visibile',
    'tooltip' => 'Suggerimento breve al passaggio del mouse',
    'helper_text' => 'Testo di aiuto sotto il campo',
    'description' => 'Descrizione dettagliata del campo e del suo utilizzo',
    'icon' => 'icon-name',
    'color' => 'primary|secondary|success|warning|danger|info',
    'placeholder' => 'Testo placeholder per input (opzionale)',
    'validation' => [
        'required' => 'Messaggio errore campo obbligatorio',
        'invalid' => 'Messaggio errore formato non valido',
    ],
],
```

### Esempio Pratico - Campo "Città"

#### Italiano (it)
```php
'city' => [
    'label' => 'Città',
    'tooltip' => 'Inserisci il nome della città',
    'helper_text' => 'Seleziona o digita il nome della città di residenza',
    'description' => 'Campo obbligatorio per identificare la località di residenza o sede',
    'icon' => 'heroicon-o-building-office-2',
    'color' => 'primary',
    'placeholder' => 'Es. Milano, Roma, Napoli',
    'validation' => [
        'required' => 'La città è obbligatoria',
        'invalid' => 'Nome città non valido',
    ],
],
```

#### Inglese (en)
```php
'city' => [
    'label' => 'City',
    'tooltip' => 'Enter the city name',
    'helper_text' => 'Select or type the name of your city of residence',
    'description' => 'Required field to identify the location of residence or office',
    'icon' => 'heroicon-o-building-office-2',
    'color' => 'primary',
    'placeholder' => 'e.g. London, New York, Berlin',
    'validation' => [
        'required' => 'City is required',
        'invalid' => 'Invalid city name',
    ],
],
```

#### Tedesco (de)
```php
'city' => [
    'label' => 'Stadt',
    'tooltip' => 'Geben Sie den Stadtnamen ein',
    'helper_text' => 'Wählen Sie den Namen Ihrer Wohnstadt aus oder geben Sie ihn ein',
    'description' => 'Pflichtfeld zur Identifizierung des Wohn- oder Bürostandorts',
    'icon' => 'heroicon-o-building-office-2',
    'color' => 'primary',
    'placeholder' => 'z.B. Berlin, München, Hamburg',
    'validation' => [
        'required' => 'Stadt ist erforderlich',
        'invalid' => 'Ungültiger Stadtname',
    ],
],
```

## Proprietà Obbligatorie

### Core Properties (Sempre Richieste)
- **label**: Etichetta principale visibile nell'interfaccia
- **tooltip**: Suggerimento breve per l'utente
- **helper_text**: Testo di aiuto dettagliato
- **description**: Descrizione completa del campo
- **icon**: Icona Heroicon per identificazione visiva
- **color**: Colore tema per coerenza UI

### Optional Properties (Quando Applicabili)
- **placeholder**: Per campi di input
- **validation**: Messaggi di errore specifici
- **options**: Per campi select/radio
- **format**: Per campi con formato specifico

## Colori Standard

### Palette Colori Approvata
- **primary**: Campi principali (nome, email, città)
- **secondary**: Campi secondari (note, descrizioni)
- **success**: Campi di conferma (password confermata)
- **warning**: Campi di attenzione (data scadenza)
- **danger**: Campi critici (eliminazione)
- **info**: Campi informativi (codici, riferimenti)

## Icone Standard

### Mapping Icone per Campi Comuni
```php
'name' => 'heroicon-o-user',
'email' => 'heroicon-o-envelope',
'phone' => 'heroicon-o-phone',
'address' => 'heroicon-o-map-pin',
'city' => 'heroicon-o-building-office-2',
'province' => 'heroicon-o-map',
'postal_code' => 'heroicon-o-hashtag',
'country' => 'heroicon-o-globe-europe-africa',
'date' => 'heroicon-o-calendar-days',
'time' => 'heroicon-o-clock',
'password' => 'heroicon-o-lock-closed',
'description' => 'heroicon-o-document-text',
```

## Regole di Traduzione

### Consistenza Linguistica
- **Italiano**: Formale, chiaro, professionale
- **Inglese**: Internazionale, conciso, user-friendly
- **Tedesco**: Preciso, dettagliato, formale

### Lunghezza Testi
- **Label**: Max 20 caratteri
- **Tooltip**: Max 50 caratteri
- **Helper_text**: Max 100 caratteri
- **Description**: Max 200 caratteri

## Implementazione Graduale

### Fase 1: Moduli Core
- [x] Documentazione struttura espansa
- [ ] Geo (location, address)
- [ ] User (registration, profile)
- [ ] <nome progetto> (patient, doctor, studio)

### Fase 2: Moduli Secondari
- [ ] <nome progetto>
- [ ] Job
- [ ] Notify

### Fase 3: Validazione e Test
- [ ] Controllo coerenza tra lingue
- [ ] Test UI con nuova struttura
- [ ] Validazione accessibilità

## Benefici Attesi

### Per Sviluppatori
- **Struttura prevedibile** per tutti i campi
- **Manutenzione semplificata** con template standard
- **Debugging facilitato** con informazioni complete

### Per Utenti
- **Esperienza coerente** in tutte le lingue
- **Informazioni complete** per ogni campo
- **Accessibilità migliorata** con tooltip e descrizioni

### Per il Progetto
- **Qualità professionale** dell'interfaccia
- **Scalabilità** per nuove lingue
- **Manutenibilità** a lungo termine

## Collegamenti Bidirezionali

### Documentazione Correlata
- **Modulo Geo**: `/Modules/Geo/docs/translation-structure.md`
- **Modulo User**: `/Modules/User/docs/translation-guidelines.md`
- **Modulo <nome progetto>**: `/Modules/<nome progetto>/docs/multilingual-support.md`
- **Tema One**: `/Themes/One/docs/translations.md`

### File di Implementazione
- Template base: `/resources/lang-templates/`
- Validatori: `/app/Rules/TranslationStructure.php`
- Helper: `/app/Helpers/TranslationHelper.php`

---

**Versione**: 1.0
**Data**: 2025-08-08
**Data**: 2025-08-08
**Stato**: Implementazione in corso
**Responsabile**: Sistema automatico DRY/KISS


<a id="architecture-rules-0166b43811"></a>

## Architectural Rules & Guidelines

Fonte `architecture-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Architectural Rules & Guidelines"
module: "Lang"
type: rule
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Architectural Rules & Guidelines

This module adheres to the **Laraxot Architecture** and **Super Cow Methodology**.

For strict coding standards, Filament extension rules, and PHPStan guidelines, please refer to the central documentation in the **Xot Module**:

-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../Xot/docs/filament_extension_rules.md)
-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../Xot/docs/filament_extension_rules.md)
-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../Xot/docs/filament_extension_rules.md)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.

## Collegamenti correlati
- [Composer merge plugin](raccolta-funzionalita.md#composer-merge-plugin-47f88d56b1)
- [Composer merge plugin](raccolta-funzionalita.md#composer-merge-plugin-47f88d56b1)
- [Composer merge plugin](raccolta-funzionalita.md#composer-merge-plugin-47f88d56b1)
- [Composer merge plugin](raccolta-funzionalita.md#composer-merge-plugin-47f88d56b1)
- [Composer merge plugin](raccolta-funzionalita.md#composer-merge-plugin-47f88d56b1)


<a id="conflict-resolution-autolabelaction-baa1f111d3"></a>

## Risoluzione Conflitto AutoLabelAction

Fonte `conflict-resolution-autolabelaction.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Risoluzione Conflitto AutoLabelAction"
module: "Lang"
type: concept
tags: [links]
created: 2026-07-14
updated: 2026-07-14
qmd: "links"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Risoluzione Conflitto AutoLabelAction

## Problema Identificato

Il file `Modules/Lang/app/Actions/Filament/AutoLabelAction.php` presenta conflitti Git complessi relativi a:

1. **Linea 25**: Documentazione PHPDoc completa vs incompleta
2. **Linea 49**: Logica di debug vs logica semplificata
3. **Linea 108**: Concatenazione stringhe con spazi vs senza spazi
4. **Linea 185**: Concatenazione stringhe con spazi vs senza spazi

## Analisi del Conflitto

### Conflitto 1 (Linea 25) - Documentazione PHPDoc
```php
     * Automatically assigns a label to a Filament component based on translation keys.
     * If the translation does not exist, it is created with the default value.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     * @param string $type The type of label to assign (default: 'label')
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     * @throws \Exception If the class context cannot be determined
     */
    public function execute($component, string $type = 'label')
     * Undocumented function.
     * return number of input added.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     *
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     */
    public function execute($component,string $type = 'label')
```

### Conflitto 2 (Linea 49) - Logica di Debug
```php
            if($item['function'] == 'execute'){
                return false;
            }
            if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component  ){
                return true;
            }
            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\') ){
                $reflection_class = new ReflectionClass($item['class'] );
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
            }
            return false;

           if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component){
              return true;
            }

            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\')){
                $reflection_class = new ReflectionClass($item['class']);
                if (!$reflection_class->isAbstract()) {
                    return true;
                }

            }
            return false;
```

### Conflitto 3 (Linea 108) - Concatenazione Stringhe
```php
            $label_tkey = $trans_key . '.steps.' . $val;
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key . '.fields.' . $val;
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key . '.actions.' . $val;
        }
            $label_tkey = $trans_key.'.steps.'.$val.'';
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key.'.fields.'.$val.'';
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key.'.actions.'.$val.'';
        }
```

## Soluzione Implementata ✅

### Criteri di Risoluzione

1. **Documentazione completa**: Preferire la documentazione dettagliata
2. **Leggibilità del codice**: Mantenere spazi nella concatenazione per leggibilità
3. **Funzionalità**: Preservare la logica di debug se utile
4. **Consistenza**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### ✅ DECISIONE FINALE: Versione HEAD (Documentazione completa + Spazi + Logica debug)

**Motivazione**:
- La documentazione completa è essenziale per la manutenibilità del codice
- Gli spazi nella concatenazione migliorano significativamente la leggibilità
- La logica di debug con controllo `execute` è utile per il troubleshooting
- Mantiene la coerenza con gli standard del progetto Laraxot PTVX
- Rispetta le regole di tipizzazione e documentazione PHPDoc

#### Strategia di Risoluzione per tutti i conflitti:
1. **Conflitto PHPDoc**: Mantenere documentazione completa HEAD
2. **Conflitto logica debug**: Mantenere versione HEAD con controllo `execute`
3. **Conflitto concatenazione**: Mantenere spazi per leggibilità (HEAD)
4. **Conflitto formattazione**: Uniformare indentazione e spazi

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto 1)
     * Automatically assigns a label to a Filament component based on translation keys.
     * If the translation does not exist, it is created with the default value.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     * @param string $type The type of label to assign (default: 'label')
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     * @throws \Exception If the class context cannot be determined
     */
    public function execute($component, string $type = 'label')
     * Undocumented function.
     * return number of input added.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     *
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     */
    public function execute($component,string $type = 'label')

// DOPO (risolto)
     * Automatically assigns a label to a Filament component based on translation keys.
     * If the translation does not exist, it is created with the default value.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     * @param string $type The type of label to assign (default: 'label')
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     * @throws \Exception If the class context cannot be determined
     */
    public function execute($component, string $type = 'label')
```

```php
// PRIMA (conflitto 2)
            if($item['function'] == 'execute'){
                return false;
            }
            if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component  ){
                return true;
            }
            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\') ){
                $reflection_class = new ReflectionClass($item['class'] );
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
            }
            return false;

           if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component){
              return true;
            }

            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\')){
                $reflection_class = new ReflectionClass($item['class']);
                if (!$reflection_class->isAbstract()) {
                    return true;
                }

            }
            return false;

// DOPO (risolto)
            if($item['function'] == 'execute'){
                return false;
            }
            if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component  ){
                return true;
            }
            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\') ){
                $reflection_class = new ReflectionClass($item['class'] );
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
            }
            return false;
```

```php
// PRIMA (conflitto 3)
            $label_tkey = $trans_key . '.steps.' . $val;
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key . '.fields.' . $val;
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key . '.actions.' . $val;
        }
            $label_tkey = $trans_key.'.steps.'.$val.'';
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key.'.fields.'.$val.'';
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key.'.actions.'.$val.'';
        }

// DOPO (risolto)
            $label_tkey = $trans_key . '.steps.' . $val;
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key . '.fields.' . $val;
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key . '.actions.' . $val;
        }
```

## Giustificazione Tecnica

### Perché la versione HEAD?

1. **Documentazione Completa**: Essenziale per la manutenibilità del codice
2. **Leggibilità**: Gli spazi nella concatenazione rendono il codice più leggibile
3. **Debug Utile**: La logica di debug può essere utile per troubleshooting
4. **Consistenza**: Mantiene gli standard del progetto

### Impatto

- ✅ Miglioramento della documentazione
- ✅ Aumento della leggibilità del codice
- ✅ Mantenimento della funzionalità di debug
- ✅ Consistenza con gli standard del progetto

## Collegamenti Correlati

- [Filament Translations](../filament-translations.md)
- [Translation Standards](../translation-standards.md)
- [Best Practices](../translation-keys-best-practices.md)
- [PHPStan Level 10 Fixes](../phpstan-level10-fixes.md)

## Note per Sviluppatori Futuri

1. **Documentazione**: Mantenere sempre documentazione completa e dettagliata
2. **Leggibilità**: Utilizzare spazi nella concatenazione per migliorare la leggibilità
3. **Debug**: Preservare la logica di debug quando utile
4. **Consistenza**: Seguire sempre gli standard del progetto

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Actions/Filament/AutoLabelAction.php`
- **Tipo Conflitto**: Documentazione e formattazione codice
- **Scelta**: Versione HEAD (documentazione completa + spazi)
# Risoluzione Conflitto AutoLabelAction

## Problema Identificato

Il file `Modules/Lang/app/Actions/Filament/AutoLabelAction.php` presenta conflitti Git complessi relativi a:

1. **Linea 25**: Documentazione PHPDoc completa vs incompleta
2. **Linea 49**: Logica di debug vs logica semplificata
3. **Linea 108**: Concatenazione stringhe con spazi vs senza spazi
4. **Linea 185**: Concatenazione stringhe con spazi vs senza spazi

## Analisi del Conflitto

### Conflitto 1 (Linea 25) - Documentazione PHPDoc
```php
     * Automatically assigns a label to a Filament component based on translation keys.
     * If the translation does not exist, it is created with the default value.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     * @param string $type The type of label to assign (default: 'label')
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     * @throws \Exception If the class context cannot be determined
     */
    public function execute($component, string $type = 'label')
     * Undocumented function.
     * return number of input added.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     *
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     */
    public function execute($component,string $type = 'label')
```

### Conflitto 2 (Linea 49) - Logica di Debug
```php
            if($item['function'] == 'execute'){
                return false;
            }
            if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component  ){
                return true;
            }
            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\') ){
                $reflection_class = new ReflectionClass($item['class'] );
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
            }
            return false;

           if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component){
              return true;
            }

            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\')){
                $reflection_class = new ReflectionClass($item['class']);
                if (!$reflection_class->isAbstract()) {
                    return true;
                }

            }
            return false;
```

### Conflitto 3 (Linea 108) - Concatenazione Stringhe
```php
            $label_tkey = $trans_key . '.steps.' . $val;
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key . '.fields.' . $val;
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key . '.actions.' . $val;
        }
            $label_tkey = $trans_key.'.steps.'.$val.'';
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key.'.fields.'.$val.'';
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key.'.actions.'.$val.'';
        }
```

## Soluzione Implementata ✅

### Criteri di Risoluzione

1. **Documentazione completa**: Preferire la documentazione dettagliata
2. **Leggibilità del codice**: Mantenere spazi nella concatenazione per leggibilità
3. **Funzionalità**: Preservare la logica di debug se utile
4. **Consistenza**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### ✅ DECISIONE FINALE: Versione HEAD (Documentazione completa + Spazi + Logica debug)

**Motivazione**:
- La documentazione completa è essenziale per la manutenibilità del codice
- Gli spazi nella concatenazione migliorano significativamente la leggibilità
- La logica di debug con controllo `execute` è utile per il troubleshooting
- Mantiene la coerenza con gli standard del progetto Laraxot PTVX
- Rispetta le regole di tipizzazione e documentazione PHPDoc

#### Strategia di Risoluzione per tutti i conflitti:
1. **Conflitto PHPDoc**: Mantenere documentazione completa HEAD
2. **Conflitto logica debug**: Mantenere versione HEAD con controllo `execute`
3. **Conflitto concatenazione**: Mantenere spazi per leggibilità (HEAD)
4. **Conflitto formattazione**: Uniformare indentazione e spazi

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto 1)
     * Automatically assigns a label to a Filament component based on translation keys.
     * If the translation does not exist, it is created with the default value.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     * @param string $type The type of label to assign (default: 'label')
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     * @throws \Exception If the class context cannot be determined
     */
    public function execute($component, string $type = 'label')
     * Undocumented function.
     * return number of input added.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     *
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     */
    public function execute($component,string $type = 'label')

// DOPO (risolto)
     * Automatically assigns a label to a Filament component based on translation keys.
     * If the translation does not exist, it is created with the default value.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     * @param string $type The type of label to assign (default: 'label')
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     * @throws \Exception If the class context cannot be determined
     */
    public function execute($component, string $type = 'label')
```

```php
// PRIMA (conflitto 2)
            if($item['function'] == 'execute'){
                return false;
            }
            if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component  ){
                return true;
            }
            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\') ){
                $reflection_class = new ReflectionClass($item['class'] );
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
            }
            return false;

           if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component){
              return true;
            }

            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\')){
                $reflection_class = new ReflectionClass($item['class']);
                if (!$reflection_class->isAbstract()) {
                    return true;
                }

            }
            return false;

// DOPO (risolto)
            if($item['function'] == 'execute'){
                return false;
            }
            if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component  ){
                return true;
            }
            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\') ){
                $reflection_class = new ReflectionClass($item['class'] );
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
            }
            return false;
```

```php
// PRIMA (conflitto 3)
            $label_tkey = $trans_key . '.steps.' . $val;
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key . '.fields.' . $val;
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key . '.actions.' . $val;
        }
            $label_tkey = $trans_key.'.steps.'.$val.'';
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key.'.fields.'.$val.'';
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key.'.actions.'.$val.'';
        }

// DOPO (risolto)
            $label_tkey = $trans_key . '.steps.' . $val;
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key . '.fields.' . $val;
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key . '.actions.' . $val;
        }
```

## Giustificazione Tecnica

### Perché la versione HEAD?

1. **Documentazione Completa**: Essenziale per la manutenibilità del codice
2. **Leggibilità**: Gli spazi nella concatenazione rendono il codice più leggibile
3. **Debug Utile**: La logica di debug può essere utile per troubleshooting
4. **Consistenza**: Mantiene gli standard del progetto

### Impatto

- ✅ Miglioramento della documentazione
- ✅ Aumento della leggibilità del codice
- ✅ Mantenimento della funzionalità di debug
- ✅ Consistenza con gli standard del progetto

## Collegamenti Correlati

- [Filament Translations](../filament-translations.md)
- [Translation Standards](../translation-standards.md)
- [Best Practices](../translation-keys-best-practices.md)
- [PHPStan Level 10 Fixes](../phpstan-level10-fixes.md)

## Note per Sviluppatori Futuri

1. **Documentazione**: Mantenere sempre documentazione completa e dettagliata
2. **Leggibilità**: Utilizzare spazi nella concatenazione per migliorare la leggibilità
3. **Debug**: Preservare la logica di debug quando utile
4. **Consistenza**: Seguire sempre gli standard del progetto

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Actions/Filament/AutoLabelAction.php`
- **Tipo Conflitto**: Documentazione e formattazione codice
- **Scelta**: Versione HEAD (documentazione completa + spazi)


<a id="conflict-resolution-readtranslationfileaction-d97ac9508f"></a>

## Risoluzione Conflitto ReadTranslationFileAction

Fonte `conflict-resolution-readtranslationfileaction.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Risoluzione Conflitto ReadTranslationFileAction"
module: "Lang"
type: concept
tags: [migration, filament]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Risoluzione Conflitto ReadTranslationFileAction

## Problema Identificato

Il file `Modules/Lang/app/Actions/ReadTranslationFileAction.php` presenta conflitti Git relativi alla localizzazione dei messaggi di errore e commenti. I conflitti riguardano:

1. **Linea 14**: Documentazione PHPDoc in inglese vs italiano
2. **Linea 31**: Messaggi di errore in inglese vs italiano
3. **Linea 66**: Documentazione PHPDoc in inglese vs italiano
4. **Linea 88**: Documentazione PHPDoc in inglese vs italiano
5. **Linea 111**: Commenti PHPStan in inglese vs italiano

## Analisi del Conflitto

### Conflitto 1 (Linea 14) - Documentazione PHPDoc
```php
     * Read the content of a translation file.
     *
     * @param string $filePath Path to the translation file
     * @return array<string, mixed> Content of the translation file
     * @throws \Exception If the file does not exist or is not readable
     * Legge il contenuto di un file di traduzione.
     *
     * @param string $filePath Percorso del file di traduzione
     * @return array<string, mixed> Contenuto del file di traduzione
     * @throws \Exception Se il file non esiste o non è leggibile
```

### Conflitto 2 (Linea 31) - Messaggi di Errore
```php
            throw new \Exception("Translation file not found: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("Translation file not readable: {$filePath}");
        }

        // Load the translation file
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("Invalid translation file: {$filePath}");
        }
        // @phpstan-ignore return.type
            throw new \Exception("File di traduzione non trovato: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("File di traduzione non leggibile: {$filePath}");
        }

        // Carica il file di traduzione
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("File di traduzione non valido: {$filePath}");
        }
        /** @phpstan-ignore-next-line */
```

## Soluzione Implementata

### Criteri di Risoluzione

1. **Consistenza con il progetto**: Il progetto utilizza italiano per la documentazione utente
2. **Standard PHPStan**: Utilizzare la sintassi moderna `/** @phpstan-ignore-next-line */`
3. **Leggibilità**: Mantenere commenti chiari e descrittivi
4. **Manutenibilità**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### Scelta: Versione Italiana (Branch 7f8122e)

**Motivazione**:
- Il progetto PTVX utilizza italiano come lingua principale
- I messaggi di errore devono essere comprensibili agli utenti finali
- La documentazione PHPDoc in italiano è più coerente con il resto del progetto
- La sintassi PHPStan moderna è preferibile

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto)
     * Read the content of a translation file.
     *
     * @param string $filePath Path to the translation file
     * @return array<string, mixed> Content of the translation file
     * @throws \Exception If the file does not exist or is not readable
     * Legge il contenuto di un file di traduzione.
     *
     * @param string $filePath Percorso del file di traduzione
     * @return array<string, mixed> Contenuto del file di traduzione
     * @throws \Exception Se il file non esiste o non è leggibile

// DOPO (risolto)
     * Legge il contenuto di un file di traduzione.
     *
     * @param string $filePath Percorso del file di traduzione
     * @return array<string, mixed> Contenuto del file di traduzione
     * @throws \Exception Se il file non esiste o non è leggibile
```

```php
// PRIMA (conflitto)
            throw new \Exception("Translation file not found: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("Translation file not readable: {$filePath}");
        }

        // Load the translation file
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("Invalid translation file: {$filePath}");
        }
        // @phpstan-ignore return.type
            throw new \Exception("File di traduzione non trovato: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("File di traduzione non leggibile: {$filePath}");
        }

        // Carica il file di traduzione
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("File di traduzione non valido: {$filePath}");
        }
        /** @phpstan-ignore-next-line */

// DOPO (risolto)
            throw new \Exception("File di traduzione non trovato: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("File di traduzione non leggibile: {$filePath}");
        }

        // Carica il file di traduzione
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("File di traduzione non valido: {$filePath}");
        }
        /** @phpstan-ignore-next-line */
```

## Giustificazione Tecnica

### Perché la versione italiana?

1. **Coerenza del Progetto**: PTVX è un sistema italiano per il settore pubblico
2. **Utenti Finali**: I messaggi di errore devono essere in italiano
3. **Documentazione**: La documentazione PHPDoc in italiano è più accessibile
4. **Standard PHPStan**: Utilizzo della sintassi moderna `/** @phpstan-ignore-next-line */`

### Impatto

- ✅ Miglioramento della coerenza linguistica
- ✅ Messaggi di errore più comprensibili
- ✅ Documentazione più accessibile
- ✅ Conformità agli standard PHPStan moderni

## Collegamenti Correlati

- [Translation Standards](../translation-standards.md)
- [PHPStan Level 10 Fixes](../phpstan-level10-fixes.md)
- [Translation File Management](../translation-file-management.md)
- [Best Practices](../translation-keys-best-practices.md)

## Note per Sviluppatori Futuri

1. **Lingua**: Utilizzare sempre italiano per messaggi utente e documentazione
2. **PHPStan**: Preferire la sintassi `/** @phpstan-ignore-next-line */`
3. **Commenti**: Mantenere commenti chiari e descrittivi
4. **Coerenza**: Seguire le convenzioni linguistiche del progetto

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Actions/ReadTranslationFileAction.php`
- **Tipo Conflitto**: Localizzazione e documentazione
- **Scelta**: Versione italiana (Branch 7f8122e)
# Risoluzione Conflitto ReadTranslationFileAction

## Problema Identificato

Il file `Modules/Lang/app/Actions/ReadTranslationFileAction.php` presenta conflitti Git relativi alla localizzazione dei messaggi di errore e commenti. I conflitti riguardano:

1. **Linea 14**: Documentazione PHPDoc in inglese vs italiano
2. **Linea 31**: Messaggi di errore in inglese vs italiano
3. **Linea 66**: Documentazione PHPDoc in inglese vs italiano
4. **Linea 88**: Documentazione PHPDoc in inglese vs italiano
5. **Linea 111**: Commenti PHPStan in inglese vs italiano

## Analisi del Conflitto

### Conflitto 1 (Linea 14) - Documentazione PHPDoc
```php
     * Read the content of a translation file.
     *
     * @param string $filePath Path to the translation file
     * @return array<string, mixed> Content of the translation file
     * @throws \Exception If the file does not exist or is not readable
     * Legge il contenuto di un file di traduzione.
     *
     * @param string $filePath Percorso del file di traduzione
     * @return array<string, mixed> Contenuto del file di traduzione
     * @throws \Exception Se il file non esiste o non è leggibile
```

### Conflitto 2 (Linea 31) - Messaggi di Errore
```php
            throw new \Exception("Translation file not found: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("Translation file not readable: {$filePath}");
        }

        // Load the translation file
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("Invalid translation file: {$filePath}");
        }
        // @phpstan-ignore return.type
            throw new \Exception("File di traduzione non trovato: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("File di traduzione non leggibile: {$filePath}");
        }

        // Carica il file di traduzione
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("File di traduzione non valido: {$filePath}");
        }
        /** @phpstan-ignore-next-line */
```

## Soluzione Implementata

### Criteri di Risoluzione

1. **Consistenza con il progetto**: Il progetto utilizza italiano per la documentazione utente
2. **Standard PHPStan**: Utilizzare la sintassi moderna `/** @phpstan-ignore-next-line */`
3. **Leggibilità**: Mantenere commenti chiari e descrittivi
4. **Manutenibilità**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### Scelta: Versione Italiana (Branch 7f8122e)

**Motivazione**:
- Il progetto PTVX utilizza italiano come lingua principale
- I messaggi di errore devono essere comprensibili agli utenti finali
- La documentazione PHPDoc in italiano è più coerente con il resto del progetto
- La sintassi PHPStan moderna è preferibile

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto)
     * Read the content of a translation file.
     *
     * @param string $filePath Path to the translation file
     * @return array<string, mixed> Content of the translation file
     * @throws \Exception If the file does not exist or is not readable
     * Legge il contenuto di un file di traduzione.
     *
     * @param string $filePath Percorso del file di traduzione
     * @return array<string, mixed> Contenuto del file di traduzione
     * @throws \Exception Se il file non esiste o non è leggibile

// DOPO (risolto)
     * Legge il contenuto di un file di traduzione.
     *
     * @param string $filePath Percorso del file di traduzione
     * @return array<string, mixed> Contenuto del file di traduzione
     * @throws \Exception Se il file non esiste o non è leggibile
```

```php
// PRIMA (conflitto)
            throw new \Exception("Translation file not found: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("Translation file not readable: {$filePath}");
        }

        // Load the translation file
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("Invalid translation file: {$filePath}");
        }
        // @phpstan-ignore return.type
            throw new \Exception("File di traduzione non trovato: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("File di traduzione non leggibile: {$filePath}");
        }

        // Carica il file di traduzione
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("File di traduzione non valido: {$filePath}");
        }
        /** @phpstan-ignore-next-line */

// DOPO (risolto)
            throw new \Exception("File di traduzione non trovato: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("File di traduzione non leggibile: {$filePath}");
        }

        // Carica il file di traduzione
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("File di traduzione non valido: {$filePath}");
        }
        /** @phpstan-ignore-next-line */
```

## Giustificazione Tecnica

### Perché la versione italiana?

1. **Coerenza del Progetto**: PTVX è un sistema italiano per il settore pubblico
2. **Utenti Finali**: I messaggi di errore devono essere in italiano
3. **Documentazione**: La documentazione PHPDoc in italiano è più accessibile
4. **Standard PHPStan**: Utilizzo della sintassi moderna `/** @phpstan-ignore-next-line */`

### Impatto

- ✅ Miglioramento della coerenza linguistica
- ✅ Messaggi di errore più comprensibili
- ✅ Documentazione più accessibile
- ✅ Conformità agli standard PHPStan moderni

## Collegamenti Correlati

- [Translation Standards](../translation-standards.md)
- [PHPStan Level 10 Fixes](../phpstan-level10-fixes.md)
- [Translation File Management](../translation-file-management.md)
- [Best Practices](../translation-keys-best-practices.md)

## Note per Sviluppatori Futuri

1. **Lingua**: Utilizzare sempre italiano per messaggi utente e documentazione
2. **PHPStan**: Preferire la sintassi `/** @phpstan-ignore-next-line */`
3. **Commenti**: Mantenere commenti chiari e descrittivi
4. **Coerenza**: Seguire le convenzioni linguistiche del progetto

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Actions/ReadTranslationFileAction.php`
- **Tipo Conflitto**: Localizzazione e documentazione
- **Scelta**: Versione italiana (Branch 7f8122e)


<a id="conflict-resolution-writetranslationfileaction-094d11f1fa"></a>

## Risoluzione Conflitto WriteTranslationFileAction

Fonte `conflict-resolution-writetranslationfileaction.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Risoluzione Conflitto WriteTranslationFileAction"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Risoluzione Conflitto WriteTranslationFileAction

## Problema Identificato

Il file `Modules/Lang/app/Actions/WriteTranslationFileAction.php` presenta conflitti Git relativi a:

1. **Linea 44**: Commento in italiano vs italiano (differenza di coniugazione)
2. **Linea 119**: Commento PHPStan in formato vecchio vs nuovo

## Analisi del Conflitto

### Conflitto 1 (Linea 44) - Commento Cache
```php
        // Pulisce la cache delle traduzioni
        // Pulisci la cache delle traduzioni
```

**Problema**: Differenza di coniugazione del verbo "pulire" (pulisce vs pulisci)

### Conflitto 2 (Linea 119) - Commento PHPStan
```php
            /** @phpstan-ignore method.notFound */
            /** @phpstan-ignore-next-line */
```

**Problema**: Differenza nella sintassi del commento PHPStan

## Soluzione Implementata

### Criteri di Risoluzione

1. **Coerenza linguistica**: Mantenere la coniugazione corretta in italiano
2. **Standard PHPStan**: Utilizzare la sintassi moderna `/** @phpstan-ignore-next-line */`
3. **Leggibilità**: Mantenere commenti chiari e descrittivi
4. **Manutenibilità**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### Scelta: Versione Branch 7f8122e

**Motivazione**:
- "Pulisci" è la forma imperativa corretta per un commento che descrive un'azione
- La sintassi PHPStan moderna è preferibile
- Mantiene coerenza con il resto del progetto

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto 1)
        // Pulisce la cache delle traduzioni
        // Pulisci la cache delle traduzioni

// DOPO (risolto)
        // Pulisci la cache delle traduzioni
```

```php
// PRIMA (conflitto 2)
            /** @phpstan-ignore method.notFound */
            /** @phpstan-ignore-next-line */

// DOPO (risolto)
            /** @phpstan-ignore-next-line */
```

## Giustificazione Tecnica

### Perché "Pulisci" invece di "Pulisce"?

1. **Imperativo vs Indicativo**: Il commento descrive un'azione da eseguire, quindi l'imperativo è più appropriato
2. **Chiarezza**: "Pulisci" è più diretto e chiaro per uno sviluppatore
3. **Coerenza**: Mantiene lo stile imperativo usato in altri commenti del progetto

### Perché la sintassi PHPStan moderna?

1. **Standard Attuale**: `/** @phpstan-ignore-next-line */` è la sintassi raccomandata
2. **Precisione**: Indica esattamente quale linea ignorare
3. **Manutenibilità**: Più facile da gestire e comprendere

### Impatto

- ✅ Miglioramento della chiarezza dei commenti
- ✅ Conformità agli standard PHPStan moderni
- ✅ Coerenza linguistica del progetto
- ✅ Mantenimento della funzionalità

## Collegamenti Correlati

- [Translation File Management](../translation-file-management.md)
- [PHPStan Level 10 Fixes](../phpstan-level10-fixes.md)
- [Translation Standards](../translation-standards.md)
- [Best Practices](../translation-keys-best-practices.md)

## Note per Sviluppatori Futuri

1. **Commenti**: Utilizzare l'imperativo per commenti che descrivono azioni
2. **PHPStan**: Preferire sempre `/** @phpstan-ignore-next-line */`
3. **Coerenza**: Mantenere lo stile linguistico del progetto
4. **Chiarezza**: Scrivere commenti diretti e comprensibili

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Actions/WriteTranslationFileAction.php`
- **Tipo Conflitto**: Commenti e sintassi PHPStan
- **Scelta**: Versione Branch 7f8122e (imperativo + sintassi moderna)
# Risoluzione Conflitto WriteTranslationFileAction

## Problema Identificato

Il file `Modules/Lang/app/Actions/WriteTranslationFileAction.php` presenta conflitti Git relativi a:

1. **Linea 44**: Commento in italiano vs italiano (differenza di coniugazione)
2. **Linea 119**: Commento PHPStan in formato vecchio vs nuovo

## Analisi del Conflitto

### Conflitto 1 (Linea 44) - Commento Cache
```php
        // Pulisce la cache delle traduzioni
        // Pulisci la cache delle traduzioni
```

**Problema**: Differenza di coniugazione del verbo "pulire" (pulisce vs pulisci)

### Conflitto 2 (Linea 119) - Commento PHPStan
```php
            /** @phpstan-ignore method.notFound */
            /** @phpstan-ignore-next-line */
```

**Problema**: Differenza nella sintassi del commento PHPStan

## Soluzione Implementata

### Criteri di Risoluzione

1. **Coerenza linguistica**: Mantenere la coniugazione corretta in italiano
2. **Standard PHPStan**: Utilizzare la sintassi moderna `/** @phpstan-ignore-next-line */`
3. **Leggibilità**: Mantenere commenti chiari e descrittivi
4. **Manutenibilità**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### Scelta: Versione Branch 7f8122e

**Motivazione**:
- "Pulisci" è la forma imperativa corretta per un commento che descrive un'azione
- La sintassi PHPStan moderna è preferibile
- Mantiene coerenza con il resto del progetto

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto 1)
        // Pulisce la cache delle traduzioni
        // Pulisci la cache delle traduzioni

// DOPO (risolto)
        // Pulisci la cache delle traduzioni
```

```php
// PRIMA (conflitto 2)
            /** @phpstan-ignore method.notFound */
            /** @phpstan-ignore-next-line */

// DOPO (risolto)
            /** @phpstan-ignore-next-line */
```

## Giustificazione Tecnica

### Perché "Pulisci" invece di "Pulisce"?

1. **Imperativo vs Indicativo**: Il commento descrive un'azione da eseguire, quindi l'imperativo è più appropriato
2. **Chiarezza**: "Pulisci" è più diretto e chiaro per uno sviluppatore
3. **Coerenza**: Mantiene lo stile imperativo usato in altri commenti del progetto

### Perché la sintassi PHPStan moderna?

1. **Standard Attuale**: `/** @phpstan-ignore-next-line */` è la sintassi raccomandata
2. **Precisione**: Indica esattamente quale linea ignorare
3. **Manutenibilità**: Più facile da gestire e comprendere

### Impatto

- ✅ Miglioramento della chiarezza dei commenti
- ✅ Conformità agli standard PHPStan moderni
- ✅ Coerenza linguistica del progetto
- ✅ Mantenimento della funzionalità

## Collegamenti Correlati

- [Translation File Management](../translation-file-management.md)
- [PHPStan Level 10 Fixes](../phpstan-level10-fixes.md)
- [Translation Standards](../translation-standards.md)
- [Best Practices](../translation-keys-best-practices.md)

## Note per Sviluppatori Futuri

1. **Commenti**: Utilizzare l'imperativo per commenti che descrivono azioni
2. **PHPStan**: Preferire sempre `/** @phpstan-ignore-next-line */`
3. **Coerenza**: Mantenere lo stile linguistico del progetto
4. **Chiarezza**: Scrivere commenti diretti e comprensibili

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Actions/WriteTranslationFileAction.php`
- **Tipo Conflitto**: Commenti e sintassi PHPStan
- **Scelta**: Versione Branch 7f8122e (imperativo + sintassi moderna)


<a id="conflict-resolution-autolabelaction-86b03c421a"></a>

## Risoluzione Conflitto AutoLabelAction

Fonte `conflict_resolution_autolabelaction.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Risoluzione Conflitto AutoLabelAction"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Risoluzione Conflitto AutoLabelAction

## Problema Identificato

Il file `Modules/Lang/app/Actions/Filament/AutoLabelAction.php` presenta conflitti Git complessi relativi a:

1. **Linea 25**: Documentazione PHPDoc completa vs incompleta
2. **Linea 49**: Logica di debug vs logica semplificata
3. **Linea 108**: Concatenazione stringhe con spazi vs senza spazi
4. **Linea 185**: Concatenazione stringhe con spazi vs senza spazi

## Analisi del Conflitto

### Conflitto 1 (Linea 25) - Documentazione PHPDoc
```php
     * Automatically assigns a label to a Filament component based on translation keys.
     * If the translation does not exist, it is created with the default value.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     * @param string $type The type of label to assign (default: 'label')
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     * @throws \Exception If the class context cannot be determined
     */
    public function execute($component, string $type = 'label')
     * Undocumented function.
     * return number of input added.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     *
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     */
    public function execute($component,string $type = 'label')
```

### Conflitto 2 (Linea 49) - Logica di Debug
```php
            if($item['function'] == 'execute'){
                return false;
            }
            if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component  ){
                return true;
            }
            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\') ){
                $reflection_class = new ReflectionClass($item['class'] );
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
            }
            return false;

           if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component){
              return true;
            }

            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\')){
                $reflection_class = new ReflectionClass($item['class']);
                if (!$reflection_class->isAbstract()) {
                    return true;
                }

            }
            return false;
```

### Conflitto 3 (Linea 108) - Concatenazione Stringhe
```php
            $label_tkey = $trans_key . '.steps.' . $val;
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key . '.fields.' . $val;
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key . '.actions.' . $val;
        }
            $label_tkey = $trans_key.'.steps.'.$val.'';
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key.'.fields.'.$val.'';
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key.'.actions.'.$val.'';
        }
```

## Soluzione Implementata ✅

### Criteri di Risoluzione

1. **Documentazione completa**: Preferire la documentazione dettagliata
2. **Leggibilità del codice**: Mantenere spazi nella concatenazione per leggibilità
3. **Funzionalità**: Preservare la logica di debug se utile
4. **Consistenza**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### ✅ DECISIONE FINALE: Versione HEAD (Documentazione completa + Spazi + Logica debug)

**Motivazione**:
- La documentazione completa è essenziale per la manutenibilità del codice
- Gli spazi nella concatenazione migliorano significativamente la leggibilità
- La logica di debug con controllo `execute` è utile per il troubleshooting
- Mantiene la coerenza con gli standard del progetto Laraxot PTVX
- Rispetta le regole di tipizzazione e documentazione PHPDoc

#### Strategia di Risoluzione per tutti i conflitti:
1. **Conflitto PHPDoc**: Mantenere documentazione completa HEAD
2. **Conflitto logica debug**: Mantenere versione HEAD con controllo `execute`
3. **Conflitto concatenazione**: Mantenere spazi per leggibilità (HEAD)
4. **Conflitto formattazione**: Uniformare indentazione e spazi

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto 1)
     * Automatically assigns a label to a Filament component based on translation keys.
     * If the translation does not exist, it is created with the default value.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     * @param string $type The type of label to assign (default: 'label')
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     * @throws \Exception If the class context cannot be determined
     */
    public function execute($component, string $type = 'label')
     * Undocumented function.
     * return number of input added.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     *
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     */
    public function execute($component,string $type = 'label')

// DOPO (risolto)
     * Automatically assigns a label to a Filament component based on translation keys.
     * If the translation does not exist, it is created with the default value.
     *
     * @param Field|BaseFilter|Column|Step|Action|TableAction $component
     * @param string $type The type of label to assign (default: 'label')
     * @return Field|BaseFilter|Column|Step|Action|TableAction
     * @throws \Exception If the class context cannot be determined
     */
    public function execute($component, string $type = 'label')
```

```php
// PRIMA (conflitto 2)
            if($item['function'] == 'execute'){
                return false;
            }
            if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component  ){
                return true;
            }
            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\') ){
                $reflection_class = new ReflectionClass($item['class'] );
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
            }
            return false;

           if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component){
              return true;
            }

            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\')){
                $reflection_class = new ReflectionClass($item['class']);
                if (!$reflection_class->isAbstract()) {
                    return true;
                }

            }
            return false;

// DOPO (risolto)
            if($item['function'] == 'execute'){
                return false;
            }
            if(isset($item['object']) && Str::startsWith($item['object']::class, 'Modules\\') && $item['object'] != $component  ){
                return true;
            }
            if(isset($item['class']) && Str::startsWith($item['class'], 'Modules\\') ){
                $reflection_class = new ReflectionClass($item['class'] );
                if (!$reflection_class->isAbstract()) {
                    return true;
                }
            }
            return false;
```

```php
// PRIMA (conflitto 3)
            $label_tkey = $trans_key . '.steps.' . $val;
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key . '.fields.' . $val;
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key . '.actions.' . $val;
        }
            $label_tkey = $trans_key.'.steps.'.$val.'';
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key.'.fields.'.$val.'';
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key.'.actions.'.$val.'';
        }

// DOPO (risolto)
            $label_tkey = $trans_key . '.steps.' . $val;
        } else {
            Assert::string($val = $component->getName());
            $label_tkey = $trans_key . '.fields.' . $val;
        }

        if ($component instanceof Action) {
            $label_tkey = $trans_key . '.actions.' . $val;
        }
```

## Giustificazione Tecnica

### Perché la versione HEAD?

1. **Documentazione Completa**: Essenziale per la manutenibilità del codice
2. **Leggibilità**: Gli spazi nella concatenazione rendono il codice più leggibile
3. **Debug Utile**: La logica di debug può essere utile per troubleshooting
4. **Consistenza**: Mantiene gli standard del progetto

### Impatto

- ✅ Miglioramento della documentazione
- ✅ Aumento della leggibilità del codice
- ✅ Mantenimento della funzionalità di debug
- ✅ Consistenza con gli standard del progetto

## Collegamenti Correlati

- [Filament Translations](../filament-translations.md)
- [Translation Standards](../translation-standards.md)
- [Best Practices](../translation-keys-best-practices.md)
- [PHPStan Level 10 Fixes](../phpstan-level10-fixes.md)

## Note per Sviluppatori Futuri

1. **Documentazione**: Mantenere sempre documentazione completa e dettagliata
2. **Leggibilità**: Utilizzare spazi nella concatenazione per migliorare la leggibilità
3. **Debug**: Preservare la logica di debug quando utile
4. **Consistenza**: Seguire sempre gli standard del progetto

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Actions/Filament/AutoLabelAction.php`
- **Tipo Conflitto**: Documentazione e formattazione codice
- **Scelta**: Versione HEAD (documentazione completa + spazi)


<a id="conflict-resolution-readtranslationfileaction-0dbf7035ab"></a>

## Risoluzione Conflitto ReadTranslationFileAction

Fonte `conflict_resolution_readtranslationfileaction.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Risoluzione Conflitto ReadTranslationFileAction"
module: "Lang"
type: concept
tags: [migration, filament]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Risoluzione Conflitto ReadTranslationFileAction

## Problema Identificato

Il file `Modules/Lang/app/Actions/ReadTranslationFileAction.php` presenta conflitti Git relativi alla localizzazione dei messaggi di errore e commenti. I conflitti riguardano:

1. **Linea 14**: Documentazione PHPDoc in inglese vs italiano
2. **Linea 31**: Messaggi di errore in inglese vs italiano
3. **Linea 66**: Documentazione PHPDoc in inglese vs italiano
4. **Linea 88**: Documentazione PHPDoc in inglese vs italiano
5. **Linea 111**: Commenti PHPStan in inglese vs italiano

## Analisi del Conflitto

### Conflitto 1 (Linea 14) - Documentazione PHPDoc
```php
     * Read the content of a translation file.
     *
     * @param string $filePath Path to the translation file
     * @return array<string, mixed> Content of the translation file
     * @throws \Exception If the file does not exist or is not readable
     * Legge il contenuto di un file di traduzione.
     *
     * @param string $filePath Percorso del file di traduzione
     * @return array<string, mixed> Contenuto del file di traduzione
     * @throws \Exception Se il file non esiste o non è leggibile
```

### Conflitto 2 (Linea 31) - Messaggi di Errore
```php
            throw new \Exception("Translation file not found: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("Translation file not readable: {$filePath}");
        }

        // Load the translation file
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("Invalid translation file: {$filePath}");
        }
        // @phpstan-ignore return.type
            throw new \Exception("File di traduzione non trovato: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("File di traduzione non leggibile: {$filePath}");
        }

        // Carica il file di traduzione
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("File di traduzione non valido: {$filePath}");
        }
        /** @phpstan-ignore-next-line */
```

## Soluzione Implementata

### Criteri di Risoluzione

1. **Consistenza con il progetto**: Il progetto utilizza italiano per la documentazione utente
2. **Standard PHPStan**: Utilizzare la sintassi moderna `/** @phpstan-ignore-next-line */`
3. **Leggibilità**: Mantenere commenti chiari e descrittivi
4. **Manutenibilità**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### Scelta: Versione Italiana (Branch 7f8122e)

**Motivazione**:
- Il progetto PTVX utilizza italiano come lingua principale
- I messaggi di errore devono essere comprensibili agli utenti finali
- La documentazione PHPDoc in italiano è più coerente con il resto del progetto
- La sintassi PHPStan moderna è preferibile

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto)
     * Read the content of a translation file.
     *
     * @param string $filePath Path to the translation file
     * @return array<string, mixed> Content of the translation file
     * @throws \Exception If the file does not exist or is not readable
     * Legge il contenuto di un file di traduzione.
     *
     * @param string $filePath Percorso del file di traduzione
     * @return array<string, mixed> Contenuto del file di traduzione
     * @throws \Exception Se il file non esiste o non è leggibile

// DOPO (risolto)
     * Legge il contenuto di un file di traduzione.
     *
     * @param string $filePath Percorso del file di traduzione
     * @return array<string, mixed> Contenuto del file di traduzione
     * @throws \Exception Se il file non esiste o non è leggibile
```

```php
// PRIMA (conflitto)
            throw new \Exception("Translation file not found: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("Translation file not readable: {$filePath}");
        }

        // Load the translation file
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("Invalid translation file: {$filePath}");
        }
        // @phpstan-ignore return.type
            throw new \Exception("File di traduzione non trovato: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("File di traduzione non leggibile: {$filePath}");
        }

        // Carica il file di traduzione
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("File di traduzione non valido: {$filePath}");
        }
        /** @phpstan-ignore-next-line */

// DOPO (risolto)
            throw new \Exception("File di traduzione non trovato: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new \Exception("File di traduzione non leggibile: {$filePath}");
        }

        // Carica il file di traduzione
        $translations = require $filePath;

        if (!is_array($translations)) {
            throw new \Exception("File di traduzione non valido: {$filePath}");
        }
        /** @phpstan-ignore-next-line */
```

## Giustificazione Tecnica

### Perché la versione italiana?

1. **Coerenza del Progetto**: PTVX è un sistema italiano per il settore pubblico
2. **Utenti Finali**: I messaggi di errore devono essere in italiano
3. **Documentazione**: La documentazione PHPDoc in italiano è più accessibile
4. **Standard PHPStan**: Utilizzo della sintassi moderna `/** @phpstan-ignore-next-line */`

### Impatto

- ✅ Miglioramento della coerenza linguistica
- ✅ Messaggi di errore più comprensibili
- ✅ Documentazione più accessibile
- ✅ Conformità agli standard PHPStan moderni

## Collegamenti Correlati

- [Translation Standards](../translation-standards.md)
- [PHPStan Level 10 Fixes](../phpstan-level10-fixes.md)
- [Translation File Management](../translation-file-management.md)
- [Best Practices](../translation-keys-best-practices.md)

## Note per Sviluppatori Futuri

1. **Lingua**: Utilizzare sempre italiano per messaggi utente e documentazione
2. **PHPStan**: Preferire la sintassi `/** @phpstan-ignore-next-line */`
3. **Commenti**: Mantenere commenti chiari e descrittivi
4. **Coerenza**: Seguire le convenzioni linguistiche del progetto

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Actions/ReadTranslationFileAction.php`
- **Tipo Conflitto**: Localizzazione e documentazione
- **Scelta**: Versione italiana (Branch 7f8122e)


<a id="conflict-resolution-writetranslationfileaction-adbd99e7a7"></a>

## Risoluzione Conflitto WriteTranslationFileAction

Fonte `conflict_resolution_writetranslationfileaction.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Risoluzione Conflitto WriteTranslationFileAction"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Risoluzione Conflitto WriteTranslationFileAction

## Problema Identificato

Il file `Modules/Lang/app/Actions/WriteTranslationFileAction.php` presenta conflitti Git relativi a:

1. **Linea 44**: Commento in italiano vs italiano (differenza di coniugazione)
2. **Linea 119**: Commento PHPStan in formato vecchio vs nuovo

## Analisi del Conflitto

### Conflitto 1 (Linea 44) - Commento Cache
```php
        // Pulisce la cache delle traduzioni
        // Pulisci la cache delle traduzioni
```

**Problema**: Differenza di coniugazione del verbo "pulire" (pulisce vs pulisci)

### Conflitto 2 (Linea 119) - Commento PHPStan
```php
            /** @phpstan-ignore method.notFound */
            /** @phpstan-ignore-next-line */
```

**Problema**: Differenza nella sintassi del commento PHPStan

## Soluzione Implementata

### Criteri di Risoluzione

1. **Coerenza linguistica**: Mantenere la coniugazione corretta in italiano
2. **Standard PHPStan**: Utilizzare la sintassi moderna `/** @phpstan-ignore-next-line */`
3. **Leggibilità**: Mantenere commenti chiari e descrittivi
4. **Manutenibilità**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### Scelta: Versione Branch 7f8122e

**Motivazione**:
- "Pulisci" è la forma imperativa corretta per un commento che descrive un'azione
- La sintassi PHPStan moderna è preferibile
- Mantiene coerenza con il resto del progetto

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto 1)
        // Pulisce la cache delle traduzioni
        // Pulisci la cache delle traduzioni

// DOPO (risolto)
        // Pulisci la cache delle traduzioni
```

```php
// PRIMA (conflitto 2)
            /** @phpstan-ignore method.notFound */
            /** @phpstan-ignore-next-line */

// DOPO (risolto)
            /** @phpstan-ignore-next-line */
```

## Giustificazione Tecnica

### Perché "Pulisci" invece di "Pulisce"?

1. **Imperativo vs Indicativo**: Il commento descrive un'azione da eseguire, quindi l'imperativo è più appropriato
2. **Chiarezza**: "Pulisci" è più diretto e chiaro per uno sviluppatore
3. **Coerenza**: Mantiene lo stile imperativo usato in altri commenti del progetto

### Perché la sintassi PHPStan moderna?

1. **Standard Attuale**: `/** @phpstan-ignore-next-line */` è la sintassi raccomandata
2. **Precisione**: Indica esattamente quale linea ignorare
3. **Manutenibilità**: Più facile da gestire e comprendere

### Impatto

- ✅ Miglioramento della chiarezza dei commenti
- ✅ Conformità agli standard PHPStan moderni
- ✅ Coerenza linguistica del progetto
- ✅ Mantenimento della funzionalità

## Collegamenti Correlati

- [Translation File Management](../translation-file-management.md)
- [PHPStan Level 10 Fixes](../phpstan-level10-fixes.md)
- [Translation Standards](../translation-standards.md)
- [Best Practices](../translation-keys-best-practices.md)

## Note per Sviluppatori Futuri

1. **Commenti**: Utilizzare l'imperativo per commenti che descrivono azioni
2. **PHPStan**: Preferire sempre `/** @phpstan-ignore-next-line */`
3. **Coerenza**: Mantenere lo stile linguistico del progetto
4. **Chiarezza**: Scrivere commenti diretti e comprensibili

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Lang
- **File**: `app/Actions/WriteTranslationFileAction.php`
- **Tipo Conflitto**: Commenti e sintassi PHPStan
- **Scelta**: Versione Branch 7f8122e (imperativo + sintassi moderna)


<a id="translation-model-resolution-82dad69048"></a>

## Risoluzione Conflitto nel Modello Translation

Fonte `conflicts/translation-model-resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Risoluzione Conflitto nel Modello Translation"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
  - "../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Risoluzione Conflitto nel Modello Translation

## Panoramica

Questo documento descrive la risoluzione del conflitto git nel file `app/Models/Translation.php` del modulo Lang, che implementa il modello per la gestione delle traduzioni nell'applicazione.

## Analisi del Conflitto

Il file presenta diversi conflitti che richiedono attenzione:

1. **Importazioni duplicate**:
   - `Illuminate\Support\Facades\DB` è importato due volte
   - Sia `DB` (alias globale) che `Illuminate\Support\Facades\DB` sono importati, creando ambiguità

2. **Proprietà duplicate nella documentazione PHPDoc**:
   - Le proprietà `namespace` e `group` sono duplicate tre volte ciascuna
   - Diverse formattazioni di spazi e allineamenti nelle proprietà

3. **Implementazione del metodo `scopeSelectDistinctGroup`**:
   - Tre implementazioni diverse usando:
     - `DB::getDriverName()` e `DB::raw`
     - `\DB::getDriverName()` e `\DB::raw`
     - Conflitto nelle istruzioni di return

## Soluzione Implementata

La soluzione consiste nell'eliminare le duplicazioni e standardizzare il codice secondo le convenzioni del progetto:

### Codice Corretto

```php
<?php

declare(strict_types=1);

/**
 * @see https://github.com/barryvdh/laravel-translation-manager/blob/master/src/Models/Translation.php
 */

namespace Modules\Lang\Models;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Modules\Lang\Models\Translation.
 *
 * @property int         $id
 * @property string|null $lang
 * @property string|null $key
 * @property string|null $value
 * @property string|null $created_by
 * @property string|null $updated_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string      $namespace
 * @property string      $group
 * @property string|null $item
 *
 * @method static \Illuminate\Database\Eloquent\Builder|Translation   newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Translation   newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Translation   ofTranslatedGroup(string $group)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation   orderByGroupKeys(bool $ordered)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation   query()
 * @method static \Illuminate\Database\Eloquent\Builder|Translation   selectDistinctGroup()
 * @method static \Illuminate\Database\Eloquent\Builder|Translation   whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation   whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation   whereGroup($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation   whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation   whereItem($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation   whereKey($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation   whereLang($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation   whereNamespace($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation   whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation   whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Translation   whereValue($value)
 * @method static \Modules\Lang\Database\Factories\TranslationFactory factory($count = null, $state = [])
 *
 * @property \Modules\Xot\Contracts\ProfileContract|null $creator
 * @property \Modules\Xot\Contracts\ProfileContract|null $updater
 *
 * @mixin \Eloquent
 */
class Translation extends BaseModel
{
    final public const STATUS_SAVED = 0;

    final public const STATUS_CHANGED = 1;

    protected $fillable = [
        'id',
        'lang',
        'value',
        'namespace',
        'group',
        'item',
    ];

    // protected $table = 'ltm_translations';
    protected $guarded = ['id', 'created_at', 'updated_at'];

    /**
     * Undocumented function.
     */
    public function scopeOfTranslatedGroup(EloquentBuilder $query, string $group): QueryBuilder|EloquentBuilder
    {
        return $query->where('group', $group)->whereNotNull('value');
    }

    public function scopeOrderByGroupKeys(EloquentBuilder $query, bool $ordered): EloquentBuilder
    {
        if ($ordered) {
            $query->orderBy('group')->orderBy('key');
        }

        return $query;
    }

    public function scopeSelectDistinctGroup(EloquentBuilder $query): EloquentBuilder|QueryBuilder
    {
        $select = match (DB::getDriverName()) {
            'mysql' => 'DISTINCT `group`',
            default => 'DISTINCT "group"',
        };

        return $query->select(DB::raw($select));
    }

    /*
     * Get the current connection name for the model.
     *
     * @return string|null

    public function getConnectionName()
    {
        if ($connection = config('translation-manager.db_connection')) {
            return $connection;
        }

        return parent::getConnectionName();
    }
    */
}
```

## Dettagli delle Modifiche

1. **Correzione delle importazioni**:
   - Rimozione dell'importazione duplicata di `Illuminate\Support\Facades\DB`
   - Rimozione dell'uso diretto di `DB` come alias globale

2. **Pulizia della documentazione PHPDoc**:
   - Rimozione delle proprietà duplicate
   - Standardizzazione della formattazione delle annotazioni delle proprietà

3. **Correzione del metodo `scopeSelectDistinctGroup`**:
   - Utilizzo coerente di `DB::getDriverName()` (con il namespace importato)
   - Una singola istruzione return

## Impatto della Modifica

La correzione:

1. Migliora la leggibilità e la manutenibilità del codice
2. Elimina potenziali ambiguità e inconsistenze
3. Segue le best practice di Laravel riguardo all'uso delle Facades
4. Mantiene la funzionalità originale del modello

## Note sull'Implementazione

Per garantire la coerenza con il resto del progetto, abbiamo seguito queste linee guida:
- Utilizzo di import espliciti invece di alias globali
- Mantenimento della formattazione e dell'allineamento nel PHPDoc
- Utilizzo coerente del facade DB con il namespace importato

## Collegamento con la Documentazione Principale

Per una panoramica di tutti i conflitti risolti, vedere il documento principale sulla [risoluzione dei conflitti nel progetto](../../../../../docs/logs/conflict_resolution_progress.md).


<a id="correzioni-navigation-pattern-2025-f275795834"></a>

## Correzioni Pattern '.navigation' - Gennaio 2025

Fonte `correzioni-navigation-pattern-2025.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Correzioni Pattern '.navigation' - Gennaio 2025"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-20
module: Lang
tags: [docs, lang]
qmd: "correzioni pattern '.navigation' - gennaio 2025 lang"
~~~

</details>

# Correzioni Pattern ".navigation" - Gennaio 2025

## Data Intervento
**2025-01-22** - Sistemazione traduzioni secondo regole DRY + KISS

## Problema Identificato

I file di traduzione contenevano valori con pattern `.navigation` invece di traduzioni localizzate appropriate:

```php
// ❌ ERRATO
'navigation' => [
    'label' => 'criteri esclusione.navigation',
    'group' => 'criteri esclusione.navigation',
    'icon' => 'criteri esclusione.navigation',
],
```

**Problemi causati**:
- Valori non tradotti visibili nell'interfaccia
- Chiavi circolari che causano loop di traduzione
- Mancanza di localizzazione appropriata
- Icone non valide

## File Corretti

### 1. `Modules/Ptv/lang/it/criteri_esclusione.php`

**Prima**:
```php
'navigation' => [
    'sort' => 96,
    'icon' => 'criteri esclusione.navigation',
    'group' => 'criteri esclusione.navigation',
    'label' => 'criteri esclusione.navigation',
],
```

**Dopo**:
```php
'navigation' => [
    'name' => 'Criterio di Esclusione',
    'plural' => 'Criteri di Esclusione',
    'sort' => 96,
    'icon' => 'heroicon-o-x-circle',
    'group' => 'Configurazione',
    'label' => 'Criteri di Esclusione',
],
```

### 2. `Modules/Performance/lang/it/organizzativa.php`

**Prima**:
```php
'navigation' => [
    'label' => 'organizzativa.navigation',
    'sort' => 80,
    'icon' => 'organizzativa.navigation',
    'group' => 'organizzativa.navigation',
],
```

**Dopo**:
```php
'navigation' => [
    'name' => 'Organizzativa',
    'plural' => 'Organizzative',
    'label' => 'Organizzative',
    'sort' => 80,
    'icon' => 'heroicon-o-chart-bar',
    'group' => 'Performance',
],
```

### 3. `Modules/Pdnd/lang/it/pdnd.php`

**Prima**:
```php
'navigation' => [
    'group' => 'pdnd.navigation',
],
```

**Dopo**:
```php
'navigation' => [
    'name' => 'PDND',
    'plural' => 'PDND',
    'label' => 'PDND',
    'group' => 'Servizi Esterni',
    'icon' => 'heroicon-o-globe-alt',
    'sort' => 50,
],
```

### 4. `Modules/Ptv/lang/it/message.php`

**Prima**:
```php
'navigation' => [
    'name' => 'message',
    'plural' => 'messages',
    'group' => [
        'name' => 'Admin',
    ],
    'sort' => 80,
    'icon' => 'message.navigation',
    'label' => 'message.navigation',
],
```

**Dopo**:
```php
'navigation' => [
    'name' => 'Messaggio',
    'plural' => 'Messaggi',
    'group' => [
        'name' => 'Admin',
        'description' => 'Amministrazione e configurazione',
    ],
    'sort' => 80,
    'icon' => 'heroicon-o-chat-bubble-left-right',
    'label' => 'Messaggi',
],
```

### 5. `Modules/Ptv/lang/it/option.php`

**Prima**:
```php
'navigation' => [
    'label' => 'option.navigation',
    'group' => 'option.navigation',
    'icon' => 'option.navigation',
    'sort' => 96,
],
```

**Dopo**:
```php
'navigation' => [
    'name' => 'Opzione',
    'plural' => 'Opzioni',
    'label' => 'Opzioni',
    'group' => 'Configurazione',
    'icon' => 'heroicon-o-cog-6-tooth',
    'sort' => 96,
],
```

### 6. `Modules/Incentivi/lang/it/department.php`

**Prima**:
```php
'navigation' => [
    'label' => 'Settori',
    'sort' => 16,
    'icon' => 'department.navigation',
    'group' => 'Tabelle di supporto',
],
```

**Dopo**:
```php
'navigation' => [
    'name' => 'Settore',
    'plural' => 'Settori',
    'label' => 'Settori',
    'sort' => 16,
    'icon' => 'heroicon-o-building-office-2',
    'group' => 'Tabelle di supporto',
],
```

## Regole Applicate

### DRY (Don't Repeat Yourself)
- Eliminata duplicazione di chiavi non tradotte
- Raggruppamento logico coerente
- Icone standard Heroicons per consistenza

### KISS (Keep It Simple, Stupid)
- Traduzioni dirette e chiare
- Nomi descrittivi e intuitivi
- Struttura semplice e leggibile

## Struttura Navigation Completa

Ogni sezione `navigation` deve includere:

```php
'navigation' => [
    'name' => 'Nome Singolare',        // Obbligatorio
    'plural' => 'Nome Plurale',        // Obbligatorio
    'label' => 'Etichetta Menu',       // Obbligatorio
    'group' => 'Gruppo Menu',          // Obbligatorio
    'icon' => 'heroicon-o-icon-name',  // Raccomandato
    'sort' => 50,                      // Opzionale
],
```

## Icone Heroicons Utilizzate

- `heroicon-o-x-circle` - Criteri di esclusione
- `heroicon-o-chart-bar` - Organizzative/Performance
- `heroicon-o-globe-alt` - Servizi esterni (PDND)
- `heroicon-o-chat-bubble-left-right` - Messaggi
- `heroicon-o-cog-6-tooth` - Configurazione/Opzioni
- `heroicon-o-building-office-2` - Settori/Departmenti

## Gruppi Navigation Standardizzati

- **Configurazione** - Impostazioni e opzioni di sistema
- **Performance** - Gestione performance e valutazioni
- **Servizi Esterni** - Integrazioni e servizi esterni
- **Admin** - Amministrazione e configurazione avanzata
- **Tabelle di supporto** - Tabelle di riferimento

## Benefici Ottenuti

1. **Localizzazione Corretta**: Traduzioni in italiano appropriate
2. **Coerenza UI**: Raggruppamento logico coerente
3. **Manutenibilità**: Eliminazione di chiavi hardcoded
4. **Standard Compliance**: Rispetto delle regole di traduzione Laraxot
5. **Icone Valide**: Utilizzo di icone Heroicons standard

## Validazione

- ✅ Nessuna chiave hardcoded con ".navigation"
- ✅ Traduzioni appropriate e localizzate
- ✅ Icone standard Heroicons
- ✅ Raggruppamento logico coerente
- ✅ Struttura completa con name, plural, label, group, icon, sort

## Collegamenti

- [Errori Comuni Traduzione](raccolta-diagnostica.md#errori-comuni-traduzione-f3f7cb0fea)
- [Traduzioni Navigation Audit](raccolta-funzionalita-parte-d.md#traduzioni-navigation-2025-7a540a310b)
- [Best Practices Traduzioni](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#translation-standards-dce886a952)
- [NavigationLabelTrait Explained](../../Xot/docs/filament/navigation-label-trait-explained.md)

## Note Tecniche

- Mantenuta la struttura espansa esistente
- Preservata la sintassi array breve `[]`
- Rispettato il `declare(strict_types=1);`
- Icone scelte per semantica appropriata
- Gruppi organizzati per dominio logico

*Intervento completato il: 2025-01-22*
*Conforme alle regole DRY + KISS*


<a id="correzioni-navigation-pattern-a122e9f5de"></a>

## Correzioni Pattern '.navigation' - Gennaio 2025

Fonte `correzioni-navigation-pattern.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Correzioni Pattern '.navigation' - Gennaio 2025"
module: "Lang"
type: pattern
tags: [test, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "test 1"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Correzioni Pattern ".navigation" - Gennaio 2025

## Data Intervento
**2025-01-22** - Sistemazione traduzioni secondo regole DRY + KISS
**2025-01-22** - Sistemazione traduzioni secondo regole DRY + KISS
**[DATE]** - Sistemazione traduzioni secondo regole DRY + KISS

## Problema Identificato

I file di traduzione contenevano valori con pattern `.navigation` invece di traduzioni localizzate appropriate:

```php
// ❌ ERRATO
'navigation' => [
    'label' => 'criteri esclusione.navigation',
    'group' => 'criteri esclusione.navigation',
    'icon' => 'criteri esclusione.navigation',
],
```

**Problemi causati**:
- Valori non tradotti visibili nell'interfaccia
- Chiavi circolari che causano loop di traduzione
- Mancanza di localizzazione appropriata
- Icone non valide

## File Corretti

### 1. `Modules/Ptv/lang/it/criteri_esclusione.php`

**Prima**:
```php
'navigation' => [
    'sort' => 96,
    'icon' => 'criteri esclusione.navigation',
    'group' => 'criteri esclusione.navigation',
    'label' => 'criteri esclusione.navigation',
],
```

**Dopo**:
```php
'navigation' => [
    'name' => 'Criterio di Esclusione',
    'plural' => 'Criteri di Esclusione',
    'sort' => 96,
    'icon' => 'heroicon-o-x-circle',
    'group' => 'Configurazione',
    'label' => 'Criteri di Esclusione',
],
```

### 2. `Modules/Performance/lang/it/organizzativa.php`

**Prima**:
```php
'navigation' => [
    'label' => 'organizzativa.navigation',
    'sort' => 80,
    'icon' => 'organizzativa.navigation',
    'group' => 'organizzativa.navigation',
],
```

**Dopo**:
```php
'navigation' => [
    'name' => 'Organizzativa',
    'plural' => 'Organizzative',
    'label' => 'Organizzative',
    'sort' => 80,
    'icon' => 'heroicon-o-chart-bar',
    'group' => 'Performance',
],
```

### 3. `Modules/Pdnd/lang/it/pdnd.php`

**Prima**:
```php
'navigation' => [
    'group' => 'pdnd.navigation',
],
```

**Dopo**:
```php
'navigation' => [
    'name' => 'PDND',
    'plural' => 'PDND',
    'label' => 'PDND',
    'group' => 'Servizi Esterni',
    'icon' => 'heroicon-o-globe-alt',
    'sort' => 50,
],
```

### 4. `Modules/Ptv/lang/it/message.php`

**Prima**:
```php
'navigation' => [
    'name' => 'message',
    'plural' => 'messages',
    'group' => [
        'name' => 'Admin',
    ],
    'sort' => 80,
    'icon' => 'message.navigation',
    'label' => 'message.navigation',
],
```

**Dopo**:
```php
'navigation' => [
    'name' => 'Messaggio',
    'plural' => 'Messaggi',
    'group' => [
        'name' => 'Admin',
        'description' => 'Amministrazione e configurazione',
    ],
    'sort' => 80,
    'icon' => 'heroicon-o-chat-bubble-left-right',
    'label' => 'Messaggi',
],
```

### 5. `Modules/Ptv/lang/it/option.php`

**Prima**:
```php
'navigation' => [
    'label' => 'option.navigation',
    'group' => 'option.navigation',
    'icon' => 'option.navigation',
    'sort' => 96,
],
```

**Dopo**:
```php
'navigation' => [
    'name' => 'Opzione',
    'plural' => 'Opzioni',
    'label' => 'Opzioni',
    'group' => 'Configurazione',
    'icon' => 'heroicon-o-cog-6-tooth',
    'sort' => 96,
],
```

### 6. `Modules/Incentivi/lang/it/department.php`

**Prima**:
```php
'navigation' => [
    'label' => 'Settori',
    'sort' => 16,
    'icon' => 'department.navigation',
    'group' => 'Tabelle di supporto',
],
```

**Dopo**:
```php
'navigation' => [
    'name' => 'Settore',
    'plural' => 'Settori',
    'label' => 'Settori',
    'sort' => 16,
    'icon' => 'heroicon-o-building-office-2',
    'group' => 'Tabelle di supporto',
],
```

## Regole Applicate

### DRY (Don't Repeat Yourself)
- Eliminata duplicazione di chiavi non tradotte
- Raggruppamento logico coerente
- Icone standard Heroicons per consistenza

### KISS (Keep It Simple, Stupid)
- Traduzioni dirette e chiare
- Nomi descrittivi e intuitivi
- Struttura semplice e leggibile

## Struttura Navigation Completa

Ogni sezione `navigation` deve includere:

```php
'navigation' => [
    'name' => 'Nome Singolare',        // Obbligatorio
    'plural' => 'Nome Plurale',        // Obbligatorio
    'label' => 'Etichetta Menu',       // Obbligatorio
    'group' => 'Gruppo Menu',          // Obbligatorio
    'icon' => 'heroicon-o-icon-name',  // Raccomandato
    'sort' => 50,                      // Opzionale
],
```

## Icone Heroicons Utilizzate

- `heroicon-o-x-circle` - Criteri di esclusione
- `heroicon-o-chart-bar` - Organizzative/Performance
- `heroicon-o-globe-alt` - Servizi esterni (PDND)
- `heroicon-o-chat-bubble-left-right` - Messaggi
- `heroicon-o-cog-6-tooth` - Configurazione/Opzioni
- `heroicon-o-building-office-2` - Settori/Departmenti

## Gruppi Navigation Standardizzati

- **Configurazione** - Impostazioni e opzioni di sistema
- **Performance** - Gestione performance e valutazioni
- **Servizi Esterni** - Integrazioni e servizi esterni
- **Admin** - Amministrazione e configurazione avanzata
- **Tabelle di supporto** - Tabelle di riferimento

## Benefici Ottenuti

1. **Localizzazione Corretta**: Traduzioni in italiano appropriate
2. **Coerenza UI**: Raggruppamento logico coerente
3. **Manutenibilità**: Eliminazione di chiavi hardcoded
4. **Standard Compliance**: Rispetto delle regole di traduzione Laraxot
5. **Icone Valide**: Utilizzo di icone Heroicons standard

## Validazione

- ✅ Nessuna chiave hardcoded con ".navigation"
- ✅ Traduzioni appropriate e localizzate
- ✅ Icone standard Heroicons
- ✅ Raggruppamento logico coerente
- ✅ Struttura completa con name, plural, label, group, icon, sort

## Collegamenti

- [Errori Comuni Traduzione](raccolta-diagnostica.md#errori-comuni-traduzione-f3f7cb0fea)
- [Traduzioni Navigation Audit](raccolta-funzionalita-parte-d.md#traduzioni-navigation-2025-7a540a310b)
- [Best Practices Traduzioni](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#translation-standards-dce886a952)
- [NavigationLabelTrait Explained](../../Xot/docs/filament/navigation-label-trait-explained.md)
- [Best Practices Traduzioni](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#translation-standards-dce886a952)
- [NavigationLabelTrait Explained](../../xot/docs/filament/navigation-label-trait-explained.md)
- [Best Practices Traduzioni](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#translation-standards-dce886a952)
- [NavigationLabelTrait Explained](../../xot/docs/filament/navigation-label-trait-explained.md)

## Note Tecniche

- Mantenuta la struttura espansa esistente
- Preservata la sintassi array breve `[]`
- Rispettato il `declare(strict_types=1);`
- Icone scelte per semantica appropriata
- Gruppi organizzati per dominio logico

*Intervento completato il: 2025-01-22*
*Intervento completato il: [DATE]*
*Conforme alle regole DRY + KISS*
*Intervento completato il: [DATE]*
*Conforme alle regole DRY + KISS*
*Intervento completato il: [DATE]*
*Conforme alle regole DRY + KISS*
*Intervento completato il: [DATE]*
*Conforme alle regole DRY + KISS*
*Intervento completato il: 2025-01-22*
*Intervento completato il: [DATE]*
*Conforme alle regole DRY + KISS*


<a id="enum-translation-pattern-implementation-d851021b28"></a>

## Enum Translation Pattern - Implementazione Regola Critica

Fonte `enum-translation-pattern-implementation-.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Enum Translation Pattern - Implementazione Regola Critica"
module: "Lang"
type: pattern
tags: [lang, service, helper, text]
created: 2026-07-14
updated: 2026-07-14
qmd: "lang service helper text fix"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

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

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value.'.color');
    }

    public function getIcon(): string
    {
        return $this->transClass(self::class, $this->value.'.icon');
    }
}
```

### Pattern Errato
```php
// ❌ ERRATO - MAI USARE __() O trans() DIRETTAMENTE
public function getLabel(): string
{
    return __('ui::enum.'.$this->value.'.label');  // ❌ ERRORE CRITICO
}
```

## File Creati/Aggiornati

### 1. Regole Cursor
- **`.cursor/rules/enum-translation-pattern.mdc`** - Regola critica per enum translation
- **`.cursor/memories/enum-translation-pattern.mdc`** - Memoria permanente per enum translation

### 2. Documentazione Root
- **`docs/enum-translation-pattern.md`** - Guida completa per enum translation pattern
- **`docs/indice_documentazione.md`** - Aggiornato con nuovo collegamento

### 3. Documentazione Modulo UI
- **`laravel/Modules/UI/docs/table-layout-enum-complete-guide.md`** - Aggiornato con best practices

## Motivazione della Regola

### 1. Type Safety
- `transClass()` è tipizzato e sicuro
- Evita errori di runtime
- Migliore supporto IDE

### 2. Namespace Automatico
- Usa automaticamente il namespace della classe
- Non serve specificare manualmente il modulo
- Riduce errori di digitazione

### 3. Consistenza
- Pattern uniforme in tutto il progetto
- Facile da mantenere e debuggare
- Standardizzazione delle traduzioni

### 4. Manutenibilità
- Facile da testare
- Override per temi/moduli specifici
- Struttura gerarchica chiara

### 5. Override
- Permette override delle traduzioni
- Supporto per temi personalizzati
- Flessibilità per moduli specifici

## Struttura File di Traduzione

### Posizionamento
- **Moduli**: `Modules/{ModuleName}/lang/{locale}/enum-name.php`
- **Temi**: `Themes/{ThemeName}/lang/{locale}/enum-name.php`

### Struttura Espansa Obbligatoria
```php
// laravel/Modules/UI/lang/it/table-layout.php
return [
    'list' => [
        'label' => 'Lista',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
        'description' => 'Visualizzazione tradizionale in formato tabella',
        'tooltip' => 'Mostra i dati in righe di tabella',
        'helper_text' => 'Layout ottimizzato per dati strutturati',
    ],
    'grid' => [
        'label' => 'Griglia',
        'color' => 'success',
        'icon' => 'heroicon-o-squares-2x2',
        'description' => 'Visualizzazione a griglia responsive',
        'tooltip' => 'Mostra i dati in formato griglia con carte',
        'helper_text' => 'Layout ottimizzato per contenuti multimediali',
    ],
];
```

## Regole Fondamentali

### 1. TransTrait Obbligatorio
- **SEMPRE** `use TransTrait;` negli enum
- **SEMPRE** `declare(strict_types=1);`
- **SEMPRE** interfacce Filament appropriate

### 2. Pattern transClass()
- **SEMPRE** `$this->transClass(self::class, $this->value.'.chiave')`
- **MAI** `__()` o `trans()` direttamente
- **MAI** concatenazione manuale di stringhe

### 3. Struttura Traduzioni
- **SEMPRE** struttura espansa per tutti i valori
- **SEMPRE** `label`, `color`, `icon` per ogni valore
- **SEMPRE** chiavi in inglese, valori nella lingua target

### 4. Naming Convention
- **SEMPRE** file di traduzione con nome dell'enum
- **SEMPRE** valori enum in minuscolo
- **SEMPRE** chiavi di traduzione coerenti

## Controllo Automatico

Prima di ogni commit, verificare:
- [ ] `use TransTrait;` presente negli enum
- [ ] `transClass()` usato in tutti i metodi di traduzione
- [ ] Nessun `__()` o `trans()` diretto negli enum
- [ ] Struttura espansa nei file di traduzione
- [ ] Sincronizzazione tra lingue

## Penalità per Violazioni

- ❌ Codice non conforme
- ❌ Difficoltà di manutenzione
- ❌ Inconsistenza nelle traduzioni
- ❌ Impossibilità di override
- ❌ Errori di type safety

## Esempi di Implementazione

### Enum Status
```php
enum StatusEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case PENDING = 'pending';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value.'.label');
    }

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value.'.color');
    }

    public function getIcon(): string
    {
        return $this->transClass(self::class, $this->value.'.icon');
    }
}
```

### File di Traduzione Status
```php
// laravel/Modules/ModuleName/lang/it/status-enum.php
return [
    'active' => [
        'label' => 'Attivo',
        'color' => 'success',
        'icon' => 'heroicon-o-check-circle',
    ],
    'inactive' => [
        'label' => 'Inattivo',
        'color' => 'danger',
        'icon' => 'heroicon-o-x-circle',
    ],
    'pending' => [
        'label' => 'In Attesa',
        'color' => 'warning',
        'icon' => 'heroicon-o-clock',
    ],
];
```

## Collegamenti

- [Enum Translation Pattern](raccolta-architettura.md#enum-translation-pattern-8ff930a277)
- [TableLayoutEnum Guide](../../../../UI/docs/wiki/reference/raccolta-interfaccia-parte-f.md#table-layout-enum-complete-guide-5871580dd2)
- [Translation Management](raccolta-funzionalita-parte-e.md#translation-management-e8c2607011)

## Ultimo Aggiornamento
2025-01-27 - Implementazione completa regola critica enum translation pattern


<a id="enum-translation-pattern-implementation-implementazione-rego-5d7ea49b5e"></a>

## Enum Translation Pattern - Implementazione Regola Critica

Fonte `enum-translation-pattern-implementation-implementazione-regola-critica.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Enum Translation Pattern - Implementazione Regola Critica"
type: note
created: 2026-01-20
updated: 2026-10-20
module: Lang
tags: [docs, lang]
status: superseded
superseded_by: enum-translation-pattern-implementation-.md
~~~

</details>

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

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value.'.color');
    }

    public function getIcon(): string
    {
        return $this->transClass(self::class, $this->value.'.icon');
    }
}
```

### Pattern Errato
```php
// ❌ ERRATO - MAI USARE __() O trans() DIRETTAMENTE
public function getLabel(): string
{
    return __('ui::enum.'.$this->value.'.label');  // ❌ ERRORE CRITICO
}
```

## File Creati/Aggiornati

### 1. Regole Cursor
- **`.cursor/rules/enum-translation-pattern.mdc`** - Regola critica per enum translation
- **`.cursor/memories/enum-translation-pattern.mdc`** - Memoria permanente per enum translation

### 2. Documentazione Root
- **`docs/enum-translation-pattern.md`** - Guida completa per enum translation pattern
- **`docs/indice_documentazione.md`** - Aggiornato con nuovo collegamento

### 3. Documentazione Modulo UI
- **`laravel/Modules/UI/docs/table-layout-enum-complete-guide.md`** - Aggiornato con best practices

## Motivazione della Regola

### 1. Type Safety
- `transClass()` è tipizzato e sicuro
- Evita errori di runtime
- Migliore supporto IDE

### 2. Namespace Automatico
- Usa automaticamente il namespace della classe
- Non serve specificare manualmente il modulo
- Riduce errori di digitazione

### 3. Consistenza
- Pattern uniforme in tutto il progetto
- Facile da mantenere e debuggare
- Standardizzazione delle traduzioni

### 4. Manutenibilità
- Facile da testare
- Override per temi/moduli specifici
- Struttura gerarchica chiara

### 5. Override
- Permette override delle traduzioni
- Supporto per temi personalizzati
- Flessibilità per moduli specifici

## Struttura File di Traduzione

### Posizionamento
- **Moduli**: `Modules/{ModuleName}/lang/{locale}/enum-name.php`
- **Temi**: `Themes/{ThemeName}/lang/{locale}/enum-name.php`

### Struttura Espansa Obbligatoria
```php
// laravel/Modules/UI/lang/it/table-layout.php
return [
    'list' => [
        'label' => 'Lista',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
        'description' => 'Visualizzazione tradizionale in formato tabella',
        'tooltip' => 'Mostra i dati in righe di tabella',
        'helper_text' => 'Layout ottimizzato per dati strutturati',
    ],
    'grid' => [
        'label' => 'Griglia',
        'color' => 'success',
        'icon' => 'heroicon-o-squares-2x2',
        'description' => 'Visualizzazione a griglia responsive',
        'tooltip' => 'Mostra i dati in formato griglia con carte',
        'helper_text' => 'Layout ottimizzato per contenuti multimediali',
    ],
];
```

## Regole Fondamentali

### 1. TransTrait Obbligatorio
- **SEMPRE** `use TransTrait;` negli enum
- **SEMPRE** `declare(strict_types=1);`
- **SEMPRE** interfacce Filament appropriate

### 2. Pattern transClass()
- **SEMPRE** `$this->transClass(self::class, $this->value.'.chiave')`
- **MAI** `__()` o `trans()` direttamente
- **MAI** concatenazione manuale di stringhe

### 3. Struttura Traduzioni
- **SEMPRE** struttura espansa per tutti i valori
- **SEMPRE** `label`, `color`, `icon` per ogni valore
- **SEMPRE** chiavi in inglese, valori nella lingua target

### 4. Naming Convention
- **SEMPRE** file di traduzione con nome dell'enum
- **SEMPRE** valori enum in minuscolo
- **SEMPRE** chiavi di traduzione coerenti

## Controllo Automatico

Prima di ogni commit, verificare:
- [ ] `use TransTrait;` presente negli enum
- [ ] `transClass()` usato in tutti i metodi di traduzione
- [ ] Nessun `__()` o `trans()` diretto negli enum
- [ ] Struttura espansa nei file di traduzione
- [ ] Sincronizzazione tra lingue

## Penalità per Violazioni

- ❌ Codice non conforme
- ❌ Difficoltà di manutenzione
- ❌ Inconsistenza nelle traduzioni
- ❌ Impossibilità di override
- ❌ Errori di type safety

## Esempi di Implementazione

### Enum Status
```php
enum StatusEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case PENDING = 'pending';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value.'.label');
    }

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value.'.color');
    }

    public function getIcon(): string
    {
        return $this->transClass(self::class, $this->value.'.icon');
    }
}
```

### File di Traduzione Status
```php
// laravel/Modules/ModuleName/lang/it/status-enum.php
return [
    'active' => [
        'label' => 'Attivo',
        'color' => 'success',
        'icon' => 'heroicon-o-check-circle',
    ],
    'inactive' => [
        'label' => 'Inattivo',
        'color' => 'danger',
        'icon' => 'heroicon-o-x-circle',
    ],
    'pending' => [
        'label' => 'In Attesa',
        'color' => 'warning',
        'icon' => 'heroicon-o-clock',
    ],
];
```

## Collegamenti

- [Enum Translation Pattern](raccolta-architettura.md#enum-translation-pattern-8ff930a277)
- [TableLayoutEnum Guide](../laravel/Modules/UI/docs/table-layout-enum-complete-guide.md)
- [Translation Management](raccolta-funzionalita-parte-e.md#translation-management-e8c2607011)

## Ultimo Aggiornamento
2025-01-27 - Implementazione completa regola critica enum translation pattern


<a id="enum-translation-pattern-implementation-e34d1e5c47"></a>

## Enum Translation Pattern - Implementazione Regola Critica

Fonte `enum-translation-pattern-implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Enum Translation Pattern - Implementazione Regola Critica"
module: "Lang"
type: pattern
tags: [readme.es, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "readme.es 1"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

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

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value.'.color');
    }

    public function getIcon(): string
    {
        return $this->transClass(self::class, $this->value.'.icon');
    }
}
```

### Pattern Errato
```php
// ❌ ERRATO - MAI USARE __() O trans() DIRETTAMENTE
public function getLabel(): string
{
    return __('ui::enum.'.$this->value.'.label');  // ❌ ERRORE CRITICO
}
```

## File Creati/Aggiornati

### 1. Regole Cursor
- **`.cursor/rules/enum-translation-pattern.mdc`** - Regola critica per enum translation
- **`.cursor/memories/enum-translation-pattern.mdc`** - Memoria permanente per enum translation

### 2. Documentazione Root
- **`docs/enum-translation-pattern.md`** - Guida completa per enum translation pattern
- **`docs/indice_documentazione.md`** - Aggiornato con nuovo collegamento

### 3. Documentazione Modulo UI
- **`laravel/Modules/UI/docs/table-layout-enum-complete-guide.md`** - Aggiornato con best practices

## Motivazione della Regola

### 1. Type Safety
- `transClass()` è tipizzato e sicuro
- Evita errori di runtime
- Migliore supporto IDE

### 2. Namespace Automatico
- Usa automaticamente il namespace della classe
- Non serve specificare manualmente il modulo
- Riduce errori di digitazione

### 3. Consistenza
- Pattern uniforme in tutto il progetto
- Facile da mantenere e debuggare
- Standardizzazione delle traduzioni

### 4. Manutenibilità
- Facile da testare
- Override per temi/moduli specifici
- Struttura gerarchica chiara

### 5. Override
- Permette override delle traduzioni
- Supporto per temi personalizzati
- Flessibilità per moduli specifici

## Struttura File di Traduzione

### Posizionamento
- **Moduli**: `Modules/{ModuleName}/lang/{locale}/enum-name.php`
- **Temi**: `Themes/{ThemeName}/lang/{locale}/enum-name.php`

### Struttura Espansa Obbligatoria
```php
// laravel/Modules/UI/lang/it/table-layout.php
return [
    'list' => [
        'label' => 'Lista',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
        'description' => 'Visualizzazione tradizionale in formato tabella',
        'tooltip' => 'Mostra i dati in righe di tabella',
        'helper_text' => 'Layout ottimizzato per dati strutturati',
    ],
    'grid' => [
        'label' => 'Griglia',
        'color' => 'success',
        'icon' => 'heroicon-o-squares-2x2',
        'description' => 'Visualizzazione a griglia responsive',
        'tooltip' => 'Mostra i dati in formato griglia con carte',
        'helper_text' => 'Layout ottimizzato per contenuti multimediali',
    ],
];
```

## Regole Fondamentali

### 1. TransTrait Obbligatorio
- **SEMPRE** `use TransTrait;` negli enum
- **SEMPRE** `declare(strict_types=1);`
- **SEMPRE** interfacce Filament appropriate

### 2. Pattern transClass()
- **SEMPRE** `$this->transClass(self::class, $this->value.'.chiave')`
- **MAI** `__()` o `trans()` direttamente
- **MAI** concatenazione manuale di stringhe

### 3. Struttura Traduzioni
- **SEMPRE** struttura espansa per tutti i valori
- **SEMPRE** `label`, `color`, `icon` per ogni valore
- **SEMPRE** chiavi in inglese, valori nella lingua target

### 4. Naming Convention
- **SEMPRE** file di traduzione con nome dell'enum
- **SEMPRE** valori enum in minuscolo
- **SEMPRE** chiavi di traduzione coerenti

## Controllo Automatico

Prima di ogni commit, verificare:
- [ ] `use TransTrait;` presente negli enum
- [ ] `transClass()` usato in tutti i metodi di traduzione
- [ ] Nessun `__()` o `trans()` diretto negli enum
- [ ] Struttura espansa nei file di traduzione
- [ ] Sincronizzazione tra lingue

## Penalità per Violazioni

- ❌ Codice non conforme
- ❌ Difficoltà di manutenzione
- ❌ Inconsistenza nelle traduzioni
- ❌ Impossibilità di override
- ❌ Errori di type safety

## Esempi di Implementazione

### Enum Status
```php
enum StatusEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case PENDING = 'pending';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value.'.label');
    }

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value.'.color');
    }

    public function getIcon(): string
    {
        return $this->transClass(self::class, $this->value.'.icon');
    }
}
```

### File di Traduzione Status
```php
// laravel/Modules/ModuleName/lang/it/status-enum.php
return [
    'active' => [
        'label' => 'Attivo',
        'color' => 'success',
        'icon' => 'heroicon-o-check-circle',
    ],
    'inactive' => [
        'label' => 'Inattivo',
        'color' => 'danger',
        'icon' => 'heroicon-o-x-circle',
    ],
    'pending' => [
        'label' => 'In Attesa',
        'color' => 'warning',
        'icon' => 'heroicon-o-clock',
    ],
];
```

## Collegamenti

- [Enum Translation Pattern](raccolta-architettura.md#enum-translation-pattern-8ff930a277)
- [TableLayoutEnum Guide](../../../../UI/docs/wiki/reference/raccolta-interfaccia-parte-f.md#table-layout-enum-complete-guide-5871580dd2)
- [Translation Management](raccolta-funzionalita-parte-e.md#translation-management-e8c2607011)

## Ultimo Aggiornamento
[DATE] - Implementazione completa regola critica enum translation pattern
- [TableLayoutEnum Guide](../../../../UI/docs/wiki/reference/raccolta-interfaccia-parte-f.md#table-layout-enum-complete-guide-5871580dd2)
- [Translation Management](raccolta-funzionalita-parte-e.md#translation-management-e8c2607011)

## Ultimo Aggiornamento
2025-01-27 - Implementazione completa regola critica enum translation pattern


<a id="enum-translation-pattern-8ff930a277"></a>

## Enum Translation Pattern - Regola Critica

Fonte `enum-translation-pattern.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Enum Translation Pattern - Regola Critica"
module: "Lang"
type: pattern
tags: [lang, service, helper, text]
created: 2026-07-14
updated: 2026-07-14
qmd: "lang service helper text"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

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
    {
        return $this->transClass(self::class, $this->value.'.label');
    }

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value.'.color');
    }

    public function getIcon(): string
    {
        return $this->transClass(self::class, $this->value.'.icon');
    }

    public function getDescription(): string
    {
        return $this->transClass(self::class, $this->value.'.description');
    }

    public function getTooltip(): string
    {
        return $this->transClass(self::class, $this->value.'.tooltip');
    }

    public function getHelperText(): string
    {
        return $this->transClass(self::class, $this->value.'.helper_text');
    }
}
```

### ❌ ERRATO - MAI FARE QUESTO

```php
// ❌ ERRATO - MAI USARE __() O trans() DIRETTAMENTE
public function getLabel(): string
{
    return __('ui::table-layout.'.$this->value.'.label');  // ❌ ERRORE CRITICO
}

public function getColor(): string
{
    return trans('ui::table-layout.'.$this->value.'.color');  // ❌ ERRORE CRITICO
}
```

## Struttura File di Traduzione

### Posizionamento
- **Moduli**: `Modules/{ModuleName}/lang/{locale}/enum-name.php`
- **Temi**: `Themes/{ThemeName}/lang/{locale}/enum-name.php`

### Struttura Espansa Obbligatoria
```php
// laravel/Modules/UI/lang/it/table-layout.php
return [
    'list' => [
        'label' => 'Lista',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
        'description' => 'Visualizzazione tradizionale in formato tabella',
        'tooltip' => 'Mostra i dati in righe di tabella',
        'helper_text' => 'Layout ottimizzato per dati strutturati',
    ],
    'grid' => [
        'label' => 'Griglia',
        'color' => 'success',
        'icon' => 'heroicon-o-squares-2x2',
        'description' => 'Visualizzazione a griglia responsive',
        'tooltip' => 'Mostra i dati in formato griglia con carte',
        'helper_text' => 'Layout ottimizzato per contenuti multimediali',
    ],
];
```

## Motivazione

### 1. Type Safety
- `transClass()` è tipizzato e sicuro
- Evita errori di runtime
- Migliore supporto IDE

### 2. Namespace Automatico
- Usa automaticamente il namespace della classe
- Non serve specificare manualmente il modulo
- Riduce errori di digitazione

### 3. Consistenza
- Pattern uniforme in tutto il progetto
- Facile da mantenere e debuggare
- Standardizzazione delle traduzioni

### 4. Manutenibilità
- Facile da testare
- Override per temi/moduli specifici
- Struttura gerarchica chiara

### 5. Override
- Permette override delle traduzioni
- Supporto per temi personalizzati
- Flessibilità per moduli specifici

## Regole Fondamentali

### 1. TransTrait Obbligatorio
- **SEMPRE** `use TransTrait;` negli enum
- **SEMPRE** `declare(strict_types=1);`
- **SEMPRE** interfacce Filament appropriate

### 2. Pattern transClass()
- **SEMPRE** `$this->transClass(self::class, $this->value.'.chiave')`
- **MAI** `__()` o `trans()` direttamente
- **MAI** concatenazione manuale di stringhe

### 3. Struttura Traduzioni
- **SEMPRE** struttura espansa per tutti i valori
- **SEMPRE** `label`, `color`, `icon` per ogni valore
- **SEMPRE** chiavi in inglese, valori nella lingua target

### 4. Naming Convention
- **SEMPRE** file di traduzione con nome dell'enum
- **SEMPRE** valori enum in minuscolo
- **SEMPRE** chiavi di traduzione coerenti

## Esempi di Implementazione

### Enum Status
```php
enum StatusEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case PENDING = 'pending';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value.'.label');
    }

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value.'.color');
    }

    public function getIcon(): string
    {
        return $this->transClass(self::class, $this->value.'.icon');
    }
}
```

### File di Traduzione Status
```php
// laravel/Modules/ModuleName/lang/it/status-enum.php
return [
    'active' => [
        'label' => 'Attivo',
        'color' => 'success',
        'icon' => 'heroicon-o-check-circle',
    ],
    'inactive' => [
        'label' => 'Inattivo',
        'color' => 'danger',
        'icon' => 'heroicon-o-x-circle',
    ],
    'pending' => [
        'label' => 'In Attesa',
        'color' => 'warning',
        'icon' => 'heroicon-o-clock',
    ],
];
```

## Controllo Automatico

Prima di ogni commit, verificare:
- [ ] `use TransTrait;` presente negli enum
- [ ] `transClass()` usato in tutti i metodi di traduzione
- [ ] Nessun `__()` o `trans()` diretto negli enum
- [ ] Struttura espansa nei file di traduzione
- [ ] Sincronizzazione tra lingue

## Penalità per Violazioni

- ❌ Codice non conforme
- ❌ Difficoltà di manutenzione
- ❌ Inconsistenza nelle traduzioni
- ❌ Impossibilità di override
- ❌ Errori di type safety

## Collegamenti

- [Enum Standards](enum_standards.md)
- [Translation Management](raccolta-funzionalita-parte-e.md#translation-management-e8c2607011)
- [TableLayoutEnum Guide](../../../../UI/docs/wiki/reference/raccolta-interfaccia-parte-f.md#table-layout-enum-complete-guide-5871580dd2)

## Ultimo Aggiornamento
2025-01-27 - Regola critica per enum translation pattern
[DATE] - Regola critica per enum translation pattern
[DATE] - Regola critica per enum translation pattern
[DATE] - Regola critica per enum translation pattern
[DATE] - Regola critica per enum translation pattern
2025-01-27 - Regola critica per enum translation pattern


<a id="fixes-syntax-error-transarrayaction-f3d5ba88c3"></a>

## Fix Errore Sintassi TransArrayAction

Fonte `fixes-syntax-error-transarrayaction.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Fix Errore Sintassi TransArrayAction"
module: "Lang"
type: concept
tags: [REDUNDANCY, ANALYSIS]
created: 2026-07-14
updated: 2026-07-14
qmd: "redundancy analysis"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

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

```php
public function execute(
    array $array,
    ?string $transKey  // ← Virgola rimossa
): array {
```

## Miglioramenti Aggiuntivi

1. **Tipizzazione PHPStan**: Aggiornata la documentazione PHPDoc per essere conforme a PHPStan livello 9:
   - `@param array<string, mixed> $array`
   - `@return array<string, string>`

2. **Conformità Standard**: Il file ora rispetta completamente gli standard PHPStan livello 9.

## Test di Verifica

```bash
./vendor/bin/phpstan analyse Modules/Lang/app/Actions/TransArrayAction.php --level=9
```

**Risultato**: ✅ Nessun errore

## Impatto

- ✅ Risolto errore di sintassi critico
- ✅ Migliorata tipizzazione per PHPStan livello 9
- ✅ Mantenuta funzionalità esistente
- ✅ Nessun breaking change

## Collegamenti

- [TransArrayAction.php](../../app/Actions/TransArrayAction.php)
- [TransArrayAction.php](../../../app/Actions/TransArrayAction.php)
- [PHPStan Fixes](./phpstan-fixes.md)
- [Translation Actions](./translation-actions.md)

## Note per il Futuro

- Evitare trailing comma nei parametri di funzione PHP
- Verificare sempre la sintassi prima del commit
- Utilizzare PHPStan per validazione continua
- Utilizzare PHPStan per validazione continua
- Utilizzare PHPStan per validazione continua
- Utilizzare PHPStan per validazione continua
- Utilizzare PHPStan per validazione continua


<a id="fixes-syntax-transarrayaction-b78a8e03ad"></a>

## Fix Errore Sintassi TransArrayAction

Fonte `fixes-syntax-transarrayaction.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Fix Errore Sintassi TransArrayAction"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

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
    array $array,
    ?string $transKey  // ← Virgola rimossa
): array {
```

## Miglioramenti Aggiuntivi

1. **Tipizzazione PHPStan**: Aggiornata la documentazione PHPDoc per essere conforme a PHPStan livello 9:
   - `@param array<string, mixed> $array`
   - `@return array<string, string>`

2. **Conformità Standard**: Il file ora rispetta completamente gli standard PHPStan livello 9.

## Test di Verifica

```bash
./vendor/bin/phpstan analyse Modules/Lang/app/Actions/TransArrayAction.php --level=9
```

**Risultato**: ✅ Nessun errore

## Impatto

- ✅ Risolto errore di sintassi critico
- ✅ Migliorata tipizzazione per PHPStan livello 9
- ✅ Mantenuta funzionalità esistente
- ✅ Nessun breaking change

## Collegamenti

- [TransArrayAction.php](../../app/Actions/TransArrayAction.php)
- [TransArrayAction.php](../../../app/Actions/TransArrayAction.php)
- [PHPStan Fixes](./phpstan-fixes.md)
- [Translation Actions](./translation-actions.md)

## Note per il Futuro

- Evitare trailing comma nei parametri di funzione PHP
- Verificare sempre la sintassi prima del commit
- Utilizzare PHPStan per validazione continua


<a id="ide-helper-sushi-pattern-e62deab3cf"></a>

## ide helper sushi pattern

Fonte `ide-helper-sushi-pattern.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ide helper sushi pattern"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ide helper sushi pattern"
issues: []
discussions: []
name: ide-helper-sushi-pattern
description: Pattern per gestire modelli Sushi (in-memory) durante l'analisi ide-helper
metadata:
  module: Lang
  type: architecture
  severity: medium
  status: implemented
  last_run: 2026-07-15
status: draft
~~~

</details>

# IDE Helper + Sushi: Pattern di Caricamento Lazy

## Problema

`TranslationFile` usa `Sushi` (in-memory model senza DB). Durante `php artisan ide-helper:models`:

1. IDE Helper istanzia `TranslationFile`
2. Sushi chiama `bootSushi()` durante `__construct()`
3. `bootSushi()` chiama `getRows()` per caricare i dati
4. `getRows()` esegue `File::getRequire()` sui file di traduzione
5. Se il file contiene funzioni locali (es. `merge_translation_files()`), fallisce:
   ```
   Exception: Call to undefined function merge_translation_files()
   ```

## Root Cause

Sushi non sa che è in fase di analisi statica e carica i dati come se fosse runtime.

Catena osservata il 2026-07-15:

1. ide-helper istanzia `TranslationFile`
2. trait `Sushi` → `bootSushi()` → `getRows()`
3. `GetAllTranslationAction` elenca path `Modules/*/lang/{locale}/*.php`
4. `File::getRequire($path)` esegue file loader (es. `job_core.php`, `set_default_tenant_for_urls_fields.php`)
5. Loader chiama `merge_translation_files()`: funzione **non presente** in `Helper.php` runtime (solo stub PHPStan in Xot)
6. Exception → `Could not analyze class`

### Scopo business (perché esiste TranslationFile)

- **Business:** dare a Filament/admin una tabella virtuale di tutti i file traduzione modulo, con chiave `modulo::file`, path e contenuto JSON per editing.
- **Tecnico:** Sushi evita una tabella DB dedicata; i dati vivono nel filesystem lang.
- **Conflitto:** l'analisi statica non deve eseguire loader i18n pensati per LangServiceProvider con bootstrap completo.

Vedi anche [merge-translation-files-helper](../../Xot/docs/merge-translation-files-helper.md).

## Soluzione: Guard per IDE Helper

### Implementazione

Aggiungi questo metodo a `TranslationFile`:

```php
class TranslationFile extends BaseModel {
    use Sushi;

    public function getRows(): array {
        // Skip data loading durante ide-helper per evitare side-effects
        if ($this->shouldSkipDataLoad()) {
            return [];
        }

        // Caricamento normale
        $files = app(GetAllTranslationAction::class)->execute();
        // ... resto della logica
    }

    /**
     * Ritorna true se siamo in fase di analisi statica.
     * Usato per evitare side-effects (caricamento file, accesso DB, ecc.)
     */
    private function shouldSkipDataLoad(): bool {
        // Check 1: Ambiente CLI durante ide-helper
        if (in_array('ide-helper:models', $_SERVER['argv'] ?? [], true)) {
            return true;
        }

        // Check 2: PHPStan in esecuzione
        if (defined('PHPSTAN_RUNNING')) {
            return true;
        }

        // Check 3: Environment variable esplicita
        if (getenv('IDE_HELPER_RUNNING') === '1') {
            return true;
        }

        return false;
    }
}
```

### Come Funziona

1. **Sushi riceve uno schema vuoto** → sa che il modello ha le colonne definite in `$form`
2. **getRows() non carica file** → nessun `File::getRequire()` durante analisi
3. **IDE Helper genera PHPDoc** → normale, senza errori
4. **Runtime normale** → `getRows()` carica i dati, tutto funziona

## Test

```bash
# Prima (falliva):
php artisan ide-helper:models
# Exception: Call to undefined function merge_translation_files()

# Dopo (dovrebbe passare):
php artisan ide-helper:models
# Model information was written to _ide_helper_models.php
```

## Filosofia

- **Sushi è lazy loading in-memory**: dati reali solo a runtime utente/admin
- **IDE Helper è analisi statica**: schema sì, `require` lang no
- **Lo schema `$form` basta**: colonne note senza righe
- **Religione Lang:** traduzioni = SSoT filesystem; il model è una **vista**, non il loader
- **Politica:** helper merge è di competenza Xot; Lang consuma path
- **Zen:** `return []` durante ide-helper ≠ perdita funzionalità runtime

## Run 2026-07-15

```bash
cd laravel && php artisan ide-helper:models --no-interaction
```

```text
Exception: Call to undefined function merge_translation_files()
Could not analyze class Modules\Lang\Models\TranslationFile.
```

Implementazione guard in `TranslationFile::getRows()`: **applicata** (2026-07-15).

## Pattern Applicabile Ad Altri Moduli

Se altri moduli usano `Sushi` o caricano risorse durante `__construct()`:

1. Identifica dove avviene il caricamento (getRows, boot trait, ecc.)
2. Aggiungi il guard `shouldSkipDataLoad()`
3. Restituisci dati minimi (array vuoto, schema stub, ecc.)

---

**Vedi anche:**

- [ide-helper-philosophy](../../Xot/docs/ide-helper-philosophy.md): Filosofia generale
- [merge-translation-files-helper](../../Xot/docs/merge-translation-files-helper.md): Helper loader modulare
- [ide-helper-models-wave](../../Xot/docs/ide-helper-models-wave.md): Registro wave


<a id="migration-best-practices-becb589147"></a>

## Best Practices per le Migrazioni - Modulo Lang

Fonte `migration-best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Best Practices per le Migrazioni - Modulo Lang"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Best Practices per le Migrazioni - Modulo Lang

## Panoramica

Questo documento descrive le best practices specifiche per le migrazioni del modulo Lang, che gestisce il sistema di traduzioni multilanguage del progetto.

## Struttura Standard delle Migrazioni

### Template Base

Tutte le migrazioni del modulo Lang devono seguire questo template:

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Lang\Models\Translation;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrazione per [scopo della migrazione].
 *
 * Questa migrazione gestisce [descrizione specifica].
 *
 * @see docs/migration_standards.md
 */
return new class extends XotBaseMigration
{
    /**
     * Nome della tabella.
     *
     * @var string
     */
    protected string $table = 'nome_tabella';

    /**
     * Connessione al database.
     *
     * @var string
     */
    protected ?string $connection = 'mysql';

    /**
     * Classe del modello associato.
     *
     * @var string|null
     */
    protected ?string $model_class = Translation::class;

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(
            function (Blueprint $table): void {
                // Definizione dei campi

                // Utilizziamo updateTimestamps per gestire created_at, updated_at e deleted_at
                $this->updateTimestamps($table, true);
            }
        );

        // -- UPDATE --
        $this->tableUpdate(
            function (Blueprint $table): void {
                // Verifiche e aggiornamenti

                $this->updateTimestamps($table, true);
            }
        );
    }
};
```

## Proprietà Obbligatorie

### 1. `$table`

**Definizione**: Nome della tabella nel database
**Esempio**: `protected string $table = 'language_lines';`

### 2. `$connection`

**Definizione**: Connessione al database da utilizzare
**Valori possibili**:
- `'mysql'` - Connessione principale (default)
- `'user'` - Connessione per dati utente
- `'tenant'` - Connessione per dati tenant

### 3. `$model_class`

**Definizione**: Classe del modello Eloquent associato
**Esempio**: `protected ?string $model_class = Translation::class;`

## Tabelle Specifiche del Modulo Lang

### 1. `language_lines`

Tabella principale per le traduzioni:

```php
protected string $table = 'language_lines';
protected ?string $connection = 'mysql';
protected ?string $model_class = Translation::class;
```

**Campi**:
- `id` - Chiave primaria
- `group` - Gruppo di traduzione (es. validation, auth)
- `key` - Chiave di traduzione
- `text` - Testo tradotto in formato JSON
- `locale` - Locale della lingua (es. en, it, de)
- `created_at`, `updated_at`, `deleted_at` - Timestamps

**Indici**:
- `group` - Indice per ottimizzare le query per gruppo
- `locale` - Indice per ottimizzare le query per lingua
- `language_lines_unique` - Indice unique su (group, key, locale)

### 2. `translation_groups`

Tabella per i gruppi di traduzione:

```php
protected string $table = 'translation_groups';
protected ?string $connection = 'mysql';
protected ?string $model_class = TranslationGroup::class;
```

### 3. `translation_keys`

Tabella per le chiavi di traduzione:

```php
protected string $table = 'translation_keys';
protected ?string $connection = 'mysql';
protected ?string $model_class = TranslationKey::class;
```

## Best Practices Specifiche

### 1. Gestione delle Traduzioni JSON

```php
// ✅ Corretto - Campo JSON per le traduzioni
$table->json('text')->comment('Translation text in JSON format');

// ❌ Sbagliato - Campo text semplice
$table->text('text');
```

### 2. Indici per Performance

```php
// Indici per ottimizzare le query più frequenti
$table->string('group')->index();
$table->string('locale')->index();
$table->unique(['group', 'key', 'locale'], 'language_lines_unique');
```

### 3. Commenti Descriptivi

```php
$table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
$table->string('key')->comment('Translation key');
$table->json('text')->comment('Translation text in JSON format');
$table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
```

### 4. Verifica Esistenza Colonne

```php
$this->tableUpdate(
    function (Blueprint $table): void {
        if (! $this->hasColumn('group')) {
            $table->string('group')->index()->comment('Translation group');
        }

        if (! $this->hasColumn('key')) {
            $table->string('key')->comment('Translation key');
        }

        // Verifica indice unique
        if (! $this->hasIndex('language_lines_unique')) {
            $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
        }

        $this->updateTimestamps($table, true);
    }
);
```

## Errori Comuni e Correzioni

### 1. Mancanza delle Proprietà Obbligatorie

**❌ Errore**:
```php
return new class extends XotBaseMigration
{
    public function up(): void
    {
        // Mancano le proprietà $table e $connection
    }
};
```

**✅ Correzione**:
```php
return new class extends XotBaseMigration
{
    protected string $table = 'language_lines';
    protected ?string $connection = 'mysql';
    protected ?string $model_class = Translation::class;

    public function up(): void
    {
        // ...
    }
};
```

### 2. Campo JSON Non Definito Correttamente

**❌ Errore**:
```php
$table->text('text'); // Campo text semplice
```

**✅ Correzione**:
```php
$table->json('text')->comment('Translation text in JSON format');
```

### 3. Mancanza di Indici

**❌ Errore**:
```php
$table->string('group'); // Senza indice
$table->string('locale'); // Senza indice
```

**✅ Correzione**:
```php
$table->string('group')->index();
$table->string('locale')->index();
$table->unique(['group', 'key', 'locale'], 'language_lines_unique');
```

### 4. Timestamps Non Gestiti

**❌ Errore**:
```php
// Mancano i timestamp
```

**✅ Correzione**:
```php
$this->updateTimestamps($table, true); // Include soft delete
```

## Esempio Completo Corretto

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Lang\Models\Translation;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrazione per la creazione della tabella language_lines.
 *
 * Questa tabella gestisce le traduzioni del sistema multilanguage,
 * memorizzando le chiavi di traduzione e i testi in formato JSON
 * per supportare multiple lingue.
 *
 * @see docs/migration_standards.md
 */
return new class extends XotBaseMigration
{
    /**
     * Nome della tabella.
     *
     * @var string
     */
    protected string $table = 'language_lines';

    /**
     * Connessione al database.
     *
     * @var string
     */
    protected ?string $connection = 'mysql';

    /**
     * Classe del modello associato.
     *
     * @var string|null
     */
    protected ?string $model_class = Translation::class;

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(
            function (Blueprint $table): void {
                $table->id();
                $table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
                $table->string('key')->comment('Translation key');
                $table->json('text')->comment('Translation text in JSON format');
                $table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
                $table->unique(['group', 'key', 'locale'], 'language_lines_unique');

                // Utilizziamo updateTimestamps per gestire created_at, updated_at e deleted_at
                $this->updateTimestamps($table, true);
            }
        );

        // -- UPDATE --
        $this->tableUpdate(
            function (Blueprint $table): void {
                // Verifica se le colonne esistono prima di aggiungerle
                if (! $this->hasColumn('group')) {
                    $table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
                }

                if (! $this->hasColumn('key')) {
                    $table->string('key')->comment('Translation key');
                }

                if (! $this->hasColumn('text')) {
                    $table->json('text')->comment('Translation text in JSON format');
                }

                if (! $this->hasColumn('locale')) {
                    $table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
                }

                // Verifica se l'indice unique esiste
                if (! $this->hasIndex('language_lines_unique')) {
                    $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
                }

                $this->updateTimestamps($table, true);
            }
        );
    }
};
```

## Conclusione

Seguire queste best practices per le migrazioni del modulo Lang garantisce:

- ✅ **Coerenza** con gli standard del progetto
- ✅ **Performance** ottimizzate con indici appropriati
- ✅ **Manutenibilità** con codice ben documentato
- ✅ **Robustezza** con verifiche di esistenza
- ✅ **Scalabilità** per supportare multiple lingue

Consultare sempre la documentazione generale delle migrazioni in `Modules/Xot/docs/migration_standards.md` per ulteriori dettagli.
# Best Practices per le Migrazioni - Modulo Lang

## Panoramica

Questo documento descrive le best practices specifiche per le migrazioni del modulo Lang, che gestisce il sistema di traduzioni multilanguage del progetto.

## Struttura Standard delle Migrazioni

### Template Base

Tutte le migrazioni del modulo Lang devono seguire questo template:

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Lang\Models\Translation;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrazione per [scopo della migrazione].
 *
 * Questa migrazione gestisce [descrizione specifica].
 *
 * @see docs/migration_standards.md
 */
return new class extends XotBaseMigration
{
    /**
     * Nome della tabella.
     *
     * @var string
     */
    protected string $table = 'nome_tabella';

    /**
     * Connessione al database.
     *
     * @var string
     */
    protected ?string $connection = 'mysql';

    /**
     * Classe del modello associato.
     *
     * @var string|null
     */
    protected ?string $model_class = Translation::class;

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(
            function (Blueprint $table): void {
                // Definizione dei campi

                // Utilizziamo updateTimestamps per gestire created_at, updated_at e deleted_at
                $this->updateTimestamps($table, true);
            }
        );

        // -- UPDATE --
        $this->tableUpdate(
            function (Blueprint $table): void {
                // Verifiche e aggiornamenti

                $this->updateTimestamps($table, true);
            }
        );
    }
};
```

## Proprietà Obbligatorie

### 1. `$table`

**Definizione**: Nome della tabella nel database
**Esempio**: `protected string $table = 'language_lines';`

### 2. `$connection`

**Definizione**: Connessione al database da utilizzare
**Valori possibili**:
- `'mysql'` - Connessione principale (default)
- `'user'` - Connessione per dati utente
- `'tenant'` - Connessione per dati tenant

### 3. `$model_class`

**Definizione**: Classe del modello Eloquent associato
**Esempio**: `protected ?string $model_class = Translation::class;`

## Tabelle Specifiche del Modulo Lang

### 1. `language_lines`

Tabella principale per le traduzioni:

```php
protected string $table = 'language_lines';
protected ?string $connection = 'mysql';
protected ?string $model_class = Translation::class;
```

**Campi**:
- `id` - Chiave primaria
- `group` - Gruppo di traduzione (es. validation, auth)
- `key` - Chiave di traduzione
- `text` - Testo tradotto in formato JSON
- `locale` - Locale della lingua (es. en, it, de)
- `created_at`, `updated_at`, `deleted_at` - Timestamps

**Indici**:
- `group` - Indice per ottimizzare le query per gruppo
- `locale` - Indice per ottimizzare le query per lingua
- `language_lines_unique` - Indice unique su (group, key, locale)

### 2. `translation_groups`

Tabella per i gruppi di traduzione:

```php
protected string $table = 'translation_groups';
protected ?string $connection = 'mysql';
protected ?string $model_class = TranslationGroup::class;
```

### 3. `translation_keys`

Tabella per le chiavi di traduzione:

```php
protected string $table = 'translation_keys';
protected ?string $connection = 'mysql';
protected ?string $model_class = TranslationKey::class;
```

## Best Practices Specifiche

### 1. Gestione delle Traduzioni JSON

```php
// ✅ Corretto - Campo JSON per le traduzioni
$table->json('text')->comment('Translation text in JSON format');

// ❌ Sbagliato - Campo text semplice
$table->text('text');
```

### 2. Indici per Performance

```php
// Indici per ottimizzare le query più frequenti
$table->string('group')->index();
$table->string('locale')->index();
$table->unique(['group', 'key', 'locale'], 'language_lines_unique');
```

### 3. Commenti Descriptivi

```php
$table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
$table->string('key')->comment('Translation key');
$table->json('text')->comment('Translation text in JSON format');
$table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
```

### 4. Verifica Esistenza Colonne

```php
$this->tableUpdate(
    function (Blueprint $table): void {
        if (! $this->hasColumn('group')) {
            $table->string('group')->index()->comment('Translation group');
        }

        if (! $this->hasColumn('key')) {
            $table->string('key')->comment('Translation key');
        }

        // Verifica indice unique
        if (! $this->hasIndex('language_lines_unique')) {
            $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
        }

        $this->updateTimestamps($table, true);
    }
);
```

## Errori Comuni e Correzioni

### 1. Mancanza delle Proprietà Obbligatorie

**❌ Errore**:
```php
return new class extends XotBaseMigration
{
    public function up(): void
    {
        // Mancano le proprietà $table e $connection
    }
};
```

**✅ Correzione**:
```php
return new class extends XotBaseMigration
{
    protected string $table = 'language_lines';
    protected ?string $connection = 'mysql';
    protected ?string $model_class = Translation::class;

    public function up(): void
    {
        // ...
    }
};
```

### 2. Campo JSON Non Definito Correttamente

**❌ Errore**:
```php
$table->text('text'); // Campo text semplice
```

**✅ Correzione**:
```php
$table->json('text')->comment('Translation text in JSON format');
```

### 3. Mancanza di Indici

**❌ Errore**:
```php
$table->string('group'); // Senza indice
$table->string('locale'); // Senza indice
```

**✅ Correzione**:
```php
$table->string('group')->index();
$table->string('locale')->index();
$table->unique(['group', 'key', 'locale'], 'language_lines_unique');
```

### 4. Timestamps Non Gestiti

**❌ Errore**:
```php
// Mancano i timestamp
```

**✅ Correzione**:
```php
$this->updateTimestamps($table, true); // Include soft delete
```

## Esempio Completo Corretto

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Lang\Models\Translation;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrazione per la creazione della tabella language_lines.
 *
 * Questa tabella gestisce le traduzioni del sistema multilanguage,
 * memorizzando le chiavi di traduzione e i testi in formato JSON
 * per supportare multiple lingue.
 *
 * @see docs/migration_standards.md
 */
return new class extends XotBaseMigration
{
    /**
     * Nome della tabella.
     *
     * @var string
     */
    protected string $table = 'language_lines';

    /**
     * Connessione al database.
     *
     * @var string
     */
    protected ?string $connection = 'mysql';

    /**
     * Classe del modello associato.
     *
     * @var string|null
     */
    protected ?string $model_class = Translation::class;

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(
            function (Blueprint $table): void {
                $table->id();
                $table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
                $table->string('key')->comment('Translation key');
                $table->json('text')->comment('Translation text in JSON format');
                $table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
                $table->unique(['group', 'key', 'locale'], 'language_lines_unique');

                // Utilizziamo updateTimestamps per gestire created_at, updated_at e deleted_at
                $this->updateTimestamps($table, true);
            }
        );

        // -- UPDATE --
        $this->tableUpdate(
            function (Blueprint $table): void {
                // Verifica se le colonne esistono prima di aggiungerle
                if (! $this->hasColumn('group')) {
                    $table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
                }

                if (! $this->hasColumn('key')) {
                    $table->string('key')->comment('Translation key');
                }

                if (! $this->hasColumn('text')) {
                    $table->json('text')->comment('Translation text in JSON format');
                }

                if (! $this->hasColumn('locale')) {
                    $table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
                }

                // Verifica se l'indice unique esiste
                if (! $this->hasIndex('language_lines_unique')) {
                    $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
                }

                $this->updateTimestamps($table, true);
            }
        );
    }
};
```

## Conclusione

Seguire queste best practices per le migrazioni del modulo Lang garantisce:

- ✅ **Coerenza** con gli standard del progetto
- ✅ **Performance** ottimizzate con indici appropriati
- ✅ **Manutenibilità** con codice ben documentato
- ✅ **Robustezza** con verifiche di esistenza
- ✅ **Scalabilità** per supportare multiple lingue

Consultare sempre la documentazione generale delle migrazioni in `Modules/Xot/docs/migration_standards.md` per ulteriori dettagli.


<a id="migration-corrections-summary-108348ef71"></a>

## Correzioni Migrazione - Modulo Lang

Fonte `migration-corrections-summary.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Correzioni Migrazione - Modulo Lang"
module: "Lang"
type: concept
tags: [REDUNDANCY, ANALYSIS]
created: 2026-07-14
updated: 2026-07-14
qmd: "redundancy analysis"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Correzioni Migrazione - Modulo Lang

## Problema Identificato

La migrazione `2025_03_20_000001_create_language_lines_table.php` non seguiva gli standard del progetto.

## Errori Originali

### ❌ Mancanza delle Proprietà Obbligatorie

```php
return new class extends XotBaseMigration {
    protected ?string $model_class = Translation::class;
    // Mancavano: $table e $connection
```

### ❌ Struttura Non Standard

- Mancava la documentazione completa
- Mancavano le verifiche di esistenza colonne
- Mancava la gestione corretta dei timestamp

## Correzioni Implementate

### ✅ Proprietà Obbligatorie Aggiunte

```php
/**
 * Nome della tabella.
 *
 * @var string
 */
protected string $table = 'language_lines';

/**
 * Connessione al database.
 *
 * @var string
 */
protected ?string $connection = 'mysql';

/**
 * Classe del modello associato.
 *
 * @var string|null
 */
protected ?string $model_class = Translation::class;
```

### ✅ Documentazione Completa

```php
/**
 * Migrazione per la creazione della tabella language_lines.
 *
 * Questa tabella gestisce le traduzioni del sistema multilanguage,
 * memorizzando le chiavi di traduzione e i testi in formato JSON
 * per supportare multiple lingue.
 *
 * @see docs/migration_standards.md
 */
```

### ✅ Verifiche di Esistenza

```php
$this->tableUpdate(
    function (Blueprint $table): void {
        // Verifica se le colonne esistono prima di aggiungerle
        if (! $this->hasColumn('group')) {
            $table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
        }

        if (! $this->hasColumn('key')) {
            $table->string('key')->comment('Translation key');
        }

        if (! $this->hasColumn('text')) {
            $table->json('text')->comment('Translation text in JSON format');
        }

        if (! $this->hasColumn('locale')) {
            $table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
        }

        // Verifica se l'indice unique esiste
        if (! $this->hasIndex('language_lines_unique')) {
            $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
        }

        $this->updateTimestamps($table, true);
    }
);
```

### ✅ Gestione Timestamps

```php
// Utilizziamo updateTimestamps per gestire created_at, updated_at e deleted_at
$this->updateTimestamps($table, true);
```

## Standard Seguiti

### 1. Estensione XotBaseMigration

✅ Tutte le migrazioni devono estendere `XotBaseMigration`

### 2. Proprietà Obbligatorie

✅ `$table` - Nome della tabella
✅ `$connection` - Connessione database
✅ `$model_class` - Classe del modello

### 3. Documentazione

✅ Commenti descriptivi per ogni campo
✅ Documentazione dello scopo della migrazione
✅ Riferimenti alla documentazione

### 4. Verifiche di Sicurezza

✅ `hasColumn()` per verificare esistenza colonne
✅ `hasIndex()` per verificare esistenza indici
✅ `tableCreate()` e `tableUpdate()` per gestione sicura

### 5. Performance

✅ Indici appropriati per query frequenti
✅ Indice unique per integrità dati
✅ Commenti per manutenzione

## Risultato Finale

La migrazione ora segue completamente gli standard del progetto:

- ✅ **Coerenza** con le altre migrazioni
- ✅ **Robustezza** con verifiche di esistenza
- ✅ **Performance** con indici ottimizzati
- ✅ **Manutenibilità** con documentazione completa
- ✅ **Scalabilità** per supportare multiple lingue

## Riferimenti

- [Standard Migrazioni](../../Xot/docs/migration_standards.md)
- [Best Practices Migrazioni Lang](raccolta-architettura.md#migration-best-practices-1dc75c8877)
- [Documentazione Generale](../../Xot/docs/migration_guidelines.md)

## Lezioni Apprese

1. **Sempre verificare le proprietà obbligatorie** (`$table`, `$connection`)
2. **Utilizzare sempre `updateTimestamps()`** per gestire i timestamp
3. **Implementare verifiche di esistenza** per evitare errori
4. **Documentare completamente** lo scopo e la struttura
5. **Seguire gli standard del progetto** per coerenza

La migrazione è ora corretta e pronta per l'uso! 🚀
# Correzioni Migrazione - Modulo Lang

## Problema Identificato

La migrazione `2025_03_20_000001_create_language_lines_table.php` non seguiva gli standard del progetto.

## Errori Originali

### ❌ Mancanza delle Proprietà Obbligatorie

```php
return new class extends XotBaseMigration {
    protected ?string $model_class = Translation::class;
    // Mancavano: $table e $connection
```

### ❌ Struttura Non Standard

- Mancava la documentazione completa
- Mancavano le verifiche di esistenza colonne
- Mancava la gestione corretta dei timestamp

## Correzioni Implementate

### ✅ Proprietà Obbligatorie Aggiunte

```php
/**
 * Nome della tabella.
 *
 * @var string
 */
protected string $table = 'language_lines';

/**
 * Connessione al database.
 *
 * @var string
 */
protected ?string $connection = 'mysql';

/**
 * Classe del modello associato.
 *
 * @var string|null
 */
protected ?string $model_class = Translation::class;
```

### ✅ Documentazione Completa

```php
/**
 * Migrazione per la creazione della tabella language_lines.
 *
 * Questa tabella gestisce le traduzioni del sistema multilanguage,
 * memorizzando le chiavi di traduzione e i testi in formato JSON
 * per supportare multiple lingue.
 *
 * @see docs/migration_standards.md
 */
```

### ✅ Verifiche di Esistenza

```php
$this->tableUpdate(
    function (Blueprint $table): void {
        // Verifica se le colonne esistono prima di aggiungerle
        if (! $this->hasColumn('group')) {
            $table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
        }

        if (! $this->hasColumn('key')) {
            $table->string('key')->comment('Translation key');
        }

        if (! $this->hasColumn('text')) {
            $table->json('text')->comment('Translation text in JSON format');
        }

        if (! $this->hasColumn('locale')) {
            $table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
        }

        // Verifica se l'indice unique esiste
        if (! $this->hasIndex('language_lines_unique')) {
            $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
        }

        $this->updateTimestamps($table, true);
    }
);
```

### ✅ Gestione Timestamps

```php
// Utilizziamo updateTimestamps per gestire created_at, updated_at e deleted_at
$this->updateTimestamps($table, true);
```

## Standard Seguiti

### 1. Estensione XotBaseMigration

✅ Tutte le migrazioni devono estendere `XotBaseMigration`

### 2. Proprietà Obbligatorie

✅ `$table` - Nome della tabella
✅ `$connection` - Connessione database
✅ `$model_class` - Classe del modello

### 3. Documentazione

✅ Commenti descriptivi per ogni campo
✅ Documentazione dello scopo della migrazione
✅ Riferimenti alla documentazione

### 4. Verifiche di Sicurezza

✅ `hasColumn()` per verificare esistenza colonne
✅ `hasIndex()` per verificare esistenza indici
✅ `tableCreate()` e `tableUpdate()` per gestione sicura

### 5. Performance

✅ Indici appropriati per query frequenti
✅ Indice unique per integrità dati
✅ Commenti per manutenzione

## Risultato Finale

La migrazione ora segue completamente gli standard del progetto:

- ✅ **Coerenza** con le altre migrazioni
- ✅ **Robustezza** con verifiche di esistenza
- ✅ **Performance** con indici ottimizzati
- ✅ **Manutenibilità** con documentazione completa
- ✅ **Scalabilità** per supportare multiple lingue

## Riferimenti

- [Standard Migrazioni](../../Xot/docs/migration_standards.md)
- [Best Practices Migrazioni Lang](raccolta-architettura.md#migration-best-practices-1dc75c8877)
- [Documentazione Generale](../../Xot/docs/migration_guidelines.md)

## Lezioni Apprese

1. **Sempre verificare le proprietà obbligatorie** (`$table`, `$connection`)
2. **Utilizzare sempre `updateTimestamps()`** per gestire i timestamp
3. **Implementare verifiche di esistenza** per evitare errori
4. **Documentare completamente** lo scopo e la struttura
5. **Seguire gli standard del progetto** per coerenza


<a id="migration-corrections-sumy-d37c3a6cf9"></a>

## Correzioni Migrazione - Modulo Lang

Fonte `migration-corrections-sumy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Correzioni Migrazione - Modulo Lang"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
status: superseded
superseded_by: migration-corrections.md
~~~

</details>

# Correzioni Migrazione - Modulo Lang

## Problema Identificato

La migrazione `2025_03_20_000001_create_language_lines_table.php` non seguiva gli standard del progetto.

## Errori Originali

### ❌ Mancanza delle Proprietà Obbligatorie

```php
return new class extends XotBaseMigration {
    protected ?string $model_class = Translation::class;
    // Mancavano: $table e $connection
```

### ❌ Struttura Non Standard

- Mancava la documentazione completa
- Mancavano le verifiche di esistenza colonne
- Mancava la gestione corretta dei timestamp

## Correzioni Implementate

### ✅ Proprietà Obbligatorie Aggiunte

```php
/**
 * Nome della tabella.
 *
 * @var string
 */
protected string $table = 'language_lines';

/**
 * Connessione al database.
 *
 * @var string
 */
protected ?string $connection = 'mysql';

/**
 * Classe del modello associato.
 *
 * @var string|null
 */
protected ?string $model_class = Translation::class;
```

### ✅ Documentazione Completa

```php
/**
 * Migrazione per la creazione della tabella language_lines.
 *
 * Questa tabella gestisce le traduzioni del sistema multilanguage,
 * memorizzando le chiavi di traduzione e i testi in formato JSON
 * per supportare multiple lingue.
 *
 * @see docs/migration_standards.md
 */
```

### ✅ Verifiche di Esistenza

```php
$this->tableUpdate(
    function (Blueprint $table): void {
        // Verifica se le colonne esistono prima di aggiungerle
        if (! $this->hasColumn('group')) {
            $table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
        }

        if (! $this->hasColumn('key')) {
            $table->string('key')->comment('Translation key');
        }

        if (! $this->hasColumn('text')) {
            $table->json('text')->comment('Translation text in JSON format');
        }

        if (! $this->hasColumn('locale')) {
            $table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
        }

        // Verifica se l'indice unique esiste
        if (! $this->hasIndex('language_lines_unique')) {
            $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
        }

        $this->updateTimestamps($table, true);
    }
);
```

### ✅ Gestione Timestamps

```php
// Utilizziamo updateTimestamps per gestire created_at, updated_at e deleted_at
$this->updateTimestamps($table, true);
```

## Standard Seguiti

### 1. Estensione XotBaseMigration

✅ Tutte le migrazioni devono estendere `XotBaseMigration`

### 2. Proprietà Obbligatorie

✅ `$table` - Nome della tabella
✅ `$connection` - Connessione database
✅ `$model_class` - Classe del modello

### 3. Documentazione

✅ Commenti descriptivi per ogni campo
✅ Documentazione dello scopo della migrazione
✅ Riferimenti alla documentazione

### 4. Verifiche di Sicurezza

✅ `hasColumn()` per verificare esistenza colonne
✅ `hasIndex()` per verificare esistenza indici
✅ `tableCreate()` e `tableUpdate()` per gestione sicura

### 5. Performance

✅ Indici appropriati per query frequenti
✅ Indice unique per integrità dati
✅ Commenti per manutenzione

## Risultato Finale

La migrazione ora segue completamente gli standard del progetto:

- ✅ **Coerenza** con le altre migrazioni
- ✅ **Robustezza** con verifiche di esistenza
- ✅ **Performance** con indici ottimizzati
- ✅ **Manutenibilità** con documentazione completa
- ✅ **Scalabilità** per supportare multiple lingue

## Riferimenti

- [Standard Migrazioni](../../xot/docs/migration_standards.md)
- [Best Practices Migrazioni Lang](raccolta-architettura.md#migration-best-practices-1dc75c8877)
- [Documentazione Generale](../../xot/docs/migration_guidelines.md)

## Lezioni Apprese

1. **Sempre verificare le proprietà obbligatorie** (`$table`, `$connection`)
2. **Utilizzare sempre `updateTimestamps()`** per gestire i timestamp
3. **Implementare verifiche di esistenza** per evitare errori
4. **Documentare completamente** lo scopo e la struttura
5. **Seguire gli standard del progetto** per coerenza

La migrazione è ora corretta e pronta per l'uso! 🚀
# Correzioni Migrazione - Modulo Lang

## Problema Identificato

La migrazione `2025_03_20_000001_create_language_lines_table.php` non seguiva gli standard del progetto.

## Errori Originali

### ❌ Mancanza delle Proprietà Obbligatorie

```php
return new class extends XotBaseMigration {
    protected ?string $model_class = Translation::class;
    // Mancavano: $table e $connection
```

### ❌ Struttura Non Standard

- Mancava la documentazione completa
- Mancavano le verifiche di esistenza colonne
- Mancava la gestione corretta dei timestamp

## Correzioni Implementate

### ✅ Proprietà Obbligatorie Aggiunte

```php
/**
 * Nome della tabella.
 *
 * @var string
 */
protected string $table = 'language_lines';

/**
 * Connessione al database.
 *
 * @var string
 */
protected ?string $connection = 'mysql';

/**
 * Classe del modello associato.
 *
 * @var string|null
 */
protected ?string $model_class = Translation::class;
```

### ✅ Documentazione Completa

```php
/**
 * Migrazione per la creazione della tabella language_lines.
 *
 * Questa tabella gestisce le traduzioni del sistema multilanguage,
 * memorizzando le chiavi di traduzione e i testi in formato JSON
 * per supportare multiple lingue.
 *
 * @see docs/migration_standards.md
 */
```

### ✅ Verifiche di Esistenza

```php
$this->tableUpdate(
    function (Blueprint $table): void {
        // Verifica se le colonne esistono prima di aggiungerle
        if (! $this->hasColumn('group')) {
            $table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
        }

        if (! $this->hasColumn('key')) {
            $table->string('key')->comment('Translation key');
        }

        if (! $this->hasColumn('text')) {
            $table->json('text')->comment('Translation text in JSON format');
        }

        if (! $this->hasColumn('locale')) {
            $table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
        }

        // Verifica se l'indice unique esiste
        if (! $this->hasIndex('language_lines_unique')) {
            $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
        }

        $this->updateTimestamps($table, true);
    }
);
```

### ✅ Gestione Timestamps

```php
// Utilizziamo updateTimestamps per gestire created_at, updated_at e deleted_at
$this->updateTimestamps($table, true);
```

## Standard Seguiti

### 1. Estensione XotBaseMigration

✅ Tutte le migrazioni devono estendere `XotBaseMigration`

### 2. Proprietà Obbligatorie

✅ `$table` - Nome della tabella
✅ `$connection` - Connessione database
✅ `$model_class` - Classe del modello

### 3. Documentazione

✅ Commenti descriptivi per ogni campo
✅ Documentazione dello scopo della migrazione
✅ Riferimenti alla documentazione

### 4. Verifiche di Sicurezza

✅ `hasColumn()` per verificare esistenza colonne
✅ `hasIndex()` per verificare esistenza indici
✅ `tableCreate()` e `tableUpdate()` per gestione sicura

### 5. Performance

✅ Indici appropriati per query frequenti
✅ Indice unique per integrità dati
✅ Commenti per manutenzione

## Risultato Finale

La migrazione ora segue completamente gli standard del progetto:

- ✅ **Coerenza** con le altre migrazioni
- ✅ **Robustezza** con verifiche di esistenza
- ✅ **Performance** con indici ottimizzati
- ✅ **Manutenibilità** con documentazione completa
- ✅ **Scalabilità** per supportare multiple lingue

## Riferimenti

- [Standard Migrazioni](../../xot/docs/migration_standards.md)
- [Best Practices Migrazioni Lang](raccolta-architettura.md#migration-best-practices-1dc75c8877)
- [Documentazione Generale](../../xot/docs/migration_guidelines.md)

## Lezioni Apprese

1. **Sempre verificare le proprietà obbligatorie** (`$table`, `$connection`)
2. **Utilizzare sempre `updateTimestamps()`** per gestire i timestamp
3. **Implementare verifiche di esistenza** per evitare errori
4. **Documentare completamente** lo scopo e la struttura
5. **Seguire gli standard del progetto** per coerenza


<a id="migration-corrections-49158275f0"></a>

## Correzioni Migrazione - Modulo Lang

Fonte `migration-corrections.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Correzioni Migrazione - Modulo Lang"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Correzioni Migrazione - Modulo Lang

## Problema Identificato

La migrazione `2025_03_20_000001_create_language_lines_table.php` non seguiva gli standard del progetto.

## Errori Originali

### ❌ Mancanza delle Proprietà Obbligatorie

```php
return new class extends XotBaseMigration {
    protected ?string $model_class = Translation::class;
    // Mancavano: $table e $connection
```

### ❌ Struttura Non Standard

- Mancava la documentazione completa
- Mancavano le verifiche di esistenza colonne
- Mancava la gestione corretta dei timestamp

## Correzioni Implementate

### ✅ Proprietà Obbligatorie Aggiunte

```php
/**
 * Nome della tabella.
 *
 * @var string
 */
protected string $table = 'language_lines';

/**
 * Connessione al database.
 *
 * @var string
 */
protected ?string $connection = 'mysql';

/**
 * Classe del modello associato.
 *
 * @var string|null
 */
protected ?string $model_class = Translation::class;
```

### ✅ Documentazione Completa

```php
/**
 * Migrazione per la creazione della tabella language_lines.
 *
 * Questa tabella gestisce le traduzioni del sistema multilanguage,
 * memorizzando le chiavi di traduzione e i testi in formato JSON
 * per supportare multiple lingue.
 *
 * @see docs/migration_standards.md
 */
```

### ✅ Verifiche di Esistenza

```php
$this->tableUpdate(
    function (Blueprint $table): void {
        // Verifica se le colonne esistono prima di aggiungerle
        if (! $this->hasColumn('group')) {
            $table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
        }

        if (! $this->hasColumn('key')) {
            $table->string('key')->comment('Translation key');
        }

        if (! $this->hasColumn('text')) {
            $table->json('text')->comment('Translation text in JSON format');
        }

        if (! $this->hasColumn('locale')) {
            $table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
        }

        // Verifica se l'indice unique esiste
        if (! $this->hasIndex('language_lines_unique')) {
            $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
        }

        $this->updateTimestamps($table, true);
    }
);
```

### ✅ Gestione Timestamps

```php
// Utilizziamo updateTimestamps per gestire created_at, updated_at e deleted_at
$this->updateTimestamps($table, true);
```

## Standard Seguiti

### 1. Estensione XotBaseMigration

✅ Tutte le migrazioni devono estendere `XotBaseMigration`

### 2. Proprietà Obbligatorie

✅ `$table` - Nome della tabella
✅ `$connection` - Connessione database
✅ `$model_class` - Classe del modello

### 3. Documentazione

✅ Commenti descriptivi per ogni campo
✅ Documentazione dello scopo della migrazione
✅ Riferimenti alla documentazione

### 4. Verifiche di Sicurezza

✅ `hasColumn()` per verificare esistenza colonne
✅ `hasIndex()` per verificare esistenza indici
✅ `tableCreate()` e `tableUpdate()` per gestione sicura

### 5. Performance

✅ Indici appropriati per query frequenti
✅ Indice unique per integrità dati
✅ Commenti per manutenzione

## Risultato Finale

La migrazione ora segue completamente gli standard del progetto:

- ✅ **Coerenza** con le altre migrazioni
- ✅ **Robustezza** con verifiche di esistenza
- ✅ **Performance** con indici ottimizzati
- ✅ **Manutenibilità** con documentazione completa
- ✅ **Scalabilità** per supportare multiple lingue

## Riferimenti

- [Standard Migrazioni](../../xot/docs/migration_standards.md)
- [Best Practices Migrazioni Lang](raccolta-architettura.md#migration-best-practices-1dc75c8877)
- [Documentazione Generale](../../xot/docs/migration_guidelines.md)

## Lezioni Apprese

1. **Sempre verificare le proprietà obbligatorie** (`$table`, `$connection`)
2. **Utilizzare sempre `updateTimestamps()`** per gestire i timestamp
3. **Implementare verifiche di esistenza** per evitare errori
4. **Documentare completamente** lo scopo e la struttura
5. **Seguire gli standard del progetto** per coerenza

La migrazione è ora corretta e pronta per l'uso! 🚀
# Correzioni Migrazione - Modulo Lang

## Problema Identificato

La migrazione `2025_03_20_000001_create_language_lines_table.php` non seguiva gli standard del progetto.

## Errori Originali

### ❌ Mancanza delle Proprietà Obbligatorie

```php
return new class extends XotBaseMigration {
    protected ?string $model_class = Translation::class;
    // Mancavano: $table e $connection
```

### ❌ Struttura Non Standard

- Mancava la documentazione completa
- Mancavano le verifiche di esistenza colonne
- Mancava la gestione corretta dei timestamp

## Correzioni Implementate

### ✅ Proprietà Obbligatorie Aggiunte

```php
/**
 * Nome della tabella.
 *
 * @var string
 */
protected string $table = 'language_lines';

/**
 * Connessione al database.
 *
 * @var string
 */
protected ?string $connection = 'mysql';

/**
 * Classe del modello associato.
 *
 * @var string|null
 */
protected ?string $model_class = Translation::class;
```

### ✅ Documentazione Completa

```php
/**
 * Migrazione per la creazione della tabella language_lines.
 *
 * Questa tabella gestisce le traduzioni del sistema multilanguage,
 * memorizzando le chiavi di traduzione e i testi in formato JSON
 * per supportare multiple lingue.
 *
 * @see docs/migration_standards.md
 */
```

### ✅ Verifiche di Esistenza

```php
$this->tableUpdate(
    function (Blueprint $table): void {
        // Verifica se le colonne esistono prima di aggiungerle
        if (! $this->hasColumn('group')) {
            $table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
        }

        if (! $this->hasColumn('key')) {
            $table->string('key')->comment('Translation key');
        }

        if (! $this->hasColumn('text')) {
            $table->json('text')->comment('Translation text in JSON format');
        }

        if (! $this->hasColumn('locale')) {
            $table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
        }

        // Verifica se l'indice unique esiste
        if (! $this->hasIndex('language_lines_unique')) {
            $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
        }

        $this->updateTimestamps($table, true);
    }
);
```

### ✅ Gestione Timestamps

```php
// Utilizziamo updateTimestamps per gestire created_at, updated_at e deleted_at
$this->updateTimestamps($table, true);
```

## Standard Seguiti

### 1. Estensione XotBaseMigration

✅ Tutte le migrazioni devono estendere `XotBaseMigration`

### 2. Proprietà Obbligatorie

✅ `$table` - Nome della tabella
✅ `$connection` - Connessione database
✅ `$model_class` - Classe del modello

### 3. Documentazione

✅ Commenti descriptivi per ogni campo
✅ Documentazione dello scopo della migrazione
✅ Riferimenti alla documentazione

### 4. Verifiche di Sicurezza

✅ `hasColumn()` per verificare esistenza colonne
✅ `hasIndex()` per verificare esistenza indici
✅ `tableCreate()` e `tableUpdate()` per gestione sicura

### 5. Performance

✅ Indici appropriati per query frequenti
✅ Indice unique per integrità dati
✅ Commenti per manutenzione

## Risultato Finale

La migrazione ora segue completamente gli standard del progetto:

- ✅ **Coerenza** con le altre migrazioni
- ✅ **Robustezza** con verifiche di esistenza
- ✅ **Performance** con indici ottimizzati
- ✅ **Manutenibilità** con documentazione completa
- ✅ **Scalabilità** per supportare multiple lingue

## Riferimenti

- [Standard Migrazioni](../../xot/docs/migration_standards.md)
- [Best Practices Migrazioni Lang](raccolta-architettura.md#migration-best-practices-1dc75c8877)
- [Documentazione Generale](../../xot/docs/migration_guidelines.md)

## Lezioni Apprese

1. **Sempre verificare le proprietà obbligatorie** (`$table`, `$connection`)
2. **Utilizzare sempre `updateTimestamps()`** per gestire i timestamp
3. **Implementare verifiche di esistenza** per evitare errori
4. **Documentare completamente** lo scopo e la struttura
5. **Seguire gli standard del progetto** per coerenza


<a id="migration-patterns-737c68f22d"></a>

## Migration patterns — puntatore canonico Lang

Fonte `migration-patterns.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Migration patterns — puntatore canonico Lang"
type: pointer
module: Lang
status: superseded
created: 2026-07-14
updated: 2026-11-05
tags: [migration, pointer, superseded]
qmd: "migration patterns Lang XotBaseMigration naming forward-only pointer"
superseded_by: migrations.md
related:
  - ./migrations.md
  - ./wiki/concepts/migration-path-canonical.md
~~~

</details>

# Pattern delle migrazioni

Questo documento duplicava pattern e regole di naming, alcuni dei quali erano
incoerenti con l'implementazione attuale. La guida owner è ora
[migrations.md](raccolta-architettura.md#migrations-e1c370534d); la regola piattaforma è
[Naming delle migrazioni dal modello](../../../../Xot/docs/wiki/reference/raccolta-architettura.md#migration-filename-from-model-name-a7d2ce613a).

Per evitare due fonti di verità, i pattern di creazione e aggiornamento schema
sono mantenuti solo nelle guide canoniche collegate sopra.


<a id="migration-best-practices-1dc75c8877"></a>

## Best Practices per le Migrazioni - Modulo Lang

Fonte `migration_best_practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Best Practices per le Migrazioni - Modulo Lang"
module: "Lang"
type: concept
tags: [links]
created: 2026-07-14
updated: 2026-07-14
qmd: "links"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Best Practices per le Migrazioni - Modulo Lang

## Panoramica

Questo documento descrive le best practices specifiche per le migrazioni del modulo Lang, che gestisce il sistema di traduzioni multilanguage del progetto.

## Struttura Standard delle Migrazioni

### Template Base

Tutte le migrazioni del modulo Lang devono seguire questo template:

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Lang\Models\Translation;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrazione per [scopo della migrazione].
 *
 * Questa migrazione gestisce [descrizione specifica].
 *
 * @see docs/migration_standards.md
 */
return new class extends XotBaseMigration
{
    /**
     * Nome della tabella.
     *
     * @var string
     */
    protected string $table = 'nome_tabella';

    /**
     * Connessione al database.
     *
     * @var string
     */
    protected ?string $connection = 'mysql';

    /**
     * Classe del modello associato.
     *
     * @var string|null
     */
    protected ?string $model_class = Translation::class;

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(
            function (Blueprint $table): void {
                // Definizione dei campi

                // Utilizziamo updateTimestamps per gestire created_at, updated_at e deleted_at
                $this->updateTimestamps($table, true);
            }
        );

        // -- UPDATE --
        $this->tableUpdate(
            function (Blueprint $table): void {
                // Verifiche e aggiornamenti

                $this->updateTimestamps($table, true);
            }
        );
    }
};
```

## Proprietà Obbligatorie

### 1. `$table`

**Definizione**: Nome della tabella nel database
**Esempio**: `protected string $table = 'language_lines';`

### 2. `$connection`

**Definizione**: Connessione al database da utilizzare
**Valori possibili**:
- `'mysql'` - Connessione principale (default)
- `'user'` - Connessione per dati utente
- `'tenant'` - Connessione per dati tenant

### 3. `$model_class`

**Definizione**: Classe del modello Eloquent associato
**Esempio**: `protected ?string $model_class = Translation::class;`

## Tabelle Specifiche del Modulo Lang

### 1. `language_lines`

Tabella principale per le traduzioni:

```php
protected string $table = 'language_lines';
protected ?string $connection = 'mysql';
protected ?string $model_class = Translation::class;
```

**Campi**:
- `id` - Chiave primaria
- `group` - Gruppo di traduzione (es. validation, auth)
- `key` - Chiave di traduzione
- `text` - Testo tradotto in formato JSON
- `locale` - Locale della lingua (es. en, it, de)
- `created_at`, `updated_at`, `deleted_at` - Timestamps

**Indici**:
- `group` - Indice per ottimizzare le query per gruppo
- `locale` - Indice per ottimizzare le query per lingua
- `language_lines_unique` - Indice unique su (group, key, locale)

### 2. `translation_groups`

Tabella per i gruppi di traduzione:

```php
protected string $table = 'translation_groups';
protected ?string $connection = 'mysql';
protected ?string $model_class = TranslationGroup::class;
```

### 3. `translation_keys`

Tabella per le chiavi di traduzione:

```php
protected string $table = 'translation_keys';
protected ?string $connection = 'mysql';
protected ?string $model_class = TranslationKey::class;
```

## Best Practices Specifiche

### 1. Gestione delle Traduzioni JSON

```php
// ✅ Corretto - Campo JSON per le traduzioni
$table->json('text')->comment('Translation text in JSON format');

// ❌ Sbagliato - Campo text semplice
$table->text('text');
```

### 2. Indici per Performance

```php
// Indici per ottimizzare le query più frequenti
$table->string('group')->index();
$table->string('locale')->index();
$table->unique(['group', 'key', 'locale'], 'language_lines_unique');
```

### 3. Commenti Descriptivi

```php
$table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
$table->string('key')->comment('Translation key');
$table->json('text')->comment('Translation text in JSON format');
$table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
```

### 4. Verifica Esistenza Colonne

```php
$this->tableUpdate(
    function (Blueprint $table): void {
        if (! $this->hasColumn('group')) {
            $table->string('group')->index()->comment('Translation group');
        }

        if (! $this->hasColumn('key')) {
            $table->string('key')->comment('Translation key');
        }

        // Verifica indice unique
        if (! $this->hasIndex('language_lines_unique')) {
            $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
        }

        $this->updateTimestamps($table, true);
    }
);
```

## Errori Comuni e Correzioni

### 1. Mancanza delle Proprietà Obbligatorie

**❌ Errore**:
```php
return new class extends XotBaseMigration
{
    public function up(): void
    {
        // Mancano le proprietà $table e $connection
    }
};
```

**✅ Correzione**:
```php
return new class extends XotBaseMigration
{
    protected string $table = 'language_lines';
    protected ?string $connection = 'mysql';
    protected ?string $model_class = Translation::class;

    public function up(): void
    {
        // ...
    }
};
```

### 2. Campo JSON Non Definito Correttamente

**❌ Errore**:
```php
$table->text('text'); // Campo text semplice
```

**✅ Correzione**:
```php
$table->json('text')->comment('Translation text in JSON format');
```

### 3. Mancanza di Indici

**❌ Errore**:
```php
$table->string('group'); // Senza indice
$table->string('locale'); // Senza indice
```

**✅ Correzione**:
```php
$table->string('group')->index();
$table->string('locale')->index();
$table->unique(['group', 'key', 'locale'], 'language_lines_unique');
```

### 4. Timestamps Non Gestiti

**❌ Errore**:
```php
// Mancano i timestamp
```

**✅ Correzione**:
```php
$this->updateTimestamps($table, true); // Include soft delete
```

## Esempio Completo Corretto

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Lang\Models\Translation;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrazione per la creazione della tabella language_lines.
 *
 * Questa tabella gestisce le traduzioni del sistema multilanguage,
 * memorizzando le chiavi di traduzione e i testi in formato JSON
 * per supportare multiple lingue.
 *
 * @see docs/migration_standards.md
 */
return new class extends XotBaseMigration
{
    /**
     * Nome della tabella.
     *
     * @var string
     */
    protected string $table = 'language_lines';

    /**
     * Connessione al database.
     *
     * @var string
     */
    protected ?string $connection = 'mysql';

    /**
     * Classe del modello associato.
     *
     * @var string|null
     */
    protected ?string $model_class = Translation::class;

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(
            function (Blueprint $table): void {
                $table->id();
                $table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
                $table->string('key')->comment('Translation key');
                $table->json('text')->comment('Translation text in JSON format');
                $table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
                $table->unique(['group', 'key', 'locale'], 'language_lines_unique');

                // Utilizziamo updateTimestamps per gestire created_at, updated_at e deleted_at
                $this->updateTimestamps($table, true);
            }
        );

        // -- UPDATE --
        $this->tableUpdate(
            function (Blueprint $table): void {
                // Verifica se le colonne esistono prima di aggiungerle
                if (! $this->hasColumn('group')) {
                    $table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
                }

                if (! $this->hasColumn('key')) {
                    $table->string('key')->comment('Translation key');
                }

                if (! $this->hasColumn('text')) {
                    $table->json('text')->comment('Translation text in JSON format');
                }

                if (! $this->hasColumn('locale')) {
                    $table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
                }

                // Verifica se l'indice unique esiste
                if (! $this->hasIndex('language_lines_unique')) {
                    $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
                }

                $this->updateTimestamps($table, true);
            }
        );
    }
};
```

## Conclusione

Seguire queste best practices per le migrazioni del modulo Lang garantisce:

- ✅ **Coerenza** con gli standard del progetto
- ✅ **Performance** ottimizzate con indici appropriati
- ✅ **Manutenibilità** con codice ben documentato
- ✅ **Robustezza** con verifiche di esistenza
- ✅ **Scalabilità** per supportare multiple lingue

Consultare sempre la documentazione generale delle migrazioni in `Modules/Xot/docs/migration_standards.md` per ulteriori dettagli.


<a id="migration-corrections-summary-9826aab01c"></a>

## Correzioni Migrazione - Modulo Lang

Fonte `migration_corrections_summary.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Correzioni Migrazione - Modulo Lang"
module: "Lang"
type: concept
tags: [REDUNDANCY, ANALYSIS]
created: 2026-07-14
updated: 2026-07-14
qmd: "redundancy analysis"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Correzioni Migrazione - Modulo Lang

## Problema Identificato

La migrazione `2025_03_20_000001_create_language_lines_table.php` non seguiva gli standard del progetto.

## Errori Originali

### ❌ Mancanza delle Proprietà Obbligatorie

```php
return new class extends XotBaseMigration {
    protected ?string $model_class = Translation::class;
    // Mancavano: $table e $connection
```

### ❌ Struttura Non Standard

- Mancava la documentazione completa
- Mancavano le verifiche di esistenza colonne
- Mancava la gestione corretta dei timestamp

## Correzioni Implementate

### ✅ Proprietà Obbligatorie Aggiunte

```php
/**
 * Nome della tabella.
 *
 * @var string
 */
protected string $table = 'language_lines';

/**
 * Connessione al database.
 *
 * @var string
 */
protected ?string $connection = 'mysql';

/**
 * Classe del modello associato.
 *
 * @var string|null
 */
protected ?string $model_class = Translation::class;
```

### ✅ Documentazione Completa

```php
/**
 * Migrazione per la creazione della tabella language_lines.
 *
 * Questa tabella gestisce le traduzioni del sistema multilanguage,
 * memorizzando le chiavi di traduzione e i testi in formato JSON
 * per supportare multiple lingue.
 *
 * @see docs/migration_standards.md
 */
```

### ✅ Verifiche di Esistenza

```php
$this->tableUpdate(
    function (Blueprint $table): void {
        // Verifica se le colonne esistono prima di aggiungerle
        if (! $this->hasColumn('group')) {
            $table->string('group')->index()->comment('Translation group (e.g., validation, auth)');
        }

        if (! $this->hasColumn('key')) {
            $table->string('key')->comment('Translation key');
        }

        if (! $this->hasColumn('text')) {
            $table->json('text')->comment('Translation text in JSON format');
        }

        if (! $this->hasColumn('locale')) {
            $table->string('locale')->index()->comment('Language locale (e.g., en, it, de)');
        }

        // Verifica se l'indice unique esiste
        if (! $this->hasIndex('language_lines_unique')) {
            $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
        }

        $this->updateTimestamps($table, true);
    }
);
```

### ✅ Gestione Timestamps

```php
// Utilizziamo updateTimestamps per gestire created_at, updated_at e deleted_at
$this->updateTimestamps($table, true);
```

## Standard Seguiti

### 1. Estensione XotBaseMigration

✅ Tutte le migrazioni devono estendere `XotBaseMigration`

### 2. Proprietà Obbligatorie

✅ `$table` - Nome della tabella
✅ `$connection` - Connessione database
✅ `$model_class` - Classe del modello

### 3. Documentazione

✅ Commenti descriptivi per ogni campo
✅ Documentazione dello scopo della migrazione
✅ Riferimenti alla documentazione

### 4. Verifiche di Sicurezza

✅ `hasColumn()` per verificare esistenza colonne
✅ `hasIndex()` per verificare esistenza indici
✅ `tableCreate()` e `tableUpdate()` per gestione sicura

### 5. Performance

✅ Indici appropriati per query frequenti
✅ Indice unique per integrità dati
✅ Commenti per manutenzione

## Risultato Finale

La migrazione ora segue completamente gli standard del progetto:

- ✅ **Coerenza** con le altre migrazioni
- ✅ **Robustezza** con verifiche di esistenza
- ✅ **Performance** con indici ottimizzati
- ✅ **Manutenibilità** con documentazione completa
- ✅ **Scalabilità** per supportare multiple lingue

## Riferimenti

- [Standard Migrazioni](../../Xot/docs/migration_standards.md)
- [Best Practices Migrazioni Lang](raccolta-architettura.md#migration-best-practices-1dc75c8877)
- [Documentazione Generale](../../Xot/docs/migration_guidelines.md)

## Lezioni Apprese

1. **Sempre verificare le proprietà obbligatorie** (`$table`, `$connection`)
2. **Utilizzare sempre `updateTimestamps()`** per gestire i timestamp
3. **Implementare verifiche di esistenza** per evitare errori
4. **Documentare completamente** lo scopo e la struttura
5. **Seguire gli standard del progetto** per coerenza


<a id="migration-patterns-4f62f6b483"></a>

## Migration patterns — puntatore storico

Fonte `migration_patterns.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Migration patterns — puntatore storico"
type: pointer
module: Lang
status: superseded
created: 2026-07-14
updated: 2026-11-05
tags: [migration, pointer, superseded]
qmd: "migration patterns legacy Lang pointer XotBaseMigration"
superseded_by: migrations.md
related:
  - ./migrations.md
  - ../../Xot/docs/wiki/rules/migration-filename-from-model-name.md
~~~

</details>

# Pattern delle migrazioni: fonte canonica

Questa copia storica duplicava `migration-patterns.md`. Entrambi i file ora
puntano alla guida canonica di Lang [migrations.md](raccolta-architettura.md#migrations-e1c370534d) e alla
[regola Xot di naming](../../../../Xot/docs/wiki/reference/raccolta-architettura.md#migration-filename-from-model-name-a7d2ce613a).

Non aggiungere nuove regole qui: mantenere esempi e procedure in un solo owner
riduce divergenze tra i moduli.


<a id="migrations-e1c370534d"></a>

## migrations

Fonte `migrations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "migrations"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "migrations"
issues: []
discussions: []
status: draft
~~~

</details>

# Migrations: Lang Module

Questo documento descrive le migrazioni nel modulo Lang e il loro contratto con
`XotBaseMigration`.

## Philosophy

Nel modulo Lang, ogni modello database-backed ha esattamente una migrazione corrispondente:

| Model | Migration | Status |
|-------|-----------|--------|
| `LanguageLine` | `2024_03_20_000001_create_language_lines_table.php` | ✅ DB-backed |
| `Post` | `2026_01_21_211814_create_posts_table.php` + update UUID | ✅ DB-backed |
| `Translation` | `2026_01_21_211815_create_translations_table.php` + update UUID | ✅ DB-backed |
| `Post` | `2026_01_21_211814_create_posts_table.php` + `2026_11_05_100000_create_posts_table.php` | ✅ DB-backed |
| `Translation` | `2026_01_21_211815_create_translations_table.php` + `2026_11_05_100001_create_translations_table.php` | ✅ DB-backed |
| `TranslationFile` | *none* (uses Sushi trait) | ✅ In-memory |

**Parity Rule**: `TranslationFile` estende `BaseModel` con il trait `Sushi` (in-memory model), quindi non richiede una migrazione di creazione. Le migrazioni additive di aggiornamento sono distinte dalle migrazioni di creazione e non violano la parità modello/tabella.

## Key Models Explained

### LanguageLine

Memorizza singole linee di traduzione organizzate per gruppo, chiave e locale.

- **Columns**: `id`, `group`, `key`, `text` (JSON), `locale`
- **Purpose**: Gestione granulare di stringhe traducibili
- **Unique constraint**: `(group, key, locale)`: una sola traduzione per combo

### Post

Modello versatile per post, pagine, e contenuti editoriali con metadati SEO.

- **Columns**: `id` (string primary key), `user_id`, `title`, `content`, `slug`, `status`, `published_at`, `image_*`, `meta_*`, `url_lang` (JSON)
- **Purpose**: Gestione articoli, pagine blog, contenuti multilingue
- **Key features**: Sluggable, Updater trait, supports parent posts via `post_id`

### Translation

Traduzione di chiavi namespace/group gestita da Laravel Translation Manager.

- **Columns**: `id`, `lang`, `key`, `value`, `namespace`, `group`, `item`, `locale`, `user_id`
- **Purpose**: Archiviazione e sincronizzazione traduzioni da file a database
- **Modeled after**: [barryvdh/laravel-translation-manager](https://github.com/barryvdh/laravel-translation-manager)

### TranslationFile

Modello Sushi (in-memory, non-persistent) che carica dinamicamente file di traduzione dal filesystem.

- **Type**: Sushi (no DB table)
- **Data source**: File system translations via `GetAllTranslationAction`
- **Why Sushi**: Riflessione sulle strutture file senza persistenza: perfetto per strumenti admin

## Migration Naming Convention

Tutti i filename mantengono timestamp, azione, tabella owner plurale in
`snake_case` e suffisso `_table.php`. Le creazioni seguono
`YYYY_MM_DD_HHMMSS_create_<table_plurale>_table.php`; `XotBaseMigration`
singularizza la tabella e ricava il modello. Le migrazioni additive usano un
verbo descrittivo (per esempio `update_<table_plurale>_table`) e dichiarano
`$model_class`, perché il modello non è derivabile dal pattern `create_*_table`.
singularizza la tabella e ricava il modello. Una tabella ha una sola migrazione
owner `create_*_table`: i cambi colonna si applicano dentro il suo `tableUpdate()`
e si cambia il timestamp (one-migration-per-model). Le eccezioni `add_*` /
`update_*` / `fix_*` già pubblicate restano finché non sono consolidate.

Esempi:

- `2024_03_20_000001_create_language_lines_table.php`: creazione `LanguageLine`.
- `2026_01_21_211814_create_posts_table.php`: creazione `Post`.
- `2026_01_21_211815_create_translations_table.php`: creazione `Translation`.
- `2026_11_05_100000_update_posts_table.php`: aggiornamento `Post`.
- `2026_11_05_100001_update_translations_table.php`: aggiornamento `Translation`.
- `2026_11_05_100000_create_posts_table.php`: migrazione owner `Post`, inclusa la compatibilità UUID.
- `2026_11_05_100001_create_translations_table.php`: migrazione owner `Translation`, inclusa la compatibilità UUID.

L'audit del naming sulle migrazioni dei moduli è documentato nella
[story BMAD di convenzione](../../stories/0082-user-id-uuid-migration-convention.story.md):
245 file su 252 in `Modules/*/database/migrations/` rispettano il formato
`timestamp_azione_modello-plurale_table.php`; `Themes/*/database/migrations/`
non contiene migrazioni. Le sette eccezioni già pubblicate sono censite nella
story BMAD Xot e non si rinominano retroattivamente: una variazione del filename
cambia la chiave nel ledger Laravel.

Il ledger Laravel identifica una migrazione per filename: una rinomina può far
considerare pendente lo stesso file. Queste due migrazioni additive mantengono il
timestamp, dichiarano `$model_class` e delegano a un helper idempotente che salta
una colonna già UUID e rifiuta dati legacy non mappati. Per gli altri file già
distribuiti, verificare sempre il ledger e usare una correzione forward-only;
non rinominare alla cieca una migrazione non idempotente.

## Timestamp & Audit Columns

Tutte le migrazioni del Lang utilizzano `$this->updateTimestamps()` per aggiungere colonne di audit:

```php
$this->tableUpdate(function (Blueprint $table): void {
    $this->updateTimestamps($table, false);  // false = no soft deletes
});
```

**Columns added**:
- `created_at`: Timestamp creazione record
- `updated_at`: Timestamp ultimo aggiornamento
- `created_by`: User ID creatore
- `updated_by`: User ID last updater
- `deleted_at`: (optional, if soft deletes enabled)
- `deleted_by`: (optional, if soft deletes enabled)

Nessun modello Lang usa soft deletes, quindi `deleted_at` e `deleted_by` NON vengono aggiunti.

## XotBaseMigration Pattern

Ogni migrazione estende `XotBaseMigration`. La classe modello è **opzionale**: XotBaseMigration la deriva dal nome file:

**Template (Minimale - Raccomandato):**
```php
<?php
declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration {
    // Il modello è derivato dal filename: 2026_01_21_211814_create_posts_table.php → Post
    // Aggiungi $model_class solo se serve esplicitazione

    public function up(): void
    {
        // CREATE: Table structure
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();
            $table->string('column_name');
        });

        // UPDATE: Audit columns
        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps($table, false);  // false = no soft deletes
        });
    }
};
```

**Template (Esplicito - Opzionale):**
```php
<?php
declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Lang\Models\Post;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration {
    // Specifica il modello se vuoi esplicitazione nella migrazione
    protected ?string $model_class = Post::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();
            $table->string('column_name');
        });

        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps($table, false);
        });
    }
};
```

### Key Methods

| Method | Purpose |
|--------|---------|
| `$this->tableCreate($closure)` | Crea la tabella (idempotente) |
| `$this->tableUpdate($closure)` | Modifica la tabella (idempotente) |
| `$this->hasColumn($name)` | Verifica se colonna esiste |
| `$this->updateTimestamps($table, $softDeletes)` | Aggiunge colonne di audit |
| `$this->getTable()` | Ottiene nome tabella dal modello |
| `$this->getConn()` | Ottiene connessione dal modello |

### Why XotBaseMigration

- **Single source of truth**: Nome tabella e connessione derivano dal modello, mai hardcoded
- **Idempotent**: `tableCreate()` e `tableUpdate()` sono safe da re-run
- **Audit built-in**: Colonne di audit aggiunte automaticamente
- **Error prevention**: Fallisce fast se il modello non esiste
- **Connection safety**: Connessioni custom derivano dal modello, non ripetute

## Automatic Connection Resolution

### 7. Connessione Automatica: Niente `$connection` nelle Migrazioni

**Regola fondamentale**: Le migrazioni che estendono `XotBaseMigration` **NON devono dichiarare** la proprietà `$connection`.

```php
// ❌ VIETATO: Non serve e crea duplicazione
return new class extends XotBaseMigration {
    protected ?string $model_class = Project::class;
    protected string $connection = 'tenant_db'; // RIMOVI QUESTO
    // ...
};

// ✅ CORRETTO: La connessione deriva automaticamente dal modello
return new class extends XotBaseMigration {
    protected ?string $model_class = Project::class; // Project ha $connection = 'tenant_db'
    // ...
};
```

**Perché**:
1. **Single source of truth**: La connessione è definita **una sola volta** nel Model (`protected $connection = 'tenant_db';`)
2. **XotBaseMigration la calcola**: Il metodo `$this->getConn()` legge la proprietà `$connection` dal modello specificato in `$model_class`
3. **Zero duplicazione**: Evita errori di sincronizzazione se la connessione cambia nel modello
4. **Fail fast**: Se il modello non ha `$connection` definito, usa la default (`mysql`): comportamento esplicito e prevedibile

**Come funziona internamente** (in `XotBaseMigration`):
```php
protected function getConn(): string
{
    if ($this->model_class) {
        $model = new $this->model_class();
        return $model->getConnectionName(); // Legge $model->connection
    }
    return config('database.default');
}
```

**Verifica**: Grep per confermare assenza di `$connection` nelle migrazioni:
```bash
grep -r "protected.*\$connection" laravel/Modules/*/database/migrations/*.php
# Deve restituire 0 risultati
```

## Verification Checklist

Prima di considerare una migrazione completa:

- [ ] Estende `XotBaseMigration` (non `Migration`)
- [ ] Ha `protected ?string $model_class = ModelClass::class;`
- [ ] Usa `$this->tableCreate()` per la struttura iniziale
- [ ] Usa `$this->tableUpdate()` per colonne di audit
- [ ] Chiama `$this->updateTimestamps($table, false)` (o `true` per soft deletes)
- [ ] Non ha hardcoded table names (usa `$this->getTable()`)
- [ ] Non ha hardcoded connections (deriva dal modello)
- [ ] Nome file segue formato: `YYYY_MM_DD_HHMMSS_create_<table>_table.php`
- [ ] File è in `database/migrations/` (non in sottocartelle)
- [ ] PHPStan L10 non segnala errori

## Discovery Commands

### Count models vs migrations (verify parity)

```bash
# Count concrete models (not base, trait, policy, contract)
MODELS=$(grep -l "^class.*extends.*Model" Modules/Lang/app/Models/*.php | wc -l)

# Count migrations
MIGRATIONS=$(ls Modules/Lang/database/migrations/*.php 2>/dev/null | wc -l)

echo "Models with DB: $(( MODELS - 1 ))"  # -1 for TranslationFile (Sushi)
echo "Migrations: $MIGRATIONS"
```

**Expected**:
```
Models with DB: 3
Migrations: 3
```

### List migrations with their models

```bash
for file in Modules/Lang/database/migrations/*.php; do
    grep -o "class.*extends XotBaseMigration" "$file" >/dev/null && \
    MODEL=$(grep -o "protected ?string \$model_class = [^;]*" "$file") && \
    echo "$(basename "$file") → $MODEL"
done
```

**Expected output**:
```
2024_03_20_000001_create_language_lines_table.php → protected ?string $model_class = LanguageLine::class;
2026_01_21_211814_create_posts_table.php → protected ?string $model_class = Post::class;
2026_01_21_211815_create_translations_table.php → protected ?string $model_class = Translation::class;
```

### Check migration naming compliance

```bash
# All should start with YYYY_MM_DD_HHMMSS_create_
ls -1 Modules/Lang/database/migrations/*.php | \
  grep -v "^[0-9]\{4\}_[0-9]\{2\}_[0-9]\{2\}_[0-9]\{6\}_create_"
# Should output nothing
```

### Validate XotBaseMigration inheritance

```bash
# All migrations must extend XotBaseMigration
grep -L "extends XotBaseMigration" Modules/Lang/database/migrations/*.php
# Should output nothing
```

## Quality Gates

Quando si modifica una migrazione o se ne aggiunge una nuova:

```bash
# 1. Syntax check
php -l Modules/Lang/database/migrations/YYYY_MM_DD_HHMMSS_create_name_table.php

# 2. PHPStan (L10)
php vendor/bin/phpstan analyse \
  Modules/Lang/database/migrations/YYYY_MM_DD_HHMMSS_create_name_table.php \
  --level=10

# 3. PHPMD
php vendor/bin/phpmd Modules/Lang/database/migrations \
  text codesize,naming,unusedcode

# 4. Run migrations
php artisan migrate --path=Modules/Lang/database/migrations

# 5. Rollback test
php artisan migrate:rollback --path=Modules/Lang/database/migrations
php artisan migrate --path=Modules/Lang/database/migrations
```

## Related Documentation

- **XotBaseMigration source**: `Modules/Xot/app/Database/Migrations/XotBaseMigration.php`
- **XotBaseMigration docs**: `Modules/Xot/docs/migrations.md`
- **Migration naming standard**: `docs/wiki/rules/migration-naming-standard.md`
- **Migration parity pattern**: `docs/wiki/patterns/migration-naming-and-parity-convention.md`
- **BaseModel traits**: `Modules/Lang/app/Models/BaseModel.php`

## Audit Status

**Date**: 2026-07-15
**Status**: ✅ COMPLIANT: 100% parity (3 DB models = 3 migrations)
**XotBaseMigration compliance**: ✅ All 3 migrations conform
**Naming compliance**: ✅ All follow `create_` prefix convention
**Soft deletes**: ❌ None use soft deletes (correct for Lang domain)

---
*Last updated: 2026-07-15*


<a id="model-factory-seeder-bec6ea8dce"></a>

## Model/Factory/Seeder Audit

Fonte `model-factory-seeder.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Model/Factory/Seeder Audit"
module: "Lang"
type: concept
tags: [REDUNDANCY, ANALYSIS]
created: 2026-07-14
updated: 2026-07-14
qmd: "redundancy analysis"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Model/Factory/Seeder Audit

Generated: [DATE] 16:29

## Coverage
| Model | Factory | Seeded |
|---|---|---|
| Translation | yes | no |
| TranslationFile | yes | no |
| Post | yes | no |
| LinkedTrait | n/a | n/a |
| HasStrictTranslations | n/a | n/a |
| HasTranslationsContract | n/a | n/a |

Seeder: `database/seeders/LangDatabaseSeeder.php`

## Missing / Actions
- Add exemplar seeding for `Translation`/`TranslationFile`/`Post` if needed for demos/tests.
- Traits/contracts are infra; exclude from factories/seeders.

## Likely non-business-critical
- All trait/contract entries (infra-only).


<a id="model-translations-2ccb2b831e"></a>

## Model Translations in `saluteora`

Fonte `model_translations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Model Translations in `saluteora`"
module: "Lang"
type: concept
tags: [lang, service, helper, text]
created: 2026-07-14
updated: 2026-07-14
qmd: "lang service helper text fix"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Model Translations in `saluteora`

## Overview
In a healthcare application like `saluteora`, translating model data such as medical content, patient information, or service descriptions is critical for user accessibility across different languages. This document outlines how to implement model translations without packages and explores package-based solutions for more complex needs.

## Approach 1: Manual Model Translations (Without Packages)

This approach involves creating separate tables for translatable content, ensuring full control over the database structure and translation logic.

### Database Structure
- **Base Table**: Stores non-translatable data (e.g., IDs, dates).
- **Translation Table**: Stores translatable fields linked to the base table by ID and locale.

Example for a `Service` model in a healthcare context:
```php
// Migration for services table
Schema::create('services', function (Blueprint $table) {
    $table->id();
    $table->dateTime('created_at')->nullable();
    $table->softDeletes();
    $table->timestamps();
});

// Migration for service_translations table
Schema::create('service_translations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('service_id')->constrained()->cascadeOnDelete();
    $table->string('locale');
    $table->string('name');
    $table->text('description');
    $table->softDeletes();
    $table->timestamps();
});
```

### Model Setup
- **Base Model**: Defines relationships and attribute accessors to fetch translations automatically based on the current locale.
- **Translation Model**: Manages the translated content.

```php
// app/Models/Service.php
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;

    protected $fillable = [];

    protected $with = ['defaultTranslation'];

    public function name(): Attribute
    {
        return new Attribute(get: fn() => $this->defaultTranslation->name);
    }

    public function description(): Attribute
    {
        return new Attribute(get: fn() => $this->defaultTranslation->description);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(ServiceTranslation::class);
    }

    public function defaultTranslation(): HasOne
    {
        return $this->translations()->one()->where('locale', app()->getLocale());
    }
}

// app/Models/ServiceTranslation.php
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceTranslation extends Model
{
    use SoftDeletes;

    protected $fillable = ['service_id', 'locale', 'name', 'description'];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
```

### Controller Logic
Handle creation and updates by managing translations for each supported locale:

```php
// app/Http/Controllers/ServiceController.php
public function store(Request $request): RedirectResponse
{
    $rules = [];
    foreach (config('app.available_locales') as $locale) {
        $rules += [
            'name.' . $locale => ['required', 'string'],
            'description.' . $locale => ['required', 'string'],
        ];
    }
    $this->validate($request, $rules);

    $service = Service::create([]);
    foreach (config('app.available_locales') as $locale) {
        $service->translations()->create([
            'locale' => $locale,
            'name' => $request->input('name.' . $locale),
            'description' => $request->input('description.' . $locale),
        ]);
    }
    return redirect()->route('services.index');
}
```

### View Integration
Create forms that allow input for each language:

```php
// resources/views/services/create.blade.php
<form action="{{ route('services.store') }}" method="POST">
    @csrf
    @foreach(config('app.available_locales') as $locale)
        <fieldset class="border-2 w-full p-4 rounded-lg mb-4">
            <legend>Content for {{ strtoupper($locale) }}</legend>
            <div class="mb-4">
                <label for="name[{{$locale}}]">Name</label>
                <input type="text" name="name[{{$locale}}]" id="name[{{$locale}}]" class="bg-gray-100 border-2 w-full p-4 rounded-lg" value="{{ old('name.'.$locale) }}">
                @error('name.'.$locale)
                    <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="description[{{$locale}}]">Description</label>
                <textarea name="description[{{$locale}}]" id="description[{{$locale}}]" cols="30" rows="4" class="bg-gray-100 border-2 w-full p-4 rounded-lg">{{ old('description.'.$locale) }}</textarea>
                @error('description.'.$locale)
                    <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
                @enderror
            </div>
        </fieldset>
    @endforeach
    <button type="submit" class="bg-blue-500 text-white px-4 py-3 rounded font-medium w-full">Create Service</button>
</form>
```

## Approach 2: Using Packages for Model Translations

### Spatie Laravel Translatable
- **Purpose**: Simplifies model translations by storing translations in a JSON column.
- **Key Features**:
  - JSON-based storage for translations
  - Easy attribute access with current locale
  - Fallback locale support
- **Implementation**:
  ```bash
  composer require spatie/laravel-translatable
  ```
  Add the `HasTranslations` trait to models:
  ```php
  // app/Models/Service.php
  use Spatie\Translatable\HasTranslations;
  class Service extends Model
  {
      use HasTranslations;
      public $translatable = ['name', 'description'];
  }
  ```
  Store translations:
  ```php
  $service = new Service();
  $service->setTranslation('name', 'en', 'Medical Consultation');
  $service->setTranslation('name', 'it', 'Consultazione Medica');
  $service->save();
  ```
  Retrieve:
  ```php
  echo $service->name; // Returns based on current locale
  ```

### Astrotomic Laravel Translatable
- **Purpose**: Uses a separate translation table per model, similar to the manual approach but with built-in helpers.
- **Key Features**:
  - Dedicated translation tables
  - Automatic relationship management
  - Fallback support
- **Implementation**:
  ```bash
  composer require astrotomic/laravel-translatable
  php artisan vendor:publish --provider="Astrotomic\Translatable\TranslatableServiceProvider"
  php artisan migrate
  ```
  Configure models with `Translatable` contract and trait, defining translatable fields.

## Recommendation for `saluteora`
- **Primary Approach**: Start with **Spatie Laravel Translatable** for its simplicity and efficiency with JSON columns. This is ideal for most healthcare content models where quick setup and maintenance are priorities.
- **Fallback**: For complex models requiring detailed translation tracking or separate table structures (e.g., for audit purposes), consider the manual approach or **Astrotomic Laravel Translatable**.

This strategy ensures flexibility to adapt based on model complexity while maintaining ease of use for developers and translators in a healthcare setting.


<a id="modelli-factory-seeder-analisi-b248e73702"></a>

## Analisi Modelli, Factory e Seeder - Modulo Lang

Fonte `modelli-factory-seeder-analisi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Analisi Modelli, Factory e Seeder - Modulo Lang"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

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

### Translation - Traduzioni Dinamiche
**Utilizzo**: Sistema traduzioni dinamiche runtime
**Caratteristiche**:
- **Dynamic Loading**: Caricamento dinamico traduzioni
- **Cache Integration**: Integrazione cache traduzioni
- **Fallback System**: Sistema fallback lingue
- **Hot Reload**: Ricaricamento traduzioni senza restart
- **Namespace Support**: Supporto namespace moduli

**Business Logic <nome progetto>**:
- **Medical Terms**: Traduzioni terminologia medica
- **UI Elements**: Elementi interfaccia multilingua
- **Error Messages**: Messaggi errore localizzati
- **Report Templates**: Template referti multilingua
- **Appointment Labels**: Etichette appuntamenti

### TranslationFile - File Traduzioni
**Utilizzo**: Gestione file traduzioni fisici
**Caratteristiche**:
- **File Management**: Gestione file traduzioni
- **Format Support**: Supporto PHP, JSON, YAML
- **Validation**: Validazione sintassi traduzioni
- **Sync Management**: Sincronizzazione file-database
- **Version Control**: Controllo versioni file

### Post - Contenuti Multilingua
**Utilizzo**: Contenuti CMS multilingua
**Caratteristiche**:
- **Multi-language Content**: Contenuti multilingua
- **SEO Support**: Supporto SEO multilingua
- **URL Localization**: Localizzazione URL
- **Content Fallback**: Fallback contenuti
- **Translation Status**: Stato traduzioni contenuti

## Seeder Mancanti Necessari

### Seeder Core da Creare
1. **TranslationFileSeeder** - Per file traduzioni base
2. **PostSeeder** - Per contenuti multilingua esempio

### Seeder Specializzati
1. **MedicalTranslationSeeder** - Per terminologia medica
2. **UITranslationSeeder** - Per elementi interfaccia

## Factory Mancanti (Nessuna)
Tutti i modelli attivi hanno le factory corrispondenti.

## Raccomandazioni

### Azioni Immediate
1. **Rimuovere file .fixed**: Eliminare file backup
2. **Creare seeder mancanti**: TranslationFileSeeder, PostSeeder
3. **Seeder medici**: MedicalTranslationSeeder per terminologia
4. **Test multilingua**: Implementare test traduzioni

### Azioni Future
1. **Performance optimization**: Ottimizzare cache traduzioni
2. **Translation management**: Sistema gestione traduzioni avanzato
3. **Auto-translation**: Integrazione servizi traduzione automatica
4. **Quality assurance**: Sistema QA traduzioni

## Collegamenti

### Documentazione Correlata
- [Translation System](raccolta-funzionalita-parte-f.md#translation-system-de89b7afd7)
- [Multi-language Support](./multi_language_support.md)
- [Localization Best Practices](./localization_best_practices.md)

### Moduli Collegati
- [<nome progetto> Module](../../<nome progetto>/docs/modelli_factory_seeder_analisi.md) - Traduzioni mediche
- [User Module](../../../../User/docs/wiki/reference/raccolta-strumenti.md#modelli-factory-seeder-analisi-c46c4fa77f) - Traduzioni utente
- [Cms Module](../../../../Cms/docs/wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-c46c4fa77f) - Contenuti multilingua
- [Notify Module](../../../../Notify/docs/wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-c46c4fa77f) - Notifiche multilingua

*Ultimo aggiornamento: Gennaio 2025*
*Analisi completa di 6 modelli, sistema traduzioni completo*
*Analisi completa di 6 modelli, sistema traduzioni completo*
*Analisi completa di 6 modelli, sistema traduzioni completo*
*Analisi completa di 6 modelli, sistema traduzioni completo*
*Analisi completa di 6 modelli, sistema traduzioni completo*


<a id="modelli-factory-seeder-analisi-c46c4fa77f"></a>

## Analisi Modelli, Factory e Seeder - Modulo Lang

Fonte `modelli_factory_seeder_analisi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Analisi Modelli, Factory e Seeder - Modulo Lang"
module: "Lang"
type: concept
tags: [guida, migrazione, step, by]
created: 2026-07-14
updated: 2026-07-14
qmd: "guida migrazione step by step"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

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

### Translation - Traduzioni Dinamiche
**Utilizzo**: Sistema traduzioni dinamiche runtime
**Caratteristiche**:
- **Dynamic Loading**: Caricamento dinamico traduzioni
- **Cache Integration**: Integrazione cache traduzioni
- **Fallback System**: Sistema fallback lingue
- **Hot Reload**: Ricaricamento traduzioni senza restart
- **Namespace Support**: Supporto namespace moduli

**Business Logic SaluteOra**:
- **Medical Terms**: Traduzioni terminologia medica
- **UI Elements**: Elementi interfaccia multilingua
- **Error Messages**: Messaggi errore localizzati
- **Report Templates**: Template referti multilingua
- **Appointment Labels**: Etichette appuntamenti

### TranslationFile - File Traduzioni
**Utilizzo**: Gestione file traduzioni fisici
**Caratteristiche**:
- **File Management**: Gestione file traduzioni
- **Format Support**: Supporto PHP, JSON, YAML
- **Validation**: Validazione sintassi traduzioni
- **Sync Management**: Sincronizzazione file-database
- **Version Control**: Controllo versioni file

### Post - Contenuti Multilingua
**Utilizzo**: Contenuti CMS multilingua
**Caratteristiche**:
- **Multi-language Content**: Contenuti multilingua
- **SEO Support**: Supporto SEO multilingua
- **URL Localization**: Localizzazione URL
- **Content Fallback**: Fallback contenuti
- **Translation Status**: Stato traduzioni contenuti

## Seeder Mancanti Necessari

### Seeder Core da Creare
1. **TranslationFileSeeder** - Per file traduzioni base
2. **PostSeeder** - Per contenuti multilingua esempio

### Seeder Specializzati
1. **MedicalTranslationSeeder** - Per terminologia medica
2. **UITranslationSeeder** - Per elementi interfaccia

## Factory Mancanti (Nessuna)
Tutti i modelli attivi hanno le factory corrispondenti.

## Raccomandazioni

### Azioni Immediate
1. **Rimuovere file .fixed**: Eliminare file backup
2. **Creare seeder mancanti**: TranslationFileSeeder, PostSeeder
3. **Seeder medici**: MedicalTranslationSeeder per terminologia
4. **Test multilingua**: Implementare test traduzioni

### Azioni Future
1. **Performance optimization**: Ottimizzare cache traduzioni
2. **Translation management**: Sistema gestione traduzioni avanzato
3. **Auto-translation**: Integrazione servizi traduzione automatica
4. **Quality assurance**: Sistema QA traduzioni

## Collegamenti

### Documentazione Correlata
- [Translation System](raccolta-funzionalita-parte-f.md#translation-system-de89b7afd7)
- [Multi-language Support](./multi_language_support.md)
- [Localization Best Practices](./localization_best_practices.md)

### Moduli Collegati
- [SaluteOra Module](../../SaluteOra/docs/modelli_factory_seeder_analisi.md) - Traduzioni mediche
- [User Module](../../../../User/docs/wiki/reference/raccolta-strumenti.md#modelli-factory-seeder-analisi-c46c4fa77f) - Traduzioni utente
- [Cms Module](../../../../Cms/docs/wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-c46c4fa77f) - Contenuti multilingua
- [Notify Module](../../../../Notify/docs/wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-c46c4fa77f) - Notifiche multilingua

*Ultimo aggiornamento: Gennaio 2025*
*Analisi completa di 6 modelli, sistema traduzioni completo*


<a id="models-factory-seeder-analysis-54cbe33bc4"></a>

## Analisi Modelli, Factory e Seeder - Modulo Lang

Fonte `models-factory-seeder-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Analisi Modelli, Factory e Seeder - Modulo Lang"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Analisi Modelli, Factory e Seeder - Modulo Lang

## Riepilogo Modelli

### Modelli Presenti
1. **Post** - Post multilingua
2. **Translation** - Traduzioni
3. **TranslationFile** - File di traduzione

### Factory Presenti
- ✅ **PostFactory** - Presente
- ✅ **TranslationFactory** - Presente
- ✅ **TranslationFileFactory** - Presente

### Seeder Presenti
- ✅ **LangDatabaseSeeder** - Seeder principale del modulo

## Stato di Completezza

| Modello | Factory | Utilizzo Business Logic |
|---------|---------|------------------------|
| Post | ✅ | ✅ Alto |
| Translation | ✅ | ✅ Alto |
| TranslationFile | ✅ | ✅ Alto |

## Analisi Utilizzo
- **Tutti i modelli sono CRITICI** per il sistema multilingua
- **Translation/TranslationFile**: Gestione traduzioni dinamiche
- **Post**: Contenuti multilingua

## Stato Generale: ✅ COMPLETO

---
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: [DATE]*
*Ultimo aggiornamento: [DATE]*
*Ultimo aggiornamento: [DATE]*
*Ultimo aggiornamento: [DATE]*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*


<a id="models-factory-seeder-f1030d4238"></a>

## Analisi Modelli, Factory e Seeder - Modulo Lang

Fonte `models-factory-seeder.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Analisi Modelli, Factory e Seeder - Modulo Lang"
module: "Lang"
type: concept
tags: [google, translate]
created: 2026-07-14
updated: 2026-07-14
qmd: "google translate"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Analisi Modelli, Factory e Seeder - Modulo Lang

## Riepilogo Modelli

### Modelli Presenti
1. **Post** - Post multilingua
2. **Translation** - Traduzioni
3. **TranslationFile** - File di traduzione

### Factory Presenti
- ✅ **PostFactory** - Presente
- ✅ **TranslationFactory** - Presente
- ✅ **TranslationFileFactory** - Presente

### Seeder Presenti
- ✅ **LangDatabaseSeeder** - Seeder principale del modulo

## Stato di Completezza

| Modello | Factory | Utilizzo Business Logic |
|---------|---------|------------------------|
| Post | ✅ | ✅ Alto |
| Translation | ✅ | ✅ Alto |
| TranslationFile | ✅ | ✅ Alto |

## Analisi Utilizzo
- **Tutti i modelli sono CRITICI** per il sistema multilingua
- **Translation/TranslationFile**: Gestione traduzioni dinamiche
- **Post**: Contenuti multilingua

## Stato Generale: ✅ COMPLETO

---


<a id="navigation-pattern-corrections-86ba49d92a"></a>

## Correzioni Pattern '.navigation' - Gennaio 2025

Fonte `navigation-pattern-corrections.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Correzioni Pattern '.navigation' - Gennaio 2025"
module: "Lang"
type: pattern
tags: [guida, migrazione, step, by]
created: 2026-07-14
updated: 2026-07-14
qmd: "guida migrazione step by step"
related:
  - "./italian-text-refined-audit-report.md"
status: superseded
superseded_by: correzioni-navigation-pattern.md
~~~

</details>

# Correzioni Pattern ".navigation" - Gennaio 2025

## Data Intervento
**2025-01-22** - Sistemazione traduzioni secondo regole DRY + KISS
**2025-01-22** - Sistemazione traduzioni secondo regole DRY + KISS
**[DATE]** - Sistemazione traduzioni secondo regole DRY + KISS

## Problema Identificato

I file di traduzione contenevano valori con pattern `.navigation` invece di traduzioni localizzate appropriate:

```php
// ❌ ERRATO
'navigation' => [
    'label' => 'criteri esclusione.navigation',
    'group' => 'criteri esclusione.navigation',
    'icon' => 'criteri esclusione.navigation',
],
```

**Problemi causati**:
- Valori non tradotti visibili nell'interfaccia
- Chiavi circolari che causano loop di traduzione
- Mancanza di localizzazione appropriata
- Icone non valide

## File Corretti

### 1. `Modules/Ptv/lang/it/criteri_esclusione.php`

**Prima**:
```php
'navigation' => [
    'sort' => 96,
    'icon' => 'criteri esclusione.navigation',
    'group' => 'criteri esclusione.navigation',
    'label' => 'criteri esclusione.navigation',
],
```

**Dopo**:
```php
'navigation' => [
    'name' => 'Criterio di Esclusione',
    'plural' => 'Criteri di Esclusione',
    'sort' => 96,
    'icon' => 'heroicon-o-x-circle',
    'group' => 'Configurazione',
    'label' => 'Criteri di Esclusione',
],
```

### 2. `Modules/Performance/lang/it/organizzativa.php`

**Prima**:
```php
'navigation' => [
    'label' => 'organizzativa.navigation',
    'sort' => 80,
    'icon' => 'organizzativa.navigation',
    'group' => 'organizzativa.navigation',
],
```

**Dopo**:
```php
'navigation' => [
    'name' => 'Organizzativa',
    'plural' => 'Organizzative',
    'label' => 'Organizzative',
    'sort' => 80,
    'icon' => 'heroicon-o-chart-bar',
    'group' => 'Performance',
],
```

### 3. `Modules/Pdnd/lang/it/pdnd.php`

**Prima**:
```php
'navigation' => [
    'group' => 'pdnd.navigation',
],
```

**Dopo**:
```php
'navigation' => [
    'name' => 'PDND',
    'plural' => 'PDND',
    'label' => 'PDND',
    'group' => 'Servizi Esterni',
    'icon' => 'heroicon-o-globe-alt',
    'sort' => 50,
],
```

### 4. `Modules/Ptv/lang/it/message.php`

**Prima**:
```php
'navigation' => [
    'name' => 'message',
    'plural' => 'messages',
    'group' => [
        'name' => 'Admin',
    ],
    'sort' => 80,
    'icon' => 'message.navigation',
    'label' => 'message.navigation',
],
```

**Dopo**:
```php
'navigation' => [
    'name' => 'Messaggio',
    'plural' => 'Messaggi',
    'group' => [
        'name' => 'Admin',
        'description' => 'Amministrazione e configurazione',
    ],
    'sort' => 80,
    'icon' => 'heroicon-o-chat-bubble-left-right',
    'label' => 'Messaggi',
],
```

### 5. `Modules/Ptv/lang/it/option.php`

**Prima**:
```php
'navigation' => [
    'label' => 'option.navigation',
    'group' => 'option.navigation',
    'icon' => 'option.navigation',
    'sort' => 96,
],
```

**Dopo**:
```php
'navigation' => [
    'name' => 'Opzione',
    'plural' => 'Opzioni',
    'label' => 'Opzioni',
    'group' => 'Configurazione',
    'icon' => 'heroicon-o-cog-6-tooth',
    'sort' => 96,
],
```

### 6. `Modules/Incentivi/lang/it/department.php`

**Prima**:
```php
'navigation' => [
    'label' => 'Settori',
    'sort' => 16,
    'icon' => 'department.navigation',
    'group' => 'Tabelle di supporto',
],
```

**Dopo**:
```php
'navigation' => [
    'name' => 'Settore',
    'plural' => 'Settori',
    'label' => 'Settori',
    'sort' => 16,
    'icon' => 'heroicon-o-building-office-2',
    'group' => 'Tabelle di supporto',
],
```

## Regole Applicate

### DRY (Don't Repeat Yourself)
- Eliminata duplicazione di chiavi non tradotte
- Raggruppamento logico coerente
- Icone standard Heroicons per consistenza

### KISS (Keep It Simple, Stupid)
- Traduzioni dirette e chiare
- Nomi descrittivi e intuitivi
- Struttura semplice e leggibile

## Struttura Navigation Completa

Ogni sezione `navigation` deve includere:

```php
'navigation' => [
    'name' => 'Nome Singolare',        // Obbligatorio
    'plural' => 'Nome Plurale',        // Obbligatorio
    'label' => 'Etichetta Menu',       // Obbligatorio
    'group' => 'Gruppo Menu',          // Obbligatorio
    'icon' => 'heroicon-o-icon-name',  // Raccomandato
    'sort' => 50,                      // Opzionale
],
```

## Icone Heroicons Utilizzate

- `heroicon-o-x-circle` - Criteri di esclusione
- `heroicon-o-chart-bar` - Organizzative/Performance
- `heroicon-o-globe-alt` - Servizi esterni (PDND)
- `heroicon-o-chat-bubble-left-right` - Messaggi
- `heroicon-o-cog-6-tooth` - Configurazione/Opzioni
- `heroicon-o-building-office-2` - Settori/Departmenti

## Gruppi Navigation Standardizzati

- **Configurazione** - Impostazioni e opzioni di sistema
- **Performance** - Gestione performance e valutazioni
- **Servizi Esterni** - Integrazioni e servizi esterni
- **Admin** - Amministrazione e configurazione avanzata
- **Tabelle di supporto** - Tabelle di riferimento

## Benefici Ottenuti

1. **Localizzazione Corretta**: Traduzioni in italiano appropriate
2. **Coerenza UI**: Raggruppamento logico coerente
3. **Manutenibilità**: Eliminazione di chiavi hardcoded
4. **Standard Compliance**: Rispetto delle regole di traduzione Laraxot
5. **Icone Valide**: Utilizzo di icone Heroicons standard

## Validazione

- ✅ Nessuna chiave hardcoded con ".navigation"
- ✅ Traduzioni appropriate e localizzate
- ✅ Icone standard Heroicons
- ✅ Raggruppamento logico coerente
- ✅ Struttura completa con name, plural, label, group, icon, sort

## Collegamenti

- [Errori Comuni Traduzione](raccolta-diagnostica.md#errori-comuni-traduzione-f3f7cb0fea)
- [Traduzioni Navigation Audit](raccolta-funzionalita-parte-d.md#traduzioni-navigation-2025-7a540a310b)
- [Best Practices Traduzioni](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#translation-standards-dce886a952)
- [NavigationLabelTrait Explained](../../Xot/docs/filament/navigation-label-trait-explained.md)
- [Best Practices Traduzioni](../../xot/docs/translation-standards.md)
- [NavigationLabelTrait Explained](../../xot/docs/filament/navigation-label-trait-explained.md)
- [Best Practices Traduzioni](../../xot/docs/translation-standards.md)
- [NavigationLabelTrait Explained](../../xot/docs/filament/navigation-label-trait-explained.md)

## Note Tecniche

- Mantenuta la struttura espansa esistente
- Preservata la sintassi array breve `[]`
- Rispettato il `declare(strict_types=1);`
- Icone scelte per semantica appropriata
- Gruppi organizzati per dominio logico

*Intervento completato il: 2025-01-22*
*Intervento completato il: [DATE]*
*Conforme alle regole DRY + KISS*
*Intervento completato il: [DATE]*
*Conforme alle regole DRY + KISS*
*Intervento completato il: [DATE]*
*Conforme alle regole DRY + KISS*
*Intervento completato il: [DATE]*
*Conforme alle regole DRY + KISS*
*Intervento completato il: 2025-01-22*
*Intervento completato il: [DATE]*
*Conforme alle regole DRY + KISS*


<a id="nestedset-migration-best-practices-fa92d045a3"></a>

## NestedSet Migration Best Practices - Lang Module

Fonte `nestedset-migration-best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "NestedSet Migration Best Practices - Lang Module"
module: "Lang"
type: concept
tags: [google, translate]
created: 2026-07-14
updated: 2026-07-14
qmd: "google translate"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# NestedSet Migration Best Practices - Lang Module

## Overview

Questo documento descrive le best practices per implementare migrazioni con strutture ad albero (nested sets) nel modulo Lang utilizzando il pacchetto `kalnoy/laravel-nestedset`.

## Pattern per Categorie Linguistiche

```php
<?php

use Illuminate\Database\Schema\Blueprint;
use Kalnoy\Nestedset\NestedSet;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Lang\Models\LanguageCategory::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi categoria linguistica
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia categorie
            NestedSet::columns($table);

            // Dettagli linguistici
            $table->string('iso_639_1', 2)->nullable(); // es. 'en'
            $table->string('iso_639_2', 3)->nullable(); // es. 'eng'
            $table->string('locale', 10)->nullable(); // es. 'en_US'

            // Metadati
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);

            $table->timestamps();
        });
    }
};
```

## Pattern per Gruppi di Traduzioni

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Lang\Models\TranslationGroup::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi gruppo traduzioni
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia gruppi
            NestedSet::columns($table);

            // Configurazioni
            $table->string('module')->nullable(); // Nome modulo associato
            $table->string('context')->nullable(); // Contesto specifico

            // Metadati
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Pattern per Struttura File di Traduzione

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Lang\Models\TranslationFile::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi file traduzione
            $table->string('name');
            $table->string('path');
            $table->string('extension', 10)->default('php');

            // NestedSet per gerarchia file
            NestedSet::columns($table);

            // Dettagli file
            $table->string('module')->nullable();
            $table->string('language', 10);
            $table->integer('lines_count')->default(0);

            // Stato
            $table->boolean('is_loaded')->default(false);
            $table->timestamp('last_modified')->nullable();

            $table->timestamps();
        });
    }
};
```

## Pattern per Namespace di Traduzioni

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Lang\Models\TranslationNamespace::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi namespace
            $table->string('name');
            $table->string('prefix')->nullable();

            // NestedSet per gerarchia namespace
            NestedSet::columns($table);

            // Configurazioni
            $table->json('supported_languages')->nullable();
            $table->string('default_language')->default('en');

            // Metadati
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Pattern per Chiavi di Traduzione Gerarchiche

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Lang\Models\TranslationKey::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi chiave traduzione
            $table->string('key');
            $table->text('description')->nullable();

            // NestedSet per gerarchia chiavi
            NestedSet::columns($table);

            // Metadati chiave
            $table->string('group')->nullable();
            $table->string('module')->nullable();
            $table->json('parameters')->nullable(); // Parametri richiesti

            // Stato
            $table->boolean('is_active')->default(true);
            $table->boolean('is_translated')->default(false);

            $table->timestamps();

            // Indice unico
            $table->unique(['key', 'group', 'module']);
        });
    }
};
```

## Integrazione con Modelli Lang

```php
<?php

namespace Modules\Lang\Models;

use Illuminate\Database\Eloquent\Model;
use Kalnoy\Nestedset\NodeTrait;

class TranslationGroup extends Model
{
    use NodeTrait;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'module',
        'context',
        'metadata',
        'is_active',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_active' => 'boolean',
    ];

    // Relazioni
    public function translations()
    {
        return $this->hasMany(LanguageLine::class, 'group_id');
    }

    public function keys()
    {
        return $this->hasMany(TranslationKey::class, 'group_id');
    }

    // Scopes specifici Lang
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByModule($query, $module)
    {
        return $query->where('module', $module);
    }

    // Metodi helper
    public function getAllTranslationsCount(): int
    {
        return $this->descendants()->withCount('translations')->get()->sum('translations_count');
    }

    public function getFullKey(string $key): string
    {
        $path = $this->ancestors()->pluck('slug')->push($this->slug)->implode('.');
        return "{$path}.{$key}";
    }
}
```

## Best Practices Specifiche per Lang

### 1. Nomenclatura Coerente

- `LanguageCategory`: Categorie gerarchiche di lingue
- `TranslationGroup`: Gruppi di traduzioni organizzati
- `TranslationFile`: Struttura file di traduzione
- `TranslationNamespace`: Namespace gerarchici per traduzioni
- `TranslationKey`: Chiavi di traduzione gerarchiche

### 2. Gestione Cache Traduzioni

```php
// Cache gerarchica traduzioni
public function getTranslationCacheKey(): string
{
    $path = $this->ancestors()->pluck('slug')->push($this->slug)->implode('.');
    return "translations.{$path}";
}
```

### 3. Validazioni Linguistiche

```php
// Validazione codici ISO
public function setIso6391Attribute($value)
{
    if ($value && !preg_match('/^[a-z]{2}$/', $value)) {
        throw new \Exception('ISO 639-1 must be 2 lowercase letters');
    }
    $this->attributes['iso_639_1'] = $value;
}
```

### 4. Indici per Performance Lang

```php
// Indici ottimizzati per query Lang
$table->index(['parent_id', 'is_active']);
$table->index('code');
$table->index('slug');
$table->index(['module', 'language']);
$table->index('locale');
```

## Pattern per Traduzioni Localizzate con AddressItemEnum

Integrazione con AddressItemEnum per traduzioni geografiche:

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Lang\Models\LocalizedTranslation::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi traduzione
            $table->string('key');
            $table->text('value');
            $table->string('language', 10);

            // Campi geografici usando AddressItemEnum::columns()
            \Modules\Geo\Enums\AddressItemEnum::columns($table, withLegacy: true);

            // Contesto
            $table->string('group')->nullable();
            $table->string('module')->nullable();

            // Metadati
            $table->json('metadata')->nullable();

            // Indici unici
            $table->unique(['key', 'language', 'country', 'administrative_area_level_2']);

            $table->timestamps();
        });
    }
};
```

## Pattern per Struttura Multi-Lingua

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Lang\Models\MultilingualStructure::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi struttura
            $table->string('entity_type'); // Model type
            $table->unsignedBigInteger('entity_id');

            // NestedSet per gerarchia traduzioni entità
            NestedSet::columns($table);

            // Dati traduzione
            $table->string('language', 10);
            $table->json('translated_fields');

            // Stato
            $table->boolean('is_complete')->default(false);
            $table->timestamp('last_sync')->nullable();

            $table->timestamps();

            // Indici
            $table->index(['entity_type', 'entity_id']);
            $table->index('language');
        });
    }
};
```

## Pattern per Gerarchia File di Linguaggio

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Lang\Models\LanguageFile::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi file linguaggio
            $table->string('name');
            $table->string('path');
            $table->string('language', 10);

            // NestedSet per gerarchia file
            NestedSet::columns($table);

            // Dettagli file
            $table->string('module')->nullable();
            $table->string('type')->default('php'); // php, json, yaml

            // Statistiche
            $table->integer('keys_count')->default(0);
            $table->integer('translated_count')->default(0);
            $table->integer('percentage')->default(0);

            // Stato
            $table->boolean('is_published')->default(false);
            $table->timestamp('last_import')->nullable();

            $table->timestamps();
        });
    }
};
```

## Riferimenti

- [Documentazione principale](/docs/migration/nestedset-best-practices.md)
- [Lang Module Architecture](/docs/architecture/lang-module.md)
- [Laravel Localization](https://laravel.com/docs/localization)
- [AddressItemEnum Integration](/docs/address-item-enum-integration.md)


<a id="on-demand-pattern-1df90351a0"></a>

## On-Demand Pattern: Module Lang

Fonte `on-demand-pattern.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "on demand pattern"
issues: []
discussions: []
title: "On-Demand Pattern: Module Lang"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [on-demand, pattern, wiki, qmd]
related:
  - ../../docs/wiki/rules/on-demand-pattern.md
  - ../../docs/wiki/concepts/llm-wiki-operational-discipline.md
  - ../../../../docs/wiki/rules/on-demand-pattern.md
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
~~~

</details>

# On-Demand Pattern: Module **Lang**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../docs/wiki/rules/on-demand-pattern.md)
**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../../../docs/wiki/rules/on-demand-pattern.md)

## Principio

Questo module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki**: ../../docs/wiki/
- ✅ **Caricati on-demand**: via trigger map o `qmd search`
- ❌ **NON pre-caricati**: mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione**: wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo**: Carico solo le regole pertinenti al task corrente
2. **Token efficient**: Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile**: Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile**: Una sola fonte di verità (wiki)

## Come Funziona

### Step-by-Step

\`\`\`bash
# 1. Identifico il trigger nel task
# 2. Consulto la trigger map globale
Read ../../docs/wiki/rules/00-TRIGGER_MAP.md

# 3. Carico on-demand la risorsa
Read docs/wiki/rules/<file>.md
# OPPURE
qmd search "<topic>"

# 4. Applico la regola/skill/command/memory
\`\`\`

### Local vs Global

- **Locali** → Usa `docs/wiki/<type>/<file>.md` (module-specific)
- **Globali** → Usa `../../docs/wiki/<type>/<file>.md` (project-wide)

## Struttura di Questo Module

\`\`\`
./laravel/Modules/Lang/docs/
└── wiki/                    # Knowledge base locale
    ├── rules/INDEX.md      # Indice rules modulo-specifiche
    ├── skills/INDEX.md     # Indice skills modulo-specifiche
    ├── commands/INDEX.md   # Indici commands
    └── memories/INDEX.md   # Indice memories
\`\`\`

## Quick Reference

| Bisogno | Azione |
|---------|--------|
| Trigger map globale | `Read ../../docs/wiki/rules/00-TRIGGER_MAP.md` |
| Pattern on-demand | `Read ../../docs/wiki/rules/on-demand-pattern.md` |
| Ricerca locale | `qmd search "topic" -c lang` |
| Wiki locale | `Read ./laravel/Modules/Lang/docs/wiki/index.md` |

## Regole Critiche per Module

1. **Nessun bootstrap pesante**: Non elencare rules in AGENTS.md o CLAUDE.md
2. **Carica only what you need**: Ogni task carica max 3-5 file
3. **Mantieni la wiki aggiornata**: Dopo ogni task, aggiorna ./laravel/Modules/Lang/docs/wiki/log.md
4. **Rispetta la trigger map**: Se esiste, usala; altrimenti usa qmd search

## Riferimenti

- [Global On-Demand Pattern](../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Global On-Demand Pattern](../../../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](../index.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*


<a id="queueable-actions-c2ff2aa791"></a>

## Queueable Actions: Lang Module

Fonte `queueable-actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "queueable actions"
issues: []
discussions: []
title: "Queueable Actions: Lang Module"
type: concept
created: 2026-07-12
updated: 2026-07-12
confidence: high
tags: [queueable-action, spatie, architecture, laraxot, lang]
related:
  - Modules/Xot/docs/queueable-actions.md
status: draft
~~~

</details>

# Queueable Actions: Lang Module Doctrine

> The full doctrine lives in `Modules/Xot/docs/queueable-actions.md`.
> This module follows the same rules.

## Rules

1. Every class under `app/Actions/` is a [Spatie Laravel Queueable Action](https://github.com/spatie/laravel-queueable-action).
2. The only public entry point is `execute()`.
3. No repository pattern: no `*Repository` classes, no repository injection.
4. No inline `new ...Action` or `new ...Repository` in constructor default parameters.
5. Retire files by renaming with `.old` suffix; do not `rm` and do not create `archive/` directories.
6. YAGNI: reuse existing code, prefer stdlib/native Laravel, keep it minimal.

## Example

```php
<?php

declare(strict_types=1);

namespace Modules\Lang\Actions;

use Spatie\QueueableAction\QueueableAction;

class DoSomethingAction
{
    use QueueableAction;

    public function execute(): void
    {
        // business logic
    }
}
```

## Calling Convention

```php
app(DoSomethingAction::class)->execute();
```

## Verification

After every change:

```bash
cd laravel
php -d memory_limit=2048M vendor/bin/phpstan analyse Modules/Lang --no-progress
vendor/bin/pint Modules/Lang/app/Actions
```


<a id="autolabel-flow-complete-8664b76570"></a>

## AutoLabel Flow - Analisi Completa del Flusso

Fonte `wiki/architecture/autolabel-flow-complete.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "AutoLabel Flow - Analisi Completa del Flusso"
module: "Lang"
type: concept
tags: [test, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "test 1"
related:
  - "./italian-text-refined-audit-report.md"
  - "../../italian-text-refined-audit-report.md"
status: superseded
superseded_by: ../../architecture/autolabel-flow-complete.md
~~~

</details>

# AutoLabel Flow - Analisi Completa del Flusso

**Data**: 2026-01-09
**Data**: 2026-01-09
**Tipo**: Documentazione Tecnica Approfondita
**Audience**: Sviluppatori che devono comprendere il meccanismo interno

---

## 📋 Indice

1. [Overview](#overview)
2. [Flusso Step-by-Step](#flusso-step-by-step)
3. [Componenti Coinvolti](#componenti-coinvolti)
4. [Esempio Pratico Completo](#esempio-pratico-completo)
5. [Edge Cases e Fallback](#edge-cases-e-fallback)
6. [Performance e Caching](#performance-e-caching)

---

## Overview

Il sistema AutoLabel intercetta OGNI componente Filament creato e:
1. Estrae il backtrace per identificare la classe che lo ha creato
2. Genera una chiave di traduzione strutturata
3. Cerca la traduzione nei file del modulo
4. Se mancante, la crea automaticamente
5. Applica la traduzione al componente

**Tutto questo avviene AUTOMATICAMENTE, senza intervento dello sviluppatore.**

---

## Flusso Step-by-Step

### Step 1: Registrazione Interceptor

**File**: `LangServiceProvider.php` (boot method)

```php
public function boot(): void
{
    parent::boot();

    // Registra interceptor per Field
    Field::configureUsing(function (Field $component) {
        // label
        $component = app(AutoLabelAction::class)->execute($component);

        // validation messages (required, email, ecc.)
        $component = $this->setValidMessages($component);

        // placeholder
        $component = app(AutoLabelAction::class)->execute($component, 'placeholder');

        // helperText
        $component = app(AutoLabelAction::class)->execute($component, 'helperText');

        // description
        return app(AutoLabelAction::class)->execute($component, 'description');
    });

    // Registra interceptor per Section
    Section::configureUsing(function (Section $component) {
        $component = app(AutoLabelAction::class)->execute($component);
        return app(AutoLabelAction::class)->execute($component, 'heading');
    });

    // Registra interceptor per Column
    Column::configureUsing(function (Column $component) {
        $component = app(AutoLabelAction::class)->execute($component);
        return $component->wrapHeader()->verticallyAlignStart()->grow();
    });

    // Registra interceptor per Action
    Action::configureUsing(function (Action $component) {
        $component = app(AutoLabelAction::class)->execute($component);
        $component = app(AutoLabelAction::class)->execute($component, 'icon');
        return app(AutoLabelAction::class)->execute($component, 'tooltip');
    });
}
```

**Quando avviene**: All'avvio dell'applicazione, nel boot del ServiceProvider.

**Cosa fa**: Registra delle callback che Filament chiamerà per OGNI componente creato.

---

### Step 2: Intercettazione Componente

**Quando**: Ogni volta che viene creato un `TextInput::make('name')` o altro componente.

**File**: `AutoLabelAction.php` (execute method)

```php
public function execute(
    Field|BaseFilter|Column|Step|Action|Section $component,
    string $type = 'label'
): Field|BaseFilter|Column|Step|Action|Section
{
    // Il componente appena creato viene passato qui
    // $type indica quale attributo stiamo gestendo: label, placeholder, helperText, ecc.

    // Continua al passo successivo...
}
```

---

### Step 3: Estrazione Backtrace

**File**: `AutoLabelAction.php` (riga 31-60)

```php
// Ottiene il backtrace completo
$backtrace = debug_backtrace(DEBUG_BACKTRACE_PROVIDE_OBJECT, 10);

// Filtra per trovare la prima classe in Modules\ che ha creato il componente
$backtrace_slice = array_slice($backtrace, 3, 7);

$class = Arr::first($backtrace_slice, function ($item) use ($component) {
    if (! isset($item['object'])) {
        return false;
    }

    // Cerca classe che inizia con 'Modules\'
    if (Str::startsWith($item['object']::class, 'Modules\\')) {
        // Ma non il component stesso
        if (get_class($component) !== get_class($item['object'])) {
            return true;
        }
    }

    return false;
});
```

**Risultato esempio**:
```php
$class = [
    'object' => PageResource instance,
    'class' => 'Modules\Cms\Filament\Resources\PageResource',
    'function' => 'getFormSchema',
    ...
];
```

---

### Step 4: Generazione Namespace

**File**: `AutoLabelAction.php` (riga 62-68)

```php
if (is_array($class)) {
    $object_class = $class['object']::class;
    $trans_key = app(GetTransKeyAction::class)->execute($object_class);
} else {
    // Fallback se non trova classe
    $trans_key = 'lang::txt';
}
```

**File**: `GetTransKeyAction.php`

```php
public function execute(string $class = ''): string
{
    // Input: 'Modules\Cms\Filament\Resources\PageResource'

    $arr = explode('\\', $class);
    // ['Modules', 'Cms', 'Filament', 'Resources', 'PageResource']

    $module = $arr[1];  // 'Cms'
    $module_low = mb_strtolower($module);  // 'cms'

    $type = Str::singular($arr[count($arr) - 2]);  // 'Resource'
    $class_name = $arr[count($arr) - 1];  // 'PageResource'

    // Rimuove suffisso 'Resource'
    if (Str::endsWith($class_name, $type)) {
        $class_name = Str::beforeLast($class_name, $type);  // 'Page'
    }

    $class_snake = Str::of($class_name)->snake()->toString();  // 'page'

    return $module_low.'::'.$class_snake;  // 'cms::page'
}
```

**Risultato**: `'cms::page'`

---

### Step 5: Determinazione Tipo Componente

**File**: `AutoLabelAction.php` (riga 70-100)

```php
// Estrae il valore del componente (es: 'title' per TextInput::make('title'))
$val = null;

if ($component instanceof Step) {
    $val = $component->getId();  // Per wizard steps
    $label_tkey = $trans_key.'.steps.'.$val.'';
}

if ($label_tkey === null && $component instanceof Section) {
    // Section può avere heading
    $label_tkey = $trans_key.'.sections.'.$val.'';
}

if ($label_tkey === null && method_exists($component, 'getName')) {
    $val = $component->getName();  // 'title'

    // ← QUI È CRITICO: hardcoded '.fields.'
    $label_tkey = $trans_key.'.fields.'.$val.'';
    // Risultato: 'cms::page.fields.title'
}

if ($component instanceof Action) {
    $val = $component->getName();
    $label_tkey = $trans_key.'.actions.'.$val.'';
}
```

**Risultato esempio**: `'cms::page.fields.title'`

---

### Step 6: Aggiunta Attributo

**File**: `AutoLabelAction.php` (riga 133)

```php
// Aggiunge il tipo di attributo alla chiave
$label_key = $label_tkey.'.'.Str::snake($type);

// $type può essere: 'label', 'placeholder', 'helperText', 'description', 'tooltip'
// Str::snake('helperText') → 'helper_text'
```

**Risultato finale**:
```php
// Per label:
'cms::page.fields.title.label'

// Per placeholder:
'cms::page.fields.title.placeholder'

// Per helperText:
'cms::page.fields.title.helper_text'
```

---

### Step 7: Caricamento Traduzione

**File**: `AutoLabelAction.php` (riga 135-150)

```php
// Usa la funzione trans() di Laravel
$label = trans($label_key);

// Se la traduzione non esiste, trans() ritorna la chiave stessa
if (is_string($label) && $label_key === $label) {
    // Traduzione mancante → Salvala automaticamente
    app(SaveTransAction::class)->execute($label_key, $val);

    // Riprova a caricarla
    $label = trans($label_key);
}
```

**File**: `SaveTransAction.php` (per traduzioni mancanti)

```php
public function execute(string $key, int|string|array|Htmlable|null $data): void
{
    // Input: 'cms::page.fields.title.label', 'title'

    // 1. Determina il file da modificare
    $filename = app(GetTransPathAction::class)->execute($key);
    // Risultato: 'Modules/Cms/lang/it/fields.php'

    // 2. Carica il contenuto attuale
    if (! File::exists($filename)) {
        // Crea il file se non esiste
        app(SaveArrayAction::class)->execute([], $filename);
    }

    $cont = File::getRequire($filename);
    // Ottiene l'array da fields.php

    // 3. Estrae il path della chiave (rimuove namespace e nome file)
    $piece = implode('.', array_slice(explode('.', $key), 1));
    // 'cms::page.fields.title.label' → 'page.fields.title.label'
    // Ma poi rimuove 'fields' (nome file) → 'title.label'

    // 4. Imposta il valore nell'array
    Arr::set($cont, $piece, $data);
    // $cont['title']['label'] = 'title';

    // 5. Salva il file
    app(SaveArrayAction::class)->execute($cont, $filename);
}
```

**Risultato**: Se mancante, aggiunge in `fields.php`:
```php
'title' => [
    'label' => 'title',  // Valore fallback
],
```

---

### Step 8: Applicazione al Componente

**File**: `AutoLabelAction.php` (riga 152-160)

```php
// Applica la traduzione al componente
if (strip_tags($label) !== $label && in_array($type, ['helperText'])) {
    // Se contiene HTML (es: helperText con tag), usa HtmlString
    $component->{$type}(new HtmlString($label));
} else {
    // Altrimenti applica come stringa normale
    $component->{$type}($label);
}

return $component;
```

**Risultato**: Il componente ora ha il suo attributo impostato:
```php
// Prima:
TextInput::make('title')

// Dopo AutoLabelAction:
TextInput::make('title')->label('Titolo')->placeholder('Inserisci il titolo')
```

---

## Componenti Coinvolti

### 1. LangServiceProvider

**Ruolo**: Registra gli interceptor per ogni tipo di componente Filament

**File**: `Modules/Lang/app/Providers/LangServiceProvider.php`

**Metodi chiave**:
- `boot()`: Registrazione interceptor
- `registerFilamentLabel()`: Setup callback configureUsing
- `translatableComponents()`: Componenti custom aggiuntivi

---

### 2. AutoLabelAction

**Ruolo**: Core del sistema - gestisce l'intero flusso di auto-label

**File**: `Modules/Lang/app/Actions/Filament/AutoLabelAction.php`

**Metodi chiave**:
- `execute()`: Flusso principale
- Estrae backtrace
- Genera chiave traduzione
- Carica o crea traduzione
- Applica al componente

---

### 3. GetTransKeyAction

**Ruolo**: Genera il namespace della traduzione dal backtrace

**File**: `Modules/Xot/app/Actions/GetTransKeyAction.php`

**Input**: `'Modules\Cms\Filament\Resources\PageResource'`
**Output**: `'cms::page'`

**Logica**:
1. Estrae il nome del modulo (arr[1])
2. Estrae il nome della classe (ultimo elemento)
3. Rimuove il suffisso 'Resource', 'Widget', ecc.
4. Converte in snake_case
5. Combina: `{module}::{class}`

---

### 4. GetTransPathAction

**Ruolo**: Localizza il file di traduzione da modificare

**File**: `Modules/Lang/app/Actions/GetTransPathAction.php`

**Input**: `'cms::page.fields.title.label'`
**Output**: `'Modules/Cms/lang/it/fields.php'`

**Logica**:
1. Estrae namespace (`cms`)
2. Estrae nome file (primo elemento dopo `::` → `fields`)
3. Costruisce path: `Modules/{Module}/lang/{locale}/{file}.php`

---

### 5. SaveTransAction

**Ruolo**: Salva traduzioni mancanti automaticamente

**File**: `Modules/Lang/app/Actions/SaveTransAction.php`

**Input**:
- Chiave: `'cms::page.fields.title.label'`
- Valore: `'title'` (fallback)

**Output**: Aggiorna `fields.php` con la nuova chiave

**Logica**:
1. Localizza il file con GetTransPathAction
2. Carica contenuto attuale
3. Aggiunge chiave nidificata con Arr::set()
4. Salva il file aggiornato

---

### 6. TranslatorService

**Ruolo**: Traccia chiavi mancanti nel database

**File**: `Modules/Lang/app/Services/TranslatorService.php`

**Estende**: `Illuminate\Translation\Translator`

**Override**: `get()` method

**Logica**:
1. Chiama parent::get()
2. Se traduzione mancante (ritorna la chiave)
3. Crea record nel database Translation
4. Riprova con fallback

**Beneficio**: Visibilità completa sulle traduzioni mancanti tramite admin panel

---

## Esempio Pratico Completo

### Scenario: Creare PageResource nel modulo Cms

#### Step 1: Developer Scrive il Resource

```php
<?php
// File: Modules/Cms/app/Filament/Resources/PageResource.php

namespace Modules\Cms\Filament\Resources;

use Modules\Xot\Filament\Resources\XotBaseResource;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class PageResource extends XotBaseResource
{
    protected static ?string $model = Page::class;

    public function getFormSchema(): array
    {
        return [
            TextInput::make('title')->required(),
            TextInput::make('slug')->required(),
            Textarea::make('content'),
        ];
    }
}
```

**Nota**: Nessuna label definita!

---

#### Step 2: Filament Crea il Form

Quando l'utente visita la pagina, Filament esegue:
```php
$schema = PageResource::getFormSchema();
```

Questo crea 3 componenti:
1. `TextInput::make('title')`
2. `TextInput::make('slug')`
3. `Textarea::make('content')`

---

#### Step 3: AutoLabelAction Intercetta

Per ogni componente, Filament chiama:
```php
Field::configureUsing(function (Field $component) {
    return app(AutoLabelAction::class)->execute($component);
});
```

---

#### Step 4: Primo Campo 'title'

**AutoLabelAction riceve**: `TextInput` con name='title'

**Estrae backtrace**: Trova `PageResource`

**Genera namespace**: `'cms::page'` (da `GetTransKeyAction`)

**Determina tipo**: È un Field → usa `.fields.`

**Costruisce chiave**: `'cms::page.fields.title.label'`

**Cerca traduzione**: `trans('cms::page.fields.title.label')`

**Risultato iniziale**: Traduzione non esiste (ritorna la chiave)

**SaveTransAction**: Crea automaticamente in `Modules/Cms/lang/it/fields.php`:
```php
'title' => [
    'label' => 'title',  // Fallback
],
```

**Applica al componente**: `->label('title')`

---

#### Step 5: Developer Migliora la Traduzione

Developer apre `Modules/Cms/lang/it/fields.php` e migliora:
```php
<?php
declare(strict_types=1);

return [
    'title' => [
        'label' => 'Titolo',
        'placeholder' => 'Inserisci il titolo della pagina',
        'help' => 'Il titolo apparirà nell\'elenco',
    ],
    'slug' => [
        'label' => 'Slug',
        'placeholder' => 'slug-url-friendly',
        'help' => 'URL univoco per la pagina',
    ],
    'content' => [
        'label' => 'Contenuto',
        'placeholder' => 'Scrivi qui il contenuto...',
        'help' => 'Supporta Markdown',
    ],
];
```

---

#### Step 6: Refresh Pagina

Filament riesegue AutoLabelAction:

**Per 'title'**:
- Cerca: `trans('cms::page.fields.title.label')`
- Trova: `'Titolo'` ✅
- Applica: `->label('Titolo')`

**Per 'title' placeholder**:
- Cerca: `trans('cms::page.fields.title.placeholder')`
- Trova: `'Inserisci il titolo della pagina'` ✅
- Applica: `->placeholder('Inserisci il titolo della pagina')`

**Risultato finale**: Form completamente tradotto senza toccare il Resource!

---

## Edge Cases e Fallback

### Case 1: File fields.php Mancante

**Scenario**: Modulo nuovo, nessun file traduzione

**Comportamento**:
1. `GetTransPathAction` ritorna path: `Modules/NewModule/lang/it/fields.php`
2. `SaveTransAction` verifica con `File::exists()` → false
3. `SaveTransAction` crea il file vuoto
4. Aggiunge la prima chiave
5. Salva il file

**Risultato**: File creato automaticamente!

---

### Case 2: Struttura Nidificata Profonda

**Scenario**: Field nidificato come `author.email`

**Comportamento**:
```php
TextInput::make('author.email')

// AutoLabelAction genera:
'cms::page.fields.author.email.label'

// In fields.php cerca:
$translations['author']['email']['label']

// Se manca, SaveTransAction usa Arr::set():
Arr::set($cont, 'author.email.label', 'author.email');

// Risultato in fields.php:
'author' => [
    'email' => [
        'label' => 'author.email',
    ],
],
```

---

### Case 3: Componente Senza getName()

**Scenario**: Componente custom che non ha il metodo `getName()`

**Comportamento**:
```php
if ($label_tkey === null && method_exists($component, 'getName')) {
    // Salta questo blocco
}

// Fallback: usa 'lang::txt'
$trans_key = 'lang::txt';
```

**Risultato**: Cerca traduzione in modulo Lang generico

---

### Case 4: HTML in Traduzione

**Scenario**: helperText con tag HTML

```php
'content' => [
    'help' => 'Supporta <strong>Markdown</strong>',
],
```

**Comportamento**:
```php
$label = 'Supporta <strong>Markdown</strong>';

if (strip_tags($label) !== $label && in_array($type, ['helperText'])) {
    // Contiene HTML → Usa HtmlString per renderizzare
    $component->helperText(new HtmlString($label));
}
```

**Risultato**: HTML renderizzato correttamente

---

### Case 5: Traduzione Non Stringa

**Scenario**: Valore traduzione è array invece di stringa

```php
'title' => [
    'label' => ['it' => 'Titolo', 'en' => 'Title'],  // Array!
],
```

**Comportamento**:
```php
$label = trans('cms::page.fields.title.label');
// Risultato: ['it' => 'Titolo', 'en' => 'Title']

if (is_string($label) && $label_key === $label) {
    // Non è stringa → Salta
}

// Tenta di applicare array al componente
$component->label($label);
// Filament converte array in stringa → errore o fallback
```

**Soluzione**: Evitare array in traduzioni per label - usare solo stringhe

---

## Performance e Caching

### Caching Traduzioni

Laravel cached automaticamente le traduzioni:
```php
// config/cache.php
'stores' => [
    'translations' => [
        'driver' => 'file',
        'path' => storage_path('framework/cache/translations'),
    ],
],
```

**Lifetime**: Fino a `php artisan cache:clear`

---

### Optimizzazione Backtrace

Il backtrace può essere costoso:
```php
$backtrace = debug_backtrace(DEBUG_BACKTRACE_PROVIDE_OBJECT, 10);
//                           ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^   ^
//                           Fornisce oggetti, max 10 livelli
```

**Perché limitare a 10**: Bilancia tra trovare la classe giusta e performance

---

### Lazy Loading File Traduzione

Laravel carica file traduzione on-demand:
```php
$label = trans('cms::page.fields.title.label');
// Solo ora Laravel carica Modules/Cms/lang/it/fields.php
```

Non carica tutti i file all'avvio → Performance migliori

---

### SaveTransAction - Scrittura Minimale

Quando salva una nuova chiave:
```php
// Carica solo il file necessario
$cont = File::getRequire($filename);

// Modifica solo la chiave
Arr::set($cont, $piece, $data);

// Salva solo quel file
app(SaveArrayAction::class)->execute($cont, $filename);
```

Non tocca altri file → Performance ottimali

---

## Troubleshooting

### Issue 1: Label Non Appare

**Sintomi**: Campo form senza label

**Cause possibili**:
1. File `fields.php` mancante
2. Struttura nidificata errata
3. Cache traduzione vecchia
4. ServiceProvider non registrato

**Debug**:
```php
// 1. Verifica file esiste
ls Modules/{Module}/lang/it/fields.php

// 2. Verifica struttura
cat Modules/{Module}/lang/it/fields.php

// 3. Pulisci cache
php artisan cache:clear

// 4. Verifica provider registrato
php artisan about
```

---

### Issue 2: Label Sbagliata

**Sintomi**: Label mostra valore errato o chiave

**Cause possibili**:
1. Chiave nidificata errata in fields.php
2. Namespace sbagliato (modulo errato)
3. Cache vecchia

**Debug**:
```php
// 1. Traccia chiave generata
dd(trans('cms::page.fields.title.label'));

// 2. Controlla namespace
// In AutoLabelAction, aggiungi:
dd($trans_key);  // Dovrebbe essere 'cms::page'

// 3. Pulisci cache
php artisan cache:clear
php artisan config:clear
```

---

### Issue 3: Traduzioni Non Salvate

**Sintomi**: SaveTransAction non crea/aggiorna fields.php

**Cause possibili**:
1. Permessi file/directory
2. Directory `lang/` mancante
3. SaveArrayAction failure

**Debug**:
```bash
# 1. Verifica permessi
ls -la Modules/{Module}/lang/it/

# 2. Crea directory se manca
mkdir -p Modules/{Module}/lang/it/

# 3. Test manuale SaveTransAction
php artisan tinker
>>> app(\Modules\Lang\app\Actions\SaveTransAction::class)
    ->execute('cms::page.fields.test.label', 'Test');
```

---

## Conclusione

Il sistema AutoLabel è un **meccanismo sofisticato ma elegante** che:

1. ✅ **Elimina boilerplate** - Zero label hardcoded
2. ✅ **Auto-discovery** - Trova automaticamente il modulo
3. ✅ **Auto-creation** - Crea traduzioni mancanti
4. ✅ **Flessibile** - Supporta nesting, HTML, fallback
5. ✅ **Performante** - Caching, lazy loading, scrittura minimale
6. ✅ **Tracciabile** - Database tracking chiavi mancanti

**Il file `fields.php` è il cuore del sistema** - contiene la struttura gerarchica che AutoLabel cerca per ogni campo.

**Senza `fields.php`, il sistema fallisce completamente.**

---

**Versione**: 1.0
**Data**: 2026-01-09
**Data**: 2026-01-09
**Autore**: System Architect
**Ultima Revisione**: 2026-01-09


<a id="model-trait-inventory-907349f728"></a>

## Struttura dei metodi del modello Post

Fonte `wiki/architecture/model-trait-inventory.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Struttura dei metodi del modello Post"
type: architecture
module: Lang
status: active
created: 2026-11-05
updated: 2026-11-05
tags: [lang, eloquent, model, traits, architecture]
qmd: "Lang Post model mutators accessor gemelli relation trait PostMutators PostRelations"
related:
  - ../index.md
~~~

</details>

# Struttura dei metodi del modello Post

`Post` compone i metodi Eloquent locali tramite trait dedicati in
`app/Models/Traits/`. La classe mantiene nome, firma e comportamento dei metodi
pubblici; i chiamanti e l'accessor Eloquent continuano a usare gli stessi nomi.

| Trait | Metodi spostati |
|---|---|
| [PostMutators](../../../app/Models/Traits/PostMutators.php) | `setTitleAttribute`, `getTitleAttribute`/`getTitle`, `getGuidAttribute`/`getGuid`, `getTxtAttribute`/`getTxt` |
| [PostRelations](../../../app/Models/Traits/PostRelations.php) | `linkable` |

La coppia accessor/helper resta nello stesso file del trait, compresi il calcolo
del titolo e lo slug del guid. La persistenza lazy di titolo e guid rimane
nell'accessor.


<a id="structure-79b465e5df"></a>

## Modulo Lang

Fonte `wiki/architecture/structure.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Modulo Lang"
module: "Lang"
type: concept
tags: [test, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "test 1"
related:
  - "./italian-text-refined-audit-report.md"
  - "../../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Modulo Lang

Data: 2025-04-23 19:09:56

## Informazioni generali

- **Namespace principale**: Modules\\Lang
Modules\\Lang\\Database\\Factories
Modules\\Lang\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_lang_fila5
Marco Sottana
- **Dipendenze**: mcamara/laravel-localization ^2.2 spatie/laravel-sluggable * repositories type path url ../Xot type path url ../Tenant type path url ../UI autoload psr-4
- **Totale file PHP**: 103
- **Totale classi/interfacce**: 50

## Struttura delle directory

```

.git
.git/branches
.git/hooks
.git/info
.git/logs
.git/logs/refs
.git/logs/refs/heads
.git/logs/refs/remotes
.git/logs/refs/remotes/aurmich
.git/objects
.git/objects/00
.git/objects/01
.git/objects/02
.git/objects/03
.git/objects/04
.git/objects/06
.git/objects/08
.git/objects/0b
.git/objects/0c
.git/objects/0d
.git/objects/0e
.git/objects/0f
.git/objects/10
.git/objects/11
.git/objects/12
.git/objects/13
.git/objects/14
.git/objects/15
.git/objects/16
.git/objects/17
.git/objects/18
.git/objects/19
.git/objects/1a
.git/objects/1b
.git/objects/1c
.git/objects/1d
.git/objects/1e
.git/objects/1f
.git/objects/20
.git/objects/21
.git/objects/22
.git/objects/23
.git/objects/24
.git/objects/25
.git/objects/26
.git/objects/27
.git/objects/28
.git/objects/29
.git/objects/2a
.git/objects/2c
.git/objects/2d
.git/objects/2e
.git/objects/2f
.git/objects/31
.git/objects/32
.git/objects/33
.git/objects/34
.git/objects/35
.git/objects/36
.git/objects/37
.git/objects/38
.git/objects/39
.git/objects/3b
.git/objects/3c
.git/objects/3d
.git/objects/3f
.git/objects/40
.git/objects/41
.git/objects/42
.git/objects/43
.git/objects/44
.git/objects/45
.git/objects/46
.git/objects/47
.git/objects/48
.git/objects/49
.git/objects/4a
.git/objects/4b
.git/objects/4c
.git/objects/4d
.git/objects/4e
.git/objects/4f
.git/objects/50
.git/objects/51
.git/objects/53
.git/objects/56
.git/objects/59
.git/objects/5a
.git/objects/5b
.git/objects/5c
.git/objects/5d
.git/objects/5e
.git/objects/5f
.git/objects/60
.git/objects/61
.git/objects/62
.git/objects/64
.git/objects/65
.git/objects/67
.git/objects/68
.git/objects/6a
.git/objects/6b
.git/objects/6c
.git/objects/6e
.git/objects/6f
.git/objects/70
.git/objects/71
.git/objects/72
.git/objects/73
.git/objects/75
.git/objects/76
.git/objects/77
.git/objects/78
.git/objects/79
.git/objects/7a
.git/objects/7b
.git/objects/7c
.git/objects/7d
.git/objects/7e
.git/objects/7f
.git/objects/80
.git/objects/81
.git/objects/82
.git/objects/83
.git/objects/84
.git/objects/85
.git/objects/86
.git/objects/87
.git/objects/88
.git/objects/89
.git/objects/8a
.git/objects/8b
.git/objects/8c
.git/objects/8d
.git/objects/8e
.git/objects/8f
.git/objects/90
.git/objects/91
.git/objects/94
.git/objects/95
.git/objects/96
.git/objects/97
.git/objects/98
.git/objects/99
.git/objects/9a
.git/objects/9b
.git/objects/9c
.git/objects/9e
.git/objects/9f
.git/objects/a0
.git/objects/a1
.git/objects/a2
.git/objects/a3
.git/objects/a4
.git/objects/a5
.git/objects/a6
.git/objects/a7
.git/objects/a8
.git/objects/a9
.git/objects/ab
.git/objects/ac
.git/objects/ad
.git/objects/af
.git/objects/b0
.git/objects/b1
.git/objects/b2
.git/objects/b3
.git/objects/b4
.git/objects/b5
.git/objects/b6
.git/objects/b7
.git/objects/b8
.git/objects/b9
.git/objects/ba
.git/objects/bb
.git/objects/bc
.git/objects/bd
.git/objects/be
.git/objects/bf
.git/objects/c0
.git/objects/c1
.git/objects/c2
.git/objects/c3
.git/objects/c4
.git/objects/c5
.git/objects/c6
.git/objects/c7
.git/objects/c8
.git/objects/c9
.git/objects/ca
.git/objects/cb
.git/objects/cc
.git/objects/cd
.git/objects/ce
.git/objects/cf
.git/objects/d0
.git/objects/d1
.git/objects/d3
.git/objects/d4
.git/objects/d5
.git/objects/d6
.git/objects/d7
.git/objects/d8
.git/objects/d9
.git/objects/da
.git/objects/db
.git/objects/dc
.git/objects/dd
.git/objects/de
.git/objects/df
.git/objects/e0
.git/objects/e1
.git/objects/e2
.git/objects/e3
.git/objects/e4
.git/objects/e5
.git/objects/e6
.git/objects/e7
.git/objects/e8
.git/objects/e9
.git/objects/ea
.git/objects/eb
.git/objects/ec
.git/objects/ed
.git/objects/ee
.git/objects/ef
.git/objects/f0
.git/objects/f1
.git/objects/f2
.git/objects/f4
.git/objects/f5
.git/objects/f6
.git/objects/f7
.git/objects/f8
.git/objects/f9
.git/objects/fa
.git/objects/fb
.git/objects/fd
.git/objects/fe
.git/objects/ff
.git/objects/info
.git/objects/pack
.git/refs
.git/refs/heads
.git/refs/remotes
.git/refs/remotes/aurmich
.git/refs/tags
.github
.github/ISSUE_TEMPLATE
.github/workflows
.vscode
Database_old
Database_old/Migrations
Lang_old
Lang_old/.github
Lang_old/.github/ISSUE_TEMPLATE
Lang_old/.github/workflows
Lang_old/.vscode
Lang_old/View
Lang_old/View/Components
Lang_old/_docs
Lang_old/app
Lang_old/app/Actions
Lang_old/app/Actions/Filament
Lang_old/app/Casts
Lang_old/app/Console
Lang_old/app/Console/Commands
Lang_old/app/Datas
Lang_old/app/Filament
Lang_old/app/Filament/Forms
Lang_old/app/Filament/Forms/Components
Lang_old/app/Filament/Pages
Lang_old/app/Http
Lang_old/app/Http/Controllers
Lang_old/app/Http/Livewire
Lang_old/app/Http/Livewire/Lang
Lang_old/app/Http/Middleware
Lang_old/app/Http/Requests
Lang_old/app/Models
Lang_old/app/Models/Contracts
Lang_old/app/Models/Traits
Lang_old/app/Models/Traits/Extras
Lang_old/app/Models/Traits/Mutators
Lang_old/app/Models/Traits/Relationships
Lang_old/app/Models/Traits/Scopes
Lang_old/app/Providers
Lang_old/app/Providers/Filament
Lang_old/app/Providers/Traits
Lang_old/app/Services
Lang_old/app/View
Lang_old/app/View/Components
Lang_old/app/View/Composers
Lang_old/bashscripts
Lang_old/config
Lang_old/database
Lang_old/database/factories
Lang_old/database/migrations
Lang_old/database/seeders
Lang_old/docs
Lang_old/docs/.github
Lang_old/docs/.github/workflows
Lang_old/docs/performance
Lang_old/lang
Lang_old/lang/it
Lang_old/lang/lang
Lang_old/lang/lang/it
Lang_old/resources
Lang_old/resources/assets
Lang_old/resources/assets/js
Lang_old/resources/assets/sass
Lang_old/resources/css
Lang_old/resources/img
Lang_old/resources/js
Lang_old/resources/lang
Lang_old/resources/lang/it
Lang_old/resources/svg
Lang_old/resources/svg/flag
Lang_old/resources/views
Lang_old/resources/views/admin
Lang_old/resources/views/admin/dashboard
Lang_old/resources/views/components
Lang_old/resources/views/filament
Lang_old/resources/views/filament/pages
Lang_old/resources/views/layouts
Lang_old/resources/views/livewire
Lang_old/resources/views/livewire/lang
Lang_old/resources_old
Lang_old/routes
Lang_old/tests
Lang_old/tests/Feature
Lang_old/tests/Unit
View
View/Components
_docs
app
app/Actions
app/Actions/Filament
app/Casts
app/Console
app/Console/Commands
app/Datas
app/Filament
app/Filament/Forms
app/Filament/Forms/Components
app/Filament/Pages
app/Http
app/Http/Controllers
app/Http/Livewire
app/Http/Livewire/Lang
app/Http/Middleware
app/Http/Requests
app/Models
app/Models/Contracts
app/Models/Traits
app/Models/Traits/Extras
app/Models/Traits/Mutators
app/Models/Traits/Relationships
app/Models/Traits/Scopes
app/Providers
app/Providers/Filament
app/Providers/Traits
app/Services
app/View
app/View/Components
app/View/Composers
bashscripts
config
database
database/factories
database/migrations
database/seeders
docs
docs/.github
docs/.github/workflows
docs/conflicts
docs/packages
docs/performance
docs/phpstan
lang
lang/it
lang/lang
lang/lang/it
resources
resources/assets
resources/assets/js
resources/assets/sass
resources/css
resources/img
resources/js
resources/lang
resources/lang/it
resources/svg
resources/svg/flag
resources/views
resources/views/admin
resources/views/admin/dashboard
resources/views/components
resources/views/filament
resources/views/filament/pages
resources/views/layouts
resources/views/livewire
resources/views/livewire/lang
resources_old
routes
tests
tests/Feature
tests/Unit
```

## Namespace e autoload

```json
    "autoload": {
        "psr-4": {
            "Modules\\Lang\\": "app/",
            "Modules\\Lang\\Database\\Factories\\": "database/factories/",
            "Modules\\Lang\\Database\\Seeders\\": "database/seeders/"
        }
    },
    "scripts": {
        "post-autoload-dump": [],
        "post-update-cmd": [],
        "analyse": "vendor/bin/phpstan analyse",
        "test": "./vendor/bin/pest --no-coverage",
        "test-coverage": "vendor/bin/pest --coverage-html coverage",
        "format": "vendor/bin/php-cs-fixer fix --allow-risky=yes"
    },
    "config": {
        "sort-packages": true,
        "allow-plugins": {
            "phpstan/extension-installer": true,
            "pestphp/pest-plugin": true
        }
    },
    "extra": {
        "laravel": {
```

## Dipendenze da altri moduli

-       8 Modules\Xot\Traits\Updater;
-       4 Modules\Xot\Actions\Factory\GetFactoryAction;
-       4 Modules\Xot\Actions\Array\SaveArrayAction;
-       2 Modules\Xot\Services\BladeService;
-       2 Modules\Xot\Providers\XotBaseServiceProvider;
-       2 Modules\Xot\Providers\XotBaseRouteServiceProvider;
-       2 Modules\Xot\Providers\Filament\XotBasePanelProvider;
-       2 Modules\Xot\Actions\GetViewAction;
-       2 Modules\Xot\Actions\GetTransKeyAction;

## Collegamenti alla documentazione generale

- [Analisi strutturale complessiva](/docs/phpstan/modules_structure_analysis.md)
- [Report PHPStan](/docs/phpstan/)

## Collegamenti tra versioni di structure.md
* [structure.md](bashscripts/docs/structure.md)
* [structure.md](../../../gdpr/docs/structure.md)
* [structure.md](../../../notify/docs/structure.md)
* [structure.md](../../../xot/docs/structure.md)
* [structure.md](../../../xot/docs/base/structure.md)
* [structure.md](../../../xot/docs/config/structure.md)
* [structure.md](../../../user/docs/structure.md)
* [structure.md](../../../ui/docs/structure.md)
* [structure.md](../../../lang/docs/structure.md)
* [structure.md](../../../job/docs/structure.md)
* [structure.md](../../../media/docs/structure.md)
* [structure.md](../../../tenant/docs/structure.md)
* [structure.md](../../../activity/docs/structure.md)
* [structure.md](../../../cms/docs/structure.md)
* [structure.md](../../../cms/docs/themes/structure.md)
* [structure.md](../../../cms/docs/components/structure.md)
* [structure.md](../../../Gdpr/docs/structure.md)
* [structure.md](../../../Notify/docs/structure.md)
* [structure.md](../../../Xot/docs/structure.md)
* [structure.md](../../../Xot/docs/base/structure.md)
* [structure.md](../../../Xot/docs/config/structure.md)
* [structure.md](../../../User/docs/structure.md)
* [structure.md](../../../UI/docs/structure.md)
* [structure.md](../../../Lang/docs/structure.md)
* [structure.md](../../../Job/docs/structure.md)
* [structure.md](../../../Media/docs/structure.md)
* [structure.md](../../../Tenant/docs/structure.md)
* [structure.md](../../../Activity/docs/structure.md)
* [structure.md](../../../Cms/docs/structure.md)
* [structure.md](../../../Cms/docs/themes/structure.md)
* [structure.md](../../../Cms/docs/components/structure.md)
* [structure.md](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-c.md#structure-762facfb81)
* [structure.md](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#structure-762facfb81)
* [structure.md](../../../xot/docs/structure.md)
* [structure.md](../../../xot/docs/base/structure.md)
* [structure.md](../../../xot/docs/config/structure.md)
* [structure.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#structure-762facfb81)
* [structure.md](../../../ui/docs/structure.md)
* [structure.md](raccolta-funzionalita-parte-d.md#structure-762facfb81)
* [structure.md](../../../../Job/docs/wiki/reference/raccolta-funzionalita-parte-c.md#structure-762facfb81)
* [structure.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#structure-762facfb81)
* [structure.md](../../../../Tenant/docs/structure.md)
* [structure.md](../../../../Activity/docs/wiki/reference/raccolta-funzionalita-parte-b.md#structure-762facfb81)
* [structure.md](../../../cms/docs/structure.md)
* [structure.md](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-c.md#structure-2200f7bb08)
* [structure.md](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-a.md#structure-ea3521961a)
* [structure.md](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-c.md#structure-762facfb81)
* [structure.md](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#structure-762facfb81)
* [structure.md](../../../Xot/docs/structure.md)
* [structure.md](../../../Xot/docs/base/structure.md)
* [structure.md](../../../Xot/docs/config/structure.md)
* [structure.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#structure-762facfb81)
* [structure.md](../../../UI/docs/structure.md)
* [structure.md](raccolta-funzionalita-parte-d.md#structure-762facfb81)
* [structure.md](../../../../Job/docs/wiki/reference/raccolta-funzionalita-parte-c.md#structure-762facfb81)
* [structure.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#structure-762facfb81)
* [structure.md](../../../../Tenant/docs/structure.md)
* [structure.md](../../../../Activity/docs/wiki/reference/raccolta-funzionalita-parte-b.md#structure-762facfb81)
* [structure.md](../../../Cms/docs/structure.md)
* [structure.md](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-c.md#structure-2200f7bb08)
* [structure.md](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-a.md#structure-ea3521961a)

## Struttura della Registrazione dei Console Commands

- Tutti i comandi console sono autoregistrati tramite la struttura di XotBaseServiceProvider.
- Non aggiungere mai manualmente $this->commands([...]) nei provider.
- Perché? Vedi [lang-service-provider.md](./lang-service-provider.md) e [PHILOSOPHY.md](./PHILOSOPHY.md)
- Perché? Vedi [lang-service-provider.md](./lang-service-provider.md) e [PHILOSOPHY.md](./philosophy.md)
- Perché? Vedi [lang-service-provider.md](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5) e [PHILOSOPHY.md](./PHILOSOPHY.md)
- Perché? Vedi [lang-service-provider.md](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5) e [PHILOSOPHY.md](./philosophy.md)


<a id="translation-field-structure-complete-0fe0e5989c"></a>

## Struttura Completa dei Campi di Traduzione - Standard Laraxot  nome progetto

Fonte `wiki/architecture/translation-field-structure-complete.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Struttura Completa dei Campi di Traduzione - Standard Laraxot <nome progetto>"
module: "Lang"
type: concept
tags: [test, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "test 1"
related:
  - "./italian-text-refined-audit-report.md"
  - "../../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Struttura Completa dei Campi di Traduzione - Standard Laraxot <nome progetto>

## Principi Fondamentali DRY + KISS

### Struttura Obbligatoria per Ogni Campo
Ogni campo di traduzione DEVE includere tutti questi elementi:

```php
<?php

declare(strict_types=1);

return [
    'fields' => [
        'field_name' => [
            'label' => 'Campo Label',                    // OBBLIGATORIO
            'placeholder' => 'Inserisci valore',        // OBBLIGATORIO
            'tooltip' => 'Suggerimento breve',          // OBBLIGATORIO
            'helper_text' => 'Testo di aiuto dettagliato', // OBBLIGATORIO
            'description' => 'Descrizione completa del campo', // OBBLIGATORIO
            'icon' => 'heroicon-o-icon-name',           // OBBLIGATORIO
            'color' => 'primary|secondary|success|danger|warning|info', // OBBLIGATORIO
        ],
    ],
];
```

## Regole Specifiche per Campi Geografici

### Campo "Città"

### Italiano (Riferimento)
```php
'city' => [
    'label' => 'Città',
    'placeholder' => 'Inserisci la città',
    'tooltip' => 'Città di residenza o ubicazione',
    'helper_text' => 'Inserisci il nome della città dove ti trovi o dove si trova lo studio',
    'description' => 'Campo per specificare la città di residenza del paziente o ubicazione dello studio medico',
    'icon' => 'heroicon-o-map-pin',
    'color' => 'primary',
],
```

### Tedesco (Standard)
```php
'city' => [
    'label' => 'Stadt',
    'placeholder' => 'Stadt eingeben',
    'tooltip' => 'Stadt des Wohnsitzes oder Standorts',
    'helper_text' => 'Geben Sie den Namen der Stadt ein, in der Sie sich befinden oder in der sich die Praxis befindet',
    'description' => 'Feld zur Angabe der Wohnsitzstadt des Patienten oder des Standorts der Arztpraxis',
    'icon' => 'heroicon-o-map-pin',
    'color' => 'primary',
],
```

### Inglese (Standard)
```php
'city' => [
    'label' => 'City',
    'placeholder' => 'Enter city',
    'tooltip' => 'City of residence or location',
    'helper_text' => 'Enter the name of the city where you are located or where the practice is located',
    'description' => 'Field to specify the patient\'s city of residence or medical practice location',
    'icon' => 'heroicon-o-map-pin',
    'color' => 'primary',
],
```

### Campo "Provincia/Province"

#### Italiano (Riferimento)
```php
'province' => [
    'label' => 'Provincia',
    'placeholder' => 'Inserisci la provincia',
    'tooltip' => 'Provincia di residenza o ubicazione',
    'helper_text' => 'Inserisci il nome della provincia dove risiedi o dove si trova lo studio',
    'description' => 'Campo per specificare la provincia di residenza del paziente o ubicazione dello studio medico',
    'icon' => 'heroicon-o-map',
    'color' => 'secondary',
],
```

#### Tedesco (Standard)
```php
'province' => [
    'label' => 'Provinz',
    'placeholder' => 'Provinz eingeben',
    'tooltip' => 'Provinz des Wohnsitzes oder Standorts',
    'helper_text' => 'Geben Sie den Namen der Provinz ein, in der Sie wohnen oder in der sich die Praxis befindet',
    'description' => 'Feld zur Angabe der Wohnsitzprovinz des Patienten oder des Standorts der Arztpraxis',
    'icon' => 'heroicon-o-map',
    'color' => 'secondary',
],
```

#### Inglese (Standard)
```php
'province' => [
    'label' => 'Province',
    'placeholder' => 'Enter province',
    'tooltip' => 'Province of residence or state',
    'helper_text' => 'Enter the name of your province or state of residence',
    'description' => 'Field to specify the user\'s province or state for registration and location purposes',
    'icon' => 'heroicon-o-map',
    'color' => 'secondary',
],
```

### Campo "Regione/Region"

#### Italiano (Riferimento)
```php
'region' => [
    'label' => 'Regione',
    'placeholder' => 'Seleziona la regione',
    'tooltip' => 'Regione amministrativa di appartenenza',
    'helper_text' => 'Seleziona la regione amministrativa dove risiedi o dove si trova lo studio',
    'description' => 'Campo per specificare la regione amministrativa per la localizzazione geografica',
    'icon' => 'heroicon-o-globe-europe-africa',
    'color' => 'info',
],
```

#### Tedesco (Standard)
```php
'region' => [
    'label' => 'Region',
    'placeholder' => 'Region auswählen',
    'tooltip' => 'Verwaltungsregion der Zugehörigkeit',
    'helper_text' => 'Wählen Sie die Verwaltungsregion aus, in der Sie wohnen oder in der sich die Praxis befindet',
    'description' => 'Feld zur Angabe der Verwaltungsregion für die geografische Lokalisierung',
    'icon' => 'heroicon-o-globe-europe-africa',
    'color' => 'info',
],
```

#### Inglese (Standard)
```php
'region' => [
    'label' => 'Region',
    'placeholder' => 'Select region',
    'tooltip' => 'Administrative region of belonging',
    'helper_text' => 'Select the administrative region where you reside or where the practice is located',
    'description' => 'Field to specify the administrative region for geographical localization',
    'icon' => 'heroicon-o-globe-europe-africa',
    'color' => 'info',
],
```

### Campo "Accedi/Login"

#### Italiano (Riferimento)
```php
'login' => [
    'label' => 'Accedi',
    'placeholder' => 'Clicca per accedere',
    'tooltip' => 'Accedi al tuo account personale',
    'helper_text' => 'Clicca qui per accedere alla tua area riservata con le tue credenziali',
    'description' => 'Pulsante per accedere al sistema con le proprie credenziali di autenticazione',
    'icon' => 'heroicon-o-arrow-right-on-rectangle',
    'color' => 'success',
],
```

#### Tedesco (Standard)
```php
'login' => [
    'label' => 'Anmelden',
    'placeholder' => 'Klicken Sie zum Anmelden',
    'tooltip' => 'Melden Sie sich in Ihrem persönlichen Konto an',
    'helper_text' => 'Klicken Sie hier, um sich mit Ihren Anmeldedaten in Ihren reservierten Bereich einzuloggen',
    'description' => 'Schaltfläche zum Anmelden im System mit den eigenen Authentifizierungsdaten',
    'icon' => 'heroicon-o-arrow-right-on-rectangle',
    'color' => 'success',
],
```

#### Inglese (Standard)
```php
'login' => [
    'label' => 'Login',
    'placeholder' => 'Click to login',
    'tooltip' => 'Access your personal account',
    'helper_text' => 'Click here to access your reserved area with your credentials',
    'description' => 'Button to access the system with your authentication credentials',
    'icon' => 'heroicon-o-arrow-right-on-rectangle',
    'color' => 'success',
],
```

## Regola Critica: helper_text Normalizzazione

**Se il valore di `helper_text` è uguale alla chiave del campo padre, DEVE essere impostato a stringa vuota (`''`).**

### Esempio Errato
```php
'province' => [
    'description' => 'province',
    'helper_text' => 'province', // ❌ ERRATO
    'placeholder' => 'province',
    'label' => 'province',
],
```

### Esempio Corretto
```php
'province' => [
    'description' => 'province',
    'helper_text' => '', // ✅ CORRETTO
    'placeholder' => 'province',
    'label' => 'province',
],
```

### Motivazione
- Evita ridondanza inutile nell'interfaccia utente
- Migliora la leggibilità e l'esperienza utente
- Mantiene coerenza nella struttura delle traduzioni
- Segue principi DRY (Don't Repeat Yourself)

## Terminologia Medica Standard

### Tedesco
- **Stadt**: Città
- **Praxis**: Studio medico/odontoiatrico
- **Arzt**: Medico
- **Zahnarzt**: Dentista
- **Patient**: Paziente
- **Termin**: Appuntamento
- **Behandlung**: Trattamento
- **Wohnsitz**: Residenza
- **Standort**: Ubicazione
- **eingeben**: inserire
- **auswählen**: selezionare

### Inglese
- **City**: Città
- **Practice**: Studio medico/odontoiatrico
- **Doctor**: Medico
- **Dentist**: Dentista
- **Patient**: Paziente
- **Appointment**: Appuntamento
- **Treatment**: Trattamento
- **Residence**: Residenza
- **Location**: Ubicazione
- **Enter**: inserire
- **Select**: selezionare

## Icone Standard per Contesti

### Geografici
- `heroicon-o-map-pin`: Città, indirizzo, ubicazione
- `heroicon-o-globe-alt`: Paese, nazione
- `heroicon-o-building-office`: Edificio, studio

### Medici
- `heroicon-o-user`: Paziente, utente
- `heroicon-o-user-group`: Team medico
- `heroicon-o-calendar`: Appuntamenti
- `heroicon-o-clipboard-document-list`: Documentazione medica

### Comunicazione
- `heroicon-o-phone`: Telefono
- `heroicon-o-envelope`: Email
- `heroicon-o-chat-bubble-left-right`: Messaggi

## Colori Standard per Contesti

### Priorità
- `primary`: Campi principali (nome, città, email)
- `secondary`: Campi secondari (note, descrizioni)
- `success`: Conferme, stati positivi
- `danger`: Errori, eliminazioni, stati critici
- `warning`: Attenzioni, stati intermedi
- `info`: Informazioni aggiuntive, aiuti

## Checklist di Verifica

### Per Ogni File di Traduzione
- [ ] Include `declare(strict_types=1);`
- [ ] Utilizza sintassi breve `[]`
- [ ] Ogni campo ha tutti i 7 elementi obbligatori
- [ ] Terminologia coerente con la lingua
- [ ] Icone appropriate al contesto
- [ ] Colori coerenti con la funzione
- [ ] Nessun testo in italiano nei file non italiani

### Per Ogni Campo "Città"
- [ ] Label tradotta correttamente
- [ ] Placeholder con verbo appropriato ("eingeben", "enter", "inserisci")
- [ ] Tooltip conciso e descrittivo
- [ ] Helper_text dettagliato e contestuale
- [ ] Description completa del campo
- [ ] Icona `heroicon-o-map-pin`
- [ ] Colore `primary`

## File da Aggiornare (Priorità)

### Alta Priorità - Tedeschi
1. `/laravel/Modules/<nome progetto>/lang/de/patient-resource.php`
2. `/laravel/Modules/User/lang/de/registration.php`
3. `/laravel/Modules/User/lang/de/register_tenant.php`

### Media Priorità - Inglesi
1. `/laravel/Modules/User/lang/en/registration.php`
2. `/laravel/Modules/User/lang/en/register_tenant.php`

## Collegamenti Bidirezionali

- [<nome progetto> Translation Audit](../Modules/<nome progetto>/docs/translation_audit_city_fields.md)
- [User Module Translation Rules](../Modules/User/docs/widget-translation-rules.md)
- [<nome progetto> Translation Audit](../modules/<nome progetto>/docs/translation_audit_city_fields.md)
- [User Module Translation Rules](../modules/user/docs/widget-translation-rules.md)
- [Translation Syntax Fixes](translation_syntax_fixes.md)
- [Translation Syntax Fixes](raccolta-funzionalita-parte-f.md#translation-syntax-fixes-a32eae9dc9)
- [Windsurf Translation Rules](../.windsurf/rules/translation-complete-structure.mdc)

## Implementazione

### Script di Verifica
```bash
# Verifica struttura campi traduzione
grep -r "label.*Città" laravel/Modules/*/lang/de/ laravel/Modules/*/lang/en/
```

### Comando PHPStan
```bash
cd laravel && ./vendor/bin/phpstan analyze Modules/*/lang/ --level=9
```

*Ultimo aggiornamento: 2025-08-08 - Struttura completa standardizzata*


<a id="translation-structure-expanded-be3723c5d7"></a>

## Struttura Espansa per File di Traduzione - Progetto  nome progetto

Fonte `wiki/architecture/translation-structure-expanded.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Struttura Espansa per File di Traduzione - Progetto <nome progetto>"
module: "Lang"
type: concept
tags: [test, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "test 1"
related:
  - "./italian-text-refined-audit-report.md"
  - "../../italian-text-refined-audit-report.md"
status: superseded
superseded_by: ../../architecture/translation-structure-expanded.md
~~~

</details>

# Struttura Espansa per File di Traduzione - Progetto <nome progetto>

## Scopo
Definizione della struttura standard espansa per tutti i file di traduzione del progetto, seguendo i principi DRY/KISS per massima usabilità e manutenibilità.

## Principi DRY/KISS Applicati

### DRY (Don't Repeat Yourself)
- **Template standardizzato** per tutti i moduli
- **Struttura coerente** tra lingue diverse
- **Riutilizzo pattern** per campi simili

### KISS (Keep It Simple, Stupid)
- **Struttura prevedibile** e facile da navigare
- **Naming consistente** per tutte le proprietà
- **Documentazione chiara** per ogni elemento

## Struttura Standard Espansa

### Template Base per Campi
Ogni campo deve avere la seguente struttura completa:

```php
'field_name' => [
    'label' => 'Etichetta Visibile',
    'tooltip' => 'Suggerimento breve al passaggio del mouse',
    'helper_text' => 'Testo di aiuto sotto il campo',
    'description' => 'Descrizione dettagliata del campo e del suo utilizzo',
    'icon' => 'icon-name',
    'color' => 'primary|secondary|success|warning|danger|info',
    'placeholder' => 'Testo placeholder per input (opzionale)',
    'validation' => [
        'required' => 'Messaggio errore campo obbligatorio',
        'invalid' => 'Messaggio errore formato non valido',
    ],
],
```

### Esempio Pratico - Campo "Città"

#### Italiano (it)
```php
'city' => [
    'label' => 'Città',
    'tooltip' => 'Inserisci il nome della città',
    'helper_text' => 'Seleziona o digita il nome della città di residenza',
    'description' => 'Campo obbligatorio per identificare la località di residenza o sede',
    'icon' => 'heroicon-o-building-office-2',
    'color' => 'primary',
    'placeholder' => 'Es. Milano, Roma, Napoli',
    'validation' => [
        'required' => 'La città è obbligatoria',
        'invalid' => 'Nome città non valido',
    ],
],
```

#### Inglese (en)
```php
'city' => [
    'label' => 'City',
    'tooltip' => 'Enter the city name',
    'helper_text' => 'Select or type the name of your city of residence',
    'description' => 'Required field to identify the location of residence or office',
    'icon' => 'heroicon-o-building-office-2',
    'color' => 'primary',
    'placeholder' => 'e.g. London, New York, Berlin',
    'validation' => [
        'required' => 'City is required',
        'invalid' => 'Invalid city name',
    ],
],
```

#### Tedesco (de)
```php
'city' => [
    'label' => 'Stadt',
    'tooltip' => 'Geben Sie den Stadtnamen ein',
    'helper_text' => 'Wählen Sie den Namen Ihrer Wohnstadt aus oder geben Sie ihn ein',
    'description' => 'Pflichtfeld zur Identifizierung des Wohn- oder Bürostandorts',
    'icon' => 'heroicon-o-building-office-2',
    'color' => 'primary',
    'placeholder' => 'z.B. Berlin, München, Hamburg',
    'validation' => [
        'required' => 'Stadt ist erforderlich',
        'invalid' => 'Ungültiger Stadtname',
    ],
],
```

## Proprietà Obbligatorie

### Core Properties (Sempre Richieste)
- **label**: Etichetta principale visibile nell'interfaccia
- **tooltip**: Suggerimento breve per l'utente
- **helper_text**: Testo di aiuto dettagliato
- **description**: Descrizione completa del campo
- **icon**: Icona Heroicon per identificazione visiva
- **color**: Colore tema per coerenza UI

### Optional Properties (Quando Applicabili)
- **placeholder**: Per campi di input
- **validation**: Messaggi di errore specifici
- **options**: Per campi select/radio
- **format**: Per campi con formato specifico

## Colori Standard

### Palette Colori Approvata
- **primary**: Campi principali (nome, email, città)
- **secondary**: Campi secondari (note, descrizioni)
- **success**: Campi di conferma (password confermata)
- **warning**: Campi di attenzione (data scadenza)
- **danger**: Campi critici (eliminazione)
- **info**: Campi informativi (codici, riferimenti)

## Icone Standard

### Mapping Icone per Campi Comuni
```php
'name' => 'heroicon-o-user',
'email' => 'heroicon-o-envelope',
'phone' => 'heroicon-o-phone',
'address' => 'heroicon-o-map-pin',
'city' => 'heroicon-o-building-office-2',
'province' => 'heroicon-o-map',
'postal_code' => 'heroicon-o-hashtag',
'country' => 'heroicon-o-globe-europe-africa',
'date' => 'heroicon-o-calendar-days',
'time' => 'heroicon-o-clock',
'password' => 'heroicon-o-lock-closed',
'description' => 'heroicon-o-document-text',
```

## Regole di Traduzione

### Consistenza Linguistica
- **Italiano**: Formale, chiaro, professionale
- **Inglese**: Internazionale, conciso, user-friendly
- **Tedesco**: Preciso, dettagliato, formale

### Lunghezza Testi
- **Label**: Max 20 caratteri
- **Tooltip**: Max 50 caratteri
- **Helper_text**: Max 100 caratteri
- **Description**: Max 200 caratteri

## Implementazione Graduale

### Fase 1: Moduli Core
- [x] Documentazione struttura espansa
- [ ] Geo (location, address)
- [ ] User (registration, profile)
- [ ] <nome progetto> (patient, doctor, studio)

### Fase 2: Moduli Secondari
- [ ] <nome progetto>
- [ ] Job
- [ ] Notify

### Fase 3: Validazione e Test
- [ ] Controllo coerenza tra lingue
- [ ] Test UI con nuova struttura
- [ ] Validazione accessibilità

## Benefici Attesi

### Per Sviluppatori
- **Struttura prevedibile** per tutti i campi
- **Manutenzione semplificata** con template standard
- **Debugging facilitato** con informazioni complete

### Per Utenti
- **Esperienza coerente** in tutte le lingue
- **Informazioni complete** per ogni campo
- **Accessibilità migliorata** con tooltip e descrizioni

### Per il Progetto
- **Qualità professionale** dell'interfaccia
- **Scalabilità** per nuove lingue
- **Manutenibilità** a lungo termine

## Collegamenti Bidirezionali

### Documentazione Correlata
- **Modulo Geo**: `/Modules/Geo/docs/translation-structure.md`
- **Modulo User**: `/Modules/User/docs/translation-guidelines.md`
- **Modulo <nome progetto>**: `/Modules/<nome progetto>/docs/multilingual-support.md`
- **Tema One**: `/Themes/One/docs/translations.md`

### File di Implementazione
- Template base: `/resources/lang-templates/`
- Validatori: `/app/Rules/TranslationStructure.php`
- Helper: `/app/Helpers/TranslationHelper.php`

---

**Versione**: 1.0
**Data**: 2025-08-08
**Data**: 2025-08-08
**Stato**: Implementazione in corso
**Responsabile**: Sistema automatico DRY/KISS


<a id="architecture-rules-4d0dbdfda3"></a>

## Architectural Rules & Guidelines

Fonte `wiki/architecture-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Architectural Rules & Guidelines"
module: "Lang"
type: rule
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
  - "../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Architectural Rules & Guidelines

This module adheres to the **Laraxot Architecture** and **Super Cow Methodology**.

For strict coding standards, Filament extension rules, and PHPStan guidelines, please refer to the central documentation in the **Xot Module**:

-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../Xot/docs/filament_extension_rules.md)
-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../Xot/docs/filament_extension_rules.md)
-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../Xot/docs/filament_extension_rules.md)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.

## Collegamenti correlati
- [Composer merge plugin](composer-merge-plugin.md)
- [Composer merge plugin](composer-merge-plugin.md)
- [Composer merge plugin](composer-merge-plugin.md)
- [Composer merge plugin](composer-merge-plugin.md)
- [Composer merge plugin](composer-merge-plugin.md)


<a id="lang-services-to-actions-bf9c85b963"></a>

## Lang Services → Actions

Fonte `wiki/concepts/lang-services-to-actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Lang Services → Actions"
type: concept
tags: [lang, actions, queueable-action, translator, migration]
created: 2026-07-13
updated: 2026-07-13
qmd: "Lang module Services to QueueableAction translator missing-key mapping"
related:
  - queueable-action-trait-mandatory.md
  - translator-adapter-migration.md
  - no-app-support-queueable-actions.md
status: draft
~~~

</details>

# Lang: `Services` → `Actions` (translator missing-key logic)

## Binding (non rotto)

Il singleton `translator` è definito in:

- `Modules\Lang\Providers\LangServiceProvider::registerTranslator()` (singleton → `Modules\Lang\Actions\TranslatorAction`)
- `Modules\Lang\Providers\Traits\TranslatorTrait::registerTranslator()` (extend → `Modules\Lang\Actions\TranslatorAction`)

`TranslatorAction` **deve** restare una sottoclasse di `Illuminate\Translation\Translator`
per soddisfare il contratto framework (eccezione documentata in
`no-app-support-queueable-actions.md`). Non è una QueueableAction di dominio: è un adapter.

## Mapping

| Sorgente (legacy `app/Services/TranslatorService.php`, ora `.bak`) | Destinazione | Pattern |
|---------------------------------------------------------------------|--------------|---------|
| custom `get()` (framework contract: chiama `parent::get()`)          | `Modules\Lang\Actions\TranslatorAction::get()` | mantenuto nell'adapter, serve `parent` |
| `notifyMissingKey()` (DB write: `Translation::firstOrCreate`)       | `Modules\Lang\Actions\Translation\RecordMissingTranslationAction::execute(string $key, string $locale)` | **QueueableAction** (`use QueueableAction;`, un solo `execute()`) |

`TranslatorAction::notifyMissingKey()` ora delega:

```php
protected function notifyMissingKey(string $key): void
{
    app(RecordMissingTranslationAction::class)->execute($key, (string) app()->getLocale());
}
```

La logica di parsing della chiave (`parseKey`) vive dentro la Action, così l'adapter
resta thin e la business logic è testabile in isolamento.

## Test

`Modules/Lang/tests/unit/actions/RecordMissingTranslationActionTest.php` (pest).
Prerequisito ambiente pre-esistente: il DB di test `database/database.sqlite`
deve esistere e avere la tabella `translations` (migrare il modulo Lang).


<a id="migration-path-canonical-44ac5f43c5"></a>

## Path canonico migrazioni Lang

Fonte `wiki/concepts/migration-path-canonical.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "migration path canonical"
issues: []
discussions: []
title: Path canonico migrazioni Lang
type: concept
module: Lang
tags: [migrations, nwidart, database, path, anti-pattern]
created: 2026-07-01
updated: 2026-11-05
related:
  - ../../redundancy-audit.md
  - ../../case-sensitivity-rules.md
  - ../../../../../../docs/wiki/index/llm-wiki.md
  - ../../../Xot/docs/wiki/rules/migration-filename-from-model-name.md
status: draft
~~~

</details>

# Path canonico migrazioni Lang

## Regola

| Vietato | Canonico |
|---------|----------|
| `database/Migrations/` | `database/migrations/` |
| `database/migrations/Migrations/` | `database/migrations/*.php` (file flat, nessuna sottocartella) |

nwidart e Laravel scoprono le migrazioni solo sotto **`database/migrations`** (minuscolo). Su Linux `Migrations` e `migrations` sono directory diverse: duplicati case-only rompono `php artisan migrate` e i submoduli.

La sottocartella **`migrations/Migrations/`** è un anti-pattern peggiore del solo CamelCase: sembra “corretto” ma Laravel **non** la carica; duplica file già presenti nel path canonico.

## Incidente 2026-07-01 (non ripetere)

1. `962d9fab2`: rimossa correttamente `Lang/database/migrations/Migrations/`.
2. `f840e0cc0`: **reintrodotta per errore** (`.gitkeep` + copia di `create_language_lines_table`); stesso pattern su `Cms/database/migrations/Migrations/`.
3. Causa probabile: agente che “sistema” il case spostando file nella cartella sbagliata invece di lasciare solo `database/migrations/`.

**Mai creare** `Migrations/` sotto `database/` a qualsiasi profondità. Spostare/rinominare solo verso `database/migrations/`; duplicati → `.bak` o `git rm`, non nuove cartelle.

## Stato modulo Lang

- Canonico: `laravel/Modules/Lang/database/migrations/` (file `.php` + `.gitkeep`)
- Vietato: qualsiasi `*/Migrations/` sotto `Lang/database/`
- Audit 2026-11-05: trovata una cartella legacy `database/Migrations/` con una
  variante `language_lines` e un backup `.old3`. Non è il path caricato dal
  provider Xot; la sua rimozione resta da pianificare dopo la verifica dei
  repository e dei deploy.

## Migrazioni canoniche per modello

| Modello | File migrazione |
|---------|-----------------|
| `Post` | `2026_01_21_211814_create_posts_table.php` |
| `Translation` | `2026_01_21_211815_create_translations_table.php` |
| `TranslationFile` | Sushi: nessuna tabella DB |
| `language_lines` | `2024_03_20_000001_create_language_lines_table.php`: tabella Spatie translation-loader (modello vendor, non modulo) |

Le modifiche sono state consolidate nelle migrazioni owner (non esistono più
migrazioni additive separate per questi modelli):

| Modello | File migrazione |
|---------|-----------------|
| `Post` | `2026_11_05_100000_create_posts_table.php` |
| `Translation` | `2026_11_05_100001_create_translations_table.php` |

Il filename usa sempre la tabella plurale e `$model_class` identifica il modello
owner; il corpo resta idempotente per gli schemi già esistenti.

## Verifica

```bash
# Nessuna directory Migrations sotto database/ del modulo
find laravel/Modules/Lang/database -type d -name 'Migrations' | wc -l
# atteso: 0

ls laravel/Modules/Lang/database/migrations/

bash bashscripts/tools/audit-database-folder-lowercase.sh Lang
```

## Audit cross-modulo

```bash
find laravel/Modules -path '*/database/*' -type d -name 'Migrations' 2>/dev/null
# deve essere vuoto (esclude vendor e XotBaseMigration in app/Database/Migrations)
```


<a id="no-app-support-queueable-actions-1051fd06fd"></a>

## no app/Support: business logic in QueueableAction

Fonte `wiki/concepts/no-app-support-queueable-actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "no app/Support: business logic in QueueableAction"
type: concept
tags: [lang, actions, queueable-action, support, refactor, adapter]
created: 2026-07-12
updated: 2026-07-12
qmd: "Lang module no app Support TranslatorService Adapter QueueableAction"
issues:
  - "https://github.com/laraxot/platform/issues/372"
discussions:
  - "https://github.com/laraxot/platform/discussions/273"
related:
  - ../../../../docs/wiki/rules/queueable-action-trait-mandatory.md
  - ../../../../../../docs/wiki/rules/queueable-action-trait-mandatory.md
status: draft
~~~

</details>

# no `app/Support/`: business logic in QueueableAction

## Scopo

Nel modulo Lang **non** esiste più `app/Support/`.

## Migrazione (2026-07-12)

| Legacy `app/Support/` | Destinazione |
|-----------------------|--------------|
| `TranslatorService` | `app/Adapters/TranslatorAdapter.php` |

## Eccezione: framework adapter

`TranslatorAdapter` **estende** `Illuminate\Translation\Translator` ed è bound come singleton `translator`. Non può essere una QueueableAction: il contratto Laravel richiede una sottoclasse di `Translator`.

La logica `notifyMissingKey` resta nell'adapter; eventuale orchestrazione futura → Action dedicata che l'adapter invoca.

## Collegamenti

- [queueable-action-trait-mandatory](../../../../docs/wiki/rules/queueable-action-trait-mandatory.md)
- [queueable-action-trait-mandatory](../../../../../../docs/wiki/rules/queueable-action-trait-mandatory.md)


<a id="no-services-no-support-queueable-actions-5a3c50107f"></a>

## No Services / No Support: QueueableAction only

Fonte `wiki/concepts/no-services-no-support-queueable-actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "No Services / No Support: QueueableAction only"
type: concept
module: Lang
tags: [lang, services, support, actions, queueable-action, migration]
created: 2026-07-13
updated: 2026-07-13
qmd: "Lang module Services and Support banned use app Actions QueueableAction policy"
related:
  - no-app-support-queueable-actions.md
  - lang-services-to-actions.md
  - translator-adapter-migration.md
  - ../../../Xot/docs/wiki/concepts/queueable-action-trait-mandatory.md
status: draft
~~~

</details>

# Lang: Services/Support vietati: solo Actions

## Regola

- **Mai** creare file in `app/Services/` o `app/Support/`
- **Sempre** `app/Actions/{Contexto}/FooAction.php`
- **Trait**: `use Spatie\QueueableAction\QueueableAction;`
- **Entrypoint**: unico metodo `execute(...)`
- **Chiamata**: `app(FooAction::class)->execute(...)`
- **Gruppi**: sottocartelle per attore/contesto

## Conversione

Vedi [lang-services-to-actions.md](raccolta-architettura.md#lang-services-to-actions-bf9c85b963) e [translator-adapter-migration.md](raccolta-architettura.md#translator-adapter-migration-167a5da403) per mapping dettagliato.


<a id="translator-adapter-migration-167a5da403"></a>

## Translator: Adapter invece di Service

Fonte `wiki/concepts/translator-adapter-migration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Translator: Adapter invece di Service"
type: concept
tags: [lang, translation, adapter, migration]
created: 2026-07-13
updated: 2026-07-13
qmd: "Lang TranslatorService TranslatorAction adapter not QueueableAction"
issues:
  - "https://github.com/laraxot/base_ptvx_fila5/issues/372"
discussions:
  - "https://github.com/laraxot/base_ptvx_fila5/discussions/273"
related:
  - ../../../../docs/wiki/rules/no-services-rule.md
  - ../../../../../../docs/wiki/rules/no-services-rule.md
  - lang-services-to-actions.md
status: draft
~~~

</details>

# Lang: `TranslatorService` → `TranslatorAction`

> **2026-10-08 (superata).** `app/Actions/TranslatorAction.php` e' stata eliminata: era la terza copia di
> `Adapters/TranslatorAdapter` (stesso `get()`, nessun chiamante di produzione, solo tre test che la istanziavano e che ora
> usano l'adapter). L'implementazione e' `Modules\Lang\Adapters\TranslatorAdapter` (delega a
> `Actions/Translation/RecordMissingTranslationAction`); i riferimenti a `TranslatorAction` qui sotto sono storici.
> Attenzione: in `LangServiceProvider::boot()` la riga `$this->registerTranslator();` e' commentata, quindi nel runtime
> `app('translator')` e' oggi il `Illuminate\Translation\Translator` di serie e l'adapter non e' attivo.
> Story: [2026-10-08-dead-code-sweep-lang](../../stories/2026-10-08-dead-code-sweep-lang.story.md).

## Perché non è una QueueableAction di dominio

`TranslatorAction` **estende** `Illuminate\Translation\Translator`. È un adapter framework registrato come singleton `translator`: non ha un singolo `execute()` di dominio, ha `get()` per soddisfare il contratto del translator di Laravel.

## Path

`app/Actions/TranslatorAction.php`

Binding: `LangServiceProvider::registerTranslator()` e `Providers\Traits\TranslatorTrait::registerTranslator()`.

## Comportamento

Su chiave mancante: `notifyMissingKey()` delega a `Modules\Lang\Actions\Translation\RecordMissingTranslationAction::execute()`, che fa `Translation::firstOrCreate()` per tracciamento in DB (pattern translation-manager). Vedi [lang-services-to-actions.md](raccolta-architettura.md#lang-services-to-actions-bf9c85b963) per il mapping completo.

## Nota storica

Due varianti sperimentali (`app/Adapters/TranslatorAdapter.php`, `app/Adapters/Translation/DatabaseAwareTranslator.php`) erano rimaste come dead code da un run interrotto precedente, mai bindate da nessun provider: rimosse. L'unica implementazione attiva è `Modules\Lang\Actions\TranslatorAction`.


<a id="on-demand-pattern-divergenza-8c77df1310"></a>

## Divergenza da riconciliare: ON-DEMAND-PATTERN.md

Fonte `wiki/integrations/_da-riconciliare/ON-DEMAND-PATTERN.DIVERGENZA.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ON DEMAND PATTERN.DIVERGENZA"
issues: []
discussions: []
title: "Divergenza da riconciliare: ON-DEMAND-PATTERN.md"
module: Lang
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-08-24
status: superseded
superseded_by: on-demand-pattern.divergenza.md
~~~

</details>

# Divergenza: `ON-DEMAND-PATTERN.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/ON-DEMAND-PATTERN.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/on-demand-pattern.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/on-demand-pattern.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="on-demand-pattern-c0e38ba040"></a>

## On-Demand Pattern: Module Lang

Fonte `wiki/integrations/_da-riconciliare/ON-DEMAND-PATTERN.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ON DEMAND PATTERN"
issues: []
discussions: []
title: "On-Demand Pattern: Module Lang"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [on-demand, pattern, wiki, qmd]
related:
  - ../../docs/wiki/rules/on-demand-pattern.md
  - ../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: superseded
superseded_by: on-demand-pattern.md
~~~

</details>

# On-Demand Pattern: Module **Lang**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../docs/wiki/rules/on-demand-pattern.md)

## Principio

Questo module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki**: ../../docs/wiki/
- ✅ **Caricati on-demand**: via trigger map o `qmd search`
- ❌ **NON pre-caricati**: mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione**: wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo**: Carico solo le regole pertinenti al task corrente
2. **Token efficient**: Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile**: Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile**: Una sola fonte di verità (wiki)

## Come Funziona

### Step-by-Step

\`\`\`bash
# 1. Identifico il trigger nel task
# 2. Consulto la trigger map globale
Read ../../docs/wiki/rules/00-TRIGGER_MAP.md

# 3. Carico on-demand la risorsa
Read docs/wiki/rules/<file>.md
# OPPURE
qmd search "<topic>"

# 4. Applico la regola/skill/command/memory
\`\`\`

### Local vs Global

- **Locali** → Usa `docs/wiki/<type>/<file>.md` (module-specific)
- **Globali** → Usa `../../docs/wiki/<type>/<file>.md` (project-wide)

## Struttura di Questo Module

\`\`\`
./laravel/Modules/Lang/docs/
└── wiki/                    # Knowledge base locale
    ├── rules/index.md      # Indice rules modulo-specifiche
    ├── skills/index.md     # Indice skills modulo-specifiche
    ├── commands/index.md   # Indici commands
    └── memories/index.md   # Indice memories
\`\`\`

## Quick Reference

| Bisogno | Azione |
|---------|--------|
| Trigger map globale | `Read ../../docs/wiki/rules/00-TRIGGER_MAP.md` |
| Pattern on-demand | `Read ../../docs/wiki/rules/on-demand-pattern.md` |
| Ricerca locale | `qmd search "topic" -c lang` |
| Wiki locale | `Read ./laravel/Modules/Lang/docs/wiki/index.md` |

## Regole Critiche per Module

1. **Nessun bootstrap pesante**: Non elencare rules in agents.md o CLAUDE.md
2. **Carica only what you need**: Ogni task carica max 3-5 file
3. **Mantieni la wiki aggiornata**: Dopo ogni task, aggiorna ./laravel/Modules/Lang/docs/wiki/log.md
4. **Rispetta la trigger map**: Se esiste, usala; altrimenti usa qmd search

## Riferimenti

- [Global On-Demand Pattern](../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](./wiki/index.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*


<a id="enum-translation-pattern-implementation-f7fa46c2d0"></a>

## Enum Translation Pattern - Implementazione Regola Critica

Fonte `wiki/integrations/_da-riconciliare/enum-translation-pattern-implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "enum translation pattern implementation"
issues: []
discussions: []
title: "Enum Translation Pattern - Implementazione Regola Critica"
type: concept
module: "Lang"
created: 2025-01-27
updated: 2025-01-27
status: "da-riconciliare"
~~~

</details>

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

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value.'.color');
    }

    public function getIcon(): string
    {
        return $this->transClass(self::class, $this->value.'.icon');
    }
}
```

### Pattern Errato
```php
// ❌ ERRATO - MAI USARE __() O trans() DIRETTAMENTE
public function getLabel(): string
{
    return __('ui::enum.'.$this->value.'.label');  // ❌ ERRORE CRITICO
}
```

## File Creati/Aggiornati

### 1. Regole Cursor
- **`.cursor/rules/enum-translation-pattern.mdc`** - Regola critica per enum translation
- **`.cursor/memories/enum-translation-pattern.mdc`** - Memoria permanente per enum translation

### 2. Documentazione Root
- **`docs/enum-translation-pattern.md`** - Guida completa per enum translation pattern
- **`docs/indice_documentazione.md`** - Aggiornato con nuovo collegamento

### 3. Documentazione Modulo UI
- **`laravel/Modules/UI/docs/table-layout-enum-complete-guide.md`** - Aggiornato con best practices

## Motivazione della Regola

### 1. Type Safety
- `transClass()` è tipizzato e sicuro
- Evita errori di runtime
- Migliore supporto IDE

### 2. Namespace Automatico
- Usa automaticamente il namespace della classe
- Non serve specificare manualmente il modulo
- Riduce errori di digitazione

### 3. Consistenza
- Pattern uniforme in tutto il progetto
- Facile da mantenere e debuggare
- Standardizzazione delle traduzioni

### 4. Manutenibilità
- Facile da testare
- Override per temi/moduli specifici
- Struttura gerarchica chiara

### 5. Override
- Permette override delle traduzioni
- Supporto per temi personalizzati
- Flessibilità per moduli specifici

## Struttura File di Traduzione

### Posizionamento
- **Moduli**: `Modules/{ModuleName}/lang/{locale}/enum-name.php`
- **Temi**: `Themes/{ThemeName}/lang/{locale}/enum-name.php`

### Struttura Espansa Obbligatoria
```php
// laravel/Modules/UI/lang/it/table-layout.php
return [
    'list' => [
        'label' => 'Lista',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
        'description' => 'Visualizzazione tradizionale in formato tabella',
        'tooltip' => 'Mostra i dati in righe di tabella',
        'helper_text' => 'Layout ottimizzato per dati strutturati',
    ],
    'grid' => [
        'label' => 'Griglia',
        'color' => 'success',
        'icon' => 'heroicon-o-squares-2x2',
        'description' => 'Visualizzazione a griglia responsive',
        'tooltip' => 'Mostra i dati in formato griglia con carte',
        'helper_text' => 'Layout ottimizzato per contenuti multimediali',
    ],
];
```

## Regole Fondamentali

### 1. TransTrait Obbligatorio
- **SEMPRE** `use TransTrait;` negli enum
- **SEMPRE** `declare(strict_types=1);`
- **SEMPRE** interfacce Filament appropriate

### 2. Pattern transClass()
- **SEMPRE** `$this->transClass(self::class, $this->value.'.chiave')`
- **MAI** `__()` o `trans()` direttamente
- **MAI** concatenazione manuale di stringhe

### 3. Struttura Traduzioni
- **SEMPRE** struttura espansa per tutti i valori
- **SEMPRE** `label`, `color`, `icon` per ogni valore
- **SEMPRE** chiavi in inglese, valori nella lingua target

### 4. Naming Convention
- **SEMPRE** file di traduzione con nome dell'enum
- **SEMPRE** valori enum in minuscolo
- **SEMPRE** chiavi di traduzione coerenti

## Controllo Automatico

Prima di ogni commit, verificare:
- [ ] `use TransTrait;` presente negli enum
- [ ] `transClass()` usato in tutti i metodi di traduzione
- [ ] Nessun `__()` o `trans()` diretto negli enum
- [ ] Struttura espansa nei file di traduzione
- [ ] Sincronizzazione tra lingue

## Penalità per Violazioni

- ❌ Codice non conforme
- ❌ Difficoltà di manutenzione
- ❌ Inconsistenza nelle traduzioni
- ❌ Impossibilità di override
- ❌ Errori di type safety

## Esempi di Implementazione

### Enum Status
```php
enum StatusEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;

    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case PENDING = 'pending';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value.'.label');
    }

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value.'.color');
    }

    public function getIcon(): string
    {
        return $this->transClass(self::class, $this->value.'.icon');
    }
}
```

### File di Traduzione Status
```php
// laravel/Modules/ModuleName/lang/it/status-enum.php
return [
    'active' => [
        'label' => 'Attivo',
        'color' => 'success',
        'icon' => 'heroicon-o-check-circle',
    ],
    'inactive' => [
        'label' => 'Inattivo',
        'color' => 'danger',
        'icon' => 'heroicon-o-x-circle',
    ],
    'pending' => [
        'label' => 'In Attesa',
        'color' => 'warning',
        'icon' => 'heroicon-o-clock',
    ],
];
```

## Collegamenti

- [Enum Translation Pattern](enum-translation-pattern.md)
- [TableLayoutEnum Guide](../laravel/Modules/UI/docs/table-layout-enum-complete-guide.md)
- [Translation Management](translation-management.md)
- [Enum Translation Pattern](raccolta-architettura.md#enum-translation-pattern-8ff930a277)
- [TableLayoutEnum Guide](../laravel/Modules/UI/docs/table-layout-enum-complete-guide.md)
- [Translation Management](raccolta-funzionalita-parte-e.md#translation-management-e8c2607011)

## Ultimo Aggiornamento
2025-01-27 - Implementazione completa regola critica enum translation pattern


<a id="model-translations-divergenza-18741aa5cb"></a>

## Divergenza da riconciliare: model_translations.md

Fonte `wiki/integrations/_da-riconciliare/model-translations.divergenza.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "model translations.divergenza"
issues: []
discussions: []
title: "Divergenza da riconciliare: model_translations.md"
module: Lang
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-08-24
status: draft
~~~

</details>

# Divergenza: `model_translations.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/model_translations.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/model_translations.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/model_translations.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="model-translations-divergenza-8cde3e64c8"></a>

## Divergenza da riconciliare: model_translations.md

Fonte `wiki/integrations/_da-riconciliare/model_translations.DIVERGENZA.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "model translations.DIVERGENZA"
issues: []
discussions: []
title: "Divergenza da riconciliare: model_translations.md"
module: Lang
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-08-24
status: superseded
superseded_by: model-translations.divergenza.md
~~~

</details>

# Divergenza: `model_translations.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/model_translations.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/model_translations.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/model_translations.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="model-translations-divergenza-70344c521b"></a>

## Divergenza da riconciliare: model_translations.md

Fonte `wiki/integrations/_da-riconciliare/model_translations.divergenza.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "model translations.divergenza"
issues: []
discussions: []
title: "Divergenza da riconciliare: model_translations.md"
module: Lang
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-08-24
status: superseded
superseded_by: model-translations.divergenza.md
~~~

</details>

# Divergenza: `model_translations.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/model_translations.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/model_translations.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/model_translations.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="model-translations-225a96713c"></a>

## Model Translations in ` nome progetto corrente`

Fonte `wiki/integrations/_da-riconciliare/model_translations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Model Translations in `<nome progetto>corrente`"
module: "Lang"
type: concept
tags: [lang, service, helper, text]
created: 2026-07-14
updated: 2026-07-14
qmd: "lang service helper text fix"
related:
  - "./italian-text-refined-audit-report.md"
  - "../../../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Model Translations in `<nome progetto>corrente`

## Overview
In a healthcare application like `<nome progetto>corrente`, translating model data such as medical content, patient information, or service descriptions is critical for user accessibility across different languages. This document outlines how to implement model translations without packages and explores package-based solutions for more complex needs.

## Approach 1: Manual Model Translations (Without Packages)

This approach involves creating separate tables for translatable content, ensuring full control over the database structure and translation logic.

### Database Structure
- **Base Table**: Stores non-translatable data (e.g., IDs, dates).
- **Translation Table**: Stores translatable fields linked to the base table by ID and locale.

Example for a `Service` model in a healthcare context:
```php
// Migration for services table
Schema::create('services', function (Blueprint $table) {
    $table->id();
    $table->dateTime('created_at')->nullable();
    $table->softDeletes();
    $table->timestamps();
});

// Migration for service_translations table
Schema::create('service_translations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('service_id')->constrained()->cascadeOnDelete();
    $table->string('locale');
    $table->string('name');
    $table->text('description');
    $table->softDeletes();
    $table->timestamps();
});
```

### Model Setup
- **Base Model**: Defines relationships and attribute accessors to fetch translations automatically based on the current locale.
- **Translation Model**: Manages the translated content.

```php
// app/Models/Service.php
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;

    protected $fillable = [];

    protected $with = ['defaultTranslation'];

    public function name(): Attribute
    {
        return new Attribute(get: fn() => $this->defaultTranslation->name);
    }

    public function description(): Attribute
    {
        return new Attribute(get: fn() => $this->defaultTranslation->description);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(ServiceTranslation::class);
    }

    public function defaultTranslation(): HasOne
    {
        return $this->translations()->one()->where('locale', app()->getLocale());
    }
}

// app/Models/ServiceTranslation.php
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceTranslation extends Model
{
    use SoftDeletes;

    protected $fillable = ['service_id', 'locale', 'name', 'description'];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
```

### Controller Logic
Handle creation and updates by managing translations for each supported locale:

```php
// app/Http/Controllers/ServiceController.php
public function store(Request $request): RedirectResponse
{
    $rules = [];
    foreach (config('app.available_locales') as $locale) {
        $rules += [
            'name.' . $locale => ['required', 'string'],
            'description.' . $locale => ['required', 'string'],
        ];
    }
    $this->validate($request, $rules);

    $service = Service::create([]);
    foreach (config('app.available_locales') as $locale) {
        $service->translations()->create([
            'locale' => $locale,
            'name' => $request->input('name.' . $locale),
            'description' => $request->input('description.' . $locale),
        ]);
    }
    return redirect()->route('services.index');
}
```

### View Integration
Create forms that allow input for each language:

```php
// resources/views/services/create.blade.php
<form action="{{ route('services.store') }}" method="POST">
    @csrf
    @foreach(config('app.available_locales') as $locale)
        <fieldset class="border-2 w-full p-4 rounded-lg mb-4">
            <legend>Content for {{ strtoupper($locale) }}</legend>
            <div class="mb-4">
                <label for="name[{{$locale}}]">Name</label>
                <input type="text" name="name[{{$locale}}]" id="name[{{$locale}}]" class="bg-gray-100 border-2 w-full p-4 rounded-lg" value="{{ old('name.'.$locale) }}">
                @error('name.'.$locale)
                    <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="description[{{$locale}}]">Description</label>
                <textarea name="description[{{$locale}}]" id="description[{{$locale}}]" cols="30" rows="4" class="bg-gray-100 border-2 w-full p-4 rounded-lg">{{ old('description.'.$locale) }}</textarea>
                @error('description.'.$locale)
                    <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
                @enderror
            </div>
        </fieldset>
    @endforeach
    <button type="submit" class="bg-blue-500 text-white px-4 py-3 rounded font-medium w-full">Create Service</button>
</form>
```

## Approach 2: Using Packages for Model Translations

### Spatie Laravel Translatable
- **Purpose**: Simplifies model translations by storing translations in a JSON column.
- **Key Features**:
  - JSON-based storage for translations
  - Easy attribute access with current locale
  - Fallback locale support
- **Implementation**:
  ```bash
  composer require spatie/laravel-translatable
  ```
  Add the `HasTranslations` trait to models:
  ```php
  // app/Models/Service.php
  use Spatie\Translatable\HasTranslations;
  class Service extends Model
  {
      use HasTranslations;
      public $translatable = ['name', 'description'];
  }
  ```
  Store translations:
  ```php
  $service = new Service();
  $service->setTranslation('name', 'en', 'Medical Consultation');
  $service->setTranslation('name', 'it', 'Consultazione Medica');
  $service->save();
  ```
  Retrieve:
  ```php
  echo $service->name; // Returns based on current locale
  ```

### Astrotomic Laravel Translatable
- **Purpose**: Uses a separate translation table per model, similar to the manual approach but with built-in helpers.
- **Key Features**:
  - Dedicated translation tables
  - Automatic relationship management
  - Fallback support
- **Implementation**:
  ```bash
  composer require astrotomic/laravel-translatable
  php artisan vendor:publish --provider="Astrotomic\Translatable\TranslatableServiceProvider"
  php artisan migrate
  ```
  Configure models with `Translatable` contract and trait, defining translatable fields.

## Recommendation for `<nome progetto>corrente`
- **Primary Approach**: Start with **Spatie Laravel Translatable** for its simplicity and efficiency with JSON columns. This is ideal for most healthcare content models where quick setup and maintenance are priorities.
- **Fallback**: For complex models requiring detailed translation tracking or separate table structures (e.g., for audit purposes), consider the manual approach or **Astrotomic Laravel Translatable**.

This strategy ensures flexibility to adapt based on model complexity while maintaining ease of use for developers and translators in a healthcare setting.


<a id="modelli-factory-seeder-analisi-divergenza-83a00fd386"></a>

## Divergenza da riconciliare: modelli_factory_seeder_analisi.md

Fonte `wiki/integrations/_da-riconciliare/modelli-factory-seeder-analisi.divergenza.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "modelli factory seeder analisi.divergenza"
issues: []
discussions: []
title: "Divergenza da riconciliare: modelli_factory_seeder_analisi.md"
module: Lang
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-08-24
status: draft
~~~

</details>

# Divergenza: `modelli_factory_seeder_analisi.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/modelli_factory_seeder_analisi.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/modelli_factory_seeder_analisi.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/modelli_factory_seeder_analisi.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="modelli-factory-seeder-analisi-divergenza-805c59ef75"></a>

## Divergenza da riconciliare: modelli_factory_seeder_analisi.md

Fonte `wiki/integrations/_da-riconciliare/modelli_factory_seeder_analisi.DIVERGENZA.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "modelli factory seeder analisi.DIVERGENZA"
issues: []
discussions: []
title: "Divergenza da riconciliare: modelli_factory_seeder_analisi.md"
module: Lang
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-08-24
status: superseded
superseded_by: modelli-factory-seeder-analisi.divergenza.md
~~~

</details>

# Divergenza: `modelli_factory_seeder_analisi.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/modelli_factory_seeder_analisi.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/modelli_factory_seeder_analisi.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/modelli_factory_seeder_analisi.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="modelli-factory-seeder-analisi-divergenza-d6d65fe06e"></a>

## Divergenza da riconciliare: modelli_factory_seeder_analisi.md

Fonte `wiki/integrations/_da-riconciliare/modelli_factory_seeder_analisi.divergenza.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "modelli factory seeder analisi.divergenza"
issues: []
discussions: []
title: "Divergenza da riconciliare: modelli_factory_seeder_analisi.md"
module: Lang
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-08-24
status: superseded
superseded_by: modelli-factory-seeder-analisi.divergenza.md
~~~

</details>

# Divergenza: `modelli_factory_seeder_analisi.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/modelli_factory_seeder_analisi.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/modelli_factory_seeder_analisi.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/modelli_factory_seeder_analisi.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="modelli-factory-seeder-analisi-9b72f8902c"></a>

## Analisi Modelli, Factory e Seeder - Modulo Lang

Fonte `wiki/integrations/_da-riconciliare/modelli_factory_seeder_analisi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Analisi Modelli, Factory e Seeder - Modulo Lang"
module: "Lang"
type: concept
tags: [guida, migrazione, step, by]
created: 2026-07-14
updated: 2026-07-14
qmd: "guida migrazione step by step"
related:
  - "./italian-text-refined-audit-report.md"
  - "../../../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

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

### Translation - Traduzioni Dinamiche
**Utilizzo**: Sistema traduzioni dinamiche runtime
**Caratteristiche**:
- **Dynamic Loading**: Caricamento dinamico traduzioni
- **Cache Integration**: Integrazione cache traduzioni
- **Fallback System**: Sistema fallback lingue
- **Hot Reload**: Ricaricamento traduzioni senza restart
- **Namespace Support**: Supporto namespace moduli

**Business Logic <nome progetto>corrente**:
- **Medical Terms**: Traduzioni terminologia medica
- **UI Elements**: Elementi interfaccia multilingua
- **Error Messages**: Messaggi errore localizzati
- **Report Templates**: Template referti multilingua
- **Appointment Labels**: Etichette appuntamenti

### TranslationFile - File Traduzioni
**Utilizzo**: Gestione file traduzioni fisici
**Caratteristiche**:
- **File Management**: Gestione file traduzioni
- **Format Support**: Supporto PHP, JSON, YAML
- **Validation**: Validazione sintassi traduzioni
- **Sync Management**: Sincronizzazione file-database
- **Version Control**: Controllo versioni file

### Post - Contenuti Multilingua
**Utilizzo**: Contenuti CMS multilingua
**Caratteristiche**:
- **Multi-language Content**: Contenuti multilingua
- **SEO Support**: Supporto SEO multilingua
- **URL Localization**: Localizzazione URL
- **Content Fallback**: Fallback contenuti
- **Translation Status**: Stato traduzioni contenuti

## Seeder Mancanti Necessari

### Seeder Core da Creare
1. **TranslationFileSeeder** - Per file traduzioni base
2. **PostSeeder** - Per contenuti multilingua esempio

### Seeder Specializzati
1. **MedicalTranslationSeeder** - Per terminologia medica
2. **UITranslationSeeder** - Per elementi interfaccia

## Factory Mancanti (Nessuna)
Tutti i modelli attivi hanno le factory corrispondenti.

## Raccomandazioni

### Azioni Immediate
1. **Rimuovere file .fixed**: Eliminare file backup
2. **Creare seeder mancanti**: TranslationFileSeeder, PostSeeder
3. **Seeder medici**: MedicalTranslationSeeder per terminologia
4. **Test multilingua**: Implementare test traduzioni

### Azioni Future
1. **Performance optimization**: Ottimizzare cache traduzioni
2. **Translation management**: Sistema gestione traduzioni avanzato
3. **Auto-translation**: Integrazione servizi traduzione automatica
4. **Quality assurance**: Sistema QA traduzioni

## Collegamenti

### Documentazione Correlata
- [Translation System](./translation_system.md)
- [Translation System](raccolta-funzionalita-parte-f.md#translation-system-de89b7afd7)
- [Multi-language Support](./multi_language_support.md)
- [Localization Best Practices](./localization_best_practices.md)

### Moduli Collegati
- [SaluteOra Module](../../SaluteOra/docs/modelli_factory_seeder_analisi.md) - Traduzioni mediche
- [<nome progetto>corrente Module<nome progetto>rogetto corrente/docs/modelli_factory_seeder_analisi.md) - Traduzioni mediche
- [User Module](../../User/docs/modelli_factory_seeder_analisi.md) - Traduzioni utente
- [Cms Module](../../Cms/docs/modelli_factory_seeder_analisi.md) - Contenuti multilingua
- [Notify Module](../../Notify/docs/modelli_factory_seeder_analisi.md) - Notifiche multilingua
- [User Module](../../../../User/docs/wiki/reference/raccolta-strumenti.md#modelli-factory-seeder-analisi-c46c4fa77f) - Traduzioni utente
- [Cms Module](../../../../Cms/docs/wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-c46c4fa77f) - Contenuti multilingua
- [Notify Module](../../../../Notify/docs/wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-c46c4fa77f) - Notifiche multilingua

*Ultimo aggiornamento: Gennaio 2025*
*Analisi completa di 6 modelli, sistema traduzioni completo*


<a id="on-demand-pattern-divergenza-875989e189"></a>

## Divergenza da riconciliare: ON-DEMAND-PATTERN.md

Fonte `wiki/integrations/_da-riconciliare/on-demand-pattern.divergenza.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "on demand pattern.divergenza"
issues: []
discussions: []
title: "Divergenza da riconciliare: ON-DEMAND-PATTERN.md"
module: Lang
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-08-24
status: draft
~~~

</details>

# Divergenza: `ON-DEMAND-PATTERN.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/ON-DEMAND-PATTERN.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/on-demand-pattern.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/on-demand-pattern.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="on-demand-pattern-8d986d4a41"></a>

## On-Demand Pattern: Module Lang

Fonte `wiki/integrations/_da-riconciliare/on-demand-pattern.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "on demand pattern"
issues: []
discussions: []
title: "On-Demand Pattern: Module Lang"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [on-demand, pattern, wiki, qmd]
related:
  - ../../docs/wiki/rules/on-demand-pattern.md
  - ../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
~~~

</details>

# On-Demand Pattern: Module **Lang**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../docs/wiki/rules/on-demand-pattern.md)

## Principio

Questo module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki**: ../../docs/wiki/
- ✅ **Caricati on-demand**: via trigger map o `qmd search`
- ❌ **NON pre-caricati**: mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione**: wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo**: Carico solo le regole pertinenti al task corrente
2. **Token efficient**: Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile**: Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile**: Una sola fonte di verità (wiki)

## Come Funziona

### Step-by-Step

\`\`\`bash
# 1. Identifico il trigger nel task
# 2. Consulto la trigger map globale
Read ../../docs/wiki/rules/00-TRIGGER_MAP.md

# 3. Carico on-demand la risorsa
Read docs/wiki/rules/<file>.md
# OPPURE
qmd search "<topic>"

# 4. Applico la regola/skill/command/memory
\`\`\`

### Local vs Global

- **Locali** → Usa `docs/wiki/<type>/<file>.md` (module-specific)
- **Globali** → Usa `../../docs/wiki/<type>/<file>.md` (project-wide)

## Struttura di Questo Module

\`\`\`
./laravel/Modules/Lang/docs/
└── wiki/                    # Knowledge base locale
    ├── rules/index.md      # Indice rules modulo-specifiche
    ├── skills/index.md     # Indice skills modulo-specifiche
    ├── commands/index.md   # Indici commands
    └── memories/index.md   # Indice memories
\`\`\`

## Quick Reference

| Bisogno | Azione |
|---------|--------|
| Trigger map globale | `Read ../../docs/wiki/rules/00-TRIGGER_MAP.md` |
| Pattern on-demand | `Read ../../docs/wiki/rules/on-demand-pattern.md` |
| Ricerca locale | `qmd search "topic" -c lang` |
| Wiki locale | `Read ./laravel/Modules/Lang/docs/wiki/index.md` |

## Regole Critiche per Module

1. **Nessun bootstrap pesante**: Non elencare rules in agents.md o CLAUDE.md
2. **Carica only what you need**: Ogni task carica max 3-5 file
3. **Mantieni la wiki aggiornata**: Dopo ogni task, aggiorna ./laravel/Modules/Lang/docs/wiki/log.md
4. **Rispetta la trigger map**: Se esiste, usala; altrimenti usa qmd search

## Riferimenti

- [Global On-Demand Pattern](../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](./wiki/index.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*
