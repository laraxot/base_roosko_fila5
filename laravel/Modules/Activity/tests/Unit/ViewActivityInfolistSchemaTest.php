<?php

declare(strict_types=1);
use Modules\Activity\Filament\Resources\ActivityResource;
use Modules\Activity\Filament\Resources\ActivityResource\Pages\ViewActivity;
use Modules\Activity\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('ViewActivity uses the standard view record page contract', function (): void {
    Assert::assertSame(ActivityResource::class, ViewActivity::getResource());
});
