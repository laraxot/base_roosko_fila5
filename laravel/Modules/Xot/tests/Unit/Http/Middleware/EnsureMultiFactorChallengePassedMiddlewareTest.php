<?php

declare(strict_types=1);

use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Route;
use Mockery\MockInterface;
use Modules\Xot\Http\Middleware\EnsureMultiFactorChallengePassedMiddleware;
use Modules\Xot\Tests\XotBaseTestCase;
use PHPUnit\Framework\Assert;

/*
 * «Accesso senza secondo fattore bloccato» (REQ-02 gara Viveracqua, laraxot/module_quaeris_fila5#117):
 * una sessione di un utente con l'app di autenticazione attiva, che non ha passato il codice nel login del pannello,
 * viene chiusa e rimandata al login. Il codice di recupero e' una forma del codice: lo spende il login del pannello
 * (vedi User/tests/Feature/MfaRecoveryCodeTest.php), il middleware guarda solo il segno in sessione.
 *
 * Secondo giro #84/#191 (MFA vincolo obbligatorio art. 6/8.1 Norme Tecniche): con MFA `required` chi non ha
 * un fattore non viene segnato verificato, e sulle rotte fuori dal pannello (export/PDF Quaeris) viene
 * rimandato al set-up invece di ricevere dati. Il segno arriva solo dopo una prova: codice al login
 * (`markSessionAsVerifiedAfterLogin`) o codice di enrollment al set-up.
 *
 * Nessun database: utente in memoria, guardia e facade Filament finti.
 */
uses(XotBaseTestCase::class);

/** Utente in memoria con l'MFA a app attiva se `$secret` non e' null. */
function mfaMiddlewareUser(?string $secret = null): AuthUser&HasAppAuthentication
{
    return new class($secret) extends AuthUser implements HasAppAuthentication
    {
        public function __construct(private readonly ?string $secret = null)
        {
            parent::__construct([]);
            $this->forceFill(['id' => 'utente-di-prova']);
        }

        public function getAppAuthenticationSecret(): ?string
        {
            return $this->secret;
        }

        public function saveAppAuthenticationSecret(?string $secret): void {}

        public function getAppAuthenticationHolderName(): string
        {
            return 'prova@example.test';
        }
    };
}

/** @param  (Closure(MockInterface): void)|null  $expectOnGuard */
function mfaMiddlewareSetup(
    AuthUser&HasAppAuthentication $user,
    ?Closure $expectOnGuard = null,
    bool $required = false,
    ?string $routeName = null,
): Request {
    /** @var StatefulGuard&MockInterface $guard */
    $guard = Mockery::mock(StatefulGuard::class);
    $guard->shouldReceive('user')->andReturn($user);
    if ($expectOnGuard !== null) {
        $expectOnGuard($guard);
    }

    /** @var Panel&MockInterface $panel */
    $panel = Mockery::mock(Panel::class);
    $panel->shouldReceive('isMultiFactorAuthenticationRequired')->andReturn($required);
    $panel->shouldReceive('getSetUpRequiredMultiFactorAuthenticationUrl')
        ->andReturn('/quaeris/admin/auth/multi-factor-authentication/set-up-required');

    Filament::shouldReceive('auth')->andReturn($guard);
    Filament::shouldReceive('getMultiFactorAuthenticationProviders')->andReturn(['app' => AppAuthentication::make()]);
    Filament::shouldReceive('getUserScopedAuthIdentifier')->andReturn('chiave-di-prova');
    Filament::shouldReceive('getLoginUrl')->andReturn('/quaeris/admin/login');
    Filament::shouldReceive('getCurrentOrDefaultPanel')->andReturn($panel);

    $request = Request::create('/quaeris/admin', 'GET');
    // Stessa sessione che usa `session()` dentro il middleware.
    $request->setLaravelSession(app('session.store'));
    if ($routeName !== null) {
        $route = new Route('GET', 'prova', []);
        $route->name($routeName);
        $request->setRouteResolver(static fn (): Route => $route);
    }

    return $request;
}

test('una sessione non verificata di un utente con MFA attiva viene chiusa e rimandata al login', function (): void {
    $request = mfaMiddlewareSetup(
        mfaMiddlewareUser('JBSWY3DPEHPK3PXP'),
        static function (MockInterface $guard): void {
            $guard->shouldReceive('logout')->once();
        },
        required: true,
        routeName: 'filament.quaeris::admin.pages.dashboard',
    );

    $thrown = null;
    try {
        (new EnsureMultiFactorChallengePassedMiddleware)->handle($request, static fn (): Response => new Response('area riservata'));
    } catch (AuthenticationException $e) {
        $thrown = $e;
    }

    Assert::assertInstanceOf(AuthenticationException::class, $thrown);
    Assert::assertSame('/quaeris/admin/login', $thrown->redirectTo($request));
});

