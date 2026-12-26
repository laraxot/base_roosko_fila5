<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\ImportResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Support\Enums\FontFamily;
use Illuminate\Database\Eloquent\Model;
use Modules\Job\Filament\Resources\ImportResource\Tables\ImportsTable;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Scheda dell'importazione: prima il riepilogo in parole, poi i dati tecnici, chiusi.
 */
class ImportInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return $this->runSchema('imports', 'import_infolist', [
            'importer' => TextEntry::make('importer')->fontFamily(FontFamily::Mono)->copyable(),
            'file_path' => TextEntry::make('file_path')->fontFamily(FontFamily::Mono)->size('xs')->copyable()->columnSpanFull(),
        ]);
    }

    /**
     * Schema comune a importazioni ed esportazioni; d'istanza perché le etichette automatiche vengono dal file di
     * lingua della classe chiamante (`ExportInfolist` → `export_infolist.php`).
     *
     * @param  array<string, Component|TextEntry>  $technical
     * @return array<string, Component>
     */
    protected function runSchema(string $langFile, string $infolistLangFile, array $technical): array
    {
        return [
            'summary' => Section::make('summary')
                ->heading(ImportsTable::trans($infolistLangFile.'.sections.summary'))
                ->columns(3)
                ->schema([
                    'file_name' => TextEntry::make('file_name')->weight('medium')->placeholder('—'),
                    'subject' => TextEntry::make('subject')
                        ->state(static fn (Model $record): ?string => ImportsTable::describe($record)['subject'])
                        ->placeholder('—'),
                    'user' => TextEntry::make('user')
                        ->state(static fn (Model $record): string => ImportsTable::userLabel($record, $langFile)),
                    'status' => TextEntry::make('status')
                        ->state(static fn (Model $record): string => ImportsTable::trans($langFile.'.status.'.ImportsTable::describe($record)['status']))
                        ->badge()
                        ->color(static fn (Model $record): string => match (ImportsTable::describe($record)['status']) {
                            'completed' => 'success',
                            'completed_with_failures' => 'warning',
                            'not_completed' => 'info',
                        }),
                    'rows' => TextEntry::make('rows')
                        ->state(static fn (Model $record): string => ImportsTable::describe($record)['successful'].' / '.ImportsTable::describe($record)['total']),
                    'failed_rows' => TextEntry::make('failed_rows')
                        ->state(static fn (Model $record): int => ImportsTable::describe($record)['failed'])
                        ->badge()
                        ->color(static fn (Model $record): string => ImportsTable::describe($record)['failed'] > 0 ? 'danger' : 'gray'),
                    'created_at' => TextEntry::make('created_at')->dateTime('d/m/Y H:i:s'),
                    'completed_at' => TextEntry::make('completed_at')->dateTime('d/m/Y H:i:s')->placeholder('—'),
                    'duration' => TextEntry::make('duration')
                        ->state(static fn (Model $record): ?string => ImportsTable::describe($record)['duration'])
                        ->placeholder('—'),
                ]),
            'technical' => Section::make('technical')
                ->heading(ImportsTable::trans($infolistLangFile.'.sections.technical'))
                ->collapsed()
                ->columns(3)
                ->schema([
                    ...$technical,
                    'processed_rows' => TextEntry::make('processed_rows'),
                    'user_id' => TextEntry::make('user_id')->copyable()->placeholder('—'),
                    'id' => TextEntry::make('id'),
                ]),
        ];
    }
}
