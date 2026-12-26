<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Feature\Seo;

use Modules\Xot\Tests\TestCase;

use function Safe\file_get_contents;
use function Safe\filesize;

uses(TestCase::class);

it('serves robots.txt with reserved areas disallowed', function (): void {
    $response = $this->get('/robots.txt');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
    $response->assertSee('User-agent: *', false);
    $response->assertSee('Disallow: /admin/', false);
    $response->assertSee('Disallow: /*/dashboard/', false);
    $response->assertSee('Sitemap: '.url('/sitemap.xml'), false);
});

it('serves a valid sitemap.xml without scaffold or reserved urls', function (): void {
    $response = $this->get('/sitemap.xml');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    $response->assertSee('<loc>'.url('/').'</loc>', false);
    $response->assertDontSee('genesis', false);
    $response->assertDontSee('/admin', false);
});

it('serves security.txt and uses the configured contact only', function (): void {
    config(['app.security_contact' => 'mailto:security@example.org']);

    $response = $this->get('/.well-known/security.txt');

    $response->assertOk();
    $response->assertSee('Contact: mailto:security@example.org', false);
    $response->assertSee('Preferred-Languages: it, en', false);
    $response->assertSee('Canonical: '.url('/.well-known/security.txt'), false);
});

it('keeps genesis scaffold out of navigation and layout title', function (): void {
    $files = [
        'Modules/UI/resources/views/components/ui/marketing/header.blade.php',
        'Modules/Cms/resources/views/components/headernav/simple.blade.php',
        'Modules/Cms/resources/views/components/blocks/headernav/simple.blade.php',
        'Modules/UI/resources/views/components/layouts/main.blade.php',
    ];

    foreach ($files as $file) {
        $content = file_get_contents(base_path($file));
        expect($content)->not->toContain('/genesis/')
            ->and($content)->not->toContain("'Genesis'");
    }
});

it('localizes 404 and 500 error pages', function (): void {
    app()->setLocale('it');

    $this->get('/pagina-che-non-esiste-fo-fix-alta')
        ->assertNotFound()
        ->assertSee('Pagina non trovata', false)
        ->assertSee('lang="it"', false);

    expect(__('errors.500.title'))->toBe('Errore del server');
});

it('ships a non empty favicon and strips X-Powered-By at the front controller', function (): void {
    $favicon = base_path('../public_html/favicon.ico');
    expect(file_exists($favicon))->toBeTrue()
        ->and(filesize($favicon))->toBeGreaterThan(0);

    $index = file_get_contents(base_path('../public_html/index.php'));
    expect($index)->toContain("header_remove('X-Powered-By')");
});
