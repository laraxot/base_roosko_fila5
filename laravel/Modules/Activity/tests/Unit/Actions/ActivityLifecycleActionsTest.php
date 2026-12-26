<?php

declare(strict_types=1);

namespace Modules\Activity\Tests\Unit\Actions;

use Modules\Activity\Actions\LogModelCreatedAction;
use Modules\Activity\Actions\LogModelDeletedAction;
use Modules\Activity\Actions\LogModelUpdatedAction;
use Modules\Activity\Actions\LogUserLogoutAction;
use Modules\Activity\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

describe('Activity Lifecycle Actions', function () {
    test('can log model creation via LogModelCreatedAction', function () {
        $user = activityCreateUser(['name' => 'New User']);
        $action = new LogModelCreatedAction;
        $activity = $action->execute($user);

        Assert::assertSame('created', $activity->log_name);
        Assert::assertSame($user->id, $activity->subject_id);
        Assert::assertStringContainsString((string) 'User created', (string) $activity->description);
        Assert::assertNotEmpty(data_get($activity->properties, 'attributes.name'));
    });

    test('can log model update via LogModelUpdatedAction', function () {
        $user = activityCreateUser(['name' => 'Old Name']);
        $user->name = 'New Name';
        // Note: in memory changes only for this test, as LogModelUpdatedAction uses getChanges()
        $user->syncChanges();

        $action = new LogModelUpdatedAction;
        $activity = $action->execute($user);

        Assert::assertSame('updated', $activity->log_name);
        Assert::assertSame($user->id, $activity->subject_id);
        Assert::assertStringContainsString((string) 'User updated', (string) $activity->description);
    });

    test('can log model deletion via LogModelDeletedAction', function () {
        $user = activityCreateUser();
        $action = new LogModelDeletedAction;
        $activity = $action->execute($user);

        Assert::assertSame('deleted', $activity->log_name);
        Assert::assertSame($user->id, $activity->subject_id);
        Assert::assertStringContainsString((string) 'User deleted', (string) $activity->description);
    });

    test('can log user logout via LogUserLogoutAction', function () {
        $user = activityCreateUser(['name' => 'Logged Out User']);
        $action = new LogUserLogoutAction;
        $activity = $action->execute($user);

        Assert::assertSame('logout', $activity->log_name);
        Assert::assertSame($user->id, $activity->causer_id);
        Assert::assertStringContainsString((string) 'User logged out', (string) $activity->description);
    });
});
