<?php

declare(strict_types=1);
use Modules\Cms\Tests\TestCase;
use Modules\Xot\Datas\XotData;

uses(TestCase::class);

it('GET /it/auth/password/{token} renders inside the site shell', function (): void {
    $response = $this->get('/it/auth/password/test-token?email=test@example.com');

    // La pagina di reset usa il layout del sito (header, contenuto, footer) in ogni tema.
    $response->assertOk()
        ->assertSee('<header', false)
        ->assertSee('<main', false)
        ->assertSee('<footer', false);
});

it('GET /it/auth/password/{token} carries the Design Comuni markers', function (): void {
    // `data-dc` e' il marcatore del tema Design Comuni (Sixteen, progetti per la PA): TwentyOne non lo usa.
    if (XotData::make()->pub_theme !== 'Sixteen') {
        $this->markTestSkipped('Design Comuni markers belong to the Sixteen theme; current theme: '.XotData::make()->pub_theme.'.');
    }

    $this->get('/it/auth/password/test-token?email=test@example.com')
        ->assertOk()
        ->assertSee('data-dc', false);
});
