<?php

declare(strict_types=1);

namespace Modules\User\Datas;

use Modules\User\Models\GuestAccessLink;

/**
 * Il token in chiaro esiste solo qui, al momento della creazione:
 * va messo nel link inviato al cliente (Notify) e mai salvato.
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot.
 */
final readonly class GuestAccessLinkResult
{
    public function __construct(
        public GuestAccessLink $link,
        public string $plainToken,
    ) {}
}
