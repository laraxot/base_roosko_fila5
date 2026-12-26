<?php

declare(strict_types=1);

use Illuminate\Support\Str;
use Modules\User\Actions\Auth\ResetAppAuthenticationAction;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\OauthRefreshToken;
use Modules\User\Models\OauthToken;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * QA avversaria quinto giro #84: il reset MFA (telefono e codici persi,
 * recovery privilegiati) azzerava il fattore ma lasciava vivi i token
 * Passport gia' emessi e il cookie "ricordami": una sessione/token
 * dell'attaccante (o del telefono perso) restava un ingresso auth:api
 * senza secondo fattore anche dopo la recovery. Il reset deve chiudere
 * gli accessi gia' concessi, come disattivazione e cancellazione account.
 */

beforeEach(function (): void {
    config(['activitylog.enabled' => false]);
});

test('il reset MFA revoca token Passport, refresh e remember token', function (): void {
    $oldRememberToken = Str::random(20);
    $user = UserFactory::new()->createOne([
        'email' => 'mfa-reset.'.uniqid().'@example.com',
        'remember_token' => $oldRememberToken,
    ]);
    $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
    $other = UserFactory::new()->createOne();
    $clientId = (string) Str::uuid();

    $tokenId = Str::random(80);
    OauthToken::query()->forceCreate([
        'id' => $tokenId,
        'user_id' => $user->getKey(),
        'client_id' => $clientId,
        'name' => 'test',
        'scopes' => [],
        'revoked' => false,
        'expires_at' => now()->addDay(),
    ]);
    $refreshId = Str::random(80);
    OauthRefreshToken::query()->forceCreate([
        'id' => $refreshId,
        'access_token_id' => $tokenId,
        'revoked' => false,
        'expires_at' => now()->addDays(30),
    ]);
    $otherTokenId = Str::random(80);
    OauthToken::query()->forceCreate([
        'id' => $otherTokenId,
        'user_id' => $other->getKey(),
        'client_id' => $clientId,
        'name' => 'test',
        'scopes' => [],
        'revoked' => false,
        'expires_at' => now()->addDay(),
    ]);

    app(ResetAppAuthenticationAction::class)->execute($user);

    Assert::assertNull($user->fresh()?->getAppAuthenticationSecret());
    Assert::assertTrue((bool) OauthToken::query()->findOrFail($tokenId)->revoked);
    Assert::assertTrue((bool) OauthRefreshToken::query()->findOrFail($refreshId)->revoked);
    Assert::assertFalse((bool) OauthToken::query()->findOrFail($otherTokenId)->revoked);
    Assert::assertNotSame($oldRememberToken, $user->fresh()?->remember_token);
});
