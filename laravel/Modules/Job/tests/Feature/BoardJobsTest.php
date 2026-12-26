<?php

declare(strict_types=1);

use Modules\Job\Filament\Resources\JobResource\Pages\BoardJobs;
use Modules\Job\Models\Job;
use Modules\Job\Tests\TestCase;
use Modules\Xot\Filament\Resources\Pages\XotBaseResourceCollectionPage;
use PHPUnit\Framework\Assert;

use function Safe\class_parents;

uses(TestCase::class);

/**
 * Board dei job (/job/admin/jobs/board): prima andava in 500 ("$record must not be accessed before
 * initialization") perché estendeva una pagina di record senza `{record}` nella rotta.
 */
beforeEach(function (): void {
    Job::query()->delete();
});

/**
 * Job in coda di prova; gli attributi passati sovrascrivono quelli di default.
 *
 * @param  array<string, mixed>  $attributes
 */
function makeBoardJob(array $attributes): Job
{
    return Job::create([
        'queue' => 'default',
        'payload' => ['displayName' => 'App\\Jobs\\BoardTestJob'],
        'attempts' => 0,
        ...$attributes,
    ]);
}

it('is a collection page, not a record page', function (): void {
    // la gerarchia reale a runtime: se la pagina cambia classe base il test fallisce
    Assert::assertContains(XotBaseResourceCollectionPage::class, class_parents(BoardJobs::class));
    Assert::assertFalse(method_exists(BoardJobs::class, 'getRecord'));
});

it('splits queued jobs into waiting, delayed and running columns', function (): void {
    makeBoardJob(['available_at' => now()->subMinute()->getTimestamp()]);
    makeBoardJob(['available_at' => now()->subMinute()->getTimestamp()]);
    makeBoardJob(['available_at' => now()->addHour()->getTimestamp()]);
    makeBoardJob(['available_at' => now()->subMinute()->getTimestamp(), 'reserved_at' => now()->getTimestamp(), 'attempts' => 1]);

    $columns = (new BoardJobs)->getColumns();

    Assert::assertSame(['waiting', 'delayed', 'running'], array_keys($columns));
    Assert::assertSame(2, $columns['waiting']['total']);
    Assert::assertSame(1, $columns['delayed']['total']);
    Assert::assertSame(1, $columns['running']['total']);
    Assert::assertCount(2, $columns['waiting']['jobs']);
});

it('caps each column at the limit but reports the real total', function (): void {
    $past = now()->subMinute()->getTimestamp();
    for ($i = 0; $i < BoardJobs::LIMIT_PER_COLUMN + 3; $i++) {
        makeBoardJob(['available_at' => $past]);
    }

    $waiting = (new BoardJobs)->getColumns()['waiting'];

    Assert::assertSame(BoardJobs::LIMIT_PER_COLUMN + 3, $waiting['total']);
    Assert::assertCount(BoardJobs::LIMIT_PER_COLUMN, $waiting['jobs']);
});
