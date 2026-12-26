{{-- Contenuto di riserva del modulo, usato quando il tema pubblico non ha una sua vista: senza, la pagina dava 500 (#1293). --}}
<section class="mx-auto w-full max-w-md px-4 py-12" aria-labelledby="auth-password-reset-heading">
    <h1 id="auth-password-reset-heading" class="text-3xl font-bold text-gray-900">{{ __('user::password_recovery.title') }}</h1>
    <p class="mt-2 text-gray-700">{{ __('user::password_recovery.intro') }}</p>

    <div class="mt-8 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-8">
        @livewire(\Modules\User\Filament\Widgets\Auth\ForgotPasswordWidget::class)
    </div>
</section>
