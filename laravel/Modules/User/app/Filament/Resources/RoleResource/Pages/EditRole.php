<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\RoleResource\Pages;

use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Illuminate\Support\Arr;
use Modules\User\Filament\Resources\RoleResource;
use Modules\User\Filament\Resources\RoleResource\Schemas\RoleForm;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;

/**
 * Modifica ruolo: solo nome e guard.
 *
 * I permessi non si toccano da qui (laraxot/module_quaeris_fila5#104): il form
 * ({@see RoleForm}) non ha
 * campi permesso, quindi il vecchio `afterSave()` sincronizzava un insieme vuoto e
 * **azzerava i permessi del ruolo a ogni salvataggio**; e le chiavi form con `_`
 * diventavano nomi di permesso creati al volo con `firstOrCreate`, fuori dal catalogo
 * dichiarato. Le concessioni stanno nella matrice (`RoleMatrixSeeder`) e
 * nell'editor relazioni, riservato a super-admin/`user::admin` dalle policy.
 */
class EditRole extends XotBaseEditRecord
{
    protected static string $resource = RoleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            'view' => ViewAction::make(),
            'delete' => DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        /** @var array<string, mixed> $result */
        $result = Arr::only($data, ['name', 'guard_name']);

        return $result;
    }
}
