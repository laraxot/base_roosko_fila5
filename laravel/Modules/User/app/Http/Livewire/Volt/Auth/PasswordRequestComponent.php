<?php

declare(strict_types=1);

namespace Modules\User\Http\Livewire\Volt\Auth;

use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

/**
 * Richiesta del link per reimpostare la password (`/{lang}/auth/password/reset`), comune a tutti i temi.
 * La conferma e' la stessa sia che l'email esista sia che no: non si rivela chi e' registrato.
 * Massimo 3 richieste al minuto per email e IP.
 */
abstract class PasswordRequestComponent extends Component
{
    #[Validate('required|email')]
    public string $email = '';

    public bool $sent = false;

    public function sendResetPasswordLink(): void
    {
        $this->validate();

        $key = 'password-reset:'.Str::lower($this->email).'|'.request()->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $this->addError('email', __('auth.throttle', ['seconds' => RateLimiter::availableIn($key)]));

            return;
        }
        RateLimiter::increment($key, 60);

        try {
            $status = Password::broker()->sendResetLink(['email' => $this->email]);
        } catch (\Throwable $e) {
            // Invio della mail fallito (SMTP, template): si registra e si avvisa, invece di non mostrare nulla.
            report($e);
            $this->addError('email', __('user::auth_pages.password_email.send_failed.text'));

            return;
        }
        if ($status === Password::RESET_THROTTLED) {
            $this->addError('email', __($status));

            return;
        }

        $this->sent = true;
    }
}
