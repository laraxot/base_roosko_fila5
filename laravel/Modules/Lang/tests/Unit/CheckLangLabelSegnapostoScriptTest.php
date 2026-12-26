<?php

declare(strict_types=1);

use Webmozart\Assert\Assert;

use function Safe\exec;
use function Safe\file_get_contents;
use function Safe\file_put_contents;
use function Safe\mkdir;
use function Safe\rmdir;
use function Safe\unlink;

/*
 * quaeris-tv/base_quaeris_fila5#1284 — etichette segnaposto (`'label' => 'nome_campo'`).
 *
 * Si esegue lo script vero (.github/check-lang-label-segnaposto.php) su un
 * albero sintetico con la forma del monorepo, sotto laravel/storage (mai /tmp).
 * Lo stesso comportamento e' coperto da bin/test-check-lang-label-segnaposto.py,
 * che gira anche senza vendor.
 *
 * Doc: laravel/Modules/Lang/docs/etichette-segnaposto.md
 */

/** @param array<string, array<string, string>> $sections */
function segnapostoLangFile(array $sections): string
{
    $out = "<?php\n\ndeclare(strict_types=1);\n\nreturn [\n";
    foreach ($sections as $section => $entries) {
        $out .= "    '{$section}' => [\n";
        foreach ($entries as $key => $label) {
            $out .= "        '{$key}' => [\n            'label' => '{$label}',\n        ],\n";
        }
        $out .= "    ],\n";
    }

    return $out."];\n";
}

function segnapostoFixture(): string
{
    $root = dirname(__DIR__, 4).'/storage/framework/testing/segnaposto-1284-'.bin2hex(random_bytes(6));
    $lang = $root.'/laravel/Modules/Demo/lang/it';
    mkdir($root.'/.github', 0777, true);
    mkdir($lang, 0777, true);
    file_put_contents($lang.'/widget.php', segnapostoLangFile(['fields' => ['col_size' => 'Dimensione colonna', 'status' => 'Stato']]));
    file_put_contents($lang.'/gadget.php', segnapostoLangFile(['fields' => ['status' => 'Stato del gadget']]));
    file_put_contents($lang.'/widgets.php', segnapostoLangFile([
        'fields' => ['col_size' => 'col_size', 'status' => 'status', 'width' => 'width', 'mystery_flag' => 'mystery_flag', '123456X12X345' => '123456X12X345'],
        'actions' => ['logout' => 'logout'],
    ]));

    return $root;
}

function segnapostoPulisci(string $root): void
{
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST,
    );
    foreach ($it as $file) {
        if ($file instanceof SplFileInfo) {
            $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
        }
    }
    rmdir($root);
}

/**
 * @param  list<string>  $args
 * @return array{int, string}
 */
function segnapostoEsegui(string $root, array $args = []): array
{
    $script = dirname(__DIR__, 5).'/.github/check-lang-label-segnaposto.php';
    $cmd = escapeshellarg(PHP_BINARY).' '.escapeshellarg($script).' '.escapeshellarg($root);
    foreach ($args as $arg) {
        $cmd .= ' '.escapeshellarg($arg);
    }
    $out = [];
    $code = 0;
    exec($cmd.' 2>&1', $out, $code);
    Assert::integer($code);
    Assert::isArray($out);
    Assert::allString($out);

    return [$code, implode("\n", $out)];
}

it('conta le etichette segnaposto per file', function (): void {
    $root = segnapostoFixture();
    try {
        [$code, $out] = segnapostoEsegui($root, ['--conta']);
        expect($code)->toBe(0)
            ->and($out)->toContain('    6  laravel/Modules/Demo/lang/it/widgets.php')
            ->and($out)->toContain('etichette segnaposto: 6');
    } finally {
        segnapostoPulisci($root);
    }
});

it('scrive solo le traduzioni certe e lascia il resto', function (): void {
    $root = segnapostoFixture();
    try {
        [$code, $out] = segnapostoEsegui($root, ['--correggi=Demo']);
        $widgets = file_get_contents($root.'/laravel/Modules/Demo/lang/it/widgets.php');
        expect($code)->toBe(0)
            ->and($widgets)->toContain("'label' => 'Dimensione colonna'")
            ->and($widgets)->toContain("'label' => 'Larghezza'")
            ->and($widgets)->toContain("'label' => 'status'")
            ->and($widgets)->toContain("'label' => 'mystery_flag'")
            ->and($widgets)->toContain("'label' => '123456X12X345'")
            ->and($widgets)->toContain("'label' => 'logout'")
            ->and($out)->toContain('totale corrette 2, restano 4');
    } finally {
        segnapostoPulisci($root);
    }
});

it('blocca un segnaposto nuovo oltre l\'elenco', function (): void {
    $root = segnapostoFixture();
    try {
        segnapostoEsegui($root, ['--aggiorna-baseline']);
        expect(segnapostoEsegui($root)[0])->toBe(0);
        file_put_contents($root.'/laravel/Modules/Demo/lang/it/gadgets.php', segnapostoLangFile(['fields' => ['size' => 'size']]));
        [$code, $out] = segnapostoEsegui($root);
        expect($code)->toBe(1)->and($out)->toContain("gadgets.php: 1 etichette segnaposto, l'elenco ne ammette 0");
    } finally {
        segnapostoPulisci($root);
    }
});
