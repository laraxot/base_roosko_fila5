<?php

declare(strict_types=1);

use Modules\Xot\Http\Middleware\SecurityHeadersMiddleware;
use Modules\Xot\Providers\Filament\XotBaseMainPanelProvider;

use function Safe\file_get_contents;

/*
 * Il panel id `admin` non estende XotBasePanelProvider. Gli header di sicurezza
 * stanno nello stesso punto dei pannelli modulo: dopo i middleware Filament,
 * prima di authMiddleware (REQ-33, module_quaeris_fila5#76).
 *
 * Test puro (lettura sorgente), nessun DB.
 */

test('the admin panel middleware stack includes security headers before auth', function (): void {
    $source = file_get_contents((string) (new ReflectionClass(XotBaseMainPanelProvider::class))->getFileName());

    expect($source)
        ->toContain('use Modules\Xot\Http\Middleware\SecurityHeadersMiddleware;')
        ->toMatch('/->middleware\(\[.*?DispatchServingFilamentEvent::class,.*?SecurityHeadersMiddleware::class,.*?\]\)\s*->authMiddleware\(\[/s')
        ->and(class_exists(SecurityHeadersMiddleware::class))->toBeTrue();
});
