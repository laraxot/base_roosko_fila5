<?php

declare(strict_types=1);

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Job\Models\Job;
use Modules\Job\Tests\TestCase;

uses(TestCase::class);

test('database connection works', function () {
    // Simple test to verify database connection
    expect(DB::connection())->not->toBeNull();
    expect(DB::connection()->getPdo())->not->toBeNull();
});

test('can create a simple database record without model', function () {
    // Insert diretto, senza Eloquent, sulla connessione del modulo (`job`) e sulla sua tabella della coda.
    // Prima scriveva in `users` della connessione di default: in questo progetto gli utenti stanno su `user`.
    $table = (new Job)->getTable();
    $queue = 'db-connection-test-'.Str::uuid()->toString();

    $result = DB::connection('job')->table($table)->insert([
        'queue' => $queue,
        'payload' => '{"displayName":"App\\\\Jobs\\\\ConnectionProbe"}',
        'attempts' => 0,
        'available_at' => now()->getTimestamp(),
        'created_at' => now()->getTimestamp(),
    ]);

    expect($result)->toBeTrue();

    $row = DB::connection('job')->table($table)->where('queue', $queue)->first();
    expect($row)->not->toBeNull();
    expect($row?->attempts)->toBe(0);
});
