<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Support;

use Illuminate\Http\Request;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Assert;
use ReflectionProperty;

final class CurrentRouteFixture
{
    /**
     * Rende "corrente" la rotta registrata dal test per quell'indirizzo, come farebbe il router. Una richiesta HTTP vera
     * non ci arriva: le rotte aggiunte durante il test stanno dopo il "prendi tutto" di Folio, che risponde per primo
     * (e il middleware della lingua rimanda con 302 ogni indirizzo senza prefisso).
     */
    public static function bind(string $uri): void
    {
        $request = Request::create($uri);
        $route = null;
        foreach (Route::getRoutes()->getRoutes() as $candidate) {
            if (str_starts_with($candidate->uri(), 'xot-') && $candidate->matches($request)) {
                $route = $candidate;
                break;
            }
        }
        Assert::assertInstanceOf(RoutingRoute::class, $route);
        $route->bind($request);
        $request->setRouteResolver(static fn () => $route);

        $router = app('router');
        (new ReflectionProperty($router, 'current'))->setValue($router, $route);
        (new ReflectionProperty($router, 'currentRequest'))->setValue($router, $request);
        app()->instance('request', $request);
    }
}
