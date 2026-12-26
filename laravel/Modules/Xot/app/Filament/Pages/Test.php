<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Pages;

use Modules\Xot\Filament\Traits\NavigationPageLabelTrait;

class Test extends XotBasePage
{
    use NavigationPageLabelTrait;

    /**
     * Pagina di prova/sviluppo: solo in ambiente locale. In produzione non compare nel menu e l'indirizzo
     * risponde 403 (audit di rilascio 17/11/2026: la pagina andava in errore 500 o, per EnvPage, permetteva
     * di toccare il file .env dal pannello).
     */
    public static function canAccess(): bool
    {
        return app()->isLocal() && parent::canAccess();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return app()->isLocal() && parent::shouldRegisterNavigation();
    }

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected string $view = 'xot::filament.pages.simple';
}
