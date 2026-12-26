<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\preg_match_all;

/*
 * Le many-to-many si dichiarano con `belongsToManyX()` / `morphToManyX()` (RelationX), mai con i metodi di
 * Laravel: RelationX sceglie il pivot per convenzione, qualifica la tabella cross-database, aggiunge campi pivot
 * e timestamp, e da' alla relazione il nome del metodo. Test puro: solo sorgenti.
 *
 * @see Modules/Xot/docs/traits/relation-x.md
 */

it('nessun modulo chiama belongsToMany, morphToMany o morphedByMany direttamente', function (): void {
    $root = dirname(__DIR__, 6);
    $finder = Finder::create()->files()->name('*.php')->in($root.'/Modules/*/app');

    $offending = [];
    foreach ($finder as $file) {
        if (str_ends_with($file->getPathname(), 'Xot/app/Models/Traits/RelationX.php')) {
            continue;
        }
        if (preg_match_all('/->\s*(belongsToMany|morphToMany|morphedByMany)\s*\(/', file_get_contents($file->getPathname())) > 0) {
            $offending[] = str_replace($root.'/', '', $file->getPathname());
        }
    }

    expect($finder->count())->toBeGreaterThan(100)
        ->and($offending)->toBe([]);
});
