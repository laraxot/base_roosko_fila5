<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Artisan;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/**
 * Esito verificato del backup legacy `database:backup` (module_quaeris_fila5#73).
 *
 * Punta la connessione mysql a un host irraggiungibile: mysqldump deve fallire e il
 * comando deve restituire FAILURE, non sembrare riuscito. Richiede il binario
 * `mysqldump` nell'ambiente di esecuzione centrale; da NON eseguire in sessioni
 * swarm senza via libera (vincolo DB condivisi).
 */
test('database:backup restituisce FAILURE quando mysqldump fallisce', function (): void {
    config(['database.connections.mysql.host' => '127.0.0.1', 'database.connections.mysql.port' => 59999]);

    $exitCode = Artisan::call('database:backup');

    expect($exitCode)->toBe(1);
});
