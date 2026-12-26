<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Notify\Models\ChannelActionProposal;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: WhatsApp ed Email sono
 * canali dentro Notify; soggetto di dominio via morph, nessuna FK
 * verso altri moduli (connessioni separate).
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = ChannelActionProposal::class;

    public function up(): void
    {
        $this->tableCreate(static function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('conversation_id')->index();
            $table->uuid('message_id')->nullable()->index();
            $table->string('channel', 30)->index();
            $table->string('type', 100)->index();
            $table->string('status', 30)->default('pending')->index();
            $table->text('summary')->nullable();
            $table->json('payload')->nullable();
            $table->unsignedTinyInteger('confidence')->nullable();
            $table->string('approver_id', 64)->nullable()->index();
            $table->string('approved_by', 64)->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamp('executed_at')->nullable();
            $table->longText('error')->nullable();
            $table->string('subject_type')->nullable()->index();
            $table->string('subject_id', 64)->nullable()->index();
        });

        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps($table);
        });
    }
};
