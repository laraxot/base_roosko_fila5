<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Unica migrazione del modello RoleHasPermission (connection `user`, dal modello).
 *
 * Rinominata in avanti da `2026_07_27_161002_create_role_has_permission_table.php` per assorbire gli
 * indici di `2026_11_04_220000_add_query_supporting_indexes.php`; sostituisce anche il duplicato
 * plurale `2023_01_01_000010_create_role_has_permissions_table.php`. Il vecchio nome plurale della
 * tabella viene adottato da `adoptPluralLegacyTableNameIfNeeded()` (rename, nessun dato perso).
 *
 * Gli indici servono alla ricostruzione della cache Spatie (`role_id = ?` e `permission_id IN (...)`):
 * nei DB reali la tabella non ha alcun indice. Solo aggiunte idempotenti, niente down().
 *
 * @see Modules/User/docs/wiki/reference/raccolta-storie-e-requisiti.md#0329-user-indici-nelle-migrazioni-owner-story-1157245cbe
 */
return new class extends XotBaseMigration
{
    public function up(): void
    {
        $this->adoptPluralLegacyTableNameIfNeeded();

        $this->tableCreate(static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('permission_id');
            $table->unsignedBigInteger('role_id');
        });

        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps($table);
        });

        $this->ensureIndexes([
            $this->getTable() => [
                'role_has_permission_role_permission_index' => [
                    'role_id',
                    'permission_id',
                ],
                'role_has_permission_permission_role_index' => [
                    'permission_id',
                    'role_id',
                ],
            ],
        ]);
    }
};
