<?php

declare(strict_types=1);

use Livewire\Livewire;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Filament\Widgets\Auth\ForgotPasswordWidget;
use Modules\User\Filament\Widgets\Auth\LoginWidget;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

/*
 * Le pagine della password includevano una vista del tema che Zero non ha: rispondevano 500 e nessuno poteva
 * recuperare l'accesso (story 6019, #1293). Ora ripiegano sulle viste del modulo.
 */
test('the password recovery pages render for a guest', function (string $path): void {
    $this->withoutVite()->get('/it'.$path)->assertOk()->assertSee('<h1', false);
})->with(['/auth/password/reset', '/auth/password/un-token?email=prova@example.test']);

test('the reset page keeps the token out of canonical links and search engines', function (): void {
    skipUnlessView('pub_theme::components.layouts.main');

    $this->withoutVite()->get('/it/auth/password/un-token')
        ->assertSee('noindex', false)
        ->assertDontSee('rel="canonical"', false);
});

test('confirming the password needs a signed-in user', function (): void {
    $this->get('/it/auth/password/confirm')->assertRedirect(url('/it/auth/login'));

    $this->withoutVite()->actingAs(UserFactory::new()->createOne(['email_verified_at' => now()]))
        ->get('/it/auth/password/confirm')->assertOk()->assertSee('wire:submit="confirm"', false);
});

test('the login form links to password recovery', function (): void {
    app()->setLocale('it');

    Livewire::test(LoginWidget::class)->assertSeeHtml('/it/auth/password/reset');
});

test('the recovery form announces the same outcome for an unknown address', function (): void {
    $form = Livewire::test(ForgotPasswordWidget::class);
    $form->set('data.email', 'sconosciuto-'.uniqid().'@example.test');
    $form->call('sendResetLink');

    $form->assertHasNoErrors();
    $form->assertSee(__('user::password_recovery.sent'));
});
