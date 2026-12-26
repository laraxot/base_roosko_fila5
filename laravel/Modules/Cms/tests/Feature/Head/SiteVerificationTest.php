<?php

declare(strict_types=1);

use Modules\Cms\Tests\TestCase;
use Modules\Cms\View\Components\Head;
use Modules\Xot\Datas\MetatagData;

uses(TestCase::class);

test('the document head shows only configured verification tags and only on the homepage', function (bool $homepage): void {
    $meta = MetatagData::make();
    $previous = $meta->google_site_verification;
    $bing = $meta->bing_site_verification;
    try {
        $meta->google_site_verification = ' example-token ';
        $meta->bing_site_verification = '';
        $html = (new Head(homepage: $homepage, panelAssets: false))->render()->render();

        expect(str_contains($html, '<meta name="google-site-verification" content="example-token">'))->toBe($homepage);
        expect($html)->not->toContain('name="msvalidate.01"');
    } finally {
        $meta->google_site_verification = $previous;
        $meta->bing_site_verification = $bing;
    }
})->with(['homepage' => true, 'inner page' => false]);
