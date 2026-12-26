<?php

declare(strict_types=1);

use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Filament\Panel;
use Illuminate\Support\Collection;
use Modules\User\Models\BaseUser;
use Modules\User\Models\User;
use Spatie\Permission\Contracts\Role;

test('user model supports Filament app authentication and recovery contracts', function (): void {
    expect(User::class)
        ->toImplement(HasAppAuthentication::class)
        ->toImplement(HasAppAuthenticationRecovery::class);
});

test('inactive users cannot access a panel', function (): void {
    $user = new class extends BaseUser
    {
        /**
         * La firma di spatie/laravel-permission accetta molte forme per `$roles`; qui si
         * dichiarano perche' PHPStan vuole il tipo dei valori di `array` e le generiche di
         * `Collection`. Il doppio non serve al test, che risponde sempre `true`.
         *
         * @param  string|int|array<array-key, string|int>|Role|Collection<array-key, Role>  $roles
         */
        public function hasRole($roles, ?string $guard = null): bool
        {
            return true;
        }
    };

    $user->is_active = false;

    expect($user->canAccessPanel(app(Panel::class)->id('quaeris')))->toBeFalse();
});
