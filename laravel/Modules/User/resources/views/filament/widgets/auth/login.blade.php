<?php

declare(strict_types=1);

?>
{{--
    View: user::filament.widgets.auth.login
    Enhanced UX/UI with modern 2026 design trends
    Features: Social login buttons, micro-interactions, accessibility, mobile-first
--}}
@push('head')
    {{-- Widget Filament in FO: @filamentStyles non copre le pagine pubbliche
         (nessun panel attivo), quindi il CSS Filament va linkato qui.
         Il widget si auto-provisiona: dove viene montato, gli asset ci sono. --}}
    <link rel="stylesheet" href="{{ asset('css/filament/filament/app.css') }}">
@endpush

<div class="filament-widget-login space-y-6">
    <!-- Login Form -->
    <form wire:submit.prevent="save" class="space-y-5">
        <div class="filament-form-container">
            {{ $this->form }}
        </div>

        {{-- Niente Route::has(): non vede i nomi delle pagine Folio, e il link spariva sempre. --}}
        <div class="flex justify-end">
            <a href="{{ route('password.request') }}" class="inline-flex min-h-[44px] items-center text-sm font-medium text-primary-700 underline underline-offset-4 hover:text-primary-800 dark:text-primary-300">
                {{ __('user::auth.login.forgot_password.text') }}
            </a>
        </div>

        <button
            type="submit"
            wire:loading.attr="disabled"
            wire:target="save"
            class="flex min-h-[44px] w-full items-center justify-center rounded-lg bg-primary-700 px-4 py-3 font-semibold text-white hover:bg-primary-800 disabled:opacity-50"
        >
            <span wire:loading wire:target="save" class="flex items-center gap-2" role="status" aria-live="polite">
                <x-filament::icon icon="heroicon-o-arrow-path" class="animate-spin h-5 w-5" aria-hidden="true" />
                {{ __('user::auth.login.logging_in.text') }}
            </span>

            <div wire:loading.remove wire:target="save" class="flex items-center gap-2">
                <span>{{ __('user::auth.login.submit.text') }}</span>
                <x-filament::icon icon="heroicon-o-arrow-right" class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" />
            </div>
        </button>
    </form>

    @php
        $hasGoogle = (bool) config('services.google.client_id');
        $hasMicrosoft = (bool) config('services.microsoft.client_id');
        $hasGithub = (bool) config('services.github.client_id');
        $hasAnySocial = $hasGoogle || $hasMicrosoft || $hasGithub;
        $oauthLocale = trim((string) app()->getLocale(), '/');
        $oauthSupported = \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getSupportedLanguagesKeys();
        if (! in_array($oauthLocale, $oauthSupported, true)) {
            $oauthLocale = (string) config('app.locale', 'it');
        }
    @endphp

    @if ($hasAnySocial)
    <div class="relative py-2">
        <div class="absolute inset-0 flex items-center" aria-hidden="true">
            <div class="w-full border-t border-gray-200"></div>
        </div>
        <div class="relative flex justify-center text-sm font-medium leading-6">
            <span class="bg-white px-4 text-gray-700">
                {{ __('user::auth.login.or_continue_with.text') }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        @if ($hasGoogle)
        <a href="{{ route('oauth.redirect', ['provider' => 'google', 'lang' => $oauthLocale]) }}"
            class="flex items-center justify-center gap-3 py-2.5 px-4 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-gray-300 hover:shadow-sm transition-all duration-200 group focus:outline-none focus:ring-2 focus:ring-primary-500/30"
        >
            <x-filament::icon icon="ui-google" class="w-5 h-5 flex-shrink-0" />
            <span class="font-medium text-gray-700 group-hover:text-gray-900 transition-colors">
                {{ __('user::auth.login.google.text') }}
            </span>
        </a>
        @endif
        @if ($hasMicrosoft)
        <a href="{{ route('oauth.redirect', ['provider' => 'microsoft', 'lang' => $oauthLocale]) }}"
            class="flex items-center justify-center gap-3 py-2.5 px-4 bg-[#00A4EF] border border-[#00A4EF] rounded-xl hover:bg-[#0088cc] hover:border-[#0088cc] hover:shadow-sm transition-all duration-200 group focus:outline-none focus:ring-2 focus:ring-[#00A4EF]/30"
        >
            <x-filament::icon icon="ui-brands.microsoft" class="w-5 h-5 flex-shrink-0 text-white" />
            <span class="font-medium text-white transition-colors">
                {{ __('user::auth.login.microsoft.text') }}
            </span>
        </a>
        @endif
        @if ($hasGithub)
        <a href="{{ route('oauth.redirect', ['provider' => 'github', 'lang' => $oauthLocale]) }}"
            class="flex items-center justify-center gap-3 py-2.5 px-4 bg-[#24292F] border border-[#24292F] rounded-xl hover:bg-[#1c2126] hover:shadow-sm transition-all duration-200 group focus:outline-none focus:ring-2 focus:ring-gray-500/20"
        >
            <x-filament::icon icon="ui-brands.github" class="w-5 h-5 flex-shrink-0 text-white" />
            <span class="font-medium text-white transition-colors">
                {{ __('user::auth.login.github.text') }}
            </span>
        </a>
        @endif
    </div>
    @endif

    <!-- Register CTA -->
    @if (app(\Modules\User\Actions\Auth\IsPublicRegistrationEnabledAction::class)->execute())
        <div class="text-center pt-4">
            <p class="text-sm text-gray-700 dark:text-gray-300">
                {{ __('user::auth.login.no_account.text') }}
                <a href="{{ route('register') }}" class="ml-1 font-semibold text-primary-700 underline-offset-4 hover:underline dark:text-primary-300">
                    {{ __('user::auth.login.create_account.text') }}
                </a>
            </p>
        </div>
    @endif
</div>
