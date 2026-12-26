<?php

declare(strict_types=1);

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\User\Filament\Resources\UserResource\RelationManagers\AuthenticationLogsRelationManager;
use Modules\User\Models\AuthenticationLog;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

/*
 * Colonna «location» nella scheda utente (#1269).
 *
 * `location` e' un oggetto JSON con cast `array`. Con `formatStateUsing` Filament
 * chiamava il formattatore una volta per voce: le chiavi sparivano e ogni valore
 * usciva da `json_encode` tra virgolette (`"Roma"`). Ora la colonna compone una
 * sola riga dal record.
 */

it('mostra chiavi e valori della posizione in una sola riga', function (): void {
    expect(AuthenticationLogsRelationManager::formatLocation(['city' => 'Roma', 'country' => 'IT', 'lat' => 41.9]))
        ->toBe('city: Roma, country: IT, lat: 41.9');
});

it('lascia la cella vuota quando la posizione manca o e vuota', function (): void {
    expect(AuthenticationLogsRelationManager::formatLocation(null))->toBe('')
        ->and(AuthenticationLogsRelationManager::formatLocation([]))->toBe('');
});

it('lascia vuoti i valori annidati invece di serializzarli', function (): void {
    expect(AuthenticationLogsRelationManager::formatLocation(['city' => 'Roma', 'geo' => ['lat' => 1]]))
        ->toBe('city: Roma, geo: ');
});

it('la colonna legge la posizione dal record, non voce per voce', function (): void {
    $manager = new AuthenticationLogsRelationManager;
    $column = $manager->getTableColumns()['location']->table(Table::make($manager));
    $log = new AuthenticationLog(['location' => ['city' => 'Roma', 'country' => 'IT']]);

    expect($column)->toBeInstanceOf(TextColumn::class)
        ->and($column->record($log)->getState())->toBe('city: Roma, country: IT');
});
