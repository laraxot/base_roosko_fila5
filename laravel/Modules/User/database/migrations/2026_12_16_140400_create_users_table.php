<?php

declare(strict_types=1);
use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Canonical owner migration for `User::users` (consolidated 2026-11-12).
 * The tableUpdate block is also the forward-only repair path for legacy schemas.
 * 2026-11-17: absorbed add_lang_column, repair_users_type_state_columns and
 * add_digital_identity_columns_to_users_table (removed: one model = one migration).
 * 2026-12-16 (story Xot 0413, ADR Xot 0075): rinominata da 2026_11_17_114812 perche' Laravel la riesegua una volta
 * (tableCreate no-op, tableUpdate idempotente). Ha assorbito 2026_12_01_000001_add_filament_app_authentication_to_users_table,
 * 2026_12_02_000001_add_otp_expires_at_to_users_table e 2026_12_03_200000_add_app_authentication_columns_to_users_table
 * (le colonne app_authentication_* c'erano gia'; nuova qui solo otp_expires_at).
 */
return new class extends XotBaseMigration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(static function (Blueprint $table): void {
            // $table->uuid('id')->primary();
            $table->string('id', 36)->primary();
            $table->string('name')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable(); // se entra con sso
            $table->text('two_factor_secret')->nullable();
            $table->text('two_factor_recovery_codes')->nullable();
            $table->timestamp('two_factor_confirmed_at')->nullable();
            $table->text('app_authentication_secret')->nullable();
            $table->text('app_authentication_recovery_codes')->nullable();
            $table->rememberToken();
            $table->foreignId('current_team_id')->nullable();
            $table->string('profile_photo_path', 2048)->nullable();
            $table->string('lang', 3)->nullable();
            $table->string('type')->index()->nullable();
            $table->string('state')->index()->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_otp')->default(false);
            $table->timestamp('password_expires_at')->nullable();
            $table->timestamp('otp_expires_at')->nullable();
        });
        // -- UPDATE --
        $this->tableUpdate(function (Blueprint $table): void {
            // Schema parziale: una vecchia migrazione add_*/repair_* eseguita prima di questa
            // ha creato `users` senza le colonne base. Solo aggiunte idempotenti, nessun drop.
            if (! $this->hasColumn('id')) {
                $table->string('id', 36)->primary()->first();
            }

            if (! $this->hasColumn('name')) {
                $table->string('name')->nullable();
            }

            if (! $this->hasColumn('email')) {
                $table->string('email')->unique();
            }

            if (! $this->hasColumn('email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable();
            }

            if (! $this->hasColumn('password')) {
                $table->string('password')->nullable();
            }

            if (! $this->hasColumn('remember_token')) {
                $table->rememberToken();
            }

            // after('name') solo se la colonna name esiste: schemi parziali (migrazioni
            // precedenti alla create canonica) non devono far fallire l'alter.
            if (! $this->hasColumn('first_name')) {
                $col = $table->string('first_name')->nullable();
                if ($this->hasColumn('name')) {
                    $col->after('name');
                }
            } else {
                $table->string('first_name')->nullable()->change();
            }

            if (! $this->hasColumn('last_name')) {
                $col = $table->string('last_name')->nullable();
                if ($this->hasColumn('name')) {
                    $col->after('name');
                }
            } else {
                $table->string('last_name')->nullable()->change();
            }

            if (! $this->hasColumn('current_team_id')) {
                $table->foreignId('current_team_id')->nullable();
            }

            if (! $this->hasColumn('profile_photo_path')) {
                $table->string('profile_photo_path', 2048)->nullable();
            }

            if (! $this->hasColumn('lang')) {
                $table->string('lang', 3)->nullable();
            }

            if (! $this->hasColumn('type')) {
                $table->string('type')->index()->nullable();
            }

            if (! $this->hasColumn('state')) {
                $table->string('state')->index()->nullable();
            }

            if (! $this->hasColumn('is_active')) {
                $table->boolean('is_active')->default(true);
            }

            if (! $this->hasColumn('is_otp')) {
                $table->boolean('is_otp')->default(false);
            }

            if (! $this->hasColumn('password_expires_at')) {
                $table->timestamp('password_expires_at')->nullable();
            }

            if (! $this->hasColumn('two_factor_secret')) {
                $col = $table->text('two_factor_secret')->nullable();
                if ($this->hasColumn('password')) {
                    $col->after('password');
                }
            }
            if (! $this->hasColumn('two_factor_recovery_codes')) {
                $table->text('two_factor_recovery_codes')->nullable()->after('two_factor_secret');
            }
            if (! $this->hasColumn('two_factor_confirmed_at')) {
                $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_recovery_codes');
            }

            // MFA nativa di Filament 5 (REQ-02): le leggono i trait `InteractsWithAppAuthentication` e
            // `InteractsWithAppAuthenticationRecovery` su `BaseUser` (le `two_factor_*` sopra sono di Fortify).
            // Niente migrazioni `add_*` separate (ADR Xot 0075): le colonne stanno solo qui.
            if (! $this->hasColumn('app_authentication_secret')) {
                $table->text('app_authentication_secret')->nullable();
            }
            if (! $this->hasColumn('app_authentication_recovery_codes')) {
                $table->text('app_authentication_recovery_codes')->nullable()->after('app_authentication_secret');
            }

            if (! $this->hasColumn('fiscal_code')) {
                $table->string('fiscal_code', 16)->nullable()->unique();
            }

            if (! $this->hasColumn('auth_method')) {
                $table->string('auth_method', 20)->nullable()->index();
            }

            if (! $this->hasColumn('identity_provider')) {
                $table->string('identity_provider', 50)->nullable();
            }

            if (! $this->hasColumn('last_login_at')) {
                $table->timestamp('last_login_at')->nullable();
            }

            // Scadenza dell'OTP separata da password_expires_at (module_quaeris_fila5#119): canAccessPanel()
            // rifiuta l'accesso quando password_expires_at e' passata.
            if (! $this->hasColumn('otp_expires_at')) {
                $table->timestamp('otp_expires_at')->nullable();
            }

            if ($this->hasColumn('password')) {
                $table->string('password')->nullable()->change();
            }

            // Tipo `uuid` nativo (PostgreSQL) -> string(36): si allarga il tipo e basta. Niente dropPrimary, niente
            // nullable, FK attive: la PK resta e i 65 utenti reali non si toccano (story User 0313, Xot 0413).
            if ($this->getColumnType('id') === 'uuid') {
                $table->string('id', 36)->change();
            }
            // $this->updateUser($table);
            $this->updateTimestamps(table: $table, hasSoftDeletes: true);
        });
    }
};
