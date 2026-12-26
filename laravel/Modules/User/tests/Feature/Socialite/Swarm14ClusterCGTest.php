<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Laravel\Socialite\Two\User as SocialiteTwoUser;
use Modules\User\Actions\Socialite\RetrieveOauthUserAction;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\SocialiteUser;
use Modules\User\Models\User;
use Modules\User\Tests\TestCase;

/*
 * Quattordicesimo giro QA avversaria cluster CG (#122): bordi di
 * formato (BOM/ZWJ/ZWNJ) su provider_id, id di soli invisibili Cf,
 * account locale legacy con NBSP ai bordi dell'email e collisione
 * ambigua fra due account locali nella forma normalizzata.
 * Aggancio per email verificata a registrazione chiusa NON
 * implementato: resta decisione di Marco.
 */
uses(TestCase::class);

/**
 * @param  array<mixed>  $raw  claim grezzi dell'IdP (anche da dataset)
 */
function swarm14cgOauthUser(string $email, array $raw = [], string $id = 'provider-user-cg'): SocialiteTwoUser
{
    $oauthUser = new SocialiteTwoUser;
    $oauthUser->setRaw($raw);
    $oauthUser->map(['id' => $id, 'name' => 'Test User', 'email' => $email]);

    return $oauthUser;
}

function swarm14cgCallback(SocialiteTwoUser $oauthUser): void
{
    $retrieve = Mockery::mock(RetrieveOauthUserAction::class);
    $retrieve->shouldReceive('execute')->andReturn($oauthUser);
    app()->instance(RetrieveOauthUserAction::class, $retrieve);

    Pest\Laravel\get('/it/auth/login/google/callback?code=abc');
}

beforeEach(function (): void {
    Config::set('socialite.domain_allowlist', ['example.com']);
    Config::set('socialite.require_domain_allowlist', false);
    config(['services.google' => [
        'client_id' => 'test-client',
        'client_secret' => 'test-secret',
        'redirect' => 'http://localhost/it/auth/login/google/callback',
    ]]);
});

test('provider_id con BOM/ZWJ ai bordi ritrova il collegamento esistente a registrazione chiusa (#122)', function (): void {
    config(['socialite.registration' => false]);
    $existing = UserFactory::new()->createOne(['email' => 'collegato-cg@example.com']);
    SocialiteUser::query()->create([
        'user_id' => $existing->getKey(),
        'provider' => 'google',
        'provider_id' => 'abc-123',
        'email' => 'collegato-cg@example.com',
    ]);
    $oauthUser = swarm14cgOauthUser(
        'collegato-cg@example.com',
        ['email_verified' => true],
        "\u{FEFF}abc-123\u{200D}",
    );

    swarm14cgCallback($oauthUser);

    expect(Auth::check())->toBeTrue()
        ->and(Auth::id())->toBe($existing->getKey());
});

test('provider_id di soli invisibili di formato non e una identita e non fa login (#122)', function (string $id): void {
    config(['socialite.registration' => false]);
    $existing = UserFactory::new()->createOne(['email' => 'vuoto-cg@example.com']);
    SocialiteUser::query()->create([
        'user_id' => $existing->getKey(),
        'provider' => 'google',
        'provider_id' => $id,
        'email' => 'vuoto-cg@example.com',
    ]);
    $oauthUser = swarm14cgOauthUser('vuoto-cg@example.com', ['email_verified' => true], $id);

    swarm14cgCallback($oauthUser);

    expect(Auth::check())->toBeFalse();
})->with([
    'ZWNJ' => ["\u{200C}"],
    'word joiner' => ["\u{2060}"],
    'BOM' => ["\u{FEFF}"],
]);

test('account locale legacy con NBSP ai bordi email viene agganciato, senza secondo account (#122)', function (): void {
    config(['socialite.registration' => true]);
    $before = User::query()->count();
    $existing = UserFactory::new()->createOne(['email' => "\u{00A0}legacy-cg@example.com\u{00A0}"]);
    $oauthUser = swarm14cgOauthUser('legacy-cg@example.com', ['email_verified' => true]);

    swarm14cgCallback($oauthUser);

    expect(Auth::check())->toBeTrue()
        ->and(Auth::id())->toBe($existing->getKey())
        ->and(User::query()->count())->toBe($before + 1);
});

test('due account locali che collidono nella forma normalizzata non agganciano il primo in silenzio (#122)', function (): void {
    config(['socialite.registration' => true]);
    $before = User::query()->count();
    $beforeSocialite = SocialiteUser::query()->count();
    UserFactory::new()->createOne(['email' => 'ambiguo-cg@example.com']);
    UserFactory::new()->createOne(['email' => "\u{00A0}ambiguo-cg@example.com"]);
    $oauthUser = swarm14cgOauthUser('ambiguo-cg@example.com', ['email_verified' => true]);

    swarm14cgCallback($oauthUser);

    expect(Auth::check())->toBeFalse()
        ->and(User::query()->count())->toBe($before + 2)
        ->and(SocialiteUser::query()->count())->toBe($beforeSocialite);
});
