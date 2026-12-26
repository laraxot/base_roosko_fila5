<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Route;

use Illuminate\Support\Str;
use Spatie\QueueableAction\QueueableAction;

/**
 * Restituisce il nome del controller della route corrente, senza namespace fino a `Http\Controllers\` e senza
 * suffisso `Controller`.
 */
class GetCurrentRouteControllerNameAction
{
    use QueueableAction;

    public function execute(): string
    {
        $routeAction = app(GetCurrentRouteHandlerAction::class)->execute();

        return Str::between($routeAction, 'Http\\Controllers\\', 'Controller');
    }
}
