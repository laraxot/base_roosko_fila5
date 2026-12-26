<?php

declare(strict_types=1);

use function Safe\file_get_contents;

/*
 * module_quaeris_fila5#165: la conservazione dei log di accesso e delle attivita' e' un solo valore. Lo legge da `LOG_RETENTION_DAYS`
 * la config dell'applicazione (default 365 giorni = 12 mesi della privacy policy) e la config del modulo User la riprende da li',
 * senza una seconda variabile. Fail-closed: un valore invalido (0, negativo, non numerico) ricade sui 365 dichiarati, non su
 * "1 giorno" come faceva `max(1, (int) ...)`: un refuso in `.env` non deve svuotare il registro al primo prune.
 */

test('the application config reads one variable and falls back to the declared retention when invalid', function (string $file): void {
    $path = dirname(__DIR__, 5).$file;
    $source = file_get_contents($path);

    // Una sola variabile, e mai il vecchio `max(1, (int) ...)` che portava un refuso a 1 giorno.
    expect(substr_count($source, "env('LOG_RETENTION_DAYS', 365)"))->toBe(1, $file)
        ->and(str_contains($source, 'max(1, (int)'))->toBeFalse($file);

    // Il comportamento, non la forma del sorgente: dal D88/D111 la config dell'applicazione canonizza
    // la variabile prima di validarla e la stringa `filter_var(env(...` cercata qui non c'era piu'.
    // Tetto tecnico 36500: un intero enorme darebbe una soglia con anno negativo che il database non
    // confronta (retention infinita in silenzio), quindi ricade sui 365 come gli altri valori invalidi.
    $previous = [array_key_exists('LOG_RETENTION_DAYS', $_ENV), $_ENV['LOG_RETENTION_DAYS'] ?? null];
    try {
        foreach ([
            '730' => 730,
            '1' => 1,
            '36500' => 36500,
            '36501' => 365,
            '0' => 365,
            '-5' => 365,
            'abc' => 365,
        ] as $raw => $expected) {
            $_ENV['LOG_RETENTION_DAYS'] = (string) $raw;
            $config = require $path;
            expect(data_get($config, 'delete_records_older_than_days'))->toBe($expected, $file.' con '.$raw);
        }
    } finally {
        if ($previous[0]) {
            $_ENV['LOG_RETENTION_DAYS'] = $previous[1];
        } else {
            unset($_ENV['LOG_RETENTION_DAYS']);
        }
    }
})->with([
    'config dell\'applicazione' => ['/config/activitylog.php'],
    'config del tenant localhost' => ['/config/localhost/activitylog.php'],
]);

test('environment retention keeps integral host values in range and rejects booleans', function (): void {
    $path = dirname(__DIR__, 5).'/config/activitylog.php';
    $previous = [array_key_exists('LOG_RETENTION_DAYS', $_ENV), $_ENV['LOG_RETENTION_DAYS'] ?? null];

    try {
        foreach ([
            [730.0, 730],
            [1.0, 1],
            [36500.0, 36500],
            [36501.0, 365],
            [730.5, 365],
            ['730.0', 730],
            ['730.50', 365],
            [0.0, 365],
            [-2.0, 365],
            [1.0e100, 365],
            [true, 365],
            [false, 365],
            ['true', 365],
            ['(true)', 365],
        ] as [$raw, $expected]) {
            $_ENV['LOG_RETENTION_DAYS'] = $raw;
            $config = require $path;

            expect(data_get($config, 'delete_records_older_than_days'))->toBe($expected)
                ->and(data_get($config, 'clean_after_days'))->toBe($expected);
        }
    } finally {
        if ($previous[0]) {
            $_ENV['LOG_RETENTION_DAYS'] = $previous[1];
        } else {
            unset($_ENV['LOG_RETENTION_DAYS']);
        }
    }
});

test('the access log retention is taken from the activity log value, not from a second variable', function (): void {
    $config = file_get_contents(dirname(__DIR__, 5).'/Modules/User/config/retention.php');

    // Valore grezzo validato: `config()->integer()` lancia su stringa/float
    // mentre la configurazione si carica, cioe' l'applicazione non parte.
    expect($config)->toContain("config('activitylog.delete_records_older_than_days', 365)")
        ->and($config)->not->toContain('= config()->integer(')
        ->and($config)->toContain('\\is_int($authenticationLogDays)')
        ->and($config)->toContain('$authenticationLogDays <= 36500')
        // D17: la sola env ammessa qui e' la visibilita' super-admin, non una seconda retention.
        ->and($config)->not->toContain("[\'LOG_RETENTION")
        ->and($config)->toContain('LOG_SUPER_ADMIN_SEES_ALL_LOGS');
});

test('the localhost configuration does not turn boolean environment values into one day of retention', function (): void {
    $path = dirname(__DIR__, 5).'/config/localhost/activitylog.php';
    $previous = [array_key_exists('LOG_RETENTION_DAYS', $_ENV), $_ENV['LOG_RETENTION_DAYS'] ?? null];

    try {
        foreach ([
            [true, 365],
            [false, 365],
            ['true', 365],
            ['(true)', 365],
            ['false', 365],
            ['(false)', 365],
            [730.0, 730],
            [36500.0, 36500],
            [36501.0, 365],
            [730.5, 365],
        ] as [$raw, $expected]) {
            $_ENV['LOG_RETENTION_DAYS'] = $raw;
            $config = require $path;

            expect(data_get($config, 'delete_records_older_than_days'))->toBe($expected);
        }
    } finally {
        if ($previous[0]) {
            $_ENV['LOG_RETENTION_DAYS'] = $previous[1];
        } else {
            unset($_ENV['LOG_RETENTION_DAYS']);
        }
    }
});
