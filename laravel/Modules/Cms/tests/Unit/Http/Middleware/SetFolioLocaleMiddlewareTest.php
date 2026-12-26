<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Modules\Cms\Http\Middleware\SetFolioLocale;
use Modules\Cms\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('the locale in the url wins over the saved user language', function (): void {
    // /en/… deve mostrare la pagina inglese anche a chi ha salvato un'altra lingua:
    // altrimenti contenuto e link non corrisponderebbero all'indirizzo.
    LaravelLocalization::shouldReceive('getSupportedLanguagesKeys')->andReturn(['it', 'en', 'fr']);
    LaravelLocalization::shouldReceive('setLocale')->once()->with('en');

    $request = Request::create('/en/some-page', 'GET');
    $request->setUserResolver(fn (): object => (object) ['lang' => 'fr']);

    $response = (new SetFolioLocale)->handle($request, fn (Request $req) => response('ok'));

    Assert::assertSame(200, $response->getStatusCode());
    Assert::assertSame('en', app()->getLocale());
});

test('it uses the saved user language when the url has no locale', function (): void {
    LaravelLocalization::shouldReceive('getSupportedLanguagesKeys')->andReturn(['it', 'en', 'fr']);
    LaravelLocalization::shouldReceive('setLocale')->once()->with('fr');

    $request = Request::create('/blog/post-1', 'GET');
    $request->setUserResolver(fn (): object => (object) ['lang' => 'fr']);

    $response = (new SetFolioLocale)->handle($request, fn (Request $req) => response('ok'));

    Assert::assertSame(200, $response->getStatusCode());
    Assert::assertSame('fr', app()->getLocale());
});

test('it ignores a saved user language that is not supported', function (): void {
    config()->set('app.locale', 'it');
    LaravelLocalization::shouldReceive('getSupportedLanguagesKeys')->andReturn(['it', 'en']);
    LaravelLocalization::shouldReceive('setLocale')->once()->with('it');

    $request = Request::create('/blog/post-1', 'GET');
    $request->setUserResolver(fn (): object => (object) ['lang' => 'xx']);

    (new SetFolioLocale)->handle($request, fn (Request $req) => response('ok'));

    Assert::assertSame('it', app()->getLocale());
});

test('it uses first url segment when locale is supported', function (): void {
    LaravelLocalization::shouldReceive('getSupportedLanguagesKeys')
        ->once()
        ->andReturn(['it', 'en', 'de', 'fr']);
    LaravelLocalization::shouldReceive('setLocale')
        ->once()
        ->with('de');

    $request = Request::create('/de/some-page', 'GET');
    $request->setUserResolver(fn () => null);

    $middleware = new SetFolioLocale();
    $response = $middleware->handle($request, fn (Request $req) => response('ok'));

    Assert::assertSame(200, $response->getStatusCode());

    Assert::assertSame('de', app()->getLocale());
});

test('it falls back to default app locale when url segment is not supported', function (): void {
    config()->set('app.locale', 'it');

    LaravelLocalization::shouldReceive('getSupportedLanguagesKeys')
        ->once()
        ->andReturn(['it', 'en', 'fr']);
    LaravelLocalization::shouldReceive('setLocale')
        ->once()
        ->with('it');

    $request = Request::create('/blog/post-1', 'GET');
    $request->setUserResolver(fn () => null);

    $middleware = new SetFolioLocale();
    $response = $middleware->handle($request, fn (Request $req) => response('ok'));

    Assert::assertSame(200, $response->getStatusCode());

    Assert::assertSame('it', app()->getLocale());
});
