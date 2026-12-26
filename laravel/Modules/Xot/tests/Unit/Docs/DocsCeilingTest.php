<?php

declare(strict_types=1);

use PHPUnit\Framework\Assert;

use function Safe\glob;

/*
 * Ogni modulo e tema tiene al massimo 100 file `.md`, contati ricorsivamente, sotto `docs/` e sotto `.github/`.
 * Il tetto era gia' stato raggiunto il 2026-11-25 (story 0174) e in pochi giorni 13 moduli su 14 lo hanno superato:
 * nessun test lo faceva rispettare. Source-level (niente app): conta solo i file.
 *
 * @see Modules/Xot/docs/adr/0045-docs-ceiling-100-md-enforced.md
 */

const PACKAGE_MARKDOWN_CEILING = 100;

/** @return list<string> percorsi `<Modules|Themes>/<Nome>/<docs|.github>` che esistono */
function ceilingDirectories(string $folder): array
{
    $laravel = dirname(__DIR__, 5);
    $directories = [];

    foreach (['Modules', 'Themes'] as $group) {
        /** @var list<string> $packages */
        $packages = glob($laravel.'/'.$group.'/*', GLOB_ONLYDIR);

        foreach ($packages as $package) {
            if (is_dir($package.'/'.$folder)) {
                $directories[] = $package.'/'.$folder;
            }
        }
    }

    return $directories;
}

function countMarkdownFiles(string $directory): int
{
    $count = 0;
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS));

    foreach ($files as $file) {
        if ($file instanceof SplFileInfo && $file->isFile() && strtolower($file->getExtension()) === 'md') {
            $count++;
        }
    }

    return $count;
}

it('keeps at most 100 markdown files, recursively, in each package folder %s', function (string $folder): void {
    $laravel = dirname(__DIR__, 5);
    $over = [];

    $directories = ceilingDirectories($folder);
    foreach ($directories as $directory) {
        $relative = substr($directory, strlen($laravel) + 1);
        $count = countMarkdownFiles($directory);
        if ($count > PACKAGE_MARKDOWN_CEILING) {
            $over[] = $relative.': '.$count.' file .md (massimo '.PACKAGE_MARKDOWN_CEILING.')';
        }
    }

    Assert::assertNotSame([], $directories);
    Assert::assertSame([], $over, 'riduci con bashscripts/tools/docs/docs-baseline-cap.py (ADR Xot 0045)');
})->with(['docs', '.github']);
