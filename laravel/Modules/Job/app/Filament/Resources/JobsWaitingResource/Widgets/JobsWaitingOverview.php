<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\JobsWaitingResource\Widgets;

use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Model;
use Modules\Job\Filament\Resources\JobManagerResource;
use Modules\Job\Filament\Resources\JobsWaitingResource;
use Modules\Job\Traits\FormatSeconds;
use Modules\Xot\Actions\Cast\SafeEloquentCastAction;
use Modules\Xot\Actions\User\GetUserIdsVisibleToViewerAction;
use Modules\Xot\Filament\Widgets\XotBaseStatsOverviewWidget as BaseWidget;
use Override;

class JobsWaitingOverview extends BaseWidget
{
    use FormatSeconds;

    #[Override]
    public static function canView(): bool
    {
        return app(GetUserIdsVisibleToViewerAction::class)->execute() === null;
    }

    /** @return list<Stat> */
    #[Override]
    protected function getStats(): array
    {
        if (! self::canView()) {
            return [];
        }

        $waitingJobsCount = JobsWaitingResource::getEloquentQuery()->count();
        $cast = app(SafeEloquentCastAction::class);

        $runs = JobManagerResource::getEloquentQuery();
        $elapsed = match ($runs->getModel()->getConnection()->getDriverName()) {
            'sqlite' => "strftime('%s', finished_at) - strftime('%s', started_at)",
            'pgsql' => 'EXTRACT(EPOCH FROM (finished_at - started_at))',
            'sqlsrv' => 'DATEDIFF(second, started_at, finished_at)',
            default => 'TIMESTAMPDIFF(SECOND, started_at, finished_at)',
        };

        $aggregatedInfo = $runs
            ->selectRaw("SUM({$elapsed}) AS total_time_elapsed, AVG({$elapsed}) AS average_time_elapsed")
            ->first();

        if (! ($aggregatedInfo instanceof Model)) {
            $averageTime = '0';
            $totalTime = '0';
        } else {
            $averageSeconds = (float) $cast->getStringAttribute($aggregatedInfo, 'average_time_elapsed', '0');
            $totalSeconds = (int) $cast->getStringAttribute($aggregatedInfo, 'total_time_elapsed', '0');

            $averageTime = $averageSeconds > 0.0
                ? (string) ceil($averageSeconds).'s'
                : '0';

            $totalTime = $totalSeconds > 0
                ? $this->formatSeconds($totalSeconds)
                : '0';
        }

        return [
            Stat::make('waiting_jobs', $waitingJobsCount),
            Stat::make('execution_time', $totalTime),
            Stat::make('average_time', $averageTime),
        ];
    }
}
