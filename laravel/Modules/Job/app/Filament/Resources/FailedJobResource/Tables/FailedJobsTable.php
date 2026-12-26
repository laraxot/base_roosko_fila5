<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\FailedJobResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Artisan;
use Modules\Job\Actions\DescribeFailedJobAction;
use Modules\Job\Models\FailedJob;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

/**
 * Failed job leggibili (story Job 0030): quando, che job e per chi, che errore e cosa fare.
 * Payload ed eccezione grezzi restano nella scheda, sezione «Dettagli tecnici».
 */
class FailedJobsTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'failed_at' => TextColumn::make('failed_at')
                ->since()
                ->dateTimeTooltip('d/m/Y H:i:s')
                ->sortable(),
            'job' => TextColumn::make('job')
                ->state(static fn (FailedJob $record): string => self::describe($record)['job'])
                ->description(static fn (FailedJob $record): ?string => self::targetLine($record))
                ->weight('medium')
                ->searchable(query: static fn (Builder $query, string $search): Builder => $query->where('payload', 'like', '%'.$search.'%')),
            'error' => TextColumn::make('error')
                ->state(static fn (FailedJob $record): string => self::describe($record)['message'])
                ->description(static fn (FailedJob $record): ?string => self::hintText($record))
                ->wrap()
                ->limit(180)
                ->tooltip(static fn (FailedJob $record): string => self::describe($record)['message'])
                ->searchable(query: static fn (Builder $query, string $search): Builder => $query->where('exception', 'like', '%'.$search.'%')),
            'exception_class' => TextColumn::make('exception_class')
                ->state(static fn (FailedJob $record): string => self::describe($record)['exception'])
                ->badge()
                ->color('danger')
                ->visibleFrom('md'),
            'queue' => TextColumn::make('queue')->toggleable(isToggledHiddenByDefault: true),
            'connection' => TextColumn::make('connection')->toggleable(isToggledHiddenByDefault: true),
            'uuid' => TextColumn::make('uuid')->copyable()->toggleable(isToggledHiddenByDefault: true),
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<int|string, Action|ActionGroup>
     */
    public function getTableActions(): array
    {
        return [
            'retry' => Action::make('retry')
                ->icon('heroicon-o-arrow-path')
                ->iconButton()
                ->tooltip(__('job::failed_jobs.actions.retry.tooltip'))
                ->requiresConfirmation()
                ->modalDescription(__('job::failed_jobs.actions.retry.confirm'))
                ->hidden(static fn (FailedJob $record): bool => blank($record->uuid))
                ->action(static function (FailedJob $record): void {
                    Artisan::call('queue:retry', ['id' => [$record->uuid]]);
                    Notification::make()->success()->title(__('job::failed_jobs.actions.retry.done'))->send();
                }),
            ...parent::getTableActions(),
        ];
    }

    /**
     * @return array<string, Action>
     */
    public function getTableHeaderActions(): array
    {
        return [
            'retry_all' => Action::make('retry_all')
                ->icon('heroicon-o-arrow-path')
                ->requiresConfirmation()
                ->modalDescription(__('job::failed_jobs.actions.retry_all.confirm'))
                ->action(static function (): void {
                    Artisan::call('queue:retry', ['id' => ['all']]);
                    Notification::make()->success()->title(__('job::failed_jobs.actions.retry_all.done'))->send();
                }),
            'delete_all' => Action::make('delete_all')
                ->icon('heroicon-o-trash')
                ->requiresConfirmation()
                ->modalDescription(__('job::failed_jobs.actions.delete_all.confirm'))
                ->color('danger')
                ->action(static function (): void {
                    FailedJob::query()->truncate();
                    Notification::make()->success()->title(__('job::failed_jobs.actions.delete_all.done'))->send();
                }),
        ];
    }

    /**
     * @return array{job: string, target: string|null, subject: string|null, exception: string, message: string, location: string|null, frames: list<string>, hint: string|null}
     */
    public static function describe(FailedJob $record): array
    {
        /** @var array<string, array{job: string, target: string|null, subject: string|null, exception: string, message: string, location: string|null, frames: list<string>, hint: string|null}> $cache */
        static $cache = [];
        $key = is_scalar($record->getKey()) ? (string) $record->getKey() : spl_object_hash($record);

        return $cache[$key] ??= app(DescribeFailedJobAction::class)->execute($record);
    }

    private static function targetLine(FailedJob $record): ?string
    {
        $info = self::describe($record);
        $parts = array_filter([$info['subject'] !== null ? '«'.$info['subject'].'»' : null, $info['target']]);

        return $parts === [] ? null : implode(' → ', $parts);
    }

    public static function hintText(FailedJob $record): ?string
    {
        $hint = self::describe($record)['hint'];
        $text = $hint === null ? null : __('job::failed_jobs.hints.'.$hint);

        return is_string($text) ? $text : null;
    }
}
