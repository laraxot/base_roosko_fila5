<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Export;

use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\QueueableAction\QueueableAction;

/**
 * Filtri tabella usati da export_xls / export_xlsx per costruire `getXlsFields()`.
 *
 * Con `deferFilters(true)` (default HasXotTable) il form vive in
 * `tableDeferredFilters` finche' l'utente non clicca "Applica filtri".
 * Se l'export leggeva solo `tableFilters`, un anno gia' scelto nel form
 * spariva: catalogo rating vuoto, Excel solo anagrafica.
 *
 * Composizione (ADR Xot 0043): sceglie applied vs deferred, poi delega a
 * {@see MergeListTableFilterStateAction} (getTableFilterState + query anni).
 *
 * Callers: ExportXlsAction, ExportXlsLazyAction, XotBaseExportAction,
 * XotBaseExporter::getColumns.
 *
 * @see Modules\Rating\docs\adr\0003-rating-host-export-includes-everything-compila-shows.md
 * @see Modules\Xot\docs\adr\0043-design-for-reuse-owner-actions.md
 */
final class GetEffectiveTableFiltersAction
{
    use QueueableAction;

    /**
     * @param  Builder<Model>|null  $query
     * @return array<string, mixed>
     */
    public function execute(ListRecords $livewire, ?Builder $query = null): array
    {
        /** @var array<string, mixed> $applied */
        $applied = $livewire->tableFilters ?? [];
        /** @var array<string, mixed> $deferred */
        $deferred = $livewire->tableDeferredFilters ?? [];

        $filters = MergeListTableFilterStateAction::anno($applied) !== null
            ? $applied
            : (MergeListTableFilterStateAction::anno($deferred) !== null ? $deferred : $applied);

        return app(MergeListTableFilterStateAction::class)->execute(
            $filters,
            $livewire,
            'anno_valutatore',
            $query,
        );
    }
}
