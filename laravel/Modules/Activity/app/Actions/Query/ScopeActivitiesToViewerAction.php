<?php

declare(strict_types=1);

namespace Modules\Activity\Actions\Query;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Actions\User\GetUserIdsVisibleToViewerAction;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
use Spatie\QueueableAction\QueueableAction;

final class ScopeActivitiesToViewerAction
{
    use QueueableAction;

    /**
     * @template T of Model
     *
     * @param  Builder<T>  $query
     * @return Builder<T>
     */
    public function execute(Builder $query, ?Authenticatable $viewer): Builder
    {
        $ids = $viewer instanceof UserContract ? app(GetUserIdsVisibleToViewerAction::class)->execute($viewer) : [];
        if ($ids === []) {
            return $query->whereRaw('1 = 0');
        }

        if ($ids === null) {
            return $query;
        }

        return $query->where(static function (Builder $scope) use ($ids): void {
            $scope->where('causer_type', XotData::make()->getUserClass())
                ->whereIn('causer_id', $ids)
                ->orWhereIn('created_by', $ids);
        });
    }
}
