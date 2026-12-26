<?php

declare(strict_types=1);

use Modules\Xot\Filament\Links\RecordAnchor;

/*
 * RecordAnchor::returnUrl: "Indietro" da una pagina di lavoro su un record (es. compila1) riporta all'elenco come l'utente l'aveva lasciato (pagina, filtri) con l'ancora della
 * scheda: chi compila a catena ritrova la riga appena fatta. Parte pura, URL relativi: nessuna app, nessun DB.
 * Il rifiuto degli URL esterni e' di RecordAnchor::resolveReturnTo (Xot).
 *
 * @see Modules/Ptv/docs/adr/0010-indietro-torna-alla-riga-dell-elenco.md
 */

$index = '/progressioni/admin/scheda-dips';

it('torna alla pagina dell elenco da cui si e partiti, sulla riga della scheda', function (?string $returnTo, ?string $previous, string $expected) use ($index): void {
    expect(RecordAnchor::returnUrl($returnTo, $previous, $index, 11287))->toBe($expected);
})->with([
    'elenco pagina 1' => [null, $index.'?page=1', $index.'?page=1#record-11287'],
    'elenco con ricerca' => [null, $index.'?page=3&tableSearch=rossi', $index.'?page=3&tableSearch=rossi#record-11287'],
    'return_to esplicito' => [$index.'?page=5', null, $index.'?page=5#record-11287'],
    'accesso diretto' => [null, null, $index.'#record-11287'],
    'da un altro pannello' => [null, '/progressioni/admin', $index.'#record-11287'],
    'protocol relative rifiutato' => ['//evil.example/x', null, $index.'#record-11287'],
]);

it('dalla pagina di modifica usa il return_to che questa portava con se', function () use ($index): void {
    $edit = $index.'/11287/edit?return_to='.rawurlencode($index.'?page=2#record-11287');

    expect(RecordAnchor::returnUrl(null, $edit, $index, 11287))->toBe($index.'?page=2#record-11287');
});
