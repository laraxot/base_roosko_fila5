<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\glob;

/*
 * Un file di traduzione con un errore di sintassi (es. apice non chiuso) fa cadere con ParseError ogni pagina che
 * traduce una chiave di quel gruppo: AutoLabelAction carica il file anche per etichette che non lo usano.
 * Caso 2026-12-16: `Ptv/lang/en/scheda_ultima_categoria_eco.php` con `'label' => 'Categoria eco posfun,` ha rotto la
 * tab Servizi della scheda. Test puro: tokenizza con TOKEN_PARSE ogni lang/*.php di moduli e temi.
 */
test('every module and theme lang file is valid PHP', function (): void {
    $laravel = dirname(__DIR__, 5);
    $dirs = array_values(array_filter(
        array_merge(glob($laravel.'/Modules/*/lang', GLOB_ONLYDIR), glob($laravel.'/Themes/*/lang', GLOB_ONLYDIR)),
        is_string(...),
    ));

    $offenders = [];
    foreach (Finder::create()->files()->name('*.php')->in($dirs) as $file) {
        try {
            token_get_all(file_get_contents($file->getPathname()), TOKEN_PARSE);
        } catch (ParseError $e) {
            $offenders[] = substr($file->getPathname(), strlen($laravel) + 1).':'.$e->getLine().' '.$e->getMessage();
        }
    }

    expect($offenders)->toBe([]);
});
