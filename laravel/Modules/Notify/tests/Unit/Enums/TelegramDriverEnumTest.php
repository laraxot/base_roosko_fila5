<?php

declare(strict_types=1);

use Modules\Notify\Enums\TelegramDriverEnum;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/**
 * I case erano `telegram`, `botapi`, `laravel-telegram`: nessuno corrispondeva a una Action
 * (`Send{Official,Nutgram,Botman}TelegramAction`) e questo test fissava proprio quei valori (#424).
 */
test('cases are the drivers with a Telegram action', function (): void {
    Assert::assertSame(['official', 'nutgram', 'botman'], array_column(TelegramDriverEnum::cases(), 'value'));
});

test('labels come from the language file and cover every case', function (): void {
    foreach (['it', 'en', 'es'] as $locale) {
        app()->setLocale($locale);
        $labels = TelegramDriverEnum::toArray();
        Assert::assertSame(array_column(TelegramDriverEnum::cases(), 'value'), array_keys($labels));
        foreach ($labels as $label) {
            Assert::assertStringStartsNotWith('fix:', $label);
        }
    }
});

test('isSupported accepts only enum drivers', function (): void {
    Assert::assertTrue(TelegramDriverEnum::isSupported('nutgram'));
    Assert::assertFalse(TelegramDriverEnum::isSupported('botapi'));
});

test('default comes from notify.telegram.default, not from the SDK telegram.default', function (): void {
    config(['telegram.default' => 'mybot', 'notify.telegram.default' => 'botman']);
    Assert::assertSame(TelegramDriverEnum::BOTMAN, TelegramDriverEnum::getDefault());

    config(['notify.telegram.default' => 'mybot']);
    Assert::assertSame(TelegramDriverEnum::OFFICIAL, TelegramDriverEnum::getDefault());
});
