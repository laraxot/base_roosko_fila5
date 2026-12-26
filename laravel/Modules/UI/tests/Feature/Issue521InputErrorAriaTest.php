<?php

declare(strict_types=1);

namespace Modules\UI\Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Modules\UI\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * #521 (WCAG 2.1 AA 3.3.1, 1.3.1): il messaggio d'errore dei componenti input condivisi
 * e' legato al controllo con aria-describedby, e il controllo e' marcato aria-invalid.
 * Dati sintetici.
 *
 * @see Modules/Quaeris/docs/gara/m13-521-markup-errori-accessibili.md
 */

/** @param  array<string, list<string>>  $messages */
function issue521ShareErrors(array $messages): void
{
    view()->share('errors', (new ViewErrorBag)->put('default', new MessageBag($messages)));
}

it('#521 x-ui.input con errore: aria-invalid, aria-describedby e id sul messaggio', function (): void {
    issue521ShareErrors(['email' => ['Indirizzo sintetico non valido']]);

    $html = Blade::render('<x-ui.input id="email" name="email" wire:model="email" label="Email" type="email" />');

    Assert::assertStringContainsString('aria-invalid="true"', $html);
    Assert::assertStringContainsString('aria-describedby="email-error"', $html);
    Assert::assertMatchesRegularExpression('/<p[^>]*id="email-error"[^>]*>\s*Indirizzo sintetico non valido\s*<\/p>/', $html);
});

it('#521 x-ui.input senza errore: nessun attributo aria e nessun messaggio', function (): void {
    issue521ShareErrors([]);

    $html = Blade::render('<x-ui.input id="email" name="email" wire:model="email" label="Email" type="email" />');

    Assert::assertStringNotContainsString('aria-invalid', $html);
    Assert::assertStringNotContainsString('aria-describedby', $html);
    Assert::assertStringNotContainsString('email-error', $html);
});

it('#521 x-std.input con errore: messaggio referenziato dal controllo', function (): void {
    issue521ShareErrors(['cap' => ['CAP sintetico non valido']]);

    $html = Blade::render('<x-std.input name="cap" label="CAP" />');

    Assert::assertStringContainsString('aria-invalid="true"', $html);
    Assert::assertStringContainsString('aria-describedby="cap_input-error"', $html);
    Assert::assertMatchesRegularExpression('/<div[^>]*id="cap_input-error"[^>]*>\s*CAP sintetico non valido\s*<\/div>/', $html);
});

it('#521 x-std.input senza errore: nessun attributo aria', function (): void {
    issue521ShareErrors([]);

    $html = Blade::render('<x-std.input name="cap" label="CAP" />');

    Assert::assertStringNotContainsString('aria-invalid', $html);
    Assert::assertStringNotContainsString('cap_input-error', $html);
});
