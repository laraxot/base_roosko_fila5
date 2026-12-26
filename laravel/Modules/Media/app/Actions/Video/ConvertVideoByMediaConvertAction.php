<?php

declare(strict_types=1);
/**
 * @see https://github.com/protonemedia/laravel-ffmpeg
 * Azione per convertire un video utilizzando il modello MediaConvert.
 */

namespace Modules\Media\Actions\Video;

use Modules\Media\Datas\ConvertData;
use Modules\Media\Models\MediaConvert;
use Spatie\QueueableAction\QueueableAction;

/**
 * Classe per convertire video utilizzando MediaConvert e tenere traccia del progresso.
 *
 * @see docs/contracts/convert-video-by-media-convert-action.md
 * @see docs/stories/0019-video-convert-phpstan-ignore.story.md
 *
 * @contract docs/contracts/convert-video-by-media-convert-action.md
 */
class ConvertVideoByMediaConvertAction
{
    use QueueableAction;

    public function __construct(
        private readonly ConvertVideoByConvertDataAction $converter = new ConvertVideoByConvertDataAction,
    ) {}

    /**
     * Converte nel percorso `$record->converted_file`, registra il progresso e la fine (`percentage = 100`).
     *
     * @see docs/stories/0019-video-convert-phpstan-ignore.story.md
     */
    public function execute(ConvertData $data, MediaConvert $record): string
    {
        $file_new = $this->converter->convert(
            $data,
            static fn (): ?string => $record->converted_file,
            static function (float $percentage, float $remaining, float $rate) use ($record): void {
                $record->update([
                    'percentage' => $percentage,
                    'remaining' => $remaining,
                    'rate' => $rate,
                ]);
            },
        );

        // `onProgress` non scatta a 100 e `media_converts` non ha la colonna `status`.
        $record->update([
            'percentage' => 100,
        ]);

        return $file_new;
    }
}
