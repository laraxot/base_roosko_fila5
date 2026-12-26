<?php

declare(strict_types=1);

namespace Modules\User\Tests\Unit\Policies;

use Illuminate\Auth\Access\Gate;
use Mockery;
use Mockery\MockInterface;
use Modules\User\Models\Role;
use Modules\User\Tests\TestCase;
use Modules\Xot\Contracts\UserContract;
use PHPUnit\Framework\Assert;
use ReflectionClass;

use function Safe\file_get_contents;
use function Safe\glob;

uses(TestCase::class)->group('no-user-db');

/*
 * Chiusura sistematica delle policy vuote del modulo User
 * (laraxot/module_quaeris_fila5#104, terzo giro).
 *
 * Una policy vuota non e' neutra: `viewAny` ereditata nega, ma `view`,
 * `create`, `update`, `delete`, `restore` e `forceDelete` non esistono, e
 * Filament (senza strict authorization) considera consentita un'abilita'
 * che la policy non dichiara. Chi raggiunge la pagina diretta di
 * `TenantUser`, `OauthClient`, `PasswordReset`, `TeamUser` e delle altre
 * risorse con policy vuota non trovava nessuna guardia esplicita.
 * Stesso buco, piu' stretto, su `RolePolicy` e `TeamPolicy`: mancavano
 * `restore` e `forceDelete`.
 *
 * La guardia e' sulla forma: ogni policy concreta del modulo dichiara le
 * abilita' che Filament interroga, cosi' una policy vuota nuova fa fallire
 * questo test invece di riaprire il buco in silenzio. Le risposte restano
 * quelle di prima per super-admin e `user::admin` (`XotBasePolicy::before()`).
 */

test('ogni policy concreta User dichiara le abilita CRUD e di massa che Filament interroga', function (): void {
    $abilities = [
        'viewAny', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete',
        'deleteAny', 'forceDeleteAny', 'restoreAny', 'reorder', 'replicate',
        'attach', 'detach', 'associate', 'dissociate', 'xlsExport', 'graduatoriaPdf',
    ];

    $files = glob(__DIR__.'/../../../app/Models/Policies/*Policy.php');
    Assert::assertNotEmpty($files);

    foreach ($files as $file) {
        Assert::assertIsString($file);
        $class = 'Modules\\User\\Models\\Policies\\'.basename($file, '.php');
        Assert::assertTrue(class_exists($class), $class.' non esiste');
        $reflection = new ReflectionClass($class);
        if ($reflection->isAbstract()) {
            continue;
        }
        foreach ($abilities as $ability) {
            Assert::assertTrue(
                $reflection->hasMethod($ability),
                $class.' non dichiara '.$ability.'(): Filament la considera consentita',
            );
        }
    }
});

test('le policy prima vuote negano CRUD a un utente senza ruoli di amministrazione', function (): void {
    /** @var MockInterface&UserContract $user */
    $user = Mockery::mock(UserContract::class);
    $user->shouldReceive('hasRole')->andReturnFalse();

    $emptyBefore = [
        'Authentication', 'Device', 'Notification', 'OauthClient', 'PasswordReset',
        'Profile', 'ProfileTeam', 'SocialiteUser', 'TeamInvitation', 'TeamUser', 'TenantUser',
    ];

    $gate = new Gate(app(), static fn (): UserContract => $user);
    foreach ($emptyBefore as $name) {
        $policyClass = 'Modules\\User\\Models\\Policies\\'.$name.'Policy';
        $modelClass = 'Modules\\User\\Models\\'.$name;
        $record = new $modelClass;
        $gate->policy($modelClass, $policyClass);

        Assert::assertInstanceOf($policyClass, $gate->getPolicyFor($record));
        foreach (['viewAny', 'create'] as $ability) {
            Assert::assertFalse($gate->raw($ability, $modelClass), $name.' '.$ability);
        }
        foreach (['view', 'update', 'delete', 'restore', 'forceDelete'] as $ability) {
            Assert::assertFalse($gate->raw($ability, $record), $name.' '.$ability);
        }
    }
});

test('solo chi amministra gli utenti puo gestire i ruoli dal form utente', function (): void {
    $actor = static function (string ...$roles): UserContract {
        /** @var MockInterface&UserContract $user */
        $user = Mockery::mock(UserContract::class);
        $user->shouldReceive('hasRole')->andReturnUsing(
            static fn (string|array $role): bool => array_filter(is_array($role) ? $role : [$role], static fn (mixed $name): bool => in_array($name, $roles, true)) !== []
        );

        return $user;
    };

    Assert::assertFalse(Role::mayManageRoles(null));
    Assert::assertFalse(Role::mayManageRoles($actor()));
    Assert::assertFalse(Role::mayManageRoles($actor('quaeris::operator')));
    Assert::assertFalse(Role::mayManageRoles($actor('quaeris::admin')), 'admin di un gestore non assegna ruoli, nemmeno a se stesso');
    Assert::assertTrue(Role::mayManageRoles($actor('admin')));
    Assert::assertTrue(Role::mayManageRoles($actor('user::admin')));
    Assert::assertTrue(Role::mayManageRoles($actor('super-admin')));
});

test('il form utente non offre ruoli fuori dalla guardia di assegnazione', function (): void {
    $form = file_get_contents(__DIR__.'/../../../app/Filament/Resources/UserResource/Schemas/UserForm.php');

    // Opzioni filtrate e valore rivalidato sul server, come AttachRoleAction:
    // il CheckboxList `roles` senza guardia lasciava assegnare super-admin
    // (anche a se stessi, da admin di un gestore) aggirando mayAssignSuperAdmin.
    Assert::assertStringContainsString('Role::restrictAssignableBy', $form);
    Assert::assertStringContainsString('Role::mayManageRoles', $form);
});

afterEach(function (): void {
    Mockery::close();
});
