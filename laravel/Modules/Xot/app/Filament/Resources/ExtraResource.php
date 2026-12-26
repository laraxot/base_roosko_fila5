<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Resources;

use Filament\Resources\RelationManagers\RelationManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Actions\User\ScopeRecordsToViewerAction;
use Modules\Xot\Filament\Resources\ExtraResource\Pages\CreateExtra;
use Modules\Xot\Filament\Resources\ExtraResource\Pages\EditExtra;
use Modules\Xot\Filament\Resources\ExtraResource\Pages\ListExtras;
use Modules\Xot\Models\Extra;

class ExtraResource extends XotBaseResource
{
    protected static ?string $model = Extra::class;

    /**
     * Il pannello Xot non ha tenancy e il ruolo admin bypassa le policy:
     * senza questa restrizione la lista mostrava gli extra di ogni gestore,
     * compresi gli `extra_attributes` dei contatti (quinto giro
     * laraxot/module_quaeris_fila5#72, REQ-17). L'extra non porta il
     * gestore: lo restringono chi lo ha creato o aggiornato, con la stessa
     * regola chi-vede-chi delle altre risorse di servizio. Gli extra di
     * sistema (nessun autore) restano al solo super-admin, fail-closed.
     *
     * @return Builder<Model>
     */
    #[\Override]
    public static function getEloquentQuery(): Builder
    {
        return app(ScopeRecordsToViewerAction::class)->execute(
            parent::getEloquentQuery(),
            userIdColumns: ['created_by', 'updated_by'],
        );
    }

    /**
     * @return array<string, class-string<RelationManager>>
     */
    #[\Override]
    public static function getRelations(): array
    {
        return [];
    }

    #[\Override]
    public static function getPages(): array
    {
        return [
            'index' => ListExtras::route('/'),
            'create' => CreateExtra::route('/create'),
            'edit' => EditExtra::route('/{record}/edit'),
        ];
    }
}
