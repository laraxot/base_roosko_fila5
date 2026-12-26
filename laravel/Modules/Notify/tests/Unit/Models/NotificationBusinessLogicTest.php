<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Modules\Notify\Models\Notification;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);
describe('Notification Business Logic', function (): void {
    test('notification extends xot base model', function (): void {
        $notification = new Notification;

        // Le colonne della tabella standard `notifications`, niente colonne inesistenti
        Assert::assertSame(['id', 'type', 'notifiable_type', 'notifiable_id', 'data', 'read_at'], $notification->getFillable());
    });

    test('notification can store polymorphic notifiable relationships', function (): void {
        $notification = new Notification;
        $notification->notifiable_type = 'App\\Models\\User';
        // notifiable_id e' una colonna uuid: gli id utente sono stringhe UUID/ULID
        $notification->notifiable_id = '0195a3b0-0000-7000-8000-000000000001';

        Assert::assertSame('App\\Models\\User', $notification->notifiable_type);
        Assert::assertSame('0195a3b0-0000-7000-8000-000000000001', $notification->notifiable_id);
    });

    test('notification has notification type', function (): void {
        $notification = new Notification;
        $notification->type = 'App\\Notifications\\OrderConfirmation';

        Assert::assertSame('App\\Notifications\\OrderConfirmation', $notification->type);
    });

    test('notification can store data payload', function (): void {
        $notification = new Notification;
        $notification->data = ['title' => 'Test', 'message' => 'Hello World'];

        Assert::assertArrayHasKey('title', $notification->data);
        Assert::assertArrayHasKey('message', $notification->data);
    });

    test('notification can track read status', function (): void {
        $notification = new Notification;
        $readAt = Carbon::parse('2023-01-01 12:00:00');
        $notification->read_at = $readAt;

        Assert::assertTrue($readAt->equalTo($notification->read_at));
    });

    test('notification keeps status, channels and sent time inside data', function (): void {
        $notification = new Notification;
        $notification->data = ['status' => 'sent', 'channels' => ['mail', 'database'], 'sent_at' => '2023-01-01T14:00:00+00:00'];

        // Il payload passa dalla colonna JSON `data` (cast array): si rilegge da un modello idratato
        // con i soli attributi grezzi, cosi' si verifica la serializzazione e non il valore appena assegnato.
        $stored = (new Notification)->setRawAttributes($notification->getAttributes());

        Assert::assertSame('sent', $stored->data['status']);
        Assert::assertSame(['mail', 'database'], $stored->data['channels']);
        Assert::assertSame('2023-01-01T14:00:00+00:00', $stored->data['sent_at']);
    });

    test('notification has factory for testing', function (): void {
        Assert::assertInstanceOf(Factory::class, Notification::factory());
    });
});
