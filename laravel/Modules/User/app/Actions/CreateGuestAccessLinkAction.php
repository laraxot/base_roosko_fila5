<?php

declare(strict_types=1);

namespace Modules\User\Actions;

use Illuminate\Support\Str;
use Modules\User\Datas\GuestAccessLinkResult;
use Modules\User\Enums\GuestAccessPurposeEnum;
use Modules\User\Models\GuestAccessLink;

/** Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot. */
final class CreateGuestAccessLinkAction
{
    public function execute(
        int $customerId,
        GuestAccessPurposeEnum $purpose,
        ?int $tenantId = null,
        ?string $subjectType = null,
        ?int $subjectId = null,
        int $validDays = 30,
    ): GuestAccessLinkResult {
        $plainToken = Str::random(64);

        $link = GuestAccessLink::query()->create([
            'tenant_id' => $tenantId,
            'customer_id' => $customerId,
            'purpose' => $purpose,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => now()->addDays(max(1, $validDays)),
        ]);

        return new GuestAccessLinkResult($link, $plainToken);
    }
}
