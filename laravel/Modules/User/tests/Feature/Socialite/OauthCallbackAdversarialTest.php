<?php

declare(strict_types=1);

use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as SocialiteTwoUser;
use Modules\User\Actions\Socialite\LoginUserAction;
use Modules\User\Actions\Socialite\RetrieveOauthUserAction;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Events\InvalidState;
use Modules\User\Models\SocialiteUser;
use Modules\User\Models\User;
use Modules\User\Tests\TestCase;
use Webmozart\Assert\Assert;

use function Safe\parse_url;

/*
 * QA avversaria #122: open redirect e session fixation sul ritorno SSO.
 * `url.intended` in sessione non e' fidato a priori (puo' arrivare da un link
 * ?redirect=, da un Referer o da un middleware): al consumo, dopo il login
 * SSO, deve valere solo un percorso interno o lo stesso host. E l'id di
 * sessione deve cambiare al login (fixation: un id piantato prima del giro
 * OAuth non deve diventare l'id autenticato).
 */
uses(TestCase::class);

function adversarialSocialiteUser(): SocialiteUser
{
    $user = UserFactory::new()->createOne(['email' => 'sso-adv.'.uniqid().'@acqua-spa.example']);
    $socialiteUser = new SocialiteUser([
        'provider' => 'microsoft',
        'provider_id' => uniqid(),
        'email' => $user->email,
    ]);
    $socialiteUser->setRelation('user', $user);

    return $socialiteUser;
}

test('login SSO non segue un url.intended verso un altro host', function (string $poisoned): void {
    session()->put('url.intended', $poisoned);

    $response = app(LoginUserAction::class)->execute(adversarialSocialiteUser());

    expect($response->getStatusCode())->toBe(302)
        ->and($response->getTargetUrl())->not->toContain('evil.example')
        ->and(Auth::check())->toBeTrue();
})->with([
    'https://evil.example/phishing',
    '//evil.example/phishing',
    '/\\evil.example/phishing',
    'https://localhost@evil.example/phishing',
    "https://evil.example\t/phishing",
]);

test('login SSO segue ancora un url.intended interno', function (): void {
    session()->put('url.intended', url('/it/tickets/42'));

    $response = app(LoginUserAction::class)->execute(adversarialSocialiteUser());

    expect($response->getTargetUrl())->toEndWith('/it/tickets/42');
});

test('login SSO rigenera id di sessione (niente fixation)', function (): void {
    session()->start();
    $before = session()->getId();
    expect($before)->not->toBe('');

    app(LoginUserAction::class)->execute(adversarialSocialiteUser());

    expect(session()->getId())->not->toBe($before)
        ->and(Auth::check())->toBeTrue();
});

/*
 * Terzo giro #122: varianti che il secondo giro non aveva provato.
 * `email_verified` falso in forma stringa con maiuscole/spazi e il claim
 * Entra `xms_edov` falso devono chiudere come il `false` booleano, o
 * l'aggancio per email all'account locale altrui resta aperto a un IdP che
 * serializza i booleani come stringhe. `canAccessSocialite()` falso deve
 * valere anche per l'utente gia' collegato, non solo alla registrazione.
 * State OAuth riusato: secondo scambio rifiutato, mai sessione.
 */
test('email dichiarata non verificata in forma stringa non raggiunge account locale', function (array $raw): void {
    config(['services.google' => [
        'client_id' => 'test-client',
        'client_secret' => 'test-secret',
        'redirect' => 'http://localhost/it/auth/login/google/callback',
    ]]);
    // Discriminante: dominio ammesso e account locale esistente con quella
    // email, cosi' senza il blocco il callback aggancia e fa login.
    config(['socialite.domain_allowlist' => ['example.com'], 'socialite.registration' => true]);
    UserFactory::new()->createOne(['email' => 'vittima@example.com']);
    $oauthUser = new SocialiteTwoUser;
    $oauthUser->setRaw($raw);
    $oauthUser->map(['id' => 'provider-user-x', 'email' => 'vittima@example.com']);

    $retrieve = Mockery::mock(RetrieveOauthUserAction::class);
    $retrieve->shouldReceive('execute')->andReturn($oauthUser);
    app()->instance(RetrieveOauthUserAction::class, $retrieve);

    Pest\Laravel\get('/it/auth/login/google/callback?code=abc')->assertRedirect('/it/auth/login');

    expect(Auth::check())->toBeFalse();
})->with([
    'FALSE maiuscolo' => [['sub' => 'x', 'email_verified' => 'FALSE']],
    'False con spazi' => [['sub' => 'x', 'email_verified' => ' False ']],
    'xms_edov falso Entra' => [['sub' => 'x', 'xms_edov' => false]],
    'xms_edov stringa falsa' => [['sub' => 'x', 'xms_edov' => 'false']],
]);

