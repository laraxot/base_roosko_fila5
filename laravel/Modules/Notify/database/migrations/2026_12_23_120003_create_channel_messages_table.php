<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Notify\Models\ChannelMessage;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: WhatsApp ed Email sono
 * canali dentro Notify; soggetto di dominio via morph, nessuna FK
 * verso altri moduli (connessioni separate).
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = ChannelMessage::class;

    public function up(): void
    {
        $this->tableCreate(static function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('conversation_id')->index();
            $table->string('channel', 30)->index();
            $table->string('provider', 50)->nullable();
            $table->string('provider_message_id')->nullable()->unique();
            $table->string('direction', 20)->index();
            $table->string('message_type', 50)->default('text');
            $table->string('from_identifier')->nullable();
            $table->string('to_identifier')->nullable();
            $table->string('subject_line')->nullable();
            $table->longText('body')->nullable();
            $table->string('status', 30)->default('received')->index();
            $table->string('processing_status', 30)->default('pending')->index();
            $table->json('payload')->nullable();
            $table->json('ai_result')->nullable();
            $table->longText('error')->nullable();
            $table->string('subject_type')->nullable()->index();
            $table->string('subject_id', 64)->nullable()->index();
            $table->uuid('proposal_id')->nullable()->index();
            $table->timestamp('received_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('processed_at')->nullable();
        });

        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps($table);
        });
    }
};
