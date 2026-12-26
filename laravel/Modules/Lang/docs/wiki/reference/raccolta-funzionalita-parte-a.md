---
title: "Lang · Funzionalita parte a"
type: reference
qmd: "Lang Funzionalita parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Lang · Funzionalita parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Report: Metodi con nome duplicato nei moduli e nei temi](#duplicate-methods-report-d6ff6cdb6d) · `duplicate-methods-report.md`
- [Analisi Metodi Duplicati - Modulo Lang](#duplicate-methods-dbc530d328) · `duplicate-methods.md`
- [Metodi duplicati: Lang](#duplicate-methods-c6d1b33d8d) · `duplicate_methods.md`
- [Report: Metodi con nome duplicato nei moduli e nei temi](#duplicate-methods-report-df117a1fe3) · `duplicate_methods_report.md`
- [Audit Traduzioni Inglesi -  nome progetto](#english-translation-4690cceec2) · `english-translation.md`
- [Enum Translation Pattern - Implementazione Regola Critica](#enum-translation-implementation-8f1370a312) · `enum-translation-implementation.md`
- [Enum Translation Pattern - Regola Critica](#enum-translation-78804b69e5) · `enum-translation.md`
- [💡 **Esempi Pratici Modulo Lang - Laraxot**](#examples-cfb2db6f15) · `examples.md`
- [Regole di Naming per File](#file-naming-rules-775b95674a) · `file-naming-rules.md`
- [Regole di Naming per File](#file-naming-34b7a23add) · `file-naming.md`
- [Analisi Approfondita del Modulo Lang](#filosofia-modulo-lang-fe9b8bb27b) · `filosofia-modulo-lang.md`
- [Lang Service Helper Text Fix](#lang-service-helper-text-fix-c3f8a006de) · `fixes/lang-service-helper-text-fix.md`
- [Correzioni Errori Sintassi File Traduzione - Gennaio 2025](#fixes-syntaxs-57a1202546) · `fixes-syntaxs.md`
- [Correzioni Errori Sintassi File Traduzione - Gennaio 2025](#fixesi-sintassi-877f1d7b28) · `fixesi-sintassi.md`
- [frameworks](#frameworks-9f77f3c979) · `frameworks.md`
- [Google Translate](#google-translate-83c4fd3120) · `google-translate.md`
- [html2pdf advanced: puntatore](#advanced-6832084d7e) · `html2pdf/advanced.md`
- [html2pdf index: puntatore](#index-186cf443ba) · `html2pdf/index.md`
- [html2pdf laravel: puntatore](#laravel-fcf9868e36) · `html2pdf/laravel.md`
- [html2pdf styling: puntatore](#styling-b6f1fd2379) · `html2pdf/styling.md`
- [html2pdf usage: puntatore](#usage-d586d31a41) · `html2pdf/usage.md`
- [README](#readme-a3d303ad5b) · `integration/README.md`
- [google_translate](#google-translate-ac6a5fe817) · `integration/google-translate.md`
- [links](#links-48bae44648) · `integration/links.md`
- [links01](#links01-4326c6ffef) · `integration/links01.md`
- [Integrazione di mcamara/laravel-localization](#integration-mc-laravel-localization-42210c7399) · `integration-mc-laravel-localization.md`
- [Integrazione di mcamara/laravel-localization](#integration-mc-laravel-localization-e3fad37e09) · `integration_mc_laravel_localization.md`
- [Introducendo Lang](#introduction-f90b081e51) · `introduction.md`
- [Investigation Translation Pipeline](#investigation-0eabc71487) · `investigation/investigation.md`
- [Refined Italian Text Audit Report](#italian-text-refined-17eb34b470) · `italian-text-refined.md`
- [Italian Text in Non-Italian Translation Files - Audit Report](#italian-text-1e9b8423da) · `italian-text.md`
- [Collegamento alle Traduzioni del Modulo Chart](#lang-link-321cd99265) · `lang-link.md`
- [Lang Service Helper Text Fix](#lang-service-helper-text-fix-c5594a33fc) · `lang-service-helper-text-fix.md`
- [Lang Service Helper Text](#lang-service-helper-text-3da2961f8a) · `lang-service-helper-text.md`
- [LangServiceProvider](#lang-service-provider-backlink-b71f3c990b) · `lang-service-provider-backlink.md`
- [Miglioramenti LangServiceProvider](#lang-service-provider-improvements-11c10aa31b) · `lang-service-provider-improvements.md`
- [LangServiceProvider: Analisi e Proposte di Miglioramento](#lang-service-provider-f93d9299c5) · `lang-service-provider.md`
- [Aggiornamento File di Traduzione Lang Service - 2025-01-06](#lang-service-translation-updates-b6326145ff) · `lang-service-translation-updates-.md`
- [Aggiornamento File di Traduzione Lang Service - 2025-01-06](#lang-service-translation-updates-aggiornamento-file-traduzio-c8c1af199d) · `lang-service-translation-updates-aggiornamento-file-traduzione.md`
- [Aggiornamento File di Traduzione Lang Service - 2025-01-06](#lang-service-translation-updates-91be044479) · `lang-service-translation-updates.md`
- [Collegamento alle Traduzioni del Modulo Chart](#lang-link-26a01fd54d) · `lang_link.md`
- [Lang Service Helper Text Fix](#lang-service-helper-text-fix-b29f1a1096) · `lang_service_helper_text_fix.md`
- [LangServiceProvider: Analisi e Proposte di Miglioramento](#lang-service-provider-e886722ddf) · `lang_service_provider.md`
- [Miglioramenti LangServiceProvider](#lang-service-provider-improvements-f2156f4cdb) · `lang_service_provider_improvements.md`
- [LangBase Classes - Requisiti e Pattern](#langbase-classes-requirements-942e546081) · `langbase-classes-requirements.md`

<a id="duplicate-methods-report-d6ff6cdb6d"></a>

## Report: Metodi con nome duplicato nei moduli e nei temi

Fonte `duplicate-methods-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Report: Metodi con nome duplicato nei moduli e nei temi"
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

# Report: Metodi con nome duplicato nei moduli e nei temi

## Introduzione
Questo documento elenca i metodi PHP presenti nei sotto‑directory `laravel/Modules` e `laravel/Themes` che compaiono più di una volta nel codicebase.
L’analisi è stata effettuata mediante **grep** ricorsivo sui file `.php` e il conteggio delle occorrenze è mostrato per ciascun metodo.

## Metodologia
```bash
grep -rhE "function\s+[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" laravel/Modules --include="*.php" | \
  grep -oE "[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" | \
  sed 's/($//' | \
  sort | \
  uniq -c | \
  sort -rn
```

Il comando restituisce il numero di occorrenze di ogni firma di metodo (`function nome()`).
Sono stati considerati tutti i metodi pubblici, protetti e privati dichiarati all’interno dei file PHP dei moduli e dei temi.

## Risultati
Di seguito la classifica dei metodi più frequenti (solo quelli con più di una occorrenza).

| Conteggio | Nome metodo |
|---------|-------------|
| 500 | `up` |
| 467 | `definition` |
| 463 | `execute` |
| 320 | `down` |
| 257 | `getFormSchema` |
| 208 | `__construct` |
| 146 | `getHeaderActions` |
| 144 | `setUp` |
| 130 | `casts` |
| 124 | `update` |
| 117 | `getInfolistSchema` |
| 116 | `getPages` |
| 115 | `delete` |
| 113 | `create` |
| 107 | `viewAny` |
| 105 | `view` |
|  94 | `handle` |
|  87 | `toArray` |
|  86 | `mount` |
|  79 | `restore` |
|  74 | `getDefaultName` |
|  71 | `getTableFilters` |
|  69 | `make` |
|  68 | `run` |
|  64 | `fromArray` |
|  54 | `render` |
|  53 | `getEloquentQuery` |
|  34 | `configureEmailVerification` |
|  30 | `table` |
|  29 | `getForms` |
|  25 | `getModel` |
|  23 | `getLabel` |
|  22 | `getTableHeaderActions` |
|  22 | `fillForms` |
|  22 | `boot` |
|  21 | `save` |

### Osservazioni
1. **Metodi di ciclo di vita diEloquent/Doctrine** (`up`, `down`, `boot`, `__construct`) sono presenti in quasi tutti i modelli e le classi di migrazione; la loro abbondanza è prevista dal design del framework Laravel.
2. **Metodi di query e risposta** (`getFormSchema`, `getTableSchema`, `getRelations`) compaiono frequentemente nelle classi di repository e dei controller, riflettendo un modello di “*builder*” riutilizzabile.
3. Alcuni metodi come `definition`, `execute` e `handle` sono usati internamente da Laravel per definire comandi Artisan e per la gestione di eventi; la loro presenza multipla è intenzionale.
4. Metodi più specifici del dominio (es. `up`, `down` nelle migrazioni, `mount` nei componenti Livewire, `restore` nelle classi di recupero) mostrano una distribuzione regolare ma non emergono duplicati *inaspettati* al di fuori della struttura di Laravel.

## Conclusioni
- Non sono emersi **metodi con nome duplicato** che violino le convenzioni di Laravel; tutti i nomi ricorrenti sono parte integrante dell’architettura del framework.
- La presenza multipla di metodi come `up`, `definition` e `execute` è **prevista** e non indica errori di progettazione.
- Per future revisioni del codice, potrebbe essere utile:
  1. **Documentare** le classi che sovrascrivono metodi Laravel con intenti specifici, aggiungendo commenti esplicativi.
  2. **Rinominare** eventuali metodi custom che coincidentalmente condividono nomi generici di Laravel per evitare ambiguità (es.: `up` potrebbe essere stato scelto come nome custom in qualche modulo; verificare se necessario).
  3. **Implementare** un piccolo script di linting che evidenzi override non documentati di metodi del nucleo.

## Allegati
- `docs/duplicate_methods_report.md` (questo file)
- Script di ricerca (`find_duplicate_methods.sh`) disponibile in `bashscripts/` per replicare l’analisi.


<a id="duplicate-methods-dbc530d328"></a>

## Analisi Metodi Duplicati - Modulo Lang

Fonte `duplicate-methods.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Analisi Metodi Duplicati - Modulo Lang"
module: "Lang"
type: concept
tags: [migrazione, filament]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Analisi Metodi Duplicati - Modulo Lang

**Totale Gruppi di Duplicati**:

## Sommario Esecutivo

Questo documento identifica i metodi duplicati nel modulo **Lang** che potrebbero beneficiare di refactoring.

### Statistiche

| Tipo Refactoring | Conteggio |
|------------------|----------:|
| **Trait** | 0 |
| **Base Class** | 0 |
| **Interface** | 6 |
| **Altro** | 1 |

## Dettaglio Metodi Duplicati

### 1. Metodo: `linkable`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ✅ 100%

**Trovato in  file2 file**:

- `Post::linkable` - [Modules/Lang/app/Models/Post.php:183](Modules/Lang/app/Models/Post.php)
- `NotifyTheme::linkable` - [Modules/Notify/app/Models/NotifyTheme.php:179](Modules/Notify/app/Models/NotifyTheme.php) (Modulo: Notify)

**Signature**:
```php
public function linkable(): void
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (2 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Procedere con refactoring** - Alta confidenza e bassa complessità rendono questa ottimizzazione sicura.

---

### 2. Metodo: `trans`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ⚠️ 66%

**Trovato in  file3 file**:

- `TransArrayAction::trans` - [Modules/Lang/app/Actions/TransArrayAction.php:44](Modules/Lang/app/Actions/TransArrayAction.php)
- `TransCollectionAction::trans` - [Modules/Lang/app/Actions/TransCollectionAction.php:43](Modules/Lang/app/Actions/TransCollectionAction.php)
- `TenantService::trans` - [Modules/Tenant/app/Services/TenantService.php:347](Modules/Tenant/app/Services/TenantService.php) (Modulo: Tenant)

**Signature**:
```php
public function trans(mixed $item): string
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (3 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Valutare attentamente** - Analizzare le implementazioni specifiche prima di procedere.

---

### 3. Metodo: `getSlugOptions`

**Tipo Refactoring**: `Pattern` | **Complessità**: 🔴 High | **Confidenza**: ⚠️ 50%

**Trovato in  file4 file**:

- `Ticket::getSlugOptions` - [Modules/Project/app/Models/Ticket.php:234](Modules/Project/app/Models/Ticket.php) (Modulo: progetto corrente)
- `Post::getSlugOptions` - [Modules/Lang/app/Models/Post.php:174](Modules/Lang/app/Models/Post.php)
- `MailTemplate::getSlugOptions` - [Modules/Notify/app/Models/MailTemplate.php:112](Modules/Notify/app/Models/MailTemplate.php) (Modulo: Notify)
- `BaseTenant::getSlugOptions` - [Modules/User/app/Models/BaseTenant.php:59](Modules/User/app/Models/BaseTenant.php) (Modulo: User)

**Signature**:
```php
public function getSlugOptions(): SlugOptions
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (4 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli

##### ⚠️ Rischi e Considerazioni

- Complessità elevata del refactoring
- Possibili breaking changes
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Valutare attentamente** - Analizzare le implementazioni specifiche prima di procedere.

---

### 4. Metodo: `getRows`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ❌ 38%

**Trovato in  file18 file**:

- `Attachment::getRows` - [Modules/Cms/app/Models/Attachment.php:132](Modules/Cms/app/Models/Attachment.php) (Modulo: Cms)
- `Conf::getRows` - [Modules/Cms/app/Models/Conf.php:37](Modules/Cms/app/Models/Conf.php) (Modulo: Cms)
- `Menu::getRows` - [Modules/Cms/app/Models/Menu.php:177](Modules/Cms/app/Models/Menu.php) (Modulo: Cms)
- `Module::getRows` - [Modules/Cms/app/Models/Module.php:45](Modules/Cms/app/Models/Module.php) (Modulo: Cms)
- `Page::getRows` - [Modules/Cms/app/Models/Page.php:113](Modules/Cms/app/Models/Page.php) (Modulo: Cms)
- `PageContent::getRows` - [Modules/Cms/app/Models/PageContent.php:82](Modules/Cms/app/Models/PageContent.php) (Modulo: Cms)
- `Section::getRows` - [Modules/Cms/app/Models/Section.php:99](Modules/Cms/app/Models/Section.php) (Modulo: Cms)
- `Comune::getRows` - [Modules/Geo/app/Models/Comune.php:124](Modules/Geo/app/Models/Comune.php) (Modulo: Geo)
- `Locality::getRows` - [Modules/Geo/app/Models/Locality.php:70](Modules/Geo/app/Models/Locality.php) (Modulo: Geo)
- `Province::getRows` - [Modules/Geo/app/Models/Province.php:51](Modules/Geo/app/Models/Province.php) (Modulo: Geo)
- `Region::getRows` - [Modules/Geo/app/Models/Region.php:63](Modules/Geo/app/Models/Region.php) (Modulo: Geo)
- `TranslationFile::getRows` - [Modules/Lang/app/Models/TranslationFile.php:100](Modules/Lang/app/Models/TranslationFile.php)
- `Domain::getRows` - [Modules/Tenant/app/Models/Domain.php:41](Modules/Tenant/app/Models/Domain.php) (Modulo: Tenant)
- `TestSushiModel::getRows` - [Modules/Tenant/app/Models/TestSushiModel.php:98](Modules/Tenant/app/Models/TestSushiModel.php) (Modulo: Tenant)
- `SocialProvider::getRows` - [Modules/User/app/Models/SocialProvider.php:98](Modules/User/app/Models/SocialProvider.php) (Modulo: User)
- `InformationSchemaTable::getRows` - [Modules/Xot/app/Models/InformationSchemaTable.php:137](Modules/Xot/app/Models/InformationSchemaTable.php) (Modulo: Xot)
- `Log::getRows` - [Modules/Xot/app/Models/Log.php:66](Modules/Xot/app/Models/Log.php) (Modulo: Xot)
- `Module::getRows` - [Modules/Xot/app/Models/Module.php:56](Modules/Xot/app/Models/Module.php) (Modulo: Xot)

**Signature**:
```php
public function getRows(): array
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (18 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Analisi manuale richiesta** - Le differenze tra le implementazioni potrebbero essere significative.

---

### 5. Metodo: `casts`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ❌ 33%

**Trovato in  file105 file**:

- `BaseModel::casts` - [Modules/Activity/app/Models/BaseModel.php:56](Modules/Activity/app/Models/BaseModel.php) (Modulo: Activity)
- `Article::casts` - [Modules/Blog/app/Models/Article.php:273](Modules/Blog/app/Models/Article.php) (Modulo: Blog)
- `Banner::casts` - [Modules/Blog/app/Models/Banner.php:196](Modules/Blog/app/Models/Banner.php) (Modulo: Blog)
- `BaseModel::casts` - [Modules/Blog/app/Models/BaseModel.php:65](Modules/Blog/app/Models/BaseModel.php) (Modulo: Blog)
- `BaseMorphPivot::casts` - [Modules/Blog/app/Models/BaseMorphPivot.php:57](Modules/Blog/app/Models/BaseMorphPivot.php) (Modulo: Blog)
- `BasePivot::casts` - [Modules/Blog/app/Models/BasePivot.php:51](Modules/Blog/app/Models/BasePivot.php) (Modulo: Blog)
- `BaseTreeModel::casts` - [Modules/Blog/app/Models/BaseTreeModel.php:55](Modules/Blog/app/Models/BaseTreeModel.php) (Modulo: Blog)
- `Category::casts` - [Modules/Blog/app/Models/Category.php:200](Modules/Blog/app/Models/Category.php) (Modulo: Blog)
- `Menu::casts` - [Modules/Blog/app/Models/Menu.php:148](Modules/Blog/app/Models/Menu.php) (Modulo: Blog)
- `Taggable::casts` - [Modules/Blog/app/Models/Taggable.php:135](Modules/Blog/app/Models/Taggable.php) (Modulo: Blog)
- `Attachment::casts` - [Modules/Cms/app/Models/Attachment.php:144](Modules/Cms/app/Models/Attachment.php) (Modulo: Cms)
- `BaseModel::casts` - [Modules/Cms/app/Models/BaseModel.php:60](Modules/Cms/app/Models/BaseModel.php) (Modulo: Cms)
- `BaseModelLang::casts` - [Modules/Cms/app/Models/BaseModelLang.php:58](Modules/Cms/app/Models/BaseModelLang.php) (Modulo: Cms)
- `BaseMorphPivot::casts` - [Modules/Cms/app/Models/BaseMorphPivot.php:56](Modules/Cms/app/Models/BaseMorphPivot.php) (Modulo: Cms)
- `BasePivot::casts` - [Modules/Cms/app/Models/BasePivot.php:52](Modules/Cms/app/Models/BasePivot.php) (Modulo: Cms)
- `BaseTreeModel::casts` - [Modules/Cms/app/Models/BaseTreeModel.php:163](Modules/Cms/app/Models/BaseTreeModel.php) (Modulo: Cms)
- `Menu::casts` - [Modules/Cms/app/Models/Menu.php:190](Modules/Cms/app/Models/Menu.php) (Modulo: Cms)
- `Page::casts` - [Modules/Cms/app/Models/Page.php:123](Modules/Cms/app/Models/Page.php) (Modulo: Cms)
- `PageContent::casts` - [Modules/Cms/app/Models/PageContent.php:104](Modules/Cms/app/Models/PageContent.php) (Modulo: Cms)
- `Section::casts` - [Modules/Cms/app/Models/Section.php:84](Modules/Cms/app/Models/Section.php) (Modulo: Cms)
- `BaseModel::casts` - [Modules/Comment/app/Models/BaseModel.php:44](Modules/Comment/app/Models/BaseModel.php) (Modulo: Comment)
- `BaseMorphPivot::casts` - [Modules/Comment/app/Models/BaseMorphPivot.php:54](Modules/Comment/app/Models/BaseMorphPivot.php) (Modulo: Comment)
- `BasePivot::casts` - [Modules/Comment/app/Models/BasePivot.php:41](Modules/Comment/app/Models/BasePivot.php) (Modulo: Comment)
- `Activity::casts` - [Modules/Project/app/Models/Activity.php:50](Modules/Project/app/Models/Activity.php) (Modulo: progetto corrente)
- `BaseModel::casts` - [Modules/Project/app/Models/BaseModel.php:47](Modules/Project/app/Models/BaseModel.php) (Modulo: progetto corrente)
- `BasePivot::casts` - [Modules/Project/app/Models/BasePivot.php:49](Modules/Project/app/Models/BasePivot.php) (Modulo: progetto corrente)
- `Category::casts` - [Modules/Project/app/Models/Category.php:117](Modules/Project/app/Models/Category.php) (Modulo: progetto corrente)
- `Faq::casts` - [Modules/Project/app/Models/Faq.php:63](Modules/Project/app/Models/Faq.php) (Modulo: progetto corrente)
- `FaqCategory::casts` - [Modules/Project/app/Models/FaqCategory.php:67](Modules/Project/app/Models/FaqCategory.php) (Modulo: progetto corrente)
- `PushSubscription::casts` - [Modules/Project/app/Models/PushSubscription.php:58](Modules/Project/app/Models/PushSubscription.php) (Modulo: progetto corrente)
- `Ticket::casts` - [Modules/Project/app/Models/Ticket.php:188](Modules/Project/app/Models/Ticket.php) (Modulo: progetto corrente)
- `TicketCategory::casts` - [Modules/Project/app/Models/TicketCategory.php:51](Modules/Project/app/Models/TicketCategory.php) (Modulo: progetto corrente)
- `BaseModel::casts` - [Modules/Gdpr/app/Models/BaseModel.php:58](Modules/Gdpr/app/Models/BaseModel.php) (Modulo: Gdpr)
- `BaseMorphPivot::casts` - [Modules/Gdpr/app/Models/BaseMorphPivot.php:67](Modules/Gdpr/app/Models/BaseMorphPivot.php) (Modulo: Gdpr)
- `BasePivot::casts` - [Modules/Gdpr/app/Models/BasePivot.php:47](Modules/Gdpr/app/Models/BasePivot.php) (Modulo: Gdpr)
- `Address::casts` - [Modules/Geo/app/Models/Address.php:190](Modules/Geo/app/Models/Address.php) (Modulo: Geo)
- `BaseModel::casts` - [Modules/Geo/app/Models/BaseModel.php:59](Modules/Geo/app/Models/BaseModel.php) (Modulo: Geo)
- `BaseMorphPivot::casts` - [Modules/Geo/app/Models/BaseMorphPivot.php:59](Modules/Geo/app/Models/BaseMorphPivot.php) (Modulo: Geo)
- `BasePivot::casts` - [Modules/Geo/app/Models/BasePivot.php:45](Modules/Geo/app/Models/BasePivot.php) (Modulo: Geo)
- `Comune::casts` - [Modules/Geo/app/Models/Comune.php:131](Modules/Geo/app/Models/Comune.php) (Modulo: Geo)
- `Locality::casts` - [Modules/Geo/app/Models/Locality.php:53](Modules/Geo/app/Models/Locality.php) (Modulo: Geo)
- `Location::casts` - [Modules/Geo/app/Models/Location.php:89](Modules/Geo/app/Models/Location.php) (Modulo: Geo)
- `Place::casts` - [Modules/Geo/app/Models/Place.php:117](Modules/Geo/app/Models/Place.php) (Modulo: Geo)
- `BaseModel::casts` - [Modules/Job/app/Models/BaseModel.php:74](Modules/Job/app/Models/BaseModel.php) (Modulo: Job)
- `BaseMorphPivot::casts` - [Modules/Job/app/Models/BaseMorphPivot.php:56](Modules/Job/app/Models/BaseMorphPivot.php) (Modulo: Job)
- `Export::casts` - [Modules/Job/app/Models/Export.php:77](Modules/Job/app/Models/Export.php) (Modulo: Job)
- `FailedImportRow::casts` - [Modules/Job/app/Models/FailedImportRow.php:81](Modules/Job/app/Models/FailedImportRow.php) (Modulo: Job)
- `FailedJob::casts` - [Modules/Job/app/Models/FailedJob.php:81](Modules/Job/app/Models/FailedJob.php) (Modulo: Job)
- `Import::casts` - [Modules/Job/app/Models/Import.php:120](Modules/Job/app/Models/Import.php) (Modulo: Job)
- `Job::casts` - [Modules/Job/app/Models/Job.php:134](Modules/Job/app/Models/Job.php) (Modulo: Job)
- `JobBatch::casts` - [Modules/Job/app/Models/JobBatch.php:182](Modules/Job/app/Models/JobBatch.php) (Modulo: Job)
- `JobManager::casts` - [Modules/Job/app/Models/JobManager.php:163](Modules/Job/app/Models/JobManager.php) (Modulo: Job)
- `Result::casts` - [Modules/Job/app/Models/Result.php:111](Modules/Job/app/Models/Result.php) (Modulo: Job)
- `Schedule::casts` - [Modules/Job/app/Models/Schedule.php:209](Modules/Job/app/Models/Schedule.php) (Modulo: Job)
- `ScheduleHistory::casts` - [Modules/Job/app/Models/ScheduleHistory.php:129](Modules/Job/app/Models/ScheduleHistory.php) (Modulo: Job)
- `Task::casts` - [Modules/Job/app/Models/Task.php:355](Modules/Job/app/Models/Task.php) (Modulo: Job)
- `TaskComment::casts` - [Modules/Job/app/Models/TaskComment.php:57](Modules/Job/app/Models/TaskComment.php) (Modulo: Job)
- `BaseModel::casts` - [Modules/Lang/app/Models/BaseModel.php:63](Modules/Lang/app/Models/BaseModel.php)
- `BaseModelLang::casts` - [Modules/Lang/app/Models/BaseModelLang.php:71](Modules/Lang/app/Models/BaseModelLang.php)
- `BaseMorphPivot::casts` - [Modules/Lang/app/Models/BaseMorphPivot.php:55](Modules/Lang/app/Models/BaseMorphPivot.php)
- `Post::casts` - [Modules/Lang/app/Models/Post.php:292](Modules/Lang/app/Models/Post.php)
- `TranslationFile::casts` - [Modules/Lang/app/Models/TranslationFile.php:90](Modules/Lang/app/Models/TranslationFile.php)
- `BaseModel::casts` - [Modules/Media/app/Models/BaseModel.php:61](Modules/Media/app/Models/BaseModel.php) (Modulo: Media)
- `Media::casts` - [Modules/Media/app/Models/Media.php:340](Modules/Media/app/Models/Media.php) (Modulo: Media)
- `BaseModel::casts` - [Modules/Notify/app/Models/BaseModel.php:60](Modules/Notify/app/Models/BaseModel.php) (Modulo: Notify)
- `BaseMorphPivot::casts` - [Modules/Notify/app/Models/BaseMorphPivot.php:56](Modules/Notify/app/Models/BaseMorphPivot.php) (Modulo: Notify)
- `BasePivot::casts` - [Modules/Notify/app/Models/BasePivot.php:52](Modules/Notify/app/Models/BasePivot.php) (Modulo: Notify)
- `Contact::casts` - [Modules/Notify/app/Models/Contact.php:179](Modules/Notify/app/Models/Contact.php) (Modulo: Notify)
- `MailTemplate::casts` - [Modules/Notify/app/Models/MailTemplate.php:100](Modules/Notify/app/Models/MailTemplate.php) (Modulo: Notify)
- `MailTemplateLog::casts` - [Modules/Notify/app/Models/MailTemplateLog.php:68](Modules/Notify/app/Models/MailTemplateLog.php) (Modulo: Notify)
- `MailTemplateVersion::casts` - [Modules/Notify/app/Models/MailTemplateVersion.php:132](Modules/Notify/app/Models/MailTemplateVersion.php) (Modulo: Notify)
- `Notification::casts` - [Modules/Notify/app/Models/Notification.php:114](Modules/Notify/app/Models/Notification.php) (Modulo: Notify)
- `NotificationLog::casts` - [Modules/Notify/app/Models/NotificationLog.php:83](Modules/Notify/app/Models/NotificationLog.php) (Modulo: Notify)
- `NotificationTemplate::casts` - [Modules/Notify/app/Models/NotificationTemplate.php:120](Modules/Notify/app/Models/NotificationTemplate.php) (Modulo: Notify)
- `NotificationTemplateVersion::casts` - [Modules/Notify/app/Models/NotificationTemplateVersion.php:67](Modules/Notify/app/Models/NotificationTemplateVersion.php) (Modulo: Notify)
- `NotifyTheme::casts` - [Modules/Notify/app/Models/NotifyTheme.php:186](Modules/Notify/app/Models/NotifyTheme.php) (Modulo: Notify)
- `BaseModel::casts` - [Modules/Rating/app/Models/BaseModel.php:55](Modules/Rating/app/Models/BaseModel.php) (Modulo: Rating)
- `BaseMorphPivot::casts` - [Modules/Rating/app/Models/BaseMorphPivot.php:59](Modules/Rating/app/Models/BaseMorphPivot.php) (Modulo: Rating)
- `Rating::casts` - [Modules/Rating/app/Models/Rating.php:132](Modules/Rating/app/Models/Rating.php) (Modulo: Rating)
- `BaseModel::casts` - [Modules/Tenant/app/Models/BaseModel.php:61](Modules/Tenant/app/Models/BaseModel.php) (Modulo: Tenant)
- `Tenant::casts` - [Modules/Tenant/app/Models/Tenant.php:93](Modules/Tenant/app/Models/Tenant.php) (Modulo: Tenant)
- `TestSushiModel::casts` - [Modules/Tenant/app/Models/TestSushiModel.php:127](Modules/Tenant/app/Models/TestSushiModel.php) (Modulo: Tenant)
- `name::casts` - [Modules/User/app/Models/Authentication.php:74](Modules/User/app/Models/Authentication.php) (Modulo: User)
- `AuthenticationLog::casts` - [Modules/User/app/Models/AuthenticationLog.php:62](Modules/User/app/Models/AuthenticationLog.php) (Modulo: User)
- `BaseModel::casts` - [Modules/User/app/Models/BaseModel.php:58](Modules/User/app/Models/BaseModel.php) (Modulo: User)
- `BaseMorphPivot::casts` - [Modules/User/app/Models/BaseMorphPivot.php:65](Modules/User/app/Models/BaseMorphPivot.php) (Modulo: User)
- `BasePivot::casts` - [Modules/User/app/Models/BasePivot.php:49](Modules/User/app/Models/BasePivot.php) (Modulo: User)
- `BaseProfile::casts` - [Modules/User/app/Models/BaseProfile.php:169](Modules/User/app/Models/BaseProfile.php) (Modulo: User)
- `BaseUser::casts` - [Modules/User/app/Models/BaseUser.php:85](Modules/User/app/Models/BaseUser.php) (Modulo: User)
- `BaseUuidModel::casts` - [Modules/User/app/Models/BaseUuidModel.php:59](Modules/User/app/Models/BaseUuidModel.php) (Modulo: User)
- `Device::casts` - [Modules/User/app/Models/Device.php:60](Modules/User/app/Models/Device.php) (Modulo: User)
- `DeviceUser::casts` - [Modules/User/app/Models/DeviceUser.php:100](Modules/User/app/Models/DeviceUser.php) (Modulo: User)
- `ModelHasRole::casts` - [Modules/User/app/Models/ModelHasRole.php:75](Modules/User/app/Models/ModelHasRole.php) (Modulo: User)
- `Notification::casts` - [Modules/User/app/Models/Notification.php:80](Modules/User/app/Models/Notification.php) (Modulo: User)
- `OauthAccessToken::casts` - [Modules/User/app/Models/OauthAccessToken.php:57](Modules/User/app/Models/OauthAccessToken.php) (Modulo: User)
- `OauthClient::casts` - [Modules/User/app/Models/OauthClient.php:62](Modules/User/app/Models/OauthClient.php) (Modulo: User)
- `PermissionRole::casts` - [Modules/User/app/Models/PermissionRole.php:53](Modules/User/app/Models/PermissionRole.php) (Modulo: User)
- `SocialProvider::casts` - [Modules/User/app/Models/SocialProvider.php:105](Modules/User/app/Models/SocialProvider.php) (Modulo: User)
- `Team::casts` - [Modules/User/app/Models/Team.php:34](Modules/User/app/Models/Team.php) (Modulo: User)
- `Tenant::casts` - [Modules/User/app/Models/Tenant.php:45](Modules/User/app/Models/Tenant.php) (Modulo: User)
- `BaseExtra::casts` - [Modules/Xot/app/Models/BaseExtra.php:80](Modules/Xot/app/Models/BaseExtra.php) (Modulo: Xot)
- `BaseModel::casts` - [Modules/Xot/app/Models/BaseModel.php:55](Modules/Xot/app/Models/BaseModel.php) (Modulo: Xot)
- `BaseMorphPivot::casts` - [Modules/Xot/app/Models/BaseMorphPivot.php:99](Modules/Xot/app/Models/BaseMorphPivot.php) (Modulo: Xot)
- `Log::casts` - [Modules/Xot/app/Models/Log.php:91](Modules/Xot/app/Models/Log.php) (Modulo: Xot)
- `Module::casts` - [Modules/Xot/app/Models/Module.php:81](Modules/Xot/app/Models/Module.php) (Modulo: Xot)

**Signature**:
```php
protected function casts(): array
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (105 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Analisi manuale richiesta** - Le differenze tra le implementazioni potrebbero essere significative.

---

### 6. Metodo: `get`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ❌ 33%

**Trovato in  file3 file**:

- `TranslatorService::get` - [Modules/Lang/app/Services/TranslatorService.php:28](Modules/Lang/app/Services/TranslatorService.php)
- `SubtitleService::get` - [Modules/Media/app/Services/SubtitleService.php:105](Modules/Media/app/Services/SubtitleService.php) (Modulo: Media)
- `MetatagService::get` - [Modules/Seo/app/Services/MetatagService.php:30](Modules/Seo/app/Services/MetatagService.php) (Modulo: Seo)

**Signature**:
```php
public function get($key, array $replace = [], $locale = null, $fallback = true): void
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (3 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Analisi manuale richiesta** - Le differenze tra le implementazioni potrebbero essere significative.

---

### 7. Metodo: `execute`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ❌ 9%

**Trovato in  file62 file**:

- `CompletionAction::execute` - [Modules/AI/app/Actions/CompletionAction.php:18](Modules/AI/app/Actions/CompletionAction.php) (Modulo: AI)
- `BasicSentimentAnalyzer::execute` - [Modules/AI/app/Actions/SentimentAction.php:91](Modules/AI/app/Actions/SentimentAction.php) (Modulo: AI)
- `LogActivityAction::execute` - [Modules/Activity/app/Actions/LogActivityAction.php:31](Modules/Activity/app/Actions/LogActivityAction.php) (Modulo: Activity)
- `LogModelCreatedAction::execute` - [Modules/Activity/app/Actions/LogModelCreatedAction.php:28](Modules/Activity/app/Actions/LogModelCreatedAction.php) (Modulo: Activity)
- `LogModelDeletedAction::execute` - [Modules/Activity/app/Actions/LogModelDeletedAction.php:28](Modules/Activity/app/Actions/LogModelDeletedAction.php) (Modulo: Activity)
- `LogModelUpdatedAction::execute` - [Modules/Activity/app/Actions/LogModelUpdatedAction.php:28](Modules/Activity/app/Actions/LogModelUpdatedAction.php) (Modulo: Activity)
- `LogUserLoginAction::execute` - [Modules/Activity/app/Actions/LogUserLoginAction.php:26](Modules/Activity/app/Actions/LogUserLoginAction.php) (Modulo: Activity)
- `LogUserLogoutAction::execute` - [Modules/Activity/app/Actions/LogUserLogoutAction.php:26](Modules/Activity/app/Actions/LogUserLogoutAction.php) (Modulo: Activity)
- `ImportFromNewsApi::execute` - [Modules/Blog/app/Actions/ImportFromNewsApi.php:20](Modules/Blog/app/Actions/ImportFromNewsApi.php) (Modulo: Blog)
- `GetStyleClassAction::execute` - [Modules/Cms/app/Actions/GetStyleClassAction.php:15](Modules/Cms/app/Actions/GetStyleClassAction.php) (Modulo: Cms)
- `GetViewThemeByViewAction::execute` - [Modules/Cms/app/Actions/GetViewThemeByViewAction.php:13](Modules/Cms/app/Actions/GetViewThemeByViewAction.php) (Modulo: Cms)
- `SaveFooterConfigAction::execute` - [Modules/Cms/app/Actions/SaveFooterConfigAction.php:14](Modules/Cms/app/Actions/SaveFooterConfigAction.php) (Modulo: Cms)
- `SaveHeadernavConfigAction::execute` - [Modules/Cms/app/Actions/SaveHeadernavConfigAction.php:12](Modules/Cms/app/Actions/SaveHeadernavConfigAction.php) (Modulo: Cms)
- `ChangeStatus::execute` - [Modules/Project/app/Actions/ChangeStatus.php:12](Modules/Project/app/Actions/ChangeStatus.php) (Modulo: progetto corrente)
- `GenerateTicketsAction::execute` - [Modules/Project/app/Actions/GenerateTicketsAction.php:24](Modules/Project/app/Actions/GenerateTicketsAction.php) (Modulo: progetto corrente)
- `CalculateDistanceAction::execute` - [Modules/Geo/app/Actions/CalculateDistanceAction.php:47](Modules/Geo/app/Actions/CalculateDistanceAction.php) (Modulo: Geo)
- `ClusterLocationsAction::execute` - [Modules/Geo/app/Actions/ClusterLocationsAction.php:25](Modules/Geo/app/Actions/ClusterLocationsAction.php) (Modulo: Geo)
- `FilterCoordinatesAction::execute` - [Modules/Geo/app/Actions/FilterCoordinatesAction.php:29](Modules/Geo/app/Actions/FilterCoordinatesAction.php) (Modulo: Geo)
- `FilterCoordinatesInRadius::execute` - [Modules/Geo/app/Actions/FilterCoordinatesInRadius.php:15](Modules/Geo/app/Actions/FilterCoordinatesInRadius.php) (Modulo: Geo)
- `FilterCoordinatesInRadiusAction::execute` - [Modules/Geo/app/Actions/FilterCoordinatesInRadiusAction.php:31](Modules/Geo/app/Actions/FilterCoordinatesInRadiusAction.php) (Modulo: Geo)
- `FormatCoordinatesAction::execute` - [Modules/Geo/app/Actions/FormatCoordinatesAction.php:11](Modules/Geo/app/Actions/FormatCoordinatesAction.php) (Modulo: Geo)
- `GetAddressDataFromFullAddressAction::execute` - [Modules/Geo/app/Actions/GetAddressDataFromFullAddressAction.php:36](Modules/Geo/app/Actions/GetAddressDataFromFullAddressAction.php) (Modulo: Geo)
- `GetBoundingBoxAction::execute` - [Modules/Geo/app/Actions/GetBoundingBoxAction.php:12](Modules/Geo/app/Actions/GetBoundingBoxAction.php) (Modulo: Geo)
- `GetCoordinatesAction::execute` - [Modules/Geo/app/Actions/GetCoordinatesAction.php:23](Modules/Geo/app/Actions/GetCoordinatesAction.php) (Modulo: Geo)
- `GetCoordinatesByAddressAction::execute` - [Modules/Geo/app/Actions/GetCoordinatesByAddressAction.php:13](Modules/Geo/app/Actions/GetCoordinatesByAddressAction.php) (Modulo: Geo)
- `OptimizeRouteAction::execute` - [Modules/Geo/app/Actions/OptimizeRouteAction.php:25](Modules/Geo/app/Actions/OptimizeRouteAction.php) (Modulo: Geo)
- `UpdateCoordinatesAction::execute` - [Modules/Geo/app/Actions/UpdateCoordinatesAction.php:24](Modules/Geo/app/Actions/UpdateCoordinatesAction.php) (Modulo: Geo)
- `ValidateCoordinatesAction::execute` - [Modules/Geo/app/Actions/ValidateCoordinatesAction.php:9](Modules/Geo/app/Actions/ValidateCoordinatesAction.php) (Modulo: Geo)
- `DummyAction::execute` - [Modules/Job/app/Actions/DummyAction.php:16](Modules/Job/app/Actions/DummyAction.php) (Modulo: Job)
- `ExecuteTaskAction::execute` - [Modules/Job/app/Actions/ExecuteTaskAction.php:12](Modules/Job/app/Actions/ExecuteTaskAction.php) (Modulo: Job)
- `GetTaskCommandsAction::execute` - [Modules/Job/app/Actions/GetTaskCommandsAction.php:16](Modules/Job/app/Actions/GetTaskCommandsAction.php) (Modulo: Job)
- `GetTaskFrequenciesAction::execute` - [Modules/Job/app/Actions/GetTaskFrequenciesAction.php:17](Modules/Job/app/Actions/GetTaskFrequenciesAction.php) (Modulo: Job)
- `GetAllModuleTranslationAction::execute` - [Modules/Lang/app/Actions/GetAllModuleTranslationAction.php:20](Modules/Lang/app/Actions/GetAllModuleTranslationAction.php)
- `GetAllTranslationAction::execute` - [Modules/Lang/app/Actions/GetAllTranslationAction.php:20](Modules/Lang/app/Actions/GetAllTranslationAction.php)
- `GetTransPathAction::execute` - [Modules/Lang/app/Actions/GetTransPathAction.php:20](Modules/Lang/app/Actions/GetTransPathAction.php)
- `PublishTranslationAction::execute` - [Modules/Lang/app/Actions/PublishTranslationAction.php:21](Modules/Lang/app/Actions/PublishTranslationAction.php)
- `ReadTranslationFileAction::execute` - [Modules/Lang/app/Actions/ReadTranslationFileAction.php:22](Modules/Lang/app/Actions/ReadTranslationFileAction.php)
- `SaveTransAction::execute` - [Modules/Lang/app/Actions/SaveTransAction.php:21](Modules/Lang/app/Actions/SaveTransAction.php)
- `SyncTranslationsAction::execute` - [Modules/Lang/app/Actions/SyncTranslationsAction.php:23](Modules/Lang/app/Actions/SyncTranslationsAction.php)
- `TransArrayAction::execute` - [Modules/Lang/app/Actions/TransArrayAction.php:25](Modules/Lang/app/Actions/TransArrayAction.php)
- `TransCollectionAction::execute` - [Modules/Lang/app/Actions/TransCollectionAction.php:26](Modules/Lang/app/Actions/TransCollectionAction.php)
- `WriteTranslationFileAction::execute` - [Modules/Lang/app/Actions/WriteTranslationFileAction.php:29](Modules/Lang/app/Actions/WriteTranslationFileAction.php)
- `GetAttachmentsSchemaAction::execute` - [Modules/Media/app/Actions/GetAttachmentsSchemaAction.php:36](Modules/Media/app/Actions/GetAttachmentsSchemaAction.php) (Modulo: Media)
- `SaveAttachmentsAction::execute` - [Modules/Media/app/Actions/SaveAttachmentsAction.php:17](Modules/Media/app/Actions/SaveAttachmentsAction.php) (Modulo: Media)
- `BuildMailMessageAction::execute` - [Modules/Notify/app/Actions/BuildMailMessageAction.php:21](Modules/Notify/app/Actions/BuildMailMessageAction.php) (Modulo: Notify)
- `EsendexSendAction::execute` - [Modules/Notify/app/Actions/EsendexSendAction.php:31](Modules/Notify/app/Actions/EsendexSendAction.php) (Modulo: Notify)
- `NetfunSendAction::execute` - [Modules/Notify/app/Actions/NetfunSendAction.php:40](Modules/Notify/app/Actions/NetfunSendAction.php) (Modulo: Notify)
- `SendAppointmentNotificationAction::execute` - [Modules/Notify/app/Actions/SendAppointmentNotificationAction.php:31](Modules/Notify/app/Actions/SendAppointmentNotificationAction.php) (Modulo: Notify)
- `SendNotificationAction::execute` - [Modules/Notify/app/Actions/SendNotificationAction.php:34](Modules/Notify/app/Actions/SendNotificationAction.php) (Modulo: Notify)
- `SmtpMailSendAction::execute` - [Modules/Notify/app/Actions/SmtpMailSendAction.php:16](Modules/Notify/app/Actions/SmtpMailSendAction.php) (Modulo: Notify)
- `GetTenantNameAction::execute` - [Modules/Tenant/app/Actions/GetTenantNameAction.php:23](Modules/Tenant/app/Actions/GetTenantNameAction.php) (Modulo: Tenant)
- `GetUserDataAction::execute` - [Modules/UI/app/Actions/GetUserDataAction.php:14](Modules/UI/app/Actions/GetUserDataAction.php) (Modulo: UI)
- `GetCurrentDeviceAction::execute` - [Modules/User/app/Actions/GetCurrentDeviceAction.php:25](Modules/User/app/Actions/GetCurrentDeviceAction.php) (Modulo: User)
- `ExecuteArtisanCommandAction::execute` - [Modules/Xot/app/Actions/ExecuteArtisanCommandAction.php:50](Modules/Xot/app/Actions/ExecuteArtisanCommandAction.php) (Modulo: Xot)
- `GeneratePdfAction::execute` - [Modules/Xot/app/Actions/GeneratePdfAction.php:14](Modules/Xot/app/Actions/GeneratePdfAction.php) (Modulo: Xot)
- `GetModelByModelTypeAction::execute` - [Modules/Xot/app/Actions/GetModelByModelTypeAction.php:23](Modules/Xot/app/Actions/GetModelByModelTypeAction.php) (Modulo: Xot)
- `GetModelClassByModelTypeAction::execute` - [Modules/Xot/app/Actions/GetModelClassByModelTypeAction.php:22](Modules/Xot/app/Actions/GetModelClassByModelTypeAction.php) (Modulo: Xot)
- `GetModelTypeByModelAction::execute` - [Modules/Xot/app/Actions/GetModelTypeByModelAction.php:22](Modules/Xot/app/Actions/GetModelTypeByModelAction.php) (Modulo: Xot)
- `GetTransKeyAction::execute` - [Modules/Xot/app/Actions/GetTransKeyAction.php:20](Modules/Xot/app/Actions/GetTransKeyAction.php) (Modulo: Xot)
- `GetViewAction::execute` - [Modules/Xot/app/Actions/GetViewAction.php:25](Modules/Xot/app/Actions/GetViewAction.php) (Modulo: Xot)
- `GetViewByClassAction::execute` - [Modules/Xot/app/Actions/GetViewByClassAction.php:27](Modules/Xot/app/Actions/GetViewByClassAction.php) (Modulo: Xot)
- `ParsePrintPageStringAction::execute` - [Modules/Xot/app/Actions/ParsePrintPageStringAction.php:28](Modules/Xot/app/Actions/ParsePrintPageStringAction.php) (Modulo: Xot)

**Signature**:
```php
public function execute(string $prompt): CompletionData
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (62 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Analisi manuale richiesta** - Le differenze tra le implementazioni potrebbero essere significative.

---

---

## Legenda

### Tipo di Refactoring

- **Trait**: Metodi con implementazione identica o molto simile
- **Base Class**: Metodi con logica comune ma implementazioni variabili
- **Interface**: Metodi con stessa signature ma implementazioni diverse
- **Pattern**: Metodi che seguono pattern simili ma richiedono analisi più approfondita

### Complessità di Refactoring

- **Low**: Refactoring semplice, basso rischio
- **Medium**: Refactoring moderato, richiede test accurati
- **High**: Refactoring complesso, richiede analisi approfondita

### Percentuale di Confidenza

Indica quanto è probabile che il refactoring sia vantaggioso:
- **90-100%**: Altamente raccomandato
- **70-89%**: Raccomandato
- **50-69%**: Valutare caso per caso
- **< 50%**: Richiede analisi dettagliata


<a id="duplicate-methods-c6d1b33d8d"></a>

## Metodi duplicati: Lang

Fonte `duplicate_methods.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Metodi duplicati: Lang"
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

# Metodi duplicati: Lang

Analisi sintetica dei metodi PHP con lo stesso nome all’interno di questo ambito.

- File PHP analizzati: **87**
- Metodi duplicati trovati: **32**

## Metodi duplicati

| Metodo | Occorrenze | Note |
|--------|----------|------|
| `execute` | 11 | candidato a trait/helper |
| `getHeaderActions` | 6 | candidato a trait/helper |
| `casts` | 5 | candidato a trait/helper |
| `getFormSchema` | 4 | candidato a trait/helper |
| `render` | 4 | candidato a trait/helper |
| `run` | 4 | candidato a trait/helper |
| `up` | 4 | candidato a trait/helper |
| `changeLanguage` | 3 | candidato a trait/helper |
| `create` | 3 | candidato a trait/helper |
| `definition` | 3 | candidato a trait/helper |
| `delete` | 3 | candidato a trait/helper |
| `forceDelete` | 3 | candidato a trait/helper |
| `getLanguageFromPath` | 3 | candidato a trait/helper |
| `getLanguageUrl` | 3 | candidato a trait/helper |
| `getTranslatableLocales` | 3 | candidato a trait/helper |
| `restore` | 3 | candidato a trait/helper |
| `setUp` | 3 | candidato a trait/helper |
| `update` | 3 | candidato a trait/helper |
| `view` | 3 | candidato a trait/helper |
| `viewAny` | 3 | candidato a trait/helper |

... altri 12 metodi duplicati non elencati per sintesi.

## Riflessioni

- I duplicati con nomi generici (`__construct`, `up`, `down`, `definition`) sono spesso inevitabili, ma vanno monitorati.
- Quando un metodo compare in più classi con firme simili, conviene valutare un trait o una classe base condivisa.
- Se il metodo ha firme diverse, meglio evitare l’ereditarietà implicita e preferire un service/helper dedicato.
- Per i metodi di tipo accessor/mutator, la duplicazione è spesso legata a pattern Eloquent ricorrenti.

> Documento generato il 2026-06-15 da Claude Code.


<a id="duplicate-methods-report-df117a1fe3"></a>

## Report: Metodi con nome duplicato nei moduli e nei temi

Fonte `duplicate_methods_report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Report: Metodi con nome duplicato nei moduli e nei temi"
module: "Lang"
type: concept
tags: [REDUNDANCY, ANALYSIS]
created: 2026-07-14
updated: 2026-07-14
qmd: "redundancy analysis"
related:
  - "./italian-text-refined-audit-report.md"
status: superseded
superseded_by: duplicate-methods-report.md
~~~

</details>

# Report: Metodi con nome duplicato nei moduli e nei temi

## Introduzione
Questo documento elenca i metodi PHP presenti nei sotto‑directory `laravel/Modules` e `laravel/Themes` che compaiono più di una volta nel codicebase.
L’analisi è stata effettuata mediante **grep** ricorsivo sui file `.php` e il conteggio delle occorrenze è mostrato per ciascun metodo.

## Metodologia
```bash
grep -rhE "function\s+[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" laravel/Modules --include="*.php" | \
  grep -oE "[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" | \
  sed 's/($//' | \
  sort | \
  uniq -c | \
  sort -rn
```

Il comando restituisce il numero di occorrenze di ogni firma di metodo (`function nome()`).
Sono stati considerati tutti i metodi pubblici, protetti e privati dichiarati all’interno dei file PHP dei moduli e dei temi.

## Risultati
Di seguito la classifica dei metodi più frequenti (solo quelli con più di una occorrenza).

| Conteggio | Nome metodo |
|---------|-------------|
| 500 | `up` |
| 467 | `definition` |
| 463 | `execute` |
| 320 | `down` |
| 257 | `getFormSchema` |
| 208 | `__construct` |
| 146 | `getHeaderActions` |
| 144 | `setUp` |
| 130 | `casts` |
| 124 | `update` |
| 117 | `getInfolistSchema` |
| 116 | `getPages` |
| 115 | `delete` |
| 113 | `create` |
| 107 | `viewAny` |
| 105 | `view` |
|  94 | `handle` |
|  87 | `toArray` |
|  86 | `mount` |
|  79 | `restore` |
|  74 | `getDefaultName` |
|  71 | `getTableFilters` |
|  69 | `make` |
|  68 | `run` |
|  64 | `fromArray` |
|  54 | `render` |
|  53 | `getEloquentQuery` |
|  34 | `configureEmailVerification` |
|  30 | `table` |
|  29 | `getForms` |
|  25 | `getModel` |
|  23 | `getLabel` |
|  22 | `getTableHeaderActions` |
|  22 | `fillForms` |
|  22 | `boot` |
|  21 | `save` |

### Osservazioni
1. **Metodi di ciclo di vita diEloquent/Doctrine** (`up`, `down`, `boot`, `__construct`) sono presenti in quasi tutti i modelli e le classi di migrazione; la loro abbondanza è prevista dal design del framework Laravel.
2. **Metodi di query e risposta** (`getFormSchema`, `getTableSchema`, `getRelations`) compaiono frequentemente nelle classi di repository e dei controller, riflettendo un modello di “*builder*” riutilizzabile.
3. Alcuni metodi come `definition`, `execute` e `handle` sono usati internamente da Laravel per definire comandi Artisan e per la gestione di eventi; la loro presenza multipla è intenzionale.
4. Metodi più specifici del dominio (es. `up`, `down` nelle migrazioni, `mount` nei componenti Livewire, `restore` nelle classi di recupero) mostrano una distribuzione regolare ma non emergono duplicati *inaspettati* al di fuori della struttura di Laravel.

## Conclusioni
- Non sono emersi **metodi con nome duplicato** che violino le convenzioni di Laravel; tutti i nomi ricorrenti sono parte integrante dell’architettura del framework.
- La presenza multipla di metodi come `up`, `definition` e `execute` è **prevista** e non indica errori di progettazione.
- Per future revisioni del codice, potrebbe essere utile:
  1. **Documentare** le classi che sovrascrivono metodi Laravel con intenti specifici, aggiungendo commenti esplicativi.
  2. **Rinominare** eventuali metodi custom che coincidentalmente condividono nomi generici di Laravel per evitare ambiguità (es.: `up` potrebbe essere stato scelto come nome custom in qualche modulo; verificare se necessario).
  3. **Implementare** un piccolo script di linting che evidenzi override non documentati di metodi del nucleo.

## Allegati
- `docs/duplicate_methods_report.md` (questo file)
- Script di ricerca (`find_duplicate_methods.sh`) disponibile in `bashscripts/` per replicare l’analisi.


<a id="english-translation-4690cceec2"></a>

## Audit Traduzioni Inglesi -  nome progetto

Fonte `english-translation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Audit Traduzioni Inglesi - <nome progetto>"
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

# Audit Traduzioni Inglesi - <nome progetto>

## Panoramica

Questo documento traccia l'audit e la correzione delle traduzioni inglesi nei file di lingua del progetto <nome progetto>. Molti file nelle cartelle `lang/en/` contengono ancora testo in italiano che deve essere tradotto.

## Problemi Identificati

### File Completamente in Italiano

1. **Modules/UI/lang/en/opening_hours.php** ✅ CORRETTO
   - Status: Tradotto completamente
   - Conteneva: Tutto il testo in italiano
   - Risolto: [DATE]

2. **Modules/Notify/lang/en/test_smtp.php** ✅ CORRETTO
   - Status: Tradotto completamente
   - Conteneva: Tutto il testo in italiano
   - Risolto: [DATE]

3. **Modules/Notify/lang/en/send_email.php** ✅ CORRETTO
   - Status: Tradotto completamente
   - Conteneva: Tutto il testo in italiano
   - Risolto: [DATE]

### File con Mix Italiano/Inglese

1. **Modules/<nome progetto>/lang/en/find_doctor_widget.php** ✅ CORRETTO
   - Status: Tradotto completamente
   - Conteneva: Placeholder in italiano
   - Risolto: [DATE]

2. **Modules/UI/lang/en/opening_hours_field.php** ✅ CORRETTO
   - Status: Aggiornato completamente
   - Problemi: Mancavano molte voci presenti in italiano + sintassi array() invece di []
   - Risolto: [DATE]
   - Aggiunte: Tutte le voci mancanti (morning, afternoon, morning_label, afternoon_label, etc.)
   - Convertito: Sintassi short array []

3. **Modules/<nome progetto>/lang/en/doctor.php** ✅ CORRETTO
   - Status: Aggiornato completamente
   - Problemi: Sintassi array() invece di [] + molte voci mancanti dalla versione italiana
   - Risolto: [DATE]
   - Aggiunte: Tutte le voci mancanti (steps, fields, filters, actions, messages, sections, validation, empty_state, specialties)
   - Convertito: Sintassi short array []
   - Struttura: Allineata completamente con la versione italiana

4. **Modules/<nome progetto>/lang/de/doctor.php** ✅ CORRETTO
   - Status: Aggiornato completamente
   - Problemi: Era completamente in italiano invece che in tedesco + sintassi array() invece di []
   - Risolto: [DATE]
   - Tradotto: Tutto il contenuto in tedesco appropriato
   - Aggiunte: Tutte le voci mancanti dalla versione italiana
   - Convertito: Sintassi short array []

5. **Modules/<nome progetto>/lang/en/user_type_enum.php** ✅ CORRETTO
   - Status: Aggiornato completamente
   - Problemi: Testo in italiano + sintassi array() invece di [] + mancava declare(strict_types=1)
   - Risolto: [DATE]
   - Traduzioni: Complete in inglese (Doctor, Patient, Administrator)
   - Convertito: Sintassi short array [] + declare(strict_types=1)

6. **Modules/<nome progetto>/lang/de/user_type_enum.php** ✅ CORRETTO
   - Status: Aggiornato completamente
   - Problemi: Testo in italiano + sintassi array() invece di [] + mancava declare(strict_types=1)
   - Risolto: [DATE]
   - Traduzioni: Complete in tedesco (Arzt, Patient, Administrator)
   - Convertito: Sintassi short array [] + declare(strict_types=1)

## File da Verificare

### Modulo <nome progetto> - File con Testo Italiano in Cartelle EN/DE

I seguenti file contengono ancora testo in italiano nelle cartelle `en/` e `de/` e necessitano di correzione:

#### Cartella EN (21 file)
- `Modules/<nome progetto>/lang/en/admin.php`
- `Modules/<nome progetto>/lang/en/doctor-resource.php`
- `Modules/<nome progetto>/lang/en/find_doctor_and_appointment_widget.php`
- `Modules/<nome progetto>/lang/en/studio.php`
- `Modules/<nome progetto>/lang/en/doctor_availability.php`
- `Modules/<nome progetto>/lang/en/patient.php`
- `Modules/<nome progetto>/lang/en/medical_history.php`
- `Modules/<nome progetto>/lang/en/doctor_calendar.php`
- `Modules/<nome progetto>/lang/en/user-resource.php`
- `Modules/<nome progetto>/lang/en/filament.php`
- `Modules/<nome progetto>/lang/en/relation-managers.php`
- `Modules/<nome progetto>/lang/en/<nome progetto>.php`
- `Modules/<nome progetto>/lang/en/doctor_availability_calendar.php`
- `Modules/<nome progetto>/lang/en/widgets.php`
- `Modules/<nome progetto>/lang/en/appointment_workflow.php`
- `Modules/<nome progetto>/lang/en/studio-resource.php`
- `Modules/<nome progetto>/lang/en/fields.php`
- `Modules/<nome progetto>/lang/en/patient-resource.php`
- `Modules/<nome progetto>/lang/en/user.php`

#### Cartella DE (25 file)
- `Modules/<nome progetto>/lang/de/clinical_stats.php`
- `Modules/<nome progetto>/lang/de/admin.php`
- `Modules/<nome progetto>/lang/de/doctor_availabilities.php`
- `Modules/<nome progetto>/lang/de/actions.php`
- `Modules/<nome progetto>/lang/de/find_doctor_widget.php`
- `Modules/<nome progetto>/lang/de/doctor-resource.php`
- `Modules/<nome progetto>/lang/de/find-doctor-widget.php`
- `Modules/<nome progetto>/lang/de/find_doctor_and_appointment_widget.php`
- `Modules/<nome progetto>/lang/de/notifications.php`
- `Modules/<nome progetto>/lang/de/studio.php`
- `Modules/<nome progetto>/lang/de/doctor_availability.php`
- `Modules/<nome progetto>/lang/de/patient.php`
- `Modules/<nome progetto>/lang/de/doctor_calendar.php`
- `Modules/<nome progetto>/lang/de/user-resource.php`
- `Modules/<nome progetto>/lang/de/filament.php`
- `Modules/<nome progetto>/lang/de/success.php`
- `Modules/<nome progetto>/lang/de/appointment.php`
- `Modules/<nome progetto>/lang/de/relation-managers.php`
- `Modules/<nome progetto>/lang/de/<nome progetto>.php`
- `Modules/<nome progetto>/lang/de/doctor_availability_manager.php`
- `Modules/<nome progetto>/lang/de/doctor_availability_calendar.php`
- `Modules/<nome progetto>/lang/de/opening_hours.php`
- `Modules/<nome progetto>/lang/de/widgets.php`
- `Modules/<nome progetto>/lang/de/appointment_workflow.php`
- `Modules/<nome progetto>/lang/de/studio-resource.php`
- `Modules/<nome progetto>/lang/de/fields.php`
- `Modules/<nome progetto>/lang/de/patient-resource.php`
- `Modules/<nome progetto>/lang/de/user.php`

### Altri Moduli - File da Verificare

I seguenti file sono stati identificati come contenenti testo in italiano e necessitano di traduzione:

### Modulo Notify
- `Modules/Notify/lang/en/send_aws_email.php`
- `Modules/Notify/lang/en/channel.php`
- `Modules/Notify/lang/en/send_telegram.php`
- `Modules/Notify/lang/en/notify.php`
- `Modules/Notify/lang/en/dashboard.php`
- `Modules/Notify/lang/en/telegram.php`

### Modulo <nome progetto>
- `Modules/<nome progetto>/lang/en/find_doctor_and_appointment_widget.php`
- `Modules/<nome progetto>/lang/en/doctor_availability.php`
- `Modules/<nome progetto>/lang/en/doctor_calendar.php`
- `Modules/<nome progetto>/lang/en/doctor_availability_calendar.php`

### Altri Moduli
- `Modules/Geo/lang/en/setting.php`
- `Modules/Cms/lang/en/calendar.php`
- `Modules/Cms/lang/en/txt.php`
- `Modules/<nome progetto>/lang/en/patient.php`
- `Modules/<nome progetto>/lang/en/doctor.php`
- `Modules/Xot/lang/en/panel.php`
- `Modules/Xot/lang/en/artisan-commands-manager.php`
- `Modules/Xot/lang/en/extra.php`
- `Modules/UI/lang/en/user_calendar.php`
- `Modules/User/lang/en/validation.php`
- `Modules/User/lang/en/registration.php`
- `Modules/Activity/lang/en/log.php`
- `Modules/Job/lang/en/import.php`
- `Modules/Job/lang/en/schedule.php`
- `Modules/Job/lang/en/export.php`

## Regole di Traduzione

### 1. Struttura File
- Utilizzare `declare(strict_types=1);` all'inizio
- Utilizzare sintassi breve degli array `[]`
- Mantenere la struttura gerarchica esistente

### 2. Terminologia
- **Patient**: Paziente → Patient
- **Doctor**: Dottore → Doctor
- **Appointment**: Appuntamento → Appointment
- **Schedule**: Programma → Schedule
- **Configuration**: Configurazione → Configuration
- **Settings**: Impostazioni → Settings
- **Validation**: Validazione → Validation
- **Required**: Obbligatorio → Required
- **Optional**: Opzionale → Optional

### 3. Placeholder
- **Seleziona**: Select
- **Inserisci**: Enter
- **Scegli**: Choose
- **Seleziona una**: Select a
- **Inserisci il**: Enter the

### 4. Messaggi di Errore
- **Errore**: Error
- **Si è verificato un errore**: An error occurred
- **Verifica**: Check
- **Configurazione**: Configuration
- **Parametri**: Parameters

### 5. Azioni
- **Invia**: Send
- **Salva**: Save
- **Modifica**: Edit
- **Elimina**: Delete
- **Visualizza**: View
- **Crea**: Create
- **Aggiorna**: Update

## Processo di Traduzione

### Fase 1: Analisi
1. Identificare il file da tradurre
2. Analizzare la struttura esistente
3. Identificare tutti i testi in italiano

### Fase 2: Traduzione
1. Tradurre mantenendo la struttura
2. Verificare la coerenza terminologica
3. Controllare la grammatica inglese

### Fase 3: Verifica
1. Testare la sintassi PHP
2. Verificare che non ci siano errori
3. Controllare la coerenza con altri file

## Comandi Utili

### Trova File con Testo Italiano
```bash
find ./Modules -path "*/lang/en/*.php" -exec grep -l "Configurazione\|Giorno\|Mattina\|Pomeriggio\|Aperto\|Chiuso\|Lunedì\|Martedì\|Mercoledì\|Giovedì\|Venerdì\|Sabato\|Domenica\|Dalle\|Alle\|Utilizzare\|Lasciare\|Formato\|orario\|precedente\|successivo\|sovrapporsi" {} \;
```

### Verifica Sintassi PHP
```bash
php -l path/to/file.php
```

### Trova Parole Chiave Italiane
```bash
grep -r "Inserisci\|Seleziona\|Configurazione\|Errore\|Verifica" ./Modules/*/lang/en/
```

## Checklist Traduzione

- [ ] File identificato e analizzato
- [ ] Struttura mantenuta
- [ ] Tutti i testi tradotti
- [ ] Terminologia coerente
- [ ] Sintassi PHP verificata
- [ ] Documentazione aggiornata
- [ ] Test funzionale eseguito

## Note Importanti

1. **Mai tradurre**:
   - Nomi di file
   - Chiavi degli array
   - Nomi di classi/funzioni
   - Codici di errore tecnici

2. **Sempre tradurre**:
   - Label per l'utente
   - Placeholder
   - Messaggi di errore
   - Descrizioni
   - Help text

3. **Verificare**:
   - Coerenza terminologica
   - Grammatica inglese
   - Contesto appropriato

## Sintassi Array

### ✅ CORRETTO - Sintassi Short Array
```php
return [
    'field' => [
        'label' => 'Label',
        'placeholder' => 'Placeholder',
        'help' => 'Help text',
    ],
];
```

### ❌ ERRATO - Sintassi Array Tradizionale
```php
return array(
    'field' => array(
        'label' => 'Label',
        'placeholder' => 'Placeholder',
        'help' => 'Help text',
    ),
);
```

**Regola**: Utilizzare SEMPRE la sintassi short array `[]` invece di `array()` in tutti i file di traduzione.

## Collegamenti

- [Regole Traduzioni](raccolta-funzionalita-parte-f.md#translation-standards-dce886a952)
- [Regole Traduzioni](../../../../docs/translation-standards.md)
- [Best Practices Filament](../../../docs/filament-best-practices.md)
- [Convenzioni Laraxot](../../../docs/laraxot_conventions.md)

---

**Ultimo aggiornamento**: [DATE]
**Status**: In corso
# Audit Traduzioni Inglesi - <nome progetto>

## Panoramica

Questo documento traccia l'audit e la correzione delle traduzioni inglesi nei file di lingua del progetto <nome progetto>. Molti file nelle cartelle `lang/en/` contengono ancora testo in italiano che deve essere tradotto.

## Problemi Identificati

### File Completamente in Italiano

1. **Modules/UI/lang/en/opening_hours.php** ✅ CORRETTO
   - Status: Tradotto completamente
   - Conteneva: Tutto il testo in italiano
   - Risolto: [DATE]

2. **Modules/Notify/lang/en/test_smtp.php** ✅ CORRETTO
   - Status: Tradotto completamente
   - Conteneva: Tutto il testo in italiano
   - Risolto: [DATE]

3. **Modules/Notify/lang/en/send_email.php** ✅ CORRETTO
   - Status: Tradotto completamente
   - Conteneva: Tutto il testo in italiano
   - Risolto: [DATE]

### File con Mix Italiano/Inglese

1. **Modules/<nome progetto>/lang/en/find_doctor_widget.php** ✅ CORRETTO
   - Status: Tradotto completamente
   - Conteneva: Placeholder in italiano
   - Risolto: [DATE]

2. **Modules/UI/lang/en/opening_hours_field.php** ✅ CORRETTO
   - Status: Aggiornato completamente
   - Problemi: Mancavano molte voci presenti in italiano + sintassi array() invece di []
   - Risolto: [DATE]
   - Aggiunte: Tutte le voci mancanti (morning, afternoon, morning_label, afternoon_label, etc.)
   - Convertito: Sintassi short array []

3. **Modules/<nome progetto>/lang/en/doctor.php** ✅ CORRETTO
   - Status: Aggiornato completamente
   - Problemi: Sintassi array() invece di [] + molte voci mancanti dalla versione italiana
   - Risolto: [DATE]
   - Aggiunte: Tutte le voci mancanti (steps, fields, filters, actions, messages, sections, validation, empty_state, specialties)
   - Convertito: Sintassi short array []
   - Struttura: Allineata completamente con la versione italiana

4. **Modules/<nome progetto>/lang/de/doctor.php** ✅ CORRETTO
   - Status: Aggiornato completamente
   - Problemi: Era completamente in italiano invece che in tedesco + sintassi array() invece di []
   - Risolto: [DATE]
   - Tradotto: Tutto il contenuto in tedesco appropriato
   - Aggiunte: Tutte le voci mancanti dalla versione italiana
   - Convertito: Sintassi short array []

5. **Modules/<nome progetto>/lang/en/user_type_enum.php** ✅ CORRETTO
   - Status: Aggiornato completamente
   - Problemi: Testo in italiano + sintassi array() invece di [] + mancava declare(strict_types=1)
   - Risolto: [DATE]
   - Traduzioni: Complete in inglese (Doctor, Patient, Administrator)
   - Convertito: Sintassi short array [] + declare(strict_types=1)

6. **Modules/<nome progetto>/lang/de/user_type_enum.php** ✅ CORRETTO
   - Status: Aggiornato completamente
   - Problemi: Testo in italiano + sintassi array() invece di [] + mancava declare(strict_types=1)
   - Risolto: [DATE]
   - Traduzioni: Complete in tedesco (Arzt, Patient, Administrator)
   - Convertito: Sintassi short array [] + declare(strict_types=1)

## File da Verificare

### Modulo <nome progetto> - File con Testo Italiano in Cartelle EN/DE

I seguenti file contengono ancora testo in italiano nelle cartelle `en/` e `de/` e necessitano di correzione:

#### Cartella EN (21 file)
- `Modules/<nome progetto>/lang/en/admin.php`
- `Modules/<nome progetto>/lang/en/doctor-resource.php`
- `Modules/<nome progetto>/lang/en/find_doctor_and_appointment_widget.php`
- `Modules/<nome progetto>/lang/en/studio.php`
- `Modules/<nome progetto>/lang/en/doctor_availability.php`
- `Modules/<nome progetto>/lang/en/patient.php`
- `Modules/<nome progetto>/lang/en/medical_history.php`
- `Modules/<nome progetto>/lang/en/doctor_calendar.php`
- `Modules/<nome progetto>/lang/en/user-resource.php`
- `Modules/<nome progetto>/lang/en/filament.php`
- `Modules/<nome progetto>/lang/en/relation-managers.php`
- `Modules/<nome progetto>/lang/en/<nome progetto>.php`
- `Modules/<nome progetto>/lang/en/doctor_availability_calendar.php`
- `Modules/<nome progetto>/lang/en/widgets.php`
- `Modules/<nome progetto>/lang/en/appointment_workflow.php`
- `Modules/<nome progetto>/lang/en/studio-resource.php`
- `Modules/<nome progetto>/lang/en/fields.php`
- `Modules/<nome progetto>/lang/en/patient-resource.php`
- `Modules/<nome progetto>/lang/en/user.php`

#### Cartella DE (25 file)
- `Modules/<nome progetto>/lang/de/clinical_stats.php`
- `Modules/<nome progetto>/lang/de/admin.php`
- `Modules/<nome progetto>/lang/de/doctor_availabilities.php`
- `Modules/<nome progetto>/lang/de/actions.php`
- `Modules/<nome progetto>/lang/de/find_doctor_widget.php`
- `Modules/<nome progetto>/lang/de/doctor-resource.php`
- `Modules/<nome progetto>/lang/de/find-doctor-widget.php`
- `Modules/<nome progetto>/lang/de/find_doctor_and_appointment_widget.php`
- `Modules/<nome progetto>/lang/de/notifications.php`
- `Modules/<nome progetto>/lang/de/studio.php`
- `Modules/<nome progetto>/lang/de/doctor_availability.php`
- `Modules/<nome progetto>/lang/de/patient.php`
- `Modules/<nome progetto>/lang/de/doctor_calendar.php`
- `Modules/<nome progetto>/lang/de/user-resource.php`
- `Modules/<nome progetto>/lang/de/filament.php`
- `Modules/<nome progetto>/lang/de/success.php`
- `Modules/<nome progetto>/lang/de/appointment.php`
- `Modules/<nome progetto>/lang/de/relation-managers.php`
- `Modules/<nome progetto>/lang/de/<nome progetto>.php`
- `Modules/<nome progetto>/lang/de/doctor_availability_manager.php`
- `Modules/<nome progetto>/lang/de/doctor_availability_calendar.php`
- `Modules/<nome progetto>/lang/de/opening_hours.php`
- `Modules/<nome progetto>/lang/de/widgets.php`
- `Modules/<nome progetto>/lang/de/appointment_workflow.php`
- `Modules/<nome progetto>/lang/de/studio-resource.php`
- `Modules/<nome progetto>/lang/de/fields.php`
- `Modules/<nome progetto>/lang/de/patient-resource.php`
- `Modules/<nome progetto>/lang/de/user.php`

### Altri Moduli - File da Verificare

I seguenti file sono stati identificati come contenenti testo in italiano e necessitano di traduzione:

### Modulo Notify
- `Modules/Notify/lang/en/send_aws_email.php`
- `Modules/Notify/lang/en/channel.php`
- `Modules/Notify/lang/en/send_telegram.php`
- `Modules/Notify/lang/en/notify.php`
- `Modules/Notify/lang/en/dashboard.php`
- `Modules/Notify/lang/en/telegram.php`

### Modulo <nome progetto>
- `Modules/<nome progetto>/lang/en/find_doctor_and_appointment_widget.php`
- `Modules/<nome progetto>/lang/en/doctor_availability.php`
- `Modules/<nome progetto>/lang/en/doctor_calendar.php`
- `Modules/<nome progetto>/lang/en/doctor_availability_calendar.php`

### Altri Moduli
- `Modules/Geo/lang/en/setting.php`
- `Modules/Cms/lang/en/calendar.php`
- `Modules/Cms/lang/en/txt.php`
- `Modules/<nome progetto>/lang/en/patient.php`
- `Modules/<nome progetto>/lang/en/doctor.php`
- `Modules/Xot/lang/en/panel.php`
- `Modules/Xot/lang/en/artisan-commands-manager.php`
- `Modules/Xot/lang/en/extra.php`
- `Modules/UI/lang/en/user_calendar.php`
- `Modules/User/lang/en/validation.php`
- `Modules/User/lang/en/registration.php`
- `Modules/Activity/lang/en/log.php`
- `Modules/Job/lang/en/import.php`
- `Modules/Job/lang/en/schedule.php`
- `Modules/Job/lang/en/export.php`

## Regole di Traduzione

### 1. Struttura File
- Utilizzare `declare(strict_types=1);` all'inizio
- Utilizzare sintassi breve degli array `[]`
- Mantenere la struttura gerarchica esistente

### 2. Terminologia
- **Patient**: Paziente → Patient
- **Doctor**: Dottore → Doctor
- **Appointment**: Appuntamento → Appointment
- **Schedule**: Programma → Schedule
- **Configuration**: Configurazione → Configuration
- **Settings**: Impostazioni → Settings
- **Validation**: Validazione → Validation
- **Required**: Obbligatorio → Required
- **Optional**: Opzionale → Optional

### 3. Placeholder
- **Seleziona**: Select
- **Inserisci**: Enter
- **Scegli**: Choose
- **Seleziona una**: Select a
- **Inserisci il**: Enter the

### 4. Messaggi di Errore
- **Errore**: Error
- **Si è verificato un errore**: An error occurred
- **Verifica**: Check
- **Configurazione**: Configuration
- **Parametri**: Parameters

### 5. Azioni
- **Invia**: Send
- **Salva**: Save
- **Modifica**: Edit
- **Elimina**: Delete
- **Visualizza**: View
- **Crea**: Create
- **Aggiorna**: Update

## Processo di Traduzione

### Fase 1: Analisi
1. Identificare il file da tradurre
2. Analizzare la struttura esistente
3. Identificare tutti i testi in italiano

### Fase 2: Traduzione
1. Tradurre mantenendo la struttura
2. Verificare la coerenza terminologica
3. Controllare la grammatica inglese

### Fase 3: Verifica
1. Testare la sintassi PHP
2. Verificare che non ci siano errori
3. Controllare la coerenza con altri file

## Comandi Utili

### Trova File con Testo Italiano
```bash
find ./Modules -path "*/lang/en/*.php" -exec grep -l "Configurazione\|Giorno\|Mattina\|Pomeriggio\|Aperto\|Chiuso\|Lunedì\|Martedì\|Mercoledì\|Giovedì\|Venerdì\|Sabato\|Domenica\|Dalle\|Alle\|Utilizzare\|Lasciare\|Formato\|orario\|precedente\|successivo\|sovrapporsi" {} \;
```

### Verifica Sintassi PHP
```bash
php -l path/to/file.php
```

### Trova Parole Chiave Italiane
```bash
grep -r "Inserisci\|Seleziona\|Configurazione\|Errore\|Verifica" ./Modules/*/lang/en/
```

## Checklist Traduzione

- [ ] File identificato e analizzato
- [ ] Struttura mantenuta
- [ ] Tutti i testi tradotti
- [ ] Terminologia coerente
- [ ] Sintassi PHP verificata
- [ ] Documentazione aggiornata
- [ ] Test funzionale eseguito

## Note Importanti

1. **Mai tradurre**:
   - Nomi di file
   - Chiavi degli array
   - Nomi di classi/funzioni
   - Codici di errore tecnici

2. **Sempre tradurre**:
   - Label per l'utente
   - Placeholder
   - Messaggi di errore
   - Descrizioni
   - Help text

3. **Verificare**:
   - Coerenza terminologica
   - Grammatica inglese
   - Contesto appropriato

## Sintassi Array

### ✅ CORRETTO - Sintassi Short Array
```php
return [
    'field' => [
        'label' => 'Label',
        'placeholder' => 'Placeholder',
        'help' => 'Help text',
    ],
];
```

### ❌ ERRATO - Sintassi Array Tradizionale
```php
return array(
    'field' => array(
        'label' => 'Label',
        'placeholder' => 'Placeholder',
        'help' => 'Help text',
    ),
);
```

**Regola**: Utilizzare SEMPRE la sintassi short array `[]` invece di `array()` in tutti i file di traduzione.

## Collegamenti

- [Regole Traduzioni](raccolta-funzionalita-parte-f.md#translation-standards-dce886a952)
- [Regole Traduzioni](../../../../docs/translation-standards.md)
- [Best Practices Filament](../../../docs/filament-best-practices.md)
- [Convenzioni Laraxot](../../../docs/laraxot_conventions.md)

---

**Ultimo aggiornamento**: [DATE]
**Status**: In corso


<a id="enum-translation-implementation-8f1370a312"></a>

## Enum Translation Pattern - Implementazione Regola Critica

Fonte `enum-translation-implementation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Enum Translation Pattern - Implementazione Regola Critica"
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


<a id="enum-translation-78804b69e5"></a>

## Enum Translation Pattern - Regola Critica

Fonte `enum-translation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Enum Translation Pattern - Regola Critica"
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
[DATE] - Regola critica per enum translation pattern


<a id="examples-cfb2db6f15"></a>

## 💡 **Esempi Pratici Modulo Lang - Laraxot**

Fonte `examples.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "💡 **Esempi Pratici Modulo Lang - Laraxot**"
module: "Lang"
type: concept
tags: [git, conflicts, resolution, summary]
created: 2026-07-14
updated: 2026-07-14
qmd: "git conflicts resolution summary"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# 💡 **Esempi Pratici Modulo Lang - Laraxot**

## 🎯 **Panoramica**

Questo documento fornisce esempi pratici e casi d'uso reali per il modulo Lang, seguendo i principi **DRY**, **KISS**, **SOLID**, **Robust** e **Laraxot**. Ogni esempio è testato e validato.

---

## 🏗️ **Struttura File Traduzioni**

### **1. File Base - fields.php**

#### **Struttura Completa**
```php
<?php

declare(strict_types=1);

/**
 * Traduzioni per i campi del modulo User.
 *
 * @return array<string, array<string, string>>
 */
return [
    'name' => [
        'label' => 'Nome',
        'placeholder' => 'Inserisci il nome completo',
        'help' => 'Il nome verrà utilizzato per identificare l\'utente nel sistema',
        'validation' => [
            'required' => 'Il nome è obbligatorio',
            'string' => 'Il nome deve essere una stringa',
            'min' => 'Il nome deve essere di almeno :min caratteri',
            'max' => 'Il nome non può superare :max caratteri'
        ]
    ],

    'email' => [
        'label' => 'Indirizzo Email',
        'placeholder' => 'esempio@dominio.com',
        'help' => 'L\'email verrà utilizzata per l\'accesso al sistema',
        'validation' => [
            'required' => 'L\'email è obbligatoria',
            'email' => 'L\'email deve essere valida',
            'unique' => 'Questa email è già in uso',
            'max' => 'L\'email non può superare :max caratteri'
        ]
    ],

    'role' => [
        'label' => 'Ruolo',
        'placeholder' => 'Seleziona un ruolo',
        'help' => 'Il ruolo determina i permessi dell\'utente nel sistema',
        'options' => [
            'admin' => 'Amministratore',
            'manager' => 'Manager',
            'user' => 'Utente',
            'guest' => 'Ospite'
        ],
        'validation' => [
            'required' => 'Il ruolo è obbligatorio',
            'in' => 'Il ruolo selezionato non è valido'
        ]
    ],

    'password' => [
        'label' => 'Password',
        'placeholder' => 'Inserisci la password',
        'help' => 'La password deve contenere almeno 8 caratteri',
        'validation' => [
            'required' => 'La password è obbligatoria',
            'min' => 'La password deve essere di almeno :min caratteri',
            'confirmed' => 'La conferma password non corrisponde'
        ]
    ],

    'password_confirmation' => [
        'label' => 'Conferma Password',
        'placeholder' => 'Conferma la password inserita',
        'help' => 'Ripeti la password per confermare'
    ]
];
```

#### **Struttura Semplificata per Campi Semplici**
```php
<?php

declare(strict_types=1);

/**
 * Traduzioni per campi semplici.
 *
 * @return array<string, array<string, string>>
 */
return [
    'id' => [
        'label' => 'ID',
        'help' => 'Identificativo univoco'
    ],

    'created_at' => [
        'label' => 'Data Creazione',
        'help' => 'Data e ora di creazione del record'
    ],

    'updated_at' => [
        'label' => 'Data Aggiornamento',
        'help' => 'Data e ora dell\'ultimo aggiornamento'
    ]
];
```

---

### **2. File Azioni - actions.php**

#### **Azioni CRUD Standard**
```php
<?php

declare(strict_types=1);

/**
 * Traduzioni per le azioni del modulo User.
 *
 * @return array<string, array<string, string>>
 */
return [
    'create' => [
        'label' => 'Nuovo Utente',
        'icon' => 'heroicon-o-plus',
        'color' => 'primary',
        'tooltip' => 'Crea un nuovo utente nel sistema',
        'modal' => [
            'heading' => 'Crea Nuovo Utente',
            'description' => 'Inserisci i dati per creare un nuovo utente',
            'confirm' => 'Crea Utente',
            'cancel' => 'Annulla'
        ],
        'messages' => [
            'success' => 'Utente creato con successo',
            'error' => 'Si è verificato un errore durante la creazione dell\'utente'
        ]
    ],

    'edit' => [
        'label' => 'Modifica',
        'icon' => 'heroicon-o-pencil',
        'color' => 'warning',
        'tooltip' => 'Modifica i dati dell\'utente selezionato',
        'modal' => [
            'heading' => 'Modifica Utente',
            'description' => 'Modifica i dati dell\'utente selezionato',
            'confirm' => 'Salva Modifiche',
            'cancel' => 'Annulla'
        ],
        'messages' => [
            'success' => 'Utente modificato con successo',
            'error' => 'Si è verificato un errore durante la modifica dell\'utente'
        ]
    ],

    'delete' => [
        'label' => 'Elimina',
        'icon' => 'heroicon-o-trash',
        'color' => 'danger',
        'tooltip' => 'Elimina l\'utente selezionato',
        'modal' => [
            'heading' => 'Elimina Utente',
            'description' => 'Sei sicuro di voler eliminare questo utente? Questa azione è irreversibile.',
            'confirm' => 'Elimina Utente',
            'cancel' => 'Annulla'
        ],
        'messages' => [
            'success' => 'Utente eliminato con successo',
            'error' => 'Si è verificato un errore durante l\'eliminazione dell\'utente'
        ]
    ],

    'view' => [
        'label' => 'Visualizza',
        'icon' => 'heroicon-o-eye',
        'color' => 'info',
        'tooltip' => 'Visualizza i dettagli dell\'utente',
        'modal' => [
            'heading' => 'Dettagli Utente',
            'description' => 'Visualizza le informazioni complete dell\'utente'
        ]
    ]
];
```

#### **Azioni Personalizzate**
```php
<?php

declare(strict_types=1);

/**
 * Azioni personalizzate per il modulo User.
 *
 * @return array<string, array<string, string>>
 */
return [
    'approve' => [
        'label' => 'Approva Utente',
        'icon' => 'heroicon-o-check-circle',
        'color' => 'success',
        'tooltip' => 'Approva l\'utente per l\'accesso al sistema',
        'modal' => [
            'heading' => 'Approva Utente',
            'description' => 'Stai per approvare questo utente. Confermi?',
            'confirm' => 'Approva',
            'cancel' => 'Annulla'
        ],
        'messages' => [
            'success' => 'Utente approvato con successo',
            'error' => 'Si è verificato un errore durante l\'approvazione'
        ]
    ],

    'suspend' => [
        'label' => 'Sospendi Utente',
        'icon' => 'heroicon-o-pause-circle',
        'color' => 'warning',
        'tooltip' => 'Sospendi temporaneamente l\'utente',
        'modal' => [
            'heading' => 'Sospendi Utente',
            'description' => 'Stai per sospendere questo utente. Inserisci il motivo:',
            'confirm' => 'Sospendi',
            'cancel' => 'Annulla'
        ],
        'fields' => [
            'reason' => [
                'label' => 'Motivo Sospensione',
                'placeholder' => 'Inserisci il motivo della sospensione',
                'help' => 'Questo motivo verrà comunicato all\'utente'
            ],
            'duration' => [
                'label' => 'Durata Sospensione',
                'placeholder' => 'Seleziona la durata',
                'help' => 'Periodo di sospensione',
                'options' => [
                    '1_day' => '1 giorno',
                    '1_week' => '1 settimana',
                    '1_month' => '1 mese',
                    'permanent' => 'Permanente'
                ]
            ]
        ],
        'messages' => [
            'success' => 'Utente sospeso con successo',
            'error' => 'Si è verificato un errore durante la sospensione'
        ]
    ],

    'export' => [
        'label' => 'Esporta Utenti',
        'icon' => 'heroicon-o-document-download',
        'color' => 'info',
        'tooltip' => 'Esporta la lista degli utenti in formato CSV',
        'modal' => [
            'heading' => 'Esporta Utenti',
            'description' => 'Seleziona le opzioni di esportazione:',
            'confirm' => 'Esporta',
            'cancel' => 'Annulla'
        ],
        'fields' => [
            'format' => [
                'label' => 'Formato Esportazione',
                'options' => [
                    'csv' => 'CSV',
                    'xlsx' => 'Excel',
                    'pdf' => 'PDF'
                ]
            ],
            'filters' => [
                'label' => 'Filtri Applicati',
                'help' => 'I filtri attualmente applicati verranno inclusi nell\'esportazione'
            ]
        ],
        'messages' => [
            'success' => 'Esportazione completata con successo',
            'error' => 'Si è verificato un errore durante l\'esportazione'
        ]
    ]
];
```

---

### **3. File Messaggi - messages.php**

#### **Messaggi Generali**
```php
<?php

declare(strict_types=1);

/**
 * Messaggi generali del modulo User.
 *
 * @return array<string, string|array<string, string>>
 */
return [
    'welcome' => 'Benvenuto nel sistema di gestione utenti',

    'errors' => [
        'general' => 'Si è verificato un errore. Riprova più tardi.',
        'not_found' => 'L\'utente richiesto non è stato trovato.',
        'unauthorized' => 'Non sei autorizzato ad accedere a questa risorsa.',
        'validation' => 'Si sono verificati errori di validazione.',
        'database' => 'Errore di connessione al database.',
        'permission' => 'Non hai i permessi necessari per eseguire questa azione.'
    ],

    'notifications' => [
        'success' => 'Operazione completata con successo',
        'info' => 'Informazione importante',
        'warning' => 'Attenzione',
        'error' => 'Errore'
    ],

    'confirmations' => [
        'delete' => 'Sei sicuro di voler eliminare questo elemento?',
        'cancel' => 'Sei sicuro di voler annullare? Le modifiche non salvate andranno perse.',
        'discard' => 'Le modifiche non salvate andranno perse. Continuare?',
        'logout' => 'Sei sicuro di voler uscire dal sistema?'
    ],

    'empty_states' => [
        'default' => 'Nessun elemento trovato',
        'users' => 'Nessun utente trovato',
        'search' => 'Nessun risultato trovato per la ricerca',
        'filtered' => 'Nessun elemento corrisponde ai filtri applicati',
        'no_permissions' => 'Non hai i permessi per visualizzare questi elementi'
    ],

    'counts' => [
        'users' => '{0} Nessun utente|{1} Un utente|[2,*] :count utenti',
        'active_users' => '{0} Nessun utente attivo|{1} Un utente attivo|[2,*] :count utenti attivi',
        'inactive_users' => '{0} Nessun utente inattivo|{1} Un utente inattivo|[2,*] :count utenti inattivi'
    ]
];
```

---

### **4. File Validazione - validation.php**

#### **Messaggi di Validazione**
```php
<?php

declare(strict_types=1);

/**
 * Messaggi di validazione per il modulo User.
 *
 * @return array<string, array<string, string>>
 */
return [
    'attributes' => [
        'name' => 'nome',
        'email' => 'email',
        'password' => 'password',
        'password_confirmation' => 'conferma password',
        'role' => 'ruolo',
        'status' => 'stato'
    ],

    'custom' => [
        'email' => [
            'unique' => 'Questa email è già registrata nel sistema.',
            'regex' => 'L\'email deve essere in un formato valido.'
        ],
        'password' => [
            'strong' => 'La password deve contenere almeno una lettera maiuscola, una minuscola, un numero e un carattere speciale.'
        ],
        'role' => [
            'valid_role' => 'Il ruolo selezionato non è valido per il tuo account.'
        ]
    ],

    'values' => [
        'accepted' => 'deve essere accettato',
        'accepted_if' => 'deve essere accettato quando :other è :value',
        'active_url' => 'non è un URL valido',
        'after' => 'deve essere una data successiva al :date',
        'after_or_equal' => 'deve essere una data successiva o uguale al :date',
        'alpha' => 'può contenere solo lettere',
        'alpha_dash' => 'può contenere solo lettere, numeri, trattini e underscore',
        'alpha_num' => 'può contenere solo lettere e numeri',
        'array' => 'deve essere un array',
        'before' => 'deve essere una data precedente al :date',
        'before_or_equal' => 'deve essere una data precedente o uguale al :date',
        'between' => [
            'numeric' => 'deve essere compreso tra :min e :max',
            'file' => 'deve essere compreso tra :min e :max kilobyte',
            'string' => 'deve essere compreso tra :min e :max caratteri',
            'array' => 'deve avere tra :min e :max elementi'
        ],
        'boolean' => 'deve essere vero o falso',
        'confirmed' => 'la conferma non corrisponde',
        'current_password' => 'la password non è corretta',
        'date' => 'non è una data valida',
        'date_equals' => 'deve essere una data uguale a :date',
        'date_format' => 'non corrisponde al formato :format',
        'declined' => 'deve essere rifiutato',
        'declined_if' => 'deve essere rifiutato quando :other è :value',
        'different' => ':attribute e :other devono essere diversi',
        'digits' => 'deve essere di :digits cifre',
        'digits_between' => 'deve essere tra :min e :max cifre',
        'dimensions' => 'le dimensioni dell\'immagine non sono valide',
        'distinct' => 'ha un valore duplicato',
        'doesnt_end_with' => 'non può terminare con uno dei seguenti: :values',
        'doesnt_start_with' => 'non può iniziare con uno dei seguenti: :values',
        'email' => 'deve essere un indirizzo email valido',
        'ends_with' => 'deve terminare con uno dei seguenti: :values',
        'enum' => 'il valore selezionato non è valido',
        'exists' => 'il valore selezionato non è valido',
        'extensions' => 'deve avere una delle seguenti estensioni: :values',
        'file' => 'deve essere un file',
        'filled' => 'deve avere un valore',
        'gt' => [
            'numeric' => 'deve essere maggiore di :value',
            'file' => 'deve essere maggiore di :value kilobyte',
            'string' => 'deve essere maggiore di :value caratteri',
            'array' => 'deve avere più di :value elementi'
        ],
        'gte' => [
            'numeric' => 'deve essere maggiore o uguale a :value',
            'file' => 'deve essere maggiore o uguale a :value kilobyte',
            'string' => 'deve essere maggiore o uguale a :value caratteri',
            'array' => 'deve avere :value o più elementi'
        ],
        'image' => 'deve essere un\'immagine',
        'in' => 'il valore selezionato non è valido',
        'in_array' => 'non esiste in :other',
        'integer' => 'deve essere un numero intero',
        'ip' => 'deve essere un indirizzo IP valido',
        'ipv4' => 'deve essere un indirizzo IPv4 valido',
        'ipv6' => 'deve essere un indirizzo IPv6 valido',
        'json' => 'deve essere una stringa JSON valida',
        'lowercase' => 'deve essere minuscolo',
        'lt' => [
            'numeric' => 'deve essere minore di :value',
            'file' => 'deve essere minore di :value kilobyte',
            'string' => 'deve essere minore di :value caratteri',
            'array' => 'deve avere meno di :value elementi'
        ],
        'lte' => [
            'numeric' => 'deve essere minore o uguale a :value',
            'file' => 'deve essere minore o uguale a :value kilobyte',
            'string' => 'deve essere minore o uguale a :value caratteri',
            'array' => 'non deve avere più di :value elementi'
        ],
        'mac_address' => 'deve essere un indirizzo MAC valido',
        'max' => [
            'numeric' => 'non può essere maggiore di :max',
            'file' => 'non può essere maggiore di :max kilobyte',
            'string' => 'non può essere maggiore di :max caratteri',
            'array' => 'non può avere più di :max elementi'
        ],
        'max_digits' => 'non può avere più di :max cifre',
        'mimes' => 'deve essere un file di tipo: :values',
        'mimetypes' => 'deve essere un file di tipo: :values',
        'min' => [
            'numeric' => 'deve essere almeno :min',
            'file' => 'deve essere almeno :min kilobyte',
            'string' => 'deve essere almeno :min caratteri',
            'array' => 'deve avere almeno :min elementi'
        ],
        'min_digits' => 'deve avere almeno :min cifre',
        'missing' => 'deve essere mancante',
        'missing_if' => 'deve essere mancante quando :other è :value',
        'missing_unless' => 'deve essere mancante a meno che :other non sia :value',
        'missing_with' => 'deve essere mancante quando :values è presente',
        'missing_with_all' => 'deve essere mancante quando :values sono presenti',
        'multiple_of' => 'deve essere un multiplo di :value',
        'not_in' => 'il valore selezionato non è valido',
        'not_regex' => 'il formato non è valido',
        'numeric' => 'deve essere un numero',
        'password' => [
            'letters' => 'deve contenere almeno una lettera',
            'mixed' => 'deve contenere almeno una lettera maiuscola e una minuscola',
            'numbers' => 'deve contenere almeno un numero',
            'symbols' => 'deve contenere almeno un simbolo',
            'uncompromised' => 'il valore :attribute è apparso in una perdita di dati. Cambia :attribute.'
        ],
        'present' => 'deve essere presente',
        'present_if' => 'deve essere presente quando :other è :value',
        'present_unless' => 'deve essere presente a meno che :other non sia :value',
        'present_with' => 'deve essere presente quando :values è presente',
        'present_with_all' => 'deve essere presente quando :values sono presenti',
        'prohibited' => 'è proibito',
        'prohibited_if' => 'è proibito quando :other è :value',
        'prohibited_unless' => 'è proibito a meno che :other non sia in :values',
        'prohibits' => 'proibisce :other di essere presente',
        'regex' => 'il formato non è valido',
        'required' => 'è obbligatorio',
        'required_array_keys' => 'deve contenere voci per: :values',
        'required_if' => 'è obbligatorio quando :other è :value',
        'required_if_accepted' => 'è obbligatorio quando :other è accettato',
        'required_unless' => 'è obbligatorio a meno che :other non sia in :values',
        'required_with' => 'è obbligatorio quando :values è presente',
        'required_with_all' => 'è obbligatorio quando :values sono presenti',
        'required_without' => 'è obbligatorio quando :values non è presente',
        'required_without_all' => 'è obbligatorio quando nessuno di :values è presente',
        'same' => ':attribute e :other devono corrispondere',
        'size' => [
            'numeric' => 'deve essere :size',
            'file' => 'deve essere :size kilobyte',
            'string' => 'deve essere :size caratteri',
            'array' => 'deve contenere :size elementi'
        ],
        'starts_with' => 'deve iniziare con uno dei seguenti: :values',
        'string' => 'deve essere una stringa',
        'timezone' => 'deve essere un fuso orario valido',
        'unique' => 'è già stato preso',
        'uploaded' => 'il caricamento è fallito',
        'uppercase' => 'deve essere maiuscolo',
        'url' => 'il formato non è valido',
        'ulid' => 'deve essere un ULID valido',
        'uuid' => 'deve essere un UUID valido'
    ]
];
```

---

## 🎨 **Integrazione Filament**

### **1. Resource Base**

#### **UserResource.php**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Modules\Xot\Filament\Resources\XotBaseResource;

class UserResource extends XotBaseResource
{
    protected static ?string $model = \Modules\User\Models\User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Gestione Utenti';

    protected static ?int $navigationSort = 1;

    /**
     * @return array<int, \Filament\Forms\Components\Component>
     */
    public function getFormSchema(): array
    {
        return [
            Forms\Components\Section::make()
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('email')
                        ->email()
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),

                    Forms\Components\Select::make('role')
                        ->options([
                            'admin' => __('fields.role.options.admin'),
                            'manager' => __('fields.role.options.manager'),
                            'user' => __('fields.role.options.user'),
                            'guest' => __('fields.role.options.guest')
                        ])
                        ->required(),

                    Forms\Components\TextInput::make('password')
                        ->password()
                        ->required(fn (string $context): bool => $context === 'create')
                        ->minLength(8)
                        ->confirmed(),

                    Forms\Components\TextInput::make('password_confirmation')
                        ->password()
                        ->required(fn (string $context): bool => $context === 'create')
                ])
        ];
    }

    /**
     * @return array<int, \Filament\Tables\Columns\Column>
     */
    public static function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('email')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('role')
                ->formatStateUsing(fn (string $state): string => __("fields.role.options.{$state}"))
                ->sortable(),

            Tables\Columns\IconColumn::make('email_verified_at')
                ->boolean()
                ->sortable(),

            Tables\Columns\TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, \Filament\Tables\Actions\Action>
     */
    public static function getTableActions(): array
    {
        return [
            Tables\Actions\ViewAction::make(),
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ];
    }

    /**
     * @return array<string, \Filament\Tables\Actions\BulkAction>
     */
    public static function getTableBulkActions(): array
    {
        return [
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
            ]),
        ];
    }
}
```

### **2. Actions Personalizzate**

#### **ApproveUserAction.php**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Filament\Actions;

use Filament\Actions\Action;
use Filament\Support\Colors\Color;

class ApproveUserAction extends Action
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('actions.approve.label'))
            ->icon(__('actions.approve.icon'))
            ->color(Color::from(__('actions.approve.color')))
            ->requiresConfirmation()
            ->modalHeading(__('actions.approve.modal.heading'))
            ->modalDescription(__('actions.approve.modal.description'))
            ->modalSubmitActionLabel(__('actions.approve.modal.confirm'))
            ->modalCancelActionLabel(__('actions.approve.modal.cancel'))
            ->action(function ($record): void {
                $record->update(['status' => 'approved']);

                // Notifica successo
                $this->successNotificationTitle(__('actions.approve.messages.success'));
            });
    }
}
```

---

## 🔧 **Utilizzo nei Controller**

### **1. Controller Base**

#### **UserController.php**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Modules\User\Models\User;
use Modules\User\Services\UserService;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $users = $this->userService->getPaginatedUsers($request);

        return response()->json([
            'success' => true,
            'data' => $users,
            'message' => __('messages.success.retrieved', ['resource' => __('messages.counts.users', ['count' => $users->count()])])
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,manager,user,guest'
        ]);

        $user = $this->userService->createUser($validated);

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => __('messages.success.created', ['resource' => __('fields.name.label')])
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => __('messages.success.retrieved', ['resource' => __('fields.name.label')])
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'role' => 'sometimes|in:admin,manager,user,guest'
        ]);

        $user = $this->userService->updateUser($user, $validated);

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => __('messages.success.updated', ['resource' => __('fields.name.label')])
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): JsonResponse
    {
        $this->userService->deleteUser($user);

        return response()->json([
            'success' => true,
            'message' => __('messages.success.deleted', ['resource' => __('fields.name.label')])
        ]);
    }
}
```

---

## 🧪 **Testing**

### **1. Test Unitari**

#### **UserTranslationTest.php**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserTranslationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_loads_user_field_translations(): void
    {
        $this->app->setLocale('it');

        $this->assertEquals('Nome', __('fields.name.label'));
        $this->assertEquals('Inserisci il nome completo', __('fields.name.placeholder'));
        $this->assertEquals('Il nome verrà utilizzato per identificare l\'utente nel sistema', __('fields.name.help'));
    }

    /** @test */
    public function it_loads_user_action_translations(): void
    {
        $this->app->setLocale('it');

        $this->assertEquals('Nuovo Utente', __('actions.create.label'));
        $this->assertEquals('Crea Nuovo Utente', __('actions.create.modal.heading'));
        $this->assertEquals('Utente creato con successo', __('actions.create.messages.success'));
    }

    /** @test */
    public function it_loads_user_validation_translations(): void
    {
        $this->app->setLocale('it');

        $this->assertEquals('Il nome è obbligatorio', __('validation.custom.name.required'));
        $this->assertEquals('L\'email deve essere valida', __('validation.custom.email.email'));
    }

    /** @test */
    public function it_handles_pluralization_correctly(): void
    {
        $this->app->setLocale('it');

        $this->assertEquals('Nessun utente', trans_choice('messages.counts.users', 0));
        $this->assertEquals('Un utente', trans_choice('messages.counts.users', 1));
        $this->assertEquals('5 utenti', trans_choice('messages.counts.users', 5, ['count' => 5]));
    }
}
```

### **2. Test Feature**

#### **UserResourceTest.php**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Tests\Feature;

use Tests\TestCase;
use Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserResourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    /** @test */
    public function it_displays_user_list_with_correct_translations(): void
    {
        $response = $this->get('/admin/users');

        $response->assertStatus(200);
        $response->assertSee(__('actions.create.label'));
        $response->assertSee(__('fields.name.label'));
        $response->assertSee(__('fields.email.label'));
    }

    /** @test */
    public function it_creates_user_with_correct_validation_messages(): void
    {
        $response = $this->post('/admin/users', []);

        $response->assertSessionHasErrors([
            'name' => __('validation.custom.name.required'),
            'email' => __('validation.custom.email.required'),
            'password' => __('validation.custom.password.required')
        ]);
    }
}
```

---

## 🔗 **Riferimenti e Collegamenti**

### **1. Documentazione**
- [README.md](../../README.md) - Documentazione principale
- [BEST_PRACTICES.md](best_practices.md) - Best practices
- [API_REFERENCE.md](api_reference.md) - Riferimento API
- [TROUBLESHOOTING.md](raccolta-diagnostica.md#troubleshooting-4fdfa57f3f) - Troubleshooting
- [README.md](../../README.md) - Documentazione principale
- [BEST_PRACTICES.md](BEST_PRACTICES.md) - Best practices
- [API_REFERENCE.md](API_REFERENCE.md) - Riferimento API
- [TROUBLESHOOTING.md](raccolta-diagnostica.md#troubleshooting-4fdfa57f3f) - Troubleshooting

### **2. Configurazione**
- [config/lang.php](../../../config/lang.php) - Configurazione centralizzata

---

**Ultimo aggiornamento**: Gennaio 2025
**Versione**: 2.0.0
**Autore**: Team Laraxot
**Mantenuto da**: Community Laraxot
**Mantenuto da**: Community Laraxot
**Mantenuto da**: Community Laraxot
**Mantenuto da**: Community Laraxot
**Mantenuto da**: Community Laraxot


<a id="file-naming-rules-775b95674a"></a>

## Regole di Naming per File

Fonte `file-naming-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Regole di Naming per File"
module: "Lang"
type: rule
tags: [migration, filament]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament"
related:
  - "./italian-text-refined-audit-report.md"
status: superseded
superseded_by: file-naming.md
~~~

</details>

# Regole di Naming per File

## 🎯 Regola Fondamentale: NO Duplicati Case-Insensitive

### Problema

Su filesystem case-insensitive (Windows, macOS default), file con nomi che differiscono solo per maiuscole/minuscole causano conflitti:

```
❌ ERRATO - Duplicati case-insensitive:
- readme.md e README.md
- Activity.php e activity.php
- ListRecords.md e listrecords.md
```

### Soluzione

**Mantenere SOLO la versione con naming corretto secondo le convenzioni:**

## 📋 Convenzioni di Naming

### File PHP

```
✅ CORRETTO:
- Models: PascalCase → Activity.php, User.php
- Controllers: PascalCase → ActivityController.php
- Tests: PascalCase → ActivityTest.php, ActivityTest.pest.php
- Factories: PascalCase → ActivityFactory.php
- Migrations: snake_case → 2024_01_01_000000_create_activities_table.php
```

### File Markdown

```
✅ CORRETTO:
- README.md (maiuscolo - convenzione universale)
- ROADMAP.md (maiuscolo - convenzione universale)
- changelog.md (maiuscolo - convenzione universale)
- LICENSE.md (maiuscolo - convenzione universale)
- CONTRIBUTING.md (maiuscolo - convenzione universale)
- SECURITY.md (maiuscolo - convenzione universale)

- Tutti gli altri: kebab-case minuscolo
  → file-naming-rules.md
  → phpstan-fixes.md
  → api-integration.md
```

### File Blade

```
✅ CORRETTO:
- Views: kebab-case minuscolo
  → content-start.blade.php
  → wide-image.blade.php
  → footer.blade.php
```

### File Config

```
✅ CORRETTO:
- Config: kebab-case minuscolo
  → database.php
  → filesystems.php
  → app-config.php
```

## 🔧 Come Identificare Duplicati

```bash
# Script per trovare duplicati case-insensitive
find Modules -type f \( -name "*.php" -o -name "*.md" \) -exec bash -c '
    dir=$(dirname "{}")
    base=$(basename "{}")
    find "$dir" -maxdepth 1 -iname "$base" ! -name "$base" 2>/dev/null
' \; | grep -v "^$"
```

## 🗑️ Quale File Eliminare

### Regola Generale

**Elimina il file che NON rispetta le convenzioni:**

1. **README.md vs readme.md** → Elimina `readme.md`
2. **Activity.php vs activity.php** → Elimina `activity.php`
3. **ListRecords.md vs listrecords.md** → Elimina `listrecords.md`
4. **ROADMAP.md vs roadmap.md** → Elimina `roadmap.md` (tranne se contiene info diverse)

### Eccezioni

Se entrambi i file contengono contenuto diverso:
1. Unisci il contenuto nel file con naming corretto
2. Elimina il duplicato
3. Committa con messaggio chiaro

## ✅ Checklist Pre-Commit

- [ ] Nessun file con nome duplicato case-insensitive
- [ ] File PHP in PascalCase (tranne migrations)
- [ ] File .md documentazione in kebab-case minuscolo
- [ ] File .md standard (README, LICENSE, etc.) in MAIUSCOLO
- [ ] File blade in kebab-case minuscolo
- [ ] Nessun carattere speciale nei nomi file (solo a-z, 0-9, -, _)

## 🚀 Script di Pulizia

```bash
# Rimuovi duplicati automaticamente (ATTENZIONE: verifica prima!)
./bashscripts/cleanup-duplicate-files.sh --dry-run
```

## 📚 Riferimenti

- PSR-4: Autoloading Standard
- Laravel Naming Conventions
- Filament Best Practices
- Git Case Sensitivity Issues


<a id="file-naming-34b7a23add"></a>

## Regole di Naming per File

Fonte `file-naming.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Regole di Naming per File"
module: "Lang"
type: concept
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Regole di Naming per File

## 🎯 Regola Fondamentale: NO Duplicati Case-Insensitive

### Problema

Su filesystem case-insensitive (Windows, macOS default), file con nomi che differiscono solo per maiuscole/minuscole causano conflitti:

```
❌ ERRATO - Duplicati case-insensitive:
- readme.md e README.md
- Activity.php e activity.php
- ListRecords.md e listrecords.md
```

### Soluzione

**Mantenere SOLO la versione con naming corretto secondo le convenzioni:**

## 📋 Convenzioni di Naming

### File PHP

```
✅ CORRETTO:
- Models: PascalCase → Activity.php, User.php
- Controllers: PascalCase → ActivityController.php
- Tests: PascalCase → ActivityTest.php, ActivityTest.pest.php
- Factories: PascalCase → ActivityFactory.php
- Migrations: snake_case → 2024_01_01_000000_create_activities_table.php
```

### File Markdown

```
✅ CORRETTO:
- README.md (maiuscolo - convenzione universale)
- ROADMAP.md (maiuscolo - convenzione universale)
- changelog.md (maiuscolo - convenzione universale)
- LICENSE.md (maiuscolo - convenzione universale)
- CONTRIBUTING.md (maiuscolo - convenzione universale)
- SECURITY.md (maiuscolo - convenzione universale)

- Tutti gli altri: kebab-case minuscolo
  → file-naming-rules.md
  → phpstan-fixes.md
  → api-integration.md
```

### File Blade

```
✅ CORRETTO:
- Views: kebab-case minuscolo
  → content-start.blade.php
  → wide-image.blade.php
  → footer.blade.php
```

### File Config

```
✅ CORRETTO:
- Config: kebab-case minuscolo
  → database.php
  → filesystems.php
  → app-config.php
```

## 🔧 Come Identificare Duplicati

```bash
# Script per trovare duplicati case-insensitive
find Modules -type f \( -name "*.php" -o -name "*.md" \) -exec bash -c '
    dir=$(dirname "{}")
    base=$(basename "{}")
    find "$dir" -maxdepth 1 -iname "$base" ! -name "$base" 2>/dev/null
' \; | grep -v "^$"
```

## 🗑️ Quale File Eliminare

### Regola Generale

**Elimina il file che NON rispetta le convenzioni:**

1. **README.md vs readme.md** → Elimina `readme.md`
2. **Activity.php vs activity.php** → Elimina `activity.php`
3. **ListRecords.md vs listrecords.md** → Elimina `listrecords.md`
4. **ROADMAP.md vs roadmap.md** → Elimina `roadmap.md` (tranne se contiene info diverse)

### Eccezioni

Se entrambi i file contengono contenuto diverso:
1. Unisci il contenuto nel file con naming corretto
2. Elimina il duplicato
3. Committa con messaggio chiaro

## ✅ Checklist Pre-Commit

- [ ] Nessun file con nome duplicato case-insensitive
- [ ] File PHP in PascalCase (tranne migrations)
- [ ] File .md documentazione in kebab-case minuscolo
- [ ] File .md standard (README, LICENSE, etc.) in MAIUSCOLO
- [ ] File blade in kebab-case minuscolo
- [ ] Nessun carattere speciale nei nomi file (solo a-z, 0-9, -, _)

## 🚀 Script di Pulizia

```bash
# Rimuovi duplicati automaticamente (ATTENZIONE: verifica prima!)
./bashscripts/cleanup-duplicate-files.sh --dry-run
```

## 📚 Riferimenti

- PSR-4: Autoloading Standard
- Laravel Naming Conventions
- Filament Best Practices
- Git Case Sensitivity Issues


<a id="filosofia-modulo-lang-fe9b8bb27b"></a>

## Analisi Approfondita del Modulo Lang

Fonte `filosofia-modulo-lang.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Analisi Approfondita del Modulo Lang"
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

# Analisi Approfondita del Modulo Lang

> **Generato**: 2025-12-24
> **Generato**: 2025-12-24
> **Generato**: [DATE]
> **Generato**: [DATE]
> **Generato**: [DATE]
> **Generato**: [DATE]
> **Generato**: 2025-12-24
> **Generato**: 2025-12-24
> **Scopo**: Documentare la filosofia, logica e architettura del modulo Lang

---

## ANALISI MODULO LANG: SISTEMA DI TRADUZIONI AUTOMATIZZATO

### 1. LOGICA CORE - Auto-Discovery Traduzioni

Il sistema Lang implementa un **auto-discovery bidirezionale** delle traduzioni:

**Pattern:** Quando un componente Filament (Form, Table, Action) è renderizzato, `AutoLabelAction` intercetta automaticamente:
- Estrae il backtrace per identificare la classe che ha creato il componente
- Determina il translation key formato come: `ModuleNamespace::file.type.fieldname.label` (es: `cms::pages.fields.title.label`)
- Se il key non esiste nel file di traduzione, lo **salva automaticamente** via `SaveTransAction`
- Applica la traduzione al componente oppure fallback al key stesso (per debugging)

**Code flow:**
```
LangServiceProvider.boot()
  → Field::configureUsing() intercetta tutti i Field
  → AutoLabelAction.execute()
    → GetTransKeyAction (backtrace analysis)
    → trans() lookup oppure SaveTransAction
```

---

### 2. FILOSOFIA I18N - Struttura Gerarchica

**Naming Convention Rigoroso:**
```
Modules/ModuleName/lang/{locale}/
├── fields.php          # Campi form (trad. field.fieldname.label)
├── actions.php         # Bottoni/azioni (trad. actions.name.label)
├── validation.php      # Messaggi validazione
├── messages.php        # Messaggi generici
└── sections.php        # Sezioni/wizard steps
```

**Key Pattern:** `namespace::type.parent.name.attribute`
- `cms::fields.title.label` → Campo "title" nella sezione Fields
- `cms::actions.create.label` → Azione "create" con label
- `cms::sections.content.heading` → Sezione "content" con heading

---

### 3. BUSINESS LOGIC - LangBase Classes

Moduli multilingua (Cms, Notify, Lang stesso) usano **LangBase** instead of **XotBase**:

**LangBaseResource** (extends `XotBaseResource` + Spatie Translatable)
- Aggiunge trait `Translatable` che integra `spatie/laravel-translatable`
- Supporta multiple locales: `['it', 'en']` (configurabile)
- Record model deve implementare `HasTranslations` (Spatie)

**LangBaseListRecords** (extends `XotBaseListRecords`)
- Aggiunge `LocaleSwitcher` action negli header
- Permette switching lingua durante navigation
- Mantiene compatibilità con parent actions

**LangBaseCreateRecord/EditRecord**
- Stesso pattern con locale switcher
- Supporta form fields multilingue con Spatie

**HasStrictTranslations Trait**
- Type-safe wrapper su Spatie `HasTranslations`
- Strict return types: `string|array|int|null`
- Conversione automatica di bool/float

---

### 4. RELIGIONE - Dogmi Architetturali

1. **MAI hardcode labels**: `AutoLabelAction` deve trovare il file `lang/locale/file.php`
2. **Nomenclatura rigorosa**: `fields`, `actions`, `sections` obbligatori
3. **Translation Memory**: `Translation` model traccia all keys usate (DB)
4. **Fallback Chain**: `it → en → de` (configurabile in `lang.php`)
5. **Config-driven**: Tutto in `Modules/Lang/config/lang.php` (cache, validation, auto-translate)

---

### 5. SCOPO - Sistema Completo

**Tre livelli di traduzione:**
1. **File-based** (`lang/it/fields.php`) - Core tradizioni, versionate
2. **DB-backed** (`Translation` model) - Runtime tracking, admin UI management
3. **Auto-discovery** (`SaveTransAction`) - Cattura keys mancanti, auto-crea entries

**Spatie Translatable Integration:**
```php
// Modelli multilingua salvano traduzioni come JSON
$post = Post::factory()->create([
    'title' => ['it' => 'Titolo', 'en' => 'Title'],  // JSON
    'content' => ['it' => '...', 'en' => '...']
]);

// Get automatico della locale corrente
$post->getTranslation('title', 'it')  // 'Titolo'
```

---

### 6. ZEN - Essenza Arquitectturale

**Filosofia:** "Translation follows component creation, not component follows translation"

- Quando sviluppatore crea `TextInput::make('title')` in Cms PageResource, Lang automaticamente:
  1. Intercetta via `AutoLabelAction`
  2. Legge file `cms::fields.title.label`
  3. Se missing, lo salva in `Translation` table + file
  4. Applica label al component

- Zero boilerplate: niente `->label(__('cms::...'))`, solo il component itself

- **MultiLanguage Transparency**: Moduli multilingua (Cms, Notify) estendono `LangBaseResource` che include locale switcher + Spatie integration automatica

---

## SUMMARY IN NUMERI

| Aspetto | Dato |
|---------|------|
| Moduli che usano LangBase | 3 (Cms, Notify, Lang) |
| File di traduzione per locale | 8+ file obbligatori/opzionali |
| Locales supportate | 3+ (IT, EN, DE configurabili) |
| Translation source | 2 (File + Database) |
| Auto-discovery triggers | 4 (Field, Column, Action, Step) |
| Cache TTL default | 3600s (1 ora) |

---

## DIFFERENZA CRITICA: LangBase vs XotBase

**Quando usare LangBase:**
- Modulo ha contenuti multilingua (Cms, Blog, News)
- Models implementano `Spatie\Translatable\HasTranslations`
- Form fields salvano JSON multilingua

**Quando usare XotBase:**
- Modulo NON ha contenuti multilingua (User, modulo operativo, UI)
- Standard Laravel/Filament workflow
- Traduzioni solo per UI, non per contenuti

---

**CONCLUSIONE**: Il modulo Lang è il **cuore invisibile** del sistema multilingua, fornendo auto-discovery, Spatie integration e LangBase classes per moduli multilingua.
**CONCLUSIONE**: Il modulo Lang è il **cuore invisibile** del sistema multilingua, fornendo auto-discovery, Spatie integration e LangBase classes per moduli multilingua.
**CONCLUSIONE**: Il modulo Lang è il **cuore invisibile** del sistema multilingua, fornendo auto-discovery, Spatie integration e LangBase classes per moduli multilingua.
**CONCLUSIONE**: Il modulo Lang è il **cuore invisibile** del sistema multilingua, fornendo auto-discovery, Spatie integration e LangBase classes per moduli multilingua.
**CONCLUSIONE**: Il modulo Lang è il **cuore invisibile** del sistema multilingua, fornendo auto-discovery, Spatie integration e LangBase classes per moduli multilingua.


<a id="lang-service-helper-text-fix-c3f8a006de"></a>

## Lang Service Helper Text Fix

Fonte `fixes/lang-service-helper-text-fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Lang Service Helper Text Fix"
module: "Lang"
type: concept
tags: [lang, service, helper, text]
created: 2026-07-14
updated: 2026-07-14
qmd: "lang service helper text fix"
related:
  - "./italian-text-refined-audit-report.md"
  - "../italian-text-refined-audit-report.md"
status: draft
~~~

</details>




<a id="fixes-syntaxs-57a1202546"></a>

## Correzioni Errori Sintassi File Traduzione - Gennaio 2025

Fonte `fixes-syntaxs.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Correzioni Errori Sintassi File Traduzione - Gennaio 2025"
module: "Lang"
type: concept
tags: [filament4, migration]
created: 2026-07-14
updated: 2026-07-14
qmd: "filament4 migration"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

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
- `id`, `type`, `group_by`, `sort_by`, `width`, `height`
- `font_family`, `font_style`, `font_size`, `show_box`
- `list_color`, `transparency`

### 2. Chart/lang/it/mixed_chart.php
**Problemi risolti**:
- ✅ **CRITICO**: Corretto posizionamento `declare(strict_types=1);`
- ✅ Rimosso `declare` dopo `return`
- ✅ Aggiunta struttura completa con campi appropriati
- ✅ Migliorate traduzioni per contesto grafici misti

### 3. FormBuilder/lang/it/collection_lang.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'itemIsDefault'` → `'label' => 'Elemento Predefinito'`)
- ✅ Aggiunta struttura espansa per tutti i campi
- ✅ Impostato `helper_text` a stringa vuota quando appropriato
- ✅ Migliorate traduzioni per contesto collezioni

### 4. FormBuilder/lang/it/field.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per campi form
- ✅ Migliorate traduzioni per contesto FormBuilder
- ✅ Aggiunte traduzioni per validazione e tipi campo

### 5. FormBuilder/lang/it/field_option.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per opzioni campi
- ✅ Migliorate traduzioni per contesto opzioni
- ✅ Aggiunte traduzioni per ordinamento e predefiniti

### 6. Lang/lang/it/translation_file.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'create'` → `'label' => 'Crea'`)
- ✅ Aggiunta struttura espansa per azioni e campi
- ✅ Migliorate traduzioni per contesto gestione traduzioni
- ✅ Aggiunte traduzioni per filtri e azioni tabella

### 7. Notify/lang/it/send_whats_app.php
**Problemi risolti**:
- ✅ Aggiunta struttura completa per WhatsApp
- ✅ Migliorate traduzioni per contesto notifiche
- ✅ Aggiunte traduzioni per template e messaggi
- ✅ Aggiunta icona appropriata per WhatsApp

### 8. UI/lang/it/s3_test.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per test S3
- ✅ Migliorate traduzioni per contesto AWS/S3
- ✅ Aggiunte traduzioni per tutti i test disponibili

## Pattern di Correzione Implementati

### 1. Struttura File Standard
```php
<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Traduzione Appropriata',
        'group' => 'Modulo',
        'icon' => 'heroicon-o-icon',
        'sort' => 50,
    ],
    'fields' => [
        'field_name' => [
            'label' => 'Etichetta Tradotta',
            'placeholder' => 'Placeholder appropriato',
            'help' => 'Testo di aiuto specifico',
            'helper_text' => '', // Vuoto quando appropriato
        ],
    ],
];
```

### 2. Regole Applicate
- ✅ **SEMPRE** `declare(strict_types=1);` prima di `return`
- ✅ **SEMPRE** struttura espansa per campi
- ✅ **SEMPRE** traduzioni semantiche appropriate
- ✅ **SEMPRE** `helper_text` vuoto quando ridondante
- ✅ **SEMPRE** indentazione coerente

### 3. Contesti Specifici
- **Chart**: Contesto grafici e visualizzazioni
- **FormBuilder**: Contesto form e campi
- **Lang**: Contesto gestione traduzioni
- **Notify**: Contesto notifiche e messaggi
- **UI**: Contesto test e debug

## Validazione Post-Correzione

### Controlli Eseguiti
1. ✅ Sintassi PHP valida per tutti i file
2. ✅ `declare(strict_types=1);` posizionato correttamente
3. ✅ Nessuna traduzione non tradotta rimasta
4. ✅ Struttura espansa completa
5. ✅ Indentazione coerente

### Comandi di Verifica
```bash
# Verifica sintassi PHP
php -l laravel/Modules/Chart/lang/it/chart.php
php -l laravel/Modules/Chart/lang/it/mixed_chart.php
# ... per tutti i file corretti

# Verifica assenza array()
grep -r "array(" laravel/Modules/*/lang/ --include="*.php"
```

## Prevenzione Futura

### Regole da Seguire
1. **MAI** posizionare `declare(strict_types=1);` dopo `return`
2. **MAI** usare chiavi non tradotte come valori
3. **SEMPRE** struttura espansa per campi
4. **SEMPRE** `helper_text` vuoto quando ridondante
5. **SEMPRE** indentazione coerente

### Script di Controllo Automatico
```bash
#!/bin/bash
# Controllo posizione declare
find Modules/*/lang/ -name "*.php" -exec grep -L "declare(strict_types=1);" {} \;

# Controllo traduzioni non tradotte
grep -r "'label' => '[a-z_]\+'" Modules/*/lang/it/ --include="*.php"
```

## Collegamenti Documentazione

- [Errori comuni traduzione](raccolta-diagnostica.md#errori-comuni-traduzione-ec1d317150)
- [Regole sintassi array breve](/.cursor/rules/translation_files_array_syntax.mdc)
- [Best practices traduzioni](./translation_rules.md)


<a id="fixesi-sintassi-877f1d7b28"></a>

## Correzioni Errori Sintassi File Traduzione - Gennaio 2025

Fonte `fixesi-sintassi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Correzioni Errori Sintassi File Traduzione - Gennaio 2025"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
status: superseded
superseded_by: fixes-syntaxs.md
~~~

</details>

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
- `id`, `type`, `group_by`, `sort_by`, `width`, `height`
- `font_family`, `font_style`, `font_size`, `show_box`
- `list_color`, `transparency`

### 2. Chart/lang/it/mixed_chart.php
**Problemi risolti**:
- ✅ **CRITICO**: Corretto posizionamento `declare(strict_types=1);`
- ✅ Rimosso `declare` dopo `return`
- ✅ Aggiunta struttura completa con campi appropriati
- ✅ Migliorate traduzioni per contesto grafici misti

### 3. FormBuilder/lang/it/collection_lang.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'itemIsDefault'` → `'label' => 'Elemento Predefinito'`)
- ✅ Aggiunta struttura espansa per tutti i campi
- ✅ Impostato `helper_text` a stringa vuota quando appropriato
- ✅ Migliorate traduzioni per contesto collezioni

### 4. FormBuilder/lang/it/field.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per campi form
- ✅ Migliorate traduzioni per contesto FormBuilder
- ✅ Aggiunte traduzioni per validazione e tipi campo

### 5. FormBuilder/lang/it/field_option.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per opzioni campi
- ✅ Migliorate traduzioni per contesto opzioni
- ✅ Aggiunte traduzioni per ordinamento e predefiniti

### 6. Lang/lang/it/translation_file.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte (`'label' => 'create'` → `'label' => 'Crea'`)
- ✅ Aggiunta struttura espansa per azioni e campi
- ✅ Migliorate traduzioni per contesto gestione traduzioni
- ✅ Aggiunte traduzioni per filtri e azioni tabella

### 7. Notify/lang/it/send_whats_app.php
**Problemi risolti**:
- ✅ Aggiunta struttura completa per WhatsApp
- ✅ Migliorate traduzioni per contesto notifiche
- ✅ Aggiunte traduzioni per template e messaggi
- ✅ Aggiunta icona appropriata per WhatsApp

### 8. UI/lang/it/s3_test.php
**Problemi risolti**:
- ✅ Rimosse traduzioni non tradotte
- ✅ Aggiunta struttura completa per test S3
- ✅ Migliorate traduzioni per contesto AWS/S3
- ✅ Aggiunte traduzioni per tutti i test disponibili

## Pattern di Correzione Implementati

### 1. Struttura File Standard
```php
<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Traduzione Appropriata',
        'group' => 'Modulo',
        'icon' => 'heroicon-o-icon',
        'sort' => 50,
    ],
    'fields' => [
        'field_name' => [
            'label' => 'Etichetta Tradotta',
            'placeholder' => 'Placeholder appropriato',
            'help' => 'Testo di aiuto specifico',
            'helper_text' => '', // Vuoto quando appropriato
        ],
    ],
];
```

### 2. Regole Applicate
- ✅ **SEMPRE** `declare(strict_types=1);` prima di `return`
- ✅ **SEMPRE** struttura espansa per campi
- ✅ **SEMPRE** traduzioni semantiche appropriate
- ✅ **SEMPRE** `helper_text` vuoto quando ridondante
- ✅ **SEMPRE** indentazione coerente

### 3. Contesti Specifici
- **Chart**: Contesto grafici e visualizzazioni
- **FormBuilder**: Contesto form e campi
- **Lang**: Contesto gestione traduzioni
- **Notify**: Contesto notifiche e messaggi
- **UI**: Contesto test e debug

## Validazione Post-Correzione

### Controlli Eseguiti
1. ✅ Sintassi PHP valida per tutti i file
2. ✅ `declare(strict_types=1);` posizionato correttamente
3. ✅ Nessuna traduzione non tradotta rimasta
4. ✅ Struttura espansa completa
5. ✅ Indentazione coerente

### Comandi di Verifica
```bash
# Verifica sintassi PHP
php -l laravel/Modules/Chart/lang/it/chart.php
php -l laravel/Modules/Chart/lang/it/mixed_chart.php
# ... per tutti i file corretti

# Verifica assenza array()
grep -r "array(" laravel/Modules/*/lang/ --include="*.php"
```

## Prevenzione Futura

### Regole da Seguire
1. **MAI** posizionare `declare(strict_types=1);` dopo `return`
2. **MAI** usare chiavi non tradotte come valori
3. **SEMPRE** struttura espansa per campi
4. **SEMPRE** `helper_text` vuoto quando ridondante
5. **SEMPRE** indentazione coerente

### Script di Controllo Automatico
```bash
#!/bin/bash
# Controllo posizione declare
find Modules/*/lang/ -name "*.php" -exec grep -L "declare(strict_types=1);" {} \;

# Controllo traduzioni non tradotte
grep -r "'label' => '[a-z_]\+'" Modules/*/lang/it/ --include="*.php"
```

## Collegamenti Documentazione

- [Errori comuni traduzione](raccolta-diagnostica.md#errori-comuni-traduzione-ec1d317150)
- [Regole sintassi array breve](/.cursor/rules/translation_files_array_syntax.mdc)
- [Best practices traduzioni](./translation_rules.md)


<a id="frameworks-9f77f3c979"></a>

## frameworks

Fonte `frameworks.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "frameworks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "frameworks"
issues: []
discussions: []
status: draft
~~~

</details>

# Lang: Framework Integration Notes

Integration guidelines for caveman, graphify, bmad-method, headroom, ponytail.

**Status:** Awaiting Phase 3 framework research results

## Code Review (caveman)

Surgical editing patterns:
- Single-file edits encouraged
- Multi-file refactors discouraged
- Mechanical renames via caveman agent

## Architecture (graphify)

Dependency analysis:
- Module dependencies: [TBD: graphify analysis]
- Circular deps: [TBD]
- Cross-theme usage: [TBD]

## Planning (bmad-method + headroom)

Feature planning:
- Epic scoping template: [TBD]
- Story breakdown: [TBD]
- Capacity allocation: [TBD]

## Code Quality (ponytail)

Efficiency principles:
- YAGNI violations: [TBD]
- Abstraction cleanup: [TBD]
- Simplification opportunities: [TBD]

---
*Generated: 2026-08-04*


<a id="google-translate-83c4fd3120"></a>

## Google Translate

Fonte `google-translate.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Google Translate"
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

https://medium.com/@mwaqasiu/translating-text-in-laravel-made-easy-with-translatetexthelper-and-google-translate-library-214c7c76d655


<a id="advanced-6832084d7e"></a>

## html2pdf advanced: puntatore

Fonte `html2pdf/advanced.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
qmd: "advanced"
issues: []
discussions: []
title: "html2pdf advanced: puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../Media/docs/html2pdf/advanced.md"
status: draft
~~~

</details>

# Html2Pdf: advanced

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [advanced.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#advanced-6832084d7e)


<a id="index-186cf443ba"></a>

## html2pdf index: puntatore

Fonte `html2pdf/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
qmd: "index"
issues: []
discussions: []
title: "html2pdf index: puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../Media/docs/html2pdf/index.md"
status: draft
~~~

</details>

# Html2Pdf: index

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [index.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#index-186cf443ba)


<a id="laravel-fcf9868e36"></a>

## html2pdf laravel: puntatore

Fonte `html2pdf/laravel.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
qmd: "laravel"
issues: []
discussions: []
title: "html2pdf laravel: puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../Media/docs/html2pdf/laravel.md"
status: draft
~~~

</details>

# Html2Pdf: laravel

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [laravel.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#laravel-fcf9868e36)


<a id="styling-b6f1fd2379"></a>

## html2pdf styling: puntatore

Fonte `html2pdf/styling.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
qmd: "styling"
issues: []
discussions: []
title: "html2pdf styling: puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../Media/docs/html2pdf/styling.md"
status: draft
~~~

</details>

# Html2Pdf: styling

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [styling.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#styling-b6f1fd2379)


<a id="usage-d586d31a41"></a>

## html2pdf usage: puntatore

Fonte `html2pdf/usage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
qmd: "usage"
issues: []
discussions: []
title: "html2pdf usage: puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../Media/docs/html2pdf/usage.md"
status: draft
~~~

</details>

# Html2Pdf: usage

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [usage.md](../../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#usage-d586d31a41)


<a id="readme-a3d303ad5b"></a>

## README

Fonte `integration/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
status: draft
~~~

</details>

# readme

<!-- Contenuto migrato da _docs/readme.txt -->

https://github.com/dimsav/laravel-translatable

https://github.com/Astrotomic/laravel-translatable !!

https://github.com/spatie/laravel-translatable

https://blog.quickadminpanel.com/10-best-laravel-packages-for-multi-language-translations/


<a id="google-translate-ac6a5fe817"></a>

## google_translate

Fonte `integration/google-translate.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "google_translate"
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

# google_translate

<!-- Contenuto migrato da _docs/google_translate.txt -->

https://medium.com/@mwaqasiu/translating-text-in-laravel-made-easy-with-translatetexthelper-and-google-translate-library-214c7c76d655


<a id="links-48bae44648"></a>

## links

Fonte `integration/links.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "links"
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


<a id="links01-4326c6ffef"></a>

## links01

Fonte `integration/links01.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "links01"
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

# links01

<!-- Contenuto migrato da _docs/links01.txt -->

https://github.com/JoggApp/laravel-google-translate

https://github.com/tanmuhittin/laravel-google-translate

//--------------
https://github.com/Stichoza/google-translate-php   1700 stars
https://medium.com/@mwaqasiu/translating-text-in-laravel-made-easy-with-translatetexthelper-and-google-translate-library-214c7c76d655#id_token=eyJhbGciOiJSUzI1NiIsImtpZCI6IjZjZTExYWVjZjllYjE0MDI0YTQ0YmJmZDFiY2Y4YjMyYTEyMjg3ZmEiLCJ0eXAiOiJKV1QifQ.eyJpc3MiOiJodHRwczovL2FjY291bnRzLmdvb2dsZS5jb20iLCJhenAiOiIyMTYyOTYwMzU4MzQtazFrNnFlMDYwczJ0cDJhMmphbTRsamRjbXMwMHN0dGcuYXBwcy5nb29nbGV1c2VyY29udGVudC5jb20iLCJhdWQiOiIyMTYyOTYwMzU4MzQtazFrNnFlMDYwczJ0cDJhMmphbTRsamRjbXMwMHN0dGcuYXBwcy5nb29nbGV1c2VyY29udGVudC5jb20iLCJzdWIiOiIxMTU5MDIwMjQzMjQ3MDkwMzIyMDkiLCJlbWFpbCI6Im1hcmNvLnNvdHRhbmFAZ21haWwuY29tIiwiZW1haWxfdmVyaWZpZWQiOnRydWUsIm5iZiI6MTcxMzg2NzM3NCwibmFtZSI6Ik1hcmNvIFNvdHRhbmEiLCJwaWN0dXJlIjoiaHR0cHM6Ly9saDMuZ29vZ2xldXNlcmNvbnRlbnQuY29tL2EvQUNnOG9jSUYxbWNZSmp0S0lfazl5TUlfMFlTVlprMmxlWTdJMlBwV3ljNk1MR0I5N2h2MHA1dzI9czk2LWMiLCJnaXZlbl9uYW1lIjoiTWFyY28iLCJmYW1pbHlfbmFtZSI6IlNvdHRhbmEiLCJpYXQiOjE3MTM4Njc2NzQsImV4cCI6MTcxMzg3MTI3NCwianRpIjoiN2UyMDUwMzRkOGI4M2EyY2UwNTIxMDk4NzNlNGExZGVkY2UzM2ZjNiJ9.BtohJ20fBpglGUpSbml1uMai4RoNtyHeHTDR60vqOzDFpS7uIy_rTNpMo-ksdHvSo60a7MCXuaTRKNA1JLtSLSxvtXBetozC6puVbczuvYqzkWkgkGpdLaQjEz08cFEb0KeZxcv_e9W--HjmTgFZROUA-OSV22rhp5t0w-QaByEcpAXhP-u2wiYVCvCb5-2rXaW8z30c3t9dXmJD51opX6TGTVEfdkkM42Ye5JbYNA3Op1dGZDfEVRHqT_97_0DDqRz480eP8EqfB1k42mzjTHQnC0N0szFfeW7W4IToaHlim8gB_3TfarBWe6LSyBsjUJZ4VD_T4JM8J8L55jZK-A

//----------------


<a id="integration-mc-laravel-localization-42210c7399"></a>

## Integrazione di mcamara/laravel-localization

Fonte `integration-mc-laravel-localization.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Integrazione di mcamara/laravel-localization"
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

# Integrazione di mcamara/laravel-localization

Questo documento descrive come integrare e configurare il pacchetto `mcamara/laravel-localization` nel progetto <nome progetto>.

## Panoramica

Il pacchetto `mcamara/laravel-localization` fornisce un sistema avanzato per la gestione delle lingue in applicazioni Laravel, con supporto a:

- Gestione delle route localizzate
- Middleware per il rilevamento della lingua
- Supporto a domini personalizzati per lingua
- Generazione di URL localizzati
- Supporto a sessioni e cookie per la persistenza della lingua

## Configurazione Richiesta

### 1. Installazione

```bash
composer require mcamara/laravel-localization
```

### 2. Pubblicare i file di configurazione

```bash
php artisan vendor:publish --provider="Mcamara\\LaravelLocalization\\LaravelLocalizationServiceProvider"
```

### 3. Aggiornare la configurazione

Aggiornare `config/laravellocalization.php` con le seguenti impostazioni:

```php
return [
    'supportedLocales' => [
        'it' => [
            'name' => 'Italiano',
            'script' => 'Latn',
            'native' => 'Italiano',
            'regional' => 'it_IT',
        ],
        'en' => [
            'name' => 'English',
            'script' => 'Latn',
            'native' => 'English',
            'regional' => 'en_GB',
        ],
    ],
    'hideDefaultLocaleInURL' => false,
    'useAcceptLanguageHeader' => true,
    'httpMethodsIgnored' => ['POST', 'PUT', 'PATCH', 'DELETE'],
];
```

## Integrazione con il Modulo Lang

### 1. Aggiornamento del Service Provider

Aggiornare `LangServiceProvider` per integrare la gestione delle lingue:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

public function boot()
{
    // ...

    // Aggiungere middleware per la gestione delle lingue
    $this->app->singleton('localization.redirect', function ($app) {
        return new \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter($app['router']);
    });

    $this->app->singleton('localization.view-path', function ($app) {
        return new \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath($app['router']);
    });
}
```

### 2. Middleware

Aggiungere i middleware al kernel HTTP in `app/Http/Kernel.php`:

```php
protected $middlewareGroups = [
    'web' => [
        // ...
        \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
        \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
        \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
        \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
    ],
];
```

## Utilizzo nelle Viste

### Generazione di URL Localizzati

```php
// URL nella lingua corrente
{{ LaravelLocalization::getLocalizedURL() }}

// URL in una lingua specifica
{{ LaravelLocalization::getLocalizedURL('en') }}

// Link per il cambio lingua
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <a rel="alternate" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
        {{ $properties['native'] }}
    </a>
@endforeach
```

## Best Practices

1. **Struttura delle Cartelle**
   - Organizzare le traduzioni in `resources/lang/{locale}`
   - Utilizzare sottocartelle per i moduli (es: `resources/lang/it/patient/`)

2. **Gestione delle Route**
   ```php
   Route::group([
       'prefix' => LaravelLocalization::setLocale(),
       'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
   ], function() {
       // Le tue route qui
   });
   ```

3. **Middleware Personalizzati**
   Creare middleware personalizzati per gestire la logica specifica del dominio.

## Monitoraggio e Manutenzione

- Monitorare le traduzioni mancanti con `php artisan translation:show`
- Utilizzare i comandi Artisan per la gestione delle traduzioni
- Implementare test automatici per verificare la presenza di chiavi di traduzione mancanti

## Risoluzione dei Problemi

### Problemi Comuni

1. **Route non Trovate**
   - Verificare che il middleware di localizzazione sia correttamente configurato
   - Controllare che il prefisso delle route corrisponda alla configurazione

2. **Lingua non Cambia**
   - Verificare la presenza del cookie di sessione
   - Controllare che il middleware di sessione sia abilitato

3. **Prestazioni**
   - Abilitare la cache delle traduzioni in produzione
   - Utilizzare Redis per la gestione della sessione

## Riferimenti

- [Documentazione Ufficiale](https://github.com/mcamara/laravel-localization)
- [Laravel Localization su Laravel News](https://laravel-news.com/package/mcamara-laravel-localization)
- [Guida all'Implementazione](https://laraveldaily.com/lesson/multi-language-laravel/mcamara-laravel-localization)
# Integrazione di mcamara/laravel-localization

Questo documento descrive come integrare e configurare il pacchetto `mcamara/laravel-localization` nel progetto <nome progetto>.

## Panoramica

Il pacchetto `mcamara/laravel-localization` fornisce un sistema avanzato per la gestione delle lingue in applicazioni Laravel, con supporto a:

- Gestione delle route localizzate
- Middleware per il rilevamento della lingua
- Supporto a domini personalizzati per lingua
- Generazione di URL localizzati
- Supporto a sessioni e cookie per la persistenza della lingua

## Configurazione Richiesta

### 1. Installazione

```bash
composer require mcamara/laravel-localization
```

### 2. Pubblicare i file di configurazione

```bash
php artisan vendor:publish --provider="Mcamara\\LaravelLocalization\\LaravelLocalizationServiceProvider"
```

### 3. Aggiornare la configurazione

Aggiornare `config/laravellocalization.php` con le seguenti impostazioni:

```php
return [
    'supportedLocales' => [
        'it' => [
            'name' => 'Italiano',
            'script' => 'Latn',
            'native' => 'Italiano',
            'regional' => 'it_IT',
        ],
        'en' => [
            'name' => 'English',
            'script' => 'Latn',
            'native' => 'English',
            'regional' => 'en_GB',
        ],
    ],
    'hideDefaultLocaleInURL' => false,
    'useAcceptLanguageHeader' => true,
    'httpMethodsIgnored' => ['POST', 'PUT', 'PATCH', 'DELETE'],
];
```

## Integrazione con il Modulo Lang

### 1. Aggiornamento del Service Provider

Aggiornare `LangServiceProvider` per integrare la gestione delle lingue:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

public function boot()
{
    // ...

    // Aggiungere middleware per la gestione delle lingue
    $this->app->singleton('localization.redirect', function ($app) {
        return new \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter($app['router']);
    });

    $this->app->singleton('localization.view-path', function ($app) {
        return new \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath($app['router']);
    });
}
```

### 2. Middleware

Aggiungere i middleware al kernel HTTP in `app/Http/Kernel.php`:

```php
protected $middlewareGroups = [
    'web' => [
        // ...
        \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
        \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
        \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
        \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
    ],
];
```

## Utilizzo nelle Viste

### Generazione di URL Localizzati

```php
// URL nella lingua corrente
{{ LaravelLocalization::getLocalizedURL() }}

// URL in una lingua specifica
{{ LaravelLocalization::getLocalizedURL('en') }}

// Link per il cambio lingua
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <a rel="alternate" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
        {{ $properties['native'] }}
    </a>
@endforeach
```

## Best Practices

1. **Struttura delle Cartelle**
   - Organizzare le traduzioni in `resources/lang/{locale}`
   - Utilizzare sottocartelle per i moduli (es: `resources/lang/it/patient/`)

2. **Gestione delle Route**
   ```php
   Route::group([
       'prefix' => LaravelLocalization::setLocale(),
       'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
   ], function() {
       // Le tue route qui
   });
   ```

3. **Middleware Personalizzati**
   Creare middleware personalizzati per gestire la logica specifica del dominio.

## Monitoraggio e Manutenzione

- Monitorare le traduzioni mancanti con `php artisan translation:show`
- Utilizzare i comandi Artisan per la gestione delle traduzioni
- Implementare test automatici per verificare la presenza di chiavi di traduzione mancanti

## Risoluzione dei Problemi

### Problemi Comuni

1. **Route non Trovate**
   - Verificare che il middleware di localizzazione sia correttamente configurato
   - Controllare che il prefisso delle route corrisponda alla configurazione

2. **Lingua non Cambia**
   - Verificare la presenza del cookie di sessione
   - Controllare che il middleware di sessione sia abilitato

3. **Prestazioni**
   - Abilitare la cache delle traduzioni in produzione
   - Utilizzare Redis per la gestione della sessione

## Riferimenti

- [Documentazione Ufficiale](https://github.com/mcamara/laravel-localization)
- [Laravel Localization su Laravel News](https://laravel-news.com/package/mcamara-laravel-localization)
- [Guida all'Implementazione](https://laraveldaily.com/lesson/multi-language-laravel/mcamara-laravel-localization)


<a id="integration-mc-laravel-localization-e3fad37e09"></a>

## Integrazione di mcamara/laravel-localization

Fonte `integration_mc_laravel_localization.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Integrazione di mcamara/laravel-localization"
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

# Integrazione di mcamara/laravel-localization

Questo documento descrive come integrare e configurare il pacchetto `mcamara/laravel-localization` nel progetto <main module>.

## Panoramica

Il pacchetto `mcamara/laravel-localization` fornisce un sistema avanzato per la gestione delle lingue in applicazioni Laravel, con supporto a:

- Gestione delle route localizzate
- Middleware per il rilevamento della lingua
- Supporto a domini personalizzati per lingua
- Generazione di URL localizzati
- Supporto a sessioni e cookie per la persistenza della lingua

## Configurazione Richiesta

### 1. Installazione

```bash
composer require mcamara/laravel-localization
```

### 2. Pubblicare i file di configurazione

```bash
php artisan vendor:publish --provider="Mcamara\\LaravelLocalization\\LaravelLocalizationServiceProvider"
```

### 3. Aggiornare la configurazione

Aggiornare `config/laravellocalization.php` con le seguenti impostazioni:

```php
return [
    'supportedLocales' => [
        'it' => [
            'name' => 'Italiano',
            'script' => 'Latn',
            'native' => 'Italiano',
            'regional' => 'it_IT',
        ],
        'en' => [
            'name' => 'English',
            'script' => 'Latn',
            'native' => 'English',
            'regional' => 'en_GB',
        ],
    ],
    'hideDefaultLocaleInURL' => false,
    'useAcceptLanguageHeader' => true,
    'httpMethodsIgnored' => ['POST', 'PUT', 'PATCH', 'DELETE'],
];
```

## Integrazione con il Modulo Lang

### 1. Aggiornamento del Service Provider

Aggiornare `LangServiceProvider` per integrare la gestione delle lingue:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

public function boot()
{
    // ...

    // Aggiungere middleware per la gestione delle lingue
    $this->app->singleton('localization.redirect', function ($app) {
        return new \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter($app['router']);
    });

    $this->app->singleton('localization.view-path', function ($app) {
        return new \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath($app['router']);
    });
}
```

### 2. Middleware

Aggiungere i middleware al kernel HTTP in `app/Http/Kernel.php`:

```php
protected $middlewareGroups = [
    'web' => [
        // ...
        \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
        \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
        \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
        \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
    ],
];
```

## Utilizzo nelle Viste

### Generazione di URL Localizzati

```php
// URL nella lingua corrente
{{ LaravelLocalization::getLocalizedURL() }}

// URL in una lingua specifica
{{ LaravelLocalization::getLocalizedURL('en') }}

// Link per il cambio lingua
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <a rel="alternate" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
        {{ $properties['native'] }}
    </a>
@endforeach
```

## Best Practices

1. **Struttura delle Cartelle**
   - Organizzare le traduzioni in `resources/lang/{locale}`
   - Utilizzare sottocartelle per i moduli (es: `resources/lang/it/patient/`)

2. **Gestione delle Route**
   ```php
   Route::group([
       'prefix' => LaravelLocalization::setLocale(),
       'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
   ], function() {
       // Le tue route qui
   });
   ```

3. **Middleware Personalizzati**
   Creare middleware personalizzati per gestire la logica specifica del dominio.

## Monitoraggio e Manutenzione

- Monitorare le traduzioni mancanti con `php artisan translation:show`
- Utilizzare i comandi Artisan per la gestione delle traduzioni
- Implementare test automatici per verificare la presenza di chiavi di traduzione mancanti

## Risoluzione dei Problemi

### Problemi Comuni

1. **Route non Trovate**
   - Verificare che il middleware di localizzazione sia correttamente configurato
   - Controllare che il prefisso delle route corrisponda alla configurazione

2. **Lingua non Cambia**
   - Verificare la presenza del cookie di sessione
   - Controllare che il middleware di sessione sia abilitato

3. **Prestazioni**
   - Abilitare la cache delle traduzioni in produzione
   - Utilizzare Redis per la gestione della sessione

## Riferimenti

- [Documentazione Ufficiale](https://github.com/mcamara/laravel-localization)
- [Laravel Localization su Laravel News](https://laravel-news.com/package/mcamara-laravel-localization)
- [Guida all'Implementazione](https://laraveldaily.com/lesson/multi-language-laravel/mcamara-laravel-localization)


<a id="introduction-f90b081e51"></a>

## Introducendo Lang

Fonte `introduction.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "introduction"
issues: []
discussions: []
title: Introducendo Lang
description: Introduzione a Module Lang
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Introducendo Lang {#introducendo-lang}

Il module_lang in Laravel è un pacchetto che serve a gestire le traduzioni in lingua.

In Laravel, le traduzioni servono a consentire all'applicazione di mostrare testo in diverse lingue.

Ad esempio, se si sta costruendo un'applicazione che dovrà essere utilizzata in Italia, Francia e Germania, si potrebbero creare file di lingua per ognuna di queste lingue che contengono le traduzioni del testo utilizzato nell'applicazione.

In questo modo, quando l'applicazione viene utilizzata in Italia, verrà visualizzato il testo tradotto in italiano;

quando viene utilizzata in Francia, verrà visualizzato il testo tradotto in francese, e così via.

### Versione HEAD

## Collegamenti tra versioni di introduction.md
* [introduction.md](laravel/vendor/spatie/laravel-event-sourcing/docs/getting-familiar-with-event-sourcing/introduction.md)
* [introduction.md](laravel/vendor/spatie/laravel-event-sourcing/docs/introduction.md)
* [introduction.md](laravel/vendor/spatie/laravel-data/docs/introduction.md)
* [introduction.md](laravel/vendor/spatie/laravel-data/docs/validation/introduction.md)
* [introduction.md](../../../Lang/docs/introduction.md)
* [introduction.md](../../../Cms/docs/introduction.md)
* [introduction.md](../../../Lang/docs/introduction.md)
* [introduction.md](../../../Cms/docs/introduction.md)
* [introduction.md](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-c.md#introduction-f90b081e51)
* [introduction.md](../../../Lang/docs/introduction.md)
* [introduction.md](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-c.md#introduction-f90b081e51)

### Versione Incoming

---

### Versione Incoming

---
* [introduction.md](../../../Lang/docs/introduction.md)
* [introduction.md](../../../Cms/docs/introduction.md)
* [introduction.md](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-c.md#introduction-f90b081e51)

### Versione Incoming

---


<a id="investigation-0eabc71487"></a>

## Investigation Translation Pipeline

Fonte `investigation/investigation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: investigation
title: "Investigation Translation Pipeline"
links: {github_issue: "#XXX"}
status: draft
updated: 2026-10-08
tags: [docs, lang, investigation]
qmd: "investigation: translation pipeline lang"
~~~

</details>

# Investigation: Translation Pipeline

## Problem Statement
Analisi delle feature mancanti nel modulo Lang.

## Current State
- Documentazione esistente: 23 stories
- Architettura: Actions,Adapters,App,Casts,Console,Datas,Enums,Filament,Http,Models,Phpstan,Providers,Services,View,

## Feature Missing
1. Feature A - descrizione
2. Feature B - descrizione
3. Feature C - descrizione

## Proposed Solution
- Implementare le feature A/B/C usando le regole BMAD
- Seguire: no controller, no services layer, module providers manifest

## Acceptance Criteria
- [ ] APCA contrast ≥75 body, ≥45 large-bold
- [ ] Tokens ONLY, nessun hardcoded hex
- [ ] Stati interattivi completi
- [ ] Prefers-reduced-motion fallback

## Next Steps
1. Completare decision-log
2. Implementare le feature
3. Eseguire audit ux_audit + PHPStan


<a id="italian-text-refined-17eb34b470"></a>

## Refined Italian Text Audit Report

Fonte `italian-text-refined.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Refined Italian Text Audit Report"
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

**I file di traduzione non italiani NON devono contenere testi chiaramente italiani.**

Ogni testo deve essere tradotto nella lingua appropriata del file, escludendo termini internazionali standard.


<a id="italian-text-1e9b8423da"></a>

## Italian Text in Non-Italian Translation Files - Audit Report

Fonte `italian-text.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Italian Text in Non-Italian Translation Files - Audit Report"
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
  ```php
  'password' => 'Password',
  ```

- **Linea 11**: Pattern italiano `password` trovato
  ```php
  'forgot_password' => 'Forgot your password?',
  ```

- **Linea 21**: Pattern italiano `password` trovato
  ```php
  'password' => 'Password',
  ```

- **Linea 22**: Pattern italiano `password` trovato
  ```php
  'password_confirmation' => 'Confirm password',
  ```

- **Linea 41**: Pattern italiano `password` trovato
  ```php
  'forgot_password' => [
  ```

- **Linea 42**: Pattern italiano `password` trovato
  ```php
  'title' => 'Forgot password',
  ```

- **Linea 47**: Pattern italiano `password` trovato
  ```php
  'reset_password' => [
  ```

- **Linea 48**: Pattern italiano `password` trovato
  ```php
  'title' => 'Reset password',
  ```

- **Linea 50**: Pattern italiano `password` trovato
  ```php
  'password' => 'New password',
  ```

- **Linea 51**: Pattern italiano `password` trovato
  ```php
  'password_confirmation' => 'Confirm password',
  ```

- **Linea 52**: Pattern italiano `password` trovato
  ```php
  'submit' => 'Reset password',
  ```

- **Linea 7**: Pattern italiano `crea` trovato
  ```php
  'create_account' => 'create an account',
  ```

- **Linea 55**: Pattern italiano ` in ` trovato
  ```php
  'throttle' => 'Too many login attempts. Please try again in :seconds seconds.',
  ```

## Riepilogo

- **File con problemi**: 1
- **Problemi totali**: 17

## Regola Applicata

**I file di traduzione non italiani NON devono contenere testi in italiano.**

Ogni testo deve essere tradotto nella lingua appropriata del file.


<a id="lang-link-321cd99265"></a>

## Collegamento alle Traduzioni del Modulo Chart

Fonte `lang-link.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Collegamento alle Traduzioni del Modulo Chart"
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

# Collegamento alle Traduzioni del Modulo Chart

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../..).

Consulta la documentazione delle traduzioni:
- [Introduzione alle Traduzioni](raccolta-funzionalita-parte-a.md#introduction-f90b081e51)
- [Struttura delle Traduzioni](raccolta-funzionalita-parte-d.md#structure-762facfb81)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)
- [Introduzione alle Traduzioni](raccolta-funzionalita-parte-a.md#introduction-f90b081e51)
- [Struttura delle Traduzioni](raccolta-funzionalita-parte-d.md#structure-762facfb81)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)
- [Introduzione alle Traduzioni](raccolta-funzionalita-parte-a.md#introduction-f90b081e51)
- [Struttura delle Traduzioni](raccolta-funzionalita-parte-d.md#structure-762facfb81)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../..).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](laravel/Modules/Chart/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Reporting/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Gdpr/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Notify/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Xot/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Dental/docs/lang-link.md)
* [lang-link.md](laravel/Modules/User/docs/lang-link.md)
* [lang-link.md](laravel/Modules/UI/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Job/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Media/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Tenant/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Activity/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Patient/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Cms/docs/lang-link.md)
# Collegamento alle Traduzioni del Modulo Chart

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../..).

Consulta la documentazione delle traduzioni:
- [Introduzione alle Traduzioni](raccolta-funzionalita-parte-a.md#introduction-f90b081e51)
- [Struttura delle Traduzioni](raccolta-funzionalita-parte-d.md#structure-762facfb81)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)
- [Introduzione alle Traduzioni](raccolta-funzionalita-parte-a.md#introduction-f90b081e51)
- [Struttura delle Traduzioni](raccolta-funzionalita-parte-d.md#structure-762facfb81)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)
- [Introduzione alle Traduzioni](raccolta-funzionalita-parte-a.md#introduction-f90b081e51)
- [Struttura delle Traduzioni](raccolta-funzionalita-parte-d.md#structure-762facfb81)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../..).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](laravel/Modules/Chart/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Reporting/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Gdpr/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Notify/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Xot/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Dental/docs/lang-link.md)
* [lang-link.md](laravel/Modules/User/docs/lang-link.md)
* [lang-link.md](laravel/Modules/UI/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Job/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Media/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Tenant/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Activity/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Patient/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Cms/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Cms/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Cms/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Cms/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Cms/docs/lang-link.md)


<a id="lang-service-helper-text-fix-c5594a33fc"></a>

## Lang Service Helper Text Fix

Fonte `lang-service-helper-text-fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Lang Service Helper Text Fix"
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




<a id="lang-service-helper-text-3da2961f8a"></a>

## Lang Service Helper Text

Fonte `lang-service-helper-text.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Lang Service Helper Text"
module: "Lang"
type: concept
tags: [lang, service, helper, text]
created: 2026-07-14
updated: 2026-07-14
qmd: "lang service helper text"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>




<a id="lang-service-provider-backlink-b71f3c990b"></a>

## LangServiceProvider

Fonte `lang-service-provider-backlink.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "LangServiceProvider"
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

# LangServiceProvider

## Panoramica

Il LangServiceProvider è un componente fondamentale di <nome progetto> che gestisce automaticamente le traduzioni per i componenti Filament senza richiedere l'uso esplicito del metodo `->label()`.

## Documentazione Dettagliata

La documentazione completa del LangServiceProvider è disponibile nel modulo Lang:

- [Analisi e Proposte di Miglioramento](../laravel/Modules/Lang/docs/lang-service-provider.md)
- [Analisi e Proposte di Miglioramento](../laravel/modules/lang/docs/lang-service-provider.md)
- [Analisi e Proposte di Miglioramento](../laravel/modules/lang/docs/lang-service-provider.md)
- [Analisi e Proposte di Miglioramento](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5)
- [Analisi e Proposte di Miglioramento](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5)
- [Analisi e Proposte di Miglioramento](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5)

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
TextInput::make('name')
    ->label('Nome')  // ❌ Non fare questo!
    ->required()
    ->maxLength(255)
```

## Struttura Chiavi di Traduzione

- **Campi form**: `modulo::risorsa.fields.nome_campo.label`
- **Azioni**: `modulo::risorsa.actions.nome_azione.label`
- **Passi wizard**: `modulo::risorsa.steps.nome_passo.label`
- **Altri attributi**: `.placeholder`, `.helperText`, `.description`
- **Altri attributi**: `.placeholder`, `.helperText`, `.description`
- **Altri attributi**: `.placeholder`, `.helperText`, `.description`
- **Altri attributi**: `.placeholder`, `.helperText`, `.description`
- **Altri attributi**: `.placeholder`, `.helperText`, `.description`


<a id="lang-service-provider-improvements-11c10aa31b"></a>

## Miglioramenti LangServiceProvider

Fonte `lang-service-provider-improvements.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Miglioramenti LangServiceProvider"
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
```

### 2. Validazione delle Chiavi
```php
class TranslationValidator
{
    public function validate(string $key, array $translations): bool
    {
        // Verifica che tutte le lingue supportate abbiano la traduzione
        $supportedLocales = config('app.supported_locales', ['it', 'en']);


        foreach ($supportedLocales as $locale) {
            if (!isset($translations[$locale][$key])) {
                return false;
            }
        }


        return true;
    }
}
```

### 3. Gestione Fallback
```php
class TranslationManager
{
    public function get(string $key, array $replace = [], ?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        $fallbackLocale = config('app.fallback_locale', 'en');

        $translation = $this->getTranslation($key, $replace, $locale);

        if ($translation === $key && $locale !== $fallbackLocale) {
            return $this->getTranslation($key, $replace, $fallbackLocale);
        }


        $translation = $this->getTranslation($key, $replace, $locale);

        if ($translation === $key && $locale !== $fallbackLocale) {
            return $this->getTranslation($key, $replace, $fallbackLocale);
        }

        return $translation;
    }
}
```

### 4. Supporto per Namespace
```php
class LangServiceProvider extends ServiceProvider
{
    protected function registerNamespaces(): void
    {
        $this->app['translator']->addNamespace('lang', __DIR__.'/../lang');


        // Supporto per namespace personalizzati
        foreach (config('lang.namespaces', []) as $namespace => $path) {
            $this->app['translator']->addNamespace($namespace, $path);
        }
    }
}
```

### 5. Comandi Artisan
```php
class CacheTranslationsCommand extends Command
{
    protected $signature = 'lang:cache';
    protected $description = 'Cache delle traduzioni';

    public function handle()
    {
        $translations = $this->getAllTranslations();
        Cache::put('translations', $translations, now()->addDay());


        $this->info('Traduzioni cacheate con successo.');
    }
}
```

## Implementazione

### 1. Configurazione
```php
// config/lang.php
return [
    'cache' => [
        'enabled' => env('LANG_CACHE_ENABLED', true),
        'ttl' => env('LANG_CACHE_TTL', 86400),
    ],
    'namespaces' => [
        'lang' => base_path('laravel/Modules/Lang/lang'),
        'dentist' => base_path('laravel/Modules/Dentist/lang'),
    ],
    'fallback_locale' => 'en',
    'supported_locales' => ['it', 'en'],
];
```

### 2. Middleware
```php
class LocaleMiddleware
{
    public function handle($request, Closure $next)
    {
        $locale = $request->header('Accept-Language');

        if ($locale && in_array($locale, config('lang.supported_locales'))) {
            app()->setLocale($locale);
        }


        if ($locale && in_array($locale, config('lang.supported_locales'))) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
```

### 3. Eventi
```php
class TranslationMissing
{
    public function __construct(
        public string $key,
        public string $locale,
        public array $replace = []
    ) {}
}
```

## Metriche e Performance

### 1. Tempi di Caricamento
- Caricamento iniziale: < 100ms
- Cache hit: < 10ms
- Cache miss: < 50ms

### 2. Utilizzo Memoria
- Cache size: < 5MB
- Memory usage: < 10MB

### 3. Hit Rate
- Cache hit rate: > 95%
- Fallback rate: < 5%

## Collegamenti
- [Documentazione Traduzioni](../../../README.md)
- [Documentazione Traduzioni](../../README.md)
- [Guida Implementazione](./implementation-guide.md)
- [Best Practices](raccolta-conoscenza.md#best-practices-85c42c903f)

## Note Tecniche
- Utilizzare Redis per il caching
- Implementare validazione delle chiavi
- Gestire fallback locale
- Supportare namespace personalizzati
- Ottimizzare performance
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
```

### 2. Validazione delle Chiavi
```php
class TranslationValidator
{
    public function validate(string $key, array $translations): bool
    {
        // Verifica che tutte le lingue supportate abbiano la traduzione
        $supportedLocales = config('app.supported_locales', ['it', 'en']);

        foreach ($supportedLocales as $locale) {
            if (!isset($translations[$locale][$key])) {
                return false;
            }
        }

        return true;
    }
}
```

### 3. Gestione Fallback
```php
class TranslationManager
{
    public function get(string $key, array $replace = [], ?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        $fallbackLocale = config('app.fallback_locale', 'en');

        $translation = $this->getTranslation($key, $replace, $locale);

        if ($translation === $key && $locale !== $fallbackLocale) {
            return $this->getTranslation($key, $replace, $fallbackLocale);
        }

        return $translation;
    }
}
```

### 4. Supporto per Namespace
```php
class LangServiceProvider extends ServiceProvider
{
    protected function registerNamespaces(): void
    {
        $this->app['translator']->addNamespace('lang', __DIR__.'/../lang');

        // Supporto per namespace personalizzati
        foreach (config('lang.namespaces', []) as $namespace => $path) {
            $this->app['translator']->addNamespace($namespace, $path);
        }
    }
}
```

### 5. Comandi Artisan
```php
class CacheTranslationsCommand extends Command
{
    protected $signature = 'lang:cache';
    protected $description = 'Cache delle traduzioni';

    public function handle()
    {
        $translations = $this->getAllTranslations();
        Cache::put('translations', $translations, now()->addDay());

        $this->info('Traduzioni cacheate con successo.');
    }
}
```

## Implementazione

### 1. Configurazione
```php
// config/lang.php
return [
    'cache' => [
        'enabled' => env('LANG_CACHE_ENABLED', true),
        'ttl' => env('LANG_CACHE_TTL', 86400),
    ],
    'namespaces' => [
        'lang' => base_path('laravel/Modules/Lang/lang'),
        'dentist' => base_path('laravel/Modules/Dentist/lang'),
    ],
    'fallback_locale' => 'en',
    'supported_locales' => ['it', 'en'],
];
```

### 2. Middleware
```php
class LocaleMiddleware
{
    public function handle($request, Closure $next)
    {
        $locale = $request->header('Accept-Language');

        if ($locale && in_array($locale, config('lang.supported_locales'))) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
```

### 3. Eventi
```php
class TranslationMissing
{
    public function __construct(
        public string $key,
        public string $locale,
        public array $replace = []
    ) {}
}
```

## Metriche e Performance

### 1. Tempi di Caricamento
- Caricamento iniziale: < 100ms
- Cache hit: < 10ms
- Cache miss: < 50ms

### 2. Utilizzo Memoria
- Cache size: < 5MB
- Memory usage: < 10MB

### 3. Hit Rate
- Cache hit rate: > 95%
- Fallback rate: < 5%

## Collegamenti
- [Documentazione Traduzioni](../../../README.md)
- [Guida Implementazione](./implementation-guide.md)
- [Best Practices](raccolta-conoscenza.md#best-practices-85c42c903f)

## Note Tecniche
- Utilizzare Redis per il caching
- Implementare validazione delle chiavi
- Gestire fallback locale
- Supportare namespace personalizzati
- Ottimizzare performance
- Ottimizzare performance


<a id="lang-service-provider-f93d9299c5"></a>

## LangServiceProvider: Analisi e Proposte di Miglioramento

Fonte `lang-service-provider.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "LangServiceProvider: Analisi e Proposte di Miglioramento"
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
```

### Flusso di Funzionamento

1. Il componente Filament viene creato
2. `LangServiceProvider` intercetta la creazione attraverso `configureUsing`
3. `AutoLabelAction` determina la classe che sta istanziando il componente
4. Genera una chiave di traduzione basata sulla classe e sul nome del componente
5. Cerca la traduzione nei file di lingua
6. Se la traduzione non esiste, la salva automaticamente
7. Applica la traduzione al componente

### Struttura Chiavi di Traduzione

- **Campi form**: `modulo::risorsa.fields.nome_campo.label`
- **Azioni**: `modulo::risorsa.actions.nome_azione.label`
- **Passi wizard**: `modulo::risorsa.steps.nome_passo.label`
- **Altri attributi**: `.placeholder`, `.helperText`, `.description`

## Implementazione Attuale

Il file principale del provider si trova in:
`Modules/Lang/app/Providers/LangServiceProvider.php`

L'azione principale che gestisce l'etichettatura automatica è:
`Modules/Lang/app/Actions/Filament/AutoLabelAction.php`

### Esempio di Utilizzo Corretto

```php
// CORRETTO: Non specificare label, viene gestito automaticamente
TextInput::make('name')
    ->required()
    ->maxLength(255)

// ERRATO: Non utilizzare ->label() nei componenti
TextInput::make('name')
    ->label('Nome')  // ❌ Non fare questo!
    ->required()
    ->maxLength(255)
```

## Proposte di Miglioramento

### 1. Estensione Supporto Componenti (Priorità: Alta)

Attualmente il sistema supporta `Field`, `BaseFilter`, `Column`, `Step`, `Action` e `TableAction`. Propongo di estendere il supporto a:

```php
// Modules/Lang/app/Providers/LangServiceProvider.php

protected function translatableComponents(): void
{
    $components = [
        Field::class,
        BaseFilter::class,
        Placeholder::class,
        Column::class,
        Entry::class,
        // Nuovi componenti da supportare
        Section::class,                // Sezioni form
        Tabs\Tab::class,               // Tab nei form
        Fieldset::class,               // Fieldset nei form
        ViewField::class,              // ViewField per componenti custom
        Navigation\NavigationItem::class, // Item di navigazione
        Infolists\Components\TextEntry::class, // Componenti Infolist
    ];
    // Resto del codice invariato
}
```

### 2. Ottimizzazione Cache Traduzioni (Priorità: Media)

Migliorare le performance attraverso un sistema di cache delle chiavi di traduzione per evitare ricerche ripetute:

```php
// Modules/Lang/app/Actions/Filament/AutoLabelAction.php

use Illuminate\Support\Facades\Cache;

class AutoLabelAction
{
    // Resto del codice invariato

    protected function getTranslation(string $key, string $default): string
    {
        // Chiave cache con namespacing appropriato
        $cacheKey = 'lang_service_provider:' . $key;

        // Cache per 24 ore, oppure fino al prossimo deploy
        return Cache::remember($cacheKey, now()->addHours(24), function () use ($key, $default) {
            $translation = trans($key);

            // Se la traduzione non esiste, la salviamo e restituiamo il default
            if ($translation === $key) {
                app(SaveTransAction::class)->execute($key, $default);
                return $default;
            }

            return $translation;
        });
    }
}
```

### 3. Supporto per Enum nei Select (Priorità: Alta)

Aggiungere supporto automatico per la traduzione delle opzioni degli enum nei componenti Select:

```php
// Modules/Lang/app/Actions/Filament/AutoLabelAction.php

protected function translateEnumOptions(Forms\Components\Select $component, string $enumClass): void
{
    // Otteniamo la chiave di traduzione base
    $backtrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 10);
    $modClass = $this->findModuleClass($backtrace);
    $baseKey = app(GetTransKeyAction::class)->execute($modClass);

    // Se è un enum PHP 8.1+
    if (enum_exists($enumClass)) {
        $options = [];
        foreach ($enumClass::cases() as $case) {
            $transKey = "{$baseKey}.enums." . class_basename($enumClass) . "." . $case->name;
            $options[$case->value] = trans($transKey, [], $case->name);

            // Salva la traduzione se non esiste
            if (trans($transKey) === $transKey) {
                app(SaveTransAction::class)->execute($transKey, $case->name);
            }
        }

        $component->options($options);
    }
}
```

### 4. Interfaccia di Gestione Traduzioni (Priorità: Bassa)

Sviluppare un pannello di amministrazione per gestire le traduzioni mancanti o errate:

```php
// Modules/Lang/app/Filament/Resources/TranslationResource.php

class TranslationResource extends XotBaseResource
{
    protected static ?string $model = Translation::class;

    protected static ?string $navigationIcon = 'heroicon-o-language';

    public function getFormSchema(): array
    {
        return [
            'key' => TextInput::make('key')
                ->disabled()
                ->columnSpan(2),

            'it' => TextInput::make('it')
                ->label('Italiano'),

            'en' => TextInput::make('en')
                ->label('English'),

            'status' => Select::make('status')
                ->options([
                    'auto' => 'Generata automaticamente',
                    'verified' => 'Verificata',
                    'needs_review' => 'Da rivedere',
                ])
        ];
    }
}
```

## Conclusioni e Raccomandazioni

Il `LangServiceProvider` è un componente essenziale che garantisce coerenza nelle traduzioni dell'interfaccia utente. Le migliorie proposte mirano a:

1. Estendere il supporto a più componenti Filament
2. Migliorare le performance con un sistema di cache
3. Aggiungere supporto nativo per gli enum
4. Fornire strumenti di gestione per le traduzioni

L'implementazione di queste migliorie permetterebbe di:

- Ridurre il tempo di sviluppo
- Migliorare la coerenza dell'interfaccia
- Facilitare la manutenzione delle traduzioni
- Supportare meglio l'internazionalizzazione dell'applicazione

### Prossimi Passi

1. Implementare l'estensione del supporto ai componenti (1-2 giorni)
2. Aggiungere il sistema di cache (1 giorno)
3. Sviluppare il supporto per gli enum (2-3 giorni)
4. Creare l'interfaccia di gestione traduzioni (3-5 giorni)
## Gestione dei Console Commands

### Autoregistrazione (Filosofia Xot)

Tutti i comandi console del modulo vengono autoregistrati tramite la classe base `XotBaseServiceProvider`.

**Non è mai necessario (né consentito) registrarli manualmente** con `$this->commands([...])`.

#### Motivazione (Zen, Religione, Politica, Filosofia)
- **Zen**: meno codice, meno errori, più armonia.
- **Religione**: la via Xot è una sola, non si devia dal sentiero.
- **Politica**: la centralizzazione evita conflitti e garantisce coerenza tra i moduli.
- **Filosofia**: la ripetizione è il male, l'automazione è il bene.

#### Esempio Sbagliato
```php
// NON FARE MAI!
$this->commands([
    \Modules\Lang\Console\Commands\ConvertTranslations::class,
    \Modules\Lang\Console\Commands\FindMissingTranslations::class,
]);
```

#### Esempio Corretto
```php
// Non serve fare nulla: XotBaseServiceProvider li registra automaticamente.
```

#### Warning
> Qualsiasi registrazione manuale dei comandi console è considerata un errore grave e va rimossa.

### Approfondimento
Per dettagli tecnici, vedi anche la documentazione di `XotBaseServiceProvider` e le best practice nei file correlati.

## Conclusioni e Raccomandazioni

Il `
# LangServiceProvider: Analisi e Proposte di Miglioramento

## Analisi dell'Implementazione Attuale

Il `LangServiceProvider` è un componente fondamentale di <nome progetto> che gestisce automaticamente le traduzioni per i componenti Filament senza richiedere l'uso esplicito del metodo `->label()`. Questo approccio garantisce:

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
```

### Flusso di Funzionamento

1. Il componente Filament viene creato
2. `LangServiceProvider` intercetta la creazione attraverso `configureUsing`
3. `AutoLabelAction` determina la classe che sta istanziando il componente
4. Genera una chiave di traduzione basata sulla classe e sul nome del componente
5. Cerca la traduzione nei file di lingua
6. Se la traduzione non esiste, la salva automaticamente
7. Applica la traduzione al componente

### Struttura Chiavi di Traduzione

- **Campi form**: `modulo::risorsa.fields.nome_campo.label`
- **Azioni**: `modulo::risorsa.actions.nome_azione.label`
- **Passi wizard**: `modulo::risorsa.steps.nome_passo.label`
- **Altri attributi**: `.placeholder`, `.helperText`, `.description`

## Implementazione Attuale

Il file principale del provider si trova in:
`Modules/Lang/app/Providers/LangServiceProvider.php`

L'azione principale che gestisce l'etichettatura automatica è:
`Modules/Lang/app/Actions/Filament/AutoLabelAction.php`

### Esempio di Utilizzo Corretto

```php
// CORRETTO: Non specificare label, viene gestito automaticamente
TextInput::make('name')
    ->required()
    ->maxLength(255)

// ERRATO: Non utilizzare ->label() nei componenti
TextInput::make('name')
    ->label('Nome')  // ❌ Non fare questo!
    ->required()
    ->maxLength(255)
```

## Proposte di Miglioramento

### 1. Estensione Supporto Componenti (Priorità: Alta)

Attualmente il sistema supporta `Field`, `BaseFilter`, `Column`, `Step`, `Action` e `TableAction`. Propongo di estendere il supporto a:

```php
// Modules/Lang/app/Providers/LangServiceProvider.php

protected function translatableComponents(): void
{
    $components = [
        Field::class,
        BaseFilter::class,
        Placeholder::class,
        Column::class,
        Entry::class,
        // Nuovi componenti da supportare
        Section::class,                // Sezioni form
        Tabs\Tab::class,               // Tab nei form
        Fieldset::class,               // Fieldset nei form
        ViewField::class,              // ViewField per componenti custom
        Navigation\NavigationItem::class, // Item di navigazione
        Infolists\Components\TextEntry::class, // Componenti Infolist
    ];
    // Resto del codice invariato
}
```

### 2. Ottimizzazione Cache Traduzioni (Priorità: Media)

Migliorare le performance attraverso un sistema di cache delle chiavi di traduzione per evitare ricerche ripetute:

```php
// Modules/Lang/app/Actions/Filament/AutoLabelAction.php

use Illuminate\Support\Facades\Cache;

class AutoLabelAction
{
    // Resto del codice invariato

    protected function getTranslation(string $key, string $default): string
    {
        // Chiave cache con namespacing appropriato
        $cacheKey = 'lang_service_provider:' . $key;

        // Cache per 24 ore, oppure fino al prossimo deploy
        return Cache::remember($cacheKey, now()->addHours(24), function () use ($key, $default) {
            $translation = trans($key);

            // Se la traduzione non esiste, la salviamo e restituiamo il default
            if ($translation === $key) {
                app(SaveTransAction::class)->execute($key, $default);
                return $default;
            }

            return $translation;
        });
    }
}
```

### 3. Supporto per Enum nei Select (Priorità: Alta)

Aggiungere supporto automatico per la traduzione delle opzioni degli enum nei componenti Select:

```php
// Modules/Lang/app/Actions/Filament/AutoLabelAction.php

protected function translateEnumOptions(Forms\Components\Select $component, string $enumClass): void
{
    // Otteniamo la chiave di traduzione base
    $backtrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 10);
    $modClass = $this->findModuleClass($backtrace);
    $baseKey = app(GetTransKeyAction::class)->execute($modClass);

    // Se è un enum PHP 8.1+
    if (enum_exists($enumClass)) {
        $options = [];
        foreach ($enumClass::cases() as $case) {
            $transKey = "{$baseKey}.enums." . class_basename($enumClass) . "." . $case->name;
            $options[$case->value] = trans($transKey, [], $case->name);

            // Salva la traduzione se non esiste
            if (trans($transKey) === $transKey) {
                app(SaveTransAction::class)->execute($transKey, $case->name);
            }
        }

        $component->options($options);
    }
}
```

### 4. Interfaccia di Gestione Traduzioni (Priorità: Bassa)

Sviluppare un pannello di amministrazione per gestire le traduzioni mancanti o errate:

```php
// Modules/Lang/app/Filament/Resources/TranslationResource.php

class TranslationResource extends XotBaseResource
{
    protected static ?string $model = Translation::class;

    protected static ?string $navigationIcon = 'heroicon-o-language';

    public function getFormSchema(): array
    {
        return [
            'key' => TextInput::make('key')
                ->disabled()
                ->columnSpan(2),

            'it' => TextInput::make('it')
                ->label('Italiano'),

            'en' => TextInput::make('en')
                ->label('English'),

            'status' => Select::make('status')
                ->options([
                    'auto' => 'Generata automaticamente',
                    'verified' => 'Verificata',
                    'needs_review' => 'Da rivedere',
                ])
        ];
    }
}
```

## Conclusioni e Raccomandazioni

Il `LangServiceProvider` è un componente essenziale che garantisce coerenza nelle traduzioni dell'interfaccia utente. Le migliorie proposte mirano a:

1. Estendere il supporto a più componenti Filament
2. Migliorare le performance con un sistema di cache
3. Aggiungere supporto nativo per gli enum
4. Fornire strumenti di gestione per le traduzioni

L'implementazione di queste migliorie permetterebbe di:

- Ridurre il tempo di sviluppo
- Migliorare la coerenza dell'interfaccia
- Facilitare la manutenzione delle traduzioni
- Supportare meglio l'internazionalizzazione dell'applicazione

### Prossimi Passi

1. Implementare l'estensione del supporto ai componenti (1-2 giorni)
2. Aggiungere il sistema di cache (1 giorno)
3. Sviluppare il supporto per gli enum (2-3 giorni)
4. Creare l'interfaccia di gestione traduzioni (3-5 giorni)
## Gestione dei Console Commands

### Autoregistrazione (Filosofia Xot)

Tutti i comandi console del modulo vengono autoregistrati tramite la classe base `XotBaseServiceProvider`.

**Non è mai necessario (né consentito) registrarli manualmente** con `$this->commands([...])`.

#### Motivazione (Zen, Religione, Politica, Filosofia)
- **Zen**: meno codice, meno errori, più armonia.
- **Religione**: la via Xot è una sola, non si devia dal sentiero.
- **Politica**: la centralizzazione evita conflitti e garantisce coerenza tra i moduli.
- **Filosofia**: la ripetizione è il male, l'automazione è il bene.

#### Esempio Sbagliato
```php
// NON FARE MAI!
$this->commands([
    \Modules\Lang\Console\Commands\ConvertTranslations::class,
    \Modules\Lang\Console\Commands\FindMissingTranslations::class,
]);
```

#### Esempio Corretto
```php
// Non serve fare nulla: XotBaseServiceProvider li registra automaticamente.
```

#### Warning
> Qualsiasi registrazione manuale dei comandi console è considerata un errore grave e va rimossa.

### Approfondimento
Per dettagli tecnici, vedi anche la documentazione di `XotBaseServiceProvider` e le best practice nei file correlati.

## Conclusioni e Raccomandazioni

Il `


<a id="lang-service-translation-updates-b6326145ff"></a>

## Aggiornamento File di Traduzione Lang Service - 2025-01-06

Fonte `lang-service-translation-updates-.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Aggiornamento File di Traduzione Lang Service - 2025-01-06"
module: "Lang"
type: concept
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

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

## Regola Helper Text Applicata

### Problema Identificato
Nel campo `value`, il valore di `helper_text` era uguale alla chiave del padre (`'value'`), violando la regola di non duplicazione.

### Soluzione Implementata
```php
'value' => [
    'label' => 'Valore',
    'placeholder' => 'Inserisci il valore',
    'helper_text' => 'Valore della traduzione', // Diverso dalla chiave
],
```

## Struttura Finale Implementata

### Campi (fields)
- `language`: Gestione lingua interfaccia
- `available_languages`: Lingue disponibili per selezione
- `value`: Valore traduzione
- `key`: Chiave identificativa traduzione
- `locale`: Codice locale (it, en, de)

### Azioni (actions)
- `change_language`: Cambio lingua interfaccia
- `cancel`: Annulla operazione
- `save`: Salva modifiche
- `create`: Crea nuova traduzione
- `edit`: Modifica traduzione
- `delete`: Elimina traduzione

### Sezioni Aggiuntive
- `messages`: Messaggi sistema
- `validation`: Regole validazione
- `navigation`: Etichette navigazione
- `page`: Metadati pagina

## Coerenza Multi-Lingua

### Italiano (it)
- Terminologia medica appropriata
- Formale e preciso
- Coerente con resto del sistema

### Inglese (en)
- Terminologia internazionale
- Chiaro e conciso
- Standard per software medico

### Tedesco (de)
- Terminologia tecnica appropriata
- Formale tedesco standard
- Coerente con convenzioni locali

## Impatti Sistema

### Compatibilità
- ✅ Mantenuta retrocompatibilità
- ✅ Nessuna breaking change
- ✅ Struttura espansa completa

### Qualità Codice
- ✅ PHPStan compliant con `declare(strict_types=1)`
- ✅ Sintassi moderna array `[]`
- ✅ Struttura coerente tra lingue

### UX/UI
- ✅ Helper text informativi e non ridondanti
- ✅ Placeholder chiari e actionable
- ✅ Messaggi di feedback completi

## Validazione

### Checklist Completata
- [x] Regola helper_text applicata correttamente
- [x] Struttura espansa implementata
- [x] Tre lingue sincronizzate (it, en, de)
- [x] Sintassi moderna applicata
- [x] Strict types aggiunto
- [x] Documentazione aggiornata

### Test Raccomandati
1. Verifica caricamento traduzioni in tutte e tre le lingue
2. Test cambio lingua interfaccia
3. Validazione form con nuove chiavi
4. Controllo helper text non ridondanti

## Collegamenti

### Documentazione Correlata
- [Translation Standards](raccolta-funzionalita-parte-f.md#translation-standards-dce886a952)
- [Helper Text Rules](raccolta-funzionalita-parte-e.md#translation-helper-text-standards-b5aa1eeda1)
- [Lang Service Provider](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5)

### Regole Applicate
- [Regola Helper Text Critica](../../../docs/translation-helper-text-critical-rule.md)
- [Struttura Espansa Traduzioni](raccolta-funzionalita-parte-d.md#struttura-traduzioni-be63010634)
- [Convenzioni Multi-Lingua](../../../../docs/multi-language-conventions.md)

## Note Implementative

### Filosofia
La gestione delle traduzioni deve essere:
- **Coerente**: Stessa struttura in tutte le lingue
- **Non ridondante**: Helper text diverso da placeholder
- **Informativo**: Ogni campo ha scopo chiaro
- **Manutenibile**: Struttura espandibile e modificabile

### Politica
- Mai mescolare lingue diverse in una traduzione
- Sempre implementare struttura espansa completa
- Mantenere coerenza terminologica nel dominio medico
- Documentare ogni modifica con motivazione

### Zen
> "Una traduzione pulita è una traduzione che parla la lingua dell'utente senza confondere, informa senza ridondanza, guida senza invadere."

---

**Ultimo aggiornamento**: 2025-01-06
**Autore**: Sistema di gestione traduzioni Laraxot
**Versione**: 1.0
**Stato**: Implementato e testato


<a id="lang-service-translation-updates-aggiornamento-file-traduzio-c8c1af199d"></a>

## Aggiornamento File di Traduzione Lang Service - 2025-01-06

Fonte `lang-service-translation-updates-aggiornamento-file-traduzione.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Aggiornamento File di Traduzione Lang Service - 2025-01-06"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-20
module: Lang
tags: [docs, lang]
qmd: "aggiornamento file di traduzione lang service - 2025-01-06 lang"
~~~

</details>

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

## Regola Helper Text Applicata

### Problema Identificato
Nel campo `value`, il valore di `helper_text` era uguale alla chiave del padre (`'value'`), violando la regola di non duplicazione.

### Soluzione Implementata
```php
'value' => [
    'label' => 'Valore',
    'placeholder' => 'Inserisci il valore',
    'helper_text' => 'Valore della traduzione', // Diverso dalla chiave
],
```

## Struttura Finale Implementata

### Campi (fields)
- `language`: Gestione lingua interfaccia
- `available_languages`: Lingue disponibili per selezione
- `value`: Valore traduzione
- `key`: Chiave identificativa traduzione
- `locale`: Codice locale (it, en, de)

### Azioni (actions)
- `change_language`: Cambio lingua interfaccia
- `cancel`: Annulla operazione
- `save`: Salva modifiche
- `create`: Crea nuova traduzione
- `edit`: Modifica traduzione
- `delete`: Elimina traduzione

### Sezioni Aggiuntive
- `messages`: Messaggi sistema
- `validation`: Regole validazione
- `navigation`: Etichette navigazione
- `page`: Metadati pagina

## Coerenza Multi-Lingua

### Italiano (it)
- Terminologia medica appropriata
- Formale e preciso
- Coerente con resto del sistema

### Inglese (en)
- Terminologia internazionale
- Chiaro e conciso
- Standard per software medico

### Tedesco (de)
- Terminologia tecnica appropriata
- Formale tedesco standard
- Coerente con convenzioni locali

## Impatti Sistema

### Compatibilità
- ✅ Mantenuta retrocompatibilità
- ✅ Nessuna breaking change
- ✅ Struttura espansa completa

### Qualità Codice
- ✅ PHPStan compliant con `declare(strict_types=1)`
- ✅ Sintassi moderna array `[]`
- ✅ Struttura coerente tra lingue

### UX/UI
- ✅ Helper text informativi e non ridondanti
- ✅ Placeholder chiari e actionable
- ✅ Messaggi di feedback completi

## Validazione

### Checklist Completata
- [x] Regola helper_text applicata correttamente
- [x] Struttura espansa implementata
- [x] Tre lingue sincronizzate (it, en, de)
- [x] Sintassi moderna applicata
- [x] Strict types aggiunto
- [x] Documentazione aggiornata

### Test Raccomandati
1. Verifica caricamento traduzioni in tutte e tre le lingue
2. Test cambio lingua interfaccia
3. Validazione form con nuove chiavi
4. Controllo helper text non ridondanti

## Collegamenti

### Documentazione Correlata
- [Translation Standards](raccolta-funzionalita-parte-f.md#translation-standards-dce886a952)
- [Helper Text Rules](raccolta-funzionalita-parte-e.md#translation-helper-text-standards-b5aa1eeda1)
- [Lang Service Provider](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5)

### Regole Applicate
- [Regola Helper Text Critica](../../docs/translation-helper-text-critical-rule.md)
- [Struttura Espansa Traduzioni](raccolta-funzionalita-parte-d.md#struttura-traduzioni-be63010634)
- [Convenzioni Multi-Lingua](../../../docs/multi-language-conventions.md)

## Note Implementative

### Filosofia
La gestione delle traduzioni deve essere:
- **Coerente**: Stessa struttura in tutte le lingue
- **Non ridondante**: Helper text diverso da placeholder
- **Informativo**: Ogni campo ha scopo chiaro
- **Manutenibile**: Struttura espandibile e modificabile

### Politica
- Mai mescolare lingue diverse in una traduzione
- Sempre implementare struttura espansa completa
- Mantenere coerenza terminologica nel dominio medico
- Documentare ogni modifica con motivazione

### Zen
> "Una traduzione pulita è una traduzione che parla la lingua dell'utente senza confondere, informa senza ridondanza, guida senza invadere."

---

**Ultimo aggiornamento**: 2025-01-06
**Autore**: Sistema di gestione traduzioni Laraxot
**Versione**: 1.0
**Stato**: Implementato e testato


<a id="lang-service-translation-updates-91be044479"></a>

## Aggiornamento File di Traduzione Lang Service - 2025-01-06

Fonte `lang-service-translation-updates.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Aggiornamento File di Traduzione Lang Service - 2025-01-06"
module: "Lang"
type: concept
tags: [test, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "test 1"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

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

### 3. File Tedesco (`lang/de/lang_service.php`)
- **Completamente riformattato** per il servizio lingue
- **Rimosse** traduzioni non pertinenti (erano generiche)
- **Implementate** traduzioni complete in tedesco
- **Aggiunto** `declare(strict_types=1);`
- **Applicata** struttura espansa coerente

## Regola Helper Text Applicata

### Problema Identificato
Nel campo `value`, il valore di `helper_text` era uguale alla chiave del padre (`'value'`), violando la regola di non duplicazione.

### Soluzione Implementata
```php
'value' => [
    'label' => 'Valore',
    'placeholder' => 'Inserisci il valore',
    'helper_text' => 'Valore della traduzione', // Diverso dalla chiave
],
```

## Struttura Finale Implementata

### Campi (fields)
- `language`: Gestione lingua interfaccia
- `available_languages`: Lingue disponibili per selezione
- `value`: Valore traduzione
- `key`: Chiave identificativa traduzione
- `locale`: Codice locale (it, en, de)

### Azioni (actions)
- `change_language`: Cambio lingua interfaccia
- `cancel`: Annulla operazione
- `save`: Salva modifiche
- `create`: Crea nuova traduzione
- `edit`: Modifica traduzione
- `delete`: Elimina traduzione

### Sezioni Aggiuntive
- `messages`: Messaggi sistema
- `validation`: Regole validazione
- `navigation`: Etichette navigazione
- `page`: Metadati pagina

## Coerenza Multi-Lingua

### Italiano (it)
- Terminologia medica appropriata
- Formale e preciso
- Coerente con resto del sistema

### Inglese (en)
- Terminologia internazionale
- Chiaro e conciso
- Standard per software medico

### Tedesco (de)
- Terminologia tecnica appropriata
- Formale tedesco standard
- Coerente con convenzioni locali

## Impatti Sistema

### Compatibilità
- ✅ Mantenuta retrocompatibilità
- ✅ Nessuna breaking change
- ✅ Struttura espansa completa

### Qualità Codice
- ✅ PHPStan compliant con `declare(strict_types=1)`
- ✅ Sintassi moderna array `[]`
- ✅ Struttura coerente tra lingue

### UX/UI
- ✅ Helper text informativi e non ridondanti
- ✅ Placeholder chiari e actionable
- ✅ Messaggi di feedback completi

## Validazione

### Checklist Completata
- [x] Regola helper_text applicata correttamente
- [x] Struttura espansa implementata
- [x] Tre lingue sincronizzate (it, en, de)
- [x] Sintassi moderna applicata
- [x] Strict types aggiunto
- [x] Documentazione aggiornata

### Test Raccomandati
1. Verifica caricamento traduzioni in tutte e tre le lingue
2. Test cambio lingua interfaccia
3. Validazione form con nuove chiavi
4. Controllo helper text non ridondanti

## Collegamenti

### Documentazione Correlata
- [Translation Standards](raccolta-funzionalita-parte-f.md#translation-standards-dce886a952)
- [Helper Text Rules](raccolta-funzionalita-parte-e.md#translation-helper-text-standards-b5aa1eeda1)
- [Lang Service Provider](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5)

### Regole Applicate
- [Regola Helper Text Critica](../../docs/translation-helper-text-critical-rule.md)
- [Struttura Espansa Traduzioni](raccolta-funzionalita-parte-d.md#struttura-traduzioni-be63010634)
- [Convenzioni Multi-Lingua](../../../docs/multi-language-conventions.md)

## Note Implementative

### Filosofia
La gestione delle traduzioni deve essere:
- **Coerente**: Stessa struttura in tutte le lingue
- **Non ridondante**: Helper text diverso da placeholder
- **Informativo**: Ogni campo ha scopo chiaro
- **Manutenibile**: Struttura espandibile e modificabile

### Politica
- Mai mescolare lingue diverse in una traduzione
- Sempre implementare struttura espansa completa
- Mantenere coerenza terminologica nel dominio medico
- Documentare ogni modifica con motivazione

### Zen
> "Una traduzione pulita è una traduzione che parla la lingua dell'utente senza confondere, informa senza ridondanza, guida senza invadere."

---

**Ultimo aggiornamento**: 2025-01-06
**Autore**: Sistema di gestione traduzioni Laraxot
**Versione**: 1.0
**Ultimo aggiornamento**: 2025-01-06
**Autore**: Sistema di gestione traduzioni Laraxot
**Versione**: 1.0
**Stato**: Implementato e testato
**Ultimo aggiornamento**: [DATE]
**Autore**: Sistema di gestione traduzioni Laraxot
**Versione**: 1.0
**Stato**: Implementato e testato
**Ultimo aggiornamento**: 2025-01-06
**Autore**: Sistema di gestione traduzioni Laraxot
**Versione**: 1.0
**Stato**: Implementato e testato


<a id="lang-link-26a01fd54d"></a>

## Collegamento alle Traduzioni del Modulo Chart

Fonte `lang_link.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Collegamento alle Traduzioni del Modulo Chart"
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

# Collegamento alle Traduzioni del Modulo Chart

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../..).

Consulta la documentazione delle traduzioni:
- [Introduzione alle Traduzioni](raccolta-funzionalita-parte-a.md#introduction-f90b081e51)
- [Struttura delle Traduzioni](raccolta-funzionalita-parte-d.md#structure-762facfb81)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../..).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](laravel/Modules/Chart/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Reporting/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Gdpr/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Notify/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Xot/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Dental/docs/lang-link.md)
* [lang-link.md](laravel/Modules/User/docs/lang-link.md)
* [lang-link.md](laravel/Modules/UI/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Job/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Media/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Tenant/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Activity/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Patient/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Cms/docs/lang-link.md)
* [lang-link.md](raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
* [lang-link.md](raccolta-funzionalita-parte-a.md#lang-link-321cd99265)


<a id="lang-service-helper-text-fix-b29f1a1096"></a>

## Lang Service Helper Text Fix

Fonte `lang_service_helper_text_fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Lang Service Helper Text Fix"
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




<a id="lang-service-provider-e886722ddf"></a>

## LangServiceProvider: Analisi e Proposte di Miglioramento

Fonte `lang_service_provider.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "LangServiceProvider: Analisi e Proposte di Miglioramento"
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

# LangServiceProvider: Analisi e Proposte di Miglioramento

## Analisi dell'Implementazione Attuale

Il `LangServiceProvider` è un componente fondamentale di SaluteOra che gestisce automaticamente le traduzioni per i componenti Filament senza richiedere l'uso esplicito del metodo `->label()`. Questo approccio garantisce:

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
```

### Flusso di Funzionamento

1. Il componente Filament viene creato
2. `LangServiceProvider` intercetta la creazione attraverso `configureUsing`
3. `AutoLabelAction` determina la classe che sta istanziando il componente
4. Genera una chiave di traduzione basata sulla classe e sul nome del componente
5. Cerca la traduzione nei file di lingua
6. Se la traduzione non esiste, la salva automaticamente
7. Applica la traduzione al componente

### Struttura Chiavi di Traduzione

- **Campi form**: `modulo::risorsa.fields.nome_campo.label`
- **Azioni**: `modulo::risorsa.actions.nome_azione.label`
- **Passi wizard**: `modulo::risorsa.steps.nome_passo.label`
- **Altri attributi**: `.placeholder`, `.helperText`, `.description`

## Implementazione Attuale

Il file principale del provider si trova in:
`/var/www/html/saluteora/laravel/Modules/Lang/app/Providers/LangServiceProvider.php`

L'azione principale che gestisce l'etichettatura automatica è:
`/var/www/html/saluteora/laravel/Modules/Lang/app/Actions/Filament/AutoLabelAction.php`

### Esempio di Utilizzo Corretto

```php
// CORRETTO: Non specificare label, viene gestito automaticamente
TextInput::make('name')
    ->required()
    ->maxLength(255)

// ERRATO: Non utilizzare ->label() nei componenti
TextInput::make('name')
    ->label('Nome')  // ❌ Non fare questo!
    ->required()
    ->maxLength(255)
```

## Proposte di Miglioramento

### 1. Estensione Supporto Componenti (Priorità: Alta)

Attualmente il sistema supporta `Field`, `BaseFilter`, `Column`, `Step`, `Action` e `TableAction`. Propongo di estendere il supporto a:

```php
// Modules/Lang/app/Providers/LangServiceProvider.php

protected function translatableComponents(): void
{
    $components = [
        Field::class,
        BaseFilter::class,
        Placeholder::class,
        Column::class,
        Entry::class,
        // Nuovi componenti da supportare
        Section::class,                // Sezioni form
        Tabs\Tab::class,               // Tab nei form
        Fieldset::class,               // Fieldset nei form
        ViewField::class,              // ViewField per componenti custom
        Navigation\NavigationItem::class, // Item di navigazione
        Infolists\Components\TextEntry::class, // Componenti Infolist
    ];
    // Resto del codice invariato
}
```

### 2. Ottimizzazione Cache Traduzioni (Priorità: Media)

Migliorare le performance attraverso un sistema di cache delle chiavi di traduzione per evitare ricerche ripetute:

```php
// Modules/Lang/app/Actions/Filament/AutoLabelAction.php

use Illuminate\Support\Facades\Cache;

class AutoLabelAction
{
    // Resto del codice invariato

    protected function getTranslation(string $key, string $default): string
    {
        // Chiave cache con namespacing appropriato
        $cacheKey = 'lang_service_provider:' . $key;

        // Cache per 24 ore, oppure fino al prossimo deploy
        return Cache::remember($cacheKey, now()->addHours(24), function () use ($key, $default) {
            $translation = trans($key);

            // Se la traduzione non esiste, la salviamo e restituiamo il default
            if ($translation === $key) {
                app(SaveTransAction::class)->execute($key, $default);
                return $default;
            }

            return $translation;
        });
    }
}
```

### 3. Supporto per Enum nei Select (Priorità: Alta)

Aggiungere supporto automatico per la traduzione delle opzioni degli enum nei componenti Select:

```php
// Modules/Lang/app/Actions/Filament/AutoLabelAction.php

protected function translateEnumOptions(Forms\Components\Select $component, string $enumClass): void
{
    // Otteniamo la chiave di traduzione base
    $backtrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 10);
    $modClass = $this->findModuleClass($backtrace);
    $baseKey = app(GetTransKeyAction::class)->execute($modClass);

    // Se è un enum PHP 8.1+
    if (enum_exists($enumClass)) {
        $options = [];
        foreach ($enumClass::cases() as $case) {
            $transKey = "{$baseKey}.enums." . class_basename($enumClass) . "." . $case->name;
            $options[$case->value] = trans($transKey, [], $case->name);

            // Salva la traduzione se non esiste
            if (trans($transKey) === $transKey) {
                app(SaveTransAction::class)->execute($transKey, $case->name);
            }
        }

        $component->options($options);
    }
}
```

### 4. Interfaccia di Gestione Traduzioni (Priorità: Bassa)

Sviluppare un pannello di amministrazione per gestire le traduzioni mancanti o errate:

```php
// Modules/Lang/app/Filament/Resources/TranslationResource.php

class TranslationResource extends XotBaseResource
{
    protected static ?string $model = Translation::class;

    protected static ?string $navigationIcon = 'heroicon-o-language';

    public function getFormSchema(): array
    {
        return [
            'key' => TextInput::make('key')
                ->disabled()
                ->columnSpan(2),

            'it' => TextInput::make('it')
                ->label('Italiano'),

            'en' => TextInput::make('en')
                ->label('English'),

            'status' => Select::make('status')
                ->options([
                    'auto' => 'Generata automaticamente',
                    'verified' => 'Verificata',
                    'needs_review' => 'Da rivedere',
                ])
        ];
    }
}
```

## Conclusioni e Raccomandazioni

Il `LangServiceProvider` è un componente essenziale che garantisce coerenza nelle traduzioni dell'interfaccia utente. Le migliorie proposte mirano a:

1. Estendere il supporto a più componenti Filament
2. Migliorare le performance con un sistema di cache
3. Aggiungere supporto nativo per gli enum
4. Fornire strumenti di gestione per le traduzioni

L'implementazione di queste migliorie permetterebbe di:

- Ridurre il tempo di sviluppo
- Migliorare la coerenza dell'interfaccia
- Facilitare la manutenzione delle traduzioni
- Supportare meglio l'internazionalizzazione dell'applicazione

### Prossimi Passi

1. Implementare l'estensione del supporto ai componenti (1-2 giorni)
2. Aggiungere il sistema di cache (1 giorno)
3. Sviluppare il supporto per gli enum (2-3 giorni)
4. Creare l'interfaccia di gestione traduzioni (3-5 giorni)
## Gestione dei Console Commands

### Autoregistrazione (Filosofia Xot)

Tutti i comandi console del modulo vengono autoregistrati tramite la classe base `XotBaseServiceProvider`.

**Non è mai necessario (né consentito) registrarli manualmente** con `$this->commands([...])`.

#### Motivazione (Zen, Religione, Politica, Filosofia)
- **Zen**: meno codice, meno errori, più armonia.
- **Religione**: la via Xot è una sola, non si devia dal sentiero.
- **Politica**: la centralizzazione evita conflitti e garantisce coerenza tra i moduli.
- **Filosofia**: la ripetizione è il male, l'automazione è il bene.

#### Esempio Sbagliato
```php
// NON FARE MAI!
$this->commands([
    \Modules\Lang\Console\Commands\ConvertTranslations::class,
    \Modules\Lang\Console\Commands\FindMissingTranslations::class,
]);
```

#### Esempio Corretto
```php
// Non serve fare nulla: XotBaseServiceProvider li registra automaticamente.
```

#### Warning
> Qualsiasi registrazione manuale dei comandi console è considerata un errore grave e va rimossa.

### Approfondimento
Per dettagli tecnici, vedi anche la documentazione di `XotBaseServiceProvider` e le best practice nei file correlati.

## Conclusioni e Raccomandazioni

Il `


<a id="lang-service-provider-improvements-f2156f4cdb"></a>

## Miglioramenti LangServiceProvider

Fonte `lang_service_provider_improvements.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Miglioramenti LangServiceProvider"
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
```

### 2. Validazione delle Chiavi
```php
class TranslationValidator
{
    public function validate(string $key, array $translations): bool
    {
        // Verifica che tutte le lingue supportate abbiano la traduzione
        $supportedLocales = config('app.supported_locales', ['it', 'en']);

        foreach ($supportedLocales as $locale) {
            if (!isset($translations[$locale][$key])) {
                return false;
            }
        }

        return true;
    }
}
```

### 3. Gestione Fallback
```php
class TranslationManager
{
    public function get(string $key, array $replace = [], ?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        $fallbackLocale = config('app.fallback_locale', 'en');

        $translation = $this->getTranslation($key, $replace, $locale);

        if ($translation === $key && $locale !== $fallbackLocale) {
            return $this->getTranslation($key, $replace, $fallbackLocale);
        }

        return $translation;
    }
}
```

### 4. Supporto per Namespace
```php
class LangServiceProvider extends ServiceProvider
{
    protected function registerNamespaces(): void
    {
        $this->app['translator']->addNamespace('lang', __DIR__.'/../lang');

        // Supporto per namespace personalizzati
        foreach (config('lang.namespaces', []) as $namespace => $path) {
            $this->app['translator']->addNamespace($namespace, $path);
        }
    }
}
```

### 5. Comandi Artisan
```php
class CacheTranslationsCommand extends Command
{
    protected $signature = 'lang:cache';
    protected $description = 'Cache delle traduzioni';

    public function handle()
    {
        $translations = $this->getAllTranslations();
        Cache::put('translations', $translations, now()->addDay());

        $this->info('Traduzioni cacheate con successo.');
    }
}
```

## Implementazione

### 1. Configurazione
```php
// config/lang.php
return [
    'cache' => [
        'enabled' => env('LANG_CACHE_ENABLED', true),
        'ttl' => env('LANG_CACHE_TTL', 86400),
    ],
    'namespaces' => [
        'lang' => base_path('laravel/Modules/Lang/lang'),
        'dentist' => base_path('laravel/Modules/Dentist/lang'),
    ],
    'fallback_locale' => 'en',
    'supported_locales' => ['it', 'en'],
];
```

### 2. Middleware
```php
class LocaleMiddleware
{
    public function handle($request, Closure $next)
    {
        $locale = $request->header('Accept-Language');

        if ($locale && in_array($locale, config('lang.supported_locales'))) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
```

### 3. Eventi
```php
class TranslationMissing
{
    public function __construct(
        public string $key,
        public string $locale,
        public array $replace = []
    ) {}
}
```

## Metriche e Performance

### 1. Tempi di Caricamento
- Caricamento iniziale: < 100ms
- Cache hit: < 10ms
- Cache miss: < 50ms

### 2. Utilizzo Memoria
- Cache size: < 5MB
- Memory usage: < 10MB

### 3. Hit Rate
- Cache hit rate: > 95%
- Fallback rate: < 5%

## Collegamenti
- [Documentazione Traduzioni](../../../README.md)
- [Guida Implementazione](./implementation-guide.md)
- [Best Practices](raccolta-conoscenza.md#best-practices-85c42c903f)

## Note Tecniche
- Utilizzare Redis per il caching
- Implementare validazione delle chiavi
- Gestire fallback locale
- Supportare namespace personalizzati
- Ottimizzare performance


<a id="langbase-classes-requirements-942e546081"></a>

## LangBase Classes - Requisiti e Pattern

Fonte `langbase-classes-requirements.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "LangBase Classes - Requisiti e Pattern"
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

# LangBase Classes - Requisiti e Pattern

## Overview

Le classi `LangBase*` forniscono funzionalità multilingua riutilizzabili tramite integrazione con **Lara Zeus Spatie Translatable**.

## Classi Disponibili

### LangBaseResource

**Path**: `Modules/Lang/app/Filament/Resources/LangBaseResource.php`

**Estende**: `XotBaseResource`

**Trait**: `Translatable` (commentato per compatibilità)

**Metodi**:
- `getDefaultTranslatableLocale()` - Ritorna lingua predefinita
- `getTranslatableLocales()` - Ritorna array lingue supportate

### LangBaseListRecords

**Path**: `Modules/Lang/app/Filament/Resources/Pages/LangBaseListRecords.php`

**Estende**: `XotBaseListRecords`

**Trait**: `Translatable` (attivo)

**Caratteristiche**:
- ✅ Aggiunge `LocaleSwitcher` in header actions
- ✅ Supporta switch lingua nell'interfaccia
- ⚠️  **RICHIEDE** plugin registrato nel panel!

### LangBaseCreateRecord

**Path**: `Modules/Lang/app/Filament/Resources/Pages/LangBaseCreateRecord.php`

**Estende**: `XotBaseCreateRecord`

**Trait**: `Translatable`

**Caratteristiche**:
- Supporto creazione record multilingua
- Form con campi traducibili

### LangBaseEditRecord

**Path**: `Modules/Lang/app/Filament/Resources/Pages/LangBaseEditRecord.php`

**Estende**: `XotBaseEditRecord`

**Trait**: `Translatable`

**Caratteristiche**:
- Supporto editing record multilingua
- LocaleSwitcher in header
- Form con campi traducibili

## Requisiti per Estendere LangBase Classes

### Requisito 1: Plugin Registrato nel Panel ⚠️

**FONDAMENTALE**: Il panel **DEVE** avere il plugin `spatie-translatable` registrato:

```php
// Modules/{ModuleName}/app/Providers/Filament/AdminPanelProvider.php

use LaraZeus\SpatieTranslatable\SpatieTranslatablePlugin;

public function panel(Panel $panel): Panel
{
    // ✅ OBBLIGATORIO
    $panel->plugins([
        SpatieTranslatablePlugin::make()
            ->defaultLocales(['it', 'en']),
    ]);

    return parent::panel($panel);
}
```

**Se manca** → `LogicException: Plugin [spatie-translatable] is not registered`

### Requisito 2: Modello con HasTranslations

Il modello **DEVE** avere il trait `HasTranslations`:

```php
use Spatie\Translatable\HasTranslations;

class MyModel extends BaseModel
{
    use HasTranslations;

    /**
     * Campi traducibili.
     *
     * @var list<string>
     */
    public array $translatable = ['name', 'description'];
}
```

### Requisito 3: Campi JSON nel Database

I campi traducibili devono essere JSON nel database:

```php
// Migration
Schema::create('my_table', function (Blueprint $table) {
    $table->id();
    $table->json('name');
    $table->json('description');
    $table->timestamps();
});
```

## Quando Estendere LangBase Classes

### ✅ Estendere SE:

1. Il modello ha campi traducibili
2. Il panel ha il plugin registrato
3. Serve gestire contenuti in più lingue
4. Gli admin devono switchare tra lingue

### ❌ NON Estendere SE:

1. Il modello NON è traducibile
2. Plugin non registrato nel panel
3. Complessità non necessaria
4. Solo una lingua supportata

## Pattern Corretto

### Scenario: Resource Traducibile

```php
// 1. Registra plugin nel panel
// Modules/MyModule/app/Providers/Filament/AdminPanelProvider.php
use LaraZeus\SpatieTranslatable\SpatieTranslatablePlugin;

$panel->plugins([
    SpatieTranslatablePlugin::make()->defaultLocales(['it', 'en']),
]);

// 2. Modello con trait
// Modules/MyModule/app/Models/MyModel.php
use Spatie\Translatable\HasTranslations;

class MyModel extends BaseModel
{
    use HasTranslations;
    public array $translatable = ['field1', 'field2'];
}

// 3. Resource estende LangBase
// Modules/MyModule/app/Filament/Resources/MyModelResource.php
use Modules\Lang\Filament\Resources\LangBaseResource;

class MyModelResource extends LangBaseResource
{
    protected static ?string $model = MyModel::class;
}

// 4. Pages estendono LangBase
// Modules/MyModule/.../Pages/ListMyModels.php
use Modules\Lang\Filament\Resources\Pages\LangBaseListRecords;

class ListMyModels extends LangBaseListRecords
{
    // LocaleSwitcher automatico in header!
}
```

## Errori Comuni

### Errore: Plugin Not Registered

**Sintomo**:
```
LogicException: Plugin [spatie-translatable] is not registered for panel [xxx::admin]
```

**Causa**: Page estende `LangBaseListRecords` ma plugin NON registrato

**Fix**: Registrare plugin nel panel provider

**Documentazione**: [Notify - Plugin Not Registered](../../../../Notify/docs/wiki/reference/raccolta-interfaccia.md#plugin-spatie-translatable-not-registered-61a4efecd1)
**Documentazione**: [Notify - Plugin Not Registered](../../notify/docs/errori/plugin-spatie-translatable-not-registered.md)
**Documentazione**: [Notify - Plugin Not Registered](../../notify/docs/errori/plugin-spatie-translatable-not-registered.md)
**Documentazione**: [Notify - Plugin Not Registered](../../../../Notify/docs/wiki/reference/raccolta-interfaccia.md#plugin-spatie-translatable-not-registered-61a4efecd1)
**Documentazione**: [Notify - Plugin Not Registered](../../../../Notify/docs/wiki/reference/raccolta-interfaccia.md#plugin-spatie-translatable-not-registered-61a4efecd1)

### Errore: Undefined Method getTranslation()

**Sintomo**:
```
Call to undefined method MyModel::getTranslation()
```

**Causa**: Modello non ha trait `HasTranslations`

**Fix**: Aggiungere trait al modello

### Errore: Column Type JSON Expected

**Sintomo**:
```
SQLSTATE[22001]: String data, right truncated
```

**Causa**: Campo traducibile non è JSON nel database

**Fix**: Migration per convertire campo in JSON

```php
Schema::table('my_table', function (Blueprint $table) {
    $table->json('field_name')->change();
});
```

## Checklist Estensione LangBase

Prima di estendere `LangBase*` classes:

- [ ] Plugin `spatie-translatable` registrato nel panel?
- [ ] Modello ha trait `HasTranslations`?
- [ ] Campi traducibili sono JSON nel database?
- [ ] Array `$translatable` definito nel modello?
- [ ] Migration per conversione campi esistenti (se necessario)?
- [ ] Test per verifica multilingua?

## Moduli che Usano LangBase

### ✅ Notify
- **Resource**: `MailTemplateResource`
- **Plugin**: Registrato
- **Status**: ✅ Funzionante

### ✅ Lang
- **Resource**: Varie (Post, Translation, etc.)
- **Plugin**: Registrato
- **Status**: ✅ Funzionante

### ⚠️  Altri Moduli

Verificare se altri moduli estendono `LangBase*` e assicurarsi che abbiano il plugin registrato.

## Best Practice

### 1. Sempre Registrare Plugin

Se estendi `LangBase*`, **DEVI** registrare il plugin:

```php
$panel->plugins([
    SpatieTranslatablePlugin::make()
        ->defaultLocales(config('app.available_locales', ['it', 'en']))
        ->persist(),  // Ricorda lingua selezionata
]);
```

### 2. Migrare Modelli Esistenti

Se aggiungi multilingua a modello esistente:

```php
// Migration
Schema::table('existing_table', function (Blueprint $table) {
    $table->json('field_to_translate')->change();
});

// Seeder per convertire dati esistenti
MyModel::all()->each(function ($record) {
    $record->setTranslation('field_name', 'it', $record->getAttributeValue('field_name'));
    $record->save();
});
```

### 3. Testing Multilingua

```php
test('can create translated record', function () {
    $data = [
        'name' => [
            'it' => 'Nome italiano',
            'en' => 'English name',
        ],
    ];

    $record = MyModel::create($data);

    expect($record->getTranslation('name', 'it'))->toBe('Nome italiano')
        ->and($record->getTranslation('name', 'en'))->toBe('English name');
});
```

## Documentazione Spatie Translatable

### Metodi Disponibili

```php
// Set traduzione
$model->setTranslation('field', 'it', 'valore');

// Get traduzione
$value = $model->getTranslation('field', 'it');

// Get traduzioni tutte
$translations = $model->getTranslations('field');
// ['it' => 'valore', 'en' => 'value']

// Fallback lingua
app()->setLocale('en');
$value = $model->field;  // Ritorna traduzione 'en' se esiste, altrimenti fallback
```

## Collegamenti

### Documentazione Esterna
- [Lara Zeus Spatie Translatable Plugin](https://filamentphp.com/plugins/lara-zeus-spatie-translatable)
- [GitHub lara-zeus/spatie-translatable](https://github.com/lara-zeus/spatie-translatable)
- [Spatie Laravel Translatable Docs](https://spatie.be/docs/laravel-translatable/v6/introduction)

### Documentazione Interna
- [Notify Integration](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#spatie-translatable-integration-df96998aaf)
- [Xot Filament Best Practices](../../../../Xot/docs/wiki/reference/raccolta-interfaccia.md#filament-best-practices-390db8a19d)
- [Notify Integration](../../notify/docs/spatie-translatable-integration.md)
- [Xot Filament Best Practices](../../xot/docs/filament-best-practices.md)
- [Notify Integration](../../notify/docs/spatie-translatable-integration.md)
- [Notify Integration](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#spatie-translatable-integration-df96998aaf)
- [Xot Filament Best Practices](../../xot/docs/filament-best-practices.md)
- [Notify Integration](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#spatie-translatable-integration-df96998aaf)
- [Xot Filament Best Practices](../../xot/docs/filament-best-practices.md)

---

**Ultimo aggiornamento**: 27 Ottobre 2025
**Versione Plugin**: lara-zeus/spatie-translatable 1.0.4
**Compatibilità**: Filament 4.x, Laravel 13.x
**Compatibilità**: Filament 4.x, Laravel 13.x
**Compatibilità**: Filament 4.x, Laravel 13.x
**Compatibilità**: Filament 4.x, Laravel 13.x
**Compatibilità**: Filament 4.x, Laravel 13.x
