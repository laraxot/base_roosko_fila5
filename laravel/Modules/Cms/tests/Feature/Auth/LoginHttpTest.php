<?php

declare(strict_types=1);

namespace Modules\Cms\Tests\Feature\Auth;

use Modules\Cms\Tests\TestCase;
use Modules\User\Actions\Auth\GetPostLoginUrlAction;
use Modules\User\Filament\Widgets\Auth\LoginWidget;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

uses(TestCase::class);

test('the localized login page renders the login widget and recovery link', function (string $locale): void {
    app()->setLocale($locale);

    get('/'.$locale.'/auth/login')
        ->assertOk()
        ->assertSee('wire:name="'.LoginWidget::class.'"', false)
        ->assertSee(__('pub_theme::auth.login.forgot_password'))
        ->assertSee(route('password.request'), false);
})->with(['it', 'en']);

test('an authenticated visitor goes to the configured landing page', function (): void {
    actingAs(cmsCreateTestUser());

    get('/it/auth/login')->assertRedirect(app(GetPostLoginUrlAction::class)->execute());
});
