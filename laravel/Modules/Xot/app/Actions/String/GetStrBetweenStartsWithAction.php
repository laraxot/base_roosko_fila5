<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\String;

use Spatie\QueueableAction\QueueableAction;

/**
 * Estrae da `$body` il blocco che inizia alla prima occorrenza di `$start` e si chiude quando il numero di
 * `$open` eguaglia quello di `$close`.
 */
class GetStrBetweenStartsWithAction
{
    use QueueableAction;

    public function execute(string $body, string $start, string $open, string $close): string
    {
        $pos = mb_strpos($body, $start);
        if ($pos === false) {
            throw new \Exception("Cannot find {$start} in {$body} [".__LINE__.']['.__FILE__.']');
        }
        $pos1 = mb_strpos($body, $close, $pos);

        $length = $pos1 - $pos;
        do {
            $body1 = mb_substr($body, $pos, $length);
            $open_count = mb_substr_count($body1, $open);
            $close_count = mb_substr_count($body1, $close);
            $length++;
        } while ($open_count !== $close_count);

        return $body1;
    }
}
