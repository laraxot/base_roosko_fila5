<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\JobResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Modules\Job\Actions\DescribeQueuedJobAction;
use Modules\Job\Enums\QueuedJobStateEnum;
use Modules\Job\Models\Job;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

/**
 * La coda `database` (tabella `jobs`) leggibile: che job, per chi, in che stato, da quando e a che tentativo.
 *
 * Ordine crescente per id, come la prende il worker (`DatabaseQueue::getNextAvailableJob()` ordina per `id asc`):
 * in alto c'è il prossimo. `reserved_at`, `available_at` e `created_at` sono timestamp unix interi (migration
 * `create_jobs_table`), convertiti qui in date. I falliti non stanno qui ma in `failed_jobs`.
 */
class JobsTable extends XotBaseResourceTable
{
    #[Override]
    public function table(Table $table): Table
    {
        $key = $this->langKey();

        return parent::table($table)
            ->description(self::text($key.'.table.description'))
            ->emptyStateHeading(self::text($key.'.table.empty_heading'))
            ->emptyStateDescription(self::text($key.'.table.empty_description'));
    }

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'state' => TextColumn::make('state')
                ->state(static fn (Job $record): QueuedJobStateEnum => self::describe($record)['state'])
                ->description(static fn (Job $record): ?string => self::describe($record)['state'] === QueuedJobStateEnum::Expired
                    ? self::text('job::jobs.states.expired_hint', ['seconds' => self::describe($record)['retry_after']])
                    : null)
                ->badge(),
            'job' => TextColumn::make('job')
                ->state(static fn (Job $record): string => self::describe($record)['job'])
                ->description(static fn (Job $record): ?string => self::describe($record)['target'])
                ->weight('medium')
                ->wrap()
                ->searchable(query: static fn (Builder $query, string $search): Builder => $query->where('payload', 'like', '%'.$search.'%')),
            'queue' => TextColumn::make('queue')->badge()->color('gray')->sortable(),
            'attempts' => TextColumn::make('attempts')
                ->numeric()
                ->description(static function (Job $record): ?string {
                    $max = self::describe($record)['max_tries'];

                    return $max === null ? null : self::text('job::jobs.fields.attempts.max', ['max' => $max]);
                })
                ->sortable(),
            'created_at' => TextColumn::make('created_at')
                ->state(static fn (Job $record): ?Carbon => self::timestamp($record, 'created_at'))
                ->since()
                ->dateTimeTooltip('d/m/Y H:i:s')
                ->sortable(),
            'available_at' => TextColumn::make('available_at')
                ->state(static fn (Job $record): ?Carbon => self::timestamp($record, 'available_at'))
                ->since()
                ->dateTimeTooltip('d/m/Y H:i:s')
                ->sortable()
                ->visibleFrom('md'),
            'reserved_at' => TextColumn::make('reserved_at')
                ->state(static fn (Job $record): ?Carbon => self::timestamp($record, 'reserved_at'))
                ->since()
                ->dateTimeTooltip('d/m/Y H:i:s')
                ->placeholder('—')
                ->sortable()
                ->visibleFrom('md'),
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, BaseFilter>
     */
    public function getTableFilters(): array
    {
        return [
            'state' => SelectFilter::make('state')
                ->options($this->stateOptions())
                ->query(static fn (Builder $query, array $data): Builder => self::whereState($query, $data['value'] ?? null)),
            'queue' => SelectFilter::make('queue')
                ->options(static fn (): array => self::queueOptions()),
        ];
    }

    /**
     * @return array<int|string, Action|ActionGroup>
     */
    public function getTableActions(): array
    {
        return [
            'view' => ViewAction::make()->iconButton(),
            'delete' => DeleteAction::make()->iconButton(),
        ];
    }

    /**
     * @return array{job: string, target: string|null, state: QueuedJobStateEnum, max_tries: int|null, timeout: int|null, retry_after: int}
     */
    public static function describe(Job $record): array
    {
        /** @var array<string, array{job: string, target: string|null, state: QueuedJobStateEnum, max_tries: int|null, timeout: int|null, retry_after: int}> $cache */
        static $cache = [];
        $key = $record::class.':'.(is_scalar($record->getKey()) ? (string) $record->getKey() : spl_object_hash($record));

        return $cache[$key] ??= app(DescribeQueuedJobAction::class)->execute($record);
    }

    /** Le colonne data della tabella `jobs` sono interi unix (migration `create_jobs_table`). */
    public static function timestamp(Job $record, string $column): ?Carbon
    {
        $value = $record->getAttributes()[$column] ?? null;

        $timezone = config('app.timezone');

        return is_numeric($value) && (int) $value > 0 ? Carbon::createFromTimestamp((int) $value, is_string($timezone) ? $timezone : 'UTC') : null;
    }

    /**
     * @param  array<string, int|string>  $replace
     */
    public static function text(string $key, array $replace = []): string
    {
        $text = __($key, $replace);

        return is_string($text) ? $text : $key;
    }

    /**
     * @return array<string, string>
     */
    protected function stateOptions(): array
    {
        return QueuedJobStateEnum::options();
    }

    #[Override]
    protected function getDefaultTableSortDirection(): ?string
    {
        return 'asc';
    }

    #[Override]
    protected function getTablePollInterval(): ?string
    {
        return '10s';
    }

    /** File di lingua dei testi della tabella (intestazione, tabella vuota): lo stesso delle etichette delle colonne. */
    protected function langKey(): string
    {
        return 'job::jobs';
    }

    /**
     * Stessa condizione di `DatabaseQueue::isAvailable()` / `isReservedButExpired()`.
     *
     * @param  Builder<Model>  $query
     * @return Builder<Model>
     */
    private static function whereState(Builder $query, mixed $state): Builder
    {
        $now = Carbon::now()->getTimestamp();
        $retryAfter = config('queue.connections.database.retry_after');
        $expiredBefore = $now - (is_numeric($retryAfter) ? (int) $retryAfter : 90);

        return match (is_string($state) ? QueuedJobStateEnum::tryFrom($state) : null) {
            QueuedJobStateEnum::Running => $query->whereNotNull('reserved_at')->where('reserved_at', '>', $expiredBefore),
            QueuedJobStateEnum::Expired => $query->whereNotNull('reserved_at')->where('reserved_at', '<=', $expiredBefore),
            QueuedJobStateEnum::Waiting => $query->whereNull('reserved_at')->where('available_at', '<=', $now),
            QueuedJobStateEnum::Delayed => $query->whereNull('reserved_at')->where('available_at', '>', $now),
            null => $query,
        };
    }

    /**
     * @return array<string, string>
     */
    private static function queueOptions(): array
    {
        $options = [];
        foreach (Job::query()->distinct()->orderBy('queue')->pluck('queue') as $queue) {
            if (is_string($queue)) {
                $options[$queue] = $queue;
            }
        }

        return $options;
    }
}
