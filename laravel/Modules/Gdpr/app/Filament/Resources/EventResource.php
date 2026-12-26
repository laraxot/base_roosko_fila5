<?php

declare(strict_types=1);

namespace Modules\Gdpr\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Gdpr\Actions\Security\ScopeGdprRecordsToViewerAction;
use Modules\Gdpr\Filament\Resources\EventResource\Pages\CreateEvent;
use Modules\Gdpr\Filament\Resources\EventResource\Pages\EditEvent;
use Modules\Gdpr\Filament\Resources\EventResource\Pages\ListEvents;
use Modules\Gdpr\Models\Event;
use Modules\Xot\Filament\Resources\XotBaseResource;

class EventResource extends XotBaseResource
{
    protected static ?string $model = Event::class;

    #[\Override]
    public static function getRelations(): array
    {
        return [];
    }

    #[\Override]
    public static function getPages(): array
    {
        return [
            'index' => ListEvents::route('/'),
            'create' => CreateEvent::route('/create'),
            'edit' => EditEvent::route('/{record}/edit'),
        ];
    }

    /**
     * L'evento GDPR registra `ip`, `action` e `payload` dell'interessato indicato da `subject_id`
     * (l'id dell'utente, come lo scrivono `SaveGdprConsentsAction` e `DeleteAccountAction`). Vale
     * la stessa restrizione dei consensi: il pannello del modulo non ha tenancy e senza filtro
     * mostrava gli eventi di ogni gestore (art. 8.1 lettera c, laraxot/module_quaeris_fila5#163).
     *
     * @return Builder<Model>
     */
    #[\Override]
    public static function getEloquentQuery(): Builder
    {
        return app(ScopeGdprRecordsToViewerAction::class)
            ->execute(parent::getEloquentQuery(), ['subject_id']);
    }
}
