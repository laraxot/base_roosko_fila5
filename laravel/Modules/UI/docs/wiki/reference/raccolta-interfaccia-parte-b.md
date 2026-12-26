---
title: "UI · Interfaccia parte b"
type: reference
qmd: "UI Interfaccia parte b indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# UI · Interfaccia parte b

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [components guide](#components-guide-07c46cd0c6) · `components-guide.md`
- [components](#components-000ec40866) · `components.md`
- [Guida ai Componenti UI](#components-guide-b4084be4db) · `components_guide.md`
- [conflict resolution tablelayoutenum](#conflict-resolution-tablelayoutenum-8262cdff16) · `conflict-resolution-tablelayoutenum.md`
- [conflict resolution tablelayoutenum](#conflict-resolution-tablelayoutenum-9a0caa437f) · `conflict_resolution_tablelayoutenum.md`
- [data display components](#data-display-components-71e6b3604b) · `data-display-components.md`
- [data display components](#data-display-components-4cdce346c4) · `data_display_components.md`
- [design system](#design-system-151d98ce1e) · `design-system.md`
- [design system](#design-system-a93c0a68c7) · `design_system.md`
- [table layout implementation example](#table-layout-implementation-example-3ca0507ca8) · `examples/table-layout-implementation-example.md`
- [feedback components](#feedback-components-6c6911f18b) · `feedback-components.md`
- [feedback components](#feedback-components-0d601e215f) · `feedback_components.md`
- [attach](#attach-7a5020ef81) · `filament/actions/attach.md`
- [Filament Action PDF](#pdf-d4a10a0805) · `filament/actions/pdf.md`
- [automatic translations](#automatic-translations-ec8c4abcdb) · `filament/automatic-translations.md`
- [best practices](#best-practices-4671da4b37) · `filament/best-practices.md`
- [component icon support](#component-icon-support-0ccec99408) · `filament/component-icon-support.md`
- [component methods compatibility](#component-methods-compatibility-30523a37f3) · `filament/component-methods-compatibility.md`
- [common errors](#common-errors-49790fc5ae) · `filament/errors/common-errors.md`
- [dropdown list item tag](#dropdown-list-item-tag-fed73e01c9) · `filament/errors/dropdown-list-item-tag.md`
- [static instance method incompatibility](#static-instance-method-incompatibility-a1f0f3bdcf) · `filament/errors/static-instance-method-incompatibility.md`
- [Filament 4 Components Development Guide](#filament-4-components-guide-c36a591ce0) · `filament/filament-4-components-guide.md`
- [Filament 4 Migration Guide](#filament-4-migration-guide-6a223e511e) · `filament/filament-4-migration-guide.md`

<a id="components-guide-07c46cd0c6"></a>

## components guide

Fonte `components-guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "components guide"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "components guide"
issues: []
discussions: []
status: draft
~~~

</details>

# Guida ai Componenti UI

## Layout

### Frontoffice
- Utilizzare `x-layouts.main` come layout principale
- Struttura standard:
  ```blade
  <x-layouts.main>
      <x-slot name="title">
          {{ __('Page Title') }}
      </x-slot>

      <div class="container mx-auto px-4">
          <!-- Contenuto della pagina -->
      </div>
  </x-layouts.main>
  ```

### Backoffice
- Utilizzare i layout Filament
- Non utilizzare i layout Filament nel frontoffice

## Componenti Filament

### Dropdown
Il componente dropdown di Filament offre una soluzione completa per i menu a tendina con le seguenti funzionalità:

```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <x-filament::button>
            {{ __('More actions') }}
        </x-filament::button>
    </x-slot>

    <x-filament::dropdown.list>
        <x-filament::dropdown.list.item>
            {{ __('View') }}
        </x-filament::dropdown.list.item>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

#### Caratteristiche Principali:
- **Trigger Personalizzabile**: Usa lo slot `trigger` per personalizzare il pulsante
- **Posizionamento**: Controlla il posizionamento con `placement` (top-start, top-end, bottom-start, bottom-end)
- **Larghezza**: Imposta la larghezza con `width` (xs, sm, md, lg, xl, 2xl, 3xl, 4xl, 5xl, 6xl, 7xl)
- **Altezza Massima**: Controlla l'altezza massima con `max-height`
- **Colori**: Supporto per colori (danger, info, primary, success, warning)
- **Icone**: Aggiungi icone con l'attributo `icon`
- **Badge**: Aggiungi badge con lo slot `badge`
- **Link**: Converti in link con `tag="a"` e `href`

### Avatar
Il componente avatar di Filament gestisce le immagini profilo con:

```blade
<x-filament::avatar
    src="{{ $user->profile_photo_url }}"
    alt="{{ $user->name }}"
    size="md"
/>
```

#### Caratteristiche:
- **Dimensioni**: sm, md, lg o classi personalizzate
- **Forma**: Controlla la forma con `:circular="true/false"`
- **Fallback**: Gestione automatica delle immagini mancanti

### Loading Indicator
Il componente loading indicator di Filament mostra lo stato di caricamento:

```blade
<x-filament::loading-indicator />
```

#### Caratteristiche:
- **Dimensioni**: sm, md, lg
- **Colori**: Personalizzabili
- **Animazione**: Smooth e responsive

## Best Practices

### Layout
- Mantenere la separazione tra frontoffice e backoffice
- Utilizzare i layout appropriati per ogni contesto
- Seguire la struttura standard dei layout
- Supportare il tema scuro

### Componenti
- Utilizzare i componenti Filament quando disponibili
- Personalizzare i componenti solo quando necessario
- Documentare i componenti personalizzati
- Testare in entrambi i temi

### Cosa NON fare
- ❌ Utilizzare layout Filament nel frontoffice
- ❌ Mischiare componenti tra frontoffice e backoffice
- ❌ Duplicare funzionalità già presenti in Filament
- ❌ Ignorare il supporto per il tema scuro

### Cosa fare
- ✅ Utilizzare `x-layouts.main` per il frontoffice
- ✅ Utilizzare i componenti Filament quando disponibili
- ✅ Seguire le convenzioni di naming
- ✅ Documentare i componenti personalizzati
- ✅ Testare in entrambi i temi

## Esempi di Implementazione

### Dropdown Utente
```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <button class="flex items-center">
            <x-filament::avatar
                src="{{ $user->profile_photo_url }}"
                alt="{{ $user->name }}"
                size="md"
            />
            <x-filament::icon
                name="heroicon-o-chevron-down"
                class="ml-1 h-4 w-4"
            />
        </button>
    </x-slot>

    <x-filament::dropdown.list>
        <x-filament::dropdown.list.item
            icon="heroicon-o-user"
            href="{{ route('profile.show') }}"
            tag="a"
        >
            {{ __('Profile') }}
        </x-filament::dropdown.list.item>

        <x-filament::dropdown.list.item
            icon="heroicon-o-cog-6-tooth"
            href="{{ route('settings') }}"
            tag="a"
        >
            {{ __('Settings') }}
        </x-filament::dropdown.list.item>

        <x-filament::dropdown.list.item
            icon="heroicon-o-arrow-right-on-rectangle"
            color="danger"
            wire:click="logout"
        >
            {{ __('Log Out') }}
        </x-filament::dropdown.list.item>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

### Loading State
```blade
<div>
    <x-filament::loading-indicator wire:loading />
    <div wire:loading.remove>
        {{ $content }}
    </div>
</div>
```

## Collegamenti Correlati
- [Documentazione Dropdown Filament](https://filamentphp.com/docs/3.x/support/blade-components/dropdown)
- [Documentazione Avatar Filament](https://filamentphp.com/docs/3.x/support/blade-components/avatar)
- [Documentazione Loading Indicator Filament](https://filamentphp.com/docs/3.x/support/blade-components/loading-indicator)

## Volt e Folio

Nel progetto la sintassi di default per i componenti Volt interattivi è **class-based** (`new class extends Livewire\Volt\Component`). Gli esempi qui sotto che usano `use function Livewire\Volt\{state, mount\}` sono **legacy/mantenimento**.

### Componenti Volt
- Utilizzare la direttiva `@volt` per i componenti Volt
- Struttura standard:
  ```blade
  @volt('component.name')
  <?php
  use function Livewire\Volt\{state, mount};

  state([
      'property' => null,
  ]);

  $action = function () {
      // Logica dell'azione
  };
  ?>

  <div>
      <!-- Template del componente -->
  </div>
  @endvolt
  ```

### Pagine Folio
- Utilizzare Folio per le pagine del frontoffice
- Struttura standard:
  ```blade
  <?php
  use function Laravel\Folio\{middleware, name};
  use function Livewire\Volt\{state, mount};

  middleware(['auth']);
  name('page.name');

  state([
      'property' => null,
  ]);
  ?>

  <x-layouts.main>
      <!-- Contenuto della pagina -->
  </x-layouts.main>
  ```

### Gestione dello Stato
- In class-based, usa proprietà `public` e inizializza in `mount(): void`
- Gli helper functional `state()` / `computed()` sono legacy/mantenimento (non per nuovi componenti)
- Gestire gli errori con try/catch
- Implementare stati di loading

### Esempi

#### Componente Volt
```blade
@volt('auth.logout')
<?php
use function Livewire\Volt\{state, mount};

state([
    'isLoggingOut' => false,
    'success' => false,
    'error' => false,
]);

$logout = function () {
    try {
        $this->isLoggingOut = true;
        // Logica di logout
        $this->success = true;
    } catch (\Exception $e) {
        $this->error = true;
    }
    $this->isLoggingOut = false;
};
?>

<div>
    @if($success)
        <!-- Success state -->
    @elseif($error)
        <!-- Error state -->
    @else
        <!-- Default state -->
    @endif

    @if($isLoggingOut)
        <x-filament::loading-indicator />
    @endif
</div>
@endvolt
```

#### Pagina Folio
```blade
<?php
use function Laravel\Folio\{middleware, name};
use function Livewire\Volt\{state, mount};

middleware(['auth']);
name('auth.logout');

state([
    'isLoggingOut' => false,
    'success' => false,
    'error' => false,
]);

$logout = function () {
    try {
        $this->isLoggingOut = true;
        // Logica di logout
        $this->success = true;
    } catch (\Exception $e) {
        $this->error = true;
    }
    $this->isLoggingOut = false;
};
?>

<x-layouts.main>
    <x-slot name="title">
        {{ __('auth.logout.title') }}
    </x-slot>

    <div>
        @if($success)
            <!-- Success state -->
        @elseif($error)
            <!-- Error state -->
        @else
            <!-- Default state -->
        @endif

        @if($isLoggingOut)
            <x-filament::loading-indicator />
        @endif
    </div>
</x-layouts.main>
```

### Best Practices

#### Gestione dello Stato
- Mantenere gli stati semplici e chiari
- Documentare gli stati e le loro transizioni
- Gestire correttamente gli errori
- Implementare stati di loading

#### Componenti
- Utilizzare la direttiva `@volt` per i componenti Volt
- Seguire la struttura standard
- Mantenere la separazione tra logica e presentazione
- Testare i componenti in isolamento

#### Cosa NON fare
- ❌ Omettere la direttiva `@volt` nei componenti Volt
- ❌ Mischiare logica di business con la presentazione
- ❌ Duplicare stati tra componenti
- ❌ Ignorare la gestione degli errori

#### Cosa fare
- ✅ Utilizzare la direttiva `@volt` per i componenti Volt
- ✅ Seguire la struttura standard per i componenti
- ✅ Gestire correttamente gli stati e le azioni
- ✅ Implementare la gestione degli errori
- ✅ Testare i componenti

## Componenti di Autenticazione

### User Dropdown
- Utilizzare `x-blocks.navigation.user-dropdown` per utenti autenticati
- Struttura standard:
  ```blade
  <x-blocks.navigation.user-dropdown :user="auth()->user()">
      <x-slot name="trigger">
          <x-filament::avatar
              src="{{ $user->profile_photo_url }}"
              alt="{{ $user->name }}"
          />
      </x-slot>
  </x-blocks.navigation.user-dropdown>
  ```

### Login Buttons
- Utilizzare `x-blocks.navigation.login-buttons` per utenti non autenticati
- Struttura standard:
  ```blade
  <x-blocks.navigation.login-buttons>
      <x-ui.button
          href="{{ route('login') }}"
          color="primary"
      >
          {{ __('auth.login.link') }}
      </x-ui.button>

      <x-ui.button
          href="{{ route('register') }}"
          color="secondary"
      >
          {{ __('auth.register.link') }}
      </x-ui.button>
  </x-blocks.navigation.login-buttons>
  ```

### Gestione dello Stato
- Utilizzare `@auth` e `@else` per gestire gli stati
- Esempio:
  ```blade
  @auth
      <x-blocks.navigation.user-dropdown :user="auth()->user()" />
  @else
      <x-blocks.navigation.login-buttons />
  @endauth
  ```

### Traduzioni
- Utilizzare il namespace `auth.` per le traduzioni
- Struttura standard:
  ```php
  return [
      'login' => [
          'title' => 'Login',
          'email' => 'Email',
          'password' => 'Password',
          'remember_me' => 'Remember me',
          'forgot_password' => 'Forgot password?',
          'submit' => 'Login',
          'link' => 'Login',
      ],
      'register' => [
          'title' => 'Register',
          'email' => 'Email',
          'password' => 'Password',
          'confirm_password' => 'Confirm password',
          'submit' => 'Register',
          'link' => 'Register',
      ],
      'logout' => [
          'title' => 'Logout',
          'confirm_message' => 'Are you sure you want to log out?',
          'success_title' => 'Logged out successfully',
          'success_message' => 'You have been logged out.',
          'error_title' => 'Error',
          'error_message' => 'An error occurred while logging out.',
          'confirm_button' => 'Logout',
          'cancel_button' => 'Cancel',
          'back_to_home' => 'Back to home',
          'try_again' => 'Try again',
      ],
      'user_dropdown' => [
          'manage_account' => 'Manage Account',
          'profile' => 'Profile',
          'settings' => 'Settings',
          'logout' => 'Logout',
      ],
  ];
  ```

### Best Practices

#### Componenti
- Mantenere la separazione tra stati autenticati e non
- Utilizzare i componenti appropriati
- Gestire correttamente le traduzioni
- Supportare il tema scuro

#### Traduzioni
- Utilizzare chiavi semantiche
- Mantenere la coerenza nella struttura
- Documentare le traduzioni
- Testare in tutte le lingue

#### Cosa NON fare
- ❌ Mischiare stati autenticati e non
- ❌ Duplicare logica di autenticazione
- ❌ Ignorare le traduzioni
- ❌ Ignorare il supporto per il tema scuro

#### Cosa fare
- ✅ Utilizzare i componenti appropriati
- ✅ Seguire la struttura standard
- ✅ Gestire correttamente le traduzioni
- ✅ Testare in entrambi gli stati
# Guida ai Componenti UI

## Layout

### Frontoffice
- Utilizzare `x-layouts.main` come layout principale
- Struttura standard:
  ```blade
  <x-layouts.main>
      <x-slot name="title">
          {{ __('Page Title') }}
      </x-slot>

      <div class="container mx-auto px-4">
          <!-- Contenuto della pagina -->
      </div>
  </x-layouts.main>
  ```

### Backoffice
- Utilizzare i layout Filament
- Non utilizzare i layout Filament nel frontoffice

## Componenti Filament

### Dropdown
Il componente dropdown di Filament offre una soluzione completa per i menu a tendina con le seguenti funzionalità:

```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <x-filament::button>
            {{ __('More actions') }}
        </x-filament::button>
    </x-slot>

    <x-filament::dropdown.list>
        <x-filament::dropdown.list.item>
            {{ __('View') }}
        </x-filament::dropdown.list.item>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

#### Caratteristiche Principali:
- **Trigger Personalizzabile**: Usa lo slot `trigger` per personalizzare il pulsante
- **Posizionamento**: Controlla il posizionamento con `placement` (top-start, top-end, bottom-start, bottom-end)
- **Larghezza**: Imposta la larghezza con `width` (xs, sm, md, lg, xl, 2xl, 3xl, 4xl, 5xl, 6xl, 7xl)
- **Altezza Massima**: Controlla l'altezza massima con `max-height`
- **Colori**: Supporto per colori (danger, info, primary, success, warning)
- **Icone**: Aggiungi icone con l'attributo `icon`
- **Badge**: Aggiungi badge con lo slot `badge`
- **Link**: Converti in link con `tag="a"` e `href`

### Avatar
Il componente avatar di Filament gestisce le immagini profilo con:

```blade
<x-filament::avatar
    src="{{ $user->profile_photo_url }}"
    alt="{{ $user->name }}"
    size="md"
/>
```

#### Caratteristiche:
- **Dimensioni**: sm, md, lg o classi personalizzate
- **Forma**: Controlla la forma con `:circular="true/false"`
- **Fallback**: Gestione automatica delle immagini mancanti

### Loading Indicator
Il componente loading indicator di Filament mostra lo stato di caricamento:

```blade
<x-filament::loading-indicator />
```

#### Caratteristiche:
- **Dimensioni**: sm, md, lg
- **Colori**: Personalizzabili
- **Animazione**: Smooth e responsive

## Best Practices

### Layout
- Mantenere la separazione tra frontoffice e backoffice
- Utilizzare i layout appropriati per ogni contesto
- Seguire la struttura standard dei layout
- Supportare il tema scuro

### Componenti
- Utilizzare i componenti Filament quando disponibili
- Personalizzare i componenti solo quando necessario
- Documentare i componenti personalizzati
- Testare in entrambi i temi

### Cosa NON fare
- ❌ Utilizzare layout Filament nel frontoffice
- ❌ Mischiare componenti tra frontoffice e backoffice
- ❌ Duplicare funzionalità già presenti in Filament
- ❌ Ignorare il supporto per il tema scuro

### Cosa fare
- ✅ Utilizzare `x-layouts.main` per il frontoffice
- ✅ Utilizzare i componenti Filament quando disponibili
- ✅ Seguire le convenzioni di naming
- ✅ Documentare i componenti personalizzati
- ✅ Testare in entrambi i temi

## Esempi di Implementazione

### Dropdown Utente
```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <button class="flex items-center">
            <x-filament::avatar
                src="{{ $user->profile_photo_url }}"
                alt="{{ $user->name }}"
                size="md"
            />
            <x-filament::icon
                name="heroicon-o-chevron-down"
                class="ml-1 h-4 w-4"
            />
        </button>
    </x-slot>

    <x-filament::dropdown.list>
        <x-filament::dropdown.list.item
            icon="heroicon-o-user"
            href="{{ route('profile.show') }}"
            tag="a"
        >
            {{ __('Profile') }}
        </x-filament::dropdown.list.item>

        <x-filament::dropdown.list.item
            icon="heroicon-o-cog-6-tooth"
            href="{{ route('settings') }}"
            tag="a"
        >
            {{ __('Settings') }}
        </x-filament::dropdown.list.item>

        <x-filament::dropdown.list.item
            icon="heroicon-o-arrow-right-on-rectangle"
            color="danger"
            wire:click="logout"
        >
            {{ __('Log Out') }}
        </x-filament::dropdown.list.item>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

### Loading State
```blade
<div>
    <x-filament::loading-indicator wire:loading />
    <div wire:loading.remove>
        {{ $content }}
    </div>
</div>
```

## Collegamenti Correlati
- [Documentazione Dropdown Filament](https://filamentphp.com/docs/3.x/support/blade-components/dropdown)
- [Documentazione Avatar Filament](https://filamentphp.com/docs/3.x/support/blade-components/avatar)
- [Documentazione Loading Indicator Filament](https://filamentphp.com/docs/3.x/support/blade-components/loading-indicator)

## Volt e Folio

Nel progetto la sintassi di default per i componenti Volt interattivi è **class-based** (`new class extends Livewire\Volt\Component`). Gli esempi qui sotto che usano `use function Livewire\Volt\{state, mount\}` sono **legacy/mantenimento**.

### Componenti Volt
- Utilizzare la direttiva `@volt` per i componenti Volt
- Struttura standard:
  ```blade
  @volt('component.name')
  <?php
  use function Livewire\Volt\{state, mount};

  state([
      'property' => null,
  ]);

  $action = function () {
      // Logica dell'azione
  };
  ?>

  <div>
      <!-- Template del componente -->
  </div>
  @endvolt
  ```

### Pagine Folio
- Utilizzare Folio per le pagine del frontoffice
- Struttura standard:
  ```blade
  <?php
  use function Laravel\Folio\{middleware, name};
  use function Livewire\Volt\{state, mount};

  middleware(['auth']);
  name('page.name');

  state([
      'property' => null,
  ]);
  ?>

  <x-layouts.main>
      <!-- Contenuto della pagina -->
  </x-layouts.main>
  ```

### Gestione dello Stato
- In class-based, usa proprietà `public` e inizializza in `mount(): void`
- Gli helper functional `state()` / `computed()` sono legacy/mantenimento (non per nuovi componenti)
- Gestire gli errori con try/catch
- Implementare stati di loading

### Esempi

#### Componente Volt
```blade
@volt('auth.logout')
<?php
use function Livewire\Volt\{state, mount};

state([
    'isLoggingOut' => false,
    'success' => false,
    'error' => false,
]);

$logout = function () {
    try {
        $this->isLoggingOut = true;
        // Logica di logout
        $this->success = true;
    } catch (\Exception $e) {
        $this->error = true;
    }
    $this->isLoggingOut = false;
};
?>

<div>
    @if($success)
        <!-- Success state -->
    @elseif($error)
        <!-- Error state -->
    @else
        <!-- Default state -->
    @endif

    @if($isLoggingOut)
        <x-filament::loading-indicator />
    @endif
</div>
@endvolt
```

#### Pagina Folio
```blade
<?php
use function Laravel\Folio\{middleware, name};
use function Livewire\Volt\{state, mount};

middleware(['auth']);
name('auth.logout');

state([
    'isLoggingOut' => false,
    'success' => false,
    'error' => false,
]);

$logout = function () {
    try {
        $this->isLoggingOut = true;
        // Logica di logout
        $this->success = true;
    } catch (\Exception $e) {
        $this->error = true;
    }
    $this->isLoggingOut = false;
};
?>

<x-layouts.main>
    <x-slot name="title">
        {{ __('auth.logout.title') }}
    </x-slot>

    <div>
        @if($success)
            <!-- Success state -->
        @elseif($error)
            <!-- Error state -->
        @else
            <!-- Default state -->
        @endif

        @if($isLoggingOut)
            <x-filament::loading-indicator />
        @endif
    </div>
</x-layouts.main>
```

### Best Practices

#### Gestione dello Stato
- Mantenere gli stati semplici e chiari
- Documentare gli stati e le loro transizioni
- Gestire correttamente gli errori
- Implementare stati di loading

#### Componenti
- Utilizzare la direttiva `@volt` per i componenti Volt
- Seguire la struttura standard
- Mantenere la separazione tra logica e presentazione
- Testare i componenti in isolamento

#### Cosa NON fare
- ❌ Omettere la direttiva `@volt` nei componenti Volt
- ❌ Mischiare logica di business con la presentazione
- ❌ Duplicare stati tra componenti
- ❌ Ignorare la gestione degli errori

#### Cosa fare
- ✅ Utilizzare la direttiva `@volt` per i componenti Volt
- ✅ Seguire la struttura standard per i componenti
- ✅ Gestire correttamente gli stati e le azioni
- ✅ Implementare la gestione degli errori
- ✅ Testare i componenti

## Componenti di Autenticazione

### User Dropdown
- Utilizzare `x-blocks.navigation.user-dropdown` per utenti autenticati
- Struttura standard:
  ```blade
  <x-blocks.navigation.user-dropdown :user="auth()->user()">
      <x-slot name="trigger">
          <x-filament::avatar
              src="{{ $user->profile_photo_url }}"
              alt="{{ $user->name }}"
          />
      </x-slot>
  </x-blocks.navigation.user-dropdown>
  ```

### Login Buttons
- Utilizzare `x-blocks.navigation.login-buttons` per utenti non autenticati
- Struttura standard:
  ```blade
  <x-blocks.navigation.login-buttons>
      <x-ui.button
          href="{{ route('login') }}"
          color="primary"
      >
          {{ __('auth.login.link') }}
      </x-ui.button>

      <x-ui.button
          href="{{ route('register') }}"
          color="secondary"
      >
          {{ __('auth.register.link') }}
      </x-ui.button>
  </x-blocks.navigation.login-buttons>
  ```

### Gestione dello Stato
- Utilizzare `@auth` e `@else` per gestire gli stati
- Esempio:
  ```blade
  @auth
      <x-blocks.navigation.user-dropdown :user="auth()->user()" />
  @else
      <x-blocks.navigation.login-buttons />
  @endauth
  ```

### Traduzioni
- Utilizzare il namespace `auth.` per le traduzioni
- Struttura standard:
  ```php
  return [
      'login' => [
          'title' => 'Login',
          'email' => 'Email',
          'password' => 'Password',
          'remember_me' => 'Remember me',
          'forgot_password' => 'Forgot password?',
          'submit' => 'Login',
          'link' => 'Login',
      ],
      'register' => [
          'title' => 'Register',
          'email' => 'Email',
          'password' => 'Password',
          'confirm_password' => 'Confirm password',
          'submit' => 'Register',
          'link' => 'Register',
      ],
      'logout' => [
          'title' => 'Logout',
          'confirm_message' => 'Are you sure you want to log out?',
          'success_title' => 'Logged out successfully',
          'success_message' => 'You have been logged out.',
          'error_title' => 'Error',
          'error_message' => 'An error occurred while logging out.',
          'confirm_button' => 'Logout',
          'cancel_button' => 'Cancel',
          'back_to_home' => 'Back to home',
          'try_again' => 'Try again',
      ],
      'user_dropdown' => [
          'manage_account' => 'Manage Account',
          'profile' => 'Profile',
          'settings' => 'Settings',
          'logout' => 'Logout',
      ],
  ];
  ```

### Best Practices

#### Componenti
- Mantenere la separazione tra stati autenticati e non
- Utilizzare i componenti appropriati
- Gestire correttamente le traduzioni
- Supportare il tema scuro

#### Traduzioni
- Utilizzare chiavi semantiche
- Mantenere la coerenza nella struttura
- Documentare le traduzioni
- Testare in tutte le lingue

#### Cosa NON fare
- ❌ Mischiare stati autenticati e non
- ❌ Duplicare logica di autenticazione
- ❌ Ignorare le traduzioni
- ❌ Ignorare il supporto per il tema scuro

#### Cosa fare
- ✅ Utilizzare i componenti appropriati
- ✅ Seguire la struttura standard
- ✅ Gestire correttamente le traduzioni
- ✅ Testare in entrambi gli stati


<a id="components-000ec40866"></a>

## components

Fonte `components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "components"
issues: []
discussions: []
module: theme
topic: components
canonical: ../../../Themes/docs/shared-components/components-guide.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/components-guide.md


<a id="components-guide-b4084be4db"></a>

## Guida ai Componenti UI

Fonte `components_guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Guida ai Componenti UI"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui]
qmd: "guida ai componenti ui ui"
~~~

</details>

# Guida ai Componenti UI

## Layout

### Frontoffice
- Utilizzare `x-layouts.main` come layout principale
- Struttura standard:
  ```blade
  <x-layouts.main>
      <x-slot name="title">
          {{ __('Page Title') }}
      </x-slot>

      <div class="container mx-auto px-4">
          <!-- Contenuto della pagina -->
      </div>
  </x-layouts.main>
  ```

### Backoffice
- Utilizzare i layout Filament
- Non utilizzare i layout Filament nel frontoffice

## Componenti Filament

### Dropdown
Il componente dropdown di Filament offre una soluzione completa per i menu a tendina con le seguenti funzionalità:

```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <x-filament::button>
            {{ __('More actions') }}
        </x-filament::button>
    </x-slot>

    <x-filament::dropdown.list>
        <x-filament::dropdown.list.item>
            {{ __('View') }}
        </x-filament::dropdown.list.item>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

#### Caratteristiche Principali:
- **Trigger Personalizzabile**: Usa lo slot `trigger` per personalizzare il pulsante
- **Posizionamento**: Controlla il posizionamento con `placement` (top-start, top-end, bottom-start, bottom-end)
- **Larghezza**: Imposta la larghezza con `width` (xs, sm, md, lg, xl, 2xl, 3xl, 4xl, 5xl, 6xl, 7xl)
- **Altezza Massima**: Controlla l'altezza massima con `max-height`
- **Colori**: Supporto per colori (danger, info, primary, success, warning)
- **Icone**: Aggiungi icone con l'attributo `icon`
- **Badge**: Aggiungi badge con lo slot `badge`
- **Link**: Converti in link con `tag="a"` e `href`

### Avatar
Il componente avatar di Filament gestisce le immagini profilo con:

```blade
<x-filament::avatar
    src="{{ $user->profile_photo_url }}"
    alt="{{ $user->name }}"
    size="md"
/>
```

#### Caratteristiche:
- **Dimensioni**: sm, md, lg o classi personalizzate
- **Forma**: Controlla la forma con `:circular="true/false"`
- **Fallback**: Gestione automatica delle immagini mancanti

### Loading Indicator
Il componente loading indicator di Filament mostra lo stato di caricamento:

```blade
<x-filament::loading-indicator />
```

#### Caratteristiche:
- **Dimensioni**: sm, md, lg
- **Colori**: Personalizzabili
- **Animazione**: Smooth e responsive

## Best Practices

### Layout
- Mantenere la separazione tra frontoffice e backoffice
- Utilizzare i layout appropriati per ogni contesto
- Seguire la struttura standard dei layout
- Supportare il tema scuro

### Componenti
- Utilizzare i componenti Filament quando disponibili
- Personalizzare i componenti solo quando necessario
- Documentare i componenti personalizzati
- Testare in entrambi i temi

### Cosa NON fare
- ❌ Utilizzare layout Filament nel frontoffice
- ❌ Mischiare componenti tra frontoffice e backoffice
- ❌ Duplicare funzionalità già presenti in Filament
- ❌ Ignorare il supporto per il tema scuro

### Cosa fare
- ✅ Utilizzare `x-layouts.main` per il frontoffice
- ✅ Utilizzare i componenti Filament quando disponibili
- ✅ Seguire le convenzioni di naming
- ✅ Documentare i componenti personalizzati
- ✅ Testare in entrambi i temi

## Esempi di Implementazione

### Dropdown Utente
```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <button class="flex items-center">
            <x-filament::avatar
                src="{{ $user->profile_photo_url }}"
                alt="{{ $user->name }}"
                size="md"
            />
            <x-filament::icon
                name="heroicon-o-chevron-down"
                class="ml-1 h-4 w-4"
            />
        </button>
    </x-slot>

    <x-filament::dropdown.list>
        <x-filament::dropdown.list.item
            icon="heroicon-o-user"
            href="{{ route('profile.show') }}"
            tag="a"
        >
            {{ __('Profile') }}
        </x-filament::dropdown.list.item>

        <x-filament::dropdown.list.item
            icon="heroicon-o-cog-6-tooth"
            href="{{ route('settings') }}"
            tag="a"
        >
            {{ __('Settings') }}
        </x-filament::dropdown.list.item>

        <x-filament::dropdown.list.item
            icon="heroicon-o-arrow-right-on-rectangle"
            color="danger"
            wire:click="logout"
        >
            {{ __('Log Out') }}
        </x-filament::dropdown.list.item>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

### Loading State
```blade
<div>
    <x-filament::loading-indicator wire:loading />
    <div wire:loading.remove>
        {{ $content }}
    </div>
</div>
```

## Collegamenti Correlati
- [Documentazione Dropdown Filament](https://filamentphp.com/docs/3.x/support/blade-components/dropdown)
- [Documentazione Avatar Filament](https://filamentphp.com/docs/3.x/support/blade-components/avatar)
- [Documentazione Loading Indicator Filament](https://filamentphp.com/docs/3.x/support/blade-components/loading-indicator)

## Volt e Folio

### Componenti Volt
- Utilizzare la direttiva `@volt` per i componenti Volt
- Struttura standard:
  ```blade
  @volt('component.name')
  <?php
  use function Livewire\Volt\{state, mount};

  state([
      'property' => null,
  ]);

  $action = function () {
      // Logica dell'azione
  };
  ?>

  <div>
      <!-- Template del componente -->
  </div>
  @endvolt
  ```

### Pagine Folio
- Utilizzare Folio per le pagine del frontoffice
- Struttura standard:
  ```blade
  <?php
  use function Laravel\Folio\{middleware, name};
  use function Livewire\Volt\{state, mount};

  middleware(['auth']);
  name('page.name');

  state([
      'property' => null,
  ]);
  ?>

  <x-layouts.main>
      <!-- Contenuto della pagina -->
  </x-layouts.main>
  ```

### Gestione dello Stato
- Utilizzare `state()` per definire le proprietà
- Utilizzare `mount()` per l'inizializzazione
- Gestire gli errori con try/catch
- Implementare stati di loading

### Esempi

#### Componente Volt
```blade
@volt('auth.logout')
<?php
use function Livewire\Volt\{state, mount};

state([
    'isLoggingOut' => false,
    'success' => false,
    'error' => false,
]);

$logout = function () {
    try {
        $this->isLoggingOut = true;
        // Logica di logout
        $this->success = true;
    } catch (\Exception $e) {
        $this->error = true;
    }
    $this->isLoggingOut = false;
};
?>

<div>
    @if($success)
        <!-- Success state -->
    @elseif($error)
        <!-- Error state -->
    @else
        <!-- Default state -->
    @endif

    @if($isLoggingOut)
        <x-filament::loading-indicator />
    @endif
</div>
@endvolt
```

#### Pagina Folio
```blade
<?php
use function Laravel\Folio\{middleware, name};
use function Livewire\Volt\{state, mount};

middleware(['auth']);
name('auth.logout');

state([
    'isLoggingOut' => false,
    'success' => false,
    'error' => false,
]);

$logout = function () {
    try {
        $this->isLoggingOut = true;
        // Logica di logout
        $this->success = true;
    } catch (\Exception $e) {
        $this->error = true;
    }
    $this->isLoggingOut = false;
};
?>

<x-layouts.main>
    <x-slot name="title">
        {{ __('auth.logout.title') }}
    </x-slot>

    <div>
        @if($success)
            <!-- Success state -->
        @elseif($error)
            <!-- Error state -->
        @else
            <!-- Default state -->
        @endif

        @if($isLoggingOut)
            <x-filament::loading-indicator />
        @endif
    </div>
</x-layouts.main>
```

### Best Practices

#### Gestione dello Stato
- Mantenere gli stati semplici e chiari
- Documentare gli stati e le loro transizioni
- Gestire correttamente gli errori
- Implementare stati di loading

#### Componenti
- Utilizzare la direttiva `@volt` per i componenti Volt
- Seguire la struttura standard
- Mantenere la separazione tra logica e presentazione
- Testare i componenti in isolamento

#### Cosa NON fare
- ❌ Omettere la direttiva `@volt` nei componenti Volt
- ❌ Mischiare logica di business con la presentazione
- ❌ Duplicare stati tra componenti
- ❌ Ignorare la gestione degli errori

#### Cosa fare
- ✅ Utilizzare la direttiva `@volt` per i componenti Volt
- ✅ Seguire la struttura standard per i componenti
- ✅ Gestire correttamente gli stati e le azioni
- ✅ Implementare la gestione degli errori
- ✅ Testare i componenti

## Componenti di Autenticazione

### User Dropdown
- Utilizzare `x-blocks.navigation.user-dropdown` per utenti autenticati
- Struttura standard:
  ```blade
  <x-blocks.navigation.user-dropdown :user="auth()->user()">
      <x-slot name="trigger">
          <x-filament::avatar
              src="{{ $user->profile_photo_url }}"
              alt="{{ $user->name }}"
          />
      </x-slot>
  </x-blocks.navigation.user-dropdown>
  ```

### Login Buttons
- Utilizzare `x-blocks.navigation.login-buttons` per utenti non autenticati
- Struttura standard:
  ```blade
  <x-blocks.navigation.login-buttons>
      <x-ui.button
          href="{{ route('login') }}"
          color="primary"
      >
          {{ __('auth.login.link') }}
      </x-ui.button>

      <x-ui.button
          href="{{ route('register') }}"
          color="secondary"
      >
          {{ __('auth.register.link') }}
      </x-ui.button>
  </x-blocks.navigation.login-buttons>
  ```

### Gestione dello Stato
- Utilizzare `@auth` e `@else` per gestire gli stati
- Esempio:
  ```blade
  @auth
      <x-blocks.navigation.user-dropdown :user="auth()->user()" />
  @else
      <x-blocks.navigation.login-buttons />
  @endauth
  ```

### Traduzioni
- Utilizzare il namespace `auth.` per le traduzioni
- Struttura standard:
  ```php
  return [
      'login' => [
          'title' => 'Login',
          'email' => 'Email',
          'password' => 'Password',
          'remember_me' => 'Remember me',
          'forgot_password' => 'Forgot password?',
          'submit' => 'Login',
          'link' => 'Login',
      ],
      'register' => [
          'title' => 'Register',
          'email' => 'Email',
          'password' => 'Password',
          'confirm_password' => 'Confirm password',
          'submit' => 'Register',
          'link' => 'Register',
      ],
      'logout' => [
          'title' => 'Logout',
          'confirm_message' => 'Are you sure you want to log out?',
          'success_title' => 'Logged out successfully',
          'success_message' => 'You have been logged out.',
          'error_title' => 'Error',
          'error_message' => 'An error occurred while logging out.',
          'confirm_button' => 'Logout',
          'cancel_button' => 'Cancel',
          'back_to_home' => 'Back to home',
          'try_again' => 'Try again',
      ],
      'user_dropdown' => [
          'manage_account' => 'Manage Account',
          'profile' => 'Profile',
          'settings' => 'Settings',
          'logout' => 'Logout',
      ],
  ];
  ```

### Best Practices

#### Componenti
- Mantenere la separazione tra stati autenticati e non
- Utilizzare i componenti appropriati
- Gestire correttamente le traduzioni
- Supportare il tema scuro

#### Traduzioni
- Utilizzare chiavi semantiche
- Mantenere la coerenza nella struttura
- Documentare le traduzioni
- Testare in tutte le lingue

#### Cosa NON fare
- ❌ Mischiare stati autenticati e non
- ❌ Duplicare logica di autenticazione
- ❌ Ignorare le traduzioni
- ❌ Ignorare il supporto per il tema scuro

#### Cosa fare
- ✅ Utilizzare i componenti appropriati
- ✅ Seguire la struttura standard
- ✅ Gestire correttamente le traduzioni
- ✅ Testare in entrambi gli stati


<a id="conflict-resolution-tablelayoutenum-8262cdff16"></a>

## conflict resolution tablelayoutenum

Fonte `conflict-resolution-tablelayoutenum.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "conflict resolution tablelayoutenum"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflict resolution tablelayoutenum"
issues: []
discussions: []
status: draft
~~~

</details>

# Risoluzione Conflitto TableLayoutEnum

## Problema Identificato

Il file `Modules/UI/app/Enums/TableLayoutEnum.php` presenta un conflitto Git nella linea 96:

**Linea 96**: Commento PHPStan in formato vecchio vs nuovo

## Analisi del Conflitto

### Conflitto (Linea 96) - Commento PHPStan
```php
            /** @phpstan-ignore method.protected */
            /** @phpstan-ignore-next-line */
```

**Problema**: Differenza nella sintassi del commento PHPStan

## Soluzione Implementata

### Criteri di Risoluzione

1. **Standard PHPStan**: Utilizzare la sintassi moderna `/** @phpstan-ignore-next-line */`
2. **Precisione**: Indicare esattamente quale linea ignorare
3. **Manutenibilità**: Utilizzare la sintassi più chiara e comprensibile
4. **Consistenza**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### Scelta: Versione Branch 988693e (Sintassi moderna)

**Motivazione**:
- `/** @phpstan-ignore-next-line */` è la sintassi raccomandata da PHPStan
- È più precisa e indica esattamente quale linea ignorare
- È più facile da comprendere e mantenere
- Mantiene coerenza con gli standard moderni

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto)
            /** @phpstan-ignore method.protected */
            /** @phpstan-ignore-next-line */

// DOPO (risolto)
            /** @phpstan-ignore-next-line */
```

## Giustificazione Tecnica

### Perché la sintassi moderna?

1. **Standard Attuale**: `/** @phpstan-ignore-next-line */` è la sintassi raccomandata
2. **Precisione**: Indica esattamente quale linea ignorare
3. **Leggibilità**: È più chiara e comprensibile
4. **Manutenibilità**: Più facile da gestire e aggiornare

### Impatto

- ✅ Conformità agli standard PHPStan moderni
- ✅ Miglioramento della precisione del commento
- ✅ Aumento della leggibilità del codice
- ✅ Mantenimento della funzionalità

## Collegamenti Correlati

- [UI Components](../components/volt.md)
- [PHPStan Level 10 Fixes](../../xot/docs/phpstan-level10-fixes.md)
- [Translation Standards](../../lang/docs/translation-standards.md)
- [Best Practices](../../xot/docs/translation-keys-best-practices.md)

## Note per Sviluppatori Futuri

1. **PHPStan**: Utilizzare sempre `/** @phpstan-ignore-next-line */`
2. **Precisione**: Specificare esattamente quale linea ignorare
3. **Leggibilità**: Mantenere commenti chiari e comprensibili
4. **Consistenza**: Seguire gli standard moderni del progetto

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: UI
- **File**: `app/Enums/TableLayoutEnum.php`
- **Tipo Conflitto**: Sintassi PHPStan
- **Scelta**: Versione Branch 988693e (sintassi moderna)
# Risoluzione Conflitto TableLayoutEnum

## Problema Identificato

Il file `Modules/UI/app/Enums/TableLayoutEnum.php` presenta un conflitto Git nella linea 96:

**Linea 96**: Commento PHPStan in formato vecchio vs nuovo

## Analisi del Conflitto

### Conflitto (Linea 96) - Commento PHPStan
```php
            /** @phpstan-ignore method.protected */
            /** @phpstan-ignore-next-line */
```

**Problema**: Differenza nella sintassi del commento PHPStan

## Soluzione Implementata

### Criteri di Risoluzione

1. **Standard PHPStan**: Utilizzare la sintassi moderna `/** @phpstan-ignore-next-line */`
2. **Precisione**: Indicare esattamente quale linea ignorare
3. **Manutenibilità**: Utilizzare la sintassi più chiara e comprensibile
4. **Consistenza**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### Scelta: Versione Branch 988693e (Sintassi moderna)

**Motivazione**:
- `/** @phpstan-ignore-next-line */` è la sintassi raccomandata da PHPStan
- È più precisa e indica esattamente quale linea ignorare
- È più facile da comprendere e mantenere
- Mantiene coerenza con gli standard moderni

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto)
            /** @phpstan-ignore method.protected */
            /** @phpstan-ignore-next-line */

// DOPO (risolto)
            /** @phpstan-ignore-next-line */
```

## Giustificazione Tecnica

### Perché la sintassi moderna?

1. **Standard Attuale**: `/** @phpstan-ignore-next-line */` è la sintassi raccomandata
2. **Precisione**: Indica esattamente quale linea ignorare
3. **Leggibilità**: È più chiara e comprensibile
4. **Manutenibilità**: Più facile da gestire e aggiornare

### Impatto

- ✅ Conformità agli standard PHPStan moderni
- ✅ Miglioramento della precisione del commento
- ✅ Aumento della leggibilità del codice
- ✅ Mantenimento della funzionalità

## Collegamenti Correlati

- [UI Components](../components/volt.md)
- [PHPStan Level 10 Fixes](../../xot/project_docs/phpstan-level10-fixes.md)
- [Translation Standards](../../lang/project_docs/translation-standards.md)
- [Best Practices](../../xot/project_docs/translation-keys-best-practices.md)
- [PHPStan Level 10 Fixes](../../xot/project_docs/phpstan-level10-fixes.md)
- [Translation Standards](../../lang/project_docs/translation-standards.md)
- [Best Practices](../../xot/project_docs/translation-keys-best-practices.md)
- [PHPStan Level 10 Fixes](../../xot/project_docs/phpstan-level10-fixes.md)
- [Translation Standards](../../lang/project_docs/translation-standards.md)
- [Best Practices](../../xot/project_docs/translation-keys-best-practices.md)

## Note per Sviluppatori Futuri

1. **PHPStan**: Utilizzare sempre `/** @phpstan-ignore-next-line */`
2. **Precisione**: Specificare esattamente quale linea ignorare
3. **Leggibilità**: Mantenere commenti chiari e comprensibili
4. **Consistenza**: Seguire gli standard moderni del progetto

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: UI
- **File**: `app/Enums/TableLayoutEnum.php`
- **Tipo Conflitto**: Sintassi PHPStan
- **Scelta**: Versione Branch 988693e (sintassi moderna)
- **Scelta**: Versione Branch 988693e (sintassi moderna)
- **Scelta**: Versione Branch 988693e (sintassi moderna)


<a id="conflict-resolution-tablelayoutenum-9a0caa437f"></a>

## conflict resolution tablelayoutenum

Fonte `conflict_resolution_tablelayoutenum.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "conflict resolution tablelayoutenum"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflict resolution tablelayoutenum"
issues: []
discussions: []
status: draft
~~~

</details>

# Risoluzione Conflitto TableLayoutEnum

## Problema Identificato

Il file `Modules/UI/app/Enums/TableLayoutEnum.php` presenta un conflitto Git nella linea 96:

**Linea 96**: Commento PHPStan in formato vecchio vs nuovo

## Analisi del Conflitto

### Conflitto (Linea 96) - Commento PHPStan
```php
            /** @phpstan-ignore method.protected */
            /** @phpstan-ignore-next-line */
```

**Problema**: Differenza nella sintassi del commento PHPStan

## Soluzione Implementata

### Criteri di Risoluzione

1. **Standard PHPStan**: Utilizzare la sintassi moderna `/** @phpstan-ignore-next-line */`
2. **Precisione**: Indicare esattamente quale linea ignorare
3. **Manutenibilità**: Utilizzare la sintassi più chiara e comprensibile
4. **Consistenza**: Seguire le convenzioni del progetto

### Risoluzione Applicata

#### Scelta: Versione Branch 988693e (Sintassi moderna)

**Motivazione**:
- `/** @phpstan-ignore-next-line */` è la sintassi raccomandata da PHPStan
- È più precisa e indica esattamente quale linea ignorare
- È più facile da comprendere e mantenere
- Mantiene coerenza con gli standard moderni

#### Risoluzione Dettagliata

```php
// PRIMA (conflitto)
            /** @phpstan-ignore method.protected */
            /** @phpstan-ignore-next-line */

// DOPO (risolto)
            /** @phpstan-ignore-next-line */
```

## Giustificazione Tecnica

### Perché la sintassi moderna?

1. **Standard Attuale**: `/** @phpstan-ignore-next-line */` è la sintassi raccomandata
2. **Precisione**: Indica esattamente quale linea ignorare
3. **Leggibilità**: È più chiara e comprensibile
4. **Manutenibilità**: Più facile da gestire e aggiornare

### Impatto

- ✅ Conformità agli standard PHPStan moderni
- ✅ Miglioramento della precisione del commento
- ✅ Aumento della leggibilità del codice
- ✅ Mantenimento della funzionalità

## Collegamenti Correlati

- [UI Components](../components/volt.md)
- [PHPStan Level 10 Fixes](../../Xot/docs/phpstan-level10-fixes.md)
- [Translation Standards](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-f.md#translation-standards-dce886a952)
- [Best Practices](../../Xot/docs/translation-keys-best-practices.md)

## Note per Sviluppatori Futuri

1. **PHPStan**: Utilizzare sempre `/** @phpstan-ignore-next-line */`
2. **Precisione**: Specificare esattamente quale linea ignorare
3. **Leggibilità**: Mantenere commenti chiari e comprensibili
4. **Consistenza**: Seguire gli standard moderni del progetto

## Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: UI
- **File**: `app/Enums/TableLayoutEnum.php`
- **Tipo Conflitto**: Sintassi PHPStan


<a id="data-display-components-71e6b3604b"></a>

## data display components

Fonte `data-display-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "data display components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "data display components"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti Visualizzazione Dati

## 📊 Tabelle

### Tabella Base
```html
<div class="table-responsive">
  <table class="table">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Nome</th>
        <th scope="col">Email</th>
        <th scope="col">Azioni</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <th scope="row">1</th>
        <td>Mario Rossi</td>
        <td>mario@example.com</td>
        <td>
          <button class="btn btn-sm btn-primary">Modifica</button>
          <button class="btn btn-sm btn-danger">Elimina</button>
        </td>
      </tr>
    </tbody>
  </table>
</div>
```

### Tabella con Ordinamento
```html
<table class="table table-sortable">
  <thead>
    <tr>
      <th class="sortable" data-sort="id">ID</th>
      <th class="sortable" data-sort="name">Nome</th>
      <th class="sortable" data-sort="date">Data</th>
    </tr>
  </thead>
  <tbody>
    <!-- Contenuto tabella -->
  </tbody>
</table>
```

## 📈 Grafici

### Line Chart
```html
<div class="chart-container">
  <canvas id="lineChart"></canvas>
</div>

<script>
const ctx = document.getElementById('lineChart').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: ['Gen', 'Feb', 'Mar', 'Apr'],
    datasets: [{
      label: 'Vendite',
      data: [12, 19, 3, 5],
      borderColor: '#007bff',
      tension: 0.1
    }]
  }
});
</script>
```

### Pie Chart
```html
<div class="chart-container">
  <canvas id="pieChart"></canvas>
</div>

<script>
const ctx = document.getElementById('pieChart').getContext('2d');
new Chart(ctx, {
  type: 'pie',
  data: {
    labels: ['Rosso', 'Blu', 'Giallo'],
    datasets: [{
      data: [300, 50, 100],
      backgroundColor: ['#ff6384', '#36a2eb', '#ffce56']
    }]
  }
});
</script>
```

## 📋 Lista

### Lista Ordinata
```html
<ol class="list-group">
  <li class="list-group-item d-flex justify-content-between align-items-center">
    Primo elemento
    <span class="badge bg-primary rounded-pill">14</span>
  </li>
  <li class="list-group-item d-flex justify-content-between align-items-center">
    Secondo elemento
    <span class="badge bg-primary rounded-pill">2</span>
  </li>
</ol>
```

### Lista con Azioni
```html
<ul class="list-group">
  <li class="list-group-item">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h5 class="mb-1">Titolo elemento</h5>
        <p class="mb-1">Descrizione elemento</p>
      </div>
      <div class="btn-group">
        <button class="btn btn-sm btn-outline-primary">Modifica</button>
        <button class="btn btn-sm btn-outline-danger">Elimina</button>
      </div>
    </div>
  </li>
</ul>
```

## 📑 Card

### Card con Immagine
```html
<div class="card">
  <img src="image.jpg" class="card-img-top" alt="Immagine">
  <div class="card-body">
    <h5 class="card-title">Titolo Card</h5>
    <p class="card-text">Descrizione della card.</p>
    <a href="#" class="btn btn-primary">Azione</a>
  </div>
</div>
```

### Card con Tabella
```html
<div class="card">
  <div class="card-header">
    <h5 class="card-title mb-0">Dettagli</h5>
  </div>
  <div class="card-body">
    <table class="table table-sm">
      <tbody>
        <tr>
          <th scope="row">Nome</th>
          <td>Mario Rossi</td>
        </tr>
        <tr>
          <th scope="row">Email</th>
          <td>mario@example.com</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
```

## 🎨 Stili e Comportamenti

### Responsive Tables
```scss
.table-responsive {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;

  @media (max-width: 768px) {
    .table {
      min-width: 600px;
    }
  }
}
```

### Chart Animations
```scss
.chart-container {
  position: relative;
  height: 300px;

  canvas {
    animation: fadeIn 0.5s ease;
  }
}
```

## 🔗 Collegamenti
- [Componenti Base](raccolta-interfaccia.md#base-components-6ff8ef03ee)
- [Form Avanzati](./advanced-form-components.md)
- [Accessibilità](raccolta-funzionalita-parte-c.md#accessibility-6ebca0e8e4)
- [Performance](raccolta-interfaccia-parte-e.md#performance-bd547b8812)
# Componenti Visualizzazione Dati

## 📊 Tabelle

### Tabella Base
```html
<div class="table-responsive">
  <table class="table">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Nome</th>
        <th scope="col">Email</th>
        <th scope="col">Azioni</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <th scope="row">1</th>
        <td>Mario Rossi</td>
        <td>mario@example.com</td>
        <td>
          <button class="btn btn-sm btn-primary">Modifica</button>
          <button class="btn btn-sm btn-danger">Elimina</button>
        </td>
      </tr>
    </tbody>
  </table>
</div>
```

### Tabella con Ordinamento
```html
<table class="table table-sortable">
  <thead>
    <tr>
      <th class="sortable" data-sort="id">ID</th>
      <th class="sortable" data-sort="name">Nome</th>
      <th class="sortable" data-sort="date">Data</th>
    </tr>
  </thead>
  <tbody>
    <!-- Contenuto tabella -->
  </tbody>
</table>
```

## 📈 Grafici

### Line Chart
```html
<div class="chart-container">
  <canvas id="lineChart"></canvas>
</div>

<script>
const ctx = document.getElementById('lineChart').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: ['Gen', 'Feb', 'Mar', 'Apr'],
    datasets: [{
      label: 'Vendite',
      data: [12, 19, 3, 5],
      borderColor: '#007bff',
      tension: 0.1
    }]
  }
});
</script>
```

### Pie Chart
```html
<div class="chart-container">
  <canvas id="pieChart"></canvas>
</div>

<script>
const ctx = document.getElementById('pieChart').getContext('2d');
new Chart(ctx, {
  type: 'pie',
  data: {
    labels: ['Rosso', 'Blu', 'Giallo'],
    datasets: [{
      data: [300, 50, 100],
      backgroundColor: ['#ff6384', '#36a2eb', '#ffce56']
    }]
  }
});
</script>
```

## 📋 Lista

### Lista Ordinata
```html
<ol class="list-group">
  <li class="list-group-item d-flex justify-content-between align-items-center">
    Primo elemento
    <span class="badge bg-primary rounded-pill">14</span>
  </li>
  <li class="list-group-item d-flex justify-content-between align-items-center">
    Secondo elemento
    <span class="badge bg-primary rounded-pill">2</span>
  </li>
</ol>
```

### Lista con Azioni
```html
<ul class="list-group">
  <li class="list-group-item">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h5 class="mb-1">Titolo elemento</h5>
        <p class="mb-1">Descrizione elemento</p>
      </div>
      <div class="btn-group">
        <button class="btn btn-sm btn-outline-primary">Modifica</button>
        <button class="btn btn-sm btn-outline-danger">Elimina</button>
      </div>
    </div>
  </li>
</ul>
```

## 📑 Card

### Card con Immagine
```html
<div class="card">
  <img src="image.jpg" class="card-img-top" alt="Immagine">
  <div class="card-body">
    <h5 class="card-title">Titolo Card</h5>
    <p class="card-text">Descrizione della card.</p>
    <a href="#" class="btn btn-primary">Azione</a>
  </div>
</div>
```

### Card con Tabella
```html
<div class="card">
  <div class="card-header">
    <h5 class="card-title mb-0">Dettagli</h5>
  </div>
  <div class="card-body">
    <table class="table table-sm">
      <tbody>
        <tr>
          <th scope="row">Nome</th>
          <td>Mario Rossi</td>
        </tr>
        <tr>
          <th scope="row">Email</th>
          <td>mario@example.com</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
```

## 🎨 Stili e Comportamenti

### Responsive Tables
```scss
.table-responsive {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;

  @media (max-width: 768px) {
    .table {
      min-width: 600px;
    }
  }
}
```

### Chart Animations
```scss
.chart-container {
  position: relative;
  height: 300px;

  canvas {
    animation: fadeIn 0.5s ease;
  }
}
```

## 🔗 Collegamenti
- [Componenti Base](raccolta-interfaccia.md#base-components-6ff8ef03ee)
- [Form Avanzati](./advanced-form-components.md)
- [Accessibilità](raccolta-funzionalita-parte-c.md#accessibility-6ebca0e8e4)
- [Performance](raccolta-interfaccia-parte-e.md#performance-bd547b8812)


<a id="data-display-components-4cdce346c4"></a>

## data display components

Fonte `data_display_components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "data display components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "data display components"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti Visualizzazione Dati

## 📊 Tabelle

### Tabella Base
```html
<div class="table-responsive">
  <table class="table">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Nome</th>
        <th scope="col">Email</th>
        <th scope="col">Azioni</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <th scope="row">1</th>
        <td>Mario Rossi</td>
        <td>mario@example.com</td>
        <td>
          <button class="btn btn-sm btn-primary">Modifica</button>
          <button class="btn btn-sm btn-danger">Elimina</button>
        </td>
      </tr>
    </tbody>
  </table>
</div>
```

### Tabella con Ordinamento
```html
<table class="table table-sortable">
  <thead>
    <tr>
      <th class="sortable" data-sort="id">ID</th>
      <th class="sortable" data-sort="name">Nome</th>
      <th class="sortable" data-sort="date">Data</th>
    </tr>
  </thead>
  <tbody>
    <!-- Contenuto tabella -->
  </tbody>
</table>
```

## 📈 Grafici

### Line Chart
```html
<div class="chart-container">
  <canvas id="lineChart"></canvas>
</div>

<script>
const ctx = document.getElementById('lineChart').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: ['Gen', 'Feb', 'Mar', 'Apr'],
    datasets: [{
      label: 'Vendite',
      data: [12, 19, 3, 5],
      borderColor: '#007bff',
      tension: 0.1
    }]
  }
});
</script>
```

### Pie Chart
```html
<div class="chart-container">
  <canvas id="pieChart"></canvas>
</div>

<script>
const ctx = document.getElementById('pieChart').getContext('2d');
new Chart(ctx, {
  type: 'pie',
  data: {
    labels: ['Rosso', 'Blu', 'Giallo'],
    datasets: [{
      data: [300, 50, 100],
      backgroundColor: ['#ff6384', '#36a2eb', '#ffce56']
    }]
  }
});
</script>
```

## 📋 Lista

### Lista Ordinata
```html
<ol class="list-group">
  <li class="list-group-item d-flex justify-content-between align-items-center">
    Primo elemento
    <span class="badge bg-primary rounded-pill">14</span>
  </li>
  <li class="list-group-item d-flex justify-content-between align-items-center">
    Secondo elemento
    <span class="badge bg-primary rounded-pill">2</span>
  </li>
</ol>
```

### Lista con Azioni
```html
<ul class="list-group">
  <li class="list-group-item">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h5 class="mb-1">Titolo elemento</h5>
        <p class="mb-1">Descrizione elemento</p>
      </div>
      <div class="btn-group">
        <button class="btn btn-sm btn-outline-primary">Modifica</button>
        <button class="btn btn-sm btn-outline-danger">Elimina</button>
      </div>
    </div>
  </li>
</ul>
```

## 📑 Card

### Card con Immagine
```html
<div class="card">
  <img src="image.jpg" class="card-img-top" alt="Immagine">
  <div class="card-body">
    <h5 class="card-title">Titolo Card</h5>
    <p class="card-text">Descrizione della card.</p>
    <a href="#" class="btn btn-primary">Azione</a>
  </div>
</div>
```

### Card con Tabella
```html
<div class="card">
  <div class="card-header">
    <h5 class="card-title mb-0">Dettagli</h5>
  </div>
  <div class="card-body">
    <table class="table table-sm">
      <tbody>
        <tr>
          <th scope="row">Nome</th>
          <td>Mario Rossi</td>
        </tr>
        <tr>
          <th scope="row">Email</th>
          <td>mario@example.com</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
```

## 🎨 Stili e Comportamenti

### Responsive Tables
```scss
.table-responsive {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;

  @media (max-width: 768px) {
    .table {
      min-width: 600px;
    }
  }
}
```

### Chart Animations
```scss
.chart-container {
  position: relative;
  height: 300px;

  canvas {
    animation: fadeIn 0.5s ease;
  }
}
```

## 🔗 Collegamenti
- [Componenti Base](raccolta-interfaccia.md#base-components-6ff8ef03ee)
- [Form Avanzati](./advanced-form-components.md)
- [Accessibilità](raccolta-funzionalita-parte-c.md#accessibility-6ebca0e8e4)
- [Performance](raccolta-interfaccia-parte-e.md#performance-bd547b8812)


<a id="design-system-151d98ce1e"></a>

## design system

Fonte `design-system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "design system"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "design system"
issues: []
discussions: []
status: draft
~~~

</details>

# Design System

## Panoramica
Il design system definisce gli standard visivi e di interazione per garantire coerenza in tutta l'applicazione.

## Componenti Base

### 1. Tipografia
```css
/* Font Family */
--app-font-sans: 'Inter', sans-serif;
--app-font-serif: 'Merriweather', serif;
--app-font-mono: 'JetBrains Mono', monospace;

/* Font Sizes */
--app-text-xs: 0.75rem;
--app-text-sm: 0.875rem;
--app-text-base: 1rem;
--app-text-lg: 1.125rem;
--app-text-xl: 1.25rem;
```

### 2. Colori
```css
/* Brand Colors */
--app-primary: #0EA5E9;
--app-secondary: #6366F1;
--app-accent: #EC4899;

/* Semantic Colors */
--app-success: #22C55E;
--app-warning: #F59E0B;
--app-error: #EF4444;
--app-info: #3B82F6;
```

### 3. Spaziatura
```css
/* Spacing Scale */
--so-spacing-xs: 0.5rem;
--so-spacing-sm: 0.75rem;
--so-spacing-md: 1rem;
--so-spacing-lg: 1.5rem;
--so-spacing-xl: 2rem;
```

## Componenti UI

### 1. Pulsanti
```php
<x-ui.button variant="primary">
    Azione Primaria
</x-ui.button>

<x-ui.button variant="secondary">
    Azione Secondaria
</x-ui.button>
```

### 2. Form
```php
<x-ui.form.input
    type="text"
    name="name"
    label="Nome"
    placeholder="Inserisci il nome"
/>

<x-ui.form.select
    name="type"
    label="Tipo"
    :options="$types"
/>
```

### 3. Card
```php
<x-ui.card>
    <x-slot name="header">
        Titolo Card
    </x-slot>

    Contenuto della card

    <x-slot name="footer">
        Footer della card
    </x-slot>
</x-ui.card>
```

## Layout

### 1. Grid System
```php
<x-ui.grid cols="1 md:2 lg:3" gap="4">
    <div>Colonna 1</div>
    <div>Colonna 2</div>
    <div>Colonna 3</div>
</x-ui.grid>
```

### 2. Container
```php
<x-ui.container size="md">
    Contenuto centrato con margini
</x-ui.container>
```

## Best Practices

1. **Coerenza**
   - Usare i componenti standard
   - Mantenere la palette colori
   - Seguire la scala tipografica

2. **Accessibilità**
   - Contrasto sufficiente
   - Focus visibile
   - Testo alternativo

3. **Responsive**
   - Mobile first
   - Breakpoint standard
   - Layout fluido

## Collegamenti Bidirezionali
- [README](readme.md)
- [Componenti](raccolta-interfaccia-parte-b.md#components-000ec40866)
- [Layout](raccolta-interfaccia-parte-e.md#layouts-and-themes-a7d38d445a)

## Vedi Anche
- [Tailwind Config](../config/tailwind.config.js)
- [Theme Config](../config/theme.php)
- [Filament UI](../../cms/docs/filament-components.md)
# Design System

## Panoramica
Il design system definisce gli standard visivi e di interazione per garantire coerenza in tutta l'applicazione.

## Componenti Base

### 1. Tipografia
```css
/* Font Family */
--app-font-sans: 'Inter', sans-serif;
--app-font-serif: 'Merriweather', serif;
--app-font-mono: 'JetBrains Mono', monospace;

/* Font Sizes */
--app-text-xs: 0.75rem;
--app-text-sm: 0.875rem;
--app-text-base: 1rem;
--app-text-lg: 1.125rem;
--app-text-xl: 1.25rem;
```

### 2. Colori
```css
/* Brand Colors */
--app-primary: #0EA5E9;
--app-secondary: #6366F1;
--app-accent: #EC4899;

/* Semantic Colors */
--app-success: #22C55E;
--app-warning: #F59E0B;
--app-error: #EF4444;
--app-info: #3B82F6;
```

### 3. Spaziatura
```css
/* Spacing Scale */
--so-spacing-xs: 0.5rem;
--so-spacing-sm: 0.75rem;
--so-spacing-md: 1rem;
--so-spacing-lg: 1.5rem;
--so-spacing-xl: 2rem;
```

## Componenti UI

### 1. Pulsanti
```php
<x-ui.button variant="primary">
    Azione Primaria
</x-ui.button>

<x-ui.button variant="secondary">
    Azione Secondaria
</x-ui.button>
```

### 2. Form
```php
<x-ui.form.input
    type="text"
    name="name"
    label="Nome"
    placeholder="Inserisci il nome"
/>

<x-ui.form.select
    name="type"
    label="Tipo"
    :options="$types"
/>
```

### 3. Card
```php
<x-ui.card>
    <x-slot name="header">
        Titolo Card
    </x-slot>

    Contenuto della card

    <x-slot name="footer">
        Footer della card
    </x-slot>
</x-ui.card>
```

## Layout

### 1. Grid System
```php
<x-ui.grid cols="1 md:2 lg:3" gap="4">
    <div>Colonna 1</div>
    <div>Colonna 2</div>
    <div>Colonna 3</div>
</x-ui.grid>
```

### 2. Container
```php
<x-ui.container size="md">
    Contenuto centrato con margini
</x-ui.container>
```

## Best Practices

1. **Coerenza**
   - Usare i componenti standard
   - Mantenere la palette colori
   - Seguire la scala tipografica

2. **Accessibilità**
   - Contrasto sufficiente
   - Focus visibile
   - Testo alternativo

3. **Responsive**
   - Mobile first
   - Breakpoint standard
   - Layout fluido

## Collegamenti Bidirezionali
- [README](readme.md)
- [Componenti](raccolta-interfaccia-parte-b.md#components-000ec40866)
- [Layout](raccolta-interfaccia-parte-e.md#layouts-and-themes-a7d38d445a)

## Vedi Anche
- [Tailwind Config](../config/tailwind.config.js)
- [Theme Config](../config/theme.php)
- [Filament UI](../../cms/project_docs/filament-components.md)
- [Filament UI](../../cms/project_docs/filament-components.md)
- [Filament UI](../../cms/project_docs/filament-components.md)


<a id="design-system-a93c0a68c7"></a>

## design system

Fonte `design_system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "design system"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "design system"
issues: []
discussions: []
status: draft
~~~

</details>

# Design System

## Panoramica
Il design system definisce gli standard visivi e di interazione per garantire coerenza in tutta l'applicazione.

## Componenti Base

### 1. Tipografia
```css
/* Font Family */
--app-font-sans: 'Inter', sans-serif;
--app-font-serif: 'Merriweather', serif;
--app-font-mono: 'JetBrains Mono', monospace;

/* Font Sizes */
--app-text-xs: 0.75rem;
--app-text-sm: 0.875rem;
--app-text-base: 1rem;
--app-text-lg: 1.125rem;
--app-text-xl: 1.25rem;
```

### 2. Colori
```css
/* Brand Colors */
--app-primary: #0EA5E9;
--app-secondary: #6366F1;
--app-accent: #EC4899;

/* Semantic Colors */
--app-success: #22C55E;
--app-warning: #F59E0B;
--app-error: #EF4444;
--app-info: #3B82F6;
```

### 3. Spaziatura
```css
/* Spacing Scale */
--so-spacing-xs: 0.5rem;
--so-spacing-sm: 0.75rem;
--so-spacing-md: 1rem;
--so-spacing-lg: 1.5rem;
--so-spacing-xl: 2rem;
```

## Componenti UI

### 1. Pulsanti
```php
<x-ui.button variant="primary">
    Azione Primaria
</x-ui.button>

<x-ui.button variant="secondary">
    Azione Secondaria
</x-ui.button>
```

### 2. Form
```php
<x-ui.form.input
    type="text"
    name="name"
    label="Nome"
    placeholder="Inserisci il nome"
/>

<x-ui.form.select
    name="type"
    label="Tipo"
    :options="$types"
/>
```

### 3. Card
```php
<x-ui.card>
    <x-slot name="header">
        Titolo Card
    </x-slot>

    Contenuto della card

    <x-slot name="footer">
        Footer della card
    </x-slot>
</x-ui.card>
```

## Layout

### 1. Grid System
```php
<x-ui.grid cols="1 md:2 lg:3" gap="4">
    <div>Colonna 1</div>
    <div>Colonna 2</div>
    <div>Colonna 3</div>
</x-ui.grid>
```

### 2. Container
```php
<x-ui.container size="md">
    Contenuto centrato con margini
</x-ui.container>
```

## Best Practices

1. **Coerenza**
   - Usare i componenti standard
   - Mantenere la palette colori
   - Seguire la scala tipografica

2. **Accessibilità**
   - Contrasto sufficiente
   - Focus visibile
   - Testo alternativo

3. **Responsive**
   - Mobile first
   - Breakpoint standard
   - Layout fluido

## Collegamenti Bidirezionali
- [README](../../README.md)
- [Componenti](raccolta-interfaccia-parte-b.md#components-000ec40866)
- [Layout](raccolta-interfaccia-parte-e.md#layouts-and-themes-a7d38d445a)

## Vedi Anche
- [Tailwind Config](../config/tailwind.config.js)
- [Theme Config](../config/theme.php)
- [Filament UI](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-b.md#filament-components-2eb98a4284)


<a id="table-layout-implementation-example-3ca0507ca8"></a>

## table layout implementation example

Fonte `examples/table-layout-implementation-example.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "table layout implementation example"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "table layout implementation example"
issues: []
discussions: []
status: draft
~~~

</details>

# Esempio Pratico: Implementazione TableLayoutEnum

## Panoramica

Questo esempio dimostra come implementare il TableLayoutEnum in una pagina ListRecords di Filament, mostrando l'integrazione completa con il trait HasXotTable e la gestione del layout toggle.

## Implementazione Completa

### 1. Pagina ListRecords

```php
<?php

declare(strict_types=1);

namespace Modules\Example\Filament\Resources\UserResource\Pages;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Modules\UI\Enums\TableLayoutEnum;
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
use Modules\Xot\Filament\Traits\HasXotTable;
use Modules\Example\Filament\Resources\UserResource;

class ListUsers extends XotBaseListRecords
{
    use HasXotTable;

    protected static string $resource = UserResource::class;

    protected TableLayoutEnum $layout;

    public function mount(): void
    {
        parent::mount();
        $this->layout = TableLayoutEnum::init();
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->getColumnsForLayout())
            ->contentGrid($this->layout->getTableContentGrid())
            ->extraAttributes([
                'class' => $this->layout->getContainerClasses(),
            ]);
    }

    /**
     * Get appropriate columns for current layout.
     */
    protected function getColumnsForLayout(): array
    {
        $listColumns = [
            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('email')
                ->searchable(),
            Tables\Columns\TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
            Tables\Columns\TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'active' => 'success',
                    'inactive' => 'danger',
                    default => 'gray',
                }),
        ];

        $gridColumns = [
            Tables\Columns\Layout\Stack::make([
                Tables\Columns\TextColumn::make('name')
                    ->weight(\Filament\Support\Enums\FontWeight::Bold)
                    ->size('lg'),
                Tables\Columns\TextColumn::make('email')
                    ->color('gray'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->size('sm'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'danger',
                        default => 'gray',
                    }),
            ])->space(2),
        ];

        return $this->layout->getTableColumns($listColumns, $gridColumns);
    }

    /**
     * Layout toggle action.
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('toggleLayout')
                ->action(function () {
                    $this->layout = $this->layout->toggle();
                    $this->resetTable();
                }),
        ];
    }
}
```

### 2. File di Traduzione

```php
<?php

// Modules/Example/lang/it/table-layout.php
return [
    'list' => [
        'label' => 'Lista',
        'description' => 'Visualizzazione tradizionale a righe',
        'tooltip' => 'Mostra i dati in righe di tabella',
    ],
    'grid' => [
        'label' => 'Griglia',
        'description' => 'Visualizzazione a griglia responsive',
        'tooltip' => 'Mostra i dati in formato griglia con card',
    ],
    'toggle' => [
        'label' => 'Cambia Layout',
        'tooltip' => 'Passa tra vista lista e griglia',
    ],
];
```

### 3. Resource Class

```php
<?php

declare(strict_types=1);

namespace Modules\Example\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Modules\Example\Models\User;

class UserResource extends XotBaseResource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function getFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('name')
                ->required(),
            Forms\Components\TextInput::make('email')
                ->email()
                ->required(),
            Forms\Components\Select::make('status')
                ->options([
                    'active' => 'Attivo',
                    'inactive' => 'Inattivo',
                ])
                ->required(),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'Attivo',
                        'inactive' => 'Inattivo',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
```

### 4. Test Unitario

```php
<?php

declare(strict_types=1);

namespace Modules\Example\Tests\Feature\Filament\Resources\UserResource\Pages;

use Tests\TestCase;
use Modules\Example\Models\User;
use Modules\Example\Filament\Resources\UserResource\Pages\ListUsers;
use Modules\UI\Enums\TableLayoutEnum;

class ListUsersTest extends TestCase
{
    public function test_can_view_users_list(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('filament.resources.users.index'))
            ->assertOk();
    }

    public function test_layout_toggle_works(): void
    {
        $user = User::factory()->create();
        $page = new ListUsers();

        // Test initial layout
        $this->assertEquals(TableLayoutEnum::LIST, $page->layout);

        // Test toggle
        $page->layout = $page->layout->toggle();
        $this->assertEquals(TableLayoutEnum::GRID, $page->layout);

        // Test toggle back
        $page->layout = $page->layout->toggle();
        $this->assertEquals(TableLayoutEnum::LIST, $page->layout);
    }

    public function test_columns_change_with_layout(): void
    {
        $user = User::factory()->create();
        $page = new ListUsers();

        $listColumns = [
            Tables\Columns\TextColumn::make('name'),
            Tables\Columns\TextColumn::make('email'),
        ];

        $gridColumns = [
            Tables\Columns\Layout\Stack::make([
                Tables\Columns\TextColumn::make('name'),
                Tables\Columns\TextColumn::make('email'),
            ]),
        ];

        // Test list layout columns
        $page->layout = TableLayoutEnum::LIST;
        $columns = $page->getColumnsForLayout();
        $this->assertEquals($listColumns, $columns);

        // Test grid layout columns
        $page->layout = TableLayoutEnum::GRID;
        $columns = $page->getColumnsForLayout();
        $this->assertEquals($gridColumns, $columns);
    }
}
```

## Vantaggi dell'Implementazione

### 1. Type Safety
- Enum tipizzato con PHP 8.1+
- Metodi con tipi di ritorno espliciti
- Controlli di tipo a compile time

### 2. Traduzioni Centralizzate
- Nessun `->label()` hardcoded
- Traduzioni nei file `lang/`
- Supporto multilingua automatico

### 3. Responsive Design
- Configurazione griglia responsive
- Breakpoints per tutti i dispositivi
- CSS classes dinamiche

### 4. Testabilità
- Metodi espliciti senza reflection
- Test unitari completi
- Mocking semplificato

### 5. Manutenibilità
- Codice pulito e ben documentato
- Separazione delle responsabilità
- Facile estensione

## Best Practices

### 1. Definizione Colonne
- Separare sempre colonne lista e griglia
- Utilizzare Stack per layout griglia
- Configurare responsive breakpoints

### 2. Gestione Stato
- Inizializzare layout nel mount()
- Utilizzare toggle() per cambiare layout
- Reset table dopo cambio layout

### 3. Traduzioni
- Implementare sempre file di traduzione
- Struttura espansa per tutti i campi
- Sincronizzazione IT/EN/DE

### 4. Testing
- Testare tutti i metodi dell'enum
- Verificare cambio layout
- Controllare traduzioni

## Collegamenti

- [TableLayoutEnum Documentation](raccolta-interfaccia-parte-f.md#table-layout-enum-comprehensive-23b41af36b)
- [UI Module Architecture](raccolta-architettura.md#architecture-rules-4501b5ba69)
- [Filament Best Practices](../../../../docs/filament_best_practices.md)
- [Translation Standards](../../../../docs/translation_standards.md)


<a id="feedback-components-6c6911f18b"></a>

## feedback components

Fonte `feedback-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "feedback components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "feedback components"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti Feedback e Notifiche

## 🚨 Alert e Notifiche

### Alert Base
```html
<!-- Successo -->
<div class="alert alert-success" role="alert">
  <i class="fas fa-check-circle"></i>
  Operazione completata con successo
</div>

<!-- Errore -->
<div class="alert alert-danger" role="alert">
  <i class="fas fa-exclamation-circle"></i>
  Si è verificato un errore
</div>

<!-- Info -->
<div class="alert alert-info" role="alert">
  <i class="fas fa-info-circle"></i>
  Informazione importante
</div>

<!-- Warning -->
<div class="alert alert-warning" role="alert">
  <i class="fas fa-exclamation-triangle"></i>
  Attenzione: azione richiesta
</div>
```

### Alert Dismissible
```html
<div class="alert alert-warning alert-dismissible fade show" role="alert">
  <strong>Attenzione!</strong> Questa azione non può essere annullata.
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
</div>
```

## 📢 Toast e Snackbar

### Toast
```html
<div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
  <div class="toast-header">
    <strong class="me-auto">Notifica</strong>
    <small>Ora</small>
    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Chiudi"></button>
  </div>
  <div class="toast-body">
    Operazione completata con successo
  </div>
</div>
```

### Snackbar
```html
<div class="snackbar" role="alert" aria-live="polite">
  <div class="snackbar-content">
    <span class="snackbar-message">Modifiche salvate</span>
    <button class="snackbar-action">Annulla</button>
  </div>
</div>
```

## 🗨️ Modali e Dialoghi

### Modal Base
```html
<div class="modal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Titolo Modale</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
      </div>
      <div class="modal-body">
        <p>Contenuto del modale</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
        <button type="button" class="btn btn-primary">Conferma</button>
      </div>
    </div>
  </div>
</div>
```

### Dialogo di Conferma
```html
<div class="modal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-body text-center">
        <i class="fas fa-question-circle fa-3x mb-3"></i>
        <h5 class="modal-title">Sei sicuro?</h5>
        <p>Questa azione non può essere annullata</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
        <button type="button" class="btn btn-danger">Elimina</button>
      </div>
    </div>
  </div>
</div>
```

## 💡 Tooltip e Popover

### Tooltip
```html
<button
  type="button"
  class="btn btn-secondary"
  data-bs-toggle="tooltip"
  data-bs-placement="top"
  title="Tooltip in alto"
>
  Tooltip
</button>
```

### Popover
```html
<button
  type="button"
  class="btn btn-secondary"
  data-bs-toggle="popover"
  data-bs-placement="right"
  data-bs-content="Contenuto del popover"
  title="Titolo Popover"
>
  Popover
</button>
```

## ⏳ Progress e Loading States

### Progress Bar
```html
<div class="progress">
  <div
    class="progress-bar progress-bar-striped progress-bar-animated"
    role="progressbar"
    style="width: 75%"
    aria-valuenow="75"
    aria-valuemin="0"
    aria-valuemax="100"
  >
    75%
  </div>
</div>
```

### Skeleton Loading
```html
<div class="skeleton">
  <div class="skeleton-header"></div>
  <div class="skeleton-body">
    <div class="skeleton-line"></div>
    <div class="skeleton-line"></div>
    <div class="skeleton-line"></div>
  </div>
</div>
```

## 🎨 Stili e Comportamenti

### Animazioni
```scss
// Fade in/out
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes fadeOut {
  from { opacity: 1; }
  to { opacity: 0; }
}

// Slide in/out
@keyframes slideIn {
  from { transform: translateY(100%); }
  to { transform: translateY(0); }
}

@keyframes slideOut {
  from { transform: translateY(0); }
  to { transform: translateY(100%); }
}
```

### Z-index
```scss
$zindex-dropdown: 1000;
$zindex-sticky: 1020;
$zindex-fixed: 1030;
$zindex-modal-backdrop: 1040;
$zindex-modal: 1050;
$zindex-popover: 1060;
$zindex-tooltip: 1070;
```

## 🔗 Collegamenti
- [Componenti Base](raccolta-interfaccia.md#base-components-6ff8ef03ee)
- [Layout](raccolta-interfaccia-parte-e.md#layout-components-98dc05305c)
- [Accessibilità](raccolta-funzionalita-parte-c.md#accessibility-6ebca0e8e4)
- [Performance](raccolta-interfaccia-parte-e.md#performance-bd547b8812)
# Componenti Feedback e Notifiche

## 🚨 Alert e Notifiche

### Alert Base
```html
<!-- Successo -->
<div class="alert alert-success" role="alert">
  <i class="fas fa-check-circle"></i>
  Operazione completata con successo
</div>

<!-- Errore -->
<div class="alert alert-danger" role="alert">
  <i class="fas fa-exclamation-circle"></i>
  Si è verificato un errore
</div>

<!-- Info -->
<div class="alert alert-info" role="alert">
  <i class="fas fa-info-circle"></i>
  Informazione importante
</div>

<!-- Warning -->
<div class="alert alert-warning" role="alert">
  <i class="fas fa-exclamation-triangle"></i>
  Attenzione: azione richiesta
</div>
```

### Alert Dismissible
```html
<div class="alert alert-warning alert-dismissible fade show" role="alert">
  <strong>Attenzione!</strong> Questa azione non può essere annullata.
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
</div>
```

## 📢 Toast e Snackbar

### Toast
```html
<div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
  <div class="toast-header">
    <strong class="me-auto">Notifica</strong>
    <small>Ora</small>
    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Chiudi"></button>
  </div>
  <div class="toast-body">
    Operazione completata con successo
  </div>
</div>
```

### Snackbar
```html
<div class="snackbar" role="alert" aria-live="polite">
  <div class="snackbar-content">
    <span class="snackbar-message">Modifiche salvate</span>
    <button class="snackbar-action">Annulla</button>
  </div>
</div>
```

## 🗨️ Modali e Dialoghi

### Modal Base
```html
<div class="modal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Titolo Modale</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
      </div>
      <div class="modal-body">
        <p>Contenuto del modale</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
        <button type="button" class="btn btn-primary">Conferma</button>
      </div>
    </div>
  </div>
</div>
```

### Dialogo di Conferma
```html
<div class="modal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-body text-center">
        <i class="fas fa-question-circle fa-3x mb-3"></i>
        <h5 class="modal-title">Sei sicuro?</h5>
        <p>Questa azione non può essere annullata</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
        <button type="button" class="btn btn-danger">Elimina</button>
      </div>
    </div>
  </div>
</div>
```

## 💡 Tooltip e Popover

### Tooltip
```html
<button
  type="button"
  class="btn btn-secondary"
  data-bs-toggle="tooltip"
  data-bs-placement="top"
  title="Tooltip in alto"
>
  Tooltip
</button>
```

### Popover
```html
<button
  type="button"
  class="btn btn-secondary"
  data-bs-toggle="popover"
  data-bs-placement="right"
  data-bs-content="Contenuto del popover"
  title="Titolo Popover"
>
  Popover
</button>
```

## ⏳ Progress e Loading States

### Progress Bar
```html
<div class="progress">
  <div
    class="progress-bar progress-bar-striped progress-bar-animated"
    role="progressbar"
    style="width: 75%"
    aria-valuenow="75"
    aria-valuemin="0"
    aria-valuemax="100"
  >
    75%
  </div>
</div>
```

### Skeleton Loading
```html
<div class="skeleton">
  <div class="skeleton-header"></div>
  <div class="skeleton-body">
    <div class="skeleton-line"></div>
    <div class="skeleton-line"></div>
    <div class="skeleton-line"></div>
  </div>
</div>
```

## 🎨 Stili e Comportamenti

### Animazioni
```scss
// Fade in/out
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes fadeOut {
  from { opacity: 1; }
  to { opacity: 0; }
}

// Slide in/out
@keyframes slideIn {
  from { transform: translateY(100%); }
  to { transform: translateY(0); }
}

@keyframes slideOut {
  from { transform: translateY(0); }
  to { transform: translateY(100%); }
}
```

### Z-index
```scss
$zindex-dropdown: 1000;
$zindex-sticky: 1020;
$zindex-fixed: 1030;
$zindex-modal-backdrop: 1040;
$zindex-modal: 1050;
$zindex-popover: 1060;
$zindex-tooltip: 1070;
```

## 🔗 Collegamenti
- [Componenti Base](raccolta-interfaccia.md#base-components-6ff8ef03ee)
- [Layout](raccolta-interfaccia-parte-e.md#layout-components-98dc05305c)
- [Accessibilità](raccolta-funzionalita-parte-c.md#accessibility-6ebca0e8e4)
- [Performance](raccolta-interfaccia-parte-e.md#performance-bd547b8812)


<a id="feedback-components-0d601e215f"></a>

## feedback components

Fonte `feedback_components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "feedback components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "feedback components"
issues: []
discussions: []
status: draft
~~~

</details>

# Componenti Feedback e Notifiche

## 🚨 Alert e Notifiche

### Alert Base
```html
<!-- Successo -->
<div class="alert alert-success" role="alert">
  <i class="fas fa-check-circle"></i>
  Operazione completata con successo
</div>

<!-- Errore -->
<div class="alert alert-danger" role="alert">
  <i class="fas fa-exclamation-circle"></i>
  Si è verificato un errore
</div>

<!-- Info -->
<div class="alert alert-info" role="alert">
  <i class="fas fa-info-circle"></i>
  Informazione importante
</div>

<!-- Warning -->
<div class="alert alert-warning" role="alert">
  <i class="fas fa-exclamation-triangle"></i>
  Attenzione: azione richiesta
</div>
```

### Alert Dismissible
```html
<div class="alert alert-warning alert-dismissible fade show" role="alert">
  <strong>Attenzione!</strong> Questa azione non può essere annullata.
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
</div>
```

## 📢 Toast e Snackbar

### Toast
```html
<div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
  <div class="toast-header">
    <strong class="me-auto">Notifica</strong>
    <small>Ora</small>
    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Chiudi"></button>
  </div>
  <div class="toast-body">
    Operazione completata con successo
  </div>
</div>
```

### Snackbar
```html
<div class="snackbar" role="alert" aria-live="polite">
  <div class="snackbar-content">
    <span class="snackbar-message">Modifiche salvate</span>
    <button class="snackbar-action">Annulla</button>
  </div>
</div>
```

## 🗨️ Modali e Dialoghi

### Modal Base
```html
<div class="modal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Titolo Modale</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
      </div>
      <div class="modal-body">
        <p>Contenuto del modale</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
        <button type="button" class="btn btn-primary">Conferma</button>
      </div>
    </div>
  </div>
</div>
```

### Dialogo di Conferma
```html
<div class="modal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-body text-center">
        <i class="fas fa-question-circle fa-3x mb-3"></i>
        <h5 class="modal-title">Sei sicuro?</h5>
        <p>Questa azione non può essere annullata</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
        <button type="button" class="btn btn-danger">Elimina</button>
      </div>
    </div>
  </div>
</div>
```

## 💡 Tooltip e Popover

### Tooltip
```html
<button
  type="button"
  class="btn btn-secondary"
  data-bs-toggle="tooltip"
  data-bs-placement="top"
  title="Tooltip in alto"
>
  Tooltip
</button>
```

### Popover
```html
<button
  type="button"
  class="btn btn-secondary"
  data-bs-toggle="popover"
  data-bs-placement="right"
  data-bs-content="Contenuto del popover"
  title="Titolo Popover"
>
  Popover
</button>
```

## ⏳ Progress e Loading States

### Progress Bar
```html
<div class="progress">
  <div
    class="progress-bar progress-bar-striped progress-bar-animated"
    role="progressbar"
    style="width: 75%"
    aria-valuenow="75"
    aria-valuemin="0"
    aria-valuemax="100"
  >
    75%
  </div>
</div>
```

### Skeleton Loading
```html
<div class="skeleton">
  <div class="skeleton-header"></div>
  <div class="skeleton-body">
    <div class="skeleton-line"></div>
    <div class="skeleton-line"></div>
    <div class="skeleton-line"></div>
  </div>
</div>
```

## 🎨 Stili e Comportamenti

### Animazioni
```scss
// Fade in/out
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes fadeOut {
  from { opacity: 1; }
  to { opacity: 0; }
}

// Slide in/out
@keyframes slideIn {
  from { transform: translateY(100%); }
  to { transform: translateY(0); }
}

@keyframes slideOut {
  from { transform: translateY(0); }
  to { transform: translateY(100%); }
}
```

### Z-index
```scss
$zindex-dropdown: 1000;
$zindex-sticky: 1020;
$zindex-fixed: 1030;
$zindex-modal-backdrop: 1040;
$zindex-modal: 1050;
$zindex-popover: 1060;
$zindex-tooltip: 1070;
```

## 🔗 Collegamenti
- [Componenti Base](raccolta-interfaccia.md#base-components-6ff8ef03ee)
- [Layout](raccolta-interfaccia-parte-e.md#layout-components-98dc05305c)
- [Accessibilità](raccolta-funzionalita-parte-c.md#accessibility-6ebca0e8e4)
- [Performance](raccolta-interfaccia-parte-e.md#performance-bd547b8812)


<a id="attach-7a5020ef81"></a>

## attach

Fonte `filament/actions/attach.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "attach"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "attach"
issues: []
discussions: []
status: draft
~~~

</details>

```php
AttachAction::make()->modifyRecordSelectUsing(
fn ($select) => $select->getOptionLabelFromRecordUsing(fn ($record) => $record->name . ' ' . $record->organization)
);
```

```php
AttachAction::make()
    ->recordTitle(fn (Model $record) => "{$record->name} ({$record->organisation->name})")
```


<a id="pdf-d4a10a0805"></a>

## Filament Action PDF

Fonte `filament/actions/pdf.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "pdf"
issues: []
discussions: []
title: Filament Action PDF
description: Azioni Filament per creare PDF
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Metodo 1

 file: app/Filament/resources/OrderResource.php
```php

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Blade;

class OrderResource extends \Modules\Xot\Filament\Resources\XotBaseResource
{
    // ...

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // ...
            ])
            ->filters([
                // ...
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('pdf')

                    ->color('success')
                    ->icon('heroicon-s-download')
                    ->action(function (Model $record) {
                        return response()->streamDownload(function () use ($record) {
                            echo Pdf::loadHtml(
                                Blade::render('pdf', ['record' => $record])
                            )->stream();
                        }, $record->number . '.pdf');
                    }),
            ])
            ->bulkActions([
                // ...
            ]);
    }

    // ...
}
```

# Metodo 2 Passando per un controller

 file: routes/web.php

```php
use App\Http\Livewire\Form;
use App\Http\Controllers\PdfController;

\Illuminate\Support\Facades\Route::get('form', Form::class);

Route::get('pdf/{order}', PdfController::class)->name('pdf');
 ```

 file: app/Http/Controllers/PdfController.php
```php
use App\Models\Shop\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    public function __invoke(Order $order)
    {
        return Pdf::loadView('pdf', ['record' => $order])
            ->download($order->number. '.pdf');
    }
}
 ```

 file: app/Filament/resources/OrderResource.php
 ```php
 class OrderResource extends \Modules\Xot\Filament\Resources\XotBaseResource
{
    // ...

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // ...
            ])
            ->filters([
                // ...
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('pdf')

                    ->color('success')
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(fn (Order $record) => route('pdf', $record))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                // ...
            ]);
    }

    // ...
}
 ```


<a id="automatic-translations-ec8c4abcdb"></a>

## automatic translations

Fonte `filament/automatic-translations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "automatic translations"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "automatic translations"
issues: []
discussions: []
status: draft
~~~

</details>

# Traduzioni Automatiche nei Componenti Filament

> **NOTA IMPORTANTE**: Questo documento è un riferimento specifico per il modulo UI. La documentazione completa sulle traduzioni automatiche si trova nel [modulo Lang](../../lang/docs/automatic-translations.md).

## Regola Fondamentale
In il progetto, **NON utilizzare mai** il metodo `->label()` nei componenti Filament. Le etichette vengono gestite automaticamente dal `LangServiceProvider` attraverso i file di traduzione.

## Implementazione Corretta

```php
// ✅ CORRETTO: Non specificare l'etichetta
Forms\Components\TextInput::make('first_name')
    ->required();
```

## Implementazione Errata

```php
// ❌ ERRATO: Specificare manualmente l'etichetta
Forms\Components\TextInput::make('first_name')
    ->label('Nome')
    ->required();
```

## Motivazioni

1. **Coerenza nell'interfaccia utente**: Le traduzioni centralizzate garantiscono coerenza in tutta l'applicazione
2. **Facilità di manutenzione**: Modificare le traduzioni in un unico punto è più efficiente
3. **Supporto multilingua**: I file di traduzione facilitano l'aggiunta di nuove lingue
4. **Automazione**: Il sistema genera automaticamente le chiavi di traduzione mancanti

## Struttura delle Chiavi di Traduzione

Le chiavi di traduzione vengono generate automaticamente seguendo questo formato:
```
{modulo}::{risorsa}.fields.{nome_campo}.label
```

Ad esempio:
```
patient::doctor.fields.first_name.label
```

## Collegamenti Bidirezionali

- [Documentazione Completa sulle Traduzioni Automatiche](../../lang/docs/automatic-translations.md)
- [Best Practices per i Componenti Filament](raccolta-interfaccia-parte-b.md#component-methods-compatibility-30523a37f3)
- [Convenzioni di Traduzione](../../lang/docs/translation-conventions.md)

## Collegamenti tra versioni di automatic-translations.md
* [automatic-translations.md](../../../lang/docs/automatic-translations.md)


<a id="best-practices-4671da4b37"></a>

## best practices

Fonte `filament/best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "best practices"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "best practices"
issues: []
discussions: []
status: draft
~~~

</details>

# Best Practices Filament

## Regole fondamentali

1. **MAI utilizzare metodi `->label()` nei componenti Filament**
   - Le etichette devono essere gestite tramite file di traduzione
   - Il sistema utilizza automaticamente il LangServiceProvider per risolvere le traduzioni

2. **Rispettare la visibilità dei metodi delle classi base**
   - Non dichiarare come statici i metodi che nella classe base sono di istanza
   - Non rendere astratti i metodi che nella classe base sono concreti

3. **Utilizzare i componenti nativi di Filament quando disponibili**
   - Non creare componenti personalizzati che duplicano funzionalità esistenti
   - Per separatori nei dropdown, usare HTML diretto: `<div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>`

4. **Non registrare manualmente i componenti Blade**
   - Quando si estende `XotBaseServiceProvider`, la registrazione è automatica
   - I componenti vengono automaticamente scoperti nella directory `View/Components`

## Errori comuni da evitare

### 1. Incompatibilità tra metodi statici e di istanza

**Errore comune:**
```php
// ERRATO ❌
public static function getTableColumns(): array
```

**Soluzione corretta:**
```php
// CORRETTO ✅
public function getTableColumns(): array
```

### 2. Uso di ->label() nei componenti

**Errore comune:**
```php
// ERRATO ❌
TextColumn::make('name')
    ->label('Nome utente')
```

**Soluzione corretta:**
```php
// CORRETTO ✅
TextColumn::make('name')
// La traduzione verrà risolta automaticamente dai file di lingua
```

### 3. Registrazione manuale di componenti Blade

**Errore comune:**
```php
// ERRATO ❌
public function boot(): void
{
    Blade::component('chart-assets', ChartAssets::class);
}
```

**Soluzione corretta:**
```php
// CORRETTO ✅
// Non fare nulla, XotBaseServiceProvider registra automaticamente i componenti
```

### 4. Struttura errata dei componenti dropdown

**Errore comune:**
```blade
<!-- ERRATO ❌ -->
<x-filament::dropdown.item>
    Content
</x-filament::dropdown.item>
```

**Soluzione corretta:**
```blade
<!-- CORRETTO ✅ -->
<x-filament::dropdown.list.item>
    Content
</x-filament::dropdown.list.item>
```

## Riferimenti

- [Filament Forms](https://filamentphp.com/docs/3.x/forms/installation)
- [Filament Tables](https://filamentphp.com/docs/3.x/tables/installation)
- [Filament Blade Components](https://filamentphp.com/docs/3.x/support/blade-components)
- [PSR-4 Autoloading Standard](https://www.php-fig.org/psr/psr-4/)


<a id="component-icon-support-0ccec99408"></a>

## component icon support

Fonte `filament/component-icon-support.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "component icon support"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "component icon support"
issues: []
discussions: []
status: draft
~~~

</details>

# Supporto per Icone nei Componenti Filament

## Riepilogo della Compatibilità

Questa tabella mostra quali componenti Filament supportano quali metodi per le icone:

| Componente          | `icon()`   | `prefixIcon()` | `suffixIcon()` | Alternative |
|---------------------|------------|----------------|----------------|-------------|
| Section             | ✅         | ❌             | ❌             | - |
| Card                | ✅         | ❌             | ❌             | - |
| TextInput           | ❌         | ✅             | ✅             | - |
| Textarea            | ❌         | ✅             | ✅             | - |
| Select              | ❌         | ✅             | ✅             | - |
| Toggle              | ❌         | ✅             | ✅             | - |
| Checkbox            | ❌         | ✅             | ✅             | - |
| Radio               | ❌         | ✅             | ✅             | - |
| FileUpload          | ❌         | ❌             | ❌             | Usare Section o SlotIcon |
| DatePicker          | ❌         | ✅             | ✅             | - |
| TimePicker          | ❌         | ✅             | ✅             | - |
| ColorPicker         | ❌         | ✅             | ✅             | - |
| KeyValue            | ❌         | ❌             | ❌             | - |
| RichEditor          | ❌         | ❌             | ❌             | - |
| Repeater            | ✅         | ❌             | ❌             | - |
| Builder             | ✅         | ❌             | ❌             | - |
| Tabs                | ✅         | ❌             | ❌             | - |
| Tab (Tabs\Tab)      | ✅         | ❌             | ❌             | - |
| Wizard              | ✅         | ❌             | ❌             | - |
| Step (Wizard\Step)  | ✅         | ❌             | ❌             | - |

## Metodi principali per le icone

### `icon()`

Il metodo `icon()` è tipicamente supportato dai componenti di layout e contenitore. Si utilizza così:

```php
Forms\Components\Section::make('Sezione')
    ->icon('heroicon-o-user')
```

### `prefixIcon()` e `suffixIcon()`

I metodi `prefixIcon()` e `suffixIcon()` sono generalmente supportati dai componenti di input. Si utilizzano così:

```php
Forms\Components\TextInput::make('name')
    ->prefixIcon('heroicon-o-user')
```

## Alternative per componenti che non supportano icone

Per i componenti che non supportano direttamente le icone (come FileUpload), ecco alcune alternative:

### 1. Racchiudere in una Section

```php
Forms\Components\Section::make('Documenti')
    ->icon('heroicon-o-document-text')
    ->schema([
        Forms\Components\FileUpload::make('document')
            // configurazione...
    ])
```

### 2. Usare uno slot personalizzato (per componenti che supportano gli slot)

```php
Forms\Components\FileUpload::make('document')
    ->label(function () {
        return new HtmlString('
            <div class="flex items-center gap-x-2">
                <x-filament::icon
                    name="heroicon-o-document-text"
                    class="h-5 w-5 text-gray-500"
                />
                <span>Documento</span>
            </div>
        ');
    })
```

## Errori comuni

### 1. Usare `prefixIcon()` su FileUpload

```php
// ❌ QUESTO CAUSERÀ UN ERRORE
Forms\Components\FileUpload::make('document')
    ->prefixIcon('heroicon-o-document-text')
    // BadMethodCallException: Method Filament\Forms\Components\FileUpload::prefixIcon does not exist.
```

### 2. Usare `icon()` su TextInput

```php
// ❌ QUESTO CAUSERÀ UN ERRORE
Forms\Components\TextInput::make('name')
    ->icon('heroicon-o-user')
    // BadMethodCallException: Method Filament\Forms\Components\TextInput::icon does not exist.
```

## Best Practices

1. **Verificare la documentazione** - Controllare sempre la documentazione ufficiale Filament per il componente specifico
2. **Testare incrementalmente** - Aggiungere un componente alla volta e verificare che funzioni
3. **Utilizzare IDE con autocompletamento** - Gli IDE come PhpStorm possono mostrare i metodi disponibili

## Riferimenti

- [Documentazione Filament Forms](https://filamentphp.com/docs/3.x/forms/fields/overview)
- [API Components Filament](../ui/docs/filament/components-api.md)

> **NOTA**: Questa documentazione segue la regola di centralizzare tutte le documentazioni UI nel modulo UI con collegamenti bidirezionali dagli altri moduli.


<a id="component-methods-compatibility-30523a37f3"></a>

## component methods compatibility

Fonte `filament/component-methods-compatibility.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "component methods compatibility"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "component methods compatibility"
issues: []
discussions: []
status: draft
~~~

</details>

# Compatibilità dei Metodi nei Componenti Filament

## Panoramica

Questo documento descrive la compatibilità dei metodi tra i diversi componenti Filament, con particolare attenzione ai metodi che non sono universalmente supportati da tutti i componenti.

## Problema: Metodi Non Universali

Un errore comune nello sviluppo con Filament è assumere che tutti i componenti supportino gli stessi metodi. Questo può portare a errori di runtime come:

```
Method Filament\Forms\Components\FileUpload::prefixIcon does not exist.
```

## Tabella di Compatibilità dei Metodi

### Metodo `prefixIcon()`

Il metodo `prefixIcon()` è utilizzato per aggiungere un'icona prima del contenuto di un componente.

| Componente | Supporta `prefixIcon()` | Alternativa |
|------------|--------------------------|-------------|
| `TextInput` | ✅ Sì | - |
| `Select` | ✅ Sì | - |
| `Checkbox` | ❌ No | - |
| `FileUpload` | ❌ No | Non disponibile |
| `DatePicker` | ✅ Sì | - |
| `TimePicker` | ✅ Sì | - |
| `Toggle` | ❌ No | - |
| `Textarea` | ✅ Sì | - |

### Metodo `icon()`

Il metodo `icon()` è utilizzato per aggiungere un'icona a un componente.

| Componente | Supporta `icon()` | Alternativa |
|------------|---------------------|-------------|
| `TextInput` | ❌ No | Usare `prefixIcon()` |
| `Select` | ❌ No | Usare `prefixIcon()` |
| `Checkbox` | ❌ No | - |
| `FileUpload` | ❌ No | Non disponibile |
| `DatePicker` | ❌ No | Usare `prefixIcon()` |
| `TimePicker` | ❌ No | Usare `prefixIcon()` |
| `Toggle` | ❌ No | - |
| `Textarea` | ❌ No | Usare `prefixIcon()` |

### Metodo `extraAttributes()`

Il metodo `extraAttributes()` è utilizzato per aggiungere attributi HTML personalizzati ai componenti.

| Componente | Supporta `extraAttributes()` | Alternativa |
|------------|------------------------------|-------------|
| `TextInput` | ✅ Sì | - |
| `Select` | ✅ Sì | - |
| `Checkbox` | ✅ Sì | - |
| `FileUpload` | ❌ No | - |
| `DatePicker` | ✅ Sì | - |
| `TimePicker` | ✅ Sì | - |
| `Toggle` | ✅ Sì | - |
| `Textarea` | ✅ Sì | - |

### Metodo `description()`

Il metodo `description()` è utilizzato per aggiungere una descrizione a un componente.

| Componente | Supporta `description()` | Alternativa |
|------------|--------------------------|-------------|
| `Section` | ✅ Sì | - |
| `Card` | ✅ Sì | - |
| `Tabs` | ✅ Sì | - |
| `Tabs\Tab` | ❌ No | Usare `Section` all'interno |
| `Wizard\Step` | ✅ Sì | - |

## Esempi di Errori Comuni e Correzioni

### Errore con `prefixIcon()` in `FileUpload`

```php
// ERRATO
Forms\Components\FileUpload::make('certification')
    ->label('Certificazione')
    ->prefixIcon('heroicon-o-document-text') // Questo metodo non esiste!
    ->icon('heroicon-o-document-text') // Questo metodo non esiste!
    ->extraAttributes(['class' => 'bg-blue-50/30']) // Questo metodo non esiste!
```

### Correzione

```php
// CORRETTO
Forms\Components\FileUpload::make('certification')
    ->label('Certificazione')
    // Non è possibile aggiungere un'icona al FileUpload
    // Non utilizzare extraAttributes() perché non è supportato
```

## Best Practices

1. **Consultare la documentazione ufficiale**: Verificare sempre la documentazione di Filament per i metodi supportati
2. **Ispezionare il codice sorgente**: In caso di dubbi, esaminare il codice sorgente della classe del componente
3. **Utilizzare l'IDE**: Sfruttare l'autocompletamento dell'IDE per vedere i metodi disponibili
4. **Test incrementali**: Testare piccole modifiche alla volta per identificare rapidamente gli errori

## Collegamenti Bidirezionali

- [Documentazione Filament](raccolta-interfaccia-parte-c.md#resources-8142ae80ac)
- [Form Components](raccolta-interfaccia-parte-e.md#form-components-0f18395d3d)
- [Filament Resources Structure](raccolta-interfaccia-parte-d.md#filament-resources-structure-08e9c0b3ee)
- [Documentazione specifica nel modulo Patient](../../patient/docs/filament-component-methods.md)


<a id="common-errors-49790fc5ae"></a>

## common errors

Fonte `filament/errors/common-errors.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "common errors"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "common errors"
issues: []
discussions: []
status: draft
~~~

</details>

# Errori Comuni in Filament

## Errori di compatibilità metodi statici/instanza

### Descrizione

Uno degli errori più comuni nei componenti Filament è l'incompatibilità tra metodi statici e di istanza:

```
Cannot make non static method Filament\Resources\RelationManagers\RelationManager::getTableColumns() static in class Modules\User\Filament\Resources\UserResource\RelationManagers\TeamsRelationManager
```

Questo errore si verifica quando un metodo è dichiarato come statico in una classe derivata ma è non-statico nella classe base, violando il principio di sostituzione di Liskov.

### Soluzione

```php
// ERRATO ❌
public static function getTableColumns(): array {...}

// CORRETTO ✅
public function getTableColumns(): array {...}
```

### Metodi da verificare
- `getTableColumns()`
- `getHeaderActions()`
- `getTableFilters()`
- `getTableBulkActions()`
- `getFormSchema()` (nei Widget)

## Errori di metodi astratti vs concreti

### Descrizione

Un altro errore comune è tentare di renderare astratto un metodo che nella classe base è concreto:

```
Cannot make non abstract method Filament\Resources\Pages\ListRecords::getTableColumns() abstract in class Modules\Xot\Filament\Resources\Pages\XotBaseListRecords
```

### Soluzione

Implementare il metodo concreto che deleghi al metodo astratto personalizzato:

```php
// CORRETTO ✅
public function getTableColumns(): array
{
    return $this->getListTableColumns();
}

abstract public function getListTableColumns(): array;
```

## Errori di label nei componenti

### Descrizione

In base alle regole del progetto, **non si deve mai usare il metodo `->label()`** nei componenti Filament:

```php
// ERRATO ❌
TextColumn::make('name')
    ->label('Nome utente')
```

### Soluzione

Rimuovere le chiamate `->label()` e utilizzare i file di traduzione:

```php
// CORRETTO ✅
TextColumn::make('name')
```

Con i file di traduzione appropriati:
```php
// resources/lang/it/resource.php
return [
    'fields' => [
        'name' => [
            'label' => 'Nome utente'
        ]
    ]
];
```

## Errori di PSR-4 Autoloading

### Descrizione

Gli errori di autoloading PSR-4 si verificano quando il namespace della classe non corrisponde alla sua posizione nel filesystem:

```
Class App\Filament\Blocks\Page located in ./Modules/UI/app/Filament/Blocks/Page.php does not comply with psr-4 autoloading standard
```

### Soluzione

Assicurarsi che il namespace corrisponda alla posizione del file:

```php
// ERRATO ❌
namespace App\Filament\Blocks;

// CORRETTO ✅
namespace Modules\UI\Filament\Blocks;
```

## Errori nei componenti Dropdown

### Descrizione

I componenti dropdown di Filament hanno una struttura specifica che deve essere rispettata:

```
Unable to locate a class or view for component [filament::dropdown.list.separator].
```

### Soluzione

Per i separatori, utilizzare HTML diretto invece di tentare di creare componenti personalizzati:

```blade
<!-- CORRETTO ✅ -->
<div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>
```

La struttura corretta per i componenti dropdown è:

```blade
<x-filament::dropdown>
    <x-slot name="trigger">
        <!-- Trigger content -->
    </x-slot>

    <x-filament::dropdown.list>
        <x-filament::dropdown.list.item>
            <!-- Item content -->
        </x-filament::dropdown.list.item>

        <!-- Separatore -->
        <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>

        <x-filament::dropdown.list.item>
            <!-- Another item -->
        </x-filament::dropdown.list.item>
    </x-filament::dropdown.list>
</x-filament::dropdown>
```

## Errori in widget Livewire

### Descrizione

Errori comuni nei widget Livewire:

```
Livewire: [wire:model="data.newsletter"] property does not exist on component: [modules.user.filament.widgets.registration-widget]
```

### Soluzione

Definire esplicitamente tutte le proprietà utilizzate con `wire:model` nella classe del widget:

```php
// CORRETTO ✅
class RegistrationWidget extends XotBaseWidget
{
    public array $data = [
        'newsletter' => false,
        // altri campi
    ];

    // resto del widget
}
```

## Performance e Timeout

Se riscontri timeout durante l'esecuzione di comandi Laravel:

```
The process "'/usr/bin/php8.3' -d allow_url_fopen='1' -d disable_functions='' -d memory_limit='-1' artisan vendor:publish --tag=laravel-assets --ansi --force" exceeded the timeout of 1800 seconds.
```

### Soluzioni

1. **Esegui comandi selettivamente**:
   ```bash
   php artisan vendor:publish --provider="SpecificProvider\ServiceProvider" --force
   ```

2. **Aumenta timeout e memoria**:
   ```bash
   PHP_CLI_SERVER_WORKERS=1 php -d memory_limit=2G -d max_execution_time=3600 artisan vendor:publish
   ```

3. **Esegui in più passaggi**:
   ```bash
   php artisan vendor:publish --tag=config --force
   php artisan vendor:publish --tag=migrations --force
   php artisan vendor:publish --tag=public --force
   ```


<a id="dropdown-list-item-tag-fed73e01c9"></a>

## dropdown list item tag

Fonte `filament/errors/dropdown-list-item-tag.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "dropdown list item tag"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "dropdown list item tag"
issues: []
discussions: []
status: draft
~~~

</details>

# Errore: Tag Mancante nei Dropdown List Items

## Problema

Un errore comune nell'utilizzo dei componenti Filament è dimenticare di specificare il tag HTML corretto per gli elementi del menu dropdown. Questo porta a elementi non cliccabili e comportamenti inaspettati.

## Esempio di Errore

```blade
{{-- ERRATO --}}
<x-filament::dropdown.list.item
    :href="$item['url']"
    :active="request()->routeIs($item['route'])"
    class="cursor-pointer"
>
    {{ $item['label'] }}
</x-filament::dropdown.list.item>
```

## Soluzione

```blade
{{-- CORRETTO --}}
<x-filament::dropdown.list.item
    tag="a"
    :href="$item['url']"
    :active="request()->routeIs($item['route'])"
    class="cursor-pointer"
>
    {{ $item['label'] }}
</x-filament::dropdown.list.item>
```

## Spiegazione

- Il componente `x-filament::dropdown.list.item` di default non ha un tag HTML specifico
- Per renderlo cliccabile, è necessario specificare `tag="a"`
- Senza il tag corretto, l'elemento non avrà il comportamento di un link

## Best Practices

1. **Sempre specificare il tag**: Quando si usa `dropdown.list.item` per link, sempre aggiungere `tag="a"`
2. **Verificare il comportamento**: Testare sempre che gli elementi siano effettivamente cliccabili
3. **Documentare**: Aggiungere commenti per spiegare perché è necessario il tag
4. **Consistenza**: Mantenere lo stesso approccio in tutti i dropdown del progetto

## File da Controllare

- Tutti i file che utilizzano `x-filament::dropdown.list.item`
- In particolare:
  - Componenti di navigazione
  - Menu dropdown
  - Lista di azioni

## Collegamenti Correlati

- [Documentazione Filament Dropdown](https://filamentphp.com/docs/3.x/support/blade-components/dropdown)
- [Best Practices UI](raccolta-interfaccia-parte-b.md#best-practices-4671da4b37)
- [Component Methods Compatibility](raccolta-interfaccia-parte-b.md#component-methods-compatibility-30523a37f3)


<a id="static-instance-method-incompatibility-a1f0f3bdcf"></a>

## static instance method incompatibility

Fonte `filament/errors/static-instance-method-incompatibility.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "static instance method incompatibility"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "static instance method incompatibility"
issues: []
discussions: []
status: draft
~~~

</details>

# Errore di incompatibilità tra metodi statici e di istanza in Filament

## Problema

Quando si estendono le classi di Filament, è fondamentale mantenere la stessa modalità di dichiarazione dei metodi (statico o di istanza) della classe base. Un errore comune è dichiarare un metodo come `static` in una classe derivata, mentre nella classe base è un metodo di istanza.

Esempio di errore:
```
Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class ModulesActivity\Filament\Resources\ActivityResource\Pages\ListActivities
```

## Causa

Il problema è una violazione del principio di sostituzione di Liskov (LSP). In PHP, quando si sovrascrive un metodo, la firma del metodo deve essere compatibile con quella del metodo nella classe base.

In particolare:
1. Un metodo statico nella classe base deve rimanere statico nella classe derivata
2. Un metodo di istanza nella classe base deve rimanere un metodo di istanza nella classe derivata

## Soluzione

### 1. Correggere la dichiarazione del metodo

Per risolvere l'errore, modifica la dichiarazione del metodo nella classe derivata per corrispondere alla modalità della classe base:

```php
// ERRATO ❌
public static function getTableColumns(): array
{
    // ...
}

// CORRETTO ✅
public function getTableColumns(): array
{
    // ...
}
```

### 2. Verificare la documentazione ufficiale

Prima di implementare metodi personalizzati, verifica sempre la documentazione ufficiale di Filament per capire se un metodo dovrebbe essere statico o di istanza:
- [Filament Tables Documentation](https://filamentphp.com/docs/3.x/tables/columns/getting-started)
- [Filament Resources Documentation](https://filamentphp.com/docs/3.x/panels/resources/getting-started)

### 3. Se hai bisogno di funzionalità statiche

Se hai bisogno di funzionalità accessibili staticamente, crea un nuovo metodo con un nome diverso invece di sovrascrivere un metodo esistente:

```php
// Metodo statico personalizzato con nome diverso
public static function getCustomColumns(): array
{
    // ...
}

// Metodo di istanza che sovrascrive il metodo della classe base
public function getTableColumns(): array
{
    return static::getCustomColumns();
}
```

## Casi comuni di errore

### ListRecords

I seguenti metodi sono metodi di istanza in `Filament\Resources\Pages\ListRecords`:
- `getTableColumns()`
- `getTableFilters()`
- `getTableRecordsPerPageSelectOptions()`
- `getTableBulkActions()`

### RelationManagers

I seguenti metodi sono metodi di istanza in `Filament\Resources\RelationManagers\RelationManager`:
- `getTableColumns()`
- `getTableFilters()`
- `getTableHeaderActions()`
- `getTableBulkActions()`

### Problema con overriding in XotBaseListRecords

Se stai estendendo `XotBaseListRecords` o altre classi personalizzate, verifica sempre che i metodi nella classe base non siano stati dichiarati in modo incompatibile con quelli di Filament.

### EditRecord / CreateRecord

I seguenti metodi sono metodi di istanza in `Filament\Resources\Pages\EditRecord` e `CreateRecord`:
- `getFormSchema()`
- `getFormStatePath()`
- `getForms()`

## Risorse correlate

- [Filament GitHub Repository](https://github.com/filamentphp/filament)
- [PHP: Visibilità dei metodi](https://www.php.net/manual/en/language.oop5.visibility.php)
- [Principio di sostituzione di Liskov](https://en.wikipedia.org/wiki/Liskov_substitution_principle)


<a id="filament-4-components-guide-c36a591ce0"></a>

## Filament 4 Components Development Guide

Fonte `filament/filament-4-components-guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Filament 4 Components Development Guide"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui, filament]
qmd: "filament 4 components development guide ui"
~~~

</details>

# Filament 4 Components Development Guide

## Overview

Comprehensive guide for developing custom components in Filament 4, focusing on forms, tables, and custom components.

## Component Types

### 1. Form Components

#### Basic Structure
```php
<?php

namespace App\Filament\Forms\Components;

use Filament\Forms\Components\Field;
use Filament\Schemas\Schema;

class CustomField extends Field
{
    protected string $view = 'filament.forms.components.custom-field';

    protected function setUp(): void
    {
        parent::setUp();

        // Component initialization logic
    }
}
```

#### Complex Form Component Example
```php
<?php

namespace App\Filament\Forms\Components;

use Filament\Forms\Components\Group;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class LocationSelector extends Group
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->schema($this->getChildComponentsSchema());
    }

    protected function getChildComponentsSchema(): array
    {
        return [
            Select::make('region')
                ->options($this->getRegionOptions())
                ->live()
                ->afterStateUpdated(fn($set) => $set('province', null)),

            Select::make('province')
                ->options(fn($get) => $this->getProvinceOptions($get('region')))
                ->disabled(fn($get) => !$get('region')),
        ];
    }

    protected function getRegionOptions(): array
    {
        // Implementation
        return [];
    }

    protected function getProvinceOptions(?string $region): array
    {
        // Implementation
        return [];
    }
}
```

### 2. Table Components

#### Custom Table Column
```php
<?php

namespace App\Filament\Tables\Columns;

use Filament\Tables\Columns\Column;
use Filament\Tables\Table;

class CustomColumn extends Column
{
    protected string $view = 'filament.tables.columns.custom-column';

    protected array $schema = [];

    protected function setUp(): void
    {
        parent::setUp();

        // Column initialization
    }

    public function schema(array $schema): static
    {
        $this->schema = $schema;
        return $this;
    }

    public function table(?Table $table): static
    {
        parent::table($table);

        // Handle child components table assignment
        if ($table !== null) {
            foreach ($this->schema as $child) {
                if ($child instanceof Column && $child->getTable() !== $table) {
                    $child->table($table);
                }
            }
        }

        return $this;
    }

    public function getChildColumns(): array
    {
        return $this->schema;
    }
}
```

#### Advanced Table Column with State
```php
<?php

namespace App\Filament\Tables\Columns;

use Filament\Tables\Columns\Column;
use Filament\Support\Enums\IconPosition;

class IconStateColumn extends Column
{
    protected string $view = 'filament.tables.columns.icon-state-column';

    protected array $stateIcons = [];
    protected array $stateColors = [];
    protected array $stateLabels = [];
    protected IconPosition $iconPosition = IconPosition::Before;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function stateIcon(string $state, string $icon): static
    {
        $this->stateIcons[$state] = $icon;
        return $this;
    }

    public function stateColor(string $state, string $color): static
    {
        $this->stateColors[$state] = $color;
        return $this;
    }

    public function stateLabel(string $state, string $label): static
    {
        $this->stateLabels[$state] = $label;
        return $this;
    }

    public function iconPosition(IconPosition $position): static
    {
        $this->iconPosition = $position;
        return $this;
    }

    public function getStateIcon($state): ?string
    {
        return $this->stateIcons[$state] ?? null;
    }

    public function getStateColor($state): ?string
    {
        return $this->stateColors[$state] ?? null;
    }

    public function getStateLabel($state): ?string
    {
        return $this->stateLabels[$state] ?? $state;
    }

    public function getIconPosition(): IconPosition
    {
        return $this->iconPosition;
    }
}
```

### 3. Widget Components

#### Basic Widget
```php
<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class CustomWidget extends Widget
{
    protected static string $view = 'filament.widgets.custom-widget';

    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'data' => $this->getData(),
        ];
    }

    protected function getData(): array
    {
        // Widget data logic
        return [];
    }
}
```

## Livewire Integration

### Form Integration
```php
<?php

namespace App\Livewire;

use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Livewire\Component;

class CustomForm extends Component implements HasSchemas
{
    use InteractsWithSchemas;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Form components
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $data = $this->form->getState();
        // Handle form submission
    }

    public function render()
    {
        return view('livewire.custom-form');
    }
}
```

### Table Integration
```php
<?php

namespace App\Livewire;

use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Table;
use Livewire\Component;

class CustomTable extends Component implements HasTable, HasSchemas
{
    use InteractsWithTable;
    use InteractsWithSchemas;

    public function table(Table $table): Table
    {
        return $table
            ->query(Model::query())
            ->columns([
                // Table columns
            ])
            ->filters([
                // Table filters
            ])
            ->actions([
                // Row actions
            ]);
    }

    public function render()
    {
        return view('livewire.custom-table');
    }
}
```

## Best Practices

### 1. Component Initialization
- Always call `parent::setUp()` in custom `setUp()` methods
- Use `setUp()` for component configuration, not `mount()`
- Initialize properties before calling parent methods

### 2. State Management
- Use proper state paths for form components
- Handle reactive updates with `live()` and callbacks
- Validate state changes appropriately

### 3. Performance
- Lazy load options for select components
- Use appropriate caching strategies
- Optimize database queries

### 4. Error Handling
- Provide fallback values for missing data
- Handle exceptions gracefully
- Log errors for debugging

### 5. Type Safety
- Use strict type declarations
- Implement proper return types
- Add PHPDoc annotations for complex types

## Testing

### Component Testing
```php
use Livewire\Livewire;

it('renders custom component correctly', function () {
    Livewire::test(CustomForm::class)
        ->assertStatus(200)
        ->assertSee('Expected content');
});

it('handles form submission', function () {
    Livewire::test(CustomForm::class)
        ->fillForm(['field' => 'value'])
        ->call('submit')
        ->assertHasNoErrors();
});
```

### Table Testing
```php
it('displays table data', function () {
    $records = Model::factory()->count(3)->create();

    Livewire::test(CustomTable::class)
        ->assertCanSeeTableRecords($records);
});
```

## Common Patterns

### 1. Conditional Rendering
```php
protected function setUp(): void
{
    parent::setUp();

    $this->visible(fn() => auth()->user()->can('view-component'));
}
```

### 2. Dynamic Options
```php
public function getStateOptions(): array
{
    return [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'pending' => 'Pending',
    ];
}
```

### 3. Relationship Handling
```php
Select::make('user_id')
    ->relationship('user', 'name')
    ->searchable()
    ->preload();
```

## Troubleshooting

### Common Issues
1. **Missing mount() method**: Use `setUp()` instead
2. **Table not assigned**: Implement proper `table()` method
3. **State not updating**: Check `live()` and callback methods
4. **Missing dependencies**: Verify model imports and existence

### PHPStan Compliance
- Use `@phpstan-ignore` comments when necessary
- Handle nullable types explicitly
- Provide proper type hints for arrays and objects


<a id="filament-4-migration-guide-6a223e511e"></a>

## Filament 4 Migration Guide

Fonte `filament/filament-4-migration-guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Filament 4 Migration Guide"
type: note
status: draft
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui, filament]
qmd: "filament 4 migration guide ui"
~~~

</details>

# Filament 4 Migration Guide

## Overview

This document outlines the migration from Filament 3 to Filament 4, highlighting breaking changes, new patterns, and required updates for the UI module.

## Version Information

- **Current Filament Version**: 4.0.19
- **Laravel Version**: 12.30.1
- **PHP Version**: 8.3.25

## Major Changes from Filament 3 to 4

### 1. Schema System Introduction

Filament 4 introduces a unified schema system that consolidates forms, tables, and other components under a single architecture.

#### New Interfaces and Traits
- `HasSchemas` interface replaces component-specific interfaces
- `InteractsWithSchemas` trait consolidates functionality
- `Schema` class provides unified configuration

### 2. Custom Table Columns

#### Filament 3 Pattern (Deprecated)
```php
class CustomColumn extends Column
{
    public static function mount(string $name): static
    {
        return parent::mount($name);
    }
}
```

#### Filament 4 Pattern (Current)
```php
class CustomColumn extends Column
{
    protected function setUp(): void
    {
        parent::setUp();
        // Configuration logic here
    }

    public function table(?Table $table): static
    {
        parent::table($table);
        // Handle table assignment
        return $this;
    }
}
```

### 3. Component Setup Methods

- `mount()` method has been removed from table columns
- Use `setUp()` method for component initialization
- Use `table()` method for table-specific configuration

### 4. Livewire Component Integration

#### Form Components
```php
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;

class CreatePost extends Component implements HasSchemas
{
    use InteractsWithSchemas;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([...])
            ->statePath('data');
    }
}
```

#### Table Components
```php
use Filament\Tables\Contracts\HasTable;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Schemas\Concerns\InteractsWithSchemas;

class ListProducts extends Component implements HasTable, HasSchemas
{
    use InteractsWithTable;
    use InteractsWithSchemas;

    public function table(Table $table): Table
    {
        return $table->query(Product::query());
    }
}
```

## Breaking Changes Identified

### 1. GroupColumn Issues
- `Column::mount()` method no longer exists
- Need to use `setUp()` for initialization
- Parent-child table assignment requires manual handling

### 2. LocationSelector Issues
- Namespace imports need updating
- Dependency on missing `Comune` model
- Schema structure needs alignment with Filament 4

## Migration Checklist

### Custom Components
- [ ] Remove `mount()` method calls
- [ ] Implement `setUp()` method
- [ ] Update namespace imports
- [ ] Verify model dependencies
- [ ] Test component functionality

### Livewire Integration
- [ ] Implement `HasSchemas` interface
- [ ] Use `InteractsWithSchemas` trait
- [ ] Update form/table method signatures
- [ ] Add schema configuration

### Testing
- [ ] Update component tests
- [ ] Verify PHPStan compliance
- [ ] Test UI functionality
- [ ] Validate accessibility

## Best Practices

### 1. Component Development
- Always extend from appropriate base classes
- Use `setUp()` for initialization logic
- Implement proper parent-child relationships
- Handle null states gracefully

### 2. Error Handling
- Add try-catch blocks for model queries
- Provide fallback values
- Log errors appropriately
- Use PHPStan ignore comments when necessary

### 3. Type Safety
- Use strict types declaration
- Implement proper return types
- Add PHPDoc annotations
- Handle nullable values explicitly

## Resources

- [Filament 4 Documentation](https://filamentphp.com/docs/4.x)
- [Migration Guide](https://filamentphp.com/docs/4.x/upgrade-guide)
- [Schema System](https://filamentphp.com/docs/4.x/schemas)
- [Custom Components](https://filamentphp.com/docs/4.x/custom-components)

## Next Steps

1. Fix PHPStan errors in existing components
2. Update component implementations
3. Test all functionality
4. Update documentation
5. Create comprehensive tests
