<?php

declare(strict_types=1);

namespace Modules\User\Actions\Login;

use DateTimeInterface;
use Laravel\Pulse\Facades\Pulse;

/**
 * @see docs/contracts/registro-accessi.md
 *
 * @contract docs/contracts/registro-accessi.md
 */
class RecordLoginPulseAction
{
    public function execute(DateTimeInterface $loginAt): void
    {
        Pulse::record(
            type: 'user_login',
            key: 'all',
            timestamp: $loginAt,
        )
            ->count()
            ->onlyBuckets();
    }
}
