<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Modules\Media\Models\Signature;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: Documents e
 * Signatures dentro Media; soggetto via morph, nessuna FK verso
 * altri moduli (connessioni separate).
 *
 * 2026-12-26 (rigirata da 2026_12_23_120002, ADR Xot 0075): SignatureStatusEnum non ha piu' `captured`
 * (ora pending/signed/declined/expired/revoked). Una firma raccolta e' `signed`: default aggiornato e
 * righe `captured` gia' salvate convertite, altrimenti il cast dell'enum fallisce in lettura.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = Signature::class;

    public function up(): void
    {
        $this->tableCreate(static function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('subject_type')->index();
            $table->string('subject_id', 64)->index();
            $table->uuid('document_id')->nullable()->index();
            $table->string('media_id', 64)->nullable()->index();
            $table->string('signer_name')->nullable();
            $table->string('signer_email')->nullable();
            $table->string('signer_phone')->nullable();
            $table->string('signer_role')->nullable();
            $table->text('notes')->nullable();
            $table->string('captured_by', 64)->nullable();
            $table->timestamp('signed_at')->nullable();
            $table->string('signature_hash', 64)->nullable();
            $table->string('document_hash', 64)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('status', 30)->default('signed')->index();
            $table->json('payload')->nullable();
        });

        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps($table);
        });

        // idempotente: dopo la prima esecuzione non trova piu' righe `captured`
        DB::connection($this->getConnection())->table($this->getTable())->where('status', 'captured')->update(['status' => 'signed']);
    }
};
