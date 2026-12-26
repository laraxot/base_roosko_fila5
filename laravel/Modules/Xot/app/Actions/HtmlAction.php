<?php

declare(strict_types=1);

namespace Modules\Xot\Actions;

use Modules\Xot\Actions\Html\HtmlToPdfAction;
use Spatie\QueueableAction\QueueableAction;

/**
 * Class HtmlAction.
 */
class HtmlAction
{
    use QueueableAction;

    public static function toPdf(
        string $html,
        string $out = 'show',
        string $pdforientation = 'L',
        string $filename = '',
    ): string {
        return app(HtmlToPdfAction::class)->execute($html, $out, $pdforientation, $filename);
    }
}
