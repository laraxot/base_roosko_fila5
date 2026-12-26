<?php

declare(strict_types=1);

namespace Modules\User\Tests\Feature\Socialite;

use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteTwoUser;
use Mockery;
use Mockery\MockInterface;
use Modules\User\Actions\Socialite\IsUserAllowedAction;
use Modules\User\Actions\Socialite\RetrieveOauthUserAction;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Pest\Laravel\get;
use function Safe\json_encode;

uses(TestCase::class);

/*
 * Ritorno SSO fail-safe (module_quaeris_fila5#122, REQ-03): la pagina Folio del
 * tema attivo e' l'unica porta del callback. Qualunque esito negativo del giro
 * OAuth torna al login localizzato con l'errore generico `auth.login-failed`:
 * mai un 500, mai il dettaglio dell'IdP (error_description, messaggio
 * dell'eccezione, code, token, email) in pagina, in sessione o nei log, e mai
 * una sessione autenticata a meta'. L'MFA locale resta dovuta dopo un login SSO
 * riuscito (#84, SsoLoginDoesNotMarkMfaVerifiedTest); la whitelist per provider
 * resta quella di #121 (IsUserAllowedAction col provider, niente percorso
 * legacy senza provider).
 */

beforeEach(function (): void {
    config(['services.google' => [
        'client_id' => 'test-client',
        'client_secret' => 'test-secret',
        'redirect' => 'http://localhost/it/auth/login/google/callback',
    ]]);
});

test('the IdP error detail is never reflected to the citizen', function (): void {
    $secret = 'dettaglio-idp-'.uniqid();

    $response = get('/it/auth/login/google/callback?error=access_denied&error_description='.urlencode($secret));

    $response->assertRedirect('/it/auth/login');
    Assert::assertStringNotContainsString($secret, (string) $response->getContent());
    Assert::assertStringNotContainsString($secret, NotConfiguredErrorProbe::message());
    expect(Auth::check())->toBeFalse();
});

test('a token exchange failure returns to the generic login, without leaking the exception', function (): void {
    $secret = 'token-endpoint-'.uniqid();
    $driver = new class($secret)
    {
        public function __construct(private string $secret) {}

        public function user(): never
        {
            throw new \RuntimeException('invalid_grant '.$this->secret);
        }
    };
    Socialite::shouldReceive('driver')->with('google')->andReturn($driver);

    // Nei log va solo la classe dell'eccezione: il messaggio puo' contenere
    // code, token o dati dell'utente.
    Log::shouldReceive('warning')
        ->once()
        ->with(
            Mockery::on(static fn (mixed $m): bool => is_string($m) && ! str_contains($m, $secret)),
            Mockery::on(static fn (mixed $c): bool => is_array($c)
                && ($c['provider'] ?? null) === 'google'
                && ($c['exception'] ?? null) === \RuntimeException::class),
        );

    $response = get('/it/auth/login/google/callback?code='.$secret);

    $response->assertRedirect('/it/auth/login');
    Assert::assertStringNotContainsString($secret, (string) $response->getContent());
    Assert::assertStringNotContainsString($secret, NotConfiguredErrorProbe::message());
    expect(Auth::check())->toBeFalse();
});

test('an unexpected failure downstream of the callback page is a generic login redirect, not a 500', function (): void {
    $secret = 'db-detail-'.uniqid();
    $retrieve = Mockery::mock(RetrieveOauthUserAction::class);
    $retrieve->shouldReceive('execute')->andThrow(new \RuntimeException($secret));
    app()->instance(RetrieveOauthUserAction::class, $retrieve);

    $response = get('/it/auth/login/google/callback?code=abc');

    $response->assertRedirect('/it/auth/login');
    Assert::assertStringNotContainsString($secret, (string) $response->getContent());
    Assert::assertStringNotContainsString($secret, NotConfiguredErrorProbe::message());
    expect(Auth::check())->toBeFalse();
});

test('an oauth user without email is refused generically, never a server error', function (): void {
    $oauthUser = new SocialiteTwoUser;
    $oauthUser->setRaw(['sub' => 'provider-user-1']);
    $oauthUser->map(['id' => 'provider-user-1', 'email' => null]);

    $retrieve = Mockery::mock(RetrieveOauthUserAction::class);
    $retrieve->shouldReceive('execute')->andReturn($oauthUser);
    app()->instance(RetrieveOauthUserAction::class, $retrieve);

    get('/it/auth/login/google/callback?code=abc')->assertRedirect('/it/auth/login');

    expect(Auth::check())->toBeFalse()
        ->and(app(IsUserAllowedAction::class)->execute($oauthUser, 'google'))->toBeFalse();
});

test('an email the provider declares unverified does not reach the local account', function (): void {
    $oauthUser = new SocialiteTwoUser;
    $oauthUser->setRaw(['sub' => 'provider-user-2', 'email_verified' => false]);
    $oauthUser->map(['id' => 'provider-user-2', 'email' => 'vittima@example.com']);

    $retrieve = Mockery::mock(RetrieveOauthUserAction::class);
    $retrieve->shouldReceive('execute')->andReturn($oauthUser);
    app()->instance(RetrieveOauthUserAction::class, $retrieve);

    $response = get('/it/auth/login/google/callback?code=abc');

    $response->assertRedirect('/it/auth/login');
    Assert::assertStringNotContainsString('vittima@example.com', NotConfiguredErrorProbe::message());
    expect(Auth::check())->toBeFalse();
});

test('retrieve returns null on any provider failure and logs no message', function (): void {
    $secret = 'provider-body-'.uniqid();
    $driver = new class($secret)
    {
        public function __construct(private string $secret) {}

        public function user(): never
        {
            throw new \RuntimeException($this->secret);
        }
    };
    Socialite::shouldReceive('driver')->with('microsoft')->andReturn($driver);
    Log::shouldReceive('warning')
        ->once()
        ->with(
            Mockery::on(static fn (mixed $m): bool => is_string($m) && ! str_contains($m, $secret)),
            Mockery::on(static fn (mixed $c): bool => is_array($c) && ! str_contains((string) json_encode($c), $secret)),
        );

    /** @var Dispatcher&MockInterface $dispatcher */
    $dispatcher = Mockery::mock(Dispatcher::class);
    $dispatcher->shouldNotReceive('dispatch');

    expect((new RetrieveOauthUserAction($dispatcher))->execute('microsoft'))->toBeNull();
});
