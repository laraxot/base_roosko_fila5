<?php

declare(strict_types=1);

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Modules\Xot\Exports\SheetsExport;
use PHPUnit\Framework\Assert;

use function Safe\class_implements;
use function Safe\exec;

/*
 * SheetsExport deve caricarsi con maatwebsite/excel 4.x (Concerns\Export esiste) e 3.x (non esiste).
 * Test puro, nessun DB; la 3.x e' simulata in un processo separato con un autoloader che non trova Export.
 *
 * @see Modules/Xot/docs/stories/0212-sheets-export-maatwebsite-3x.story.md
 */

test('il multi-foglio vale come Export su entrambe le versioni', function (): void {
    // L'istanza prima di tutto: con la 3.x `Concerns\Export` esiste solo DOPO che
    // `SheetsExport.php` e' stato caricato, perche' e' quel file a crearne l'alias.
    $export = new SheetsExport([]);

    expect(class_implements(SheetsExport::class))->toHaveKey(WithMultipleSheets::class);

    // Qui si asserisce l'implementazione via Reflection e non la presenza della chiave `Export::class` fra le
    // interfacce. Con la 3.x quella chiave NON c'e', e il test lo pretendeva: `class_implements`
    // riporta il nome canonico dell'interfaccia implementata, cioe'
    // `ExcelExportPolyfillContract`, non l'alias `Maatwebsite\Excel\Concerns\Export` che punta
    // a esso. L'asserzione era quindi vera solo sulla 4.x, e su questo progetto — che installa
    // la 3.1.70 — era rossa da quando e' stata scritta.
    //
    // `instanceof` (e `ReflectionClass::implementsInterface()`, che risolve l'alias) e' invece vero
    // su entrambe le versioni, ed e' la proprieta' che conta: e' cosi' che la libreria riconosce
    // un export. Si usa la Reflection e non `assertInstanceOf()`: con il bootstrap che ricrea
    // l'alias, PHPStan sa staticamente che `SheetsExport implements Export` e giudica l'asserzione
    // sempre vera. A runtime non lo e': e' esattamente cio' che distingue la 3.x dalla 4.x, e il
    // secondo test qui sotto lo verifica in un processo separato.
    Assert::assertTrue((new ReflectionClass($export))->implementsInterface(Export::class));
})->group('XOT-SHEETS-EXPORT-COMPAT-INV-1');

test('with maatwebsite/excel 3.x, where Concerns\Export is missing, the class still loads', function (): void {
    $code = <<<'PHP'
        $loader = require getcwd().'/vendor/autoload.php';
        $loader->unregister();
        spl_autoload_register(static function (string $class) use ($loader): void {
            if ($class === 'Maatwebsite\Excel\Concerns\Export') {
                return;
            }
            $loader->loadClass($class);
        });
        $export = new Modules\Xot\Exports\SheetsExport([]);
        echo $export instanceof Maatwebsite\Excel\Concerns\WithMultipleSheets ? 'OK' : 'KO';
        PHP;

    /** @var list<string> $output */
    $output = [];
    $status = 1;
    $last = exec(escapeshellarg(PHP_BINARY).' -r '.escapeshellarg($code).' 2>&1', $output, $status);

    expect($status)->toBe(0)
        ->and($last)->toBe('OK');
})->group('XOT-SHEETS-EXPORT-COMPAT-INV-2');
