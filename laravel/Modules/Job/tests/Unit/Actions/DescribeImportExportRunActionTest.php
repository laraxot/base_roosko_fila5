<?php

declare(strict_types=1);

use Illuminate\Support\Carbon;
use Modules\Job\Actions\DescribeImportExportRunAction;
use Modules\Job\Filament\Resources\FailedImportRowResource\Tables\FailedImportRowsTable;
use Modules\Job\Models\Export;
use Modules\Job\Models\FailedImportRow;
use Modules\Job\Models\Import;
use Modules\Job\Tests\Fixtures\ImportRunImporter;
use Modules\Job\Tests\TestCase;

uses(TestCase::class);

/*
 * Le pagine Importazioni/Esportazioni mostravano una colonna `name` inesistente: ora esito, righe scartate, durata e
 * dati di destinazione si ricavano dalle colonne vere (`completed_at`, contatori, `importer`/`exporter`).
 */
/**
 * @param  array<string, mixed>  $attributes
 */
function importRunLike(array $attributes): Import
{
    $import = new Import;
    $import->setRawAttributes($attributes + [
        'id' => 1,
        'file_name' => 'Clienti_data.csv',
        'importer' => ImportRunImporter::class,
        'total_rows' => 691,
        'processed_rows' => 691,
        'successful_rows' => 691,
        'created_at' => '2025-01-02 15:21:17',
        'completed_at' => '2025-01-02 15:21:40',
        'user_type' => null,
        'user_id' => null,
    ]);

    return $import;
}

test('a completed import with every row imported is completed, with its duration', function (): void {
    Carbon::setLocale('it');
    $info = app(DescribeImportExportRunAction::class)->execute(importRunLike([]));

    expect($info['status'])->toBe('completed')
        ->and($info['failed'])->toBe(0)
        ->and($info['successful'])->toBe(691)
        ->and($info['total'])->toBe(691)
        ->and($info['duration'])->toBe('23 secondi')
        ->and($info['processor'])->toBe('ImportRunImporter');
});

test('rows not imported are total minus successful, like Filament getFailedRowsCount()', function (): void {
    $info = app(DescribeImportExportRunAction::class)->execute(importRunLike(['successful_rows' => 680]));

    expect($info['status'])->toBe('completed_with_failures')
        ->and($info['failed'])->toBe(11);
});

test('without completed_at the run is not completed and has no duration', function (): void {
    $info = app(DescribeImportExportRunAction::class)->execute(importRunLike(['completed_at' => null, 'processed_rows' => 100]));

    expect($info['status'])->toBe('not_completed')
        ->and($info['duration'])->toBeNull()
        ->and($info['processed'])->toBe(100);
});

test('exports are described with the same columns', function (): void {
    $export = new Export;
    $export->setRawAttributes(['exporter' => 'Not\\An\\Exporter', 'total_rows' => 5, 'processed_rows' => 5, 'successful_rows' => 5, 'completed_at' => null, 'created_at' => null]);

    $info = app(DescribeImportExportRunAction::class)->execute($export);

    expect($info['status'])->toBe('not_completed')
        ->and($info['subject'])->toBeNull()
        ->and($info['processor'])->toBe('Exporter');
});

test('the subject is the model declared by the importer', function (): void {
    $subject = app(DescribeImportExportRunAction::class)->subject(ImportRunImporter::class);

    expect($subject)->toBeString()->not->toBe('');
});

test('a run without user_id has no user', function (): void {
    expect(app(DescribeImportExportRunAction::class)->user(importRunLike([])))
        ->toBe(['state' => 'none', 'name' => null, 'id' => null]);
});

test('a failed import row reads as header: value pairs', function (): void {
    expect(FailedImportRowsTable::dataSummary(['ragione_sociale' => 'Rossi srl', 'email' => '', 'cap' => 35100]))
        ->toBe('ragione_sociale: Rossi srl · email: — · cap: 35100')
        ->and(FailedImportRowsTable::dataSummary([]))->toBeNull()
        ->and(FailedImportRowsTable::dataSummary(null))->toBeNull();
});

test('failed rows use their own loaded import even when the import ID is reused', function (): void {
    $row = new FailedImportRow;
    $row->setRawAttributes(['import_id' => 1]);
    $row->setRelation('import', importRunLike(['file_name' => 'clienti.csv']));

    $other = new FailedImportRow;
    $other->setRawAttributes(['import_id' => 1]);
    $other->setRelation('import', importRunLike(['file_name' => 'aziende.csv']));

    expect(FailedImportRowsTable::importLabel($row))->toBe('clienti.csv (#1)')
        ->and(FailedImportRowsTable::importSubject($row))->toBeString()->not->toBe('')
        ->and(FailedImportRowsTable::importLabel($other))->toBe('aziende.csv (#1)');

    $other->setRelation('import', null);
    expect(FailedImportRowsTable::importSubject($other))->toBeNull();
});
