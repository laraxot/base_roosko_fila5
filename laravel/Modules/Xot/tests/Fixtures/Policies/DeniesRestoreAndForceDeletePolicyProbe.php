<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Fixtures\Policies;

use Modules\Xot\Models\Policies\Concerns\DeniesRestoreAndForceDelete;
use Modules\Xot\Models\Policies\Concerns\RequiresOperationalPermissions;
use Modules\Xot\Models\Policies\XotBasePolicy;

/**
 * Policy minima per provare `DeniesRestoreAndForceDelete` senza dipendere da un modulo di progetto.
 */
final class DeniesRestoreAndForceDeletePolicyProbe extends XotBasePolicy
{
    use DeniesRestoreAndForceDelete;
    use RequiresOperationalPermissions;
}
