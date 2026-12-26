<?php

declare(strict_types=1);

use Filament\Panel;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Modules\User\Models\BaseUser;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;

uses(TestCase::class);

test('admin panel requires admin or super-admin role', function (): void {
    $user = new class extends BaseUser
    {
        public bool $superAdmin = false;

        public bool $hasAdminRole = false;

        public function isSuperAdmin(): bool
        {
            return $this->superAdmin;
        }

        public function isModuleAdmin(): bool
        {
            return false;
        }

        /**
         * @param  array<int, string>|Collection<int, string>  $roles
         */
        public function hasRole($roles, ?string $guard = null): bool
        {
            return $this->hasAdminRole;
        }
    };

    $panel = app(Panel::class)->id('admin');

    Assert::assertFalse($user->canAccessPanel($panel));

    $user->hasAdminRole = true;
    Assert::assertTrue($user->canAccessPanel($panel));
});

test('admin panel lets in module admins without global admin role', function (): void {
    $user = new class extends BaseUser
    {
        public bool $moduleAdmin = false;

        /**
         * @param  array<int, string>|Collection<int, string>  $roles
         */
        public function hasRole($roles, ?string $guard = null): bool
        {
            return false;
        }

        public function isModuleAdmin(): bool
        {
            return $this->moduleAdmin;
        }
    };

    $panel = app(Panel::class)->id('admin');

    Assert::assertFalse($user->canAccessPanel($panel));

    $user->moduleAdmin = true;
    Assert::assertTrue($user->canAccessPanel($panel));
});

test('un utente disattivato non entra in nessun pannello, nemmeno con il ruolo giusto', function (string $panelId): void {
    // module_quaeris_fila5#110: is_active era scritto e mai letto.
    $user = new class extends BaseUser
    {
        /**
         * @param  array<int, string>|Collection<int, string>  $roles
         */
        public function hasRole($roles, ?string $guard = null): bool
        {
            return true;
        }

        public function isModuleAdmin(): bool
        {
            return true;
        }
    };
    $panel = app(Panel::class)->id($panelId);

    $user->setAttribute('is_active', true);
    Assert::assertTrue($user->canAccessPanel($panel));

    $user->setAttribute('is_active', false);
    Assert::assertFalse($user->canAccessPanel($panel));

    $user->setAttribute('is_active', null);
    Assert::assertTrue($user->canAccessPanel($panel), 'null e\' il default della colonna: vale attivo');
})->with(['admin', 'quaeris::admin']);

test('deactivated account cannot access an admin panel even with an admin role', function (): void {
    $user = new class extends BaseUser
    {
        /**
         * @param  array<int, string>|Collection<int, string>  $roles
         */
        public function hasRole($roles, ?string $guard = null): bool
        {
            return true;
        }

        public function isModuleAdmin(): bool
        {
            return false;
        }
    };

    $user->is_active = false;

    Assert::assertFalse($user->canAccessPanel(app(Panel::class)->id('admin')));
});

test('user panel access has no foreign restaurant panel bypass', function (): void {
    $source = file_get_contents(__DIR__.'/../../app/Models/BaseUser.php');

    Assert::assertStringNotContainsString('restaurant::admin', $source);
});

test('password mutator hashes long passphrases instead of storing plaintext', function (): void {
    $user = new class extends BaseUser
    {
        // ...
    };
    $longPassphrase = 'this-is-a-very-long-passphrase-that-exceeds-thirty-two-characters';

    $user->password = $longPassphrase;

    $storedPassword = $user->getAttributes()['password'];
    Assert::assertTrue(Hash::check($longPassphrase, is_string($storedPassword) ? $storedPassword : ''));
});
