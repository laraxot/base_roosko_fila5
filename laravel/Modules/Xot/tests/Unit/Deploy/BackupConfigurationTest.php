<?php

declare(strict_types=1);

use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * Backup giornaliero con conservazione di 24 mesi (REQ-31, REQ-32 della gara Viveracqua,
 * module_quaeris_fila5#73). Prima di questi test il pacchetto era dichiarato `^9.0`, che con
 * Laravel 13 non si installa, il disco `backup` non esisteva e lo scheduling chiamava ogni notte
 * tre comandi inesistenti.
 *
 * Xot e' condiviso e `spatie/laravel-backup` lo richiede il progetto che fa il backup: dove non e'
 * installato questi test si saltano. I nomi delle classi stanno in stringhe perche' l'analisi
 * statica non pretenda il pacchetto.
 */

const BACKUP_CONFIG_CLASS = 'Spatie\\Backup\\Config\\Config';

const BACKUP_DEFAULT_STRATEGY = 'Spatie\\Backup\\Tasks\\Cleanup\\Strategies\\DefaultStrategy';

function backupPackageMissing(): bool
{
    return ! class_exists(BACKUP_CONFIG_CLASS);
}

/** Quello che il pacchetto fa all'avvio: con le chiavi della v9 muore con «Undefined array key "relative_path"». */
function parsedBackupConfig(): mixed
{
    return (new ReflectionMethod(BACKUP_CONFIG_CLASS, 'fromArray'))->invoke(null, (array) config('backup'));
}

test('la configurazione del backup e\' nel formato che spatie/laravel-backup 10 accetta', function (): void {
    expect(data_get(parsedBackupConfig(), 'backup.destination.disks'))->toBe(['backup']);
})->skip(backupPackageMissing(...), 'spatie/laravel-backup non installato');

test('la conservazione copre almeno 24 mesi e nessun tetto di spazio la accorcia', function (): void {
    $strategy = data_get(parsedBackupConfig(), 'cleanup.defaultStrategy');

    expect(config('backup.cleanup.strategy'))->toBe(BACKUP_DEFAULT_STRATEGY)
        ->and(data_get($strategy, 'keepDailyBackupsForDays'))->toBeGreaterThanOrEqual(730)
        ->and(data_get($strategy, 'keepMonthlyBackupsForMonths'))->toBeGreaterThanOrEqual(24)
        // null e non 0: con 0 la pulizia cancella tutti i backup.
        ->and(data_get($strategy, 'deleteOldestBackupsWhenUsingMoreMegabytesThan'))->toBeNull();
})->skip(backupPackageMissing(...), 'spatie/laravel-backup non installato');

test('il backup comprende le risposte dei questionari, non solo il database applicativo', function (): void {
    expect(config('backup.backup.source.databases'))
        ->toContain('mysql')
        ->toContain('user')
        ->toContain('limesurvey');
})->skip(backupPackageMissing(...), 'spatie/laravel-backup non installato');

test('il disco di destinazione del backup esiste', function (): void {
    expect(config('backup.backup.destination.disks'))->toBe(['backup'])
        ->and(config('filesystems.disks.backup'))->toBeArray()
        ->and(config('filesystems.disks.backup.driver'))->toBeIn(['local', 's3']);
})->skip(backupPackageMissing(...), 'spatie/laravel-backup non installato');

test('backup, pulizia e controllo girano ogni giorno, con i file e non solo il database', function (): void {
    $events = collect(app(Schedule::class)->events())
        ->mapWithKeys(fn (Event $event): array => [(string) $event->command => $event->getExpression()]);

    $find = fn (string $command): ?string => $events
        ->filter(fn (string $expression, string $line): bool => str_ends_with($line, $command))
        ->keys()
        ->first();

    $run = $find("'artisan' backup:run");
    $runAt = config('continuity.backup.run_at');
    if (! is_string($runAt)) {
        throw new RuntimeException('continuity.backup.run_at must be a string');
    }

    [$hour, $minute] = array_map('intval', explode(':', $runAt));

    expect($run)->not->toBeNull()
        ->and($find("'artisan' backup:clean"))->not->toBeNull()
        ->and($find("'artisan' backup:monitor"))->not->toBeNull()
        ->and($events->get((string) $run))->toBe("{$minute} {$hour} * * *");
})->skip(backupPackageMissing(...), 'spatie/laravel-backup non installato');
