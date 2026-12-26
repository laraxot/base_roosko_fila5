<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\User\Models\PersonalAccessToken;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Allinea `personal_access_tokens` al modello: mancavano `created_at`/`updated_at` (ogni insert falliva) e
 * `tokenable_id` era un intero, mentre gli utenti hanno id UUID. Forward-only: la creazione resta
 * nella migrazione del 2019, già registrata nei database esistenti.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = PersonalAccessToken::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if ($this->hasColumn('tokenable_id') && in_array($this->getColumnType('tokenable_id'), ['bigint', 'integer', 'int'], true)) {
                $table->string('tokenable_id', 36)->change();
            }

            $this->updateTimestamps($table);
        });
    }
};
