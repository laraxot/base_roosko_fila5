<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\json_decode;
use function Safe\preg_match;
use function Safe\preg_match_all;
use function Safe\preg_replace;

/*
 * ADR Xot 0074 (regola di Marco): un corpo vuoto di classe, interfaccia, trait, enum o metodo si scrive su più righe,
 * mai `{}` in coda alla firma. Leggendo il file si vede subito dove la classe inizia e finisce, e che è vuota per
 * scelta (eredita tutto dalla base Xot); `{}` in coda a una firma lunga si perde. Il preset `laravel` di Pint attiva
 * `single_line_empty_body`, che collassa `{\n}` in `{}`: va spento in ogni pint.json, altrimenti la regola si rompe
 * al primo `pint`. Test puro sui file.
 */
test('every pint.json disables single_line_empty_body', function (): void {
    $laravel = dirname(__DIR__, 5);
    /** @var list<string> $moduleThemeConfigs */
    $moduleThemeConfigs = array_values(array_filter(
        glob($laravel.'/{Modules,Themes}/*/pint.json', GLOB_BRACE),
        static fn (mixed $path): bool => is_string($path)
    ));
    $configs = array_merge([$laravel.'/pint.json'], $moduleThemeConfigs);

    $offenders = [];
    foreach ($configs as $config) {
        /** @var array{rules?: array<string, mixed>} $json */
        $json = json_decode(file_get_contents($config), true);
        if (($json['rules']['single_line_empty_body'] ?? null) !== false) {
            $offenders[] = substr($config, strlen($laravel) + 1);
        }
    }

    expect($offenders)->toBe([], 'Aggiungi "single_line_empty_body": false nelle rules di questi pint.json');
});

test('no class-like or function body is collapsed to {} on one line', function (): void {
    $laravel = dirname(__DIR__, 5);
    $finder = Finder::create()->files()->name('*.php')
        ->in(array_filter([$laravel.'/Modules', $laravel.'/Themes', $laravel.'/app'], is_dir(...)))
        ->exclude(['vendor', 'node_modules']);

    $offenders = [];
    foreach ($finder as $file) {
        $matches = [];
        $pattern = '/^\h*(?:(?:final|abstract|readonly)\h+)*(?:class|interface|trait|enum)\h+\w+[^{\n]*\{\}\h*$|^\h*(?:\)|.*\bfunction\b.*\))(?:\h*:\h*[^{\n]+)?\h*\{\}\h*$/m';
        // Heredoc/nowdoc: codice d'esempio dentro stringhe (fixture di test), non codice del progetto.
        $code = preg_replace('/<<<\h*([\'"]?)(\w+)\1\R.*?^\h*\2\b/ms', '', $file->getContents());
        $count = preg_match_all($pattern, $code, $matches);
        if ($count > 0) {
            $offenders[] = substr($file->getPathname(), strlen($laravel) + 1).' ('.$count.')';
        }
    }

    expect($offenders)->toBe([], 'Esegui vendor/bin/pint (con single_line_empty_body: false) su questi file');
});

test('an empty class-like body carries the // ... placeholder', function (): void {
    $laravel = dirname(__DIR__, 5);
    $finder = Finder::create()->files()->name('*.php')
        ->in(array_filter([$laravel.'/Modules', $laravel.'/Themes', $laravel.'/app'], is_dir(...)))
        ->exclude(['vendor', 'node_modules', 'tests']);

    $offenders = [];
    foreach ($finder as $file) {
        $code = preg_replace('/<<<\h*([\'"]?)(\w+)\1\R.*?^\h*\2\b/ms', '', $file->getContents());
        // Corpo senza membri: solo whitespace e/o commenti // — deve essere esattamente `// ...`.
        $pattern = '/^\h*(?:(?:final|abstract|readonly)\h+)*(?:class|interface|trait|enum)\h+\w+[^{\n;]*\R\h*\{\R((?:\h*(?:\/\/[^\n]*)?\R)*?)\h*\}/m';
        if (preg_match_all($pattern, $code, $matches, PREG_SET_ORDER) === 0) {
            continue;
        }
        foreach ($matches as $match) {
            $body = $match[1];
            if (preg_match('/\b(function|const|use |public |protected |private |#\[)/', $body) === 1) {
                continue;
            }
            if (trim($body) === '// ...') {
                continue;
            }
            $offenders[] = substr($file->getPathname(), strlen($laravel) + 1);
        }
    }

    expect($offenders)->toBe([], 'Classe vuota: corpo {\n    // ...\n} — non {} e non altri commenti (ADR Xot 0074)');
});