test('una sessione segnata come verificata dal login del pannello passa', function (): void {
    $user = mfaMiddlewareUser('JBSWY3DPEHPK3PXP');
    $request = mfaMiddlewareSetup($user, required: true, routeName: 'quaeris.exports.download');
    EnsureMultiFactorChallengePassedMiddleware::markSessionAsVerified($user);

    $response = (new EnsureMultiFactorChallengePassedMiddleware)->handle($request, static fn (): Response => new Response('area riservata'));

    expect($response->getContent())->toBe('area riservata');
});

test('MFA facoltativa: chi non l\'ha attivata passa e la sessione viene segnata', function (): void {
    $request = mfaMiddlewareSetup(mfaMiddlewareUser(null));

    $response = (new EnsureMultiFactorChallengePassedMiddleware)->handle($request, static fn (): Response => new Response('area riservata'));

    expect($response->getContent())->toBe('area riservata')
        ->and($request->session()->get(EnsureMultiFactorChallengePassedMiddleware::SESSION_KEY))->toBe('chiave-di-prova');
});

test('MFA obbligatoria senza fattore: fuori dal pannello rimanda al set-up e non segna la sessione', function (): void {
    $request = mfaMiddlewareSetup(mfaMiddlewareUser(null), required: true, routeName: 'quaeris.exports.download');

    $response = (new EnsureMultiFactorChallengePassedMiddleware)->handle($request, static fn (): Response => new Response('export'));

    Assert::assertInstanceOf(RedirectResponse::class, $response);
    expect($response->getTargetUrl())->toContain('set-up-required')
        ->and($request->session()->has(EnsureMultiFactorChallengePassedMiddleware::SESSION_KEY))->toBeFalse();
});

test('MFA obbligatoria senza fattore: un segno pregresso non apre le rotte fuori dal pannello', function (): void {
    $user = mfaMiddlewareUser(null);
    $request = mfaMiddlewareSetup($user, required: true, routeName: 'quaeris.customer-exports.download');
    EnsureMultiFactorChallengePassedMiddleware::markSessionAsVerified($user);

    $response = (new EnsureMultiFactorChallengePassedMiddleware)->handle($request, static fn (): Response => new Response('export'));

    Assert::assertInstanceOf(RedirectResponse::class, $response);
    expect($response->getTargetUrl())->toContain('set-up-required');
});

test('MFA obbligatoria senza fattore: nel pannello passa senza segno, lo rimanda al set-up Filament', function (): void {
    $request = mfaMiddlewareSetup(
        mfaMiddlewareUser(null),
        required: true,
        routeName: 'filament.quaeris::admin.pages.dashboard',
    );

    $response = (new EnsureMultiFactorChallengePassedMiddleware)->handle($request, static fn (): Response => new Response('pannello'));

    expect($response->getContent())->toBe('pannello')
        ->and($request->session()->has(EnsureMultiFactorChallengePassedMiddleware::SESSION_KEY))->toBeFalse();
});

test('il segno dopo il login del pannello richiede il fattore se MFA e\' obbligatoria', function (): void {
    $senzaFattore = mfaMiddlewareUser(null);
    mfaMiddlewareSetup($senzaFattore, required: true);
    EnsureMultiFactorChallengePassedMiddleware::markSessionAsVerifiedAfterLogin($senzaFattore);
    expect(session()->has(EnsureMultiFactorChallengePassedMiddleware::SESSION_KEY))->toBeFalse();

    $conFattore = mfaMiddlewareUser('JBSWY3DPEHPK3PXP');
    mfaMiddlewareSetup($conFattore, required: true);
    EnsureMultiFactorChallengePassedMiddleware::markSessionAsVerifiedAfterLogin($conFattore);
    expect(session()->get(EnsureMultiFactorChallengePassedMiddleware::SESSION_KEY))->toBe('chiave-di-prova');
});

test('un login nuovo cancella il segno di verifica precedente', function (): void {
    $user = mfaMiddlewareUser('JBSWY3DPEHPK3PXP');
    mfaMiddlewareSetup($user, required: true);
    EnsureMultiFactorChallengePassedMiddleware::markSessionAsVerified($user);
    expect(session()->has(EnsureMultiFactorChallengePassedMiddleware::SESSION_KEY))->toBeTrue();

    EnsureMultiFactorChallengePassedMiddleware::forgetSessionVerification();

    expect(session()->has(EnsureMultiFactorChallengePassedMiddleware::SESSION_KEY))->toBeFalse();
});
