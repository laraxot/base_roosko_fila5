<?php

declare(strict_types=1);

use Modules\Notify\Actions\ChannelInbox\StoreIncomingEmailMessageAction;
use Modules\Notify\Actions\ChannelInbox\StoreIncomingWhatsAppMessageAction;
use Modules\Notify\Models\ChannelMessage;
use Modules\Notify\Tests\TestCase;

use function Pest\Laravel\call;
use function Pest\Laravel\get;
use function Pest\Laravel\mock;
use function Pest\Laravel\postJson;
use function Safe\json_encode;

uses(TestCase::class);

/*
 * Contratto HTTP dei webhook dell'inbox unificata: URL, nome rotta, firma e risposta sono concordati con Meta, YCloud
 * e il servizio email. Le Action che salvano sono simulate: qui si prova la porta d'ingresso, non il database.
 */

beforeEach(function (): void {
    config()->set('notify.whatsapp.inbound.verify_token', 'token-di-prova');
    config()->set('notify.whatsapp.drivers.facebook.app_secret', 'segreto-meta');
    config()->set('notify.whatsapp.drivers.ycloud.webhook_secret', 'segreto-ycloud');
    config()->set('notify.channel_inbox.email_inbound_secret', 'segreto-email');
});

it('risponde alla verifica di Meta con il challenge solo se il token coincide', function (): void {
    $url = route('notify.webhooks.whatsapp.verify');

    get($url.'?hub.mode=subscribe&hub.verify_token=token-di-prova&hub.challenge=12345')
        ->assertOk()
        ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertSeeText('12345');
    get($url.'?hub.mode=subscribe&hub.verify_token=sbagliato&hub.challenge=12345')->assertForbidden();

    config()->set('notify.whatsapp.inbound.verify_token', '');
    get($url.'?hub.mode=subscribe&hub.verify_token=&hub.challenge=12345')->assertForbidden();
});

it('rifiuta un webhook senza firma valida e non salva nulla', function (string $route): void {
    mock(StoreIncomingWhatsAppMessageAction::class)->shouldNotReceive('execute');
    mock(StoreIncomingEmailMessageAction::class)->shouldNotReceive('execute');

    postJson(route($route), ['a' => 1])->assertForbidden()->assertJson(['ok' => false]);
})->with([
    'notify.webhooks.whatsapp.meta',
    'notify.webhooks.whatsapp.ycloud',
    'notify.webhooks.email-ai.inbound',
]);

it('passa il payload firmato alla Action col provider giusto', function (string $route, string $header, string $provider): void {
    $payload = ['entry' => [['id' => 'x']]];
    $body = json_encode($payload);
    $signature = $provider === 'meta'
        ? 'sha256='.hash_hmac('sha256', $body, 'segreto-meta')
        : 't=1700000000,s='.hash_hmac('sha256', '1700000000.'.$body.'.', 'segreto-ycloud');

    mock(StoreIncomingWhatsAppMessageAction::class)
        ->shouldReceive('execute')->once()->with($payload, $provider)->andReturn([new ChannelMessage]);

    call('POST', route($route), [], [], [], [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_'.$header => $signature,
    ], $body)
        ->assertOk()
        ->assertExactJson([
            'ok' => true,
            'provider' => $provider,
            'stored_messages' => 1,
        ]);
})->with([
    'meta' => ['notify.webhooks.whatsapp.meta', 'X_HUB_SIGNATURE_256', 'meta'],
    'ycloud' => ['notify.webhooks.whatsapp.ycloud', 'YCLOUD_SIGNATURE', 'ycloud'],
]);

it('salva un\'email firmata e risponde 422 se il payload non e\' valido', function (): void {
    $body = json_encode(['from' => 'a@example.com']);
    $server = [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_X_EMAIL_AI_SIGNATURE' => hash_hmac('sha256', $body, 'segreto-email'),
    ];
    $message = new ChannelMessage;
    $message->id = 'msg-0007';
    $store = mock(StoreIncomingEmailMessageAction::class);
    $store->shouldReceive('execute')->once()->andReturn($message);
    $store->shouldReceive('execute')->once()->andThrow(new InvalidArgumentException('mittente mancante'));

    call('POST', route('notify.webhooks.email-ai.inbound'), [], [], [], $server, $body)
        ->assertOk()->assertJson(['ok' => true]);
    call('POST', route('notify.webhooks.email-ai.inbound'), [], [], [], $server, $body)
        ->assertStatus(422)->assertExactJson(['ok' => false, 'error' => 'mittente mancante']);
});
