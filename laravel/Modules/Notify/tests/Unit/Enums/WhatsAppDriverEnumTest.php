<?php

declare(strict_types=1);

use Modules\Notify\Enums\WhatsAppDriverEnum;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/**
 * Prima era una classe PHPUnit con metodi senza prefisso `test`: non girava mai, e per questo
 * nessuno ha visto che i case (messagebird, infobip) non avevano Action (#424).
 */
test('cases are the drivers with a WhatsApp action', function (): void {
    Assert::assertSame(['twilio', 'vonage', 'facebook', '360dialog', 'ycloud'], array_column(WhatsAppDriverEnum::cases(), 'value'));
});

test('labels come from the language file and cover every case', function (): void {
    foreach (['it', 'en', 'es'] as $locale) {
        app()->setLocale($locale);
        $labels = WhatsAppDriverEnum::toArray();
        Assert::assertSame(array_column(WhatsAppDriverEnum::cases(), 'value'), array_keys($labels));
        foreach ($labels as $label) {
            Assert::assertStringStartsNotWith('fix:', $label);
        }
    }
});

test('isSupported accepts only enum drivers', function (): void {
    Assert::assertTrue(WhatsAppDriverEnum::isSupported('360dialog'));
    Assert::assertFalse(WhatsAppDriverEnum::isSupported('messagebird'));
});

test('default comes from notify.whatsapp.default with twilio as fallback', function (): void {
    config(['notify.whatsapp.default' => 'facebook']);
    Assert::assertSame(WhatsAppDriverEnum::FACEBOOK, WhatsAppDriverEnum::getDefault());

    config(['notify.whatsapp.default' => 'messagebird']);
    Assert::assertSame(WhatsAppDriverEnum::TWILIO, WhatsAppDriverEnum::getDefault());
});

test('driver enum labels come from whats_app_driver_enum translations', function (): void {
    app()->setLocale('it');
    Assert::assertSame('YCloud', WhatsAppDriverEnum::YCLOUD->getLabel());
    Assert::assertSame('Meta (Facebook) Cloud API', WhatsAppDriverEnum::FACEBOOK->getLabel());
    foreach (WhatsAppDriverEnum::cases() as $case) {
        Assert::assertStringStartsNotWith('fix:', (string) $case->getLabel());
        Assert::assertStringStartsNotWith('fix:', (string) $case->getColor());
        Assert::assertStringStartsNotWith('fix:', (string) $case->getIcon());
    }
});
