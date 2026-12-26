<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Spatie\QueueableAction\QueueableAction;
use Webmozart\Assert\Assert;

/**
 * URL della pagina di accesso effettivamente servita.
 *
 * Con Folio montato la rotta named `login` esiste e l'indirizzo resta
 * `/{lang}/auth/login`. In PTVX Cms non c'è e Folio non è montato: quella
 * pagina risponde 404, mentre il login vivo è il pannello Filament.
 */
final class GetLoginUrlAction
{
    use QueueableAction;

    public function execute(): string
    {
        $locale = trim(app()->getLocale(), '/');
        if (! in_array($locale, LaravelLocalization::getSupportedLanguagesKeys(), true)) {
            $locale = Config::string('app.locale', 'it');
        }

        if (Route::has('login')) {
            $loginUrl = LaravelLocalization::localizeURL('/auth/login', $locale);
            Assert::string($loginUrl);

            return $loginUrl;
        }

        if (Route::has('filament.admin.auth.login')) {
            return route('filament.admin.auth.login');
        }

        return url('/admin/login');
    }
}
