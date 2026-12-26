<?php

declare(strict_types=1);

namespace Modules\User\Tests\Unit;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\User\Enums\CompanyRoleEnum;
use Modules\User\Enums\GuestAccessPurposeEnum;
use Modules\User\Models\GuestAccessLink;
use Modules\Xot\Tests\TestCase;

/** Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot. */
final class CompanyRoleEnumTest extends TestCase
{
    public function test_worker_never_sees_prices_or_margins(): void
    {
        self::assertFalse(CompanyRoleEnum::Worker->canViewPrices());
        self::assertFalse(CompanyRoleEnum::Worker->canViewMargins());
        self::assertTrue(CompanyRoleEnum::Worker->seesOnlyAssignedWork());
        self::assertTrue(CompanyRoleEnum::Foreman->canApproveHours());
        self::assertFalse(CompanyRoleEnum::Foreman->canViewMargins());
        self::assertTrue(CompanyRoleEnum::Owner->canManageUsers());
    }

    public function test_guest_link_single_use_and_expiry(): void
    {
        $used = new GuestAccessLink([
            'purpose' => GuestAccessPurposeEnum::QuoteAcceptance,
            'used_at' => now(),
        ]);
        self::assertFalse($used->isUsable());

        $open = new GuestAccessLink([
            'purpose' => GuestAccessPurposeEnum::WorkStatus,
            'expires_at' => now()->addDay(),
        ]);
        self::assertTrue($open->isUsable());
    }

    public function test_enum_contract_and_translations(): void
    {
        foreach (CompanyRoleEnum::cases() as $case) {
            self::assertInstanceOf(HasLabel::class, $case);
            self::assertInstanceOf(HasColor::class, $case);
            self::assertInstanceOf(HasIcon::class, $case);
        }
        foreach (['it', 'en', 'es'] as $locale) {
            $translations = require __DIR__.'/../../lang/'.$locale.'/company_role_enum.php';
            foreach (CompanyRoleEnum::cases() as $case) {
                foreach (['label', 'color', 'icon', 'description'] as $attribute) {
                    self::assertNotEmpty(data_get($translations, 'values.'.$case->value.'.'.$attribute), $locale.' '.$case->value.' '.$attribute);
                }
            }
        }
    }

    public function test_guest_purpose_enum_contract_and_translations(): void
    {
        foreach (GuestAccessPurposeEnum::cases() as $case) {
            self::assertInstanceOf(HasLabel::class, $case);
            self::assertInstanceOf(HasColor::class, $case);
            self::assertInstanceOf(HasIcon::class, $case);
        }
        foreach (['it', 'en', 'es'] as $locale) {
            $translations = require __DIR__.'/../../lang/'.$locale.'/guest_access_purpose_enum.php';
            foreach (GuestAccessPurposeEnum::cases() as $case) {
                foreach (['label', 'color', 'icon', 'description'] as $attribute) {
                    self::assertNotEmpty(data_get($translations, 'values.'.$case->value.'.'.$attribute), $locale.' '.$case->value.' '.$attribute);
                }
            }
        }
        self::assertTrue(GuestAccessPurposeEnum::QuoteAcceptance->isSingleUse());
        self::assertFalse(GuestAccessPurposeEnum::WorkStatus->isSingleUse());
    }
}
