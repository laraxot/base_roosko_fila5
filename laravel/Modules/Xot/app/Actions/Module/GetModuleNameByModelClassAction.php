<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Module;

use Illuminate\Support\Str;
use Spatie\QueueableAction\QueueableAction;

/**
 * Estrae il nome del modulo da un FQCN di modello, come il segmento tra `Modules\` e `\Models\`. È usata da
 * `GetViewByModelClassAction`.
 */
class GetModuleNameByModelClassAction
{
    use QueueableAction;

    public function execute(string $model_class): string
    {
        $module = Str::between($model_class, 'Modules\\', '\Models\\');

        return is_string($module) ? $module : ((string) $module);
    }
}
