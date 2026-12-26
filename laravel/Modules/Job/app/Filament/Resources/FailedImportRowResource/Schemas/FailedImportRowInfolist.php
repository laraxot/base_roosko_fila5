<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\FailedImportRowResource\Schemas;

use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Modules\Job\Filament\Resources\FailedImportRowResource\Tables\FailedImportRowsTable;
use Modules\Job\Filament\Resources\ImportResource\Tables\ImportsTable;
use Modules\Job\Models\FailedImportRow;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Scheda della riga scartata: importazione, motivo, dati della riga come erano nel file.
 */
class FailedImportRowInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'import' => TextEntry::make('import')
                ->state(static fn (FailedImportRow $record): string => FailedImportRowsTable::importLabel($record))
                ->weight('medium'),
            'subject' => TextEntry::make('subject')
                ->state(static fn (FailedImportRow $record): ?string => FailedImportRowsTable::importSubject($record))
                ->placeholder('—'),
            'created_at' => TextEntry::make('created_at')->dateTime('d/m/Y H:i:s'),
            'validation_error' => TextEntry::make('validation_error')
                ->placeholder(ImportsTable::trans('failed_import_rows.system_error'))
                ->color('danger')
                ->columnSpanFull(),
            'data' => KeyValueEntry::make('data')->columnSpanFull(),
        ];
    }
}
