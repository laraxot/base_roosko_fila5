<?php

declare(strict_types=1);
/**
 * @see https://github.com/savannabits/filament-tenancy-starter/blob/main/app/Filament/resources/TenantResource.php
 */

namespace Modules\User\Filament\Resources;

use Filament\Navigation\NavigationItem;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Resources\Pages\Page;
use Filament\Resources\RelationManagers\RelationGroup;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Resources\RelationManagers\RelationManagerConfiguration;
use Illuminate\Database\Eloquent\Model;
use Modules\User\Filament\Resources\TenantResource\Pages\CreateTenant;
use Modules\User\Filament\Resources\TenantResource\Pages\EditTenant;
use Modules\User\Filament\Resources\TenantResource\Pages\ListTenants;
use Modules\User\Filament\Resources\TenantResource\Pages\ManageTenantProfiles;
use Modules\User\Filament\Resources\TenantResource\Pages\ManageTenantUsers;
use Modules\User\Filament\Resources\TenantResource\Pages\ViewTenant;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Filament\Resources\XotBaseResource;

class TenantResource extends XotBaseResource
{
    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;

    /**
     * Get the model class name for this resource.
     *
     * @return class-string<Model>
     */
    #[\Override]
    public static function getModel(): string
    {
        $xot = XotData::make();

        return $xot->getTenantClass();
    }

    /**
     * Utenti e profili hanno una pagina dedicata nella sub-navigation; qui restano
     * i relation manager dichiarati dalla resource del tenant concreto del progetto
     * (es. CustomerResource di Quaeris → surveyPdfs), cosi' la scheda tenant mostra
     * le relazioni di dominio senza accoppiare il modulo User al progetto.
     *
     * @return array<class-string<RelationManager>|RelationGroup|RelationManagerConfiguration>
     */
    #[\Override]
    public static function getRelations(): array
    {
        try {
            $tenantResource = XotData::make()->getTenantResourceClass();
        } catch (\InvalidArgumentException) {
            return [];
        }

        if ($tenantResource === static::class || ! is_subclass_of($tenantResource, XotBaseResource::class)) {
            return [];
        }

        return $tenantResource::getRelations();
    }

    /**
     * @return array<int, NavigationItem>
     */
    #[\Override]
    public static function getRecordSubNavigation(Page $page): array
    {
        $items = $page->generateNavigationItems([
            ViewTenant::class,
            EditTenant::class,
            ManageTenantUsers::class,
            ManageTenantProfiles::class,
        ]);

        return array_values($items);
    }

    #[\Override]
    public static function getPages(): array
    {
        return [
            'index' => ListTenants::route('/'),
            'create' => CreateTenant::route('/create'),
            'view' => ViewTenant::route('/{record}'),
            'edit' => EditTenant::route('/{record}/edit'),
            'users' => ManageTenantUsers::route('/{record}/users'),
            'profiles' => ManageTenantProfiles::route('/{record}/profiles'),
        ];
    }
}
