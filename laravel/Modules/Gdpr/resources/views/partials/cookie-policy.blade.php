{{--
  Contenuto della cookie policy, condiviso dalla pagina del modulo e dalle pagine dei temi: un tema con una pagina
  catch-all ([container0]) copre la pagina del modulo, e il tema la ripropone con il proprio layout includendo
  questo pezzo. L'elenco viene dall'inventario reale (GetCookieInventoryAction): la pagina non puo' dire altro da
  cio' che il server imposta.
--}}
@php
    $cookies = app(\Modules\Gdpr\Actions\Cookie\GetCookieInventoryAction::class)->execute()->cookies;
    $types = [
        \Modules\Gdpr\Enums\CookieCategory::Necessary->value => __('cookie-consent::texts.policy_technical'),
        \Modules\Gdpr\Enums\CookieCategory::Analytics->value => __('cookie-consent::texts.policy_analytics'),
        \Modules\Gdpr\Enums\CookieCategory::Marketing->value => __('cookie-consent::texts.policy_marketing'),
    ];
@endphp

<article class="mx-auto max-w-3xl px-4 py-12">
    <h1 class="text-balance text-3xl font-bold text-gray-900 dark:text-white">{{ __('cookie-consent::texts.policy_title') }}</h1>
    <p class="mt-4 max-w-prose text-pretty text-gray-700 dark:text-gray-300">{{ __('cookie-consent::texts.policy_intro') }}</p>

    <h2 class="mt-10 text-xl font-semibold text-gray-900 dark:text-white">{{ __('cookie-consent::texts.policy_table_caption') }}</h2>
    <ul class="mt-4 space-y-4">
        @foreach ($cookies as $cookie)
            <li class="rounded-lg border border-gray-200 bg-white p-4 dark:border-white/10 dark:bg-gray-900">
                <p class="break-all font-mono text-sm font-semibold text-gray-900 dark:text-white">{{ $cookie->name }}</p>
                <dl class="mt-3 grid text-pretty gap-x-4 gap-y-1 text-gray-700 sm:grid-cols-[7rem_1fr] dark:text-gray-300">
                    <dt class="font-semibold text-gray-900 dark:text-white">{{ __('cookie-consent::texts.policy_purpose') }}</dt>
                    <dd>{{ $cookie->purpose }}</dd>
                    <dt class="font-semibold text-gray-900 dark:text-white">{{ __('cookie-consent::texts.policy_duration') }}</dt>
                    <dd>{{ $cookie->duration }}</dd>
                    <dt class="font-semibold text-gray-900 dark:text-white">{{ __('cookie-consent::texts.policy_type') }}</dt>
                    <dd>{{ $types[$cookie->category->value] }}</dd>
                </dl>
            </li>
        @endforeach
    </ul>

    <h2 class="mt-10 text-xl font-semibold text-gray-900 dark:text-white">{{ __('cookie-consent::texts.policy_how_title') }}</h2>
    <p class="mt-4 max-w-prose text-pretty text-gray-700 dark:text-gray-300">{{ __('cookie-consent::texts.policy_how_text') }}</p>
</article>
