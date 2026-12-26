<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Datas;

use Modules\Xot\Datas\MetatagData;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * Organization.sameAs nei dati strutturati: solo profili veri. Un segnaposto del tema («#», «aa») dichiarato a Google
 * come identita' del sito e' un dato falso.
 */
it('declares as official profiles only real http(s) URLs, once each', function (): void {
    $meta = MetatagData::from([
        'same_as' => ['https://social.example/predict', 'https://social.example/predict', 'non un url', 'javascript:alert(1)'],
        'facebook_href' => 'aa',
        'twitter_href' => '#',
        'youtube_href' => 'https://video.example/@predict',
    ]);

    expect($meta->getSameAs())->toEqualCanonicalizing(['https://social.example/predict', 'https://video.example/@predict']);
});

it('falls back to the header logo when no structured data logo is configured', function (): void {
    $meta = MetatagData::from(['logo_header' => 'https://cdn.example/logo.png', 'logo_schema' => '']);

    expect($meta->getSchemaLogo())->toBe($meta->getBrandLogo());
});
