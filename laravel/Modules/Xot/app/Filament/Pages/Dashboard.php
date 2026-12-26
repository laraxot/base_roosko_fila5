<?php

declare(strict_types=1);
/**
 * @see https://medium.com/@laravelprotips/filament-streamline-multiple-widgets-with-one-dynamic-livewire-filter-ed05c978a97f
 */

namespace Modules\Xot\Filament\Pages;

use Filament\Widgets\Widget;
use Filament\Widgets\WidgetConfiguration;

class Dashboard extends XotBaseDashboard
{
    /**
     * Fuori dalla scoperta automatica (#1284, story 6167).
     *
     * Il pannello `xot::admin` registra `MainDashboard`, che forza lo slug `dashboard` e ha la
     * rotta `/` della Dashboard di Filament. Scoperta dalla cartella, questa pagina prendeva
     * la stessa rotta e lo stesso nome di rotta (`pages.dashboard`, vinceva `MainDashboard`
     * perche' registrata dopo) e aggiungeva una seconda voce «Dashboard» nel menu che portava
     * alla stessa pagina, accesa insieme a «Main Dashboard». La classe resta per chi la registra
     * a mano in un altro pannello.
     */
    protected static bool $isDiscovered = false;

    /**
     * @return array<class-string<Widget>|WidgetConfiguration>
     */
    public function getWidgets(): array
    {
        return [];
    }
}
