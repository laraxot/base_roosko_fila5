<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Str;
use Modules\Activity\Models\Activity;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrazione unica del modello Activity (tabella `activity_log`, connessione `activity`).
 *
 * Rigira con timestamp nuovo (prima 2026_06_10_141000_create_activity_table) per assorbire
 * `2026_02_13_171410_fix_causer_id_to_uuid` (causer/subject UUID-ready e nullable): `tableCreate()` non fa nulla
 * se la tabella c'e' gia' e ogni modifica in `tableUpdate()` ha una guardia, cosi' su un DB gia' allineato non
 * esegue ALTER (story Xot 0413, ADR Xot 0075).
 * Contratto: laravel/Modules/Activity/docs/wiki/concepts/activity-log-single-migration-contract.md
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = Activity::class;

    public function up(): void
    {
        $this->tableCreate(static function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->string('log_name')->nullable();
            $table->text('description');
            $table->nullableUuidMorphs('subject', 'subject');
            $table->nullableUuidMorphs('causer', 'causer');
            $table->json('properties')->nullable();
            $table->json('attribute_changes')->nullable();
            $table->index('log_name');
            $table->uuid('batch_uuid')->nullable();
            $table->string('event')->nullable();
        });

        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('attribute_changes')) {
                $table->json('attribute_changes')->nullable();
            }

            if (! $this->hasColumn('batch_uuid')) {
                $table->uuid('batch_uuid')->nullable();
            }

            if (! $this->hasColumn('event')) {
                $table->string('event')->nullable();
            }

            // I causer sono User con chiave UUID: un id intero legacy si allarga a stringa(36), mai il contrario.
            foreach (['subject_id', 'causer_id'] as $column) {
                if ($this->isIntegerColumn($column)) {
                    $table->string($column, 36)->nullable()->change();
                }
            }

            // Senza utente autenticato (console, job) causer/subject devono poter restare NULL.
            foreach (['subject_id', 'subject_type', 'causer_id', 'causer_type'] as $column) {
                $this->makeStringColumnNullable($table, $column);
            }

            $this->updateTimestamps(table: $table, hasSoftDeletes: true);
        });
    }

    /**
     * Rende NULLABLE una colonna char/varchar NOT NULL mantenendone tipo e lunghezza (nessun restringimento).
     */
    private function makeStringColumnNullable(Blueprint $table, string $column): void
    {
        if ($this->isIntegerColumn($column)) {
            return;
        }

        foreach ($this->getConn()->getColumns($this->getTable()) as $definition) {
            if ($definition['name'] !== $column || $definition['nullable']) {
                continue;
            }

            $typeName = strtolower($definition['type_name']);
            if (! in_array($typeName, ['char', 'varchar'], true)) {
                return;
            }

            $length = (int) Str::between($definition['type'], '(', ')');
            if ($length <= 0) {
                return;
            }

            if ($typeName === 'char') {
                $table->char($column, $length)->nullable()->change();

                return;
            }

            $table->string($column, $length)->nullable()->change();

            return;
        }
    }
};
