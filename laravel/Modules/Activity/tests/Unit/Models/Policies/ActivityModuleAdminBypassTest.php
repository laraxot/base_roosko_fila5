<?php

declare(strict_types=1);

namespace Modules\Activity\Tests\Unit\Models\Policies;

use Modules\Activity\Models\Policies\ActivityPolicy;
use Modules\Activity\Models\Policies\SnapshotPolicy;
use Modules\Activity\Models\Policies\StoredEventPolicy;
use Modules\Activity\Tests\TestCase;
use Modules\User\Models\User;
use PHPUnit\Framework\Assert;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;

uses(TestCase::class);

/*
 * Il manuale utente del modulo (docs/manuals/manuale-utente.md) dichiara che le policy
 * concrete di Activity estendono UserBasePolicy e quindi XotBasePolicy::before():
 * `super-admin` e `activity::admin` le superano, un ruolo generico `admin` no.
 * Dichiara anche che l'elenco (viewAny) di StoredEvent e Snapshot segue i permessi
 * `stored_event.viewAny` / `snapshot.viewAny` e nega senza errore se il permesso non
 * esiste nel database. Questi test fissano entrambe le affermazioni sul codice.
 */

dataset('activity concrete policies', [
    'activity' => [ActivityPolicy::class],
    'stored event' => [StoredEventPolicy::class],
    'snapshot' => [SnapshotPolicy::class],
]);

test('activity::admin supera la policy concreta', function (string $policyClass): void {
    /** @var TestCase $this */
    /** @var class-string<ActivityPolicy|StoredEventPolicy|SnapshotPolicy> $policyClass */
    $user = $this->createUnitMock(User::class);
    $user->method('hasRole')->willReturnCallback(
        static fn (mixed $role): bool => is_string($role) && in_array($role, ['activity::admin'], true)
    );
    $user->method('hasPermissionTo')->willReturn(false);
    $policy = new $policyClass;

    Assert::assertTrue($policy->before($user, 'viewAny'));
})->with('activity concrete policies');

test('super-admin supera la policy concreta', function (string $policyClass): void {
    /** @var TestCase $this */
    /** @var class-string<ActivityPolicy|StoredEventPolicy|SnapshotPolicy> $policyClass */
    $user = $this->createUnitMock(User::class);
    $user->method('hasRole')->willReturnCallback(
        static fn (mixed $role): bool => is_string($role) && in_array($role, ['super-admin'], true)
    );
    $user->method('hasPermissionTo')->willReturn(false);
    $policy = new $policyClass;

    Assert::assertTrue($policy->before($user, 'viewAny'));
})->with('activity concrete policies');

test('un ruolo generico admin o di altro modulo non ha bypass', function (string $policyClass): void {
    /** @var TestCase $this */
    /** @var class-string<ActivityPolicy|StoredEventPolicy|SnapshotPolicy> $policyClass */
    $user = $this->createUnitMock(User::class);
    $user->method('hasRole')->willReturnCallback(
        static fn (mixed $role): bool => is_string($role) && in_array($role, ['admin', 'notify::admin'], true)
    );
    $user->method('hasPermissionTo')->willReturn(false);
    $policy = new $policyClass;

    Assert::assertSame($policyClass === ActivityPolicy::class ? false : null, $policy->before($user, 'delete'));
})->with('activity concrete policies');

dataset('activity viewAny permissions', [
    'stored event' => [StoredEventPolicy::class, 'stored_event.viewAny'],
    'snapshot' => [SnapshotPolicy::class, 'snapshot.viewAny'],
]);

test('viewAny di stored event e snapshot concede con il permesso', function (string $policyClass, string $permission): void {
    /** @var TestCase $this */
    /** @var class-string<StoredEventPolicy|SnapshotPolicy> $policyClass */
    $user = $this->createUnitMock(User::class);
    $user->method('hasPermissionTo')->willReturnCallback(
        static fn (mixed $asked): bool => $asked === $permission
    );

    Assert::assertTrue((new $policyClass)->viewAny($user));
})->with('activity viewAny permissions');

test('viewAny di stored event e snapshot nega senza il permesso', function (string $policyClass, string $_permission): void {
    /** @var TestCase $this */
    /** @var class-string<StoredEventPolicy|SnapshotPolicy> $policyClass */
    $user = $this->createUnitMock(User::class);
    $user->method('hasPermissionTo')->willReturn(false);

    Assert::assertFalse((new $policyClass)->viewAny($user));
})->with('activity viewAny permissions');

test('viewAny di stored event e snapshot nega senza errore se il permesso non esiste', function (string $policyClass, string $permission): void {
    /** @var TestCase $this */
    /** @var class-string<StoredEventPolicy|SnapshotPolicy> $policyClass */
    $user = $this->createUnitMock(User::class);
    $user->method('hasPermissionTo')->willThrowException(PermissionDoesNotExist::create($permission, 'web'));

    Assert::assertFalse((new $policyClass)->viewAny($user));
})->with('activity viewAny permissions');

test('activity viewAny segue il permesso activity.viewAny', function (): void {
    /** @var TestCase $this */
    $user = $this->createUnitMock(User::class);
    $user->method('hasPermissionTo')->willReturnCallback(
        static fn (mixed $permission): bool => $permission === 'activity.viewAny'
    );

    Assert::assertTrue((new ActivityPolicy)->viewAny($user));
});
