<?php

declare(strict_types=1);

namespace Modules\UI\Tests\Unit\Models;

use Modules\UI\Models\BaseModel;
use Modules\UI\Tests\TestCase;
use PHPUnit\Framework\Assert;
use ReflectionClass;

use function Safe\file_get_contents;
use function Safe\glob;

uses(TestCase::class);

test('the optional Asset model has a consistent set of persistence artifacts', function (): void {
    $root = dirname(__DIR__, 3);
    $class = 'Modules\\UI\\Models\\Asset';
    $migrations = glob($root.'/database/migrations/*_create_assets_table.php');

    if (! class_exists($class)) {
        Assert::assertFileDoesNotExist($root.'/app/Models/Asset.php');
        Assert::assertFileDoesNotExist($root.'/database/factories/AssetFactory.php');
        Assert::assertFileDoesNotExist($root.'/database/seeders/AssetSeeder.php');
        Assert::assertSame([], $migrations);

        return;
    }

    Assert::assertCount(1, $migrations);
    Assert::assertFileExists($root.'/database/factories/AssetFactory.php');
    Assert::assertFileExists($root.'/database/seeders/AssetSeeder.php');
    Assert::assertTrue(is_subclass_of($class, BaseModel::class));

    $asset = new $class;
    Assert::assertInstanceOf(BaseModel::class, $asset);
    Assert::assertSame('assets', $asset->getTable());
    foreach (['name', 'type', 'path', 'theme_id', 'is_minified', 'is_compressed', 'order', 'should_bundle'] as $field) {
        Assert::assertContains($field, $asset->getFillable());
    }

    $casts = $asset->getCasts();
    foreach (['is_minified', 'is_compressed', 'should_bundle'] as $flag) {
        Assert::assertSame('boolean', $casts[$flag]);
    }
    Assert::assertSame('integer', $casts['order']);

    $reflection = new ReflectionClass($asset);
    Assert::assertTrue($reflection->hasMethod('theme'));
    Assert::assertSame('Modules\\UI\\Models', $reflection->getNamespaceName());
    $source = $reflection->getFileName();
    Assert::assertSame($root.'/app/Models/Asset.php', $source);
    Assert::assertStringContainsString('declare(strict_types=1);', file_get_contents($source));
});
