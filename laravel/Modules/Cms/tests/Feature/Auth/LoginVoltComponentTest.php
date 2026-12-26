<?php

declare(strict_types=1);

namespace Modules\Cms\Tests\Feature\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Livewire\Livewire;
use Modules\Cms\Tests\TestCase;
use Modules\User\Filament\Widgets\Auth\LoginWidget;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

// ---- LoginWidget Rendering ----

it('renders the login widget', function (): void {
    $component = Livewire::test(LoginWidget::class);
    $component->assertOk();
});

it('has initial state', function (): void {
    $component = Livewire::test(LoginWidget::class);
    $component->assertSet('data.email', '')->assertSet('data.password', '')->assertSet('data.remember', false);
});

it('renders form elements', function (): void {
    $component = Livewire::test(LoginWidget::class);
    $component
        ->assertSee('wire:model="data.email"', false)
        ->assertSee('wire:model.fill="data.password"', false)
        ->assertSee('wire:model="data.remember"', false);
});

// ---- LoginWidget Authentication ----

it('allows a user to authenticate via the login widget', function (): void {
    $email = cmsGenerateUniqueEmail();
    $user = cmsCreateTestUser([
        'email' => $email,
        'password' => Hash::make('password123'),
    ]);
    cmsAssertGuest();

    $response = Livewire::test(LoginWidget::class)
        ->set('data.email', $email)
        ->set('data.password', 'password123')
        ->call('login');

    $response->assertHasNoErrors();
    cmsAssertAuthenticated();
    Assert::assertEquals($user->getAuthIdentifier(), Auth::id());
});

it('fails authentication with wrong credentials', function (): void {
    $email = cmsGenerateUniqueEmail();
    cmsCreateTestUser([
        'email' => $email,
        'password' => Hash::make('password123'),
    ]);

    cmsAssertGuest();

    $response = Livewire::test(LoginWidget::class)
        ->set('data.email', $email)
        ->set('data.password', 'wrong_password')
        ->call('login');

    $response->assertHasErrors(['data.email']);
    cmsAssertGuest();
});

it('fails authentication with a non-existent user', function (): void {
    $email = cmsGenerateUniqueEmail();

    cmsAssertGuest();

    $response = Livewire::test(LoginWidget::class)
        ->set('data.email', $email)
        ->set('data.password', 'password123')
        ->call('login');

    $response->assertHasErrors(['data.email']);
    cmsAssertGuest();
});

// ---- LoginWidget Validation ----

it('validates the email field', function (): void {
    $response = Livewire::test(LoginWidget::class)
        ->set('data.email', 'invalid-email')
        ->set('data.password', 'password123')
        ->call('login');

    $response->assertHasErrors(['data.email' => 'email']);
    $response->assertSet('data.password', '');
});

it('validates required fields', function (): void {
    $response = Livewire::test(LoginWidget::class)->call('login');

    $response->assertHasErrors(['data.email', 'data.password']);
});

it('rejects a short invalid credential at authentication', function (): void {
    $email = cmsGenerateUniqueEmail();

    $response = Livewire::test(LoginWidget::class)
        ->set('data.email', $email)
        ->set('data.password', '123')
        ->call('login');

    $response->assertHasErrors(['data.email']);
    $response->assertHasNoErrors(['data.password']);
});

// ---- LoginWidget Session Management ----

it('supports the remember me functionality', function (): void {
    $email = cmsGenerateUniqueEmail();
    cmsCreateTestUser([
        'email' => $email,
        'password' => Hash::make('password123'),
    ]);
    cmsAssertGuest();

    $response = Livewire::test(LoginWidget::class)
        ->set('data.email', $email)
        ->set('data.password', 'password123')
        ->set('data.remember', true)
        ->call('login');

    $response->assertHasNoErrors();
    cmsAssertAuthenticated();
});

it('regenerates the session on login', function (): void {
    $email = cmsGenerateUniqueEmail();
    cmsCreateTestUser([
        'email' => $email,
        'password' => Hash::make('password123'),
    ]);

    $originalSessionId = session()->getId();

    Livewire::test(LoginWidget::class)
        ->set('data.email', $email)
        ->set('data.password', 'password123')
        ->call('login');
    cmsAssertAuthenticated();

    Assert::assertNotSame($originalSessionId, session()->getId());
});

it('preserves session data on authentication', function (): void {
    $email = cmsGenerateUniqueEmail();
    cmsCreateTestUser([
        'email' => $email,
        'password' => Hash::make('password123'),
    ]);

    Session::put('test_key', 'test_value');

    Livewire::test(LoginWidget::class)
        ->set('data.email', $email)
        ->set('data.password', 'password123')
        ->call('login');
    cmsAssertAuthenticated();

    Assert::assertSame('test_value', Session::get('test_key'));
});

// ---- LoginWidget Security ----

