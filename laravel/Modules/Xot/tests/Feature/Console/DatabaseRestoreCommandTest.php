<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Feature\Console;

use Illuminate\Console\OutputStyle;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Mockery;
use Modules\Xot\Console\Commands\DatabaseRestoreCommand;
use Modules\Xot\Tests\Support\BackupArchiveFixture as Fixture;
use Modules\Xot\Tests\TestCase;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;

use function Safe\chmod;
use function Safe\file_put_contents;
use function Safe\gzencode;
use function Safe\mkdir;
use function Safe\putenv;
use function Safe\rmdir;
use function Safe\unlink;

uses(TestCase::class);

/*
 * module_quaeris_fila5#169, terzo giro QA avversaria: il dry-run di
 * `database:restore` deve verificare davvero tutto il dump (gzip integro,
 * istruzioni che non escano dal database, almeno una CREATE TABLE) e la
 * scelta implicita del dump deve essere per database esatto: con tre dump
 * `mysql-<database>` la connessione `mysql` non sceglie nulla da sola, e un
 * unico dump di un altro database non finisce sulla connessione sbagliata.
 * Solo dry-run qui: nessun ripristino reale, nessun processo mysql.
 */

beforeEach(function (): void {
    config()->set('backup.backup.password', Fixture::PASSWORD);
    config()->set('database.connections.mysql.driver', 'mysql');
    config()->set('database.connections.mysql.database', 'quaeris_data');
    config()->set('database.connections.mysql.host', '127.0.0.1');
    config()->set('database.connections.mysql.port', '3306');
    config()->set('database.connections.mysql.username', 'utente');
    config()->set('database.connections.mysql.password', 'segreto-del-server');
    config()->set('database.connections.mysql.url', null);
    config()->set('database.connections.mysql.unix_socket', '');
    config()->set('database.connections.mysql.options', []);
});

afterEach(function (): void {
    Fixture::cleanup();
});

function databaseRestoreArchive(string $sql, string $database = 'quaeris_data'): string
{
    return Fixture::make(['db-dumps/mysql-'.$database.'.sql.gz' => gzencode($sql)]);
}

test('dry-run verifica tutto il dump: gzip troncato dopo la testa non passa (#169)', function (): void {
    $gz = gzencode("-- MySQL dump\nCREATE TABLE t (id int);\n".str_repeat("INSERT INTO t VALUES (1);\n", 5_000));
    $archive = Fixture::make(['db-dumps/mysql-quaeris_data.sql.gz' => substr($gz, 0, intdiv(strlen($gz), 2))]);

    $exit = Artisan::call('database:restore', ['archive' => $archive, '--connection' => 'mysql', '--dry-run' => true]);

    expect($exit)->toBe(1)
        ->and(Artisan::output())->not->toContain('Prova a vuoto');
});

test('dry-run rifiuta istruzioni che escono dal database e dump senza tabelle (#169)', function (string $sql): void {
    $archive = databaseRestoreArchive($sql);

    $exit = Artisan::call('database:restore', ['archive' => $archive, '--connection' => 'mysql', '--dry-run' => true]);

    expect($exit)->toBe(1)
        ->and(Artisan::output())->not->toContain('Prova a vuoto');
})->with([
    'USE sulla stessa riga' => ["CREATE TABLE t (id int); USE altro_db;\n"],
    'tabella qualificata' => ["CREATE TABLE altro_db.t (id int);\n"],
    'nessuna CREATE TABLE' => ["-- dump vuoto\n"],
    'CREATE TABLE solo in commento e stringa (quarto giro)' => ["-- CREATE TABLE finta (id int);\nINSERT INTO t VALUES ('CREATE TABLE finta2 (id int)');\n"],
    'CREATE TABLE solo nel corpo di una procedura (quarto giro)' => ['CREATE PROCEDURE p() BEGIN CREATE TABLE dentro (id int); END;'],
    'USE dopo DELIMITER personalizzato (quarto giro)' => ["DELIMITER $$\nUSE altro_db$$\nCREATE TABLE t (id int)$$\n"],
]);

test('dry-run con dump integro del database esatto passa e non scrive (#169)', function (): void {
    $archive = databaseRestoreArchive("CREATE TABLE t (id int);\nINSERT INTO t VALUES (1);\n");

    $exit = Artisan::call('database:restore', ['archive' => $archive, '--connection' => 'mysql', '--dry-run' => true]);

    expect($exit)->toBe(0)
        ->and(Artisan::output())->toContain('Prova a vuoto');
});

test('un unico dump di un altro database non si ripristina sulla connessione sbagliata (#169)', function (): void {
    $archive = databaseRestoreArchive("CREATE TABLE t (id int);\n", 'quaeris_limesurvey');

    $exit = Artisan::call('database:restore', ['archive' => $archive, '--connection' => 'mysql', '--dry-run' => true]);

    expect($exit)->toBe(1)
        ->and(Artisan::output())->toContain('--dump');
});

test('--dump accetta il nome esatto del database nell archivio, come dice il runbook (#169)', function (): void {
    $archive = Fixture::make([
        'db-dumps/mysql-quaeris_data.sql.gz' => gzencode("CREATE TABLE t (id int);\n"),
        'db-dumps/mysql-quaeris_user.sql.gz' => gzencode("CREATE TABLE u (id int);\n"),
        'db-dumps/mysql-quaeris_limesurvey.sql.gz' => gzencode("CREATE TABLE l (id int);\n"),
    ]);

    $exit = Artisan::call('database:restore', [
        'archive' => $archive, '--connection' => 'mysql', '--dump' => 'quaeris_data', '--dry-run' => true,
    ]);

    expect($exit)->toBe(0)
        ->and(Artisan::output())->toContain('db-dumps/mysql-quaeris_data.sql.gz');
});

