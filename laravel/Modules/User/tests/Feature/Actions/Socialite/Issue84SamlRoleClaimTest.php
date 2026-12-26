<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Config;
use Laravel\Socialite\Two\User;
use Modules\User\Actions\Socialite\SetDefaultRolesBySocialiteUserAction;
use Modules\User\Database\Factories\RoleFactory;
use Modules\User\Database\Factories\SsoProviderFactory;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

/*
 * Issue #84 (REQ-03, SSO SAML): i gruppi che Microsoft Entra ID emette nel claim `role`
 * passano per `role_mapping` come quelli del claim `groups`.
 *
 * Il claim SAML dei ruoli di Entra ID e ADFS e'
 * `http://schemas.microsoft.com/ws/2008/06/identity/claims/role` — singolare — ed e' dove
 * finiscono i gruppi quando il gestore spunta «Emit groups as role claims» nella
 * configurazione SSO dell'applicazione (SAML token claims reference, Microsoft Learn).
 * `SetDefaultRolesBySocialiteUserAction::groupClaims()` confrontava l'ultimo segmento della
 * chiave solo con `groups` e `roles`, quindi con quella configurazione i gruppi non venivano
 * letti affatto: `role_mapping` non veniva mai interrogato e ogni utente del dominio ricadeva
 * sulla mappa per dominio o sul ruolo minimo. E' lo stesso difetto che #121 aveva chiuso per
 * la tabella, su un claim diverso.
 *
 * Non eseguire senza DB di test usa-e-getta (regola di progetto).
 */

uses(TestCase::class);

describe('Issue84 claim SAML dei ruoli', function (): void {
    $utenteConClaim = static function (string $email, array $raw): User {
        // Utente Socialite vero e non mock del contratto: `getRaw()` sta su AbstractUser,
        // un mock del contratto non lo dichiara e `method_exists()` lo salterebbe.
        $oauthUser = new User;
        $oauthUser->setRaw($raw);
        $oauthUser->map(['id' => uniqid(), 'name' => 'Test User', 'email' => $email]);

        return $oauthUser;
    };

    beforeEach(function (): void {
        Config::set('socialite.domain_allowlist', []);
        Config::set('socialite.require_domain_allowlist', false);
        Config::set('socialite.default_role', 'user');

        RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
        RoleFactory::new()->createOne(['name' => 'operator', 'guard_name' => 'web']);
        RoleFactory::new()->createOne(['name' => 'admin', 'guard_name' => 'web']);

        SsoProviderFactory::new()->createOne([
            'name' => 'microsoft',
            // `display_name` e' NOT NULL senza default nella migrazione di creazione:
            // valorizzato qui invece di affidarsi alla modalita' non stretta del database.
            'display_name' => 'Entra ID del gestore',
            'type' => 'saml',
            'is_active' => true,
            'domain_whitelist' => ['gestore.it'],
            'role_mapping' => [
                'gestore.it' => 'user',
                'gruppo-operatori' => 'operator',
                'gruppo-admin' => 'admin',
            ],
        ]);
    });

    test('il claim role di Entra ID porta i gruppi a role_mapping come il claim groups', function () use ($utenteConClaim): void {
        $utente = UserFactory::new()->createOne();

        app(SetDefaultRolesBySocialiteUserAction::class)->execute(
            'microsoft',
            $utente,
            $utenteConClaim('utente@gestore.it', [
                'http://schemas.microsoft.com/ws/2008/06/identity/claims/role' => ['gruppo-operatori'],
            ])
        );

        // Rosso prima del fix #84: nessun gruppo letto, quindi la mappa per dominio
        // (`gestore.it` => `user`) e l'utente restava `user` invece di `operator`.
        Assert::assertTrue($utente->hasRole('operator'), 'il gruppo nel claim role deve vincere sulla mappa per dominio');
        Assert::assertFalse($utente->hasRole('user'));
        Assert::assertFalse($utente->hasRole('admin'));
    })->group('ISSUE-84-SAML-ROLE-CLAIM-1');

    test('un gruppo non mappato nel claim role non allarga: resta la mappa per dominio', function () use ($utenteConClaim): void {
        $utente = UserFactory::new()->createOne();

        app(SetDefaultRolesBySocialiteUserAction::class)->execute(
            'microsoft',
            $utente,
            $utenteConClaim('utente@gestore.it', [
                'http://schemas.microsoft.com/ws/2008/06/identity/claims/role' => ['gruppo-admin-extra'],
            ])
        );

        Assert::assertTrue($utente->hasRole('user'), 'gruppo simile ma non mappato: nessun ruolo di gruppo, mai zero ruoli');
        Assert::assertFalse($utente->hasRole('admin'), 'il confronto resta esatto: `gruppo-admin-extra` non eredita da `gruppo-admin`');
    })->group('ISSUE-84-SAML-ROLE-CLAIM-2');

    test('l indicatore di overage dei gruppi non diventa un nome di gruppo', function () use ($utenteConClaim): void {
        $utente = UserFactory::new()->createOne();

        // Oltre il tetto dei gruppi Entra ID non emette `groups` e manda al suo posto
        // `http://schemas.microsoft.com/claims/groups.link` con dentro un URL di Graph:
        // l'ultimo segmento (`groups.link`) non e' un nome di claim di gruppo, quindi
        // l'URL non entra mai in `role_mapping`.
        app(SetDefaultRolesBySocialiteUserAction::class)->execute(
            'microsoft',
            $utente,
            $utenteConClaim('utente@gestore.it', [
                'http://schemas.microsoft.com/claims/groups.link' => 'https://graph.windows.net/tenant/users/id/getMemberObjects',
            ])
        );

        Assert::assertTrue($utente->hasRole('user'), 'gruppi incompleti: si ricade sulla mappa per dominio, non su zero ruoli');
        Assert::assertFalse($utente->hasRole('operator'));
        Assert::assertFalse($utente->hasRole('admin'));
    })->group('ISSUE-84-SAML-ROLE-CLAIM-3');
});
