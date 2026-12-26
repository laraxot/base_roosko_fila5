<?php

declare(strict_types=1);

namespace Modules\Cms\Tests\Feature\Auth;

use Modules\Cms\Tests\TestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertAuthenticatedAs;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

uses(TestCase::class);

test('guests cannot access logout confirmation', function (): void {
    get('/it/auth/logout')->assertRedirect();
    assertGuest();
});

test('viewing logout keeps the current session until a POST confirms it', function (): void {
    $user = cmsCreateTestUser();
    actingAs($user);

    get('/it/auth/logout')
        ->assertOk()
        ->assertSee('method="POST" action="'.route('logout').'"', false)
        ->assertSee('name="_token"', false);
    assertAuthenticatedAs($user);

    post(route('logout'), ['_token' => csrf_token()])->assertRedirect();
    assertGuest();
});
