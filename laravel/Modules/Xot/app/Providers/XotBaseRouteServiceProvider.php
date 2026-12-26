<?php

declare(strict_types=1);

namespace Modules\Xot\Providers;

use Filament\Notifications\Notification;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Mcp\Server;

/**
 * Class XotBaseRouteServiceProvider.
 *
 * Carica `routes/web.php` e `routes/api.php` di ogni modulo: devono esistere in tutti i moduli, anche con il solo
 * `<?php` (e `declare(strict_types=1);`) quando il modulo non espone route. Niente `require` di un file vuoto di
 * un altro modulo.
 */
abstract class XotBaseRouteServiceProvider extends RouteServiceProvider
{
    public string $name = '';

    protected string $moduleNamespace = 'Modules\Xot\Http\Controllers';

    protected string $module_dir = __DIR__;

    protected string $module_ns = __NAMESPACE__;

    /**
     * Undocumented function.
     */
    public function boot(): void
    {
        Config::set('extra_conn', Request::segment(2)); // Se configurato va a prendere db diverso
        parent::boot();
    }

    /**
     * Undocumented function.
     */
    public function map(): void
    {
        $this->mapApiRoutes();
        $this->mapWebRoutes();
        $this->mapAiRoutes();
    }

    /**
     * `routes/ai.php` del modulo, se c'e': server MCP (`Mcp::web()` / `Mcp::local()` di laravel/mcp).
     * Nessun prefisso ne' middleware di gruppo: ogni server dichiara il suo (auth, throttle).
     */
    protected function mapAiRoutes(): void
    {
        $file = $this->module_dir.'/../../routes/ai.php';
        // senza laravel/mcp installato (es. install --no-dev su un lock vecchio) niente server, non un errore fatale
        if (! is_file($file) || ! class_exists(Server::class)) {
            return;
        }

        Route::group([], $file);
    }

    /**
     * Undocumented function.
     */
    protected function mapWebRoutes(): void
    {
        if ($this->name === '') {
            Notification::make()
                ->title('Error')
                ->danger()
                ->persistent()
                ->body('on [Name]ServiceProvider and RouteServiceProvider add $name variable')
                ->send();

            return;
        }
        Route::middleware('web')->namespace($this->moduleNamespace)->group($this->module_dir.'/../../routes/web.php');
    }

    /**
     * Undocumented function.
     */
    protected function mapApiRoutes(): void
    {
        if ($this->name === '') {
            throw new \Exception('name is empty on ['.static::class.']');
        }
        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->moduleNamespace)
            ->group($this->module_dir.'/../../routes/api.php');
    }
}
