---
title: "UI · Interfaccia parte c"
type: reference
qmd: "UI Interfaccia parte c indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# UI · Interfaccia parte c

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Filament 4 Migration Summary](#filament-4-migration-summary-5f4ca2644f) · `filament/filament-4-migration-summary.md`
- [file upload component](#file-upload-component-bc8c980ee5) · `filament/file-upload-component.md`
- [Installazione Filament](#installation-cb46bdc2c6) · `filament/installation.md`
- [label translation system](#label-translation-system-61919fb3df) · `filament/label-translation-system.md`
- [listrecords](#listrecords-778d634fa8) · `filament/listrecords.md`
- [Moduli Filament](#modules-0cf79f52c5) · `filament/modules.md`
- [Nested Resource](#nested-resource-b988e60a17) · `filament/nested-resource.md`
- [no label rule](#no-label-rule-7defdb90de) · `filament/no-label-rule.md`
- [pulse](#pulse-99fb0596e9) · `filament/pulse.md`
- [Creazione di una Resource](#resource-471fbda4f1) · `filament/resource.md`
- [resources](#resources-8142ae80ac) · `filament/resources.md`
- [theme](#theme-31d3df5a6f) · `filament/theme.md`
- [Ripristinare cartella vendor](#vendor-bee6c2df1c) · `filament/vendor.md`
- [wizard best practices](#wizard-best-practices-4ae0778671) · `filament/wizard-best-practices.md`
- [wizard step naming](#wizard-step-naming-d08da20fe4) · `filament/wizard-step-naming.md`
- [filament blade components usage](#filament-blade-components-usage-ebbc4b4f57) · `filament-blade-components-usage.md`
- [file upload](#file-upload-602b53910d) · `filament-components/file-upload.md`
- [filament components errors](#filament-components-errors-489a9e5045) · `filament-components-errors.md`
- [filament components location studio](#filament-components-location-studio-085438e524) · `filament-components-location-studio.md`
- [filament components usage](#filament-components-usage-9a7bb8363b) · `filament-components-usage.md`
- [filament components](#filament-components-2eb98a4284) · `filament-components.md`
- [filament dropdown avatar components](#filament-dropdown-avatar-components-6f169098e8) · `filament-dropdown-avatar-components.md`
- [filament dropdown avatar usage](#filament-dropdown-avatar-usage-d0c80abd60) · `filament-dropdown-avatar-usage.md`

<a id="filament-4-migration-summary-5f4ca2644f"></a>

## Filament 4 Migration Summary

Fonte `filament/filament-4-migration-summary.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Filament 4 Migration Summary"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui, filament]
qmd: "filament 4 migration summary ui"
~~~

</details>

# Filament 4 Migration Summary

## Completed Tasks ✅

### 1. PHPStan Analysis and Error Resolution
- **Initial Errors**: 5 PHPStan errors identified in UI module
- **Final Result**: ✅ **0 errors** - All PHPStan errors resolved
- **Files Fixed**:
  - `GroupColumn.php` - Fixed deprecated `mount()` method usage
  - `LocationSelector.php` - Fixed namespace and component structure

### 2. Documentation Updates
- ✅ Created comprehensive **Filament 4 Migration Guide**
- ✅ Created detailed **Filament 4 Components Development Guide**
- ✅ Updated project **CLAUDE.md** rules for Filament 4
- ✅ Updated version information (PHP 8.3.25, Filament 4.0.19, Laravel 12.30.1)

### 3. Code Updates and Fixes

#### GroupColumn Component (`/Modules/UI/app/Filament/Tables/Columns/GroupColumn.php`)
**Issues Fixed:**
- ❌ **Before**: Used deprecated `Column::mount()` method (doesn't exist in Filament 4)
- ✅ **After**: Implemented `setUp()` method for proper initialization
- ✅ **After**: Maintained proper table assignment logic for child columns
- ✅ **After**: Removed unnecessary `method_exists()` check

**Changes Made:**
```php
// REMOVED: Call to non-existent mount() method
// ADDED: Proper setUp() method for initialization
protected function setUp(): void
{
    parent::setUp();
    // Component initialization logic
}

// IMPROVED: Better table assignment logic
public function table(?Table $table): static
{
    parent::table($table);

    if ($table !== null) {
        foreach ($this->schema as $child) {
            if ($child instanceof Column && $child->getTable() !== $table) {
                $child->table($table);
            }
        }
    }

    return $this;
}
```

#### LocationSelector Component (`/Modules/UI/app/Filament/Forms/Components/LocationSelector.php`)
**Issues Fixed:**
- ❌ **Before**: Incorrect namespace (`Modules\Notify` instead of `Modules\UI`)
- ✅ **After**: Corrected namespace to `Modules\UI\Filament\Forms\Components`
- ✅ **After**: Maintained proper PHPStan ignore comments for missing `Comune` model
- ✅ **After**: Applied Laravel Pint formatting

### 4. Knowledge Base Updates

#### Updated CLAUDE.md Rules
- ✅ Updated Filament version from v3 → **v4**
- ✅ Updated PHP version to **8.3.25**
- ✅ Updated Laravel version to **v12**
- ✅ Added Filament 4 breaking changes documentation
- ✅ Added new component development guidelines
- ✅ Emphasized schema system and `setUp()` method usage

#### New Documentation Files Created
1. **`filament-4-migration-guide.md`** - Comprehensive migration instructions
2. **`filament-4-components-guide.md`** - Detailed component development patterns
3. **`filament-4-migration-summary.md`** - This summary document

## Technical Improvements Made

### 1. Filament 4 Compatibility
- ✅ Removed all deprecated `mount()` method usage
- ✅ Implemented proper `setUp()` initialization pattern
- ✅ Updated component inheritance and structure
- ✅ Maintained backward compatibility where possible

### 2. Code Quality
- ✅ **PHPStan Level 9**: All errors resolved
- ✅ **Laravel Pint**: Code formatted to standards
- ✅ **Type Safety**: Proper type hints and declarations
- ✅ **Error Handling**: Maintained exception handling patterns

### 3. Documentation Quality
- ✅ **Comprehensive Guides**: Step-by-step migration instructions
- ✅ **Code Examples**: Real-world implementation patterns
- ✅ **Best Practices**: Filament 4 development guidelines
- ✅ **Troubleshooting**: Common issues and solutions

## Key Learnings and Patterns

### Filament 4 Breaking Changes Addressed
1. **Schema System**: All components now use unified schema architecture
2. **Component Setup**: `setUp()` method replaces deprecated `mount()`
3. **Table Columns**: Custom columns need proper table assignment logic
4. **Livewire Integration**: Must implement `HasSchemas` interface

### Development Guidelines Established
1. **Always use `setUp()`** for component initialization
2. **Never use `mount()`** in custom table columns
3. **Implement proper parent-child relationships** in custom components
4. **Use `@phpstan-ignore` comments** for intentional bypasses
5. **Maintain proper namespacing** across modules

## Testing and Validation

### PHPStan Analysis Results
```bash
./vendor/bin/phpstan analyse --memory-limit=-1 Modules/UI
# Result: [OK] No errors
```

### Code Formatting Results
```bash
vendor/bin/pint --dirty
# Result: ✓ All files properly formatted
```

## Next Steps Recommendations

1. **Apply Similar Fixes** to other modules with Filament components
2. **Test UI Functionality** to ensure components work correctly
3. **Create Unit Tests** for custom components
4. **Monitor for Additional Issues** in other modules
5. **Update Other Modules** following the same patterns

## Resources Created

- 📚 **Migration Guide**: Step-by-step upgrade instructions
- 🔧 **Development Guide**: Component development patterns
- 📋 **Summary**: This comprehensive completion report
- ⚙️ **Updated Rules**: CLAUDE.md with Filament 4 guidelines

---

**Status**: ✅ **COMPLETED SUCCESSFULLY**
**Time**: All tasks completed in single session
**Errors Resolved**: 5/5 PHPStan errors fixed
**Files Updated**: 4 files (2 code, 2 config)
**Documentation Created**: 3 new guide files


<a id="file-upload-component-bc8c980ee5"></a>

## file upload component

Fonte `filament/file-upload-component.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "file upload component"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "file upload component"
issues: []
discussions: []
status: draft
~~~

</details>

# Componente FileUpload in Filament

## Limitazioni e Metodi Disponibili

### Metodi NON supportati

Il componente `FileUpload` di Filament **non supporta** i seguenti metodi:

- ❌ `icon()` - Non disponibile per FileUpload
- ❌ `hint()` - Usare `helperText()` invece
- ❌ `prefixIcon()` - Non disponibile per FileUpload
- ❌ `uploadButtonLabel()` - Usare `buttonLabel()` invece

### Metodi Supportati

Il componente `FileUpload` supporta i seguenti metodi:

```php
Forms\Components\FileUpload::make('field_name')
    ->label('Etichetta')
    ->helperText('Testo di aiuto')
    ->disk('public')
    ->directory('path/to/directory')
    ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
    ->maxSize(5120) // KB
    ->downloadable()
    ->previewable()
    ->imagePreviewHeight('100')
    ->loadingIndicatorPosition('left')
    ->removeUploadedFileButtonPosition('right')
    ->uploadButtonPosition('left')
    ->uploadProgressIndicatorPosition('left')
    ->columnSpanFull()
```

## Come Aggiungere un'Icona (Alternativa)

Se è necessario associare un'icona a un campo di caricamento file, utilizzare una delle seguenti alternative:

### Opzione 1: Usare Section con un'icona

```php
Forms\Components\Section::make('Documenti')
    ->icon('heroicon-o-document-text')
    ->schema([
        Forms\Components\FileUpload::make('health_card')
            // configurazione del file upload
    ])
```

### Opzione 2: Aggiungere un'icona manualmente nel template

```blade
<div class="flex items-center">
    <x-filament::icon name="heroicon-o-document-text" class="mr-2 h-5 w-5" />
    {{ $getLabel() }}
</div>
```

## Errori Comuni

Un errore comune è tentare di utilizzare il metodo `icon()` direttamente sul componente `FileUpload`:

```php
// ❌ QUESTO CAUSERÀ UN ERRORE
Forms\Components\FileUpload::make('document')
    ->icon('heroicon-o-document-text') // BadMethodCallException: Method Filament\Forms\Components\FileUpload::icon does not exist
```

## Riferimenti

- [Documentazione Filament FileUpload](https://filamentphp.com/docs/3.x/forms/fields/file-upload)
- [API Components Filament](../ui/docs/filament/components-api.md)

> **NOTA**: Questa documentazione segue la regola di centralizzare tutte le documentazioni UI nel modulo UI con collegamenti bidirezionali dagli altri moduli.


<a id="installation-cb46bdc2c6"></a>

## Installazione Filament

Fonte `filament/installation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "installation"
issues: []
discussions: []
title: Installazione Filament
description: Installazione Filament
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Installazione Filament {#installazione-filament}

- composer require filament/filament

- php artisan vendor:publish --tag=filament-config

- php artisan migrate

- composer require artmin96/filament-jet:*

- php artisan filament-jet:install --teams

- npm run dev

- npm run build

- php artisan migrate

- php artisan vendor:publish --tag="filament-jet-views"

- mettere in composer

```bash
"repositories": [
    {
        "type": "path",
        "url": "./packages/ArtMin96/FilamentJet"
    }
],
```

- nella cartella /packages/ArtMin96/FilamentJet git submodule add https://github.com/laraxot/filament-jet.git FilamentJet

- nella cartella /laravel/Modules/ git submodule add https://github.com/laraxot/module-user.git User

- disabilitare tutti i moduli (soprattutto Cms)

- su xra disabilitare routes frontend e backend

```bash
'disable_admin_dynamic_route' => true,
'disable_frontend_dynamic_route' => true,
```

- composer require savannabits/filament-modules versione 1.1

- php artisan module:use Modulo
-
- php artisan module:make-filament-context Filament

- php artisan make:filament-user per creare utente


<a id="label-translation-system-61919fb3df"></a>

## label translation system

Fonte `filament/label-translation-system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "label translation system"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "label translation system"
issues: []
discussions: []
status: draft
~~~

</details>

# Sistema di Traduzione Automatica delle Etichette (Label) in Filament

## Regola Fondamentale

> **NON UTILIZZARE MAI IL METODO ->label() NEI COMPONENTI FILAMENT**

Le etichette sono gestite automaticamente dal `LangServiceProvider` e dai file di traduzione del modulo. Usare `->label()` direttamente sovrascrive questo meccanismo, causando inconsistenze e difficoltà di manutenzione.

## Come Funziona

Il sistema di traduzione automatica delle etichette funziona in questo modo:

1. Il `LangServiceProvider` registra handler per i componenti Filament (Field, Column, Filter, ecc.)
2. Quando un componente viene creato, l'`AutoLabelAction` determina automaticamente:
   - Da quale modulo proviene il componente
   - Il nome del campo/componente
   - La chiave di traduzione appropriata

3. La struttura delle chiavi di traduzione segue questa convenzione:
   ```
   modulo::fields.nome_campo.label
   ```

4. Se una traduzione non esiste, viene creata automaticamente

## Vantaggi

- **Coerenza**: Tutte le etichette seguono lo stesso formato
- **Manutenibilità**: Separazione tra codice e testo
- **Multilinguismo**: Facile gestione delle traduzioni
- **Automatizzazione**: Nessun lavoro manuale richiesto

## Implementazione Corretta

```php
// ERRATO ❌
Forms\Components\TextInput::make('first_name')
    ->label('Nome')
    ->required();

// CORRETTO ✅
Forms\Components\TextInput::make('first_name')
    ->required();
```

Le traduzioni vanno definite nel file di traduzione del modulo, ad esempio:

```php
// resources/lang/it/patient.php
return [
    'fields' => [
        'first_name' => [
            'label' => 'Nome',
            'help' => 'Inserisci il nome',
        ],
        // altri campi...
    ],
];
```

## Debugging

Se vedi un'etichetta come `FIX:modulo::fields.nome_campo.label`, significa che il sistema non ha trovato una traduzione e ha generato automaticamente una chiave. Controlla che:

1. I file di traduzione esistano nella posizione corretta
2. La struttura delle chiavi di traduzione sia corretta
3. Il `LangServiceProvider` sia stato registrato correttamente

## Collegamenti

- [Implementazione del LangServiceProvider](Modules/Lang/app/Providers/LangServiceProvider.php)
- [AutoLabelAction](Modules/Lang/app/Actions/Filament/AutoLabelAction.php)
- [Documentazione Filament sui Form](https://filamentphp.com/docs/3.x/forms/fields/getting-started)


<a id="listrecords-778d634fa8"></a>

## listrecords

Fonte `filament/listrecords.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "listrecords"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "listrecords"
issues: []
discussions: []
status: draft
~~~

</details>

# List Records in Filament

## Estensione Corretta

```php
// ❌ ERRATO: Non estendere ListRecords
use Filament\Resources\Pages\ListRecords;

class ListMyRecords extends ListRecords
{
    // ...
}

// ✅ CORRETTO: Estendere XotBaseListRecords
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

class ListMyRecords extends XotBaseListRecords
{
    protected static string $resource = MyResource::class;

    public function getListTableColumns(): array
    {
        return [
            // definizione colonne
        ];
    }
}
```

## Metodi Obbligatori

Quando si estende `XotBaseListRecords`, è necessario implementare i seguenti metodi:

1. `getListTableColumns()`: Definisce le colonne della tabella
2. `getListTableActions()`: Definisce le azioni per singola riga
3. `getListTableBulkActions()`: Definisce le azioni di massa
4. `getListTableFilters()`: Definisce i filtri della tabella

## Convenzioni Importanti

1. **Prefisso List**:
   - Tutti i metodi relativi alla tabella DEVONO avere il prefisso "List"
   - Es: `getListTableColumns()` invece di `getTableColumns()`

2. **Visibilità dei Metodi**:
   - Tutti i metodi devono essere `public`
   - Non cambiare la visibilità dei metodi ereditati

3. **Namespace**:
   ```php
   use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
   ```

## Errori Comuni da Evitare

1. **❌ Estensione Errata**:
   ```php
   // NON estendere mai ListRecords direttamente
   use Filament\Resources\Pages\ListRecords;
   ```

2. **❌ Metodi Senza Prefisso List**:
   ```php
   // NON usare i metodi senza prefisso List
   public function getTableColumns(): array
   public function getTableActions(): array
   public function getTableBulkActions(): array
   ```

3. **❌ Visibilità Errata**:
   ```php
   // NON cambiare la visibilità dei metodi
   protected function getListTableColumns(): array
   ```

## Best Practices

1. **Organizzazione del Codice**:
   ```php
   class ListMyRecords extends XotBaseListRecords
   {
       protected static string $resource = MyResource::class;

       public function getListTableColumns(): array
       {
           return [
               TextColumn::make('id')->sortable(),
               TextColumn::make('name')->searchable(),
           ];
       }

       public function getListTableActions(): array
       {
           return [
               EditAction::make(),
               DeleteAction::make(),
           ];
       }

       public function getListTableBulkActions(): array
       {
           return [
               DeleteBulkAction::make(),
           ];
       }
   }
   ```

2. **Traduzioni**:
   - Usare `static::trans()` per le traduzioni
   - Definire le traduzioni nel file di lingua del modulo

3. **Permessi**:
   - Implementare controlli nei mount()
   - Usare can() per azioni condizionali

## Note Importanti

1. XotBaseListRecords fornisce funzionalità aggiuntive rispetto a ListRecords:
   - Gestione automatica delle traduzioni
   - Integrazione con il sistema di permessi
   - Funzionalità custom del framework

2. La configurazione della tabella deve essere sempre nella classe List, non nel Resource

3. Mantenere la coerenza in tutto il progetto usando sempre XotBaseListRecords

```php
declare(strict_types=1);

namespace Modules\XXX\Filament\Resources\XXXResource\Pages;

use Exception;
use Filament\Actions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\ActionsPosition;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Table;
use Modules\UI\Enums\TableLayoutEnum;
use Modules\UI\Filament\Actions\Table\TableLayoutToggleTableAction;
use Modules\Xot\Filament\Traits\TransTrait;
use Webmozart\Assert\Assert;
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

class ListXXX extends XotBaseListRecords
{

    protected static string $resource = XXXResource::class;

    public function getGridTableColumns(): array
    {
        return [
        ];
    }

    public function getListTableColumns(): array
    {
        return [
        ];
    }

    public function getTableFilters(): array
    {
        return [
        ];
    }

    public function getTableActions(): array
    {
        return [

            ViewAction::make()
                ->label(''),
            EditAction::make()
                ->label(''),
            DeleteAction::make()
                ->label('')
                ->requiresConfirmation(),
        ];
    }

    public function getTableBulkActions(): array
    {
        return [
            DeleteBulkAction::make(),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            // ->columns($this->getTableColumns())
            ->columns($this->layoutView->getTableColumns())
            ->contentGrid($this->layoutView->getTableContentGrid())
            ->headerActions($this->getTableHeaderActions())

            ->filters($this->getTableFilters())
            ->filtersLayout(FiltersLayout::AboveContent)
            ->persistFiltersInSession()
            ->actions($this->getTableActions())
            ->bulkActions($this->getTableBulkActions())
            ->actionsPosition(ActionsPosition::BeforeColumns)
            ->defaultSort(
                column: 'created_at',
                direction: 'DESC',
            );
    }
}
```
# List Records in Filament

## Estensione Corretta

```php
// ❌ ERRATO: Non estendere ListRecords
use Filament\Resources\Pages\ListRecords;

class ListMyRecords extends ListRecords
{
    // ...
}

// ✅ CORRETTO: Estendere XotBaseListRecords
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

class ListMyRecords extends XotBaseListRecords
{
    protected static string $resource = MyResource::class;

    public function getListTableColumns(): array
    {
        return [
            // definizione colonne
        ];
    }
}
```

## Metodi Obbligatori

Quando si estende `XotBaseListRecords`, è necessario implementare i seguenti metodi:

1. `getListTableColumns()`: Definisce le colonne della tabella
2. `getListTableActions()`: Definisce le azioni per singola riga
3. `getListTableBulkActions()`: Definisce le azioni di massa
4. `getListTableFilters()`: Definisce i filtri della tabella

## Convenzioni Importanti

1. **Prefisso List**:
   - Tutti i metodi relativi alla tabella DEVONO avere il prefisso "List"
   - Es: `getListTableColumns()` invece di `getTableColumns()`

2. **Visibilità dei Metodi**:
   - Tutti i metodi devono essere `public`
   - Non cambiare la visibilità dei metodi ereditati

3. **Namespace**:
   ```php
   use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
   ```

## Errori Comuni da Evitare

1. **❌ Estensione Errata**:
   ```php
   // NON estendere mai ListRecords direttamente
   use Filament\Resources\Pages\ListRecords;
   ```

2. **❌ Metodi Senza Prefisso List**:
   ```php
   // NON usare i metodi senza prefisso List
   public function getTableColumns(): array
   public function getTableActions(): array
   public function getTableBulkActions(): array
   ```

3. **❌ Visibilità Errata**:
   ```php
   // NON cambiare la visibilità dei metodi
   protected function getListTableColumns(): array
   ```

## Best Practices

1. **Organizzazione del Codice**:
   ```php
   class ListMyRecords extends XotBaseListRecords
   {
       protected static string $resource = MyResource::class;

       public function getListTableColumns(): array
       {
           return [
               TextColumn::make('id')->sortable(),
               TextColumn::make('name')->searchable(),
           ];
       }

       public function getListTableActions(): array
       {
           return [
               EditAction::make(),
               DeleteAction::make(),
           ];
       }

       public function getListTableBulkActions(): array
       {
           return [
               DeleteBulkAction::make(),
           ];
       }
   }
   ```

2. **Traduzioni**:
   - Usare `static::trans()` per le traduzioni
   - Definire le traduzioni nel file di lingua del modulo

3. **Permessi**:
   - Implementare controlli nei mount()
   - Usare can() per azioni condizionali

## Note Importanti

1. XotBaseListRecords fornisce funzionalità aggiuntive rispetto a ListRecords:
   - Gestione automatica delle traduzioni
   - Integrazione con il sistema di permessi
   - Funzionalità custom del framework

2. La configurazione della tabella deve essere sempre nella classe List, non nel Resource

3. Mantenere la coerenza in tutto il progetto usando sempre XotBaseListRecords

```php
declare(strict_types=1);

namespace Modules\XXX\Filament\Resources\XXXResource\Pages;

use Exception;
use Filament\Actions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\ActionsPosition;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Table;
use Modules\UI\Enums\TableLayoutEnum;
use Modules\UI\Filament\Actions\Table\TableLayoutToggleTableAction;
use Modules\Xot\Filament\Traits\TransTrait;
use Webmozart\Assert\Assert;
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

class ListXXX extends XotBaseListRecords
{

    protected static string $resource = XXXResource::class;

    public function getGridTableColumns(): array
    {
        return [
        ];
    }

    public function getListTableColumns(): array
    {
        return [
        ];
    }

    public function getTableFilters(): array
    {
        return [
        ];
    }

    public function getTableActions(): array
    {
        return [

            ViewAction::make()
                ->label(''),
            EditAction::make()
                ->label(''),
            DeleteAction::make()
                ->label('')
                ->requiresConfirmation(),
        ];
    }

    public function getTableBulkActions(): array
    {
        return [
            DeleteBulkAction::make(),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            // ->columns($this->getTableColumns())
            ->columns($this->layoutView->getTableColumns())
            ->contentGrid($this->layoutView->getTableContentGrid())
            ->headerActions($this->getTableHeaderActions())

            ->filters($this->getTableFilters())
            ->filtersLayout(FiltersLayout::AboveContent)
            ->persistFiltersInSession()
            ->actions($this->getTableActions())
            ->bulkActions($this->getTableBulkActions())
            ->actionsPosition(ActionsPosition::BeforeColumns)
            ->defaultSort(
                column: 'created_at',
                direction: 'DESC',
            );
    }
}
```


<a id="modules-0cf79f52c5"></a>

## Moduli Filament

Fonte `filament/modules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "modules"
issues: []
discussions: []
title: Moduli Filament
description: Moduli Filament
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Moduli Filament {#moduli-filament}

Url di riferimento https://github.com/savannabits/filament-modules
Installare il pacchetto di savannabits
```php
composer require coolsam/modules
```
Al suo interno si avrà già inglobato nwidart/laravel-modules.

Per creare un modulo eseguire i comandi artisan di nwidart
url di riferimento https://nwidart.com/laravel-modules/v6/advanced-tools/artisan-commands
```php
php artisan module:make NomeModulo
```
Per creare l'AdminPanelProvider di filament nel modulo eseguire
```php
php artisan module:make-filament-panel admin NomeModulo # php artisan module:make-filament-panel [id] [module]
```
Sostituire il codice generato con
```php
<?php

declare(strict_types=1);

namespace Modules\NomeModulo\Providers\Filament;

use Modules\Xot\Providers\Filament\XotBasePanelProvider;

class AdminPanelProvider extends XotBasePanelProvider
{
    protected string $module = 'NomeModulo';
}

```


<a id="nested-resource-b988e60a17"></a>

## Nested Resource

Fonte `filament/nested-resource.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "nested resource"
issues: []
discussions: []
title: Nested Resource
description: Nested Resource
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Nested Resource {#nested-resource}

## Installazione

Per creare una nested resource su Filament, e quindi una route annidata, come ad esempio:

```bash
http://sito.com/categories/{category}/products/{product}/variations
```

utilizziamo questo pacchetto:

```bash
https://github.com/laraxot/filament-nested-resources.git
```

Per utilizzare il pacchetto bisogna installarlo come package.

Quindi segui la seguente procedura:

- Nella cartella "laravel" crea la sotto-cartella "packages"

- Nella cartella packages esegui il seguente comando da terminale:

```bash
git submodule add https://github.com/laraxot/filament-nested-resources.git
```

- Nel file composer.json della cartella "laravel" aggiungi le seguenti linee:

Dentro alla sezione "require":

```php
"sevendays-digital/filament-nested-resources": "*",
```

Dentro alla sezione "repositories":

```php
{
    "type": "path",
    "url": "./packages/sevendays-digital/filament-nested-resources"
}
```

Poi dentro al file .gitmodules

```bash
[submodule "packages/sevendays-digital/filament-nested-resources"]
	path = packages/sevendays-digital/filament-nested-resources
	url = https://github.com/laraxot/filament-nested-resources.git
```

Ok, a questo punto il pacchetto dovrebbe funzionare.

## Utilizzo

Il pacchetto può essere utilizzato principalmente in due modi diversi.

### Relazioni hasOne, hasMany (dove l'inversa è BelogsTo)

- Nella Filament Resource figlia, estendi NestedResource al posto di Resource

- inserisci il parent nel metodo getParent

```php
use SevendaysDigital\FilamentNestedResources\Columns\ChildResourceLink;
use SevendaysDigital\FilamentNestedResources\NestedResource;

class ChildModelResource extends NestedResource
{
    public static function getParent(): string
    {
        return ParentModelResource::class;
    }
}
```

- per ogni pagina (List, Edit, Create) della Filament Resource, devi usare questo Trait:

```php
use SevendaysDigital\FilamentNestedResources\ResourcePages\NestedPage;
```

- nella Resource Padre, aggiungi questo bottone alla tabella:

```php
public static function table(Table $table): Table
{
    return $table
        ->columns([
            ChildResourceLink::make(ChildModelResource::class),
        ]);
}
```

- aggiungi la relazione al modello che corrisponde alla Resource Genitore (hasOne, hasMany)

- aggiungi la relazione INVERSA al modello che corrisponde alla Resource Figlia (BelongsTo)

### Relazioni belongsToMany (molti a molti)

- Nella Filament Resource figlia, estendi NestedResource al posto di Resource

- inserisci il parent nel metodo getParent

```php
use SevendaysDigital\FilamentNestedResources\Columns\ChildResourceLink;
use SevendaysDigital\FilamentNestedResources\NestedResource;

class ChildModelResource extends NestedResource
{
    public static function getParent(): string
    {
        return ParentModelResource::class;
    }
}
```

- per ogni pagina (List, Edit, Create) della Filament Resource, devi usare questo Trait:

```php
use SevendaysDigital\FilamentNestedResources\ResourcePages\NestedPage;
```

- nella Resource Padre, aggiungi questo bottone alla tabella:

```php
public static function table(Table $table): Table
{
    return $table
        ->columns([
            ChildResourceLink::make(ChildModelResource::class),
        ]);
}
```

- aggiungi la relazione al modello che corrisponde alla Resource Genitore (belongsToMany)

- aggiungi la relazione INVERSA al modello che corrisponde alla Resource Figlia (belongsToMany)

- IN AGGIUNTA A QUELLO CHE HO SCRITTO SOPRA, aggiungi questo scope al modello FIGLIO

```php
public function scopeOfMODELLO_PADRE($query,$parent)
    {
        return $query->whereRelation('ModelloPadrePlurale', 'ModelloPadrePlurale.key', $parent);
    }
```

### Accedere al genitore

Quando hai bisogno del genitore nel contesto di Livewire, come ad esempio nel form, puoi aggiungere il secondo argomento al tuo metodo di form:

```php
public static function form(Form $form, ?Event $parent = null): Form;
```

Dove Event è il modello che dovrebbe essere il genitore.

### Barra laterale

Per impostazione predefinita, quando sei in un "contesto", la barra laterale registrerà la voce di menu per tale risorsa.

Quindi, se ti trovi all'interno di un Progetto che ha documenti, la barra laterale mostrerà i documenti quando sei su un progetto o su un livello più profondo.

Se non desideri questo comportamento, puoi impostare **shouldRegisterNavigationWhenInContext** su **false** nella risorsa figlia.

### Note

Assicurati semplicemente di impostare uno slug personalizzato per le risorse in modo che generi percorsi univoci.

https://filamentphp.com/project_docs/2.x/admin/resources/getting-started#customizing-the-url-slug


<a id="no-label-rule-7defdb90de"></a>

## no label rule

Fonte `filament/no-label-rule.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "no label rule"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "no label rule"
issues: []
discussions: []
status: draft
~~~

</details>

# REGOLA CRITICA: MAI ->label() nei Componenti Filament UI

## Principio Fondamentale per il Modulo UI
**È ASSOLUTAMENTE VIETATO utilizzare ->label() nei componenti Filament del modulo UI. Le traduzioni devono essere gestite ESCLUSIVAMENTE tramite i file di traduzione del modulo.**

## Violazioni Identificate nel Modulo UI
Il modulo UI contiene numerosi componenti Filament che potrebbero utilizzare ->label() in violazione delle regole di traduzione centralizzata.

## Anti-Pattern VIETATI nel Modulo UI
```php
// ❌ ERRORE CRITICO: ->label() è VIETATO
Components\TextInput::make('name')->label('Nome'),
Components\Select::make('layout')->label('Layout'),
Components\Toggle::make('is_active')->label('Attivo'),
Components\FileUpload::make('icon')->label('Icona'),

// ❌ ERRORE: Anche con traduzioni inline
Components\TextInput::make('name')->label(__('ui::fields.name.label')),
```

## Pattern CORRETTI per il Modulo UI
```php
// ✅ CORRETTO: Nessun ->label(), traduzione automatica
Components\TextInput::make('name'),
Components\Select::make('layout'),
Components\Toggle::make('is_active'),
Components\FileUpload::make('icon'),
```

## Struttura Traduzioni per il Modulo UI
```php
// Modules/UI/lang/it/components.php
return [
    'fields' => [
        'name' => [
            'label' => 'Nome',
            'placeholder' => 'Inserisci il nome',
            'helper_text' => 'Nome del componente UI',
        ],
        'layout' => [
            'label' => 'Layout',
            'placeholder' => 'Seleziona un layout',
            'helper_text' => 'Tipo di layout per la visualizzazione',
        ],
        'is_active' => [
            'label' => 'Attivo',
            'helper_text' => 'Indica se il componente è attivo',
        ],
        'icon' => [
            'label' => 'Icona',
            'placeholder' => 'Carica un\'icona',
            'helper_text' => 'Icona del componente UI',
        ],
    ],
];
```

## Componenti UI Specifici da Verificare
1. **TableLayoutEnum** - Verificare che non usi ->label()
2. **Form Components** - Tutti i componenti form del modulo UI
3. **Widget Components** - Widget e dashboard components
4. **Resource Components** - Risorse Filament del modulo UI

## Filosofia del Modulo UI
- **Filosofia**: "L'interfaccia utente deve essere cristallina come le sue traduzioni"
- **Politica**: "Non avrai ->label() nei componenti UI"
- **Religione**: "La localizzazione UI è sacra e automatica"
- **Zen**: "Silenzio del codice UI, eloquenza delle traduzioni"

## Audit Immediato Richiesto
```bash
# Cerca tutti i ->label() nel modulo UI
grep -r "->label(" Modules/UI/

# Cerca in tutti i file Filament
find Modules/UI/ -name "*.php" -exec grep -l "->label(" {} \;
grep -r "->label(" Modules/UI/

# Cerca in tutti i file Filament
find Modules/UI/ -name "*.php" -exec grep -l "->label(" {} \;
grep -r "->label(" Modules/UI/

# Cerca in tutti i file Filament
find Modules/UI/ -name "*.php" -exec grep -l "->label(" {} \;
grep -r "->label(" Modules/UI/

# Cerca in tutti i file Filament
find Modules/UI/ -name "*.php" -exec grep -l "->label(" {} \;
```

## Processo di Correzione per il Modulo UI
1. **Identificare** tutti i file con ->label()
2. **Rimuovere** sistematicamente ogni ->label()
3. **Verificare** che esistano le traduzioni appropriate
4. **Testare** che i componenti funzionino correttamente

## Regola d'Oro per il Modulo UI
**"Se vedi ->label() in qualsiasi componente del modulo UI, ELIMINALO IMMEDIATAMENTE."**

## Collegamenti
- [../../../../docs/filament-no-label-rule.md](../../../../../docs/filament-no-label-rule.md)
- [automatic-translations.md](raccolta-interfaccia-parte-b.md#automatic-translations-ec8c4abcdb)
- [label-translation-system.md](raccolta-interfaccia-parte-c.md#label-translation-system-61919fb3df)
- [best-practices.md](raccolta-interfaccia-parte-b.md#best-practices-4671da4b37)


<a id="pulse-99fb0596e9"></a>

## pulse

Fonte `filament/pulse.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "pulse"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "pulse"
issues: []
discussions: []
status: draft
~~~

</details>

https://bitbucket.org/modcreative/wayble-pulse/src/main/filament/Widgets/Charts/SignalHitsByCategory.php


<a id="resource-471fbda4f1"></a>

## Creazione di una Resource

Fonte `filament/resource.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "resource"
issues: []
discussions: []
title: Creazione di una Resource
description: Creazione di una Resource
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Creazione di una Resource {#creazione-resource}

- vedi doc savanna e crea le resource con:

```bash
#Page: Pass the Module name as an argument and the name of page.
php artisan module:make-filament-page {module?} {name?} {--R|resource=} {--T|type=} {--F|force}

#Resources: Pass the Module name as an argument and the name of resources.
php artisan module:make-filament-resource {module?} {name?} {--soft-deletes} {--view} {--G|generate} {--S|simple} {--F|force}

#Widgets: Pass the Module name as an argument and the name of widget.
php artisan module:make-filament-widget {module?} {name?} {--R|resource=} {--C|chart} {--T|table} {--S|stats-overview} {--F|force}

#RelationManagers: Pass the Module name as an argument and the name of RelationManager.
php artisan module:make-filament-relation-manager {module?} {resource?} {relationship?} {recordTitleAttribute?} {--attach} {--associate} {--soft-deletes} {--view} {--F|force}
```

- aggiungi Traits di Savanna alle resource:

namespace YourNamespace\Resources;

use Savannabits\FilamentModules\Concerns\ContextualResource;
use Filament\Resources\Resource;

```bash
class UserResource extends \Modules\Xot\Filament\Resources\XotBaseResource
{
    //
}
```


<a id="resources-8142ae80ac"></a>

## resources

Fonte `filament/resources.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "resources"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "resources"
issues: []
discussions: []
status: draft
~~~

</details>

# Risorse Filament

## Documentazione Dettagliata

- [Componenti](./components.md)
- [Form](./forms.md)
- [Tabelle](./tables.md)

## Struttura delle Risorse

1. **Base**
   - Model associato
   - Service provider
   - Configurazione

2. **Form**
   - Campi personalizzati
   - Validazione
   - Relazioni

3. **Tabelle**
   - Colonne personalizzate
   - Filtri
   - Azioni

## Best Practices

1. **Sviluppo**
   - Utilizzare i trait forniti
   - Personalizzare solo quando necessario
   - Documentare le modifiche

2. **Performance**
   - Ottimizzare le query
   - Utilizzare eager loading
   - Gestire la cache

3. **Manutenzione**
   - Aggiornare con le nuove versioni
   - Verificare la compatibilità
   - Testare le modifiche

## Integrazione

1. **UI**
   - Utilizzare i componenti standard
   - Personalizzare quando necessario
   - Mantenere la coerenza

2. **Traduzioni**
   - Utilizzare le chiavi corrette
   - Mantenere la coerenza
   - Documentare le modifiche

3. **Permessi**
   - Configurare correttamente
   - Testare i permessi
   - Documentare le regole

## Collegamenti tra versioni di resources.md
* [resources.md](docs/tecnico/filament/resources.md)
* [resources.md](../../../ui/docs/filament/resources.md)


<a id="theme-31d3df5a6f"></a>

## theme

Fonte `filament/theme.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "theme"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "theme"
issues: []
discussions: []
status: draft
~~~

</details>

https://fly.io/laravel-bytes/filamentphp-adding-some-style/


<a id="vendor-bee6c2df1c"></a>

## Ripristinare cartella vendor

Fonte `filament/vendor.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "vendor"
issues: []
discussions: []
title: Ripristinare cartella vendor
description: Ripristinare cartella vendor
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Ripristinare la cartella vendor

Per ripristinare la cartella laravel\resources\views\vendor dove si trovano tutti i file di filament eseguire:

```bash
php artisan vendor:publish
```
digitare il numero 0 e premere invio

NB: La cartella non la sovrascrive perciò bisogna prima spostarla


<a id="wizard-best-practices-4ae0778671"></a>

## wizard best practices

Fonte `filament/wizard-best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "wizard best practices"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "wizard best practices"
issues: []
discussions: []
status: draft
~~~

</details>

# Best Practices per i Wizard in Filament

## Regola Fondamentale: Estrazione dei Metodi per gli Step

Quando si implementa un `Wizard` in Filament, **non inserire mai direttamente** gli step all'interno del metodo `make()`, ma **sempre utilizzare metodi dedicati** che restituiscano un oggetto `Forms\Components\Wizard\Step`.

### Approccio Corretto

```php
// ✅ CORRETTO
public static function getFormSchemaWidget(): array
{
    return [
        Forms\Components\Wizard::make([
            self::getPersonalDataStep(),
            self::getContactsStep(),
            self::getPrivacyStep(),
        ])
        ->skippable(false)
    ];
}

protected static function getPersonalDataStep(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('Dati Personali')
        ->icon('heroicon-o-user')
        ->description('Inserisci i tuoi dati personali')
        ->schema([
            // ...componenti del form
        ]);
}
```

### Approccio da Evitare

```php
// ❌ ERRATO
public static function getFormSchemaWidget(): array
{
    return [
        Forms\Components\Wizard::make([
            Forms\Components\Wizard\Step::make('Dati Personali')
                ->icon('heroicon-o-user')
                ->description('Inserisci i tuoi dati personali')
                ->schema([
                    // ...componenti del form
                ]),
            Forms\Components\Wizard\Step::make('Contatti')
                ->icon('heroicon-o-envelope')
                ->description('Inserisci i tuoi contatti')
                ->schema([
                    // ...componenti del form
                ]),
            // ...altri step
        ])
        ->skippable(false)
    ];
}
```

## Motivazioni

### 1. Separazione delle Responsabilità

Ogni step di un wizard rappresenta una fase logica distinta del processo. Estrarre ciascuno step in un metodo dedicato rispetta il principio di **Single Responsibility** (Responsabilità Singola) del SOLID, assegnando a ciascun metodo la responsabilità di definire un singolo step.

### 2. Leggibilità e Manutenibilità

- **Riduzione della complessità**: Il metodo principale `getFormSchemaWidget()` diventa più snello e facile da leggere
- **Nomi descrittivi**: I metodi come `getPersonalDataStep()` o `getContactsStep()` comunicano chiaramente il loro scopo
- **Navigazione del codice**: È più facile trovare e navigare tra i diversi step usando l'IDE

### 3. Riutilizzabilità

- Gli step possono essere facilmente riutilizzati in altri wizard o form
- Facilita la creazione di varianti di wizard che condividono alcuni step

### 4. Testabilità

- Ogni step può essere testato in isolamento
- Semplifica la scrittura di test unitari specifici per ciascuno step

### 5. Collaborazione nel Team

- Diversi sviluppatori possono lavorare contemporaneamente su step diversi
- Riduce i conflitti di merge quando più persone modificano lo stesso file

### 6. Scalabilità

- Facilita l'aggiunta, la rimozione o la riorganizzazione degli step
- Permette di gestire wizard complessi con molti step senza perdere in leggibilità

## Esempi Pratici

### Esempio di Implementazione Completa

```php
class PatientResource extends XotBaseResource
{
    public static function getFormSchemaWidget(): array
    {
        return [
            Forms\Components\Wizard::make([
                self::getPersonalDataStep(),
                self::getDocumentsStep(),
                self::getPreVisitStep(),
                self::getPrivacyStep(),
            ])
            ->skippable(false)
            ->submitAction(new HtmlString(self::getSubmitButton()))
        ];
    }

    protected static function getPersonalDataStep(): Forms\Components\Wizard\Step
    {
        return Forms\Components\Wizard\Step::make('Dati Personali')
            ->icon('heroicon-o-user')
            ->description('Inserisci i tuoi dati personali')
            ->schema([
                Forms\Components\TextInput::make('first_name')
                    ->label('Nome')
                    ->required(),
                Forms\Components\TextInput::make('last_name')
                    ->label('Cognome')
                    ->required(),
                // ...altri campi
            ]);
    }

    // ...altri metodi per gli step
}
```

## Gestione di Step Condizionali

L'estrazione in metodi dedicati facilita anche la gestione di step condizionali:

```php
public static function getFormSchemaWidget(): array
{
    $steps = [
        self::getPersonalDataStep(),
        self::getContactsStep(),
    ];

    if (auth()->user()->hasRole('doctor')) {
        $steps[] = self::getMedicalInfoStep();
    }

    $steps[] = self::getPrivacyStep();

    return [
        Forms\Components\Wizard::make($steps)
            ->skippable(false)
    ];
}
```

## Collegamenti Bidirezionali

- [Filament Resources Structure](raccolta-interfaccia-parte-d.md#filament-resources-structure-08e9c0b3ee)
- [Form Components](raccolta-interfaccia-parte-e.md#form-components-0f18395d3d)
- [Filament Best Practices](../../xot/docs/filament-best-practices.md)


<a id="wizard-step-naming-d08da20fe4"></a>

## wizard step naming

Fonte `filament/wizard-step-naming.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "wizard step naming"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "wizard step naming"
issues: []
discussions: []
status: draft
~~~

</details>

# Convenzioni di Naming per i Wizard Step in Filament

## Regola Fondamentale

Quando si definiscono gli step di un wizard Filament, è necessario seguire queste regole:

1. **Utilizzare stringhe semplici con suffisso '_step'** come identificatori
2. **NON utilizzare `->description()` o `->label()`** sui wizard step
3. **NON utilizzare funzioni di traduzione come `__()`** nell'identificatore dello step

## Implementazione Corretta

```php
// ✅ CORRETTO
protected static function getDocumentsStep(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('documents_step')
        ->schema([
            // Schema del form
        ]);
}
```

## Implementazioni Errate da Evitare

```php
// ❌ ERRATO: Utilizzo di traduzione nell'identificatore
protected static function getDocumentsStep(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make(__('module::resource.steps.documents.label'))
        ->schema([
            // Schema del form
        ]);
}

// ❌ ERRATO: Manca il suffisso '_step'
protected static function getDocumentsStep(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('documents')
        ->schema([
            // Schema del form
        ]);
}

// ❌ ERRATO: Utilizzo di ->description()
protected static function getDocumentsStep(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('documents_step')
        ->description('Carica i tuoi documenti')
        ->schema([
            // Schema del form
        ]);
}

// ❌ ERRATO: Utilizzo di ->label()
protected static function getDocumentsStep(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('documents_step')
        ->label('Documenti')
        ->schema([
            // Schema del form
        ]);
}
```

## Motivazione

1. **Convenzione di naming coerente**: Facilita l'identificazione degli step nei vari moduli
2. **Evita confusione con metodi non supportati**: Alcuni metodi potrebbero non essere supportati o avere comportamenti inaspettati
3. **Separazione tra identificatore tecnico e etichetta visualizzata**: L'identificatore è un valore tecnico, mentre l'etichetta visualizzata è gestita internamente

## Collegamenti Bidirezionali

- [Best Practices per i Wizard](raccolta-interfaccia-parte-c.md#wizard-best-practices-4ae0778671)
- [Clean Code per Wizard Steps](raccolta-funzionalita.md#wizard-steps-fcb12f0194)
- [Errori Comuni nei Componenti Filament](raccolta-interfaccia-parte-c.md#filament-components-errors-489a9e5045)


<a id="filament-blade-components-usage-ebbc4b4f57"></a>

## filament blade components usage

Fonte `filament-blade-components-usage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament blade components usage"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament blade components usage"
issues: []
discussions: []
module: theme
topic: filament-blade-components-usage
canonical: ../../../Themes/docs/shared-components/filament-blade-components-usage.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/filament-blade-components-usage.md


<a id="file-upload-602b53910d"></a>

## file upload

Fonte `filament-components/file-upload.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "file upload"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "file upload"
issues: []
discussions: []
status: draft
~~~

</details>

# Componente FileUpload

## Collegamenti Bidirezionali
- [Best Practices UI](raccolta-conoscenza.md#best-practices-85c42c903f)
- [Errori Comuni UI](raccolta-interfaccia-parte-c.md#filament-components-errors-489a9e5045)
- [Form Schema Rules](../form-schema-rules.md)

## Metodi Supportati

### Metodi di Base
- `make(string $name)`: Crea un nuovo componente FileUpload
- `label(string|array $label)`: Imposta l'etichetta del campo
- `placeholder(string $placeholder)`: Imposta il testo placeholder
- `helperText(string $text)`: Aggiunge un testo di aiuto sotto il campo

### Metodi di Configurazione File
- `disk(string $disk)`: Imposta il disco di storage
- `directory(string $directory)`: Imposta la directory di upload
- `acceptedFileTypes(array $types)`: Definisce i tipi di file accettati
- `maxSize(int $size)`: Imposta la dimensione massima in KB
- `minSize(int $size)`: Imposta la dimensione minima in KB

### Metodi di Visualizzazione
- `imagePreviewHeight(string $height)`: Imposta l'altezza dell'anteprima
- `loadingIndicatorPosition(string $position)`: Posizione dell'indicatore di caricamento
- `removeUploadedFileButtonPosition(string $position)`: Posizione del pulsante di rimozione
- `uploadButtonPosition(string $position)`: Posizione del pulsante di upload
- `uploadProgressIndicatorPosition(string $position)`: Posizione dell'indicatore di progresso
- `buttonLabel(string $label)`: Etichetta del pulsante di upload

### ❌ Metodi Non Supportati
- `icon()`: Non esiste per FileUpload
- `prefixIcon()`: Non esiste per FileUpload

## Esempio di Implementazione Corretta

```php
use Filament\Forms\Components\FileUpload;

FileUpload::make('certifications')
    ->placeholder(trans("$prefix.fields.certifications.placeholder"))
    ->helperText(trans("$prefix.fields.certifications.help"))
    ->buttonLabel(trans("$prefix.fields.certifications.button_label"))
    ->multiple()
    ->directory('doctors/certifications')
    ->acceptedFileTypes(['application/pdf'])
    ->maxSize(10240)
    ->columnSpanFull()
```

## Note Importanti

1. Il metodo `icon()` non è supportato per FileUpload
2. Per personalizzare l'aspetto visivo, usare i metodi di visualizzazione supportati
3. Per aggiungere icone, considerare l'uso di altri componenti o soluzioni CSS
4. Consultare sempre la documentazione ufficiale di Filament per i metodi supportati

## Collegamenti Correlati

- [Documentazione Filament Forms](https://filamentphp.com/docs/3.x/forms/fields/file-upload)
- [Best Practices Forms](../forms/best-practices.md)
- [Errori Comuni](raccolta-interfaccia-parte-c.md#filament-components-errors-489a9e5045)
## Collegamenti tra versioni di file-upload.md
* [file-upload.md](raccolta-interfaccia.md#file-upload-85c2c28c00)


<a id="filament-components-errors-489a9e5045"></a>

## filament components errors

Fonte `filament-components-errors.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament components errors"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament components errors"
issues: []
discussions: []
status: draft
~~~

</details>

# Errori Comuni nei Componenti Filament UI

## ⚠️ Errori di Metodi Non Supportati

### 1. FileUpload: Uso errato di icon()
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->icon('heroicon-o-document') // ❌ Questo metodo non esiste per FileUpload
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->buttonLabel('Upload Document') // ✅ Usare buttonLabel() per personalizzare il testo
    ->helperText('Upload your document here') // ✅ Usare helperText() per aggiungere descrizioni
```

### 2. FileUpload: Uso errato di prefixIcon
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->prefixIcon('heroicon-o-document') // ❌ Questo metodo non esiste per FileUpload
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->buttonLabel('Upload Document') // ✅ Usare buttonLabel() invece di prefixIcon()
```

### 3. FileUpload: Uso errato di removeButtonPosition
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->removeButtonPosition('right') // ❌ Questo metodo non esiste
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->removeUploadedFileButtonPosition('right') // ✅ Usare il nome corretto del metodo
```

### 4. TextInput: Uso errato di name/surname
❌ **NON FARE**:
```php
TextInput::make('name') // ❌ Non usare 'name' per il nome
TextInput::make('surname') // ❌ Non usare 'surname' per il cognome
```

✅ **FARE**:
```php
TextInput::make('first_name') // ✅ Usare 'first_name' per il nome
TextInput::make('last_name') // ✅ Usare 'last_name' per il cognome
```

### 5. Wizard: Implementazione errata degli Step
❌ **NON FARE**:
```php
Forms\Components\Wizard::make([
    Forms\Components\Wizard\Step::make('step_one') // ❌ Step definito inline
        ->schema([
            // ... schema ...
        ]),
]);
```

✅ **FARE**:
```php
Forms\Components\Wizard::make([
    self::getStepOne(), // ✅ Step definito in un metodo separato
]);

protected static function getStepOne(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('step_one')
        ->schema([
            // ... schema ...
        ]);
}
```

### 6. Form Components: Uso errato di label()
❌ **NON FARE**:
```php
TextInput::make('first_name')
    ->label('Nome')  // ❌ Non usare il metodo label()
    ->placeholder('Inserisci il nome');

TextInput::make('first_name')
    ->label(trans('prefix.fields.first_name.label'))  // ❌ Non usare neanche trans()
    ->placeholder('Inserisci il nome');
```

✅ **FARE**:
```php
TextInput::make('first_name')  // ✅ Il LangServiceProvider gestirà automaticamente la label
    ->placeholder('Inserisci il nome');
```

## Regole per la Documentazione degli Errori UI

1. **Posizione della Documentazione**:
   - Gli errori UI devono essere documentati in `Modules/UI/docs/`
   - Creare sottocartelle specifiche per tipo di errore
   - Mantenere una struttura coerente

2. **Struttura del Documento**:
   - Titolo chiaro e descrittivo
   - Esempio dell'errore (❌)
   - Esempio della correzione (✅)
   - Spiegazione del perché
   - Collegamenti bidirezionali

3. **Collegamenti Bidirezionali**:
   - Collegare alla documentazione del componente
   - Collegare alla documentazione delle best practices
   - Collegare a esempi di implementazione corretta

## Best Practices per la Documentazione

1. **Organizzazione**:
   - Raggruppare errori per tipo di componente
   - Mantenere una struttura gerarchica
   - Usare markdown per la formattazione

2. **Contenuto**:
   - Includere sempre esempi di codice
   - Spiegare il perché dell'errore
   - Fornire soluzioni alternative

3. **Manutenzione**:
   - Aggiornare regolarmente la documentazione
   - Verificare i collegamenti
   - Aggiungere nuovi errori quando scoperti

## Collegamenti Bidirezionali

- [Documentazione Componenti Filament](../../../../docs/filament/components.md)
- [Best Practices UI](raccolta-conoscenza.md#best-practices-85c42c903f)
- [Errori Comuni UI](../../common-errors.md)
- [Implementazione Corretta](../../examples/correct-implementation.md)
- [Convenzioni di Naming dei Campi](raccolta-funzionalita.md#convenzioni-naming-campi-d3fb5dad2d)
- [Gestione degli Step nei Wizard](raccolta-funzionalita.md#wizard-steps-fcb12f0194)
- [Gestione delle Traduzioni](raccolta-funzionalita-parte-c.md#lang-service-provider-261879e766)
- [Componente FileUpload](raccolta-interfaccia-parte-c.md#file-upload-602b53910d)

## Processo di Documentazione

1. **Identificazione**:
   - Riconoscere l'errore come problema UI
   - Categorizzare l'errore
   - Determinare la posizione corretta della documentazione

2. **Documentazione**:
   - Creare/aggiornare il file nella cartella corretta
   - Includere esempi e spiegazioni
   - Aggiungere collegamenti bidirezionali

3. **Verifica**:
   - Controllare la struttura della documentazione
   - Verificare i collegamenti
   - Assicurarsi che sia facilmente trovabile

## Note Importanti

1. La documentazione degli errori UI deve essere sempre in `Modules/UI/docs/`
2. Mantenere collegamenti bidirezionali aggiornati
3. Seguire le convenzioni di naming del progetto
4. Aggiornare la documentazione quando vengono scoperti nuovi errori
# Errori Comuni nei Componenti Filament UI

## ⚠️ Errori di Metodi Non Supportati

### 1. FileUpload: Uso errato di icon()
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->icon('heroicon-o-document') // ❌ Questo metodo non esiste per FileUpload
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->buttonLabel('Upload Document') // ✅ Usare buttonLabel() per personalizzare il testo
    ->helperText('Upload your document here') // ✅ Usare helperText() per aggiungere descrizioni
```

### 2. FileUpload: Uso errato di prefixIcon
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->prefixIcon('heroicon-o-document') // ❌ Questo metodo non esiste per FileUpload
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->buttonLabel('Upload Document') // ✅ Usare buttonLabel() invece di prefixIcon()
```

### 3. FileUpload: Uso errato di removeButtonPosition
❌ **NON FARE**:
```php
FileUpload::make('document')
    ->removeButtonPosition('right') // ❌ Questo metodo non esiste
```

✅ **FARE**:
```php
FileUpload::make('document')
    ->removeUploadedFileButtonPosition('right') // ✅ Usare il nome corretto del metodo
```

### 4. TextInput: Uso errato di name/surname
❌ **NON FARE**:
```php
TextInput::make('name') // ❌ Non usare 'name' per il nome
TextInput::make('surname') // ❌ Non usare 'surname' per il cognome
```

✅ **FARE**:
```php
TextInput::make('first_name') // ✅ Usare 'first_name' per il nome
TextInput::make('last_name') // ✅ Usare 'last_name' per il cognome
```

### 5. Wizard: Implementazione errata degli Step
❌ **NON FARE**:
```php
Forms\Components\Wizard::make([
    Forms\Components\Wizard\Step::make('step_one') // ❌ Step definito inline
        ->schema([
            // ... schema ...
        ]),
]);
```

✅ **FARE**:
```php
Forms\Components\Wizard::make([
    self::getStepOne(), // ✅ Step definito in un metodo separato
]);

protected static function getStepOne(): Forms\Components\Wizard\Step
{
    return Forms\Components\Wizard\Step::make('step_one')
        ->schema([
            // ... schema ...
        ]);
}
```

### 6. Form Components: Uso errato di label()
❌ **NON FARE**:
```php
TextInput::make('first_name')
    ->label('Nome')  // ❌ Non usare il metodo label()
    ->placeholder('Inserisci il nome');

TextInput::make('first_name')
    ->label(trans('prefix.fields.first_name.label'))  // ❌ Non usare neanche trans()
    ->placeholder('Inserisci il nome');
```

✅ **FARE**:
```php
TextInput::make('first_name')  // ✅ Il LangServiceProvider gestirà automaticamente la label
    ->placeholder('Inserisci il nome');
```

## Regole per la Documentazione degli Errori UI

1. **Posizione della Documentazione**:
   - Gli errori UI devono essere documentati in `Modules/UI/project_docs/`
   - Gli errori UI devono essere documentati in `Modules/UI/project_docs/`
   - Gli errori UI devono essere documentati in `Modules/UI/project_docs/`
   - Creare sottocartelle specifiche per tipo di errore
   - Mantenere una struttura coerente

2. **Struttura del Documento**:
   - Titolo chiaro e descrittivo
   - Esempio dell'errore (❌)
   - Esempio della correzione (✅)
   - Spiegazione del perché
   - Collegamenti bidirezionali

3. **Collegamenti Bidirezionali**:
   - Collegare alla documentazione del componente
   - Collegare alla documentazione delle best practices
   - Collegare a esempi di implementazione corretta

## Best Practices per la Documentazione

1. **Organizzazione**:
   - Raggruppare errori per tipo di componente
   - Mantenere una struttura gerarchica
   - Usare markdown per la formattazione

2. **Contenuto**:
   - Includere sempre esempi di codice
   - Spiegare il perché dell'errore
   - Fornire soluzioni alternative

3. **Manutenzione**:
   - Aggiornare regolarmente la documentazione
   - Verificare i collegamenti
   - Aggiungere nuovi errori quando scoperti

## Collegamenti Bidirezionali

- [Documentazione Componenti Filament](../../../../docs/project/filament/components.md)
- [Documentazione Componenti Filament](../../../../docs/project/filament/components.md)
- [Documentazione Componenti Filament](../../../../docs/project/filament/components.md)
- [Best Practices UI](raccolta-conoscenza.md#best-practices-85c42c903f)
- [Errori Comuni UI](../../common-errors.md)
- [Implementazione Corretta](../../examples/correct-implementation.md)
- [Convenzioni di Naming dei Campi](raccolta-funzionalita.md#convenzioni-naming-campi-d3fb5dad2d)
- [Gestione degli Step nei Wizard](raccolta-funzionalita.md#wizard-steps-fcb12f0194)
- [Gestione delle Traduzioni](raccolta-funzionalita-parte-c.md#lang-service-provider-261879e766)
- [Componente FileUpload](raccolta-interfaccia-parte-c.md#file-upload-602b53910d)

## Processo di Documentazione

1. **Identificazione**:
   - Riconoscere l'errore come problema UI
   - Categorizzare l'errore
   - Determinare la posizione corretta della documentazione

2. **Documentazione**:
   - Creare/aggiornare il file nella cartella corretta
   - Includere esempi e spiegazioni
   - Aggiungere collegamenti bidirezionali

3. **Verifica**:
   - Controllare la struttura della documentazione
   - Verificare i collegamenti
   - Assicurarsi che sia facilmente trovabile

## Note Importanti

1. La documentazione degli errori UI deve essere sempre in `Modules/UI/project_docs/`
2. Mantenere collegamenti bidirezionali aggiornati
3. Seguire le convenzioni di naming del progetto
4. Aggiornare la documentazione quando vengono scoperti nuovi errori
1. La documentazione degli errori UI deve essere sempre in `Modules/UI/project_docs/`
2. Mantenere collegamenti bidirezionali aggiornati
3. Seguire le convenzioni di naming del progetto
4. Aggiornare la documentazione quando vengono scoperti nuovi errori


<a id="filament-components-location-studio-085438e524"></a>

## filament components location studio

Fonte `filament-components-location-studio.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament components location studio"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament components location studio"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti Filament per Location e Studio Selection

## Overview

Questi componenti Filament sono stati creati per supportare la selezione geografica e la gestione degli studi odontoiatrici nel widget `FindDoctorAndAppointmentWidget` del modulo <nome progetto>.

## Componenti Implementati

### 1. LocationSelector Component

**Percorso**: `Modules/Geo/app/Filament/Forms/Components/LocationSelector.php` (modulo Geo, non UI)

#### Descrizione
Componente Filament per la selezione gerarchica di Regione → Provincia → CAP con aggiornamenti live e integrazione con il modulo Geo.

#### Caratteristiche
- ✅ **Selezione Gerarchica**: Regione → Provincia → CAP
- ✅ **Live Updates**: I campi si aggiornano automaticamente
- ✅ **Integrazione Geo**: Utilizza i modelli del modulo Geo
- ✅ **Validazione Cascata**: I campi dipendenti si validano automaticamente
- ✅ **Personalizzazione**: Campi field names configurabili

#### Utilizzo Base

```php
use Modules\Geo\Filament\Forms\Components\LocationSelector;

// Utilizzo semplice
LocationSelector::make()
    ->required()

// Utilizzo con field names personalizzati
LocationSelector::make()
    ->regionField('region_code')
    ->provinceField('province_code')
    ->capField('postal_code')
    ->required()
```

### 2. StudioSelector Component (Semplificato)

**Percorso**: `laravel/Modules/UI/resources/views/components/ui/studio-selector.blade.php`

#### Descrizione
Componente Blade per la selezione di studi odontoiatrici tramite pulsanti radio-style che popolano un TextInput.

#### Caratteristiche
- ✅ **Pulsanti Radio-Style**: Selezione singola con visual feedback
- ✅ **Informazioni Compatte**: Nome, indirizzo, contatti essenziali
- ✅ **Empty States**: Gestione caso nessuno studio trovato
- ✅ **Integrazione Livewire**: wire:click automatico
- ✅ **Layout Responsive**: Ottimizzato mobile/desktop

#### Utilizzo Base

```blade
<x-ui::ui.studio-selector
    :studios="$studios"
    :selected-studio="$selectedStudioId"
    target-field="selected_studio"
/>
```

## Integrazione nel FindDoctorAndAppointmentWidget

### Step 1: Search Step (Aggiornato)

```php
protected function getSearchStepSchema(): array
{
    return [
        LocationSelector::make()
            ->regionField('region')
            ->provinceField('province')
            ->capField('cap')
            ->required()
            ->searchable()
    ];
}
```

### Step 2: Studio Step (Semplificato)

```php
protected function getStudioStepSchema(): array
{
    return [
        // Titolo step
        View::make('<nome progetto>::filament.widgets.studio-step-header')
            ->viewData([
                'studiosCount' => $this->getStudiosCount(),
                'geographicArea' => $this->getGeographicAreaName(),
            ])
            ->visible(fn (): bool => $this->hasValidGeographicSelection()),

        // Pulsanti selezione studio
        View::make('<nome progetto>::filament.widgets.studio-selector')
            ->viewData([
                'studios' => $this->getStudiosForSelectedArea(),
                'selectedStudio' => $this->data['selected_studio'] ?? null,
            ])
            ->visible(fn (): bool => $this->hasValidGeographicSelection()),

        // TextInput per mostrare studio selezionato
        TextInput::make('selected_studio_name')
            ->label(__('<nome progetto>::widgets.find_doctor.fields.selected_studio.label'))
            ->placeholder(__('<nome progetto>::widgets.find_doctor.fields.selected_studio.placeholder'))
            ->readonly()
            ->visible(fn (): bool => !empty($this->data['selected_studio']))
            ->suffixIcon('heroicon-o-check-circle')
            ->suffixIconColor('success'),

        // Hidden field per memorizzare ID studio
        Hidden::make('selected_studio'),
    ];
}
```

### Azione Livewire Semplificata

```php
/**
 * Azione Livewire per selezione studio (popola TextInput)
 */
public function selectStudio(int $studioId): void
{
    $studio = Studio::find($studioId);

    if (!$studio || !$studio->active) {
        $this->addError('selected_studio', 'Studio non disponibile');
        return;
    }

    // Aggiorna i dati del form
    $this->data['selected_studio'] = $studioId;
    $this->data['selected_studio_name'] = $studio->name;

    // Notifica il cambio di stato
    $this->dispatch('studio-selected', studioId: $studioId, studioName: $studio->name);
}
```

## Flusso UX Semplificato

### 1. **Step Selezione Area**
- Utente seleziona Regione → Provincia → CAP
- Live updates automatici tra i campi
- Validazione cascata

### 2. **Step Selezione Studio**
- Visualizzazione pulsanti per ogni studio nell'area
- Click su pulsante = selezione studio
- Visual feedback immediato (radio indicator + colori)
- TextInput readonly mostra studio selezionato

### 3. **Vantaggi Approccio Semplificato**
- ✅ **UX Intuitiva**: Pattern radio button familiare
- ✅ **Performance**: Meno componenti complessi
- ✅ **Manutenibilità**: Logica più semplice
- ✅ **Accessibilità**: Supporto keyboard navigation
- ✅ **Mobile Friendly**: Touch target ottimizzati

## Performance e Ottimizzazioni

### Caching Strategy
```php
// Cache risultati studio per area
protected function getStudiosForSelectedArea(): Collection
{
    $cacheKey = "studios_area_{$this->data['region']}_{$this->data['province']}_{$this->data['cap']}";

    return cache()->remember($cacheKey, 300, function () {
        return Studio::query()
            ->active()
            ->with(['addresses'])
            ->whereHas('addresses', function ($query) {
                $query->where('region_code', $this->data['region'])
                      ->where('province_code', $this->data['province'])
                      ->where('postal_code', $this->data['cap']);
            })
            ->limit(10)
            ->get();
    });
}
```

## Testing

### Test Funzionale Semplificato
```php
class FindDoctorWidgetStep2Test extends TestCase
{
    /** @test */
    public function clicking_studio_button_populates_textinput()
    {
        $studio = Studio::factory()->create(['name' => 'Studio Test']);

        $widget = Livewire::test(FindDoctorAndAppointmentWidget::class)
            ->set('data.region', '12')
            ->set('data.province', 'RM')
            ->set('data.cap', '00042')
            ->call('selectStudio', $studio->id);

        $widget->assertSet('data.selected_studio', $studio->id)
               ->assertSet('data.selected_studio_name', 'Studio Test');
    }
}
```

## Migration da Approccio Complesso

### Prima (Complesso)
- StudioCard con molte informazioni
- Azioni multiple (Prenota, Dettagli, Contatti)
- Layout complesso responsive

### Dopo (Semplificato)
- Pulsanti radio-style semplici
- Informazioni essenziali (nome, indirizzo)
- Un'azione sola: selezione studio
- TextInput readonly per conferma

## Best Practices

### 1. **Semplicità Prima di Tutto**
- Componenti focalizzati su un singolo scopo
- UX patterns familiari (radio buttons)
- Meno stato da gestire

### 2. **Performance**
- Componenti Blade leggeri
- Cache appropriato per query
- Lazy loading quando possibile

### 3. **Accessibilità**
- Supporto keyboard navigation
- ARIA labels appropriati
- Contrasti colori sufficienti
- Touch targets ottimizzati

---
**Creato**: 26 Giugno 2025
**Versione**: 2.0 - Semplificato
**Stato**: Implementation Ready
**Approccio**: Pulsanti + TextInput (semplice e diretto)
# Componenti Filament per Location e Studio Selection

## Overview

Questi componenti Filament sono stati creati per supportare la selezione geografica e la gestione degli studi odontoiatrici nel widget `FindDoctorAndAppointmentWidget` del modulo <nome progetto>.
Questi componenti Filament sono stati creati per supportare la selezione geografica e la gestione degli studi odontoiatrici nel widget `FindDoctorAndAppointmentWidget` del modulo <nome progetto>.
Questi componenti Filament sono stati creati per supportare la selezione geografica e la gestione degli studi odontoiatrici nel widget `FindDoctorAndAppointmentWidget` del modulo <nome progetto>.

## Componenti Implementati

### 1. LocationSelector Component

**Percorso**: `Modules/Geo/app/Filament/Forms/Components/LocationSelector.php` (modulo Geo, non UI)

#### Descrizione
Componente Filament per la selezione gerarchica di Regione → Provincia → CAP con aggiornamenti live e integrazione con il modulo Geo.

#### Caratteristiche
- ✅ **Selezione Gerarchica**: Regione → Provincia → CAP
- ✅ **Live Updates**: I campi si aggiornano automaticamente
- ✅ **Integrazione Geo**: Utilizza i modelli del modulo Geo
- ✅ **Validazione Cascata**: I campi dipendenti si validano automaticamente
- ✅ **Personalizzazione**: Campi field names configurabili

#### Utilizzo Base

```php
use Modules\Geo\Filament\Forms\Components\LocationSelector;

// Utilizzo semplice
LocationSelector::make()
    ->required()

// Utilizzo con field names personalizzati
LocationSelector::make()
    ->regionField('region_code')
    ->provinceField('province_code')
    ->capField('postal_code')
    ->required()
```

### 2. StudioSelector Component (Semplificato)

**Percorso**: `laravel/Modules/UI/resources/views/components/ui/studio-selector.blade.php`

#### Descrizione
Componente Blade per la selezione di studi odontoiatrici tramite pulsanti radio-style che popolano un TextInput.

#### Caratteristiche
- ✅ **Pulsanti Radio-Style**: Selezione singola con visual feedback
- ✅ **Informazioni Compatte**: Nome, indirizzo, contatti essenziali
- ✅ **Empty States**: Gestione caso nessuno studio trovato
- ✅ **Integrazione Livewire**: wire:click automatico
- ✅ **Layout Responsive**: Ottimizzato mobile/desktop

#### Utilizzo Base

```blade
<x-ui::ui.studio-selector
    :studios="$studios"
    :selected-studio="$selectedStudioId"
    target-field="selected_studio"
/>
```

## Integrazione nel FindDoctorAndAppointmentWidget

### Step 1: Search Step (Aggiornato)

```php
protected function getSearchStepSchema(): array
{
    return [
        LocationSelector::make()
            ->regionField('region')
            ->provinceField('province')
            ->capField('cap')
            ->required()
            ->searchable()
    ];
}
```

### Step 2: Studio Step (Semplificato)

```php
protected function getStudioStepSchema(): array
{
    return [
        // Titolo step
        View::make('<nome progetto>::filament.widgets.studio-step-header')
        View::make('<nome progetto>::filament.widgets.studio-step-header')
        View::make('<nome progetto>::filament.widgets.studio-step-header')
            ->viewData([
                'studiosCount' => $this->getStudiosCount(),
                'geographicArea' => $this->getGeographicAreaName(),
            ])
            ->visible(fn (): bool => $this->hasValidGeographicSelection()),

        // Pulsanti selezione studio
        View::make('<nome progetto>::filament.widgets.studio-selector')
        View::make('<nome progetto>::filament.widgets.studio-selector')
        View::make('<nome progetto>::filament.widgets.studio-selector')
            ->viewData([
                'studios' => $this->getStudiosForSelectedArea(),
                'selectedStudio' => $this->data['selected_studio'] ?? null,
            ])
            ->visible(fn (): bool => $this->hasValidGeographicSelection()),

        // TextInput per mostrare studio selezionato
        TextInput::make('selected_studio_name')
            ->label(__('<nome progetto>::widgets.find_doctor.fields.selected_studio.label'))
            ->placeholder(__('<nome progetto>::widgets.find_doctor.fields.selected_studio.placeholder'))
            ->label(__('<nome progetto>::widgets.find_doctor.fields.selected_studio.label'))
            ->placeholder(__('<nome progetto>::widgets.find_doctor.fields.selected_studio.placeholder'))
            ->label(__('<nome progetto>::widgets.find_doctor.fields.selected_studio.label'))
            ->placeholder(__('<nome progetto>::widgets.find_doctor.fields.selected_studio.placeholder'))
            ->readonly()
            ->visible(fn (): bool => !empty($this->data['selected_studio']))
            ->suffixIcon('heroicon-o-check-circle')
            ->suffixIconColor('success'),

        // Hidden field per memorizzare ID studio
        Hidden::make('selected_studio'),
    ];
}
```

### Azione Livewire Semplificata

```php
/**
 * Azione Livewire per selezione studio (popola TextInput)
 */
public function selectStudio(int $studioId): void
{
    $studio = Studio::find($studioId);

    if (!$studio || !$studio->active) {
        $this->addError('selected_studio', 'Studio non disponibile');
        return;
    }

    // Aggiorna i dati del form
    $this->data['selected_studio'] = $studioId;
    $this->data['selected_studio_name'] = $studio->name;

    // Notifica il cambio di stato
    $this->dispatch('studio-selected', studioId: $studioId, studioName: $studio->name);
}
```

## Flusso UX Semplificato

### 1. **Step Selezione Area**
- Utente seleziona Regione → Provincia → CAP
- Live updates automatici tra i campi
- Validazione cascata

### 2. **Step Selezione Studio**
- Visualizzazione pulsanti per ogni studio nell'area
- Click su pulsante = selezione studio
- Visual feedback immediato (radio indicator + colori)
- TextInput readonly mostra studio selezionato

### 3. **Vantaggi Approccio Semplificato**
- ✅ **UX Intuitiva**: Pattern radio button familiare
- ✅ **Performance**: Meno componenti complessi
- ✅ **Manutenibilità**: Logica più semplice
- ✅ **Accessibilità**: Supporto keyboard navigation
- ✅ **Mobile Friendly**: Touch target ottimizzati

## Performance e Ottimizzazioni

### Caching Strategy
```php
// Cache risultati studio per area
protected function getStudiosForSelectedArea(): Collection
{
    $cacheKey = "studios_area_{$this->data['region']}_{$this->data['province']}_{$this->data['cap']}";

    return cache()->remember($cacheKey, 300, function () {
        return Studio::query()
            ->active()
            ->with(['addresses'])
            ->whereHas('addresses', function ($query) {
                $query->where('region_code', $this->data['region'])
                      ->where('province_code', $this->data['province'])
                      ->where('postal_code', $this->data['cap']);
            })
            ->limit(10)
            ->get();
    });
}
```

## Testing

### Test Funzionale Semplificato
```php
class FindDoctorWidgetStep2Test extends TestCase
{
    /** @test */
    public function clicking_studio_button_populates_textinput()
    {
        $studio = Studio::factory()->create(['name' => 'Studio Test']);

        $widget = Livewire::test(FindDoctorAndAppointmentWidget::class)
            ->set('data.region', '12')
            ->set('data.province', 'RM')
            ->set('data.cap', '00042')
            ->call('selectStudio', $studio->id);

        $widget->assertSet('data.selected_studio', $studio->id)
               ->assertSet('data.selected_studio_name', 'Studio Test');
    }
}
```

## Migration da Approccio Complesso

### Prima (Complesso)
- StudioCard con molte informazioni
- Azioni multiple (Prenota, Dettagli, Contatti)
- Layout complesso responsive

### Dopo (Semplificato)
- Pulsanti radio-style semplici
- Informazioni essenziali (nome, indirizzo)
- Un'azione sola: selezione studio
- TextInput readonly per conferma

## Best Practices

### 1. **Semplicità Prima di Tutto**
- Componenti focalizzati su un singolo scopo
- UX patterns familiari (radio buttons)
- Meno stato da gestire

### 2. **Performance**
- Componenti Blade leggeri
- Cache appropriato per query
- Lazy loading quando possibile

### 3. **Accessibilità**
- Supporto keyboard navigation
- ARIA labels appropriati
- Contrasti colori sufficienti
- Touch targets ottimizzati

---

**Creato**: 26 Giugno 2025
**Versione**: 2.0 - Semplificato
**Stato**: Implementation Ready
**Approccio**: Pulsanti + TextInput (semplice e diretto)


<a id="filament-components-usage-9a7bb8363b"></a>

## filament components usage

Fonte `filament-components-usage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament components usage"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament components usage"
issues: []
discussions: []
status: draft
~~~

</details>

# Utilizzo dei Componenti Filament

## Collegamenti correlati
- [README modulo UI](/laravel/modules/ui/docs/readme.md)
- [Architettura Modulare](/docs/architettura-modulare.md)
- [Percorsi e Asset](/laravel/modules/ui/docs/paths_and_assets.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive l'utilizzo corretto dei componenti Filament , con particolare attenzione alle icone, avatar e altri elementi UI comuni.

## Struttura dei Componenti Filament

Filament fornisce un ricco set di componenti Blade che possono essere utilizzati in tutta l'applicazione. Questi componenti sono accessibili tramite il prefisso `x-filament::`.

### Componenti Principali

| Componente | Descrizione | Esempio di Utilizzo |
|------------|-------------|---------------------|
| `x-filament::avatar` | Avatar utente | `<x-filament::avatar :src="$user->profile_photo_url" :alt="$user->name" size="md" />` |
| `x-filament::icon` | Icone Heroicon | `<x-filament::icon name="heroicon-o-user" class="h-6 w-6" />` |
| `x-filament::button` | Pulsanti | `<x-filament::button>Clicca qui</x-filament::button>` |
| `x-filament::dropdown` | Menu a discesa | `<x-filament::dropdown>...</x-filament::dropdown>` |
| `x-filament::card` | Card contenitore | `<x-filament::card>Contenuto</x-filament::card>` |

## Utilizzo delle Icone

Filament utilizza le icone [Heroicons](https://heroicons.com/) che sono accessibili tramite il componente `x-filament::icon`. Le icone sono disponibili in stile outline (`heroicon-o-*`) e solid (`heroicon-s-*`).

### Esempi di Utilizzo delle Icone

```blade
<x-filament::icon
    name="heroicon-o-user"
    class="h-6 w-6 text-gray-500"
/>

<x-filament::icon
    name="heroicon-o-home"
    class="h-5 w-5 text-primary-600"
/>

<x-filament::icon
    name="heroicon-s-check"
    class="h-4 w-4 text-success-500"
/>
```

### Icone Comuni

| Nome | Descrizione |
|------|-------------|
| `heroicon-o-user` | Utente (outline) |
| `heroicon-o-user-circle` | Utente circolare (outline) |
| `heroicon-o-home` | Casa (outline) |
| `heroicon-o-cog` | Impostazioni (outline) |
| `heroicon-o-logout` | Logout (outline) |
| `heroicon-o-x-mark` | X/Chiudi (outline) |
| `heroicon-o-bars-3` | Menu hamburger (outline) |
| `heroicon-o-bell` | Notifica (outline) |
| `heroicon-o-envelope` | Email (outline) |
| `heroicon-o-globe-alt` | Globo/Lingua (outline) |

## Utilizzo degli Avatar

Filament fornisce un componente `x-filament::avatar` che può essere utilizzato per visualizzare gli avatar degli utenti.

### Esempio di Utilizzo degli Avatar

```blade
<x-filament::avatar
    :src="$user->profile_photo_url"
    :alt="$user->name"
    size="md"
    class="bg-gray-200 dark:bg-gray-700"
/>
```

### Dimensioni degli Avatar

| Dimensione | Valore |
|------------|--------|
| Extra Small | `xs` |
| Small | `sm` |
| Medium | `md` |
| Large | `lg` |
| Extra Large | `xl` |

## Utilizzo dei Pulsanti

Filament fornisce un componente `x-filament::button` che può essere utilizzato per creare pulsanti con stili coerenti.

### Esempio di Utilizzo dei Pulsanti

```blade
<x-filament::button>
    Pulsante Primario
</x-filament::button>

<x-filament::button color="secondary">
    Pulsante Secondario
</x-filament::button>

<x-filament::button color="danger" size="sm">
    Pulsante Piccolo Pericoloso
</x-filament::button>
```

### Colori dei Pulsanti

| Colore | Descrizione |
|--------|-------------|
| `primary` | Colore primario (default) |
| `secondary` | Colore secondario |
| `success` | Verde/Successo |
| `warning` | Giallo/Avviso |
| `danger` | Rosso/Pericolo |
| `gray` | Grigio/Neutro |

## Utilizzo dei Dropdown

Filament fornisce un componente `x-filament::dropdown` che può essere utilizzato per creare menu a discesa.

### Esempio di Utilizzo dei Dropdown

```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <x-filament::button>
            Apri Menu
        </x-filament::button>
    </x-slot>

    <x-filament::dropdown.item wire:click="action">
        Azione 1
    </x-filament::dropdown.item>

    <x-filament::dropdown.item href="#">
        Azione 2
    </x-filament::dropdown.item>
</x-filament::dropdown>
```

## Best Practices

1. **SEMPRE utilizzare i componenti Filament** quando disponibili invece di creare componenti personalizzati
2. **SEMPRE utilizzare il prefisso corretto** `x-filament::` per accedere ai componenti Filament
3. **MAI modificare direttamente i componenti Filament**, ma estenderli se necessario
4. **SEMPRE consultare la documentazione ufficiale** di Filament per le ultime funzionalità e best practices
5. **SEMPRE utilizzare le classi Tailwind** fornite da Filament per mantenere la coerenza visiva
6. **SEMPRE verificare il percorso corretto** dei componenti e degli asset

## Errori Comuni

1. **Utilizzo del prefisso errato**: Utilizzare `x-ui-icon` invece di `x-filament::icon`
2. **Percorso errato del provider**: Utilizzare `/var/www/html/Quaeris/laravel/Modules/UI/Providers/UIServiceProvider.php` invece di `/var/www/html/Quaeris/laravel/Modules/UI/app/Providers/UIServiceProvider.php`
3. **Creazione di componenti duplicati**: Creare componenti personalizzati che duplicano funzionalità già fornite da Filament
4. **Mancata verifica dei componenti esistenti**: Non controllare se un componente è già disponibile in Filament prima di crearne uno personalizzato

## Riferimenti

- [Documentazione Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)
- [Heroicons](https://heroicons.com/)
- [Tailwind CSS](https://tailwindcss.com/)
- [Laravel Blade](https://laravel.com/docs/10.x/blade)


<a id="filament-components-2eb98a4284"></a>

## filament components

Fonte `filament-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament components"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti Filament UI

## Collegamenti Bidirezionali

### Errori Comuni
- [Errori nei Componenti Filament](raccolta-interfaccia-parte-c.md#filament-components-errors-489a9e5045)
- [Best Practices UI](raccolta-conoscenza.md#best-practices-85c42c903f)
- [Implementazione Corretta](../../examples/correct-implementation.md)

### Componenti Specifici
- [FileUpload](raccolta-interfaccia.md#file-upload-85c2c28c00)
- [TextInput](./components/text-input.md)
- [Select](./components/select.md)

## Struttura della Documentazione

1. **Componenti Base**:
   - TextInput
   - Textarea
   - Select
   - Checkbox
   - Radio

2. **Componenti Avanzati**:
   - FileUpload
   - RichEditor
   - DatePicker
   - TimePicker

3. **Componenti di Layout**:
   - Section
   - Grid
   - Tabs
   - Wizard

## Best Practices

1. **Organizzazione**:
   - Documentare ogni componente in un file separato
   - Mantenere collegamenti bidirezionali aggiornati
   - Seguire le convenzioni di naming

2. **Contenuto**:
   - Includere esempi di codice
   - Documentare errori comuni
   - Fornire soluzioni alternative

3. **Manutenzione**:
   - Aggiornare regolarmente la documentazione
   - Verificare i collegamenti
   - Aggiungere nuovi componenti quando necessario

## Note Importanti

1. La documentazione dei componenti UI deve essere in `Modules/UI/docs/`
2. Mantenere collegamenti bidirezionali aggiornati
3. Seguire le convenzioni di naming del progetto
4. Aggiornare la documentazione quando vengono aggiunti nuovi componenti
## Collegamenti tra versioni di filament-components.md
* [filament-components.md](../../user/docs/best-practices/filament-components.md)
* [filament-components.md](../../cms/docs/best-practices/filament-components.md)
* [filament-components.md](../../cms/docs/filament-components.md)
* [filament-components.md](../../../../docs/rules/filament-components.md)
# Componenti Filament UI

## Collegamenti Bidirezionali

### Errori Comuni
- [Errori nei Componenti Filament](raccolta-interfaccia-parte-c.md#filament-components-errors-489a9e5045)
- [Best Practices UI](raccolta-conoscenza.md#best-practices-85c42c903f)
- [Implementazione Corretta](../../examples/correct-implementation.md)

### Componenti Specifici
- [FileUpload](raccolta-interfaccia.md#file-upload-85c2c28c00)
- [TextInput](./components/text-input.md)
- [Select](./components/select.md)

## Struttura della Documentazione

1. **Componenti Base**:
   - TextInput
   - Textarea
   - Select
   - Checkbox
   - Radio

2. **Componenti Avanzati**:
   - FileUpload
   - RichEditor
   - DatePicker
   - TimePicker

3. **Componenti di Layout**:
   - Section
   - Grid
   - Tabs
   - Wizard

## Best Practices

1. **Organizzazione**:
   - Documentare ogni componente in un file separato
   - Mantenere collegamenti bidirezionali aggiornati
   - Seguire le convenzioni di naming

2. **Contenuto**:
   - Includere esempi di codice
   - Documentare errori comuni
   - Fornire soluzioni alternative

3. **Manutenzione**:
   - Aggiornare regolarmente la documentazione
   - Verificare i collegamenti
   - Aggiungere nuovi componenti quando necessario

## Note Importanti

1. La documentazione dei componenti UI deve essere in `Modules/UI/project_docs/`
1. La documentazione dei componenti UI deve essere in `Modules/UI/project_docs/`
1. La documentazione dei componenti UI deve essere in `Modules/UI/project_docs/`
2. Mantenere collegamenti bidirezionali aggiornati
3. Seguire le convenzioni di naming del progetto
4. Aggiornare la documentazione quando vengono aggiunti nuovi componenti
## Collegamenti tra versioni di filament-components.md
* [filament-components.md](../../user/project_docs/best-practices/filament-components.md)
* [filament-components.md](../../cms/project_docs/best-practices/filament-components.md)
* [filament-components.md](../../cms/project_docs/filament-components.md)
* [filament-components.md](../../../../docs/project/rules/filament-components.md)


<a id="filament-dropdown-avatar-components-6f169098e8"></a>

## filament dropdown avatar components

Fonte `filament-dropdown-avatar-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament dropdown avatar components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament dropdown avatar components"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti Dropdown, Avatar e Loading Indicator di Filament

## Indice
- [Panoramica](#panoramica)
- [Componente Dropdown](#componente-dropdown)
- [Componente Avatar](#componente-avatar)
- [Componente Loading Indicator](#componente-loading-indicator)
- [Implementazione nel Dropdown Utente](#implementazione-nel-dropdown-utente)
- [Best Practices](#best-practices)

## Panoramica

Questo documento descrive l'utilizzo corretto dei componenti Blade nativi di Filament per dropdown, avatar e indicatori di caricamento . Questi componenti offrono un'interfaccia utente coerente e professionale, seguendo le convenzioni di design di Filament.

## Componente Dropdown

### Struttura Base

Il componente Dropdown di Filament è composto da tre parti principali:

1. **Trigger** - L'elemento che attiva l'apertura del dropdown
2. **List** - Il contenitore degli elementi del dropdown
3. **Item** - Gli elementi individuali all'interno del dropdown

```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <!-- Contenuto del trigger -->
    </x-slot>

    <!-- Elementi del dropdown -->
    <x-filament::dropdown.list>
        <x-filament::dropdown.item href="#" icon="heroicon-o-user">
            Profilo
        </x-filament::dropdown.item>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

### Posizionamento

È possibile controllare il posizionamento del dropdown rispetto al trigger:

```blade
<x-filament::dropdown placement="bottom-start">
    <!-- Contenuto -->
</x-filament::dropdown>
```

Opzioni di posizionamento:
- `top`
- `top-start`
- `top-end`
- `right`
- `right-start`
- `right-end`
- `bottom` (predefinito)
- `bottom-start`
- `bottom-end`
- `left`
- `left-start`
- `left-end`

### Larghezza

È possibile controllare la larghezza del dropdown:

```blade
<x-filament::dropdown width="xs">
    <!-- Contenuto -->
</x-filament::dropdown>
```

Opzioni di larghezza:
- `xs` - 20rem
- `sm` - 24rem
- `md` - 28rem
- `lg` - 32rem
- `xl` - 36rem
- `2xl` - 42rem
- `3xl` - 48rem
- `4xl` - 56rem
- `5xl` - 64rem
- `6xl` - 72rem
- `7xl` - 80rem
- `screen-sm` - 640px
- `screen-md` - 768px
- `screen-lg` - 1024px
- `screen-xl` - 1280px
- `screen-2xl` - 1536px

### Elementi con Icone

```blade
<x-filament::dropdown.item icon="heroicon-o-user">
    Profilo
</x-filament::dropdown.item>
```

### Elementi con Badge

```blade
<x-filament::dropdown.item>
    Notifiche

    <x-slot name="badge">
        3
    </x-slot>
</x-filament::dropdown.item>
```

### Elementi con Colore

```blade
<x-filament::dropdown.item icon="heroicon-o-trash" color="danger">
    Elimina
</x-filament::dropdown.item>
```

## Componente Avatar

### Utilizzo Base

```blade
<x-filament::avatar
    src="https://example.com/avatar.jpg"
    alt="John Doe"
/>
```

### Dimensioni

```blade
<x-filament::avatar
    src="https://example.com/avatar.jpg"
    alt="John Doe"
    size="md"
/>
```

Opzioni di dimensione:
- `xs` - 1.5rem (24px)
- `sm` - 2rem (32px)
- `md` (predefinito) - 2.5rem (40px)
- `lg` - 3rem (48px)
- `xl` - 4rem (64px)

### Arrotondamento

```blade
<x-filament::avatar
    src="https://example.com/avatar.jpg"
    alt="John Doe"
    circular
/>
```

### Avatar Generati Automaticamente

Se non viene fornito un URL dell'immagine, Filament genererà automaticamente un avatar basato sulle iniziali dell'utente:

```blade
<x-filament::avatar
    alt="John Doe"
/>
```

## Componente Loading Indicator

### Utilizzo Base

```blade
<x-filament::loading-indicator class="h-5 w-5" />
```

### Dimensioni

```blade
<x-filament::loading-indicator class="h-10 w-10" />
```

### Colori

```blade
<x-filament::loading-indicator class="h-5 w-5 text-primary-500" />
```

## Implementazione nel Dropdown Utente

Ecco un esempio completo di implementazione del dropdown utente utilizzando i componenti nativi di Filament:

```blade
<x-filament::dropdown placement="bottom-end" width="xs">
    <x-slot name="trigger">
        <button class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 focus:outline-none transition duration-150 ease-in-out">
            <x-filament::avatar
                :src="$user?->profile_photo_url"
                :alt="$user?->name"
                size="md"
                class="ring-2 ring-white ring-opacity-50 shadow-sm"
            />

            <div class="ml-1">
                <x-filament::icon
                    name="heroicon-o-chevron-down"
                    class="h-4 w-4"
                />
            </div>
        </button>
    </x-slot>

    <x-filament::dropdown.list>
        <div class="px-4 py-2 text-xs text-gray-400">
            {{ __('Manage Account') }}
        </div>

        <x-filament::dropdown.item href="{{ route('profile.show') }}" icon="heroicon-o-user">
            {{ __('Profile') }}
        </x-filament::dropdown.item>

        <x-filament::dropdown.item href="{{ route('profile.show') }}" icon="heroicon-o-cog-6-tooth">
            {{ __('Settings') }}
        </x-filament::dropdown.item>

        <x-filament::dropdown.separator />

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-filament::dropdown.item
                href="{{ route('logout') }}"
                icon="heroicon-o-arrow-right-on-rectangle"
                tag="button"
                type="submit"
            >
                {{ __('Log Out') }}
            </x-filament::dropdown.item>
        </form>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

## Best Practices

1. **Utilizzare sempre i componenti nativi di Filament** per mantenere la coerenza visiva
2. **Evitare di personalizzare eccessivamente i componenti** per mantenere l'esperienza utente coerente
3. **Utilizzare le proprietà fornite dai componenti** invece di aggiungere classi CSS personalizzate
4. **Seguire le convenzioni di Filament** per i nomi delle icone e i colori
5. **Utilizzare i componenti in modo semantico** (ad esempio, utilizzare il colore `danger` per le azioni distruttive)

## Risorse Utili

- [Documentazione Dropdown di Filament](https://filamentphp.com/docs/3.x/support/blade-components/dropdown)
- [Documentazione Avatar di Filament](https://filamentphp.com/docs/3.x/support/blade-components/avatar)
- [Documentazione Loading Indicator di Filament](https://filamentphp.com/docs/3.x/support/blade-components/loading-indicator)
- [Documentazione Icone di Filament](https://filamentphp.com/docs/3.x/support/icons)
# Componenti Dropdown, Avatar e Loading Indicator di Filament

## Indice
- [Panoramica](#panoramica)
- [Componente Dropdown](#componente-dropdown)
- [Componente Avatar](#componente-avatar)
- [Componente Loading Indicator](#componente-loading-indicator)
- [Implementazione nel Dropdown Utente](#implementazione-nel-dropdown-utente)
- [Best Practices](#best-practices)

## Panoramica

Questo documento descrive l'utilizzo corretto dei componenti Blade nativi di Filament per dropdown, avatar e indicatori di caricamento . Questi componenti offrono un'interfaccia utente coerente e professionale, seguendo le convenzioni di design di Filament.

## Componente Dropdown

### Struttura Base

Il componente Dropdown di Filament è composto da tre parti principali:

1. **Trigger** - L'elemento che attiva l'apertura del dropdown
2. **List** - Il contenitore degli elementi del dropdown
3. **Item** - Gli elementi individuali all'interno del dropdown

```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <!-- Contenuto del trigger -->
    </x-slot>

    <!-- Elementi del dropdown -->
    <x-filament::dropdown.list>
        <x-filament::dropdown.item href="#" icon="heroicon-o-user">
            Profilo
        </x-filament::dropdown.item>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

### Posizionamento

È possibile controllare il posizionamento del dropdown rispetto al trigger:

```blade
<x-filament::dropdown placement="bottom-start">
    <!-- Contenuto -->
</x-filament::dropdown>
```

Opzioni di posizionamento:
- `top`
- `top-start`
- `top-end`
- `right`
- `right-start`
- `right-end`
- `bottom` (predefinito)
- `bottom-start`
- `bottom-end`
- `left`
- `left-start`
- `left-end`

### Larghezza

È possibile controllare la larghezza del dropdown:

```blade
<x-filament::dropdown width="xs">
    <!-- Contenuto -->
</x-filament::dropdown>
```

Opzioni di larghezza:
- `xs` - 20rem
- `sm` - 24rem
- `md` - 28rem
- `lg` - 32rem
- `xl` - 36rem
- `2xl` - 42rem
- `3xl` - 48rem
- `4xl` - 56rem
- `5xl` - 64rem
- `6xl` - 72rem
- `7xl` - 80rem
- `screen-sm` - 640px
- `screen-md` - 768px
- `screen-lg` - 1024px
- `screen-xl` - 1280px
- `screen-2xl` - 1536px

### Elementi con Icone

```blade
<x-filament::dropdown.item icon="heroicon-o-user">
    Profilo
</x-filament::dropdown.item>
```

### Elementi con Badge

```blade
<x-filament::dropdown.item>
    Notifiche

    <x-slot name="badge">
        3
    </x-slot>
</x-filament::dropdown.item>
```

### Elementi con Colore

```blade
<x-filament::dropdown.item icon="heroicon-o-trash" color="danger">
    Elimina
</x-filament::dropdown.item>
```

## Componente Avatar

### Utilizzo Base

```blade
<x-filament::avatar
    src="https://example.com/avatar.jpg"
    alt="John Doe"
/>
```

### Dimensioni

```blade
<x-filament::avatar
    src="https://example.com/avatar.jpg"
    alt="John Doe"
    size="md"
/>
```

Opzioni di dimensione:
- `xs` - 1.5rem (24px)
- `sm` - 2rem (32px)
- `md` (predefinito) - 2.5rem (40px)
- `lg` - 3rem (48px)
- `xl` - 4rem (64px)

### Arrotondamento

```blade
<x-filament::avatar
    src="https://example.com/avatar.jpg"
    alt="John Doe"
    circular
/>
```

### Avatar Generati Automaticamente

Se non viene fornito un URL dell'immagine, Filament genererà automaticamente un avatar basato sulle iniziali dell'utente:

```blade
<x-filament::avatar
    alt="John Doe"
/>
```

## Componente Loading Indicator

### Utilizzo Base

```blade
<x-filament::loading-indicator class="h-5 w-5" />
```

### Dimensioni

```blade
<x-filament::loading-indicator class="h-10 w-10" />
```

### Colori

```blade
<x-filament::loading-indicator class="h-5 w-5 text-primary-500" />
```

## Implementazione nel Dropdown Utente

Ecco un esempio completo di implementazione del dropdown utente utilizzando i componenti nativi di Filament:

```blade
<x-filament::dropdown placement="bottom-end" width="xs">
    <x-slot name="trigger">
        <button class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 focus:outline-none transition duration-150 ease-in-out">
            <x-filament::avatar
                :src="$user?->profile_photo_url"
                :alt="$user?->name"
                size="md"
                class="ring-2 ring-white ring-opacity-50 shadow-sm"
            />

            <div class="ml-1">
                <x-filament::icon
                    name="heroicon-o-chevron-down"
                    class="h-4 w-4"
                />
            </div>
        </button>
    </x-slot>

    <x-filament::dropdown.list>
        <div class="px-4 py-2 text-xs text-gray-400">
            {{ __('Manage Account') }}
        </div>

        <x-filament::dropdown.item href="{{ route('profile.show') }}" icon="heroicon-o-user">
            {{ __('Profile') }}
        </x-filament::dropdown.item>

        <x-filament::dropdown.item href="{{ route('profile.show') }}" icon="heroicon-o-cog-6-tooth">
            {{ __('Settings') }}
        </x-filament::dropdown.item>

        <x-filament::dropdown.separator />

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-filament::dropdown.item
                href="{{ route('logout') }}"
                icon="heroicon-o-arrow-right-on-rectangle"
                tag="button"
                type="submit"
            >
                {{ __('Log Out') }}
            </x-filament::dropdown.item>
        </form>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

## Best Practices

1. **Utilizzare sempre i componenti nativi di Filament** per mantenere la coerenza visiva
2. **Evitare di personalizzare eccessivamente i componenti** per mantenere l'esperienza utente coerente
3. **Utilizzare le proprietà fornite dai componenti** invece di aggiungere classi CSS personalizzate
4. **Seguire le convenzioni di Filament** per i nomi delle icone e i colori
5. **Utilizzare i componenti in modo semantico** (ad esempio, utilizzare il colore `danger` per le azioni distruttive)

## Risorse Utili

- [Documentazione Dropdown di Filament](https://filamentphp.com/docs/3.x/support/blade-components/dropdown)
- [Documentazione Avatar di Filament](https://filamentphp.com/docs/3.x/support/blade-components/avatar)
- [Documentazione Loading Indicator di Filament](https://filamentphp.com/docs/3.x/support/blade-components/loading-indicator)
- [Documentazione Icone di Filament](https://filamentphp.com/docs/3.x/support/icons)


<a id="filament-dropdown-avatar-usage-d0c80abd60"></a>

## filament dropdown avatar usage

Fonte `filament-dropdown-avatar-usage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament dropdown avatar usage"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament dropdown avatar usage"
issues: []
discussions: []
status: draft
~~~

</details>

# Utilizzo dei Componenti Filament Dropdown e Avatar

## Collegamenti correlati
- [README modulo UI](/laravel/modules/ui/docs/readme.md)
- [Utilizzo Componenti Filament](/laravel/modules/ui/docs/filament_components_usage.md)
- [Architettura Modulare](/docs/architettura-modulare.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive l'implementazione e l'utilizzo dei componenti dropdown e avatar di Filament , con particolare attenzione alla gestione degli utenti e alle azioni correlate.

## Componente Avatar

Il componente `x-filament::avatar` è utilizzato per visualizzare l'immagine del profilo dell'utente. Questo componente accetta diverse proprietà per personalizzare l'aspetto dell'avatar.

### Esempio di Utilizzo dell'Avatar

```blade
<x-filament::avatar
    :src="$user?->profile_photo_url"
    :alt="$user?->name"
    size="md"
    class="ring-2 ring-white ring-opacity-50 shadow-sm"
/>
```

### Proprietà dell'Avatar

| Proprietà | Descrizione | Valori possibili |
|-----------|-------------|------------------|
| `src` | URL dell'immagine | Stringa URL |
| `alt` | Testo alternativo | Stringa |
| `size` | Dimensione dell'avatar | `xs`, `sm`, `md`, `lg`, `xl` |
| `class` | Classi CSS aggiuntive | Stringa di classi CSS |

## Dropdown Utente con Alpine.js

, il dropdown utente è implementato utilizzando Alpine.js per la gestione degli stati e delle transizioni. Questo approccio è preferito rispetto all'utilizzo diretto di `x-filament::dropdown` quando si necessita di maggiore controllo sull'interattività e sull'aspetto del dropdown.

### Gestione degli Utenti Autenticati e Non Autenticati

Il componente user-dropdown gestisce sia gli utenti autenticati che quelli non autenticati:

- Per gli utenti autenticati, mostra un dropdown con avatar e opzioni come profilo, impostazioni e logout
- Per gli utenti non autenticati, mostra i link di login e registrazione

Questo comportamento è implementato utilizzando la condizione `@if(auth()->check())` che verifica se l'utente è autenticato.

### Esempio di Implementazione del Dropdown Utente

```blade
@props([
    'user' => null,
])
{{ ... }}
@props([
    'user' => null,
])

@php
    $user = $user ?? auth()->user();
    $locale = LaravelLocalization::getCurrentLocale();
    $isLoggedIn = auth()->check();
@endphp

@if($isLoggedIn)
    {{-- Dropdown per utente loggato --}}
    <div class="relative" x-data="{ open: false }" @click.away="open = false">
        <button
            @click="open = ! open"
            class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 focus:outline-none transition duration-150 ease-in-out"
        >
            <div>
                <x-filament::avatar
                    :src="$user?->profile_photo_url"
                    :alt="$user?->name"
                    size="md"
{{ ... }}
                    name="heroicon-o-chevron-down"
                    class="h-4 w-4"
                />
            </div>
        </button>

        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="transform opacity-0 scale-95"
            x-transition:enter-end="transform opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="transform opacity-100 scale-100"
            x-transition:leave-end="transform opacity-0 scale-95"
            class="absolute z-50 mt-2 w-48 rounded-md shadow-lg origin-top-right right-0"
            style="display: none;"
        >
            <div class="rounded-md ring-1 ring-black ring-opacity-5 py-1 bg-white dark:bg-gray-800">
                <!-- Account Management -->
                <div class="block px-4 py-2 text-xs text-gray-400">
                    {{ __('auth.user_dropdown.manage_account') }}
                </div>

                <a href="/{{ $locale }}/profile" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-700 transition duration-150 ease-in-out">
                    <div class="flex items-center">
                        <x-filament::icon
                            name="heroicon-o-user"
                            class="mr-3 h-5 w-5 text-gray-400 dark:text-gray-500"
                        />
                        <span>{{ __('auth.user_dropdown.profile') }}</span>
                    </div>
                </a>

                <a href="/{{ $locale }}/settings" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-700 transition duration-150 ease-in-out">
                    <div class="flex items-center">
                        <x-filament::icon
                            name="heroicon-o-cog-6-tooth"
                            class="mr-3 h-5 w-5 text-gray-400 dark:text-gray-500"
                        />
                        <span>{{ __('auth.user_dropdown.settings') }}</span>
                    </div>
                </a>

                <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>

                <!-- Authentication -->
                <form method="POST" action="/{{ $locale }}/auth/logout">
                    @csrf
                    <button type="submit" class="w-full text-left block px-4 py-2 text-red-600 dark:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-700 transition duration-150 ease-in-out">
                        <div class="flex items-center">
                            <x-filament::icon
                                name="heroicon-o-arrow-right-on-rectangle"
                                class="mr-3 h-5 w-5 text-red-500 dark:text-red-400"
                            />
                            <span>{{ __('auth.user_dropdown.logout') }}</span>
                        </div>
                    </button>
                </form>
            </div>
        </div>
    </div>
@else
    {{-- Link di login/register per utente non loggato --}}
    <div class="flex items-center space-x-4">
        <a href="/{{ $locale }}/auth/login" class="text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 transition duration-150 ease-in-out">
            {{ __('auth.login.title') }}
        </a>
        <a href="/{{ $locale }}/auth/register" class="text-sm font-medium text-primary-600 hover:text-primary-700 dark:text-primary-500 dark:hover:text-primary-400 transition duration-150 ease-in-out">
            {{ __('auth.register.title') }}
        </a>
    </div>
@endif
```

## Pagine Volt e Folio

Quando si utilizzano Volt e Folio insieme, è importante seguire alcune regole specifiche per evitare errori.

### Struttura Corretta di una Pagina Volt in Folio

```blade
@php
declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use function Laravel\Folio\{middleware, name};
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

middleware(['auth']);
name('page-name');
@endphp

@volt
<?php
use Illuminate\Support\Facades\Auth;

$this->layout('layouts.main', [
    'title' => __('page.title')
]);

$this->mount(function () {
    // Logica di inizializzazione
});

// Altre funzioni Volt
?>

<!-- Contenuto HTML della pagina -->
<div class="container">
    <!-- Contenuto della pagina -->
</div>
@endvolt
```

### Regole Importanti per Volt e Folio

1. **Direttiva @volt obbligatoria**: Quando si utilizzano componenti Volt anonimi in pagine Folio, la direttiva `@volt` è obbligatoria
2. **Layout tramite $this->layout()**: Utilizzare `$this->layout()` invece di wrappare il contenuto in un componente layout
3. **Mount tramite $this->mount()**: Utilizzare `$this->mount()` per la logica di inizializzazione
4. **Separazione delle direttive PHP**: Utilizzare `@php` per le direttive Folio e `<?php` all'interno di `@volt` per la logica Volt

## Gestione delle Traduzioni

Le traduzioni per il dropdown utente sono definite nei file di traduzione di Laravel sotto il namespace `auth.user_dropdown`. È importante seguire lo standard di  per le traduzioni, utilizzando sempre le chiavi di traduzione appropriate e mantenendo la coerenza tra le diverse lingue.
Le traduzioni per il dropdown utente sono definite nei file di traduzione di Laravel sotto il namespace `auth.user_dropdown`. È importante seguire lo standard di <nome progetto> per le traduzioni, utilizzando sempre le chiavi di traduzione appropriate e mantenendo la coerenza tra le diverse lingue.
Le traduzioni per il dropdown utente sono definite nei file di traduzione di Laravel sotto il namespace `auth.user_dropdown`. È importante seguire lo standard di  per le traduzioni, utilizzando sempre le chiavi di traduzione appropriate e mantenendo la coerenza tra le diverse lingue.
Le traduzioni per il dropdown utente sono definite nei file di traduzione di Laravel sotto il namespace `auth.user_dropdown`. È importante seguire lo standard di <nome progetto> per le traduzioni, utilizzando sempre le chiavi di traduzione appropriate e mantenendo la coerenza tra le diverse lingue.
Le traduzioni per il dropdown utente sono definite nei file di traduzione di Laravel sotto il namespace `auth.user_dropdown`. È importante seguire lo standard di  per le traduzioni, utilizzando sempre le chiavi di traduzione appropriate e mantenendo la coerenza tra le diverse lingue.
Le traduzioni per il dropdown utente sono definite nei file di traduzione di Laravel sotto il namespace `auth.user_dropdown`. È importante seguire lo standard di <nome progetto> per le traduzioni, utilizzando sempre le chiavi di traduzione appropriate e mantenendo la coerenza tra le diverse lingue.

### Struttura delle Traduzioni

```php
// /laravel/Modules/Lang/lang/it/auth.php

// Traduzioni per il dropdown utente
'user_dropdown' => [
    'manage_account' => 'Gestisci Account',
    'profile' => 'Profilo',
    'settings' => 'Impostazioni',
    'logout' => 'Disconnetti',
],

// Traduzioni per login/register utilizzate anche nel dropdown
'login' => [
    'title' => 'Accedi al tuo account',
    // ...
    'link' => 'Accedi',  // Utilizzato nel dropdown utente
],

'register' => [
    'title' => 'Crea un nuovo account',
    // ...
    'link' => 'Registrati',  // Utilizzato nel dropdown utente
],
```

### Utilizzo delle Traduzioni nel Componente

```blade
<!-- Per utenti autenticati -->
<span>{{ __('auth.user_dropdown.profile') }}</span>

<!-- Per utenti non autenticati -->
<a href="/{{ $locale }}/auth/login">
    {{ __('auth.login.link') }}
</a>
```

### Convenzioni di Naming

Seguire queste convenzioni per le chiavi di traduzione:

1. Utilizzare il namespace appropriato (`auth.user_dropdown` per il dropdown utente)
2. Utilizzare nomi descrittivi e coerenti per le chiavi
3. Utilizzare snake_case per le chiavi di traduzione
4. Mantenere la coerenza tra le diverse lingue

## Best Practices

1. **Utilizzare sempre la localizzazione per i testi**: Utilizzare `{{ __('auth.user_dropdown.profile') }}` invece di `{{ __('Profile') }}`
2. **Gestire sia gli utenti loggati che non loggati**: Utilizzare `@if(auth()->check())` per mostrare contenuti diversi in base allo stato di autenticazione
3. **Utilizzare Alpine.js per l'interattività**: Utilizzare `x-data`, `x-show`, `@click` e altre direttive Alpine per gestire l'interattività del dropdown
4. **Includere la localizzazione negli URL**: Utilizzare `LaravelLocalization::getCurrentLocale()` per includere la lingua corrente negli URL
5. **Utilizzare gli attributi nullable**: Utilizzare `$user?->profile_photo_url` invece di `$user->profile_photo_url` per evitare errori se l'utente è null
6. **Evitare componenti non disponibili**: Non utilizzare componenti che non sono disponibili in Filament come `x-filament::dropdown.list.separator` o `filament::layouts.card`
7. **Utilizzare percorsi assoluti con localizzazione**: Utilizzare `/{{ $locale }}/profile` invece di route named come `{{ route('profile.show') }}` a meno che non siano esplicitamente definite

## Errori Comuni da Evitare

1. **Utilizzo di componenti non esistenti**: `x-filament::dropdown.list.separator` non esiste, utilizzare `<div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>` invece
2. **Riferimento a route non definite**: Utilizzare percorsi assoluti con la lingua corrente, ad esempio `/{{ $locale }}/profile` invece di `{{ route('profile.show') }}`
3. **Utilizzo di componenti layout non disponibili**: `filament::layouts.card` non esiste, utilizzare componenti disponibili o creare un componente personalizzato
4. **Mancata gestione degli utenti non autenticati**: Non mostrare il dropdown utente se l'utente non è autenticato
5. **Mancata inclusione della localizzazione negli URL**: Includere sempre la lingua corrente negli URL per supportare il multilinguismo
6. **Mancanza della direttiva @volt**: Quando si utilizzano componenti Volt anonimi in pagine Folio, la direttiva `@volt` è obbligatoria
7. **Utilizzo di layout nidificati**: Non utilizzare `<x-layouts.main>` all'interno di una pagina Volt, utilizzare invece `$this->layout('layouts.main')`

## Riferimenti

- [Documentazione Filament - Avatar](https://filamentphp.com/docs/3.x/support/blade-components/avatar)
- [Documentazione Filament - Dropdown](https://filamentphp.com/docs/3.x/support/blade-components/dropdown)
- [Documentazione Filament - Loading Indicator](https://filamentphp.com/docs/3.x/support/blade-components/loading-indicator)
- [Heroicons](https://heroicons.com/)
- [Tailwind CSS](https://tailwindcss.com/)
# Utilizzo dei Componenti Filament Dropdown e Avatar

## Collegamenti correlati
- [README modulo UI](/laravel/modules/ui/docs/readme.md)
- [Utilizzo Componenti Filament](/laravel/modules/ui/docs/filament_components_usage.md)
- [Architettura Modulare](/docs/architettura-modulare.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive l'implementazione e l'utilizzo dei componenti dropdown e avatar di Filament , con particolare attenzione alla gestione degli utenti e alle azioni correlate.

## Componente Avatar

Il componente `x-filament::avatar` è utilizzato per visualizzare l'immagine del profilo dell'utente. Questo componente accetta diverse proprietà per personalizzare l'aspetto dell'avatar.

### Esempio di Utilizzo dell'Avatar

```blade
<x-filament::avatar
    :src="$user?->profile_photo_url"
    :alt="$user?->name"
    size="md"
    class="ring-2 ring-white ring-opacity-50 shadow-sm"
/>
```

### Proprietà dell'Avatar

| Proprietà | Descrizione | Valori possibili |
|-----------|-------------|------------------|
| `src` | URL dell'immagine | Stringa URL |
| `alt` | Testo alternativo | Stringa |
| `size` | Dimensione dell'avatar | `xs`, `sm`, `md`, `lg`, `xl` |
| `class` | Classi CSS aggiuntive | Stringa di classi CSS |

## Dropdown Utente con Alpine.js

, il dropdown utente è implementato utilizzando Alpine.js per la gestione degli stati e delle transizioni. Questo approccio è preferito rispetto all'utilizzo diretto di `x-filament::dropdown` quando si necessita di maggiore controllo sull'interattività e sull'aspetto del dropdown.

### Gestione degli Utenti Autenticati e Non Autenticati

Il componente user-dropdown gestisce sia gli utenti autenticati che quelli non autenticati:

- Per gli utenti autenticati, mostra un dropdown con avatar e opzioni come profilo, impostazioni e logout
- Per gli utenti non autenticati, mostra i link di login e registrazione

Questo comportamento è implementato utilizzando la condizione `@if(auth()->check())` che verifica se l'utente è autenticato.

### Esempio di Implementazione del Dropdown Utente

```blade
@props([
    'user' => null,
])
{{ ... }}
@props([
    'user' => null,
])

@php
    $user = $user ?? auth()->user();
    $locale = LaravelLocalization::getCurrentLocale();
    $isLoggedIn = auth()->check();
@endphp

@if($isLoggedIn)
    {{-- Dropdown per utente loggato --}}
    <div class="relative" x-data="{ open: false }" @click.away="open = false">
        <button
            @click="open = ! open"
            class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 focus:outline-none transition duration-150 ease-in-out"
        >
            <div>
                <x-filament::avatar
                    :src="$user?->profile_photo_url"
                    :alt="$user?->name"
                    size="md"
{{ ... }}
                    name="heroicon-o-chevron-down"
                    class="h-4 w-4"
                />
            </div>
        </button>

        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="transform opacity-0 scale-95"
            x-transition:enter-end="transform opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="transform opacity-100 scale-100"
            x-transition:leave-end="transform opacity-0 scale-95"
            class="absolute z-50 mt-2 w-48 rounded-md shadow-lg origin-top-right right-0"
            style="display: none;"
        >
            <div class="rounded-md ring-1 ring-black ring-opacity-5 py-1 bg-white dark:bg-gray-800">
                <!-- Account Management -->
                <div class="block px-4 py-2 text-xs text-gray-400">
                    {{ __('auth.user_dropdown.manage_account') }}
                </div>

                <a href="/{{ $locale }}/profile" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-700 transition duration-150 ease-in-out">
                    <div class="flex items-center">
                        <x-filament::icon
                            name="heroicon-o-user"
                            class="mr-3 h-5 w-5 text-gray-400 dark:text-gray-500"
                        />
                        <span>{{ __('auth.user_dropdown.profile') }}</span>
                    </div>
                </a>

                <a href="/{{ $locale }}/settings" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-700 transition duration-150 ease-in-out">
                    <div class="flex items-center">
                        <x-filament::icon
                            name="heroicon-o-cog-6-tooth"
                            class="mr-3 h-5 w-5 text-gray-400 dark:text-gray-500"
                        />
                        <span>{{ __('auth.user_dropdown.settings') }}</span>
                    </div>
                </a>

                <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>

                <!-- Authentication -->
                <form method="POST" action="/{{ $locale }}/auth/logout">
                    @csrf
                    <button type="submit" class="w-full text-left block px-4 py-2 text-red-600 dark:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-700 transition duration-150 ease-in-out">
                        <div class="flex items-center">
                            <x-filament::icon
                                name="heroicon-o-arrow-right-on-rectangle"
                                class="mr-3 h-5 w-5 text-red-500 dark:text-red-400"
                            />
                            <span>{{ __('auth.user_dropdown.logout') }}</span>
                        </div>
                    </button>
                </form>
            </div>
        </div>
    </div>
@else
    {{-- Link di login/register per utente non loggato --}}
    <div class="flex items-center space-x-4">
        <a href="/{{ $locale }}/auth/login" class="text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 transition duration-150 ease-in-out">
            {{ __('auth.login.title') }}
        </a>
        <a href="/{{ $locale }}/auth/register" class="text-sm font-medium text-primary-600 hover:text-primary-700 dark:text-primary-500 dark:hover:text-primary-400 transition duration-150 ease-in-out">
            {{ __('auth.register.title') }}
        </a>
    </div>
@endif
```

## Pagine Volt e Folio

Quando si utilizzano Volt e Folio insieme, è importante seguire alcune regole specifiche per evitare errori.

### Struttura Corretta di una Pagina Volt in Folio

```blade
@php
declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use function Laravel\Folio\{middleware, name};
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

middleware(['auth']);
name('page-name');
@endphp

@volt
<?php
use Illuminate\Support\Facades\Auth;

$this->layout('layouts.main', [
    'title' => __('page.title')
]);

$this->mount(function () {
    // Logica di inizializzazione
});

// Altre funzioni Volt
?>

<!-- Contenuto HTML della pagina -->
<div class="container">
    <!-- Contenuto della pagina -->
</div>
@endvolt
```

### Regole Importanti per Volt e Folio

1. **Direttiva @volt obbligatoria**: Quando si utilizzano componenti Volt anonimi in pagine Folio, la direttiva `@volt` è obbligatoria
2. **Layout tramite $this->layout()**: Utilizzare `$this->layout()` invece di wrappare il contenuto in un componente layout
3. **Mount tramite $this->mount()**: Utilizzare `$this->mount()` per la logica di inizializzazione
4. **Separazione delle direttive PHP**: Utilizzare `@php` per le direttive Folio e `<?php` all'interno di `@volt` per la logica Volt

## Gestione delle Traduzioni

Le traduzioni per il dropdown utente sono definite nei file di traduzione di Laravel sotto il namespace `auth.user_dropdown`. È importante seguire lo standard di <nome progetto> per le traduzioni, utilizzando sempre le chiavi di traduzione appropriate e mantenendo la coerenza tra le diverse lingue.

### Struttura delle Traduzioni

```php
// /laravel/Modules/Lang/lang/it/auth.php

// Traduzioni per il dropdown utente
'user_dropdown' => [
    'manage_account' => 'Gestisci Account',
    'profile' => 'Profilo',
    'settings' => 'Impostazioni',
    'logout' => 'Disconnetti',
],

// Traduzioni per login/register utilizzate anche nel dropdown
'login' => [
    'title' => 'Accedi al tuo account',
    // ...
    'link' => 'Accedi',  // Utilizzato nel dropdown utente
],

'register' => [
    'title' => 'Crea un nuovo account',
    // ...
    'link' => 'Registrati',  // Utilizzato nel dropdown utente
],
```

### Utilizzo delle Traduzioni nel Componente

```blade
<!-- Per utenti autenticati -->
<span>{{ __('auth.user_dropdown.profile') }}</span>

<!-- Per utenti non autenticati -->
<a href="/{{ $locale }}/auth/login">
    {{ __('auth.login.link') }}
</a>
```

### Convenzioni di Naming

Seguire queste convenzioni per le chiavi di traduzione:

1. Utilizzare il namespace appropriato (`auth.user_dropdown` per il dropdown utente)
2. Utilizzare nomi descrittivi e coerenti per le chiavi
3. Utilizzare snake_case per le chiavi di traduzione
4. Mantenere la coerenza tra le diverse lingue

## Best Practices

1. **Utilizzare sempre la localizzazione per i testi**: Utilizzare `{{ __('auth.user_dropdown.profile') }}` invece di `{{ __('Profile') }}`
2. **Gestire sia gli utenti loggati che non loggati**: Utilizzare `@if(auth()->check())` per mostrare contenuti diversi in base allo stato di autenticazione
3. **Utilizzare Alpine.js per l'interattività**: Utilizzare `x-data`, `x-show`, `@click` e altre direttive Alpine per gestire l'interattività del dropdown
4. **Includere la localizzazione negli URL**: Utilizzare `LaravelLocalization::getCurrentLocale()` per includere la lingua corrente negli URL
5. **Utilizzare gli attributi nullable**: Utilizzare `$user?->profile_photo_url` invece di `$user->profile_photo_url` per evitare errori se l'utente è null
6. **Evitare componenti non disponibili**: Non utilizzare componenti che non sono disponibili in Filament come `x-filament::dropdown.list.separator` o `filament::layouts.card`
7. **Utilizzare percorsi assoluti con localizzazione**: Utilizzare `/{{ $locale }}/profile` invece di route named come `{{ route('profile.show') }}` a meno che non siano esplicitamente definite

## Errori Comuni da Evitare

1. **Utilizzo di componenti non esistenti**: `x-filament::dropdown.list.separator` non esiste, utilizzare `<div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>` invece
2. **Riferimento a route non definite**: Utilizzare percorsi assoluti con la lingua corrente, ad esempio `/{{ $locale }}/profile` invece di `{{ route('profile.show') }}`
3. **Utilizzo di componenti layout non disponibili**: `filament::layouts.card` non esiste, utilizzare componenti disponibili o creare un componente personalizzato
4. **Mancata gestione degli utenti non autenticati**: Non mostrare il dropdown utente se l'utente non è autenticato
5. **Mancata inclusione della localizzazione negli URL**: Includere sempre la lingua corrente negli URL per supportare il multilinguismo
6. **Mancanza della direttiva @volt**: Quando si utilizzano componenti Volt anonimi in pagine Folio, la direttiva `@volt` è obbligatoria
7. **Utilizzo di layout nidificati**: Non utilizzare `<x-layouts.main>` all'interno di una pagina Volt, utilizzare invece `$this->layout('layouts.main')`

## Riferimenti

- [Documentazione Filament - Avatar](https://filamentphp.com/docs/3.x/support/blade-components/avatar)
- [Documentazione Filament - Dropdown](https://filamentphp.com/docs/3.x/support/blade-components/dropdown)
- [Documentazione Filament - Loading Indicator](https://filamentphp.com/docs/3.x/support/blade-components/loading-indicator)
- [Heroicons](https://heroicons.com/)
- [Tailwind CSS](https://tailwindcss.com/)
