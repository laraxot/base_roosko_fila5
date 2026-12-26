<?php

declare(strict_types=1);

namespace Modules\Activity\Tests\Fixtures;

use Modules\Activity\Filament\Pages\ListLogActivities;
use Modules\Activity\Filament\Resources\ActivityResource;

/**
 * Pagina ListLogActivities con risorsa ActivityResource (pagina concreta per i test)
 * (classe con nome, non anonima).
 */
final class ListLogActivitiesTranslationHarness extends ListLogActivities
{
    public static function getResource(): string
    {
        return ActivityResource::class;
    }
}
