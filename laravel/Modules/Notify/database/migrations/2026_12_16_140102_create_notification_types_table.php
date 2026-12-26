<?php

declare(strict_types=1);
use Illuminate\Database\Schema\Blueprint;
use Modules\Notify\Models\NotificationType;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrazione unica del modello NotificationType (tabella `notification_types`).
 *
 * Rigira con timestamp nuovo (prima 2026_03_03_000001) perche' ha assorbito
 * `2026_11_05_150004_update_notification_types_table.php` (story Xot 0413, ADR Xot 0075):
 * colonne `slug`, `category`, `is_active`, `channels`, `settings` richieste da `$fillable`.
 * `tableCreate()` non fa nulla se la tabella c'e' gia', ogni aggiunta e' guardata da `hasColumn()`.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = NotificationType::class;

    public function up(): void
    {
        $this->tableCreate(static function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('template')->nullable();
            $table->timestamps();
            $table->string('updated_by')->nullable();
            $table->string('created_by')->nullable();
        });

        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('slug')) {
                $table->string('slug')->nullable()->index();
            }

            if (! $this->hasColumn('category')) {
                $table->string('category')->nullable();
            }

            if (! $this->hasColumn('is_active')) {
                $table->boolean('is_active')->default(true);
            }

            if (! $this->hasColumn('channels')) {
                $table->json('channels')->nullable();
            }

            if (! $this->hasColumn('settings')) {
                $table->json('settings')->nullable();
            }

            $this->updateTimestamps($table, false);
        });
    }
};
