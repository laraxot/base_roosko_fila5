<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Modules\Xot\Http\Middleware\SecurityMiddleware;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;
use Symfony\Component\HttpKernel\Exception\HttpException;

use function Safe\json_encode;

uses(TestCase::class);

/*
 * QA avversaria dodicesimo giro cluster AX (#76): segreto corto nella
 * stessa forma chiave=valore o jsessionid nel segmento, email nel percorso
 * e percorso senza tetto finivano nel log; User-Agent con C1/bidi/separatori
 * di riga forgiava la lettura; il bucket throttle stretto si aggirava con
 * maiuscole, doppia barra o segmento punto, e forgot/reset-password non
 * avevano bucket stretto.
 */
/** @return array{0: SymfonyResponse, 1: list<array<mixed>>} risposta e contesti scritti nel log */
function swarm12axHandle(Request $request): array
{
    RateLimiter::clear('security:rate_limit:default:203.0.113.98');
    $captured = [];
    Log::shouldReceive('warning')->andReturnUsing(static function (string $message, array $context = []) use (&$captured): void {
        $captured[] = $context;
    });
    Log::shouldReceive('error')->andReturnUsing(static function (string $message, array $context = []) use (&$captured): void {
        $captured[] = $context;
    });

    $response = (new SecurityMiddleware)->handle(
        $request,
        static fn (): Response => new Response('vietato', 403),
    );
    RateLimiter::clear('security:rate_limit:default:203.0.113.98');

    return [$response, $captured];
}

test('il log redige segreto chiave-valore, jsessionid ed email nel percorso (#76)', function (string $path, string $secret): void {
    [, $captured] = swarm12axHandle(Request::create(
        'https://localhost/'.$path,
        'GET',
        [],
        [],
        [],
        ['REMOTE_ADDR' => '203.0.113.98'],
    ));

    expect(json_encode($captured))->not->toContain($secret);
})->with([
    'token uguale' => ['callback/token=segreto-corto', 'segreto-corto'],
    'api key uguale' => ['integrazione/api_key=segreto-corto', 'segreto-corto'],
    'jsessionid' => ['app;jsessionid=segreto-corto/pagina', 'segreto-corto'],
    'email percorso' => ['utenti/utente@gestore.it/profilo', 'utente@gestore.it'],
]);

test('percorso log con tetto e user agent senza controlli Unicode (#76)', function (): void {
    $path = implode('/', array_map(static fn (int $i): string => 'segmento'.$i.'-'.str_repeat('x', 20), range(1, 60)));
    [, $captured] = swarm12axHandle(Request::create(
        'https://localhost/'.$path,
        'GET',
        [],
        [],
        [],
        [
            'REMOTE_ADDR' => '203.0.113.98',
            'HTTP_USER_AGENT' => "Agente\u{0085}Finto\u{2028}Riga\u{202E}odivni",
            'HTTP_REFERER' => 'https://GESTORE.IT./pagina',
        ],
    ));

    $context = $captured[0] ?? [];
    $url = $context['url'] ?? '';
    $userAgent = $context['user_agent'] ?? '';
    Assert::assertIsString($url);
    Assert::assertIsString($userAgent);
    expect(strlen($url))->toBeLessThanOrEqual(512)
        ->and($userAgent)->not->toContain("\u{0085}")
        ->and($userAgent)->not->toContain("\u{2028}")
        ->and($userAgent)->not->toContain("\u{202E}")
        ->and($context['referer_host'] ?? null)->toBe('gestore.it');
});

test('bucket throttle stretto non si aggira con forma del percorso (#76)', function (string $path, string $bucket, int $limit): void {
    $ip = '203.0.113.99';
    $key = 'security:rate_limit:'.$bucket.':'.$ip;
    RateLimiter::clear($key);
    RateLimiter::clear('security:rate_limit:default:'.$ip);
    for ($i = 0; $i < $limit; $i++) {
        RateLimiter::increment($key, 60);
    }
    session()->put('_token', 'test-csrf-token-ax');
    Log::shouldReceive('warning')->andReturnNull();
    Log::shouldReceive('error')->andReturnNull();
    $request = Request::create('https://localhost/'.$path, 'POST', ['_token' => 'test-csrf-token-ax'], [], [], [
        'REMOTE_ADDR' => $ip,
        'HTTP_REFERER' => 'https://localhost/'.$path,
    ]);

    try {
        (new SecurityMiddleware)->handle($request, static fn (): Response => new Response('ok'));
        $this->fail('bucket stretto aggirato: '.$path);
    } catch (HttpException $e) {
        expect($e->getStatusCode())->toBe(429);
    } finally {
        RateLimiter::clear($key);
        RateLimiter::clear('security:rate_limit:default:'.$ip);
    }
})->with([
    'maiuscole' => ['AUTH/LOGIN', 'auth/login', 10],
    'doppia barra' => ['auth//login', 'auth/login', 10],
    'segmento punto' => ['auth/./login', 'auth/login', 10],
    'forgot password' => ['it/forgot-password', 'forgot-password', 5],
    'reset password' => ['it/reset-password/token-corto', 'reset-password', 5],
]);
