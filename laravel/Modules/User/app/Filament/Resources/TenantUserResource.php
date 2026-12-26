<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Modules\User\Models\TenantUser;
use Modules\Xot\Actions\User\ScopeRecordsToViewerAction;
use Modules\Xot\Filament\Resources\XotBaseResource;

/**
 * Class TenantUserResource.
 */
final class TenantUserResource extends XotBaseResource
{
    protected static ?string $model = TenantUser::class;

    #[\Override]
    /**
     * Configure the model query.
     */
    public static function getEloquentQuery(): Builder
    {
        return app(ScopeRecordsToViewerAction::class)->execute(parent::getEloquentQuery(), userIdColumns: ['user_id'])->with(['tenant', 'user']);
    }
}
