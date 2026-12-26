<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\View;

use Nwidart\Modules\Facades\Module;
use Spatie\QueueableAction\QueueableAction;

/**
 * Restituisce la cartella delle viste di un modulo (`resources/views`), o quella globale
 * `resource_path('views')` se il modulo non è indicato.
 */
class GetViewNameSpacePathAction
{
    use QueueableAction;

    /**
     * @throws \Exception
     */
    public function execute(?string $module_name = null): string
    {
        if ($module_name !== null && $module_name !== '') {
            $module_path = Module::getModulePath($module_name);
            /** @var non-falsy-string $namespace_path */
            $namespace_path = $module_path.'resources/views';
        } else {
            /** @var non-falsy-string $namespace_path */
            $namespace_path = resource_path('views');
        }

        return $namespace_path;
    }
}
