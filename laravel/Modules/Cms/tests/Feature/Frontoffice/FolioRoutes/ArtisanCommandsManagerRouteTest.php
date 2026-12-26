<?php

declare(strict_types=1);
use Modules\Cms\Tests\TestCase;

uses(TestCase::class);

it('GET /it/artisan-commands-manager returns acceptable status', function (): void {
    TestCase::skipUnlessFrontPageExists('artisan-commands-manager');
    $res = $this->get('/it/artisan-commands-manager');
    $status = $res->getStatusCode();
    expect($status)->toBeIn([200, 204, 301, 302, 303, 307, 308, 401, 403]);
});
