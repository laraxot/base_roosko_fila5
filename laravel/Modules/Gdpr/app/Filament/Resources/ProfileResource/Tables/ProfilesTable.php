<?php

declare(strict_types=1);

namespace Modules\Gdpr\Filament\Resources\ProfileResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

class ProfilesTable extends XotBaseResourceTable
{
    /**
     * @return array<int|string, Column>
     */
    public function getTableColumns(): array
    {
        /*
         * @return array<int|string, \Filament\Tables\Columns\Column>
         */
        return [
            'id' => IDColumn::make('id')->searchable()->sortable(),
            'type' => TextColumn::make('type')
                ->label(__('gdpr::profiles.fields.type.label'))
                ->searchable()
                ->sortable(),

            'first_name' => TextColumn::make('first_name')
                ->label(__('gdpr::profiles.fields.first_name.label'))
                ->searchable()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
            'last_name' => TextColumn::make('last_name')
                ->label(__('gdpr::profiles.fields.last_name.label'))
                ->searchable()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),

            // `full_name` e' un attributo calcolato (`IsProfileTrait::getFullNameAttribute()`),
            // non una colonna: non e' ordinabile in SQL e la ricerca non la trova. Ricade sul
            // nome dell'utente collegato quando il profilo non ha nome proprio, e restituisce
            // `null` se la relazione `user` e' assente. L'eager loading c'e' gia'
            // (`BaseProfile::$with = ['user']`), quindi non introduce una query per riga.
            'full_name' => TextColumn::make('full_name')
                ->label(__('gdpr::profiles.fields.full_name.label'))
                ->placeholder('—')
                ->toggleable(isToggledHiddenByDefault: true),

            'email' => TextColumn::make('email')
                ->label(__('gdpr::profiles.fields.email.label'))
                ->searchable()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),

            'is_active' => IconColumn::make('is_active')
                ->label(__('gdpr::profiles.fields.is_active.label'))
                ->boolean(),
            'user_id' => TextColumn::make('user_id')
                ->label(__('gdpr::profiles.fields.user_id.label'))
                ->searchable(),

            'created_at' => TextColumn::make('created_at')
                ->label(__('gdpr::profiles.fields.created_at.label'))
                ->dateTime()
                ->sortable(),
            'updated_at' => TextColumn::make('updated_at')
                ->label(__('gdpr::profiles.fields.updated_at.label'))
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),

            'created_by' => TextColumn::make('created_by')
                ->label(__('gdpr::profiles.fields.created_by.label'))
                ->searchable()
                ->toggleable(isToggledHiddenByDefault: true),
            'updated_by' => TextColumn::make('updated_by')
                ->label(__('gdpr::profiles.fields.updated_by.label'))
                ->searchable()
                ->toggleable(isToggledHiddenByDefault: true),
            'deleted_by' => TextColumn::make('deleted_by')
                ->label(__('gdpr::profiles.fields.deleted_by.label'))
                ->searchable()
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }
}
