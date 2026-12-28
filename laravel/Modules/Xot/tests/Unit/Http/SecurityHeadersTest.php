<?php

declare(strict_types=1);

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Xot\Http\Middleware\SecurityHeadersMiddleware;
use Modules\Xot\Tests\TestCase;
use Symfony\Component\HttpFoundation\Response;

/*
 * Header di sicurezza su pannelli e API (REQ-33 della gara Viveracqua, module_quaeris_fila5#76).
 * Prima SecurityMiddleware stava solo sul gruppo `web`: le pagine dei pannelli Filament (che
 * dichiarano la propria lista di middleware) e le API ne restavano senza.
 */

uses(TestCase::class);

test('la firma di rinuncia non resta in cache e non passa nel referrer', function (): void {
    foreach (['GET', 'POST'] as $method) {
        $request = Request::create('/quaeris/opt-out/7/42?signature=prova', $method);
        $response = new Response;
        SecurityHeadersMiddleware::apply($response, $request);

        expect($response->headers->hasCacheControlDirective('no-store'))->toBeTrue()
            ->and($response->headers->get('Referrer-Policy'))->toBe('no-referrer');
    }
});

test('la pagina di login del pannello porta gli header di sicurezza', function (): void {
    $response = $this->get('/admin/login');

    $response->assertOk()
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

    expect((string) $response->headers->get('Content-Security-Policy'))->toContain("frame-ancestors 'none'")
        // COEP require-corp bloccava le immagini di altre origini che la CSP ammette.
        ->and($response->headers->has('Cross-Origin-Embedder-Policy'))->toBeFalse();
});

test('anche una risposta delle API porta gli header, senza il controllo CSRF delle pagine', function (): void {
    // Una rotta del gruppo `api` registrata qui: si prova il gruppo, non Passport (che nei test
    // non ha le chiavi). Una POST senza token CSRF: con SecurityMiddleware sulle API sarebbe 419.
    Route::middleware('api')->post('/api/xot-security-headers-probe', static fn (): JsonResponse => response()->json(['ok' => true]));

    $this->postJson('/api/xot-security-headers-probe')
        ->assertOk()
        ->assertHeader('Cache-Control', 'no-store, private')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'DENY');
});

test('su HTTPS il login del pannello porta HSTS e CSP completa, su HTTP niente HSTS', function (): void {
    config(['security.headers.hsts' => null]);
    $secure = $this->get('https://localhost/admin/login');

    $secure->assertOk()
        ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');

    $csp = (string) $secure->headers->get('Content-Security-Policy');
    expect($csp)->toContain("default-src 'self'")
        ->toContain("object-src 'none'")
        ->toContain("base-uri 'self'")
        ->toContain("form-action 'self'")
        ->toContain("worker-src 'self' blob:")
        ->toContain("manifest-src 'self'")
        ->toContain('upgrade-insecure-requests')
        // leaflet.css della mappa UI sta su unpkg: senza, la CSP la bloccava (#76).
        ->toContain('https://unpkg.com');

    $plain = $this->get('http://localhost/admin/login');
    $plain->assertOk();
    expect($plain->headers->has('Strict-Transport-Security'))->toBeFalse()
        ->and((string) $plain->headers->get('Content-Security-Policy'))->not->toContain('upgrade-insecure-requests');
});

test('permissions policy e HSTS si cambiano dalla configurazione del progetto', function (): void {
    config(['security.headers.permissions_policy' => null, 'security.headers.hsts' => null]);
    expect(SecurityHeadersMiddleware::permissionsPolicy())->toContain('camera=()')->toContain('fullscreen=(self)')
        ->and(SecurityHeadersMiddleware::strictTransportSecurity())->toBe('max-age=31536000; includeSubDomains; preload');

    config(['security.headers.permissions_policy' => ['camera' => '(self)']]);
    // Si sovrascrive solo la funzione indicata: le altre restano chiuse.
    expect(SecurityHeadersMiddleware::permissionsPolicy())->toContain('camera=(self)')->toContain('microphone=()');

    config(['security.headers.hsts' => ['max_age' => 600, 'include_subdomains' => false, 'preload' => false]]);
    expect(SecurityHeadersMiddleware::strictTransportSecurity())->toBe('max-age=600');

    config(['security.headers.hsts' => ['max_age' => 0]]);
    expect(SecurityHeadersMiddleware::strictTransportSecurity())->toBeNull();
});

test('anche il pannello admin principale porta gli header sulla pagina di login', function (): void {
    config(['security.headers.hsts' => null]);
    $this->get('https://localhost/admin/login')
        ->assertOk()
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
});
