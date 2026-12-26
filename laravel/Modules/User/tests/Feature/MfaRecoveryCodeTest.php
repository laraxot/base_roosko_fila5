<?php

declare(strict_types=1);

use Filament\Auth\MultiFactor\App\AppAuthentication;
use Illuminate\Support\Facades\Hash;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Tests\TestCase;

/*
 * «Accesso con codice di recupero riuscito» (REQ-02 gara Viveracqua, laraxot/module_quaeris_fila5#117).
 *
 * Il login del pannello accetta, al posto del codice dell'app, un codice di recupero: `verifyRecoveryCode()` lo
 * confronta con gli hash salvati (blocco + transazione sul database) e lo CONSUMA. Qui si prova sul database vero,
 * con `DatabaseTransactions` del TestCase di User. Scritto, non eseguito: Pest e' bloccato su questa macchina.
 */

uses(TestCase::class);

test('un codice di recupero valido e\' accettato una volta sola', function (): void {
    $provider = AppAuthentication::make()->recoverable();
    $user = UserFactory::new()->createOne(['email' => 'recovery.'.uniqid().'@example.com']);
    $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
    $provider->saveRecoveryCodes($user, ['codice-di-prova-uno', 'codice-di-prova-due']);

    expect($provider->verifyRecoveryCode('codice-di-prova-uno', $user))->toBeTrue();

    // Consumato: lo stesso codice non vale due volte, l'altro resta valido.
    $user->refresh();
    expect($provider->verifyRecoveryCode('codice-di-prova-uno', $user))->toBeFalse()
        ->and($provider->verifyRecoveryCode('codice-di-prova-due', $user))->toBeTrue();
});

test('un codice di recupero sbagliato e\' rifiutato e non consuma quelli buoni', function (): void {
    $provider = AppAuthentication::make()->recoverable();
    $user = UserFactory::new()->createOne(['email' => 'recovery.'.uniqid().'@example.com']);
    $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
    $provider->saveRecoveryCodes($user, ['codice-di-prova-uno']);

    expect($provider->verifyRecoveryCode('codice-inventato', $user))->toBeFalse();

    $user->refresh();
    $stored = $user->getAppAuthenticationRecoveryCodes();
    expect($stored)->toBeArray()->toHaveCount(1)
        // Salvati come hash, mai in chiaro.
        ->and(Hash::check('codice-di-prova-uno', (string) ($stored[0] ?? '')))->toBeTrue();
});
