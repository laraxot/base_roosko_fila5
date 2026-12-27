<?php

declare(strict_types=1);

use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Actions\Number\FormatNumberAction;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

afterEach(function (): void {
    app()->setLocale(SafeStringCastAction::cast(config('app.locale')));
});

it('formats in the current app locale, not in the Number default', function (): void {
    $action = app(FormatNumberAction::class);

    app()->setLocale('it');
    Assert::assertSame('7.050 kg', $action->kilograms(7050.0));
    Assert::assertSame('17,6%', $action->percentage(17.64));

    app()->setLocale('en');
    Assert::assertSame('7,050 kg', $action->kilograms(7050.0));
    Assert::assertSame('17.6%', $action->percentage(17.64));
});

it('drops trailing zeros and keeps only the decimals that matter', function (float|int|string $kg, int $maxDecimals, string $expected): void {
    app()->setLocale('it');

    Assert::assertSame($expected, app(FormatNumberAction::class)->kilograms($kg, $maxDecimals));
})->with([
    'decimal string from the database' => ['60000.000', FormatNumberAction::KG_MAX_DECIMALS, '60.000 kg'],
    'half kilo' => [12.5, FormatNumberAction::KG_MAX_DECIMALS, '12,5 kg'],
    'gram resolution' => [0.125, FormatNumberAction::KG_MAX_DECIMALS, '0,125 kg'],
    'totals are whole kilos' => [7050.4, 0, '7.050 kg'],
    'integer' => [180, 0, '180 kg'],
]);

it('treats missing or non numeric values as zero and honours an explicit locale', function (): void {
    $action = app(FormatNumberAction::class);

    Assert::assertSame('0', $action->execute(null, locale: 'it'));
    Assert::assertSame('0', $action->execute('n/a', locale: 'it'));
    Assert::assertSame('1,234.5', $action->execute(1234.5, 1, 'en'));
    Assert::assertSame('0%', $action->percentage(0.0, locale: 'it'));
});
