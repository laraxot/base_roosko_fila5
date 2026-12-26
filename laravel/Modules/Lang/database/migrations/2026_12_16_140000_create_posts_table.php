<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Lang\Models\Post;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrazione owner del modello Post (tabella `posts`, connessione `lang`).
 *
 * Rigira con timestamp nuovo (prima 2026_11_05_100000_create_posts_table) perche' ha assorbito, in modo additivo e
 * idempotente, le migrazioni non-owner (story Xot 0413, ADR Xot 0075):
 * - 2026_11_05_100000_update_posts_table.php
 * - 2026_11_05_100000_update_user_id_uuid_on_posts_table.php
 *
 * Entrambe convertivano `user_id` da bigint a UUID (gli id di Modules\User\Models\User sono UUID).
 * `tableCreate()` non fa nulla se la tabella esiste gia'; la conversione parte solo se `user_id` e' ancora bigint e,
 * con `preserveLegacyValues`, conserva gli eventuali valori numerici come stringhe (char 36) senza cancellarli.
 *
 * Nota: esistono altre create storiche per `posts` (2026_01_21_211814, 2026_08_06_190000), lasciate intatte.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = Post::class;

    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(static function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->uuid('user_id')->nullable()->index();
            $table->unsignedBigInteger('post_id')->nullable()->index();
            $table->string('lang')->nullable()->index();
            $table->string('guid')->nullable()->unique();
            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('post_type')->nullable()->index();
            $table->text('txt')->nullable();
            $table->text('content')->nullable();
            $table->text('excerpt')->nullable();
            $table->string('slug')->nullable()->index();
            $table->string('status')->nullable()->index();
            $table->dateTime('published_at')->nullable();
            $table->string('locale')->nullable()->index();
            $table->string('category')->nullable()->index();
            $table->string('image_src')->nullable();
            $table->string('image_alt')->nullable();
            $table->string('image_title')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->unsignedBigInteger('author_id')->nullable();
            $table->string('url')->nullable();
            $table->json('url_lang')->nullable();
            $table->string('image_resize_src')->nullable();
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
