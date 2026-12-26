<?php

declare(strict_types=1);

namespace Modules\User\Actions\Socialite;

use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Spatie\QueueableAction\QueueableAction;

/**
 * L'unico URI di callback da registrare presso il provider (DCP-269): quello nella lingua predefinita, non nella
 * lingua della pagina. La guida «provider non configurato» e la pagina del back office leggono da qui.
 *
 * @see docs/contracts/socialite-provider.md
 *
 * @contract docs/contracts/socialite-provider.md
 */
class GetProviderRedirectUriAction
{
    use QueueableAction;

    public function execute(string $provider): string
    {
        // I nomi Folio si risolvono nella lingua corrente (provider Cms): per avere quella predefinita la si imposta per un attimo.
        $current = app()->getLocale();
        app()->setLocale((string) LaravelLocalization::getDefaultLocale());

        try {
            if (Route::has('oauth.callback')) {
                return route('oauth.callback', ['provider' => $provider]);
            }

            // Progetto senza pagine Folio (PTVX: niente Cms, Folio non montato): stessa convenzione del path della
            // pagina `auth/login/[provider]/callback`, ricavata dalla rotta di ingresso. Prima: RouteNotFound e 500
            // nella guida «provider non configurato» e nella pagina SocialiteProviderSettings.
            return route('oauth.redirect', [
                'lang' => app()->getLocale(),
                'provider' => $provider,
            ]).'/callback';
        } finally {
            app()->setLocale($current);
        }
    }
}
