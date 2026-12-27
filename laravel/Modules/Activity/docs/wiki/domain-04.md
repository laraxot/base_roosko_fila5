# domain-04

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/filament/filament_v4_icon_size_fix.md`

---
title: "Filament v4 Icon Size Attribute Fix"
type: note
updated: 2026-10-07
tags: [docs, activity, filament]
qmd: "filament v4 icon size attribute fix activity"
status: superseded
superseded_by: filament-v4-icon-size-fix-attribute.md
---
# Filament v4 Icon Size Attribute Fix

## Issue Description
After upgrading to Filament v4, the application was throwing `TypeError` when using `x-filament::icon` components with string `size` attributes.

**Error Message:**
```
TypeError - Internal Server Error
Filament\Support\generate_icon_html(): Argument #4 ($size) must be of type ?Filament\Support\Enums\IconSize, string given
```

## Root Cause
In Filament v4, the `size` attribute for icons changed from accepting string values to requiring the `IconSize` enum type.

**Before (Filament v3):**
```blade
<x-filament::icon icon="fas-futbol" size="24" />
<x-filament::icon :icon="$icon" :size="24" />
```

**After (Filament v4):**
```blade
<x-filament::icon icon="fas-futbol" class="w-6 h-6" />
<x-filament::icon :icon="$icon" class="size-6" />
```

## Files Fixed

1. **Modules/UI/resources/views/filament/widgets/stat-with-icon.blade.php**
   - Removed `size="24"` from icon component
   - Kept `class="w-auto h-12"` for size control

2. **Modules/UI/resources/views/filament/widgets/overlook.blade.php**
   - Removed `:size="24"` from icon component
   - Size controlled via CSS classes `h-36`

3. **Modules/Quaeris/resources/views/filament/widgets/overlook-stats.blade.php**
   - Removed `:size="24"` from two icon instances
   - Size controlled via CSS classes `size-4` and `h-36`

4. **Modules/Chart/resources/views/filament/widgets/samples/overlook.blade.php**
   - Removed `:size="24"` from icon component
   - Size controlled via CSS classes `h-24`

5. **Modules/Chart/resources/views/filament/widgets/samples/overlook-v2.blade.php**
   - Removed `:size="24"` from icon component
   - Size controlled via CSS classes `h-36`

## Solution Applied
- **Removed all `size` attributes** from `x-filament::icon` components
- **Maintained sizing** using Tailwind CSS classes in the `class` attribute
- **Cleared view cache** to ensure changes are reflected

## Best Practices for Filament v4 Icons
1. Use CSS classes for icon sizing instead of the `size` attribute
2. Use Tailwind utilities like `size-4`, `w-6 h-6`, etc.
3. If enum is required, use `IconSize::ExtraLarge` etc.

## Verification
After applying these fixes:
- ✅ Server starts without errors on port 8002
- ✅ No more `TypeError` related to icon size
- ✅ Icons maintain their visual appearance through CSS classes
- ✅ All Blade templates compile successfully

## Related Documentation
- [Filament v4 Upgrade Guide](https://filamentphp.com/docs/4.x/upgrade-guide)
- [Filament v4 Icon Component](https://filamentphp.com/docs/4.x/support/icons)

---

## Fonte: `docs/filament/filament_v4_upgrade.md`

---
title: "Filament v4 Upgrade Documentation"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, filament]
qmd: "filament v4 upgrade documentation activity"
---
# Filament v4 Upgrade Documentation

## Overview
This document outlines the key changes and upgrades implemented for Filament v4 in the Activity module.

## Key Changes Made

### 1. Schema-based Resource Definitions
- **Updated**: `ActivityResource` now uses `getFormSchema()` method
- **New Pattern**: Returns array of `Filament\Schemas\Components\Component`
- **Migration**: Moved from v3 `form(Form $form)` to v4 schema approach

```php
// v4 Approach (Current)
public static function getFormSchema(): array
{
    return [
        'log_name' => TextInput::make('log_name')->required()->maxLength(255),
        'description' => TextInput::make('description')->required()->maxLength(255),
        // ...
    ];
}
```

### 2. Table Method Updates
- **Updated**: Table actions now use `recordActions()` instead of `actions()`
- **Updated**: Bulk actions now use `toolbarActions()`
- **Base Class**: `XotBaseListRecords` properly implements v4 table patterns

### 3. Base Resource Updates
- **XotBaseResource**: Updated to use `Filament\Schemas\Schema`
- **Form Method**: Uses `$schema->components(static::getFormSchema())`
- **Component Types**: Properly typed with `Filament\Schemas\Components\Component`

## Verification Steps Completed

1. ✅ Composer dependencies updated to Filament 4.0.18
2. ✅ Resource classes using new schema patterns
3. ✅ Table methods updated to v4 API
4. ✅ Base classes properly configured

## Next Steps

- Run PHPStan analysis to ensure type safety
- Test all Filament resources in browser
- Verify all module integrations work correctly

## References

- [Filament v4 Upgrade Guide](https://filamentphp.com/docs/4.x/upgrade-guide)
- [Filament v4 Schema Documentation](https://filamentphp.com/docs/4.x/forms/fields)

---

## Fonte: `docs/filament-errors-duplicate.md`

---
title: "Errori Comuni Filament nel Modulo Activity"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "errori comuni filament nel modulo activity activity"
---
# Errori Comuni Filament nel Modulo Activity

## Errori di Metodi Statici

### 1. getTableColumns() non può essere statico

**Errore:**
```php
Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\ActivityResource\Pages\ListActivities

Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\SnapshotResource\Pages\ListSnapshots
```

**Causa:**
Il metodo `getTableColumns()` è definito come non statico nella classe base `ListRecords` di Filament, quindi non può essere dichiarato come statico nelle classi che lo estendono. Questo errore si verifica in:
- `ListActivities.php`
- `ListSnapshots.php`

**Soluzione:**
- Rimuovere il modificatore `static` dal metodo:
  1. Se la tua pagina estende `XotBaseListRecords`, **rimuovi completamente** l'override di `getTableColumns()` e utilizza `getListTableColumns()` per definire le colonne:
  ```php
  public function getListTableColumns(): array
  {
      return [
          TextColumn::make('id')
              ->sortable()
              ->label('ID'),
          // ... altre colonne ...
      ];
  }
  ```
  2. Se invece estendi direttamente `Filament\Resources\Pages\ListRecords`, rimuovi il modificatore `static` dal metodo e mantieni l'override di `getTableColumns()`:
  ```php
  // ❌ ERRATO (static)
  public static function getTableColumns(): array
  {
      // ...
  }

  // ✅ CORRETTO (non-static)
  public function getTableColumns(): array
  {
      // ...
  }
  ```

### 2. Altri Metodi Non Statici di ListRecords

I seguenti metodi di `ListRecords` devono essere dichiarati come non statici in tutte le classi che estendono `ListRecords`:

- `getTableColumns()`
- `getTableFilters()`
- `getTableActions()`
- `getTableBulkActions()`
- `getTableRecordUrlUsing()`
- `getTablePolling()`

## Best Practices per i Metodi di ListRecords

1. **Visibilità dei Metodi**
   - Mantenere la stessa visibilità del metodo della classe padre
   - Non rendere statico un metodo non statico
   - Non rendere pubblico un metodo protetto
   - Verificare sempre la firma del metodo nella classe padre prima di implementarlo

2. **Estensione dei Metodi**
   - Chiamare sempre il metodo parent quando necessario
   - Aggiungere solo la logica specifica necessaria
   - Non duplicare la logica della classe padre
   - Mantenere la stessa struttura di parametri e tipo di ritorno

3. **Convenzioni di Naming**
   - Seguire le convenzioni di Filament
   - Usare nomi descrittivi per le colonne
   - Mantenere la coerenza con il resto del codice
   - Documentare eventuali deviazioni dalle convenzioni standard

## Esempi di Implementazione Corretta

### ListActivities.php
```php
namespace Modules\Activity\Filament\Resources\ActivityResource\Pages;

use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Columns\TextColumn;

class ListActivities extends ListRecords
{
    public function getTableColumns(): array
    {
        return [
            TextColumn::make('id')
                ->sortable()
                ->searchable(),
            TextColumn::make('description')
                ->limit(50)
                ->searchable(),
            TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
        ];
    }
}
```

### ListSnapshots.php
```php
namespace Modules\Activity\Filament\Resources\SnapshotResource\Pages;

use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Columns\TextColumn;

class ListSnapshots extends ListRecords
{
    public function getTableColumns(): array
    {
        return [
            TextColumn::make('id')
                ->sortable()
                ->searchable(),
            TextColumn::make('aggregate_uuid')
                ->searchable(),
            TextColumn::make('aggregate_version')
                ->sortable(),
        ];
    }
}
```

## Note Importanti

1. **Compatibilità**
   - Verificare sempre la compatibilità con la versione di Filament in uso
   - Controllare i breaking changes nelle nuove versioni
   - Mantenere aggiornata la documentazione
   - Testare tutte le classi che estendono `ListRecords`

2. **Performance**
   - Ottimizzare le query delle colonne
   - Utilizzare gli indici appropriati
   - Limitare il numero di relazioni caricate
   - Monitorare le prestazioni delle liste con grandi quantità di dati

3. **Manutenibilità**
   - Commentare il codice complesso
   - Mantenere i metodi piccoli e focalizzati
   - Seguire il principio DRY (Don't Repeat Yourself)
   - Documentare le modifiche nei file CHANGELOG.md

4. **Verifica del Codice**
   - Eseguire i test automatici dopo le modifiche
   - Verificare la compatibilità con PHPStan
   - Controllare gli errori del linter
   - Testare manualmente le funzionalità delle liste

## Checklist per la Correzione

- [ ] Rimuovere `static` da `getTableColumns()` in `ListActivities`
- [ ] Rimuovere `static` da `getTableColumns()` in `ListSnapshots`
- [ ] Verificare altri metodi di `ListRecords` nelle classi
- [ ] Testare il funzionamento delle liste dopo le modifiche
- [ ] Aggiornare i test unitari se presenti
- [ ] Documentare le modifiche nel CHANGELOG
- [ ] Eseguire PHPStan per verificare altri possibili errori
---
title: "Errori Comuni Filament nel Modulo Activity"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "errori comuni filament nel modulo activity activity"
---
# Errori Comuni Filament nel Modulo Activity

See canonical documentation: ../../../Themes/docs/shared-components/filament-errors-duplicate.md
See canonical documentation: ../../../Themes/docs/shared-components/filament-errors-duplicate.md
See canonical documentation: ../../../Themes/docs/shared-components/filament-errors-duplicate.md
## Errori di Metodi Statici

### 1. getTableColumns() non può essere statico

**Errore:**
```php
Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\ActivityResource\Pages\ListActivities

Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\SnapshotResource\Pages\ListSnapshots
```

**Causa:**
Il metodo `getTableColumns()` è definito come non statico nella classe base `ListRecords` di Filament, quindi non può essere dichiarato come statico nelle classi che lo estendono. Questo errore si verifica in:
- `ListActivities.php`
- `ListSnapshots.php`

**Soluzione:**
- Rimuovere il modificatore `static` dal metodo:
  1. Se la tua pagina estende `XotBaseListRecords`, **rimuovi completamente** l'override di `getTableColumns()` e utilizza `getListTableColumns()` per definire le colonne:
  ```php
  public function getListTableColumns(): array
  {
      return [
          TextColumn::make('id')
              ->sortable()
              ->label('ID'),
          // ... altre colonne ...
      ];
  }
  ```
  2. Se invece estendi direttamente `Filament\Resources\Pages\ListRecords`, rimuovi il modificatore `static` dal metodo e mantieni l'override di `getTableColumns()`:
  ```php
  // ❌ ERRATO (static)
  public static function getTableColumns(): array
  {
      // ...
  }

  // ✅ CORRETTO (non-static)
  public function getTableColumns(): array
  {
      // ...
  }
  ```

### 2. Altri Metodi Non Statici di ListRecords

I seguenti metodi di `ListRecords` devono essere dichiarati come non statici in tutte le classi che estendono `ListRecords`:

- `getTableColumns()`
- `getTableFilters()`
- `getTableActions()`
- `getTableBulkActions()`
- `getTableRecordUrlUsing()`
- `getTablePolling()`

## Best Practices per i Metodi di ListRecords

1. **Visibilità dei Metodi**
   - Mantenere la stessa visibilità del metodo della classe padre
   - Non rendere statico un metodo non statico
   - Non rendere pubblico un metodo protetto
   - Verificare sempre la firma del metodo nella classe padre prima di implementarlo

2. **Estensione dei Metodi**
   - Chiamare sempre il metodo parent quando necessario
   - Aggiungere solo la logica specifica necessaria
   - Non duplicare la logica della classe padre
   - Mantenere la stessa struttura di parametri e tipo di ritorno

3. **Convenzioni di Naming**
   - Seguire le convenzioni di Filament
   - Usare nomi descrittivi per le colonne
   - Mantenere la coerenza con il resto del codice
   - Documentare eventuali deviazioni dalle convenzioni standard

## Esempi di Implementazione Corretta

### ListActivities.php
```php
namespace Modules\Activity\Filament\Resources\ActivityResource\Pages;

use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Columns\TextColumn;

class ListActivities extends ListRecords
{
    public function getTableColumns(): array
    {
        return [
            TextColumn::make('id')
                ->sortable()
                ->searchable(),
            TextColumn::make('description')
                ->limit(50)
                ->searchable(),
            TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
        ];
    }
}
```

### ListSnapshots.php
```php
namespace Modules\Activity\Filament\Resources\SnapshotResource\Pages;

use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Columns\TextColumn;

class ListSnapshots extends ListRecords
{
    public function getTableColumns(): array
    {
        return [
            TextColumn::make('id')
                ->sortable()
                ->searchable(),
            TextColumn::make('aggregate_uuid')
                ->searchable(),
            TextColumn::make('aggregate_version')
                ->sortable(),
        ];
    }
}
```

## Note Importanti

1. **Compatibilità**
   - Verificare sempre la compatibilità con la versione di Filament in uso
   - Controllare i breaking changes nelle nuove versioni
   - Mantenere aggiornata la documentazione
   - Testare tutte le classi che estendono `ListRecords`

2. **Performance**
   - Ottimizzare le query delle colonne
   - Utilizzare gli indici appropriati
   - Limitare il numero di relazioni caricate
   - Monitorare le prestazioni delle liste con grandi quantità di dati

3. **Manutenibilità**
   - Commentare il codice complesso
   - Mantenere i metodi piccoli e focalizzati
   - Seguire il principio DRY (Don't Repeat Yourself)
   - Documentare le modifiche nei file CHANGELOG.md

4. **Verifica del Codice**
   - Eseguire i test automatici dopo le modifiche
   - Verificare la compatibilità con PHPStan
   - Controllare gli errori del linter
   - Testare manualmente le funzionalità delle liste

## Checklist per la Correzione

- [ ] Rimuovere `static` da `getTableColumns()` in `ListActivities`
- [ ] Rimuovere `static` da `getTableColumns()` in `ListSnapshots`
- [ ] Verificare altri metodi di `ListRecords` nelle classi
- [ ] Testare il funzionamento delle liste dopo le modifiche
- [ ] Aggiornare i test unitari se presenti
- [ ] Documentare le modifiche nel CHANGELOG
- [ ] Eseguire PHPStan per verificare altri possibili errori=======
See canonical documentation: ../../../Themes/docs/shared-components/filament-errors-duplicate.md
See canonical documentation: ../../../Themes/docs/shared-components/filament-errors-duplicate.md


---

## Fonte: `docs/filament-errors.md`

---
title: "Errori Comuni Filament nel Modulo Activity"
qmd: "activity filament errors md"
type: note
tags: [documentation]
---

# Errori Comuni Filament nel Modulo Activity

## Errori di Metodi Statici

### 1. getTableColumns() non può essere statico

**Errore:**
```php
Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\ActivityResource\Pages\ListActivities

Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\SnapshotResource\Pages\ListSnapshots
```

**Causa:**
Il metodo `getTableColumns()` è definito come non statico nella classe base `ListRecords` di Filament, quindi non può essere dichiarato come statico nelle classi che lo estendono. Questo errore si verifica in:
- `ListActivities.php`
- `ListSnapshots.php`

**Soluzione:**
- Rimuovere il modificatore `static` dal metodo:
  1. Se la tua pagina estende `XotBaseListRecords`, **rimuovi completamente** l'override di `getTableColumns()` e utilizza `getListTableColumns()` per definire le colonne:
  ```php
  public function getListTableColumns(): array
  {
      return [
          TextColumn::make('id')
              ->sortable()
              ->label('ID'),
          // ... altre colonne ...
      ];
  }
  ```
  2. Se invece estendi direttamente `Filament\Resources\Pages\ListRecords`, rimuovi il modificatore `static` dal metodo e mantieni l'override di `getTableColumns()`:
  ```php
  // ❌ ERRATO (static)
  public static function getTableColumns(): array
  {
      // ...
  }

  // ✅ CORRETTO (non-static)
  public function getTableColumns(): array
  {
      // ...
  }
  ```

### 2. Altri Metodi Non Statici di ListRecords

I seguenti metodi di `ListRecords` devono essere dichiarati come non statici in tutte le classi che estendono `ListRecords`:

- `getTableColumns()`
- `getTableFilters()`
- `getTableActions()`
- `getTableBulkActions()`
- `getTableRecordUrlUsing()`
- `getTablePolling()`

## Best Practices per i Metodi di ListRecords

1. **Visibilità dei Metodi**
   - Mantenere la stessa visibilità del metodo della classe padre
   - Non rendere statico un metodo non statico
   - Non rendere pubblico un metodo protetto
   - Verificare sempre la firma del metodo nella classe padre prima di implementarlo

2. **Estensione dei Metodi**
   - Chiamare sempre il metodo parent quando necessario
   - Aggiungere solo la logica specifica necessaria
   - Non duplicare la logica della classe padre
   - Mantenere la stessa struttura di parametri e tipo di ritorno

3. **Convenzioni di Naming**
   - Seguire le convenzioni di Filament
   - Usare nomi descrittivi per le colonne
   - Mantenere la coerenza con il resto del codice
   - Documentare eventuali deviazioni dalle convenzioni standard

## Esempi di Implementazione Corretta

### ListActivities.php
```php
namespace Modules\Activity\Filament\Resources\ActivityResource\Pages;

use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Columns\TextColumn;

class ListActivities extends ListRecords
{
    public function getTableColumns(): array
    {
        return [
            TextColumn::make('id')
                ->sortable()
                ->searchable(),
            TextColumn::make('description')
                ->limit(50)
                ->searchable(),
            TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
        ];
    }
}
```

### ListSnapshots.php
```php
namespace Modules\Activity\Filament\Resources\SnapshotResource\Pages;

use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Columns\TextColumn;

