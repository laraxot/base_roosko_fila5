<?php

declare(strict_types=1);

namespace Modules\Notify\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;
use Modules\Notify\Enums\ChannelMessageDirectionEnum;
use Modules\Notify\Enums\ChannelMessageProcessingStatusEnum;

/**
 * Messaggio di canale in ingresso o in uscita (WhatsApp/Email).
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: fonde WhatsAppMessage
 * ed EmailMessage; work_order_id/intervention_id diventano subject
 * morph per la timeline su cliente/commessa, e
 * ai_action_proposal_id diventa proposal_id verso la proposta
 * interna a Notify (in iTER7 viveva in AiAssistant).
 * provider_message_id è unico: lo store da webhook è idempotente.
 *
 * @property string $id
 * @property string $conversation_id
 * @property string $channel
 * @property string|null $provider
 * @property string|null $provider_message_id
 * @property ChannelMessageDirectionEnum $direction
 * @property string $message_type
 * @property string|null $from_identifier
 * @property string|null $to_identifier
 * @property string|null $subject_line
 * @property string|null $body
 * @property string $status
 * @property ChannelMessageProcessingStatusEnum $processing_status
 * @property array<string, mixed>|null $payload
 * @property array<string, mixed>|null $ai_result
 * @property string|null $error
 * @property string|null $subject_type
 * @property string|null $subject_id
 * @property string|null $proposal_id
 * @property Carbon|null $received_at
 * @property Carbon|null $sent_at
 * @property Carbon|null $processed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class ChannelMessage extends BaseModel
{
    use HasUuids;

    public $incrementing = false;

    protected $table = 'channel_messages';

    /** @var list<string> */
    protected $fillable = [
        'conversation_id',
        'channel',
        'provider',
        'provider_message_id',
        'direction',
        'message_type',
        'from_identifier',
        'to_identifier',
        'subject_line',
        'body',
        'status',
        'processing_status',
        'payload',
        'ai_result',
        'error',
        'subject_type',
        'subject_id',
        'proposal_id',
        'received_at',
        'sent_at',
        'processed_at',
    ];

    /** @return BelongsTo<ChannelConversation, $this> */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(ChannelConversation::class, 'conversation_id');
    }

    /** @return MorphTo<Model, $this> */
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    /** @return BelongsTo<ChannelActionProposal, $this> */
    public function proposal(): BelongsTo
    {
        return $this->belongsTo(ChannelActionProposal::class, 'proposal_id');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'direction' => ChannelMessageDirectionEnum::class,
            'processing_status' => ChannelMessageProcessingStatusEnum::class,
            'payload' => 'array',
            'ai_result' => 'array',
            'received_at' => 'datetime',
            'sent_at' => 'datetime',
            'processed_at' => 'datetime',
        ]);
    }
}
