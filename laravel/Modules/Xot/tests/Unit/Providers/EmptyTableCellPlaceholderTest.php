<?php

declare(strict_types=1);

use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * Con la riga cliccabile ogni cella e' un link: se la cella e' vuota il link non ha nome accessibile
 * (WCAG 2.4.4 e 4.1.2, laraxot/base_roosko_fila5#37). XotServiceProvider mette un trattino per difetto.
 */
test('le celle vuote mostrano un trattino, se la colonna non dice altro', function (): void {
    expect(TextColumn::make('nome')->getPlaceholder())->toBe('—')
        ->and(IconColumn::make('attivo')->getPlaceholder())->toBe('—')
        ->and(TextColumn::make('nome')->placeholder('Nessuno')->getPlaceholder())->toBe('Nessuno');
});
