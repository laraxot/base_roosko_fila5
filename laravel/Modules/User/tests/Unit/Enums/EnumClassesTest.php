<?php

declare(strict_types=1);
use Modules\User\Enums\SocialProviderEnum;
use Modules\User\Enums\SystemRole;
use Modules\User\Enums\UserType;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('UserType enum has all cases', function (): void {
    $cases = UserType::cases();

    Assert::assertCount(5, $cases);
    Assert::assertNotEmpty($cases);
});

// I valori di backing di UserType sono verificati in tests/Unit/UserTypeTest.php (dataset case/valore).

test('UserType getDefaultGuard method works', function (): void {
    Assert::assertSame('web', UserType::MasterAdmin->getDefaultGuard());
    Assert::assertSame('web', UserType::BoUser->getDefaultGuard());
    Assert::assertSame('web', UserType::CustomerUser->getDefaultGuard());
    Assert::assertSame('web', UserType::System->getDefaultGuard());
    Assert::assertSame('api', UserType::Technician->getDefaultGuard());
});

test('UserType getLabel method returns translated values', function (): void {
    Assert::assertSame((string) trans('user::user_type.values.master_admin.label'), UserType::MasterAdmin->getLabel());
    Assert::assertSame((string) trans('user::user_type.values.backoffice_user.label'), UserType::BoUser->getLabel());
    Assert::assertSame((string) trans('user::user_type.values.customer_user.label'), UserType::CustomerUser->getLabel());
    Assert::assertSame((string) trans('user::user_type.values.system.label'), UserType::System->getLabel());
    Assert::assertSame((string) trans('user::user_type.values.technician.label'), UserType::Technician->getLabel());
});

test('UserType getColor method returns translated values', function (): void {
    Assert::assertSame((string) trans('user::user_type.values.master_admin.color'), UserType::MasterAdmin->getColor());
    Assert::assertSame((string) trans('user::user_type.values.backoffice_user.color'), UserType::BoUser->getColor());
    Assert::assertSame((string) trans('user::user_type.values.customer_user.color'), UserType::CustomerUser->getColor());
    Assert::assertSame((string) trans('user::user_type.values.system.color'), UserType::System->getColor());
    Assert::assertSame((string) trans('user::user_type.values.technician.color'), UserType::Technician->getColor());
});

test('UserType getIcon method returns translated values', function (): void {
    Assert::assertSame((string) trans('user::user_type.values.master_admin.icon'), UserType::MasterAdmin->getIcon());
    Assert::assertSame((string) trans('user::user_type.values.backoffice_user.icon'), UserType::BoUser->getIcon());
});

// SystemRole::SuperAdmin vale '%' (jolly), non il nome di un ruolo Spatie: verificato in andata e ritorno.
test('SystemRole enum can be instantiated', function (SystemRole $case, string $value): void {
    Assert::assertSame($value, $case->value);
    Assert::assertSame($case, SystemRole::from($value));
})->with([
    'SuperAdmin' => [SystemRole::SuperAdmin, '%'],
]);

test('SocialProviderEnum can be instantiated', function (): void {
    Assert::assertCount(2, SocialProviderEnum::cases());
});
