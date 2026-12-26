<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Livewire\Livewire;
use Modules\User\Actions\Auth\EnableAppAuthenticationAction;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Filament\Pages\Auth\EditProfile;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

/*
 * Lo stato dell'app di autenticazione e' PER UTENTE: «Non attiva» finche' non ha un segreto salvato, poi «Attiva».
 * Il flusso di attivazione e lo stato iniziale li copre `TechplannerProfileAppAuthenticationTest`; qui la pagina dopo
 * l'attivazione: badge cambiato, pulsante di attivazione nascosto, descrizione di chi l'ha gia' configurata.
 *
 * @see Modules/Xot/docs/adr/0047-mfa-mode-per-domain.md
 */
test('chi ha attivato l\'app la vede attiva e non gli viene riproposto il pulsante di attivazione', function (): void {
    app()->setLocale('it');
    Filament::setCurrentPanel(Filament::getPanel('techplanner::admin'));
    $user = UserFactory::new()->createOne(['email' => 'profilo-stato.'.uniqid().'@example.com']);
    app(EnableAppAuthenticationAction::class)->execute($user);
    $this->actingAs($user->refresh());

    Livewire::test(EditProfile::class)
        ->assertSuccessful()
        ->assertSeeInOrder([
            (string) __('filament-panels::auth/multi-factor/app/provider.management_schema.actions.label'),
            (string) __('filament-panels::auth/multi-factor/app/provider.management_schema.actions.messages.enabled'),
        ])
        ->assertSee('Hai già configurato l\'app di autenticazione')
        ->assertDontSee((string) __('filament-panels::auth/multi-factor/app/provider.management_schema.actions.messages.disabled'))
        ->assertDontSee((string) __('filament-panels::auth/multi-factor/app/actions/set-up.label'));
})->group('USER-PROFILE-APP-AUTH-STATE-INV-1');
