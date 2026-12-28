<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\RateLimiter;
use Modules\Xot\Http\Middleware\SecurityMiddleware;
use Modules\Xot\Tests\TestCase;
use Symfony\Component\HttpKernel\Exception\HttpException;

/*
 * Throttle sugli invii sensibili (REQ-33, module_quaeris_fila5#76): il login web
 * accetta 10 POST al minuto per IP, l'undicesima e' 429. Le GET non consumano
 * il limite stretto. Il throttle del pannello Filament (rateLimit(5) per
 * IP+email in PanelLogin) e' coperto da PanelLoginRateLimitKeyTest.
 */

uses(TestCase::class);

function securityMiddlewareLoginPost(): Response
{
    session()->put('_token', 'test-csrf-token-76');
    $token = 'test-csrf-token-76';
    $request = Request::create('https://localhost/auth/login', 'POST', ['_token' => $token], [], [], [
        'REMOTE_ADDR' => '203.0.113.76',
        'HTTP_REFERER' => 'https://localhost/auth/login',
    ]);

    $response = (new SecurityMiddleware)->handle(
        $request,
        static fn (): Response => new Response('ok'),
    );

    if (! $response instanceof Response) {
        throw new UnexpectedValueException('SecurityMiddleware must return a Response');
    }

    return $response;
}

test('il login web blocca con 429 oltre 10 invii al minuto per IP', function (): void {
    RateLimiter::clear('security:rate_limit:auth/login:203.0.113.76');

    for ($i = 0; $i < 10; $i++) {
        expect(securityMiddlewareLoginPost()->getStatusCode())->toBe(200);
    }

    try {
        securityMiddlewareLoginPost();
        $this->fail('Undicesimo invio di login non bloccato');
    } catch (HttpException $e) {
        expect($e->getStatusCode())->toBe(429);
    } finally {
        RateLimiter::clear('security:rate_limit:auth/login:203.0.113.76');
    }
});

test('la risposta che passa porta CSP e HSTS su HTTPS', function (): void {
    config(['security.headers.hsts' => null]);
    RateLimiter::clear('security:rate_limit:auth/login:203.0.113.76');

    $response = securityMiddlewareLoginPost();

    expect($response->headers->get('Strict-Transport-Security'))
        ->toBe('max-age=31536000; includeSubDomains; preload')
        ->and((string) $response->headers->get('Content-Security-Policy'))
        ->toContain("frame-ancestors 'none'");

    RateLimiter::clear('security:rate_limit:auth/login:203.0.113.76');
});
