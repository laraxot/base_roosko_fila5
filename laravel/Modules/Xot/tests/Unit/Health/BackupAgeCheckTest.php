<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Health;

use Illuminate\Support\Facades\Storage;
use Modules\Xot\Actions\Health\GetHealthChecksAction;
use Modules\Xot\Checks\BackupAgeCheck;
use Modules\Xot\Tests\TestCase;
use Spatie\Health\Checks\Check;
use Spatie\Health\Enums\Status;

use function Safe\touch;

uses(TestCase::class);

/*
 * module_quaeris_fila5#73 (REQ-31): l'eta' dell'ultimo backup vero sta
 * su /health, non solo la configurazione e il backup:monitor
 * giornaliero. Disco finto: nessun backup vero, nessuna evidenza.
 */

function backupAgeProduction(): void
{
    app()->detectEnvironment(static fn (): string => 'production');
    Storage::fake('backup');
    config([
        'backup.backup.name' => 'quaeris',
        'backup.backup.destination.disks' => ['backup'],
        'continuity.backup.maximum_age_days' => 1,
    ]);
}

test('backup recente: ok con eta e istante in meta', function (): void {
    backupAgeProduction();
    Storage::disk('backup')->put('quaeris/2026-12-18-01-45-00.zip', 'archivio-di-esercizio');

    $result = BackupAgeCheck::new()->run();

    expect($result->status->equals(Status::ok()))->toBeTrue()
        ->and($result->meta['maximum_age_hours'])->toBe(24)
        ->and($result->meta['age_hours'])->toBeLessThan(1)
        ->and($result->meta['last_backup_at'])->not->toBeNull();
});

test('backup oltre le 24 ore di RPO: fallisce nominando l eta', function (): void {
    backupAgeProduction();
    Storage::disk('backup')->put('quaeris/vecchio.zip', 'archivio-di-esercizio');
    touch(Storage::disk('backup')->path('quaeris/vecchio.zip'), time() - 30 * 3600);

    $result = BackupAgeCheck::new()->run();

    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->meta['age_hours'])->toBeGreaterThan(24)
        ->and($result->notificationMessage)->toContain('RPO');
});

test('nessun backup sul disco: fallisce, non dichiara ok', function (): void {
    backupAgeProduction();

    $result = BackupAgeCheck::new()->run();

    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->shortSummary)->toBe('nessun backup');
});

test('fuori dalla produzione e ok e il controllo e registrato per /health', function (): void {
    app()->detectEnvironment(static fn (): string => 'local');
    expect(BackupAgeCheck::new()->run()->status->equals(Status::ok()))->toBeTrue();

    $classes = array_map(
        static fn (Check $check): string => $check::class,
        app(GetHealthChecksAction::class)->execute(),
    );
    expect($classes)->toContain(BackupAgeCheck::class);
});
