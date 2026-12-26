<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Livewire\Livewire;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Datas\PasswordData;
use Modules\User\Filament\Pages\Auth\EditProfile;
use Modules\User\Tests\TestCase;

/*
 * Story User 0179: la pagina profilo separa i dati di accesso dalla verifica in due passaggi,
 * dice che e' facoltativa, e l'aiuto della password e' tradotto.
 */

uses(TestCase::class);

test('l\'aiuto della password e\' in italiano e non ripete le regole', function (): void {
    app()->setLocale('it');

    expect((new PasswordData(min: 12))->getHelperText())
        ->toBe('Almeno 12 caratteri, con una lettera maiuscola e una minuscola, un numero, un carattere speciale. Non deve risultare compromessa in fughe di dati note.')
        ->and((new PasswordData(mixedCase: false, numbers: false, symbols: false, uncompromised: false))->getHelperText())
        ->toBe('Almeno 8 caratteri, con una lettera.')
        ->and((new PasswordData(mixedCase: false, letters: false, numbers: false, symbols: false, uncompromised: false))->getHelperText())
        ->toBe('Almeno 8 caratteri.');
});

test('il profilo ha la scheda account e la scheda della verifica in due passaggi', function (): void {
    app()->setLocale('it');
    Filament::setCurrentPanel(Filament::getPanel('user::admin'));
    $this->actingAs(UserFactory::new()->createOne(['email' => 'profilo.'.uniqid().'@example.com']));

    Livewire::test(EditProfile::class)
        ->assertSeeInOrder([
            'Account',
            'Nome, email e password con cui entri.',
            'Verifica in due passaggi',
            'App di autenticazione',
            'Non attiva',
            'Attiva con l\'app',
        ]);
});
