<?php

declare(strict_types=1);

use Modules\User\Models\User;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

/*
 * Pagine del front office di Fixcity (area personale, eventi, servizi): in un progetto che non le ha
 * i test si saltano con il motivo (skipUnlessFrontOfficePage), invece di fallire.
 */
it('serves authenticated area personale pages', function (string $path): void {
    skipUnlessFrontOfficePage('area-personale');
    $user = User::query()->firstOrFail();
    $this->actingAs($user)->get('/it'.$path)->assertOk();
})->with([
    '/area-personale/pratiche',
    '/area-personale/servizi',
    '/area-personale/seguite',
    '/area-personale/notifiche',
    '/area-personale/impostazioni',
]);

it('redirects authenticated area personale root to a canonical child page', function (): void {
    skipUnlessFrontOfficePage('area-personale');
    $user = User::query()->firstOrFail();
    $response = $this->actingAs($user)->get('/it/area-personale');
    $response->assertRedirect();
    expect($response->headers->get('Location'))->toContain('/it/area-personale/');
});

it('serves public detail pages for authenticated user', function (string $path): void {
    skipUnlessFrontOfficePage(ltrim($path, '/'));
    $user = User::query()->firstOrFail();
    $this->actingAs($user)->get('/it'.$path)->assertOk();
})->with([
    '/events',
    '/blog',
    '/services',
]);
