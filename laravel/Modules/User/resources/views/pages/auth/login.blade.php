<?php

declare(strict_types=1);

use Modules\User\Filament\Widgets\Auth\LoginWidget;

use function Laravel\Folio\middleware;
use function Laravel\Folio\name;

middleware(['guest']);
name('login');
?>
<x-layouts.app :title="__('user::login.title')">
    <div class="mx-auto max-w-md px-4 py-12">
        <h1 class="text-2xl font-semibold">{{ __('user::login.title') }}</h1>
        @livewire(LoginWidget::class)
    </div>
</x-layouts.app>
