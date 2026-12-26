<?php

declare(strict_types=1);

use Filament\Actions\CreateAction;
use Modules\Xot\Filament\Resources\ExtraResource\Tables\ExtrasTable;
use Modules\Xot\Tests\XotBaseTestCase;

uses(XotBaseTestCase::class)->group('no-db');

/*
 * Un elenco ha un solo "Nuovo": quello nell'intestazione della pagina (XotBaseListRecords::getHeaderActions), con
 * l'etichetta del modulo e il ritorno al record. Il secondo pulsante sopra la tabella (HasXotTable) compariva in
 * tutti gli elenchi di tutti i pannelli, visto negli screenshot dei manuali del 2026-12-01.
 *
 * @see \Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable::getTableHeaderActions()
 * @see \Modules\Xot\Filament\Resources\Pages\XotBaseListRecords::getHeaderActions()
 */
it('does not repeat the create button above the table of a list page', function (): void {
    $actions = app(ExtrasTable::class)->getTableHeaderActions();

    expect(array_filter($actions, static fn (mixed $action): bool => $action instanceof CreateAction))->toBe([]);
});
