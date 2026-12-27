<?php

declare(strict_types=1);

namespace Modules\Media\Actions\Signatures;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Media\Actions\Gateways\Concerns\MapsGatewaySchema;
use Modules\Media\Enums\SignatureStatusEnum;
use Modules\Media\Models\DocumentSignature;
use Modules\Media\Models\Signature;

use function Safe\preg_match;

/**
 * Firma leggera da collegamento cliente (AF-8.10): registra nome,
 * data/ora e hash SHA-256 del documento approvato.
 *
 * MODELLO MANCANTE DICHIARATO: nel censimento Media (manuali
 * 25/12) non risulta nessun modello/resource di firma. Finche il
 * modulo non monta un modello vero (candidati sotto, da censire
 * sui submodule montati a quota libera) questa Action nega
 * sempre: nessun modello inventato qui, nessuna firma finta,
 * nessun valore legale promesso (non e FEA/FEQ).
 *
 * Quando il modello esiste: tenant, documento, hash, firmatario,
 * stato e chiave idempotenza sono obbligatori schema-aware;
 * stessa chiave+stesso hash = true, hash diverso = false.
 */
final class RecordDocumentSignatureGatewayAction
{
    use MapsGatewaySchema;

    /** @var list<class-string<Model>> modelli firma in ordine di preferenza */
    private const MODEL_CANDIDATES = [DocumentSignature::class, Signature::class];

    /**
     * @param  array<string, mixed>  $payload  team_id, document_id,
     *                                        signer_name, document_hash (sha256 hex), idempotency_key
     */
    public function execute(array $payload): bool
    {
        $teamId = $this->payloadInt($payload, 'team_id');
        $documentId = $this->payloadString($payload, 'document_id', 128);
        $signerName = $this->payloadString($payload, 'signer_name', 191);
        $hash = $this->payloadString($payload, 'document_hash', 64);
        $key = $this->payloadString($payload, 'idempotency_key', 191);
        if ($teamId === null || $documentId === null || $signerName === null
            || $hash === null || preg_match('/^[a-f0-9]{64}$/', $hash) !== 1
            || $key === null) {
            return false;
        }
        $modelClass = $this->firstExistingModel(self::MODEL_CANDIDATES);
        if ($modelClass === null) {
            return false; // modello firma mancante: da collegare, dichiarato.
        }
        $tenantColumn = $this->tenantColumn($modelClass);
        $documentColumn = $this->column($modelClass, ['document_id', 'media_id', 'file_id']);
        $nameColumn = $this->column($modelClass, ['signer_name', 'signed_by_name', 'name']);
        $hashColumn = $this->column($modelClass, ['document_hash', 'hash', 'sha256']);
        $statusColumn = $this->column($modelClass, ['status', 'state']);
        $keyColumn = $this->column($modelClass, ['gateway_idempotency_key', 'idempotency_key']);
        $signedAtColumn = $this->column($modelClass, ['signed_at', 'signature_at']);
        if ($tenantColumn === null || $documentColumn === null || $nameColumn === null
            || $hashColumn === null || $statusColumn === null || $keyColumn === null
            || $signedAtColumn === null) {
            return false;
        }

        return DB::connection((new $modelClass)->getConnectionName())->transaction(function () use ($modelClass, $teamId, $documentId, $signerName, $hash, $key, $tenantColumn, $documentColumn, $nameColumn, $hashColumn, $statusColumn, $keyColumn, $signedAtColumn): bool {
            $existing = $modelClass::query()->where($keyColumn, $key)->lockForUpdate()->first();
            if ($existing instanceof Model) {
                return $this->sameScalar($existing->getAttribute($hashColumn), $hash)
                    && $this->sameScalar($existing->getAttribute($documentColumn), $documentId)
                    && $this->tenantMatches($existing, $teamId);
            }
            $signature = new $modelClass;
            $signature->setAttribute($tenantColumn, $teamId);
            $signature->setAttribute($documentColumn, $documentId);
            $signature->setAttribute($nameColumn, $signerName);
            $signature->setAttribute($hashColumn, $hash);
            $signature->setAttribute($statusColumn, SignatureStatusEnum::Signed->value);
            $signature->setAttribute($keyColumn, $key);
            $signature->setAttribute($signedAtColumn, now());

            return $signature->save();
        });
    }


    /**
     * Confronto con un valore del database che puo' arrivare come intero o stringa (es. document_id
     * numerico): uguale solo se e' uno scalare con la stessa rappresentazione testuale.
     */
    private function sameScalar(mixed $stored, string $expected): bool
    {
        return is_scalar($stored) && (string) $stored === $expected;
    }
}
