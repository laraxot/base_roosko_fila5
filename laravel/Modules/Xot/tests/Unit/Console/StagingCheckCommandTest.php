<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Artisan;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * Quinto giro #75: APP_ENV che sembra staging con alias (Staging, staging_eu)
 * non deve uscire 0 con «niente da controllare», e l'exit 0 deve dichiarare
 * che prova la configurazione, non host/GRANT/dati reali (staging reale 0%).
 */
test('quinto giro: APP_ENV alias staging fallisce nominato', function (): void {
    foreach (['Staging', 'staging_eu', 'stg-eu'] as $env) {
        app()->detectEnvironment(static fn (): string => $env);
        expect(Artisan::call('xot:staging:check'))->toBe(1)
            ->and(Artisan::output())->toContain('APP_ENV');
    }
});

test('quinto giro: staging configurato esce 0 dichiarando cosa non prova', function (): void {
    app()->detectEnvironment(static fn (): string => 'staging');
    config([
        'app.debug' => false,
        'app.url' => 'https://staging.ente.it',
        'app.key' => 'kX9f2Qw8Zp4Lm7Rt3Vb6Ns1Hd5Jc0GaE',
        'mail.default' => 'log',
        'mail.mailers.log' => ['transport' => 'log'],
        'database.connections' => [
            'sqlite' => ['driver' => 'sqlite', 'database' => ':memory:'],
            'mysql' => [
                'driver' => 'mysql', 'host' => 'db-staging', 'port' => 3306,
                'database' => 'quaeris_data_staging', 'username' => 'quaeris_staging',
                'password' => 'password-di-prova', 'unix_socket' => '',
            ],
        ],
        'staging.database_suffix' => '_staging',
        'staging.production_databases' => ['quaeris_data'],
        'staging.production_hosts' => ['db-prod.ente.it'],
        // #396: host applicativo di produzione dichiarato, cookie host-only.
        'staging.production_app_hosts' => ['quaeris.ente.it'],
        'session.domain' => null,
        'staging.allowed_mailers' => ['log', 'array'],
        'session.secure' => true,
        'session.encrypt' => true,
        'session.http_only' => true,
        'session.same_site' => 'lax',
    ]);

    $exit = Artisan::call('xot:staging:check');
    $output = Artisan::output();
    expect($exit)->toBe(0)
        ->and($output)->toContain('Configurazione')
        ->and($output)->toContain('non prova');
});

test('quinto giro: mailer log con transport smtp nel comando fallisce nominato', function (): void {
    app()->detectEnvironment(static fn (): string => 'staging');
    config([
        'app.debug' => false,
        'app.url' => 'https://staging.ente.it',
        'app.key' => 'kX9f2Qw8Zp4Lm7Rt3Vb6Ns1Hd5Jc0GaE',
        'mail.default' => 'log',
        'mail.mailers.log' => ['transport' => 'smtp', 'host' => 'smtp.ente.it'],
        'database.connections' => [
            'sqlite' => ['driver' => 'sqlite', 'database' => ':memory:'],
            'mysql' => [
                'driver' => 'mysql', 'host' => 'db-staging', 'port' => 3306,
                'database' => 'quaeris_data_staging', 'username' => 'quaeris_staging',
                'password' => 'password-di-prova', 'unix_socket' => '',
            ],
        ],
        'staging.database_suffix' => '_staging',
        'staging.production_databases' => ['quaeris_data'],
        'staging.production_hosts' => ['db-prod.ente.it'],
        'staging.allowed_mailers' => ['log', 'array'],
        'session.secure' => true,
        'session.encrypt' => true,
        'session.http_only' => true,
        'session.same_site' => 'lax',
    ]);

    $exit = Artisan::call('xot:staging:check');
    expect($exit)->toBe(1)
        ->and(Artisan::output())->toContain('transport');
});

/* Cluster AN (#75): Laravel ammette read/write come lista di configurazioni
   e ne sceglie una a caso: ogni voce va controllata, non solo la forma singola. */
test('cluster AN: read/write a lista verso produzione fallisce nominato', function (): void {
    app()->detectEnvironment(static fn (): string => 'staging');
    config([
        'app.debug' => false,
        'app.url' => 'https://staging.ente.it',
        'app.key' => 'kX9f2Qw8Zp4Lm7Rt3Vb6Ns1Hd5Jc0GaE',
        'mail.default' => 'log',
        'mail.mailers.log' => ['transport' => 'log'],
        'database.connections' => [
            'sqlite' => ['driver' => 'sqlite', 'database' => ':memory:'],
            'mysql' => [
                'driver' => 'mysql', 'host' => 'db-staging', 'port' => 3306,
                'database' => 'quaeris_data_staging', 'username' => 'quaeris_staging',
                'password' => 'password-di-prova', 'unix_socket' => '',
                'read' => [
                    ['host' => 'db-staging'],
                    ['host' => 'db-prod.ente.it', 'database' => 'quaeris_data'],
                ],
            ],
        ],
        'staging.database_suffix' => '_staging',
        'staging.production_databases' => ['quaeris_data'],
        'staging.production_hosts' => ['db-prod.ente.it'],
        'staging.allowed_mailers' => ['log', 'array'],
        'session.secure' => true,
        'session.encrypt' => true,
        'session.http_only' => true,
        'session.same_site' => 'lax',
    ]);

    expect(Artisan::call('xot:staging:check'))->toBe(1)
        ->and(Artisan::output())->toContain('produzione');
});

/* Cluster BD (#75): alias APP_ENV con cifre o preproduction/qa/uat e
   failover senza mailer non escono verdi. */
test('cluster BD: APP_ENV staging2026 preproduction qa uat fallisce nominato', function (): void {
    foreach (['staging2026', 'preproduction', 'qa', 'uat'] as $env) {
        app()->detectEnvironment(static fn (): string => $env);
        expect(Artisan::call('xot:staging:check'))->toBe(1, $env)
            ->and(Artisan::output())->toContain('APP_ENV');
    }
});

test('cluster BD: mailer failover senza mailer in staging fallisce nominato', function (): void {
    app()->detectEnvironment(static fn (): string => 'staging');
    config([
        'app.debug' => false,
        'app.url' => 'https://staging.ente.it',
        'app.key' => 'kX9f2Qw8Zp4Lm7Rt3Vb6Ns1Hd5Jc0GaE',
        'mail.default' => 'log',
        'mail.mailers.log' => ['transport' => 'failover', 'mailers' => []],
        'database.connections' => [
            'sqlite' => ['driver' => 'sqlite', 'database' => ':memory:'],
            'mysql' => [
                'driver' => 'mysql', 'host' => 'db-staging', 'port' => 3306,
                'database' => 'quaeris_data_staging', 'username' => 'quaeris_staging',
                'password' => 'password-di-prova', 'unix_socket' => '',
            ],
        ],
        'staging.database_suffix' => '_staging',
        'staging.production_databases' => ['quaeris_data'],
        'staging.production_hosts' => ['db-prod.ente.it'],
        'staging.allowed_mailers' => ['log', 'array'],
        'session.secure' => true,
        'session.encrypt' => true,
        'session.http_only' => true,
        'session.same_site' => 'lax',
    ]);

    expect(Artisan::call('xot:staging:check'))->toBe(1)
        ->and(Artisan::output())->toContain('transport');
});
