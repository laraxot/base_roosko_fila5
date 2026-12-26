<?php

declare(strict_types=1);

namespace Modules\UI\Actions\Panel;

use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Str;
use Modules\UI\Datas\PanelLinkData;
use Nwidart\Modules\Facades\Module;
use Spatie\QueueableAction\QueueableAction;

/**
 * Elenca i pannelli Filament (`/admin` e quelli dei moduli) a cui l'utente puo' entrare, per il menu sotto l'avatar.
 *
 * L'accesso lo decide il modello (`FilamentUser::canAccessPanel`), non questa Action: cosi' il menu non offre mai un link
 * che finirebbe in 403. Senza `FilamentUser` vale la regola di Filament stesso: ammesso solo in ambiente `local`.
 * Gli URL sono relativi all'host della richiesta (`url()`), non a `APP_URL`: da un IP della LAN o da un altro tenant il
 * link resta sullo stesso sito. Prima `/admin`, poi gli altri in ordine alfabetico.
 */
final class ListUserPanelLinksAction
{
    use QueueableAction;

    private const string MAIN_PANEL_ID = 'admin';

    /** @return array<int, PanelLinkData> */
    public function execute(?Authenticatable $user): array
    {
        if ($user === null) {
            return [];
        }

        return collect(Filament::getPanels())
            ->filter(fn (Panel $panel): bool => $this->canAccess($user, $panel))
            ->map(fn (Panel $panel): PanelLinkData => new PanelLinkData(
                id: $panel->getId(),
                label: $this->labelFor($panel->getId()),
                url: url($panel->getPath()),
            ))
            ->sortBy(fn (PanelLinkData $link): string => ($link->id === self::MAIN_PANEL_ID ? '0' : '1').Str::lower($link->label))
            ->values()
            ->all();
    }

    private function canAccess(Authenticatable $user, Panel $panel): bool
    {
        if ($user instanceof FilamentUser) {
            return $user->canAccessPanel($panel);
        }

        return app()->environment('local');
    }

    private function labelFor(string $panelId): string
    {
        if ($panelId === self::MAIN_PANEL_ID) {
            return trans('ui::auth.user_dropdown.admin_panel');
        }

        $moduleKey = Str::before($panelId, '::');

        return Module::find($moduleKey)?->getName() ?? Str::headline($moduleKey);
    }
}
