<?php

declare(strict_types=1);

namespace Modules\User\Tests\Unit\Actions;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Mockery;
use Modules\User\Actions\Socialite\LoginUserAction;
use Modules\User\Tests\Support\FakeTenantUserConfig;
use Modules\User\Tests\TestCase;
use Modules\Xot\Contracts\UserContract;
use PHPUnit\Framework\Assert;

uses(TestCase::class)->group('no-user-db');

/*
 * laraxot/module_quaeris_fila5#84 (REQ-03): con `sso_require_single_tenant` acceso, chi entra via SSO sta con un solo gestore.
 * Il controllo e' privato in `LoginUserAction` (unico punto di login SSO): lo si interroga per riflessione, senza il login vero.
 * Utenti in memoria, nessun database.
 */

/**
 * @param  list<string>  $roles
 */
function singleTenantUser(array $roles, int $tenants): UserContract
{
    $user = Mockery::mock(UserContract::class, Authenticatable::class);
    Assert::assertInstanceOf(UserContract::class, $user);
    $user->shouldReceive('hasRole')->andReturnUsing(
        static fn (mixed $role): bool => \is_string($role) && \in_array($role, $roles, true),
    );
    $relation = Mockery::mock(BelongsToMany::class);
    $relation->shouldReceive('count')->andReturn($tenants);
    $user->shouldReceive('tenants')->andReturn($relation);

    return $user;
}

function singleTenantViolated(UserContract $user): bool
{
    $method = new \ReflectionMethod(LoginUserAction::class, 'violatesSingleTenant');
    $result = $method->invoke(new LoginUserAction, $user);

    return $result === true;
}

test('spenta (default): nessun controllo, nemmeno con zero o piu\' gestori', function (): void {
    FakeTenantUserConfig::bind([]);

    foreach ([0, 1, 3] as $tenants) {
        Assert::assertFalse(singleTenantViolated(singleTenantUser([], $tenants)), (string) $tenants);
    }
});

test('accesa: un solo gestore passa, zero o piu\' di uno no', function (): void {
    FakeTenantUserConfig::bind(['sso_require_single_tenant' => true]);

    Assert::assertFalse(singleTenantViolated(singleTenantUser([], 1)));
    Assert::assertTrue(singleTenantViolated(singleTenantUser([], 0)));
    Assert::assertTrue(singleTenantViolated(singleTenantUser([], 2)));
});

test('accesa: il super-admin (lo staff del fornitore) e\' fuori dal controllo', function (): void {
    FakeTenantUserConfig::bind(['sso_require_single_tenant' => true]);

    Assert::assertFalse(singleTenantViolated(singleTenantUser(['super-admin'], 0)));
    Assert::assertFalse(singleTenantViolated(singleTenantUser(['super-admin'], 4)));
});
