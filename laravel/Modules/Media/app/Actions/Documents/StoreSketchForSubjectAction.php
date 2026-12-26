<?php

declare(strict_types=1);

namespace Modules\Media\Actions\Documents;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Modules\Media\Enums\DocumentKindEnum;
use Modules\Media\Models\Document;
use Modules\Media\Models\Sketch;
use Spatie\QueueableAction\QueueableAction;

/**
 * Salva uno schizzo da canvas PNG: immagine conservata, Document
 * kind=sketch e riga Sketch con tratti e misure strutturate.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: da
 * StoreSketchForModelAction (sketchable morph) a subject morph
 * commessa/cliente, dentro Media.
 */
class StoreSketchForSubjectAction
{
    use QueueableAction;

    public function __construct(private readonly DecodePngDataUrlAction $decodePng) {}

    /**
     * @param  array<string, mixed>  $payload  Tratti canvas grezzi.
     * @param  array<string, mixed>  $measurements  Misure (es. larghezza/altezza parete).
     */
    public function execute(
        string $dataUrl,
        Model|string $subject,
        string|int|null $subjectId = null,
        ?string $title = null,
        ?string $capturedBy = null,
        array $payload = [],
        array $measurements = [],
    ): Sketch {
        [$subjectType, $resolvedSubjectId] = $this->resolveSubject($subject, $subjectId);

        $maxBytes = config('media.documents.max_sketch_bytes', 4194304);
        $binary = $this->decodePng->execute(
            $dataUrl,
            is_numeric($maxBytes) ? (int) $maxBytes : 4194304,
        );

        $disk = $this->disk();
        $directory = $this->directory('sketches_directory', 'media/sketches');
        $fileName = 'sketch-'.now()->format('YmdHis').'-'.bin2hex(random_bytes(6)).'.png';
        $path = trim($directory, '/').'/'.$fileName;
        Storage::disk($disk)->put($path, $binary);

        $document = Document::query()->create([
            'subject_type' => $subjectType,
            'subject_id' => $resolvedSubjectId,
            'kind' => DocumentKindEnum::Sketch,
            'title' => $title ?? 'Schizzo',
            'disk' => $disk,
            'path' => $path,
            'mime_type' => 'image/png',
            'size_bytes' => strlen($binary),
            'uploaded_by' => $capturedBy,
            'captured_at' => CarbonImmutable::now(),
            'meta' => $measurements !== [] ? ['measurements' => $measurements] : null,
        ]);

        return Sketch::query()->create([
            'subject_type' => $subjectType,
            'subject_id' => $resolvedSubjectId,
            'document_id' => $document->id,
            'title' => $title,
            'captured_by' => $capturedBy,
            'payload' => $payload !== [] ? $payload : null,
            'measurements' => $measurements !== [] ? $measurements : null,
        ]);
    }

    /** @return array{0: string, 1: string} */
    private function resolveSubject(Model|string $subject, string|int|null $subjectId): array
    {
        if ($subject instanceof Model) {
            $key = $subject->getKey();
            if (is_int($key)) {
                $key = (string) $key;
            }
            if (! is_string($key) || $key === '') {
                throw new InvalidArgumentException('Soggetto schizzo senza chiave.');
            }

            return [$subject::class, $key];
        }

        if ($subjectId === null || (string) $subjectId === '') {
            throw new InvalidArgumentException('Soggetto schizzo senza id.');
        }

        return [$subject, (string) $subjectId];
    }

    private function disk(): string
    {
        $disk = config('media.documents.disk', 'public');

        return is_string($disk) && $disk !== '' ? $disk : 'public';
    }

    private function directory(string $key, string $fallback): string
    {
        $directory = config('media.documents.'.$key, $fallback);

        return is_string($directory) && $directory !== '' ? $directory : $fallback;
    }
}
