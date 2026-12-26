<?php

declare(strict_types=1);

namespace Modules\Activity\Tests\Unit\Actions;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\Activity\Actions\Query\ScopeActivitiesToViewerAction;
use Modules\Activity\Models\Activity;
use Modules\User\Models\Tenant;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
use PHPUnit\Framework\Assert;
use Modules\Activity\Tests\TestCase;

uses(TestCase::class);

test('guests and invalid identifiers cannot access the audit log', function (): void {
    $scope = new ScopeActivitiesToViewerAction;
    $viewer = $this->createMock(UserContract::class);
    $viewer->method('getAuthIdentifier')->willReturn(' 0 ');
    $viewer->method('hasRole')->willReturn(false);
    foreach ([null, $viewer] as $user) {
        Assert::assertStringContainsString('1 = 0', $scope->execute(Activity::typedQuery(), $user)->toSql());
    }
});

test('only super admins bypass the activity ownership filter', function (): void {
    $viewer = $this->createMock(UserContract::class);
    $viewer->method('getAuthIdentifier')->willReturn('owner');
    $viewer->expects($this->once())->method('hasRole')->with('super-admin')->willReturn(true);
    $query = Activity::typedQuery();
    $sql = $query->toSql();
    Assert::assertSame($sql, (new ScopeActivitiesToViewerAction)->execute($query, $viewer)->toSql());
});

test('audit records remain restricted to the viewer and members of shared tenants', function (): void {
    $member = $this->createMock(UserContract::class);
    $member->method('getAuthIdentifier')->willReturn('peer');
    $tenant = (new Tenant)->setRelation('users', [$member]);
    $relation = \Mockery::mock(BelongsToMany::class);
    mockeryExpect($relation->shouldReceive('with'))->with('users')->andReturnSelf();
    mockeryExpect($relation->shouldReceive('get'))->andReturn(new Collection([$tenant]));
    $viewer = $this->createMock(UserContract::class);
    $viewer->method('getAuthIdentifier')->willReturn('owner');
    $viewer->method('hasRole')->willReturn(false);
    $viewer->method('tenants')->willReturn($relation);
    $query = (new ScopeActivitiesToViewerAction)->execute(Activity::typedQuery(), $viewer);
    Assert::assertStringContainsString('causer_type', $query->toSql());
    Assert::assertSame([XotData::make()->getUserClass(), 'owner', 'peer', 'owner', 'peer'], $query->getBindings());
});
