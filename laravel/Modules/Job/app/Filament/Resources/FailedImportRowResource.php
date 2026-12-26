<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Job\Filament\Resources\FailedImportRowResource\Pages\ListFailedImportRows;
use Modules\Job\Models\FailedImportRow;
use Modules\Xot\Actions\User\ScopeRecordsToViewerAction;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Override;

class FailedImportRowResource extends XotBaseResource
{
    protected static ?string $model = FailedImportRow::class;

    #[Override]
    public function getFormSchemaOld(): array
    {
        return [
            'import_class' => TextInput::make('import_class')->required()->maxLength(255),
            'row_number' => TextInput::make('row_number')->numeric()->required(),
            'row_data' => Textarea::make('row_data')->required()->columnSpanFull(),
            'error_message' => Textarea::make('error_message')->required()->columnSpanFull(),
        ];
    }

    #[Override]
    public static function getRelations(): array
    {
        return [];
    }

    /**
     * Sola consultazione: le righe scartate le scrive il job Filament `ImportCsv` durante l'importazione; creare o modificare
     * a mano un record di log non ha senso. Le pagine Create/Edit restano su disco ma non sono più instradate.
     */
    #[Override]
    public static function getPages(): array
    {
        return [
            'index' => ListFailedImportRows::route('/'),
        ];
    }

    /**
     * Il pannello del modulo non ha tenancy e il ruolo admin bypassa le
     * policy: senza questa restrizione la lista mostrava le righe di ogni
     * gestore (laraxot/module_quaeris_fila5#163, #72, REQ-17).
     *
     * @return Builder<Model>
     */
    #[Override]
    public static function getEloquentQuery(): Builder
    {
        return app(ScopeRecordsToViewerAction::class)->execute(parent::getEloquentQuery()->with('import'), relatedOwner: ['foreign_key' => 'import_id', 'table' => 'imports', 'key' => 'id', 'owner_column' => 'user_id', 'owner' => 'user']);
    }
}
