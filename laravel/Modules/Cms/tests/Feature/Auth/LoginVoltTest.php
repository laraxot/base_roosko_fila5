<?php

declare(strict_types=1);

namespace Modules\Cms\Tests\Feature\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Livewire\Livewire;
use Modules\Cms\Tests\TestCase;
use Modules\User\Filament\Widgets\Auth\LoginWidget;

use function Pest\Laravel\assertAuthenticated;
use function Pest\Laravel\assertGuest;

uses(TestCase::class);

// Helper (createTestUser, generateUniqueEmail, getUserClass) su Modules\Cms\Tests\TestCase, legato qui con uses().
// Use $this->generateUniqueEmail(), $this->getUserClass(), $this->createTestUser()

describe('LoginWidget Rendering', function (): void {
    test('login widget can be rendered', function (): void {
        $component = Livewire::test(LoginWidget::class);

        expect($component)->not->toBeNull();
        $component->assertOk();
    });

    test('login widget has initial state', function (): void {
        $component = Livewire::test(LoginWidget::class);

        $component->assertSet('data.email', '')->assertSet('data.password', '')->assertSet('data.remember', false);
    });

    test('login widget renders form elements', function (): void {
        $component = Livewire::test(LoginWidget::class);

        $component
            ->assertSee('wire:model="data.email"', false)
            ->assertSee('wire:model.fill="data.password"', false)
            ->assertSee('wire:model="data.remember"', false);
    });
});

describe('LoginWidget Authentication', function (): void {
    test('user can authenticate via login widget', function (): void {
        $email = $this->generateUniqueEmail();
        $this->createTestUser([
            'email' => $email,
            'password' => Hash::make('password123'),
        ]);

        assertGuest();

        $response = Livewire::test(LoginWidget::class)
            ->set('data.email', $email)
            ->set('data.password', 'password123')
            ->call('login');

        $response->assertHasNoErrors();
        assertAuthenticated();
    });

    test('authentication fails with wrong credentials', function (): void {
        $email = $this->generateUniqueEmail();
        $this->createTestUser([
            'email' => $email,
            'password' => Hash::make('password123'),
        ]);

        assertGuest();

        $response = Livewire::test(LoginWidget::class)
            ->set('data.email', $email)
            ->set('data.password', 'wrong_password')
            ->call('login');

        $response->assertHasErrors(['data.email']);
        assertGuest();
    });

    test('authentication fails with non-existent user', function (): void {
        $email = $this->generateUniqueEmail();

        assertGuest();

        $response = Livewire::test(LoginWidget::class)
            ->set('data.email', $email)
            ->set('data.password', 'password123')
            ->call('login');

        $response->assertHasErrors(['data.email']);
        assertGuest();
    });
});

describe('LoginWidget Validation', function (): void {
    test('email validation works', function (): void {
        $response = Livewire::test(LoginWidget::class)
            ->set('data.email', 'invalid-email')
            ->set('data.password', 'password123')
            ->call('login');

        $response->assertHasErrors(['data.email' => 'email']);
        $response->assertSet('data.password', '');
    });

    test('required fields validation', function (): void {
        $response = Livewire::test(LoginWidget::class)->call('login');

        $response->assertHasErrors(['data.email', 'data.password']);
    });

    test('short invalid password fails authentication', function (): void {
        $email = $this->generateUniqueEmail();

        $response = Livewire::test(LoginWidget::class)
            ->set('data.email', $email)
            ->set('data.password', '123')
            ->call('login');

        $response->assertHasErrors(['data.email']);
        $response->assertHasNoErrors(['data.password']);
    });
});

describe('LoginWidget Session Management', function (): void {
    test('remember me functionality works', function (): void {
        $email = $this->generateUniqueEmail();
        $this->createTestUser([
            'email' => $email,
            'password' => Hash::make('password123'),
        ]);

        assertGuest();

        $response = Livewire::test(LoginWidget::class)
            ->set('data.email', $email)
            ->set('data.password', 'password123')
            ->set('data.remember', true)
            ->call('login');

        $response->assertHasNoErrors();
        assertAuthenticated();
    });

    test('session regeneration on login', function (): void {
        $email = $this->generateUniqueEmail();
        $this->createTestUser([
            'email' => $email,
            'password' => Hash::make('password123'),
        ]);

        // Store original session ID
        $originalSessionId = session()->getId();

        Livewire::test(LoginWidget::class)
            ->set('data.email', $email)
            ->set('data.password', 'password123')
            ->call('login');

        assertAuthenticated();

        // Session should be regenerated for security
        expect(session()->getId())->not->toBe($originalSessionId);
    });

    test('session data is preserved on authentication', function (): void {
        $email = $this->generateUniqueEmail();
        $this->createTestUser([
            'email' => $email,
            'password' => Hash::make('password123'),
        ]);

        // Set some session data
        Session::put('test_key', 'test_value');

        Livewire::test(LoginWidget::class)
            ->set('data.email', $email)
            ->set('data.password', 'password123')
            ->call('login');

        assertAuthenticated();

        // Session data should be preserved (session regenerated but data kept)
        expect(Session::get('test_key'))->toBe('test_value');
    });
});

