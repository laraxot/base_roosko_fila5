<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Unit\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Modules\Notify\Database\Factories\NotificationFactory;
use Modules\Notify\Models\Notification;
use Modules\Notify\Tests\TestCase;
use Modules\User\Models\User;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Notification usa la tabella standard di Laravel `notifications`
 * (id uuid, type, notifiable_type/notifiable_id, data, read_at + timestamps).
 * Messaggio, canali, stato e data d'invio non sono colonne: stanno dentro `data`.
 * Ogni test usa un `type` univoco, cosi' le query non vedono righe di altri test nel DB condiviso.
 */

function notifyUniqueNotificationType(string $name = 'Test'): string
{
    return 'App\\Notifications\\'.$name.Str::random(12);
}

/**
 * @param  array<string, mixed>  $attributes
 */
function notifyNotificationOfType(string $type, array $attributes = []): Notification
{
    return NotificationFactory::new()->createOne(array_merge([
        'type' => $type,
        'notifiable_type' => User::class,
    ], $attributes));
}

/**
 * @return Builder<Notification>
 */
function notifyNotificationsOfType(string $type): Builder
{
    return Notification::query()->where('type', $type);
}

test('fillable contiene solo le colonne reali della tabella notifications', function (): void {
    Assert::assertSame(
        ['id', 'type', 'notifiable_type', 'notifiable_id', 'data', 'read_at'],
        (new Notification)->getFillable(),
    );
});

test('la chiave uuid non e auto-incrementale', function (): void {
    Assert::assertFalse((new Notification)->getIncrementing());
});

test('data e un array e read_at una data', function (): void {
    $casts = (new Notification)->getCasts();

    Assert::assertSame('array', $casts['data'] ?? null);
    Assert::assertSame('datetime', $casts['read_at'] ?? null);
});

test('crea e rilegge una notifica con le colonne reali', function (): void {
    $type = notifyUniqueNotificationType('Welcome');
    $created = notifyNotificationOfType($type, [
        'data' => ['message' => 'Benvenuto', 'action_url' => 'https://example.com'],
    ]);

    $stored = Notification::query()->findOrFail($created->id);

    Assert::assertTrue(Str::isUuid($stored->id));
    Assert::assertSame($created->id, $stored->id);
    Assert::assertSame($type, $stored->type);
    Assert::assertSame(User::class, $stored->notifiable_type);
    Assert::assertSame(['message' => 'Benvenuto', 'action_url' => 'https://example.com'], $stored->data);
    Assert::assertNull($stored->read_at);
});

test('salva e rilegge un payload json annidato in data', function (): void {
    $payload = [
        'title' => 'Welcome to our platform',
        'priority' => 'high',
        'metadata' => [
            'source' => 'registration',
            'tags' => ['welcome', 'onboarding'],
        ],
    ];

    $created = notifyNotificationOfType(notifyUniqueNotificationType(), ['data' => $payload]);
    $stored = Notification::query()->findOrFail($created->id);

    Assert::assertSame($payload, $stored->data);
    Assert::assertSame('registration', TestCase::notifyArrayGet($stored->data, 'metadata', 'source'));
    Assert::assertSame(['welcome', 'onboarding'], TestCase::notifyArrayGet($stored->data, 'metadata', 'tags'));
});

test('messaggio, canali, stato e data invio stanno dentro data', function (): void {
    $sentAt = '2026-01-01T14:00:00+00:00';
    $created = notifyNotificationOfType(notifyUniqueNotificationType(), ['data' => [
        'message' => 'Inviata',
        'channels' => ['mail', 'database'],
        'status' => 'sent',
        'sent_at' => $sentAt,
    ]]);

    $data = Notification::query()->findOrFail($created->id)->data;

    Assert::assertSame('Inviata', $data['message']);
    Assert::assertSame(['mail', 'database'], $data['channels']);
    Assert::assertSame('sent', $data['status']);
    Assert::assertSame($sentAt, $data['sent_at']);
});

test('accetta un payload vuoto', function (): void {
    $created = notifyNotificationOfType(notifyUniqueNotificationType(), ['data' => []]);

    Assert::assertSame([], Notification::query()->findOrFail($created->id)->data);
});

test('puo essere segnata come letta', function (): void {
    $notification = notifyNotificationOfType(notifyUniqueNotificationType());
    Assert::assertNull($notification->read_at);

    $notification->update(['read_at' => Carbon::parse('2026-01-01 12:00:00')]);

    $readAt = $notification->refresh()->read_at;
    Assert::assertNotNull($readAt);
    Assert::assertTrue($readAt->equalTo(Carbon::parse('2026-01-01 12:00:00')));
});

test('aggiorna tipo e payload', function (): void {
    $notification = notifyNotificationOfType(notifyUniqueNotificationType('Info'), [
        'data' => ['message' => 'Originale', 'status' => 'pending'],
    ]);
    $newType = notifyUniqueNotificationType('Warning');

    $notification->update([
        'type' => $newType,
        'data' => ['message' => 'Aggiornato', 'status' => 'sent'],
    ]);

    $stored = $notification->refresh();
    Assert::assertSame($newType, $stored->type);
    Assert::assertSame(['message' => 'Aggiornato', 'status' => 'sent'], $stored->data);
});

test('filtra per tipo', function (): void {
    $info = notifyUniqueNotificationType('Info');
    $warning = notifyUniqueNotificationType('Warning');
    notifyNotificationOfType($info);
    notifyNotificationOfType($info);
    notifyNotificationOfType($warning);

    Assert::assertSame(2, notifyNotificationsOfType($info)->count());

    $warnings = notifyNotificationsOfType($warning)->get();
    Assert::assertCount(1, $warnings);
    Assert::assertSame($warning, $warnings->firstOrFail()->type);
});

test('filtra lette e non lette tramite read_at', function (): void {
    $type = notifyUniqueNotificationType();
    notifyNotificationOfType($type, ['read_at' => null]);
    notifyNotificationOfType($type, ['read_at' => now()]);
    notifyNotificationOfType($type, ['read_at' => null]);

    Assert::assertSame(2, notifyNotificationsOfType($type)->whereNull('read_at')->count());

    $read = notifyNotificationsOfType($type)->whereNotNull('read_at')->get();
    Assert::assertCount(1, $read);
    Assert::assertNotNull($read->firstOrFail()->read_at);
});

test('filtra per campi dentro data', function (): void {
    $type = notifyUniqueNotificationType();
    notifyNotificationOfType($type, ['data' => ['priority' => 'high', 'status' => 'pending', 'channels' => ['mail']]]);
    notifyNotificationOfType($type, ['data' => ['priority' => 'low', 'status' => 'sent', 'channels' => ['sms']]]);
    notifyNotificationOfType($type, ['data' => ['priority' => 'high', 'status' => 'sent', 'channels' => ['mail', 'sms']]]);

    Assert::assertSame(2, notifyNotificationsOfType($type)->where('data->priority', 'high')->count());
    Assert::assertSame(2, notifyNotificationsOfType($type)->whereJsonContains('data->channels', 'mail')->count());

    $pendingHigh = notifyNotificationsOfType($type)
        ->where('data->status', 'pending')
        ->where('data->priority', 'high')
        ->get();
    Assert::assertCount(1, $pendingHigh);
    Assert::assertSame(['mail'], $pendingHigh->firstOrFail()->data['channels']);
});
