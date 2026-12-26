<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Route;

use Spatie\QueueableAction\QueueableAction;

/**
 * Dovrebbe costruire l'URL di cambio lingua. Nel codice restituisce sempre un placeholder.
 */
class BuildLanguageUrlAction
{
    use QueueableAction;

    public function execute(): string
    {
        return '?';
    }
}
