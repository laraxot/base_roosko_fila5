<?php

declare(strict_types=1);

namespace Modules\Job\Tests\Feature\Scheduler;

use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Modules\Job\Actions\Scheduler\ReadSchedulerStatusAction;
use Modules\Job\Actions\Scheduler\RecordSchedulerHeartbeatAction;
use Modules\Job\Tests\TestCase;

use function Safe\json_encode;

/*
 * La pagina Pianificazione dice se lo scheduler gira davvero (battito dell'ultimo minuto) e cosa e' pianificato.
 */
uses(TestCase::class);

afterEach(function (): void {
    Carbon::setTestNow();
    File::delete(RecordSchedulerHeartbeatAction::path());
});

it('knows the scheduler is running only while the heartbeat is fresh', function (): void {
    File::delete(RecordSchedulerHeartbeatAction::path());
    expect(app(ReadSchedulerStatusAction::class)->execute()->alive)->toBeFalse()
        ->and(app(ReadSchedulerStatusAction::class)->execute()->lastBeat)->toBeNull();

    Carbon::setTestNow('2026-12-01 10:00:00');
    app(RecordSchedulerHeartbeatAction::class)->execute();
    expect(app(ReadSchedulerStatusAction::class)->execute()->alive)->toBeTrue();

    Carbon::setTestNow('2026-12-01 10:05:00');
    expect(app(ReadSchedulerStatusAction::class)->execute()->alive)->toBeFalse();
});

it('lists the scheduled commands with the heartbeat among them and tells the queue mode', function (): void {
    config(['queue.default' => 'sync']);
    $status = app(ReadSchedulerStatusAction::class)->execute();

    expect(json_encode(array_column($status->events, 'name')))->toContain('job:scheduler-heartbeat')
        ->and($status->queueConnection)->toBe('sync')
        ->and($status->needsWorker())->toBeFalse()
        ->and($status->pendingJobs)->toBeNull();
    expect(collect(app(Schedule::class)->events())->contains(static fn (Event $event): bool => $event->description === 'job:scheduler-heartbeat'))->toBeTrue();
});
