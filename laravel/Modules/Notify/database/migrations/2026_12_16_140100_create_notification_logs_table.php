<?php

declare(strict_types=1);
use Illuminate\Database\Schema\Blueprint;
use Modules\Notify\Models\NotificationLog;
use Modules\Xot\Database\Migrations\XotBaseMigration;

use function Safe\preg_match;

/**
 * Migrazione unica del modello NotificationLog (tabella `notification_logs`, connessione del modello).
 *
 * Rigira con timestamp nuovo (prima 2026_09_01_150103) perche' ha assorbito
 * `2026_11_05_144500_update_notification_logs_table.php` (story Xot 0413, ADR Xot 0075):
 * colonne canoniche mancanti nei DB nati dalla variante legacy `title/content/channels`
 * e colonne legacy rese nullable. `tableCreate()` non fa nulla se la tabella c'e' gia'.
 *
 * Data-sacred: ogni `->change()` gira solo se lo stato reale lo richiede (tipo/nullable/default
 * letti dal DB) e conserva tipo e lunghezza attuali, cosi' non restringe mai una colonna e non
 * riesegue ALTER inutili. Le colonne legacy restano, niente drop.
 *
 * @see Modules/Notify/docs/wiki/reference/raccolta-architettura.md#notification-logs-migration-consolidation-ce2139ecd5
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = NotificationLog::class;

    public function up(): void
    {
        $this->tableCreate(static function (Blueprint $table): void {
            $table->id();
            $table->string('template_id')->nullable()->index();
            $table->string('notifiable_type');
            $table->string('notifiable_id');
            $table->string('channel');
            $table->string('status')->default('pending');
            $table->string('status_message')->nullable();
            $table->json('data')->nullable();
            $table->json('metadata')->nullable();
            $table->string('tenant_id')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('clicked_at')->nullable();

            $table->index(['notifiable_type', 'notifiable_id']);
            $table->index('channel');
            $table->index('status');
            $table->index('sent_at');
        });

        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('template_id')) {
                $table->string('template_id')->nullable()->index();
            }

            if (! $this->hasColumn('channel')) {
                $table->string('channel')->nullable();
            }

            if (! $this->hasColumn('status_message')) {
                $table->string('status_message')->nullable();
            }

            if (! $this->hasColumn('metadata')) {
                $table->json('metadata')->nullable();
            }

            if (! $this->hasColumn('tenant_id')) {
                $table->string('tenant_id')->nullable();
            }

            foreach (['delivered_at', 'failed_at', 'opened_at', 'clicked_at'] as $timestamp) {
                if (! $this->hasColumn($timestamp)) {
                    $table->timestamp($timestamp)->nullable();
                }
            }

            $this->makeLegacyColumnsNullable($table);

            // Morph canonico: bigint -> varchar(36) allarga, i valori interi restano leggibili.
            if ($this->isColumnType('notifiable_id', 'bigint')) {
                $table->string('notifiable_id', 36)->change();
            }

            $status = $this->columnInfo('status');
            if ($status !== null && $status['type_name'] === 'varchar' && ! $this->defaultIs($status, 'pending')) {
                $table->string('status', $this->varcharLength($status))
                    ->nullable($status['nullable'])
                    ->default('pending')
                    ->change();
            }

            $this->updateTimestamps($table, false);
        });

        $this->ensureIndexes([
            $this->getTable() => [
                'notification_logs_channel_index' => [
                    'channel',
                ],
                'notification_logs_status_index' => [
                    'status',
                ],
                'notification_logs_sent_at_index' => [
                    'sent_at',
                ],
                'notification_logs_notifiable_index' => [
                    'notifiable_type',
                    'notifiable_id',
                ],
            ],
        ]);
    }

    /**
     * Colonne legacy NOT NULL rese nullable (gli insert canonici non le valorizzano).
     * Solo se oggi sono NOT NULL e del tipo atteso: tipo e lunghezza restano quelli reali.
     */
    private function makeLegacyColumnsNullable(Blueprint $table): void
    {
        $title = $this->columnInfo('title');
        if ($title !== null && ! $title['nullable'] && $title['type_name'] === 'varchar') {
            $table->string('title', $this->varcharLength($title))->nullable()->change();
        }

        $content = $this->columnInfo('content');
        if ($content !== null && ! $content['nullable'] && $content['type_name'] === 'text') {
            $table->text('content')->nullable()->change();
        }

        $channels = $this->columnInfo('channels');
        if ($channels !== null && ! $channels['nullable'] && $channels['type_name'] === 'longtext') {
            $table->longText('channels')->nullable()->change();
        }

        $sentAt = $this->columnInfo('sent_at');
        if ($sentAt !== null && ! $sentAt['nullable'] && $sentAt['type_name'] === 'timestamp') {
            $table->timestamp('sent_at')->nullable()->change();
        }
    }

    /**
     * @return array{type_name: string, type: string, nullable: bool, default: mixed}|null
     */
    private function columnInfo(string $column): ?array
    {
        foreach ($this->getConn()->getColumns($this->getTable()) as $info) {
            if (strtolower($info['name']) === $column) {
                return [
                    'type_name' => strtolower($info['type_name']),
                    'type' => strtolower($info['type']),
                    'nullable' => $info['nullable'],
                    'default' => $info['default'],
                ];
            }
        }

        return null;
    }

    /**
     * @param  array{type_name: string, type: string, nullable: bool, default: mixed}  $info
     */
    private function varcharLength(array $info): int
    {
        if (preg_match('/\((\d+)\)/', $info['type'], $matches) === 1 && isset($matches[1])) {
            return (int) $matches[1];
        }

        return 191;
    }

    /**
     * MariaDB riporta il default quotato (`'pending'`), MySQL/SQLite no.
     *
     * @param  array{type_name: string, type: string, nullable: bool, default: mixed}  $info
     */
    private function defaultIs(array $info, string $expected): bool
    {
        return is_string($info['default']) && trim($info['default'], "'\"") === $expected;
    }
};
