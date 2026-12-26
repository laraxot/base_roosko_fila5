<?php

declare(strict_types=1);

namespace Modules\Media\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * Schizzo di sopralluogo (es. parete cartongesso con misure)
 * agganciato via subject morph a commessa/cliente.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: Sketch stava in
 * Signatures, qui sta in Media accanto a Document kind=sketch.
 * payload conserva tratti canvas, measurements le misure
 * strutturate quando la UI le raccoglie.
 *
 * @property string $id
 * @property string $subject_type
 * @property string $subject_id
 * @property string|null $document_id
 * @property string|null $media_id
 * @property string|null $title
 * @property string|null $captured_by
 * @property array<string, mixed>|null $payload
 * @property array<string, mixed>|null $measurements
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Sketch extends BaseModel
{
    use HasUuids;

    public $incrementing = false;

    protected $table = 'sketches';

    /** @var list<string> */
    protected $fillable = [
        'subject_type',
        'subject_id',
        'document_id',
        'media_id',
        'title',
        'captured_by',
        'payload',
        'measurements',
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
            'payload' => 'array',
            'measurements' => 'array',
        ]);
    }
}
