<?php

declare(strict_types=1);

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Support\Facades\Event;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Ogni EventServiceProvider di Laravel registra di nuovo SendEmailVerificationNotification: con 15 moduli, chi si
 * registrava senza email verificata riceveva piu' email di conferma uguali. I provider dei moduli lo spengono.
 */
test('the email verification listener is registered exactly once', function (): void {
    $registered = Event::getRawListeners()[Registered::class] ?? [];
    Assert::assertIsArray($registered);
    $listeners = array_filter(
        $registered,
        static fn (mixed $listener): bool => $listener === SendEmailVerificationNotification::class
            || (is_array($listener) && ($listener[0] ?? null) === SendEmailVerificationNotification::class),
    );

    Assert::assertCount(1, $listeners);
});
