<?php

declare(strict_types=1);

use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;
use function Safe\glob;

/*
 * Ogni modulo e tema e' un repo git a se': il suo .gitignore deve ignorare `node_modules/` e `vendor/` a qualsiasi
 * profondita' (forma senza barra iniziale). Il sync fa `git add -A` in ogni repo: cio' che non e' ignorato viene pubblicato.
 * Source-level (niente app): legge solo i .gitignore.
 *
 * @see Modules/Xot/docs/adr/0079-ignore-node-modules-and-vendor-in-every-package.md
 */

it('ignores node_modules/ and vendor/ at any depth in every module and theme repository', function (): void {
    $laravel = dirname(__DIR__, 5);
    $missing = [];

    foreach (['Modules', 'Themes'] as $group) {
        /** @var list<string> $repositories */
        $repositories = glob($laravel.'/'.$group.'/*', GLOB_ONLYDIR);

        foreach ($repositories as $repository) {
            // Solo i pacchetti che sono un repo: gli stub senza .git non hanno un proprio .gitignore da governare.
            if (! file_exists($repository.'/.git')) {
                continue;
            }

            $path = $repository.'/.gitignore';
            $rules = is_file($path) ? array_map(trim(...), explode("\n", file_get_contents($path))) : [];

            foreach (['node_modules/', 'vendor/'] as $rule) {
                if (! in_array($rule, $rules, true)) {
                    $missing[] = $group.'/'.basename($repository).' manca `'.$rule.'`';
                }
            }
        }
    }

    Assert::assertSame([], $missing, 'aggiungi le righe al .gitignore del pacchetto (ADR Xot 0044)');
});
