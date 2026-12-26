<?php

declare(strict_types=1);

use Modules\Job\Actions\DescribeJobBatchAction;
use Modules\Job\Models\JobBatch;
use Modules\Job\Tests\TestCase;

uses(TestCase::class);

/*
 * I batch di Filament non hanno nome: la pagina mostrava una riga vuota. Il nome si ricava dalle opzioni
 * (importazione/esportazione e il suo numero), lo stato dai contatori (story Job 0030).
 */
/**
 * @param  array<string, mixed>  $attributes
 */
function jobBatchLike(array $attributes): JobBatch
{
    $batch = new JobBatch;
    $batch->setRawAttributes($attributes + ['name' => '', 'total_jobs' => 7, 'pending_jobs' => 0, 'failed_jobs' => 0, 'options' => '', 'finished_at' => null, 'cancelled_at' => null]);

    return $batch;
}

test('a nameless filament import batch is named after its import', function (): void {
    $options = 'a:1:{s:7:"finally";s:80:"…O:45:"Illuminate\Contracts\Database\ModelIdentifier":5:{s:5:"class";s:38:"Filament\Actions\Imports\Models\Import";s:2:"id";i:1;…"}';

    expect(app(DescribeJobBatchAction::class)->execute(jobBatchLike(['options' => $options, 'finished_at' => 1735831300]))['kind'])->toBe(['import', '1']);
});

test('the batch status comes from its counters', function (array $attributes, string $status): void {
    /** @var array<string, mixed> $attributes */
    expect(app(DescribeJobBatchAction::class)->execute(jobBatchLike($attributes))['status'])->toBe($status);
})->with([
    'finished' => [['finished_at' => 1735831300], 'finished'],
    'finished with failures' => [['finished_at' => 1735831300, 'failed_jobs' => 2], 'finished_with_failures'],
    'running' => [['pending_jobs' => 3], 'running'],
    'cancelled' => [['cancelled_at' => 1735831300, 'pending_jobs' => 3], 'cancelled'],
]);
