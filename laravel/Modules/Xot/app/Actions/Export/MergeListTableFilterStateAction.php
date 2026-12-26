<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Export;

use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Spatie\QueueableAction\QueueableAction;

/**
 * Allinea i filtri tabella per `getXlsFields()` su entrambi i canali export.
 *
 * 1. Merge di `getTableFilterState` / form deferred sul filtro (es. `anno_valutatore`).
 * 2. Se l'anno manca ancora, lo ricava dagli anni distinti della query esportata.
 *
 * Senza questo, con `deferFilters(true)` o filtri non ancora in `tableFilters`,
 * il catalogo rating resta vuoto: Excel solo anagrafica (mancano valutazioni,
 * totale punti e importi di /compila). ADR Xot 0042 + Rating 0003.
 *
 * Entry point export (applied/deferred): {@see GetEffectiveTableFiltersAction}
 * (ADR Xot 0043). Questa Action resta il pezzo riusabile merge + query anni.
 *
 * @see Modules/Xot/docs/adr/0076-export-filter-state-merge-parity.md
 * @see Modules/Xot/docs/adr/0043-design-for-reuse-owner-actions.md
 * @see Modules/Rating/docs/adr/0003-rating-host-export-includes-everything-compila-shows.md
 */
final class MergeListTableFilterStateAction
{
    use QueueableAction;

    /**
     * @var list<string>
     */
    private const array ANNO_PATHS = [
        'anno_valutatore.anno',
        'anno/valutatore.anno',
        'stabi_repar_anno.anno',
        'filters.anno_valutatore.anno',
    ];

    /**
     * @param  array<string, mixed>  $tableFilters
     * @param  Builder<Model>|null  $query
     * @return array<string, mixed>
     */
    public function execute(
        array $tableFilters,
        ?ListRecords $livewire,
        string $filterName = 'anno_valutatore',
        ?Builder $query = null,
    ): array {
        if ($livewire instanceof ListRecords) {
            $tableFilters = self::mergeFilterState($tableFilters, $livewire, $filterName);
        }

        return self::withQueryAnni($tableFilters, $query);
    }

    /**
     * @param  array<string, mixed>  $tableFilters
     * @return array<string, mixed>
     */
    private static function mergeFilterState(array $tableFilters, ListRecords $livewire, string $filterName): array
    {
        $state = $livewire->getTableFilterState($filterName);
        if (! self::stateHasAnno($state)) {
            $formState = $livewire->getTableFilterFormState($filterName);
            if (self::stateHasAnno($formState)) {
                $state = $formState;
            }
        }

        if (! is_array($state) || $state === []) {
            return $tableFilters;
        }

        $existing = $tableFilters[$filterName] ?? [];
        $tableFilters[$filterName] = array_merge(
            is_array($existing) ? $existing : [],
            $state,
        );

        return $tableFilters;
    }

    private static function stateHasAnno(mixed $state): bool
    {
        if (! is_array($state)) {
            return false;
        }

        $anno = $state['anno'] ?? null;

        return is_int($anno) || (is_string($anno) && is_numeric($anno));
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public static function anno(array $filters): int|string|null
    {
        foreach (self::ANNO_PATHS as $path) {
            $value = Arr::get($filters, $path);
            if (is_int($value) || (is_string($value) && is_numeric($value))) {
                return $value;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $filters
     * @param  Builder<Model>|null  $query
     * @return array<string, mixed>
     */
    public static function withQueryAnni(array $filters, ?Builder $query): array
    {
        if (self::anno($filters) !== null || $query === null) {
            return $filters;
        }

        $model = $query->getModel();
        if (! $model->getConnection()->getSchemaBuilder()->hasColumn($model->getTable(), 'anno')) {
            return $filters;
        }

        /** @var list<int> $anni */
        $anni = $query->clone()
            ->select('anno')
            ->distinct()
            ->orderBy('anno')
            ->pluck('anno')
            ->filter(static fn (mixed $anno): bool => is_numeric($anno))
            ->map(static fn (mixed $anno): int => (int) $anno)
            ->values()
            ->all();

        if ($anni === []) {
            return $filters;
        }

        $out = $filters;
        $out['_export_anni'] = $anni;
        if (count($anni) === 1) {
            $annoValutatore = $out['anno_valutatore'] ?? [];
            if (! is_array($annoValutatore)) {
                $annoValutatore = [];
            }
            $annoValutatore['anno'] = $anni[0];
            $out['anno_valutatore'] = $annoValutatore;
        }

        return $out;
    }
}
