<?php

declare(strict_types=1);

use Modules\Job\Filament\Resources\ExportResource;
use Modules\Job\Filament\Resources\FailedImportRowResource;
use Modules\Job\Filament\Resources\ImportResource;
use Modules\Job\Tests\TestCase;

uses(TestCase::class);

/*
 * Importazioni, esportazioni e righe scartate le scrive Filament (ImportAction/ExportAction, job ImportCsv):
 * nel pannello si consultano soltanto. Prima c'erano «Nuovo» e «Modifica» su form con colonne inesistenti.
 */
it('registers only the list page', function (string $resource): void {
    /** @var class-string<ImportResource|ExportResource|FailedImportRowResource> $resource */
    expect(array_keys($resource::getPages()))->toBe(['index']);
})->with([
    'imports' => [ImportResource::class],
    'exports' => [ExportResource::class],
    'failed import rows' => [FailedImportRowResource::class],
]);
