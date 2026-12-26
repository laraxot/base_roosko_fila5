<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Panel;
use Illuminate\Validation\Rules\Password;
use Modules\User\Filament\Pages\Auth\EditProfile;
use Modules\User\Tests\TestCase;
use Webmozart\Assert\Assert;

/*
 * module_quaeris_fila5#118: l'MFA e' obbligatoria su tutti i pannelli, ma nessun pannello aveva
 * la pagina profilo, che in Filament 5 e' dove si attiva il secondo fattore, si rigenerano i
 * codici di recupero e si cambia telefono.
 */

uses(TestCase::class);

function profilePanel(string $id): Panel
{
    $panel = Filament::getPanel($id);
    Assert::isInstanceOf($panel, Panel::class);

    return $panel;
}

test('il pannello del gestore ha la pagina profilo, quella del modulo User', function (string $panelId): void {
    $panel = profilePanel($panelId);

    expect($panel->hasProfile())->toBeTrue()
        ->and($panel->getProfilePage())->toBe(EditProfile::class)
        ->and($panel->isProfilePageSimple())->toBeFalse();
})->with(['quaeris::admin', 'user::admin']);

test('il profilo ha la sezione MFA quando il pannello ha l\'MFA', function (): void {
    $panel = profilePanel('quaeris::admin');

    // La sezione la aggiunge Filament (`EditProfile::content()`) solo se il pannello ha dei
    // provider MFA: e' la condizione che rende la pagina il posto dove gestirli.
    expect($panel->getMultiFactorAuthenticationProviders())->not->toBeEmpty()
        ->and($panel->isMultiFactorAuthenticationRequired())->toBeTrue();
});

test('una password scelta dal profilo chiude l\'OTP', function (): void {
    $page = new EditProfile;
    $mutate = new ReflectionMethod($page, 'mutateFormDataBeforeSave');

    expect($mutate->invoke($page, ['name' => 'Ada', 'password' => 'Una-Password-Nuova-1!']))
        ->toMatchArray(['is_otp' => false, 'otp_expires_at' => null]);
});

test('salvare il profilo senza password non tocca lo stato dell\'OTP', function (): void {
    $page = new EditProfile;
    $mutate = new ReflectionMethod($page, 'mutateFormDataBeforeSave');

    expect($mutate->invoke($page, ['name' => 'Ada', 'password' => null]))
        ->not->toHaveKey('is_otp')
        ->not->toHaveKey('otp_expires_at');
});

test('la password del profilo segue la regola delle password del progetto', function (): void {
    Filament::setCurrentPanel(profilePanel('quaeris::admin'));
    $page = new EditProfile;
    $component = (new ReflectionMethod($page, 'getPasswordFormComponent'))->invoke($page);

    expect($component)->toBeInstanceOf(TextInput::class);
    assert($component instanceof TextInput);

    $rules = collect($component->getValidationRules())
        ->filter(fn (mixed $rule): bool => $rule instanceof Password);

    expect($rules)->not->toBeEmpty();
});
