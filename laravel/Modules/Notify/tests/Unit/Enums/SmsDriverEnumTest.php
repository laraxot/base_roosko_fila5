<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Unit\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Notify\Enums\SmsDriverEnum;
use Modules\Notify\Factories\SmsActionFactory;
use Modules\Notify\Models\Contracts\SmsActionContract;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\class_implements;

uses(TestCase::class);
it('has correct cases', function (): void {
    Assert::assertSame(
        ['smsfactor', 'netfun', 'twilio', 'nexmo', 'plivo', 'gammu', 'agiletelecom'],
        array_column(SmsDriverEnum::cases(), 'value'),
    );
});

it('implements filament contracts', function (): void {
    $interfaces = class_implements(SmsDriverEnum::class) ?: [];

    Assert::assertArrayHasKey(HasLabel::class, $interfaces);
    Assert::assertArrayHasKey(HasIcon::class, $interfaces);
    Assert::assertArrayHasKey(HasColor::class, $interfaces);
});

it('has enum trait', function (): void {
    $reflection = new \ReflectionClass(SmsDriverEnum::class);
    $traits = $reflection->getTraitNames();

    Assert::assertContains('Modules\\Xot\\Traits\\EnumTrait', $traits);
});

it('get default returns default driver', function (): void {
    $default = SmsDriverEnum::getDefault();

    Assert::assertContains($default, SmsDriverEnum::cases());
    Assert::assertSame('smsfactor', $default->value);
});

it('each case has unique value', function (): void {
    $values = array_map(static fn (SmsDriverEnum $case): string => $case->value, SmsDriverEnum::cases());
    $uniqueValues = array_unique($values);

    Assert::assertCount(count($values), $uniqueValues, 'All enum cases should have unique values');
});

it('cases returns all enum instances', function (): void {
    $cases = SmsDriverEnum::cases();
    Assert::assertCount(7, $cases);
    Assert::assertSame('smsfactor', $cases[0]->value);
});

it('all cases expose non empty description', function (): void {
    foreach (SmsDriverEnum::cases() as $case) {
        Assert::assertNotEmpty($case->getDescription());
    }
});

/**
 * SmsDriverEnum e' l'unica fonte dei driver SMS (#424): la select del cluster Test e
 * SmsActionFactory leggono gli stessi case, niente seconda mappa da tenere allineata.
 */
test('every driver maps to an SmsActionContract action', function (SmsDriverEnum $driver): void {
    Assert::assertTrue(is_subclass_of($driver->actionClass(), SmsActionContract::class));
})->with(SmsDriverEnum::cases());

test('the factory resolves every enum driver and the aliases', function (): void {
    // I costruttori delle Action validano le credenziali del provider: qui conta solo la mappa.
    foreach (SmsDriverEnum::cases() as $driver) {
        app()->instance($driver->actionClass(), (new \ReflectionClass($driver->actionClass()))->newInstanceWithoutConstructor());
    }
    $factory = app(SmsActionFactory::class);

    foreach (SmsDriverEnum::cases() as $driver) {
        Assert::assertInstanceOf($driver->actionClass(), $factory->create($driver->value));
    }
    Assert::assertInstanceOf(SmsDriverEnum::NEXMO->actionClass(), $factory->create('vonage'));
});

test('the factory rejects a driver outside the enum', function (): void {
    expect(fn () => app(SmsActionFactory::class)->create('carrier-pigeon'))
        ->toThrow(\Exception::class, 'Unsupported SMS driver [carrierpigeon]');
});

test('an unknown config default falls back to smsfactor instead of throwing', function (): void {
    config(['sms.default' => 'carrier-pigeon']);

    Assert::assertSame(SmsDriverEnum::SMSFACTOR, SmsDriverEnum::getDefault());
});
