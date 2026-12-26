<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Docs;

use Symfony\Component\Finder\Finder;

use function Safe\preg_match;
use function Safe\preg_replace;

/*
 * ADR Xot 0049: ogni ADR segue MADR 4.0.0 (https://adr.github.io/madr/).
 * Legacy italiano (regola 2 di ADR 0039) ammesso fino alla migrazione al tocco;
 * nessun ADR fuori formato ammesso (debito azzerato il 2026-12-09, story Xot 0187);
 * gli ADR datati dal 2026-12-09 in poi devono usare le intestazioni inglesi.
 * Test puro: nessun TestCase, nessun database.
 *
 * @see Modules/Xot/docs/adr/0049-adopt-madr-4.md
 * @see Modules/Xot/docs/adr/0000-template.md
 */

const MADR_STRICT_FROM = '2026-12-09';

/**
 * @return array<string, string> percorso relativo a laravel/ => contenuto
 */
function madrNumberedAdrs(): array
{
    $laravelRoot = dirname(__DIR__, 5);
    $adrs = [];

    foreach (['Modules', 'Themes'] as $tree) {
        $root = $laravelRoot.'/'.$tree;
        if (! is_dir($root)) {
            continue;
        }

        $finder = Finder::create()
            ->files()
            ->in($root)
            ->path('/(^|\/)docs\/adr\/[^\/]+$/')
            ->name('/^\d{4}-.+\.md$/')
            ->notName('0000-template.md');

        foreach ($finder as $file) {
            $adrs[$tree.'/'.$file->getRelativePathname()] = $file->getContents();
        }
    }

    ksort($adrs);

    return $adrs;
}

function madrFrontmatterValue(string $contents, string $key): ?string
{
    if (preg_match('/\A---\R(.*?)\R---/s', $contents, $block) !== 1) {
        return null;
    }

    $frontmatter = $block[1] ?? '';
    if (! is_string($frontmatter)) {
        return null;
    }

    if (preg_match('/^'.preg_quote($key, '/').':[ \t]*(.*)$/m', $frontmatter, $line) !== 1) {
        return null;
    }

    $raw = $line[1] ?? '';
    if (! is_string($raw)) {
        return null;
    }

    $value = trim(preg_replace('/\s+#.*$/', '', $raw));

    return trim($value, "\"' ");
}

function madrHasEnglishSections(string $contents): bool
{
    foreach (['## Context and Problem Statement', '## Considered Options', '## Decision Outcome'] as $heading) {
        if (preg_match('/^'.preg_quote($heading, '/').'\s*$/m', $contents) !== 1) {
            return false;
        }
    }

    return true;
}

function madrHasItalianLegacySections(string $contents): bool
{
    return preg_match('/^## Contesto\b/m', $contents) === 1
        && preg_match('/^## (Decisione|Esito)\b/m', $contents) === 1;
}

it('trova gli ADR numerati di moduli e temi', function (): void {
    expect(madrNumberedAdrs())->not->toBeEmpty();
});

it('ogni ADR ha le sezioni obbligatorie MADR (o il legacy italiano)', function (): void {
    $offenders = [];

    foreach (madrNumberedAdrs() as $path => $contents) {
        if (! madrHasEnglishSections($contents) && ! madrHasItalianLegacySections($contents)) {
            $offenders[] = $path;
        }
    }

    expect($offenders)->toBe([]);
});

it('gli ADR datati dal 2026-12-09 usano MADR 4.0.0 inglese con Chosen option', function (): void {
    $offenders = [];

    foreach (madrNumberedAdrs() as $path => $contents) {
        $date = madrFrontmatterValue($contents, 'date') ?? madrFrontmatterValue($contents, 'created') ?? '';
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) !== 1 || $date < MADR_STRICT_FROM) {
            continue;
        }

        if (! madrHasEnglishSections($contents) || preg_match('/^Chosen option: ".+", because /m', $contents) !== 1) {
            $offenders[] = $path;
        }
    }

    expect($offenders)->toBe([]);
});

it('lo status degli ADR è un valore MADR', function (): void {
    $offenders = [];

    foreach (madrNumberedAdrs() as $path => $contents) {
        $status = madrFrontmatterValue($contents, 'status');
        if ($status === null) {
            continue;
        }

        $valid = '/^(proposed|accepted|rejected|deprecated|on hold|superseded( by ADR-\d{4})?)$/';
        if (preg_match($valid, $status) !== 1) {
            $offenders[] = $path.' status='.$status;
        }
    }

    expect($offenders)->toBe([]);
});

it('ogni ADR apre con un frontmatter YAML chiuso', function (): void {
    $offenders = [];

    foreach (madrNumberedAdrs() as $path => $contents) {
        if (preg_match('/\A---\R.*?\R---\R/s', $contents) !== 1) {
            $offenders[] = $path;
        }
    }

    expect($offenders)->toBe([]);
});
