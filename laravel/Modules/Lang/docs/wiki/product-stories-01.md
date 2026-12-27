# product-stories-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/bmad/00-index.md`

---
title: "Indice BMAD — Lang"
type: index
status: active
updated: 2026-11-16
module: Lang
qmd: "indice BMAD Lang audit purpose piano stories"
---

# Indice BMAD — Lang

- [Purpose](product-stories-01.md)
- [Audit](product-stories-01.md)
- [Audit dettagliato](product-stories-01.md)
- [Architettura](product-stories-01.md)
- [Decision log](product-stories-01.md)
- [Epics](product-stories-01.md)
- [Brainstorming](product-stories-01.md)
- [Piano di miglioramento](product-stories-01.md)
- [ECC audit](domain-03.md)
- [Story audit modulo](product-stories-03.md)
- [ECC](domain-03.md)
- [Purpose root](domain-05.md)


---

## Fonte: `docs/bmad/README.md`

---
title: "Lang — Documentazione BMAD"
type: note
tags: [documentation, bmad, lang]
created: 2026-10-06
updated: 2026-12-03
module: Lang
bmad: true
qmd: "Lang BMAD docs readme indice struttura architettura stories epics decision log wiki"
issues: []
discussions: []
---

# Lang — documentazione BMAD

Questa cartella contiene la documentazione con metodo BMAD del modulo Lang:
sistema completo di gestione di traduzioni e localizzazione per applicazioni
Laravel.

Punto di ingresso per il contenuto tecnico verificato:
[architecture.md](product-stories-01.md). Scopo del modulo:
[purpose.md](product-stories-01.md). Indice della cartella:
[00-index.md](product-stories-01.md) e [index.md](product-stories-01.md).

## Struttura

`bmad/` — architettura e decisioni:

```
bmad/
├── README.md                     # questo file
├── 00-index.md, index.md         # indici della cartella
├── architecture.md               # architettura verificata sul codice
├── architecture/                 # specifiche e regole di progetto
│   ├── core-architecture.md
│   ├── api-reference.md
│   ├── rules.md
│   ├── structure.md
│   ├── module-boundary.md
│   ├── module-architecture-legacy.md
│   ├── autolabel-flow-complete.md
│   ├── translation-structure-expanded.md
│   └── translation-field-structure-complete.md
├── audits/                       # audit del modulo (lang-audit.md)
├── stories/                      # story BMAD
├── epics/                        # roadmap per epic
├── brainstorming/                # artefatti di brainstorming
├── bugfix/                       # analisi e correzioni
├── decision-log.md               # storico delle decisioni
├── analysis-results.md           # risultati delle analisi
├── code-quality-report.md        # quality gate
├── code-quality-improvement-report.md
├── code-redundancy-audit.md
├── coverage.md
├── database-model-coverage.md
└── bottlenecks.md
```

La base di conoscenza non sta qui ma un livello sopra, in
[`docs/wiki/`](domain-07.md), con fra le altre `how-to/` (guide pratiche:
cambio lingua, traduzioni automatiche…), `reference/` (pattern di lingua:
case sensitivity, errori di traduzione tipici…), `rules/` (vincoli locali),
`memories/` (protocolli per gli agenti: confidence, edit discipline,
metodologie AI), `product/`, `overviews/`, `concepts/`.

## Da dove partire

1. **Capire il modulo:** [00-index.md](product-stories-01.md) e
   [purpose.md](product-stories-01.md).
2. **Architettura:** [architecture.md](product-stories-01.md) — è la versione
   verificata sul codice; `architecture/core-architecture.md` e
   `architecture/module-architecture-legacy.md` sono materiale di progetto più
   vecchio e vanno letti dopo, non prima.
3. **Come si implementa:** `../wiki/how-to/`.
4. **Pattern e terminologia:** `../wiki/reference/` e `../wiki/concepts/`.
5. **Versione inglese della panoramica:** [readme-en.md](domain-05.md).

## Stato del consolidamento

Riordino del 2026-10-06: rimossi 13 file duplicati (varianti di caso, versioni
superate), riorganizzati 37 file orfani nella struttura BMAD, ripulite le
cartelle legacy — 87 artefatti documentati, zero orfani al termine di quella
passata.

Il 2026-12-03 sono state fuse le ultime due coppie di questa cartella che
differivano solo per maiuscole (`ARCHITECTURE.md`/`architecture.md` e
`README.md`/`readme.md`): due file tracciati che differiscono solo per il caso
rendono il repository non clonabile su macOS e Windows
([convenzione-file-md-rule.md](../../../../../docs/rules/convenzione-file-md-rule.md)).
Nella cartella restano altre coppie con la variante a underscore
(`advanced-language-switching.md`/`advanced_language_switching.md`,
`automatic-translations.md`/`automatic_translations.md`,
`cms-link.md`/`cms_link.md`), che non sono collisioni di caso ma restano
duplicati da riconciliare.


---

## Fonte: `docs/bmad/architecture/core-architecture.md`

---
title: "Architectural Rules & Guidelines"
module: "Lang"
type: concept
tags: [REDUNDANCY, ANALYSIS]
created: 2026-07-14
updated: 2026-07-14
qmd: "redundancy analysis"
related:
  - "./italian-text-refined-audit-report.md"
---
# Architectural Rules & Guidelines

This module adheres to the **Laraxot Architecture** and **Super Cow Methodology**.

For strict coding standards, Filament extension rules, and PHPStan guidelines, please refer to the central documentation in the **Xot Module**:

-   [Super Cow Methodology](../../xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../xot/docs/filament_extension_rules.md)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.

## Collegamenti correlati
- [Composer merge plugin](composer-merge-plugin.md)

## Componenti core (da `ARCHITECTURE.md`, fuso 2026-10-05)

**Models:** `BaseModelLang`, `LanguageLine`, `Translation`.
**Actions:** `SyncTranslationsAction`, `ValidateTranslationsAction`.
**Filament Resources:** `LangResource` — main admin resource.

**Database Schema:** `lang_table` — tabella primaria con colonne standard Laravel (id, timestamps).

**Design Decisions:** XotBaseModel (base coerente), Filament v5 (admin standard), Laravel Queues (background per operazioni pesanti).

**Integration Points:** dipende da Xot; usato da Activity, Notify (logging).

**Quality Gates:** PHPStan L10 / PHPMD / Pest — vedi report qualità nel modulo.


---

## Fonte: `docs/bmad/architecture/module-architecture-legacy.md`

---
qmd: "lang bmad architecture module architecture legacy md"
title: "Lang Module Architecture"
type: architecture
tags: [module, architecture, lang]
created: 2026-08-04
updated: 2026-08-04
---
# Lang Module — Architecture

## Purpose
Translation and localization management module

## Core Components

**Models:**
- `BaseModelLang` —
- `LanguageLine` —
- `Translation` —

**Actions:**
- `SyncTranslationsAction` —
- `ValidateTranslationsAction` —

**Filament Resources:**
- `LangResource` — Main admin resource

## Database Schema
- `lang_table` — Primary table with standard Laravel columns (id, timestamps)

## Design Decisions
| Decision | Rationale |
|----------|-----------|
| XotBaseModel | Consistent base across all modules |
| Filament v5 | Standard admin interface |
| Laravel Queues | Background processing for heavy operations |

## Integration Points
**Depends On:** Xot
**Depended On By:** Activity, Notify (logging)

## Quality Gates
- **PHPStan L10**: Pending execution
- **PHPMD**: Pending analysis
- **Test Coverage**: Needs Pest test suite


---

## Fonte: `docs/bmad/architecture/module-boundary.md`

---
title: "Lang — architettura BMAD"
type: architecture
status: active
module: Lang
created: 2026-09-28
updated: 2026-09-28
qmd: "Lang architettura confini componenti PHP Laravel Filament"
---
# Lang — architettura

## Scopo osservato

Gestione localizzazione e traduzioni. Scheda derivata da `module.json`, struttura `app/` e conteggi del repository; non sostituisce decisioni architetturali non ancora approvate.

## Inventario verificato

- PHP in `app/`: 64 file.
- Test PHP in `tests/`: 62 file.
- Aree applicative: `Enums`, `Http`, `Filament`, `Services`, `Models`, `Console`, `Actions`, `Providers`, `View`, `Casts`, `Datas`, `App`, `Adapters`, `Phpstan`.
- Persistenza: `database/factories`, `database/migrations`, `database/seeders` presenti.

## Confini

Il modulo espone risorse, azioni e contratti verso i consumatori; la logica di dominio deve restare nelle Action e nei modelli del modulo. Le dipendenze verso Xot, User, Tenant e UI vanno verificate tramite namespace/import reali prima di ogni estensione.

## Decisioni da confermare

1. API pubblica e invarianti.
2. Flussi che richiedono transazioni, autorizzazione e audit.
3. Copertura Pest rappresentativa.
4. Integrazioni esterne obbligatorie od opzionali.

## Gate

PHPStan level max con `laravel/phpstan.neon` immutabile, Pint, Pest nello scope e verifica dei marker di merge. Ogni modifica deve avere lock e story BMAD.



---

## Fonte: `docs/bmad/architecture-variante-del-modulo.md`

---
status: active
qmd: "lang bmad architecture md"
title: "Lang Module Architecture"
type: architecture
tags: [module, architecture, lang]
created: 2026-08-04
updated: 2026-08-04
---

> **Variante arrivata con la sincronizzazione del modulo, non riconciliata.** Collide per maiuscole con `architecture.md` (stessa cartella) e il contenuto e' diverso, quindi non e' stata fusa: rinominata, nulla e' stato perso. Chi cura il modulo decide cosa tenere (story 1810, voce 1206).

# Lang Module — Architecture

## Purpose
Translation and localization management module

## Core Components

**Models:**
- `BaseModelLang` —
- `LanguageLine` —
- `Translation` —

**Actions:**
- `SyncTranslationsAction` —
- `ValidateTranslationsAction` —

**Filament Resources:**
- `LangResource` — Main admin resource

## Database Schema
- `lang_table` — Primary table with standard Laravel columns (id, timestamps)

## Design Decisions
| Decision | Rationale |
|----------|-----------|
| XotBaseModel | Consistent base across all modules |
| Filament v5 | Standard admin interface |
| Laravel Queues | Background processing for heavy operations |

## Integration Points
**Depends On:** Xot
**Depended On By:** Activity, Notify (logging)

## Quality Gates
- **PHPStan L10**: Pending execution
- **PHPMD**: Pending analysis
- **Test Coverage**: Needs Pest test suite


---

## Fonte: `docs/bmad/architecture.md`

---
title: "Architettura — Lang"
type: architecture
status: review
tags: [module, architecture, lang, i18n]
created: 2026-08-04
updated: 2026-12-03
module: Lang
qmd: "architettura Lang AutoLabelAction configureUsing SaveTransAction SyncTranslationsAction TranslationFile Sushi TranslatorAdapter LangBasePolicy BaseModelLang flussi autorizzazione verificata sul codice"
issues: []
discussions: []
related:
  - ./purpose.md
  - ./audits/lang-audit.md
  - ./decision-log.md
  - ../purpose.md
  - ../italian-text-refined-audit-report.md
---

# Architettura — Lang

Modulo di gestione di traduzioni e localizzazione: risolve le etichette dei
componenti Filament, legge e scrive i file di lingua, espone il cambio lingua.

Verificata sul codice il 2026-11-16 e ricontrollata il 2026-12-03 (74 PHP in
`app/`, 0 Services, 28 file di test). Scopo: [purpose.md](product-stories-01.md).

## Componenti reali

| Strato | Elementi |
|---|---|
| Provider | `LangServiceProvider` (`boot` → `translatableComponents()`, `registerFilamentLabel()`), `EventServiceProvider` (`$listen` vuoto), `RouteServiceProvider`; `TranslatorTraitPhpstanProbe` (solo per PHPStan) |
| Risoluzione etichette | `Actions/Filament/AutoLabelAction` applicata da `configureUsing` a `Select`, `Field`, `Entry`, `Section`, `Column`, `BaseFilter`, `Step`, `Action` |
| Lettura/scrittura file di lingua | `GetTransPathAction`, `SaveTransAction` (`execute` filtrato, `persist` diretto), `SaveArrayAction` (Xot), `SyncTranslationsAction` (sincronizza una lingua sorgente verso lingue target, contract in `docs/contracts/sync-translations-action.md`), `MergeTranslationsAction`, `PublishTranslationAction`, `CleanPlaceholderTranslationsAction`; morte: `WriteTranslationFileAction`, `ReadTranslationFileAction` |
| Pannello | `TranslationFileResource` (modello Sushi `TranslationFile`, con Pages/Schemas/Tables dedicate), `LangBaseResource` e `LangBase*Record`, `LocaleSwitcherRefresh`, `LanguageSwitcherWidget`, `View/Components/LanguageSwitcher`, `View/Components/Flag`, `Forms/Components/{NationalFlagSelect,TranslationEditor}` |
| Locale | `ResolveTranslatableLocalesAction`, `ResolveDefaultTranslatableLocaleAction`, `GetTranslatableLocalesAction`, `GetDefaultTranslatableLocaleAction`, `ListLocaleOptionsAction`, `Datas/LangConfigData` |
| Modelli | `BaseModel`, `BaseModelLang`, `BaseMorphPivot`, `TranslatableModel`, `TranslationFile` (Sushi), `Translation`, `LanguageLine`, `Post`; `Casts/LangField`, `Models/Contracts/HasTranslationsContract`, `Models/Traits/*` (`HasStrictTranslations`, `TranslationFileRowLoader`, …) |
| DB | `Translation`, `LanguageLine`, `Post` (11 migration, 3 generazioni) — non scritte in produzione dal modulo (vedi P1-1) |
| Tracker DB (non cablato) | `Adapters/TranslatorAdapter` → `Actions/Translation/RecordMissingTranslationAction` |

## Flussi

1. **Etichetta.** Componente Filament creato → `configureUsing` → `AutoLabelAction::execute($component, 'label'|'placeholder'|…)`: costruisce `<modulo>::<risorsa>.fields.<campo>.<tipo>`, `trans()`; se manca, per la sola `label` chiama `SaveTransAction::execute` (scrive solo in `local`); se la traduzione non è stringa imposta `'FIX:'.$label_key` (`app/Actions/Filament/AutoLabelAction.php:228`) per rendere visibile il buco. Quando non riesce a risalire al chiamante dallo stack restituisce il componente invariato invece di lanciare: un'etichetta mancante non deve far cadere il rendering del form (commento in `AutoLabelAction.php:133-146`).
2. **Modifica da pannello.** `EditTranslationFile::mutateFormDataBeforeSave` → `SaveTransAction::persist($key, $content)` → `GetTransPathAction` (`<lang-path>/<locale>/<file>.php`, locale da `app()->getLocale()`) → `SaveArrayAction`. Scrittura voluta anche in produzione.
3. **Cambio lingua.** `LocaleSwitcherRefresh` → `applyLocale()`: `session('locale')` + `App::setLocale`.

## Autorizzazione

`LangBasePolicy::before()` → `true` per `super-admin` e `lang::admin`
(`app/Models/Policies/LangBasePolicy.php:14-22`; bypass voluto, ADR Xot
module-admin-role-policy-bypass); `TranslationFilePolicy`, `TranslationPolicy`,
`PostPolicy` ereditano e decidono per permesso (es. `translation_file.viewAny`
in `TranslationFilePolicy`; deny-by-default). Nessun `return true` fuori da
`before()`.

## Confini e dipendenze

