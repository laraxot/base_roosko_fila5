<?php

declare(strict_types=1);

namespace Modules\User\Tests\Unit\Actions\Auth;

use Illuminate\Support\Facades\Route;
use Modules\User\Actions\Auth\GetLoginUrlAction;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\parse_url;

uses(TestCase::class)->group('no-user-db');

it('returns the login page that the application actually serves', function (): void {
    app()->setLocale('it');

    $url = app(GetLoginUrlAction::class)->execute();
    $path = parse_url($url, PHP_URL_PATH);
    Assert::assertIsString($path);

    if (Route::has('login')) {
        Assert::assertSame('/it/auth/login', $path);

        return;
    }

    Assert::assertSame('/admin/login', $path);
});
