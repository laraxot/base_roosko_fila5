<?php

declare(strict_types=1);

namespace Modules\Job\Tests\Fixtures;

use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Models\Import as FilamentImport;
use Modules\Job\Models\Import;
use Modules\Xot\Filament\Actions\Imports\XotBaseImporter;

/**
 * Importer minimo del modulo: i test di Job non dipendono dagli importer dei moduli di dominio.
 */
final class ImportRunImporter extends XotBaseImporter
{
    protected static ?string $model = Import::class;

    /**
     * @return array<ImportColumn>
     */
    public static function getColumns(): array
    {
        return [];
    }

    public static function getCompletedNotificationBody(FilamentImport $import): string
    {
        return '';
    }
}