class ListSnapshots extends ListRecords
{
    public function getTableColumns(): array
    {
        return [
            TextColumn::make('id')
                ->sortable()
                ->searchable(),
            TextColumn::make('aggregate_uuid')
                ->searchable(),
            TextColumn::make('aggregate_version')
                ->sortable(),
        ];
    }
}
```

## Note Importanti

1. **Compatibilità**
   - Verificare sempre la compatibilità con la versione di Filament in uso
   - Controllare i breaking changes nelle nuove versioni
   - Mantenere aggiornata la documentazione
   - Testare tutte le classi che estendono `ListRecords`

2. **Performance**
   - Ottimizzare le query delle colonne
   - Utilizzare gli indici appropriati
   - Limitare il numero di relazioni caricate
   - Monitorare le prestazioni delle liste con grandi quantità di dati

3. **Manutenibilità**
   - Commentare il codice complesso
   - Mantenere i metodi piccoli e focalizzati
   - Seguire il principio DRY (Don't Repeat Yourself)
   - Documentare le modifiche nei file CHANGELOG.md

4. **Verifica del Codice**
   - Eseguire i test automatici dopo le modifiche
   - Verificare la compatibilità con PHPStan
   - Controllare gli errori del linter
   - Testare manualmente le funzionalità delle liste

## Checklist per la Correzione

- [ ] Rimuovere `static` da `getTableColumns()` in `ListActivities`
- [ ] Rimuovere `static` da `getTableColumns()` in `ListSnapshots`
- [ ] Verificare altri metodi di `ListRecords` nelle classi
- [ ] Testare il funzionamento delle liste dopo le modifiche
- [ ] Aggiornare i test unitari se presenti
- [ ] Documentare le modifiche nel CHANGELOG
- [ ] Eseguire PHPStan per verificare altri possibili errori 
- [ ] Eseguire PHPStan per verificare altri possibili errori
- [ ] Eseguire PHPStan per verificare altri possibili errori - [ ] Eseguire PHPStan per verificare altri possibili errori
# Errori Comuni Filament nel Modulo Activity

## Errori di Metodi Statici

### 1. getTableColumns() non può essere statico

**Errore:**
```php
Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\ActivityResource\Pages\ListActivities

Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\SnapshotResource\Pages\ListSnapshots
```

**Causa:**
Il metodo `getTableColumns()` è definito come non statico nella classe base `ListRecords` di Filament, quindi non può essere dichiarato come statico nelle classi che lo estendono. Questo errore si verifica in:
- `ListActivities.php`
- `ListSnapshots.php`

**Soluzione:**
- Rimuovere il modificatore `static` dal metodo:
  1. Se la tua pagina estende `XotBaseListRecords`, **rimuovi completamente** l'override di `getTableColumns()` e utilizza `getListTableColumns()` per definire le colonne:
  ```php
  public function getListTableColumns(): array
  {
      return [
          TextColumn::make('id')
              ->sortable()
              ->label('ID'),
          // ... altre colonne ...
      ];
  }
  ```
  2. Se invece estendi direttamente `Filament\Resources\Pages\ListRecords`, rimuovi il modificatore `static` dal metodo e mantieni l'override di `getTableColumns()`:
  ```php
  // ❌ ERRATO (static)
  public static function getTableColumns(): array
  {
      // ...
  }

  // ✅ CORRETTO (non-static)
  public function getTableColumns(): array
  {
      // ...
  }
  ```

### 2. Altri Metodi Non Statici di ListRecords

I seguenti metodi di `ListRecords` devono essere dichiarati come non statici in tutte le classi che estendono `ListRecords`:

- `getTableColumns()`
- `getTableFilters()`
- `getTableActions()`
- `getTableBulkActions()`
- `getTableRecordUrlUsing()`
- `getTablePolling()`

## Best Practices per i Metodi di ListRecords

1. **Visibilità dei Metodi**
   - Mantenere la stessa visibilità del metodo della classe padre
   - Non rendere statico un metodo non statico
   - Non rendere pubblico un metodo protetto
   - Verificare sempre la firma del metodo nella classe padre prima di implementarlo

2. **Estensione dei Metodi**
   - Chiamare sempre il metodo parent quando necessario
   - Aggiungere solo la logica specifica necessaria
   - Non duplicare la logica della classe padre
   - Mantenere la stessa struttura di parametri e tipo di ritorno

3. **Convenzioni di Naming**
   - Seguire le convenzioni di Filament
   - Usare nomi descrittivi per le colonne
   - Mantenere la coerenza con il resto del codice
   - Documentare eventuali deviazioni dalle convenzioni standard

## Esempi di Implementazione Corretta

### ListActivities.php
```php
namespace Modules\Activity\Filament\Resources\ActivityResource\Pages;

use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Columns\TextColumn;

class ListActivities extends ListRecords
{
    public function getTableColumns(): array
    {
        return [
            TextColumn::make('id')
                ->sortable()
                ->searchable(),
            TextColumn::make('description')
                ->limit(50)
                ->searchable(),
            TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
        ];
    }
}
```

### ListSnapshots.php
```php
namespace Modules\Activity\Filament\Resources\SnapshotResource\Pages;

use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Columns\TextColumn;

class ListSnapshots extends ListRecords
{
    public function getTableColumns(): array
    {
        return [
            TextColumn::make('id')
                ->sortable()
                ->searchable(),
            TextColumn::make('aggregate_uuid')
                ->searchable(),
            TextColumn::make('aggregate_version')
                ->sortable(),
        ];
    }
}
```

## Note Importanti

1. **Compatibilità**
   - Verificare sempre la compatibilità con la versione di Filament in uso
   - Controllare i breaking changes nelle nuove versioni
   - Mantenere aggiornata la documentazione
   - Testare tutte le classi che estendono `ListRecords`

2. **Performance**
   - Ottimizzare le query delle colonne
   - Utilizzare gli indici appropriati
   - Limitare il numero di relazioni caricate
   - Monitorare le prestazioni delle liste con grandi quantità di dati

3. **Manutenibilità**
   - Commentare il codice complesso
   - Mantenere i metodi piccoli e focalizzati
   - Seguire il principio DRY (Don't Repeat Yourself)
   - Documentare le modifiche nei file CHANGELOG.md

4. **Verifica del Codice**
   - Eseguire i test automatici dopo le modifiche
   - Verificare la compatibilità con PHPStan
   - Controllare gli errori del linter
   - Testare manualmente le funzionalità delle liste

## Checklist per la Correzione

- [ ] Rimuovere `static` da `getTableColumns()` in `ListActivities`
- [ ] Rimuovere `static` da `getTableColumns()` in `ListSnapshots`
- [ ] Verificare altri metodi di `ListRecords` nelle classi
- [ ] Testare il funzionamento delle liste dopo le modifiche
- [ ] Aggiornare i test unitari se presenti
- [ ] Documentare le modifiche nel CHANGELOG
- [ ] Eseguire PHPStan per verificare altri possibili errori


---

## Fonte: `docs/filament-resource-guidelines-1.md`

# Activity Module Filament Resource Guidelines

## Extension Patterns

All Filament resources in the Activity module MUST extend `XotBaseResource` and follow the Laraxot extension patterns.

### ✅ Correct Pattern

```php
use Modules\Activity\Models\Activity;
use Modules\Xot\Filament\Resources\XotBaseResource;

class ActivityResource extends XotBaseResource
{
    protected static ?string $model = Activity::class;

    public function getFormSchema(): array
    {
        return [
            // Form schema components only
        ];
    }
}
```

### ❌ Forbidden Patterns

**DO NOT implement these methods if they return standard/default values:**

```php
// ❌ WRONG - Don't implement getPages() for standard pages
public static function getPages(): array
{
    return [
        'index' => Pages\ListActivities::route('/'),
        'create' => Pages\CreateActivity::route('/create'),
        'edit' => Pages\EditActivity::route('/{record}/edit'),
    ];
}

// ❌ WRONG - Don't implement getRelations() for empty relations
public static function getRelations(): array
{
    return [];
}

// ❌ WRONG - Don't implement form() or table() directly
public static function form(\Filament\Schemas\Schema $form): \Filament\Schemas\Schema { ... }
public static function table(Table $table): Table { ... }
```

### Current Resource Status

#### ✅ ActivityResource - CORRECT
- Extends XotBaseResource ✓
- Only implements getFormSchema() ✓
- No unnecessary method overrides ✓

#### ❌ SnapshotResource - NEEDS REFACTORING
- Extends XotBaseResource ✓
- Implements unnecessary getPages() and getRelations() methods ✗
- These methods return standard/default values and should be removed

#### ❌ StoredEventResource - NEEDS REFACTORING
- Extends XotBaseResource ✓
- Implements unnecessary getPages() and getRelations() methods ✗
- These methods return standard/default values and should be removed

### Refactoring Instructions

For SnapshotResource and StoredEventResource, remove these methods:

```php
// REMOVE THESE METHODS:
public static function getPages(): array
{
    return [
        'index' => Pages\ListSnapshots::route('/'),
        'create' => Pages\CreateSnapshot::route('/create'),
        'edit' => Pages\EditSnapshot::route('/{record}/edit'),
    ];
}

public static function getRelations(): array
{
    return [];
}
```

The XotBaseResource automatically provides these standard implementations:
- `getPages()` - Auto-generates standard pages based on naming conventions
- `getRelations()` - Auto-discovers relation managers from RelationManagers directory
- `form()` - Uses `getFormSchema()` method
- `table()` - Uses `getListTableColumns()` method if implemented

### Testing Requirements

All resources must be tested to ensure:
1. They extend XotBaseResource
2. They don't implement unnecessary methods
3. They provide the required getFormSchema() method
4. They work correctly with the auto-generated functionality

### Related Documentation

- [XotBaseResource Documentation](../../Xot/docs/wiki/reference/raccolta-interfaccia.md#xot-base-resource-bc423e552e)
- [Filament Best Practices](../../Xot/docs/wiki/reference/raccolta-interfaccia.md#filament-best-practices-390db8a19d)
- [Laraxot Extension Patterns](../../Xot/docs/base-classes.md)
---
module: theme
topic: filament-resource-guidelines-1
canonical: ../../../Themes/docs/shared-components/filament-resource-guidelines-1.md
---

See canonical documentation: ../../../Themes/docs/shared-components/filament-resource-guidelines-1.md
See canonical documentation: ../../../Themes/docs/shared-components/filament-resource-guidelines-1.md
See canonical documentation: ../../../Themes/docs/shared-components/filament-resource-guidelines-1.md
See canonical documentation: ../../../Themes/docs/shared-components/filament-resource-guidelines-1.md


---

## Fonte: `docs/filament-resource-guidelines.md`

---
title: "Activity Module Filament Resource Guidelines"
qmd: "activity filament resource guidelines md"
type: note
tags: [documentation]
---

# Activity Module Filament Resource Guidelines

## Extension Patterns

All Filament resources in the Activity module MUST extend `XotBaseResource` and follow the Laraxot extension patterns.

### ✅ Correct Pattern

```php
use Modules\Activity\Models\Activity;
use Modules\Xot\Filament\Resources\XotBaseResource;

class ActivityResource extends XotBaseResource
{
    protected static ?string $model = Activity::class;

    public function getFormSchema(): array
    {
        return [
            // Form schema components only
        ];
    }
}
```

### ❌ Forbidden Patterns

**DO NOT implement these methods if they return standard/default values:**

```php
// ❌ WRONG - Don't implement getPages() for standard pages
public static function getPages(): array
{
    return [
        'index' => Pages\ListActivities::route('/'),
        'create' => Pages\CreateActivity::route('/create'),
        'edit' => Pages\EditActivity::route('/{record}/edit'),
    ];
}

// ❌ WRONG - Don't implement getRelations() for empty relations
public static function getRelations(): array
{
    return [];
}

// ❌ WRONG - Don't implement form() or table() directly
public static function form(Form $form): Form { ... }
public static function table(Table $table): Table { ... }
```

### Current Resource Status

#### ✅ ActivityResource - CORRECT
- Extends XotBaseResource ✓
- Only implements getFormSchema() ✓
- No unnecessary method overrides ✓

#### ❌ SnapshotResource - NEEDS REFACTORING
- Extends XotBaseResource ✓
- Implements unnecessary getPages() and getRelations() methods ✗
- These methods return standard/default values and should be removed

#### ❌ StoredEventResource - NEEDS REFACTORING  =======
#### ❌ StoredEventResource - NEEDS REFACTORING
- Extends XotBaseResource ✓
- Implements unnecessary getPages() and getRelations() methods ✗
- These methods return standard/default values and should be removed

### Refactoring Instructions

For SnapshotResource and StoredEventResource, remove these methods:

```php
// REMOVE THESE METHODS:
public static function getPages(): array
{
    return [
        'index' => Pages\ListSnapshots::route('/'),
        'create' => Pages\CreateSnapshot::route('/create'),
        'edit' => Pages\EditSnapshot::route('/{record}/edit'),
    ];
}

public static function getRelations(): array
{
    return [];
}
```

The XotBaseResource automatically provides these standard implementations:
- `getPages()` - Auto-generates standard pages based on naming conventions
- `getRelations()` - Auto-discovers relation managers from RelationManagers directory
- `form()` - Uses `getFormSchema()` method
- `table()` - Uses `getListTableColumns()` method if implemented

### Testing Requirements

All resources must be tested to ensure:
1. They extend XotBaseResource
2. They don't implement unnecessary methods
3. They provide the required getFormSchema() method
4. They work correctly with the auto-generated functionality

### Related Documentation

- [XotBaseResource Documentation](../../Xot/project_docs/filament/resources/xot-base-resource.md)
- [Filament Best Practices](../../Xot/project_docs/filament-best-practices.md)
- [Laraxot Extension Patterns](../../Xot/project_docs/base-classes.md)- [Laraxot Extension Patterns](../../Xot/project_docs/base-classes.md)
- [XotBaseResource Documentation](../../xot/project_docs/filament/resources/xot-base-resource.md)
- [Filament Best Practices](../../xot/project_docs/filament-best-practices.md)
- [Laraxot Extension Patterns](../../xot/project_docs/base-classes.md)
# Activity Module Filament Resource Guidelines

## Extension Patterns

All Filament resources in the Activity module MUST extend `XotBaseResource` and follow the Laraxot extension patterns.

### ✅ Correct Pattern

```php
use Modules\Activity\Models\Activity;
use Modules\Xot\Filament\Resources\XotBaseResource;

class ActivityResource extends XotBaseResource
{
    protected static ?string $model = Activity::class;

    public function getFormSchema(): array
    {
        return [
            // Form schema components only
        ];
    }
}
```

### ❌ Forbidden Patterns

**DO NOT implement these methods if they return standard/default values:**

```php
// ❌ WRONG - Don't implement getPages() for standard pages
public static function getPages(): array
{
    return [
        'index' => Pages\ListActivities::route('/'),
        'create' => Pages\CreateActivity::route('/create'),
        'edit' => Pages\EditActivity::route('/{record}/edit'),
    ];
}

// ❌ WRONG - Don't implement getRelations() for empty relations
public static function getRelations(): array
{
    return [];
}

// ❌ WRONG - Don't implement form() or table() directly
public static function form(Form $form): Form { ... }
public static function table(Table $table): Table { ... }
```

### Current Resource Status

#### ✅ ActivityResource - CORRECT
- Extends XotBaseResource ✓
- Only implements getFormSchema() ✓
- No unnecessary method overrides ✓

#### ❌ SnapshotResource - NEEDS REFACTORING
- Extends XotBaseResource ✓
- Implements unnecessary getPages() and getRelations() methods ✗
- These methods return standard/default values and should be removed

#### ❌ StoredEventResource - NEEDS REFACTORING  
#### ❌ StoredEventResource - NEEDS REFACTORING
#### ❌ StoredEventResource - NEEDS REFACTORING
- Extends XotBaseResource ✓
- Implements unnecessary getPages() and getRelations() methods ✗
- These methods return standard/default values and should be removed

### Refactoring Instructions

For SnapshotResource and StoredEventResource, remove these methods:

```php
// REMOVE THESE METHODS:
public static function getPages(): array
{
    return [
        'index' => Pages\ListSnapshots::route('/'),
        'create' => Pages\CreateSnapshot::route('/create'),
        'edit' => Pages\EditSnapshot::route('/{record}/edit'),
    ];
}

public static function getRelations(): array
{
    return [];
}
```

The XotBaseResource automatically provides these standard implementations:
- `getPages()` - Auto-generates standard pages based on naming conventions
- `getRelations()` - Auto-discovers relation managers from RelationManagers directory
- `form()` - Uses `getFormSchema()` method
- `table()` - Uses `getListTableColumns()` method if implemented

### Testing Requirements

All resources must be tested to ensure:
1. They extend XotBaseResource
2. They don't implement unnecessary methods
3. They provide the required getFormSchema() method
4. They work correctly with the auto-generated functionality

### Related Documentation

- [XotBaseResource Documentation](../../Xot/project_docs/filament/resources/xot-base-resource.md)
- [Filament Best Practices](../../Xot/project_docs/filament-best-practices.md)
- [Laraxot Extension Patterns](../../Xot/project_docs/base-classes.md)
- [Laraxot Extension Patterns](../../Xot/project_docs/base-classes.md)
- [XotBaseResource Documentation](../../xot/project_docs/filament/resources/xot-base-resource.md)
- [Filament Best Practices](../../xot/project_docs/filament-best-practices.md)
- [Laraxot Extension Patterns](../../xot/project_docs/base-classes.md)
- [Laraxot Extension Patterns](../../xot/project_docs/base-classes.md)
# Activity Module Filament Resource Guidelines

## Extension Patterns

All Filament resources in the Activity module MUST extend `XotBaseResource` and follow the Laraxot extension patterns.

### ✅ Correct Pattern

```php
use Modules\Activity\Models\Activity;
use Modules\Xot\Filament\Resources\XotBaseResource;

class ActivityResource extends XotBaseResource
{
    protected static ?string $model = Activity::class;

    public static function getFormSchema(): array
    {
        return [
            // Form schema components only
        ];
    }
}
```

### ❌ Forbidden Patterns

**DO NOT implement these methods if they return standard/default values:**

```php
// ❌ WRONG - Don't implement getPages() for standard pages
public static function getPages(): array
{
    return [
        'index' => Pages\ListActivities::route('/'),
        'create' => Pages\CreateActivity::route('/create'),
        'edit' => Pages\EditActivity::route('/{record}/edit'),
    ];
}

// ❌ WRONG - Don't implement getRelations() for empty relations
public static function getRelations(): array
{
    return [];
}

// ❌ WRONG - Don't implement form() or table() directly
public static function form(Form $form): Form { ... }
public static function table(Table $table): Table { ... }
```

### Current Resource Status

#### ✅ ActivityResource - CORRECT
- Extends XotBaseResource ✓
- Only implements getFormSchema() ✓
- No unnecessary method overrides ✓

#### ❌ SnapshotResource - NEEDS REFACTORING
- Extends XotBaseResource ✓
- Implements unnecessary getPages() and getRelations() methods ✗
- These methods return standard/default values and should be removed

#### ❌ StoredEventResource - NEEDS REFACTORING
- Extends XotBaseResource ✓
- Implements unnecessary getPages() and getRelations() methods ✗
- These methods return standard/default values and should be removed

### Refactoring Instructions

For SnapshotResource and StoredEventResource, remove these methods:

```php
// REMOVE THESE METHODS:
public static function getPages(): array
{
    return [
        'index' => Pages\ListSnapshots::route('/'),
        'create' => Pages\CreateSnapshot::route('/create'),
        'edit' => Pages\EditSnapshot::route('/{record}/edit'),
    ];
}

public static function getRelations(): array
{
    return [];
}
```

The XotBaseResource automatically provides these standard implementations:
- `getPages()` - Auto-generates standard pages based on naming conventions
- `getRelations()` - Auto-discovers relation managers from RelationManagers directory
- `form()` - Uses `getFormSchema()` method
- `table()` - Uses `getListTableColumns()` method if implemented

### Testing Requirements

All resources must be tested to ensure:
1. They extend XotBaseResource
2. They don't implement unnecessary methods
3. They provide the required getFormSchema() method
4. They work correctly with the auto-generated functionality

### Related Documentation

- [XotBaseResource Documentation](../../Xot/project_docs/filament/resources/xot-base-resource.md)
- [Filament Best Practices](../../Xot/project_docs/filament-best-practices.md)
- [Laraxot Extension Patterns](../../Xot/project_docs/base-classes.md)
- [XotBaseResource Documentation](../../xot/project_docs/filament/resources/xot-base-resource.md)
- [Filament Best Practices](../../xot/project_docs/filament-best-practices.md)
- [Laraxot Extension Patterns](../../xot/project_docs/base-classes.md)


---

## Fonte: `docs/filament-resources.md`

---
title: "Filament Resources nel Modulo Activity"
qmd: "activity filament resources md"
type: note
tags: [documentation]
---

# Filament Resources nel Modulo Activity

## Struttura delle Risorse

Le risorse Filament nel modulo Activity seguono una struttura specifica che estende le classi base di Xot.

### ActivityResource e SnapshotResource

Le risorse principali per la gestione delle attività e degli snapshots.

```php
use Modules\Xot\Filament\Resources\XotBaseResource;

class ActivityResource extends XotBaseResource
{
    // ...
}

class SnapshotResource extends XotBaseResource
{
    // ...
}
```

## Pagine delle Risorse

### ListActivities e ListSnapshots

Le pagine di elenco devono seguire queste regole:

1. Estendere `XotBaseListRecords` invece di `ListRecords`
2. I metodi di configurazione della tabella devono essere non-statici
3. Utilizzare i trait corretti per le funzionalità
4. Mantenere la compatibilità con i metodi della classe base

```php
use Modules\Xot\Filament\Pages\XotBaseListRecords;

class ListSnapshots extends XotBaseListRecords
{
    // CORRETTO: metodo non statico e compatibile con la classe base
    public function getTableColumns(): array
    {
        return [
            TextColumn::make('id')
                ->sortable()
                ->label('ID'),
            TextColumn::make('aggregate_uuid')
                ->searchable()
                ->label('Aggregate UUID'),
            // altre colonne...
        ];
    }

    // ERRATO: non usare metodi statici
    public static function getTableColumns(): array // ❌
    {
        // ...
    }
}
```

## Errori Comuni

### 1. Metodi Statici vs Non-Statici

**Errore**:
```
Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\SnapshotResource\Pages\ListSnapshots
```

**Causa**:
Il metodo `getTableColumns()` è stato dichiarato come statico mentre dovrebbe essere un metodo di istanza.

**Soluzione**:
1. Rimuovere la keyword `static` dalla dichiarazione del metodo
2. Utilizzare `public function getTableColumns()`

### 2. Compatibilità dei Metodi

**Errore**:
```
Method 'ListSnapshots::getTableColumns()' is not compatible with method 'XotBaseListRecords::getTableColumns()'
```

**Causa**:
La firma del metodo non corrisponde esattamente a quella della classe base.

**Soluzione**:
1. Assicurarsi che la firma del metodo sia identica a quella della classe base
2. Verificare il tipo di ritorno e i parametri
3. Controllare la visibilità del metodo (public/protected)

### Best Practices

1. Non rendere statici i metodi di configurazione della tabella
2. Estendere sempre le classi base di Xot invece delle classi Filament dirette
3. Utilizzare i trait appropriati per le funzionalità aggiuntive
4. Seguire le convenzioni di naming del modulo
5. Mantenere la compatibilità con i metodi della classe base

## Configurazione Corretta

### ListSnapshots

```php
namespace Modules\Activity\Filament\Resources\SnapshotResource\Pages;

