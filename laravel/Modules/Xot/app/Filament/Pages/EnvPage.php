<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Pages;

use Filament\Widgets\WidgetConfiguration;
use Modules\Xot\Filament\Traits\NavigationLabelTrait;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;
use Modules\Xot\Filament\Widgets\EnvWidget;

class EnvPage extends XotBasePage
{
    /**
     * Pagina di prova/sviluppo: solo in ambiente locale. In produzione non compare nel menu e l'indirizzo
     * risponde 403 (audit di rilascio 17/11/2026: la pagina andava in errore 500 o, per EnvPage, permetteva
     * di toccare il file .env dal pannello).
     */
    public static function canAccess(): bool
    {
        // Il controllo super-admin e' quello del trait: `parent::canAccess()` era XotBasePage e lo saltava
        return app()->isLocal() && static::superAdminCanAccess();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return app()->isLocal() && parent::shouldRegisterNavigation();
    }

    use NavigationLabelTrait;
    use SuperAdminOnlyTrait {
        canAccess as protected superAdminCanAccess;
    }

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';

    /** Vista vuota: il contenuto è il form di {@see EnvWidget} montato nell'intestazione. */
    protected string $view = 'xot::filament.pages.simple';

    /**
     * Schema delle pagine Impostazioni (come Notify → SettingPage): il form del `.env` è `EnvWidget`.
     * La vecchia vista `dashboard` chiamava `getColumns()`, che esiste solo nelle dashboard (story
     * `docs/stories/env-page-broken-unused-team-decision.story.md`, opzione B).
     *
     * @return array<int, WidgetConfiguration>
     */
    public function getHeaderWidgets(): array
    {
        return [
            EnvWidget::make(),
        ];
    }
}
