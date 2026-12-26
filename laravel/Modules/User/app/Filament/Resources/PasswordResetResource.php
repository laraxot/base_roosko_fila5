<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Modules\User\Filament\Resources\PasswordResetResource\Pages\ListPasswordResets;
use Modules\User\Filament\Resources\PasswordResetResource\Pages\ViewPasswordReset;
use Modules\User\Models\PasswordReset; // Added
use Modules\Xot\Actions\User\ScopeRecordsToViewerAction;
use Modules\Xot\Filament\Resources\XotBaseResource;

class PasswordResetResource extends XotBaseResource
{
    protected static ?string $model = PasswordReset::class;

    public static function getPages(): array
    {
        return [
            'index' => ListPasswordResets::route('/'),
            'view' => ViewPasswordReset::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return app(ScopeRecordsToViewerAction::class)->execute(parent::getEloquentQuery(), relatedOwner: ['foreign_key' => 'email', 'table' => 'users', 'key' => 'email', 'owner_column' => 'id', 'owner' => 'user']);
    }
}
