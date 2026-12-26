<?php

declare(strict_types=1);

namespace Modules\Notify\Contracts;

use Modules\Notify\Models\ChannelMessage;

/**
 * Classificatore AI di un messaggio in ingresso (WhatsApp/Email).
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: in iTER7 il classificatore
 * OpenAI era cablato nei moduli WhatsApp/Email; in Notify è un
 * contratto iniettabile e il default non chiama nessun provider.
 * Chiavi e modello AI stanno nella configurazione dell'ospite,
 * mai in questo repository.
 *
 * Il risultato atteso è un array con chiavi opzionali:
 * intent (string), summary (string), confidence (int 0-100),
 * requires_approval (bool), proposed_action (array con almeno
 * type e payload), subject_type/subject_id (timeline cliente o
 * commessa suggerita dalla classificazione).
 */
interface ChannelMessageClassifierContract
{
    /**
     * @param  array<string, mixed>  $context  Contesto risolto da
     *                                         ResolveChannelConversationContextAction.
     * @return array<string, mixed>
     */
    public function classify(ChannelMessage $message, array $context): array;
}
