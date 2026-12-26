<?php

declare(strict_types=1);

use Modules\User\Models\SsoProvider;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

/**
 * Contratto puro di SsoProvider (module_quaeris_fila5#84, REQ-03).
 *
 * isAllowedDomain() e mapRoles() sono metodi del modello senza query: qui si fissano
 * le due forme di whitelist (lista e KeyValue) e la mappa ruoli esatta. Il consumo nel
 * callback Socialite e' coperto dai test Feature esistenti (SetDefaultRoles..., #121).
 */
/** @param array<string, mixed> $attributes */
function issue84SsoProvider(array $attributes): SsoProvider
{
    $provider = new SsoProvider;
    $provider->forceFill($attributes);

    return $provider;
}

test('whitelist vuota ammette qualsiasi dominio', function (): void {
    $provider = issue84SsoProvider(['domain_whitelist' => null]);

    expect($provider->isAllowedDomain('utente@qualsiasi.it'))->toBeTrue();
});

test('lista di domini: confronto esatto, case-insensitive', function (): void {
    $provider = issue84SsoProvider(['domain_whitelist' => ['Gestore.it']]);

    expect($provider->isAllowedDomain('mario@gestore.it'))->toBeTrue()
        ->and($provider->isAllowedDomain('mario@altro.it'))->toBeFalse()
        ->and($provider->isAllowedDomain('mario@sottodominio.gestore.it'))->toBeFalse();
});

test('forma KeyValue dominio => valore: la chiave e\' il dominio ammesso', function (): void {
    $provider = issue84SsoProvider(['domain_whitelist' => ['gestore.it' => '1']]);

    expect($provider->isAllowedDomain('a@gestore.it'))->toBeTrue()
        ->and($provider->isAllowedDomain('a@altro.it'))->toBeFalse();
});

test('email senza chiocciola non e\' ammessa quando la whitelist e\' valorizzata', function (): void {
    $provider = issue84SsoProvider(['domain_whitelist' => ['gestore.it']]);

    expect($provider->isAllowedDomain('non-una-email'))->toBeFalse();
});

test('mapRoles: solo corrispondenze esatte, mai ruoli simili', function (): void {
    $provider = issue84SsoProvider([
        'role_mapping' => ['gruppo-operatore' => 'quaeris::operator', 'gruppo-admin' => 'super-admin'],
    ]);

    expect($provider->mapRoles(['gruppo-operatore']))->toBe(['quaeris::operator'])
        ->and($provider->mapRoles(['gruppo']))->toBe([])
        ->and($provider->mapRoles([]))->toBe([]);
});

test('mapRoles senza mapping restituisce lista vuota', function (): void {
    $provider = issue84SsoProvider(['role_mapping' => null]);

    expect($provider->mapRoles(['qualsiasi']))->toBe([]);
});
