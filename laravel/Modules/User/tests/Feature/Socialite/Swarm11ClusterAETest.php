<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Laravel\Socialite\Two\User as SocialiteTwoUser;
use Modules\User\Actions\Socialite\IsUserAllowedAction;
use Modules\User\Actions\Socialite\RetrieveOauthUserAction;
use Modules\User\Actions\Socialite\SetDefaultRolesBySocialiteUserAction;
use Modules\User\Database\Factories\RoleFactory;
use Modules\User\Database\Factories\SsoProviderFactory;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\SocialiteUser;
use Modules\User\Models\User;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

/*
 * Undicesimo giro QA avversaria cluster AE (#121/#122): righe provider
 * duplicate a meno di forma canonica (cancello unisce, ruoli leggevano solo
 * la prima), chiavi/valori role_mapping con bordi Unicode, claim
 * email_verified falso in forma Unicode, email/provider_id con maiuscole e
 * spazi ai bordi che non agganciavano l'identita' esistente.
 * L'aggancio per email verificata a registrazione chiusa NON e' implementato:
 * resta decisione di Marco.
 */
uses(TestCase::class);

/** @param  array<mixed>  $raw  claim grezzi del provider, come arrivano */
function swarm11aeOauthUser(string $email, array $raw = [], string $id = 'provider-user-ae'): SocialiteTwoUser
{
    $oauthUser = new SocialiteTwoUser;
    $oauthUser->setRaw($raw);
    $oauthUser->map(['id' => $id, 'name' => 'Test User', 'email' => $email]);

    return $oauthUser;
}

beforeEach(function (): void {
    Config::set('socialite.domain_allowlist', []);
    Config::set('socialite.require_domain_allowlist', false);
});

test('provider duplicati canonici: ambiguo fail-closed, nessun accesso ne ruoli (#121/#84 unione AH)', function (): void {
    RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
    RoleFactory::new()->createOne(['name' => 'operator', 'guard_name' => 'web']);
    // Prima riga (id minore): stesso provider canonico, whitelist di un altro
    // gestore. Seconda riga legacy con NBSP nel nome: e' lei che ammette
    // gestore.it, e il cancello gia' unisce le whitelist.
    SsoProviderFactory::new()->createOne([
        'name' => 'microsoft',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['altro.example'],
        'role_mapping' => ['default' => 'user'],
    ]);
    $legacy = SsoProviderFactory::new()->createOne([
        'name' => 'google',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['gestore.it'],
        'role_mapping' => ['gestore.it' => 'operator'],
    ]);
    $legacy->newQuery()->whereKey($legacy->getKey())->update(['name' => "\u{00A0}microsoft"]);

    $oauthUser = swarm11aeOauthUser('utente@gestore.it');
    // Unione AH (#84): due righe attive stesso nome canonico = provider
    // ambiguo, cancello e ruoli fail-closed anche se una riga ammette.
    Assert::assertFalse(app(IsUserAllowedAction::class)->execute($oauthUser, 'microsoft'));

    $user = UserFactory::new()->createOne(['email' => 'utente@gestore.it']);
    app(SetDefaultRolesBySocialiteUserAction::class)->execute('microsoft', $user, $oauthUser);

    $fresh = $user->fresh();
    Assert::assertInstanceOf(User::class, $fresh);
    Assert::assertFalse($fresh->hasRole('operator'));
    Assert::assertFalse($fresh->hasRole('user'));
});

test('role_mapping con bordi Unicode su chiave gruppo e valore ruolo viene letto (#121)', function (): void {
    $provider = SsoProviderFactory::new()->createOne([
        'name' => 'microsoft',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['gestore.it'],
        'role_mapping' => ["\u{00A0}Operatori\u{00A0}" => "\u{00A0}operator\u{00A0}", 'gestore.it' => ' editor '],
    ]);

    Assert::assertSame(['operator'], $provider->mapRoles(['Operatori']));
    Assert::assertSame(['editor'], $provider->roleNamesForEmail('utente@gestore.it'));
});

