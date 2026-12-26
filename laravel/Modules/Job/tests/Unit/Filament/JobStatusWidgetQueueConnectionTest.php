<?php

declare(strict_types=1);

use Modules\Job\Tests\TestCase;
use Modules\Job\Tests\Unit\Filament\JobStatusWidgetProbe;

use function Safe\putenv;

uses(TestCase::class);

/*
 * JobMonitor andava in errore in produzione (story Job 0031): con la config in cache il .env non entra nel processo,
 * getenv('QUEUE_CONNECTION') torna false e il widget lanciava «[58][JobStatusWidget]». La connessione va letta dalla config.
 */
test('the widget reads the queue connection from config, not from the process environment', function (): void {
    $previous = getenv('QUEUE_CONNECTION');
    putenv('QUEUE_CONNECTION');
    config(['queue.default' => 'database']);

    try {
        $method = new ReflectionMethod(JobStatusWidgetProbe::class, 'currentQueueConnection');
        expect($method->invoke(new JobStatusWidgetProbe))->toBe('database');
    } finally {
        if ($previous !== false) {
            putenv('QUEUE_CONNECTION='.$previous);
        }
    }
});
