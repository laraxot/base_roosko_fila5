<?php

declare(strict_types=1);

namespace Modules\User\Tests\Unit\Views;

use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;
use function Safe\preg_match_all;

uses(TestCase::class);

/*
 * #521 (WCAG 2.1 AA 3.3.1, 1.3.1): nelle viste di autenticazione ogni messaggio
 * @error('campo') ha id="campo-error" e il controllo id="campo" lo referenzia con
 * aria-describedby, marcandosi aria-invalid solo in presenza dell'errore.
 * Guardia statica sul sorgente: non rende le viste.
 *
 * @see Modules/Quaeris/docs/gara/m13-521-markup-errori-accessibili.md
 */

const ISSUE521_AUTH_VIEWS = [
    'pages/auth/login.blade.php',
    'livewire/auth/login-widget.blade.php',
    'livewire/auth/register.blade.php',
    'livewire/auth/passwords/email.blade.php',
    'livewire/auth/passwords/confirm.blade.php',
    'livewire/auth/passwords/reset.blade.php',
];

it('#521 ogni errore di campo e\' legato al controllo', function (string $relative): void {
    $source = file_get_contents(dirname(__DIR__, 3).'/resources/views/'.$relative);

    preg_match_all("/@error\\('([A-Za-z0-9_]+)'\\)\\s*\\n\\s*<p /", $source, $matches);
    $fields = array_values(array_unique($matches[1]));

    Assert::assertNotSame([], $fields, $relative.': nessun messaggio di errore di campo trovato');

    foreach ($fields as $field) {
        Assert::assertMatchesRegularExpression(
            "/@error\\('".$field."'\\)\\s*\\n\\s*<p id=\"".$field.'-error"/',
            $source,
            $relative.': il messaggio di '.$field.' non ha id="'.$field.'-error"'
        );
        Assert::assertMatchesRegularExpression(
            '/<input\\b[^>]*\\bid="'.$field."\"[^>]*@error\\('".$field."'\\) aria-invalid=\"true\" aria-describedby=\"".$field.'-error" @enderror/',
            $source,
            $relative.': il controllo '.$field.' non referenzia il messaggio'
        );
    }
})->with(ISSUE521_AUTH_VIEWS);
