<?php

declare(strict_types=1);
/**
 * @see https://github.com/krlove/eloquent-model-generator
 * @see https://github.com/laracademy/generators
 */

namespace Modules\Xot\Actions\Model;

use Spatie\QueueableAction\QueueableAction;

/**
 * Stub: la generazione di un modello da una tabella non è implementata, lancia `LogicException`.
 */
class GenerateModelByTableAction
{
    use QueueableAction;

    public function execute(): void
    {
        throw new \LogicException('GenerateModelByTableAction::execute() not implemented');
    }
}
