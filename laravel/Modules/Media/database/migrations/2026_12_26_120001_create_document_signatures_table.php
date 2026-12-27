<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Media\Models\DocumentSignature;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Tabella firme leggere documento (AF-8.10) in Media: mai modulo
 * Document separato. Additiva: crea solo document_signatures, non
 * tocca tabelle esistenti.
 *
 * Prototipo seguito (staging locale migration-iter7/notify-media,
 * create_signatures_table): XotBaseMigration con $model_class,
 * tableCreate() + tableUpdate(updateTimestamps). Da riverificare
 * contro Xot montato al boot: se la firma dei metodi differisce,
 * si adatta qui, non nel modello.
 *
 * Scelte dichiarate:
 * - team_id e document_id senza FK: tenant e documento vivono in
 *   altri moduli/connessioni (prototipo: nessuna FK cross-modulo);
 *   document_id stringa perche il gateway lo tratta opaco.
 * - gateway_idempotency_key unica ma nullable: il gateway la
 *   scrive sempre; una firma "pending" creata dal back office puo
 *   non averla ancora (null multipli ammessi da MySQL/Postgres).
 * - document_hash char(64): SHA-256 hex, validato dal gateway.
 * - status stringa con default 'pending', cast enum nel modello
 *   (SignatureStatusEnum top5).
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = DocumentSignature::class;

    public function up(): void
    {
        $this->tableCreate(static function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->unsignedBigInteger('team_id')->index();
            $table->string('document_id', 128);
            $table->string('signer_name');
            $table->char('document_hash', 64);
            $table->string('status', 30)->default('pending')->index();
            $table->string('gateway_idempotency_key', 191)->nullable()->unique();
            $table->timestamp('signed_at')->nullable();

            // Lettura gateway: stato firma di un documento per ditta.
            $table->index(['team_id', 'document_id']);
            // Elenchi back office per ditta e stato.
            $table->index(['team_id', 'status']);
        });

        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps($table);
        });
    }
};
