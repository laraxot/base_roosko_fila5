<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Docs;

use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\preg_match;

/*
 * Harness: ogni ADR e' docs/adr/NNNN-slug.md (mai basename senza numero).
 * Eccezioni: README.md, INDEX.md/index.md, 0000-template.md,
 * stub superseded (puntatore al NNNN canonico — vedi docs/adr/README.md).
 *
 * @see Modules/Xot/docs/adr/0000-template.md
 */

it('ogni ADR in Modules e Themes ha prefisso numerico NNNN-', function (): void {
    $moduleRoots = [
        dirname(__DIR__, 4),
        dirname(__DIR__, 5).'/Themes',
    ];
    $extraAdrDirs = [
        dirname(__DIR__, 6).'/docs/adr',
    ];

    $allowed = [
        'README.md',
        'INDEX.md',
        'index.md',
        '0000-template.md',
    ];

    $offenders = [];

    foreach ($moduleRoots as $root) {
        if (! is_dir($root)) {
            continue;
        }

        $finder = Finder::create()
            ->files()
            ->in($root)
            ->path('docs/adr')
            ->name('*.md');

        foreach ($finder as $file) {
            $name = $file->getFilename();
            if (in_array($name, $allowed, true)) {
                continue;
            }

            if (preg_match('/^\d+-/', $name) !== 1) {
                $contents = $file->getContents();
                if (isAdrSupersededStub($contents)) {
                    continue;
                }
                $offenders[] = $file->getRelativePathname();
            }
        }
    }

    foreach ($extraAdrDirs as $adrDir) {
        if (! is_dir($adrDir)) {
            continue;
        }
        foreach (glob($adrDir.'/*.md') as $path) {
            if (! is_string($path)) {
                continue;
            }
            $name = basename($path);
            if (in_array($name, $allowed, true)) {
                continue;
            }
            if (preg_match('/^\d+-/', $name) !== 1) {
                if (isAdrSupersededStub(file_get_contents($path))) {
                    continue;
                }
                $offenders[] = 'docs/adr/'.$name;
            }
        }
    }

    expect($offenders)->toBe([]);
});

/**
 * ADR (non README/indici/template) di ogni cartella docs/adr di moduli e temi, raggruppati per cartella.
 *
 * @return array<string, list<string>> percorso relativo della cartella => nomi dei file
 */
function adrFilesByDirectory(): array
{
    $roots = [dirname(__DIR__, 4), dirname(__DIR__, 5).'/Themes'];
    $skip = ['README.md', 'INDEX.md', 'index.md', '0000-template.md'];
    $byDirectory = [];

    foreach ($roots as $root) {
        if (! is_dir($root)) {
            continue;
        }

        foreach (Finder::create()->files()->in($root)->path('docs/adr')->name('*.md') as $file) {
            if (preg_match('#(^|/)docs/adr$#', $file->getRelativePath()) !== 1) {
                continue;
            }
            if (! in_array($file->getFilename(), $skip, true)) {
                $byDirectory[basename($root).'/'.$file->getRelativePath()][] = $file->getFilename();
            }
        }
    }

    return $byDirectory;
}

it('non riusa mai un numero di ADR nella stessa cartella', function (): void {
    $offenders = [];

    foreach (adrFilesByDirectory() as $directory => $names) {
        $byNumber = [];
        foreach ($names as $name) {
            if (preg_match('/^(\d{4})-/', $name, $match) === 1 && isset($match[1])) {
                $byNumber[$match[1]][] = $name;
            }
        }
        foreach ($byNumber as $number => $sameNumber) {
            if (count($sameNumber) > 1) {
                $offenders[] = $directory.' '.$number.': '.implode(' | ', $sameNumber);
            }
        }
    }

    // Un numero identifica una sola decisione: il duplicato prende il prossimo numero libero (Xot ADR 0049, regola 3).
    expect($offenders)->toBe([]);
});

it('tiene il nome del file di un ADR entro 100 caratteri', function (): void {
    $offenders = [];

    foreach (adrFilesByDirectory() as $directory => $names) {
        foreach ($names as $name) {
            if (strlen($name) > 100) {
                $offenders[] = $directory.'/'.$name.' ('.strlen($name).')';
            }
        }
    }

    // Un nome parlante e breve si cita e si cerca; oltre 100 caratteri e' un elenco di parole chiave (usa `qmd:`).
    expect($offenders)->toBe([]);
});

function isAdrSupersededStub(string $contents): bool
{
    return str_contains($contents, 'status: superseded')
        || str_contains($contents, 'status: "superseded')
        || str_contains($contents, 'STUB →');
}
