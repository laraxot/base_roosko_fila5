<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\JobsWaitingResource\Tables;

use Filament\Tables\Columns\Column;
use Modules\Job\Enums\QueuedJobStateEnum;
use Modules\Job\Filament\Resources\JobResource\Tables\JobsTable;
use Override;

/**
 * I job della coda non ancora presi da un worker (`reserved_at` nullo, filtro in `JobsWaitingResource::getEloquentQuery()`):
 * stesse colonne di `JobsTable` meno «Preso dal worker», stati solo «in attesa» e «programmato».
 *
 * `getTableClass()` la risolve per modello (`Str::plural(class_basename(JobsWaiting::class)).'Table'`).
 */
class JobsWaitingsTable extends JobsTable
{
    /**
     * @return array<string, Column>
     */
    #[Override]
    public function getTableColumns(): array
    {
        $columns = parent::getTableColumns();
        unset($columns['reserved_at']);

        return $columns;
    }

    /**
     * @return array<string, string>
     */
    #[Override]
    protected function stateOptions(): array
    {
        return QueuedJobStateEnum::options(QueuedJobStateEnum::Waiting, QueuedJobStateEnum::Delayed);
    }

    #[Override]
    protected function langKey(): string
    {
        return 'job::jobs_waitings';
    }
}
