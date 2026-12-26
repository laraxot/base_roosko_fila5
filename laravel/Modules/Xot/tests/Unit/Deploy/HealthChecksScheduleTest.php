<?php

declare(strict_types=1);

use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Route;
use Modules\Xot\Tests\TestCase;
use Spatie\Health\Facades\Health;
use Spatie\Health\ResultStores\EloquentHealthResultStore;

uses(TestCase::class);

/*
 * Disponibilita' (REQ-29 della gara Viveracqua, module_quaeris_fila5#167). Prima i controlli di
 * salute stavano dentro il pulsante «refresh» della pagina Health: nessuno schedulato, e un
 * `health:check` da riga di comando non trovava nessun controllo.
 */

test('i controlli di salute sono registrati all\'avvio, non solo dalla pagina', function (): void {
    expect(Health::registeredChecks())->not->toBeEmpty();
});

test('i controlli e il battito dello scheduler girano da soli', function (): void {
    $commands = collect(app(Schedule::class)->events())->map(fn (Event $event): string => (string) $event->command);

    expect($commands->contains(fn (string $line): bool => str_contains($line, 'health:check')))->toBeTrue()
        ->and($commands->contains(fn (string $line): bool => str_contains($line, 'health:schedule-check-heartbeat')))->toBeTrue();
});

test('il battito del controllo della coda e la potatura della storia girano da soli', function (): void {
    $commands = collect(app(Schedule::class)->events())->map(fn (Event $event): string => (string) $event->command);

    // Senza il battito `QueueCheck` dice «la coda non e' mai girata» per sempre; senza `model:prune`
    // la storia dei controlli non si accorcia mai (`keep_history_for_days`).
    expect($commands->contains(fn (string $line): bool => str_contains($line, 'health:queue-check-heartbeat')))->toBeTrue()
        ->and($commands->contains(fn (string $line): bool => str_contains($line, 'model:prune') && str_contains($line, 'HealthCheckResultHistoryItem')))->toBeTrue();
});
test('il monitor esterno ha un indirizzo che legge l\'esito dei controlli', function (): void {
    expect(Route::has('health.simple'))->toBeTrue();
});

test('la storia dei controlli copre almeno 13 mesi', function (): void {
    expect(config('health.result_stores.'.EloquentHealthResultStore::class.'.keep_history_for_days'))
        ->toBeGreaterThanOrEqual(395);
});
