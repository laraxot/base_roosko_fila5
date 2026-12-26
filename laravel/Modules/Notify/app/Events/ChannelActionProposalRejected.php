<?php

declare(strict_types=1);

namespace Modules\Notify\Events;

use Modules\Notify\Models\ChannelActionProposal;

/**
 * Proposta AI rifiutata da una persona: nessuna scrittura di dominio.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot.
 */
class ChannelActionProposalRejected
{
    public function __construct(public readonly ChannelActionProposal $proposal) {}
}
