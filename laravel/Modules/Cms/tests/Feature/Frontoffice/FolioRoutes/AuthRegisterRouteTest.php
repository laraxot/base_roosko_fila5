<?php

declare(strict_types=1);
use Modules\Cms\Tests\TestCase;

uses(TestCase::class);

it('GET /it/auth/register is reachable', function (): void {
    // La rotta esiste; se un tenant chiude la registrazione la pagina risponde 404 (RegistrationSwitchTest del modulo User).
    config(['auth.registration_enabled' => true]);
    $res = $this->get('/it/auth/register');
    expect($res->getStatusCode())->toBeIn([200, 204, 301, 302, 303, 307, 308]);
});
