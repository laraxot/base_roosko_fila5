<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\User\Models\User;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Colonne dell'MFA di Filament (app di autenticazione e codici di recupero) per i database la cui tabella `users` e'
 * nata prima che `create_users_table` le prevedesse (module_user_fila5#125).
 *
 * L'MFA e' obbligatoria di default (`XotData::$multi_factor_authentication`): senza queste colonne configurare l'app
 * fallisce con "no such column: app_authentication_secret" e l'utente resta fuori da tutti i pannelli.
 *
 * Additiva e idempotente: `hasColumn` prima di aggiungere, nessuna colonna toccata. Stessi tipi del create.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = User::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('app_authentication_secret')) {
                $table->text('app_authentication_secret')->nullable();
            }
            if (! $this->hasColumn('app_authentication_recovery_codes')) {
                $table->text('app_authentication_recovery_codes')->nullable();
            }
        });
    }
};
