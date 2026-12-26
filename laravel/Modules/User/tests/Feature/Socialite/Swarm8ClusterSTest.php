<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Config;
use Laravel\Socialite\Two\User as SocialiteTwoUser;
use Modules\User\Actions\Socialite\GetDomainAllowListAction;
use Modules\User\Actions\Socialite\IsUserAllowedAction;
use Modules\User\Database\Factories\SsoProviderFactory;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

/*
 * QA avversaria ottavo giro cluster S (#84): il nome provider e il valore
 * "off" della whitelist sono chiavi di configurazione scritte a mano
 * (copia/incolla da documenti): NBSP, fullwidth e caratteri di formato
 * non devono far sparire il provider dal lookup (whitelist mai letta =
 * cancello aperto a ogni dominio col fail-closed opt-in spento) ne'
 * riaccendere una voce spenta.
 */
uses(TestCase::class);

function swarm8sOauthUser(string $email): SocialiteTwoUser
{
    $oauthUser = new SocialiteTwoUser;
    $oauthUser->setRaw([]);
    $oauthUser->map(['id' => uniqid(), 'name' => 'Test User', 'email' => $email]);

    return $oauthUser;
}

beforeEach(function (): void {
    Config::set('socialite.domain_allowlist', []);
    Config::set('socialite.require_domain_allowlist', false);
});

test('provider legacy con NBSP/fullwidth nel nome: whitelist letta, cancello chiuso agli altri domini (#84)', function (string $legacyName): void {
    $provider = SsoProviderFactory::new()->createOne([
        'name' => 'microsoft',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['gestore.it'],
        'role_mapping' => ['gestore.it' => 'operator'],
    ]);
    // Riga legacy scritta fuori dal mutator (import, SQL a mano): il nome
    // porta NBSP/fullwidth, il callback arriva con la chiave Socialite.
    $provider->newQuery()->whereKey($provider->getKey())->update(['name' => $legacyName]);

    Assert::assertContains('gestore.it', app(GetDomainAllowListAction::class)->execute('microsoft'));
    Assert::assertTrue(app(GetDomainAllowListAction::class)->hasConfiguredAllowList('microsoft'));
    Assert::assertTrue(app(IsUserAllowedAction::class)->execute(swarm8sOauthUser('utente@gestore.it'), 'microsoft'));
    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(swarm8sOauthUser('utente@altro.example'), 'microsoft'));
})->with([
    "microsoft\u{00A0}",
    "\u{00A0}microsoft",
    "microsoft\u{200B}",
    "\u{FF4D}\u{FF49}\u{FF43}\u{FF52}\u{FF4F}\u{FF53}\u{FF4F}\u{FF46}\u{FF54}",
]);

test('whitelist KeyValue: valore off Unicode resta spento (#84)', function (string $off): void {
    $provider = SsoProviderFactory::new()->createOne([
        'name' => 'microsoft',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['gestore.it' => $off],
        'role_mapping' => ['default' => 'user'],
    ]);

    Assert::assertFalse($provider->isAllowedDomain('utente@gestore.it'));
    Assert::assertNotContains('gestore.it', app(GetDomainAllowListAction::class)->execute('microsoft'));
    // Whitelist scritta ma tutta spenta: il cancello chiude, non riapre.
    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(swarm8sOauthUser('utente@gestore.it'), 'microsoft'));
})->with([
    "\u{FF4F}\u{FF46}\u{FF46}",
    "off\u{00A0}",
    "off\u{200B}",
    "\u{00A0}disabled\u{00A0}",
]);
