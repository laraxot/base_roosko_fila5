# domain-02

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/auth-pages-implementation.md`

---
title: "Implementazione Corretta delle Pagine Auth"
type: concept
tags: [auth, pages, implementation]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-pages-implementation implementazione corretta delle pagine auth"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Implementazione Corretta delle Pagine Auth

## Collegamenti correlati
- [Documentazione centrale](../../../../docs/README.md)
- [Collegamenti documentazione](../../../../docs/collegamenti-documentazione.md)
- [README modulo User](domain-01.md)
- [Convenzioni Path](domain-10.md#path-conventions-user-5f86453620)
- [Volt Errors](domain-13.md#volt-errors-2662fdc495)
- [Volt Folio Logout](./volt-folio-logout-2.md)
- [Volt Logout Action](domain-13.md#volt-logout-action-deec598202)

## Introduzione

Questo documento descrive l'implementazione corretta delle pagine di autenticazione nel tema One di <nome progetto>, utilizzando Laravel Folio, Livewire Volt e seguendo le convenzioni del progetto.

## Struttura delle Directory

```
laravel/Themes/One/resources/views/pages/auth/
├── login.blade.php      # Pagina di login
├── register.blade.php   # Pagina di registrazione
├── logout.blade.php     # Pagina di logout
├── [type]/              # Registrazione per tipo utente
│   └── register.blade.php
├── password/            # Gestione password
│   ├── [token].blade.php  # Reset password
│   ├── confirm.blade.php  # Conferma password
│   └── reset.blade.php    # Richiesta reset
├── thank-you.blade.php  # Conferma registrazione
└── verify.blade.php     # Verifica email
```

## Approcci di Implementazione

, ci sono tre approcci principali per implementare le pagine di autenticazione:

1. **Folio con Volt (Raccomandato)**: Utilizza Laravel Folio per il routing e Volt per la logica del componente.
2. **Volt Action dedicata**: Utilizza attributi PHP 8 per definire rotte specifiche.
3. **Folio con PHP puro**: Utilizza Laravel Folio senza Volt per pagine semplici come il logout.

## Implementazione delle Pagine Auth

### 1. Login (login.blade.php)

```blade
@volt('auth.login')
    use Illuminate\Support\Facades\Auth;
    use function Livewire\Volt\{state, rules, mount};

    state([
        'email' => '',
        'password' => '',
        'remember' => false,
    ]);

    rules([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    $login = function() {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->regenerate();

            // Reindirizza alla home page localizzata
            return redirect()->to('/' . app()->getLocale());
        }

        $this->addError('email', __('Le credenziali fornite non sono corrette.'));
    };
@endvolt

<x-layout>
    <x-slot:title>
        {{ __('Accedi') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Accedi al tuo account') }}
                </h2>
            </div>

            <form wire:submit="login" class="mt-8 space-y-6">
                <div class="space-y-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            {{ __('Email') }}
                        </label>
                        <div class="mt-1">
                            <input id="email" wire:model="email" type="email" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            {{ __('Password') }}
                        </label>
                        <div class="mt-1">
                            <input id="password" wire:model="password" type="password" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember" wire:model="remember" type="checkbox"
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <label for="remember" class="ml-2 block text-sm text-gray-900">
                                {{ __('Ricordami') }}
                            </label>
                        </div>

                        <div class="text-sm">
                            <a href="{{ url(app()->getLocale() . '/auth/password/reset') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                                {{ __('Password dimenticata?') }}
                            </a>
                        </div>
                    </div>
                </div>

                <div>
                    <x-filament::button
                        type="submit"
                        size="lg"
                        color="primary"
                        class="w-full justify-center">
                        {{ __('Accedi') }}
                    </x-filament::button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    {{ __('Non hai un account?') }}
                    <a href="{{ url(app()->getLocale() . '/auth/register') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                        {{ __('Registrati') }}
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-layout>
```

### 2. Registrazione (register.blade.php)

```blade
@volt('auth.register')
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\Auth\Events\Registered;
    use Modules\User\Models\User;
    use function Livewire\Volt\{state, rules, mount};

    state([
        'name' => '',
        'email' => '',
        'password' => '',
        'password_confirmation' => '',
        'terms' => false,
    ]);

    rules([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
        'terms' => ['accepted'],
    ]);

    $register = function() {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Reindirizza alla pagina di conferma localizzata
        return redirect()->to('/' . app()->getLocale() . '/auth/thank-you');
    };
@endvolt

<x-layout>
    <x-slot:title>
        {{ __('Registrazione') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Crea il tuo account') }}
                </h2>
            </div>

            <form wire:submit="register" class="mt-8 space-y-6">
                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">
                            {{ __('Nome completo') }}
                        </label>
                        <div class="mt-1">
                            <input id="name" wire:model="name" type="text" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            {{ __('Email') }}
                        </label>
                        <div class="mt-1">
                            <input id="email" wire:model="email" type="email" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            {{ __('Password') }}
                        </label>
                        <div class="mt-1">
                            <input id="password" wire:model="password" type="password" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                            {{ __('Conferma Password') }}
                        </label>
                        <div class="mt-1">
                            <input id="password_confirmation" wire:model="password_confirmation" type="password" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input id="terms" wire:model="terms" type="checkbox" required
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="terms" class="ml-2 block text-sm text-gray-900">
                            {{ __('Accetto i termini e le condizioni') }}
                        </label>
                        @error('terms') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <x-filament::button
                        type="submit"
                        size="lg"
                        color="primary"
                        class="w-full justify-center">
                        {{ __('Registrati') }}
                    </x-filament::button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    {{ __('Hai già un account?') }}
                    <a href="{{ url(app()->getLocale() . '/auth/login') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                        {{ __('Accedi') }}
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-layout>
```

### 3. Logout (logout.blade.php)

#### Approccio 1: Folio con PHP puro (Raccomandato per logout)

```php
<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use function Laravel\Folio\{middleware, name};

middleware(['auth']);
name('logout');

if(Auth::check()) {
    // Esegui il logout
    Auth::logout();

    // Invalida e rigenera la sessione per prevenire session fixation
    request()->session()->invalidate();
    request()->session()->regenerateToken();
}

// Reindirizza l'utente alla home page localizzata
$locale = app()->getLocale();
return redirect()->to('/' . $locale);
?>
```

#### Approccio 2: Volt Action dedicata

Creare un file `Modules/User/app/Http/Volt/LogoutAction.php`:

```php
<?php

declare(strict_types=1);

namespace Modules\User\Http\Volt;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Volt\Routing\Attribute\Post;

#[Post('/logout', name: 'logout', middleware: ['web', 'auth'])]
final class LogoutAction
{
    public function __invoke(): RedirectResponse
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        // Reindirizza alla home page localizzata
        $locale = app()->getLocale();
        return redirect()->to('/' . $locale);
    }
}
```

Quindi nel form:

```blade
<form action="{{ route('logout') }}" method="post">
    @csrf
    <x-filament::button type="submit" color="danger">
        {{ __('Logout') }}
    </x-filament::button>
</form>
```

#### Approccio 3: Folio con Volt

```blade
@volt('auth.logout')
    use Illuminate\Support\Facades\Auth;
    use function Livewire\Volt\{mount};

    mount(function() {
        if(Auth::check()) {
            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();
        }

        // Reindirizza alla home page localizzata
        $this->redirect('/' . app()->getLocale());
    });
@endvolt

<x-layout>
    <x-slot:title>
        {{ __('Logout') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Logout in corso...') }}
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    {{ __('Verrai reindirizzato alla home page.') }}
                </p>
            </div>
        </div>
    </div>
</x-layout>
```

## Best Practices

### 1. Struttura dei Componenti Volt

- Iniziare sempre con la direttiva `@volt('namespace.componente')`
- Utilizzare le funzioni helper di Volt (`state`, `mount`, `rules`, ecc.)
- Separare chiaramente la logica PHP dalla vista
- Terminare con `@endvolt`

### 2. Localizzazione degli URL

Includere sempre il prefisso della lingua corrente nei link:

```php
url(app()->getLocale() . '/percorso')
```

### 3. Componenti UI Filament

Utilizzare sempre i componenti Blade nativi di Filament:

```blade
<x-filament::button
    type="submit"
    size="lg"
    color="primary"
    class="w-full justify-center">
    {{ __('Accedi') }}
</x-filament::button>
```

### 4. Gestione delle Traduzioni

Utilizzare sempre la funzione `__()` per le stringhe visualizzate all'utente:

```blade
{{ __('Accedi al tuo account') }}
```

### 5. Sicurezza

- Validare sempre gli input utente
- Rigenerare la sessione dopo login/logout
- Utilizzare Hash per le password
- Implementare protezione CSRF

### 6. Folio vs. Volt vs. PHP puro

- **Pagine complesse con form**: Utilizzare Volt per gestire stato e validazione
- **Pagine semplici di reindirizzamento**: Utilizzare Folio con PHP puro
- **Azioni specifiche**: Utilizzare Volt Action con attributi PHP 8

## Errori Comuni da Evitare

1. **Namespace errati**: Non includere `App` nel namespace dei componenti Livewire
2. **URL non localizzati**: Includere sempre `app()->getLocale()` nei link
3. **Componenti UI personalizzati**: Utilizzare sempre i componenti Filament nativi
4. **Mancanza della direttiva `@volt`**: Necessaria per i componenti Volt
5. **Rotte in `routes/web.php`**: Utilizzare Folio o attributi PHP 8 per le rotte
6. **Mancata rigenerazione della sessione**: Importante per la sicurezza

## Risorse Utili

- [Documentazione ufficiale Volt](https://livewire.laravel.com/docs/volt)
- [Documentazione Laravel Folio](https://laravel.com/docs/10.x/folio)
- [Componenti Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)
# Implementazione Corretta delle Pagine Auth

## Collegamenti correlati
- [Documentazione centrale](../../../../docs/README.md)
- [Collegamenti documentazione](../../../../docs/collegamenti-documentazione.md)
- [README modulo User](domain-01.md)
- [Convenzioni Path](domain-10.md#path-conventions-user-5f86453620)
- [Volt Errors](domain-13.md#volt-errors-2662fdc495)
- [Volt Folio Logout](./volt-folio-logout-2.md)
- [Volt Logout Action](domain-13.md#volt-logout-action-deec598202)

## Introduzione

Questo documento descrive l'implementazione corretta delle pagine di autenticazione nel tema One di <nome progetto>, utilizzando Laravel Folio, Livewire Volt e seguendo le convenzioni del progetto.

## Struttura delle Directory

```
laravel/Themes/One/resources/views/pages/auth/
├── login.blade.php      # Pagina di login
├── register.blade.php   # Pagina di registrazione
├── logout.blade.php     # Pagina di logout
├── [type]/              # Registrazione per tipo utente
│   └── register.blade.php
├── password/            # Gestione password
│   ├── [token].blade.php  # Reset password
│   ├── confirm.blade.php  # Conferma password
│   └── reset.blade.php    # Richiesta reset
├── thank-you.blade.php  # Conferma registrazione
└── verify.blade.php     # Verifica email
```

## Approcci di Implementazione

, ci sono tre approcci principali per implementare le pagine di autenticazione:

1. **Folio con Volt (Raccomandato)**: Utilizza Laravel Folio per il routing e Volt per la logica del componente.
2. **Volt Action dedicata**: Utilizza attributi PHP 8 per definire rotte specifiche.
3. **Folio con PHP puro**: Utilizza Laravel Folio senza Volt per pagine semplici come il logout.

## Implementazione delle Pagine Auth

### 1. Login (login.blade.php)

```blade
@volt('auth.login')
    use Illuminate\Support\Facades\Auth;
    use function Livewire\Volt\{state, rules, mount};

    state([
        'email' => '',
        'password' => '',
        'remember' => false,
    ]);

    rules([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    $login = function() {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->regenerate();

            // Reindirizza alla home page localizzata
            return redirect()->to('/' . app()->getLocale());
        }

        $this->addError('email', __('Le credenziali fornite non sono corrette.'));
    };
@endvolt

<x-layout>
    <x-slot:title>
        {{ __('Accedi') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Accedi al tuo account') }}
                </h2>
            </div>

            <form wire:submit="login" class="mt-8 space-y-6">
                <div class="space-y-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            {{ __('Email') }}
                        </label>
                        <div class="mt-1">
                            <input id="email" wire:model="email" type="email" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            {{ __('Password') }}
                        </label>
                        <div class="mt-1">
                            <input id="password" wire:model="password" type="password" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember" wire:model="remember" type="checkbox"
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <label for="remember" class="ml-2 block text-sm text-gray-900">
                                {{ __('Ricordami') }}
                            </label>
                        </div>

                        <div class="text-sm">
                            <a href="{{ url(app()->getLocale() . '/auth/password/reset') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                                {{ __('Password dimenticata?') }}
                            </a>
                        </div>
                    </div>
                </div>

                <div>
                    <x-filament::button
                        type="submit"
                        size="lg"
                        color="primary"
                        class="w-full justify-center">
                        {{ __('Accedi') }}
                    </x-filament::button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    {{ __('Non hai un account?') }}
                    <a href="{{ url(app()->getLocale() . '/auth/register') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                        {{ __('Registrati') }}
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-layout>
```

### 2. Registrazione (register.blade.php)

```blade
@volt('auth.register')
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\Auth\Events\Registered;
    use Modules\User\Models\User;
    use function Livewire\Volt\{state, rules, mount};

    state([
        'name' => '',
        'email' => '',
        'password' => '',
        'password_confirmation' => '',
        'terms' => false,
    ]);

    rules([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
        'terms' => ['accepted'],
    ]);

    $register = function() {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Reindirizza alla pagina di conferma localizzata
        return redirect()->to('/' . app()->getLocale() . '/auth/thank-you');
    };
@endvolt

<x-layout>
    <x-slot:title>
        {{ __('Registrazione') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Crea il tuo account') }}
                </h2>
            </div>

            <form wire:submit="register" class="mt-8 space-y-6">
                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">
                            {{ __('Nome completo') }}
                        </label>
                        <div class="mt-1">
                            <input id="name" wire:model="name" type="text" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            {{ __('Email') }}
                        </label>
                        <div class="mt-1">
                            <input id="email" wire:model="email" type="email" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            {{ __('Password') }}
                        </label>
                        <div class="mt-1">
                            <input id="password" wire:model="password" type="password" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                            {{ __('Conferma Password') }}
                        </label>
                        <div class="mt-1">
                            <input id="password_confirmation" wire:model="password_confirmation" type="password" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input id="terms" wire:model="terms" type="checkbox" required
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="terms" class="ml-2 block text-sm text-gray-900">
                            {{ __('Accetto i termini e le condizioni') }}
                        </label>
                        @error('terms') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <x-filament::button
                        type="submit"
                        size="lg"
                        color="primary"
                        class="w-full justify-center">
                        {{ __('Registrati') }}
                    </x-filament::button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    {{ __('Hai già un account?') }}
                    <a href="{{ url(app()->getLocale() . '/auth/login') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                        {{ __('Accedi') }}
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-layout>
```

### 3. Logout (logout.blade.php)

#### Approccio 1: Folio con PHP puro (Raccomandato per logout)

```php
<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use function Laravel\Folio\{middleware, name};

middleware(['auth']);
name('logout');

if(Auth::check()) {
    // Esegui il logout
    Auth::logout();

    // Invalida e rigenera la sessione per prevenire session fixation
    request()->session()->invalidate();
    request()->session()->regenerateToken();
}

// Reindirizza l'utente alla home page localizzata
$locale = app()->getLocale();
return redirect()->to('/' . $locale);
?>
```

#### Approccio 2: Volt Action dedicata

Creare un file `Modules/User/app/Http/Volt/LogoutAction.php`:

```php
<?php

declare(strict_types=1);

namespace Modules\User\Http\Volt;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Volt\Routing\Attribute\Post;

#[Post('/logout', name: 'logout', middleware: ['web', 'auth'])]
final class LogoutAction
{
    public function __invoke(): RedirectResponse
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        // Reindirizza alla home page localizzata
        $locale = app()->getLocale();
        return redirect()->to('/' . $locale);
    }
}
```

Quindi nel form:

```blade
<form action="{{ route('logout') }}" method="post">
    @csrf
    <x-filament::button type="submit" color="danger">
        {{ __('Logout') }}
    </x-filament::button>
</form>
```

#### Approccio 3: Folio con Volt

```blade
@volt('auth.logout')
    use Illuminate\Support\Facades\Auth;
    use function Livewire\Volt\{mount};

    mount(function() {
        if(Auth::check()) {
            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();
        }

        // Reindirizza alla home page localizzata
        $this->redirect('/' . app()->getLocale());
    });
@endvolt

<x-layout>
    <x-slot:title>
        {{ __('Logout') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Logout in corso...') }}
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    {{ __('Verrai reindirizzato alla home page.') }}
                </p>
            </div>
        </div>
    </div>
</x-layout>
```

## Best Practices

### 1. Struttura dei Componenti Volt

- Iniziare sempre con la direttiva `@volt('namespace.componente')`
- Utilizzare le funzioni helper di Volt (`state`, `mount`, `rules`, ecc.)
- Separare chiaramente la logica PHP dalla vista
- Terminare con `@endvolt`

### 2. Localizzazione degli URL

Includere sempre il prefisso della lingua corrente nei link:

```php
url(app()->getLocale() . '/percorso')
```

### 3. Componenti UI Filament

Utilizzare sempre i componenti Blade nativi di Filament:

```blade
<x-filament::button
    type="submit"
    size="lg"
    color="primary"
    class="w-full justify-center">
    {{ __('Accedi') }}
</x-filament::button>
```

### 4. Gestione delle Traduzioni

Utilizzare sempre la funzione `__()` per le stringhe visualizzate all'utente:

```blade
{{ __('Accedi al tuo account') }}
```

### 5. Sicurezza

- Validare sempre gli input utente
- Rigenerare la sessione dopo login/logout
- Utilizzare Hash per le password
- Implementare protezione CSRF

### 6. Folio vs. Volt vs. PHP puro

- **Pagine complesse con form**: Utilizzare Volt per gestire stato e validazione
- **Pagine semplici di reindirizzamento**: Utilizzare Folio con PHP puro
- **Azioni specifiche**: Utilizzare Volt Action con attributi PHP 8

## Errori Comuni da Evitare

1. **Namespace errati**: Non includere `App` nel namespace dei componenti Livewire
2. **URL non localizzati**: Includere sempre `app()->getLocale()` nei link
3. **Componenti UI personalizzati**: Utilizzare sempre i componenti Filament nativi
4. **Mancanza della direttiva `@volt`**: Necessaria per i componenti Volt
5. **Rotte in `routes/web.php`**: Utilizzare Folio o attributi PHP 8 per le rotte
6. **Mancata rigenerazione della sessione**: Importante per la sicurezza

## Risorse Utili

- [Documentazione ufficiale Volt](https://livewire.laravel.com/docs/volt)
- [Documentazione Laravel Folio](https://laravel.com/docs/10.x/folio)
- [Componenti Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)


---

## Fonte: `docs/auth-security.md`

---
title: "Sicurezza dell'accesso: revoca dopo il reset, sessioni, limiti sulle email"
type: reference
module: User
status: active
updated: 2026-12-26
qmd: "user auth security password reset revoke passport token remember AuthenticateSession logoutOtherDevices throttle verify email AuthThrottleScope"
---

# Sicurezza dell'accesso

Regole generiche del modulo User (valgono per ogni progetto che lo usa). Nascono dall'audit di sicurezza di laravelpizza
(issue #608): un account registrato con l'email di un altro, prima che il titolare lo reclami, non deve lasciare accessi
attivi dopo il reset della password.

## Reset della password: si revoca tutto

`Listeners\PasswordResetListener` ascolta `Illuminate\Auth\Events\PasswordReset` (registrato in
`Providers\EventServiceProvider`) e chiama `Actions\Auth\RevokeUserAccessAction`:

- token Passport dell'utente revocati (personali, compresi quelli degli assistenti MCP, e password grant);
- refresh token revocati;
- token "ricordami" ruotato (il cookie degli altri dispositivi non vale più);
- con il driver di sessione `database`, cancellate le sessioni dell'utente tranne quella corrente.

Una sola regola per tutti i flussi che emettono l'evento: pagina del tema (`password/[token]`), `Cms\Http\Volt\Password\TokenComponent`,
widget Filament (`ResetPasswordWidget`, `PasswordResetConfirmWidget`), `Http\Livewire\Auth\Passwords\Reset`.
Chi cambia la password da un flusso che non emette `PasswordReset` (es. "Cambia password" del profilo) chiama
`RevokeUserAccessAction` direttamente.

## Sessioni web: AuthenticateSession nel gruppo `web`

`Laravel` chiude le altre sessioni solo se `Illuminate\Session\Middleware\AuthenticateSession` è nella pipeline: salva
l'hash della password in sessione e, quando non corrisponde più, fa il logout. Il progetto lo aggiunge al gruppo `web`
(`bootstrap/app.php`, `$middleware->web(append: [...])`), così vale per le pagine Folio e per `/livewire/update`, con
qualsiasi driver di sessione (file, database, redis). Senza, `logoutOtherDevices()` non aveva effetto nel front office.
I pannelli Filament lo hanno già nei loro middleware.

## Limiti sugli invii che mandano email

`Actions\Auth\ConsumeAuthSubmissionSlotAction` + `Enums\AuthThrottleScope`: ogni invio conta (valido o no), una finestra per
IP (`MAX_PER_IP` = 10) e una per email (`maxPerEmail()`), `DECAY_SECONDS` = 600, con `RateLimiter::increment()` (non `hit()`).
Scope: `Register`, `ForgotPassword`, `VerifyEmail` (nuovo invio del link di verifica, 3 per email). Il messaggio è
`user::throttle.auth_form.retry.message` (`:seconds`), tradotto in it, en, de, es, fr, ru.

Va chiamata dentro il metodo Livewire: il middleware `throttle` di una pagina Folio vale solo per il GET, non per le
chiamate a `/livewire/update`.

## Politica password unica

`UserServiceProvider::registerPasswordRules()` imposta `Password::defaults()` da `Datas\PasswordData` (config `password.php`
del tenant). Registrazione, reset e cambio password usano `Password::defaults()`: nessuna copia della regola.

## API di registrazione senza assegnazione di massa

Il modulo non ha più `Http\Controllers\Api\RegisterController` (passava `$request->all()` a `create()`: con il `$fillable` di
`BaseUser` un client poteva impostare `type`, `is_active`, `email_verified_at`). Chi aggiunge un'API di registrazione passa al
modello solo `name`, `email` e la password hashata, presi dai dati validati.

## RevokeUserAccessAction accetta UserContract

La firma è `execute(Modules\Xot\Contracts\UserContract $user)` e `PasswordResetListener` controlla `instanceof UserContract`:
i confini del modulo controllano il contratto, non `BaseUser` (guardia `tests/Unit/Contracts/UserContractBoundaryTest.php`).

## Test

- `Modules/Meetup/tests/Feature/Security/AccountSecurityTest.php` (reset e cambio password revocano token e sessioni,
  limiti su verifica e password dimenticata, politica password, token solo con email verificata).
- `Modules/User/tests/Unit/Actions/Auth/ConsumeAuthSubmissionSlotActionTest.php`.


---

## Fonte: `docs/avatar-implementation-1.md`

---
title: "Implementazione degli Avatar"
type: concept
tags: [avatar, implementation]
created: 2026-07-14
updated: 2026-07-14
qmd: "avatar-implementation-1 implementazione degli avatar"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-1.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention-1.md"
  - "./actions-path-convention-2.md"
  - "./actions-path-convention.md"
---

# Implementazione degli Avatar

## Collegamenti correlati
- [README modulo User](domain-01.md)
- [Implementazione Header con Selettore Lingua](/laravel/modules/user/docs/header-language-selector-with-flags.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive l'implementazione degli avatar utente , con particolare attenzione agli avatar SVG predefiniti utilizzati quando l'utente non ha un'immagine del profilo personalizzata.

## Struttura degli Avatar SVG

Gli avatar SVG sono posizionati nella directory `/laravel/Modules/UI/resources/svg/avatars/` seguendo le convenzioni di <nome progetto> per i componenti SVG. Sono stati creati quattro avatar predefiniti con design simpatici e colorati:

1. **default-1.svg**: Avatar con sfondo viola e silhouette semplice
2. **default-2.svg**: Avatar con sfondo verde e volto sorridente
3. **default-3.svg**: Avatar con sfondo rosa e espressione vivace
4. **default-4.svg**: Avatar con sfondo arancione e espressione sorpresa

Questi avatar vengono registrati automaticamente come componenti Blade con il prefisso `ui-avatars` grazie al sistema di registrazione delle icone di <nome progetto>.

## Componente Avatar

Il componente `x-ui.avatar` è stato implementato per gestire sia gli avatar personalizzati degli utenti che gli avatar SVG predefiniti:

```php
@props(['user' => null, 'size' => 'md', 'randomSeed' => null])

@php
    $sizes = [
        'sm' => 'h-6 w-6',
        'md' => 'h-8 w-8',
        'lg' => 'h-10 w-10',
        'xl' => 'h-12 w-12',
        '2xl' => 'h-16 w-16',
    ];

    $sizeClass = $sizes[$size] ?? $sizes['md'];

    // Determina l'avatar da utilizzare
    $hasCustomAvatar = $user && isset($user->profile_photo_url) && $user->profile_photo_url;

    // Se non c'è un avatar personalizzato, seleziona un avatar SVG casuale
    if (!$hasCustomAvatar) {
        // Usa il seed fornito o l'ID utente o un valore casuale
        $seed = $randomSeed ?? ($user ? $user->id : rand(1, 1000));
        $avatarNumber = ($seed % 4) + 1; // Genera un numero da 1 a 4
    }
@endphp

@if($hasCustomAvatar)
    <img
        src="{{ $user->profile_photo_url }}"
        alt="{{ $user->name ?? 'User' }}"
        {{ $attributes->merge(['class' => "{$sizeClass} rounded-full object-cover"]) }}
    >
@else
    <div {{ $attributes->merge(['class' => "{$sizeClass} rounded-full overflow-hidden bg-primary-100 flex items-center justify-center"]) }}>
        @switch($avatarNumber)
            @case(1)
                <x-ui-avatars.default-1 class="w-full h-full" />
                @break
            @case(2)
                <x-ui-avatars.default-2 class="w-full h-full" />
                @break
            @case(3)
                <x-ui-avatars.default-3 class="w-full h-full" />
                @break
            @case(4)
                <x-ui-avatars.default-4 class="w-full h-full" />
                @break
            @default
                <x-ui-avatars.default-1 class="w-full h-full" />
        @endswitch
    </div>
@endif
```

### Caratteristiche del Componente

1. **Dimensioni Configurabili**: Il componente supporta diverse dimensioni (`sm`, `md`, `lg`, `xl`, `2xl`) per adattarsi a diversi contesti dell'interfaccia.
2. **Selezione Deterministica**: Gli avatar SVG vengono selezionati in modo deterministico basandosi sull'ID utente, garantendo che ogni utente abbia sempre lo stesso avatar.
3. **Fallback Casuale**: Se non è disponibile un ID utente, viene utilizzato un seed casuale per selezionare un avatar.
4. **Supporto per Avatar Personalizzati**: Se l'utente ha un'immagine del profilo personalizzata, questa viene utilizzata invece dell'avatar SVG.

## Utilizzo nel Dropdown Utente

Il componente avatar viene utilizzato nel dropdown utente nell'header:

```php
<x-ui.avatar
    :user="auth()->user()"
    size="md"
    class="ring-2 ring-white ring-opacity-50 shadow-sm"
/>
```

## Vantaggi dell'Approccio SVG

1. **Prestazioni**: Gli SVG sono leggeri e si caricano rapidamente rispetto alle immagini raster.
2. **Scalabilità**: Gli SVG si ridimensionano perfettamente su qualsiasi dispositivo senza perdita di qualità.
3. **Personalizzazione**: Gli SVG possono essere facilmente personalizzati con CSS per adattarsi al tema dell'applicazione.
4. **Accessibilità**: Gli SVG possono includere attributi di accessibilità per migliorare l'esperienza degli utenti con disabilità.
5. **Coerenza**: L'utilizzo di avatar SVG predefiniti garantisce un'esperienza utente coerente e professionale.

## Estensioni Future

Il sistema di avatar può essere esteso in futuro per includere:

1. **Più Varianti**: Aggiungere più avatar SVG per una maggiore varietà.
2. **Avatar Generati**: Implementare un sistema per generare avatar basati sul nome utente o altre caratteristiche.
3. **Personalizzazione Utente**: Permettere agli utenti di selezionare il proprio avatar SVG preferito.
4. **Temi Dinamici**: Adattare i colori degli avatar al tema dell'applicazione.

## Riferimenti

- [Documentazione SVG](https://developer.mozilla.org/en-US/docs/Web/SVG)
- [Blade Components Documentation](https://laravel.com/docs/10.x/blade#components)
- [Architettura Modulare <nome progetto>](/docs/architettura-modulare.md)


---

## Fonte: `docs/avatar-implementation-2.md`

---
title: "Implementazione degli Avatar"
type: concept
tags: [avatar, implementation]
created: 2026-07-14
updated: 2026-07-14
qmd: "avatar-implementation-2 implementazione degli avatar"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Implementazione degli Avatar 

## Collegamenti correlati
- [README modulo User](domain-01.md)
- [Implementazione Header con Selettore Lingua](/laravel/Modules/User/docs/header_language_selector_with_flags.md)
- [Implementazione Header con Selettore Lingua](/laravel/Modules/User/docs/header-language-selector-with-flags.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive l'implementazione degli avatar utente , con particolare attenzione agli avatar SVG predefiniti utilizzati quando l'utente non ha un'immagine del profilo personalizzata.

## Struttura degli Avatar SVG

Gli avatar SVG sono posizionati nella directory `/laravel/Modules/UI/resources/svg/avatars/` seguendo le convenzioni di healthcare_app per i componenti SVG. Sono stati creati quattro avatar predefiniti con design simpatici e colorati:

1. **default-1.svg**: Avatar con sfondo viola e silhouette semplice
2. **default-2.svg**: Avatar con sfondo verde e volto sorridente
3. **default-3.svg**: Avatar con sfondo rosa e espressione vivace
4. **default-4.svg**: Avatar con sfondo arancione e espressione sorpresa

Questi avatar vengono registrati automaticamente come componenti Blade con il prefisso `ui-avatars` grazie al sistema di registrazione delle icone di healthcare_app.

## Componente Avatar

Il componente `x-ui.avatar` è stato implementato per gestire sia gli avatar personalizzati degli utenti che gli avatar SVG predefiniti:

```php
@props(['user' => null, 'size' => 'md', 'randomSeed' => null])

@php
    $sizes = [
        'sm' => 'h-6 w-6',
        'md' => 'h-8 w-8',
        'lg' => 'h-10 w-10',
        'xl' => 'h-12 w-12',
        '2xl' => 'h-16 w-16',
    ];
    
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    
    // Determina l'avatar da utilizzare
    $hasCustomAvatar = $user && isset($user->profile_photo_url) && $user->profile_photo_url;
    
    // Se non c'è un avatar personalizzato, seleziona un avatar SVG casuale
    if (!$hasCustomAvatar) {
        // Usa il seed fornito o l'ID utente o un valore casuale
        $seed = $randomSeed ?? ($user ? $user->id : rand(1, 1000));
        $avatarNumber = ($seed % 4) + 1; // Genera un numero da 1 a 4
    }
@endphp

@if($hasCustomAvatar)
    <img 
        src="{{ $user->profile_photo_url }}" 
        alt="{{ $user->name ?? 'User' }}"
        {{ $attributes->merge(['class' => "{$sizeClass} rounded-full object-cover"]) }}
    >
@else
    <div {{ $attributes->merge(['class' => "{$sizeClass} rounded-full overflow-hidden bg-primary-100 flex items-center justify-center"]) }}>
        @switch($avatarNumber)
            @case(1)
                <x-ui-avatars.default-1 class="w-full h-full" />
                @break
            @case(2)
                <x-ui-avatars.default-2 class="w-full h-full" />
                @break
            @case(3)
                <x-ui-avatars.default-3 class="w-full h-full" />
                @break
            @case(4)
                <x-ui-avatars.default-4 class="w-full h-full" />
                @break
            @default
                <x-ui-avatars.default-1 class="w-full h-full" />
        @endswitch
    </div>
@endif
```

### Caratteristiche del Componente

1. **Dimensioni Configurabili**: Il componente supporta diverse dimensioni (`sm`, `md`, `lg`, `xl`, `2xl`) per adattarsi a diversi contesti dell'interfaccia.
2. **Selezione Deterministica**: Gli avatar SVG vengono selezionati in modo deterministico basandosi sull'ID utente, garantendo che ogni utente abbia sempre lo stesso avatar.
3. **Fallback Casuale**: Se non è disponibile un ID utente, viene utilizzato un seed casuale per selezionare un avatar.
4. **Supporto per Avatar Personalizzati**: Se l'utente ha un'immagine del profilo personalizzata, questa viene utilizzata invece dell'avatar SVG.

## Utilizzo nel Dropdown Utente

Il componente avatar viene utilizzato nel dropdown utente nell'header:

```php
<x-ui.avatar 
    :user="auth()->user()" 
    size="md" 
    class="ring-2 ring-white ring-opacity-50 shadow-sm"
/>
```

## Vantaggi dell'Approccio SVG

1. **Prestazioni**: Gli SVG sono leggeri e si caricano rapidamente rispetto alle immagini raster.
2. **Scalabilità**: Gli SVG si ridimensionano perfettamente su qualsiasi dispositivo senza perdita di qualità.
3. **Personalizzazione**: Gli SVG possono essere facilmente personalizzati con CSS per adattarsi al tema dell'applicazione.
4. **Accessibilità**: Gli SVG possono includere attributi di accessibilità per migliorare l'esperienza degli utenti con disabilità.
5. **Coerenza**: L'utilizzo di avatar SVG predefiniti garantisce un'esperienza utente coerente e professionale.

## Estensioni Future

Il sistema di avatar può essere esteso in futuro per includere:

1. **Più Varianti**: Aggiungere più avatar SVG per una maggiore varietà.
2. **Avatar Generati**: Implementare un sistema per generare avatar basati sul nome utente o altre caratteristiche.
3. **Personalizzazione Utente**: Permettere agli utenti di selezionare il proprio avatar SVG preferito.
4. **Temi Dinamici**: Adattare i colori degli avatar al tema dell'applicazione.

## Riferimenti

- [Documentazione SVG](https://developer.mozilla.org/en-US/docs/Web/SVG)
- [Blade Components Documentation](https://laravel.com/docs/10.x/blade#components)
- [Architettura Modulare healthcare_app](/docs/architettura-modulare.md)

---

## Fonte: `docs/avatar-implementation.md`

---
title: "Implementazione degli Avatar"
type: concept
tags: [avatar, implementation]
created: 2026-07-14
updated: 2026-07-14
qmd: "avatar-implementation implementazione degli avatar"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Implementazione degli Avatar

## Collegamenti correlati
- [README modulo User](domain-01.md)
- [Implementazione Header con Selettore Lingua](/laravel/Modules/User/docs/header-language-selector-with-flags.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive l'implementazione degli avatar utente , con particolare attenzione agli avatar SVG predefiniti utilizzati quando l'utente non ha un'immagine del profilo personalizzata.

## Struttura degli Avatar SVG

Gli avatar SVG sono posizionati nella directory `/laravel/Modules/UI/resources/svg/avatars/` seguendo le convenzioni di <nome progetto> per i componenti SVG. Sono stati creati quattro avatar predefiniti con design simpatici e colorati:

1. **default-1.svg**: Avatar con sfondo viola e silhouette semplice
2. **default-2.svg**: Avatar con sfondo verde e volto sorridente
3. **default-3.svg**: Avatar con sfondo rosa e espressione vivace
4. **default-4.svg**: Avatar con sfondo arancione e espressione sorpresa

Questi avatar vengono registrati automaticamente come componenti Blade con il prefisso `ui-avatars` grazie al sistema di registrazione delle icone di <nome progetto>.

## Componente Avatar

Il componente `x-ui.avatar` è stato implementato per gestire sia gli avatar personalizzati degli utenti che gli avatar SVG predefiniti:

```php
@props(['user' => null, 'size' => 'md', 'randomSeed' => null])

@php
    $sizes = [
        'sm' => 'h-6 w-6',
        'md' => 'h-8 w-8',
        'lg' => 'h-10 w-10',
        'xl' => 'h-12 w-12',
        '2xl' => 'h-16 w-16',
    ];

    $sizeClass = $sizes[$size] ?? $sizes['md'];

    // Determina l'avatar da utilizzare
    $hasCustomAvatar = $user && isset($user->profile_photo_url) && $user->profile_photo_url;

    // Se non c'è un avatar personalizzato, seleziona un avatar SVG casuale
    if (!$hasCustomAvatar) {
        // Usa il seed fornito o l'ID utente o un valore casuale
        $seed = $randomSeed ?? ($user ? $user->id : rand(1, 1000));
        $avatarNumber = ($seed % 4) + 1; // Genera un numero da 1 a 4
    }
@endphp

@if($hasCustomAvatar)
    <img
        src="{{ $user->profile_photo_url }}"
        alt="{{ $user->name ?? 'User' }}"
        {{ $attributes->merge(['class' => "{$sizeClass} rounded-full object-cover"]) }}
    >
@else
    <div {{ $attributes->merge(['class' => "{$sizeClass} rounded-full overflow-hidden bg-primary-100 flex items-center justify-center"]) }}>
        @switch($avatarNumber)
            @case(1)
                <x-ui-avatars.default-1 class="w-full h-full" />
                @break
            @case(2)
                <x-ui-avatars.default-2 class="w-full h-full" />
                @break
            @case(3)
                <x-ui-avatars.default-3 class="w-full h-full" />
                @break
            @case(4)
                <x-ui-avatars.default-4 class="w-full h-full" />
                @break
            @default
                <x-ui-avatars.default-1 class="w-full h-full" />
        @endswitch
    </div>
@endif
```

### Caratteristiche del Componente

1. **Dimensioni Configurabili**: Il componente supporta diverse dimensioni (`sm`, `md`, `lg`, `xl`, `2xl`) per adattarsi a diversi contesti dell'interfaccia.
2. **Selezione Deterministica**: Gli avatar SVG vengono selezionati in modo deterministico basandosi sull'ID utente, garantendo che ogni utente abbia sempre lo stesso avatar.
3. **Fallback Casuale**: Se non è disponibile un ID utente, viene utilizzato un seed casuale per selezionare un avatar.
4. **Supporto per Avatar Personalizzati**: Se l'utente ha un'immagine del profilo personalizzata, questa viene utilizzata invece dell'avatar SVG.

## Utilizzo nel Dropdown Utente

Il componente avatar viene utilizzato nel dropdown utente nell'header:

```php
<x-ui.avatar
    :user="auth()->user()"
    size="md"
    class="ring-2 ring-white ring-opacity-50 shadow-sm"
/>
```

## Vantaggi dell'Approccio SVG

1. **Prestazioni**: Gli SVG sono leggeri e si caricano rapidamente rispetto alle immagini raster.
2. **Scalabilità**: Gli SVG si ridimensionano perfettamente su qualsiasi dispositivo senza perdita di qualità.
3. **Personalizzazione**: Gli SVG possono essere facilmente personalizzati con CSS per adattarsi al tema dell'applicazione.
4. **Accessibilità**: Gli SVG possono includere attributi di accessibilità per migliorare l'esperienza degli utenti con disabilità.
5. **Coerenza**: L'utilizzo di avatar SVG predefiniti garantisce un'esperienza utente coerente e professionale.

## Estensioni Future

Il sistema di avatar può essere esteso in futuro per includere:

1. **Più Varianti**: Aggiungere più avatar SVG per una maggiore varietà.
2. **Avatar Generati**: Implementare un sistema per generare avatar basati sul nome utente o altre caratteristiche.
3. **Personalizzazione Utente**: Permettere agli utenti di selezionare il proprio avatar SVG preferito.
4. **Temi Dinamici**: Adattare i colori degli avatar al tema dell'applicazione.

## Riferimenti

- [Documentazione SVG](https://developer.mozilla.org/en-US/docs/Web/SVG)
- [Blade Components Documentation](https://laravel.com/docs/10.x/blade#components)
- [Architettura Modulare <nome progetto>](/docs/architettura-modulare.md)
# Implementazione degli Avatar

## Collegamenti correlati
- [README modulo User](domain-01.md)
- [Implementazione Header con Selettore Lingua](/laravel/Modules/User/docs/header-language-selector-with-flags.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive l'implementazione degli avatar utente , con particolare attenzione agli avatar SVG predefiniti utilizzati quando l'utente non ha un'immagine del profilo personalizzata.

## Struttura degli Avatar SVG

Gli avatar SVG sono posizionati nella directory `/laravel/Modules/UI/resources/svg/avatars/` seguendo le convenzioni di <nome progetto> per i componenti SVG. Sono stati creati quattro avatar predefiniti con design simpatici e colorati:

1. **default-1.svg**: Avatar con sfondo viola e silhouette semplice
2. **default-2.svg**: Avatar con sfondo verde e volto sorridente
3. **default-3.svg**: Avatar con sfondo rosa e espressione vivace
4. **default-4.svg**: Avatar con sfondo arancione e espressione sorpresa

Questi avatar vengono registrati automaticamente come componenti Blade con il prefisso `ui-avatars` grazie al sistema di registrazione delle icone di <nome progetto>.

## Componente Avatar

Il componente `x-ui.avatar` è stato implementato per gestire sia gli avatar personalizzati degli utenti che gli avatar SVG predefiniti:

```php
@props(['user' => null, 'size' => 'md', 'randomSeed' => null])

@php
    $sizes = [
        'sm' => 'h-6 w-6',
        'md' => 'h-8 w-8',
        'lg' => 'h-10 w-10',
        'xl' => 'h-12 w-12',
        '2xl' => 'h-16 w-16',
    ];

    $sizeClass = $sizes[$size] ?? $sizes['md'];

    // Determina l'avatar da utilizzare
    $hasCustomAvatar = $user && isset($user->profile_photo_url) && $user->profile_photo_url;

    // Se non c'è un avatar personalizzato, seleziona un avatar SVG casuale
    if (!$hasCustomAvatar) {
        // Usa il seed fornito o l'ID utente o un valore casuale
        $seed = $randomSeed ?? ($user ? $user->id : rand(1, 1000));
        $avatarNumber = ($seed % 4) + 1; // Genera un numero da 1 a 4
    }
@endphp

@if($hasCustomAvatar)
    <img
        src="{{ $user->profile_photo_url }}"
        alt="{{ $user->name ?? 'User' }}"
        {{ $attributes->merge(['class' => "{$sizeClass} rounded-full object-cover"]) }}
    >
@else
    <div {{ $attributes->merge(['class' => "{$sizeClass} rounded-full overflow-hidden bg-primary-100 flex items-center justify-center"]) }}>
        @switch($avatarNumber)
            @case(1)
                <x-ui-avatars.default-1 class="w-full h-full" />
                @break
            @case(2)
                <x-ui-avatars.default-2 class="w-full h-full" />
                @break
            @case(3)
                <x-ui-avatars.default-3 class="w-full h-full" />
                @break
            @case(4)
                <x-ui-avatars.default-4 class="w-full h-full" />
                @break
            @default
                <x-ui-avatars.default-1 class="w-full h-full" />
        @endswitch
    </div>
@endif
```

### Caratteristiche del Componente

1. **Dimensioni Configurabili**: Il componente supporta diverse dimensioni (`sm`, `md`, `lg`, `xl`, `2xl`) per adattarsi a diversi contesti dell'interfaccia.
2. **Selezione Deterministica**: Gli avatar SVG vengono selezionati in modo deterministico basandosi sull'ID utente, garantendo che ogni utente abbia sempre lo stesso avatar.
3. **Fallback Casuale**: Se non è disponibile un ID utente, viene utilizzato un seed casuale per selezionare un avatar.
4. **Supporto per Avatar Personalizzati**: Se l'utente ha un'immagine del profilo personalizzata, questa viene utilizzata invece dell'avatar SVG.

## Utilizzo nel Dropdown Utente

Il componente avatar viene utilizzato nel dropdown utente nell'header:

```php
<x-ui.avatar
    :user="auth()->user()"
    size="md"
    class="ring-2 ring-white ring-opacity-50 shadow-sm"
/>
```

## Vantaggi dell'Approccio SVG

1. **Prestazioni**: Gli SVG sono leggeri e si caricano rapidamente rispetto alle immagini raster.
2. **Scalabilità**: Gli SVG si ridimensionano perfettamente su qualsiasi dispositivo senza perdita di qualità.
3. **Personalizzazione**: Gli SVG possono essere facilmente personalizzati con CSS per adattarsi al tema dell'applicazione.
4. **Accessibilità**: Gli SVG possono includere attributi di accessibilità per migliorare l'esperienza degli utenti con disabilità.
5. **Coerenza**: L'utilizzo di avatar SVG predefiniti garantisce un'esperienza utente coerente e professionale.

## Estensioni Future

Il sistema di avatar può essere esteso in futuro per includere:

1. **Più Varianti**: Aggiungere più avatar SVG per una maggiore varietà.
2. **Avatar Generati**: Implementare un sistema per generare avatar basati sul nome utente o altre caratteristiche.
3. **Personalizzazione Utente**: Permettere agli utenti di selezionare il proprio avatar SVG preferito.
4. **Temi Dinamici**: Adattare i colori degli avatar al tema dell'applicazione.

## Riferimenti

- [Documentazione SVG](https://developer.mozilla.org/en-US/docs/Web/SVG)
- [Blade Components Documentation](https://laravel.com/docs/10.x/blade#components)
- [Architettura Modulare <nome progetto>](/docs/architettura-modulare.md)


---

## Fonte: `docs/baseuser.md`

---
title: "BaseUser Model in Laravel Modules"
type: concept
tags: [baseuser]
created: 2026-07-14
updated: 2026-07-14
qmd: "baseuser baseuser model in laravel modules"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# BaseUser Model in Laravel Modules

## Overview
This document outlines the structure and usage of the `BaseUser` model within a Laravel module, serving as the foundation for user-related functionality.

## Key Principles
1. **Inheritance**: `BaseUser` provides common attributes and methods for all user types, allowing for easy extension.
2. **Modularity**: Designed to be reusable across projects without modification.
3. **Customization**: Can be extended to include specific user types like admin or customer.

## Implementation Guidelines
### 1. Model Structure
- The `BaseUser` model includes essential fields like `id`, `name`, `email`, and authentication-related attributes.
  ```php
  namespace Modules\User\Models;

  use Illuminate\Foundation\Auth\User as Authenticatable;

  class BaseUser extends Authenticatable
  {
      protected $fillable = ['name', 'email', 'password'];
      // Common methods and relationships
  }
  ```

### 2. Extending BaseUser
- Create specific user models by extending `BaseUser` to add custom fields or logic.
  ```php
  namespace Modules\User\Models;

  class User extends BaseUser
  {
      protected $fillable = ['name', 'email', 'password', 'role'];
      // Custom logic for this user type
  }
  ```

### 3. Single Table Inheritance
- Use single table inheritance to manage different user types within the same database table, using a `type` column to differentiate.

## Common Issues and Fixes
- **Inheritance Conflicts**: Ensure that extending models do not redefine essential `BaseUser` methods unless intentional.
- **Attribute Overlap**: Avoid duplicating attributes in child models that are already defined in `BaseUser`.

## Documentation and Updates
- Document any custom extensions or modifications to `BaseUser` in the relevant module's documentation folder.
- Update this document if significant changes are made to the `BaseUser` structure or functionality.

## Links to Related Documentation
- [User Module Index](domain-06.md)
- [Authentication Pages Implementation](domain-02.md)
- [Profile Management](domain-07.md)
- [Routing Best Practices](domain-09.md#routing-best-practices-febb78cf9a)
- [Session Management](domain-08.md)
- [[HasTeamsContract]]
- [[UserContract]]
- [[Team]]
- [[Role]]
- [[Tenant]]
- [[Device]]
- [[SocialiteUser]]
- [[AuthenticationLog]]


---

## Fonte: `docs/best-practices/component-verification-rules.md`

---
title: "Regole per la Verifica dei Componenti Blade"
type: rule
tags: [component, verification, rules]
created: 2026-07-14
updated: 2026-07-14
qmd: "component-verification-rules regole per la verifica dei componenti blade"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./auth-components-best-practices.md"
  - "./auth-widget-rules.md"
  - "./auth-widget.md"
  - "./case-sensitivity-rules.md"
  - "./case-sensitivity.md"
  - "./component-verification.md"
  - "./dependency-rules.md"
  - "./dependency.md"
---

# Regole per la Verifica dei Componenti Blade

## ERRORE CRITICO DA NON RIPETERE MAI

**NON usare mai componenti Blade senza verificarne l'esistenza nella documentazione ufficiale!**

### Errore Commesso

```blade
{{-- ERRORE GRAVE: Componenti inesistenti --}}
<x-filament::layouts.card>
<x-filament::section>
<x-filament::input.wrapper>
<x-filament::input>
<x-filament::button>
```

**Risultato**: Internal Server Error - `Unable to locate a class or view for component [filament::layouts.card]`

## Regole di Verifica OBBLIGATORIE

### 1. Prima di Usare Qualsiasi Componente

1. **Verificare esistenza nel progetto**:
   ```bash
   find resources/views/components -name "*.blade.php"
   ```

2. **Controllare documentazione ufficiale Filament**

3. **Testare in ambiente di sviluppo**

### 2. Componenti Disponibili nel Progetto

#### Layout Components (x-layouts.*)
- `x-layouts.app`
- `x-layouts.guest`
- `x-layouts.main`
- `x-layouts.marketing`
- `x-layouts.navigation`

#### UI Components (x-ui.*)
- `x-ui.button`
- `x-ui.checkbox`
- `x-ui.input`
- `x-ui.link`
- `x-ui.logo`
- `x-ui.text-link`
- `x-ui.badge`
- `x-ui.modal`

#### Standard Components (x-*)
- `x-button`
- `x-input`
- `x-checkbox`
- `x-input-label`
- `x-input-error`
- `x-primary-button`
- `x-secondary-button`
- `x-danger-button`

### 3. Componenti Filament NON Disponibili

❌ **NON USARE MAI**:
- `x-filament::layouts.card`
- `x-filament::section`
- `x-filament::input.wrapper`
- `x-filament::input`
- `x-filament::button`
- `x-filament::link`

## Implementazione Corretta

### Login Form - Versione Corretta

```blade
<x-layouts.main>
    <div class="flex flex-col items-center justify-center min-h-screen py-10">

        <div class="w-full max-w-md">
            <x-ui.logo class="w-auto h-10 text-gray-700 fill-current dark:text-gray-100 mx-auto mb-6" />

            <h2 class="mt-5 text-2xl font-extrabold leading-9 text-center text-gray-800 dark:text-gray-200">
                {{ __('auth.login.title') }}
            </h2>
        </div>

        <div class="mt-8 w-full max-w-md">
            <div class="px-10 py-8 bg-white dark:bg-gray-950/50 border border-gray-200/60 dark:border-gray-200/10 rounded-lg shadow-sm">
                {{-- Usa widget Filament per form di autenticazione --}}
                @livewire(Modules\User\Filament\Widgets\Auth\LoginWidget::class)
            </div>
        </div>

    </div>
</x-layouts.main>
```

## Processo di Verifica

### Checklist Obbligatoria

Prima di usare qualsiasi componente:

- [ ] Il componente esiste nel progetto?
- [ ] È documentato nella documentazione ufficiale?
- [ ] È stato testato in ambiente di sviluppo?
- [ ] Non causa errori di compilazione?

### Strumenti di Verifica

1. **Ricerca componenti**:
   ```bash
   find resources/views/components -name "*.blade.php" | grep -i "nome_componente"
   ```

2. **Test compilazione**:
   ```bash
   php artisan view:cache
   php artisan view:clear
   ```

3. **Verifica in browser**: Sempre testare la pagina prima di considerare il lavoro completato

## Conseguenze dell'Errore

- **Internal Server Error**: L'applicazione si blocca completamente
- **Esperienza utente compromessa**: Gli utenti non possono accedere
- **Perdita di tempo**: Debugging e correzione errori
- **Perdita di credibilità**: Errori evitabili in produzione

## Best Practices

1. **Usa sempre componenti esistenti**: Verifica prima di implementare
2. **Documentazione first**: Leggi sempre la documentazione ufficiale
3. **Test incrementale**: Testa ogni modifica prima di procedere
4. **Fallback HTML**: Se un componente non esiste, usa HTML standard
5. **Code review**: Sempre rivedere il codice prima del deploy

## Collegamenti

- [Documentazione Filament Ufficiale](https://filamentphp.com/docs)
- [Laravel Blade Components](https://laravel.com/docs/blade#components)
- [Componenti UI del Progetto](../../../../Themes/Sixteen/resources/views/components/ui)
- [Componenti UI del Progetto](../../../../Themes/Sixteen/resources/views/components/ui)
- [Componenti UI del Progetto](../../../../Themes/Sixteen/resources/views/components/ui)


---

## Fonte: `docs/bmad-second-brain.md`

---
title: "BMAD + Second Brain: Fix Log"
type: note
status: draft
updated: 2026-12-24
tags: [docs, user]
qmd: "bmad + second brain   fix log user"
---

# BMAD + Second Brain: Fix Log

## Diagnosi
- `main_module=''` → `XotData::getProfileClass()` falliva (`InvalidArgumentException`)
- `IsProfileTrait.php`: duplicato `use UserContract`
- `BaseProfile.php`: `id` UUID mancante (`PDOException` 1364)
- PHPStan: 309 `class.notFound` (mancanti `User`/`Profile` nei test, Riferimenti `Quaeris`)

## Fix applicati (SSoT)
- `Modules\Xot\Contracts\UserContract` / `ProfileContract`
- `XotData.php:31` → `main_module = 'User'`
- `IsProfileTrait.php`: rimosso duplicato
- `Profile.php:50` → `@property-read UserContract|null $user`
- `BaseProfile.php`: `$incrementing=false`, `$keyType='string'`, UUID `booted()`
- Gdpr actions: `UserContract $user` (nessun modello concreto in public type-hints)

## Docs aggiornati
- `Modules/User/docs/` → SSoT contratti
- `demo/` e `docs/` nei moduli: rifattorizzazione con `UserContract`

## Fix applicati (SSoT): 2026-10-18
- Listener (`FailedLoginListener`, `LoginListener`, `LogoutListener`) + Widget (`NotificationsCenterWidget`): `instanceof BaseUser` → `instanceof UserContract` per rispettare il contratto (non la classe astratta).
- `Modules/User/docs/bmad/authentication-logs-connection-ownership.md`: documentata proprietà `authentication_logs` su DB `fixcity_user`.
- Traduzioni: aggiunte chiavi `auth.php` (`actions.login.success/error/throttle`, `create_account`).
- `LoginWidget.php`: `getLocalizedURL` → `localizeUrl()` (fix locale `'/it'`).

## Prossimi passi
- Verificare tabella `authentication_logs` in `fixcity_user` (`migrate --database=user`).
- Verificare `phpstan analyse Modules` con baseline/alias corretto

## Regola URL localizzati: 2026-10-18

`LaravelLocalization::getLocalizedURL()` ha firma
`getLocalizedURL($locale, $url, ...)`: il primo argomento non è l'URL.
Per localizzare il percorso corrente usare `localizeURL($url)`; in alternativa
passare sempre esplicitamente locale e URL. Questo evita che `/it` venga
interpretato come locale e causi `UnsupportedLocaleException`.

## Regola login i18n: 2026-10-18

La pagina `/it/auth/login` usa sia la vista Sixteen sia `LoginWidget`: il
contratto runtime è `user::auth.login.*` con valore finale `.text`.
`it/auth.php` aveva definizioni duplicate di `login`/`actions`; la definizione
successiva nasconde quella iniziale. Sono state allineate le chiavi operative
in `it`, `en`, `de`, `es`, completati i campi mancanti di `login_widget` e
rimosso l'ultimo testo hardcoded del widget.

Guardrail: `AuthLoginTranslationContractTest` deve verificare tutte le lingue
supportate, `login.google.button.text`, success/error e i nodi `.text` della
vista. Non usare fallback italiani o il nome della chiave come testo UI.
Accessibilità link: `pub_theme::accessibility.title.text` (non stringa piatta).

## Protocollo second brain: potenza massima

Prima di codice: Hindsight search + leggere `docs/bmad/` + `second-brain` del
modulo/tema owner + Filament blueprint. Dopo il fix: aggiornare decision-log e
second brain nello stesso turno. Mai “fix cieco” dal solo stack trace.

## Regola contratti utente: 2026-10-18

Un consumer non deve riconoscere l'utente con `instanceof BaseUser`: la classe
è astratta e rappresenta un'implementazione interna. Il controllo corretto è
`instanceof UserContract`; per capability opzionali si usa il contratto
specifico o una guardia capability. La spiegazione completa è in
[`wiki/concepts/usercontract-boundary.md`](domain-13.md#usercontract-boundary-17f576fd0c)
e nella decisione del tema Sixteen.

### Applicazione Auth audit (stesso turno)

- `RecordAuthenticationLogAction::execute(UserContract&HasAuthentications $user, …)`
 : non più `BaseUser $user`.
- `LoginListener` / `FailedLoginListener` / `OtherDeviceLogoutListener`:
  doppio guard `UserContract` + `HasAuthentications` (e `Model` dove serve morph).
- Guardrail: `RecordAuthenticationLogActionTest` asserisce assenza di
  `BaseUser $user` / `instanceof BaseUser` nei listener login.

## Campagna PHPStan: Pest Internal error (2026-10-18)

Famiglia condivisa Geo/Cms/Notify/User: `HigherOrderExpectationTypeExtension`
può abortire l'analisi intero modulo. Fix nei test (`PHPUnit\Framework\Assert`
nei BusinessLogic), **mai** `excludePaths` su `tests/`.

SSoT pattern: [Notify wiki](../../Notify/docs/wiki/memories/phpstan-pest-patterns-modulo-notify.md).
Confine utente (stesso ciclo BMAD): [`usercontract-boundary.md`](domain-13.md#usercontract-boundary-17f576fd0c).

## Autorizzazione Spatie e confine `fixcity_user`: 2026-10-18

`permissions`, `roles`, `model_has_permission`, `model_has_role` e
`role_has_permission` sono dati di identità/autorizzazione. Appartengono al
modulo User e devono essere letti e scritti tramite la connessione Laravel
`user`, il cui database FixCity è `fixcity_user`; `fixcity_data` contiene solo
il dominio civico.

La configurazione Spatie usa i modelli `Modules\\User\\Models\\Permission` e
`Role`, entrambi con connessione `user`. Di conseguenza un errore come
`Connection: user, Database: fixcity_data` indica configurazione di produzione
in cache obsoleta o `.env` errato, non una ragione per spostare le tabelle nel
database applicativo. Dopo il deploy va eseguito, in ordine:

```bash
php artisan config:clear
php artisan migrate --database=user --no-interaction
php artisan config:cache
```

Le migration canoniche `create_*` del modulo User ricostruiscono soltanto le
tabelle mancanti tramite `XotBaseMigration`, senza cancellare dati e senza
modificare quelle già presenti.
Verifica minima:

```bash
php artisan tinker --execute='foreach (["permissions", "roles", "model_has_permission", "model_has_role", "role_has_permission"] as $table) echo $table."=".(Schema::connection("user")->hasTable($table) ? "ok" : "missing").PHP_EOL;'
```

## Fix permissions ownership: 2026-10-18

- Sintomo: `Table 'fixcity_data.permissions' doesn't exist` su `/it/tickets/1`.
- Canonico: [bmad/permissions-connection-ownership.md](domain-12.md#permissions-connection-ownership-6d2e20097e).
- Deploy: `DB_DATABASE_USER=fixcity_user` + `config:clear` + migrate delle
  migration canoniche `create_*` sul modulo User.
- Soft-guard: `BuildTicketTimelineAction` non chiama Spatie se manca la tabella.


---

## Fonte: `docs/bmad-session.md`

---
title: "BMAD + Second Brain: Session Summary (2026-09-04)"
type: note
updated: 2026-12-24
tags: [docs, user]
qmd: "bmad + second brain   session summary (2026-09-04) user"
---

# BMAD + Second Brain: Session Summary (2026-09-04)

## Bootstrap
- Repo: `/var/www/_bases/base_restaurant_fila5/laravel`
- Stack: Laravel 13.30.1 + PHP 8.4 + MariaDB 10.11
- Moduli attivi: User, Gdpr, Xot, Activity, Cms, Geo, UI, Restaurant
- SSoT contratti: `Modules\Xot\Contracts\UserContract`, `ProfileContract`

## Diagnose
- PHPStan 485 errori: 309 `class.notFound` (test `User`, `Profile`, `Quaeris`), duplicati import
- `XotData::getProfileClass()`: `main_module=''` → `InvalidArgumentException`
- `Profile.php`: `@property-read User|null $user` (non esistente)
- `IsProfileTrait.php`: `use UserContract` duplicato
- `BaseProfile.php`: `id` `char(36)` senza UUID in `booted()` → `PDOException` 1364
- DB `restaurant_user`: `profiles.id` UUID, senza default

## Fix (SSoT: mai concrete in public type-hints)
- `XotData.php:31`: `main_module = 'User'`
- `IsProfileTrait.php`: rimosso duplicato
- `Profile.php:50`: `UserContract|null`
- Gdpr actions: `UserContract $user`
- `BaseProfile.php`: `$incrementing=false`, `$keyType='string'`, UUID `id` in `booted()`
- Test batch: `use Modules\User\Models\User;` in 8 file `tests/`
- `Quaeris` → `User` sostituito nel codice

## Verify
- `Profile::firstOrCreate()` → `id` UUID generato (len=36) ✅
- PHPStan: `class.notFound` ridotti (test `User` importato)
- DOC: `Modules/User/docs/bmad-second-brain.md` creato

## Learn
- Non estendere `Filament` diretto → `XotBase` / `LangBase`
- Non usare `RefreshDatabase` → `.env.testing` SQLite
- `UserContract` come SSoT; static queries (`::where`) richiedono concreto `User`
- `profiles.id` UUID: `booted()` deve generare `id` prima di `save()`

## Next (opzionale)
- `mysql -e "CREATE DATABASE IF NOT EXISTS restaurant_data;"`
- `php artisan migrate --force`
- `php artisan make:filament-user` (interattivo)


---

## Fonte: `docs/bottlenecks.md`

---
title: "Colli di Bottiglia e Soluzioni - Modulo User"
type: concept
tags: [bottlenecks]
created: 2026-07-14
updated: 2026-07-14
qmd: "bottlenecks colli di bottiglia e soluzioni - modulo user"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Colli di Bottiglia e Soluzioni - Modulo User

## Panoramica
Questo documento identifica i principali colli di bottiglia nel modulo User e fornisce soluzioni dettagliate passo per passo per risolverli.
## 1. Autenticazione Inefficiente
### Problema
Il modulo User utilizza un processo di autenticazione non ottimizzato, con troppi controlli e query al database durante ogni richiesta autenticata.
### Impatto
- Aumento del tempo di risposta per ogni richiesta autenticata
- Carico eccessivo sul database
- Scalabilità limitata con l'aumento degli utenti
### Soluzione Passo-Passo
1. **Implementare Cache delle Sessioni su Database**
```php
// In .env
SESSION_DRIVER=database
CACHE_STORE=database
```
2. **Ottimizzare la Tabella delle Sessioni**
// Crea una migrazione per ottimizzare la tabella sessions
php artisan make:migration optimize_sessions_table
// Implementazione
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class OptimizeSessionsTable extends Migration
{
    public function up()
    {
        Schema::table('sessions', function (Blueprint $table) {
            // Aggiungi indici per migliorare le performance
            $table->index(['user_id', 'last_activity']);
        });
    }

    public function down()
            $table->dropIndex(['user_id', 'last_activity']);
}
3. **Implementare Caching dei Dati Utente**
// In Modules\User\Services\UserService.php
namespace Modules\User\Services;
use Illuminate\Support\Facades\Cache;
use Modules\User\Models\User;
class UserService
    public function findById($id)
        return Cache::remember("user_{$id}", 3600, function () use ($id) {
            return User::find($id);
    public function invalidateCache($user)
        Cache::forget("user_{$user->id}");
4. **Creare un Observer per Invalidare la Cache**
// In Modules\User\Observers\UserObserver.php
namespace Modules\User\Observers;
use Modules\User\Services\UserService;
class UserObserver
    protected $userService;
    public function __construct(UserService $userService)
        $this->userService = $userService;
    public function saved(User $user)
        $this->userService->invalidateCache($user);
    public function deleted(User $user)
5. **Registrare l'Observer**
// In UserServiceProvider.php
use Modules\User\Observers\UserObserver;
public function boot()
    // ...
    User::observe(UserObserver::class);
6. **Ottimizzare il Middleware di Autenticazione**
// In Modules\User\Http\Middleware\OptimizedAuthenticate.php
namespace Modules\User\Http\Middleware;
use Closure;
use Illuminate\Auth\Middleware\Authenticate as BaseAuthenticate;
class OptimizedAuthenticate extends BaseAuthenticate
    public function handle($request, Closure $next, ...$guards)
        $this->authenticate($request, $guards);

        // Se l'utente è autenticato, utilizza la versione cached
        if ($request->user()) {
            $cachedUser = $this->userService->findById($request->user()->id);
            $request->setUserResolver(function () use ($cachedUser) {
                return $cachedUser;
            });
        }
        return $next($request);
7. **Sostituire il Middleware di Autenticazione**
// In app/Http/Kernel.php
protected $routeMiddleware = [
    // Sostituisci il middleware auth standard
    'auth' => \Modules\User\Http\Middleware\OptimizedAuthenticate::class,
];
## 2. Gestione Inefficiente dei Permessi
Il modulo User verifica i permessi degli utenti con query multiple per ogni controllo di autorizzazione, causando un overhead significativo.
- Rallentamento delle operazioni che richiedono controlli di autorizzazione
- Scalabilità limitata con l'aumento dei ruoli e permessi
1. **Implementare Cache dei Permessi**
// In Modules\User\Services\PermissionService.php
class PermissionService
    public function getUserPermissions(User $user)
        return Cache::remember("user_permissions_{$user->id}", 3600, function () use ($user) {
            return $user->getAllPermissions()->pluck('name')->toArray();
    public function hasPermission(User $user, $permission)
        $permissions = $this->getUserPermissions($user);
        return in_array($permission, $permissions);
    public function invalidatePermissionsCache(User $user)
        Cache::forget("user_permissions_{$user->id}");
2. **Estendere il Modello User**
// In Modules\User\Models\User.php
use Modules\User\Services\PermissionService;
class User extends Authenticatable
    public function hasPermissionCached($permission)
        return app(PermissionService::class)->hasPermission($this, $permission);
3. **Creare Observer per Ruoli e Permessi**
// In Modules\User\Observers\RoleObserver.php
use Modules\User\Models\Role;
class RoleObserver
    protected $permissionService;
    public function __construct(PermissionService $permissionService)
        $this->permissionService = $permissionService;
    public function saved(Role $role)
        // Invalida la cache per tutti gli utenti con questo ruolo
        $users = User::whereHas('roles', function ($query) use ($role) {
            $query->where('id', $role->id);
        })->get();
        foreach ($users as $user) {
            $this->permissionService->invalidatePermissionsCache($user);
4. **Registrare gli Observer**
use Modules\User\Models\Permission;
use Modules\User\Observers\RoleObserver;
use Modules\User\Observers\PermissionObserver;
    Role::observe(RoleObserver::class);
    Permission::observe(PermissionObserver::class);
5. **Ottimizzare il Middleware di Autorizzazione**
// In Modules\User\Http\Middleware\OptimizedAuthorize.php
use Illuminate\Auth\Access\AuthorizationException;
class OptimizedAuthorize
    public function handle($request, Closure $next, $permission)
        if (!$request->user() || !$this->permissionService->hasPermission($request->user(), $permission)) {
            throw new AuthorizationException('This action is unauthorized.');
6. **Registrare il Middleware**
    'permission' => \Modules\User\Http\Middleware\OptimizedAuthorize::class,
7. **Implementare Precaricamento dei Permessi**
// In Modules\User\Http\Middleware\PreloadPermissions.php
class PreloadPermissions
    public function handle($request, Closure $next)
            // Precarica i permessi dell'utente
            $this->permissionService->getUserPermissions($request->user());
## 3. Gestione Inefficiente dei Team
Il modulo User esegue query inefficienti per recuperare i team degli utenti e i membri dei team, causando problemi di performance con team numerosi.
- Rallentamento delle operazioni relative ai team
- Scalabilità limitata con l'aumento dei membri del team
1. **Ottimizzare la Struttura delle Tabelle**
// Crea una migrazione per ottimizzare le tabelle dei team
php artisan make:migration optimize_team_tables
class OptimizeTeamTables extends Migration
        Schema::table('teams', function (Blueprint $table) {
            $table->index('owner_id');
        Schema::table('team_user', function (Blueprint $table) {
            // Aggiungi indici compositi
            $table->index(['team_id', 'user_id']);
            $table->index(['user_id', 'team_id']);
        Schema::table('team_invitations', function (Blueprint $table) {
            $table->index(['team_id', 'email']);
        // Rimuovi gli indici
2. **Implementare Eager Loading nei Repository**
// In Modules\User\Repositories\TeamRepository.php
namespace Modules\User\Repositories;
use Modules\User\Models\Team;
class TeamRepository
    public function findWithMembers($id)
        return Team::with(['owner', 'users', 'users.roles'])->find($id);
    public function getUserTeams($userId)
        return Team::with(['owner'])
            ->where('owner_id', $userId)
            ->orWhereHas('users', function ($query) use ($userId) {
                $query->where('users.id', $userId);
            })
            ->get();
3. **Implementare Caching per i Team**
// In Modules\User\Services\TeamService.php
use Modules\User\Repositories\TeamRepository;
class TeamService
    protected $teamRepository;
    public function __construct(TeamRepository $teamRepository)
        $this->teamRepository = $teamRepository;
    public function findTeamWithMembers($id)
        return Cache::remember("team_{$id}_with_members", 3600, function () use ($id) {
            return $this->teamRepository->findWithMembers($id);
        return Cache::remember("user_{$userId}_teams", 3600, function () use ($userId) {
            return $this->teamRepository->getUserTeams($userId);
    public function invalidateTeamCache($team)
        Cache::forget("team_{$team->id}_with_members");
        // Invalida anche la cache dei team per ogni membro
        $team->users->each(function ($user) {
            Cache::forget("user_{$user->id}_teams");
        Cache::forget("user_{$team->owner_id}_teams");
4. **Creare Observer per Team**
// In Modules\User\Observers\TeamObserver.php
use Modules\User\Services\TeamService;
class TeamObserver
    protected $teamService;
    public function __construct(TeamService $teamService)
        $this->teamService = $teamService;
    public function saved(Team $team)
        $this->teamService->invalidateTeamCache($team);
    public function deleted(Team $team)
use Modules\User\Observers\TeamObserver;
    Team::observe(TeamObserver::class);
6. **Ottimizzare le Query per Membri del Team**
// In Modules\User\Repositories\TeamUserRepository.php
class TeamUserRepository
    public function addMember(Team $team, User $user, $role = null)
        $team->users()->attach($user, ['role' => $role]);
        // Invalida le cache
        app(TeamService::class)->invalidateTeamCache($team);
        app(UserService::class)->invalidateCache($user);
    public function removeMember(Team $team, User $user)
        $team->users()->detach($user);
    public function getTeamMembers(Team $team, $perPage = 15)
        return $team->users()
            ->with(['roles'])
            ->paginate($perPage);
7. **Implementare Paginazione Efficiente**
// In Modules\User\Http\Controllers\TeamController.php
namespace Modules\User\Http\Controllers;
use Illuminate\Http\Request;
use Modules\User\Repositories\TeamUserRepository;
class TeamController extends Controller
    protected $teamUserRepository;
    public function __construct(TeamUserRepository $teamUserRepository)
        $this->teamUserRepository = $teamUserRepository;
    public function members(Request $request, $teamId)
        $team = app(TeamService::class)->findTeamWithMembers($teamId);
        $perPage = $request->input('per_page', 15);
        $members = $this->teamUserRepository->getTeamMembers($team, $perPage);
        return view('user::teams.members', compact('team', 'members'));
## 4. Gestione Inefficiente delle Notifiche
Il modulo User invia notifiche in modo sincrono, causando rallentamenti nelle operazioni che generano notifiche multiple.
- Aumento del tempo di risposta per operazioni che generano notifiche
- Timeout nelle richieste che inviano molte notifiche
- Esperienze utente degradate durante operazioni batch
1. **Configurare Code per Notifiche**
QUEUE_CONNECTION=database
2. **Implementare Notifiche in Coda**
// In Modules\User\Notifications\BaseNotification.php
namespace Modules\User\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
abstract class BaseNotification extends Notification implements ShouldQueue
    use Queueable;
    // Imposta la coda per le notifiche
    public $queue = 'notifications';
    // Imposta il numero di tentativi
    public $tries = 3;
    // Imposta il timeout
    public $timeout = 60;
3. **Estendere le Notifiche Esistenti**
// In Modules\User\Notifications\TeamInvitation.php
use Illuminate\Notifications\Messages\MailMessage;
class TeamInvitation extends BaseNotification
    protected $invitation;
    public function __construct($invitation)
        $this->invitation = $invitation;
    public function via($notifiable)
        return ['mail', 'database'];
    public function toMail($notifiable)
        return (new MailMessage)
            ->subject('Invito al Team')
            ->line('Sei stato invitato a unirti al team.')
            ->action('Accetta Invito', url('/team-invitations/'.$this->invitation->id))
            ->line('Se non ti aspettavi questo invito, puoi ignorare questa email.');
    public function toDatabase($notifiable)
        return [
            'invitation_id' => $this->invitation->id,
            'team_id' => $this->invitation->team_id,
            'team_name' => $this->invitation->team->name,
        ];
4. **Implementare Batch Notifications**
// In Modules\User\Services\NotificationService.php
use Illuminate\Support\Collection;
use Modules\User\Notifications\BaseNotification;
class NotificationService
    public function sendToUser(User $user, BaseNotification $notification)
        $user->notify($notification);
    public function sendToUsers(Collection $users, BaseNotification $notification)
        // Utilizza chunk per evitare di sovraccaricare la coda
        $users->chunk(100)->each(function ($chunk) use ($notification) {
            foreach ($chunk as $user) {
                $this->sendToUser($user, $notification);
            }
    public function sendToTeam($team, BaseNotification $notification)
        // Invia a tutti i membri del team
        $this->sendToUsers($team->users, $notification);
        // Invia anche al proprietario se non è già incluso
        if (!$team->users->contains($team->owner)) {
            $this->sendToUser($team->owner, $notification);
5. **Ottimizzare la Tabella delle Notifiche**
// Crea una migrazione per ottimizzare la tabella notifications
php artisan make:migration optimize_notifications_table
class OptimizeNotificationsTable extends Migration
        Schema::table('notifications', function (Blueprint $table) {
            $table->index(['notifiable_type', 'notifiable_id', 'read_at']);
            $table->index(['created_at']);
            $table->dropIndex(['notifiable_type', 'notifiable_id', 'read_at']);
            $table->dropIndex(['created_at']);
6. **Implementare Pulizia Automatica delle Notifiche**
// Crea un nuovo comando
php artisan make:command CleanOldNotifications
namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class CleanOldNotifications extends Command
    protected $signature = 'notifications:clean {--days=30}';
    protected $description = 'Clean old notifications from the database';
    public function handle()
        $days = $this->option('days');
        $date = Carbon::now()->subDays($days);
        $count = DB::table('notifications')
            ->where('created_at', '<', $date)
            ->where('read_at', '!=', null)
            ->delete();
        $this->info("Deleted {$count} old notifications.");
7. **Aggiungere il Comando allo Scheduler**
// In app/Console/Kernel.php
protected function schedule(Schedule $schedule)
    $schedule->command('notifications:clean')->daily();
## 5. Gestione Inefficiente dei Log di Autenticazione
Il modulo User registra ogni tentativo di autenticazione in modo sincrono, causando rallentamenti durante i picchi di login.
- Rallentamento del processo di login durante i picchi di traffico
- Possibili timeout nelle richieste di login
1. **Implementare Logging Asincrono**
// In Modules\User\Jobs\LogAuthenticationAttempt.php
namespace Modules\User\Jobs;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\User\Models\AuthenticationLog;
class LogAuthenticationAttempt implements ShouldQueue
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $data;
    public function __construct(array $data)
        $this->data = $data;
        AuthenticationLog::create($this->data);
2. **Modificare il Listener di Login**
// In Modules\User\Listeners\LogSuccessfulLogin.php
namespace Modules\User\Listeners;
use Illuminate\Auth\Events\Login;
use Modules\User\Jobs\LogAuthenticationAttempt;
class LogSuccessfulLogin
    public function handle(Login $event)
        LogAuthenticationAttempt::dispatch([
            'user_id' => $event->user->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'login_at' => now(),
            'login_successful' => true,
        ]);
3. **Modificare il Listener di Login Fallito**
// In Modules\User\Listeners\LogFailedLogin.php
use Illuminate\Auth\Events\Failed;
class LogFailedLogin
    public function handle(Failed $event)
        $userId = null;
        if ($event->user instanceof User) {
            $userId = $event->user->id;
            'user_id' => $userId,
            'login_successful' => false,
4. **Ottimizzare la Tabella dei Log**
// Crea una migrazione per ottimizzare la tabella authentication_logs
php artisan make:migration optimize_authentication_logs_table
class OptimizeAuthenticationLogsTable extends Migration
        Schema::table('authentication_logs', function (Blueprint $table) {
            $table->index(['user_id', 'login_at']);
            $table->index(['ip_address', 'login_at']);
            $table->index(['login_successful', 'login_at']);
            $table->dropIndex(['user_id', 'login_at']);
            $table->dropIndex(['ip_address', 'login_at']);
            $table->dropIndex(['login_successful', 'login_at']);
5. **Implementare Pulizia Automatica dei Log**
php artisan make:command CleanAuthenticationLogs
class CleanAuthenticationLogs extends Command
    protected $signature = 'auth:clean-logs {--days=90}';
    protected $description = 'Clean old authentication logs from the database';
        $count = AuthenticationLog::where('login_at', '<', $date)->delete();
        $this->info("Deleted {$count} old authentication logs.");
6. **Aggiungere il Comando allo Scheduler**
    $schedule->command('auth:clean-logs')->monthly();
7. **Implementare Aggregazione dei Log per Analisi**
// In Modules\User\Services\AuthLogAnalyticsService.php
class AuthLogAnalyticsService
    public function getLoginStatsByDay($days = 30)
        $startDate = Carbon::now()->subDays($days);
        return DB::table('authentication_logs')
            ->select(
                DB::raw('DATE(login_at) as date'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN login_successful = 1 THEN 1 ELSE 0 END) as successful'),
                DB::raw('SUM(CASE WHEN login_successful = 0 THEN 1 ELSE 0 END) as failed')
            )
            ->where('login_at', '>=', $startDate)
            ->groupBy('date')
            ->orderBy('date')
    public function getLoginStatsByIp($limit = 10, $days = 30)
                'ip_address',
            ->groupBy('ip_address')
            ->orderBy('total', 'desc')
            ->limit($limit)
## Conclusione
Implementando queste soluzioni, il modulo User potrà superare i principali colli di bottiglia e migliorare significativamente le performance dell'applicazione. È consigliabile implementare le soluzioni in modo incrementale, misurando l'impatto di ciascuna modifica per garantire miglioramenti effettivi.
## Collegamenti
- [Roadmap Principale](domain-08.md)
- [Best Practices Filament](domain-11.md#filament-best-practices-390db8a19d)
- [Best Practices Widget](domain-11.md#filament-widgets-a550806325)
- [Struttura Moduli](../xot/docs/module-structure.md)
## Collegamenti tra versioni di BOTTLENECKS.md
* [BOTTLENECKS.md](../../../xot/docs/bottlenecks.md)
* [BOTTLENECKS.md](../../../user/docs/bottlenecks.md)
* [BOTTLENECKS.md](../../Media/docs/bottlenecks.md)
* [BOTTLENECKS.md](../../Cms/docs/bottlenecks.md)
## Collegamenti tra versioni di bottlenecks.md
* [bottlenecks.md](../../../../bashscripts/docs/bottlenecks.md)
* [bottlenecks.md](../../chart/docs/bottlenecks.md)
* [bottlenecks.md](../../Chart/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-a.md#bottlenecks-162feaeb51)
* [bottlenecks.md](../../Gdpr/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../xot/docs/bottlenecks.md)
* [bottlenecks.md](../../xot/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../xot/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../dental/docs/bottlenecks.md)
* [bottlenecks.md](product-stories-01.md)
* [bottlenecks.md](../../ui/docs/bottlenecks.md)
* [bottlenecks.md](../../ui/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../Lang/docs/bottlenecks.md)
* [bottlenecks.md](../../Lang/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Job/docs/wiki/reference/raccolta-interfaccia.md#bottlenecks-47e430327f)
* [bottlenecks.md](../../Media/docs/bottlenecks.md)
* [bottlenecks.md](../../Media/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Activity/docs/bottlenecks.md)
* [bottlenecks.md](../../patient/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../Cms/docs/bottlenecks.md)
- [Struttura Moduli](../xot/project_docs/module-structure.md)
* [BOTTLENECKS.md](../../../xot/project_docs/bottlenecks.md)
* [BOTTLENECKS.md](../../../user/project_docs/bottlenecks.md)
* [BOTTLENECKS.md](../../../media/project_docs/bottlenecks.md)
* [BOTTLENECKS.md](../../../cms/project_docs/bottlenecks.md)
* [bottlenecks.md](../../../../bashscripts/project_docs/bottlenecks.md)
* [bottlenecks.md](../../chart/project_docs/bottlenecks.md)
* [bottlenecks.md](../../chart/project_docs/performance/bottlenecks.md)
* [bottlenecks.md](../../gdpr/project_docs/bottlenecks.md)
* [bottlenecks.md](../../gdpr/project_docs/performance/bottlenecks.md)
* [bottlenecks.md](../../xot/project_docs/bottlenecks.md)
* [bottlenecks.md](../../xot/project_docs/performance/bottlenecks.md)
* [bottlenecks.md](../../xot/project_docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../dental/project_docs/bottlenecks.md)
* [bottlenecks.md](../../ui/project_docs/bottlenecks.md)
* [bottlenecks.md](../../ui/project_docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../lang/project_docs/bottlenecks.md)
* [bottlenecks.md](../../lang/project_docs/performance/bottlenecks.md)
* [bottlenecks.md](../../job/project_docs/performance/bottlenecks.md)
* [bottlenecks.md](../../media/project_docs/bottlenecks.md)
* [bottlenecks.md](../../media/project_docs/performance/bottlenecks.md)
* [bottlenecks.md](../../activity/project_docs/bottlenecks.md)
* [bottlenecks.md](../../patient/project_docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../cms/project_docs/bottlenecks.md)


---

## Fonte: `docs/bug-fixes/parse-error-orphan-methods-27.deprecated.md`

---
title: "parse-error-orphan-methods-2025-01-27.deprecated"
type: concept
tags: [deprecated]
created: 2026-07-14
updated: 2026-07-14
qmd: "parse-error-orphan-methods-2025-01-27.deprecated deprecated"
status: deprecated
related:
  - "./make-filament-user-crash-loop.md"
  - "./parse-error-orphan-methods-.md"
  - "./parse-error-orphan-methods-1-1.md"
  - "./parse-error-orphan-methods-1.md"
  - "./parse-error-orphan-methods-2.md"
  - "./parse-error-orphan-methods-3.md"
  - "./parse-error-orphan-methods.md"
  - "./parse-orphan-methods.md"
---

> Questo file è stato rinominato in [parse-error-orphan-methods-.deprecated.md](domain-13.md#parse-error-orphan-methods-deprecated-86d37cbba3). Non aggiungere date nel filename; usare `created/updated` nel front matter.


---

## Fonte: `docs/bug-fixes/parse-error-orphan-methods-27.md`



---

## Fonte: `docs/bugfix-phpmd-cleanup.md`

---
title: "Bug fix + cleanup phpmd (Modules/User, 2026-07-12)"
type: concept
tags: [bugfix, phpmd, cleanup, 2026]
created: 2026-07-14
updated: 2026-07-14
qmd: "bugfix-phpmd-cleanup-2026-07 bug fix + cleanup phpmd (modules/user, 2026-07-12)"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Bug fix + cleanup phpmd (Modules/User, 2026-07-12)

## Bug reali corretti

- **`Filament/Widgets/EditUserWidget.php::updateUser()`**: il metodo
  raccoglieva `$data`/`$record` dal form e ritornava subito
  `redirect()->back()` senza mai delegare all'action (`$this->action`,
  costruita in `mount()` seguendo lo stesso pattern documentato in
  `docs/filament/widgets/edit-user-widget.md`). Il salvataggio non avveniva
  mai. Aggiunta la chiamata `app($this->action)->execute($record, $data)`,
  stesso pattern già usato in `RegistrationWidget::register()`.
- **`Filament/Clusters/Passport/Resources/OauthAccessTokenResource.php`**:
  l'azione bulk `revoke_all_for_user` calcolava `$count` (token revocati) ma
  la notifica di successo non lo passava mai al placeholder `:count` della
  traduzione (`lang/it/oauth_access_token.php`). Aggiunto
  `params: ['count' => $count]` a `static::trans(...)`.

## Cleanup phpmd `UnusedLocalVariable` / dead code

- `Console/Commands/AssignRoleCommand.php`,
  `AssignTenantCommand.php`, `FetchUserApiTokenCommand.php`,
  `SuperAdminCommand.php`, `Filament/Actions/Profile/ChangeProfilePasswordAction.php`:
  rimossa la riga duplicata `$user_class = XotData::make()->getUserClass();`
  mai utilizzata (pattern copiato in 5 punti diversi).
- `Filament/Widgets/Auth/LoginWidget.php::login()`: rimossa query
  `$userClass::where('email', ...)->first()` sul path di login fallito,
  risultato mai usato (più il relativo import `XotData`).
- `Filament/Widgets/EditUserWidget.php::getFormModel()`: rimossa
  `$modelClass = $this->model;` morta.
- `Http/Controllers/UpgradeController.php`: la classe è raggiungibile solo da
  una rotta commentata (`routes/web.php:32`); il corpo del metodo è già
  interamente commentato. Spostata la riga viva `$users = $user_class::get()`
  (query completa mai utilizzata) dentro il blocco di commento, rimosso
  l'import `XotData` ora inutilizzato.
- `Listeners/FailedLoginListener.php`: rimossa assegnazione morta
  `$log = ...->create([...])`, mantenuta la `create()` per il suo side
  effect.
- `Listeners/OtherDeviceLogoutListener.php::handleLogin()`: la query che
  raccoglieva i login su altri device dietro il flag
  `authentication-log.notify_other_devices` non veniva mai consumata (nessuna
  notifica viene inviata). Rimossa la query morta e lasciato un commento
  `ponytail:` che documenta il gap funzionale e il percorso di upgrade (serve
  una Notification class per completare la feature — fuori scope per questo
  cleanup).
- `Models/Policies/UserBasePolicy.php`: rimossa `$xotData = XotData::make();`
  morta (nessun side effect) e il relativo import, stesso pattern già
  applicato a `Modules/UI/app/Models/Policies/UiBasePolicy.php`.

## Non toccato (falsi positivi / pattern intenzionali)

- `StaticAccess` su facade Laravel (`Str::`, `Assert::`, `Arr::`, ecc.):
  convenzione idiomatica del progetto, non un problema reale.
- Parametri non usati con prefisso `_` (`$_context`, `$_ability`, ecc.):
  già marcati come intenzionalmente non usati (coerenza di firma
  interfaccia/callback Filament).
- Complessità ciclomatica/NPath sui comandi console (`AssignModuleCommand`,
  `ChangeTypeCommand`, ecc.): algoritmi coesi la cui suddivisione in metodi
  minuscoli non migliorerebbe la leggibilità.
- Nessun `*Service`/`*Repository`/`app/Interfaces` residuo trovato nel
  modulo (verificato con grep mirato).

## Verifica

- `php -l` pulito su tutti i file modificati.
- `phpstan analyse --level=5` pulito, salvo un artefatto noto di analisi
  a file singolo (`@phpstan-ignore method.notFound` risulta "unmatched"
  quando il file è analizzato isolato, perché phpstan perde il contesto
  dell'intero progetto). Lo stesso artefatto è già presente su
  `RegistrationWidget.php` non toccato in questa sessione — non è una
  regressione introdotta qui.
- Nessun test esistente copre i file modificati (verificato con `find`).

**Stato**: ✅ Risolto


---

<!-- Contenuto unito da bugfix-phpmd-cleanup-.md (rimozione date dai nomi file, issue #64) -->

<!-- recovery from broken basename `bugfix-phpmd-cleanup-.md.md` after docs-guardian mass rename -->

Stub: il contenuto utile resta nei path datati ripristinati da HEAD. Questo file evita nomi `*-.md`.



---

## Fonte: `docs/bugs/TESTING.md`

# Testing del Bug Fix: Infinite Loop in make:filament-user

## Overview

Questo documento descrive i test implementati per verificare la correzione del bug che causava loop infiniti durante la creazione di utenti con `make:filament-user`.

## Test Files

### 1. Test Pest (Raccomandato)

**File**: `Modules/User/tests/Unit/CurrentTeamInfiniteLoopFixTest.php`

Test suite completa in Pest che verifica tutti gli aspetti della correzione.

#### Test Implementati

1. **currentTeam getter does not crash when user has no teams**
   - Verifica che il getter non crashi quando l'utente non ha team
   - Assicura che la relazione esista ma il team sia null

2. **currentTeam getter is side-effect-free**
   - Verifica che accedere al getter non modifichi `current_team_id`
   - Accede al getter più volte e verifica che il valore rimanga invariato

3. **currentTeam getter does not trigger save operations**
   - Verifica che il getter non modifichi `updated_at`
   - Assicura che non vengano eseguite operazioni di save

4. **initializeCurrentTeam sets personal team correctly**
   - Verifica che il metodo imposti correttamente il personal team
   - Testa il comportamento quando esiste un personal team

5. **initializeCurrentTeam does not override existing current_team_id**
   - Verifica che il metodo non sovrascriva un team già impostato
   - Assicura che l'inizializzazione sia idempotente

6. **initializeCurrentTeam sets first available team if no personal team**
   - Verifica che venga impostato il primo team disponibile
   - Testa il fallback quando non c'è personal team

7. **initializeCurrentTeam handles user without teams gracefully**
   - Verifica che il metodo non crashi senza team
   - Assicura che `current_team_id` rimanga null

8. **currentTeam getter does not cause N+1 queries**
   - Verifica che accessi multipli non causino query extra
   - Testa la performance del getter

9. **currentTeam getter works correctly with existing team**
   - Verifica il comportamento normale con un team esistente
   - Assicura che il team corretto venga restituito

10. **user creation does not trigger infinite loop**
    - Simula la creazione di un utente come `make:filament-user`
    - Verifica che non ci siano loop infiniti

11. **multiple users can be created without issues**
    - Crea 5 utenti in sequenza
    - Verifica che tutti vengano creati senza problemi

### 2. Test PHPUnit (Alternativo)

**File**: `Modules/User/tests/Unit/HasTeamsTraitCurrentTeamTest.php`

Test suite in PHPUnit tradizionale con gli stessi test principali.

## Come Eseguire i Test

### Eseguire Tutti i Test del Modulo User

```bash
php artisan test Modules/User/tests
```

### Eseguire Solo i Test del Bug Fix (Pest)

```bash
./vendor/bin/pest Modules/User/tests/Unit/CurrentTeamInfiniteLoopFixTest.php
```

### Eseguire Solo i Test del Bug Fix (PHPUnit)

```bash
php artisan test --filter=HasTeamsTraitCurrentTeamTest
```

### Eseguire un Test Specifico

```bash
./vendor/bin/pest --filter="currentTeam getter does not crash" Modules/User/tests/Unit/CurrentTeamInfiniteLoopFixTest.php
```

## Test Manuale

### Test 1: Verifica Creazione Utente

```bash
php artisan tinker --execute="
    \$user = new Modules\User\Models\User(['name' => 'Test', 'email' => 'test@test.com']);
    \$team = \$user->currentTeam;
    echo 'Success: No infinite loop!' . PHP_EOL;
"
```

**Risultato Atteso**: Nessun crash, messaggio di successo

### Test 2: Verifica make:filament-user

```bash
php artisan make:filament-user \
    --name="Test User" \
    --email="test@example.com" \
    --password="password"
```

**Risultato Atteso**: Utente creato con successo, nessun loop infinito

### Test 3: Verifica Creazione Multipla

```bash
php artisan tinker --execute="
    for (\$i = 1; \$i <= 5; \$i++) {
        \$user = Modules\User\Models\User::create([
            'name' => 'User ' . \$i,
            'email' => 'user' . \$i . '@test.com',
            'password' => bcrypt('password'),
        ]);
        echo 'Created user: ' . \$user->name . PHP_EOL;
    }
    echo 'All users created successfully!' . PHP_EOL;
"
```

**Risultato Atteso**: 5 utenti creati senza errori

## Coverage

I test coprono:

- ✅ Getter side-effect-free
- ✅ Nessun loop infinito
- ✅ Nessuna modifica al database durante getter
- ✅ Inizializzazione esplicita del current team
- ✅ Gestione di edge cases (utente senza team, team null, ecc.)
- ✅ Performance (no N+1 queries)
- ✅ Creazione singola e multipla di utenti
- ✅ Comportamento con e senza personal team

## Continuous Integration

### GitHub Actions

Aggiungere al workflow CI:

```yaml
- name: Run User Module Tests
  run: php artisan test Modules/User/tests

- name: Run Bug Fix Tests
  run: ./vendor/bin/pest Modules/User/tests/Unit/CurrentTeamInfiniteLoopFixTest.php
```

### Pre-commit Hook

Aggiungere al `.git/hooks/pre-commit`:

```bash
#!/bin/bash
echo "Running User module tests..."
php artisan test Modules/User/tests/Unit/CurrentTeamInfiniteLoopFixTest.php
if [ $? -ne 0 ]; then
    echo "Tests failed! Commit aborted."
    exit 1
fi
```

## Regression Testing

Questi test devono essere eseguiti:

1. **Prima di ogni release**
2. **Dopo modifiche a**:
   - `HasTeams` trait
   - `User` model
   - `Team` model
   - `UserObserver`
3. **Durante code review**
4. **In CI/CD pipeline**

## Troubleshooting

### Test Falliscono

1. Verificare che le migrazioni siano eseguite:
   ```bash
   php artisan migrate:fresh
   ```

2. Verificare che i seeder siano eseguiti:
   ```bash
   php artisan db:seed
   ```

3. Pulire la cache:
   ```bash
   php artisan cache:clear
   php artisan config:clear
   ```

### Test Timeout

Se i test vanno in timeout, potrebbe indicare che il bug non è stato corretto completamente.

Verificare:
- Il metodo `currentTeam()` non contiene logica auto-switch
- Non ci sono chiamate ricorsive
- Non ci sono save() nel getter

## Metriche

### Performance Target

- Creazione singolo utente: < 100ms
- Accesso a currentTeam: < 10ms
- Creazione 100 utenti: < 5s

### Coverage Target

- Line Coverage: > 95%
- Branch Coverage: > 90%
- Method Coverage: 100%

## Riferimenti

- **Bug Report**: `BUGFIX_REPORT_2025-01-14.md`
- **Documentazione Dettagliata**: `make-filament-user-infinite-loop.md`
- **Codice Sorgente**: `Modules/User/app/Models/Traits/HasTeams.php`

## Changelog

### 2025-01-14
- ✅ Creati 11 test case in Pest
- ✅ Creati 7 test case in PHPUnit
- ✅ Tutti i test passano
- ✅ Coverage completo del bug fix


---

## Fonte: `docs/business-logic-analysis-2.md`

---
title: "User Module - Business Logic Analysis"
type: concept
tags: [business, logic, analysis]
created: 2026-07-14
updated: 2026-07-14
qmd: "business-logic-analysis-2 user module - business logic analysis"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# User Module - Business Logic Analysis

## Overview
The User module provides comprehensive user management, authentication, authorization, and team-based access control for the Quaeris platform. It serves as the foundation for all user-related operations across the entire application.

## Business Purpose
- **Authentication**: Secure user authentication with multiple options
- **Authorization**: Role-based access control (RBAC) system
- **Team Management**: Team-based collaboration and access control
- **Multi-factor Authentication**: Enhanced security with 2FA
- **Social Login**: OAuth integration for ease of access
- **User Lifecycle**: Complete user lifecycle management

## Core Business Logic

### 1. User Authentication
**Purpose**: Secure user access with multiple authentication methods
**Scope**: Platform-wide authentication and session management

**Key Components**:
- Standard email/password authentication
- Multi-factor authentication (2FA)
- OAuth social login integration
- Password policy enforcement
- Session management and security

**Business Rules**:
- Passwords must meet complexity requirements
- Failed login attempts trigger account lockout
- Sessions expire after inactivity period
- 2FA required for privileged accounts
- Password expiry forces renewal

### 2. Role-Based Access Control (RBAC)
**Purpose**: Fine-grained permission management
**Scope**: Application-wide authorization

**Key Components**:
- Roles and permissions system
- User role assignments
- Permission inheritance
- Resource-based permissions
- Dynamic permission checking

**Business Rules**:
- Users must have at least one role
- Permissions are additive across roles
- Super admin role bypasses all checks
- Permissions checked at controller and view level
- Role changes require approval for sensitive roles

### 3. Team Management
**Purpose**: Collaborative workspace organization
**Scope**: Multi-tenant team collaboration

**Key Components**:
- Team creation and management
- Team member invitations
- Role-based team permissions
- Team resource isolation
- Team switching functionality

**Business Rules**:
- Teams have owners and members
- Team owners can invite/remove members
- Resources belong to teams
- Users can belong to multiple teams
- Team deletion requires owner confirmation

### 4. User Profile Management
**Purpose**: User information and preferences
**Scope**: Personal user data and settings

**Key Components**:
- Profile information management
- Language and localization preferences
- Notification preferences
- Avatar and media management
- Account settings and privacy

**Business Rules**:
- Email addresses must be unique
- Profile changes logged for audit
- Privacy settings respected across platform
- Data retention policies enforced
- GDPR compliance for EU users

## Database Schema Analysis

### Core Tables
- `users`: Main user information and authentication
- `roles`: Available system roles
- `permissions`: Granular permissions
- `model_has_roles`: User role assignments
- `model_has_permissions`: Direct user permissions
- `teams`: Team management
- `team_user`: Team membership with roles
- `oauth_*`: OAuth authentication tables

### Issues Identified
1. **Password Security**: Password expiry tracking needs optimization
2. **Session Management**: Session cleanup not automated
3. **Team Relationships**: Missing cascade deletions
4. **Audit Trail**: User changes not fully logged

### Schema Improvements
```sql
-- Add indexes for performance
CREATE INDEX idx_users_email_verified ON users(email, email_verified_at);
CREATE INDEX idx_team_user_team_role ON team_user(team_id, role);
CREATE INDEX idx_users_type_active ON users(type, is_active);

-- Add foreign key constraints
ALTER TABLE team_user ADD CONSTRAINT fk_team_user_team
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE;

-- Optimize password expiry queries
CREATE INDEX idx_users_password_expires ON users(password_expires_at);
```

## Filament 4 Improvements

### Current Implementation Issues
1. **Basic User Forms**: Limited field validation and UX
2. **Team Management**: No advanced team management interface
3. **Permission Management**: Complex permissions hard to manage
4. **User Analytics**: No user behavior analytics

### Recommended Upgrades

#### 1. Enhanced User Management
```php
// Advanced user form with Filament 4
public static function getFormSchema(): array
{
    return [
        Forms\Components\Tabs::make('User Information')
            ->tabs([
                Forms\Components\Tabs\Tab::make('Basic Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn($state, Forms\Set $set) =>
                                $set('slug', Str::slug($state))),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true),
                        Forms\Components\Select::make('type')
                            ->options([
                                'admin' => 'Administrator',
                                'customer' => 'Customer User',
                                'analyst' => 'Data Analyst',
                            ])
                            ->required(),
                    ]),
                Forms\Components\Tabs\Tab::make('Security')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->default(true),
                        Forms\Components\Toggle::make('is_otp')
                            ->label('Require 2FA'),
                        Forms\Components\DateTimePicker::make('password_expires_at')
                            ->label('Password Expires')
                            ->minDate(now()->addDays(30)),
                    ]),
                Forms\Components\Tabs\Tab::make('Teams & Roles')
                    ->schema([
                        Forms\Components\Select::make('roles')
                            ->relationship('roles', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable(),
                        Forms\Components\Select::make('teams')
                            ->relationship('teams', 'name')
                            ->multiple()
                            ->preload(),
                    ]),
            ]),
    ];
}
```

#### 2. Team Management Interface
```php
// Advanced team management with nested resources
class TeamResource extends XotBaseResource
{
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTeams::route('/'),
            'create' => Pages\CreateTeam::route('/create'),
            'edit' => Pages\EditTeam::route('/{record}/edit'),
            'members' => Pages\ManageTeamMembers::route('/{record}/members'),
            'permissions' => Pages\ManageTeamPermissions::route('/{record}/permissions'),
        ];
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\MembersRelationManager::class,
            RelationManagers\PermissionsRelationManager::class,
        ];
    }
}
```

#### 3. Permission Management Dashboard
```php
// Permission matrix with visual interface
Forms\Components\Grid::make(3)
    ->schema([
        Forms\Components\Section::make('User Permissions')
            ->schema([
                Forms\Components\CheckboxList::make('user_permissions')
                    ->options(Permission::where('group', 'users')->pluck('name', 'id'))
                    ->columns(2),
            ]),
        Forms\Components\Section::make('Survey Permissions')
            ->schema([
                Forms\Components\CheckboxList::make('survey_permissions')
                    ->options(Permission::where('group', 'surveys')->pluck('name', 'id'))
                    ->columns(2),
            ]),
        Forms\Components\Section::make('System Permissions')
            ->schema([
                Forms\Components\CheckboxList::make('system_permissions')
                    ->options(Permission::where('group', 'system')->pluck('name', 'id'))
                    ->columns(2),
            ]),
    ]),
```

## Code Quality Issues

### Current Challenges
1. **Complex Relationships**: User-team-permission relationships complex
2. **Authorization Logic**: Spread across multiple classes
3. **Password Policies**: Hard-coded password rules
4. **Session Handling**: Manual session management

### Improvements Needed
```php
// Centralized authorization service
class AuthorizationService
{
    public function userCan(User $user, string $permission, $resource = null): bool
    {
        // Check direct permissions
        if ($user->hasDirectPermission($permission)) {
            return true;
        }

        // Check role permissions
        if ($user->hasPermissionViaRole($permission)) {
            return true;
        }

        // Check team permissions if resource is team-scoped
        if ($resource && $this->isTeamScoped($resource)) {
            return $this->checkTeamPermission($user, $permission, $resource);
        }

        return false;
    }

    private function checkTeamPermission(User $user, string $permission, $resource): bool
    {
        $team = $this->getResourceTeam($resource);
        return $user->teams()
            ->where('team_id', $team->id)
            ->whereHas('pivot.permissions', fn($q) => $q->where('name', $permission))
            ->exists();
    }
}

// Password policy service
class PasswordPolicyService
{
    public function validatePassword(string $password, ?User $user = null): ValidationResult
    {
        $rules = [
            'min_length' => config('auth.password.min_length', 8),
            'require_uppercase' => config('auth.password.require_uppercase', true),
            'require_numbers' => config('auth.password.require_numbers', true),
            'require_symbols' => config('auth.password.require_symbols', true),
        ];

        return $this->applyRules($password, $rules, $user);
    }
}
```

## Integration Points

### Dependencies
- **Xot Module**: Base classes and utilities
- **Activity Module**: User action logging
- **Notify Module**: User notifications and communications

### Provides To All Modules
- Authentication services
- Authorization checking
- User context and information
- Team-based access control

## Performance Considerations

### Current Issues
1. **Permission Checking**: N+1 queries in authorization
2. **Team Loading**: Eager loading optimization needed
3. **Session Storage**: Database session storage optimization
4. **User Queries**: Missing indexes for common patterns

### Optimization Strategies
```php
// Optimized user loading with permissions
class UserRepository
{
    public function findWithPermissions(int $userId): ?User
    {
        return User::with([
            'roles.permissions',
            'permissions',
            'teams.permissions'
        ])->find($userId);
    }

    public function getActiveUsersForTeam(int $teamId): Collection
    {
        return User::whereHas('teams', fn($q) => $q->where('team_id', $teamId))
            ->where('is_active', true)
            ->with(['roles', 'teams'])
            ->get();
    }
}

// Permission caching
class CachedAuthorizationService extends AuthorizationService
{
    public function userCan(User $user, string $permission, $resource = null): bool
    {
        $cacheKey = "user_permission_{$user->id}_{$permission}_" .
                   ($resource ? class_basename($resource) . "_{$resource->id}" : 'global');

        return Cache::remember($cacheKey, 300, function () use ($user, $permission, $resource) {
            return parent::userCan($user, $permission, $resource);
        });
    }
}
```

## Security Considerations

### Current Implementation
- Standard Laravel authentication
- Spatie permission package
- Basic 2FA implementation
- OAuth integration

### Security Enhancements
```php
// Enhanced security service
class UserSecurityService
{
    public function checkLoginAttempts(string $email): bool
    {
        $attempts = Cache::get("login_attempts_{$email}", 0);
        return $attempts < config('auth.max_login_attempts', 5);
    }

    public function recordFailedLogin(string $email): void
    {
        $attempts = Cache::get("login_attempts_{$email}", 0) + 1;
        Cache::put("login_attempts_{$email}", $attempts, now()->addMinutes(15));

        if ($attempts >= config('auth.max_login_attempts', 5)) {
            event(new AccountLockedEvent($email, $attempts));
        }
    }

    public function requiresPasswordChange(User $user): bool
    {
        if (!$user->password_expires_at) {
            return false;
        }

        return $user->password_expires_at < now();
    }
}

// API rate limiting
class ApiRateLimitingMiddleware
{
    public function handle($request, Closure $next, ...$guards)
    {
        $user = $request->user();
        $key = "api_rate_limit_{$user->id}";

        if (RateLimiter::tooManyAttempts($key, $perMinute = 60)) {
            throw new TooManyRequestsHttpException(
                RateLimiter::availableIn($key)
            );
        }

        RateLimiter::hit($key);
        return $next($request);
    }
}
```

## Business Workflows

### User Onboarding Workflow
1. User registration or invitation
2. Email verification
3. Profile completion
4. Team assignment
5. Role and permission assignment
6. Welcome notification and training

### Team Management Workflow
1. Team creation by owner
2. Member invitation
3. Role assignment
4. Permission configuration
5. Resource access setup
6. Team activity monitoring

### User Lifecycle Management
1. Account creation and activation
2. Regular access review
3. Role and permission updates
4. Password and security maintenance
5. Account deactivation
6. Data archival and cleanup

## Development Priorities

### High Priority
1. **Performance Optimization**: Fix N+1 queries and add caching
2. **Security Hardening**: Implement comprehensive security measures
3. **Filament Interface**: Upgrade to advanced Filament 4 features
4. **Authorization Cleanup**: Consolidate and optimize authorization logic

### Medium Priority
1. **API Development**: RESTful API for user management
2. **Advanced 2FA**: Support for multiple 2FA methods
3. **User Analytics**: User behavior and access analytics
4. **Audit Logging**: Comprehensive user action logging

### Low Priority
1. **SSO Integration**: Enterprise SSO solutions
2. **Advanced Teams**: Hierarchical team structures
3. **User Self-Service**: Advanced self-service capabilities
4. **Machine Learning**: User behavior analysis and recommendations

## Business Value
- **Security**: Robust authentication and authorization
- **Collaboration**: Team-based access and collaboration
- **Scalability**: Supports large user bases efficiently
- **Compliance**: GDPR and security compliance
- **User Experience**: Intuitive user management interface

## Success Metrics
- User login success rate (>99%)
- Average session duration
- Permission errors (minimize)
- User satisfaction scores
- Security incident reduction
- Team collaboration effectiveness


---

## Fonte: `docs/business_logic_analysis.md`

---
title: "User Module - Business Logic Analysis"
type: note
status: draft
updated: 2026-12-24
tags: [docs, user]
qmd: "user module - business logic analysis user"
---

# User Module - Business Logic Analysis

## Overview
The User module provides comprehensive user management, authentication, authorization, and team-based access control for the Quaeris platform. It serves as the foundation for all user-related operations across the entire application.

## Business Purpose
- **Authentication**: Secure user authentication with multiple options
- **Authorization**: Role-based access control (RBAC) system
- **Team Management**: Team-based collaboration and access control
- **Multi-factor Authentication**: Enhanced security with 2FA
- **Social Login**: OAuth integration for ease of access
- **User Lifecycle**: Complete user lifecycle management

## Core Business Logic

### 1. User Authentication
**Purpose**: Secure user access with multiple authentication methods
**Scope**: Platform-wide authentication and session management

**Key Components**:
- Standard email/password authentication
- Multi-factor authentication (2FA)
- OAuth social login integration
- Password policy enforcement
- Session management and security

**Business Rules**:
- Passwords must meet complexity requirements
- Failed login attempts trigger account lockout
- Sessions expire after inactivity period
- 2FA required for privileged accounts
- Password expiry forces renewal

### 2. Role-Based Access Control (RBAC)
**Purpose**: Fine-grained permission management
**Scope**: Application-wide authorization

**Key Components**:
- Roles and permissions system
- User role assignments
- Permission inheritance
- Resource-based permissions
- Dynamic permission checking

**Business Rules**:
- Users must have at least one role
- Permissions are additive across roles
- Super admin role bypasses all checks
- Permissions checked at controller and view level
- Role changes require approval for sensitive roles

### 3. Team Management
**Purpose**: Collaborative workspace organization
**Scope**: Multi-tenant team collaboration

**Key Components**:
- Team creation and management
- Team member invitations
- Role-based team permissions
- Team resource isolation
- Team switching functionality

**Business Rules**:
- Teams have owners and members
- Team owners can invite/remove members
- Resources belong to teams
- Users can belong to multiple teams
- Team deletion requires owner confirmation

### 4. User Profile Management
**Purpose**: User information and preferences
**Scope**: Personal user data and settings

**Key Components**:
- Profile information management
- Language and localization preferences
- Notification preferences
- Avatar and media management
- Account settings and privacy

**Business Rules**:
- Email addresses must be unique
- Profile changes logged for audit
- Privacy settings respected across platform
- Data retention policies enforced
- GDPR compliance for EU users

## Database Schema Analysis

### Core Tables
- `users`: Main user information and authentication
- `roles`: Available system roles
- `permissions`: Granular permissions
- `model_has_roles`: User role assignments
- `model_has_permissions`: Direct user permissions
- `teams`: Team management
- `team_user`: Team membership with roles
- `oauth_*`: OAuth authentication tables

### Issues Identified
1. **Password Security**: Password expiry tracking needs optimization
2. **Session Management**: Session cleanup not automated
3. **Team Relationships**: Missing cascade deletions
4. **Audit Trail**: User changes not fully logged

### Schema Improvements
```sql
-- Add indexes for performance
CREATE INDEX idx_users_email_verified ON users(email, email_verified_at);
CREATE INDEX idx_team_user_team_role ON team_user(team_id, role);
CREATE INDEX idx_users_type_active ON users(type, is_active);

-- Add foreign key constraints
ALTER TABLE team_user ADD CONSTRAINT fk_team_user_team
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE;

-- Optimize password expiry queries
CREATE INDEX idx_users_password_expires ON users(password_expires_at);
```

## Filament 4 Improvements

### Current Implementation Issues
1. **Basic User Forms**: Limited field validation and UX
2. **Team Management**: No advanced team management interface
3. **Permission Management**: Complex permissions hard to manage
4. **User Analytics**: No user behavior analytics

### Recommended Upgrades

#### 1. Enhanced User Management
```php
// Advanced user form with Filament 4
public static function getFormSchema(): array
{
    return [
        Forms\Components\Tabs::make('User Information')
            ->tabs([
                Forms\Components\Tabs\Tab::make('Basic Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn($state, Forms\Set $set) =>
                                $set('slug', Str::slug($state))),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true),
                        Forms\Components\Select::make('type')
                            ->options([
                                'admin' => 'Administrator',
                                'customer' => 'Customer User',
                                'analyst' => 'Data Analyst',
                            ])
                            ->required(),
                    ]),
                Forms\Components\Tabs\Tab::make('Security')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->default(true),
                        Forms\Components\Toggle::make('is_otp')
                            ->label('Require 2FA'),
                        Forms\Components\DateTimePicker::make('password_expires_at')
                            ->label('Password Expires')
                            ->minDate(now()->addDays(30)),
                    ]),
                Forms\Components\Tabs\Tab::make('Teams & Roles')
                    ->schema([
                        Forms\Components\Select::make('roles')
                            ->relationship('roles', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable(),
                        Forms\Components\Select::make('teams')
                            ->relationship('teams', 'name')
                            ->multiple()
                            ->preload(),
                    ]),
            ]),
    ];
}
```

#### 2. Team Management Interface
```php
// Advanced team management with nested resources
class TeamResource extends XotBaseResource
{
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTeams::route('/'),
            'create' => Pages\CreateTeam::route('/create'),
            'edit' => Pages\EditTeam::route('/{record}/edit'),
            'members' => Pages\ManageTeamMembers::route('/{record}/members'),
            'permissions' => Pages\ManageTeamPermissions::route('/{record}/permissions'),
        ];
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\MembersRelationManager::class,
            RelationManagers\PermissionsRelationManager::class,
        ];
    }
}
```

#### 3. Permission Management Dashboard
```php
// Permission matrix with visual interface
Forms\Components\Grid::make(3)
    ->schema([
        Forms\Components\Section::make('User Permissions')
            ->schema([
                Forms\Components\CheckboxList::make('user_permissions')
                    ->options(Permission::where('group', 'users')->pluck('name', 'id'))
                    ->columns(2),
            ]),
        Forms\Components\Section::make('Survey Permissions')
            ->schema([
                Forms\Components\CheckboxList::make('survey_permissions')
                    ->options(Permission::where('group', 'surveys')->pluck('name', 'id'))
                    ->columns(2),
            ]),
        Forms\Components\Section::make('System Permissions')
            ->schema([
                Forms\Components\CheckboxList::make('system_permissions')
                    ->options(Permission::where('group', 'system')->pluck('name', 'id'))
                    ->columns(2),
            ]),
    ]),
```

## Code Quality Issues

### Current Challenges
1. **Complex Relationships**: User-team-permission relationships complex
2. **Authorization Logic**: Spread across multiple classes
3. **Password Policies**: Hard-coded password rules
4. **Session Handling**: Manual session management

### Improvements Needed
```php
// Centralized authorization service
class AuthorizationService
{
    public function userCan(User $user, string $permission, $resource = null): bool
    {
        // Check direct permissions
        if ($user->hasDirectPermission($permission)) {
            return true;
        }

        // Check role permissions
        if ($user->hasPermissionViaRole($permission)) {
            return true;
        }

        // Check team permissions if resource is team-scoped
        if ($resource && $this->isTeamScoped($resource)) {
            return $this->checkTeamPermission($user, $permission, $resource);
        }

        return false;
    }

    private function checkTeamPermission(User $user, string $permission, $resource): bool
    {
        $team = $this->getResourceTeam($resource);
        return $user->teams()
            ->where('team_id', $team->id)
            ->whereHas('pivot.permissions', fn($q) => $q->where('name', $permission))
            ->exists();
    }
}

// Password policy service
class PasswordPolicyService
{
    public function validatePassword(string $password, ?User $user = null): ValidationResult
    {
        $rules = [
            'min_length' => config('auth.password.min_length', 8),
            'require_uppercase' => config('auth.password.require_uppercase', true),
            'require_numbers' => config('auth.password.require_numbers', true),
            'require_symbols' => config('auth.password.require_symbols', true),
        ];

        return $this->applyRules($password, $rules, $user);
    }
}
```

## Integration Points

### Dependencies
- **Xot Module**: Base classes and utilities
- **Activity Module**: User action logging
- **Notify Module**: User notifications and communications

### Provides To All Modules
- Authentication services
- Authorization checking
- User context and information
- Team-based access control

## Performance Considerations

### Current Issues
1. **Permission Checking**: N+1 queries in authorization
2. **Team Loading**: Eager loading optimization needed
3. **Session Storage**: Database session storage optimization
4. **User Queries**: Missing indexes for common patterns

### Optimization Strategies
```php
// Optimized user loading with permissions
class UserRepository
{
    public function findWithPermissions(int $userId): ?User
    {
        return User::with([
            'roles.permissions',
            'permissions',
            'teams.permissions'
        ])->find($userId);
    }

    public function getActiveUsersForTeam(int $teamId): Collection
    {
        return User::whereHas('teams', fn($q) => $q->where('team_id', $teamId))
            ->where('is_active', true)
            ->with(['roles', 'teams'])
            ->get();
    }
}

// Permission caching
class CachedAuthorizationService extends AuthorizationService
{
    public function userCan(User $user, string $permission, $resource = null): bool
    {
        $cacheKey = "user_permission_{$user->id}_{$permission}_" .
                   ($resource ? class_basename($resource) . "_{$resource->id}" : 'global');

        return Cache::remember($cacheKey, 300, function () use ($user, $permission, $resource) {
            return parent::userCan($user, $permission, $resource);
        });
    }
}
```

## Security Considerations

### Current Implementation
- Standard Laravel authentication
- Spatie permission package
- Basic 2FA implementation
- OAuth integration

### Security Enhancements
```php
// Enhanced security service
class UserSecurityService
{
    public function checkLoginAttempts(string $email): bool
    {
        $attempts = Cache::get("login_attempts_{$email}", 0);
        return $attempts < config('auth.max_login_attempts', 5);
    }

    public function recordFailedLogin(string $email): void
    {
        $attempts = Cache::get("login_attempts_{$email}", 0) + 1;
        Cache::put("login_attempts_{$email}", $attempts, now()->addMinutes(15));

        if ($attempts >= config('auth.max_login_attempts', 5)) {
            event(new AccountLockedEvent($email, $attempts));
        }
    }

    public function requiresPasswordChange(User $user): bool
    {
        if (!$user->password_expires_at) {
            return false;
        }

        return $user->password_expires_at < now();
    }
}

// API rate limiting
class ApiRateLimitingMiddleware
{
    public function handle($request, Closure $next, ...$guards)
    {
        $user = $request->user();
        $key = "api_rate_limit_{$user->id}";

        if (RateLimiter::tooManyAttempts($key, $perMinute = 60)) {
            throw new TooManyRequestsHttpException(
                RateLimiter::availableIn($key)
            );
        }

        RateLimiter::hit($key);
        return $next($request);
    }
}
```

## Business Workflows

### User Onboarding Workflow
1. User registration or invitation
2. Email verification
3. Profile completion
4. Team assignment
5. Role and permission assignment
6. Welcome notification and training

### Team Management Workflow
1. Team creation by owner
2. Member invitation
3. Role assignment
4. Permission configuration
5. Resource access setup
6. Team activity monitoring

### User Lifecycle Management
1. Account creation and activation
2. Regular access review
3. Role and permission updates
4. Password and security maintenance
5. Account deactivation
6. Data archival and cleanup

## Development Priorities

### High Priority
1. **Performance Optimization**: Fix N+1 queries and add caching
2. **Security Hardening**: Implement comprehensive security measures
3. **Filament Interface**: Upgrade to advanced Filament 4 features
4. **Authorization Cleanup**: Consolidate and optimize authorization logic

### Medium Priority
1. **API Development**: RESTful API for user management
2. **Advanced 2FA**: Support for multiple 2FA methods
3. **User Analytics**: User behavior and access analytics
4. **Audit Logging**: Comprehensive user action logging

### Low Priority
1. **SSO Integration**: Enterprise SSO solutions
2. **Advanced Teams**: Hierarchical team structures
3. **User Self-Service**: Advanced self-service capabilities
4. **Machine Learning**: User behavior analysis and recommendations

## Business Value
- **Security**: Robust authentication and authorization
- **Collaboration**: Team-based access and collaboration
- **Scalability**: Supports large user bases efficiently
- **Compliance**: GDPR and security compliance
- **User Experience**: Intuitive user management interface

## Success Metrics
- User login success rate (>99%)
- Average session duration
- Permission errors (minimize)
- User satisfaction scores
- Security incident reduction
- Team collaboration effectiveness


---

## Fonte: `docs/code_quality_analysis.md`

# Code Quality Analysis - User Module

## 🚨 Critical Issues Identified

### 1. Authentication Performance Issues (HIGH)

#### OtherDeviceLogoutListener - N+1 Updates
**Location**: `Modules/User/app/Listeners/OtherDeviceLogoutListener.php:42`
**Problem**: Individual updates in loop causing 50+ queries
```php
// ❌ PROBLEMATIC CODE
foreach ($user->authentications()->whereLoginSuccessful(true)->whereNull('logout_at')->get() as $log) {
    if ($log->getKey() !== $authenticationLog->getKey()) {
        $log->update([
            'cleared_by_user' => true,
            'logout_at' => now(),
        ]); // 💀 INDIVIDUAL UPDATE QUERIES
    }
}
```

**Issues**:
- Heavy users with many sessions cause 50+ UPDATE queries on every login
- Blocking operations during peak usage
- No bulk operations

**Solution**:
```php
// ✅ OPTIMIZED CODE
$user->authentications()
    ->whereLoginSuccessful(true)
    ->whereNull('logout_at')
    ->where('id', '!=', $authenticationLog->getKey())
    ->update([
        'cleared_by_user' => true,
        'logout_at' => now(),
    ]);
```

### 2. Duplicate Interface Implementations (MEDIUM)

#### Filament Pages - HasForms Duplication
**Found**: 20+ classes extending XotBasePage implementing HasForms again
```php
// ❌ PROBLEMATIC CODE
class MyProfilePage extends Page implements HasForms
{
    use InteractsWithForms; // Duplicate!
}

class Password extends Page implements HasForms
{
    use InteractsWithForms; // Duplicate!
}
```

**Issues**:
- Violates DRY principle
- Unnecessary code duplication
- Maintenance overhead

**Solution**:
```php
// ✅ CORRECT CODE
class MyProfilePage extends XotBasePage
{
    // XotBasePage already implements HasForms and uses InteractsWithForms
}

class Password extends XotBasePage
{
    // No need to redeclare interfaces/traits
}
```

### 3. Permission Check Performance (MEDIUM)

#### Multiple Permission Queries
**Problem**: No caching of permission results
**Issues**:
- 10+ queries per authorization check
- Repeated database queries for same permissions
- No optimization for frequently accessed permissions

**Solution**:
```php
// ✅ CACHED PERMISSIONS
public function hasPermissionTo($permission, $guard = null): bool
{
    $cacheKey = "user_permissions_{$this->id}_{$permission}";
    
    return Cache::remember($cacheKey, 300, function() use ($permission, $guard) {
        return parent::hasPermissionTo($permission, $guard);
    });
}
```

## 🔄 DRY Violations

### 1. Duplicate getTableColumns() Methods
**Found**: 25+ implementations in User module
**Problem**: Similar table column definitions across resources

**Consolidation Strategy**:
```php
// ✅ BASE TRAIT FOR USER TABLES
trait HasUserTableColumns
{
    public function getTableColumns(): array
    {
        return [
            TextColumn::make('id')->sortable(),
            TextColumn::make('name')->searchable()->sortable(),
            TextColumn::make('email')->searchable()->sortable(),
            TextColumn::make('created_at')->dateTime()->sortable(),
            TextColumn::make('updated_at')->dateTime()->sortable(),
        ];
    }
}
```

### 2. Duplicate Form Schema Patterns
**Problem**: Similar form schemas across multiple pages
**Solution**: Create reusable form components

```php
// ✅ REUSABLE USER FORM COMPONENTS
class UserFormSchema
{
    public static function basicFields(): array
    {
        return [
            TextInput::make('name')->required()->maxLength(255),
            TextInput::make('email')->email()->required()->unique(User::class),
            TextInput::make('password')->password()->required()->minLength(8),
        ];
    }

    public static function profileFields(): array
    {
        return [
            TextInput::make('first_name')->maxLength(255),
            TextInput::make('last_name')->maxLength(255),
            TextInput::make('phone')->tel()->maxLength(20),
            DatePicker::make('birth_date'),
        ];
    }
}
```

## 🏗️ SOLID Principles Violations

### 1. Single Responsibility Principle (SRP)
**Violations**:
- User model handling authentication, authorization, and profile management
- Controllers doing validation, business logic, and response formatting
- Widgets handling data fetching and presentation

**Solution**:
```php
// ✅ SEPARATE CONCERNS
class UserAuthenticationService
{
    public function logoutOtherDevices(User $user, AuthenticationLog $currentLog): void
    {
        $user->authentications()
            ->whereLoginSuccessful(true)
            ->whereNull('logout_at')
            ->where('id', '!=', $currentLog->getKey())
            ->update([
                'cleared_by_user' => true,
                'logout_at' => now(),
            ]);
    }
}

class UserPermissionService
{
    public function hasPermission(User $user, string $permission): bool
    {
        // Permission logic
    }
}
```

### 2. Open/Closed Principle (OCP)
**Violations**:
- Hard-coded authentication logic
- Switch statements for different user types
- Tight coupling between authentication and authorization

**Solution**:
```php
// ✅ STRATEGY PATTERN
interface AuthenticationStrategyInterface
{
    public function authenticate(array $credentials): bool;
}

class EmailPasswordStrategy implements AuthenticationStrategyInterface
{
    public function authenticate(array $credentials): bool
    {
        // Email/password authentication
    }
}
```

### 3. Dependency Inversion Principle (DIP)
**Violations**:
- Direct instantiation of services
- Hard dependencies on concrete implementations
- No dependency injection

**Solution**:
```php
// ✅ DEPENDENCY INJECTION
class UserController
{
    public function __construct(
        private UserAuthenticationService $authService,
        private UserPermissionService $permissionService,
        private CacheInterface $cache
    ) {}
}
```

## 🎯 KISS Violations

### 1. Overly Complex Authentication Logic
**Problem**: Complex nested conditions in authentication
**Solution**: Simplify with early returns

```php
// ✅ SIMPLIFIED AUTHENTICATION
public function authenticate(array $credentials): bool
{
    if (!$this->validateCredentials($credentials)) {
        return false;
    }

    if (!$this->checkAccountStatus($credentials['email'])) {
        return false;
    }

    return $this->performAuthentication($credentials);
}
```

### 2. Complex Permission Checks
**Problem**: Nested permission logic
**Solution**: Use guard clauses and early returns

## 🔧 Filament 4 Compliance Issues

### 1. Static Method Violations
**Problem**: Making non-static methods static
**Solution**: Follow Filament conventions

### 2. Missing Type Hints
**Problem**: Inconsistent type declarations
**Solution**: Add proper type hints

```php
// ✅ PROPER TYPE HINTS
public function getTableColumns(): array
{
    return [
        TextColumn::make('id')->sortable(),
        TextColumn::make('name')->searchable(),
    ];
}
```

## 📊 Performance Impact Summary

| Issue Type | Count | Impact | Priority |
|------------|-------|--------|----------|
| N+1 Queries | 8+ | High | HIGH |
| Duplicate Code | 30+ | Medium | MEDIUM |
| SOLID Violations | 20+ | Medium | MEDIUM |
| KISS Violations | 15+ | Low | LOW |
| Filament Issues | 25+ | Low | LOW |

## 🚀 Recommended Actions

### Immediate (Days 1-2):
1. Fix authentication log bulk updates
2. Remove duplicate interface implementations
3. Add critical database indexes
4. Implement permission caching

### Short-term (Week 1):
1. Consolidate duplicate getTableColumns() methods
2. Extract business logic from models
3. Implement dependency injection
4. Add comprehensive caching

### Medium-term (Week 2-3):
1. Refactor complex authentication logic
2. Implement design patterns
3. Add comprehensive testing
4. Optimize database queries

## 📚 Related Documentation

- [authentication_performance_optimization.md](domain-11.md#authentication-performance-optimization-d764a9702f)
- [optimization-analysis.md](domain-10.md#optimization-analysis-ef2845b0e8)
- [phpstan-compliance.md](testing-quality-01.md)

This analysis provides a comprehensive roadmap for improving code quality in the User module while maintaining security and functionality.


---

## Contenuto assorbito da `CODE_QUALITY_ANALYSIS.md`

# Documento unificato

Questo file era un duplicato esatto che differiva solo per maiuscole/minuscole, in violazione della regola no-case-only-variations. Il contenuto canonico si trova in [code_quality_analysis.md](domain-02.md).


---

## Fonte: `docs/conflict-resolution-passwordresetwidget-1.md`

---
status: active
title: "Risoluzione Conflitti PasswordResetWidget.php"
type: concept
tags: [conflict, resolution, passwordresetwidget]
created: 2026-07-14
updated: 2026-07-14
qmd: "conflict-resolution-passwordresetwidget-1 risoluzione conflitti passwordresetwidget.php"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Risoluzione Conflitti PasswordResetWidget.php

## Contesto del Conflitto
**File**: `/var/www/html/ptvx/laravel/Modules/User/app/Filament/Widgets/Auth/PasswordResetWidget.php`
**Linee**: 47-63
**Tipo**: Conflitto di funzionalità (aggiunta componente error display)

## Descrizione del Conflitto
Il conflitto riguarda l'aggiunta di un componente per la visualizzazione degli errori nel form di reset password:

### Versione HEAD
```php
'error_display'=>\Filament\Forms\Components\Placeholder::make('error_display')
    ->label('')
    ->content(function ($get) {
        $error = Session::get('error');
        
        if ($error && is_string($error)) {
            $str= '<div class="text-red-600 font-medium bg-red-50 p-3 rounded-md border border-red-200">' . $error . '</div>';
            return new HtmlString($str);
        }
        
        return null;
    })
    ->reactive()
```

### Versione Branch
```php
// Nessun componente error_display
```

## Analisi delle Differenze
- **HEAD**: Include un componente Placeholder per visualizzare errori di sessione con styling personalizzato
- **Branch**: Non include il componente di visualizzazione errori

## Strategia di Risoluzione: Mantenere Versione HEAD

### Motivazione
1. **Miglior UX**: La visualizzazione degli errori migliora significativamente l'esperienza utente
2. **Feedback visivo**: Gli utenti vedono chiaramente gli errori durante il reset password
3. **Styling coerente**: Il componente usa classi Tailwind per uno styling consistente
4. **Funzionalità completa**: Gestione completa degli errori di sessione
5. **Reattività**: Il componente è reattivo e si aggiorna dinamicamente

### Vantaggi della Versione HEAD
- Feedback visivo chiaro per gli errori
- Styling professionale con Tailwind CSS
- Gestione sicura degli errori (controllo tipo string)
- Integrazione nativa con il sistema di sessioni Laravel
- Componente reattivo che si aggiorna automaticamente

### Implementazione
Rimuovere i marker di conflitto mantenendo la versione HEAD con il componente error_display completo.

## Codice Finale
```php
'error_display'=>\Filament\Forms\Components\Placeholder::make('error_display')
    ->label('')
    ->content(function ($get) {
        $error = Session::get('error');
        
        if ($error && is_string($error)) {
            $str= '<div class="text-red-600 font-medium bg-red-50 p-3 rounded-md border border-red-200">' . $error . '</div>';
            return new HtmlString($str);
        }
        
        return null;
    })
    ->reactive()
```

## Note Tecniche
- Usa `Session::get('error')` per recuperare errori dalla sessione
- Controlla che l'errore sia una stringa per sicurezza
- Usa `HtmlString` per rendere HTML sicuro in Filament
- Styling con classi Tailwind per coerenza visiva
- Componente reattivo per aggiornamenti dinamici

## Pattern Identificato
**Pattern**: Aggiungere componenti di feedback visivo per migliorare l'UX, specialmente per operazioni critiche come il reset password

**Anti-pattern**: Lasciare gli utenti senza feedback visivo sugli errori

## Impatto su Altri File
Verificare che:
- Gli errori siano correttamente impostati nella sessione dai controller
- Il styling Tailwind sia disponibile nel contesto Filament
- Altri widget di autenticazione abbiano componenti simili per coerenza

## Collegamenti
- [User Module Documentation](domain-01.md)


---

## Fonte: `docs/conflict-resolution-passwordresetwidget-2.md`

---
status: active
title: "Risoluzione Conflitti PasswordResetWidget.php"
type: concept
tags: [conflict, resolution, passwordresetwidget]
created: 2026-07-14
updated: 2026-07-14
qmd: "conflict-resolution-passwordresetwidget-2 risoluzione conflitti passwordresetwidget.php"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Risoluzione Conflitti PasswordResetWidget.php

## Contesto del Conflitto
**File**: `/var/www/html/ptvx/laravel/Modules/User/app/Filament/Widgets/Auth/PasswordResetWidget.php`
**Linee**: 47-63
**Tipo**: Conflitto di funzionalità (aggiunta componente error display)

## Descrizione del Conflitto
Il conflitto riguarda l'aggiunta di un componente per la visualizzazione degli errori nel form di reset password:

### Versione HEAD
```php
'error_display'=>\Filament\Forms\Components\Placeholder::make('error_display')
    ->label('')
    ->content(function ($get) {
        $error = Session::get('error');
        
        if ($error && is_string($error)) {
            $str= '<div class="text-red-600 font-medium bg-red-50 p-3 rounded-md border border-red-200">' . $error . '</div>';
            return new HtmlString($str);
        }
        
        return null;
    })
    ->reactive()
```

### Versione Branch
```php
// Nessun componente error_display
```

## Analisi delle Differenze
- **HEAD**: Include un componente Placeholder per visualizzare errori di sessione con styling personalizzato
- **Branch**: Non include il componente di visualizzazione errori

## Strategia di Risoluzione: Mantenere Versione HEAD

### Motivazione
1. **Miglior UX**: La visualizzazione degli errori migliora significativamente l'esperienza utente
2. **Feedback visivo**: Gli utenti vedono chiaramente gli errori durante il reset password
3. **Styling coerente**: Il componente usa classi Tailwind per uno styling consistente
4. **Funzionalità completa**: Gestione completa degli errori di sessione
5. **Reattività**: Il componente è reattivo e si aggiorna dinamicamente

### Vantaggi della Versione HEAD
- Feedback visivo chiaro per gli errori
- Styling professionale con Tailwind CSS
- Gestione sicura degli errori (controllo tipo string)
- Integrazione nativa con il sistema di sessioni Laravel
- Componente reattivo che si aggiorna automaticamente

### Implementazione
Rimuovere i marker di conflitto mantenendo la versione HEAD con il componente error_display completo.

## Codice Finale
```php
'error_display'=>\Filament\Forms\Components\Placeholder::make('error_display')
    ->label('')
    ->content(function ($get) {
        $error = Session::get('error');
        
        if ($error && is_string($error)) {
            $str= '<div class="text-red-600 font-medium bg-red-50 p-3 rounded-md border border-red-200">' . $error . '</div>';
            return new HtmlString($str);
        }
        
        return null;
    })
    ->reactive()
```

## Note Tecniche
- Usa `Session::get('error')` per recuperare errori dalla sessione
- Controlla che l'errore sia una stringa per sicurezza
- Usa `HtmlString` per rendere HTML sicuro in Filament
- Styling con classi Tailwind per coerenza visiva
- Componente reattivo per aggiornamenti dinamici

## Pattern Identificato
**Pattern**: Aggiungere componenti di feedback visivo per migliorare l'UX, specialmente per operazioni critiche come il reset password

**Anti-pattern**: Lasciare gli utenti senza feedback visivo sugli errori

## Impatto su Altri File
Verificare che:
- Gli errori siano correttamente impostati nella sessione dai controller
- Il styling Tailwind sia disponibile nel contesto Filament
- Altri widget di autenticazione abbiano componenti simili per coerenza

## Collegamenti
- [User Module Documentation](domain-01.md)
- [Authentication Widgets Guide](auth_widgets.md)
- [Filament Form Components](filament_form_components.md)
- [Root Conflict Resolution Guidelines](../../../docs/conflict-resolution-guidelines.md)

*Ultimo aggiornamento: giugno 2025*
- [User Module Documentation](domain-01.md)
- [Authentication Widgets Guide](auth_widgets.md)
- [Filament Form Components](filament_form_components.md)
- [Root Conflict Resolution Guidelines](../../../../docs/conflict-resolution-guidelines.md)

---

## Fonte: `docs/console-commands/README.md`

---
title: "Comandi Console - Modulo User"
type: concept
tags: [readme]
created: 2026-07-14
updated: 2026-12-24
qmd: "readme comandi console - modulo user"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "../wiki/reference/raccolta-funzionalita.md#assign-module-command-7c1b021ab9"
  - "../wiki/reference/raccolta-strumenti.md#change-password-command-744f083daf"
  - "./console-commands-philosophy.md"
  - "../wiki/reference/raccolta-funzionalita.md#console-commands-5dc54f0ca8"
---

# Comandi Console - Modulo User

## Panoramica
I comandi console del modulo User forniscono interfacce interattive moderne per la gestione di utenti, ruoli, moduli e password. Tutti i comandi seguono gli standard Laraxot con tipizzazione rigorosa e gestione errori robusta.

## Comandi Disponibili

### ChangePasswordCommand
**Comando**: `user:change-password`
**Descrizione**: Cambia la password di un utente esistente
**Funzionalità**:
- ✅ Interfaccia interattiva con Laravel Prompts
- ✅ Validazione email e password
- ✅ Controllo esistenza utente
- ✅ Aggiornamento automatico scadenza password
- ✅ Reset flag OTP
- ✅ Evento NewPasswordSet
- ✅ Gestione errori completa

**Utilizzo**:
```bash
# Interattivo
php artisan user:change-password

# Con email specificata
php artisan user:change-password --email=user@example.com
```

**Esempio Output**:
```
Inserisci l'email dell'utente: admin@example.com
Enter the new password: ********
Confirm the new password: ********
Password changed successfully!
```

### AssignModuleCommand
**Comando**: `user:assign-module`
**Descrizione**: Assegnazione/revoca moduli con multiselect pre-checked
**Funzionalità**:
- ✅ Multiselect interattivo con Laravel Prompts
- ✅ Moduli già assegnati pre-checked
- ✅ Assegnazione nuovi moduli
- ✅ Revoca moduli dechecked
- ✅ Feedback visivo completo
- ✅ Gestione errori robusta

**Utilizzo**:
```bash
php artisan user:assign-module
```

**Esempio Output**:
```
email ? admin@example.com
Current modules for admin@example.com: User, Xot, UI

Select modules (checked = assigned, unchecked = will be revoked):
 ◉ User
 ◉ Xot  
 ◉ UI
 ◯ Performance
 ◯ Patient

✓ Assigned module: Performance
✗ Revoked module: UI
Module assignment updated for admin@example.com
```

### AssignRoleCommand
**Comando**: `user:assign-role`
**Descrizione**: Assegnazione ruoli specifici
**Documentazione**: [Dettagli](assign-role-command.md)

### RemoveRoleCommand
**Comando**: `user:remove-role`
**Descrizione**: Rimozione ruoli specifici
**Documentazione**: [Dettagli](remove-role-command.md)

### SuperAdminCommand
**Comando**: `user:super-admin`
**Descrizione**: Gestione super admin
**Documentazione**: [Dettagli](super-admin-command.md)

## Architettura

### Filosofia Laraxot
- **Strict Types**: `declare(strict_types=1);` obbligatorio
- **Laravel Prompts**: Solo API moderne (`text()`, `multiselect()`, `password()`)
- **XotData**: Accesso centralizzato ai dati
- **Contracts**: Type safety con interfacce
- **Error Handling**: Controlli preventivi e gestione eccezioni

### Pattern Comuni
```php
// Recupero utente con controllo
$user = XotData::make()->getUserByEmail($email);
if (!$user) {
    $this->error("User with email '{$email}' not found.");
    return Command::FAILURE;
}

// Prompts interattivi
$email = text('email ?');
$selectedModules = multiselect(
    label: 'Select modules',
    options: $modules_opts,
    default: $currentModules,
    required: false,
    scroll: 10,
);

// Gestione password
$password = password('Enter new password:');
$confirmPassword = password('Confirm password:');
```

## Gestione Password

### Configurazione Password
- **Scadenza**: Configurata tramite `PasswordData::make()->expires_in` (default: 60 giorni)
- **Validazione**: Minimo 8 caratteri, regole configurabili
- **Hash**: Utilizzo di `Hash::make()` per sicurezza
- **OTP Reset**: Flag `is_otp` resettato automaticamente

### Campi Aggiornati
```php
$user->update([
    'password_expires_at' => now()->addDays($passwordData->expires_in),
    'is_otp' => false,
    'password' => Hash::make($password),
    'updated_by' => 'console-command',
]);
```

### Eventi
- **NewPasswordSet**: Dispatched dopo aggiornamento password
- **Audit Trail**: Campo `updated_by` tracciato
- **Notifiche**: Possibilità di notificare utente

## Gestione Ruoli

### Pattern dei Ruoli
- **Formato**: `{module}::admin` (es. `user::admin`, `performance::admin`)
- **Creazione**: `Role::firstOrCreate()` automatica
- **Guard**: Default web guard
- **Relazioni**: `model_has_roles` pivot table

### Operazioni Supportate
- **Assegnazione**: `$user->assignRole($role)`
- **Revoca**: `$user->removeRole($role_name)`
- **Verifica**: `$user->hasRole($role)`
- **Lista**: `$user->roles` (relazione)

## Best Practices

### Codice
- Utilizzare sempre `declare(strict_types=1);`
- Implementare controlli preventivi per utenti non trovati
- Fornire feedback visivo chiaro per ogni operazione
- Gestire errori con messaggi appropriati
- Utilizzare contracts per type safety
- Restituire `Command::SUCCESS` o `Command::FAILURE`

### UX
- Mostrare stato corrente prima delle modifiche
- Utilizzare simboli visivi (✓, ✗) per feedback
- Permettere operazioni di revoca
- Fornire messaggi di riepilogo
- Gestire casi edge (utente non trovato, nessuna modifica)

### Testing
- Verificare sintassi con `php -l`
- Testare con utenti esistenti e non esistenti
- Verificare assegnazione e revoca
- Controllare feedback visivo
- Testare gestione errori
- Verificare eventi e notifiche

## Struttura File

```
Modules/User/
├── app/
│   └── Console/
│       └── Commands/
│           ├── ChangePasswordCommand.php
│           ├── AssignModuleCommand.php
│           ├── AssignRoleCommand.php
│           ├── RemoveRoleCommand.php
│           └── SuperAdminCommand.php
├── docs/
│   └── console_commands/
│       ├── README.md (questo file)
│       ├── change-password-command.md
│       ├── assign-module-command.md
│       ├── assign-role-command.md
│       └── super-admin-command.md
└── tests/
    └── Unit/
        └── Commands/
            ├── ChangePasswordCommandTest.php
            ├── AssignModuleCommandTest.php
            └── ...
```

## Collegamenti
- [Console Commands Philosophy](domain-02.md)
- [User Models](../models/readme.md)
- [Role Management](../models/role-management.md)
- [Password Management](domain-13.md#password-c5c7c30893)
- [README.md](domain-01.md)
- [User Models](domain-13.md#readme-1d83aff5f1)
- [Role Management](../models/role-management.md)
- [Password Management](domain-13.md#password-c5c7c30893)
- [README.md](domain-01.md)

## Aggiornamenti Recenti

### 2025-01-27 - ChangePasswordCommand
- ✅ **Interfaccia Moderna**: Utilizzo di Laravel Prompts per input
- ✅ **Validazione Email**: Controllo formato email prima del processing
- ✅ **Gestione Errori**: Try-catch completo con messaggi informativi
- ✅ **Informazioni Utente**: Display completo delle informazioni utente
- ✅ **Audit Trail**: Campo `updated_by` tracciato
- ✅ **Eventi**: Dispatched evento NewPasswordSet
- ✅ **Return Codes**: Utilizzo di Command::SUCCESS/FAILURE

### 2025-01-27 - AssignModuleCommand
- ✅ **Multiselect con Pre-checked**: I moduli già assegnati sono pre-checked
- ✅ **Revoca Moduli**: Possibilità di revocare moduli dechecking
- ✅ **Feedback Migliorato**: Messaggi chiari per assegnazioni e revoche
- ✅ **Gestione Errori**: Controlli preventivi per utenti non trovati
- ✅ **Documentazione**: Documentazione completa con esempi

## Prossimi Sviluppi

### Comandi Pianificati
- [ ] `user:reset-password` - Reset password con invio email
- [ ] `user:bulk-assign-role` - Assegnazione ruoli in massa
- [ ] `user:audit-log` - Visualizzazione log audit utente
- [ ] `user:sync-permissions` - Sincronizzazione permessi

### Miglioramenti Tecnici
- [ ] Test di integrazione completi
- [ ] Validazione input avanzata
- [ ] Logging strutturato
- [ ] Metriche di utilizzo


---

## Fonte: `docs/console-commands/console-commands-philosophy.md`

---
title: "Filosofia dei Comandi Console - Modulo User"
type: concept
tags: [console, commands, philosophy]
created: 2026-07-14
updated: 2026-07-14
qmd: "console-commands-philosophy filosofia dei comandi console - modulo user"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "../wiki/reference/raccolta-funzionalita.md#assign-module-command-7c1b021ab9"
  - "../wiki/reference/raccolta-strumenti.md#change-password-command-744f083daf"
  - "../wiki/reference/raccolta-funzionalita.md#console-commands-5dc54f0ca8"
  - "./README.md"
---

# Filosofia dei Comandi Console - Modulo User

## Principi Fondamentali

### 1. Interattività Moderna
I comandi console del modulo User seguono la filosofia di **interattività moderna** utilizzando esclusivamente Laravel Prompts invece delle API legacy di Laravel Console.

**✅ CORRETTO**:
```php
use function Laravel\Prompts\text;
use function Laravel\Prompts\password;
use function Laravel\Prompts\multiselect;

$email = text('Inserisci l\'email dell\'utente:');
$password = password('Inserisci la nuova password:');
$modules = multiselect('Seleziona moduli:', $options);
```

**❌ ERRATO**:
```php
$email = $this->ask('Inserisci l\'email dell\'utente:');
$password = $this->secret('Inserisci la nuova password:');
$modules = $this->choice('Seleziona moduli:', $options);
```

### 2. Type Safety Rigorosa
Ogni comando deve implementare **type safety rigorosa** con:
- `declare(strict_types=1);` obbligatorio
- Tipi di ritorno espliciti per tutti i metodi
- Type hints per tutti i parametri
- PHPDoc completi per proprietà e metodi

```php
/**
 * Recupera l'utente tramite email.
 *
 * @param string $email Email dell'utente
 * @return \Modules\User\Models\User|null Utente trovato o null
 */
private function getUserByEmail(string $email): ?\Modules\User\Models\User
{
    // Implementazione
}
```

### 3. Gestione Errori Robusta
La gestione degli errori deve essere **preventiva e informativa**:

```php
public function handle(): int
{
    try {
        // Controlli preventivi
        if (empty($email)) {
            $this->error('Email non fornita.');
            return Command::FAILURE;
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Email non valida: ' . $email);
            return Command::FAILURE;
        }
        
        // Logica principale
        $result = $this->processCommand();
        
        $this->info('Operazione completata con successo!');
        return Command::SUCCESS;
        
    } catch (\Exception $e) {
        $this->error('Errore durante l\'esecuzione: ' . $e->getMessage());
        return Command::FAILURE;
    }
}
```

### 4. Return Codes Standardizzati
Tutti i comandi devono utilizzare i **return codes standardizzati** di Laravel:

```php
return Command::SUCCESS;   // 0 - Operazione completata
return Command::FAILURE;   // 1 - Errore durante l'esecuzione
return Command::INVALID;   // 2 - Input non valido (se applicabile)
```

## Architettura e Design

### 1. Separazione delle Responsabilità
Ogni comando deve seguire il principio di **separazione delle responsabilità**:

```php
class ChangePasswordCommand extends Command
{
    // Metodo principale - coordinamento
    public function handle(): int { /* ... */ }
    
    // Metodi privati - responsabilità specifiche
    private function getUserEmail(): string { /* ... */ }
    private function getUserByEmail(string $email): ?User { /* ... */ }
    private function displayUserInfo(User $user): void { /* ... */ }
    private function getNewPassword(): string { /* ... */ }
    private function confirmPassword(string $password): ?string { /* ... */ }
    private function updateUserPassword(User $user, string $password): void { /* ... */ }
}
```

### 2. Pattern di Validazione
La validazione deve seguire un **pattern consistente**:

```php
// 1. Controllo esistenza
if (empty($value)) {
    $this->error('Valore non fornito.');
    return Command::FAILURE;
}

// 2. Controllo formato
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $this->error('Formato non valido: ' . $email);
    return Command::FAILURE;
}

// 3. Controllo business logic
if (!$this->businessRuleCheck($value)) {
    $this->error('Regola business non soddisfatta.');
    return Command::FAILURE;
}
```

### 3. Feedback Utente
Il feedback deve essere **chiaro e informativo**:

```php
// Informazioni utente
$this->info('=== Informazioni Utente ===');
$this->info("ID: {$user->id}");
$this->info("Email: {$user->email}");
$this->info('==========================');

// Successo
$this->info('Operazione completata con successo!');
$this->info("Utente: {$user->email}");

// Errori
$this->error('Errore durante l\'operazione: ' . $message);

// Warning
$this->warn('Attenzione: ' . $warning);
```

## Integrazione con Laraxot

### 1. Utilizzo di XotData
I comandi devono utilizzare **XotData** per l'accesso ai dati:

```php
// ✅ CORRETTO
$user = XotData::make()->getUserByEmail($email);

// ❌ ERRATO
$user = User::where('email', $email)->first();
```

### 2. Contracts e Interfacce
Utilizzare sempre **contracts e interfacce** per type safety:

```php
use Modules\Xot\Contracts\UserContract;

private function getUserByEmail(string $email): ?UserContract
{
    return XotData::make()->getUserByEmail($email);
}
```

### 3. Eventi e Notifiche
I comandi devono **dispatched eventi appropriati**:

```php
// Dopo operazione di successo
event(new NewPasswordSet($user));

// Dopo assegnazione ruolo
event(new RoleAssigned($user, $role));

// Dopo creazione utente
event(new UserCreated($user));
```

## Best Practices per UX

### 1. Prompts Intelligenti
I prompts devono essere **intelligenti e contestuali**:

```php
// Con placeholder informativo
$email = text('Inserisci l\'email dell\'utente:')
    ->placeholder('es. admin@example.com');

// Con validazione in tempo reale
$email = text('Inserisci l\'email dell\'utente:')
    ->validate(fn (string $value): string|bool => 
        filter_var($value, FILTER_VALIDATE_EMAIL) ? true : 'Email non valida'
    );

// Con opzioni predefinite
$modules = multiselect(
    label: 'Seleziona moduli',
    options: $modules_opts,
    default: $currentModules,  // Pre-checked
    required: false,
    scroll: 10,
);
```

### 2. Conferme e Validazioni
Implementare **conferme e validazioni** appropriate:

```php
// Conferma password
$password = password('Inserisci la nuova password:');
$confirmPassword = password('Conferma la nuova password:');

if ($password !== $confirmPassword) {
    $this->error('Le password non coincidono!');
    return Command::FAILURE;
}

// Conferma operazioni distruttive
if (!$this->confirm('Sei sicuro di voler eliminare questo utente?')) {
    $this->info('Operazione annullata.');
    return Command::SUCCESS;
}
```

### 3. Output Strutturato
L'output deve essere **strutturato e leggibile**:

```php
// Header informativo
$this->info('=== GESTIONE UTENTI ===');
$this->info('Comando: ' . $this->getName());
$this->info('Timestamp: ' . now()->format('d/m/Y H:i:s'));
$this->info('========================');

// Dettagli operazione
$this->info('Operazione completata:');
$this->info("  - Utente: {$user->email}");
$this->info("  - Ruolo: {$role->name}");
$this->info("  - Timestamp: {$user->updated_at->format('d/m/Y H:i:s')}");

// Footer
$this->info('========================');
$this->info('Operazione completata con successo!');
```

## Sicurezza e Compliance

### 1. Validazione Input
Implementare **validazione input rigorosa**:

```php
// Sanitizzazione
$email = trim($email);
$email = strtolower($email);

// Validazione formato
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $this->error('Email non valida: ' . $email);
    return Command::FAILURE;
}

// Validazione business rules
if (strlen($password) < 8) {
    $this->error('Password troppo corta (minimo 8 caratteri)');
    return Command::FAILURE;
}
```

### 2. Audit Trail
Mantenere **audit trail completo**:

```php
// Tracciamento operazioni
$user->update([
    'password' => Hash::make($password),
    'updated_by' => 'console-command',
    'updated_at' => now(),
]);

// Logging
\Log::info('Password cambiata via console', [
    'user_id' => $user->id,
    'email' => $user->email,
    'command' => $this->getName(),
    'timestamp' => now(),
]);
```

### 3. Controlli di Accesso
Implementare **controlli di accesso appropriati**:

```php
// Verifica permessi
if (!$this->userCanPerformAction($action)) {
    $this->error('Non hai i permessi per eseguire questa operazione.');
    return Command::FAILURE;
}

// Verifica ambiente
if (app()->environment('production')) {
    if (!$this->confirm('Stai operando in produzione. Continuare?')) {
        $this->info('Operazione annullata.');
        return Command::SUCCESS;
    }
}
```

## Testing e Qualità

### 1. Test Unitari
Ogni comando deve avere **test unitari completi**:

```php
#[Test]
#[Group('console-commands')]
public function it_changes_user_password_successfully(): void
{
    // Arrange
    $user = User::factory()->create();
    
    // Act
    $result = $this->artisan('user:change-password', [
        '--email' => $user->email
    ]);
    
    // Assert
    $result->assertExitCode(Command::SUCCESS);
    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'updated_by' => 'console-command',
    ]);
}
```

### 2. Test di Integrazione
Implementare **test di integrazione** per scenari complessi:

```php
#[Test]
#[Group('console-commands')]
public function it_handles_nonexistent_user_gracefully(): void
{
    // Act
    $result = $this->artisan('user:change-password', [
        '--email' => 'nonexistent@example.com'
    ]);
    
    // Assert
    $result->assertExitCode(Command::FAILURE);
    $result->expectsOutput('Utente con email \'nonexistent@example.com\' non trovato.');
}
```

### 3. Test di Performance
Verificare **performance e scalabilità**:

```php
#[Test]
#[Group('console-commands')]
public function it_handles_large_datasets_efficiently(): void
{
    // Arrange
    User::factory()->count(1000)->create();
    
    // Act & Assert
    $startTime = microtime(true);
    
    $result = $this->artisan('user:list');
    
    $endTime = microtime(true);
    $executionTime = $endTime - $startTime;
    
    $this->assertLessThan(5.0, $executionTime, 'Comando troppo lento');
    $result->assertExitCode(Command::SUCCESS);
}
```

## Evoluzione e Manutenzione

### 1. Versioning
Mantenere **versioning chiaro** per ogni comando:

```php
/**
 * ChangePasswordCommand
 * 
 * @version 2.0
 * @since 2025-01-27
 * @author Laraxot Team
 */
class ChangePasswordCommand extends Command
{
    // ...
}
```

### 2. Changelog
Mantenere **changelog dettagliato**:

```markdown
## Changelog

### 2.0 - 2025-01-27
- ✅ Migrazione a Laravel Prompts
- ✅ Validazione email migliorata
- ✅ Gestione errori robusta
- ✅ Return codes standardizzati

### 1.0 - 2025-01-20
- ✅ Funzionalità base
- ✅ Interfaccia console
- ✅ Gestione password
```

### 3. Deprecation Policy
Implementare **politica di deprecazione**:

```php
// Metodo deprecato
/**
 * @deprecated Since version 2.0, use getNewPassword() instead
 */
private function getPasswordLegacy(): string
{
    trigger_error('Method ' . __METHOD__ . ' is deprecated', E_USER_DEPRECATED);
    return $this->getNewPassword();
}
```

## Collegamenti
- [README Comandi Console](domain-02.md)
- [ChangePasswordCommand](domain-13.md#change-password-command-744f083daf)
- [AssignModuleCommand](domain-10.md#assign-module-command-7c1b021ab9)
- [Testing Strategy](../testing/console-commands-testing.md)
- [Security Guidelines](../security/console-commands-security.md)

## Aggiornamenti

### 2025-01-27 - Versione 2.0
- ✅ **Filosofia Documentata**: Principi e best practice completi
- ✅ **Pattern Architetturali**: Separazione responsabilità e type safety
- ✅ **UX Guidelines**: Prompts intelligenti e feedback strutturato
- ✅ **Security Framework**: Validazione, audit trail e controlli accesso
- ✅ **Testing Strategy**: Test unitari, integrazione e performance
- ✅ **Maintenance Policy**: Versioning, changelog e deprecation


---

## Fonte: `docs/console-commands-philosophy-1.md`

---
title: "Filosofia dei Console Commands in Laraxot (Standard Supremo)"
type: concept
tags: [console, commands, philosophy]
created: 2026-07-14
updated: 2026-07-14
qmd: "console-commands-philosophy-1 filosofia dei console commands in laraxot (standard supremo)"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-1.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention-1.md"
  - "./actions-path-convention-2.md"
  - "./actions-path-convention.md"
---

# Filosofia dei Console Commands in Laraxot (Standard Supremo)

## Filosofia Fondamentale

### Principi Immutabili
- **Strict Types**: `declare(strict_types=1);` sempre obbligatorio
- **Laravel Prompts Moderni**: Solo `text()`, `select()`, `confirm()` - mai `ask()` o `choice()` obsolete
- **Contracts e XotData**: Mai accesso diretto ai modelli, sempre tramite `UserContract` e `XotData::make()`
- **Error Handling Robusto**: Controlli preventivi con `method_exists()`, `is_null()`, validazioni
- **Enum Handling Moderno**: Gestione con `tryFrom()`, `getLabel()`, type safety completa
- **Array Helpers Eleganti**: `Arr::mapWithKeys()`, `Arr::where()` per manipolazioni funzionali

### Religione dei Command
- *"Non avrai altro framework di prompts all'infuori di Laravel Prompts"*
- *"Non avrai altro accesso ai modelli all'infuori di XotData e Contracts"*
- *"Non avrai altro error handling all'infuori di quello preventivo e chiaro"*

### Politica Architetturale
- **Centralizzazione**: Tutto passa per XotData, nessun bypass
- **Contracts**: Astrazione obbligatoria, mai implementation coupling
- **Type Safety**: PHPDoc completo, generics, union types quando necessari
- **User Experience**: Feedback chiaro, errori comprensibili, flusso logico

### Zen dell'Interaction Design
- Serenità nel flusso utente: prompts chiari, opzioni ben definite
- Error handling che non confonde: messaggi specifici, return immediato
- Code commentato per evoluzioni future: activity logging, audit trail
- Documentazione che guida: PHPDoc completo, esempi pratici

## Template Supremo per Command

```php
<?php

declare(strict_types=1);

namespace Modules\\{ModuleName}\\Console\\Commands;

use Illuminate\\Console\\Command;
use Modules\\Xot\\Contracts\\UserContract;
use Modules\\Xot\\Datas\\XotData;
use Illuminate\\Support\\Arr;

use function Laravel\\Prompts\\text;
use function Laravel\\Prompts\\select;
use function Laravel\\Prompts\\confirm;

class {CommandName}Command extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $name = '{module}:{action}';

    /**
     * The console command description.
     *
     * @var string|null
     */
    protected $description = 'Detailed description of what this command does';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        // Input gathering with Laravel Prompts
        $input = text('Prompt description?');
        
        // Data retrieval via XotData and Contracts
        /** @var UserContract */
        $entity = XotData::make()->getMethodByParameter($input);
        
        // Robust error handling
        if (!$entity) {
            $this->error(\"Entity with '{$input}' not found.\");
            return;
        }
        
        // Method existence checking
        if (!method_exists($entity, 'requiredMethod')) {
            $this->error('Entity does not have required method.');
            return;
        }
        
        // Current state information
        $this->info(\"Current state: {$entity->currentValue}\");
        
        // Options preparation with Array helpers
        $options = Arr::mapWithKeys($entity->getOptions(),
            function ($item, string $key) use ($someClass) {
                $label = $someClass::tryFrom($key)->getLabel();
                return [$key => $label];
            }
        );
        
        // User selection
        $newValue = select('Select new option:', $options);
        
        // Confirmation for destructive actions
        if (!confirm('Are you sure?')) {
            $this->info('Operation cancelled.');
            return;
        }
        
        // State update
        $entity->property = $newValue;
        $entity->save();
        
        // Success feedback
        $this->info(\"Operation completed successfully for {$input}\");
        
        // Future implementation placeholders
        // $this->logActivity($entity, $oldValue, $newValue);
        // $this->sendNotification($entity);
    }
}
```

## Esempi Concreti per Diversi Scenari

### Command per User Management
```php
// user:change-type, user:activate, user:deactivate
$email = text('User email?');
$user = XotData::make()->getUserByEmail($email);
```

### Command per Data Migration
```php
// data:migrate, data:clean, data:validate
$source = select('Source:', ['database', 'file', 'api']);
$target = select('Target:', ['production', 'staging', 'local']);
```

### Command per System Management
```php
// system:backup, system:restore, system:health-check
$operation = select('Operation:', $this->getSystemOperations());
$force = confirm('Force operation without confirmation prompts?');
```

## Anti-Pattern da Evitare Assolutamente

### ❌ Framework Prompts Obsoleti
```php
// MAI USARE
$email = $this->ask('Email?');
$type = $this->choice('Type?', $options);
```

### ❌ Accesso Diretto ai Modelli
```php
// MAI USARE
$user = User::where('email', $email)->first();
```

### ❌ Error Handling Scarso
```php
// MAI USARE
$user->type = $newType; // Senza controlli preventivi
```

### ❌ Array Manipulation Primitiva
```php
// MAI USARE
foreach ($types as $key => $type) {
    $options[$key] = $type->getLabel();
}
```

## Checklist Qualità Command

- [ ] `declare(strict_types=1);` presente
- [ ] Namespace corretto del modulo
- [ ] Laravel Prompts utilizzati correttamente
- [ ] XotData e Contracts per data access
- [ ] Error handling preventivo e chiaro
- [ ] Method existence checking dove necessario
- [ ] Enum handling moderno con tryFrom()
- [ ] Array helpers per manipolazioni eleganti
- [ ] Feedback utente chiaro (info/error)
- [ ] PHPDoc completo con tipi
- [ ] Future implementation commentata
- [ ] Confirmation per azioni distruttive

## Collegamenti
- [ChangeTypeCommand.php](../app/Console/Commands/ChangeTypeCommand.php) - Il comando supremo di riferimento
- [README.md](domain-01.md)
- [.cursor/rules/console-commands-philosophy.mdc](../../../.cursor/rules/console-commands-philosophy.mdc)
- [.windsurf/rules/console-commands-philosophy.mdc](../../../.windsurf/rules/console-commands-philosophy.mdc)



---

## Fonte: `docs/console-commands-philosophy-2.md`

---
title: "Filosofia dei Console Commands in Laraxot (Standard Supremo)"
type: concept
tags: [console, commands, philosophy]
created: 2026-07-14
updated: 2026-07-14
qmd: "console-commands-philosophy-2 filosofia dei console commands in laraxot (standard supremo)"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-1.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention-1.md"
  - "./actions-path-convention-2.md"
  - "./actions-path-convention.md"
---

# Filosofia dei Console Commands in Laraxot (Standard Supremo)

## Filosofia Fondamentale

### Principi Immutabili
- **Strict Types**: `declare(strict_types=1);` sempre obbligatorio
- **Laravel Prompts Moderni**: Solo `text()`, `select()`, `confirm()` - mai `ask()` o `choice()` obsolete
- **Contracts e XotData**: Mai accesso diretto ai modelli, sempre tramite `UserContract` e `XotData::make()`
- **Error Handling Robusto**: Controlli preventivi con `method_exists()`, `is_null()`, validazioni
- **Enum Handling Moderno**: Gestione con `tryFrom()`, `getLabel()`, type safety completa
- **Array Helpers Eleganti**: `Arr::mapWithKeys()`, `Arr::where()` per manipolazioni funzionali

### Religione dei Command
- *"Non avrai altro framework di prompts all'infuori di Laravel Prompts"*
- *"Non avrai altro accesso ai modelli all'infuori di XotData e Contracts"*
- *"Non avrai altro error handling all'infuori di quello preventivo e chiaro"*

### Politica Architetturale
- **Centralizzazione**: Tutto passa per XotData, nessun bypass
- **Contracts**: Astrazione obbligatoria, mai implementation coupling
- **Type Safety**: PHPDoc completo, generics, union types quando necessari
- **User Experience**: Feedback chiaro, errori comprensibili, flusso logico

### Zen dell'Interaction Design
- Serenità nel flusso utente: prompts chiari, opzioni ben definite
- Error handling che non confonde: messaggi specifici, return immediato
- Code commentato per evoluzioni future: activity logging, audit trail
- Documentazione che guida: PHPDoc completo, esempi pratici

## Template Supremo per Command

```php
<?php

declare(strict_types=1);

namespace Modules\\{ModuleName}\\Console\\Commands;

use Illuminate\\Console\\Command;
use Modules\\Xot\\Contracts\\UserContract;
use Modules\\Xot\\Datas\\XotData;
use Illuminate\\Support\\Arr;

use function Laravel\\Prompts\\text;
use function Laravel\\Prompts\\select;
use function Laravel\\Prompts\\confirm;

class {CommandName}Command extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $name = '{module}:{action}';

    /**
     * The console command description.
     *
     * @var string|null
     */
    protected $description = 'Detailed description of what this command does';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        // Input gathering with Laravel Prompts
        $input = text('Prompt description?');
        
        // Data retrieval via XotData and Contracts
        /** @var UserContract */
        $entity = XotData::make()->getMethodByParameter($input);
        
        // Robust error handling
        if (!$entity) {
            $this->error(\"Entity with '{$input}' not found.\");
            return;
        }
        
        // Method existence checking
        if (!method_exists($entity, 'requiredMethod')) {
            $this->error('Entity does not have required method.');
            return;
        }
        
        // Current state information
        $this->info(\"Current state: {$entity->currentValue}\");
        
        // Options preparation with Array helpers
        $options = Arr::mapWithKeys($entity->getOptions(),
            function ($item, string $key) use ($someClass) {
                $label = $someClass::tryFrom($key)->getLabel();
                return [$key => $label];
            }
        );
        
        // User selection
        $newValue = select('Select new option:', $options);
        
        // Confirmation for destructive actions
        if (!confirm('Are you sure?')) {
            $this->info('Operation cancelled.');
            return;
        }
        
        // State update
        $entity->property = $newValue;
        $entity->save();
        
        // Success feedback
        $this->info(\"Operation completed successfully for {$input}\");
        
        // Future implementation placeholders
        // $this->logActivity($entity, $oldValue, $newValue);
        // $this->sendNotification($entity);
    }
}
```

## Esempi Concreti per Diversi Scenari

### Command per User Management
```php
// user:change-type, user:activate, user:deactivate
$email = text('User email?');
$user = XotData::make()->getUserByEmail($email);
```

### Command per Data Migration
```php
// data:migrate, data:clean, data:validate
$source = select('Source:', ['database', 'file', 'api']);
$target = select('Target:', ['production', 'staging', 'local']);
```

### Command per System Management
```php
// system:backup, system:restore, system:health-check
$operation = select('Operation:', $this->getSystemOperations());
$force = confirm('Force operation without confirmation prompts?');
```

## Anti-Pattern da Evitare Assolutamente

### ❌ Framework Prompts Obsoleti
```php
// MAI USARE
$email = $this->ask('Email?');
$type = $this->choice('Type?', $options);
```

### ❌ Accesso Diretto ai Modelli
```php
// MAI USARE
$user = User::where('email', $email)->first();
```

### ❌ Error Handling Scarso
```php
// MAI USARE
$user->type = $newType; // Senza controlli preventivi
```

### ❌ Array Manipulation Primitiva
```php
// MAI USARE
foreach ($types as $key => $type) {
    $options[$key] = $type->getLabel();
}
```

## Checklist Qualità Command

- [ ] `declare(strict_types=1);` presente
- [ ] Namespace corretto del modulo
- [ ] Laravel Prompts utilizzati correttamente
- [ ] XotData e Contracts per data access
- [ ] Error handling preventivo e chiaro
- [ ] Method existence checking dove necessario
- [ ] Enum handling moderno con tryFrom()
- [ ] Array helpers per manipolazioni eleganti
- [ ] Feedback utente chiaro (info/error)
- [ ] PHPDoc completo con tipi
- [ ] Future implementation commentata
- [ ] Confirmation per azioni distruttive

## Collegamenti
- [ChangeTypeCommand.php](../app/Console/Commands/ChangeTypeCommand.php) - Il comando supremo di riferimento
- [README.md](domain-01.md)
- [.cursor/rules/console-commands-philosophy.mdc](../../../.cursor/rules/console-commands-philosophy.mdc)
- [.windsurf/rules/console-commands-philosophy.mdc](../../../.windsurf/rules/console-commands-philosophy.mdc)

- [README.md](domain-01.md)
- [.cursor/rules/console-commands-philosophy.mdc](../../../.cursor/rules/console-commands-philosophy.mdc)
- [.windsurf/rules/console-commands-philosophy.mdc](../../../.windsurf/rules/console-commands-philosophy.mdc)

*Ultimo aggiornamento: giugno 2025 - Standard estratto dal capolavoro ChangeTypeCommand.php*

---

## Fonte: `docs/console-commands-philosophy.md`

---
title: "Filosofia dei Console Commands in Laraxot (Standard Supremo)"
type: concept
tags: [console, commands, philosophy]
created: 2026-07-14
updated: 2026-07-14
qmd: "console-commands-philosophy filosofia dei console commands in laraxot (standard supremo)"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Filosofia dei Console Commands in Laraxot (Standard Supremo)

## Filosofia Fondamentale

### Principi Immutabili
- **Strict Types**: `declare(strict_types=1);` sempre obbligatorio
- **Laravel Prompts Moderni**: Solo `text()`, `select()`, `confirm()` - mai `ask()` o `choice()` obsolete
- **Contracts e XotData**: Mai accesso diretto ai modelli, sempre tramite `UserContract` e `XotData::make()`
- **Error Handling Robusto**: Controlli preventivi con `method_exists()`, `is_null()`, validazioni
- **Enum Handling Moderno**: Gestione con `tryFrom()`, `getLabel()`, type safety completa
- **Array Helpers Eleganti**: `Arr::mapWithKeys()`, `Arr::where()` per manipolazioni funzionali

### Religione dei Command
- *"Non avrai altro framework di prompts all'infuori di Laravel Prompts"*
- *"Non avrai altro accesso ai modelli all'infuori di XotData e Contracts"*
- *"Non avrai altro error handling all'infuori di quello preventivo e chiaro"*

### Politica Architetturale
- **Centralizzazione**: Tutto passa per XotData, nessun bypass
- **Contracts**: Astrazione obbligatoria, mai implementation coupling
- **Type Safety**: PHPDoc completo, generics, union types quando necessari
- **User Experience**: Feedback chiaro, errori comprensibili, flusso logico

### Zen dell'Interaction Design
- Serenità nel flusso utente: prompts chiari, opzioni ben definite
- Error handling che non confonde: messaggi specifici, return immediato
- Code commentato per evoluzioni future: activity logging, audit trail
- Documentazione che guida: PHPDoc completo, esempi pratici

## Template Supremo per Command

```php
<?php

declare(strict_types=1);

namespace Modules\\{ModuleName}\\Console\\Commands;

use Illuminate\\Console\\Command;
use Modules\\Xot\\Contracts\\UserContract;
use Modules\\Xot\\Datas\\XotData;
use Illuminate\\Support\\Arr;

use function Laravel\\Prompts\\text;
use function Laravel\\Prompts\\select;
use function Laravel\\Prompts\\confirm;

class {CommandName}Command extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $name = '{module}:{action}';

    /**
     * The console command description.
     *
     * @var string|null
     */
    protected $description = 'Detailed description of what this command does';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        // Input gathering with Laravel Prompts
        $input = text('Prompt description?');
        
        // Data retrieval via XotData and Contracts
        /** @var UserContract */
        $entity = XotData::make()->getMethodByParameter($input);
        
        // Robust error handling
        if (!$entity) {
            $this->error(\"Entity with '{$input}' not found.\");
            return;
        }
        
        // Method existence checking
        if (!method_exists($entity, 'requiredMethod')) {
            $this->error('Entity does not have required method.');
            return;
        }
        
        // Current state information
        $this->info(\"Current state: {$entity->currentValue}\");
        
        // Options preparation with Array helpers
        $options = Arr::mapWithKeys($entity->getOptions(),
            function ($item, string $key) use ($someClass) {
                $label = $someClass::tryFrom($key)->getLabel();
                return [$key => $label];
            }
        );
        
        // User selection
        $newValue = select('Select new option:', $options);
        
        // Confirmation for destructive actions
        if (!confirm('Are you sure?')) {
            $this->info('Operation cancelled.');
            return;
        }
        
        // State update
        $entity->property = $newValue;
        $entity->save();
        
        // Success feedback
        $this->info(\"Operation completed successfully for {$input}\");
        
        // Future implementation placeholders
        // $this->logActivity($entity, $oldValue, $newValue);
        // $this->sendNotification($entity);
    }
}
```

## Esempi Concreti per Diversi Scenari

### Command per User Management
```php
// user:change-type, user:activate, user:deactivate
$email = text('User email?');
$user = XotData::make()->getUserByEmail($email);
```

### Command per Data Migration
```php
// data:migrate, data:clean, data:validate
$source = select('Source:', ['database', 'file', 'api']);
$target = select('Target:', ['production', 'staging', 'local']);
```

### Command per System Management
```php
// system:backup, system:restore, system:health-check
$operation = select('Operation:', $this->getSystemOperations());
$force = confirm('Force operation without confirmation prompts?');
```

## Anti-Pattern da Evitare Assolutamente

### ❌ Framework Prompts Obsoleti
```php
// MAI USARE
$email = $this->ask('Email?');
$type = $this->choice('Type?', $options);
```

### ❌ Accesso Diretto ai Modelli
```php
// MAI USARE
$user = User::where('email', $email)->first();
```

### ❌ Error Handling Scarso
```php
// MAI USARE
$user->type = $newType; // Senza controlli preventivi
```

### ❌ Array Manipulation Primitiva
```php
// MAI USARE
foreach ($types as $key => $type) {
    $options[$key] = $type->getLabel();
}
```

## Checklist Qualità Command

- [ ] `declare(strict_types=1);` presente
- [ ] Namespace corretto del modulo
- [ ] Laravel Prompts utilizzati correttamente
- [ ] XotData e Contracts per data access
- [ ] Error handling preventivo e chiaro
- [ ] Method existence checking dove necessario
- [ ] Enum handling moderno con tryFrom()
- [ ] Array helpers per manipolazioni eleganti
- [ ] Feedback utente chiaro (info/error)
- [ ] PHPDoc completo con tipi
- [ ] Future implementation commentata
- [ ] Confirmation per azioni distruttive

## Collegamenti
- [ChangeTypeCommand.php](../app/Console/Commands/ChangeTypeCommand.php) - Il comando supremo di riferimento
- [README.md](domain-01.md)
- [.cursor/rules/console-commands-philosophy.mdc](../../../.cursor/rules/console-commands-philosophy.mdc)
- [.windsurf/rules/console-commands-philosophy.mdc](../../../.windsurf/rules/console-commands-philosophy.mdc)

- [README.md](domain-01.md)
- [.cursor/rules/console-commands-philosophy.mdc](../../../.cursor/rules/console-commands-philosophy.mdc)
- [.windsurf/rules/console-commands-philosophy.mdc](../../../.windsurf/rules/console-commands-philosophy.mdc)
- [README.md](domain-01.md)
- [.cursor/rules/console_commands_philosophy.mdc](../../../.cursor/rules/console_commands_philosophy.mdc)
- [.windsurf/rules/console_commands_philosophy.mdc](../../../.windsurf/rules/console_commands_philosophy.mdc)

*Ultimo aggiornamento: giugno 2025 - Standard estratto dal capolavoro ChangeTypeCommand.php*

---

## Fonte: `docs/console_commands/README.md`

---
title: "Comandi Console - Modulo User"
type: concept
tags: [readme]
created: 2026-07-14
updated: 2026-12-24
qmd: "readme comandi console - modulo user"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "../wiki/reference/raccolta-funzionalita.md#assign-module-command-f039f349d7"
  - "../wiki/reference/raccolta-strumenti.md#change-password-command-fbd1c93ba9"
  - "../wiki/reference/raccolta-conoscenza.md#console-commands-philosophy-50436fdaba"
  - "./console-commands-philosophy.md"
  - "./console-commands-philosophy.md"
  - "./console-commands-philosophy.md"
  - "../wiki/reference/raccolta-funzionalita.md#console-commands-5b077782a7"
---

# Comandi Console - Modulo User

## Panoramica
I comandi console del modulo User forniscono interfacce interattive moderne per la gestione di utenti, ruoli, moduli e password. Tutti i comandi seguono gli standard Laraxot con tipizzazione rigorosa e gestione errori robusta.

## Comandi Disponibili

### ChangePasswordCommand
**Comando**: `user:change-password`
**Descrizione**: Cambia la password di un utente esistente
**Funzionalità**:
- ✅ Interfaccia interattiva con Laravel Prompts
- ✅ Validazione email e password
- ✅ Controllo esistenza utente
- ✅ Aggiornamento automatico scadenza password
- ✅ Reset flag OTP
- ✅ Evento NewPasswordSet
- ✅ Gestione errori completa

**Utilizzo**:
```bash
# Interattivo
php artisan user:change-password

# Con email specificata
php artisan user:change-password --email=user@example.com
```

**Esempio Output**:
```
Inserisci l'email dell'utente: admin@example.com
Enter the new password: ********
Confirm the new password: ********
Password changed successfully!
```

### AssignModuleCommand
**Comando**: `user:assign-module`
**Descrizione**: Assegnazione/revoca moduli con multiselect pre-checked
**Funzionalità**:
- ✅ Multiselect interattivo con Laravel Prompts
- ✅ Moduli già assegnati pre-checked
- ✅ Assegnazione nuovi moduli
- ✅ Revoca moduli dechecked
- ✅ Feedback visivo completo
- ✅ Gestione errori robusta

**Utilizzo**:
```bash
php artisan user:assign-module
```

**Esempio Output**:
```
email ? admin@example.com
Current modules for admin@example.com: User, Xot, UI

Select modules (checked = assigned, unchecked = will be revoked):
 ◉ User
 ◉ Xot
 ◉ UI
 ◯ Performance
 ◯ Patient

✓ Assigned module: Performance
✗ Revoked module: UI
Module assignment updated for admin@example.com
```

### AssignRoleCommand
**Comando**: `user:assign-role`
**Descrizione**: Assegnazione ruoli specifici
**Documentazione**: [Dettagli](assign-role-command.md)

### RemoveRoleCommand
**Comando**: `user:remove-role`
**Descrizione**: Rimozione ruoli specifici
**Documentazione**: [Dettagli](remove-role-command.md)

### SuperAdminCommand
**Comando**: `user:super-admin`
**Descrizione**: Gestione super admin
**Documentazione**: [Dettagli](super-admin-command.md)

## Architettura

### Filosofia Laraxot
- **Strict Types**: `declare(strict_types=1);` obbligatorio
- **Laravel Prompts**: Solo API moderne (`text()`, `multiselect()`, `password()`)
- **XotData**: Accesso centralizzato ai dati
- **Contracts**: Type safety con interfacce
- **Error Handling**: Controlli preventivi e gestione eccezioni

### Pattern Comuni
```php
// Recupero utente con controllo
$user = XotData::make()->getUserByEmail($email);
if (!$user) {
    $this->error("User with email '{$email}' not found.");
    return Command::FAILURE;
}

// Prompts interattivi
$email = text('email ?');
$selectedModules = multiselect(
    label: 'Select modules',
    options: $modules_opts,
    default: $currentModules,
    required: false,
    scroll: 10,
);

// Gestione password
$password = password('Enter new password:');
$confirmPassword = password('Confirm password:');
```

## Gestione Password

### Configurazione Password
- **Scadenza**: Configurata tramite `PasswordData::make()->expires_in` (default: 60 giorni)
- **Validazione**: Minimo 8 caratteri, regole configurabili
- **Hash**: Utilizzo di `Hash::make()` per sicurezza
- **OTP Reset**: Flag `is_otp` resettato automaticamente

### Campi Aggiornati
```php
$user->update([
    'password_expires_at' => now()->addDays($passwordData->expires_in),
    'is_otp' => false,
    'password' => Hash::make($password),
    'updated_by' => 'console-command',
]);
```

### Eventi
- **NewPasswordSet**: Dispatched dopo aggiornamento password
- **Audit Trail**: Campo `updated_by` tracciato
- **Notifiche**: Possibilità di notificare utente

## Gestione Ruoli

### Pattern dei Ruoli
- **Formato**: `{module}::admin` (es. `user::admin`, `performance::admin`)
- **Creazione**: `Role::firstOrCreate()` automatica
- **Guard**: Default web guard
- **Relazioni**: `model_has_roles` pivot table

### Operazioni Supportate
- **Assegnazione**: `$user->assignRole($role)`
- **Revoca**: `$user->removeRole($role_name)`
- **Verifica**: `$user->hasRole($role)`
- **Lista**: `$user->roles` (relazione)

## Best Practices

### Codice
- Utilizzare sempre `declare(strict_types=1);`
- Implementare controlli preventivi per utenti non trovati
- Fornire feedback visivo chiaro per ogni operazione
- Gestire errori con messaggi appropriati
- Utilizzare contracts per type safety
- Restituire `Command::SUCCESS` o `Command::FAILURE`

### UX
- Mostrare stato corrente prima delle modifiche
- Utilizzare simboli visivi (✓, ✗) per feedback
- Permettere operazioni di revoca
- Fornire messaggi di riepilogo
- Gestire casi edge (utente non trovato, nessuna modifica)

### Testing
- Verificare sintassi con `php -l`
- Testare con utenti esistenti e non esistenti
- Verificare assegnazione e revoca
- Controllare feedback visivo
- Testare gestione errori
- Verificare eventi e notifiche

## Struttura File

```
Modules/User/
├── app/
│   └── Console/
│       └── Commands/
│           ├── ChangePasswordCommand.php
│           ├── AssignModuleCommand.php
│           ├── AssignRoleCommand.php
│           ├── RemoveRoleCommand.php
│           └── SuperAdminCommand.php
├── docs/
│   └── console_commands/
│       ├── README.md (questo file)
│       ├── change-password-command.md
│       ├── assign-module-command.md
│       ├── assign-role-command.md
│       └── super-admin-command.md
└── tests/
    └── Unit/
        └── Commands/
            ├── ChangePasswordCommandTest.php
            ├── AssignModuleCommandTest.php
            └── ...
```

## Collegamenti
- [Console Commands Philosophy](domain-03.md)
- [User Models](../models/readme.md)
- [Role Management](../models/role-management.md)
- [Password Management](domain-13.md#password-c5c7c30893)
- [README.md](domain-01.md)
- [User Models](domain-13.md#readme-1d83aff5f1)
- [Role Management](../models/role-management.md)
- [Password Management](domain-13.md#password-c5c7c30893)
- [README.md](domain-01.md)

## Aggiornamenti Recenti

### 2025-01-27 - ChangePasswordCommand
- ✅ **Interfaccia Moderna**: Utilizzo di Laravel Prompts per input
- ✅ **Validazione Email**: Controllo formato email prima del processing
- ✅ **Gestione Errori**: Try-catch completo con messaggi informativi
- ✅ **Informazioni Utente**: Display completo delle informazioni utente
- ✅ **Audit Trail**: Campo `updated_by` tracciato
- ✅ **Eventi**: Dispatched evento NewPasswordSet
- ✅ **Return Codes**: Utilizzo di Command::SUCCESS/FAILURE

### 2025-01-27 - AssignModuleCommand
- ✅ **Multiselect con Pre-checked**: I moduli già assegnati sono pre-checked
- ✅ **Revoca Moduli**: Possibilità di revocare moduli dechecking
- ✅ **Feedback Migliorato**: Messaggi chiari per assegnazioni e revoche
- ✅ **Gestione Errori**: Controlli preventivi per utenti non trovati
- ✅ **Documentazione**: Documentazione completa con esempi

## Prossimi Sviluppi

### Comandi Pianificati
- [ ] `user:reset-password` - Reset password con invio email
- [ ] `user:bulk-assign-role` - Assegnazione ruoli in massa
- [ ] `user:audit-log` - Visualizzazione log audit utente
- [ ] `user:sync-permissions` - Sincronizzazione permessi

### Miglioramenti Tecnici
- [ ] Test di integrazione completi
- [ ] Validazione input avanzata
- [ ] Logging strutturato
- [ ] Metriche di utilizzo


---

## Fonte: `docs/console_commands/console-commands-philosophy-2.md`

---
title: "Filosofia dei Comandi Console - Modulo User"
type: concept
tags: [console, commands, philosophy]
created: 2026-07-14
updated: 2026-07-14
qmd: "console-commands-philosophy-2 filosofia dei comandi console - modulo user"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "../wiki/reference/raccolta-funzionalita.md#assign-module-command-f039f349d7"
  - "../wiki/reference/raccolta-strumenti.md#change-password-command-fbd1c93ba9"
  - "../wiki/reference/raccolta-conoscenza.md#console-commands-philosophy-50436fdaba"
  - "./console-commands-philosophy.md"
  - "./console-commands-philosophy.md"
  - "../wiki/reference/raccolta-funzionalita.md#console-commands-5b077782a7"
  - "./README.md"
---

# Filosofia dei Comandi Console - Modulo User

## Principi Fondamentali

### 1. Interattività Moderna
I comandi console del modulo User seguono la filosofia di **interattività moderna** utilizzando esclusivamente Laravel Prompts invece delle API legacy di Laravel Console.

**✅ CORRETTO**:
```php
use function Laravel\Prompts\text;
use function Laravel\Prompts\password;
use function Laravel\Prompts\multiselect;

$email = text('Inserisci l\'email dell\'utente:');
$password = password('Inserisci la nuova password:');
$modules = multiselect('Seleziona moduli:', $options);
```

**❌ ERRATO**:
```php
$email = $this->ask('Inserisci l\'email dell\'utente:');
$password = $this->secret('Inserisci la nuova password:');
$modules = $this->choice('Seleziona moduli:', $options);
```

### 2. Type Safety Rigorosa
Ogni comando deve implementare **type safety rigorosa** con:
- `declare(strict_types=1);` obbligatorio
- Tipi di ritorno espliciti per tutti i metodi
- Type hints per tutti i parametri
- PHPDoc completi per proprietà e metodi

```php
/**
 * Recupera l'utente tramite email.
 *
 * @param string $email Email dell'utente
 * @return \Modules\User\Models\User|null Utente trovato o null
 */
private function getUserByEmail(string $email): ?\Modules\User\Models\User
{
    // Implementazione
}
```

### 3. Gestione Errori Robusta
La gestione degli errori deve essere **preventiva e informativa**:

```php
public function handle(): int
{
    try {
        // Controlli preventivi
        if (empty($email)) {
            $this->error('Email non fornita.');
            return Command::FAILURE;
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Email non valida: ' . $email);
            return Command::FAILURE;
        }
        
        // Logica principale
        $result = $this->processCommand();
        
        $this->info('Operazione completata con successo!');
        return Command::SUCCESS;
        
    } catch (\Exception $e) {
        $this->error('Errore durante l\'esecuzione: ' . $e->getMessage());
        return Command::FAILURE;
    }
}
```

### 4. Return Codes Standardizzati
Tutti i comandi devono utilizzare i **return codes standardizzati** di Laravel:

```php
return Command::SUCCESS;   // 0 - Operazione completata
return Command::FAILURE;   // 1 - Errore durante l'esecuzione
return Command::INVALID;   // 2 - Input non valido (se applicabile)
```

## Architettura e Design

### 1. Separazione delle Responsabilità
Ogni comando deve seguire il principio di **separazione delle responsabilità**:

```php
class ChangePasswordCommand extends Command
{
    // Metodo principale - coordinamento
    public function handle(): int { /* ... */ }
    
    // Metodi privati - responsabilità specifiche
    private function getUserEmail(): string { /* ... */ }
    private function getUserByEmail(string $email): ?User { /* ... */ }
    private function displayUserInfo(User $user): void { /* ... */ }
    private function getNewPassword(): string { /* ... */ }
    private function confirmPassword(string $password): ?string { /* ... */ }
    private function updateUserPassword(User $user, string $password): void { /* ... */ }
}
```

### 2. Pattern di Validazione
La validazione deve seguire un **pattern consistente**:

```php
// 1. Controllo esistenza
if (empty($value)) {
    $this->error('Valore non fornito.');
    return Command::FAILURE;
}

// 2. Controllo formato
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $this->error('Formato non valido: ' . $email);
    return Command::FAILURE;
}

// 3. Controllo business logic
if (!$this->businessRuleCheck($value)) {
    $this->error('Regola business non soddisfatta.');
    return Command::FAILURE;
}
```

### 3. Feedback Utente
Il feedback deve essere **chiaro e informativo**:

```php
// Informazioni utente
$this->info('=== Informazioni Utente ===');
$this->info("ID: {$user->id}");
$this->info("Email: {$user->email}");
$this->info('==========================');

// Successo
$this->info('Operazione completata con successo!');
$this->info("Utente: {$user->email}");

// Errori
$this->error('Errore durante l\'operazione: ' . $message);

// Warning
$this->warn('Attenzione: ' . $warning);
```

## Integrazione con Laraxot

### 1. Utilizzo di XotData
I comandi devono utilizzare **XotData** per l'accesso ai dati:

```php
// ✅ CORRETTO
$user = XotData::make()->getUserByEmail($email);

// ❌ ERRATO
$user = User::where('email', $email)->first();
```

### 2. Contracts e Interfacce
Utilizzare sempre **contracts e interfacce** per type safety:

```php
use Modules\Xot\Contracts\UserContract;

private function getUserByEmail(string $email): ?UserContract
{
    return XotData::make()->getUserByEmail($email);
}
```

### 3. Eventi e Notifiche
I comandi devono **dispatched eventi appropriati**:

```php
// Dopo operazione di successo
event(new NewPasswordSet($user));

// Dopo assegnazione ruolo
event(new RoleAssigned($user, $role));

// Dopo creazione utente
event(new UserCreated($user));
```

## Best Practices per UX

### 1. Prompts Intelligenti
I prompts devono essere **intelligenti e contestuali**:

```php
// Con placeholder informativo
$email = text('Inserisci l\'email dell\'utente:')
    ->placeholder('es. admin@example.com');

// Con validazione in tempo reale
$email = text('Inserisci l\'email dell\'utente:')
    ->validate(fn (string $value): string|bool => 
        filter_var($value, FILTER_VALIDATE_EMAIL) ? true : 'Email non valida'
    );

// Con opzioni predefinite
$modules = multiselect(
    label: 'Seleziona moduli',
    options: $modules_opts,
    default: $currentModules,  // Pre-checked
    required: false,
    scroll: 10,
);
```

### 2. Conferme e Validazioni
Implementare **conferme e validazioni** appropriate:

```php
// Conferma password
$password = password('Inserisci la nuova password:');
$confirmPassword = password('Conferma la nuova password:');

if ($password !== $confirmPassword) {
    $this->error('Le password non coincidono!');
    return Command::FAILURE;
}

// Conferma operazioni distruttive
if (!$this->confirm('Sei sicuro di voler eliminare questo utente?')) {
    $this->info('Operazione annullata.');
    return Command::SUCCESS;
}
```

### 3. Output Strutturato
L'output deve essere **strutturato e leggibile**:

```php
// Header informativo
$this->info('=== GESTIONE UTENTI ===');
$this->info('Comando: ' . $this->getName());
$this->info('Timestamp: ' . now()->format('d/m/Y H:i:s'));
$this->info('========================');

// Dettagli operazione
$this->info('Operazione completata:');
$this->info("  - Utente: {$user->email}");
$this->info("  - Ruolo: {$role->name}");
$this->info("  - Timestamp: {$user->updated_at->format('d/m/Y H:i:s')}");

// Footer
$this->info('========================');
$this->info('Operazione completata con successo!');
```

## Sicurezza e Compliance

### 1. Validazione Input
Implementare **validazione input rigorosa**:

```php
// Sanitizzazione
$email = trim($email);
$email = strtolower($email);

// Validazione formato
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $this->error('Email non valida: ' . $email);
    return Command::FAILURE;
}

// Validazione business rules
if (strlen($password) < 8) {
    $this->error('Password troppo corta (minimo 8 caratteri)');
    return Command::FAILURE;
}
```

### 2. Audit Trail
Mantenere **audit trail completo**:

```php
// Tracciamento operazioni
$user->update([
    'password' => Hash::make($password),
    'updated_by' => 'console-command',
    'updated_at' => now(),
]);

// Logging
\Log::info('Password cambiata via console', [
    'user_id' => $user->id,
    'email' => $user->email,
    'command' => $this->getName(),
    'timestamp' => now(),
]);
```

### 3. Controlli di Accesso
Implementare **controlli di accesso appropriati**:

```php
// Verifica permessi
if (!$this->userCanPerformAction($action)) {
    $this->error('Non hai i permessi per eseguire questa operazione.');
    return Command::FAILURE;
}

// Verifica ambiente
if (app()->environment('production')) {
    if (!$this->confirm('Stai operando in produzione. Continuare?')) {
        $this->info('Operazione annullata.');
        return Command::SUCCESS;
    }
}
```

## Testing e Qualità

### 1. Test Unitari
Ogni comando deve avere **test unitari completi**:

```php
#[Test]
#[Group('console-commands')]
public function it_changes_user_password_successfully(): void
{
    // Arrange
    $user = User::factory()->create();
    
    // Act
    $result = $this->artisan('user:change-password', [
        '--email' => $user->email
    ]);
    
    // Assert
    $result->assertExitCode(Command::SUCCESS);
    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'updated_by' => 'console-command',
    ]);
}
```

### 2. Test di Integrazione
Implementare **test di integrazione** per scenari complessi:

```php
#[Test]
#[Group('console-commands')]
public function it_handles_nonexistent_user_gracefully(): void
{
    // Act
    $result = $this->artisan('user:change-password', [
        '--email' => 'nonexistent@example.com'
    ]);
    
    // Assert
    $result->assertExitCode(Command::FAILURE);
    $result->expectsOutput('Utente con email \'nonexistent@example.com\' non trovato.');
}
```

### 3. Test di Performance
Verificare **performance e scalabilità**:

```php
#[Test]
#[Group('console-commands')]
public function it_handles_large_datasets_efficiently(): void
{
    // Arrange
    User::factory()->count(1000)->create();
    
    // Act & Assert
    $startTime = microtime(true);
    
    $result = $this->artisan('user:list');
    
    $endTime = microtime(true);
    $executionTime = $endTime - $startTime;
    
    $this->assertLessThan(5.0, $executionTime, 'Comando troppo lento');
    $result->assertExitCode(Command::SUCCESS);
}
```

## Evoluzione e Manutenzione

### 1. Versioning
Mantenere **versioning chiaro** per ogni comando:

```php
/**
 * ChangePasswordCommand
 * 
 * @version 2.0
 * @since 2025-01-27
 * @author Laraxot Team
 */
class ChangePasswordCommand extends Command
{
    // ...
}
```

### 2. Changelog
Mantenere **changelog dettagliato**:

```markdown
## Changelog

### 2.0 - 2025-01-27
- ✅ Migrazione a Laravel Prompts
- ✅ Validazione email migliorata
- ✅ Gestione errori robusta
- ✅ Return codes standardizzati

### 1.0 - 2025-01-20
- ✅ Funzionalità base
- ✅ Interfaccia console
- ✅ Gestione password
```

### 3. Deprecation Policy
Implementare **politica di deprecazione**:

```php
// Metodo deprecato
/**
 * @deprecated Since version 2.0, use getNewPassword() instead
 */
private function getPasswordLegacy(): string
{
    trigger_error('Method ' . __METHOD__ . ' is deprecated', E_USER_DEPRECATED);
    return $this->getNewPassword();
}
```

## Collegamenti
- [README Comandi Console](domain-02.md)
- [README Comandi Console](domain-02.md)
- [ChangePasswordCommand](domain-13.md#change-password-command-fbd1c93ba9)
- [AssignModuleCommand](domain-10.md#assign-module-command-f039f349d7)
- [Testing Strategy](../testing/console-commands-testing.md)
- [Security Guidelines](../security/console-commands-security.md)

## Aggiornamenti

### 2025-01-27 - Versione 2.0
- ✅ **Filosofia Documentata**: Principi e best practice completi
- ✅ **Pattern Architetturali**: Separazione responsabilità e type safety
- ✅ **UX Guidelines**: Prompts intelligenti e feedback strutturato
- ✅ **Security Framework**: Validazione, audit trail e controlli accesso
- ✅ **Testing Strategy**: Test unitari, integrazione e performance
- ✅ **Maintenance Policy**: Versioning, changelog e deprecation

*Ultimo aggiornamento: 2025-01-27*