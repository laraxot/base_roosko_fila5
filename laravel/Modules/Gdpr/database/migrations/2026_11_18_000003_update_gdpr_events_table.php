<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Gdpr\Models\Event;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * `Event::setIpAttribute()` salva l'IP cifrato (Crypt::encrypt): il testo cifrato supera i 191 caratteri di
 * `string('ip')`, MySQL lo troncava e il valore non era piu' decifrabile. Forward-only: la colonna diventa `text`.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = Event::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if ($this->hasColumn('ip') && $this->getColumnType('ip') !== 'text') {
                $table->text('ip')->nullable()->change();
            }
            $this->updateTimestamps(table: $table, hasSoftDeletes: true);
        });
    }
};
