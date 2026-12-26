<?php

declare(strict_types=1);

namespace Modules\Activity\Tests\Unit\Models\Policies;

use Modules\Activity\Models\Policies\ActivityPolicy;
use Modules\Activity\Tests\TestCase;
use Modules\User\Models\User;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * QA avversaria quarto giro #76: il registro delle attivita' si poteva
 * modificare e cancellare dal pannello (super-admin e activity::admin
 * superavano la policy in before(), activity.delete/update/create per
 * permesso). Un registro di tracciabilita' (REQ-27) e' in sola aggiunta
 * come quello degli accessi: le abilita' che lo modificano sono negate a
 * tutti, la lettura resta com'era. La potatura resta lo scheduler con la
 * retention dichiarata, non un'azione da pannello.
 */

test('nessuno modifica il registro attivita, nemmeno super-admin o activity admin', function (string $role): void {
    /** @var TestCase $this */
    $user = $this->createUnitMock(User::class);
    $user->method('hasRole')->willReturnCallback(
        static fn (mixed $asked): bool => $asked === $role
    );
    $user->method('hasPermissionTo')->willReturn(true);
    $policy = new ActivityPolicy;

    foreach (['create', 'update', 'delete', 'deleteAny', 'restore', 'restoreAny', 'forceDelete', 'forceDeleteAny', 'replicate', 'reorder'] as $ability) {
        Assert::assertFalse($policy->before($user, $ability), $ability);
    }
})->with(['super-admin', 'activity::admin', 'admin']);

test('i metodi mutanti della policy negano anche senza before', function (): void {
    /** @var TestCase $this */
    $user = $this->createUnitMock(User::class);
    $user->method('hasPermissionTo')->willReturn(true);
    $policy = new ActivityPolicy;

    Assert::assertFalse($policy->create($user));
    Assert::assertFalse($policy->update($user));
    Assert::assertFalse($policy->delete($user));
    Assert::assertFalse($policy->restore($user));
    Assert::assertFalse($policy->forceDelete($user));
});

test('la lettura del registro resta possibile a chi ne ha titolo', function (): void {
    /** @var TestCase $this */
    $user = $this->createUnitMock(User::class);
    $user->method('hasRole')->willReturnCallback(
        static fn (mixed $asked): bool => $asked === 'super-admin'
    );
    $user->method('hasPermissionTo')->willReturn(true);
    $policy = new ActivityPolicy;

    Assert::assertTrue($policy->before($user, 'viewAny'));
    Assert::assertTrue($policy->viewAny($user));
    Assert::assertTrue($policy->view($user));
});
