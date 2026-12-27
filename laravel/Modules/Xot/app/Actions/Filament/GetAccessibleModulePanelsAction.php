<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Filament;

use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;
use Modules\Xot\Actions\Module\GetModuleLabelAction;
use Modules\Xot\Datas\ModulePanelData;
use Spatie\QueueableAction\QueueableAction;

/**
 * I pannelli di modulo (`<modulo>::admin`) che l'utente può aprire, nell'ordine del menu.
 *
 * Stessa regola della voce di menu di {@see GetModulesNavigationItems}: ruolo `<modulo>::admin`.
 * In più il pannello deve esistere e `canAccessPanel()` deve dire di sì (utente attivo, non
 * cancellato), così l'hub non mostra una scheda che porta a un 403 o a un 404.
 *
 * @see ../../../docs/filament/main-panel-hub.md
 */
class GetAccessibleModulePanelsAction
{
    use QueueableAction;

    /**
     * @return list<ModulePanelData>
     */
    public function execute(?Authenticatable $user = null): array
    {
        $user ??= Auth::user();
        if (! $user instanceof FilamentUser || ! method_exists($user, 'hasRole')) {
            return [];
        }

        $panels = Filament::getPanels();
        $labels = app(GetModuleLabelAction::class);
        $configs = app(GetModulesNavigationItems::class)->getCachedModuleConfigs();
        usort($configs, static fn (array $a, array $b): int => $a['sort'] <=> $b['sort']);

        $out = [];
        foreach ($configs as $config) {
            $panelId = $config['module_low'].'::admin';
            $panel = $panels[$panelId] ?? null;
            if ($panel === null || ! $user->hasRole($panelId) || ! $user->canAccessPanel($panel)) {
                continue;
            }

            $out[] = new ModulePanelData(
                module: $config['module'],
                panelId: $panelId,
                name: $labels->execute($config['module']),
                description: $labels->execute($config['module'], GetModuleLabelAction::DESCRIPTION),
                icon: $config['icon'],
                url: '/'.$panel->getPath(),
                sort: $config['sort'],
            );
        }

        return $out;
    }
}
