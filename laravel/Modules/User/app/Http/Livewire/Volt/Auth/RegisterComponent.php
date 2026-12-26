<?php

declare(strict_types=1);

namespace Modules\User\Http\Livewire\Volt\Auth;

use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;
use Modules\Xot\Datas\XotData;

/**
 * Registrazione dal sito pubblico (`/{lang}/auth/register`), comune a tutti i temi.
 * Il modello utente e' quello del progetto (XotData, connessione `user`): anche l'unicita' dell'email si
 * controlla li', non sulla connessione dei dati.
 */
abstract class RegisterComponent extends Component
{
    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $passwordConfirmation = '';

    public function register(): RedirectResponse
    {
        $this->validate();

        $userClass = XotData::make()->getUserClass();
        $user = new $userClass;
        $user->forceFill([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ])->save();

        event(new Registered($user));
        Auth::login($user, true);
        session()->regenerate();

        return redirect()->intended(url('/'.app()->getLocale()));
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:191'],
            'email' => ['required', 'email', 'max:191', Rule::unique(XotData::make()->getUserClass(), 'email')],
            'password' => ['required', 'min:8', 'same:passwordConfirmation'],
            'passwordConfirmation' => ['required'],
        ];
    }
}
