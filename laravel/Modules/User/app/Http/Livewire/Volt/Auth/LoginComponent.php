<?php

declare(strict_types=1);

namespace Modules\User\Http\Livewire\Volt\Auth;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

/**
 * Accesso dal sito pubblico (`/{lang}/auth/login`), comune a tutti i temi: il tema estende la classe nella sua
 * pagina Folio (`new class extends LoginComponent {}`) e fornisce solo il markup.
 * L'evento Login lo emette gia' Auth::attempt(). Massimo 5 tentativi al minuto per email e IP.
 */
abstract class LoginComponent extends Component
{
    #[Validate('required|email')]
    public string $email = '';

    #[Validate('required')]
    public string $password = '';

    public bool $remember = false;

    public function authenticate(): ?RedirectResponse
    {
        $this->validate();

        $key = 'login:'.Str::lower($this->email).'|'.request()->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('email', __('auth.throttle', ['seconds' => RateLimiter::availableIn($key)]));

            return null;
        }

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::increment($key, 60);
            $this->addError('email', __('auth.failed'));

            return null;
        }

        RateLimiter::clear($key);
        session()->regenerate();

        return redirect()->intended(url('/'.app()->getLocale()));
    }
}