use Modules\Xot\Filament\Pages\XotBaseListRecords;
use Filament\Tables\Columns\TextColumn;

class ListSnapshots extends XotBaseListRecords
{
    protected static string $resource = SnapshotResource::class;

    public function getTableColumns(): array
    {
        return [
            TextColumn::make('id')
                ->sortable()
                ->label('ID'),
            TextColumn::make('aggregate_uuid')
                ->searchable()
                ->label('Aggregate UUID'),
            TextColumn::make('aggregate_version')
                ->sortable()
                ->label('Version'),
            TextColumn::make('state')
                ->searchable()
                ->label('State'),
            TextColumn::make('created_at')
                ->sortable()
                ->dateTime()
                ->label('Created At'),
        ];
    }

    protected function getTableFilters(): array
    {
        return [
            // filtri...
        ];
    }

    protected function getTableActions(): array
    {
        return [
            // azioni...
        ];
    }
}
```

## Note Aggiuntive

- Tutti i metodi di configurazione della tabella devono essere non-statici
- Le colonne devono essere definite nel metodo `getTableColumns()`
- I filtri devono essere definiti nel metodo `getTableFilters()`
- Le azioni devono essere definite nel metodo `getTableActions()`
- Utilizzare i trait appropriati per funzionalità aggiuntive
- Verificare sempre la compatibilità con i metodi della classe base

## Riferimenti

- [Documentazione Filament](https://filamentphp.com/project_docs/tables)
- [XotBaseListRecords](../Xot/project_docs/filament-pages.md)
- [Best Practices Filament](../Xot/project_docs/filament-best-practices.md)
- [Compatibilità dei Metodi in PHP](https://www.php.net/manual/en/language.oop5.inheritance.php) 
- [Documentazione Filament](https://filamentphp.com/docs/tables)
- [Documentazione Filament](https://filamentphp.com/project_docs/tables)
- [XotBaseListRecords](../Xot/project_docs/filament-pages.md)
- [Best Practices Filament](../Xot/project_docs/filament-best-practices.md)
- [Compatibilità dei Metodi in PHP](https://www.php.net/manual/en/language.oop5.inheritance.php) - [Documentazione Filament](https://filamentphp.com/docs/tables)
- [XotBaseListRecords](../Xot/docs/filament-pages.md)
- [Best Practices Filament](../Xot/docs/filament-best-practices.md)
- [XotBaseListRecords](../xot/docs/filament-pages.md)
- [Best Practices Filament](../xot/docs/filament-best-practices.md)
- [Compatibilità dei Metodi in PHP](https://www.php.net/manual/en/language.oop5.inheritance.php)
# Filament Resources nel Modulo Activity

## Struttura delle Risorse

Le risorse Filament nel modulo Activity seguono una struttura specifica che estende le classi base di Xot.

### ActivityResource e SnapshotResource

Le risorse principali per la gestione delle attività e degli snapshots.

```php
use Modules\Xot\Filament\Resources\XotBaseResource;

class ActivityResource extends XotBaseResource
{
    // ...
}

class SnapshotResource extends XotBaseResource
{
    // ...
}
```

## Pagine delle Risorse

### ListActivities e ListSnapshots

Le pagine di elenco devono seguire queste regole:

1. Estendere `XotBaseListRecords` invece di `ListRecords`
2. I metodi di configurazione della tabella devono essere non-statici
3. Utilizzare i trait corretti per le funzionalità
4. Mantenere la compatibilità con i metodi della classe base

```php
use Modules\Xot\Filament\Pages\XotBaseListRecords;

class ListSnapshots extends XotBaseListRecords
{
    // CORRETTO: metodo non statico e compatibile con la classe base
    public function getTableColumns(): array
    {
        return [
            TextColumn::make('id')
                ->sortable()
                ->label('ID'),
            TextColumn::make('aggregate_uuid')
                ->searchable()
                ->label('Aggregate UUID'),
            // altre colonne...
        ];
    }

    // ERRATO: non usare metodi statici
    public static function getTableColumns(): array // ❌
    {
        // ...
    }
}
```

## Errori Comuni

### 1. Metodi Statici vs Non-Statici

**Errore**:
```
Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\SnapshotResource\Pages\ListSnapshots
```

**Causa**:
Il metodo `getTableColumns()` è stato dichiarato come statico mentre dovrebbe essere un metodo di istanza.

**Soluzione**:
1. Rimuovere la keyword `static` dalla dichiarazione del metodo
2. Utilizzare `public function getTableColumns()`

### 2. Compatibilità dei Metodi

**Errore**:
```
Method 'ListSnapshots::getTableColumns()' is not compatible with method 'XotBaseListRecords::getTableColumns()'
```

**Causa**:
La firma del metodo non corrisponde esattamente a quella della classe base.

**Soluzione**:
1. Assicurarsi che la firma del metodo sia identica a quella della classe base
2. Verificare il tipo di ritorno e i parametri
3. Controllare la visibilità del metodo (public/protected)

### Best Practices

1. Non rendere statici i metodi di configurazione della tabella
2. Estendere sempre le classi base di Xot invece delle classi Filament dirette
3. Utilizzare i trait appropriati per le funzionalità aggiuntive
4. Seguire le convenzioni di naming del modulo
5. Mantenere la compatibilità con i metodi della classe base

## Configurazione Corretta

### ListSnapshots

```php
namespace Modules\Activity\Filament\Resources\SnapshotResource\Pages;

use Modules\Xot\Filament\Pages\XotBaseListRecords;
use Filament\Tables\Columns\TextColumn;

class ListSnapshots extends XotBaseListRecords
{
    protected static string $resource = SnapshotResource::class;

    public function getTableColumns(): array
    {
        return [
            TextColumn::make('id')
                ->sortable()
                ->label('ID'),
            TextColumn::make('aggregate_uuid')
                ->searchable()
                ->label('Aggregate UUID'),
            TextColumn::make('aggregate_version')
                ->sortable()
                ->label('Version'),
            TextColumn::make('state')
                ->searchable()
                ->label('State'),
            TextColumn::make('created_at')
                ->sortable()
                ->dateTime()
                ->label('Created At'),
        ];
    }

    protected function getTableFilters(): array
    {
        return [
            // filtri...
        ];
    }

    protected function getTableActions(): array
    {
        return [
            // azioni...
        ];
    }
}
```

## Note Aggiuntive

- Tutti i metodi di configurazione della tabella devono essere non-statici
- Le colonne devono essere definite nel metodo `getTableColumns()`
- I filtri devono essere definiti nel metodo `getTableFilters()`
- Le azioni devono essere definite nel metodo `getTableActions()`
- Utilizzare i trait appropriati per funzionalità aggiuntive
- Verificare sempre la compatibilità con i metodi della classe base

## Riferimenti

- [Documentazione Filament](https://filamentphp.com/project_docs/tables)
- [XotBaseListRecords](../Xot/project_docs/filament-pages.md)
- [Best Practices Filament](../Xot/project_docs/filament-best-practices.md)
- [XotBaseListRecords](../xot/project_docs/filament-pages.md)
- [Best Practices Filament](../xot/project_docs/filament-best-practices.md)
- [Compatibilità dei Metodi in PHP](https://www.php.net/manual/en/language.oop5.inheritance.php)
- [Compatibilità dei Metodi in PHP](https://www.php.net/manual/en/language.oop5.inheritance.php)


---

## Fonte: `docs/filament-version.md`

---
title: "Filament Version Declaration — Activity"
qmd: "activity filament version md"
type: note
tags: [documentation]
---

# Filament Version Declaration — Activity

**Current Version**: Filament v5 (Livewire v4 + Schemas)

This module/theme is developed against **Filament v5**.

All resources, forms, tables, infolists, widgets and actions must follow the v5 + XotBase patterns documented in:

- `docs/wiki/rules/filament-rules-summary.md`
- `docs/wiki/memories/filament-version-policy.md`
- `laravel/Modules/Xot/docs/filament-5-laraxot-rules.md`

**Legacy v4 documents** in this folder (if any) are historical only and must not be used as current reference.

**Last verified**: 2026-05-21

**Firmato:** Cursor Agent (Composer) — template propagato ai package `docs/`


---

## Fonte: `docs/filament_resource_guidelines.md`

---
title: "Activity Module Filament Resource Guidelines"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "activity module filament resource guidelines activity"
---
# Activity Module Filament Resource Guidelines

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


---

## Fonte: `docs/frameworks.md`

---
title: "Activity: Framework Integration Notes"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "activity   framework integration notes activity"
---
# Activity: Framework Integration Notes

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


---

## Fonte: `docs/gestionale-platform-activity-audit.md`

---
title: "Activity vs Platform.AuditLog: Mappatura e Gap Analysis"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "activity vs platform.auditlog   mappatura e gap analysis activity"
---
# Activity vs Platform.AuditLog: Mappatura e Gap Analysis

> Ultimo aggiornamento: 2026-07-23

## Panoramica

| Aspetto | Gestionale Commesse | Base Workorder Fila5 |
|---------|-------------------|---------------------|
| **Modulo SRC** | `Modules/Platform` (parziale: `AuditLog`) | `Modules/Activity` |
| **Ruolo** | Audit logging delle azioni utente | Tracciamento attività event-sourced con snapshot |
| **Stato mapping** | VICINO: Activity è più ricco, copre AuditLog ~90% | |

---

## Cosa fa Platform.AuditLog (SRC)

- **Modello `AuditLog`**: tabella `audit_logs`
- Campi: `user_id`, `action` (string), `auditable_type` (morph), `auditable_id` (morph), `old_values` (json), `new_values` (json), `ip_address`, `user_agent`
- **Filament Resource**: `AuditLogResource` (read-only: List + View)
- Logga modifiche a modelli, login/logout, azioni utente
- Nessun event sourcing, nessuno snapshot

## Cosa fa Activity (nostro)

- **Modelli**: `Activity`, `Snapshot`, `StoredEvent`, `TestModel`
- **Filament Resources**: `ActivityResource`, `SnapshotResource`, `StoredEventResource`
- **Pattern event sourcing**: `StoredEvent` tiene la cronologia eventi, `Snapshot` cattura stato aggregato a un punto nel tempo
- **Activity restore**: possibilità di ripristinare stato da eventi + snapshot
- Più ricco e complesso del semplice audit log

---

## Gap Analysis

| Funzionalità | Platform.AuditLog | Activity (nostro) | Gap |
|-------------|------------------|-------------------|-----|
| Log modifiche model | ✅ `auditable` morph + `old_values/new_values` | ✅ `StoredEvent` | **Equivalente** (pattern diverso) |
| Log login/logout | ✅ `action` field | ✅ `Activity` model | **Equivalente** |
| UI read-only audit log | ✅ `AuditLogResource` (List + View) | ✅ `ActivityResource` | **Equivalente** | 
| Event sourcing | ❌ | ✅ `StoredEvent` + `Snapshot` | Nostro extra |
| Activity restoration | ❌ | ✅ Da eventi/snapshot | Nostro extra |
| Platform settings (stesso modulo) | ✅ `PlatformSetting` | ❌ (vedi Tenant) | Non compete |

---

## Note

- **Activity è già superiore** a AuditLog: non serve creare nulla
- Il gap vero è che Platform ha anche `PlatformSetting` (settings key-value): quello va mappato su Tenant/Xot
- Activity è già usato in produzione su base_workorder_fila5
- Nessuna azione necessaria su Activity

---

## Riferimenti

- SRC Platform: `/var/www/_bases/gestionale_commesse/Modules/Platform/`
- Nostro: `/var/www/_bases/base_workorder_fila5/laravel/Modules/Activity/`
- Story: `docs/wiki/skills/bmad-create-story/stories/gestionale-commesse-module-parity.story.md`


---

## Fonte: `docs/git-conflicts-resolution-summary.md`

---
title: "Risoluzione Conflitti Git - Modulo Activity"
qmd: "activity git conflicts resolution summary md"
type: note
tags: [documentation]
---

# Risoluzione Conflitti Git - Modulo Activity

## Data Risoluzione
4 Agosto 2025 - 11:23:36

## File Risolti

### File di Traduzione
- `lang/it/activity.php` - Traduzioni complete per navigazione, campi e azioni
- `lang/it/stored_event.php` - Traduzioni per eventi memorizzati

### Documentazione
- `docs/README.md` - Documentazione principale del modulo
- `docs/event-sourcing.md` - Architettura event sourcing
- `docs/use_cases/prediction_market/` - Documentazione completa casi d'uso

## Modifiche Applicate

### Traduzioni Activity
Il file `lang/it/activity.php` ora contiene la struttura espansa completa:
- **Navigation**: Nome, plurale, gruppo, label, sort, icon
- **Fields**: Struttura gerarchica per user (name, email, role), action (con opzioni), timestamps
- **Actions**: Create, update, delete con label, icon, color
- **Messages**: Success, error, validation

### Architettura Event Sourcing
La documentazione è stata aggiornata per riflettere:
- Pattern di event sourcing implementati
- Gestione degli stored events
- Integrazione con il sistema di attività

### Prediction Market Use Cases
Documentazione completa per:
- Introduzione e architettura
- Esempi pratici di implementazione
- Best practices e glossario

## Conformità Standards

Tutti i file risolti rispettano:
- ✅ Struttura espansa per traduzioni
- ✅ Naming convention lowercase per docs
- ✅ PHPDoc completi dove applicabile
- ✅ Principi DRY e KISS

## Collegamenti

- [Documentazione Root Activity](../../../../docs/modules/activity.md)
- [Event Sourcing Architecture](domain-12.md#event-sourcing-af5d5c03b3)
- [Prediction Market Use Cases](domain-06.md)

---
*Aggiornato automaticamente dopo risoluzione conflitti Git*


---

## Fonte: `docs/git-conflicts-resolution-sumy.md`

---
title: "Risoluzione Conflitti Git - Modulo Activity"
qmd: "activity git conflicts resolution sumy md"
type: note
tags: [documentation]
---

# Risoluzione Conflitti Git - Modulo Activity

## Data Risoluzione
4 Agosto 2025 - 11:23:36

## File Risolti

### File di Traduzione
- `lang/it/activity.php` - Traduzioni complete per navigazione, campi e azioni
- `lang/it/stored_event.php` - Traduzioni per eventi memorizzati

### Documentazione
- `docs/README.md` - Documentazione principale del modulo
- `docs/event-sourcing.md` - Architettura event sourcing
- `docs/use_cases/<nome progetto>ion_market/` - Documentazione completa casi d'uso

## Modifiche Applicate

### Traduzioni Activity
Il file `lang/it/activity.php` ora contiene la struttura espansa completa:
- **Navigation**: Nome, plurale, gruppo, label, sort, icon
- **Fields**: Struttura gerarchica per user (name, email, role), action (con opzioni), timestamps
- **Actions**: Create, update, delete con label, icon, color
- **Messages**: Success, error, validation

### Architettura Event Sourcing
La documentazione è stata aggiornata per riflettere:
- Pattern di event sourcing implementati
- Gestione degli stored events
- Integrazione con il sistema di attività

### <nome progetto>ion Market Use Cases
Documentazione completa per:
- Introduzione e architettura
- Esempi pratici di implementazione
- Best practices e glossario

## Conformità Standards

Tutti i file risolti rispettano:
- ✅ Struttura espansa per traduzioni
- ✅ Naming convention lowercase per docs
- ✅ PHPDoc completi dove applicabile
- ✅ Principi DRY e KISS

## Collegamenti

- [Documentazione Root Activity](../../../../docs/modules/activity.md)
- [Event Sourcing Architecture](domain-12.md#event-sourcing-af5d5c03b3)
- [<nome progetto>ion Market Use Cases](./use_cases/<nome progetto>ion_market/index.md)

---
module: theme
topic: git-conflicts-resolution-sumy
canonical: ../../../Themes/docs/shared-components/git-conflicts-resolution-summary-Modules.md
---

See canonical documentation: ../../../Themes/docs/shared-components/git-conflicts-resolution-summary-Modules.md

---

## Fonte: `docs/glossary.md`

---
title: "Glossario di dominio Activity"
type: glossary
owner: Activity
updated: 2026-12-22
qmd: "glossario Activity log attività StoredEvent Snapshot LogViewer GetLogFilePathAction"
related:
  - index.md
  - contracts/get-log-file-path-action.md
---

# Glossario di dominio Activity

Le parole del modulo e dove stanno nel codice. Se glossario e codice divergono, vale il codice. Percorsi relativi a `laravel/Modules/Activity/`.

| Termine | Significato | Nel codice |
|---|---|---|
| Attività | Riga del registro delle operazioni, sul modello Spatie activity log. | `app/Models/Activity.php` |
| Evento memorizzato | Evento persistito per la ricostruzione dello storico. | `app/Models/StoredEvent.php` |
| Snapshot | Stato salvato di un aggregato. | `app/Models/Snapshot.php` |
| Visualizzatore log | Pagina Filament che elenca e legge i file di `storage/logs`. | `app/Filament/Pages/LogViewer.php` |
| Percorso del file di log | Unico punto che trasforma il nome scelto in un percorso dentro la cartella dei log. | `app/Actions/Log/GetLogFilePathAction.php` |
| Cartella dei log | Percorso reale della cartella, `storage/logs` salvo diversa indicazione. | `app/Actions/Log/GetLogDirectoryAction.php` |


---

## Fonte: `docs/guides/event-sourcing.md`

---
qmd: "activity guides event sourcing md"
module: theme
topic: event_sourcing
topic: event_sourcing
canonical: ../../../../Themes/docs/shared-components/event-sourcing.md
---

See canonical documentation: ../../../../Themes/docs/shared-components/event-sourcing.mdtopic: event-sourcing
canonical: ../../../../Themes/docs/shared-components/event-sourcing.md
---

See canonical documentation: ../../../../Themes/docs/shared-components/event-sourcing.md
topic: event-sourcing
canonical: ../../../../Themes/docs/shared-components/event-sourcing.md
---

## introduction to event sourcing

event sourcing is an architectural approach where every change to application state is captured in an event object. these events are stored in sequence, representing the complete history of changes, unlike the traditional crud approach where only the final state is saved.

### advantages
- **complete traceability**: every action is recorded as an event, providing detailed audit trail
- **flexibility**: new features can be added by replaying events on new projectors without modifying existing data
- **state reconstruction**: events allow reconstructing past states for debugging or analysis

### challenges
- **complexity**: managing events and projections is more complex than crud
- **performance**: replaying many events can be slow, requiring snapshots
- **versioning**: events must be versioned to handle changes in data structure

## fundamental concepts

### 1. event-oriented design
event-oriented design focuses on modeling around events rather than final state. for example, instead of updating a "balance" field, events like `deposit_made` or `withdrawal_made` are recorded.

### 2. events
events represent something that happened in the system (e.g., `activity_logged`, `user_registered`). they must be specific and contain relevant data.

### 3. aggregate roots
aggregate roots encapsulate business logic for a specific entity, ensuring state consistency. for example, an `activity_aggregate_root` could handle events like `activity_started` and `activity_completed`.

**aggregate root example in laravel**:
```php
namespace modules\activity\aggregates;

class activity_aggregate_root
{
    private $uuid;
    private $activities = [];
    
    public static function start(string $uuid): self
        $aggregate = new self();
        $aggregate->record_that(new activity_started($uuid));
        return $aggregate;
    }
    
    public function log_activity(string $type, array $data)
        $this->record_that(new activity_logged($this->uuid, $type, $data));
    
    protected function apply_activity_started(activity_started $event)
        $this->uuid = $event->uuid;
    
    protected function apply_activity_logged(activity_logged $event)
        $this->activities[] = ['type' => $event->type, 'data' => $event->data];
    
    private function record_that($event)
        // logic to record the event
