<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Translation;

/**
 * Provider di traduzione Systran: implementazione stub che restituisce sempre stringa vuota.
 */
class SystranTranslateAction extends BaseTranslateAction
{
    public function execute(string $text, string $from, string $to): string
    {
        return '';
    }
}
