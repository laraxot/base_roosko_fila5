<?php

declare(strict_types=1);

namespace Modules\User\Actions;

use Modules\User\Models\GuestAccessLink;

/**
 * Risolve il token del link cliente; con $consume marca l'uso
 * (accettazione preventivo / firma: una volta sola). Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot.
 */
final class ResolveGuestAccessLinkAction
{
    public function execute(string $plainToken, bool $consume = false): ?GuestAccessLink
    {
        $link = GuestAccessLink::query()
            ->where('token_hash', hash('sha256', $plainToken))
            ->first();

        if (! $link instanceof GuestAccessLink || ! $link->isUsable()) {
            return null;
        }

        if ($consume && $link->used_at === null) {
            $link->used_at = now();
            $link->save();
        }

        return $link;
    }
}
