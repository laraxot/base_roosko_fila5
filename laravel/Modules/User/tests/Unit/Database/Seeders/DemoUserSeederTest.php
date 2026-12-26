<?php

declare(strict_types=1);

use Modules\User\Database\Seeders\DemoUserSeeder;
use Modules\User\Database\Seeders\RoleSeeder;
use Modules\User\Models\BaseUser;
use Modules\User\Tests\TestCase;
use Modules\Xot\Datas\XotData;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * @covers \Modules\User\Database\Seeders\DemoUserSeeder
 */
it('seeds demo users whose type the host project supports, skipping the rest', function (): void {
    $roleSeeder = new RoleSeeder;
    $roleSeeder->setContainer(app());
    $roleSeeder->run();

    $seeder = new DemoUserSeeder;
    $seeder->setContainer(app());
    // Prima del fix, su un host senza waiter_user in childTypes (Quaeris)
    // parental esplodeva con "Class waiter_user not found" a meta' seed.
    $seeder->run();

    $userClass = XotData::make()->getUserClass();
    $host = new $userClass;
    // childTypes vive in BaseUser (parental): e' il contratto che il seeder usa.
    Assert::assertInstanceOf(BaseUser::class, $host);
    $supportedTypes = array_keys($host->getChildTypes());

    $admin = $userClass::query()->where('email', 'admin@example.test')->first();
    Assert::assertNotNull($admin);
    Assert::assertSame('master_admin', $admin->getAttribute('type'));
    Assert::assertTrue($admin->hasRole('super-admin'));

    if (! in_array('waiter_user', $supportedTypes, true)) {
        Assert::assertFalse(
            $userClass::query()->where('email', 'waiter1@example.test')->exists(),
        );
    }
});

it('is idempotent when run multiple times', function (): void {
    $seeder = new DemoUserSeeder;
    $seeder->setContainer(app());
    $seeder->run();

    $userClass = XotData::make()->getUserClass();
    $countAfterFirstRun = $userClass::query()->where('email', 'admin@example.test')->count();

    $seeder->run();

    Assert::assertSame(
        $countAfterFirstRun,
        $userClass::query()->where('email', 'admin@example.test')->count(),
    );
});
