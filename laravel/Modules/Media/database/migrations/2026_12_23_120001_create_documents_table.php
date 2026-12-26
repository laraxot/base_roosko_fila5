<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Media\Models\Document;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: Documents e
 * Signatures dentro Media; soggetto via morph, nessuna FK verso
 * altri moduli (connessioni separate).
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = Document::class;

    public function up(): void
    {
        $this->tableCreate(static function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('subject_type')->index();
            $table->string('subject_id', 64)->index();
            $table->string('media_id', 64)->nullable()->index();
            $table->string('kind', 30)->default('document')->index();
            $table->string('title')->nullable();
            $table->string('disk')->nullable();
            $table->string('path')->nullable();
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('size_bytes')->nullable();
            $table->string('uploaded_by', 64)->nullable();
            $table->timestamp('captured_at')->nullable();
            $table->string('sync_status', 30)->default('synced')->index();
            $table->json('meta')->nullable();
        });

        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps($table, true);
        });
    }
};
