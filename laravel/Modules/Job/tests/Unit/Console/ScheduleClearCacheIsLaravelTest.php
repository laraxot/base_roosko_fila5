<?php

declare(strict_types=1);

use Illuminate\Console\Scheduling\ScheduleClearCacheCommand;
use Illuminate\Contracts\Console\Kernel;
use Modules\Job\Tests\TestCase;

uses(TestCase::class);

/*
 * `schedule:clear-cache` sblocca i task fermi in `withoutOverlapping()`. Il modulo aveva un comando con lo stesso nome che
 * copriva quello di Laravel e andava sempre in errore: leggeva `job::cache.*`, chiavi che non esistono.
 */
it('schedule:clear-cache e\' il comando di Laravel', function (): void {
    expect(app(Kernel::class)->all()['schedule:clear-cache'] ?? null)->toBeInstanceOf(ScheduleClearCacheCommand::class);
});
