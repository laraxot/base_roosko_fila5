<?php

declare(strict_types=1);

use Mockery\MockInterface;
use Modules\User\Models\Policies\SocialiteUserPolicy;
use Modules\User\Tests\TestCase;
use Modules\Xot\Contracts\UserContract;

use function Safe\file_get_contents;

uses(TestCase::class);

/*
 * Scrivere un legame identita-account decide su quale account si entra: lo fa solo il super-admin. Nessun database.
 */

function ssoPolicyActor(string ...$roles): UserContract
{
    /** @var MockInterface&UserContract $user */
    $user = Mockery::mock(UserContract::class);
    $user->shouldReceive('hasRole')->andReturnUsing(
        static fn (string|array $role): bool => array_filter(
            is_array($role) ? $role : [$role],
            static fn (mixed $name): bool => in_array($name, $roles, true)
        ) !== []
    );

    return $user;
}

afterEach(function (): void {
    Mockery::close();
});

test('il legame identita SSO-account lo scrive solo il super-admin', function (string $ability): void {
    $policy = new SocialiteUserPolicy;

    expect($policy->before(ssoPolicyActor('user::admin'), $ability))->toBeFalse()
        ->and($policy->before(ssoPolicyActor('super-admin'), $ability))->toBeTrue();
})->with(['create', 'update']);

test('user::admin continua a vedere e scollegare i legami', function (string $ability): void {
    expect((new SocialiteUserPolicy)->before(ssoPolicyActor('user::admin'), $ability))->toBeTrue();
})->with(['viewAny', 'view', 'delete']);

test('il login SSO assegna ruoli solo passando dal filtro che toglie super-admin', function (): void {
    $source = file_get_contents(__DIR__.'/../../../app/Actions/Socialite/SetDefaultRolesBySocialiteUserAction.php');

    // Una sola query sui ruoli, e senza operatore: `restrictAssignableBy` esclude i due nomi super-admin.
    expect(substr_count($source, 'Role::query()'))->toBe(1)
        ->and($source)->toContain('Role::restrictAssignableBy(Role::query(), null)');
});
