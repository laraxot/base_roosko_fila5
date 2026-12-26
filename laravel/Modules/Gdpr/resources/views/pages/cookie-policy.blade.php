<?php

declare(strict_types=1);

use Modules\Gdpr\Actions\Cookie\GetCookieInventoryAction;
use Modules\Gdpr\Enums\CookieCategory;

use function Laravel\Folio\name;

// Indirizzo predefinito di `policy_path` (GdprConfigData): il banner rimanda qui, e senza questa pagina era un 404.
name('cookie-policy');
?>

@php
    $cookies = app(GetCookieInventoryAction::class)->execute()->cookies;
    $types = [
        CookieCategory::Necessary->value => __('cookie-consent::texts.policy_technical'),
        CookieCategory::Analytics->value => __('cookie-consent::texts.policy_analytics'),
        CookieCategory::Marketing->value => __('cookie-consent::texts.policy_marketing'),
    ];
@endphp

{{-- L'elenco viene dall'inventario reale (GetCookieInventoryAction): la pagina non puo' dire altro da cio' che il server imposta. --}}
<x-layouts.app :title="__('cookie-consent::texts.policy_title')" :description="__('cookie-consent::texts.policy_intro')">
    <article class="mx-auto max-w-3xl px-4 py-12">
        <h1 class="text-3xl font-bold text-gray-900">{{ __('cookie-consent::texts.policy_title') }}</h1>
        <p class="mt-4 text-gray-700">{{ __('cookie-consent::texts.policy_intro') }}</p>

        <h2 class="mt-10 text-xl font-semibold text-gray-900">{{ __('cookie-consent::texts.policy_table_caption') }}</h2>
        <ul class="mt-4 space-y-4">
            @foreach ($cookies as $cookie)
                <li class="rounded-lg border border-gray-200 bg-white p-4">
                    <p class="break-all font-mono text-sm font-semibold text-gray-900">{{ $cookie->name }}</p>
                    <dl class="mt-3 grid gap-x-4 gap-y-1 text-gray-700 sm:grid-cols-[7rem_1fr]">
                        <dt class="font-semibold text-gray-900">{{ __('cookie-consent::texts.policy_purpose') }}</dt>
                        <dd>{{ $cookie->purpose }}</dd>
                        <dt class="font-semibold text-gray-900">{{ __('cookie-consent::texts.policy_duration') }}</dt>
                        <dd>{{ $cookie->duration }}</dd>
                        <dt class="font-semibold text-gray-900">{{ __('cookie-consent::texts.policy_type') }}</dt>
                        <dd>{{ $types[$cookie->category->value] }}</dd>
                    </dl>
                </li>
            @endforeach
        </ul>

        <h2 class="mt-10 text-xl font-semibold text-gray-900">{{ __('cookie-consent::texts.policy_how_title') }}</h2>
        <p class="mt-4 text-gray-700">{{ __('cookie-consent::texts.policy_how_text') }}</p>
    </article>
</x-layouts.app>
