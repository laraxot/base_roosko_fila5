<?php

declare(strict_types=1);

namespace Modules\Job\Actions\Scheduler;

use Cron\CronExpression;
use Illuminate\Console\Scheduling\CallbackEvent;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Modules\Job\Datas\SchedulerStatusData;
use Modules\Job\Filament\Pages\Scheduler;
use Spatie\QueueableAction\QueueableAction;
use Throwable;

/**
 * Cosa e' pianificato nel codice (lo `Schedule` di Laravel, con i comandi di tutti i moduli), quando ripartira' ognuno,
 * se lo scheduler sta davvero girando (battito degli ultimi 2 minuti) e come sta la coda: connessione, lavori in attesa
 * (solo con la coda `database`) e falliti.
 *
 * @see RecordSchedulerHeartbeatAction
 * @see Scheduler
 */
final class ReadSchedulerStatusAction
{
    use QueueableAction;

    /** Oltre questo il battito e' vecchio: lo scheduler non gira. */
    public const int ALIVE_MINUTES = 2;

    public function execute(): SchedulerStatusData
    {
        $path = RecordSchedulerHeartbeatAction::path();
        $beat = File::exists($path) ? trim(File::get($path)) : null;
        try {
            $lastBeat = is_string($beat) && $beat !== '' ? Carbon::parse($beat) : null;
        } catch (Throwable) {
            $lastBeat = null;
        }
        $connection = config('queue.default');
        $connection = is_string($connection) ? $connection : 'sync';

        return new SchedulerStatusData(
            lastBeat: $lastBeat,
            alive: $lastBeat !== null && $lastBeat->greaterThan(Carbon::now()->subMinutes(self::ALIVE_MINUTES)),
            events: $this->events(),
            queueConnection: $connection,
            pendingJobs: $connection === 'database' ? $this->count('jobs') : null,
            failedJobs: $this->count('failed_jobs'),
        );
    }

    /** @return list<array{name: string, expression: string, next: string|null, timezone: string, overlapping: bool, one_server: bool}> */
    private function events(): array
    {
        $events = [];
        foreach (app(Schedule::class)->events() as $event) {
            $timezone = $this->timezone($event->timezone);
            try {
                $next = Carbon::instance((new CronExpression($event->expression))->getNextRunDate('now', 0, false, $timezone))->toIso8601String();
            } catch (Throwable) {
                $next = null;
            }
            $events[] = [
                'name' => $this->name($event),
                'expression' => $event->expression,
                'next' => $next,
                'timezone' => $timezone,
                'overlapping' => ! $event->withoutOverlapping,
                'one_server' => $event->onOneServer,
            ];
        }
        usort($events, static fn (array $a, array $b): int => [$a['next'] ?? '9', $a['name']] <=> [$b['next'] ?? '9', $b['name']]);

        return $events;
    }

    private function timezone(\DateTimeZone|string|null $timezone): string
    {
        if ($timezone instanceof \DateTimeZone) {
            return $timezone->getName();
        }
        $default = config('app.timezone', 'UTC');

        return is_string($timezone) && $timezone !== '' ? $timezone : (is_string($default) ? $default : 'UTC');
    }

    private function name(Event $event): string
    {
        if ($event instanceof CallbackEvent) {
            return (string) ($event->description ?? 'closure');
        }
        $command = (string) $event->command;

        // "'/usr/bin/php' 'artisan' trade:auto ..." -> "trade:auto ...".
        return trim(Str::contains($command, 'artisan') ? Str::after($command, "'artisan'") : $command);
    }

    private function count(string $table): ?int
    {
        try {
            return DB::table($table)->count();
        } catch (Throwable) {
            return null;
        }
    }
}
