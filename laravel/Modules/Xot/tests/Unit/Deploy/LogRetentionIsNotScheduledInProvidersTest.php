<?php

declare(strict_types=1);

use function Safe\file_get_contents;
use function Safe\glob;

/*
 * La conservazione dei log si pianifica solo in routes/console.php dell'applicazione. LogRetentionScheduleTest conta gli eventi
 * a runtime, ma un provider che schedula dietro una condizione (`if (array_key_exists('activitylog:clean', Artisan::all()))`)
 * non li aggiunge nel test e li aggiunge in produzione: due schedule dello stesso comando, una senza `--force` che non cancella
 * nulla. Qui si guarda il sorgente dei provider, senza avviare l'applicazione. I commenti non contano.
 */

/**
 * @return list<string> provider che nominano nel codice un comando di conservazione dei log
 */
function providersSchedulingLogRetention(): array
{
    $providers = array_merge(
        glob(dirname(__DIR__, 4).'/*/app/Providers/*.php'),
        glob(dirname(__DIR__, 4).'/*/app/Providers/*/*.php'),
    );

    $offenders = [];
    foreach ($providers as $provider) {
        if (! is_string($provider)) {
            continue;
        }

        $strings = '';
        foreach (token_get_all(file_get_contents($provider)) as $token) {
            if (is_array($token) && $token[0] === T_CONSTANT_ENCAPSED_STRING) {
                $strings .= $token[1].' ';
            }
        }

        if (str_contains($strings, 'activitylog:clean') || (str_contains($strings, 'model:prune') && str_contains(file_get_contents($provider), 'AuthenticationLog'))) {
            $offenders[] = basename(dirname($provider, 3)).'/'.basename($provider);
        }
    }

    return $offenders;
}

test('no module provider schedules the log retention commands', function (): void {
    $offenders = providersSchedulingLogRetention();

    expect($offenders)->toBe([], 'la retention va solo in routes/console.php: '.implode(', ', $offenders));
})->group('XOT-LOG-RETENTION-INV-4');
