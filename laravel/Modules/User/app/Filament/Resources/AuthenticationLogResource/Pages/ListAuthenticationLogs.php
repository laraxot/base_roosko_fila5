<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\AuthenticationLogResource\Pages;

use Filament\Actions\Action;
use Modules\User\Actions\Activity\LogAuthenticationLogAccessAction;
use Modules\User\Filament\Resources\AuthenticationLogResource;
/**
 * Class ListAuthenticationLogs.
 */
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

class ListAuthenticationLogs extends XotBaseListRecords
{
    protected static string $resource = AuthenticationLogResource::class;

    #[\Override]
    public function mount(): void
    {
        parent::mount();

        // Lettura globale del super-admin: tracciata (REQ-27, #165).
        app(LogAuthenticationLogAccessAction::class)->executeCurrentUser('list');
    }

    /**
     * @return array<string, Action>
     */
    #[\Override]
    protected function getHeaderActions(): array
    {
        return [
            // Authentication logs are typically system-generated, so no create action
            // 'create' => CreateAction::make(),
        ];
    }
}
