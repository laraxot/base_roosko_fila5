<?php

declare(strict_types=1);

use Modules\Cms\Filament\Clusters\Appearance\Pages\Breadcrumb;
use Modules\Cms\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;

uses(TestCase::class);

test('Breadcrumb page uses correct view', function () {
    // La vista si ricava dal nome della classe (ADR Xot 0050): `breadcrumb.blade.php` include la vista condivisa `headernav`.
    $page = new Breadcrumb;

    Assert::assertSame('cms::filament.clusters.appearance.pages.breadcrumb', $page->getView());
    Assert::assertStringContainsString('headernav', file_get_contents(view()->getFinder()->find($page->getView())));
});

test('Breadcrumb page can be instantiated', function () {
    Assert::assertSame(Breadcrumb::class, (new Breadcrumb)::class);

});

test('Breadcrumb page has data property', function () {
    $page = new Breadcrumb;
    $reflection = new ReflectionClass($page);
    $property = $reflection->getProperty('data');
    $property->setAccessible(true);

    Assert::assertIsArray($property->getValue($page));
});

test('Breadcrumb page has mount method', function () {})->todo('Serve una asserzione di comportamento: method_exists() su una classe nota e\' decidibile staticamente, quindi non prova niente.');

test('Breadcrumb page has schema method', function () {})->todo('Serve una asserzione di comportamento: method_exists() su una classe nota e\' decidibile staticamente, quindi non prova niente.');

test('Breadcrumb page has updateData method', function () {})->todo('Serve una asserzione di comportamento: method_exists() su una classe nota e\' decidibile staticamente, quindi non prova niente.');
