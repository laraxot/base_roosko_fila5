<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Actions\Export\ExportXlsSheetsByCollection;
use Modules\Xot\Exports\SheetsExport;
use Modules\Xot\Exports\TitledCollectionExport;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class)->group('no-db');

/*
 * Story Rating 0105: nelle liste STI le colonne dipendono dal type (criteri per anno +
 * type), quindi un foglio per type. Il type non va mai nell'intestazione.
 */

function sheetRow(?string $type): Model
{
    $row = new class extends Model
    {
        // ...
    };
    $row->setRawAttributes(['type' => $type], true);

    return $row;
}

/**
 * @return EloquentCollection<int, Model>
 */
function sheetRows(?string ...$types): EloquentCollection
{
    return new EloquentCollection(array_values(array_map(sheetRow(...), $types)));
}

it('builds one sheet per type with the columns of that type', function (): void {
    $sheets = app(ExportXlsSheetsByCollection::class)->sheetsByColumn(
        sheetRows('dip', 'polizia', 'dip'),
        'type',
        static fn (string $type): array => ['matr', 'ratings_by_id.'.$type.'.xls_export_value' => 'Totale Punti'],
    );

    Assert::assertSame(['dip', 'polizia'], array_keys($sheets));
    Assert::assertCount(2, $sheets['dip']['rows']);
    Assert::assertSame(['matr', 'ratings_by_id.polizia.xls_export_value' => 'Totale Punti'], $sheets['polizia']['fields']);
});

it('keeps a single sheet when there is one type, no type column, or rows without type', function (): void {
    $action = app(ExportXlsSheetsByCollection::class);
    $fieldsFor = static fn (string $type): array => ['matr'];

    Assert::assertSame([], $action->sheetsByColumn(sheetRows('dip', 'dip'), 'type', $fieldsFor));
    Assert::assertSame([], $action->sheetsByColumn(sheetRows(null, null), 'type', $fieldsFor));
    Assert::assertSame([], $action->sheetsByColumn(sheetRows('dip', null), 'type', $fieldsFor));
});

it('names sheets within the Excel limits', function (): void {
    $export = new TitledCollectionExport(sheetRows(), 'Polizia: locale [provinciale] / comandi e distaccamenti');

    Assert::assertLessThanOrEqual(31, mb_strlen($export->title()));
    Assert::assertDoesNotMatchRegularExpression('/[\\\\\/?*\[\]:]/', $export->title());
});

it('builds a loadable multi-sheet export with one titled sheet per group', function (): void {
    $action = app(ExportXlsSheetsByCollection::class);
    $sheets = $action->sheetsByColumn(
        sheetRows('dip', 'polizia'),
        'type',
        static fn (string $type): array => ['matr'],
    );

    $export = $action->build($sheets);

    // Che SheetsExport sia un WithMultipleSheets e' verificato in Unit/Exports/SheetsExportMaatwebsiteCompatibilityTest.
    Assert::assertInstanceOf(SheetsExport::class, $export);
    Assert::assertCount(2, $export->sheets());
    Assert::assertContainsOnlyInstancesOf(TitledCollectionExport::class, $export->sheets());
});
