<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\SsoProviderResource\Tables;

use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Modules\User\Filament\Resources\SsoProviderResource;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

/**
 * Classe della Resource SSO in radice, ritirata (module_quaeris_fila5#121).
 *
 * Punta alla Resource in radice e non a quella del cluster Socialite: cosi' il controllo d'accesso
 * (`getResource()::canAccess()`) resta quello della Resource ritirata e le route in radice rispondono 403.
 * Il riferimento sta nel corpo di una classe deprecata, quindi non conta come uso di classe deprecata.
 *
 * @deprecated usare le classi sotto `Modules\User\Filament\Clusters\Socialite\Resources\SsoProviderResource`
 */
class SsoProvidersTable extends XotBaseResourceTable
{
    protected static ?string $resource = SsoProviderResource::class;

    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->sortable()->wrap(),
            'display_name' => TextColumn::make('display_name')->searchable()->sortable()->wrap(),
            'type' => TextColumn::make('type')->searchable()->sortable(),
            'is_active' => IconColumn::make('is_active')->boolean()->sortable(),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable(),
        ];
    }

    public function getTableFilters(): array
    {
        return [
            'type' => SelectFilter::make('type')->options(['saml' => 'SAML', 'oidc' => 'OIDC', 'oauth' => 'OAuth']),
            'is_active' => SelectFilter::make('is_active')->options([true => 'Active', false => 'Inactive']),
        ];
    }
}