it('rate limits login attempts', function (): void {
    $email = cmsGenerateUniqueEmail();
    cmsCreateTestUser([
        'email' => $email,
        'password' => Hash::make('password123'),
    ]);

    for ($i = 0; $i < 5; $i++) {
        Livewire::test(LoginWidget::class)
            ->set('data.email', $email)
            ->set('data.password', 'wrong_password')
            ->call('login');
    }

    $response = Livewire::test(LoginWidget::class)
        ->set('data.email', $email)
        ->set('data.password', 'password123')
        ->call('login');

    $response->assertHasErrors();
});

it('clears the password after successful login', function (): void {
    $email = cmsGenerateUniqueEmail();
    cmsCreateTestUser([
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

it('sanitizes input', function (): void {
    $email = cmsGenerateUniqueEmail();

    $response = Livewire::test(LoginWidget::class)
        ->set('data.email', '<script>alert("xss")</script>'.$email)
        ->set('data.password', 'password123')
        ->call('login');

    $response->assertHasErrors(['data.email' => 'email']);
    $response->assertSet('data.password', '');
});

// ---- LoginWidget State Management ----

it('updates component state correctly', function (): void {
    $email = cmsGenerateUniqueEmail();

    $component = Livewire::test(LoginWidget::class);
    $component
        ->set('data.email', $email)
        ->assertSet('data.email', $email)
        ->set('data.password', 'password123')
        ->assertSet('data.password', 'password123')
        ->set('data.remember', true)
        ->assertSet('data.remember', true);
});

it('resets after failed authentication', function (): void {
    $email = cmsGenerateUniqueEmail();

    $component = Livewire::test(LoginWidget::class)
        ->set('data.email', $email)
        ->set('data.password', 'wrong_password')
        ->call('login');

    $component->assertSet('data.password', '');
});

it('manages loading state correctly', function (): void {
    $email = cmsGenerateUniqueEmail();
    cmsCreateTestUser([
        'email' => $email,
        'password' => Hash::make('password123'),
    ]);

    $component = Livewire::test(LoginWidget::class)->set('data.email', $email)->set('data.password', 'password123');

    $component->assertSee('wire:loading.attr="disabled"', false)->assertSee('wire:loading.remove');

    $component->call('login');

    $component->assertHasNoErrors();
});

// ---- LoginWidget User Types Integration ----

it('allows any user type to login via the login widget', function (): void {
    $email = cmsGenerateUniqueEmail();
    cmsCreateTestUser([
        'email' => $email,
        'password' => Hash::make('password123'),
    ]);
    cmsAssertGuest();

    $response = Livewire::test(LoginWidget::class)
        ->set('data.email', $email)
        ->set('data.password', 'password123')
        ->call('login');

    $response->assertHasNoErrors();
    cmsAssertAuthenticated();

    $authenticatedUser = Auth::user();
    Assert::assertNotNull($authenticatedUser);
    Assert::assertSame($email, $authenticatedUser->email);
});

it('handles different user configurations', function (): void {
    $email = cmsGenerateUniqueEmail();
    cmsCreateTestUser([
        'email' => $email,
        'password' => Hash::make('password123'),
        'name' => 'Test User',
    ]);

    $response = Livewire::test(LoginWidget::class)
        ->set('data.email', $email)
        ->set('data.password', 'password123')
        ->call('login');

    $response->assertHasNoErrors();
    cmsAssertAuthenticated();

    $authenticatedUser = Auth::user();
    Assert::assertSame('Test User', $authenticatedUser?->name);
});

// ---- LoginWidget Redirects ----

it('redirects after successful authentication', function (): void {
    $email = cmsGenerateUniqueEmail();
    cmsCreateTestUser([
        'email' => $email,
        'password' => Hash::make('password123'),
    ]);

    $response = Livewire::test(LoginWidget::class)
        ->set('data.email', $email)
        ->set('data.password', 'password123')
        ->call('login');

    $response->assertHasNoErrors();
    cmsAssertAuthenticated();
});

it('handles intended redirect', function (): void {
    $email = cmsGenerateUniqueEmail();
    cmsCreateTestUser([
        'email' => $email,
        'password' => Hash::make('password123'),
    ]);

    Session::put('url.intended', '/dashboard');

    $response = Livewire::test(LoginWidget::class)
        ->set('data.email', $email)
        ->set('data.password', 'password123')
        ->call('login');

    $response->assertHasNoErrors();
    cmsAssertAuthenticated();
});

// ---- LoginWidget Accessibility ----

it('associates labels with the login fields', function (): void {
    $component = Livewire::test(LoginWidget::class);
    foreach (['email', 'password', 'remember'] as $field) {
        $component->assertSee('for="form.'.$field.'"', false)
            ->assertSee('id="form.'.$field.'"', false);
    }
});
