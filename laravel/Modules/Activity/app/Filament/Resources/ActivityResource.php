<?php

/**
 * Activity Resource Class.
 *
 * Orchestrator Filament per il modello Activity: form/table via Schema/Table XotBase auto-discovery.
 */

declare(strict_types=1);

namespace Modules\Activity\Filament\Resources;

use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Activity\Actions\Query\ScopeActivitiesToViewerAction;
use Modules\Activity\Models\Activity;
use Modules\Xot\Filament\Resources\XotBaseResource;

/**
 * Resource audit log: solo modello; form in Schemas/ActivityForm, colonne in Tables/ActivitiesTable.
 */
class ActivityResource extends XotBaseResource
{
    protected static ?string $model = Activity::class;

    /**
     * Il pannello del modulo non ha tenancy e il ruolo admin bypassa le
     * policy: senza questa restrizione la lista mostrava le righe di ogni
     * gestore (laraxot/module_quaeris_fila5#163, #72, REQ-17).
     *
     * @return Builder<Model>
     */
    #[\Override]
    public static function getEloquentQuery(): Builder
    {
        return app(ScopeActivitiesToViewerAction::class)->execute(parent::getEloquentQuery(), Filament::auth()->user());
    }
}
