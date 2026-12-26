<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Feature\Console;

use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Mockery;
use Modules\Xot\Actions\Backup\CheckRestoreTargetAction;
use Modules\Xot\Actions\Backup\GetMysqlConnectionSettingsAction;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * module_quaeris_fila5#169, nono giro QA avversaria: opzioni PDO MySQL
 * attive che il client mysql del ripristino non traduce (CA path, cipher,
 * chiave pubblica RSA, local infile, compressione, multi-statement)
 * chiudono il resolver invece di sparire in silenzio. Nessun ripristino
 * reale: solo resolver e guardia bersaglio con DB finto.
 */

beforeEach(function (): void {
    config()->set('database.connections.mysql', [
        'driver' => 'mysql',
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'quaeris_data',
        'username' => 'utente',
        'password' => 'password-finta-nono-giro',
        'url' => null,
        'unix_socket' => '',
        'charset' => 'utf8mb4',
        'options' => [],
    ]);
});

test('opzioni PDO MySQL attive non traducibili chiudono il resolver (nono giro #169)', function (array $options): void {
    config()->set('database.connections.mysql.options', $options);

    $resolved = (new GetMysqlConnectionSettingsAction)->execute('mysql');

    expect($resolved['settings'])->toBeNull()
        ->and($resolved['error'])->not->toBeNull()
        ->and($resolved['error'])->not->toContain('password-finta-nono-giro');
})->with([
    'ssl capath' => [[1010 => '/etc/ssl/certs']],
    'ssl cipher' => [[1011 => 'ECDHE-RSA-AES256-GCM-SHA384']],
    'server public key' => [[1012 => '/etc/mysql/rsa-public.pem']],
    'local infile' => [[1001 => true]],
    'local infile directory' => [[1015 => '/srv/import']],
    'compress' => [[1003 => true]],
    'multi statements' => [[1013 => true]],
    'chiave opzione stringa' => [['ssl_ca' => '/etc/ssl/ca.pem']],
]);

test('opzioni PDO spente o generiche restano ammesse (nono giro #169)', function (): void {
    config()->set('database.connections.mysql.options', [
        1001 => false,
        1003 => false,
        1013 => false,
        3 => 2,
    ]);

    $resolved = (new GetMysqlConnectionSettingsAction)->execute('mysql');

    expect($resolved['settings'])->not->toBeNull();
});

test('conteggio bersaglio non interpretabile chiude, non dichiara vuoto (nono giro #169)', function (): void {
    // information_schema che risponde spazzatura: prima count() tornava
    // 0 e il bersaglio risultava vuoto/libero (fail-open).
    DB::shouldReceive('connection')->andReturnSelf();
    DB::shouldReceive('usingWritePdo')->andReturnUsing(
        static fn (callable $callback): mixed => $callback(DB::getFacadeRoot())
    );
    DB::shouldReceive('selectOne')->andReturn((object) ['n' => 'non-un-numero']);
    DB::shouldReceive('getConnections')->andReturn([]);

    $thrown = null;
    try {
        (new CheckRestoreTargetAction)->execute('mysql', 'quaeris_data', 'prova_restore_test');
    } catch (InvalidArgumentException $e) {
        $thrown = $e;
    }

    expect($thrown)->toBeInstanceOf(InvalidArgumentException::class);
});

/* Cluster AO QA avversaria (#169/#170): con read/write la select di
   information_schema va sulla replica read, ma il ripristino scrive sulla
   write: bersaglio vuoto sulla replica puo' essere vivo sulla write (e la
   verifica post-ripristino puo' leggere tabelle vecchie). I conteggi della
   guardia devono girare sul PDO write. */
test('conteggi bersaglio sul PDO write, non sulla replica read (cluster AO)', function (): void {
    $writePdoUsed = false;
    $connection = Mockery::mock();
    $connection->shouldReceive('usingWritePdo')->andReturnUsing(
        static function (callable $callback) use (&$writePdoUsed, $connection): mixed {
            $writePdoUsed = true;

            return $callback($connection);
        }
    );
    $connection->shouldReceive('selectOne')->andReturnUsing(
        static fn (string $query): object => (object) ['n' => str_contains($query, 'information_schema.schemata') ? 1 : 0]
    );
    DB::shouldReceive('connection')->andReturn($connection);
    DB::shouldReceive('getConnections')->andReturn([]);

    (new CheckRestoreTargetAction)->execute('mysql', 'quaeris_data', 'prova_restore_test');

    expect($writePdoUsed)->toBeTrue();
});
