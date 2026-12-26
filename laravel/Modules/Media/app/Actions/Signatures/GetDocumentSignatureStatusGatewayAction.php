<?php

declare(strict_types=1);

namespace Modules\Media\Actions\Signatures;

use Illuminate\Database\Eloquent\Model;
use Modules\Media\Actions\Gateways\Concerns\MapsGatewaySchema;
use Modules\Media\Enums\SignatureStatusEnum;

/**
 * Stato firma per documento, tenant-scoped. Modello firma mancante
 * dichiarato (vedi RecordDocumentSignatureGatewayAction): senza
 * modello vero risponde [] e il front dice "da collegare", mai
 * "firmato" inventato. Restituisce solo stato, nome e data: mai
 * il file, mai dati fiscali.
 */
final class GetDocumentSignatureStatusGatewayAction
{
    use MapsGatewaySchema;

    /** @var list<string> nomi da verificare con is_subclass_of prima dell'uso */
    private const MODEL_CANDIDATES = [
        'Modules\\Media\\Models\\DocumentSignature',
        'Modules\\Media\\Models\\Signature',
    ];

    /**
     * @param  array<string, mixed>  $payload  team_id, document_id
     * @return array{status: string, signer_name: ?string, signed_at: ?string}|array{}
     */
    public function execute(array $payload): array
    {
        $teamId = $this->payloadInt($payload, 'team_id');
        $documentId = $this->payloadString($payload, 'document_id', 128);
        if ($teamId === null || $documentId === null) {
            return [];
        }
        $modelClass = null;
        foreach (self::MODEL_CANDIDATES as $candidate) {
            if (class_exists($candidate) && is_subclass_of($candidate, Model::class)) {
                $modelClass = $candidate;
                break;
            }
        }
        if ($modelClass === null) {
            return [];
        }
        $documentColumn = $this->column($modelClass, ['document_id', 'media_id', 'file_id']);
        $statusColumn = $this->column($modelClass, ['status', 'state']);
        if ($documentColumn === null || $statusColumn === null
            || $this->tenantColumn($modelClass) === null) {
            return [];
        }
        $query = $modelClass::query()->where($documentColumn, $documentId);
        if (! $this->scopeTenant($query, $modelClass, $teamId)) {
            return [];
        }
        $signature = $query->orderByDesc('id')->first();
        if (! $signature instanceof Model) {
            return [];
        }
        $raw = $signature->getAttribute($statusColumn);
        $value = $raw instanceof \BackedEnum ? $raw->value : $raw;
        $status = is_string($value) ? SignatureStatusEnum::tryFrom($value) : null;
        if ($status === null) {
            return [];
        }
        $signedAt = $signature->getAttribute('signed_at');

        return [
            'status' => $status->value,
            'signer_name' => $this->stringAttribute($signature, ['signer_name', 'signed_by_name', 'name']),
            'signed_at' => $signedAt instanceof \DateTimeInterface
                ? $signedAt->format(DATE_ATOM)
                : (is_string($signedAt) && trim($signedAt) !== '' ? trim($signedAt) : null),
        ];
    }
}
