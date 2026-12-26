<?php

declare(strict_types=1);

use Modules\User\Actions\Auth\GetTwoFactorStatusAction;
use Modules\User\Actions\Auth\ResetAppAuthenticationAction;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Enums\TwoFactorStatus;
use Modules\User\Tests\TestCase;

/*
 * Story User 0176: stato 2FA per la tabella utenti e reset amministrativo.
 * Lo stato segue Filament (`AppAuthentication::isEnabled` = segreto presente).
 */

uses(TestCase::class);

test('stato 2fa disabilitata senza segreto, abilitata con segreto', function (): void {
    $user = UserFactory::new()->createOne(['email' => 'stato2fa.'.uniqid().'@example.com']);
    $action = app(GetTwoFactorStatusAction::class);

    expect($action->execute($user))->toBe(TwoFactorStatus::Disabled);

    $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    expect($action->execute($user))->toBe(TwoFactorStatus::Enabled);
});

test('reset azzera segreto e codici e lo stato torna disabilitata', function (): void {
    $user = UserFactory::new()->createOne(['email' => 'reset2fa.'.uniqid().'@example.com']);
    $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
    $user->saveAppAuthenticationRecoveryCodes(['codice-uno']);

    app(ResetAppAuthenticationAction::class)->execute($user);
    $user->refresh();

    expect($user->getAppAuthenticationSecret())->toBeNull()
        ->and($user->getAppAuthenticationRecoveryCodes())->toBeNull()
        ->and(app(GetTwoFactorStatusAction::class)->execute($user))->toBe(TwoFactorStatus::Disabled);
});
