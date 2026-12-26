<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Feature\Console;

use Illuminate\Process\PendingProcess;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Process;
use Mockery;
use Modules\Xot\Console\Commands\DatabaseRestoreCommand;
use Modules\Xot\Tests\Support\BackupArchiveFixture as Fixture;
use Modules\Xot\Tests\TestCase;

use function Safe\gzencode;

uses(TestCase::class);

/*
 * module_quaeris_fila5#169/#170, quinto giro QA avversaria: la connessione
 * del ripristino deve essere quella che Laravel aprirebbe davvero. DB_URL
 * con query (?database=, ?host=, ?driver=) vince in Laravel ma il restore la
 * ignorava; host multiplo e read/write sceglievano un default inventato;
 * backup:restore-test ignorava url/socket/SSL e APP_ENV=Production saltava
 * il rifiuto. Nessun ripristino reale: dry-run, Process::fake, DB finto.
 */

beforeEach(function (): void {
    config()->set('backup.backup.password', Fixture::PASSWORD);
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
    Process::fake();
});

afterEach(function (): void {
    Fixture::cleanup();
});

function fifthRoundArchive(): string
{
    return Fixture::make([Fixture::ENTRY => gzencode("CREATE TABLE t (id int);\nINSERT INTO t VALUES (1);\n")]);
}

function fifthRoundAllowTarget(): void
{
    $connection = Mockery::mock();
    $connection->shouldReceive('usingWritePdo')->andReturnUsing(
        static fn (callable $callback): mixed => $callback($connection)
    );
    $connection->shouldReceive('selectOne')->andReturnUsing(
        static fn (string $query): object => (object) ['n' => str_contains($query, 'information_schema.schemata') ? 1 : 0]
    );
    $connection->shouldReceive('select')->andReturn([(object) ['name' => 't']]);
    DB::shouldReceive('connection')->andReturn($connection);
    DB::shouldReceive('disconnect')->andReturnNull();
    DB::shouldReceive('purge')->andReturnNull();
    DB::shouldReceive('getConnections')->andReturn([]);
}

test('DB_URL query database vince sul path come in Laravel (quinto giro #169)', function (): void {
    config()->set('database.connections.mysql.url', 'mysql://utente:segreto@127.0.0.1:3306/database_sbagliato?database=esempio_dati');
    $archive = fifthRoundArchive();

    $exit = Artisan::call('database:restore', ['archive' => $archive, '--connection' => 'mysql', '--dry-run' => true]);

    expect($exit)->toBe(0)
        ->and(Artisan::output())->toContain('database `esempio_dati`')
        ->and(Artisan::output())->not->toContain('segreto');
});

test('DB_URL query driver non MySQL chiude il ripristino (quinto giro #169)', function (): void {
    config()->set('database.connections.mysql.url', 'mysql://utente:segreto@127.0.0.1:3306/esempio_dati?driver=pgsql');
    $archive = fifthRoundArchive();

    $exit = Artisan::call('database:restore', ['archive' => $archive, '--connection' => 'mysql', '--dry-run' => true]);

    expect($exit)->toBe(1)
        ->and(Artisan::output())->not->toContain('Prova a vuoto');
});

test('host multiplo non sceglie un server a caso o di default (quinto giro #169)', function (): void {
    config()->set('database.connections.mysql.host', ['db1.example', 'db2.example']);
    config()->set('database.connections.mysql.database', 'esempio_dati');
    $archive = fifthRoundArchive();

    $exit = Artisan::call('database:restore', ['archive' => $archive, '--connection' => 'mysql', '--dry-run' => true]);

    expect($exit)->toBe(1)
        ->and(Artisan::output())->not->toContain('Prova a vuoto');
});

test('read/write ripristina sulla configurazione write (quinto giro #169)', function (): void {
    config()->set('database.connections.mysql.database', 'database_sbagliato');
    config()->set('database.connections.mysql.read', ['host' => 'replica.example']);
    config()->set('database.connections.mysql.write', ['host' => '127.0.0.1', 'database' => 'esempio_dati']);
    $archive = fifthRoundArchive();

    $exit = Artisan::call('database:restore', ['archive' => $archive, '--connection' => 'mysql', '--dry-run' => true]);

    expect($exit)->toBe(0)
        ->and(Artisan::output())->toContain('database `esempio_dati`');
});

test('alias mysql2 di DB_URL e password con piu letterale (quinto giro #169)', function (): void {
    config()->set('database.connections.mysql.url', 'mysql2://utente:segreto+con+piu@127.0.0.1:3306/esempio_dati');
    $command = new DatabaseRestoreCommand;
    $credentials = new \ReflectionMethod($command, 'credentials');

    $resolved = $credentials->invoke($command, 'mysql');

    expect($resolved)->toBeArray()
        ->and(data_get($resolved, 'database'))->toBe('esempio_dati')
        ->and(data_get($resolved, 'password'))->toBe('segreto+con+piu');
});

test('backup:restore-test rifiuta ambienti non dichiarati non-produttivi (quinto giro #170)', function (string $env): void {
    app()->detectEnvironment(static fn (): string => $env);
    $archive = fifthRoundArchive();

    $exit = Artisan::call('backup:restore-test', ['archive' => $archive]);

    expect($exit)->toBe(1);
    Process::assertNothingRan();
})->with(['Production', 'PRODUCTION', 'prod-1', 'homologation']);

test('backup:restore-test usa url, socket e SSL della connessione (quinto giro #170)', function (): void {
    fifthRoundAllowTarget();
    config()->set('database.connections.mysql.host', 'sbagliato.example');
    config()->set('database.connections.mysql.username', 'sbagliato');
    config()->set('database.connections.mysql.url', 'mysql://utente-url:segreto-url@db.example:3307/esempio_dati?unix_socket=/run/mysqld/mysqld.sock&ssl_ca=/etc/ssl/ca.pem');
    $archive = fifthRoundArchive();

    $exit = Artisan::call('backup:restore-test', [
        'archive' => $archive,
        '--map' => ['esempio_dati:esempio_dati_restore_test'],
        '--execute' => true,
    ]);

    expect($exit)->toBe(0);
    Process::assertRanTimes(static function (PendingProcess $process): bool {
        $command = is_array($process->command) ? $process->command : [];
        $joined = implode(' ', $command);

        return ($command[0] ?? null) === 'mysql'
            && end($command) === 'esempio_dati_restore_test'
            && in_array('--socket=/run/mysqld/mysqld.sock', $command, true)
            && in_array('--ssl-ca=/etc/ssl/ca.pem', $command, true)
            && in_array('--ssl-mode=VERIFY_CA', $command, true)
            && in_array('--user=utente-url', $command, true)
            && ! str_contains($joined, 'segreto-url')
            && ! str_contains($joined, 'sbagliato')
            && ($process->environment['MYSQL_PWD'] ?? null) === 'segreto-url';
    }, 1);
});

test('bersaglio che e database applicativo via DB_URL viene rifiutato (quinto giro #170)', function (): void {
    config()->set('database.connections.mysql.database', 'altro_database');
    config()->set('database.connections.mysql.url', 'mysql://utente:segreto@127.0.0.1:3306/esempio_dati_restore_test');
    $archive = fifthRoundArchive();

    $exit = Artisan::call('backup:restore-test', [
        'archive' => $archive,
        '--map' => ['esempio_dati:esempio_dati_restore_test'],
        '--execute' => true,
    ]);

    expect($exit)->toBe(1)
        ->and(Artisan::output())->toContain('database dell\'applicazione');
    Process::assertNothingRan();
});
