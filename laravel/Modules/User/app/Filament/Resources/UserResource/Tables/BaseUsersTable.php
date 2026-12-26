<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\UserResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\TernaryFilter;
use Illuminate\Database\Eloquent\Builder;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\User\Actions\Auth\GetTwoFactorStatusAction;
use Modules\User\Enums\TwoFactorStatus;
use Modules\User\Filament\Resources\UserResource\Actions\VerifyEmailAction;
use Modules\User\Models\User;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

abstract class BaseUsersTable extends XotBaseResourceTable
{
    /**
     * @var class-string<User>
     */
    protected static string $model = User::class;

    /**
     * @return array<int|string, Action|ActionGroup>
     */
    #[\Override]
    public function getTableActions(): array
    {
        return [
            'verify_email' => VerifyEmailAction::make()->iconButton(),
            ...parent::getTableActions(),
        ];
    }

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->sortable(),
            'email' => TextColumn::make('email')->searchable()->sortable()->copyable(),
            'first_name' => TextColumn::make('first_name')->searchable()->sortable()->placeholder('—'),
            'last_name' => TextColumn::make('last_name')->searchable()->sortable()->placeholder('—'),
            'is_active' => IconColumn::make('is_active')->boolean()->sortable(),
            'email_verified_at' => TextColumn::make('email_verified_at')->dateTime()->sortable()->placeholder('—'),
            'is_otp' => IconColumn::make('is_otp')->boolean()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'two_factor' => IconColumn::make('two_factor')
                ->label(trans('user::two_factor.fields.status.label'))
                ->boolean()
                ->state(static fn (User $record): bool => app(GetTwoFactorStatusAction::class)->execute($record) === TwoFactorStatus::Enabled),
            'lang' => TextColumn::make('lang')->toggleable(isToggledHiddenByDefault: true),
            'current_team_id' => TextColumn::make('current_team_id')->toggleable(isToggledHiddenByDefault: true),
            'type' => TextColumn::make('type')->toggleable(isToggledHiddenByDefault: true),
            'state' => TextColumn::make('state')->searchable()->toggleable(isToggledHiddenByDefault: true),
            'password_expires_at' => TextColumn::make('password_expires_at')->dateTime()->sortable()->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
            'id' => IDColumn::make('id')->sortable()->copyable()->toggleable(isToggledHiddenByDefault: true),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->placeholder('—'),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, BaseFilter>
     */
    public function getTableFilters(): array
    {
        return [
            // Colonna dell'MFA nativo Filament (module_quaeris_fila5#117): `two_factor_secret`
            // e' il residuo dell'impianto Fortify mai attivo, leggerla dava sempre "nessuno".
            'two_factor' => TernaryFilter::make('app_authentication_secret')
                ->label(trans('user::two_factor.label'))
                ->trueLabel(trans('user::two_factor.filters.enabled'))
                ->falseLabel(trans('user::two_factor.filters.disabled'))
                ->queries(
                    true: static fn (Builder $query): Builder => $query->whereNotNull('app_authentication_secret'),
                    false: static fn (Builder $query): Builder => $query->whereNull('app_authentication_secret'),
                ),
        ];
    }
}
