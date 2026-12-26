<?php

declare(strict_types=1);

namespace Modules\Cms\Tests\Feature\Auth;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Passwords\PasswordBroker;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;
use Modules\Cms\Tests\TestCase;
use Modules\User\Models\BaseUser;
use PHPUnit\Framework\Assert;

use function Pest\Laravel\get;

uses(TestCase::class);

function requestCmsPasswordReset(): BaseUser
{
    Notification::fake();
    $account = cmsCreateTestUser();
    $broker = Password::broker();
    Assert::assertInstanceOf(PasswordBroker::class, $broker);
    $user = $broker->getUser(['email' => $account->email]);
    Assert::assertInstanceOf(BaseUser::class, $user);
    Assert::assertSame($account->getAuthIdentifier(), $user->getAuthIdentifier());

    Livewire::test(TestCase::themePasswordFragment('reset'))->set('email', $user->email)->call('sendResetPasswordLink')->assertHasNoErrors();

    return $user;
}

test('forgot password screen can be rendered', function (): void {
    // Il percorso viene dalla route nominata: '/forgot-password' era quello dello starter kit, qui non esiste.
    $response = get(route('password.request'));

    $response->assertStatus(200);
});

test('users can request a password reset link', function (): void {
    $user = requestCmsPasswordReset();

    Notification::assertSentTo($user, ResetPassword::class);
});

test('password reset page can be rendered from a notification', function (): void {
    $user = requestCmsPasswordReset();

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification): bool {
        $response = get(route('password.reset', ['token' => $notification->token]));
        $response->assertStatus(200);

        return true;
    });
});

test('users can reset their password', function (): void {
    $user = requestCmsPasswordReset();

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user): bool {
        $response = Livewire::test(TestCase::themePasswordFragment('token'), ['token' => $notification->token])
            ->set('email', $user->email)
            ->set('password', 'password')
            ->set('passwordConfirmation', 'password')
            ->call('resetPassword');

        $response->assertHasNoErrors();
        $response->assertRedirect(url(app()->getLocale()));

        return true;
    });
});
