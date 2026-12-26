<?php

declare(strict_types=1);

namespace Modules\Gdpr\Providers;

use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Foundation\Http\Kernel;
use Illuminate\Routing\Router;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\View;
use Illuminate\Translation\Translator;
use Modules\Gdpr\Http\Middleware\InjectCookieBanner;
use Modules\Xot\Providers\XotBaseServiceProvider;

use function Safe\glob;
use function Safe\realpath;

class GdprServiceProvider extends XotBaseServiceProvider
{
    public string $name = 'Gdpr';

    protected string $module_dir = __DIR__;

    protected string $module_ns = __NAMESPACE__;

    #[\Override]
    public function boot(): void
    {
        parent::boot();

        $this->registerCookieConsentTranslations();

        $cookieViews = __DIR__.'/../../resources/views/cookie-consent';
        if (is_dir($cookieViews)) {
            View::prependNamespace('cookie-consent', realpath($cookieViews));
        }

        $router = app(Router::class);
        $this->registerMyMiddleware($router);
    }

    /**
     * Testi del banner e dell'inventario cookie (namespace `cookie-consent`), in aggiunta a quelli del pacchetto.
     *
     * Un namespace di traduzione ha un solo percorso: il pacchetto statikbe registra il suo dopo il modulo, quindi
     * `loadTranslationsFrom()` qui veniva sovrascritto e chiavi come `texts.duration_days` (solo del modulo) uscivano
     * grezze nella pagina cookie. Ora, a applicazione avviata, si caricano i testi del pacchetto e si sovrappongono
     * quelli del modulo, lingua per lingua. Senza il pacchetto, il percorso del modulo resta l'unico.
     */
    private function registerCookieConsentTranslations(): void
    {
        if (! is_dir(__DIR__.'/../../lang/cookie-consent')) {
            return;
        }
        $path = realpath(__DIR__.'/../../lang/cookie-consent');

        $this->loadTranslationsFrom($path, 'cookie-consent');

        $this->app->booted(static function () use ($path): void {
            $translator = app('translator');
            if (! $translator instanceof Translator) {
                return;
            }
            foreach (glob($path.'/*/*.php') as $file) {
                if (! is_string($file)) {
                    continue;
                }
                $locale = basename(dirname($file));
                $group = basename($file, '.php');
                $lines = require $file;
                if (! is_array($lines)) {
                    continue;
                }
                $translator->load('cookie-consent', $group, $locale);
                $prefixed = [];
                foreach (Arr::dot($lines) as $key => $value) {
                    $prefixed[$group.'.'.$key] = $value;
                }
                $translator->addLines($prefixed, $locale, 'cookie-consent');
            }
        });
    }

    public function registerMyMiddleware(Router $router): void
    {
        // Il kernel riscrive i gruppi del router alla prima risoluzione e a ogni sincronizzazione.
        $this->callAfterResolving(HttpKernel::class, static function (HttpKernel $kernel) use ($router): void {
            if ($kernel instanceof Kernel) {
                $kernel->appendMiddlewareToGroup('web', InjectCookieBanner::class);
            } else {
                $router->pushMiddlewareToGroup('web', InjectCookieBanner::class);
            }
        });
    }
}
