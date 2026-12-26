<?php

declare(strict_types=1);

use Modules\User\Http\Middleware\EnsureRegistrationEnabled;

use function Laravel\Folio\middleware;
use function Laravel\Folio\name;

middleware([EnsureRegistrationEnabled::class, 'guest']);
name('register');

?>

<x-layouts.app>
    @include('pub_theme::components.pages.auth-register')
</x-layouts.app>
