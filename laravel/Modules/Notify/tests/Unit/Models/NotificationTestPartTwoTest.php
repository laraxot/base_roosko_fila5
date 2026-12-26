<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Unit\Models;

use Illuminate\Support\Str;
use Modules\Notify\Database\Factories\NotificationFactory;
use Modules\Notify\Models\Notification;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('scopes delivery filters to the recipient, subject and tenant', function (): void {
    $recipient = (string) Str::uuid();
    $payload = ['tenant_id' => 17, 'subject_type' => 'post', 'subject_id' => 29, 'status' => 'pending', 'channels' => ['mail'], 'sent_at' => null];
    $factory = NotificationFactory::new()->state(['notifiable_id' => $recipient, 'data' => $payload]);
    $target = $factory->createOne();

    foreach (['tenant_id' => 18, 'subject_type' => 'comment', 'subject_id' => 30, 'status' => 'failed', 'channels' => ['sms'], 'sent_at' => '2026-03-01T10:00:00Z'] as $key => $other) {
        $factory->createOne(['data' => array_replace($payload, [$key => $other])]);
    }
    $factory->createOne(['notifiable_id' => (string) Str::uuid()]);
    $factory->createOne(['read_at' => now()]);
    $factory->createOne(['data' => []]);

    $ids = Notification::query()
        ->where('notifiable_id', $recipient)
        ->where('type', $target->type)
        ->where('created_at', '>=', now()->subDay())
        ->whereNull('read_at')
        ->where('data->tenant_id', 17)
        ->where('data->subject_type', 'post')
        ->where('data->subject_id', 29)
        ->where('data->status', 'pending')
        ->whereNull('data->sent_at')
        ->whereJsonContains('data->channels', 'mail')
        ->pluck('id')
        ->all();

    Assert::assertSame([$target->id], $ids);
});
