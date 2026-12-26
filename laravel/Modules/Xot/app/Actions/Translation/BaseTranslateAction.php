<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Translation;

use Spatie\QueueableAction\QueueableAction;

/**
 * Classe astratta che fissa la firma comune dei provider di traduzione. Non è eseguibile direttamente.
 */
abstract class BaseTranslateAction
{
    use QueueableAction;

    abstract public function execute(string $text, string $from, string $to): string;
}
