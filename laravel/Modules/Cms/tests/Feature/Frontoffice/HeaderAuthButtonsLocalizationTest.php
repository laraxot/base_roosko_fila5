<?php

declare(strict_types=1);

use Modules\Cms\Tests\TestCase;

uses(TestCase::class);

beforeEach(function (): void {
    config(['auth.registration_enabled' => true]);
});

/*
 * Stessa homepage, due lingue: i pulsanti ospite cambiano parole e link. Le parole vengono dalle
 * chiavi del blocco header (TestCase::headerAuthLabels), non da frasi di un progetto specifico.
 */
it('renders localized auth labels and links on localized homepages', function (): void {
    $italian = TestCase::headerAuthLabels('it');

    cmsGet('/it')
        ->assertOk()
        ->assertSeeText($italian['login'])
        ->assertSeeText($italian['register'])
        ->assertSee('/it/auth/login', false)
        ->assertSee('/it/auth/register', false);

    $german = TestCase::headerAuthLabels('de');

    cmsGet('/de')
        ->assertOk()
        ->assertDontSeeText($italian['login'])
        ->assertSeeText($german['login'])
        ->assertSeeText($german['register'])
        ->assertSee('/de/auth/login', false)
        ->assertSee('/de/auth/register', false);
});
