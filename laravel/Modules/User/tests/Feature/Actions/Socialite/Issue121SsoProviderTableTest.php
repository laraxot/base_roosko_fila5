<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Config;
use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Laravel\Socialite\Two\User;
use Mockery\MockInterface;
use Modules\User\Actions\Socialite\GetDomainAllowListAction;
use Modules\User\Actions\Socialite\IsUserAllowedAction;
use Modules\User\Actions\Socialite\SetDefaultRolesBySocialiteUserAction;
use Modules\User\Database\Factories\RoleFactory;
use Modules\User\Database\Factories\SsoProviderFactory;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;

/*
 * Issue #121 (REQ-03): la tabella sso_providers e' letta nel flusso di accesso.
 * Copre il percorso oggi non testato: GetDomainAllowListAction che unisce la config
 * alle whitelist di tabella, IsUserAllowedAction che rifiuta i domini fuori whitelist,
 * e SetDefaultRolesBySocialiteUserAction quando la mappa vive in tabella.
 * Non eseguire senza DB di test usa-e-getta (regola di progetto).
 */

uses(TestCase::class);

describe('Issue121 sso_providers table', function (): void {
    $getMockUser = static function (string $email): SocialiteUserContract {
        return configureMock(SocialiteUserContract::class, static function (MockInterface $mock) use ($email): void {
            $mock->allows([
                'getEmail' => $email,
                'getId' => uniqid(),
                'getName' => 'Test User',
            ]);
        });
    };

    beforeEach(function (): void {
        Config::set('socialite.domain_allowlist', []);
    });

    test('domain allowlist merges config and active provider whitelists', function (): void {
        Config::set('socialite.domain_allowlist', ['intra.example.com']);
        SsoProviderFactory::new()->createOne([
            'name' => 'google-test',
            'type' => 'oauth',
            'is_active' => true,
            'domain_whitelist' => ['gestore.it'],
            'role_mapping' => ['gestore.it' => 'user'],
        ]);

        $domains = app(GetDomainAllowListAction::class)->execute('google-test');

        Assert::assertContains('intra.example.com', $domains);
        Assert::assertContains('gestore.it', $domains);
    })->group('ISSUE-121-SSO-TABLE-1');

    test('user with domain outside provider whitelist is rejected', function () use ($getMockUser): void {
        SsoProviderFactory::new()->createOne([
            'name' => 'google-test',
            'type' => 'oauth',
            'is_active' => true,
            'domain_whitelist' => ['gestore.it'],
            'role_mapping' => ['gestore.it' => 'user'],
        ]);

        $allowed = app(IsUserAllowedAction::class)->execute($getMockUser('utente@esterno.example'), 'google-test');

        Assert::assertFalse($allowed);
    })->group('ISSUE-121-SSO-TABLE-2');

    test('user with domain inside provider whitelist is allowed', function () use ($getMockUser): void {
        SsoProviderFactory::new()->createOne([
            'name' => 'google-test',
            'type' => 'oauth',
            'is_active' => true,
            'domain_whitelist' => ['gestore.it'],
            'role_mapping' => ['gestore.it' => 'user'],
        ]);

        $allowed = app(IsUserAllowedAction::class)->execute($getMockUser('utente@gestore.it'), 'google-test');

        Assert::assertTrue($allowed);
    })->group('ISSUE-121-SSO-TABLE-3');

    test('role_mapping from table assigns the mapped role', function () use ($getMockUser): void {
        $user = UserFactory::new()->createOne();
        RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
        SsoProviderFactory::new()->createOne([
            'name' => 'google',
            'type' => 'oauth',
            'is_active' => true,
            'domain_whitelist' => ['gestore.it'],
            'role_mapping' => ['gestore.it' => 'user'],
        ]);

        app(SetDefaultRolesBySocialiteUserAction::class)->execute('google', $user, $getMockUser('utente@gestore.it'));

        Assert::assertTrue($user->hasRole('user'));
    })->group('ISSUE-121-SSO-TABLE-4');

    test('unmapped group receives the documented minimum role, never admin roles of other domains', function () use ($getMockUser): void {
        $user = UserFactory::new()->createOne();
        RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
        RoleFactory::new()->createOne(['name' => 'admin', 'guard_name' => 'web']);
        SsoProviderFactory::new()->createOne([
            'name' => 'google',
            'type' => 'oauth',
            'is_active' => true,
            'domain_whitelist' => ['gestore.it'],
            'role_mapping' => ['altro-dominio.it' => 'admin'],
        ]);

        app(SetDefaultRolesBySocialiteUserAction::class)->execute('google', $user, $getMockUser('utente@gestore.it'));

        Assert::assertTrue($user->hasRole('user'));
        Assert::assertFalse($user->hasRole('admin'));
    })->group('ISSUE-121-SSO-TABLE-5');

    test('la tabella vince sulla config legacy email_domains', function () use ($getMockUser): void {
        $user = UserFactory::new()->createOne();
        RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
        RoleFactory::new()->createOne(['name' => 'admin', 'guard_name' => 'web']);
        // Legacy popolata da un host: darebbe admin. La mappa del gestore deve vincere.
        Config::set('services.google.email_domains.first_party.tld', '@gestore.it');
        Config::set('services.google.email_domains.first_party.role_names_search', ['admin']);
        SsoProviderFactory::new()->createOne([
            'name' => 'google',
            'type' => 'oauth',
            'is_active' => true,
            'domain_whitelist' => ['gestore.it'],
            'role_mapping' => ['gestore.it' => 'user'],
        ]);

        app(SetDefaultRolesBySocialiteUserAction::class)->execute('google', $user, $getMockUser('utente@gestore.it'));

        Assert::assertTrue($user->hasRole('user'));
        Assert::assertFalse($user->hasRole('admin'));
    })->group('ISSUE-121-SSO-TABLE-6');

    test('dominio fuori whitelist esplicita: nessun ruolo, nemmeno il minimo', function () use ($getMockUser): void {
        $user = UserFactory::new()->createOne();
        RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
        Config::set('socialite.default_role', 'user');
        SsoProviderFactory::new()->createOne([
            'name' => 'google',
            'type' => 'oauth',
            'is_active' => true,
            'domain_whitelist' => ['gestore.it'],
            'role_mapping' => ['gestore.it' => 'user'],
        ]);

        app(SetDefaultRolesBySocialiteUserAction::class)->execute('google', $user, $getMockUser('utente@esterno.example'));

        Assert::assertSame(0, $user->roles()->count());
    })->group('ISSUE-121-SSO-TABLE-7');

    test('la categoria type non aggancia il provider di un altro gestore', function () use ($getMockUser): void {
        $user = UserFactory::new()->createOne();
        RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
        RoleFactory::new()->createOne(['name' => 'admin', 'guard_name' => 'web']);
        Config::set('socialite.default_role', 'user');
        SsoProviderFactory::new()->createOne([
            'name' => 'google',
            'type' => 'oauth',
            'is_active' => true,
            'domain_whitelist' => ['gestore.it'],
            'role_mapping' => ['gestore.it' => 'admin'],
        ]);

        // Callback arrivato come categoria, non come nome: whitelist e mappa altrui
        // non si applicano, resta al massimo il ruolo minimo.
        $domains = app(GetDomainAllowListAction::class)->execute('oauth');
        app(SetDefaultRolesBySocialiteUserAction::class)->execute('oauth', $user, $getMockUser('utente@gestore.it'));

        Assert::assertNotContains('gestore.it', $domains);
        Assert::assertFalse($user->hasRole('admin'));
    })->group('ISSUE-121-SSO-TABLE-8');

    // --- Secondo giro #121: bypass/segregazione chiudibili senza IdP reale ---

    test('email malformata uguale a una voce di allowlist non passa il cancello ne riceve ruoli', function () use ($getMockUser): void {
        $user = UserFactory::new()->createOne();
        RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
        Config::set('socialite.domain_allowlist', ['gestore.it']);
        Config::set('socialite.default_role', 'user');

        // Senza @, afterLast('@') restituiva l'intera stringa: match pieno.
        Assert::assertFalse(app(IsUserAllowedAction::class)->execute($getMockUser('gestore.it'), 'google'));
        Assert::assertFalse(app(IsUserAllowedAction::class)->execute($getMockUser('@gestore.it'), 'google'));
        Assert::assertFalse(app(IsUserAllowedAction::class)->execute($getMockUser('a b@gestore.it'), 'google'));

        app(SetDefaultRolesBySocialiteUserAction::class)->execute('google', $user, $getMockUser('gestore.it'));
        Assert::assertSame(0, $user->roles()->count());
    })->group('ISSUE-121-SSO-TABLE-9');

    test('normalizzazione unica: maiuscole, spazi, @ iniziale e punto finale decidono uguale ovunque', function () use ($getMockUser): void {
        Config::set('socialite.domain_allowlist', [' @Gestore.IT. ']);
        SsoProviderFactory::new()->createOne([
            'name' => 'google-test',
            'type' => 'oauth',
            'is_active' => true,
            'domain_whitelist' => [' Altro.IT '],
            'role_mapping' => ['altro.it' => 'user'],
        ]);

        $domains = app(GetDomainAllowListAction::class)->execute('google-test');
        Assert::assertContains('gestore.it', $domains);
        Assert::assertContains('altro.it', $domains);
        Assert::assertTrue(app(IsUserAllowedAction::class)->execute($getMockUser('utente@GESTORE.it.'), 'google-test'));
        Assert::assertTrue(app(IsUserAllowedAction::class)->execute($getMockUser('utente@altro.it'), 'google-test'));
        Assert::assertFalse(app(IsUserAllowedAction::class)->execute($getMockUser('utente@sottodominio.gestore.it'), 'google-test'));

        // Anche la config come stringa singola passa dalla normalizzazione.
        Config::set('socialite.domain_allowlist', 'Gestore.IT');
        Assert::assertSame(['gestore.it'], app(GetDomainAllowListAction::class)->execute('provider-senza-riga'));
    })->group('ISSUE-121-SSO-TABLE-10');

    test('allowlist vuota: contratto storico aperto, fail-closed solo con require_domain_allowlist', function () use ($getMockUser): void {
        $user = UserFactory::new()->createOne();
        RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
        Config::set('socialite.domain_allowlist', []);
        Config::set('socialite.default_role', 'user');

        Config::set('socialite.require_domain_allowlist', false);
        Assert::assertTrue(app(IsUserAllowedAction::class)->execute($getMockUser('utente@qualsiasi.example'), 'google'));

        Config::set('socialite.require_domain_allowlist', true);
        Assert::assertFalse(app(IsUserAllowedAction::class)->execute($getMockUser('utente@qualsiasi.example'), 'google'));
        app(SetDefaultRolesBySocialiteUserAction::class)->execute('google', $user, $getMockUser('utente@qualsiasi.example'));
        Assert::assertSame(0, $user->roles()->count());

        // Con una whitelist valorizzata il fail-closed non blocca chi e' dentro.
        SsoProviderFactory::new()->createOne([
            'name' => 'google',
            'type' => 'oauth',
            'is_active' => true,
            'domain_whitelist' => ['gestore.it'],
            'role_mapping' => ['gestore.it' => 'user'],
        ]);
        Assert::assertTrue(app(IsUserAllowedAction::class)->execute($getMockUser('utente@gestore.it'), 'google'));
    })->group('ISSUE-121-SSO-TABLE-11');

    test('gruppi IdP mappati vincono sul dominio, gruppi simili o non mappati no', function (): void {
        // Utente Socialite vero, non mock del contratto: getRaw() sta su
        // AbstractUser, un mock del contratto non lo dichiara e
        // method_exists() in produzione (correttamente) lo salterebbe.
        $mockWithGroups = static function (string $email, array $raw): SocialiteUserContract {
            $oauthUser = new User;
            $oauthUser->setRaw($raw);
            $oauthUser->map(['id' => uniqid(), 'name' => 'Test User', 'email' => $email]);

            return $oauthUser;
        };
        RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
        RoleFactory::new()->createOne(['name' => 'admin', 'guard_name' => 'web']);
        RoleFactory::new()->createOne(['name' => 'operator', 'guard_name' => 'web']);
        Config::set('socialite.default_role', 'user');
        SsoProviderFactory::new()->createOne([
            'name' => 'google',
            'type' => 'oidc',
            'is_active' => true,
            'domain_whitelist' => ['gestore.it'],
            'role_mapping' => ['gestore.it' => 'user', 'gruppo-operatori' => 'operator', 'gruppo-admin' => 'admin'],
        ]);

        $mapped = UserFactory::new()->createOne();
        app(SetDefaultRolesBySocialiteUserAction::class)->execute(
            'google',
            $mapped,
            $mockWithGroups('utente@gestore.it', ['groups' => ['gruppo-operatori']])
        );
        Assert::assertTrue($mapped->hasRole('operator'));
        Assert::assertFalse($mapped->hasRole('admin'));

        // Namespace Auth0 e gruppo simile: nessun allargamento, resta il dominio.
        $similar = UserFactory::new()->createOne();
        app(SetDefaultRolesBySocialiteUserAction::class)->execute(
            'google',
            $similar,
            $mockWithGroups('utente@gestore.it', ['https://gestore.example/groups' => ['gruppo-admin-extra']])
        );
        Assert::assertTrue($similar->hasRole('user'));
        Assert::assertFalse($similar->hasRole('admin'));
    })->group('ISSUE-121-SSO-TABLE-12');

    test('whitelist esplicita * ammette ogni dominio, sottodominio no', function () use ($getMockUser): void {
        SsoProviderFactory::new()->createOne([
            'name' => 'google-test',
            'type' => 'oauth',
            'is_active' => true,
            'domain_whitelist' => ['*'],
            'role_mapping' => ['default' => 'user'],
        ]);

        Assert::assertTrue(app(IsUserAllowedAction::class)->execute($getMockUser('utente@qualsiasi.example'), 'google-test'));
        Assert::assertFalse(app(IsUserAllowedAction::class)->execute($getMockUser('senza-chiocciola'), 'google-test'));
    })->group('ISSUE-121-SSO-TABLE-13');

    test('form canonico e migrazione di armonizzazione: secret cifrato non tagliato a 255, name unico validato', function (): void {
        // Statico: lo schema Filament richiede un contesto Livewire per
        // essere istanziato fuori da una pagina; qui si fissa il contratto.
        $form = (string) file_get_contents(__DIR__.'/../../../../app/Filament/Clusters/Socialite/Resources/SsoProviderResource/Schemas/SsoProviderForm.php');
        Assert::assertStringContainsString('->unique(ignoreRecord: true)', $form);
        Assert::assertStringContainsString('->maxLength(4096)', $form);

        $migration = (string) file_get_contents(__DIR__.'/../../../../database/migrations/2026_12_16_000001_harmonize_sso_providers_table.php');
        Assert::assertStringContainsString("'client_secret', 'metadata_url', 'scopes'", $migration);
        Assert::assertStringContainsString('->text($column)->nullable()->change()', $migration);
        Assert::assertStringNotContainsString('dropColumn', $migration);
        Assert::assertStringNotContainsString('dropIfExists', $migration);
    })->group('ISSUE-121-SSO-TABLE-14');

    test('D18: la config legacy email_domains da sola non assegna ruoli, vale il minimo', function () use ($getMockUser): void {
        $user = UserFactory::new()->createOne();
        RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
        RoleFactory::new()->createOne(['name' => 'admin', 'guard_name' => 'web']);
        Config::set('socialite.default_role', 'user');
        // Nessuna riga sso_providers: solo la chiave legacy popolata da un host.
        Config::set('services.google.email_domains.first_party.tld', '@gestore.it');
        Config::set('services.google.email_domains.first_party.role_names_search', ['admin']);

        app(SetDefaultRolesBySocialiteUserAction::class)->execute('google', $user, $getMockUser('utente@gestore.it'));

        Assert::assertTrue($user->hasRole('user'));
        Assert::assertFalse($user->hasRole('admin'));
    })->group('ISSUE-121-SSO-TABLE-15');
});
