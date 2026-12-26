<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotificationResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

class NotificationInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        // Solo le colonne della tabella `notifications`: messaggio, canali e stato sono dentro `data`
        return [
            'id' => TextEntry::make('id'),
            'type' => TextEntry::make('type'),
            'notifiable_type' => TextEntry::make('notifiable_type'),
            'notifiable_id' => TextEntry::make('notifiable_id'),
            'data' => TextEntry::make('data')
                ->limit(120),
            'read_at' => TextEntry::make('read_at')
                ->dateTime(),
            'created_at' => TextEntry::make('created_at')
                ->dateTime(),
            'updated_at' => TextEntry::make('updated_at')
                ->dateTime(),
        ];
    }
}
