<?php

declare(strict_types=1);

use Modules\Cms\Tests\TestCase;
use Modules\Cms\View\Components\AppLayout;
use Modules\Cms\View\Components\GuestLayout;
use Modules\Cms\View\Components\Metatags;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('AppLayout component can be instantiated', function () {
    $component = new AppLayout;
    Assert::assertSame(AppLayout::class, $component::class);
});

test('GuestLayout component can be instantiated', function () {
    $component = new GuestLayout;
    Assert::assertSame(GuestLayout::class, $component::class);
});

test('Metatags component compose title and description on render', function () {
    $view = (new Metatags('Titolo SEO', 'Descrizione pagina di prova'))->render();
    $data = $view->getData();

    Assert::assertArrayHasKey('title', $data);
    Assert::assertArrayHasKey('description', $data);
    Assert::assertIsString($data['title']);
    Assert::assertIsString($data['description']);
    Assert::assertStringContainsString('Titolo SEO', $data['title']);
    Assert::assertStringContainsString('Descrizione pagina di prova', $data['description']);
});
