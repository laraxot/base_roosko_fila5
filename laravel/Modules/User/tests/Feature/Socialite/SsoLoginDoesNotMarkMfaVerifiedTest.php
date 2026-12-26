<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use Modules\User\Actions\Socialite\LoginUserAction;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\SocialiteUser;
use Modules\User\Tests\TestCase;
use Modules\Xot\Http\Middleware\EnsureMultiFactorChallengePassedMiddleware;

/*
 * laraxot/module_quaeris_fila5#84 (REQ-03 + REQ-02): prova a runtime, non per lettura dei
 * sorgenti, che il login dal callback SSO non segna la sessione come verificata dal secondo
 * fattore. `SsoCallbackNeverSkipsLocalMfaTest` guarda i file; qui si esegue davvero
 * `LoginUserAction` (l'unico punto di login SSO, chiamato da `ProcessCallbackAction`) e si
 * legge la sessione: la chiave che solo `XotBaseLogin` scrive dopo il codice deve mancare,
 * cosi' `EnsureMultiFactorChallengePassedMiddleware` chiede il codice anche a chi arriva da
 * SSO (ADR Xot 0049). Nessun IdP esterno: l'utente Socialite e' in memoria, legato a un
 * utente vero del database di test.
 */

uses(TestCase::class);

test('il login SSO autentica ma non marca la sessione come verificata MFA', function (): void {
    $user = UserFactory::new()->createOne(['email' => 'sso-mfa.'.uniqid().'@acqua-spa.example']);

    $socialiteUser = new SocialiteUser([
        'provider' => 'microsoft',
        'provider_id' => uniqid(),
        'email' => $user->email,
    ]);
    $socialiteUser->setRelation('user', $user);

    // Anche un segno di verifica pregresso sullo stesso browser non sopravvive al login SSO:
    // l'evento `Login` lo cancella, il secondo fattore va riprovato (secondo giro #84/#191).
    session()->put(EnsureMultiFactorChallengePassedMiddleware::SESSION_KEY, 'segno-pregresso');

    $response = app(LoginUserAction::class)->execute($socialiteUser);

    expect($response->getStatusCode())->toBe(302)
        ->and(Auth::id())->toBe($user->getAuthIdentifier())
        ->and(session()->has(EnsureMultiFactorChallengePassedMiddleware::SESSION_KEY))->toBeFalse();
});
