<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Export;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Xot\Exports\SheetsExport;
use Modules\Xot\Exports\TitledCollectionExport;
use Spatie\QueueableAction\QueueableAction;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Export XLSX con un foglio per gruppo di righe.
 *
 * Serve quando le colonne dipendono da un attributo della riga: nelle liste STI di schede
 * i criteri di valutazione dipendono da anno e type, quindi ogni type ha il suo foglio con
 * le sue colonne (story Rating 0105). Mettere il type nell'intestazione, o fondere su un
 * foglio solo colonne di cataloghi diversi, rende il file meno leggibile.
 */
class ExportXlsSheetsByCollection
{
    use QueueableAction;

    /**
     * @param  array<string, array{rows: EloquentCollection<int, Model>, fields: array<int|string, string>}>  $sheets  titolo foglio => righe e colonne
     */
    public function execute(array $sheets, string $filename, ?string $transKey = null): BinaryFileResponse
    {
        return Excel::download($this->build($sheets, $transKey), $filename);
    }

    /**
     * Raggruppa le righe per il valore grezzo di una colonna (es. `type` delle liste STI) e
     * chiede le colonne di ogni gruppo a `$fieldsFor` (di solito la `getXlsFields()` della
     * Resource con il filtro su quel valore).
     *
     * Titolo del foglio = etichetta del valore (cast enum con `getLabel()`), altrimenti il
     * valore grezzo. Righe senza valore restano fuori dai gruppi: se ce ne sono, o se i
     * gruppi sono meno di due, torna `[]` e il chiamante esporta un foglio solo.
     *
     * @param  EloquentCollection<int, Model>  $rows
     * @param  callable(string): array<int|string, string>  $fieldsFor
     * @return array<string, array{rows: EloquentCollection<int, Model>, fields: array<int|string, string>}>
     */
    public function sheetsByColumn(EloquentCollection $rows, string $column, callable $fieldsFor): array
    {
        $groups = $rows->groupBy(static function (Model $row) use ($column): string {
            $value = $row->getRawOriginal($column);

            return is_scalar($value) ? (string) $value : '';
        });

        if ($groups->count() < 2 || $groups->has('')) {
            return [];
        }

        $sheets = [];
        foreach ($groups as $value => $groupRows) {
            /** @var EloquentCollection<int, Model> $groupRows */
            $first = $groupRows->first();
            $castValue = $first instanceof Model ? $first->getAttribute($column) : null;
            $title = \is_object($castValue) && method_exists($castValue, 'getLabel') && \is_string($castValue->getLabel())
                ? $castValue->getLabel()
                : (string) $value;

            $sheets[$title] = [
                'rows' => $groupRows,
                'fields' => $fieldsFor((string) $value),
            ];
        }

        return $sheets;
    }

    /**
     * @param  array<string, array{rows: EloquentCollection<int, Model>, fields: array<int|string, string>}>  $sheets
     */
    public function build(array $sheets, ?string $transKey = null): SheetsExport
    {
        $exports = [];
        foreach ($sheets as $title => $sheet) {
            $exports[] = new TitledCollectionExport($sheet['rows'], (string) $title, $transKey, $sheet['fields']);
        }

        return new SheetsExport($exports);
    }
}
