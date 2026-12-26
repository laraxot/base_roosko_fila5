<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\preg_match;

/**
 * Le classi applicative che estendono una base Xot ereditano la risoluzione
 * della navigazione: l'icona vive nelle traduzioni del modulo, non nella foglia.
 *
 * @see Modules/Xot/docs/adr/0050-view-per-convenzione-mai-dichiarata.md
 *
 * @return list<string>
 */
function xotBaseSubclassesDeclaringNavigationIcon(): array
{
    $offenders = [];
    $root = dirname(__DIR__, 5);
    $finder = Finder::create()->files()->name('*.php')->in($root.'/Modules/*/app');

    foreach ($finder as $file) {
        $source = file_get_contents($file->getPathname());
        if (
            preg_match('/extends\s+\\?[A-Za-z0-9_\\]*XotBase[A-Za-z0-9_]*/', $source) === 1
            && preg_match('/^\s*protected\s+static\s+[^;]*\$navigationIcon\s*=\s*/m', $source) === 1
        ) {
            $offenders[] = $file->getRelativePathname();
        }
    }

    sort($offenders);

    return $offenders;
}

test('le sottoclassi XotBase non dichiarano navigationIcon', function (): void {
    expect(xotBaseSubclassesDeclaringNavigationIcon())->toBe([]);
})->group('XOT-NAVIGATION-NAMING-INV-1');