test('email non verificata in forma Unicode non raggiunge account locale (#122)', function (array $raw): void {
    config(['services.google' => [
        'client_id' => 'test-client',
        'client_secret' => 'test-secret',
        'redirect' => 'http://localhost/it/auth/login/google/callback',
    ]]);
    config(['socialite.domain_allowlist' => ['example.com'], 'socialite.registration' => true]);
    UserFactory::new()->createOne(['email' => 'vittima-ae@example.com']);
    $oauthUser = swarm11aeOauthUser('vittima-ae@example.com', $raw);

    $retrieve = Mockery::mock(RetrieveOauthUserAction::class);
    $retrieve->shouldReceive('execute')->andReturn($oauthUser);
    app()->instance(RetrieveOauthUserAction::class, $retrieve);

    Pest\Laravel\get('/it/auth/login/google/callback?code=abc')->assertRedirect('/it/auth/login');

    expect(Auth::check())->toBeFalse();
})->with([
    'chiave NBSP' => [['sub' => 'ae', "email_verified\u{00A0}" => false]],
    'valore NBSP' => [['sub' => 'ae', 'email_verified' => "false\u{00A0}"]],
    'valore fullwidth' => [['sub' => 'ae', 'email_verified' => "\u{FF46}\u{FF41}\u{FF4C}\u{FF53}\u{FF45}"]],
    'chiave fullwidth' => [['sub' => 'ae', "\u{FF45}\u{FF4D}\u{FF41}\u{FF49}\u{FF4C}\u{FF3F}\u{FF56}\u{FF45}\u{FF52}\u{FF49}\u{FF46}\u{FF49}\u{FF45}\u{FF44}" => false]],
    'valore zero-width' => [['sub' => 'ae', 'email_verified' => "false\u{200B}"]],
]);

test('email IdP con maiuscole e spazi aggancia lo stesso account, senza duplicarlo (#122)', function (): void {
    config(['services.google' => [
        'client_id' => 'test-client',
        'client_secret' => 'test-secret',
        'redirect' => 'http://localhost/it/auth/login/google/callback',
    ]]);
    config(['socialite.domain_allowlist' => ['example.com'], 'socialite.registration' => true]);
    $existing = UserFactory::new()->createOne(['email' => 'vittima-ae2@example.com']);
    $oauthUser = swarm11aeOauthUser(' Vittima-AE2@Example.COM ', ['email_verified' => true]);

    $retrieve = Mockery::mock(RetrieveOauthUserAction::class);
    $retrieve->shouldReceive('execute')->andReturn($oauthUser);
    app()->instance(RetrieveOauthUserAction::class, $retrieve);

    Pest\Laravel\get('/it/auth/login/google/callback?code=abc');

    expect(Auth::check())->toBeTrue()
        ->and(Auth::id())->toBe($existing->getKey())
        ->and(User::query()->whereRaw('LOWER(TRIM(email)) = ?', ['vittima-ae2@example.com'])->count())->toBe(1);
});

test('provider_id con spazi ritrova il collegamento esistente anche a registrazione chiusa (#122)', function (): void {
    config(['services.google' => [
        'client_id' => 'test-client',
        'client_secret' => 'test-secret',
        'redirect' => 'http://localhost/it/auth/login/google/callback',
    ]]);
    config(['socialite.domain_allowlist' => ['example.com'], 'socialite.registration' => false]);
    $existing = UserFactory::new()->createOne(['email' => 'collegato-ae@example.com']);
    SocialiteUser::query()->create([
        'user_id' => $existing->getKey(),
        'provider' => 'google',
        'provider_id' => 'abc-123',
        'email' => 'collegato-ae@example.com',
    ]);
    $oauthUser = swarm11aeOauthUser('collegato-ae@example.com', ['email_verified' => true], ' abc-123 ');

    $retrieve = Mockery::mock(RetrieveOauthUserAction::class);
    $retrieve->shouldReceive('execute')->andReturn($oauthUser);
    app()->instance(RetrieveOauthUserAction::class, $retrieve);

    Pest\Laravel\get('/it/auth/login/google/callback?code=abc');

    expect(Auth::check())->toBeTrue()
        ->and(Auth::id())->toBe($existing->getKey());
});
