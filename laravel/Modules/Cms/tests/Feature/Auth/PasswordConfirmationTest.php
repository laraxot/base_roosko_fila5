<?php

declare(strict_types=1);

namespace Modules\Cms\Tests\Feature\Auth;

use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Modules\Cms\Tests\TestCase;

use function Pest\Laravel\actingAs;

uses(TestCase::class);

test('confirm password screen can be rendered', function () {
    $user = cmsCreateTestUser(['password' => Hash::make('password')]);

    actingAs($user);
    $response = $this->get(route('password.confirm'));

    $response->assertStatus(200);
});

test('password can be confirmed', function () {
    $user = cmsCreateTestUser(['password' => Hash::make('password')]);

    actingAs($user);

    $response = Livewire::test(TestCase::themePasswordFragment('confirm'))->set('password', 'password')->call('confirm');

    $response->assertHasNoErrors();
    $response->assertRedirect(url(app()->getLocale()));
});

test('password is not confirmed with invalid password', function () {
    $user = cmsCreateTestUser(['password' => Hash::make('password')]);

    actingAs($user);

    $response = Livewire::test(TestCase::themePasswordFragment('confirm'))->set('password', 'wrong-password')->call('confirm');

    $response->assertHasErrors(['password']);
});
