<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Notification;
use Laravel\Socialite\Two\User as SocialiteTwoUser;
use Modules\User\Actions\Socialite\IsMfaSatisfiedByIdpAction;
use Modules\User\Actions\Socialite\RetrieveOauthUserAction;
use Modules\User\Database\Factories\RoleFactory;
use Modules\User\Database\Factories\SsoProviderFactory;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\SocialiteUser;
use Modules\User\Notifications\Auth\SsoAccountLinkedNotification;
use Modules\User\Tests\TestCase;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Http\Middleware\EnsureMultiFactorChallengePassedMiddleware;
use PHPUnit\Framework\Assert;

/*
 * Decisioni D1 (Marco, 2026-12-17: "decidi te"): #122 aggancio per email
 * verificata a registrazione chiusa solo con claim email_verified vero,
 * IdP attivo con allowlist di dominio del gestore, un solo account locale,
 * audit + notifica, spegnibile da config. #84 MFA locale sempre dopo SSO,
 * esenzione per gestore solo se dichiarata in settings e amr=mfa.
 */
uses(TestCase::class);

/** @param  array<mixed>  $raw  claim grezzi dell'IdP */
function d1OauthUser(string $email, array $raw = [], string $id = 'id-d1'): SocialiteTwoUser
{
    $oauthUser = new SocialiteTwoUser;
    $oauthUser->setRaw($raw);
    $oauthUser->map(['id' => $id, 'name' => 'Test D1', 'email' => $email]);

    return $oauthUser;
}

function d1Callback(SocialiteTwoUser $oauthUser, string $provider = 'google'): void
{
    $retrieve = Mockery::mock(RetrieveOauthUserAction::class);
    $retrieve->shouldReceive('execute')->andReturn($oauthUser);
    app()->instance(RetrieveOauthUserAction::class, $retrieve);

    Pest\Laravel\get('/it/auth/login/'.$provider.'/callback?code=abc');
}

beforeEach(function (): void {
    Config::set('socialite.domain_allowlist', []);
    Config::set('socialite.require_domain_allowlist', false);
    Config::set('socialite.registration', false);
    config(['services.google' => [
        'client_id' => 'test-client',
        'client_secret' => 'test-secret',
        'redirect' => 'http://localhost/it/auth/login/google/callback',
    ]]);
    RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
});

test('D1 #122: aggancio a registrazione chiusa con email verificata e allowlist gestore, con notifica', function (): void {
    Notification::fake();
    SsoProviderFactory::new()->createOne([
        'name' => 'google', 'type' => 'oidc', 'is_active' => true,
        'domain_whitelist' => ['gestore-d1.example'],
    ]);
    $existing = UserFactory::new()->createOne(['email' => 'operatore@gestore-d1.example']);

    d1Callback(d1OauthUser('operatore@gestore-d1.example', ['email_verified' => true], 'id-link-d1'));

    expect(Auth::check())->toBeTrue()
        ->and(Auth::id())->toBe($existing->getKey())
        ->and(SocialiteUser::query()->where('provider_id', 'id-link-d1')->exists())->toBeTrue();
    // L'utente agganciato e' istanza della classe utente del dominio
    // (XotData::getUserClass), non della factory: stessa chiave, altra classe.
    Notification::assertSentTo(
        XotData::make()->getUserClass()::query()->findOrFail($existing->getKey()),
        SsoAccountLinkedNotification::class,
    );
});

test('D1 #122: niente aggancio se claim assente, allowlist assente, wildcard o config spenta', function (array $raw, ?array $whitelist, mixed $flag): void {
    if ($whitelist !== null) {
        SsoProviderFactory::new()->createOne([
            'name' => 'google', 'type' => 'oidc', 'is_active' => true,
            'domain_whitelist' => $whitelist,
        ]);
    }
    Config::set('socialite.link_verified_email_when_registration_closed', $flag);
    UserFactory::new()->createOne(['email' => 'operatore@gestore-d1.example']);

    d1Callback(d1OauthUser('operatore@gestore-d1.example', $raw, 'id-nolink-d1'));

    expect(Auth::check())->toBeFalse()
        ->and(SocialiteUser::query()->where('provider_id', 'id-nolink-d1')->exists())->toBeFalse();
})->with([
    'claim assente' => [[], ['gestore-d1.example'], true],
    'claim falso' => [['email_verified' => false], ['gestore-d1.example'], true],
    'nessuna riga IdP' => [['email_verified' => true], null, true],
    'whitelist wildcard' => [['email_verified' => true], ['*'], true],
    'altro dominio' => [['email_verified' => true], ['altro.example'], true],
    'config spenta' => [['email_verified' => true], ['gestore-d1.example'], false],
    'config ignota fail-closed' => [['email_verified' => true], ['gestore-d1.example'], 'forse'],
]);

test('D1 #84: esenzione MFA solo con settings gestore esplicita e amr mfa', function (array $settings, array $raw, bool $expected): void {
    SsoProviderFactory::new()->createOne([
        'name' => 'google', 'type' => 'oidc', 'is_active' => true,
        'domain_whitelist' => ['gestore-d1.example'], 'settings' => $settings,
    ]);

    $result = app(IsMfaSatisfiedByIdpAction::class)->execute(
        'google',
        d1OauthUser('operatore@gestore-d1.example', $raw),
    );

    Assert::assertSame($expected, $result);
})->with([
    'default: MFA locale' => [[], ['amr' => ['mfa']], false],
    'settings on + amr mfa' => [['mfa_satisfied_by_idp' => true], ['amr' => ['pwd', 'mfa']], true],
    'settings on senza amr' => [['mfa_satisfied_by_idp' => true], [], false],
    'settings stringa falsa' => [['mfa_satisfied_by_idp' => 'false'], ['amr' => ['mfa']], false],
]);

test('D1 #84: login SSO con esenzione gestore marca MFA, senza resta da provare', function (): void {
    SsoProviderFactory::new()->createOne([
        'name' => 'google', 'type' => 'oidc', 'is_active' => true,
        'domain_whitelist' => ['gestore-d1.example'],
        'settings' => ['mfa_satisfied_by_idp' => true],
    ]);
    $existing = UserFactory::new()->createOne(['email' => 'operatore@gestore-d1.example']);
    SocialiteUser::query()->create([
        'user_id' => $existing->getKey(), 'provider' => 'google',
        'provider_id' => 'id-mfa-d1', 'email' => 'operatore@gestore-d1.example',
    ]);

    d1Callback(d1OauthUser('operatore@gestore-d1.example', ['email_verified' => true, 'amr' => ['mfa']], 'id-mfa-d1'));

    expect(Auth::check())->toBeTrue()
        ->and(session()->has(EnsureMultiFactorChallengePassedMiddleware::SESSION_KEY))->toBeTrue();
});
