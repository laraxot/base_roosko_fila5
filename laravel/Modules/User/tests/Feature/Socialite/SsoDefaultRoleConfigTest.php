<?php

declare(strict_types=1);

use Modules\User\Tests\TestCase;

/*
 * module_quaeris_fila5#121 (REQ-03): «un ruolo di difetto esplicito quando `role_mapping` non copre
 * il gruppo dell'utente».
 *
 * Il ruolo minimo c'era nel codice e non era configurabile da nessuna parte.
 * `SetDefaultRolesBySocialiteUserAction` leggeva
 * `config('user.default_sso_role', config('permission.default_sso_role', 'user'))`, e **nessuna delle
 * due chiavi puo' esistere in questo progetto**: con `XotBaseServiceProvider::registerConfig()`
 * (Modules/Xot/app/Providers/XotBaseServiceProvider.php:180-196) il namespace `user.` e'
 * `user.<nome del file in Modules/User/config>.<chiave>`, quindi `user.default_sso_role`
 * pretenderebbe un file `Modules/User/config/default_sso_role.php`, che non esiste; e
 * `config/permission.php` e' quello di spatie, dove quella chiave non c'e'. Il ripiego era quindi
 * sempre la stringa `'user'` scritta nel terzo argomento.
 *
 * Non e' un dettaglio di stile: senza nessun ruolo un utente SSO non entra in nessun pannello
 * (`BaseUser::canAccessPanel()`), quindi il nome di quel ruolo decide se l'SSO funziona. Un valore
 * che decide questo deve stare in un file, dove si vede e si cambia.
 */

uses(TestCase::class);

test('il ruolo minimo SSO si legge da una chiave di configurazione che esiste davvero', function (): void {
    $role = config('socialite.default_role');

    expect($role)->toBeString()
        ->and($role)->not->toBe('');
});

test('le due chiavi lette prima non risolvono: era per questo che il ruolo minimo non si poteva cambiare', function (): void {
    // Se un giorno una delle due dovesse esistere, questo test lo fa notare invece di lasciare
    // tornare in silenzio una lettura che non puo' funzionare.
    expect(config('user.default_sso_role'))->toBeNull()
        ->and(config('permission.default_sso_role'))->toBeNull();
});

test('il file di progetto dichiara il ruolo minimo accanto alle altre due chiavi dello stesso flusso', function (): void {
    /** @var array<string, mixed> $config */
    $config = require base_path('config/socialite.php');

    // `registration` e `domain_allowlist` le leggono IsRegistrationEnabledAction e
    // GetDomainAllowListAction nello stesso namespace: il ruolo minimo sta con loro, non altrove.
    expect($config)->toHaveKeys(['registration', 'domain_allowlist', 'default_role']);
});
