<?php

declare(strict_types=1);

use Modules\User\Actions\Auth\IsPrivilegedAccountAction;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\BaseUser;
use Modules\User\Models\Role;
use Modules\User\Tests\TestCase;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Enums\MultiFactorAuthenticationModeEnum;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * MFA account privilegiati (quaeris-tv/base_quaeris_fila5#331, M25 T02, NT artt. 6 e 8.1).
 *
 * Prima il vincolo dipendeva solo dal modo del dominio: con `optional` un super-admin
 * senza fattore otteneva un token auth:api con la sola password, dal login API e dal
 * password grant di Passport. Ora un account privilegiato (super-admin, admin,
 * <modulo>::admin) non riceve mai un token con la sola password quando la MFA del
 * dominio e' attiva. Con `disabled` non c'e' dove arruolarsi: la regola non si applica
 * (docs/sicurezza/mfa-account-privilegiati-331.md). Dati sintetici.
 */

beforeEach(function (): void {
    config(['activitylog.enabled' => false]);
});

/**
 * Esegue $body con il modo MFA del dominio fissato, e rimette quello di prima.
 *
 * @param  Closure(): void  $body
 */
function privilegedMfa331WithMode(MultiFactorAuthenticationModeEnum $mode, Closure $body): void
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

/** Utente sintetico senza fattore MFA, con il ruolo dato (null = nessun ruolo). */
function privilegedMfa331User(?string $role): BaseUser
{
    $user = UserFactory::new()->createOne(['email' => 'mfa-priv-331.'.uniqid().'@example.com']);
    if ($role !== null) {
        Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        $user->assignRole($role);
    }

    return $user;
}

test('IsPrivilegedAccountAction riconosce super-admin, admin e admin di modulo', function (string $role): void {
    expect(app(IsPrivilegedAccountAction::class)->execute(privilegedMfa331User($role)))->toBeTrue();
})->with(['super-admin', 'admin', 'quaeris::admin']);

test('IsPrivilegedAccountAction non allarga il privilegio a ruoli operativi o a chi non ha ruoli', function (?string $role): void {
    expect(app(IsPrivilegedAccountAction::class)->execute(privilegedMfa331User($role)))->toBeFalse();
})->with([
    'nessun ruolo' => [null],
    'operatore di modulo' => ['quaeris::operator'],
    'lettore di modulo' => ['quaeris::reader'],
]);

test('login API: privilegiato senza fattore in dominio optional non riceve il token', function (string $role): void {
    privilegedMfa331WithMode(MultiFactorAuthenticationModeEnum::Optional, function () use ($role): void {
        $user = privilegedMfa331User($role);

        $response = $this->postJson('/api/user/login', [
            'email' => (string) $user->email,
            'password' => 'password123',
        ]);

        $response->assertForbidden()
            ->assertJsonPath('data.error', 'mfa_required')
            ->assertJsonMissingPath('data.token');
        $this->assertGuest();
    });
})->with(['super-admin', 'admin', 'quaeris::admin']);

test('password grant: privilegiato senza fattore in dominio optional e\' rifiutato', function (string $role): void {
    privilegedMfa331WithMode(MultiFactorAuthenticationModeEnum::Optional, function () use ($role): void {
        expect(privilegedMfa331User($role)->validateForPassportPasswordGrant('password123'))->toBeFalse();
    });
})->with(['super-admin', 'admin', 'quaeris::admin']);

// Il vincolo dei privilegiati non diventa di nascosto un vincolo per tutti.
test('dominio optional: utente non privilegiato senza fattore riceve ancora il token', function (): void {
    privilegedMfa331WithMode(MultiFactorAuthenticationModeEnum::Optional, function (): void {
        $user = privilegedMfa331User('quaeris::operator');

        $response = $this->postJson('/api/user/login', [
            'email' => (string) $user->email,
            'password' => 'password123',
        ]);

        $response->assertOk();
        Assert::assertNotEmpty($response->json('data.token'));
        expect($user->validateForPassportPasswordGrant('password123'))->toBeTrue();
    });
});

// Scelta dichiarata: con `disabled` (solo sviluppo locale) non c'e' provider dove arruolarsi.
test('dominio disabled: la regola dei privilegiati non si applica', function (): void {
    privilegedMfa331WithMode(MultiFactorAuthenticationModeEnum::Disabled, function (): void {
        expect(privilegedMfa331User('super-admin')->validateForPassportPasswordGrant('password123'))->toBeTrue();
    });
});

// Il 403 arriva solo dopo la password giusta: chi sbaglia non scopre chi e' privilegiato.
test('login API: privilegiato con password sbagliata risponde 401, non mfa_required', function (): void {
    privilegedMfa331WithMode(MultiFactorAuthenticationModeEnum::Optional, function (): void {
        $user = privilegedMfa331User('super-admin');

        $response = $this->postJson('/api/user/login', [
            'email' => (string) $user->email,
            'password' => 'password-sbagliata',
        ]);

        $response->assertUnauthorized()->assertJsonPath('data.error', 'Unauthorised');
        Assert::assertStringNotContainsString('mfa_required', (string) $response->getContent());
        $this->assertGuest();
    });
});
