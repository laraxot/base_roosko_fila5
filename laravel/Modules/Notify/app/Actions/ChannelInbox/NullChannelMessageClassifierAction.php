<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\ChannelInbox;

use Modules\Notify\Contracts\ChannelMessageClassifierContract;
use Modules\Notify\Models\ChannelMessage;

/**
 * Classificatore di default: nessuna chiamata AI, nessuna proposta
 * automatica. Il messaggio resta da controllare a mano finché
 * l'ospite non lega un classificatore vero (modulo AI / provider)
 * a ChannelMessageClassifierContract.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: in iTER7 OpenAI era
 * cablato con chiave in settings; qui chiavi e modello stanno
 * nell'ospite e Notify non dipende da un provider AI.
 */
class NullChannelMessageClassifierAction implements ChannelMessageClassifierContract
{
    /**
     * @param  array<string, mixed>  $context
     * @return array<string, mixed>
     */
    public function classify(ChannelMessage $message, array $context): array
    {
        return [
            'intent' => 'unknown',
            'summary' => '',
            'confidence' => 0,
            'requires_approval' => true,
            'proposed_action' => null,
        ];
    }
}
