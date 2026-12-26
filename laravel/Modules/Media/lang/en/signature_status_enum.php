<?php

declare(strict_types=1);

return [
    'values' => [
        'pending' => ['label' => 'Awaiting signature', 'color' => 'warning', 'icon' => 'heroicon-o-pencil-square', 'description' => 'Document sent, signature not yet received.'],
        'signed' => ['label' => 'Signed', 'color' => 'success', 'icon' => 'heroicon-o-check-badge', 'description' => 'Name, date and hash recorded. Light signature, not qualified.'],
        'declined' => ['label' => 'Signature declined', 'color' => 'danger', 'icon' => 'heroicon-o-x-circle', 'description' => 'Customer declined to sign.'],
        'expired' => ['label' => 'Link expired', 'color' => 'gray', 'icon' => 'heroicon-o-clock', 'description' => 'Signing window ended: resend the link.'],
        'revoked' => ['label' => 'Revoked', 'color' => 'danger', 'icon' => 'heroicon-o-no-symbol', 'description' => 'Signature revoked by the company with a reason.'],
    ],
];
