<?php

declare(strict_types=1);

use Modules\Notify\Enums\MailerEnum;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;
use function Safe\preg_match;

uses(TestCase::class);

/**
 * #426: i nomi delle variabili `.env` dei provider email vengono dalla documentazione ufficiale e
 * devono essere quelli che la config legge davvero. L'errore da non ripetere: dire «manca
 * RESEND_KEY» quando il nome ufficiale e' RESEND_API_KEY e la config base leggeva il nome vecchio.
 *
 * @see ../../../docs/adr/0007-mailer-env-names-from-official-docs.md
 */

/**
 * @return array<string, string> file di config che definiscono i mailer => sorgente
 */
function notifyMailerConfigSources(): array
{
    $laravel = dirname(__DIR__, 5);
    $files = [
        $laravel.'/config/mail.php',
        $laravel.'/config/services.php',
        $laravel.'/vendor/railsware/mailtrap-php/src/Bridge/Laravel/config/mailtrap-sdk.php',
    ];

    $sources = [];
    foreach ($files as $file) {
        $sources[$file] = file_get_contents($file);
    }

    return $sources;
}

test('every .env variable a mailer requires is read by env() in a shared config file', function (MailerEnum $mailer): void {
    foreach (array_keys($mailer->requirements()) as $envName) {
        $readers = array_keys(array_filter(
            notifyMailerConfigSources(),
            static fn (string $source): bool => preg_match('/env\(\s*[\'"]'.preg_quote($envName, '/').'[\'"]/', $source) === 1,
        ));

        Assert::assertNotSame([], $readers, $mailer->value.': nessun file di config legge env(\''.$envName.'\')');
    }
})->with(array_values(array_filter(MailerEnum::cases(), static fn (MailerEnum $mailer): bool => $mailer->requirements() !== [])));

test('the official provider names are the ones the enum asks for', function (MailerEnum $mailer, array $official): void {
    Assert::assertSame($official, array_keys($mailer->requirements()));
})->with([
    'resend (resend.com/docs/send-with-laravel, laravel.com/docs/12.x/mail)' => [MailerEnum::RESEND, ['RESEND_API_KEY']],
    'postmark (laravel.com/docs/12.x/mail)' => [MailerEnum::POSTMARK, ['POSTMARK_API_KEY']],
    'mailgun (laravel.com/docs/12.x/mail)' => [MailerEnum::MAILGUN, ['MAILGUN_DOMAIN', 'MAILGUN_SECRET']],
    'ses (laravel.com/docs/12.x/mail)' => [MailerEnum::SES, ['AWS_ACCESS_KEY_ID', 'AWS_SECRET_ACCESS_KEY']],
    'mailtrap (railsware/mailtrap-php bridge)' => [MailerEnum::MAILTRAP, ['MAILTRAP_API_KEY']],
    'mailjet (github.com/mailjet/mailjet-apiv3-php)' => [MailerEnum::MAILJET, ['MJ_APIKEY_PUBLIC', 'MJ_APIKEY_PRIVATE']],
]);

test('config/services.php keeps reading the legacy names as a fallback', function (): void {
    $services = notifyMailerConfigSources()[dirname(__DIR__, 5).'/config/services.php'];

    Assert::assertStringContainsString("env('RESEND_API_KEY', env('RESEND_KEY'))", $services);
    Assert::assertStringContainsString("env('POSTMARK_API_KEY', env('POSTMARK_TOKEN'))", $services);
    Assert::assertStringContainsString("env('MJ_APIKEY_PUBLIC', env('MAILJET_APIKEY_PUBLIC'))", $services);
});
