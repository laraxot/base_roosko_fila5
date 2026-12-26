<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Feature\Console;

use Modules\Xot\Actions\Backup\GetMysqlConnectionSettingsAction;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * module_quaeris_fila5#169/#170, sesto giro QA avversaria: valori di
 * configurazione non scalari o opzioni PDO non traducibili non devono
 * ripiegare in silenzio su TCP senza SSL / password vuota / default.
 * Nessun ripristino reale: solo il resolver.
 */

beforeEach(function (): void {
    config()->set('database.connections.mysql', [
        'driver' => 'mysql',
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'quaeris_data',
        'username' => 'utente',
        'password' => 'segreto-del-server',
        'url' => null,
        'unix_socket' => '',
        'charset' => 'utf8mb4',
        'options' => [],
    ]);
});

test('valori non scalari chiudono il resolver invece di ripiegare sui default (sesto giro #169)', function (string $key, mixed $value): void {
    config()->set('database.connections.mysql.'.$key, $value);

    $resolved = (new GetMysqlConnectionSettingsAction)->execute('mysql');

    expect($resolved['settings'])->toBeNull()
        ->and($resolved['error'])->not->toBeNull()
        ->and($resolved['error'])->not->toContain('segreto-del-server');
})->with([
    'socket array' => ['unix_socket', ['/run/mysqld/mysqld.sock']],
    'ssl_ca array' => ['ssl_ca', ['/etc/ssl/ca.pem']],
    'sslmode array' => ['sslmode', ['VERIFY_CA']],
    'charset array' => ['charset', ['utf8mb4']],
    'porta array' => ['port', ['3306']],
    'password array' => ['password', ['segreto']],
    'password bool' => ['password', true],
    'options stringa' => ['options', 'ssl'],
]);

test('opzioni PDO SSL/init non traducibili chiudono il resolver (sesto giro #170)', function (array $options): void {
    config()->set('database.connections.mysql.options', $options);

    $resolved = (new GetMysqlConnectionSettingsAction)->execute('mysql');

    expect($resolved['settings'])->toBeNull()
        ->and($resolved['error'])->not->toBeNull();
})->with([
    'init-command che cambia database' => [[1002 => 'USE altro_database']],
    'CA PDO array' => [[1009 => ['/etc/ssl/ca.pem']]],
    'CA PDO vuota' => [[1009 => '']],
    'verifica certificato senza CA' => [[1014 => true]],
    'verifica certificato non booleana' => [[1014 => 'si']],
]);

test('verifica certificato con CA resta ammessa (sesto giro #170)', function (): void {
    config()->set('database.connections.mysql.options', [1009 => '/etc/ssl/ca.pem', 1014 => true]);

    $resolved = (new GetMysqlConnectionSettingsAction)->execute('mysql');

    expect($resolved['settings'])->not->toBeNull()
        ->and($resolved['settings']['ssl_ca'] ?? null)->toBe('/etc/ssl/ca.pem');
});

test('configuredDatabases non interpretabile chiude, non libera i bersagli (sesto giro #170)', function (mixed $connections): void {
    $original = config('database.connections');
    config()->set('database.connections', $connections);
    try {
        expect((new GetMysqlConnectionSettingsAction)->configuredDatabases())->toBeNull();
    } finally {
        config()->set('database.connections', $original);
    }
})->with([
    'connessioni non array' => ['mysql'],
    'connessione non array' => [['mysql' => 'quaeris_data']],
    'database array' => [['mysql' => ['driver' => 'mysql', 'database' => ['quaeris_data_restore_test']]]],
    'write non array' => [['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data', 'write' => 'quaeris_data_restore_test']]],
    'alternativa write non array' => [['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data', 'write' => ['quaeris_data_restore_test']]]],
]);
