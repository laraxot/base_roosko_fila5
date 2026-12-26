<?php

declare(strict_types=1);

namespace Modules\Xot\Contracts;

/**
 * Sostituto vuoto di `Maatwebsite\Excel\Concerns\Export`, che esiste solo da maatwebsite/excel 4.x.
 *
 * Xot dichiara `"maatwebsite/excel": "^3.1"` e non versiona composer.lock: un'installazione puo' avere 3.x.
 * In 4.x `Excel::download(Export $export)` vuole l'interfaccia, e `WithMultipleSheets` non la estende;
 * in 3.x `download(object $export)` accetta qualsiasi oggetto. L'alias rende `SheetsExport` valido in entrambe.
 *
 * @see Modules/Xot/docs/digests/stories-log.md
 */
interface ExcelExportPolyfillContract
{
    // ...
}
