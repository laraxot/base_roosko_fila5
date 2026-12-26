<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;

/*
 * Un file di app/ con un errore di sintassi fa cadere con ParseError chiunque carichi la classe, e PHPStan si ferma
 * li' senza analizzare il resto ("Result is incomplete because of severe errors").
 * Caso 2026-12-17: in `app/Actions/S3/BaseS3Action.php` il commento `// D19 #166 ...` e' finito prima della virgola
 * dell'elemento 'region', la virgola e' rimasta nel commento e ogni azione S3 non si caricava piu'.
 * Test puro, senza applicazione e senza database: tokenizza con TOKEN_PARSE ogni app/*.php del modulo.
 */
test('every Media app file is valid PHP', function (): void {
    $module = dirname(__DIR__, 2);

    $offenders = [];
    foreach (Finder::create()->files()->name('*.php')->in($module.'/app') as $file) {
        try {
            token_get_all(file_get_contents($file->getPathname()), TOKEN_PARSE);
        } catch (ParseError $e) {
            $offenders[] = substr($file->getPathname(), strlen($module) + 1).':'.$e->getLine().' '.$e->getMessage();
        }
    }

    expect($offenders)->toBe([]);
});
