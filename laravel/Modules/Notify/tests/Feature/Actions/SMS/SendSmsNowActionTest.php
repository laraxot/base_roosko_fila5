<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Queue;
use Modules\Notify\Actions\SMS\SendSmsNowAction;
use Modules\Notify\Emails\SpatieEmail;
use Modules\Notify\Enums\SmsDriverEnum;
use Modules\Notify\Models\MailTemplate;
use Modules\Notify\Tests\Fixtures\SendSmsNowFakeFactory;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/**
 * @return array{0: SendSmsNowAction, 1: SendSmsNowFakeFactory}
 */
function sendSmsNowAction(): array
{
    $factory = new SendSmsNowFakeFactory;

    return [new SendSmsNowAction($factory), $factory];
}

it('sends free text synchronously with the chosen driver', function (): void {
    Queue::fake();
    [$action, $factory] = sendSmsNowAction();

    $result = $action->execute('+393401234567', SmsDriverEnum::NETFUN, 'Ciao', 'Studio');

    Queue::assertNothingPushed();
    Assert::assertSame('netfun', $result['driver']);
    Assert::assertSame(['status_code' => 200, 'status_txt' => 'OK'], $result['response']);
    Assert::assertCount(1, $factory->sent);
    Assert::assertSame('netfun', $factory->sent[0]['driver']);
    Assert::assertSame('Ciao', $factory->sent[0]['sms']->body);
    Assert::assertSame('Studio', $factory->sent[0]['sms']->from);
})->group('NOTIFY-SMSNOW-INV-1');

it('uses the default driver when none is chosen', function (): void {
    config(['sms.default' => 'twilio']);
    [$action] = sendSmsNowAction();

    Assert::assertSame('twilio', $action->execute('+393401234567', null, 'Ciao')['driver']);
})->group('NOTIFY-SMSNOW-INV-1');

it('rejects an empty recipient and an empty body', function (): void {
    [$action] = sendSmsNowAction();

    expect(fn () => $action->execute(' ', SmsDriverEnum::NETFUN, 'Ciao'))
        ->toThrow(InvalidArgumentException::class, 'Destinatario mancante');
    expect(fn () => $action->execute('+393401234567', SmsDriverEnum::NETFUN, '  '))
        ->toThrow(InvalidArgumentException::class, 'Testo SMS mancante');
})->group('NOTIFY-SMSNOW-INV-2');

it('builds the body from the template sms_template', function (): void {
    [$action, $factory] = sendSmsNowAction();
    $slug = 'pest-sms-now-'.uniqid();
    $record = new class extends Model
    {
        protected $guarded = [];

        protected $attributes = ['first_name' => 'Marta'];
    };
    $template = new MailTemplate(['mailable' => SpatieEmail::class, 'slug' => $slug, 'html_layout_path' => 'base.html']);
    $template->setTranslation('subject', app()->getLocale(), 's');
    $template->setTranslation('html_template', app()->getLocale(), 'h');
    $template->setTranslation('sms_template', app()->getLocale(), 'Ciao {{ first_name }}');
    $template->save();

    $action->execute('+393401234567', SmsDriverEnum::NETFUN, '', null, $record, $slug);

    Assert::assertSame('Ciao Marta', $factory->sent[0]['sms']->body);
})->group('NOTIFY-SMSNOW-INV-3');

it('explains when the template has no sms_template', function (): void {
    [$action] = sendSmsNowAction();
    $slug = 'pest-sms-empty-'.uniqid();
    $record = new class extends Model
    {
        protected $guarded = [];
    };
    $template = new MailTemplate(['mailable' => SpatieEmail::class, 'slug' => $slug, 'html_layout_path' => 'base.html']);
    $template->setTranslation('subject', app()->getLocale(), 's');
    $template->setTranslation('html_template', app()->getLocale(), 'h');
    $template->save();

    expect(fn () => $action->execute('+393401234567', SmsDriverEnum::NETFUN, '', null, $record, $slug))
        ->toThrow(InvalidArgumentException::class, "Il template [{$slug}] non ha un sms_template");
})->group('NOTIFY-SMSNOW-INV-3');
