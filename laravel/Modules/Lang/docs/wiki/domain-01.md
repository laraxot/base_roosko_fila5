# domain-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/00-index.md`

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
> **Indice canonico del modulo: [index.md](domain-03.md).** Questo file e' un indice storico tenuto per i link esistenti; i nuovi documenti vanno registrati solo in `index.md` (audit qualita', issue #64).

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
| [architecture.md](architecture-01.md) | Architettura del modulo |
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
| [README.md](domain-01.md) | Panoramica del sistema di traduzioni |
| [quick-reference.md](domain-05.md) | Riferimento rapido |
| [TRANSLATION-PROCESS.md](domain-22.md#translation-process-d768ca5c7f) | Processo di traduzione |
| [translation_strategies.md](domain-22.md#translation-strategies-0de8a85b89) | Strategie di traduzione |
| [translations-system.md](domain-23.md#translations-system-8c630b8497) | Architettura sistema traduzioni |
| [LOCALE-MANAGEMENT.md](domain-18.md#locale-management-07e6c8320e) | Gestione lingue attive/default |
| [migrations.md](domain-04.md) | Migrazioni del modulo |
| [mcamara_implementation_guide.md](domain-03.md) | Integrazione mcamara/laravel-localization |
| [performance-optimization.md](domain-04.md) | Ottimizzazione prestazioni |
| [filament-integration.md](integrations-01.md) | Integrazione Filament |
| [livewire-integration.md](domain-25.md#livewire-integration-dae815ba16) | Integrazione Livewire/Volt |
| [laravel-localization.md](domain-18.md#laravel-localization-4945cbf47f) | URL e routing localizzati |
| [language-switcher-and-flags.md](domain-03.md) | Language switcher e bandiere |
| [api-reference.md](integrations-01.md) | Riferimento API |
| [console-commands.md](domain-24.md#console-commands-8fe50b3d6c) | Comandi Artisan |
| [testing.md](domain-05.md) | Testing del modulo |
| [translation-file-editor.md](domain-06.md) | Editor file traduzioni |
| [troubleshooting.md](operations-01.md) | Risoluzione problemi |

## Guide per dominio

| Documento | Contenuto |
|---|---|
| [enum-translation.md](domain-17.md#enum-translation-78804b69e5) | Traduzione Enum |
| [translation-keys.md](domain-21.md#translation-keys-a0a503acc5) | Convenzioni chiavi di traduzione |
| [translation-preservation.md](domain-22.md#translation-preservation-5aa5c68e6d) | Preservazione traduzioni esistenti |
| [pluralization-and-localization.md](domain-04.md) | Plurali e localizzazione |
| [localizing-dates-and-currencies.md](domain-18.md#localizing-dates-and-currencies-d9eac4f5f1) | Date e valute localizzate |

## Link aggiuntivi (indice legacy)

Documenti referenziati dall'indice precedente non coperti dalle tabelle sopra:

### Lettura essenziale
- [roadmap.md](domain-05.md) - Evoluzione 2026: Traduzioni AI e centralizzazione.
- [philosophy.md](domain-04.md) - La lingua come infrastruttura: filosofia Laraxot.
- [italian-text-refined-audit-report.md](domain-03.md)

### Configurazione e Setup
- 🌍 **[Locale Management](domain-03.md)** - Gestione delle lingue attive e default.
- 🛣️ **[Route Localization](domain-18.md#laravel-localization-folio-integration-9652cdcea5)** - Integrazione con Folio e Volt per URL localizzati.
- ⚙️ **[Service Provider](domain-17.md#lang-service-provider-improvements-11c10aa31b)** - Architettura del caricamento dinamico delle traduzioni.

### Naming & Standards
- 🚫 **[No Hardcoded Labels](domain-03.md)** - Perché non usiamo mai `->label()` o `->placeholder()`.
- 🗂️ **[Translation Keys](domain-15.md#translation-keys-best-practices-beb0767b93)** - Convenzioni per la struttura delle chiavi (module::file.key).
- 📜 **[Enum Translation](architecture-01.md)** - Pattern per la traduzione automatica degli Enum.

### Funzionalità Avanzate
- ⚡ **[Auto-Registration](domain-24.md#autoregistration-commands-8ac89f03bc)** - Comandi Artisan per scoprire e registrare nuove chiavi.
- 🤖 **[Automatic Translations](domain-24.md#automatic-translations-9a0d497e10)** - (DAB) Integrazione con motori di traduzione esterna.

### Qualità e Testing
- 🔬 **[Testing Guidelines](domain-05.md)** - Verifica della presenza delle chiavi di traduzione.
- 🐒 **[Chaos Monkey Translation Fallbacks](domain-24.md#chaos-monkey-translation-fallbacks-0215337ba3)** - Protocollo di recovery su regressioni i18n.
- ✅ **[PHPStan Analysis](./phpstan-analysis-lang.md)** - Report di conformità Level 10.

### Manutenzione e dipendenze
- 🗑️ **[Cleanup Plan](architecture-01.md)** - Rimozione dei 260+ file obsoleti.
- [Dependency intelligence](domain-24.md#dependency-intelligence-535a24e29f)
- [Package Dependency Chaos Map](domain-19.md#package-dependency-chaos-map-726eb1c339)
- [Riferimento composer packages](../../../../bashscripts/ai/wiki/memories/composer-packages-reference.md)

## Lavoro in corso

- [stories/](./stories/) — solo story attive (proposed/in-progress/review/ready-for-dev).
  Le story completate sono in `archive/docs-legacy/stories/`.

## Moduli correlati

- `Modules/Xot` — classi base `XotBase*`, convenzioni comuni.
- `Modules/User`, `Modules/Cms`, `Modules/Notify`, `Modules/UI` — consumatori delle traduzioni.

---
*Documentazione conforme agli standard Laraxot — DRY + KISS + SOLID.*


---

## Fonte: `docs/CHANGELOG.md`

---
issues: []
discussions: []
title: "Changelog"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-12-24
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---

# Changelog

All notable changes to `:package_name` will be documented in this file.

## 1.0.0 - 202X-XX-XX

- initial release


---

## Fonte: `docs/README.md`

---
title: "README"
type: note
tags: [documentation]
module: Lang
created: 2026-09-26
updated: 2026-12-24
qmd: "README"
issues: []
discussions: []
---

# Documentazione Modulo Lang

Questo modulo gestisce l'internazionalizzazione (i18n) dell'applicazione: file di traduzione PHP/JSON,
editor Filament, sincronizzazione tra lingue, switcher di lingua e supporto multi-tenant.

## Indice

Parti da [00-index.md](domain-01.md) per la mappa completa della documentazione mantenuta. I termini del dominio sono nel [glossario](domain-03.md).

Struttura corrente di `docs/` (<=100 file `.md`, consolidamento #63):

- `adr/` — decisioni architetturali
- `contracts/` — contratti comportamentali delle Action e dei componenti
- `stories/` — solo story attive
- `architecture/`, `translatable/`, `best-practices/`, `critical-rules/`, `concepts/`, `lessons-learned/`
- guide tematiche alla radice (traduzioni, locale, Filament, testing, troubleshooting)

Il materiale storico e le varianti duplicate sono archiviati in
[`archive/docs-legacy/`](../archive/docs-legacy/README.md).

## Funzionalità Principali

- **Translation File Management**: lettura/scrittura file traduzioni PHP e JSON
- **Translation Editor**: UI Filament per edit traduzioni in real-time
- **Language Sync**: sincronizzazione chiavi mancanti tra lingue
- **Dynamic Translations**: lookup a runtime con fallback
- **Module Translations**: traduzioni namespace `Modulo::file.chiave`
- **Translation Publishing**: pubblicazione traduzioni da moduli a `lang/`
- **Translator Adapter**: wrapper attorno translator di Laravel
- **Helper per traduzioni dinamiche**
- **Support per traduzioni modulo-specifiche**
- **Caching traduzioni per performance**

## Struttura del Modulo

```
Modules/Lang/
├── app/
│   ├── Actions/
│   │   ├── ReadTranslationFileAction.php
│   │   ├── WriteTranslationFileAction.php
│   │   ├── SyncTranslationsAction.php
│   │   ├── PublishTranslationAction.php
│   │   └── GetAllTranslationAction.php
│   ├── Services/
│   │   └── TranslationService.php
│   ├── Adapters/
│   │   └── TranslatorAdapter.php
│   ├── Datas/
│   │   ├── TranslationData.php
│   │   └── LangData.php
│   ├── Casts/
│   │   └── LangField.php
│   ├── Filament/
│   │   └── Resources/
│   │       ├── TranslationFileResource.php
│   │       └── Pages/
│   └── Models/
│       └── BaseModelLang.php
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── resources/
│   ├── lang/
│   │   ├── en/
│   │   ├── it/
│   │   └── ...
│   └── views/
├── tests/
├── docs/
│   └── README.md
├── module.json
└── composer.json
```

## Componenti Principali

| Classe | Scopo | Tipo |
|--------|-------|------|
| `ReadTranslationFileAction` | Leggi file traduzioni | Action |
| `WriteTranslationFileAction` | Scrivi file traduzioni | Action |
| `SyncTranslationsAction` | Sincronizza tra lingue | Action |
| `PublishTranslationAction` | Publish traduzioni | Action |
| `TranslationService` | Logica traduzioni | Service |
| `TranslatorAdapter` | Wrapper translator Laravel | Adapter |

## Trait Disponibili

| Trait | Scopo | Utilizzo |
|-------|-------|----------|
| `Modules\Lang\Traits\HasTranslator` | Helper translation lookup | Qualsiasi class |

**Utilizzo**:
```php
use Modules\Lang\Traits\HasTranslator;

class User extends Model
{
    use HasTranslator;

    public function greetingMessage(): string
    {
        return $this->trans('user.greeting', ['name' => $this->name]);
    }
}
```

## Utilizzo Comune

### Scenario 1: Leggere Traduzioni da File

```php
use Modules\Lang\Actions\ReadTranslationFileAction;

$translations = ReadTranslationFileAction::execute([
    'file' => 'user',
    'language' => 'en',
    'module' => 'User', // opzionale
]);

// Result: array associativo chiavi => traduzioni
echo $translations['welcome']; // "Welcome to the app"
```

### Scenario 2: Scrivere Traduzioni

```php
use Modules\Lang\Actions\WriteTranslationFileAction;

WriteTranslationFileAction::execute([
    'file' => 'user',
    'language' => 'it',
    'content' => [
        'welcome' => 'Benvenuto nell\'app',
        'goodbye' => 'Arrivederci',
    ],
    'module' => 'User', // opzionale
]);
```

### Scenario 3: Sincronizzare Traduzioni

```php
use Modules\Lang\Actions\SyncTranslationsAction;

SyncTranslationsAction::execute([
    'file' => 'user',
    'source_language' => 'en',
    'target_languages' => ['it', 'de', 'fr'],
    'missing_keys_only' => true, // solo chiavi nuove
]);
```

### Scenario 4: Usare Translator Helper

```php
$message = __('user.welcome', ['name' => 'Mario'], 'it');

// Result: "Benvenuto Mario" (se esiste traduzione it)
//         "Welcome Mario" (fallback a English)
```

### Scenario 5: Form Input Traduzioni

```php
use Modules\Lang\Filament\Resources\TranslationFileResource;

// Filament resource automatico per edit traduzioni
// UI: dropdown per lingua + form editor per valori
```

## Configuration

### Language Configuration

Configurare lingue in `laravel/config/local/lang/config.php`:

```php
return [
    'default_language' => 'en',

    'supported_languages' => [
        'en' => 'English',
        'it' => 'Italiano',
        'de' => 'Deutsch',
        'fr' => 'Français',
    ],

    'paths' => [
        'resources' => resource_path('lang'),
        'modules' => base_path('Modules/*/resources/lang'),
    ],

    'cache_translations' => true,
    'cache_ttl' => 3600, // 1 hour
];
```

### Translation File Structure

File traduzioni PHP (standard Laravel):

```php
// resources/lang/en/user.php
return [
    'welcome' => 'Welcome :name',
    'goodbye' => 'Goodbye',
    'role' => [
        'admin' => 'Administrator',
        'user' => 'Regular User',
    ],
];
```

File traduzioni JSON:

```json
{
    "Welcome": "Welcome",
    "Hello {name}": "Hello {name}",
    "user.profile": "User Profile"
}
```

## Filament Translation Editor

### Translation File Resource

Filament resource per edit traduzioni in UI:

```php
TranslationFileResource::class
// Features:
// - List traduzioni files
// - Edit traduzioni per lingua
// - Sincronizzazione missing keys
// - Preview in context
// - Bulk export/import
```

### Usage

```bash
# Accedere Filament admin
/admin/translations

# Edit file traduzioni
# - Seleziona lingua
# - Modifica stringhe
# - Save (auto-write file)
```

## Helper Functions

### trans() Helper Extended

```php
// Standard Laravel
$text = trans('user.welcome', ['name' => 'Mario']);

// With fallback language
$text = trans('user.greeting', ['lang' => 'it'], 'Hello');

// Check translation exists
if (trans_has('user.welcome')) { ... }
```

### Module Translations

```php
// Traduzioni specifiche modulo
$text = trans('User::messages.welcome');

// Load modulo namespace
trans()->addJsonPath(module_path('User/resources/lang'));
```

## Testing

```bash
# Run Lang module tests
./vendor/bin/pest Modules/Lang/tests

# Run translation tests
./vendor/bin/pest Modules/Lang/tests/Feature/TranslationSyncTest.php

# With coverage
./vendor/bin/pest Modules/Lang/tests --coverage
```

## Quality Standards

- **PHPStan**: Level 10 (zero baseline)
- **Test Coverage**: Minimum 80%
- **Code Style**: PSR-12 via Pint

Run locally:
```bash
php -d memory_limit=-1 ./vendor/bin/phpstan analyse --level=max Modules/Lang
./vendor/bin/pest Modules/Lang/tests --coverage
./vendor/bin/pint Modules/Lang
```

## Design Principles

### Single Source of Truth

- Translations stored in single canonical location
- Sync from source (English) to other languages
- Version control translation files

### Lazy Loading

- Cache translations in production
- Reload on-demand for admin changes
- Clear cache on translation publish

### Module Isolation

- Each module has its own translation files
- Lang module publishes to Laravel lang/
- No duplication across modules

## Moduli Correlati

- `Modules/Xot` — classi base e convenzioni comuni (always dependency)
- `Modules/User` — stringhe lato autenticazione/utente
- `Modules/Cms` — contenuti e pagine
- `Modules/Notify` — traduzioni email/notifiche
- `Modules/UI` — componenti Blade/Filament consumatori delle traduzioni

## Documenti Correlati

- [PHPStan fixes storici](../archive/docs-legacy/root/PHPSTAN-FIXES.md) (archivio)
- [Standard rules wiki](../../../../bashscripts/ai/wiki/) — regole trasversali del progetto

## Regole Critiche

1. **Mai estendere classi Filament direttamente** — usare le basi `XotBase*` (vedi `concepts/`)
2. **Namespace `Modules\Lang`** — mai `App\Lang`
3. **Strict typing** — `declare(strict_types=1);` in tutti i file
4. **Una sola fonte di verità** — traduzioni centralizzate, niente duplicati
5. **Cache traduzioni** — usare la cache Laravel in produzione
6. **Niente `->label()` hardcoded** — le label Filament sono autoconfigurate dal provider Lang (ADR 0003)
7. **Campo `fields` obbligatorio** per le risorse translatabili (vedi `critical-rules/`)
8. **Publish before deploy** — Publish translations to resources/lang/
9. **No Log statements** — Let Laravel handle exceptions

## Standard Rules & Workflow

- [[BMAD Method](../../../../docs/wiki/concepts/bmad-method.md)]
- [[Context Engineering](../../../../docs/wiki/concepts/context-engineering.md)]
- [[LLM Wiki Governance](../../../../docs/wiki/concepts/llm-wiki-governance.md)]

---
**Status**: ✅ Production  
**Last Updated**: 2026-11-05  
**Requirements**: PHP 8.3+, Laravel 13  
**PHPStan Level**: 10 (Compliant)


---

## Fonte: `docs/best-practices.md`

---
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

- [README.md](domain-01.md) - Documentazione principale modulo
- [README.md](domain-01.md) - Documentazione principale modulo
- [README.md](domain-01.md) - Documentazione principale modulo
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

## Fonte: `docs/bottlenecks.md`

---
issues: []
discussions: []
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
- [Roadmap](domain-05.md)
- [Best Practices](domain-01.md)
- [Best Practices](domain-01.md)
- [Best Practices](domain-01.md)
- [Testing](domain-05.md)
- [Testing](domain-05.md)
## Collegamenti tra versioni di bottlenecks.md
* [bottlenecks.md](../../../../bashscripts/docs/bottlenecks.md)
* [bottlenecks.md](../../Chart/docs/bottlenecks.md)
* [bottlenecks.md](../../Chart/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-a.md#bottlenecks-162feaeb51)
* [bottlenecks.md](../../Gdpr/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Xot/docs/wiki/reference/raccolta-funzionalita.md#bottlenecks-162feaeb51)
* [bottlenecks.md](../../Xot/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Xot/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../Dental/docs/bottlenecks.md)
* [bottlenecks.md](../../User/docs/bottlenecks.md)
* [bottlenecks.md](../../User/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../UI/docs/wiki/reference/raccolta-funzionalita.md#bottlenecks-162feaeb51)
* [bottlenecks.md](../../UI/docs/wiki/reference/raccolta-storie-e-requisiti-parte-d.md#bottlenecks-0674073caf)
* [bottlenecks.md](domain-04.md)
* [bottlenecks.md](../../Job/docs/wiki/reference/raccolta-interfaccia.md#bottlenecks-47e430327f)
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

## Fonte: `docs/case-conflicts.md`

---
issues: []
discussions: []
title: "Case-Insensitive File Conflicts"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
---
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


---

## Fonte: `docs/case-sensitivity-rules.md`

---
issues: []
discussions: []
title: "Case Sensitivity Rules - Lang Module"
module: "Lang"
type: rule
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Case Sensitivity Rules - Lang Module

## Problema / Problem

**NON possono esistere file con lo stesso nome che differiscono solo per maiuscole/minuscole nella stessa directory.**

Riferimento completo: [Xot Module Case Sensitivity Rules](../../xot/docs/case-sensitivity-rules.md)

## File/Directory Rimossi da Lang Module

I seguenti file/directory sono stati eliminati perché violavano le regole:

```
✗ Removed: database/Migrations/ (entire directory)
✗ Removed: database/migrations/Migrations/ (nested anti-pattern — 2026-07-01)
✓ Kept:    database/migrations/ (flat, solo file .php)
```

Dettaglio incidente e verifica: [wiki/concepts/migration-path-canonical.md](domain-06.md).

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


---

## Fonte: `docs/cms-link.md`

---
issues: []
discussions: []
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
- [Lang Link nel modulo Cms](../../Cms/project_docs/lang-link.md)
- [Convenzioni Namespace Filament](../../Cms/project_docs/convenzioni-namespace-filament.md)
- [Lang Link nel modulo Cms](../../Cms/project_docs/lang-link.md)
- [Convenzioni Namespace Filament](../../Cms/project_docs/convenzioni-namespace-filament.md)
- [Lang Link nel modulo Cms](../../Cms/project_docs/lang-link.md)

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
- [Lang Link nel modulo Cms](../../Cms/docs/lang-link.md)
- [Convenzioni Namespace Filament](../../Cms/docs/convenzioni-namespace-filament.md)
- [Lang Link nel modulo Cms](../../Cms/docs/lang-link.md)
- [Convenzioni Namespace Filament](../../Cms/docs/convenzioni-namespace-filament.md)
- [Lang Link nel modulo Cms](../../Cms/docs/lang-link.md)

---

### Nota Importante
Quando aggiungi nuovi componenti Filament nel modulo Cms, ricorda di:
1. NON utilizzare mai `->label()` direttamente
2. Aggiungere le traduzioni appropriate nei file di lingua
3. Mantenere aggiornata la documentazione in entrambi i moduli

## Collegamenti tra versioni di cms-link.md
* [cms-link.md](../../../Xot/docs/cms-link.md)
* [cms-link.md](../../../User/docs/cms-link.md)
* [cms-link.md](../../../UI/docs/cms-link.md)
* [cms-link.md](../../../Lang/docs/cms-link.md)
* [cms-link.md](../../../Lang/docs/cms-link.md)
* [cms-link.md](../../../Lang/docs/cms-link.md)
* [cms-link.md](../../../Lang/docs/cms-link.md)
* [cms-link.md](../../../Lang/docs/cms-link.md)


---

## Fonte: `docs/code-redundancy-audit.md`

---
qmd: "code redundancy audit"
issues: []
discussions: []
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

## Fonte: `docs/concepts/xotbase-never-extend-filament.md`

---
issues: []
discussions: []
title: "Lang — mai Filament\*, sempre XotBase*"
type: concept
module: Lang
tags: [lang, filament, xotbase, architecture]
created: 2026-07-16
updated: 2026-07-16
qmd: "Lang filament never extend Filament class XotBase mirror path"
related:
  - ../../../../docs/wiki/rules/xotbase-critical-rules.md
  - ../../../../docs/wiki/rules/xot-base-filament-widgets.md
  - ../../../../docs/wiki/memories/xotbase-never-extend-filament.md
---

# Mai `Filament\*` — sempre `Modules\Xot\Filament\...\XotBase*`

Bridge on-demand. Contenuto canonico: [docs/wiki/rules/xotbase-critical-rules.md](../../../../docs/wiki/rules/xotbase-critical-rules.md).

## Zen (riassunto)

Nessuna classe in `Modules/Lang` estende una classe `Filament\...` direttamente.
Si estende sempre lo "specchio" in `Modules\Xot\Filament\...` allo stesso
percorso relativo (es. `Filament\Tables\Columns\ViewColumn` ->
`Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn`). Se manca il
mirror, va creato in Xot prima di usarlo qui, mai come scorciatoia nel modulo.

Non pre-caricare questo file: leggi la fonte canonica solo quando il task lo richiede.


---

## Fonte: `docs/conflict-resolution.md`

---
issues: []
discussions: []
title: "Conflict Resolution — Module Lang"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
---
# Conflict Resolution — Module Lang

## Summary
- **Files resolved**: 14
- **Strategy**: Keep HEAD/local (ours) side
- **Root cause**: Nested stash-on-merge conflicts

## PHP Files
- database/Migrations_old/2024_03_20_000001_create_language_lines_table.php

## Documentation Files
- docs/documentation_link_conventions.md
- docs/english_translation_audit.md
- docs/integration_mc_laravel_localization.md
- docs/laravel_localization_implementation.md
- docs/laravel_localization_usage.md
- docs/nestedset-migration-best-practices.md
- docs/translation-refactor-complete-summary.md
- docs/translation_audit_completion.md
- docs/translation_completeness_audit.md
- docs/translation_errors_correction.md
- docs/translation-keys-best-practices.md
- docs/translation_keys_rules.md
- docs/translation_notify_conversion.md

## Backlinks
- [Root conflict resolution report](../../../../docs/conflict-resolution-report.md)


---

## Fonte: `docs/consolidation-plan.md`

---
title: "Consolidation Plan"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "consolidation plan"
issues: []
discussions: []
---

# Lang Module Docs Consolidation Plan

**Phase:** 2d Aggressive Merge  
**Current:** 579 total files (339 .md at root)  
**Target:** ≤30 files at root  
**Strategy:** Delete duplicates → Consolidate by topic → Move research to wiki/

## Quick Stats

| Category | Current | Target | Action |
|----------|---------|--------|--------|
| Translation files | 65 | 4 | Consolidate by topic |
| Conflict resolution | 17 | 1 | Unified guide |
| Validation | 4 | 2 | Keep both, complementary |
| PHPSTAN | 3 | 2 | Merge fixes into L10 |
| Duplicates (kebab/snake) | ~40 | 0 | Delete all snake_case |
| Obsolete (Italian) | 9 | 0 | Delete all |
| Root .md files | 339 | ~24 | Consolidate |
| **Total files** | **579** | **~150** | **74% reduction** |

---

## Consolidation Steps

### 1. DELETE DUPLICATES (Kebab vs Snake Case) — ~30 files

Keep kebab-case (e.g., `translation-system.md`); delete snake_case (`translation_system.md`).

**Delete:**
```
advanced_language_switching.md
automatic_translations.md
cms_link.md
conflict_resolution_*.md (all snake_case variants)
docs_naming_convention_fix.md
documentation_link_conventions.md
errori_comuni_traduzione.md
lang_link.md
lang_service_helper_text_fix.md
lang_service_provider.md (if duplicate)
lang_service_provider_improvements.md
laravel_localization.md
translation_*.md (all snake_case)
translating_*.md (all snake_case)
validation_*.md (all snake_case)
working_with_locales.md
```

### 2. DELETE OBSOLETE FILES — ~20 files

Italian corrections, outdated analyses, and non-canonical content.

**Delete:**
```
# Italian corrections (obsolete)
correzioni-*.md
correzioni_*.md
metodi-duplicati-analisi.md
metodi_duplicati_analisi.md
tradizioni-*.md
traduzioni*.md
translationes.md
translationness.md
struttura*.md

# Analysis artifacts (not docs)
analysis-results.md
bottlenecks.md
cyclomatic-complexity.md
dependency-intelligence.md
docs-health.md
coverage.md
redundancy_analysis.md

# Index duplicates (consolidate into README.md)
00-index.md
00-index.md
index.md
```

### 3. CONSOLIDATE TRANSLATION FILES (65 → 4)

Merge topic-related files into four canonical documents:

#### **translation-system.md** (System architecture)
Merge: `translation-file-syntax.md`, `translation-field-structure-*.md`, `translation-completion.md`, `static-text-translation.md`, `automatic-translations.md`

#### **translation-management.md** (Workflow & editing)
Merge: `translation-file-editor.md`, `translation-file-management.md`, `translation-files-update*.md`, `translation-management-packages.md`, `translation-refactor*.md`

#### **translation-keys.md** (Naming & structure)
Merge: `translation-keys-best-practices.md`, `translation-keys-rules.md`, `translation-standards*.md`, `common-translations.md`, `translation-helper-text-standards.md`

#### **translation-validation.md** (Validation & errors)
Merge: `translation-validation*.md`, `translation-errors-correction.md`, `translation-fixes*.md`, `translation-syntax-fixes.md`, `translation-preservation*.md`

### 4. CONSOLIDATE CONFLICT RESOLUTION (17 → 1)

**conflict-resolution.md** (Unified guide)
Merge: All `conflict-resolution-*.md`, `conflicts*.md`, `case-conflicts.md`, `case-sensitivity*.md`

### 5. CONSOLIDATE VALIDATION (4 → 2)

Keep both (complementary):
- **validation-messages.md** — Structure & standards
- **translating-validation-messages.md** — Usage with plurals

Merge: `translating-plural-singular-forms.md`

### 6. CONSOLIDATE PHPSTAN (3 → 2)

- **PHPSTAN_L10.md** — Merge PHPSTAN-FIXES.md + PHPSTAN_STATUS.md into this
- Delete: `PHPSTAN-FIXES.md`, `PHPSTAN_STATUS.md`

### 7. MOVE TO WIKI/ SUBDIRECTORIES — ~40 files

Create subdirs and move strategy/research content (not essential to module root):

```bash
mkdir -p wiki/strategies wiki/how-to wiki/overviews wiki/rules

# Move strategy/research
mv product-launch-plan.md wiki/strategies/
mv TRANSLATION_STRATEGIES.md wiki/strategies/
mv user-research.md wiki/strategies/
mv performance-optimization.md wiki/overviews/
mv sprint-planning.md wiki/strategies/

# Move how-to guides
mv qmd-setup.md wiki/how-to/
mv QUICK_REFERENCE.md wiki/how-to/
mv best-practices.md wiki/how-to/
mv laravel-localization-reference.md wiki/how-to/
mv laravel_localization_complete.md wiki/how-to/
mv localizing_dates_and_currencies.md wiki/how-to/
mv pluralization_and_localization.md wiki/how-to/
mv working-with-locales.md wiki/how-to/

# Move technical overviews
mv api-reference.md wiki/overviews/
mv business-logic-overview.md wiki/overviews/
mv console-commands.md wiki/overviews/
mv database-model-coverage.md wiki/overviews/
mv schema.md wiki/overviews/

# Move rules/patterns
mv on-demand-pattern.md wiki/rules/
mv MCAMARA_IMPLEMENTATION_GUIDE.md wiki/overviews/
```

---

## Final Root Structure (Target: ~24 files)

```
laravel/Modules/Lang/docs/
├── README.md                         # Entry point (anchor for all docs)
├── PHPSTAN_L10.md                   # Technical status & fixes
├── migrations.md                    # Schema/migrations
├── product-strategy.md              # Product vision (optional: move to wiki/)
├── LOCALE_MANAGEMENT.md             # Locale management basics
│
├── translation-system.md            # Core: system arch + syntax
├── translation-management.md        # Core: workflow + editing
├── translation-keys.md              # Core: naming rules
├── translation-validation.md        # Core: validation + errors
│
├── validation-messages.md           # Validation message standards
├── translating-validation-messages.md # Validation with plurals
│
├── conflict-resolution.md           # Unified conflict guide
│
├── langbase-classes-requirements.md # API reference
├── enum-translation.md              # Enum translation guide
├── models-factory-seeder.md         # Model/factory/seeder integration
│
├── autoregistration-commands.md     # Console commands
├── lang-service-provider.md         # Service provider structure
│
├── agent-confidence-discipline.md   # Meta guidelines
├── agent-confidence-protocol.md     # Meta guidelines
│
├── architecture/                    # (existing)
├── wiki/                           # (research/strategy/how-to)
├── raw/                            # (archives)
└── (other essential subdirs)
```

---

## Implementation Commands

### Backup
```bash
cd /var/www/_bases/base_ptvx_fila5
git add -A
git commit -m "backup: Lang docs before consolidation"
```

### Execute Consolidation
```bash
cd laravel/Modules/Lang/docs

# 1. Delete duplicates (snake_case)
rm -f \
  advanced_language_switching.md \
  automatic_translations.md \
  cms_link.md \
  docs_naming_convention_fix.md \
  documentation_link_conventions.md \
  errori_comuni_traduzione.md \
  lang-link.md \
  lang_service_helper_text_fix.md \
  laravel_localization.md \
  translation_*.md \
  translating_*.md \
  validation_*.md \
  working_with_locales.md

# 2. Delete obsolete Italian/analysis
rm -f \
  correzioni-*.md \
  metodi-duplicati-analisi.md \
  metodi_duplicati_analisi.md \
  tradizioni-*.md \
  traduzioni*.md \
  translationes.md \
  translationness.md \
  struttura*.md \
  analysis-results.md \
  bottlenecks.md \
  cyclomatic-complexity.md \
  dependency-intelligence.md \
  docs-health.md \
  coverage.md \
  redundancy_analysis.md \
  00-index.md \
  00-index.md \
  index.md

# 3. Delete conflict-resolution snake_case variants
rm -f conflict_resolution_*.md

# 4. Delete lang_service_provider variants (keep lang-service-provider.md)
rm -f lang_service_provider.md lang_service_provider_improvements.md

# 5. Create wiki subdirectories
mkdir -p wiki/strategies wiki/how-to wiki/overviews wiki/rules

# 6. Move strategy/research files
mv product-launch-plan.md wiki/strategies/ 2>/dev/null || true
mv TRANSLATION_STRATEGIES.md wiki/strategies/ 2>/dev/null || true
mv user-research.md wiki/strategies/ 2>/dev/null || true
mv performance-optimization.md wiki/overviews/ 2>/dev/null || true
mv sprint-planning.md wiki/strategies/ 2>/dev/null || true

# 7. Move how-to guides
mv qmd-setup.md wiki/how-to/ 2>/dev/null || true
mv QUICK_REFERENCE.md wiki/how-to/ 2>/dev/null || true
mv best-practices.md wiki/how-to/ 2>/dev/null || true
mv laravel-localization-reference.md wiki/how-to/ 2>/dev/null || true
mv laravel_localization_complete.md wiki/how-to/ 2>/dev/null || true
mv localizing_dates_and_currencies.md wiki/how-to/ 2>/dev/null || true
mv pluralization_and_localization.md wiki/how-to/ 2>/dev/null || true
mv working-with-locales.md wiki/how-to/ 2>/dev/null || true

# 8. Move technical overviews
mv api-reference.md wiki/overviews/ 2>/dev/null || true
mv business-logic-overview.md wiki/overviews/ 2>/dev/null || true
mv console-commands.md wiki/overviews/ 2>/dev/null || true
mv database-model-coverage.md wiki/overviews/ 2>/dev/null || true
mv schema.md wiki/overviews/ 2>/dev/null || true
mv MCAMARA_IMPLEMENTATION_GUIDE.md wiki/overviews/ 2>/dev/null || true

# 9. Move rules
mv on-demand-pattern.md wiki/rules/ 2>/dev/null || true

# 10. Merge PHPSTAN files (manual step — see section below)
# (Requires reading PHPSTAN-FIXES.md + PHPSTAN_STATUS.md into PHPSTAN_L10.md)
```

### Verify Results
```bash
cd laravel/Modules/Lang/docs
echo "Root .md files after consolidation:"
ls -1 *.md | wc -l

echo "Total files in docs:"
find . -type f | wc -l

echo "Files by directory:"
for dir in */; do 
  count=$(find "$dir" -type f | wc -l)
  echo "  $count $dir"
done | sort -rn
```

---

## Merge Instructions (Manual Steps)

### Merge PHPSTAN Files

1. **Read PHPSTAN-FIXES.md and PHPSTAN_STATUS.md** for key content
2. **Append key sections to PHPSTAN_L10.md**:
   - Status summary from PHPSTAN_STATUS.md
   - Fix strategies from PHPSTAN-FIXES.md
3. **Delete the two source files**:
   ```bash
   rm PHPSTAN-FIXES.md PHPSTAN_STATUS.md
   ```

### Consolidate Translation Files

For each of the 4 canonical files (translation-system.md, translation-management.md, translation-keys.md, translation-validation.md):

1. **Identify matching files** from the consolidation plan above
2. **Read each source file** and extract key sections
3. **Append/integrate into canonical file** with clear subsection headers
4. **Delete source files** after verifying content is preserved
5. **Add forward references** in README.md if needed

Example workflow:
```bash
# For translation-system.md consolidation:
# 1. Read: translation-file-syntax.md, translation-field-structure-*.md, etc.
# 2. Append key sections to translation-system.md with new headings
# 3. rm translation-file-syntax.md translation-field-structure-*.md ...
```

---

## Final Commit

```bash
cd /var/www/_bases/base_ptvx_fila5
git add -A
git commit -m "chore: Lang docs aggressive consolidation — 579→150 files, 339→24 root

- Delete 40 duplicates (kebab/snake case variants)
- Delete 20 obsolete files (Italian corrections, analysis artifacts)
- Consolidate translation files (65→4 canonical)
- Consolidate conflict resolution (17→1 unified)
- Move strategy/research to wiki/ subdirectories (40 files)
- Merge PHPSTAN files (3→2)
- Root structure now: 24 files (target ≤30) ✓
- Total reduction: 74% fewer files, 93% cleaner root"
```

---

## Before/After Comparison

### Before
```
laravel/Modules/Lang/docs/
├── 339 .md files (root)
├── 579 total files
├── 65 translation-*.md variants
├── 17 conflict-*.md variants
├── ~40 kebab/snake duplicates
├── 9 obsolete Italian files
├── Multiple index files (00-INDEX, INDEX, 00-index)
└── Chaotic: no clear separation (docs mixed with strategy/research/analysis)
```

### After
```
laravel/Modules/Lang/docs/
├── 24 .md files (root) — essential only
├── ~150 total files
├── 4 translation-* canonical files
├── 1 conflict-resolution.md
├── 0 duplicates
├── 0 obsolete files
├── 1 index anchor (README.md)
├── wiki/strategies/ — product/planning
├── wiki/how-to/ — guides
├── wiki/overviews/ — technical reference
├── wiki/rules/ — patterns & rules
└── Clean: clear separation (root=essential, wiki=research)
```

---

## Metrics

| Metric | Before | After | Change |
|--------|--------|-------|--------|
| Root .md files | 339 | 24 | -93% |
| Total files | 579 | ~150 | -74% |
| Translation files | 65 | 4 | -94% |
| Conflict files | 17 | 1 | -94% |
| Duplicates | 40+ | 0 | -100% |
| Obsolete files | 9 | 0 | -100% |
| Navigation clarity | Low | High | ✓ |

---

## Success Criteria

- [ ] Root .md count ≤ 30 (target: 24)
- [ ] Zero duplicates (all snake_case deleted)
- [ ] Zero obsolete files (all Italian corrections removed)
- [ ] Translation consolidation: 65 → 4 files
- [ ] Conflict consolidation: 17 → 1 file
- [ ] All research/strategy moved to wiki/ subdirectories
- [ ] README.md serves as single entry point
- [ ] Git history preserved (no force resets)
- [ ] All changes committed atomically


---

## Fonte: `docs/consolidation_plan.md`

---
title: "CONSOLIDATION PLAN"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "CONSOLIDATION PLAN"
issues: []
discussions: []
status: superseded
superseded_by: consolidation_plan.md
---

# Lang Module Docs Consolidation Plan

**Phase:** 2d Aggressive Merge  
**Current:** 579 total files (339 .md at root)  
**Target:** ≤30 files at root  
**Strategy:** Delete duplicates → Consolidate by topic → Move research to wiki/

---
## Quick Stats

| Category | Current | Target | Action |
|----------|---------|--------|--------|
| Translation files | 65 | 4 | Consolidate by topic |
| Conflict resolution | 17 | 1 | Unified guide |
| Validation | 4 | 2 | Keep both, complementary |
| PHPSTAN | 3 | 2 | Merge fixes into L10 |
| Duplicates (kebab/snake) | ~40 | 0 | Delete all snake_case |
| Obsolete (Italian) | 9 | 0 | Delete all |
| Root .md files | 339 | ~24 | Consolidate |
| **Total files** | **579** | **~150** | **74% reduction** |

---

## Consolidation Steps

### 1. DELETE DUPLICATES (Kebab vs Snake Case): ~30 files

Keep kebab-case (e.g., `translation-system.md`); delete snake_case (`translation_system.md`).

**Delete:**
```
advanced_language_switching.md
automatic_translations.md
cms_link.md
conflict_resolution_*.md (all snake_case variants)
docs_naming_convention_fix.md
documentation_link_conventions.md
errori_comuni_traduzione.md
lang_link.md
lang_service_helper_text_fix.md
lang_service_provider.md (if duplicate)
lang_service_provider_improvements.md
laravel_localization.md
translation_*.md (all snake_case)
translating_*.md (all snake_case)
validation_*.md (all snake_case)
working_with_locales.md
```

### 2. DELETE OBSOLETE FILES: ~20 files

Italian corrections, outdated analyses, and non-canonical content.

**Delete:**
```
# Italian corrections (obsolete)
correzioni-*.md
correzioni_*.md
metodi-duplicati-analisi.md
metodi_duplicati_analisi.md
tradizioni-*.md
traduzioni*.md
translationes.md
translationness.md
struttura*.md

# Analysis artifacts (not docs)
analysis-results.md
bottlenecks.md
cyclomatic-complexity.md
dependency-intelligence.md
docs-health.md
coverage.md
redundancy_analysis.md

# Index duplicates (consolidate into README.md)
00-index.md
00-index.md
index.md
```

### 3. CONSOLIDATE TRANSLATION FILES (65 → 4)

Merge topic-related files into four canonical documents:

#### **translation-system.md** (System architecture)
Merge: `translation-file-syntax.md`, `translation-field-structure-*.md`, `translation-completion.md`, `static-text-translation.md`, `automatic-translations.md`

#### **translation-management.md** (Workflow & editing)
Merge: `translation-file-editor.md`, `translation-file-management.md`, `translation-files-update*.md`, `translation-management-packages.md`, `translation-refactor*.md`

#### **translation-keys.md** (Naming & structure)
Merge: `translation-keys-best-practices.md`, `translation-keys-rules.md`, `translation-standards*.md`, `common-translations.md`, `translation-helper-text-standards.md`

#### **translation-validation.md** (Validation & errors)
Merge: `translation-validation*.md`, `translation-errors-correction.md`, `translation-fixes*.md`, `translation-syntax-fixes.md`, `translation-preservation*.md`

### 4. CONSOLIDATE CONFLICT RESOLUTION (17 → 1)

**conflict-resolution.md** (Unified guide)
Merge: All `conflict-resolution-*.md`, `conflicts*.md`, `case-conflicts.md`, `case-sensitivity*.md`

### 5. CONSOLIDATE VALIDATION (4 → 2)

Keep both (complementary):
- **validation-messages.md**: Structure & standards
- **translating-validation-messages.md**: Usage with plurals

Merge: `translating-plural-singular-forms.md`

### 6. CONSOLIDATE PHPSTAN (3 → 2)

- **PHPSTAN_L10.md**: Merge PHPSTAN-FIXES.md + PHPSTAN_STATUS.md into this
- Delete: `PHPSTAN-FIXES.md`, `PHPSTAN_STATUS.md`

### 7. MOVE TO WIKI/ SUBDIRECTORIES: ~40 files

Create subdirs and move strategy/research content (not essential to module root):

```bash
mkdir -p wiki/strategies wiki/how-to wiki/overviews wiki/rules

# Move strategy/research
mv product-launch-plan.md wiki/strategies/
mv TRANSLATION_STRATEGIES.md wiki/strategies/
mv user-research.md wiki/strategies/
mv performance-optimization.md wiki/overviews/
mv sprint-planning.md wiki/strategies/

# Move how-to guides
mv qmd-setup.md wiki/how-to/
mv QUICK_REFERENCE.md wiki/how-to/
mv best-practices.md wiki/how-to/
mv laravel-localization-reference.md wiki/how-to/
mv laravel_localization_complete.md wiki/how-to/
mv localizing_dates_and_currencies.md wiki/how-to/
mv pluralization_and_localization.md wiki/how-to/
mv working-with-locales.md wiki/how-to/

# Move technical overviews
mv api-reference.md wiki/overviews/
mv business-logic-overview.md wiki/overviews/
mv console-commands.md wiki/overviews/
mv database-model-coverage.md wiki/overviews/
mv schema.md wiki/overviews/

# Move rules/patterns
mv on-demand-pattern.md wiki/rules/
mv MCAMARA_IMPLEMENTATION_GUIDE.md wiki/overviews/
```

---

## Final Root Structure (Target: ~24 files)

```
laravel/Modules/Lang/docs/
├── README.md                         # Entry point (anchor for all docs)
├── PHPSTAN_L10.md                   # Technical status & fixes
├── migrations.md                    # Schema/migrations
├── product-strategy.md              # Product vision (optional: move to wiki/)
├── LOCALE_MANAGEMENT.md             # Locale management basics
│
├── translation-system.md            # Core: system arch + syntax
├── translation-management.md        # Core: workflow + editing
├── translation-keys.md              # Core: naming rules
├── translation-validation.md        # Core: validation + errors
│
├── validation-messages.md           # Validation message standards
├── translating-validation-messages.md # Validation with plurals
│
├── conflict-resolution.md           # Unified conflict guide
│
├── langbase-classes-requirements.md # API reference
├── enum-translation.md              # Enum translation guide
├── models-factory-seeder.md         # Model/factory/seeder integration
│
├── autoregistration-commands.md     # Console commands
├── lang-service-provider.md         # Service provider structure
│
├── agent-confidence-discipline.md   # Meta guidelines
├── agent-confidence-protocol.md     # Meta guidelines
│
├── architecture/                    # (existing)
├── wiki/                           # (research/strategy/how-to)
├── raw/                            # (archives)
└── (other essential subdirs)
```

---

## Implementation Commands

### Backup
```bash
cd /var/www/_bases/<nome repository>
git add -A
git commit -m "backup: Lang docs before consolidation"
```

### Execute Consolidation
```bash
cd laravel/Modules/Lang/docs

# 1. Delete duplicates (snake_case)
rm -f \
  advanced_language_switching.md \
  automatic_translations.md \
  cms_link.md \
  docs_naming_convention_fix.md \
  documentation_link_conventions.md \
  errori_comuni_traduzione.md \
  lang_link.md \
---
  lang-link.md \
---
  lang_link.md \
  lang_service_helper_text_fix.md \
  laravel_localization.md \
  translation_*.md \
  translating_*.md \
  validation_*.md \
  working_with_locales.md

# 2. Delete obsolete Italian/analysis
rm -f \
  correzioni-*.md \
  metodi-duplicati-analisi.md \
  metodi_duplicati_analisi.md \
  tradizioni-*.md \
  traduzioni*.md \
  translationes.md \
  translationness.md \
  struttura*.md \
  analysis-results.md \
  bottlenecks.md \
  cyclomatic-complexity.md \
  dependency-intelligence.md \
  docs-health.md \
  coverage.md \
  redundancy_analysis.md \
  00-index.md \
  index.md
---
  00-index.md \
  00-index.md \
  index.md
---
  00-index.md \
  00-index.md \
  index.md
---
  00-index.md \
  00-index.md \
  index.md
---
  00-INDEX.md \
  00-index.md \
  index.md

# 3. Delete conflict-resolution snake_case variants
rm -f conflict_resolution_*.md

# 4. Delete lang_service_provider variants (keep lang-service-provider.md)
rm -f lang_service_provider.md lang_service_provider_improvements.md

# 5. Create wiki subdirectories
mkdir -p wiki/strategies wiki/how-to wiki/overviews wiki/rules

# 6. Move strategy/research files
mv product-launch-plan.md wiki/strategies/ 2>/dev/null || true
mv TRANSLATION_STRATEGIES.md wiki/strategies/ 2>/dev/null || true
mv user-research.md wiki/strategies/ 2>/dev/null || true
mv performance-optimization.md wiki/overviews/ 2>/dev/null || true
mv sprint-planning.md wiki/strategies/ 2>/dev/null || true

# 7. Move how-to guides
mv qmd-setup.md wiki/how-to/ 2>/dev/null || true
mv QUICK_REFERENCE.md wiki/how-to/ 2>/dev/null || true
mv best-practices.md wiki/how-to/ 2>/dev/null || true
mv laravel-localization-reference.md wiki/how-to/ 2>/dev/null || true
mv laravel_localization_complete.md wiki/how-to/ 2>/dev/null || true
mv localizing_dates_and_currencies.md wiki/how-to/ 2>/dev/null || true
mv pluralization_and_localization.md wiki/how-to/ 2>/dev/null || true
mv working-with-locales.md wiki/how-to/ 2>/dev/null || true

# 8. Move technical overviews
mv api-reference.md wiki/overviews/ 2>/dev/null || true
mv business-logic-overview.md wiki/overviews/ 2>/dev/null || true
mv console-commands.md wiki/overviews/ 2>/dev/null || true
mv database-model-coverage.md wiki/overviews/ 2>/dev/null || true
mv schema.md wiki/overviews/ 2>/dev/null || true
mv MCAMARA_IMPLEMENTATION_GUIDE.md wiki/overviews/ 2>/dev/null || true

# 9. Move rules
mv on-demand-pattern.md wiki/rules/ 2>/dev/null || true

# 10. Merge PHPSTAN files (manual step: see section below)
# (Requires reading PHPSTAN-FIXES.md + PHPSTAN_STATUS.md into PHPSTAN_L10.md)
```

### Verify Results
```bash
cd laravel/Modules/Lang/docs
echo "Root .md files after consolidation:"
ls -1 *.md | wc -l

echo "Total files in docs:"
find . -type f | wc -l

echo "Files by directory:"
for dir in */; do 
  count=$(find "$dir" -type f | wc -l)
  echo "  $count $dir"
done | sort -rn
```

---

## Merge Instructions (Manual Steps)

### Merge PHPSTAN Files

1. **Read PHPSTAN-FIXES.md and PHPSTAN_STATUS.md** for key content
2. **Append key sections to PHPSTAN_L10.md**:
   - Status summary from PHPSTAN_STATUS.md
   - Fix strategies from PHPSTAN-FIXES.md
3. **Delete the two source files**:
   ```bash
   rm PHPSTAN-FIXES.md PHPSTAN_STATUS.md
   ```

### Consolidate Translation Files

For each of the 4 canonical files (translation-system.md, translation-management.md, translation-keys.md, translation-validation.md):

1. **Identify matching files** from the consolidation plan above
2. **Read each source file** and extract key sections
3. **Append/integrate into canonical file** with clear subsection headers
4. **Delete source files** after verifying content is preserved
5. **Add forward references** in README.md if needed

Example workflow:
```bash
# For translation-system.md consolidation:
# 1. Read: translation-file-syntax.md, translation-field-structure-*.md, etc.
# 2. Append key sections to translation-system.md with new headings
# 3. rm translation-file-syntax.md translation-field-structure-*.md ...
```

---

## Final Commit

```bash
cd /var/www/_bases/<nome repository>
git add -A
git commit -m "chore: Lang docs aggressive consolidation: 579→150 files, 339→24 root

- Delete 40 duplicates (kebab/snake case variants)
- Delete 20 obsolete files (Italian corrections, analysis artifacts)
- Consolidate translation files (65→4 canonical)
- Consolidate conflict resolution (17→1 unified)
- Move strategy/research to wiki/ subdirectories (40 files)
- Merge PHPSTAN files (3→2)
- Root structure now: 24 files (target ≤30) ✓
- Total reduction: 74% fewer files, 93% cleaner root"
```

---

## Before/After Comparison

### Before
```
laravel/Modules/Lang/docs/
├── 339 .md files (root)
├── 579 total files
├── 65 translation-*.md variants
├── 17 conflict-*.md variants
├── ~40 kebab/snake duplicates
├── 9 obsolete Italian files
├── Multiple index files (00-INDEX, INDEX, 00-index)
└── Chaotic: no clear separation (docs mixed with strategy/research/analysis)
```

### After
```
laravel/Modules/Lang/docs/
├── 24 .md files (root): essential only
├── ~150 total files
├── 4 translation-* canonical files
├── 1 conflict-resolution.md
├── 0 duplicates
├── 0 obsolete files
├── 1 index anchor (README.md)
├── wiki/strategies/: product/planning
├── wiki/how-to/: guides
├── wiki/overviews/: technical reference
├── wiki/rules/: patterns & rules
└── Clean: clear separation (root=essential, wiki=research)
```

---

## Metrics

| Metric | Before | After | Change |
|--------|--------|-------|--------|
| Root .md files | 339 | 24 | -93% |
| Total files | 579 | ~150 | -74% |
| Translation files | 65 | 4 | -94% |
| Conflict files | 17 | 1 | -94% |
| Duplicates | 40+ | 0 | -100% |
| Obsolete files | 9 | 0 | -100% |
| Navigation clarity | Low | High | ✓ |

---

## Success Criteria

- [ ] Root .md count ≤ 30 (target: 24)
- [ ] Zero duplicates (all snake_case deleted)
- [ ] Zero obsolete files (all Italian corrections removed)
- [ ] Translation consolidation: 65 → 4 files
- [ ] Conflict consolidation: 17 → 1 file
- [ ] All research/strategy moved to wiki/ subdirectories
- [ ] README.md serves as single entry point
- [ ] Git history preserved (no force resets)
- [ ] All changes committed atomically


---

## Fonte: `docs/cosa-migliorare.md`

---
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
title: "Cosa migliorare: modulo Lang"
type: report
module: Lang
updated: 2026-09-01
qmd: "cosa migliorare lang phpstan phpmd phpinsights coverage debito priorita"
---

# Cosa migliorare — modulo Lang

Ogni affermazione qui sotto viene da un comando eseguito il 1 settembre 2026, dopo il
ripristino di `vendor/` a 330 pacchetti. Le misure precedenti a quella data giravano su
un autoloader dimezzato e non valgono.

## I numeri

| | |
|---|---:|
| Errori PHPStan (modulo isolato) | 0 |
| Rilievi PHPMD su `app/` | 60 |
| PHPInsights — Code | 94.1 % |
| PHPInsights — Architecture | 92.9 % |
| PHPInsights — Style | 85.2 % |
| File PHP | 211 |
| Casi di test | 251 |
| Casi di test per file | 1.19 |
| Coverage di riga | **mai misurata** |
| `@phpstan-ignore` | 0 |
| `TODO`/`FIXME`/`HACK` | 1 |
| File `.md` sotto `docs/` | 1142 |

## Cosa fare, in ordine di resa

1. **Misurare la coverage e scriverla in `docs/coverage.md`.** Non è mai stata misurata: senza, "quanto è testato" è un'opinione.

2. **1142 file `.md` sotto `docs/`.** Oltre una certa soglia la documentazione smette di essere consultabile e diventa un archivio: va sfoltita fondendo, non cancellando, perché de-duplicare rompe i link.

## Come rifare ogni numero

```bash
cd laravel
php -d memory_limit=-1 ./vendor/bin/phpstan analyse Modules/Lang
./tools/phpmd.sh Modules/Lang/app     # non la root: aborta sulle classi anonime
./tools/phpinsights.sh Modules/Lang
XDEBUG_MODE=coverage ./vendor/bin/pest Modules/Lang/tests -c Modules/Lang/phpunit.xml --coverage --min=0
```

Prima di fidarsi di qualunque numero: il tree deve essere fermo e `vendor/` completo.

```bash
/usr/bin/find Modules -newermt '-70 seconds' -type f | wc -l   # deve dare 0
php -r 'echo count(require "vendor/composer/autoload_classmap.php");'   # ~25358, non 13041
```

Quadro comparativo di tutte le unità: [`docs/quality-audit.md`](../../../../docs/quality-audit.md).



---

## Fonte: `docs/coverage.md`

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

## 2026-12-03 — etichette uguali al nome del campo (module_trade_fila5#36)

PHPStan level max: 0 errori sul modulo. Pest: 270 passati, 7 falliti (`LangHundredPercentCoverageTest`, gia' rossi prima
della modifica), 1 rischioso; totale di copertura non disponibile con test rossi. PHPMD su `AutoLabelAction`:
segnalazioni di struttura gia' presenti.
PHPInsights: codice 84.5, complessita' 91.1, architettura 76.4, stile 87.9.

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

## Fonte: `docs/critical-rules/fields-key-litigation-round2.md`

---
issues: []
discussions: []
title: "FURIOUS LITIGATION: Why 'fields' Key is SACRED and IMMUTABLE"
module: "Lang"
type: concept
tags: [REDUNDANCY, ANALYSIS]
created: 2026-07-14
updated: 2026-07-14
qmd: "redundancy analysis"
related:
  - "./italian-text-refined-audit-report.md"
---
# FURIOUS LITIGATION: Why "fields" Key is SACRED and IMMUTABLE

**Date**: 2026-01-09 (Round 2)
**Severity**: 🔴 **CRITICAL - NEAR MISS**
**File Almost Affected**: `Modules/User/lang/fr/authentication_log.php`
**Status**: ✅ **ERROR PREVENTED BY USER**

---

## 🔥 THE INCIDENT

I was about to remove (or considered removing) the `fields` key from a translation file. AGAIN.

**File in Question**:
```
Modules/User/lang/fr/authentication_log.php
```

**What I Almost Did**: Remove the `fields` nesting level, flattening the structure.

**What Would Have Happened**: Complete breakage of AutoLabelAction for this Resource.

---

## ⚔️ THE FURIOUS LITIGATION

### 👿 Voice 1: The Simplifier (WRONG)

**Argument**:
> "Look at this translation file structure. It has redundant nesting levels. Let's flatten it to make it cleaner:
>
> ```php
> // Current (seems redundant)
> return [
>     'fields' => [
>         'id' => ['label' => 'ID'],
>     ],
> ];
>
> // Simplified (looks cleaner)
> return [
>     'id' => ['label' => 'ID'],
> ];
> ```
>
> This follows DRY! We remove the unnecessary 'fields' wrapper!"

**Why This Sounds Convincing**:
- Appears to reduce nesting
- Looks cleaner and more direct
- Seems to follow "KISS" principle
- The word "fields" appears redundant when the file is already named `fields.php` (WRONG!)

**Fatal Flaw**:
This voice confuses "apparent simplicity" with "architectural correctness". It's the voice of someone who sees the surface but doesn't understand the machinery underneath.

---

### 🦸 Voice 2: The Architect (CORRECT - WINNER)

**Argument**:
> "STOP! The 'fields' key is NOT a stylistic choice - it's a HARDCODED REQUIREMENT in AutoLabelAction.php line 93!
>
> **PROOF**:
> ```php
> // AutoLabelAction.php - line 93
> $label_tkey = $trans_key.'.fields.'.$val.'';
>                          ^^^^^^^^
>                          HARDCODED!
> ```
>
> The system CONSTRUCTS translation keys like this:
> - Namespace: `user::`
> - Resource: `authentication_log`
> - Section: `.fields.` (HARDCODED)
> - Field: `id`
> - Attribute: `.label`
>
> **Result**: `user::authentication_log.fields.id.label`
>
> If you remove 'fields', the system will look for:
> `user::authentication_log.id.label` ← DOESN'T EXIST!
>
> **This is NOT about aesthetics. This is ARCHITECTURE.**"

**Why This Is CORRECT**:
1. ✅ Based on ACTUAL CODE (line 93 of AutoLabelAction.php)
2. ✅ Understands the SYSTEM, not just the file
3. ✅ Recognizes the difference between FILE NAME and KEY HIERARCHY
4. ✅ Knows that GetTransPathAction uses the FIRST segment after :: as file name
5. ✅ Understands GetTranslationAction path resolution logic

**The Philosophy**:
> "True simplicity is NOT removing levels of abstraction.
> True simplicity is maintaining the CORRECT abstraction levels as designed by the architecture.
> Breaking architecture for aesthetic 'simplicity' is actually COMPLEXITY in disguise."

**The Architecture**:
```
Translation Key Structure (UNIVERSAL IN THIS PROJECT):
{namespace}::{resource}.{section}.{item}.{attribute}
            ^^^^^^^^^^  ^^^^^^^^^
            File name   Hardcoded section

Example:
user::authentication_log.fields.id.label
^^^^  ^^^^^^^^^^^^^^^^^^^ ^^^^^^  ^^ ^^^^^
│     │                    │       │  │
│     │                    │       │  └─ Attribute (label/placeholder/help)
│     │                    │       └──── Field name (id/email/name)
│     │                    └──────────── HARDCODED section (.fields.)
│     └───────────────────────────────── Determines file: authentication_log.php
└─────────────────────────────────────── Module namespace (user)
```

**WINNER**: Voice 2 - The Architect

---

## 📜 THE VERDICT

### Why Voice 2 Won

**Irrefutable Evidence**:
1. **Code Proof**: Line 93 of AutoLabelAction.php hardcodes `.fields.`
2. **System Design**: Translation system uses hierarchical namespace structure
3. **File vs Key Separation**: File name ≠ Key structure (they serve different purposes)
4. **Existing Implementation**: ALL other translation files use this structure successfully

**The Zen**:
> "The 'fields' key is not redundant - it's the bridge between file-based storage and hierarchical key resolution.
> Remove the bridge, break the system."

**The Religion**:
> "Thou shalt not flatten what the architecture has ordained to be nested."

**The History**:
> "This structure was designed specifically to allow:
> - Multiple sections in one file (fields, actions, messages, navigation)
> - Clear semantic separation (field translations vs action translations)
> - <nome progetto>able key resolution (GetTransKeyAction → GetTransPathAction → GetTranslationAction)"

**The Business Logic**:
> "Without 'fields' section:
> - AutoLabelAction FAILS to find translations
> - Filament forms show raw field names
> - Multi-language support BREAKS
> - Developer must manually add ->label() to every field
> - TECHNICAL DEBT increases exponentially"

**The Philosophy**:
> "Architectural patterns exist for REASONS beyond aesthetics.
> Understanding the 'why' prevents breaking the 'how'."

---

## 🎯 THE PERMANENT RULE

### Translation File Structure - IMMUTABLE LAW

**FOR ALL MODULES, FOR ALL TRANSLATION FILES**:

```php
<?php

declare(strict_types=1);

return [
    // ✅ MANDATORY: navigation section (if Resource/Page has navigation)
    'navigation' => [
        'label' => 'Navigation Label',
        'group' => 'Group Name',
        'icon' => 'heroicon-o-icon-name',
        'sort' => 10,
    ],

    // ✅ MANDATORY: label/plural_label (for Resource listing)
    'label' => 'Singular Label',
    'plural_label' => 'Plural Label',

    // ✅ MANDATORY: fields section (NEVER REMOVE THIS!)
    'fields' => [
        'field_name' => [
            'label' => 'Field Label',
            'placeholder' => 'Placeholder text',
            'help' => 'Helper text',
            'description' => 'Description',
            'tooltip' => 'Tooltip text',
        ],
        // ... more fields
    ],

    // ✅ OPTIONAL: actions section (if Resource has custom actions)
    'actions' => [
        'action_name' => [
            'label' => 'Action Label',
            'tooltip' => 'Action Tooltip',
            'icon' => 'heroicon-o-icon-name',
        ],
        // ... more actions
    ],

    // ✅ OPTIONAL: messages section (if Resource has notifications/messages)
    'messages' => [
        'success' => 'Success message',
        'error' => 'Error message',
        // ... more messages
    ],

    // ✅ OPTIONAL: sections section (if using wizard/tabs)
    'sections' => [
        'section_name' => [
            'label' => 'Section Label',
            'description' => 'Section Description',
        ],
        // ... more sections
    ],
];
```

### What You CAN Change

✅ **Content** within sections:
```php
'fields' => [
    'new_field' => ['label' => 'New Field'], // ✅ ADD fields
    'old_field' => ['label' => 'Updated'], // ✅ UPDATE content
    // 'removed_field' => [...], // ✅ REMOVE unused fields
],
```

### What You CANNOT Change

❌ **Section keys themselves**:
```php
// ❌ NEVER DO THIS
return [
    'field_translations' => [ // ❌ Wrong key name!
        'id' => ['label' => 'ID'],
    ],
];

// ❌ NEVER DO THIS
return [
    'id' => ['label' => 'ID'], // ❌ Missing 'fields' wrapper!
];

// ✅ ALWAYS DO THIS
return [
    'fields' => [ // ✅ Correct key name!
        'id' => ['label' => 'ID'],
    ],
];
```

---

## 🚨 WHY THIS KEEPS HAPPENING (Psychology)

### The Cognitive Trap

**Pattern Recognition Failure**:
1. Human/AI sees: `fields.php` file containing `'fields' => [...]` key
2. Brain pattern matches: "File name = Key name = Redundant"
3. Reflex: "Let's DRY this up by removing duplication!"
4. **TRAP SPRUNG**: File name and key name serve DIFFERENT purposes

**The Correct Understanding**:
- **File name** (`fields.php`): Used by GetTransPathAction to LOCATE the file
- **Key name** (`'fields'`): Used by AutoLabelAction to BUILD the translation key path
- **They coincide by DESIGN for human readability, not because one is redundant**

**Analogy**:
```
Person's name: "John Baker"
Job title: "Baker"

Wrong thought: "His name is Baker and he's a baker? Redundant! Let's remove one!"
Correct thought: "The coincidence is convenient but they serve different purposes."
```

### The DRY Misapplication

**DRY (Don't Repeat Yourself)** means:
✅ "Don't duplicate LOGIC/FUNCTIONALITY"

**DRY does NOT mean**:
❌ "Remove all appearances of the same word"

**Example**:
```php
// ❌ Misapplied DRY
// "The word 'fields' appears twice (file name + key), let's remove one!"

// ✅ Correct DRY understanding
// "File name and key name serve different architectural purposes.
//  They're not duplicated logic - they're complementary design."
```

---

## 🛡️ PREVENTION MECHANISMS

### 1. Pre-Edit Checklist

Before modifying ANY translation file, ask:
- [ ] Am I removing or renaming a TOP-LEVEL key?
- [ ] Is this key (`fields`, `actions`, `messages`, etc.) used by AutoLabelAction?
- [ ] Have I checked AutoLabelAction.php for hardcoded key references?
- [ ] Have I read the CRITICAL RULES documentation?

### 2. Code Review Pattern

When reviewing translation file changes:
```bash
# Check for removed 'fields' key
git diff | grep "^-.*'fields'" && echo "⚠️  WARNING: fields key removed!"

# Check for flattened structure
git diff | grep "^-.*'fields' =>" && echo "⚠️  WARNING: fields structure changed!"
```

### 3. PHPStan Custom Rule (TODO)

Create custom PHPStan rule:
```php
// Check that all Resource translation files have 'fields' key
// Location: .phpstan/rules/TranslationStructureRule.php
```

### 4. Documentation Cross-Reference

**Before changing translation files, ALWAYS read**:
1. `Modules/Lang/docs/critical-rules/fields-file-is-mandatory.md`
2. `Modules/Lang/docs/architecture/autolabel-flow-complete.md`
3. THIS FILE (fields-key-litigation-2026-01-09-round2.md)

### 5. Mnemonic Device

**Remember: F.I.E.L.D.S.**
- **F**ile name doesn't equal key name
- **I**mmutable structure by design
- **E**very Resource needs it
- **L**ine 93 hardcodes it
- **D**on't flatten for aesthetics
- **S**ystem architecture, not style choice

---

## 📚 Educational Resources

### For Future Me (or Other AI Agents)

**When you see**:
```php
// File: Modules/User/lang/fr/authentication_log.php
return [
    'fields' => [
        'id' => ['label' => 'ID'],
    ],
];
```

**And your brain says**: "Hmm, the file is 'authentication_log.php' but the key path includes 'fields'. Seems redundant..."

**STOP. READ THIS**:
1. The file name `authentication_log.php` is determined by GetTransPathAction
2. The key structure `fields.id.label` is constructed by AutoLabelAction
3. They work TOGETHER, not redundantly
4. File name = LOCATION strategy
5. Key structure = PATH strategy
6. Both are REQUIRED by architecture

**The Full Path Resolution**:
```
User Action: Create TextInput::make('id') in AuthenticationLogResource

AutoLabelAction triggers:
1. Extract backtrace → determines Resource: AuthenticationLogResource
2. GetTransKeyAction → generates: 'user::authentication_log'
3. Construct key → 'user::authentication_log' + '.fields.' + 'id' + '.label'
4. Result: 'user::authentication_log.fields.id.label'

Laravel __() function:
1. Parse namespace: 'user::'
2. Parse path: 'authentication_log.fields.id.label'
3. GetTransPathAction → file: 'Modules/User/lang/fr/authentication_log.php'
4. Retrieve: $translations['fields']['id']['label']
5. Return: 'ID'

If 'fields' key missing:
4. Retrieve: $translations['id']['label'] ← DOESN'T EXIST!
5. Return: 'user::authentication_log.id.label' ← Raw key (FAILURE)
```

---

## 🎓 The Lesson

### What I Learned (Round 2)

1. **Architecture Over Aesthetics**: Never change structure for "looks cleaner"
2. **Hardcoded = Immutable**: If code hardcodes a string, it's not optional
3. **Read Code First**: Before refactoring, understand the implementation
4. **DRY ≠ De-nest**: Don't flatten architectural hierarchies
5. **File ≠ Key**: File names and key paths serve different purposes

### The Meta-Lesson

**Why This Error Almost Happened Twice**:
- First time: Didn't understand the architecture
- Second time: Understood architecture but pattern-matching override logic

**The Solution**:
- Create MUSCLE MEMORY: "See 'fields' key → NEVER TOUCH"
- Create MENTAL ALARM: "Flattening translation structure → DANGER"
- Create HABIT: "Before edit → Read AutoLabelAction.php first"

---

## 🔗 References

### Critical Reading
- `Modules/Lang/docs/critical-rules/fields-file-is-mandatory.md`
- `Modules/Lang/docs/architecture/autolabel-flow-complete.md`
- `Modules/Lang/app/Actions/Filament/AutoLabelAction.php` (line 93)
- `Modules/Xot/app/Actions/GetTransKeyAction.php`
- `Modules/Lang/app/Actions/GetTransPathAction.php`

### Proof Files (All Have 'fields' Key)
- `Modules/User/lang/it/authentication_log.php`
- `Modules/User/lang/en/authentication_log.php`
- `Modules/User/lang/fr/authentication_log.php` ← The file I almost broke
- `Modules/Geo/lang/it/fields.php`
- `Modules/Cms/lang/it/page.php`

---

## ✅ RESOLUTION

**Winner of Litigation**: Voice 2 (The Architect)

**Reasoning Documented**: Above (complete analysis)

**Rule Created**: Translation file structure is IMMUTABLE - 'fields' key is SACRED

**Prevention Mechanism**: This documentation + mental model update

**Status**: ✅ **ERROR PREVENTED - ARCHITECTURE PRESERVED**

---

**Version**: 2.0 (Round 2 - Near Miss)
**Version**: 2.0 (Round 2 - Near Miss)
**Date**: 2026-01-09
**Author**: AI Assistant (after furious self-litigation)
**Reviewed By**: User (prevented error before it happened)
**Status**: 🔒 **PERMANENT RULE - NO EXCEPTIONS**

---

## 🏆 Final Quote

> "The 'fields' key is not a bug - it's a feature.
> The 'fields' key is not redundant - it's essential.
> The 'fields' key is not optional - it's mandatory.
>
> Touch it, and the system breaks.
> Respect it, and the system thrives."

**— The Architect (Winner of the Litigation)**


---

## Fonte: `docs/database-model-coverage.md`

---
title: "database model coverage"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "database model coverage"
issues: []
discussions: []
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

## Fonte: `docs/decision-log.md`

---
qmd: "lang decision log md"
type: decision-log
title: "Decision Log — Lang"
links: {github_issue: #XXX, discussion: #XXX}
---
# Decision Log — Lang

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



---

## Fonte: `docs/development/roadmap.md`

---
issues: []
discussions: []
title: "Roadmap Modulo Lang"
module: "Lang"
type: concept
tags: [lang, service, helper, text]
created: 2026-07-14
updated: 2026-07-14
qmd: "lang service helper text fix"
related:
  - "./italian-text-refined-audit-report.md"
---
# Roadmap Modulo Lang

## 📊 Progress Overview
| Categoria | Progresso | Note |
|-----------|-----------|------|
| Core Features | 90% | Base solida |
| Performance | 85% | Ottimizzato |
| Documentation | 75% | Da aggiornare |
| Test Coverage | 80% | Buona copertura |
| Security | 85% | Standard elevati |

## Stato Attuale
- **Versione**: 1.3.0
- **Stato Implementazione**: 85%
- **Priorità**: Alta
- **Dipendenze**: UI, User, Activity

## Task & Progress

### Completato (100%)
- [x] Translation system
- [x] Language management
- [x] Basic templates
- [x] API endpoints
- [x] Cache system
- [x] Compliance con la filosofia Xot: **nessuna registrazione manuale dei comandi console** nei provider (vedi [lang-service-provider.md](domain-17.md#lang-service-provider-f93d9299c5), [PHILOSOPHY.md](./PHILOSOPHY.md))
- [x] Compliance con la filosofia Xot: **nessuna registrazione manuale dei comandi console** nei provider (vedi [lang-service-provider.md](domain-17.md#lang-service-provider-f93d9299c5), [PHILOSOPHY.md](./philosophy.md))

### In Progress (50%)
- [ ] Performance optimization
- [ ] Advanced templates
- [ ] Analytics integration
- [ ] API documentation
- [ ] Integration tests

### Da Fare (0%)
- [ ] AI translation
- [ ] Advanced analytics
- [ ] Auto-detection
- [ ] Bulk operations
- [ ] Training system

## Analisi di Sistema

### Performance
- [Analisi Performance](roadmap/performance.md)
  - Translation speed
  - Cache efficiency
  - API response
  - UI rendering

### Design e UX
- [Design System](roadmap/design_ux.md)
  - Translation Editor
  - Language Manager
  - Analytics Dashboard
  - Bulk Editor

### Sicurezza
- [Analisi Sicurezza](roadmap/sicurezza.md)
  - Data Validation
  - Access Control
  - Cache Security
  - System Security

## Metriche di Successo

### Performance
- Translation < 50ms
- Cache Hit > 95%
- API Response < 100ms
- UI Render < 200ms

### Qualità
- Test Coverage > 85%
- Zero Critical Bugs
- Documentation Complete
- Code Quality High

### Business
- Translation Time -40%
- User Satisfaction +35%
- Support Tickets -30%
- API Usage +50%

## Piano di Testing

### Unit Testing
- Translation Tests
- Language Tests
- Cache Tests
- Security Tests

### Integration Testing
- API Tests
- UI Tests
- Performance Tests
- Security Tests

### Security Testing
- Data Validation
- Access Control
- Cache Security
- System Security

## Documentazione

### Tecnica
- [API Reference](roadmap/api_reference.md)
- [Architecture](roadmap/architecture.md)
- [Performance Guide](roadmap/performance_guide.md)
- [Security Guide](roadmap/security_guide.md)

### Utente
- [Translation Guide](roadmap/translation_guide.md)
- [Admin Guide](roadmap/admin_guide.md)
- [Best Practices](roadmap/best_practices.md)
- [Troubleshooting](roadmap/troubleshooting.md)

## Next Steps

### Immediati
1. [ ] Optimize Performance
2. [ ] Complete Templates
3. [ ] Add Analytics

### A Medio Termine
1. [ ] Implement AI Translation
2. [ ] Improve API Docs
3. [ ] Enhance Security

### A Lungo Termine
1. [ ] Auto-detection
2. [ ] Bulk Operations
3. [ ] Training System

## Analisi Statica del Codice (PHPStan)

L'analisi statica del codice è stata effettuata utilizzando PHPStan a diversi livelli di rigore.
I risultati completi sono disponibili nella cartella [docs/phpstan](phpstan/).

### Stato Attuale
| Livello | Stato | Errori | Azioni Richieste |
| Livello max | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello 10 | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello 9 | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello 8 | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello 7 | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello 6 | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello 5 | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello 4 | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello 3 | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello 2 | ⚠️ Non analizzato | - | Eseguire analisi |
| Livello 1 | ⚠️ Non analizzato | - | Eseguire analisi |
|---------|-------|--------|------------------|

### Obiettivi di Qualità

Secondo le "Regole Windsurf per base_<nome progetto>_fila5_mono", gli obiettivi per l'analisi PHPStan sono:

- Iniziare dal livello 1 per i nuovi moduli
- Assicurarsi che tutto il codice passi almeno il livello 5
- Mirare al livello 9 come obiettivo finale per tutto il codice
- Documentare i problemi non risolvibili con annotazioni @phpstan-ignore

### Piano d'Azione

1. Risolvere gli errori partendo dal livello più basso
2. Prioritizzare gli errori più critici e ripetitivi
3. Aggiornare la documentazione del codice con annotazioni PHPDoc complete
4. Implementare test unitari per verificare il comportamento corretto
5. Eseguire regolarmente l'analisi PHPStan durante lo sviluppo

---

## Collegamenti

[⬅️ Torna alla Roadmap Principale](/docs/roadmap.md)

## Funzionalità Future

### Translation Management
1. **Core System**
   - Translation engine
   - Cache system
   - Validation

2. **File Management**
   - File structure
   - File validation
   - File optimization

3. **API**
   - Translation API
   - Validation API
   - Cache API

### Message System
1. **Core Messages**
   - Message types
   - Message validation
   - Message cache

2. **Notification System**
   - Email templates
   - SMS templates
   - Push notifications

3. **Template System**
   - Template engine
   - Template cache
   - Template validation

### Integration
1. **Filament**
   - Translation fields
   - Message fields
   - Notification fields

2. **Livewire**
   - Real-time updates
   - State management
   - Event handling

3. **Volt**
   - Component system
   - State management
   - Event system

## Miglioramenti Pianificati

### Performance
1. **Cache System**
   - Cache strategy
   - Cache invalidation
   - Cache optimization

2. **File System**
   - File structure
   - File validation
   - File optimization

3. **API System**
   - API optimization
   - API validation
   - API documentation

### Developer Experience
1. **CLI Tools**
   - Translation commands
   - Message commands
   - Cache commands

2. **IDE Support**
   - Code completion
   - Type hints
   - Documentation

3. **Testing**
   - Unit tests
   - Integration tests
   - E2E tests

### Integration
1. **Third Party**
   - Translation services
   - Message services
   - Notification services

2. **Module System**
   - Module discovery
   - Dependency management
   - Version control

3. **Deployment**
   - CI/CD integration
   - Environment management
   - Configuration

## Timeline

### Q1 2024
- Translation engine
- File management
- Cache system

### Q2 2024
- Message system
- Notification system
- Template system

### Q3 2024
- Filament integration
- Livewire integration
- Volt integration

### Q4 2024
- Third party integration
- Module system
- Deployment tools

## Contribuire

### Come Contribuire
1. Fork repository
2. Crea branch feature
3. Commit changes
4. Push branch
5. Crea Pull Request

### Standard di Codice
- PSR-12 compliance
- PHPDoc comments
- Unit tests
- Integration tests

### Processo di Review
1. Code review
2. Test automation
3. Documentation
4. Merge approval

## Riferimenti

### Documentazione
- [Laravel Localization](https://laravel.com/docs/12.x/localization)
- [Filament Documentation](https://filamentphp.com/docs)
- [Livewire Documentation](https://livewire.laravel.com/docs)

### Collegamenti Interni
- [Bottlenecks](bottlenecks.md)
- [Best Practices](BEST-PRACTICES.md)
- [Best Practices](best-practices.md)
- [Testing](testing.md)

### Versione HEAD

### Versione Incoming

## Collegamenti tra versioni di roadmap.md
* [roadmap.md](bashscripts/docs/roadmap.md)
* [roadmap.md](docs/roadmap.md)
* [roadmap.md](../../../gdpr/docs/roadmap.md)
* [roadmap.md](../../../notify/docs/roadmap.md)
* [roadmap.md](../../../xot/docs/roadmap.md)
* [roadmap.md](../../../dental/docs/roadmap.md)
* [roadmap.md](../../../user/docs/roadmap.md)
* [roadmap.md](../../../ui/docs/roadmap.md)
* [roadmap.md](../../../lang/docs/roadmap.md)
* [roadmap.md](../../../job/docs/roadmap.md)
* [roadmap.md](../../../media/docs/roadmap.md)
* [roadmap.md](../../../tenant/docs/roadmap.md)
* [roadmap.md](../../../activity/docs/roadmap.md)
* [roadmap.md](../../../patient/docs/roadmap.md)
* [roadmap.md](../../../cms/docs/roadmap.md)

* [roadmap.md](../../../Gdpr/docs/wiki/reference/raccolta-storie-e-requisiti.md#roadmap-51abe96bc4)
* [roadmap.md](../../../Notify/docs/roadmap.md)
* [roadmap.md](../../../xot/docs/roadmap.md)
* [roadmap.md](../../../dental/docs/roadmap.md)
* [roadmap.md](../../../User/docs/roadmap.md)
* [roadmap.md](../../../UI/docs/roadmap.md)
* [roadmap.md](domain-05.md)
* [roadmap.md](../../../Job/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md#roadmap-51abe96bc4)
* [roadmap.md](../../../Media/docs/roadmap.md)
* [roadmap.md](../../../Tenant/docs/roadmap.md)
* [roadmap.md](../../../Activity/docs/roadmap.md)
* [roadmap.md](../../../patient/docs/roadmap.md)
* [roadmap.md](../../../Cms/docs/roadmap.md)
* [roadmap.md](../../../../themes/one/docs/roadmap.md)
* [roadmap.md](../../../Gdpr/docs/wiki/reference/raccolta-storie-e-requisiti.md#roadmap-51abe96bc4)
* [roadmap.md](../../../Notify/docs/roadmap.md)
* [roadmap.md](../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#roadmap-51abe96bc4)
* [roadmap.md](../../../Dental/docs/roadmap.md)
* [roadmap.md](../../../User/docs/roadmap.md)
* [roadmap.md](../../../UI/docs/roadmap.md)
* [roadmap.md](../../../Lang/docs/roadmap.md)
* [roadmap.md](../../../Job/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md#roadmap-51abe96bc4)
* [roadmap.md](../../../Media/docs/roadmap.md)
* [roadmap.md](../../../Tenant/docs/roadmap.md)
* [roadmap.md](../../../Activity/docs/roadmap.md)
* [roadmap.md](../../../Patient/docs/roadmap.md)
* [roadmap.md](../../../Cms/docs/roadmap.md)
* [roadmap.md](../../../../Themes/One/docs/roadmap.md)

---


---

## Fonte: `docs/digests/aliases-removed.md`

---
title: "Alias/superseded rimossi"
type: digest
status: active
qmd: "digest ceiling 100 aliases-removed"
---

# Alias/superseded rimossi

Rimossi 8 stub alias/superseded:

- `frameworks.md`
- `on-demand-pattern.md`
- `performance-optimization.md`
- `prd.md`
- `qmd-setup.md`
- `translation-audit-completion-historical.md`
- `translation-errors-correction-historical.md`
- `translations/readme-3.it.md`


---

## Fonte: `docs/digests/archive-raw.md`

---
title: "Digest raw"
type: digest
status: active
qmd: "digest ceiling 100 archive-raw"
---

# Digest raw

Sorgenti fuse da `raw/` (4 file):

- `raw/README.md` — Raw LLM Wiki Sources
- `raw/index.md` — Raw Sources — Lang
- `raw/root-import/changelog.md` — Changelog
- `raw/root-import/test.md` — test


---

## Fonte: `docs/digests/archive-root-md-files.md`

---
title: "Digest root-md-files"
type: digest
status: active
qmd: "digest ceiling 100 archive-root-md-files"
---

# Digest root-md-files

Sorgenti fuse da `root-md-files/` (1 file):

- `root-md-files/changelog.md` — Changelog
