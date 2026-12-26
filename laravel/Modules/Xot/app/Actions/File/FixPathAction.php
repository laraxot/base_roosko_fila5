<?php

declare(strict_types=1);
/**
 * moved from fileservice.
 */

namespace Modules\Xot\Actions\File;

use Spatie\QueueableAction\QueueableAction;

/**
 * Sostituisce `/` e `\` con il separatore di directory del sistema.
 */
class FixPathAction
{
    use QueueableAction;

    public function execute(string $path): string
    {
        return str_replace(['/', '\\'], [\DIRECTORY_SEPARATOR, \DIRECTORY_SEPARATOR], $path);
    }
}
