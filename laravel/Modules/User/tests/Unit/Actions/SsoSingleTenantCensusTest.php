<?php

declare(strict_types=1);

namespace Modules\User\Tests\Unit\Actions;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Mockery;
use Modules\User\Actions\Socialite\CensusSsoUsersOutsideSingleTenantAction;
use Modules\User\Actions\Socialite\IsOutsideSingleTenantAction;
use Modules\User\Tests\TestCase;
use Modules\Xot\Contracts\UserContract;
use PHPUnit\Framework\Assert;

uses(TestCase::class)->group('no-user-db');

/*
 * laraxot/module_quaeris_fila5#84: prima di accendere `sso_require_single_tenant` si conta chi resterebbe fuori,
 * con la stessa regola del login. Utenti in memoria, nessun database.
 */

/**
 * @param  list<string>  $roles
 */
function censusUser(string $id, array $roles, int $tenants): UserContract
{
    $user = Mockery::mock(UserContract::class, Authenticatable::class);
    Assert::assertInstanceOf(UserContract::class, $user);
    $user->shouldReceive('hasRole')->andReturnUsing(
        static fn (mixed $role): bool => \is_string($role) && \in_array($role, $roles, true),
    );
    $relation = Mockery::mock(BelongsToMany::class);
    $relation->shouldReceive('count')->andReturn($tenants);
    $user->shouldReceive('tenants')->andReturn($relation);
    $user->shouldReceive('getAuthIdentifier')->andReturn($id);

    return $user;
}

test('la regola: un solo gestore passa, zero o piu\' no, il super-admin e\' fuori', function (): void {
    $rule = new IsOutsideSingleTenantAction;

    Assert::assertFalse($rule->execute(censusUser('1', [], 1)));
    Assert::assertTrue($rule->execute(censusUser('2', [], 0)));
    Assert::assertTrue($rule->execute(censusUser('3', [], 2)));
    Assert::assertFalse($rule->execute(censusUser('4', ['super-admin'], 0)));
    Assert::assertFalse($rule->execute(censusUser('5', ['super-admin'], 3)));
});

test('il censimento separa senza gestore e con piu\' gestori, e conta tutti i controllati', function (): void {
    $census = (new CensusSsoUsersOutsideSingleTenantAction)->execute([
        censusUser('a', [], 1),
        censusUser('b', [], 0),
        censusUser('c', [], 2),
        censusUser('d', ['super-admin'], 0),
        censusUser('e', [], 5),
    ]);

    Assert::assertSame(4, $census['checked']); // D34 (#84): super-admin fuori dal conteggio, come l'etichetta del comando
    Assert::assertSame(['b'], $census['zero']);
    Assert::assertSame(['c', 'e'], $census['many']);
});

test('nessun utente SSO: niente da segnalare', function (): void {
    $census = (new CensusSsoUsersOutsideSingleTenantAction)->execute([]);

    Assert::assertSame(['checked' => 0, 'zero' => [], 'many' => []], $census);
});

test('D34 #84: lo stesso utente SSO due volte conta una volta sola', function (): void {
    $census = (new CensusSsoUsersOutsideSingleTenantAction)->execute([
        censusUser('x', [], 0),
        censusUser('x', [], 0),
        censusUser('y', ['super-admin'], 0),
    ]);

    Assert::assertSame(1, $census['checked']);
    Assert::assertSame(['x'], $census['zero']);
    Assert::assertSame([], $census['many']);
});
