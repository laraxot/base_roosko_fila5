<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\preg_match_all;

/*
 * Un `@see`, `@contract` o `@link` verso un `.md` che non esiste e' peggio di nessun rimando: chi apre la classe
 * (persona o agente) cerca un documento che non c'e' e non trova lo scopo. Il 2026-12-22 erano 1083, e 226 docblock
 * di classe non contenevano altro.
 *
 * Guardia statica: nessun avvio dell'app, nessun database. Elenco e correzione dei rinominati:
 * `python3 bashscripts/tools/docs/check-php-docs-refs.py --list` e `--fix`.
 *
 * @see Modules/Xot/docs/adr/0054-docblock-di-classe-scopo-e-see-in-un-solo-blocco.md
 */

/**
 * @return list<string> documenti `.md` citati dalle tag nei soli commenti del sorgente
 */
function markdownReferencesInComments(string $source): array
{
    $comments = '';
    foreach (PhpToken::tokenize($source) as $token) {
        if ($token->is([T_COMMENT, T_DOC_COMMENT])) {
            $comments .= $token->text."\n";
        }
    }

    $matches = [];
    preg_match_all('/@(?:see|contract|link)\s+([^\s*#]+\.md)\b/', $comments, $matches);

    return array_values(array_filter($matches[1] ?? [], is_string(...)));
}

/**
 * Stesse basi di `check-php-docs-refs.py`: radice del pacchetto, cartella del file, laravel/, radice del repo, Modules/.
 */
function markdownReferenceExists(string $reference, string $laravelRoot, string $packageRoot, string $fileDirectory): bool
{
    $relative = ltrim(str_replace('\\', '/', $reference), '/');

    foreach ([$packageRoot, $fileDirectory, $laravelRoot, dirname($laravelRoot), $laravelRoot.'/Modules'] as $base) {
        if (is_file($base.'/'.$relative)) {
            return true;
        }
    }

    // bashscripts/ e' condiviso fra progetti e fuori da git: dove manca, il rimando non e' verificabile.
    return str_starts_with($relative, 'bashscripts/') && ! is_dir(dirname($laravelRoot).'/bashscripts');
}

it('reads references from comments only, never from strings', function (): void {
    // I nomi stanno in variabili: check-php-docs-refs.py legge il file come testo e li conterebbe come rimandi rotti.
    $first = 'docs/a.md';
    $inString = 'docs/b.md';
    $second = 'docs/c.md';
    $source = "<?php\n/**\n * Scopo.\n *\n * @see {$first} perche'\n */\n\$x = '@see {$inString}';\n// @contract {$second}#sezione\n";

    expect(markdownReferencesInComments($source))->toBe([
        $first,
        $second,
    ]);
});

it('tells an existing document from a missing one', function (): void {
    $laravelRoot = dirname(__DIR__, 5);
    $packageRoot = dirname(__DIR__, 3);

    expect(markdownReferenceExists('docs/README.md', $laravelRoot, $packageRoot, __DIR__))->toBeTrue()
        ->and(markdownReferenceExists('\Modules\Xot\docs\README.md', $laravelRoot, $packageRoot, __DIR__))->toBeTrue()
        ->and(markdownReferenceExists('docs/documento-che-non-esiste.md', $laravelRoot, $packageRoot, __DIR__))->toBeFalse();
});

it('has no docblock pointing to a missing document in any module', function (): void {
    $laravelRoot = dirname(__DIR__, 5);
    $files = Finder::create()
        ->files()
        ->name('*.php')
        ->in($laravelRoot.'/Modules')
        ->exclude([
            'vendor',
            'node_modules',
            'docs',
        ]);

    $broken = [];
    foreach ($files as $file) {
        $source = file_get_contents($file->getPathname());
        if (! str_contains($source, '.md')) {
            continue;
        }
        $packageRoot = $laravelRoot.'/Modules/'.explode('/', $file->getRelativePathname())[0];
        foreach (markdownReferencesInComments($source) as $reference) {
            if (! markdownReferenceExists($reference, $laravelRoot, $packageRoot, $file->getPath())) {
                $broken[] = $file->getRelativePathname().' -> '.$reference;
            }
        }
    }

    expect($broken)->toBe([]);
});
