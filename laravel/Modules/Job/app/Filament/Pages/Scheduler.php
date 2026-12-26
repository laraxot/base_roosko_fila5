<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Pages;

use Modules\Job\Actions\Scheduler\ReadSchedulerStatusAction;
use Modules\Job\Actions\Scheduler\RecordSchedulerHeartbeatAction;
use Modules\Job\Filament\Resources\FailedJobResource;
use Modules\Job\Filament\Resources\JobResource;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Traits\NavigationLabelTrait;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;

/**
 * Pianificazione: i comandi pianificati nel codice da tutti i moduli (lo Schedule di Laravel), quando ripartono, se lo
 * scheduler gira davvero (battito dell'ultimo minuto) e come sta la coda, con la riga cron e il comando del worker da
 * usare. La "Pianificazione" a database (ScheduleResource) e' un'altra cosa: lavori creati a mano dal pannello.
 *
 * @see ReadSchedulerStatusAction
 * @see RecordSchedulerHeartbeatAction
 */
final class Scheduler extends XotBasePage
{
    // Etichetta, gruppo, icona e ordine nel menu dal file di lingua della pagina.
    use NavigationLabelTrait;
    use SuperAdminOnlyTrait;

    protected static ?string $slug = 'scheduler';

    public function getTitle(): string
    {
        return trans('job::scheduler.title');
    }

    /** @return array<string, mixed> */
    protected function getViewData(): array
    {
        return [
            'status' => app(ReadSchedulerStatusAction::class)->execute(),
            'jobsUrl' => JobResource::getUrl('index'),
            'failedUrl' => FailedJobResource::getUrl('index'),
            'artisan' => base_path('artisan'),
        ];
    }
}
