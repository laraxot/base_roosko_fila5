<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Concerns;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Throwable;

use function Safe\filemtime;

/**
 * Controlli che spiegano perche' un invio "riuscito" non arriva: job fermi in coda e
 * `.env` modificato dopo `config:cache`.
 */
trait HasDeliveryDiagnostics
{
    /**
     * Job ancora in coda (connessione `database`) per le notifiche indicate.
     *
     * @param  list<class-string>  $notificationClasses
     */
    protected function pendingNotificationJobs(array $notificationClasses): int
    {
        if (config('queue.default') !== 'database') {
            return 0;
        }

        $table = config('queue.connections.database.table');

        try {
            return DB::table(is_string($table) ? $table : 'jobs')
                ->where(static function (Builder $query) use ($notificationClasses): void {
                    foreach ($notificationClasses as $class) {
                        $query->orWhere('payload', 'like', '%'.class_basename($class).'%');
                    }
                })
                ->count();
        } catch (Throwable) {
            return 0;
        }
    }

    /**
     * `.env` piu' recente della config in cache: le modifiche a `.env` non sono attive.
     */
    protected function configCacheIsStale(): bool
    {
        if (! app()->configurationIsCached()) {
            return false;
        }

        $env = app()->environmentFilePath();
        $cache = app()->getCachedConfigPath();

        return is_file($env) && is_file($cache) && filemtime($env) > filemtime($cache);
    }
}
