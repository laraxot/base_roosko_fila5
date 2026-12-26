<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Modules\User\Models\BaseUser;
use Modules\User\Models\Policies\UserPolicy;
use Modules\Xot\Contracts\UserContract;
use PHPUnit\Framework\Assert;

/*
 * module_quaeris_fila5#110: un amministratore legato a un gestore vede, aggiorna (anche `is_active`) e cancella solo gli utenti
 * dei propri gestori. In memoria, senza database: i gestori di ciascun utente arrivano da una mappa id -> chiavi.
 */

/**
 * @param  list<string>  $roles
 */
function tenantScopeUser(int $id, array $roles = []): BaseUser
{
    $user = new class extends BaseUser
    {
        /** @var list<string> */
        public array $roleNames = [];

        /** @param array<int, string>|Collection<int, string> $roles */
        public function hasRole($roles, ?string $guard = null): bool
        {
            foreach (is_array($roles) ? $roles : [$roles] as $role) {
                if (in_array($role, $this->roleNames, true)) {
                    return true;
                }
            }

            return false;
        }
    };
    $user->forceFill(['id' => $id]);
    $user->roleNames = $roles;

    return $user;
}

/**
 * @param  array<int, list<int>>  $tenantsByUser
 */
function tenantScopePolicy(array $tenantsByUser): UserPolicy
{
    return new class($tenantsByUser) extends UserPolicy
    {
        /** @param array<int, list<int>> $tenantsByUser */
        public function __construct(private array $tenantsByUser) {}

        protected function tenantKeys(UserContract $user): array
        {
            $id = $user->getAuthIdentifier();

            // BaseUser casta id a stringa: la mappa e' indicizzata per int.
            return is_numeric($id) ? ($this->tenantsByUser[(int) $id] ?? []) : [];
        }
    };
}

test('an admin acts on users of their own gestore', function (): void {
    $policy = tenantScopePolicy([1 => [10], 2 => [10]]);
    $admin = tenantScopeUser(1, ['admin']);
    $target = tenantScopeUser(2);

    Assert::assertTrue($policy->view($admin, $target));
    Assert::assertTrue($policy->update($admin, $target));
    Assert::assertTrue($policy->delete($admin, $target));
});
test('an admin does not act on users of another gestore', function (): void {
    $policy = tenantScopePolicy([1 => [10], 2 => [20]]);
    $admin = tenantScopeUser(1, ['admin']);
    $target = tenantScopeUser(2);

    Assert::assertFalse($policy->view($admin, $target));
    Assert::assertFalse($policy->update($admin, $target));
    Assert::assertFalse($policy->delete($admin, $target));
});
test('an admin of a gestore does not act on a user who belongs to no gestore', function (): void {
    $policy = tenantScopePolicy([1 => [10]]);

    Assert::assertFalse($policy->update(tenantScopeUser(1, ['admin']), tenantScopeUser(2)));
});
test('an admin of several gestori acts on a user of any of them', function (): void {
    $policy = tenantScopePolicy([1 => [10, 20], 2 => [20]]);

    Assert::assertTrue($policy->update(tenantScopeUser(1, ['admin']), tenantScopeUser(2)));
});

test('an admin without a gestore keeps acting on every user', function (): void {
    $policy = tenantScopePolicy([2 => [20]]);

    Assert::assertTrue($policy->update(tenantScopeUser(1, ['admin']), tenantScopeUser(2)));
});

test('a user always updates themselves whatever their gestore', function (): void {
    $policy = tenantScopePolicy([1 => [10]]);
    $user = tenantScopeUser(1);

    Assert::assertTrue($policy->update($user, $user));
});
