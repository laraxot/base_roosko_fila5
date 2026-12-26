<?php

declare(strict_types=1);

namespace Modules\User\Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Alias storico di {@see RoleSeeder} (laraxot/module_quaeris_fila5#120).
 *
 * Prima i due seeder creavano la stessa lista di ruoli in due copie: cambiarne una lasciava l'altra
 * indietro in silenzio. Ora la lista vive solo in `RoleSeeder` (il seeder chiamato da
 * `UserDatabaseSeeder`) e questa classe resta per i chiamanti che la invocano per nome, delegando.
 * I ruoli generici (`moderator`, `editor`, `guest`) non si rimuovono qui: il modulo User e condiviso
 * fra domini e possono essere assegnati in qualche ambiente; toglierli e un'operazione sui dati.
 */
final class RolesSeeder extends Seeder
{
    public function run(): void
    {
        $this->callSilent(RoleSeeder::class);
    }
}
