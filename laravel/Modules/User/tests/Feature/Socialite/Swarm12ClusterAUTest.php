<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Laravel\Socialite\Two\User as SocialiteTwoUser;
use Modules\User\Actions\Socialite\RetrieveOauthUserAction;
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
 * Dodicesimo giro QA avversaria cluster AU (#121/#122): bordi Unicode su
 * email/provider_id (il fix undicesimo giro ripuliva solo gli spazi ASCII,
 * ma il cancello dominio gia' leggeva l'email con NBSP), provider_id di
 * soli invisibili, claim email non verificata in italiano, voci whitelist
 * spente in italiano, chiavi role_mapping duplicate in forma canonica,
 * ruolo minimo e claim gruppi WS-Fed con bordi Unicode.
 * Aggancio per email verificata a registrazione chiusa NON implementato:
 * resta decisione di Marco. Provider duplicati canonici: ambiguo
 * fail-closed (unione AH), qui non si riapre.
 */
uses(TestCase::class);

/**
 * @param  array<mixed>  $raw  claim grezzi dell'IdP (anche da dataset)
 */
function swarm12auOauthUser(string $email, array $raw = [], string $id = 'provider-user-au'): SocialiteTwoUser
{
    $oauthUser = new SocialiteTwoUser;
    $oauthUser->setRaw($raw);
    $oauthUser->map(['id' => $id, 'name' => 'Test User', 'email' => $email]);

    return $oauthUser;
}

function swarm12auCallback(SocialiteTwoUser $oauthUser): void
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

test('email IdP con NBSP ai bordi rifiutata, nessun duplicato (#122/#84 unione AX)', function (): void {
    config(['socialite.domain_allowlist' => ['example.com'], 'socialite.registration' => true]);
    UserFactory::new()->createOne(['email' => 'vittima-au@example.com']);
    $oauthUser = swarm12auOauthUser("\u{00A0}Vittima-AU@Example.COM\u{00A0}", ['email_verified' => true]);

    swarm12auCallback($oauthUser);

    expect(Auth::check())->toBeFalse()
        ->and(User::query()->whereRaw('LOWER(TRIM(email)) = ?', ['vittima-au@example.com'])->count())->toBe(1);
});

test('provider_id con NBSP ritrova il collegamento esistente a registrazione chiusa (#122)', function (): void {
    config(['socialite.domain_allowlist' => ['example.com'], 'socialite.registration' => false]);
    $existing = UserFactory::new()->createOne(['email' => 'collegato-au@example.com']);
    SocialiteUser::query()->create([
        'user_id' => $existing->getKey(),
        'provider' => 'google',
        'provider_id' => 'abc-123',
        'email' => 'collegato-au@example.com',
    ]);
    $oauthUser = swarm12auOauthUser('collegato-au@example.com', ['email_verified' => true], "\u{00A0}abc-123\u{00A0}");

    swarm12auCallback($oauthUser);

    expect(Auth::check())->toBeTrue()
        ->and(Auth::id())->toBe($existing->getKey());
});

test('provider_id di soli NBSP non e una identita e non fa login (#122)', function (): void {
    config(['socialite.domain_allowlist' => ['example.com'], 'socialite.registration' => false]);
    $existing = UserFactory::new()->createOne(['email' => 'vuoto-au@example.com']);
    SocialiteUser::query()->create([
        'user_id' => $existing->getKey(),
        'provider' => 'google',
        'provider_id' => "\u{00A0}",
        'email' => 'vuoto-au@example.com',
    ]);
    $oauthUser = swarm12auOauthUser('vuoto-au@example.com', ['email_verified' => true], "\u{00A0}");

    swarm12auCallback($oauthUser);

    expect(Auth::check())->toBeFalse();
});

test('claim email non verificata in italiano o is_email_verified falso non aggancia (#122)', function (array $raw): void {
    config(['socialite.domain_allowlist' => ['example.com'], 'socialite.registration' => true]);
    UserFactory::new()->createOne(['email' => 'vittima-au2@example.com']);
    $oauthUser = swarm12auOauthUser('vittima-au2@example.com', $raw);

    swarm12auCallback($oauthUser);

    expect(Auth::check())->toBeFalse();
})->with([
    'valore italiano' => [['email_verified' => 'non verificata']],
    'valore italiano underscore' => [['email_verified' => 'non_verificato']],
    'chiave is_email_verified' => [['is_email_verified' => false]],
]);

test('voci whitelist spente in italiano non ammettono il dominio (#121)', function (): void {
    Assert::assertSame([], SsoProvider::whitelistDomains([
        'gestore.it' => 'disabilitato',
        'altro.example' => 'non attivo',
        'terzo.example' => 'inactive',
        'quarto.example' => 'sospeso',
    ]));
    Assert::assertSame(['gestore.it'], SsoProvider::whitelistDomains(['gestore.it' => 'attivo']));
});

test('chiavi role_mapping duplicate in forma canonica in conflitto fail-closed (#121/#84 unione AX)', function (): void {
    $provider = new SsoProvider([
        'role_mapping' => [
            'Operatori' => 'user',
            "\u{00A0}Operatori\u{00A0}" => 'operator',
            'gestore.it' => 'editor',
            'GESTORE.IT' => 'auditor',
        ],
    ]);

    Assert::assertSame([], $provider->mapRoles(['Operatori']));
    Assert::assertSame([], $provider->roleNamesForEmail('utente@gestore.it'));
});

test('ruolo minimo con bordi Unicode in config viene assegnato (#121)', function (): void {
    RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
    Config::set('socialite.default_role', "\u{00A0}user\u{00A0}");
    $user = UserFactory::new()->createOne(['email' => 'minimo-au@gestore.it']);

    app(SetDefaultRolesBySocialiteUserAction::class)->execute(
        'microsoft',
        $user,
        swarm12auOauthUser('minimo-au@gestore.it'),
    );

    $fresh = $user->fresh();
    Assert::assertNotNull($fresh);
    Assert::assertTrue($fresh->hasRole('user'));
});

test('claim gruppi WS-Fed con bordi Unicode interroga role_mapping (#121)', function (): void {
    RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
    RoleFactory::new()->createOne(['name' => 'operator', 'guard_name' => 'web']);
    SsoProviderFactory::new()->createOne([
        'name' => 'microsoft',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['gestore.it'],
        'role_mapping' => ['Operatori' => 'operator', 'default' => 'user'],
    ]);
    $user = UserFactory::new()->createOne(['email' => 'gruppi-au@gestore.it']);
    $oauthUser = swarm12auOauthUser('gruppi-au@gestore.it', [
        "\u{00A0}http://schemas.xmlsoap.org/claims/group\u{00A0}" => ['Operatori'],
    ]);

    app(SetDefaultRolesBySocialiteUserAction::class)->execute('microsoft', $user, $oauthUser);

    $fresh = $user->fresh();
    Assert::assertNotNull($fresh);
    Assert::assertTrue($fresh->hasRole('operator'));
});
