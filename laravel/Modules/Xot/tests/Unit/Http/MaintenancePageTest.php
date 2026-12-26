<?php

declare(strict_types=1);

use Illuminate\Foundation\Exceptions\RegisterErrorViewPaths;
use Modules\Xot\Tests\TestCase;
use Symfony\Component\HttpKernel\Exception\HttpException;

uses(TestCase::class);

beforeEach(function (): void {
    // Lo spazio `errors::` lo registra il gestore delle eccezioni quando rende un errore.
    (new RegisterErrorViewPaths)();
});

/*
 * Pagina di manutenzione (REQ-36, module_quaeris_fila5#171): mostra il messaggio passato a
 * `artisan down` (finestra e contatto) invece del solo «Service Unavailable».
 */
test('la pagina 503 mostra il messaggio della manutenzione e quando riprovare', function (): void {
    $exception = new HttpException(503, 'Manutenzione fino alle 14:00, urgenze: 049 000000', null, ['Retry-After' => 60]);

    // `view()` dichiara `view-string`, cioe' un nome di vista che PHPStan sa esistere; una
    // stringa qualunque non lo soddisfa. L'annotazione dice all'analizzatore quello che il
    // test gia' verifica a runtime: se la vista non esistesse, `render()` lancerebbe.
    /** @var view-string $vista */
    $vista = 'errors::503';
    $html = view($vista, ['exception' => $exception])->render();

    expect($html)->toContain('Manutenzione fino alle 14:00, urgenze: 049 000000')
        ->toContain('60');
});

test('senza messaggio resta il testo generico', function (): void {
    /** @var view-string $vista */
    $vista = 'errors::503';
    $html = view($vista, ['exception' => new HttpException(503)])->render();

    expect($html)->toContain(__('Service Unavailable'));
});
