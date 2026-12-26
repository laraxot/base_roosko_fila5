<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\AuthenticationLogResource\Pages;

use Filament\Schemas\Components\Component;
use Modules\User\Actions\Activity\LogAuthenticationLogAccessAction;
use Modules\User\Filament\Resources\AuthenticationLogResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseViewRecord;

class ViewAuthenticationLog extends XotBaseViewRecord
{
    protected static string $resource = AuthenticationLogResource::class;

    #[\Override]
    public function mount(int|string $record): void
    {
        parent::mount($record);

        // Lettura globale del super-admin: tracciata (REQ-27, #165).
        app(LogAuthenticationLogAccessAction::class)->executeCurrentUser('view');
    }

    /*
     * @return array<string, Component>
     */
}
