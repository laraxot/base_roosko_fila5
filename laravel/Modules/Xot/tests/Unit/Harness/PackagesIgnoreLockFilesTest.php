<?php

declare(strict_types=1);

use PHPUnit\Framework\Assert;
use Symfony\Component\Process\Process;

use function Safe\file_get_contents;
use function Safe\glob;

/*
 * Ogni modulo e tema e' un repo git a se' (niente submodule) ed e' una libreria: le versioni delle dipendenze le
 * fissa il lock della app root, il lock di un pacchetto non viene mai letto e invecchia. I lock degli agenti
 * (`<file>.lock`, bashscripts/lock/lock.sh) sono transitori. Quindi ogni .gitignore ignora tutti i lock e nessun
 * lock e' tracciato. Source-level (niente app): legge .gitignore e `git ls-files`.
 *
 * @see Modules/Xot/docs/adr/0081-un-repo-git-per-pacchetto-lock-ignorati-git-sotto-10mb.md
 */

const LOCK_IGNORE_RULES = ['*.lock', 'package-lock.json', 'pnpm-lock.yaml', 'bun.lockb'];

it('ignores every lock file and tracks none in every module and theme repository', function (): void {
    $laravel = dirname(__DIR__, 5);
    $offenders = [];

    foreach (['Modules', 'Themes'] as $group) {
        /** @var list<string> $repositories */
        $repositories = glob($laravel.'/'.$group.'/*', GLOB_ONLYDIR);

        foreach ($repositories as $repository) {
            // Solo i pacchetti che sono un repo: gli stub senza .git non hanno un proprio .gitignore da governare.
            if (! file_exists($repository.'/.git')) {
                continue;
            }

            $name = $group.'/'.basename($repository);
            $path = $repository.'/.gitignore';
            $rules = is_file($path) ? array_map(trim(...), explode("\n", file_get_contents($path))) : [];

            foreach (LOCK_IGNORE_RULES as $rule) {
                if (! in_array($rule, $rules, true)) {
                    $offenders[] = $name.' manca `'.$rule.'` nel .gitignore';
                }
            }

            $git = new Process(['git', '-C', $repository, 'ls-files', '--', '*.lock', '*package-lock.json', '*pnpm-lock.yaml', '*bun.lockb']);
            $git->run();
            $tracked = array_filter(explode("\n", trim($git->getOutput())));

            if ($tracked !== []) {
                $offenders[] = $name.' traccia lock (git rm --cached): '.implode(', ', $tracked);
            }
        }
    }

    Assert::assertSame([], $offenders, 'ADR Xot 0057: i lock non vanno nei repo dei pacchetti');
});