test('database di connessione che sembra un opzione mysql chiude prima di scrivere (quarto giro #170)', function (): void {
    config()->set('database.connections.mysql.database', '--init-command=USE altro_db');
    $archive = databaseRestoreArchive("CREATE TABLE t (id int);\n");

    $exit = Artisan::call('database:restore', [
        'archive' => $archive, '--connection' => 'mysql', '--dump' => 'quaeris_data', '--dry-run' => true,
    ]);

    expect($exit)->toBe(1)->and(Artisan::output())->not->toContain('Prova a vuoto');
});

test('ripristino vero senza tabelle attese nel bersaglio non e un successo (quarto giro #170)', function (array $restored, int $expectedExit): void {
    // mysql finto in PATH: esce bene e consuma lo stdin, nessun server vero.
    $binDir = sys_get_temp_dir().'/quaeris-fake-mysql-'.uniqid('', true);
    mkdir($binDir, 0700, true);
    file_put_contents($binDir.'/mysql', "#!/bin/sh\ncat >/dev/null\nexit 0\n");
    chmod($binDir.'/mysql', 0755);
    $oldPath = (string) getenv('PATH');
    putenv('PATH='.$binDir.':'.$oldPath);
    $_SERVER['PATH'] = $binDir.':'.$oldPath;
    $_ENV['PATH'] = $binDir.':'.$oldPath;

    $connection = Mockery::mock();
    $connection->shouldReceive('usingWritePdo')->andReturnUsing(
        static fn (callable $callback): mixed => $callback($connection)
    );
    $connection->shouldReceive('select')->andReturn(
        array_map(static fn (mixed $name): object => (object) ['name' => is_string($name) ? $name : ''], $restored)
    );
    DB::shouldReceive('connection')->andReturn($connection);
    DB::shouldReceive('disconnect')->andReturnNull();
    DB::shouldReceive('purge')->andReturnNull();
    DB::shouldReceive('getConnections')->andReturn([]);

    try {
        $archive = databaseRestoreArchive("CREATE TABLE t (id int);\nINSERT INTO t VALUES (1);\n");
        $exit = Artisan::call('database:restore', ['archive' => $archive, '--connection' => 'mysql']);
    } finally {
        putenv('PATH='.$oldPath);
        $_SERVER['PATH'] = $oldPath;
        $_ENV['PATH'] = $oldPath;
        unlink($binDir.'/mysql');
        rmdir($binDir);
    }

    expect($exit)->toBe($expectedExit);
    if ($expectedExit === 0) {
        expect(Artisan::output())->toContain('verifica post-ripristino superata');
    } else {
        expect(Artisan::output())->toContain('Verifica post-ripristino fallita')
            ->not->toContain('completato in');
    }
})->with([
    'tabelle attese presenti' => [['t'], 0],
    'mysql bene ma nessuna tabella creata' => [[], 1],
]);

test('dry-run sceglie il dump del database dichiarato da DB_URL, non dai default (quarto giro #169)', function (): void {
    // Laravel fa vincere `url` su host/database/username: se il comando
    // leggesse solo i campi singoli ripristinerebbe sul database sbagliato.
    config()->set('database.connections.mysql.database', 'database_sbagliato');
    config()->set('database.connections.mysql.url', 'mysql://utente-url:segreto-url@127.0.0.1:3306/quaeris_data');
    $archive = databaseRestoreArchive("CREATE TABLE t (id int);\n");

    $exit = Artisan::call('database:restore', ['archive' => $archive, '--connection' => 'mysql', '--dry-run' => true]);

    expect($exit)->toBe(0)
        ->and(Artisan::output())->toContain('database `quaeris_data`')
        ->and(Artisan::output())->not->toContain('segreto-url');
});

test('il file di opzioni usa il socket della connessione, non TCP (quarto giro #169)', function (): void {
    config()->set('database.connections.mysql.unix_socket', '/run/mysqld/mysqld.sock');
    $command = new DatabaseRestoreCommand;
    $credentials = new \ReflectionMethod($command, 'credentials');
    $options = new \ReflectionMethod($command, 'optionsFileContent');

    $content = $options->invoke($command, $credentials->invoke($command, 'mysql'));

    expect($content)->toContain('protocol=SOCKET')
        ->toContain('socket="/run/mysqld/mysqld.sock"')
        ->not->toContain('host=');
});

test('la conferma di produzione non si aggira con varianti del nome ambiente (quarto giro #169)', function (string $env, bool $expected): void {
    app()->instance('env', $env);
    $command = new DatabaseRestoreCommand;
    $command->setLaravel(app());
    $input = new ArrayInput(['archive' => 'a.zip'], $command->getDefinition());
    $command->setInput($input);
    $command->setOutput(new OutputStyle($input, new BufferedOutput));
    $confirmed = new \ReflectionMethod($command, 'confirmedForEnvironment');

    expect($confirmed->invoke($command, 'quaeris_data'))->toBe($expected);
})->with([
    'production esatto' => ['production', false],
    'Production con maiuscola' => ['Production', false],
    'PRODUCTION tutto maiuscolo' => ['PRODUCTION', false],
    'prod-1' => ['prod-1', false],
    'ambiente sconosciuto' => ['homologation', false],
    'staging dichiarato' => ['staging', true],
    'local dichiarato' => ['local', true],
    'testing dichiarato' => ['testing', true],
]);
