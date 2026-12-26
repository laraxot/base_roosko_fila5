{{--
  Verifica email — contenuto di riserva della pagina `auth/verify` del modulo User, usato quando il tema pubblico
  non ha `components/pages/auth/verify` (es. TwentyOne). Senza, la pagina andava in errore "View not found".
  Logica: `resend()` del componente Volt della pagina. Solo HTML semplice: lo stile lo dà il layout del tema.
--}}
<section class="mx-auto max-w-md space-y-4 px-4 py-12" aria-labelledby="auth-verify-heading">
    <h1 id="auth-verify-heading" class="text-2xl font-bold">{{ __('user::auth_pages.sections.verify.title') }}</h1>
    <p>{{ __('user::auth_pages.verify.check_email.description') }}</p>

    @if (session('resent'))
        <p role="status" aria-live="polite">{{ __('user::auth_pages.verify.resent.message') }}</p>
    @endif

    <p>
        {{ __('user::auth_pages.verify.not_received.message') }}
        <button type="button" class="underline" wire:click="resend" wire:loading.attr="disabled" wire:target="resend">
            {{ __('user::auth_pages.verify.request_another.label') }}
        </button>.
    </p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="underline">{{ __('user::auth_pages.verify.sign_out.label') }}</button>
    </form>
</section>
