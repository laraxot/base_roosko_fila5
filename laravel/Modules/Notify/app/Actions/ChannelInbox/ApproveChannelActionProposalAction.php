<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\ChannelInbox;

use InvalidArgumentException;
use Modules\Notify\Enums\ChannelConversationStatusEnum;
use Modules\Notify\Enums\ChannelMessageProcessingStatusEnum;
use Modules\Notify\Enums\ChannelProposalStatusEnum;
use Modules\Notify\Events\ChannelActionProposalApproved;
use Modules\Notify\Models\ChannelActionProposal;
use Spatie\QueueableAction\QueueableAction;

/**
 * Approvazione umana di una proposta AI: checkpoint sulla
 * conversazione (approved_up_to_message_id), sblocco dedup ed
 * evento per il modulo proprietario che esegue davvero
 * (crea cliente/commessa, archivia nota, ...).
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: in iTER7 l'esecuzione
 * (OrganizeWhatsAppRequestAction) creava cliente/commessa dentro
 * il canale; qui Notify approva ed emette, Customer/WorkOrder
 * eseguono. Il pattern organizzativo resta documentato in
 * docs/channel-inbox-whatsapp-email.md.
 */
class ApproveChannelActionProposalAction
{
    use QueueableAction;

    public function execute(ChannelActionProposal $proposal, string $approvedBy): ChannelActionProposal
    {
        if (! $proposal->isPending()) {
            throw new InvalidArgumentException('Solo una proposta da approvare può essere approvata.');
        }

        $proposal->forceFill([
            'status' => ChannelProposalStatusEnum::Approved,
            'approved_by' => $approvedBy,
            'approved_at' => now(),
        ])->save();

        $conversation = $proposal->conversation;
        if ($conversation !== null) {
            $conversation->forceFill([
                'active_proposal_id' => null,
                'approved_up_to_message_id' => $proposal->message_id
                    ?? $conversation->approved_up_to_message_id,
                'status' => ChannelConversationStatusEnum::Processed,
            ])->save();
        }

        $message = $proposal->message;
        if ($message !== null) {
            $message->forceFill([
                'processing_status' => ChannelMessageProcessingStatusEnum::Processed,
                'processed_at' => now(),
            ])->save();
        }

        event(new ChannelActionProposalApproved($proposal));

        return $proposal;
    }
}
