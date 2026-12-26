<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Pages;

use Modules\Job\Filament\Widgets\QueueOverviewWidget;
use Modules\Xot\Filament\Pages\XotBaseDashboard;

class Dashboard extends XotBaseDashboard
{
    /**
     * Cruscotto della coda: job in attesa, falliti, ultima importazione (story Job 0031).
     *
     * @return array<string, class-string>
     */
    public function getWidgets(): array
    {
        return ['queue_overview' => QueueOverviewWidget::class];
    }

    public function getColumns(): int|array
    {
        return 1;
    }

    // protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';

    // public function mount(): void {
    //     $user = auth()->user();
    //     if(!$user->hasRole('super-admin')){
    //         redirect('/admin');
    //     }
    // }
}
