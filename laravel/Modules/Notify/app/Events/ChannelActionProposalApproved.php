<?php

declare(strict_types=1);

namespace Modules\Notify\Events;

use Modules\Notify\Models\ChannelActionProposal;

/**
 * Proposta AI approvata da una persona. Il modulo proprietario (Customer/WorkOrder/Billing) esegue e marca la proposta executed/failed.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot.
 */
class ChannelActionProposalApproved
{
    public function __construct(public readonly ChannelActionProposal $proposal) {}
}
