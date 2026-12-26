<?php

declare(strict_types=1);

use Modules\User\Database\Factories\UserFactory;
use Modules\User\Tests\TestCase;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Enums\MultiFactorAuthenticationModeEnum;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * QA avversaria #84: il login API (email+password) emetteva un token Passport personale
 * senza secondo fattore. Per un utente con MFA attiva (o in un dominio dove la MFA e'
 * obbligatoria) la sola password non deve bastare: niente token, fail-closed.
 * Il token avrebbe aperto le rotte auth:api saltando la challenge del pannello.
 */

beforeEach(function (): void {
    config(['activitylog.enabled' => false]);
});

/**
 * Esegue $body con il modo MFA del dominio fissato, e rimette quello di prima (#371).
 * Senza, i casi dipendono dal modo dell'ambiente di test: con `required` il ramo
 * «fattore attivo» del controller potrebbe sparire senza che nessun test fallisca.
 *
 * @param  Closure(): void  $body
 */
function apiLoginMfa371WithMode(MultiFactorAuthenticationModeEnum $mode, Closure $body): void
{
    $xot = XotData::make();
    $previous = $xot->multi_factor_authentication;
    $xot->multi_factor_authentication = $mode;

    try {
        $body();
    } finally {
        $xot->multi_factor_authentication = $previous;
        $prop = new ReflectionProperty(XotData::class, 'instance');
        $prop->setValue(null, $xot);
    }
}

test('api login does not issue a token to a user with mfa enrolled', function (): void {
    $user = UserFactory::new()->createOne(['email' => 'mfa-api.'.uniqid().'@example.com']);
    $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $response = $this->postJson('/api/user/login', [
        'email' => (string) $user->email,
        'password' => 'password123',
    ]);

    $response->assertForbidden();
    Assert::assertStringNotContainsString('token', (string) $response->getContent());
});

test('api login does not issue a token when mfa is required and not yet enrolled', function (): void {
    $xot = XotData::make();
    $previous = $xot->multi_factor_authentication;
    $xot->multi_factor_authentication = MultiFactorAuthenticationModeEnum::Required;

    try {
        $user = UserFactory::new()->createOne(['email' => 'mfa-req.'.uniqid().'@example.com']);

        $response = $this->postJson('/api/user/login', [
            'email' => (string) $user->email,
            'password' => 'password123',
        ]);

        $response->assertForbidden();
        Assert::assertStringNotContainsString('token', (string) $response->getContent());
    } finally {
        $xot->multi_factor_authentication = $previous;
        $prop = new ReflectionProperty(XotData::class, 'instance');
        $prop->setValue(null, $xot);
    }
});

/*
 * #371 «nessun bypass»: il fattore attivo blocca il token in ogni modo del dominio,
 * non solo quando la MFA e' obbligatoria. La risposta porta il codice `mfa_required`
 * (contratto per i client) e sulla guardia non resta nessun utente autenticato.
 */
test('api login con fattore attivo risponde mfa_required in ogni modo del dominio', function (MultiFactorAuthenticationModeEnum $mode): void {
    apiLoginMfa371WithMode($mode, function () use ($mode): void {
        $user = UserFactory::new()->createOne(['email' => 'mfa-api-'.$mode->value.'.'.uniqid().'@example.com']);
        $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        $response = $this->postJson('/api/user/login', [
            'email' => (string) $user->email,
            'password' => 'password123',
        ]);

        $response->assertForbidden()
            ->assertJsonPath('success', false)
            ->assertJsonPath('data.error', 'mfa_required')
            ->assertJsonMissingPath('data.token');
        $this->assertGuest();
    });
})->with([
    'required' => [MultiFactorAuthenticationModeEnum::Required],
    'optional' => [MultiFactorAuthenticationModeEnum::Optional],
    'disabled' => [MultiFactorAuthenticationModeEnum::Disabled],
]);

test('api login senza fattore in dominio required risponde mfa_required e non lascia sessione', function (): void {
    apiLoginMfa371WithMode(MultiFactorAuthenticationModeEnum::Required, function (): void {
        $user = UserFactory::new()->createOne(['email' => 'mfa-req-code.'.uniqid().'@example.com']);

        $response = $this->postJson('/api/user/login', [
            'email' => (string) $user->email,
            'password' => 'password123',
        ]);

        $response->assertForbidden()
            ->assertJsonPath('data.error', 'mfa_required')
            ->assertJsonMissingPath('data.token');
        $this->assertGuest();
    });
});

// Il 403 `mfa_required` arriva solo dopo la password giusta: con quella sbagliata resta 401.
test('api login con fattore attivo e password sbagliata risponde 401, non mfa_required', function (): void {
    apiLoginMfa371WithMode(MultiFactorAuthenticationModeEnum::Required, function (): void {
        $user = UserFactory::new()->createOne(['email' => 'mfa-api-bad.'.uniqid().'@example.com']);
        $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        $response = $this->postJson('/api/user/login', [
            'email' => (string) $user->email,
            'password' => 'password-sbagliata',
        ]);

        $response->assertUnauthorized()
            ->assertJsonPath('data.error', 'Unauthorised');
        Assert::assertStringNotContainsString('mfa_required', (string) $response->getContent());
        $this->assertGuest();
    });
});
