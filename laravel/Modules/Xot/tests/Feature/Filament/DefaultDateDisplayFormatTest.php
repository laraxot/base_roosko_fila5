<?php

declare(strict_types=1);

use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Config;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * Tabelle e schede mostrano le date nel formato del sito (`app.date_format`, d/m/Y per difetto), lo
 * stesso dei campi data dei form. Prima restava quello di Filament (`M j, Y`): elenchi come
 * «dic 19, 2026» e HACCP con date all'americana (#114).
 */
it('uses the site date format for tables and schemas', function (): void {
    $format = Config::string('app.date_format', 'd/m/Y');
    /** @var HasTable $livewire */
    $livewire = Mockery::mock(HasTable::class);

    $table = Table::make($livewire);
    $schema = Schema::make();

    expect($table->getDefaultDateDisplayFormat())->toBe($format)
        ->and($table->getDefaultDateTimeDisplayFormat())->toBe($format.' H:i')
        ->and($schema->getDefaultDateDisplayFormat())->toBe($format)
        ->and($schema->getDefaultDateTimeDisplayFormat())->toBe($format.' H:i');
});

it('shows date fields in the site format whatever the browser language', function (): void {
    $field = DatePicker::make('day');

    expect($field->isNative())->toBeFalse()
        ->and($field->getDisplayFormat())->toBe(Config::string('app.date_format', 'd/m/Y'));
});
