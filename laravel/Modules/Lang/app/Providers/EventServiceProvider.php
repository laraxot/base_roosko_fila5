<?php

declare(strict_types=1);

namespace Modules\Lang\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as BaseEventServiceProvider;

class EventServiceProvider extends BaseEventServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array<string, array<int, string>>
     */
    protected $listen = [];

    /**
     * Indicates if events should be discovered.
     *
     * @var bool
     */
    protected static $shouldDiscoverEvents = true;

    /*
     * Configure the proper event listeners for email verification.
     */

    /**
     * Il listener che invia l'email di verifica lo registra una volta sola l'app: ogni provider di eventi di Laravel
     * lo aggiungerebbe di nuovo, e chi si registra senza email verificata riceverebbe un'email per ogni modulo.
     */
    protected function configureEmailVerification(): void {}
}
