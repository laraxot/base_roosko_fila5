<?php

declare(strict_types=1);

use Modules\Xot\Filament\Pages\Auth\PanelLogin;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/**
 * Il limite dei tentativi di login conta per IP + email: il personale dello stesso locale
 * (stesso IP) non si blocca a vicenda al cambio turno.
 */
function panelLoginRateLimitKey(?string $email): string
{
    $page = new PanelLogin;
    $page->data = ['email' => $email];
    $method = new ReflectionMethod($page, 'getRateLimitKey');

    $key = $method->invoke($page, 'authenticate', PanelLogin::class);
    if (! is_string($key)) {
        throw new UnexpectedValueException('getRateLimitKey must return a string');
    }

    return $key;
}

it('gives each account its own login rate limit from the same IP', function (): void {
    expect(panelLoginRateLimitKey('cameriere@example.test'))
        ->not->toBe(panelLoginRateLimitKey('cassa@example.test'));
});

it('treats the email case-insensitively and ignores surrounding spaces', function (): void {
    expect(panelLoginRateLimitKey(' Cameriere@Example.TEST '))
        ->toBe(panelLoginRateLimitKey('cameriere@example.test'));
});

it('still builds a key when the email is missing', function (): void {
    expect(panelLoginRateLimitKey(null))->toStartWith('livewire-rate-limiter:');
});
