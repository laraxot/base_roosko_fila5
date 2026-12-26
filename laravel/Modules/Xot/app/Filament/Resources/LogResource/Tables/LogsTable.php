<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Resources\LogResource\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Number;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Modules\Xot\Models\Log;

class LogsTable extends XotBaseResourceTable
{
    /**
     * @var class-string<Log>
     */
    protected static string $model = Log::class;

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->sortable(),
            'size' => TextColumn::make('size')
                ->formatStateUsing(static fn (?int $state): ?string => $state === null ? null : Number::fileSize($state))
                ->placeholder('—')
                ->sortable(),
        ];
    }

    /**
     * Nessun filtro: `Log` e' una tabella in memoria (Sushi) con le sole colonne `id`, `name`, `size`; il filtro per
     * livello che stava qui puntava a `level_name`, che non esiste, e applicarlo era un errore SQL
     * (module_quaeris_fila5#49). Il livello si filtra nella pagina Log del pannello Activity, che legge le voci.
     */
    public function getTableFilters(): array
    {
        return [];
    }

    /**
     * Sola lettura: l'elenco rispecchia i file di `storage/logs`, e `delete()` su un modello Sushi tocca la sua cache
     * e mai il file. Un pulsante che sembra cancellare un log e non lo cancella e' peggio di nessun pulsante
     * (ADR Xot 0073, module_quaeris_fila5#49).
     */
    public function getTableActions(): array
    {
        return [
            'view' => ViewAction::make(),
        ];
    }

    public function getTableBulkActions(): array
    {
        return [];
    }
}
