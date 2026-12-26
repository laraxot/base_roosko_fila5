<?php

declare(strict_types=1);
/**
 * --.
 */

namespace Modules\User\Filament\Resources\TenantResource\Pages;

use Filament\Actions\EditAction;
use Modules\User\Filament\Resources\TenantResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseViewRecord;

class ViewTenant extends XotBaseViewRecord
{
    protected static string $resource = TenantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            'edit' => EditAction::make(),
        ];
    }
}
