<?php

declare(strict_types=1);

namespace Modules\Notify\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;
use Modules\Notify\Enums\ChannelConversationStatusEnum;

/**
 * Conversazione di canale (WhatsApp/Email) nell'inbox Notify.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: fonde
 * WhatsAppConversation ed EmailConversation in un unico modello;
 * cliente/commessa sono subject morph (timeline), non FK verso
 * moduli di dominio. active_proposal_id e
 * approved_up_to_message_id portano il dedup/checkpoint delle
 * proposte AI di iTER7.
 *
 * @property string $id
 * @property string $channel
 * @property string $identifier
 * @property string|null $display_name
 * @property string|null $identity_id
 * @property string|null $subject_type
 * @property string|null $subject_id
 * @property string|null $contact_id
 * @property ChannelConversationStatusEnum $status
 * @property Carbon|null $last_message_at
 * @property string|null $active_proposal_id
 * @property string|null $approved_up_to_message_id
 * @property array<string, mixed>|null $meta
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class ChannelConversation extends BaseModel
{
    use HasUuids;

    public $incrementing = false;

    protected $table = 'channel_conversations';

    /** @var list<string> */
    protected $fillable = [
        'channel',
        'identifier',
        'display_name',
        'identity_id',
        'subject_type',
        'subject_id',
        'contact_id',
        'status',
        'last_message_at',
        'active_proposal_id',
        'approved_up_to_message_id',
        'meta',
    ];

    /** @return BelongsTo<ChannelContactIdentity, $this> */
    public function identity(): BelongsTo
    {
        return $this->belongsTo(ChannelContactIdentity::class, 'identity_id');
    }

    /** @return MorphTo<Model, $this> */
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    /** @return HasMany<ChannelMessage, $this> */
    public function messages(): HasMany
    {
        return $this->hasMany(ChannelMessage::class, 'conversation_id');
    }

    /** @return HasMany<ChannelActionProposal, $this> */
    public function proposals(): HasMany
    {
        return $this->hasMany(ChannelActionProposal::class, 'conversation_id');
    }

    /** @return BelongsTo<ChannelActionProposal, $this> */
    public function activeProposal(): BelongsTo
    {
        return $this->belongsTo(ChannelActionProposal::class, 'active_proposal_id');
    }

    public function isLinked(): bool
    {
        return $this->subject_type !== null && $this->subject_id !== null;
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'status' => ChannelConversationStatusEnum::class,
            'last_message_at' => 'datetime',
            'meta' => 'array',
        ]);
    }
}
