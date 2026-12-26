<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Notify\Models\ChannelConversation;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: WhatsApp ed Email sono
 * canali dentro Notify; soggetto di dominio via morph, nessuna FK
 * verso altri moduli (connessioni separate).
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = ChannelConversation::class;

    public function up(): void
    {
        $this->tableCreate(static function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('channel', 30)->index();
            $table->string('identifier')->index();
            $table->string('display_name')->nullable();
            $table->uuid('identity_id')->nullable()->index();
            $table->string('subject_type')->nullable()->index();
            $table->string('subject_id', 64)->nullable()->index();
            $table->uuid('contact_id')->nullable()->index();
            $table->string('status', 30)->default('open')->index();
            $table->timestamp('last_message_at')->nullable()->index();
            $table->uuid('active_proposal_id')->nullable()->index();
            $table->uuid('approved_up_to_message_id')->nullable();
            $table->json('meta')->nullable();
            $table->unique(['channel', 'identifier']);
        });

        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps($table);
        });
    }
};
