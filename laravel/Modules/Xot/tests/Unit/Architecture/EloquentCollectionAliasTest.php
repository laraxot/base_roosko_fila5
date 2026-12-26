<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;

use function Safe\preg_match_all;

/*
 * Regola di Marco (#431): `Illuminate\Database\Eloquent\Collection` si importa sempre come `EloquentCollection`.
 * In Laravel due classi si chiamano Collection: Support (generica) ed Eloquent (solo modelli: `load`, `modelKeys`,
 * `fresh`; `map`/`pluck` restituiscono una Support Collection). Il nome nudo nasconde quale delle due è, va in conflitto
 * quando servono entrambe e confonde generics PHPStan e chi legge. Test puro sui file: codice e test di moduli, temi e app.
 */
test('Eloquent Collection is always imported with the EloquentCollection alias', function (): void {
    $laravel = dirname(__DIR__, 5);
    $finder = Finder::create()->files()->name('*.php')
        ->in(array_filter([$laravel.'/Modules', $laravel.'/Themes', $laravel.'/app'], is_dir(...)))
        ->exclude(['vendor', 'node_modules']);

    $offenders = [];
    foreach ($finder as $file) {
        $matches = [];
        if (preg_match_all('/^use\s+Illuminate\\\\Database\\\\Eloquent\\\\Collection(?:\s+as\s+(\w+))?\s*;/m', $file->getContents(), $matches) === 0) {
            continue;
        }
        foreach ($matches[1] as $alias) {
            if ($alias !== 'EloquentCollection') {
                $offenders[] = substr($file->getPathname(), strlen($laravel) + 1).($alias === '' ? '' : ' (as '.$alias.')');
            }
        }
    }

    expect($offenders)->toBe([], 'Usa: use Illuminate\Database\Eloquent\Collection as EloquentCollection;');
});
