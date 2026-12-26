---
title: "Lang · Conoscenza"
type: reference
qmd: "Lang Conoscenza indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Lang · Conoscenza

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Guida all'Implementazione di mcamara/laravel-localization](#mcamara-implementation-guide-652f85fd0e) · `MCAMARA_IMPLEMENTATION_GUIDE.md`
- [Lang Module Philosophy](#philosophy-0ecf9cd08d) · `PHILOSOPHY.md`
- [QUICK REFERENCE](#quick-reference-8d7c914644) · `QUICK_REFERENCE.md`
- [📚 **API Reference Modulo Lang - Laraxot**](#api-reference-2cd4e8db51) · `api-reference.md`
- [Convenzioni per i Link nella Documentazione](#documentation-link-conventions-8cf755ace7) · `best-practices/documentation-link-conventions.md`
- [📚 **Best Practices Modulo Lang - Laraxot**](#best-practices-85c42c903f) · `best-practices.md`
- [Massimizzare il livello di confidenza](#confidence-guidelines-610b14ddfd) · `confidence-guidelines.md`
- [Massimizzare il livello di confidenza](#confidence-guidelines-84640a1bd6) · `confidence_guidelines.md`
- [Decision Log: Lang](#decision-log-bb8b5a454e) · `decision-log.md`
- [Laravel Folio + Volt - Best Practices and Patterns Analysis](#folio-volt-best-practices-c484da2994) · `folio-volt-best-practices.md`
- [Guida Migrazione Step By Step](#guida-migrazione-step-by-step-43b16640f8) · `guida-migrazione-step-by-step.md`
- [LaravelLocalization - Best Practices](#laravel-localization-best-practices-98c1bc6366) · `laravel-localization-best-practices.md`
- [laravel-localization complete guide](#laravel-localization-complete-guide-f46e1aaa1a) · `laravel-localization-complete-guide.md`
- [mcamara/laravel-localization: Riferimento per moduli e temi](#laravel-localization-mcaa-reference-4c94deef99) · `laravel-localization-mcaa-reference.md`
- [mcamara/laravel-localization: Riferimento per moduli e temi](#laravel-localization-mcamara-reference-05c201fef5) · `laravel-localization-mcamara-reference.md`
- [Laravel Localization Reference](#laravel-localization-reference-3725b909d0) · `laravel-localization-reference.md`
- [Untitled Concept](#concept-1a4b3dc422) · `llm-wiki/_templates/concept.md`
- [Entity Name](#entity-72908149a3) · `llm-wiki/_templates/entity.md`
- [Source Title](#source-4d9fbb52d8) · `llm-wiki/_templates/source.md`
- [Lang Module Wiki Index](#index-f8a87b09f0) · `llm-wiki/index.md`
- [Lang Activity Log](#log-83653df804) · `llm-wiki/log.md`
- [Guida all'Implementazione di mcamara/laravel-localization](#mcaa-implementation-guide-ae9366ab41) · `mcaa-implementation-guide.md`
- [Guida all'Implementazione di mcamara/laravel-localization](#mcamara-implementation-guide-95d4230a27) · `mcamara-implementation-guide.md`
- [Guida all'Implementazione di mcamara/laravel-localization](#mcamara-implementation-guide-68abe535e1) · `mcamara_implementation_guide.md`
- [PDF Translation Guide - HTML2PDF Integration](#pdf-translation-guide-5c3ddd2b9f) · `pdf-translation-guide.md`
- [Lang Module: Philosophy, Purpose, and Design Principles](#philosophy-7b0270b522) · `philosophy.md`
- [Guida Rapida alle Traduzioni](#quick-reference-7a96d9dba8) · `quick-reference.md`
- [quick reference](#quick-reference-d2c5796066) · `quick_reference.md`
- [Best Practices per Laravel Translatable](#best-practices-2b23114b31) · `translatable/best-practices.md`
- [Best Practices per le Chiavi di Traduzione](#translation-keys-best-practices-beb0767b93) · `translation-keys-best-practices.md`
- [Guida Completa alla Validazione delle Traduzioni -  nome progetto](#translation-validation-complete-guide-130851cc87) · `translation-validation-complete-guide.md`
- [google_translate](#google-translate-814b9ceae3) · `wiki/_integration/google-translate.md`
- [links](#links-d20e9ab39b) · `wiki/_integration/links.md`
- [links01](#links01-206027e721) · `wiki/_integration/links01.md`

<a id="mcamara-implementation-guide-652f85fd0e"></a>

## Guida all'Implementazione di mcamara/laravel-localization

Fonte `MCAMARA_IMPLEMENTATION_GUIDE.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Guida all'Implementazione di mcamara/laravel-localization"
module: "Lang"
type: how-to
tags: [git, conflicts, resolution, summary]
created: 2026-07-14
updated: 2026-07-14
qmd: "git conflicts resolution summary"
related:
  - "./italian-text-refined-audit-report.md"
status: superseded
superseded_by: wiki/integrations/_da-riconciliare/mcamara-implementation-guide.md
~~~

</details>

# Guida all'Implementazione di mcamara/laravel-localization

## Indice
1. [Panoramica](#panoramica)
2. [Installazione](#installazione)
3. [Configurazione](#configurazione)
4. [Gestione delle Route](#gestione-delle-route)
5. [Interruttore di Lingua](#interruttore-di-lingua)
6. [Traduzione delle Route](#traduzione-delle-route)
7. [Gestione della Cache](#gestione-della-cache)
8. [Risoluzione dei Problemi](#risoluzione-dei-problemi)
9. [Best Practice](#best-practice)

## Panoramica

Il pacchetto `mcamara/laravel-localization` fornisce un sistema completo per la gestione della localizzazione in Laravel, con particolare attenzione alla traduzione delle route e alla gestione delle lingue.

## Installazione

1. Installa il pacchetto tramite Composer:
   ```bash
   composer require mcamara/laravel-localization
   ```

2. Pubblica i file di configurazione:
   ```bash
   php artisan vendor:publish --provider="Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider"
   ```

3. Registra i middleware in `app/Http/Kernel.php`:
   ```php
   protected $middleware = [
       // ...
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
       \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
   ];
   ```

## Configurazione

Modifica `config/laravellocalization.php` per definire le lingue supportate:

```php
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

// Nascondi la lingua predefinita nell'URL
'hideDefaultLocaleInURL' => true,
```

## Gestione delle Route

Raggruppa le tue route web con il prefisso della lingua:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect']
], function () {
    // Le tue route qui
    Route::get('/', [HomeController::class, 'index'])->name('home');
});
```

## Interruttore di Lingua

Aggiungi un selettore di lingua alla tua vista:

```blade
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <a rel="alternate" hreflang="{{ $localeCode }}"
       href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
       class="{{ $localeCode === app()->getLocale() ? 'active' : '' }}">
        {{ strtoupper($localeCode) }}
    </a>
@endforeach
```

## Traduzione delle Route

1. Attiva il middleware `localize` nel gruppo di route:
   ```php
   'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localize']
   ```

2. Crea i file di traduzione per le route in `resources/lang/{locale}/routes.php`:
   ```php
   // resources/lang/it/routes.php
   return [
       'about' => 'chi-siamo',
       'contact' => 'contatti',
   ];
   ```

3. Usa le route tradotte:
   ```php
   Route::get(LaravelLocalization::transRoute('routes.about'), [AboutController::class, 'index']);
   ```

## Gestione della Cache

Per la cache delle route, utilizza i comandi dedicati:

```bash
# Cache delle route tradotte
php artisan route:trans:cache

# Pulizia della cache
php artisan route:trans:clear

# Visualizza le route tradotte
php artisan route:trans:list it
```

## Risoluzione dei Problemi

### Livewire e Route Localizzate

Per risolvere i problemi con Livewire, aggiungi nel `AppServiceProvider`:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Livewire\Livewire;

public function boot()
{
    Livewire::setUpdateRoute(function ($handle) {
        return Route::post('/livewire/update', $handle)
            ->middleware('web')
            ->prefix(LaravelLocalization::setLocale());
    });
}
```

### Route API

Per le route API, crea un gruppo separato senza middleware di localizzazione:

```php
Route::prefix('api')->group(function () {
    Route::post('/queue-check', [QueueController::class, 'check']);
});
```

## Best Practice

1. **Struttura delle Cartelle**
   - Mantieni le traduzioni in `resources/lang/{locale}/`
   - Organizza le traduzioni per modulo/funzionalità

2. **Gestione delle Chiavi**
   - Usa nomi descrittivi per le chiavi di traduzione
   - Raggruppa le chiavi correlate
   - Documenta le chiavi di traduzione

3. **Performance**
   - Abilita la cache in produzione
   - Usa `route:trans:cache` invece di `route:cache`
   - Monitora le traduzioni mancanti

4. **Manutenzione**
   - Aggiorna regolarmente il pacchetto
   - Verifica le traduzioni mancanti
   - Esegui test sulle diverse lingue

## Riferimenti

- [Documentazione Ufficiale](https://github.com/mcamara/laravel-localization)
- [Laravel Daily Tutorial](https://laraveldaily.com/lesson/multi-language-laravel/mcamara-laravel-localization)


<a id="philosophy-0ecf9cd08d"></a>

## Lang Module Philosophy

Fonte `PHILOSOPHY.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
qmd: "PHILOSOPHY"
issues: []
discussions: []
title: "Lang Module Philosophy"
module: "Lang"
type: "philosophy"
version: "1.0"
updated: "2026-09-06"
status: "stable"
~~~

</details>

# Lang Module: A Philosophy of Localization

> **The Essence**: Italiano in UI, English in code. Structured keys, zero hardcoded labels in Filament, unified translations across 20 modular subsystems.

---

## RELIGIONE (i18n Dogmas)

The Lang module enshrines five immutable principles:

### 1. The PHP File Hierarchy is Sacred

Translations live in **native PHP arrays**, not databases, not JSON. Why?

- **Immutability by revision control**: Changes to translations are Git-tracked, audited, versioned.
- **Structure scales**: Nested keys allow context: `patient.profile.name.label` is unambiguous across modules.
- **Performance**: No database round-trips. Artisan can validate file syntax before deploy.
- **Simplicity**: A translator receives `/lang/en/patient.php`, edits values, returns it. No UI needed.

**Dogma**: Each module owns its `/lang/{locale}/` directory. Central sync ensures no island translations.

### 2. Three Sacred Languages

- **it**: Italian. The default, the homeland, the lingua franca of the UI.
- **en**: English. The lingua of code comments, error logs, developer docs, fallback.
- **de**: German. The proof that the system scales beyond 2 languages.

Exactly three. No more. No less. Locales are not a kitchen sink.

### 3. Fallback Chain is Law

```
User requests 'de' → German file found? YES → return German
User requests 'de' → German file found? NO → fallback to 'en' → English file found? YES → return English
User requests 'de' → German file found? NO → English file found? NO → return KEY (last resort)
```

**Dogma**: Never return untranslated keys to users in production. Either translate completely or fallback gracefully.

### 4. Filament Labels Resolve Automatically

The **LangServiceProvider** intercepts component `make('field_name')` and resolves:

```
TextInput::make('email')
  → looks for: it/user::field.email.label
  → looks for: it/user::field.email (shorthand fallback)
  → looks for: it/field.email.label (global)
  → returns: TextInput with label auto-set
```

No `->label('Email')` cluttering component definitions. **Write once, translate once.**

### 5. Missing Keys Are Recorded, Not Ignored

When a key is requested but not found, the **TranslatorAdapter** catches it, logs it to the database via **RecordMissingTranslationAction**, and proceeds with fallback. This creates a living audit trail of what remains untranslated.

---

## FILOSOFIA (Why Lang Exists)

### The Problem Lang Solves

In a 20-module Laravel platform:

- **FixCity**: admin, geo, survey, communication, analytics, reports, settings: each with their own UI.
- **Without Lang**: Each module hardcodes labels in Blade/Filament. Translators receive Blade files. Nightmarish.
- **With Lang**: Each module contributes `/lang/it/module.php`. Translators work with PHP arrays. Sync ensures consistency.

### Why Not Native Laravel Localization?

Laravel's default localization (`resources/lang/`) is:

- **Centralized to the core app**, not module-aware.
- **Weak on structure**: `trans('messages.welcome')` doesn't scale to 500+ keys per module.
- **Silent on fallback**: Returns the key if missing, cluttering UI.
- **Not Filament-integrated**: Filament components require explicit labels.

**Lang improves by**:

1. **Module ownership**: Each module manages its translations. No central bottleneck.
2. **Hierarchical keys**: `patient.profile.name.label` is self-documenting.
3. **Audited missing keys**: Missing translations are tracked and reported.
4. **Filament hooks**: Labels auto-resolve from files, not hardcoded.
5. **File sync**: Keeps all languages in sync structurally, even if translation lags.

### The Architecture Insight

Lang is a **facade over Laravel's translator**, not a replacement. It:

- Extends `Illuminate\Translation\Translator` via **TranslatorAdapter**.
- Respects Laravel's fallback chain but adds **database audit trail**.
- Works alongside **Spatie Translatable** for model-level multi-language attributes.

Two layers:

| Layer | Tool | Use Case |
|-------|------|----------|
| **UI/System Strings** | Lang (PHP files) | "Save", "Delete", validation messages, page titles |
| **Model Attributes** | Spatie Translatable + HasTranslations | Survey title (translatable in DB), product description, patient notes |

---

## POLITICA (Supported Languages & RTL Handling)

### Configured Locales

```php
'available_locales' => ['it', 'en', 'de'],
'default_locale' => 'it',
'fallback_locale' => 'en',
```

### Language Metadata

| Locale | Name | Native | Direction | Status |
|--------|------|--------|-----------|--------|
| `it` | Italiano | Italiano | LTR | Default, complete |
| `en` | English | English | LTR | Fallback, complete |
| `de` | Deutsch | Deutsch | LTR | Complete |

### RTL Support (Future)

The architecture **prepares for RTL** (e.g., Arabic, Hebrew):

- **No hardcoded `dir="ltr"`** in UI. Direction resolves from config.
- **Flag component** (`app/View/Components/Flag.php`) is locale-aware.
- **Config structure** allows per-locale metadata (not yet enabled).

**Current state**: LTR only. RTL requires:

1. Additional locales in config: `ar`, `he`.
2. Direction metadata per locale.
3. CSS alignment flips (Tailwind handles this).
4. Testing with native speakers.

---

## SCOPO (Purpose in FixCity)

The Lang module exists to serve a **20+ module healthcare platform** where:

- **Users in Italy, Germany, Austria** expect Italian, English, German UI.
- **Admin screens** (Filament) need consistent, professional labeling across all modules.
- **API responses** return localized validation messages, notifications, errors.
- **Reports, surveys, patient communications** are fully translatable.
- **Changelog, audit logs** stay in English for developer access.

**Specific FixCity responsibilities**:

1. **Quaeris integration**: Survey titles, chart labels, question translations.
2. **CMS integration**: Page content, menu titles, rich text descriptions.
3. **Email/Notification templates**: Multi-language messages, dynamic placeholders.
4. **Form validation**: 50+ validation rules, each translated to 3 languages.
5. **Admin UI**: 200+ Filament fields auto-labeled from translation files.

---

## ZEN (The Essence)

```
Italiano in UI. English in code.
```

This is the whole philosophy compressed:

- **End-user sees Italian**. Everything in the UI is Italian-first.
- **Developers write English**. Comments, variable names, docstrings, keys are in English.
- **Translators work once per release**. They receive PHP files, edit values, submit.
- **Scale is automatic**. Add a field, add a key, run sync, field is available in all 3 languages.

The system trusts that:

1. **Structure beats configuration**. A well-named key (`patient.profile.email.label`) is clearer than a dropdown menu.
2. **Files beat databases**. Translations are code, not user data. Git tracks them.
3. **Consistency beats flexibility**. All modules follow the same naming convention. Developers know where to look.

---

## LIBRERIE DA INSTALLARE (Dependencies)

### Required

1. **spatie/laravel-translatable** (v6.8+)
   - Model-level multi-language attribute storage.
   - Used by `HasStrictTranslations` trait.
   - Stores JSON in database columns: `title` becomes `{"it": "...", "en": "..."}`.

2. **spatie/laravel-queueable-action** (v3.0+)
   - Queues long-running translation operations.
   - Used by `SyncTranslationsAction`, `PublishTranslationAction`.
   - Decouples translation sync from HTTP request cycle.

### Optional (Future)

1. **google/cloud-translate** (v1.15+)
   - Auto-translation via Google Translate API.
   - Config flag: `auto_translate.enabled = false` (not yet enabled).
   - When enabled: `SyncTranslationsAction` auto-fills missing target languages.

2. **locale/helper** (custom)
   - Language detection from Accept-Language header, User-Agent, geolocation.
   - **Not yet bundled**. Future middleware: `SetLocaleFromRequest`.

3. **phpstan/phpstan** (v1.10+, dev-only)
   - Validates type coverage on Translation model.
   - Config: `paramTypeCoverage` level 100% for Lang module (current: 85%).

### Bundled (in packages/ folder)

1. **lara-zeus/spatie-translatable**
   - Filament integration for Spatie Translatable.
   - Provides form component: `TranslationEditor`.
   - Lives in `Modules/Lang/packages/lara-zeus/spatie-translatable/`.

---

## FUTURE IMPLEMENTAZIONI (Planned Features)

Based on config structure, these are roadmapped:

### 1. Auto-Translation Service

```php
'auto_translate' => [
    'enabled' => false,
    'provider' => 'google',
    'api_key' => null,
    'fallback_chain' => [
        'it' => ['en', 'de'],
        'de' => ['en', 'it'],
        'en' => ['it', 'de'],
    ],
    'quality_check' => true,
],
```

When enabled:

- New keys in Italian auto-translate to EN/DE via Google Translate API.
- Quality check runs: word count must stay within ±30% of source.
- Flagged for human review if quality suspect.

**Timeline**: Q4 2026 (pending API budget approval).

### 2. Advanced Missing Key Detection

Current: Keys are logged when requested but not found.

Planned:

- Artisan command: `php artisan lang:audit --module=Quaeris --threshold=90`
- Report: "Module Quaeris has 87% translation coverage. Missing: 15 keys in German."
- Dashboard widget in Filament showing coverage per module per language.

**Timeline**: Q3 2026.

### 3. Translation Memory / Glossary

Store a glossary of recurring terms (`patient_id`, `appointment`, `status`):

```php
$glossary = [
    'patient_id' => [
        'it' => 'ID Paziente',
        'en' => 'Patient ID',
        'de' => 'Patienten-ID',
    ],
];
```

Translator consults glossary before translating new strings. Ensures `patient_id` is always translated the same way, never as `paziente_numero` or `patient_numero`.

**Timeline**: Q2 2027.

### 4. RTL Support (Arabic, Hebrew, Farsi)

- Add locales `ar`, `he`, `fa` to config.
- Metadata: `'direction' => 'rtl'`.
- UI flips via Tailwind's `dir="rtl"` attribute.
- Validation messages adapt (e.g., date format).

**Timeline**: 2027 (pending business requirement).

### 5. Multi-Workspace Translations

Per-workspace language overrides:

```php
Workspace::find(1)->setSetting('language', 'de');
// This workspace sees all translations in German, ignoring user locale.
```

**Timeline**: Pending organization/multi-tenancy feature (roadmap TBD).

---

## COMPETITORS & INSPIRATIONS

### Spatie Translatable

**What it does**: Model-level multi-language attributes stored as JSON columns.

**Overlap**: None. Lang handles *UI strings*; Spatie handles *model data*.

**Lesson learned**: Separation of concerns is elegant. Don't conflate string translations with content translations.

### Laravel's Native Localization (`resources/lang/`)

**What it does**: File-based translations, centralized in the app, simple and proven.

**Why Lang extends it**:

- Laravel localization is monolithic. Lang is modular (each module owns `/lang/`).
- Laravel doesn't audit missing keys. Lang does (via database logging).
- Laravel requires explicit Filament labels. Lang auto-resolves them.

**Lesson learned**: Don't replace, extend. `TranslatorAdapter` inherits from Laravel's `Translator`.

### Gettext (`.po` / `.pot` files)

**What it does**: Standard translation format, supported by professional translation tools.

**Why Lang doesn't use it**:

- Gettext is verbose. A single translated string generates multiple lines in `.po`.
- Gettext is compiled (`.mo` files). Requires build step.
- PHP arrays are simpler, faster, and version-control-friendly.

**Lesson learned**: Simplicity over standards. PHP arrays are good enough and understood by all Laravel developers.

### i18next (JavaScript)

**What it does**: Client-side i18n for single-page apps, JSON-based, with namespaces and nesting.

**How Lang differs**:

- i18next is **client-heavy**. Translations are bundled with JS.
- Lang is **server-heavy**. Translator resolves on the server, sends rendered HTML.
- i18next is **JSON-native**. Lang is **PHP-native**.

**Lesson learned**: Server-side translation is simpler for server-rendered apps (Laravel Blade + Filament). Avoids exposing translation keys to users.

---

## BEST PRACTICES

### 1. Namespace by Module

Each module owns its namespace:

```php
// Modules/Patient/lang/it/patient.php
return [
    'profile' => [
        'name' => [
            'label' => 'Nome',
            'placeholder' => 'Inserisci nome',
            'help' => 'Nome completo del paziente',
        ],
    ],
];
```

Access: `__('patient::patient.profile.name.label')`.

**Why**: Avoids collisions. `patient.php` in module Patient is unambiguous.

### 2. Expand Keys for UI Components

Every Filament/Livewire component needs 3 keys: label, placeholder, help text.

```php
'field' => [
    '{field_name}' => [
        'label' => '...',
        'placeholder' => '...',
        'help' => '...',
    ],
],
```

The **AutoLabelAction** in Filament reads these automatically:

```php
TextInput::make('name')
  // Filament resolves: it/patient::field.name.label, placeholder, help
  // Result: TextInput is fully localized
```

### 3. Sync Before Deploy

Run before each release:

```bash
php artisan lang:sync --module=Patient --source=it --target=en,de
```

This ensures:

- All keys in Italian exist in English/German (even if empty).
- No orphaned keys.
- Consistent structure across languages.

### 4. Test Translations

Write tests for untranslated keys:

```php
test('patient module has all keys in german', function () {
    $de = include base_path('Modules/Patient/lang/de/patient.php');
    $it = include base_path('Modules/Patient/lang/it/patient.php');

    expect(count($de))->toBe(count($it));
});
```

Prevents silent partial translations.

### 5. Use Validation Messages from Files

Never hardcode validation messages:

```php
// WRONG
->rule('required', __('Obbligatorio'))

// RIGHT
->rule('required') // Resolves from lang/it/validation.php
```

Validation rules are language-agnostic. Let the translator handle the message.

### 6. Pluralization via trans_choice()

For counts:

```php
// lang/it/messages.php
return [
    'messages' => '{0} Nessun messaggio|{1} Un messaggio|[2,*] :count messaggi',
];

// In Blade
{{ trans_choice('messages.messages', $count) }}
// Output (count=0): "Nessun messaggio"
// Output (count=1): "Un messaggio"
// Output (count=5): "5 messaggi"
```

**Why**: Pluralization rules vary by language. English: `{1} item` vs `{2,*} items`. Italian: `{0} elementi|{1} elemento|[2,*] elementi`. Store the rule, not hardcoded conditions.

### 7. Comment Keys for Translators

```php
// File: lang/it/patient.php
return [
    'profile' => [
        'name' => [
            // Translator note: This is the patient's full legal name.
            // Max 100 chars. Used on ID card, reports.
            'label' => 'Nome Completo',
        ],
    ],
];
```

**Why**: Translators need context. A comment in the source file saves back-and-forth emails.

### 8. Lazy-Load Large Translation Files

For modules with 500+ keys:

```php
// Instead of loading all 500 keys:
$all = trans('patient');

// Load a subset:
$profile = trans('patient.profile');
```

Config enables `'lazy_loading' => true`. Only requested groups are loaded.

---

## BAD PRACTICES (Anti-Patterns)

### 1. Hardcoded Labels in Blade

```blade
<!-- WRONG -->
<label>{{ 'Email' }}</label>

<!-- RIGHT -->
<label>{{ __('patient::field.email.label') }}</label>
```

Hardcoded strings are invisible to translators. They slip into production untranslated.

### 2. Translation Keys That Change

```php
// WRONG: Key changes per release
'label_' . date('Y') => 'Label for Year ' . date('Y')

// RIGHT: Key is stable
'annual_label' => 'Annual Report Label'
```

Changing keys breaks existing translations. Keys are contracts.

### 3. Storing Translations in Database for System UI

```php
// WRONG
Translation::create([
    'key' => 'welcome_message',
    'locale' => 'it',
    'value' => 'Benvenuto',
]);

// RIGHT: Store in lang/it/messages.php
return [
    'welcome_message' => 'Benvenuto',
];
```

Database translations should be for **user-generated content** (posts, surveys), not **system UI** (buttons, labels). System UI is code.

### 4. Missing Fallback

```php
// WRONG: No fallback
$text = trans('patient.profile.title', [], 'de', false);
// Returns key if missing: "patient.profile.title" (visible to user, ugly)

// RIGHT: With fallback
$text = trans('patient.profile.title', [], 'de', true);
// Returns key if missing, then tries fallback 'en'
```

Always enable fallback. Users shouldn't see keys.

### 5. Mixing Languages in a Single File

```php
// WRONG
return [
    'name' => 'Nome',  // Italian
    'email' => 'Email',  // English (oops)
    'address' => 'Indirizzo',  // Italian
];

// RIGHT: One language per file
// lang/it/patient.php returns Italian
// lang/en/patient.php returns English
```

One language per file. Easy to spot inconsistencies.

### 6. Using Keys as Display Text

```blade
<!-- WRONG -->
{{ __('patient.profile.email.label') }} <!-- Outputs: "patient.profile.email.label" if missing -->

<!-- RIGHT: Always verify key exists -->
{{ __('patient.profile.email.label') ?? 'Email' }}
```

The `??` fallback is a safety net. Prevents ugly key-dumps in UI.

### 7. Not Syncing Before Translating

```bash
# WRONG: Translate without knowing what keys exist
translator$ nano lang/en/patient.php
translator$ (edits 10 keys, misses 5 new keys added yesterday)

# RIGHT: Sync first
admin$ php artisan lang:sync --module=Patient --source=en --target=de
translator$ nano lang/de/patient.php
translator$ (all keys are present, can't miss any)
```

Sync ensures translator works on a complete, consistent set.

---

## FALSE FRIENDS (Easy Mistakes)

### 1. Locale vs Language

| Term | Meaning | Example |
|------|---------|---------|
| **Locale** | Language + regional variant | `it_IT`, `en_US`, `de_AT` |
| **Language** | Just the language code | `it`, `en`, `de` |

**Lang uses**: Language codes only (`it`, `en`, `de`). No regional variants.

**Mistake**: Calling `setLocale()` with `it_IT` when code expects `it`.

**Fix**: In Lang, always use 2-letter codes.

### 2. Translation vs Localization

| Term | Meaning |
|------|---------|
| **Translation** | Converting text from one language to another |
| **Localization (L10n)** | Adapting UI, date/time format, currency, RTL, etc. for a region |

**Lang does**: Both. It translates strings AND provides hooks for locale-specific formatting (date/time, currency).

**Mistake**: Thinking Lang only handles text translation. It also handles cultural adaptation (via config).

### 3. Pluralization vs Plurals

| Term | Meaning |
|------|---------|
| **Pluralization rule** | Logic: how many forms? (English: 2; Polish: 4) |
| **Plural form** | The actual string (e.g., "1 item" vs "2 items") |

**Lang uses**: CLDR (Common Locale Data Repository) pluralization rules. English has 2 forms; Italian also has 2 forms; German has 2 forms.

**Mistake**: Thinking English plural logic works everywhere. Polish has: zero, one, few, many, other (5 forms).

**Fix**: Don't hardcode plural logic. Use `trans_choice()` and let Laravel handle CLDR rules.

### 4. Timezone vs Language

| Concept | Handled By |
|---------|------------|
| **Timezone** (e.g., UTC, CET, PST) | Laravel config, middleware, User model |
| **Language/Locale** (e.g., it, en) | Lang module |

**Mistake**: Setting timezone in the locale config. They're orthogonal.

```php
// WRONG
'timezone' => 'Europe/Rome',  // In lang.php config

// RIGHT
// lang.php handles languages
// app.php handles timezone
'timezone' => 'Europe/Rome',  // In config/app.php
```

### 5. Translation Files vs Translation Models

| Type | Storage | Use Case |
|------|---------|----------|
| **Translation files** (`lang/it/patient.php`) | Filesystem, versioned | System UI: buttons, labels, validation messages |
| **Translation models** (`Translation` Eloquent model) | Database, user-managed | User content: posts, surveys, reports (via Spatie Translatable) |

**Mistake**: Using the `Translation` model for UI strings.

**Fix**: UI strings live in files. Content lives in the database.

---

## COME USARLO (Usage Guide)

### A. Basic Translation in Blade

```blade
<!-- Get a translation -->
<p>{{ __('patient::messages.welcome') }}</p>

<!-- With parameters -->
<p>{{ __('patient::messages.greeting', ['name' => $patient->name]) }}</p>

<!-- Fallback if key missing -->
<p>{{ __('patient::messages.welcome') ?? 'Welcome' }}</p>
```

### B. Translation in Controller / Action

```php
namespace Modules\Patient\Http\Controllers;

class PatientController
{
    public function show(Patient $patient)
    {
        $title = __('patient::patient.profile.title');

        return view('patient.show', [
            'title' => $title,
            'patient' => $patient,
        ]);
    }
}
```

### C. Filament Auto-Label (No Hardcoding)

```php
namespace Modules\Patient\Filament\Resources\PatientResource;

use Filament\Forms;

class PatientForm
{
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name'),
                  // Automatically resolves it/patient::field.name.label
                  // No ->label('Nome') needed

                Forms\Components\TextInput::make('email'),
                  // Automatically resolves it/patient::field.email.label

                Forms\Components\Textarea::make('notes'),
                  // Automatically resolves it/patient::field.notes.label
            ]);
    }
}
```

### D. Using with Spatie Translatable (Model Attributes)

```php
namespace Modules\Survey\Models;

use Spatie\Translatable\HasTranslations;

class Survey extends BaseModel
{
    use HasTranslations;

    public array $translatable = ['title', 'description'];
}

// Usage
$survey = Survey::find(1);
$survey->setTranslation('title', 'it', 'Questionario Soddisfazione');
$survey->setTranslation('title', 'en', 'Satisfaction Survey');
$survey->setTranslation('title', 'de', 'Zufriedenheitsumfrage');
$survey->save();

// Retrieve
echo $survey->getTranslation('title', 'de');  // 'Zufriedenheitsumfrage'
```

### E. Syncing Translations Across Modules

```bash
# Sync Patient module: ensure all keys exist in EN and DE (source is IT)
php artisan lang:sync --module=Patient --source=it --target=en,de

# Sync all modules at once
php artisan lang:sync

# Sync with specific target language
php artisan lang:sync --module=Quaeris --target=de
```

### F. Validating Translation Completeness

```bash
# Check Patient module: all keys translated?
php artisan lang:validate --module=Patient

# Check all modules
php artisan lang:validate --all

# Report coverage percentage
php artisan lang:coverage
```

### G. Recording Missing Translations Manually

```php
use Modules\Lang\Actions\Translation\RecordMissingTranslationAction;

app(RecordMissingTranslationAction::class)->execute(
    key: 'patient::patient.profile.age.label',
    locale: 'it',
);
// This logs the missing key to the database for later translation.
```

### H. Fallback Chain in Action

```php
// User is set to German (de)
// But German file doesn't have the key

// Step 1: Look in de/patient.php
$result = trans('patient::patient.profile.title', [], 'de');
// Not found

// Step 2: Fallback to en/patient.php
// Found! Return English version.

// Step 3 (never reached): Return key
```

---

## COME INSTALLARLO (Installation Guide)

### Prerequisites

- Laravel 13+
- PHP 8.3+
- Filament 5 (optional, for admin UI)

### Step 1: Enable the Module

```bash
cd laravel
php artisan module:enable Lang
```

### Step 2: Run Migrations

```bash
php artisan migrate
```

Creates tables:

- `translations`: Record of all translation keys/values
- `translation_files`: File sync metadata
- `language_lines`: Missing key audit trail (optional)

### Step 3: Publish Config (Optional)

```bash
php artisan vendor:publish --provider="Modules\Lang\Providers\LangServiceProvider" --tag="config"
```

Copies config to `config/lang.php` (or edit `Modules/Lang/config/lang.php` directly).

### Step 4: Create Language Files

```bash
# Create structure
mkdir -p Modules/YourModule/lang/{it,en,de}

# Create base file in Italian
cat > Modules/YourModule/lang/it/yourmodule.php << 'EOF'
<?php

declare(strict_types=1);

return [
    'profile' => [
        'name' => [
            'label' => 'Nome',
            'placeholder' => 'Inserisci nome',
        ],
    ],
];
EOF
```

### Step 5: Sync to Other Languages

```bash
php artisan lang:sync --module=YourModule --source=it --target=en,de
```

Creates `Modules/YourModule/lang/en/yourmodule.php` and `de/yourmodule.php` with same keys (values empty, ready to translate).

### Step 6: Register in Service Provider (If Not Auto-Discovered)

```php
// Modules/YourModule/Providers/YourModuleServiceProvider.php

public function boot()
{
    $this->loadTranslationsFrom(
        base_path('Modules/YourModule/lang'),
        'yourmodule'
    );
}
```

### Step 7: Use in Blade

```blade
<label>{{ __('yourmodule::profile.name.label') }}</label>
<input placeholder="{{ __('yourmodule::profile.name.placeholder') }}" />
```

### Step 8: Filament Auto-Label (If Using Filament)

```php
// No extra setup needed
Forms\Components\TextInput::make('name')
  // Automatically looks for it/yourmodule::field.name.label, etc.
```

### Step 9: Test

```bash
# Check completeness
php artisan lang:validate --module=YourModule

# View coverage
php artisan lang:coverage
```

### Optional: Configure Auto-Translation (Q4 2026)

```php
// config/lang.php
'auto_translate' => [
    'enabled' => true,
    'provider' => 'google',
    'api_key' => env('GOOGLE_TRANSLATE_API_KEY'),
],

// .env
GOOGLE_TRANSLATE_API_KEY=your_api_key_here
```

Then run:

```bash
php artisan lang:auto-translate --module=YourModule
```

---

## COVERAGE ANALYSIS

### Current State

| Metric | Value | Status |
|--------|-------|--------|
| **Modules with Lang** | 20+ | Green |
| **Languages Supported** | 3 (IT/EN/DE) | Green |
| **Translation Completeness** | ~95% (IT), 85% (EN), 80% (DE) | Yellow |
| **Auto-Label Coverage** | 95% of Filament fields | Green |
| **Missing Key Audit** | Active (database logged) | Green |
| **Test Coverage** | 75% (unit + feature) | Yellow |
| **PHPStan Level** | 10 | Green |
| **Type Strictness** | 85% type coverage | Yellow |

### Bottlenecks

1. **German Translation Lag**
   - German translations often fall back to English.
   - Cause: Limited German speakers on team.
   - Fix: Hire translator for ongoing localization.

2. **Missing Keys in Edge Cases**
   - New Filament components sometimes lack label keys.
   - Cause: Developers forget to add keys before launching.
   - Fix: Pre-commit hook checks for missing keys.

3. **Spatie Translatable Type Safety**
   - `HasTranslations` returns `mixed`. PHPStan complains.
   - Cause: Spatie's return types are loose.
   - Fix: Use `HasStrictTranslations` trait (narrows return types).

### Future Metrics (2026-2027)

| Goal | Target | Timeline |
|------|--------|----------|
| Auto-translation API integrated | 100% new keys auto-translated | Q4 2026 |
| Translation memory | 99% consistency (glossary) | Q2 2027 |
| RTL support | 2+ RTL languages | 2027 |
| Type coverage | 100% | Q3 2026 |
| Test coverage | 95% | Q3 2026 |

---

## Summary: The Lang Philosophy Compressed

| Principle | Implementation |
|-----------|-----------------|
| **Dogma: Files are Law** | All translations live in `/lang/{locale}/` PHP arrays, versioned in Git. |
| **Dogma: Three Languages** | IT (default), EN (fallback), DE (proof of scale). No more, no less. |
| **Dogma: Auto-Label Filament** | Components resolve labels automatically. Zero hardcoded labels. |
| **Dogma: Audit Missing Keys** | Missing translations are logged to database, creating a living audit trail. |
| **Dogma: Modular Ownership** | Each module owns its `/lang/` directory. No central bottleneck. |
| **Pattern: Expand Keys** | Every field needs label, placeholder, help. `field.{name}.{type}` structure. |
| **Pattern: Sync Before Deploy** | Run `lang:sync` before each release. Ensures all languages have same structure. |
| **Anti-Pattern: Hardcoded Strings** | Never embed text in Blade/PHP. Always use translation keys. |
| **Anti-Pattern: Mixed Languages** | One language per file. Easy to spot errors. |
| **Tool: Spatie Translatable** | For model attributes (user-generated content), not system UI. |
| **Tool: Fallback Chain** | IT → EN → Key. Ensures users never see untranslated keys. |
| **Tool: File Sync** | `SyncTranslationsAction` keeps all languages in sync structurally. |

---

**Last Updated**: 2026-09-06
**Module Status**: Stable, production-ready
**Next Review**: Q4 2026 (post auto-translation release)


<a id="quick-reference-8d7c914644"></a>

## QUICK REFERENCE

Fonte `QUICK_REFERENCE.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "QUICK REFERENCE"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "QUICK REFERENCE"
issues: []
discussions: []
module: theme
topic: QUICK_REFERENCE
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: superseded
superseded_by: quick_reference.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="api-reference-2cd4e8db51"></a>

## 📚 **API Reference Modulo Lang - Laraxot**

Fonte `api-reference.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "📚 **API Reference Modulo Lang - Laraxot**"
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

# 📚 **API Reference Modulo Lang - Laraxot**

## 🎯 **Panoramica**

Questo documento fornisce la documentazione completa delle API del modulo Lang, seguendo i principi **DRY**, **KISS**, **SOLID**, **Robust** e **Laraxot**. Include tutti i metodi, classi e interfacce disponibili.

---

## 🏗️ **Architettura API**

### **Struttura Generale**
```
Lang Module API
├── Services
│   ├── TranslationService
│   ├── ValidationService
│   └── CacheService
├── Commands
│   ├── ValidateCommand
│   ├── CacheCommand
│   └── ReportCommand
├── Facades
│   └── Lang
└── Helpers
    ├── TranslationHelper
    └── ValidationHelper
```

---

## 🔧 **Services**

### **TranslationService**

#### **Classe Base**
```php
namespace Modules\Lang\Services;

use Illuminate\Contracts\Cache\Repository;
use Illuminate\Contracts\Translation\Translator;

class TranslationService
{
    public function __construct(
        private Translator $translator,
        private Repository $cache,
        private array $config
    ) {}
}
```

#### **Metodi Principali**

##### **get() - Recupera Traduzione**
```php
/**
 * Recupera una traduzione per la chiave specificata.
 *
 * @param string $key Chiave di traduzione
 * @param array<string, mixed> $replace Parametri di sostituzione
 * @param string|null $locale Locale specifico
 * @param bool $fallback Abilita fallback
 *
 * @return string|array<string, mixed> Traduzione o array di traduzioni
 */
public function get(string $key, array $replace = [], ?string $locale = null, bool $fallback = true): string|array
{
    // Implementazione
}
```

**Esempio d'uso:**
```php
$service = app(TranslationService::class);

// Traduzione semplice
$text = $service->get('fields.name.label');

// Con parametri
$text = $service->get('messages.welcome', ['name' => 'Mario']);

// Locale specifico
$text = $service->get('buttons.save', [], 'en');
```

##### **set() - Imposta Traduzione**
```php
/**
 * Imposta una traduzione per la chiave specificata.
 *
 * @param string $key Chiave di traduzione
 * @param string|array<string, mixed> $value Valore traduzione
 * @param string $locale Locale
 * @param bool $persist Persiste su file
 *
 * @return bool Successo operazione
 */
public function set(string $key, string|array $value, string $locale, bool $persist = false): bool
{
    // Implementazione
}
```

**Esempio d'uso:**
```php
$service = app(TranslationService::class);

// Imposta traduzione
$service->set('fields.name.label', 'Nome', 'it');

// Imposta array traduzioni
$service->set('validation', [
    'required' => 'Campo obbligatorio',
    'email' => 'Email non valida'
], 'it');
```

##### **has() - Verifica Esistenza**
```php
/**
 * Verifica se esiste una traduzione per la chiave.
 *
 * @param string $key Chiave di traduzione
 * @param string|null $locale Locale specifico
 *
 * @return bool Esistenza traduzione
 */
public function has(string $key, ?string $locale = null): bool
{
    // Implementazione
}
```

**Esempio d'uso:**
```php
$service = app(TranslationService::class);

if ($service->has('fields.name.label')) {
    $label = $service->get('fields.name.label');
}
```

##### **missing() - Chiavi Mancanti**
```php
/**
 * Recupera tutte le chiavi di traduzione mancanti.
 *
 * @param string $locale Locale specifico
 * @param array<string> $exclude Chiavi da escludere
 *
 * @return array<string> Chiavi mancanti
 */
public function missing(string $locale, array $exclude = []): array
{
    // Implementazione
}
```

**Esempio d'uso:**
```php
$service = app(TranslationService::class);

$missing = $service->missing('it', ['debug', 'test']);
// Restituisce: ['fields.name.label', 'buttons.save']
```

---

### **ValidationService**

#### **Classe Base**
```php
namespace Modules\Lang\Services;

use Illuminate\Support\Collection;

class ValidationService
{
    public function __construct(
        private array $config,
        private TranslationService $translationService
    ) {}
}
```

#### **Metodi Principali**

##### **validate() - Validazione Completa**
```php
/**
 * Valida tutti i file di traduzione per un modulo.
 *
 * @param string $module Nome modulo
 * @param string $locale Locale
 * @param array<string, mixed> $options Opzioni validazione
 *
 * @return array<string, mixed> Risultato validazione
 */
public function validate(string $module, string $locale, array $options = []): array
{
    // Implementazione
}
```

**Esempio d'uso:**
```php
$service = app(ValidationService::class);

$result = $service->validate('User', 'it', [
    'strict' => true,
    'auto_fix' => false
]);

// Output:
// [
//     'valid' => true,
//     'errors' => [],
//     'warnings' => ['fields.email.help' => 'Help text mancante'],
//     'score' => 95.2
// ]
```

##### **validateFile() - Validazione Singolo File**
```php
/**
 * Valida un singolo file di traduzione.
 *
 * @param string $filePath Percorso file
 * @param array<string, mixed> $options Opzioni validazione
 *
 * @return array<string, mixed> Risultato validazione
 */
public function validateFile(string $filePath, array $options = []): array
{
    // Implementazione
}
```

**Esempio d'uso:**
```php
$service = app(ValidationService::class);

$result = $service->validateFile(
    'Modules/User/lang/it/fields.php',
    ['syntax_check' => true, 'structure_check' => true]
);
```

##### **fix() - Correzione Automatica**
```php
/**
 * Corregge automaticamente errori comuni nei file di traduzione.
 *
 * @param string $filePath Percorso file
 * @param array<string, mixed> $options Opzioni correzione
 *
 * @return array<string, mixed> Risultato correzione
 */
public function fix(string $filePath, array $options = []): array
{
    // Implementazione
}
```

**Esempio d'uso:**
```php
$service = app(ValidationService::class);

$result = $service->fix('Modules/User/lang/it/fields.php', [
    'fix_syntax' => true,
    'fix_structure' => true,
    'backup' => true
]);
```

---

### **CacheService**

#### **Classe Base**
```php
namespace Modules\Lang\Services;

use Illuminate\Contracts\Cache\Repository;

class CacheService
{
    public function __construct(
        private Repository $cache,
        private array $config
    ) {}
}
```

#### **Metodi Principali**

##### **get() - Recupera da Cache**
```php
/**
 * Recupera traduzioni dalla cache.
 *
 * @param string $key Chiave cache
 * @param string $locale Locale
 *
 * @return array<string, mixed>|null Traduzioni o null
 */
public function get(string $key, string $locale): ?array
{
    // Implementazione
}
```

**Esempio d'uso:**
```php
$service = app(CacheService::class);

$translations = $service->get('user_fields', 'it');
if ($translations) {
    // Usa traduzioni dalla cache
}
```

##### **put() - Salva in Cache**
```php
/**
 * Salva traduzioni nella cache.
 *
 * @param string $key Chiave cache
 * @param string $locale Locale
 * @param array<string, mixed> $translations Traduzioni
 * @param int|null $ttl TTL specifico
 *
 * @return bool Successo operazione
 */
public function put(string $key, string $locale, array $translations, ?int $ttl = null): bool
{
    // Implementazione
}
```

**Esempio d'uso:**
```php
$service = app(CacheService::class);

$service->put('user_fields', 'it', [
    'name' => ['label' => 'Nome'],
    'email' => ['label' => 'Email']
], 3600);
```

##### **clear() - Pulisce Cache**
```php
/**
 * Pulisce la cache per un modulo o locale specifico.
 *
 * @param string|null $module Nome modulo (opzionale)
 * @param string|null $locale Locale (opzionale)
 *
 * @return bool Successo operazione
 */
public function clear(?string $module = null, ?string $locale = null): bool
{
    // Implementazione
}
```

**Esempio d'uso:**
```php
$service = app(CacheService::class);

// Pulisce tutta la cache
$service->clear();

// Pulisce cache modulo specifico
$service->clear('User');

// Pulisce cache locale specifico
$service->clear(null, 'it');
```

---

## 🎮 **Commands**

### **ValidateCommand**

#### **Comando Base**
```bash
php artisan lang:validate [options]
```

#### **Opzioni Disponibili**
```bash
--module=MODULE        # Valida solo modulo specifico
--locale=LOCALE        # Valida solo locale specifico
--detailed             # Output dettagliato
--format=FORMAT        # Formato output (json, table, csv)
--fix                  # Correzione automatica
--strict               # Modalità strict
--output=FILE          # Salva output su file
```

#### **Esempi d'uso**
```bash
# Validazione completa
php artisan lang:validate

# Validazione modulo specifico
php artisan lang:validate --module=User

# Validazione con correzione automatica
php artisan lang:validate --fix --detailed

# Output JSON su file
php artisan lang:validate --format=json --output=validation_report.json
```

### **CacheCommand**

#### **Comando Base**
```bash
php artisan lang:cache [options]
```

#### **Opzioni Disponibili**
```bash
--clear                # Pulisce cache
--status               # Mostra status cache
--warm                 # Precarica cache
--optimize             # Ottimizza cache
--stats                # Statistiche cache
```

#### **Esempi d'uso**
```bash
# Gestione cache
php artisan lang:cache

# Pulisce cache
php artisan lang:cache --clear

# Status cache
php artisan lang:cache --status

# Precarica cache
php artisan lang:cache --warm
```

### **ReportCommand**

#### **Comando Base**
```bash
php artisan lang:report [options]
```

#### **Opzioni Disponibili**
```bash
--module=MODULE        # Report modulo specifico
--locale=LOCALE        # Report locale specifico
--format=FORMAT        # Formato output
--output=FILE          # Salva su file
--detailed             # Report dettagliato
--quality              # Focus qualità
--performance          # Focus performance
```

#### **Esempi d'uso**
```bash
# Report completo
php artisan lang:report

# Report modulo specifico
php artisan lang:report --module=User --format=json

# Report qualità
php artisan lang:report --quality --detailed

# Salva su file
php artisan lang:report --format=csv --output=lang_report.csv
```

---

## 🌟 **Facades**

### **Lang Facade**

#### **Metodi Principali**

##### **get() - Recupera Traduzione**
```php
use Modules\Lang\Facades\Lang;

// Traduzione semplice
$text = Lang::get('fields.name.label');

// Con parametri
$text = Lang::get('messages.welcome', ['name' => 'Mario']);

// Locale specifico
$text = Lang::get('buttons.save', [], 'en');
```

##### **set() - Imposta Traduzione**
```php
// Imposta traduzione
Lang::set('fields.name.label', 'Nome', 'it');

// Imposta array
Lang::set('validation', [
    'required' => 'Campo obbligatorio'
], 'it');
```

##### **has() - Verifica Esistenza**
```php
if (Lang::has('fields.name.label')) {
    $label = Lang::get('fields.name.label');
}
```

##### **missing() - Chiavi Mancanti**
```php
$missing = Lang::missing('it', ['debug']);
```

##### **validate() - Validazione**
```php
$result = Lang::validate('User', 'it');
```

##### **cache() - Gestione Cache**
```php
// Pulisce cache
Lang::cache()->clear();

// Status cache
$status = Lang::cache()->status();
```

---

## 🛠️ **Helpers**

### **TranslationHelper**

#### **Funzioni Globali**

##### **__lang() - Helper Traduzione**
```php
/**
 * Helper per traduzioni con namespace automatico.
 *
 * @param string $key Chiave traduzione
 * @param array<string, mixed> $replace Parametri
 * @param string|null $locale Locale
 *
 * @return string Traduzione
 */
function __lang(string $key, array $replace = [], ?string $locale = null): string
{
    // Implementazione
}
```

**Esempio d'uso:**
```php
// Traduzione automatica con namespace modulo
$text = __lang('fields.name.label'); // Cerca in modulo corrente

// Con parametri
$text = __lang('messages.welcome', ['name' => 'Mario']);

// Locale specifico
$text = __lang('buttons.save', [], 'en');
```

##### **lang_has() - Verifica Esistenza**
```php
/**
 * Verifica esistenza traduzione con namespace automatico.
 *
 * @param string $key Chiave traduzione
 * @param string|null $locale Locale
 *
 * @return bool Esistenza
 */
function lang_has(string $key, ?string $locale = null): bool
{
    // Implementazione
}
```

**Esempio d'uso:**
```php
if (lang_has('fields.name.label')) {
    $label = __lang('fields.name.label');
}
```

### **ValidationHelper**

#### **Funzioni Globali**

##### **validate_lang_file() - Validazione File**
```php
/**
 * Valida un file di traduzione.
 *
 * @param string $filePath Percorso file
 * @param array<string, mixed> $options Opzioni
 *
 * @return array<string, mixed> Risultato
 */
function validate_lang_file(string $filePath, array $options = []): array
{
    // Implementazione
}
```

**Esempio d'uso:**
```php
$result = validate_lang_file('Modules/User/lang/it/fields.php', [
    'syntax_check' => true,
    'structure_check' => true
]);
```

##### **fix_lang_file() - Correzione File**
```php
/**
 * Corregge automaticamente un file di traduzione.
 *
 * @param string $filePath Percorso file
 * @param array<string, mixed> $options Opzioni
 *
 * @return array<string, mixed> Risultato
 */
function fix_lang_file(string $filePath, array $options = []): array
{
    // Implementazione
}
```

**Esempio d'uso:**
```php
$result = fix_lang_file('Modules/User/lang/it/fields.php', [
    'fix_syntax' => true,
    'backup' => true
]);
```

---

## 📊 **Response Types**

### **ValidationResult**

#### **Struttura**
```php
class ValidationResult
{
    public function __construct(
        public bool $valid,
        public array $errors,
        public array $warnings,
        public float $score,
        public array $details,
        public string $filePath,
        public string $module,
        public string $locale
    ) {}
}
```

#### **Esempio Output**
```php
[
    'valid' => true,
    'errors' => [],
    'warnings' => [
        'fields.email.help' => 'Help text mancante per campo email'
    ],
    'score' => 95.2,
    'details' => [
        'total_keys' => 45,
        'valid_keys' => 43,
        'missing_keys' => 2,
        'syntax_errors' => 0,
        'structure_errors' => 0
    ],
    'filePath' => 'Modules/User/lang/it/fields.php',
    'module' => 'User',
    'locale' => 'it'
]
```

### **CacheStatus**

#### **Struttura**
```php
class CacheStatus
{
    public function __construct(
        public bool $enabled,
        public int $ttl,
        public int $totalKeys,
        public int $hitRate,
        public float $memoryUsage,
        public array $modules
    ) {}
}
```

#### **Esempio Output**
```php
[
    'enabled' => true,
    'ttl' => 3600,
    'totalKeys' => 1247,
    'hitRate' => 98.5,
    'memoryUsage' => 2.3,
    'modules' => [
        'User' => 245,
        'Performance' => 156,
        'Lang' => 89
    ]
]
```

---

## 🔗 **Integrazione Filament**

### **Componenti Automatici**

#### **TextInput**
```php
use Filament\Forms\Components\TextInput;

// ✅ CORRETTO - Label automatica
TextInput::make('name')
    ->required()
    ->maxLength(255);

// Il sistema carica automaticamente:
// - fields.name.label
// - fields.name.placeholder
// - fields.name.help
```

#### **Select**
```php
use Filament\Forms\Components\Select;

// ✅ CORRETTO - Opzioni da traduzioni
Select::make('role')
    ->options([
        'admin' => __('fields.role.options.admin'),
        'user' => __('fields.role.options.user')
    ]);
```

#### **Actions**
```php
use Filament\Actions\Action;

// ✅ CORRETTO - Traduzioni da file
Action::make('approve')
    ->requiresConfirmation()
    ->modalHeading(__('actions.approve.modal.heading'))
    ->modalDescription(__('actions.approve.modal.description'));
```

---

## 📋 **Best Practices API**

### **1. Gestione Errori**
```php
try {
    $result = $translationService->get('key');
} catch (TranslationNotFoundException $e) {
    Log::warning('Translation key not found', [
        'key' => 'key',
        'locale' => app()->getLocale()
    ]);

    // Fallback
    $result = 'Fallback text';
}
```

### **2. Performance**
```php
// ✅ CORRETTO - Cache abilitata
$translations = $cacheService->get('module_fields', $locale);
if (!$translations) {
    $translations = $translationService->loadModule('User');
    $cacheService->put('module_fields', $locale, $translations);
}

// ❌ ERRATO - Caricamento ogni volta
$translations = $translationService->loadModule('User');
```

### **3. Validazione Input**
```php
// ✅ CORRETTO - Validazione parametri
public function get(string $key, array $replace = [], ?string $locale = null): string
{
    if (empty($key)) {
        throw new InvalidArgumentException('Translation key cannot be empty');
    }

    if ($locale && !in_array($locale, $this->config['available_locales'])) {
        throw new InvalidArgumentException("Invalid locale: {$locale}");
    }

    // Implementazione...
}
```

---

## 🔗 **Riferimenti e Collegamenti**

### **1. Documentazione**
- [README.md](../../README.md) - Documentazione principale
- [BEST_PRACTICES.md](BEST_PRACTICES.md) - Best practices
- [TROUBLESHOOTING.md](raccolta-diagnostica.md#troubleshooting-4fdfa57f3f) - Troubleshooting
- [README.md](../../README.md) - Documentazione principale
- [BEST_PRACTICES.md](best_practices.md) - Best practices
- [TROUBLESHOOTING.md](raccolta-diagnostica.md#troubleshooting-4fdfa57f3f) - Troubleshooting
- [README.md](../../README.md) - Documentazione principale
- [BEST_PRACTICES.md](best_practices.md) - Best practices
- [TROUBLESHOOTING.md](raccolta-diagnostica.md#troubleshooting-4fdfa57f3f) - Troubleshooting
- [config/lang.php](../../../config/lang.php) - Configurazione

### **2. Esempi**
- [Examples/](../Examples/) - Esempi di utilizzo
- [Tests/](../../../tests) - Test unitari e di integrazione

### **3. Framework**
- [Laraxot Framework](https://github.com/laraxot/laraxot)
- [Laravel Localization](https://laravel.com/project_docs/localization)

---

**Ultimo aggiornamento**: Gennaio 2025
**Versione**: 2.0.0
**Autore**: Team Laraxot
**Mantenuto da**: Community Laraxot
**Mantenuto da**: Community Laraxot
**Mantenuto da**: Community Laraxot
**Mantenuto da**: Community Laraxot
**Mantenuto da**: Community Laraxot


<a id="documentation-link-conventions-8cf755ace7"></a>

## Convenzioni per i Link nella Documentazione

Fonte `best-practices/documentation-link-conventions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Convenzioni per i Link nella Documentazione"
module: "Lang"
type: concept
tags: [links01]
created: 2026-07-14
updated: 2026-07-14
qmd: "links01"
related:
  - "../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Convenzioni per i Link nella Documentazione

## Regole Fondamentali per i Link Markdown

### 1. Utilizzare Sempre Percorsi Relativi

I collegamenti nei file di documentazione devono **sempre** utilizzare percorsi relativi, mai percorsi assoluti.

✅ **CORRETTO**:
```markdown
[Regole Generali](../../Xot/docs/translations.md)
[Best Practices](translation-keys-best-practices.md)
[Regole Generali](../../xot/docs/translations.md)
[Best Practices](../translation-keys-best-practices.md)
```

❌ **ERRATO**:
```markdown
[Regole Generali](Modules/Xot/docs/translations.md)
[Best Practices](Modules/Lang/docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](modules/xot/docs/translations.md)
[Best Practices](modules/lang/docs/translation-keys-best-practices.md)
```

### 2. Navigazione Tra Cartelle

Per navigare nella struttura delle cartelle, utilizzare:
- `../` per salire di un livello
- `../../` per salire di due livelli
- E così via...

Esempi:
- Per collegare a un file nello stesso modulo: `[File](./altro_file.md)` o `[File](altro_file.md)`
- Per collegare a un file in un altro modulo: `[File](../../AltroModulo/docs/file.md)`
- Per collegare a un file in un altro modulo: `[File](../../altromodulo/docs/file.md)`

### 3. Struttura della Documentazione

Quando si creano collegamenti, considerare la struttura standard dei moduli <nome progetto>:

```
laravel/
├── Modules/
│   ├── ModuloA/
│   │   ├── docs/
│   │   │   └── file.md
│   ├── ModuloB/
│   │   ├── docs/
│   │   │   └── file.md
├── docs/
│   └── file.md
```

### 4. Collegamenti Tra Moduli

Per collegare documenti tra moduli diversi:

```markdown
<!-- Da Modules/ModuloA/docs/file.md a Modules/ModuloB/docs/file.md -->
[Link a ModuloB](../../ModuloB/docs/file.md)

<!-- Da Modules/ModuloA/docs/file.md a docs/file.md nella root -->
[Link a docs root](../../../docs/file.md)
[Link a ModuloB](../../modulob/docs/file.md)

<!-- Da Modules/ModuloA/docs/file.md a docs/file.md nella root -->
[Link a docs root](../../../../docs/file.md)
```

### 5. Verificare Sempre i Link

Prima di fare commit dei documenti:
1. Verificare che tutti i link siano relativi
2. Testare i link per assicurarsi che puntino al file corretto
3. Evitare link circolari o riferimenti a file inesistenti

## Esempi Pratici

### Da Modules/Lang/docs/ a Modules/Notify/docs/
```markdown
[Convenzioni Notify](../../Notify/docs/TRANSLATION_CONVENTIONS.md)
[Convenzioni Notify](../../notify/docs/translation_conventions.md)
```

### Da Modules/Lang/docs/ a docs/ nella root
```markdown
[Documentazione Principale](../../../docs/README.md)
[Documentazione Principale](../../../../docs/readme.md)
```

### Da Modules/Lang/docs/ a un altro file nella stessa cartella
```markdown
[Best Practices](TRANSLATION_KEYS_BEST_PRACTICES.md)
[Best Practices](translation-keys-best-practices.md)
```

## Vantaggi dei Percorsi Relativi

1. **Portabilità**: La documentazione funziona in qualsiasi ambiente
2. **Manutenibilità**: Se la struttura cambia, sono necessarie meno modifiche
3. **Collaborazione**: Facilita il lavoro di più sviluppatori
4. **Coerenza**: Rispetta gli standard del progetto <nome progetto>


<a id="best-practices-85c42c903f"></a>

## 📚 **Best Practices Modulo Lang - Laraxot**

Fonte `best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "📚 **Best Practices Modulo Lang - Laraxot**"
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

- [README.md](../../README.md) - Documentazione principale modulo
- [README.md](../../README.md) - Documentazione principale modulo
- [README.md](../../README.md) - Documentazione principale modulo
- [config/lang.php](../../../config/lang.php) - Configurazione centralizzata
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


<a id="confidence-guidelines-610b14ddfd"></a>

## Massimizzare il livello di confidenza

Fonte `confidence-guidelines.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Massimizzare il livello di confidenza"
module: "Lang"
type: how-to
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Massimizzare il livello di confidenza

1. **Test automatizzati**: copertura >90%, includi test unitari, integrazione, e fine‑to‑end.
2. **CI/CD**: esegui tutti i test su ogni commit, blocca merge se falliscono.
3. **Analisi statica**: PHPStan, Psalm e Laravel Pint al livello massimo.
4. **Revisione del codice**: code‑review obbligatoria con checklist di qualità.
5. **Monitoraggio in produzione**: New Relic / Sentry per errori e performance.
6. **Documentazione**: mantieni aggiornati doc e changelog.
7. **Rollback rapido**: feature flags e versioni per tornare indietro.


<a id="confidence-guidelines-84640a1bd6"></a>

## Massimizzare il livello di confidenza

Fonte `confidence_guidelines.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Massimizzare il livello di confidenza"
module: "Lang"
type: how-to
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
status: superseded
superseded_by: confidence-guidelines.md
~~~

</details>

# Massimizzare il livello di confidenza

1. **Test automatizzati**: copertura >90%, includi test unitari, integrazione, e fine‑to‑end.
2. **CI/CD**: esegui tutti i test su ogni commit, blocca merge se falliscono.
3. **Analisi statica**: PHPStan, Psalm e Laravel Pint al livello massimo.
4. **Revisione del codice**: code‑review obbligatoria con checklist di qualità.
5. **Monitoraggio in produzione**: New Relic / Sentry per errori e performance.
6. **Documentazione**: mantieni aggiornati doc e changelog.
7. **Rollback rapido**: feature flags e versioni per tornare indietro.


<a id="decision-log-bb8b5a454e"></a>

## Decision Log: Lang

Fonte `decision-log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: decision-log
title: "Decision Log: Lang"
links: {github_issue: "#XXX", discussion: "#XXX"}
status: draft
updated: 2026-10-08
tags: [docs, lang]
qmd: "decision log   lang lang"
~~~

</details>

# Decision Log: Lang

## Decisions

### 2026-10-08: Riallineamento dell'intero modulo all'ultimo commit buono `acc43fc4`
- **Choose**: Confronto a tre vie dell'intero modulo (app, config, routes, resources, lang, database, tests) con `acc43fc4` (07/10 06:38), l'ultimo commit prima del re-import `f80d2ee6` (07/10 13:01).
- **Over**: Fermarsi ai 15 file della voce sotto, scelti con un confronto basato sul monorepo.
- **Because**: Ogni contenuto sovrascritto o eliminato e' stato verificato come gia' esistente prima del 07/10 (645 su 645).
  - 408 toccati solo dagli eventi del 07/10: contenuto da `acc43fc4`. Molti differivano solo nel permesso registrato nel commit.
  - 237 aggiunti solo dalle copie vecchie: eliminati. 218 sono `*.svg_Zone.Identifier` in `resources/svg/flag` (scarti Windows: le 266 bandiere restano, usate da `NationalFlagSelect`), altri `*_Zone.Identifier`, la cartella legacy `resources/lang`, `Http/Livewire/Lang/{Change,Switcher}` (ritirati il 21/09), `app/Filament/LangBasePanelProvider.php` (doppione di `app/Providers/Filament/LangBasePanelProvider.php`, quello usato).
  - Lavoro nuovo di Marco l'08/10 (story `2026-10-08-services-to-actions-lang`, commit `82ba42b3`, `a5317b55`): `TranslatorService` e `TranslatorAction` restano eliminati, i tre test che li usavano uniti a tre vie (conflitto in `LangFinalGapsTest` risolto con `TranslatorAdapter` di Marco). Nessun riferimento residuo alle due classi, nemmeno da altri moduli.
  - I 13 file del ripristino di stamattina erano gia' identici ad `acc43fc4` nel contenuto.
- **Verifica**: `php -l` pulito, nessun marcatore di conflitto; PHPStan su `Modules` senza errori in Lang; `php artisan about` si avvia. Pest prima/dopo a blocchi: nessun peggioramento, ma i test Lang falliscono tutti in entrambi gli stati con 0 asserzioni (`tests/Pest.php` del modulo non caricato lanciando dalla root), quindi non danno segnale.

### 2026-10-08: Ripristino dei file regrediti dal re-import del 07/10
- **Choose**: Ripristinare dallo stato del monorepo al 06/10 (`51570adf3`) 15 file: `lang/it/txt.php`, `lang/en/{txt,edit_translation_file,widgets,translations,nationalities,header,countries,auth,view_translation_file,lang_base_list_records,lang_base_edit_record,lang_base_create_record}.php`, `LanguageSwitcherWidget` e la sua vista.
- **Over**: Tenere le versioni portate dal commit `f80d2ee6` (07/10 13:01, senza genitori, 1918 file), re-import da una copia vecchia.
- **Because**: Confronto per chiave, non per righe (le righe gonfiano le perdite per la sola riformattazione): `en/txt.php` aveva perso 740 voci su 782, `en/edit_translation_file.php` 213 su 274, `it/txt.php` tornava alla chiave grezza `txt` al posto di "Testo"; le voci "nuove" erano solo il segnaposto vecchio `navigation.group => 'Missing Group'`. `LanguageSwitcherWidget` attuale coincideva con la versione del 10/09, prima della conversione a widget del 21/09. Nessun commit successivo al re-import tocca questi file. Criterio: contenuto attuale identico byte per byte a una versione più vecchia già sostituita; per ogni file controllata la storia completa (`--full-history`) per non perdere commit successivi.
- **Verifica**: `php -l`; PHPStan su `Modules` senza errori in Lang; test Lang prima/dopo identici.
## Open Questions


<a id="folio-volt-best-practices-c484da2994"></a>

## Laravel Folio + Volt - Best Practices and Patterns Analysis

Fonte `folio-volt-best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Laravel Folio + Volt - Best Practices and Patterns Analysis"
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

# Laravel Folio + Volt - Best Practices and Patterns Analysis

## Overview

Based on research of multiple Laravel Folio + Volt repositories and official documentation, this document outlines the best practices and patterns for implementing Folio + Volt in applications.

## Key Patterns Identified

### 1. File Structure
- **Pages Directory**: Folio automatically maps files in `resources/views/pages/` to routes
  - Example: `resources/views/pages/events.blade.php` → `/events`
  - Example: `resources/views/pages/events/[event].blade.php` → `/events/{event}`
- **Subdirectories**: Organize related pages in subdirectories (e.g., `resources/views/pages/auth/`)
- **Blade Components**: Store reusable UI components in `resources/views/components/`

### 2. Volt Component Structure
- Volt components can exist within Folio pages using the `@volt` directive
- Components can also be standalone files in `resources/views/livewire/` or custom mounted directories
- Single-file components combine PHP logic and Blade template

Example of a Volt component in a Folio page:
```blade
<?php
use App\Models\Event;
use function Livewire\Volt\{computed, mount};

$events = computed(fn () => Event::upcoming()->get());
?>

<x-layout>
    @volt('events-list')
        <div class="events-container">
            @foreach($this->events as $event)
                <div class="event-card">
                    <h3>{{ $event->title }}</h3>
                    <p>{{ $event->date }}</p>
                </div>
            @endforeach
        </div>
    @endvolt
</x-layout>
```

### 3. Authentication Patterns
- Apply middleware using the `middleware()` function within page files
- Common authentication routes: `login.blade.php`, `register.blade.php`, `verify.blade.php`
- Use `middleware(['auth', 'verified'])` for protected pages
- Authentication files typically located in `resources/views/pages/auth/`

### 4. Layout and Component Structure
- Create a main layout component (e.g., `resources/views/components/layout.blade.php`)
- Use anonymous Blade components for consistent page structure
- Implement a consistent navigation component that can be included across pages

### 5. Data Handling
- Use `computed()` for data that should be cached until dependencies change
- Use `state()` for reactive properties
- Use `mount()` for initialization logic when component loads
- Sushi package can be used for dummy data in development

### 6. Middleware Application
Middleware can be applied in multiple ways:
- Per page: `middleware(['auth'])` inside the page file
- Per directory: Using Folio path configuration with middleware
- Globally: Through Laravel's HTTP kernel

Example:
```php
<?php
use function Laravel\Folio\middleware;

middleware(['auth', 'verified']);
```

### 7. Naming and Routing Conventions
- Folio automatically creates routes based on file names
- Use `[parameter].blade.php` for route parameters (e.g., `[event].blade.php` → `/events/{event}`)
- Use `[...wildcard].blade.php` for wildcard parameters
- Use `index.blade.php` for default page in a directory (e.g., `events/index.blade.php` → `/events`)

### 8. Component Organization
- Reusable components go in `resources/views/components/`
- Page-specific interactive elements can use inline `@volt` directive
- Complex reusable components can be full Livewire class components

## Best Practices Summary
1. Keep page logic minimal and focused
2. Use computed properties for data that doesn't change frequently
3. Apply appropriate middleware for access control
4. Organize files in a logical directory structure
5. Use consistent layouts across the application
6. Leverage Laravel's built-in authentication features
7. Take advantage of route caching with `php artisan route:cache`
8. Use type hints and return types where possible for better code quality

## References
- Laravel Folio Documentation: https://laravel.com/docs/folio
- Laravel Volt Documentation: https://livewire.laravel.com/docs/volt
- Jason Beggs Laravel News Example: https://github.com/jasonlbeggs/laravel-news-volt-folio-example
- Genesis Starter Kit: https://github.com/thedevdojo/genesis

## Date
2025-11-29
2025-11-29
[DATE]
[DATE]
[DATE]
[DATE]
2025-11-29
2025-11-29


<a id="guida-migrazione-step-by-step-43b16640f8"></a>

## Guida Migrazione Step By Step

Fonte `guida-migrazione-step-by-step.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Guida Migrazione Step By Step"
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




<a id="laravel-localization-best-practices-98c1bc6366"></a>

## LaravelLocalization - Best Practices

Fonte `laravel-localization-best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "LaravelLocalization - Best Practices"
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

# LaravelLocalization - Best Practices

## Overview

This document describes the correct usage of `mcamara/laravel-localization` package following the official documentation.

## Installation & Configuration

### Middleware Registration

Register in `bootstrap/app.php`:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'localize' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
        'localizationRedirect' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
        'localeSessionRedirect' => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
    ]);
})
```

### Config File

```php
// config/laravellocalization.php
return [
    'supportedLocales' => [
        'it' => ['name' => 'Italian', 'native' => 'italiano'],
        'en' => ['name' => 'English', 'native' => 'English'],
    ],
    'hideDefaultLocaleInURL' => false,
    'useAcceptLanguageHeader' => true,
];
```

## Route Groups

### Traditional Routes (web.php)

```php
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localize']
], function () {
    Route::get('/', fn() => view('home'));
    Route::get('/about', fn() => view('about'));
});
```

### Folio Routes (Service Provider)

For Folio, the locale is set via middleware:

```php
// In FolioVoltServiceProvider
$base_middleware[] = \Modules\Cms\Http\Middleware\SetLocaleFromUrl::class;
$base_middleware[] = LocaleSessionRedirect::class;
$base_middleware[] = LaravelLocalizationRedirectFilter::class;

// Then register Folio paths
foreach ($supportedLocales as $locale) {
    Folio::path($theme_path)
        ->uri($locale)
        ->middleware(['*' => $base_middleware]);
}
```

## Helpers Reference

### Correct Methods

| Task | Correct Usage |
|------|---------------|
| Localize link | `LaravelLocalization::localizeUrl('/path')` |
| Get URL for locale | `LaravelLocalization::getLocalizedURL('en', '/path')` |
| Language switcher | `LaravelLocalization::getLocalizedURL($code, null, [], true)` |
| Current locale | `LaravelLocalization::getCurrentLocale()` |
| Supported locales | `LaravelLocalization::getSupportedLocales()` |
| Get locales keys | `array_keys(config('laravellocalization.supportedLocales'))` |

### Incorrect Usage

```php
// ❌ WRONG - Method doesn't exist
LaravelLocalization::getSupportedLocalesKeys()
LaravelLocalization::getSupportedLanguagesKeys()

// ✅ CORRECT - Get keys from config
array_keys(config('laravellocalization.supportedLocales'))
```

## Blade Templates

### Links

```blade
{{-- ✅ CORRECT --}}
<a href="{{ LaravelLocalization::localizeUrl('/events') }}">Events</a>
<a href="{{ LaravelLocalization::localizeUrl('/login') }}">Login</a>

{{-- ❌ WRONG - Hardcoded locale --}}
<a href="/it/events">Events</a>
```

### Language Selector

```blade
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <a href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
       rel="alternate"
       hreflang="{{ $localeCode }}">
        {{ $properties['native'] }}
    </a>
@endforeach
```

### Forms

```blade
{{-- ✅ CORRECT - Localized action prevents POST→GET redirect --}}
<form action="{{ LaravelLocalization::localizeUrl('/login') }}" method="POST">

{{-- ❌ WRONG - Will cause MethodNotAllowedHttpException --}}
<form action="/logout" method="POST">
```

## Testing

### PHPUnit

```php
use Mcamara\LaravelLocalization\LaravelLocalization;

protected function refreshApplicationWithLocale(string $locale): void
{
    self::tearDown();
    putenv(LaravelLocalization::ENV_ROUTE_KEY . '=' . $locale);
    self::setUp();
}

public function test_homepage_en()
{
    $this->refreshApplicationWithLocale('en');
    $response = $this->get('/en');
    $response->assertStatus(200);
}
```

### Pest

```php
function refreshApplicationWithLocale(string $locale): void
{
    test()->tearDown();
    putenv(LaravelLocalization::ENV_ROUTE_KEY . '=' . $locale);
    test()->setUp();
}

test('homepage responds in english', function () {
    refreshApplicationWithLocale('en');
    $this->get('/en')->assertStatus(200);
});
```

## Common Issues

### POST not working
- Cause: Form action not localized, causes redirect POST→GET
- Fix: Use `LaravelLocalization::localizeUrl('/action')`

### Validation messages in wrong locale
- Cause: Form returns to default locale after redirect
- Fix: Localize form action URL

### MethodNotAllowedHttpException
- Cause: POST redirect changes to GET
- Fix: Always localize action URLs

## References

- [Official Documentation](https://github.com/mcamara/laravel-localization)
- [Laravel 11 Middleware Setup](https://github.com/mcamara/laravel-localization#register-middleware)


<a id="laravel-localization-complete-guide-f46e1aaa1a"></a>

## laravel-localization complete guide

Fonte `laravel-localization-complete-guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "laravel-localization complete guide"
module: "Lang"
type: how-to
tags: [google, translate]
created: 2026-07-14
updated: 2026-07-14
qmd: "google translate"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# laravel-localization complete guide

Package: `mcamara/laravel-localization`
Repository: https://github.com/mcamara/laravel-localization

## What the package does

The package adds locale-prefixed URLs to any Laravel application. Every public
URL becomes `/{locale}/path` (e.g. `/it/events`, `/en/about`). The package
handles:

- Automatic language detection from `Accept-Language` header or session/cookie.
- Redirect of bare requests (`/events`) to the localized version (`/it/events`).
- A facade with helpers for generating localized URLs, reading the current locale
  and listing supported locales.
- Optional translated route segments (`/en/about` vs `/it/chi-siamo`).
- Route caching support for translated routes.

## Project configuration

Config file: `laravel/config/laravellocalization.php`

Current project settings:

```php
'supportedLocales' => [
    'it' => ['name' => 'Italian', 'script' => 'Latn', 'native' => 'italiano', 'regional' => 'it_IT'],
    'en' => ['name' => 'English', 'script' => 'Latn', 'native' => 'English',  'regional' => 'en_GB'],
    'de' => ['name' => 'German',  'script' => 'Latn', 'native' => 'Deutsch',  'regional' => 'de_DE'],
    'fr' => ['name' => 'French',  'script' => 'Latn', 'native' => 'français', 'regional' => 'fr_FR'],
    'es' => ['name' => 'Spanish', 'script' => 'Latn', 'native' => 'español',  'regional' => 'es_ES'],
    'ru' => ['name' => 'Russian', 'script' => 'Cyrl', 'native' => 'Pусский',  'regional' => 'ru_RU'],
],

'useAcceptLanguageHeader' => true,   // detect locale from browser
'hideDefaultLocaleInURL'  => false,  // always show locale prefix in URL
'localesOrder'            => ['it', 'en', 'de', 'fr', 'es', 'ru'],
'localesMapping'          => [],
'httpMethodsIgnored'      => ['POST', 'PUT', 'PATCH', 'DELETE'],
```

`httpMethodsIgnored` prevents the redirect middleware from touching POST/PUT/PATCH/DELETE
requests. This is essential for form submissions (see "Form actions" section below).

## Middleware

Middleware aliases are registered in `laravel/bootstrap/app.php`:

```php
'localize'             => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
'localizationRedirect' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
'localeSessionRedirect'=> \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
'localeCookieRedirect' => \Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
'localeViewPath'       => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
```

### Middleware roles

| Alias | Class | Purpose |
|---|---|---|
| `localize` | `LaravelLocalizationRoutes` | Loads the locale from the URL prefix; required for `transRoute()` support. |
| `localizationRedirect` | `LaravelLocalizationRedirectFilter` | Redirects requests without a locale prefix to the correct locale URL. |
| `localeSessionRedirect` | `LocaleSessionRedirect` | Persists the chosen locale in the session between requests. |
| `localeCookieRedirect` | `LocaleCookieRedirect` | Persists the chosen locale in a cookie. |
| `localeViewPath` | `LaravelLocalizationViewPath` | Sets the view path based on locale (rarely needed). |

### How the project applies middleware

The project does not use a traditional `Route::group` with `LaravelLocalization::setLocale()`.
Instead, `FolioVoltServiceProvider` registers Folio paths with `->uri($locale)` for each
supported locale, and applies `SetFolioLocale` + `LocaleSessionRedirect` +
`LaravelLocalizationRedirectFilter` as per-page middleware:

```php
// Modules/Cms/app/Providers/FolioVoltServiceProvider.php
foreach ($supportedLocales as $locale) {
    Folio::path($theme_path)
        ->uri($locale)
        ->middleware([
            '*' => [
                SetFolioLocale::class,
                LocaleSessionRedirect::class,
                LaravelLocalizationRedirectFilter::class,
            ],
        ]);
}
```

`SetFolioLocale` middleware (`Modules/Cms/app/Http/Middleware/SetFolioLocale.php`) calls
both `app()->setLocale($locale)` and `LaravelLocalization::setLocale($locale)`. Both calls
are required. Without the second call, facade helpers such as `localizeUrl()` and
`getLocalizedURL()` do not reflect the correct locale.

## Facade methods

Import: `use Mcamara\LaravelLocalization\Facades\LaravelLocalization;`

### URL helpers

```php
// Add current locale prefix to a path. Use for all links and form actions.
// '/events' → '/it/events'  (when current locale is 'it')
LaravelLocalization::localizeUrl('/events')

// Get the current URL translated to a given locale. Pass null as second
// argument to use the current URL.
// Fourth argument true forces the locale prefix even when hideDefaultLocaleInURL=true.
LaravelLocalization::getLocalizedURL('en')                     // current URL in English
LaravelLocalization::getLocalizedURL('en', '/about')           // /about in English
LaravelLocalization::getLocalizedURL('en', null, [], true)     // force locale prefix

// Strip locale prefix from a URL.
LaravelLocalization::getNonLocalizedURL('/it/about')           // returns /about
```

### Locale information

```php
LaravelLocalization::getCurrentLocale()          // 'it' | 'en' | ...
LaravelLocalization::getCurrentLocaleName()      // 'Italian' | 'English' | ...
LaravelLocalization::getCurrentLocaleNative()    // 'italiano' | 'English' | ...
LaravelLocalization::getCurrentLocaleDirection() // 'ltr' | 'rtl'
LaravelLocalization::getSupportedLocales()       // full array keyed by locale code
LaravelLocalization::getSupportedLanguagesKeys() // ['it', 'en', 'de', ...]
LaravelLocalization::getLocalesOrder()           // localesOrder from config
```

### Translated routes (optional)

```php
// Uses lang/{locale}/routes.php translation files.
LaravelLocalization::transRoute('routes.about')
LaravelLocalization::getURLFromRouteNameTranslated('es', 'routes.about')
```

## getCurrentLocale() vs app()->getLocale()

Prefer `LaravelLocalization::getCurrentLocale()` over `app()->getLocale()` in
Blade templates and components.

`app()->getLocale()` returns the Laravel application locale. `getCurrentLocale()`
returns the locale as resolved by the package, which may differ during bootstrap
or in edge cases where only one of the two has been set. When `SetFolioLocale`
middleware is active both values agree, but using `getCurrentLocale()` is safer
and more explicit about intent.

## localizeUrl() vs getLocalizedURL()

| Method | Input | Use case |
|---|---|---|
| `localizeUrl($path)` | A path without locale prefix. | Links and form actions where you want to add the current locale. |
| `getLocalizedURL($locale, $url, $attrs, $forceDefault)` | A locale code and optionally a full URL. | Language switcher; getting the same page in a different locale. |

`localizeUrl('/login')` returns `/it/login` when the locale is `it`.
`getLocalizedURL('en', null, [], true)` returns the current URL with the `en`
prefix, regardless of `hideDefaultLocaleInURL`.

## Form actions

Because `httpMethodsIgnored` includes POST, PUT, PATCH and DELETE, the redirect
middleware will not add a locale prefix to those methods. If the form action is
not already localized, a POST to `/login` works, but the response locale and the
session locale may not match. The rule is:

- All form `action` attributes must use `LaravelLocalization::localizeUrl()`.
- This applies to login, register, logout, contact forms, feedback forms, and
  any other form that submits to a Folio or controller route.

Correct:
```blade
<form action="{{ LaravelLocalization::localizeUrl('/login') }}" method="POST">
```

Wrong:
```blade
<form action="/login" method="POST">
```

## Language switcher

The project has a language-switcher component at
`Themes/Meetup/resources/views/components/ui/language-switcher.blade.php`.

Standard implementation pattern:

```blade
@foreach(LaravelLocalization::getSupportedLocales() as $code => $properties)
    <a rel="alternate"
       hreflang="{{ $code }}"
       href="{{ LaravelLocalization::getLocalizedURL($code, null, [], true) }}"
       class="{{ LaravelLocalization::getCurrentLocale() === $code ? 'active' : '' }}">
        {{ $properties['native'] }}
    </a>
@endforeach
```

The fourth argument `true` to `getLocalizedURL` forces the locale prefix even
when `hideDefaultLocaleInURL=true`. Always pass it in the language switcher to
ensure every link works regardless of config.

## SEO: hreflang tags

For international SEO, emit hreflang link tags in the page `<head>`:

```blade
@foreach(LaravelLocalization::getSupportedLocales() as $code => $properties)
    <link rel="alternate"
          hreflang="{{ $code }}"
          href="{{ LaravelLocalization::getLocalizedURL($code, null, [], true) }}" />
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ LaravelLocalization::getLocalizedURL(config('app.locale'), null, [], true) }}" />
```

The canonical URL for structured data (JSON-LD) must match the localized URL
returned by the package for the current locale.

## Folio + Volt integration

The project does not use the traditional `Route::group(['prefix' => LaravelLocalization::setLocale()])` pattern. All public pages go through Folio.

`FolioVoltServiceProvider` registers each supported locale as a separate Folio path
using `->uri($locale)`. This means a request to `/it/events` matches the Folio page
`pages/[slug].blade.php` with the `it` prefix stripped by Folio's URI matching.

`SetFolioLocale` middleware runs on every Folio page and:
1. Reads the first URL segment.
2. Checks it against `getSupportedLanguagesKeys()`.
3. Calls `app()->setLocale($locale)` and `LaravelLocalization::setLocale($locale)`.

This is the correct way to integrate the package with Folio. Do not replicate this
logic in individual Blade pages or Volt components.

## Testing

The package resolves the locale from an environment variable at bootstrap time.
In tests, set the locale before each request using the `refreshApplicationWithLocale`
helper:

```php
protected function refreshApplicationWithLocale(string $locale): void
{
    self::tearDown();
    putenv(LaravelLocalization::ENV_ROUTE_KEY . '=' . $locale);
    self::setUp();
}
```

Clean up after each test:

```php
protected function tearDown(): void
{
    putenv(LaravelLocalization::ENV_ROUTE_KEY);
    parent::tearDown();
}
```

Always send requests with the locale prefix:

```php
$this->get('/it/');
$this->get('/en/events');
$this->post('/it/login', $credentials);
```

Without the prefix the middleware chain does not set the locale correctly and
assertions on localized content will fail.

## Edge cases

### hideDefaultLocaleInURL = false (project default)

All locale codes appear in every URL, including the default locale. This is the
safest setting and avoids ambiguity in Folio URI matching. Do not change this
without reviewing all Folio `->uri()` registrations.

### Root URL redirect

A request to `/` (no locale) is caught by `LaravelLocalizationRedirectFilter` and
redirected to `/{detected-locale}/`. The detected locale comes from (in order):
session, cookie, `Accept-Language` header (if `useAcceptLanguageHeader=true`),
then `app.locale` config.

### Locale not in supportedLocales

If a request arrives with an unrecognized locale segment (e.g. `/xx/page`), the
middleware does not match it as a locale. The `SetFolioLocale` middleware falls
back to the default locale. The URL is still served if a Folio page matches.

### POST redirect issue

When `httpMethodsIgnored` does not include POST and a form submits to a non-localized
URL, the redirect converts POST to GET (HTTP 302 redirect). The project avoids this
by always localizing form actions and by keeping POST in `httpMethodsIgnored`.

### Route caching with translated routes

Standard `php artisan route:cache` does not work with translated routes. Use the
package commands instead:

```bash
php artisan route:trans:cache
php artisan route:trans:clear
php artisan route:trans:list en
```

For the LoadsTranslatedCachedRoutes trait, add it to `RouteServiceProvider` (pre-
Laravel 11). In Laravel 11+ this is not applicable as `RouteServiceProvider` is
replaced by `bootstrap/app.php`.

## Supported locales config structure

Each locale entry has these keys:

| Key | Description | Example |
|---|---|---|
| `name` | English name | `'Italian'` |
| `script` | ISO 15924 script code | `'Latn'` |
| `native` | Native name | `'italiano'` |
| `regional` | Regional locale string | `'it_IT'` |

The `regional` value is used by some PHP locale functions and by the `utf8suffix`
config when setting `setlocale()`.

## Quick reference: what to use where

| Situation | Correct call |
|---|---|
| Link to another page | `LaravelLocalization::localizeUrl('/path')` |
| Form action | `LaravelLocalization::localizeUrl('/submit')` |
| Language switcher href | `LaravelLocalization::getLocalizedURL($code, null, [], true)` |
| Current locale string | `LaravelLocalization::getCurrentLocale()` |
| Check if locale is active | `LaravelLocalization::getCurrentLocale() === $code` |
| Hreflang tags | `LaravelLocalization::getLocalizedURL($code, null, [], true)` |
| JSON-LD canonical URL | `LaravelLocalization::getLocalizedURL(LaravelLocalization::getCurrentLocale(), null, [], true)` |
| All supported locales | `LaravelLocalization::getSupportedLocales()` |
| Locale keys only | `LaravelLocalization::getSupportedLanguagesKeys()` |

## Files in this project

| File | Purpose |
|---|---|
| `laravel/config/laravellocalization.php` | Package configuration |
| `laravel/bootstrap/app.php` | Middleware alias registration |
| `laravel/Modules/Cms/app/Providers/FolioVoltServiceProvider.php` | Folio + locale URI registration |
| `laravel/Modules/Cms/app/Http/Middleware/SetFolioLocale.php` | Per-request locale resolution for Folio |
| `laravel/Themes/Meetup/resources/views/components/ui/language-switcher.blade.php` | Language switcher component |


<a id="laravel-localization-mcaa-reference-4c94deef99"></a>

## mcamara/laravel-localization: Riferimento per moduli e temi

Fonte `laravel-localization-mcaa-reference.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "mcamara/laravel-localization: Riferimento per moduli e temi"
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

# mcamara/laravel-localization: Riferimento per moduli e temi

## Scopo

Questo documento riassume come il package [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization) è usato nel progetto e come ogni modulo/tema può sfruttarlo.

## Funzionalità principali

- **Prefisso lingua in URL**: tutte le rotte pubbliche localizzate sono sotto `/{locale}/...` (es. `/it/`, `/en/events`).
- **Redirect**: richiesta senza locale → redirect con locale (da session, cookie o Accept-Language).
- **Helper**: generazione URL localizzati, locale corrente, lingue supportate, ordine lingue.
- **Translated routes** (opzionale): segmenti URL tradotti per lingua (es. `/en/about`, `/es/acerca`) tramite `lang/{locale}/routes.php` e `transRoute()`.
- **Route cache**: usare `php artisan route:trans:cache` e trait `LoadsTranslatedCachedRoutes`; non usare `route:cache` per le rotte localizzate.

## Configurazione

- **File**: `config/laravellocalization.php`.
- **supportedLocales**: array di lingue (es. `it`, `en`) con `name`, `script`, `native`, `regional`.
- **hideDefaultLocaleInURL**: se true, la lingua di default non appare in URL.
- **useAcceptLanguageHeader**: rilevamento lingua da browser.
- **localesOrder**: ordine delle lingue (es. per lo switcher).
- **httpMethodsIgnored**: metodi HTTP da non processare per redirect (es. POST, PUT, PATCH, DELETE).

## Uso obbligatorio in Blade (tutti i moduli e temi)

### Link

- Usare **sempre** `LaravelLocalization::localizeUrl($path)` per link verso pagine localizzate (path senza prefisso lingua).

```blade
<a href="{{ LaravelLocalization::localizeUrl('/') }}">Home</a>
<a href="{{ LaravelLocalization::localizeUrl('/events') }}">Events</a>
<a href="{{ LaravelLocalization::localizeUrl('/login') }}">Login</a>
```

### Form

- L’**action** di form (login, register, submit) deve essere localizzata, altrimenti il redirect cambia POST in GET e la validazione usa il locale sbagliato.

```blade
<form action="{{ LaravelLocalization::localizeUrl('/login') }}" method="POST">
```

### Language selector

- Per mantenere la pagina corrente e solo cambiare lingua: **`LaravelLocalization::getLocalizedURL($localeCode, null, [], true)`** (il quarto parametro `true` forza il locale in URL anche se `hideDefaultLocaleInURL` è true).
- Locale corrente: **`LaravelLocalization::getCurrentLocale()`**.
- Elenco lingue: **`LaravelLocalization::getSupportedLocales()`** o **`getLocalesOrder()`**.

## Come aiuta il modulo Lang

- Il modulo Lang **dipende** da mcamara/laravel-localization.
- Fornisce componenti Livewire/Blade per lo switcher lingua e le traduzioni.
- Tutte le view e i componenti che generano link devono usare gli helper sopra; non costruire URL a mano con `app()->getLocale()`.

## Come aiuta Cms (Folio + Volt)

- **FolioVoltServiceProvider** legge `config('laravellocalization.supportedLocales')` e registra Folio con **`->uri($locale)`** per ogni lingua.
- Middleware: **LocaleSessionRedirect**, **LaravelLocalizationRedirectFilter**; per ogni request viene impostato **`app()->setLocale($locale)`**.
- Le pagine pubbliche sono quindi sempre sotto `/{locale}/...`. Qualsiasi link da componenti (header, footer, blocchi) deve usare **`LaravelLocalization::localizeUrl($path)`**.

## Come aiuta Meetup (modulo e tema)

- Link a eventi, community, sponsors, login, register: **`LaravelLocalization::localizeUrl('/events')`** ecc.
- Header e footer: tutti i link già localizzati con `localizeUrl()`; language switcher con **getLocalizedURL($code, null, [], true)**.
- Nuovi link aggiunti in futuro devono seguire lo stesso pattern.

## Come aiuta User (auth)

- Form di login, registrazione, logout: **action** localizzata (es. `LaravelLocalization::localizeUrl('/login')`, `localizeUrl('/logout')`).
- Redirect dopo login/registrazione: verso URL localizzati.

## Test

- Nei test il package non conosce la rotta (bootstrap prima della request). Usare **refreshApplicationWithLocale($locale)**:
  - **putenv(LaravelLocalization::ENV_ROUTE_KEY . '=' . $locale)** prima della request.
  - **tearDown** (o afterEach) per pulire l’env.
- Effettuare le request con prefisso locale (es. `$this->get('/en/')`).

Vedi README del package per PHPUnit e Pest.

## Riferimenti

- [Regola progetto](../../../../.cursor/rules/laravel-localization-mcamara.mdc)
- [Memoria](../../../../.cursor/memories/laravel-localization-mcamara.md)
- [README mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
- [Meetup localization standard](../../meetup/docs/localization-standard.md)
- [Themes/Meetup localization standard](../../../themes/meetup/docs/localization-standard.md)


<a id="laravel-localization-mcamara-reference-05c201fef5"></a>

## mcamara/laravel-localization: Riferimento per moduli e temi

Fonte `laravel-localization-mcamara-reference.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "mcamara/laravel-localization: Riferimento per moduli e temi"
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

# mcamara/laravel-localization: Riferimento per moduli e temi

## Scopo

Questo documento riassume come il package [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization) è usato nel progetto e come ogni modulo/tema può sfruttarlo.

## Funzionalità principali

- **Prefisso lingua in URL**: tutte le rotte pubbliche localizzate sono sotto `/{locale}/...` (es. `/it/`, `/en/events`).
- **Redirect**: richiesta senza locale → redirect con locale (da session, cookie o Accept-Language).
- **Helper**: generazione URL localizzati, locale corrente, lingue supportate, ordine lingue.
- **Translated routes** (opzionale): segmenti URL tradotti per lingua (es. `/en/about`, `/es/acerca`) tramite `lang/{locale}/routes.php` e `transRoute()`.
- **Route cache**: usare `php artisan route:trans:cache` e trait `LoadsTranslatedCachedRoutes`; non usare `route:cache` per le rotte localizzate.

## Configurazione

- **File**: `config/laravellocalization.php`.
- **supportedLocales**: array di lingue (es. `it`, `en`) con `name`, `script`, `native`, `regional`.
- **hideDefaultLocaleInURL**: se true, la lingua di default non appare in URL.
- **useAcceptLanguageHeader**: rilevamento lingua da browser.
- **localesOrder**: ordine delle lingue (es. per lo switcher).
- **httpMethodsIgnored**: metodi HTTP da non processare per redirect (es. POST, PUT, PATCH, DELETE).

## Uso obbligatorio in Blade (tutti i moduli e temi)

### Link

- Usare **sempre** `LaravelLocalization::localizeUrl($path)` per link verso pagine localizzate (path senza prefisso lingua).

```blade
<a href="{{ LaravelLocalization::localizeUrl('/') }}">Home</a>
<a href="{{ LaravelLocalization::localizeUrl('/events') }}">Events</a>
<a href="{{ LaravelLocalization::localizeUrl('/login') }}">Login</a>
```

### Form

- L’**action** di form (login, register, submit) deve essere localizzata, altrimenti il redirect cambia POST in GET e la validazione usa il locale sbagliato.

```blade
<form action="{{ LaravelLocalization::localizeUrl('/login') }}" method="POST">
```

### Language selector

- Per mantenere la pagina corrente e solo cambiare lingua: **`LaravelLocalization::getLocalizedURL($localeCode, null, [], true)`** (il quarto parametro `true` forza il locale in URL anche se `hideDefaultLocaleInURL` è true).
- **Firma critica (D37):** `localizeURL($url, $locale = null)` vs `getLocalizedURL($locale, $url, ...)`. Mai passare un path (`/`, `/it`, `route(...)`) come primo argomento di `getLocalizedURL`: diventa “locale” e lancia `UnsupportedLocaleException`. Per localizzare un path usare `localizeURL($url)`.
- Locale corrente: **`LaravelLocalization::getCurrentLocale()`**.
- Elenco lingue: **`LaravelLocalization::getSupportedLocales()`** o **`getLocalesOrder()`**.

## Come aiuta il modulo Lang

- Il modulo Lang **dipende** da mcamara/laravel-localization.
- Fornisce componenti Livewire/Blade per lo switcher lingua e le traduzioni.
- Tutte le view e i componenti che generano link devono usare gli helper sopra; non costruire URL a mano con `app()->getLocale()`.

## Come aiuta Cms (Folio + Volt)

- **FolioVoltServiceProvider** legge `config('laravellocalization.supportedLocales')` e registra Folio con **`->uri($locale)`** per ogni lingua.
- Middleware: **LocaleSessionRedirect**, **LaravelLocalizationRedirectFilter**; per ogni request viene impostato **`app()->setLocale($locale)`**.
- Le pagine pubbliche sono quindi sempre sotto `/{locale}/...`. Qualsiasi link da componenti (header, footer, blocchi) deve usare **`LaravelLocalization::localizeUrl($path)`**.

## Come aiuta Meetup (modulo e tema)

- Link a eventi, community, sponsors, login, register: **`LaravelLocalization::localizeUrl('/events')`** ecc.
- Header e footer: tutti i link già localizzati con `localizeUrl()`; language switcher con **getLocalizedURL($code, null, [], true)**.
- Nuovi link aggiunti in futuro devono seguire lo stesso pattern.

## Come aiuta User (auth)

- Form di login, registrazione, logout: **action** localizzata (es. `LaravelLocalization::localizeUrl('/login')`, `localizeUrl('/logout')`).
- Redirect dopo login/registrazione: verso URL localizzati.

## Test

- Nei test il package non conosce la rotta (bootstrap prima della request). Usare **refreshApplicationWithLocale($locale)**:
  - **putenv(LaravelLocalization::ENV_ROUTE_KEY . '=' . $locale)** prima della request.
  - **tearDown** (o afterEach) per pulire l’env.
- Effettuare le request con prefisso locale (es. `$this->get('/en/')`).

Vedi README del package per PHPUnit e Pest.

## Riferimenti

- [Regola progetto](../../../../.cursor/rules/laravel-localization-mcamara.mdc)
- [Memoria](../../../../.cursor/memories/laravel-localization-mcamara.md)
- [README mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
- [Meetup localization standard](../../Meetup/docs/localization-standard.md)
- [Themes/Meetup localization standard](../../../Themes/Meetup/docs/localization-standard.md)


<a id="laravel-localization-reference-3725b909d0"></a>

## Laravel Localization Reference

Fonte `laravel-localization-reference.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Laravel Localization Reference"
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

# Laravel Localization Reference

## Overview

This document provides the complete reference for `mcamara/laravel-localization` package (v2.x) used in the <nome progetto> project.

## Installation

```bash
composer require mcamara/laravel-localization
```

## Configuration

Publish config:
```bash
php artisan vendor:publish --provider="Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider"
```

### Available Options (config/laravellocalization.php)

- **supportedLocales** - Languages supported by the app
- **useAcceptLanguageHeader** - Auto-detect language from browser
- **hideDefaultLocaleInURL** - Hide default locale in URL
- **localesOrder** - Sort languages in custom order
- **localesMapping** - Rename URL locales
- **urlsIgnored** - URLs to ignore
- **httpMethodsIgnored** - HTTP methods to ignore

## Middleware Registration (Laravel 11+)

In `bootstrap/app.php`:

```php
return Application::configure(basePath: dirname(__DIR__))
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'localize' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
            'localizationRedirect' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
            'localeSessionRedirect' => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
            'localeCookieRedirect' => \Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
            'localeViewPath' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
        ]);
    })
```

## Available Methods

### Getting Locale Information

| Method | Returns | Description |
|--------|---------|-------------|
| `getSupportedLocales()` | `array` | All supported locales with properties |
| `getSupportedLanguagesKeys()` | `array` | Array of locale keys only |
| `getLocalesOrder()` | `array` | Supported locales in custom order |
| `getCurrentLocale()` | `string` | Current locale key |
| `getCurrentLocaleName()` | `string` | Current locale English name |
| `getCurrentLocaleNative()` | `string` | Current locale native name |
| `getCurrentLocaleRegional()` | `string` | Current locale regional code |
| `getCurrentLocaleDirection()` | `string` | Current locale direction (ltr/rtl) |
| `getCurrentLocaleScript()` | `string` | Current locale script (Latn, Cyrl, etc.) |

### URL Generation

| Method | Usage |
|--------|-------|
| `getLocalizedURL($locale, $url)` | Get URL for specific locale |
| `getLocalizedURL($locale, null, [], true)` | Get current page in different locale |
| `localizeUrl($path)` | Get localized path in current locale |
| `getNonLocalizedURL($path)` | Get URL without locale prefix |
| `getURLFromRouteNameTranslated($locale, $routeName, $attributes)` | Get translated route |

### Setting Locale

| Method | Usage |
|--------|-------|
| `setLocale($locale)` | Set application locale |

## Usage Examples

### Language Selector

```blade
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <a href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
       rel="alternate"
       hreflang="{{ $localeCode }}">
        {{ $properties['native'] }}
    </a>
@endforeach
```

### Localized Links

```blade
{{-- Link to specific page in current locale --}}
<a href="{{ LaravelLocalization::localizeUrl('/about') }}">About</a>

{{-- Link to specific page in different locale --}}
<a href="{{ LaravelLocalization::getLocalizedURL('en', '/about') }}">About (EN)</a>

{{-- Keep current page, switch language --}}
<a href="{{ LaravelLocalization::getLocalizedURL('en', null, [], true) }}">English</a>
```

### Route Model Binding with Translated Routes

Create `lang/{locale}/routes.php`:

```php
// lang/en/routes.php
return [
    'about' => 'about',
    'events' => 'events/{event}',
];

// lang/it/routes.php
return [
    'about' => 'chi-siamo',
    'events' => 'eventi/{event}',
];
```

Use in routes:

```php
Route::group(['prefix' => LaravelLocalization::setLocale(), 'middleware' => ['localize']], function () {
    Route::get(LaravelLocalization::transRoute('routes.about'), fn () => view('about'));
});
```

## Testing

For tests, set locale manually:

```php
// PHPUnit
protected function refreshApplicationWithLocale(string $locale): void
{
    self::tearDown();
    putenv(\Mcamara\LaravelLocalization\LaravelLocalization::ENV_ROUTE_KEY . '=' . $locale);
    self::setUp();
}

// Pest
function refreshApplicationWithLocale(string $locale): void
{
    putenv(\Mcamara\LaravelLocalization\LaravelLocalization::ENV_ROUTE_KEY . '=' . $locale);
}
```

## Route Caching

This package requires special caching commands:

```bash
# Cache localized routes
php artisan route:trans:cache

# Clear cache
php artisan route:trans:clear

# List routes for locale
php artisan route:trans:list en
```

## Common Issues

### POST Not Working
Always localize action URLs in forms:
```blade
<form action="{{ LaravelLocalization::localizeUrl('/logout') }}" method="POST">
```

### Validation Messages in Wrong Locale
Same issue - localize POST URLs to prevent redirects that change locale.

## References

- [Official Documentation](https://github.com/mcamara/laravel-localization)
- [Laravel 13 Compatibility](#laravel-compatibility)


<a id="concept-1a4b3dc422"></a>

## Untitled Concept

Fonte `llm-wiki/_templates/concept.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "concept"
issues: []
discussions: []
title: "Untitled Concept"
type: concept
sources: ["raw/articles/source-filename.md"]
confidence: medium
created: {{date}}
updated: {{date}}
tags: [tag1, tag2]
related: []
status: draft
~~~

</details>

# {{title}}

## Summary

_One-sentence description of this concept._

## Context

_Why this concept exists, what problem it addresses._

## Details

_Main content explaining the concept with examples and code snippets._

## Implementation

_How this concept is implemented in our codebase (with file references)._

## Benefits

- Benefit 1
- Benefit 2

## Related Concepts

- [[related-concept-1]]
- [[related-concept-2]]
- [docs/wiki/concepts/project-concept](../../wiki/concepts/project-concept.md)


<a id="entity-72908149a3"></a>

## Entity Name

Fonte `llm-wiki/_templates/entity.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "entity"
issues: []
discussions: []
title: "Entity Name"
type: entity
sources: ["raw/articles/source-filename.md"]
confidence: high
created: {{date}}
updated: {{date}}
tags: [person, organization, module]
related: []
status: draft
~~~

</details>

# {{title}}

## Summary

_One-sentence description of this entity (person, organization, module, etc.)._

## Type

_Person | Organization | Module | Technology_

## Description

_Detailed description of the entity._

## Role in Project

_How this entity relates to the project, what role it plays._

## Key Contributions

- Contribution 1
- Contribution 2

## Related Pages

- [[concept-related-1]]
- [[decision-related-2]]


<a id="source-4d9fbb52d8"></a>

## Source Title

Fonte `llm-wiki/_templates/source.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "source"
issues: []
discussions: []
title: "Source Title"
type: source
sources: ["raw/articles/source-filename.md"]
confidence: high
created: {{date}}
updated: {{date}}
tags: [article, paper, documentation]
related: []
status: draft
~~~

</details>

# {{title}}

## Source

- **URL**: _[original URL if applicable]_
- **Author**: _Author name_
- **Date**: _Publication date_
- **Type**: _Article | Paper | Documentation | Book Chapter_

## Summary

_2-3 sentence summary of what this source covers._

## Key Takeaways

1. **Takeaway 1**: Brief explanation
2. **Takeaway 2**: Brief explanation
3. **Takeaway 3**: Brief explanation

## Key Concepts Extracted

- [[concept-1]] - Concept created/updated from this source
- [[concept-2]] - Concept created/updated from this source

## Relevant Quotes

> "Important quote from source" (Section/Paragraph)

## Notes

_Any additional notes, context, or observations._

## Action Items

- [ ] Create concept page for: _concept name_
- [ ] Cross-reference with: _existing page_
- [ ] Verify claim: _specific claim that needs verification_


<a id="index-f8a87b09f0"></a>

## Lang Module Wiki Index

Fonte `llm-wiki/index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Lang Module Wiki Index"
module: "Lang"
type: concept
tags: [migration, filament]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament"
related:
  - "./italian-text-refined-audit-report.md"
  - "../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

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

_No troubleshooting pages created yet_

---

## Statistics

- **Total Pages**: 0
- **Last Ingestion**: None yet
- **Last Lint**: None yet

## Project Wiki Cross-References

### Related Project Concepts

- [Laraxot Architecture](../../docs/wiki/concepts/laraxot-architecture.md)
- [Actions Over Services](../../docs/wiki/concepts/actions-over-services.md)
- [Actions Over Services](../../../../../docs/wiki/concepts/actions-over-services.md)
- [PHPStan Level 10](../../docs/wiki/concepts/phpstan-level10.md)

## Module's Role in Project

_Lang provides specific functionality for the Laraxot ecosystem._

See [project wiki](../index.md) for cross-module integration.


<a id="log-83653df804"></a>

## Lang Activity Log

Fonte `llm-wiki/log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Lang Activity Log"
module: "Lang"
type: concept
tags: [migration, filament]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament"
related:
  - "./italian-text-refined-audit-report.md"
  - "../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Lang Activity Log

> **Module**: Lang
> **Purpose**: Append-only chronological record of wiki activity
> **Created**: 2026-04-15

---

## [2026-04-15] maintenance | Initial wiki setup
- Created: llm-wiki/ directory structure
- Created: AGENTS.md (agent instructions)
- Created: index.md (content catalog)
- Created: log.md (this file)
- Directories initialized:
  - raw/{decisions,patterns,troubleshooting,articles}
  - concepts/, entities/, sources/, comparisons/
  - decisions/, troubleshooting/, _archive/, _templates/
- Commit: docs: initialize Lang module wiki

---

_Log entries appended chronologically below_


<a id="mcaa-implementation-guide-ae9366ab41"></a>

## Guida all'Implementazione di mcamara/laravel-localization

Fonte `mcaa-implementation-guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Guida all'Implementazione di mcamara/laravel-localization"
module: "Lang"
type: how-to
tags: [guida, migrazione, step, by]
created: 2026-07-14
updated: 2026-07-14
qmd: "guida migrazione step by step"
related:
  - "./italian-text-refined-audit-report.md"
status: superseded
superseded_by: mcaa-implementation.md
~~~

</details>

# Guida all'Implementazione di mcamara/laravel-localization

## Indice
1. [Panoramica](#panoramica)
2. [Installazione](#installazione)
3. [Configurazione](#configurazione)
4. [Gestione delle Route](#gestione-delle-route)
5. [Interruttore di Lingua](#interruttore-di-lingua)
6. [Traduzione delle Route](#traduzione-delle-route)
7. [Gestione della Cache](#gestione-della-cache)
8. [Risoluzione dei Problemi](#risoluzione-dei-problemi)
9. [Best Practice](#best-practice)

## Panoramica

Il pacchetto `mcamara/laravel-localization` fornisce un sistema completo per la gestione della localizzazione in Laravel, con particolare attenzione alla traduzione delle route e alla gestione delle lingue.

## Installazione

1. Installa il pacchetto tramite Composer:
   ```bash
   composer require mcamara/laravel-localization
   ```

2. Pubblica i file di configurazione:
   ```bash
   php artisan vendor:publish --provider="Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider"
   ```

3. Registra i middleware in `app/Http/Kernel.php`:
   ```php
   protected $middleware = [
       // ...
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
       \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
   ];
   ```

## Configurazione

Modifica `config/laravellocalization.php` per definire le lingue supportate:

```php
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

// Nascondi la lingua predefinita nell'URL
'hideDefaultLocaleInURL' => true,
```

## Gestione delle Route

Raggruppa le tue route web con il prefisso della lingua:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect']
], function () {
    // Le tue route qui
    Route::get('/', [HomeController::class, 'index'])->name('home');
});
```

## Interruttore di Lingua

Aggiungi un selettore di lingua alla tua vista:

```blade
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <a rel="alternate" hreflang="{{ $localeCode }}"
       href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
       class="{{ $localeCode === app()->getLocale() ? 'active' : '' }}">
        {{ strtoupper($localeCode) }}
    </a>
@endforeach
```

## Traduzione delle Route

1. Attiva il middleware `localize` nel gruppo di route:
   ```php
   'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localize']
   ```

2. Crea i file di traduzione per le route in `resources/lang/{locale}/routes.php`:
   ```php
   // resources/lang/it/routes.php
   return [
       'about' => 'chi-siamo',
       'contact' => 'contatti',
   ];
   ```

3. Usa le route tradotte:
   ```php
   Route::get(LaravelLocalization::transRoute('routes.about'), [AboutController::class, 'index']);
   ```

## Gestione della Cache

Per la cache delle route, utilizza i comandi dedicati:

```bash
# Cache delle route tradotte
php artisan route:trans:cache

# Pulizia della cache
php artisan route:trans:clear

# Visualizza le route tradotte
php artisan route:trans:list it
```

## Risoluzione dei Problemi

### Livewire e Route Localizzate

Per risolvere i problemi con Livewire, aggiungi nel `AppServiceProvider`:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Livewire\Livewire;

public function boot()
{
    Livewire::setUpdateRoute(function ($handle) {
        return Route::post('/livewire/update', $handle)
            ->middleware('web')
            ->prefix(LaravelLocalization::setLocale());
    });
}
```

### Route API

Per le route API, crea un gruppo separato senza middleware di localizzazione:

```php
Route::prefix('api')->group(function () {
    Route::post('/queue-check', [QueueController::class, 'check']);
});
```

## Best Practice

1. **Struttura delle Cartelle**
   - Mantieni le traduzioni in `resources/lang/{locale}/`
   - Organizza le traduzioni per modulo/funzionalità

2. **Gestione delle Chiavi**
   - Usa nomi descrittivi per le chiavi di traduzione
   - Raggruppa le chiavi correlate
   - Documenta le chiavi di traduzione

3. **Performance**
   - Abilita la cache in produzione
   - Usa `route:trans:cache` invece di `route:cache`
   - Monitora le traduzioni mancanti

4. **Manutenzione**
   - Aggiorna regolarmente il pacchetto
   - Verifica le traduzioni mancanti
   - Esegui test sulle diverse lingue

## Riferimenti

- [Documentazione Ufficiale](https://github.com/mcamara/laravel-localization)
- [Laravel Daily Tutorial](https://laraveldaily.com/lesson/multi-language-laravel/mcamara-laravel-localization)
# Guida all'Implementazione di mcamara/laravel-localization

## Indice
1. [Panoramica](#panoramica)
2. [Installazione](#installazione)
3. [Configurazione](#configurazione)
4. [Gestione delle Route](#gestione-delle-route)
5. [Interruttore di Lingua](#interruttore-di-lingua)
6. [Traduzione delle Route](#traduzione-delle-route)
7. [Gestione della Cache](#gestione-della-cache)
8. [Risoluzione dei Problemi](#risoluzione-dei-problemi)
9. [Best Practice](#best-practice)

## Panoramica

Il pacchetto `mcamara/laravel-localization` fornisce un sistema completo per la gestione della localizzazione in Laravel, con particolare attenzione alla traduzione delle route e alla gestione delle lingue.

## Installazione

1. Installa il pacchetto tramite Composer:
   ```bash
   composer require mcamara/laravel-localization
   ```

2. Pubblica i file di configurazione:
   ```bash
   php artisan vendor:publish --provider="Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider"
   ```

3. Registra i middleware in `app/Http/Kernel.php`:
   ```php
   protected $middleware = [
       // ...
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
       \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
   ];
   ```

## Configurazione

Modifica `config/laravellocalization.php` per definire le lingue supportate:

```php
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

// Nascondi la lingua predefinita nell'URL
'hideDefaultLocaleInURL' => true,
```

## Gestione delle Route

Raggruppa le tue route web con il prefisso della lingua:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect']
], function () {
    // Le tue route qui
    Route::get('/', [HomeController::class, 'index'])->name('home');
});
```

## Interruttore di Lingua

Aggiungi un selettore di lingua alla tua vista:

```blade
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <a rel="alternate" hreflang="{{ $localeCode }}"
       href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
       class="{{ $localeCode === app()->getLocale() ? 'active' : '' }}">
        {{ strtoupper($localeCode) }}
    </a>
@endforeach
```

## Traduzione delle Route

1. Attiva il middleware `localize` nel gruppo di route:
   ```php
   'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localize']
   ```

2. Crea i file di traduzione per le route in `resources/lang/{locale}/routes.php`:
   ```php
   // resources/lang/it/routes.php
   return [
       'about' => 'chi-siamo',
       'contact' => 'contatti',
   ];
   ```

3. Usa le route tradotte:
   ```php
   Route::get(LaravelLocalization::transRoute('routes.about'), [AboutController::class, 'index']);
   ```

## Gestione della Cache

Per la cache delle route, utilizza i comandi dedicati:

```bash
# Cache delle route tradotte
php artisan route:trans:cache

# Pulizia della cache
php artisan route:trans:clear

# Visualizza le route tradotte
php artisan route:trans:list it
```

## Risoluzione dei Problemi

### Livewire e Route Localizzate

Per risolvere i problemi con Livewire, aggiungi nel `AppServiceProvider`:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Livewire\Livewire;

public function boot()
{
    Livewire::setUpdateRoute(function ($handle) {
        return Route::post('/livewire/update', $handle)
            ->middleware('web')
            ->prefix(LaravelLocalization::setLocale());
    });
}
```

### Route API

Per le route API, crea un gruppo separato senza middleware di localizzazione:

```php
Route::prefix('api')->group(function () {
    Route::post('/queue-check', [QueueController::class, 'check']);
});
```

## Best Practice

1. **Struttura delle Cartelle**
   - Mantieni le traduzioni in `resources/lang/{locale}/`
   - Organizza le traduzioni per modulo/funzionalità

2. **Gestione delle Chiavi**
   - Usa nomi descrittivi per le chiavi di traduzione
   - Raggruppa le chiavi correlate
   - Documenta le chiavi di traduzione

3. **Performance**
   - Abilita la cache in produzione
   - Usa `route:trans:cache` invece di `route:cache`
   - Monitora le traduzioni mancanti

4. **Manutenzione**
   - Aggiorna regolarmente il pacchetto
   - Verifica le traduzioni mancanti
   - Esegui test sulle diverse lingue

## Riferimenti

- [Documentazione Ufficiale](https://github.com/mcamara/laravel-localization)
- [Laravel Daily Tutorial](https://laraveldaily.com/lesson/multi-language-laravel/mcamara-laravel-localization)
# Guida all'Implementazione di mcamara/laravel-localization

## Indice
1. [Panoramica](#panoramica)
2. [Installazione](#installazione)
3. [Configurazione](#configurazione)
4. [Gestione delle Route](#gestione-delle-route)
5. [Interruttore di Lingua](#interruttore-di-lingua)
6. [Traduzione delle Route](#traduzione-delle-route)
7. [Gestione della Cache](#gestione-della-cache)
8. [Risoluzione dei Problemi](#risoluzione-dei-problemi)
9. [Best Practice](#best-practice)

## Panoramica

Il pacchetto `mcamara/laravel-localization` fornisce un sistema completo per la gestione della localizzazione in Laravel, con particolare attenzione alla traduzione delle route e alla gestione delle lingue.

## Installazione

1. Installa il pacchetto tramite Composer:
   ```bash
   composer require mcamara/laravel-localization
   ```

2. Pubblica i file di configurazione:
   ```bash
   php artisan vendor:publish --provider="Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider"
   ```

3. Registra i middleware in `app/Http/Kernel.php`:
   ```php
   protected $middleware = [
       // ...
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
       \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
   ];
   ```

## Configurazione

Modifica `config/laravellocalization.php` per definire le lingue supportate:

```php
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

// Nascondi la lingua predefinita nell'URL
'hideDefaultLocaleInURL' => true,
```

## Gestione delle Route

Raggruppa le tue route web con il prefisso della lingua:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect']
], function () {
    // Le tue route qui
    Route::get('/', [HomeController::class, 'index'])->name('home');
});
```

## Interruttore di Lingua

Aggiungi un selettore di lingua alla tua vista:

```blade
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <a rel="alternate" hreflang="{{ $localeCode }}"
       href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
       class="{{ $localeCode === app()->getLocale() ? 'active' : '' }}">
        {{ strtoupper($localeCode) }}
    </a>
@endforeach
```

## Traduzione delle Route

1. Attiva il middleware `localize` nel gruppo di route:
   ```php
   'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localize']
   ```

2. Crea i file di traduzione per le route in `resources/lang/{locale}/routes.php`:
   ```php
   // resources/lang/it/routes.php
   return [
       'about' => 'chi-siamo',
       'contact' => 'contatti',
   ];
   ```

3. Usa le route tradotte:
   ```php
   Route::get(LaravelLocalization::transRoute('routes.about'), [AboutController::class, 'index']);
   ```

## Gestione della Cache

Per la cache delle route, utilizza i comandi dedicati:

```bash
# Cache delle route tradotte
php artisan route:trans:cache

# Pulizia della cache
php artisan route:trans:clear

# Visualizza le route tradotte
php artisan route:trans:list it
```

## Risoluzione dei Problemi

### Livewire e Route Localizzate

Per risolvere i problemi con Livewire, aggiungi nel `AppServiceProvider`:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Livewire\Livewire;

public function boot()
{
    Livewire::setUpdateRoute(function ($handle) {
        return Route::post('/livewire/update', $handle)
            ->middleware('web')
            ->prefix(LaravelLocalization::setLocale());
    });
}
```

### Route API

Per le route API, crea un gruppo separato senza middleware di localizzazione:

```php
Route::prefix('api')->group(function () {
    Route::post('/queue-check', [QueueController::class, 'check']);
});
```

## Best Practice

1. **Struttura delle Cartelle**
   - Mantieni le traduzioni in `resources/lang/{locale}/`
   - Organizza le traduzioni per modulo/funzionalità

2. **Gestione delle Chiavi**
   - Usa nomi descrittivi per le chiavi di traduzione
   - Raggruppa le chiavi correlate
   - Documenta le chiavi di traduzione

3. **Performance**
   - Abilita la cache in produzione
   - Usa `route:trans:cache` invece di `route:cache`
   - Monitora le traduzioni mancanti

4. **Manutenzione**
   - Aggiorna regolarmente il pacchetto
   - Verifica le traduzioni mancanti
   - Esegui test sulle diverse lingue

## Riferimenti

- [Documentazione Ufficiale](https://github.com/mcamara/laravel-localization)
- [Laravel Daily Tutorial](https://laraveldaily.com/lesson/multi-language-laravel/mcamara-laravel-localization)


<a id="mcamara-implementation-guide-95d4230a27"></a>

## Guida all'Implementazione di mcamara/laravel-localization

Fonte `mcamara-implementation-guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Guida all'Implementazione di mcamara/laravel-localization"
module: "Lang"
type: how-to
tags: [google, translate]
created: 2026-07-14
updated: 2026-07-14
qmd: "google translate"
related:
  - "./italian-text-refined-audit-report.md"
status: superseded
superseded_by: mcaa-implementation.md
~~~

</details>

# Guida all'Implementazione di mcamara/laravel-localization

## Indice
1. [Panoramica](#panoramica)
2. [Installazione](#installazione)
3. [Configurazione](#configurazione)
4. [Gestione delle Route](#gestione-delle-route)
5. [Interruttore di Lingua](#interruttore-di-lingua)
6. [Traduzione delle Route](#traduzione-delle-route)
7. [Gestione della Cache](#gestione-della-cache)
8. [Risoluzione dei Problemi](#risoluzione-dei-problemi)
9. [Best Practice](#best-practice)

## Panoramica

Il pacchetto `mcamara/laravel-localization` fornisce un sistema completo per la gestione della localizzazione in Laravel, con particolare attenzione alla traduzione delle route e alla gestione delle lingue.

## Installazione

1. Installa il pacchetto tramite Composer:
   ```bash
   composer require mcamara/laravel-localization
   ```

2. Pubblica i file di configurazione:
   ```bash
   php artisan vendor:publish --provider="Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider"
   ```

3. Registra i middleware in `app/Http/Kernel.php`:
   ```php
   protected $middleware = [
       // ...
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
       \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
   ];
   ```

## Configurazione

Modifica `config/laravellocalization.php` per definire le lingue supportate:

```php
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

// Nascondi la lingua predefinita nell'URL
'hideDefaultLocaleInURL' => true,
```

## Gestione delle Route

Raggruppa le tue route web con il prefisso della lingua:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect']
], function () {
    // Le tue route qui
    Route::get('/', [HomeController::class, 'index'])->name('home');
});
```

## Interruttore di Lingua

Aggiungi un selettore di lingua alla tua vista:

```blade
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <a rel="alternate" hreflang="{{ $localeCode }}"
       href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
       class="{{ $localeCode === app()->getLocale() ? 'active' : '' }}">
        {{ strtoupper($localeCode) }}
    </a>
@endforeach
```

## Traduzione delle Route

1. Attiva il middleware `localize` nel gruppo di route:
   ```php
   'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localize']
   ```

2. Crea i file di traduzione per le route in `resources/lang/{locale}/routes.php`:
   ```php
   // resources/lang/it/routes.php
   return [
       'about' => 'chi-siamo',
       'contact' => 'contatti',
   ];
   ```

3. Usa le route tradotte:
   ```php
   Route::get(LaravelLocalization::transRoute('routes.about'), [AboutController::class, 'index']);
   ```

## Gestione della Cache

Per la cache delle route, utilizza i comandi dedicati:

```bash
# Cache delle route tradotte
php artisan route:trans:cache

# Pulizia della cache
php artisan route:trans:clear

# Visualizza le route tradotte
php artisan route:trans:list it
```

## Risoluzione dei Problemi

### Livewire e Route Localizzate

Per risolvere i problemi con Livewire, aggiungi nel `AppServiceProvider`:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Livewire\Livewire;

public function boot()
{
    Livewire::setUpdateRoute(function ($handle) {
        return Route::post('/livewire/update', $handle)
            ->middleware('web')
            ->prefix(LaravelLocalization::setLocale());
    });
}
```

### Route API

Per le route API, crea un gruppo separato senza middleware di localizzazione:

```php
Route::prefix('api')->group(function () {
    Route::post('/queue-check', [QueueController::class, 'check']);
});
```

## Best Practice

1. **Struttura delle Cartelle**
   - Mantieni le traduzioni in `resources/lang/{locale}/`
   - Organizza le traduzioni per modulo/funzionalità

2. **Gestione delle Chiavi**
   - Usa nomi descrittivi per le chiavi di traduzione
   - Raggruppa le chiavi correlate
   - Documenta le chiavi di traduzione

3. **Performance**
   - Abilita la cache in produzione
   - Usa `route:trans:cache` invece di `route:cache`
   - Monitora le traduzioni mancanti

4. **Manutenzione**
   - Aggiorna regolarmente il pacchetto
   - Verifica le traduzioni mancanti
   - Esegui test sulle diverse lingue

## Riferimenti

- [Documentazione Ufficiale](https://github.com/mcamara/laravel-localization)
- [Laravel Daily Tutorial](https://laraveldaily.com/lesson/multi-language-laravel/mcamara-laravel-localization)
# Guida all'Implementazione di mcamara/laravel-localization

## Indice
1. [Panoramica](#panoramica)
2. [Installazione](#installazione)
3. [Configurazione](#configurazione)
4. [Gestione delle Route](#gestione-delle-route)
5. [Interruttore di Lingua](#interruttore-di-lingua)
6. [Traduzione delle Route](#traduzione-delle-route)
7. [Gestione della Cache](#gestione-della-cache)
8. [Risoluzione dei Problemi](#risoluzione-dei-problemi)
9. [Best Practice](#best-practice)

## Panoramica

Il pacchetto `mcamara/laravel-localization` fornisce un sistema completo per la gestione della localizzazione in Laravel, con particolare attenzione alla traduzione delle route e alla gestione delle lingue.

## Installazione

1. Installa il pacchetto tramite Composer:
   ```bash
   composer require mcamara/laravel-localization
   ```

2. Pubblica i file di configurazione:
   ```bash
   php artisan vendor:publish --provider="Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider"
   ```

3. Registra i middleware in `app/Http/Kernel.php`:
   ```php
   protected $middleware = [
       // ...
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
       \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
   ];
   ```

## Configurazione

Modifica `config/laravellocalization.php` per definire le lingue supportate:

```php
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

// Nascondi la lingua predefinita nell'URL
'hideDefaultLocaleInURL' => true,
```

## Gestione delle Route

Raggruppa le tue route web con il prefisso della lingua:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect']
], function () {
    // Le tue route qui
    Route::get('/', [HomeController::class, 'index'])->name('home');
});
```

## Interruttore di Lingua

Aggiungi un selettore di lingua alla tua vista:

```blade
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <a rel="alternate" hreflang="{{ $localeCode }}"
       href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
       class="{{ $localeCode === app()->getLocale() ? 'active' : '' }}">
        {{ strtoupper($localeCode) }}
    </a>
@endforeach
```

## Traduzione delle Route

1. Attiva il middleware `localize` nel gruppo di route:
   ```php
   'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localize']
   ```

2. Crea i file di traduzione per le route in `resources/lang/{locale}/routes.php`:
   ```php
   // resources/lang/it/routes.php
   return [
       'about' => 'chi-siamo',
       'contact' => 'contatti',
   ];
   ```

3. Usa le route tradotte:
   ```php
   Route::get(LaravelLocalization::transRoute('routes.about'), [AboutController::class, 'index']);
   ```

## Gestione della Cache

Per la cache delle route, utilizza i comandi dedicati:

```bash
# Cache delle route tradotte
php artisan route:trans:cache

# Pulizia della cache
php artisan route:trans:clear

# Visualizza le route tradotte
php artisan route:trans:list it
```

## Risoluzione dei Problemi

### Livewire e Route Localizzate

Per risolvere i problemi con Livewire, aggiungi nel `AppServiceProvider`:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Livewire\Livewire;

public function boot()
{
    Livewire::setUpdateRoute(function ($handle) {
        return Route::post('/livewire/update', $handle)
            ->middleware('web')
            ->prefix(LaravelLocalization::setLocale());
    });
}
```

### Route API

Per le route API, crea un gruppo separato senza middleware di localizzazione:

```php
Route::prefix('api')->group(function () {
    Route::post('/queue-check', [QueueController::class, 'check']);
});
```

## Best Practice

1. **Struttura delle Cartelle**
   - Mantieni le traduzioni in `resources/lang/{locale}/`
   - Organizza le traduzioni per modulo/funzionalità

2. **Gestione delle Chiavi**
   - Usa nomi descrittivi per le chiavi di traduzione
   - Raggruppa le chiavi correlate
   - Documenta le chiavi di traduzione

3. **Performance**
   - Abilita la cache in produzione
   - Usa `route:trans:cache` invece di `route:cache`
   - Monitora le traduzioni mancanti

4. **Manutenzione**
   - Aggiorna regolarmente il pacchetto
   - Verifica le traduzioni mancanti
   - Esegui test sulle diverse lingue

## Riferimenti

- [Documentazione Ufficiale](https://github.com/mcamara/laravel-localization)
- [Laravel Daily Tutorial](https://laraveldaily.com/lesson/multi-language-laravel/mcamara-laravel-localization)
# Guida all'Implementazione di mcamara/laravel-localization

## Indice
1. [Panoramica](#panoramica)
2. [Installazione](#installazione)
3. [Configurazione](#configurazione)
4. [Gestione delle Route](#gestione-delle-route)
5. [Interruttore di Lingua](#interruttore-di-lingua)
6. [Traduzione delle Route](#traduzione-delle-route)
7. [Gestione della Cache](#gestione-della-cache)
8. [Risoluzione dei Problemi](#risoluzione-dei-problemi)
9. [Best Practice](#best-practice)

## Panoramica

Il pacchetto `mcamara/laravel-localization` fornisce un sistema completo per la gestione della localizzazione in Laravel, con particolare attenzione alla traduzione delle route e alla gestione delle lingue.

## Installazione

1. Installa il pacchetto tramite Composer:
   ```bash
   composer require mcamara/laravel-localization
   ```

2. Pubblica i file di configurazione:
   ```bash
   php artisan vendor:publish --provider="Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider"
   ```

3. Registra i middleware in `app/Http/Kernel.php`:
   ```php
   protected $middleware = [
       // ...
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
       \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
   ];
   ```

## Configurazione

Modifica `config/laravellocalization.php` per definire le lingue supportate:

```php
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

// Nascondi la lingua predefinita nell'URL
'hideDefaultLocaleInURL' => true,
```

## Gestione delle Route

Raggruppa le tue route web con il prefisso della lingua:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect']
], function () {
    // Le tue route qui
    Route::get('/', [HomeController::class, 'index'])->name('home');
});
```

## Interruttore di Lingua

Aggiungi un selettore di lingua alla tua vista:

```blade
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <a rel="alternate" hreflang="{{ $localeCode }}"
       href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
       class="{{ $localeCode === app()->getLocale() ? 'active' : '' }}">
        {{ strtoupper($localeCode) }}
    </a>
@endforeach
```

## Traduzione delle Route

1. Attiva il middleware `localize` nel gruppo di route:
   ```php
   'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localize']
   ```

2. Crea i file di traduzione per le route in `resources/lang/{locale}/routes.php`:
   ```php
   // resources/lang/it/routes.php
   return [
       'about' => 'chi-siamo',
       'contact' => 'contatti',
   ];
   ```

3. Usa le route tradotte:
   ```php
   Route::get(LaravelLocalization::transRoute('routes.about'), [AboutController::class, 'index']);
   ```

## Gestione della Cache

Per la cache delle route, utilizza i comandi dedicati:

```bash
# Cache delle route tradotte
php artisan route:trans:cache

# Pulizia della cache
php artisan route:trans:clear

# Visualizza le route tradotte
php artisan route:trans:list it
```

## Risoluzione dei Problemi

### Livewire e Route Localizzate

Per risolvere i problemi con Livewire, aggiungi nel `AppServiceProvider`:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Livewire\Livewire;

public function boot()
{
    Livewire::setUpdateRoute(function ($handle) {
        return Route::post('/livewire/update', $handle)
            ->middleware('web')
            ->prefix(LaravelLocalization::setLocale());
    });
}
```

### Route API

Per le route API, crea un gruppo separato senza middleware di localizzazione:

```php
Route::prefix('api')->group(function () {
    Route::post('/queue-check', [QueueController::class, 'check']);
});
```

## Best Practice

1. **Struttura delle Cartelle**
   - Mantieni le traduzioni in `resources/lang/{locale}/`
   - Organizza le traduzioni per modulo/funzionalità

2. **Gestione delle Chiavi**
   - Usa nomi descrittivi per le chiavi di traduzione
   - Raggruppa le chiavi correlate
   - Documenta le chiavi di traduzione

3. **Performance**
   - Abilita la cache in produzione
   - Usa `route:trans:cache` invece di `route:cache`
   - Monitora le traduzioni mancanti

4. **Manutenzione**
   - Aggiorna regolarmente il pacchetto
   - Verifica le traduzioni mancanti
   - Esegui test sulle diverse lingue

## Riferimenti

- [Documentazione Ufficiale](https://github.com/mcamara/laravel-localization)
- [Laravel Daily Tutorial](https://laraveldaily.com/lesson/multi-language-laravel/mcamara-laravel-localization)


<a id="mcamara-implementation-guide-68abe535e1"></a>

## Guida all'Implementazione di mcamara/laravel-localization

Fonte `mcamara_implementation_guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Guida all'Implementazione di mcamara/laravel-localization"
type: alias
status: superseded
canonical: "MCAMARA_IMPLEMENTATION_GUIDE.md"
qmd: "mcamara_implementation_guide alias superseded"
~~~

</details>

# Guida all'Implementazione di mcamara/laravel-localization

Documento identico al canonico: [MCAMARA_IMPLEMENTATION_GUIDE.md](raccolta-conoscenza.md#mcamara-implementation-guide-652f85fd0e).

Canonico: `laravel/Modules/Lang/docs/MCAMARA_IMPLEMENTATION_GUIDE.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="pdf-translation-guide-5c3ddd2b9f"></a>

## PDF Translation Guide - HTML2PDF Integration

Fonte `pdf-translation-guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "PDF Translation Guide - HTML2PDF Integration"
module: "Lang"
type: how-to
tags: [test, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "test 1"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# PDF Translation Guide - HTML2PDF Integration

## 📋 Overview

Guida completa per generare documenti PDF multilingua utilizzando HTML2PDF con il sistema di traduzione del modulo Lang.

---

## 🎯 Funzionalità PDF Multilingua

### 1. Traduzione Automatica Template

Generazione PDF con traduzione automatica basata sulla lingua corrente:

```php
use Modules\Lang\Services\PdfTranslationService;

// Generate PDF with current locale
$pdf = app(PdfTranslationService::class)->generatePdf([
    'template' => 'invoice',
    'data' => $invoiceData,
    'auto_translate' => true,
]);
```

### 2. PDF Multi-Lingua

Generazione dello stesso PDF in più lingue:

```php
// Generate PDF in multiple languages
$pdfService = app(PdfTranslationService::class);

foreach (['it', 'en', 'de'] as $locale) {
    $pdf = $pdfService->generatePdf([
        'template' => 'contract',
        'locale' => $locale,
        'data' => $contractData,
    ]);

    // Save PDF with locale suffix
    file_put_contents("contract_{$locale}.pdf", $pdf);
}
```

### 3. PDF con Placeholder Dinamici

Utilizzo di placeholder con parametri tradotti:

```blade
{{-- resources/views/pdf/dynamic-content.blade.php --}}
<page>
    <div>
        <h1>{{ __('lang::pdf.welcome', ['name' => $user->name]) }}</h1>
        <p>{{ __('lang::pdf.document_date', ['date' => now()->format('d/m/Y')]) }}</p>

        @foreach($items as $item)
        <div>
            <strong>{{ __('lang::pdf.item') }}:</strong> {{ $item->name }}
            <span>{{ __('lang::pdf.price') }}:</span> €{{ number_format($item->price, 2) }}
        </div>
        @endforeach
    </div>
</page>
```

---

## 🏗️ Architettura PDF Translation

### 1. PDF Translation Service

```php
<?php

namespace Modules\Lang\Services;

use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;

class PdfTranslationService
{
    public function generatePdf(array $options = []): string
    {
        try {
            // Set locale for translations
            $locale = $options['locale'] ?? app()->getLocale();
            app()->setLocale($locale);

            // Prepare translated data
            $translatedData = $this->translateData($options['data'], $locale);

            // Render template with translations
            $html = view($options['template'], [
                'data' => $translatedData,
                'locale' => $locale,
                'translations' => $this->getTranslations($locale),
            ])->render();

            // Clean HTML for HTML2PDF
            $html = $this->cleanHtmlForPdf($html);

            // Generate PDF
            $html2pdf = new Html2Pdf(
                $options['orientation'] ?? 'P',
                $options['format'] ?? 'A4',
                $locale,
                true,
                'UTF-8',
                $options['margins'] ?? [15, 20, 15, 20]
            );

            $html2pdf->setDefaultFont($this->getFontForLocale($locale));
            $html2pdf->writeHTML($html);

            return $html2pdf->output('', 'S');

        } catch (Html2PdfException $e) {
            $html2pdf->clean();
            throw new PdfTranslationException('Failed to generate translated PDF: ' . $e->getMessage());
        }
    }

    private function translateData(array $data, string $locale): array
    {
        $translator = app('translator');

        return collect($data)->mapWithKeys(function ($value, $key) use ($translator, $locale) {
            if (is_string($value) && str_starts_with($value, 'lang::')) {
                return [$key => $translator->get($value, [], $locale)];
            }

            if (is_array($value)) {
                return [$key => $this->translateData($value, $locale)];
            }

            return [$key => $value];
        })->toArray();
    }

    private function getTranslations(string $locale): array
    {
        return [
            'months' => [
                'january' => __('lang::months.january', [], $locale),
                'february' => __('lang::months.february', [], $locale),
                // ... other months
            ],
            'formats' => [
                'date' => __('lang::formats.date', [], $locale),
                'datetime' => __('lang::formats.datetime', [], $locale),
                'currency' => __('lang::formats.currency', [], $locale),
            ],
        ];
    }

    private function getFontForLocale(string $locale): string
    {
        return match($locale) {
            'it', 'de', 'fr' => 'Helvetica',
            'en' => 'Times-Roman',
            default => 'Helvetica',
        };
    }

    private function cleanHtmlForPdf(string $html): string
    {
        // Remove script tags
        $html = preg_replace('/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/mi', '', $html);

        // Remove style tags (HTML2PDF doesn't support them)
        $html = preg_replace('/<style\b[^<]*(?:(?!<\/style>)<[^<]*)*<\/style>/mi', '', $html);

        // Convert special characters
        $html = str_replace('&nbsp;', ' ', $html);

        return $html;
    }
}
```

### 2. Multi-Lingua PDF Generator

```php
class MultiLinguaPdfGenerator
{
    public function generateForAllLocales(array $options): array
    {
        $locales = $options['locales'] ?? ['it', 'en'];
        $results = [];

        foreach ($locales as $locale) {
            try {
                $pdf = app(PdfTranslationService::class)->generatePdf([
                    'template' => $options['template'],
                    'locale' => $locale,
                    'data' => $options['data'],
                    'filename' => str_replace('.pdf', "_{$locale}.pdf", $options['filename'] ?? 'document.pdf'),
                ]);

                $results[$locale] = [
                    'success' => true,
                    'content' => $pdf,
                    'size' => strlen($pdf),
                ];

            } catch (Exception $e) {
                $results[$locale] = [
                    'success' => false,
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $results;
    }
}
```

---

## 📄 Template PDF Multilingua

### 1. Fattura Multilingua

```blade
{{-- resources/views/pdf/invoice.blade.php --}}
<page backtop="20mm" backbottom="20mm" backleft="25mm" backright="25mm">
    <page_header>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 50%;">
                    <h1 style="font-size: 14pt; margin: 0;">
                        {{ __('lang::invoice.title') }}
                    </h1>
                    <p style="font-size: 10pt; margin: 3mm 0 0 0;">
                        {{ __('lang::invoice.number') }}: {{ $invoice->number }}
                    </p>
                </td>
                <td style="width: 50%; text-align: right; font-size: 9pt;">
                    {{ __('lang::invoice.date') }}: {{ $invoice->date->format('d/m/Y') }}<br>
                    {{ __('lang::invoice.due_date') }}: {{ $invoice->due_date->format('d/m/Y') }}
                </td>
            </tr>
        </table>
    </page_header>

    <div style="margin: 15mm 0;">
        <!-- Client Information -->
        <div style="margin-bottom: 10mm;">
            <h2 style="font-size: 12pt;">
                {{ __('lang::invoice.billing_address') }}
            </h2>
            <div style="font-size: 10pt;">
                {{ $client->name }}<br>
                {{ $client->address }}<br>
                {{ $client->city }}, {{ $client->postal_code }}<br>
                {{ $client->country }}
            </div>
        </div>

        <!-- Invoice Items -->
        <h2 style="font-size: 12pt; margin-bottom: 5mm;">
            {{ __('lang::invoice.items') }}
        </h2>

        <table style="width: 100%; border-collapse: collapse;">
            <tr style="background-color: #e9ecef;">
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 9pt; text-align: left;">
                    {{ __('lang::invoice.description') }}
                </th>
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 9pt; text-align: center;">
                    {{ __('lang::invoice.quantity') }}
                </th>
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 9pt; text-align: right;">
                    {{ __('lang::invoice.unit_price') }}
                </th>
                <th style="border: 1px solid #dee2e6; padding: 5mm; font-size: 9pt; text-align: right;">
                    {{ __('lang::invoice.total') }}
                </th>
            </tr>
            @foreach($invoice->items as $item)
            <tr>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt;">
                    {{ $item->description }}
                </td>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: center;">
                    {{ $item->quantity }}
                </td>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: right;">
                    €{{ number_format($item->unit_price, 2) }}
                </td>
                <td style="border: 1px solid #dee2e6; padding: 4mm; font-size: 9pt; text-align: right;">
                    €{{ number_format($item->total, 2) }}
                </td>
            </tr>
            @endforeach
        </table>

        <!-- Totals -->
        <table style="width: 100%; border-collapse: collapse; margin-top: 10mm;">
            <tr>
                <td style="width: 70%; padding: 4mm; font-size: 10pt; text-align: right;">
                    {{ __('lang::invoice.subtotal') }}:
                </td>
                <td style="width: 30%; padding: 4mm; font-size: 10pt; text-align: right;">
                    €{{ number_format($invoice->subtotal, 2) }}
                </td>
            </tr>
            <tr>
                <td style="width: 70%; padding: 4mm; font-size: 10pt; text-align: right;">
                    {{ __('lang::invoice.vat') }} ({{ $invoice->vat_rate }}%):
                </td>
                <td style="width: 30%; padding: 4mm; font-size: 10pt; text-align: right;">
                    €{{ number_format($invoice->vat_amount, 2) }}
                </td>
            </tr>
            <tr style="background-color: #f8f9fa; font-weight: bold;">
                <td style="width: 70%; padding: 4mm; font-size: 11pt; text-align: right;">
                    {{ __('lang::invoice.total') }}:
                </td>
                <td style="width: 30%; padding: 4mm; font-size: 11pt; text-align: right;">
                    €{{ number_format($invoice->total, 2) }}
                </td>
            </tr>
        </table>
    </div>

    <page_footer>
        <table style="width: 100%; font-size: 8pt; color: #7f8c8d;">
            <tr>
                <td style="width: 50%;">
                    {{ __('lang::invoice.footer_text') }}
                </td>
                <td style="width: 50%; text-align: right;">
                    {{ __('lang::invoice.page') }} [[page_cu]] {{ __('lang::invoice.of') }} [[page_nb]]
                </td>
            </tr>
        </table>
    </page_footer>
</page>
```

### 2. Report Analitico Multilingua

```blade
{{-- resources/views/pdf/analytics-report.blade.php --}}
<page>
    <page_header>
        <h1 style="font-size: 16pt; text-align: center;">
            {{ __('lang::reports.analytics.title') }}
        </h1>
        <p style="text-align: center; font-size: 10pt;">
            {{ __('lang::reports.period') }}: {{ $startDate->format('d/m/Y') }} - {{ $endDate->format('d/m/Y') }}
        </p>
    </page_header>

    <div style="margin: 15mm 0;">
        <!-- Summary Cards -->
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 15mm;">
            <tr>
                <td style="width: 25%; padding: 8mm; background-color: #3498db; color: white;">
                    <div style="font-size: 18pt; font-weight: bold; text-align: center;">
                        {{ $totalUsers }}
                    </div>
                    <div style="font-size: 9pt; text-align: center;">
                        {{ __('lang::reports.metrics.total_users') }}
                    </div>
                </td>
                <td style="width: 25%; padding: 8mm; background-color: #27ae60; color: white;">
                    <div style="font-size: 18pt; font-weight: bold; text-align: center;">
                        {{ $activeUsers }}
                    </div>
                    <div style="font-size: 9pt; text-align: center;">
                        {{ __('lang::reports.metrics.active_users') }}
                    </div>
                </td>
                <td style="width: 25%; padding: 8mm; background-color: #f39c12; color: white;">
                    <div style="font-size: 18pt; font-weight: bold; text-align: center;">
                        {{ $conversionRate }}%
                    </div>
                    <div style="font-size: 9pt; text-align: center;">
                        {{ __('lang::reports.metrics.conversion_rate') }}
                    </div>
                </td>
                <td style="width: 25%; padding: 8mm; background-color: #e74c3c; color: white;">
                    <div style="font-size: 18pt; font-weight: bold; text-align: center;">
                        €{{ number_format($revenue, 0) }}
                    </div>
                    <div style="font-size: 9pt; text-align: center;">
                        {{ __('lang::reports.metrics.revenue') }}
                    </div>
                </td>
            </tr>
        </table>

        <!-- Charts Section -->
        <h2 style="font-size: 14pt; margin-bottom: 8mm;">
            {{ __('lang::reports.charts.title') }}
        </h2>

        <div style="margin-bottom: 10mm;">
            <h3 style="font-size: 12pt;">
                {{ __('lang::reports.charts.user_growth') }}
            </h3>
            <p style="font-size: 10px; color: #7f8c8d;">
                {{ __('lang::reports.charts.description', ['period' => 'monthly']) }}
            </p>

            <!-- Simple chart representation -->
            <table style="width: 100%; border-collapse: collapse;">
                @foreach($monthlyData as $month => $count)
                <tr>
                    <td style="width: 30%; padding: 3mm; font-size: 9pt;">
                        {{ __('lang::months.' . strtolower($month)) }}
                    </td>
                    <td style="width: 70%; padding: 3mm;">
                        <div style="background-color: #ecf0f1; height: 8mm;">
                            <div style="background-color: #3498db; height: 100%; width: {{ ($count / $maxUsers) * 100 }}%;"></div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
</page>
```

---

## 📚 File di Traduzione PDF

### 1. Italiano (it)

```php
// Modules/Lang/lang/it/pdf.php
return [
    // General PDF terms
    'page' => 'Pagina',
    'of' => 'di',
    'generated_at' => 'Generato il',
    'confidential' => 'Riservato',

    // Invoice translations
    'invoice' => [
        'title' => 'Fattura',
        'number' => 'Numero Fattura',
        'date' => 'Data',
        'due_date' => 'Data Scadenza',
        'billing_address' => 'Indirizzo di Fatturazione',
        'items' => 'Articoli',
        'description' => 'Descrizione',
        'quantity' => 'Quantità',
        'unit_price' => 'Prezzo Unitario',
        'total' => 'Totale',
        'subtotal' => 'Subtotale',
        'vat' => 'IVA',
        'vat_rate' => 'Aliquota IVA',
        'footer_text' => 'Grazie per il vostro business',
    ],

    // Reports translations
    'reports' => [
        'analytics' => [
            'title' => 'Report Analitico',
            'period' => 'Periodo',
        ],
        'metrics' => [
            'total_users' => 'Utenti Totali',
            'active_users' => 'Utenti Attivi',
            'conversion_rate' => 'Tasso di Conversione',
            'revenue' => 'Fatturato',
        ],
        'charts' => [
            'title' => 'Grafici',
            'user_growth' => 'Crescita Utenti',
            'description' => 'Andamento :period',
        ],
    ],

    // Common terms
    'welcome' => 'Benvenuto :name',
    'document_date' => 'Data documento: :date',
    'item' => 'Articolo',
    'price' => 'Prezzo',
];
```

### 2. English (en)

```php
// Modules/Lang/lang/en/pdf.php
return [
    // General PDF terms
    'page' => 'Page',
    'of' => 'of',
    'generated_at' => 'Generated on',
    'confidential' => 'Confidential',

    // Invoice translations
    'invoice' => [
        'title' => 'Invoice',
        'number' => 'Invoice Number',
        'date' => 'Date',
        'due_date' => 'Due Date',
        'billing_address' => 'Billing Address',
        'items' => 'Items',
        'description' => 'Description',
        'quantity' => 'Quantity',
        'unit_price' => 'Unit Price',
        'total' => 'Total',
        'subtotal' => 'Subtotal',
        'vat' => 'VAT',
        'vat_rate' => 'VAT Rate',
        'footer_text' => 'Thank you for your business',
    ],

    // Reports translations
    'reports' => [
        'analytics' => [
            'title' => 'Analytics Report',
            'period' => 'Period',
        ],
        'metrics' => [
            'total_users' => 'Total Users',
            'active_users' => 'Active Users',
            'conversion_rate' => 'Conversion Rate',
            'revenue' => 'Revenue',
        ],
        'charts' => [
            'title' => 'Charts',
            'user_growth' => 'User Growth',
            'description' => ':period trend',
        ],
    ],

    // Common terms
    'welcome' => 'Welcome :name',
    'document_date' => 'Document date: :date',
    'item' => 'Item',
    'price' => 'Price',
];
```

---

## 🔧 Filament Integration

### 1. PDF Export with Language Selection

```php
use Modules\Lang\Filament\Actions\ExportTranslatedPdfAction;

class InvoiceResource extends XotBaseResource
{
    public static function getActions(): array
    {
        return [
            ExportTranslatedPdfAction::make(),
            // ... other actions
        ];
    }
}
```

### 2. Multi-Language PDF Action

```php
class ExportTranslatedPdfAction extends Action
{
    public static function make(string $name = 'export_translated_pdf'): static
    {
        return parent::make($name)
            ->label('Export PDF')
            ->icon('heroicon-o-document-arrow-down')
            ->color('primary')
            ->action(function (array $data, $record) {
                $pdfService = app(PdfTranslationService::class);

                $pdf = $pdfService->generatePdf([
                    'template' => 'invoice',
                    'locale' => $data['locale'],
                    'data' => [
                        'invoice' => $record,
                        'client' => $record->client,
                    ],
                ]);

                $filename = "invoice_{$record->number}_{$data['locale']}.pdf";

                return response()->streamDownload(function () use ($pdf) {
                    echo $pdf;
                }, $filename);
            })
            ->form([
                Select::make('locale')
                    ->label('Language')
                    ->options([
                        'it' => 'Italiano',
                        'en' => 'English',
                        'de' => 'Deutsch',
                        'fr' => 'Français',
                    ])
                    ->required()
                    ->default(app()->getLocale()),
            ]);
    }
}
```

---

## 🧪 Testing

### 1. Unit Tests

```php
<?php

namespace Modules\Lang\Tests\Unit;

use Tests\TestCase;
use Modules\Lang\Services\PdfTranslationService;

class PdfTranslationTest extends TestCase
{
    /** @test */
    public function it_generates_pdf_with_italian_translations()
    {
        $service = app(PdfTranslationService::class);

        $pdf = $service->generatePdf([
            'template' => 'test.invoice',
            'locale' => 'it',
            'data' => [
                'invoice' => [
                    'number' => 'INV-001',
                    'date' => now(),
                ],
            ],
        ]);

        $this->assertStringStartsWith('%PDF', $pdf);
        $this->assertStringContainsString('Fattura', $pdf);
        $this->assertStringContainsString('Numero Fattura', $pdf);
    }

    /** @test */
    public function it_generates_pdf_with_english_translations()
    {
        $service = app(PdfTranslationService::class);

        $pdf = $service->generatePdf([
            'template' => 'test.invoice',
            'locale' => 'en',
            'data' => [
                'invoice' => [
                    'number' => 'INV-001',
                    'date' => now(),
                ],
            ],
        ]);

        $this->assertStringStartsWith('%PDF', $pdf);
        $this->assertStringContainsString('Invoice', $pdf);
        $this->assertStringContainsString('Invoice Number', $pdf);
    }

    /** @test */
    public function it_handles_missing_translations_gracefully()
    {
        $service = app(PdfTranslationService::class);

        $pdf = $service->generatePdf([
            'template' => 'test.invoice',
            'locale' => 'fr', // Missing translations
            'data' => [
                'invoice' => [
                    'number' => 'INV-001',
                ],
            ],
        ]);

        $this->assertStringStartsWith('%PDF', $pdf);
        // Should fallback to key or default value
    }
}
```

---

## 📊 Performance Optimization

### 1. Translation Caching

```php
class PdfTranslationService
{
    private array $translationCache = [];

    private function getTranslations(string $locale): array
    {
        if (!isset($this->translationCache[$locale])) {
            $this->translationCache[$locale] = [
                'months' => $this->loadMonthTranslations($locale),
                'formats' => $this->loadFormatTranslations($locale),
                'common' => $this->loadCommonTranslations($locale),
            ];
        }

        return $this->translationCache[$locale];
    }
}
```

### 2. Batch PDF Generation

```php
class BatchPdfGenerator
{
    public function generateBatch(array $documents): array
    {
        $results = [];

        foreach ($documents as $document) {
            try {
                $pdf = app(PdfTranslationService::class)->generatePdf($document);
                $results[] = [
                    'success' => true,
                    'filename' => $document['filename'],
                    'content' => $pdf,
                ];
            } catch (Exception $e) {
                $results[] = [
                    'success' => false,
                    'filename' => $document['filename'],
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $results;
    }
}
```

---

## 📚 References

- [HTML2PDF Best Practices](../Xot/docs/html2pdf-best-practices.md)
- [Lang Module README](../../README.md)
- [HTML2PDF Best Practices](../Xot/docs/html2pdf-best-practices.md)
- [Lang Module README](../../README.md)
- [HTML2PDF Best Practices](../Xot/docs/html2pdf-best-practices.md)
- [Lang Module README](../../README.md)
- [Filament Internationalization](https://filamentphp.com/docs/3.x/panels/translations)
- [Laravel Localization](https://laravel.com/docs/localization)

---

**Last Updated:** 2025-12-09
**Last Updated:** 2025-12-09
**Version:** 1.0.0
**HTML2PDF Version:** 5.2.x
**PHPStan Level:** 10 ✅
**
**Last Updated:** 2025-12-09
**Last Updated:** 2025-12-09
**Version:** 1.0.0
**HTML2PDF Version:** 5.2.x
**PHPStan Level:** 10 ✅
**PHPStan Level:** 10 ✅


<a id="philosophy-7b0270b522"></a>

## Lang Module: Philosophy, Purpose, and Design Principles

Fonte `philosophy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Lang Module: Philosophy, Purpose, and Design Principles"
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

# Lang Module: Philosophy, Purpose, and Design Principles

**Date:** December 23, 2025
**Date:** December 23, 2025

## 🎯 Purpose and Core Responsibilities

The `Lang` module is the dedicated component for managing and automating localization and internationalization (i18n/L10n) within the application, with a significant focus on FilamentPHP interfaces. Its core purpose is to streamline the translation process, particularly for UI components, and ensure a seamless multilingual experience for users. Key responsibilities include:

1.  **Automated Filament Labeling:** Dynamically applying labels, placeholders, helper texts, descriptions, and headings to various Filament components (e.g., `Select`, `Field`, `Section`, `Column`, `Action`, `Step`) using an `AutoLabelAction`. This significantly reduces the manual effort required for translation wiring in the UI.
2.  **Translation Management Integration:** Configuring Filament components to fetch validation messages and other UI texts from translation files, centralizing linguistic resources.
3.  **Custom Translator Service (Potential):** (Indicated by commented-out code for `registerTranslator()`) A potential or planned custom `TranslatorService` to offer more fine-grained control over the translation process, possibly including integration with external translation management systems.
4.  **Translatable Component Configuration:** Providing a mechanism to configure broad classes of components (`Field`, `BaseFilter`, `Placeholder`, `Column`, `Entry`) to automatically use translation features, promoting consistency across the application.

## 💡 Philosophy & Zen (Guiding Principles)

The `Lang` module is built upon principles that emphasize automation, consistency, and a global reach for the application:

*   **Automated Localization as a Core Principle:** The module's central philosophy is that localization, especially for user interface elements, should be as automated as possible. This approach drastically reduces manual intervention, minimizes human error, and accelerates the development of multilingual features.
*   **Convention Over Configuration for UI Labels:** Instead of requiring explicit `->label(__('translation.key'))` calls for every single UI element, the module relies on conventions (`AutoLabelAction`) to automatically apply appropriate labels and texts, making development faster and more consistent.
*   **Seamless Integration of I18n/L10n:** The module aims to make internationalization an inherent and effortless part of the application's design and development workflow, rather than an afterthought or a cumbersome process.
*   **Developer Experience (DX) Enhancement:** By abstracting away the tedious aspects of UI text management and translation, the module significantly improves the developer experience, allowing them to focus on core business logic.
*   **Architectural Conformity (via `Xot`):** By extending `XotBaseServiceProvider`, the `Lang` module aligns with the `Xot` module's philosophy of modularity and consistent service provider patterns, ensuring seamless integration into the overall application architecture.
*   **"Politics" (Centralized Language Authority):** The "politics" of this module revolve around establishing a centralized authority for how language and labels are handled across the application, particularly within Filament interfaces. It asserts that translation should be a consistent, automatically applied, and easily manageable aspect of the system.
*   **"Religion" (Universal Accessibility and Inclusivity):** The "religion" here is a profound belief in the importance of universal accessibility. The module is driven by the conviction that the application should be accessible and understandable to users regardless of their linguistic background, and automation is the most efficient path to achieve this inclusivity.
*   **"Zen" (Effortless Multilingual Harmony):** The "zen" of the `Lang` module is to create an experience of effortless multilingual harmony. It strives for a state where the application naturally adapts to different languages with minimal manual intervention, reducing linguistic friction and fostering a sense of calm and clarity for both developers and diverse user bases.

## 🤝 Business Logic (Supporting Global Reach & Usability)

The `Lang` module's business logic is primarily supportive, focusing on **enabling the application's global reach and enhancing its usability** across different linguistic contexts. It significantly aids the core business by:

*   **Facilitating Market Expansion:** Enabling the application to easily adapt to new geographic and linguistic markets, directly supporting business growth and internationalization strategies.
*   **Improving User Engagement and Satisfaction:** Providing a localized and familiar user experience, which leads to higher engagement, reduced confusion, and greater satisfaction among diverse user groups.
*   **Reducing Development and Maintenance Costs:** Automating the translation of UI components and centralizing translation management saves significant developer time and resources, particularly in large-scale applications with many languages.
*   **Ensuring Consistency and Quality:** Standardizing how translations are applied ensures a consistent and high-quality linguistic presentation throughout the application.

In essence, the `Lang` module is the application's voice, ensuring it speaks clearly and effectively to a global audience.

## 🤖 Integration with Model Context Protocol (MCP)

The `Lang` module, as the facilitator of multilingualism, can significantly benefit from integration with Model Context Protocol (MCP) servers. MCPs offer enhanced capabilities for inspecting, managing, and debugging translation resources, aligning perfectly with `Lang`'s philosophy of automated and effortless multilingual harmony.

### Alignment with `Lang`'s Philosophy:

*   **Automated Localization & Seamless Integration:** MCPs can help verify if automatic label generation and translation application are working as expected. Laravel Boost could query the application's locale and inspect how labels are being resolved at runtime.
*   **Centralized Language Authority:** Filesystem MCP is crucial for managing and verifying the structure and content of translation files across different locales and modules. Memory MCP can store insights into translation best practices.
*   **Developer Experience (DX) Enhancement:** For developers and translators, quickly inspecting missing translation keys, verifying translated strings, or debugging locale-related issues via Laravel Boost or Filesystem MCP can significantly accelerate the localization workflow.
*   **"Zen" (Effortless Multilingual Harmony):** MCPs contribute to this zen by making the complex process of multilingualism more transparent, verifiable, and manageable, leading to a calmer and more confident development and operational environment for global applications.

### Key MCPs for `Lang`'s Operations:

1.  **Laravel Boost (MCP)**: Invaluable for inspecting the application's current locale, retrieving translation strings programmatically, and testing how different UI components (`Field`, `Column`, `Action`) are rendered with their automatically generated labels.
2.  **Filesystem (MCP)**: Essential for navigating through `lang/` directories, inspecting `php` or `json` translation files, and verifying the presence and correctness of translation keys.
3.  **Memory (MCP)**: Can store and retrieve best practices for translation key naming, common localization pitfalls, and architectural decisions related to multilingual support, enhancing knowledge transfer and consistency.
4.  **Git (MCP)**: Aids in reviewing changes to translation files or `AutoLabelAction` logic, ensuring that localization efforts are consistent and correctly versioned.
5.  **Sequential Thinking (MCP)**: Crucial for analyzing complex translation fallback mechanisms or debugging issues where labels are not resolving correctly across different locales.

By leveraging these MCPs, the `Lang` module can ensure its critical role in enabling global reach and enhancing usability is more efficient, verifiable, and transparent, ultimately contributing to a truly multilingual and inclusive application.


<a id="quick-reference-7a96d9dba8"></a>

## Guida Rapida alle Traduzioni

Fonte `quick-reference.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Guida Rapida alle Traduzioni"
module: "Lang"
type: concept
tags: [readme.es, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "readme.es 1"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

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

// Impostare la lingua
App::setLocale('it');

// Ottenere una traduzione
$welcome = __('Benvenuto');
$welcome = Lang::get('messages.welcome');

// Con parametri
$message = __('Ciao :name', ['name' => 'Mario']);
```

## Formato delle Chiavi

### Struttura Consigliata
- Usare la notazione puntata per le gerarchie
- Prefissare con il nome del modulo
- Usare snake_case per le chiavi

Esempio:
```php
// patient.php
return [
    'profile' => [
        'title' => 'Profilo Paziente',
        'personal_data' => 'Dati Personali',
    ]
];

// Nel codice
__('patient.profile.title')
```

## Best Practice

1. **Non concatenare stringhe**
   ```php
   // Sbagliato
   echo __('Nome: ') . $user->name;

   // Corretto
   echo __('Nome: :name', ['name' => $user->name]);
   ```

2. **Usare le chiavi in inglese**
   ```php
   // Sconsigliato
   __('nome_campo_obbligatorio')

   // Consigliato
   __('validation.required')
   ```

3. **Validare le traduzioni**
   ```bash
   # Verifica traduzioni mancanti
   php artisan translation:check
   ```

## Comandi Utili

```bash
# Pubblicare file di lingua
php artisan lang:publish

# Cercare traduzioni mancanti
php artisan translation:show-missing

# Estrai stringhe traducibili
php artisan translation:extract

# Pulire la cache delle traduzioni
php artisan view:clear
php artisan config:clear
```

## Esempi Avanzati

### Pluralizzazione
```php
// resources/lang/en/messages.php
return [
    'apples' => '{0} Nessuna mela|{1} Una mela|[2,*] :count mele',
];

// Nel codice
echo trans_choice('messages.apples', 0); // Nessuna mela
echo trans_choice('messages.apples', 1); // Una mela
echo trans_choice('messages.apples', 5, ['count' => 5]); // 5 mele
```

### Override delle Traduzioni
Per sovrascrivere le traduzioni di un pacchetto, pubblicare le traduzioni:

```bash
php artisan vendor:publish --tag=laravel-translations
```

Poi modificare i file in `lang/vendor/{package}/{locale}/`.

## Console Commands
- **Console Commands**: Non registrarli mai manualmente, sono autoregistrati da XotBaseServiceProvider ([vedi](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5), [filosofia](raccolta-conoscenza.md#philosophy-7b0270b522))
- **Console Commands**: Non registrarli mai manualmente, sono autoregistrati da XotBaseServiceProvider ([vedi](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5), [filosofia](raccolta-conoscenza.md#philosophy-7b0270b522))
- **Console Commands**: Non registrarli mai manualmente, sono autoregistrati da XotBaseServiceProvider ([vedi](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5), [filosofia](raccolta-conoscenza.md#philosophy-7b0270b522))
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

// Impostare la lingua
App::setLocale('it');

// Ottenere una traduzione
$welcome = __('Benvenuto');
$welcome = Lang::get('messages.welcome');

// Con parametri
$message = __('Ciao :name', ['name' => 'Mario']);
```

## Formato delle Chiavi

### Struttura Consigliata
- Usare la notazione puntata per le gerarchie
- Prefissare con il nome del modulo
- Usare snake_case per le chiavi

Esempio:
```php
// patient.php
return [
    'profile' => [
        'title' => 'Profilo Paziente',
        'personal_data' => 'Dati Personali',
    ]
];

// Nel codice
__('patient.profile.title')
```

## Best Practice

1. **Non concatenare stringhe**
   ```php
   // Sbagliato
   echo __('Nome: ') . $user->name;

   // Corretto
   echo __('Nome: :name', ['name' => $user->name]);
   ```

2. **Usare le chiavi in inglese**
   ```php
   // Sconsigliato
   __('nome_campo_obbligatorio')

   // Consigliato
   __('validation.required')
   ```

3. **Validare le traduzioni**
   ```bash
   # Verifica traduzioni mancanti
   php artisan translation:check
   ```

## Comandi Utili

```bash
# Pubblicare file di lingua
php artisan lang:publish

# Cercare traduzioni mancanti
php artisan translation:show-missing

# Estrai stringhe traducibili
php artisan translation:extract

# Pulire la cache delle traduzioni
php artisan view:clear
php artisan config:clear
```

## Esempi Avanzati

### Pluralizzazione
```php
// resources/lang/en/messages.php
return [
    'apples' => '{0} Nessuna mela|{1} Una mela|[2,*] :count mele',
];

// Nel codice
echo trans_choice('messages.apples', 0); // Nessuna mela
echo trans_choice('messages.apples', 1); // Una mela
echo trans_choice('messages.apples', 5, ['count' => 5]); // 5 mele
```

### Override delle Traduzioni
Per sovrascrivere le traduzioni di un pacchetto, pubblicare le traduzioni:

```bash
php artisan vendor:publish --tag=laravel-translations
```

Poi modificare i file in `lang/vendor/{package}/{locale}/`.

## Console Commands
- **Console Commands**: Non registrarli mai manualmente, sono autoregistrati da XotBaseServiceProvider ([vedi](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5), [filosofia](raccolta-conoscenza.md#philosophy-7b0270b522))
- **Console Commands**: Non registrarli mai manualmente, sono autoregistrati da XotBaseServiceProvider ([vedi](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5), [filosofia](raccolta-conoscenza.md#philosophy-7b0270b522))
- **Console Commands**: Non registrarli mai manualmente, sono autoregistrati da XotBaseServiceProvider ([vedi](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5), [filosofia](raccolta-conoscenza.md#philosophy-7b0270b522))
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

// Impostare la lingua
App::setLocale('it');

// Ottenere una traduzione
$welcome = __('Benvenuto');
$welcome = Lang::get('messages.welcome');

// Con parametri
$message = __('Ciao :name', ['name' => 'Mario']);
```

## Formato delle Chiavi

### Struttura Consigliata
- Usare la notazione puntata per le gerarchie
- Prefissare con il nome del modulo
- Usare snake_case per le chiavi

Esempio:
```php
// patient.php
return [
    'profile' => [
        'title' => 'Profilo Paziente',
        'personal_data' => 'Dati Personali',
    ]
];

// Nel codice
__('patient.profile.title')
```

## Best Practice

1. **Non concatenare stringhe**
   ```php
   // Sbagliato
   echo __('Nome: ') . $user->name;

   // Corretto
   echo __('Nome: :name', ['name' => $user->name]);
   ```

2. **Usare le chiavi in inglese**
   ```php
   // Sconsigliato
   __('nome_campo_obbligatorio')

   // Consigliato
   __('validation.required')
   ```

3. **Validare le traduzioni**
   ```bash
   # Verifica traduzioni mancanti
   php artisan translation:check
   ```

## Comandi Utili

```bash
# Pubblicare file di lingua
php artisan lang:publish

# Cercare traduzioni mancanti
php artisan translation:show-missing

# Estrai stringhe traducibili
php artisan translation:extract

# Pulire la cache delle traduzioni
php artisan view:clear
php artisan config:clear
```

## Esempi Avanzati

### Pluralizzazione
```php
// resources/lang/en/messages.php
return [
    'apples' => '{0} Nessuna mela|{1} Una mela|[2,*] :count mele',
];

// Nel codice
echo trans_choice('messages.apples', 0); // Nessuna mela
echo trans_choice('messages.apples', 1); // Una mela
echo trans_choice('messages.apples', 5, ['count' => 5]); // 5 mele
```

### Override delle Traduzioni
Per sovrascrivere le traduzioni di un pacchetto, pubblicare le traduzioni:

```bash
php artisan vendor:publish --tag=laravel-translations
```

Poi modificare i file in `lang/vendor/{package}/{locale}/`.

## Console Commands
- **Console Commands**: Non registrarli mai manualmente, sono autoregistrati da XotBaseServiceProvider ([vedi](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5), [filosofia](raccolta-conoscenza.md#philosophy-7b0270b522))
- **Console Commands**: Non registrarli mai manualmente, sono autoregistrati da XotBaseServiceProvider ([vedi](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5), [filosofia](raccolta-conoscenza.md#philosophy-7b0270b522))
- **Console Commands**: Non registrarli mai manualmente, sono autoregistrati da XotBaseServiceProvider ([vedi](raccolta-funzionalita-parte-a.md#lang-service-provider-f93d9299c5), [filosofia](raccolta-conoscenza.md#philosophy-7b0270b522))


<a id="quick-reference-d2c5796066"></a>

## quick reference

Fonte `quick_reference.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "quick reference"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "quick reference"
issues: []
discussions: []
module: theme
topic: QUICK_REFERENCE
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="best-practices-2b23114b31"></a>

## Best Practices per Laravel Translatable

Fonte `translatable/best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Best Practices per Laravel Translatable"
module: "Lang"
type: concept
tags: [REDUNDANCY, ANALYSIS]
created: 2026-07-14
updated: 2026-07-14
qmd: "redundancy analysis"
related:
  - "./italian-text-refined-audit-report.md"
  - "../italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Best Practices per Laravel Translatable

Questo documento raccoglie le migliori pratiche per l'utilizzo del pacchetto `spatie/laravel-translatable` nel contesto del progetto.

## Dichiarazione delle Proprietà Traducibili

### ✅ Approccio Raccomandato

```php
class Page extends Model
{
    use HasTranslations;

    /**
     * Gli attributi che sono traducibili.
     *
     * @var array<int, string>
     */
    protected function translatable(): array
    {
        return ['title', 'content', 'meta_description'];
    }
}
```

### ❌ Approccio Deprecato (Laravel < 12)

```php
class Page extends Model
{
    use HasTranslations;

    public $translatable = ['title', 'content', 'meta_description'];
}
```

## Gestione Coerente delle Traduzioni Mancanti

### Centralizzazione della Configurazione

Centralizzare tutte le configurazioni di fallback in un unico service provider:

```php
// Modules/Lang/app/Providers/TranslatableServiceProvider.php
namespace Modules\Lang\Providers;

use Illuminate\Support\ServiceProvider;
use Spatie\Translatable\Facades\Translatable;

class TranslatableServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Translatable::fallback(
            fallbackLocale: config('app.fallback_locale'),
            fallbackAny: true,
            missingKeyCallback: function ($model, $key, $locale, $fallback, $fallbackLocale) {
                // Implementazione del callback
            }
        );
    }
}
```

### Fallback a Livello di Modello

Per modelli con esigenze specifiche di fallback:

```php
class MailTemplate extends Model
{
    use HasTranslations;

    /**
     * Determina la locale di fallback per questo modello.
     */
    public function getFallbackLocale(): string
    {
        // Logica specifica del modello
        return $this->custom_fallback_locale ?? config('app.fallback_locale');
    }
}
```

## Validazione delle Traduzioni

### Validare Tutte le Lingue Supportate

```php
// Nella classe del request
public function rules()
{
    $rules = [];

    foreach (config('app.supported_locales') as $locale) {
        $rules["title.{$locale}"] = 'required|string|max:255';
        $rules["content.{$locale}"] = 'required|string';
    }

    return $rules;
}
```

### Validazione Personalizzata

```php
// Estensione del trait HasTranslations
trait HasStrictTranslations
{
    use HasTranslations;

    /**
     * Imposta una traduzione con validazione.
     */
    public function setTranslation($key, $locale, $value)
    {
        // Validazione specifica
        if ($key === 'email_subject' && strlen($value) > 100) {
            throw new \InvalidArgumentException("L'oggetto email non può superare 100 caratteri");
        }

        return parent::setTranslation($key, $locale, $value);
    }
}
```

## Pattern di Accesso alle Traduzioni

### In Controller e Services

```php
// Ottieni tutte le traduzioni (per form di editing)
$translations = $model->getTranslations('field_name');

// Ottieni nella lingua corrente
$translation = $model->field_name;

// Ottieni in lingua specifica
$translation = $model->getTranslation('field_name', 'en');

// Ottieni con fallback garantito
$translation = $model->getTranslation('field_name', 'fr')
    ?? $model->getTranslation('field_name', app()->getFallbackLocale())
    ?? '';
```

### Nelle Viste (Blade)

```blade
{{-- Versione base --}}
{{ $model->field_name }}

{{-- Lingua specifica con fallback esplicito --}}
{{ $model->getTranslation('field_name', $locale) ?? $model->getTranslation('field_name', 'it') }}

{{-- Helper per supportare HTML --}}
{!! $model->getTranslation('html_content', $locale) !!}
```

## Gestione Efficiente dei Contenuti Multilingua nell'UI

### Form con Tab Linguistiche

```blade
<div class="language-tabs">
    @foreach(config('app.available_locales') as $locale)
        <div class="tab" data-locale="{{ $locale }}">
            <label>{{ $title }} ({{ $locale }})</label>
            <input type="text"
                   name="title[{{ $locale }}]"
                   value="{{ $model->getTranslation('title', $locale, false) }}">
        </div>
    @endforeach
</div>
```

### Integrazione con Filament

```php
// Nei form Filament
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;

public static function form(Form $form): Form
{
    return $form
        ->schema([
            Tabs::make('Translations')
                ->tabs([
                    Tab::make('Italiano')
                        ->schema([
                            TextInput::make('title.it')
                                ->label('Titolo'),
                            // ...
                        ]),
                    Tab::make('English')
                        ->schema([
                            TextInput::make('title.en')
                                ->label('Title'),
                            // ...
                        ]),
                ]),
        ]);
}
```

## Ottimizzazione delle Prestazioni

### Caricamento Selettivo delle Traduzioni

```php
// Recupera solo i campi necessari
$model = Model::select(['id', 'translations'])->find($id);

// Elabora solo le lingue necessarie
$currentLocale = app()->getLocale();
$title = $model->getTranslation('title', $currentLocale);
```

### Indicizzazione dei Campi Traducibili

```php
// Nelle migrazioni
Schema::table('pages', function (Blueprint $table) {
    // Indice full-text per ricerche nelle traduzioni
    $table->fullText('translations');
});

// Per ricerche specifiche
Model::whereRaw("JSON_EXTRACT(translations, '$.title.it') LIKE ?", ["%{$search}%"])->get();
```

## Debugging delle Traduzioni

### Visualizzazione di Tutte le Traduzioni

```php
dd($model->getTranslations());
```

### Verifica Traduzione Specifica

```php
$hasTranslation = $model->hasTranslation('field_name', 'en');
```

## Test

### Testing delle Traduzioni

```php
public function testTranslations()
{
    $model = Model::factory()->create();

    $model->setTranslations('title', [
        'it' => 'Titolo italiano',
        'en' => 'English title',
    ]);

    $this->assertEquals('Titolo italiano', $model->getTranslation('title', 'it'));
    $this->assertEquals('English title', $model->getTranslation('title', 'en'));

    // Test fallback
    $this->assertEquals('Titolo italiano', $model->getTranslation('title', 'fr'));
}
```

## Migrazioni da Modelli non Tradotti

```php
// Script di migrazione
$models = OldModel::all();

foreach ($models as $oldModel) {
    $newModel = new NewModel();
    $newModel->setTranslation('title', 'it', $oldModel->title);
    $newModel->setTranslation('title', 'en', $oldModel->title_en ?? $oldModel->title);
    $newModel->save();
}
```

## Risoluzione conflitti e standard
- Il file `lang/it/lang_service.php` è stato risolto manualmente per conflitti git: rimossi duplicati, mantenute solo le chiavi effettive secondo queste best practices.
- Vedi anche: [../README.md](../../README.md)
- Vedi anche: [../README.md](README.md)


<a id="translation-keys-best-practices-beb0767b93"></a>

## Best Practices per le Chiavi di Traduzione

Fonte `translation-keys-best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Best Practices per le Chiavi di Traduzione"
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

# Best Practices per le Chiavi di Traduzione

## Collegamenti correlati
- [README modulo Lang](../../README.md)
- [Convenzioni Path](./path_conventions.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)
- [Implementazione Header](/laravel/modules/user/docs/header_language_avatar_implementation.md)
- [README modulo Lang](../../README.md)
- [Convenzioni Path](./PATH_CONVENTIONS.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)
- [Implementazione Header](/laravel/Modules/User/docs/HEADER_LANGUAGE_AVATAR_IMPLEMENTATION.md)

## Panoramica

Questo documento descrive le best practices per l'utilizzo delle chiavi di traduzione , con particolare attenzione alla struttura delle chiavi e all'evitare l'uso di stringhe in italiano come chiavi di traduzione.

## Regola Fondamentale: Mai Usare Chiavi in Italiano

### Problema

Un errore comune è utilizzare stringhe in italiano come chiavi di traduzione:

```php
// ERRATO
// ❌ ERRATO
{{ __('Accedi') }}
{{ __('Registrati') }}
{{ __('Profilo') }}
{{ __('Logout') }}
```

Questo approccio crea diversi problemi:
1. **Ambiguità**: La stessa parola italiana potrebbe avere significati diversi in contesti diversi
2. **Difficoltà di manutenzione**: Diventa difficile tracciare tutte le traduzioni
3. **Inconsistenza**: Diverse parti dell'applicazione potrebbero usare chiavi diverse per lo stesso concetto
4. **Problemi con altre lingue**: Quando si aggiunge una nuova lingua, è difficile sapere quali chiavi tradurre

### Soluzione Corretta

Utilizzare sempre chiavi strutturate in inglese, seguendo una convenzione precisa:

```php
// CORRETTO
// ✅ CORRETTO
{{ __('auth.login') }}
{{ __('auth.register') }}
{{ __('user.profile') }}
{{ __('auth.logout') }}
```

## Struttura delle Chiavi di Traduzione

### Formato Raccomandato

Le chiavi di traduzione devono seguire questo formato:

```
{modulo}.{contesto}.{elemento}[.{attributo}]
```

Esempi:
- `auth.login.submit_button`
- `user.profile.title`
- `common.actions.save`
- `common.messages.success`

### Struttura dei File di Traduzione

I file di traduzione devono essere organizzati in modo gerarchico:

```php
// resources/lang/it/auth.php
return [
    'login' => [
        'title' => 'Accedi al tuo account',
        'email_label' => 'Indirizzo email',
        'password_label' => 'Password',
        'remember_me' => 'Ricordami',
        'submit_button' => 'Accedi',
        'forgot_password' => 'Password dimenticata?',
        'register_link' => 'Non hai un account? Registrati'
    ],
    'register' => [
        'title' => 'Crea un nuovo account',
        'name_label' => 'Nome completo',
        'email_label' => 'Indirizzo email',
        'password_label' => 'Password',
        'password_confirmation_label' => 'Conferma password',
        'submit_button' => 'Registrati',
        'login_link' => 'Hai già un account? Accedi'
    ],
    'logout' => 'Disconnetti',
    'password' => [
        'reset' => [
            'title' => 'Reimposta la password',
            'submit_button' => 'Reimposta password'
        ],
        'email' => [
            'title' => 'Recupero password',
            'submit_button' => 'Invia link di recupero'
        ]
    ]
];

// resources/lang/en/auth.php
return [
    'login' => [
        'title' => 'Sign in to your account',
        'email_label' => 'Email address',
        'password_label' => 'Password',
        'remember_me' => 'Remember me',
        'submit_button' => 'Sign in',
        'forgot_password' => 'Forgot your password?',
        'register_link' => 'Don\'t have an account? Sign up'
    ],
    'register' => [
        'title' => 'Create a new account',
        'name_label' => 'Full name',
        'email_label' => 'Email address',
        'password_label' => 'Password',
        'password_confirmation_label' => 'Confirm password',
        'submit_button' => 'Sign up',
        'login_link' => 'Already have an account? Sign in'
    ],
    'logout' => 'Sign out',
    'password' => [
        'reset' => [
            'title' => 'Reset password',
            'submit_button' => 'Reset password'
        ],
        'email' => [
            'title' => 'Password recovery',
            'submit_button' => 'Send recovery link'
        ]
    ]
];
```

## Esempi Corretti vs. Errati

### Componenti UI

```php
// ERRATO
<button type="submit">{{ __('Salva') }}</button>

// CORRETTO
<button type="submit">{{ __('common.actions.save') }}</button>
```

### Form

```php
// ERRATO
<label>{{ __('Nome') }}</label>

// CORRETTO
<label>{{ __('user.profile.fields.name.label') }}</label>
```

### Messaggi

```php
// ERRATO
$message = __('Operazione completata con successo');

// CORRETTO
$message = __('common.messages.operation_successful');
```

## Implementazione nel Selettore di Lingua e Avatar Utente

Ecco come implementare correttamente le traduzioni nel componente dell'avatar utente:

```php
<a href="{{ '/' . app()->getLocale() . '/profile' }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
    {{ __('user.profile.link') }}
</a>

<a href="{{ '/' . app()->getLocale() . '/dashboard' }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
    {{ __('user.dashboard.link') }}
</a>

<form action="{{ '/' . app()->getLocale() . '/auth/logout' }}" method="post" class="border-t">
    @csrf
    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
        {{ __('auth.logout') }}
    </button>
</form>
```

E per i pulsanti di login/registrazione:

```php
<div class="flex items-center space-x-4">
    <a href="{{ '/' . app()->getLocale() . '/auth/login' }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">
        {{ __('auth.login.link') }}
    </a>
    <x-filament::button
        tag="a"
        href="{{ '/' . app()->getLocale() . '/auth/register' }}"
        size="sm"
    >
        {{ __('auth.register.link') }}
    </x-filament::button>
</div>
        'title' => 'Accedi',
        'button' => [
            'label' => 'Accedi',
            'tooltip' => 'Clicca per accedere'
        ]
    ],
    'register' => [
        'title' => 'Registrati',
        'button' => [
            'label' => 'Registrati',
            'tooltip' => 'Clicca per registrarti'
        ]
    ],
    'logout' => [
        'title' => 'Esci',
        'button' => [
            'label' => 'Esci',
            'tooltip' => 'Clicca per uscire'
        ]
    ]
];
```

## Vantaggi dell'Approccio Strutturato

1. **Manutenibilità**: Facile aggiungere nuove lingue e mantenere le traduzioni esistenti
2. **Coerenza**: Garantisce che lo stesso testo venga tradotto allo stesso modo in tutta l'applicazione
3. **Contestualizzazione**: Le chiavi strutturate forniscono contesto ai traduttori
4. **Automazione**: Facilita l'estrazione automatica delle chiavi di traduzione
5. **Prevenzione di duplicati**: Riduce la probabilità di traduzioni duplicate

## Strumenti per la Gestione delle Traduzioni

- **Laravel Lang**: Pacchetto che fornisce traduzioni predefinite per molte lingue
- **Laravel Translation Manager**: Interfaccia web per gestire le traduzioni
- **Laravel Translation Loader**: Carica le traduzioni da un database invece che da file

## Quando usare PHP, quando JSON

- **PHP**: per UI, errori, messaggi brevi, validazione, notifiche, dove serve contesto e fallback.
- **JSON**: solo per frasi lunghe, onboarding, email, o se serve collaborazione con traduttori non-dev.
- **Non mischiare** chiavi tra PHP e JSON con lo stesso nome.
- **Fallback**: solo PHP supporta il fallback_locale, JSON mostra la chiave se manca la traduzione.

## Checklist per la scelta
- [ ] La chiave è breve e serve contesto? → PHP
- [ ] Serve fallback automatico? → PHP
- [ ] Traduttori non-dev devono lavorare facilmente? → JSON (solo se necessario)
- [ ] È una frase lunga o onboarding? → JSON o chiave dedicata in PHP
- [ ] La chiave è già presente in PHP? → Non duplicare in JSON

## Nota sulle traduzioni lunghe
Per blocchi di testo lunghi, valuta se usare chiavi dedicate in PHP (es. `onboarding.welcome_text`) o, solo se necessario, JSON. Documenta sempre la scelta.

## Gestione Plurale/Singolare nelle Traduzioni

- Usa sempre `trans_choice()` o la direttiva Blade `@choice()` per messaggi che variano in base al conteggio.
- Sintassi tipica in PHP:
  ```php
  // lang/en/messages.php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```
- Sintassi delle regole plurali:
  - `{0}`: caso zero
  - `{1}`: caso singolare
  - `[2,*]`: da 2 in poi
  - Usa `:count` per il numero
- Plurale in JSON: supportato ma meno leggibile, preferire i file PHP.
- Modifiche proposte:
  - Inserire tutte le stringhe plurali in `/lang/{locale}/messages.php`.
  - Nei Blade, sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
  - Evitare l'uso del JSON per le stringhe plurali.

## [AGGIORNAMENTO 2024-06-XX] - Correzione appointment.php

La traduzione appointment.php del modulo  è stata riscritta secondo le regole di centralizzazione, DRY, KISS, nessun lock-in, e struttura gerarchica inglese. Tutte le chiavi sono ora coerenti con enums, actions, messages, filters, calendar, notifications. La motivazione è filosofica (un solo punto di verità), logica (manutenzione semplice), religiosa (nessuna duplicazione), politica (nessun lock-in tra moduli), zen (serenità del codice).

Vedi esempio e motivazione in [<nome modulo>/docs/appointment-management.md](../../<nome modulo>/docs/appointment-management.md) e [translation-standards.md](raccolta-funzionalita-parte-f.md#translation-standards-dce886a952).

### Checklist aggiornata
- Usare solo chiavi inglesi e struttura gerarchica
- Validare la presenza di tutte le chiavi in tutte le lingue
- Aggiornare la documentazione ogni volta che si modifica una risorsa clinica
- Non duplicare chiavi tra moduli
- Seguire sempre la filosofia DRY, KISS, centralizzazione

## Conclusione

Seguire queste best practices per le chiavi di traduzione garantirà un'applicazione più manutenibile, coerente e facile da tradurre in più lingue. Ricorda sempre di utilizzare chiavi strutturate in inglese e mai stringhe in italiano come chiavi di traduzione.

## Checklist Dev → Traduttore

- Prepara i file PHP/JSON di riferimento in `/lang/en/` e `/lang/en.json`.
- Invia solo i file di riferimento ai traduttori, con istruzioni:
  - Traduci solo i valori, non le chiavi.
  - Non modificare la struttura.
  - Se serve un apostrofo (`'`), anteporre `\`.
- Al ritorno, sostituisci i file nella lingua target e verifica la sintassi.
- Nei Blade, sostituisci tutte le stringhe hardcoded con chiavi strutturate.
- Nei file PHP, uniforma la struttura e aggiungi commenti per i traduttori.
- Versiona i file di traduzione separatamente.
# Best Practices per le Chiavi di Traduzione

## Collegamenti correlati
- [README modulo Lang](../../README.md)
- [Convenzioni Path](./PATH_CONVENTIONS.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)
- [Implementazione Header](/laravel/Modules/User/docs/HEADER_LANGUAGE_AVATAR_IMPLEMENTATION.md)

## Panoramica

Questo documento descrive le best practices per l'utilizzo delle chiavi di traduzione , con particolare attenzione alla struttura delle chiavi e all'evitare l'uso di stringhe in italiano come chiavi di traduzione.

## Regola Fondamentale: Mai Usare Chiavi in Italiano

### Problema

Un errore comune è utilizzare stringhe in italiano come chiavi di traduzione:

```php
// ERRATO
// ❌ ERRATO
{{ __('Accedi') }}
{{ __('Registrati') }}
{{ __('Profilo') }}
{{ __('Logout') }}
```

Questo approccio crea diversi problemi:
1. **Ambiguità**: La stessa parola italiana potrebbe avere significati diversi in contesti diversi
2. **Difficoltà di manutenzione**: Diventa difficile tracciare tutte le traduzioni
3. **Inconsistenza**: Diverse parti dell'applicazione potrebbero usare chiavi diverse per lo stesso concetto
4. **Problemi con altre lingue**: Quando si aggiunge una nuova lingua, è difficile sapere quali chiavi tradurre

### Soluzione Corretta

Utilizzare sempre chiavi strutturate in inglese, seguendo una convenzione precisa:

```php
// CORRETTO
// ✅ CORRETTO
{{ __('auth.login') }}
{{ __('auth.register') }}
{{ __('user.profile') }}
{{ __('auth.logout') }}
```

## Struttura delle Chiavi di Traduzione

### Formato Raccomandato

Le chiavi di traduzione devono seguire questo formato:

```
{modulo}.{contesto}.{elemento}[.{attributo}]
```

Esempi:
- `auth.login.submit_button`
- `user.profile.title`
- `common.actions.save`
- `common.messages.success`

### Struttura dei File di Traduzione

I file di traduzione devono essere organizzati in modo gerarchico:

```php
// resources/lang/it/auth.php
return [
    'login' => [
        'title' => 'Accedi al tuo account',
        'email_label' => 'Indirizzo email',
        'password_label' => 'Password',
        'remember_me' => 'Ricordami',
        'submit_button' => 'Accedi',
        'forgot_password' => 'Password dimenticata?',
        'register_link' => 'Non hai un account? Registrati'
    ],
    'register' => [
        'title' => 'Crea un nuovo account',
        'name_label' => 'Nome completo',
        'email_label' => 'Indirizzo email',
        'password_label' => 'Password',
        'password_confirmation_label' => 'Conferma password',
        'submit_button' => 'Registrati',
        'login_link' => 'Hai già un account? Accedi'
    ],
    'logout' => 'Disconnetti',
    'password' => [
        'reset' => [
            'title' => 'Reimposta la password',
            'submit_button' => 'Reimposta password'
        ],
        'email' => [
            'title' => 'Recupero password',
            'submit_button' => 'Invia link di recupero'
        ]
    ]
];

// resources/lang/en/auth.php
return [
    'login' => [
        'title' => 'Sign in to your account',
        'email_label' => 'Email address',
        'password_label' => 'Password',
        'remember_me' => 'Remember me',
        'submit_button' => 'Sign in',
        'forgot_password' => 'Forgot your password?',
        'register_link' => 'Don\'t have an account? Sign up'
    ],
    'register' => [
        'title' => 'Create a new account',
        'name_label' => 'Full name',
        'email_label' => 'Email address',
        'password_label' => 'Password',
        'password_confirmation_label' => 'Confirm password',
        'submit_button' => 'Sign up',
        'login_link' => 'Already have an account? Sign in'
    ],
    'logout' => 'Sign out',
    'password' => [
        'reset' => [
            'title' => 'Reset password',
            'submit_button' => 'Reset password'
        ],
        'email' => [
            'title' => 'Password recovery',
            'submit_button' => 'Send recovery link'
        ]
    ]
];
```

## Esempi Corretti vs. Errati

### Componenti UI

```php
// ERRATO
<button type="submit">{{ __('Salva') }}</button>

// CORRETTO
<button type="submit">{{ __('common.actions.save') }}</button>
```

### Form

```php
// ERRATO
<label>{{ __('Nome') }}</label>

// CORRETTO
<label>{{ __('user.profile.fields.name.label') }}</label>
```

### Messaggi

```php
// ERRATO
$message = __('Operazione completata con successo');

// CORRETTO
$message = __('common.messages.operation_successful');
```

## Implementazione nel Selettore di Lingua e Avatar Utente

Ecco come implementare correttamente le traduzioni nel componente dell'avatar utente:

```php
<a href="{{ '/' . app()->getLocale() . '/profile' }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
    {{ __('user.profile.link') }}
</a>

<a href="{{ '/' . app()->getLocale() . '/dashboard' }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
    {{ __('user.dashboard.link') }}
</a>

<form action="{{ '/' . app()->getLocale() . '/auth/logout' }}" method="post" class="border-t">
    @csrf
    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
        {{ __('auth.logout') }}
    </button>
</form>
```

E per i pulsanti di login/registrazione:

```php
<div class="flex items-center space-x-4">
    <a href="{{ '/' . app()->getLocale() . '/auth/login' }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">
        {{ __('auth.login.link') }}
    </a>
    <x-filament::button
        tag="a"
        href="{{ '/' . app()->getLocale() . '/auth/register' }}"
        size="sm"
    >
        {{ __('auth.register.link') }}
    </x-filament::button>
</div>
        'title' => 'Accedi',
        'button' => [
            'label' => 'Accedi',
            'tooltip' => 'Clicca per accedere'
        ]
    ],
    'register' => [
        'title' => 'Registrati',
        'button' => [
            'label' => 'Registrati',
            'tooltip' => 'Clicca per registrarti'
        ]
    ],
    'logout' => [
        'title' => 'Esci',
        'button' => [
            'label' => 'Esci',
            'tooltip' => 'Clicca per uscire'
        ]
    ]
];
```

## Vantaggi dell'Approccio Strutturato

1. **Manutenibilità**: Facile aggiungere nuove lingue e mantenere le traduzioni esistenti
2. **Coerenza**: Garantisce che lo stesso testo venga tradotto allo stesso modo in tutta l'applicazione
3. **Contestualizzazione**: Le chiavi strutturate forniscono contesto ai traduttori
4. **Automazione**: Facilita l'estrazione automatica delle chiavi di traduzione
5. **Prevenzione di duplicati**: Riduce la probabilità di traduzioni duplicate

## Strumenti per la Gestione delle Traduzioni

- **Laravel Lang**: Pacchetto che fornisce traduzioni predefinite per molte lingue
- **Laravel Translation Manager**: Interfaccia web per gestire le traduzioni
- **Laravel Translation Loader**: Carica le traduzioni da un database invece che da file

## Quando usare PHP, quando JSON

- **PHP**: per UI, errori, messaggi brevi, validazione, notifiche, dove serve contesto e fallback.
- **JSON**: solo per frasi lunghe, onboarding, email, o se serve collaborazione con traduttori non-dev.
- **Non mischiare** chiavi tra PHP e JSON con lo stesso nome.
- **Fallback**: solo PHP supporta il fallback_locale, JSON mostra la chiave se manca la traduzione.

## Checklist per la scelta
- [ ] La chiave è breve e serve contesto? → PHP
- [ ] Serve fallback automatico? → PHP
- [ ] Traduttori non-dev devono lavorare facilmente? → JSON (solo se necessario)
- [ ] È una frase lunga o onboarding? → JSON o chiave dedicata in PHP
- [ ] La chiave è già presente in PHP? → Non duplicare in JSON

## Nota sulle traduzioni lunghe
Per blocchi di testo lunghi, valuta se usare chiavi dedicate in PHP (es. `onboarding.welcome_text`) o, solo se necessario, JSON. Documenta sempre la scelta.

## Gestione Plurale/Singolare nelle Traduzioni

- Usa sempre `trans_choice()` o la direttiva Blade `@choice()` per messaggi che variano in base al conteggio.
- Sintassi tipica in PHP:
  ```php
  // lang/en/messages.php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```
- Sintassi delle regole plurali:
  - `{0}`: caso zero
  - `{1}`: caso singolare
  - `[2,*]`: da 2 in poi
  - Usa `:count` per il numero
- Plurale in JSON: supportato ma meno leggibile, preferire i file PHP.
- Modifiche proposte:
  - Inserire tutte le stringhe plurali in `/lang/{locale}/messages.php`.
  - Nei Blade, sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
  - Evitare l'uso del JSON per le stringhe plurali.

## [AGGIORNAMENTO 2024-06-XX] - Correzione appointment.php

La traduzione appointment.php del modulo  è stata riscritta secondo le regole di centralizzazione, DRY, KISS, nessun lock-in, e struttura gerarchica inglese. Tutte le chiavi sono ora coerenti con enums, actions, messages, filters, calendar, notifications. La motivazione è filosofica (un solo punto di verità), logica (manutenzione semplice), religiosa (nessuna duplicazione), politica (nessun lock-in tra moduli), zen (serenità del codice).

Vedi esempio e motivazione in [<nome modulo>/docs/appointment-management.md](../../<nome modulo>/docs/appointment-management.md) e [translation-standards.md](raccolta-funzionalita-parte-f.md#translation-standards-dce886a952).

### Checklist aggiornata
- Usare solo chiavi inglesi e struttura gerarchica
- Validare la presenza di tutte le chiavi in tutte le lingue
- Aggiornare la documentazione ogni volta che si modifica una risorsa clinica
- Non duplicare chiavi tra moduli
- Seguire sempre la filosofia DRY, KISS, centralizzazione

## Conclusione

Seguire queste best practices per le chiavi di traduzione garantirà un'applicazione più manutenibile, coerente e facile da tradurre in più lingue. Ricorda sempre di utilizzare chiavi strutturate in inglese e mai stringhe in italiano come chiavi di traduzione.

## Checklist Dev → Traduttore

- Prepara i file PHP/JSON di riferimento in `/lang/en/` e `/lang/en.json`.
- Invia solo i file di riferimento ai traduttori, con istruzioni:
  - Traduci solo i valori, non le chiavi.
  - Non modificare la struttura.
  - Se serve un apostrofo (`'`), anteporre `\`.
- Al ritorno, sostituisci i file nella lingua target e verifica la sintassi.
- Nei Blade, sostituisci tutte le stringhe hardcoded con chiavi strutturate.
- Nei file PHP, uniforma la struttura e aggiungi commenti per i traduttori.
- Versiona i file di traduzione separatamente.
# Best Practices per le Chiavi di Traduzione

## Collegamenti correlati
- [README modulo Lang](../../README.md)
- [Convenzioni Path](./PATH_CONVENTIONS.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)
- [Implementazione Header](/laravel/Modules/User/docs/HEADER_LANGUAGE_AVATAR_IMPLEMENTATION.md)

## Panoramica

Questo documento descrive le best practices per l'utilizzo delle chiavi di traduzione , con particolare attenzione alla struttura delle chiavi e all'evitare l'uso di stringhe in italiano come chiavi di traduzione.

## Regola Fondamentale: Mai Usare Chiavi in Italiano

### Problema

Un errore comune è utilizzare stringhe in italiano come chiavi di traduzione:

```php
// ERRATO
// ❌ ERRATO
{{ __('Accedi') }}
{{ __('Registrati') }}
{{ __('Profilo') }}
{{ __('Logout') }}
```

Questo approccio crea diversi problemi:
1. **Ambiguità**: La stessa parola italiana potrebbe avere significati diversi in contesti diversi
2. **Difficoltà di manutenzione**: Diventa difficile tracciare tutte le traduzioni
3. **Inconsistenza**: Diverse parti dell'applicazione potrebbero usare chiavi diverse per lo stesso concetto
4. **Problemi con altre lingue**: Quando si aggiunge una nuova lingua, è difficile sapere quali chiavi tradurre

### Soluzione Corretta

Utilizzare sempre chiavi strutturate in inglese, seguendo una convenzione precisa:

```php
// CORRETTO
// ✅ CORRETTO
{{ __('auth.login') }}
{{ __('auth.register') }}
{{ __('user.profile') }}
{{ __('auth.logout') }}
```

## Struttura delle Chiavi di Traduzione

### Formato Raccomandato

Le chiavi di traduzione devono seguire questo formato:

```
{modulo}.{contesto}.{elemento}[.{attributo}]
```

Esempi:
- `auth.login.submit_button`
- `user.profile.title`
- `common.actions.save`
- `common.messages.success`

### Struttura dei File di Traduzione

I file di traduzione devono essere organizzati in modo gerarchico:

```php
// resources/lang/it/auth.php
return [
    'login' => [
        'title' => 'Accedi al tuo account',
        'email_label' => 'Indirizzo email',
        'password_label' => 'Password',
        'remember_me' => 'Ricordami',
        'submit_button' => 'Accedi',
        'forgot_password' => 'Password dimenticata?',
        'register_link' => 'Non hai un account? Registrati'
    ],
    'register' => [
        'title' => 'Crea un nuovo account',
        'name_label' => 'Nome completo',
        'email_label' => 'Indirizzo email',
        'password_label' => 'Password',
        'password_confirmation_label' => 'Conferma password',
        'submit_button' => 'Registrati',
        'login_link' => 'Hai già un account? Accedi'
    ],
    'logout' => 'Disconnetti',
    'password' => [
        'reset' => [
            'title' => 'Reimposta la password',
            'submit_button' => 'Reimposta password'
        ],
        'email' => [
            'title' => 'Recupero password',
            'submit_button' => 'Invia link di recupero'
        ]
    ]
];

// resources/lang/en/auth.php
return [
    'login' => [
        'title' => 'Sign in to your account',
        'email_label' => 'Email address',
        'password_label' => 'Password',
        'remember_me' => 'Remember me',
        'submit_button' => 'Sign in',
        'forgot_password' => 'Forgot your password?',
        'register_link' => 'Don\'t have an account? Sign up'
    ],
    'register' => [
        'title' => 'Create a new account',
        'name_label' => 'Full name',
        'email_label' => 'Email address',
        'password_label' => 'Password',
        'password_confirmation_label' => 'Confirm password',
        'submit_button' => 'Sign up',
        'login_link' => 'Already have an account? Sign in'
    ],
    'logout' => 'Sign out',
    'password' => [
        'reset' => [
            'title' => 'Reset password',
            'submit_button' => 'Reset password'
        ],
        'email' => [
            'title' => 'Password recovery',
            'submit_button' => 'Send recovery link'
        ]
    ]
];
```

## Esempi Corretti vs. Errati

### Componenti UI

```php
// ERRATO
<button type="submit">{{ __('Salva') }}</button>

// CORRETTO
<button type="submit">{{ __('common.actions.save') }}</button>
```

### Form

```php
// ERRATO
<label>{{ __('Nome') }}</label>

// CORRETTO
<label>{{ __('user.profile.fields.name.label') }}</label>
```

### Messaggi

```php
// ERRATO
$message = __('Operazione completata con successo');

// CORRETTO
$message = __('common.messages.operation_successful');
```

## Implementazione nel Selettore di Lingua e Avatar Utente

Ecco come implementare correttamente le traduzioni nel componente dell'avatar utente:

```php
<a href="{{ '/' . app()->getLocale() . '/profile' }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
    {{ __('user.profile.link') }}
</a>

<a href="{{ '/' . app()->getLocale() . '/dashboard' }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
    {{ __('user.dashboard.link') }}
</a>

<form action="{{ '/' . app()->getLocale() . '/auth/logout' }}" method="post" class="border-t">
    @csrf
    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
        {{ __('auth.logout') }}
    </button>
</form>
```

E per i pulsanti di login/registrazione:

```php
<div class="flex items-center space-x-4">
    <a href="{{ '/' . app()->getLocale() . '/auth/login' }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">
        {{ __('auth.login.link') }}
    </a>
    <x-filament::button
        tag="a"
        href="{{ '/' . app()->getLocale() . '/auth/register' }}"
        size="sm"
    >
        {{ __('auth.register.link') }}
    </x-filament::button>
</div>
        'title' => 'Accedi',
        'button' => [
            'label' => 'Accedi',
            'tooltip' => 'Clicca per accedere'
        ]
    ],
    'register' => [
        'title' => 'Registrati',
        'button' => [
            'label' => 'Registrati',
            'tooltip' => 'Clicca per registrarti'
        ]
    ],
    'logout' => [
        'title' => 'Esci',
        'button' => [
            'label' => 'Esci',
            'tooltip' => 'Clicca per uscire'
        ]
    ]
];
```

## Vantaggi dell'Approccio Strutturato

1. **Manutenibilità**: Facile aggiungere nuove lingue e mantenere le traduzioni esistenti
2. **Coerenza**: Garantisce che lo stesso testo venga tradotto allo stesso modo in tutta l'applicazione
3. **Contestualizzazione**: Le chiavi strutturate forniscono contesto ai traduttori
4. **Automazione**: Facilita l'estrazione automatica delle chiavi di traduzione
5. **Prevenzione di duplicati**: Riduce la probabilità di traduzioni duplicate

## Strumenti per la Gestione delle Traduzioni

- **Laravel Lang**: Pacchetto che fornisce traduzioni predefinite per molte lingue
- **Laravel Translation Manager**: Interfaccia web per gestire le traduzioni
- **Laravel Translation Loader**: Carica le traduzioni da un database invece che da file

## Quando usare PHP, quando JSON

- **PHP**: per UI, errori, messaggi brevi, validazione, notifiche, dove serve contesto e fallback.
- **JSON**: solo per frasi lunghe, onboarding, email, o se serve collaborazione con traduttori non-dev.
- **Non mischiare** chiavi tra PHP e JSON con lo stesso nome.
- **Fallback**: solo PHP supporta il fallback_locale, JSON mostra la chiave se manca la traduzione.

## Checklist per la scelta
- [ ] La chiave è breve e serve contesto? → PHP
- [ ] Serve fallback automatico? → PHP
- [ ] Traduttori non-dev devono lavorare facilmente? → JSON (solo se necessario)
- [ ] È una frase lunga o onboarding? → JSON o chiave dedicata in PHP
- [ ] La chiave è già presente in PHP? → Non duplicare in JSON

## Nota sulle traduzioni lunghe
Per blocchi di testo lunghi, valuta se usare chiavi dedicate in PHP (es. `onboarding.welcome_text`) o, solo se necessario, JSON. Documenta sempre la scelta.

## Gestione Plurale/Singolare nelle Traduzioni

- Usa sempre `trans_choice()` o la direttiva Blade `@choice()` per messaggi che variano in base al conteggio.
- Sintassi tipica in PHP:
  ```php
  // lang/en/messages.php
  return [
      'newMessageIndicator' => '{0} You have no new messages|{1} You have 1 new message|[2,*] You have :count new messages',
  ];
  ```
- In Blade:
  ```blade
  @choice('messages.newMessageIndicator', $messagesCount)
  ```
- Sintassi delle regole plurali:
  - `{0}`: caso zero
  - `{1}`: caso singolare
  - `[2,*]`: da 2 in poi
  - Usa `:count` per il numero
- Plurale in JSON: supportato ma meno leggibile, preferire i file PHP.
- Modifiche proposte:
  - Inserire tutte le stringhe plurali in `/lang/{locale}/messages.php`.
  - Nei Blade, sostituire blocchi condizionali con `trans_choice()` o `@choice()`.
  - Evitare l'uso del JSON per le stringhe plurali.

## [AGGIORNAMENTO 2024-06-XX] - Correzione appointment.php

La traduzione appointment.php del modulo <nome progetto> è stata riscritta secondo le regole di centralizzazione, DRY, KISS, nessun lock-in, e struttura gerarchica inglese. Tutte le chiavi sono ora coerenti con enums, actions, messages, filters, calendar, notifications. La motivazione è filosofica (un solo punto di verità), logica (manutenzione semplice), religiosa (nessuna duplicazione), politica (nessun lock-in tra moduli), zen (serenità del codice).

Vedi esempio e motivazione in [<nome progetto>/docs/appointment-management.md](../../<nome progetto>/docs/appointment-management.md) e [translation-standards.md](raccolta-funzionalita-parte-f.md#translation-standards-dce886a952).

### Checklist aggiornata
- Usare solo chiavi inglesi e struttura gerarchica
- Validare la presenza di tutte le chiavi in tutte le lingue
- Aggiornare la documentazione ogni volta che si modifica una risorsa clinica
- Non duplicare chiavi tra moduli
- Seguire sempre la filosofia DRY, KISS, centralizzazione

## Conclusione

Seguire queste best practices per le chiavi di traduzione garantirà un'applicazione più manutenibile, coerente e facile da tradurre in più lingue. Ricorda sempre di utilizzare chiavi strutturate in inglese e mai stringhe in italiano come chiavi di traduzione.

## Checklist Dev → Traduttore

- Prepara i file PHP/JSON di riferimento in `/lang/en/` e `/lang/en.json`.
- Invia solo i file di riferimento ai traduttori, con istruzioni:
  - Traduci solo i valori, non le chiavi.
  - Non modificare la struttura.
  - Se serve un apostrofo (`'`), anteporre `\`.
- Al ritorno, sostituisci i file nella lingua target e verifica la sintassi.
- Nei Blade, sostituisci tutte le stringhe hardcoded con chiavi strutturate.
- Nei file PHP, uniforma la struttura e aggiungi commenti per i traduttori.
- Versiona i file di traduzione separatamente.


<a id="translation-validation-complete-guide-130851cc87"></a>

## Guida Completa alla Validazione delle Traduzioni -  nome progetto

Fonte `translation-validation-complete-guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Guida Completa alla Validazione delle Traduzioni - <nome progetto>"
module: "Lang"
type: how-to
tags: [readme.es, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "readme.es 1"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
~~~

</details>

# Guida Completa alla Validazione delle Traduzioni - <nome progetto>

## Panoramica

Questa guida documenta il processo completo di validazione delle traduzioni nel progetto <nome progetto>, seguendo i principi DRY (Don't Repeat Yourself) e KISS (Keep It Simple, Stupid).

## Regole Fondamentali

### 1. Regola helper_text Normalizzazione
**Se il valore di `helper_text` è uguale alla chiave del campo padre, DEVE essere impostato a stringa vuota (`''`).**

#### Esempio
```php
// ❌ ERRATO
'province' => [
    'helper_text' => 'province', // uguale alla chiave padre
],

// ✅ CORRETTO
'province' => [
    'helper_text' => '', // stringa vuota
],
```

### 2. Regola Testi Italiani in File Non Italiani
**I file di traduzione non italiani NON devono contenere testi chiaramente italiani.**

#### Pattern Problematici
- "è obbligatorio", "obbligatorio", "obbligatoria"
- Articoli italiani: " il ", " la ", " lo "
- Verbi coniugati: "inserisci", "seleziona"
- Caratteri accentati: "à", "è", "é", "ì", "ò", "ù"

#### Termini Accettabili (Internazionali)
- "email", "password", "admin", "login"
- "user", "create", "update", "delete"
- "save", "cancel", "submit", "reset"

## Struttura Traduzioni Standard

### Struttura Completa a 7 Elementi
Ogni campo di traduzione DEVE includere:

```php
'field_name' => [
    'label' => 'Etichetta del campo',
    'placeholder' => 'Testo di esempio',
    'tooltip' => 'Suggerimento breve',
    'helper_text' => 'Testo di aiuto dettagliato (o stringa vuota se uguale alla chiave)',
    'description' => 'Descrizione completa del campo',
    'icon' => 'heroicon-o-appropriate-icon',
    'color' => 'primary|secondary|success|danger|warning|info',
],
```

### Standard per Campi Geografici

#### Campo Città
```php
'city' => [
    'label' => 'City', // Tradotto appropriatamente
    'placeholder' => 'Enter city',
    'tooltip' => 'City of residence or location',
    'helper_text' => 'Enter the name of the city where you reside',
    'description' => 'Field to specify the user\'s city of residence',
    'icon' => 'heroicon-o-map-pin',
    'color' => 'primary',
],
```

#### Campo Provincia
```php
'province' => [
    'label' => 'Province', // Tradotto appropriatamente
    'placeholder' => 'Enter province',
    'tooltip' => 'Province of residence or state',
    'helper_text' => 'Enter the name of your province or state',
    'description' => 'Field to specify the user\'s province for registration',
    'icon' => 'heroicon-o-map',
    'color' => 'secondary',
],
```

#### Campo Regione
```php
'region' => [
    'label' => 'Region', // Tradotto appropriatamente
    'placeholder' => 'Select region',
    'tooltip' => 'Administrative region of belonging',
    'helper_text' => 'Select the administrative region where you reside',
    'description' => 'Field to specify the administrative region',
    'icon' => 'heroicon-o-globe-europe-africa',
    'color' => 'info',
],
```

### Standard per Campi di Autenticazione

#### Campo Login/Accedi
```php
'login' => [
    'label' => 'Login', // Tradotto appropriatamente
    'placeholder' => 'Click to login',
    'tooltip' => 'Access your personal account',
    'helper_text' => 'Click here to access your reserved area',
    'description' => 'Button to access the system with your credentials',
    'icon' => 'heroicon-o-arrow-right-on-rectangle',
    'color' => 'success',
],
```

## Traduzioni per Lingua

### Terminologia Standard

| Italiano | English | German | Spanish | French |
|----------|---------|--------|---------|--------|
| obbligatorio | required | erforderlich | obligatorio | obligatoire |
| è obbligatorio | is required | ist erforderlich | es obligatorio | est obligatoire |
| campo obbligatorio | required field | Pflichtfeld | campo obligatorio | champ obligatoire |
| inserisci | enter | eingeben | introducir | saisir |
| seleziona | select | auswählen | seleccionar | sélectionner |
| città | city | Stadt | ciudad | ville |
| provincia | province | Provinz | provincia | province |
| regione | region | Region | región | région |
| accedi | login | anmelden | iniciar sesión | se connecter |

## Script di Validazione

### 1. Helper Text Audit
```bash
cd laravel
php docs/helper-text-audit-script.php
```

### 2. Italian Text Validation
```bash
php docs/italian-text-validation-refined.php
```

### 3. Obbligatorio Specific Audit
```bash
php docs/obbligatorio-audit-script.php
```

## Processo DRY + KISS

### DRY (Don't Repeat Yourself)
1. **Template Riutilizzabili**: Struttura standardizzata per tutti i campi
2. **Script Automatici**: Validazione automatica senza lavoro manuale ripetitivo
3. **Documentazione Centralizzata**: Un solo punto di verità per tutti gli standard
4. **Terminologia Unificata**: Traduzioni coerenti per concetti simili

### KISS (Keep It Simple, Stupid)
1. **Regole Chiare**: Criteri semplici e comprensibili
2. **Processo Automatizzato**: Script che fanno il lavoro pesante
3. **Distinzione Netta**: Separazione chiara tra problemi reali e falsi positivi
4. **Validazione Semplificata**: Controlli automatici con output chiaro

## Workflow di Validazione

### Fase 1: Audit Automatico
1. Eseguire tutti gli script di validazione
2. Analizzare i report generati
3. Identificare problemi reali vs falsi positivi

### Fase 2: Correzione
1. Per ogni problema identificato:
   - Analizzare il contesto
   - Applicare la traduzione appropriata
   - Verificare la struttura completa a 7 elementi
   - Normalizzare helper_text se necessario

### Fase 3: Documentazione
1. Aggiornare documentazione modulo specifico
2. Aggiornare documentazione centrale
3. Creare collegamenti bidirezionali
4. Aggiornare memorie e regole

### Fase 4: Validazione Finale
1. Ri-eseguire tutti gli script di audit
2. Confermare che tutti i problemi sono risolti
3. Verificare conformità agli standard
4. Documentare il completamento

## Status Progetto <nome progetto>

### ✅ Validazioni Completate (2025-08-08)
### ✅ Validazioni Completate (2025-08-08)
### ✅ Validazioni Completate ([DATE])

1. **Helper Text Normalizzazione**: ✅ CONFORME
   - Nessun helper_text uguale alla chiave padre
   - Tutti i valori normalizzati correttamente

2. **Testi Italiani in File Non Italiani**: ✅ CONFORME
   - Nessun testo "è obbligatorio" trovato
   - Nessun testo "obbligatorio" trovato
   - Nessun pattern italiano reale identificato

3. **Struttura Traduzioni**: ✅ CONFORME
   - Tutti i campi principali hanno struttura a 7 elementi
   - Icone e colori differenziati per tipologia
   - Terminologia medica appropriata per ogni lingua

### File Corretti Durante il Progetto
1. `/Modules/User/lang/de/registration.php` - Campi city e state
2. `/Modules/User/lang/en/registration.php` - Campi city e province
3. `/Modules/User/lang/de/register_tenant.php` - Campo address
4. `/Themes/One/lang/de/auth.php` - Sezione login completa
5. `/Modules/Geo/lang/en/address.php` - Campi province e region

## Manutenzione Futura

### Controlli Periodici
- Eseguire script di validazione prima di ogni release
- Integrare controlli nei workflow CI/CD
- Formare team sui nuovi standard

### Aggiornamenti
- Mantenere lista termini internazionali aggiornata
- Aggiornare traduzioni quando si aggiungono nuove funzionalità
- Rivedere periodicamente la documentazione

### Prevenzione
- Utilizzare template standardizzati per nuove traduzioni
- Applicare regole durante code review
- Automatizzare controlli dove possibile

## Collegamenti alla Documentazione

### Documentazione Centrale
- [Struttura Campi Traduzione Completa](raccolta-funzionalita-parte-e.md#translation-field-structure-complete-b7dc8e5a49)
- [Riepilogo Finale Refactor](raccolta-funzionalita-parte-f.md#translation-refactor-complete-summary-4719c0d26a)

### Documentazione Moduli
- [User Module - City Field Refactor](../Modules/User/docs/translation-city-field-refactor-storico.md)
- [<nome progetto> Module - Refactor Summary](../Modules/<nome progetto>/docs/translation-refactor-summary-2025-08-08.md)
- [Geo Module - Helper Text Fix](../Modules/Geo/docs/helper-text-normalization-fix.md)
- [User Module - City Field Refactor](../modules/user/docs/translation-city-field-refactor-[date].md)
- [<nome progetto> Module - Refactor Summary](../modules/<nome progetto>/docs/translation-refactor-summary-[date].md)
- [Geo Module - Helper Text Fix](../modules/geo/docs/helper-text-normalization-fix.md)
- [User Module - City Field Refactor](../Modules/User/docs/translation-city-field-refactor-[DATE].md)
- [<nome progetto> Module - Refactor Summary](../Modules/<nome progetto>/docs/translation-refactor-summary-[DATE].md)
- [Geo Module - Helper Text Fix](../Modules/Geo/docs/helper-text-normalization-fix.md)
- [User Module - City Field Refactor](../Modules/User/docs/translation-city-field-refactor-[DATE].md)
- [<nome progetto> Module - Refactor Summary](../Modules/<nome progetto>/docs/translation-refactor-summary-[DATE].md)
- [Geo Module - Helper Text Fix](../Modules/Geo/docs/helper-text-normalization-fix.md)
- [User Module - City Field Refactor](../Modules/User/docs/translation-city-field-refactor-[DATE].md)
- [<nome progetto> Module - Refactor Summary](../Modules/<nome progetto>/docs/translation-refactor-summary-[DATE].md)
- [Geo Module - Helper Text Fix](../Modules/Geo/docs/helper-text-normalization-fix.md)
- [User Module - City Field Refactor](../Modules/User/docs/translation-city-field-refactor-[DATE].md)
- [<nome progetto> Module - Refactor Summary](../Modules/<nome progetto>/docs/translation-refactor-summary-[DATE].md)
- [Geo Module - Helper Text Fix](../Modules/Geo/docs/helper-text-normalization-fix.md)
- [User Module - City Field Refactor](../Modules/User/docs/translation-city-field-refactor-storico.md)
- [<nome progetto> Module - Refactor Summary](../Modules/<nome progetto>/docs/translation-refactor-summary-2025-08-08.md)
- [Geo Module - Helper Text Fix](../Modules/Geo/docs/helper-text-normalization-fix.md)
- [User Module - City Field Refactor](../modules/user/docs/translation-city-field-refactor-[date].md)
- [<nome progetto> Module - Refactor Summary](../modules/<nome progetto>/docs/translation-refactor-summary-[date].md)
- [Geo Module - Helper Text Fix](../modules/geo/docs/helper-text-normalization-fix.md)
- [User Module - City Field Refactor](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#translation-city-field-refactor-completo-campi-citta-modulo-c2d25d858f)
- [<nome progetto> Module - Refactor Summary](../Modules/<nome progetto>/docs/translation-refactor-summary-2025-08-08.md)
- [Geo Module - Helper Text Fix](../../../../Geo/docs/wiki/reference/raccolta-funzionalita-parte-a.md#helper-text-normalization-fix-1c72d57273)
- [User Module - City Field Refactor](../modules/user/docs/translation-city-field-refactor-[date].md)
- [<nome progetto> Module - Refactor Summary](../modules/<nome progetto>/docs/translation-refactor-summary-[date].md)
- [Geo Module - Helper Text Fix](../../../../Geo/docs/wiki/reference/raccolta-funzionalita-parte-a.md#helper-text-normalization-fix-1c72d57273)
- [User Module - City Field Refactor](../Modules/User/docs/translation-city-field-refactor-[DATE].md)
- [<nome progetto> Module - Refactor Summary](../Modules/<nome progetto>/docs/translation-refactor-summary-[DATE].md)
- [Geo Module - Helper Text Fix](../../../../Geo/docs/wiki/reference/raccolta-funzionalita-parte-a.md#helper-text-normalization-fix-1c72d57273)
- [User Module - City Field Refactor](../Modules/User/docs/translation-city-field-refactor-[DATE].md)
- [<nome progetto> Module - Refactor Summary](../Modules/<nome progetto>/docs/translation-refactor-summary-[DATE].md)
- [Geo Module - Helper Text Fix](../../../../Geo/docs/wiki/reference/raccolta-funzionalita-parte-a.md#helper-text-normalization-fix-1c72d57273)
- [User Module - City Field Refactor](../Modules/User/docs/translation-city-field-refactor-[DATE].md)
- [<nome progetto> Module - Refactor Summary](../Modules/<nome progetto>/docs/translation-refactor-summary-[DATE].md)
- [Geo Module - Helper Text Fix](../../../../Geo/docs/wiki/reference/raccolta-funzionalita-parte-a.md#helper-text-normalization-fix-1c72d57273)
- [User Module - City Field Refactor](../Modules/User/docs/translation-city-field-refactor-[DATE].md)
- [<nome progetto> Module - Refactor Summary](../Modules/<nome progetto>/docs/translation-refactor-summary-[DATE].md)
- [Geo Module - Helper Text Fix](../../../../Geo/docs/wiki/reference/raccolta-funzionalita-parte-a.md#helper-text-normalization-fix-1c72d57273)
- [User Module - City Field Refactor](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#translation-city-field-refactor-completo-campi-citta-modulo-c2d25d858f)
- [<nome progetto> Module - Refactor Summary](../Modules/<nome progetto>/docs/translation-refactor-summary-2025-08-08.md)
- [Geo Module - Helper Text Fix](../../../../Geo/docs/wiki/reference/raccolta-funzionalita-parte-a.md#helper-text-normalization-fix-1c72d57273)
- [User Module - City Field Refactor](../modules/user/docs/translation-city-field-refactor-[date].md)
- [<nome progetto> Module - Refactor Summary](../modules/<nome progetto>/docs/translation-refactor-summary-[date].md)
- [Geo Module - Helper Text Fix](../../../../Geo/docs/wiki/reference/raccolta-funzionalita-parte-a.md#helper-text-normalization-fix-1c72d57273)

### Script e Tool
- [Helper Text Audit Script](../../helper-text-audit-script.php)
- [Italian Text Validation Script](../../italian-text-validation-refined.php)
- [Obbligatorio Audit Script](../../obbligatorio-audit-script.php)

---

**Data Creazione**: 8 Agosto 2025
**Ultima Validazione**: 8 Agosto 2025
**Status**: ✅ TUTTI I CONTROLLI SUPERATI
**Conformità**: ✅ PROGETTO COMPLETAMENTE CONFORME
**Conformità**: ✅ PROGETTO COMPLETAMENTE CONFORME
**Conformità**: ✅ PROGETTO COMPLETAMENTE CONFORME
**Conformità**: ✅ PROGETTO COMPLETAMENTE CONFORME
**Conformità**: ✅ PROGETTO COMPLETAMENTE CONFORME


<a id="google-translate-814b9ceae3"></a>

## google_translate

Fonte `wiki/_integration/google-translate.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "google_translate"
module: "Lang"
type: concept
tags: [google, translate]
created: 2026-07-14
updated: 2026-07-14
qmd: "google translate"
related:
  - "./italian-text-refined-audit-report.md"
  - "../../italian-text-refined-audit-report.md"
status: superseded
superseded_by: ../../_integration/google-translate.md
~~~

</details>

# google_translate

<!-- Contenuto migrato da _docs/google_translate.txt -->

https://medium.com/@mwaqasiu/translating-text-in-laravel-made-easy-with-translatetexthelper-and-google-translate-library-214c7c76d655
# google_translate

<!-- Contenuto migrato da _docs/google_translate.txt -->

https://medium.com/@mwaqasiu/translating-text-in-laravel-made-easy-with-translatetexthelper-and-google-translate-library-214c7c76d655


<a id="links-d20e9ab39b"></a>

## links

Fonte `wiki/_integration/links.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "links"
module: "Lang"
type: concept
tags: [google, translate]
created: 2026-07-14
updated: 2026-07-14
qmd: "google translate"
related:
  - "./italian-text-refined-audit-report.md"
  - "../../italian-text-refined-audit-report.md"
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

## Fonti fuse (2026-10-05, agente-2 docs-merge)

Da `links01.md` (fuso qui):

https://github.com/JoggApp/laravel-google-translate

https://github.com/Stichoza/google-translate-php (1700 stars)

https://medium.com/@mwaqasiu/translating-text-in-laravel-made-easy-with-translatetexthelper-and-google-translate-library-214c7c76d655


<a id="links01-206027e721"></a>

## links01

Fonte `wiki/_integration/links01.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "links01"
module: "Lang"
type: concept
tags: [google, translate]
created: 2026-07-14
updated: 2026-07-14
qmd: "google translate"
related:
  - "./italian-text-refined-audit-report.md"
  - "../../italian-text-refined-audit-report.md"
status: superseded
superseded_by: ../../integration/links01.md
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
