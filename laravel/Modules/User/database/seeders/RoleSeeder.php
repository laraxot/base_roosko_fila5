<?php

declare(strict_types=1);

namespace Modules\User\Database\Seeders;

use Illuminate\Console\Command;
use Illuminate\Database\Seeder;
use Modules\User\Models\Permission;
use Modules\User\Models\Role;

/**
 * Seeder canonico modello Role (ex RolesSeeder).
 *
 * Decisione R1 (module_quaeris_fila5#120, delega Marco 2026-12-17):
 * `moderator`, `editor` e `guest` restano seminati qui perche' il modulo
 * User e' condiviso fra progetti; in Quaeris sono dichiarati senza
 * lettori ne' permessi (`quaeris.config.authorization.generic_roles_without_readers`).
 * Si tolgono da questa lista solo dopo censimento a zero titolari in
 * produzione (`quaeris:censimento-ruoli-generici`), mai alla cieca.
 */
final class RoleSeeder extends Seeder
{
    /** @var array<int, string> */
    private static array $OUTPUT_TABLE_HEADERS = ['#', 'Name', 'Guard'];

    public function run(): void
    {
        $roles = [
            ['name' => 'super-admin', 'guard_name' => 'web'],
            ['name' => 'admin', 'guard_name' => 'web'],
            ['name' => 'moderator', 'guard_name' => 'web'],
            ['name' => 'editor', 'guard_name' => 'web'],
            ['name' => 'user', 'guard_name' => 'web'],
            ['name' => 'guest', 'guard_name' => 'web'],
        ];

        $createdRoles = [];
        foreach ($roles as $roleData) {
            $createdRoles[] = Role::firstOrCreate($roleData);
        }

        // super-admin passa già da Gate::before, ma con i permessi espliciti anche le liste e i controlli
        // "hasPermissionTo" lo trattano come tale (PermissionSeeder gira prima).
        $superAdmin = Role::where('name', 'super-admin')->where('guard_name', 'web')->firstOrFail();
        $superAdmin->syncPermissions(Permission::query()->where('guard_name', 'web')->get());

        $command = $this->command;
        if ($command instanceof Command) {
            $command->info('Roles seeded successfully:');
            $command->table(
                self::$OUTPUT_TABLE_HEADERS,
                collect($createdRoles)
                    ->map(static fn (Role $role, int $index) => [
                        $index + 1,
                        $role->name,
                        $role->guard_name,
                    ])
                    ->toArray(),
            );
        }
    }
}
