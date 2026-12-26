<?php

declare(strict_types=1);

use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Notify\Notifications\RecordNotification;

/*
 * Invio in blocco (14/12/2026): Resend accetta 10 richieste al secondo; un nuovo tentativo immediato viene respinto di
 * nuovo. La notifica in coda aspetta sempre di più fra un tentativo e l'altro.
 */
test('the queued record notification waits longer before each retry', function (): void {
    $reflection = new ReflectionClass(RecordNotification::class);
    $notification = $reflection->newInstanceWithoutConstructor();

    expect($reflection->implementsInterface(ShouldQueue::class))->toBeTrue()
        ->and($notification->backoff())->toBe([10, 60, 300]);
});
