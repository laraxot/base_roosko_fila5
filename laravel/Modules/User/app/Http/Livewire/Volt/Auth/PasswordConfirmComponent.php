<?php

declare(strict_types=1);

namespace Modules\User\Http\Livewire\Volt\Auth;

use Illuminate\Http\RedirectResponse;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

/**
 * Conferma della password prima di un'operazione delicata (middleware `password.confirm`), comune a tutti i temi.
 */
abstract class PasswordConfirmComponent extends Component
{
    #[Validate('required|current_password')]
    public string $password = '';

    public function confirm(): RedirectResponse
    {
        $this->validate();
        session()->put('auth.password_confirmed_at', time());

        return redirect()->intended(url('/'.app()->getLocale()));
    }
}
