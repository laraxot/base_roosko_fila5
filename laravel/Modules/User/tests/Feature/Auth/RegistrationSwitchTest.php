<?php

declare(strict_types=1);

use Modules\User\Tests\TestCase;

uses(TestCase::class);

/*
 * `auth.registration_enabled` chiude la registrazione pubblica (EnsureRegistrationEnabled sulla pagina Folio
 * /auth/register): un sito che non la offre non deve raccogliere account e consensi che l'informativa non descrive.
 * Story Themes/Two 0020-conformita-legale-approfondita.
 */
test('the register page does not exist when registration is closed', function (): void {
    config(['auth.registration_enabled' => false]);

    $this->get('/it/auth/register')->assertNotFound();
});

test('the register page stays open when the switch is on or missing', function (?bool $enabled): void {
    config(['auth.registration_enabled' => $enabled]);

    $this->get('/it/auth/register')->assertOk();
})->with([
    'enabled' => [true],
    'missing' => [null],
]);

test('Quaeris keeps public registration closed by default', function (): void {
    expect(config('auth.registration_enabled'))->toBeFalse();

    $this->get('/it/auth/register')->assertNotFound();
});

test('the public home only links to registration when the switch allows it', function (?bool $enabled): void {
    config(['auth.registration_enabled' => $enabled]);

    $response = $this->get('/it/home')->assertOk();
    $response->assertSee('href="'.url('/it/auth/login').'"', false);
    $registerLink = 'href="'.url('/it/auth/register').'"';

    if ($enabled === false) {
        $response->assertDontSee($registerLink, false);
    } else {
        $response->assertSee($registerLink, false);
    }
})->with([
    'disabled' => [false],
    'enabled' => [true],
    'missing' => [null],
]);
