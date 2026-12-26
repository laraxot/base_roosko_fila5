<?php

declare(strict_types=1);

use Illuminate\Database\Connection;
use Illuminate\Database\Connectors\ConnectionFactory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\Job\Tests\TestCase;

uses(TestCase::class);

/*
 * failed_jobs con la colonna «char(36)» al posto di «uuid» (produzione, 14/12/2026): 321 email rifiutate da Resend per la
 * quota giornaliera non sono finite tra i job falliti e si sono perse. La create owner (che ha assorbito la riparazione) rinomina la colonna.
 */
function jobFailedJobsMigration(): object
{
    $migration = require dirname(__DIR__, 2).'/database/migrations/2026_12_16_140201_create_failed_jobs_table.php';
    if (! is_object($migration) || ! method_exists($migration, 'up')) {
        throw new RuntimeException('Migrazione non valida');
    }

    return $migration;
}

beforeEach(function (): void {
    config(['database.connections.job' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]);
    DB::purge('job');
    DB::extend('job', static function (array $config, string $name): Connection {
        /** @var ConnectionFactory $factory */
        $factory = app('db.factory');

        return $factory->make($config, $name);
    });
});

test('a failed_jobs table with the broken char(36) column gets a real uuid column, rows kept', function (): void {
    DB::connection('job')->statement('create table failed_jobs (id integer primary key autoincrement, "char(36)" varchar not null, connection text, queue text, payload text, exception text, failed_at datetime)');
    DB::connection('job')->table('failed_jobs')->insert(['char(36)' => 'old-uuid', 'connection' => 'database', 'queue' => 'default', 'payload' => '{}', 'exception' => 'x']);

    $migration = jobFailedJobsMigration();
    if (method_exists($migration, 'up')) {
        $migration->up();
        $migration->up();
    }

    expect(Schema::connection('job')->hasColumn('failed_jobs', 'uuid'))->toBeTrue()
        ->and(Schema::connection('job')->hasColumn('failed_jobs', 'char(36)'))->toBeFalse()
        ->and(DB::connection('job')->table('failed_jobs')->value('uuid'))->toBe('old-uuid');
});

test('a correct failed_jobs table is left alone', function (): void {
    DB::connection('job')->statement('create table failed_jobs (id integer primary key autoincrement, uuid varchar not null, connection text, queue text, payload text, exception text, failed_at datetime)');

    $migration = jobFailedJobsMigration();
    if (method_exists($migration, 'up')) {
        $migration->up();
    }

    expect(Schema::connection('job')->getColumnListing('failed_jobs'))->toBe(['id', 'uuid', 'connection', 'queue', 'payload', 'exception', 'failed_at']);
});
