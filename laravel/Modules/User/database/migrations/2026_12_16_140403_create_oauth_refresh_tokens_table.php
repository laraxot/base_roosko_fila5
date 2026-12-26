<?php

declare(strict_types=1);
use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Owner migration di OauthRefreshToken (`oauth_refresh_tokens`).
 * 2026-12-16 (story Xot 0413, ADR Xot 0075): rinominata da 2020_01_01_000003 perche' Laravel la riesegua una volta
 * (tableCreate no-op, tableUpdate idempotente). Ha assorbito 2026_11_10_000001_fix_access_token_id_on_oauth_refresh_tokens_table:
 * `access_token_id` nata uuid/char(36) da foreignIdFor() troncava l'id Passport (80 caratteri) e revoca/rotazione non
 * ritrovavano il refresh token. Si allarga a varchar(100) solo se non e' gia' di tipo stringa variabile.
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
            $table->string('id', 100)->primary();
            // Stringa come `oauth_access_tokens.id` (id Passport di 80 caratteri). foreignIdFor() su un
            // model con chiave stringa crea una colonna uuid (36) e tronca l'id del token.
            $table->string('access_token_id', 100)->index();
            $table->boolean('revoked');
            $table->dateTime('expires_at')->nullable();
        });

        // -- UPDATE --
        $this->tableUpdate(function (Blueprint $table): void {
            // Solo allargamento (char/uuid 36 -> varchar 100): mai restringere, mai toccare un varchar/text.
            if ($this->hasColumn('access_token_id')
                && ! in_array($this->getColumnType('access_token_id'), ['varchar', 'string', 'text'], true)) {
                $table->string('access_token_id', 100)->change();
            }

            // if (! $this->hasColumn('email'))
            //    $table->string('email')->nullable();
            // }
            $this->updateUser($table);
        });
    }
};
