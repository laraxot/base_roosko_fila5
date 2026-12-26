<?php

declare(strict_types=1);
/**
 * @see https://github.com/mooxphp/jobs/blob/main/src/resources/JobsWaitingResource.php
 */

namespace Modules\Job\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Job\Filament\Resources\JobsWaitingResource\Pages\ListJobsWaitings;
use Modules\Job\Filament\Resources\JobsWaitingResource\Widgets\JobsWaitingOverview;
use Modules\Job\Models\JobsWaiting;
use Modules\Xot\Actions\User\GetUserIdsVisibleToViewerAction;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Override;

class JobsWaitingResource extends XotBaseResource
{
    protected static ?string $model = JobsWaiting::class;

    protected static bool $shouldRegisterNavigation = true;

    /**
     * I job senza proprietario sono visibili solo al super-admin.
     *
     * @return Builder<Model>
     */
    #[Override]
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->whereNull('reserved_at');

        return app(GetUserIdsVisibleToViewerAction::class)->execute() === null
            ? $query
            : $query->whereRaw('1 = 0');
    }

    /**
     * Solo l'elenco: le righe della coda le scrive `dispatch()`, non una persona (stessa ragione di ADR 0002 per JobResource).
     */
    #[Override]
    public static function getPages(): array
    {
        return [
            'index' => ListJobsWaitings::route('/'),
        ];
    }

    #[Override]
    public static function getWidgets(): array
    {
        return [
            JobsWaitingOverview::class,
        ];
    }
}
