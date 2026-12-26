<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Exports;

use Filament\Actions\Exports\Downloaders\XlsxDownloader;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Actions\Imports\Importer;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Xot\Exports\FormulaSafeValueBinder;
use Modules\Xot\Exports\FormulaSafeWriter;
use Modules\Xot\Exports\XlsFieldsExporter;
use Modules\Xot\Exports\XlsxCellFactory;
use Modules\Xot\Tests\TestCase;
use OpenSpout\Common\Entity\Cell\NumericCell;
use OpenSpout\Common\Entity\Cell\StringCell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PHPUnit\Framework\Assert;

/*
 * laraxot/module_quaeris_fila5#77: un testo scritto da chi risponde o importa non diventa una formula nel file
 * scaricato. La prova dei download passa dall'applicazione: verifica anche la registrazione in `XotServiceProvider`.
 */

uses(TestCase::class);

it('neutralises text a spreadsheet would run and keeps numbers', function (string $value, string $expected): void {
    expect(FormulaSafeWriter::neutralise($value))->toBe($expected);
})->with([
    ['=1+1', "'=1+1"],
    [' =1+1', "' =1+1"],
    ['@SUM(A1)', "'@SUM(A1)"],
    ['-2+3', "'-2+3"],
    ['+39 333 1234567', '+39 333 1234567'],
    ['+39-2+3', "'+39-2+3"],
    ["\tabc", "'\tabc"],
    ["\rabc", "'\rabc"],
    ["'=1+1", "'=1+1"],
    ['-3', '-3'],
    ['-3.5', '-3.5'],
    ["\n=1+1", "'\n=1+1"],
    ["\v@SUM(A1)", "'\v@SUM(A1)"],
    ["\f-2+3", "'\f-2+3"],
    ["\u{00A0}=1+1", "'\u{00A0}=1+1"],
    ["\ntesto", "\ntesto"],
    ['testo', 'testo'],
    ['', ''],
]);

it('writes CSV and XLSX downloads without live formulas', function (): void {
    $export = new class implements FromArray
    {
        /** @return list<list<string>> */
        public function array(): array
        {
            return [['=HYPERLINK("x")', '-5'], ['@a', '+b']];
        }
    };

    $csv = Excel::raw($export, \Maatwebsite\Excel\Excel::CSV);

    expect($csv)->toContain("'=HYPERLINK", "'@a", "'+b", '"-5"')
        ->and(config('excel.value_binder.default'))->toBe(FormulaSafeValueBinder::class)
        ->and(Importer::shouldPreventFormulaInjection())->toBeTrue();
});

it('binds formulas as text and leaves numbers numeric in XLSX', function (): void {
    expect(FormulaSafeValueBinder::dataTypeForValue('=1+1'))->toBe(DataType::TYPE_STRING)
        ->and(FormulaSafeValueBinder::dataTypeForValue('-5'))->toBe(DataType::TYPE_NUMERIC);

    Assert::assertInstanceOf(StringCell::class, XlsxCellFactory::make('=1+1'));
    Assert::assertInstanceOf(NumericCell::class, XlsxCellFactory::make('-5'));
});

it('serves the native export as XLSX even when the download asks for CSV', function (): void {
    Assert::assertInstanceOf(XlsxDownloader::class, XlsFieldsExporter::getDownloader(ExportFormat::Csv));
});
