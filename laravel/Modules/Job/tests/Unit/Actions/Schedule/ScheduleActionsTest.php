<?php

declare(strict_types=1);

namespace Modules\Job\Tests\Unit\Actions\Schedule;

use Modules\Job\Actions\Schedule\ClearScheduleCacheAction;
use Modules\Job\Actions\Schedule\GetActiveSchedulesAction;
use Modules\Job\Tests\TestCase;
use PHPUnit\Framework\Assert;
use Spatie\QueueableAction\QueueableAction;

/*
 * Le Action dello scheduler seguono la convenzione del progetto: istanziabili, `execute()`, `QueueableAction`.
 * Il file era stato salvato su una sola riga con i marcatori di un merge irrisolto: PHPStan non riusciva a leggerlo.
 */
uses(TestCase::class);

describe('Schedule Actions', function (): void {
    it('GetActiveSchedulesAction uses QueueableAction and has execute method', function (): void {
        $reflection = new \ReflectionClass(GetActiveSchedulesAction::class);

        Assert::assertTrue($reflection->isInstantiable());
        Assert::assertTrue($reflection->hasMethod('execute'));
        Assert::assertContains(QueueableAction::class, $reflection->getTraitNames());
    });

    it('ClearScheduleCacheAction uses QueueableAction and has execute method', function (): void {
        $reflection = new \ReflectionClass(ClearScheduleCacheAction::class);

        Assert::assertTrue($reflection->isInstantiable());
        Assert::assertTrue($reflection->hasMethod('execute'));
        Assert::assertContains(QueueableAction::class, $reflection->getTraitNames());
    });
});
