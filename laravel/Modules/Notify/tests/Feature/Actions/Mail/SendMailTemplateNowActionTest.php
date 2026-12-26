<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Modules\Notify\Actions\Mail\SendMailTemplateNowAction;
use Modules\Notify\Enums\MailerEnum;
use Modules\Notify\Filament\Clusters\Test\Pages\SendEmail;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;

uses(TestCase::class);

/**
 * Story Notify unify-test-email-pages (#423, #424): dal cluster Test l'email "non arrivava" senza
 * errori perche' RecordNotification e' ShouldQueue e nessun worker elaborava la coda `database`.
 * L'Action invia in modo sincrono: o il server accetta il messaggio, o l'eccezione risale.
 *
 * Nessun invio reale: il mailer `log` viene ridiretto su un transport `array` o su uno che fallisce.
 */
function sendMailTemplateNowRecord(): Model
{
    return new class extends Model
    {
        protected $guarded = [];

        protected $attributes = ['first_name' => 'Pest', 'last_name' => 'Tester'];
    };
}

/**
 * @return list<SentMessage>
 */
function sendMailTemplateNowSentMessages(): array
{
    $transport = Mail::mailer(MailerEnum::LOG->value)->getSymfonyTransport();
    Assert::assertInstanceOf(ArrayTransport::class, $transport);

    $messages = [];
    foreach ($transport->messages() as $message) {
        Assert::assertInstanceOf(SentMessage::class, $message);
        $messages[] = $message;
    }

    return $messages;
}

beforeEach(function (): void {
    config(['mail.mailers.log' => ['transport' => 'array']]);
    Mail::purge(MailerEnum::LOG->value);
});

it('sends synchronously through the chosen mailer without touching the queue', function (): void {
    Queue::fake();

    $result = app(SendMailTemplateNowAction::class)->execute(
        sendMailTemplateNowRecord(),
        'pest-send-now-'.uniqid(),
        'pest@example.com',
        MailerEnum::LOG,
    );

    Queue::assertNothingPushed();
    Assert::assertSame('log', $result['mailer']);
    Assert::assertSame('pest@example.com', $result['recipient']);

    $messages = sendMailTemplateNowSentMessages();
    Assert::assertCount(1, $messages);
    Assert::assertSame('pest@example.com', $messages[0]->getEnvelope()->getRecipients()[0]->getAddress());
})->group('NOTIFY-MAILNOW-INV-1');

it('uses the sender typed in the form instead of config mail.from', function (): void {
    app(SendMailTemplateNowAction::class)->execute(
        sendMailTemplateNowRecord(),
        'pest-send-now-'.uniqid(),
        'pest@example.com',
        MailerEnum::LOG,
        from: 'mittente@example.org',
    );

    Assert::assertSame('mittente@example.org', sendMailTemplateNowSentMessages()[0]->getEnvelope()->getSender()->getAddress());
})->group('NOTIFY-MAILNOW-INV-7');

it('names the missing configuration keys of an unconfigured mailer, never their values', function (): void {
    config(['services.mailtrap-sdk' => ['host' => 'send.api.mailtrap.io', 'apiKey' => null]]);

    expect(fn () => app(SendMailTemplateNowAction::class)->execute(
        sendMailTemplateNowRecord(),
        'pest-send-now',
        'pest@example.com',
        MailerEnum::MAILTRAP,
    ))->toThrow(InvalidArgumentException::class, 'Mailer [mailtrap] non configurato: manca nel .env MAILTRAP_API_KEY');
})->group('NOTIFY-MAILNOW-INV-2');

it('rejects a default mailer that MailerEnum does not manage', function (): void {
    config(['mail.default' => 'carrier-pigeon']);

    expect(fn () => app(SendMailTemplateNowAction::class)->execute(
        sendMailTemplateNowRecord(),
        'pest-send-now',
        'pest@example.com',
    ))->toThrow(InvalidArgumentException::class, 'Il mailer di default [carrier-pigeon]');
})->group('NOTIFY-MAILNOW-INV-2');

it('rejects an empty recipient', function (): void {
    expect(fn () => app(SendMailTemplateNowAction::class)->execute(
        sendMailTemplateNowRecord(),
        'pest-send-now',
        '  ',
    ))->toThrow(InvalidArgumentException::class, 'Destinatario mancante');
})->group('NOTIFY-MAILNOW-INV-3');

it('requires a host for the custom SMTP mailer', function (): void {
    expect(fn () => app(SendMailTemplateNowAction::class)->execute(
        sendMailTemplateNowRecord(),
        'pest-send-now',
        'pest@example.com',
        MailerEnum::CUSTOM_SMTP,
        smtp: ['host' => ''],
    ))->toThrow(InvalidArgumentException::class, 'SMTP personalizzato: host mancante');
})->group('NOTIFY-MAILNOW-INV-6');

it('registers the custom SMTP mailer from the typed parameters', function (): void {
    Mail::fake();

    app(SendMailTemplateNowAction::class)->execute(
        sendMailTemplateNowRecord(),
        'pest-send-now-'.uniqid(),
        'pest@example.com',
        MailerEnum::CUSTOM_SMTP,
        smtp: ['host' => 'smtp.example.test', 'port' => '465', 'username' => 'u', 'password' => 'p', 'encryption' => 'ssl'],
    );

    $config = config('mail.mailers.custom-smtp');
    Assert::assertIsArray($config);
    Assert::assertSame('smtp.example.test', $config['host']);
    Assert::assertSame(465, $config['port']);
    Assert::assertSame('smtps', $config['scheme']);
})->group('NOTIFY-MAILNOW-INV-6');

it('lets a transport failure reach the caller instead of swallowing it', function (): void {
    Mail::extend('pest-failing', static fn (): AbstractTransport => new class extends AbstractTransport
    {
        protected function doSend(SentMessage $message): void
        {
            throw new TransportException('535 Authentication failed');
        }

        public function __toString(): string
        {
            return 'pest-failing://';
        }
    });
    config(['mail.mailers.log' => ['transport' => 'pest-failing']]);
    Mail::purge(MailerEnum::LOG->value);

    expect(fn () => app(SendMailTemplateNowAction::class)->execute(
        sendMailTemplateNowRecord(),
        'pest-send-now-'.uniqid(),
        'pest@example.com',
        MailerEnum::LOG,
    ))->toThrow(TransportException::class, '535 Authentication failed');
})->group('NOTIFY-MAILNOW-INV-4');

it('flags a default mailer missing from config/mail.php in the page diagnostics', function (): void {
    config(['mail.default' => 'carrier-pigeon', 'queue.default' => 'sync']);

    $diagnostics = (new ReflectionClass(SendEmail::class))->newInstanceWithoutConstructor()->diagnostics();

    Assert::assertNotEmpty($diagnostics['problems']);
    Assert::assertStringContainsString('carrier-pigeon', $diagnostics['problems'][0]);
});
