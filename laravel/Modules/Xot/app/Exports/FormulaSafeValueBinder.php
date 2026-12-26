<?php

declare(strict_types=1);

namespace Modules\Xot\Exports;

use Maatwebsite\Excel\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

/**
 * Binder di serie, salvo che un valore non diventa mai una formula: `=...` resta una cella di testo, identica
 * all'originale. I numeri restano numeri. Gli export non scrivono formule proprie.
 */
class FormulaSafeValueBinder extends DefaultValueBinder
{
    #[\Override]
    public static function dataTypeForValue(mixed $value): string
    {
        $type = parent::dataTypeForValue($value);

        return $type === DataType::TYPE_FORMULA ? DataType::TYPE_STRING : $type;
    }
}
