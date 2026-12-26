<?php

declare(strict_types=1);

use Modules\Notify\Actions\ChannelInbox\NormalizeChannelIdentifierAction;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('whatsapp numbers normalize to e164 without eating italian mobiles', function (): void {
    $action = new NormalizeChannelIdentifierAction;

    Assert::assertSame('+393331234567', $action->execute('whatsapp', '333 123 4567'));
    Assert::assertSame('+393331234567', $action->execute('whatsapp', '+39 333 1234567'));
    Assert::assertSame('+393331234567', $action->execute('whatsapp', '0039 333 1234567'));
    Assert::assertSame('+393331234567', $action->execute('whatsapp', '393331234567'));
    // 393... è un cellulare italiano, non +39 già prefissato.
    Assert::assertSame('+393931234567', $action->execute('whatsapp', '393 123 4567'));
    Assert::assertNull($action->execute('whatsapp', ''));
    Assert::assertNull($action->execute('whatsapp', null));
});

test('email identifiers normalize lowercase and validate', function (): void {
    $action = new NormalizeChannelIdentifierAction;

    Assert::assertSame('cliente@example.it', $action->execute('email', ' Cliente@Example.IT '));
    Assert::assertNull($action->execute('email', 'non-una-email'));
    Assert::assertNull($action->execute('sms', '3331234567'));
});
