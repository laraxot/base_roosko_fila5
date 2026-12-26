<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\FailedJobResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Support\Enums\FontFamily;
use Modules\Job\Filament\Resources\FailedJobResource\Tables\FailedJobsTable;
use Modules\Job\Models\FailedJob;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

use function Safe\json_encode;

/**
 * Scheda del failed job (story Job 0030): prima la diagnosi in parole, poi i dati grezzi, chiusi.
 */
class FailedJobInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        $info = static fn (FailedJob $record): array => FailedJobsTable::describe($record);

        return [
            'diagnosis' => Section::make('diagnosis')
                ->heading(__('job::failed_job_infolist.sections.diagnosis'))
                ->columns(2)
                ->schema([
                    'job' => TextEntry::make('job')->state(static fn (FailedJob $record): string => $info($record)['job'])->weight('medium'),
                    'failed_at' => TextEntry::make('failed_at')->dateTime('d/m/Y H:i:s')->since(),
                    'subject' => TextEntry::make('subject')->state(static fn (FailedJob $record): ?string => $info($record)['subject'])->placeholder('—'),
                    'target' => TextEntry::make('target')->state(static fn (FailedJob $record): ?string => $info($record)['target'])->placeholder('—')->copyable(),
                    'exception_class' => TextEntry::make('exception_class')->state(static fn (FailedJob $record): string => $info($record)['exception'])->badge()->color('danger'),
                    'location' => TextEntry::make('location')->state(static fn (FailedJob $record): ?string => $info($record)['location'])->fontFamily(FontFamily::Mono)->placeholder('—'),
                    'message' => TextEntry::make('message')->state(static fn (FailedJob $record): string => $info($record)['message'])->columnSpanFull(),
                    'hint' => TextEntry::make('hint')
                        ->state(static fn (FailedJob $record): ?string => FailedJobsTable::hintText($record))
                        ->placeholder(__('job::failed_job_infolist.no_hint'))
                        ->color('warning')
                        ->columnSpanFull(),
                    'frames' => TextEntry::make('frames')
                        ->state(static fn (FailedJob $record): array => $info($record)['frames'])
                        ->listWithLineBreaks()
                        ->fontFamily(FontFamily::Mono)
                        ->placeholder(__('job::failed_job_infolist.only_framework_frames'))
                        ->columnSpanFull(),
                ]),
            'technical' => Section::make('technical')
                ->heading(__('job::failed_job_infolist.sections.technical'))
                ->collapsed()
                ->columns(3)
                ->schema([
                    'connection' => TextEntry::make('connection'),
                    'queue' => TextEntry::make('queue'),
                    'uuid' => TextEntry::make('uuid')->copyable()->placeholder('—'),
                    'exception' => TextEntry::make('exception')
                        ->fontFamily(FontFamily::Mono)
                        ->size('xs')
                        ->formatStateUsing(static fn (?string $state): string => e((string) $state))
                        ->html()
                        ->extraAttributes(['class' => 'whitespace-pre-wrap break-all max-h-96 overflow-auto'])
                        ->columnSpanFull(),
                    'payload' => TextEntry::make('payload')
                        ->state(static fn (FailedJob $record): string => json_encode($record->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE))
                        ->fontFamily(FontFamily::Mono)
                        ->size('xs')
                        ->extraAttributes(['class' => 'whitespace-pre-wrap break-all max-h-96 overflow-auto'])
                        ->columnSpanFull(),
                ]),
        ];
    }
}
