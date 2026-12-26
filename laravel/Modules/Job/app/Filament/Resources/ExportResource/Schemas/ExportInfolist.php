<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\ExportResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Filament\Support\Enums\FontFamily;
use Modules\Job\Filament\Resources\ImportResource\Schemas\ImportInfolist;

/**
 * Scheda dell'esportazione: stesso riepilogo delle importazioni, poi esportatore e disco.
 */
class ExportInfolist extends ImportInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return $this->runSchema('exports', 'export_infolist', [
            'exporter' => TextEntry::make('exporter')->fontFamily(FontFamily::Mono)->copyable(),
            'file_disk' => TextEntry::make('file_disk'),
        ]);
    }
}
