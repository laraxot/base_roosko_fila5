<?php

declare(strict_types=1);

namespace Modules\Activity\Tests\Unit\Traits;

use Illuminate\Support\Str;
use Modules\Activity\Models\Snapshot;
use Modules\Activity\Models\StoredEvent;
use Modules\Activity\Tests\Fixtures\HasEventsDummyModel;
use Modules\Activity\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('stored events belong to the parent aggregate', function (): void {
    $model = new HasEventsDummyModel;
    $uuid = Str::uuid()->toString();
    $model->setIncrementing(false)->setKeyType('string')->setAttribute('id', $uuid);
    $relation = $model->storedEvents();

    Assert::assertInstanceOf(StoredEvent::class, $relation->getRelated());
    Assert::assertSame($uuid, $relation->make()->getAttribute('aggregate_uuid'));
});

test('snapshots belong to the parent aggregate', function (): void {
    $model = new HasEventsDummyModel;
    $uuid = Str::uuid()->toString();
    $model->setIncrementing(false)->setKeyType('string')->setAttribute('id', $uuid);
    $relation = $model->snapshots();

    Assert::assertInstanceOf(Snapshot::class, $relation->getRelated());
    Assert::assertSame($uuid, $relation->make()->getAttribute('aggregate_uuid'));
});

test('loading snapshots excludes versions from a different aggregate', function (): void {
    $model = new HasEventsDummyModel;
    $uuid = Str::uuid()->toString();
    $model->setIncrementing(false)->setKeyType('string')->setAttribute('id', $uuid);
    $snapshot = $model->snapshots()->create(['aggregate_version' => 1, 'state' => ['active' => true]]);
    Snapshot::query()->create([
        'aggregate_uuid' => Str::uuid()->toString(),
        'aggregate_version' => 1,
        'state' => ['active' => false],
    ]);

    $loaded = $model->snapshots()->sole();

    Assert::assertSame($snapshot->getKey(), $loaded->getKey());
    Assert::assertSame($uuid, $loaded->aggregate_uuid);
    Assert::assertSame(['active' => true], $loaded->state);
});
