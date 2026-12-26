<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\ChannelInbox;

use Modules\Notify\Contracts\ChannelMessageClassifierContract;
use Modules\Notify\Enums\ChannelConversationStatusEnum;
use Modules\Notify\Enums\ChannelMessageProcessingStatusEnum;
use Modules\Notify\Enums\ChannelProposalStatusEnum;
use Modules\Notify\Models\ChannelActionProposal;
use Modules\Notify\Models\ChannelMessage;
use Spatie\QueueableAction\QueueableAction;

/**
 * Pipeline messaggio in ingresso: match contesto → classificazione
 * AI → proposta da approvare (dedup: una sola proposta pending per
 * conversazione). Mai scrittura automatica nei moduli di dominio:
 * l'unica eccezione è l'auto-archiviazione come nota certa, solo
 * se abilitata in config, con confidenza sopra soglia e subject
 * già agganciato, e anche lì Notify marca solo il messaggio.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: fonde
 * ProcessWhatsAppMessageAction e ProcessEmailMessageAction.
 */
class ProcessChannelMessageAction
{
    use QueueableAction;

    public function __construct(
        private readonly ResolveChannelConversationContextAction $resolveContext,
        private readonly ChannelMessageClassifierContract $classifier,
    ) {}

    public function execute(string $messageId): ChannelMessage
    {
        $message = ChannelMessage::query()->with('conversation')->findOrFail($messageId);
        if ($message->processing_status === ChannelMessageProcessingStatusEnum::Processed) {
            return $message;
        }

        $message->forceFill([
            'processing_status' => ChannelMessageProcessingStatusEnum::Processing,
            'error' => null,
        ])->save();

        try {
            $conversation = $message->conversation;
            $context = $conversation !== null
                ? $this->resolveContext->execute($conversation)
                : ['ok' => false, 'reason' => 'conversation_missing'];

            $classification = $this->classifier->classify($message, $context);

            $subjectType = $this->stringOrNull($classification['subject_type'] ?? null)
                ?? $message->subject_type;
            $subjectId = $this->stringOrNull($classification['subject_id'] ?? null)
                ?? $message->subject_id;

            $message->forceFill([
                'ai_result' => $classification,
                'subject_type' => $subjectType,
                'subject_id' => $subjectId,
            ])->save();

            if ($this->shouldIgnore($classification) || $this->canAutoArchive($classification, $subjectId)) {
                $message->forceFill([
                    'processing_status' => ChannelMessageProcessingStatusEnum::Processed,
                    'processed_at' => now(),
                ])->save();

                return $message;
            }

            $proposal = $this->createApprovalProposal($message, $classification, $subjectType, $subjectId);
            if ($proposal instanceof ChannelActionProposal) {
                $message->forceFill([
                    'proposal_id' => $proposal->id,
                    'processing_status' => ChannelMessageProcessingStatusEnum::NeedsReview,
                    'processed_at' => now(),
                ])->save();
                $message->conversation?->forceFill([
                    'active_proposal_id' => $proposal->id,
                    'status' => ChannelConversationStatusEnum::NeedsReview,
                ])->save();

                return $message;
            }

            $message->forceFill([
                'processing_status' => ChannelMessageProcessingStatusEnum::NeedsReview,
                'processed_at' => now(),
            ])->save();

            return $message;
        } catch (\Throwable $exception) {
            $message->forceFill([
                'processing_status' => ChannelMessageProcessingStatusEnum::Failed,
                'error' => mb_substr($exception->getMessage(), 0, 2000),
                'processed_at' => now(),
            ])->save();

            return $message;
        }
    }

    /** @param array<string, mixed> $classification */
    private function canAutoArchive(array $classification, ?string $subjectId): bool
    {
        $enabled = config('notify.channel_inbox.auto_archive_certain_notes', false);
        $threshold = config('notify.channel_inbox.ai_confidence_threshold', 80);
        $confidence = is_numeric($classification['confidence'] ?? null)
            ? (int) $classification['confidence']
            : 0;

        return $enabled === true
            && ($classification['requires_approval'] ?? true) === false
            && $confidence >= (is_numeric($threshold) ? (int) $threshold : 80)
            && ($classification['intent'] ?? '') === 'work_order_note'
            && $subjectId !== null;
    }

    /** @param array<string, mixed> $classification */
    private function shouldIgnore(array $classification): bool
    {
        $action = is_array($classification['proposed_action'] ?? null)
            ? $classification['proposed_action']
            : [];

        return ($action['type'] ?? '') === 'ignore'
            && ($classification['requires_approval'] ?? false) === false;
    }

    /**
     * @param  array<string, mixed>  $classification
     */
    private function createApprovalProposal(
        ChannelMessage $message,
        array $classification,
        ?string $subjectType,
        ?string $subjectId,
    ): ?ChannelActionProposal {
        $action = is_array($classification['proposed_action'] ?? null)
            ? $classification['proposed_action']
            : [];
        $type = $this->stringOrNull($action['type'] ?? null);
        if ($type === null || $type === 'ignore') {
            return null;
        }

        $conversation = $message->conversation;
        if ($conversation === null) {
            return null;
        }

        // Dedup: una sola proposta pending viva per conversazione.
        if ($conversation->active_proposal_id !== null) {
            $active = ChannelActionProposal::query()->find($conversation->active_proposal_id);
            if ($active instanceof ChannelActionProposal && $active->isPending()) {
                return $active;
            }
        }

        $approverId = config('notify.channel_inbox.default_approval_user_id');
        $confidence = is_numeric($classification['confidence'] ?? null)
            ? max(0, min(100, (int) $classification['confidence']))
            : null;

        return ChannelActionProposal::query()->create([
            'conversation_id' => $conversation->id,
            'message_id' => $message->id,
            'channel' => $message->channel,
            'type' => $type,
            'status' => ChannelProposalStatusEnum::Pending,
            'summary' => $this->stringOrNull($classification['summary'] ?? null),
            'payload' => $action,
            'confidence' => $confidence,
            'approver_id' => is_scalar($approverId) && (string) $approverId !== ''
                ? (string) $approverId
                : null,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
        ]);
    }

    private function stringOrNull(mixed $value): ?string
    {
        if (is_int($value)) {
            return (string) $value;
        }
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        return trim($value);
    }
}
