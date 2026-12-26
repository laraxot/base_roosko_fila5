<?php

declare(strict_types=1);

namespace Modules\Xot\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Modules\Xot\Contracts\ExcelExportPolyfillContract;

use function Safe\class_alias;

// maatwebsite/excel 3.x non ha `Concerns\Export` (story Xot 0184): senza alias la classe non si carica.
if (! interface_exists(Export::class)) {
    class_alias(ExcelExportPolyfillContract::class, Export::class);
}

/**
 * Un file con piu' fogli, uno per gruppo di righe che condividono le stesse colonne.
 *
 * Implementa `Export` perche' `Excel::download()` della 4.x lo richiede; la 3.x non ce l'ha, e senza
 * l'alias qui sopra la classe non si carica ("Interface not found" al click su Esporta).
 *
 * @see Modules/Xot/docs/stories/0212-sheets-export-maatwebsite-3x.story.md
 */
final class SheetsExport implements Export, WithMultipleSheets
{
    /**
     * @param  list<TitledCollectionExport>  $sheets
     */
    public function __construct(private readonly array $sheets) {}

    /**
     * @return list<TitledCollectionExport>
     */
    public function sheets(): array
    {
        return $this->sheets;
    }
}
