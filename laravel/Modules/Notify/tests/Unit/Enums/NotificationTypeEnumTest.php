<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Unit\Enums;

use Modules\Notify\Enums\NotificationTypeEnum;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);
// Valori di backing persistiti: contratto verificato in andata e ritorno.
it('keeps the backing value of each case', function (NotificationTypeEnum $case, string $value): void {
    Assert::assertSame($value, $case->value);
    Assert::assertSame($case, NotificationTypeEnum::from($value));
})->with([
    'EMAIL' => [NotificationTypeEnum::EMAIL, 'email'],
    'SMS' => [NotificationTypeEnum::SMS, 'sms'],
    'PUSH' => [NotificationTypeEnum::PUSH, 'push'],
]);

it('label returns localized string', function (): void {
    Assert::assertNotEmpty(NotificationTypeEnum::EMAIL->getLabel());
    Assert::assertNotEmpty(NotificationTypeEnum::SMS->getLabel());
    Assert::assertNotEmpty(NotificationTypeEnum::PUSH->getLabel());
});

it('icon returns non empty string', function (): void {
    Assert::assertNotEmpty(NotificationTypeEnum::EMAIL->getIcon());
    Assert::assertNotEmpty(NotificationTypeEnum::SMS->getIcon());
    Assert::assertNotEmpty(NotificationTypeEnum::PUSH->getIcon());
});

it('color returns non empty string', function (): void {
    Assert::assertNotEmpty(NotificationTypeEnum::EMAIL->getColor());
    Assert::assertNotEmpty(NotificationTypeEnum::SMS->getColor());
    Assert::assertNotEmpty(NotificationTypeEnum::PUSH->getColor());
});

it('each case has unique value', function (): void {
    $values = array_map(static fn (NotificationTypeEnum $case): string => $case->value, NotificationTypeEnum::cases());
    $uniqueValues = array_unique($values);

    Assert::assertCount(count($values), $uniqueValues, 'All enum cases should have unique values');
});

it('cases returns all enum instances', function (): void {
    Assert::assertCount(3, NotificationTypeEnum::cases());
});

it('all cases have required methods', function (): void {
    foreach (NotificationTypeEnum::cases() as $case) {
        Assert::assertNotEmpty($case->getLabel());
        Assert::assertNotEmpty($case->getIcon());
        Assert::assertNotEmpty($case->getColor());
    }
});
