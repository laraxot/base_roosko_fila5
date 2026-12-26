---
title: "Topic filament-errors"
type: digest
status: active
qmd: "digest ceiling 100 filament-errors"
---

# Topic filament-errors

Sintesi automatica di 3 documenti (chiave `filament-errors`).

## Errori Comuni Filament nel Modulo Activity

_Fonte: `filament-errors-2.md`_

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

## Errori Comuni Filament nel Modulo Activity

_Fonte: `filament-errors-duplicate.md`_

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

## Errori Comuni Filament nel Modulo Activity

_Fonte: `filament-errors.md`_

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
