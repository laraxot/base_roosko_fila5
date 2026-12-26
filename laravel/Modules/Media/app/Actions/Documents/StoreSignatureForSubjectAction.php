<?php

declare(strict_types=1);

namespace Modules\Media\Actions\Documents;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Modules\Media\Enums\DocumentKindEnum;
use Modules\Media\Enums\SignatureStatusEnum;
use Modules\Media\Models\Document;
use Modules\Media\Models\Signature;
use Spatie\QueueableAction\QueueableAction;

/**
 * Salva una firma leggera da canvas PNG: immagine conservata,
 * Document kind=signature e riga Signature con firmatario, hash
 * immagine e hash documento firmato quando fornito.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: da
 * StoreSignatureForModelAction (signable morph) a subject morph
 * commessa/cliente, dentro Media. Firma semplice dichiarata:
 * non FEA/QES.
 */
class StoreSignatureForSubjectAction
{
    use QueueableAction;

    public function __construct(private readonly DecodePngDataUrlAction $decodePng) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function execute(
        string $dataUrl,
        Model|string $subject,
        string|int|null $subjectId = null,
        ?string $signerName = null,
        ?string $signerEmail = null,
        ?string $signerPhone = null,
        ?string $signerRole = null,
        ?string $notes = null,
        ?string $capturedBy = null,
        ?CarbonImmutable $signedAt = null,
        ?string $documentHash = null,
        ?string $ipAddress = null,
        ?string $userAgent = null,
        array $payload = [],
    ): Signature {
        [$subjectType, $resolvedSubjectId] = $this->resolveSubject($subject, $subjectId);

        $maxBytes = config('media.documents.max_signature_bytes', 2097152);
        $binary = $this->decodePng->execute(
            $dataUrl,
            is_numeric($maxBytes) ? (int) $maxBytes : 2097152,
        );

        $disk = $this->disk();
        $directory = $this->directory('signatures_directory', 'media/signatures');
        $fileName = 'signature-'.now()->format('YmdHis').'-'.bin2hex(random_bytes(6)).'.png';
        $path = trim($directory, '/').'/'.$fileName;
        Storage::disk($disk)->put($path, $binary);

        $document = Document::query()->create([
            'subject_type' => $subjectType,
            'subject_id' => $resolvedSubjectId,
            'kind' => DocumentKindEnum::Signature,
            'title' => $signerName !== null ? 'Firma '.$signerName : 'Firma',
            'disk' => $disk,
            'path' => $path,
            'mime_type' => 'image/png',
            'size_bytes' => strlen($binary),
            'uploaded_by' => $capturedBy,
            'captured_at' => $signedAt ?? CarbonImmutable::now(),
        ]);

        return Signature::query()->create([
            'subject_type' => $subjectType,
            'subject_id' => $resolvedSubjectId,
            'document_id' => $document->id,
            'signer_name' => $signerName,
            'signer_email' => $signerEmail,
            'signer_phone' => $signerPhone,
            'signer_role' => $signerRole,
            'notes' => $notes,
            'captured_by' => $capturedBy,
            'signed_at' => $signedAt ?? CarbonImmutable::now(),
            'signature_hash' => hash('sha256', $binary),
            'document_hash' => $documentHash,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'status' => SignatureStatusEnum::Captured,
            'payload' => $payload !== [] ? $payload : null,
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
                throw new InvalidArgumentException('Soggetto firma senza chiave.');
            }

            return [$subject::class, $key];
        }

        if ($subjectId === null || (string) $subjectId === '') {
            throw new InvalidArgumentException('Soggetto firma senza id.');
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
