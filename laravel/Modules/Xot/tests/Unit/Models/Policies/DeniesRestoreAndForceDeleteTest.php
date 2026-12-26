<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Models\Policies;

use Illuminate\Contracts\Auth\Access\Authorizable;
use Illuminate\Support\Facades\Gate;
use Mockery;
use Mockery\MockInterface;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Tests\Fixtures\DemoModel;
use Modules\Xot\Tests\Fixtures\Policies\DeniesRestoreAndForceDeletePolicyProbe;
use Modules\Xot\Tests\TestCase;

/**
 * Filament considera consentita un'abilita' senza metodo nella policy: il trait deve dichiarare
 * restore e forceDelete e negarli a chi non e' super-admin, lasciando passare il super-admin.
 */
uses(TestCase::class)->group('no-user-db');

/** @return UserContract&Authorizable&MockInterface */
function deniesRestoreUser(bool $superAdmin): UserContract
{
    /** @var UserContract&Authorizable&MockInterface $user */
    $user = Mockery::mock(UserContract::class, Authorizable::class);
    $user->shouldReceive('hasRole')->with('super-admin')->andReturn($superAdmin);
    $user->shouldReceive('hasRole')->andReturnTrue();

    return $user;
}

test('restore e forceDelete sono dichiarati e negati anche a chi ha il ruolo del pannello', function (string $ability): void {
    Gate::policy(DemoModel::class, DeniesRestoreAndForceDeletePolicyProbe::class);

    expect(method_exists(DeniesRestoreAndForceDeletePolicyProbe::class, $ability))->toBeTrue()
        ->and(Gate::forUser(deniesRestoreUser(false))->allows($ability, new DemoModel))->toBeFalse();
})->with(['restore', 'forceDelete']);

test('il super-admin puo ripristinare ed eliminare definitivamente', function (string $ability): void {
    Gate::policy(DemoModel::class, DeniesRestoreAndForceDeletePolicyProbe::class);

    expect(Gate::forUser(deniesRestoreUser(true))->allows($ability, new DemoModel))->toBeTrue();
})->with(['restore', 'forceDelete']);
