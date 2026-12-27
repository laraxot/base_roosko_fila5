<?php

declare(strict_types=1);

namespace Modules\Xot\Models\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Modules\Xot\Models\InformationSchemaTable;

/**
 * Contatori persistiti di {@see InformationSchemaTable} (uso da Action).
 *
 * @phpstan-require-extends InformationSchemaTable
 */
trait InformationSchemaTableCounters
{
    /**
     * Aggiorna il numero di record memorizzato per un modello.
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function updateModelCount(string $modelClass, int $total): void
    {
        $model = self::resolveModelInstance($modelClass);

        static::updateOrCreate(self::modelLookupAttributes($model, $modelClass), [
            'table_rows' => $total,
        ]);
    }

    /**
     * Restituisce il numero di record per un modello, ricontato quando la copia memorizzata e' scaduta.
     *
     * Il conteggio memorizzato evita un COUNT(*) a ogni pagina sulle tabelle grandi (badge di
     * navigazione). Prima non scadeva mai: il primo valore letto (spesso 0, a tabella vuota) restava
     * per sempre e i badge mostravano «Conferimenti 0» con sei conferimenti in archivio. Ora vale
     * `xra.navigation_count_ttl` secondi (300 per difetto); 0 ricalcola sempre.
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function getModelCount(string $modelClass): int
    {
        $model = self::resolveModelInstance($modelClass);

        $record = static::firstOrCreate(self::modelLookupAttributes($model, $modelClass));

        if ($record->table_rows === null || self::countIsStale($record->updated_at)) {
            $record->update(['table_rows' => $model->count(), 'updated_at' => now()]);
        }

        return (int) $record->table_rows;
    }

    private static function countIsStale(?\DateTimeInterface $updatedAt): bool
    {
        $ttl = config('xra.navigation_count_ttl', 300);
        $seconds = is_numeric($ttl) ? (int) $ttl : 300;

        return $seconds <= 0
            || $updatedAt === null
            || Carbon::instance($updatedAt)->addSeconds($seconds)->isPast();
    }

    /**
     * @param  class-string<Model>  $modelClass
     * @return array{table_schema: string, model_class: string, table_name: string}
     */
    private static function modelLookupAttributes(Model $model, string $modelClass): array
    {
        return [
            'table_schema' => $model->getConnection()->getDatabaseName(),
            'model_class' => $modelClass,
            'table_name' => $model->getTable(),
        ];
    }

    /**
     * @param  class-string<Model>  $modelClass
     */
    private static function resolveModelInstance(string $modelClass): Model
    {
        if (! class_exists($modelClass)) {
            throw new \InvalidArgumentException("Model class [{$modelClass}] does not exist");
        }

        $model = app($modelClass);
        if (! $model instanceof Model) {
            throw new \InvalidArgumentException("Class [{$modelClass}] must be an instance of ".Model::class);
        }

        return $model;
    }
}
