<?php

declare(strict_types=1);

use Modules\Notify\Enums\MailerEnum;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/**
 * La select mailer del cluster Test si basa su MailerEnum (#424): ogni case deve esistere come
 * mailer in config/mail.php (tranne CUSTOM_SMTP, costruito a runtime) e avere un'etichetta.
 */
test('every mailer except custom-smtp is declared in config/mail.php', function (MailerEnum $mailer): void {
    Assert::assertIsArray(config('mail.mailers.'.$mailer->value), 'config/mail.php senza mailer '.$mailer->value);
})->with(array_values(array_filter(MailerEnum::cases(), static fn (MailerEnum $m): bool => $m !== MailerEnum::CUSTOM_SMTP)));

test('mailtrap uses the transport registered by railsware/mailtrap-php', function (): void {
    Assert::assertSame('mailtrap-sdk', config('mail.mailers.mailtrap.transport'));
});

test('every mailer has a translated label', function (MailerEnum $mailer): void {
    Assert::assertStringNotContainsString('values.', $mailer->getLabel());
})->with(MailerEnum::cases());

test('missing configuration names the .env variable, never the value, and flips isConfigured', function (): void {
    config(['services.mailtrap-sdk' => ['host' => 'send.api.mailtrap.io', 'apiKey' => '']]);
    Assert::assertSame(['MAILTRAP_API_KEY'], MailerEnum::MAILTRAP->missingConfiguration());
    Assert::assertFalse(MailerEnum::MAILTRAP->isConfigured());

    config(['services.mailtrap-sdk.apiKey' => 'secret-value']);
    Assert::assertTrue(MailerEnum::MAILTRAP->isConfigured());
    Assert::assertStringNotContainsString('secret-value', implode(' ', MailerEnum::MAILTRAP->missingConfiguration()));
});

test('resend asks for RESEND_API_KEY, the name in the Resend and Laravel docs', function (): void {
    config(['services.resend.key' => null]);
    Assert::assertSame(['RESEND_API_KEY'], MailerEnum::RESEND->missingConfiguration());

    config(['services.resend.key' => 're_test']);
    Assert::assertTrue(MailerEnum::RESEND->isConfigured());
});

test('postmark is configured with either services.postmark.key or token, like the Laravel transport', function (): void {
    config(['services.postmark' => ['key' => 'pm-key']]);
    Assert::assertTrue(MailerEnum::POSTMARK->isConfigured());

    config(['services.postmark' => ['token' => 'pm-token']]);
    Assert::assertTrue(MailerEnum::POSTMARK->isConfigured());

    config(['services.postmark' => []]);
    Assert::assertSame(['POSTMARK_API_KEY'], MailerEnum::POSTMARK->missingConfiguration());
});

test('custom smtp and log need no configuration', function (): void {
    Assert::assertTrue(MailerEnum::CUSTOM_SMTP->isConfigured());
    Assert::assertTrue(MailerEnum::LOG->isConfigured());
});

test('select options cover every case and mark the unconfigured ones', function (): void {
    config(['services.mailjet' => null]);
    $options = MailerEnum::selectOptions();

    Assert::assertSame(array_map(static fn (MailerEnum $m): string => $m->value, MailerEnum::cases()), array_keys($options));
    Assert::assertStringContainsString(__('notify::mailer_enum.not_configured'), $options['mailjet']);
});

test('fromDefault follows config mail.default', function (): void {
    config(['mail.default' => 'mailtrap']);
    Assert::assertSame(MailerEnum::MAILTRAP, MailerEnum::fromDefault());

    config(['mail.default' => 'unknown']);
    Assert::assertNull(MailerEnum::fromDefault());
});
