<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Media\Models\Sketch;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: Documents e
 * Signatures dentro Media; soggetto via morph, nessuna FK verso
 * altri moduli (connessioni separate).
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = Sketch::class;

    public function up(): void
    {
        $this->tableCreate(static function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('subject_type')->index();
            $table->string('subject_id', 64)->index();
            $table->uuid('document_id')->nullable()->index();
            $table->string('media_id', 64)->nullable()->index();
            $table->string('title')->nullable();
            $table->string('captured_by', 64)->nullable();
            $table->json('payload')->nullable();
            $table->json('measurements')->nullable();
        });

        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps($table);
        });
    }
};
