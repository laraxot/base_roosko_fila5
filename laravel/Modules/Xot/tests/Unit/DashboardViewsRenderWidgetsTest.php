<?php

declare(strict_types=1);

use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;
use function Safe\glob;

uses(TestCase::class);

/*
 * La vista per convenzione `<modulo>::filament.pages.dashboard` sostituisce quella di Filament: se non stampa
 * `$this->content` (o i widget), i widget registrati in getWidgets() non si vedono. Trovato sul pannello Job
 * (dashboard vuota), presente anche in Geo e User (story Job 0031).
 */
test('a module dashboard that registers widgets renders them', function (): void {
    $modules = dirname(__DIR__, 3);
    $missing = [];
    foreach (array_filter(glob($modules.'/*/app/Filament/Pages/Dashboard.php'), is_string(...)) as $page) {
        $module = basename(dirname($page, 4));
        $view = $modules.'/'.$module.'/resources/views/filament/pages/dashboard.blade.php';
        if (! str_contains(file_get_contents($page), 'function getWidgets') || ! is_file($view)) {
            continue;
        }
        $blade = file_get_contents($view);
        if (! str_contains($blade, '$this->content') && ! str_contains($blade, 'filament-widgets::widgets')) {
            $missing[] = $module;
        }
    }

    Assert::assertSame([], $missing, 'Dashboard con widget registrati ma vista che non li stampa');
});
