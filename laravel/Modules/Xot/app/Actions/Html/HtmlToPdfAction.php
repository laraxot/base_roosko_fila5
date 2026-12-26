<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Html;

use Illuminate\Support\Facades\Storage;
use Modules\Xot\Actions\GeneratePdfAction;
use Spatie\QueueableAction\QueueableAction;

/**
 * Replaces Modules\Xot\Services\HtmlService::toPdf() (archived to .bak).
 */
class HtmlToPdfAction
{
    use QueueableAction;

    public function execute(
        string $html,
        string $out = 'show',
        string $pdforientation = 'L',
        string $filename = '',
    ): string {
        return app(GeneratePdfAction::class)->execute(
            $html,
            $filename === '' ? Storage::disk('local')->path('test.pdf') : $filename,
            $pdforientation,
            $out === 'content_PDF' ? 'content' : $out,
        );
    }
}
