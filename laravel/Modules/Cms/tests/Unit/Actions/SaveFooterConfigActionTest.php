<?php

declare(strict_types=1);

use Modules\Cms\Actions\SaveFooterConfigAction;
use Modules\Cms\Datas\FooterData;
use Modules\Cms\Tests\TestCase;
use Modules\Tenant\Actions\Config\SaveTenantConfigAction;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('SaveFooterConfigAction can be executed', function () {
    Assert::assertTrue((new ReflectionClass(SaveFooterConfigAction::class))->isInstantiable());
});

test('SaveFooterConfigAction saves footer data in the appearance tenant config', function () {
    $footerData = FooterData::from([
        'background_color' => '#ffffff',
        'background' => 'bg-light',
        'overlay_color' => '#000000',
    ]);

    $save = Mockery::mock(SaveTenantConfigAction::class);
    $save->shouldReceive('execute')
        ->once()
        ->with('appearance', ['footer' => $footerData->toArray()]);
    app()->instance(SaveTenantConfigAction::class, $save);

    (new SaveFooterConfigAction)->execute($footerData);
})->group('CMS-FOOTER-SAVE-INV-1');
