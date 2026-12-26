<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Architecture;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Modules\Xot\Tests\TestCase;
use Symfony\Component\Finder\SplFileInfo;

use function Safe\glob;
use function Safe\preg_match;

uses(TestCase::class);

function relativePathFromMixed(mixed $value): string
{
    if (is_string($value)) {
        return str_replace(base_path().'/', '', $value);
    }
    if ($value instanceof SplFileInfo) {
        return str_replace(base_path().'/', '', strval($value->getPathname()));
    }

    return '';
}

/*
 * Nessun `Http/Controllers` (story root 0158, regola bashscripts/ai/wiki/rules/11-forms/no-http-controllers.md):
 * back office = Filament, front office = Folio + Volt, ingressi per macchine (webhook, API) = rotta verso una Action.
 *
 * I controller tolti tornano coi sync tra repo senza antenato comune: per questo serve un test e non basta cancellarli.
 */

/**
 * @return array<string, string>
 */
function allowedControllers(): array
{
    return [
        'Modules/Xot/app/Http/Controllers/XotBaseController.php' => 'deprecato: lo estendono ancora i controller API di base_quaeris_fila5',
    ];
}

it('non esistono file in Http/Controllers', function (): void {
    $offenders = [];
    foreach ([...glob(base_path('Modules/*/app')), ...glob(base_path('Themes/*/app')), app_path()] as $root) {
        $rootPath = is_string($root) ? $root : '';
        if ($rootPath === '') {
            continue;
        }
        foreach (File::allFiles($rootPath) as $file) {
            if (! $file instanceof SplFileInfo) {
                continue;
            }
            $relative = relativePathFromMixed($file);
            if ($relative === '') {
                continue;
            }
            if ($file->getExtension() === 'php' && str_contains($relative, '/Http/') && str_contains($relative, '/Controllers/') && ! array_key_exists($relative, allowedControllers())) {
                $offenders[] = $relative;
            }
        }
    }

    expect($offenders)->toBe([]);
});

it('nessuna rotta del progetto punta a un controller', function (): void {
    $offenders = [];
    foreach (Route::getRoutes()->getRoutes() as $route) {
        $action = $route->getActionName();
        if (preg_match('/^(Modules|App|Themes)\\\\.*\\\\Http\\\\Controllers\\\\/', $action) === 1) {
            $offenders[] = $route->uri().' -> '.$action;
        }
    }

    expect($offenders)->toBe([]);
});

it('module:make non crea la cartella dei controller', function (): void {
    expect(config('modules.paths.generator.controller.generate'))->toBeFalse();
});
