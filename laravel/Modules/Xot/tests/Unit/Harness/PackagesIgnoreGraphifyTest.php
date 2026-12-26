<?php

declare(strict_types=1);

use PHPUnit\Framework\Assert;
use Symfony\Component\Process\Process;

use function Safe\file_get_contents;
use function Safe\glob;

/*
 * `docs/graphify/` e' l'output di graphify (graph.json, manifest, cache/*.json): generato, rigenerabile con
 * `graphify update .`, cambia a ogni run. In un repo di pacchetto pesa sul .git senza dare nulla (UI: 1.303 file, Notify
 * 731 il 2026-12-15). Ogni modulo e tema lo ignora con la riga esatta `docs/graphify/`, non lo traccia e non lo tiene
 * su disco. Source-level (niente app).
 *
 * @see Modules/Xot/docs/adr/0082-docs-graphify-mai-nei-repo-dei-pacchetti.md
 */

it('ignores, untracks and removes docs/graphify/ in every module and theme repository', function (): void {
    $laravel = dirname(__DIR__, 5);
    $offenders = [];

    foreach (['Modules', 'Themes'] as $group) {
        /** @var list<string> $repositories */
        $repositories = glob($laravel.'/'.$group.'/*', GLOB_ONLYDIR);

        foreach ($repositories as $repository) {
            if (! file_exists($repository.'/.git')) {
                continue;
            }

            $name = $group.'/'.basename($repository);
            $path = $repository.'/.gitignore';
            $rules = is_file($path) ? array_map(trim(...), explode("\n", file_get_contents($path))) : [];

            if (! in_array('docs/graphify/', $rules, true)) {
                $offenders[] = $name.' manca `docs/graphify/` nel .gitignore';
            }

            if (is_dir($repository.'/docs/graphify')) {
                $offenders[] = $name.' ha ancora la cartella docs/graphify (cancellarla)';
            }

            $git = new Process(['git', '-C', $repository, 'ls-files', '--', 'docs/graphify']);
            $git->run();

            if (trim($git->getOutput()) !== '') {
                $offenders[] = $name.' traccia docs/graphify (git rm -r --cached docs/graphify)';
            }
        }
    }

    Assert::assertSame([], $offenders, 'ADR Xot 0058: docs/graphify/ non sta nei repo dei pacchetti');
});
