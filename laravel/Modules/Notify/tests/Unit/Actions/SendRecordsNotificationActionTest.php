<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Unit\Actions;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Modules\Notify\Actions\SendRecordNotificationAction;
use Modules\Notify\Actions\SendRecordsNotificationAction;
use Modules\Notify\Tests\Fixtures\SendRecordNotificationFailStub;
use Modules\Notify\Tests\Fixtures\SendRecordNotificationMailOnlyStub;
use Modules\Notify\Tests\Fixtures\SendRecordNotificationNoopStub;
use Modules\Notify\Tests\Fixtures\SendRecordNotificationThrowStub;
use Modules\Notify\Tests\Fixtures\SendRecordsNotificationRecordDummy;
use Modules\Notify\Tests\Fixtures\SendRecordsSafeEloquentCastEmptyStub;
use Modules\Notify\Tests\Fixtures\SendRecordsSafeEloquentCastStub;
use Modules\Notify\Tests\TestCase;
use Modules\Xot\Actions\Cast\SafeEloquentCastAction;
use PHPUnit\Framework\Assert;

uses(TestCase::class);
/**
 * @param  array<string, mixed>  $attributes
 */
function makeDummyBulkNotifyRecord(array $attributes = []): Model
{
    return new SendRecordsNotificationRecordDummy($attributes);
}

test('send records notification action counts successful sends', function (): void {
    app()->instance(SafeEloquentCastAction::class, new SendRecordsSafeEloquentCastStub);
    app()->instance(SendRecordNotificationAction::class, new SendRecordNotificationNoopStub);

    $records = new EloquentCollection([
        makeDummyBulkNotifyRecord(['id' => 1, 'name' => 'Alpha']),
        makeDummyBulkNotifyRecord(['id' => 2, 'name' => 'Beta'])]);

    $result = app(SendRecordsNotificationAction::class)->execute(
        records: $records,
        templateSlug: 'welcome-template',
        channels: ['mail', 'sms'],
    );

    Assert::assertSame(4, $result->successCount);
    Assert::assertSame(0, $result->errorCount);
    Assert::assertCount(0, $result->errors);
    Assert::assertSame(4, $result->totalProcessed);
})->group('NOTIFY-BULK-INV-3');

test('send records notification action accumulates errors per channel', function (): void {
    app()->instance(SafeEloquentCastAction::class, new SendRecordsSafeEloquentCastStub);
    app()->instance(SendRecordNotificationAction::class, new SendRecordNotificationFailStub);

    $records = new EloquentCollection([
        makeDummyBulkNotifyRecord(['id' => 1, 'name' => 'Ok Record', 'should_fail' => false]),
        makeDummyBulkNotifyRecord(['id' => 2, 'name' => 'Fail Record', 'should_fail' => true])]);

    $result = app(SendRecordsNotificationAction::class)->execute(
        records: $records,
        templateSlug: 'welcome-template',
        channels: ['mail', 'sms'],
    );

    Assert::assertSame(2, $result->successCount);
    Assert::assertSame(2, $result->errorCount);
    Assert::assertCount(2, $result->errors);
    Assert::assertSame('Fail Record', $result->errors->first()['record'] ?? null);
    Assert::assertSame(4, $result->totalProcessed);
})->group('NOTIFY-BULK-INV-1', 'NOTIFY-BULK-INV-2');

test('send records notification action falls back to record key when name is missing', function (): void {
    app()->instance(SafeEloquentCastAction::class, new SendRecordsSafeEloquentCastEmptyStub);
    app()->instance(SendRecordNotificationAction::class, new SendRecordNotificationThrowStub);

    $record = makeDummyBulkNotifyRecord(['id' => 99, 'should_fail' => true]);
    $records = new EloquentCollection([$record]);

    $result = app(SendRecordsNotificationAction::class)->execute(
        records: $records,
        templateSlug: 'welcome-template',
        channels: ['mail'],
    );

    Assert::assertSame(0, $result->successCount);
    Assert::assertSame(1, $result->errorCount);
    Assert::assertSame('99', $result->errors->first()['record'] ?? null);
})->group('NOTIFY-BULK-INV-4');

test('records without a recipient are counted as skipped per channel, not as sent', function (): void {
    app()->instance(SafeEloquentCastAction::class, new SendRecordsSafeEloquentCastStub);
    app()->instance(SendRecordNotificationAction::class, new SendRecordNotificationMailOnlyStub);

    $records = new EloquentCollection([
        makeDummyBulkNotifyRecord(['id' => 1, 'name' => 'Con email', 'email' => 'a@example.test']),
        makeDummyBulkNotifyRecord(['id' => 2, 'name' => 'Senza recapiti', 'email' => '']),
        makeDummyBulkNotifyRecord(['id' => 3, 'name' => 'Con email', 'email' => 'b@example.test'])]);

    $result = app(SendRecordsNotificationAction::class)->execute(
        records: $records,
        templateSlug: 'welcome-template',
        channels: ['mail', 'sms'],
    );

    Assert::assertSame(2, $result->successCount);
    Assert::assertSame(2, $result->recordsReached);
    Assert::assertSame(['sms' => 3, 'mail' => 1], $result->skippedByChannel);
    Assert::assertSame(0, $result->errorCount);
})->group('NOTIFY-BULK-INV-3');
