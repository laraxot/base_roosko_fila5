<?php

declare(strict_types=1);

use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Carbon;
use Modules\Job\Enums\QueuedJobStateEnum;
use Modules\Job\Filament\Resources\JobManagerResource;
use Modules\Job\Filament\Resources\JobManagerResource\Tables\JobManagersTable;
use Modules\Job\Filament\Resources\JobResource\Tables\JobsTable;
use Modules\Job\Filament\Resources\JobsWaitingResource;
use Modules\Job\Filament\Resources\JobsWaitingResource\Tables\JobsWaitingsTable;
use Modules\Job\Filament\Resources\ScheduleResource\Tables\SchedulesTable;
use Modules\Job\Models\Job;
use Modules\Job\Models\JobManager;
use Modules\Job\Models\Schedule;
use Modules\Job\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\json_encode;

uses(TestCase::class)->group('no-job-db');

/*
 * Le liste della coda e delle pianificazioni: niente pagine di scrittura su righe scritte dal codice,
 * date dagli interi unix della tabella jobs, stato delle pianificazioni dal valore grezzo (tinyint) di `status`.
 */
it('registers only the list page for queued jobs and job runs', function (): void {
    expect(array_keys(JobsWaitingResource::getPages()))->toBe(['index'])
        ->and(array_keys(JobManagerResource::getPages()))->toBe(['index']);
});

it('shows only jobs not yet taken by a worker on the waiting list', function (): void {
    expect(JobsWaitingResource::getEloquentQuery()->getQuery()->wheres)->toContain(['type' => 'Null', 'column' => 'reserved_at', 'boolean' => 'and']);
});

it('drops the worker column and the running states on the waiting list', function (): void {
    expect(array_keys(app(JobsWaitingsTable::class)->getTableColumns()))->not->toContain('reserved_at')
        ->and(array_keys(app(JobsTable::class)->getTableColumns()))->toContain('reserved_at');
});

it('filters the waiting list only by the states it can contain, with the queue labels', function (): void {
    $options = QueuedJobStateEnum::options(QueuedJobStateEnum::Waiting, QueuedJobStateEnum::Delayed);
    $waitingFilter = app(JobsWaitingsTable::class)->getTableFilters()['state'] ?? null;
    $queueFilter = app(JobsTable::class)->getTableFilters()['state'] ?? null;
    Assert::assertInstanceOf(SelectFilter::class, $waitingFilter);
    Assert::assertInstanceOf(SelectFilter::class, $queueFilter);

    expect($waitingFilter->getOptions())->toBe($options)
        ->and(array_keys($options))->toBe(['waiting', 'delayed'])
        ->and(QueuedJobStateEnum::Waiting->getLabel())->not->toStartWith('job::')
        ->and(array_keys($queueFilter->getOptions()))->toBe(['running', 'expired', 'waiting', 'delayed']);
});

it('turns the unix integers of the jobs table into dates', function (): void {
    $job = new Job;
    $job->setRawAttributes(['id' => 1, 'payload' => '{}', 'created_at' => 1_765_700_000, 'available_at' => 1_765_700_000, 'reserved_at' => null]);

    expect(JobsTable::timestamp($job, 'created_at')?->getTimestamp())->toBe(1_765_700_000)
        ->and(JobsTable::timestamp($job, 'reserved_at'))->toBeNull();
});

it('reads the schedule status raw, including the 0 the enum cannot cast', function (mixed $status, ?string $deletedAt, string $expected): void {
    $schedule = new Schedule;
    $schedule->setRawAttributes(['id' => 1, 'status' => $status, 'deleted_at' => $deletedAt]);

    expect(SchedulesTable::state($schedule))->toBe($expected);
})->with([
    'tinyint 1' => [1, null, 'active'],
    'tinyint 0' => [0, null, 'inactive'],
    'enum active' => ['active', null, 'active'],
    'enum inactive' => ['inactive', null, 'inactive'],
    'soft deleted' => [1, '2026-12-01 10:00:00', 'trashed'],
]);

it('shows the custom command, its arguments and the next cron match', function (): void {
    $schedule = new Schedule;
    $schedule->setRawAttributes([
        'id' => 1,
        'command' => 'custom',
        'command_custom' => 'queue:prune-failed',
        'expression' => '0 3 * * *',
        'params' => json_encode([['name' => 'hours', 'value' => '48']]),
        'options' => '[]',
        'options_with_value' => '[]',
        'environments' => '["production"]',
        'without_overlapping' => 1,
        'on_one_server' => 0,
    ]);

    expect(SchedulesTable::command($schedule))->toBe('queue:prune-failed')
        ->and(SchedulesTable::arguments($schedule))->toBe('48')
        ->and(SchedulesTable::nextMatch($schedule, Carbon::parse('2026-12-14 10:00:00', is_string(config('app.timezone')) ? config('app.timezone') : 'UTC')))->toContain('15/12/2026 03:00')
        ->and(SchedulesTable::environments($schedule))->toBe(['production'])
        ->and(SchedulesTable::flags($schedule))->toHaveCount(1);
});

it('says when a cron expression is not valid instead of breaking', function (): void {
    $schedule = new Schedule;
    $schedule->setRawAttributes(['id' => 1, 'command' => 'list', 'expression' => 'every day']);

    expect(SchedulesTable::nextMatch($schedule))->toBe(__('job::schedules.fields.expression.invalid'));
});

it('measures a job run from start to finish', function (): void {
    $run = new JobManager;
    $run->setRawAttributes(['id' => 1, 'started_at' => '2026-12-14 10:00:00', 'finished_at' => '2026-12-14 10:01:30']);
    $open = new JobManager;
    $open->setRawAttributes(['id' => 2, 'started_at' => '2026-12-14 10:00:00', 'finished_at' => null]);

    expect(JobManagersTable::duration($run))->not->toBeNull()
        ->and(JobManagersTable::duration($open))->toBeNull();
});
