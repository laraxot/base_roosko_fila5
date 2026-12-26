<?php

declare(strict_types=1);

namespace Modules\Cms\Tests\Unit\View\Components;

use Modules\Cms\Models\Page;
use Modules\Cms\Tests\TestCase;
use Modules\Cms\View\Components\Head;
use PHPUnit\Framework\Assert;
use ReflectionMethod;

// Senza questo binding le closure di `test()`/`it()` restano legate a
// PHPUnit\Framework\TestCase, cioe' a un caso di test SENZA applicazione
// Laravel: `app()`, `config()` e le facade non si risolvono. Era la causa di
// 94 fallimenti «Target class [config] does not exist» nel modulo
// (base_quaeris_fila5#228).
uses(TestCase::class);

test('Head is a class-based component with an optional page title', function (): void {
    $component = new Head('Pagina servizi');

    Assert::assertSame('Pagina servizi', $component->title);
});

test('alternate locales must be available on both the object and its CMS page', function (): void {
    $page = new Page;
    $page->setRawAttributes(['title' => '{"it":"Titolo","en":"Title"}'], true);
    $head = new Head(locales: ['de', 'it']);
    $locales = new ReflectionMethod(Head::class, 'writtenLocales');

    Assert::assertSame(['it'], $locales->invoke($head, $page));
    Assert::assertSame(['de', 'it'], $locales->invoke($head, null));
    Assert::assertSame([], $locales->invoke(new Head(locales: ['de']), $page));
});

test('schema type comes from the already resolved CMS page', function (): void {
    $page = new Page;
    $page->setRawAttributes(['schema_type' => 'AboutPage'], true);
    $head = new Head;
    $type = new ReflectionMethod(Head::class, 'pageSchemaType');

    Assert::assertSame('AboutPage', $type->invoke($head, $page));
    Assert::assertNull($type->invoke($head, null));
});
