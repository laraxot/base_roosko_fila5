<?php

declare(strict_types=1);

namespace Modules\Job\Actions\Scheduler;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Modules\Job\Filament\Pages\Scheduler;
use Spatie\QueueableAction\QueueableAction;

/**
 * Il battito dello scheduler: pianificata ogni minuto, scrive l'ora in un file di `storage/framework` (non in cache: con
 * `CACHE_DRIVER=array` la cache non sopravvive al processo e il battito sparirebbe subito). Se il battito e' vecchio, la riga cron
 * `* * * * * php artisan schedule:run` non c'e' o non gira, e nessun comando pianificato (di nessun modulo) parte.
 *
 * @see ReadSchedulerStatusAction
 * @see Scheduler
 */
final class RecordSchedulerHeartbeatAction
{
    use QueueableAction;

    public function execute(): void
    {
        File::put(self::path(), Carbon::now('UTC')->toIso8601String());
    }

    public static function path(): string
    {
        return storage_path('framework/job-scheduler-heartbeat');
    }
}
