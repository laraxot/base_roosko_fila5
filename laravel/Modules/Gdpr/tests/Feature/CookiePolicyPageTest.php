<?php

declare(strict_types=1);

use Modules\Gdpr\Actions\Cookie\GetCookieInventoryAction;
use Modules\Gdpr\Tests\TestCase;

uses(TestCase::class);

/*
 * Il banner dei cookie rimanda a `/{lingua}/cookie-policy`: la pagina non esisteva e il link era un 404 (#1297).
 */
test('the cookie policy lists every cookie of the real inventory', function (): void {
    $response = $this->withoutVite()->get('/it/cookie-policy')->assertOk();

    foreach (app(GetCookieInventoryAction::class)->execute()->cookies as $cookie) {
        $response->assertSee($cookie->name);
    }
});
