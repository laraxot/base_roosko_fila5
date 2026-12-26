<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

/*
 * Quattro tenant avevano rinominato la connessione utenti in `user` lasciando il broker su `liveuser_general`:
 * il recupero password rispondeva 500 (#1293).
 */
test('every tenant password broker uses a connection the tenant defines', function (): void {
    $checked = 0;

    foreach (File::allFiles(base_path('config')) as $file) {
        $databaseFile = $file->getPath().'/database.php';
        if ($file->getFilename() !== 'auth.php' || ! is_file($databaseFile)) {
            continue;
        }

        /** @var array<string, mixed> $auth */
        $auth = require $file->getPathname();
        /** @var array<string, mixed> $database */
        $database = require $databaseFile;
        $connection = data_get($auth, 'passwords.users.connection');
        if (! is_string($connection)) {
            continue;
        }

        expect(data_get($database, 'connections'))->toHaveKey($connection, message: $file->getRelativePathname());
        $checked++;
    }

    expect($checked)->toBeGreaterThan(0);
});
