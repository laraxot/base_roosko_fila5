<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Modules\Cms\Models\Page;
use Modules\Cms\Tests\TestCase;
use Modules\Tenant\Actions\Config\GetTenantFilePathAction;
use PHPUnit\Framework\Assert;

use function Safe\json_decode;

uses(TestCase::class);

/*
 * DCP-283 (C-03): un campo `middleware` dichiarato ma illeggibile non deve rendere pubblica la pagina.
 * Prima: una stringa diventava null (cast array) e `array_filter(is_string)` toglieva le voci non stringa.
 */

function dcp283PageWithRawMiddleware(?string $raw): Page
{
    return (new Page)->setRawAttributes(['middleware' => $raw]);
}

test('un campo assente o null e una pagina pubblica', function (): void {
    Assert::assertSame([], dcp283PageWithRawMiddleware(null)->declaredMiddleware());
    Assert::assertSame([], dcp283PageWithRawMiddleware('[]')->declaredMiddleware());
});

test('una lista di stringhe viene restituita cosi com e', function (): void {
    Assert::assertSame(['auth', 'throttle:10,1'], dcp283PageWithRawMiddleware('["auth","throttle:10,1"]')->declaredMiddleware());
});

test('un middleware dichiarato ma illeggibile lancia invece di rendere pubblica la pagina', function (string $raw): void {
    expect(fn () => dcp283PageWithRawMiddleware($raw)->declaredMiddleware())
        ->toThrow(UnexpectedValueException::class);
})->with([
    'stringa al posto della lista' => ['auth'],
    'oggetto in lista' => ['[{"a":1}]'],
    'numero in lista' => ['["auth",5]'],
    'stringa vuota in lista' => ['[""]'],
    'oggetto con chiavi' => ['{"x":"auth"}'],
    'null in lista' => ['["auth",null]'],
]);

test('le pagine reali conservano i loro middleware', function (): void {
    // Le pagine protette si leggono dal JSON del tenant corrente (prima: slug di Fixcity scritti a mano).
    $dir = app(GetTenantFilePathAction::class)->execute('database/content/pages');
    $declared = [];
    foreach (File::files($dir) as $file) {
        $page = $file->getExtension() === 'json' ? json_decode(File::get($file->getPathname()), true) : null;
        $slug = data_get($page, 'slug');
        $middleware = data_get($page, 'middleware');
        if (is_string($slug) && is_array($middleware) && $middleware !== []) {
            $declared[$slug] = $middleware;
        }
    }

    Assert::assertNotEmpty($declared, 'Il tenant non ha pagine con middleware: il test non verificherebbe nulla.');
    foreach ($declared as $slug => $middleware) {
        Assert::assertSame($middleware, Page::getMiddlewareBySlug($slug), $slug);
    }
    Assert::assertSame([], Page::getMiddlewareBySlug('dcp283-slug-che-non-esiste'));
});
