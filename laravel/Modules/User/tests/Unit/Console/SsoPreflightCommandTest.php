<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Artisan;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

/*
 * module_quaeris_fila5#122: `user:sso-preflight` dice se un provider e' pronto per la prova end-to-end con un tenant di prova.
 * Non fa login, non scrive, non stampa i valori delle credenziali.
 */

test('an unknown provider is refused and the allowed ones are listed', function (): void {
    $exit = Artisan::call('user:sso-preflight', ['provider' => 'facebook']);

    expect($exit)->toBe(1)
        ->and(Artisan::output())->toContain('non ammesso')
        ->and(Artisan::output())->toContain('microsoft');
});

test('missing settings are named and the preflight fails', function (): void {
    config(['services.microsoft' => ['client_id' => null, 'client_secret' => null, 'redirect' => null]]);

    $exit = Artisan::call('user:sso-preflight', ['provider' => 'microsoft']);

    expect($exit)->toBe(1)
        ->and(Artisan::output())->toContain('MICROSOFT_CLIENT_ID')
        ->and(Artisan::output())->toContain('MICROSOFT_CLIENT_SECRET')
        ->and(Artisan::output())->toContain('MICROSOFT_REDIRECT_URI');
});

test('a configured provider reports complete settings and never prints the secret', function (): void {
    config(['services.microsoft' => [
        'client_id' => 'preflight-client-id',
        'client_secret' => 'preflight-secret-value',
        'redirect' => 'https://example.test/it/auth/login/microsoft/callback',
    ]]);

    Artisan::call('user:sso-preflight', ['provider' => 'microsoft']);

    expect(Artisan::output())->toContain('impostazioni: complete')
        ->and(Artisan::output())->toContain('/auth/login/microsoft/callback')
        ->and(Artisan::output())->not->toContain('preflight-secret-value')
        ->and(Artisan::output())->not->toContain('preflight-client-id');
});