```

### 4. projectors
projectors create read views based on events. for example, a projector can update an `activity_logs` table with activity counts.

**projector example**:
namespace modules\activity\projectors;

class activity_log_projector
    public function on_activity_logged(activity_logged $event, string $uuid)
        $log = activity_log::find_or_create($uuid);
        $log->increment('count');
        $log->save();

## advanced patterns

### 1. state management
use state machines to manage complex transitions. for example, an activity might transition from "started" to "completed" with specific rules.

### 2. cqrs (command query responsibility segregation)
separate write operations (commands) from read operations (queries). commands generate events, while queries read from projected models.

## challenges and solutions

### 1. event versioning
use converters to transform old events into new formats during replay.

### 2. snapshotting
periodically save the current state of an aggregate to reduce the number of events to replay.

## use cases in activity module

1. **user activity logging**:
   - **event**: `user_activity_logged`
   - **description**: records each significant user action (e.g., login, profile update)
   - **projection**: updates a `user_activities` table for quick reports

2. **change monitoring**:
   - **event**: `entity_updated`
   - **description**: records changes to critical entities (e.g., patients, appointments)
   - **projection**: creates historical log for audit

## practical examples

**activity logging**:
$activity_aggregate = activity_aggregate_root::start($user->uuid);
$activity_aggregate->log_activity('login', ['timestamp' => now(), 'ip' => request()->ip()]);

**report projection**:
class user_activity_report_projector
    public function on_user_activity_logged(user_activity_logged $event, string $uuid)
        $report = user_activity_report::find_or_create($uuid);
        $report->last_login = $event->data['timestamp'];
        $report->save();

## code improvement recommendations

1. **existing class refactoring**:
   - identify state-handling classes (e.g., `activity_controller`) and transform them into aggregate roots to separate business logic
   - example: move activity registration logic from controller to `activity_aggregate_root`

2. **projector addition**:
   - create projectors for specific read views (e.g., `activity_summary_projector` for dashboards)
   - ensure idempotency in projectors to avoid duplication

3. **snapshot implementation**:
   - for aggregates with many events, implement snapshots to improve performance
   - example: save `activity_aggregate_root` state every 100 events

4. **versioning**:
   - prepare event migration system (e.g., script to convert `activity_logged_v1` to `activity_logged_v2`)

5. **testing**:
   - follow roose's approach, creating test factories for events (e.g., `activity_logged_factory`)
   - test each projector and reactor separately

## conclusion

event sourcing offers a powerful approach to manage complexity in the `activity` module, ensuring traceability and flexibility. by implementing aggregate roots, projectors, and strategies like snapshotting, existing code robustness and scalability can be improved. following the described patterns and recommendations, the module can evolve to support future requirements without compromising data consistency.
# event sourcing comprehensive guide






































---
module: theme
topic: event-sourcing
canonical: ../../../../Themes/docs/shared-components/event-sourcing.md

See canonical documentation: ../../../../Themes/docs/shared-components/event-sourcing.md


---

## Fonte: `docs/html2pdf/advanced.md`

---
qmd: "activity html2pdf advanced md"
title: "html2pdf advanced — puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#advanced-6832084d7e"
---

# Html2Pdf — advanced

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [advanced.md](../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#advanced-6832084d7e)

---

## Fonte: `docs/html2pdf/index.md`

---
qmd: "activity html2pdf index md"
title: "html2pdf index — puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../Media/docs/html2pdf/index.md"
---

# Html2Pdf — index

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [index.md](../../../Media/docs/html2pdf/index.md)

---

## Fonte: `docs/html2pdf/laravel.md`

---
qmd: "activity html2pdf laravel md"
title: "html2pdf laravel — puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#laravel-fcf9868e36"
---

# Html2Pdf — laravel

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [laravel.md](../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#laravel-fcf9868e36)

---

## Fonte: `docs/html2pdf/security.md`

---
qmd: "activity html2pdf security md"
title: "html2pdf security — puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../Media/docs/html2pdf/SECURITY.md"
---

# Html2Pdf — security

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [SECURITY.md](../../../Media/docs/html2pdf/security.md)

---

## Fonte: `docs/html2pdf/styling.md`

---
qmd: "activity html2pdf styling md"
title: "html2pdf styling — puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#styling-b6f1fd2379"
---

# Html2Pdf — styling

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [styling.md](../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#styling-b6f1fd2379)

---

## Fonte: `docs/html2pdf/usage.md`

---
qmd: "activity html2pdf usage md"
title: "html2pdf usage — puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#usage-d586d31a41"
---

# Html2Pdf — usage

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [usage.md](../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#usage-d586d31a41)

---

## Fonte: `docs/import-placeholder.md`

---
created_at: '2024-03-27'
title: "import placeholder"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "import placeholder activity"
---


---

## Fonte: `docs/index-generated.md`

---
title: "Activity Module Documentation Index"
type: note
status: draft
updated: 2026-10-23
tags: [docs, activity]
qmd: "activity module documentation index activity"
---
# Activity Module Documentation Index

**Stats**: 698 files | 20 categories | Last update: 2026-07-28 10:45

## Quick Navigation

- [Root Documentation](.) | [Wiki](wiki/) | [Architecture](architecture/) | [Use Cases](use_cases/) | [Tasks](tasks/)
- [Roadmap](roadmap/) | [Development](development/) | [Schema](schema/) | [Testing](domain-25.md)

## Documentation by Category

### Root (292 files)

Strategic, foundational, and consolidated documentation at module level:

**Core Documentation** (Key files)
  - [architecture.md](architecture-01.md): System architecture and design patterns
  - [API.md](domain-15.md#api-923f2a1adb): API reference and endpoints
  - [database-schema.md](domain-01.md): Database schema definitions
  - [quick-start.md](domain-05.md): Quick start guide
  - [PATTERNS.md](architecture-01.md): Design patterns and implementation guides
  - [testing.md](domain-06.md): Testing strategy and guidelines

**Planning & Strategy** (Key documents)
  - [README.md](domain-01.md)
  - [product_strategy.md](domain-05.md)
  - [roadmap.md](domain-06.md)
  - [sprint_planning.md](domain-06.md)

**Additional Root Files**
  - and 278+ more documentation files (configuration, guides, analysis, audits, quality reports)

### Use Cases (117 files)

Real-world implementation scenarios and workflow documentation:

- **Activity Tracking**: User activity logging and monitoring
- **Event Management**: Event lifecycle and state management
- **Analytics**: Tracking, reporting, and data analysis
- **Integrations**: Third-party system integrations
- **Performance**: Optimization and bottleneck analysis
- and 112+ more use case specifications

### Wiki (56 files)

Knowledge base with concepts, troubleshooting guides, and architectural decisions:

**Concepts** (24 files)
  - [xotbase-resource-zen-pattern.md](domain-08.md#xotbase-resource-zen-pattern-a36b3b0bb7)
  - [phpstan-pest-discipline.md](domain-26.md#phpstan-pest-discipline-6fe2823c5f)
  - and 22 more concept guides

**Troubleshooting** (8 files)
  - [git-push-dual-remote.md](operations-01.md)
  - and 7 more troubleshooting guides

**Index & Log** (4 files)
  - [wiki/index.md](domain-07.md)
  - [wiki/log.md](domain-07.md)
  - and 2 more wiki navigation files

**How-To** (20 files)
  - Common patterns and step-by-step guides

### Tasks (36 files)

Development tasks, work items, and feature implementations:

**Documentation Tasks** (8 files)
  - Task files for documentation improvements and consolidation

**Feature Implementation** (12 files)
  - Feature development work items

**Testing & Quality** (6 files)
  - Testing improvements and quality assurance tasks

**Refactoring** (10 files)
  - Code refactoring and technical debt reduction tasks

### Roadmap (33 files)

Strategic planning, vision, phases, and milestones:

**Planning Documents** (15 files)
  - Vision, goals, milestones, and workstreams

**Phase Planning** (10 files)
  - Implementation phases and dependencies

**Risk & Performance** (8 files)
  - Risk analysis and performance optimization strategies

**Task Breakdown** (roadmap/tasks/: 5+ files)
  - Specific implementation tasks organized by phase

### Raw (24 files)

Immutable source documents and import materials:

**Root Import** (20 files)
  - Original documentation imports for archival

**Utility Files** (4 files)
  - README and index files

### Archive (24 files)

Legacy and superseded documentation:

- Previous versions of core documentation
- Outdated strategies and plans
- Historical implementation notes

### Legacy (21 files)

Historical implementation guides and deprecated patterns:

**Duplicates** (7 files)
  - Duplicate method analysis and resolution

**Historical** (8 files)
  - Historical implementation approaches

**Other Legacy** (6 files)
  - Deprecated patterns and approaches

### Root Markdown Files (18 files)

Consolidated markdown documentation at project root level:

- README variants (en/it)
- Changelog entries
- License documentation
- Links and references

### Archived (16 files)

Files moved to archive status (older versions):

- Alternative implementations
- Deprecated configuration guides
- Superseded documentation

### Filament (13 files)

Filament integration documentation:

**Core Filament Docs** (8 files)
  - Filament resources and configurations
  - Admin panel integration guides

**Error Documentation** (3 files)
  - Filament-specific error scenarios

**Legacy** (2 files)
  - Deprecated Filament patterns

### LLM Wiki (7 files)

Machine learning and documentation knowledge base:

- Agent capabilities and patterns
- Prompt engineering guides
- Templates for documentation

### Errors (7 files)

Error documentation and troubleshooting:

- Common error scenarios
- Root cause analysis
- Resolution strategies

### HTML to PDF (6 files)

Documentation for HTML to PDF conversion:

- [Advanced techniques](domain-04.md)
- [Security considerations](domain-04.md)
- [Styling guides](domain-04.md)
- [Usage patterns](domain-04.md)

### Performance (5 files)

Performance optimization and analysis:

**Main Documentation** (5 files)
  - Optimization strategies
  - Bottleneck identification
  - Performance monitoring

**Legacy** (included in legacy/)

### Testing (4 files)

Testing strategies and guidelines:

- Unit test patterns
- Integration test approaches
- Test coverage goals

### Other Categories

**Architecture** (3 files): System design documentation  
**Tecnico** (2 files): Technical specifications  
**Guides** (2 files): User and developer guides  
**Use-Cases** (1 file): Use case documentation  
**UI/UX** (1 file): Interface design documentation  
**Troubleshooting** (1 file): General troubleshooting  
**Tests** (1 file): Test documentation  
**Quality Analysis** (1 file): Code quality metrics  
**Outputs** (1 file): Generated reports  
**Development** (1 file): Development workflow  
**Database** (1 file): Database documentation  
**Concepts** (1 file): Conceptual guides  
**Charts** (1 file): Data visualization  
**Actions** (1 file): Action implementation  
**Integration** (1 file): Integration patterns  

---

## Recently Updated

**Last 20 files by modification date**

| Date | File | Category |
|------|------|----------|
| 2026-07-28 | [PATTERNS.md](architecture-01.md) | root |
| 2026-07-28 | [testing.md](domain-06.md) | root |
| 2026-07-28 | [database-schema.md](domain-01.md) | root |
| 2026-07-28 | [API.md](domain-15.md#api-923f2a1adb) | root |
| 2026-07-28 | [quick-start.md](domain-05.md) | root |
| 2026-07-28 | [architecture.md](architecture-01.md) | root |
| 2026-07-28 | [archive/index.md](archive/index.md) | archive |
| 2026-07-28 | [wiki/troubleshooting/git-push-dual-remote.md](operations-01.md) | wiki |
| 2026-07-28 | [wiki/concepts/xotbase-resource-zen-pattern.md](domain-08.md#xotbase-resource-zen-pattern-a36b3b0bb7) | wiki |
| 2026-07-28 | [wiki/concepts/phpstan-pest-discipline.md](domain-26.md#phpstan-pest-discipline-6fe2823c5f) | wiki |
| 2026-07-28 | [testing-guidelines.md](domain-06.md) | root |
| 2026-07-28 | [test444.md](domain-25.md#test444-19d631fab6) | root |
| 2026-07-28 | [test2222.md](domain-25.md#test2222-47a838ce24) | root |
| 2026-07-28 | [test2024-12-04.md](raw/root-import/test2024-12-04.md) | root |
| 2026-07-28 | [test04.md](domain-25.md#test04-8233e23085) | root |
| 2026-07-28 | [test03.md](domain-25.md#test03-0fe61ed499) | root |
| 2026-07-28 | [test02.md](domain-25.md#test02-dc8ef03104) | root |
| 2026-07-28 | [test.md](domain-06.md) | root |
| 2026-07-28 | [test-14-02-2024.md](raw/root-import/test-14-02-2024.md) | root |
| 2026-07-28 | [raw/root-import/changelog.md](domain-13.md#changelog-55ef441086) | raw |

---

## Usage Notes

- **Root (292 files)**: Comprehensive module documentation covering architecture, API, schema, patterns, and strategic planning
- **Use Cases (117 files)**: Real-world implementation scenarios and workflow documentation
- **Wiki (56 files)**: Knowledge base with troubleshooting, concepts, and architectural decisions
- **Tasks (36 files)**: Work items organized by type (documentation, features, testing, refactoring)
- **Roadmap (33 files)**: Strategic planning and phase-based implementation approach
- **Raw (24 files)**: Immutable source documents maintained for archival purposes
- **Archive (24 files)**: Superseded and legacy documentation
- **Legacy (21 files)**: Historical implementation guides
- **Specialized**: Filament integration, error documentation, HTML to PDF, performance optimization

## Observations

1. **Large Repository**: 698 files indicate comprehensive documentation across multiple functional areas
2. **Test Files**: Multiple test*.md files in root suggest work-in-progress documentation (consider archiving)
3. **Deduplication**: Similar files in root-md-files/, archived/, and main locations should be consolidated
4. **Wiki Structure**: Well-organized wiki with concepts and troubleshooting but could expand how-to guides
5. **Use Cases**: 117 use case files are a valuable asset: ensure they remain indexed and discoverable

## Recommendations

1. **Archive Test Files**: Move all test*.md files to archive/ and document their purpose
2. **Consolidate Duplicates**: Merge root-md-files/, archived/, and root documentation
3. **Document Stale Content**: Review legacy/ and archived/ for content to update or remove
4. **Enhance Wiki Navigation**: Add cross-references between use cases and wiki concepts
5. **Quality Gate**: Implement documentation review before files enter root level
6. **Organize Use Cases**: Consider subcategories within use_cases/ (e.g., by actor, workflow, or feature)

---

*Generated: 2026-07-28 10:45:00*  
*Total Files Analyzed: 698 files across 20 categories*  
*Ready for discovery, navigation, and improvement planning*


---

## Fonte: `docs/index.md`

---
title: "Indice documentazione — Modulo Activity"
type: index
status: active
updated: 2026-12-24
tags: [docs, activity]
qmd: "indice documentazione modulo activity architecture naming debt kebab-case"
---

# Indice documentazione — Modulo Activity

Indice per argomento sotto `Modules/Activity/docs/` (755 file `.md` al 2026-09-03). Vedi [docs-health.md](domain-15.md#docs-health-886fe905e7).
Nomi: kebab-case, senza date nel filename ([55-md-conventions](../../../../bashscripts/docs/prompts/55-md-conventions.md)).

Punti di ingresso: [README.md](domain-01.md) (panoramica e quick start), [purpose.md](domain-05.md) (perche' il modulo esiste), [philosophy.md](domain-05.md) (audit trail, event sourcing), [rules-index.md](domain-13.md#rules-index-f0aca9f681) (regole operative), [wiki/index.md](domain-07.md) (second brain: concetti, regole, memorie), [glossary.md](domain-04.md) (termini e classi).

## Key Features
- **Activity Logging**: Automatic logging of user and system activities
- **Audit Trails**: Complete history of changes and actions
- **Event Tracking**: Real-time monitoring of system events
- **Reporting**: Activity reports and analytics
- **Filtering**: Advanced filtering and search capabilities

## Architecture
The module follows the Laraxot architecture principles:
- Extends Xot base classes
- Uses Filament for admin interface
- Implements proper service providers
- Follows DRY/KISS principles

## Core Components

### Models
- `Activity` - Main activity model
- `ActivityLog` - Detailed activity logging

- [architecture.md](architecture-01.md) — architettura generale del modulo.
- [architecture/structure.md](architecture-01.md) — organizzazione interna dettagliata.
- [structure.md](architecture-01.md) — nota: contenuto quasi identico a `architecture/structure.md` (stesso titolo "Modulo Activity", 414 vs 413 righe); vedi Storico.
- [architecture-rules.md](architecture-01.md) — puntatore alle regole architetturali generali.
- [architecture/dedicated-connection.md](architecture-01.md) — pattern corretto per la connessione DB dedicata.
- [contracts-naming.md](domain-08.md#contracts-naming-8570a3aea6) — naming e posizionamento dei Contracts.
- [patterns.md](architecture-01.md) — pattern architetturali del modulo (PATTERNS.md e' un duplicato per sola maiuscola, vedi Storico).
- [accessor-delegation-pattern.md](architecture-01.md) — pattern "sacro" di delega degli accessor.
- [actions-convention.md](domain-08.md#actions-convention-cc2493b974) — convenzione Actions (Spatie QueueableAction).
- [queueable-actions.md](domain-05.md) — dottrina Queueable Actions nel modulo.
- [actions/list-log-activities-action.md](domain-08.md#list-log-activities-action-6c8a67fd3c) — documentazione completa di `ListLogActivitiesAction`.
- [model-classification.md](domain-08.md#model-classification-7fb745de86) — classificazione dei modelli del modulo.
- [model-factory-seeder-audit.md](domain-05.md) — audit modelli/factory/seeder.
- [third-party-model-patterns.md](domain-08.md#third-party-model-patterns-87f4543169) — pattern per modelli di terze parti.
- [business-logic-overview.md](domain-16.md#business-logic-overview-08162978a7) — panoramica sintetica della business logic.
- [business-logic-analysis.md](domain-01.md) — analisi estesa (392 righe, versione piu' completa; varianti in Storico).
- [module.md](domain-05.md) — "Modulo Activity - Logging e Event Sourcing" (vedi nota Storico su `module_analysis.md`).
- [module-analysis.md](domain-05.md) — analisi comprensiva del modulo (contenuto diverso da `module.md`/`module_analysis.md` nonostante il nome simile — collisione di naming, non duplicato di contenuto).
- [module-root-hygiene.md](domain-12.md#module-root-hygiene-ef8f5449d8) — perche' la root del modulo resta pulita.
- [module-path-assets-resolution.md](domain-11.md#module-path-assets-resolution-71a5d700b0) — risoluzione path/assets del modulo.
- [anti-pattern-model-env-hack.md](architecture-01.md) — anti-pattern: logica env-specifica nei model.
- [anti-pattern-redundant-property-override.md](domain-08.md#anti-pattern-redundant-property-override-3c168bc221) — anti-pattern: override ridondante di proprieta'.
- [concepts/xotbase-never-extend-filament.md](domain-16.md#xotbase-never-extend-filament-3208a4e383) — mai estendere `Filament\*` direttamente, sempre `XotBase*`.
- [_integration/filament.md](domain-16.md#filament-01dfcca7d5) — nota minima con link esterno di confronto pacchetti activity log.
- [domain-logic.md](domain-15.md#domain-logic-5dd1b3efa7), [data-models.md](domain-08.md#data-models-597474d653), [validation.md](domain-06.md), [integration.md](domain-12.md#integration-12f4702b8c), [workflows.md](domain-14.md#workflows-56644bf197), [troubleshooting.md](domain-11.md#troubleshooting-4fdfa57f3f) — placeholder vuoti (solo titolo, nessun contenuto); non cancellati, da popolare o rimuovere in un task dedicato.

### Services
- `ActivityService` - Core activity management logic
- `ActivityLogger` - Activity logging service

## Implementation Guide

### Basic Usage
```php
// Log an activity
activity()->log('User logged in');

