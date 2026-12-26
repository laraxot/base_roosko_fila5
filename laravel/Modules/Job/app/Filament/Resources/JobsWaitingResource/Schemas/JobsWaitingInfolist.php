<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\JobsWaitingResource\Schemas;

use Modules\Job\Filament\Resources\JobResource\Schemas\JobInfolist;

/**
 * Stessa scheda di un job in coda (`JobsWaiting` estende `Job`, stessa tabella `jobs`).
 */
class JobsWaitingInfolist extends JobInfolist
{
    // ...
}
