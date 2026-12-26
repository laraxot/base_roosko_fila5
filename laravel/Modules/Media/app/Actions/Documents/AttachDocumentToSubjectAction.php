<?php

declare(strict_types=1);

namespace Modules\Media\Actions\Documents;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Modules\Media\Enums\DocumentKindEnum;
use Modules\Media\Enums\DocumentSyncStatusEnum;
use Modules\Media\Models\Document;
use Spatie\QueueableAction\QueueableAction;

/**
 * Aggancia un documento (foto/schizzo/documento/scontrino/
 * rapportino) a un soggetto morph: commessa, cliente o altro.
 * Da file già conservato (disk/path, mime e dimensione letti) o
 * da Media Spatie esistente (media_id).
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: da
 * CreateMediaFromStoredFileAction e AttachPhotosToInterventionAction
 * (foto intervento) generalizzato a subject morph, perché
 * l'intervento in Laraxot vive dentro WorkOrder.
 */
class AttachDocumentToSubjectAction
{
    use QueueableAction;

    /**
     * @param  array<string, mixed>  $meta
     */
    public function execute(
        Model|string $subject,
        string|int|null $subjectId,
        DocumentKindEnum $kind,
        ?string $disk = null,
        ?string $path = null,
        ?string $mediaId = null,
        ?string $title = null,
        ?string $uploadedBy = null,
        ?CarbonImmutable $capturedAt = null,
        DocumentSyncStatusEnum $syncStatus = DocumentSyncStatusEnum::Synced,
        array $meta = [],
    ): Document {
        [$subjectType, $resolvedSubjectId] = $this->resolveSubject($subject, $subjectId);

        if ($path === null && $mediaId === null) {
            throw new InvalidArgumentException('Documento senza file: serve path o media_id.');
        }

        $mimeType = null;
        $sizeBytes = null;
        if ($path !== null) {
            $disk ??= $this->defaultDisk();
            $storage = Storage::disk($disk);
            if ($storage->exists($path)) {
                $mime = $storage->mimeType($path);
                $mimeType = is_string($mime) ? $mime : null;
                $sizeBytes = max(0, $storage->size($path));
            }
        }

        return Document::query()->create([
            'subject_type' => $subjectType,
            'subject_id' => $resolvedSubjectId,
            'media_id' => $mediaId,
            'kind' => $kind,
            'title' => $title,
            'disk' => $path !== null ? $disk : null,
            'path' => $path,
            'mime_type' => $mimeType,
            'size_bytes' => $sizeBytes,
            'uploaded_by' => $uploadedBy,
            'captured_at' => $capturedAt,
            'sync_status' => $syncStatus,
            'meta' => $meta !== [] ? $meta : null,
        ]);
    }

    /**
     * Foto di cantiere in blocco sullo stesso soggetto.
     *
     * @param  list<string>  $paths
     * @return list<Document>
     */
    public function attachPhotos(
        Model|string $subject,
        string|int|null $subjectId,
        array $paths,
        ?string $disk = null,
        ?string $uploadedBy = null,
    ): array {
        $created = [];
        foreach ($paths as $path) {
            $created[] = $this->execute(
                subject: $subject,
                subjectId: $subjectId,
                kind: DocumentKindEnum::Photo,
                disk: $disk,
                path: $path,
                uploadedBy: $uploadedBy,
            );
        }

        return $created;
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
                throw new InvalidArgumentException('Soggetto documento senza chiave.');
            }

            return [$subject::class, $key];
        }

        if ($subjectId === null || (string) $subjectId === '') {
            throw new InvalidArgumentException('Soggetto documento senza id.');
        }

        return [$subject, (string) $subjectId];
    }

    private function defaultDisk(): string
    {
        $disk = config('media.documents.disk', 'public');

        return is_string($disk) && $disk !== '' ? $disk : 'public';
    }
}
