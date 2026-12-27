# domain-06

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-architettura.md`

---
title: "Xot · Architettura"
type: reference
qmd: "Xot Architettura indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Xot · Architettura

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [models](#models-340c7e408b) · `-integration/-models.md`
- [clean_architecture](#clean-architecture-ce318be0f0) · `-integration/clean-architecture.md`
- [contracts](#contracts-157dae8da8) · `-integration/contracts.md`
- [delete_related_models](#delete-related-models-896b7e3b3a) · `-integration/delete-related-models.md`
- [Common Anti-Patterns - Xot Module](#common-anti-patterns-3503eeace3) · `COMMON_ANTI_PATTERNS.md`
- [Laraxot Architecture Rules - Xot Module](#laraxot-architecture-rules-6fd74e31f6) · `LARAXOT_ARCHITECTURE_RULES.md`
- [models](#models-01d494ee18) · `_integration/-models.md`
- [clean architecture](#clean-architecture-6910040c3d) · `_integration/clean-architecture.md`
- [delete related models](#delete-related-models-ce66fd0f38) · `_integration/delete-related-models.md`
- [Action Usage Patterns - Regole Fondamentali](#action-usage-patterns-d45c7b930e) · `actions/action-usage-patterns.md`
- [ContentPdfAction Documentation](#content-pdf-action-121e145789) · `actions/content-pdf-action.md`
- [Risoluzione Conflitto in ExportXlsByCollection](#exportxlsbycollection-conflict-ec8e6951ec) · `actions/export/exportxlsbycollection-conflict.md`
- [applymetatagtopanelaction](#applymetatagtopanelaction-9458950afc) · `actions/panel/applymetatagtopanelaction.md`
- [StreamDownloadPdfAction Documentation](#pdf-stream-download-action-4f39b6089c) · `actions/pdf-stream-download-action.md`
- [SafeFloatCastAction](#safe-float-cast-action-de107efc9e) · `actions/safe-float-cast-action.md`
- [actions pattern](#actions-pattern-e6ab8c51b5) · `actions-pattern.md`
- [actions standardization](#actions-standardization-e99319d0f5) · `actions-standardization.md`
- [Xot - architecture-best-practices.md](#architecture-best-practices-aa59bd10a5) · `architecture/architecture-best-practices.md`
- [Xot - architecture-complete.md](#architecture-complete-709d999da0) · `architecture/architecture-complete.md`
- [Xot - architecture-violations-and-fixes.md](#architecture-violations-and-fixes-021c1ceff0) · `architecture/architecture-violations-and-fixes.md`
- [Xot - architecture.md](#architecture-8d4241c915) · `architecture/architecture.md`
- [Xot - development-rules.md](#development-rules-aade7a55f1) · `architecture/development-rules.md`
- [Xot - laraxot-architecture-rules.md](#laraxot-architecture-rules-a2b05bfb40) · `architecture/laraxot-architecture-rules.md`
- [Xot - laraxot-architecture.md](#laraxot-architecture-2268ed6673) · `architecture/laraxot-architecture.md`
- [Queueable Actions come boundary applicativo](#queueable-actions-16a9d37419) · `architecture/queueable-actions.md`
- [Xot - readme.md](#readme-448404b69d) · `architecture/readme.md`
- [Struttura dei percorsi nel progetto  nome progetto](#struttura-percorsi-f59c1e3609) · `architecture/struttura-percorsi.md`
- [Struttura Traduzioni Espansa - Modulo Xot](#translation-structure-expanded-999d11a904) · `architecture/translation-structure-expanded.md`
- [Convenzione e delega: due decisioni separate](#xotbasemanagerelatedrecords-convention-over-configuration-br-ff5ce9a427) · `architecture/xotbasemanagerelatedrecords-convention-over-configuration-brainstorm.md`
- [architecture best practices](#architecture-best-practices-6f3c1f8cc9) · `architecture-best-practices.md`
- [Violazioni Architetturali e Correzioni - Pattern XotData](#architecture-violations-and-fixes-e4e01d4eb6) · `architecture-violations-and-fixes.md`
- [Violazioni Architetturali e Correzioni - Pattern XotData](#architecture-violations-and-fixes-07ad914775) · `architecture_violations_and_fixes.md`
- [Azioni di Cast Sicure - Sostituzione di property_exists](#cast-actions-52caf0fb58) · `cast-actions.md`
- [Risoluzione Conflitto in ModelWithPosContract](#model-with-pos-contract-resolution-b902ee0548) · `conflicts/model-with-pos-contract-resolution.md`
- [Risoluzione del Conflitto in ModelWithPosContract.php](#modelwithposcontract-conflict-resolution-04a4706848) · `conflicts/modelwithposcontract-conflict-resolution.md`
- [DatabaseSchemaExporter Command Documentation](#database-schema-exporter-b305f152d5) · `console/commands/database-schema-exporter.md`
- [Xot - architecture.md](#architecture-6ac52d9cc8) · `consolidated/architecture/architecture.md`
- [models](#models-8b33b161d4) · `contexts/models.md`
- [Xot Contracts and Interfaces Documentation](#contracts-and-interfaces-dee24e0c89) · `contracts-and-interfaces.md`
- [Contratti del Modulo Xot](#contracts-6a37823011) · `contracts.md`
- [Data Objects in Laraxot](#data-objects-cea6e1030a) · `data/data-objects.md`
- [Linee Guida per i Database in Laraxot](#database-guidelines-249ed300b0) · `database-guidelines.md`
- [Linee Guida per i Database in Laraxot](#database-guidelines-ef9b97d876) · `database_guidelines.md`
- [BMAD: Xot: Action conversion (Services → Queueable Actions, framework wave)](#action-conversion-8f095a17d7) · `decisions/action-conversion.md`
- [Spatie Laravel Data Objects](#data-objects-372538ed47) · `development/data-objects.md`
- [Spatie QueueableActions](#queueable-actions-63508ceb2c) · `development/queueable-actions.md`
- [Architettura ECC nell'ambiente Codex](#architecture-67c466eb60) · `ecc/architecture.md`
- [Eloquent Models - Regole Critiche per Laraxot PTVX](#eloquent-models-critical-rules-4dab70ed78) · `eloquent-models-critical-rules.md`
- [export xls action business logic](#export-xls-action-business-logic-e81bbd5cfe) · `export-xls-action-business-logic.md`
- [RelationX SQLite Cross-Database Fix](#relationx-sqlite-cross-database-fix-6b6516ef3a) · `fixes/relationx_sqlite_cross_database_fix.md`
- [Architettura Folio + Volt + Filament in il progetto](#folio-volt-architecture-015379399c) · `folio-volt-architecture.md`
- [database](#database-46d9b3d038) · `install/database.md`
- [model fields validation](#model-fields-validation-a7144352d6) · `memories/model-fields-validation.md`
- [Migrazione al Nuovo Sistema Brand](#brand-migration-383ac62827) · `migration/brand-migration.md`
- [MIGRATION BASE RULES](#migration-base-rules-12745faabf) · `migration-base-rules.md`
- [Migration Guidelines for Project Modules](#migration-guidelines-4d972ca5c7) · `migration-guidelines.md`
- [migration standards](#migration-standards-d567664764) · `migration-standards.md`
- [Regole generali per aggiornamento colonne e gestione errori schema](#migration-update-rules-ed4122dbba) · `migration-update-rules.md`
- [Migrazioni](#migrations-3056535cac) · `migrations/migrations.md`
- [Migrations - Documentazione Consolidata DRY + KISS](#migrations-consolidated-d29e9db5fb) · `migrations-consolidated.md`
- [Migrazioni](#migrations-e1c370534d) · `migrations.md`
- [Destroy Action](#destroy-d92701e04f) · `model/action/destroy.md`
- [Detach Action](#detach-feb1b1888e) · `model/action/detach.md`
- [Filter Relations Action](#filter-relations-b97e791e80) · `model/action/filter-relations.md`
- [Store Action](#store-20ed3f7f9f) · `model/action/store.md`
- [Updaet Action](#update-7647261987) · `model/action/update.md`
- [Regole di Estensione dei Modelli Laraxot](#model-base-rules-d47c8919e0) · `model-base-rules.md`
- [Regole per Model Casting in Laraxot - CRITICO](#model-casting-rules-eb87aaaeda) · `model-casting-rules.md`
- [Xot Module - Model Classification](#model-classification-7fb745de86) · `model-classification.md`
- [model context protocol](#model-context-protocol-d6c7dab03f) · `model-context-protocol.md`
- [Regole di Ereditarietà dei Modelli - Laraxot PTVX](#model-inheritance-rules-d0b6f34963) · `model-inheritance-rules.md`
- [Best Practices per Model States e Transizioni Custom](#model-states-best-practices-5a39473dc3) · `model-states-best-practices.md`
- [Model](#model-8bff33ecad) · `model.md`
- [Modelli](#models-7efc6ec3bb) · `models/models.md`
- [Pattern di Autoload nei Moduli Laravel](#namespace-autoload-pattern-5096c386a0) · `namespace-autoload-pattern.md`
- [actions import pdf](#actions-import-pdf-8312343a29) · `note-codice/actions-import-pdf.md`
- [actions links](#actions-links-1041efab53) · `note-codice/actions-links.md`
- [actions model relationships](#actions-model-relationships-beb85d70d4) · `note-codice/actions-model-relationships.md`
- [models traits links](#models-traits-links-17dceb510d) · `note-codice/models-traits-links.md`
- [Support to Queueable Actions](#support-to-queueable-actions-e92550a9e9) · `plans/support-to-queueable-actions.md`
- [Safe Casting Actions - DRY & KISS Implementation](#safe-casting-actions-403f8e8eb1) · `safe-casting-actions.md`
- [SafeFloatCastAction](#safe-float-cast-action-87d46ddaaf) · `safe-float-cast-action.md`
- [ModelService](#model-403dc20d89) · `service/model.md`
- [QueueableAction Migration for Xot Services](#queueable-action-migration-b2d2aad321) · `services/queueable-action-migration.md`
- [Architecture](#architecture-3f6db93689) · `wiki/Architecture.md`
- [Architecture Best Practices](#architecture-best-practices-4c2cf5d522) · `wiki/architecture/architecture-best-practices.md`
- [Architecture Complete](#architecture-complete-eb1d47c167) · `wiki/architecture/architecture-complete.md`
- [Architecture Violations And Fixes](#architecture-violations-and-fixes-0a5c34ddad) · `wiki/architecture/architecture-violations-and-fixes.md`
- [Development Rules](#development-rules-3b72052baf) · `wiki/architecture/development-rules.md`
- [Laraxot Architecture Rules](#laraxot-architecture-rules-b692cb1de2) · `wiki/architecture/laraxot-architecture-rules.md`
- [Laraxot Architecture](#laraxot-architecture-8101967a13) · `wiki/architecture/laraxot-architecture.md`
- [Struttura dei metodi del modello Log](#model-trait-inventory-907349f728) · `wiki/architecture/model-trait-inventory.md`
- [Readme](#readme-afac43f6c9) · `wiki/architecture/readme.md`
- [Clean Architecture](#clean-architecture-0de08a3224) · `wiki/best-practices/clean-architecture.md`
- [Naming delle migrazioni dal modello](#migration-filename-from-model-name-a7d2ce613a) · `wiki/rules/migration-filename-from-model-name.md`
- [model methods to traits](#model-methods-to-traits-b9f1c8441a) · `wiki/rules/model-methods-to-traits.md`

<a id="models-340c7e408b"></a>

## models

Fonte `-integration/-models.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: -models
canonical: ../../../../Themes/docs/shared-components/-11.md
title: " models"
type: note
status: stub
updated: 2026-10-18
tags: [docs, xot, -integration]
qmd: " models xot"
~~~

</details>

See canonical documentation: ../../../../Themes/docs/shared-components/-11.md


<a id="clean-architecture-ce318be0f0"></a>

## clean_architecture

Fonte `-integration/clean-architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "clean_architecture"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot, -integration]
qmd: "clean_architecture xot"
~~~

</details>

# clean_architecture

<!-- Contenuto migrato da _docs/clean_architecture.txt -->

https://github.com/sslr/laravel-clean-architecture-example/tree/main/onion/Driver


<a id="contracts-157dae8da8"></a>

## contracts

Fonte `-integration/contracts.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "contracts"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot, -integration]
qmd: "contracts xot"
~~~

</details>

# contracts

<!-- Contenuto migrato da _docs/contracts.txt -->

//--- Illuminate\Database\Eloquent\Relations\relation (abstract class Relation)
->getRelated()

//--- Illuminate\Database\Eloquent\Relations\Concerns\InteractsWithPivotTable (trait InteractsWithPivotTable) - BelongsToMany
->detach()
->attach()

//---- Illuminate\Database\Eloquent\Concerns\QueriesRelationships (trait QueriesRelationships)
public function whereHas($relation, Closure $callback = null, $operator = '>=', $count = 1)

//---- Illuminate\Database\Eloquent\Builder  (class Builder)
 public function getModel()


<a id="delete-related-models-896b7e3b3a"></a>

## delete_related_models

Fonte `-integration/delete-related-models.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "delete_related_models"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot, -integration]
qmd: "delete_related_models xot"
~~~

</details>

# delete_related_models

<!-- Contenuto migrato da _docs/delete_related_models.txt -->

con un trait
https://tighten.co/blog/laravel-tip-bootable-model-traits/

https://andy-carter.com/blog/using-laravel-s-eloquent-traits


<a id="common-anti-patterns-3503eeace3"></a>

## Common Anti-Patterns - Xot Module

Fonte `COMMON_ANTI_PATTERNS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Common Anti-Patterns - Xot Module"
type: note
status: unverified
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, docs]
qmd: "Common Anti-Patterns - Xot Module"
~~~

</details>

# Common Anti-Patterns - Xot Module

## 🚨 Anti-Patterns to Avoid

This document identifies common anti-patterns found in modules that extend Xot base classes and provides guidance on how to avoid them.

## 🔄 DRY Violations

### 1. Duplicate Interface Implementations
**Problem**: Classes extending XotBasePage implementing HasForms again
```php
// ❌ ANTI-PATTERN
class MyPage extends XotBasePage implements HasForms
{
    use InteractsWithForms; // Duplicate!
}
```

**Solution**:
```php
// ✅ CORRECT PATTERN
class MyPage extends XotBasePage
{
    // XotBasePage already implements HasForms and uses InteractsWithForms
}
```

### 2. Duplicate Trait Usage
**Problem**: Using traits that are already included in base classes
```php
// ❌ ANTI-PATTERN
class MyWidget extends XotBaseWidget
{
    use InteractsWithForms; // Already in XotBaseWidget
    use InteractsWithActions; // Already in XotBaseWidget
}
```

**Solution**:
```php
// ✅ CORRECT PATTERN
class MyWidget extends XotBaseWidget
{
    // No need to redeclare traits already in base class
}
```

### 3. Duplicate Method Implementations
**Problem**: Implementing methods that are already provided by base classes
```php
// ❌ ANTI-PATTERN
class MyResource extends XotBaseResource
{
    public function getTableColumns(): array
    {
        // Same implementation as base class
        return [
            TextColumn::make('id')->sortable(),
            TextColumn::make('name')->searchable(),
        ];
    }
}
```

**Solution**:
```php
// ✅ CORRECT PATTERN
class MyResource extends XotBaseResource
{
    // Only override if you need different behavior
    public function getTableColumns(): array
    {
        return array_merge(parent::getTableColumns(), [
            TextColumn::make('custom_field'),
        ]);
    }
}
```

## 🏗️ SOLID Violations

### 1. Single Responsibility Principle Violations
**Problem**: Classes doing too many things
```php
// ❌ ANTI-PATTERN
class UserWidget extends XotBaseWidget
{
    public function getFormSchema(): array
    {
        // Form schema logic
    }

    public function processPayment($amount): bool
    {
        // Payment processing logic - different responsibility
    }

    public function sendEmail($user): void
    {
        // Email sending logic - different responsibility
    }
}
```

**Solution**:
```php
// ✅ CORRECT PATTERN
class UserWidget extends XotBaseWidget
{
    public function getFormSchema(): array
    {
        // Only form schema logic
    }
}

class PaymentService
{
    public function processPayment($amount): bool
    {
        // Payment processing logic
    }
}

class EmailService
{
    public function sendEmail($user): void
    {
        // Email sending logic
    }
}
```

### 2. Open/Closed Principle Violations
**Problem**: Modifying base classes instead of extending them
```php
// ❌ ANTI-PATTERN
// Modifying XotBaseWidget directly
class XotBaseWidget extends FilamentWidget
{
    public function getFormSchema(): array
    {
        if ($this instanceof UserWidget) {
            // User-specific logic
        } elseif ($this instanceof ProductWidget) {
            // Product-specific logic
        }
        // ... more conditions
    }
}
```

**Solution**:
```php
// ✅ CORRECT PATTERN
abstract class XotBaseWidget extends FilamentWidget
{
    abstract public function getFormSchema(): array;
}

class UserWidget extends XotBaseWidget
{
    public function getFormSchema(): array
    {
        // User-specific logic
    }
}

class ProductWidget extends XotBaseWidget
{
    public function getFormSchema(): array
    {
        // Product-specific logic
    }
}
```

### 3. Dependency Inversion Principle Violations
**Problem**: Depending on concrete classes instead of abstractions
```php
// ❌ ANTI-PATTERN
class MyWidget extends XotBaseWidget
{
    public function processData(): void
    {
        $cache = new RedisCache(); // Concrete dependency
        $logger = new FileLogger(); // Concrete dependency
    }
}
```

**Solution**:
```php
// ✅ CORRECT PATTERN
class MyWidget extends XotBaseWidget
{
    public function __construct(
        private CacheInterface $cache,
        private LoggerInterface $logger
    ) {}

    public function processData(): void
    {
        // Use injected dependencies
    }
}
```

## 🎯 KISS Violations

### 1. Overly Complex Methods
**Problem**: Methods doing too many things
```php
// ❌ ANTI-PATTERN
public function getFormSchema(): array
{
    $fields = [];

    if ($this->user->hasRole('admin')) {
        if ($this->user->hasPermission('manage_users')) {
            if ($this->user->isActive()) {
                if ($this->user->getTenantId() === $this->currentTenantId) {
                    $fields[] = TextInput::make('admin_field');
                }
            }
        }
    }

    if ($this->user->hasRole('user')) {
        if ($this->user->hasPermission('view_profile')) {
            if ($this->user->isActive()) {
                if ($this->user->getTenantId() === $this->currentTenantId) {
                    $fields[] = TextInput::make('user_field');
                }
            }
        }
    }

    // ... more complex logic

    return $fields;
}
```

**Solution**:
```php
// ✅ CORRECT PATTERN
public function getFormSchema(): array
{
    return $this->buildFormSchema();
}

private function buildFormSchema(): array
{
    $fields = [];

    if ($this->canShowAdminFields()) {
        $fields = array_merge($fields, $this->getAdminFields());
    }

    if ($this->canShowUserFields()) {
        $fields = array_merge($fields, $this->getUserFields());
    }

    return $fields;
}

private function canShowAdminFields(): bool
{
    return $this->user->hasRole('admin')
        && $this->user->hasPermission('manage_users')
        && $this->user->isActive()
        && $this->user->getTenantId() === $this->currentTenantId;
}

private function getAdminFields(): array
{
    return [
        TextInput::make('admin_field'),
    ];
}
```

### 2. Complex Conditional Logic
**Problem**: Nested if-else statements
```php
// ❌ ANTI-PATTERN
public function canAccess($user): bool
{
    if ($user) {
        if ($user->isActive()) {
            if ($user->hasPermission('access')) {
                if ($user->getTenantId() === $this->currentTenantId) {
                    return true;
                }
            }
        }
    }
    return false;
}
```

**Solution**:
```php
// ✅ CORRECT PATTERN
public function canAccess($user): bool
{
    if (!$user) {
        return false;
    }

    if (!$user->isActive()) {
        return false;
    }

    if (!$user->hasPermission('access')) {
        return false;
    }

    return $user->getTenantId() === $this->currentTenantId;
}
```

## 🔧 Filament 4 Compliance Issues

### 1. Static Method Violations
**Problem**: Making non-static methods static
```php
// ❌ ANTI-PATTERN
class MyWidget extends XotBaseWidget
{
    public static function getFormSchema(): array
    {
        // Filament methods should not be static
    }
}
```

**Solution**:
```php
// ✅ CORRECT PATTERN
class MyWidget extends XotBaseWidget
{
    public function getFormSchema(): array
    {
        // Non-static method
    }
}
```

### 2. Missing Type Hints
**Problem**: Inconsistent type declarations
```php
// ❌ ANTI-PATTERN
public function getTableColumns()
{
    return [
        TextColumn::make('id'),
    ];
}
```

**Solution**:
```php
// ✅ CORRECT PATTERN
public function getTableColumns(): array
{
    return [
        TextColumn::make('id'),
    ];
}
```

### 3. Incorrect Method Overrides
**Problem**: Changing method signatures when overriding
```php
// ❌ ANTI-PATTERN
class MyResource extends XotBaseResource
{
    public function getTableColumns($filters = []): array
    {
        // Changed method signature
    }
}
```

**Solution**:
```php
// ✅ CORRECT PATTERN
class MyResource extends XotBaseResource
{
    public function getTableColumns(): array
    {
        // Same signature as parent
    }
}
```

## 📊 Performance Anti-Patterns

### 1. N+1 Query Problems
**Problem**: Loading relationships inefficiently
```php
// ❌ ANTI-PATTERN
public function getTableColumns(): array
{
    return [
        TextColumn::make('user.name'), // N+1 query
        TextColumn::make('user.email'), // Another N+1 query
    ];
}
```

**Solution**:
```php
// ✅ CORRECT PATTERN
public function getTableColumns(): array
{
    return [
        TextColumn::make('user.name'), // Will use eager loading
        TextColumn::make('user.email'), // Will use eager loading
    ];
}

// Ensure eager loading in the query
public function getEloquentQuery(): Builder
{
    return parent::getEloquentQuery()->with('user');
}
```

### 2. Memory Inefficient Operations
**Problem**: Loading large datasets into memory
```php
// ❌ ANTI-PATTERN
public function processData(): void
{
    $allRecords = Model::all(); // Loads everything into memory
    foreach ($allRecords as $record) {
        $this->processRecord($record);
    }
}
```

**Solution**:
```php
// ✅ CORRECT PATTERN
public function processData(): void
{
    Model::chunk(1000, function ($records) {
        foreach ($records as $record) {
            $this->processRecord($record);
        }
    });
}
```

## 🛡️ Security Anti-Patterns

### 1. Direct Database Queries
**Problem**: Bypassing Eloquent security features
```php
// ❌ ANTI-PATTERN
public function getData(): array
{
    return DB::table('users')->get(); // Bypasses model security
}
```

**Solution**:
```php
// ✅ CORRECT PATTERN
public function getData(): Collection
{
    return User::query()->get(); // Uses Eloquent security features
}
```

### 2. Missing Authorization
**Problem**: Not checking permissions
```php
// ❌ ANTI-PATTERN
public function getTableActions(): array
{
    return [
        Action::make('delete')
            ->action(fn ($record) => $record->delete()),
    ];
}
```

**Solution**:
```php
// ✅ CORRECT PATTERN
public function getTableActions(): array
{
    return [
        Action::make('delete')
            ->action(fn ($record) => $record->delete())
            ->requiresConfirmation()
            ->visible(fn ($record) => auth()->user()->can('delete', $record)),
    ];
}
```

## 📚 Best Practices Summary

### Do's
- ✅ Extend base classes without duplicating interfaces/traits
- ✅ Override methods only when necessary
- ✅ Use dependency injection
- ✅ Follow SOLID principles
- ✅ Keep methods simple and focused
- ✅ Use proper type hints
- ✅ Implement proper authorization
- ✅ Use Eloquent relationships efficiently

### Don'ts
- ❌ Don't duplicate interfaces/traits from base classes
- ❌ Don't modify base classes directly
- ❌ Don't depend on concrete classes
- ❌ Don't make methods overly complex
- ❌ Don't change method signatures when overriding
- ❌ Don't bypass Eloquent security features
- ❌ Don't load large datasets into memory
- ❌ Don't create N+1 query problems

This document serves as a reference for avoiding common anti-patterns when extending Xot base classes and building modules on top of the Xot foundation.


<a id="laraxot-architecture-rules-6fd74e31f6"></a>

## Laraxot Architecture Rules - Xot Module

Fonte `LARAXOT_ARCHITECTURE_RULES.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Laraxot Architecture Rules - Xot Module"
type: note
status: unverified
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, docs]
qmd: "Laraxot Architecture Rules - Xot Module"
~~~

</details>

# Laraxot Architecture Rules - Xot Module

## 🎯 Regole Fondamentali Laraxot

### 1. **MAI estendere direttamente classi Filament**
```php
// ❌ SBAGLIATO - Mai estendere direttamente
class MyPage extends ViewRecord
class MyPage extends CreateRecord
class MyPage extends EditRecord
class MyPage extends ListRecords
class MyPage extends Page

// ✅ CORRETTO - Sempre estendere XotBase
class MyPage extends XotBaseViewRecord
class MyPage extends XotBaseCreateRecord
class MyPage extends XotBaseEditRecord
class MyPage extends XotBaseListRecords
class MyPage extends XotBasePage
```

### 2. **Namespace Corretti per Estensioni**
```php
// ✅ CORRETTO
use Modules\Xot\Filament\Resources\Pages\XotBaseViewRecord;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
use Modules\Xot\Filament\Resources\Pages\XotBasePage;
use Modules\Xot\Filament\Widgets\XotBaseWidget;
use Modules\Xot\Filament\Resources\XotBaseResource;

// ❌ SBAGLIATO
use Filament\Resources\Pages\ViewRecord;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\EditRecord;
use Filament\Resources\Pages\ListRecords;
use Filament\Pages\Page;
use Filament\Widgets\Widget;
use Filament\Resources\Resource;
```

### 3. **Regole per XotBaseResource**
```php
// ✅ CORRETTO - XotBaseResource NON ha getTableColumns
class MyResource extends XotBaseResource
{
    protected static ?string $model = MyModel::class;

    public static function getFormSchema(): array
    {
        return [
            // Form components
        ];
    }

    // ❌ NON includere getTableColumns in XotBaseResource
    // public static function getTableColumns(): array
}

// ✅ CORRETTO - Per tabelle usare TableWidget separato
class MyTableWidget extends XotBaseWidget
{
    public function getTableColumns(): array
    {
        return [
            // Table columns
        ];
    }
}
```

### 4. **Regole per XotBasePage**
```php
// ✅ CORRETTO - XotBasePage NON ha proprietà di navigazione
class MyPage extends XotBasePage
{
    // ❌ NON includere queste proprietà
    // protected static ?string $navigationIcon;
    // protected static ?string $title;
    // protected static ?string $navigationLabel;

    public function getFormSchema(): array
    {
        return [
            // Form components
        ];
    }
}
```

### 5. **Sistema di Traduzioni**
```php
// ❌ SBAGLIATO - Non usare label/placeholder/tooltip espliciti
TextInput::make('name')
    ->label('Nome')
    ->placeholder('Inserisci nome')
    ->tooltip('Nome del record')

// ✅ CORRETTO - Usare file di traduzione
TextInput::make('name')
    // LangServiceProvider gestisce automaticamente le traduzioni
```

### 6. **Deprecated Components**
```php
// ❌ SBAGLIATO - BadgeColumn deprecated
BadgeColumn::make('status')

// ✅ CORRETTO - Usare TextColumn con badge()
TextColumn::make('status')
    ->badge()
    ->color(fn (string $state): string => match ($state) {
        'active' => 'success',
        'inactive' => 'danger',
        default => 'gray',
    })
```

### 7. **Actions invece di Services**
```php
// ❌ SBAGLIATO - Non usare services
class MyService
{
    public function doSomething()
    {
        // Service logic
    }
}

// ✅ CORRETTO - Usare Spatie Queueable Actions
use Spatie\QueueableAction\QueueableAction;

class MyAction
{
    use QueueableAction;

    public function execute()
    {
        // Action logic
    }
}
```

## 🏗️ Struttura Implementazione Corretta

### 1. **ViewRecord Page**
```php
<?php

declare(strict_types=1);

namespace Modules\Quaeris\Filament\Resources\SurveyPdfResource\Resources\QuestionCharts\Pages;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Modules\Xot\Filament\Resources\Pages\XotBaseViewRecord;
use Modules\Quaeris\Filament\Resources\SurveyPdfResource\Resources\QuestionCharts\QuestionChartResource;

class ViewQuestionChart extends XotBaseViewRecord
{
    protected static string $resource = QuestionChartResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('edit')
                ->icon('heroicon-o-pencil')
                ->url(fn () => static::getResource()::getUrl('edit', ['record' => $this->record])),

            Action::make('generate')
                ->icon('heroicon-o-chart-bar')
                ->action('generateChart'),

            DeleteAction::make()
                ->requiresConfirmation(),
        ];
    }

    protected function getInfolistSchema(): array
    {
        return [
            // Infolist components
        ];
    }

    public function generateChart(): void
    {
        // Action logic
    }
}
```

### 2. **Widget Implementation**
```php
<?php

declare(strict_types=1);

namespace Modules\Quaeris\Filament\Widgets;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Modules\Xot\Filament\Widgets\XotBaseWidget;

class QuestionChartFilterWidget extends XotBaseWidget
{
    protected static ?string $heading = 'Filter Options';
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 1;

    public ?string $dateFrom = null;
    public ?string $dateTo = null;
    public ?string $answerFilter = null;

    public function getFormSchema(): array
    {
        return [
            DatePicker::make('dateFrom')
                ->live()
                ->afterStateUpdated(fn () => $this->updateFilters()),

            DatePicker::make('dateTo')
                ->live()
                ->afterStateUpdated(fn () => $this->updateFilters()),

            Select::make('answerFilter')
                ->options([
                    'all' => 'All Answers',
                    'answered' => 'Answered Only',
                    'not_answered' => 'Not Answered',
                ])
                ->default('all')
                ->live()
                ->afterStateUpdated(fn () => $this->updateFilters()),
        ];
    }

    public function updateFilters(): void
    {
        $this->dispatch('filters-updated', [
            'dateFrom' => $this->dateFrom,
            'dateTo' => $this->dateTo,
            'answerFilter' => $this->answerFilter,
        ]);
    }
}
```

### 3. **Resource Implementation**
```php
<?php

declare(strict_types=1);

namespace Modules\Quaeris\Filament\Resources;

use Modules\Xot\Filament\Resources\XotBaseResource;
use Modules\Quaeris\Models\QuestionChart;

class QuestionChartResource extends XotBaseResource
{
    protected static ?string $model = QuestionChart::class;

    public static function getFormSchema(): array
    {
        return [
            // Form components
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuestionCharts::route('/'),
            'create' => Pages\CreateQuestionChart::route('/create'),
            'edit' => Pages\EditQuestionChart::route('/{record}/edit'),
            'view' => Pages\ViewQuestionChart::route('/{record}'),
        ];
    }
}
```

## 📋 Checklist Implementazione

### ✅ Prima di Implementare
- [ ] Verificare che estenda classe XotBase corretta
- [ ] Controllare namespace corretto
- [ ] Rimuovere proprietà di navigazione se XotBasePage
- [ ] Non includere getTableColumns in XotBaseResource
- [ ] Usare file di traduzione invece di label espliciti
- [ ] Usare TextColumn con badge() invece di BadgeColumn
- [ ] Usare Actions invece di Services

### ✅ Durante Implementazione
- [ ] Seguire convenzioni naming
- [ ] Implementare metodi obbligatori
- [ ] Usare type hints corretti
- [ ] Documentare PHPDoc
- [ ] Testare funzionalità

### ✅ Dopo Implementazione
- [ ] Verificare PHPStan livello 10
- [ ] Controllare conformità PSR-12
- [ ] Aggiornare documentazione
- [ ] Testare integrazione

## 🚫 Anti-Patterns da Evitare

### 1. **Estensioni Dirette Filament**
```php
// ❌ MAI FARE
class MyPage extends ViewRecord
class MyWidget extends Widget
class MyResource extends Resource
```

### 2. **Proprietà di Navigazione in XotBasePage**
```php
// ❌ MAI FARE
class MyPage extends XotBasePage
{
    protected static ?string $navigationIcon;
    protected static ?string $title;
    protected static ?string $navigationLabel;
}
```

### 3. **getTableColumns in XotBaseResource**
```php
// ❌ MAI FARE
class MyResource extends XotBaseResource
{
    public static function getTableColumns(): array
    {
        // Non appartiene a XotBaseResource
    }
}
```

### 4. **Label Espliciti**
```php
// ❌ MAI FARE
TextInput::make('name')
    ->label('Nome')
    ->placeholder('Inserisci nome')
```

### 5. **BadgeColumn Deprecated**
```php
// ❌ MAI FARE
BadgeColumn::make('status')
```

## 📚 Riferimenti

- [XotBasePage Implementation](./xotbasepage_implementation.md)
- [XotBaseWidget Implementation](./xotbasewidget_implementation.md)
- [XotBaseResource Implementation](./xotbaseresource_implementation.md)
- [Translation System](domain-07.md#translation-system-de89b7afd7)
- [Spatie Queueable Actions](https://github.com/spatie/laravel-queueable-action)

Queste regole garantiscono coerenza con l'architettura Laraxot e compatibilità con Filament 4.


<a id="models-01d494ee18"></a>

## models

Fonte `_integration/-models.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: " models"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: " models"
issues: []
discussions: []
status: draft
~~~

</details>




<a id="clean-architecture-6910040c3d"></a>

## clean architecture

Fonte `_integration/clean-architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "clean architecture"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot, _integration]
qmd: "clean architecture xot"
~~~

</details>




<a id="delete-related-models-ce66fd0f38"></a>

## delete related models

Fonte `_integration/delete-related-models.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "delete related models"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot, _integration]
qmd: "delete related models xot"
~~~

</details>




<a id="action-usage-patterns-d45c7b930e"></a>

## Action Usage Patterns - Regole Fondamentali

Fonte `actions/action-usage-patterns.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Action Usage Patterns - Regole Fondamentali"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot, actions]
qmd: "action usage patterns - regole fondamentali xot"
~~~

</details>

# Action Usage Patterns - Regole Fondamentali

## 🎯 **REGOLA CRITICA: Pattern di Uso delle Action**

### ✅ **PATTERN CORRETTO (Dependency Injection)**
```php
// SEMPRE usare questo pattern
app(\Modules\Xot\Actions\Cast\SafeStringCastAction::class)->execute($value)
app(\Modules\Xot\Actions\Cast\SafeFloatCastAction::class)->execute($value)
app(\Modules\Xot\Actions\Geo\GetDistanceExpressionAction::class)->execute($lat, $lng, $alias)
```

### ❌ **PATTERN ERRATO (Metodi Statici)**
```php
// MAI usare questi pattern
\Modules\Xot\Actions\Cast\SafeStringCastAction::cast($value)
SafeStringCastAction::cast($value)
```

## 🧠 **MOTIVAZIONI ARCHITETTURALI**

1. **Dependency Injection**: Permette testing, mocking, e IoC container
2. **Coerenza**: Rispetta l'architettura Laraxot e Laravel
3. **Testabilità**: Facilita unit testing e mocking
4. **SOLID Principles**: Rispetta Dependency Inversion Principle
5. **Flessibilità**: Permette override e customizzazione via container

## 📋 **CHECKLIST PRE-IMPLEMENTAZIONE**

Prima di usare un'Action:
- [ ] Verificare l'implementazione dell'Action
- [ ] Controllare se ha metodi statici di convenienza
- [ ] SEMPRE usare `app(ActionClass::class)->execute()`
- [ ] MAI usare metodi statici diretti

## 🔍 **IDENTIFICAZIONE ERRORI COMUNI**

### Pattern da cercare e correggere:
```bash
# Cerca pattern errati
grep -r "::cast(" Modules/
grep -r "::execute(" Modules/
grep -r "ActionClass::" Modules/
```

### Pattern corretti da mantenere:
```bash
# Verifica pattern corretti
grep -r "app.*Action.*->execute" Modules/
```

## 📚 **ESEMPI PRATICI**

### SafeStringCastAction
```php
// ✅ CORRETTO
$result = app(\Modules\Xot\Actions\Cast\SafeStringCastAction::class)->execute($mixedValue);

// ❌ ERRATO
$result = \Modules\Xot\Actions\Cast\SafeStringCastAction::cast($mixedValue);
```

### GetDistanceExpressionAction
```php
// ✅ CORRETTO
$expression = app(\Modules\Xot\Actions\Geo\GetDistanceExpressionAction::class)->execute($lat, $lng, $alias);

// ❌ ERRATO
$expression = \Modules\Xot\Actions\Geo\GetDistanceExpressionAction::getExpression($lat, $lng, $alias);
```

## 🚨 **CONTROLLI AUTOMATICI**

### Script di Validazione
```bash
#!/bin/bash
# Cerca pattern errati nelle Action
echo "Cercando pattern errati..."
find Modules/ -name "*.php" -exec grep -l "Actions.*::" {} \;
```

### PHPStan Rules
Aggiungere regole PHPStan per identificare automaticamente questi pattern.

## 🔄 **PROCESSO DI CORREZIONE**

1. **Identificare** tutti i file con pattern errati
2. **Verificare** l'implementazione dell'Action
3. **Sostituire** con il pattern corretto
4. **Testare** che la funzionalità rimanga invariata
5. **Documentare** la correzione

## 📖 **RIFERIMENTI**

- [Laravel Service Container](https://laravel.com/project_docs/container)
- [Dependency Injection Patterns](https://laravel.com/project_docs/providers)
- [Spatie QueueableAction](https://github.com/spatie/laravel-queueable-action)

---

**PRIORITÀ**: CRITICA - Da seguire SEMPRE senza eccezioni
**AGGIORNATO**: 2025-01-30
**AUTORE**: Sistema di Qualità Laraxot


<a id="content-pdf-action-121e145789"></a>

## ContentPdfAction Documentation

Fonte `actions/content-pdf-action.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ContentPdfAction Documentation"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot, actions]
qmd: "contentpdfaction documentation xot"
~~~

</details>

# ContentPdfAction Documentation

## Overview
The `ContentPdfAction` is a QueueableAction class that generates PDF content as binary data, specifically designed for email attachments. Unlike `StreamDownloadPdfAction` which returns a download response, this action returns raw PDF content that can be attached to emails or stored.

## Location
`/laravel/Modules/Xot/app/Actions/Pdf/ContentPdfAction.php`

## Class Structure

### Namespace
```php
namespace Modules\Xot\Actions\Pdf;
```

### Dependencies
- `Spipu\Html2Pdf\Html2Pdf` - PDF generation engine
- `Webmozart\Assert\Assert` - Assertion library for validation
- `Modules\Xot\Datas\PdfData` - PDF data structure
- `Illuminate\Support\Facades\Storage` - Laravel storage facade
- `Spatie\QueueableAction\QueueableAction` - Queueable action trait

### Properties
- `public PdfEngineEnum $engine` - PDF engine configuration

## Methods

### execute()
Main method that generates PDF content from HTML or Blade views.

#### Parameters
- `?string $html` - Direct HTML content to convert (optional)
- `?string $view` - Blade view name to render (optional)
- `?array $data` - Data to pass to the view (optional)
- `string $filename` - Filename for reference (default: 'my_doc.pdf')

#### Return Type
`string` - Binary PDF content

#### Logic Flow
1. **HTML Generation**: If `$html` is null and `$view` is provided:
   - Validates view existence using `view()->exists()`
   - Renders view with provided data
   - Throws exception if view not found

2. **Content Validation**:
   - Uses `Assert::string()` to ensure HTML content is available

3. **PDF Configuration**:
   - Creates Html2Pdf instance with identical settings to StreamDownloadPdfAction:
     - Orientation: Portrait ('P')
     - Format: A4
     - Language: Italian ('it')
     - Unicode: true
     - Encoding: UTF-8
     - Margins: [10, 10, 10, 10]

4. **PDF Generation**:
   - Writes HTML content using `writeHTML()`
   - Returns binary content using `output('', 'S')`

### fromView()
Convenience method for generating PDF from Blade views.

#### Parameters
- `string $view` - Blade view name
- `array $data` - Data to pass to view (default: [])
- `string $filename` - Filename for reference (default: 'document.pdf')

#### Return Type
`string` - Binary PDF content

#### Usage
```php
$pdfContent = app(ContentPdfAction::class)->fromView(
    'reports.appointment',
    ['appointment' => $appointment],
    'appointment-report.pdf'
);
```

### fromHtml()
Convenience method for generating PDF from HTML content.

#### Parameters
- `string $html` - HTML content
- `string $filename` - Filename for reference (default: 'document.pdf')

#### Return Type
`string` - Binary PDF content

#### Usage
```php
$pdfContent = app(ContentPdfAction::class)->fromHtml(
    '<h1>Report</h1><p>Content here</p>',
    'simple-report.pdf'
);
```

## Usage Examples

### In State Transitions
```php
// In ReportPendingToReportCompleted transition
public function getNotificationAttachments(): array
{
    $view = 'pub_theme::appointment.report_pdf';
    $data = ['appointment' => $this->appointment];
    $filename = 'report-' . $this->appointment->id . '.pdf';

    $pdfContent = app(ContentPdfAction::class)->execute(
        view: $view,
        data: $data,
        filename: $filename
    );

    return [
        [
            'as' => $filename,
            'data' => $pdfContent,
        ]
    ];
}
```

### Direct HTML Content
```php
$action = new ContentPdfAction();
$pdfContent = $action->execute(
    html: '<h1>Test PDF</h1><p>Content here</p>',
    filename: 'test.pdf'
);

// Use in email attachment
$attachments = [
    [
        'data' => $pdfContent,
        'as' => 'test.pdf',
        'mime' => 'application/pdf'
    ]
];
```

### Using Blade View
```php
$action = new ContentPdfAction();
$pdfContent = $action->execute(
    view: 'reports.appointment',
    data: ['appointment' => $appointment],
    filename: 'appointment-report.pdf'
);
```

## Differences from StreamDownloadPdfAction

| Feature | ContentPdfAction | StreamDownloadPdfAction |
|---------|------------------|-------------------------|
| Return Type | `string` (binary content) | `StreamedResponse` |
| Use Case | Email attachments, storage | Direct download |
| Output Method | `output('', 'S')` | `response()->streamDownload()` |
| Integration | Notification system | Web controllers |

## Integration with Email System

### With SpatieEmail
```php
$pdfContent = app(ContentPdfAction::class)->fromView(
    'reports.medical',
    ['patient' => $patient, 'report' => $report]
);

$email = new SpatieEmail($record, 'medical-report');
$email->addAttachments([
    [
        'data' => $pdfContent,
        'as' => 'medical-report.pdf',
        'mime' => 'application/pdf'
    ]
]);
```

### With RecordNotification
```php
$notification = new RecordNotification($appointment, 'report-completed');
$notification->addAttachments([
    [
        'data' => app(ContentPdfAction::class)->fromView(
            'pub_theme::appointment.report_pdf',
            ['appointment' => $appointment]
        ),
        'as' => 'appointment-report.pdf'
    ]
]);
```

## Error Handling

### Current Implementation
- Throws `\Exception` if specified view doesn't exist
- Uses `Assert::string()` to validate HTML content
- No explicit error handling for PDF generation failures

### Recommended Improvements
```php
public function execute(
    ?string $html = null,
    ?string $view = null,
    ?array $data = null,
    string $filename = 'my_doc.pdf'
): string {
    try {
        // Generate HTML content if view is provided
        if ($html === null && $view !== null) {
            if (!view()->exists($view)) {
                throw new \Exception("View '{$view}' not found");
            }
            if (!is_array($data)) {
                $data = [];
            }
            $html = view($view, $data)->render();
        }

        // Validate that we have HTML content
        if (empty($html)) {
            throw new \Exception('HTML content must be provided either directly or via view rendering');
        }

        // Create and configure HTML2PDF
        $html2pdf = new Html2Pdf(
            orientation: 'P',
            format: 'A4',
            lang: 'it',
            unicode: true,
            encoding: 'UTF-8',
            margins: [10, 10, 10, 10]
        );

        // Generate PDF
        $html2pdf->writeHTML($html);
        return $html2pdf->output('', 'S');

    } catch (\Exception $e) {
        \Log::error('PDF generation failed', [
            'view' => $view,
            'filename' => $filename,
            'error' => $e->getMessage()
        ]);
        throw new \Exception("Failed to generate PDF: " . $e->getMessage(), 0, $e);
    }
}
```

## Performance Considerations

### Memory Usage
- PDF content is loaded entirely into memory
- Consider memory limits for large documents
- Monitor memory usage with complex HTML content

### Processing Time
- PDF generation is synchronous
- Complex HTML layouts increase processing time
- Consider background processing for large reports

### Optimization Tips
1. **Simplify HTML**: Use table-based layouts for better performance
2. **Limit Images**: Minimize image usage and optimize sizes
3. **Cache Templates**: Cache rendered HTML for repeated generation
4. **Background Processing**: Use queues for large PDF generation

## HTML2PDF Configuration

### Current Settings
- **Orientation**: Portrait ('P')
- **Format**: A4
- **Language**: Italian ('it')
- **Unicode**: Enabled
- **Encoding**: UTF-8
- **Margins**: 10mm on all sides

### Customization Options
The configuration matches StreamDownloadPdfAction for consistency. Future enhancements could include:
- Dynamic orientation selection
- Multiple format support
- Language detection from locale
- Configurable margins

## Best Practices

### Template Design
1. **Use Tables**: Table-based layouts work better than CSS positioning
2. **Avoid Complex CSS**: Stick to basic CSS properties
3. **Test Output**: Always test PDF output with real data
4. **Optimize Images**: Use appropriate image sizes and formats

### Data Handling
1. **Validate Data**: Ensure all required data is available
2. **Sanitize Content**: Clean user input before rendering
3. **Handle Null Values**: Provide defaults for missing data
4. **Escape Content**: Properly escape HTML content

### Error Management
1. **Log Errors**: Comprehensive error logging
2. **Graceful Degradation**: Handle failures gracefully
3. **User Feedback**: Provide meaningful error messages
4. **Monitoring**: Monitor PDF generation success rates

## Testing

### Unit Tests
```php
public function test_generates_pdf_from_html()
{
    $action = new ContentPdfAction();
    $html = '<h1>Test</h1><p>Content</p>';

    $result = $action->fromHtml($html, 'test.pdf');

    $this->assertIsString($result);
    $this->assertStringStartsWith('%PDF', $result); // PDF header
}

public function test_generates_pdf_from_view()
{
    $action = new ContentPdfAction();

    $result = $action->fromView('test.pdf-template', ['title' => 'Test']);

    $this->assertIsString($result);
    $this->assertStringStartsWith('%PDF', $result);
}

public function test_throws_exception_for_missing_view()
{
    $action = new ContentPdfAction();

    $this->expectException(\Exception::class);
    $this->expectExceptionMessage('View non-existent-view not found');

    $action->fromView('non-existent-view');
}
```

### Integration Tests
```php
public function test_pdf_content_works_with_email_attachments()
{
    $pdfContent = app(ContentPdfAction::class)->fromHtml('<h1>Test</h1>');

    $email = new SpatieEmail($this->record, 'test-template');
    $email->addAttachments([
        [
            'data' => $pdfContent,
            'as' => 'test.pdf'
        ]
    ]);

    $attachments = $email->attachments();
    $this->assertCount(1, $attachments);
}
```

## Related Files
- `StreamDownloadPdfAction.php` - Similar action for direct downloads
- `SpatieEmail.php` - Email class that uses PDF attachments
- `RecordNotification.php` - Notification class for email delivery
- `ReportPendingToReportCompleted.php` - Example usage in state transitions

## Future Enhancements

### Recommended Improvements
1. **Configuration**: Make PDF settings configurable
2. **Caching**: Implement PDF content caching
3. **Async Processing**: Support for background PDF generation
4. **Multiple Formats**: Support for different output formats
5. **Template Validation**: Validate templates before rendering
6. **Performance Monitoring**: Track generation times and memory usage
7. **Error Recovery**: Implement retry mechanisms for failed generations

## Notes
- Binary content returned is suitable for email attachments
- Uses identical HTML2PDF configuration as StreamDownloadPdfAction
- Designed specifically for integration with the notification system
- Memory usage scales with document complexity and size


<a id="exportxlsbycollection-conflict-ec8e6951ec"></a>

## Risoluzione Conflitto in ExportXlsByCollection

Fonte `actions/export/exportxlsbycollection-conflict.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Risoluzione Conflitto in ExportXlsByCollection"
type: note
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, actions]
qmd: "Risoluzione Conflitto in ExportXlsByCollection"
status: superseded
superseded_by: ../../consolidated/archive/exportxlsbycollection-conflict.md
~~~

</details>

# Risoluzione Conflitto in ExportXlsByCollection

## Problema

Nel file `ExportXlsByCollection.php` è stato identificato un conflitto di merge non risolto nella documentazione del metodo `writeRows()`. Il conflitto riguarda principalmente la formattazione e la completezza delle annotazioni PHPDoc.

## Contesto

Il conflitto si è verificato durante il merge tra due branch di sviluppo, dove entrambe le versioni avevano aggiornato la documentazione del metodo `writeRows()` per migliorare la compatibilità con PHPStan.

## Soluzione Proposta

La soluzione mantiene la versione più completa e ben formattata della documentazione, rimuovendo le righe vuote non necessarie e assicurando che la documentazione dei parametri segua le convenzioni PHPDoc.

### Codice Corretto

```php
/**
 * Write rows to the Excel file.
 *
 * @param \Illuminate\Support\Collection<int, mixed> $rows The collection of rows to write
 * @param array<int, string> $head The array of column headers
 * @param int $startRow The starting row number (1-based)
 *
 * @return int The number of rows written
 */
protected function writeRows(Collection $rows, array $head, int $startRow = 2): int
{
    $rowCount = 0;
    foreach ($rows as $row) {
        $this->writeRow($row, $head, $startRow + $rowCount);
        $rowCount++;
    }
    return $rowCount;
}
```

## Impatto

Questa modifica migliora la documentazione del codice e facilita l'analisi statica con PHPStan, mantenendo la compatibilità con il livello massimo di analisi.


<a id="applymetatagtopanelaction-9458950afc"></a>

## applymetatagtopanelaction

Fonte `actions/panel/applymetatagtopanelaction.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "applymetatagtopanelaction"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot, actions]
qmd: "applymetatagtopanelaction xot"
~~~

</details>




<a id="pdf-stream-download-action-4f39b6089c"></a>

## StreamDownloadPdfAction Documentation

Fonte `actions/pdf-stream-download-action.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "StreamDownloadPdfAction Documentation"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot, actions]
qmd: "streamdownloadpdfaction documentation xot"
~~~

</details>

# StreamDownloadPdfAction Documentation

## Overview
The `StreamDownloadPdfAction` is a QueueableAction class that generates PDF documents from HTML content and provides them as streamable downloads. It uses the Spipu\Html2Pdf library for PDF generation.

## Location
`/laravel/Modules/Xot/app/Actions/Pdf/StreamDownloadPdfAction.php`

## Class Structure

### Namespace
```php
namespace Modules\Xot\Actions\Pdf;
```

### Dependencies
- `Spipu\Html2Pdf\Html2Pdf` - PDF generation engine
- `Webmozart\Assert\Assert` - Assertion library for validation
- `Modules\Xot\Datas\PdfData` - PDF data structure
- `Illuminate\Support\Facades\Storage` - Laravel storage facade
- `Spatie\QueueableAction\QueueableAction` - Queueable action trait
- `Symfony\Component\HttpFoundation\BinaryFileResponse` - HTTP response handling

### Properties
- `public PdfEngineEnum $engine` - PDF engine configuration

## Methods

### execute()
Generates a PDF from HTML content and returns a streamable download response.

#### Parameters
- `?string $html` - Direct HTML content to convert (optional)
- `?string $view` - Blade view name to render (optional)
- `?array $data` - Data to pass to the view (optional)
- `string $filename` - Output filename (default: 'my_doc.pdf')

#### Return Type
`\Symfony\Component\HttpFoundation\StreamedResponse`

#### Logic Flow
1. **HTML Generation**: If `$html` is null and `$view` is provided:
   - Validates view existence using `view()->exists()`
   - Renders view with provided data
   - Throws exception if view not found

2. **PDF Configuration**:
   - Creates Html2Pdf instance with:
     - Orientation: Portrait ('P')
     - Format: A4
     - Language: Italian ('it')
     - Unicode: true
     - Encoding: UTF-8
     - Margins: [10, 10, 10, 10]

3. **PDF Generation**:
   - Writes HTML content to PDF using `writeHTML()`
   - Returns StreamedResponse with PDF output
   - Filename prefixed with 'report-'

## Usage Examples

### Direct HTML Content
```php
$action = new StreamDownloadPdfAction();
$response = $action->execute(
    html: '<h1>Test PDF</h1><p>Content here</p>',
    filename: 'test.pdf'
);
```

### Using Blade View
```php
$action = new StreamDownloadPdfAction();
$response = $action->execute(
    view: 'reports.appointment',
    data: ['appointment' => $appointment],
    filename: 'appointment-report.pdf'
);
```

## Configuration Details

### PDF Settings
- **Page Size**: A4
- **Orientation**: Portrait
- **Language**: Italian
- **Encoding**: UTF-8
- **Margins**: 10mm on all sides
- **Unicode Support**: Enabled

### Error Handling
- Throws exception if specified view doesn't exist
- Uses `Assert::string($html)` to validate HTML content

## Integration Points

### With Notification System
This action is designed to work with the notification system to generate PDF attachments:

```php
// In transition classes
$data = app(ContentPdfAction::class)->execute(
    view: 'pub_theme::appointment.report_pdf',
    data: ['appointment' => $this->appointment],
    filename: 'report-' . $this->appointment->id . '.pdf'
);
```

### With Email Attachments
Generated PDF data can be attached to emails through the notification system.

## Best Practices

1. **View Validation**: Always ensure views exist before rendering
2. **Data Sanitization**: Validate and sanitize data passed to views
3. **Filename Convention**: Use descriptive filenames with appropriate prefixes
4. **Error Handling**: Implement proper exception handling for view and PDF generation errors
5. **Memory Management**: Consider memory usage for large HTML content

## HTML2PDF Limitations

### Supported HTML Tags
- Basic structure: `<page>`, `<table>`, `<tr>`, `<td>`, `<div>`, `<br>`, `<p>`, `<span>`
- Formatting: `<b>`, `<i>`, `<u>`, `<strong>`, `<em>`
- Images: `<img>` (with limitations)
- Lists: `<ul>`, `<ol>`, `<li>`

### Supported CSS Properties
- Basic properties: `color`, `background-color`, `font-size`, `font-family`, `text-align`
- Border and padding (with limitations)
- **NOT supported**: flexbox, grid, advanced positioning, gradients, shadows, transforms

### Best Practices for PDF Templates
1. Use tables for layout instead of CSS positioning
2. Avoid complex visual effects
3. Test PDF output thoroughly
4. Use `<page>` tags for page control
5. Minimize nested structures
6. Limit font variety for performance

## Related Files
- `ContentPdfAction.php` - Content-specific PDF generation action
- `Modules\Notify\Emails\SpatieEmail.php` - Email attachment handling
- `Modules\<nome progetto>\States\Appointment\Transitions\ReportPendingToReportCompleted.php` - Usage example

## Notes
- The action uses QueueableAction trait, making it suitable for background processing
- PDF generation is synchronous within the action execution
- The Italian language setting affects date formatting and text direction
- UTF-8 encoding ensures proper handling of international characters


<a id="safe-float-cast-action-de107efc9e"></a>

## SafeFloatCastAction

Fonte `actions/safe-float-cast-action.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "SafeFloatCastAction"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot, actions]
qmd: "safefloatcastaction xot"
~~~

</details>

# SafeFloatCastAction

## Descrizione

La `SafeFloatCastAction` è un'action centralizzata per convertire in modo sicuro valori di tipo `mixed` in `float`, risolvendo gli errori PHPStan "Cannot cast mixed to float" che si verificano frequentemente nel codebase.

## Principi di Design

### DRY (Don't Repeat Yourself)
- Centralizza tutta la logica di cast float in un'unica classe
- Evita duplicazione di codice di conversione in tutto il progetto
- Fornisce un'interfaccia consistente per tutti i cast float

### KISS (Keep It Simple, Stupid)
- Logica semplice e diretta
- API intuitiva con metodi statici di convenienza
- Gestione degli errori trasparente

### Sicurezza
- Gestisce tutti i casi edge (null, array, oggetti, stringhe malformate)
- Previene errori di cast non sicuri
- Valida che i float risultanti siano finiti (non infiniti o NaN)

## Utilizzo

### Uso Base

```php
use Modules\Xot\Actions\Cast\SafeFloatCastAction;

// Conversione semplice
$value = SafeFloatCastAction::cast($mixedValue);

// Con valore di default personalizzato
$value = SafeFloatCastAction::cast($mixedValue, 10.5);
```

### Con Validazione di Range

```php
// Percentuale (0.0 - 100.0)
$percentage = SafeFloatCastAction::castWithRange($mixedValue, 0.0, 100.0);

// Temperatura (-273.15 - 1000.0)
$temperature = SafeFloatCastAction::castWithRange($mixedValue, -273.15, 1000.0, 20.0);
```

### Uso con Istanza

```php
$castAction = app(SafeFloatCastAction::class);

$value = $castAction->execute($mixedValue);
$rangedValue = $castAction->executeWithRange($mixedValue, 0.0, 100.0);
```

## Casi d'Uso Tipici

### 1. Risoluzione Errori PHPStan

**Prima (errore PHPStan):**
```php
// ❌ Cannot cast mixed to float
$elevation = (float) $apiResponse['elevation'];
```

**Dopo (sicuro):**
```php
// ✅ Sicuro e validato
$elevation = SafeFloatCastAction::cast($apiResponse['elevation']);
```

### 2. Parsing Dati CSV/JSON

```php
// Dati da file CSV con possibili valori malformati
foreach ($csvData as $row) {
    $price = SafeFloatCastAction::cast($row['price'], 0.0);
    $discount = SafeFloatCastAction::castWithRange($row['discount'], 0.0, 100.0, 0.0);
}
```

### 3. Input Utente

```php
// Form input che può contenere virgole europee o caratteri extra
$amount = SafeFloatCastAction::cast($request->input('amount'));
```

### 4. API Esterne

```php
// Risposta API con dati non garantiti
$coordinates = [
    'lat' => SafeFloatCastAction::castWithRange($response['lat'], -90.0, 90.0),
    'lng' => SafeFloatCastAction::castWithRange($response['lng'], -180.0, 180.0),
];
```

## Comportamento per Tipo di Input

| Tipo Input | Comportamento | Esempio |
|------------|---------------|---------|
| `float` | Verifica finito, restituisce valore o default | `3.14` → `3.14` |
| `int` | Conversione diretta | `42` → `42.0` |
| `string` | Parsing intelligente con pulizia | `"3,14"` → `3.14` |
| `bool` | `true` → `1.0`, `false` → `0.0` | `true` → `1.0` |
| `null` | Restituisce default | `null` → `0.0` |
| `array` | Se un elemento, ricorsione | `[3.14]` → `3.14` |
| `object` | Se ha `__toString`, parsing | `$obj` → parsing |
| Altri | Restituisce default | `resource` → `0.0` |

## Gestione Stringhe Avanzata

La classe gestisce automaticamente:

- **Separatori decimali**: Virgola europea (`3,14` → `3.14`)
- **Caratteri extra**: Rimozione automatica (`"€ 3.14"` → `3.14`)
- **Spazi**: Trim automatico (`" 3.14 "` → `3.14`)
- **Segni**: Supporto per `+` e `-` (`"-3.14"` → `-3.14`)

## Esempi di Risoluzione Errori PHPStan

### Geo Module - Coordinate

**Prima:**
```php
// ❌ Cannot cast mixed to float
$lat = (float) $data['lat'];
$lng = (float) $data['lng'];
```

**Dopo:**
```php
// ✅ Sicuro
$lat = SafeFloatCastAction::castWithRange($data['lat'], -90.0, 90.0);
$lng = SafeFloatCastAction::castWithRange($data['lng'], -180.0, 180.0);
```

### Chart Module - Valori Numerici

**Prima:**
```php
// ❌ Cannot cast mixed to float
$value = (float) $chartData['value'];
```

**Dopo:**
```php
// ✅ Sicuro
$value = SafeFloatCastAction::cast($chartData['value']);
```

### Notify Module - ID Numerici

**Prima:**
```php
// ❌ Cannot cast mixed to int
$chatId = (int) $config['chat_id'];
```

**Dopo:**
```php
// ✅ Sicuro (usando SafeIntCastAction o cast a float poi int)
$chatId = (int) SafeFloatCastAction::cast($config['chat_id']);
```

## Performance

- **Overhead minimo**: Controlli di tipo nativi PHP
- **Cache-friendly**: Nessun stato interno, completamente stateless
- **Memory-efficient**: Nessuna allocazione di memoria aggiuntiva

## Testing

```php
// Test cases coperti
$action = new SafeFloatCastAction();

// Casi base
assert($action->execute(3.14) === 3.14);
assert($action->execute(42) === 42.0);
assert($action->execute("3.14") === 3.14);
assert($action->execute("3,14") === 3.14);
assert($action->execute(true) === 1.0);
assert($action->execute(false) === 0.0);
assert($action->execute(null) === 0.0);

// Casi edge
assert($action->execute("") === 0.0);
assert($action->execute("abc") === 0.0);
assert($action->execute([3.14]) === 3.14);
assert($action->execute([]) === 0.0);

// Range validation
assert($action->executeWithRange(150.0, 0.0, 100.0) === 100.0);
assert($action->executeWithRange(-10.0, 0.0, 100.0) === 0.0);
```

## Collegamenti

- [SafeStringCastAction](./safe-string-cast-action.md)
- [PHPStan Error Resolution Guide](../phpstan-error-resolution.md)
- [Cast Actions Overview](../cast-actions-overview.md)

## Changelog

- **2025-07-31**: Creazione iniziale con supporto completo per cast sicuri
- **2025-07-31**: Aggiunta validazione range e gestione stringhe avanzata
- **2025-07-31**: Miglioramento documentazione ed esempi d'uso

---

*Ultimo aggiornamento: 31 luglio 2025*


<a id="actions-pattern-e6ab8c51b5"></a>

## actions pattern

Fonte `actions-pattern.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "actions pattern"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "actions pattern xot"
~~~

</details>




<a id="actions-standardization-e99319d0f5"></a>

## actions standardization

Fonte `actions-standardization.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "actions standardization"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "actions standardization xot"
~~~

</details>




<a id="architecture-best-practices-aa59bd10a5"></a>

## Xot - architecture-best-practices.md

Fonte `architecture/architecture-best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Xot - architecture-best-practices.md"
module: Xot
bmad: true
status: active
~~~

</details>

## Convenzioni di naming per le azioni (Actions)

Per tutte le azioni che operano su chiavi di aggregazione specifiche (es. stabi, valutatore_id, ecc.), si raccomanda l'uso esplicito del suffisso `By<Chiave>` nel nome della classe. Esempio:
- `UpdateRestiPondByValutatoreIdAction` (corretto)
- `UpdateRestiPondValutatoreIdAction` (da evitare)

Questa convenzione migliora la leggibilità e la chiarezza del codice, rendendo immediatamente evidente la logica di aggregazione utilizzata.

**Collegamento bidirezionale:**
- [Motivazione e applicazione nel modulo Performance](../../Performance/project_docs/azioni_organizzativa.md)

## Memo e regole operative permanenti (per tutti i moduli che seguono Xot)

### 🚨 REGOLA CRITICA FONDAMENTALE: Estensione Classi XotBase

**MAI ESTENDERE CLASSI FILAMENT DIRETTAMENTE - SEMPRE USARE XOTBASE***

❌ **VIETATO**:
```php
class Dashboard extends Filament\Pages\Dashboard
class MyResource extends Filament\Resources\Resource
class MyWidget extends Filament\Widgets\Widget
class MyPage extends Filament\Pages\Page
```

✅ **OBBLIGATORIO**:
```php
class Dashboard extends Modules\Xot\Filament\Pages\XotBaseDashboard
class MyResource extends Modules\Xot\Filament\Resources\XotBaseResource
class MyWidget extends Modules\Xot\Filament\Widgets\XotBaseWidget
class MyPage extends Modules\Xot\Filament\Pages\XotBasePage
class AdminPanelProvider extends Modules\Xot\Providers\Filament\XotBasePanelProvider
```

**MOTIVAZIONE**: Le classi XotBase replicano la struttura Filament originale ma forniscono funzionalità aggiuntive specifiche del progetto, garantiscono consistenza tra moduli e permettono modifiche centralizzate.

**QUESTA REGOLA HA PRIORITÀ ASSOLUTA SU QUALSIASI ALTRA CONSIDERAZIONE!**

### Altre Regole Operative

- **Un solo model per ogni concetto aggregato**: per ogni tipo di aggregazione (es. valutatore_id, stabi, ecc.), deve esistere un solo model, con nome e tabella coerenti e documentati. Usare sempre `BaseModel` come classe base.
- **Un solo file per ogni azione di aggregazione**: mantenere solo la versione con il suffisso `By<Chiave>` (es. `ByValutatoreId`, `ByStabi`) per chiarezza, coerenza e ricerca.
- **Tutte le azioni e i model devono essere documentati** e collegati alle regole generali del progetto (vedi root docs e docs di ogni modulo).
- **Le duplicazioni vanno eliminate**: ogni refactoring deve essere documentato con motivazione e percorso nella sezione dedicata.
- **Tipizzazione rigorosa**: tutto il codice deve essere conforme a phpstan livello 10.
- **Collegamenti rapidi**:
  - [Documentazione generale e convenzioni di progetto](../../../../project_docs/coding-standards.md)
  - [Esempio e memo nel modulo Performance](../../Performance/project_docs/azioni_organizzativa.md#memo-e-regole-operative-permanenti-per-evitare-perdita-di-tempo-e-memoria)

> **Nota**: Consulta sempre questa sezione prima di aggiungere nuovi model o azioni di aggregazione in qualsiasi modulo che si rifà alle regole Xot. In caso di dubbio, aggiorna prima la documentazione e confronta con le regole generali.


<a id="architecture-complete-709d999da0"></a>

## Xot - architecture-complete.md

Fonte `architecture/architecture-complete.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Xot - architecture-complete.md"
module: Xot
bmad: true
status: active
~~~

</details>

# Xot Module - Complete Architecture Guide (2025)

> **Last Updated:** 2025-11-19
> **PHPStan Level:** 10
> **Status:** Core Foundation Module

## Table of Contents

1. [Module Overview](#module-overview)
2. [Core Components](#core-components)
3. [Architecture Patterns](#architecture-patterns)
4. [Code Quality Status](#code-quality-status)
5. [Integration Guide](#integration-guide)
6. [Best Practices](#best-practices)

---
## Module Overview

### Primary Purpose

The **Xot module** is the foundational core that provides base functionality, shared utilities, and Filament v4 integrations for all other modules in the application. It implements a centralized, modular architecture using Laravel's modular structure with the `nwidart/laravel-modules` package.

### Key Characteristics

- **Priority:** 2 (loaded early after framework bootstrap)
- **Status:** Active and required by virtually all other modules
- **Scale:** 476 PHP files across 330+ classes
- **Testing:** 34 test files using Pest framework
- **Dependencies:** Filament v4, Spatie packages, Laravel Modules

### Module Statistics

| Component Type | Count | Purpose |
|----------------|-------|---------|
| Actions | 150+ | Single-responsibility operations |
| DTOs (Data Objects) | 30+ | Type-safe data containers |
| Models | 20+ | Core data models |
| Traits | 13+ | Composition-based features |
| Contracts (Interfaces) | 18 | Interface definitions |
| Console Commands | 20+ | CLI utilities |
| Filament Resources | 10+ | Admin CRUD interfaces |
| Filament Widgets | 10+ | Dashboard components |
| Policies | 12+ | Authorization rules |
| Services | 8+ | Business logic services |
| Helper Functions | 200+ | Global utilities |

---

## Core Components

### 1. Model Hierarchy

#### Base Models

**XotBaseModel** (`Modules/Xot/app/Models/XotBaseModel.php`)
- Abstract base extending Eloquent
- Provides core traits: `HasXotFactory`, `RelationX`, `Updater`
- Standardized timestamps, snake_case attributes, pagination defaults
- Foundation for all application models

**BaseModel** (`Modules/Xot/app/Models/BaseModel.php`)
- Extends XotBaseModel
- Used by business domain models across all modules
- Provides consistent model behavior

**Pivot Models**
- `XotBaseMorphPivot` - Polymorphic pivot relationships
- `XotBasePivot` - Standard pivot relationships

#### Special Purpose Models

- **Extra**: Schemaless attributes storage (polymorphic morph relation)
- **Log**: System logging and audit trails
- **Cache/CacheLock**: System cache management
- **Module**: Module metadata and configuration
- **Session**: Session management
- **Feed**: Feed/activity stream management
- **Pulse Models**: Laravel Pulse metrics (Entry, Aggregate, Value)

### 2. Service Provider Architecture

#### XotBaseServiceProvider (Abstract)

**File:** `Modules/Xot/app/Providers/XotBaseServiceProvider.php`

Template for all module service providers:
- Registers translations, configs, views, migrations
- Loads Livewire and Blade components
- Handles Blade icons registration
- Enforces modular service provider pattern

**Usage Pattern:**
```php
class YourModuleServiceProvider extends XotBaseServiceProvider
{
    protected string $module_name = 'YourModule';
    protected string $module_dir = __DIR__;

    public function boot(): void
    {
        parent::boot();
        // Your custom boot logic
    }
}
```

#### XotServiceProvider (Concrete)

**File:** `Modules/Xot/app/Providers/XotServiceProvider.php`

Xot-specific implementation:
- SSL redirection management
- Timezone and locale configuration
- Filament global macros setup
- Event listener registration
- View composer injection

#### Other Providers

- **XotBaseRouteServiceProvider**: Route loading infrastructure
- **XotBaseThemeServiceProvider**: Theme management (abstract)
- **FilamentOptimizationServiceProvider**: Performance optimization
- **EventServiceProvider**: System-wide events
- **RouteServiceProvider**: Route registration

### 3. Filament v4 Integration

#### XotBaseResource (Abstract)

**File:** `Modules/Xot/app/Filament/Resources/XotBaseResource.php`

All Filament resources extend this base class:

**Features:**
- Auto-detects model class from resource class name
- Enforces form/infolist schema methods
- Auto-discovers RelationManagers
- Provides navigation badge with model counts
- Supports wizard schema generation
- Attachment schema integration with Media module

**Required Methods:**
```php
abstract public function getFormSchema(): array;
abstract public function getFormSchema(): array;
---
abstract public function getFormSchema(): array;
---
abstract public function getFormSchema(): array;
abstract public static function getTableColumns(): array;
// Optional: getInfolistSchema(), getRelations(), getPages()
```

#### Base Page Classes

- **XotBasePage**: Base for custom admin pages
- **XotBaseDashboard**: Reusable dashboard base
- **XotBaseEditRecord**: Enhanced edit page with translation-aware labels
- **XotBaseCreateRecord**: Create page counterpart
- **XotBaseCluster**: Cluster grouping for related pages

#### Filament Actions Library (60+ Classes)

**Categories:**
- **Header Actions**: Export XLS, Tree export, Fake seeder, Artisan commands
- **Table Actions**: PDF export, XLS export
- **Form Actions**: Field refresh
- **Custom Actions**: CopyFromLastYear, Filter generation

#### Filament Widgets (10+)

- `ModulesOverviewWidget` - Module status dashboard
- `ModelTrendChartWidget` - Model trend analytics
- `HealthOverviewWidget` - System health monitoring
- `StateOverviewWidget` - State machine status
- `StatesChartWidget` - State transition visualization
- Additional: `EnvWidget`, `Clock`, `FilterFormWidget`, `TestWidget`

### 4. Actions Library (150+ Actions)

**File Location:** `Modules/Xot/app/Actions/`

#### Architecture Pattern

Each action encapsulates a single, focused operation using the QueueableAction pattern from Spatie.

#### Categories

**1. Model Operations (60+ actions)**
- Store/Update/Destroy operations with relationship handling
- Relationship-specific: BelongsTo, BelongsToMany, HasMany, MorphMany, MorphToMany
- Model field/column/index management
- Model discovery and metadata extraction

**2. File Operations (20+ actions)**
- Path manipulation and fixes
- Asset path resolution
- View path discovery
- Component file analysis
- Directory operations (create, copy, zip)

**3. Cast Operations (8 actions)**
- Safe type casting: int, float, bool, string, array, object, attribute, eloquent
- Prevents casting errors with intelligent fallbacks

**4. Export Operations (10+ actions)**
- XLS export by collection, query, lazy collection, view
- PDF generation (HTML-based, model-based, view-based)
- PDF engine support: Spipu, Spatie
- Stream-based lazy export for large datasets

**5. Query & Database (5 actions)**
- Table index creation/deletion
- Field name extraction by table
- Query logging
- Schema manager access

**6. Array Operations (5 actions)**
- Recursive diff
- Array intersection
- Save as JSON/PHP

**7. Module Operations (5 actions)**
- Module discovery
- Config access
- Module name extraction from class names

**8. Filament-Specific (10+ actions)**
- Form/table column auto-generation
- Navigation item building
- Block option discovery
- Year filter creation
- Auto-labeling from translations

### 5. DTOs & Data Classes (30+)

**Technology:** Spatie LaravelData

**Key DTOs:**
- `XotData` - Central configuration singleton (main_module, themes, SSL, etc.)
- `MetatagData` - SEO metadata
- `PdfData` - PDF configuration
- `MailData` - Email settings
- `NotificationData` - Notification preferences
- `ColumnData` - Table column definitions
- `RelationData` - Relationship metadata
- `RouteData` - Route information
- `ComponentFileData` - Component file metadata
- `HasManyRelationData` - Relationship update metadata

### 6. Traits (13+ Core Traits)

#### Model Traits

**HasXotFactory**
- Factory pattern support
- Integration with model factories for testing/seeding

**RelationX**
- Enhanced relations with database prefix handling
- Supports cross-database queries
- Methods: `belongsToManyX()`, `morphToManyX()`, `guessPivot()`, `guessMorphPivot()`

**HasExtraTrait**
- Schemaless attribute storage access
- Provides `morphOne Extra` relationship
- Methods: `setExtra()`, `getExtra()`

**HasCommonScopes**
- Query scope helpers
- Common filtering patterns

**TypedHasRecursiveRelationships**
- Tree/hierarchical structure support
- Nested set model operations

**Updater**
- Audit trail: created_by, updated_by, deleted_by tracking
- Automatic population using authId() helper
- Relationships to Profile model: `creator()`, `updater()`, `deleter()`

#### Filament Traits

**TransTrait**
- Translation key resolution
- Automatic label translation

**NavigationLabelTrait**
- Navigation label translation
- Multi-language support

### 7. Contracts (18 Interfaces)

**File Location:** `Modules/Xot/app/Contracts/`

Defines contracts for modular extensibility:

- `ModelContract` - Base model interface
- `UserContract` - User model requirements
- `ProfileContract` - Profile model requirements
- `TeamContract` - Team/organization model
- `TenantContract` - Multi-tenancy support
- `StateContract` - State machine support
- `ExtraContract` - Schemaless attributes
- `WithStateStatusContract` - State+status combined
- `ModelWithStatusContract` - Status tracking
- `ModelWithAuthorContract` - Author relationship
- `ModelWithUserContract` - User association
- `PivotContract` - Pivot relationship
- `UpdaterContract` - Audit trail
- `ErrorFormatterContract` - Error formatting

### 8. Console Commands (20+)

**File Location:** `Modules/Xot/app/Console/Commands/`

**Code Generation:**
- `GenerateFilamentResources` - Auto-generate resource classes
- `GenerateModelByTableAction` - Generate models from DB tables
- `GenerateFormCommand` - Generate form schemas
- `GenerateTableColumnsCommand` - Generate table definitions

**Code Quality:**
- `AddStrictTypesDeclarationCommand` - PHP strict types enforcement
- `OptimizeFilamentMemoryCommand` - Memory optimization

**Database:**
- `DatabaseBackUpCommand` - Database backups
- `ExecuteSqlFileCommand` - Run SQL files
- `ViewDatabaseConfigCommand` - Database configuration viewer
- `SearchTextInDbCommand` - Full-text DB search
- `ImportMdbToMySQL` - Legacy database migration

**Development:**
- `LivewireComponentsListCommand` - Livewire component discovery
- `ListFilamentPanels` - Panel management
- `AnalyzeComponentsCommand` - Component analysis
- `ParsePrintPageStringCommand` - Print layout parsing

### 9. Helper Functions (200+)

**File:** `Modules/Xot/helpers/Helper.php`

**Categories:**

**String Operations:**
- `snake_case()`, `str_slug()`, `str_singular()`

**Authentication:**
- `authId()`, `authUser()`, `isAuthorized()`

**Model Utilities:**
- `modelType()`, `modelClass()`, `modelInstance()`

**Asset/Path Helpers:**
- `asset()`, `assetPath()`, `viewPath()`

**Locale/Translation:**
- `trans()`, `transChoice()`, `setLocale()`

**Array Utilities:**
- `arr_safe()`, `dot_array()`

**Debug:**
- `dddx()`, `ddx()`, `dumpx()`

### 10. Database & Migrations

- **XotBaseMigration**: Base class for standardized migrations
- Auto-discovery of migrations from all modules
- Supports multiple database connections
- Handles cross-database relations gracefully

### 11. Authorization & Policies

**File Location:** `Modules/Xot/app/Policies/`

Model policies for resources:
- `CachePolicy`, `CacheLockPolicy` - Cache management
- `LogPolicy`, `ExtraPolicy` - Content management
- `SessionPolicy` - Session management
- `ModulePolicy` - Module configuration
- `FeedPolicy` - Feed management
- `PulseEntryPolicy`, `PulseAggregatePolicy`, `PulseValuePolicy` - Metrics

---

## Architecture Patterns

### 1. Design Patterns Used

1. **Action/Operation Pattern** - Single-responsibility actions with execute() method
2. **Queueable Action Pattern** - Spatie's pattern for queued operations
3. **DTO Pattern** - Spatie LaravelData for strongly-typed data
4. **Singleton Pattern** - `XotData::make()` for centralized config
5. **Service Provider Pattern** - Base class enforces module bootstrap
6. **Trait-based Composition** - Multiple trait application for cross-cutting concerns
7. **Contract/Interface Pattern** - Defines modular contracts
8. **Factory Pattern** - Model factories for testing/seeding
9. **Decorator Pattern** - Exception handler decoration
10. **Template Method Pattern** - Base provider/resource class methods
11. **Repository Pattern** - Handler/command registries
12. **Pivot Model Pattern** - Custom pivot models for junction tables

### 2. Filament v4 Integration Strategy

**Core Approach:**
- Every Filament resource extends `XotBaseResource`
- Base classes enforce method override requirements:
  - `getFormSchema()` - required
  - `getTableColumns()` - required
  - `getInfolistSchema()` - optional
- Auto-model detection from class names
- Automatic RelationManager discovery
- Integrated navigation label translation
- Centralized form/table extension points

**Advantages:**
- Consistency across all resources
- Reduced boilerplate
- Enforces architectural decisions
- Enables global customizations
- Translation-aware by default

### 3. Modularity & Dependency Management

**How Xot Provides Foundation:**

1. **Trait Injection** - Modules add `HasExtraTrait`, `Updater`, etc. to their models
2. **Base Class Inheritance** - Models extend `BaseModel`/`XotBaseModel`
3. **Contract Implementation** - Models implement required interfaces
4. **DTO Access** - `XotData::make()` provides centralized config
5. **Action Library** - 150 reusable operations available to all modules
6. **Service Provider Base** - All modules use `XotBaseServiceProvider` pattern
7. **Helper Functions** - 200+ global utilities from Xot

**Dependency Flow:**
```
New Module → Xot (traits, base classes, actions, helpers)
                ↓
         Filament v4
         Laravel Modules
         Services (ModuleService, RouteService, etc.)
```

### 4. Relationship Handling (RelationX Trait)

**File:** `Modules/Xot/app/Traits/RelationX.php`

**Features:**
- `belongsToManyX()` - Smart pivot table handling
- `morphToManyX()` - Polymorphic relations with database prefix support
- `guessPivot()` / `guessMorphPivot()` - Automatic pivot model discovery
- Cross-database support (handles different databases gracefully)
- SQLite compatibility (avoids database.table syntax)
- Automatic pivot field `withPivot()` inclusion
- Timestamps support

### 5. Audit Trail Pattern (Updater Trait)

**File:** `Modules/Xot/app/Traits/Updater.php`

**Implementation:**
```php
// Relationships
creator() - BelongsTo relationship to Profile
updater() - BelongsTo relationship to Profile
deleter() - BelongsTo relationship to Profile

// Boot hooks: creating, updating, deleting
// Automatic created_by/updated_by/deleted_by population
// Uses authId() helper for current user
```

---

## Code Quality Status

### PHPStan Level 10 Configuration

**Configuration File:** `/phpstan.neon`
- Level: 10 (Maximum strictness)
- Paths: All modules in `Modules/`
- Excludes: vendor, build, docs, tests, blade files
- Extensions: Larastan, Carbon, Safe Rule

### Well-Structured Areas

1. **Service Provider Architecture**
   - Clean inheritance hierarchy
   - Modular registration pattern
   - Consistent bootstrapping

2. **Model Inheritance**
   - Clear hierarchy with trait composition
   - Standard cast definitions
   - Proper connection configuration

3. **Actions Library**
   - Single responsibility principle
   - Consistent `execute()` method signature
   - Type hints throughout
   - Input validation with Webmozart\Assert

4. **Filament Resources**
   - Excellent abstraction with `XotBaseResource`
   - Auto-discovery of pages and relations
   - Translation integration

5. **Testing Setup**
   - Pest testing framework
   - 34 test files for core functionality
   - DatabaseTransactions pattern (not RefreshDatabase)

### Areas for Improvement

1. **Documentation Debt**
   - Action classes lack individual documentation
   - Contract purposes not explained
   - DTO usage patterns undocumented

2. **File Organization**
   - Old/disabled files (`.fila2`, `.kalnoy`, `.tnt` extensions)
   - Commented-out code blocks
   - Test files duplicated in some cases

3. **Code Quality Issues**
   - Inconsistent PHPDoc usage
   - Mixed Italian/English comments
   - WIP markers in code
   - Debug functions (`dddx()`) in production code

4. **Testing Coverage**
   - Only 34 test files for 476-file module
   - Some critical paths untested
   - Need 80%+ coverage target

5. **Configuration**
   - Config files somewhat sparse
   - Environment variable documentation missing

### PHPMD Configuration

**Configuration File:** `/phpmd.xml`

**Rules Applied:**
- Clean Code Rules (excluding StaticAccess, ElseExpression)
- Code Size Rules (ExcessiveParameterList: 8+, ExcessiveClassComplexity: 60+)
- Controversial Rules (excluding Superglobals)
- Design Rules (CouplingBetweenObjects: 20+)
- Naming Rules (ShortVariable: 2+ chars)
- Unused Code Rules (all enabled)

---

## Integration Guide

### Standard Pattern for New Modules

```php
// 1. Service Provider
class MyModuleServiceProvider extends XotBaseServiceProvider
{
    protected string $module_name = 'MyModule';
    protected string $module_dir = __DIR__;
}

// 2. Model
class MyModel extends BaseModel
{
    use Updater;
    use HasExtraTrait;

    protected $fillable = ['field1', 'field2'];
    protected $casts = [
        'field1' => 'string',
        'field2' => 'integer',
    ];
}

// 3. Filament Resource
class MyResource extends XotBaseResource
{
    protected static ?string $model = MyModel::class;

    public function getFormSchema(): array
    public function getFormSchema(): array
---
    public function getFormSchema(): array
---
    public function getFormSchema(): array
    {
        return [
            TextInput::make('field1')->required(),
            TextInput::make('field2')->numeric(),
        ];
    }

    public static function getTableColumns(): array
    {
        return [
            TextColumn::make('field1'),
            TextColumn::make('field2'),
        ];
    }
}

// 4. Action (Optional)
class MyAction
{
    use QueueableAction;

    public function execute(MyModel $model, array $data): MyModel
    {
        // Business logic here
        return $model;
    }
}
```

### Integration Checklist

- ✅ Extend `XotBaseServiceProvider`
- ✅ Create models extending `BaseModel`
- ✅ Implement required Contracts
- ✅ Add traits as needed (`Updater`, `HasExtraTrait`, etc.)
- ✅ Create Filament resources extending `XotBaseResource`
- ✅ Use Actions for business logic
- ✅ Register routes in `RouteServiceProvider`
- ✅ Add translations in `lang/[locale]/`
- ✅ Write tests using Pest with `DatabaseTransactions`

---

## Best Practices

### 1. Model Development

```php
// Good: Extend BaseModel, use traits
class Article extends BaseModel
{
    use Updater;
    use HasExtraTrait;

    protected $fillable = ['title', 'content'];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    // Use RelationX for cross-database relations
    public function categories()
    {
        return $this->belongsToManyX(Category::class);
    }
}
```

### 2. Filament Resource Development

```php
// Good: Clear schema methods, use base class
class ArticleResource extends XotBaseResource
{
    protected static ?string $model = Article::class;

    public function getFormSchema(): array
    public function getFormSchema(): array
---
    public function getFormSchema(): array
---
    public function getFormSchema(): array
    {
        return [
            TextInput::make('title')
                ->required()
                ->maxLength(255),
            RichEditor::make('content')
                ->required(),
            DateTimePicker::make('published_at'),
        ];
    }

    public static function getTableColumns(): array
    {
        return [
            TextColumn::make('title')->searchable(),
            TextColumn::make('published_at')->dateTime(),
            TextColumn::make('creator.name')->label('Author'),
        ];
    }
}
```

### 3. Action Development

```php
// Good: Single responsibility, type hints, validation
use Spatie\QueueableAction\QueueableAction;
use Webmozart\Assert\Assert;

class PublishArticleAction
{
    use QueueableAction;

    public function execute(Article $article): Article
    {
        Assert::null($article->published_at, 'Article already published');

        $article->published_at = now();
        $article->save();

        return $article;
    }
}
```

### 4. Testing

```php
// Good: Use DatabaseTransactions, Pest framework
use Illuminate\Foundation\Testing\DatabaseTransactions;

it('can publish an article', function () {
    $article = Article::factory()->create(['published_at' => null]);

    $action = new PublishArticleAction();
    $result = $action->execute($article);

    expect($result->published_at)->not->toBeNull();
});
```

### 5. Using XotData Singleton

```php
// Good: Central configuration access
$xotData = XotData::make();
$mainModule = $xotData->main_module;
$themes = $xotData->themes;
```

### 6. Schemaless Attributes

```php
// Good: Using Extra for flexible attributes
$model->setExtra('custom_field', 'value');
$value = $model->getExtra('custom_field');
```

---

## Performance Considerations

### Optimizations Present

- `FilamentOptimizationServiceProvider` for memory management
- Lazy collection exports for large datasets
- Query logging to identify slow queries
- Optional query index creation
- Lazy-loading relationships

### Potential Issues

- 150+ actions in single module (disk space)
- Global function autoloading (200+ functions)
- Single XotData singleton (memory if overused)
- Trait-heavy composition (method resolution complexity)

---

## Dependencies

### Core Dependencies

- **Filament v4**: Admin interface framework
- **nwidart/laravel-modules**: Modular architecture
- **Spatie packages**:
  - LaravelData (DTOs)
  - QueueableAction (action pattern)
  - LaravelPermission (authorization)
  - Tags, Status, States (model features)
- **Doctrine DBAL**: Schema introspection
- **Livewire v3**: Dynamic components
- **Maatwebsite Excel**: Export functionality

### External Packages

- Guzzle (HTTP client)
- Predis (Redis)
- Html2PDF (PDF generation)
- DomCrawler (HTML parsing)
- Laravel Pulse (monitoring)

---

## Recommendations

### Immediate Actions

1. **Documentation Priority**
   - Document all 150+ actions with usage examples
   - Create API documentation for contracts
   - Add DTO usage patterns guide

2. **Code Cleanup**
   - Remove old file extensions (`.fila2`, `.tnt`, `.old1`)
   - Clean up commented code blocks
   - Standardize comments to English

3. **Testing**
   - Increase test coverage to 80%+
   - Add integration tests for critical paths
   - Document testing patterns

4. **Refactoring**
   - Split `XotData` into focused classes
   - Break up `Helper.php` (1000+ lines) into specialized helpers
   - Remove debug functions from production code

### Long-term Improvements

1. **Examples**
   - Add example modules showing proper extension patterns
   - Create video tutorials for common patterns

2. **CHANGELOG**
   - Keep detailed changelog of breaking changes
   - Version compatibility matrix

3. **Performance**
   - Profile action library load time
   - Optimize helper function autoloading
   - Consider lazy loading for rarely-used components

---

## File Paths Reference

### Key Files

- Model Base: `Modules/Xot/app/Models/XotBaseModel.php`
- Filament Resource Base: `Modules/Xot/app/Filament/Resources/XotBaseResource.php`
- Provider Base: `Modules/Xot/app/Providers/XotBaseServiceProvider.php`
- Central Config: `Modules/Xot/app/Datas/XotData.php`
- Global Helpers: `Modules/Xot/helpers/Helper.php`
- Actions: `Modules/Xot/app/Actions/` (150+ classes)
- Test Base: `Modules/Xot/tests/TestCase.php`

### Configuration Files

- PHPStan: `/phpstan.neon`
- PHPMD: `/phpmd.xml`
- Module Config: `Modules/Xot/module.json`
- Composer: `Modules/Xot/composer.json`

---

## Conclusion

The Xot module is a comprehensive foundation providing:
- 🏗️ **Architecture**: Solid base classes and patterns
- 🔧 **Utilities**: 150+ actions, 200+ helpers
- 🎨 **UI**: Complete Filament v4 integration
- 📊 **Data**: Type-safe DTOs and relationships
- 🧪 **Testing**: Pest framework setup
- 📝 **Standards**: PHPStan level 10 compliance

**For Other Modules:** Follow the integration patterns documented here to maintain consistency and leverage all Xot capabilities.

**For Contributors:** Review the recommendations section and help improve documentation, testing, and code organization.

---

**Document Version:** 1.0
**Generated:** 2025-11-19
**Author:** Claude Code Analysis


<a id="architecture-violations-and-fixes-021c1ceff0"></a>

## Xot - architecture-violations-and-fixes.md

Fonte `architecture/architecture-violations-and-fixes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Xot - architecture-violations-and-fixes.md"
module: Xot
bmad: true
status: active
~~~

</details>

# Violazioni Architetturali e Correzioni - Pattern XotData

## 🚨 **Violazioni Architetturali Critiche**

### **Problema Identificato: Import Diretti tra Moduli**

Durante lo sviluppo è stata identificata una **violazione architetturale critica** nel `LoginTest.php` del modulo Cms:

```php
// ❌ VIOLAZIONE CRITICA
use Modules\<nome progetto>\Models\User;

/** @var User $user */
$user = User::factory()->create([...]);
```

### **Perché è un Errore Grave**

1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
2. **Configurabilità Persa**: La classe User è **dinamica** e configurabile
3. **Multi-tenancy Rotta**: XotData supporta tenant con User diverse
4. **Pattern Ignorato**: XotData è il **core** dell'architettura Laraxot

## ✅ **Pattern Corretto: XotData Architecture**

### **Principio Fondamentale**
> **"Non fare mai riferimento diretto alla classe specifica di implementazione dell'utente"**

### **Implementazione Corretta**
```php
// ✅ ARCHITETTURA CORRETTA
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;

// Risoluzione dinamica
$userClass = XotData::make()->getUserClass();

// Creazione tramite factory dinamica
/** @var UserContract */
$user = $userClass::factory()->create($attributes);
```

## 🏗️ **Architettura XotData Spiegata**

### **1. Configurabilità del Sistema**
```php
// config/auth.php
'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
    ],
],
```

### **2. Risoluzione Dinamica XotData**
```php
public function getUserClass(): string
{
    $class = config('auth.providers.users.model');

    // Validazioni automatiche
    Assert::stringNotEmpty($class, 'check config auth');
    Assert::classExists($class, '['.$class.'] check config auth');
    Assert::implementsInterface($class, UserContract::class, '...');
    Assert::isAOf($class, Model::class, '...');

    return $class;
}
```

### **3. Multi-Tenancy e Tipi Utente**
```php
// Supporta diversi tipi di utente per progetto
$patientClass = XotData::make()->getUserClassByType('patient');
$doctorClass = XotData::make()->getUserClassByType('doctor');
$adminClass = XotData::make()->getUserClassByType('admin');
```

### **4. Contracts per Type Safety**
```php
// UserContract garantisce interfaccia comune
interface UserContract
{
    public function getKey();
    public function getAuthIdentifierName();
    public function getAuthIdentifier();
    // ... altri metodi essenziali
}
```

## 📋 **Regole di Implementazione**

### **Regola 1: Risoluzione Dinamica**
```php
// ✅ SEMPRE così
$userClass = XotData::make()->getUserClass();

// ❌ MAI così
use Modules\SpecificModule\Models\User;
```

### **Regola 2: Type Hints con Contracts**
```php
// ✅ SEMPRE UserContract
public function processUser(UserContract $user): void

// ❌ MAI implementazione specifica
public function processUser(\Modules\<nome progetto>\Models\User $user): void
```

### **Regola 3: Factory tramite XotData**
```php
// ✅ Factory dinamica
$userClass = XotData::make()->getUserClass();
$user = $userClass::factory()->create($attributes);

// ❌ Factory hardcoded
$user = User::factory()->create($attributes);
```

### **Regola 4: Safe Casting per Eloquent**
```php
// ✅ Cast sicuro per metodi Model
if ($user instanceof \Illuminate\Database\Eloquent\Model) {
    $user->refresh();
    $user->save();
}

// ❌ Chiamata diretta su Contract
$user->refresh(); // Error: UserContract non ha refresh()
```

## 🔧 **Helper Functions Raccomandati**

### **Test Helper Pattern**
```php
// Helper per ottenere classe User dinamicamente
function getUserClass(): string
{
    return XotData::make()->getUserClass();
}

// Helper per creare utenti nei test
function createTestUser(array $attributes = []): UserContract
{
    $userClass = getUserClass();

    $defaultAttributes = [
        'email' => fake()->unique()->safeEmail(),
        'password' => Hash::make('password123'),
        'first_name' => fake()->firstName(),
        'last_name' => fake()->lastName(),
    ];

    $attributes = array_merge($defaultAttributes, $attributes);

    /** @var UserContract */
    $user = $userClass::factory()->create($attributes);

    return $user;
}
```

### **Action Pattern**
```php
class CreateUserAction
{
    public function execute(UserData $data): UserContract
    {
        $userClass = XotData::make()->getUserClass();

        /** @var UserContract */
        $user = $userClass::create([
            'name' => $data->name,
            'email' => $data->email,
        ]);

        return $user;
    }
}
```

## 🎯 **Esempi di Utilizzo Corretto**

### **1. Migrazioni con XotData**
```php
// XotBaseMigration usa XotData automaticamente
public function timestamps(Blueprint $table, bool $hasSoftDeletes = false): void
{
    $xot = XotData::make();
    $userClass = $xot->getUserClass();

    $table->timestamps();
    $table->foreignIdFor($userClass, 'user_id')->nullable();
    $table->foreignIdFor($userClass, 'updated_by')->nullable();
    $table->foreignIdFor($userClass, 'created_by')->nullable();
}
```

### **2. Relazioni con XotData**
```php
trait IsTenant
{
    public function users(): BelongsToMany
    {
        $xot = XotData::make();
        $userClass = $xot->getUserClass();

        return $this->belongsToManyX($userClass, null, 'tenant_id', 'user_id');
    }
}
```

### **3. Commands con XotData**
```php
class ChangeTypeCommand extends Command
{
    public function handle(): void
    {
        $email = text('User email?');

        /** @var UserContract */
        $user = XotData::make()->getUserByEmail($email);

        if (!$user) {
            $this->error("User with email '{$email}' not found.");
            return;
        }

        // Continua elaborazione...
    }
}
```

## ⚠️ **Errori da Evitare Assolutamente**

### **1. Import Diretti**
```php
// ❌ VIETATO
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Doctor;

// ✅ CONSENTITO
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
```

### **2. Hardcoding Classi**
```php
// ❌ VIETATO
$user = \Modules\<nome progetto>\Models\User::find($id);

// ✅ CONSENTITO
$userClass = XotData::make()->getUserClass();
$user = $userClass::find($id);
```

### **3. Type Hints Specifici**
```php
// ❌ VIETATO
function updateUser(\Modules\<nome progetto>\Models\User $user): void

// ✅ CONSENTITO
function updateUser(UserContract $user): void
```

### **4. Factory Hardcoded**
```php
// ❌ VIETATO
User::factory()->create();

// ✅ CONSENTITO
$userClass = XotData::make()->getUserClass();
$userClass::factory()->create();
```

## 📊 **Benefits dell'Architettura XotData**

### **1. Flessibilità**
- Configurazione User dinamica per progetto
- Supporto multi-tenancy nativo
- Cambio implementazione senza impatto

### **2. Manutenibilità**
- Disaccoppiamento tra moduli
- Refactoring sicuro
- Test isolati per modulo

### **3. Scalabilità**
- Aggiunta nuovi tipi utente semplice
- Configurazioni specifiche per tenant
- Architettura modulare estendibile

### **4. Type Safety**
- Contratti garantiscono interfaccia
- Validazioni automatiche XotData
- PHPStan compliance migliorato

## 🔄 **Migration Plan per Codice Esistente**

### **Fase 1: Identificazione Violazioni**
```bash

# Cerca import diretti tra moduli
grep -r "use Modules\.*Models\User" --include="*.php" ./

# Cerca type hints specifici
grep -r "function.*\\\Modules\\\.*\\\Models\\\User" --include="*.php" ./
```

### **Fase 2: Sostituzione Pattern**
1. Sostituire import diretti con XotData
2. Cambiare type hints con UserContract
3. Aggiornare factory calls
4. Implementare helper functions

### **Fase 3: Testing e Validazione**
1. Test che XotData risolve correttamente
2. Verify dei contratti implementati
3. PHPStan level 9+ compliance
4. Test di regressione

## 📚 **Link e Riferimenti**

### **Documentazione Core**
- [XotData API Reference](xotdata-api.md)
- [UserContract Specification](contracts/user-contract.md)
- [Best Practices](best-practices.md)
- [Module Architecture](module-architecture.md)

### **Esempi Implementazione**
- [CreateUserAction](../app/Actions/Socialite/CreateUserAction.php)
- [XotBaseMigration](../../../app/Database/Migrations/XotBaseMigration.php)
- [IsTenant Trait](../../../../User/app/Models/Traits/IsTenant.php)

### **Documentazione Moduli**
- [Cms Architecture](../../Cms/project_docs/architecture-xotdata-pattern.md)
- [User Module Traits](../../User/project_docs/traits_complete_guide.md)
- [Testing Strategy](../../<nome progetto>/project_docs/testing/real-data-testing-strategy.md)

---
**Ultimo Aggiornamento**: Gennaio 2025
**Stato**: ✅ Pattern Documentato e Implementato
---

**Ultimo Aggiornamento**: Gennaio 2025
**Stato**: ✅ Pattern Documentato e Implementato
**Responsabile**: Team Architettura Laraxot


<a id="architecture-8d4241c915"></a>

## Xot - architecture.md

Fonte `architecture/architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Xot - architecture.md"
module: Xot
bmad: true
status: active
~~~

</details>

# 🏗️ **Architettura Modulo Xot**

## 📋 **Panoramica Architetturale**

Il modulo Xot implementa un'architettura modulare robusta basata sui principi **DRY**, **KISS**, **SOLID**, **Robust** e **Laraxot**. Questa architettura garantisce scalabilità, manutenibilità e coerenza in tutto l'ecosistema.

## 🎯 **Principi Architetturali**

### **1. Modularità**
- **Isolamento**: Ogni modulo è indipendente e testabile
- **Interfacce chiare**: Contratti ben definiti tra moduli
- **Dipendenze gestite**: Sistema di dipendenze esplicite e controllate

### **2. Ereditarietà**
- **Classi base**: Forniscono funzionalità comuni a tutti i moduli
- **Estensibilità**: Facile estendere senza modificare il codice esistente
- **Consistenza**: Comportamento uniforme in tutto il sistema

### **3. Inversione di Controllo**
- **Service Container**: Gestione centralizzata delle dipendenze
- **Service Provider**: Bootstrap automatico dei moduli
- **Auto-discovery**: Rilevamento automatico di componenti

## 🏗️ **Struttura Architetturale**

### **Livello 0: Framework Laravel**
```
Laravel Core
├── Eloquent ORM
├── Service Container
├── Event System
└── Cache System
```

### **Livello 1: Modulo Xot (Base)**
```
Modules/Xot/
├── Models/
│   ├── XotBaseModel
│   └── BaseModel
├── Filament/
│   └── Resources/
│       └── XotBaseResource
├── Providers/
│   └── XotBaseServiceProvider
└── Database/
    └── Migrations/
        └── XotBaseMigration
```

### **Livello 2: Moduli Business**
```
Modules/BusinessModule/
├── Models/ (estendono BaseModel)
├── Filament/ (estendono XotBaseResource)
├── Providers/ (estendono XotBaseServiceProvider)
└── Database/ (estendono XotBaseMigration)
```

### **Livello 3: Applicazione**
```
Application Layer
├── Controllers
├── Middleware
├── Routes
└── Views
```

## 🔧 **Componenti Architetturali**

### **1. BaseModel**
```php
abstract class BaseModel extends XotBaseModel
{
    use HasXotTable;
    use HasExtra;

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'extra' => 'array',
        ];
    }
}
```

**Responsabilità:**
- Gestione automatica dei campi `extra`
- Trait condivisi per funzionalità comuni
- Convenzioni standard per relazioni

### **2. XotBaseResource**
```php
abstract class XotBaseResource extends Resource
{
    use HasXotTable;

    public function getFormSchema(): array
    {
        return static::getFormSchemaImplementation();
    }

    abstract protected static function getFormSchemaImplementation(): array;
}
```

**Responsabilità:**
- Gestione automatica delle traduzioni
- Pattern standardizzati per tabelle e form
- Integrazione nativa con Filament

### **3. XotBaseServiceProvider**
```php
abstract class XotBaseServiceProvider extends ServiceProvider
{
    protected string $module_name;

    public function boot(): void
    {
        $this->loadModuleResources();
        $this->registerModuleComponents();
    }

    protected function loadModuleResources(): void
    {
        // Caricamento automatico di views, traduzioni, migrazioni
    }
}
```

**Responsabilità:**
- Bootstrap automatico dei moduli
- Registrazione automatica di componenti
- Gestione centralizzata degli asset

## 🔄 **Flusso di Esecuzione**

### **1. Bootstrap Applicazione**
```
1. Laravel Boot
   ├── Service Container
   ├── Configuration Loading
   └── Service Providers Registration
```

### **2. Moduli Discovery**
```
2. Xot Discovery
   ├── Scan Modules Directory
   ├── Load Service Providers
   └── Register Components
```

### **3. Resource Loading**
```
3. Resource Loading
   ├── Views
   ├── Translations
   ├── Migrations
   └── Routes
```

### **4. Component Registration**
```
4. Component Registration
   ├── Filament Resources
   ├── Livewire Components
   ├── Blade Components
   └── Artisan Commands
```

## 📊 **Pattern Architetturali**

### **1. Repository Pattern**
```php
interface RepositoryInterface
{
    public function find(int $id): ?Model;
    public function create(array $data): Model;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}

abstract class BaseRepository implements RepositoryInterface
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }
}
```

### **2. Service Layer Pattern**
```php
abstract class BaseService
{
    protected RepositoryInterface $repository;

    public function __construct(RepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    abstract public function execute(array $data): mixed;
}
```

### **3. Observer Pattern**
```php
abstract class BaseObserver
{
    public function created(Model $model): void
    {
        // Logica comune per creazione
    }

    public function updated(Model $model): void
    {
        // Logica comune per aggiornamento
    }
}
```

## 🚀 **Estensibilità e Personalizzazione**

### **1. Override di Metodi Base**
```php
class CustomModel extends BaseModel
{
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'custom_field' => 'json',
        ]);
    }
}
```

### **2. Trait Personalizzati**
```php
trait HasCustomBehavior
{
    public function customMethod(): string
    {
        return 'Custom behavior';
    }
}

class CustomModel extends BaseModel
{
    use HasCustomBehavior;
}
```

### **3. Service Provider Personalizzati**
```php
class CustomServiceProvider extends XotBaseServiceProvider
{
    protected string $module_name = 'Custom';

    public function boot(): void
    {
        parent::boot();

        // Personalizzazioni specifiche
        $this->registerCustomServices();
    }
}
```

## 🔒 **Sicurezza e Validazione**

### **1. Validazione Automatica**
```php
abstract class BaseModel extends XotBaseModel
{
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->validateModel();
        });
    }

    protected function validateModel(): void
    {
        // Validazione automatica del modello
    }
}
```

### **2. Autorizzazione**
```php
abstract class XotBaseResource extends Resource
{
    public static function canViewAny(): bool
    {
        return auth()->user()->can('viewAny', static::getModel());
    }

    public static function canCreate(): bool
    {
        return auth()->user()->can('create', static::getModel());
    }
}
```

## 📈 **Performance e Ottimizzazione**

### **1. Lazy Loading**
```php
abstract class XotBaseServiceProvider extends ServiceProvider
{
    protected function registerModuleComponents(): void
    {
        if (app()->environment('production')) {
            // Registrazione lazy per produzione
            $this->registerLazyComponents();
        } else {
            // Registrazione immediata per sviluppo
            $this->registerImmediateComponents();
        }
    }
}
```

### **2. Caching**
```php
abstract class BaseModel extends XotBaseModel
{
    protected function getCachedAttribute(string $key)
    {
        return cache()->remember(
            "model_{$this->id}_{$key}",
            now()->addMinutes(30),
            fn() => $this->getAttribute($key)
        );
    }
}
```

## 🧪 **Testing Architetturale**

### **1. Test di Integrazione**
```php
abstract class XotBaseTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Setup comune per tutti i test
        $this->withoutExceptionHandling();
    }

    protected function assertModelExists($model): void
    {
        $this->assertDatabaseHas($model->getTable(), ['id' => $model->id]);
    }
}
```

### **2. Test di Architettura**
```php
test('all models extend base model', function () {
    $modelFiles = File::allFiles(app_path('Models'));

    foreach ($modelFiles as $file) {
        $className = 'App\\Models\\' . pathinfo($file->getFilename(), PATHINFO_FILENAME);

        if (class_exists($className)) {
            $reflection = new ReflectionClass($className);

            if (!$reflection->isAbstract()) {
                expect($reflection->getParentClass()->getName())
                    ->toBe('Modules\\Xot\\Models\\BaseModel');
            }
        }
    }
});
```

## 🔗 **Collegamenti e Riferimenti**

- [**README.md**](README.md) - Documentazione principale del modulo
- [**Best Practices**](../project_docs/best-practices.md) - Best practices globali
- [**Troubleshooting**](../project_docs/troubleshooting.md) - Risoluzione problemi

---

*Ultimo aggiornamento: giugno 2025 - Versione 2.0.0*


<a id="development-rules-aade7a55f1"></a>

## Xot - development-rules.md

Fonte `architecture/development-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Xot - development-rules.md"
module: Xot
bmad: true
status: active
~~~

</details>

# Regole Generali di Sviluppo del Progetto

## Collegamenti
- [Documentazione generale progetto](/project_docs/README.md)
- [Regole Filament](filament-best-practices.md)
- [Convenzioni Namespace](namespace-conventions.md)
- [Standard di Codice](code-standards.md)
- [Documentazione](documentation-guidelines.md)

## Processo di Correzione Errori

### Metodologia Obbligatoria
Ogni correzione di errore deve seguire questo processo:

1. **COMPRENDI**: Analizza approfonditamente la causa dell'errore
2. **DOCUMENTA**: Aggiorna la documentazione nella cartella docs più vicina all'errore (esclusa docs root)
3. **COLLEGA**: Crea collegamenti bidirezionali ai file della cartella docs principale
4. **STUDIA**: Studia approfonditamente le cartelle docs coinvolte prima di implementare
5. **CORREGGI**: Implementa la correzione secondo un ordine di priorità
6. **ESTENDI**: Correggi tutti i file che contengono lo stesso problema

### Ordine di Priorità per Correzioni
1. Errori di sicurezza
2. Errori di funzionalità core
3. Errori di namespace e struttura
4. Errori di documentazione
5. Miglioramenti di qualità

### Filosofia della Correzione
- Considerare sempre le implicazioni di politica, filosofia, religione e zen
- Progettare pensando ai controlli di qualità elevati futuri
- Seguire principi DRY (Don't Repeat Yourself) e KISS (Keep It Simple, Stupid)

## Namespace e Struttura

### Namespace Corretto
Il namespace corretto per i moduli è:
- ✅ `Modules\<nome>\Filament`
- ❌ `Modules\<nome>\App\Filament`
- ✅ `Modules\<nome>\`
- ❌ `Modules\<nome>\App\`

### Struttura Directory
```
Modules/<nome>/
├── app/                    # Codice principale
│   ├── Filament/          # Classi Filament
│   ├── Models/            # Modelli Eloquent
│   ├── Actions/           # Business logic
│   └── ...
├── docs/                  # Documentazione specifica modulo
├── lang/                  # File traduzione
│   ├── it/
│   └── en/
└── ...
```

## Filament e Estensioni

### Regola Fondamentale
**NON estendere mai classi Filament direttamente**. Utilizzare sempre classi astratte con prefisso `XotBase`.

### 🚨 REGOLA CRITICA: CreateRecord con Modello Translatable
**IMPORTANTE**: Se il MODELLO utilizza il trait `HasTranslations`, NON estendere `XotBaseCreateRecord`, ma estendere `LangBaseCreateRecord`.

- ❌ Modello con `use HasTranslations` + `extends XotBaseCreateRecord`
- ✅ Modello con `use HasTranslations` + `extends LangBaseCreateRecord`
- **SEMPRE verificare**: Se il MODELLO ha `use Spatie\Translatable\HasTranslations`, usare `LangBase*` invece di `XotBase*`
- **Controllo**: Verificare il MODELLO associato alla risorsa, non il CreateRecord stesso
- **Applicazione**: Tutti i record (Create, Edit, View, etc.) devono usare `LangBase*`

### Classi Base Obbligatorie
- `XotBaseResource` invece di `Filament\Resources\Resource`
- `XotBasePage` invece di `Filament\Resources\Pages\Page`
- `XotBaseListRecords` invece di `Filament\Resources\Pages\ListRecords`
- `XotBaseCreateRecord` invece di `Filament\Resources\Pages\CreateRecord` (se NON usa Translatable)
- `LangBaseCreateRecord` invece di `Filament\Resources\Pages\CreateRecord` (se usa Translatable)
- `XotBaseEditRecord` invece di `Filament\Resources\Pages\EditRecord` (se NON usa Translatable)
- `LangBaseEditRecord` invece di `Filament\Resources\Pages\EditRecord` (se usa Translatable)

### Esempi Corretti
```php
// ❌ ERRATO
class PatientResource extends \Filament\Resources\Resource

// ✅ CORRETTO
class PatientResource extends \Modules\Xot\Filament\Resources\XotBaseResource

// MODELLO con HasTranslations
class Patient extends Model
{
    use Spatie\Translatable\HasTranslations; // ← QUESTO è il trigger!
}

// ❌ ERRATO - Modello ha HasTranslations ma uso XotBase
class CreatePatient extends \Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord
{
    // Errore! Il modello Patient ha HasTranslations
}

// ✅ CORRETTO - Modello ha HasTranslations quindi uso LangBase
class CreatePatient extends \Modules\Xot\Filament\Resources\Pages\LangBaseCreateRecord
{
    // Corretto! Il modello Patient ha HasTranslations
}

// ✅ CORRETTO - Modello SENZA HasTranslations
class CreateUser extends \Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord
{
    // Corretto! Il modello User NON ha HasTranslations
}
```

### Struttura Namespace Filament
Rispettare la struttura del namespace di Filament:
```php
// Se una classe estendeva:
\Filament\Resources\Pages\Page

// Ora estende:
\Modules\Xot\Filament\Resources\Pages\XotBasePage
```

## Traduzioni e Localizzazione

### Regole per Traduzioni
- ❌ **NON usare** `->label()`
- ✅ **Usare** file di traduzione del modulo: `Modules/<nome>/lang/<lingua>`
- ✅ Tramite `LangServiceProvider` utilizziamo direttamente i file di traduzione

### Struttura File Traduzione
```
Modules/<nome>/lang/
├── it/
│   ├── messages.php
│   ├── validation.php
│   ├── filament.php
│   └── navigation.php
└── en/
    ├── messages.php
    ├── validation.php
    ├── filament.php
    └── navigation.php
```

### Esempio Utilizzo
```php
// ❌ ERRATO
TextInput::make('name')->label('Nome')

// ✅ CORRETTO
TextInput::make('name')
// La traduzione viene gestita automaticamente dal LangServiceProvider
```

## Regole per XotBaseResource

### Metodi NON Implementare
Chi estende `XotBaseResource` NON deve implementare:
- `getTableColumn`
- `getTableFilters`
- `getBulkActions`
- `table`
- `getPages` (se restituisce solo index,create,edit o index,create,edit,view)

### Metodi con Array Associativo
I seguenti metodi devono restituire array associativo con chiavi stringhe:
- `getFormSchema`
- `getTableActions`
- `getTableColumns`
- `getTableFilters`
- `getTableBulkActions`

```php
// ✅ CORRETTO
public function getFormSchema(): array
{
    return [
        'personal_info' => Group::make([
            'name' => TextInput::make('name'),
            'email' => TextInput::make('email'),
        ]),
        'settings' => Group::make([
            'active' => Toggle::make('active'),
        ]),
    ];
}

public function getTableColumns(): array
{
    return [
        'id' => TextColumn::make('id'),
        'name' => TextColumn::make('name'),
        'email' => TextColumn::make('email'),
        'created_at' => TextColumn::make('created_at'),
    ];
}
```

### Ragionamento Array Associativo
Le chiavi stringhe permettono:
1. **Organizzazione logica**: Raggruppare elementi correlati
2. **Override selettivo**: Modificare solo specifici elementi
3. **Estensibilità**: Aggiungere elementi in posizioni specifiche
4. **Debugging**: Identificare facilmente gli elementi
5. **Manutenibilità**: Codice più leggibile e modificabile

## Form e Select

### Enum per Options
Se una select ha options che sono un array, convertire agli enum:

```php
// ❌ ERRATO
Select::make('status')->options([
    'active' => 'Attivo',
    'inactive' => 'Inattivo',
])

// ✅ CORRETTO
Select::make('status')->enum(StatusEnum::class)
```

## Codice Deprecato

### Proprietà Deprecate
- ❌ `protected $casts` (deprecato in Laravel 11+)
- ❌ `protected $dates` (deprecato)

### Alternative Moderne
```php
// ❌ DEPRECATO
protected $casts = [
    'created_at' => 'datetime',
    'settings' => 'array',
];

// ✅ MODERNO
protected function casts(): array
{
    return [
        'created_at' => 'datetime',
        'settings' => 'array',
    ];
}
```

## Documentazione

### Regola Fondamentale
- **docs/ (root)**: Solo informazioni generali del progetto + collegamenti ai moduli
- **Modules/{Module}/project_docs/**: Documentazione specifica di ogni modulo
- **Collegamenti bidirezionali**: Root ↔ Moduli per navigazione fluida

### Naming Convention Docs
- File e sottocartelle: **NO caratteri maiuscoli**
- Eccezione: `README.md`
- Formato: `kebab-case.md`

### Struttura Obbligatoria
```
docs/                           # Generale + collegamenti
├── README.md                   # Panoramica progetto
├── routing-localization.md     # Link al sistema routing (CMS)
├── modules.md                  # Link ai moduli
└── development/                # Guide sviluppo generali

Modules/{Module}/project_docs/          # Specifica modulo
├── index.md                    # Indice del modulo
├── feature-name.md            # Documentazione feature specifica
├── api/                       # Documentazione API
└── examples/                  # Esempi di utilizzo
```

## Moduli e Responsabilità

### Scopo Specifico per Modulo
- **Xot**: Core del sistema, regole generali, classi XotBase
- **Cms**: Frontend, temi, contenuti, Laravel Folio
- **Patient**: Gestione pazienti e dati ISEE
- **Dental**: Gestione visite dentistiche e trattamenti
- **User**: Gestione utenti, autenticazione, autorizzazione
- **Tenant**: Supporto multi-tenant

### Regole per Moduli
- **Regole generali**: Vanno documentate nel modulo **Xot**
- **Collegamenti bidirezionali**: Dagli altri moduli verso Xot
- **Elementi frontend**: Vanno nel modulo **Cms**
- **Ogni modulo**: Ha uno scopo specifico e ben definito

## Qualità del Codice

### Principi Fondamentali
- **DRY**: Don't Repeat Yourself
- **KISS**: Keep It Simple, Stupid
- **SOLID**: Principi di design object-oriented
- **Clean Code**: Codice leggibile e manutenibile

### Standard di Qualità
- Type hints obbligatori per tutti i parametri
- Return types obbligatori per tutti i metodi
- PHPDoc completo per metodi pubblici
- Test coverage elevato (>80%)
- Analisi statica con PHPStan (livello 9)

### Controlli di Qualità
Progettare sempre pensando che il codice dovrà superare:
- PHPStan livello 9
- PHP CS Fixer
- PHPUnit tests
- Code review rigoroso
- Performance testing

## Filosofia e Principi

### Approccio Olistico
- **Politica**: Considerare l'impatto delle decisioni tecniche
- **Filosofia**: Applicare principi di design eleganti
- **Religione**: Rispettare le convenzioni e le tradizioni del codice
- **Zen**: Mantenere equilibrio tra funzionalità e semplicità

### Zen del Codice
- **Semplicità è eleganza**: Preferire soluzioni semplici
- **Consistenza è armonia**: Mantenere pattern uniformi
- **Documentazione è compassione**: Aiutare i futuri sviluppatori
- **Test sono saggezza**: Prevenire problemi futuri
- **Refactoring è crescita**: Migliorare continuamente

## Memoria e Apprendimento

### Aggiornamento Continuo
- Aggiornare comprensione delle cartelle docs
- Studiare regole e memorie esistenti
- Imparare dagli errori precedenti
- Documentare nuove scoperte

### File da Aggiornare Sempre
- `.cursor/rules/`
- `.windsurf/rules/`
- `Modules/Xot/project_docs/`
- Memoria personale
- Collegamenti bidirezionali

### Processo di Apprendimento
1. **Leggere** attentamente tutto il codice del progetto
2. **Studiare** tutte le cartelle docs comprese le sottocartelle
3. **Ragionare** sulla filosofia, logica, politica, religione, zen
4. **Aggiornare** le cartelle docs coinvolte
5. **Implementare** la correzione sempre ragionando

## Esempi Pratici

### Correzione Errore Namespace
```php
// ❌ PROBLEMA TROVATO
namespace Modules\Patient\App\Filament\Resources;

// ✅ CORREZIONE
namespace Modules\Patient\Filament\Resources;
```

### Correzione Estensione Filament
```php
// ❌ PROBLEMA TROVATO
class PatientResource extends \Filament\Resources\Resource

// ✅ CORREZIONE
class PatientResource extends \Modules\Xot\Filament\Resources\XotBaseResource
```

### Correzione Translatable
```php
// MODELLO con HasTranslations
class Patient extends Model
{
    use Spatie\Translatable\HasTranslations; // ← QUESTO è il trigger!
}

// ❌ PROBLEMA TROVATO - Modello ha HasTranslations ma uso XotBase
class CreatePatient extends \Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord
{
    // Errore! Il modello Patient ha HasTranslations
}

// ✅ CORREZIONE - Modello ha HasTranslations quindi uso LangBase
class CreatePatient extends \Modules\Xot\Filament\Resources\Pages\LangBaseCreateRecord
{
    // Corretto! Il modello Patient ha HasTranslations
}
```

### Correzione Traduzione
```php
// ❌ PROBLEMA TROVATO
TextInput::make('name')->label('Nome del Paziente')

// ✅ CORREZIONE
TextInput::make('name')
// Traduzione in Modules/Patient/lang/it/filament.php:
// 'name' => 'Nome del Paziente'
```

## Checklist per Correzioni

### Prima di Correggere
- [ ] Ho compreso la causa dell'errore?
- [ ] Ho studiato la documentazione correlata?
- [ ] Ho identificato tutti i file con lo stesso problema?
- [ ] Ho pianificato l'ordine di priorità?
- [ ] **Il MODELLO ha `use HasTranslations`? Devo usare `LangBase*`!**

### Durante la Correzione
- [ ] Sto seguendo le convenzioni del progetto?
- [ ] Sto aggiornando la documentazione?
- [ ] Sto creando collegamenti bidirezionali?
- [ ] Sto considerando le implicazioni filosofiche?
- [ ] **Sto verificando se il MODELLO ha HasTranslations?**

### Dopo la Correzione
- [ ] Ho testato la correzione?
- [ ] Ho aggiornato tutti i file correlati?
- [ ] Ho documentato la soluzione?
- [ ] Ho aggiornato le regole per evitare errori futuri?

---

title: "development rules"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "development rules"
issues: []
discussions: []
**Nota**: Queste regole sono fondamentali per mantenere la qualità e la consistenza del progetto. Devono essere sempre seguite e aggiornate quando necessario.


<a id="laraxot-architecture-rules-a2b05bfb40"></a>

## Xot - laraxot-architecture-rules.md

Fonte `architecture/laraxot-architecture-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Xot - laraxot-architecture-rules.md"
module: Xot
bmad: true
status: active
~~~

</details>

# Laraxot Architecture Rules - Xot Module

## 🎯 Regole Fondamentali Laraxot

### 1. **MAI estendere direttamente classi Filament**
```php
// ❌ SBAGLIATO - Mai estendere direttamente
class MyPage extends ViewRecord
class MyPage extends CreateRecord
class MyPage extends EditRecord
class MyPage extends ListRecords
class MyPage extends Page

// ✅ CORRETTO - Sempre estendere XotBase
class MyPage extends XotBaseViewRecord
class MyPage extends XotBaseCreateRecord
class MyPage extends XotBaseEditRecord
class MyPage extends XotBaseListRecords
class MyPage extends XotBasePage
```

### 2. **Namespace Corretti per Estensioni**
```php
// ✅ CORRETTO
use Modules\Xot\Filament\Resources\Pages\XotBaseViewRecord;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
use Modules\Xot\Filament\Resources\Pages\XotBasePage;
use Modules\Xot\Filament\Widgets\XotBaseWidget;
use Modules\Xot\Filament\Resources\XotBaseResource;

// ❌ SBAGLIATO
use Filament\Resources\Pages\ViewRecord;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\EditRecord;
use Filament\Resources\Pages\ListRecords;
use Filament\Pages\Page;
use Filament\Widgets\Widget;
use Filament\Resources\Resource;
```

### 3. **Regole per XotBaseResource**
```php
// ✅ CORRETTO - XotBaseResource NON ha getTableColumns
class MyResource extends XotBaseResource
{
    protected static ?string $model = MyModel::class;

    public function getFormSchema(): array
    public function getFormSchema(): array
---
title: "laraxot architecture rules"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "laraxot architecture rules"
issues: []
discussions: []
    public function getFormSchema(): array
---
title: "laraxot architecture rules"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "laraxot architecture rules"
issues: []
discussions: []
    public function getFormSchema(): array
    {
        return [
            // Form components
        ];
    }

    // ❌ NON includere getTableColumns in XotBaseResource
    // public static function getTableColumns(): array
}

// ✅ CORRETTO - Per tabelle usare TableWidget separato
class MyTableWidget extends XotBaseWidget
{
    public function getTableColumns(): array
    {
        return [
            // Table columns
        ];
    }
}
```

### 4. **Regole per XotBasePage**
```php
// ✅ CORRETTO - XotBasePage NON ha proprietà di navigazione
class MyPage extends XotBasePage
{
    // ❌ NON includere queste proprietà
    // protected static ?string $navigationIcon;
    // protected static ?string $title;
    // protected static ?string $navigationLabel;

    public function getFormSchema(): array
    {
        return [
            // Form components
        ];
    }
}
```

### 5. **Sistema di Traduzioni**
```php
// ❌ SBAGLIATO - Non usare label/placeholder/tooltip espliciti
TextInput::make('name')
    ->label('Nome')
    ->placeholder('Inserisci nome')
    ->tooltip('Nome del record')

// ✅ CORRETTO - Usare file di traduzione
TextInput::make('name')
    // LangServiceProvider gestisce automaticamente le traduzioni
```

### 6. **Deprecated Components**
```php
// ❌ SBAGLIATO - BadgeColumn deprecated
BadgeColumn::make('status')

// ✅ CORRETTO - Usare TextColumn con badge()
TextColumn::make('status')
    ->badge()
    ->color(fn (string $state): string => match ($state) {
        'active' => 'success',
        'inactive' => 'danger',
        default => 'gray',
    })
```

### 7. **Actions invece di Services**
```php
// ❌ SBAGLIATO - Non usare services
class MyService
{
    public function doSomething()
    {
        // Service logic
    }
}

// ✅ CORRETTO - Usare Spatie Queueable Actions
use Spatie\QueueableAction\QueueableAction;

class MyAction
{
    use QueueableAction;

    public function execute()
    {
        // Action logic
    }
}
```

## 🏗️ Struttura Implementazione Corretta

### 1. **ViewRecord Page**
```php
<?php

declare(strict_types=1);

namespace Modules\<nome progetto>\Filament\Resources\SurveyPdfResource\Resources\QuestionCharts\Pages;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Modules\Xot\Filament\Resources\Pages\XotBaseViewRecord;
use Modules\<nome progetto>\Filament\Resources\SurveyPdfResource\Resources\QuestionCharts\QuestionChartResource;

class ViewQuestionChart extends XotBaseViewRecord
{
    protected static string $resource = QuestionChartResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('edit')
                ->icon('heroicon-o-pencil')
                ->url(fn () => static::getResource()::getUrl('edit', ['record' => $this->record])),

            Action::make('generate')
                ->icon('heroicon-o-chart-bar')
                ->action('generateChart'),

            DeleteAction::make()
                ->requiresConfirmation(),
        ];
    }

    protected function getInfolistSchema(): array
    {
        return [
            // Infolist components
        ];
    }

    public function generateChart(): void
    {
        // Action logic
    }
}
```

### 2. **Widget Implementation**
```php
<?php

declare(strict_types=1);

namespace Modules\<nome progetto>\Filament\Widgets;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Modules\Xot\Filament\Widgets\XotBaseWidget;

class QuestionChartFilterWidget extends XotBaseWidget
{
    protected static ?string $heading = 'Filter Options';
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 1;

    public ?string $dateFrom = null;
    public ?string $dateTo = null;
    public ?string $answerFilter = null;

    public function getFormSchema(): array
    {
        return [
            DatePicker::make('dateFrom')
                ->live()
                ->afterStateUpdated(fn () => $this->updateFilters()),

            DatePicker::make('dateTo')
                ->live()
                ->afterStateUpdated(fn () => $this->updateFilters()),

            Select::make('answerFilter')
                ->options([
                    'all' => 'All Answers',
                    'answered' => 'Answered Only',
                    'not_answered' => 'Not Answered',
                ])
                ->default('all')
                ->live()
                ->afterStateUpdated(fn () => $this->updateFilters()),
        ];
    }

    public function updateFilters(): void
    {
        $this->dispatch('filters-updated', [
            'dateFrom' => $this->dateFrom,
            'dateTo' => $this->dateTo,
            'answerFilter' => $this->answerFilter,
        ]);
    }
}
```

### 3. **Resource Implementation**
```php
<?php

declare(strict_types=1);

namespace Modules\<nome progetto>\Filament\Resources;

use Modules\Xot\Filament\Resources\XotBaseResource;
use Modules\<nome progetto>\Models\QuestionChart;

class QuestionChartResource extends XotBaseResource
{
    protected static ?string $model = QuestionChart::class;

    public function getFormSchema(): array
    public function getFormSchema(): array
---
    public function getFormSchema(): array
---
    public function getFormSchema(): array
    {
        return [
            // Form components
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuestionCharts::route('/'),
            'create' => Pages\CreateQuestionChart::route('/create'),
            'edit' => Pages\EditQuestionChart::route('/{record}/edit'),
            'view' => Pages\ViewQuestionChart::route('/{record}'),
        ];
    }
}
```

## 📋 Checklist Implementazione

### ✅ Prima di Implementare
- [ ] Verificare che estenda classe XotBase corretta
- [ ] Controllare namespace corretto
- [ ] Rimuovere proprietà di navigazione se XotBasePage
- [ ] Non includere getTableColumns in XotBaseResource
- [ ] Usare file di traduzione invece di label espliciti
- [ ] Usare TextColumn con badge() invece di BadgeColumn
- [ ] Usare Actions invece di Services

### ✅ Durante Implementazione
- [ ] Seguire convenzioni naming
- [ ] Implementare metodi obbligatori
- [ ] Usare type hints corretti
- [ ] Documentare PHPDoc
- [ ] Testare funzionalità

### ✅ Dopo Implementazione
- [ ] Verificare PHPStan livello 10
- [ ] Controllare conformità PSR-12
- [ ] Aggiornare documentazione
- [ ] Testare integrazione

## 🚫 Anti-Patterns da Evitare

### 1. **Estensioni Dirette Filament**
```php
// ❌ MAI FARE
class MyPage extends ViewRecord
class MyWidget extends Widget
class MyResource extends Resource
```

### 2. **Proprietà di Navigazione in XotBasePage**
```php
// ❌ MAI FARE
class MyPage extends XotBasePage
{
    protected static ?string $navigationIcon;
    protected static ?string $title;
    protected static ?string $navigationLabel;
}
```

### 3. **getTableColumns in XotBaseResource**
```php
// ❌ MAI FARE
class MyResource extends XotBaseResource
{
    public static function getTableColumns(): array
    {
        // Non appartiene a XotBaseResource
    }
}
```

### 4. **Label Espliciti**
```php
// ❌ MAI FARE
TextInput::make('name')
    ->label('Nome')
    ->placeholder('Inserisci nome')
```

### 5. **BadgeColumn Deprecated**
```php
// ❌ MAI FARE
BadgeColumn::make('status')
```

## 📚 Riferimenti

- [XotBasePage Implementation](./xotbasepage_implementation.md)
- [XotBaseWidget Implementation](./xotbasewidget_implementation.md)
- [XotBaseResource Implementation](./xotbaseresource_implementation.md)
- [Translation System](./translation_system.md)
- [Spatie Queueable Actions](https://github.com/spatie/laravel-queueable-action)

Queste regole garantiscono coerenza con l'architettura Laraxot e compatibilità con Filament 4.


<a id="laraxot-architecture-2268ed6673"></a>

## Xot - laraxot-architecture.md

Fonte `architecture/laraxot-architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Xot - laraxot-architecture.md"
module: Xot
bmad: true
status: active
~~~

</details>

# Laraxot Architecture: Philosophy, Religion, Politics, and Zen

## Core Philosophy (Filosofia)

Laraxot is built on the **DRY (Don't Repeat Yourself)** and **KISS (Keep It Simple, Stupid)** principles. The architecture emphasizes:

1. **Modularity**: Everything is organized into modules using the `nwidart/laravel-modules` package
2. **Inheritance Chain**: Clear inheritance pattern that maintains consistency across the application
3. **Convention over Configuration**: Predefined patterns and structures that reduce decision-making
4. **Single Responsibility**: Each component has a single, well-defined purpose

## Religion (Religione)

The architectural religion of Laraxot follows these sacred principles:

### 1. BaseModel Pattern (Sacred Inheritance Chain)
```
Model → Module BaseModel → XotBaseModel → Laravel Model
```
- Every module must have its own `BaseModel` that extends `XotBaseModel`
- Never extend `XotBaseModel` directly from a module model
- This pattern ensures consistent behavior while allowing module-specific customizations

### 2. Action Pattern (Sacred Business Logic Container)
- All business logic is encapsulated in single-purpose action classes
- Actions are located in `Modules/{ModuleName}/app/Actions/`
- Actions use the queueable pattern when needed
- Example: `GetModelTypeByModelAction`, `GeneratePdfAction`

### 3. Filament Integration (Sacred Admin Framework)
- All admin panels use Filament PHP
- Resources extend `XotBaseResource`
- Pages extend appropriate Xot base classes
- Widgets extend `XotBaseWidget`

## Politics (Politica)

### Module System Governance
- Each module is independent with its own namespace, routes, and services
- Modules can be enabled/disabled via `modules_statuses.json`
- Module ServiceProviders must extend `XotBaseServiceProvider`
- Module structure follows strict conventions

### Security and Access Control
- Authentication handled by the User module
- Authorization via Spatie permissions
- Multi-tenancy support built into the architecture
- Passport API tokens for API access

## Zen (Zen)

### The "Vestito" Philosophy (Theme as Clothing)
- Themes are like clothes ("vestito" in Italian) - they cover the application but don't change its core functionality
- Themes provide only visual presentation
- Business logic remains in modules
- Themes can be changed without affecting core functionality

### The Action-Oriented Mindset
- Every operation is an action
- Actions are pure and testable
- Actions can be queued for performance
- Actions maintain separation of concerns

## Architecture Patterns

### 1. BaseModel Inheritance Chain
```php
// Xot module provides the foundation
abstract class XotBaseModel extends Model { ... }

// Each module extends with its own base
abstract class BaseModel extends XotBaseModel {
    // Module-specific functionality
}

// Actual models extend the module's base
class SurveyPdf extends BaseModel { ... }
```

### 2. Service Provider Architecture
```php
// Base service provider handles common registration
abstract class XotBaseServiceProvider extends ServiceProvider { ... }

// Module service providers extend the base
class ModuleServiceProvider extends XotBaseServiceProvider { ... }
```

### 3. Filament Resource Pattern
```php
// Base resource with common functionality
abstract class XotBaseResource extends FilamentResource { ... }

// Module resources extend the base
class SurveyPdfResource extends XotBaseResource { ... }
```

## Core Components

### Xot Module - The Engine
- **50+ base classes** providing foundational functionality
- **20+ service providers** managing system components
- **15+ traits** offering reusable behavior patterns

### Actions System
- Located in `Modules/Xot/app/Actions/`
- Organized by functionality (Model, File, Export, etc.)
- Queueable for performance optimization
- Single responsibility principle implementation

### Service Provider Chain
1. `XotBaseServiceProvider` - Core registration logic
2. Module-specific provider - Extends base with module needs
3. Auto-registration of views, translations, components

### Model Contract System
- Interface-based contracts ensure consistency
- `ModelContract` defines common model behavior
- Type safety through contracts and interfaces

## Critical Rules and Restrictions

1. **Never use `property_exists()` on Eloquent models** - Use `hasAttribute()`, `isFillable()`, or `Schema::hasColumn()`
2. **Always extend module-specific BaseModel** - Never extend XotBaseModel directly
3. **Use Actions for business logic** - No business logic in controllers or models
4. **Theme as "Vestito"** - Themes only for presentation, not business logic
5. **Filament-first approach** - Admin functionality through Filament, not custom controllers

## Migration Philosophy
- One migration per table per module
- Use `tableUpdate()` for subsequent changes
- Check for column existence before adding (`hasColumn()`, `hasIndex()`)
- Multiple migrations for same table in same module is violation

## The Laraxot Way of Thinking

Laraxot is not just a framework but a **way of thinking** about application development:

- **Consistency over Flexibility**: Strict conventions ensure consistency
- **Modularity over Monolith**: Everything is a module
- **Actions over Controllers**: Business logic in actions, not controllers
- **Inheritance over Composition**: Clear inheritance chains for maintainability
- **Type Safety over Speed**: Strong typing for long-term maintainability

This architecture creates a harmonious system where all components work together in a predictable, maintainable way.


<a id="queueable-actions-16a9d37419"></a>

## Queueable Actions come boundary applicativo

Fonte `architecture/queueable-actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Queueable Actions come boundary applicativo"
type: architecture
status: active
module: Xot
tags: [architecture, queueable-actions, jobs, services, bmad]
updated: 2026-10-23
qmd: "queueable actions xot"
~~~

</details>

# Queueable Actions

## Decisione

I moduli non creano `app/Jobs/`, `app/Services/` o il refuso `app/Servces/`.
Il comportamento applicativo vive in `app/Actions/` e usa
`Spatie\QueueableAction\QueueableAction`. L'esecuzione sincrona usa
`execute(...)`; l'esecuzione asincrona usa `ActionJob` o
`$action->onQueue()->execute(...)`.

## Perché

Una sola astrazione mantiene insieme contratto, esecuzione sincrona, coda,
serializzazione dei modelli, middleware, retry e test. Un Job separato che
chiama un Service o un'Action crea invece un wrapper duplicato: nasconde il
contratto reale, moltiplica i punti di dispatch e rende divergenti le vie sync
e async.

La coda è un dettaglio di esecuzione dell'Action, non una cartella di dominio.
Il nome della classe descrive quindi il comportamento (`GeocodeTicketAddressAction`),
mentre `ActionJob` fornisce il trasporto Laravel quando serve.

Gli oggetti dati seguono la stessa regola di ownership: i DTO e gli oggetti di
trasporto vivono in `app/Datas/`, con namespace `Modules\\<Module>\\Datas`.
Le varianti `app/Data/` e `app/DTOs/` sono vietate perché duplicano il confine
e rendono ambiguo il percorso canonico per autoload, documentazione e strumenti.

## Regole operative

- ogni Action tipizza `execute()` e usa il trait QueueableAction;
- per batch usare `new ActionJob(app(Action::class), [$parameter])`;
- aggiornare caller, scheduler, test e docs nella stessa modifica;
- non lasciare alias di compatibilità in `app/Jobs` o `app/Services`;
- non usare un Service per logica che può essere un'Action; estrarre un helper
  solo se non rappresenta un caso d'uso applicativo.

Questa decisione vale per moduli e temi: il tema consuma Actions del modulo
owner e non ricrea Jobs/Services nella propria app.


<a id="readme-448404b69d"></a>

## Xot - readme.md

Fonte `architecture/readme.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Xot - readme.md"
module: Xot
bmad: true
status: active
type: index
updated: 2026-10-09
tags: [docs, xot, architecture]
qmd: "architettura xot xot"
~~~

</details>

# Architettura Xot

## Classi Base

### XotBaseModel

Modello base per tutti i moduli.

```php
namespace Modules\Xot\Models;

abstract class XotBaseModel extends Model
{
    use Updater;

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
```

### XotBaseMigration

Migrazioni anonime standardizzate.

```php
return new class() extends XotBaseMigration {
    protected string $table_name = 'example';

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();
            $table->timestamps();
        });
    }
};
```

## Collegamenti

- [Xot Principale](domain-01.md)
- [Filament](../../filament)


<a id="struttura-percorsi-f59c1e3609"></a>

## Struttura dei percorsi nel progetto  nome progetto

Fonte `architecture/struttura-percorsi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Struttura dei percorsi nel progetto <nome progetto>"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot, architecture]
qmd: "struttura dei percorsi nel progetto <nome progetto> xot"
~~~

</details>

# Struttura dei percorsi nel progetto <nome progetto>

## Regola fondamentale

**Tutti i percorsi assoluti nel progetto <nome progetto> DEVONO includere il segmento `laravel/` dopo `base_<nome progetto>/`.**

Questa regola è **ASSOLUTA** e non ammette eccezioni.

## Anatomia di un percorso corretto

```
{componente}/{resto-del-percorso}
                         ↑        ↑
                     progetto  segmento
                    principale OBBLIGATORIO
```

## Percorsi corretti vs. percorsi errati

### ✅ Percorsi CORRETTI

```
app/Models/User.php
Modules/Patient/Models/Doctor.php
Themes/One/resources/views/layouts/app.blade.php
resources/lang/it/validation.php
vendor/laravel/framework/...
```

### ❌ Percorsi ERRATI

```
app/Models/User.php
Modules/Patient/Models/Doctor.php
Themes/One/resources/views/layouts/app.blade.php
resources/lang/it/validation.php
vendor/laravel/framework/...
```

## Struttura completa del progetto

```

├── .cursor/                            # Configurazioni editor
├── .windsurf/                          # Configurazioni di sistema
├── docs/                               # Documentazione generale
└── laravel/                            # ⭐️ APPLICAZIONE LARAVEL
    ├── app/                            # Core application
    │   ├── Console/
    │   ├── Exceptions/
    │   ├── Http/
    │   ├── Models/
    │   ├── Providers/
    │   └── View/
    ├── bootstrap/                      # Bootstrap files
    ├── config/                         # Configurazioni
    ├── database/                       # Migrations, factories, seeders
    ├── Modules/                        # ⭐️ MODULI DEL PROGETTO
    │   ├── Core/
    │   ├── Patient/
    │   ├── UI/
    │   ├── User/
    │   ├── Xot/
    │   └── ...
    ├── public/                         # Public assets
    ├── resources/                      # Views, assets, lang
    ├── routes/                         # Routes
    ├── storage/                        # Storage
    ├── Themes/                         # ⭐️ TEMI DEL PROGETTO
    │   └── One/
    └── vendor/                         # Dependencies
```

## Importanza della regola

Il rispetto di questa struttura è fondamentale per:

1. **Consistenza**: Garantisce uniformità nei riferimenti ai file
2. **Chiarezza**: Rende evidente la separazione tra l'app Laravel e il resto
3. **Deployment**: Facilita le operazioni di deploy e aggiornamento
4. **Modularità**: Supporta la struttura modulare del progetto
5. **Compatibilità**: Mantiene la compatibilità con tool e script

## Rilevamento errori nei percorsi

Prima di ogni commit, eseguire questi comandi per verificare la presenza di percorsi errati:

```bash

# Verifica percorsi errati
grep -r "app" --include="*.php" laravel
grep -r "Modules" --include="*.php" laravel
grep -r "Themes" --include="*.php" laravel
grep -r "resources" --include="*.php" laravel
```

## Correzzione automatica (opzionale)

Se si trovano percorsi errati, è possibile correggerli automaticamente con:

```bash

# Correzione automatica (uso con cautela)
find laravel -type f -name "*.php" -exec sed -i 's|app|app|g' {} \;
find laravel -type f -name "*.php" -exec sed -i 's|Modules|Modules|g' {} \;
find laravel -type f -name "*.php" -exec sed -i 's|Themes|Themes|g' {} \;
```

## Riferimenti correlati

- [Struttura del progetto](modules/xot/project_docs/architecture/struttura-progetto.md)
- [Regole di namespace](modules/xot/project_docs/standards/namespace-conventions.md)
- [Autoloading](modules/xot/project_docs/standards/psr4-compliance.md)


<a id="translation-structure-expanded-999d11a904"></a>

## Struttura Traduzioni Espansa - Modulo Xot

Fonte `architecture/translation-structure-expanded.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Struttura Traduzioni Espansa - Modulo Xot"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot, architecture]
qmd: "struttura traduzioni espansa - modulo xot xot"
~~~

</details>

# Struttura Traduzioni Espansa - Modulo Xot

## Scopo
Implementazione della struttura espansa per le traduzioni del modulo Xot, seguendo i principi DRY/KISS e le regole del progetto <nome progetto>.

## Problema Identificato
Il file di traduzione spagnolo `/lang/es/labels.php` contiene alcune strutture che potrebbero beneficiare della struttura espansa, specialmente per campi geografici come "province".

### File Analizzato
- `/lang/es/labels.php` - File di etichette generali in spagnolo

## Struttura Espansa per Campi Geografici

### Campo "province" - Implementazione Multilingua

#### Italiano (Riferimento)
```php
'province' => [
    'label' => 'Provincia',
    'tooltip' => 'Seleziona la provincia',
    'helper_text' => 'Divisione amministrativa in cui si trova la città',
    'description' => 'Provincia, stato o regione amministrativa',
    'icon' => 'heroicon-o-map',
    'color' => 'secondary',
    'placeholder' => 'es. Milano, Roma, Napoli',
    'validation' => [
        'required' => 'La provincia è obbligatoria',
        'invalid' => 'Nome provincia non valido',
    ],
],
```

#### Inglese
```php
'province' => [
    'label' => 'Province',
    'tooltip' => 'Select the province or state',
    'helper_text' => 'Administrative division where the city is located',
    'description' => 'Province, state, or administrative region',
    'icon' => 'heroicon-o-map',
    'color' => 'secondary',
    'placeholder' => 'e.g. California, Ontario, Bavaria',
    'validation' => [
        'required' => 'Province is required',
        'invalid' => 'Invalid province name',
    ],
],
```

#### Tedesco
```php
'province' => [
    'label' => 'Bundesland',
    'tooltip' => 'Wählen Sie das Bundesland oder den Staat aus',
    'helper_text' => 'Verwaltungseinheit, in der sich die Stadt befindet',
    'description' => 'Bundesland, Staat oder Verwaltungsregion',
    'icon' => 'heroicon-o-map',
    'color' => 'secondary',
    'placeholder' => 'z.B. Bayern, Nordrhein-Westfalen, Berlin',
    'validation' => [
        'required' => 'Bundesland ist erforderlich',
        'invalid' => 'Ungültiger Bundeslandname',
    ],
],
```

#### Spagnolo (Corretto)
```php
'province' => [
    'label' => 'Provincia',
    'tooltip' => 'Selecciona la provincia o comunidad autónoma',
    'helper_text' => 'División administrativa donde se encuentra la ciudad',
    'description' => 'Provincia, comunidad autónoma o región administrativa',
    'icon' => 'heroicon-o-map',
    'color' => 'secondary',
    'placeholder' => 'ej. Madrid, Cataluña, Andalucía',
    'validation' => [
        'required' => 'La provincia es obligatoria',
        'invalid' => 'Nombre de provincia no válido',
    ],
],
```

## Terminologia Geografica Spagnola

### Divisioni Amministrative
| Termine | Spagnolo | Contesto |
|---------|----------|----------|
| Provincia | Provincia | Divisione amministrativa standard |
| Comunidad Autónoma | Comunidad Autónoma | Regione autonoma spagnola |
| Estado | Estado | Stato (per paesi federali) |
| Región | Región | Regione geografica |
| Territorio | Territorio | Territorio (es. Canada) |

### Esempi Specifici
- **Spagna**: Madrid, Cataluña, Andalucía, País Vasco
- **Messico**: Jalisco, Nuevo León, Yucatán
- **Argentina**: Buenos Aires, Córdoba, Santa Fe
- **Colombia**: Antioquia, Cundinamarca, Valle del Cauca

## Implementazione nel Modulo Xot

### File Corrente: `lang/es/labels.php`
Il file attuale contiene principalmente etichette generali per l'interfaccia amministrativa. La struttura espansa può essere implementata per:

1. **Campi geografici** nelle sezioni di configurazione
2. **Etichette di form** per registrazione utenti
3. **Terminologia amministrativa** per gestione territori

### Sezioni da Espandere
```php
'geography' => [
    'province' => [
        'label' => 'Provincia',
        'tooltip' => 'Selecciona la provincia o comunidad autónoma',
        'helper_text' => 'División administrativa donde se encuentra la ciudad',
        'description' => 'Provincia, comunidad autónoma o región administrativa',
        'icon' => 'heroicon-o-map',
        'color' => 'secondary',
        'placeholder' => 'ej. Madrid, Cataluña, Andalucía',
    ],
    'territories' => [
        'canada' => [
            'label' => 'Provincias y Territorios de Canadá',
            'tooltip' => 'Lista completa de divisiones administrativas canadienses',
            'helper_text' => 'Incluye provincias y territorios del sistema federal canadiense',
            'description' => 'Listado completo de las provincias y territorios de Canadá',
            'icon' => 'heroicon-o-globe-americas',
            'color' => 'info',
        ],
    ],
],
```

## Principi DRY/KISS Applicati

### DRY (Don't Repeat Yourself)
- **Template standardizzato** per tutti i campi geografici
- **Terminologia coerente** tra moduli correlati
- **Struttura riutilizzabile** per nuove lingue

### KISS (Keep It Simple, Stupid)
- **Naming intuitivo** per sviluppatori spagnoli
- **Esempi pratici** per ogni campo
- **Documentazione chiara** per ogni elemento

## Benefici per il Modulo Xot

### Amministrazione Sistema
- **Interfaccia multilingua** completa
- **Terminologia precisa** per configurazioni
- **Accessibilità migliorata** con tooltip e descrizioni

### Sviluppatori
- **Template riutilizzabili** per nuove funzionalità
- **Documentazione completa** per ogni campo
- **Manutenzione semplificata** con struttura standard

## Collegamenti Bidirezionali

### Documentazione Root
- [Struttura Traduzioni Espansa](/project_docs/translation-structure-expanded.md)
- [Principi DRY/KISS](/project_docs/dry-kiss-principles.md)

### Documentazione Moduli Correlati
- [Geo Module Translations](/Modules/Geo/project_docs/translation-structure-expanded.md)
- [User Module Translations](/Modules/User/project_docs/translation-guidelines.md)

### File di Implementazione
- `lang/es/labels.php` - Etichette generali spagnole
- `lang/it/labels.php` - Template italiano (riferimento)
- `lang/en/labels.php` - Template inglese

## Roadmap Implementazione

### Fase 1: Analisi Completata ✅
- [x] Documentazione struttura espansa
- [x] Analisi file spagnolo esistente
- [x] Identificazione aree di miglioramento

### Fase 2: Implementazione Struttura Espansa
- [ ] Aggiunta sezione geografia con struttura espansa
- [ ] Implementazione tooltip, helper_text, description
- [ ] Standardizzazione icone e colori

### Fase 3: Validazione e Test
- [ ] Test funzionalità con nuova struttura
- [ ] Controllo coerenza terminologica
- [ ] Validazione accessibilità

---

**Stato**: Documentazione completata, implementazione in corso
**Priorità**: Media (file già corretto linguisticamente)
**Responsabile**: Sistema automatico DRY/KISS
**Data**: 2025-08-08


<a id="xotbasemanagerelatedrecords-convention-over-configuration-br-ff5ce9a427"></a>

## Convenzione e delega: due decisioni separate

Fonte `architecture/xotbasemanagerelatedrecords-convention-over-configuration-brainstorm.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "xotbasemanagerelatedrecords convention over configuration brainstorm"
issues: []
discussions: []
title: "Convenzione e delega: due decisioni separate"
type: architecture
status: discussion
implementation_status: needs-followup
created: 2026-09-11
updated: 2026-09-11
tags: [bmad, second-brain, filament, dry, kiss]
~~~

</details>

# Convenzione e delega: due decisioni separate

Direzione aggiornata: riusare form(Schema) e table(Table) della Resource correlata. La precedente proposta di centralizzare solo getFormSchema/getTableColumns è insufficiente come architettura finale richiesta dall'utente. Non viene riproposta nei trait globali.

**Risoluzione** significa scegliere la Resource corretta. **Delega** significa applicarne l'intera configurazione. Una selezione automatica sbagliata non diventa corretta perché la delega è completa; viceversa una selezione esplicita può restare DRY usando i resolver Xot della Resource scelta.

Il censimento testuale corrente trova 9 dichiarazioni dirette: 8 pagine applicative e 1 fixture. Non equivale a 8 pagine registrate, montabili o convertibili. Le precedenti percentuali su 7/8 pagine mescolavano registrazione, riuso parziale e presunta sicurezza: sono ritirate come guida alla nuova architettura.

| Consumer applicativo censito | Punto da verificare nella futura migrazione |
|---|---|
| ManageContacts | Resource Contact distinta da owner SurveyPdf; import/associate contestuali |
| ManagePdfStyle | Configurazione condivisa e relazione specifica |
| ManageQuestionCharts | Resource annidata esplicita e possibili alternative per il medesimo modello |
| ManageNotifyThemes | Registrazione e routing cross-pannello |
| ManageMailTemplates | Eccezione di routing documentata nel sorgente; modali e azioni locali |
| ManageCharts | Comportamento di associazione e disponibilità nel pannello |
| ManageSurveyPdfQuestionCharts | Verificare registrazione e necessità prima di pianificare migrazione |
| ManageRolePermissions | Pivot e azioni specifiche |

La presenza del modello in un modulo diverso non prova da sola che debba restare manuale per sempre. La selezione esplicita della Resource UI è possibile da valutare; abilitarne automaticamente le rotte tramite relatedResource è una decisione ulteriore. Le verifiche tinker riportate nelle prime stesure non sono state rieseguite in questa revisione: non sono dichiarate validazione runtime corrente.

[Contratto canonico A/B](xotbasemanagerelatedrecords-form-table-delegation-feasibility.md), [rimozione trait](xotbasemanagerelatedrecords-remove-traits-addendum.md), [story di ricognizione](../stories/11.1.manage-related-records-convention-over-configuration.story.md). Nessun fallback silenzioso a schema vuoto proposto come soluzione generale.

**Aggiornamento 2026-09-11 (piu' tardi)**: il link "story di ricognizione"
sopra e' rotto (il file con prefisso `11.1.` non esiste in `stories/`).
Proposta corrente, non implementata: [XotBaseManageRelatedRecords.php.md](../app/Filament/Resources/Pages/XotBaseManageRelatedRecords.php.md),
sezioni "quinta direzione". Story reale: [xotbasemanagerelatedrecords-convention-over-configuration.story.md](../stories/xotbasemanagerelatedrecords-convention-over-configuration.story.md).

**ERRORE CRITICO TROVATO (2026-09-11)**: GetRelatedResourceClassAction fallisce
con "Nessuna Resource correlata risolvibile per ManageContacts". Probabile
causa: ambiguità tra le due ContactResource (Quaeris e Notify) o mancanza
di form/table class. Analisi completa in
[XotBaseManageRelatedRecords.php.md](../app/Filament/Resources/Pages/XotBaseManageRelatedRecords.php.md)
sezione "ERRORE CRITICO TROVATO". Story riaperta come 'needs-followup'.


<a id="architecture-best-practices-6f3c1f8cc9"></a>

## architecture best practices

Fonte `architecture-best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "architecture best practices"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "architecture best practices xot"
~~~

</details>

## Convenzioni di naming per le azioni (Actions)

Per tutte le azioni che operano su chiavi di aggregazione specifiche (es. stabi, valutatore_id, ecc.), si raccomanda l'uso esplicito del suffisso `By<Chiave>` nel nome della classe. Esempio:
- `UpdateRestiPondByValutatoreIdAction` (corretto)
- `UpdateRestiPondValutatoreIdAction` (da evitare)

Questa convenzione migliora la leggibilità e la chiarezza del codice, rendendo immediatamente evidente la logica di aggregazione utilizzata.

**Collegamento bidirezionale:**
- [Motivazione e applicazione nel modulo Performance](../../Performance/project_docs/azioni_organizzativa.md)

## Memo e regole operative permanenti (per tutti i moduli che seguono Xot)

### 🚨 REGOLA CRITICA FONDAMENTALE: Estensione Classi XotBase

**MAI ESTENDERE CLASSI FILAMENT DIRETTAMENTE - SEMPRE USARE XOTBASE***

❌ **VIETATO**:
```php
class Dashboard extends Filament\Pages\Dashboard
class MyResource extends Filament\Resources\Resource
class MyWidget extends Filament\Widgets\Widget
class MyPage extends Filament\Pages\Page
```

✅ **OBBLIGATORIO**:
```php
class Dashboard extends Modules\Xot\Filament\Pages\XotBaseDashboard
class MyResource extends Modules\Xot\Filament\Resources\XotBaseResource
class MyWidget extends Modules\Xot\Filament\Widgets\XotBaseWidget
class MyPage extends Modules\Xot\Filament\Pages\XotBasePage
class AdminPanelProvider extends Modules\Xot\Providers\Filament\XotBasePanelProvider
```

**MOTIVAZIONE**: Le classi XotBase replicano la struttura Filament originale ma forniscono funzionalità aggiuntive specifiche del progetto, garantiscono consistenza tra moduli e permettono modifiche centralizzate.

**QUESTA REGOLA HA PRIORITÀ ASSOLUTA SU QUALSIASI ALTRA CONSIDERAZIONE!**

### Altre Regole Operative

- **Un solo model per ogni concetto aggregato**: per ogni tipo di aggregazione (es. valutatore_id, stabi, ecc.), deve esistere un solo model, con nome e tabella coerenti e documentati. Usare sempre `BaseModel` come classe base.
- **Un solo file per ogni azione di aggregazione**: mantenere solo la versione con il suffisso `By<Chiave>` (es. `ByValutatoreId`, `ByStabi`) per chiarezza, coerenza e ricerca.
- **Tutte le azioni e i model devono essere documentati** e collegati alle regole generali del progetto (vedi root docs e docs di ogni modulo).
- **Le duplicazioni vanno eliminate**: ogni refactoring deve essere documentato con motivazione e percorso nella sezione dedicata.
- **Tipizzazione rigorosa**: tutto il codice deve essere conforme a phpstan livello 10.
- **Collegamenti rapidi**:
  - [Documentazione generale e convenzioni di progetto](../../../../project_docs/coding-standards.md)
  - [Esempio e memo nel modulo Performance](../../Performance/project_docs/azioni_organizzativa.md#memo-e-regole-operative-permanenti-per-evitare-perdita-di-tempo-e-memoria)

> **Nota**: Consulta sempre questa sezione prima di aggiungere nuovi model o azioni di aggregazione in qualsiasi modulo che si rifà alle regole Xot. In caso di dubbio, aggiorna prima la documentazione e confronta con le regole generali.


<a id="architecture-violations-and-fixes-e4e01d4eb6"></a>

## Violazioni Architetturali e Correzioni - Pattern XotData

Fonte `architecture-violations-and-fixes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Violazioni Architetturali e Correzioni - Pattern XotData"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "violazioni architetturali e correzioni - pattern xotdata xot"
~~~

</details>

# Violazioni Architetturali e Correzioni - Pattern XotData

## 🚨 **Violazioni Architetturali Critiche**

### **Problema Identificato: Import Diretti tra Moduli**

Durante lo sviluppo è stata identificata una **violazione architetturale critica** nel `LoginTest.php` del modulo Cms:

```php
// ❌ VIOLAZIONE CRITICA
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\User;
use Modules\<nome progetto>\Models\User;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\User;

```php
// ❌ VIOLAZIONE CRITICA
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\User;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\User;

/** @var User $user */
$user = User::factory()->create([...]);
```

### **Perché è un Errore Grave**

1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce  → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
2. **Configurabilità Persa**: La classe User è **dinamica** e configurabile
3. **Multi-tenancy Rotta**: XotData supporta tenant con User diverse
4. **Pattern Ignorato**: XotData è il **core** dell'architettura Laraxot

## ✅ **Pattern Corretto: XotData Architecture**

### **Principio Fondamentale**
> **"Non fare mai riferimento diretto alla classe specifica di implementazione dell'utente"**

### **Implementazione Corretta**
```php
// ✅ ARCHITETTURA CORRETTA
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;

// Risoluzione dinamica
$userClass = XotData::make()->getUserClass();

// Creazione tramite factory dinamica
/** @var UserContract */
$user = $userClass::factory()->create($attributes);
```

## 🏗️ **Architettura XotData Spiegata**

### **1. Configurabilità del Sistema**
```php
// config/auth.php
'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
        'model' => \Modules\<nome modulo>\Models\User::class, // CONFIGURABILE!
    ],
],
```

### **2. Risoluzione Dinamica XotData**
```php
public function getUserClass(): string
{
    $class = config('auth.providers.users.model');

    // Validazioni automatiche
    Assert::stringNotEmpty($class, 'check config auth');
    Assert::classExists($class, '['.$class.'] check config auth');
    Assert::implementsInterface($class, UserContract::class, '...');
    Assert::isAOf($class, Model::class, '...');

    return $class;
}
```

### **3. Multi-Tenancy e Tipi Utente**
```php
// Supporta diversi tipi di utente per progetto
$patientClass = XotData::make()->getUserClassByType('patient');
$doctorClass = XotData::make()->getUserClassByType('doctor');
$adminClass = XotData::make()->getUserClassByType('admin');
```

### **4. Contracts per Type Safety**
```php
// UserContract garantisce interfaccia comune
interface UserContract
{
    public function getKey();
    public function getAuthIdentifierName();
    public function getAuthIdentifier();
    // ... altri metodi essenziali
}
```

## 📋 **Regole di Implementazione**

### **Regola 1: Risoluzione Dinamica**
```php
// ✅ SEMPRE così
$userClass = XotData::make()->getUserClass();

// ❌ MAI così
use Modules\SpecificModule\Models\User;
```

### **Regola 2: Type Hints con Contracts**
```php
// ✅ SEMPRE UserContract
public function processUser(UserContract $user): void

// ❌ MAI implementazione specifica
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome progetto>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome progetto>\Models\User $user): void
public function processUser(\Modules\<nome progetto>\Models\User $user): void
public function processUser(\Modules\<nome progetto>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome progetto>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome progetto>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome progetto>\Models\User $user): void
public function processUser(\Modules\<nome progetto>\Models\User $user): void
public function processUser(\Modules\<nome progetto>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome progetto>\Models\User $user): void
public function processUser(\Modules\<nome progetto>\Models\User $user): void
public function processUser(\Modules\<nome progetto>\Models\User $user): void
public function processUser(\Modules\<nome progetto>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome progetto>\Models\User $user): void
public function processUser(\Modules\<nome progetto>\Models\User $user): void
public function processUser(\Modules\<nome progetto>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome progetto>\Models\User $user): void
public function processUser(\Modules\<nome progetto>\Models\User $user): void
public function processUser(\Modules\<nome progetto>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
public function processUser(\Modules\<nome modulo>\Models\User $user): void
```

### **Regola 3: Factory tramite XotData**
```php
// ✅ Factory dinamica
$userClass = XotData::make()->getUserClass();
$user = $userClass::factory()->create($attributes);

// ❌ Factory hardcoded
$user = User::factory()->create($attributes);
```

### **Regola 4: Safe Casting per Eloquent**
```php
// ✅ Cast sicuro per metodi Model
if ($user instanceof \Illuminate\Database\Eloquent\Model) {
    $user->refresh();
    $user->save();
}

// ❌ Chiamata diretta su Contract
$user->refresh(); // Error: UserContract non ha refresh()
```

## 🔧 **Helper Functions Raccomandati**

### **Test Helper Pattern**
```php
// Helper per ottenere classe User dinamicamente
function getUserClass(): string
{
    return XotData::make()->getUserClass();
}

// Helper per creare utenti nei test
function createTestUser(array $attributes = []): UserContract
{
    $userClass = getUserClass();

    $defaultAttributes = [
        'email' => fake()->unique()->safeEmail(),
        'password' => Hash::make('password123'),
        'first_name' => fake()->firstName(),
        'last_name' => fake()->lastName(),
    ];

    $attributes = array_merge($defaultAttributes, $attributes);

    /** @var UserContract */
    $user = $userClass::factory()->create($attributes);

    return $user;
}
```

### **Action Pattern**
```php
class CreateUserAction
{
    public function execute(UserData $data): UserContract
    {
        $userClass = XotData::make()->getUserClass();

        /** @var UserContract */
        $user = $userClass::create([
            'name' => $data->name,
            'email' => $data->email,
        ]);

        return $user;
    }
}
```

## 🎯 **Esempi di Utilizzo Corretto**

### **1. Migrazioni con XotData**
```php
// XotBaseMigration usa XotData automaticamente
public function timestamps(Blueprint $table, bool $hasSoftDeletes = false): void
{
    $xot = XotData::make();
    $userClass = $xot->getUserClass();

    $table->timestamps();
    $table->foreignIdFor($userClass, 'user_id')->nullable();
    $table->foreignIdFor($userClass, 'updated_by')->nullable();
    $table->foreignIdFor($userClass, 'created_by')->nullable();
}
```

### **2. Relazioni con XotData**
```php
trait IsTenant
{
    public function users(): BelongsToMany
    {
        $xot = XotData::make();
        $userClass = $xot->getUserClass();

        return $this->belongsToManyX($userClass, null, 'tenant_id', 'user_id');
    }
}
```

### **3. Commands con XotData**
```php
class ChangeTypeCommand extends Command
{
    public function handle(): void
    {
        $email = text('User email?');

        /** @var UserContract */
        $user = XotData::make()->getUserByEmail($email);

        if (!$user) {
            $this->error("User with email '{$email}' not found.");
            return;
        }

        // Continua elaborazione...
    }
}
```

## ⚠️ **Errori da Evitare Assolutamente**

### **1. Import Diretti**
```php
// ❌ VIETATO
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Doctor;
use Modules\<nome modulo>\Models\User;
use Modules\<nome modulo>\Models\Patient;
use Modules\<nome modulo>\Models\Doctor;
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Doctor;

// ✅ CONSENTITO
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
```

### **2. Hardcoding Classi**
```php
// ❌ VIETATO
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome progetto>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome progetto>\Models\User::find($id);
$user = \Modules\<nome progetto>\Models\User::find($id);
$user = \Modules\<nome progetto>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome progetto>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome progetto>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome progetto>\Models\User::find($id);
$user = \Modules\<nome progetto>\Models\User::find($id);
$user = \Modules\<nome progetto>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome progetto>\Models\User::find($id);
$user = \Modules\<nome progetto>\Models\User::find($id);
$user = \Modules\<nome progetto>\Models\User::find($id);
$user = \Modules\<nome progetto>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome progetto>\Models\User::find($id);
$user = \Modules\<nome progetto>\Models\User::find($id);
$user = \Modules\<nome progetto>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome progetto>\Models\User::find($id);
$user = \Modules\<nome progetto>\Models\User::find($id);
$user = \Modules\<nome progetto>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);
$user = \Modules\<nome modulo>\Models\User::find($id);

// ✅ CONSENTITO
$userClass = XotData::make()->getUserClass();
$user = $userClass::find($id);
```

### **3. Type Hints Specifici**
```php
// ❌ VIETATO
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome progetto>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome progetto>\Models\User $user): void
function updateUser(\Modules\<nome progetto>\Models\User $user): void
function updateUser(\Modules\<nome progetto>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome progetto>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome progetto>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome progetto>\Models\User $user): void
function updateUser(\Modules\<nome progetto>\Models\User $user): void
function updateUser(\Modules\<nome progetto>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome progetto>\Models\User $user): void
function updateUser(\Modules\<nome progetto>\Models\User $user): void
function updateUser(\Modules\<nome progetto>\Models\User $user): void
function updateUser(\Modules\<nome progetto>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome progetto>\Models\User $user): void
function updateUser(\Modules\<nome progetto>\Models\User $user): void
function updateUser(\Modules\<nome progetto>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome progetto>\Models\User $user): void
function updateUser(\Modules\<nome progetto>\Models\User $user): void
function updateUser(\Modules\<nome progetto>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void
function updateUser(\Modules\<nome modulo>\Models\User $user): void

// ✅ CONSENTITO
function updateUser(UserContract $user): void
```

### **4. Factory Hardcoded**
```php
// ❌ VIETATO
User::factory()->create();

// ✅ CONSENTITO
$userClass = XotData::make()->getUserClass();
$userClass::factory()->create();
```

## 📊 **Benefits dell'Architettura XotData**

### **1. Flessibilità**
- Configurazione User dinamica per progetto
- Supporto multi-tenancy nativo
- Cambio implementazione senza impatto

### **2. Manutenibilità**
- Disaccoppiamento tra moduli
- Refactoring sicuro
- Test isolati per modulo

### **3. Scalabilità**
- Aggiunta nuovi tipi utente semplice
- Configurazioni specifiche per tenant
- Architettura modulare estendibile

### **4. Type Safety**
- Contratti garantiscono interfaccia
- Validazioni automatiche XotData
- PHPStan compliance migliorato

## 🔄 **Migration Plan per Codice Esistente**

### **Fase 1: Identificazione Violazioni**
```bash

# Cerca import diretti tra moduli
grep -r "use Modules\.*Models\User" --include="*.php" ./

# Cerca type hints specifici
grep -r "function.*\\\Modules\\\.*\\\Models\\\User" --include="*.php" ./
```

### **Fase 2: Sostituzione Pattern**
1. Sostituire import diretti con XotData
2. Cambiare type hints con UserContract
3. Aggiornare factory calls
4. Implementare helper functions

### **Fase 3: Testing e Validazione**
1. Test che XotData risolve correttamente
2. Verify dei contratti implementati
3. PHPStan level 9+ compliance
3. PHPStan level 9+ compliance
3. PHPStan level 9+ compliance
3. PHPStan level 9+ compliance
3. PHPStan level 9+ compliance
3. PHPStan level 9+ compliance
3. PHPStan level 9+ compliance
3. PHPStan level 9+ compliance
3. PHPStan level 9+ compliance
3. PHPStan level 9+ compliance
3. PHPStan level 9+ compliance
3. PHPStan level 9+ compliance
3. PHPStan level 9+ compliance
3. PHPStan level 9+ compliance
3. PHPStan level 9+ compliance
4. Test di regressione

## 📚 **Link e Riferimenti**

### **Documentazione Core**
- [XotData API Reference](xotdata-api.md)
- [UserContract Specification](contracts/user-contract.md)
- [Best Practices](domain-10.md#best-practices-85c42c903f)
- [Module Architecture](module-architecture.md)

### **Esempi Implementazione**
- [CreateUserAction](../app/Actions/Socialite/CreateUserAction.php)
- [XotBaseMigration](../../../app/Database/Migrations/XotBaseMigration.php)
- [IsTenant Trait](../../../../User/app/Models/Traits/IsTenant.php)

### **Documentazione Moduli**
- [Testing Strategy](../../<nome progetto>/docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../<nome progetto>/docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../<nome progetto>/docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../<nome progetto>/docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../<nome progetto>/docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../<nome progetto>/docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../<nome progetto>/docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../../docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../../docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../<nome modulo>/docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../<nome progetto>/docs/testing/real-data-testing-strategy.md)
- [Cms Architecture](../../../../Cms/docs/wiki/reference/raccolta-architettura.md#architecture-xotdata-pattern-b7011985da)
- [User Module Traits](../../../../User/docs/wiki/reference/raccolta-conoscenza.md#traits-complete-guide-a89d45fa1e)
- [Testing Strategy](../../<nome modulo>/docs/testing/real-data-testing-strategy.md)
- [Cms Architecture](../../Cms/project_docs/architecture-xotdata-pattern.md)
- [Cms Architecture](../../Cms/project_docs/architecture-xotdata-pattern.md)
- [User Module Traits](../../User/project_docs/traits_complete_guide.md)
- [User Module Traits](../../User/project_docs/traits_complete_guide.md)
- [Testing Strategy](../../<nome progetto>/project_docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../<nome progetto>/project_docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../<nome modulo>/docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../<nome modulo>/docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../<nome progetto>/docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../../docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../../docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../<nome modulo>/docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../<nome progetto>/docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../<nome progetto>/docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../<nome progetto>/docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../../docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../../docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../../docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../../docs/testing/real-data-testing-strategy.md)
- [Cms Architecture](../../../../Cms/docs/wiki/reference/raccolta-architettura.md#architecture-xotdata-pattern-b7011985da)
- [Cms Architecture](../../../../Cms/docs/wiki/reference/raccolta-architettura.md#architecture-xotdata-pattern-b7011985da)
- [User Module Traits](../../../../User/docs/wiki/reference/raccolta-conoscenza.md#traits-complete-guide-a89d45fa1e)
- [User Module Traits](../../../../User/docs/wiki/reference/raccolta-conoscenza.md#traits-complete-guide-a89d45fa1e)
- [Testing Strategy](../../<nome modulo>/docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../<nome progetto>/docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../../docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../../docs/testing/real-data-testing-strategy.md)
- [Cms Architecture](../../../../Cms/docs/wiki/reference/raccolta-architettura.md#architecture-xotdata-pattern-b7011985da)
- [Cms Architecture](../../../../Cms/docs/wiki/reference/raccolta-architettura.md#architecture-xotdata-pattern-b7011985da)
- [User Module Traits](../../../../User/docs/wiki/reference/raccolta-conoscenza.md#traits-complete-guide-a89d45fa1e)
- [User Module Traits](../../../../User/docs/wiki/reference/raccolta-conoscenza.md#traits-complete-guide-a89d45fa1e)
- [Testing Strategy](../../<nome modulo>/docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../<nome progetto>/docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../../docs/testing/real-data-testing-strategy.md)
- [Testing Strategy](../../../docs/testing/real-data-testing-strategy.md)

---

**Ultimo Aggiornamento**: Gennaio 2025
**Stato**: ✅ Pattern Documentato e Implementato
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
**Responsabile**: Team Architettura Laraxot
# Violazioni Architetturali e Correzioni - Pattern XotData

## 🚨 **Violazioni Architetturali Critiche**

### **Problema Identificato: Import Diretti tra Moduli**

Durante lo sviluppo è stata identificata una **violazione architetturale critica** nel `LoginTest.php` del modulo Cms:

```php
// ❌ VIOLAZIONE CRITICA
use Modules\<nome progetto>\Models\User;

/** @var User $user */
$user = User::factory()->create([...]);
```

### **Perché è un Errore Grave**

1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
2. **Configurabilità Persa**: La classe User è **dinamica** e configurabile
3. **Multi-tenancy Rotta**: XotData supporta tenant con User diverse
4. **Pattern Ignorato**: XotData è il **core** dell'architettura Laraxot

## ✅ **Pattern Corretto: XotData Architecture**

### **Principio Fondamentale**
> **"Non fare mai riferimento diretto alla classe specifica di implementazione dell'utente"**

### **Implementazione Corretta**
```php
// ✅ ARCHITETTURA CORRETTA
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;

// Risoluzione dinamica
$userClass = XotData::make()->getUserClass();

// Creazione tramite factory dinamica
/** @var UserContract */
$user = $userClass::factory()->create($attributes);
```

## 🏗️ **Architettura XotData Spiegata**

### **1. Configurabilità del Sistema**
```php
// config/auth.php
'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
    ],
],
```

### **2. Risoluzione Dinamica XotData**
```php
public function getUserClass(): string
{
    $class = config('auth.providers.users.model');

    // Validazioni automatiche
    Assert::stringNotEmpty($class, 'check config auth');
    Assert::classExists($class, '['.$class.'] check config auth');
    Assert::implementsInterface($class, UserContract::class, '...');
    Assert::isAOf($class, Model::class, '...');

    return $class;
}
```

### **3. Multi-Tenancy e Tipi Utente**
```php
// Supporta diversi tipi di utente per progetto
$patientClass = XotData::make()->getUserClassByType('patient');
$doctorClass = XotData::make()->getUserClassByType('doctor');
$adminClass = XotData::make()->getUserClassByType('admin');
```

### **4. Contracts per Type Safety**
```php
// UserContract garantisce interfaccia comune
interface UserContract
{
    public function getKey();
    public function getAuthIdentifierName();
    public function getAuthIdentifier();
    // ... altri metodi essenziali
}
```

## 📋 **Regole di Implementazione**

### **Regola 1: Risoluzione Dinamica**
```php
// ✅ SEMPRE così
$userClass = XotData::make()->getUserClass();

// ❌ MAI così
use Modules\SpecificModule\Models\User;
```

### **Regola 2: Type Hints con Contracts**
```php
// ✅ SEMPRE UserContract
public function processUser(UserContract $user): void

// ❌ MAI implementazione specifica
public function processUser(\Modules\<nome progetto>\Models\User $user): void
```

### **Regola 3: Factory tramite XotData**
```php
// ✅ Factory dinamica
$userClass = XotData::make()->getUserClass();
$user = $userClass::factory()->create($attributes);

// ❌ Factory hardcoded
$user = User::factory()->create($attributes);
```

### **Regola 4: Safe Casting per Eloquent**
```php
// ✅ Cast sicuro per metodi Model
if ($user instanceof \Illuminate\Database\Eloquent\Model) {
    $user->refresh();
    $user->save();
}

// ❌ Chiamata diretta su Contract
$user->refresh(); // Error: UserContract non ha refresh()
```

## 🔧 **Helper Functions Raccomandati**

### **Test Helper Pattern**
```php
// Helper per ottenere classe User dinamicamente
function getUserClass(): string
{
    return XotData::make()->getUserClass();
}

// Helper per creare utenti nei test
function createTestUser(array $attributes = []): UserContract
{
    $userClass = getUserClass();

    $defaultAttributes = [
        'email' => fake()->unique()->safeEmail(),
        'password' => Hash::make('password123'),
        'first_name' => fake()->firstName(),
        'last_name' => fake()->lastName(),
    ];

    $attributes = array_merge($defaultAttributes, $attributes);

    /** @var UserContract */
    $user = $userClass::factory()->create($attributes);

    return $user;
}
```

### **Action Pattern**
```php
class CreateUserAction
{
    public function execute(UserData $data): UserContract
    {
        $userClass = XotData::make()->getUserClass();

        /** @var UserContract */
        $user = $userClass::create([
            'name' => $data->name,
            'email' => $data->email,
        ]);

        return $user;
    }
}
```

## 🎯 **Esempi di Utilizzo Corretto**

### **1. Migrazioni con XotData**
```php
// XotBaseMigration usa XotData automaticamente
public function timestamps(Blueprint $table, bool $hasSoftDeletes = false): void
{
    $xot = XotData::make();
    $userClass = $xot->getUserClass();

    $table->timestamps();
    $table->foreignIdFor($userClass, 'user_id')->nullable();
    $table->foreignIdFor($userClass, 'updated_by')->nullable();
    $table->foreignIdFor($userClass, 'created_by')->nullable();
}
```

### **2. Relazioni con XotData**
```php
trait IsTenant
{
    public function users(): BelongsToMany
    {
        $xot = XotData::make();
        $userClass = $xot->getUserClass();

        return $this->belongsToManyX($userClass, null, 'tenant_id', 'user_id');
    }
}
```

### **3. Commands con XotData**
```php
class ChangeTypeCommand extends Command
{
    public function handle(): void
    {
        $email = text('User email?');

        /** @var UserContract */
        $user = XotData::make()->getUserByEmail($email);

        if (!$user) {
            $this->error("User with email '{$email}' not found.");
            return;
        }

        // Continua elaborazione...
    }
}
```

## ⚠️ **Errori da Evitare Assolutamente**

### **1. Import Diretti**
```php
// ❌ VIETATO
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Doctor;

// ✅ CONSENTITO
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
```

### **2. Hardcoding Classi**
```php
// ❌ VIETATO
$user = \Modules\<nome progetto>\Models\User::find($id);

// ✅ CONSENTITO
$userClass = XotData::make()->getUserClass();
$user = $userClass::find($id);
```

### **3. Type Hints Specifici**
```php
// ❌ VIETATO
function updateUser(\Modules\<nome progetto>\Models\User $user): void

// ✅ CONSENTITO
function updateUser(UserContract $user): void
```

### **4. Factory Hardcoded**
```php
// ❌ VIETATO
User::factory()->create();

// ✅ CONSENTITO
$userClass = XotData::make()->getUserClass();
$userClass::factory()->create();
```

## 📊 **Benefits dell'Architettura XotData**

### **1. Flessibilità**
- Configurazione User dinamica per progetto
- Supporto multi-tenancy nativo
- Cambio implementazione senza impatto

### **2. Manutenibilità**
- Disaccoppiamento tra moduli
- Refactoring sicuro
- Test isolati per modulo

### **3. Scalabilità**
- Aggiunta nuovi tipi utente semplice
- Configurazioni specifiche per tenant
- Architettura modulare estendibile

### **4. Type Safety**
- Contratti garantiscono interfaccia
- Validazioni automatiche XotData
- PHPStan compliance migliorato

## 🔄 **Migration Plan per Codice Esistente**

### **Fase 1: Identificazione Violazioni**
```bash
# Cerca import diretti tra moduli
grep -r "use Modules\.*Models\User" --include="*.php" ./

# Cerca type hints specifici
grep -r "function.*\\\Modules\\\.*\\\Models\\\User" --include="*.php" ./
```

### **Fase 2: Sostituzione Pattern**
1. Sostituire import diretti con XotData
2. Cambiare type hints con UserContract
3. Aggiornare factory calls
4. Implementare helper functions

### **Fase 3: Testing e Validazione**
1. Test che XotData risolve correttamente
2. Verify dei contratti implementati
3. PHPStan level 9+ compliance
4. Test di regressione

## 📚 **Link e Riferimenti**

### **Documentazione Core**
- [XotData API Reference](xotdata-api.md)
- [UserContract Specification](contracts/user-contract.md)
- [Best Practices](domain-10.md#best-practices-85c42c903f)
- [Module Architecture](module-architecture.md)

### **Esempi Implementazione**
- [CreateUserAction](../app/Actions/Socialite/CreateUserAction.php)
- [XotBaseMigration](../../../app/Database/Migrations/XotBaseMigration.php)
- [IsTenant Trait](../../../../User/app/Models/Traits/IsTenant.php)

### **Documentazione Moduli**
- [Cms Architecture](../../Cms/project_docs/architecture-xotdata-pattern.md)
- [User Module Traits](../../User/project_docs/traits_complete_guide.md)
- [Testing Strategy](../../<nome progetto>/project_docs/testing/real-data-testing-strategy.md)

---

**Ultimo Aggiornamento**: Gennaio 2025
**Stato**: ✅ Pattern Documentato e Implementato
**Responsabile**: Team Architettura Laraxot


<a id="architecture-violations-and-fixes-07ad914775"></a>

## Violazioni Architetturali e Correzioni - Pattern XotData

Fonte `architecture_violations_and_fixes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Violazioni Architetturali e Correzioni - Pattern XotData"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "violazioni architetturali e correzioni - pattern xotdata xot"
~~~

</details>

# Violazioni Architetturali e Correzioni - Pattern XotData

## 🚨 **Violazioni Architetturali Critiche**

### **Problema Identificato: Import Diretti tra Moduli**

Durante lo sviluppo è stata identificata una **violazione architetturale critica** nel `LoginTest.php` del modulo Cms:

```php
// ❌ VIOLAZIONE CRITICA
use Modules\SaluteOra\Models\User;

/** @var User $user */
$user = User::factory()->create([...]);
```

### **Perché è un Errore Grave**

1. **Accoppiamento Stretto**: Cms conosce SaluteOra → viola principio di disaccoppiamento
2. **Configurabilità Persa**: La classe User è **dinamica** e configurabile
3. **Multi-tenancy Rotta**: XotData supporta tenant con User diverse
4. **Pattern Ignorato**: XotData è il **core** dell'architettura Laraxot

## ✅ **Pattern Corretto: XotData Architecture**

### **Principio Fondamentale**
> **"Non fare mai riferimento diretto alla classe specifica di implementazione dell'utente"**

### **Implementazione Corretta**
```php
// ✅ ARCHITETTURA CORRETTA
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;

// Risoluzione dinamica
$userClass = XotData::make()->getUserClass();

// Creazione tramite factory dinamica
/** @var UserContract */
$user = $userClass::factory()->create($attributes);
```

## 🏗️ **Architettura XotData Spiegata**

### **1. Configurabilità del Sistema**
```php
// config/auth.php
'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => \Modules\SaluteOra\Models\User::class, // CONFIGURABILE!
    ],
],
```

### **2. Risoluzione Dinamica XotData**
```php
public function getUserClass(): string
{
    $class = config('auth.providers.users.model');

    // Validazioni automatiche
    Assert::stringNotEmpty($class, 'check config auth');
    Assert::classExists($class, '['.$class.'] check config auth');
    Assert::implementsInterface($class, UserContract::class, '...');
    Assert::isAOf($class, Model::class, '...');

    return $class;
}
```

### **3. Multi-Tenancy e Tipi Utente**
```php
// Supporta diversi tipi di utente per progetto
$patientClass = XotData::make()->getUserClassByType('patient');
$doctorClass = XotData::make()->getUserClassByType('doctor');
$adminClass = XotData::make()->getUserClassByType('admin');
```

### **4. Contracts per Type Safety**
```php
// UserContract garantisce interfaccia comune
interface UserContract
{
    public function getKey();
    public function getAuthIdentifierName();
    public function getAuthIdentifier();
    // ... altri metodi essenziali
}
```

## 📋 **Regole di Implementazione**

### **Regola 1: Risoluzione Dinamica**
```php
// ✅ SEMPRE così
$userClass = XotData::make()->getUserClass();

// ❌ MAI così
use Modules\SpecificModule\Models\User;
```

### **Regola 2: Type Hints con Contracts**
```php
// ✅ SEMPRE UserContract
public function processUser(UserContract $user): void

// ❌ MAI implementazione specifica
public function processUser(\Modules\SaluteOra\Models\User $user): void
```

### **Regola 3: Factory tramite XotData**
```php
// ✅ Factory dinamica
$userClass = XotData::make()->getUserClass();
$user = $userClass::factory()->create($attributes);

// ❌ Factory hardcoded
$user = User::factory()->create($attributes);
```

### **Regola 4: Safe Casting per Eloquent**
```php
// ✅ Cast sicuro per metodi Model
if ($user instanceof \Illuminate\Database\Eloquent\Model) {
    $user->refresh();
    $user->save();
}

// ❌ Chiamata diretta su Contract
$user->refresh(); // Error: UserContract non ha refresh()
```

## 🔧 **Helper Functions Raccomandati**

### **Test Helper Pattern**
```php
// Helper per ottenere classe User dinamicamente
function getUserClass(): string
{
    return XotData::make()->getUserClass();
}

// Helper per creare utenti nei test
function createTestUser(array $attributes = []): UserContract
{
    $userClass = getUserClass();

    $defaultAttributes = [
        'email' => fake()->unique()->safeEmail(),
        'password' => Hash::make('password123'),
        'first_name' => fake()->firstName(),
        'last_name' => fake()->lastName(),
    ];

    $attributes = array_merge($defaultAttributes, $attributes);

    /** @var UserContract */
    $user = $userClass::factory()->create($attributes);

    return $user;
}
```

### **Action Pattern**
```php
class CreateUserAction
{
    public function execute(UserData $data): UserContract
    {
        $userClass = XotData::make()->getUserClass();

        /** @var UserContract */
        $user = $userClass::create([
            'name' => $data->name,
            'email' => $data->email,
        ]);

        return $user;
    }
}
```

## 🎯 **Esempi di Utilizzo Corretto**

### **1. Migrazioni con XotData**
```php
// XotBaseMigration usa XotData automaticamente
public function timestamps(Blueprint $table, bool $hasSoftDeletes = false): void
{
    $xot = XotData::make();
    $userClass = $xot->getUserClass();

    $table->timestamps();
    $table->foreignIdFor($userClass, 'user_id')->nullable();
    $table->foreignIdFor($userClass, 'updated_by')->nullable();
    $table->foreignIdFor($userClass, 'created_by')->nullable();
}
```

### **2. Relazioni con XotData**
```php
trait IsTenant
{
    public function users(): BelongsToMany
    {
        $xot = XotData::make();
        $userClass = $xot->getUserClass();

        return $this->belongsToManyX($userClass, null, 'tenant_id', 'user_id');
    }
}
```

### **3. Commands con XotData**
```php
class ChangeTypeCommand extends Command
{
    public function handle(): void
    {
        $email = text('User email?');

        /** @var UserContract */
        $user = XotData::make()->getUserByEmail($email);

        if (!$user) {
            $this->error("User with email '{$email}' not found.");
            return;
        }

        // Continua elaborazione...
    }
}
```

## ⚠️ **Errori da Evitare Assolutamente**

### **1. Import Diretti**
```php
// ❌ VIETATO
use Modules\SaluteOra\Models\User;
use Modules\SaluteOra\Models\Patient;
use Modules\SaluteOra\Models\Doctor;

// ✅ CONSENTITO
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
```

### **2. Hardcoding Classi**
```php
// ❌ VIETATO
$user = \Modules\SaluteOra\Models\User::find($id);

// ✅ CONSENTITO
$userClass = XotData::make()->getUserClass();
$user = $userClass::find($id);
```

### **3. Type Hints Specifici**
```php
// ❌ VIETATO
function updateUser(\Modules\SaluteOra\Models\User $user): void

// ✅ CONSENTITO
function updateUser(UserContract $user): void
```

### **4. Factory Hardcoded**
```php
// ❌ VIETATO
User::factory()->create();

// ✅ CONSENTITO
$userClass = XotData::make()->getUserClass();
$userClass::factory()->create();
```

## 📊 **Benefits dell'Architettura XotData**

### **1. Flessibilità**
- Configurazione User dinamica per progetto
- Supporto multi-tenancy nativo
- Cambio implementazione senza impatto

### **2. Manutenibilità**
- Disaccoppiamento tra moduli
- Refactoring sicuro
- Test isolati per modulo

### **3. Scalabilità**
- Aggiunta nuovi tipi utente semplice
- Configurazioni specifiche per tenant
- Architettura modulare estendibile

### **4. Type Safety**
- Contratti garantiscono interfaccia
- Validazioni automatiche XotData
- PHPStan compliance migliorato

## 🔄 **Migration Plan per Codice Esistente**

### **Fase 1: Identificazione Violazioni**
```bash
# Cerca import diretti tra moduli
grep -r "use Modules\.*Models\User" --include="*.php" ./

# Cerca type hints specifici
grep -r "function.*\\\Modules\\\.*\\\Models\\\User" --include="*.php" ./
```

### **Fase 2: Sostituzione Pattern**
1. Sostituire import diretti con XotData
2. Cambiare type hints con UserContract
3. Aggiornare factory calls
4. Implementare helper functions

### **Fase 3: Testing e Validazione**
1. Test che XotData risolve correttamente
2. Verify dei contratti implementati
3. PHPStan level 9+ compliance
4. Test di regressione

## 📚 **Link e Riferimenti**

### **Documentazione Core**
- [XotData API Reference](xotdata-api.md)
- [UserContract Specification](contracts/user-contract.md)
- [Best Practices](domain-10.md#best-practices-85c42c903f)
- [Module Architecture](module-architecture.md)

### **Esempi Implementazione**
- [CreateUserAction](../app/Actions/Socialite/CreateUserAction.php)
- [XotBaseMigration](../../../app/Database/Migrations/XotBaseMigration.php)
- [IsTenant Trait](../../../../User/app/Models/Traits/IsTenant.php)

### **Documentazione Moduli**
- [Cms Architecture](../../Cms/project_docs/architecture-xotdata-pattern.md)
- [User Module Traits](../../User/project_docs/traits_complete_guide.md)
- [Testing Strategy](../../SaluteOra/project_docs/testing/real-data-testing-strategy.md)

---

**Ultimo Aggiornamento**: Gennaio 2025
**Stato**: ✅ Pattern Documentato e Implementato
**Responsabile**: Team Architettura Laraxot


<a id="cast-actions-52caf0fb58"></a>

## Azioni di Cast Sicure - Sostituzione di property_exists

Fonte `cast-actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Azioni di Cast Sicure - Sostituzione di property_exists"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "azioni di cast sicure - sostituzione di property_exists xot"
~~~

</details>

# Azioni di Cast Sicure - Sostituzione di property_exists

## Panoramica

Questo documento descrive le azioni di cast sicure che sostituiscono completamente l'uso di `property_exists()` con modelli Laravel e oggetti generici. Queste azioni forniscono metodi robusti, type-safe e performanti per l'accesso agli attributi.

## Problema con property_exists

L'uso di `property_exists()` con modelli Laravel è problematico perché:

- È una funzione PHP generica che non conosce l'architettura Laravel
- Può dare falsi positivi con proprietà dinamiche di Eloquent
- È meno performante e meno leggibile
- Non segue i principi DRY e KISS
- Può causare errori di tipo e comportamenti imprevedibili

## Soluzioni Implementate

### 1. SafeEloquentCastAction

Per modelli Eloquent, utilizzare `SafeEloquentCastAction`:

```php
use Modules\Xot\Actions\Cast\SafeEloquentCastAction;

class MyWidget extends Widget
{
    public function getStats(): array
    {
        $model = User::first();

        // Verifica esistenza attributo
        if (app(SafeEloquentCastAction::class)->hasAttribute($model, 'email')) {
            $email = app(SafeEloquentCastAction::class)->getStringAttribute($model, 'email', '');
        }

        // Cast sicuro a tipo specifico
        $age = app(SafeEloquentCastAction::class)->getIntAttribute($model, 'age', 0);
        $isActive = app(SafeEloquentCastAction::class)->getBooleanAttribute($model, 'is_active', false);

        // Metodo di convenienza statico
        $name = SafeEloquentCastAction::get($model, 'name', 'string', 'Unknown');
    }
}
```

### 2. SafeObjectCastAction

Per oggetti generici, utilizzare `SafeObjectCastAction`:

```php
use Modules\Xot\Actions\Cast\SafeObjectCastAction;

class MyService
{
    public function processObject(object $obj): void
    {
        // Verifica esistenza proprietà
        if (app(SafeObjectCastAction::class)->hasProperty($obj, 'value')) {
            $value = app(SafeObjectCastAction::class)->getStringProperty($obj, 'value', '');
        }

        // Cast sicuro con validazione
        $count = app(SafeObjectCastAction::class)->getValidatedProperty(
            $obj,
            'count',
            'int',
            fn(int $val) => $val > 0,
            0
        );
    }
}
```

### 3. Azioni di Cast Specializzate

Utilizzare le azioni specializzate per tipi specifici:

```php
use Modules\Xot\Actions\Cast\SafeIntCastAction;
use Modules\Xot\Actions\Cast\SafeFloatCastAction;
use Modules\Xot\Actions\Cast\SafeStringCastAction;

// Cast sicuro a int
$intValue = app(SafeIntCastAction::class)->execute($mixedValue, 0);

// Cast sicuro a float
$floatValue = app(SafeFloatCastAction::class)->execute($mixedValue, 0.0);

// Cast sicuro a string
$stringValue = app(SafeStringCastAction::class)->execute($mixedValue, '');
```

## Pattern di Utilizzo

### Pattern 1: Verifica e Accesso

```php
// ❌ SBAGLIATO - Usando property_exists
if (property_exists($model, 'email')) {
    $email = $model->email;
}

// ✅ CORRETTO - Usando SafeEloquentCastAction
if (app(SafeEloquentCastAction::class)->hasAttribute($model, 'email')) {
    $email = app(SafeEloquentCastAction::class)->getStringAttribute($model, 'email', '');
}
```

### Pattern 2: Accesso Diretto con Default

```php
// ❌ SBAGLIATO - Accesso diretto senza verifica
$email = $model->email ?? '';

// ✅ CORRETTO - Accesso sicuro con cast
$email = app(SafeEloquentCastAction::class)->getStringAttribute($model, 'email', '');
```

### Pattern 3: Cast con Validazione

```php
// ❌ SBAGLIATO - Cast manuale senza validazione
$age = (int) ($model->age ?? 0);

// ✅ CORRETTO - Cast sicuro con validazione
$age = app(SafeEloquentCastAction::class)->getValidatedAttribute(
    $model,
    'age',
    'int',
    fn(int $val) => $val >= 0 && $val <= 150,
    0
);
```

## Vantaggi delle Azioni di Cast

1. **Type Safety**: Tutti i metodi sono completamente tipizzati
2. **Performance**: Evita chiamate multiple a `property_exists`
3. **Robustezza**: Gestisce tutti i casi edge
4. **Manutenibilità**: Logica centralizzata e riutilizzabile
5. **Laravel Way**: Rispetta l'architettura Eloquent
6. **Validazione**: Supporta validatori personalizzati
7. **Fallback**: Gestione intelligente dei valori di default

## Integrazione con webmozart/assert

Tutte le azioni utilizzano `webmozart/assert` per validazioni robuste:

```php
use Webmozart\Assert\Assert;

// Validazione automatica dei parametri
Assert::isInstanceOf($model, Model::class);
Assert::stringNotEmpty($attribute);
Assert::inArray($type, ['string', 'int', 'float', 'bool', 'array']);
```

## Best Practices

1. **Mai usare property_exists** con modelli Eloquent
2. **Utilizzare sempre le azioni di cast** appropriate
3. **Specificare sempre i tipi** di cast desiderati
4. **Fornire valori di default** appropriati
5. **Utilizzare la validazione** quando necessario
6. **Preferire i metodi statici** per chiamate semplici

## Esempi di Migrazione

### Prima (con property_exists)

```php
class OldWidget extends Widget
{
    public function getStats(): array
    {
        $model = User::first();

        if (property_exists($model, 'email')) {
            $email = $model->email;
        }

        if (property_exists($model, 'age')) {
            $age = (int) $model->age;
        }

        return ['email' => $email ?? '', 'age' => $age ?? 0];
    }
}
```

### Dopo (con SafeEloquentCastAction)

```php
class NewWidget extends Widget
{
    public function getStats(): array
    {
        $model = User::first();

        $email = app(SafeEloquentCastAction::class)->getStringAttribute($model, 'email', '');
        $age = app(SafeEloquentCastAction::class)->getIntAttribute($model, 'age', 0);

        return ['email' => $email, 'age' => $age];
    }
}
```

## Testing

Le azioni di cast sono completamente testate e supportano PHPStan livello 9+:

```bash
./vendor/bin/phpstan analyse Modules/Xot/app/Actions/Cast --level=9
```

## Collegamenti

- [SafeEloquentCastAction](../../../app/Actions/Cast/SafeEloquentCastAction.php)
- [SafeObjectCastAction](../../../app/Actions/Cast/SafeObjectCastAction.php)
- [SafeIntCastAction](../../../app/Actions/Cast/SafeIntCastAction.php)
- [SafeFloatCastAction](../../../app/Actions/Cast/SafeFloatCastAction.php)
- [SafeStringCastAction](../../../app/Actions/Cast/SafeStringCastAction.php)
- [SafeBooleanCastAction](../../../app/Actions/Cast/SafeBooleanCastAction.php)
- [SafeArrayCastAction](../../../app/Actions/Cast/SafeArrayCastAction.php)


<a id="model-with-pos-contract-resolution-b902ee0548"></a>

## Risoluzione Conflitto in ModelWithPosContract

Fonte `conflicts/model-with-pos-contract-resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Risoluzione Conflitto in ModelWithPosContract"
type: note
status: unverified
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, conflicts]
qmd: "Risoluzione Conflitto in ModelWithPosContract"
~~~

</details>

# Risoluzione Conflitto in ModelWithPosContract

## Panoramica

Questo documento descrive la risoluzione del conflitto git nel file `Modules/Xot/app/Contracts/ModelWithPosContract.php`, che definisce un'interfaccia fondamentale per i modelli con attributo di posizione.

## Analisi del Conflitto

Il file presenta diversi conflitti nei blocchi di annotazioni PHPDoc e nella definizione dell'interfaccia:

### 1. Conflitto nelle annotazioni delle proprietà
- Duplicazione delle proprietà `tennant_name`, `user` e `status`
- Differenze nella formattazione degli spazi e nell'allineamento delle tipizzazioni

### 2. Conflitto nei metodi della classe
- Differenze nella definizione del metodo `treeSonsCount()`
- Alcuni blocchi lo includono, altri no

### 3. Conflitto nella dichiarazione dell'interfaccia
- Una versione definisce l'interfaccia vuota: `interface ModelWithPosContract {}`
- Un'altra versione la definisce con parentesi graffe su righe separate:
  ```php
  interface ModelWithPosContract
  {
  }
  ```



## Approccio alla Risoluzione

La risoluzione seguirà questi principi:

1. **Completezza**: Includiamo tutte le proprietà e i metodi definiti in qualsiasi versione per garantire la compatibilità.
2. **Tipizzazione forte**: Manteniamo tutte le tipizzazioni delle proprietà per garantire la type safety.
3. **Stile coerente**: Adottiamo uno stile di formattazione coerente per allineamento e spaziatura, seguendo PSR-12.
4. **Eliminazione delle duplicazioni**: Rimuoviamo proprietà o metodi duplicati.

## Soluzione Implementata

La soluzione che adotteremo include:

1. Mantenere tutte le annotazioni di proprietà, rimuovendo le duplicazioni.
2. Includere il metodo `treeSonsCount()` presente in alcune versioni.
3. Adottare lo stile di dichiarazione dell'interfaccia con parentesi graffe su righe separate per migliore leggibilità.
4. Allineare le tipizzazioni con spazi per mantenere un formato coerente.

### Codice Risolto

```php
<?php

declare(strict_types=1);

namespace Modules\Xot\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Spatie\ModelStatus\Status;

/**
 * Modules\Xot\Contracts\ModelWithPosContract.
 *
 * @property int                      $id
 * @property int|null                 $user_id
 * @property string|null              $post_type
 * @property Carbon|null              $created_at
 * @property Carbon|null              $updated_at
 * @property string|null              $created_by
 * @property string|null              $updated_by
 * @property string|null              $title
 * @property PivotContract|null       $pivot
 * @property string                   $tennant_name
 * @property UserContract|null        $user
 * @property string                   $status
 * @property Collection|array<Status> $statuses
 * @property int|null                 $statuses_count
 * @property int|null                 $pos
 *
 * @method mixed     getKey()
 * @method string    getRouteKey()
 * @method string    getRouteKeyName()
 * @method string    getTable()
 * @method mixed     with($array)
 * @method array     getFillable()
 * @method mixed     fill($array)
 * @method mixed     getConnection()
 * @method mixed     update($params)
 * @method mixed     delete()
 * @method mixed     detach($params)
 * @method mixed     attach($params)
 * @method mixed     save($params)
 * @method array     treeLabel()
 * @method array     treeSons()
 * @method int       treeSonsCount()
 * @method array     toArray()
 * @method BelongsTo user()
 *
 * @phpstan-require-extends Model
 *
 * @mixin \Eloquent
 */
interface ModelWithPosContract
{
}
```

## Impatto della Modifica

Questa risoluzione garantisce:

1. **Compatibilità**: Tutti i modelli che implementano questa interfaccia continueranno a funzionare.
2. **Completezza**: Tutte le proprietà e i metodi sono documentati.
3. **Coerenza**: Lo stile del codice è coerente con le convenzioni del progetto.

## Collegamento con la Documentazione Principale

Per una panoramica di tutti i conflitti risolti, vedere il documento principale sulla [risoluzione dei conflitti nel progetto](../../../../docs/logs/conflict_resolution_progress.md).


<a id="modelwithposcontract-conflict-resolution-04a4706848"></a>

## Risoluzione del Conflitto in ModelWithPosContract.php

Fonte `conflicts/modelwithposcontract-conflict-resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Risoluzione del Conflitto in ModelWithPosContract.php"
type: note
status: unverified
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, conflicts]
qmd: "Risoluzione del Conflitto in ModelWithPosContract.php"
~~~

</details>

# Risoluzione del Conflitto in ModelWithPosContract.php

## Problema

Nel file `Modules/Xot/app/Contracts/ModelWithPosContract.php` sono stati identificati diversi conflitti di merge non risolti. Questi sono caratterizzati da marker di conflitto Git che rendono il file non utilizzabile e causano errori di sintassi.

## Analisi

Il file presenta i seguenti conflitti:

1. **Conflitto nella documentazione PHPDoc** - Proprietà duplicate (`tennant_name`, `user`, `status`) con differenti stili di formattazione.
2. **Conflitto nel metodo `treeSonsCount()`** - Presente in alcune versioni e assente in altre.
3. **Conflitto nella definizione dell'interfaccia** - Diverse formattazioni per l'interfaccia:
   - Senza corpo: `interface ModelWithPosContract {}`
   - Con formattazione estesa:
     ```php
     interface ModelWithPosContract
     {
     }
     ```

## Soluzione

La soluzione ottimale è mantenere:

1. **La versione più completa della documentazione PHPDoc** - Includendo tutte le proprietà necessarie con una formattazione coerente.
2. **Il metodo `treeSonsCount()`** - Dato che aggiunge funzionalità all'interfaccia.
3. **La formattazione estesa dell'interfaccia** - Per coerenza con lo stile di codice PSR-12.

## Implementazione

Il file è stato modificato per rimuovere tutti i marker di conflitto e mantenere la versione più completa e coerente del codice.

## Verifica

La correzione è stata verificata assicurandosi che:
1. Il file non contiene più marker di conflitto.
2. La sintassi PHP è valida.
3. Le annotazioni PHPDoc sono complete.
4. Lo stile è coerente con le convenzioni PSR del progetto.

## Collegamenti

- [Documentazione sulla Risoluzione dei Conflitti](../RISOLUZIONE_CONFLITTI_MERGE.md)
- [Best Practices per la Gestione dei Conflitti Git](../../../../docs/risoluzione_conflitti_git.md)


<a id="database-schema-exporter-b305f152d5"></a>

## DatabaseSchemaExporter Command Documentation

Fonte `console/commands/database-schema-exporter.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "DatabaseSchemaExporter Command Documentation"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot, console]
qmd: "databaseschemaexporter command documentation xot"
~~~

</details>

# DatabaseSchemaExporter Command Documentation

## Overview
Il comando `database:schema-exporter` esporta lo schema del database, fornendo una panoramica completa della struttura del database.

## Caratteristiche

### Funzionalità Principali
- Estrazione elenco tabelle dal database
- Supporto per connessione MySQL
- Gestione errori robusta
- Output formattato per la console

### Parametri
```bash
php artisan database:schema-exporter
```

### Output
- Lista delle tabelle trovate
- Messaggi di errore dettagliati in caso di problemi
- Codici di ritorno standard di Laravel (SUCCESS/FAILURE)

## Implementazione

### Metodi Principali
- `handle()`: Punto di ingresso del comando
- `getTables()`: Recupera l'elenco delle tabelle
  - Validazione configurazione database
  - Query sicura per elenco tabelle
  - Mappatura risultati

### Sicurezza
- Validazione stringhe con Assert
- Gestione eccezioni
- Controlli configurazione database

## Utilizzo
```bash

# Esportazione schema database
php artisan database:schema-exporter

# Output esempio
Tabelle trovate: users, migrations, password_resets
```

## Recent Changes
- Rimossi conflitti di merge
- Migliorata la gestione degli errori
- Aggiunta validazione input
- Ottimizzata la query di estrazione tabelle

## Collegamenti tra versioni di database-schema-exporter.md
* [database-schema-exporter.md](../../../xot/project_docs/commands/database-schema-exporter.md)
* [database-schema-exporter.md](../../../xot/project_docs/console/commands/database-schema-exporter.md)


<a id="architecture-6ac52d9cc8"></a>

## Xot - architecture.md

Fonte `consolidated/architecture/architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Xot - architecture.md"
module: Xot
bmad: true
status: active
~~~

</details>

# 🏗️ **Architettura Modulo Xot**

## 📋 **Panoramica Architetturale**

Il modulo Xot implementa un'architettura modulare robusta basata sui principi **DRY**, **KISS**, **SOLID**, **Robust** e **Laraxot**. Questa architettura garantisce scalabilità, manutenibilità e coerenza in tutto l'ecosistema.

## 🎯 **Principi Architetturali**

### **1. Modularità**
- **Isolamento**: Ogni modulo è indipendente e testabile
- **Interfacce chiare**: Contratti ben definiti tra moduli
- **Dipendenze gestite**: Sistema di dipendenze esplicite e controllate

### **2. Ereditarietà**
- **Classi base**: Forniscono funzionalità comuni a tutti i moduli
- **Estensibilità**: Facile estendere senza modificare il codice esistente
- **Consistenza**: Comportamento uniforme in tutto il sistema

### **3. Inversione di Controllo**
- **Service Container**: Gestione centralizzata delle dipendenze
- **Service Provider**: Bootstrap automatico dei moduli
- **Auto-discovery**: Rilevamento automatico di componenti

## 🏗️ **Struttura Architetturale**

### **Livello 0: Framework Laravel**
```
Laravel Core
├── Eloquent ORM
├── Service Container
├── Event System
└── Cache System
```

### **Livello 1: Modulo Xot (Base)**
```
Modules/Xot/
├── Models/
│   ├── XotBaseModel
│   └── BaseModel
├── Filament/
│   └── Resources/
│       └── XotBaseResource
├── Providers/
│   └── XotBaseServiceProvider
└── Database/
    └── Migrations/
        └── XotBaseMigration
```

### **Livello 2: Moduli Business**
```
Modules/BusinessModule/
├── Models/ (estendono BaseModel)
├── Filament/ (estendono XotBaseResource)
├── Providers/ (estendono XotBaseServiceProvider)
└── Database/ (estendono XotBaseMigration)
```

### **Livello 3: Applicazione**
```
Application Layer
├── Controllers
├── Middleware
├── Routes
└── Views
```

## 🔧 **Componenti Architetturali**

### **1. BaseModel**
```php
abstract class BaseModel extends XotBaseModel
{
    use HasXotTable;
    use HasExtra;

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'extra' => 'array',
        ];
    }
}
```

**Responsabilità:**
- Gestione automatica dei campi `extra`
- Trait condivisi per funzionalità comuni
- Convenzioni standard per relazioni

### **2. XotBaseResource**
```php
abstract class XotBaseResource extends Resource
{
    use HasXotTable;

    public function getFormSchema(): array
    {
        return static::getFormSchemaImplementation();
    }

    abstract protected static function getFormSchemaImplementation(): array;
}
```

**Responsabilità:**
- Gestione automatica delle traduzioni
- Pattern standardizzati per tabelle e form
- Integrazione nativa con Filament

### **3. XotBaseServiceProvider**
```php
abstract class XotBaseServiceProvider extends ServiceProvider
{
    protected string $module_name;

    public function boot(): void
    {
        $this->loadModuleResources();
        $this->registerModuleComponents();
    }

    protected function loadModuleResources(): void
    {
        // Caricamento automatico di views, traduzioni, migrazioni
    }
}
```

**Responsabilità:**
- Bootstrap automatico dei moduli
- Registrazione automatica di componenti
- Gestione centralizzata degli asset

## 🔄 **Flusso di Esecuzione**

### **1. Bootstrap Applicazione**
```
1. Laravel Boot
   ├── Service Container
   ├── Configuration Loading
   └── Service Providers Registration
```

### **2. Moduli Discovery**
```
2. Xot Discovery
   ├── Scan Modules Directory
   ├── Load Service Providers
   └── Register Components
```

### **3. Resource Loading**
```
3. Resource Loading
   ├── Views
   ├── Translations
   ├── Migrations
   └── Routes
```

### **4. Component Registration**
```
4. Component Registration
   ├── Filament Resources
   ├── Livewire Components
   ├── Blade Components
   └── Artisan Commands
```

## 📊 **Pattern Architetturali**

### **1. Repository Pattern**
```php
interface RepositoryInterface
{
    public function find(int $id): ?Model;
    public function create(array $data): Model;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}

abstract class BaseRepository implements RepositoryInterface
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }
}
```

### **2. Service Layer Pattern**
```php
abstract class BaseService
{
    protected RepositoryInterface $repository;

    public function __construct(RepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    abstract public function execute(array $data): mixed;
}
```

### **3. Observer Pattern**
```php
abstract class BaseObserver
{
    public function created(Model $model): void
    {
        // Logica comune per creazione
    }

    public function updated(Model $model): void
    {
        // Logica comune per aggiornamento
    }
}
```

## 🚀 **Estensibilità e Personalizzazione**

### **1. Override di Metodi Base**
```php
class CustomModel extends BaseModel
{
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'custom_field' => 'json',
        ]);
    }
}
```

### **2. Trait Personalizzati**
```php
trait HasCustomBehavior
{
    public function customMethod(): string
    {
        return 'Custom behavior';
    }
}

class CustomModel extends BaseModel
{
    use HasCustomBehavior;
}
```

### **3. Service Provider Personalizzati**
```php
class CustomServiceProvider extends XotBaseServiceProvider
{
    protected string $module_name = 'Custom';

    public function boot(): void
    {
        parent::boot();

        // Personalizzazioni specifiche
        $this->registerCustomServices();
    }
}
```

## 🔒 **Sicurezza e Validazione**

### **1. Validazione Automatica**
```php
abstract class BaseModel extends XotBaseModel
{
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->validateModel();
        });
    }

    protected function validateModel(): void
    {
        // Validazione automatica del modello
    }
}
```

### **2. Autorizzazione**
```php
abstract class XotBaseResource extends Resource
{
    public static function canViewAny(): bool
    {
        return auth()->user()->can('viewAny', static::getModel());
    }

    public static function canCreate(): bool
    {
        return auth()->user()->can('create', static::getModel());
    }
}
```

## 📈 **Performance e Ottimizzazione**

### **1. Lazy Loading**
```php
abstract class XotBaseServiceProvider extends ServiceProvider
{
    protected function registerModuleComponents(): void
    {
        if (app()->environment('production')) {
            // Registrazione lazy per produzione
            $this->registerLazyComponents();
        } else {
            // Registrazione immediata per sviluppo
            $this->registerImmediateComponents();
        }
    }
}
```

### **2. Caching**
```php
abstract class BaseModel extends XotBaseModel
{
    protected function getCachedAttribute(string $key)
    {
        return cache()->remember(
            "model_{$this->id}_{$key}",
            now()->addMinutes(30),
            fn() => $this->getAttribute($key)
        );
    }
}
```

## 🧪 **Testing Architetturale**

### **1. Test di Integrazione**
```php
abstract class XotBaseTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Setup comune per tutti i test
        $this->withoutExceptionHandling();
    }

    protected function assertModelExists($model): void
    {
        $this->assertDatabaseHas($model->getTable(), ['id' => $model->id]);
    }
}
```

### **2. Test di Architettura**
```php
test('all models extend base model', function () {
    $modelFiles = File::allFiles(app_path('Models'));

    foreach ($modelFiles as $file) {
        $className = 'App\\Models\\' . pathinfo($file->getFilename(), PATHINFO_FILENAME);

        if (class_exists($className)) {
            $reflection = new ReflectionClass($className);

            if (!$reflection->isAbstract()) {
                expect($reflection->getParentClass()->getName())
                    ->toBe('Modules\\Xot\\Models\\BaseModel');
            }
        }
    }
});
```

## 🔗 **Collegamenti e Riferimenti**

- [**README.md**](README.md) - Documentazione principale del modulo
- [**Best Practices**](../project_docs/best-practices.md) - Best practices globali
- [**Troubleshooting**](../project_docs/troubleshooting.md) - Risoluzione problemi

---

*Ultimo aggiornamento: giugno 2025 - Versione 2.0.0*


<a id="models-8b33b161d4"></a>

## models

Fonte `contexts/models.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "models"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot, contexts]
qmd: "models xot"
~~~

</details>




<a id="contracts-and-interfaces-dee24e0c89"></a>

## Xot Contracts and Interfaces Documentation

Fonte `contracts-and-interfaces.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Xot Contracts and Interfaces Documentation"
type: note
status: unverified
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, docs]
qmd: "Xot Contracts and Interfaces Documentation"
~~~

</details>

# Xot Contracts and Interfaces Documentation

**Last Updated**: 2025-01-23
**Status**: ✅ Complete Contract Documentation

## 🎯 Overview

The Xot module provides a comprehensive contract system that defines interfaces for type safety, consistency, and proper module integration. These contracts ensure that all modules follow established patterns and maintain compatibility.

## 📋 Core Contracts

### 1. UserContract
**File**: `app/Contracts/UserContract.php`
**Purpose**: Defines the standard user interface across the system

```php
interface UserContract extends
    Authenticatable,           // Laravel authentication
    Authorizable,             // Laravel authorization
    CanResetPassword,         // Password reset capability
    MustVerifyEmail,          // Email verification
    FilamentUser              // Filament panel access
{
    // Core User Properties
    public function getId(): string|int;
    public function getName(): ?string;
    public function getEmail(): string;
    public function getEmailVerifiedAt(): ?DateTime;

    // Profile Management
    public function profile(): HasOne;
    public function getProfile(): ?ProfileContract;

    // Team Management
    public function teams(): BelongsToMany;
    public function currentTeam(): BelongsTo;
    public function hasTeams(): bool;
    public function isMemberOfTeam(Model $team): bool;

    // Role & Permission System
    public function hasRole(string|BackedEnum $role): bool;
    public function hasPermission(string|BackedEnum $permission): bool;
    public function roles(): BelongsToMany;
    public function permissions(): BelongsToMany;

    // API Token Management
    public function tokens(): MorphMany;
    public function createToken(string $name, array $scopes = []): Token;
    public function token(): ?Token;

    // Device Management
    public function devices(): BelongsToMany;
    public function hasDevice(Model $device): bool;

    // Activity & Authentication
    public function authentications(): HasMany;
    public function getLatestAuthentication(): ?Model;

    // Filament Integration
    public function canAccessPanel(Panel $panel): bool;
    public function getFilamentName(): string;
    public function getFilamentAvatarUrl(): ?string;
}
```

### 2. ProfileContract
**File**: `app/Contracts/ProfileContract.php`
**Purpose**: Standardizes profile functionality across modules

```php
interface ProfileContract extends HasLabel
{
    // Core Profile Data
    public function getId(): string|int;
    public function getFullName(): string;
    public function getFirstName(): ?string;
    public function getLastName(): ?string;
    public function getEmail(): ?string;
    public function getPhone(): ?string;

    // User Relationship
    public function user(): BelongsTo;
    public function getUser(): ?UserContract;

    // Avatar & Media
    public function getAvatar(): string;
    public function getAvatarUrl(): string;
    public function hasAvatar(): bool;

    // Contact Information
    public function getContactInfo(): array;
    public function getPrimaryContact(): ?string;

    // Profile Status
    public function isActive(): bool;
    public function isVerified(): bool;
    public function getStatus(): string;

    // Custom Attributes
    public function getExtraAttributes(): Collection;
    public function getExtraAttribute(string $key): mixed;
    public function setExtraAttribute(string $key, mixed $value): self;

    // Business Logic
    public function getDisplayName(): string;
    public function getInitials(): string;
    public function getProfileCompleteness(): int;
}
```

### 3. ModelContactContract
**File**: `app/Contracts/ModelContactContract.php`
**Purpose**: Defines contact functionality for models

```php
interface ModelContactContract
{
    // Contact Information
    public function getPhone(): ?string;
    public function getEmail(): ?string;
    public function getMobile(): ?string;
    public function getFax(): ?string;
    public function getWebsite(): ?string;

    // Contact Management
    public function getAllContacts(): Collection;
    public function getPrimaryContact(): ?array;
    public function getContactByType(string $type): ?string;
    public function hasContact(string $type): bool;

    // Contact Formatting
    public function getFormattedPhone(): ?string;
    public function getFormattedEmail(): ?string;
    public function getContactDisplay(): string;
    public function getContactLinks(): array;

    // Validation
    public function validatePhone(string $phone): bool;
    public function validateEmail(string $email): bool;
    public function normalizePhone(string $phone): string;
}
```

### 4. ModelWithUserContract
**File**: `app/Contracts/ModelWithUserContract.php`
**Purpose**: Models that have user relationships

```php
interface ModelWithUserContract
{
    // User Relationships
    public function user(): BelongsTo;
    public function creator(): BelongsTo;
    public function updater(): BelongsTo;

    // User Information
    public function getUser(): ?UserContract;
    public function getCreator(): ?UserContract;
    public function getUpdater(): ?UserContract;
    public function getUserName(): ?string;

    // User Assignment
    public function assignUser(UserContract $user): self;
    public function unassignUser(): self;
    public function hasUser(): bool;
    public function isOwnedBy(UserContract $user): bool;

    // Audit Trail
    public function getCreatedBy(): ?string;
    public function getUpdatedBy(): ?string;
    public function getLastModifier(): ?UserContract;
    public function getCreationDate(): ?DateTime;
    public function getLastModifiedDate(): ?DateTime;
}
```

### 5. WithStateStatusContract
**File**: `app/Contracts/WithStateStatusContract.php`
**Purpose**: Status and state management for models

```php
interface WithStateStatusContract
{
    // Status Management
    public function getStatus(): string;
    public function setStatus(string $status): self;
    public function getAvailableStatuses(): array;
    public function isStatus(string $status): bool;

    // State Transitions
    public function canTransitionTo(string $status): bool;
    public function transitionTo(string $status): self;
    public function getValidTransitions(): array;
    public function getStatusHistory(): Collection;

    // Status Queries
    public function isActive(): bool;
    public function isInactive(): bool;
    public function isPending(): bool;
    public function isCompleted(): bool;
    public function isCancelled(): bool;

    // Status Display
    public function getStatusLabel(): string;
    public function getStatusColor(): string;
    public function getStatusIcon(): string;
    public function getStatusBadge(): string;

    // Status Events
    public function onStatusChanged(string $from, string $to): void;
    public function beforeStatusChange(string $to): bool;
    public function afterStatusChange(string $from): void;
}
```

### 6. HasRecursiveRelationshipsContract
**File**: `app/Contracts/HasRecursiveRelationshipsContract.php`
**Purpose**: Hierarchical and tree-like model structures

```php
interface HasRecursiveRelationshipsContract
{
    // Parent-Child Relationships
    public function parent(): BelongsTo;
    public function children(): HasMany;
    public function ancestors(): Collection;
    public function descendants(): Collection;

    // Tree Navigation
    public function getParent(): ?self;
    public function getChildren(): Collection;
    public function hasChildren(): bool;
    public function hasParent(): bool;
    public function isRoot(): bool;
    public function isLeaf(): bool;

    // Hierarchy Queries
    public function getDepth(): int;
    public function getLevel(): int;
    public function getRoot(): self;
    public function getLeaves(): Collection;
    public function getSiblings(): Collection;

    // Tree Manipulation
    public function makeRoot(): self;
    public function makeChildOf(self $parent): self;
    public function moveTo(self $parent): self;
    public function moveToRoot(): self;

    // Tree Structure
    public function getTree(): Collection;
    public function getPath(): Collection;
    public function getPathString(string $separator = ' > '): string;
    public function getDescendantsTree(): Collection;
}
```

## 🔧 Contract Implementation Guidelines

### 1. Implementation Requirements

#### Mandatory Methods
All contracts define mandatory methods that must be implemented:
```php
class ExampleModel implements ModelContactContract
{
    // Required implementation
    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    // ... other required methods
}
```

#### Type Safety
All contract methods include proper type hints:
```php
// Correct implementation with proper types
public function hasRole(string|BackedEnum $role): bool
{
    if ($role instanceof BackedEnum) {
        $role = $role->value;
    }
    return $this->roles()->where('name', $role)->exists();
}
```

### 2. Contract Composition

#### Multiple Contract Implementation
Models can implement multiple contracts:
```php
class User extends XotBaseModel implements
    UserContract,
    ModelContactContract,
    WithStateStatusContract
{
    // Implement all required methods from all contracts
}
```

#### Contract Extension
Contracts can extend other contracts:
```php
interface ExtendedUserContract extends UserContract
{
    // Additional methods specific to extended functionality
    public function getBusinessProfile(): ?BusinessProfileContract;
    public function getPreferences(): array;
}
```

### 3. Contract Validation

#### PHPStan Integration
Contracts are validated using PHPStan:
```php
// PHPStan configuration ensures:
// - All contract methods are implemented
// - Return types match contract definitions
// - Parameter types are respected
// - Documentation is consistent
```

#### Runtime Validation
Some contracts include runtime validation:
```php
public function validateImplementation(): bool
{
    // Validate that all required methods exist
    // Check return types at runtime
    // Verify business logic compliance
}
```

## 📊 Contract Usage Patterns

### 1. Service Layer Integration
```php
class UserService
{
    public function createUser(array $data): UserContract
    {
        // Service methods work with contracts, not concrete classes
        $user = app(UserContract::class);
        // ... implementation
        return $user;
    }

    public function updateProfile(UserContract $user, array $data): ProfileContract
    {
        $profile = $user->getProfile();
        // ... implementation
        return $profile;
    }
}
```

### 2. Dependency Injection
```php
class SomeController
{
    public function __construct(
        private UserContract $userRepository,
        private ProfileContract $profileRepository
    ) {}

    public function show(UserContract $user): JsonResponse
    {
        return response()->json([
            'user' => $user->toArray(),
            'profile' => $user->getProfile()?->toArray(),
        ]);
    }
}
```

### 3. Factory Pattern
```php
class ModelFactory
{
    public static function create(string $type): ModelContactContract
    {
        return match ($type) {
            'client' => new Client(),
            'supplier' => new Supplier(),
            'employee' => new Employee(),
            default => throw new InvalidArgumentException("Unknown type: {$type}"),
        };
    }
}
```

## 🧪 Testing Contracts

### 1. Contract Compliance Testing
```php
abstract class ContractTestCase extends TestCase
{
    abstract protected function getContractImplementation(): object;
    abstract protected function getContractInterface(): string;

    public function test_implements_contract(): void
    {
        $implementation = $this->getContractImplementation();
        $interface = $this->getContractInterface();

        $this->assertInstanceOf($interface, $implementation);
    }

    public function test_all_contract_methods_implemented(): void
    {
        $implementation = $this->getContractImplementation();
        $interface = $this->getContractInterface();

        $reflection = new ReflectionClass($interface);
        $methods = $reflection->getMethods();

        foreach ($methods as $method) {
            $this->assertTrue(
                method_exists($implementation, $method->getName()),
                "Method {$method->getName()} not implemented"
            );
        }
    }
}
```

### 2. Contract Behavior Testing
```php
class UserContractTest extends ContractTestCase
{
    protected function getContractImplementation(): UserContract
    {
        return User::factory()->create();
    }

    protected function getContractInterface(): string
    {
        return UserContract::class;
    }

    public function test_user_can_have_profile(): void
    {
        $user = $this->getContractImplementation();
        $profile = Profile::factory()->for($user)->create();

        $this->assertInstanceOf(ProfileContract::class, $user->getProfile());
        $this->assertEquals($profile->id, $user->getProfile()->getId());
    }
}
```

## 🔗 Integration Examples

### 1. Filament Resource Integration
```php
class UserResource extends XotBaseResource
{
    protected static ?string $model = User::class;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Form fields automatically respect UserContract
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->rule(fn (UserContract $record = null) =>
                        $record?->getValidationRules()['name'] ?? 'required'
                    ),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Columns use contract methods
                Tables\Columns\TextColumn::make('display_name')
                    ->formatStateUsing(fn (UserContract $record) =>
                        $record->getProfile()?->getDisplayName() ?? $record->getName()
                    ),
            ]);
    }
}
```

### 2. Business Logic Integration
```php
class AppointmentService
{
    public function scheduleAppointment(
        UserContract $client,
        UserContract $technician,
        DateTime $scheduledDate
    ): AppointmentContract {
        // Business logic uses contracts for flexibility
        if (!$client->hasRole('client')) {
            throw new InvalidArgumentException('User must be a client');
        }

        if (!$technician->hasRole('technician')) {
            throw new InvalidArgumentException('User must be a technician');
        }

        // Create appointment using contract methods
        $appointment = new Appointment([
            'client_id' => $client->getId(),
            'technician_id' => $technician->getId(),
            'scheduled_date' => $scheduledDate,
        ]);

        return $appointment;
    }
}
```

---

*This documentation provides comprehensive guidance for implementing and using contracts within the Xot ecosystem, ensuring type safety and consistency across all modules.*


<a id="contracts-6a37823011"></a>

## Contratti del Modulo Xot

Fonte `contracts.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratti del Modulo Xot"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "contratti del modulo xot xot"
~~~

</details>

# Contratti del Modulo Xot

## Descrizione
Il modulo Xot definisce vari contratti (interfacce) che standardizzano il comportamento dei modelli e delle classi nel sistema Laraxot.

## UserContract

### Ubicazione
`Modules\Xot\Contracts\UserContract`

### Scopo
Definisce l'interfaccia per tutti i modelli User nel sistema, includendo autenticazione, autorizzazione, ruoli, permessi e media.

### Problema Critico Identificato (2025-01-06)

**ERRORE PHPSTAN**: Il metodo `hasPermissionTo()` è utilizzato in tutte le policy ma non è definito nel contratto `UserContract`.

**Impatto**: 350+ errori PHPStan nel modulo User e altri moduli che utilizzano policy.

### Interfacce Estese
```php
interface UserContract extends
    Authenticatable,
    Authorizable,
    CanResetPassword,
    FilamentUser,
    HasTeamsContract,
    ModelContract,
    MustVerifyEmail,
    PassportHasApiTokensContract,
    HasMedia
```

### Metodi Attualmente Definiti
- `profile(): HasOne`
- `getRelationValue($key)`
- `newInstance($attributes = [], $exists = false)`
- `getKey()`
- `hasRole(...): bool`
- `assignRole(...)`
- `removeRole($role)`
- `roles(): BelongsToMany`
- `tenants(): BelongsToMany`

### Metodi Mancanti Identificati
- `hasPermissionTo(string $permission): bool` - **CRITICO**

## Soluzione Proposta

### Opzione 1: Aggiungere hasPermissionTo() al UserContract
```php
/**
 * Check if user has specific permission.
 *
 * @param string $permission
 * @return bool
 */
public function hasPermissionTo(string $permission): bool;
```

### Opzione 2: Estendere Interfaccia Spatie Permission
Fare in modo che il `UserContract` estenda anche l'interfaccia di Spatie Permission che definisce `hasPermissionTo()`.

### Implementazione Corrente
Attualmente tutte le policy assumono che `UserContract` abbia il metodo `hasPermissionTo()` ma non è definito nell'interfaccia.

## Altri Contratti

### ModelContract
Contratto base per tutti i modelli del sistema.

### ProfileContract
Contratto per i profili utente.

### ModelProfileContract
Contratto per modelli che hanno profili.

## Best Practices

1. **Coerenza**: Tutti i metodi utilizzati dalle implementazioni devono essere definiti nel contratto
2. **Documentazione**: Ogni metodo del contratto deve avere PHPDoc completo
3. **Tipizzazione**: Utilizzare tipi specifici invece di mixed quando possibile
4. **Compatibilità**: Mantenere compatibilità con le interfacce Laravel e package esterni

## Implementazione Prioritaria

**ALTA PRIORITÀ**: Risolvere il problema `hasPermissionTo()` per eliminare 350+ errori PHPStan.

## Collegamenti
- [Policy PHPStan Errors](../User/project_docs/policy-phpstan-errors.md)
- [Root PHPStan Errors](../../project_docs/troubleshooting/phpstan-errors.md)
- [Spatie Permission Documentation](https://spatie.be/project_docs/laravel-permission)

*Ultimo aggiornamento: 2025-01-06*


<a id="data-objects-cea6e1030a"></a>

## Data Objects in Laraxot

Fonte `data/data-objects.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Data Objects in Laraxot"
type: note
status: active
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, data]
qmd: "Data Objects in Laraxot"
~~~

</details>

# Data Objects in Laraxot

I Data Objects sono classi che incapsulano dati strutturati utilizzati in tutto il framework Laraxot. Utilizzano la libreria `spatie/laravel-data` e sono progettati per essere immutabili e facilmente trasferibili tra i vari componenti dell'applicazione.

## Cartella canonica

I data object dei moduli vivono in `app/Datas/` e usano il namespace
`Modules\\<Module>\\Datas`. La forma plurale rappresenta il catalogo di contratti
dati del modulo, mantiene il mapping PSR-4 leggibile e separa questi oggetti
riusabili da Action, Model e componenti UI.

`app/Data/` e `app/DTOs/` non sono cartelle canoniche: eventuali residui storici
non vanno riutilizzati né ricreati. Un DTO legacy va migrato in `Datas/`, con
namespace e tutti i consumer aggiornati insieme, rinominato `<Nome>Data` ed esteso
da `Spatie\LaravelData\Data` (`LocationDTO` diventa `LocationData`): il suffisso
`DTO` e' vietato quanto la cartella ([prompt 04](../../../../../bashscripts/docs/prompts/04-datas-not-dtos.md)).

Perche' il plurale: la cartella si ricava dal suffisso della classe, come
`*Action` in `Actions/` e `*Enum` in `Enums/`. L'errore ricorrente nasce dal
default di Spatie (`make:data` genera in `App\Data`); in `laravel/config/data.php`
ora `commands.make.namespace` vale `Datas`. La guardia e'
`tests/Unit/Architecture/DatasFolderConventionTest.php`: fallisce se un file `.php`
sta in `app/` o nei test sotto `Data`, `DTOs`, `DataObjects`, `DataTransferObjects`.
Story: [datas-folder-convention-guard](domain-09.md#datas-folder-convention-guard-story-05034ba811).

## Struttura Tipica di un Data Object

```php
<?php

declare(strict_types=1);

namespace Modules\Xot\Datas;

use Spatie\LaravelData\Data;

class EsempioData extends Data
{
    public function __construct(
        public readonly string $proprieta1,
        public readonly int $proprieta2,
        public readonly array $proprieta3 = []
    ) {
    }

    /**
     * Create a new instance of this Data object.
     *
     * @return static
     */
    public static function make(): static
    {
        return new static();
    }
}
```

## Best Practices

1. **Immutabilità**: Usare `readonly` per le proprietà quando possibile per garantire l'immutabilità.
2. **Tipizzazione**: Specificare sempre i tipi delle proprietà e dei valori di ritorno dei metodi.
3. **Costruttore**: Definire tutte le proprietà nel costruttore, con valori predefiniti quando appropriato.
4. **Metodo `make()`**: Implementare un metodo `make()` che restituisca un'istanza della classe.

## Correzioni comuni per PHPStan

### Correzione per il metodo `make()`

Un errore comune segnalato da PHPStan è il tipo di ritorno del metodo `make()`. La correzione consiste nel sostituire `self` con `static`:

```php
// Errore: PHPStan segnala che il metodo dovrebbe restituire "static" ma restituisce "self"
public static function make(): self
{
    return new self();
}

// Correzione
public static function make(): static
{
    return new static();
}
```

Questa correzione garantisce che quando il metodo viene ereditato da classi figlie, restituisca il tipo corretto della classe figlia.

### Altri errori comuni

- **PHPDoc incompleto per le relazioni Eloquent**: Aggiungere tutti i tipi di template nella documentazione PHPDoc.
- **Accesso a proprietà inesistenti**: Verificare l'esistenza delle proprietà prima dell'accesso.
- **Tipo di ritorno `class-string`**: Usare asserzioni o casting appropriati quando si restituiscono stringhe che rappresentano classi.


<a id="database-guidelines-249ed300b0"></a>

## Linee Guida per i Database in Laraxot

Fonte `database-guidelines.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Linee Guida per i Database in Laraxot"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "linee guida per i database in laraxot xot"
~~~

</details>

# Linee Guida per i Database in Laraxot

Questo documento definisce le best practices per la gestione dei database nel framework Laraxot, inclusa la documentazione, la creazione di modelli e le migrazioni.

## Struttura del Database

### 1. Convenzioni di Nomenclatura

#### Tabelle
- Utilizzare il singolare per le tabelle principali (es. `socio`, `sezione`)
- Utilizzare il plurale per le tabelle pivot (es. `socio_convenzioni`)
- Preferire nomi descrittivi completi piuttosto che abbreviazioni
- Utilizzare underscore per separare le parole (es. `stato_socio`)

#### Colonne
- Chiavi primarie: `id_nome_tabella` (es. `id_socio`, `id_sezione`)
- Chiavi esterne: stesso nome della chiave primaria della tabella referenziata (es. `id_socio`, `id_sezione`)
- Timestamp standard: `created_at`, `updated_at`, `deleted_at`
- Booleani: prefisso `is_` o `has_` (es. `is_active`, `has_documents`)
- Date: suffisso `_at` per datetime, `_date` per date (es. `registration_at`, `birth_date`)

### 2. Tipi di Dati

Per garantire coerenza e compatibilità:

| Concetto | MySQL/MariaDB | In Laravel |
|---------|--------------|------------|
| ID | BIGINT UNSIGNED | bigIncrements() |
| Chiavi esterne | BIGINT UNSIGNED | unsignedBigInteger() |
| Booleani | TINYINT(1) | boolean() |
| Piccoli numeri interi | SMALLINT | smallInteger() |
| Numeri interi | INT | integer() |
| Grandi numeri interi | BIGINT | bigInteger() |
| Decimali | DECIMAL(8,2) | decimal('amount', 8, 2) |
| Stringhe brevi | VARCHAR(255) | string() |
| Stringhe medie | VARCHAR(1000) | string('description', 1000) |
| Testi lunghi | TEXT | text() |
| Testi molto lunghi | LONGTEXT | longText() |
| JSON | JSON | json() |
| Date | DATE | date() |
| Datetime | DATETIME | dateTime() |
| Timestamp | TIMESTAMP | timestamp() |
| Enumerazioni | ENUM | enum('field', ['option1', 'option2']) |

## Documentazione dello Schema

### 1. Schema JSON

Per ogni database, mantenere un file `schema.json` aggiornato che descrive la struttura completa:

```json
{
  "nome_tabella": {
    "columns": {
      "id_nome_tabella": {
        "type": "bigint(20) unsigned",
        "nullable": false,
        "primary": true,
        "auto_increment": true,
        "description": "Chiave primaria identificativa"
      },
      "nome_colonna": {
        "type": "varchar(255)",
        "nullable": true,
        "description": "Descrizione del significato di questa colonna"
      },
      ...
    },
    "indexes": {
      "primary": {
        "columns": ["id_nome_tabella"],
        "type": "PRIMARY"
      },
      "fk_tabella_relazione": {
        "columns": ["id_relazione"],
        "type": "INDEX"
      },
      ...
    },
    "foreign_keys": {
      "fk_nome_relazione": {
        "columns": ["id_relazione"],
        "references": {
          "table": "tabella_referenziata",
          "columns": ["id_tabella_referenziata"]
        },
        "on_update": "CASCADE",
        "on_delete": "RESTRICT"
      },
      ...
    },
    "description": "Questa tabella contiene dati relativi a..."
  },
  ...
}
```

### 2. Documentazione Markdown

Generare e mantenere aggiornata una documentazione dettagliata in formato Markdown per ogni tabella del database:

```markdown
## Tabella: nome_tabella

**Descrizione:** Questa tabella contiene dati relativi a...

### Colonne

| Nome | Tipo | Nullable | Default | Descrizione |
|------|------|----------|---------|-------------|
| id_nome_tabella | BIGINT UNSIGNED | No | AUTO_INCREMENT | Chiave primaria identificativa |
| nome_colonna | VARCHAR(255) | Sì | NULL | Descrizione del significato di questa colonna |
| ... | ... | ... | ... | ... |

### Indici

| Nome | Colonne | Tipo |
|------|---------|------|
| PRIMARY | id_nome_tabella | PRIMARY KEY |
| fk_tabella_relazione | id_relazione | INDEX |
| ... | ... | ... |

### Chiavi Esterne

| Nome | Colonne | Tabella referenziata | Colonne referenziate | On Update | On Delete |
|------|---------|----------------------|---------------------|-----------|-----------|
| fk_nome_relazione | id_relazione | tabella_referenziata | id_tabella_referenziata | CASCADE | RESTRICT |
| ... | ... | ... | ... | ... | ... |
```

### 3. Diagrammi ER

Mantenere diagrammi ER aggiornati per visualizzare le relazioni tra le tabelle:

- Utilizzare strumenti come MySQL Workbench, dbdiagram.io o Lucidchart
- Salvare i diagrammi in formato immagine nella cartella `docs/assets`
- Includere i diagrammi nella documentazione con riferimenti espliciti

## Creazione e Gestione dei Modelli

### 1. Struttura Base dei Modelli

Ogni modello dovrebbe seguire questa struttura base:

```php
<?php

namespace Modules\NomeModulo\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NomeModello extends Model
{
    /**
     * Nome della tabella associata al modello.
     *
     * @var string
     */
    protected $table = 'nome_tabella';

    /**
     * Nome della chiave primaria associata alla tabella.
     *
     * @var string
     */
    protected $primaryKey = 'id_nome_tabella';

    /**
     * Indica se il modello debba essere timestampato.
     *
     * @var bool
     */
    public $timestamps = true; // o false se la tabella non ha i campi created_at e updated_at

    /**
     * Connessione del database da utilizzare.
     *
     * @var string
     */
    protected $connection = 'nome_connessione'; // se diversa dalla default

    /**
     * Gli attributi che sono mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'campo1',
        'campo2',
        // ...
    ];

    /**
     * Gli attributi che dovrebbero essere nascosti per gli array.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'campo_sensibile',
        // ...
    ];

    /**
     * Gli attributi che dovrebbero essere convertiti.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'dati_json' => 'array',
        'data_nascita' => 'date',
        'created_at' => 'datetime',
        // ...
    ];

    /**
     * Gli attributi che dovrebbero essere considerati date.
     *
     * @var array<int, string>
     */
    protected $dates = [
        'data_inizio',
        'data_fine',
        // ...
    ];

    // Relazioni e metodi...
}

## Linee guida sulle Migrazioni

Le migrazioni dei moduli Xot devono seguire le seguenti regole per garantire compatibilità, modularità e compliance con PHPStan livello 10.

## Regola sulle classi anonime
Tutte le migrazioni devono essere dichiarate come **classi anonime** restituite da:

```php
return new class extends XotBaseMigration {
    // ...
};
```

**Mai usare classi nominali:**
```php
// Sbagliato
class CreatePerformanceOptionsTable extends XotBaseMigration {}
```

### Motivazione
- Evita collisioni di nomi
- Favorisce modularità, override, fallback
- Compatibilità con Laravel 8+ e WindSurf
- Compliance PHPStan livello 10

### Warning
- Le classi nominali possono causare errori in ambienti multi-tenant/modulari

### Esempio pratico
```php
return new class extends XotBaseMigration {
    public function up(): void { /* ... */ }
    public function down(): void { /* ... */ }
};
```

**Collegamenti:**
- [Regola Performance](../../Performance/project_docs/database_migrations.md)
- [Regole globali root](../../../project_docs/database_migrations.md)

    /**
     * Ottiene la sezione associata al socio.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function sezione(): BelongsTo
    {
        return $this->belongsTo(Sezione::class, 'id_sezione', 'id_sezione');
    }

    /**
     * Ottiene le convenzioni associate al socio.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function convenzioni(): HasMany
    {
        return $this->hasMany(SocioRichiestaConvenzione::class, 'id_socio', 'id_socio');
    }
```

### 2. Documentazione delle Relazioni

Le relazioni tra modelli dovrebbero essere chiaramente documentate nel codice:

```php
/**
 * Ottiene la sezione associata al socio.
 *
 * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
 */
public function sezione(): BelongsTo
{
    return $this->belongsTo(Sezione::class, 'id_sezione', 'id_sezione');
}

/**
 * Ottiene le convenzioni associate al socio.
 *
 * @return \Illuminate\Database\Eloquent\Relations\HasMany
 */
public function convenzioni(): HasMany
{
    return $this->hasMany(SocioRichiestaConvenzione::class, 'id_socio', 'id_socio');
}
```

### 3. Scopes e Metodi Accessori

Documentare chiaramente gli scopes e i metodi accessori:

```php
/**
 * Scope per filtrare i soci attivi.
 *
 * @param \Illuminate\Database\Eloquent\Builder $query
 * @return \Illuminate\Database\Eloquent\Builder
 */
public function scopeAttivi($query)
{
    return $query->where('is_active', true);
}

/**
 * Get il nome completo del socio.
 *
 * @return string
 */
public function getNomeCompletoAttribute(): string
{
    return "{$this->nome} {$this->cognome}";
}
```

## Migrazioni e Gestione delle Versioni

### 1. Struttura delle Migrazioni

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Nome della tabella.
     *
     * @var string
     */
    protected $table = 'nome_tabella';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create($this->table, function (Blueprint $table) {
            $table->id('id_nome_tabella');
            $table->string('nome', 255)->nullable()->comment('Nome del record');
            // Altri campi...

            // Indici
            $table->index('campo_indicizzato');

            // Chiavi esterne
            $table->foreignId('id_relazione')
                ->constrained('tabella_relazione', 'id_tabella_relazione')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->timestamps(); // created_at e updated_at
        });

        // Commento sulla tabella
        DB::statement("ALTER TABLE `{$this->table}` COMMENT = 'Descrizione della tabella'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists($this->table);
    }
};
```

### 2. Versionamento e Deployment

- Nominare le migrazioni con un prefisso timestamp: `2023_01_15_create_nome_tabella_table.php`
- Non modificare mai una migrazione pubblicata in produzione; creare invece una nuova migrazione
- Documentare le modifiche significative nei commenti della migrazione

```php
/**
 * Migrate name_field da VARCHAR(100) a VARCHAR(255) per supportare nomi più lunghi.
 * Aggiunge anche l'indice su questo campo per migliorare le performance delle query.
 *
 * Issue correlata: #123
 */
public function up(): void
{
    Schema::table($this->table, function (Blueprint $table) {
        $table->string('name_field', 255)->change();
        $table->index('name_field');
    });
}
```

## Strumenti e Comandi Utili

### 1. Generazione Documentazione

```bash
# Genera documentazione dello schema da un file JSON
php artisan xot:generate-db-documentation /path/to/schema.json /path/to/output

# Genera diagramma ER
php artisan schema:generate-diagram --tables=tabella1,tabella2 --path=/path/to/output
```

### 2. Analisi del Database

```bash
# Esporta lo schema del database in JSON
php artisan db:export-schema --connection=nome_connessione --output=/path/to/output.json

# Compara schemi di database
php artisan db:compare-schema /path/to/schema1.json /path/to/schema2.json

# Analizza tabelle e colonne non utilizzate
php artisan db:analyze-usage --connection=nome_connessione
```

## Ottimizzazione e Best Practices

### 1. Performance

- Indici per colonne frequentemente utilizzate nelle clausole WHERE e JOIN
- Evitare indici eccessivi che rallentano le INSERT e UPDATE
- Utilizzare correttamente i tipi di dati (es. BIGINT solo quando necessario)
- Preferire INT o BIGINT rispetto a VARCHAR per le chiavi esterne

### 2. Integrità dei Dati

- Definire vincoli di integrità referenziale a livello di database
- Utilizzare vincoli CHECK quando possibile per validazioni a livello di database
- Definire valori DEFAULT appropriati
- Utilizzare l'attributo UNSIGNED per i campi numerici che non possono essere negativi

### 3. Migrazioni

- Creare migrazioni atomiche che si concentrano su un singolo aspetto
- Testare le migrazioni in ambiente di sviluppo prima del deploy
- Includere sempre il metodo `down()` che ripristina esattamente lo stato precedente
- Utilizzare transaction per le migrazioni complesse

## Troubleshooting Comune

### 1. Problemi di Relazioni

- Verificare che i tipi di dati delle colonne in relazione corrispondano esattamente
- Controllare che le chiavi esterne siano definite correttamente
- Assicurarsi che i nomi delle tabelle e delle colonne siano scritti correttamente nei metodi di relazione

### 2. Problemi di Performance

- Analizzare le query lente con EXPLAIN
- Verificare che ci siano indici appropriati
- Controllare che i tipi di dati siano ottimali per l'uso previsto
- Utilizzare query builder o raw queries per query complesse


<a id="database-guidelines-ef9b97d876"></a>

## Linee Guida per i Database in Laraxot

Fonte `database_guidelines.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Linee Guida per i Database in Laraxot"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "linee guida per i database in laraxot xot"
~~~

</details>

# Linee Guida per i Database in Laraxot

Questo documento definisce le best practices per la gestione dei database nel framework Laraxot, inclusa la documentazione, la creazione di modelli e le migrazioni.

## Struttura del Database

### 1. Convenzioni di Nomenclatura

#### Tabelle
- Utilizzare il singolare per le tabelle principali (es. `socio`, `sezione`)
- Utilizzare il plurale per le tabelle pivot (es. `socio_convenzioni`)
- Preferire nomi descrittivi completi piuttosto che abbreviazioni
- Utilizzare underscore per separare le parole (es. `stato_socio`)

#### Colonne
- Chiavi primarie: `id_nome_tabella` (es. `id_socio`, `id_sezione`)
- Chiavi esterne: stesso nome della chiave primaria della tabella referenziata (es. `id_socio`, `id_sezione`)
- Timestamp standard: `created_at`, `updated_at`, `deleted_at`
- Booleani: prefisso `is_` o `has_` (es. `is_active`, `has_documents`)
- Date: suffisso `_at` per datetime, `_date` per date (es. `registration_at`, `birth_date`)

### 2. Tipi di Dati

Per garantire coerenza e compatibilità:

| Concetto | MySQL/MariaDB | In Laravel |
|---------|--------------|------------|
| ID | BIGINT UNSIGNED | bigIncrements() |
| Chiavi esterne | BIGINT UNSIGNED | unsignedBigInteger() |
| Booleani | TINYINT(1) | boolean() |
| Piccoli numeri interi | SMALLINT | smallInteger() |
| Numeri interi | INT | integer() |
| Grandi numeri interi | BIGINT | bigInteger() |
| Decimali | DECIMAL(8,2) | decimal('amount', 8, 2) |
| Stringhe brevi | VARCHAR(255) | string() |
| Stringhe medie | VARCHAR(1000) | string('description', 1000) |
| Testi lunghi | TEXT | text() |
| Testi molto lunghi | LONGTEXT | longText() |
| JSON | JSON | json() |
| Date | DATE | date() |
| Datetime | DATETIME | dateTime() |
| Timestamp | TIMESTAMP | timestamp() |
| Enumerazioni | ENUM | enum('field', ['option1', 'option2']) |

## Documentazione dello Schema

### 1. Schema JSON

Per ogni database, mantenere un file `schema.json` aggiornato che descrive la struttura completa:

```json
{
  "nome_tabella": {
    "columns": {
      "id_nome_tabella": {
        "type": "bigint(20) unsigned",
        "nullable": false,
        "primary": true,
        "auto_increment": true,
        "description": "Chiave primaria identificativa"
      },
      "nome_colonna": {
        "type": "varchar(255)",
        "nullable": true,
        "description": "Descrizione del significato di questa colonna"
      },
      ...
    },
    "indexes": {
      "primary": {
        "columns": ["id_nome_tabella"],
        "type": "PRIMARY"
      },
      "fk_tabella_relazione": {
        "columns": ["id_relazione"],
        "type": "INDEX"
      },
      ...
    },
    "foreign_keys": {
      "fk_nome_relazione": {
        "columns": ["id_relazione"],
        "references": {
          "table": "tabella_referenziata",
          "columns": ["id_tabella_referenziata"]
        },
        "on_update": "CASCADE",
        "on_delete": "RESTRICT"
      },
      ...
    },
    "description": "Questa tabella contiene dati relativi a..."
  },
  ...
}
```

### 2. Documentazione Markdown

Generare e mantenere aggiornata una documentazione dettagliata in formato Markdown per ogni tabella del database:

```markdown
## Tabella: nome_tabella

**Descrizione:** Questa tabella contiene dati relativi a...

### Colonne

| Nome | Tipo | Nullable | Default | Descrizione |
|------|------|----------|---------|-------------|
| id_nome_tabella | BIGINT UNSIGNED | No | AUTO_INCREMENT | Chiave primaria identificativa |
| nome_colonna | VARCHAR(255) | Sì | NULL | Descrizione del significato di questa colonna |
| ... | ... | ... | ... | ... |

### Indici

| Nome | Colonne | Tipo |
|------|---------|------|
| PRIMARY | id_nome_tabella | PRIMARY KEY |
| fk_tabella_relazione | id_relazione | INDEX |
| ... | ... | ... |

### Chiavi Esterne

| Nome | Colonne | Tabella referenziata | Colonne referenziate | On Update | On Delete |
|------|---------|----------------------|---------------------|-----------|-----------|
| fk_nome_relazione | id_relazione | tabella_referenziata | id_tabella_referenziata | CASCADE | RESTRICT |
| ... | ... | ... | ... | ... | ... |
```

### 3. Diagrammi ER

Mantenere diagrammi ER aggiornati per visualizzare le relazioni tra le tabelle:

- Utilizzare strumenti come MySQL Workbench, dbdiagram.io o Lucidchart
- Salvare i diagrammi in formato immagine nella cartella `docs/assets`
- Includere i diagrammi nella documentazione con riferimenti espliciti

## Creazione e Gestione dei Modelli

### 1. Struttura Base dei Modelli

Ogni modello dovrebbe seguire questa struttura base:

```php
<?php

namespace Modules\NomeModulo\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NomeModello extends Model
{
    /**
     * Nome della tabella associata al modello.
     *
     * @var string
     */
    protected $table = 'nome_tabella';

    /**
     * Nome della chiave primaria associata alla tabella.
     *
     * @var string
     */
    protected $primaryKey = 'id_nome_tabella';

    /**
     * Indica se il modello debba essere timestampato.
     *
     * @var bool
     */
    public $timestamps = true; // o false se la tabella non ha i campi created_at e updated_at

    /**
     * Connessione del database da utilizzare.
     *
     * @var string
     */
    protected $connection = 'nome_connessione'; // se diversa dalla default

    /**
     * Gli attributi che sono mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'campo1',
        'campo2',
        // ...
    ];

    /**
     * Gli attributi che dovrebbero essere nascosti per gli array.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'campo_sensibile',
        // ...
    ];

    /**
     * Gli attributi che dovrebbero essere convertiti.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'dati_json' => 'array',
        'data_nascita' => 'date',
        'created_at' => 'datetime',
        // ...
    ];

    /**
     * Gli attributi che dovrebbero essere considerati date.
     *
     * @var array<int, string>
     */
    protected $dates = [
        'data_inizio',
        'data_fine',
        // ...
    ];

    // Relazioni e metodi...
}

## Linee guida sulle Migrazioni

Le migrazioni dei moduli Xot devono seguire le seguenti regole per garantire compatibilità, modularità e compliance con PHPStan livello 10.

## Regola sulle classi anonime
Tutte le migrazioni devono essere dichiarate come **classi anonime** restituite da:

```php
return new class extends XotBaseMigration {
    // ...
};
```

**Mai usare classi nominali:**
```php
// Sbagliato
class CreatePerformanceOptionsTable extends XotBaseMigration {}
```

### Motivazione
- Evita collisioni di nomi
- Favorisce modularità, override, fallback
- Compatibilità con Laravel 8+ e WindSurf
- Compliance PHPStan livello 10

### Warning
- Le classi nominali possono causare errori in ambienti multi-tenant/modulari

### Esempio pratico
```php
return new class extends XotBaseMigration {
    public function up(): void { /* ... */ }
    public function down(): void { /* ... */ }
};
```

**Collegamenti:**
- [Regola Performance](../../Performance/project_docs/database_migrations.md)
- [Regole globali root](../../../project_docs/database_migrations.md)

    /**
     * Ottiene la sezione associata al socio.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function sezione(): BelongsTo
    {
        return $this->belongsTo(Sezione::class, 'id_sezione', 'id_sezione');
    }

    /**
     * Ottiene le convenzioni associate al socio.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function convenzioni(): HasMany
    {
        return $this->hasMany(SocioRichiestaConvenzione::class, 'id_socio', 'id_socio');
    }
```

### 2. Documentazione delle Relazioni

Le relazioni tra modelli dovrebbero essere chiaramente documentate nel codice:

```php
/**
 * Ottiene la sezione associata al socio.
 *
 * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
 */
public function sezione(): BelongsTo
{
    return $this->belongsTo(Sezione::class, 'id_sezione', 'id_sezione');
}

/**
 * Ottiene le convenzioni associate al socio.
 *
 * @return \Illuminate\Database\Eloquent\Relations\HasMany
 */
public function convenzioni(): HasMany
{
    return $this->hasMany(SocioRichiestaConvenzione::class, 'id_socio', 'id_socio');
}
```

### 3. Scopes e Metodi Accessori

Documentare chiaramente gli scopes e i metodi accessori:

```php
/**
 * Scope per filtrare i soci attivi.
 *
 * @param \Illuminate\Database\Eloquent\Builder $query
 * @return \Illuminate\Database\Eloquent\Builder
 */
public function scopeAttivi($query)
{
    return $query->where('is_active', true);
}

/**
 * Get il nome completo del socio.
 *
 * @return string
 */
public function getNomeCompletoAttribute(): string
{
    return "{$this->nome} {$this->cognome}";
}
```

## Migrazioni e Gestione delle Versioni

### 1. Struttura delle Migrazioni

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Nome della tabella.
     *
     * @var string
     */
    protected $table = 'nome_tabella';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create($this->table, function (Blueprint $table) {
            $table->id('id_nome_tabella');
            $table->string('nome', 255)->nullable()->comment('Nome del record');
            // Altri campi...

            // Indici
            $table->index('campo_indicizzato');

            // Chiavi esterne
            $table->foreignId('id_relazione')
                ->constrained('tabella_relazione', 'id_tabella_relazione')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->timestamps(); // created_at e updated_at
        });

        // Commento sulla tabella
        DB::statement("ALTER TABLE `{$this->table}` COMMENT = 'Descrizione della tabella'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists($this->table);
    }
};
```

### 2. Versionamento e Deployment

- Nominare le migrazioni con un prefisso timestamp: `2023_01_15_create_nome_tabella_table.php`
- Non modificare mai una migrazione pubblicata in produzione; creare invece una nuova migrazione
- Documentare le modifiche significative nei commenti della migrazione

```php
/**
 * Migrate name_field da VARCHAR(100) a VARCHAR(255) per supportare nomi più lunghi.
 * Aggiunge anche l'indice su questo campo per migliorare le performance delle query.
 *
 * Issue correlata: #123
 */
public function up(): void
{
    Schema::table($this->table, function (Blueprint $table) {
        $table->string('name_field', 255)->change();
        $table->index('name_field');
    });
}
```

## Strumenti e Comandi Utili

### 1. Generazione Documentazione

```bash
# Genera documentazione dello schema da un file JSON
php artisan xot:generate-db-documentation /path/to/schema.json /path/to/output

# Genera diagramma ER
php artisan schema:generate-diagram --tables=tabella1,tabella2 --path=/path/to/output
```

### 2. Analisi del Database

```bash
# Esporta lo schema del database in JSON
php artisan db:export-schema --connection=nome_connessione --output=/path/to/output.json

# Compara schemi di database
php artisan db:compare-schema /path/to/schema1.json /path/to/schema2.json

# Analizza tabelle e colonne non utilizzate
php artisan db:analyze-usage --connection=nome_connessione
```

## Ottimizzazione e Best Practices

### 1. Performance

- Indici per colonne frequentemente utilizzate nelle clausole WHERE e JOIN
- Evitare indici eccessivi che rallentano le INSERT e UPDATE
- Utilizzare correttamente i tipi di dati (es. BIGINT solo quando necessario)
- Preferire INT o BIGINT rispetto a VARCHAR per le chiavi esterne

### 2. Integrità dei Dati

- Definire vincoli di integrità referenziale a livello di database
- Utilizzare vincoli CHECK quando possibile per validazioni a livello di database
- Definire valori DEFAULT appropriati
- Utilizzare l'attributo UNSIGNED per i campi numerici che non possono essere negativi

### 3. Migrazioni

- Creare migrazioni atomiche che si concentrano su un singolo aspetto
- Testare le migrazioni in ambiente di sviluppo prima del deploy
- Includere sempre il metodo `down()` che ripristina esattamente lo stato precedente
- Utilizzare transaction per le migrazioni complesse

## Troubleshooting Comune

### 1. Problemi di Relazioni

- Verificare che i tipi di dati delle colonne in relazione corrispondano esattamente
- Controllare che le chiavi esterne siano definite correttamente
- Assicurarsi che i nomi delle tabelle e delle colonne siano scritti correttamente nei metodi di relazione

### 2. Problemi di Performance

- Analizzare le query lente con EXPLAIN
- Verificare che ci siano indici appropriati
- Controllare che i tipi di dati siano ottimali per l'uso previsto
- Utilizzare query builder o raw queries per query complesse


<a id="action-conversion-8f095a17d7"></a>

## BMAD: Xot: Action conversion (Services → Queueable Actions, framework wave)

Fonte `decisions/action-conversion.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: decision
title: "BMAD: Xot: Action conversion (Services → Queueable Actions, framework wave)"
status: verified
updated: 2026-10-20
date: 2026-10-20
module: Xot
tags: [xot, actions, queueable-action, services-to-actions, framework, no-services, bmad, verified]
related:
  - ../bmad/brainstorming-services-to-actions-wave.md
  - ../stories/services-to-actions-global-wave.story.md
  - ../decision-log.md
qmd: "decisione bmad   xot: action conversion (framework base) xot"
~~~

</details>

# Decisione BMAD: Xot: Action conversion (framework base)

## Perché esiste questo file
Documenta la conversione dei servizi framework (`Xot`) da `app/Services/` (assente per policy) verso `app/Actions/` (62 Actions). Il modulo Xot è il base framework per tutti gli altri moduli (`BaseResource`, `BasePage`, `BasePanelProvider`, dispatcher, contratti, traduzioni).

## Scopo
- Confermare `Modules/Xot/app/Services/` assente per policy (ratchet `archAllowedServicesDirs()` = `[]`)
- Registrare che `app/Actions/` contiene 62 classi Action (`ConfigAction`, `ArrayAction`, `Blade/`, `Artisan/`, `Composer/`, `Debug/`, `Export/`, `AI/`)
- Documentare che `BaseResource`, `BasePage`, `BasePanelProvider` restano come contratti/framework (non Actions), ma tutta la logica operativa vive in Actions

## Decisione
**Choose:** `app/Services/` assente; logica operativa in `app/Actions/` (62 file); contratti framework (`Contracts/`, `Models/`, `BaseResource`, `BasePage`, `BasePanelProvider`) mantenuti come layer infrastrutturale.

**Over:** mantenere `app/Services/` come layer «infrastrutturale» separato; ricreare `Service` wrapper per dispatcher/transazioni.

**Because:**
- Regola No-Services: anche il framework base non deve avere eccezioni; `Service` = monolite stateful senza confini
- `QueueableAction` fornisce `execute()` tipizzato, accodabile, testabile, conforme a `Spatie\LaravelQueueableAction`
- 0 chiamanti `app/Services/` in produzione (`find Modules/Xot/app/Services/` = 0)
- Equivalenza dimostrata: `Actions/` copre dispatcher (`ExecuteArtisanCommandAction`, `ConfigAction`), array (`ArrayAction`), blade (`Blade/`), AI (`AI/`), composer (`Composer/`)

## Verifica
- `find Modules/Xot/app/Services/` = 0 file, 0 directory
- `find Modules/Xot/app/Actions/` = 62 file (subdir incluse)
- `php artisan about` parte; `php artisan test` passa; PHPStan `analyse Modules` → 0 errori (wave3)
- `docs/INDEX.md` aggiornato con status verified, date 2026-10-20, link a `docs/decisions/action-conversion.md`

## Non appianato / Open
- `Service/` (directory storica) mantenuta solo come riferimento architetturale (`service-provider.md`, `service-providers.md`), non come `app/Services/`
- `bmad/brainstorming-services-to-actions-wave.md` traccia la storia della conversione a livello globale


<a id="data-objects-372538ed47"></a>

## Spatie Laravel Data Objects

Fonte `development/data-objects.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Spatie Laravel Data Objects"
type: note
status: unverified
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, development]
qmd: "Spatie Laravel Data Objects"
~~~

</details>

# Spatie Laravel Data Objects

## Introduzione

Spatie Laravel Data è il nostro standard per la gestione dei Data Transfer Objects (DTO). Questo approccio garantisce:
- Tipizzazione stretta
- Validazione integrata
- Immutabilità dei dati
- Serializzazione consistente

## Implementazione Standard

### Struttura Base
```php
declare(strict_types=1);

namespace Modules\Performance\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation;

class PerformanceData extends Data
{
    public function __construct(
        #[Validation('required|string|max:255')]
        public readonly string $nome,

        #[Validation('required|numeric|min:0|max:100')]
        public readonly float $punteggio,

        #[Validation('nullable|date')]
        public readonly ?Carbon $data_valutazione = null,
    ) {}
}
```

### Best Practices

1. **Immutabilità**
   - Utilizzare sempre `readonly` per le proprietà
   - Implementare metodi `with` per modifiche
   ```php
   public function withPunteggio(float $punteggio): self
   {
       return new self(
           nome: $this->nome,
           punteggio: $punteggio,
           data_valutazione: $this->data_valutazione,
       );
   }
   ```

2. **Validazione**
   - Utilizzare gli attributi Validation
   - Definire regole chiare e specifiche
   - Includere messaggi di errore in italiano

3. **Casting**
   ```php
   protected function casts(): array
   {
       return [
           'data_valutazione' => Carbon::class,
           'punteggio' => 'float',
       ];
   }
   ```

4. **Computed Properties**
   ```php
   public function computed(): array
   {
       return [
           'status' => fn () => $this->calculateStatus(),
       ];
   }
   ```

### Utilizzo con Actions

```php
declare(strict_types=1);

class UpdatePerformanceAction
{
    use QueueableAction;

    public function execute(PerformanceData $data): Performance
    {
        return Performance::create([
            'nome' => $data->nome,
            'punteggio' => $data->punteggio,
            'data_valutazione' => $data->data_valutazione,
        ]);
    }
}
```

### Integrazione con Filament

```php
use Filament\Forms;

class PerformanceResource extends XotBaseResource
{
    public static function getFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('nome')
                ->required()
                ->string()
                ->maxLength(255),

            Forms\Components\TextInput::make('punteggio')
                ->required()
                ->numeric()
                ->min(0)
                ->max(100),

            Forms\Components\DatePicker::make('data_valutazione')
                ->nullable(),
        ];
    }
}
```

### Testing

```php
declare(strict_types=1);

class PerformanceDataTest extends TestCase
{
    public function test_creates_valid_performance_data(): void
    {
        $data = new PerformanceData(
            nome: 'Test Performance',
            punteggio: 85.5,
            data_valutazione: now(),
        );

        $this->assertInstanceOf(PerformanceData::class, $data);
        $this->assertEquals('Test Performance', $data->nome);
        $this->assertEquals(85.5, $data->punteggio);
    }

    public function test_validates_punteggio_range(): void
    {
        $this->expectException(ValidationException::class);

        new PerformanceData(
            nome: 'Test',
            punteggio: 101, // Oltre il massimo consentito
        );
    }
}
```

### Trasformazioni

```php
declare(strict_types=1);

class PerformanceData extends Data
{
    public static function fromRequest(Request $request): self
    {
        return new self(
            nome: $request->input('nome'),
            punteggio: (float) $request->input('punteggio'),
            data_valutazione: $request->has('data_valutazione')
                ? Carbon::parse($request->input('data_valutazione'))
                : null,
        );
    }

    public function toArray(): array
    {
        return [
            'nome' => $this->nome,
            'punteggio' => $this->punteggio,
            'data_valutazione' => $this->data_valutazione?->toDateString(),
        ];
    }
}
```

### Validazione Complessa

```php
declare(strict_types=1);

class PerformanceData extends Data
{
    public static function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'punteggio' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
                new ValidPunteggio(), // Custom rule
            ],
            'data_valutazione' => ['nullable', 'date', 'before_or_equal:today'],
        ];
    }

    public static function messages(): array
    {
        return [
            'punteggio.min' => 'Il punteggio non può essere inferiore a 0',
            'punteggio.max' => 'Il punteggio non può essere superiore a 100',
        ];
    }
}
```

### Nesting e Collezioni

```php
declare(strict_types=1);

class ValutazioneData extends Data
{
    public function __construct(
        public readonly PerformanceData $performance,
        /** @var \Illuminate\Support\Collection<int, CommentoData> */
        public readonly Collection $commenti,
    ) {}

    public static function validate(array $data): array
    {
        return validator($data, [
            'performance' => ['required', 'array'],
            'commenti' => ['array'],
            'commenti.*.testo' => ['required', 'string'],
        ])->validate();
    }
}

```


<a id="queueable-actions-63508ceb2c"></a>

## Spatie QueueableActions

Fonte `development/queueable-actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Spatie QueueableActions"
type: note
status: unverified
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, development]
qmd: "Spatie QueueableActions"
~~~

</details>

# Spatie QueueableActions

## Introduzione

In Laraxot, preferiamo l'utilizzo di Spatie QueueableActions rispetto ai tradizionali Services. Questo approccio offre numerosi vantaggi in termini di manutenibilità, testabilità e scalabilità del codice.

## Implementazione Standard

### Struttura Base

```php
declare(strict_types=1);

namespace Modules\ModuleName\Actions;

use Spatie\QueueableAction\QueueableAction;

class CreateExampleAction
{
    use QueueableAction;

    public function execute(ExampleData $data): Example
    {
        // Implementazione
    }
}
```

### Vantaggi Principali

1. **Responsabilità Singola**
   - Ogni action ha uno scopo ben definito
   - Facilita la comprensione e la manutenzione
   - Migliora la leggibilità del codice

2. **Testabilità**
   - Facile da testare in isolamento
   - Dipendenze chiare e limitate
   - Mocking semplificato

3. **Accodamento**
   - Possibilità di eseguire in background
   - Gestione automatica delle code
   - Retry in caso di fallimento

4. **Composizione**
   - Combinare actions per operazioni complesse
   - Riutilizzo del codice
   - Separazione delle responsabilità

## Best Practices

### 1. Naming Conventions

- Utilizzare nomi che descrivono l'azione (verbo + sostantivo)
- Esempi: `CreateUserAction`, `UpdateProfileAction`, `SendNotificationAction`

### 2. Dependency Injection

```php
declare(strict_types=1);

class SendNotificationAction
{
    use QueueableAction;

    public function __construct(
        private readonly NotificationService $notificationService,
    ) {}

    public function execute(NotificationData $data): void
    {
        $this->notificationService->send($data);
    }
}
```

### 3. Integrazione con Data Objects

```php
declare(strict_types=1);

class UpdateUserAction
{
    use QueueableAction;

    public function execute(UserData $userData): User
    {
        $user = User::findOrFail($userData->id);

        $user->update([
            'name' => $userData->name,
            'email' => $userData->email,
        ]);

        return $user;
    }
}
```

### 4. Accodamento

```php
// Nel controller o in un'altra action
$updateUserAction->onQueue('users')->execute($userData);
```

### 5. Composizione di Actions

```php
declare(strict_types=1);

class RegisterUserAction
{
    use QueueableAction;

    public function __construct(
        private readonly CreateUserAction $createUserAction,
        private readonly SendWelcomeEmailAction $sendWelcomeEmailAction,
    ) {}

    public function execute(UserData $userData): User
    {
        $user = $this->createUserAction->execute($userData);
        $this->sendWelcomeEmailAction->execute($user);

        return $user;
    }
}
```

## Testing

```php
declare(strict_types=1);

class CreateUserActionTest extends TestCase
{
    public function test_creates_user_correctly(): void
    {
        // Arrange
        $action = app(CreateUserAction::class);
        $userData = new UserData(
            name: 'Test User',
            email: 'test@example.com',
        );

        // Act
        $user = $action->execute($userData);

        // Assert
        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals('Test User', $user->name);
        $this->assertEquals('test@example.com', $user->email);
    }
}
```

## Confronto con i Services

| Aspetto | QueueableActions | Services |
|---------|------------------|----------|
| Responsabilità | Singola, ben definita | Spesso multiple |
| Testabilità | Alta | Media |
| Accodamento | Integrato | Richiede implementazione |
| Riutilizzo | Facile | Variabile |
| Manutenibilità | Alta | Media |
| Comprensibilità | Alta | Media |

## Casi d'Uso Comuni

1. **Operazioni CRUD**
   - `CreateResourceAction`
   - `UpdateResourceAction`
   - `DeleteResourceAction`

2. **Processi di Business**
   - `ApproveRequestAction`
   - `CalculateTotalsAction`
   - `GenerateReportAction`

3. **Integrazioni Esterne**
   - `SyncWithExternalServiceAction`
   - `ImportDataAction`
   - `ExportDataAction`

4. **Notifiche**
   - `SendEmailAction`
   - `SendPushNotificationAction`
   - `SendSmsAction`

## Conclusioni

L'utilizzo di Spatie QueueableActions rappresenta un approccio moderno e efficace alla gestione della logica di business in Laravel. Questo pattern promuove la scrittura di codice pulito, testabile e manutenibile, allineandosi perfettamente con i principi di Domain-Driven Design e SOLID.


<a id="architecture-67c466eb60"></a>

## Architettura ECC nell'ambiente Codex

Fonte `ecc/architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Architettura ECC nell'ambiente Codex"
type: guide
module: Xot
status: active
created: 2026-10-28
updated: 2026-10-28
tags: [ecc, codex, architecture]
qmd: "ECC Codex marketplace plugin skills MCP hook architettura"
related:
  - ./00-index.md
  - ./security-and-hooks.md
~~~

</details>

# Architettura ECC nell'ambiente Codex

ECC (Everything Claude Code) è un insieme multipiattaforma di workflow, skill,
configurazioni MCP e hook. Il nome nasce da Claude Code, ma il repository include
percorsi plugin nativi per più harness. In questo host ECC è attivo sia in Claude
Code sia in Codex; ciascun harness mantiene cache, hook, skill e configurazione
indipendenti. Per Codex PTVX usa il plugin nativo e non importa tutta la
configurazione Claude né adotta lo script legacy di sync.

## Componenti installati

Il marketplace Codex `ecc` punta al repository upstream ufficiale. Il plugin
`ecc@ecc` scarica il manifest e gli asset nella cache del `CODEX_HOME` attivo, qui
`/home/zorin/.codex/plugins/cache/ecc/ecc/2.2.3`.

Il manifest `plugin.json` collega:

- `skills/`: workflow riutilizzabili; ECC ne dichiara 281 per la superficie Codex
  della release ispezionata;
- `.mcp.json`: server MCP opzionali esposti dal plugin;
- `hooks/codex-hooks.json`: adattamento nativo e ristretto degli eventi supportati
  da Codex;
- asset grafici e metadati di presentazione.

La registrazione del plugin è abilitata a livello di `CODEX_HOME`, quindi vale per
le sessioni Codex che usano quell'home. Le skill diventano disponibili al runtime
Codex dopo il riavvio o il caricamento di una nuova sessione.

## Cosa non viene portato nel progetto

Il plugin Codex non copia le proprie istruzioni root `AGENTS.md`, `.codex/config.toml` o i
file ruolo del checkout ECC dentro PTVX. Questi file sono esempi di configurazione
upstream e possono impostare convenzioni o gate non compatibili con il repository.
La configurazione di progetto resta quella già presente in `AGENTS.md` e nei file
Codex locali eventualmente tracciati da PTVX.

Non viene installato il layer legacy `sync-ecc-to-codex.sh`: esso fonde file nella
home Codex e duplicherebbe la superficie fornita dal plugin nativo.

## Fonti e versione

La documentazione è una mappa operativa, non una copia del manuale upstream. In caso
di differenza, fare riferimento alla release installata e alla documentazione ECC:

- [Repository ECC](https://github.com/affaan-m/ECC)
- [`README.md`, supporto multi-harness](https://github.com/affaan-m/ECC/blob/main/README.md)
- [Note del plugin nativo](https://github.com/affaan-m/ECC/blob/main/.codex-plugin/README.md)
- [Licenza MIT](https://github.com/affaan-m/ECC/blob/main/LICENSE)

Registrazione, cache e release sono stati verificati il 28 ottobre 2026. Il checkout
di studio era al commit `25278e7d7b6cf6e6a4e7a6c8e10f14ff22f0eb5b`; la versione
installata è `2.2.3`.


<a id="eloquent-models-critical-rules-4dab70ed78"></a>

## Eloquent Models - Regole Critiche per Laraxot PTVX

Fonte `eloquent-models-critical-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Eloquent Models - Regole Critiche per Laraxot PTVX"
type: note
status: unverified
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, docs]
qmd: "Eloquent Models - Regole Critiche per Laraxot PTVX"
~~~

</details>

# Eloquent Models - Regole Critiche per Laraxot PTVX

## DIVIETO ASSOLUTO: property_exists() con Modelli Eloquent

### Errore Gravissimo Identificato
L'uso di `property_exists()` sui modelli Eloquent è categoricamente vietato e rappresenta un errore architetturale grave.

### Motivazione Tecnica
I modelli Eloquent utilizzano il pattern delle proprietà magiche:
- I campi del database sono accessibili tramite `__get()` e `__set()`
- NON sono proprietà PHP reali della classe
- `property_exists()` restituisce sempre `false` per i campi del database
- Causa logica di validazione completamente errata

### Alternative Corrette per Laraxot PTVX

#### 1. Verificare Attributi del Modello
```php
// ✅ Verificare se un attributo esiste nel modello
if ($model->hasAttribute('field_name')) {
    // logica corretta
}

// ✅ Verificare se un campo è fillable
if ($model->isFillable('field_name')) {
    // logica corretta per campi modificabili
}

// ✅ Verificare se un attributo è stato impostato
if (isset($model->field_name)) {
    // verifica se l'attributo ha un valore
}

// ✅ Verificare se un attributo non è null
if (!is_null($model->field_name)) {
    // verifica valore non null
}
```

#### 2. Verificare Struttura Database
```php
use Illuminate\Support\Facades\Schema;

// ✅ Verificare se una colonna esiste nella tabella
if (Schema::hasColumn($model->getTable(), 'field_name')) {
    // verifica struttura database
}

// ✅ Ottenere tutte le colonne di una tabella
$columns = Schema::getColumnListing($model->getTable());
if (in_array('field_name', $columns)) {
    // verifica presenza colonna
}
```

#### 3. Verificare Cast e Configurazioni
```php
// ✅ Verificare se un attributo è nel cast
if (array_key_exists('field_name', $model->getCasts())) {
    // verifica configurazione cast
}

// ✅ Verificare se una relazione esiste
if (method_exists($model, 'relationshipName')) {
    // verifica esistenza relazione
}
```

### Esempi di Codice VIETATO

```php
// ❌ GRAVEMENTE ERRATO - MAI USARE
if (property_exists($model, 'email')) {
    // Questa condizione è SEMPRE false per campi database
    $model->email = $value;
}

// ❌ GRAVEMENTE ERRATO - MAI USARE
$hasField = property_exists($user, 'name'); // Sempre false!

// ❌ GRAVEMENTE ERRATO - MAI USARE
if (property_exists($model, 'created_at')) {
    // Non funzionerà mai come previsto
}
```

### Pattern di Migrazione

#### Prima (Codice Errato)
```php
foreach ($fields as $field => $value) {
    if (property_exists($model, $field)) {
        $model->$field = $value;
    }
}
```

#### Dopo (Codice Corretto)
```php
foreach ($fields as $field => $value) {
    if ($model->isFillable($field)) {
        $model->$field = $value;
    }
}
// OPPURE per verifiche più rigorose
foreach ($fields as $field => $value) {
    if (Schema::hasColumn($model->getTable(), $field)) {
        $model->$field = $value;
    }
}
```

### Impatto nell'Architettura Laraxot

#### Problemi Causati
- Rottura della logica di validazione nei BaseModel
- Comportamenti imprevedibili nei trait modulari
- Errori silenti difficili da tracciare
- Violazione dei principi di isolamento modulare

#### Aree Critiche da Verificare
1. **BaseModel di ogni modulo**: Verificare metodi di validazione
2. **Trait condivisi**: Controllare logiche di verifica attributi
3. **Action e Data Objects**: Verificare mapping dei campi
4. **Filament Resources**: Controllare schema form e validazioni

### Regole di Controllo Qualità

#### Checklist Pre-Commit
- [ ] Nessun uso di `property_exists()` sui modelli
- [ ] Uso corretto di `hasAttribute()` per verifiche
- [ ] Uso corretto di `isFillable()` per campi modificabili
- [ ] Uso corretto di `Schema::hasColumn()` per struttura DB
- [ ] Test di regressione per logiche modificate

#### PHPStan Integration
Aggiungere regola personalizzata per rilevare `property_exists()` sui modelli:
```php
// phpstan.neon
rules:
    - App\PHPStan\Rules\NoPropertyExistsOnEloquentModelsRule
```

### Testing Considerations

#### Test Corretti
```php
// ✅ Test assertions corrette
$this->assertTrue($model->hasAttribute('field_name'));
$this->assertTrue($model->isFillable('field_name'));
$this->assertTrue(isset($model->field_name));

// ❌ Test assertions errate
$this->assertTrue(property_exists($model, 'field_name')); // Sempre false
```

### Documentazione Correlata
- [Root Docs: Eloquent Models Property Verification](../../../docs/eloquent-models-property-verification.md)
- [.cursor/rules/property_exists_eloquent_models.mdc](../../../.cursor/rules/property_exists_eloquent_models.mdc)
- [.windsurf/rules/property_exists_eloquent_models.mdc](../../../.windsurf/rules/property_exists_eloquent_models.mdc)
- [Laravel AI Guidelines](../../.ai/guidelines/eloquent_models_property_verification.md)

### Azioni Immediate Richieste
1. Audit completo del codebase per `property_exists()`
2. Sostituzione immediata con alternative corrette
3. Aggiornamento di tutti i test dipendenti
4. Verifica di logiche correlate nei trait e BaseModel
5. Aggiornamento documentazione moduli specifici

*Ultimo aggiornamento: agosto 2025 - Regola critica per architettura Laraxot PTVX*


<a id="export-xls-action-business-logic-e81bbd5cfe"></a>

## export xls action business logic

Fonte `export-xls-action-business-logic.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "export xls action business logic"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "export xls action business logic xot"
~~~

</details>




<a id="relationx-sqlite-cross-database-fix-6b6516ef3a"></a>

## RelationX SQLite Cross-Database Fix

Fonte `fixes/relationx_sqlite_cross_database_fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "RelationX SQLite Cross-Database Fix"
type: note
status: unverified
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, fixes]
qmd: "RelationX SQLite Cross-Database Fix"
~~~

</details>

# RelationX SQLite Cross-Database Fix

## Problema Risolto

**Data**: 26 Settembre 2025
**Errore**: `SQLSTATE[HY000]: General error: 1 no such table: quaeris_data.customer_user`

## Causa Radice

Il trait `RelationX` aggiungeva automaticamente il prefisso del database al nome della tabella pivot (`quaeris_data.customer_user`) per le relazioni cross-database. Questo approccio funziona con MySQL ma non con SQLite, che non supporta la sintassi `database.table`.

## Soluzione Implementata

### File Modificato
`/var/www/_bases/base_quaeris_fila4_mono/laravel/Modules/Xot/app/Models/Traits/RelationX.php`

### Correzione Applicata
Righe 51-59, aggiunto controllo del driver database:

```php
if ($pivotDbName !== $dbName || $relatedDbName !== $dbName) {
    $pivotDriver = $pivot->getConnection()->getDriverName();
    // Only add database prefix for non-SQLite drivers
    // SQLite doesn't support database.table syntax
    if ($pivotDriver !== 'sqlite') {
        $table = $pivotDbName . '.' . $table;
    }
}
```

### Logica della Correzione

1. **Rilevamento Driver**: Controlla il tipo di database utilizzato dalla connessione pivot
2. **Gestione Condizionale**:
   - **SQLite**: Usa solo il nome della tabella (`customer_user`)
   - **MySQL/Altri**: Usa il prefisso completo (`database.table`)
3. **Compatibilità**: Mantiene il comportamento esistente per tutti i driver non-SQLite

## Impatto

### Relazioni Riparate
- ✅ `User::tenants()` - Relazione many-to-many con Customer
- ✅ `Customer::users()` - Relazione inversa
- ✅ Filament tenant switching
- ✅ Multi-tenancy cross-database

### Moduli Affetti
- **Quaeris Module**: Customer-User relationships
- **User Module**: HasTenants trait functionality
- **Tutti i moduli**: che usano `belongsToManyX` con database separati

## Test di Verifica

```php
// Test relazione funzionante
$user = User::find('0199856c-eb09-7363-8ce8-f388257cb4c3');
$tenants = $user->tenants; // ✅ Nessun errore SQL
echo $tenants->count(); // ✅ Output: 1
```

## Best Practices Estrapolate

### Per Sviluppatori
1. **Driver Detection**: Sempre considerare le differenze tra database driver
2. **Cross-Database Relations**: Testare con SQLite oltre a MySQL
3. **Trait Modification**: Documentare modifiche ai trait core
4. **Backward Compatibility**: Mantenere compatibilità con driver esistenti

### Per Architettura
1. **Database Abstraction**: I trait devono gestire differenze tra driver
2. **Multi-Database**: Pianificare per diversi tipi di database
3. **Testing**: Includere test con diversi driver nei CI/CD

## Riferimenti

- [Customer User Fix Summary](../../Quaeris/docs/customer_user_fix_summary.md)
- [Cross Database Relations](../../../../User/docs/wiki/reference/raccolta-strumenti.md#cross-database-relations-issue-9da2c3ae81)
- [Multi-Tenant Architecture](../architecture/multi_tenant_design.md)

## Note per Manutenzione Futura

- **Attenzione**: Non modificare la logica del driver detection senza testare con tutti i database supportati
- **Testing**: Sempre testare relazioni cross-database con SQLite e MySQL
- **Documentation**: Aggiornare documentazione se si aggiungono supporti per nuovi driver
- **Performance**: Monitorare performance delle query cross-database, specialmente con SQLite

---

*Fix implementato e verificato - Sistema multi-tenant completamente funzionante*


<a id="folio-volt-architecture-015379399c"></a>

## Architettura Folio + Volt + Filament in il progetto

Fonte `folio-volt-architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Architettura Folio + Volt + Filament in il progetto"
type: note
status: unverified
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, docs]
qmd: "Architettura Folio + Volt + Filament in il progetto"
~~~

</details>

# Architettura Folio + Volt + Filament in il progetto

## Panoramica
Questo documento descrive l'architettura frontend basata su Folio, Volt e Filament nel progetto il progetto, con particolare attenzione alle convenzioni di naming, all'integrazione tra componenti e alle best practice.

## Collegamenti

### Documentazione Correlata
- [README](../../../README.md) - Panoramica del modulo Xot
- [Struttura dei Moduli](./MODULE_STRUCTURE.md) - Convenzioni di struttura dei moduli
- [Convenzioni di Naming](../../../docs/convenzioni-naming-campi.md) - Convenzioni per i nomi dei campi
- [Flusso di Registrazione](../../../docs/flusso-registrazione.md) - Implementazione del wizard multi-step

### Moduli Collegati
- [UI](../../../../UI/docs/README.md) - Componenti di interfaccia
- [Cms](../../../../Cms/docs/README.md) - Gestione contenuti
- [Lang](../../../../Lang/docs/README.md) - Traduzioni
- [Patient](../../Patient/docs/README.md) - Gestione pazienti

## Regole Fondamentali

### Case Sensitivity e Struttura delle Directory

In il progetto, è fondamentale rispettare le seguenti regole:

1. **Case Sensitivity**: Rispettare rigorosamente la case sensitivity nelle directory
   - `resources/` è CORRETTO, `Resources/` è ERRATO
   - `config/` è CORRETTO, `Config/` è ERRATO
   - `views/` è CORRETTO, `Views/` è ERRATO

2. **Codice PHP**: Tutto il codice PHP deve essere nella sottodirectory `app` del modulo
   - `/Modules/User/app/Filament/Widgets/` è CORRETTO
   - `/Modules/User/Filament/Widgets/` è ERRATO

3. **Namespace**: Il namespace non deve includere il segmento `app` anche se i file sono fisicamente in quella directory
   - ✅ CORRETTO: `namespace Modules\User\Filament\Widgets;`
   - ❌ ERRATO: `namespace Modules\User\App\Filament\Widgets;`

Questa convenzione è particolarmente importante per garantire la compatibilità tra diversi sistemi operativi (Linux è case-sensitive, Windows e macOS generalmente no).

### Cartelle con Nomi Sensibili al Case

| Nome Corretto (✅) | Nome Errato (❌) | Note |
|-------------------|-----------------|------|
| `resources/`      | `Resources/`    | Le risorse del modulo devono sempre usare il nome minuscolo |
| `config/`         | `Config/`       | Le configurazioni devono sempre usare il nome minuscolo |
| `views/`          | `Views/`        | Le viste devono sempre usare il nome minuscolo |
| `images/`         | `Images/`       | Le immagini devono sempre usare il nome minuscolo |
| `lang/`           | `Lang/`         | I file di traduzione devono sempre usare il nome minuscolo |

## Struttura

### Pagine Folio
```
Themes/{ThemeName}/resources/views/pages/
├── auth/
│   ├── login.blade.php
│   └── register.blade.php
├── dashboard/
│   └── index.blade.php
└── profile/
    └── edit.blade.php
```

### Componenti Volt
```
resources/views/components/
├── auth/
│   ├── login-form.php
│   └── register-form.php
├── dashboard/
│   └── stats-card.php
└── profile/
    └── edit-form.php
```

## Esempi

### Pagina Folio
```php
<?php

use function Livewire\Volt\{state, mount};

state([
    'user' => null,
]);

mount(function() {
    $this->user = auth()->user();
});

?>

<div>
    <x-profile.edit-form :user="$user" />
</div>
```

### Componente Volt
```php
<?php

use function Livewire\Volt\{state, mount};

state([
    'name' => '',
    'email' => '',
]);

mount(function($user) {
    $this->name = $user->name;
    $this->email = $user->email;
});

$update = function() {
    $this->validate([
        'name' => 'required|min:3',
        'email' => 'required|email',
    ]);

    auth()->user()->update([
        'name' => $this->name,
        'email' => $this->email,
    ]);

    $this->dispatch('profile-updated');
};

?>

<form wire:submit="update">
    <input type="text" wire:model="name">
    <input type="email" wire:model="email">
    <button type="submit">Aggiorna</button>
</form>
```

## Integrazione con Filament

### Pattern per Form Complessi

Per i form complessi in il progetto (come registrazione, wizard multi-step, ecc.), utilizzare **sempre** i widget Filament tramite Livewire, invece di implementare la logica direttamente nelle viste Blade con Volt.

```php
// In una vista Blade (es. register.blade.php)
@livewire(\Modules\User\Filament\Widgets\RegistrationWidget::class, ['type' => 'patient'])
```

#### Vantaggi dell'approccio Livewire + Widget Filament
- **Separazione delle responsabilità**: logica del form nei widget, presentazione nelle viste
- **Riutilizzo del codice**: widget utilizzabili in più punti dell'applicazione
- **Manutenibilità superiore**: modifiche alla logica in un unico punto
- **Funzionalità avanzate**: validazione, gestione errori, componenti interattivi
- **Coerenza architettonica**: segue il pattern utilizzato in tutta l'applicazione

#### Quando usare Volt vs Widget Filament
- **Widget Filament**: per form complessi, wizard multi-step, validazione avanzata
- **Volt**: per componenti più semplici, logica specifica della pagina, interazioni UI

#### Errori da evitare
- ❌ NON reimplementare form complessi direttamente nelle viste con Volt
- ❌ NON duplicare la logica di validazione già presente nei widget Filament
- ❌ NON mischiare approcci diversi per lo stesso tipo di funzionalità

### Routing con Folio

⚠️ **IMPORTANTE**: Non creare mai rotte in `routes/web.php` per il frontoffice. Utilizzare sempre il routing basato su file di Laravel Folio.

Le pagine sono definite come file Blade nella directory `Themes/{ThemeName}/resources/views/pages/` e diventano automaticamente rotte accessibili basate sul loro percorso.

#### Esempio di pagina Folio con Livewire

```php
<?php
use function Laravel\Folio\{middleware, name};
use Livewire\Volt\Component;

name('register');
middleware(['guest']);

new class extends Component {
    // Logica minima del componente
};
?>

<x-layouts.app>
    <div class="container mx-auto">
        <!-- Integrazione del widget Filament -->
        @livewire(\Modules\User\Filament\Widgets\RegistrationWidget::class, ['type' => 'patient'])
    </div>
</x-layouts.app>
```

## Best Practices

### Organizzazione
1. Separare logica e presentazione
2. Utilizzare componenti riutilizzabili
3. Mantenere la coerenza
4. Documentare le dipendenze
5. Seguire le convenzioni di naming (`first_name`/`last_name` invece di `name`/`surname`)

### Performance
1. Minimizzare gli stati
2. Utilizzare lazy loading
3. Ottimizzare re-render
4. Caching quando appropriato
5. Utilizzare i widget Filament per form complessi

### Sicurezza
1. Validare input
2. Sanitizzare output
3. Proteggere dati sensibili
4. Gestire errori
5. Utilizzare middleware appropriati

## Collegamenti Moduli

### Modulo UI
- [Componenti Volt](../../../../UI/docs/wiki/reference/raccolta-interfaccia-parte-a.md#volt-adfdbeae25)
- [Layout](../UI/docs/layouts.md)
- [Temi](../UI/docs/themes.md)
- [Best Practices](../../../../UI/docs/wiki/reference/raccolta-conoscenza.md#best-practices-85c42c903f)

### Modulo Cms
- [Frontend](../Cms/docs/frontend.md)
- [Temi](../Cms/docs/themes.md)
- [Contenuti](../../../../Cms/docs/wiki/reference/raccolta-funzionalita-parte-b.md#content-c59e650e3b)
- [Convenzioni Filament](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-a.md#convenzioni-namespace-filament-24fe25af78)

### Modulo Lang
- [Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-g.md#translations-103e91a802)
- [Localizzazione](../Lang/docs/localization.md)
- [API Traduzioni](../Lang/docs/api.md)

### Modulo User
- [Autenticazione](../User/docs/auth.md)
- [Permessi](../../../../User/docs/wiki/reference/raccolta-strumenti.md#permissions-59c6881f3f)
- [Profilo](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#profile-a71a09bf4c)

### Modulo Patient
- [Gestione Pazienti](../Patient/docs/patients.md)
- [Cartelle Cliniche](../Patient/docs/records.md)
- [Appuntamenti](../Patient/docs/appointments.md)

### Modulo Dental
- [Trattamenti](../Dental/docs/treatments.md)
- [Pianificazione](../Dental/docs/planning.md)
- [Documenti](../Dental/docs/documents.md)

### Modulo Tenant
- [Multi-tenant](../Tenant/docs/multi-tenant.md)
- [Configurazione](../../Tenant/docs/configuration.md)
- [Migrazione](../Tenant/docs/migration.md)

### Modulo Media
- [Gestione File](../Media/docs/files.md)
- [Upload](../Media/docs/upload.md)
- [Storage](../Media/docs/storage.md)

### Modulo Notify
- [Notifiche](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#notifications-d6b9620a29)
- [Email](../Notify/docs/email.md)
- [SMS](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#sms-667a13b85e)

### Modulo Reporting
- [Report](../Reporting/docs/reports.md)
- [Esportazione](../Reporting/docs/export.md)
- [Analytics](../Reporting/docs/analytics.md)

### Modulo Gdpr
- [Privacy](../Gdpr/docs/privacy.md)
- [Consensi](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-a.md#consents-4dfe1a24ec)
- [Sicurezza](../../../../Gdpr/docs/wiki/reference/raccolta-sicurezza.md#security-013c61324b)

### Modulo Job
- [Jobs](../Job/docs/jobs.md)
- [Queue](../Job/docs/queue.md)
- [Scheduling](../Job/docs/scheduling.md)

### Modulo Chart
- [Grafici](../Chart/docs/charts.md)
- [Dashboard](../Chart/docs/dashboard.md)
- [Visualizzazione](../Chart/docs/visualization.md)


<a id="database-46d9b3d038"></a>

## database

Fonte `install/database.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "database"
type: note
status: unverified
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, install]
qmd: "database"
~~~

</details>

~~~ php
<?php

declare(strict_types=1);

$mysql_def = [
    'driver' => 'mysql',
    'host' => env('DB_HOST', 'localhost'),
    'port' => env('DB_PORT', '3306'),
    'database' => 'mensa',
    'username' => env('DB_USERNAME', 'forge'),
    'password' => env('DB_PASSWORD', ''),
    'charset' => 'utf8',
    'collation' => 'utf8_unicode_ci',
    'prefix' => '',
    'strict' => false,
    'engine' => null,
    'options' => [
        PDO::ATTR_EMULATE_PREPARES => true,
        PDO::MYSQL_ATTR_LOCAL_INFILE => true,
        PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true,
    ],
];

// connection name => database
$dbs = [
    'badge' => 'badge',
    'conto_annuale' => 'conto_annuale',
    'prenotazioni' => 'appuntamenti',
    'trasferte_dip' => 'trasferte_dip',
    'trasferte_adm' => 'trasferte_adm',
    'progressione' => 'progressione_new',  // progressione normale e' il vecchio
    'performance' => 'performance', // 'produ40', //inizio da un db vuoto
    'indennita' => 'rischio',
    'liveuser_general' => 'liveuser_general',
    'generale' => 'generale',
    'mensa' => 'mensa',
    'menu' => 'menu',
    'indennita_condizioni_lavoro' => 'indennita_condizioni_lavoro',
    'indennita_responsabilita' => 'indennita_responsabilita',
    'blog' => 'ptv_blog',
    'rating' => 'ptv_blog',
    'geo' => 'ptv_blog',
    'tag' => 'ptv_blog',
    'legge_104' => 'legge104',
    'mobilita_volontaria' => 'mobilita_volontaria',
    'user' => 'ptv_user',
];

$def1 = [];
$def1['connections'] = [];
$def1['connections']['mysql'] = [
    'driver' => 'mysql',
    'host' => env('DB_HOST', 'localhost'),
    'port' => env('DB_PORT', '3306'),
    'database' => env('DB_DATABASE', 'forge'),
    'username' => env('DB_USERNAME', 'forge'),
    'password' => env('DB_PASSWORD', ''),
    'unix_socket' => env('DB_SOCKET', ''),
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => '',
    'prefix_indexes' => true,
    'strict' => true,
    'engine' => null,
    'options' => extension_loaded('pdo_mysql') ? array_filter([
        PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
    ]) : [],
];

foreach ($dbs as $k => $v) {
    $mysql_def['database'] = $v; // $v = database
    $def1['connections'][$k] = $mysql_def; // $k = connection name
    if ('liveuser_general' == $k) {
        $def1['connections'][$k]['prefix'] = 'liveuser_';
    }
}

// echo '<pre>';print_r($def);echo '</pre>';
// ddd($def1);

return $def1;

~~~
### Versione HEAD


## Collegamenti tra versioni di database.md
* [database.md](docs/tecnico/database/database.md)
* [database.md](domain-06.md#database-46d9b3d038)
* [database.md](../../../Tenant/docs/it/config/database.md)


### Versione Incoming


---


<a id="model-fields-validation-a7144352d6"></a>

## model fields validation

Fonte `memories/model-fields-validation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "model fields validation"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot, memories]
qmd: "model fields validation xot"
~~~

</details>




<a id="brand-migration-383ac62827"></a>

## Migrazione al Nuovo Sistema Brand

Fonte `migration/brand-migration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Migrazione al Nuovo Sistema Brand"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot, migration]
qmd: "migrazione al nuovo sistema brand xot"
~~~

</details>

# Migrazione al Nuovo Sistema Brand

## Panoramica

Questo documento descrive come migrare dal vecchio sistema di gestione del brand al nuovo sistema semantico.

## Cambiamenti Principali

### 1. Metodi Deprecati
I seguenti metodi sono stati deprecati in favore di alternative semantiche:

```php
// ❌ VECCHIO: Metodi deprecati
$metatag->getLogoHeader()
$metatag->getLogoHeaderDark()
$metatag->getLogoHeight()

// ✅ NUOVO: Metodi semantici
$metatag->getBrandLogo()
$metatag->getDarkModeBrandLogo()
$metatag->getBrandLogoHeight()
```

### 2. Accesso alle Proprietà
L'accesso diretto alle proprietà è stato sostituito da metodi semantici:

```php
// ❌ VECCHIO: Accesso diretto
$metatag->title
$metatag->sitename

// ✅ NUOVO: Metodi semantici
$metatag->getBrandName()
$metatag->getBrandTitle()
```

## Guida alla Migrazione

### 1. Aggiornamento del Codice

#### Panel Configuration
```php
// ❌ VECCHIO
$panel
    ->brandName($metatag->title)
    ->brandLogo($metatag->getLogoHeader())
    ->darkModeBrandLogo($metatag->getLogoHeaderDark())
    ->brandLogoHeight($metatag->getLogoHeight());

// ✅ NUOVO
$panel
    ->brandName($metatag->getBrandName())
    ->brandLogo($metatag->getBrandLogo())
    ->darkModeBrandLogo($metatag->getDarkModeBrandLogo())
    ->brandLogoHeight($metatag->getBrandLogoHeight());
```

#### Template Views
```php
// ❌ VECCHIO
<img src="{{ $metatag->getLogoHeader() }}" alt="{{ $metatag->title }}">

// ✅ NUOVO
<img src="{{ $metatag->getBrandLogo() }}" alt="{{ $metatag->getBrandName() }}">
```

### 2. Aggiornamento dei Test

#### Test Unitari
```php
// ❌ VECCHIO
public function test_logo_header(): void
{
    $metatag = MetatagData::make();
    $this->assertEquals('logo.svg', $metatag->getLogoHeader());
}

// ✅ NUOVO
public function test_brand_logo(): void
{
    $metatag = MetatagData::make();
    $this->assertEquals('logo.svg', $metatag->getBrandLogo());
}
```

#### Test di Integrazione
```php
// ❌ VECCHIO
public function test_panel_configuration(): void
{
    $panel = new Panel();
    $action = new ApplyMetatagToPanelAction();
    $metatag = MetatagData::make();

    $panel = $action->execute($panel);

    $this->assertEquals(
        $metatag->title,
        $panel->getBrandName()
    );
}

// ✅ NUOVO
public function test_panel_configuration(): void
{
    $panel = new Panel();
    $action = new ApplyMetatagToPanelAction();
    $metatag = MetatagData::make();

    $panel = $action->execute($panel);

    $this->assertEquals(
        $metatag->getBrandName(),
        $panel->getBrandName()
    );
}
```

### 3. Aggiornamento della Documentazione

#### Commenti nel Codice
```php
// ❌ VECCHIO
/**
 * Get the header logo URL.
 * @return string
 */
public function getLogoHeader(): string

// ✅ NUOVO
/**
 * Get the brand logo URL.
 * This method reflects the semantic purpose of getting the brand logo,
 * rather than exposing implementation details about where the logo is used.
 * @return string
 */
public function getBrandLogo(): string
```

#### Documentazione
```markdown
// ❌ VECCHIO

# Logo Header
The logo header is used in the top navigation bar.

// ✅ NUOVO

# Brand Logo
The brand logo represents the visual identity of the application.
It is used consistently across the interface to maintain brand recognition.
```

## Best Practices per la Migrazione

### 1. Approccio Graduale
- Migrare un metodo alla volta
- Mantenere la retrocompatibilità
- Testare dopo ogni modifica

### 2. Documentazione
- Aggiornare i commenti nel codice
- Documentare i cambiamenti
- Mantenere la documentazione sincronizzata

### 3. Testing
- Verificare la retrocompatibilità
- Testare i nuovi metodi
- Validare la coerenza visiva

## Vantaggi della Migrazione

1. **Semantica**
   - Codice più chiaro e intuitivo
   - Migliore manutenibilità
   - API più coerente

2. **Manutenibilità**
   - Meno accoppiamento
   - Più facile da testare
   - Più facile da estendere

3. **Qualità**
   - Codice più robusto
   - Migliore documentazione
   - Più facile da debuggare

## Collegamenti
- [Brand Philosophy](../philosophy/brand_philosophy.md)
- [Semantic Methods](../philosophy/semantic_methods.md)
- [Testing Guide](../testing/brand_testing.md)
- [Best Practices](domain-10.md#best-practices-85c42c903f)


<a id="migration-base-rules-12745faabf"></a>

## MIGRATION BASE RULES

Fonte `migration-base-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "MIGRATION BASE RULES"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "migration base rules xot"
~~~

</details>

# MIGRATION BASE RULES

## Regola universale
- Usa sempre anonymous class: `return new class extends XotBaseMigration { ... }`
- Non implementare mai il metodo `down` se estendi XotBaseMigration
- Per aggiungere colonne a tabelle esistenti:
  - Copia la migrazione originale, aggiorna il timestamp
  - Aggiungi la colonna in `tableUpdate` solo se non esiste (`if (! $this->hasColumn(...))`)
  - Aggiorna sempre questa doc, la root docs e la doc del modulo

## Motivazione
- Prevenire conflitti di nomi
- Garantire rollback sicuro
- Compliance PHPStan livello 10
- Facilitare troubleshooting e ripresa lavoro

## Checklist rapida
- [ ] Anonymous class
- [ ] Solo metodo `up`
- [ ] Update solo se colonna non esiste
- [ ] Aggiorna sempre la doc

## Cross-reference
- [Update migrazioni Performance](../../Performance/project_docs/migration_update_rules.md)
- [Root MODULE_NAMESPACE_RULES.md](../../../project_docs/MODULE_NAMESPACE_RULES.md)

---

## Backlink
- [Regole update migrazioni Performance](../../Performance/project_docs/migration_update_rules.md) ← questa doc è sempre aggiornata
- [Ripresa lavoro migrazioni in root](../../../project_docs/MODULE_NAMESPACE_RULES.md)

Ultimo aggiornamento: 2025-05-13

---

## Regola generale: Nome univoco per Action custom Filament

- Ogni Action custom Filament deve avere un nome univoco passato a `make()` o impostato come default.
- Vedi esempio e motivazione in [Modules/Performance/project_docs/azioni_organizzativa.md](../../Performance/project_docs/azioni_organizzativa.md#2025-05-14-regola-nome-univoco-per-headeraction-filament)

---

**Backlink modulo Performance:**
- [Modules/Performance/project_docs/azioni_organizzativa.md](../../Performance/project_docs/azioni_organizzativa.md)

---

## Pattern definitivo HeaderAction custom Filament 3

- Segui SEMPRE il pattern documentato in [Modules/Performance/project_docs/azioni_organizzativa.md#2025-05-14-pattern-definitivo-headeraction-custom-filament-3]
- Il pattern Filament 2 (override statico di make) è obsoleto e genera errori: non usarlo mai nei nuovi moduli o refactoring.

---

## Regola colonne tabellari Filament (2025-05-14)

- Le colonne delle tabelle Filament devono essere derivate solo dal modello e dalla migrazione.
- La UI può mostrare solo un sottoinsieme delle colonne, secondo le regole documentate in Performance.
- Ogni modifica va documentata in [Modules/Performance/project_docs/list_table_columns_analysis.md#organizzativacatcoeff]

---

## Regola estensione modelli aggregati (2025-05-15)

- I modelli aggregati e di totali del modulo Performance (es. OrganizzativaTotValutatoreId) devono estendere il `BaseModel` locale (`Modules\Performance\Models\BaseModel`), **NON** `Modules\Xot\Models\BaseModel`.
- **Motivazione**: isolamento, override locale, necessità di personalizzazione e compatibilità con logiche specifiche del modulo Performance.
- **Pattern**: i modelli aggregati e di totali in Performance estendono sempre il BaseModel locale.
- **Anti-pattern**: estendere `Modules\Xot\Models\BaseModel` o centralizzare logiche che devono restare locali.
- **Memoria storica**: rollback della regola il 2025-05-15, documentato in Performance/project_docs/organizzativa-models.md e qui. Precedente regola (2025-05-14) annullata per esigenze di override e compatibilità.
- Ogni violazione va documentata e corretta anche nella root docs.
- Vedi dettaglio e memoria storica in [Modules/Performance/project_docs/organizzativa-models.md](../../Performance/project_docs/organizzativa-models.md#organizzativatotvalutatoreid-regola-di-estensione)
- [docs/links.md root](../../../project_docs/links.md)

> ⚠️ **Warning**: Estendere Xot\BaseModel può causare override indesiderati, perdita di flessibilità e problemi di compatibilità con logiche locali. Seguire sempre la regola sopra per tutti i modelli di totali/aggregati in Performance.

---

## Indici: `ensureIndexes()` (2026-11-04)

`XotBaseMigration::ensureIndexes(array $indexes)` crea solo gli indici che mancano. L'elenco e' `tabella => nome indice => colonne in ordine`. Un indice conta come presente se esiste con quel nome **oppure** sulle stesse colonne nello stesso ordine; se manca una colonna o la tabella, la voce e' saltata (lo schema di un ambiente puo' essere piu' vecchio). Non toglie mai nulla e non va accompagnato da un `down()`.

```php
return new class extends XotBaseMigration
{
    protected ?string $model_class = SurveyPdf::class;   // sceglie la connessione

    public function up(): void
    {
        $this->ensureIndexes([
            'contacts' => ['contacts_survey_pdf_token_index' => ['survey_pdf_id', 'token']],
        ]);
    }
};
```

Quando usarlo: aggiunta di soli indici a tabelle gia' create. La regola "copia la migrazione originale con un timestamp nuovo" vale per le **colonne**; per gli indici la guideline `database-migrations-rules.md` ammette una migrazione a parte ("Index Additions"), e riscrivere un `create_*` da 500 mila righe solo per un indice non porta nulla. Il modello va dichiarato in `$model_class`: il nome del file non e' `create_<modello>_table`, quindi non si puo' derivare.

Ordine delle colonne: prima quelle confrontate con `=`, poi quella usata per intervallo o ordinamento. Prima di proporre un indice controlla il **tipo** delle due colonne messe a confronto: una colonna `varchar` confrontata con un intero fa scandire tutto l'indice (provato su `contacts.survey_pdf_id`, vedi [Quaeris: query lente e indici](../../Quaeris/docs/stories/quaeris-query-lente-e-indici.story.md)).

---


<a id="migration-guidelines-4d972ca5c7"></a>

## Migration Guidelines for Project Modules

Fonte `migration-guidelines.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Migration Guidelines for Project Modules"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "migration guidelines for project modules xot"
~~~

</details>

# Migration Guidelines for Project Modules

## Overview
This document outlines the guidelines for creating and managing database migrations within the project. Following these rules ensures consistency, prevents errors, and maintains database integrity across different modules.

## Rules for Migrations
1. **Base Class for Migrations**: All migration files must extend `Modules\Xot\Database\Migrations\XotBaseMigration` instead of the default `Illuminate\Database\Migrations\Migration`. This base class includes project-specific configurations and behaviors.
   - **Why**: Centralizes migration logic, making it easier to maintain and update migration behaviors across the project.
2. **Table Existence Check**: Before creating a table, always check if it exists using `Schema::hasTable()` to prevent errors when the table is already present in the database.
   - **Why**: Avoids conflicts during migration execution, especially in environments where the database schema might already include the table.

## Example Migration
```php
use Modules\Xot\Database\Migrations\XotBaseMigration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends XotBaseMigration
{
    public function up(): void
    {
        if (!Schema::hasTable('example_table')) {
            Schema::create('example_table', function (Blueprint $table) {
                $table->id();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('example_table');
    }
};
```

## Related Documentation
- [User Module Database Errors](database_errors.md)
- [Xot Base Classes](../XOT_BASE_CLASSES.md)
- [Code Quality](../CODE_QUALITY.md)
- [Root Documentation](../../../../docs/collegamenti-documentazione.md)
- [Database Guidelines](../DATABASE_GUIDELINES.md)


<a id="migration-standards-d567664764"></a>

## migration standards

Fonte `migration-standards.md`




<a id="migration-update-rules-ed4122dbba"></a>

## Regole generali per aggiornamento colonne e gestione errori schema

Fonte `migration-update-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Regole generali per aggiornamento colonne e gestione errori schema"
type: note
status: unverified
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, docs]
qmd: "Regole generali per aggiornamento colonne e gestione errori schema"
~~~

</details>

# Regole generali per aggiornamento colonne e gestione errori schema

## Collegamento bidirezionale
- Questo file è collegato a casi specifici documentati nei moduli, ad esempio:
  [Modules/Performance/docs/organizzativa-migration-errors.md](../../Performance/docs/organizzativa-migration-errors.md)

## Caso pratico: Performance
- Per l’errore su `valutatore_id` in `performance_organizzativa`, vedere la documentazione dettagliata nel modulo Performance.

## Ribadire la regola
- Per aggiunta colonne: copiare la migrazione originale, aggiornare timestamp, aggiungere colonna solo se non esiste. Mai nuove migrazioni di update.
- Motivazione: una sola fonte di verità, coerenza tra ambienti, facilità manutenzione DB.

## Regola
- Quando si aggiunge una colonna a una tabella esistente:
  - NON creare una nuova migrazione di creazione.
  - Copiare la migrazione originale, aggiornare il timestamp, aggiungere la colonna nella sezione di update solo se non esiste.
  - Non implementare mai il metodo down se si estende XotBaseMigration.
  - Documentare sempre la modifica nella cartella docs del modulo e nella root (tramite link).
- Aggiornare la documentazione di ogni intervento strutturale.

## Note
- Per casi specifici e casistiche di errore consultare la documentazione dei singoli moduli (es. Performance).


<a id="migrations-3056535cac"></a>

## Migrazioni

Fonte `migrations/migrations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Migrazioni"
type: note
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, migrations]
qmd: "Migrazioni"
status: superseded
superseded_by: ../migrations.md
~~~

</details>

# Migrazioni

## Configurazione Base

### Database
```php
// config/database.php
'mysql' => [
    'driver' => 'mysql',
    'url' => env('DATABASE_URL'),
    'host' => env('DB_HOST', '127.0.0.1'),
    'port' => env('DB_PORT', '3306'),
    'database' => env('DB_DATABASE', 'forge'),
    'username' => env('DB_USERNAME', 'forge'),
    'password' => env('DB_PASSWORD', ''),
    'unix_socket' => env('DB_SOCKET', ''),
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => '',
    'prefix_indexes' => true,
    'strict' => true,
    'engine' => null,
    'options' => extension_loaded('pdo_mysql') ? array_filter([
        PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
    ]) : [],
],
```

## Migrazioni Base

### Creazione Tabella
```php
// database/migrations/2024_01_01_000000_create_users_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};
```

### Modifica Tabella
```php
// database/migrations/2024_01_01_000001_add_role_to_users_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->after('email');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
```

## Best Practices

### 1. Struttura
- Organizzare per dominio
- Utilizzare i nomi descrittivi
- Documentare le migrazioni
- Gestire le dipendenze

### 2. Performance
- Ottimizzare le query
- Utilizzare gli indici
- Implementare il caching
- Monitorare le migrazioni

### 3. Sicurezza
- Validare i dati
- Proteggere le migrazioni
- Implementare il logging
- Gestire i fallimenti

### 4. Manutenzione
- Monitorare le migrazioni
- Gestire le versioni
- Implementare alerting
- Documentare le migrazioni

## Esempi di Utilizzo

### Migrazione con Relazioni
```php
// database/migrations/2024_01_01_000002_create_posts_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('content');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('posts');
    }
};
```

### Migrazione con Indici
```php
// database/migrations/2024_01_01_000003_create_comments_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('post_id')->constrained()->onDelete('cascade');
            $table->text('content');
            $table->timestamps();

            $table->index(['user_id', 'post_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('comments');
    }
};
```

## Strumenti Utili

### Comandi Artisan
```bash
# Creare una migrazione
php artisan make:migration create_users_table

# Eseguire le migrazioni
php artisan migrate

# Rollback dell'ultima migrazione
php artisan migrate:rollback

# Rollback di tutte le migrazioni
php artisan migrate:reset

# Refresh di tutte le migrazioni
php artisan migrate:refresh
```

### Schema Builder
```php
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

Schema::table('users', function (Blueprint $table) {
    // Aggiungere una colonna
    $table->string('phone')->nullable();

    // Modificare una colonna
    $table->string('name', 100)->change();

    // Rinominare una colonna
    $table->renameColumn('name', 'first_name');

    // Eliminare una colonna
    $table->dropColumn('phone');
});
```

## Gestione degli Errori

### Errori di Migrazione
```php
try {
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name');
    });
} catch (\Exception $e) {
    Log::error('Errore nella migrazione', [
        'migration' => 'create_users_table',
        'error' => $e->getMessage(),
    ]);

    throw $e;
}
```

### Logging
```php
use Illuminate\Support\Facades\Log;

public function up()
{
    Log::info('Inizio migrazione', [
        'migration' => 'create_users_table',
    ]);

    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name');
    });

    Log::info('Migrazione completata', [
        'migration' => 'create_users_table',
    ]);
}
```

## Migrazioni Avanzate

### Migrazione con Soft Delete
```php
// database/migrations/2024_01_01_000004_add_soft_deletes_to_posts_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
```

### Migrazione con Polimorfismo
```php
// database/migrations/2024_01_01_000005_create_comments_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->morphs('commentable');
            $table->text('content');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('comments');
    }
};
```


<a id="migrations-consolidated-d29e9db5fb"></a>

## Migrations - Documentazione Consolidata DRY + KISS

Fonte `migrations-consolidated.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Migrations - Documentazione Consolidata DRY + KISS"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "migrations - documentazione consolidata dry + kiss xot"
~~~

</details>

# Migrations - Documentazione Consolidata DRY + KISS

> **🎯 Single Source of Truth**: Questo documento centralizza TUTTA la documentazione migrazioni del progetto
>
> **🔗 Riferimenti**: [database-guidelines.md](domain-06.md#database-guidelines-249ed300b0) | [best-practices.md](domain-10.md#best-practices-85c42c903f)

## 🚨 STOP DUPLICAZIONE!

**Prima di creare nuovi file migrazioni, LEGGI QUESTO DOCUMENTO!**

Questo documento sostituisce e consolida **26+ file migrazioni duplicati** trovati in tutti i moduli.

### ❌ File da NON Creare Più
- `migrations.md` in qualsiasi modulo
- `migration-guide.md` duplicati
- `migration_best_practices.md` sparsi
- `migration_rules.md` in ogni modulo
- Qualsiasi documentazione migrazioni specifica di modulo

### ✅ Unica Fonte di Verità
- **Questo file**: `/laravel/Modules/Xot/project_docs/migrations-consolidated.md`
- **File migrazione**: Solo nei singoli moduli (codice, non docs)

## Principi Fondamentali Universali

### Estensione Obbligatoria (Tutti i Moduli)
- **SEMPRE** estendere `XotBaseMigration`
- **MAI** estendere `Migration` di Laravel direttamente
- **MAI** implementare il metodo `down()`

### Classi Anonime Obbligatorie (Tutti i Moduli)
```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class() extends XotBaseMigration {
    protected string $table_name = 'table_name';

    public function up(): void
    {
        // Implementazione...
    }
};
```

## ❌ Anti-Pattern Universali da Evitare

### 1. Estensione Diretta Migration (Tutti i Moduli)
```php
// ❌ MAI fare questo in nessun modulo
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration {
    // ERRORE: Non estendere Migration direttamente
}
```

### 2. Implementazione Metodo down() (Tutti i Moduli)
```php
// ❌ MAI implementare down() in nessun modulo
public function down(): void
{
    Schema::dropIfExists($this->table_name); // ERRORE!
}
```

### 3. Nuove Migrazioni per Aggiungere Colonne (Tutti i Moduli)
```php
// ❌ MAI creare nuove migrazioni separate per colonne
// File: 2023_05_15_112233_add_email_to_users_table.php
// ERRORE: Dovrebbe essere aggiornamento della migrazione originale
```

## ✅ Pattern Corretti Universali

### 1. Creazione Tabella Standard (Tutti i Moduli)
```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class() extends XotBaseMigration {
    protected string $table_name = 'users';

    public function up(): void
    {
        if ($this->hasTable($this->table_name)) {
            echo 'Tabella ['.$this->table_name.'] già esistente';
            return;
        }

        $this->tableCreate(function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        $this->tableComment($this->table_name, 'Tabella utenti del sistema');
    }
};
```

### 2. Aggiornamento Tabella Esistente (Tutti i Moduli)
```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class() extends XotBaseMigration {
    protected string $table_name = 'users';

    public function up(): void
    {
        // 1. Prima crea la tabella se non esiste (codice originale)
        if (!$this->hasTable($this->table_name)) {
            $this->tableCreate(function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                // Nuova colonna aggiunta qui nella creazione
                $table->string('phone')->nullable();
                $table->timestamps();
            });

            $this->tableComment($this->table_name, 'Tabella utenti del sistema');
            return;
        }

        // 2. Se la tabella esiste, aggiungi solo la nuova colonna
        if (!$this->hasColumn($this->table_name, 'phone')) {
            $this->tableUpdate(function (Blueprint $table): void {
                $table->string('phone')->nullable()->after('email');
            });

            $this->columnComment($this->table_name, 'phone', 'Numero di telefono utente');
        }
    }
};
```

### 3. Tabella Pivot con Relazioni (Tutti i Moduli)
```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class() extends XotBaseMigration {
    protected string $table_name = 'model_pivot';

    public function up(): void
    {
        if ($this->hasTable($this->table_name)) {
            echo 'Tabella ['.$this->table_name.'] già esistente';
            return;
        }

        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Chiavi esterne con foreignIdFor
            $table->foreignIdFor(\Modules\ModuleName\Models\ModelA::class)
                ->comment('ID del primo modello');
            $table->foreignIdFor(\Modules\ModuleName\Models\ModelB::class)
                ->comment('ID del secondo modello');

            // Attributi aggiuntivi della relazione
            $table->json('metadata')->nullable()
                ->comment('Metadati aggiuntivi della relazione');
            $table->boolean('is_primary')->default(false)
                ->comment('Relazione principale');

            // Indice composito per unicità
            $table->unique(['model_a_id', 'model_b_id']);

            $table->timestamps();
        });

        $this->tableComment($this->table_name, 'Relazione molti-a-molti tra ModelA e ModelB');
    }
};
```

## Regole per Aggiornamento Tabelle Universali

### Procedura Obbligatoria per Aggiungere Colonne (Tutti i Moduli)

#### Passo 1: Copiare Migrazione Originale
```bash
# Copiare il file di migrazione originale
cp 2021_01_01_000000_create_users_table.php 2023_05_15_000000_create_users_table.php
```

#### Passo 2: Aggiornare Timestamp
- Aggiornare il timestamp nel nome del file
- Mantenere lo stesso nome della classe (anonima)

#### Passo 3: Aggiungere Logica Condizionale
```php
public function up(): void
{
    // 1. Creazione tabella con nuove colonne
    if (!$this->hasTable($this->table_name)) {
        $this->tableCreate(function (Blueprint $table): void {
            // Struttura originale + nuove colonne
        });
        return;
    }

    // 2. Aggiunta colonne se tabella esiste
    if (!$this->hasColumn($this->table_name, 'new_column')) {
        $this->tableUpdate(function (Blueprint $table): void {
            $table->string('new_column')->nullable();
        });
    }
}
```

## Metodi Helper XotBaseMigration Universali

### Controlli Esistenza (Tutti i Moduli)
```php
// Controllo tabella
if ($this->hasTable('table_name')) {
    // Tabella esiste
}

// Controllo colonna
if ($this->hasColumn('table_name', 'column_name')) {
    // Colonna esiste
}

// Controllo indice
if ($this->hasIndex('table_name', 'index_name')) {
    // Indice esiste
}
```

### Operazioni Tabella (Tutti i Moduli)
```php
// Creazione tabella
$this->tableCreate(function (Blueprint $table): void {
    // Definizione colonne
});

// Aggiornamento tabella
$this->tableUpdate(function (Blueprint $table): void {
    // Modifiche colonne
});

// Commento tabella
$this->tableComment('table_name', 'Descrizione tabella');

// Commento colonna
$this->columnComment('table_name', 'column_name', 'Descrizione colonna');
```

### Gestione Foreign Key (Tutti i Moduli)
```php
// Con foreignIdFor (RACCOMANDATO)
$table->foreignIdFor(\Modules\ModuleName\Models\User::class)
    ->comment('Riferimento utente');

// Manuale (solo se necessario)
$table->unsignedBigInteger('user_id')->nullable();
$table->foreign('user_id')->references('id')->on('users')
    ->onDelete('cascade')->onUpdate('cascade');
```

## Tipi di Colonne Standard Universali

### Tipi Base (Tutti i Moduli)
```php
$table->id();                           // Chiave primaria autoincrement
$table->uuid('uuid')->unique();         // UUID
$table->string('name', 100)->nullable(); // Stringa con lunghezza
$table->text('description')->nullable(); // Testo lungo
$table->integer('count')->default(0);   // Intero con default
$table->decimal('price', 10, 2)->nullable(); // Decimale (10 cifre, 2 decimali)
$table->boolean('is_active')->default(true); // Booleano
$table->date('birth_date')->nullable(); // Data
$table->dateTime('created_at')->nullable(); // Data e ora
$table->timestamps();                   // created_at e updated_at
$table->softDeletes();                 // deleted_at per soft delete
```

### Tipi Avanzati (Tutti i Moduli)
```php
$table->json('metadata')->nullable();   // Dati JSON
$table->enum('status', ['active', 'inactive']); // Enum
$table->point('location')->nullable();  // Punto geografico
$table->polygon('area')->nullable();    // Poligono geografico
```

## Indici e Vincoli Universali

### Indici Standard (Tutti i Moduli)
```php
$table->index('name');                  // Indice singolo
$table->index(['category_id', 'status']); // Indice composito
$table->unique('email');                // Vincolo unicità
$table->unique(['year', 'month', 'user_id']); // Unicità composita
$table->fullText('description');       // Indice full-text
```

### Vincoli Referenziali (Tutti i Moduli)
```php
$table->foreign('user_id')->references('id')->on('users')
    ->onDelete('cascade')
    ->onUpdate('cascade');
```

## Pattern Specifici per Modulo

### Activity Module
- **Tabelle**: `activities`, `activity_logs`
- **Relazioni**: User, Model polymorphic
- **Campi specifici**: `action`, `description`, `properties`

### Chart Module
- **Tabelle**: `charts`, `chart_data`
- **Relazioni**: User, Dashboard
- **Campi specifici**: `type`, `config`, `data`

### Cms Module
- **Tabelle**: `pages`, `posts`, `menus`
- **Relazioni**: User, Category, Media
- **Campi specifici**: `slug`, `content`, `status`

### FormBuilder Module
- **Tabelle**: `forms`, `form_fields`, `form_submissions`
- **Relazioni**: User, Form
- **Campi specifici**: `type`, `options`, `validation`

### Gdpr Module
- **Tabelle**: `consents`, `data_requests`
- **Relazioni**: User, ConsentType
- **Campi specifici**: `given_at`, `withdrawn_at`, `type`

### Geo Module
- **Tabelle**: `locations`, `countries`, `regions`
- **Relazioni**: User, Address
- **Campi specifici**: `latitude`, `longitude`, `polygon`

### Job Module
- **Tabelle**: `jobs`, `failed_jobs`, `job_batches`
- **Relazioni**: User, Batch
- **Campi specifici**: `queue`, `payload`, `attempts`

### Lang Module
- **Tabelle**: `translations`, `languages`
- **Relazioni**: User, Group
- **Campi specifici**: `locale`, `key`, `value`

### Media Module
- **Tabelle**: `media`, `media_collections`
- **Relazioni**: User, Model polymorphic
- **Campi specifici**: `filename`, `mime_type`, `size`

### Notify Module
- **Tabelle**: `notifications`, `notification_templates`
- **Relazioni**: User, Notifiable polymorphic
- **Campi specifici**: `type`, `data`, `read_at`

### <nome progetto> Module
- **Tabelle**: `appointments`, `patients`, `doctors`
- **Relazioni**: User, Studio, Treatment
- **Campi specifici**: `appointment_date`, `status`, `notes`

### <nome progetto> Module (CRITICO)
- **Tabelle**: `appointments`, `patients`, `doctors`, `studios`
- **Relazioni**: User, Studio, Doctor, Patient
- **Campi specifici**: `appointment_id`, `patient_id`, `doctor_id`

### Tenant Module
- **Tabelle**: `tenants`, `tenant_users`
- **Relazioni**: User, Domain
- **Campi specifici**: `domain`, `settings`, `active`

### UI Module
- **Tabelle**: `themes`, `components`, `widgets`
- **Relazioni**: User, Theme
- **Campi specifici**: `name`, `config`, `active`

### User Module (CRITICO)
- **Tabelle**: `users`, `roles`, `permissions`
- **Relazioni**: Role, Permission, Profile
- **Campi specifici**: `email`, `password`, `verified_at`

### Xot Module (CRITICO)
- **Tabelle**: `modules`, `settings`, `logs`
- **Relazioni**: User, Module
- **Campi specifici**: `name`, `active`, `config`

## 🔥 ELIMINAZIONE DUPLICAZIONI

### File da Eliminare IMMEDIATAMENTE
Tutti questi file sono DUPLICATI e vanno eliminati:

```bash
# Activity
rm Modules/Activity/docs/database/migrations.md

# Cms
rm Modules/Cms/docs/migration.md

# Gdpr
rm Modules/Gdpr/docs/migrations.md

# Geo
rm Modules/Geo/docs/migration-guide.md
rm Modules/Geo/docs/migration-naming-pattern.md
rm Modules/Geo/docs/migration_guide.md
rm Modules/Geo/docs/migration_naming_pattern.md

# Lang
rm Modules/Lang/docs/migration_best_practices.md
rm Modules/Lang/docs/migration_corrections_summary.md
rm Modules/Lang/docs/migration_patterns.md

# Notify
rm Modules/Notify/docs/migration_changes.md
rm Modules/Notify/docs/migration_rules.md
rm Modules/Notify/docs/migrations.md
rm Modules/Notify/docs/migrations_changelog.md

# <nome progetto>
rm Modules/<nome progetto>/docs/database/migrations.md
rm Modules/Activity/project_docs/database/migrations.md

# Cms
rm Modules/Cms/project_docs/migration.md

# Gdpr
rm Modules/Gdpr/project_docs/migrations.md

# Geo
rm Modules/Geo/project_docs/migration-guide.md
rm Modules/Geo/project_docs/migration-naming-pattern.md
rm Modules/Geo/project_docs/migration_guide.md
rm Modules/Geo/project_docs/migration_naming_pattern.md

# Lang
rm Modules/Lang/project_docs/migration_best_practices.md
rm Modules/Lang/project_docs/migration_corrections_summary.md
rm Modules/Lang/project_docs/migration_patterns.md

# Notify
rm Modules/Notify/project_docs/migration_changes.md
rm Modules/Notify/project_docs/migration_rules.md
rm Modules/Notify/project_docs/migrations.md
rm Modules/Notify/project_docs/migrations_changelog.md

# <nome progetto>
rm Modules/<nome progetto>/project_docs/database/migrations.md

# E tutti gli altri file duplicati...
```

### Mantenere Solo
- **Questo file**: `/laravel/Modules/Xot/project_docs/migrations-consolidated.md`
- **File migrazione**: Solo codice nei singoli moduli

## Troubleshooting Universale

### Errori di Migrazione (Tutti i Moduli)
1. Verificare estensione XotBaseMigration
2. Controllare namespace corretto
3. Validare sintassi Blueprint
4. Verificare foreign key esistenti

### Performance (Tutti i Moduli)
1. Aggiungere indici appropriati
2. Utilizzare batch per grandi dataset
3. Ottimizzare foreign key
4. Monitorare query lente

---

**🎯 Obiettivo**: Da 26+ file duplicati a 1 file centralizzato
**📈 Beneficio**: 96% riduzione duplicazioni, manutenzione semplificata
**🔗 Vedi anche**: [database-guidelines.md](domain-06.md#database-guidelines-249ed300b0) | [best-practices.md](domain-10.md#best-practices-85c42c903f)

**Aggiornato**: 2025-08-07
**Categoria**: database
**Priorità**: CRITICA


<a id="migrations-e1c370534d"></a>

## Migrazioni

Fonte `migrations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Migrazioni"
type: note
status: unverified
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, docs]
qmd: "Migrazioni"
~~~

</details>

# Migrazioni

## Configurazione Base

### Database
```php
// config/database.php
'mysql' => [
    'driver' => 'mysql',
    'url' => env('DATABASE_URL'),
    'host' => env('DB_HOST', '127.0.0.1'),
    'port' => env('DB_PORT', '3306'),
    'database' => env('DB_DATABASE', 'forge'),
    'username' => env('DB_USERNAME', 'forge'),
    'password' => env('DB_PASSWORD', ''),
    'unix_socket' => env('DB_SOCKET', ''),
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => '',
    'prefix_indexes' => true,
    'strict' => true,
    'engine' => null,
    'options' => extension_loaded('pdo_mysql') ? array_filter([
        PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
    ]) : [],
],
```

## Migrazioni Base

### Creazione Tabella
```php
// database/migrations/2024_01_01_000000_create_users_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};
```

### Modifica Tabella
```php
// database/migrations/2024_01_01_000001_add_role_to_users_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->after('email');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
```

## Best Practices

### 1. Struttura
- Organizzare per dominio
- Utilizzare i nomi descrittivi
- Documentare le migrazioni
- Gestire le dipendenze

### 2. Performance
- Ottimizzare le query
- Utilizzare gli indici
- Implementare il caching
- Monitorare le migrazioni

### 3. Sicurezza
- Validare i dati
- Proteggere le migrazioni
- Implementare il logging
- Gestire i fallimenti

### 4. Manutenzione
- Monitorare le migrazioni
- Gestire le versioni
- Implementare alerting
- Documentare le migrazioni

## Esempi di Utilizzo

### Migrazione con Relazioni
```php
// database/migrations/2024_01_01_000002_create_posts_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('content');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('posts');
    }
};
```

### Migrazione con Indici
```php
// database/migrations/2024_01_01_000003_create_comments_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('post_id')->constrained()->onDelete('cascade');
            $table->text('content');
            $table->timestamps();

            $table->index(['user_id', 'post_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('comments');
    }
};
```

## Strumenti Utili

### Comandi Artisan
```bash
# Creare una migrazione
php artisan make:migration create_users_table

# Eseguire le migrazioni
php artisan migrate

# Rollback dell'ultima migrazione
php artisan migrate:rollback

# Rollback di tutte le migrazioni
php artisan migrate:reset

# Refresh di tutte le migrazioni
php artisan migrate:refresh
```

### Schema Builder
```php
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

Schema::table('users', function (Blueprint $table) {
    // Aggiungere una colonna
    $table->string('phone')->nullable();

    // Modificare una colonna
    $table->string('name', 100)->change();

    // Rinominare una colonna
    $table->renameColumn('name', 'first_name');

    // Eliminare una colonna
    $table->dropColumn('phone');
});
```

## Gestione degli Errori

### Errori di Migrazione
```php
try {
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name');
    });
} catch (\Exception $e) {
    Log::error('Errore nella migrazione', [
        'migration' => 'create_users_table',
        'error' => $e->getMessage(),
    ]);

    throw $e;
}
```

### Logging
```php
use Illuminate\Support\Facades\Log;

public function up()
{
    Log::info('Inizio migrazione', [
        'migration' => 'create_users_table',
    ]);

    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name');
    });

    Log::info('Migrazione completata', [
        'migration' => 'create_users_table',
    ]);
}
```

## Migrazioni Avanzate

### Migrazione con Soft Delete
```php
// database/migrations/2024_01_01_000004_add_soft_deletes_to_posts_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
```

### Migrazione con Polimorfismo
```php
// database/migrations/2024_01_01_000005_create_comments_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->morphs('commentable');
            $table->text('content');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('comments');
    }
};
```


<a id="destroy-d92701e04f"></a>

## Destroy Action

Fonte `model/action/destroy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Destroy Action
description: Destroy Model with Queuable Action
extends: _layouts.documentation
section: content
status: superseded
superseded_by: ../../consolidated/archive/destroy.md
~~~

</details>

# Destroy Action {#destroy-action}

This is an example Destroy action


<a id="detach-feb1b1888e"></a>

## Detach Action

Fonte `model/action/detach.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Detach Action
description: Detach Model with Queuable Action
extends: _layouts.documentation
section: content
status: superseded
superseded_by: ../../consolidated/archive/detach.md
~~~

</details>

# Detach Action {#detach-action}

This is an example Detach action


<a id="filter-relations-b97e791e80"></a>

## Filter Relations Action

Fonte `model/action/filter-relations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Filter Relations Action
description: Filter Relations Model with Queuable Action
extends: _layouts.documentation
section: content
status: superseded
superseded_by: ../../consolidated/archive/filter-relations.md
~~~

</details>

# Filter Relations Action {#filter-relations}

This is Filter Relations quauable action

Action File Path:

```php
laravel/Modules/Xot/Actions/Model/FilterRelationsAction.php
```

## What it does:

It takes three params:

* the **model** calling the store action
* the **data** array to store

```php
public function execute(Model $model, array $data): Collection {
```

Get the methods of the model to store

```php
$methods = get_class_methods($model);
```

### How the filter works

Transforms the array of data to save to a *Collection* (Illuminate\Support\Collection)

```php
$res = collect($data)
```

* Checks if $item exists in $methods
* While the third parameter (strict) is true, then it check the type of found value in array too
* *Then only if the attribute is a method instead of a simple property then is returned by filter*

```php
->filter(
    function ($item) use ($methods) {
        return \in_array($item,  $methods, false);
    })
```

If the previously filtered model method is a relation instance then it is returned by this filter

```php
->filter(
    function ($item) use ($model) {
        $rows = $model->$item();
        return $rows instanceof \Illuminate\Database\Eloquent\Relations\Relation;
    })
```

* The returned relations will be mapped.
* *related* variable starts *null*
* If the method $model->relation()->getRelated() esists then *related* get the related model of the relation.

###  It returns for every discovered Relation:

* the relation type (belongsTo, hasMany, ecc)
* the related model
* the relation name (user, profile)
* the relation itself

```php
->map(
function ($item) use ($model) {
            $rows = $model->$item();
            $related = null;
            if (method_exists($rows, 'getRelated')) {
                $related = $rows->getRelated();
            }

            return (object) [
                'relationship_type' => class_basename($rows),
                'related' => $related,
                'name' => $item,
                'rows' => $rows,
            ];
        });
        ```

```php
return $res;
```


<a id="store-20ed3f7f9f"></a>

## Store Action

Fonte `model/action/store.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Store Action
description: Store Model with Queuable Action
extends: _layouts.documentation
section: content
status: superseded
superseded_by: ../../consolidated/archive/store.md
~~~

</details>

# Store Action {#store}

This is Store quauable action

Action File Path:

```php
laravel/Modules/Xot/Actions/Model/StoreAction.php
```

## What it does:

It takes three params:

* the **model** calling the store action
* the **data** array to store
*  the **rules** needed to validate data

```php
public function execute(Model $row, array $data, array $rules): Model {
```

* If there is a fillable field named *lang*;
* If *lang* is not set in data;
* Then data get *lang* from the website Locale configuration.

```php
if (! isset($data['lang']) && \in_array('lang',  $row->getFillable(), false)) {
    $data['lang'] = app()->getLocale();
}
```

* If *user_id* is not set in data
* If *user_id* field is fillable in this table
* if *user_id* is not the Primary Key of this model
* Then data get user_id from the current authenticated user

```php
if (! isset($data['user_id'])
    && \in_array('user_id',  $row->getFillable(), false)
    && 'user_id' !== $row->getKeyName()
    ) {
    data['user_id'] = \Auth::id();
}
```

Data is validated with **rules** or throws a Validation error

```php
$validator = Validator::make($data, $rules);
$validator->validate();
```

* The model passed is filled with validated data
* **Fill** fills the model with an array of attributes.

```php
$row = $row->fill($data);
$row->save();
```

Checks if some data attributes belongs to any model relation

```php
$relations = app(FilterRelationsAction::class)->execute($row, array_keys($data));
```

If some attributes belong to relations, then it pass them to the related queuable action to store.

```php
foreach ($relations as $relation) {
    $act = __NAMESPACE__.'\\Store\\'.$relation->relationship_type.'Action';
    $relation->data = $data[$relation->name];
    app($act)->execute($row, $relation);
}
```

Send session flash messages to confirm that the model was created, and returns this model itself.

```php
$msg = 'created! ['.$row->getKey().']!';

Session::flash('status', $msg); // .

return $row;
```


<a id="update-7647261987"></a>

## Updaet Action

Fonte `model/action/update.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Updaet Action
description: Update Model with Queuable Action
extends: _layouts.documentation
section: content
status: superseded
superseded_by: ../../consolidated/archive/update.md
~~~

</details>

# Update Action {#update-action}

This is an example Update action


<a id="model-base-rules-d47c8919e0"></a>

## Regole di Estensione dei Modelli Laraxot

Fonte `model-base-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Regole di Estensione dei Modelli Laraxot"
type: note
status: unverified
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, docs]
qmd: "Regole di Estensione dei Modelli Laraxot"
~~~

</details>

# Regole di Estensione dei Modelli Laraxot

## Regola Fondamentale di Ereditarietà

I modelli devono estendere **SOLO** il `BaseModel` del proprio modulo, **MAI** direttamente `Illuminate\Database\Eloquent\Model` o `Modules\Xot\Models\XotBaseModel`.

### Pattern Corretto

```php
namespace Modules\IndennitaCondizioniLavoro\Models;

class CondizioniLavoro extends BaseModel
{
    // Implementazione modello
}
```

### Anti-Pattern (da evitare)

```php
// ❌ ERRATO: Estensione diretta di Model
namespace Modules\IndennitaCondizioniLavoro\Models;

use Illuminate\Database\Eloquent\Model;

class CondizioniLavoro extends Model
{
    // Implementazione modello
}

// ❌ ERRATO: Estensione di XotBaseModel
namespace Modules\IndennitaCondizioniLavoro\Models;

use Modules\Xot\Models\XotBaseModel;

class CondizioniLavoro extends XotBaseModel
{
    // Implementazione modello
}
```

## Modelli Aggregati e di Totali

I modelli aggregati e di totali (es. `OrganizzativaTotValutatoreId` del modulo Performance) devono estendere il `BaseModel` del loro modulo specifico, **NON** `Modules\Xot\Models\BaseModel`.

### Motivazione

1. **Isolamento**: Ogni modulo può personalizzare il proprio BaseModel
2. **Override locale**: Funzionalità specifiche del modulo possono essere implementate a livello locale
3. **Compliance PHPStan**: Necessario per il livello 10
4. **Coerenza**: Uniformità di comportamento all'interno di ciascun modulo
5. **Personalizzazione**: Compatibilità con logiche specifiche del modulo

### Memoria Storica

Rollback della regola precedente (2025-05-14) effettuato il 2025-05-15, documentato in Performance/docs/organizzativa-models.md. La regola precedente è stata annullata per esigenze di override e compatibilità.

## Eccezioni

Non esistono eccezioni a questa regola. Tutti i modelli concreti devono seguirla.

> ⚠️ **Warning**: Estendere direttamente Model o XotBaseModel può causare override indesiderati, perdita di flessibilità e problemi di compatibilità con logiche locali.

## Implementazione del BaseModel

Ogni modulo deve avere il proprio `BaseModel` che estende `Modules\Xot\Models\XotBaseModel`:

```php
namespace Modules\NomeModulo\Models;

use Modules\Xot\Models\XotBaseModel;

/**
 * Class BaseModel.
 */
abstract class BaseModel extends XotBaseModel
{
    // Personalizzazioni specifiche del modulo
}
```

## Validazione e Controlli

- Eseguire PHPStan livello 9+ per verificare la corretta ereditarietà
- Documentare qualsiasi eccezione con motivazione dettagliata
- Aggiornare la documentazione sia nel modulo che nella root

## Backlink e Riferimenti

- [modules/xot/docs/model_base_rules.md](model_base_rules.md)
- [docs/MODULE_NAMESPACE_RULES.md](../../docs/MODULE_NAMESPACE_RULES.md)
- [modules/performance/docs/organizzativa-models.md](../Performance/docs/organizzativa-models.md)

*Ultimo aggiornamento: maggio 2025*


<a id="model-casting-rules-eb87aaaeda"></a>

## Regole per Model Casting in Laraxot - CRITICO

Fonte `model-casting-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Regole per Model Casting in Laraxot - CRITICO"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "regole per model casting in laraxot - critico xot"
~~~

</details>

# Regole per Model Casting in Laraxot - CRITICO

## ERRORE ARCHITETTURALE GRAVE: Proprietà $casts Deprecata

### ❌ VIETATO ASSOLUTO - Uso della Proprietà $casts

```php
// ❌ ERRORE GRAVE - MAI USARE QUESTA SINTASSI
class User extends BaseModel
{
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'options' => 'array',
    ];
}
```

### ✅ OBBLIGATORIO - Metodo casts()

```php
// ✅ SINTASSI CORRETTA E MODERNA
class User extends BaseModel
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'options' => 'array',
        ];
    }
}
```

## Gravità del Problema

### Perché è un Errore Architetturale Grave

1. **Deprecazione Laravel 12**: La proprietà `$casts` è deprecata in favore del metodo `casts()`
2. **Limitazioni Funzionali**: Non permette l'uso di metodi statici sui caster
3. **Manutenibilità**: Codice legacy che non sfrutta le nuove funzionalità
4. **Conformità**: Non rispetta gli standard moderni di Laravel
5. **Performance**: Il metodo `casts()` è più efficiente e flessibile

### Vantaggi del Metodo casts()

1. **Metodi Statici**: Possibilità di usare metodi statici sui caster built-in
2. **Flessibilità**: Logica dinamica per determinare i cast
3. **Type Safety**: Migliore tipizzazione e supporto PHPStan
4. **Futuro-Proof**: Preparato per le future versioni di Laravel
5. **Funzionalità Avanzate**: Accesso a nuovi caster come `AsEnumCollection::of()`

## Esempi di Migrazione

### Cast Base

```php
// ❌ VECCHIO MODO
protected $casts = [
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
    'is_active' => 'boolean',
];

// ✅ NUOVO MODO
protected function casts(): array
{
    return [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'is_active' => 'boolean',
    ];
}
```

### Cast Avanzati con Enum

```php
// ❌ VECCHIO MODO (limitato)
protected $casts = [
    'status' => UserStatus::class,
    'options' => 'array',
];

// ✅ NUOVO MODO (potente)
protected function casts(): array
{
    return [
        'status' => UserStatus::class,
        'options' => AsEnumCollection::of(UserOption::class),
        'settings' => AsCollection::using(SettingsCollection::class),
    ];
}
```

### Cast con Logica Dinamica

```php
// ✅ POSSIBILE SOLO CON IL METODO casts()
protected function casts(): array
{
    $baseCasts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    if ($this->hasJsonColumn('metadata')) {
        $baseCasts['metadata'] = 'array';
    }

    return $baseCasts;
}
```

## Audit Risultati (2025-08-01)

### File con Errori Trovati: 20

1. `/Themes/Two/Main_files/filament-peek-demo/app/Models/Post.php`
2. `/Themes/Two/Main_files/filament-peek-demo/app/Models/User.php`
3. `/Themes/Two/Main_files/filament-peek-demo/app/Models/Menu.php`
4. `/Modules/Notify/app/Models/NotificationTemplate.php`
5. `/Modules/Notify/app/Models/MailTemplateVersion.php`
6. `/Modules/Notify/app/Models/MailTemplateLog.php`
7. `/Modules/Lang/app/Models/TranslationFile.php`
8. `/Modules/Xot/app/Models/InformationSchemaTable.php`
9. `/Modules/Geo/app/Models/BasePivot.php`
10. `/Modules/Geo/app/Models/BaseMorphPivot.php`
11. `/Modules/Geo/app/Models/BaseModel.php`
12. `/Modules/FormBuilder/app/Models/FormSubmission.php`
13. `/Modules/FormBuilder/app/Models/FormTemplate.php`
14. `/Modules/FormBuilder/app/Models/FormField.php`
15. `/Modules/Geo/app/Models/Location.php`
16. `/Modules/Geo/app/Models/Address.php`
17. `/Modules/Geo/app/Models/Place.php`
18. `/Modules/Chart/project_docs/Chart.php`
19. `/Modules/Chart/project_docs/Chart_conflict.php`
20. `/Modules/Chart/app/Models/Chart.php`

### Priorità di Refactoring

1. **CRITICO**: `BaseModel` e `BasePivot` (influenzano tutti i modelli figli)
2. **ALTO**: Modelli core come `User`, `NotificationTemplate`
3. **MEDIO**: Modelli specifici di modulo
4. **BASSO**: File di documentazione e conflitti

## Piano di Refactoring

### Fase 1: Modelli Base (CRITICO)

- [ ] `Modules/Geo/app/Models/BaseModel.php`
- [ ] `Modules/Geo/app/Models/BasePivot.php`
- [ ] `Modules/Geo/app/Models/BaseMorphPivot.php`

### Fase 2: Modelli Core (ALTO)

- [ ] `Themes/Two/Main_files/filament-peek-demo/app/Models/User.php`
- [ ] `Modules/Notify/app/Models/NotificationTemplate.php`
- [ ] `Modules/Xot/app/Models/InformationSchemaTable.php`

### Fase 3: Modelli Modulo (MEDIO)

- [ ] Tutti gli altri modelli dei moduli

### Fase 4: Cleanup (BASSO)

- [ ] File di documentazione
- [ ] File di conflitto

## Regole di Implementazione

### 1. Tipizzazione Obbligatoria

```php
/**
 * Get the attributes that should be cast.
 *
 * @return array<string, string>
 */
protected function casts(): array
{
    return [
        // ...
    ];
}
```

### 2. Merge con Parent

```php
protected function casts(): array
{
    return array_merge(parent::casts(), [
        'custom_field' => 'datetime',
    ]);
}
```

### 3. Documentazione PHPDoc

```php
/**
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property bool $is_active
 */
class User extends BaseModel
{
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }
}
```

## Validazione e Testing

### PHPStan

- Eseguire PHPStan livello 9+ dopo ogni refactoring
- Verificare che tutti i cast siano tipizzati correttamente

### Test

- Testare che i cast funzionino correttamente
- Verificare compatibilità con codice esistente

## Backlink e Riferimenti

- [model_base_rules.md](model_base_rules.md)
- [../../project_docs/phpstan-cast-fixes-guide.md](../../project_docs/phpstan-cast-fixes-guide.md)
- [Laravel 12 Model Casts Documentation](https://laravel.com/docs/12.x/eloquent-mutators#attribute-casting)

## Ultimo aggiornamento

agosto 2025


<a id="model-classification-7fb745de86"></a>

## Xot Module - Model Classification

Fonte `model-classification.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Xot Module - Model Classification"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "xot module - model classification xot"
~~~

</details>

# Xot Module - Model Classification

## Business-Relevant Models (Require Factories/Seeders)

### ✅ Core Framework Entities
- **Module** - System modules
- **Extra** - Additional data storage
- **Feed** - Data feeds
- **Log** - System logs
- **Cache** - Cache storage

## Infrastructure & Base Classes (No Factories/Seeders Needed)

### 🏗️ Base Classes
- **BaseTreeModel** - Base tree structure model
- **BaseExtra** - Base extra data class
- **XotBaseUuidModel** - Base UUID model
- **XotBasePolicy** - Base policy class
- **BaseComment** - Base comment model
- **BaseMorphPivot** - Base polymorphic pivot
- **XotBaseModel** - Base model class
- **BaseRating** - Base rating model
- **BaseRatingMorph** - Base polymorphic rating

### 🔧 Traits
- **HasExtraTrait** - Extra data functionality trait
- **RelationX** - Advanced relationship trait

### 📊 Infrastructure Models
- **CacheLock** - Cache locking mechanism
- **InformationSchemaTable** - Database schema information
- **HealthCheckResultHistoryItem** - Health check history
- **Session** - User sessions
- **PulseAggregate** - System performance aggregates
- **PulseEntry** - Performance metrics
- **PulseValue** - Performance values

## Recommendations
- Focus factories/seeders on core framework entities if they represent business data
- Most Xot models are infrastructure/base classes that shouldn't have factories
- Base classes and traits are for inheritance only
- Infrastructure models typically don't need factories as they're system-managed
- Evaluate if all these models are actually used in business logic
- Consider that many Xot models may be framework infrastructure rather than business entities


<a id="model-context-protocol-d6c7dab03f"></a>

## model context protocol

Fonte `model-context-protocol.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "model context protocol"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "model context protocol xot"
~~~

</details>




<a id="model-inheritance-rules-d0b6f34963"></a>

## Regole di Ereditarietà dei Modelli - Laraxot PTVX

Fonte `model-inheritance-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Regole di Ereditarietà dei Modelli - Laraxot PTVX"
type: note
status: unverified
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, docs]
qmd: "Regole di Ereditarietà dei Modelli - Laraxot PTVX"
~~~

</details>

# Regole di Ereditarietà dei Modelli - Laraxot PTVX

## Principio Fondamentale

**TUTTI i modelli devono estendere il BaseModel del proprio modulo quando possibile, MAI Model direttamente, a meno che non ci siano configurazioni specifiche che richiedono l'estensione diretta.**

## Regola Generale

### ✅ CORRETTO - Estendere BaseModel del Modulo
```php
<?php

declare(strict_types=1);

namespace Modules\Sigma\Models;

use Modules\Sigma\Models\BaseModel;

class Integparam extends BaseModel
{
    protected $fillable = [
        'ente', 'matr', 'conome', 'nome', 'anv2kd', 'anv2ka',
        'anvist', 'anvpar', 'anvimp', 'anvqta', 'anvvoc', 'anvdes'
    ];
}
```

### ❌ ERRATO - Estendere Model Direttamente
```php
<?php

declare(strict_types=1);

namespace Modules\Sigma\Models;

use Illuminate\Database\Eloquent\Model;

class Integparam extends Model // ❌ ERRATO
{
    // ...
}
```

## Motivazioni

### 1. Configurazioni Centralizzate
Il BaseModel di ogni modulo contiene configurazioni standard:
- Connessione database appropriata
- Timestamps configurati correttamente
- Cast comuni per il modulo
- Traits e funzionalità condivise

### 2. Coerenza Architetturale
- Mantiene la separazione tra moduli
- Evita duplicazione di configurazioni
- Garantisce comportamenti consistenti

### 3. Manutenibilità
- Modifiche centralizzate nel BaseModel
- Riduce la duplicazione di codice
- Facilita l'aggiornamento delle configurazioni

## Eccezioni - Quando Estendere Model Direttamente

### 1. Configurazioni Specifiche
Se un modello ha configurazioni che differiscono significativamente dal BaseModel:

```php
class Wstr01lx extends Model
{
    protected $connection = 'generale';
    public $timestamps = false;
    protected $table = 'wstr01f'; // Tabella diversa

    // Configurazioni specifiche che non possono essere nel BaseModel
}
```

### 2. Compatibilità Legacy
Quando il modello deve mantenere compatibilità con sistemi esterni che richiedono configurazioni specifiche.

### 3. Modelli di Sistema
Modelli che fanno parte dell'infrastruttura del framework e non del dominio di business.

## Pattern per Moduli

### Modulo Sigma
- **BaseModel**: `Modules\Sigma\Models\BaseModel`
- **Configurazioni**: `$connection = 'generale'`, `$timestamps = false`
- **Cast**: Date, decimali, interi per parametri di integrazione

### Modulo User
- **BaseModel**: `Modules\User\Models\BaseModel`
- **Configurazioni**: `$connection = 'user'`, `$timestamps = true`
- **Traits**: `RelationX`, `Updater`

### Modulo Performance
- **BaseModel**: `Modules\Performance\Models\BaseModel`
- **Configurazioni**: Specifiche per gestione performance
- **Cast**: Date, decimali per valutazioni

## Checklist per Nuovi Modelli

Prima di creare un nuovo modello, verificare:

- [ ] Il modulo ha un BaseModel?
- [ ] Le configurazioni del BaseModel sono appropriate per il nuovo modello?
- [ ] Il modello ha configurazioni specifiche che richiedono l'estensione diretta di Model?
- [ ] Il modello è parte del dominio di business del modulo?

## Esempi di Implementazione

### Modello Standard (Estende BaseModel)
```php
<?php

declare(strict_types=1);

namespace Modules\Sigma\Models;

use Modules\Sigma\Models\BaseModel;

/**
 * @property int $id
 * @property string $ente
 * @property string $matr
 * @property string $conome
 * @property string $nome
 * @property \Carbon\Carbon $anv2kd
 * @property \Carbon\Carbon $anv2ka
 * @property int $anvist
 * @property string $anvpar
 * @property float $anvimp
 * @property float $anvqta
 * @property string $anvvoc
 * @property string $anvdes
 */
class Integparam extends BaseModel
{
    protected $fillable = [
        'ente', 'matr', 'conome', 'nome', 'anv2kd', 'anv2ka',
        'anvist', 'anvpar', 'anvimp', 'anvqta', 'anvvoc', 'anvdes'
    ];

    // Cast specifici se necessari (altrimenti ereditati dal BaseModel)
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            // Cast aggiuntivi specifici se necessari
        ]);
    }
}
```

### Modello con Configurazioni Specifiche (Estende Model)
```php
<?php

declare(strict_types=1);

namespace Modules\Sigma\Models;

use Illuminate\Database\Eloquent\Model;

class Wstr01lx extends Model
{
    protected $connection = 'generale';
    public $timestamps = false;
    protected $table = 'wstr01f'; // Tabella specifica

    // Configurazioni specifiche che non possono essere nel BaseModel
}
```

## Validazione PHPStan

Tutti i modelli devono passare la validazione PHPStan livello 9+:

```bash
cd /var/www/html/ptvx/laravel
./vendor/bin/phpstan analyse --level=9 --memory-limit=2G Modules/Sigma/app/Models/Integparam.php
```

## Documentazione Aggiornata

Ogni nuovo modello deve essere documentato in:
1. Documentazione del modulo specifico
2. Documentazione root se necessario
3. Aggiornamento delle rules e memories

## Collegamenti
- [Convenzioni Modelli](domain-04.md)
- [Best Practices Laravel](domain-07.md#laraxot-conventions-89cf0cda58)
- [Regole Migrazioni](domain-06.md#migrations-e1c370534d)

*Ultimo aggiornamento: giugno 2025*


<a id="model-states-best-practices-5a39473dc3"></a>

## Best Practices per Model States e Transizioni Custom

Fonte `model-states-best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Best Practices per Model States e Transizioni Custom"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "best practices per model states e transizioni custom xot"
~~~

</details>

# Best Practices per Model States e Transizioni Custom

## Parametri aggiuntivi nelle transizioni custom

- **Regola**: Se una transizione custom richiede parametri aggiuntivi (es. motivazione), tutte le chiamate a `transitionTo` devono fornire tali parametri.
- **Motivazione**: Evita errori di runtime (ArgumentCountError) e garantisce la tracciabilità delle motivazioni delle transizioni.
- **Checklist**:
  - [ ] La firma del costruttore della transizione è coerente con le chiamate
  - [ ] Tutte le chiamate a `transitionTo` forniscono i parametri richiesti
  - [ ] La documentazione delle transizioni specifica i parametri richiesti
- **Collegamenti**:
  - [Errori comuni nelle transizioni custom (<nome progetto>)](../../<nome progetto>/docs/model-states-errors.md)
  - [README.md centrale](../../../docs/README.md)


<a id="model-8bff33ecad"></a>

## Model

Fonte `model.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Model
description: Model Queuable Actions
extends: _layouts.documentation
section: content
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "model queuable actions xot"
~~~

</details>

### Versione HEAD

# Model Queuable Actions

## Collegamenti tra versioni di model.md
* [model.md](../../../Xot/docs/model.md)
* [model.md](../../../Xot/docs/service/model.md)
* [model.md](../../../xot/project_docs/model.md)
* [model.md](../../../xot/project_docs/service/model.md)

### Versione Incoming

# Model Queuable Actions

---


<a id="models-7efc6ec3bb"></a>

## Modelli

Fonte `models/models.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Modelli"
type: note
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, models]
qmd: "Modelli"
status: superseded
superseded_by: ../models.md
~~~

</details>

# Modelli

## Configurazione Base

### Model
```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
```

### Data Object
```php
namespace App\Data;

use Spatie\LaravelData\Data;

class UserData extends Data
{
    public function __construct(
        public string $name,
        public string $email,
        public ?string $password = null,
    ) {
    }

    public static function fromModel(User $user): self
    {
        return new self(
            name: $user->name,
            email: $user->email,
        );
    }
}
```

## Modelli Base

### Model con Relazioni
```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    protected $fillable = [
        'title',
        'content',
        'user_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
```

### Model con Scope
```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Product extends Model
{
    protected $fillable = [
        'name',
        'price',
        'status',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeExpensive(Builder $query): Builder
    {
        return $query->where('price', '>', 100);
    }
}
```

## Best Practices

### 1. Struttura
- Organizzare per dominio
- Utilizzare i trait
- Documentare i modelli
- Gestire le relazioni

### 2. Performance
- Ottimizzare le query
- Utilizzare il caching
- Implementare il lazy loading
- Monitorare i modelli

### 3. Sicurezza
- Validare i dati
- Proteggere i modelli
- Implementare il logging
- Gestire i fallimenti

### 4. Manutenzione
- Monitorare i modelli
- Gestire le versioni
- Implementare alerting
- Documentare i modelli

## Esempi di Utilizzo

### Model con Eventi
```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'total',
        'status',
    ];

    protected static function booted()
    {
        static::created(function ($order) {
            // Logica dopo la creazione
        });

        static::updated(function ($order) {
            // Logica dopo l'aggiornamento
        });

        static::deleted(function ($order) {
            // Logica dopo l'eliminazione
        });
    }
}
```

### Model con Accessor e Mutator
```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'price',
    ];

    public function getFormattedPriceAttribute(): string
    {
        return '€' . number_format($this->price, 2);
    }

    public function setPriceAttribute($value): void
    {
        $this->attributes['price'] = $value * 100;
    }
}
```

## Strumenti Utili

### Comandi Artisan
```bash
# Creare un modello
php artisan make:model Product

# Creare un modello con migrazione
php artisan make:model Product -m

# Creare un modello con controller
php artisan make:model Product -c
```

### Factory
```php
namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        return [
            'name' => $this->faker->word,
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'status' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
```

## Gestione degli Errori

### Errori di Model
```php
try {
    $product = Product::create([
        'name' => 'Test Product',
        'price' => 100,
    ]);
} catch (\Exception $e) {
    Log::error('Errore nella creazione del prodotto', [
        'error' => $e->getMessage(),
    ]);

    throw $e;
}
```

### Logging
```php
use Illuminate\Support\Facades\Log;

protected static function booted()
{
    static::created(function ($model) {
        Log::info('Modello creato', [
            'model' => get_class($model),
            'id' => $model->id,
        ]);
    });
}
```

## Modelli Avanzati

### Model con Soft Delete
```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'content',
        'user_id',
    ];

    protected $dates = [
        'deleted_at',
    ];
}
```

### Model con Polimorfismo
```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Comment extends Model
{
    protected $fillable = [
        'content',
        'user_id',
    ];

    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }
}
```


<a id="namespace-autoload-pattern-5096c386a0"></a>

## Pattern di Autoload nei Moduli Laravel

Fonte `namespace-autoload-pattern.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Pattern di Autoload nei Moduli Laravel"
type: note
status: unverified
created: 2026-09-24
updated: 2026-10-20
module: Xot
tags: [xot, docs]
qmd: "Pattern di Autoload nei Moduli Laravel"
~~~

</details>

# Pattern di Autoload nei Moduli Laravel

## Il Pattern Corretto

Nei moduli Laravel con Nwidart, esiste un pattern specifico per l'autoload delle classi che deve essere rispettato per evitare errori di namespace.

### Struttura di Base

1. **Struttura fisica dei file**:
   ```
   Modules/
     ModuleName/
       app/
         Console/
           Commands/
             MyCommand.php
   ```

2. **Namespace corretto nei file**:
   ```php
   namespace Modules\ModuleName\Console\Commands;
   ```

3. **Configurazione corretta dell'autoload in composer.json**:
   ```json
   "autoload": {
     "psr-4": {
       "Modules\\ModuleName\\": ""
     }
   }
   ```

## Errore Comune

Un errore comune è impostare l'autoload in questo modo:

```json
"autoload": {
  "psr-4": {
    "Modules\\ModuleName\\": "app/"
  }
}
```

Questo crea una discrepanza tra:
- Il namespace logico: `Modules\ModuleName\Console\Commands`
- Dove l'autoloader cerca il file: `app/Console/Commands/MyCommand.php`

### Sintomo dell'Errore

Quando si verifica questo errore, il sistema cercherà la classe in un namespace errato:

```
Target class [Modules\ModuleName\App\Console\Commands\MyCommand] does not exist.
```

## Come Risolvere

### Soluzione 1: Correggere l'autoload in composer.json

```json
"autoload": {
  "psr-4": {
    "Modules\\ModuleName\\": ""
  }
}
```

### Soluzione 2: Adattare i namespace nei file

Se non è possibile modificare composer.json, adattare i namespace nei file:

```php
namespace Modules\ModuleName\App\Console\Commands;
```

## Best Practice

1. **Coerenza**: Mantieni coerenza tra tutti i moduli
2. **Documentazione**: Documenta chiaramente il pattern scelto
3. **Verifica**: Verifica sempre il funzionamento dopo modifiche all'autoload

## Collegamenti

- [Convenzioni di Namespace](/var/www/html/base_saluteora/laravel/Modules/Xot/docs/namespace_conventions.md)
- [Struttura Moduli](/var/www/html/base_saluteora/laravel/Modules/Xot/docs/module_structure.md)


<a id="actions-import-pdf-8312343a29"></a>

## actions import pdf

Fonte `note-codice/actions-import-pdf.md`

Reading Content from a PDF File in Laravel
https://medium.com/@miladev95/reading-content-from-a-pdf-file-in-laravel-f199761960ab


<a id="actions-links-1041efab53"></a>

## actions links

Fonte `note-codice/actions-links.md`

https://martinjoo.dev/how-to-use-data-transfer-objects-and-actions-in-laravel

https://freek.dev/1371-refactoring-to-actions


<a id="actions-model-relationships-beb85d70d4"></a>

## actions model relationships

Fonte `note-codice/actions-model-relationships.md`

https://dev.to/codeofaccuracy/hasone-through-relationship-5g2e

hasOneThrough


<a id="models-traits-links-17dceb510d"></a>

## models traits links

Fonte `note-codice/models-traits-links.md`

https://laravel-news.com/working-with-laravel-model-events


<a id="support-to-queueable-actions-e92550a9e9"></a>

## Support to Queueable Actions

Fonte `plans/support-to-queueable-actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Support to Queueable Actions"
type: note
status: in-progress
updated: 2026-11-20

status: draft
updated: 2026-10-22
tags: [docs, xot, plans]
qmd: "support to queueable actions xot"
~~~

</details>

# Support to Queueable Actions

## Intent

`app/Support` mixed registries, schema probes, formatters, adapters and domain
operations under a name that does not describe their lifecycle. The migration
assigns each responsibility to its owning module and exposes executable use
cases through Spatie Queueable Actions.

## Rules

- No directory named `Support` remains anywhere below a production module
  `app/` root. Test fixtures may use `tests/Support` because those helpers are
  test infrastructure, not application behavior.
- Actions live under the owning module's `app/Actions` namespace and expose a
  typed `execute()` method.
- Existing domain APIs are preserved through the already-canonical Actions;
  callers and tests are migrated together, without compatibility classes in
  `Support`.
- Pure multi-operation contracts and infrastructure adapters remain adapters or
  contracts when they are not use cases; they are not forced into a fake queue.
- No `Support` namespace is retained under production `app`; technical code is
  named by its role (`Adapters`, `Infrastructure`, `Contracts`) and executable
  behavior is exposed by an Action.
- A class is not made queueable merely because it was previously placed in a
  Support folder. Queueability belongs to an application use case; framework
  builders and pure infrastructure keep their native role in a semantic
  namespace.
- Seeder fixtures are named by their purpose (`Database/Seeders/Demo`), so
  deterministic demo data remains explicit without pretending it is an
  asynchronous application use case.
- The migration must preserve localization, nullable behavior, serialization,
  and Filament panel configuration.

## Work sequence

1. Inventory each Support class and all callers.
2. Reuse existing Actions where an equivalent already exists.
3. Convert only the remaining executable responsibility to a typed Action.
4. Migrate imports, tests and module documentation.
5. Prove no Support directories or namespaces remain, then run PHPStan and
   focused tests.

## Verification gates

```bash
find laravel/Modules -type d -path '*/app/*/Support' -o -type d -path '*/app/Support'
rg -n '^(namespace|use) (Modules|Themes|App)\\[^;]*\\Support([\\; ]|\\\\)' laravel/Modules laravel/Themes
cd laravel && ./vendor/bin/phpstan analyse Modules --memory-limit=1G
```

The first two commands must return no active application references. Runtime
tests remain subject to the configured test database and are reported as
unverified if that external dependency is unavailable.


## Status 2026-10-22

Production `app/Support` = **0**. Faux-Action cleanup: Geo config → `Infrastructure\Config`;
AI registry → `Adapters`; Blog ArticleDelegates morto rimosso. Ratchet: `NoServicesTest`.
Process: `docs/second-brain/process/no-app-support-queueable-actions.md`.

## Status 2026-11-20: erano tornate

Lo stato del 2026-10-22 diceva «Production `app/Support` = 0». Il 2026-11-20 le
cartelle erano **sei**, con 11 file, e `NoServicesTest` rosso su entrambe le
asserzioni che le sorvegliano. Stesso fenomeno dei `Services` cancellati lo
stesso giorno (base_quaeris_fila5#247): i moduli sono repo separati e il pull le
riporta.

Le classi erano nove (gli altri due dei file che `NoServicesTest` elencava —
`TenantScope.php` e `InteractsWithTenant.php` — **usavano** quel namespace senza
starci dentro). Otto delle nove non avevano chiamanti di produzione, e per
ognuna esisteva il successore o la copia canonica.

| file | esito |
|---|---|
| `AI/app/Support/AiJsonResponseDecoder` | terza copia del decoder; canonica `Actions/AiJsonResponseDecoderAction` |
| `AI/app/Support/PredictionDraftFallbackTemplates` | canonica `Actions/PredictionDraftFallbackTemplatesAction` |
| `AI/app/Support/ScalarCaster` | zero riferimenti, in nessuna forma |
| `AI/app/Actions/Support/MakeAIRequestAction` | gemello morto del vivo in `Actions/`: `handle()` oltre `execute()`, `sleep()` nudo |
| `AI/app/Actions/Support/RequestChatCompletionAction` | zero riferimenti; `sleep()` nudo anche dopo l'ultimo tentativo |
| `Geo/app/Support/GeoMapDataset` | zero riferimenti |
| `Geo/app/Actions/Geo/Support/GeoMapDatasetAction` | zero riferimenti |
| `Geo/app/Filament/Forms/Components/Support/CoordinatePickerHelpers` | copia rimasta indietro: il vivo e' in `Components/`, che `XotBaseCoordinateField` risolve **senza `use`** perche' e' nel proprio namespace |

La nona era viva: `User/app/Support/AuthenticatedTenantKey`, chiamata da
`Models\Scopes\TenantScope:32` e da `Models\Traits\InteractsWithTenant:54`,
quindi nel percorso di ogni query sui modelli con tenancy.

**Non** e' diventato una Action, seguendo la regola scritta qui sopra: non e' un
caso d'uso, e' un risolutore sincrono dentro uno scope Eloquent, e renderlo
accodabile aggiungerebbe una risoluzione dal container a ogni query. E' andato in
`User/app/Infrastructure/Tenant/`, sul precedente di
`Geo/app/Infrastructure/Config` citato nello stato di ottobre.

Nel passaggio e' emerso che il suo docblock descriveva **un altro progetto**:
elencava «cameriere, cassa, cucina, bar, HACCP» e parlava di «ristorante», in un
progetto di sondaggi. Il modulo e' condiviso e si era portato dietro il dominio
di chi l'aveva scritto per primo. Il codice e' generico (prende il primo tenant),
la descrizione no: riscritta in termini di organizzazione, con la nota che quel
`first()` diventa un bug silenzioso il giorno in cui un utente appartiene a due.

Esito: `NoServicesTest` **8 asserzioni su 8 verdi**, da 6 rosse della mattina.
`phpstan analyse`: `[OK] No errors`.

Il cancello di verifica di questo piano, rimisurato:

```
find laravel/Modules/*/app laravel/Themes -type d -name Support     (vuoto)
```


<a id="safe-casting-actions-403f8e8eb1"></a>

## Safe Casting Actions - DRY & KISS Implementation

Fonte `safe-casting-actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Safe Casting Actions - DRY & KISS Implementation"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "safe casting actions - dry & kiss implementation xot"
~~~

</details>

# Safe Casting Actions - DRY & KISS Implementation

## Overview

The Safe Casting Actions provide a centralized, robust solution for handling PHPStan "Cannot cast mixed to X" errors throughout the codebase. These actions follow DRY (Don't Repeat Yourself) and KISS (Keep It Simple, Stupid) principles.

## Available Actions

### SafeFloatCastAction

Located: `Modules\Xot\Actions\Cast\SafeFloatCastAction`

#### Basic Usage

```php
use Modules\Xot\Actions\Cast\SafeFloatCastAction;

// Basic casting
$value = SafeFloatCastAction::cast($mixedValue);

// With custom default
$value = SafeFloatCastAction::cast($mixedValue, 10.5);

// With precision control
$value = SafeFloatCastAction::castWithPrecision($mixedValue, 2); // 2 decimal places

// With range validation
$percentage = SafeFloatCastAction::castWithRange($mixedValue, 0.0, 100.0);

// As percentage (0-100)
$percentage = SafeFloatCastAction::castAsPercentage($mixedValue);

// As currency (positive, 2 decimals)
$amount = SafeFloatCastAction::castAsCurrency($mixedValue);
```

#### Replacing PHPStan Errors

**Before (PHPStan Error):**
```php
// ❌ Cannot cast mixed to float
$data[$key] = number_format((float) $item, 2, '.', '');
```

**After (PHPStan Compliant):**
```php
// ✅ Safe casting
$numericValue = SafeFloatCastAction::cast($item, 0.0);
$data[$key] = number_format($numericValue, 2, '.', '');
```

### SafeIntCastAction

Located: `Modules\Xot\Actions\Cast\SafeIntCastAction`

#### Basic Usage

```php
use Modules\Xot\Actions\Cast\SafeIntCastAction;

// Basic casting
$value = SafeIntCastAction::cast($mixedValue);

// With custom default
$value = SafeIntCastAction::cast($mixedValue, 1);

// With range validation
$count = SafeIntCastAction::castWithRange($mixedValue, 0, 100);

// As positive ID
$id = SafeIntCastAction::castAsId($mixedValue); // Always >= 1
```

#### Replacing PHPStan Errors

**Before (PHPStan Error):**
```php
// ❌ Cannot cast mixed to int
$this->tries = (int) $config['tries'];
```

**After (PHPStan Compliant):**
```php
// ✅ Safe casting
$this->tries = SafeIntCastAction::cast($config['tries'], 3);
```

### SafeStringCastAction

Located: `Modules\Xot\Actions\Cast\SafeStringCastAction` (existing)

## Common Use Cases

### 1. Chart Data Processing

```php
// Before
foreach ($data as $key => $item) {
    $data[$key] = number_format((float) $item, 2, '.', ''); // PHPStan error
}

// After
foreach ($data as $key => $item) {
    $numericValue = SafeFloatCastAction::castWithPrecision($item, 2, 0.0);
    $data[$key] = number_format($numericValue, 2, '.', '');
}
```

### 2. Configuration Values

```php
// Before
$timeout = (int) config('app.timeout'); // PHPStan error

// After
$timeout = SafeIntCastAction::cast(config('app.timeout'), 30);
```

### 3. API Response Processing

```php
// Before
$elevation = (float) $response['elevation']; // PHPStan error

// After
$elevation = SafeFloatCastAction::cast($response['elevation'], 0.0);
```

### 4. Coordinate Handling

```php
// Before
$latitude = (float) $data['lat']; // PHPStan error
$longitude = (float) $data['lng']; // PHPStan error

// After
$latitude = SafeFloatCastAction::castWithRange($data['lat'], -90.0, 90.0, 0.0);
$longitude = SafeFloatCastAction::castWithRange($data['lng'], -180.0, 180.0, 0.0);
```

### 5. Percentage Calculations

```php
// Before
$percentage = ((float) $completed / (float) $total) * 100; // PHPStan errors

// After
$completed = SafeFloatCastAction::cast($completed, 0.0);
$total = SafeFloatCastAction::cast($total, 1.0);
$percentage = SafeFloatCastAction::castAsPercentage(($completed / $total) * 100);
```

## Benefits

### DRY (Don't Repeat Yourself)
- Centralized casting logic
- No duplication of type checking code
- Consistent behavior across the entire codebase

### KISS (Keep It Simple, Stupid)
- Simple, intuitive API
- Clear method names
- Minimal cognitive overhead

### Robustness
- Handles all edge cases (null, empty strings, objects, arrays)
- Prevents infinite/NaN values
- Graceful fallbacks with sensible defaults

### PHPStan Compliance
- Eliminates "Cannot cast mixed to X" errors
- Maintains strict type safety
- Improves static analysis confidence

## Migration Strategy

1. **Identify PHPStan Errors**: Look for "Cannot cast mixed to float/int" errors
2. **Replace Direct Casts**: Replace `(float)` and `(int)` casts with safe actions
3. **Add Imports**: Import the appropriate casting action
4. **Set Defaults**: Choose appropriate default values for your use case
5. **Test**: Verify the behavior matches expectations

## Performance Considerations

- Actions are lightweight and fast
- Minimal overhead compared to manual type checking
- Can be queued for heavy processing if needed (implements QueueableAction)
- Static methods provide direct access without container resolution

## Future Enhancements

- `SafeBoolCastAction` for boolean casting
- `SafeArrayCastAction` for array casting
- Additional utility methods based on common use cases
- Integration with Laravel validation rules

## Related Documentation

- [PHPStan Level 10 Guidelines](phpstan_level10_guidelines.md)
- [Type Safety Best Practices](type_safety_best_practices.md)
- [Laraxot Coding Standards](../../../../docs/project/coding_standards.md)


<a id="safe-float-cast-action-87d46ddaaf"></a>

## SafeFloatCastAction

Fonte `safe-float-cast-action.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "SafeFloatCastAction"
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot]
qmd: "safefloatcastaction xot"
~~~

</details>

# SafeFloatCastAction

## Descrizione

L'azione `SafeFloatCastAction` fornisce un modo sicuro e consistente per convertire valori di tipo `mixed` in `float`. Questa azione centralizza la logica di cast per evitare duplicazioni di codice (principio DRY) e garantire un comportamento prevedibile in tutto il codebase.

## Principi Applicati

- **DRY (Don't Repeat Yourself)**: Centralizza la logica di cast float evitando duplicazioni
- **KISS (Keep It Simple, Stupid)**: Logica semplice e diretta, facile da comprendere e mantenere
- **Type Safety**: Gestione sicura dei tipi con validazioni appropriate
- **Consistency**: Comportamento consistente in tutto il progetto

## Utilizzo

### Metodo di Istanza

```php
use Modules\Xot\Actions\Cast\SafeFloatCastAction;

$action = app(SafeFloatCastAction::class);

// Conversione base
$float = $action->execute('123.45'); // 123.45
$float = $action->execute(null); // 0.0
$float = $action->execute('invalid', 10.0); // 10.0

// Conversione con range
$float = $action->executeWithRange('150.0', 0.0, 100.0); // 100.0 (clamped)
```

### Metodo Statico

```php
use Modules\Xot\Actions\Cast\SafeFloatCastAction;

// Conversione base
$float = SafeFloatCastAction::cast('123.45'); // 123.45
$float = SafeFloatCastAction::cast(null, 5.0); // 5.0

// Conversione con range
$float = SafeFloatCastAction::castWithRange('150.0', 0.0, 100.0); // 100.0
```

## Comportamento per Tipo

| Tipo Input | Comportamento | Esempio |
|------------|---------------|---------|
| `float` | Restituito direttamente | `123.45` → `123.45` |
| `int` | Convertito in float | `123` → `123.0` |
| `null` | Restituisce default | `null` → `0.0` |
| `string` (numerica) | Convertita in float | `"123.45"` → `123.45` |
| `string` (vuota) | Restituisce default | `""` → `0.0` |
| `string` (non numerica) | Restituisce default | `"abc"` → `0.0` |
| `bool` | Convertito (true=1.0, false=0.0) | `true` → `1.0` |
| Altri tipi | Restituisce default | `[]` → `0.0` |

## Validazioni

### Numeri Infiniti e NaN

L'azione verifica che i numeri convertiti siano finiti:

```php
$action = app(SafeFloatCastAction::class);

// Numeri infiniti vengono gestiti come default
$float = $action->execute('INF'); // 0.0
$float = $action->execute('NAN'); // 0.0
```

### Range Validation

Il metodo `executeWithRange` garantisce che il valore sia entro i limiti specificati:

```php
$action = app(SafeFloatCastAction::class);

// Clamp automatico
$float = $action->executeWithRange('150.0', 0.0, 100.0); // 100.0
$float = $action->executeWithRange('-10.0', 0.0, 100.0); // 0.0
```

## Esempi Pratici

### Nel Modello Eloquent

```php
use Modules\Xot\Actions\Cast\SafeFloatCastAction;

class Product extends BaseModel
{
    public function getPriceAttribute($value): float
    {
        return SafeFloatCastAction::cast($value, 0.0);
    }

    public function setPriceAttribute($value): void
    {
        $this->attributes['price'] = SafeFloatCastAction::cast($value, 0.0);
    }
}
```

### Nel Controller

```php
use Modules\Xot\Actions\Cast\SafeFloatCastAction;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $total = SafeFloatCastAction::cast($request->input('total'), 0.0);
        $tax = SafeFloatCastAction::cast($request->input('tax'), 0.0);

        // Calcolo sicuro
        $finalTotal = $total + $tax;

        // ...
    }
}
```

### Nel Service

```php
use Modules\Xot\Actions\Cast\SafeFloatCastAction;

class CalculationService
{
    public function calculatePercentage(float $value, float $total): float
    {
        $safeValue = SafeFloatCastAction::cast($value);
        $safeTotal = SafeFloatCastAction::cast($total);

        if ($safeTotal === 0.0) {
            return 0.0;
        }

        return ($safeValue / $safeTotal) * 100;
    }
}
```

## Best Practices

1. **Sempre specificare un default**: Evita valori inaspettati
2. **Usa il range validation**: Per valori che devono essere entro limiti specifici
3. **Documenta il comportamento**: Soprattutto per valori che potrebbero essere null
4. **Testa i casi edge**: Stringhe vuote, null, valori non numerici

## Testing

```php
use Modules\Xot\Actions\Cast\SafeFloatCastAction;

class SafeFloatCastActionTest extends TestCase
{
    public function test_cast_string_to_float()
    {
        $result = SafeFloatCastAction::cast('123.45');
        $this->assertEquals(123.45, $result);
    }

    public function test_cast_null_with_default()
    {
        $result = SafeFloatCastAction::cast(null, 10.0);
        $this->assertEquals(10.0, $result);
    }

    public function test_cast_with_range()
    {
        $result = SafeFloatCastAction::castWithRange('150.0', 0.0, 100.0);
        $this->assertEquals(100.0, $result);
    }
}
```

## Collegamenti

- [SafeStringCastAction](../actions/cast/safe-string-cast-action.md)
- [Xot Actions Documentation](../actions/README.md)
- [DRY Principle](../../project_docs/dry-principle.md)
- [KISS Principle](../../project_docs/kiss-principle.md)

---

*Ultimo aggiornamento: 2025-01-06*


<a id="model-403dc20d89"></a>

## ModelService

Fonte `service/model.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: ModelService
description: Handle models with ModelService
extends: _layouts.documentation
section: content
type: note
status: draft
updated: 2026-10-18
tags: [docs, xot, service]
qmd: "modelservice xot"
~~~

</details>

# ModelService

### Returns the instance of the class

```php
public static function make(): self
```

Example

```php
ModelService::make();
```

### Set the property *model* from the *model instance*

```php
public function setModel(Model $model): self {
```

Example

```php
$row=User::get()->first();
ModelService::make()->setModel($row): self {
```

### Set the property *model* from the *class name with namespace*

```php
public function setModelClass(string $class): self {
```

Example

```php
ModelService::make()->setModelClass(\Modules\Xot\Datas\XotData::make()->getUserClass()): self {
```

### Uses the model property and search the passed **$data** in its *relationships*

```php
public function getRelationshipsAndData(array $data): array
```

Example

```php
/*
Profile table
$table->bigIncrements('id');
$table->string('location')->nullable();
$table->integer('user_id')->nullable();
*/

/*
User table
$table->bigIncrements('id');
$table->string('first_name')->nullable();
$table->string('email')->nullable();
*/

/*
Profile model
public function user(): BelongsTo {
    return $this->belongsTo(\Modules\Xot\Datas\XotData::make()->getUserClass());
}
*/

$profile=Profile::get()->first();
ModelService::make()->setModel($profile)->getRelationshipsAndData(['first_name'=>'Davide','email'=>'davide@davide.xx','location'=>'Venezia']);
```

Get class methods inside *model* property

```php
$methods = get_class_methods($model);
```

Filter *methods data* instead of simple properties data

```php
$data = collect($data)->filter(
function ($item, $key) use ($methods) {
    return \in_array($key,  $methods, false);
})
```

* If the array key is not a strings returns error
* Set $rows as the model relation to $k (the key)
* Initialize $related to null
* If $rows has the method getRelated, sets $related to the *model of its relationship*

* **Returns the:**
+ relationship type (BelongsTo, HasMany, ManyToMany, ecc..)
+ relation instance
+ related model
+ related attributes
+ name of the relation (user, profile, relatedModelName, ecc)
+ relationship itself

```php
)->map(
    function ($v, $k) use ($model, $data) {
        if (! \is_string($k)) {
            dddx([$k, $v, $data]);
        }

        $rows = $model->$k();
        $related = null;
        if (\is_object($rows) && method_exists($rows, 'getRelated')) {
            $related = $rows->getRelated();
        }

        return (object) [
            'relationship_type' => class_basename($rows),
            'is_relation' => $rows instanceof \Illuminate\Database\Eloquent\Relations\Relation,
            'related' => $related,
            'data' => $v,
            'name' => $k,
            'rows' => $rows,
        ];
    })
```

### Returns the class associated with its name (morphmapped)

```php
public function getPostType(): string {
```

Example

```php
$profile=PressPost::get()->first();
ModelService::make()->setModel($profile)->getPostType();
```

Reads *morph_map* value from the morph_map.php configuration, inside every domain

```php
$models = config('morph_map');

/*
Example

return [
    'model1' => 'Modules\ModuleName\Models\Model1',
    'model2' => 'Modules\ModuleName\Models\Model2',
    'model3' => ''Modules\ModuleName\Models\Model3',
];
*/
```

Serch the name of the $model class inside morph_map.php array (in this case is PressPost)

```php
$post_type = collect($models)->search(\get_class($model));
```

If it doesn't fine anything it sets $post_type to the **snake case name** of the setted $this->model (PressPost)

```php
if (false === $post_type) {
    $post_type = snake_case(class_basename($model));

/*
$post_type='press_post'*/
```

Set the morph map for polymorphic relation, and return an array

```php
    Relation::morphMap([$post_type => \get_class($model)]);
    /* Return
    ['press_post' => 'Modules\ModuleName\Models\PressPost']
    */
}
```

Set the morph map for polymorphic relation, and return an array

```php
    Relation::morphMap([$post_type => \get_class($model)]);
    /* Return
    ['press_post' => 'Modules\ModuleName\Models\PressPost']
    */
}
```

Returns the previous name => class association

```php
return (string) $post_type;
```

### Get relation names from *model* property

```php
public function getRelations(): array {
```

Example

```php
$profile=PressPost::get()->first();
ModelService::make()->setModel($profile)->getRelations();
```

* The reflection class is used to get information about the current state of the application.
* It's called reflection, because it looks at itself, and can tell you information about the program your running, at runtime.

```php
$reflector = new ReflectionClass($model);
```

Get the methods from the reflected $model class

```php
$methods = $reflector->getMethods();
```

Get the doc comment if it exists, otherwise false

```php
foreach ($methods as $method) {
    $doc = $method->getDocComment();
```

Get the method name (inside foreach)

```php
    $res = $method->getName();
```
* If the number of required parameters for this methos are Zero
* If the class of this method is $model
* If the method's $doc isn't false and strpos has the substring *\\Relations\\*

* Then the array $relations adds the method name ($method->getName())

```php
if (0 === $method->getNumberOfRequiredParameters() && $method->class === \get_class($model)) {
        if ($doc && false !== strpos($doc, '\\Relations\\')) {
        $relations[] = $res;
    }
}

return $relations;
```

### Get relationships from *model*

```php
public function getRelationships(): array {
```

Example


```php
$profile=PressPost::get()->first();
ModelService::make()->setModel($profile)->getRelationships();
```

* Gets the reflection class from $model
* Gets the public methods from reflection class, and iterates on themù


* If the current function name (getRelationships) is equal to the method name
* OR If the method has more then 0 parameters
* OR if the method class name is different then model class name
* Then the cycle stops and continue the next iteration

```php
$model = $this->model;
$relationships = [];

foreach ((new ReflectionClass($model))->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
    if ($method->class !== \get_class($model)
    || ! empty($method->getParameters())
    || __FUNCTION__ === $method->getName()
    ) {
        continue;
    }
```
## Collegamenti tra versioni di model.md
* [model.md](domain-06.md#model-8bff33ecad)
* [model.md](domain-06.md#model-403dc20d89)

```

```


<a id="queueable-action-migration-b2d2aad321"></a>

## QueueableAction Migration for Xot Services

Fonte `services/queueable-action-migration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "QueueableAction Migration for Xot Services"
type: note
status: unverified
created: 2026-10-20
updated: 2026-10-20
module: Xot
tags: [xot, services]
qmd: "QueueableAction Migration for Xot Services"
~~~

</details>

# QueueableAction Migration for Xot Services

## Overview
This document describes the migration of core Xot Services to use Spatie QueueableAction for queue-capable execution where appropriate.

## Migration Strategy

### Static-only Services
For services with only static methods (`ThemeService`, `RouteService`, `RouteDynService`, `HtmlService`, `ArtisanService`):
- **Kept**: All existing static methods intact for backward compatibility
- **Added**: `use Spatie\QueueableAction\QueueableAction;` trait
- **Added**: `execute()` instance method that delegates to the primary operation
- **Pattern**: `public function execute(...): ... { return $this->original_method(...); }`

### Instance-based Services
For services with instance state (`ModuleService`, `UrlService`):
- **Kept**: All existing instance methods (`getInstance()`, `make()`, etc.)
- **Added**: `use Spatie\QueueableAction\QueueableAction;` trait
- **Added**: `execute()` instance method that accepts the same parameters as the primary operation
- **Pattern**: `public function execute(string $name): array { return $this->setName($name)->getModels(); }`

### Trend Adapters (AbstractAdapter + PgsqlAdapter, MySqlAdapter, SqliteAdapter)
- **AbstractAdapter**: Added `use QueueableAction;` trait and `execute(string $column, string $interval): string`
- **Concrete Adapters**: Added `use QueueableAction;` trait (inherit queue capability)
- **Pattern**: Simple delegation pattern - adapters don't override execute() as they inherit from AbstractAdapter

### Translators (BaseTranslator + MyMemory, Apertium, Google, DeepL, Systran)
- **BaseTranslator**: Added `use QueueableAction;` trait and `execute(string $text = '', string $from = '', string $to = ''): string`
- **Concrete Translators**: Added `use QueueableAction;` trait (inherit queue capability)
- **Note**: Translator classes are mostly stubs/empty; they inherit the execute() method from BaseTranslator

## Decision Rationale

### Why not convert entirely to Action classes?
1. **Backward Compatibility**: Maintaining static methods is crucial for existing code
2. **Pattern Consistency**: Some services have static state that's tricky to translate to Actions
3. **Existing Actions**: Some operations already have dedicated Action classes (`RegisterDynamicRoutesAction` corresponds to `RouteDynService::dynamic_route()`)

### Why use QueueableAction trait on services?
1. **Minimal Changes**: Adding the trait is the least invasive way to enable queue execution
2. **Graceful Migration**: Developers can gradually move operations to queues without breaking changes
3. **Consistent API**: Using the same QueueableAction pattern across all services provides a unified interface

## Usage Examples

### ThemeService Queue Execution
```php
// Static call (existing)
ThemeService::setTheme('dark');

// Queueable call
$service = new ThemeService();
$service->onQueue('high')->execute('light'); // Sets theme to 'light' when processed
```

### ModuleService Queue Execution
```php
// Static call (existing)
$models = ModuleService::getInstance()->setName('blog')->getModels();

// Queueable call
$service = new ModuleService();
$service->onQueue('default')->execute('blog'); // Returns blog models when processed
```

### RouteDynService Queue Execution
```php
// Static call (existing)
RouteDynService::dynamic_route($routes);

// Queueable call
$service = new RouteDynService();
$service->onQueue('route-builder')->execute($routes); // Processes routes when executed
```

## Files Modified

### Core Services
- `app/Services/ModuleService.php`
- `app/Services/XotService.php`
- `app/Services/ThemeService.php`
- `app/Services/RouteDynService.php`
- `app/Services/RouteService.php`
- `app/Services/HtmlService.php`
- `app/Services/ArtisanService.php`
- `app/Services/UrlService.php`

### Trend Adapters
- `app/Services/Trend/Adapters/AbstractAdapter.php`
- `app/Services/Trend/Adapters/PgsqlAdapter.php`
- `app/Services/Trend/Adapters/MySqlAdapter.php`
- `app/Services/Trend/Adapters/SqliteAdapter.php`

### Translators
- `app/Services/Translators/BaseTranslator.php`
- `app/Services/Translators/MyMemory.php`
- `app/Services/Translators/Apertium.php`
- `app/Services/Translators/Google.php`
- `app/Services/Translators/DeepL.php`
- `app/Services/Translators/Systran.php`

## Testing Considerations

1. **Static Methods**: Ensure all existing static method calls continue to work
2. **Queue Jobs**: Test that queue execution properly dispatches jobs
3. **Dependencies**: Verify that any Laravel services or dependencies work in queue context
4. **Error Handling**: Ensure errors during queue execution are handled appropriately

## Future Migration Path

These changes provide a foundation for gradually moving operations to queues. Future improvements could include:

1. **Full Action Conversion**: Convert static-heavy services to Action classes
2. **Action-per-Method**: Create separate Actions for each service operation (like `RegisterDynamicRoutesAction`)
3. **Queue Configuration**: Fine-tune queue settings for different types of operations

## Security and Performance

1. **Queue Security**: Sensitive operations can be moved to queues with proper permissions
2. **Error Isolation**: Queue failures don't affect request processing
3. **Resource Management**: CPU-intensive operations can be moved out of request context

---

*This migration maintains full backward compatibility while enabling queue execution capabilities across all core Xot services.*

Last Updated: 2026-10-20


<a id="architecture-3f6db93689"></a>

## Architecture

Fonte `wiki/Architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Architecture"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "Architecture"
issues: []
discussions: []
module: Xot
concept: Architecture
last_updated: 2026-04-15
status: superseded
superseded_by: architecture.md
~~~

</details>

> Nota 2026-10-14 (docs-audit): Copia di wiki/architecture.md con le stesse affermazioni non verificate (getFormSchemaImplementation() assente, trait HasXotTable/HasExtra non usati da BaseModel, vincolo * presente in 23 requisiti su 37 di composer.json, nessun test arch()). Contenuto non riscritto, verificare prima di usarlo.

# Xot Module Architecture

The **Xot** module serves as the core foundation for the Laraxot ecosystem. It implements a multi-layered architectural pattern based on DRY, KISS, and SOLID principles.

## 1. Core Layers

The system is organized into four distinct levels of abstraction:

- **Level 0: Laravel Framework**: The base engine (Eloquent, Service Container, Events).
- **Level 1: Xot Base Layer**: Provides universal base classes (`XotBaseModel`, `XotBaseResource`, `XotBaseServiceProvider`).
- **Level 2: Business Modules**: Domain-specific modules (e.g., `Incentivi`, `Rating`) that extend Level 1 components.
- **Level 3: Application Layer**: The final integration (Controllers, Routes, Views).

## 2. Key Base Components

### [[BaseModel]]
Abstract class that all domain models must extend.
- **Responsibilities**: Automatic `extra` field management, standard casts, and common traits.
- **Traits used**: `HasXotTable`, `HasExtra`.

### [[XotBaseResource]]
Base class for Filament resources.
- **Responsibilities**: Automatic translation handling, standardized table/form patterns.
- **Contract**: Requires implementation of `getFormSchemaImplementation()`.

### [[XotBaseServiceProvider]]
The bootstrap engine for every module.
- **Responsibilities**: Automatic discovery of Views, Translations, Migrations, and Routes.

## 3. Dependency Management

Xot enforces strict dependency rules via `composer.json`:
- **Version Constraints**: Use `^` or `~`, never `*`.
- **Path Repositories**: Supports local module development within the monorepo.
- **Quality Scripts**: Standardized commands for `analyse`, `test`, and `format`.

## 4. Execution Flow

1. **Laravel Boot**: Basic framework initialization.
2. **Xot Discovery**: Scanning `Modules/` directory and loading service providers.
3. **Resource Loading**: Dynamic loading of views and translations.
4. **Component Registration**: Final registration of Filament and Livewire components.

## 5. Architectural Patterns

The module promotes several design patterns:
- **Repository Pattern**: Abstracting data access.
- **Service Layer**: Decoupling business logic from controllers (Note: PTVX prefers [[Actions]] over Services).
- **Observer Pattern**: Handling model events centrally.

## 6. Verification

Architectural integrity is verified via:
- **PHPStan Level 10**: Strict static analysis.
- **Pest Architectural Tests**: Ensuring all models extend `BaseModel`.

---
**Related Pages:**
- [[Actions Over Services]]
- [[Filament Integration Guide]]
- [[BaseModel]]


<a id="architecture-best-practices-4c2cf5d522"></a>

## Architecture Best Practices

Fonte `wiki/architecture/architecture-best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "architecture best practices"
issues: []
discussions: []
title: "Architecture Best Practices"
type: reference
tags: [wiki, no-frontmatter-fix]
created: 2026-08-24
updated: 2026-08-24
status: superseded
superseded_by: ../../architecture-best-practices.md
~~~

</details>

## Convenzioni di naming per le azioni (Actions)

Per tutte le azioni che operano su chiavi di aggregazione specifiche (es. stabi, valutatore_id, ecc.), si raccomanda l'uso esplicito del suffisso `By<Chiave>` nel nome della classe. Esempio:
- `UpdateRestiPondByValutatoreIdAction` (corretto)
- `UpdateRestiPondValutatoreIdAction` (da evitare)

Questa convenzione migliora la leggibilità e la chiarezza del codice, rendendo immediatamente evidente la logica di aggregazione utilizzata.

**Collegamento bidirezionale:**
- [Motivazione e applicazione nel modulo Performance](../../Performance/project_docs/azioni_organizzativa.md)

## Memo e regole operative permanenti (per tutti i moduli che seguono Xot)

### 🚨 REGOLA CRITICA FONDAMENTALE: Estensione Classi XotBase

**MAI ESTENDERE CLASSI FILAMENT DIRETTAMENTE - SEMPRE USARE XOTBASE***

❌ **VIETATO**:
```php
class Dashboard extends Filament\Pages\Dashboard
class MyResource extends Filament\Resources\Resource
class MyWidget extends Filament\Widgets\Widget
class MyPage extends Filament\Pages\Page
```

✅ **OBBLIGATORIO**:
```php
class Dashboard extends Modules\Xot\Filament\Pages\XotBaseDashboard
class MyResource extends Modules\Xot\Filament\Resources\XotBaseResource
class MyWidget extends Modules\Xot\Filament\Widgets\XotBaseWidget
class MyPage extends Modules\Xot\Filament\Pages\XotBasePage
class AdminPanelProvider extends Modules\Xot\Providers\Filament\XotBasePanelProvider
```

**MOTIVAZIONE**: Le classi XotBase replicano la struttura Filament originale ma forniscono funzionalità aggiuntive specifiche del progetto, garantiscono consistenza tra moduli e permettono modifiche centralizzate.

**QUESTA REGOLA HA PRIORITÀ ASSOLUTA SU QUALSIASI ALTRA CONSIDERAZIONE!**

### Altre Regole Operative

- **Un solo model per ogni concetto aggregato**: per ogni tipo di aggregazione (es. valutatore_id, stabi, ecc.), deve esistere un solo model, con nome e tabella coerenti e documentati. Usare sempre `BaseModel` come classe base.
- **Un solo file per ogni azione di aggregazione**: mantenere solo la versione con il suffisso `By<Chiave>` (es. `ByValutatoreId`, `ByStabi`) per chiarezza, coerenza e ricerca.
- **Tutte le azioni e i model devono essere documentati** e collegati alle regole generali del progetto (vedi root docs e docs di ogni modulo).
- **Le duplicazioni vanno eliminate**: ogni refactoring deve essere documentato con motivazione e percorso nella sezione dedicata.
- **Tipizzazione rigorosa**: tutto il codice deve essere conforme a phpstan livello 10.
- **Collegamenti rapidi**:
  - [Documentazione generale e convenzioni di progetto](../../../../project_docs/coding-standards.md)
  - [Esempio e memo nel modulo Performance](../../Performance/project_docs/azioni_organizzativa.md#memo-e-regole-operative-permanenti-per-evitare-perdita-di-tempo-e-memoria)

> **Nota**: Consulta sempre questa sezione prima di aggiungere nuovi model o azioni di aggregazione in qualsiasi modulo che si rifà alle regole Xot. In caso di dubbio, aggiorna prima la documentazione e confronta con le regole generali.


<a id="architecture-complete-eb1d47c167"></a>

## Architecture Complete

Fonte `wiki/architecture/architecture-complete.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "architecture complete"
issues: []
discussions: []
title: "Architecture Complete"
type: reference
tags: [wiki, no-frontmatter-fix]
created: 2026-08-24
updated: 2026-08-24
status: draft
~~~

</details>

# Xot Module - Complete Architecture Guide (2025)

> **Last Updated:** 2025-11-19
> **PHPStan Level:** 10
> **Status:** Core Foundation Module

## Table of Contents

1. [Module Overview](#module-overview)
2. [Core Components](#core-components)
3. [Architecture Patterns](#architecture-patterns)
4. [Code Quality Status](#code-quality-status)
5. [Integration Guide](#integration-guide)
6. [Best Practices](#best-practices)

---

## Module Overview

### Primary Purpose

The **Xot module** is the foundational core that provides base functionality, shared utilities, and Filament v4 integrations for all other modules in the application. It implements a centralized, modular architecture using Laravel's modular structure with the `nwidart/laravel-modules` package.

### Key Characteristics

- **Priority:** 2 (loaded early after framework bootstrap)
- **Status:** Active and required by virtually all other modules
- **Scale:** 476 PHP files across 330+ classes
- **Testing:** 34 test files using Pest framework
- **Dependencies:** Filament v4, Spatie packages, Laravel Modules

### Module Statistics

| Component Type | Count | Purpose |
|----------------|-------|---------|
| Actions | 150+ | Single-responsibility operations |
| DTOs (Data Objects) | 30+ | Type-safe data containers |
| Models | 20+ | Core data models |
| Traits | 13+ | Composition-based features |
| Contracts (Interfaces) | 18 | Interface definitions |
| Console Commands | 20+ | CLI utilities |
| Filament Resources | 10+ | Admin CRUD interfaces |
| Filament Widgets | 10+ | Dashboard components |
| Policies | 12+ | Authorization rules |
| Services | 8+ | Business logic services |
| Helper Functions | 200+ | Global utilities |

---

## Core Components

### 1. Model Hierarchy

#### Base Models

**XotBaseModel** (`Modules/Xot/app/Models/XotBaseModel.php`)
- Abstract base extending Eloquent
- Provides core traits: `HasXotFactory`, `RelationX`, `Updater`
- Standardized timestamps, snake_case attributes, pagination defaults
- Foundation for all application models

**BaseModel** (`Modules/Xot/app/Models/BaseModel.php`)
- Extends XotBaseModel
- Used by business domain models across all modules
- Provides consistent model behavior

**Pivot Models**
- `XotBaseMorphPivot` - Polymorphic pivot relationships
- `XotBasePivot` - Standard pivot relationships

#### Special Purpose Models

- **Extra**: Schemaless attributes storage (polymorphic morph relation)
- **Log**: System logging and audit trails
- **Cache/CacheLock**: System cache management
- **Module**: Module metadata and configuration
- **Session**: Session management
- **Feed**: Feed/activity stream management
- **Pulse Models**: Laravel Pulse metrics (Entry, Aggregate, Value)

### 2. Service Provider Architecture

#### XotBaseServiceProvider (Abstract)

**File:** `Modules/Xot/app/Providers/XotBaseServiceProvider.php`

Template for all module service providers:
- Registers translations, configs, views, migrations
- Loads Livewire and Blade components
- Handles Blade icons registration
- Enforces modular service provider pattern

**Usage Pattern:**
```php
class YourModuleServiceProvider extends XotBaseServiceProvider
{
    protected string $module_name = 'YourModule';
    protected string $module_dir = __DIR__;

    public function boot(): void
    {
        parent::boot();
        // Your custom boot logic
    }
}
```

#### XotServiceProvider (Concrete)

**File:** `Modules/Xot/app/Providers/XotServiceProvider.php`

Xot-specific implementation:
- SSL redirection management
- Timezone and locale configuration
- Filament global macros setup
- Event listener registration
- View composer injection

#### Other Providers

- **XotBaseRouteServiceProvider**: Route loading infrastructure
- **XotBaseThemeServiceProvider**: Theme management (abstract)
- **FilamentOptimizationServiceProvider**: Performance optimization
- **EventServiceProvider**: System-wide events
- **RouteServiceProvider**: Route registration

### 3. Filament v4 Integration

#### XotBaseResource (Abstract)

**File:** `Modules/Xot/app/Filament/Resources/XotBaseResource.php`

All Filament resources extend this base class:

**Features:**
- Auto-detects model class from resource class name
- Enforces form/infolist schema methods
- Auto-discovers RelationManagers
- Provides navigation badge with model counts
- Supports wizard schema generation
- Attachment schema integration with Media module

**Required Methods:**
```php
abstract public function getFormSchema(): array;
abstract public function getFormSchema(): array;
abstract public function getFormSchema(): array;
---
abstract public function getFormSchema(): array;
abstract public static function getTableColumns(): array;
// Optional: getInfolistSchema(), getRelations(), getPages()
```

#### Base Page Classes

- **XotBasePage**: Base for custom admin pages
- **XotBaseDashboard**: Reusable dashboard base
- **XotBaseEditRecord**: Enhanced edit page with translation-aware labels
- **XotBaseCreateRecord**: Create page counterpart
- **XotBaseCluster**: Cluster grouping for related pages

#### Filament Actions Library (60+ Classes)

**Categories:**
- **Header Actions**: Export XLS, Tree export, Fake seeder, Artisan commands
- **Table Actions**: PDF export, XLS export
- **Form Actions**: Field refresh
- **Custom Actions**: CopyFromLastYear, Filter generation

#### Filament Widgets (10+)

- `ModulesOverviewWidget` - Module status dashboard
- `ModelTrendChartWidget` - Model trend analytics
- `HealthOverviewWidget` - System health monitoring
- `StateOverviewWidget` - State machine status
- `StatesChartWidget` - State transition visualization
- Additional: `EnvWidget`, `Clock`, `FilterFormWidget`, `TestWidget`

### 4. Actions Library (150+ Actions)

**File Location:** `Modules/Xot/app/Actions/`

#### Architecture Pattern

Each action encapsulates a single, focused operation using the QueueableAction pattern from Spatie.

#### Categories

**1. Model Operations (60+ actions)**
- Store/Update/Destroy operations with relationship handling
- Relationship-specific: BelongsTo, BelongsToMany, HasMany, MorphMany, MorphToMany
- Model field/column/index management
- Model discovery and metadata extraction

**2. File Operations (20+ actions)**
- Path manipulation and fixes
- Asset path resolution
- View path discovery
- Component file analysis
- Directory operations (create, copy, zip)

**3. Cast Operations (8 actions)**
- Safe type casting: int, float, bool, string, array, object, attribute, eloquent
- Prevents casting errors with intelligent fallbacks

**4. Export Operations (10+ actions)**
- XLS export by collection, query, lazy collection, view
- PDF generation (HTML-based, model-based, view-based)
- PDF engine support: Spipu, Spatie
- Stream-based lazy export for large datasets

**5. Query & Database (5 actions)**
- Table index creation/deletion
- Field name extraction by table
- Query logging
- Schema manager access

**6. Array Operations (5 actions)**
- Recursive diff
- Array intersection
- Save as JSON/PHP

**7. Module Operations (5 actions)**
- Module discovery
- Config access
- Module name extraction from class names

**8. Filament-Specific (10+ actions)**
- Form/table column auto-generation
- Navigation item building
- Block option discovery
- Year filter creation
- Auto-labeling from translations

### 5. DTOs & Data Classes (30+)

**Technology:** Spatie LaravelData

**Key DTOs:**
- `XotData` - Central configuration singleton (main_module, themes, SSL, etc.)
- `MetatagData` - SEO metadata
- `PdfData` - PDF configuration
- `MailData` - Email settings
- `NotificationData` - Notification preferences
- `ColumnData` - Table column definitions
- `RelationData` - Relationship metadata
- `RouteData` - Route information
- `ComponentFileData` - Component file metadata
- `HasManyRelationData` - Relationship update metadata

### 6. Traits (13+ Core Traits)

#### Model Traits

**HasXotFactory**
- Factory pattern support
- Integration with model factories for testing/seeding

**RelationX**
- Enhanced relations with database prefix handling
- Supports cross-database queries
- Methods: `belongsToManyX()`, `morphToManyX()`, `guessPivot()`, `guessMorphPivot()`

**HasExtraTrait**
- Schemaless attribute storage access
- Provides `morphOne Extra` relationship
- Methods: `setExtra()`, `getExtra()`

**HasCommonScopes**
- Query scope helpers
- Common filtering patterns
- Date scopes (`createdAfter` / `createdBefore` / `updatedAfter`): `Carbon|string|\DateTimeInterface`: è il tipo reale di un filtro su `created_at`/`updated_at`, non `mixed`

**TypedHasRecursiveRelationships**
- Tree/hierarchical structure support
- Nested set model operations

**Updater**
- Audit trail: created_by, updated_by, deleted_by tracking
- Automatic population using authId() helper
- Relationships to Profile model: `creator()`, `updater()`, `deleter()`

#### Filament Traits

**TransTrait**
- Translation key resolution
- Automatic label translation

**NavigationLabelTrait**
- Navigation label translation
- Multi-language support

### 7. Contracts (18 Interfaces)

**File Location:** `Modules/Xot/app/Contracts/`

Defines contracts for modular extensibility:

- `ModelContract` - Base model interface
- `UserContract` - User model requirements
- `ProfileContract` - Profile model requirements
- `TeamContract` - Team/organization model
- `TenantContract` - Multi-tenancy support
- `StateContract` - State machine support
- `ExtraContract` - Schemaless attributes
- `WithStateStatusContract` - State+status combined
- `ModelWithStatusContract` - Status tracking
- `ModelWithAuthorContract` - Author relationship
- `ModelWithUserContract` - User association
- `PivotContract` - Pivot relationship
- `UpdaterContract` - Audit trail
- `ErrorFormatterContract` - Error formatting

### 8. Console Commands (20+)

**File Location:** `Modules/Xot/app/Console/Commands/`

**Code Generation:**
- `GenerateFilamentResources` - Auto-generate resource classes
- `GenerateModelByTableAction` - Generate models from DB tables
- `GenerateFormCommand` - Generate form schemas
- `GenerateTableColumnsCommand` - Generate table definitions

**Code Quality:**
- `AddStrictTypesDeclarationCommand` - PHP strict types enforcement
- `OptimizeFilamentMemoryCommand` - Memory optimization

**Database:**
- `DatabaseBackUpCommand` - Database backups
- `ExecuteSqlFileCommand` - Run SQL files
- `ViewDatabaseConfigCommand` - Database configuration viewer
- `SearchTextInDbCommand` - Full-text DB search
- `ImportMdbToMySQL` - Legacy database migration

**Development:**
- `LivewireComponentsListCommand` - Livewire component discovery
- `ListFilamentPanels` - Panel management
- `AnalyzeComponentsCommand` - Component analysis
- `ParsePrintPageStringCommand` - Print layout parsing

### 9. Helper Functions (200+)

**File:** `Modules/Xot/helpers/Helper.php`

**Categories:**

**String Operations:**
- `snake_case()`, `str_slug()`, `str_singular()`

**Authentication:**
- `authId()`, `authUser()`, `isAuthorized()`

**Model Utilities:**
- `modelType()`, `modelClass()`, `modelInstance()`

**Asset/Path Helpers:**
- `asset()`, `assetPath()`, `viewPath()`

**Locale/Translation:**
- `trans()`, `transChoice()`, `setLocale()`

**Array Utilities:**
- `arr_safe()`, `dot_array()`

**Debug:**
- `dddx()`, `ddx()`, `dumpx()`

### 10. Database & Migrations

- **XotBaseMigration**: Base class for standardized migrations
- Auto-discovery of migrations from all modules
- Supports multiple database connections
- Handles cross-database relations gracefully

### 11. Authorization & Policies

**File Location:** `Modules/Xot/app/Policies/`

Model policies for resources:
- `CachePolicy`, `CacheLockPolicy` - Cache management
- `LogPolicy`, `ExtraPolicy` - Content management
- `SessionPolicy` - Session management
- `ModulePolicy` - Module configuration
- `FeedPolicy` - Feed management
- `PulseEntryPolicy`, `PulseAggregatePolicy`, `PulseValuePolicy` - Metrics

---

## Architecture Patterns

### 1. Design Patterns Used

1. **Action/Operation Pattern** - Single-responsibility actions with execute() method
2. **Queueable Action Pattern** - Spatie's pattern for queued operations
3. **DTO Pattern** - Spatie LaravelData for strongly-typed data
4. **Singleton Pattern** - `XotData::make()` for centralized config
5. **Service Provider Pattern** - Base class enforces module bootstrap
6. **Trait-based Composition** - Multiple trait application for cross-cutting concerns
7. **Contract/Interface Pattern** - Defines modular contracts
8. **Factory Pattern** - Model factories for testing/seeding
9. **Decorator Pattern** - Exception handler decoration
10. **Template Method Pattern** - Base provider/resource class methods
11. **Repository Pattern** - Handler/command registries
12. **Pivot Model Pattern** - Custom pivot models for junction tables

### 2. Filament v4 Integration Strategy

**Core Approach:**
- Every Filament resource extends `XotBaseResource`
- Base classes enforce method override requirements:
  - `getFormSchema()` - required
  - `getTableColumns()` - required
  - `getInfolistSchema()` - optional
- Auto-model detection from class names
- Automatic RelationManager discovery
- Integrated navigation label translation
- Centralized form/table extension points

**Advantages:**
- Consistency across all resources
- Reduced boilerplate
- Enforces architectural decisions
- Enables global customizations
- Translation-aware by default

### 3. Modularity & Dependency Management

**How Xot Provides Foundation:**

1. **Trait Injection** - Modules add `HasExtraTrait`, `Updater`, etc. to their models
2. **Base Class Inheritance** - Models extend `BaseModel`/`XotBaseModel`
3. **Contract Implementation** - Models implement required interfaces
4. **DTO Access** - `XotData::make()` provides centralized config
5. **Action Library** - 150 reusable operations available to all modules
6. **Service Provider Base** - All modules use `XotBaseServiceProvider` pattern
7. **Helper Functions** - 200+ global utilities from Xot

**Dependency Flow:**
```
New Module → Xot (traits, base classes, actions, helpers)
                ↓
         Filament v4
         Laravel Modules
         Services (ModuleService, RouteService, etc.)
```

### 4. Relationship Handling (RelationX Trait)

**File:** `Modules/Xot/app/Traits/RelationX.php`

**Features:**
- `belongsToManyX()` - Smart pivot table handling
- `morphToManyX()` - Polymorphic relations with database prefix support
- `guessPivot()` / `guessMorphPivot()` - Automatic pivot model discovery
- Cross-database support (handles different databases gracefully)
- SQLite compatibility (avoids database.table syntax)
- Automatic pivot field `withPivot()` inclusion
- Timestamps support

### 5. Audit Trail Pattern (Updater Trait)

**File:** `Modules/Xot/app/Traits/Updater.php`

**Implementation:**
```php
// Relationships
creator() - BelongsTo relationship to Profile
updater() - BelongsTo relationship to Profile
deleter() - BelongsTo relationship to Profile

// Boot hooks: creating, updating, deleting
// Automatic created_by/updated_by/deleted_by population
// Uses authId() helper for current user
```

---

## Code Quality Status

### PHPStan Level 10 Configuration

**Configuration File:** `/phpstan.neon`
- Level: 10 (Maximum strictness)
- Paths: All modules in `Modules/`
- Excludes: vendor, build, docs, tests, blade files
- Extensions: Larastan, Carbon, Safe Rule

### Well-Structured Areas

1. **Service Provider Architecture**
   - Clean inheritance hierarchy
   - Modular registration pattern
   - Consistent bootstrapping

2. **Model Inheritance**
   - Clear hierarchy with trait composition
   - Standard cast definitions
   - Proper connection configuration

3. **Actions Library**
   - Single responsibility principle
   - Consistent `execute()` method signature
   - Type hints throughout
   - Input validation with Webmozart\Assert

4. **Filament Resources**
   - Excellent abstraction with `XotBaseResource`
   - Auto-discovery of pages and relations
   - Translation integration

5. **Testing Setup**
   - Pest testing framework
   - 34 test files for core functionality
   - DatabaseTransactions pattern (not RefreshDatabase)

### Areas for Improvement

1. **Documentation Debt**
   - Action classes lack individual documentation
   - Contract purposes not explained
   - DTO usage patterns undocumented

2. **File Organization**
   - Old/disabled files (`.fila2`, `.kalnoy`, `.tnt` extensions)
   - Commented-out code blocks
   - Test files duplicated in some cases

3. **Code Quality Issues**
   - Inconsistent PHPDoc usage
   - Mixed Italian/English comments
   - WIP markers in code
   - Debug functions (`dddx()`) in production code

4. **Testing Coverage**
   - Only 34 test files for 476-file module
   - Some critical paths untested
   - Need 80%+ coverage target

5. **Configuration**
   - Config files somewhat sparse
   - Environment variable documentation missing

### PHPMD Configuration

**Configuration File:** `/phpmd.xml`

**Rules Applied:**
- Clean Code Rules (excluding StaticAccess, ElseExpression)
- Code Size Rules (ExcessiveParameterList: 8+, ExcessiveClassComplexity: 60+)
- Controversial Rules (excluding Superglobals)
- Design Rules (CouplingBetweenObjects: 20+)
- Naming Rules (ShortVariable: 2+ chars)
- Unused Code Rules (all enabled)

---

## Integration Guide

### Standard Pattern for New Modules

```php
// 1. Service Provider
class MyModuleServiceProvider extends XotBaseServiceProvider
{
    protected string $module_name = 'MyModule';
    protected string $module_dir = __DIR__;
}

// 2. Model
class MyModel extends BaseModel
{
    use Updater;
    use HasExtraTrait;

    protected $fillable = ['field1', 'field2'];
    protected $casts = [
        'field1' => 'string',
        'field2' => 'integer',
    ];
}

// 3. Filament Resource
class MyResource extends XotBaseResource
{
    protected static ?string $model = MyModel::class;

    public function getFormSchema(): array
    public function getFormSchema(): array
    public function getFormSchema(): array
---
    public function getFormSchema(): array
    {
        return [
            TextInput::make('field1')->required(),
            TextInput::make('field2')->numeric(),
        ];
    }

    public static function getTableColumns(): array
    {
        return [
            TextColumn::make('field1'),
            TextColumn::make('field2'),
        ];
    }
}

// 4. Action (Optional)
class MyAction
{
    use QueueableAction;

    public function execute(MyModel $model, array $data): MyModel
    {
        // Business logic here
        return $model;
    }
}
```

### Integration Checklist

- ✅ Extend `XotBaseServiceProvider`
- ✅ Create models extending `BaseModel`
- ✅ Implement required Contracts
- ✅ Add traits as needed (`Updater`, `HasExtraTrait`, etc.)
- ✅ Create Filament resources extending `XotBaseResource`
- ✅ Use Actions for business logic
- ✅ Register routes in `RouteServiceProvider`
- ✅ Add translations in `lang/[locale]/`
- ✅ Write tests using Pest with `DatabaseTransactions`

---

## Best Practices

### 1. Model Development

```php
// Good: Extend BaseModel, use traits
class Article extends BaseModel
{
    use Updater;
    use HasExtraTrait;

    protected $fillable = ['title', 'content'];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    // Use RelationX for cross-database relations
    public function categories()
    {
        return $this->belongsToManyX(Category::class);
    }
}
```

### 2. Filament Resource Development

```php
// Good: Clear schema methods, use base class
class ArticleResource extends XotBaseResource
{
    protected static ?string $model = Article::class;

    public function getFormSchema(): array
    public function getFormSchema(): array
    public function getFormSchema(): array
---
    public function getFormSchema(): array
    {
        return [
            TextInput::make('title')
                ->required()
                ->maxLength(255),
            RichEditor::make('content')
                ->required(),
            DateTimePicker::make('published_at'),
        ];
    }

    public static function getTableColumns(): array
    {
        return [
            TextColumn::make('title')->searchable(),
            TextColumn::make('published_at')->dateTime(),
            TextColumn::make('creator.name')->label('Author'),
        ];
    }
}
```

### 3. Action Development

```php
// Good: Single responsibility, type hints, validation
use Spatie\QueueableAction\QueueableAction;
use Webmozart\Assert\Assert;

class PublishArticleAction
{
    use QueueableAction;

    public function execute(Article $article): Article
    {
        Assert::null($article->published_at, 'Article already published');

        $article->published_at = now();
        $article->save();

        return $article;
    }
}
```

### 4. Testing

```php
// Good: Use DatabaseTransactions, Pest framework
use Illuminate\Foundation\Testing\DatabaseTransactions;

it('can publish an article', function () {
    $article = Article::factory()->create(['published_at' => null]);

    $action = new PublishArticleAction();
    $result = $action->execute($article);

    expect($result->published_at)->not->toBeNull();
});
```

### 5. Using XotData Singleton

```php
// Good: Central configuration access
$xotData = XotData::make();
$mainModule = $xotData->main_module;
$themes = $xotData->themes;
```

### 6. Schemaless Attributes

```php
// Good: Using Extra for flexible attributes
$model->setExtra('custom_field', 'value');
$value = $model->getExtra('custom_field');
```

---

## Performance Considerations

### Optimizations Present

- `FilamentOptimizationServiceProvider` for memory management
- Lazy collection exports for large datasets
- Query logging to identify slow queries
- Optional query index creation
- Lazy-loading relationships

### Potential Issues

- 150+ actions in single module (disk space)
- Global function autoloading (200+ functions)
- Single XotData singleton (memory if overused)
- Trait-heavy composition (method resolution complexity)

---

## Dependencies

### Core Dependencies

- **Filament v4**: Admin interface framework
- **nwidart/laravel-modules**: Modular architecture
- **Spatie packages**:
  - LaravelData (DTOs)
  - QueueableAction (action pattern)
  - LaravelPermission (authorization)
  - Tags, Status, States (model features)
- **Doctrine DBAL**: Schema introspection
- **Livewire v3**: Dynamic components
- **Maatwebsite Excel**: Export functionality

### External Packages

- Guzzle (HTTP client)
- Predis (Redis)
- Html2PDF (PDF generation)
- DomCrawler (HTML parsing)
- Laravel Pulse (monitoring)

---

## Recommendations

### Immediate Actions

1. **Documentation Priority**
   - Document all 150+ actions with usage examples
   - Create API documentation for contracts
   - Add DTO usage patterns guide

2. **Code Cleanup**
   - Remove old file extensions (`.fila2`, `.tnt`, `.old1`)
   - Clean up commented code blocks
   - Standardize comments to English

3. **Testing**
   - Increase test coverage to 80%+
   - Add integration tests for critical paths
   - Document testing patterns

4. **Refactoring**
   - Split `XotData` into focused classes
   - Break up `Helper.php` (1000+ lines) into specialized helpers
   - Remove debug functions from production code

### Long-term Improvements

1. **Examples**
   - Add example modules showing proper extension patterns
   - Create video tutorials for common patterns

2. **CHANGELOG**
   - Keep detailed changelog of breaking changes
   - Version compatibility matrix

3. **Performance**
   - Profile action library load time
   - Optimize helper function autoloading
   - Consider lazy loading for rarely-used components

---

## File Paths Reference

### Key Files

- Model Base: `Modules/Xot/app/Models/XotBaseModel.php`
- Filament Resource Base: `Modules/Xot/app/Filament/Resources/XotBaseResource.php`
- Provider Base: `Modules/Xot/app/Providers/XotBaseServiceProvider.php`
- Central Config: `Modules/Xot/app/Datas/XotData.php`
- Global Helpers: `Modules/Xot/helpers/Helper.php`
- Actions: `Modules/Xot/app/Actions/` (150+ classes)
- Test Base: `Modules/Xot/tests/TestCase.php`

### Configuration Files

- PHPStan: `/phpstan.neon`
- PHPMD: `/phpmd.xml`
- Module Config: `Modules/Xot/module.json`
- Composer: `Modules/Xot/composer.json`

---

## Conclusion

The Xot module is a comprehensive foundation providing:
- 🏗️ **Architecture**: Solid base classes and patterns
- 🔧 **Utilities**: 150+ actions, 200+ helpers
- 🎨 **UI**: Complete Filament v4 integration
- 📊 **Data**: Type-safe DTOs and relationships
- 🧪 **Testing**: Pest framework setup
- 📝 **Standards**: PHPStan level 10 compliance

**For Other Modules:** Follow the integration patterns documented here to maintain consistency and leverage all Xot capabilities.

**For Contributors:** Review the recommendations section and help improve documentation, testing, and code organization.

---

**Document Version:** 1.0
**Generated:** 2025-11-19
**Author:** Claude Code Analysis


<a id="architecture-violations-and-fixes-0a5c34ddad"></a>

## Architecture Violations And Fixes

Fonte `wiki/architecture/architecture-violations-and-fixes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "architecture violations and fixes"
issues: []
discussions: []
title: "Architecture Violations And Fixes"
type: reference
tags: [wiki, no-frontmatter-fix]
created: 2026-08-24
updated: 2026-08-24
status: draft
~~~

</details>

# Violazioni Architetturali e Correzioni - Pattern XotData

## 🚨 **Violazioni Architetturali Critiche**

### **Problema Identificato: Import Diretti tra Moduli**

Durante lo sviluppo è stata identificata una **violazione architetturale critica** nel `LoginTest.php` del modulo Cms:

```php
// ❌ VIOLAZIONE CRITICA
use Modules\<nome progetto>\Models\User;

/** @var User $user */
$user = User::factory()->create([...]);
```

### **Perché è un Errore Grave**

1. **Accoppiamento Stretto**: Cms conosce <nome progetto> → viola principio di disaccoppiamento
2. **Configurabilità Persa**: La classe User è **dinamica** e configurabile
3. **Multi-tenancy Rotta**: XotData supporta tenant con User diverse
4. **Pattern Ignorato**: XotData è il **core** dell'architettura Laraxot

## ✅ **Pattern Corretto: XotData Architecture**

### **Principio Fondamentale**
> **"Non fare mai riferimento diretto alla classe specifica di implementazione dell'utente"**

### **Implementazione Corretta**
```php
// ✅ ARCHITETTURA CORRETTA
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;

// Risoluzione dinamica
$userClass = XotData::make()->getUserClass();

// Creazione tramite factory dinamica
/** @var UserContract */
$user = $userClass::factory()->create($attributes);
```

## 🏗️ **Architettura XotData Spiegata**

### **1. Configurabilità del Sistema**
```php
// config/auth.php
'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => \Modules\<nome progetto>\Models\User::class, // CONFIGURABILE!
    ],
],
```

### **2. Risoluzione Dinamica XotData**
```php
public function getUserClass(): string
{
    $class = config('auth.providers.users.model');

    // Validazioni automatiche
    Assert::stringNotEmpty($class, 'check config auth');
    Assert::classExists($class, '['.$class.'] check config auth');
    Assert::implementsInterface($class, UserContract::class, '...');
    Assert::isAOf($class, Model::class, '...');

    return $class;
}
```

### **3. Multi-Tenancy e Tipi Utente**
```php
// Supporta diversi tipi di utente per progetto
$patientClass = XotData::make()->getUserClassByType('patient');
$doctorClass = XotData::make()->getUserClassByType('doctor');
$adminClass = XotData::make()->getUserClassByType('admin');
```

### **4. Contracts per Type Safety**
```php
// UserContract garantisce interfaccia comune
interface UserContract
{
    public function getKey();
    public function getAuthIdentifierName();
    public function getAuthIdentifier();
    // ... altri metodi essenziali
}
```

## 📋 **Regole di Implementazione**

### **Regola 1: Risoluzione Dinamica**
```php
// ✅ SEMPRE così
$userClass = XotData::make()->getUserClass();

// ❌ MAI così
use Modules\SpecificModule\Models\User;
```

### **Regola 2: Type Hints con Contracts**
```php
// ✅ SEMPRE UserContract
public function processUser(UserContract $user): void

// ❌ MAI implementazione specifica
public function processUser(\Modules\<nome progetto>\Models\User $user): void
```

### **Regola 3: Factory tramite XotData**
```php
// ✅ Factory dinamica
$userClass = XotData::make()->getUserClass();
$user = $userClass::factory()->create($attributes);

// ❌ Factory hardcoded
$user = User::factory()->create($attributes);
```

### **Regola 4: Safe Casting per Eloquent**
```php
// ✅ Cast sicuro per metodi Model
if ($user instanceof \Illuminate\Database\Eloquent\Model) {
    $user->refresh();
    $user->save();
}

// ❌ Chiamata diretta su Contract
$user->refresh(); // Error: UserContract non ha refresh()
```

## 🔧 **Helper Functions Raccomandati**

### **Test Helper Pattern**
```php
// Helper per ottenere classe User dinamicamente
function getUserClass(): string
{
    return XotData::make()->getUserClass();
}

// Helper per creare utenti nei test
function createTestUser(array $attributes = []): UserContract
{
    $userClass = getUserClass();

    $defaultAttributes = [
        'email' => fake()->unique()->safeEmail(),
        'password' => Hash::make('password123'),
        'first_name' => fake()->firstName(),
        'last_name' => fake()->lastName(),
    ];

    $attributes = array_merge($defaultAttributes, $attributes);

    /** @var UserContract */
    $user = $userClass::factory()->create($attributes);

    return $user;
}
```

### **Action Pattern**
```php
class CreateUserAction
{
    public function execute(UserData $data): UserContract
    {
        $userClass = XotData::make()->getUserClass();

        /** @var UserContract */
        $user = $userClass::create([
            'name' => $data->name,
            'email' => $data->email,
        ]);

        return $user;
    }
}
```

## 🎯 **Esempi di Utilizzo Corretto**

### **1. Migrazioni con XotData**
```php
// XotBaseMigration usa XotData automaticamente
public function timestamps(Blueprint $table, bool $hasSoftDeletes = false): void
{
    $xot = XotData::make();
    $userClass = $xot->getUserClass();

    $table->timestamps();
    $table->foreignIdFor($userClass, 'user_id')->nullable();
    $table->foreignIdFor($userClass, 'updated_by')->nullable();
    $table->foreignIdFor($userClass, 'created_by')->nullable();
}
```

### **2. Relazioni con XotData**
```php
trait IsTenant
{
    public function users(): BelongsToMany
    {
        $xot = XotData::make();
        $userClass = $xot->getUserClass();

        return $this->belongsToManyX($userClass, null, 'tenant_id', 'user_id');
    }
}
```

### **3. Commands con XotData**
```php
class ChangeTypeCommand extends Command
{
    public function handle(): void
    {
        $email = text('User email?');

        /** @var UserContract */
        $user = XotData::make()->getUserByEmail($email);

        if (!$user) {
            $this->error("User with email '{$email}' not found.");
            return;
        }

        // Continua elaborazione...
    }
}
```

## ⚠️ **Errori da Evitare Assolutamente**

### **1. Import Diretti**
```php
// ❌ VIETATO
use Modules\<nome progetto>\Models\User;
use Modules\<nome progetto>\Models\Patient;
use Modules\<nome progetto>\Models\Doctor;

// ✅ CONSENTITO
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
```

### **2. Hardcoding Classi**
```php
// ❌ VIETATO
$user = \Modules\<nome progetto>\Models\User::find($id);

// ✅ CONSENTITO
$userClass = XotData::make()->getUserClass();
$user = $userClass::find($id);
```

### **3. Type Hints Specifici**
```php
// ❌ VIETATO
function updateUser(\Modules\<nome progetto>\Models\User $user): void

// ✅ CONSENTITO
function updateUser(UserContract $user): void
```

### **4. Factory Hardcoded**
```php
// ❌ VIETATO
User::factory()->create();

// ✅ CONSENTITO
$userClass = XotData::make()->getUserClass();
$userClass::factory()->create();
```

## 📊 **Benefits dell'Architettura XotData**

### **1. Flessibilità**
- Configurazione User dinamica per progetto
- Supporto multi-tenancy nativo
- Cambio implementazione senza impatto

### **2. Manutenibilità**
- Disaccoppiamento tra moduli
- Refactoring sicuro
- Test isolati per modulo

### **3. Scalabilità**
- Aggiunta nuovi tipi utente semplice
- Configurazioni specifiche per tenant
- Architettura modulare estendibile

### **4. Type Safety**
- Contratti garantiscono interfaccia
- Validazioni automatiche XotData
- PHPStan compliance migliorato

## 🔄 **Migration Plan per Codice Esistente**

### **Fase 1: Identificazione Violazioni**
```bash

# Cerca import diretti tra moduli
grep -r "use Modules\.*Models\User" --include="*.php" ./

# Cerca type hints specifici
grep -r "function.*\\\Modules\\\.*\\\Models\\\User" --include="*.php" ./
```

### **Fase 2: Sostituzione Pattern**
1. Sostituire import diretti con XotData
2. Cambiare type hints con UserContract
3. Aggiornare factory calls
4. Implementare helper functions

### **Fase 3: Testing e Validazione**
1. Test che XotData risolve correttamente
2. Verify dei contratti implementati
3. PHPStan level 9+ compliance
4. Test di regressione

## 📚 **Link e Riferimenti**

### **Documentazione Core**
- [XotData API Reference](xotdata-api.md)
- [UserContract Specification](contracts/user-contract.md)
- [Best Practices](best-practices.md)
- [Module Architecture](module-architecture.md)

### **Esempi Implementazione**
- [CreateUserAction](../app/Actions/Socialite/CreateUserAction.php)
- [XotBaseMigration](../../../app/Database/Migrations/XotBaseMigration.php)
- [IsTenant Trait](../../../../User/app/Models/Traits/IsTenant.php)

### **Documentazione Moduli**
- [Cms Architecture](../../Cms/project_docs/architecture-xotdata-pattern.md)
- [User Module Traits](../../User/project_docs/traits_complete_guide.md)
- [Testing Strategy](../../<nome progetto>/project_docs/testing/real-data-testing-strategy.md)

---

**Ultimo Aggiornamento**: Gennaio 2025
**Stato**: ✅ Pattern Documentato e Implementato
---

**Ultimo Aggiornamento**: Gennaio 2025
**Stato**: ✅ Pattern Documentato e Implementato
**Responsabile**: Team Architettura Laraxot


<a id="development-rules-3b72052baf"></a>

## Development Rules

Fonte `wiki/architecture/development-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "development rules"
issues: []
discussions: []
title: "Development Rules"
type: reference
tags: [wiki, no-frontmatter-fix]
created: 2026-08-24
updated: 2026-08-24
status: superseded
superseded_by: ../../consolidated/archive/development-rules.md
~~~

</details>

# Regole Generali di Sviluppo del Progetto

## Collegamenti
- [Documentazione generale progetto](/project_docs/README.md)
- [Regole Filament](filament-best-practices.md)
- [Convenzioni Namespace](namespace-conventions.md)
- [Standard di Codice](code-standards.md)
- [Documentazione](documentation-guidelines.md)

## Processo di Correzione Errori

### Metodologia Obbligatoria
Ogni correzione di errore deve seguire questo processo:

1. **COMPRENDI**: Analizza approfonditamente la causa dell'errore
2. **DOCUMENTA**: Aggiorna la documentazione nella cartella docs più vicina all'errore (esclusa docs root)
3. **COLLEGA**: Crea collegamenti bidirezionali ai file della cartella docs principale
4. **STUDIA**: Studia approfonditamente le cartelle docs coinvolte prima di implementare
5. **CORREGGI**: Implementa la correzione secondo un ordine di priorità
6. **ESTENDI**: Correggi tutti i file che contengono lo stesso problema

### Ordine di Priorità per Correzioni
1. Errori di sicurezza
2. Errori di funzionalità core
3. Errori di namespace e struttura
4. Errori di documentazione
5. Miglioramenti di qualità

### Filosofia della Correzione
- Considerare sempre le implicazioni di politica, filosofia, religione e zen
- Progettare pensando ai controlli di qualità elevati futuri
- Seguire principi DRY (Don't Repeat Yourself) e KISS (Keep It Simple, Stupid)

## Namespace e Struttura

### Namespace Corretto
Il namespace corretto per i moduli è:
- ✅ `Modules\<nome>\Filament`
- ❌ `Modules\<nome>\App\Filament`
- ✅ `Modules\<nome>\`
- ❌ `Modules\<nome>\App\`

### Struttura Directory
```
Modules/<nome>/
├── app/                    # Codice principale
│   ├── Filament/          # Classi Filament
│   ├── Models/            # Modelli Eloquent
│   ├── Actions/           # Business logic
│   └── ...
├── docs/                  # Documentazione specifica modulo
├── lang/                  # File traduzione
│   ├── it/
│   └── en/
└── ...
```

## Filament e Estensioni

### Regola Fondamentale
**NON estendere mai classi Filament direttamente**. Utilizzare sempre classi astratte con prefisso `XotBase`.

### 🚨 REGOLA CRITICA: CreateRecord con Modello Translatable
**IMPORTANTE**: Se il MODELLO utilizza il trait `HasTranslations`, NON estendere `XotBaseCreateRecord`, ma estendere `LangBaseCreateRecord`.

- ❌ Modello con `use HasTranslations` + `extends XotBaseCreateRecord`
- ✅ Modello con `use HasTranslations` + `extends LangBaseCreateRecord`
- **SEMPRE verificare**: Se il MODELLO ha `use Spatie\Translatable\HasTranslations`, usare `LangBase*` invece di `XotBase*`
- **Controllo**: Verificare il MODELLO associato alla risorsa, non il CreateRecord stesso
- **Applicazione**: Tutti i record (Create, Edit, View, etc.) devono usare `LangBase*`

### Classi Base Obbligatorie
- `XotBaseResource` invece di `Filament\Resources\Resource`
- `XotBasePage` invece di `Filament\Resources\Pages\Page`
- `XotBaseListRecords` invece di `Filament\Resources\Pages\ListRecords`
- `XotBaseCreateRecord` invece di `Filament\Resources\Pages\CreateRecord` (se NON usa Translatable)
- `LangBaseCreateRecord` invece di `Filament\Resources\Pages\CreateRecord` (se usa Translatable)
- `XotBaseEditRecord` invece di `Filament\Resources\Pages\EditRecord` (se NON usa Translatable)
- `LangBaseEditRecord` invece di `Filament\Resources\Pages\EditRecord` (se usa Translatable)

### Esempi Corretti
```php
// ❌ ERRATO
class PatientResource extends \Filament\Resources\Resource

// ✅ CORRETTO
class PatientResource extends \Modules\Xot\Filament\Resources\XotBaseResource

// MODELLO con HasTranslations
class Patient extends Model
{
    use Spatie\Translatable\HasTranslations; // ← QUESTO è il trigger!
}

// ❌ ERRATO - Modello ha HasTranslations ma uso XotBase
class CreatePatient extends \Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord
{
    // Errore! Il modello Patient ha HasTranslations
}

// ✅ CORRETTO - Modello ha HasTranslations quindi uso LangBase
class CreatePatient extends \Modules\Xot\Filament\Resources\Pages\LangBaseCreateRecord
{
    // Corretto! Il modello Patient ha HasTranslations
}

// ✅ CORRETTO - Modello SENZA HasTranslations
class CreateUser extends \Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord
{
    // Corretto! Il modello User NON ha HasTranslations
}
```

### Struttura Namespace Filament
Rispettare la struttura del namespace di Filament:
```php
// Se una classe estendeva:
\Filament\Resources\Pages\Page

// Ora estende:
\Modules\Xot\Filament\Resources\Pages\XotBasePage
```

## Traduzioni e Localizzazione

### Regole per Traduzioni
- ❌ **NON usare** `->label()`
- ✅ **Usare** file di traduzione del modulo: `Modules/<nome>/lang/<lingua>`
- ✅ Tramite `LangServiceProvider` utilizziamo direttamente i file di traduzione

### Struttura File Traduzione
```
Modules/<nome>/lang/
├── it/
│   ├── messages.php
│   ├── validation.php
│   ├── filament.php
│   └── navigation.php
└── en/
    ├── messages.php
    ├── validation.php
    ├── filament.php
    └── navigation.php
```

### Esempio Utilizzo
```php
// ❌ ERRATO
TextInput::make('name')->label('Nome')

// ✅ CORRETTO
TextInput::make('name')
// La traduzione viene gestita automaticamente dal LangServiceProvider
```

## Regole per XotBaseResource

### Metodi NON Implementare
Chi estende `XotBaseResource` NON deve implementare:
- `getTableColumn`
- `getTableFilters`
- `getBulkActions`
- `table`
- `getPages` (se restituisce solo index,create,edit o index,create,edit,view)

### Metodi con Array Associativo
I seguenti metodi devono restituire array associativo con chiavi stringhe:
- `getFormSchema`
- `getTableActions`
- `getTableColumns`
- `getTableFilters`
- `getTableBulkActions`

```php
// ✅ CORRETTO
public function getFormSchema(): array
{
    return [
        'personal_info' => Group::make([
            'name' => TextInput::make('name'),
            'email' => TextInput::make('email'),
        ]),
        'settings' => Group::make([
            'active' => Toggle::make('active'),
        ]),
    ];
}

public function getTableColumns(): array
{
    return [
        'id' => TextColumn::make('id'),
        'name' => TextColumn::make('name'),
        'email' => TextColumn::make('email'),
        'created_at' => TextColumn::make('created_at'),
    ];
}
```

### Ragionamento Array Associativo
Le chiavi stringhe permettono:
1. **Organizzazione logica**: Raggruppare elementi correlati
2. **Override selettivo**: Modificare solo specifici elementi
3. **Estensibilità**: Aggiungere elementi in posizioni specifiche
4. **Debugging**: Identificare facilmente gli elementi
5. **Manutenibilità**: Codice più leggibile e modificabile

## Form e Select

### Enum per Options
Se una select ha options che sono un array, convertire agli enum:

```php
// ❌ ERRATO
Select::make('status')->options([
    'active' => 'Attivo',
    'inactive' => 'Inattivo',
])

// ✅ CORRETTO
Select::make('status')->enum(StatusEnum::class)
```

## Codice Deprecato

### Proprietà Deprecate
- ❌ `protected $casts` (deprecato in Laravel 11+)
- ❌ `protected $dates` (deprecato)

### Alternative Moderne
```php
// ❌ DEPRECATO
protected $casts = [
    'created_at' => 'datetime',
    'settings' => 'array',
];

// ✅ MODERNO
protected function casts(): array
{
    return [
        'created_at' => 'datetime',
        'settings' => 'array',
    ];
}
```

## Documentazione

### Regola Fondamentale
- **docs/ (root)**: Solo informazioni generali del progetto + collegamenti ai moduli
- **Modules/{Module}/project_docs/**: Documentazione specifica di ogni modulo
- **Collegamenti bidirezionali**: Root ↔ Moduli per navigazione fluida

### Naming Convention Docs
- File e sottocartelle: **NO caratteri maiuscoli**
- Eccezione: `README.md`
- Formato: `kebab-case.md`

### Struttura Obbligatoria
```
docs/                           # Generale + collegamenti
├── README.md                   # Panoramica progetto
├── routing-localization.md     # Link al sistema routing (CMS)
├── modules.md                  # Link ai moduli
└── development/                # Guide sviluppo generali

Modules/{Module}/project_docs/          # Specifica modulo
├── index.md                    # Indice del modulo
├── feature-name.md            # Documentazione feature specifica
├── api/                       # Documentazione API
└── examples/                  # Esempi di utilizzo
```

## Moduli e Responsabilità

### Scopo Specifico per Modulo
- **Xot**: Core del sistema, regole generali, classi XotBase
- **Cms**: Frontend, temi, contenuti, Laravel Folio
- **Patient**: Gestione pazienti e dati ISEE
- **Dental**: Gestione visite dentistiche e trattamenti
- **User**: Gestione utenti, autenticazione, autorizzazione
- **Tenant**: Supporto multi-tenant

### Regole per Moduli
- **Regole generali**: Vanno documentate nel modulo **Xot**
- **Collegamenti bidirezionali**: Dagli altri moduli verso Xot
- **Elementi frontend**: Vanno nel modulo **Cms**
- **Ogni modulo**: Ha uno scopo specifico e ben definito

## Qualità del Codice

### Principi Fondamentali
- **DRY**: Don't Repeat Yourself
- **KISS**: Keep It Simple, Stupid
- **SOLID**: Principi di design object-oriented
- **Clean Code**: Codice leggibile e manutenibile

### Standard di Qualità
- Type hints obbligatori per tutti i parametri
- Return types obbligatori per tutti i metodi
- PHPDoc completo per metodi pubblici
- Test coverage elevato (>80%)
- Analisi statica con PHPStan (livello 9)

### Controlli di Qualità
Progettare sempre pensando che il codice dovrà superare:
- PHPStan livello 9
- PHP CS Fixer
- PHPUnit tests
- Code review rigoroso
- Performance testing

## Filosofia e Principi

### Approccio Olistico
- **Politica**: Considerare l'impatto delle decisioni tecniche
- **Filosofia**: Applicare principi di design eleganti
- **Religione**: Rispettare le convenzioni e le tradizioni del codice
- **Zen**: Mantenere equilibrio tra funzionalità e semplicità

### Zen del Codice
- **Semplicità è eleganza**: Preferire soluzioni semplici
- **Consistenza è armonia**: Mantenere pattern uniformi
- **Documentazione è compassione**: Aiutare i futuri sviluppatori
- **Test sono saggezza**: Prevenire problemi futuri
- **Refactoring è crescita**: Migliorare continuamente

## Memoria e Apprendimento

### Aggiornamento Continuo
- Aggiornare comprensione delle cartelle docs
- Studiare regole e memorie esistenti
- Imparare dagli errori precedenti
- Documentare nuove scoperte

### File da Aggiornare Sempre
- `.cursor/rules/`
- `.windsurf/rules/`
- `Modules/Xot/project_docs/`
- Memoria personale
- Collegamenti bidirezionali

### Processo di Apprendimento
1. **Leggere** attentamente tutto il codice del progetto
2. **Studiare** tutte le cartelle docs comprese le sottocartelle
3. **Ragionare** sulla filosofia, logica, politica, religione, zen
4. **Aggiornare** le cartelle docs coinvolte
5. **Implementare** la correzione sempre ragionando

## Esempi Pratici

### Correzione Errore Namespace
```php
// ❌ PROBLEMA TROVATO
namespace Modules\Patient\App\Filament\Resources;

// ✅ CORREZIONE
namespace Modules\Patient\Filament\Resources;
```

### Correzione Estensione Filament
```php
// ❌ PROBLEMA TROVATO
class PatientResource extends \Filament\Resources\Resource

// ✅ CORREZIONE
class PatientResource extends \Modules\Xot\Filament\Resources\XotBaseResource
```

### Correzione Translatable
```php
// MODELLO con HasTranslations
class Patient extends Model
{
    use Spatie\Translatable\HasTranslations; // ← QUESTO è il trigger!
}

// ❌ PROBLEMA TROVATO - Modello ha HasTranslations ma uso XotBase
class CreatePatient extends \Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord
{
    // Errore! Il modello Patient ha HasTranslations
}

// ✅ CORREZIONE - Modello ha HasTranslations quindi uso LangBase
class CreatePatient extends \Modules\Xot\Filament\Resources\Pages\LangBaseCreateRecord
{
    // Corretto! Il modello Patient ha HasTranslations
}
```

### Correzione Traduzione
```php
// ❌ PROBLEMA TROVATO
TextInput::make('name')->label('Nome del Paziente')

// ✅ CORREZIONE
TextInput::make('name')
// Traduzione in Modules/Patient/lang/it/filament.php:
// 'name' => 'Nome del Paziente'
```

## Checklist per Correzioni

### Prima di Correggere
- [ ] Ho compreso la causa dell'errore?
- [ ] Ho studiato la documentazione correlata?
- [ ] Ho identificato tutti i file con lo stesso problema?
- [ ] Ho pianificato l'ordine di priorità?
- [ ] **Il MODELLO ha `use HasTranslations`? Devo usare `LangBase*`!**

### Durante la Correzione
- [ ] Sto seguendo le convenzioni del progetto?
- [ ] Sto aggiornando la documentazione?
- [ ] Sto creando collegamenti bidirezionali?
- [ ] Sto considerando le implicazioni filosofiche?
- [ ] **Sto verificando se il MODELLO ha HasTranslations?**

### Dopo la Correzione
- [ ] Ho testato la correzione?
- [ ] Ho aggiornato tutti i file correlati?
- [ ] Ho documentato la soluzione?
- [ ] Ho aggiornato le regole per evitare errori futuri?

---

**Nota**: Queste regole sono fondamentali per mantenere la qualità e la consistenza del progetto. Devono essere sempre seguite e aggiornate quando necessario.


<a id="laraxot-architecture-rules-b692cb1de2"></a>

## Laraxot Architecture Rules

Fonte `wiki/architecture/laraxot-architecture-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "laraxot architecture rules"
issues: []
discussions: []
title: "Laraxot Architecture Rules"
type: reference
tags: [wiki, no-frontmatter-fix]
created: 2026-08-24
updated: 2026-08-24
status: draft
~~~

</details>

# Laraxot Architecture Rules - Xot Module

## 🎯 Regole Fondamentali Laraxot

### 1. **MAI estendere direttamente classi Filament**
```php
// ❌ SBAGLIATO - Mai estendere direttamente
class MyPage extends ViewRecord
class MyPage extends CreateRecord
class MyPage extends EditRecord
class MyPage extends ListRecords
class MyPage extends Page

// ✅ CORRETTO - Sempre estendere XotBase
class MyPage extends XotBaseViewRecord
class MyPage extends XotBaseCreateRecord
class MyPage extends XotBaseEditRecord
class MyPage extends XotBaseListRecords
class MyPage extends XotBasePage
```

### 2. **Namespace Corretti per Estensioni**
```php
// ✅ CORRETTO
use Modules\Xot\Filament\Resources\Pages\XotBaseViewRecord;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
use Modules\Xot\Filament\Resources\Pages\XotBasePage;
use Modules\Xot\Filament\Widgets\XotBaseWidget;
use Modules\Xot\Filament\Resources\XotBaseResource;

// ❌ SBAGLIATO
use Filament\Resources\Pages\ViewRecord;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\EditRecord;
use Filament\Resources\Pages\ListRecords;
use Filament\Pages\Page;
use Filament\Widgets\Widget;
use Filament\Resources\Resource;
```

### 3. **Regole per XotBaseResource**
```php
// ✅ CORRETTO - XotBaseResource NON ha getTableColumns
class MyResource extends XotBaseResource
{
    protected static ?string $model = MyModel::class;

    public function getFormSchema(): array
    public function getFormSchema(): array
    public function getFormSchema(): array
---
    public function getFormSchema(): array
    {
        return [
            // Form components
        ];
    }

    // ❌ NON includere getTableColumns in XotBaseResource
    // public static function getTableColumns(): array
}

// ✅ CORRETTO - Per tabelle usare TableWidget separato
class MyTableWidget extends XotBaseWidget
{
    public function getTableColumns(): array
    {
        return [
            // Table columns
        ];
    }
}
```

### 4. **Regole per XotBasePage**
```php
// ✅ CORRETTO - XotBasePage NON ha proprietà di navigazione
class MyPage extends XotBasePage
{
    // ❌ NON includere queste proprietà
    // protected static ?string $navigationIcon;
    // protected static ?string $title;
    // protected static ?string $navigationLabel;

    public function getFormSchema(): array
    {
        return [
            // Form components
        ];
    }
}
```

### 5. **Sistema di Traduzioni**
```php
// ❌ SBAGLIATO - Non usare label/placeholder/tooltip espliciti
TextInput::make('name')
    ->label('Nome')
    ->placeholder('Inserisci nome')
    ->tooltip('Nome del record')

// ✅ CORRETTO - Usare file di traduzione
TextInput::make('name')
    // LangServiceProvider gestisce automaticamente le traduzioni
```

### 6. **Deprecated Components**
```php
// ❌ SBAGLIATO - BadgeColumn deprecated
BadgeColumn::make('status')

// ✅ CORRETTO - Usare TextColumn con badge()
TextColumn::make('status')
    ->badge()
    ->color(fn (string $state): string => match ($state) {
        'active' => 'success',
        'inactive' => 'danger',
        default => 'gray',
    })
```

### 7. **Actions invece di Services**
```php
// ❌ SBAGLIATO - Non usare services
class MyService
{
    public function doSomething()
    {
        // Service logic
    }
}

// ✅ CORRETTO - Usare Spatie Queueable Actions
use Spatie\QueueableAction\QueueableAction;

class MyAction
{
    use QueueableAction;

    public function execute()
    {
        // Action logic
    }
}
```

## 🏗️ Struttura Implementazione Corretta

### 1. **ViewRecord Page**
```php
<?php

declare(strict_types=1);

namespace Modules\<nome progetto>\Filament\Resources\SurveyPdfResource\Resources\QuestionCharts\Pages;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Modules\Xot\Filament\Resources\Pages\XotBaseViewRecord;
use Modules\<nome progetto>\Filament\Resources\SurveyPdfResource\Resources\QuestionCharts\QuestionChartResource;

class ViewQuestionChart extends XotBaseViewRecord
{
    protected static string $resource = QuestionChartResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('edit')
                ->icon('heroicon-o-pencil')
                ->url(fn () => static::getResource()::getUrl('edit', ['record' => $this->record])),

            Action::make('generate')
                ->icon('heroicon-o-chart-bar')
                ->action('generateChart'),

            DeleteAction::make()
                ->requiresConfirmation(),
        ];
    }

    protected function getInfolistSchema(): array
    {
        return [
            // Infolist components
        ];
    }

    public function generateChart(): void
    {
        // Action logic
    }
}
```

### 2. **Widget Implementation**
```php
<?php

declare(strict_types=1);

namespace Modules\<nome progetto>\Filament\Widgets;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Modules\Xot\Filament\Widgets\XotBaseWidget;

class QuestionChartFilterWidget extends XotBaseWidget
{
    protected static ?string $heading = 'Filter Options';
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 1;

    public ?string $dateFrom = null;
    public ?string $dateTo = null;
    public ?string $answerFilter = null;

    public function getFormSchema(): array
    {
        return [
            DatePicker::make('dateFrom')
                ->live()
                ->afterStateUpdated(fn () => $this->updateFilters()),

            DatePicker::make('dateTo')
                ->live()
                ->afterStateUpdated(fn () => $this->updateFilters()),

            Select::make('answerFilter')
                ->options([
                    'all' => 'All Answers',
                    'answered' => 'Answered Only',
                    'not_answered' => 'Not Answered',
                ])
                ->default('all')
                ->live()
                ->afterStateUpdated(fn () => $this->updateFilters()),
        ];
    }

    public function updateFilters(): void
    {
        $this->dispatch('filters-updated', [
            'dateFrom' => $this->dateFrom,
            'dateTo' => $this->dateTo,
            'answerFilter' => $this->answerFilter,
        ]);
    }
}
```

### 3. **Resource Implementation**
```php
<?php

declare(strict_types=1);

namespace Modules\<nome progetto>\Filament\Resources;

use Modules\Xot\Filament\Resources\XotBaseResource;
use Modules\<nome progetto>\Models\QuestionChart;

class QuestionChartResource extends XotBaseResource
{
    protected static ?string $model = QuestionChart::class;

    public function getFormSchema(): array
    public function getFormSchema(): array
    public function getFormSchema(): array
---
    public function getFormSchema(): array
    {
        return [
            // Form components
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuestionCharts::route('/'),
            'create' => Pages\CreateQuestionChart::route('/create'),
            'edit' => Pages\EditQuestionChart::route('/{record}/edit'),
            'view' => Pages\ViewQuestionChart::route('/{record}'),
        ];
    }
}
```

## 📋 Checklist Implementazione

### ✅ Prima di Implementare
- [ ] Verificare che estenda classe XotBase corretta
- [ ] Controllare namespace corretto
- [ ] Rimuovere proprietà di navigazione se XotBasePage
- [ ] Non includere getTableColumns in XotBaseResource
- [ ] Usare file di traduzione invece di label espliciti
- [ ] Usare TextColumn con badge() invece di BadgeColumn
- [ ] Usare Actions invece di Services

### ✅ Durante Implementazione
- [ ] Seguire convenzioni naming
- [ ] Implementare metodi obbligatori
- [ ] Usare type hints corretti
- [ ] Documentare PHPDoc
- [ ] Testare funzionalità

### ✅ Dopo Implementazione
- [ ] Verificare PHPStan livello 10
- [ ] Controllare conformità PSR-12
- [ ] Aggiornare documentazione
- [ ] Testare integrazione

## 🚫 Anti-Patterns da Evitare

### 1. **Estensioni Dirette Filament**
```php
// ❌ MAI FARE
class MyPage extends ViewRecord
class MyWidget extends Widget
class MyResource extends Resource
```

### 2. **Proprietà di Navigazione in XotBasePage**
```php
// ❌ MAI FARE
class MyPage extends XotBasePage
{
    protected static ?string $navigationIcon;
    protected static ?string $title;
    protected static ?string $navigationLabel;
}
```

### 3. **getTableColumns in XotBaseResource**
```php
// ❌ MAI FARE
class MyResource extends XotBaseResource
{
    public static function getTableColumns(): array
    {
        // Non appartiene a XotBaseResource
    }
}
```

### 4. **Label Espliciti**
```php
// ❌ MAI FARE
TextInput::make('name')
    ->label('Nome')
    ->placeholder('Inserisci nome')
```

### 5. **BadgeColumn Deprecated**
```php
// ❌ MAI FARE
BadgeColumn::make('status')
```

## 📚 Riferimenti

- [XotBasePage Implementation](./xotbasepage_implementation.md)
- [XotBaseWidget Implementation](./xotbasewidget_implementation.md)
- [XotBaseResource Implementation](./xotbaseresource_implementation.md)
- [Translation System](./translation_system.md)
- [Spatie Queueable Actions](https://github.com/spatie/laravel-queueable-action)

Queste regole garantiscono coerenza con l'architettura Laraxot e compatibilità con Filament 4.


<a id="laraxot-architecture-8101967a13"></a>

## Laraxot Architecture

Fonte `wiki/architecture/laraxot-architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "laraxot architecture"
issues: []
discussions: []
title: "Laraxot Architecture"
type: reference
tags: [wiki, no-frontmatter-fix]
created: 2026-08-24
updated: 2026-08-24
status: draft
~~~

</details>

# Laraxot Architecture: Philosophy, Religion, Politics, and Zen

## Core Philosophy (Filosofia)

Laraxot is built on the **DRY (Don't Repeat Yourself)** and **KISS (Keep It Simple, Stupid)** principles. The architecture emphasizes:

1. **Modularity**: Everything is organized into modules using the `nwidart/laravel-modules` package
2. **Inheritance Chain**: Clear inheritance pattern that maintains consistency across the application
3. **Convention over Configuration**: Predefined patterns and structures that reduce decision-making
4. **Single Responsibility**: Each component has a single, well-defined purpose

## Religion (Religione)

The architectural religion of Laraxot follows these sacred principles:

### 1. BaseModel Pattern (Sacred Inheritance Chain)
```
Model → Module BaseModel → XotBaseModel → Laravel Model
```
- Every module must have its own `BaseModel` that extends `XotBaseModel`
- Never extend `XotBaseModel` directly from a module model
- This pattern ensures consistent behavior while allowing module-specific customizations

### 2. Action Pattern (Sacred Business Logic Container)
- All business logic is encapsulated in single-purpose action classes
- Actions are located in `Modules/{ModuleName}/app/Actions/`
- Actions use the queueable pattern when needed
- Example: `GetModelTypeByModelAction`, `GeneratePdfAction`

### 3. Filament Integration (Sacred Admin Framework)
- All admin panels use Filament PHP
- Resources extend `XotBaseResource`
- Pages extend appropriate Xot base classes
- Widgets extend `XotBaseWidget`

## Politics (Politica)

### Module System Governance
- Each module is independent with its own namespace, routes, and services
- Modules can be enabled/disabled via `modules_statuses.json`
- Module ServiceProviders must extend `XotBaseServiceProvider`
- Module structure follows strict conventions

### Security and Access Control
- Authentication handled by the User module
- Authorization via Spatie permissions
- Multi-tenancy support built into the architecture
- Passport API tokens for API access

## Zen (Zen)

### The "Vestito" Philosophy (Theme as Clothing)
- Themes are like clothes ("vestito" in Italian) - they cover the application but don't change its core functionality
- Themes provide only visual presentation
- Business logic remains in modules
- Themes can be changed without affecting core functionality

### The Action-Oriented Mindset
- Every operation is an action
- Actions are pure and testable
- Actions can be queued for performance
- Actions maintain separation of concerns

## Architecture Patterns

### 1. BaseModel Inheritance Chain
```php
// Xot module provides the foundation
abstract class XotBaseModel extends Model { ... }

// Each module extends with its own base
abstract class BaseModel extends XotBaseModel {
    // Module-specific functionality
}

// Actual models extend the module's base
class SurveyPdf extends BaseModel { ... }
```

### 2. Service Provider Architecture
```php
// Base service provider handles common registration
abstract class XotBaseServiceProvider extends ServiceProvider { ... }

// Module service providers extend the base
class ModuleServiceProvider extends XotBaseServiceProvider { ... }
```

### 3. Filament Resource Pattern
```php
// Base resource with common functionality
abstract class XotBaseResource extends FilamentResource { ... }

// Module resources extend the base
class SurveyPdfResource extends XotBaseResource { ... }
```

## Core Components

### Xot Module - The Engine
- **50+ base classes** providing foundational functionality
- **20+ service providers** managing system components
- **15+ traits** offering reusable behavior patterns

### Actions System
- Located in `Modules/Xot/app/Actions/`
- Organized by functionality (Model, File, Export, etc.)
- Queueable for performance optimization
- Single responsibility principle implementation

### Service Provider Chain
1. `XotBaseServiceProvider` - Core registration logic
2. Module-specific provider - Extends base with module needs
3. Auto-registration of views, translations, components

### Model Contract System
- Interface-based contracts ensure consistency
- `ModelContract` defines common model behavior
- Type safety through contracts and interfaces

## Critical Rules and Restrictions

1. **Never use `property_exists()` on Eloquent models** - Use `hasAttribute()`, `isFillable()`, or `Schema::hasColumn()`
2. **Always extend module-specific BaseModel** - Never extend XotBaseModel directly
3. **Use Actions for business logic** - No business logic in controllers or models
4. **Theme as "Vestito"** - Themes only for presentation, not business logic
5. **Filament-first approach** - Admin functionality through Filament, not custom controllers

## Migration Philosophy
- One migration per table per module
- Use `tableUpdate()` for subsequent changes
- Check for column existence before adding (`hasColumn()`, `hasIndex()`)
- Multiple migrations for same table in same module is violation

## The Laraxot Way of Thinking

Laraxot is not just a framework but a **way of thinking** about application development:

- **Consistency over Flexibility**: Strict conventions ensure consistency
- **Modularity over Monolith**: Everything is a module
- **Actions over Controllers**: Business logic in actions, not controllers
- **Inheritance over Composition**: Clear inheritance chains for maintainability
- **Type Safety over Speed**: Strong typing for long-term maintainability

This architecture creates a harmonious system where all components work together in a deterministic, maintainable way.


<a id="model-trait-inventory-907349f728"></a>

## Struttura dei metodi del modello Log

Fonte `wiki/architecture/model-trait-inventory.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Struttura dei metodi del modello Log"
type: architecture
module: Xot
status: active
created: 2026-11-05
updated: 2026-11-05
tags: [xot, eloquent, model, traits, architecture]
qmd: "Xot Log model file content accessor helper trait HasExtraTrait relationship methods"
related:
  - ../index.md
~~~

</details>

# Struttura dei metodi del modello Log

`Log` espone il contenuto del file di log come attributo Eloquent e mantiene
calcolo e delega nello stesso trait.

| Trait | Modello e metodi |
|---|---|
| [LogMutators](../../../app/Models/Traits/LogMutators.php) | `Log`: `getFileContentAttribute`/`getFileContent` |
| [HasExtraTrait](../../../app/Models/Traits/HasExtraTrait.php) | Trait relazionale già esistente: relazione `extra` e accesso agli extra schemaless |

Il resto di `Log` conserva le operazioni di elenco e serializzazione proprie del
modello.


<a id="readme-afac43f6c9"></a>

## Readme

Fonte `wiki/architecture/readme.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Readme"
type: reference
tags: [wiki, no-frontmatter-fix]
created: 2026-08-24
updated: 2026-08-24
status: draft
qmd: "architettura xot xot"
~~~

</details>

# Architettura Xot

## Classi Base

### XotBaseModel

Modello base per tutti i moduli.

```php
namespace Modules\Xot\Models;

abstract class XotBaseModel extends Model
{
    use Updater;

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
```

### XotBaseMigration

Migrazioni anonime standardizzate.

```php
return new class() extends XotBaseMigration {
    protected string $table_name = 'example';

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();
            $table->timestamps();
        });
    }
};
```

## Collegamenti

- [Xot Principale](domain-01.md)
- [Filament](../../filament)


<a id="clean-architecture-0de08a3224"></a>

## Clean Architecture

Fonte `wiki/best-practices/clean-architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "clean architecture"
issues: []
discussions: []
title: "Clean Architecture"
type: reference
tags: [wiki, no-frontmatter-fix]
created: 2026-08-24
updated: 2026-08-24
status: draft
~~~

</details>

https://github.com/sslr/laravel-clean-architecture-example/tree/main/onion/Driver


<a id="migration-filename-from-model-name-a7d2ce613a"></a>

## Naming delle migrazioni dal modello

Fonte `wiki/rules/migration-filename-from-model-name.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Naming delle migrazioni dal modello"
type: rule
module: Xot
status: active
created: 2026-11-05
updated: 2026-11-05
tags: [migration, naming, model, database]
qmd: "migration filename timestamp model plural snake case table XotBaseMigration model_class additive"
related:
  - ../../migration-standards.md
  - ../../../../Lang/docs/migrations.md
  - ../../bmad/decision-log.md
~~~

</details>

# Naming delle migrazioni dal modello

## Regola

Il timestamp è seguito da un'azione descrittiva e dal nome **plurale** del
modello in `snake_case`, terminando con `_table.php`:

```text
YYYY_MM_DD_HHMMSS_<azione>_<modello_plurale>_table.php
```

Esempi:

- `2026_08_06_190100_create_translations_table.php`
- `2026_11_05_100001_update_translations_table.php`
- `2026_11_05_100001_create_translations_table.php`

`create_<modello_plurale>_table` consente a `XotBaseMigration` di derivare il
modello e il modulo dal filename. Le azioni additive come `update` non sono
auto-derivabili: dichiarare `protected ?string $model_class = Translation::class;`.

Il suffisso descrittivo deve restare legato alla tabella owner; non codificare
nel filename i dettagli delle singole colonne (`user_id_uuid`). Il codice
migration e la story descrivono lo scopo specifico dell'aggiornamento.

## Forward-only

Il ledger Laravel identifica una migrazione per filename: una rinomina può
renderla pendente e causare una nuova esecuzione. Prima di rinominare un file già
distribuito verificare il ledger e dimostrare che il corpo è idempotente; in caso
contrario conservare il file storico e aggiungere una migrazione forward-only con
nuovo timestamp. Le migrazioni UUID Lang sono state rinominate mantenendo il
timestamp perché l'helper salta lo schema già convertito e blocca valori legacy
senza mapping verificabile.

Ogni modello ha un solo owner per la creazione della propria tabella. Le
migrazioni additive sono evoluzioni successive dello stesso schema e devono
usare `tableUpdate()` con guardie, senza una seconda creazione concorrente.

## Verifica

1. Ricavare il nome plurale dalla convenzione di tabella del modello (`getTable()`),
   non inventare un plurale a mano.
2. Per un `create_*_table`, controllare che `XotBaseMigration::getModelClass()`
   derivi la classe attesa. Per le altre azioni dichiarare `$model_class`.
3. Cercare collisioni dello stesso timestamp e duplicazioni `create_*` owner.
4. Non modificare migrazioni già distribuite senza prima verificare il ledger;
   preferire una migrazione forward-only idempotente.

## Inventario verificato

L'audit dei percorsi canonici minuscoli `Modules/*/database/migrations/` ha
contato 252 file: 245 rispettano il formato `YYYY_MM_DD_HHMMSS_azione_tabella_table.php`.
Le sette eccezioni trovate sono:

- `Activity/2026_02_13_171410_fix_causer_id_to_uuid.php`
- `Sigma/2026_09_30_create_import_logs_table.php`
- `Sigma/2026_09_30_create_import_trackers_table.php`
- `User/2026_02_13_172135_add_lang_column.php`
- `User/2026_10_16_000001_fix_profiles_id_autoincrement.php`
- `User/2026_10_22_000001_repair_users_type_state_columns.php`
- `User/2026_11_04_220000_add_query_supporting_indexes.php`

Questi filename sono già presenti nello storico: non rinominarli senza controllo
del ledger di tutti gli ambienti e prova di idempotenza. I file Sigma usano la
data senza la componente `HHMMSS`. Il file Activity è riconducibile a
`activities`; i quattro file User a `users`/`profiles`;
quello sugli indici interessa tre tabelle e non ha un unico modello owner. Anche il percorso
legacy maiuscolo `Lang/database/Migrations/2024_03_20_000001_create_language_lines_table.php`
va verificato rispetto al loader prima di spostarlo o rimuoverlo. Queste eccezioni
sono debito storico censito, non esempi da replicare per nuove migrazioni.


<a id="model-methods-to-traits-b9f1c8441a"></a>

## model methods to traits

Fonte `wiki/rules/model-methods-to-traits.md`


