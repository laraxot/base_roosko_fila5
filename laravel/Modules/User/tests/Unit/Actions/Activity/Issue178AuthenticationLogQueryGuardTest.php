<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

use function Safe\file_get_contents;
use function Safe\glob;

uses(TestCase::class);

/*
 * Guardia statica issue #178: la query per-autenticabile sul registro degli
 * accessi esiste una sola volta (`AuthenticationLogQueryAction`); le due
 * copie eliminate (`GetAuthenticationLogQueryAction`,
 * `GetAuthenticationLogQueryForAuthenticatableAction`, issue #178) non
 * devono ricomparire ne' come classe ne' come riferimento in `app/`.
 * Unica eccezione per `AuthenticationLog::query()`: lo scope del viewer,
 * che e' il punto di ingresso legittimo per le letture ristrette.
 * La scansione copre `app/` di ogni modulo fratello presente nel monorepo:
 * una query nuda in un altro modulo aggirerebbe la restrizione esattamente
 * come una in `User`. Se il modulo gira da solo (sync di `module_user_fila5`)
 * i fratelli non ci sono e resta la scansione di `User/app`.
 * Copre anche l'`app/` ospite (`laravel/app`, fuori dai moduli) quando
 * esiste: al sync in un altro progetto un riferimento alle classi
 * cancellate li' romperebbe in silenzio, e una query nuda aggirerebbe la
 * restrizione allo stesso modo.
 *
 * Si cerca nel codice senza commenti, come la guardia gemella di #165
 * (`Quaeris/tests/Feature/Gara/Issue165AuthenticationLogVisibilityPerCustomerTest.php`).
 * Prima la ricerca leggeva il sorgente intero: `UsersChartWidget` e `UserOverview`
 * nominano `AuthenticationLog::query()` solo in un commento che spiega perche' non la
 * usano piu' (#165), e la guardia diventava rossa su una spiegazione, non su un difetto.
 */

/**
 * Il sorgente senza commenti: una guardia sul codice non deve inciampare nelle
 * spiegazioni che nominano proprio la forma vietata.
 */
function issue178CodeWithoutComments(string $source): string
{
    $code = '';
    foreach (token_get_all($source) as $token) {
        if (is_array($token) && in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true)) {
            continue;
        }
        $code .= is_array($token) ? $token[1] : $token;
    }

    return $code;
}

test('issue178: una sola query per-autenticabile sul registro degli accessi', function (): void {
    $moduleDir = dirname(__DIR__, 4);
    $appDir = $moduleDir.'/app';
    $allowedQueryFiles = [
        'User/app/Actions/Activity/AuthenticationLogQueryAction.php',
        'User/app/Actions/Activity/ScopeAuthenticationLogsToViewerAction.php',
    ];

    expect($appDir.'/Auth/GetAuthenticationLogQueryAction.php')->not->toBeFile()
        ->and($appDir.'/Authentication/GetAuthenticationLogQueryForAuthenticatableAction.php')->not->toBeFile();

    $modulesDir = dirname($moduleDir);
    /** @var list<string> $appDirs */
    $appDirs = glob($modulesDir.'/*/app', GLOB_ONLYDIR);
    if (! in_array($appDir, $appDirs, true)) {
        $appDirs[] = $appDir;
    }

    /** @var array<string, string> $scanDirs directory => prefisso per i path relativi */
    $scanDirs = [];
    foreach ($appDirs as $dir) {
        $scanDirs[$dir] = str_replace($modulesDir.'/', '', $dir);
    }
    $hostAppDir = dirname($modulesDir).'/app';
    if (is_dir($hostAppDir)) {
        $scanDirs[$hostAppDir] = 'laravel/app';
    }

    $perAuthenticatableFiles = [];
    $queryFiles = [];
    foreach ($scanDirs as $scanDir => $prefix) {
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($scanDir)) as $file) {
            if (! $file instanceof SplFileInfo || ! str_ends_with($file->getPathname(), '.php')) {
                continue;
            }

            $source = issue178CodeWithoutComments(file_get_contents($file->getPathname()));
            $relative = $prefix.'/'.str_replace($scanDir.'/', '', $file->getPathname());

            expect($source)
                ->not->toContain('GetAuthenticationLogQueryAction')
                ->not->toContain('GetAuthenticationLogQueryForAuthenticatableAction');

            if (str_contains($source, "whereIn('authenticatable_type', ScopeAuthenticationLogsToViewerAction::authenticatableTypes(\$authenticatable))")) {
                $perAuthenticatableFiles[] = $relative;
            }

            if (str_contains($source, 'AuthenticationLog::query()')) {
                $queryFiles[] = $relative;
            }
        }
    }

    sort($perAuthenticatableFiles);
    sort($queryFiles);

    expect($perAuthenticatableFiles)->toBe(['User/app/Actions/Activity/AuthenticationLogQueryAction.php'])
        ->and($queryFiles)->toBe($allowedQueryFiles);
})->group('ISSUE-178-AUTHLOG-QUERY');

test('issue178: lo scope del viewer ha un unico corpo di restrizione', function (): void {
    $source = issue178CodeWithoutComments(file_get_contents(
        dirname(__DIR__, 4).'/app/Actions/Activity/ScopeAuthenticationLogsToViewerAction.php'
    ));

    expect(substr_count($source, 'function restrict('))->toBe(1)
        // D88 (#165): le forme dichiarate si confrontano in forma
        // canonica equivalente, non piu' con whereIn esatto.
        ->and(substr_count($source, 'self::authenticatableTypes($viewer)'))->toBe(1)
        ->and(substr_count($source, '$this->restrict('))->toBe(2);
})->group('ISSUE-178-AUTHLOG-SCOPE');
