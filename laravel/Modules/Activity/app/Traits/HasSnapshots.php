<?php

declare(strict_types=1);

namespace Modules\Activity\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Activity\Models\Snapshot;

/**
 * The parent model's key identifies the Spatie aggregate.
 *
 * @phpstan-require-extends Model
 */
trait HasSnapshots
{
    /**
     * @return HasMany<Snapshot, $this>
     */
    public function snapshots(): HasMany
    {
        return $this->hasMany(Snapshot::class, 'aggregate_uuid');
    }
}
