<?php

declare(strict_types=1);

namespace Modules\UI\Tests\Feature;

use Modules\UI\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;
use function Safe\preg_replace;

uses(TestCase::class)->group('no-ui-db');

function fourFileOrSkip(string $relativePath): string
{
    $path = base_path('Themes/Four/'.$relativePath);

    if (! file_exists($path)) {
        Assert::markTestSkipped('Theme Four not present in this install.');
    }

    return file_get_contents($path);
}

function switchSource(string $module): string
{
    return file_get_contents(base_path('Modules/'.$module.'/resources/views/components/ui/light-dark-switch.blade.php'));
}

it('defines the tailwind dark variant on the dark class so the switch changes the page', function (): void {
    $css = fourFileOrSkip('resources/css/app.css');

    Assert::assertStringContainsString('@custom-variant dark (&:where(.dark, .dark *));', $css);
});

it('applies the saved theme before first paint in every theme layout', function (): void {
    foreach (['auth', 'base', 'guest', 'main'] as $layout) {
        $html = fourFileOrSkip('resources/views/components/layouts/'.$layout.'.blade.php');

        Assert::assertStringContainsString('<x-pub_theme::theme-init />', $html, $layout.' layout');
    }

    $init = fourFileOrSkip('resources/views/components/theme-init.blade.php');

    Assert::assertStringContainsString("localStorage.getItem('filament:theme:mode')", $init);
    Assert::assertStringContainsString("--default-theme-mode', 'system'", $init);
    Assert::assertStringContainsString("classList.toggle('dark'", $init);
    Assert::assertStringContainsString('prefers-color-scheme: dark', $init);
});

it('never loads a second Alpine from a CDN in a theme layout', function (): void {
    foreach (['auth', 'base', 'guest', 'main'] as $layout) {
        $html = fourFileOrSkip('resources/views/components/layouts/'.$layout.'.blade.php');
        $withoutComments = preg_replace('/<!--.*?-->/s', '', $html);

        Assert::assertDoesNotMatchRegularExpression('/<script[^>]+alpinejs/i', $withoutComments, $layout.' layout loads a second Alpine');
    }
});

it('keeps the theme switch accessible, persistent and silent', function (): void {
    foreach (['UI', 'User'] as $module) {
        $source = switchSource($module);

        Assert::assertStringContainsString('type="button"', $source, $module);
        Assert::assertStringContainsString("aria-label=\"{{ __('ui::auth.navigation.theme_toggle') }}\"", $source, $module);
        Assert::assertStringContainsString("localStorage.setItem('filament:theme:mode', mode)", $source, $module);
        Assert::assertStringContainsString("new CustomEvent('theme-changed'", $source, $module);
        Assert::assertStringNotContainsString('Audio(', $source, $module.' plays missing sound files');
    }
});

it('keeps the two copies of the theme switch identical', function (): void {
    Assert::assertSame(switchSource('UI'), switchSource('User'));
});

it('wraps the language switcher items in a list inside the theme navigation', function (): void {
    $nav = fourFileOrSkip('resources/views/components/navigation.blade.php');

    Assert::assertMatchesRegularExpression('/<ul[^>]*>\s*<x-lang::language-switcher \/>\s*<\/ul>/', $nav);
    Assert::assertStringContainsString('<x-ui.user-panel-links />', $nav);
});
