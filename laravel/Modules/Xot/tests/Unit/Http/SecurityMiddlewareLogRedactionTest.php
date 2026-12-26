<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Modules\Xot\Http\Middleware\SecurityMiddleware;
use Modules\Xot\Tests\TestCase;
use Symfony\Component\HttpKernel\Exception\HttpException;

use function Safe\json_encode;

uses(TestCase::class);

/*
 * QA avversaria quinto giro #76: il log degli eventi di sicurezza
 * scriveva `session_id` e URL completa (query inclusa). Chi legge i log
 * (o li esporta) otteneva un id di sessione vivo e i token che viaggiano
 * in query (link firmati, reset password): la tracciabilita' non deve
 * diventare una credenziale. Nel log restano percorso, metodo, stato, IP.
 */

test('il log di sicurezza non contiene session id ne query string', function (): void {
    RateLimiter::clear('security:rate_limit:default:203.0.113.99');
    session()->put('_token', 'test-csrf-token-76e');
    $sessionId = session()->getId();

    $captured = [];
    Log::shouldReceive('warning')->andReturnUsing(static function (string $message, array $context = []) use (&$captured): void {
        $captured[] = $context;
    });

    $request = Request::create(
        'https://localhost/password/reset/segreto-in-query?token=segreto-in-query&signature=abc',
        'GET',
        [],
        [],
        [],
        ['REMOTE_ADDR' => '203.0.113.99'],
    );

    $response = (new SecurityMiddleware)->handle(
        $request,
        static fn (): Response => new Response('vietato', 403),
    );

    expect($response->getStatusCode())->toBe(403);

    expect($captured)->not->toBeEmpty();
    $encoded = json_encode($captured);
    expect($encoded)->not->toContain('session_id')
        ->not->toContain($sessionId)
        ->not->toContain('segreto-in-query')
        ->not->toContain('signature');

    RateLimiter::clear('security:rate_limit:default:203.0.113.99');
});

/*
 * Settimo giro QA avversaria #76: il segmento-segreto si riconosceva solo
 * in minuscolo e solo dopo reset/token/verify/signature. Le rotte vere
 * sono anche `reset-password/{token}`, `verify-email/{id}/{hash}` e
 * `inbound/{provider}/{token}`: un token corto dopo quei segmenti (o dopo
 * un marcatore in maiuscolo o percent-encoded) finiva intero nel log.
 * Inoltre un input con UTF-8 invalido faceva esplodere il controllo
 * "sospetto" dopo la risposta (500 al posto dell'esito vero), una stringa
 * lunghissima annidata sfuggiva al tetto di lunghezza, e User-Agent /
 * X-Forwarded-For grezzi permettevano di forgiare righe e attribuzioni.
 */

/**
 * Passa la richiesta nel middleware e raccoglie il contesto di ogni riga di log scritta.
 *
 * @return array{Symfony\Component\HttpFoundation\Response, list<array<mixed>>}
 */
function issue76SettimoGiroHandle(Request $request, int $status = 403): array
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
        static fn (): Response => new Response('esito', $status),
    );
    RateLimiter::clear('security:rate_limit:default:203.0.113.98');

    return [$response, $captured];
}

test('il log redige il token anche dopo marcatori veri, maiuscoli o codificati', function (string $path) {
    [$response, $captured] = issue76SettimoGiroHandle(Request::create(
        'https://localhost/'.$path,
        'GET',
        [],
        [],
        [],
        ['REMOTE_ADDR' => '203.0.113.98'],
    ));

    expect($response->getStatusCode())->toBe(403);
    expect(json_encode($captured))->not->toContain('segreto-corto');
})->with([
    'reset-password' => ['reset-password/segreto-corto'],
    'verify-email hash' => ['verify-email/12/segreto-corto'],
    'inbound provider token' => ['inbound/mailjet/segreto-corto'],
    'marcatore maiuscolo' => ['Reset/segreto-corto'],
    'marcatore codificato' => ['%72eset/segreto-corto'],
    'invite' => ['invite/segreto-corto'],
]);

test('un input con UTF-8 invalido non trasforma la risposta in un 500', function () {
    session()->put('_token', 'test-csrf-token-76g');
    [$response] = issue76SettimoGiroHandle(Request::create(
        'https://localhost/pagina',
        'POST',
        ['_token' => 'test-csrf-token-76g', 'campo' => "\xB1\x31"],
        [],
        [],
        ['REMOTE_ADDR' => '203.0.113.98', 'HTTP_REFERER' => 'https://localhost/pagina'],
    ), 200);

    expect($response->getStatusCode())->toBe(200);
});

test('il tetto di lunghezza vale anche per le stringhe annidate', function () {
    session()->put('_token', 'test-csrf-token-76h');
    try {
        issue76SettimoGiroHandle(Request::create(
            'https://localhost/pagina',
            'POST',
            ['_token' => 'test-csrf-token-76h', 'a' => ['b' => str_repeat('x', 20000)]],
            [],
            [],
            ['REMOTE_ADDR' => '203.0.113.98', 'HTTP_REFERER' => 'https://localhost/pagina'],
        ), 200);
        $this->fail('stringa annidata oltre il tetto accettata');
    } catch (HttpException $exception) {
        expect($exception->getStatusCode())->toBe(400);
    }
});

test('user agent e forwarded-for grezzi non forgiano il log', function () {
    [, $captured] = issue76SettimoGiroHandle(Request::create(
        'https://localhost/pagina',
        'GET',
        [],
        [],
        [],
        [
            'REMOTE_ADDR' => '203.0.113.98',
            'HTTP_USER_AGENT' => "Browser\r\n[2026-12-17] forged log line",
            'HTTP_X_FORWARDED_FOR' => 'non-un-ip, 198.51.100.7',
            'HTTP_X_REAL_IP' => 'nemmeno-questo',
        ],
    ));

    $encoded = (string) json_encode($captured);
    // Il testo resta sulla stessa riga (niente a-capo che forgia una voce
    // nuova) e gli header IP non validi non entrano affatto.
    expect($captured[0]['user_agent'] ?? '')->not->toContain("\r")->not->toContain("\n");
    expect($encoded)->not->toContain('non-un-ip')
        ->not->toContain('nemmeno-questo');
});
