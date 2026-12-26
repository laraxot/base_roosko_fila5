<?php

declare(strict_types=1);

use Illuminate\Contracts\Auth\Authenticatable;
use Mockery\MockInterface;
use Modules\Activity\Actions\Log\AuthorizeLogAccessAction;
use Modules\Activity\Tests\TestCase;
use Modules\Xot\Contracts\UserContract;
use Webmozart\Assert\Assert;

uses(TestCase::class);

function mockD12LogUser(bool $isSuperAdmin, bool $hasPermission = false): UserContract&Authenticatable
{
    /** @var MockInterface&UserContract&Authenticatable $user */
    $user = Mockery::mock(UserContract::class, Authenticatable::class);
    $user->shouldReceive('hasRole')->with('super-admin')->andReturn($isSuperAdmin);
    $user->shouldReceive('hasPermissionTo')->with('log.viewAny')->andReturn($hasPermission);

    return $user;
}

afterEach(function (): void {
    Mockery::close();
});

/*
 * Decisione D12 (#49): i log contengono contatti di tutti i gestori.
 * Default super-admin nominativo; delega a log.viewAny solo con modo
 * esplicito in configurazione. Valore ignoto = default stretto.
 */
it('d12 #49: di default il solo permesso log.viewAny non basta', function (): void {
    config(['activity.log_viewer.access' => 'super_admin_only']);

    expect((new AuthorizeLogAccessAction)->execute(mockD12LogUser(false, true)))->toBeFalse()
        ->and((new AuthorizeLogAccessAction)->execute(mockD12LogUser(true)))->toBeTrue();
});

it('d12 #49: modo permission esplicito delega a log.viewAny, refuso resta stretto', function (): void {
    config(['activity.log_viewer.access' => 'super_admin_or_permission']);
    expect((new AuthorizeLogAccessAction)->execute(mockD12LogUser(false, true)))->toBeTrue();

    config(['activity.log_viewer.access' => 'tutti']);
    expect((new AuthorizeLogAccessAction)->execute(mockD12LogUser(false, true)))->toBeFalse();
});

it('d12 #49: il default spedito e super_admin_only', function (): void {
    $module = require dirname(__DIR__, 4).'/config/config.php';
    Assert::isArray($module);
    Assert::isArray($module['log_viewer'] ?? null);

    expect($module['log_viewer']['access'] ?? null)->toBe('super_admin_only');
});
