<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\JobBatchResource\Tables;

use Carbon\CarbonInterface;
use Filament\Actions\Action;
use Filament\Actions\DeleteBulkAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Artisan;
use Modules\Job\Actions\DescribeJobBatchAction;
use Modules\Job\Models\JobBatch;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

/**
 * Batch leggibili (story Job 0030): cosa sono (anche i batch senza nome di import/export Filament), stato, avanzamento.
 */
class JobBatchesTable extends XotBaseResourceTable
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
            'name' => TextColumn::make('name')
                ->state(static fn (JobBatch $record): string => self::label($record))
                ->weight('medium')
                ->searchable(),
            'status' => TextColumn::make('status')
                ->state(static fn (JobBatch $record): string => __('job::job_batches.status.'.self::status($record)))
                ->badge()
                ->color(static fn (JobBatch $record): string => match (self::status($record)) {
                    'finished' => 'success',
                    'finished_with_failures' => 'warning',
                    'cancelled' => 'gray',
                    default => 'info',
                }),
            'progress' => TextColumn::make('progress')
                ->state(static fn (JobBatch $record): string => $record->processedJobs().' / '.$record->total_jobs.' ('.$record->progress().'%)'),
            'failed_jobs' => TextColumn::make('failed_jobs')
                ->badge()
                ->color(static fn (JobBatch $record): string => $record->hasFailures() ? 'danger' : 'gray')
                ->sortable(),
            'duration' => TextColumn::make('duration')
                ->state(static fn (JobBatch $record): ?string => $record->finished_at !== null && $record->created_at !== null
                    ? $record->created_at->diffForHumans($record->finished_at, ['syntax' => CarbonInterface::DIFF_ABSOLUTE, 'parts' => 2])
                    : null)
                ->placeholder('—'),
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, Action>
     */
    public function getTableHeaderActions(): array
    {
        return [
            'prune_batches' => Action::make('prune_batches')
                ->icon('heroicon-o-trash')
                ->requiresConfirmation()
                ->modalDescription(__('job::job_batches.actions.prune_batches.confirm'))
                ->color('danger')
                ->action(static function (): void {
                    Artisan::call('queue:prune-batches');
                    Notification::make()->success()->title(__('job::job_batches.actions.prune_batches.done'))->send();
                }),
        ];
    }

    /**
     * @return array<string, DeleteBulkAction>
     */
    public function getTableBulkActions(): array
    {
        return [
            'delete' => DeleteBulkAction::make(),
        ];
    }

    public static function label(JobBatch $record): string
    {
        if (filled($record->name)) {
            return (string) $record->name;
        }
        $kind = app(DescribeJobBatchAction::class)->execute($record)['kind'];

        return $kind === null
            ? __('job::job_batches.kinds.unnamed')
            : __('job::job_batches.kinds.'.$kind[0], ['id' => $kind[1]]);
    }

    public static function status(JobBatch $record): string
    {
        return app(DescribeJobBatchAction::class)->execute($record)['status'];
    }
}
