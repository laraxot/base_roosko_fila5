<?php

declare(strict_types=1);

namespace Modules\Media\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Modules\Media\Enums\DocumentKindEnum;
use Modules\Media\Enums\DocumentSyncStatusEnum;

/**
 * Documento di dominio in Media: foto, schizzo, documento, firma,
 * scontrino o rapportino agganciato via subject morph a commessa,
 * cliente o altro soggetto, senza conoscere quei moduli.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: in iTER7 Documents
 * aveva un proprio modello Media (tabella media, mediable morph,
 * kind stringa). Qui il file resta nel Media Spatie esistente
 * (media_id) oppure come snapshot disk/path per file già
 * conservati; Document aggiunge significato: tipo, soggetto,
 * titolo, cattura e stato di sincronizzazione offline.
 *
 * @property string $id
 * @property string $subject_type
 * @property string $subject_id
 * @property string|null $media_id
 * @property DocumentKindEnum $kind
 * @property string|null $title
 * @property string|null $disk
 * @property string|null $path
 * @property string|null $mime_type
 * @property int|null $size_bytes
 * @property string|null $uploaded_by
 * @property Carbon|null $captured_at
 * @property DocumentSyncStatusEnum $sync_status
 * @property array<string, mixed>|null $meta
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class Document extends BaseModel
{
    use HasUuids;
    use SoftDeletes;

    public $incrementing = false;

    protected $table = 'documents';

    /** @var list<string> */
    protected $fillable = [
        'subject_type',
        'subject_id',
        'media_id',
        'kind',
        'title',
        'disk',
        'path',
        'mime_type',
        'size_bytes',
        'uploaded_by',
        'captured_at',
        'sync_status',
        'meta',
    ];

    /** @return MorphTo<Model, $this> */
    public function subject(): MorphTo
    {
        return $this->morphTo();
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
            'kind' => DocumentKindEnum::class,
            'sync_status' => DocumentSyncStatusEnum::class,
            'size_bytes' => 'integer',
            'captured_at' => 'datetime',
            'meta' => 'array',
        ]);
    }
}
