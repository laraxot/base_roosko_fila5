<?php

declare(strict_types=1);

use Modules\Xot\Actions\Backup\VerifyBackupDumpAction;
use Modules\Xot\Tests\TestCase;

use function Safe\file_put_contents;
use function Safe\glob;
use function Safe\gzencode;
use function Safe\mkdir;
use function Safe\unlink;

uses(TestCase::class);

/*
 * Leggere tutto il dump prima di scriverlo sul database (REQ-34 della gara Viveracqua,
 * module_quaeris_fila5#169).
 *
 * Il caso che conta e' il dump troncato: un archivio scaricato a meta' da S3 si decomprime senza
 * errori fino a dove arriva, e `mysql <` lo esegue, lasciando il database per meta' vecchio e per
 * meta' nuovo. Qui il confronto con CRC32 e dimensione scritti in coda al gzip lo ferma prima.
 */

function dumpTestDir(): string
{
    $dir = storage_path('app/backup-temp/tests-verify');
    if (! is_dir($dir)) {
        mkdir($dir, 0700, true);
    }

    return $dir;
}

function writeDump(string $name, string $content): string
{
    $path = dumpTestDir().'/'.$name;
    file_put_contents($path, $content);

    return $path;
}

function sqlDumpContent(): string
{
    return '-- MySQL dump 10.19'.PHP_EOL.str_repeat('INSERT INTO t VALUES (1);'.PHP_EOL, 5_000);
}

afterEach(function (): void {
    foreach ((array) glob(dumpTestDir().'/*') as $file) {
        if (is_string($file) && is_file($file)) {
            unlink($file);
        }
    }
});

test('un dump gzip integro passa e dichiara i byte decompressi', function (): void {
    $sql = sqlDumpContent();
    $path = writeDump('integro.sql.gz', (string) gzencode($sql));

    $check = app(VerifyBackupDumpAction::class)->execute($path);

    expect($check->isValid())->toBeTrue()
        ->and($check->problem)->toBeNull()
        ->and($check->bytes)->toBe(strlen($sql));
});

test('un dump gzip troncato non passa', function (): void {
    $complete = (string) gzencode(sqlDumpContent());
    $path = writeDump('troncato.sql.gz', substr($complete, 0, (int) (strlen($complete) * 0.6)));

    $check = app(VerifyBackupDumpAction::class)->execute($path);

    expect($check->isValid())->toBeFalse()
        ->and((string) $check->problem)->toContain('incompleto');
});

test('un dump gzip con un byte cambiato non passa', function (): void {
    $complete = (string) gzencode(sqlDumpContent());
    $complete[200] = chr(ord($complete[200]) ^ 0xFF);
    $path = writeDump('corrotto.sql.gz', $complete);

    $check = app(VerifyBackupDumpAction::class)->execute($path);

    expect($check->isValid())->toBeFalse()
        ->and((string) $check->problem)->not->toBe('');
});

test('un dump in chiaro passa, e il comando lo dice per quello che e\'', function (): void {
    $sql = sqlDumpContent();
    $path = writeDump('in-chiaro.sql', $sql);

    $check = app(VerifyBackupDumpAction::class)->execute($path);

    expect($check->isValid())->toBeTrue()
        ->and($check->bytes)->toBe(strlen($sql));
});

test('un dump vuoto non passa', function (): void {
    $path = writeDump('vuoto.sql.gz', '');

    $check = app(VerifyBackupDumpAction::class)->execute($path);

    expect($check->isValid())->toBeFalse()
        ->and((string) $check->problem)->toContain('vuoto');
});

test('un dump che non c\'e\' non passa', function (): void {
    $check = app(VerifyBackupDumpAction::class)->execute(dumpTestDir().'/mai-esistito.sql.gz');

    expect($check->isValid())->toBeFalse()
        ->and((string) $check->problem)->toContain('non trovato');
});

test('gzip o no lo dicono i primi due byte, non il nome del file', function (): void {
    $gz = writeDump('senza-estensione', (string) gzencode('-- MySQL dump'));
    $plain = writeDump('bugiardo.sql.gz', '-- MySQL dump');

    expect(VerifyBackupDumpAction::isGzip($gz))->toBeTrue()
        ->and(VerifyBackupDumpAction::isGzip($plain))->toBeFalse();
});
