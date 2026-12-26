<?php

declare(strict_types=1);
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\User\Enums\UserType;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('user type enum has correct cases', function (): void {
    Assert::assertCount(5, UserType::cases());
});

// Valori persistiti nella colonna `type` degli utenti: contratto verificato in andata e ritorno.
test('user type enum keeps the backing value of each case', function (UserType $case, string $value): void {
    Assert::assertSame($value, $case->value);
    Assert::assertSame($case, UserType::from($value));
})->with([
    'MasterAdmin' => [UserType::MasterAdmin, 'master_admin'],
    'BoUser' => [UserType::BoUser, 'backoffice_user'],
    'CustomerUser' => [UserType::CustomerUser, 'customer_user'],
    'System' => [UserType::System, 'system'],
    'Technician' => [UserType::Technician, 'technician'],
]);

test('user type enum implements required interfaces', function (): void {
    $reflection = new ReflectionClass(UserType::class);

    Assert::assertTrue($reflection->implementsInterface(HasColor::class));
    Assert::assertTrue($reflection->implementsInterface(HasIcon::class));
    Assert::assertTrue($reflection->implementsInterface(HasLabel::class));
});

test('user type enum getLabel method returns translated values', function (): void {
    Assert::assertSame((string) trans('user::user_type.values.master_admin.label'), UserType::MasterAdmin->getLabel());
    Assert::assertSame((string) trans('user::user_type.values.backoffice_user.label'), UserType::BoUser->getLabel());
    Assert::assertSame((string) trans('user::user_type.values.customer_user.label'), UserType::CustomerUser->getLabel());
    Assert::assertSame((string) trans('user::user_type.values.system.label'), UserType::System->getLabel());
    Assert::assertSame((string) trans('user::user_type.values.technician.label'), UserType::Technician->getLabel());
});

test('user type enum getColor method returns translated values', function (): void {
    Assert::assertSame((string) trans('user::user_type.values.master_admin.color'), UserType::MasterAdmin->getColor());
    Assert::assertSame((string) trans('user::user_type.values.backoffice_user.color'), UserType::BoUser->getColor());
    Assert::assertSame((string) trans('user::user_type.values.customer_user.color'), UserType::CustomerUser->getColor());
    Assert::assertSame((string) trans('user::user_type.values.system.color'), UserType::System->getColor());
    Assert::assertSame((string) trans('user::user_type.values.technician.color'), UserType::Technician->getColor());
});

test('user type enum getIcon method returns translated values', function (): void {
    Assert::assertSame((string) trans('user::user_type.values.master_admin.icon'), UserType::MasterAdmin->getIcon());
    Assert::assertSame((string) trans('user::user_type.values.backoffice_user.icon'), UserType::BoUser->getIcon());
    Assert::assertSame((string) trans('user::user_type.values.customer_user.icon'), UserType::CustomerUser->getIcon());
    Assert::assertSame((string) trans('user::user_type.values.system.icon'), UserType::System->getIcon());
    Assert::assertSame((string) trans('user::user_type.values.technician.icon'), UserType::Technician->getIcon());
});

test('user type enum getDefaultGuard method returns correct guards', function (): void {
    Assert::assertSame('web', UserType::MasterAdmin->getDefaultGuard());
    Assert::assertSame('web', UserType::BoUser->getDefaultGuard());
    Assert::assertSame('web', UserType::CustomerUser->getDefaultGuard());
    Assert::assertSame('web', UserType::System->getDefaultGuard());
    Assert::assertSame('api', UserType::Technician->getDefaultGuard());
});

test('user type enum can be used in match statements', function (): void {
    $getMatchResult = static function (UserType $type): string {
        return match ($type) {
            UserType::MasterAdmin => 'admin',
            UserType::BoUser => 'backoffice',
            UserType::CustomerUser => 'customer',
            UserType::System => 'system',
            UserType::Technician => 'technician',
        };
    };

    Assert::assertSame('admin', $getMatchResult(UserType::MasterAdmin));
    Assert::assertSame('backoffice', $getMatchResult(UserType::BoUser));
    Assert::assertSame('customer', $getMatchResult(UserType::CustomerUser));
    Assert::assertSame('system', $getMatchResult(UserType::System));
    Assert::assertSame('technician', $getMatchResult(UserType::Technician));
});

test('user type enum can be serialized', function (): void {
    $serialized = serialize(UserType::MasterAdmin);

    Assert::assertMatchesRegularExpression('/^E:\d+:"Modules\\\User\\\Enums\\\UserType:MasterAdmin";$/', $serialized);
});

test('user type enum can be unserialized', function (): void {
    $serialized = serialize(UserType::MasterAdmin);
    $unserialized = \Safe\unserialize($serialized);

    Assert::assertInstanceOf(UserType::class, $unserialized);
    Assert::assertSame(UserType::MasterAdmin, $unserialized);
});
