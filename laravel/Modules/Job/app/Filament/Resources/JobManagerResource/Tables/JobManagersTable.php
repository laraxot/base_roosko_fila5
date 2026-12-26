<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\JobManagerResource\Tables;

use Carbon\CarbonInterface;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\Job\Models\JobManager;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

/**
 * Registro delle esecuzioni (`job_managers`): che job, su che coda, quando è partito, quanto è durato e com'è finito.
 *
 * Lo stato è l'accessor `JobManager::status` (in corso / riuscito / fallito). La tabella non ha `created_at`
 * (migration `create_job_manager_table`), quindi niente colonna «Creato il». Oggi nessun codice
 * dell'applicazione scrive in questa tabella: lo dice la tabella vuota.
 */
class JobManagersTable extends XotBaseResourceTable
{
    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->description(self::text('job::job_managers.table.description'))
            ->emptyStateHeading(self::text('job::job_managers.table.empty_heading'))
            ->emptyStateDescription(self::text('job::job_managers.table.empty_description'));
    }

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'status' => TextColumn::make('status')
                ->formatStateUsing(static fn (string $state): string => self::text('job::job_managers.states.'.$state))
                ->badge()
                ->color(static fn (string $state): string => match ($state) {
                    'succeeded' => 'success',
                    'failed' => 'danger',
                    default => 'primary',
                }),
            'name' => TextColumn::make('name')
                ->formatStateUsing(static fn (?string $state): string => class_basename((string) $state))
                ->tooltip(static fn (JobManager $record): ?string => $record->name)
                ->placeholder('—')
                ->weight('medium')
                ->searchable(),
            'queue' => TextColumn::make('queue')->badge()->color('gray')->placeholder('—')->sortable(),
            'started_at' => TextColumn::make('started_at')
                ->since()
                ->dateTimeTooltip('d/m/Y H:i:s')
                ->placeholder('—')
                ->sortable(),
            'duration' => TextColumn::make('duration')
                ->state(static fn (JobManager $record): ?string => self::duration($record))
                ->placeholder('—'),
            'attempt' => TextColumn::make('attempt')->numeric()->sortable(),
            'progress' => TextColumn::make('progress')->suffix('%')->placeholder('—')->visibleFrom('md'),
            'exception_message' => TextColumn::make('exception_message')
                ->limit(120)
                ->tooltip(static fn (JobManager $record): ?string => $record->exception_message)
                ->wrap()
                ->placeholder('—')
                ->visibleFrom('md'),
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * Niente modifica: è un registro scritto dall'esecuzione, non dalle persone.
     *
     * @return array<int|string, Action|ActionGroup>
     */
    public function getTableActions(): array
    {
        return [
            'view' => ViewAction::make()->iconButton(),
            'delete' => DeleteAction::make()->iconButton(),
        ];
    }

    public function getTableBulkActions(): array
    {
        return [
            'delete' => DeleteBulkAction::make(),
        ];
    }

    /** Da `started_at` a `finished_at`; vuoto se il job non è finito o non ha un inizio. */
    public static function duration(JobManager $record): ?string
    {
        if ($record->started_at === null || $record->finished_at === null) {
            return null;
        }

        return $record->started_at->diffForHumans($record->finished_at, ['syntax' => CarbonInterface::DIFF_ABSOLUTE, 'parts' => 2]);
    }

    /**
     * @param  array<string, int|string>  $replace
     */
    private static function text(string $key, array $replace = []): string
    {
        $text = __($key, $replace);

        return is_string($text) ? $text : $key;
    }
}
