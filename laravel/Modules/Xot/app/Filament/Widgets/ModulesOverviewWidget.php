<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Widgets;

use Modules\Xot\Actions\Filament\GetAccessibleModulePanelsAction;

/**
 * Panoramica dei pannelli di modulo che l'utente può aprire, da mettere in una dashboard qualsiasi.
 *
 * Stessi dati dell'hub del pannello principale ({@see GetAccessibleModulePanelsAction}): nome e
 * descrizione dalle traduzioni del modulo (`<modulo>::module.name` / `.description`).
 */
class ModulesOverviewWidget extends XotBaseWidget
{
    protected int|string|array $columnSpan = 'full';

    /**
     * @return list<array{name: string, name_lower: string, url: string, icon: string, description: string}>
     */
    public function getModules(): array
    {
        $modules = [];
        foreach (app(GetAccessibleModulePanelsAction::class)->execute() as $panel) {
            $modules[] = [
                'name' => $panel->name,
                'name_lower' => strtolower($panel->module),
                'url' => $panel->url,
                'icon' => $panel->icon,
                'description' => $panel->description,
            ];
        }

        return $modules;
    }

    public static function canView(): bool
    {
        return true;
    }
}
