<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Datas\PasswordData;
use Modules\User\Filament\Pages\Auth\PasswordExpired;
use Modules\User\Http\Middleware\PasswordExpiryMiddleware;
use Modules\User\Models\BaseUser;
use Modules\User\Models\Tenant;
use Modules\User\Rules\CheckOtpExpiredRule;
use Modules\User\Tests\TestCase;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Webmozart\Assert\Assert;

/*
 * module_quaeris_fila5#119: scadenza dell'OTP e scadenza della password usavano la stessa
 * colonna, e una password scaduta chiudeva la porta senza nessuna pagina dove cambiarla.
 */

uses(TestCase::class);

function passwordExpiryPanel(string $id): Panel
{
    $panel = Filament::getPanel($id);
    Assert::isInstanceOf($panel, Panel::class);

    return $panel;
}

afterEach(function (): void {
    Carbon::setTestNow();
});

/**
 * Richiesta a una pagina del pannello User dentro un tenant, come la vede il middleware.
 */
function passwordExpiryTenantRequest(string $tenant = 'acqua-spa'): Request
{
    $request = Request::create('/user/admin/'.$tenant);
    $route = new Route('GET', 'user/admin/{tenant}', fn (): null => null);
    $route->bind($request);
    $route->setParameter('tenant', $tenant);
    $request->setRouteResolver(fn (): Route => $route);

    return $request;
}

/**
 * Utente con tutti i ruoli: l'unica cosa che decide l'accesso e' quella in prova.
 */
function passwordExpiryUserWithRoles(): BaseUser
{
    return new class extends BaseUser
    {
        /**
         * @param  array<int, string>|Collection<int, string>  $roles
         */
        public function hasRole($roles, ?string $guard = null): bool
        {
            return true;
        }

        public function isModuleAdmin(): bool
        {
            return true;
        }
    };
}

test('una password scaduta non chiude il pannello: il cambio lo impone il middleware', function (): void {
    $user = passwordExpiryUserWithRoles();
    $user->setAttribute('is_active', true);
    $user->setAttribute('password_expires_at', now()->subDay());

    expect($user->canAccessPanel(app(Panel::class)->id('user::admin')))->toBeTrue();
});

test('ogni pannello registra la pagina di cambio password e il middleware che ci porta', function (): void {
    $panel = passwordExpiryPanel('user::admin');

    expect($panel->getPages())->toContain(PasswordExpired::class)
        ->and($panel->getAuthMiddleware())->toContain(PasswordExpiryMiddleware::class);
});

test('con la password scaduta il middleware porta alla pagina di cambio password del pannello', function (): void {
    $panel = passwordExpiryPanel('user::admin');
    Filament::setCurrentPanel($panel);

    $user = UserFactory::new()->makeOne([
        'is_otp' => false,
        'password_expires_at' => now()->subMinute(),
    ]);
    Auth::setUser($user);

    $response = (new PasswordExpiryMiddleware)->handle(
        passwordExpiryTenantRequest('acqua-spa'),
        fn (): Response => new Response('pagina'),
    );

    expect($response)->toBeInstanceOf(RedirectResponse::class);
    assert($response instanceof RedirectResponse);
    expect($response->getTargetUrl())
        ->toBe(PasswordExpired::getUrl(panel: $panel->getId()))
        ->and($response->getTargetUrl())->toEndWith('/user/admin/password-expired');
});

test('con un OTP ancora da sostituire il middleware porta al cambio password', function (): void {
    Filament::setCurrentPanel(passwordExpiryPanel('user::admin'));
    Auth::setUser(UserFactory::new()->makeOne([
        'is_otp' => true,
        'password_expires_at' => null,
    ]));

    $response = (new PasswordExpiryMiddleware)->handle(
        passwordExpiryTenantRequest(),
        fn (): Response => new Response('pagina'),
    );

    expect($response)->toBeInstanceOf(RedirectResponse::class);
});

test('senza tenant nella rotta il middleware lascia passare invece di un errore 500', function (): void {
    $panel = clone passwordExpiryPanel('user::admin');
    $panel->tenant(Tenant::class);
    Filament::setCurrentPanel($panel);
    Auth::setUser(UserFactory::new()->makeOne(['is_otp' => true]));

    $response = (new PasswordExpiryMiddleware)->handle(
        Request::create('/user/admin'),
        fn (): Response => new Response('pagina'),
    );

    expect($response->getContent())->toBe('pagina');
});

