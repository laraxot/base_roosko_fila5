<?php

declare(strict_types=1);

namespace Modules\Activity\Filament\Resources\SnapshotResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

use function Safe\json_encode;

/**
 * SnapshotInfolist Schema.
 */
class SnapshotInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<int|string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'id' => TextEntry::make('id'),
            // La tabella snapshots (spatie/laravel-event-sourcing) non ha model_type/model_id/created_by_type:
            // quelle voci restavano sempre vuote.
            'aggregate_uuid' => TextEntry::make('aggregate_uuid')
                ->copyable(),
            'aggregate_version' => TextEntry::make('aggregate_version'),
            'state' => TextEntry::make('state')
                ->formatStateUsing(static fn (mixed $state): string => is_string($state) ? $state : json_encode($state, JSON_PRETTY_PRINT)),
            'created_at' => TextEntry::make('created_at')
                ->dateTime(),
        ];
    }
}
