<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Laravel\Socialite\Two\User as SocialiteTwoUser;
use Modules\User\Actions\Socialite\RetrieveOauthUserAction;
use Modules\User\Actions\Socialite\RetrieveSocialiteUserAction;
use Modules\User\Actions\Socialite\SetDefaultRolesBySocialiteUserAction;
use Modules\User\Database\Factories\RoleFactory;
use Modules\User\Database\Factories\SsoProviderFactory;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\SocialiteUser;
use Modules\User\Models\SsoProvider;
use Modules\User\Models\User;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

/*
 * Tredicesimo giro QA avversaria cluster BN (#121/#122): registrazione chiusa
 * scritta come stringa falsa, URI claim gruppi WS-Fed
 * con slash finale, voce whitelist `disattivato`, provider legacy in
 * socialite_users in forma canonica, email con punto finale FQDN o
 * dominio Unicode/punycode che non deve creare un secondo account.
 * Aggancio per email verificata a registrazione chiusa NON implementato:
 * resta decisione di Marco. Provider duplicati canonici in tabella
 * sso_providers: ambiguo fail-closed, qui non si riapre.
 */
uses(TestCase::class);

/**
 * @param  array<string, mixed>  $raw
 */
function swarm13bnOauthUser(string $email, array $raw = [], string $id = 'provider-user-bn'): SocialiteTwoUser
{
    $oauthUser = new SocialiteTwoUser;
    $oauthUser->setRaw($raw);
    $oauthUser->map(['id' => $id, 'name' => 'Test User', 'email' => $email]);

    return $oauthUser;
}

function swarm13bnCallback(SocialiteTwoUser $oauthUser): void
{
    $retrieve = Mockery::mock(RetrieveOauthUserAction::class);
    $retrieve->shouldReceive('execute')->andReturn($oauthUser);
    app()->instance(RetrieveOauthUserAction::class, $retrieve);

    Pest\Laravel\get('/it/auth/login/google/callback?code=abc');
}

beforeEach(function (): void {
    Config::set('socialite.domain_allowlist', []);
    Config::set('socialite.require_domain_allowlist', false);
    config(['services.google' => [
        'client_id' => 'test-client',
        'client_secret' => 'test-secret',
        'redirect' => 'http://localhost/it/auth/login/google/callback',
    ]]);
});

test('registrazione chiusa scritta come stringa falsa non aggancia per email (#122)', function (string $value): void {
    config(['socialite.domain_allowlist' => ['example.com'], 'socialite.registration' => $value]);
    UserFactory::new()->createOne(['email' => 'chiusa-bn@example.com']);
    $oauthUser = swarm13bnOauthUser('chiusa-bn@example.com', ['email_verified' => true], 'id-chiusa-bn');

    swarm13bnCallback($oauthUser);

    expect(Auth::check())->toBeFalse()
        ->and(SocialiteUser::query()->count())->toBe(0);
})->with(['false', 'off', 'no', 'disabled', '0']);

test('voce whitelist disattivato non ammette il dominio (#121)', function (): void {
    Assert::assertSame([], SsoProvider::whitelistDomains([
        'gestore.it' => 'disattivato',
        'altro.example' => 'disattivata',
    ]));
});

test('claim gruppi WS-Fed con slash finale interroga role_mapping (#121)', function (): void {
    RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
    RoleFactory::new()->createOne(['name' => 'operator', 'guard_name' => 'web']);
    SsoProviderFactory::new()->createOne([
        'name' => 'microsoft',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['gestore.it'],
        'role_mapping' => ['Operatori' => 'operator', 'default' => 'user'],
    ]);
    $user = UserFactory::new()->createOne(['email' => 'gruppi-bn@gestore.it']);
    $oauthUser = swarm13bnOauthUser('gruppi-bn@gestore.it', [
        'http://schemas.xmlsoap.org/claims/group/' => ['Operatori'],
    ]);

    app(SetDefaultRolesBySocialiteUserAction::class)->execute('microsoft', $user, $oauthUser);

    $fresh = $user->fresh();
    Assert::assertNotNull($fresh);
    Assert::assertTrue($fresh->hasRole('operator'));
});

test('provider legacy in forma canonica ritrova il collegamento a registrazione chiusa (#122)', function (): void {
    config(['socialite.domain_allowlist' => ['example.com'], 'socialite.registration' => false]);
    $existing = UserFactory::new()->createOne(['email' => 'collegato-bn@example.com']);
    SocialiteUser::query()->create([
        'user_id' => $existing->getKey(),
        'provider' => "\u{00A0}Google\u{00A0}",
        'provider_id' => 'abc-bn',
        'email' => 'collegato-bn@example.com',
    ]);
    $oauthUser = swarm13bnOauthUser('collegato-bn@example.com', ['email_verified' => true], 'abc-bn');

    swarm13bnCallback($oauthUser);

    expect(Auth::check())->toBeTrue()
        ->and(Auth::id())->toBe($existing->getKey());
});

test('collegamenti canonici ambigui sullo stesso provider_id non fanno login (#122)', function (): void {
    $first = UserFactory::new()->createOne(['email' => 'primo-bn@example.com']);
    $second = UserFactory::new()->createOne(['email' => 'secondo-bn@example.com']);
    foreach ([[$first, 'google'], [$second, 'GOOGLE']] as [$owner, $provider]) {
        SocialiteUser::query()->create([
            'user_id' => $owner->getKey(),
            'provider' => $provider,
            'provider_id' => 'stesso-id-bn',
            'email' => $owner->email,
        ]);
    }

    $found = app(RetrieveSocialiteUserAction::class)->execute(
        'google',
        swarm13bnOauthUser('primo-bn@example.com', [], 'stesso-id-bn'),
    );

    Assert::assertNull($found);
});

test('email con punto finale FQDN aggancia account esistente senza duplicato (#122)', function (): void {
    config(['socialite.domain_allowlist' => ['example.com'], 'socialite.registration' => true]);
    $existing = UserFactory::new()->createOne(['email' => 'vittima-bn@example.com']);
    $oauthUser = swarm13bnOauthUser('Vittima-BN@Example.COM.', ['email_verified' => true], 'id-bn-punto');

    swarm13bnCallback($oauthUser);

    expect(Auth::check())->toBeTrue()
        ->and(Auth::id())->toBe($existing->getKey())
        ->and(User::query()->whereRaw('LOWER(email) LIKE ?', ['vittima-bn@%'])->count())->toBe(1);
});

test('normalizeEmail rende punycode il dominio Unicode come il cancello (#122)', function (): void {
    Assert::assertSame(
        'utente@xn--mnchen-3ya.example',
        SsoProvider::normalizeEmail('Utente@München.example.'),
    );
    // Email malformata: nessuna trasformazione inventata.
    Assert::assertSame('non-email', SsoProvider::normalizeEmail(' Non-Email '));
});
