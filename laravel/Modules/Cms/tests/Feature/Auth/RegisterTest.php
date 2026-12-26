<?php

declare(strict_types=1);

namespace Modules\Cms\Tests\Feature\Auth;

use Modules\Cms\Tests\TestCase;
use Modules\User\Actions\Auth\GetPostLoginUrlAction;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

uses(TestCase::class);

beforeEach(function (): void {
    config(['auth.registration_enabled' => true]);
});

// Helper (createTestUser, generateUniqueEmail, getUserClass) su Modules\Cms\Tests\TestCase, legato da uses() qui sopra.
// Use $this->createTestUser()

describe('Register Page', function (): void {
    test('register page renders for guest', function (): void {
        $locale = app()->getLocale();
        $response = get('/'.$locale.'/auth/register');
        $response->assertStatus(200);
    });

    test('authenticated user is redirected away from register page', function (): void {
        $user = $this->createTestUser();
        actingAs($user);
        $locale = app()->getLocale();
        $response = get('/'.$locale.'/auth/register');
        // Chi e' gia' entrato va alla pagina d'arrivo del sito (auth.post_login_path), come dal login.
        $response->assertRedirect(app(GetPostLoginUrlAction::class)->execute());
    });
});
