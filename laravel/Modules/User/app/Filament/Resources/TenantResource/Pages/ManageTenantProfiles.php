<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\TenantResource\Pages;

use Filament\Actions\Action;
use Filament\Actions\AttachAction;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Modules\User\Filament\Resources\TenantResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseManageRelatedRecords;

class ManageTenantProfiles extends XotBaseManageRelatedRecords
{
    protected static string $resource = TenantResource::class;

    protected static string $relationship = 'profiles';

    protected static string $recordTitleAttribute = 'email';

    /**
     * @return array<string, Component>
     */
    #[\Override]
    public function getFormSchema(): array
    {
        return [
            'first_name' => TextInput::make('first_name')->maxLength(255),
            'last_name' => TextInput::make('last_name')->maxLength(255),
            'email' => TextInput::make('email')->email()->required()->maxLength(255),
            'phone' => TextInput::make('phone')->tel()->maxLength(255),
        ];
    }

    /**
     * @return array<string, Column>
     */
    #[\Override]
    public function getTableColumns(): array
    {
        return [
            'email' => TextColumn::make('email')->searchable()->sortable(),
            'first_name' => TextColumn::make('first_name')->searchable()->sortable(),
            'last_name' => TextColumn::make('last_name')->searchable()->sortable(),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->toggleable(),
        ];
    }

    /**
     * @return array<string, Action>
     */
    #[\Override]
    public function getTableHeaderActions(): array
    {
        return [
            'create' => CreateAction::make(),
            'attach' => AttachAction::make()->preloadRecordSelect(),
        ];
    }
}
