<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Config;
use Laravel\Socialite\Two\User as SocialiteTwoUser;
use Modules\User\Actions\Socialite\GetDomainAllowListAction;
use Modules\User\Actions\Socialite\IsUserAllowedAction;
use Modules\User\Actions\Socialite\SetDefaultRolesBySocialiteUserAction;
use Modules\User\Database\Factories\RoleFactory;
use Modules\User\Database\Factories\SsoProviderFactory;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\SsoProvider;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

/*
 * QA avversaria undicesimo giro cluster AH (#84): due righe attive con lo
 * stesso nome canonico (legacy NBSP) univano le whitelist nel cancello e
 * i ruoli prendevano la prima riga in ordine indefinito: un utente poteva
 * entrare col dominio di una riga e ricevere i ruoli dell'altra. Provider
 * ambiguo = fail-closed. Inoltre role_mapping KeyValue con piu' ruoli
 * ("operator, editor" o lista JSON) era un nome di ruolo inesistente e
 * ricadeva in silenzio sul ruolo minimo; dominio whitelist con NBSP ai
 * bordi non agganciava mai.
 */
uses(TestCase::class);

function swarm11ahOauthUser(string $email): SocialiteTwoUser
{
    $oauthUser = new SocialiteTwoUser;
    $oauthUser->setRaw([]);
    $oauthUser->map(['id' => uniqid(), 'name' => 'Test User', 'email' => $email]);

    return $oauthUser;
}

beforeEach(function (): void {
    Config::set('socialite.domain_allowlist', []);
    Config::set('socialite.require_domain_allowlist', false);
    Config::set('socialite.default_role', 'user');
});

test('due provider attivi con stesso nome canonico: cancello e ruoli fail-closed (#84)', function (): void {
    RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
    RoleFactory::new()->createOne(['name' => 'admin', 'guard_name' => 'web']);
    SsoProviderFactory::new()->createOne([
        'name' => 'microsoft',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['gestore.it'],
        'role_mapping' => ['gestore.it' => 'admin'],
    ]);
    $legacy = SsoProviderFactory::new()->createOne([
        'name' => 'microsoft-legacy',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['altro.example'],
        'role_mapping' => ['altro.example' => 'user'],
    ]);
    $legacy->newQuery()->whereKey($legacy->getKey())->update(['name' => "\u{00A0}microsoft"]);

    Assert::assertSame([], app(GetDomainAllowListAction::class)->execute('microsoft'));
    Assert::assertTrue(app(GetDomainAllowListAction::class)->hasConfiguredAllowList('microsoft'));
    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(swarm11ahOauthUser('utente@gestore.it'), 'microsoft'));
    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(swarm11ahOauthUser('utente@altro.example'), 'microsoft'));

    $user = UserFactory::new()->createOne();
    app(SetDefaultRolesBySocialiteUserAction::class)->execute(
        'microsoft',
        $user,
        swarm11ahOauthUser('utente@gestore.it'),
    );
    Assert::assertFalse($user->hasRole('admin'));
    Assert::assertFalse($user->hasRole('user'));
});

test('provider di soli invisibili non aggancia la riga con nome vuoto (#84)', function (): void {
    $provider = SsoProviderFactory::new()->createOne([
        'name' => 'microsoft',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['gestore.it'],
        'role_mapping' => ['default' => 'user'],
    ]);
    $provider->newQuery()->whereKey($provider->getKey())->update(['name' => '']);

    Assert::assertCount(0, SsoProvider::activeForProvider(" \u{200B}"));
    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(swarm11ahOauthUser('utente@gestore.it'), " \u{200B}"));
});

test('role_mapping con piu ruoli per dominio o gruppo li assegna tutti (#84)', function (): void {
    $provider = new SsoProvider([
        'role_mapping' => [
            'gestore.it' => 'operator, editor',
            'default' => ['user'],
            'gruppo-admin' => ' admin ; auditor ',
        ],
    ]);

    Assert::assertSame(['operator', 'editor', 'user'], $provider->roleNamesForEmail('utente@gestore.it'));
    Assert::assertSame(['admin', 'auditor'], $provider->mapRoles(['gruppo-admin']));
});

test('dominio whitelist con NBSP ai bordi aggancia come il nome provider (#84)', function (): void {
    Assert::assertSame('gestore.it', SsoProvider::normalizeDomain("\u{00A0}gestore.it\u{00A0}"));
    Assert::assertSame(['gestore.it'], SsoProvider::whitelistDomains(["\u{200B}gestore.it"]));
});
