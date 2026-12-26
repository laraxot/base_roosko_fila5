<?php

declare(strict_types=1);

use Modules\Xot\Actions\View\GetViewByClassAction;
use Modules\Xot\Filament\Actions\XotBaseActionGroup;
use Modules\Xot\Filament\Forms\Components\XotBaseDatePicker;
use Modules\Xot\Filament\Forms\Components\XotBaseRadio;
use Modules\Xot\Filament\Forms\Components\XotBaseViewField;
use Modules\Xot\Filament\Infolists\Components\XotBaseEntry;
use Modules\Xot\Filament\Pages\Auth\XotBaseLogin;
use Modules\Xot\Filament\Pages\XotBaseDashboard;
use Modules\Xot\Filament\Resources\Pages\XotBaseViewRecord;
use Modules\Xot\Filament\Schemas\Components\XotBaseSection;
use Modules\Xot\Filament\Tables\Columns\XotBaseColumn;
use Modules\Xot\Filament\Tables\Columns\XotBaseIconColumn;
use Modules\Xot\Filament\Tables\Columns\XotBaseTextColumn;
use Modules\Xot\Filament\Traits\GetViewByClass;
use Modules\Xot\Tests\Fixtures\ViewByClass\ExplicitViewColumn;
use Modules\Xot\Tests\Fixtures\ViewByClass\InheritedViewColumn;
use Modules\Xot\Tests\Fixtures\ViewByClass\MissingViewColumn;
use Modules\Xot\Tests\TestCase;

require_once __DIR__.'/../../Fixtures/ViewByClass/ViewByClassFixtures.php';

uses(TestCase::class);

/**
 * ADR Xot 0050: la sottoclasse non dichiara `$view`, la base astratta la ricava dal nome della classe.
 *
 * Il nome ricavato si pilota con un mock dell'Action: `null` simula una vista non trovata.
 *
 * @see GetViewByClass
 */
function bindFakeViewByClass(?string $view): void
{
    $action = Mockery::mock(GetViewByClassAction::class);
    if ($view === null) {
        $action->shouldReceive('executeInHierarchy')->andThrow(new Exception('View not found'));
    } else {
        $action->shouldReceive('executeInHierarchy')->andReturn($view);
    }
    app()->instance(GetViewByClassAction::class, $action);
}

it('keeps a view declared by a project class when it exists', function (): void {
    bindFakeViewByClass('xot::filament.widgets.clock');

    expect(ExplicitViewColumn::make('nome')->getView())->toBe('xot::filament.widgets.base');
});

it('uses the view derived from the class when the view is only the vendor default', function (): void {
    bindFakeViewByClass('xot::filament.widgets.clock');

    expect(InheritedViewColumn::make('nome')->getView())->toBe('xot::filament.widgets.clock');
});

it('keeps a view set at runtime over the derived one', function (): void {
    bindFakeViewByClass('xot::filament.widgets.clock');

    $column = InheritedViewColumn::make('nome')->view('xot::filament.widgets.base');

    expect($column->getView())->toBe('xot::filament.widgets.base');
});

it('drops a declared view that does not exist in favour of the derived one', function (): void {
    bindFakeViewByClass('xot::filament.widgets.clock');

    expect(MissingViewColumn::make('nome')->getView())->toBe('xot::filament.widgets.clock');
});

it('leaves Filament in charge when no view can be derived and none is declared', function (): void {
    bindFakeViewByClass(null);

    // Come per un TextColumn di Filament senza modifiche: nessuna `$view`, quindi l'errore del vendor, invariato.
    expect(fn (): string => InheritedViewColumn::make('nome')->getView())
        ->toThrow(LogicException::class, 'does not have a [$view] property defined');
});

it('is used by every abstract XotBase class that did not derive its view', function (string $abstract): void {
    expect(class_uses_recursive($abstract))->toContain(GetViewByClass::class);
})->with([
    'dashboard' => XotBaseDashboard::class,
    'view record' => XotBaseViewRecord::class,
    'login' => XotBaseLogin::class,
    'column' => XotBaseColumn::class,
    'text column' => XotBaseTextColumn::class,
    'icon column' => XotBaseIconColumn::class,
    'entry' => XotBaseEntry::class,
    'view field' => XotBaseViewField::class,
    'date picker' => XotBaseDatePicker::class,
    'radio' => XotBaseRadio::class,
    'section' => XotBaseSection::class,
    'action group' => XotBaseActionGroup::class,
]);
