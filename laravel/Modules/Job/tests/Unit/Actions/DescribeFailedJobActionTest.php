<?php

declare(strict_types=1);

use Modules\Job\Actions\DescribeFailedJobAction;
use Modules\Job\Models\FailedJob;
use Modules\Job\Tests\TestCase;

use function Safe\json_encode;

uses(TestCase::class);

/*
 * La pagina dei failed job deve dire che job, a chi, che errore, dove e cosa fare (story Job 0030).
 * Caso reale #194: la notifica «Importazione completata» persa per notifiable_id non UUID.
 */
/**
 * @param  array<string, mixed>  $payload
 */
function failedJobLike(string $exception, array $payload): FailedJob
{
    $job = new FailedJob;
    $job->setRawAttributes(['id' => 194, 'payload' => json_encode($payload), 'exception' => $exception]);

    return $job;
}

test('it explains a failed queued notification in plain words', function (): void {
    $command = 'O:48:"Illuminate\Notifications\SendQueuedNotifications":3:{s:11:"notifiables";O:45:"Illuminate\Contracts\Database\ModelIdentifier":5:{s:5:"class";s:24:"Modules\User\Models\User";s:2:"id";a:1:{i:0;s:36:"9ddf70bd-561e-4513-a742-5523567ef10b";}}s:12:"notification";O:43:"Filament\Notifications\DatabaseNotification":1:{s:4:"data";a:2:{s:5:"title";s:23:"Importazione completata";}}}';
    $exception = "PDOException: SQLSTATE[01000]: Warning: 1265 Data truncated for column 'notifiable_id' at row 1 in /home/u1/domains/site/laravel/vendor/laravel/framework/src/Illuminate/Database/MySqlConnection.php:53\n"
        ."Stack trace:\n"
        ."#0 /home/u1/domains/site/laravel/vendor/laravel/framework/src/Illuminate/Database/MySqlConnection.php(53): PDOStatement->execute()\n"
        ."#1 /home/u1/domains/site/laravel/Modules/Notify/app/Actions/SendAction.php(40): Illuminate\\Database\\Connection->insert()\n";

    $info = app(DescribeFailedJobAction::class)->execute(failedJobLike($exception, [
        'displayName' => 'Filament\Notifications\DatabaseNotification',
        'data' => ['command' => $command],
    ]));

    expect($info['job'])->toBe('DatabaseNotification')
        ->and($info['target'])->toBe('User 9ddf70bd-561e-4513-a742-5523567ef10b')
        ->and($info['subject'])->toBe('Importazione completata')
        ->and($info['exception'])->toBe('PDOException')
        ->and($info['message'])->toBe("SQLSTATE[01000]: Warning: 1265 Data truncated for column 'notifiable_id' at row 1")
        ->and($info['location'])->toBe('vendor/laravel/framework/src/Illuminate/Database/MySqlConnection.php:53')
        ->and($info['frames'])->toBe(['Modules/Notify/app/Actions/SendAction.php:40 — Illuminate\\Database\\Connection->insert()'])
        ->and($info['hint'])->toBe('data_truncated');
});

test('it never breaks on an odd record', function (): void {
    $info = app(DescribeFailedJobAction::class)->execute(failedJobLike('', []));

    expect($info['job'])->toBe('Job')
        ->and($info['target'])->toBeNull()
        ->and($info['exception'])->toBe('')
        ->and($info['frames'])->toBe([])
        ->and($info['hint'])->toBeNull();
});
