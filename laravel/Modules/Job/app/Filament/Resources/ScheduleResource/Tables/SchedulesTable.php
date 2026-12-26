<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\ScheduleResource\Tables;

use Cron\CronExpression;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\FontFamily;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;
use Modules\Job\Filament\Pages\Scheduler;
use Modules\Job\Models\Schedule;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;
use Throwable;

use function Safe\json_decode;

/**
 * Le pianificazioni salvate a database (`schedules`): che comando, con che argomenti, quando (cron), se attiva.
 *
 * Nessun codice registra queste righe nello Schedule di Laravel
 * (`Actions\Schedule\GetActiveSchedulesAction` non ha chiamanti; `schedule:list` mostra solo i comandi dei moduli): l'intestazione
 * della tabella lo dice e rimanda alla pagina Pianificazione, dove ci sono i comandi che girano davvero.
 *
 * `status` si legge grezzo: la colonna è `tinyint(1)` (default 1) mentre il cast `Status` non ha il caso `0`,
 * quindi leggerla castata farebbe esplodere la pagina sulle righe disattivate.
 */
class SchedulesTable extends XotBaseResourceTable
{
    /** Valori grezzi di `status` che `Schedule::scopeActive()` considera attivi (`Status::activeCases()`). */
    private const array ACTIVE_VALUES = ['1', 'active'];

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->description(self::text('job::schedules.table.description'))
            ->emptyStateHeading(self::text('job::schedules.table.empty_heading'))
            ->emptyStateDescription(self::text('job::schedules.table.empty_description'));
    }

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'status' => TextColumn::make('status')
                ->state(static fn (Schedule $record): string => self::state($record))
                ->formatStateUsing(static fn (string $state): string => self::text('job::schedules.states.'.$state))
                ->badge()
                ->color(static fn (string $state): string => match ($state) {
                    'active' => 'success',
                    'trashed' => 'danger',
                    default => 'gray',
                })
                ->sortable(),
            'command' => TextColumn::make('command')
                ->state(static fn (Schedule $record): string => self::command($record))
                ->description(static fn (Schedule $record): ?string => self::arguments($record))
                ->fontFamily(FontFamily::Mono)
                ->weight('medium')
                ->wrap()
                ->searchable(['command', 'command_custom']),
            'expression' => TextColumn::make('expression')
                ->fontFamily(FontFamily::Mono)
                ->description(static fn (Schedule $record): string => self::nextMatch($record))
                ->searchable(),
            'environments' => TextColumn::make('environments')
                ->state(static fn (Schedule $record): array => self::environments($record))
                ->badge()
                ->color('gray')
                ->placeholder(self::text('job::schedules.fields.environments.all'))
                ->visibleFrom('md'),
            'flags' => TextColumn::make('flags')
                ->state(static fn (Schedule $record): array => self::flags($record))
                ->badge()
                ->color('gray')
                ->placeholder('—')
                ->visibleFrom('lg'),
            'updated_at' => TextColumn::make('updated_at')
                ->since()
                ->dateTimeTooltip('d/m/Y H:i:s')
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<int|string, Action|ActionGroup>
     */
    public function getTableActions(): array
    {
        return [
            'view' => ViewAction::make()->iconButton(),
            'edit' => EditAction::make()
                ->iconButton()
                ->hidden(static fn (Schedule $record): bool => $record->deleted_at !== null),
            'restore' => RestoreAction::make()->iconButton(),
            'delete' => DeleteAction::make()->iconButton(),
            'forceDelete' => ForceDeleteAction::make()->iconButton(),
        ];
    }

    public function getTableBulkActions(): array
    {
        return [
            'delete' => DeleteBulkAction::make(),
        ];
    }

    /**
     * @return array<int|string, Action|ActionGroup>
     */
    #[Override]
    public function getTableHeaderActions(): array
    {
        return [
            ...parent::getTableHeaderActions(),
            'scheduler' => Action::make('scheduler')
                ->icon('heroicon-o-clock')
                ->color('gray')
                ->url(static fn (): string => Scheduler::getUrl()),
        ];
    }

    /** `active` | `inactive` | `trashed`, dal valore grezzo di `status` e da `deleted_at`. */
    public static function state(Schedule $record): string
    {
        $raw = $record->getAttributes()['status'] ?? null;
        if ($record->getAttributes()['deleted_at'] ?? null) {
            return 'trashed';
        }
        if ($raw === 'trashed') {
            return 'trashed';
        }

        return in_array(is_scalar($raw) ? (string) $raw : '', self::ACTIVE_VALUES, true) ? 'active' : 'inactive';
    }

    /** `command` = `custom` vuol dire «comando scritto a mano» in `command_custom` (regola di `ScheduleRequest`). */
    public static function command(Schedule $record): string
    {
        $custom = $record->command_custom;

        return $record->command === 'custom' && is_string($custom) && $custom !== '' ? $custom : $record->command;
    }

    /** Argomenti e opzioni come li costruisce il modello (`getArguments()` / `getOptions()`). */
    public static function arguments(Schedule $record): ?string
    {
        try {
            $parts = [...array_values($record->getArguments()), ...array_values($record->getOptions())];
        } catch (Throwable) {
            return null;
        }
        $line = trim(implode(' ', $parts));

        return $line === '' ? null : $line;
    }

    /** Prossima data che soddisfa l'espressione cron, calcolata da `dragonmantank/cron-expression` (lo stesso dello Schedule di Laravel). */
    public static function nextMatch(Schedule $record, ?Carbon $now = null): string
    {
        $timezone = config('app.timezone');
        $timezone = is_string($timezone) && $timezone !== '' ? $timezone : 'UTC';
        try {
            $next = Carbon::instance((new CronExpression((string) $record->expression))->getNextRunDate($now ?? 'now', 0, false, $timezone));
        } catch (Throwable) {
            return self::text('job::schedules.fields.expression.invalid');
        }

        return self::text('job::schedules.fields.expression.next', ['date' => $next->format('d/m/Y H:i')]);
    }

    /**
     * @return list<string>
     */
    public static function environments(Schedule $record): array
    {
        $raw = $record->getAttributes()['environments'] ?? null;
        if (! is_string($raw) || trim($raw) === '' || trim($raw) === '[]') {
            return [];
        }
        try {
            $decoded = json_decode($raw, true);
        } catch (Throwable) {
            $decoded = null;
        }
        $values = is_array($decoded) ? $decoded : explode(',', $raw);

        return array_values(array_filter(array_map(static fn (mixed $v): string => is_scalar($v) ? trim((string) $v) : '', $values), static fn (string $v): bool => $v !== ''));
    }

    /**
     * Le opzioni booleane accese della riga, con l'etichetta della colonna.
     *
     * @return list<string>
     */
    public static function flags(Schedule $record): array
    {
        $flags = [];
        foreach (['without_overlapping', 'on_one_server', 'run_in_background', 'even_in_maintenance_mode'] as $column) {
            if ((bool) ($record->getAttributes()[$column] ?? false)) {
                $flags[] = self::text('job::schedules.flags.'.$column);
            }
        }

        return $flags;
    }

    /**
     * @param  array<string, int|string>  $replace
     */
    private static function text(string $key, array $replace = []): string
    {
        $text = __($key, $replace);

        return is_string($text) ? $text : $key;
    }
}
