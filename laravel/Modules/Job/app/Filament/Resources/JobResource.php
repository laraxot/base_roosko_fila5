<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Job\Filament\Resources\JobResource\Pages\ListJobs;
use Modules\Job\Filament\Resources\JobResource\Widgets\JobStatsOverview;
use Modules\Job\Models\Job;
use Modules\Xot\Actions\User\GetUserIdsVisibleToViewerAction;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Override;

class JobResource extends XotBaseResource
{
    protected static ?string $model = Job::class;

    /**
     * Righe di sistema senza proprietario (quattordicesimo giro
     * laraxot/module_quaeris_fila5#72, REQ-17): il pannello Job non
     * ha tenancy e `job::admin` bypassa le policy, ma payload,
     * soggetto ed eccezione dei job sono dati dei gestori e la tabella
     * non porta ne' utente ne' gestore a cui restringere. Come le
     * righe di sistema degli altri moduli: solo super-admin,
     * fail-closed per chiunque altro.
     *
     * @return Builder<Model>
     */
    #[Override]
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        return app(GetUserIdsVisibleToViewerAction::class)->execute() === null
            ? $query
            : $query->whereRaw('1 = 0');
    }

    #[Override]
    public static function getRelations(): array
    {
        return [];
    }

    #[Override]
    public static function getPages(): array
    {
        // D-3: jobs è scritto dalla coda — niente Create/Edit/payload; BoardJobs non esiste più.
        return [
            'index' => ListJobs::route('/'),
        ];
    }

    #[Override]
    public static function getWidgets(): array
    {
        return [
            JobStatsOverview::class,
        ];
    }
}
