<?php

declare(strict_types=1);

namespace Modules\UI\Tests\Unit;

use Illuminate\Auth\GenericUser;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\Auth;
use Modules\UI\Actions\GetUserDataAction;
use Modules\UI\Tests\TestCase;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
use PHPUnit\Framework\Assert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(TestCase::class);

/**
 * Utente in memoria, con le relazioni Spatie già impostate.
 *
 * `getRoleNames()` e `getAllPermissions()` leggono le relazioni `roles` e `permissions`:
 * pre-impostandole con `setRelation()` l'azione percorre gli stessi rami senza aprire una
 * connessione. Non è una scorciatoia — è il modo di provare la logica dell'azione invece
 * della disponibilità del database.
 *
 * @see Modules/UI/docs/contracts/get-user-data-action.md
 *
 * @param  array<int, string>  $roles
 * @param  array<int, string>  $permissions
 * @param  array<string, mixed>  $attributes
 */
function uiAuthUser(array $roles = [], array $permissions = [], array $attributes = []): Authenticatable
{
    // il modello utente vero del progetto (UserContract), in memoria: l'azione accetta solo quello
    $class = XotData::make()->getUserClass();
    $user = new $class;
    // UserContract estende Authenticatable: basta verificare il contratto del progetto.
    Assert::assertInstanceOf(UserContract::class, $user);
    $user->forceFill(array_merge([
        'id' => '5814cab3-0000-4000-8000-000000000042',
        'name' => 'Mario Rossi',
        'email' => 'mario.rossi@example.test',
    ], $attributes));
    // ogni ruolo ha gia' la sua relazione `permissions` (vuota): getAllPermissions() non apre il database.
    // Gli id servono: merge() delle collezioni Eloquent indicizza per chiave, senza id i permessi collassano in uno.
    $user->setRelation('roles', new EloquentCollection(array_map(
        static fn (string $name, int $i): Role => tap(new Role)->forceFill(['id' => $i + 1, 'name' => $name])->setRelation('permissions', new EloquentCollection),
        $roles,
        array_keys($roles),
    )));
    $user->setRelation('permissions', new EloquentCollection(array_map(
        static fn (string $name, int $i): Permission => tap(new Permission)->forceFill(['id' => $i + 1, 'name' => $name]),
        $permissions,
        array_keys($permissions),
    )));

    return $user;
}

afterEach(function (): void {
    Auth::forgetGuards();
});

it('restituisce null quando nessuno è autenticato', function (): void {
    Assert::assertNull(app(GetUserDataAction::class)->execute());
})->group('UI-USERDATA-INV-1');

it('restituisce null quando l autenticato non è un User del modulo', function (): void {
    // Un Authenticatable qualsiasi non basta: l'azione richiede il modello del dominio.
    Auth::setUser(new GenericUser(['id' => 1, 'name' => 'Estraneo']));

    Assert::assertNull(app(GetUserDataAction::class)->execute());
})->group('UI-USERDATA-INV-1');

it('mappa identità, nome e email dell utente autenticato', function (): void {
    Auth::setUser(uiAuthUser());

    $data = app(GetUserDataAction::class)->execute();

    Assert::assertNotNull($data);
    // la chiave uuid arriva intera, non convertita in numero
    Assert::assertSame('5814cab3-0000-4000-8000-000000000042', $data->id);
    Assert::assertSame('Mario Rossi', $data->name);
    Assert::assertSame('mario.rossi@example.test', $data->email);
});

it('usa profile_photo_path come avatar quando è presente', function (): void {
    Auth::setUser(uiAuthUser(attributes: ['profile_photo_path' => 'avatars/mario.jpg']));

    $data = app(GetUserDataAction::class)->execute();

    Assert::assertNotNull($data);
    Assert::assertSame('avatars/mario.jpg', $data->avatar);
})->group('UI-USERDATA-INV-5');

it('lascia l avatar nullo quando non c è né foto né profilo caricato', function (): void {
    Auth::setUser(uiAuthUser());

    $data = app(GetUserDataAction::class)->execute();

    Assert::assertNotNull($data);
    Assert::assertNull($data->avatar);
})->group('UI-USERDATA-INV-5');

it('prende il primo ruolo, non tutti', function (): void {
    Auth::setUser(uiAuthUser(roles: ['hr-manager', 'evaluator']));

    $data = app(GetUserDataAction::class)->execute();

    Assert::assertNotNull($data);
    Assert::assertSame('hr-manager', $data->role);
})->group('UI-USERDATA-INV-4');

it('lascia il ruolo nullo quando l utente non ne ha', function (): void {
    Auth::setUser(uiAuthUser());

    $data = app(GetUserDataAction::class)->execute();

    Assert::assertNotNull($data);
    Assert::assertNull($data->role);
})->group('UI-USERDATA-INV-4');

it('elenca i permessi per nome', function (): void {
    Auth::setUser(uiAuthUser(permissions: ['schede.view', 'schede.update']));

    $data = app(GetUserDataAction::class)->execute();

    Assert::assertNotNull($data);
    Assert::assertContains('schede.view', $data->permissions);
    Assert::assertContains('schede.update', $data->permissions);
})->group('UI-USERDATA-INV-4');

it('restituisce impostazioni vuote quando il profilo non è caricato', function (): void {
    Auth::setUser(uiAuthUser());

    $data = app(GetUserDataAction::class)->execute();

    Assert::assertNotNull($data);
    Assert::assertSame([], $data->settings);
})->group('UI-USERDATA-INV-3');
