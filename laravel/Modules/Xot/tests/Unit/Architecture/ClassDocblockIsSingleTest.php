<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\preg_match;

/*
 * PHPStan e l'IDE leggono solo l'ULTIMO docblock sopra una classe. Aggiungere un secondo docblock (di solito per un
 * `@see`) stacca `@property`, `@method`, `@mixin`, `@template`, `@extends` e `@phpstan-type` del primo: il 2026-12-10
 * Activity\Models\Activity e Snapshot hanno dato 50 `property.notFound` in un colpo. Il `@see` va DENTRO il docblock
 * che c'e' gia'. Guardia statica: nessun avvio dell'app, nessun database.
 *
 * @see Modules/Xot/docs/adr/0054-docblock-di-classe-scopo-e-see-in-un-solo-blocco.md
 */

const CLASS_DOCBLOCK_TAGS = '/@(?:property(?:-read|-write)?|method|template\S*|phpstan-type|phpstan-import-type|mixin|extends|implements|use)\b/';

/**
 * Vero se due docblock stanno di fila sopra la dichiarazione e il primo porta tag che il secondo fa perdere.
 */
function hasDetachedClassDocblockTags(string $source): bool
{
    // Tokenizer e non una regex sul file intero: sui docblock lunghi di ide-helper PCRE finisce lo stack del JIT.
    $docblocks = [];
    foreach (PhpToken::tokenize($source) as $token) {
        if ($token->is(T_DOC_COMMENT)) {
            $docblocks[] = $token->text;

            continue;
        }
        if ($token->is([T_WHITESPACE, T_COMMENT, T_FINAL, T_ABSTRACT, T_READONLY])) {
            continue;
        }
        if ($token->is([T_CLASS, T_INTERFACE, T_TRAIT, T_ENUM]) && count($docblocks) > 1) {
            array_pop($docblocks);

            return preg_match(CLASS_DOCBLOCK_TAGS, implode("\n", $docblocks)) === 1;
        }
        $docblocks = [];
    }

    return false;
}

/**
 * @return list<string> percorsi relativi alla radice di laravel/
 */
function classesWithDetachedDocblockTags(): array
{
    $root = dirname(__DIR__, 5);
    $directories = [];

    foreach ([...glob($root.'/Modules/*/app'), ...glob($root.'/Themes/*/app'), ...glob($root.'/Themes/*/src')] as $directory) {
        if (is_string($directory)) {
            $directories[] = $directory;
        }
    }

    $finder = Finder::create()->files()->name('*.php')->in([
        ...$directories,
    ]);

    $offenders = [];
    foreach ($finder as $file) {
        if (hasDetachedClassDocblockTags(file_get_contents($file->getPathname()))) {
            $offenders[] = substr($file->getPathname(), strlen($root) + 1);
        }
    }
    sort($offenders);

    return $offenders;
}

test('un secondo docblock sopra la classe stacca le tag del primo', function (): void {
    $detached = "<?php\n/**\n * @property int \$id\n */\n/**\n * @see docs/README.md\n */\nclass A {}\n";

    expect(hasDetachedClassDocblockTags($detached))->toBeTrue();
})->group('XOT-CLASS-DOCBLOCK-INV-1');

test('un docblock lungo come quelli di ide-helper non manda in errore la guardia', function (): void {
    $long = "/**\n".str_repeat(" * @property int \$campo\n", 2000)." */\n";

    expect(hasDetachedClassDocblockTags("<?php\n".$long.$long."class A {}\n"))->toBeTrue()
        ->and(hasDetachedClassDocblockTags("<?php\n".$long."class A {}\n"))->toBeFalse();
})->group('XOT-CLASS-DOCBLOCK-INV-1');

test('un solo docblock con @property e @see non e un difetto', function (): void {
    $merged = "<?php\n/**\n * @property int \$id\n *\n * @see docs/README.md\n */\nclass A {}\n";

    expect(hasDetachedClassDocblockTags($merged))->toBeFalse();
})->group('XOT-CLASS-DOCBLOCK-INV-1');

test('due docblock di cui il primo non porta tag restano ammessi', function (): void {
    $plain = "<?php\n/**\n * Solo descrizione.\n */\n/** @see docs/README.md */\nfinal class A {}\n";

    expect(hasDetachedClassDocblockTags($plain))->toBeFalse();
})->group('XOT-CLASS-DOCBLOCK-INV-1');

test('nessuna classe del progetto perde le tag del suo docblock', function (): void {
    expect(classesWithDetachedDocblockTags())->toBe([]);
})->group('XOT-CLASS-DOCBLOCK-INV-1');
