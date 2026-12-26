<?php

declare(strict_types=1);

namespace Modules\User\Http\Livewire\Volt\Auth;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

/**
 * Nuova password dal link ricevuto per email (`/{lang}/auth/password/{token}?email=...`), comune a tutti i temi.
 * Dopo il cambio l'utente e' gia' dentro e torna alla home nella sua lingua.
 */
abstract class PasswordResetComponent extends Component
{
    #[Locked]
    public string $token = '';

    #[Validate('required|email')]
    public string $email = '';

    #[Validate('required|min:8|same:passwordConfirmation')]
    public string $password = '';

    public string $passwordConfirmation = '';

    public function mount(string $token): void
    {
        $this->token = $token;
        $email = request()->query('email', '');
        $this->email = \is_string($email) ? $email : '';
    }

    public function resetPassword(): ?RedirectResponse
    {
        $this->validate();

        $status = Password::broker()->reset(
            ['token' => $this->token, 'email' => $this->email, 'password' => $this->password],
            static function (Authenticatable $user, string $password): void {
                if (! $user instanceof Model) {
                    return;
                }
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
                event(new PasswordReset($user));
                Auth::guard()->login($user);
            },
        );
        $message = \is_string($status) ? __($status) : '';

        if ($status !== Password::PASSWORD_RESET) {
            $this->addError('email', $message);

            return null;
        }

        session()->regenerate();
        session()->flash('status', $message);

        return redirect(url('/'.app()->getLocale()));
    }
}
