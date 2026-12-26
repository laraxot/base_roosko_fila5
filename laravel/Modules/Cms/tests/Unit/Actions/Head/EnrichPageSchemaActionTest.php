<?php

declare(strict_types=1);

namespace Modules\Cms\Tests\Unit\Actions\Head;

use Carbon\Carbon;
use Modules\Cms\Actions\Head\EnrichPageSchemaAction;
use Modules\Cms\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/**
 * @param  array<string, mixed>  $routeParameters
 * @return array<string, mixed>
 */
function enrichedPage(?string $routeName, array $routeParameters, ?Carbon $published = null, ?Carbon $modified = null): array
{
    return app(EnrichPageSchemaAction::class)->execute(
        page: ['@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => 'Verifiche elettromedicali', 'url' => 'https://example.test/it/x', 'description' => 'Ogni quanto.'],
        routeName: $routeName,
        routeParameters: $routeParameters,
        rootUrl: 'https://example.test/',
        brand: 'Studio',
        image: 'https://example.test/img.jpg',
        published: $published,
        modified: $modified,
        areaServed: [['@type' => 'City', 'name' => 'Treviso']],
    );
}

it('turns a blog article into a BlogPosting with dates, author, publisher and image', function (): void {
    $schema = enrichedPage('blog.show', ['slug' => 'x'], Carbon::parse('2026-01-20T00:00:00+00:00'), Carbon::parse('2026-12-12T00:00:00+00:00'));
    $organization = ['@type' => 'Organization', '@id' => 'https://example.test/#organization', 'name' => 'Studio'];

    Assert::assertSame('BlogPosting', $schema['@type']);
    Assert::assertSame('Verifiche elettromedicali', $schema['headline']);
    Assert::assertSame('https://example.test/it/x', $schema['mainEntityOfPage']);
    Assert::assertSame('2026-01-20T00:00:00+00:00', $schema['datePublished']);
    Assert::assertSame('2026-12-12T00:00:00+00:00', $schema['dateModified']);
    Assert::assertSame($organization, $schema['author']);
    Assert::assertSame($organization, $schema['publisher']);
    Assert::assertSame('https://example.test/img.jpg', $schema['image']);
});

it('publishes no date it does not know and falls back to the modification date', function (): void {
    $only = enrichedPage('blog.show', ['slug' => 'x'], null, Carbon::parse('2026-12-12T00:00:00+00:00'));
    Assert::assertSame($only['dateModified'], $only['datePublished']);

    $none = enrichedPage('blog.show', ['slug' => 'x']);
    Assert::assertArrayNotHasKey('datePublished', $none);
    Assert::assertArrayNotHasKey('dateModified', $none);
});

it('declares the service of a service page, provided by the organization', function (): void {
    $schema = enrichedPage('container0.view', ['container0' => 'services', 'slug0' => 'strims']);

    Assert::assertSame('WebPage', $schema['@type']);
    Assert::assertSame([
        '@type' => 'Service',
        'name' => 'Verifiche elettromedicali',
        'url' => 'https://example.test/it/x',
        'description' => 'Ogni quanto.',
        'provider' => ['@type' => 'Organization', '@id' => 'https://example.test/#organization', 'name' => 'Studio'],
        'areaServed' => [['@type' => 'City', 'name' => 'Treviso']],
    ], $schema['mainEntity']);
});

it('leaves every other page untouched', function (string $routeName, array $parameters): void {
    /** @var array<string, mixed> $parameters */
    Assert::assertSame('WebPage', enrichedPage($routeName, $parameters)['@type']);
    Assert::assertArrayNotHasKey('mainEntity', enrichedPage($routeName, $parameters));
})->with([
    'services index' => ['container0.index', ['container0' => 'services']],
    'other container' => ['container0.view', ['container0' => 'events', 'slug0' => 'x']],
    'plain page' => ['home', []],
]);
