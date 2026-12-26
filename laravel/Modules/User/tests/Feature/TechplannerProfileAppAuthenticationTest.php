<?php

declare(strict_types=1);

use Filament\Actions\Testing\TestAction;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Facades\Filament;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Filament\Pages\Auth\EditProfile;
use Modules\User\Models\User;
use Modules\User\Tests\TestCase;
use PragmaRX\Google2FA\Google2FA;
use Webmozart\Assert\Assert;

/*
 * `/techplanner/admin/profile`: «App di autenticazione: Disabilitato» e' lo stato di chi non ha ancora un segreto
 * salvato, non un'impostazione del dominio (che e' `optional`, ADR Xot 0047). Passa ad «Abilitato» solo dal profilo:
 * «Configurazione» → QR → codice a 6 cifre dell'app + password attuale → codici di recupero.
 * Il segreto lo genera il telefono dell'utente: il server non puo' (e per la story 0177 non deve) attivarla al suo posto.
 * Qui si percorre il flusso intero con un utente di prova, al posto del browser.
 *
 * @see Modules/User/docs/stories/0239-enrollment-2fa-amministratore.story.md
 */

uses(TestCase::class);

const TECHPLANNER_PROFILE_PASSWORD = 'password123';

/** Pannello e utente di prova, con la password che la factory assegna. */
function techplannerProfileUser(TestCase $test): User
{
    app()->setLocale('it');
    $panel = Filament::getPanel('techplanner::admin');
    Filament::setCurrentPanel($panel);

    $user = UserFactory::new()->createOne(['email' => 'profilo-tp.'.uniqid().'@example.com']);
    Assert::isInstanceOf($user, User::class);
    $test->actingAs($user);

    return $user;
}

/**
 * Il segreto che l'azione di configurazione ha mostrato nel QR: sta, cifrato, negli argomenti dell'azione montata.
 *
 * @param  Testable<EditProfile>  $profilo
 */
function techplannerProfileSecret(Testable $profilo): string
{
    $encrypted = $profilo->get('mountedActions.0.arguments.encrypted');
    Assert::string($encrypted, 'Nessuna azione montata: «Configurazione» non si e\' aperta.');
    $arguments = decrypt($encrypted);
    Assert::isArray($arguments);
    Assert::string($arguments['secret'] ?? null);

    return $arguments['secret'];
}

test('il profilo techplanner dice che la verifica e\' facoltativa e che l\'app non e\' attiva', function (): void {
    techplannerProfileUser($this);

    // Le etichette dell'app di autenticazione sono di Filament e il progetto le ritraduce: si leggono dalle chiavi.
    Livewire::test(EditProfile::class)
        ->assertSuccessful()
        ->assertSeeInOrder([
            'Verifica in due passaggi',
            'Facoltativa',
            (string) __('filament-panels::auth/multi-factor/app/provider.management_schema.actions.label'),
            (string) __('filament-panels::auth/multi-factor/app/provider.management_schema.actions.messages.disabled'),
            (string) __('filament-panels::auth/multi-factor/app/actions/set-up.label'),
        ]);
});

test('dal profilo techplanner l\'utente attiva l\'app con il codice del telefono e la password', function (): void {
    $user = techplannerProfileUser($this);
    $configurazione = TestAction::make('setUpAppAuthentication')->schemaComponent('app', schema: 'content');

    $profilo = Livewire::test(EditProfile::class)->mountAction($configurazione);
    $secret = techplannerProfileSecret($profilo);

    $profilo
        ->setActionData(['code' => (new Google2FA)->getCurrentOtp($secret), 'password' => TECHPLANNER_PROFILE_PASSWORD])
        ->callMountedAction()
        ->assertHasNoActionErrors();

    $provider = AppAuthentication::make()->recoverable();
    $user->refresh();

    expect($provider->isEnabled($user))->toBeTrue()
        ->and($user->getAppAuthenticationSecret())->toBe($secret)
        ->and($provider->getRecoveryCodes($user))->toHaveCount(8);
});

test('con la password sbagliata l\'app resta disabilitata', function (): void {
    $user = techplannerProfileUser($this);
    $configurazione = TestAction::make('setUpAppAuthentication')->schemaComponent('app', schema: 'content');

    $profilo = Livewire::test(EditProfile::class)->mountAction($configurazione);
    $secret = techplannerProfileSecret($profilo);

    $profilo
        ->setActionData(['code' => (new Google2FA)->getCurrentOtp($secret), 'password' => 'non-e-questa'])
        ->callMountedAction()
        ->assertHasActionErrors(['password']);

    expect(AppAuthentication::make()->isEnabled($user->refresh()))->toBeFalse();
});
