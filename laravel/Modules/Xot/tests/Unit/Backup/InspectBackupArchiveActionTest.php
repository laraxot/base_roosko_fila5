<?php

declare(strict_types=1);

use Modules\Xot\Actions\Backup\InspectBackupArchiveAction;
use Modules\Xot\Tests\TestCase;

use function Safe\file_put_contents;
use function Safe\glob;
use function Safe\gzencode;
use function Safe\mkdir;
use function Safe\unlink;

uses(TestCase::class);

/*
 * Guardare dentro l'archivio prima di ripristinare (REQ-34 della gara Viveracqua,
 * module_quaeris_fila5#169). Senza questo passo il runbook sovrascriveva il database con un
 * `mysql < dump` e scopriva solo dopo che il dump era vuoto, cifrato con un'altra password o
 * assente. Ogni caso qui sotto e' un archivio vero, costruito nel test con ZipArchive.
 */

function restoreTestDir(): string
{
    $dir = storage_path('app/backup-temp/tests-inspect');
    if (! is_dir($dir)) {
        mkdir($dir, 0700, true);
    }

    return $dir;
}

/** @param array<string, string> $entries nome della voce => contenuto */
function makeArchive(string $name, array $entries): string
{
    $path = restoreTestDir().'/'.$name;
    if (is_file($path)) {
        unlink($path);
    }

    $zip = new ZipArchive;
    $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
    foreach ($entries as $entry => $content) {
        $zip->addFromString($entry, $content);
    }
    $zip->close();

    return $path;
}

afterEach(function (): void {
    foreach ((array) glob(restoreTestDir().'/*') as $file) {
        if (is_string($file) && is_file($file)) {
            unlink($file);
        }
    }
});

test('un archivio con il dump della connessione e\' ripristinabile', function (): void {
    $path = makeArchive('ok.zip', [
        'db-dumps/mysql-database.sql.gz' => (string) gzencode('-- MySQL dump 10.19'.PHP_EOL.'CREATE TABLE t (id int);'),
        'storage/app/uno.txt' => 'un file qualunque',
    ]);

    $data = app(InspectBackupArchiveAction::class)->execute($path);

    expect($data->problems)->toBe([])
        ->and($data->isRestorable())->toBeTrue()
        ->and($data->databaseDumps)->toHaveKey('db-dumps/mysql-database.sql.gz')
        ->and($data->fileCount)->toBe(1)
        ->and($data->encrypted)->toBeFalse()
        ->and($data->dumpForDatabase('database'))->toBe('db-dumps/mysql-database.sql.gz')
        ->and($data->dumpForDatabase('mysql'))->toBeNull();
});

test('un dump in chiaro va bene quanto uno compresso', function (): void {
    $path = makeArchive('plain.zip', [
        'db-dumps/limesurvey-database.sql' => '/*!40101 SET NAMES utf8mb4 */;'.PHP_EOL.'INSERT INTO a VALUES (1);',
    ]);

    $data = app(InspectBackupArchiveAction::class)->execute($path);

    expect($data->isRestorable())->toBeTrue()
        ->and($data->dumpForDatabase('database'))->toBe('db-dumps/limesurvey-database.sql');
});

test('un archivio senza dump non ripristina niente', function (): void {
    $path = makeArchive('solo-file.zip', ['storage/app/uno.txt' => 'un file qualunque']);

    $data = app(InspectBackupArchiveAction::class)->execute($path);

    expect($data->isRestorable())->toBeFalse()
        ->and($data->databaseDumps)->toBe([])
        ->and(implode(' ', $data->problems))->toContain('Nessun dump');
});

test('un dump vuoto e\' un problema, non un backup', function (): void {
    $path = makeArchive('dump-vuoto.zip', ['db-dumps/mysql-database.sql.gz' => '']);

    $data = app(InspectBackupArchiveAction::class)->execute($path);

    expect($data->isRestorable())->toBeFalse()
        ->and(implode(' ', $data->problems))->toContain('vuoto');
});

test('un dump che non comincia ne\' come gzip ne\' come SQL non si ripristina', function (): void {
    $path = makeArchive('dump-strano.zip', ['db-dumps/mysql-database.sql.gz' => 'pagina HTML di errore del bucket']);

    $data = app(InspectBackupArchiveAction::class)->execute($path);

    expect($data->isRestorable())->toBeFalse()
        ->and(implode(' ', $data->problems))->toContain('non comincia');
});

test('un file che non e\' uno zip viene detto, non interpretato', function (): void {
    $path = restoreTestDir().'/non-uno-zip.zip';
    file_put_contents($path, 'questo non e\' un archivio');

    $data = app(InspectBackupArchiveAction::class)->execute($path);

    expect($data->isRestorable())->toBeFalse()
        ->and(implode(' ', $data->problems))->toContain('non si apre');
});

test('un archivio che non c\'e\' non diventa un ripristino', function (): void {
    $data = app(InspectBackupArchiveAction::class)->execute(restoreTestDir().'/mai-esistito.zip');

    expect($data->isRestorable())->toBeFalse()
        ->and(implode(' ', $data->problems))->toContain('non trovato');
});

test('due dump dello stesso database non si scelgono da soli', function (): void {
    $dump = (string) gzencode('-- MySQL dump');
    $path = makeArchive('ambiguo.zip', [
        'db-dumps/mysql-user.sql.gz' => $dump,
        'db-dumps/mysql-limesurvey_user.sql.gz' => $dump,
    ]);

    $data = app(InspectBackupArchiveAction::class)->execute($path);

    expect($data->isRestorable())->toBeTrue()
        ->and($data->dumpForDatabase('user'))->toBe('db-dumps/mysql-user.sql.gz')
        ->and($data->dumpForDatabase('limesurvey_user'))->toBe('db-dumps/mysql-limesurvey_user.sql.gz');
});

test('la scelta implicita del dump e per database esatto, non per sottostringa della connessione (terzo giro #169)', function (): void {
    $dump = (string) gzencode('-- MySQL dump\nCREATE TABLE t (id int);');
    $path = makeArchive('tre-db.zip', [
        'db-dumps/mysql-quaeris_data.sql.gz' => $dump,
        'db-dumps/mysql-quaeris_user.sql.gz' => $dump,
        'db-dumps/mysql-quaeris_limesurvey.sql.gz' => $dump,
    ]);

    $data = app(InspectBackupArchiveAction::class)->execute($path);

    expect($data->isRestorable())->toBeTrue()
        ->and($data->dumpForDatabase('quaeris_data'))->toBe('db-dumps/mysql-quaeris_data.sql.gz')
        ->and($data->dumpForDatabase('mysql'))->toBeNull()
        ->and($data->dumpForDatabase('user'))->toBeNull()
        ->and($data->dumpForDatabase('data'))->toBeNull();
});

test('due dump dello stesso database rendono l archivio ambiguo (terzo giro #169)', function (): void {
    $dump = (string) gzencode('-- MySQL dump\nCREATE TABLE t (id int);');
    $path = makeArchive('ambiguo-db.zip', [
        'db-dumps/mysql-quaeris_data.sql.gz' => $dump,
        'db-dumps/mariadb-quaeris_data.sql.gz' => $dump,
    ]);

    $data = app(InspectBackupArchiveAction::class)->execute($path);

    expect($data->isRestorable())->toBeFalse()
        ->and(implode(' ', $data->problems))->toContain('ambig');
});
