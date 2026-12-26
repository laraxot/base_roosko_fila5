<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Laravel\Socialite\Two\User as SocialiteTwoUser;
use Modules\User\Actions\Socialite\RetrieveOauthUserAction;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\SocialiteUser;
use Modules\User\Models\SsoProvider;
use Modules\User\Models\User;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

/*
 * Quindicesimo giro QA avversaria cluster DR (#121/#122): chiavi
 * `*`/`default` di role_mapping in forma canonica e ruoli separati da
 * tab/separatori fullwidth; lato tabella dell'identita' SSO
 * (provider_id legacy con bordi di formato, email locale legacy con
 * punto finale FQDN o dominio Unicode) che non deve perdere il
 * collegamento ne' creare un secondo account.
 * Aggancio per email verificata a registrazione chiusa NON
 * implementato: resta decisione di Marco.
 */
uses(TestCase::class);

/** @param array<string, mixed> $raw */
function swarm15drOauthUser(string $email, array $raw = [], string $id = 'provider-user-dr'): SocialiteTwoUser
{
    $oauthUser = new SocialiteTwoUser;
    $oauthUser->setRaw($raw);
    $oauthUser->map(['id' => $id, 'name' => 'Test User', 'email' => $email]);

    return $oauthUser;
}

function swarm15drCallback(SocialiteTwoUser $oauthUser): void
{
    $retrieve = Mockery::mock(RetrieveOauthUserAction::class);
    $retrieve->shouldReceive('execute')->andReturn($oauthUser);
    app()->instance(RetrieveOauthUserAction::class, $retrieve);

    Pest\Laravel\get('/it/auth/login/google/callback?code=abc');
}

beforeEach(function (): void {
    Config::set('socialite.domain_allowlist', ['example.com', 'xn--mnchen-3ya.example']);
    Config::set('socialite.require_domain_allowlist', false);
    config(['services.google' => [
        'client_id' => 'test-client',
        'client_secret' => 'test-secret',
        'redirect' => 'http://localhost/it/auth/login/google/callback',
    ]]);
});

test('chiavi stella e default canoniche di role_mapping assegnano i ruoli (#121)', function (): void {
    $provider = new SsoProvider;
    $provider->forceFill([
        'name' => 'microsoft',
        'domain_whitelist' => ['gestore.it'],
        'role_mapping' => [
            "\u{00A0}\u{FF0A}\u{00A0}" => "operator\teditor",
            "\u{FF44}\u{FF45}\u{FF46}\u{FF41}\u{FF55}\u{FF4C}\u{FF54}" => 'viewer',
        ],
    ]);

    Assert::assertSame(
        ['operator', 'editor', 'viewer'],
        $provider->roleNamesForEmail('utente@gestore.it'),
    );
});

test('chiavi stella canoniche in conflitto non assegnano nessun ruolo da quella chiave (#121)', function (): void {
    $provider = new SsoProvider;
    $provider->forceFill([
        'name' => 'microsoft',
        'domain_whitelist' => ['gestore.it'],
        'role_mapping' => [
            '*' => 'operator',
            "\u{FF0A}" => 'admin',
            'default' => 'viewer',
        ],
    ]);

    Assert::assertSame(['viewer'], $provider->roleNamesForEmail('utente@gestore.it'));
});

test('ruoli separati da separatori fullwidth nella mappa si leggono (#121)', function (): void {
    $provider = new SsoProvider;
    $provider->forceFill([
        'name' => 'microsoft',
        'domain_whitelist' => ['gestore.it'],
        'role_mapping' => ['gestore.it' => "operator\u{FF0C}editor\u{FF1B}viewer"],
    ]);

    Assert::assertSame(
        ['operator', 'editor', 'viewer'],
        $provider->roleNamesForEmail('utente@gestore.it'),
    );
});

test('provider_id legacy con bordi di formato in tabella ritrova il collegamento a registrazione chiusa (#122)', function (): void {
    config(['socialite.registration' => false]);
    $existing = UserFactory::new()->createOne(['email' => 'collegato-dr@example.com']);
    SocialiteUser::query()->create([
        'user_id' => $existing->getKey(),
        'provider' => 'google',
        'provider_id' => "\u{FEFF}abc-dr\u{200D}",
        'email' => 'collegato-dr@example.com',
    ]);
    $oauthUser = swarm15drOauthUser('collegato-dr@example.com', ['email_verified' => true], 'abc-dr');

    swarm15drCallback($oauthUser);

    expect(Auth::check())->toBeTrue()
        ->and(Auth::id())->toBe($existing->getKey());
});

test('provider_id legacy ambiguo a meno di bordi non fa login come uno dei due (#122)', function (): void {
    config(['socialite.registration' => false]);
    $first = UserFactory::new()->createOne(['email' => 'primo-dr@example.com']);
    $second = UserFactory::new()->createOne(['email' => 'secondo-dr@example.com']);
    SocialiteUser::query()->create([
        'user_id' => $first->getKey(), 'provider' => 'google',
        'provider_id' => 'stesso-dr', 'email' => $first->email,
    ]);
    SocialiteUser::query()->create([
        'user_id' => $second->getKey(), 'provider' => 'google',
        'provider_id' => "\u{00A0}stesso-dr\u{FEFF}", 'email' => $second->email,
    ]);
    $oauthUser = swarm15drOauthUser('primo-dr@example.com', ['email_verified' => true], 'stesso-dr');

    swarm15drCallback($oauthUser);

    expect(Auth::check())->toBeFalse();
});

test('account locale legacy con punto finale FQDN viene agganciato senza duplicato (#122)', function (): void {
    config(['socialite.registration' => true]);
    $before = User::query()->count();
    $existing = UserFactory::new()->createOne(['email' => 'legacy-dr@example.com.']);
    $oauthUser = swarm15drOauthUser('legacy-dr@example.com', ['email_verified' => true], 'id-dr-punto');

    swarm15drCallback($oauthUser);

    expect(Auth::check())->toBeTrue()
        ->and(Auth::id())->toBe($existing->getKey())
        ->and(User::query()->count())->toBe($before + 1);
});

test('account locale legacy con dominio Unicode viene agganciato senza duplicato (#122)', function (): void {
    config(['socialite.registration' => true]);
    $before = User::query()->count();
    $existing = UserFactory::new()->createOne(['email' => 'legacy-dr@münchen.example']);
    $oauthUser = swarm15drOauthUser('legacy-dr@xn--mnchen-3ya.example', ['email_verified' => true], 'id-dr-puny');

    swarm15drCallback($oauthUser);

    expect(Auth::check())->toBeTrue()
        ->and(Auth::id())->toBe($existing->getKey())
        ->and(User::query()->count())->toBe($before + 1);
});
