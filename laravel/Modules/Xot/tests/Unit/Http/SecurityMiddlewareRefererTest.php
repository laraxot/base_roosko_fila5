<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\RateLimiter;
use Modules\Xot\Http\Middleware\SecurityMiddleware;
use Modules\Xot\Tests\TestCase;
use Symfony\Component\HttpKernel\Exception\HttpException;

uses(TestCase::class);

/*
 * QA avversaria quarto giro #76: il controllo referer sugli invii
 * confrontava il prefisso (`str_starts_with($referer, scheme://host)`),
 * quindi `https://localhost.evil.example/` passava per
 * `https://localhost`. Il confronto deve essere su scheme, host e porta
 * esatti; un referer assente resta ammesso (client non browser, privacy),
 * la protezione vera resta il token CSRF.
 */

function securityMiddlewarePostWithReferer(?string $referer): Response
{
    session()->put('_token', 'test-csrf-token-76b');
    $server = ['REMOTE_ADDR' => '203.0.113.77'];
    if ($referer !== null) {
        $server['HTTP_REFERER'] = $referer;
    }
    $request = Request::create('https://localhost/auth/login', 'POST', ['_token' => 'test-csrf-token-76b'], [], [], $server);

    $response = (new SecurityMiddleware)->handle(
        $request,
        static fn (): Response => new Response('ok'),
    );

    if (! $response instanceof Response) {
        throw new UnexpectedValueException('SecurityMiddleware must return a Response');
    }

    return $response;
}

test('referer con host che inizia come il nostro ma e un altro dominio e rifiutato', function (string $referer): void {
    RateLimiter::clear('security:rate_limit:auth/login:203.0.113.77');

    try {
        securityMiddlewarePostWithReferer($referer);
        $this->fail('Referer estraneo non bloccato: '.$referer);
    } catch (HttpException $e) {
        expect($e->getStatusCode())->toBe(403);
    } finally {
        RateLimiter::clear('security:rate_limit:auth/login:203.0.113.77');
    }
})->with([
    'suffisso dominio' => ['https://localhost.evil.example/auth/login'],
    'userinfo' => ['https://localhost@evil.example/auth/login'],
    'scheme diverso' => ['http://localhost/auth/login'],
    'porta diversa' => ['https://localhost:8443/auth/login'],
]);

test('referer stesso host o assente passa', function (?string $referer): void {
    RateLimiter::clear('security:rate_limit:auth/login:203.0.113.77');

    try {
        expect(securityMiddlewarePostWithReferer($referer)->getStatusCode())->toBe(200);
    } finally {
        RateLimiter::clear('security:rate_limit:auth/login:203.0.113.77');
    }
})->with([
    'stesso host' => ['https://localhost/auth/login'],
    'assente' => [null],
]);
