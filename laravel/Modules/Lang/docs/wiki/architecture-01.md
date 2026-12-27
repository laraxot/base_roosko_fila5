# architecture-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/architecture/structure.md`

---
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
  - "./italian-text-refined-audit-report.md"
---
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
* [structure.md](../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-c.md#structure-762facfb81)
* [structure.md](../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#structure-762facfb81)
* [structure.md](../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#structure-762facfb81)
* [structure.md](../../../Xot/docs/base/structure.md)
* [structure.md](../../../Xot/docs/wiki/reference/raccolta-strumenti.md#structure-9779617b16)
* [structure.md](../../../User/docs/wiki/reference/raccolta-funzionalita.md#structure-762facfb81)
* [structure.md](../../../UI/docs/wiki/reference/raccolta-funzionalita-parte-c.md#structure-762facfb81)
* [structure.md](../../../Lang/docs/structure.md)
* [structure.md](../../../Job/docs/wiki/reference/raccolta-funzionalita-parte-c.md#structure-762facfb81)
* [structure.md](../../../Media/docs/structure.md)
* [structure.md](../../../Tenant/docs/structure.md)
* [structure.md](../../../Activity/docs/structure.md)
* [structure.md](../../../Cms/docs/structure.md)
* [structure.md](../../../Cms/docs/themes/structure.md)
* [structure.md](../../../Cms/docs/components/structure.md)

## Struttura della Registrazione dei Console Commands

- Tutti i comandi console sono autoregistrati tramite la struttura di XotBaseServiceProvider.
- Non aggiungere mai manualmente $this->commands([...]) nei provider.
- Perché? Vedi [lang-service-provider.md](domain-17.md#lang-service-provider-f93d9299c5) e [PHILOSOPHY.md](./PHILOSOPHY.md)
- Perché? Vedi [lang-service-provider.md](domain-17.md#lang-service-provider-f93d9299c5) e [PHILOSOPHY.md](./philosophy.md)


---

## Fonte: `docs/architecture-rules.md`

---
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
---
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
- [Composer merge plugin](domain-24.md#composer-merge-plugin-47f88d56b1)
- [Composer merge plugin](domain-24.md#composer-merge-plugin-47f88d56b1)
- [Composer merge plugin](domain-24.md#composer-merge-plugin-47f88d56b1)
- [Composer merge plugin](domain-24.md#composer-merge-plugin-47f88d56b1)
- [Composer merge plugin](domain-24.md#composer-merge-plugin-47f88d56b1)


---

## Fonte: `docs/architecture.md`

---
qmd: "ARCHITECTURE"
issues: []
discussions: []
title: "Lang Module Architecture"
type: architecture
tags: [module, architecture, lang]
created: 2026-08-04
updated: 2026-12-24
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

## Regole architetturali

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

### Collegamenti correlati
- [Composer merge plugin](domain-24.md#composer-merge-plugin-47f88d56b1)


---

## Fonte: `docs/best-practices/documentation-link-conventions.md`

---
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
  - "./italian-text-refined-audit-report.md"
---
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
[Documentazione Principale](../../../../docs/README.md)
```

### Da Modules/Lang/docs/ a un altro file nella stessa cartella
```markdown
[Best Practices](TRANSLATION_KEYS_BEST_PRACTICES.md)
[Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
```

## Vantaggi dei Percorsi Relativi

1. **Portabilità**: La documentazione funziona in qualsiasi ambiente
2. **Manutenibilità**: Se la struttura cambia, sono necessarie meno modifiche
3. **Collaborazione**: Facilita il lavoro di più sviluppatori
4. **Coerenza**: Rispetta gli standard del progetto <nome progetto>


---

## Fonte: `docs/core/architecture.md`

---
issues: []
discussions: []
title: "Architettura Modulo Lang"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Architettura Modulo Lang

## 🏗️ Panoramica Architetturale

Il modulo Lang è il **modulo specializzato** per la gestione delle lingue, traduzioni e internazionalizzazione del sistema Laraxot.

## 🎯 Principi Fondamentali

### **DRY (Don't Repeat Yourself)**
- **Traduzioni Centralizzate:** Evitare duplicazione di testi
- **Sistema Lingue Unificato:** Gestione uniforme delle traduzioni
- **Template Standardizzati:** Strutture uniformi per tutte le lingue

### **KISS (Keep It Simple, Stupid)**
- **API Semplici:** Metodi facili da usare per le traduzioni
- **Struttura Chiara:** Organizzazione logica dei file di lingua
- **Gestione Lineare:** Processo semplice per aggiungere nuove lingue

## 🏛️ Struttura delle Classi Base

### **BaseModel (Modulo Lang)**
```php
<?php

declare(strict_types=1);

namespace Modules\Lang\Models;

use Modules\Xot\Models\XotBaseModel;

abstract class BaseModel extends XotBaseModel
{
    // Funzionalità specifiche per tutti i modelli del modulo Lang
}
```

### **Language Model**
```php
<?php

declare(strict_types=1);

namespace Modules\Lang\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Language model.
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string $native_name
 * @property bool $is_active
 * @property bool $is_default
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, Translation> $translations
 */
class Language extends BaseModel
{
    /** @var list<string> */
    protected $fillable = [
        'code',
        'name',
        'native_name',
        'is_active',
        'is_default',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_default' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Get language translations.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Translation>
     */
    public function translations(): HasMany
    {
        return $this->hasMany(Translation::class);
    }

    /**
     * Check if language is active.
     */
    public function isActive(): bool
    {
        return $this->is_active;
    }

    /**
     * Check if language is default.
     */
    public function isDefault(): bool
    {
        return $this->is_default;
    }
}
```

## 🔄 Flusso di Ereditarietà

```
XotBaseModel → BaseModel (Lang) → Modello concreto
XotBaseResource → Resource (Lang) → Resource concreta
XotBaseRelationManager → RelationManager (Lang) → RelationManager concreto
```

## 📋 Regole di Implementazione

### **1. Estensione Obbligatoria**
- **MAI** estendere direttamente `Illuminate\Database\Eloquent\Model`
- **MAI** estendere direttamente `Filament\Resources\Resource`
- **SEMPRE** estendere le classi base appropriate del modulo

### **2. Naming Conventions**
- **File:** lowercase con hyphens (`language-management.md`)
- **Cartelle:** lowercase con hyphens (`filament-resources/`)
- **Classi:** PascalCase (`LanguageManager`)
- **Metodi:** camelCase (`getActiveLanguages`)

### **3. Struttura Standard**
```
app/
├── models/          # Modelli dati
├── services/        # Servizi business
├── actions/         # Azioni specifiche
├── traits/          # Trait e comportamenti
├── notifications/   # Notifiche
├── mail/            # Mail e comunicazioni
├── datas/           # DTO e oggetti dati
├── enums/           # Enum e costanti
├── view/            # View e componenti
├── http/            # Controller e middleware
├── console/         # Comandi console
└── providers/       # Service provider
```

## 🚫 Anti-pattern da Evitare

### **1. Estensione Diretta**
```php
// MAI fare questo
class Language extends \Illuminate\Database\Eloquent\Model
{
    // ...
}
```

### **2. Duplicazione Traduzioni**
```php
// MAI duplicare traduzioni tra moduli
// Modulo A
'welcome' => 'Benvenuto'

// Modulo B - MAI fare questo
'welcome' => 'Benvenuto' // Duplicazione
```

### **3. Convenzioni Inconsistenti**
```php
// MAI usare convenzioni diverse
class LanguageManager extends BaseModel // ✅ Corretto
class language_manager extends BaseModel // ❌ Sbagliato
```

## ✅ Best Practices

### **1. Utilizzo Classi Base**
```php
<?php

declare(strict_types=1);

namespace Modules\Lang\Models;

use Modules\Lang\Models\BaseModel;

class Translation extends BaseModel
{
    // Implementazione specifica del modulo Lang
}
```

### **2. Gestione Traduzioni Centralizzata**
```php
<?php

declare(strict_types=1);

namespace Modules\Lang\Services;

class TranslationService
{
    /**
     * Get translation for key and language.
     */
    public function getTranslation(string $key, string $languageCode): ?string
    {
        // Logica centralizzata per recuperare traduzioni
    }

    /**
     * Set translation for key and language.
     */
    public function setTranslation(string $key, string $languageCode, string $value): bool
    {
        // Logica centralizzata per impostare traduzioni
    }
}
```

### **3. Sistema Lingue Standardizzato**
```php
<?php

declare(strict_types=1);

namespace Modules\Lang\Services;

class LanguageService
{
    /**
     * Get active languages.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, \Modules\Lang\Models\Language>
     */
    public function getActiveLanguages(): Collection
    {
        return Language::where('is_active', true)->get();
    }

    /**
     * Get default language.
     */
    public function getDefaultLanguage(): ?Language
    {
        return Language::where('is_default', true)->first();
    }
}
```

## 🔧 Configurazione e Setup

### **1. Service Provider Registration**
```php
// Modules/Lang/Providers/LangServiceProvider.php
public function boot(): void
{
    parent::boot();

    // Configurazioni specifiche del modulo Lang
}
```

### **2. Configurazione Modulo**
```php
// Modules/Lang/config/config.php
return [
    'name' => 'Lang Module',
    'version' => '1.0.0',
    'languages' => [
        'default' => 'it',
        'fallback' => 'en',
        'available' => ['it', 'en', 'de', 'fr'],
    ],
];
```

### **3. Traduzioni**
```php
// Modules/Lang/lang/it/lang.php
return [
    'languages' => [
        'it' => 'Italiano',
        'en' => 'Inglese',
        'de' => 'Tedesco',
        'fr' => 'Francese',
    ],
    'status' => [
        'active' => 'Attivo',
        'inactive' => 'Inattivo',
        'default' => 'Predefinito',
    ],
];
```

## 📊 Metriche di Qualità

### **PHPStan Compliance**
- **Livello Minimo:** 9
- **Livello Target:** 10
- **Tipizzazione:** 100% esplicita
- **PHPDoc:** Completo per tutte le classi

### **Code Coverage**
- **Test Unitari:** 100% dei modelli
- **Test di Integrazione:** 100% delle funzionalità
- **Test di Regressione:** Dopo ogni modifica

## 🔗 Collegamenti

- [Best Practices Sistema](../../../../docs/core/best-practices.md)
- [Convenzioni Sistema](../../../../docs/core/conventions.md)
- [Template Modulo](../../../../docs/templates/module-template.md)
- [PHPStan Guide](../development/phpstan-guide.md)

---

**Ultimo aggiornamento:** Gennaio 2025
**Versione:** 2.0 - Consolidata DRY + KISS


---

## Fonte: `docs/docs-naming-convention-fix-duplicate.md`

---
title: "docs naming convention fix duplicate"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "docs naming convention fix duplicate"
issues: []
discussions: []
---
title: "Correzione Convenzione Naming Cartelle Docs - Gennaio 2025"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
---
# Correzione Convenzione Naming Cartelle Docs - Gennaio 2025

## Data Aggiornamento
2025-01-27

## Problema Identificato
Le cartelle `docs` contenevano file e sottocartelle con caratteri maiuscoli, violando la convenzione di utilizzare solo caratteri minuscoli (eccetto `README.md`).

## Convenzione Applicata
- ✅ Tutti i file devono utilizzare solo caratteri minuscoli
- ✅ Eccetto `README.md` che può contenere caratteri maiuscoli
- ✅ Tutte le sottocartelle devono utilizzare solo caratteri minuscoli
- ✅ Separatori: trattini (`-`) o underscore (`_`)

## File Corretti

### Modulo Xot
- ✅ `naming-conventions.md` → `naming-conventions-uppercase.md`
- ✅ `php-strict-types.md` → `php-strict-types.md`
- ✅ `testing_best_practices.md` → `testing-best-practices-uppercase.md`
- ✅ `filament-best-practices.md` → `filament-best-practices-uppercase.md`
- ✅ `filament/infinite-loop-getStepByName-fix.md` → `filament/infinite-loop-getstepbyname-fix.md`

### Modulo Geo
- ✅ `mcp_server_recommended.md` → `mcp-server-recommended-uppercase.md`
- ✅ `phpstan_fixes.md` → `phpstan-fixes-uppercase.md`

### Modulo UI
- ✅ `INLINE_DATE_PICKER.md` → `inline-date-picker.md`

### Modulo User
- ✅ `phpstan/analisi_phpstan.md` → `phpstan/analisi-phpstan.md`

### Modulo <nome progetto>
- ✅ `factories/Factory-Ecosystem-Implementation.md` → `factories/factory-ecosystem-implementation.md`
- ✅ `factories/UserFactory-improvements-analysis.md` → `factories/userfactory-improvements-analysis.md`
- ✅ `factories/UserFactory-advanced-improvements-analysis.md` → `factories/userfactory-advanced-improvements-analysis.md`
- ✅ `factories/UserFactory-implementation-guide.md` → `factories/userfactory-implementation-guide.md`
- ✅ `factories/UserFactory-implementation-final.md` → `factories/userfactory-implementation-final.md`

## Sottocartelle Corrette

### Modulo User
- ✅ `models/Models` → `models/models-uppercase`

## Verifica Finale
Tutti i file e le sottocartelle nelle cartelle `docs` ora rispettano la convenzione di naming:
- ✅ Nessun file con caratteri maiuscoli (eccetto README.md)
- ✅ Nessuna sottocartella con caratteri maiuscoli
- ✅ Struttura coerente e standardizzata
- ✅ Verifica completa di tutti i moduli confermata

### Verifica Completa Eseguita
- ✅ Controllo di tutti i file nelle cartelle docs
- ✅ Controllo di tutte le sottocartelle nelle cartelle docs
- ✅ Controllo di file con estensioni diverse da .md
- ✅ Controllo di file nascosti e con caratteri speciali
- ✅ Nessuna violazione della convenzione trovata

## Impatto
1. **Consistenza**: Tutti i file seguono la stessa convenzione di naming
2. **Manutenibilità**: Struttura più prevedibile e facile da navigare
3. **Standardizzazione**: Conformità alle best practice di Laravel
4. **Compatibilità**: Migliore compatibilità con sistemi case-sensitive

## Note Importanti
- I file rinominati mantengono il contenuto originale
- I collegamenti interni alla documentazione potrebbero dover essere aggiornati
- Si consiglia di aggiornare eventuali riferimenti nei file di documentazione

## Prossimi Passi
1. **Aggiornamento Collegamenti**: Verificare e aggiornare i collegamenti interni
2. **Documentazione**: Aggiornare i file che referenziano i file rinominati
3. **Review**: Code review per confermare le modifiche
4. **Test**: Verificare che tutti i collegamenti funzionino correttamente

## Stato Finale
✅ **COMPLETATO** - Tutte le cartelle docs ora rispettano la convenzione di naming
✅ **VERIFICATO** - Nessuna violazione trovata in nessun modulo
✅ **DOCUMENTATO** - Tutte le modifiche sono state documentate


---

## Fonte: `docs/docs-naming-convention-fix.md`

---
issues: []
discussions: []
title: "Correzione Convenzione Naming Cartelle Docs - Gennaio 2025"
module: "Lang"
type: concept
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Correzione Convenzione Naming Cartelle Docs - Gennaio 2025

## Data Aggiornamento
2025-01-27
[DATE]

## Problema Identificato
Le cartelle `docs` contenevano file e sottocartelle con caratteri maiuscoli, violando la convenzione di utilizzare solo caratteri minuscoli (eccetto `README.md`).

## Convenzione Applicata
- ✅ Tutti i file devono utilizzare solo caratteri minuscoli
- ✅ Eccetto `README.md` che può contenere caratteri maiuscoli
- ✅ Tutte le sottocartelle devono utilizzare solo caratteri minuscoli
- ✅ Separatori: trattini (`-`) o underscore (`_`)

## File Corretti

### Modulo Xot
- ✅ `naming-conventions.md` → `naming-conventions-uppercase.md`
- ✅ `php-strict-types.md` → `php-strict-types.md`
- ✅ `testing_best_practices.md` → `testing-best-practices-uppercase.md`
- ✅ `filament-best-practices.md` → `filament-best-practices-uppercase.md`
- ✅ `filament/infinite-loop-getStepByName-fix.md` → `filament/infinite-loop-getstepbyname-fix.md`

### Modulo Geo
- ✅ `mcp_server_recommended.md` → `mcp-server-recommended-uppercase.md`
- ✅ `phpstan_fixes.md` → `phpstan-fixes-uppercase.md`

### Modulo UI
- ✅ `INLINE_DATE_PICKER.md` → `inline-date-picker.md`

### Modulo User
- ✅ `phpstan/analisi_phpstan.md` → `phpstan/analisi-phpstan.md`

### Modulo {nome-progetto}
- ✅ `factories/Factory-Ecosystem-Implementation.md` → `factories/factory-ecosystem-implementation.md`
- ✅ `factories/UserFactory-improvements-analysis.md` → `factories/userfactory-improvements-analysis.md`
- ✅ `factories/UserFactory-advanced-improvements-analysis.md` → `factories/userfactory-advanced-improvements-analysis.md`
- ✅ `factories/UserFactory-implementation-guide.md` → `factories/userfactory-implementation-guide.md`
- ✅ `factories/UserFactory-implementation-final.md` → `factories/userfactory-implementation-final.md`

## Sottocartelle Corrette

### Modulo User
- ✅ `models/Models` → `models/models-uppercase`

## Verifica Finale
Tutti i file e le sottocartelle nelle cartelle `docs` ora rispettano la convenzione di naming:
- ✅ Nessun file con caratteri maiuscoli (eccetto README.md)
- ✅ Nessuna sottocartella con caratteri maiuscoli
- ✅ Struttura coerente e standardizzata
- ✅ Verifica completa di tutti i moduli confermata

### Verifica Completa Eseguita
- ✅ Controllo di tutti i file nelle cartelle docs
- ✅ Controllo di tutte le sottocartelle nelle cartelle docs
- ✅ Controllo di file con estensioni diverse da .md
- ✅ Controllo di file nascosti e con caratteri speciali
- ✅ Nessuna violazione della convenzione trovata

## Impatto
1. **Consistenza**: Tutti i file seguono la stessa convenzione di naming
2. **Manutenibilità**: Struttura più prevedibile e facile da navigare
3. **Standardizzazione**: Conformità alle best practice di Laravel
4. **Compatibilità**: Migliore compatibilità con sistemi case-sensitive

## Note Importanti
- I file rinominati mantengono il contenuto originale
- I collegamenti interni alla documentazione potrebbero dover essere aggiornati
- Si consiglia di aggiornare eventuali riferimenti nei file di documentazione

## Prossimi Passi
1. **Aggiornamento Collegamenti**: Verificare e aggiornare i collegamenti interni
2. **Documentazione**: Aggiornare i file che referenziano i file rinominati
3. **Review**: Code review per confermare le modifiche
4. **Test**: Verificare che tutti i collegamenti funzionino correttamente

## Stato Finale
✅ **COMPLETATO** - Tutte le cartelle docs ora rispettano la convenzione di naming
✅ **VERIFICATO** - Nessuna violazione trovata in nessun modulo
# Correzione Convenzione Naming Cartelle Docs - Gennaio 2025

## Data Aggiornamento
2025-01-27
[DATE]

## Problema Identificato
Le cartelle `docs` contenevano file e sottocartelle con caratteri maiuscoli, violando la convenzione di utilizzare solo caratteri minuscoli (eccetto `README.md`).

## Convenzione Applicata
- ✅ Tutti i file devono utilizzare solo caratteri minuscoli
- ✅ Eccetto `README.md` che può contenere caratteri maiuscoli
- ✅ Tutte le sottocartelle devono utilizzare solo caratteri minuscoli
- ✅ Separatori: trattini (`-`) o underscore (`_`)

## File Corretti

### Modulo Xot
- ✅ `naming-conventions.md` → `naming-conventions-uppercase.md`
- ✅ `php-strict-types.md` → `php-strict-types.md`
- ✅ `testing_best_practices.md` → `testing-best-practices-uppercase.md`
- ✅ `filament-best-practices.md` → `filament-best-practices-uppercase.md`
- ✅ `filament/infinite-loop-getStepByName-fix.md` → `filament/infinite-loop-getstepbyname-fix.md`

### Modulo Geo
- ✅ `mcp_server_recommended.md` → `mcp_server_recommended.md`
- ✅ `phpstan_fixes.md` → `phpstan-fixes-uppercase.md`

### Modulo UI
- ✅ `INLINE_DATE_PICKER.md` → `inline-date-picker.md`

### Modulo User
- ✅ `phpstan/analisi_phpstan.md` → `phpstan/analisi-phpstan.md`

### Modulo <nome progetto>
- ✅ `factories/Factory-Ecosystem-Implementation.md` → `factories/factory-ecosystem-implementation.md`
- ✅ `factories/UserFactory-improvements-analysis.md` → `factories/userfactory-improvements-analysis.md`
- ✅ `factories/UserFactory-advanced-improvements-analysis.md` → `factories/userfactory-advanced-improvements-analysis.md`
- ✅ `factories/UserFactory-implementation-guide.md` → `factories/userfactory-implementation-guide.md`
- ✅ `factories/UserFactory-implementation-final.md` → `factories/userfactory-implementation-final.md`

## Sottocartelle Corrette

### Modulo User
- ✅ `models/Models` → `models/models-uppercase`

## Verifica Finale
Tutti i file e le sottocartelle nelle cartelle `docs` ora rispettano la convenzione di naming:
- ✅ Nessun file con caratteri maiuscoli (eccetto README.md)
- ✅ Nessuna sottocartella con caratteri maiuscoli
- ✅ Struttura coerente e standardizzata
- ✅ Verifica completa di tutti i moduli confermata

### Verifica Completa Eseguita
- ✅ Controllo di tutti i file nelle cartelle docs
- ✅ Controllo di tutte le sottocartelle nelle cartelle docs
- ✅ Controllo di file con estensioni diverse da .md
- ✅ Controllo di file nascosti e con caratteri speciali
- ✅ Nessuna violazione della convenzione trovata

## Impatto
1. **Consistenza**: Tutti i file seguono la stessa convenzione di naming
2. **Manutenibilità**: Struttura più prevedibile e facile da navigare
3. **Standardizzazione**: Conformità alle best practice di Laravel
4. **Compatibilità**: Migliore compatibilità con sistemi case-sensitive

## Note Importanti
- I file rinominati mantengono il contenuto originale
- I collegamenti interni alla documentazione potrebbero dover essere aggiornati
- Si consiglia di aggiornare eventuali riferimenti nei file di documentazione

## Prossimi Passi
1. **Aggiornamento Collegamenti**: Verificare e aggiornare i collegamenti interni
2. **Documentazione**: Aggiornare i file che referenziano i file rinominati
3. **Review**: Code review per confermare le modifiche
4. **Test**: Verificare che tutti i collegamenti funzionino correttamente

## Stato Finale
✅ **COMPLETATO** - Tutte le cartelle docs ora rispettano la convenzione di naming
✅ **VERIFICATO** - Nessuna violazione trovata in nessun modulo


---

## Fonte: `docs/docs_naming_convention_fix.md`

---
issues: []
discussions: []
title: "Correzione Convenzione Naming Cartelle Docs - Gennaio 2025"
module: "Lang"
type: concept
tags: [links]
created: 2026-07-14
updated: 2026-07-14
qmd: "links"
related:
  - "./italian-text-refined-audit-report.md"
---
# Correzione Convenzione Naming Cartelle Docs - Gennaio 2025

## Data Aggiornamento
2025-01-27

## Problema Identificato
Le cartelle `docs` contenevano file e sottocartelle con caratteri maiuscoli, violando la convenzione di utilizzare solo caratteri minuscoli (eccetto `README.md`).

## Convenzione Applicata
- ✅ Tutti i file devono utilizzare solo caratteri minuscoli
- ✅ Eccetto `README.md` che può contenere caratteri maiuscoli
- ✅ Tutte le sottocartelle devono utilizzare solo caratteri minuscoli
- ✅ Separatori: trattini (`-`) o underscore (`_`)

## File Corretti

### Modulo Xot
- ✅ `naming-conventions.md` → `naming-conventions-uppercase.md`
- ✅ `php-strict-types.md` → `php-strict-types.md`
- ✅ `testing_best_practices.md` → `testing-best-practices-uppercase.md`
- ✅ `filament-best-practices.md` → `filament-best-practices-uppercase.md`
- ✅ `filament/infinite-loop-getStepByName-fix.md` → `filament/infinite-loop-getstepbyname-fix.md`

### Modulo Geo
- ✅ `mcp_server_recommended.md` → `mcp_server_recommended.md`
- ✅ `phpstan_fixes.md` → `phpstan-fixes-uppercase.md`

### Modulo UI
- ✅ `INLINE_DATE_PICKER.md` → `inline-date-picker.md`

### Modulo User
- ✅ `phpstan/analisi_phpstan.md` → `phpstan/analisi-phpstan.md`

### Modulo SaluteOra
- ✅ `factories/Factory-Ecosystem-Implementation.md` → `factories/factory-ecosystem-implementation.md`
- ✅ `factories/UserFactory-improvements-analysis.md` → `factories/userfactory-improvements-analysis.md`
- ✅ `factories/UserFactory-advanced-improvements-analysis.md` → `factories/userfactory-advanced-improvements-analysis.md`
- ✅ `factories/UserFactory-implementation-guide.md` → `factories/userfactory-implementation-guide.md`
- ✅ `factories/UserFactory-implementation-final.md` → `factories/userfactory-implementation-final.md`

## Sottocartelle Corrette

### Modulo User
- ✅ `models/Models` → `models/models-uppercase`

## Verifica Finale
Tutti i file e le sottocartelle nelle cartelle `docs` ora rispettano la convenzione di naming:
- ✅ Nessun file con caratteri maiuscoli (eccetto README.md)
- ✅ Nessuna sottocartella con caratteri maiuscoli
- ✅ Struttura coerente e standardizzata
- ✅ Verifica completa di tutti i moduli confermata

### Verifica Completa Eseguita
- ✅ Controllo di tutti i file nelle cartelle docs
- ✅ Controllo di tutte le sottocartelle nelle cartelle docs
- ✅ Controllo di file con estensioni diverse da .md
- ✅ Controllo di file nascosti e con caratteri speciali
- ✅ Nessuna violazione della convenzione trovata

## Impatto
1. **Consistenza**: Tutti i file seguono la stessa convenzione di naming
2. **Manutenibilità**: Struttura più prevedibile e facile da navigare
3. **Standardizzazione**: Conformità alle best practice di Laravel
4. **Compatibilità**: Migliore compatibilità con sistemi case-sensitive

## Note Importanti
- I file rinominati mantengono il contenuto originale
- I collegamenti interni alla documentazione potrebbero dover essere aggiornati
- Si consiglia di aggiornare eventuali riferimenti nei file di documentazione

## Prossimi Passi
1. **Aggiornamento Collegamenti**: Verificare e aggiornare i collegamenti interni
2. **Documentazione**: Aggiornare i file che referenziano i file rinominati
3. **Review**: Code review per confermare le modifiche
4. **Test**: Verificare che tutti i collegamenti funzionino correttamente

## Stato Finale
✅ **COMPLETATO** - Tutte le cartelle docs ora rispettano la convenzione di naming
✅ **VERIFICATO** - Nessuna violazione trovata in nessun modulo


---

## Fonte: `docs/documentation-link-conventions.md`

---
issues: []
discussions: []
title: "Convenzioni per i Link nella Documentazione"
module: "Lang"
type: concept
tags: [filament4, migration]
created: 2026-07-14
updated: 2026-07-14
qmd: "filament4 migration"
related:
  - "./italian-text-refined-audit-report.md"
---
# Convenzioni per i Link nella Documentazione

## Collegamenti correlati
- [Composer merge plugin](domain-24.md#composer-merge-plugin-47f88d56b1)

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

### 2. Navigazione Tra Cartelle

Per navigare nella struttura delle cartelle, utilizzare:
- `../` per salire di un livello
- `../../` per salire di due livelli
- E così via...

Esempi:
- Per collegare a un file nello stesso modulo: `[File](./altro_file.md)` o `[File](altro_file.md)`
- Per collegare a un file in un altro modulo: `[File](../../AltroModulo/project_docs/file.md)`
- Per collegare a un file in un altro modulo: `[File](../../AltroModulo/project_docs/file.md)`
- Per collegare a un file in un altro modulo: `[File](../../AltroModulo/project_docs/file.md)`

### 3. Struttura della Documentazione

Quando si creano collegamenti, considerare la struttura standard dei moduli :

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
<!-- Da Modules/ModuloA/project_docs/file.md a Modules/ModuloB/project_docs/file.md -->
[Link a ModuloB](../../ModuloB/project_docs/file.md)

<!-- Da Modules/ModuloA/project_docs/file.md a docs/file.md nella root -->
[Link a docs root](../../../project_docs/file.md)
[Link a ModuloB](../../ModuloB/project_docs/file.md)

<!-- Da Modules/ModuloA/project_docs/file.md a docs/file.md nella root -->
[Link a docs root](../../../../docs/project/file.md)
```

### 5. Verificare Sempre i Link

Prima di fare commit dei documenti:
1. Verificare che tutti i link siano relativi
2. Testare i link per assicurarsi che puntino al file corretto
3. Evitare link circolari o riferimenti a file inesistenti

## Esempi Pratici

### Da Modules/Lang/project_docs/ a Modules/Notify/project_docs/
```markdown
[Convenzioni Notify](../../Notify/project_docs/TRANSLATION_CONVENTIONS.md)
[Convenzioni Notify](../../Notify/project_docs/TRANSLATION_CONVENTIONS.md)
[Convenzioni Notify](../../Notify/project_docs/TRANSLATION_CONVENTIONS.md)
```

### Da Modules/Lang/project_docs/ a docs/ nella root
```markdown
[Documentazione Principale](../../../project_docs/README.md)
[Documentazione Principale](../../../../docs/project/README.md)
[Documentazione Principale](../../../../docs/project/README.md)
```

### Da Modules/Lang/project_docs/ a un altro file nella stessa cartella
```markdown
[Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
[Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
[Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
```

## Vantaggi dei Percorsi Relativi

1. **Portabilità**: La documentazione funziona in qualsiasi ambiente
2. **Manutenibilità**: Se la struttura cambia, sono necessarie meno modifiche
3. **Collaborazione**: Facilita il lavoro di più sviluppatori
4. **Coerenza**: Rispetta gli standard del progetto
# Convenzioni per i Link nella Documentazione

## Regole Fondamentali per i Link Markdown

### 1. Utilizzare Sempre Percorsi Relativi

I collegamenti nei file di documentazione devono **sempre** utilizzare percorsi relativi, mai percorsi assoluti.

✅ **CORRETTO**:
```markdown
[Regole Generali](../../Xot/docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](../../Xot/docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](../../Xot/docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
```

❌ **ERRATO**:
```markdown
[Regole Generali](Modules/Xot/docs/translations.md)
[Best Practices](Modules/Lang/docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](Modules/Xot/docs/translations.md)
[Best Practices](Modules/Lang/docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](Modules/Xot/docs/translations.md)
[Best Practices](Modules/Lang/docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
```

### 2. Navigazione Tra Cartelle

Per navigare nella struttura delle cartelle, utilizzare:
- `../` per salire di un livello
- `../../` per salire di due livelli
- E così via...

Esempi:
- Per collegare a un file nello stesso modulo: `[File](./altro_file.md)` o `[File](altro_file.md)`
- Per collegare a un file in un altro modulo: `[File](../../AltroModulo/docs/file.md)`
- Per collegare a un file in un altro modulo: `[File](../../AltroModulo/docs/file.md)`
- Per collegare a un file in un altro modulo: `[File](../../AltroModulo/docs/file.md)`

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
[Link a ModuloB](../../ModuloB/docs/file.md)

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
[Convenzioni Notify](translation_conventions.md)
[Convenzioni Notify](translation_conventions.md)
[Convenzioni Notify](translation_conventions.md)
```

### Da Modules/Lang/docs/ a docs/ nella root
```markdown
[Documentazione Principale](../../../docs/README.md)
[Documentazione Principale](../../../../docs/README.md)
[Documentazione Principale](../../../../docs/README.md)
```

### Da Modules/Lang/docs/ a un altro file nella stessa cartella
```markdown
[Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
[Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
[Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
```

## Vantaggi dei Percorsi Relativi

1. **Portabilità**: La documentazione funziona in qualsiasi ambiente
2. **Manutenibilità**: Se la struttura cambia, sono necessarie meno modifiche
3. **Collaborazione**: Facilita il lavoro di più sviluppatori
4. **Coerenza**: Rispetta gli standard del progetto <nome progetto>
4. **Coerenza**: Rispetta gli standard del progetto <nome progetto>
4. **Coerenza**: Rispetta gli standard del progetto <nome progetto>
4. **Coerenza**: Rispetta gli standard del progetto <nome progetto>
4. **Coerenza**: Rispetta gli standard del progetto <nome progetto>


---

## Fonte: `docs/enum-translation-pattern-implementation-.md`

---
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
---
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
- **`docs/indice-documentazione.md`** - Aggiornato con nuovo collegamento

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

- [Enum Translation Pattern](domain-08.md#enum-translation-pattern-8ff930a277)
- [TableLayoutEnum Guide](../laravel/Modules/UI/docs/table-layout-enum-complete-guide.md)
- [Translation Management](domain-21.md#translation-management-e8c2607011)

## Ultimo Aggiornamento
2025-01-27 - Implementazione completa regola critica enum translation pattern


---

## Fonte: `docs/enum-translation-pattern-implementation.md`

---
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
---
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
- **`docs/indice-documentazione.md`** - Aggiornato con nuovo collegamento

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

- [Enum Translation Pattern](domain-08.md#enum-translation-pattern-8ff930a277)
- [TableLayoutEnum Guide](../laravel/modules/ui/docs/table-layout-enum-complete-guide.md)
- [Translation Management](domain-21.md#translation-management-e8c2607011)

## Ultimo Aggiornamento
[DATE] - Implementazione completa regola critica enum translation pattern
- [TableLayoutEnum Guide](../laravel/Modules/UI/docs/table-layout-enum-complete-guide.md)
- [Translation Management](domain-21.md#translation-management-e8c2607011)

## Ultimo Aggiornamento
2025-01-27 - Implementazione completa regola critica enum translation pattern


---

## Fonte: `docs/file-naming-rules.md`

---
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
---
# Regole di Naming per File

## 🎯 Regola Fondamentale: NO Duplicati Case-Insensitive

### Problema

Su filesystem case-insensitive (Windows, macOS default), file con nomi che differiscono solo per maiuscole/minuscole causano conflitti:

```
❌ ERRATO - Duplicati case-insensitive:
- README.md e README.md
- Activity.php e activity.php
- listrecords.md e listrecords.md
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
- roadmap.md (maiuscolo - convenzione universale)
- CHANGELOG.md (maiuscolo - convenzione universale)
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

1. **README.md vs README.md** → Elimina `README.md`
2. **Activity.php vs activity.php** → Elimina `activity.php`
3. **listrecords.md vs listrecords.md** → Elimina `listrecords.md`
4. **roadmap.md vs roadmap.md** → Elimina `roadmap.md` (tranne se contiene info diverse)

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


---

## Fonte: `docs/ide-helper-sushi-pattern.md`

---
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
---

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
5. Loader chiama `merge_translation_files()` — funzione **non presente** in `Helper.php` runtime (solo stub PHPStan in Xot)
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

- **Sushi è lazy loading in-memory** — dati reali solo a runtime utente/admin
- **IDE Helper è analisi statica** — schema sì, `require` lang no
- **Lo schema `$form` basta** — colonne note senza righe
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

- [ide-helper-philosophy](../../Xot/docs/ide-helper-philosophy.md) — Filosofia generale
- [merge-translation-files-helper](../../Xot/docs/merge-translation-files-helper.md) — Helper loader modulare
- [ide-helper-models-wave](../../Xot/docs/ide-helper-models-wave.md) — Registro wave


---

## Fonte: `docs/migration-patterns.md`

---
issues: []
discussions: []
title: "Migration Patterns for Lang Module"
module: "Lang"
type: pattern
tags: [REDUNDANCY, ANALYSIS]
created: 2026-07-14
updated: 2026-07-14
qmd: "redundancy analysis"
related:
  - "./italian-text-refined-audit-report.md"
---
# Migration Patterns for Lang Module

## Overview

This document outlines the correct migration patterns to follow when creating database migrations for the Lang module and all other modules in the modulo operativo project.

## Critical Rule: Use XotBaseMigration

**ALL module migrations MUST extend `XotBaseMigration` instead of the standard Laravel `Migration` class.**

### Correct Pattern

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Lang\Models\Translation;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration {
    protected ?string $model_class = Translation::class;

    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(
            function (Blueprint $table): void {
                $table->id();
                $table->string('group')->index()->comment('Translation group');
                $table->string('key')->comment('Translation key');
                $table->json('text')->comment('Translation text in JSON format');
                $table->string('locale')->index()->comment('Language locale');
                $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
            }
        );

        // -- UPDATE --
        $this->tableUpdate(
            function (Blueprint $table): void {
                $this->updateTimestamps($table, true);
            }
        );
    }
};
```

### Key Components

1. **Extend XotBaseMigration**: Always use `XotBaseMigration` instead of Laravel's `Migration`
2. **Model Class Reference**: Set `$model_class` property to reference the corresponding model
3. **tableCreate Method**: Use `$this->tableCreate()` for creating table structure
4. **tableUpdate Method**: Use `$this->tableUpdate()` for adding timestamps and other updates
5. **updateTimestamps**: Use `$this->updateTimestamps($table, true)` to add standard timestamp fields

### Benefits of XotBaseMigration

- **Consistent Structure**: Ensures all migrations follow the same pattern
- **Automatic Timestamps**: Handles created_at, updated_at, created_by, updated_by fields
- **Soft Deletes Support**: Automatically adds deleted_at and deleted_by when needed
- **Connection Management**: Proper database connection handling
- **Model Integration**: Seamless integration with Eloquent models

### Incorrect Pattern (DO NOT USE)

```php
// ❌ WRONG - Do not use standard Laravel Migration
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::create('table_name', function (Blueprint $table): void {
            // Direct schema creation
        });
    }
}
```

## Migration Naming Convention

- Follow Laravel's standard naming: `YYYY_MM_DD_HHMMSS_create_table_name_table.php`
- Use descriptive table names that match the model
- Ensure chronological ordering with proper timestamps

## Documentation Updates

This migration pattern has been applied to:
- ✅ `2025_03_20_000001_create_language_lines_table.php` - Corrected to use XotBaseMigration

## Related Documentation

- See other module migrations for additional examples
- Refer to XotBaseMigration class for available methods
- Check module-specific model classes for proper references
# Migration Patterns for Lang Module

## Overview

This document outlines the correct migration patterns to follow when creating database migrations for the Lang module and all other modules in the modulo operativo project.

## Critical Rule: Use XotBaseMigration

**ALL module migrations MUST extend `XotBaseMigration` instead of the standard Laravel `Migration` class.**

### Correct Pattern

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Lang\Models\Translation;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration {
    protected ?string $model_class = Translation::class;

    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(
            function (Blueprint $table): void {
                $table->id();
                $table->string('group')->index()->comment('Translation group');
                $table->string('key')->comment('Translation key');
                $table->json('text')->comment('Translation text in JSON format');
                $table->string('locale')->index()->comment('Language locale');
                $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
            }
        );

        // -- UPDATE --
        $this->tableUpdate(
            function (Blueprint $table): void {
                $this->updateTimestamps($table, true);
            }
        );
    }
};
```

### Key Components

1. **Extend XotBaseMigration**: Always use `XotBaseMigration` instead of Laravel's `Migration`
2. **Model Class Reference**: Set `$model_class` property to reference the corresponding model
3. **tableCreate Method**: Use `$this->tableCreate()` for creating table structure
4. **tableUpdate Method**: Use `$this->tableUpdate()` for adding timestamps and other updates
5. **updateTimestamps**: Use `$this->updateTimestamps($table, true)` to add standard timestamp fields

### Benefits of XotBaseMigration

- **Consistent Structure**: Ensures all migrations follow the same pattern
- **Automatic Timestamps**: Handles created_at, updated_at, created_by, updated_by fields
- **Soft Deletes Support**: Automatically adds deleted_at and deleted_by when needed
- **Connection Management**: Proper database connection handling
- **Model Integration**: Seamless integration with Eloquent models

### Incorrect Pattern (DO NOT USE)

```php
// ❌ WRONG - Do not use standard Laravel Migration
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::create('table_name', function (Blueprint $table): void {
            // Direct schema creation
        });
    }
}
```

## Migration Naming Convention

- Follow Laravel's standard naming: `YYYY_MM_DD_HHMMSS_create_table_name_table.php`
- Use descriptive table names that match the model
- Ensure chronological ordering with proper timestamps

## Documentation Updates

This migration pattern has been applied to:
- ✅ `2025_03_20_000001_create_language_lines_table.php` - Corrected to use XotBaseMigration

## Related Documentation

- See other module migrations for additional examples
- Refer to XotBaseMigration class for available methods
- Check module-specific model classes for proper references


---

## Fonte: `docs/migration_patterns.md`

---
issues: []
discussions: []
title: "Migration Patterns for Lang Module"
module: "Lang"
type: pattern
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Migration Patterns for Lang Module

## Overview

This document outlines the correct migration patterns to follow when creating database migrations for the Lang module and all other modules in the TechPlanner project.

## Critical Rule: Use XotBaseMigration

**ALL module migrations MUST extend `XotBaseMigration` instead of the standard Laravel `Migration` class.**

### Correct Pattern

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Lang\Models\Translation;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration {
    protected ?string $model_class = Translation::class;

    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(
            function (Blueprint $table): void {
                $table->id();
                $table->string('group')->index()->comment('Translation group');
                $table->string('key')->comment('Translation key');
                $table->json('text')->comment('Translation text in JSON format');
                $table->string('locale')->index()->comment('Language locale');
                $table->unique(['group', 'key', 'locale'], 'language_lines_unique');
            }
        );

        // -- UPDATE --
        $this->tableUpdate(
            function (Blueprint $table): void {
                $this->updateTimestamps($table, true);
            }
        );
    }
};
```

### Key Components

1. **Extend XotBaseMigration**: Always use `XotBaseMigration` instead of Laravel's `Migration`
2. **Model Class Reference**: Set `$model_class` property to reference the corresponding model
3. **tableCreate Method**: Use `$this->tableCreate()` for creating table structure
4. **tableUpdate Method**: Use `$this->tableUpdate()` for adding timestamps and other updates
5. **updateTimestamps**: Use `$this->updateTimestamps($table, true)` to add standard timestamp fields

### Benefits of XotBaseMigration

- **Consistent Structure**: Ensures all migrations follow the same pattern
- **Automatic Timestamps**: Handles created_at, updated_at, created_by, updated_by fields
- **Soft Deletes Support**: Automatically adds deleted_at and deleted_by when needed
- **Connection Management**: Proper database connection handling
- **Model Integration**: Seamless integration with Eloquent models

### Incorrect Pattern (DO NOT USE)

```php
// ❌ WRONG - Do not use standard Laravel Migration
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::create('table_name', function (Blueprint $table): void {
            // Direct schema creation
        });
    }
}
```

## Migration Naming Convention

- Follow Laravel's standard naming: `YYYY_MM_DD_HHMMSS_create_table_name_table.php`
- Use descriptive table names that match the model
- Ensure chronological ordering with proper timestamps

## Documentation Updates

This migration pattern has been applied to:
- ✅ `2025_03_20_000001_create_language_lines_table.php` - Corrected to use XotBaseMigration

## Related Documentation

- See other module migrations for additional examples
- Refer to XotBaseMigration class for available methods
- Check module-specific model classes for proper references


---

## Fonte: `docs/on-demand-pattern.md`

---
qmd: "ON DEMAND PATTERN"
issues: []
discussions: []
title: "On-Demand Pattern — Module Lang"
type: documentation
created: 2026-05-11
updated: 2026-12-24
tags: [on-demand, pattern, wiki, qmd]
related:
  - ../../docs/wiki/rules/on-demand-pattern.md
  - ../../docs/wiki/concepts/llm-wiki-operational-discipline.md
---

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

1. **Nessun bootstrap pesante** — Non elencare rules in AGENTS.md o CLAUDE.md
2. **Carica only what you need** — Ogni task carica max 3-5 file
3. **Mantieni la wiki aggiornata** — Dopo ogni task, aggiorna ./laravel/Modules/Lang/docs/wiki/log.md
4. **Rispetta la trigger map** — Se esiste, usala; altrimenti usa qmd search

## Riferimenti

- [Global On-Demand Pattern](../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](domain-07.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*


---

## Fonte: `docs/project-structure.md`

---
qmd: "PROJECT STRUCTURE"
issues: []
discussions: []
title: "Project Structure — Module Lang"
type: documentation
created: 2026-05-11
updated: 2026-12-24
tags: [structure, architecture, module]
---

# Project Structure — Module **Lang**

## Directory Structure

\`\`\`
./laravel/Modules/Lang/docs/
├── wiki/                          # Knowledge base locale (LLM Wiki)
│   ├── index.md                  # Master catalog
│   ├── log.md                    # Activity log
│   ├── concepts/                 # Topic/theme pages
│   ├── entities/                 # Organization/person pages
│   ├── rules/                    # ⚠️ 151+ regole progettuali
│   │   ├── 00-INDEX.md          # Indice regole
│   │   ├── 00-TRIGGER_MAP.md    # Trigger map (link a globale)
│   │   └── *.md                 # Regole specifiche modulo
│   ├── skills/                   # Skill progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── commands/                 # Comandi progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── memories/                 # Memorie progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── decisions/                # Architecture decision records
│   └── troubleshooting/          # Bug fixes, error resolutions
├── on-demand-pattern.md          # 🌟 QUESTO FILE — Pattern on-demand
├── qmd-setup.md                  # Configurazione QMD
├── performance-optimization.md    # Metriche e best practice
├── architecture.md               # (opzionale) Architettura modulo
└── README.md                     # (opzionale) Overview modulo
\`\`\`

## File Chiave

| File | Purpose |
|------|---------|
| `wiki/index.md` | Catalogo di tutto il sapere del modulo |
| `wiki/log.md` | Storico attività (ingest/query/lint) |
| `wiki/rules/` | Regole + trigger map locale |
| `wiki/concepts/` | Concetti specifici del modulo |
| `on-demand-pattern.md` | **Leggi prima** — pattern da seguire |

## Convenzioni

### Naming

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

### Frontmatter Schema

\`\`\`yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: []  # Solo per raw sources
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - ../concepts/related.md
---
\`\`\`

### Link Rules

- **Interno modulo**: `[[concepts/page]]` o `[link](./concepts/page.md)`
- **Modulo altro**: `[[../../OtherModule/docs/wiki/concepts/page]]`
- **Project wiki**: `[Global rule](../../docs/wiki/rules/rule.md)`

## Workflow con On-Demand Pattern

\`\`\`mermaid
graph TD
    A[Task Received] --> B{Has trigger?}
    B -->|Yes| C[Read trigger_map]
    C --> D[Load specific file]
    B -->|No| E[qmd search]
    E --> D
    D --> F[Apply knowledge]
    F --> G[Update wiki/log]
\`\`\`

## Riferimenti Globali

- [Project Wiki Root](../../docs/wiki/)
- [Global Rules](../../docs/wiki/rules/)
- [Global Skills](../../docs/wiki/skills/)
- [Global Commands](../../docs/wiki/commands/)
- [Global Memories](../../docs/wiki/memories/)

## Setup Iniziale (per nuovi moduli)

\`\`\`bash
# 1. Crea struttura wiki
mkdir -p docs/wiki/{rules,skills,commands,memories,concepts,entities,decisions,troubleshooting}

# 2. Crea INDEX files (già creati)
cp docs/wiki/rules/index.md docs/wiki/rules/
# ... etc

# 3. Aggiungi a QMD collection (opzionale, già incluso global)
# Il .qmd/index.yml include automaticamente docs/**/wiki/

# 4. Committa
git add docs/
git commit -m "docs: add wiki structure for Lang"
\`\`\`

---
*Pattern: On-Demand | Source: docs/wiki/*


---

## Fonte: `docs/structure.md`

---
issues: []
discussions: []
title: "Modulo Lang"
module: "Lang"
type: concept
tags: [readme.es, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "readme.es 1"
related:
  - "./italian-text-refined-audit-report.md"
---
# Modulo Lang

Data: 2025-04-23 19:09:56
Data: 2025-04-23 19:09:56
Data: [DATE] 19:09:56
Data: [DATE] 19:09:56
Data: [DATE] 19:09:56
Data: [DATE] 19:09:56
Data: 2025-04-23 19:09:56
Data: 2025-04-23 19:09:56

## Informazioni generali

- **Namespace principale**: Modules\\Lang
Modules\\Lang\\Database\\Factories
Modules\\Lang\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_lang_fila5
- **Pacchetto Composer**: laraxot/module_lang_fila3
- **Pacchetto Composer**: laraxot/module_lang_fila3
- **Pacchetto Composer**: laraxot/module_lang_fila3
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
Lang_old/project_docs/.github
Lang_old/project_docs/.github/workflows
Lang_old/project_docs/performance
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

- [Analisi strutturale complessiva](/project_docs/phpstan/modules_structure_analysis.md)
- [Report PHPStan](/project_docs/phpstan/)

## Collegamenti tra versioni di structure.md
* [structure.md](bashscripts/project_docs/structure.md)
* [structure.md](../../../Gdpr/project_docs/structure.md)
* [structure.md](../../../Notify/project_docs/structure.md)
* [structure.md](../../../Xot/project_docs/structure.md)
* [structure.md](../../../Xot/project_docs/base/structure.md)
* [structure.md](../../../Xot/project_docs/config/structure.md)
* [structure.md](../../../User/project_docs/structure.md)
* [structure.md](../../../UI/project_docs/structure.md)
* [structure.md](../../../Lang/project_docs/structure.md)
* [structure.md](../../../Job/project_docs/structure.md)
* [structure.md](../../../Media/project_docs/structure.md)
* [structure.md](../../../Tenant/project_docs/structure.md)
* [structure.md](../../../Activity/project_docs/structure.md)
* [structure.md](../../../Cms/project_docs/structure.md)
* [structure.md](../../../Cms/project_docs/themes/structure.md)
* [structure.md](../../../Cms/project_docs/components/structure.md)

## Struttura della Registrazione dei Console Commands

- Tutti i comandi console sono autoregistrati tramite la struttura di XotBaseServiceProvider.
- Non aggiungere mai manualmente $this->commands([...]) nei provider.
- Perché? Vedi [lang-service-provider.md](domain-17.md#lang-service-provider-f93d9299c5) e [philosophy.md](domain-04.md)
- Perché? Vedi [lang-service-provider.md](domain-17.md#lang-service-provider-f93d9299c5) e [philosophy.md](domain-04.md)
- Perché? Vedi [lang-service-provider.md](domain-17.md#lang-service-provider-f93d9299c5) e [philosophy.md](domain-04.md)


---

## Fonte: `docs/wiki/architecture/structure.md`

---
title: "Modulo Lang"
module: "Lang"
type: concept
tags: [test, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "test 1"
related:
  - "./italian-text-refined-audit-report.md"
---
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

## Struttura della Registrazione dei Console Commands

- Tutti i comandi console sono autoregistrati tramite la struttura di XotBaseServiceProvider.
- Non aggiungere mai manualmente $this->commands([...]) nei provider.
- Perché? Vedi [lang-service-provider.md](domain-17.md#lang-service-provider-f93d9299c5) e [PHILOSOPHY.md](./PHILOSOPHY.md)
- Perché? Vedi [lang-service-provider.md](domain-17.md#lang-service-provider-f93d9299c5) e [PHILOSOPHY.md](./philosophy.md)


---

## Fonte: `docs/wiki/architecture-rules.md`

---
title: "Architectural Rules & Guidelines"
module: "Lang"
type: rule
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Architectural Rules & Guidelines

This module adheres to the **Laraxot Architecture** and **Super Cow Methodology**.

For strict coding standards, Filament extension rules, and PHPStan guidelines, please refer to the central documentation in the **Xot Module**:

-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../Xot/docs/filament-extension-rules-2.md)
-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../Xot/docs/filament-extension-rules-2.md)
-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../Xot/docs/filament-extension-rules-2.md)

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


---

## Fonte: `docs/wiki/best-practices/documentation-link-conventions.md`

---
title: "Convenzioni per i Link nella Documentazione"
module: "Lang"
type: concept
tags: [links01]
created: 2026-07-14
updated: 2026-07-14
qmd: "links01"
related:
  - "./italian-text-refined-audit-report.md"
---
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
[Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
```

## Vantaggi dei Percorsi Relativi

1. **Portabilità**: La documentazione funziona in qualsiasi ambiente
2. **Manutenibilità**: Se la struttura cambia, sono necessarie meno modifiche
3. **Collaborazione**: Facilita il lavoro di più sviluppatori
4. **Coerenza**: Rispetta gli standard del progetto <nome progetto>


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/docs-naming-convention-fix.md`

---
issues: []
discussions: []
title: "Correzione Convenzione Naming Cartelle Docs - Gennaio 2025"
module: "Lang"
type: concept
tags: [links]
created: 2026-07-14
updated: 2026-07-14
qmd: "links"
related:
  - "./italian-text-refined-audit-report.md"
---
# Correzione Convenzione Naming Cartelle Docs - Gennaio 2025

## Data Aggiornamento
2025-01-27

## Problema Identificato
Le cartelle `docs` contenevano file e sottocartelle con caratteri maiuscoli, violando la convenzione di utilizzare solo caratteri minuscoli (eccetto `readme.md`).

## Convenzione Applicata
- ✅ Tutti i file devono utilizzare solo caratteri minuscoli
- ✅ Eccetto `readme.md` che può contenere caratteri maiuscoli
- ✅ Tutte le sottocartelle devono utilizzare solo caratteri minuscoli
- ✅ Separatori: trattini (`-`) o underscore (`_`)

## File Corretti

### Modulo Xot
- ✅ `naming-conventions.md` → `naming-conventions-uppercase.md`
- ✅ `php-strict-types.md` → `php-strict-types.md`
- ✅ `testing_best_practices.md` → `testing-best-practices-uppercase.md`
- ✅ `filament-best-practices.md` → `filament-best-practices-uppercase.md`
- ✅ `filament/infinite-loop-getStepByName-fix.md` → `filament/infinite-loop-getstepbyname-fix.md`

### Modulo Geo
- ✅ `mcp_server_recommended.md` → `mcp_server_recommended.md`
- ✅ `phpstan_fixes.md` → `phpstan-fixes-uppercase.md`

### Modulo UI
- ✅ `INLINE_DATE_PICKER.md` → `inline-date-picker.md`

### Modulo User
- ✅ `phpstan/analisi_phpstan.md` → `phpstan/analisi-phpstan.md`

### Modulo <nome progetto>corrente
- ✅ `factories/Factory-Ecosystem-Implementation.md` → `factories/factory-ecosystem-implementation.md`
- ✅ `factories/UserFactory-improvements-analysis.md` → `factories/userfactory-improvements-analysis.md`
- ✅ `factories/UserFactory-advanced-improvements-analysis.md` → `factories/userfactory-advanced-improvements-analysis.md`
- ✅ `factories/UserFactory-implementation-guide.md` → `factories/userfactory-implementation-guide.md`
- ✅ `factories/UserFactory-implementation-final.md` → `factories/userfactory-implementation-final.md`

## Sottocartelle Corrette

### Modulo User
- ✅ `models/Models` → `models/models-uppercase`

## Verifica Finale
Tutti i file e le sottocartelle nelle cartelle `docs` ora rispettano la convenzione di naming:
- ✅ Nessun file con caratteri maiuscoli (eccetto readme.md)
- ✅ Nessuna sottocartella con caratteri maiuscoli
- ✅ Struttura coerente e standardizzata
- ✅ Verifica completa di tutti i moduli confermata

### Verifica Completa Eseguita
- ✅ Controllo di tutti i file nelle cartelle docs
- ✅ Controllo di tutte le sottocartelle nelle cartelle docs
- ✅ Controllo di file con estensioni diverse da .md
- ✅ Controllo di file nascosti e con caratteri speciali
- ✅ Nessuna violazione della convenzione trovata

## Impatto
1. **Consistenza**: Tutti i file seguono la stessa convenzione di naming
2. **Manutenibilità**: Struttura più prevedibile e facile da navigare
3. **Standardizzazione**: Conformità alle best practice di Laravel
4. **Compatibilità**: Migliore compatibilità con sistemi case-sensitive

## Note Importanti
- I file rinominati mantengono il contenuto originale
- I collegamenti interni alla documentazione potrebbero dover essere aggiornati
- Si consiglia di aggiornare eventuali riferimenti nei file di documentazione

## Prossimi Passi
1. **Aggiornamento Collegamenti**: Verificare e aggiornare i collegamenti interni
2. **Documentazione**: Aggiornare i file che referenziano i file rinominati
3. **Review**: Code review per confermare le modifiche
4. **Test**: Verificare che tutti i collegamenti funzionino correttamente

## Stato Finale
✅ **COMPLETATO** - Tutte le cartelle docs ora rispettano la convenzione di naming
✅ **VERIFICATO** - Nessuna violazione trovata in nessun modulo


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/documentation-link-conventions.md`

---
issues: []
discussions: []
title: "Convenzioni per i Link nella Documentazione"
module: "Lang"
type: concept
tags: [filament4, migration]
created: 2026-07-14
updated: 2026-07-14
qmd: "filament4 migration"
related:
  - "./italian-text-refined-audit-report.md"
---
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
```

### 2. Navigazione Tra Cartelle

Per navigare nella struttura delle cartelle, utilizzare:
- `../` per salire di un livello
- `../../` per salire di due livelli
- E così via...

Esempi:
- Per collegare a un file nello stesso modulo: `[File](./altro_file.md)` o `[File](altro_file.md)`
- Per collegare a un file in un altro modulo: `[File](../../AltroModulo/project_docs/file.md)`
- Per collegare a un file in un altro modulo: `[File](../../AltroModulo/project_docs/file.md)`
- Per collegare a un file in un altro modulo: `[File](../../AltroModulo/project_docs/file.md)`
---

### 3. Struttura della Documentazione

Quando si creano collegamenti, considerare la struttura standard dei moduli :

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
<!-- Da Modules/ModuloA/project_docs/file.md a Modules/ModuloB/project_docs/file.md -->
[Link a ModuloB](../../ModuloB/project_docs/file.md)

<!-- Da Modules/ModuloA/project_docs/file.md a docs/file.md nella root -->
[Link a docs root](../../../project_docs/file.md)
[Link a ModuloB](../../ModuloB/project_docs/file.md)

<!-- Da Modules/ModuloA/project_docs/file.md a docs/file.md nella root -->
[Link a docs root](../../../../docs/project/file.md)
```

### 5. Verificare Sempre i Link

Prima di fare commit dei documenti:
1. Verificare che tutti i link siano relativi
2. Testare i link per assicurarsi che puntino al file corretto
3. Evitare link circolari o riferimenti a file inesistenti

## Esempi Pratici

### Da Modules/Lang/project_docs/ a Modules/Notify/project_docs/
```markdown
[Convenzioni Notify](../../Notify/project_docs/TRANSLATION_CONVENTIONS.md)
[Convenzioni Notify](../../Notify/project_docs/TRANSLATION_CONVENTIONS.md)
[Convenzioni Notify](../../Notify/project_docs/TRANSLATION_CONVENTIONS.md)
---
```

### Da Modules/Lang/project_docs/ a docs/ nella root
```markdown
[Documentazione Principale](../../../project_docs/readme.md)
[Documentazione Principale](../../../../docs/project/readme.md)
[Documentazione Principale](../../../../docs/project/readme.md)
---
```

### Da Modules/Lang/project_docs/ a un altro file nella stessa cartella
```markdown
[Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
[Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
[Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
---
[Best Practices](TRANSLATION_KEYS_BEST_PRACTICES.md)
```

## Vantaggi dei Percorsi Relativi

1. **Portabilità**: La documentazione funziona in qualsiasi ambiente
2. **Manutenibilità**: Se la struttura cambia, sono necessarie meno modifiche
3. **Collaborazione**: Facilita il lavoro di più sviluppatori
4. **Coerenza**: Rispetta gli standard del progetto
# Convenzioni per i Link nella Documentazione

## Regole Fondamentali per i Link Markdown

### 1. Utilizzare Sempre Percorsi Relativi

I collegamenti nei file di documentazione devono **sempre** utilizzare percorsi relativi, mai percorsi assoluti.

✅ **CORRETTO**:
```markdown
[Regole Generali](../../Xot/docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](../../Xot/docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](../../Xot/docs/translations.md)
[Best Practices](../TRANSLATION_KEYS_BEST_PRACTICES.md)
---
```

❌ **ERRATO**:
```markdown
[Regole Generali](Modules/Xot/docs/translations.md)
[Best Practices](Modules/Lang/docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](Modules/Xot/docs/translations.md)
[Best Practices](Modules/Lang/docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
[Regole Generali](Modules/Xot/docs/translations.md)
[Best Practices](Modules/Lang/docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
---
```

### 2. Navigazione Tra Cartelle

Per navigare nella struttura delle cartelle, utilizzare:
- `../` per salire di un livello
- `../../` per salire di due livelli
- E così via...

Esempi:
- Per collegare a un file nello stesso modulo: `[File](./altro_file.md)` o `[File](altro_file.md)`
- Per collegare a un file in un altro modulo: `[File](../../AltroModulo/docs/file.md)`
- Per collegare a un file in un altro modulo: `[File](../../AltroModulo/docs/file.md)`
- Per collegare a un file in un altro modulo: `[File](../../AltroModulo/docs/file.md)`
---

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
[Link a ModuloB](../../ModuloB/docs/file.md)
---

<!-- Da Modules/ModuloA/docs/file.md a docs/file.md nella root -->
[Link a docs root](../../../docs/file.md)
```

### 5. Verificare Sempre i Link

Prima di fare commit dei documenti:
1. Verificare che tutti i link siano relativi
2. Testare i link per assicurarsi che puntino al file corretto
3. Evitare link circolari o riferimenti a file inesistenti

## Esempi Pratici

### Da Modules/Lang/docs/ a Modules/Notify/docs/
```markdown
[Convenzioni Notify](translation_conventions.md)
[Convenzioni Notify](translation_conventions.md)
[Convenzioni Notify](translation_conventions.md)
---
[Convenzioni Notify](../../Notify/docs/TRANSLATION_CONVENTIONS.md)
```

### Da Modules/Lang/docs/ a docs/ nella root
```markdown
[Documentazione Principale](../../../docs/readme.md)
[Documentazione Principale](../../../../docs/README.md)
[Documentazione Principale](../../../../docs/README.md)
---
```

### Da Modules/Lang/docs/ a un altro file nella stessa cartella
```markdown
[Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
[Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
[Best Practices](domain-15.md#translation-keys-best-practices-beb0767b93)
---
[Best Practices](TRANSLATION_KEYS_BEST_PRACTICES.md)
```

## Vantaggi dei Percorsi Relativi

1. **Portabilità**: La documentazione funziona in qualsiasi ambiente
2. **Manutenibilità**: Se la struttura cambia, sono necessarie meno modifiche
3. **Collaborazione**: Facilita il lavoro di più sviluppatori
4. **Coerenza**: Rispetta gli standard del progetto <nome progetto>
4. **Coerenza**: Rispetta gli standard del progetto <nome progetto>
4. **Coerenza**: Rispetta gli standard del progetto <nome progetto>
4. **Coerenza**: Rispetta gli standard del progetto <nome progetto>
4. **Coerenza**: Rispetta gli standard del progetto <nome progetto>


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/enum-translation-pattern-implementation.md`

---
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
---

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
- **`docs/indice-documentazione.md`** - Aggiornato con nuovo collegamento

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

- [Enum Translation Pattern](domain-08.md#enum-translation-pattern-8ff930a277)
- [TableLayoutEnum Guide](../laravel/Modules/UI/docs/table-layout-enum-complete-guide.md)
- [Translation Management](domain-21.md#translation-management-e8c2607011)

## Ultimo Aggiornamento
2025-01-27 - Implementazione completa regola critica enum translation pattern 

---

## Fonte: `docs/wiki/integrations/_da-riconciliare/file-naming.divergenza.md`

---
qmd: "File Naming.divergenza"
issues: []
discussions: []
title: "File Naming.divergenza"
module: Lang
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-08-24
---

# Divergenza: `file-naming-rules.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/file-naming-rules.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/file-naming-rules.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/file-naming-rules.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/file-naming.md`

---
issues: []
discussions: []
title: "Regole di Naming per File"
module: "Lang"
type: concept
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
---
type: rule
tags: [migration, filament]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament"
related:
  - "./italian-text-refined-audit-report.md"
---
# Regole di Naming per File

## 🎯 Regola Fondamentale: NO Duplicati Case-Insensitive

### Problema

Su filesystem case-insensitive (Windows, macOS default), file con nomi che differiscono solo per maiuscole/minuscole causano conflitti:

```
❌ ERRATO - Duplicati case-insensitive:
- readme.md e readme.md
- Activity.php e activity.php
- listrecords.md e listrecords.md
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
- readme.md (maiuscolo - convenzione universale)
- roadmap.md (maiuscolo - convenzione universale)
- CHANGELOG.md (maiuscolo - convenzione universale)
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

1. **readme.md vs readme.md** → Elimina `readme.md`
2. **Activity.php vs activity.php** → Elimina `activity.php`
3. **listrecords.md vs listrecords.md** → Elimina `listrecords.md`
4. **roadmap.md vs roadmap.md** → Elimina `roadmap.md` (tranne se contiene info diverse)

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


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/on-demand-pattern.divergenza.md`

---
qmd: "On Demand Pattern.divergenza"
issues: []
discussions: []
title: "On Demand Pattern.divergenza"
module: Lang
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-12-24
---

# Divergenza: `on-demand-pattern.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/on-demand-pattern.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/on-demand-pattern.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/on-demand-pattern.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/on-demand-pattern.md`

---
qmd: "ON DEMAND PATTERN"
issues: []
discussions: []
title: "On-Demand Pattern — Module Lang"
type: documentation
created: 2026-05-11
updated: 2026-12-24
tags: [on-demand, pattern, wiki, qmd]
related:
  - ../../docs/wiki/rules/on-demand-pattern.md
  - ../../docs/wiki/concepts/llm-wiki-operational-discipline.md
---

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

1. **Nessun bootstrap pesante** — Non elencare rules in agents.md o CLAUDE.md
2. **Carica only what you need** — Ogni task carica max 3-5 file
3. **Mantieni la wiki aggiornata** — Dopo ogni task, aggiorna ./laravel/Modules/Lang/docs/wiki/log.md
4. **Rispetta la trigger map** — Se esiste, usala; altrimenti usa qmd search

## Riferimenti

- [Global On-Demand Pattern](../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](./wiki/index.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/project-structure.divergenza.md`

---
qmd: "Project Structure.divergenza"
issues: []
discussions: []
title: "Project Structure.divergenza"
module: Lang
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-12-24
---

# Divergenza: `project-structure.md`

Questo file veniva da `docs/wiki/integrations/modules/lang/project-structure.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/project-structure.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/project-structure.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/project-structure.md`

---
qmd: "PROJECT STRUCTURE"
issues: []
discussions: []
title: "Project Structure — Module Lang"
type: documentation
created: 2026-05-11
updated: 2026-12-24
tags: [structure, architecture, module]
---

# Project Structure — Module **Lang**

## Directory Structure

\`\`\`
./laravel/Modules/Lang/docs/
├── wiki/                          # Knowledge base locale (LLM Wiki)
│   ├── index.md                  # Master catalog
│   ├── log.md                    # Activity log
│   ├── concepts/                 # Topic/theme pages
│   ├── entities/                 # Organization/person pages
│   ├── rules/                    # ⚠️ 151+ regole progettuali
│   │   ├── 00-index.md          # Indice regole
│   │   ├── 00-TRIGGER_MAP.md    # Trigger map (link a globale)
│   │   └── *.md                 # Regole specifiche modulo
│   ├── skills/                   # Skill progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── commands/                 # Comandi progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── memories/                 # Memorie progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── decisions/                # Architecture decision records
│   └── troubleshooting/          # Bug fixes, error resolutions
├── on-demand-pattern.md          # 🌟 QUESTO FILE — Pattern on-demand
├── QMD-SETUP.md                  # Configurazione QMD
├── performance-optimization.md    # Metriche e best practice
├── ARCHITECTURE.md               # (opzionale) Architettura modulo
└── readme.md                     # (opzionale) Overview modulo
\`\`\`

## File Chiave

| File | Purpose |
|------|---------|
| `wiki/index.md` | Catalogo di tutto il sapere del modulo |
| `wiki/log.md` | Storico attività (ingest/query/lint) |
| `wiki/rules/` | Regole + trigger map locale |
| `wiki/concepts/` | Concetti specifici del modulo |
| `on-demand-pattern.md` | **Leggi prima** — pattern da seguire |

## Convenzioni

### Naming

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

### Frontmatter Schema

\`\`\`yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: []  # Solo per raw sources
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - ../concepts/related.md
---
\`\`\`

### Link Rules

- **Interno modulo**: `[[concepts/page]]` o `[link](./concepts/page.md)`
- **Modulo altro**: `[[../../OtherModule/docs/wiki/concepts/page]]`
- **Project wiki**: `[Global rule](../../docs/wiki/rules/rule.md)`

## Workflow con On-Demand Pattern

\`\`\`mermaid
graph TD
    A[Task Received] --> B{Has trigger?}
    B -->|Yes| C[Read trigger_map]
    C --> D[Load specific file]
    B -->|No| E[qmd search]
    E --> D
    D --> F[Apply knowledge]
    F --> G[Update wiki/log]
\`\`\`

## Riferimenti Globali

- [Project Wiki Root](../../docs/wiki/)
- [Global Rules](../../docs/wiki/rules/)
- [Global Skills](../../docs/wiki/skills/)
- [Global Commands](../../docs/wiki/commands/)
- [Global Memories](../../docs/wiki/memories/)

## Setup Iniziale (per nuovi moduli)

\`\`\`bash
# 1. Crea struttura wiki
mkdir -p docs/wiki/{rules,skills,commands,memories,concepts,entities,decisions,troubleshooting}

# 2. Crea INDEX files (già creati)
cp docs/wiki/rules/index.md docs/wiki/rules/
# ... etc

# 3. Aggiungi a QMD collection (opzionale, già incluso global)
# Il .qmd/index.yml include automaticamente docs/**/wiki/

# 4. Committa
git add docs/
git commit -m "docs: add wiki structure for Lang"
\`\`\`

---
*Pattern: On-Demand | Source: docs/wiki/*


---

## Fonte: `docs/wiki/topics/architecture.md`

---
title: "Topic architecture"
type: digest
status: active
qmd: "digest ceiling 100 architecture"
---

# Topic architecture

Sintesi automatica di 3 documenti (chiave `architecture`).

## Architectural Rules & Guidelines

_Fonte: `architecture.md`_

# Architectural Rules & Guidelines

This module adheres to the **Laraxot Architecture** and **Super Cow Methodology**.

For strict coding standards, Filament extension rules, and PHPStan guidelines, please refer to the central documentation in the **Xot Module**:

-   [Super Cow Methodology](../../xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../xot/docs/filament-extension-rules-2.md)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.

## Collegamenti correlati
- [Composer merge plugin](composer-merge-plugin.md)

## Architettura — Lang

_Fonte: `bmad/architecture.md`_

# Architettura — Lang

Verificata sul codice il 2026-11-16 (72 PHP in `app/`, 0 Services). Sostituisce la versione precedente, che citava `ValidateTranslationsAction`, `LangResource` e `lang_table`: **nessuno dei tre esiste** ([audit P1-2](product-stories-01.md#p1-2--documentazione-che-contraddice-il-codice)). Scopo: [purpose.md](domain-31.md).

## Componenti reali

| Strato | Elementi |
|---|---|
| Provider | `LangServiceProvider` (`boot` → `translatableComponents()`, `registerFilamentLabel()`), `EventServiceProvider` (`$listen` vuoto), `RouteServiceProvider`; `TranslatorTraitPhpstanProbe` (solo per PHPStan) |
| Risoluzione etichette | `Actions/Filament/AutoLabelAction` applicata da `configureUsing` a Field, Entry, Section, Column, BaseFilter, Step, Action |
| Lettura/scrittura file di lingua | `GetTransPathAction`, `SaveTransAction` (`execute` filtrato, `persist` diretto), `SaveArrayAction` (Xot); morte: `WriteTranslationFileAction`, `ReadTranslationFileAction` |
| Pannello | `TranslationFileResource` (modello Sushi `TranslationFile`), `LocaleSwitcherRefresh`, `LanguageSwitcherWidget`, `View/Components/LanguageSwitcher` |
| Locale | `GetTranslatableLocalesAction`, `GetDefaultTranslatableLocaleAction`, `ListLocaleOptionsAction`, `Datas/LangConfigData` |
| DB | `Translation`, `LanguageLine`, `Post` (11 migration, 3 generazioni) — non scritte in produzione dal modulo (vedi P1-1) |
| Tracker DB (non cablato) | `Adapters/TranslatorAdapter` → `Actions/Translation/RecordM

## Architettura Modulo Lang

_Fonte: `core/architecture.md`_

# Architettura Modulo Lang

## 🏗️ Panoramica Architetturale

Il modulo Lang è il **modulo specializzato** per la gestione delle lingue, traduzioni e internazionalizzazione del sistema Laraxot.

## 🎯 Principi Fondamentali

### **DRY (Don't Repeat Yourself)**
- **Traduzioni Centralizzate:** Evitare duplicazione di testi
- **Sistema Lingue Unificato:** Gestione uniforme delle traduzioni
- **Template Standardizzati:** Strutture uniformi per tutte le lingue

### **KISS (Keep It Simple, Stupid)**
- **API Semplici:** Metodi facili da usare per le traduzioni
- **Struttura Chiara:** Organizzazione logica dei file di lingua
- **Gestione Lineare:** Processo semplice per aggiungere nuove lingue

## 🏛️ Struttura delle Classi Base

### **BaseModel (Modulo Lang)**
```php
<?php

declare(strict_types=1);

namespace Modules\Lang\Models;

use Modules\Xot\Models\XotBaseModel;


---

## Fonte: `docs/wiki/topics/docs-naming.md`

---
title: "Topic docs-naming"
type: digest
status: active
qmd: "digest ceiling 100 docs-naming"
---

# Topic docs-naming

Sintesi automatica di 5 documenti (chiave `docs-naming`).

## Correzione Convenzione Naming Cartelle Docs - Gennaio 2025

_Fonte: `docs-naming-convention-fix-duplicate.md`_

title: "Correzione Convenzione Naming Cartelle Docs - Gennaio 2025"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
---
# Correzione Convenzione Naming Cartelle Docs - Gennaio 2025

## Data Aggiornamento
2025-01-27

## Problema Identificato
Le cartelle `docs` contenevano file e sottocartelle con caratteri maiuscoli, violando la convenzione di utilizzare solo caratteri minuscoli (eccetto `readme.md`).

## Convenzione Applicata
- ✅ Tutti i file devono utilizzare solo caratteri minuscoli
- ✅ Eccetto `readme.md` che può contenere caratteri maiuscoli
- ✅ Tutte le sottocartelle devono utilizzare solo caratteri minuscoli
- ✅ Separatori: trattini (`-`) o underscore (`_`)

## File Corretti

### Modulo Xot
- ✅ `naming-conventions.md` → `naming-conventions-uppercase.md`
- ✅ `php-strict-types.md` → `php-strict-types.md`
- ✅ `testing_best_practices.md` → `testing-best-practices-uppercase.md`

## Correzione Convenzione Naming Cartelle Docs - Gennaio 2025

_Fonte: `docs-naming-convention-fix.md`_

# Correzione Convenzione Naming Cartelle Docs - Gennaio 2025

## Data Aggiornamento
2025-01-27
[DATE]

## Problema Identificato
Le cartelle `docs` contenevano file e sottocartelle con caratteri maiuscoli, violando la convenzione di utilizzare solo caratteri minuscoli (eccetto `readme.md`).

## Convenzione Applicata
- ✅ Tutti i file devono utilizzare solo caratteri minuscoli
- ✅ Eccetto `readme.md` che può contenere caratteri maiuscoli
- ✅ Tutte le sottocartelle devono utilizzare solo caratteri minuscoli
- ✅ Separatori: trattini (`-`) o underscore (`_`)

## File Corretti

### Modulo Xot
- ✅ `naming-conventions.md` → `naming-conventions-uppercase.md`
- ✅ `php-strict-types.md` → `php-strict-types.md`
- ✅ `testing_best_practices.md` → `testing-best-practices-uppercase.md`
- ✅ `filament-best-practices-2.md` → `filament-best-practices-uppercase.md`
- ✅ `../../Xot/docs/consolidated/filament/infinite-loop-getstepbyname-fix-2.md` → `../../Xot/docs/consolidated/filament/infinite-loop-getstepbyname-fix-2.md`

### Modulo Geo
- ✅ `mcp-server-recommended-3.md` → `mcp-server-recommended-uppercase-2.md`
- ✅ `phpstan-fixes.md` → `phpstan-fixes-uppercase.md`

### Modulo UI
- ✅ `INLINE_DATE_PICKER.md` → `inline-date-picker.md`

## Convenzioni di Naming per Documentazione

_Fonte: `docs-naming-convention.md`_

# Convenzioni di Naming per Documentazione

## Data: 2025-01-27
## Data: 2025-01-27
## Data: [DATE]
## Data: [DATE]
## Data: [DATE]
## Data: [DATE]
## Data: 2025-01-27
## Data: 2025-01-27

## REGOLA CRITICA: SEMPRE MINUSCOLO IN DOCS

### Principio Fondamentale
Tutti i file e le cartelle all'interno delle directory `docs/` DEVONO utilizzare **esclusivamente caratteri minuscoli**.

### Pattern Corretti

#### ✅ CORRETTO - File
- `my-document.md`
- `translation-guide.md`
- `phpstan-fixes.md`
- `git-conflicts-resolution.md`
- `table-layout-enum-usage.md`

#### ✅ CORRETTO - Cartelle
- `examples/`
- `standards/`
- `components/`
- `filament/`

## Divergenza: `docs-naming-convention-fix-2.md`

_Fonte: `wiki/integrations/_da-riconciliare/docs-naming-convention-fix.divergenza.md`_

# Divergenza: `docs-naming-convention-fix-2.md`

Questo file veniva da `../../../docs-naming-convention-fix-2.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Lang/docs/docs-naming-convention-fix-2.md`
- versione recuperata: `laravel/Modules/Lang/docs/wiki/integrations/_da-riconciliare/docs-naming-convention-fix-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).

## Correzione Convenzione Naming Cartelle Docs - Gennaio 2025

_Fonte: `wiki/integrations/_da-riconciliare/docs-naming-convention-fix.md`_

# Correzione Convenzione Naming Cartelle Docs - Gennaio 2025

## Data Aggiornamento
2025-01-27

## Problema Identificato
Le cartelle `docs` contenevano file e sottocartelle con caratteri maiuscoli, violando la convenzione di utilizzare solo caratteri minuscoli (eccetto `readme.md`).

## Convenzione Applicata
- ✅ Tutti i file devono utilizzare solo caratteri minuscoli
- ✅ Eccetto `readme.md` che può contenere caratteri maiuscoli
- ✅ Tutte le sottocartelle devono utilizzare solo caratteri minuscoli
- ✅ Separatori: trattini (`-`) o underscore (`_`)

## File Corretti

### Modulo Xot
- ✅ `naming-conventions.md` → `naming-conventions-uppercase.md`
- ✅ `php-strict-types.md` → `php-strict-types.md`
- ✅ `testing_best_practices.md` → `testing-best-practices-uppercase.md`
- ✅ `filament-best-practices-2.md` → `filament-best-practices-uppercase.md`
- ✅ `../../../../../Xot/docs/consolidated/filament/infinite-loop-getstepbyname-fix-2.md` → `../../../../../Xot/docs/consolidated/filament/infinite-loop-getstepbyname-fix-2.md`

### Modulo Geo
- ✅ `mcp_server_recommended.md` → `mcp_server_recommended.md`

- ✅ `mcp_server_recommended.md` → `mcp_server_recommended.md`
- ✅ `phpstan-fixes.md` → `phpstan-fixes-uppercase.md`

### Modulo UI


---

## Fonte: `docs/wiki/topics/structure.md`

---
title: "Topic structure"
type: digest
status: active
qmd: "digest ceiling 100 structure"
---

# Topic structure

Sintesi automatica di 3 documenti (chiave `structure`).

## Modulo Lang

_Fonte: `architecture/structure.md`_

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

## Modulo Lang

_Fonte: `structure.md`_

# Modulo Lang

Data: 2025-04-23 19:09:56
Data: 2025-04-23 19:09:56
Data: [DATE] 19:09:56
Data: [DATE] 19:09:56
Data: [DATE] 19:09:56
Data: [DATE] 19:09:56
Data: 2025-04-23 19:09:56
Data: 2025-04-23 19:09:56

## Informazioni generali

- **Namespace principale**: Modules\\Lang
Modules\\Lang\\Database\\Factories
Modules\\Lang\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_lang_fila5
- **Pacchetto Composer**: laraxot/module_lang_fila3
- **Pacchetto Composer**: laraxot/module_lang_fila3
- **Pacchetto Composer**: laraxot/module_lang_fila3
Marco Sottana
- **Dipendenze**: mcamara/laravel-localization ^2.2 spatie/laravel-sluggable * repositories type path url ../Xot type path url ../Tenant type path url ../UI autoload psr-4
- **Totale file PHP**: 103
- **Totale classi/interfacce**: 50

## Struttura delle directory

```

.git

## Modulo Lang

_Fonte: `wiki/architecture/structure.md`_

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
