<?php

declare(strict_types=1);

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Kreait\Firebase\Contract\Messaging;
use Modules\Notify\Actions\Push\SendFirebasePushNowAction;
use Modules\Notify\Actions\Slack\SendSlackNowAction;
use Modules\Notify\Actions\Telegram\SendTelegramNowAction;
use Modules\Notify\Actions\WhatsApp\SendWhatsAppNowAction;
use Modules\Notify\Datas\TelegramData;
use Modules\Notify\Datas\WhatsAppData;
use Modules\Notify\Enums\TelegramDriverEnum;
use Modules\Notify\Enums\WhatsAppDriverEnum;
use Modules\Notify\Tests\Fixtures\SendChannelNowFakeProvider;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

beforeEach(function (): void {
    Http::preventStrayRequests();
});

it('sends a telegram message synchronously with the chosen driver', function (): void {
    Queue::fake();
    $fake = new SendChannelNowFakeProvider;
    app()->instance(TelegramDriverEnum::NUTGRAM->actionClass(), $fake);

    $result = app(SendTelegramNowAction::class)->execute('42', 'ciao', TelegramDriverEnum::NUTGRAM, 'HTML');

    Queue::assertNothingPushed();
    Assert::assertSame(['driver' => 'nutgram', 'chat_id' => '42', 'response' => ['ok' => true]], $result);
    Assert::assertInstanceOf(TelegramData::class, $fake->sent[0]);
    Assert::assertSame('HTML', $fake->sent[0]->parseMode);
})->group('NOTIFY-TELEGRAMNOW-INV-1');

it('rejects an empty telegram chat id or text', function (): void {
    expect(fn () => app(SendTelegramNowAction::class)->execute(' ', 'ciao'))->toThrow(InvalidArgumentException::class, 'Chat ID mancante');
    expect(fn () => app(SendTelegramNowAction::class)->execute('42', ' '))->toThrow(InvalidArgumentException::class, 'Testo mancante');
})->group('NOTIFY-TELEGRAMNOW-INV-2');

it('uses notify.telegram.default when no telegram driver is chosen', function (): void {
    config(['notify.telegram.default' => 'botman']);
    app()->instance(TelegramDriverEnum::BOTMAN->actionClass(), new SendChannelNowFakeProvider);

    Assert::assertSame('botman', app(SendTelegramNowAction::class)->execute('42', 'ciao')['driver']);
})->group('NOTIFY-TELEGRAMNOW-INV-3');

it('sends a whatsapp message synchronously with the chosen driver', function (): void {
    Queue::fake();
    $fake = new SendChannelNowFakeProvider;
    app()->instance(WhatsAppDriverEnum::DIALOG360->actionClass(), $fake);

    $result = app(SendWhatsAppNowAction::class)->execute('+390000', 'ciao', WhatsAppDriverEnum::DIALOG360, 'Studio');

    Queue::assertNothingPushed();
    Assert::assertSame('360dialog', $result['driver']);
    Assert::assertInstanceOf(WhatsAppData::class, $fake->sent[0]);
    Assert::assertSame('Studio', $fake->sent[0]->from);
})->group('NOTIFY-WHATSAPPNOW-INV-1');

it('rejects an empty whatsapp recipient or body', function (): void {
    expect(fn () => app(SendWhatsAppNowAction::class)->execute('', 'ciao'))->toThrow(InvalidArgumentException::class, 'Destinatario mancante');
    expect(fn () => app(SendWhatsAppNowAction::class)->execute('+390000', ''))->toThrow(InvalidArgumentException::class, 'Testo mancante');
})->group('NOTIFY-WHATSAPPNOW-INV-2');

it('uses notify.whatsapp.default when no whatsapp driver is chosen', function (): void {
    config(['notify.whatsapp.default' => 'facebook']);
    app()->instance(WhatsAppDriverEnum::FACEBOOK->actionClass(), new SendChannelNowFakeProvider);

    Assert::assertSame('facebook', app(SendWhatsAppNowAction::class)->execute('+390000', 'ciao')['driver']);
})->group('NOTIFY-WHATSAPPNOW-INV-3');

