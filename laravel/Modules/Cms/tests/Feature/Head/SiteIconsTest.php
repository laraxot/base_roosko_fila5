<?php

declare(strict_types=1);

use Modules\Cms\Tests\TestCase;
use Modules\Xot\Datas\MetatagData;

uses(TestCase::class);

/*
 * Cms\View\Components\Head linka le icone dichiarate dal tenant (metatag.php: favicon, favicon_svg, apple_touch_icon,
 * web_manifest) prima di quelle del tema e del public root. ADR Cms 0005-tenant-site-icons.
 */

/** @param array<string, mixed> $overrides */
function cmsUseMetatag(array $overrides): void
{
    $data = MetatagData::make()->toArray();
    $instance = new ReflectionProperty(MetatagData::class, 'instance');
    $instance->setValue(null, MetatagData::from([...$data, ...$overrides]));
}

afterEach(function (): void {
    (new ReflectionProperty(MetatagData::class, 'instance'))->setValue(null, null);
});

test('the head links the icons the tenant declares, the SVG one included', function (): void {
    cmsUseMetatag([
        'favicon' => '/assets/techplanner/icons/favicon.ico',
        'favicon_svg' => '/assets/techplanner/icons/favicon.svg',
        'apple_touch_icon' => '/assets/techplanner/icons/apple-touch-icon.png',
        'web_manifest' => '/assets/techplanner/icons/site.webmanifest',
    ]);

    $this->get('/it')->assertOk()
        ->assertSee('<link rel="icon" href="'.asset('assets/techplanner/icons/favicon.ico').'" sizes="32x32">', false)
        ->assertSee('<link rel="icon" href="'.asset('assets/techplanner/icons/favicon.svg').'" type="image/svg+xml">', false)
        ->assertSee('<link rel="apple-touch-icon" href="'.asset('assets/techplanner/icons/apple-touch-icon.png').'" sizes="180x180">', false)
        ->assertSee('<link rel="manifest" href="'.asset('assets/techplanner/icons/site.webmanifest').'">', false);
});

test('without tenant icons the head falls back to the public root favicon, as before', function (): void {
    cmsUseMetatag(['favicon' => 'xot::img/favicon.ico', 'favicon_svg' => null, 'apple_touch_icon' => null, 'web_manifest' => null]);

    $html = (string) $this->get('/it')->assertOk()->getContent();

    expect($html)->toContain('<link rel="icon" href="'.asset('favicon.ico').'">')
        ->and($html)->not->toContain('<link rel="icon" href="'.asset('assets/techplanner/icons/favicon.svg'))
        ->and($html)->not->toContain('/assets/techplanner/icons/');
});

test('a declared icon that does not exist, or leaves the public root, is never linked', function (string $path): void {
    cmsUseMetatag(['favicon_svg' => $path]);

    expect((string) $this->get('/it')->assertOk()->getContent())->not->toContain('type="image/svg+xml">');
})->with([
    'missing file' => ['/assets/techplanner/icons/missing.svg'],
    'module asset notation' => ['xot::img/favicon.svg'],
    'path traversal' => ['/img/../../laravel/.env'],
]);
