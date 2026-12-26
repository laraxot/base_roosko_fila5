<?php

declare(strict_types=1);

use Modules\Cms\Tests\TestCase;

// Senza questo binding le closure di `test()`/`it()` restano legate a
// PHPUnit\Framework\TestCase, cioe' a un caso di test SENZA applicazione
// Laravel: `app()`, `config()` e le facade non si risolvono. Era la causa di
// 94 fallimenti «Target class [config] does not exist» nel modulo
// (base_quaeris_fila5#228).
uses(TestCase::class);

it('renders the registration form for a supported account type', function (string $type): void {
    $path = "auth/{$type}/register";
    TestCase::skipUnlessFrontPageExists($path);

    $this->get('/'.app()->getLocale().'/'.$path)->assertOk()->assertSee('<form', false);
})->with(['patient', 'doctor']);
