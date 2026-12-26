<?php

declare(strict_types=1);

namespace Modules\Activity\Actions\Query;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use InvalidArgumentException;
use Modules\Activity\Models\Activity;
use Spatie\QueueableAction\QueueableAction;

/**
 * Get the most recent activities.
 *
 * @see docs/contracts/get-recent-activities-action.md
 *
 * @contract docs/contracts/get-recent-activities-action.md
 */
class GetRecentActivitiesAction
{
    use QueueableAction;

    /**
     * @return EloquentCollection<int, Activity>
     */
    public function execute(int $limit = 50): EloquentCollection
    {
        if ($limit <= 0) {
            throw new InvalidArgumentException('Limit must be positive');
        }

        $query = Activity::typedQuery()
            ->with(['causer', 'subject'])
            ->latest()
            ->limit($limit);

        return Activity::typedGet($query);
    }
}