it('posts to the slack webhook when one is given', function (): void {
    Http::fake(['hooks.slack.com/*' => Http::response('ok', 200)]);

    $result = app(SendSlackNowAction::class)->execute('ciao', 'https://hooks.slack.com/services/T/B/X');

    Assert::assertSame('webhook', $result['transport']);
    Http::assertSent(static fn (Request $request): bool => $request['text'] === 'ciao');
})->group('NOTIFY-SLACKNOW-INV-1');

it('uses chat.postMessage with the bot token when there is no webhook', function (): void {
    config(['services.slack.notifications' => ['bot_user_oauth_token' => 'xoxb-test', 'channel' => '#test']]);
    Http::fake(['slack.com/api/*' => Http::response(['ok' => true, 'ts' => '1'], 200)]);

    $result = app(SendSlackNowAction::class)->execute('ciao');

    Assert::assertSame(['chat.postMessage', '#test'], [$result['transport'], $result['channel']]);
    Http::assertSent(static fn (Request $request): bool => $request->hasHeader('Authorization', 'Bearer xoxb-test'));
})->group('NOTIFY-SLACKNOW-INV-1');

it('surfaces slack errors: http failure and ok false', function (): void {
    Http::fake(['hooks.slack.com/*' => Http::response('no_service', 404)]);
    expect(fn () => app(SendSlackNowAction::class)->execute('ciao', 'https://hooks.slack.com/services/T/B/X'))
        ->toThrow(RuntimeException::class, 'Slack webhook HTTP 404: no_service');

    config(['services.slack.notifications' => ['bot_user_oauth_token' => 'xoxb-test', 'channel' => '#nope']]);
    Http::fake(['slack.com/api/*' => Http::response(['ok' => false, 'error' => 'channel_not_found'], 200)]);
    expect(fn () => app(SendSlackNowAction::class)->execute('ciao'))
        ->toThrow(RuntimeException::class, 'channel_not_found');
})->group('NOTIFY-SLACKNOW-INV-2');

it('explains when slack has neither webhook nor bot token', function (): void {
    config(['services.slack.notifications' => ['bot_user_oauth_token' => null, 'channel' => null]]);

    expect(fn () => app(SendSlackNowAction::class)->execute('ciao'))
        ->toThrow(InvalidArgumentException::class, 'Slack non configurato');
    expect(fn () => app(SendSlackNowAction::class)->execute(' '))
        ->toThrow(InvalidArgumentException::class, 'Testo mancante');
})->group('NOTIFY-SLACKNOW-INV-3');

it('sends a firebase push synchronously and returns the firebase response', function (): void {
    $messaging = Mockery::mock(Messaging::class);
    $messaging->shouldReceive('send')->once()->andReturn(['name' => 'projects/p/messages/1']);
    app()->instance(Messaging::class, $messaging);

    $result = app(SendFirebasePushNowAction::class)->execute('token-123', 'Titolo', 'Testo', ['type' => 'alert', 'n' => 3]);

    Assert::assertSame(['token' => 'token-123', 'response' => ['name' => 'projects/p/messages/1']], $result);
})->group('NOTIFY-PUSHNOW-INV-1');

it('rejects a push without token, title or body', function (): void {
    expect(fn () => app(SendFirebasePushNowAction::class)->execute('', 't', 'b'))->toThrow(InvalidArgumentException::class, 'Token del dispositivo mancante');
    expect(fn () => app(SendFirebasePushNowAction::class)->execute('tok', '', 'b'))->toThrow(InvalidArgumentException::class, 'Titolo e testo');
})->group('NOTIFY-PUSHNOW-INV-2');

it('lets a firebase error reach the caller', function (): void {
    $messaging = Mockery::mock(Messaging::class);
    $messaging->shouldReceive('send')->andThrow(new RuntimeException('Requested entity was not found.'));
    app()->instance(Messaging::class, $messaging);

    expect(fn () => app(SendFirebasePushNowAction::class)->execute('bad', 't', 'b'))
        ->toThrow(RuntimeException::class, 'Requested entity was not found.');
})->group('NOTIFY-PUSHNOW-INV-3');
