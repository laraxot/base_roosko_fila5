<?php

declare(strict_types=1);

namespace Modules\User\Tests\Feature\Filament\Widgets\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Modules\User\Filament\Resources\UserResource\Schemas\UserForm;
use Modules\User\Filament\Widgets\Auth\RegisterWidget;
use Modules\User\Models\User;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

beforeEach(function (): void {
    config(['auth.registration_enabled' => true]);
    /* @var TestCase $this */
    config(['activitylog.enabled' => false]);

    if (! Schema::connection('user')->hasTable('users')) {
        $this->markTestSkipped('users table missing on user connection (run migrations for testing)');
    }
});

describe('RegisterWidget FO', function (): void {
    test('register page loads with livewire widget', function (): void {
        $this->get('/it/auth/register')->assertSuccessful();

        Livewire::test(RegisterWidget::class)->assertSuccessful();
    });

    test('delegates form schema to UserForm via formClass', function (): void {
        $reflection = new \ReflectionClass(RegisterWidget::class);

        $formClass = $reflection->getMethod('formClass');
        $formClass->setAccessible(true);
        expect($formClass->invoke(null))->toBe(UserForm::class);

        $schemaMethod = $reflection->getMethod('schemaMethod');
        $schemaMethod->setAccessible(true);
        expect($schemaMethod->invoke(null))->toBe('getRegisterFormSchema');
    });

    test('can register user via submit', function (): void {
        /** @var TestCase $this */
        $email = 'pest-register-'.uniqid('', true).'@example.test';

        Livewire::test(RegisterWidget::class)
            ->fillForm([
                'first_name' => 'Mario',
                'last_name' => 'Rossi',
                'email' => $email,
                'password' => 'Password1!Secure',
                'password_confirmation' => 'Password1!Secure',
            ])
            ->call('submit')
            ->assertHasNoErrors();

        $this->assertAuthenticated();

        $this->assertDatabaseHasRow(User::class, ['email' => $email]);
    });

    test('blocks submission of a mounted form after registration is closed', function (): void {
        $email = 'closed-registration-'.uniqid('', true).'@example.test';
        $component = Livewire::test(RegisterWidget::class)
            ->fillForm([
                'first_name' => 'Mario',
                'last_name' => 'Rossi',
                'email' => $email,
                'password' => 'Password1!Secure',
                'password_confirmation' => 'Password1!Secure',
            ]);

        config(['auth.registration_enabled' => false]);

        $component->call('save')->assertStatus(404);

        expect(Auth::check())->toBeFalse()
            ->and(User::query()->where('email', $email)->exists())->toBeFalse();
    });

    test('rejects invalid email without creating user', function (): void {
        Livewire::test(RegisterWidget::class)
            ->fillForm([
                'first_name' => 'Mario',
                'last_name' => 'Rossi',
                'email' => 'not-an-email',
                'password' => 'Password1!Secure',
                'password_confirmation' => 'Password1!Secure',
            ])
            ->call('submit')
            ->assertHasErrors();

        expect(Auth::check())->toBeFalse();
    });

    test('save delegates to submit', function (): void {
        /** @var TestCase $this */
        $email = 'pest-save-'.uniqid('', true).'@example.test';

        Livewire::test(RegisterWidget::class)
            ->fillForm([
                'first_name' => 'Luigi',
                'last_name' => 'Verdi',
                'email' => $email,
                'password' => 'Password1!Secure',
                'password_confirmation' => 'Password1!Secure',
            ])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHasRow(User::class, ['email' => $email]);
    });
});
