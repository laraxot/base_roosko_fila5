<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Widgets;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Artisan;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;
use Modules\Xot\Filament\Widgets\XotBaseWidget;

/**
 * Gemello Filament del ritirato Http\Livewire\Schedule\Status.
 */
class ScheduleStatusWidget extends XotBaseWidget
{
    use SuperAdminOnlyTrait;

    public string $out = '';

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return static::canAccess();
    }

    public function artisan(string $cmd): void
    {
        if (! in_array($cmd, $this->getAllowedCommands(), true)) {
            return;
        }

        if (! static::canAccess()) {
            throw new AuthorizationException('Only super-admins may run scheduler commands.');
        }

        $this->out .= '<hr/>';
        Artisan::call($cmd);
        $this->out .= e(Artisan::output());
        $this->out .= '<hr/>';
    }

    /**
     * @return array<int, string>
     */
    public function getAllowedCommands(): array
    {
        return [
            'job:schedule-list',
            'schedule:clear-cache',
            'schedule:list',
            'schedule:run',
            'schedule:test',
            'schedule-monitor:sync',
            'schedule-monitor:list',
        ];
    }
}
