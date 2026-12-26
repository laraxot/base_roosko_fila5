<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Artisan;
use Livewire\Livewire;
use Modules\Xot\Filament\Pages\HealthPage;
use Modules\Xot\Tests\XotBaseTestCase;
use Spatie\Health\Commands\RunHealthChecksCommand;
use Spatie\Health\Facades\Health;

uses(XotBaseTestCase::class)->group('no-db');

/*
 * module_quaeris_fila5#167: i controlli di salute li registra XotServiceProvider all'avvio.
 * Il pulsante «aggiorna» li registrava una seconda volta e Spatie Health rifiutava i nomi doppi
 * (DuplicateCheckNamesFound). Artisan e' simulato: il comando vero scrive i risultati sul database,
 * quindi il test non ne apre nessuno (`XotBaseTestCase`, gruppo `no-db`).
 */

/**
 * @return array<int, string>
 */
function registeredHealthCheckNames(): array
{
    return Health::registeredChecks()
        ->map(fn ($check): string => $check->getName())
        ->values()
        ->all();
}

test('refresh runs the health command without registering the checks twice', function (): void {
    // Arrange
    $namesBefore = registeredHealthCheckNames();
    Artisan::shouldReceive('call')->once()->with(RunHealthChecksCommand::class)->andReturn(0);
    $page = Livewire::new(HealthPage::class);
    assert($page instanceof HealthPage);

    // Act
    $page->refresh();

    // Assert
    expect($namesBefore)->not->toBeEmpty()
        ->and(registeredHealthCheckNames())->toBe($namesBefore)
        ->and(registeredHealthCheckNames())->toBe(array_values(array_unique($namesBefore)));
});
