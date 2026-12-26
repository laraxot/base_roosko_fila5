<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\JobResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Support\Enums\FontFamily;
use Illuminate\Support\Carbon;
use Modules\Job\Enums\QueuedJobStateEnum;
use Modules\Job\Filament\Resources\JobResource\Tables\JobsTable;
use Modules\Job\Models\Job;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

use function Safe\json_decode;
use function Safe\json_encode;

/**
 * Scheda di un job in coda: prima che job è e in che stato, poi il payload grezzo, chiuso.
 */
class JobInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<int|string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'summary' => Section::make('summary')
                ->heading(JobsTable::text('job::job_infolist.sections.summary'))
                ->columns(2)
                ->schema([
                    'job' => TextEntry::make('job')->state(static fn (Job $record): string => JobsTable::describe($record)['job'])->weight('medium'),
                    'target' => TextEntry::make('target')->state(static fn (Job $record): ?string => JobsTable::describe($record)['target'])->placeholder('—')->copyable(),
                    'state' => TextEntry::make('state')
                        ->state(static fn (Job $record): QueuedJobStateEnum => JobsTable::describe($record)['state'])
                        ->badge(),
                    'queue' => TextEntry::make('queue')->badge()->color('gray'),
                    'attempts' => TextEntry::make('attempts'),
                    'max_tries' => TextEntry::make('max_tries')->state(static fn (Job $record): ?int => JobsTable::describe($record)['max_tries'])->placeholder(JobsTable::text('job::job_infolist.worker_default')),
                    'timeout' => TextEntry::make('timeout')->state(static fn (Job $record): ?int => JobsTable::describe($record)['timeout'])->suffix(' s')->placeholder(JobsTable::text('job::job_infolist.worker_default')),
                    'created_at' => TextEntry::make('created_at')->state(static fn (Job $record): ?Carbon => JobsTable::timestamp($record, 'created_at'))->dateTime('d/m/Y H:i:s')->since(),
                    'available_at' => TextEntry::make('available_at')->state(static fn (Job $record): ?Carbon => JobsTable::timestamp($record, 'available_at'))->dateTime('d/m/Y H:i:s'),
                    'reserved_at' => TextEntry::make('reserved_at')->state(static fn (Job $record): ?Carbon => JobsTable::timestamp($record, 'reserved_at'))->dateTime('d/m/Y H:i:s')->placeholder('—'),
                ]),
            'technical' => Section::make('technical')
                ->heading(JobsTable::text('job::job_infolist.sections.technical'))
                ->collapsed()
                ->schema([
                    'id' => TextEntry::make('id'),
                    'payload' => TextEntry::make('payload')
                        ->state(static fn (Job $record): string => self::prettyPayload($record))
                        ->fontFamily(FontFamily::Mono)
                        ->size('xs')
                        ->extraAttributes(['class' => 'whitespace-pre-wrap break-all max-h-96 overflow-auto'])
                        ->columnSpanFull(),
                ]),
        ];
    }

    private static function prettyPayload(Job $record): string
    {
        $raw = $record->getAttributes()['payload'] ?? '';
        $raw = is_string($raw) ? $raw : '';
        try {
            return json_encode(json_decode($raw, true), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        } catch (\Throwable) {
            return $raw;
        }
    }
}
