{{-- Contenuto di riserva del modulo, usato quando il tema pubblico non ha una sua vista: senza, la pagina dava 500 (#1293). Logica: confirm() del componente Volt della pagina. --}}
<section class="mx-auto w-full max-w-md px-4 py-12" aria-labelledby="auth-password-confirm-heading">
    <h1 id="auth-password-confirm-heading" class="text-3xl font-bold text-gray-900">{{ __('user::auth_pages.sections.password_confirm.title') }}</h1>
    <p class="mt-2 text-gray-700">{{ __('user::auth_pages.sections.password_confirm.description') }}</p>

    <div class="mt-8 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-8">
        <form wire:submit="confirm" class="space-y-6">
            <div>
                <label for="password" class="block text-sm font-medium text-gray-900">{{ __('user::user_form.fields.password.label') }}</label>
                <input type="password" id="password" wire:model="password" required autocomplete="current-password" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror class="mt-2 block min-h-[44px] w-full rounded-lg border border-gray-500 px-3 py-2 text-gray-900">
                @error('password')
                    <p id="password-error" role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" wire:loading.attr="disabled" class="min-h-[44px] w-full rounded-lg bg-primary-700 px-4 py-3 font-semibold text-white hover:bg-primary-800 disabled:opacity-50">
                {{ __('user::auth_pages.password_confirm.submit.label') }}
            </button>
        </form>
    </div>
</section>
