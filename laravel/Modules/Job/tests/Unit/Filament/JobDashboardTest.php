<?php

declare(strict_types=1);

use Modules\Job\Filament\Pages\Dashboard;
use Modules\Job\Filament\Widgets\QueueOverviewWidget;
use Modules\Job\Tests\TestCase;

uses(TestCase::class);

/* La dashboard del pannello Job era vuota (story Job 0031): ora apre sul cruscotto della coda. */
test('the job dashboard shows the queue overview', function (): void {
    expect((new Dashboard)->getWidgets())->toBe(['queue_overview' => QueueOverviewWidget::class]);
});
