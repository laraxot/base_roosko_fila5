<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Translation;

/**
 * Provider di traduzione DeepL: implementazione stub che restituisce sempre stringa vuota.
 */
class DeepLTranslateAction extends BaseTranslateAction
{
    public function execute(string $text, string $from, string $to): string
    {
        return '';
    }
}
