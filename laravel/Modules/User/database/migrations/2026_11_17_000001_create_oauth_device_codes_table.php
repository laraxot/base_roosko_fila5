<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Codici dispositivo OAuth (Passport 13, "device authorization grant").
 * Stesse colonne della migrazione di Passport; `client_id` e `user_id` come stringhe da 36
 * perché qui gli id di client e utenti sono UUID.
 */
return new class extends XotBaseMigration
{
    public function up(): void
    {
        $this->tableCreate(static function (Blueprint $table): void {
            $table->char('id', 80)->primary();
            $table->string('user_id', 36)->nullable()->index();
            $table->string('client_id', 36)->index();
            $table->char('user_code', 8)->unique();
            $table->text('scopes');
            $table->boolean('revoked');
            $table->dateTime('user_approved_at')->nullable();
            $table->dateTime('last_polled_at')->nullable();
            $table->dateTime('expires_at')->nullable();
        });
    }
};
