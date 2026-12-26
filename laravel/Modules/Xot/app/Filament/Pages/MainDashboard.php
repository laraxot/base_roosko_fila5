<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Pages;

use Filament\Panel;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Nwidart\Modules\Laravel\Module;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Webmozart\Assert\Assert;

/**
 * Class Modules\Xot\Filament\Pages\MainDashboard.
 */
class MainDashboard extends XotBaseDashboard
{

    // protected static string $routePath = 'main';

    protected static ?string $title = 'Main Dashboard';

    protected static ?int $navigationSort = 1;

    /**
     * Use the canonical slug so Filament resolves the home link to this page
     * at route name `filament.{panel}.pages.dashboard`.
     */
    public static function getSlug(?Panel $panel = null): string
    {
        unset($panel);

        return 'dashboard';
    }

    public function mount(): void
    {
        $user = Auth::user();
        Assert::notNull($user, '['.__LINE__.']['.class_basename($this).']');
        // Usa roles() come metodo invece della magic property per type safety
        $modules = $user->getModules();

        if (count($modules) === 0) {
            $url = '/'.app()->getLocale();
            if ($this->isRoutable($url)) {
                redirect($url);
            }

            return;
        }

        if (count($modules) === 1) {
            $module_first = Arr::first($modules);
            Assert::isInstanceOf($module_first, Module::class);
            $module_name = $module_first->getLowerName();
            $url = '/'.$module_name.'/admin';
            redirect($url);

            return;
        }

        // In tutti gli altri casi, mostra il dashboard con i link ai moduli
    }

    public function getSubheading(): ?string
    {
        if (Auth::user()?->getModules() !== []) {
            return null;
        }

        return __('xot::main_dashboard.sections.no_modules.description');
    }

    /**
     * La home pubblica `/{lingua}` esiste solo nei progetti con un front office: in PTVX chi non ha moduli finiva su una
     * 404 subito dopo il login.
     */
    private function isRoutable(string $url): bool
    {
        try {
            Route::getRoutes()->match(Request::create($url));
        } catch (NotFoundHttpException|MethodNotAllowedHttpException) {
            return false;
        }

        return true;
    }

    /**
     * Ottiene i widget da visualizzare nella dashboard.
     *
     * @return array<string, mixed>
     */
    public function getWidgets(): array
    {
        return [];
    }

    /**
     * Ottiene il numero di colonne per i widget.
     *
     * @return int|array<string, int|string|null>
     */
    public function getColumns(): int|array
    {
        return 1;
    }
}
