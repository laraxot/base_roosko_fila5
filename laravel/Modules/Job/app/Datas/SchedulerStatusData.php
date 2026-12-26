<?php

declare(strict_types=1);

namespace Modules\Job\Datas;

use Illuminate\Support\Carbon;
use Modules\Job\Actions\Scheduler\ReadSchedulerStatusAction;
use Spatie\LaravelData\Data;

/**
 * Lo stato di scheduler e coda per la pagina Pianificazione e per chi ci rimanda (es. la Dashboard di Trade).
 *
 * @see ReadSchedulerStatusAction
 */
final class SchedulerStatusData extends Data
{
    /**
     * @param  list<array{name: string, expression: string, next: string|null, timezone: string, overlapping: bool, one_server: bool}>  $events
     */
    public function __construct(
        public ?Carbon $lastBeat,
        public bool $alive,
        public array $events,
        public string $queueConnection,
        public ?int $pendingJobs,
        public ?int $failedJobs,
    ) {
    }

    /** Con la coda `sync` i lavori girano subito, dentro chi li lancia: non serve un worker. */
    public function needsWorker(): bool
    {
        return $this->queueConnection !== 'sync';
    }
}
