---
title: "Lang · Conoscenza parte f"
type: reference
qmd: "Lang Conoscenza parte f indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Lang · Conoscenza parte f

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Lang: Scopo (Nota Second Brain 2026-10-06)](#lang-purpose-c94f0ae039) · `wiki/lang-purpose.md`
- [Lang Wiki Activity Log](#log-4440800135) · `wiki/log.md`
- [AI Methodologies Handbook](#ai-methodologies-5abcdfd0c8) · `wiki/memories/ai-methodologies.md`
- [index](#index-ea9abe25cb) · `wiki/memories/index.md`
- [translation study guide](#translation-study-guide-613259ee6a) · `wiki/procedures/translation-study-guide.md`
- [lang: product](#index-2e6579d7e6) · `wiki/product/_da-riconciliare/index.md`
- [Lang: scopo del modulo e come raggiungerlo meglio](#purpose-0b0fc3f7dd) · `wiki/product/purpose.md`
- [Lang: scopo del modulo e come raggiungerlo meglio](#purpose-cdcef9b403) · `wiki/purpose.md`
- [🌐 Lang: English presentation](#readme-en-08ffe3d403) · `wiki/readme-en.md`
- [Asset binari](#binary-assets-5ccd04f2ec) · `wiki/reference/binary-assets.md`
- [Case-Insensitive File Conflicts](#case-conflicts-930cd08b1b) · `wiki/reference/case-conflicts.md`
- [Case Sensitivity Rules - Lang Module](#case-sensitivity-647850d90f) · `wiki/reference/case-sensitivity.md`
- [Collisioni di nome per sola differenza di maiuscole](#case-variant-collisions-55d9288471) · `wiki/reference/case-variant-collisions.md`
- [Case-Insensitive File Conflicts](#cases-7268c8eb89) · `wiki/reference/cases.md`
- [Collegamento al Modulo Cms](#cms-link-7de4ef3d1f) · `wiki/reference/cms-link.md`
- [Errori comuni nei file di traduzione](#common-translations-819b2b2b1a) · `wiki/reference/common-translations.md`
- [Chaos Monkey Translation Fallbacks (Lang)](#translation-fallbacks-653557e9bc) · `wiki/reference/translation-fallbacks.md`
- [resource table columns](#resource-table-columns-05dd232eca) · `wiki/resource-table-columns.md`
- [Case Sensitivity Rules - Lang Module](#case-sensitivity-rules-d47ca08baa) · `wiki/rules/case-sensitivity-rules.md`
- [Rules Index](#index-fb08723a83) · `wiki/rules/index.md`
- [Translation factory: auto-increment id](#translation-factory-auto-increment-id-77057f93d9) · `wiki/rules/translation-factory-auto-increment-id.md`
- [Translation Key Governance](#translation-key-governance-bd149a4360) · `wiki/rules/translation-key-governance.md`
- [Wiki Schema](#schema-ea76a1bc83) · `wiki/schema.md`

<a id="lang-purpose-c94f0ae039"></a>

## Lang: Scopo (Nota Second Brain 2026-10-06)

Fonte `wiki/lang-purpose.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
bmad: true
module: Lang
title: "Lang: Scopo (Nota Second Brain 2026-10-06)"
type: note
status: draft
updated: 2026-10-08
tags: [docs, lang, wiki]
qmd: "lang   scopo (nota second brain 2026-10-06) lang"
~~~

</details>

# Lang: Scopo (Nota Second Brain 2026-10-06)

## Funzione
Moduli `Lang` = internazionalizzazione / multi-lingua della piattaforma Fila5. Gestisce traduzioni, locale, file lang, selettori di lingua nell'UI.

- Namespace: `Modules\Lang\`
- Provider: `XotBaseServiceProvider` con `$name = 'Lang'` (obbligatorio, altrimenti boot fallisce "name is empty").
- Non è un modulo di correzione errori: è il dominio "lingua".
- Stato PHPStan: 0 errori.


<a id="log-4440800135"></a>

## Lang Wiki Activity Log

Fonte `wiki/log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Lang Wiki Activity Log"
type: log
module: Lang
tags: [lang, wiki, pest, factory, qmd]
created: 2026-05-11
updated: 2026-06-12
qmd: "Lang wiki activity log pest factory auto increment id translation factory sqlite"
issues:
  - "https://github.com/laraxot/platform/issues/345"
discussions:
  - "https://github.com/laraxot/platform/discussions/273"
status: draft
~~~

</details>

# Lang - Wiki Activity Log

## [2026-10-14] docs | Studio del codice e correzione degli ingressi

- Verificato: `__()` non scrive; il writer e' `SaveTransAction` via `AutoLabelAction` (acceso fuori dai test perche' `config('lang.save_missing_translations')` e' NULL a runtime); `TranslatorAdapter` non agganciato. README sostituito, `index.md` con 41 link ripuntati a `best-practices.md`/`api-reference.md`.
- Story: [2026-10-14-docs-lang-studio](raccolta-storie-e-requisiti-parte-a.md#docs-lang-studio-story-80369b26a8). Memoria: [nota di memoria](../../../../../bashscripts/ai/wiki/memories/docs-cms-lang-tenant-seo-studio.md)

## [2026-06-12] testing | TranslationFactory auto-increment id

- Pest coverage STORY-345 ha evidenziato `UNIQUE constraint failed: translations.id`.
- Fix: `TranslationFactory` non valorizza piu' `id`; la migration usa `$table->id()` e l'id resta al database.
- Nuova regola: [translation-factory-auto-increment-id](raccolta-conoscenza-parte-f.md#translation-factory-auto-increment-id-77057f93d9).

## [2026-06-05] docs | HackerNoon harness: tips 001-022 in wiki locale

- Stub/checklist: second-brain → canon Xot, ai-harness, [hackernoon map](../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-progetto corrente-map.md), [llm-wiki.txt](../../../../../../bashscripts/tools/prompts/llm-wiki.txt) _(target mancante, verificato 2026-10-14)_
- GitHub: [#272](https://github.com/laraxot/platform/issues/272) / [D#273](https://github.com/laraxot/platform/discussions/273)

## [2026-05-11] Wiki Structure Created

- Created wiki structure: rules/, skills/, commands/, memories/, concepts/
- Created index.md for each section
- Created module index.md
- Ready for on-demand loading via QMD

## [2026-05-12] docs | lang wiki routing-first indicization

- riscritti `rules/index.md` e `skills/index.md` per esporre regole e skill realmente caricabili on-demand.
- aggiunte `rules/translation-key-governance.md` e `skills/translation-key-audit.md`.
- aggiornato `index.md` con focus operativo su chiavi, path e ownership delle traduzioni.


<a id="ai-methodologies-5abcdfd0c8"></a>

## AI Methodologies Handbook

Fonte `wiki/memories/ai-methodologies.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "AI Methodologies Handbook"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "../../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# AI Methodologies Handbook

This file is a DRY local index for AI workflows in this module or theme.

## Canonical Sources

- [OpenViking Integration Guide](../../../../../../docs/openviking-integration.md)
- [AI Methodologies Integration](../../../../docs/project/ai-methodologies-integration.md)
- [Root Docs Index](../../index.md)

## Local Workflow

1. Read the local docs index before changing anything in this module or theme.
2. Update the relevant local docs file.
3. Update the local docs index (`README.md`, `index.md`, or `00-index.md`).
4. Only then index the docs folder with OpenViking.
5. Use BMAD for requirements, GSD for execution, and Ralph Loop for longer autonomous iterations.

## OpenViking Rule

Do not duplicate installation or runtime setup here. Keep operational details only in the canonical guide and use this file as a local routing document.


<a id="index-ea9abe25cb"></a>

## index

Fonte `wiki/memories/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
status: draft
~~~

</details>

# Lang Module - memories Index

## Purpose
Index for Lang module memories.

## On-Demand Loading

```bash
qmd search "Lang memories" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](..)

---
*Updated: 2026-05-11*


<a id="translation-study-guide-613259ee6a"></a>

## translation study guide

Fonte `wiki/procedures/translation-study-guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "translation study guide"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "translation study guide"
issues: []
discussions: []
name: translation-study-guide
description: Study guide for Laravel translation handling with spatie/laravel-translatable
metadata:
  type: procedure
  source: prompts/01.txt (migrated 2026-07-30)
  related_docs: []
status: draft
~~~

</details>

# Translation Study Guide: Laravel Lang Module

## Context
This module handles Laravel application translations. Translation errors have occurred in past development cycles, requiring deeper understanding of spatie/laravel-translatable.

## Study Resources

### Primary Reference
- **Spatie Laravel Translatable** (v6): https://spatie.be/docs/laravel-translatable/v6/introduction
- **GitHub Repository**: https://github.com/spatie/laravel-translatable

## Key Study Areas

1. **Model Setup**: How to configure translatable attributes on Eloquent models
2. **Data Structure**: Understanding translation storage (pivot table vs. JSON)
3. **Attribute Access**: Correct patterns for accessing translated fields
4. **Fallback Logic**: Handling missing translations and language fallbacks
5. **Query Filtering**: Scoping queries by language and translation content

## Discipline

- Study the documentation thoroughly before implementing translation features
- Pay attention to version-specific behaviors (this guide targets v6)
- Test translation queries and edge cases (missing translations, null values, language switching)

## Related Documentation
- Lang module README
- [Git Push Procedure](raccolta-strumenti.md#git-push-procedure-5491eaaf55)


<a id="index-2e6579d7e6"></a>

## lang: product

Fonte `wiki/product/_da-riconciliare/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "index"
issues: []
discussions: []
title: "lang: product"
module: lang
type: product
tags: [product, modules, lang]
created: 2026-08-24
updated: 2026-08-24
status: superseded
superseded_by: INDEX.md
~~~

</details>

# lang: product

Documentation for `lang` module categorized as **product**.

## Files

- [`INDEX.md`](raccolta-conoscenza-parte-f.md#index-2e6579d7e6)
- [`product-strategy.md`](raccolta-funzionalita-parte-d.md#product-strategy-cf7b020e8f)
- [`strategy.md`](raccolta-funzionalita-parte-d.md#strategy-1c10ef2578)

---
*Generated by Phase 2e wiki consolidation*


<a id="purpose-0b0fc3f7dd"></a>

## Lang: scopo del modulo e come raggiungerlo meglio

Fonte `wiki/product/purpose.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Lang: scopo del modulo e come raggiungerlo meglio"
type: concept
created: 2026-09-02
tags: [lang, purpose, traduzioni, label, filament, chiavi]
qmd: "lang scopo modulo traduzioni label placeholder helper text filament chiavi mancanti fallback"
updated: 2026-09-02
issues:
  # DA CREARE: `gh` non autenticato: mai numeri inventati.
  # gh issue create --repo provtv/module_lang_fila5 --title "<argomento del file>"
  - "https://github.com/provtv/module_lang_fila5/issues/"
discussions:
  # DA CREARE: vedi sopra.
  - "https://github.com/provtv/module_lang_fila5/discussions/"
status: superseded
superseded_by: ../purpose.md
~~~

</details>

# Lang: perche' esiste

## Lo scopo in una frase

**Lang tiene fuori dal codice ogni parola che un utente legge: nessuna etichetta si
scrive dentro una classe, si dichiara in un file di lingua.**

## L'evidenza

- `LangBase`, `TranslationFile`: i file di traduzione sono **gestibili**, non solo
  presenti su disco.
- 14 Action, 1 Widget, 62 file PHP: e **704 documenti** in `docs/`.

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
3. Nessuno puo' rivedere i testi senza toccare il codice: e in una PA i testi li
   rivede chi non programma.

E' anche il motivo per cui gli array di `getFormSchema()` sono **associativi**: la
chiave e' il ponte verso la traduzione. Rinominarla o passare a `array_values()` rompe
l'etichetta senza rompere il codice.

## Come raggiungerlo **meglio**

### 1. Una chiave mancante deve fallire in sviluppo e ripiegare in produzione

Oggi una chiave assente si manifesta come la chiave stessa stampata a video
(`ptv.scheda.fields.dal`). E' brutto ma non blocca: quindi arriva in produzione.

**Azione:** in ambiente di sviluppo e nei test, chiave mancante = eccezione. In
produzione, fallback leggibile. Il momento giusto per accorgersene e' quando si scrive
il campo.

### 2. Serve un comando che elenchi le chiavi mancanti e quelle orfane

**Azione:** `php artisan lang:audit {modulo}` che confronti le chiavi usate nel codice
con quelle definite, in entrambe le direzioni. Le orfane sono debito; le mancanti sono
bug visibili all'utente.

### 3. La struttura dei file di lingua e' una convenzione: va verificata

Il progetto ha una struttura attesa (per modulo, per risorsa, con `fields`, `actions`,
`navigation`). Se un modulo devia, le etichette non si risolvono e nessuno capisce
perche'.

**Azione:** un test che validi la forma dei file `lang/` di ogni modulo. E' la stessa
famiglia di guardie di `xot:check-accessor-twins`.

### 4. Italiano prima di tutto, ma le chiavi in inglese

Le chiavi e i nomi di file restano in inglese: e' la regola di naming del progetto -
mentre i valori sono in italiano, che e' la lingua dell'amministrazione. Confondere i
due piani produce chiavi come `scheda.campi.data_inizio`, che nessun modulo condiviso
puo' riusare.

### 5. 704 documenti per 62 file di codice

Come Xot, Notify, Activity e UI: `index.md` a una schermata, un canonico per argomento.
Questo modulo, che esiste per rendere le parole gestibili, e' quello che ne ha di piu'
fuori controllo.

## Confini: cosa **non** appartiene a Lang

- I **testi delle comunicazioni** verso i cittadini: Notify (sono template con dati,
  non etichette di interfaccia).
- La **localizzazione di numeri e date** nella logica: dominio.
- Le **classi base Filament**: Xot.

## Collegamenti

- `docs/wiki/rules/no-filament-labels.md`: il divieto e il perche'
- `docs/wiki/rules/filament-table-columns-array-keys.md`: chiavi associative


<a id="purpose-cdcef9b403"></a>

## Lang: scopo del modulo e come raggiungerlo meglio

Fonte `wiki/purpose.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Lang: scopo del modulo e come raggiungerlo meglio"
type: concept
status: active
created: 2026-09-02
tags: [lang, purpose, traduzioni, label, filament, chiavi]
qmd: "lang scopo modulo traduzioni label placeholder helper text filament chiavi mancanti fallback"
updated: 2026-09-02
issues:
  # DA CREARE: `gh` non autenticato: mai numeri inventati.
  # gh issue create --repo provtv/module_lang_fila5 --title "<argomento del file>"
  - "https://github.com/provtv/module_lang_fila5/issues/"
discussions:
  # DA CREARE: vedi sopra.
  - "https://github.com/provtv/module_lang_fila5/discussions/"
~~~

</details>

# Lang: perche' esiste

## Lo scopo in una frase

**Lang tiene fuori dal codice ogni parola che un utente legge: nessuna etichetta si
scrive dentro una classe, si dichiara in un file di lingua.**

## L'evidenza

- `LangBase`, `TranslationFile`: i file di traduzione sono **gestibili**, non solo
  presenti su disco.
- 14 Action, 1 Widget, 62 file PHP: e **704 documenti** in `docs/`.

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
3. Nessuno puo' rivedere i testi senza toccare il codice: e in una PA i testi li
   rivede chi non programma.

E' anche il motivo per cui gli array di `getFormSchema()` sono **associativi**: la
chiave e' il ponte verso la traduzione. Rinominarla o passare a `array_values()` rompe
l'etichetta senza rompere il codice.

## Come raggiungerlo **meglio**

### 1. Una chiave mancante deve fallire in sviluppo e ripiegare in produzione

Oggi una chiave assente si manifesta come la chiave stessa stampata a video
(`ptv.scheda.fields.dal`). E' brutto ma non blocca: quindi arriva in produzione.

**Azione:** in ambiente di sviluppo e nei test, chiave mancante = eccezione. In
produzione, fallback leggibile. Il momento giusto per accorgersene e' quando si scrive
il campo.

### 2. Serve un comando che elenchi le chiavi mancanti e quelle orfane

**Azione:** `php artisan lang:audit {modulo}` che confronti le chiavi usate nel codice
con quelle definite, in entrambe le direzioni. Le orfane sono debito; le mancanti sono
bug visibili all'utente.

### 3. La struttura dei file di lingua e' una convenzione: va verificata

Il progetto ha una struttura attesa (per modulo, per risorsa, con `fields`, `actions`,
`navigation`). Se un modulo devia, le etichette non si risolvono e nessuno capisce
perche'.

**Azione:** un test che validi la forma dei file `lang/` di ogni modulo. E' la stessa
famiglia di guardie di `xot:check-accessor-twins`.

### 4. Italiano prima di tutto, ma le chiavi in inglese

Le chiavi e i nomi di file restano in inglese: e' la regola di naming del progetto -
mentre i valori sono in italiano, che e' la lingua dell'amministrazione. Confondere i
due piani produce chiavi come `scheda.campi.data_inizio`, che nessun modulo condiviso
puo' riusare.

### 5. 704 documenti per 62 file di codice

Come Xot, Notify, Activity e UI: `index.md` a una schermata, un canonico per argomento.
Questo modulo, che esiste per rendere le parole gestibili, e' quello che ne ha di piu'
fuori controllo.

## Confini: cosa **non** appartiene a Lang

- I **testi delle comunicazioni** verso i cittadini: Notify (sono template con dati,
  non etichette di interfaccia).
- La **localizzazione di numeri e date** nella logica: dominio.
- Le **classi base Filament**: Xot.

## Collegamenti

- `docs/wiki/rules/no-filament-labels.md`: il divieto e il perche'
- `docs/wiki/rules/filament-table-columns-array-keys.md`: chiavi associative


<a id="readme-en-08ffe3d403"></a>

## 🌐 Lang: English presentation

Fonte `wiki/readme-en.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "🌐 Lang: English presentation"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
  - "../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# 🌐 Lang: English presentation

[![Domain-i18n](https://img.shields.io/badge/Domain-i18n-5E35B1.svg)](#)
[![Laravel 13](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![Current Platform](https://img.shields.io/badge/Platform-progetto corrente-008758.svg)](#)

> **Italian in UI, English in code.** Structured keys, no hardcoded `->label()`: i18n that scales across 20 modules.

---

## Why it exists

Centralizes translations and Filament/Livewire label conventions.

## Superpowers

- Cross-module LangServiceProvider
- Expanded label/placeholder/tooltip structure
- Multi-locale support
- Key sync and quality checks

## Certifications

| Certification | Status |
|---------------|--------|
| PHPStan level 10 | Project target |
| `declare(strict_types=1)` | On new PHP code |
| Filament 5 + XotBase | Enterprise admin |
| PHPUnit / Pest tests | Module suite |
| Wiki documentation | `docs/` folder |

## Join the team

Details matter: **every string in the right place**.

Frontoffice stack: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5**: see [STORY-133](../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).
Frontoffice stack: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5**: see [STORY-133](../../../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).

---

## Documentation

| Language | Link |
|----------|------|
| 🇮🇹 Presentation | [../README.md](../../README.md) |
| 🇬🇧 Business card | This file |
| 📚 Technical wiki | [./](..) |

---

**Module** `lang` · **Laraxot** · **Current Platform** · PHPStan 10 · Filament 5


<a id="binary-assets-5ccd04f2ec"></a>

## Asset binari

Fonte `wiki/reference/binary-assets.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Asset binari"
module: lang
type: integration
tags: [integrations, modules, lang]
created: 2026-08-24
updated: 2026-08-24
qmd: "asset binari lang"
status: superseded
superseded_by: ../binary-assets.md
~~~

</details>

# Asset binari

Gli asset binari sono file normali del repository.

Regole:
- non aggiungere filtri o backend di storage esterno in `.gitattributes`;
- non committare file pointer al posto del contenuto reale;
- se un asset manca, recuperare il binario originale e committarlo direttamente;
- prima del push verificare che immagini, font, archivi e PDF siano contenuti reali.


<a id="case-conflicts-930cd08b1b"></a>

## Case-Insensitive File Conflicts

Fonte `wiki/reference/case-conflicts.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Case-Insensitive File Conflicts"
type: alias
status: superseded
canonical: "wiki/reference/cases.md"
qmd: "case-conflicts alias superseded"
~~~

</details>

# Case-Insensitive File Conflicts

Documento identico al canonico: [cases.md](raccolta-conoscenza-parte-f.md#cases-7268c8eb89).

Canonico: `laravel/Modules/Lang/docs/wiki/reference/cases.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="case-sensitivity-647850d90f"></a>

## Case Sensitivity Rules - Lang Module

Fonte `wiki/reference/case-sensitivity.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Case Sensitivity Rules - Lang Module"
module: "Lang"
type: concept
tags: [filament4, migration]
created: 2026-07-14
updated: 2026-07-14
qmd: "filament4 migration"
related:
  - "../../italian-text-refined-audit-report.md"
status: superseded
superseded_by: ../../case-sensitivity.md
~~~

</details>

# Case Sensitivity Rules - Lang Module

## Problema / Problem

**NON possono esistere file con lo stesso nome che differiscono solo per maiuscole/minuscole nella stessa directory.**

Riferimento completo: [Xot Module Case Sensitivity Rules](../../xot/docs/case-sensitivity-rules.md)

## File/Directory Rimossi da Lang Module

I seguenti file/directory sono stati eliminati perché violavano le regole:

```
✗ Removed: database/Migrations/ (entire directory)
✓ Kept:    database/migrations/
```

## Convenzioni

### Directory Structure
- **Formato**: lowercase
- **Esempio**: `database/migrations/`
- ❌ **Errato**: `database/Migrations/`, `Database/Migrations/`

### Motivazione

Laravel usa la convenzione `database/migrations/` (lowercase) per:
1. Compatibilità con filesystem Unix/Linux
2. Standard della community
3. Compatibilità con Artisan commands (`php artisan make:migration`)

## Update Log

- **[DATE]**: Removed `database/Migrations/` uppercase directory


<a id="case-variant-collisions-55d9288471"></a>

## Collisioni di nome per sola differenza di maiuscole

Fonte `wiki/reference/case-variant-collisions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
bmad: true
module: Lang
title: "Collisioni di nome per sola differenza di maiuscole"
type: note
updated: 2026-10-08
tags: [docs, lang, wiki]
qmd: "collisioni di nome per sola differenza di maiuscole lang"
status: superseded
superseded_by: ../../case-variant-collisions.md
~~~

</details>

# Collisioni di nome per sola differenza di maiuscole

**Misurato**: 2026-08-31
**Regola violata**: `no-case-variations`, `case_sensitive_naming_critical`
**Quadro generale**: [Modules/Xot/docs/stato-qualita-progetto-2026-08-31.md](../../Xot/docs/stato-qualita-progetto-2026-08-31.md)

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
Modules/Lang/tests/Unit/Actions/GetAllTranslationActionTest.php

Modules/Lang/tests/unit/actions/GetTransPathActionTest.php
Modules/Lang/tests/Unit/Actions/GetTransPathActionTest.php

Modules/Lang/tests/unit/actions/LangActionsCoverageTest.php
Modules/Lang/tests/Unit/Actions/LangActionsCoverageTest.php

Modules/Lang/tests/unit/actions/ReadTranslationFileActionTest.php
Modules/Lang/tests/Unit/Actions/ReadTranslationFileActionTest.php

Modules/Lang/tests/unit/actions/SaveTransActionTest.php
Modules/Lang/tests/Unit/Actions/SaveTransActionTest.php

Modules/Lang/tests/unit/actions/TransArrayActionTest.php
Modules/Lang/tests/Unit/Actions/TransArrayActionTest.php

Modules/Lang/tests/unit/actions/TransCollectionActionTest.php
Modules/Lang/tests/Unit/Actions/TransCollectionActionTest.php

Modules/Lang/tests/unit/models/BaseModelLangTest.php
Modules/Lang/tests/Unit/Models/BaseModelLangTest.php

Modules/Lang/tests/unit/models/BaseModelTest.php
Modules/Lang/tests/Unit/Models/BaseModelTest.php

Modules/Lang/tests/unit/models/BaseMorphPivotTest.php
Modules/Lang/tests/Unit/Models/BaseMorphPivotTest.php

Modules/Lang/tests/unit/models/PostTest.php
Modules/Lang/tests/Unit/Models/PostTest.php

Modules/Lang/tests/unit/models/TranslationFileTest.php
Modules/Lang/tests/Unit/Models/TranslationFileTest.php

Modules/Lang/tests/unit/models/TranslationTest.php
Modules/Lang/tests/Unit/Models/TranslationTest.php

Modules/Lang/tests/unit/providers/LangServiceProviderTest.php
Modules/Lang/tests/Unit/Providers/LangServiceProviderTest.php
```

## Come si chiude

1. Per ogni coppia divergente, confrontare il contenuto e decidere quale versione
   sopravvive; portare in quella le parti utili dell'altra.
2. Rinominare in avanti verso la forma PSR-4 (`Fixtures/`, `Unit/`, `Feature/`,
   `DataObjects/`, `Config/`, `Providers/`).
3. Rimuovere la variante superflua.
4. Verificare che il conteggio del comando qui sopra sia sceso a zero.

Serve un test che impedisca la ricomparsa del difetto: senza, il conteggio torna a
crescere. Vedi il punto 4 del quadro generale.


<a id="cases-7268c8eb89"></a>

## Case-Insensitive File Conflicts

Fonte `wiki/reference/cases.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Case-Insensitive File Conflicts"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "../../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Case-Insensitive File Conflicts

Nel modulo `Lang` sono presenti i seguenti duplicati con differenze solo di maiuscole/minuscole:

- `Modules/Lang/docs`: `LOCALE_MANAGEMENT.md`, `locale_management.md`
- `Modules/Lang/docs`: `QUICK_REFERENCE.md`, `quick_reference.md`
- `Modules/Lang/docs`: `TRANSLATION_STRATEGIES.md`, `translation_strategies.md`
- `Modules/Lang/docs`: `TRANSLATION_PROCESS.md`, `translation_process.md`
- `Modules/Lang/docs`: `MCAMARA_IMPLEMENTATION_GUIDE.md`, `mcamara_implementation_guide.md`
- `Modules/Lang/docs/translations`: `README.it.md`, `readme.it.md`
- `Modules/Lang/docs/translations`: `README.es.md`, `readme.es.md`

È necessario mantenere una sola variante per ogni file (ad esempio quella con il prefisso maiuscolo già utilizzato per altri documenti globali) e rimuovere la duplicazione.


<a id="cms-link-7de4ef3d1f"></a>

## Collegamento al Modulo Cms

Fonte `wiki/reference/cms-link.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Collegamento al Modulo Cms"
module: "Lang"
type: concept
tags: [lang, service, helper, text]
created: 2026-07-14
updated: 2026-07-14
qmd: "lang service helper text fix"
related:
  - "../../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Collegamento al Modulo Cms

Questo documento descrive le relazioni e i collegamenti tra il modulo Lang e il modulo Cms per quanto riguarda le traduzioni e l'internazionalizzazione.

## Traduzioni nei Componenti Filament

Il modulo Lang fornisce il sistema di traduzione utilizzato dal modulo Cms nei suoi componenti Filament. È fondamentale seguire le [regole per le traduzioni in Filament](raccolta-interfaccia.md#filament-translations-75ae805fd0) quando si lavora con i componenti nel modulo Cms.

## Convenzioni di Namespace e Struttura

Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../Cms/project_docs/convenzioni-namespace-filament.md) che si integrano con il sistema di traduzioni di questo modulo.
Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../Cms/project_docs/convenzioni-namespace-filament.md) che si integrano con il sistema di traduzioni di questo modulo.
Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../Cms/project_docs/convenzioni-namespace-filament.md) che si integrano con il sistema di traduzioni di questo modulo.

## Punti di Integrazione

- **LangServiceProvider**: Gestisce automaticamente le etichette dei componenti Filament nel modulo Cms
- **File di traduzione**: I file di traduzione in `Modules/Cms/lang/<lingua>/` seguono la struttura definita da questo modulo
- **AutoLabelAction**: Applicata automaticamente ai componenti Filament nel modulo Cms

## Collegamenti Bidirezionali

- [Convenzioni Namespace Filament](../../Cms/project_docs/convenzioni-namespace-filament.md)
- [Lang Link nel modulo Cms](raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
- [Convenzioni Namespace Filament](../../Cms/project_docs/convenzioni-namespace-filament.md)
- [Lang Link nel modulo Cms](raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
- [Convenzioni Namespace Filament](../../Cms/project_docs/convenzioni-namespace-filament.md)
- [Lang Link nel modulo Cms](raccolta-funzionalita-parte-a.md#lang-link-321cd99265)

---

### Nota Importante
Quando aggiungi nuovi componenti Filament nel modulo Cms, ricorda di:
1. NON utilizzare mai `->label()` direttamente
2. Aggiungere le traduzioni appropriate nei file di lingua
3. Mantenere aggiornata la documentazione in entrambi i moduli

## Collegamenti tra versioni di cms-link.md
* [cms-link.md](../../../Xot/project_docs/cms-link.md)
* [cms-link.md](../../../User/project_docs/cms-link.md)
* [cms-link.md](../../../UI/project_docs/cms-link.md)
* [cms-link.md](../../../Lang/project_docs/cms-link.md)
# Collegamento al Modulo Cms

Questo documento descrive le relazioni e i collegamenti tra il modulo Lang e il modulo Cms per quanto riguarda le traduzioni e l'internazionalizzazione.

## Traduzioni nei Componenti Filament

Il modulo Lang fornisce il sistema di traduzione utilizzato dal modulo Cms nei suoi componenti Filament. È fondamentale seguire le [regole per le traduzioni in Filament](raccolta-interfaccia.md#filament-translations-75ae805fd0) quando si lavora con i componenti nel modulo Cms.

## Convenzioni di Namespace e Struttura

Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-a.md#convenzioni-namespace-filament-24fe25af78) che si integrano con il sistema di traduzioni di questo modulo.
Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-a.md#convenzioni-namespace-filament-24fe25af78) che si integrano con il sistema di traduzioni di questo modulo.
Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-a.md#convenzioni-namespace-filament-24fe25af78) che si integrano con il sistema di traduzioni di questo modulo.

## Punti di Integrazione

- **LangServiceProvider**: Gestisce automaticamente le etichette dei componenti Filament nel modulo Cms
- **File di traduzione**: I file di traduzione in `Modules/Cms/lang/<lingua>/` seguono la struttura definita da questo modulo
- **AutoLabelAction**: Applicata automaticamente ai componenti Filament nel modulo Cms

## Collegamenti Bidirezionali

- [Convenzioni Namespace Filament](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-a.md#convenzioni-namespace-filament-24fe25af78)
- [Lang Link nel modulo Cms](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-c.md#lang-link-321cd99265)
- [Convenzioni Namespace Filament](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-a.md#convenzioni-namespace-filament-24fe25af78)
- [Lang Link nel modulo Cms](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-c.md#lang-link-321cd99265)
- [Convenzioni Namespace Filament](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-a.md#convenzioni-namespace-filament-24fe25af78)
- [Lang Link nel modulo Cms](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-c.md#lang-link-321cd99265)

---

### Nota Importante
Quando aggiungi nuovi componenti Filament nel modulo Cms, ricorda di:
1. NON utilizzare mai `->label()` direttamente
2. Aggiungere le traduzioni appropriate nei file di lingua
3. Mantenere aggiornata la documentazione in entrambi i moduli

## Collegamenti tra versioni di cms-link.md
* [cms-link.md](../../../Xot/docs/cms-link.md)
* [cms-link.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#cms-link-c6270110ba)
* [cms-link.md](../../../UI/docs/cms-link.md)
* [cms-link.md](raccolta-funzionalita.md#cms-link-c6270110ba)
* [cms-link.md](raccolta-funzionalita.md#cms-link-c6270110ba)
* [cms-link.md](raccolta-funzionalita.md#cms-link-c6270110ba)
* [cms-link.md](raccolta-funzionalita.md#cms-link-c6270110ba)
* [cms-link.md](raccolta-funzionalita.md#cms-link-c6270110ba)


<a id="common-translations-819b2b2b1a"></a>

## Errori comuni nei file di traduzione

Fonte `wiki/reference/common-translations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Errori comuni nei file di traduzione"
module: "Lang"
type: concept
tags: [REDUNDANCY, ANALYSIS]
created: 2026-07-14
updated: 2026-07-14
qmd: "redundancy analysis"
related:
  - "../../italian-text-refined-audit-report.md"
status: superseded
superseded_by: ../../common-translations.md
~~~

</details>

# Errori comuni nei file di traduzione

## Errori di sintassi

### Parentesi mancanti in array annidati

Un errore comune nei file di traduzione è la mancanza di parentesi chiuse negli array annidati. Questo tipo di errore causa un `ParseError` che blocca l'intera applicazione.

**Esempio di errore**:
```php
'azione_esempio' =>
array (
  'label' => 'Etichetta azione',
'altra_azione' => // Manca la parentesi chiusa e la virgola dell'array precedente
```

**Correzione**:
```php
'azione_esempio' =>
array (
  'label' => 'Etichetta azione',
), // Aggiunta parentesi chiusa e virgola
'altra_azione' =>
```

### Virgole in eccesso o mancanti

Le virgole mancanti tra gli elementi di un array o le virgole in eccesso alla fine dell'ultimo elemento possono causare errori di sintassi.

**Esempio di errore**:
```php
'campo1' => 'valore1'
'campo2' => 'valore2' // Manca la virgola dopo 'valore1'
```

**Correzione**:
```php
'campo1' => 'valore1',
'campo2' => 'valore2'
```

## Pattern e best practices

### Pattern da seguire

1. **Struttura chiara e indentazione coerente**:
   ```php
   'azione' => [
       'label' => 'Etichetta',
       'tooltip' => 'Descrizione tooltip',
   ],
   ```

2. **Utilizzare la sintassi breve degli array** (quando possibile):
   ```php
   'azioni' => [
       'crea' => [
           'label' => 'Crea nuovo',
       ],
   ],
   ```

3. **Aggiungere commenti per blocchi complessi**:
   ```php
   // Azioni per la gestione degli utenti
   'user_actions' => [
       // ...
   ],
   ```

### Anti-pattern da evitare

1. **Evitare stringhe hardcoded per le etichette**:
   ```php
   // NO: Etichetta hardcoded nel codice
   ->label('Crea nuovo')

   // SI: Riferimento alla traduzione
   ->label(__('lang_service.actions.create.label'))
   ```

2. **Evitare di mischiare stili di array**:
   ```php
   // NO: Mischiare stili array()
   'azioni' => array(
       'crea' => [
           'label' => 'Crea',
       ],
   ),

   // SI: Mantenere lo stesso stile
   'azioni' => array(
       'crea' => array(
           'label' => 'Crea',
       ),
   ),
   ```

3. **Non lasciare etichette non tradotte**:
   ```php
   // NO: Lasciare chiavi non tradotte
   'import_valutatori_' => [
       'label' => 'import_valutatori_',
   ],

   // SI: Tradurre tutte le etichette
   'import_valutatori' => [
       'label' => 'Importa valutatori',
   ],
   ```

## Controlli preventivi

Per evitare errori nei file di traduzione:

1. Utilizzare un editor con evidenziazione della sintassi PHP
2. Verificare sempre la corretta chiusura delle parentesi
3. Eseguire una validazione della sintassi PHP prima del commit:
   ```bash
   php -l Modules/Lang/lang/it/lang_service.php
   ```
4. Considerare l'uso di strumenti automatici per la formattazione

## Collegamenti alla documentazione correlata

- [Regole generali per i file di traduzione](/laravel/modules/xot/docs/translation_rules.md)
- [Documentazione principale sulle traduzioni](/docs/translation_rules.md)


<a id="translation-fallbacks-653557e9bc"></a>

## Chaos Monkey Translation Fallbacks (Lang)

Fonte `wiki/reference/translation-fallbacks.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Chaos Monkey Translation Fallbacks (Lang)"
module: "Lang"
type: concept
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
related:
  - "../../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Chaos Monkey Translation Fallbacks (Lang)

## Obiettivo
Evitare degrado funzionale quando Chaos Monkey altera file traduzione, chiavi o namespace.

## Rischi Ricorrenti
- Chiavi strutturate convertite in flat keys.
- Nodi obbligatori vuoti (`navigation`, `fields`, `actions`).
- Namespace tema errato (`meetup::` invece di `pub_theme::`).
- Override manuale con `->label()` che maschera il problema.

## Contromisure Immediate
1. Ripristinare struttura multilivello del file lingua.
2. Garantire nodi obbligatori valorizzati.
3. Verificare naming file componente (`register.php`, `event.php`, ecc.).
4. Eliminare label/placeholder/helperText manuali.
5. Validare fallback locale su lingua primaria (`it` dove previsto).

## Smoke Test
- Form Filament con etichette auto-generate.
- Pagine tema con `pub_theme::`.
- Pagine frontoffice localizzate con URL corretti.

## Comandi
```bash
php artisan optimize:clear
php artisan test --filter=Lang --compact
./vendor/bin/phpstan analyze Modules/Lang --level=10
```


<a id="resource-table-columns-05dd232eca"></a>

## resource table columns

Fonte `wiki/resource-table-columns.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "resource table columns"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "resource table columns"
issues: []
discussions: []
status: draft
~~~

</details>

# Colonne delle Resource: verifica 2026-09-10

## Evidenze e decisioni

TranslationFile usa Sushi: getRows produce id, key, name, path, content; nessuna data di creazione. Distinguere file omonimi mediante key e path.

## Contratto e verifica

Ogni getTableColumns restituisce array<string, Column>. Le colonne primarie supportano lettura e ricerca; metadati tecnici restano selezionabili. Nessun campo aggiunto senza evidenza nel modello e nello schema/produttore Sushi. QMD search tentato prima delle modifiche: indisponibile per incompatibilità ABI better-sqlite3 (127/147); consultati direttamente sorgenti e documentazione.


<a id="case-sensitivity-rules-d47ca08baa"></a>

## Case Sensitivity Rules - Lang Module

Fonte `wiki/rules/case-sensitivity-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Case Sensitivity Rules - Lang Module"
module: "Lang"
type: rule
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
related:
  - "../../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Case Sensitivity Rules - Lang Module

## Problema / Problem

**NON possono esistere file con lo stesso nome che differiscono solo per maiuscole/minuscole nella stessa directory.**

Riferimento completo: [Xot Module Case Sensitivity Rules](../../xot/docs/case-sensitivity-rules.md)

## File/Directory Rimossi da Lang Module

I seguenti file/directory sono stati eliminati perché violavano le regole:

```
✗ Removed: database/Migrations/ (entire directory)
✗ Removed: database/migrations/Migrations/ (nested anti-pattern: 2026-07-01)
✓ Kept:    database/migrations/ (flat, solo file .php)
```

Dettaglio incidente e verifica: [wiki/concepts/migration-path-canonical.md](raccolta-architettura.md#migration-path-canonical-44ac5f43c5).

## Convenzioni

### Directory Structure
- **Formato**: lowercase
- **Esempio**: `database/migrations/`
- ❌ **Errato**: `database/Migrations/`, `Database/Migrations/`, `database/migrations/Migrations/`

### Motivazione

Laravel usa la convenzione `database/migrations/` (lowercase) per:
1. Compatibilità con filesystem Unix/Linux
2. Standard della community
3. Compatibilità con Artisan commands (`php artisan make:migration`)

## Update Log

- **2025-11-04**: Removed `database/Migrations/` uppercase directory
- **2026-07-01**: Removed nested `database/migrations/Migrations/` (reintroduced per errore automazione in `f840e0cc0`; fix `247054abb`)


<a id="index-fb08723a83"></a>

## Rules Index

Fonte `wiki/rules/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rules Index"
type: "index"
tags: [rules, lang, translations, localization]
module: "Lang"
created: 2026-05-12
updated: 2026-06-12
qmd: "Lang rules translation governance factory auto increment id pest sqlite"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/345"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
status: superseded
superseded_by: INDEX.md
~~~

</details>

# Rules: Lang Module Wiki

> Regole ricorrenti del modulo Lang. Load on-demand.

## Available Rules
- [context-overflow-prevention](../../../../../../docs/wiki/rules/context-overflow-prevention.md): prevenzione 262K token overflow; file vietati; tool output compression

- [translation-key-governance](raccolta-conoscenza-parte-f.md#translation-key-governance-bd149a4360): ownership delle chiavi, struttura semantica e divieto di `->label()`/stringhe inline
- [translation-factory-auto-increment-id](raccolta-conoscenza-parte-f.md#translation-factory-auto-increment-id-77057f93d9): factory Lang: non impostare `id` manuale su colonne auto-increment
- [laravel12-lang-path-rule](raccolta-conoscenza-parte-a.md#laravel12-lang-path-rule-fc6a31d3bd): il path canonico resta `lang/` e non `resources/lang/`
- [schema-conventions](../../../../../../docs/wiki/rules/schema-conventions.md): convenzioni globali per label e traduzioni gestite da `LangServiceProvider`
- [filament-rules-summary](../../../../../../docs/wiki/rules/filament-rules-summary.md): guardrail Filament che impattano anche il modulo Lang

## Usage

```bash
qmd search "Lang module rule translation key" --limit 5
```

---

**Upstream:** [Root Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)


<a id="translation-factory-auto-increment-id-77057f93d9"></a>

## Translation factory: auto-increment id

Fonte `wiki/rules/translation-factory-auto-increment-id.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Translation factory: auto-increment id"
type: rule
module: Lang
tags: [lang, pest, factory, sqlite, auto-increment]
created: 2026-06-12
updated: 2026-06-12
qmd: "Lang TranslationFactory auto increment id sqlite unique constraint randomNumber factory"
issues:
  - "https://github.com/laraxot/platform/issues/345"
discussions:
  - "https://github.com/laraxot/platform/discussions/273"
related:
  - ../../../../../docs/wiki/rules/testing-modules-pest.md
  - ../../../../../docs/wiki/bmad/architecture-phpunit-central-config.md
  - ../../../../../../docs/wiki/rules/testing-modules-pest.md
  - ../../../../../../docs/wiki/bmad/architecture-phpunit-central-config.md
status: draft
~~~

</details>

# Translation factory: auto-increment id

## Regola

`translations.id` e' creato con `$table->id()`, quindi `TranslationFactory` non deve valorizzare manualmente `id`.

Vietato:

```php
'id' => fake()->randomNumber(5),
```

Corretto: lasciare che sqlite/mysql assegnino l'id auto-increment.

## Perche'

Durante i run Pest coverage di STORY-345, `TranslationFactory` ha generato un `id` gia' presente nel database condiviso `database.sqlite`, causando:

```text
UNIQUE constraint failed: translations.id
```

Il problema non appartiene a PHPUnit/Pest: e' una factory che contraddice lo schema.

## Checklist

- Se la migration usa `$table->id()`, la factory non imposta `id`.
- Se serve un id specifico in un test, passarlo esplicitamente solo in quel test e garantire isolamento.
- Le factory devono produrre dati ripetibili senza dipendere da collisioni probabilistiche.

## Verifica

```bash
cd laravel
./vendor/bin/pest Modules/Lang/tests/ --configuration phpunit.xml --coverage --coverage-filter=Modules/Lang/app --only-summary-for-coverage-text --colors=never --compact
```


<a id="translation-key-governance-bd149a4360"></a>

## Translation Key Governance

Fonte `wiki/rules/translation-key-governance.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "translation key governance"
issues: []
discussions: []
title: "Translation Key Governance"
type: "rule"
tags: [translations, lang, filament, governance]
module: "Lang"
created: 2026-05-12
updated: 2026-10-22
status: draft
~~~

</details>

# Translation Key Governance

<!--
Harness: qmd + BMAD + agent wiki (Lang rules). Cambia comportamento agenti:
no stringhe FO hardcoded, no ->label(), owner vs pub_theme. File già
canone governance; aggiornamento FO/multilingua. User: «ricordati che il
sito e' in multilingua e le chiavi delle traduzioni seguono delle
convenzioni , fa tutto con bmad + second brain + filament blueprint».
-->

## Regola

Nel progetto Laraxot le traduzioni devono restare:

- nel modulo owner della business logic (`Modules/<Modulo>/lang/<locale>/`)
- chrome FO del tema in `Themes/<Tema>/lang/<locale>/` via `pub_theme::`
- sotto `lang/{locale}/...`, non `resources/lang/...`
- richiamate con chiavi semantiche, non con frasi inline
- presenti per `it`, `en`, `de`, `es` (fallback Laravel se manca una locale)

## Conseguenze operative

- **mai** usare frasi complete come chiavi di traduzione
- **mai** usare `->label()` come sorgente primaria delle label Filament
- **mai** stringhe UI hardcoded nei Blade FO (né italiano né altre lingue)
- le label devono essere risolte dal `LangServiceProvider` e dai file lingua
- se una funzionalita' appartiene a un modulo, la copy deve vivere nel modulo, non nel tema
- breadcrumb/nav/cta tema: `pub_theme::navigation.*` / `pub_theme::header.*.label`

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

- [laravel12-lang-path-rule](raccolta-conoscenza-parte-a.md#laravel12-lang-path-rule-fc6a31d3bd)
- [schema-conventions](../../../../../../docs/wiki/rules/schema-conventions.md)
- [filament-rules-summary](../../../../../../docs/wiki/rules/filament-rules-summary.md)
- FO chrome + URL: [frontoffice-link-conventions](../../../../Fixcity/docs/frontoffice-link-conventions.md)


<a id="schema-ea76a1bc83"></a>

## Wiki Schema

Fonte `wiki/schema.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
updated: 2026-09-26
qmd: "schema"
issues: []
discussions: []
title: Wiki Schema
description: Schema e convenzioni per la manutenzione della wiki
tags:
  - schema
  - conventions
  - llm-instructions
created: 2026-04-15
status: draft
~~~

</details>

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
