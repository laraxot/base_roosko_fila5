<?php

declare(strict_types=1);

namespace Modules\Gdpr\Filament\Resources\ProfileResource\Pages;

use Modules\Gdpr\Filament\Resources\ProfileResource;
use Modules\User\Filament\Resources\BaseProfileResource\Pages\ListProfiles as UserListProfiles;

class ListProfiles extends UserListProfiles
{
    protected static string $resource = ProfileResource::class;

    /*
     * Qui NON si dichiarano gli hook di tabella. `XotBaseListRecords` dichiara
     * `getTableColumns`, `getTableActions`, `getTableFilters` e `getTableBulkActions`, tutti
     * `final` e tutti con `return []`: la tabella la costruisce `XotBaseResource::table()`
     * attraverso `getTableClass()`, cioe' la classe `*Table` della Resource.
     *
     * Prima del 2026-12-02 quei metodi non erano `final`, e un override qui non dava errore:
     * semplicemente non veniva mai letto. Le colonne scritte in questa pagina sono finite
     * nella classe `*Table`, dove vengono rese (#297).
     */
}
