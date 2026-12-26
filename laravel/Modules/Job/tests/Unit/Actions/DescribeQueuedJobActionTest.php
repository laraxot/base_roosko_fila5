<?php

declare(strict_types=1);

use Illuminate\Support\Carbon;
use Modules\Job\Actions\DescribeQueuedJobAction;
use Modules\Job\Enums\QueuedJobStateEnum;
use Modules\Job\Models\Job;
use Modules\Job\Tests\TestCase;

use function Safe\json_encode;

uses(TestCase::class)->group('no-job-db');

/*
 * La coda deve dire che job è, per chi e in che stato, con le stesse regole di Illuminate\Queue\DatabaseQueue
 * (isAvailable / isReservedButExpired), senza deserializzare il payload.
 */
test('it names a queued notification and its notifiable', function (): void {
    $command = 'O:48:"Illuminate\Notifications\SendQueuedNotifications":3:{s:11:"notifiables";O:45:"Illuminate\Contracts\Database\ModelIdentifier":5:{s:5:"class";s:24:"Modules\User\Models\User";s:2:"id";a:1:{i:0;s:36:"9ddf70bd-561e-4513-a742-5523567ef10b";}}}';
    $job = new Job;
    $job->setRawAttributes([
        'id' => 1,
        'payload' => json_encode(['displayName' => 'Modules\Notify\Notifications\RecordNotification', 'maxTries' => 5, 'timeout' => 120, 'data' => ['command' => $command]]),
        'reserved_at' => null,
        'available_at' => 1_000,
    ]);

    $info = app(DescribeQueuedJobAction::class)->execute($job, Carbon::createFromTimestamp(2_000));

    expect($info['job'])->toBe('RecordNotification')
        ->and($info['target'])->toBe('User 9ddf70bd-561e-4513-a742-5523567ef10b')
        ->and($info['state'])->toBe(QueuedJobStateEnum::Waiting)
        ->and($info['max_tries'])->toBe(5)
        ->and($info['timeout'])->toBe(120);
});

test('it derives the state like DatabaseQueue', function (?int $reservedAt, int $availableAt, QueuedJobStateEnum $expected): void {
    config(['queue.connections.database.retry_after' => 90]);
    $job = new Job;
    $job->setRawAttributes(['id' => 2, 'payload' => '{}', 'reserved_at' => $reservedAt, 'available_at' => $availableAt]);

    expect(app(DescribeQueuedJobAction::class)->execute($job, Carbon::createFromTimestamp(10_000))['state'])->toBe($expected);
})->with([
    'not reserved, available' => [null, 10_000, QueuedJobStateEnum::Waiting],
    'not reserved, in the future' => [null, 10_001, QueuedJobStateEnum::Delayed],
    'reserved recently' => [9_950, 9_000, QueuedJobStateEnum::Running],
    'reserved beyond retry_after' => [9_910, 9_000, QueuedJobStateEnum::Expired],
]);

test('it never breaks on an odd payload', function (): void {
    $job = new Job;
    $job->setRawAttributes(['id' => 3, 'payload' => 'not json', 'reserved_at' => null, 'available_at' => 0]);

    $info = app(DescribeQueuedJobAction::class)->execute($job);

    expect($info['job'])->toBe('Job')
        ->and($info['target'])->toBeNull()
        ->and($info['max_tries'])->toBeNull()
        ->and($info['state'])->toBe(QueuedJobStateEnum::Waiting);
});