test('con la password valida il middleware lascia passare', function (): void {
    Filament::setCurrentPanel(passwordExpiryPanel('user::admin'));
    Auth::setUser(UserFactory::new()->makeOne([
        'is_otp' => false,
        'password_expires_at' => now()->addDays(10),
    ]));

    $response = (new PasswordExpiryMiddleware)->handle(
        passwordExpiryTenantRequest(),
        fn (): Response => new Response('pagina'),
    );

    expect($response->getContent())->toBe('pagina');
});

test('dopo un OTP l\'utente resta dentro anche oltre la scadenza del codice', function (): void {
    // Prima la scadenza dell'OTP finiva in password_expires_at: 5 minuti dopo l'invio
    // canAccessPanel() rispondeva false.
    $user = passwordExpiryUserWithRoles();
    $user->setAttribute('is_active', true);
    $user->setAttribute('is_otp', true);
    $user->setAttribute('otp_expires_at', now()->subMinutes(10));
    $user->setAttribute('password_expires_at', null);

    expect($user->canAccessPanel(app(Panel::class)->id('user::admin')))->toBeTrue();
});

test('l\'OTP e\' valido fino a otp_expires_at e scaduto dopo', function (): void {
    $user = UserFactory::new()->makeOne(['otp_expires_at' => now()->addMinutes(3)]);

    $valid = Validator::make(['current_password' => 'x'], ['current_password' => [new CheckOtpExpiredRule($user)]]);
    expect($valid->passes())->toBeTrue();

    $user->setAttribute('otp_expires_at', now()->subMinute());
    $expired = Validator::make(['current_password' => 'x'], ['current_password' => [new CheckOtpExpiredRule($user)]]);
    expect($expired->fails())->toBeTrue();
});

test('senza otp_expires_at la regola ricade su updated_at piu\' la durata configurata', function (): void {
    $minutes = PasswordData::make()->otp_expiration_minutes;
    $user = UserFactory::new()->makeOne(['otp_expires_at' => null]);

    $user->setAttribute('updated_at', now()->subMinutes($minutes + 1));
    $rule = ['current_password' => [new CheckOtpExpiredRule($user)]];
    expect(Validator::make(['current_password' => 'x'], $rule)->fails())->toBeTrue();

    $user->setAttribute('updated_at', now());
    $rule = ['current_password' => [new CheckOtpExpiredRule($user)]];
    expect(Validator::make(['current_password' => 'x'], $rule)->passes())->toBeTrue();
});

test('la scadenza della credenziale si applica alla creazione e a ogni cambio password', function (): void {
    Carbon::setTestNow(Carbon::parse('2026-12-02 10:00:00'));
    $days = PasswordData::make()->expires_in;

    $user = UserFactory::new()->createOne(['is_otp' => false]);
    expect($user->password_expires_at?->toDateTimeString())
        ->toBe(Carbon::parse('2026-12-02 10:00:00')->addDays($days)->toDateTimeString());

    // Un valore esplicito di chi salva vince sul calcolo.
    $explicit = UserFactory::new()->createOne(['password_expires_at' => null, 'is_otp' => false]);
    expect($explicit->password_expires_at)->toBeNull();

    Carbon::setTestNow(Carbon::parse('2026-12-03 10:00:00'));
    $user->update(['password' => 'Una-Nuova-Password-1!']);

    expect($user->refresh()->password_expires_at?->toDateTimeString())
        ->toBe(Carbon::parse('2026-12-03 10:00:00')->addDays($days)->toDateTimeString());
});

test('un OTP non e\' una credenziale nuova: non sposta la scadenza della password', function (): void {
    $expiry = Carbon::parse('2027-01-31 08:00:00');
    $user = UserFactory::new()->createOne(['password_expires_at' => $expiry, 'is_otp' => false]);

    $user->update(['password' => 'codice-otp-123', 'is_otp' => true]);

    expect($user->refresh()->password_expires_at?->toDateTimeString())->toBe($expiry->toDateTimeString());
});
