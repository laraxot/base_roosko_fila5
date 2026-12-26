<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Architecture;

use Symfony\Component\Finder\Finder;

use function Safe\glob;

/*
 * ADR Xot 0046: un patto tra parti del sistema si chiama `<Nome>Contract` e vive in `app/Contracts/`.
 * Mai `<Nome>Interface`, mai una cartella `Interfaces/`.
 *
 * Test PURO: legge i sorgenti, non avvia l'app, non tocca il database. Le guardie che avviano l'app
 * (NoServicesTest, ViewIsResolvedByClassGuardTest) tacciono appena un modulo ha un ParseError: il 10/12/2026
 * i marker di conflitto di Notify le hanno spente mentre il `first` di laraxot/dev riportava indietro tre
 * `*Interface` gia' rimosse il 2/12. Questa guardia deve poter dire «ecco il file» anche a boot rotto.
 *
 * Nessuna allowlist, volutamente: una riesumazione da merge deve fare rumore, non passare in silenzio.
 * Restano fuori le interfacce di libreria (stanno in vendor/) e quelle di capacita' (`Has*`, `Can*`),
 * che non finiscono in `Interface` e non sono toccate da questa regola.
 *
 * @see Modules/Xot/docs/adr/0046-contracts-suffix-contract-not-interface.md
 * @see Modules/Xot/docs/digests/stories-aperte.md
 */

/**
 * @return list<string> radici del codice di produzione (percorsi assoluti esistenti)
 */
function contractSuffixGuardRoots(): array
{
    $laravelRoot = dirname(__DIR__, 5);
    $roots = [];

    foreach (['Modules/*/app', 'Themes/*/app', 'Themes/*/src'] as $pattern) {
        foreach (glob($laravelRoot.'/'.$pattern) as $path) {
            if (is_string($path) && is_dir($path)) {
                $roots[] = $path;
            }
        }
    }

    return $roots;
}

function contractSuffixGuardRelative(string $path): string
{
    return ltrim(str_replace(dirname(__DIR__, 5), '', $path), '/');
}

test('the production roots to scan exist', function (): void {
    expect(contractSuffixGuardRoots())->not->toBeEmpty();
})->group('XOT-CONTRACT-NAMING-INV-1');

test('no interface declared in production code ends with Interface', function (): void {
    $offenders = [];

    $finder = Finder::create()
        ->files()
        ->name('*.php')
        ->in(contractSuffixGuardRoots())
        ->exclude(['vendor', 'node_modules', 'storage'])
        ->contains('/^\s*(?:public\s+)?interface\s+\w+Interface\b/m');

    foreach ($finder as $file) {
        $offenders[] = contractSuffixGuardRelative($file->getPathname());
    }

    sort($offenders);

    expect($offenders)->toBe([]);
})->group('XOT-CONTRACT-NAMING-INV-1');

test('no Interfaces directory exists in production code', function (): void {
    $offenders = [];

    $finder = Finder::create()
        ->directories()
        ->name('Interfaces')
        ->in(contractSuffixGuardRoots())
        ->exclude(['vendor', 'node_modules', 'storage']);

    foreach ($finder as $directory) {
        $offenders[] = contractSuffixGuardRelative($directory->getPathname());
    }

    sort($offenders);

    expect($offenders)->toBe([]);
})->group('XOT-CONTRACT-NAMING-INV-1');
