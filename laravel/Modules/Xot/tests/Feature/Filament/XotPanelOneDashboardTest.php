<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Panel;
use Modules\Xot\Filament\Pages\Dashboard;
use Modules\Xot\Filament\Pages\MainDashboard;
use Modules\Xot\Tests\TestCase;
use Webmozart\Assert\Assert;

uses(TestCase::class);

/*
 * #1284, story 6167 (Modules/Quaeris/docs/stories/6167-dashboard-doppia-pannelli-xot-chart-1284.story.md).
 * Il pannello `xot::admin` registra `MainDashboard` (slug forzato `dashboard`, rotta `/`) e scopriva anche
 * `Xot\Filament\Pages\Dashboard`, che ha la stessa rotta `/` e lo stesso nome di rotta: due voci di menu
 * («Dashboard», «Main Dashboard») sulla stessa pagina. Dati sintetici: solo la configurazione del pannello.
 */

/**
 * Pagine del pannello fuori dai cluster (quelle dei cluster hanno rotte prefissate dal cluster).
 *
 * @return list<class-string<Page>>
 */
function xotPanelTopLevelPages(Panel $panel, string $moduleNamespace): array
{
    /** @var list<class-string<Page>> $pages */
    $pages = array_values(array_filter(
        $panel->getPages(),
        static fn (mixed $class): bool => is_string($class)
            && str_starts_with($class, $moduleNamespace)
            && is_subclass_of($class, Page::class)
            && $class::getCluster() === null,
    ));

    return $pages;
}

/**
 * Nessuna rotta, nome di rotta o label di menu condivisi da due pagine dello stesso pannello.
 *
 * @param  list<class-string<Page>>  $pages
 */
function xotAssertNoDuplicatedPanelPages(Panel $panel, array $pages): void
{
    $byPath = [];
    $byName = [];
    foreach ($pages as $page) {
        $byPath[trim($page::getRoutePath($panel), '/')][] = $page;
        $byName[$page::getRouteName($panel)][] = $page;
    }
    $repeated = static fn (array $owners): array => array_filter($owners, static fn (array $classes): bool => count($classes) > 1);
    expect($repeated($byPath))->toBe([], 'rotte ripetute nel pannello '.$panel->getId())
        ->and($repeated($byName))->toBe([], 'nomi di rotta ripetuti nel pannello '.$panel->getId());

    $inMenu = array_values(array_filter($pages, static fn (string $page): bool => $page::shouldRegisterNavigation()));
    $originalLocale = app()->getLocale();
    try {
        foreach (['it', 'en', 'de'] as $locale) {
            app()->setLocale($locale);
            $byLabel = [];
            foreach ($inMenu as $page) {
                $labelValue = $page::getNavigationLabel();
                $byLabel[mb_strtolower(is_string($labelValue) ? $labelValue : $labelValue->toHtml())][] = $page;
            }
            expect($repeated($byLabel))->toBe([], "label ripetute nel pannello {$panel->getId()} ({$locale})");
        }
    } finally {
        app()->setLocale($originalLocale);
    }
}

it('keeps the generic Xot Dashboard out of page discovery', function (): void {
    expect(Dashboard::isDiscovered())->toBeFalse()
        ->and(MainDashboard::isDiscovered())->toBeTrue();
});

it('gives the xot panel one dashboard at its root, with no repeated route or label', function (): void {
    $panel = Filament::getPanel('xot::admin');
    Assert::isInstanceOf($panel, Panel::class);
    $pages = xotPanelTopLevelPages($panel, 'Modules\\Xot\\');

    expect($pages)->toContain(MainDashboard::class)
        ->not->toContain(Dashboard::class)
        ->and(MainDashboard::getRoutePath($panel))->toBe('/')
        ->and(MainDashboard::getRouteName($panel))->toBe('filament.xot::admin.pages.dashboard');

    xotAssertNoDuplicatedPanelPages($panel, $pages);
});