test('utente collegato con canAccessSocialite falso non entra via SSO', function (): void {
    $base = UserFactory::new()->createOne(['email' => 'sso-denied.'.uniqid().'@acqua-spa.example']);
    $denied = new class extends User
    {
        public function canAccessSocialite(): bool
        {
            return false;
        }
    };
    $denied->forceFill($base->getAttributes());
    $denied->exists = true;

    $socialiteUser = new SocialiteUser([
        'provider' => 'microsoft',
        'provider_id' => uniqid(),
        'email' => $base->email,
    ]);
    $socialiteUser->setRelation('user', $denied);

    $response = app(LoginUserAction::class)->execute($socialiteUser);

    expect($response->getStatusCode())->toBe(302)
        ->and($response->getTargetUrl())->toContain('/auth/login')
        ->and(Auth::check())->toBeFalse();
});

test('login SSO non segue varianti protocol-relative e unicode di url.intended', function (string $poisoned): void {
    session()->put('url.intended', $poisoned);

    $response = app(LoginUserAction::class)->execute(adversarialSocialiteUser());

    // Il percorso interno `/%2fevil.example/...` resta sullo stesso host:
    // conta l'host di destinazione, non la sottostringa.
    expect(parse_url($response->getTargetUrl(), PHP_URL_HOST))->not->toBe('evil.example')
        ->and(Auth::check())->toBeTrue();
})->with([
    'https:evil.example/phishing',
    'https:///evil.example/phishing',
    '////evil.example/phishing',
    '/%2fevil.example/phishing',
    '／／evil.example/phishing',
    'https://localhost%2eevil.example/phishing',
]);

test('state OAuth non valido o riusato torna null ed evento, mai utente', function (): void {
    $driver = new class
    {
        public function user(): never
        {
            throw new InvalidStateException;
        }
    };
    Socialite::shouldReceive('driver')->with('microsoft')->andReturn($driver);

    $dispatcher = Mockery::mock(Dispatcher::class);
    Assert::isInstanceOf($dispatcher, Dispatcher::class);
    $dispatcher->shouldReceive('dispatch')->twice()
        ->with(Mockery::type(InvalidState::class));

    $action = new RetrieveOauthUserAction($dispatcher);

    expect($action->execute('microsoft'))->toBeNull()
        ->and($action->execute('microsoft'))->toBeNull()
        ->and(Auth::check())->toBeFalse();
});

/*
 * Quarto giro #122: un provider_id vuoto non e' un'identita'. Prima il
 * callback cercava (provider, '') e agganciava il primo collegamento con id
 * vuoto gia' in tabella, facendo login come quell'utente. E il claim Google
 * `verified_email` falso, o `email_verified: "no"`, non chiudeva.
 */
test('provider_id vuoto non aggancia un collegamento esistente', function (string $providerId): void {
    config(['services.google' => [
        'client_id' => 'test-client',
        'client_secret' => 'test-secret',
        'redirect' => 'http://localhost/it/auth/login/google/callback',
    ]]);
    config(['socialite.domain_allowlist' => ['example.com'], 'socialite.registration' => true]);
    $victim = UserFactory::new()->createOne(['email' => 'vittima-'.uniqid().'@example.com']);
    SocialiteUser::query()->create([
        'user_id' => $victim->getKey(),
        'provider' => 'google',
        'provider_id' => $providerId,
        'email' => $victim->email,
    ]);
    $oauthUser = new SocialiteTwoUser;
    $oauthUser->setRaw(['sub' => $providerId, 'email_verified' => true]);
    $oauthUser->map(['id' => $providerId, 'email' => $victim->email]);

    $retrieve = Mockery::mock(RetrieveOauthUserAction::class);
    $retrieve->shouldReceive('execute')->andReturn($oauthUser);
    app()->instance(RetrieveOauthUserAction::class, $retrieve);

    Pest\Laravel\get('/it/auth/login/google/callback?code=abc')->assertRedirect('/it/auth/login');

    expect(Auth::check())->toBeFalse();
})->with(['vuoto' => [''], 'spazi' => ['   ']]);

