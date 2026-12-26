<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Unit\Models;

use Modules\Notify\Database\Factories\NotificationFactory;
use Modules\Notify\Models\Notification;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('delivery metadata survives a database round trip inside data', function (string $status, ?string $sentAt): void {
    $payload = [
        'message' => 'Welcome',
        'channels' => ['mail', 'database'],
        'status' => $status,
        'sent_at' => $sentAt,
        'tenant_id' => 17,
        'subject_type' => 'post',
        'subject_id' => 29,
    ];
    $row = NotificationFactory::new()->createOne(['data' => $payload]);
    $stored = Notification::query()->findOrFail($row->id);

    Assert::assertSame('user', (new Notification)->getConnectionName());
    Assert::assertSame($row->notifiable_id, $stored->notifiable_id);
    Assert::assertSame($payload, $stored->data);
    Assert::assertSame([], array_intersect_key($stored->getAttributes(), $payload));

    $stored->update(['data' => ['channels' => [], 'status' => 'pending'], 'read_at' => now()]);
    $stored->refresh();
    Assert::assertSame([], $stored->data['channels']);
    Assert::assertSame('pending', $stored->data['status']);
    Assert::assertNotNull($stored->read_at);
})->with([
    ['pending', null],
    ['sent', '2026-03-01T10:00:00Z'],
    ['failed', null],
]);