describe('LoginWidget Security', function (): void {
    test('login attempts are rate limited', function (): void {
        $email = $this->generateUniqueEmail();
        $this->createTestUser([
            'email' => $email,
            'password' => Hash::make('password123'),
        ]);

        // Multiple failed attempts
        for ($i = 0; $i < 5; $i++) {
            Livewire::test(LoginWidget::class)
                ->set('data.email', $email)
                ->set('data.password', 'wrong_password')
                ->call('login');
        }

        // Should be rate limited after too many attempts
        $response = Livewire::test(LoginWidget::class)
            ->set('data.email', $email)
            ->set('data.password', 'password123')
            ->call('login');

        $response->assertHasErrors(['data.email']);
        assertGuest();
    });

    test('successful login clears the password', function (): void {
        $email = $this->generateUniqueEmail();
        $this->createTestUser([
            'email' => $email,
            'password' => Hash::make('password123'),
        ]);

        $response = Livewire::test(LoginWidget::class)
            ->set('data.email', $email)
            ->set('data.password', 'password123')
            ->call('login');

        $response->assertHasNoErrors();
        $response->assertSet('data.password', '');
    });

    test('input sanitization works', function (): void {
        $email = $this->generateUniqueEmail();

        $response = Livewire::test(LoginWidget::class)
            ->set('data.email', '<script>alert("xss")</script>'.$email)
            ->set('data.password', 'password123')
            ->call('login');

        $response->assertHasErrors(['data.email' => 'email']);
        $response->assertSet('data.password', '');
    });
});

describe('LoginWidget State Management', function (): void {
    test('component state updates correctly', function (): void {
        $email = $this->generateUniqueEmail();

        $component = Livewire::test(LoginWidget::class);

        $component
            ->set('data.email', $email)
            ->assertSet('data.email', $email)
            ->set('data.password', 'password123')
            ->assertSet('data.password', 'password123')
            ->set('data.remember', true)
            ->assertSet('data.remember', true);
    });

    test('component resets after failed authentication', function (): void {
        $email = $this->generateUniqueEmail();

        $component = Livewire::test(LoginWidget::class)
            ->set('data.email', $email)
            ->set('data.password', 'wrong_password')
            ->call('login');

        // Password should be cleared after failed attempt
        $component->assertSet('data.password', '');
    });

    test('loading state is managed correctly', function (): void {
        $email = $this->generateUniqueEmail();
        $this->createTestUser([
            'email' => $email,
            'password' => Hash::make('password123'),
        ]);

        $component = Livewire::test(LoginWidget::class)->set('data.email', $email)->set('data.password', 'password123');

        // The submit button disables during login and the idle content hides
        $component->assertSee('wire:loading.attr="disabled"', false)->assertSee('wire:loading.remove');

        // After calling authenticate, component should handle loading state
        $component->call('login');

        // Should complete successfully
        $component->assertHasNoErrors();
    });
});

describe('LoginWidget User Types Integration', function (): void {
    test('any user type can login via login widget', function (): void {
        // Using XotData pattern ensures compatibility with any user type
        $email = $this->generateUniqueEmail();
        $this->createTestUser([
            'email' => $email,
            'password' => Hash::make('password123'),
        ]);

        assertGuest();

        $response = Livewire::test(LoginWidget::class)
            ->set('data.email', $email)
            ->set('data.password', 'password123')
            ->call('login');

        $response->assertHasNoErrors();
        assertAuthenticated();

        // Verify authenticated user
        $authenticatedUser = Auth::user();
        expect($authenticatedUser)->not->toBeNull();
        expect($authenticatedUser?->email)->toBe($email);
    });

    test('component handles different user configurations', function (): void {
        // Test with various user attributes
        $email = $this->generateUniqueEmail();
        $this->createTestUser([
            'email' => $email,
            'password' => Hash::make('password123'),
            'name' => 'Test User',
        ]);

        $response = Livewire::test(LoginWidget::class)
            ->set('data.email', $email)
            ->set('data.password', 'password123')
            ->call('login');

        $response->assertHasNoErrors();
        assertAuthenticated();

        $authenticatedUser = Auth::user();
        expect($authenticatedUser?->name)->toBe('Test User');
    });
});

describe('LoginWidget Redirects', function (): void {
    test('component redirects after successful authentication', function (): void {
        $email = $this->generateUniqueEmail();
        $this->createTestUser([
            'email' => $email,
            'password' => Hash::make('password123'),
        ]);

        $response = Livewire::test(LoginWidget::class)
            ->set('data.email', $email)
            ->set('data.password', 'password123')
            ->call('login');

        $response->assertHasNoErrors();
        assertAuthenticated();

        // Component might trigger redirect via JavaScript/Alpine
        // This test ensures the authentication logic completes successfully
    });

    test('component handles intended redirect', function (): void {
        $email = $this->generateUniqueEmail();
        $this->createTestUser([
            'email' => $email,
            'password' => Hash::make('password123'),
        ]);

        // Set intended URL
        Session::put('url.intended', '/dashboard');

        $response = Livewire::test(LoginWidget::class)
            ->set('data.email', $email)
            ->set('data.password', 'password123')
            ->call('login');

        $response->assertHasNoErrors();
        assertAuthenticated();
    });
});

describe('LoginWidget Accessibility', function (): void {
    test('component associates labels with the login fields', function (): void {
        $component = Livewire::test(LoginWidget::class);

        // Component should render with accessibility attributes
        foreach (['email', 'password', 'remember'] as $field) {
            $component->assertSee('for="form.'.$field.'"', false)
                ->assertSee('id="form.'.$field.'"', false);
        }
    });

    test('component handles keyboard navigation', function (): void {
        $component = Livewire::test(LoginWidget::class);

        $component->assertSee('wire:submit="login"', false)->assertSee('type="submit"', false);
    });
});

test('the login form can be submitted from the keyboard', function (): void {
    Livewire::test(LoginWidget::class)
        ->assertSee('wire:submit.prevent="login"', false)
        ->assertSee('type="submit"', false);
});