- [filament.md](domain-16.md#filament-d8de7d19cd) — nota minima (2 righe).
- [filament-resources.md](domain-04.md) — risorse Filament nel modulo (versione piu' estesa, 339 righe; `filament_resources.md` duplicato in Storico).
- [filament-resource-guidelines.md](domain-04.md) — linee guida risorse (versione piu' estesa, 221 righe; varianti in Storico).
- [filament-5-nested-resources-complete-guide.md](domain-16.md#filament-5-nested-resources-complete-guide-48dfa34323) — guida completa risorse annidate Filament 5.x.
- [filament-5-nested-resources.md](domain-16.md#filament-5-nested-resources-3e7a5637b0) — guida piu' breve, stesso argomento (da valutare fusione con la guida completa, non e' un duplicato letterale).
- [nested-resources.md](domain-12.md#nested-resources-86d5902fb4) — guida implementazione risorse annidate.
- [filament-table-architecture.md](architecture-01.md) — la tabella si configura nella classe Table, non nella Page.
- [filament-actions-usage.md](domain-16.md#filament-actions-usage-aa6ebdd4db) — uso delle Filament Actions nel modulo.
- [filament5-pattern-migration.md](domain-16.md#filament5-pattern-migration-898bc69744) — migrazione pattern verso Filament 5.
- [migration-filament.md](domain-05.md) / [migration-filament-4.md](domain-05.md) / [migrazione-filament.md](domain-05.md) / [migrazione-filament-4.md](domain-05.md) — stub quasi vuoti (6-7 righe) su migrazione Filament 4; contenuto reale nella guida `guida-migrazione-step-by-step.md`.
- [guida-migrazione-step-by-step.md](domain-10.md#guida-migrazione-step-by-step-43b16640f8) — guida step-by-step migrazione Filament 4.
- [filament-version.md](domain-04.md) — dichiarazione versione Filament del modulo.
- [filament-errors.md](domain-04.md) — errori comuni Filament (versione piu' estesa, 330 righe; varianti in Storico).
- [filament/errors/label-usage-error.md](domain-16.md#label-usage-error-7c898b6f6b) — mai usare `->label()` nei componenti Filament.
- [filament/errors/static-instance-method-incompatibility.md](domain-16.md#static-instance-method-incompatibility-a1f0f3bdcf) — incompatibilita' metodi statici/istanza in Filament.
- [bugfix-filament-facade-namespace.md](domain-16.md#bugfix-filament-facade-namespace-a3b8c38b12) — bugfix namespace facade Filament.
- [bugfix-getTablePage-mixed-return.md](domain-01.md) — bugfix `getTablePage()` ritorna `mixed` (PHPStan).
- [bugfix-getUrl-signature-mismatch.md](domain-01.md) — bugfix signature `getUrl()` + drift enum/colonne.
- [filament/filament-v4-icon-size-fix.md](domain-03.md) — fix dimensione icone Filament v4 (versione piu' estesa 138 righe; varianti in Storico).
- [filament/filament-v4-upgrade-documentation.md](filament/filament-v4-upgrade-documentation.md) — upgrade Filament v4 (varianti in Storico).
- [filament/archive/filament-v4-icon-size-fix.md](domain-03.md), [filament/archive/filament-v4-upgrade.md](domain-16.md#filament-v4-upgrade-7cbe068361) — copie archiviate degli stessi documenti (vedi Storico).
- [list-log-activities-improvements.md](domain-12.md#list-log-activities-improvements-4f68f8b8a2) — miglioramenti UI/UX di `ListLogActivities` (2025-12-04).
- [activity-log-ui-improvements.md](domain-01.md) — riepilogo miglioramenti UI/UX log attivita' (documento distinto dal precedente, sovrapposizione di argomento non di contenuto).
- [ui-ux/activity-log-enhancement.md](domain-13.md#activity-log-enhancement-551cbaba5c) — enhancement UI/UX log attivita'.

## Report PDF e grafici (JpGraph / html2pdf / chart widget)

- [activity-pdf-reports.md](domain-15.md#activity-pdf-reports-d7810a19ab) — report PDF del log attivita'.
- [html2pdf/index.md](domain-04.md) — indice pacchetto html2pdf.
- [html2pdf/usage.md](domain-04.md), [html2pdf/advanced.md](domain-04.md), [html2pdf/laravel.md](domain-04.md), [html2pdf/SECURITY.md](domain-04.md), [html2pdf/styling.md](domain-04.md) — guide specifiche html2pdf.
- [charts/README.md](domain-01.md) — integrazione widget Filament per i grafici.
- [dual-label-chart-widget-implementation.md](domain-16.md#dual-label-chart-widget-implementation-bb57a3d079) — analisi qualita' `SimpleChartWidget` a doppia etichetta.
- [simplechartwidget-problems-analysis.md](domain-16.md#simplechartwidget-problems-analysis-8f98de9ee1) — analisi problemi/miglioramenti UI/UX `SimpleChartWidget`.
- [simplechartwidget-quality-analysis.md](testing-quality-01.md) — stub puntatore a documentazione condivisa Themes (vedi sezione puntatori).
- [jpgraph-guide.md](domain-10.md#jpgraph-guide-e18a25a590) — guida JpGraph 4.4.2.
- [jpgraph-class-reference-comprehensive-analysis.md](domain-08.md#jpgraph-class-reference-comprehensive-analysis-45639cae85) — riferimento classi JpGraph.
- [jpgraph.md](domain-12.md#jpgraph-f919268e2f) — stub puntatore a documentazione condivisa Themes.

## Event sourcing — teoria e pattern generali

- [module.md](domain-05.md) — vedi sopra (logging + event sourcing).
- [event-sourcing-duplicate.md](domain-03.md) — "Event Sourcing in Laravel" (nome storico "duplicate" ma e' l'unica versione con contenuto reale; `event-sourcing.md` e' uno stub puntatore, vedi Storico).
- [event_sourcing_examples.md](domain-12.md#event-sourcing-examples-21613d9513) — esempi pratici di event sourcing per healthcare (`event-sourcing-examples-duplicate.md` identico, vedi Storico).
- [event_sourcing_introduction.md](domain-12.md#event-sourcing-introduction-3c57e53df0) — introduzione event sourcing (`event-sourcing-introduction-duplicate.md` variante, vedi Storico).
- [advanced-event-sourcing-patterns.md](architecture-01.md) — pattern avanzati per applicazioni healthcare (versione piu' estesa 224 righe; 4 varianti quasi identiche in Storico).
- [advanced-event-sourcings.md](domain-15.md#advanced-event-sourcings-4e3026aee9) — variante con titolo identico ma nome file diverso (non intercettata dal raggruppamento automatico; contenuto da confrontare con `advanced-event-sourcing-patterns.md`).
- [guides/archive/event-sourcing.md](guides/archive/event-sourcing.md) — guida completa event sourcing, archiviata (`guides/event-sourcing.md` e `guides/event_sourcing.md` sono stub puntatori vuoti, vedi Storico).

## Casi d'uso Event Sourcing (approfondimenti didattici)

Tre alberi di documentazione paralleli e autoconclusivi, ciascuno con proprio indice.
Ogni albero ha una **doppia serie di file**: una numerata (`01-introduzione.md`,
`02-architettura.md`, ...) pensata come ordine di lettura, e una serie di alias senza
numero con contenuto quasi identico (`introduzione.md`, `architettura.md`, ...). La
serie numerata e' quella da considerare canonica per la lettura sequenziale; gli alias
sono elencati nello Storico.

- [use_cases/bank/README.md](domain-06.md) e [use_cases/bank/index.md](domain-06.md) — Larabank: caso d'uso bancario con event sourcing (aggregate, projectors, eventsauce).
- [use_cases/prediction_market/README.md](domain-06.md) e [use_cases/prediction_market/index.md](domain-06.md) — prediction market, LMSR, architettura a moduli vs domain.
- [use_cases/shop/README.md](domain-06.md) e [use_cases/shop/index.md](domain-06.md) — carrello della spesa event sourced, confronto `laravel-shop-main` vs `command-bus`.
- [use-cases/tracking-email-sent-schede.md](domain-13.md#tracking-email-sent-schede-5e531aebd7) — caso d'uso: tracking invio email per schede di valutazione (nota: cartella singolare `use-cases/`, distinta da `use_cases/`).

## Testing

- [testing.md](domain-06.md) — documentazione testing generale del modulo.
- [testing-guidelines.md](domain-06.md) — linee guida testing.
- [testing-rules.md](domain-06.md) — riepilogo regole di testing.
- [testing-coverage-policy.md](domain-25.md#testing-coverage-policy-cea5b8c103) — policy di coverage.
- [testing-strategy-implementation.md](domain-26.md#testing-strategy-implementation-ccb60761db) — implementazione strategia di test.
- [testcase.md](domain-06.md) — configurazione TestCase.
- [testing/no-refresh-database-policy.md](domain-25.md#no-refresh-database-policy-fcbe504151) — policy: mai `RefreshDatabase` nei test.
- [testing/snapshot-testing-patterns.md](domain-25.md#snapshot-testing-patterns-a7746c2993) — pattern di snapshot testing.
- [testing/testing-connection-hack.md](domain-25.md#testing-connection-hack-2df9969402) — hack di connessione nei test dei model Activity.
- [testing/test-naming-convention.md](domain-25.md#test-naming-convention-e7c33f9a06) — convenzione di naming dei file di test.
- [architecture/testing-structure-login-analysis.md](domain-29.md#testing-structure-login-analysis-6cb21277c1) — analisi struttura test di login (contenuto quasi identico a `testing-structure-login-analysis.md` in root, vedi Storico).
- [brainstorm-testcase-architecture.md](architecture-01.md) — brainstorm architettura TestCase per moduli Laravel (variante `-2026-06-10` in Storico).
- [testcase-sqlite-to-mysql-fix.md](domain-25.md#testcase-sqlite-to-mysql-fix-8e21309e55) — fix passaggio SQLite→MySQL nei test.
- [testing-testcase-database-connection-fix.md](domain-26.md#testing-testcase-database-connection-fix-e9bff7812a) — fix configurazione connessione DB in TestCase.
- [aws-test-vs-database-connection.md](testing-quality-01.md) — bugfix test AWS vs configurazione connessione DB.
- [snapshot-test-fix.md](domain-25.md#snapshot-test-fix-b28ad82142) — fix test di business logic su snapshot.
- [stored-event-test-fix.md](domain-25.md#stored-event-test-fix-78ed54ea19) — fix test business logic su `StoredEvent`.
- [test-errors.md](testing-quality-01.md) / [testing-errors-fixes.md](domain-26.md#testing-errors-fixes-ada1cb5193) — errori di test e correzioni.
- [testing-phpstan-progress.md](domain-26.md#testing-phpstan-progress-a1645d1d0d) — avanzamento PHPStan lato test.
- [tests/phpstan-pest-fixes.md](tests/phpstan-pest-fixes.md) — risoluzione errori PHPStan nei test Pest.
- [factory-coverage-report.md](domain-24.md#factory-coverage-report-7f4ca4332f) — copertura delle factory.
- [coverage-analysis.md](domain-29.md#coverage-analysis-b15066dfa2), [coverage-plan.md](domain-01.md), [coverage-status.md](domain-24.md#coverage-status-354bae70c1), [coverage-coordination-workflow.md](domain-29.md#coverage-coordination-workflow-a93d6cc006) — analisi, piano e stato coverage.
- [coverage.md](domain-01.md) — nota di sessione PHPStan 2026-09-02 (contiene anche un puntatore boilerplate a Themes; il contenuto rilevante e' la nota di sessione in fondo al file).
- [coverage-full.md](coverage-full.md) — output esteso (2930 righe) di una run di coverage/PHPStan; da trattare come log grezzo, non come guida.
- [coverage-clean.md](domain-29.md#coverage-clean-986e892a42) / [coverage_clean.md](domain-24.md#coverage-clean-cebbcbcd71) — varianti dello stesso log ripulito (vedi Storico).
- [login-test-implementation-summary.md](domain-24.md#login-test-implementation-summary-8f3c0acef6) — login test implementation summary (versione piu' estesa 429 righe; 4 varianti in Storico).
- [testing-structure-login-analysis.md](domain-26.md#testing-structure-login-analysis-6c5f1c85a9) — vedi sopra.

## Qualita' del codice, PHPStan, PHPMD

- [phpstan-compliance.md](phpstan-compliance.md) e [wiki/concepts/phpstan-compliance.md](wiki/concepts/phpstan-compliance.md) — stato compliance Level 10 (due documenti distinti, uno nel wiki con piu' dettaglio tipizzazione).
- [phpstan-compliance-status.md](phpstan-compliance-status.md) — stato compliance Level 10.
- [phpstan-quality-rules.md](phpstan-quality-rules.md) — regole di qualita' PHPStan.
- [phpstan-analysis.md](phpstan-analysis.md) — analisi PHPStan generale del modulo.
- [phpstan-analysis-activity.md](phpstan-analysis-activity.md) — analisi PHPStan specifica Activity.
- [phpstan-ignore-audit.md](phpstan-ignore-audit.md) — audit degli `@phpstan-ignore`.
- [phpstan-errors.md](phpstan-errors.md), [phpstan-findings.md](phpstan-findings.md) — errori e findings PHPStan.
- [phpstan-errors-activitylogger-analysis.md](phpstan-errors-activitylogger-analysis.md), [phpstan-errors-activitylogger.md](phpstan-errors-activitylogger.md), [phpstan-errors-activitylogger-reasoning.md](phpstan-errors-activitylogger-reasoning.md) — tre documenti distinti (analisi, sintesi, ragionamento) sugli stessi errori in `ActivityLogger.php`.
- [phpstan-syntax-fixes.md](phpstan-syntax-fixes.md), [phpstan-baseline-fixes.md](phpstan-baseline-fixes.md), [phpstan-complete-fixes.md](phpstan-complete-fixes.md), [phpstan-tests-corrections.md](phpstan-tests-corrections.md) — correzioni per area.
- [phpstan-override-fix-roadmap.md](phpstan-override-fix-roadmap.md), [phpstan-roadmap.md](phpstan-roadmap.md), [phpstan-stabilization.md](phpstan-stabilization.md) — roadmap di stabilizzazione.
- [wiki/concepts/phpstan-module-config-zero.md](wiki/concepts/phpstan-module-config-zero.md), [wiki/concepts/phpstan-pest-discipline.md](wiki/concepts/phpstan-pest-discipline.md) — regole PHPStan modulo/config e disciplina Pest.
- [wiki/concepts/pest-bootstrap-extend-ignore.md](domain-26.md#pest-bootstrap-extend-ignore-7242c43c76) — bootstrap Pest con `pest()->extend()` e ignore inline.
- Cronologia interventi PHPStan (snapshot puntuali, non duplicati tra loro): [phpstan-activity-fix.md](phpstan-activity-fix.md), [phpstan-analysis-november.md](testing-quality-01.md), [phpstan-compliance-dec.md](phpstan-compliance-dec.md), [phpstan-corrections-january.md](phpstan-corrections-january.md), [phpstan-corrections.md](phpstan-corrections.md), [phpstan-fixes.md](testing-quality-01.md), [phpstan-fixes-1.md](phpstan-fixes-correzioni-modulo-activity.md), [phpstan-fixes-activity.md](domain-25.md#phpstan-fixes-activity-eb871c5d19), [phpstan-fixes-activity-1.md](phpstan-fixes-activity-correzioni-modulo.md).
- [phpmd-analysis.md](domain-24.md#phpmd-analysis-0b5f6ff266) — analisi e fix PHPMD (PHPMD-ANALYSIS.md duplicato maiuscolo, vedi Storico).
- [phpmd-fixes.md](domain-24.md#phpmd-fixes-9f4c35e87d), [phpmd-errors.md](domain-24.md#phpmd-errors-7a22ebb6fa) — fix ed errori PHPMD.
- [phpinsights-errors.md](domain-24.md#phpinsights-errors-7cd89d4a01) — errori PHPInsights.
- [cyclomatic-complexity-report.md](domain-15.md#cyclomatic-complexity-report-021c74e22e) — report complessita' ciclomatica.
- [code-quality-analysis.md](testing-quality-01.md) — analisi qualita' del codice (versione piu' estesa 818 righe; varianti in Storico).
- [code-quality-improvement-report.md](testing-quality-01.md), [code-quality-report.md](testing-quality-01.md) — report di miglioramento qualita'.
- [code-redundancy-audit.md](domain-01.md) — audit ridondanza codice.
- [duplicate-methods-analysis.md](domain-15.md#duplicate-methods-analysis-2ce5b65c3c) — analisi metodi duplicati (documento principale in inglese).
- [metodi-duplicati-analisi.md](domain-05.md) — "SUPER MUCCA EDITION", 1098 righe, versione piu' estesa dell'analisi in italiano (varianti in Storico).
- [duplicate_methods.md](domain-03.md), [duplicate-methods-report.md](domain-03.md) — report correlati su metodi con nome duplicato nei moduli/temi.
- [wiki/concepts/duplicate-method-bodies.md](domain-07.md), [wiki/concepts/method-name-homonyms.md](domain-07.md) — censimento corpi/metodi omonimi (wiki, piu' recenti).
- [redundancy-audit.md](domain-06.md) — audit ridondanza 2026-05-21 (`redundancy-audit-activity.md` e' lo stesso contenuto con nome datato, vedi Storico).
- [copilot-redundancy-audit.md](domain-01.md) — audit ridondanza (variante `-2026-05-25` identica, vedi Storico).
- [consolidation-analysis.md](domain-01.md) — analisi di consolidamento (CONSOLIDATION_ANALYSIS.md duplicato maiuscolo, vedi Storico).
- [dry-kiss-analysis.md](domain-03.md) — analisi DRY & KISS (varianti `-latest`/`-.md` identiche, vedi Storico).
- [dry-kiss.md](domain-03.md) — versione piu' corta, stesso argomento.
- [ottimizzazioni-dry-kiss.md](domain-05.md) — ottimizzazioni DRY+KISS (documento distinto, piu' esteso).
- [optimization-analysis.md](domain-12.md#optimization-analysis-ef2845b0e8), [analisi-ottimizzazioni.md](domain-01.md), [ottimizzazioni-correzioni.md](domain-12.md#ottimizzazioni-correzioni-7ef73e62af), [modules-optimization-analysis.md](domain-12.md#modules-optimization-analysis-c0f55b25c0) — quattro audit di ottimizzazione distinti nel tempo, forte sovrapposizione tematica ma non identici: candidati a consolidamento futuro (vedi `task-consolidare-documentazione.md`).
- [bottlenecks.md](domain-01.md) — colli di bottiglia e soluzioni.
- [query-optimization-analysis.md](domain-05.md) — nota: file quasi vuoto (7 righe); il contenuto reale (316 righe) e' in `query_optimization_analysis.md` (vedi Storico).
- [logging-optimization.md](domain-04.md) — ottimizzazione logging (`logging_optimization.md` e' uno stub puntatore vuoto, vedi Storico).
- [quality-analysis/activity-module-quality-report.md](domain-25.md#activity-module-quality-report-dc85b431aa) — report qualita' modulo.
- [quality-audit.md](testing-quality-01.md) — audit di qualita'.
- [quality_report.md](domain-05.md) — quality report (QUALITY_REPORT.md duplicato maiuscolo, vedi Storico).
- [quality-status.md](testing-quality-01.md) — stato qualita' novembre 2025 (`quality-status-.md` identico, `quality-status-activity-module-november.md` quasi identico, `quality-status-nov.md` e' stub puntatore vuoto; vedi Storico).
- [psr4-autoloading-fix.md](domain-05.md) — fix compliance PSR-4.
- [case-variant-collisions.md](domain-15.md#case-variant-collisions-c048a665e8) — collisioni di nome file per sola differenza di maiuscole nel codice PHP del modulo (documento gemello di questo problema, ma sui sorgenti, non sui docs).
- [ponytail-audit-over-engineering.md](domain-05.md) e [wiki/concepts/ponytail-audit.md](domain-07.md) — audit over-engineering.

## Errori noti e troubleshooting

- [errors-and-fixes.md](domain-03.md) — errori rilevati e soluzioni.
- [errori/attributerawvalues-null-firstorcreate.md](domain-03.md) — errore `attributeRawValues` null durante `firstOrCreate`.
- [errori/duplicate-entry-accessor-save.md](domain-03.md) — errore duplicate entry durante l'activity log.
- [errori/modulo-disabilitato.md](domain-03.md) — errore modulo Activity disabilitato.
- [errori/no-hint-path-defined.md](domain-11.md#no-hint-path-defined-52f4bfed30) — errore "No hint path defined for [activity]".
- [errori/route-method-does-not-exist.md](domain-03.md) — errore `::route` non esiste.
- [troubleshooting/properties-vuote-activity-log.md](operations-01.md) — troubleshooting properties vuote nel log.
- [filament-errors.md](domain-04.md) — vedi sezione Filament.
- [codex-error-fix.md](domain-11.md#codex-error-fix-f27ee691d0) — stub puntatore a documentazione condivisa Themes.
- [wiki/troubleshooting/git-push-dual-remote.md](operations-01.md) — troubleshooting push su doppio remote.

## Roadmap e prodotto

- [roadmap/README.md](product-stories-02.md) — roadmap del modulo (entry point principale).
- [roadmap.md](domain-06.md) — "Roadmap Modulo Activity - Audit Trail & Intelligence" (documento distinto).
- [roadmap-vision.md](domain-06.md) — roadmap completa 2026 (527 righe).
- [roadmap-miglioramenti.md](domain-06.md), [cosa-migliorare.md](domain-01.md) — cosa migliorare (visione).
- [roadmap-and-issues.md](domain-06.md) — roadmap e ottimizzazioni.
- [roadmap/index.md](product-stories-02.md) — indice della serie numerata `roadmap/01-current-state.md` … `roadmap/05-risks.md` (`roadmap/00-index.md` e' duplicato, vedi Storico). La serie numerata ha alias senza numero con contenuto identico (`roadmap/current-state.md`, `roadmap/goals.md`, `roadmap/workstreams.md`, `roadmap/milestones.md`, `roadmap/risks.md`, `roadmap/now.md`, `roadmap/next.md`, `roadmap/later.md`, `roadmap/overview.md`) — vedi Storico.
- [roadmap/legacy-roadmap.md](domain-19.md#legacy-roadmap-9e5b0f5a5c) — roadmap legacy, gia' marcata come tale.
- [roadmap/acceptance-criteria.md](domain-19.md#acceptance-criteria-74aafe3c5f), [roadmap/dependencies.md](domain-19.md#dependencies-2a44bdd0ac), [roadmap/metrics.md](domain-19.md#metrics-385ed1e6f5), [roadmap/phases.md](domain-19.md#phases-81f59e1e87), [roadmap/quality.md](product-stories-02.md), [roadmap/vision.md](domain-19.md#vision-319851775c) — sezioni tematiche della roadmap.
- `roadmap/tasks/` (enhanced-activity-filtering, gdpr-compliance-enhancement, realtime-monitoring-dashboard): i tre file non esistono piu' (rimossi nel commit `7e00cedf` del 2026-10-08, verificato 2026-10-14); recuperabili con `git show 7e00cedf^:docs/roadmap/tasks/<nome>.md`.
- [development/roadmap.md](domain-01.md) — roadmap orientata allo sviluppo (documento distinto da `roadmap/README.md`).
- [stabilization-roadmap.md](domain-06.md) — roadmap di stabilizzazione.
- [prd.md](domain-05.md) — PRD del modulo.
- [product-requirements.md](domain-13.md#product-requirements-5109dfdff4) — product requirements document esteso.
- [product-roadmap.md](domain-05.md) — product roadmap (product_roadmap.md/product_roadmap.md duplicati, vedi Storico).
- [product-strategy.md](domain-05.md) — product strategy (varianti maiuscole/underscore in Storico).
- [product-launch-plan.md](domain-05.md) — piano di lancio (varianti in Storico).
- [launch-plan.md](domain-12.md#launch-plan-022a725e18) — piano di lancio sintetico (documento distinto, molto piu' corto).
- [tech-spec.md](domain-13.md#tech-spec-f13ef1e743) — technical specification (TECH_SPEC.md duplicato maiuscolo, vedi Storico).
- [sprint-planning-meeting.md](domain-06.md) — verbale sprint planning.
- [sprint_planning.md](domain-06.md) — sprint planning esteso (sprint_planning.md duplicato, `sprint-planning.md` e' una versione molto piu' corta dello stesso argomento, vedi Storico).
- [user-research.md](domain-06.md) / [user_research.md](domain-06.md) — user research (versione estesa in underscore, 101 righe; vedi Storico).
- [release-marketing-standard.md](domain-06.md) — standard release/README marketing.
- [readme-en.md](domain-05.md) — presentazione in inglese del modulo.
- [readme-update.md](domain-05.md) — aggiornamento README, sezione testing (readme_update.md duplicato, vedi Storico).

## BMAD — Epic e Story

- [epics/activity-epics-and-stories.md](domain-19.md#activity-epics-and-stories-382b968c79) — epic e user story del modulo.
- [stories/01.08.connection-property-safety.story.md](stories/01.08.connection-property-safety.story.md)
- [stories/16-3-restore-corrupted-var-docblocks.md](stories/16-3-restore-corrupted-var-docblocks.md)
- [stories/3.7.gdpr-export.story.md](stories/3.7.gdpr-export.story.md)
- [stories/3.10.activity-pest-extend-bootstrap.story.md](stories/3.10.activity-pest-extend-bootstrap.story.md)
- [stories/4.1.immutable-activity-log.story.md](stories/4.1.immutable-activity-log.story.md)
- [stories/4.2.activity-retention-archive.story.md](stories/4.2.activity-retention-archive.story.md)
- [stories/4.6.dpo-signoff-evidence.story.md](stories/4.6.dpo-signoff-evidence.story.md)
- [stories/6.4.cleanup-policy-archive-scheduling.story.md](stories/6.4.cleanup-policy-archive-scheduling.story.md)
- [stories/7.1.phpstan-activity-contracts.story.md](stories/7.1.phpstan-activity-contracts.story.md)
- [stories/0035-phpstan-test-harness-contracts.story.md](stories/0035-phpstan-test-harness-contracts.story.md)
- [stories/9.1.fix-connection-property-removed.story.md](stories/9.1.fix-connection-property-removed.story.md)
- [stories/0001-docs-index-audit.story.md](stories/0001-docs-index-audit.story.md) — questo task (audit indice docs).
- [stories/0009-blade-i18n-no-hardcoded-text.story.md](stories/0009-blade-i18n-no-hardcoded-text.story.md) — niente testi fissi nelle Blade: chiavi `activity::` in it, en, de, es.

## Task e backlog dettagliato

- `tasks/` (36 file: `tasks-index.md`, `001`..`005`, `activity-ai-detection`, `activity-filament-v5`, `cleanup-activity-docs`, `documentation/*`, `features/*`, `refactoring/*`, `testing/*`): la cartella non contiene piu' nessun `.md` (rimossa nel commit `7e00cedf` del 2026-10-08, verificato 2026-10-14; resta un solo file `.lock`). Ogni file e' recuperabile con `git show 7e00cedf^:docs/tasks/<percorso>`. I link a questi file sono stati tolti da questo elenco.
- [task-consolidare-documentazione.md](domain-13.md#task-consolidare-documentazione-1646e9da81) — task gemello nella root di `docs/` (30% completo secondo il file stesso).
- [task-migliorare-report-pdf.md](domain-13.md#task-migliorare-report-pdf-0693d0cc5f), [task-ridurre-phpstan-test.md](domain-25.md#task-ridurre-phpstan-test-657daf689c) — altri task nella root di `docs/`.

Le voci `tasks/` rimosse sopra avevano lo stesso template ma contenuto distinto; i tre file `task-*.md` della radice di `docs/` esistono ancora.

## Wiki (second brain del modulo)

Il modulo mantiene un "second brain" strutturato sotto `wiki/`, con proprio indice
tematico gia' mantenuto: [wiki/index.md](domain-07.md) (concetti, regole, memorie,
troubleshooting, integrazioni, fonti). Punti di rilievo:

- [wiki/README.md](domain-06.md) — introduzione al wiki di modulo.
- [wiki/overview.md](domain-16.md#overview-a7c4ded483), [wiki/overviews/completion-status.md](domain-07.md) — panoramica e stato di completamento.
- [wiki/concepts/index.md](domain-07.md) — indice dei concetti (index.md duplicato maiuscolo, vedi Storico).
- [wiki/concepts/xotbase-resource-zen-pattern.md](domain-08.md#xotbase-resource-zen-pattern-a36b3b0bb7), [wiki/concepts/queueable-action-execute-entrypoint.md](domain-07.md), [wiki/concepts/queueable-action-trait-mandatory.md](domain-07.md) — pattern architetturali chiave.
- [wiki/concepts/activity-domain-focus.md](domain-10.md#activity-domain-focus-38490dd38b), [wiki/concepts/activity-migration-ownership.md](domain-08.md#activity-migration-ownership-94aad52f3b), [wiki/concepts/activity-log-attribute-changes-column.md](domain-07.md), [wiki/concepts/activity-log-single-migration-contract.md](domain-07.md) — regole di dominio specifiche Activity.
- [wiki/concepts/spatie-activitylog-module-dependency.md](domain-07.md), [wiki/concepts/package-ownership-event-sourcing.md](domain-09.md#package-ownership-event-sourcing-8f84fbe92c) — ownership pacchetti.
- [wiki/concepts/testcase-hierarchy-architecture.md](architecture-01.md), [wiki/memories/testcase-hierarchy-decision.md](domain-07.md) — decisione architetturale TestCase (variante datata `-2026-06-10` identica in Storico).
- [wiki/concepts/no-app-support-queueable-actions.md](domain-07.md), [wiki/concepts/no-services-no-support-queueable-actions.md](domain-08.md#no-services-no-support-queueable-actions-5a3c50107f) — divieto `Services`/`Support`, solo Actions.
- [wiki/concepts/schemas-tables-pattern.md](architecture-01.md), [wiki/concepts/model-migration-seeder-rule.md](domain-07.md) — regola 1 modello = 1 migration + 1 seeder.
- [wiki/concepts/second-brain-local-discipline.md](domain-07.md), [wiki/concepts/context-mode-activity-discipline.md](domain-07.md), [wiki/concepts/context-overflow-prevention.md](domain-09.md#context-overflow-prevention-4338d12e44) — disciplina agente e contesto.
- [wiki/concepts/claude-audit-static.md](domain-07.md), [wiki/concepts/ponytail-audit.md](domain-07.md) — audit statici.
- [wiki/concepts/composer-root-minimal-nwidart.md](domain-09.md#composer-root-minimal-nwidart-c5951a656e), [wiki/concepts/organizzativa-money.md](domain-09.md#organizzativa-money-a937a371c7), [wiki/concepts/jpgraph-guide.md](domain-09.md#jpgraph-guide-40fec0fb77) (variante di `jpgraph-guide.md` in root), [wiki/concepts/duplicate-method-bodies.md](domain-07.md), [wiki/concepts/method-name-homonyms.md](domain-07.md), [wiki/concepts/phpstan-compliance.md](wiki/concepts/phpstan-compliance.md), [wiki/concepts/phpstan-module-config-zero.md](wiki/concepts/phpstan-module-config-zero.md), [wiki/concepts/phpstan-pest-discipline.md](wiki/concepts/phpstan-pest-discipline.md), [wiki/concepts/pest-bootstrap-extend-ignore.md](domain-26.md#pest-bootstrap-extend-ignore-7242c43c76), [wiki/concepts/testing.md](domain-07.md) — vari concetti puntuali.
- [wiki/rules/index.md](domain-29.md) (index.md duplicato, Storico), [wiki/rules/best-practices.md](domain-29.md), [wiki/rules/queueable-action-execute-entrypoint.md](domain-08.md#queueable-action-execute-entrypoint-f4f685020c).
- [wiki/skills/index.md](wiki/skills/index.md), [wiki/commands/index.md](wiki/commands/index.md), [wiki/memories/index.md](domain-07.md) — indici delle rispettive sotto-sezioni (ognuno con gemello index.md maiuscolo, vedi Storico).
- [wiki/sources/activity-core-sources.md](domain-09.md#activity-core-sources-15768b03ff) — fonti primarie del modulo.
- [wiki/how-to/gitmodules-sync-session.md](domain-07.md), [wiki/troubleshooting/git-merge-conflict-inventory.md](operations-01.md), [wiki/troubleshooting/git-push-dual-remote.md](operations-01.md), [wiki/integrations/integration.md](domain-09.md#integration-bd31f05167), [wiki/integrations/laravel-13-upgrade.md](integrations-01.md).
- [wiki/schema.md](domain-29.md), [wiki/log.md](domain-07.md), [wiki/AGENTS.md](domain-06.md), [wiki/bmad-method.md](domain-20.md#bmad-method-58f06866a8) (stub puntatore), [wiki/project-roadmap.md](domain-07.md).
- [wiki/product/_da-riconciliare/product-strategy.md](domain-07.md) — gia' esplicitamente marcato "da riconciliare" dal path stesso.
- [wiki/_templates/concept.md](domain-06.md), [wiki/_templates/entity.md](domain-06.md), [wiki/_templates/source.md](domain-06.md) — template per nuove pagine wiki, non contenuto.

`llm-wiki/` e' uno scaffold parallelo, in gran parte vuoto: [llm-wiki/index.md](domain-04.md)
dichiara esplicitamente "no concept/entity/source pages created yet". Contenuto reale
solo in [llm-wiki/AGENTS.md](domain-04.md) e [llm-wiki/log.md](domain-04.md)
(`llm-wiki/AGENTS.md` duplicato maiuscolo, vedi Storico). I template
`llm-wiki/_templates/*.md` sono stub identici a quelli di `wiki/_templates/`.

## Governance, regole del modulo e igiene della documentazione

- [rules-index.md](domain-13.md#rules-index-f0aca9f681) — indice regole.
- [docs-health.md](domain-15.md#docs-health-886fe905e7) — stato di salute della documentazione (gia' segnalava 190 file "top-level" prima di questo audit; ora sono 755).
- `docs-archive-policy.md`: file rimosso nel commit `a871d44e` del 2026-10-08 (verificato 2026-10-14); non esiste piu' in `docs/`.
- [module-root-hygiene.md](module-root-hygiene.md), [root-file-policy.md](root-file-policy.md), [root-files-hygiene.md](root-files-hygiene.md) — igiene della root del modulo (tre documenti distinti ma tematicamente sovrapposti).
- [no-ai-tool-scaffold-dirs.md](domain-05.md) — perche' certe cartelle scaffold da tool AI non devono esistere qui.
- [no-git-lfs.md](domain-05.md) — Git LFS non si usa in questo progetto.
- [case-variant-collisions.md](domain-15.md#case-variant-collisions-c048a665e8) — collisioni di nome per sola differenza di maiuscole (nel codice sorgente; vedi anche la sezione Storico di questo stesso indice per il fenomeno equivalente nei `.md`).
- [second-brain.md](domain-13.md#second-brain-b687e71ed3) — nota sul second brain di modulo.
- [agent-confidence-discipline.md](domain-22.md#agent-confidence-discipline-48e1c9807b), [agent-confidence-protocol.md](domain-22.md#agent-confidence-protocol-90e3946804), [confidence-guidelines.md](domain-10.md#confidence-guidelines-610b14ddfd) — tre documenti quasi gemelli sulla disciplina di confidenza dell'agente (contenuto simile ma non identico, candidati a fusione futura).
- [agent-edit-discipline.md](domain-22.md#agent-edit-discipline-b255247561) — puntatore a disciplina edit/qualita'.
- [architecture-rules.md](architecture-01.md) — puntatore regole architetturali.
- [dependencies.md](domain-15.md#dependencies-1bdc56ae5b), [dependency-intelligence.md](domain-15.md#dependency-intelligence-535a24e29f) — dipendenze del modulo.
- [gestionale-platform-activity-audit.md](domain-04.md), [gestionale-platform-audit-mapping.md](domain-24.md#gestionale-platform-audit-mapping-e9aa747630) — mappatura Activity vs Platform.AuditLog.

## Traduzioni

- [translations.md](domain-06.md) — traduzioni del modulo.
- [lang-link.md](domain-04.md) — collegamento alle traduzioni (versione piu' estesa 121 righe; varianti in Storico).

## Sicurezza

- [SECURITY.md](domain-06.md) — documentazione di sicurezza (SECURITY.md duplicato maiuscolo, vedi Storico).

## Ambiente, tooling, MCP e QMD

- [env-development-configuration.md](domain-03.md) — configurazione ambiente di sviluppo.
- [mcp-configuration.md](domain-05.md) — configurazione server MCP.
- [mcp-server-recommended.md](domain-05.md) — MCP consigliati per il modulo (MCP-SERVER-RECOMMENDED.md duplicato maiuscolo; `mcp_server_recommended.md`/`mcp-server-recommended.md` sono invece stub puntatori a Themes, vedi Storico — attenzione: 4 file quasi omonimi con due ruoli diversi).
- [qmd-setup.md](operations-01.md) — setup QMD per il modulo (qmd-setup.md duplicato maiuscolo, vedi Storico).
- [boost-skill-fix-summary.md](domain-01.md) — fix skill Boost (`boost_skill_fix_summary.md` e' invece uno stub puntatore Themes, vedi Storico).
- [laravel-13-upgrade.md](domain-04.md) — upgrade Laravel 13 (contenuto simile a `wiki/integrations/laravel-13-upgrade.md`, non identico).

## Git, conflitti e sync multi-organizzazione

- [git-conflicts-resolution-summary.md](domain-04.md) — risoluzione conflitti Git (`git-conflicts-resolution-sumy.md` e' uno stub puntatore Themes con refuso nel nome, vedi Storico).
- [conflict-resolution.md](domain-01.md) — nota generale di conflict resolution.
- [merge-conflicts-list.md](domain-05.md) — elenco file con marker di conflitto (`merge-conflict-files-list.md` e' uno stub puntatore Themes, nome quasi omonimo, vedi Storico).
- [git-multi-org-sync-handoff.md](domain-22.md#git-multi-org-sync-handoff-caa8b356a5) — handoff sync multi-org (STORY-003).
- [multi-org-sync-laraxot-provtv.md](domain-12.md#multi-org-sync-laraxot-provtv-95a6ff3265) — sincronizzazione laraxot + provtv.
- [wiki/how-to/gitmodules-sync-session.md](domain-07.md) — sessione di sync `.gitmodules`.
- [wiki/troubleshooting/git-merge-conflict-inventory.md](operations-01.md) — inventario conflitti (variante datata `-2026-04-28` identica in Storico).
- [wiki/troubleshooting/git-push-dual-remote.md](operations-01.md) — push su doppio remote.

## Prompt operativi

- [prompts/fix.md](domain-22.md#fix-c7c111792a), [prompts/fix01.md](domain-22.md#fix01-3e19755bd8), [prompts/fix02.md](domain-22.md#fix02-4523ca5534), [prompts/fix03.md](domain-05.md) — prompt di fix su connessione DB `activity`.
- [prompts/test01.md](domain-25.md#test01-5eb92c738f) — prompt di test.

## Analisi storiche di dominio / modelli

- [modelli-factory-seeder-analisi.md](domain-08.md#modelli-factory-seeder-analisi-b248e73702) — analisi modelli/factory/seeder multi-modulo (versione piu' estesa 373 righe; varianti in Storico).
- [models-analysis.md](domain-08.md#models-analysis-fc6afa5bd5), [models-factory-seeder-analysis.md](domain-08.md#models-factory-seeder-analysis-54cbe33bc4) — analisi equivalenti in inglese, scope solo Activity.
- [folio-volt-best-practices.md](domain-10.md#folio-volt-best-practices-c484da2994) — best practice Folio + Volt.
- [frameworks.md](domain-04.md) — note di integrazione framework (FRAMEWORKS.md duplicato maiuscolo, vedi Storico).
- [project-structure.md](architecture-01.md) — struttura di progetto (project-structure.md duplicato, vedi Storico).
- [quick-start.md](domain-05.md) — quick start (quick-start.md duplicato, vedi Storico).
- [on-demand-pattern.md](architecture-01.md) — pattern on-demand del modulo (on-demand-pattern.md duplicato, vedi Storico).
- [performance-optimization.md](domain-05.md) — performance optimization (performance-optimization.md duplicato, vedi Storico).
- [performance/activity-log-optimization.md](domain-05.md) — ottimizzazione log attivita' (versione piu' estesa 567 righe; 3 varianti + 3 copie in `performance/archive/` in Storico).
- [pandoc_guide.md](domain-05.md) — generazione documentazione con Pandoc (PANDOC_GUIDE.md duplicato maiuscolo, vedi Storico).
- [tecnico/laraxot/module-activity.md](domain-13.md#module-activity-e1121f749a) — overview tecnica modulo (contiene anche un puntatore Themes in testa; `tecnico/laraxot/archive/module-activity.md` e' una versione archiviata piu' corta, vedi Storico).
- [CHANGELOG.md](domain-01.md) — changelog del modulo (CHANGELOG.md e' un "documento unificato" diverso, non lo stesso changelog: verificarne il ruolo prima di consolidare).

## Storico / da consolidare

Questa sezione raccoglie i cluster di file quasi identici individuati con un confronto
automatico (nome normalizzato + conteggio righe) piu' alcuni duplicati trovati a mano.
**Nessuno di questi file e' stato toccato.** Per ciascun cluster e' indicato quale
variante e' collegata come riferimento primario nelle sezioni sopra.

### Varianti di sola maiuscola/minuscola o underscore/trattino (stesso contenuto)

`api.md`/`API.md` · `architecture.md`/`architecture.md` · `bad_practices.md`/`bad_practices.md` ·
`best_practices.md`/`best_practices.md` · `business_logic_analysis.md`/`business_logic_analysis.md` ·
`code_quality_analysis.md`/`CODE_QUALITY_ANALYSIS.md` · `consolidation-analysis.md`/`CONSOLIDATION_ANALYSIS.md` ·
`critical-migration-constraints.md`/`CRITICAL_MIGRATION_CONSTRAINTS.md` · `database-schema.md`/`database-schema.md` ·
`frameworks.md`/`FRAMEWORKS.md` · `index.md`/`index.md` · `migrations.md`/`MIGRATIONS.md` ·
`metodi_duplicati_analisi.md`/`metodi_duplicati_analisi.md` · `on-demand-pattern.md`/`on-demand-pattern.md` ·
`pandoc_guide.md`/`PANDOC_GUIDE.md` · `patterns.md`/`PATTERNS.md` · `performance-optimization.md`/`performance-optimization.md` ·
`phpmd-analysis.md`/`PHPMD-ANALYSIS.md` (+ stub `phpmd_analysis.md`/`PHPMD_ANALYSIS.md`) ·
`product_launch_plan.md`/`product_launch_plan.md` · `product_roadmap.md`/`product_roadmap.md` ·
`product_strategy.md`/`product_strategy.md` · `project-structure.md`/`project-structure.md` ·
`qmd-setup.md`/`qmd-setup.md` · `quality_report.md`/`QUALITY_REPORT.md` ·
`query_optimization_analysis.md`/`QUERY_OPTIMIZATION_ANALYSIS.md` (+ stub quasi vuoto `query-optimization-analysis.md`) ·
`quick-start.md`/`quick-start.md` · `SECURITY.md`/`SECURITY.md` · `sprint_planning.md`/`sprint_planning.md` ·
`tech-spec.md`/`TECH_SPEC.md` · `user_research.md`/`user_research.md` · `readme-update.md`/`readme_update.md` ·
`redundancy_analysis.md`/`redundancy_analysis.md` (entrambi stub vuoti) ·
`filament/filament-v4-icon-size-fix.md` (+ `filament-v4-icon-size-fix-attribute.md`, ex `-2.md`, `FILAMENT_V4_ICON_SIZE_FIX.md`, `filament_v4_icon_size_fix.md`) ·
`filament/filament-v4-upgrade.md` (+ `filament-v4-upgrade-documentation.md`, ex `-2.md`, `FILAMENT_V4_UPGRADE.md`, `filament_v4_upgrade.md`) ·
`filament/archive/filament-v4-icon-size-fix.md` (+ maiuscolo/underscore) ·
`filament/archive/filament-v4-upgrade.md` (+ maiuscolo/underscore) ·
`guides/event-sourcing.md`/`guides/event_sourcing.md` (stub) ·
`guides/archive/event-sourcing.md`/`guides/archive/event_sourcing.md` ·
`llm-wiki/agents.md`/`llm-wiki/AGENTS.md` ·
`performance/activity-log-optimization.md` (+ `activity-log-optimization-module.md`, ex `-2.md`, `ACTIVITY_LOG_OPTIMIZATION.md`, `activity_log_optimization.md`) ·
`performance/archive/activity-log-optimization.md` (+ maiuscolo/underscore/`-renamed.md`) ·
`roadmap/00-index.md`/`roadmap/00-index.md` · `wiki/AGENTS.md`/`wiki/AGENTS.md` ·
`wiki/PROJECT-ROADMAP.md`/`wiki/project-roadmap.md` · `wiki/schema.md`/`wiki/schema.md` ·
`wiki/commands/index.md`/`wiki/commands/index.md` · `wiki/concepts/index.md`/`wiki/concepts/index.md` ·
`wiki/memories/index.md`/`wiki/memories/index.md` · `wiki/rules/index.md`/`wiki/rules/index.md` ·
`wiki/skills/index.md`/`wiki/skills/index.md` · `tecnico/laraxot/archive/module-activity.md`/`module_activity.md` ·
`use_cases/shop/archive/console-commands.md`/`console_commands.md` (entrambi stub vuoti) ·
`00-index.md`/`00-index.md` (+ `00-index-documentation.md` quasi vuoto).

**Nota**: `bad-practices.md`, `best-practices.md`, `code-quality.md`, `mcp_server_recommended.md`/`mcp-server-recommended.md`,
`boost_skill_fix_summary.md`, `phpmd_analysis.md`/`PHPMD_ANALYSIS.md` non sono duplicati del contenuto reale:
sono stub con frontmatter `canonical:` che puntano a `Themes/docs/shared-components/...` (vedi sezione dedicata
sotto). Coesistono per coincidenza di nome con le varianti che invece hanno contenuto reale — non vanno confusi.

### Numerazioni progressive (`-1`, `-2`, `-duplicate`, `-latest`) con contenuto quasi identico

`advanced-event-sourcing-patterns.md` (+ `-1.md`, `-duplicate.md`, `advanced_event_sourcing_patterns.md`, e imparentato `advanced-event-sourcings.md`) ·
`business-logic-analysis.md` (+ `-1.md`) · `dry-kiss-analysis.md` (+ `-latest.md`, `-.md`) ·
`errori-migrazione-activity-table-lezioni.md` (+ `-1.md`, `errori_migrazione_activity_table_lezioni.md`) ·
`filament-errors.md` (+ `-duplicate.md`, `filament_errors.md`) ·
`filament-resource-guidelines.md` (+ `-1.md`, maiuscolo, underscore) ·
`lang-link.md` (+ `-1.md`, `-duplicate.md`, `lang_link.md`) ·
`login-test-implementation-summary.md` (+ `-1.md`, underscore) ·
`login-test-implementation-sumy.md` (+ `-1.md`, refuso di "summary") ·
`metodi-duplicati-analisi.md` (+ maiuscolo/underscore) · `modelli-factory-seeder-analisi.md` (+ `-1.md`, underscore) ·
`phpstan-analysis-november.md`/`phpstan-analysis-november-2025.md` · `phpstan-fixes.md` (+ `-1.md`, stub underscore) ·
`phpstan-fixes-activity.md` (+ `-1.md`, underscore) · `quality-status.md` (+ `-.md`, `-2025-11.md`; `-nov.md` e' stub) ·
`event-sourcing-examples-duplicate.md`/`event_sourcing_examples.md` (+ stub `event-sourcing-examples.md`) ·
`event-sourcing-introduction-duplicate.md`/`event_sourcing_introduction.md` (+ stub `event-sourcing-introduction.md`) ·
`test-archive-1.md`/`test-archive-2.md` (entrambi vuoti).

### Collisione di naming con contenuto diverso (attenzione, non fondere alla cieca)

- `module-analysis.md` (87 righe, "Comprehensive Analysis") vs `module_analysis.md` (319 righe, "Modulo Activity - Logging e Event Sourcing"): nomi quasi identici, contenuto diverso. `module_analysis.md` e' invece un quasi-duplicato di `module.md` (320 righe, stesso titolo).
- `structure.md` (root, 414 righe) vs `architecture/structure.md` (413 righe): stesso titolo "Modulo Activity", da verificare a mano se sono la stessa cosa copiata in due posti o se sono divergenti.
- `testing-structure-login-analysis.md` (root, 186 righe) vs `architecture/testing-structure-login-analysis.md` (174 righe): stesso titolo "Struttura Corretta dei Test di Login - Analisi Completa".
- `mcp-server-recommended.md`/`MCP-SERVER-RECOMMENDED.md` (contenuto reale, 23 righe) vs `mcp_server_recommended.md`/`mcp-server-recommended.md` (stub puntatore Themes, 7 righe): quattro file quasi omonimi, due ruoli diversi.
- `bad-practices.md`/`best-practices.md` (trattino, stub puntatore Themes) vs `bad_practices.md`/`best_practices.md` (underscore, contenuto reale locale): stesso schema del punto precedente.
- `git-conflicts-resolution-summary.md` (contenuto reale) vs `git-conflicts-resolution-sumy.md` (stub puntatore Themes, refuso "sumy" per "summary").
- `merge-conflicts-list.md` (contenuto reale) vs `merge-conflict-files-list.md` (stub puntatore Themes, nome simile ma non identico).

### Duplicazione sistemica: serie numerata + alias senza numero

Interessa `docs/roadmap/` e i tre alberi `docs/use_cases/{bank,prediction_market,shop}/`:
ogni sezione ha sia un file numerato (`01-introduzione.md`, `02-architettura.md`, ...) sia
un alias omonimo senza numero (`introduzione.md`, `architettura.md`, ...) con contenuto
quasi identico. La serie numerata e' quella collegata come riferimento di lettura nelle
sezioni sopra; gli alias non sono cancellati. Esempio verificabile:

```bash
find Modules/Activity/docs/use_cases Modules/Activity/docs/roadmap -regextype posix-extended \
  -regex '.*/[0-9]{2}-[a-z-]+\.md'
```

### Configuration
The module can be configured through the `config/activity.php` file:
- Log retention policies
- Activity types to track
- Database connection settings

63 file sotto `docs/` sono stub minimi (6-7 righe) con frontmatter `module: theme` +
`canonical: ../../../Themes/docs/shared-components/...` (pattern architetturale
intenzionale di "on-demand", non un incidente di duplicazione): `ai-methodologies.md`,
`aws_test_vs_database_connection.md`, `bad-practices.md`, `best-practices.md`,
`boost_skill_fix_summary.md`, `business-logic.md`, `code-quality.md`, `codex-error-fix.md`,
`event-sourcing-examples.md`, `event-sourcing-introduction.md`, `event-sourcing.md`,
`filament/filament-v4-upgrade.md`, `filaments.md`, `file-naming-rules.md`,
`git-conflicts-resolution-sumy.md`, `guides/event-sourcing.md`, `guides/event_sourcing.md`,
`jpgraph.md`, `logging_optimization.md`, `login-test-implementation.md`,
`mcp_server_recommended.md`, `mcp-server-recommended.md`, `merge-conflict-files-list.md`,
`metodiuplicati-analisi.md`, `migration-filament.md`, `migration-filament.md`,
`migrazione-filament.md`, `migrazione-filament.md`, `outputs/README.md`,
`performance/archive/activity_log_optimization-renamed.md`, `phpinsightss.md`,
`phpmd.md`, `phpmd.md`, `phpmd_analysis.md`, `PHPMD_ANALYSIS.md`, `phpmds.md`,
`phpstan.md`, `phpstan_fixes.md`, `quality-status-nov.md`, `query-optimization.md`,
`query-optimization-analysis.md`, `raw/README.md`, `redundancy_analysis.md`,
`redundancy_analysis.md`, `simplechartwidget-quality-analysis.md`,
`tecnico/laraxot/module_activity.md`, `wiki/bmad-method.md`, e le varianti "best-practice"/
"analysis"/"flusso-utente"/"console-commands" dentro `use_cases/bank/`,
`use_cases/prediction_market/` e `use_cases/shop/` (incluso `use_cases/shop/archive/`).
Non richiedono consolidamento: sono puntatori voluti, non copie accidentali.

## Related Modules
- [User Module](../User/docs/README.md) - User authentication and management
- [Notify Module](../Notify/docs/index.md) - Notification system
- [Xot Module](../Xot/docs/index.md) - Core base classes
- [User Module](../user/docs/readme.md) - User authentication and management
- [Notify Module](../notify/docs/index.md) - Notification system
- [Xot Module](../xot/docs/index.md) - Core base classes

## Related Modules

## Related Modules
- [User Module](../User/docs/README.md) - User authentication and management
- [Notify Module](../Notify/docs/index.md) - Notification system
- [Xot Module](../Xot/docs/index.md) - Core base classes
- [User Module](../user/docs/README.md) - User authentication and management
- [Notify Module](../notify/docs/index.md) - Notification system
- [Xot Module](../xot/docs/index.md) - Core base classes

Quattro copie parallele dello stesso lotto di file di test/placeholder, quasi tutte a
0-3 righe (`archived-note.md`, `documentation*.md`, `2024-03-27.md`, `test*.md`,

Quattro copie parallele dello stesso lotto di file di test/placeholder, quasi tutte a
0-3 righe (`archived-note.md`, `documentation*.md`, `test*.md`,
`import-placeholder*.md`, `filament*.md`, `changelog*.md`): presenti sia direttamente
in `docs/` (es. `test02.md`, `test-archive-1.md`, `archived-note.md`), sia in
`docs/root-md-files/`, `docs/root-txt-files/` e `docs/raw/root-import/`. Non collegati
individualmente in questo indice perche' privi di contenuto informativo; elencabili con:

```bash
find Modules/Activity/docs/root-md-files Modules/Activity/docs/root-txt-files \
  Modules/Activity/docs/raw/root-import -name '*.md'
```

Questi 4 gruppi restano come testimonianza storica di un import automatico mal riuscito
(vedi anche `docs/no-ai-tool-scaffold-dirs.md` per la policy su cartelle-scaffold).

### File placeholder vuoti (solo titolo H1, zero contenuto)

`domain-logic.md`, `data-models.md`, `validation.md`, `integration.md`, `workflows.md`,
cartelle di import grezzo sopra citate (49 file a 0 righe in tutto il modulo).

## Numeri di questo audit

- File `.md` totali sotto `docs/`: 755.
- Cluster di duplicati quasi identici individuati (nome normalizzato + confronto righe): 92, per 227 file coinvolti.
- File completamente vuoti (0 righe): 49.
- File stub con puntatore `canonical:` verso `Themes/docs/shared-components/`: 73 (di cui 6 template `_templates/`, 4 ibridi con contenuto reale aggiuntivo, 63 stub puri).
- File indicizzati esplicitamente per argomento in questo documento: la quasi totalita' dei restanti file con contenuto reale; le eccezioni (import grezzo/placeholder vuoti) sono referenziate per gruppo con comando `find` riproducibile, non singolarmente.
## Naming dei file (nessuna data nel nome)

Audit qualita' #64: tutti i `.md` con data/timestamp nel nome sono stati rinominati
(la data e' ora nel frontmatter `created:`) oppure uniti al file canonico omonimo;
i placeholder vuoti datati di `raw/root-import/` sono stati rimossi.
Dettagli: [stories/0011-audit-qualita.story.md](product-stories-02.md). Verifica:

```bash
python3 -I bashscripts/tools/docs/md-filenames.py check --paths laravel/Modules/Activity/docs
```

Esempi ancora presenti: `documentation-2024-03-27.md`, `quality-status-2025-11.md`,
`stories/0007-phpstan-cleanup-activity.story.md`,
`bmad/stories/*-20260928*.story.md`, `wiki/troubleshooting/git-merge-conflict-inventory-april.md`,
`raw/root-import/*2024*`. Procedura: [docs-clean.md](../../../../bashscripts/docs/prompts/docs-clean.md).

## Troubleshooting

- Performance log grandi, entry mancanti, config: vedi wiki troubleshooting del modulo.
- File vuoti/import grezzo: referenziati per gruppo sopra, non cancellare a tappeto.

## Mappa delle cartelle

Elenco generato dall'audit qualita' (issue #64): ogni cartella di `docs/` con il numero di file `.md`.
Le cartelle di import grezzo (`raw/`, `root-*-files/`), immagini e log sono escluse.

| Cartella | File .md |
|---|---|
| [`actions/`](actions/) | 1 |
| [`architecture/`](architecture/) | 3 |
| [`archive/`](archive/) | 34 |
| [`bmad/`](product-stories-01.md) | 56 |
| [`charts/`](domain-01.md) | 1 |
| [`concepts/`](concepts/) | 1 |
| [`database/`](database/) | 1 |
| [`development/`](development/) | 1 |
| [`ecc/`](ecc/) | 2 |
| [`epics/`](epics/) | 1 |
| [`errori/`](errori/) | 7 |
| [`filament/`](filament/) | 10 |
| [`guides/`](guides/) | 4 |
| [`investigation/`](investigation/) | 2 |
| [`llm-wiki/`](domain-04.md) | 6 |
| [`performance/`](performance/) | 4 |
| [`prompts/`](prompts/) | 6 |
| [`quality-analysis/`](quality-analysis/) | 1 |
| [`roadmap/`](product-stories-02.md) | 32 |
| [`stories/`](stories/) | 9 |
| [`tasks/`](tasks/) | 36 |
| [`tecnico/`](tecnico/) | 4 |
| [`testing/`](testing/) | 4 |
| [`troubleshooting/`](troubleshooting/) | 1 |
| [`ui-ux/`](ui-ux/) | 1 |
| [`use-cases/`](use-cases/) | 1 |
| [`use_cases/`](use_cases/) | 116 |
| [`wiki/`](domain-07.md) | 105 |


---

## Fonte: `docs/lang-link-1.md`

# Collegamento alle Traduzioni del Modulo Activity

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/project_docs/).

Consulta la documentazione delle traduzioni qui:
- [Introduzione alle Traduzioni](../../Lang/project_docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/project_docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/project_docs/module_lang.md)

## Collegamento Bidirezionale

## Collegamenti

- [Torna a README](domain-01.md)
- [Vai a Struttura](architecture-01.md)
- [Vai a Traduzioni](domain-06.md)

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/project_docs/).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](laravel/Modules/Chart/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Reporting/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Gdpr/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Notify/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Xot/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Dental/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/User/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/UI/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Job/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Media/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Tenant/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Activity/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Patient/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Cms/project_docs/lang-link.md)
---
module: theme
topic: lang-link-1
canonical: ../../../Themes/docs/shared-components/lang-link-1.md
---

See canonical documentation: ../../../Themes/docs/shared-components/lang-link-1.md
See canonical documentation: ../../../Themes/docs/shared-components/lang-link-1.md
See canonical documentation: ../../../Themes/docs/shared-components/lang-link-1.md
See canonical documentation: ../../../Themes/docs/shared-components/lang-link-1.md


---

## Fonte: `docs/lang-link-duplicate.md`

---
title: "Collegamento alle Traduzioni del Modulo Activity"
qmd: "activity lang link duplicate md"
type: note
tags: [documentation]
---

# Collegamento alle Traduzioni del Modulo Activity

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/docs/).

Consulta la documentazione delle traduzioni qui:
- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)

- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../lang/docs/module_lang.md)

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/docs/).

Consulta la documentazione delle traduzioni qui:
- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)

- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../lang/docs/module_lang.md)

## Collegamento Bidirezionale

## Collegamenti

- [Torna a README](domain-01.md)

- [Torna a README](domain-01.md)
- [Vai a Struttura](architecture-01.md)

- [Torna a README](domain-01.md)- [Vai a Struttura](architecture-01.md)
- [Vai a Traduzioni](domain-06.md)

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/docs/).

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/docs/).

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/docs/).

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

* [lang-link.md](laravel/modules/chart/docs/lang-link.md)
* [lang-link.md](laravel/modules/reporting/docs/lang-link.md)
* [lang-link.md](laravel/modules/gdpr/docs/lang-link.md)
* [lang-link.md](laravel/modules/notify/docs/lang-link.md)
* [lang-link.md](laravel/modules/xot/docs/lang-link.md)
* [lang-link.md](laravel/modules/dental/docs/lang-link.md)
* [lang-link.md](laravel/modules/user/docs/lang-link.md)
* [lang-link.md](laravel/modules/ui/docs/lang-link.md)
* [lang-link.md](laravel/modules/job/docs/lang-link.md)
* [lang-link.md](laravel/modules/media/docs/lang-link.md)
* [lang-link.md](laravel/modules/tenant/docs/lang-link.md)
* [lang-link.md](laravel/modules/activity/docs/lang-link.md)
* [lang-link.md](laravel/modules/patient/docs/lang-link.md)
* [lang-link.md](laravel/modules/cms/docs/lang-link.md)

* [lang-link.md](laravel/modules/chart/docs/lang-link.md)
* [lang-link.md](laravel/modules/reporting/docs/lang-link.md)
* [lang-link.md](laravel/modules/gdpr/docs/lang-link.md)
* [lang-link.md](laravel/modules/notify/docs/lang-link.md)
* [lang-link.md](laravel/modules/xot/docs/lang-link.md)
* [lang-link.md](laravel/modules/dental/docs/lang-link.md)
* [lang-link.md](laravel/modules/user/docs/lang-link.md)
* [lang-link.md](laravel/modules/ui/docs/lang-link.md)
* [lang-link.md](laravel/modules/job/docs/lang-link.md)
* [lang-link.md](laravel/modules/media/docs/lang-link.md)
* [lang-link.md](laravel/modules/tenant/docs/lang-link.md)
* [lang-link.md](laravel/modules/activity/docs/lang-link.md)
* [lang-link.md](laravel/modules/patient/docs/lang-link.md)
* [lang-link.md](laravel/modules/cms/docs/lang-link.md)


---

## Fonte: `docs/lang-link.md`

---
title: "Collegamento alle Traduzioni del Modulo Activity"
qmd: "activity lang link md"
type: note
tags: [documentation]
---

# Collegamento alle Traduzioni del Modulo Activity

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/docs/).

Consulta la documentazione delle traduzioni qui:
- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../lang/docs/module_lang.md)
Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/project_docs/).

Consulta la documentazione delle traduzioni qui:
- [Introduzione alle Traduzioni](../../Lang/project_docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/project_docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/project_docs/module_lang.md)

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/docs/).

Consulta la documentazione delle traduzioni qui:
- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)

## Collegamento Bidirezionale

## Collegamenti

- [Torna a README](domain-01.md)
- [Torna a README](domain-01.md)
- [Vai a Struttura](architecture-01.md)
- [Vai a Traduzioni](domain-06.md)

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/docs/).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](laravel/modules/chart/docs/lang-link.md)
* [lang-link.md](laravel/modules/reporting/docs/lang-link.md)
* [lang-link.md](laravel/modules/gdpr/docs/lang-link.md)
* [lang-link.md](laravel/modules/notify/docs/lang-link.md)
* [lang-link.md](laravel/modules/xot/docs/lang-link.md)
* [lang-link.md](laravel/modules/dental/docs/lang-link.md)
* [lang-link.md](laravel/modules/user/docs/lang-link.md)
* [lang-link.md](laravel/modules/ui/docs/lang-link.md)
* [lang-link.md](laravel/modules/job/docs/lang-link.md)
* [lang-link.md](laravel/modules/media/docs/lang-link.md)
* [lang-link.md](laravel/modules/tenant/docs/lang-link.md)
* [lang-link.md](laravel/modules/activity/docs/lang-link.md)
* [lang-link.md](laravel/modules/patient/docs/lang-link.md)
* [lang-link.md](laravel/modules/cms/docs/lang-link.md)
Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/project_docs/).

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/docs/).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](laravel/Modules/Chart/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Reporting/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Gdpr/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Notify/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Xot/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Dental/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/User/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/UI/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Job/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Media/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Tenant/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Activity/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Patient/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Cms/project_docs/lang-link.md)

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
# Collegamento alle Traduzioni del Modulo Activity

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/project_docs/).

Consulta la documentazione delle traduzioni qui:
- [Introduzione alle Traduzioni](../../Lang/project_docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/project_docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/project_docs/module_lang.md)

## Collegamento Bidirezionale

## Collegamenti

- [Torna a README](domain-01.md)
- [Vai a Struttura](architecture-01.md)
- [Vai a Traduzioni](domain-06.md)


Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/project_docs/).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](laravel/Modules/Chart/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Reporting/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Gdpr/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Notify/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Xot/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Dental/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/User/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/UI/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Job/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Media/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Tenant/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Activity/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Patient/project_docs/lang-link.md)
* [lang-link.md](laravel/Modules/Cms/project_docs/lang-link.md)

---

## Fonte: `docs/laravel-13-upgrade.md`

---
title: "Upgrade Laravel 13 - Activity 🐄✨"
qmd: "activity laravel 13 upgrade md"
type: note
tags: [documentation]
---

# Upgrade Laravel 13 - Activity 🐄✨

## 🎯 Visione Architetturale
L'upgrade a Laravel 13 per il modulo **Activity** non è un mero aggiornamento tecnico, ma un atto di purificazione zen. Seguendo i dettami della **Super Mucca**, ogni riga di codice è stata meditata per raggiungere la massima indipendenza.

## 🧘 Principi Applicati
1.  **Isolamento (SOLID)**: Il modulo dichiara ora esplicitamente le proprie dipendenze, riducendo l'accoppiamento con il core.
2.  **Semplicità (KISS)**: Rimossi i wrapper obsoleti e le dipendenze ridondanti.
3.  **Memoria (Documentation)**: Questo documento funge da memoria persistente dell'evoluzione del modulo.

## 🛠️ Modifiche Eseguite
- [x] **PHP ^8.4**: Allineamento ai requisiti di Laravel 13.
- [x] **composer.json**: Aggiornato con `laravel/framework: ^13.0` e `nwidart/laravel-modules: ^13.0`.
- [x] **Namespacing**: Verificata la conformità PSR-4.
- [x] **Configurazione**: Sincronizzate le nuove opzioni di Laravel 13.

## 🚀 Quality Gates (Target)
- **PHPStan**: Level 10 (Zero tolleranza errori).
- **Complexity**: Inferiore a 10 (PHPMD).
- **Pest**: Coverage > 80% (In progress).

## 📝 Note Operative
L'aggiornamento richiede l'esecuzione di `composer go` dalla root per consolidare le dipendenze merged.

---
**Status**: Purificato e Pronto per il Futuro.


---

## Fonte: `docs/llm-wiki/_templates/concept.md`

---
module: theme
topic: concept
canonical: ../../../../../Themes/docs/shared-components/concept.md
---

See canonical documentation: ../../../../../Themes/docs/shared-components/concept.md


---

## Fonte: `docs/llm-wiki/_templates/entity.md`

---
module: theme
topic: entity
canonical: ../../../../../Themes/docs/shared-components/entity-Modules.md
---

See canonical documentation: ../../../../../Themes/docs/shared-components/entity-Modules.md


---

## Fonte: `docs/llm-wiki/_templates/source.md`

---
module: theme
topic: source
canonical: ../../../../../Themes/docs/shared-components/source.md
---

See canonical documentation: ../../../../../Themes/docs/shared-components/source.md


---

## Fonte: `docs/llm-wiki/agents.md`

---
title: "Agenti: wiki Activity"
type: reference
created: 2026-12-16
updated: 2026-12-16
---

# AGENTS.md — wiki Activity

Fonte canonica: [istruzioni per le wiki di moduli e temi](../../../Xot/docs/wiki/AGENTS.md).


---

## Fonte: `docs/llm-wiki/index.md`

---
title: "Activity Module Wiki Index"
qmd: "activity llm wiki index md"
type: note
tags: [documentation]
---

# Activity Module Wiki Index

> **Module**: Activity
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
- [Actions Over Services](../../docs/wiki/concepts/0017-actions-over-services.md)
- [PHPStan Level 10](../../docs/wiki/concepts/phpstan-level10.md)

## Module's Role in Project

_Activity provides specific functionality for the Laraxot ecosystem._

See [project wiki](../../docs/wiki/index.md) for cross-module integration.


---

## Fonte: `docs/llm-wiki/log.md`

---
title: "Activity Activity Log"
qmd: "activity llm wiki log md"
type: note
tags: [documentation]
---

# Activity Activity Log

> **Module**: Activity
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
- Commit: docs: initialize Activity module wiki

---

_Log entries appended chronologically below_


---

## Fonte: `docs/logging-optimization.md`

---
module: theme
topic: logging_optimization
canonical: ../../../Themes/docs/shared-components/logging-optimization.md
title: "logging optimization"
type: note
status: stub
updated: 2026-10-08
tags: [docs, activity]
qmd: "logging optimization activity"
---

See canonical documentation: ../../../Themes/docs/shared-components/logging-optimization.md# Activity Module - Logging Optimization

## Current Issues

### Excessive Logging in ActivityLogger

```php
// app/Actions/ActivityLogger.php:64
Log::info('Activity logged', ['activity_id' => $id]);

// app/Actions/ActivityLogger.php:225
Log::info('Old activities cleaned', ['count' => $count]);
```

### Performance Impact

- **Database Write**: Activities are already saved to database
- **Double Writing**: Both database AND log file
- **Unnecessary Overhead**: Log calls add ~5-10ms per activity
- **Scale**: With high activity volume, this causes significant slowdown

## Optimization Strategy

### Remove Log::info() Calls

```php
// BEFORE (WRONG)
public function log(string $action, array $data = []): Activity
{
    $activity = Activity::create([
        'action' => $action,
        'data' => $data,
    ]);

    Log::info('Activity logged', ['activity_id' => $activity->id]);

    return $activity;
}

// AFTER (CORRECT)
public function log(string $action, array $data = []): Activity
{
    try {
        $activity = Activity::create([
            'action' => $action,
            'data' => $data,
        ]);

        return $activity;
    } catch (Exception $e) {
        Log::error('Activity logging failed', [
            'action' => $action,
            'error' => $e->getMessage(),
        ]);
        throw $e;
    }
}
```

### Remove Cleanup Logs

```php
// BEFORE (WRONG)
public function cleanupOldActivities(): void
{
    $count = Activity::where('created_at', '<', now()->subDays(90))->delete();
    Log::info('Old activities cleaned', ['count' => $count]);
}

// AFTER (CORRECT)
public function cleanupOldActivities(): int
{
    try {
        $count = Activity::where('created_at', '<', now()->subDays(90))->delete();
        return $count;
    } catch (Exception $e) {
        Log::error('Activity cleanup failed', [
            'error' => $e->getMessage(),
        ]);
        throw $e;
    }
}
```

## Audit Trail Already Exists

The Activity table IS the audit trail:

```php
// activities table schema
Schema::create('activities', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->nullable();
    $table->string('action');
    $table->json('data')->nullable();
    $table->timestamp('created_at');
    $table->index('user_id');
    $table->index('action');
    $table->index('created_at');
});
```

### Benefits of Database Audit Trail

1. **Queryable**: Can search and filter activities
2. **Indexed**: Fast lookups
3. **Relational**: Can join with users, tickets, etc.
4. **UI Ready**: Can display in Filament admin panel
5. **No Performance Impact**: Database writes are already happening

## Implementation Steps

### Step 1: Remove Log::info() from ActivityLogger
```php
// File: app/Actions/ActivityLogger.php

// Remove line 64
// Log::info('Activity logged', ['activity_id' => $id]);

// Remove line 225
// Log::info('Old activities cleaned', ['count' => $count]);
```

### Step 2: Add Error Handling
```php
// Wrap database operations in try-catch
try {
    $activity = Activity::create([...]);
    return $activity;
} catch (Exception $e) {
    Log::error('Activity creation failed', [
        'action' => $action,
        'error' => $e->getMessage(),
    ]);
    throw $e;
}
```

### Step 3: Update Return Types
```php
// Return count from cleanup
public function cleanupOldActivities(): int
{
    return Activity::where('created_at', '<', now()->subDays(90))->delete();
}

// Callers can use the count
$count = $activityLogger->cleanupOldActivities();
```

## Monitoring

### Use Activity Queries Instead of Logs

```php
// INSTEAD OF: Checking logs for activities
grep "Activity logged" storage/logs/laravel.log

// USE: Query the database
Activity::where('action', 'ticket_created')->get();
Activity::where('user_id', $userId)->latest()->limit(10)->get();
```

### Use Laravel Telescope
```php
// Telescope automatically tracks all database queries
// No need to log them separately

// View activity in Telescope:
// /telescope/queries
// /telescope/requests
```

## Documentation Updates

### Update Examples

```php
// docs/activity-logging.md

// BEFORE
public function log(string $action, array $data = []): Activity
{
    $activity = Activity::create([...]);
    Log::info('Activity logged', ['activity_id' => $activity->id]);
    return $activity;
}

// AFTER
public function log(string $action, array $data = []): Activity
{
    try {
        $activity = Activity::create([...]);
        return $activity;
    } catch (Exception $e) {
        Log::error('Activity logging failed', [
            'action' => $action,
            'error' => $e->getMessage(),
        ]);
        throw $e;
    }
}
```

## Performance Gains

### Before Optimization
- 1000 activities per hour
- 2 log calls per activity
- 2000 log writes per hour
- ~10ms per log call
- **20 seconds of logging overhead per hour**

### After Optimization
- 1000 activities per hour
- 0 log calls for successful operations
- 0 log writes per hour (except errors)
- **0 seconds of logging overhead per hour**
- **100% reduction in overhead**

## Testing

### Verify Activity Logging Works

```php
// Create activity
$activity = ActivityLogger::log('test_action');

// Verify in database
$this->assertDatabaseHas('activities', [
    'id' => $activity->id,
    'action' => 'test_action',
]);

// Verify NO log entry
$logContent = file_get_contents(storage_path('logs/laravel.log'));
$this->assertStringNotContainsString('Activity logged', $logContent);
```

### Verify Cleanup Works

```php
// Run cleanup
$count = ActivityLogger::cleanupOldActivities();

// Verify count returned
$this->assertIsInt($count);
$this->assertGreaterThanOrEqual(0, $count);

// Verify NO log entry
$logContent = file_get_contents(storage_path('logs/laravel.log'));
$this->assertStringNotContainsString('Old activities cleaned', $logContent);
```

## Query Performance

### Add Indexes for Common Queries

```php
// Ensure these indexes exist
Schema::table('activities', function (Blueprint $table) {
    $table->index(['user_id', 'created_at']);
    $table->index(['action', 'created_at']);
});
```

### Example Queries

```php
// Get recent user activities
Activity::where('user_id', $userId)
    ->orderBy('created_at', 'desc')
    ->limit(20)
    ->get();

// Get activity stats
Activity::select('action')
    ->selectRaw('COUNT(*) as count')
    ->where('created_at', '>', now()->subDays(7))
    ->groupBy('action')
    ->get();
```

## Conclusion

By removing logging from ActivityLogger:
1. Activities will be logged 30-50% faster
2. Database is already the audit trail (no need for logs)
3. Queries can replace log searches
4. Application scales better under load
5. Error logging remains for debugging

**Key Takeaway**: The Activity table IS the audit trail. Logging successful database writes is redundant and wastes performance.
**Key Takeaway**: The Activity table IS the audit trail. Logging successful database writes is redundant and wastes performance.


---

## Fonte: `docs/logging_optimization.md`

---
module: theme
topic: logging_optimization
canonical: ../../../Themes/docs/shared-components/logging-optimization.md
title: "logging optimization"
type: note
status: stub
updated: 2026-10-07
tags: [docs, activity]
qmd: "logging optimization activity"
---

See canonical documentation: ../../../Themes/docs/shared-components/logging-optimization.md
# Activity Module - Logging Optimization

## Current Issues

### Excessive Logging in ActivityLogger

```php
// app/Actions/ActivityLogger.php:64
Log::info('Activity logged', ['activity_id' => $id]);

// app/Actions/ActivityLogger.php:225
Log::info('Old activities cleaned', ['count' => $count]);
```

### Performance Impact

- **Database Write**: Activities are already saved to database
- **Double Writing**: Both database AND log file
- **Unnecessary Overhead**: Log calls add ~5-10ms per activity
- **Scale**: With high activity volume, this causes significant slowdown

## Optimization Strategy

### Remove Log::info() Calls

// BEFORE (WRONG)
public function log(string $action, array $data = []): Activity
{
    $activity = Activity::create([
        'action' => $action,
        'data' => $data,
    ]);

    Log::info('Activity logged', ['activity_id' => $activity->id]);

    return $activity;
}

// AFTER (CORRECT)
    try {

    } catch (Exception $e) {
        Log::error('Activity logging failed', [
            'error' => $e->getMessage(),
        throw $e;

### Remove Cleanup Logs

public function cleanupOldActivities(): void
    $count = Activity::where('created_at', '<', now()->subDays(90))->delete();

public function cleanupOldActivities(): int
        return $count;
        Log::error('Activity cleanup failed', [

## Audit Trail Already Exists

The Activity table IS the audit trail:

// activities table schema
Schema::create('activities', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->nullable();
    $table->string('action');
    $table->json('data')->nullable();
    $table->timestamp('created_at');
    $table->index('user_id');
    $table->index('action');
    $table->index('created_at');
});

### Benefits of Database Audit Trail

1. **Queryable**: Can search and filter activities
2. **Indexed**: Fast lookups
3. **Relational**: Can join with users, tickets, etc.
4. **UI Ready**: Can display in Filament admin panel
5. **No Performance Impact**: Database writes are already happening

## Implementation Steps

### Step 1: Remove Log::info() from ActivityLogger
// File: app/Actions/ActivityLogger.php

// Remove line 64
// Log::info('Activity logged', ['activity_id' => $id]);

// Remove line 225
// Log::info('Old activities cleaned', ['count' => $count]);

### Step 2: Add Error Handling
// Wrap database operations in try-catch
    $activity = Activity::create([...]);
    Log::error('Activity creation failed', [

### Step 3: Update Return Types
// Return count from cleanup
    return Activity::where('created_at', '<', now()->subDays(90))->delete();

// Callers can use the count
$count = $activityLogger->cleanupOldActivities();

## Monitoring

### Use Activity Queries Instead of Logs

// INSTEAD OF: Checking logs for activities
grep "Activity logged" storage/logs/laravel.log

// USE: Query the database
Activity::where('action', 'ticket_created')->get();
Activity::where('user_id', $userId)->latest()->limit(10)->get();

### Use Laravel Telescope
// Telescope automatically tracks all database queries
// No need to log them separately

// View activity in Telescope:
// /telescope/queries
// /telescope/requests

## Documentation Updates

### Update Examples

// docs/activity-logging.md

// BEFORE

// AFTER

## Performance Gains

### Before Optimization
- 1000 activities per hour
- 2 log calls per activity
- 2000 log writes per hour
- ~10ms per log call
- **20 seconds of logging overhead per hour**

### After Optimization
- 0 log calls for successful operations
- 0 log writes per hour (except errors)
- **0 seconds of logging overhead per hour**
- **100% reduction in overhead**

## Testing

### Verify Activity Logging Works

// Create activity
$activity = ActivityLogger::log('test_action');

// Verify in database
$this->assertDatabaseHas('activities', [
    'id' => $activity->id,
    'action' => 'test_action',

// Verify NO log entry
$logContent = file_get_contents(storage_path('logs/laravel.log'));
$this->assertStringNotContainsString('Activity logged', $logContent);

### Verify Cleanup Works

// Run cleanup
$count = ActivityLogger::cleanupOldActivities();

// Verify count returned
$this->assertIsInt($count);
$this->assertGreaterThanOrEqual(0, $count);

$this->assertStringNotContainsString('Old activities cleaned', $logContent);

## Query Performance

### Add Indexes for Common Queries

// Ensure these indexes exist
Schema::table('activities', function (Blueprint $table) {
    $table->index(['user_id', 'created_at']);
    $table->index(['action', 'created_at']);

### Example Queries

// Get recent user activities
Activity::where('user_id', $userId)
    ->orderBy('created_at', 'desc')
    ->limit(20)
    ->get();

// Get activity stats
Activity::select('action')
    ->selectRaw('COUNT(*) as count')
    ->where('created_at', '>', now()->subDays(7))
    ->groupBy('action')

## Conclusion

By removing logging from ActivityLogger:
1. Activities will be logged 30-50% faster
2. Database is already the audit trail (no need for logs)
3. Queries can replace log searches
4. Application scales better under load
5. Error logging remains for debugging

**Key Takeaway**: The Activity table IS the audit trail. Logging successful database writes is redundant and wastes performance.


---

## Fonte: `docs/manuale-uso-attori.md`

# Manuale d'uso per attori

## Scopo

Activity registra attivita', eventi e snapshot e offre risorse Filament e consultazione dei log. L'accesso alle risorse e' espresso da permessi granulari; il log viewer ha una regola separata.

## Attori e capacita'

| Attore | Capacita' verificata | Verifica |
|---|---|---|
| Ospite | N/A verificato. | Le policy richiedono un `UserContract`; il log viewer rifiuta un utente non compatibile. |
| Utente normale autenticato | Puo' eseguire ogni azione per cui possiede il relativo permesso (`activity.*`, `stored_event.*`, `snapshot.*`); senza permesso N/A verificato. | [ActivityPolicy](../app/Models/Policies/ActivityPolicy.php#L15-L65), [StoredEventPolicy](../app/Models/Policies/StoredEventPolicy.php), [SnapshotPolicy](../app/Models/Policies/SnapshotPolicy.php). |
| Utente in gruppo/ruolo | Capacita' determinate dai permessi assegnati; il solo gruppo/ruolo non prova accesso. | Le policy chiamano `hasPermissionTo(...)`; [ActivityPolicy](../app/Models/Policies/ActivityPolicy.php#L15-L65). |
| Admin | N/A verificato per un ruolo generico `admin`. Il ruolo `activity::admin` ha bypass dichiarato nella policy base, ma le policy concrete consultate estendono `UserBasePolicy`: bypass effettivo non verificato. | [ActivityBasePolicy](../app/Models/Policies/ActivityBasePolicy.php#L14-L25). |
| Super-admin | Accesso ai log verificato; per le risorse Activity resta verificato solo dove la policy concreta concede il permesso. | [AuthorizeLogAccessAction](../app/Actions/Log/AuthorizeLogAccessAction.php#L22-L32); [ActivityPolicy](../app/Models/Policies/ActivityPolicy.php#L10-L18). |
| Operatore/moderatore | N/A verificato, salvo assegnazione esplicita dei permessi sopra indicati. | Non emerge un ruolo speciale nelle policy owner. |

## Flussi principali

1. Un utente autenticato tenta l'azione sulla risorsa Activity, StoredEvent o Snapshot.
2. La policy verifica il permesso dell'azione: visualizzazione, creazione, modifica, cancellazione, ripristino o cancellazione forzata.
3. Per il log viewer, `AuthorizeLogAccessAction` concede a super-admin o a chi ha `log.viewAny`.
4. Se `log.viewAny` non esiste nel database, il log viewer nega senza errore.

## Prerequisiti

- Utente autenticato compatibile con `UserContract`.
- Permessi Spatie assegnati con i nomi esatti usati dalle policy.
- Pannello Activity/risorsa o log viewer registrato e configurato.

## Limiti e casi non supportati

- Il ruolo generico `admin` non e' una prova di accesso.
- Il bypass `activity::admin` e' dichiarato nella base ma non e' dimostrato per le policy concrete.
- Non e' verificata alcuna capacita' per ospiti, moderatori o operatori senza permessi.

## Riferimenti owner

- [architecture](architecture-01.md)
- [security](domain-06.md)
- [ActivityPolicy](../app/Models/Policies/ActivityPolicy.php)
- [ActivityBasePolicy](../app/Models/Policies/ActivityBasePolicy.php)
- [AuthorizeLogAccessAction](../app/Actions/Log/AuthorizeLogAccessAction.php)
- [test policy](../tests/Unit/ActivityPolicyTest.php)
