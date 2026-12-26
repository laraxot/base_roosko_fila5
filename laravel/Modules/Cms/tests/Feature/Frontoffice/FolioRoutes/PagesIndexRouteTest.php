<?php

declare(strict_types=1);
use Modules\Cms\Tests\TestCase;

uses(TestCase::class);

it('GET /it/pages acceptable', function (): void {
    TestCase::skipUnlessFrontPageExists('pages');
    $res = $this->get('/it/pages');
    expect($res->getStatusCode())->toBeIn([200, 204, 301, 302, 303, 307, 308]);
});
