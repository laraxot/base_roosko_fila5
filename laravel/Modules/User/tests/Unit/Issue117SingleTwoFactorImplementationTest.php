<?php

declare(strict_types=1);

use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Modules\User\Models\User;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

/*
 * Un solo impianto 2FA (#117): quello nativo di Filament 5.
 *
 * Le due interfacce residue dell'impianto Jetstream/Fortify mai installato
 * (`TwoFactorAuthenticatableContract`, `TwoFactorAuthenticationProvider`) sono state
 * rimosse perche' nessuna classe le implementava: questo test tiene la rimozione e
 * verifica che il modello utente poggi sui contratti Filament dell'impianto attivo
 * (`HasAppAuthentication` + recovery), non sui residui.
 */
it('implements the Filament app-authentication contracts', function (): void {
    expect((new ReflectionClass(User::class))->isSubclassOf(HasAppAuthentication::class))->toBeTrue()
        ->and((new ReflectionClass(User::class))->isSubclassOf(HasAppAuthenticationRecovery::class))->toBeTrue();
});

it('does not resurrect the dead Fortify-era two-factor contracts', function (): void {
    expect(interface_exists('Modules\\User\\Contracts\\TwoFactorAuthenticatableContract', false))->toBeFalse()
        ->and(interface_exists('Modules\\User\\Contracts\\TwoFactorAuthenticationProvider', false))->toBeFalse();
});
