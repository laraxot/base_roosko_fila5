<?php

declare(strict_types=1);

namespace Modules\Cms\Tests\Feature\Auth;

use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Modules\Cms\Tests\TestCase;
use Modules\User\Actions\Auth\GetPostLoginUrlAction;
use Modules\User\Filament\Widgets\Auth\LoginWidget;

use function Pest\Laravel\assertAuthenticated;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\get;

uses(TestCase::class);

test('logging in authenticates the requested user and redirects subsequent login visits', function (): void {
    $email = cmsGenerateUniqueEmail();
    $user = cmsCreateTestUser(['email' => $email, 'password' => Hash::make('password123')]);
    assertGuest();

    Livewire::test(LoginWidget::class)
        ->set('data.email', $email)
        ->set('data.password', 'password123')
        ->call('login')
        ->assertHasNoErrors();

    assertAuthenticated();
    expect(auth()->id())->toBe($user->getAuthIdentifier())
        ->and(auth()->user()?->getAuthIdentifierName())->toBe($user->getAuthIdentifierName());
    get('/it/auth/login')->assertRedirect(app(GetPostLoginUrlAction::class)->execute());
});
