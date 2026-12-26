<?php

declare(strict_types=1);
/**
 * @see https://github.com/mooxphp/jobs/tree/main
 */

namespace Modules\Job\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Job\Filament\Resources\JobManagerResource\Pages\ListJobManagers;
use Modules\Job\Filament\Resources\JobManagerResource\Widgets\JobStatsOverview;
use Modules\Job\Models\JobManager;
use Modules\Xot\Actions\User\GetUserIdsVisibleToViewerAction;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Override;

class JobManagerResource extends XotBaseResource
{
    protected static ?string $model = JobManager::class;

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

    /**
     * Solo l'elenco: ogni riga registra un'esecuzione della coda, crearla o modificarla a mano non ha senso.
     * `Pages/CreateJobManager` ed `EditJobManager` restano nel repo ma non sono registrate.
     */
    #[Override]
    public static function getPages(): array
    {
        return [
            'index' => ListJobManagers::route('/'),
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