test('email non verificata in forma verified_email o no non raggiunge account locale', function (array $raw): void {
    config(['services.google' => [
        'client_id' => 'test-client',
        'client_secret' => 'test-secret',
        'redirect' => 'http://localhost/it/auth/login/google/callback',
    ]]);
    config(['socialite.domain_allowlist' => ['example.com'], 'socialite.registration' => true]);
    UserFactory::new()->createOne(['email' => 'vittima2@example.com']);
    $oauthUser = new SocialiteTwoUser;
    $oauthUser->setRaw($raw);
    $oauthUser->map(['id' => 'provider-user-y', 'email' => 'vittima2@example.com']);

    $retrieve = Mockery::mock(RetrieveOauthUserAction::class);
    $retrieve->shouldReceive('execute')->andReturn($oauthUser);
    app()->instance(RetrieveOauthUserAction::class, $retrieve);

    Pest\Laravel\get('/it/auth/login/google/callback?code=abc')->assertRedirect('/it/auth/login');

    expect(Auth::check())->toBeFalse();
})->with([
    'verified_email falso' => [['sub' => 'y', 'verified_email' => false]],
    'email_verified no' => [['sub' => 'y', 'email_verified' => 'no']],
]);

test('login SSO non segue url.intended sullo stesso host ma altra porta', function (): void {
    $host = parse_url(url('/'), PHP_URL_HOST);
    Assert::string($host);
    session()->put('url.intended', 'https://'.$host.':8443/phishing');

    $response = app(LoginUserAction::class)->execute(adversarialSocialiteUser());

    expect($response->getTargetUrl())->not->toContain(':8443')
        ->and(Auth::check())->toBeTrue();
});

/*
 * Quinto giro #122: il claim di verifica email falso in altre forme
 * (chiave con namespace Auth0, maiuscole nella chiave, valore lista,
 * 'disabled') non chiudeva e l'aggancio per email raggiungeva l'account
 * locale. Stesso esito generico delle altre forme.
 */
test('email non verificata in forma namespace o lista non raggiunge account locale (quinto giro)', function (array $raw): void {
    config(['services.google' => [
        'client_id' => 'test-client',
        'client_secret' => 'test-secret',
        'redirect' => 'http://localhost/it/auth/login/google/callback',
    ]]);
    config(['socialite.domain_allowlist' => ['example.com'], 'socialite.registration' => true]);
    UserFactory::new()->createOne(['email' => 'vittima3@example.com']);
    $oauthUser = new SocialiteTwoUser;
    $oauthUser->setRaw($raw);
    $oauthUser->map(['id' => 'provider-user-z', 'email' => 'vittima3@example.com']);

    $retrieve = Mockery::mock(RetrieveOauthUserAction::class);
    $retrieve->shouldReceive('execute')->andReturn($oauthUser);
    app()->instance(RetrieveOauthUserAction::class, $retrieve);

    Pest\Laravel\get('/it/auth/login/google/callback?code=abc')->assertRedirect('/it/auth/login');

    expect(Auth::check())->toBeFalse();
})->with([
    'namespace Auth0' => [['sub' => 'z', 'https://example.com/email_verified' => false]],
    'chiave maiuscola' => [['sub' => 'z', 'Email_Verified' => false]],
    'valore lista' => [['sub' => 'z', 'email_verified' => [false]]],
    'disabled' => [['sub' => 'z', 'email_verified' => 'disabled']],
]);

/*
 * Sesto giro #122: il claim di verifica email falso con chiave spaziata, slash
 * finale dopo il namespace, nome camelCase o valore `not-verified`/`00` non
 * chiudeva e l'aggancio per email raggiungeva l'account locale. Aggancio per
 * email verificata a registrazione chiusa NON implementato: decisione di Marco.
 */
test('email non verificata in forma chiave spaziata o valore not-verified non raggiunge account locale (sesto giro)', function (array $raw): void {
    config(['services.google' => [
        'client_id' => 'test-client',
        'client_secret' => 'test-secret',
        'redirect' => 'http://localhost/it/auth/login/google/callback',
    ]]);
    config(['socialite.domain_allowlist' => ['example.com'], 'socialite.registration' => true]);
    UserFactory::new()->createOne(['email' => 'vittima-sesto@example.com']);
    $oauthUser = new SocialiteTwoUser;
    $oauthUser->setRaw($raw);
    $oauthUser->map(['id' => 'provider-user-sesto', 'email' => 'vittima-sesto@example.com']);

    $retrieve = Mockery::mock(RetrieveOauthUserAction::class);
    $retrieve->shouldReceive('execute')->andReturn($oauthUser);
    app()->instance(RetrieveOauthUserAction::class, $retrieve);

    Pest\Laravel\get('/it/auth/login/google/callback?code=abc')->assertRedirect('/it/auth/login');

    expect(Auth::check())->toBeFalse();
})->with([
    'chiave spaziata' => [['sub' => 'sesto', ' email_verified ' => false]],
    'namespace slash finale' => [['sub' => 'sesto', 'https://example.com/email_verified/' => false]],
    'chiave camelCase' => [['sub' => 'sesto', 'emailVerified' => false]],
    'valore not-verified' => [['sub' => 'sesto', 'email_verified' => 'not-verified']],
    'valore 00' => [['sub' => 'sesto', 'email_verified' => '00']],
]);
