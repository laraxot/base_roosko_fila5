<?php

declare(strict_types=1);

use Modules\Cms\Tests\TestCase;

uses(TestCase::class);

beforeEach(function (): void {
    config(['auth.registration_enabled' => true]);
});

/*
 * L'header di un ospite mostra "accedi" e "registrati" nella lingua dell'URL, con link localizzati.
 * Le parole attese vengono dalle chiavi usate dal blocco header (TestCase::headerAuthLabels), che
 * fallisce anche se la lingua ricade sull'italiano: e' proprio il difetto che il test deve vedere.
 */
dataset('non-italian locales', ['en', 'de']);

it('localizes guest auth labels in the header', function (string $locale): void {
    $labels = TestCase::headerAuthLabels($locale);
    $italian = TestCase::headerAuthLabels('it');

    cmsGet('/'.$locale)
        ->assertOk()
        ->assertSee('lang="'.$locale.'"', false)
        ->assertSeeText($labels['login'])
        ->assertSeeText($labels['register'])
        ->assertDontSeeText($italian['login'])
        ->assertSee('/'.$locale.'/auth/login', false)
        ->assertSee('/'.$locale.'/auth/register', false);
})->with('non-italian locales');
