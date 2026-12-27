<?php

declare(strict_types=1);

use function Laravel\Folio\name;

// Indirizzo predefinito di `policy_path` (GdprConfigData): il banner rimanda qui, e senza questa pagina era un 404.
name('cookie-policy');
?>
{{-- Il contenuto sta in gdpr::partials.cookie-policy, cosi' anche un tema con una pagina catch-all puo' mostrarlo. --}}

<x-layouts.app :title="__('cookie-consent::texts.policy_title')" :description="__('cookie-consent::texts.policy_intro')">
    @include('gdpr::partials.cookie-policy')
</x-layouts.app>
