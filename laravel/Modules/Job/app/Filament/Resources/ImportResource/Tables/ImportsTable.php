<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\ImportResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Facades\Filament;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;
use Modules\Job\Actions\DescribeImportExportRunAction;
use Modules\Job\Models\Import;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

/**
 * Importazioni Filament leggibili: cosa (file e dati di destinazione), chi, com'è andata, righe scartate.
 * Le righe le crea `ImportAction` dove si importa: qui solo consultazione (niente create/edit).
 */
class ImportsTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return $this->runColumns('imports');
    }

    /**
     * Colonne comuni a importazioni ed esportazioni (stesse colonne contatore in `imports` / `exports`).
     * Metodo d'istanza di proposito: le etichette automatiche (AutoLabelAction) si leggono dal file di lingua
     * della classe dell'oggetto chiamante, quindi `ExportsTable` ottiene quelle di `exports.php`.
     *
     * @return array<string, Column>
     */
    protected function runColumns(string $langFile): array
    {
        return [
            'created_at' => TextColumn::make('created_at')
                ->since()
                ->dateTimeTooltip('d/m/Y H:i:s')
                ->sortable(),
            'file_name' => TextColumn::make('file_name')
                ->weight('medium')
                ->placeholder('—')
                ->description(static fn (Model $record): ?string => self::describe($record)['subject'])
                ->searchable(),
            'user' => TextColumn::make('user')
                ->state(static fn (Model $record): string => self::userLabel($record, $langFile))
                ->color(static fn (Model $record): ?string => self::user($record)['state'] === 'found' ? null : 'gray')
                ->tooltip(static fn (Model $record): ?string => self::user($record)['id']),
            'status' => TextColumn::make('status')
                ->state(static fn (Model $record): string => self::trans($langFile.'.status.'.self::describe($record)['status']))
                ->badge()
                ->color(static fn (Model $record): string => match (self::describe($record)['status']) {
                    'completed' => 'success',
                    'completed_with_failures' => 'warning',
                    'not_completed' => 'info',
                }),
            'rows' => TextColumn::make('rows')
                ->state(static fn (Model $record): string => self::describe($record)['successful'].' / '.self::describe($record)['total']),
            'failed_rows' => TextColumn::make('failed_rows')
                ->state(static fn (Model $record): int => self::describe($record)['failed'])
                ->badge()
                ->color(static fn (Model $record): string => self::describe($record)['failed'] > 0 ? 'danger' : 'gray'),
            'duration' => TextColumn::make('duration')
                ->state(static fn (Model $record): ?string => self::describe($record)['duration'])
                ->placeholder('—'),
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * Dettaglio, scarico delle righe scartate (solo se ce ne sono e la rotta Filament lo consente), eliminazione.
     *
     * @return array<int|string, Action|ActionGroup>
     */
    public function getTableActions(): array
    {
        return [
            'download_failed_rows' => Action::make('download_failed_rows')
                ->icon('heroicon-o-arrow-down-tray')
                ->iconButton()
                ->color('danger')
                ->tooltip(self::trans('imports.actions.download_failed_rows.tooltip'))
                ->visible(static fn (Import $record): bool => self::describe($record)['failed'] > 0 && self::isOwnedByCurrentUser($record))
                ->url(static fn (Import $record): string => rtrim(request()->getBaseUrl(), '/').URL::signedRoute('filament.imports.failed-rows.download', [
                    'authGuard' => Filament::getAuthGuard(),
                    'import' => $record->getKey(),
                ], absolute: false), shouldOpenInNewTab: true),
            ...$this->viewAndDeleteActions(),
        ];
    }

    /**
     * Azioni di riga di base senza «Modifica»: un registro scritto da Filament non si corregge a mano.
     *
     * @return array<int|string, Action|ActionGroup>
     */
    protected function viewAndDeleteActions(): array
    {
        $actions = parent::getTableActions();
        unset($actions['edit']);

        return $actions;
    }

    /**
     * @return array<string, DeleteBulkAction>
     */
    public function getTableBulkActions(): array
    {
        return [
            'delete' => DeleteBulkAction::make(),
        ];
    }

    /**
     * @return array{status: 'completed'|'completed_with_failures'|'not_completed', total: int, processed: int, successful: int, failed: int, duration: string|null, subject: string|null, processor: string}
     */
    public static function describe(Model $record): array
    {
        /** @var array<string, array{status: 'completed'|'completed_with_failures'|'not_completed', total: int, processed: int, successful: int, failed: int, duration: string|null, subject: string|null, processor: string}> $cache */
        static $cache = [];

        return $cache[self::cacheKey($record)] ??= app(DescribeImportExportRunAction::class)->execute($record);
    }

    /**
     * @return array{state: 'found'|'missing'|'none', name: string|null, id: string|null}
     */
    public static function user(Model $record): array
    {
        /** @var array<string, array{state: 'found'|'missing'|'none', name: string|null, id: string|null}> $cache */
        static $cache = [];

        return $cache[self::cacheKey($record)] ??= app(DescribeImportExportRunAction::class)->user($record);
    }

    public static function userLabel(Model $record, string $langFile): string
    {
        $user = self::user($record);

        return match ($user['state']) {
            'found' => (string) $user['name'],
            'missing' => self::trans($langFile.'.user.missing'),
            'none' => self::trans($langFile.'.user.none'),
        };
    }

    /**
     * I controller Filament di download, senza policy sul modello Filament, servono il file solo a chi ha lanciato
     * l'operazione (`$import->user()->is($user)`): il pulsante compare solo in quel caso.
     */
    public static function isOwnedByCurrentUser(Model $record): bool
    {
        $userId = $record->getAttribute('user_id');
        $authId = auth()->id();

        return is_scalar($userId) && is_scalar($authId) && (string) $userId === (string) $authId;
    }

    private static function cacheKey(Model $record): string
    {
        $key = $record->getKey();

        return $record::class.'#'.(is_scalar($key) ? (string) $key : spl_object_hash($record));
    }

    /**
     * @param  array<string, string>  $replace
     */
    public static function trans(string $key, array $replace = []): string
    {
        $text = __('job::'.$key, $replace);

        return is_string($text) ? $text : $key;
    }
}
