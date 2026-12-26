<?php

declare(strict_types=1);

namespace Modules\Gdpr\Tests\Unit\Providers;

use Modules\Gdpr\Providers\Filament\AdminPanelProvider;
use Modules\Gdpr\Tests\TestCase;
use Modules\Xot\Providers\Filament\XotBasePanelProvider;
use PHPUnit\Framework\Assert;

use function Safe\class_parents;

uses(TestCase::class);

test('admin_panel_provider_extends_xot_base_panel_provider', function (): void {
    Assert::assertArrayHasKey(XotBasePanelProvider::class, class_parents(AdminPanelProvider::class));
});

test('admin_panel_provider_has_module_property', function (): void {
    $provider = new AdminPanelProvider(app());
    $reflection = new \ReflectionClass($provider);
    $property = $reflection->getProperty('module');
    $property->setAccessible(true);

    Assert::assertSame('Gdpr', $property->getValue($provider));
});

test('admin_panel_provider_has_panel_method', function (): void {
    $provider = new AdminPanelProvider(app());

    Assert::assertTrue((new \ReflectionClass($provider))->hasMethod('panel'));
});

/*
 * Il pannello registra la pagina profilo (gestione MFA) su `gdpr/admin/profile`. Un cluster
 * `Profile` usava lo stesso percorso e ne sovrascriveva la rotta: ogni pagina del pannello
 * andava in 500 con `Route [filament.gdpr::admin.auth.profile] not defined` (#114).
 */
test('admin_panel_profile_route_is_not_shadowed_by_a_cluster', function (): void {
    $routes = app('router')->getRoutes();
    $routes->refreshNameLookups();

    Assert::assertTrue($routes->hasNamedRoute('filament.gdpr::admin.auth.profile'));
    Assert::assertSame(
        'filament.gdpr::admin.auth.profile',
        $routes->match(request()->create('/gdpr/admin/profile'))->getName(),
    );
});
