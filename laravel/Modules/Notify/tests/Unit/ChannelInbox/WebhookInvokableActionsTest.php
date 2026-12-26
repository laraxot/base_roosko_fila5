<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Modules\Notify\Actions\ChannelInbox\ReceiveEmailInboundWebhookAction;
use Modules\Notify\Actions\ChannelInbox\ReceiveMetaWhatsAppWebhookAction;
use Modules\Notify\Actions\ChannelInbox\ReceiveYCloudWhatsAppWebhookAction;
use Modules\Notify\Actions\ChannelInbox\VerifyWhatsAppWebhookAction;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Ingressi macchina come Actions invocabili (prototipo
 * ProcessInboundMailAction): niente Http/Controllers in Laraxot.
 */

test('webhook ingress actions are invokable queueable actions', function (): void {
    foreach ([
        VerifyWhatsAppWebhookAction::class,
        ReceiveMetaWhatsAppWebhookAction::class,
        ReceiveYCloudWhatsAppWebhookAction::class,
        ReceiveEmailInboundWebhookAction::class,
    ] as $actionClass) {
        Assert::assertTrue(method_exists($actionClass, '__invoke'), $actionClass);
        Assert::assertTrue(method_exists($actionClass, 'onQueue'), $actionClass);
    }
});

test('meta verify action echoes challenge only with the right token', function (): void {
    config(['notify.whatsapp.inbound.verify_token' => 'token-di-test']);
    $action = new VerifyWhatsAppWebhookAction;

    $ok = $action(Request::create('/webhooks/whatsapp/meta', 'GET', [
        'hub_mode' => 'subscribe',
        'hub_verify_token' => 'token-di-test',
        'hub_challenge' => '12345',
    ]));
    Assert::assertSame(200, $ok->getStatusCode());
    Assert::assertSame('12345', $ok->getContent());

    $forbidden = $action(Request::create('/webhooks/whatsapp/meta', 'GET', [
        'hub_mode' => 'subscribe',
        'hub_verify_token' => 'sbagliato',
        'hub_challenge' => '12345',
    ]));
    Assert::assertSame(403, $forbidden->getStatusCode());
});