- **Dipende da:** Xot.
- **Usato da** (file con `use Modules\Lang\`, esclusi i test; conteggio
  2026-12-03): Cms 15, Xot 7, Notify 4. **Non da Activity**, nonostante quanto
  dichiarava la vecchia `ARCHITECTURE.md`.
- Config: `config/config.php` è letta; `config/lang.php` è caricata come
  `lang.lang.*` e non letta da nessuno ([P2](product-stories-01.md#p2)).

## Pattern e decisioni di fondo

- Logica in Spatie Queueable Action (16 + `AutoLabelAction`), **nessun
  Service**, estensione di `XotBaseResource`, `strict_types` ovunque.
- `XotBaseModel`/`XotBaseResource` come base: tenere la stessa base in tutti i
  moduli è ciò che rende prevedibile il comportamento di pannello e policy.
- Filament v5 come interfaccia di amministrazione standard del progetto
  (versioni reali in [AGENTS.md](../../../../AGENTS.md)).
- Le Queueable Action sono accodabili: le operazioni pesanti (sincronizzazione
  e merge delle traduzioni su tutti i moduli) possono girare in coda invece che
  nella richiesta.

## Quality gate

Suite Pest presente in `Modules/Lang/tests/` (28 file di test, con cartella
`Arch/`). PHPStan e PHPMD si eseguono dalla radice `laravel/` come per gli
altri moduli; gli esiti stanno in [code-quality-report.md](product-stories-01.md),
[coverage.md](product-stories-01.md) e
[code-redundancy-audit.md](product-stories-01.md), non qui — un documento
di architettura che riporta numeri di gate invecchia a ogni run.

## Affermazioni della versione precedente non riscontrate nel codice

La vecchia `ARCHITECTURE.md` (2026-08-04), fusa qui, dichiarava anche
`ValidateTranslationsAction`, `LangResource` e una tabella `lang_table`:
**nessuno dei tre esiste** ([audit P1-2](product-stories-01.md#p1-2--documentazione-che-contraddice-il-codice)).
Verifica 2026-12-03: i primi due compaiono solo in documentazione; `lang_table`
esiste unicamente come `test_lang_table`, tabella di appoggio dei test
(`tests/Pest.php:62`, `tests/TestCase.php:200`). Le tabelle reali sono
`language_lines`, `posts`, `translations`. `SyncTranslationsAction` e
`BaseModelLang`, invece, citati dalla stessa versione, **esistono** e sono
elencati sopra. Non ripristinare le tre affermazioni false senza una verifica
sul codice.

## Decisioni collegate

[decision-log.md](product-stories-01.md): D-1 (config morta), D-2 (tracker DB), D-3 (`Post`).


---

## Fonte: `docs/bmad/audit.md`

---
title: "Audit BMAD — Lang"
type: audit
status: review
updated: 2026-11-16
module: Lang
qmd: "audit BMAD Lang sintesi gate tracker chiavi mancanti non cablato test coverage schema user_id Post fuori scope config morta"
related:
  - ./audits/lang-audit.md
  - ./piano-miglioramento.md
  - ../ecc/lang-ecc-audit.md
---

# Audit BMAD — Lang

SSoT dettagliata (inventario, evidenze `path:line`, non-finding): [audits/lang-audit.md](product-stories-01.md).

**Scopo in una frase:** Lang tiene fuori dal codice ogni parola che un utente legge: nessuna etichetta si scrive dentro una classe, si dichiara in un file di lingua ([purpose.md](product-stories-01.md)).

## Sintesi (2026-11-16)

| Metrica | Valore |
|---|---:|
| PHP `app/` / test PHP / `*Test.php` | 72 / 51 / 29 (ricontato 2026-11-19: 72 / 53 / 29) |
| Models / Policy / Resource / Widget | 7 / 4 / 2 / 1 |
| Actions / Services / Migration / Lang IT | 17 / 0 / 11 / 33 |
| Marker conflitto / `RefreshDatabase` / `dd()` | 0 / 0 / 0 |
| Policy `return true` | 2, solo in `LangBasePolicy::before()` (bypass `super-admin` / `lang::admin`) |
| `.md` in `docs/` | 955 (1 senza frontmatter, 111 nome non conforme) |

## Finding principali

| # | Sev | Finding |
|---|---|---|
| 1 | P1 | Tracker DB «chiavi mancanti» non cablato: `registerTranslator()` commentato (`LangServiceProvider.php:43`), trait usato solo da una sonda PHPStan; `translations` senza scrittore in produzione |
| 2 | P1 | Docs contraddicono il codice: architettura con `ValidateTranslationsAction`, `LangResource`, `lang_table` inesistenti; decision-log fittizio (gap-fill fatto) |
| 3 | P1 | Test: 4 file «coverage» da 2.248 righe; `tests/Feature` 10 pass / 13 fail su scratch DB (`user_id` bigint vs UUID) |
| 4 | P2 | `LocaleSwitcherRefresh.php:34,45` con stringhe letterali in un modulo che le vieta |
| 5 | P2 | `config/lang.php` mai letto; `Post` (CMS) senza consumatori fuori da Lang; `Write/ReadTranslationFileAction` morte |

Nessun P0: policy corrette (`LangBasePolicy::before()` con bypass `super-admin`/`lang::admin`, deny-by-default sul resto).

## Gate

- PHPStan `Modules/Lang`: **0 errori**.
- Pest: **parziale** — `tests/Feature` 10 pass / 13 fail (schema `user_id`, [P1-3](product-stories-01.md#p1-3--test-copertura-inseguita-e-suite-non-verde-su-scratch-db)); `tests/Unit` non eseguito (macchina con load ≈ 50).
- Gap-fill BMAD: [purpose](product-stories-01.md), [architecture](product-stories-01.md), [decision-log](product-stories-01.md), [epics](product-stories-01.md), [brainstorming](product-stories-01.md).

## Riferimenti

[Piano](product-stories-01.md) · [Epics](product-stories-01.md) · [Decision log](product-stories-01.md) · [ECC](domain-03.md) · [Story](product-stories-03.md)


---

## Fonte: `docs/bmad/audits/lang-audit.md`

---
title: "Audit approfondito modulo Lang"
type: audit
status: review
updated: 2026-11-16
module: Lang
qmd: "audit approfondito Lang traduzioni AutoLabelAction SaveTransAction TranslatorAdapter registerTranslator non cablato Post fuori scope config lang.php non caricata test coverage schema user_id PHPStan Pest"
related:
  - ../audit.md
  - ../piano-miglioramento.md
  - ../purpose.md
  - ../architecture.md
  - ../epics.md
  - ../../ecc/lang-ecc-audit.md
  - ../stories/0087-module-bmad-audit.story.md
---

# Audit approfondito — Lang

## Metodo

Source-first, 2026-11-16: inventario filesystem, `rg -n` con `path:line`, lettura di `LangServiceProvider`, `AutoLabelAction`, `SaveTransAction`, `WriteTranslationFileAction`, `TranslationFile`, `LocaleSwitcherRefresh`, `config/`; `php artisan tinker` (sola lettura di config); PHPStan sul modulo; Pest sullo scratch DB del repo. La documentazione è stata trattata come ipotesi: **dove codice e docs divergono vince il codice.** Nessuna UI o screenshot inventati; nessun comportamento a runtime del pannello è stato provato in un browser.

## Scopo (perché esiste)

Lang tiene fuori dal codice ogni parola che un utente legge ([purpose.md](product-stories-01.md)). Criteri usati: (1) ogni etichetta si risolve per convenzione da un file di lingua; (2) chi cura i testi li modifica senza toccare il codice; (3) una chiave mancante si vede e non si perde; (4) il salvataggio dei testi non può rompere le pagine.

## Inventario misurato

| Area | Conteggio | Come |
|---|---:|---|
| PHP in `app/` | 72 | `find app -name '*.php'` |
| PHP in `tests/` / `*Test.php` | 51 / 29 | |
| Models top-level | 7 | `BaseModel`, `BaseModelLang`, `BaseMorphPivot`, `LanguageLine`, `Post`, `Translation`, `TranslationFile` |
| Policy | 4 file | `LangBasePolicy` (abstract, `before()`) + `PostPolicy`, `TranslationPolicy`, `TranslationFilePolicy` |
| Filament Resource | 2 | `LangBaseResource` (base), `TranslationFileResource` |
| Pagine di Resource | 9 | |
| Widget | 1 | `LanguageSwitcherWidget` |
| Actions | 17 | 16 in `app/Actions` + `Filament/AutoLabelAction` |
| Services | **0** | nessuna directory `app/Services` |
| Migration | 11 | 3 "generazioni" di `create_posts`/`create_translations` (vedi P2) |
| Lang IT | 33 file | |
| Marker conflitto | 0 | |
| `strict_types` mancante | 0 | |
| `RefreshDatabase`, `migrate:fresh`, `dd()`/`echo` in `app/` | 0 / 0 / 0 | |
| `return true` in Policy | 2 | solo `LangBasePolicy::before()` (`:18,:23`): bypass `super-admin` e `lang::admin` voluto |
| Doc `.md` in `docs/` | 955 | 1 senza frontmatter, 111 con nome maiuscolo/datato |

Consumatori fuori modulo (file con `use Modules\Lang\`, esclusi i test): Xot 7, Notify 5, Performance 3, IndennitaResponsabilita 1, UI 1. **Activity non usa Lang.**

## Quadro per area

| Area | Evidenza | Sev |
|---|---|---|
| Tracker "chiavi mancanti" su DB | `registerTranslator()` commentato in `boot()`; `TranslatorTrait` usato solo da una classe-sonda PHPStan; `translations`/`LanguageLine` senza scrittore in produzione | **P1** |
| Docs vs codice | architecture cita classi/tabelle inesistenti; decision-log con voci di esempio fittizie; epics e purpose template | **P1** |
| Test | 4 file "coverage" da 2.248 righe; 13/23 fail in `tests/Feature` su scratch DB (`user_id` bigint vs UUID) | **P1** |
| Stringhe hardcoded nel modulo che le vieta | `LocaleSwitcherRefresh.php:34,45` | P2 |
| `config/lang.php` mai letto | 12 blocchi di config, 0 consumatori | P2 |
| `Post` (CMS) dentro Lang | 223 righe + 6 migration/seeder/factory/policy, nessun consumatore fuori da Lang | P2 |
| Codice morto | `WriteTranslationFileAction`, `ReadTranslationFileAction`: solo test | P2 |
| `CreateTranslationFile` | modello Sushi in memoria: la creazione non scrive su disco | P2 |

## Finding

### P1-1 — Il tracker "chiavi mancanti su DB" non è cablato

- `app/Providers/LangServiceProvider.php:43` — `// $this->registerTranslator();` commentato nel `boot()`; il metodo esiste (`:147`) ma nessuno lo chiama.
- `app/Providers/Traits/TranslatorTrait.php:13` — versione alternativa di `registerTranslator()`; l'unico `use TranslatorTrait` in `app/` è `Providers/TranslatorTraitPhpstanProbe.php:13`, una classe «sonda» che esiste solo perché PHPStan analizzi il trait.
- `Adapters/TranslatorAdapter.php:70` → `RecordMissingTranslationAction` → `Translation::firstOrCreate`: unico scrittore di `translations` in produzione (`rg 'Translation::' app` → solo quella riga); altrimenti solo `database/seeders/TranslationSeeder.php:50`.
- Effetto sullo scopo (criterio 3): la tabella `translations` e `LanguageLine` non si popolano da sole; la «chiave mancante» oggi non lascia traccia su DB. L'unico meccanismo vivo è `SaveTransAction` (file, solo in `local`, vedi non-finding).
- **Non provato a runtime** se `XotBaseServiceProvider` registri comunque il translator: la ricerca di `registerTranslator` fuori da Lang non è stata estesa a Xot.

**Fix (scelta in D-2):** o cablare `registerTranslator` con `TranslatorTrait` (unica versione) e un Pest sulla chiave mancante, oppure ritirare `Translation`/`LanguageLine`/`TranslatorAdapter`/`RecordMissingTranslationAction` e la sonda.

### P1-2 — Documentazione che contraddice il codice

- `docs/bmad/architecture.md` (versione precedente) elencava `ValidateTranslationsAction` e `LangResource` (**non esistono**: `find app -name 'ValidateTranslationsAction*' -o -name 'LangResource.php'` → vuoto), una tabella `lang_table` (**non esiste** nelle migration) e «usato da Activity, Notify»: Activity non importa Lang. Riscritta: [architecture.md](product-stories-01.md).
- `docs/bmad/decision-log.md` conteneva solo voci di esempio fittizie («Filament Widget invece di Livewire»); `epics.md` era template; `purpose.md` troncato. Sistemati in questo giro: [decision-log](product-stories-01.md), [epics](product-stories-01.md), [purpose](product-stories-01.md).
- `docs/business-logic-overview.md` ripete le stesse classi inesistenti (non riscritto: fuori pack, segnalato in E5).

### P1-3 — Test: copertura inseguita e suite non verde su scratch DB

- `tests/Unit/LangHundredPercentCoverageTest.php` (935 r.), `LangFinalGapsTest.php` (585), `LangCoverageGapsTest.php` (389), `LangCoverageBoostTest.php` (339): 2.248 righe nominate per la percentuale, non per un comportamento; nel modulo c'è `tests/Unit` **e** `tests/unit` (due alberi).
- `bashscripts/tools/pest-scratch-db.sh Modules/Lang/tests/Feature` → **10 pass, 13 fail**. Causa, dall'errore SQL: `Data truncated for column 'user_id'` / `Incorrect integer value: '<uuid>' for column posts.user_id` in `LangBusinessLogicTest.php:20,42,61,…` (`UserFactory` crea utenti UUID). La migration di correzione esiste (`2026_11_05_100000_update_user_id_uuid_on_posts_table.php`, converte solo se la colonna è ancora bigint): lo scratch clona la struttura del DB sorgente, quindi **ipotesi** — nel DB sorgente la conversione non risulta applicata. Non verificato con `migrate:status` e **non corretto da me** (dati sacri: solo migrate additivo, in carico a chi gestisce quel DB).

**Fix:** applicare la migration sul DB sorgente (additiva); sostituire i 4 file "coverage" con test di comportamento (E3).

### P2

- **Hardcoded nel modulo che lo vieta.** `Filament/Actions/LocaleSwitcherRefresh.php:34` `->label('Select language')` (inglese) e `:45` `->modalHeading('Cambia lingua')` (italiano): due lingue diverse, nessuna chiave. Altre occorrenze di `->label()` letterale in `app/`: `Forms/Components/TranslationEditor.php:37` (`''`, vuota di proposito) e `AutoLabelAction.php:139` (`'FIX:'.$label_key`, marcatore di chiave assente voluto).
- **Config morta.** `config/lang.php` (12 blocchi: `cache`, `validation`, `auto_translate`, `security`, `business`, …) viene caricata come `lang.lang.*` (`config('lang')` ha chiavi `name`, `config`, `lang`) e nessuno legge `lang.lang.*` (`rg` → 0). `save_missing_translations => true` (`:211`) è inoltre fuorviante: `SaveTransAction.php:33` legge `lang.save_missing_translations` (assente) con default `app()->isLocal()`. Il commento di `config/lang.php` lo ammette; il valore va tolto.
- **`Post` fuori scope.** `Models/Post.php` (223 r., SEO, slug, stato editoriale) + `PostPolicy`, `PostFactory`, `PostSeeder`, 5 migration: nessun consumatore fuori da Lang (`rg 'Modules\\Lang\\Models\\Post'` fuori da Lang → solo `Media/tests/Unit/Models/MediaTest.php`). Un modello di contenuto editoriale dentro il modulo che «tiene le parole fuori dal codice» ha confini poco chiari (D-3).
- **Codice morto.** `WriteTranslationFileAction` e `ReadTranslationFileAction`: nessun caller in `app/` di alcun modulo (solo `tests/` e `Fixtures/`). `WriteTranslationFileAction::clearTranslationCache()` fa `cache->flush()` dell'intera cache e `validatePhpSyntax()` esegue `exec("php -l {$tempFile}")`: innocua finché è morta, pericolosa se qualcuno la cabla.
- **`CreateTranslationFile` non crea nulla.** `TranslationFile` è un modello Sushi (`use Sushi`, righe lette dal disco): la pagina di creazione compila una riga in memoria, senza scrivere un file di lingua. Dedotto dal codice, non provato in UI.
- **Percorso da chiave + locale di sessione.** `GetTransPathAction.php:26-35` compone `$langPath/$lang/$piece[0].php`; nel ramo `catch` il namespace entra senza allowlist in `base_path('Modules/'.$ns.'/lang')`. Oggi `$key` arriva dal record (righe lette dal disco) e `$lang` da `LocaleSwitcherRefresh::applyLocale()` (`:61`) senza controllo sulle lingue consentite (il `Select` filtra in UI). Difesa in profondità mancante, non sfruttabile dalla sola lettura del codice.
- **Migration a tre generazioni.** `create_posts_table` e `create_translations_table` esistono in 3 versioni (`2026_01_21`, `2026_08_06`, `2026_11_05`) più 3 `update_*`: sicure perché `tableCreate()` salta se la tabella esiste (`XotBaseMigration.php:298`), ma illeggibili.

## Verificato e non è un finding

- Policy: `LangBasePolicy::before()` con bypass `super-admin`/`lang::admin`; le tre policy figlie non hanno `return true` (deny-by-default per permessi di risorsa: `translation_file.*`, `post.*`).
- `SaveTransAction::execute()` scrive solo se `lang.save_missing_translations === true`, default `app()->isLocal()` (`:33`); `persist()` non riscrive un file illeggibile (`:68-75`) e usa `SaveArrayAction` (SSoT Xot) per la scrittura.
- `Translation::scopeSelectDistinctGroup` usa `DB::raw` su una stringa costante per driver (`:106-111`): nessun input.
- 0 `strict_types` mancanti, 0 marker, 0 `RefreshDatabase`, 0 `dd()`.

## Gate

| Gate | Esito |
|---|---|
| PHPStan `Modules/Lang` (`php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Lang --no-progress`) | **0 errori** (exit 0) |
| Pest `Modules/Lang/tests/Feature` (scratch DB, host 127.0.0.1) | **parziale: 10 pass, 13 fail** per schema `user_id` (P1-3); `tests/Unit` non eseguito per carico macchina (load ≈ 50) |

Nessun `migrate:fresh`, nessun `--force`, nessun `RefreshDatabase` lanciati dall'audit. Pest si esegue solo fuori dalla produzione e con DB di test raggiungibile.

Una revisione precedente di questo audit (inventario automatico) riportava 8 policy e 66 file di lingua IT: conteggi approssimati, non confermati dal filesystem (ricontrollo 2026-11-19: 4 policy, 33 file in `lang/it`).

## Piano

[piano-miglioramento.md](product-stories-01.md) · [epics.md](product-stories-01.md) · [decision-log.md](product-stories-01.md).

## Riferimenti

[Sintesi](product-stories-01.md) · [ECC](domain-03.md) · [Story](product-stories-03.md) · [Brainstorming](product-stories-01.md)


---

## Fonte: `docs/bmad/best-practices.md`

---
title: "📚 **Best Practices Modulo Lang - Laraxot**"
module: "Lang"
type: concept
tags: [lang, service, helper, text]
created: 2026-07-14
updated: 2026-07-14
qmd: "lang service helper text"
related:
  - "./italian-text-refined-audit-report.md"
---
# 📚 **Best Practices Modulo Lang - Laraxot**

## 🎯 **Panoramica**

Questo documento definisce le best practices per il modulo Lang, seguendo i principi **DRY**, **KISS**, **SOLID**, **Robust** e **Laraxot**. Ogni regola è progettata per garantire coerenza, manutenibilità e performance ottimali.

---

## 🏗️ **Principi Architetturali**

### **1. DRY (Don't Repeat Yourself)**
- **Centralizzazione**: Tutte le traduzioni in un unico punto
- **Riutilizzo**: Chiavi condivise tra moduli correlati
- **Template**: Strutture standardizzate per file simili

### **2. KISS (Keep It Simple, Stupid)**
- **API Intuitive**: Metodi semplici e diretti
- **Struttura Lineare**: Organizzazione logica e prevedibile
- **Naming Chiaro**: Nomi autoesplicativi

### **3. SOLID**
- **Single Responsibility**: Ogni file ha una responsabilità specifica
- **Open/Closed**: Estensibile senza modifiche
- **Liskov Substitution**: Interfacce coerenti
- **Interface Segregation**: API specifiche per contesto
- **Dependency Inversion**: Dipendenze gestite centralmente

### **4. Robust**
- **Error Handling**: Gestione completa degli errori
- **Fallback Strategy**: Strategie di recupero intelligenti
- **Validation**: Controlli di integrità automatici
- **Performance**: Ottimizzazioni per scalabilità

### **5. Laraxot**
- **Framework Compliance**: Rispetto standard Laraxot
- **Module Integration**: Integrazione nativa con moduli
- **Consistency**: Coerenza con ecosistema Laraxot

---

## 📁 **Struttura File Traduzioni**

### **Organizzazione Standard**
```
Modules/{ModuleName}/lang/{locale}/
├── fields.php          # Campi form e modelli
├── actions.php         # Azioni UI e bottoni
├── messages.php        # Messaggi utente
├── validation.php      # Messaggi validazione
├── navigation.php      # Menu e navigazione
├── errors.php          # Messaggi di errore
├── notifications.php   # Notifiche sistema
└── emails.php          # Template email
```

### **Convenzioni Naming**
```php
// ✅ CORRETTO - Struttura gerarchica
return [
    'user' => [
        'profile' => [
            'name' => [
                'label' => 'Nome',
                'placeholder' => 'Inserisci nome',
                'help' => 'Nome completo utente'
            ]
        ]
    ]
];

// ❌ ERRATO - Struttura piatta
return [
    'user_profile_name_label' => 'Nome',
    'user_profile_name_placeholder' => 'Inserisci nome'
];
```

---

## 🔧 **Implementazione Tecnica**

### **1. Sintassi File PHP**
```php
<?php

declare(strict_types=1);

/**
 * File traduzioni per campi utente.
 *
 * @return array<string, array<string, string>>
 */
return [
    'name' => [
        'label' => 'Nome',
        'placeholder' => 'Inserisci nome',
        'help' => 'Nome completo utente',
        'validation' => [
            'required' => 'Il nome è obbligatorio',
            'min' => 'Il nome deve essere di almeno :min caratteri',
            'max' => 'Il nome non può superare :max caratteri'
        ]
    ]
];
```

### **2. Gestione Pluralizzazione**
```php
// ✅ CORRETTO - Utilizzo trans_choice
'items_count' => '{0} Nessun elemento|{1} Un elemento|[2,*] :count elementi',

// Utilizzo
{{ trans_choice('module::messages.items_count', $count, ['count' => $count]) }}

// ❌ ERRATO - Logica manuale
'items_count' => 'Elementi: ' . $count,
```

### **3. Gestione Parametri**
```php
// ✅ CORRETTO - Parametri tipizzati
'welcome_user' => 'Benvenuto :name, hai :count messaggi',

// Utilizzo
__('module::messages.welcome_user', ['name' => $user->name, 'count' => $count])

// ❌ ERRATO - Concatenazione manuale
'welcome_user' => 'Benvenuto ' . $user->name . ', hai ' . $count . ' messaggi',
```

---

## 🎨 **Integrazione Filament**

### **1. Componenti Automatici**
```php
// ✅ CORRETTO - Nessun ->label() o ->placeholder()
TextInput::make('name')
    ->required()
    ->maxLength(255);

// Il sistema carica automaticamente:
// - fields.name.label
// - fields.name.placeholder
// - fields.name.help
```

### **2. Azioni Personalizzate**
```php
// ✅ CORRETTO - Traduzioni da file
Action::make('approve')
    ->requiresConfirmation()
    ->modalHeading(__('module::actions.approve.modal.heading'))
    ->modalDescription(__('module::actions.approve.modal.description'));

// ❌ ERRATO - Stringhe hardcoded
Action::make('approve')
    ->label('Approva')
    ->modalHeading('Conferma approvazione');
```

### **3. Validazione Messaggi**
```php
// ✅ CORRETTO - Messaggi centralizzati
'validation' => [
    'name' => [
        'required' => 'Il nome è obbligatorio',
        'string' => 'Il nome deve essere una stringa',
        'max' => 'Il nome non può superare :max caratteri'
    ]
]

// Utilizzo automatico in Filament
TextInput::make('name')
    ->required()
    ->maxLength(255);
```

---

## 🚀 **Performance e Ottimizzazione**

### **1. Cache Strategy**
```php
// Configurazione cache ottimizzata
'cache' => [
    'enabled' => true,
    'ttl' => 3600, // 1 ora
    'compression' => true,
    'prefix' => 'lang_translations'
]
```

### **2. Lazy Loading**
```php
// ✅ CORRETTO - Caricamento on-demand
$translation = app(TranslationService::class);
$text = $translation->get('key', $locale);

// ❌ ERRATO - Caricamento completo
$allTranslations = config('lang.translations');
$text = $allTranslations[$locale]['key'] ?? 'key';
```

### **3. Memory Management**
```php
// Ottimizzazione memoria
'performance' => [
    'lazy_loading' => true,
    'memory_optimization' => true,
    'batch_loading' => true,
    'compression_level' => 6
]
```

---

## 🔒 **Sicurezza e Validazione**

### **1. Validazione File**
```php
// Controlli di sicurezza
'security' => [
    'validate_file_integrity' => true,
    'max_file_size' => 1024 * 1024, // 1MB
    'allowed_extensions' => ['php'],
    'scan_for_malicious_code' => true
]
```

### **2. Rate Limiting**
```php
// Protezione da abuso
'rate_limiting' => [
    'enabled' => true,
    'max_requests' => 100,
    'time_window' => 60 // secondi
]
```

### **3. Validazione Contenuto**
```php
// Controllo qualità traduzioni
'validation' => [
    'enabled' => true,
    'strict_mode' => false,
    'quality_threshold' => 95, // %
    'auto_fix' => false
]
```

---

## 📊 **Business Logic Integration**

### **1. Validazione Business Rules**
```php
// Regole specifiche business
'business' => [
    'enforce_naming_conventions' => true,
    'require_context_in_keys' => true,
    'validate_business_terms' => true,
    'consistency_check' => true
]
```

### **2. Contesto e Dominio**
```php
// ✅ CORRETTO - Contesto chiaro
'user' => [
    'profile' => [
        'update' => [
            'success' => 'Profilo aggiornato con successo',
            'error' => 'Errore nell\'aggiornamento profilo'
        ]
    ]
]

// ❌ ERRATO - Contesto generico
'update_success' => 'Aggiornato con successo',
'update_error' => 'Errore nell\'aggiornamento'
```

### **3. Consistenza Terminologica**
```php
// Glossario centralizzato
'glossary' => [
    'user' => 'Utente',
    'profile' => 'Profilo',
    'update' => 'Aggiorna',
    'delete' => 'Elimina'
]
```

---

## 🧪 **Testing e Qualità**

### **1. PHPStan Compliance**
```bash
# Verifica qualità codice
./vendor/bin/phpstan analyze Modules/Lang --level=9

# Controllo specifico traduzioni
./vendor/bin/phpstan analyze --configuration=phpstan-translations.neon
```

### **2. Test Traduzioni**
```php
// Test unitari traduzioni
public function test_translation_structure(): void
{
    $translations = require lang_path('it/fields.php');

    $this->assertIsArray($translations);
    $this->assertArrayHasKey('name', $translations);
    $this->assertArrayHasKey('label', $translations['name']);
}
```

### **3. Validazione Automatica**
```bash
# Comandi di validazione
php artisan lang:validate          # Controllo completezza
php artisan lang:report            # Report qualità
php artisan lang:fix               # Fix automatici
php artisan lang:benchmark         # Test performance
```

---

## 🔄 **Manutenzione e Aggiornamenti**

### **1. Versioning Traduzioni**
```php
// Metadati versione
'version' => '2.0.0',
'last_updated' => '2025-01-27',
'last_updated' => '2025-01-27',
'last_updated' => '[DATE]',
'compatibility' => [
    'laravel' => '^12.0',
    'filament' => '^3.0',
    'php' => '^8.2'
]
```

### **2. Migrazione Versioni**
```bash
# Script di migrazione
php artisan lang:migrate --from=1.0 --to=2.0

# Backup automatico
php artisan lang:backup --before-migration
```

### **3. Rollback e Recovery**
```bash
# Rollback traduzioni
php artisan lang:rollback --version=1.0

# Ripristino da backup
php artisan lang:restore --backup=20250127_120000
```

---

## 📋 **Checklist Implementazione**

### **Pre-Implementazione**
- [ ] Analisi requisiti business
- [ ] Definizione struttura traduzioni
- [ ] Pianificazione naming conventions
- [ ] Setup ambiente sviluppo

### **Implementazione**
- [ ] Creazione file traduzioni base
- [ ] Implementazione servizi core
- [ ] Integrazione Filament
- [ ] Configurazione cache

### **Post-Implementazione**
- [ ] Test PHPStan livello 9+
- [ ] Validazione traduzioni
- [ ] Test performance
- [ ] Documentazione aggiornata

---

## 🚨 **Anti-Pattern da Evitare**

### **1. Stringhe Hardcoded**
```php
// ❌ MAI fare questo
TextInput::make('name')->label('Nome');
Button::make('save')->label('Salva');
```

### **2. Strutture Piatte**
```php
// ❌ MAI fare questo
return [
    'name_label' => 'Nome',
    'name_placeholder' => 'Inserisci nome',
    'save_label' => 'Salva'
];
```

### **3. Logica Business nei File Traduzioni**
```php
// ❌ MAI fare questo
return [
    'welcome' => 'Benvenuto ' . $user->name . '!'
];
```

---

## 🔗 **Riferimenti e Collegamenti**

- [README.md](product-stories-01.md) - Documentazione principale modulo
- [README.md](product-stories-01.md) - Documentazione principale modulo
- [README.md](product-stories-01.md) - Documentazione principale modulo
- [config/lang.php](../config/lang.php) - Configurazione centralizzata
- [Laraxot Framework](https://github.com/laraxot/laraxot) - Framework principale
- [Laravel Localization](https://laravel.com/project_docs/localization) - Documentazione ufficiale

---

**Ultimo aggiornamento**: Gennaio 2025
**Versione**: 2.0.0
**Autore**: Team Laraxot
**Mantenuto da**: Community Laraxot
**Mantenuto da**: Community Laraxot
**Mantenuto da**: Community Laraxot
**Mantenuto da**: Community Laraxot
**Mantenuto da**: Community Laraxot


---

## Fonte: `docs/bmad/bmad-dossier.md`

---
title: "Lang — BMAD dossier"
type: bmad-dossier
module: Lang
updated: 2026-10-07
tags: [bmad, lang, i18n]
qmd: "Lang module product brief PRD architecture UX security epics gaps release"
issues: ["https://github.com/laraxot/base_fixcity_fila5/issues/383"]
discussions: ["https://github.com/laraxot/base_fixcity_fila5/discussions/392"]
---
# Lang — BMAD dossier
## Product brief / PRD
Provide consistent locale resolution and translation ownership across modules/themes.
## Architecture / UX / security
Locale fallback and tenant overrides are explicit; module/theme keys remain owned by their component.
## Epics and stories
Locale lifecycle; missing-key audit; translation administration/cache.
## Gaps / release
Supported locale inventory, override precedence and missing-key automation require closure; critical flows must show no raw keys.


---

## Fonte: `docs/bmad/bottlenecks.md`

---
title: "Analisi Bottlenecks Modulo Lang"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
---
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

3. **File Optimization**
   - Problema: File size
   - Soluzione: File compression
   - Impatto: Miglioramento 30%

### API System
1. **API Response**
   - Problema: Response lenta
   - Soluzione: Response cache
   - Impatto: Riduzione latenza 40%

2. **API Validation**
   - Problema: Validazione lenta
   - Soluzione: Validation cache
   - Impatto: Miglioramento 35%

3. **API Documentation**
   - Problema: Documentation overhead
   - Soluzione: Documentation cache
   - Impatto: Riduzione tempo 30%

## Memory Usage

### Cache System
1. **Cache Storage**
   - Problema: Cache size
   - Soluzione: Cache cleanup
   - Impatto: Riduzione spazio 40%

2. **Cache Invalidation**
   - Problema: Invalidation overhead
   - Soluzione: Selective invalidation
   - Impatto: Miglioramento 35%

3. **Cache Optimization**
   - Problema: Cache overhead
   - Soluzione: Cache optimization
   - Impatto: Riduzione memoria 30%

### File System
1. **File Storage**
   - Problema: File size
   - Soluzione: File cleanup
   - Impatto: Miglioramento 40%

2. **File Cache**
   - Problema: Cache size
   - Soluzione: Cache cleanup
   - Impatto: Riduzione spazio 35%

3. **File Optimization**
   - Problema: File overhead
   - Soluzione: File optimization
   - Impatto: Miglioramento 30%

## Development

### Build Process
1. **Asset Compilation**
   - Problema: Compilazione lenta
   - Soluzione: Incremental build
   - Impatto: Miglioramento 40%

2. **Code Generation**
   - Problema: Generazione codice
   - Soluzione: Template cache
   - Impatto: Riduzione tempo 35%

3. **Testing**
   - Problema: Test lenti
   - Soluzione: Parallel testing
   - Impatto: Miglioramento 30%

### Debugging
1. **Log Generation**
   - Problema: Log eccessivi
   - Soluzione: Log rotation
   - Impatto: Riduzione spazio 45%

2. **Error Tracking**
   - Problema: Tracking errori
   - Soluzione: Error aggregation
   - Impatto: Miglioramento 40%

3. **Performance Profiling**
   - Problema: Profiling overhead
   - Soluzione: Sampling
   - Impatto: Riduzione CPU 35%

## Riferimenti

### Documentazione
- [Laravel Performance](https://laravel.com/docs/12.x/performance)
- [Laravel Cache](https://laravel.com/docs/12.x/cache)
- [Laravel Queue](https://laravel.com/docs/12.x/queues)

### Collegamenti Interni
- [Roadmap](roadmap.md)
- [Best Practices](product-stories-01.md)
- [Best Practices](product-stories-01.md)
- [Best Practices](product-stories-01.md)
- [Testing](testing.md)
- [Testing](testing.md)
## Collegamenti tra versioni di bottlenecks.md
* [bottlenecks.md](../../../../bashscripts/docs/bottlenecks.md)
* [bottlenecks.md](../../Chart/docs/bottlenecks.md)
* [bottlenecks.md](../../Chart/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Gdpr/docs/bottlenecks.md)
* [bottlenecks.md](../../Gdpr/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Xot/docs/bottlenecks.md)
* [bottlenecks.md](../../Xot/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Xot/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../Dental/docs/bottlenecks.md)
* [bottlenecks.md](../../User/docs/bottlenecks.md)
* [bottlenecks.md](../../User/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../UI/docs/bottlenecks.md)
* [bottlenecks.md](../../UI/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](performance/bottlenecks.md)
* [bottlenecks.md](../../Job/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Media/docs/bottlenecks.md)
* [bottlenecks.md](../../Media/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Activity/docs/bottlenecks.md)
* [bottlenecks.md](../../Patient/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../Cms/docs/bottlenecks.md)
* [bottlenecks.md](../../Cms/docs/bottlenecks.md)
* [bottlenecks.md](../../Cms/docs/bottlenecks.md)
* [bottlenecks.md](../../Cms/docs/bottlenecks.md)
* [bottlenecks.md](../../Cms/docs/bottlenecks.md)


---

## Fonte: `docs/bmad/brainstorming/module-opportunities.md`

---
title: "Lang — brainstorming BMAD"
type: brainstorming
status: active
module: Lang
created: 2026-09-28
updated: 2026-09-28
qmd: "Lang brainstorming rischi opportunità domande aperte"
---
# Lang — brainstorming

## Punto di partenza

Gestione localizzazione e traduzioni. L'inventario corrente misura 64 file applicativi e 62 file di test.

## Domande ad alto valore

- Quale problema utente risolve il modulo e quale comportamento è vincolante?
- Quali dati sono autorevoli e quali sono proiezioni o cache?
- Quali ruoli possono leggere, creare, modificare o approvare?
- Quale errore deve essere osservabile senza esporre dati sensibili?
- Quale parte è riusabile e quale è specifica del dominio PTVX?

## Ipotesi da validare

- Le Action sono il punto di orchestrazione del caso d'uso.
- Le Resource Filament sono adattatori, non il luogo della regola di business.
- I test esistenti sono evidenza parziale e vanno confrontati con i flussi esposti.

## Rischi

- Duplicazione tra moduli o tra Form/Table.
- Contratti impliciti nei modelli Eloquent.
- Drift tra documentazione, codice e story status.
- WIP concorrente e marker di merge che falsano i gate.

## Output atteso

Le risposte devono diventare story BMAD con acceptance criteria misurabili, riferimenti a file reali e gate di verifica.



---

## Fonte: `docs/bmad/brainstorming.md`

---
title: "Lang — brainstorming"
type: brainstorming
tags: [lang, brainstorming, risks, open-questions, decisions, translations]
created: 2026-09-28
updated: 2026-10-07
qmd: "Lang brainstorming decisioni aperte scartate rischi traduzioni localizzazione"
related:
  - ./README.md
  - ./architecture.md
  - ./brainstorming/module-opportunities.md
  - ./epics/module-roadmap.md
  - ./epics/translation-infrastructure.epic.md
bmad: true
module: Lang
status: active
---

# Lang — brainstorming

> **SUMMARY**: indice dei contenuti di brainstorming per `Modules\Lang`.
> Le domande ad alto valore, ipotesi, rischi e output attesi sono nei **shard**
> sottostanti (non sovrascritti). Questo file root funge da indice con
> decisioni e rischi verificati nel codice.

## Shard brainstorming

| Shard | Descrizione |
|---|---|
| [brainstorming/module-opportunities.md](product-stories-01.md) | domande ad alto valore, ipotesi da validare, rischi |

## Decisioni prese

| Decisione | Stato | Riferimento |
|---|---|---|
| `LangServiceProvider` estende `XotBaseServiceProvider` | approvata | `app/Providers/LangServiceProvider.php:25` |
| `TranslationFile` carica con `Safe\json_encode` | approvata | `app/Models/TranslationFile.php:20` |
| `Translation` usa query builder scopes (`ofTranslatedGroup`, `orderByGroupKeys`, `selectDistinctGroup`) | approvata | `app/Models/Translation.php:85-122` |
| `TranslatorAdapter` estende `LaravelTranslator` | approvata | `app/Adapters/TranslatorAdapter.php:22` |
| `Post` usa slug (`SlugOptions`) e `toSearchableArray()` | approvata | `app/Models/Post.php:183,297` |
| `Post` usa `HasStrictTranslations` trait | approvata | `app/Models/Traits/HasStrictTranslations.php` |
| Provider priority 4 (da `module.json`) | approvata | `module.json:8` |
| `database/Migrations/` duplicato non migrato | approvata | `database/Migrations/2024_03_20_000001_create_language_lines_table.php` |

## Domande aperte

| Domanda | Fonte | Priorità |
|---|---|---|
| API pubblica e invarianti del modulo | `architecture/module-boundary.md` sezione "Decisioni da confermare" | alta |
| Flussi con transazioni, autorizzazione e audit | `architecture/module-boundary.md` sezione "Decisioni da confermare" | alta |
| Copertura Pest rappresentativa (62 test) | `tests/` | media |
| Integrazioni esterne obbligatorie vs opzionali | `composer.json` | media |
| Gestione `mcamara/laravel-localization` vs `lara-zeus/spatie-translatable` | `composer.json`, `app/Adapters/` | media |
| Risoluzione path traduzione (`GetTransPathAction`) | `app/Actions/GetTransPathAction.php` | bassa |

## Rischi

| Rischio | Evidenza |
|---|---|
| Contratti impliciti Eloquent | `app/Models/Translation.php` relazioni via `@property` |
| Drift docs / codice / stories | `docs/stories/` multipli |
| WIP concorrente e marker merge | `stories/0072-git-status-fleet-merge-markers-lang.story.md` |
| Migrazioni duplicate | `database/migrations/` vs `database/Migrations/` |
| Lingue sparse | `lang/de/`, `lang/en/`, `resources/lang/it/` — 3 source distinti |
| Adapter estende Laravel core | `app/Adapters/TranslatorAdapter.php:22` può rompersi al upgrade |

## Opzioni sui finding dell'audit 2026-11-16

Evidenze in [audits/lang-audit.md](product-stories-01.md); decisioni in [decision-log.md](product-stories-01.md).

| Opzione | Idea | Pro | Contro |
|---|---|---|---|
| O1 | Ritirare il tracker DB (D-2, B) | un solo meccanismo (file), meno codice | si perde la traccia fuori da `local` |
| O2 | Cablare il tracker con scrittura in coda (D-2, A) | chiavi mancanti visibili in produzione | serve coda e limite di scrittura |
| O3 | `Post` in un modulo di contenuti (D-3) | confini chiari | migrazione dati e 5 migration da rimappare |
| O4 | Test di comportamento al posto dei «coverage» (D-4) | proteggono lo scopo | lavoro iniziale |

Domande aperte per il committente: la traccia delle chiavi mancanti serve in produzione? Chi usa `Post` oltre Lang (nessun consumatore trovato nel codice)?

## Elementi non approvati (scartati o fuori scope)

| Elemento | Motivo |
|---|---|
| Refactor proposto in architettura | da marcare esplicitamente come proposta non applicata |

## Vedi anche

- [README](product-stories-01.md)
- [Architecture](product-stories-01.md)
- [Epic roadmap](product-stories-01.md)
- [Epic translation infra](product-stories-01.md)
- [Module opportunities (shard)](product-stories-01.md)


---

## Fonte: `docs/bmad/changelog.md`

---
title: "Changelog"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Changelog

All notable changes to `:package_name` will be documented in this file.

## 1.0.0 - 202X-XX-XX

- initial release


---

## Fonte: `docs/bmad/cms-link.md`

---
title: "Collegamento al Modulo Cms"
module: "Lang"
type: concept
tags: [lang, service, helper, text]
created: 2026-07-14
updated: 2026-07-14
qmd: "lang service helper text fix"
related:
  - "./italian-text-refined-audit-report.md"
---
# Collegamento al Modulo Cms

Questo documento descrive le relazioni e i collegamenti tra il modulo Lang e il modulo Cms per quanto riguarda le traduzioni e l'internazionalizzazione.

## Traduzioni nei Componenti Filament

Il modulo Lang fornisce il sistema di traduzione utilizzato dal modulo Cms nei suoi componenti Filament. È fondamentale seguire le [regole per le traduzioni in Filament](domain-25.md#filament-translations-75ae805fd0) quando si lavora con i componenti nel modulo Cms.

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
- [Lang Link nel modulo Cms](domain-03.md)
- [Convenzioni Namespace Filament](../../Cms/project_docs/convenzioni-namespace-filament.md)
- [Lang Link nel modulo Cms](domain-03.md)
- [Convenzioni Namespace Filament](../../Cms/project_docs/convenzioni-namespace-filament.md)
- [Lang Link nel modulo Cms](domain-03.md)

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

Il modulo Lang fornisce il sistema di traduzione utilizzato dal modulo Cms nei suoi componenti Filament. È fondamentale seguire le [regole per le traduzioni in Filament](domain-25.md#filament-translations-75ae805fd0) quando si lavora con i componenti nel modulo Cms.

## Convenzioni di Namespace e Struttura

Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../Cms/docs/convenzioni-namespace-filament.md) che si integrano con il sistema di traduzioni di questo modulo.
Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../Cms/docs/convenzioni-namespace-filament.md) che si integrano con il sistema di traduzioni di questo modulo.
Il modulo Cms segue specifiche convenzioni di namespace documentate in [Convenzioni Namespace Filament](../../Cms/docs/convenzioni-namespace-filament.md) che si integrano con il sistema di traduzioni di questo modulo.

## Punti di Integrazione

- **LangServiceProvider**: Gestisce automaticamente le etichette dei componenti Filament nel modulo Cms
- **File di traduzione**: I file di traduzione in `Modules/Cms/lang/<lingua>/` seguono la struttura definita da questo modulo
- **AutoLabelAction**: Applicata automaticamente ai componenti Filament nel modulo Cms

## Collegamenti Bidirezionali

- [Convenzioni Namespace Filament](../../Cms/docs/convenzioni-namespace-filament.md)
- [Lang Link nel modulo Cms](domain-03.md)
- [Convenzioni Namespace Filament](../../Cms/docs/convenzioni-namespace-filament.md)
- [Lang Link nel modulo Cms](domain-03.md)
- [Convenzioni Namespace Filament](../../Cms/docs/convenzioni-namespace-filament.md)
- [Lang Link nel modulo Cms](domain-03.md)

---

### Nota Importante
Quando aggiungi nuovi componenti Filament nel modulo Cms, ricorda di:
1. NON utilizzare mai `->label()` direttamente
2. Aggiungere le traduzioni appropriate nei file di lingua
3. Mantenere aggiornata la documentazione in entrambi i moduli

## Collegamenti tra versioni di cms-link.md
* [cms-link.md](../../../Xot/docs/cms-link.md)
* [cms-link.md](../../../User/docs/wiki/reference/raccolta-funzionalita.md#cms-link-c6270110ba)
* [cms-link.md](../../../UI/docs/wiki/reference/raccolta-funzionalita.md#cms-link-c6270110ba)
* [cms-link.md](../../../Lang/docs/cms-link.md)
* [cms-link.md](../../../Lang/docs/cms-link.md)
* [cms-link.md](../../../Lang/docs/cms-link.md)
* [cms-link.md](../../../Lang/docs/cms-link.md)
* [cms-link.md](../../../Lang/docs/cms-link.md)


---

## Fonte: `docs/bmad/code-quality-report.md`

---
qmd: "lang bmad code quality report md"
bmad: true
module: Lang
---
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
- Modules/Lang/app/Filament/Forms/Components/NationalFlagSelect.php:82                              CyclomaticComplexity      The method getFilteredCountryOptions() has a Cyclomatic Complexity of 17. The configured cyclomatic complexity threshold is 10.
- Modules/Lang/app/Models/Post.php:252                                                              CyclomaticComplexity      The method getTitleAttribute() has a Cyclomatic Complexity of 12. The configured cyclomatic complexity threshold is 10.
- Modules/Lang/app/Models/Post.php:288                                                              CyclomaticComplexity      The method getGuidAttribute() has a Cyclomatic Complexity of 11. The configured cyclomatic complexity threshold is 10.
- Modules/Lang/app/Providers/LangServiceProvider.php:49                                             CyclomaticComplexity      The method registerFilamentLabel() has a Cyclomatic Complexity of 10. The configured cyclomatic complexity threshold is 10.
- Modules/Lang/docs/italian-text-audit-script.php:8                                                 ExcessiveMethodLength     The function auditItalianTextInNonItalianFiles() has 141 lines of code. Current threshold is set to 100. Avoid really long methods.
- Modules/Lang/docs/italian-text-validation-refined.php:9                                           CyclomaticComplexity      The function auditRealItalianText() has a Cyclomatic Complexity of 13. The configured cyclomatic complexity threshold is 10.
- Modules/Lang/docs/italian-text-validation-refined.php:9                                           ExcessiveMethodLength     The function auditRealItalianText() has 245 lines of code. Current threshold is set to 100. Avoid really long methods.

## Stato architetturale

- Nessuna violazione `extends \Filament\...` diretto rilevata (regola XotBase rispettata).

## Azioni consigliate

- Convertire le 3 Action con Facade dirette al pattern QueueableAction (niente facade nella cartella Actions).
- Rifattorizzare i metodi/classi elencati sopra (complessità ciclomatica/NPath oltre soglia).

## Confronto con gli altri moduli (rapporto test/app)

| Modulo | app | test | % | facade-in-Actions |
|---|---|---|---|---|
| Activity | - | - | 127% | 5 |
| AI | - | - | 42% | 2 |
| Blog | - | - | 0% | 2 |
| Cms | - | - | 102% | 1 |
| Comment | - | - | 26% | 2 |
| Employee | - | - | 26% | 1 |
| Gdpr | - | - | 52% | 4 |
| Geo | - | - | 41% | 34 |
| Job | - | - | 21% | 3 |
| Lang | - | - | 30% | 3 |
| Media | - | - | 11% | 10 |
| Notify | - | - | 61% | 21 |
| Rating | - | - | 7% | 0 |
| Seo | - | - | 100% | 0 |
| modulo operativo | - | - | 2% | 0 |
| Tenant | - | - | 75% | 6 |
| UI | - | - | 34% | 4 |
| User | - | - | 23% | 4 |
| Xot | - | - | 28% | 57 |



## Come migliorare — modifiche effettive da fare

### 1. Rimuovere le Facade da `app/Actions/`

Regola del progetto (skill `queueable-action-trait`): nelle Action **niente Facade**, le dipendenze si iniettano nel costruttore — il container le risolve automaticamente quando l'Action viene chiamata con `app(XxxAction::class)->execute(...)`.

Facade usate in questo modulo e relativa dipendenza da iniettare al loro posto:

| Facade | Inietta invece |
|---|---|
| `File::` | `Illuminate\Filesystem\Filesystem` |

**Esempio concreto** — `Modules/Lang/app/Actions/SaveTransAction.php`:

```php
// PRIMA
use Illuminate\Support\Facades\Http;

class XxxAction
{
    use QueueableAction;

    public function execute(string $arg): mixed
    {
        $response = Http::get($url);
        // ...
    }
}

// DOPO
use Illuminate\Http\Client\Factory as HttpFactory;

class XxxAction
{
    use QueueableAction;

    public function __construct(private readonly HttpFactory $http)
    {
    }

    public function execute(string $arg): mixed
    {
        $response = $this->http->get($url);
        // ...
    }
}
```

Vantaggio pratico: l'Action diventa testabile senza `Http::fake()` globale — nei test Pest si passa un mock/fake del client via `app()->instance(HttpFactory::class, $fakeClient)` o via binding nel service provider di test.

File da convertire in questo modulo (elenco sopra in "Numeri"), uno alla volta, con `php -l` + PHPStan L max sul singolo file dopo ogni modifica.

### 2. Ridurre la complessità ciclomatica

Metodi/classi oltre soglia (10 per metodo, 50 per classe) in questo modulo:

- Modules/Lang/app/Actions/Filament/AutoLabelAction.php:32                                          CyclomaticComplexity      The method execute() has a Cyclomatic Complexity of 34. The configured cyclomatic complexity threshold is 10.
- Modules/Lang/app/Filament/Forms/Components/NationalFlagSelect.php:82                              CyclomaticComplexity      The method getFilteredCountryOptions() has a Cyclomatic Complexity of 17. The configured cyclomatic complexity threshold is 10.
- Modules/Lang/app/Models/Post.php:252                                                              CyclomaticComplexity      The method getTitleAttribute() has a Cyclomatic Complexity of 12. The configured cyclomatic complexity threshold is 10.
- Modules/Lang/app/Models/Post.php:288                                                              CyclomaticComplexity      The method getGuidAttribute() has a Cyclomatic Complexity of 11. The configured cyclomatic complexity threshold is 10.
- Modules/Lang/app/Providers/LangServiceProvider.php:49                                             CyclomaticComplexity      The method registerFilamentLabel() has a Cyclomatic Complexity of 10. The configured cyclomatic complexity threshold is 10.
- Modules/Lang/docs/italian-text-validation-refined.php:9                                           CyclomaticComplexity      The function auditRealItalianText() has a Cyclomatic Complexity of 13. The configured cyclomatic complexity threshold is 10.

Tecnica di refactoring consigliata: **estrarre ogni ramo condizionale in un metodo privato dedicato**, o sostituire lunghe catene if/elseif con una `match()` che delega a metodi/Action più piccoli. Esempio:

```php
// PRIMA — un metodo con 15+ rami
public function resolveType(string $type): string
{
    if ($type === "a") { /* ... */ }
    elseif ($type === "b") { /* ... */ }
    // ... altri 10+ rami
}

// DOPO — dispatch table, ogni ramo è un metodo testabile singolarmente
public function resolveType(string $type): string
{
    return match ($type) {
        "a" => $this->resolveA(),
        "b" => $this->resolveB(),
        default => throw new \InvalidArgumentException("Unknown type: {$type}"),
    };
}
```

Ogni `resolveX()` estratto scende sotto soglia 10 e diventa testabile in isolamento con un test Pest dedicato.



---

## Fonte: `docs/bmad/code-redundancy-audit.md`

---
qmd: "lang bmad code redundancy audit md"
title: "Code redundancy audit — Lang"
type: source
status: draft
tags: [code-audit, redundancy, dry, second-brain, module]
created: "2026-05-26"
updated: "2026-05-26"
owner: "Lang"
issue: "https://github.com/provtv/base_ptv_fila5_mono/issues/150"
---

# Code redundancy audit — Lang

## Scopo

Ridurre rumore, duplicazione e ambiguita' nel codice di questo module, senza perdere conoscenza storica.

## Metriche

| Voce | Valore |
|---|---:|
| File PHP analizzati | 84 |
| Rischio ridondanza | medium |
| Basename duplicati locali | 2 |
| Hash normalizzati duplicati cross-owner | 4 |
| Class/trait/interface name ripetuti nel monorepo | 12 |
| File grandi >=350 righe | 0 |
| File PHP con marker Git | 0 |

## Evidenze

### Basename duplicati locali
- `2024_03_20_000001_create_language_lines_table.php` x3
- `language-switcher.blade.php` x2

### File grandi
- Nessuno sopra soglia.

### Nomi classe ripetuti
- `RouteServiceProvider`
- `EventServiceProvider`
- `extends`
- `BaseModel`
- `Dashboard`
- `AdminPanelProvider`
- `BaseMorphPivot`
- `TransCollectionAction`
- `Post`
- `Change`
- `ThemeComposer`
- `AutoLabelAction`

## Consigli

- Unificare codice uguale in classi base Xot, trait o action riusabili.
- Prima di estrarre astrazioni, verificare se la duplicazione rappresenta differenze di dominio reali.
- Spostare decisioni stabili nel wiki owner; lasciare nei docs solo puntatori DRY.

## Dubbi e perplessita

- Alcuni duplicati possono essere intenzionali per isolamento modulare.
- I file grandi non sono automaticamente sbagliati: sono priorita' di review, non condanne.
- Evitare refactor globali senza test o issue dedicata.

## Zen, politica, religione, filosofia

- Zen: togliere il superfluo prima di inventare architettura.
- Politica: ogni modulo deve custodire il proprio confine; la base comune non deve diventare dominio nascosto.
- Religione: DRY e KISS sono dogmi utili solo se servono lo scopo.
- Filosofia: il codice e' memoria operativa; la documentazione spiega perche' esiste.

## Second Brain 2026 — note operative

- Markdown locale + Git restano la base piu' portabile: gli agenti leggono/scrivono file senza database esterni.
- AGENTS.md/SKILL.md devono restare manifest leggeri, con YAML/front matter e routing on-demand.
- I descrittori architetturali navigabili riducono i passi di localizzazione: ogni owner dovrebbe avere mappa scopo -> file chiave.
- AI utile = recupero mirato, non pre-caricamento: report atomici, QMD, issue e log.

## Prossimo passo

Aprire issue mirata per i primi 3 file grandi o per il duplicato cross-owner piu' evidente, poi validare con PHPStan/PHPMD/PHPInsights se si modifica codice.


---

## Fonte: `docs/bmad/coverage.md`

---
title: "coverage"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "coverage"
issues: []
discussions: []
---

# Code Coverage: Lang

**Date:** 2026-01-17
**Date:** 2026-01-17
**Lines Coverage:** N/A (Failed to parse)
**Test Exit Code:** 2

## Output

```text
──────────────────────────────────────────────────  
   FAILED  Modules\Lang\tests\Feature\LangBusinessLogicTest > `Lang Business Lo…  Error   
  Call to a member function connection() on null

  at vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php:1980
    1976▕      * @return \Illuminate\Database\Connection
    1977▕      */
    1978▕     public static function resolveConnection($connection = null)
    1979▕     {
  ➜ 1980▕         return static::$resolver->connection($connection);
    1981▕     }
    1982▕ 
    1983▕     /**
    1984▕      * Get the connection resolver instance.

      [2m+9 vendor frames [22m
  10  Modules/Lang/tests/Feature/LangBusinessLogicTest.php:329

  ──────────────────────────────────────────────────────────────────────────────────────  
   FAILED  Modules\Lang\tests\Feature\LangBusinessLogicTest > `Lang Business Lo…  Error   
  Call to a member function connection() on null

  at vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php:1980
    1976▕      * @return \Illuminate\Database\Connection
    1977▕      */
    1978▕     public static function resolveConnection($connection = null)
    1979▕     {
  ➜ 1980▕         return static::$resolver->connection($connection);
    1981▕     }
    1982▕ 
    1983▕     /**
    1984▕      * Get the connection resolver instance.

      [2m+9 vendor frames [22m
  10  Modules/Lang/tests/Feature/LangBusinessLogicTest.php:349

  ──────────────────────────────────────────────────────────────────────────────────────  
   FAILED  Modules\Lang\tests\Unit\Actions\ReadTranslationFileActionTest > `ReadTransl…   
  Failed asserting that exception of type "Error" matches expected exception "Exception". Message was: "Call to undefined method Illuminate\Container\Container::storagePath()" at
. progetto>_fila5_mono/laravel/vendor/laravel/framework/src/Illuminate/Foundation/helpers.php:933
. progetto>_fila5_mono/laravel/Modules/Lang/tests/Unit/Actions/ReadTranslationFileActionTest.php:58
.

  ──────────────────────────────────────────────────────────────────────────────────────  
   FAILED  Modules\Lang\tests\Unit\Actions\ReadTranslationFileActionTest > `ReadTransl…   
  Expected: <?php\n
  \n
  return [\n
  ... (6 more lines)

  To contain: Text with\nnewlines

  at Modules/Lang/tests/Unit/Actions/ReadTranslationFileActionTest.php:105
    101▕         $phpContent = $this->action->toPhp($translations);
    102▕ 
    103▕         expect($phpContent)->toContain("Text with \\'single\\' and \\\"double\\\" quotes");
    104▕         expect($phpContent)->toContain('Text with \\\\ backslashes');
  ➜ 105▕         expect($phpContent)->toContain('Text with\\nnewlines');
    106▕     });
    107▕ 
    108▕     test('handles deeply nested arrays', function () {
    109▕         $translations = [

  1   Modules/Lang/tests/Unit/Actions/ReadTranslationFileActionTest.php:105


  Tests:    16 failed, 14 passed (37 assertions)
  Duration: 1.44s


```

---

## Fonte: `docs/bmad/database-model-coverage.md`

---
qmd: "lang bmad database model coverage md"
bmad: true
module: Lang
---
# Lang — Copertura Model / Migration / Seeder / Factory

Stato: colmato il gap su `LanguageLine` (mancavano factory e seeder). Documentati gli skip su
`TranslationFile` (Sushi, no tabella) e sulle classi base astratte.

## Modelli concreti (`app/Models/`)

| Modello | Tabella | Migration | Factory | Seeder |
|---|---|---|---|---|
| `LanguageLine` | `language_lines` | OK | `LanguageLineFactory` (nuovo) | `LanguageLineSeeder` (nuovo) |
| `Translation` | `translations` | OK | `TranslationFactory` | `TranslationSeeder` |
| `Post` | `posts` | OK | `PostFactory` | `PostSeeder` |
| `TranslationFile` | nessuna (Sushi) | SKIP (vedi sotto) | `TranslationFileFactory` | `TranslationFileSeeder` |

`LangDatabaseSeeder` ora orchestra i seeder via `$this->call([...])`:
`LanguageLineSeeder`, `TranslationSeeder`, `PostSeeder`, `TranslationFileSeeder`.
`LanguageLineSeeder` è idempotente su `(group, key, locale)` con chiavi reali di framework
(`auth`, `pagination`), non inventate.

## Skip motivati

| Elemento | Tipo | Motivo skip |
|---|---|---|
| `TranslationFile` | modello **Sushi** (read-only da filesystem lang) | nessuna migration/tabella DB: le righe derivano dai file di traduzione via `GetAllTranslationAction`. Factory/seeder esistono come stub (contratto di scaffolding) ma non popolano una tabella. |
| `BaseModel`, `BaseModelLang`, `BaseMorphPivot` | classi astratte | non istanziabili, nessuna tabella propria |
| `Contracts/`, `Policies/`, `Traits/` | interfacce/policy/trait | non sono modelli concreti |
| `Post.php.fixed`, `post.php.fixed` | file `.fixed` (backup, non caricati dall'autoloader) | non sono classi PHP attive |

## Note

- `LanguageLine` è l'override DB delle traduzioni (spatie/laravel-translation-loader); la tabella
  `language_lines` ha unique `(group, key, locale)` e colonna `text` JSON.
- Namespace: `Modules\Lang\Database\Seeders`, `Modules\Lang\Database\Factories`.


---

## Fonte: `docs/bmad/decision-log.md`

---
title: "Decision log — Lang"
type: decision-log
status: active
updated: 2026-11-16
bmad: true
module: Lang
qmd: "decision log Lang tracker chiavi mancanti DB registerTranslator Post fuori scope config lang.php morta SaveTransAction solo local test coverage"
related:
  - ./audits/lang-audit.md
  - ./architecture.md
  - ./epics.md
---

# Decision log — Lang

Le voci di esempio fittizie del template precedente («Filament Widget invece di Livewire» e simili) sono state rimosse: non descrivevano il modulo.

| ID | Data | Stato | Decisione | Perché | Evidenza |
|---|---|---|---|---|---|
| D-4 | 2026-11-16 | PROPOSTA | Sostituire i 4 test "coverage" (2.248 r.) con test di comportamento (`AutoLabelAction`, `SaveTransAction`, policy) | Nominati per la percentuale; non proteggono lo scopo | `tests/Unit/Lang{HundredPercentCoverage,FinalGaps,CoverageGaps,CoverageBoost}Test.php` |
| D-3 | 2026-11-16 | **APERTA** | `Post` resta in Lang o esce? | Modello editoriale senza consumatori fuori da Lang; confine poco chiaro | `Models/Post.php`, `PostPolicy`, 5 migration, `PostSeeder` |
| D-2 | 2026-11-16 | **APERTA** | Tracker DB «chiavi mancanti»: cablare (`registerTranslator` + `TranslatorTrait`, una sola versione) o ritirare (`Translation`, `LanguageLine`, `TranslatorAdapter`, sonda) | Oggi non è cablato: `translations` non si popola | `LangServiceProvider.php:43,147`, `TranslatorTraitPhpstanProbe.php:13` |
| D-5 | 2026-12-23 | APPROVATA | Chiavi mancanti mai scritte da una visita, neanche in locale; interruttore in `laravel/config/lang.php` (`LANG_SAVE_MISSING_TRANSLATIONS`) | In locale ogni visita sporcava i file di lingua: 171 file con voci del menu utente inerti (#1284) | [ADR 0010](decisions-01.md), `SaveTransAction.php` |
| D-1 | 2026-11-16 | FATTA 2026-12-23 (chiave tolta, ADR 0010) | Eliminare `config/lang.php` (o caricarla come `lang.*`) e togliere `save_missing_translations => true` | Config mai letta; il valore `true` contraddice il default reale (`isLocal()`) | `config/lang.php:211`, `SaveTransAction.php:33` |
| D-0 | data non tracciata nel codice | APPROVATA (storica) | Scrittura automatica delle chiavi mancanti solo in `local` (C-05, DCP-282) | In produzione un file di lingua riscritto a runtime può restare a metà e dare 500 | `SaveTransAction.php:19-34` |

## D-2 — opzioni

| Opzione | Pro | Contro |
|---|---|---|
| A. Cablare | chiavi mancanti visibili su DB anche in produzione | scrive nel DB a ogni richiesta con chiave mancante; serve limite/coda |
| B. Ritirare | meno codice, un solo meccanismo (file) | si perde la traccia delle chiavi mancanti fuori da `local` |

Raccomandazione: B se il committente accetta che la traccia resti solo in sviluppo; A solo con scrittura in coda. Decide il committente.


---

## Fonte: `docs/bmad/epics/module-roadmap.md`

---
title: "Lang — epic roadmap BMAD"
type: epic
status: active
module: Lang
created: 2026-09-28
updated: 2026-09-28
qmd: "Lang epic roadmap qualità architettura test documentazione"
---
# Lang — epic roadmap

## Epic A — Contratto e architettura

Documentare API pubbliche, dipendenze, confini e invarianti del modulo.

## Epic B — Qualità verificabile

Ridurre finding PHPStan, mantenere test Pest eseguibili e registrare evidence ripetibile.

## Epic C — UX e integrazione

Verificare parità Form/Table, traduzioni, autorizzazioni, error handling e integrazioni dichiarate.

## Epic D — Documentazione viva

Collegare ogni decisione a story BMAD, mantenere il second brain e chiudere i duplicati senza cancellare storia.

## Definition of Done

- acceptance criteria verificabili;
- lock rispettati;
- PHPStan/Pest/gate applicabili eseguiti;
- documentazione del modulo aggiornata;
- esito reale riportato in `docs/sprint-status.yaml`.



---

## Fonte: `docs/bmad/epics/translation-infrastructure.epic.md`

---
status: active
title: "Lang — epic 5.252: infrastruttura traduzioni e file"
type: epic
tags: [lang, epic, translations, i18n, localization, infrastructure]
created: 2026-09-28
updated: 2026-09-28
qmd: "Lang epic traduzioni file localizzazione infrastructure"
related:
  - ../architecture.md
  - ../architecture/module-boundary.md
  - ../brainstorming.md
  - ./module-roadmap.md
  - ../stories/0074-module-bmad-audit-lang-baseline-analisi-completa.story.md
---

# Epic 5.252 — infrastruttura traduzioni e file di localizzazione

> **SUMMARY**: epic per documentare l'infrastruttura delle traduzioni nel
> modulo `Modules\Lang`: lettura/scrittura file, sincronizzazione, action di
> traduzione, adapter e config. Scope: documentazione derivata dal codice reale,
> zero modifiche PHP. Grounded in `app/Actions/`, `app/Adapters/`,
> `app/Models/`, `config/`.

## Scope

Il modulo Lang gestisce localizzazione e traduzioni (i18n/l10n) su 3 linguaggi,
con action per leggere/scrivere/sincronizzare file PHP, un adapter che
estende il traduttore Laravel e risorse Filament per la gestione. Questa epic
documenta:

1. Action di traduzione in `app/Actions/`
2. Adapter `TranslatorAdapter` in `app/Adapters/`
3. Provider con traits in `app/Providers/Traits/`
4. Modelli `LanguageLine`, `Translation`, `TranslationFile`
5. Config `config/config.php` e `config/lang.php`
6. Lang files in `lang/` e `resources/lang/`

## Fonti verificate

| Fonte | Path |
|---|---|
| Actions | `app/Actions/` (14 file) |
| Adapter | `app/Adapters/TranslatorAdapter.php` |
| Models | `app/Models/` (8 file) |
| Traits | `app/Models/Traits/` (2 file + 4 subdir) |
| Contracts | `app/Models/Contracts/HasTranslationsContract.php` |
| Provider traits | `app/Providers/Traits/TranslatorTrait.php` |
| Resources | `app/Filament/Resources/` (2 resource) |
| Config | `config/config.php`, `config/lang.php` |
| Lang files | `lang/en/` (~26 file), `lang/de/` (~15 file), `resources/lang/it/` |
| Migrations | `database/migrations/` (5 file) |
| Tests | `tests/` (62 file) |

## Task

- [x] T1 — Inventariare action traduzione in `app/Actions/`
- [x] T2 — Documentare `TranslatorAdapter` e provider traits
- [x] T3 — Mappare modelli e traits in `app/Models/`
- [x] T4 — Redigere `architecture.md` (indice root → shard)
- [x] T5 — Redigere `README.md` (indice verificato)
- [x] T6 — Redigere `quick-reference.md` e `setup-guide.md`

## Acceptance Criteria

- [AC1] Tutte le action in `app/Actions/` sono documentate con file e scopo
- [AC2] `TranslatorAdapter` estende `LaravelTranslator` — verificato
- [AC3] Config e lang files documentati con path reali
- [AC4] Migrazioni duplicate segnalate (`database/migrations/` vs `database/Migrations/`)
- [AC5] Nessun file PHP modificato (`git status` mostra solo `docs/`)
- [AC6] Ogni path citato nel corpo esiste: `test -e <path>` verificato

## Rischi

- Migrazione duplicata in `database/Migrations/` può confondere
- Adapter estende Laravel core — fragilità al upgrade

## DoD

- Documentazione infrastruttura traduzione completa e linkata
- Tutti i path verificati con `test -e`
- Lock rispettati per ogni scrittura
- Esito riportato in story correlata


---

## Fonte: `docs/bmad/epics.md`

---
title: "Epics — Lang"
type: epics
status: active
updated: 2026-11-16
bmad: true
module: Lang
qmd: "epics Lang tracker chiavi mancanti test comportamento config morta Post docs LocaleSwitcherRefresh hardcoded story acceptance"
related:
  - ./audits/lang-audit.md
  - ./decision-log.md
  - ./piano-miglioramento.md
---

# Epics — Lang

Sostituisce il template con segnaposto. Ogni epic nasce da un finding dell'[audit](product-stories-01.md); formato: obiettivo, Acceptance (AC), task.

## E1 — Tracker «chiavi mancanti» (P1-1, D-2)

**Obiettivo:** una chiave mancante lascia una traccia affidabile, oppure il meccanismo morto sparisce.

- AC1: D-2 decisa dal committente (cablare o ritirare).
- AC2 (cablare): `registerTranslator()` chiamato da `boot()` con `TranslatorTrait` come unica versione; Pest: `trans('x::y.z')` assente → una riga in `translations`.
- AC2 (ritirare): via `TranslatorAdapter`, `RecordMissingTranslationAction`, `TranslatorTraitPhpstanProbe`, `Translation`/`LanguageLine` e relative migration additive di chiusura (mai `drop` senza approvazione dati).
- Task: lock, decisione, implementazione, PHPStan, Pest.

## E2 — Suite verde su scratch DB (P1-3)

**Obiettivo:** `Modules/Lang/tests/Feature` verde.

- AC1: migration `2026_11_05_100000_update_user_id_uuid_on_{posts,translations}_table` applicate al DB sorgente (additive, a cura di chi gestisce quel DB).
- AC2: `pest-scratch-db.sh Modules/Lang/tests/Feature` → 0 fail.

## E3 — Test di comportamento al posto di quelli «coverage» (D-4)

- AC1: Pest per `AutoLabelAction` (chiave presente / assente / `FIX:`), `SaveTransAction` (`execute` filtrato, `persist` diretto, file illeggibile non riscritto), policy (`lang::admin` bypass; utente senza permesso → false).
- AC2: i 4 file `Lang*CoverageTest`/`FinalGaps` rimossi o ridotti; un solo albero `tests/Unit`.

## E4 — Il modulo rispetta la propria regola (P2)

- AC1: `LocaleSwitcherRefresh.php:34,45` senza stringhe letterali (chiavi in `lang/it`).
- AC2: `rg "->label\('[A-Za-z]" app` = 0 (esclusi `AutoLabelAction` e `TranslationEditor` con `''`).

## E5 — Docs e debito (P1-2, P2)

- AC1: `docs/business-logic-overview.md` allineato (rimossi `ValidateTranslationsAction`, `LangResource`).
- AC2: D-1 attuata (`config/lang.php` tolto o caricato come `lang.*`).
- AC3: D-3 decisa (`Post` resta o esce con story dedicata).
- AC4: `WriteTranslationFileAction`/`ReadTranslationFileAction` cancellate (0 caller) o cablate; `tableCreate` triplicate documentate/ridotte.
- AC5: `GetTransPathAction` valida namespace e locale su allowlist.


---

## Fonte: `docs/bmad/filament-blueprint.md`

---
title: "Filament Blueprint: Lang"
type: filament-blueprint
status: active
module: Lang
created: 2026-10-16
updated: 2026-11-05
tags: [bmad, filament, blueprint, lang]
qmd: "filament blueprint lang xotbase resource widget migrations schema ownership table name user interface"
related:
  - ./bmad-planning.md
  - ./brainstorming.md
  - ../migrations.md
  - ../../../Xot/docs/wiki/rules/migration-filename-from-model-name.md
---

# Scopo

Contratto Filament del modulo **Lang**: chrome BO e/o widget FO senza violare
i confini di dominio.

## Persistenza e confine con le migrazioni

Il Blueprint descrive il contratto dell'interfaccia Filament; non è owner dello
schema né del naming delle migrazioni. `TranslationFile` è un modello Sushi
in-memory e non richiede una tabella. Gli schemi persistenti di `Post` e
`Translation` sono governati dalle migrazioni Lang e dalla convenzione Xot:
vedere [migrations.md](domain-08.md#migrations-e1c370534d) e
[Xot migration naming](../../../Xot/docs/wiki/reference/raccolta-architettura.md#migration-filename-from-model-name-a7d2ce613a).
Il formato per nuove migrazioni è
`YYYY_MM_DD_HHMMSS_<azione>_<tabella_plurale>_table.php`; quando il nome non è
`create_*_table`, dichiarare `$model_class`. La regola non introduce Resource o
campi Filament nuovi: questo Blueprint registra il confine e collega alla fonte
owner.

## Regole non negoziabili

1. Estendere solo `XotBaseResource` / `XotBaseWidget` / basi Xot: mai classi Filament dirette.
2. Nessun `->label()` hardcoded: chiavi in `lang/<locale>/` del modulo.
3. Business logic nelle Actions del modulo, non nei form hooks grassi.
4. FO: widget montati esplicitamente; non abusare `discoverWidgets` per chrome.

## Resource / widget

- `TranslationFileResource`

## Form / Table / Infolist

Preferire triad schema dedicati (`*Form`, `*Table`, `*Infolist`) quando la Resource
cresce oltre pochi campi. Enum tipizzati al posto di option array.

## Policy e tenant

Ogni query Filament rispetta tenant + policy del modello owner. Nessun elenco
cross-tenant per comodita admin.

## Related

- Planning: [bmad-planning.md](domain-28.md#bmad-planning-355dbd317e)
- Brainstorming: [brainstorming.md](domain-28.md#brainstorming-7630b6d385)


---

## Fonte: `docs/bmad/index.md`

---
created: 2026-12-01
status: active
updated: 2026-12-16
title: Lang — indice BMAD
type: index
tags: [docs, bmad, lang]
qmd: "Lang indice BMAD documentazione"
---

# Lang — indice BMAD

## Canonico

- [Entry point audit 2026-11-16](product-stories-01.md): [purpose](product-stories-01.md), [architecture](product-stories-01.md), [decision-log](product-stories-01.md), [epics](product-stories-01.md), [brainstorming](product-stories-01.md), [audit](product-stories-01.md), [piano](product-stories-01.md), [story](product-stories-03.md)
- [README BMAD](product-stories-01.md)
- [Architettura](./architecture/)
- [Brainstorming](./brainstorming/)
- [Epiche](./epics/)
- [Stories](../stories/)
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


---

## Fonte: `docs/bmad/livewire-inventory.md`

---
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire inventory"
issues: []
discussions: []
title: "Inventario Lang — Livewire HTTP → widget"
type: inventory
module: Lang
status: approved
track: campaign
related:
  - ./livewire-widget-conversion.md
  - ./livewire-widget-architecture.md
  - ./livewire-widget-prd.md
  - ./livewire-widget-tech-spec.md
  - ./livewire-widget-epics.md
  - ../wiki/reference/raccolta-storie-e-requisiti.md#livewire-widget-decision-log-ffde0d1b90
  - ../../Xot/docs/bmad/livewire-widget-project-context.md
  - ../../Cms/docs/bmad/livewire-inventory.md
  - ../../UI/docs/bmad/livewire-widget-project-context.md
  - ../stories/0046-retire-lang-http-switchers.story.md
---

# Inventario: Livewire HTTP → Filament (Lang)

**Solo documentazione. Nessun PHP toccato in questo audit.**

SSoT del modulo Lang per la campagna Livewire → Filament widget; formato e metodo come [Modules/Cms/docs/bmad/livewire-inventory.md](../../Cms/docs/bmad/livewire-inventory.md).

> **Stato 2026-09-21 (post 12.1):** HTTP `Switcher`/`Change` ritirati. Header FO monta `LanguageSwitcherWidget` via FQCN. `View\Components\LanguageSwitcher` resta inerte. Story [12.1](product-stories-02.md) `done`.

## Metodo (comandi eseguiti, non assunti)

```bash
find Modules/Lang/app/Http/Livewire -type f
cat Modules/Lang/app/Http/Livewire/_components.json
git status --short -- Modules/Lang                              # → M Change.php, D Switcher.php
grep -rn "livewire:lang\|lang\.change\|lang\.switcher" --include="*.blade.php" --include="*.php" .
grep -rn "LanguageSwitcherWidget" --include="*.blade.php" Modules Themes
grep -rn "renderHook\|RenderHook" Modules/*/app/Providers/Filament/*.php
```

## Le classi in gioco

### 1. `Http\Livewire\Lang\Switcher` — ritirato

File assente. Alias `lang.switcher` assente da `_components.json` (`[]`).

### 2. `Http\Livewire\Lang\Change` — ritirato

File assente. Vista HTTP `lang::livewire.lang.change` assente.

Montaggio FO: `Modules/UI/resources/views/components/headernav/simple.blade.php` usa

```blade
@livewire(\Modules\Lang\Filament\Widgets\LanguageSwitcherWidget::class)
```

I due tag Cms headernav restano senza `lang.change` (commenti morti rimossi). Nessun render hook Lang nei PanelProvider.

### 3. `Filament\Widgets\LanguageSwitcherWidget` — unico switcher vivo

`$isDiscovered = false`. Lingue da `LaravelLocalization::getSupportedLocales()`. URL e redirect 303 da `getLocalizedURL()`. Vista `lang::filament.widgets.language-switcher`.

`Modules/Lang/app/Filament/Widgets/LanguageSwitcherWidget.php` (175 righe) è stato **riscritto correttamente** il 21/09/2026 (verificato via `git diff` e lettura integrale):

- `$isDiscovered = false` (riga 24): chrome tema, non card dashboard.
- `canView()` (righe 32-35) → `config('lang.language_switcher.enabled', true)`.
- `getAvailableLocales()` (righe 70-96) usa `LaravelLocalization::getSupportedLocales()` (riga 73) — il vecchio fallback fisso it/en/de non c'è più.
- `getLanguageUrl()` (righe 113-128) usa `LaravelLocalization::getLocalizedURL()` (riga 118) con fallback `'/'.$locale` (righe 119-125).
- `changeLanguage()` (righe 101-108) fa `redirect($url, 303)` — parità di comportamento con il vecchio `Change::mount()` raggiunta **nel codice**.
- Vista `lang::filament.widgets.language-switcher` (riga 27) → `Modules/Lang/resources/views/filament/widgets/language-switcher.blade.php`.

Ma il gap di **collegamento** è chiuso: headernav UI monta il FQCN.

### 4. `View\Components\LanguageSwitcher` — wrapper inerte

`Modules/Lang/app/View/Components/LanguageSwitcher.php` istanzia il widget nel costruttore (riga 28), ma la registrazione Blade resta commentata (`Modules/Lang/app/Providers/LangServiceProvider.php:42`) e `_components.json` dei View Components elenca solo `flag`. Non raggiungibile come `<x-lang::language-switcher>`.

## Verifica del montaggio: tabella repo-wide

| Meccanismo | Dove si cerca | Esito |
|---|---|---|
| `<livewire:lang.*>` attivi | grep blade/php/json | zero |
| `@livewire` FQCN widget | UI headernav | `LanguageSwitcherWidget::class` |
| Render hook panel | `Modules/*/app/Providers/Filament/*.php` | Nessun hook Lang |
| Alias registrati | `_components.json` | `[]` |

## Classificazione

| Classe | Cluster | Esito |
|---|---|---|
| `Http\Livewire\Lang\Switcher` | **B** | Ritirato |
| `Http\Livewire\Lang\Change` | **B** | Ritirato; header usa il widget |
| `Filament\Widgets\LanguageSwitcherWidget` | gemello B | Montato in UI headernav via FQCN |

**Cluster A: zero candidati.** Nessun render hook Lang in alcun panel provider.

**Cluster C: zero componenti.** Nessuna pagina a tutto schermo nel modulo.

## Verdetto

Campagna Lang **chiusa** (story 12.1 `done`): un solo switcher, il widget Filament, cablato nel tema. Non creare altri switcher. Wrapper Blade resta inerte.

## Riferimenti correlati (non SSoT, coerenti col verdetto)

- [livewire-widget-conversion.md](product-stories-01.md) — puntatore al canone
- [livewire-widget-architecture.md](product-stories-01.md)
- [livewire-widget-brainstorming.md](product-stories-01.md)
- [livewire-widget-decision-log.md](domain-28.md#livewire-widget-decision-log-ffde0d1b90)
- [livewire-widget-epics.md](product-stories-01.md)
- [livewire-widget-prd.md](product-stories-01.md)
- [livewire-widget-product-brief.md](domain-28.md#livewire-widget-product-brief-c720f95d37)
- [livewire-widget-project-context.md](domain-28.md#livewire-widget-project-context-17f32edc3e)
- [livewire-widget-tech-spec.md](product-stories-01.md)
- [livewire-widget-ux.md](domain-28.md#livewire-widget-ux-66994ff207)

## Successo

- [x] Inventario completo del modulo (2 classi HTTP + 1 widget + 1 wrapper, verificati riga per riga)
- [x] Verifica montaggio in tutto il repo (provider, blade, rotte, cache alias)
- [x] Gemello widget verificato esistente e allineato a `LaravelLocalization`
- [x] HTTP Switcher/Change ritirati; widget montato in UI headernav
- [x] Nessuna story di conversione duplicata: 12.1 `done`


---

## Fonte: `docs/bmad/livewire-widget-architecture.md`

---
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire widget architecture"
issues: []
discussions: []
title: "Architecture — Lang"
type: architecture
module: Lang
related:
  - ./livewire-inventory.md
  - ./livewire-widget-prd.md
---

# Architecture Lang

```
UI components/headernav/simple.blade.php:60 → <livewire:lang.change> (HTTP, ancora attivo)
Http/Livewire/Lang/Switcher → file ritirato (21/09), alias stale in _components.json
Http/Livewire/Lang/Change → ancora presente: swap tag → poi delete (ordine in story 12.1)
Filament/Widgets/LanguageSwitcherWidget → pronto (LaravelLocalization, righe 70-128), non montato
View\Components\LanguageSwitcher → wrapper inerte (registrazione commentata, LangServiceProvider.php:42)
```

ADR: non creare `LangChangeWidget`. Dettaglio e citazioni: [livewire-inventory.md](product-stories-01.md) — stato volatile, rieseguire i grep prima di agire.


---

## Fonte: `docs/bmad/livewire-widget-brainstorming.md`

---
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire widget brainstorming"
issues: []
discussions: []
title: "Brainstorming — due HTTP identici"
type: brainstorming
module: Lang
related:
  - ./livewire-inventory.md
---

# Brainstorming

Change e Switcher erano copy-paste (stesso `mount()`, stessa vista `lang::livewire.lang.change`). Tenerne uno HTTP sarebbe comunque un gemello del widget.

**Stato (21/09, verificato):** `Switcher.php` ritirato; `Change.php` ancora montato in `UI headernav:60`; `LanguageSwitcherWidget` corretto ma senza consumatori. Ritiro di `Change` subordinato allo swap del tag — ordine e AC in story 12.1 (`blocked`).


---

## Fonte: `docs/bmad/livewire-widget-conversion.md`

---
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire widget conversion"
issues: []
discussions: []
title: "Conversione Livewire → widget — Lang"
type: pointer
module: Lang
related:
  - ./livewire-inventory.md
---

# Lang — canone

SSoT: [livewire-inventory.md](product-stories-01.md). Story 12.1 `blocked`: `Switcher` ritirato, `Change` ancora montato via `<livewire:lang.change>` in `Modules/UI/.../headernav/simple.blade.php:60`. SSoT futuro: `LanguageSwitcherWidget` (già allineato a `LaravelLocalization`, non ancora montato). Non creare un terzo switcher.


---

## Fonte: `docs/bmad/livewire-widget-epics.md`

---
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire widget epics"
issues: []
discussions: []
title: "Epics — Lang Livewire"
type: epics
module: Lang
related:
  - ../stories/0046-retire-lang-http-switchers.story.md
  - ./livewire-inventory.md
---

# Epic 12

| ID | Intent | Status |
|----|--------|--------|
| 12.1 | Ritiro Change+Switcher HTTP su widget | **blocked** — Switcher ritirato, Change ancora montato (`UI headernav:60`), widget pronto ma non agganciato; residui e ordine in [livewire-inventory.md](product-stories-01.md) |


---

## Fonte: `docs/bmad/livewire-widget-prd.md`

---
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire widget prd"
issues: []
discussions: []
title: "PRD — Lang Livewire"
type: prd
module: Lang
related:
  - ./livewire-inventory.md
---

# PRD Lang

### FR-L001 [MUST] HTTP Switcher e Change assenti. — **parziale**: `Switcher.php` cancellato (alias `lang.switcher` stale in `_components.json`); `Change.php` presente e montato (`UI headernav:60`).
### FR-L002 [MUST] Widget + Blade wrapper restano. Nessuna terza classe. — soddisfatto; wrapper inerte (registrazione commentata).
### FR-L003 [SHOULD] Parità URL localizzati. — **chiuso nel codice**: widget usa `LaravelLocalization::getSupportedLocales()`/`getLocalizedURL()` (righe 73, 118) + redirect 303. Manca solo lo swap del mount.


---

## Fonte: `docs/bmad/livewire-widget-tech-spec.md`

---
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "livewire widget tech spec"
issues: []
discussions: []
title: "Tech spec — Lang ritiro"
type: tech-spec
module: Lang
related:
  - ./livewire-inventory.md
  - ./livewire-widget-prd.md
---

# Tech spec Lang

Stato verificato 21/09 (story 12.1 `blocked`, ordine obbligato):

1. Swap `Modules/UI/.../headernav/simple.blade.php:60`: `<livewire:lang.change>` → `@livewire(\Modules\Lang\Filament\Widgets\LanguageSwitcherWidget::class)`.
2. Delete `app/Http/Livewire/Lang/Change.php` (+ vista orfana `livewire/lang/change.blade.php` a valle).
3. `_components.json` → `[]` (oggi elenca `lang.change` + `lang.switcher` stale su classe cancellata).
4. Migrare i test che importano `Switcher` (`LangHundredPercentCoverageTest`, `LangFinalGapsTest`, `LangCoverageGaps`) — oggi rotti per class-not-found.

Parità già nel codice widget: `getSupportedLocales()` riga 73, `getLocalizedURL()` riga 118, redirect 303 righe 101-108. Grep di verifica: `grep -rn "lang\.change\|lang\.switcher\|livewire:lang" .` deve dare zero hit attivi.


---

## Fonte: `docs/bmad/piano-miglioramento.md`

---
title: "Piano di miglioramento — Lang"
type: plan
status: review
updated: 2026-11-16
module: Lang
qmd: "piano miglioramento Lang P1 P2 tracker chiavi mancanti test coverage config morta Post hardcoded sequenza criteri"
related:
  - ./audits/lang-audit.md
  - ./epics.md
  - ./decision-log.md
---

# Piano di miglioramento — Lang

Derivato dall'[audit profondo](product-stories-01.md). Epic e AC: [epics.md](product-stories-01.md). Nessun P0.

## P1

1. **E1** — D-2: cablare o ritirare il tracker DB delle chiavi mancanti.
2. **E2** — applicare le migration `user_id` UUID sul DB sorgente (additive) e riportare `tests/Feature` a verde.
3. **E3** — sostituire i 4 test «coverage» con test di comportamento (D-4).
4. Docs: gap-fill fatto (purpose, architecture, decision-log, epics); resta `docs/business-logic-overview.md` e 111 `.md` con nome non conforme.

## P2

1. **E4** — togliere le 2 stringhe letterali di `LocaleSwitcherRefresh`.
2. D-1 — `config/lang.php` mai letto.
3. D-3 — `Post` dentro Lang.
4. Codice morto: `WriteTranslationFileAction`, `ReadTranslationFileAction`.
5. `GetTransPathAction`: allowlist di namespace e locale (difesa in profondità).
6. Migration `create_*` in 3 generazioni: ridurre con una story additiva.
7. Dipendenze inverse verso moduli verticali: verificare con `rg` (oggi Lang dipende solo da Xot).
8. Profiling N+1 sulle pagine del pannello.

## Sequenza e gate

1. Story disgiunte + lock (`bashscripts/lock/`).
2. PHPStan `Modules/Lang` = 0.
3. Pest mirato su scratch DB: nessun `migrate:fresh`/`RefreshDatabase`/`--force`.
4. Aggiornare [ECC](domain-03.md) e `qmd update`.

## Criteri di completamento

- [ ] D-2 decisa e attuata
- [ ] `tests/Feature` verde su scratch DB
- [ ] 0 file `*CoverageTest`/`FinalGaps`
- [ ] `rg "->label\('[A-Za-z]" app` = 0 fuori eccezioni dichiarate
- [ ] PHPStan `Modules/Lang` = 0


---

## Fonte: `docs/bmad/purpose.md`

---
title: "Scopo BMAD — Lang"
type: concept
status: active
updated: 2026-11-16
module: Lang
qmd: "purpose bmad Lang scopo traduzioni etichette fuori dal codice file di lingua chiavi mancanti stato del codice"
related:
  - ../purpose.md
  - ./audits/lang-audit.md
  - ./architecture.md
  - ./epics.md
---

# Scopo BMAD — Lang

## Lo scopo in una frase

**Lang tiene fuori dal codice ogni parola che un utente legge: nessuna etichetta si scrive dentro una classe, si dichiara in un file di lingua.**

Il perché esteso (regola «niente `->label()`», chiave come ponte, direzioni di miglioramento) è nella SSoT del modulo: [../purpose.md](domain-05.md). Qui solo la sintesi BMAD e il confronto con il codice.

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
| Chiave mancante visibile e non persa | **parziale** — nel file solo in `local`; su DB non cablato | `LangServiceProvider.php:43` ([P1-1](product-stories-01.md#p1-1--il-tracker-chiavi-mancanti-su-db-non-è-cablato)) |
| Il modulo rispetta la propria regola | **violata in 2 punti** | `LocaleSwitcherRefresh.php:34,45` |
| Confini chiari | **da definire** | `Post` (CMS) dentro Lang, nessun consumatore esterno |

## Riferimenti

[Audit](product-stories-01.md) · [Architettura](product-stories-01.md) · [Decision log](product-stories-01.md) · [Epics](product-stories-01.md)


---

## Fonte: `docs/bmad/quick-reference.md`

---
title: "Lang — quick reference"
type: note
tags: [lang, quick-reference, translations, i18n, localization, actions]
created: 2026-09-28
updated: 2026-10-07
qmd: "Lang quick reference traduzioni azioni adapter localizzazione"
related:
  - ./README.md
  - ./setup-guide.md
  - ./architecture/module-boundary.md
---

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
| `LinkedTrait` | `app/Models/Traits/LinkedTrait.php` |

### Trait modello (subdirs)

- `app/Models/Traits/Extras/`
- `app/Models/Traits/Mutators/`
- `app/Models/Traits/Relationships/`
- `app/Models/Traits/Scopes/`

## Contratti

| Contratto | File |
|---|---|
| `HasTranslationsContract` | `app/Models/Contracts/HasTranslationsContract.php` |

## Action principali

| Action | File | Scopo |
|---|---|---|
| `TranslatorAction` | `app/Actions/TranslatorAction.php` | traduzione principale |
| `GetAllTranslationAction` | `app/Actions/GetAllTranslationAction.php` | tutte traduzioni |
| `GetAllModuleTranslationAction` | `app/Actions/GetAllModuleTranslationAction.php` | traduzioni modulo |
| `ReadTranslationFileAction` | `app/Actions/ReadTranslationFileAction.php` | lettura file |
| `WriteTranslationFileAction` | `app/Actions/WriteTranslationFileAction.php` | scrittura file |
| `SyncTranslationsAction` | `app/Actions/SyncTranslationsAction.php` | sincronizza |
| `MergeTranslationsAction` | `app/Actions/MergeTranslationsAction.php` | merge |
| `SaveTransAction` | `app/Actions/SaveTransAction.php` | salva traduzione |
| `GetTransPathAction` | `app/Actions/GetTransPathAction.php` | path traduzione |
| `PublishTranslationAction` | `app/Actions/PublishTranslationAction.php` | pubblica |
| `TransArrayAction` | `app/Actions/TransArrayAction.php` | array traduzione |
| `TransCollectionAction` | `app/Actions/TransCollectionAction.php` | collection |
| `RecordMissingTranslationAction` | `app/Actions/Translation/RecordMissingTranslationAction.php` | registra mancante |
| `AutoLabelAction` | `app/Actions/Filament/AutoLabelAction.php` | label automatiche |

## Adapter

| Adapter | File | Estende |
|---|---|---|
| `TranslatorAdapter` | `app/Adapters/TranslatorAdapter.php` | `LaravelTranslator` |

### Provider trait

- `app/Providers/Traits/TranslatorTrait.php`
- `app/Providers/TranslatorTraitPhpstanProbe.php`

## Resource Filament

| Resource | Directory |
|---|---|
| `LangBaseResource` | `app/Filament/Resources/LangBaseResource.php` |
| `TranslationFileResource` | `app/Filament/Resources/TranslationFileResource/` |
| `Pages/LangBaseCreateRecord` | `app/Filament/Resources/Pages/LangBaseCreateRecord.php` |
| `Pages/LangBaseEditRecord` | `app/Filament/Resources/Pages/LangBaseEditRecord.php` |
| `Pages/LangBaseListRecords` | `app/Filament/Resources/Pages/LangBaseListRecords.php` |
| `Pages/LangBaseViewRecord` | `app/Filament/Resources/Pages/LangBaseViewRecord.php` |

## Widget

| Widget | File |
|---|---|
| `LanguageSwitcherWidget` | `app/Filament/Widgets/LanguageSwitcherWidget.php` |

## View components

| Component | File |
|---|---|
| `Flag` | `app/View/Components/Flag.php` |
| `LanguageSwitcher` | `app/View/Components/LanguageSwitcher.php` |
| `ThemeComposer` | `app/View/Composers/ThemeComposer.php` |

## Casts

| Cast | File |
|---|---|
| `LangField` | `app/Casts/LangField.php` |

## Config

| File | Scopo |
|---|---|
| `config/config.php` | nome, icona (`lang-icon`), navigazione (sort: 50) |
| `config/lang.php` | configurazione lingua |

## Lang files

| Lingua | Path |
|---|---|
| Deutsch | `lang/de/` |
| English | `lang/en/` |
| Italian (resources) | `resources/lang/it/` |

## Pattern del modulo

- Le chiavi di traduzione hanno forma `modulo::file.chiave`; nelle UI mai stringhe hardcoded.
- Nelle firme tipizzare su `HasTranslationsContract`, mai su `BaseModel`.
- `HasStrictTranslations` estende `Spatie\Translatable\HasTranslations` restringendo il tipo di ritorno di `getTranslation()` (normalizza array, bool, float, oggetti stringable); non controlla la presenza delle chiavi nelle altre lingue.
- Sorgenti di traduzione: DB (`LanguageLine`, `Translation`) e file PHP (`lang/<locale>/*.php`, letti da `ReadTranslationFileAction` con `require`, scritti da `WriteTranslationFileAction`). I file di traduzione sono array PHP, non YAML.
- Lingue presenti oggi: `de`, `en` in `lang/`, `it` in `resources/lang/`.
- Il modulo non espone comandi Artisan (`app/Console/Commands/` contiene solo `_components.json`): il sync DB e file passa da `SyncTranslationsAction` e `MergeTranslationsAction`.
- Altri simboli: `TranslationStatusEnum` (`app/Enums/`), `LangData` e `TranslationData` (`app/Datas/`).

## Comandi rapidi (da laravel/)

```bash
php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Lang
./vendor/bin/pint Modules/Lang
./vendor/bin/pest Modules/Lang
```

## Comandi BMAD per Lang

Help: `bmad-help`. Flusso consigliato:

| Fase | Comandi |
|---|---|
| 1 Analisi | `bmad-domain-research` (i18n, locale, pluralizzazione), `bmad-technical-research` (sync file e DB) |
| 2 Pianificazione | `bmad-create-prd`, `bmad-create-architecture` (LanguageLine e file PHP) |
| 3 Soluzione | `bmad-create-epics-and-stories`, `bmad-check-implementation-readiness` |
| 4 Implementazione | `bmad-sprint-planning`, `bmad-create-story`, `bmad-dev-story`, `bmad-code-review` (focus: chiavi mancanti e fallback) |

Agenti: Mary (`bmad-agent-analyst`), John (`bmad-agent-pm`), Winston (`bmad-agent-architect`), Amelia (`bmad-agent-dev`), Quinn (`bmad-agent-qa`).
Scorciatoie: `bmad-quick-dev "<richiesta>"`, `bmad-quick-spec "<richiesta>"`.

## Vedi anche

- [README](product-stories-01.md)
- [Setup guide](product-stories-01.md)
- [Architettura — module boundary](product-stories-01.md)
- [Epic translation infra](product-stories-01.md)


---

## Fonte: `docs/bmad/readme-en.md`

---
title: "🌐 Lang — English presentation"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
---
# 🌐 Lang — English presentation

[![Domain-i18n](https://img.shields.io/badge/Domain-i18n-5E35B1.svg)](#)
[![Laravel 13](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![Current Platform](https://img.shields.io/badge/Platform-progetto corrente-008758.svg)](#)

> **Italian in UI, English in code.** Structured keys, no hardcoded `->label()` — i18n that scales across 20 modules.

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

Frontoffice stack: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5** — see [STORY-133](../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).

---

## Documentation

| Language | Link |
|----------|------|
| 🇮🇹 Presentation | [../README.md](domain-01.md) |
| 🇬🇧 Business card | This file |
| 📚 Technical wiki | [./](./) |

---

**Module** `lang` · **Laraxot** · **Current Platform** · PHPStan 10 · Filament 5


---

## Fonte: `docs/bmad/readme-variante-del-modulo.md`

---
created: 2026-12-01
title: "Lang Module — Documentation"
document_type: story
status: active
updated: 2026-12-16
qmd: "lang bmad readme md"
bmad: true
module: Lang
---

> **Variante arrivata con la sincronizzazione del modulo, non riconciliata.** Collide per maiuscole con `README.md` (stessa cartella) e il contenuto e' diverso, quindi non e' stata fusa: rinominata, nulla e' stato perso. Chi cura il modulo decide cosa tenere (story 1810, voce 1206).

# Lang Module — Documentation

Complete translation and localization management system for Laravel applications.

## Structure (BMAD)

```
docs/
├── README.md                    # This file
├── 00-index.md                 # Documentation index
├── README-en.md                # English version
├── bmad/                        # BMAD — architecture & decisions
│   ├── architecture/           # Design specs & rules
│   │   ├── core-architecture.md
│   │   ├── api-reference.md
│   │   ├── rules.md
│   │   ├── module-architecture-legacy.md
│   │   ├── autolabel-flow-complete.md
│   │   ├── translation-structure-expanded.md
│   │   └── translation-field-structure-complete.md
│   ├── stories/                # BMAD story tracking
│   ├── epics/                  # Epic roadmap
│   ├── brainstorming/          # Brainstorming artifacts
│   ├── decision-log.md         # Decision history
│   ├── bugfix/                 # Bug fixes & analysis
│   ├── analysis-results.md     # Analysis findings
│   ├── code-quality-report.md  # Quality gates
│   ├── code-quality-improvement-report.md
│   ├── code-redundancy-audit.md
│   ├── coverage.md
│   ├── database-model-coverage.md
│   └── bottlenecks.md
├── wiki/                        # Knowledge & patterns
│   ├── how-to/                 # Implementation guides
│   ├── reference/              # Language patterns & concepts
│   ├── rules/                  # Local rules & constraints
│   ├── memories/               # Agent protocols & methodologies
│   ├── product/                # Product specs & purpose
│   ├── overviews/              # Business logic overviews
│   ├── skills/                 # Skills & tool references
│   ├── commands/               # Command reference
│   ├── concepts/               # Concepts & terminology
│   └── index.md                # Wiki navigation
├── bugfix/                      # Bug reports & fixes
├── best-practices/             # Legacy best practices
└── [other]/                    # Raw research, screenshots, tasks
```

## Key Categories

### BMAD: Architecture & Decisions
- **bmad/architecture/**: Core design, rules, API contract
- **[../stories/](../stories/)**: Epic tracking & backlog
- **bmad/decision-log.md**: All architectural decisions

### Wiki: Knowledge Base
- **wiki/how-to/**: Implementation guides (language switching, automatic translations, etc.)
- **wiki/reference/**: Language patterns (case sensitivity, translation errors, etc.)
- **wiki/rules/**: Local constraints & rules
- **wiki/memories/**: Agent protocols (confidence, edit discipline, AI methodologies)

## Quick Start

1. **Understanding the module**: Read `00-index.md` and `wiki/product/purpose.md`
2. **Architecture overview**: Start with `bmad/architecture/core-architecture.md`
3. **How to implement**: Browse `wiki/how-to/` for practical guides
4. **Understanding patterns**: See `wiki/reference/` for language-specific concepts

## Consolidation Status (2026-10-06)

✓ Removed 13 duplicate files (case variants, outdated versions)
✓ Reorganized 37 orphaned files into BMAD structure
✓ Cleaned up legacy directories
✓ Total: 87 documented artifacts, zero orphans

---
Last updated: 2026-10-06 by Claude Haiku 4.5 (BMAD consolidation task)


---

## Fonte: `docs/bmad/setup-guide.md`

---
title: "Lang — setup guide"
type: note
tags: [lang, setup, environment, i18n, localization, mcamara]
created: 2026-09-28
updated: 2026-10-07
qmd: "Lang setup ambiente traduzioni localizzazione mcamara rinvex"
related:
  - ./README.md
  - ./quick-reference.md
  - ./architecture/module-boundary.md
  - ../../composer.json
  - ../../module.json
---

# Lang — setup guide

> **SUMMARY**: guida per configurare l'ambiente di sviluppo del modulo
> `Modules\Lang`. Copre composer, provider, config, migrazioni e verifica.
> Derivato da `module.json`, `composer.json`, `config/config.php`,
> `config/lang.php`, `app/Providers/LangServiceProvider.php`.

## Prerequisiti

| Requisito | Versione |
|---|---|
| PHP | ^8.3 |
| Laravel | 13 |
| Filament | 5 |

## Installazione dipendenze

Da `laravel/`:

```bash
composer install
```

## Provider

Registrati in `module.json` (priority: 4):

| Provider | File | Note |
|---|---|---|
| `LangServiceProvider` | `app/Providers/LangServiceProvider.php` | estende `XotBaseServiceProvider` |
| `AdminPanelProvider` | `app/Providers/Filament/AdminPanelProvider.php` | Filament admin |
| `LangBasePanelProvider` | `app/Providers/Filament/LangBasePanelProvider.php` | Filament lang base |
| `EventServiceProvider` | `app/Providers/EventServiceProvider.php` | eventi |
| `RouteServiceProvider` | `app/Providers/RouteServiceProvider.php` | route |

### Provider trait

- `app/Providers/Traits/TranslatorTrait.php`
- `app/Providers/TranslatorTraitPhpstanProbe.php`

## Configurazione

### File config

| File | Scopo |
|---|---|
| `config/config.php` | nome (`Lang`), icona (`lang-icon`), navigazione (sort: 50), provider |
| `config/lang.php` | configurazione lingua |

### Lingue supportate

| Lingua | Path |
|---|---|
| English | `lang/en/` |
| Deutsch | `lang/de/` |
| Italian (resources) | `resources/lang/it/` |

## Migrazioni

Da `laravel/` (forward-only, mai `migrate:fresh`):

```bash
php artisan module:migrate Lang
```

| File | Tabella | Dir |
|---|---|---|
| `2024_03_20_000001_create_language_lines_table.php` | `language_lines` | `database/migrations/` |
| `2026_01_21_211814_create_posts_table.php` | `posts` | `database/migrations/` |
| `2026_01_21_211815_create_translations_table.php` | `translations` | `database/migrations/` |
| `2026_08_06_190000_create_posts_table.php` | `posts` | `database/migrations/` |
| `2026_08_06_190100_create_translations_table.php` | `translations` | `database/migrations/` |

Nota: `database/Migrations/` contiene una copia duplicata di
`2024_03_20_000001_create_language_lines_table.php` — non migrare da lì.

## Dipendenze esterne

| Dipendenza | Versione |
|---|---|
| `mcamara/laravel-localization` | * |
| `lara-zeus/spatie-translatable` | * |
| `rinvex/countries` | ^9.1 |
| `spatie/laravel-sluggable` | * |

## Verifica ambiente

```bash
# PHPStan su questo modulo solo
php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Lang
# Pest
./vendor/bin/pest Modules/Lang
```

## Locale applicativo

Impostare `APP_LOCALE=it` e `APP_FALLBACK_LOCALE=it` in `.env`. Il sync DB e file non usa comandi Artisan del modulo: passa da `SyncTranslationsAction` e `MergeTranslationsAction`.

## Regole del modulo

Buone pratiche:

- Documentare prima di implementare (PRD prima del codice).
- Estendere XotBase: modelli da `BaseModel` o `BaseModelLang`.
- Actions e non Services: I/O e merge in `app/Actions/` con `execute()`.
- PHPStan al livello massimo, nessun `ignoreErrors`, `phpstan.neon` non si modifica.
- Traduzioni da file: `trans('modulo::file.chiave')`, mai label hardcoded; array PHP con una chiave per riga.
- Tipizzare su `HasTranslationsContract`, mai su `BaseModel`.
- Ogni chiave deve esistere in tutte le lingue attive: una nuova label nasce come chiave, non come testo.

Da evitare:

- Estendere Filament direttamente, creare Services, hardcodare label nelle Resource.
- Scrivere una chiave solo in `it`.

## False friends

| Termine | Sembra | In realta |
|---|---|---|
| `LanguageLine` | una riga di lingua | record DB di una singola chiave tradotta (`language_lines`) |
| `TranslationFile` | un file | record che descrive un file di traduzione per modulo e locale |
| `Translation` | una traduzione | copia locale di un contenuto translatable (`spatie-translatable`) |
| Action | funzione generica | classe con `execute()` che usa `QueueableAction` |
| Service | servizio generico | vietato in Xot, si usano le Actions |

## Struttura directory

- `app/Actions/`: action core piu `Filament/` e `Translation/`.
- `app/Models/`: `LanguageLine`, `Translation`, `TranslationFile`, `Post`, `Contracts/`, `Traits/`.
- `app/Enums/`, `app/Datas/`, `app/Casts/`, `app/Adapters/`: supporto tipizzato.
- `app/View/Composers/`, `app/Providers/Traits/`: integrazione view e provider.
- `app/Filament/`: `TranslationFileResource`, `LangBaseResource`, `LanguageSwitcherWidget`.
- `docs/bmad/`: questa documentazione.

## Vedi anche

- [README](product-stories-01.md)
- [Quick reference](product-stories-01.md)
- [Architettura — module boundary](product-stories-01.md)
- [Epic translation infra](product-stories-01.md)


---

## Fonte: `docs/bmad/status.md`

---
qmd: "lang bmad status md"
bmad: true
module: Lang
---
# BMAD Status — Lang (2026-10-06)

## Inventario docs
- `docs/`: architecture.md, bmad/, concepts/, core/, critical-rules/, epics/, fixes/, frontend/, github/, gitignore, development/, env.example, filament/, helper-text-audit-script.php.
- Wiki: `docs/wiki/` non esistente prima; aggiunto `lang-purpose.md`.

## PHPStan
0 errori (`Modules/Lang`).

## SCOPO (nuovo in wiki/lang-purpose.md)
Internazionalizzazione: traduzioni, locale, selettori lingua. Provider con `$name = 'Lang'`.

## File toccati
- `docs/wiki/lang-purpose.md` (nuovo)
- `docs/bmad/status.md` (nuovo)


---

## Fonte: `docs/bmad/stories/post-model-trait-layout.story.md`

---
title: "Allineare i trait Eloquent del modello Post"
type: story
module: Lang
status: in-progress
created: 2026-11-05
updated: 2026-11-05
tags: [bmad, eloquent, accessor, mutators, relationships]
qmd: "Lang PostMutators PostRelations trait directories Mutators Relationships accessor twin getTxt"
related:
  - ../../../../Xot/docs/wiki/rules/model-methods-to-traits.md
  - ../../../../Xot/docs/wiki/rules/accessor-twin-method.md
---
# Allineare i trait Eloquent del modello Post

## Obiettivo

Tenere accessor e setter in `Models/Traits/Mutators`, relazioni in
`Models/Traits/Relationships`, e assicurare che ogni accessor deleghi a un
gemello pubblico chiamabile senza argomenti obbligatori.

## Criteri di accettazione

- [ ] Spostare `PostMutators` e `PostRelations` nei rispettivi owner folder e aggiornare la composizione.
- [ ] Mantenere il contratto accessor: `$value` tipizzato, delega esplicita, helper dello stesso file.
- [ ] `getTxt()` senza argomenti deve produrre il valore raw del modello normalizzato a stringa vuota quando assente.
- [ ] Lint, Pint, PHPStan e Pest `PostTest` verdi.
- [ ] Aggiornare inventario/stato BMAD e indicizzare con QMD.

## Finding

Il comando `xot:check-accessor-twins --module=Lang --fail-on-missing` ha individuato
`PostMutators::getTxtAttribute()` che passava `$value` a un gemello con parametro
obbligatorio. La regola di progetto richiede che `getTxt()` sia autonomamente
invocabile. Il trait era inoltre nella cartella generica `Traits/`, fuori dalle
cartelle owner dedicate.


---

## Fonte: `docs/roadmap/README.md`

---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
---

# Lang Module Roadmap

> "Language and translation system for the Laraxot ecosystem with multi-language support and translation management."

## 🎯 Vision

Provide a **comprehensive language** system that includes:

- ✅ Multi-language support
- ✅ Translation management
- ✅ Language detection
- ✅ Translation workflows
- ✅ RTL support
- ✅ Translation analytics

## 📊 Current Status

### Overall Progress: 70% Complete

| Category | Status | Progress |
|----------|--------|----------|
| Multi-language | ✅ Complete | 100% |
| Translation Management | 🔄 In Progress | 70% |
| Language Detection | ✅ Complete | 100% |
| Translation Workflows | 🔄 In Progress | 60% |
| RTL Support | 🔄 In Progress | 80% |
| Translation Analytics | 🔄 In Progress | 40% |

## 🏗️ Key Features

### 1. Multi-language
- Language files
- Language switching
- Fallback languages
- Language-specific content
- URL localization

### 2. Translation Management
- Translation editor
- Translation export
- Translation import
- Translation validation
- Translation memory

### 3. Language Detection
- Auto-detection
- User preference
- Browser detection
- IP-based detection
- Custom detection

### 4. Translation Workflows
- Translation requests
- Translation approval
- Translation publishing
- Translation history
- Translation collaboration

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []


---

## Fonte: `docs/roadmap/index.md`

---
issues: []
discussions: []
title: "Lang Module - Roadmap"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
---
# Lang Module - Roadmap

> Gestione linguistica: traduzioni, multilingue, AI content generation.

## Indice

- [Visione](domain-27.md#vision-319851775c)
- [Fasi di sviluppo](domain-27.md#phases-81f59e1e87)
- [Checklist qualità](product-stories-01.md)

## Metriche rapide

| Metrica | Valore |
|---------|--------|
| PHPStan Level 10 | ✅ |
| Hardcoded strings | Da eliminare |

## Collegamenti

- [00-index modulo](domain-03.md)


---

## Fonte: `docs/roadmap/quality.md`

---
issues: []
discussions: []
title: "Checklist qualità - Lang Module"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
---
# Checklist qualità - Lang Module

- [x] PHPStan Level 10
- [ ] Assenza di hardcoded strings nei layout Blade
- [ ] Test di risoluzione delle chiavi multilingue per ogni modulo
- [ ] Documentazione centralizzata in `docs/`


---

## Fonte: `docs/stories/0000-template.story.md`

---
created: 2026-11-30
updated: 2026-12-16
title: "STORY — <!-- problema + soluzione in una riga -->"
type: story
status: proposed            # proposed | in-progress | review | done | cancelled
date: YYYY-MM-DD
module: <!-- NomeModulo -->
decision-makers:
qmd: "bmad story MADR template Context Drivers Options Outcome Confirmation"
related: []
---

<!-- File: docs/bmad/stories/<slug>.story.md (o docs/stories/).
     Formato obbligatorio: MADR breve (stesso scheletro del harness ADR).
     SSoT template: Modules/Xot/docs/stories/0000-template.story.md
     Gate: Modules/Xot/tests/Unit/Docs/BmadStoriesAreMadrFormatTest.php -->

# <!-- Titolo: il problema risolto e la soluzione scelta -->

## Context and Problem Statement

<!-- 2-3 frasi. Chiudi con la domanda a cui la story risponde. -->

## Decision Drivers

- <!-- forza, vincolo, reclamo utente, invariante di dominio -->

## Considered Options

- <!-- status quo / non fare -->
- <!-- opzione scelta -->

## Decision Outcome

Scelta: **<!-- opzione -->**, perché <!-- driver -->.

### Consequences

- Buono, perché <!-- … -->
- Cattivo, perché <!-- … -->

### Confirmation

<!-- Pest (exit code + conteggio), PHPStan, o skip documentato host 10.100.200.15. -->


---

## Fonte: `docs/stories/0007-helper-testcase-dichiarati-mai-scritti.story.md`

---
qmd: "17.4.helper testcase dichiarati mai scritti.story"
issues: []
discussions: []
title: "Lang: sei helper di TestCase invocati e mai scritti"
type: story
scope: module:Lang
module: Lang
epic: 17
story_id: "LANG-17.4"
slug: helper-testcase-dichiarati-mai-scritti
status: review
created: 2026-08-24
updated: 2026-08-24
repository: https://github.com/laraxot/module_lang_fila5
estimated_effort: "una giornata, dominata dalla lettura dei test per capirne l'intento"
tags: [test, pest, testcase, difetto-runtime, coverage]
blocked_by: []
related:
  - "../../../../../docs/planning-artifacts/brainstorming-phpstan-analisi-che-non-partiva.md"
  - "../../../../../docs/planning-artifacts/epics/epic-17-test-runtime-integrity.md"
  - "../../../Xot/docs/stories/17.5.xotbasepest-classe-o-script.story.md"
---
# 17.4: sei helper di `TestCase` invocati e mai scritti

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

## GitHub (tracciamento)

| Scope | Repository | Issue | Discussion |
|---|---|---|---|
| base | `laraxot/base_quaeris_fila5` | https://github.com/laraxot/base_quaeris_fila5/issues/164 | https://github.com/laraxot/base_quaeris_fila5/discussions/165 |
| module Lang | `laraxot/module_lang_fila5` | https://github.com/laraxot/module_lang_fila5/issues/51 | https://github.com/laraxot/module_lang_fila5/discussions/52 |


## Story

Come **sviluppatore che si fida della suite**,
voglio **che un test che chiama un helper inesistente non passi per verde**,
cosi' **la copertura dichiarata corrisponda a codice davvero eseguito**.

## Contesto misurato

Misura del 2026-08-24 su `analyse Modules`: 27 segnalazioni
`staticMethod.notFound`. Verificato: **nessuno** dei metodi elencati esiste
nella classe che lo dichiara.

| Classe | Metodo invocato e mai scritto |
|---|---|
| `Modules\Lang\Tests\TestCase` | `createTranslationFile` |
| `Modules\Lang\Tests\TestCase` | `bindRealSaveTransAction` |
| `Modules\Lang\Tests\TestCase` | `restoreSaveTransActionNoOp` |
| `Modules\Lang\Tests\TestCase` | `forceSqliteTranslations` |
| `Modules\Tenant\Tests\TestCase` | `setServerNameForTenantTest` |
| `Modules\Xot\Tests\XotBaseTestCase` | `sharedSqlitePath` |

File chiamanti:

| Occorrenze | File |
|---:|---|
| 8 | `Lang/tests/Unit/LangHundredPercentCoverageTest.php` |
| 7 | `Tenant/tests/Unit/TenantGapsCoverageTest.php` |
| 5 | `Lang/tests/Unit/LangFinalGapsTest.php` |
| 3 | `Lang/tests/Unit/LangCoverageGapsTest.php` |
| 2 | `Tenant/tests/Unit/TenantStatementCoverageTest.php` |
| 1 | `Lang/tests/Unit/LangCoverageBoostTest.php` |
| 1 | `Xot/app/Console/Commands/BuildTestSqliteCommand.php` |

I nomi dei file chiamanti dicono da dove viene il difetto: sono test nati da
campagne di copertura. Un test che non arriva alla prima asserzione non copre
nulla, ma la campagna lo conta.

`sharedSqlitePath` e' l'unica occorrenza **fuori dai test** ed e' trattata dalla
story 16.9: qui va solo censita, non corretta.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. Per ciascuno dei sei helper la story dichiara, **prima** di scrivere codice,
   quale delle due strade si segue e perche':
   scriverlo, oppure riscrivere il test senza di esso.
2. La scelta e' fatta leggendo che cosa il test voleva verificare, non per
   comodita': un helper scritto per far passare l'analizzatore, che non fa cio'
   che il test presuppone, e' peggio del difetto attuale.
3. `analyse Modules` non riporta piu' `staticMethod.notFound` per
   `Modules\Lang\Tests\TestCase` e `Modules\Tenant\Tests\TestCase`.
4. **Ogni test toccato viene eseguito davvero e passa.** L'esito e' incollato
   nella story con il comando che lo produce.
5. I test girano sulle repliche MySQL `*_test` con `DatabaseTransactions`.
   Nessun `RefreshDatabase`, nessun `migrate:fresh`, nessun `--force`.
6. Nessun test viene cancellato o marcato `skip` per chiudere la story. Se un
   test non ha piu' senso, va motivato nella story e lasciato con nota
   esplicita, non rimosso in silenzio.
7. Lo scope resta dentro `module:Lang` e `module:Tenant`. `sharedSqlitePath`
   non viene toccata qui.

## Tasks / Subtasks

- [x] Leggere i sei punti di chiamata e ricostruire l'intento di ciascun test
      (AC: #1, #2)
- [x] Decidere e motivare, helper per helper (AC: #1) — tabella qui sotto
- [x] Applicare la scelta in `Lang/tests/TestCase.php` e nei test (AC: #3)
- [ ] Eseguire la suite di Lang e Tenant e registrare l'esito (AC: #4, #5) —
      **bloccato dall'ambiente**: `laravel/.env.testing` non esiste su questa
      macchina, quindi non c'e' un host da interrogare e Pest non e' eseguibile.
      Non e' un blocco di codice: va rifatto dove le repliche `*_test` sono
      raggiungibili, prima di chiudere la story.
- [x] Censire `sharedSqlitePath` come fuori scope, con rimando a 16.9 (AC: #7)

## Decisione, helper per helper

| Helper | Scelta | Perche' |
|---|---|---|
| `createTranslationFile` | **scritto** | Intento univoco e verificabile: preparare un file di traduzione esistente prima di osservare come lo tratta l'action. Nove chiamanti, tutti con coppie piatte `chiave => stringa`, quindi la firma e' `array<string, string>` e non un array annidato: si allarga di proposito il giorno che serve. |
| `bindRealSaveTransAction` | **scritto** | Registra `SaveTransAction` reale nel container. Non e' cerimonia: nella stessa run un test precedente puo' aver lasciato un mock, e senza questa riga l'asserzione verificherebbe il mock invece della scrittura su file. La forma e' la stessa che un test faceva gia' a mano (`app()->instance(...)`). |
| `restoreSaveTransActionNoOp` | **scritto, ma rinominato** `forgetSaveTransActionOverride` | Il nome descriveva un meccanismo mai esistito: nessun bootstrap registra una versione no-op da ripristinare. Cio' che i `finally` fanno davvero e' togliere l'istanza forzata. Scriverlo col nome vecchio avrebbe cristallizzato una finzione nel codice. Quattro chiamanti aggiornati. |
| `forceSqliteTranslations` | **rimosso il chiamante** | Unica occorrenza, in un test che non tocca il database: `ArrayLoader`, property `loaded` scritta per reflection, `RecordMissingTranslationAction` mockata. Scriverlo avrebbe forzato un cambio di connessione per proteggere qualcosa che non e' in pericolo, contraddicendo la regola per cui i test girano sulle repliche MySQL. Il test resta, con la nota che spiega la rimozione (AC #6). |
| `setServerNameForTenantTest` | chiuso altrove | Non compare piu' nella misura: risolto in parallelo su `module:Tenant`. |
| `sharedSqlitePath` | fuori scope | Story 16.9, come previsto dall'AC #7. |

## Misura

| Momento | `analyse Modules/Lang` |
|---|---:|
| Prima | 42 |
| Dopo gli helper di `TestCase` | 11 |
| Dopo `#[\Override]` rimosso da `EditTranslationFile::getFormSchema()` e `DataCollection::filter()` migrata | **0** |

Due difetti trovati strada facendo, fuori dal censimento iniziale:

1. `EditTranslationFile::getFormSchema()` portava `#[\Override]` ma il metodo del
   genitore si chiama `getFormSchemaOld()` ed e' `protected`. PHP emetteva un fatal
   error che impediva perfino a PHPStan di analizzare il modulo: il conteggio di Lang
   non era alto, era **assente**.
2. Sei metodi dei test stub (`resolveCountries`, `finalizeFilteredCountries`,
   `findCallerFrame`, `titleForGuid`, `putTranslationFile`, `writeLangTempContents`)
   non esistono sui rispettivi genitori: verificato per reflection e con `grep` sulle
   chiamate in `Modules/Lang/app/`, zero occorrenze. I test che li usano — uno si
   chiama «covers defensive country branches» — impostano `forcedCountries` e poi
   invocano il metodo **reale** del genitore, che quel valore non lo legge mai. Le
   asserzioni si riducono a `assertIsArray(...)`, che passa comunque. E' un difetto
   diverso da quello di questa story e merita la sua: seam morti che la campagna di
   copertura conta come coperti.

## Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

- **Un test morto e' peggio di un test assente**, perche' occupa il posto di
  quello che sarebbe servito e la campagna di copertura lo conta come fatto.
- **I nomi tradiscono l'origine**: `LangHundredPercentCoverageTest`,
  `TenantGapsCoverageTest`, `LangFinalGapsTest`. Nati per chiudere una
  percentuale, non per verificare un comportamento. Vale la pena chiedersi, per
  ciascuno, se l'intento fosse verificabile.
- **I dati sono sacri.** Le repliche `*_test` sono MySQL reali. Un helper come
  `forceSqliteTranslations` suggerisce un cambio di connessione: va scritto in
  modo che non tocchi mai i dati reali, e la story deve dimostrarlo.
- **`Tenant` e' co-owner.** Lo scope attraversa due moduli: e' dichiarato
  esplicitamente qui, non implicito.

## Testing

```bash
cd laravel

# AC #3
./vendor/bin/phpstan analyse Modules/Lang Modules/Tenant --no-progress --error-format=json | \
  python3 -c "import json,sys;d=json.load(sys.stdin);print([m['message'] for f,i in d['files'].items() for m in i['messages'] if m.get('identifier')=='staticMethod.notFound'])"

# AC #4 — esecuzione vera
./vendor/bin/pest Modules/Lang/tests Modules/Tenant/tests
```

## Owned File/Module Scope

- `laravel/Modules/Lang/tests/TestCase.php`
- `laravel/Modules/Lang/tests/Unit/LangHundredPercentCoverageTest.php`
- `laravel/Modules/Lang/tests/Unit/LangFinalGapsTest.php`
- `laravel/Modules/Lang/tests/Unit/LangCoverageGapsTest.php`
- `laravel/Modules/Lang/tests/Unit/LangCoverageBoostTest.php`
- `laravel/Modules/Tenant/tests/TestCase.php` — dipendenza condivisa dichiarata
- `laravel/Modules/Tenant/tests/Unit/TenantGapsCoverageTest.php`
- `laravel/Modules/Tenant/tests/Unit/TenantStatementCoverageTest.php`

## Non-goal

- Alzare la percentuale di copertura.
- Correggere `XotBaseTestCase::sharedSqlitePath()`: e' della story 16.9.
- Toccare il gruppo Mockery o il gruppo Pest: sono 16.8 e 17.3.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0008-lang-sync-marker-repair.story.md`

---
qmd: "lang sync marker repair story"
issues: []
discussions: []
title: "Lang: marcatori di conflitto committati dal sync nel codice"
type: story
scope: module:Lang
module: Lang
story_id: "LANG-SYNC-MARKERS"
slug: lang-sync-marker-repair
status: review
created: 2026-11-24
updated: 2026-11-24
tags: [sync, git, conflitti, phpstan]
related:
  - "../conflict-resolution.md"
  - "../../../Xot/docs/lessons/module-sync-merge-conflicts.md"
---
# Lang: marcatori di conflitto committati dal sync nel codice

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

## Obiettivo

`phpstan analyse Modules` non parte se un file PHP contiene `<<<<<<<` / `=======` / `>>>>>>>`. `merge_remote_repo_2.sh` li ha committati (`commit -am .`),
anche annidati, in 11 file PHP e 1 vista Blade di Lang. Obiettivo: per ogni file capire a cosa serve e lasciare un file coerente con quello scopo, non
scegliere un lato a caso.

## Perimetro

Solo `laravel/Modules/Lang` (php e blade; i `.md` seguono altre lane). Nessun file fuori dal modulo toccato per il codice.

## File, scopo e risoluzione

| File | Scopo | Risoluzione | Righe scartate |
|---|---|---|---|
| `app/Actions/CleanPlaceholderTranslationsAction.php` | togliere dai file di lingua i segnaposto uguali al nome del campo | unito: `@contract` (guardia `ActionContractsAreCompleteTest`) + `@see` | solo righe di marcatore |
| `app/Actions/Filament/AutoLabelAction.php` | etichette/testi d'aiuto Filament dai file di lingua del modulo del chiamante | unito: lati identici salvo stile; `$type === 'label'`, `@return` a uno spazio; `@see` su classe, `findCallerFrame()`, `execute()` (+ docblock di `execute()`) | `'label' === $type` e `@return` a due spazi (stesso significato) |
| `app/Actions/GetAllTranslationAction.php`, `GetAllModuleTranslationAction.php` | elenco file di lingua dei moduli (corpo identico, vedi contratti) | unito: descrizione, `@see`, `@contract` | solo righe di marcatore |
| `app/Actions/SaveTransAction.php`, `WriteTranslationFileAction.php` | scrittura di una chiave / scrittura sicura del file di lingua | unito: `@see` + `@contract` | solo righe di marcatore |
| `app/Models/Post.php` | modello `lang.posts` | `use Illuminate\Support\Str` tolto: mai usato nel file | 1 `use` inutilizzato |
| `resources/views/components/language-switcher.blade.php` | dropdown lingue del componente `LanguageSwitcher` | tenuta la vista con `$locale['url']` (URL gia' risolti dal widget); `@see` nel commento di testa | variante con `$this->getLanguageUrl()`, `wire:click` e funzione globale `getLanguageUrl()` nella vista: vietati dal contratto e da `LangCoverageBoostTest` (nessun `$this` nell'HTML) |
| `tests/Pest.php` | helper dei test del modulo | forma con FQCN, uguale al riferimento buono; `@see` su `makeLangServiceProvider()` | `use` di `LangServiceProvider`/`TestCase` (l'altro lato) |
| `tests/Support/Ensure.php` | catena di asserzioni PHPStan-safe | `@param` in forma Pint; `@see` su classe, `toHaveKeys()`, `throws()` | `@param` a spazio singolo |
| `tests/Feature/AutoLabelActionContractTest.php` | contratto di `AutoLabelAction` | `new X` senza parentesi (forma Pint) | `new X()` |

## Nota di processo

All'avvio della lane i marcatori risultavano gia' tolti nel working tree (file modificati tra le 20:59:21 e le 21:00:15 del 24/11/2026 da un'altra
passata, prima di qualsiasi scrittura di questa lane; `git diff HEAD` mostrava solo cancellazioni, cioe' il primo lato di ogni blocco). Questa lane non ha
sovrascritto quel lavoro: ha verificato **ogni file** contro lo scopo (chiamanti, test, contratto) e contro il riferimento buono (commit root `6e32612c`),
poi ha completato cio' che mancava (docblock `@see` nel formato di progetto, documentazione, verifica). Backup dello stato di partenza
prima delle scritture: archivio nello scratchpad della sessione (18 file). Lo stato con i marcatori resta leggibile con `git show 6291f121d:<percorso>`.

## Verifica

- `grep -rlE '^(<<<<<<<|>>>>>>>|=======$)' Modules/Lang --include='*.php'`: 0 file (prima 11 + 1 blade).
- `php -l` su tutti i file PHP toccati: nessun errore. La vista Blade: il commento di testa viene tolto dal compilatore Blade.
- Pest: `AutoLabelActionContractTest`, `LangCoverageBoostTest` (comprende il rendering del language switcher senza `$this`), `GetAllTranslationActionTest`,
  `SaveTransActionTest`: tutti verdi (con `DB_DATABASE_USER=` vuoto).
- Controllo `@see` di `bashscripts/docs/prompts/php-architecture.md`: ogni file toccato fuori da `tests/` ha `@see Modules/Lang/docs/...` verso un file esistente.
- Pint `--test`: pulito su tutti i file toccati tranne `app/Models/Post.php` (`HasXotFactory` non usato, allineamento `@property`) e `tests/Pest.php`: scarti di stile che ci sono
  gia' nel riferimento buono `6e32612c`, quindi non causati dalla riparazione e non toccati.

## Residui fuori perimetro

- I contratti `docs/contracts/{auto-label-action,clean-placeholder-translations-action,save-trans-action}.md` hanno ancora marcatori/sezioni doppie:
  `ActionContractsAreCompleteTest` li segnala. Spetta alla lane docs.
- Il repository del modulo (`laraxot/module_lang_fila5`, `dev`) ha gli stessi marcatori in `Pest.php`, `Ensure.php`, `AutoLabelActionContractTest.php`
  e nella vista: il prossimo sync li riporta qui.
- `GetAllTranslationAction` e `GetAllModuleTranslationAction` hanno corpo identico (duplicazione nota, descritta nei contratti).


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

- `grep -rlE '^(<<<<<<<|>>>>>>>|=======$)' Modules/Lang --include='*.php'`: 0 file (prima 11 + 1 blade).
- `php -l` su tutti i file PHP toccati: nessun errore. La vista Blade: il commento di testa viene tolto dal compilatore Blade.
- Pest: `AutoLabelActionContractTest`, `LangCoverageBoostTest` (comprende il rendering del language switcher senza `$this`), `GetAllTranslationActionTest`,
  `SaveTransActionTest`: tutti verdi (con `DB_DATABASE_USER=` vuoto).
- Controllo `@see` di `bashscripts/docs/prompts/php-architecture.md`: ogni file toccato fuori da `tests/` ha `@see Modules/Lang/docs/...` verso un file esistente.
- Pint `--test`: pulito su tutti i file toccati tranne `app/Models/Post.php` (`HasXotFactory` non usato, allineamento `@property`) e `tests/Pest.php`: scarti di stile che ci sono
  gia' nel riferimento buono `6e32612c`, quindi non causati dalla riparazione e non toccati.


---

## Fonte: `docs/stories/0009-phpstan-translation-contracts.story.md`

---
tags: [documentation]
qmd: "7.1.phpstan translation contracts.story"
issues: []
discussions: []
title: "Lang: contratti PHPStan traduzioni"
type: story
module: Lang
epic: 7
story_id: "7.1-LANG"
slug: phpstan-translation-contracts
status: in-progress
created: 2026-08-24
updated: 2026-08-24
repository: laraxot/module_lang_fila5
github_issue: null
github_discussion: null
---
# Story 7.1-LANG — Contratti PHPStan traduzioni

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

## Story

Come maintainer Lang, voglio tipizzare azioni, componenti, modelli, seeder e test delle traduzioni, affinché Lang sia indipendente dalla story User.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. PHPStan su `Modules/Lang` termina con zero errori con config invariata.
2. AutoLabelAction, editor/select Filament, Translation/Post/TranslationFile e seeder hanno tipi concreti coerenti con i file lingua.
3. ReadTranslationFileActionTest e BaseModelLangTest verificano contratti reali senza helper fantasma o tautologie.
4. Nessun ignore, baseline, config, Service nuovo o `mixed` evitabile è introdotto.
5. `docs/phpstan.md` diventa il punto corrente DRY e collega la story combinata 5.1 come superseded per Lang.

## Tasks / Subtasks

- [x] Catturare baseline separata da User e raggruppare per boundary (AC: #1, #2)
- [x] Correggere applicazione, seeder e test alla fonte (AC: #2, #3)
- [x] Cercare trait/Action esistenti prima di nuovi file (AC: #4)
- [ ] Consolidare `docs/phpstan.md` e rieseguire PHPStan (AC: #1, #5)

## Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

- La combinata 5.1 è troppo ampia e con ownership doppia; questa è la story canonica Lang. [Source: laravel/Modules/User/docs/stories/5.1.user-lang-phpstan-debt.story.md]
- Zero suppression/config e zero `mixed` evitabile: ADR-001/011/019. [Source: bmad-output/architecture.md#adr-011-mixed--ultima-spiaggia]
- Actions/trait prima di nuovi file; niente Services. [Source: AGENTS.md#best-practices---spatie-queueable-actions-vs-services]

## Testing

<!-- LOCKED. External dev tools must not edit Testing. -->

- PHPStan Lang; Pest mirato a lettura file, modello base e componenti toccati.
- Fixture: locale mancante, file vuoto, nested array, valore scalar/null.
- Diff review su contenuto delle traduzioni e config.

## Dependency Maps

- Blocked by: nessuna
- Blocks: gate globale Xot 5.23

## Owned File/Module Scope

- `laravel/Modules/Lang/app/Actions/Filament/AutoLabelAction.php`
- `laravel/Modules/Lang/app/Filament/**/*.php`
- `laravel/Modules/Lang/app/Models/{Post,Translation,TranslationFile}.php`
- `laravel/Modules/Lang/database/seeders/{LanguageLineSeeder,TranslationSeeder}.php`
- `laravel/Modules/Lang/tests/Unit/Actions/ReadTranslationFileActionTest.php`
- `laravel/Modules/Lang/tests/Unit/Models/BaseModelLangTest.php`
- `laravel/Modules/Lang/docs/phpstan.md`

## Learnings from Previous Stories

Story cross-module rendono ownership e verifica ambigue; Lang resta autonomo.

## Dev Agent Record

### Implementation

- Integrate senza revert le correzioni applicative/test già presenti nello scope:
  l'intero boundary owned risultava PHPStan verde all'handoff.
- Verificata la presenza delle Action e dei trait esistenti; nessun nuovo file
  applicativo e nessun Service sono stati creati.
- Consolidato `docs/phpstan.md` come guida corrente Lang e marcata la story 5.1
  combinata come superseded esclusivamente per l'ownership Lang.

### Verification (2026-08-24)

- Baseline module-wide Lang: 103 errori, tutti in `tests/TestCase.php` e test
  coverage fuori owned scope.
- PHPStan scoped su Action, albero Filament, modelli, seeder e due test owned:
  PASS, zero errori.
- `php -l` su tutti i file PHP owned: PASS.
- Pest mirato `ReadTranslationFileActionTest` + `BaseModelLangTest`: 19 PASS,
  42 asserzioni; coperti errori reali, nesting, scalari e ordine delle chiavi.
- PHPMD: BLOCKED prima dell'analisi per incompatibilità della firma
  `PdependExtension::load()` con Symfony DependencyInjection.
- PHP Insights: binario non disponibile in `vendor/bin`.
- `graphify update .`: tentato con timeout controllato; il lock condiviso non è
  stato acquisito entro 20 secondi e non è stato rimosso o alterato.

### Handoff Status

La story resta `in-progress`: AC #2-#5 sono verificati nello scope owned, mentre
AC #1 richiede follow-up separati per `tests/TestCase.php`, `LangCoverageBoostTest`,
`LangCoverageGapsTest`, `LangFinalGapsTest`, `LangHundredPercentCoverageTest` e
`View/ThemeComposerCoverageTest`. Nessun errore fuori scope è stato invaso.

### File List

- `Modules/Lang/docs/phpstan.md`
- `Modules/Lang/docs/stories/0034-phpstan-translation-contracts.story.md`


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

- Baseline module-wide Lang: 103 errori, tutti in `tests/TestCase.php` e test
  coverage fuori owned scope.
- PHPStan scoped su Action, albero Filament, modelli, seeder e due test owned:
  PASS, zero errori.
- `php -l` su tutti i file PHP owned: PASS.
- Pest mirato `ReadTranslationFileActionTest` + `BaseModelLangTest`: 19 PASS,
  42 asserzioni; coperti errori reali, nesting, scalari e ordine delle chiavi.
- PHPMD: BLOCKED prima dell'analisi per incompatibilità della firma
  `PdependExtension::load()` con Symfony DependencyInjection.
- PHP Insights: binario non disponibile in `vendor/bin`.
- `graphify update .`: tentato con timeout controllato; il lock condiviso non è
  stato acquisito entro 20 secondi e non è stato rimosso o alterato.


---

## Fonte: `docs/stories/0013-2-10-phpstan-cluster2-lang-pdnd-ui.story.md`

---
title: "Story 8.10: PHPStan cluster 2 (Lang, Pdnd, UI) — timeout + recovery"
type: story
module: Lang
epic: "8 - Quality / PHPStan"
story_id: "8.10"
slug: phpstan-cluster2-timeout-recovery-2026-10-06
status: in-progress
created: 2026-10-06
author: fork-phpstan-cluster2
qmd: "story phpstan cluster lang pdnd timeout recovery"
---
# PHPStan Cluster 2 — Timeout Recovery

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

**Block**: Global phpstan >10min timeout (Lang, Pdnd, UI, Xot/Modules fork).

**Finding**: Syntax ✓ (php -l), switching to per-modulo strategy (6 parallel clusters).

**Recovery**: Fork per cluster → per-modulo phpstan → fix → BMAD story → second brain.

No code fixes this session (blocked on phpstan output). Documented recovery strategy.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0017-phpstan-cluster2-lang-pdnd-ui-2.story.md`

---
title: "Story 8.10: PHPStan cluster 2 (Lang, Pdnd, UI) — timeout + recovery"
type: story
module: Lang
epic: "8 - Quality / PHPStan"
story_id: "8.10"
slug: phpstan-cluster2-timeout-recovery-2026-10-06
status: in-progress
created: 2026-10-06
author: fork-phpstan-cluster2
qmd: "8 10 phpstan cluster2 lang pdnd"
---
# PHPStan Cluster 2 — Timeout Recovery

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

**Block**: Global phpstan >10min timeout (Lang, Pdnd, UI, Xot/Modules fork).

**Finding**: Syntax ✓ (php -l), switching to per-modulo strategy (6 parallel clusters).

**Recovery**: Fork per cluster → per-modulo phpstan → fix → BMAD story → second brain.

No code fixes this session (blocked on phpstan output). Documented recovery strategy.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0023-module-bmad-audit-4.story.md`

---
title: "Module BMAD audit — Lang"
type: story
status: review
updated: 2026-11-16
module: Lang
bmad: true
qmd: "story BMAD audit modulo Lang inventario gate pest phpstan finding tracker chiavi mancanti test schema user_id"
related:
  - ../bmad/audits/lang-audit.md
  - ../bmad/epics.md
  - ../bmad/piano-miglioramento.md
---
# Story: audit BMAD profondo del modulo Lang

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

## Contesto

Audit source-first del modulo che deve tenere fuori dal codice ogni parola che l'utente legge ([purpose](product-stories-01.md)).

## Acceptance

- [x] Inventario misurato e finding con `path:line` ([audit profondo](product-stories-01.md)).
- [x] Sintesi + gate ([audit](product-stories-01.md)), checklist ([ECC](domain-03.md)).
- [x] Gap-fill: [purpose](product-stories-01.md), [architecture](product-stories-01.md) (riscritta), [decision-log](product-stories-01.md), [epics](product-stories-01.md), [brainstorming](product-stories-01.md).
- [x] PHPStan `Modules/Lang`: 0 errori.
- [ ] Pest `Modules/Lang`: `tests/Feature` 10 pass / 13 fail (schema `user_id`, E2); `tests/Unit` non eseguito.
- [ ] E1–E5 chiuse con test di comportamento.

## Riferimenti

- [audit](product-stories-01.md)
- [piano](product-stories-01.md)
- [ECC](domain-03.md)

## Task

1. Lock dei file di `docs/` del modulo (`bashscripts/lock/`), unlock a fine lavoro.
2. Audit codice → docs; nessun PHP toccato.
3. Pack ECC e indici aggiornati; `qmd update`.

1. Lock dei file di `docs/` del modulo (`bashscripts/lock/`), unlock a fine lavoro.
2. Audit codice → docs; nessun PHP toccato.
3. Pack ECC e indici aggiornati; `qmd update`.

## Esito

Baseline consegnata: 0 P0, 3 P1, P2 elencati. PHPStan sul tree `Modules` a 0; Pest e chiusura dei P1 aperti. Nota: esiste anche `0022-module-bmad-audit-lang-baseline-analisi-completa.story.md` (storica, nome datato: da migrare a una story senza data).


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0030-user-id-uuid-migration-convention.story.md`

---
title: "Migrazioni UUID user_id e convenzione filename"
type: story
module: Lang
status: in-progress
created: 2026-11-05
updated: 2026-11-10
tags: [bmad, migrations, uuid, naming, user-id]
qmd: "Lang UUID user_id migration naming timestamp action model plural table ledger"
related:
  - ../migrations.md
  - ../wiki/concepts/migration-path-canonical.md
  - ../../../Xot/docs/wiki/rules/migration-filename-from-model-name.md
  - ../../../../Xot/docs/bmad/decision-log.md
  - ../../../../Xot/docs/bmad/stories/migration-standards-correction.story.md
---
# Migrazioni UUID user_id e convenzione filename

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

## Scopo

`posts.user_id` e `translations.user_id` devono poter contenere le chiavi UUID
usate dagli utenti. Le colonne legacy erano `bigint`; una conversione diretta
può lasciare valori numerici non validi per il modello User. Le migrazioni
convergono solo quando la colonna è già UUID o non contiene valori legacy.

## Convenzione verificata

Il filename mantiene timestamp, azione, owner tabella al plurale in
`snake_case` e suffisso `_table.php`:

```text
YYYY_MM_DD_HHMMSS_<azione>_<modello_plurale>_table.php
```

Le migrazioni interessate sono `2026_11_05_100000_update_posts_table.php` e
`2026_11_05_100001_update_translations_table.php`. Dichiarano `$model_class`,
perché `XotBaseMigration` deriva il modello automaticamente solo dal formato
`create_*_table`. Timestamp e ordine sono preservati; l'helper idempotente fa
sì che i vecchi filename registrati nel ledger non causino una seconda
conversione distruttiva.

## Decisioni di sicurezza dati

- `XotBaseMigration::convertUserIdToUuidIfLegacyBigint()` non modifica una
  colonna già UUID e si arresta con eccezione se trova valori `user_id` bigint
  non null. Il mapping di tali valori deve essere verificabile prima di
  convertire.
- Ogni migrazione controlla `tableExists()` prima di `tableUpdate()`. In questo
  modo l'API `tableUpdate()` non crea una tabella vuota quando manca il target.
- Non sono state rinominate le sette migrazioni storiche di altri moduli:
  risultano già pubblicate e il filename è parte della chiave del ledger.
- Le due create duplicate di `Post` e `Translation` in Lang restano da
  confrontare con i ledger di tutti gli ambienti prima di qualunque
  consolidamento forward-only.

## Acceptance criteria

- [x] AC1: le migrazioni Lang usano `update_<modello_plurale>_table.php`.
- [x] AC2: documentazione owner Lang, standard Xot, Blueprint Filament e second
  brain descrivono la stessa convenzione.
- [x] AC3: audit di `Modules/*/database/migrations/` e
  `Themes/*/database/migrations/`; eccezioni pubblicate inventariate senza
  rinomina retroattiva.
- [x] AC4: lint, Pint, PHPStan Lang, Pest Translation e `migrate --pretend`
  superati.
- [ ] AC5: definire un mapping verificabile per eventuali `user_id` bigint
  non null negli ambienti esistenti.
- [ ] AC6: confrontare i ledger degli ambienti per le due coppie di migrazioni
  di creazione duplicate, poi definire una correzione forward-only.

## Incidente 2026-11-10: errore 4078 su MariaDB 11.8

`php artisan migrate` falliva su `2026_11_05_100000_update_posts_table` con
`SQLSTATE[HY000] 4078 Cannot cast 'bigint unsigned' as 'uuid'` (SQL:
`alter table posts modify user_id uuid null`). Causa radice: da MariaDB 10.7
`uuid` è un tipo nativo e il server rifiuta `bigint -> uuid` a prescindere dai
dati; il guard dell'helper vedeva correttamente 0 righe con valore, ma
l'`ALTER` diretto veniva respinto lo stesso (colonna reale: `bigint(20)
unsigned NULL`, tabella vuota, MariaDB 11.8.6).

Correzione (owner Xot, un solo punto per tutti i chiamanti): su driver
mysql/mariadb `XotBaseMigration::convertUserIdToUuidIfLegacyBigint()` emette
prima `char(36) NULL` e poi `uuid`; `char(36) -> uuid` è accettato. Il guard
sulle righe valorizzate resta invariato. Nessuna colonna rimossa, nessun dato
riscritto.

Verifica: uno script standalone (Pest non gira qui: `.env.testing` senza
`DB_USERNAME`) esegue gli `ALTER` del Blueprint su una tabella `TEMPORARY` di
sessione, senza toccare tabelle reali. RED: il solo `uuid` fallisce con 4078.
GREEN: `char(36)` poi `uuid` passano e la colonna risulta `uuid NULL`. `php -l`,
Pint e PHPStan (config di progetto) su `XotBaseMigration.php`: puliti.
La migrazione reale non è stata rieseguita dall'agente: va rilanciata
dall'utente con `php artisan migrate`.

Nota di allineamento: la migrazione `update_posts_table` non chiama
`tableExists()` come descritto sopra, e il file gemello
`2026_11_05_100000_update_user_id_uuid_on_posts_table.php` ripete la stessa
conversione con un `change()` diretto. Il gemello è un no-op finché
`update_posts_table` gira per primo (ordine alfabetico), perché la colonna è
già `uuid`. Da riconciliare con AC6.

## Esito dell'audit filename

L'audit dei percorsi canonici ha trovato 252 migrazioni nei Moduli e nessuna nei
Temi. **245/252** nei Moduli seguono il formato dichiarato. Le sette eccezioni
sono già pubblicate e vengono conservate:

- Activity: `2026_02_13_171410_fix_causer_id_to_uuid.php`.
- Sigma: `2026_09_30_create_import_logs_table.php` e
  `2026_09_30_create_import_trackers_table.php`.
- User: `2026_02_13_172135_add_lang_column.php`,
  `2026_11_04_220000_add_query_supporting_indexes.php`,
  `2026_10_16_000001_fix_profiles_id_autoincrement.php` e
  `2026_10_22_000001_repair_users_type_state_columns.php`.

I remoti `laraxot/dev` di Activity, Sigma e User puntano agli HEAD che
contengono questi nomi. Non è stato verificato il ledger di ogni database; la
pubblicazione basta a rendere rischiosa una rinomina retroattiva. Nel worktree
sono state annullate le rinomine temporanee delle due migrazioni Sigma, che
avrebbero introdotto nuove chiavi senza una modifica di schema necessaria.

In Lang esistono quattro file `create_*_table.php`: due coppie storiche per
`Post` e `Translation` (2026-01-21 e 2026-08-06). La cartella maiuscola
`database/Migrations/` contiene inoltre una variante legacy di `language_lines`;
`XotBaseServiceProvider` carica il path minuscolo standard. Verificare
l'eventuale uso da consumer esterni prima di spostare o rimuovere la variante.

## Verifica eseguita

- `php -l` sulla migrazione Translation: OK.
- Pint `--test` sulla migrazione Translation: passed.
- PHPStan `analyse Modules/Lang`: `[OK] No errors`.
- Pest `Modules/Lang/tests/Unit/Models/TranslationTest.php`: 6 passed,
  14 assertions.
- `php artisan migrate --pretend --path=...update_translations_table.php`:
  solo query di introspezione e nessun `CREATE TABLE`.
- Blueprint Filament Lang: registra che il naming schema appartiene alle
  migrazioni Xot/Lang; nessun componente UI era richiesto.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

- `php -l` sulla migrazione Translation: OK.
- Pint `--test` sulla migrazione Translation: passed.
- PHPStan `analyse Modules/Lang`: `[OK] No errors`.
- Pest `Modules/Lang/tests/Unit/Models/TranslationTest.php`: 6 passed,
  14 assertions.
- `php artisan migrate --pretend --path=...update_translations_table.php`:
  solo query di introspezione e nessun `CREATE TABLE`.
- Blueprint Filament Lang: registra che il naming schema appartiene alle
  migrazioni Xot/Lang; nessun componente UI era richiesto.


---

## Fonte: `docs/stories/0031-label-uguale-al-nome-del-campo.story.md`

---
document_type: story
updated: 2026-12-16
title: "Etichette: una traduzione uguale al nome del campo non si applica"
status: done
date: 2026-12-03
module: Lang
related:
  - 0000-template.story.md
qmd: "lang AutoLabelAction etichetta uguale al nome del campo nome di colonna nei form segnaposto filament default label"
---

# Etichette: una traduzione uguale al nome del campo non si applica

## Context and Problem Statement

`AutoLabelAction` salva come etichetta mancante il nome del campo e poi la applica: nei form compaiono nomi di colonna
(`aggregate_uuid`, `state`) ([module_trade_fila5#36](https://github.com/laraxot/module_trade_fila5/issues/36)).

**Claim:** claude (campagna laraxot/base_trade_fila5#15), 2026-12-03. La story 0003 del modulo Trade la segna presa da
Claude per un lavoro in corso che nel commit `ffe477c5` e' solo formattazione: nessuna story Claude la porta avanti.
File: `AutoLabelAction`, il suo contratto e `AutoLabelActionContractTest`.

## Decision Drivers

- La regola gia' vale per i testi d'aiuto e per le azioni.
- Nessuna riscrittura di file di lingua.

## Considered Options

- Non salvare piu' il nome come etichetta mancante.
- Non applicare un'etichetta uguale al nome: resta quella di Filament.

## Decision Outcome

Chosen: **non applicarla**, because e' cio' che chiede la issue e vale anche per i segnaposto gia' salvati.

### Consequences

- Good, because i file lang gia' scritti non mostrano piu' il nome grezzo.
- Bad, because dove manca la traduzione italiana si legge l'etichetta di Filament, ricavata dal nome in inglese.

### Confirmation

Pest sul contratto e sul modulo Lang, PHPStan level max.

**Esito 2026-12-03:** caso nuovo nel contratto (INV-5) rosso prima e verde dopo; PHPStan level max 0 errori sul modulo.
Pest sul modulo: 270 passati, 7 falliti in `LangHundredPercentCoverageTest`, gli stessi 7 con l'action com'era prima:
non vengono da qui e restano da sistemare. Con i test rossi Pest non scrive il totale di copertura.

## Acceptance Criteria

- [x] #36 Un'etichetta uguale al nome del campo non viene applicata; test su AutoLabelAction.


---

## Fonte: `docs/stories/0032-lang-duplicate-array-keys.story.md`

---
qmd: "lang duplicate array keys.story"
title: "Lang: 781 chiavi duplicate in lang_service.php, tutte nella sezione fields"
type: story
module: Lang
epic: 7
story_id: "LANG-7.3"
slug: lang-duplicate-array-keys
status: review
created: 2026-08-24
updated: 2026-08-24
repository: https://github.com/laraxot/module_lang_fila5
tags:
  - phpstan
  - lang
  - traduzioni
  - duplicazione
  - array
estimated_effort: "0.25 dev-day"
issues:
  - "https://github.com/laraxot/bashscripts_fila5/issues/10"
discussions:
  - "https://github.com/laraxot/bashscripts_fila5/discussions/11"
blocked_by: []
related:
  - "../../../Xot/docs/stories/5.37.zero-conflict-markers-repo-wide.story.md"
  - "../../../Xot/docs/stories/5.42.prompts-numbering-uniqueness.story.md"
  - "../../../../../docs/wiki/log.md"
  - "../../../../../bashscripts/docs/prompts/55-md-conventions.md"
  - "../README.md"
owned_scope:
  - laravel/Modules/Lang/lang/en/lang_service.php
  - laravel/Modules/Lang/docs/stories/0036-lang-duplicate-array-keys.story.md
---
# LANG-7.3 — chiavi duplicate in `lang_service.php`

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

## Story

Come manutentore del gate statico, voglio che `phpstan analyse Modules` torni a zero, e
oggi **tutti i 781 finding stanno in un file solo**: quella è la story.

## Evidenza misurata (2026-08-24)

```text
cd laravel && ./vendor/bin/phpstan analyse Modules --error-format=json
totals.file_errors = 781
```

| | |
|---|---:|
| Moduli coinvolti | **1** (Lang) |
| File coinvolti | **1** (`lang/en/lang_service.php`) |
| Identifier | **1** (`array.duplicateKey`) |

Il file ha 10.028 righe e 1760 blocchi di secondo livello, di cui **934 chiavi distinte**:
**770 chiavi compaiono più di una volta**.

### Il dato che rende la correzione sicura

Analizzando le duplicazioni **con lo scope della sezione** — `fields.title` e
`actions.title` sono chiavi diverse in PHP, e PHPStan non le confonde:

| | |
|---|---:|
| Chiavi duplicate **dentro la stessa sezione** | 770 |
| Di queste, in `fields` | **770 (tutte)** |
| Gruppi in cui i blocchi duplicati sono **byte-identici** | **770 (tutti)** |
| Gruppi con contenuto divergente | **0** |

Nessuna scelta da fare: le copie sono identiche. Tenere la prima e togliere le altre non
cambia il valore di nessuna chiave.

> Una prima analisi senza lo scope di sezione contava 54 «duplicati divergenti». Erano
> falsi positivi: `fields.title` con `label/placeholder/helper_text` contro `actions.title`
> con `label/icon/tooltip`. Chiavi diverse, in sezioni diverse, entrambe legittime.

## Perché conta, oltre al gate

In PHP, in un array letterale con chiavi ripetute **vince l'ultima** e le precedenti sono
codice morto, senza alcun avviso a runtime. Qui le copie sono identiche, quindi non c'è un
bug di comportamento — ma il file pesa 328 KB per contenere 934 chiavi utili, e ogni
`__('lang_service.fields.x')` carica tutto.

Il rischio vero è futuro: se qualcuno modifica **la prima** occorrenza di una chiave
credendo di aggiornare la traduzione, non succede niente. La modifica è silenziosamente
ignorata.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. `cd laravel && ./vendor/bin/phpstan analyse Modules` → **0 errori**, cache pulita.
2. In `lang_service.php` nessuna chiave compare più di una volta **all'interno della stessa
   sezione**. Le omonimie fra sezioni diverse (`fields.title` / `actions.title`) restano.
3. Il file resta PHP valido (`php -l`) e l'array resta caricabile: il numero di chiavi
   distinte per sezione **prima e dopo è identico**.
4. Nessun valore cambia: per ogni chiave, il blocco conservato è byte-identico a quello che
   c'era prima della correzione.
5. La correzione tocca **solo** `lang/en/lang_service.php`. Nessuna modifica a
   `phpstan.neon`, nessun `@phpstan-ignore`, nessuna baseline.

## Tasks / Subtasks

<!-- LOCKED. External dev tools must not edit Tasks / Subtasks. -->

- [x] Misurare i duplicati con lo scope della sezione, non globalmente (AC: #2).
- [x] Verificare che ogni gruppo di duplicati sia byte-identico (AC: #4).
- [ ] Rimuovere le occorrenze successive alla prima, dentro ogni sezione (AC: #2).
- [ ] Verificare `php -l` e il conteggio delle chiavi distinte per sezione (AC: #3).
- [ ] Rieseguire il gate a cache pulita (AC: #1).

## Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

- **Lo scope della sezione è la parte che conta.** Contare i duplicati sul nome della
  chiave senza sapere in quale sezione sta produce 54 falsi divergenti e rischia di far
  cancellare `actions.title` credendolo copia di `fields.title`.
- **Non toccare le altre lingue senza rimisurare.** Solo `en` è nel payload di PHPStan
  oggi; se `it` ha lo stesso difetto, è un'altra misura e un'altra riga di questa story.
- **Niente `@phpstan-ignore`, niente baseline.** La policy del progetto è esplicita: gli
  errori si correggono.
- **Il file è generato?** Se esiste un generatore delle traduzioni che ha prodotto le
  duplicazioni, correggere il file senza correggere il generatore è lavoro da rifare. Da
  verificare prima di chiudere.

## Testing

<!-- LOCKED. External dev tools must not edit Testing. -->

- `php -l laravel/Modules/Lang/lang/en/lang_service.php`.
- Confronto strutturale prima/dopo: per ogni sezione, l'insieme delle chiavi distinte deve
  essere **identico**; cambia solo il numero di blocchi.
- Confronto dei valori: per ogni chiave conservata, il blocco è byte-identico all'originale.
- Gate: `rm -rf /tmp/phpstan && ./vendor/bin/phpstan analyse Modules` → 0 errori, con una
  sola corsa in serie (le corse concorrenti si corrompono sulla `tmpDir` condivisa).

## Dev Agent Record

<!-- Da compilare durante l'implementazione. -->

### Esecuzione 2026-08-24 — Claude (Opus 5)

**781 finding, un file, una causa. Rimossi 770 blocchi duplicati, nessun valore cambiato.**

| | Prima | Dopo |
|---|---:|---:|
| Righe di `lang_service.php` | 10.028 | **5.715** |
| Blocchi di secondo livello | 1.760 | 990 |
| Chiavi distinte caricate da PHP | **1.089** | **1.089** |
| Finding `array.duplicateKey` | 781 | 0 |

#### La verifica che rende la correzione difendibile

Non ho confrontato il testo: ho confrontato **l'array che PHP carica**, prima e dopo,
serializzandolo in JSON.

```php
<?php $a = require $argv[1]; echo json_encode($a);
```

Esito: stesse sezioni, stesse chiavi in ogni sezione, **stessi valori**, 1.089 chiavi in
entrambi i casi. Il file è dimezzato e l'applicazione riceve esattamente lo stesso array.

#### L'errore che stavo per fare

La prima analisi contava i duplicati **sul nome della chiave**, senza sapere in quale
sezione stessero. Risultato: 54 «duplicati divergenti», con `title` che appariva sia come
`label/placeholder/helper_text` sia come `label/icon/tooltip`.

Sembrava un conflitto da risolvere a mano. Non lo era: erano `fields.title` e
`actions.title` — **chiavi diverse, in sezioni diverse, entrambe legittime**. PHPStan non
le ha mai confuse; le ho confuse io contandole male.

Rifatta l'analisi con lo scope della sezione: **770 duplicati, tutti dentro `fields`, tutti
byte-identici, zero divergenti**. La correzione da «editoriale, 54 decisioni» è diventata
«meccanica, zero decisioni».

Il generatore: cercato in `Modules/Lang/app/Actions` e `app/Console`, nessuno script
produce questo file. Non è output rigenerabile, quindi la correzione non verrà sovrascritta.

#### Le altre lingue: verificate, non toccate

La Dev Note chiedeva di misurare `it` prima di chiudere. Fatto, con lo stesso criterio
(chiavi con lo scope della sezione):

| Locale | Blocchi | Distinti | Duplicati |
|---|---:|---:|---:|
| `de` | 11 | 11 | **0** |
| `en` | 990 | 990 | **0** (dopo la correzione) |
| `it` | 991 | 991 | **0** |

Il difetto era **solo** in `en`. `it` ha una chiave in più di `en`: è un disallineamento di
copertura fra le due lingue, non un duplicato, e appartiene a un'altra story.

#### Coda: l'ultimo duplicato non era innocuo

Dopo la rimozione dei 770, PHPStan ne segnalava ancora **uno**:
`'notify::filament'`, definito due volte nella stessa sezione.

Il mio parser a due livelli non lo aveva visto perché stava a una profondità diversa. L'ho
trovato con un rilevatore basato sul **tokenizer PHP** invece che sull'indentazione — con
`token_get_all` e una pila di array aperti, il livello di annidamento non conta:

```bash
php /tmp/dupkeys.php Modules/Lang/lang/en/lang_service.php
# riga 1605: chiave duplicata 'notify::filament' (prima occorrenza a riga 1369)
```

E qui, a differenza degli altri 770, **le due copie non erano identiche**:

```php
'notify::filament' => [                    // riga 1369
    'components' => [ 'params-badges' => [] ],
],
...
'notify::filament' => [],                  // riga 1605 — vuota
```

In PHP vince l'ultima: il blocco **vuoto** sovrascriveva quello popolato, e
`notify::filament.components.params-badges` era irraggiungibile. Non era rumore da lint,
era una chiave di traduzione persa.

Rimossa la copia vuota. È l'**unica** modifica di questa story che cambia il comportamento
a runtime, e lo cambia nel verso giusto: la chiave torna a esistere.

`./vendor/bin/phpstan analyse Modules/Lang/lang/en/lang_service.php` → **[OK] No errors**.

#### Lezione per il rilevatore

Contare i duplicati con una regex sull'indentazione funziona finché la struttura è
regolare, e fallisce in silenzio appena qualcosa è annidato diversamente. Il tokenizer non
ha questo limite: `php /tmp/dupkeys.php` è tre volte più corto del parser a livelli e trova
i duplicati a **qualunque** profondità. Vale la pena portarlo in
`bashscripts/quality-gates/`.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).
