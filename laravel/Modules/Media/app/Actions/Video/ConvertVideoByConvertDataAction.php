<?php

declare(strict_types=1);
/**
 * @see https://github.com/protonemedia/laravel-ffmpeg
 * Azione per convertire un video utilizzando ConvertData.
 */

namespace Modules\Media\Actions\Video;

use Closure;
use Exception;
use Modules\Media\Datas\ConvertData;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use Spatie\QueueableAction\QueueableAction;

/**
 * Classe per convertire video utilizzando i dati di conversione specificati.
 *
 * @see docs/contracts/convert-video-by-convert-data-action.md
 * @see docs/stories/0019-video-convert-phpstan-ignore.story.md
 *
 * @contract docs/contracts/convert-video-by-convert-data-action.md
 */
class ConvertVideoByConvertDataAction
{
    use QueueableAction;

    /**
     * Converte `$data->file` nel nome restituito da `ConvertData::getConvertedFilename()`.
     *
     * @see docs/stories/0019-video-convert-phpstan-ignore.story.md
     */
    public function execute(ConvertData $data): string
    {
        return $this->convert($data, static fn (): string => $data->getConvertedFilename());
    }

    /**
     * Nucleo condiviso con ConvertVideoByMediaConvertAction.
     *
     * Il formato (codec, bitrate, `-preset`) arriva a `inFormat()`; `save()` riceve solo il
     * percorso, come dichiara `MediaExporter::save(?string $path)`. Il percorso e' risolto
     * dopo il controllo di esistenza, per mantenere l'ordine degli errori.
     *
     * @param  Closure(): ?string  $resolvePath
     * @param  (Closure(float, float, float): void)|null  $onProgress
     *
     * @see docs/stories/0019-video-convert-phpstan-ignore.story.md
     */
    public function convert(ConvertData $data, Closure $resolvePath, ?Closure $onProgress = null): string
    {
        if (! $data->exists()) {
            throw new Exception('Il file non esiste');
        }

        $file_new = $resolvePath();

        if ($file_new === null || $file_new === '') {
            throw new Exception('Il nome del file convertito non è stato specificato');
        }

        $exporter = FFMpeg::fromDisk($data->disk)
            ->open($data->file)
            ->export();

        if ($onProgress instanceof Closure) {
            $exporter = $exporter->onProgress($onProgress);
        }

        $exporter
            ->inFormat($data->getFFMpegFormat())
            ->save($file_new);

        return $file_new;
    }
}
