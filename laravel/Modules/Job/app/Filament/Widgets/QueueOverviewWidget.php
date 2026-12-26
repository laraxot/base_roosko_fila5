<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget\Stat;
use Modules\Job\Filament\Resources\FailedJobResource;
use Modules\Job\Filament\Resources\ImportResource;
use Modules\Job\Filament\Resources\JobsWaitingResource;
use Modules\Job\Models\FailedJob;
use Modules\Job\Models\Import;
use Modules\Job\Models\Job;
use Modules\Xot\Filament\Widgets\XotBaseStatsOverviewWidget;

/**
 * Cruscotto della coda (story Job 0031): la dashboard del pannello era vuota. Solo conteggi letti dalle tabelle,
 * ognuno porta alla pagina che li elenca.
 */
class QueueOverviewWidget extends XotBaseStatsOverviewWidget
{
    protected ?string $pollingInterval = '30s';

    /**
     * @return array<int, Stat>
     */
    protected function getStats(): array
    {
        $waiting = Job::query()->whereNull('reserved_at')->count();
        $running = Job::query()->whereNotNull('reserved_at')->count();
        $failed = FailedJob::query()->count();
        $lastImport = Import::query()->latest('created_at')->first();

        return [
            Stat::make(__('job::dashboard.stats.waiting.label'), $waiting)
                ->description(__('job::dashboard.stats.waiting.description', ['running' => $running]))
                ->icon('heroicon-o-queue-list')
                ->url(JobsWaitingResource::getUrl('index')),
            Stat::make(__('job::dashboard.stats.failed.label'), $failed)
                ->description(__($failed > 0 ? 'job::dashboard.stats.failed.some' : 'job::dashboard.stats.failed.none'))
                ->color($failed > 0 ? 'danger' : 'success')
                ->icon('heroicon-o-exclamation-triangle')
                ->url(FailedJobResource::getUrl('index')),
            Stat::make(
                __('job::dashboard.stats.last_import.label'),
                $lastImport?->created_at?->diffForHumans() ?? __('job::dashboard.stats.last_import.none'),
            )
                ->description($lastImport === null ? '' : $lastImport->file_name.' · '.$lastImport->successful_rows.'/'.$lastImport->total_rows)
                ->icon('heroicon-o-arrow-up-tray')
                ->url(ImportResource::getUrl('index')),
        ];
    }
}
