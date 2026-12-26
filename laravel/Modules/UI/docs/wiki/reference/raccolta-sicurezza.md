---
title: "UI · Sicurezza"
type: reference
qmd: "UI Sicurezza indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# UI · Sicurezza

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [auth pages](#auth-pages-c7a4fc6744) · `auth-pages.md`
- [auth pages](#auth-pages-05ea96db0c) · `auth_pages.md`
- [authentication](#authentication-f89a2e8f1e) · `authentication.md`

<a id="auth-pages-c7a4fc6744"></a>

## auth pages

Fonte `auth-pages.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "auth pages"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "auth pages"
issues: []
discussions: []
status: draft
~~~

</details>

# Pagine di Autenticazione

## Pagina di Logout con Folio e Volt

### Struttura
```php
// Themes/One/resources/views/pages/auth/logout.blade.php

<?php

use function Livewire\Volt\{state, mount};

state([
    'confirmingLogout' => false,
]);

$logout = function() {
    auth()->logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/');
};

?>

<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
    <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
        <div class="text-center">
            <h2 class="text-2xl font-bold mb-4">{{ __('Stai per essere disconnesso') }}</h2>
            <p class="text-gray-600 mb-6">{{ __('Sei sicuro di voler uscire?') }}</p>

            <div class="flex justify-center space-x-4">
                <button
                    wire:click="logout"
                    class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                >
                    {{ __('Esci') }}
                </button>

                <a
                    href="{{ url()->previous() }}"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
                >
                    {{ __('Annulla') }}
                </a>
            </div>
        </div>
    </div>
</div>
```

### Caratteristiche
1. **Architettura**
   - Utilizzo di Folio per il routing delle pagine
   - Implementazione con Volt per la gestione dello stato
   - Componente Livewire reattivo

2. **Funzionalità**
   - Gestione dello stato con Volt
   - Logout sicuro con invalidazione della sessione
   - Redirect automatico dopo il logout
   - Opzione di annullamento con ritorno alla pagina precedente

3. **Sicurezza**
   - Invalidazione della sessione
   - Rigenerazione del token CSRF
   - Protezione contro attacchi CSRF
   - Gestione sicura del logout

4. **UX/UI**
   - Design responsive con Tailwind
   - Feedback visivo immediato
   - Doppia opzione (conferma/annulla)
   - Animazioni fluide

5. **Accessibilità**
   - Testi tradotti
   - Struttura semantica
   - Focus visibile
   - Supporto tastiera

### Best Practices
1. Utilizzare Volt per la gestione dello stato
2. Implementare feedback visivi per le azioni
3. Garantire la sicurezza del processo di logout
4. Fornire opzioni di annullamento
5. Mantenere la coerenza con il design system

### Note Tecniche
1. **Folio**
   - La pagina viene automaticamente mappata alla rotta `/logout`
   - Non è necessario definire rotte manualmente
   - Supporto nativo per i middleware

2. **Volt**
   - Gestione reattiva dello stato
   - Metodi e proprietà automaticamente disponibili
   - Integrazione nativa con Livewire

3. **Livewire**
   - Interazioni reattive senza refresh
   - Gestione automatica degli stati
   - Ottimizzazione delle performance

### Best Practices
1. Mantenere il design semplice e intuitivo
2. Fornire feedback chiari all'utente
3. Garantire la sicurezza del processo di logout
4. Assicurare la responsività su tutti i dispositivi
5. Utilizzare le traduzioni per il supporto multilingua
# Pagine di Autenticazione

## Pagina di Logout con Folio e Volt

### Struttura
```php
// Themes/One/resources/views/pages/auth/logout.blade.php

<?php

use function Livewire\Volt\{state, mount};

state([
    'confirmingLogout' => false,
]);

$logout = function() {
    auth()->logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/');
};

?>

<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
    <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
        <div class="text-center">
            <h2 class="text-2xl font-bold mb-4">{{ __('Stai per essere disconnesso') }}</h2>
            <p class="text-gray-600 mb-6">{{ __('Sei sicuro di voler uscire?') }}</p>

            <div class="flex justify-center space-x-4">
                <button
                    wire:click="logout"
                    class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                >
                    {{ __('Esci') }}
                </button>

                <a
                    href="{{ url()->previous() }}"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
                >
                    {{ __('Annulla') }}
                </a>
            </div>
        </div>
    </div>
</div>
```

### Caratteristiche
1. **Architettura**
   - Utilizzo di Folio per il routing delle pagine
   - Implementazione con Volt per la gestione dello stato
   - Componente Livewire reattivo

2. **Funzionalità**
   - Gestione dello stato con Volt
   - Logout sicuro con invalidazione della sessione
   - Redirect automatico dopo il logout
   - Opzione di annullamento con ritorno alla pagina precedente

3. **Sicurezza**
   - Invalidazione della sessione
   - Rigenerazione del token CSRF
   - Protezione contro attacchi CSRF
   - Gestione sicura del logout

4. **UX/UI**
   - Design responsive con Tailwind
   - Feedback visivo immediato
   - Doppia opzione (conferma/annulla)
   - Animazioni fluide

5. **Accessibilità**
   - Testi tradotti
   - Struttura semantica
   - Focus visibile
   - Supporto tastiera

### Best Practices
1. Utilizzare Volt per la gestione dello stato
2. Implementare feedback visivi per le azioni
3. Garantire la sicurezza del processo di logout
4. Fornire opzioni di annullamento
5. Mantenere la coerenza con il design system

### Note Tecniche
1. **Folio**
   - La pagina viene automaticamente mappata alla rotta `/logout`
   - Non è necessario definire rotte manualmente
   - Supporto nativo per i middleware

2. **Volt**
   - Gestione reattiva dello stato
   - Metodi e proprietà automaticamente disponibili
   - Integrazione nativa con Livewire

3. **Livewire**
   - Interazioni reattive senza refresh
   - Gestione automatica degli stati
   - Ottimizzazione delle performance

### Best Practices
1. Mantenere il design semplice e intuitivo
2. Fornire feedback chiari all'utente
3. Garantire la sicurezza del processo di logout
4. Assicurare la responsività su tutti i dispositivi
5. Utilizzare le traduzioni per il supporto multilingua


<a id="auth-pages-05ea96db0c"></a>

## auth pages

Fonte `auth_pages.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "auth pages"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "auth pages"
issues: []
discussions: []
status: draft
~~~

</details>

# Pagine di Autenticazione

## Pagina di Logout con Folio e Volt

### Struttura
```php
// /var/www/html/base_<nome progetto>/laravel/Themes/One/resources/views/pages/auth/logout.blade.php

<?php

use function Livewire\Volt\{state, mount};

state([
    'confirmingLogout' => false,
]);

$logout = function() {
    auth()->logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/');
};

?>

<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
    <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
        <div class="text-center">
            <h2 class="text-2xl font-bold mb-4">{{ __('Stai per essere disconnesso') }}</h2>
            <p class="text-gray-600 mb-6">{{ __('Sei sicuro di voler uscire?') }}</p>

            <div class="flex justify-center space-x-4">
                <button
                    wire:click="logout"
                    class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                >
                    {{ __('Esci') }}
                </button>

                <a
                    href="{{ url()->previous() }}"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
                >
                    {{ __('Annulla') }}
                </a>
            </div>
        </div>
    </div>
</div>
```

### Caratteristiche
1. **Architettura**
   - Utilizzo di Folio per il routing delle pagine
   - Implementazione con Volt per la gestione dello stato
   - Componente Livewire reattivo

2. **Funzionalità**
   - Gestione dello stato con Volt
   - Logout sicuro con invalidazione della sessione
   - Redirect automatico dopo il logout
   - Opzione di annullamento con ritorno alla pagina precedente

3. **Sicurezza**
   - Invalidazione della sessione
   - Rigenerazione del token CSRF
   - Protezione contro attacchi CSRF
   - Gestione sicura del logout

4. **UX/UI**
   - Design responsive con Tailwind
   - Feedback visivo immediato
   - Doppia opzione (conferma/annulla)
   - Animazioni fluide

5. **Accessibilità**
   - Testi tradotti
   - Struttura semantica
   - Focus visibile
   - Supporto tastiera

### Best Practices
1. Utilizzare Volt per la gestione dello stato
2. Implementare feedback visivi per le azioni
3. Garantire la sicurezza del processo di logout
4. Fornire opzioni di annullamento
5. Mantenere la coerenza con il design system

### Note Tecniche
1. **Folio**
   - La pagina viene automaticamente mappata alla rotta `/logout`
   - Non è necessario definire rotte manualmente
   - Supporto nativo per i middleware

2. **Volt**
   - Gestione reattiva dello stato
   - Metodi e proprietà automaticamente disponibili
   - Integrazione nativa con Livewire

3. **Livewire**
   - Interazioni reattive senza refresh
   - Gestione automatica degli stati
   - Ottimizzazione delle performance

### Best Practices
1. Mantenere il design semplice e intuitivo
2. Fornire feedback chiari all'utente
3. Garantire la sicurezza del processo di logout
4. Assicurare la responsività su tutti i dispositivi
5. Utilizzare le traduzioni per il supporto multilingua


<a id="authentication-f89a2e8f1e"></a>

## authentication

Fonte `authentication.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "authentication"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "authentication"
issues: []
discussions: []
status: draft
~~~

</details>

# Autenticazione

## Architettura

Il sistema di autenticazione utilizza:
- **Folio** per la gestione delle pagine di autenticazione
- **Livewire Volt** per la gestione dello stato e delle interazioni
- **Laravel Localization** per la gestione delle traduzioni

## Struttura

### Pagine di Autenticazione
Le pagine di autenticazione si trovano in `Themes/One/resources/views/pages/auth/`:
- `login.blade.php` - Pagina di accesso
- `register.blade.php` - Pagina di registrazione
- `forgot-password.blade.php` - Pagina di recupero password
- `reset-password.blade.php` - Pagina di reset password

### Componenti UI
I componenti UI utilizzati si trovano in `Themes/One/resources/views/components/ui/`:
- `input.blade.php` - Campo di input
- `button.blade.php` - Pulsante
- `checkbox.blade.php` - Checkbox
- `text-link.blade.php` - Link testuale
- `logo.blade.php` - Logo

## Best Practices

### 1. Folio
- Utilizzare il middleware `guest` per le pagine di autenticazione
- Definire il nome della pagina con `name()`
- Utilizzare il layout principale con `<x-layouts.main>`

```php
use function Laravel\Folio\{middleware, name};

middleware(['guest']);
name('login');
```

### 2. Livewire Volt
- Utilizzare attributi di validazione
- Gestire gli eventi di autenticazione
- Utilizzare i componenti UI esistenti

```php
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new class extends Component
{
    #[Validate('required|email')]
    public $email = '';

    #[Validate('required')]
    public $password = '';

    public function authenticate()
    {
        $this->validate();
        // Logica di autenticazione
    }
};
```

### 3. Localizzazione
- Utilizzare le chiavi di traduzione per i testi
- Non hardcodare i testi nelle view
- Utilizzare i file di traduzione in `resources/lang`

```blade
<h2>{{ __('auth.login.title') }}</h2>
<x-ui.button>{{ __('auth.login.submit') }}</x-ui.button>
```

### 4. UI/UX
- Utilizzare i componenti UI esistenti
- Mantenere la coerenza visiva
- Supportare il tema scuro
- Rendere l'interfaccia responsive

```blade
<x-ui.input
    label="{{ __('auth.login.email') }}"
    type="email"
    id="email"
    name="email"
    wire:model="email"
/>
```

## Esempi

### ❌ Non Fare

```php
// Non creare controller manualmente
class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }
}

// Non aggiungere route manualmente
Route::get('/login', [AuthController::class, 'login']);

// Non hardcodare i testi
<h2>Sign in to your account</h2>
```

### ✅ Fare

```php
// Utilizzare Folio per la pagina
use function Laravel\Folio\{middleware, name};

middleware(['guest']);
name('login');

// Utilizzare Livewire Volt per la logica
new class extends Component
{
    #[Validate('required|email')]
    public $email = '';

    public function authenticate()
    {
        $this->validate();
        // Logica di autenticazione
    }
};

// Utilizzare i componenti UI e le traduzioni
<x-layouts.main>
    <h2>{{ __('auth.login.title') }}</h2>
    <x-ui.input label="{{ __('auth.login.email') }}" />
</x-layouts.main>
```

## Collegamenti Correlati
- [Documentazione Folio](https://laravel.com/docs/folio)
- [Documentazione Livewire Volt](https://livewire.laravel.com/docs/volt)
- [Documentazione Laravel Localization](https://github.com/mcamara/laravel-localization)
- [Best Practices UI](./ui_best_practices.md)
- [Regole Architetturali](raccolta-architettura.md#architecture-rules-4501b5ba69)
