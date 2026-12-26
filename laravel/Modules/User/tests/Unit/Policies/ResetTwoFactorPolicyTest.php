<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\Role;
use Modules\User\Models\User;
use Modules\User\Tests\TestCase;
use Modules\Xot\Contracts\UserContract;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Recovery MFA fail-closed (art. 6/8.1 Norme Tecniche, laraxot/module_quaeris_fila5#84/#191):
 * azzerare il secondo fattore di un account privilegiato e' un'abilita' dedicata
 * (`resetTwoFactor`), non `update` — che vale anche per se stessi. Mai auto-reset senza
 * codice, mai reset di un super-admin da parte di un amministratore utenti.
 */

function resetTwoFactorUser(?string $role = null): UserContract&Model
{
    $user = User::query()->forceCreate(UserFactory::new()->makeOne()->getAttributes());
    if ($role !== null) {
        Role::findOrCreate($role, 'web');
        $user->assignRole($role);
    }

    return $user;
}

test('un amministratore utenti resetta la MFA di un altro utente, non la propria ne\' quella di un super-admin', function (): void {
    $admin = resetTwoFactorUser('admin');
    $altro = resetTwoFactorUser();
    $superAdmin = resetTwoFactorUser('super-admin');

    Assert::assertTrue(Gate::forUser($admin)->allows('resetTwoFactor', $altro), 'altro utente');
    Assert::assertFalse(Gate::forUser($admin)->allows('resetTwoFactor', $admin), 'se stesso');
    Assert::assertFalse(Gate::forUser($admin)->allows('resetTwoFactor', $superAdmin), 'super-admin');
});

test('un utente senza ruoli amministrativi non resetta la MFA di nessuno, nemmeno la propria', function (): void {
    $utente = resetTwoFactorUser();
    $altro = resetTwoFactorUser();

    Assert::assertFalse(Gate::forUser($utente)->allows('resetTwoFactor', $altro), 'altro utente');
    Assert::assertFalse(Gate::forUser($utente)->allows('resetTwoFactor', $utente), 'se stesso');
    // `update` su se stessi resta lecito (profilo), ma non e' piu' la chiave del reset MFA.
    Assert::assertTrue(Gate::forUser($utente)->allows('update', $utente), 'update se stesso');
});

test('un super-admin resetta la MFA di un altro super-admin, non la propria', function (): void {
    $superAdmin = resetTwoFactorUser('super-admin');
    $altroSuperAdmin = resetTwoFactorUser('super-admin');

    Assert::assertTrue(Gate::forUser($superAdmin)->allows('resetTwoFactor', $altroSuperAdmin), 'altro super-admin');
    Assert::assertFalse(Gate::forUser($superAdmin)->allows('resetTwoFactor', $superAdmin), 'se stesso');
});
