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

use function Safe\json_encode;

uses(TestCase::class);

/*
 * QA avversaria undicesimo giro cluster AH (#76): la redazione del percorso
 * nel log di sicurezza conosceva solo reset/token/verify/signature/invite/
 * confirm/inbound. Un token corto dopo password/activate/unsubscribe/
 * invitation/magic-link/otp/signed/download/share finiva intero nel log, e
 * un segmento lungo base64 con +/= non era "da token" per il charset.
 * User-Agent tagliato a byte poteva produrre UTF-8 invalido nel contesto
 * del log; la lista IP inoltrata non aveva tetto.
 */

/**
 * La risposta del middleware e i contesti scritti nel log (warning ed error, in ordine).
 *
 * @return array{0: SymfonyResponse, 1: list<array<mixed>>}
 */
function swarm11ahHandle(Request $request): array
{
    RateLimiter::clear('security:rate_limit:default:203.0.113.97');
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
    RateLimiter::clear('security:rate_limit:default:203.0.113.97');

    return [$response, $captured];
}

test('il log redige il token corto dopo ogni marcatore sensibile (#76)', function (string $path): void {
    [, $captured] = swarm11ahHandle(Request::create(
        'https://localhost/'.$path,
        'GET',
        [],
        [],
        [],
        ['REMOTE_ADDR' => '203.0.113.97'],
    ));

    expect(json_encode($captured))->not->toContain('segreto-corto');
})->with([
    'password' => ['password/segreto-corto'],
    'activate' => ['activate/segreto-corto'],
    'unsubscribe' => ['unsubscribe/segreto-corto'],
    'invitation' => ['invitation/segreto-corto'],
    'magic-link' => ['magic-link/segreto-corto'],
    'otp' => ['otp/segreto-corto'],
    'signed' => ['signed/segreto-corto'],
    'download' => ['download/segreto-corto'],
    'share' => ['share/segreto-corto'],
    'email-verification' => ['email-verification/12/segreto-corto'],
    'base64 lungo' => ['x/'.str_repeat('a', 40).'+=segreto-corto'],
]);

test('user agent tagliato resta UTF-8 valido e lista IP ha un tetto (#76)', function (): void {
    $ips = implode(', ', array_map(static fn (int $i): string => '198.51.100.'.$i, range(1, 30)));
    [, $captured] = swarm11ahHandle(Request::create(
        'https://localhost/pagina',
        'GET',
        [],
        [],
        [],
        [
            'REMOTE_ADDR' => '203.0.113.97',
            'HTTP_USER_AGENT' => str_repeat('a', 254)."\u{00E9} resto",
            'HTTP_X_FORWARDED_FOR' => $ips,
        ],
    ));

    $context = $captured[0] ?? [];
    $userAgent = $context['user_agent'] ?? '';
    $forwardedFor = $context['x_forwarded_for'] ?? '';
    Assert::assertIsString($userAgent);
    Assert::assertIsString($forwardedFor);
    expect(mb_check_encoding($userAgent, 'UTF-8'))->toBeTrue()
        ->and(substr_count($forwardedFor, ','))->toBeLessThan(10);
});
