<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Artisan;
use Modules\Xot\Console\Commands\DatabaseBackUpCommand;
use Modules\Xot\Tests\TestCase;
use Webmozart\Assert\Assert;

use function Safe\file_get_contents;
use function Safe\file_put_contents;
use function Safe\fileperms;
use function Safe\getmypid;
use function Safe\gzdecode;
use function Safe\mkdir;
use function Safe\rmdir;
use function Safe\symlink;
use function Safe\tempnam;
use function Safe\unlink;

uses(TestCase::class);

test('dumpCommand separa i valori senza shell e tiene la password fuori da argv', function (): void {
    $method = new ReflectionMethod(DatabaseBackUpCommand::class, 'dumpCommand');
    $line = $method->invoke(
        new DatabaseBackUpCommand,
        'db user;echo-iniettato',
        '127.0.0.1',
        3307,
        'quaeris',
        '/tmp/defaults-di-prova.cnf',
    );

    expect($line)->toBe([
        'mysqldump',
        '--defaults-extra-file=/tmp/defaults-di-prova.cnf',
        '--user=db user;echo-iniettato',
        '--host=127.0.0.1',
        '--single-transaction',
        '--port=3307',
        'quaeris',
    ]);
});

test('la compressione conserva solo stdout e segnala dump falliti o vuoti', function (): void {
    $method = new ReflectionMethod(DatabaseBackUpCommand::class, 'compressDump');
    $path = tempnam(sys_get_temp_dir(), 'dump-test');
    try {
        $command = new DatabaseBackUpCommand;
        $php = [PHP_BINARY, '-r'];
        expect($method->invoke($command, [...$php, 'fwrite(STDERR, "warning"); echo "SQL";'], $path))->toBe(0);
        expect(gzdecode(file_get_contents($path)))->toBe('SQL');
        expect($method->invoke($command, [...$php, 'echo "partial"; exit(2);'], $path))->toBe(2);
        expect($method->invoke($command, [...$php, 'exit(0);'], $path))->toBe(1);
    } finally {
        unlink($path);
    }
});

test('il file delle credenziali nasce 0600 e la password non si rompe con le virgolette', function (): void {
    $method = new ReflectionMethod(DatabaseBackUpCommand::class, 'writeDefaultsFile');
    $path = $method->invoke(new DatabaseBackUpCommand, 'parola"con\\virgolette');

    Assert::string($path);

    try {
        expect(fileperms($path) & 0o777)->toBe(0o600)
            ->and(file_get_contents($path))->toContain('[client]')
            ->and(file_get_contents($path))->toContain('password="parola\\"con\\\\virgolette"');
    } finally {
        unlink($path);
    }
});

/*
 * Quinto giro #73 — il dump legacy apparentemente vero: DB_URL/socket che
 * scavalcano host e database dichiarati, password con newline che inietta
 * opzioni nel file credenziali, database che sembra un'opzione mysqldump,
 * directory/file symlink verso public. Deve fallire nominato prima di
 * eseguire mysqldump, senza password in argv o nei messaggi.
 */
test('quinto giro: database:backup rifiuta DB_URL e unix_socket che scavalcano la dichiarazione', function (): void {
    config([
        'database.connections.mysql.username' => 'backup_user',
        'database.connections.mysql.password' => 'password-di-prova',
        'database.connections.mysql.host' => 'db-produzione',
        'database.connections.mysql.database' => 'quaeris_data',
        'database.connections.mysql.port' => 3306,
        'database.connections.mysql.url' => 'mysql://utente@db-altro/altro_db',
        'database.connections.mysql.unix_socket' => '',
    ]);
    expect(Artisan::call('database:backup'))->toBe(1)
        ->and(Artisan::output())->toContain('DB_URL');

    config([
        'database.connections.mysql.url' => null,
        'database.connections.mysql.unix_socket' => '/var/run/mysqld/mysqld.sock',
    ]);
    expect(Artisan::call('database:backup'))->toBe(1)
        ->and(Artisan::output())->toContain('unix_socket');
});

test('quinto giro: database:backup rifiuta password con newline e database-opzione', function (): void {
    config([
        'database.connections.mysql.username' => 'backup_user',
        'database.connections.mysql.password' => "password\n[client]\nhost=db-altro",
        'database.connections.mysql.host' => 'db-produzione',
        'database.connections.mysql.database' => 'quaeris_data',
        'database.connections.mysql.port' => 3306,
        'database.connections.mysql.url' => null,
        'database.connections.mysql.unix_socket' => '',
    ]);
    $exit = Artisan::call('database:backup');
    $output = Artisan::output();
    expect($exit)->toBe(1)
        ->and($output)->toContain('password')
        ->and($output)->not->toContain('db-altro');

    config([
        'database.connections.mysql.password' => 'password-di-prova',
        'database.connections.mysql.database' => '--result-file=/tmp/dump.sql',
    ]);
    expect(Artisan::call('database:backup'))->toBe(1)
        ->and(Artisan::output())->toContain('database');
});

test('quinto giro: directory backup symlink a public e file preesistente symlink vengono rifiutati', function (): void {
    $base = sys_get_temp_dir().'/quaeris-legacy-'.getmypid();
    $public = $base.'-public';
    $link = $base.'-link';
    foreach ([$link] as $path) {
        if (is_link($path) || file_exists($path)) {
            unlink($path);
        }
    }
    if (! is_dir($public)) {
        mkdir($public, 0o770, true);
    }
    symlink($public, $link);

    try {
        $method = new ReflectionMethod(DatabaseBackUpCommand::class, 'ensureBackupDirectory');
        $problem = $method->invoke(new DatabaseBackUpCommand, $link);
        expect($problem)->toBeString()->toContain('symlink');

        $target = $public.'/bersaglio.txt';
        file_put_contents($target, 'intatto');
        $fileLink = $base.'-file.gz';
        if (is_link($fileLink) || file_exists($fileLink)) {
            unlink($fileLink);
        }
        symlink($target, $fileLink);
        try {
            $prepare = new ReflectionMethod(DatabaseBackUpCommand::class, 'prepareBackupFile');
            $problem = $prepare->invoke(new DatabaseBackUpCommand, $fileLink);
            expect($problem)->toBeString()->toContain('symlink')
                ->and(file_get_contents($target))->toBe('intatto');
        } finally {
            unlink($fileLink);
            unlink($target);
        }

        $newFile = $base.'-nuovo.gz';
        if (file_exists($newFile)) {
            unlink($newFile);
        }
        try {
            $prepare = new ReflectionMethod(DatabaseBackUpCommand::class, 'prepareBackupFile');
            expect($prepare->invoke(new DatabaseBackUpCommand, $newFile))->toBeNull()
                ->and(fileperms($newFile) & 0o777)->toBe(0o600);
        } finally {
            if (file_exists($newFile)) {
                unlink($newFile);
            }
        }
    } finally {
        unlink($link);
        rmdir($public);
    }
});
