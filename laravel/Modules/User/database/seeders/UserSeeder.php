<?php

declare(strict_types=1);

namespace Modules\User\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\User\Database\Factories\TeamFactory;
use Modules\User\Models\Team;

/**
 * Seeder per il modulo User.
 *
 * Popola il database con i team di default.
 *
 * Ruoli e permessi NON si creano qui: il catalogo dichiarato e' uno solo
 * (`PermissionSeeder` + `RoleSeeder`, laraxot/module_quaeris_fila5#104). Questo
 * seeder creava un secondo catalogo ('manage users', 'impersonate users', ruoli
 * system-admin/moderator/user con concessioni) fuori da ogni matrice.
 */
class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Esegue il seeding del database.
     */
    public function run(): void
    {
        if ($this->command !== null) {
            $this->command->info('👤 Inizializzazione seeding User...');
        }

        // Disabilita i controlli di foreign key (solo per MySQL)
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        }

        try {
            $this->seedSystemTeams();

            if ($this->command !== null) {
                $this->command->info('✅ Seeding User completato con successo!');
            }
        } finally {
            // Riabilita i controlli di foreign key (solo per MySQL)
            if (DB::getDriverName() !== 'sqlite') {
                DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            }
        }
    }

    /**
     * Crea team di sistema.
     */
    private function seedSystemTeams(): void
    {
        if ($this->command !== null) {
            $this->command->info('👥 Creazione team di sistema...');
        }

        $teams = array_map($this->createTeam(...), [
            'Amministratori',
            'Sviluppatori',
            'Supporto Clienti',
            'Marketing',
            'Team Generale',
        ]);

        if ($this->command !== null) {
            $this->command->info('   ✓ Creati '.count($teams).' team di sistema');
        }
    }

    private function createTeam(string $name): Team
    {
        $factory = TeamFactory::new();
        /** @var Team $team */
        $team = $factory->create([
            'name' => $name,
            'personal_team' => false,
        ]);

        return $team;
    }
}
