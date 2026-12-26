<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Lang\Models\Translation;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrazione owner del modello Translation (tabella `translations`, connessione `lang`).
 *
 * Rigira con timestamp nuovo (prima 2026_11_05_100001_create_translations_table) perche' ha assorbito, in modo
 * additivo e idempotente, le migrazioni non-owner (story Xot 0413, ADR Xot 0075):
 * - 2026_11_05_100001_update_translations_table.php
 * - 2026_11_05_100001_update_user_id_uuid_on_translations_table.php
 *
 * Entrambe convertivano `user_id` da bigint a UUID, come per `posts.user_id`.
 * `tableCreate()` non fa nulla se la tabella esiste gia'; la conversione parte solo se `user_id` e' ancora bigint e,
 * con `preserveLegacyValues`, conserva gli eventuali valori numerici come stringhe (char 36) senza cancellarli.
 *
 * Nota: esistono altre create storiche per `translations` (2026_01_21_211815, 2026_08_06_190100), lasciate intatte.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = Translation::class;

    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(static function (Blueprint $table): void {
            $table->id();
            $table->string('lang')->nullable()->index();
            $table->text('value')->nullable();
            $table->string('namespace')->nullable()->index();
            $table->string('group')->nullable()->index();
            $table->string('item')->nullable();
            $table->string('key')->nullable()->index();
            $table->string('locale')->nullable()->index();
            $table->uuid('user_id')->nullable()->index();
        });

        // -- UPDATE --
        $this->tableUpdate(function (Blueprint $table): void {
            // Guardia: nessun ALTER se `user_id` manca o non e' piu' bigint (gia' char(36)/uuid).
            if ($this->hasColumn('user_id') && $this->getColumnType('user_id') === 'bigint') {
                $this->convertUserIdToUuidIfLegacyBigint(
                    table: $table,
                    preserveLegacyValues: true,
                );
            }

            $this->updateTimestamps($table, false);
        });
    }
};
