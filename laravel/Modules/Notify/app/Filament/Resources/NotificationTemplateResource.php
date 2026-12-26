<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Notify\Filament\Resources\NotificationTemplateResource\Pages\PreviewNotificationTemplate;
use Modules\Notify\Models\NotificationTemplate;
use Modules\Xot\Actions\User\ScopeRecordsToViewerAction;
use Modules\Xot\Filament\Resources\XotBaseResource;

class NotificationTemplateResource extends XotBaseResource
{
    protected static ?string $model = NotificationTemplate::class;

    public static function getPages(): array
    {
        return [
            ...parent::getPages(),
            'preview' => PreviewNotificationTemplate::route('/{record}/preview')];
    }

    /**
     * Solo i template dei gestori di chi guarda (undicesimo giro
     * laraxot/module_quaeris_fila5#72, REQ-17): il pannello Notify non
     * ha tenancy e `notify::admin` bypassa le policy, e questa
     * risorsa elencava oggetto e corpo dei template di tutti i
     * gestori — il `getEloquentQuery()` qui era solo un commento, che
     * i censimenti a grep leggevano come restrizione presente.
     * Stessa regola di NotificationLogResource sulla colonna
     * `tenant_id`: generici senza gestore solo super-admin,
     * fail-closed; nessun principale nessuna riga.
     *
     * @return Builder<Model>
     */
    #[\Override]
    public static function getEloquentQuery(): Builder
    {
        return app(ScopeRecordsToViewerAction::class)->execute(parent::getEloquentQuery(), tenantIdColumns: ['tenant_id']);
    }
}
