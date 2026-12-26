<?php

declare(strict_types=1);

use Modules\Notify\Actions\ChannelInbox\VerifyEmailInboundWebhookSignatureAction;
use Modules\Notify\Actions\ChannelInbox\VerifyMetaWhatsAppWebhookSignatureAction;
use Modules\Notify\Actions\ChannelInbox\VerifyYCloudWhatsAppWebhookSignatureAction;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Firme webhook inbox unificata (migrata da iTER7): fail-closed
 * senza secret, a differenza della sorgente YCloud/Email.
 */

test('meta webhook signature is valid only with the right app secret', function (): void {
    $verifier = new VerifyMetaWhatsAppWebhookSignatureAction;
    $body = '{"entry":[]}';
    $signature = 'sha256='.hash_hmac('sha256', $body, 'segreto-di-test');

    Assert::assertTrue($verifier->execute($body, $signature, 'segreto-di-test'));
    Assert::assertFalse($verifier->execute($body, $signature, 'altro-segreto'));
    Assert::assertFalse($verifier->execute($body, $signature, ''));
    Assert::assertFalse($verifier->execute($body, null, 'segreto-di-test'));
    Assert::assertFalse($verifier->execute($body, 'sha1=abc', 'segreto-di-test'));
});

test('ycloud webhook signature uses timestamp dot body dot', function (): void {
    $verifier = new VerifyYCloudWhatsAppWebhookSignatureAction;
    $body = '{"type":"whatsapp.inbound_message.received"}';
    $timestamp = '1767225600';
    $signature = hash_hmac('sha256', $timestamp.'.'.$body.'.', 'segreto-ycloud');

    Assert::assertTrue($verifier->execute($body, "t={$timestamp},s={$signature}", 'segreto-ycloud'));
    Assert::assertFalse($verifier->execute($body, "t={$timestamp},s={$signature}", ''));
    Assert::assertFalse($verifier->execute($body, 's='.$signature, 'segreto-ycloud'));
    Assert::assertFalse($verifier->execute($body, null, 'segreto-ycloud'));
});

test('email inbound webhook signature is fail-closed', function (): void {
    $verifier = new VerifyEmailInboundWebhookSignatureAction;
    $body = '{"from_email":"cliente@example.it"}';
    $signature = hash_hmac('sha256', $body, 'segreto-email');

    Assert::assertTrue($verifier->execute($body, $signature, 'segreto-email'));
    Assert::assertFalse($verifier->execute($body, $signature, ''));
    Assert::assertFalse($verifier->execute($body, '', 'segreto-email'));
});
