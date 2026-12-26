<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\ChannelInbox;

use InvalidArgumentException;
use Modules\Notify\Enums\ChannelConversationStatusEnum;
use Modules\Notify\Enums\ChannelMessageProcessingStatusEnum;
use Modules\Notify\Enums\ChannelProposalStatusEnum;
use Modules\Notify\Events\ChannelActionProposalRejected;
use Modules\Notify\Models\ChannelActionProposal;
use Spatie\QueueableAction\QueueableAction;

/**
 * Rifiuto umano di una proposta AI: nessuna scrittura di dominio,
 * dedup sbloccato per la prossima proposta.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot.
 */
class RejectChannelActionProposalAction
{
    use QueueableAction;

    public function execute(ChannelActionProposal $proposal, string $rejectedBy): ChannelActionProposal
    {
        if (! $proposal->isPending()) {
            throw new InvalidArgumentException('Solo una proposta da approvare può essere rifiutata.');
        }

        $proposal->forceFill([
            'status' => ChannelProposalStatusEnum::Rejected,
            'approved_by' => $rejectedBy,
            'rejected_at' => now(),
        ])->save();

        $conversation = $proposal->conversation;
        if ($conversation !== null) {
            $conversation->forceFill([
                'active_proposal_id' => null,
                'status' => ChannelConversationStatusEnum::Open,
            ])->save();
        }

        $message = $proposal->message;
        if ($message !== null) {
            $message->forceFill([
                'processing_status' => ChannelMessageProcessingStatusEnum::Processed,
                'processed_at' => now(),
            ])->save();
        }

        event(new ChannelActionProposalRejected($proposal));

        return $proposal;
    }
}
