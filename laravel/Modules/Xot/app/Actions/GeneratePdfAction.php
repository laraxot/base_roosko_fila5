<?php

declare(strict_types=1);

namespace Modules\Xot\Actions;

use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Modules\Xot\Datas\PdfData;
use Spatie\QueueableAction\QueueableAction;

/**
 * Genera un PDF da HTML, in una delle tre modalità di uscita.
 */
final class GeneratePdfAction
{
    use QueueableAction;

    public function execute(
        string $html,
        string $filename,
        string $orientation = 'P',
        string $outputMode = 'download',
    ): string {
        $data = PdfData::make();
        $data->orientation = $orientation;
        $data->disk = 'local';
        $data->dest = match ($outputMode) {
            'content' => 'S',
            'file' => 'F',
            default => 'I',
        };
        if ($data->dest === 'F') {
            $data->filename = $this->relativeFilename($data, $filename);
        }
        $data->fromHtml($html);

        return match ($data->dest) {
            'F' => $data->getPath(),
            'S' => $data->getContent(),
            default => '',
        };
    }

    /** @return non-falsy-string */
    private function relativeFilename(PdfData $data, string $filename): string
    {
        if (str_starts_with($filename, '/')) {
            foreach (['local', 'cache'] as $disk) {
                $root = Storage::disk($disk)->path('');
                if (str_starts_with($filename, $root)) {
                    $filename = substr($filename, strlen($root));
                    $data->disk = $disk;
                    break;
                }
            }
        }
        if ($filename === '' || $filename === '0' || str_starts_with($filename, '/')) {
            throw new InvalidArgumentException('Invalid PDF destination');
        }

        return $filename;
    }
}
