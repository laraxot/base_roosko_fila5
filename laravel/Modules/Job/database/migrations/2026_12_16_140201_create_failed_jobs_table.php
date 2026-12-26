<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Job\Models\FailedJob;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrazione unica del modello FailedJob (tabella `failed_jobs`, connessione `job`).
 *
 * Rigira con timestamp nuovo (prima 2024_01_01_000001) per assorbire `2026_12_14_000001_fix_failed_jobs_uuid_column`:
 * in alcune installazioni una vecchia versione della create ha prodotto una colonna chiamata letteralmente
 * «char(36)» al posto di «uuid». Laravel scrive i job falliti in `uuid`: senza quella colonna l'insert fallisce e
 * il job fallito si perde (niente queue:retry). La rinomina scatta solo se «char(36)» esiste e `uuid` no; su un DB
 * gia' corretto `tableCreate()` e `tableUpdate()` non fanno nulla (story Xot 0413, ADR Xot 0075).
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = FailedJob::class;

    public function up(): void
    {
        $this->tableCreate(static function (Blueprint $table): void {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });

        if ($this->hasColumn('char(36)') && ! $this->hasColumn('uuid')) {
            $this->renameColumn('char(36)', 'uuid');
        }

        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('uuid')) {
                $table->string('uuid')->nullable();
            }
        });
    }
};
