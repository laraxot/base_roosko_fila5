<?php

declare(strict_types=1);
?>
@push('head')
    {{-- Widget Filament in FO: @filamentStyles non copre le pagine pubbliche
         (nessun panel attivo), quindi il CSS Filament va linkato qui.
         Il widget si auto-provisiona: dove viene montato, gli asset ci sono. --}}
    <link rel="stylesheet" href="{{ asset('css/filament/filament/app.css') }}">
@endpush

{{-- Titolo e introduzione sono della pagina che monta il widget: qui solo il modulo. --}}
<div class="space-y-6">
    <form wire:submit="resetPassword" class="space-y-6">
        {{ $this->form }}

        <button type="submit" wire:loading.attr="disabled" wire:target="resetPassword" class="min-h-[44px] w-full rounded-lg bg-primary-700 px-4 py-3 font-semibold text-white hover:bg-primary-800 disabled:opacity-50">
            <span wire:loading.remove wire:target="resetPassword">{{ __('user::password_recovery.reset_submit') }}</span>
            <span wire:loading wire:target="resetPassword">{{ __('user::password_recovery.saving') }}</span>
        </button>
    </form>

    <a href="{{ route('password.request') }}" class="inline-flex min-h-[44px] items-center text-sm font-medium text-primary-800 underline underline-offset-4">
        {{ __('user::password_recovery.request_new') }}
    </a>
</div>
