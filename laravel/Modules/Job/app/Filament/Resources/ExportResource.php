<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Job\Filament\Resources\ExportResource\Pages\ListExports;
use Modules\Job\Models\Export;
use Modules\Xot\Actions\User\ScopeRecordsToViewerAction;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Override;

class ExportResource extends XotBaseResource
{
    protected static ?string $model = Export::class;

    /**
     * Sola consultazione: le righe le scrive Filament (`ExportAction`) durante l'esportazione; creare o modificare
     * a mano un record di log non ha senso. Le pagine Create/Edit restano su disco ma non sono più instradate.
     */
    #[Override]
    public static function getPages(): array
    {
        return [
            'index' => ListExports::route('/'),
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
        return app(ScopeRecordsToViewerAction::class)->execute(parent::getEloquentQuery(), userIdColumns: ['user_id']);
    }
}
