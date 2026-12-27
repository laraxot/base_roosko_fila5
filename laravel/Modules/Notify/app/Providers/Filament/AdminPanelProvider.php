<?php

declare(strict_types=1);

namespace Modules\Notify\Providers\Filament;

use Filament\Panel;
use LaraZeus\SpatieTranslatable\SpatieTranslatablePlugin;
use Modules\Xot\Providers\Filament\XotBasePanelProvider;

class AdminPanelProvider extends XotBasePanelProvider
{
    protected string $module = 'Notify';

    public function panel(Panel $panel): Panel
    {
        $panel = parent::panel($panel);

        // Richiesto da MailTemplateResource (estende LangBaseResource → pagine
        // LangBaseListRecords/LangBaseEditRecord). Il pacchetto ufficiale
        // lara-zeus/spatie-translatable 2.0.1 supporta Filament 5 — il vecchio
        // commento "compatibilità Filament 4.x" non è più valido. Stesso pattern
        // di Modules\Lang\Providers\Filament\LangBasePanelProvider.
        $panel->plugins([
            SpatieTranslatablePlugin::make()->defaultLocales(['en', 'it']),
        ]);

        // Campanella delle notifiche: la dichiara XotBasePanelProvider in ogni pannello (Filament
        // `->databaseNotifications()`) quando il progetto mette `xra.disable_database_notifications` a false.
        // Qui c'era un render hook globale con un trigger identico a quello di Filament: con il pannello
        // che la dichiara da se', le campanelle sarebbero diventate due.

        return $panel;
    }
}
