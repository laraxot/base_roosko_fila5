<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Job\Models\FailedJob;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Riparazione: in alcune installazioni failed_jobs è stata creata da una vecchia versione della migrazione con una colonna
 * chiamata letteralmente «char(36)» al posto di «uuid». Laravel scrive i job falliti in `uuid`: l'insert fallisce e il job
 * fallito si PERDE (niente queue:retry). Rinomina la colonna se serve; non tocca le installazioni già corrette.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = FailedJob::class;

    public function up(): void
    {
        if (! $this->tableExists() || $this->hasColumn('uuid') || ! $this->hasColumn('char(36)')) {
            return;
        }
        $this->tableUpdate(static function (Blueprint $table): void {
            $table->renameColumn('char(36)', 'uuid');
        });
    }
};
