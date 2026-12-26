<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\JobBatchResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Modules\Job\Filament\Resources\JobBatchResource\Tables\JobBatchesTable;
use Modules\Job\Models\JobBatch;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Scheda del batch (story Job 0030): niente `options` grezze (closure serializzate illeggibili), ma cosa è e come è andato.
 */
class JobBatchInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'name' => TextEntry::make('name')->state(static fn (JobBatch $record): string => JobBatchesTable::label($record))->weight('medium'),
            'status' => TextEntry::make('status')
                ->state(static fn (JobBatch $record): string => __('job::job_batches.status.'.JobBatchesTable::status($record)))
                ->badge(),
            'progress' => TextEntry::make('progress')
                ->state(static fn (JobBatch $record): string => $record->processedJobs().' / '.$record->total_jobs.' ('.$record->progress().'%)'),
            'failed_jobs' => TextEntry::make('failed_jobs')->badge()->color(static fn (JobBatch $record): string => $record->hasFailures() ? 'danger' : 'gray'),
            'created_at' => TextEntry::make('created_at')->dateTime('d/m/Y H:i:s'),
            'finished_at' => TextEntry::make('finished_at')->dateTime('d/m/Y H:i:s')->placeholder('—'),
            'cancelled_at' => TextEntry::make('cancelled_at')->dateTime('d/m/Y H:i:s')->placeholder('—'),
            'id' => TextEntry::make('id')->copyable(),
        ];
    }
}
