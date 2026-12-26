<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Config;
use Laravel\Socialite\Two\User as SocialiteTwoUser;
use Modules\User\Actions\Socialite\AnalyzeSocialiteEmailDomainAction;
use Modules\User\Actions\Socialite\GetDomainAllowListAction;
use Modules\User\Actions\Socialite\IsUserAllowedAction;
use Modules\User\Actions\Socialite\SetDefaultRolesBySocialiteUserAction;
use Modules\User\Actions\Socialite\Utils\EmailDomainAnalyzer;
use Modules\User\Adapters\Socialite\EmailDomainAnalyzer as AdapterEmailDomainAnalyzer;
use Modules\User\Database\Factories\RoleFactory;
use Modules\User\Database\Factories\SsoProviderFactory;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\SsoProvider;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

/*
 * QA avversaria #121, terzo giro: i punti di matching che il secondo giro non
 * aveva provato. Whitelist salvata in forma KeyValue (dominio => valore): il
 * valore non e' un dominio e un valore falso disattiva la voce. Email con piu'
 * di una @ o caratteri di controllo: malformata ovunque, anche negli analyzer
 * legacy. Dominio unicode e punycode sono lo stesso dominio. Claim gruppi
 * Entra ID in forma SAML (role singolare, Group WS-Fed) e tipi inattesi:
 * mai allargamento, mai eccezione nel callback.
 */
uses(TestCase::class);

/** @param  array<mixed>  $raw  claim grezzi del provider, come arrivano */
function adversarialOauthUser(string $email, array $raw = []): SocialiteTwoUser
{
    $oauthUser = new SocialiteTwoUser;
    $oauthUser->setRaw($raw);
    $oauthUser->map(['id' => uniqid(), 'name' => 'Test User', 'email' => $email]);

    return $oauthUser;
}

beforeEach(function (): void {
    Config::set('socialite.domain_allowlist', []);
    Config::set('socialite.require_domain_allowlist', false);
});

test('whitelist KeyValue: il valore non e un dominio ammesso', function (): void {
    SsoProviderFactory::new()->createOne([
        'name' => 'google',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['gestore.it' => 'true'],
        'role_mapping' => ['default' => 'user'],
    ]);

    Assert::assertTrue(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@gestore.it'), 'google'));
    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@true'), 'google'));
    Assert::assertNotContains('true', app(GetDomainAllowListAction::class)->execute('google'));
});

test('whitelist KeyValue: voce disattivata con valore falso non ammette', function (): void {
    $provider = SsoProviderFactory::new()->createOne([
        'name' => 'google',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['gestore.it' => false],
        'role_mapping' => ['default' => 'user'],
    ]);

    Assert::assertFalse($provider->isAllowedDomain('utente@gestore.it'));
    Assert::assertNotContains('gestore.it', app(GetDomainAllowListAction::class)->execute('google'));

    // Con il fail-closed acceso la lista risultante vuota chiude il cancello.
    Config::set('socialite.require_domain_allowlist', true);
    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@gestore.it'), 'google'));
});

test('email con piu di una chiocciola o controlli e malformata ovunque', function (): void {
    SsoProviderFactory::new()->createOne([
        'name' => 'google',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['gestore.it'],
        'role_mapping' => ['gestore.it' => 'user'],
    ]);

    Assert::assertNull(SsoProvider::emailDomain('a@b@gestore.it'));
    Assert::assertNull(SsoProvider::emailDomain("a@gestore.it\x00.evil.example"));
    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('a@b@gestore.it'), 'google'));
    Assert::assertNull(SsoProvider::normalizeDomain('gestore..it'));
    Assert::assertNull(SsoProvider::normalizeDomain('.gestore.it'));
});

