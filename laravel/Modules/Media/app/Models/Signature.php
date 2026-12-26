<?php

declare(strict_types=1);

namespace Modules\Media\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;
use Modules\Media\Enums\SignatureStatusEnum;

/**
 * Firma leggera (grafometrica su dispositivo) agganciata via
 * subject morph a preventivo, commessa o fine lavori.
 * Dichiarata per quello che è: prova di accettazione con data,
 * firmatario e hash, non FEA/QES.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: Signatures dentro
 * Media. Rispetto alla sorgente (signable morph, user, media,
 * signed_at, payload) aggiunge firmatario strutturato
 * (nome/email/telefono/ruolo/note dalla pagina CaptureSignature
 * iTER7), hash immagine/documento e contesto di cattura.
 *
 * @property string $id
 * @property string $subject_type
 * @property string $subject_id
 * @property string|null $document_id
 * @property string|null $media_id
 * @property string|null $signer_name
 * @property string|null $signer_email
 * @property string|null $signer_phone
 * @property string|null $signer_role
 * @property string|null $notes
 * @property string|null $captured_by
 * @property Carbon|null $signed_at
 * @property string|null $signature_hash
 * @property string|null $document_hash
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property SignatureStatusEnum $status
 * @property array<string, mixed>|null $payload
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Signature extends BaseModel
{
    use HasUuids;

    public $incrementing = false;

    protected $table = 'signatures';

    /** @var list<string> */
    protected $fillable = [
        'subject_type',
        'subject_id',
        'document_id',
        'media_id',
        'signer_name',
        'signer_email',
        'signer_phone',
        'signer_role',
        'notes',
        'captured_by',
        'signed_at',
        'signature_hash',
        'document_hash',
        'ip_address',
        'user_agent',
        'status',
        'payload',
    ];

    /** @return MorphTo<Model, $this> */
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    /** @return BelongsTo<Document, $this> */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id');
    }

    /** @return BelongsTo<Media, $this> */
    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'media_id');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'status' => SignatureStatusEnum::class,
            'signed_at' => 'datetime',
            'payload' => 'array',
        ]);
    }
}
