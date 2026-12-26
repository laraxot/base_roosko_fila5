<?php

declare(strict_types=1);

namespace Modules\Activity\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Activity\Models\StoredEvent;

/**
 * The parent model's key identifies the Spatie aggregate.
 *
 * @phpstan-require-extends Model
 */
trait HasEvents
{
    use HasSnapshots;

    /**
     * @return HasMany<StoredEvent, $this>
     */
    public function storedEvents(): HasMany
    {
        return $this->hasMany(StoredEvent::class, 'aggregate_uuid');
    }
}
