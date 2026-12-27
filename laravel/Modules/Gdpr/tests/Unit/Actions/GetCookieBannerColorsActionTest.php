<?php

declare(strict_types=1);

use Filament\Support\Colors\Color;
use Modules\Gdpr\Actions\Cookie\GetCookieBannerColorsAction;
use Modules\Gdpr\Tests\TestCase;
use Webmozart\Assert\Assert;

uses(TestCase::class);

/*
 * Il banner dei cookie prende il colore del marchio del progetto (filament_primary di metatag) solo se il progetto
 * ne dichiara uno; senza, resta il comportamento di prima (--bs-primary del tema o il blu istituzionale).
 */

it('leaves the banner colors to the theme when the project declares no brand color', function (): void {
    config(['metatag.filament_primary' => null]);

    expect(app(GetCookieBannerColorsAction::class)->execute())->toBeNull();
});

it('uses the brand shade 600 with white text when it reaches AA contrast', function (): void {
    config(['metatag.filament_primary' => [50 => '#f0fdfa', 100 => '#ccfbf1', 200 => '#99f6e4', 300 => '#5eead4', 400 => '#2dd4bf',
        500 => '#0e7f76', 600 => '#0f766e', 700 => '#115e59', 800 => '#134e4a', 900 => '#0f3f3c', 950 => '#042f2e']]);

    expect(app(GetCookieBannerColorsAction::class)->execute())
        ->toBe(['primary' => '#0f766e', 'on_primary' => '#ffffff', 'text' => '#0f766e']);
});

it('switches to dark text and a darker link shade on a light brand color', function (): void {
    config(['metatag.filament_primary' => 'yellow']);

    $colors = app(GetCookieBannerColorsAction::class)->execute();
    Assert::isArray($colors);

    expect($colors['primary'])->toBe(Color::Yellow[600])
        ->and($colors['on_primary'])->toBe('#1a1a1a')
        ->and(Color::isTextContrastRatioAccessible($colors['text'], '#ffffff'))->toBeTrue();
});

it('renders the brand tokens into the banner styles', function (): void {
    config(['metatag.filament_primary' => [50 => '#f0fdfa', 100 => '#ccfbf1', 200 => '#99f6e4', 300 => '#5eead4', 400 => '#2dd4bf',
        500 => '#0e7f76', 600 => '#0f766e', 700 => '#115e59', 800 => '#134e4a', 900 => '#0f3f3c', 950 => '#042f2e']]);
    config(['gdpr.config.info_banner' => true]);

    $html = view('cookie-consent::index')->render();

    expect($html)->toContain('--gdpr-primary: #0f766e')
        ->toContain('--gdpr-on-primary: #ffffff')
        ->toContain('var(--gdpr-primary, var(--bs-primary, #0057ad))');
});
