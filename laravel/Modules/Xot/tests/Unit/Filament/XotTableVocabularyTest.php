<?php

declare(strict_types=1);

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Modules\UI\Filament\Actions\Table\TableLayoutToggleTableAction;
use Modules\Xot\Actions\GetTransKeyAction;
use Modules\Xot\Filament\Resources\ExtraResource\Tables\ExtrasTable;
use Modules\Xot\Filament\Traits\HasXotTable;
use Modules\Xot\Tests\XotBaseTestCase;

uses(XotBaseTestCase::class)->group('no-db');

/*
 * Tabelle XotBase dopo l'audit UI/UX di Roosko (base_roosko_fila5#35): un solo vocabolario di azioni di riga, selettore
 * lista/griglia nella barra della tabella, filtri nel menu a tendina, stato vuoto con titolo e spiegazione dal file di
 * lingua. Vedi Modules/Xot/docs/wiki/filament-table-vocabulary.md
 */

/**
 * @param  array<int|string, Action|ActionGroup>  $actions
 * @return array<int|string, Action|ActionGroup>
 */
function xotTableNormalize(object $host, array $actions): array
{
    $method = new ReflectionMethod($host, 'normalizeTableRecordActions');

    /** @var array<int|string, Action|ActionGroup> */
    return $method->invoke($host, $actions);
}

function xotTableHost(bool $normalize = true): object
{
    return new class($normalize)
    {
        use HasXotTable;

        public string $tableSearch = '';

        public function __construct(private bool $normalize) {}

        /** @return array<string, Column> */
        public function getTableColumns(): array
        {
            return [];
        }

        /** @return array<string, Filter> */
        public function getTableFilters(): array
        {
            return ['a' => Filter::make('a'), 'b' => Filter::make('b'), 'c' => Filter::make('c'), 'd' => Filter::make('d'), 'e' => Filter::make('e')];
        }

        protected function shouldNormalizeTableRecordActions(): bool
        {
            return $this->normalize;
        }
    };
}

it('keeps view as the primary icon and moves the other CRUD actions into one menu', function (): void {
    $custom = Action::make('print');
    $result = xotTableNormalize(xotTableHost(), [
        'view' => ViewAction::make(),
        'edit' => EditAction::make(),
        'delete' => DeleteAction::make(),
        'print' => $custom,
    ]);

    expect(array_keys($result))->toBe(['view', 'print', 'xot_record_actions']);
    $view = $result['view'];
    expect($view)->toBeInstanceOf(ViewAction::class);
    assert($view instanceof ViewAction);
    expect($view->isIconButton())->toBeTrue()
        ->and($view->getTooltip())->not->toBeNull()
        // Le azioni di dominio restano come le ha scritte la tabella.
        ->and($result['print'])->toBe($custom);

    $group = $result['xot_record_actions'];
    expect($group)->toBeInstanceOf(ActionGroup::class);
    assert($group instanceof ActionGroup);
    $grouped = array_values($group->getActions());
    expect($grouped)->toHaveCount(2)
        ->and($grouped[0])->toBeInstanceOf(EditAction::class)
        ->and($grouped[1])->toBeInstanceOf(DeleteAction::class);
    // Voci di menu, non pulsanti pieni: niente cestino rosso ripetuto su ogni riga.
    foreach ($grouped as $action) {
        assert($action instanceof Action);
        expect($action->getView())->toBe(Action::GROUPED_VIEW);
    }
});

it('uses edit as the primary action when the table has no view action', function (): void {
    $result = xotTableNormalize(xotTableHost(), ['edit' => EditAction::make(), 'delete' => DeleteAction::make()]);

    expect(array_keys($result))->toBe(['edit', 'xot_record_actions']);
    $edit = $result['edit'];
    assert($edit instanceof EditAction);
    expect($edit->isIconButton())->toBeTrue();
});

it('leaves the actions alone when the table opts out', function (): void {
    $actions = ['edit' => EditAction::make()->button(), 'delete' => DeleteAction::make()->button()];

    expect(xotTableNormalize(xotTableHost(normalize: false), $actions))->toBe($actions);
});

it('puts the list/grid toggle in the table toolbar, not among the header actions', function (): void {
    $table = app(ExtrasTable::class);

    $header = array_filter($table->getTableHeaderActions(), static fn (mixed $action): bool => $action instanceof TableLayoutToggleTableAction);
    $toolbar = array_filter($table->getTableToolbarActions(), static fn (mixed $action): bool => $action instanceof TableLayoutToggleTableAction);

    expect($header)->toBe([])
        ->and($toolbar)->toHaveCount(1);
});

it('opens the filters in the native dropdown with at most three columns', function (): void {
    $host = xotTableHost();
    $layout = (new ReflectionMethod($host, 'getTableFiltersLayout'))->invoke($host);

    expect($layout)->toBe(FiltersLayout::Dropdown);
    assert(method_exists($host, 'getTableFiltersFormColumns'));
    expect($host->getTableFiltersFormColumns())->toBe(3);

    config(['xra.filament.table_filters_layout' => 'above_content']);
    expect($host->getTableFiltersFormColumns())->toBe(6);
});

it('takes the empty-state heading and description from the table language file', function (): void {
    $transKey = Mockery::mock(GetTransKeyAction::class);
    $transKey->allows('execute')->andReturn('xot::zz_empty_probe');
    app()->instance(GetTransKeyAction::class, $transKey);
    app('translator')->addLines([
        'zz_empty_probe.table.empty_state.heading' => 'Nessun formulario registrato',
        'zz_empty_probe.table.empty_state.description' => 'I formulari nascono dai trasporti.',
    ], app()->getLocale(), 'xot');

    $host = xotTableHost();

    expect((new ReflectionMethod($host, 'getTableEmptyStateHeading'))->invoke($host))->toBe('Nessun formulario registrato')
        ->and((new ReflectionMethod($host, 'getTableEmptyStateDescription'))->invoke($host))->toBe('I formulari nascono dai trasporti.');
});

it('falls back to the shared empty-state texts when the table has none', function (): void {
    $transKey = Mockery::mock(GetTransKeyAction::class);
    $transKey->allows('execute')->andReturn('xot::zz_missing_probe');
    app()->instance(GetTransKeyAction::class, $transKey);

    $host = xotTableHost();

    expect((new ReflectionMethod($host, 'getTableEmptyStateHeading'))->invoke($host))->toBeNull()
        ->and((new ReflectionMethod($host, 'getTableEmptyStateDescription'))->invoke($host))->toBeNull();
    foreach (['xot::table.empty_state.heading', 'xot::table.empty_state.description', 'xot::table.empty_state.filtered.heading', 'xot::table.empty_state.filtered.action'] as $key) {
        app()->setLocale('it');
        expect(__($key))->not->toBe($key);
        app()->setLocale('en');
        expect(__($key))->not->toBe($key);
    }
});
