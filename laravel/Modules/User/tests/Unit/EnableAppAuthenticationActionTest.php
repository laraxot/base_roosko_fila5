<?php

declare(strict_types=1);

use Filament\Auth\MultiFactor\App\AppAuthentication;
use Modules\User\Actions\Auth\EnableAppAuthenticationAction;
use Modules\User\Actions\Auth\GetTwoFactorStatusAction;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Enums\TwoFactorStatus;
use Modules\User\Tests\TestCase;

/*
 * Story User 0177: enrollment 2FA lato server con provider Filament.
 */

uses(TestCase::class);

test('enrollment imposta segreto e codici e abilita lo stato 2fa', function (): void {
    $user = UserFactory::new()->createOne(['email' => 'enroll2fa.'.uniqid().'@example.com']);

    $result = app(EnableAppAuthenticationAction::class)->execute($user);
    $user->refresh();

    expect($user->getAppAuthenticationSecret())->toBe($result['secret'])
        ->and(app(GetTwoFactorStatusAction::class)->execute($user))->toBe(TwoFactorStatus::Enabled)
        ->and($result['recovery_codes'])->toHaveCount(8)
        ->and($result['otpauth_uri'])->toContain($result['secret'])
        ->and(AppAuthentication::make()->getRecoveryCodes($user))->toHaveCount(8);
});

test('enrollment rifiutata se la 2fa e\' gia\' abilitata', function (): void {
    $user = UserFactory::new()->createOne(['email' => 'enroll2fa2.'.uniqid().'@example.com']);
    $action = app(EnableAppAuthenticationAction::class);
    $action->execute($user);

    $action->execute($user);
})->throws(RuntimeException::class);
