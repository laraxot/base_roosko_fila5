<?php

declare(strict_types=1);

namespace Modules\Media\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Carbon;
use Modules\Media\Database\Factories\DocumentSignatureFactory;
use Modules\Media\Enums\SignatureStatusEnum;

/**
 * Firma leggera di un documento in Media (AF-8.10): nome del
 * firmatario, data/ora e hash SHA-256 del contenuto approvato.
 * NON e FEA/FEQ e non promette valore legale: quello lo decide un
 * provider qualificato, fuori lotto.
 *
 * Modello vero che chiude il "modello firma mancante dichiarato"
 * del top5 (gateway fail-closed, media 351a759): le Action
 * Record/GetDocumentSignatureGatewayAction lo trovano come primo
 * candidato e leggono le colonne qui sotto schema-aware.
 *
 * Prototipo seguito (staging locale migration-iter7/notify-media):
 * modello Media `Signature`/`Document` = extends BaseModel
 * (Modules\Media\Models\BaseModel, a sua volta
 * Modules\Xot\Models\XotBaseModel, connection 'media'), HasUuids,
 * $incrementing false, $fillable esplicito, casts() con
 * array_merge(parent::casts(), ...). Factory agganciata con
 * newFactory() come WorkOrderTask (migration-iter7/workorder).
 *
 * Differenze dichiarate dal prototipo Signature iter7: questo
 * modello e la firma-documento del gateway cliente (tenant
 * team_id, chiave idempotenza), non la firma grafometrica con
 * subject morph; document_id e stringa senza FK (il documento
 * puo vivere in un altro modulo/connessione, come da prototipo
 * "nessuna FK verso altri moduli").
 *
 * @property string $id
 * @property int $team_id
 * @property string $document_id
 * @property string $signer_name
 * @property string $document_hash
 * @property SignatureStatusEnum $status
 * @property string|null $gateway_idempotency_key
 * @property Carbon|null $signed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class DocumentSignature extends BaseModel
{
    use HasUuids;

    public $incrementing = false;

    protected $table = 'document_signatures';

    /** @var list<string> */
    protected $fillable = [
        'team_id',
        'document_id',
        'signer_name',
        'document_hash',
        'status',
        'gateway_idempotency_key',
        'signed_at',
    ];

    /** @var array<string, mixed> */
    protected $attributes = [
        'status' => 'pending',
    ];

    protected static function newFactory(): DocumentSignatureFactory
    {
        return DocumentSignatureFactory::new();
    }

    /**
     * Solo firme della ditta indicata: mai rispondere con firme di
     * un altro tenant.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeForTeam(Builder $query, int $teamId): Builder
    {
        return $query->where('team_id', $teamId);
    }

    public function isSigned(): bool
    {
        return $this->status === SignatureStatusEnum::Signed && $this->signed_at !== null;
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'team_id' => 'integer',
            'status' => SignatureStatusEnum::class,
            'signed_at' => 'datetime',
        ]);
    }
}
