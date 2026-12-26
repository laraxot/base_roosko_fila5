<?php

declare(strict_types=1);

use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Facades\Filament;
use Filament\Panel;
use Livewire\Livewire;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Filament\Pages\MyProfilePage;
use Modules\User\Tests\TestCase;
use Webmozart\Assert\Assert;

/*
 * Il pannello `admin` non ha la pagina profilo standard di Filament: la gestione dell'account e' `MyProfilePage`.
 * Con l'MFA facoltativa del dominio (ADR Xot 0047, story User 0177) e' da qui che ciascuno attiva o meno l'app di
 * autenticazione: la pagina deve mostrare la sezione e l'azione per attivarla, senza imporre nulla.
 *
 * @see Modules/User/docs/stories/0239-enrollment-2fa-amministratore.story.md
 */

uses(TestCase::class);

test('dal profilo l\'utente vede l\'app di autenticazione e puo\' attivarla', function (): void {
    app()->setLocale('it');
    $panel = Filament::getPanel('admin');
    Assert::isInstanceOf($panel, Panel::class);
    Filament::setCurrentPanel($panel);
    $this->actingAs(UserFactory::new()->createOne(['email' => 'profilo-mfa.'.uniqid().'@example.com']));

    expect($panel->hasMultiFactorAuthentication())->toBeTrue();

    Livewire::test(MyProfilePage::class)
        ->assertSuccessful()
        ->assertSeeInOrder([
            'Autenticazione a due fattori (2FA)',
            (string) __('filament-panels::auth/multi-factor/app/provider.management_schema.actions.label'),
            (string) __('filament-panels::auth/multi-factor/app/provider.management_schema.actions.messages.disabled'),
            (string) __('filament-panels::auth/multi-factor/app/actions/set-up.label'),
        ]);
});

test('un utente nuovo non ha l\'app di autenticazione attiva: la scelta resta sua', function (): void {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $user = UserFactory::new()->createOne(['email' => 'profilo-mfa.'.uniqid().'@example.com']);
    $this->actingAs($user);

    $provider = collect(Filament::getMultiFactorAuthenticationProviders())->first();
    Assert::isInstanceOf($provider, AppAuthentication::class);

    expect($provider->isEnabled($user))->toBeFalse();
});
