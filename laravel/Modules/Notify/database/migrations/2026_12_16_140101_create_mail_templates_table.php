<?php

declare(strict_types=1);
use Illuminate\Database\Schema\Blueprint;
use Modules\Notify\Models\MailTemplate;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Owner migration `Notify::mail_templates` (consolidamento 2026-09-01).
 * Colonne unione viste nei duplicati non presenti qui: nessuna.
 *
 * Evoluzione 2026-09-10 (story <nome progetto>-send-invite-migrate-to-record-notification.md,
 * Difetto 9): aggiunta `sms_from` — mittente SMS per template, prima fisso a "Xot"
 * in `RecordNotification::toSms()`. Timestamp del filename bumpato come da
 * bashscripts/ai/wiki/memories/one-migration-per-model-bump-timestamp.md.
 *
 * Rigira con timestamp nuovo (prima 2026_09_10_150101) perche' ha assorbito
 * `2026_11_05_150003_update_mail_templates_table.php` (story Xot 0413, ADR Xot 0075):
 * colonna `whatsapp_template` (JSON nullable). Create no-op se la tabella esiste,
 * ogni aggiunta e' guardata da `hasColumn()`.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = MailTemplate::class;

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // -- CREATE --
        if (! $this->tableExists()) {
            $this->getConn()->create($this->getTable(), function (Blueprint $table): void {
                $table->increments('id');
                $table->string('name')->nullable();
                $table->string('mailable')->nullable();
                $table->string('slug')->unique()->nullable();
                $table->json('subject')->nullable();
                $table->json('html_template')->nullable();
                $table->json('text_template')->nullable();
                $table->string('version')->default('1.0.0');
            });
        }

        // -- UPDATE --
        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('name')) {
                $table->string('name')->nullable();
            }
            if (! $this->hasColumn('slug')) {
                $table->string('slug')->unique()->nullable();
            }
            if (! $this->hasColumn('params')) {
                $table->text('params')->nullable();
            }
            if (! $this->hasColumn('sms_template')) {
                $table->json('sms_template')->nullable();
            }
            if (! $this->hasColumn('sms_from')) {
                $table->string('sms_from')->nullable();
            }
            if (! $this->hasColumn('whatsapp_template')) {
                $table->json('whatsapp_template')->nullable();
            }
            if (! $this->hasColumn('counter')) {
                $table->integer('counter')->default(0);
            }
            if (! $this->hasColumn('html_layout_path')) {
                $table->string('html_layout_path')->nullable();
            }
            if (! $this->hasColumn('version')) {
                $table->string('version')->default('1.0.0');
            }

            $this->updateTimestamps(
                table: $table,
                hasSoftDeletes: true,
            );
        });
    }
};
