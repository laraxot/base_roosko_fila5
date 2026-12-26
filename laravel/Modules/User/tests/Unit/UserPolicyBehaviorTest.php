<?php

declare(strict_types=1);

namespace Modules\User\Tests\Unit;

use Mockery;
use Modules\User\Models\Permission;
use Modules\User\Models\Policies\PermissionPolicy;
use Modules\User\Models\Policies\RolePolicy;
use Modules\User\Models\Policies\TeamPermissionPolicy;
use Modules\User\Models\Policies\TeamPolicy;
use Modules\User\Models\Role;
use Modules\User\Models\Team;
use Modules\User\Models\TeamPermission;
use Modules\User\Tests\TestCase;
use Modules\Xot\Contracts\UserContract;
use PHPUnit\Framework\Assert;

uses(TestCase::class)->group('no-user-db');

/**
 * @param  list<string>  $roles
 * @return Mockery\MockInterface&UserContract
 */
function userBehaviorUser(
    array $roles = [],
    bool $ownsTeam = false,
    bool $belongsToTeam = false,
): UserContract {
    /** @var Mockery\MockInterface&UserContract $user */
    $user = Mockery::mock(UserContract::class);
    TestCase::mockeryExpect($user->shouldReceive('hasRole'))
        ->andReturnUsing(static function (array|string $richiesti) use ($roles): bool {
            /** @var list<string> $normalizzati */
            $normalizzati = is_array($richiesti) ? $richiesti : [$richiesti];

            return array_intersect($normalizzati, $roles) !== [];
        });
    TestCase::mockeryExpect($user->shouldReceive('ownsTeam'))->andReturn($ownsTeam);
    TestCase::mockeryExpect($user->shouldReceive('belongsToTeam'))->andReturn($belongsToTeam);

    return $user;
}

afterEach(function (): void {
    Mockery::close();
});

test('RolePolicy: view true, viewAny/create/update/delete/addTeamMember false (solo super-admin via before)', function (): void {
    // Gestire i ruoli e' riservato al super-admin: concederlo a chi amministra gli utenti permetterebbe
    // di rinominare o assegnarsi super-admin (escalation, vedi docblock di RolePolicy).
    $policy = new RolePolicy;
    $role = new Role;
    $user = userBehaviorUser();

    Assert::assertFalse($policy->viewAny($user));
    Assert::assertTrue($policy->view($user, $role));
    Assert::assertFalse($policy->create($user));
    Assert::assertFalse($policy->update($user, $role));
    Assert::assertFalse($policy->delete($user, $role));
    Assert::assertFalse($policy->addTeamMember($user, $role));
});

test('PermissionPolicy: mutazioni negate a chi non e super-admin ne user::admin (#104)', function (): void {
    // Il catalogo e dichiarato (PermissionSeeder): creare/rinominare/cancellare un permesso
    // fuori matrice riapre l'autocreazione chiusa da #104 e puo concedere o togliere accessi.
    // Super-admin e user::admin passano da XotBasePolicy::before(), come per RolePolicy.
    $policy = new PermissionPolicy;
    $permission = new Permission;
    $user = userBehaviorUser();

    Assert::assertFalse($policy->viewAny($user));
    Assert::assertFalse($policy->create($user));
    Assert::assertFalse($policy->update($user, $permission));
    Assert::assertFalse($policy->delete($user, $permission));
    Assert::assertFalse($policy->restore($user, $permission));
    Assert::assertFalse($policy->forceDelete($user, $permission));
    Assert::assertTrue($policy->before(userBehaviorUser(['super-admin']), 'create'));
    Assert::assertTrue($policy->before(userBehaviorUser(['user::admin']), 'delete'));
});

test('TeamPermissionPolicy: assegnazioni negate a chi non e super-admin ne user::admin (#104)', function (): void {
    // Policy vuota = metodi mancanti: Filament li considera consentiti. Assegnare un
    // permesso a un utente nel team e' una concessione, va riservata come i ruoli.
    $policy = new TeamPermissionPolicy;
    $record = new TeamPermission;
    $user = userBehaviorUser();

    Assert::assertFalse($policy->viewAny($user));
    Assert::assertFalse($policy->view($user, $record));
    Assert::assertFalse($policy->create($user));
    Assert::assertFalse($policy->update($user, $record));
    Assert::assertFalse($policy->delete($user, $record));
    Assert::assertTrue($policy->before(userBehaviorUser(['user::admin']), 'create'));
});

test('TeamPolicy: view legato a belongsToTeam, mutazioni a ownsTeam', function (): void {
    $policy = new TeamPolicy;
    $team = new Team;
    $outsider = userBehaviorUser();
    $member = userBehaviorUser(belongsToTeam: true);
    $owner = userBehaviorUser(ownsTeam: true, belongsToTeam: true);

    Assert::assertFalse($policy->viewAny($outsider));
    Assert::assertFalse($policy->view($outsider, $team));
    Assert::assertTrue($policy->view($member, $team));
    Assert::assertTrue($policy->create($outsider));

    Assert::assertFalse($policy->update($member, $team));
    Assert::assertTrue($policy->update($owner, $team));
    Assert::assertTrue($policy->addTeamMember($owner, $team));
    Assert::assertTrue($policy->removeTeamMember($owner, $team));
    Assert::assertTrue($policy->delete($owner, $team));
    Assert::assertFalse($policy->delete($member, $team));
});

test('UserBasePolicy before: super-admin bypass', function (): void {
    $policy = new RolePolicy;
    Assert::assertTrue($policy->before(userBehaviorUser(['super-admin']), 'viewAny'));
    Assert::assertNull($policy->before(userBehaviorUser(), 'viewAny'));
});
