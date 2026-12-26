<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\FailedImportRowResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Modules\Job\Filament\Resources\ImportResource\Tables\ImportsTable;
use Modules\Job\Models\FailedImportRow;
use Modules\Job\Models\Import;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

use function Safe\json_encode;

class FailedImportRowsTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'created_at' => TextColumn::make('created_at')
                ->since()
                ->dateTimeTooltip('d/m/Y H:i:s')
                ->sortable(),
            'import' => TextColumn::make('import')
                ->state(static fn (FailedImportRow $record): string => self::importLabel($record))
                ->description(static fn (FailedImportRow $record): ?string => self::importSubject($record))
                ->weight('medium')
                ->searchable(query: static fn (Builder $query, string $search): Builder => $query->whereIn(
                    'import_id',
                    Import::query()->where('file_name', 'like', '%'.$search.'%')->select('id'),
                )),
            'validation_error' => TextColumn::make('validation_error')
                ->placeholder(ImportsTable::trans('failed_import_rows.system_error'))
                ->color('danger')
                ->wrap()
                ->limit(180)
                ->searchable(),
            'data' => TextColumn::make('data')
                ->state(static fn (FailedImportRow $record): ?string => self::dataSummary($record->data))
                ->placeholder('—')
                ->wrap()
                ->limit(160)
                ->tooltip(static fn (FailedImportRow $record): ?string => self::dataSummary($record->data))
                ->searchable(query: static fn (Builder $query, string $search): Builder => $query->where('data', 'like', '%'.$search.'%')),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->toggleable(isToggledHiddenByDefault: true),
            'id' => IDColumn::make('id')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * Riga del CSV com'era nel file: «intestazione: valore», nell'ordine delle colonne.
     *
     * @param  array<array-key, mixed>|null  $data
     */
    public static function dataSummary(?array $data): ?string
    {
        if ($data === null || $data === []) {
            return null;
        }

        $parts = [];
        foreach ($data as $column => $value) {
            $text = match (true) {
                $value === null => '',
                is_scalar($value) => (string) $value,
                default => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            };
            $parts[] = $column.': '.($text === '' ? '—' : $text);
        }

        return implode(' · ', $parts);
    }

    public static function import(FailedImportRow $record): ?Import
    {
        return $record->import;
    }

    public static function importLabel(FailedImportRow $record): string
    {
        $import = self::import($record);
        if ($import === null) {
            return ImportsTable::trans('failed_import_rows.import_missing', ['id' => (string) $record->import_id]);
        }

        return $import->file_name.' (#'.$import->id.')';
    }

    public static function importSubject(FailedImportRow $record): ?string
    {
        $import = self::import($record);

        return $import === null ? null : ImportsTable::describe($import)['subject'];
    }
}
