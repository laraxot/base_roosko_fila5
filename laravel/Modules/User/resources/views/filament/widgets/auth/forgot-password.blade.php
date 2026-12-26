<?php

declare(strict_types=1);
?>
@push('head')
    {{-- Widget Filament in FO: @filamentStyles non copre le pagine pubbliche
         (nessun panel attivo), quindi il CSS Filament va linkato qui.
         Il widget si auto-provisiona: dove viene montato, gli asset ci sono. --}}
    <link rel="stylesheet" href="{{ asset('css/filament/filament/app.css') }}">
@endpush

{{-- Titolo e introduzione sono della pagina che monta il widget: qui solo il modulo e il suo esito. --}}
<div class="space-y-6">
    {{-- Regione sempre presente: un role="status" inserito gia' pieno non viene letto da tutti gli screen reader. --}}
    <div role="status">
        @if ($sent)
            <p class="rounded-lg bg-green-50 p-4 text-green-900">{{ __('user::password_recovery.sent') }}</p>
        @endif
    </div>

    <form wire:submit="sendResetLink" class="space-y-6">
        {{ $this->form }}

        <button type="submit" wire:loading.attr="disabled" wire:target="sendResetLink" class="min-h-[44px] w-full rounded-lg bg-primary-700 px-4 py-3 font-semibold text-white hover:bg-primary-800 disabled:opacity-50">
            <span wire:loading.remove wire:target="sendResetLink">{{ __('user::password_recovery.submit') }}</span>
            <span wire:loading wire:target="sendResetLink">{{ __('user::password_recovery.sending') }}</span>
        </button>
    </form>

    <a href="{{ route('login') }}" class="inline-flex min-h-[44px] items-center text-sm font-medium text-primary-800 underline underline-offset-4">
        {{ __('user::password_recovery.back_to_login') }}
    </a>
</div>
