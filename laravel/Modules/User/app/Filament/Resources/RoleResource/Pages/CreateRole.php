<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\RoleResource\Pages;

use Illuminate\Support\Arr;
use Modules\User\Filament\Resources\RoleResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;

/**
 * Creazione ruolo: nasce senza permessi (minimo privilegio,
 * laraxot/module_quaeris_fila5#104). Le concessioni si dichiarano nella matrice
 * (`RoleMatrixSeeder`), non da chiavi form trasformate in permessi creati al volo.
 */
class CreateRole extends XotBaseCreateRecord
{
    protected static string $resource = RoleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        /** @var array<string, mixed> $res */
        $res = Arr::only($data, ['name', 'guard_name', 'team_id']);
        if (! isset($res['team_id'])) {
            $res['team_id'] = null;
        }

        return $res;
    }
}
