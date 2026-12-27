<?php

declare(strict_types=1);

namespace Modules\Xot\Datas;

use Filament\Tables\Enums\FiltersLayout;
use Modules\Xot\Filament\Traits\HasXotTable;
use Modules\Xot\Providers\Filament\XotBasePanelProvider;
use Spatie\LaravelData\Data;

/**
 * Funzioni di Filament che un progetto accende per tutti i suoi pannelli, dal file tenant `config/{tenant}/xra.php`,
 * chiave `filament`:
 *
 *     'filament' => [
 *         'unsaved_changes_alerts' => true,
 *         'spa' => true,
 *         'global_search_key_bindings' => ['mod+k'],
 *     ],
 *
 * Ogni default e' il comportamento di prima: un progetto che non scrive nulla non cambia. Le scelte stanno nel file del
 * tenant, cosi' i moduli di dominio e i pannelli restano agnostici. La campanella delle notifiche resta governata da
 * `xra.disable_database_notifications` (XotData), gia' usato prima di questa classe.
 *
 * @see XotBasePanelProvider
 * @see HasXotTable::getTableFiltersLayout()
 * @see Modules/Xot/docs/wiki/filament-panel-features.md
 */
final class FilamentFeaturesData extends Data
{
    /**
     * @param  list<string>  $spa_url_exceptions  URL (anche con `*`) da aprire sempre a pagina intera, in aggiunta a quelli del pannello
     * @param  list<string>  $global_search_key_bindings  scorciatoie Mousetrap (`mod+k`, `/`): valgono solo con la ricerca globale accesa
     */
    public function __construct(
        /** Intervallo di aggiornamento della campanella (`30s`, `60s`); `null` = nessun polling. */
        public ?string $database_notifications_polling = '60s',
        /** Avviso del browser lasciando un form con modifiche non salvate. */
        public bool $unsaved_changes_alerts = false,
        /** Navigazione SPA (`wire:navigate`) tra le pagine del pannello. */
        public bool $spa = false,
        public array $spa_url_exceptions = [],
        /** Ricerca globale accesa in tutti i pannelli (oltre a quelli che la accendono da soli con `$globalSearch`). */
        public bool $global_search = false,
        public array $global_search_key_bindings = [],
        /** Disposizione dei filtri delle tabelle XotBase: valore di `FiltersLayout` (`dropdown`, `above_content`, ...). */
        public string $table_filters_layout = 'dropdown',
    ) {}

    public static function make(): self
    {
        $config = config('xra.filament', []);

        return self::from(is_array($config) ? $config : []);
    }

    public function tableFiltersLayout(): FiltersLayout
    {
        return FiltersLayout::tryFrom($this->table_filters_layout) ?? FiltersLayout::Dropdown;
    }
}