test('dominio unicode in whitelist e punycode in email sono lo stesso dominio', function (): void {
    SsoProviderFactory::new()->createOne([
        'name' => 'google',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['münchen.example'],
        'role_mapping' => ['default' => 'user'],
    ]);

    Assert::assertTrue(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@xn--mnchen-3ya.example'), 'google'));
    Assert::assertTrue(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@münchen.example'), 'google'));
    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@xn--mnchen-3ya.evil.example'), 'google'));
});

test('chiave role_mapping per dominio normalizzata come la whitelist', function (): void {
    $provider = SsoProviderFactory::new()->createOne([
        'name' => 'google',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['gestore.it'],
        'role_mapping' => ['@GESTORE.IT.' => 'operator'],
    ]);

    Assert::assertSame(['operator'], $provider->roleNamesForEmail('utente@gestore.it'));
});

test('analyzer legacy: email malformata non combacia, maiuscole e punto finale si', function (): void {
    Config::set('services.google.email_domains.first_party.tld', 'gestore.it');
    Config::set('services.google.email_domains.client.tld', null);

    $malformed = app(AnalyzeSocialiteEmailDomainAction::class)
        ->execute(adversarialOauthUser('gestore.it'), 'google');
    Assert::assertFalse($malformed->hasFirstPartyDomain);

    $shouted = app(AnalyzeSocialiteEmailDomainAction::class)
        ->execute(adversarialOauthUser('utente@GESTORE.IT.'), 'google');
    Assert::assertTrue($shouted->hasFirstPartyDomain);

    $utils = new EmailDomainAnalyzer('google');
    $utils->setUser(adversarialOauthUser('gestore.it'));
    Assert::assertFalse($utils->hasFirstPartyDomain());

    $adapter = new AdapterEmailDomainAnalyzer('google');
    $adapter->setUser(adversarialOauthUser('a@b@gestore.it'));
    Assert::assertFalse($adapter->hasFirstPartyDomain());
});

test('claim gruppi Entra SAML role singolare e Group WS-Fed sono letti', function (): void {
    RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
    RoleFactory::new()->createOne(['name' => 'operator', 'guard_name' => 'web']);
    Config::set('socialite.default_role', 'user');
    SsoProviderFactory::new()->createOne([
        'name' => 'microsoft',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['gestore.it'],
        'role_mapping' => ['gestore.it' => 'user', 'gruppo-operatori' => 'operator'],
    ]);

    $entra = UserFactory::new()->createOne();
    app(SetDefaultRolesBySocialiteUserAction::class)->execute(
        'microsoft',
        $entra,
        adversarialOauthUser('utente@gestore.it', [
            'http://schemas.microsoft.com/ws/2008/06/identity/claims/role' => ['gruppo-operatori'],
        ])
    );
    Assert::assertTrue($entra->hasRole('operator'));

    $wsfed = UserFactory::new()->createOne();
    app(SetDefaultRolesBySocialiteUserAction::class)->execute(
        'microsoft',
        $wsfed,
        adversarialOauthUser('utente@gestore.it', [
            'http://schemas.xmlsoap.org/claims/Group' => 'gruppo-operatori',
        ])
    );
    Assert::assertTrue($wsfed->hasRole('operator'));
});

test('claim gruppi con tipi inattesi o stringa con spazi non allarga i ruoli', function (): void {
    RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
    RoleFactory::new()->createOne(['name' => 'admin', 'guard_name' => 'web']);
    Config::set('socialite.default_role', 'user');
    SsoProviderFactory::new()->createOne([
        'name' => 'microsoft',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['gestore.it'],
        'role_mapping' => ['gestore.it' => 'user', 'gruppo-admin' => 'admin'],
    ]);

    foreach ([
        ['groups' => [['gruppo-admin'], 42, true, null]],
        ['groups' => ['gruppo' => ['gruppo-admin']]],
        ['groups' => 'gruppo qualunque gruppo-admin'],
        ['groups' => 42],
    ] as $raw) {
        $user = UserFactory::new()->createOne();
        app(SetDefaultRolesBySocialiteUserAction::class)->execute(
            'microsoft',
            $user,
            adversarialOauthUser('utente@gestore.it', $raw)
        );
        Assert::assertFalse($user->hasRole('admin'));
        Assert::assertTrue($user->hasRole('user'));
    }
});

/*
 * Quarto giro #121: una whitelist presente ma tutta spenta o illeggibile non
 * e' "nessun filtro". Prima l'elenco effettivo vuoto riapriva il cancello a
 * ogni dominio (require_domain_allowlist spento), mentre isAllowedDomain()
 * sullo stesso provider rifiutava: cancello e ruoli decidevano opposto e un
 * utente gia' collegato entrava. Stesso per una allowlist di config presente
 * ma senza un dominio valido. E il nome provider salvato con maiuscole o
 * spazi (" Microsoft ") non agganciava mai whitelist/mappa del callback
 * `microsoft`: salvato e mai letto, come nel titolo dell'issue.
 */
test('whitelist presente ma tutta spenta o invalida chiude il cancello', function (array $whitelist): void {
    SsoProviderFactory::new()->createOne([
        'name' => 'google',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => $whitelist,
        'role_mapping' => ['default' => 'user'],
    ]);

    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@gestore.it'), 'google'));
    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@qualsiasi.example'), 'google'));
})->with([
    'voce disattivata' => [['gestore.it' => false]],
    'voce invalida' => [['dominio non valido']],
]);

test('allowlist config presente ma senza domini validi chiude cancello e ruoli', function (): void {
    RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
    Config::set('socialite.domain_allowlist', ['dominio non valido']);
    Config::set('socialite.default_role', 'user');

    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@qualsiasi.example'), 'google'));

    $user = UserFactory::new()->createOne();
    app(SetDefaultRolesBySocialiteUserAction::class)->execute(
        'google',
        $user,
        adversarialOauthUser('utente@qualsiasi.example')
    );
    Assert::assertFalse($user->hasRole('user'));
});

test('nome provider con maiuscole e spazi aggancia whitelist e mappa', function (): void {
    RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
    RoleFactory::new()->createOne(['name' => 'operator', 'guard_name' => 'web']);
    Config::set('socialite.default_role', 'user');
    SsoProviderFactory::new()->createOne([
        'name' => ' Microsoft ',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['gestore.it'],
        'role_mapping' => ['gestore.it' => 'operator'],
    ]);

    Assert::assertTrue(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@gestore.it'), 'microsoft'));
    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@esterno.example'), 'microsoft'));

    $user = UserFactory::new()->createOne();
    app(SetDefaultRolesBySocialiteUserAction::class)->execute(
        'microsoft',
        $user,
        adversarialOauthUser('utente@gestore.it')
    );
    Assert::assertTrue($user->hasRole('operator'));
});

/*
 * Quinto giro #121: serializzazioni che il quarto giro non aveva provato.
 * Una voce spenta scritta 'off'/'no'/'disabled' ammetteva ancora il dominio
 * (il falso era riconosciuto solo in alcune forme); una allowlist di config
 * malformata non-array (true, 123) riapriva il cancello a ogni dominio; la
 * forma associativa di config chiudeva tutto invece di leggere le voci come
 * la tabella; una whitelist grezza in colonna non-JSON veniva letta come
 * assente e ammetteva chiunque.
 */
test('whitelist voce spenta in forma off no disabled non ammette (quinto giro)', function (string $off): void {
    SsoProviderFactory::new()->createOne([
        'name' => 'google',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['gestore.it' => $off],
        'role_mapping' => ['default' => 'user'],
    ]);

    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@gestore.it'), 'google'));
})->with(['off' => ['off'], 'no' => ['no'], 'disabled' => ['disabled'], 'OFF spazi' => [' OFF ']]);

test('allowlist config malformata non riapre il cancello (quinto giro)', function (mixed $malformed): void {
    Config::set('socialite.domain_allowlist', $malformed);

    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@qualsiasi.example'), 'google'));
})->with(['true' => [true], 'intero' => [123]]);

test('allowlist config associativa si legge come la tabella (quinto giro)', function (): void {
    Config::set('socialite.domain_allowlist', ['gestore.it' => true, 'spento.example' => 'off']);

    Assert::assertTrue(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@gestore.it'), 'google'));
    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@spento.example'), 'google'));
    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@altro.example'), 'google'));
});

test('whitelist scalare JSON in colonna chiude, non ammette tutti (quinto giro)', function (): void {
    $provider = SsoProviderFactory::new()->createOne([
        'name' => 'google',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['gestore.it'],
        'role_mapping' => ['default' => 'user'],
    ]);
    $provider->getConnection()->table('sso_providers')->where('id', $provider->getKey())->update(['domain_whitelist' => '"gestore.it"']);

    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@qualsiasi.example'), 'google'));
    Assert::assertFalse(SsoProvider::query()->findOrFail($provider->id)->isAllowedDomain('utente@qualsiasi.example'));
});

/*
 * Sesto giro #121: altre serializzazioni della voce spenta e del dominio.
 * `null`, `0.0`, `'00'` o una lista `['off']` come valore KeyValue ammettevano
 * ancora il dominio; un dominio con asterisco non esatto (`*.gestore.it`,
 * documentato come «non ammette niente») ammetteva l'email letterale
 * `utente@*.gestore.it`, e `utente@*` era un dominio valido per il cancello.
 */
test('whitelist voce spenta in forma null zero float o lista non ammette (sesto giro)', function (mixed $off): void {
    SsoProviderFactory::new()->createOne([
        'name' => 'google',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['gestore.it' => $off],
        'role_mapping' => ['default' => 'user'],
    ]);

    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@gestore.it'), 'google'));
})->with([
    'null' => [null],
    'zero float' => [0.0],
    '00 stringa' => ['00'],
    'lista off' => [['off']],
]);

test('dominio con asterisco non esatto o porta non e un dominio (sesto giro)', function (): void {
    Assert::assertNull(SsoProvider::normalizeDomain('*.gestore.it'));
    Assert::assertNull(SsoProvider::normalizeDomain('gestore.*'));
    Assert::assertNull(SsoProvider::normalizeDomain('gestore_it.example'));
    Assert::assertNull(SsoProvider::normalizeDomain('gestore.it:443'));
    Assert::assertNull(SsoProvider::emailDomain('utente@*'));
    Assert::assertNull(SsoProvider::emailDomain('utente@*.gestore.it'));
    // L'asterisco esatto resta la voce esplicita «tutti i domini».
    Assert::assertSame('*', SsoProvider::normalizeDomain('*'));
    Assert::assertSame('gestore.it', SsoProvider::emailDomain('utente@gestore.it'));

    SsoProviderFactory::new()->createOne([
        'name' => 'google',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['*.gestore.it'],
        'role_mapping' => ['default' => 'user'],
    ]);

    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@*.gestore.it'), 'google'));
    Assert::assertFalse(app(IsUserAllowedAction::class)->execute(adversarialOauthUser('utente@sub.gestore.it'), 'google'));
});

test('claim gruppi con chiave spaziata o slash finale sono letti (sesto giro)', function (): void {
    RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
    RoleFactory::new()->createOne(['name' => 'operator', 'guard_name' => 'web']);
    Config::set('socialite.default_role', 'user');
    SsoProviderFactory::new()->createOne([
        'name' => 'microsoft',
        'type' => 'oidc',
        'is_active' => true,
        'domain_whitelist' => ['gestore.it'],
        'role_mapping' => ['gestore.it' => 'user', 'gruppo-operatori' => 'operator'],
    ]);

    $user = UserFactory::new()->createOne();
    app(SetDefaultRolesBySocialiteUserAction::class)->execute(
        'microsoft',
        $user,
        adversarialOauthUser('utente@gestore.it', [
            ' https://example.com/groups/ ' => ['gruppo-operatori'],
        ])
    );
    Assert::assertTrue($user->hasRole('operator'));
});
