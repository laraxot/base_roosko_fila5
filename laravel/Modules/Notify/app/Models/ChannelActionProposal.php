<?php

declare(strict_types=1);

namespace Modules\Notify\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;
use Modules\Notify\Enums\ChannelProposalStatusEnum;

/**
 * Proposta AI da approvare, generata da un messaggio di canale.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: in iTER7 la proposta
 * viveva in AiAssistant (AiActionProposal + thread); qui sta in
 * Notify accanto alla conversazione che l'ha generata.
 * L'approvazione non scrive nei moduli di dominio: emette
 * ChannelActionProposalApproved e il modulo proprietario
 * (Customer/WorkOrder/Billing) esegue, marcando poi executed.
 *
 * @property string $id
 * @property string $conversation_id
 * @property string|null $message_id
 * @property string $channel
 * @property string $type
 * @property ChannelProposalStatusEnum $status
 * @property string|null $summary
 * @property array<string, mixed>|null $payload
 * @property int|null $confidence
 * @property string|null $approver_id
 * @property string|null $approved_by
 * @property Carbon|null $approved_at
 * @property Carbon|null $rejected_at
 * @property Carbon|null $executed_at
 * @property string|null $error
 * @property string|null $subject_type
 * @property string|null $subject_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class ChannelActionProposal extends BaseModel
{
    use HasUuids;

    public $incrementing = false;

    protected $table = 'channel_action_proposals';

    /** @var list<string> */
    protected $fillable = [
        'conversation_id',
        'message_id',
        'channel',
        'type',
        'status',
        'summary',
        'payload',
        'confidence',
        'approver_id',
        'approved_by',
        'approved_at',
        'rejected_at',
        'executed_at',
        'error',
        'subject_type',
        'subject_id',
    ];

    /** @return BelongsTo<ChannelConversation, $this> */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(ChannelConversation::class, 'conversation_id');
    }

    /** @return BelongsTo<ChannelMessage, $this> */
    public function message(): BelongsTo
    {
        return $this->belongsTo(ChannelMessage::class, 'message_id');
    }

    /** @return MorphTo<Model, $this> */
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function isPending(): bool
    {
        return $this->status === ChannelProposalStatusEnum::Pending;
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'status' => ChannelProposalStatusEnum::class,
            'payload' => 'array',
            'confidence' => 'integer',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
            'executed_at' => 'datetime',
        ]);
    }
}
