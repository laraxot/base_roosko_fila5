<?php

declare(strict_types=1);

use Modules\User\Filament\Widgets\PasswordExpiredWidget;

use function Laravel\Folio\middleware;
use function Laravel\Folio\name;

middleware(['auth']);
name('errors.password-expired');
?>

@push('head')
    <link rel="stylesheet" href="{{ asset('css/filament/filament/app.css') }}">
@endpush

<x-layouts.app :title="__('user::auth.password_expired.title')">
    <section class="mx-auto w-full max-w-md px-4 py-12">
        {{-- Il titolo di primo livello e' del widget. --}}
        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-8">
            @livewire(PasswordExpiredWidget::class)
        </div>
    </section>
</x-layouts.app>
