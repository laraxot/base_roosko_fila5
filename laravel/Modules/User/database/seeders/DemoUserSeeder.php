<?php

declare(strict_types=1);

namespace Modules\User\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Modules\User\Models\BaseUser;
use Modules\User\Models\Role;
use Modules\Xot\Datas\XotData;

/**
 * Utenti demo deterministici per il front-office del progetto ospite (login + owner).
 *
 * Idempotente: updateOrCreate su email.
 */
class DemoUserSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Utenti demo con password note (tra cui un super-admin): mai fuori da sviluppo e test.
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('DemoUserSeeder: saltato fuori da local/testing.');

            return;
        }

        $userClass = XotData::make()->getUserClass();
        // Il contratto che serve qui (childTypes di parental, ruoli Spatie) sta in BaseUser:
        // il modello del progetto ospite la estende (Quaeris\Models\User), non estende User.
        \assert(is_a($userClass, BaseUser::class, true));

        $userTable = (new $userClass)->getTable();
        $userConnection = (new $userClass)->getConnectionName() ?? 'user';

        DB::connection($userConnection)
            ->table($userTable)
            ->where('type', 'admin_user')
            ->update(['type' => 'master_admin']);

        $demoUsers = [
            [
                // Un indirizzo di esempio, non quello di una persona vera: i dati di test non
                // contengono dati personali reali (REQ-38, module_quaeris_fila5#172).
                'email' => 'admin@example.test',
                'name' => 'Demo Admin',
                'password' => 'password123',
                'type' => 'master_admin',
                'role' => 'super-admin',
            ],
            [
                'email' => 'cittadino@example.test',
                'name' => 'Cittadino Demo',
                'password' => 'password123',
                'type' => 'customer_user',
                'role' => 'user',
            ],
            [
                'email' => 'waiter1@example.test',
                'name' => 'Mario Cameriere',
                'password' => 'waiter123',
                'type' => 'waiter_user',
                'role' => 'waiter',
            ],
            [
                'email' => 'waiter2@example.test',
                'name' => 'Luisa Cameriera',
                'password' => 'waiter123',
                'type' => 'waiter_user',
                'role' => 'waiter',
            ],
        ];

        // Il modulo User e' condiviso tra progetti: semina solo i tipi che il
        // modello utente del progetto ospite dichiara in childTypes. Un tipo
        // non mappato (es. waiter_user su Quaeris) farebbe esplodere parental
        // con "Class ... not found" a meta' seed, lasciando gli utenti
        // precedenti creati e gli altri no.
        $supportedTypes = array_keys((new $userClass)->getChildTypes());
        $skipped = array_values(array_filter(
            $demoUsers,
            static fn (array $demo): bool => ! in_array($demo['type'], $supportedTypes, true),
        ));
        $demoUsers = array_values(array_filter(
            $demoUsers,
            static fn (array $demo): bool => in_array($demo['type'], $supportedTypes, true),
        ));
        foreach ($skipped as $demo) {
            $this->command?->warn('DemoUserSeeder: saltato '.$demo['email'].' (tipo '.$demo['type'].' non supportato dal progetto ospite).');
        }

        foreach ($demoUsers as $demo) {
            $roleName = $demo['role'];
            unset($demo['role']);

            /** @var BaseUser $user */
            $user = $userClass::query()->updateOrCreate(
                ['email' => $demo['email']],
                [
                    'name' => $demo['name'],
                    'password' => Hash::make($demo['password']),
                    'email_verified_at' => now(),
                    'is_active' => true,
                    'lang' => 'it',
                    'type' => $demo['type'],
                    'state' => 'active',
                ],
            );

            $role = Role::query()->where('name', $roleName)->where('guard_name', 'web')->first();
            if ($role !== null && ! $user->hasRole($roleName)) {
                $user->assignRole($role);
            }
        }

        if ($this->command !== null) {
            $this->command->info('DemoUserSeeder: '.count($demoUsers).' utenti demo pronti.');
        }
    }
}
