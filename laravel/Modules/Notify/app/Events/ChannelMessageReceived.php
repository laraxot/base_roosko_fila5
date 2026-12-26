<?php

declare(strict_types=1);

namespace Modules\Notify\Events;

use Modules\Notify\Models\ChannelMessage;

/**
 * Messaggio di canale ricevuto e salvato in inbox. I moduli di dominio possono agganciarlo alla timeline cliente/commessa.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot.
 */
class ChannelMessageReceived
{
    public function __construct(public readonly ChannelMessage $message) {}
}
