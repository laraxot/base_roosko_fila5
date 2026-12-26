<?php

declare(strict_types=1);

use function Safe\file_get_contents;
use function Safe\glob;

/*
 * module_quaeris_fila5#84 (REQ-03 e REQ-02): chi entra da SSO passa dal secondo fattore locale come tutti. Il callback fa il login
 * e basta: non segna mai la sessione come gia' verificata (`markSessionAsVerified`, che solo `XotBaseLogin` chiama dopo il codice),
 * e il middleware che chiede il codice sta fra gli `authMiddleware` del pannello, quindi vale da qualunque login si arrivi
 * (ADR Xot 0049). Se un domani il callback "salta" il secondo fattore perche' l'IdP lo ha gia' chiesto, e' un bypass: la regola
 * giusta sta nel middleware (claim `amr`), mai nel callback (`docs/sso/decision-84-sso.md`, punto 5). Il test legge i file.
 */

/**
 * @return list<string>
 */
function ssoCallbackSources(): array
{
    $user = dirname(__DIR__, 3);
    $laravel = dirname(__DIR__, 5);

    return array_values(array_filter([
        ...glob($user.'/app/Actions/Socialite/*.php'),
        ...glob($laravel.'/Themes/*/resources/views/pages/auth/login/[[]provider]/callback.blade.php'),
    ], 'is_string'));
}

test('the SSO callback paths never mark the session as MFA-verified', function (): void {
    $sources = ssoCallbackSources();
    $offenders = [];

    foreach ($sources as $path) {
        $content = file_get_contents($path);
        if (str_contains($content, 'markSessionAsVerified') || str_contains($content, 'multi_factor_verified_user')) {
            $offenders[] = basename($path);
        }
    }

    expect(count($sources))->toBeGreaterThan(10)
        ->and($offenders)->toBe([], 'Il callback SSO segna la sessione come verificata, saltando il secondo fattore: '.implode(', ', $offenders));
});

test('the panel keeps the local MFA challenge in its auth middleware, whatever the login', function (): void {
    $panel = file_get_contents(dirname(__DIR__, 4).'/Xot/app/Providers/Filament/XotBasePanelProvider.php');
    $login = file_get_contents(dirname(__DIR__, 4).'/Xot/app/Filament/Pages/Auth/XotBaseLogin.php');

    expect($panel)->toContain('EnsureMultiFactorChallengePassedMiddleware::class')
        ->and($login)->toContain('markSessionAsVerified');
});
