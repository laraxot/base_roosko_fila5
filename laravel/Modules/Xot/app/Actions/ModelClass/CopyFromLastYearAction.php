<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\ModelClass;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Spatie\QueueableAction\QueueableAction;

/**
 * Copia i record dell'anno precedente nell'anno indicato, cambiando il campo anno. Non fa nulla se l'anno
 * indicato ha già record.
 */
class CopyFromLastYearAction
{
    use QueueableAction;

    public function execute(string $modelClass, string $fieldName, ?string $year): void
    {
        if (! class_exists($modelClass) || ! is_subclass_of($modelClass, Model::class)) {
            return;
        }

        $currentYear = (int) $year;
        $lastYear = $currentYear - 1;

        /** @var EloquentCollection<int, Model> $rows_year */
        $rows_year = $modelClass::where($fieldName, $currentYear)->get();

        /** @var EloquentCollection<int, Model> $rows_last_year */
        $rows_last_year = $modelClass::where($fieldName, $lastYear)->get();

        if ($rows_year->count() > 0) {
            return;
        }

        foreach ($rows_last_year as $row) {
            /** @var Model $row */
            $up = $row->replicate()->fill([
                $fieldName => $currentYear,
            ]);
            $up->save();
        }
    }
}
