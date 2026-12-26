<?php

declare(strict_types=1);

use Modules\Activity\Actions\Log\MaskLogPiiAction;
use Modules\Activity\Tests\TestCase;

uses(TestCase::class);

/*
 * Cluster AS, dodicesimo giro (#49): valori sintetici, nessun log reale.
 * I dump PHP (var_export/print_r/var_dump) usano `=>`, che non era fra i
 * separatori chiave/valore; una PEM troncata senza END lasciava il corpo
 * in chiaro; `sig=` (SAS Azure) e `?code=`/`?key=` (callback OAuth, API
 * key generica) non erano chiavi segrete; gli invisibili dentro il nome
 * della chiave (`pass<ZWSP>word=`) spezzavano il riconoscimento.
 */

it('cluster AS: maschera i segreti nei dump PHP con freccia', function (): void {
    $masked = (new MaskLogPiiAction)->execute(implode("\n", [
        "array ('password' => 'segreto-export', 'host' => 'db.example.test')",
        '[api_key] => segreto-printr',
        '["client_secret"]=>',
        '  string(14) "segreto-dump"',
        "'access_token' => 'segreto-token'",
    ]));

    foreach (['segreto-export', 'segreto-printr', 'segreto-dump', 'segreto-token'] as $raw) {
        expect($masked)->not->toContain($raw);
    }
    expect($masked)->toContain('db.example.test');
});

it('cluster AS: maschera il corpo di una PEM troncata senza END', function (): void {
    $masked = (new MaskLogPiiAction)->execute(
        "inizio\n-----BEGIN PRIVATE KEY-----\nCORPOTRONCATO0123456789abcdef\nALTROCORPO0123456789",
    );

    expect($masked)->not->toContain('CORPOTRONCATO0123456789abcdef')
        ->not->toContain('ALTROCORPO0123456789')
        ->toContain('inizio');
});

it('cluster AS: maschera sig SAS e code/key in query string', function (): void {
    $masked = (new MaskLogPiiAction)->execute(implode(' ', [
        'https://account.blob.core.windows.net/c/f?sv=2023-01-03&sig=segreto-sas-firma&se=2027-01-01',
        'callback https://app.example.test/auth?code=segreto-oauth-code&state=xyz',
        'https://api.example.test/v1?key=segreto-api-key-generica&lang=it',
        'status code=200 lang=it',
    ]));

    foreach (['segreto-sas-firma', 'segreto-oauth-code', 'segreto-api-key-generica'] as $raw) {
        expect($masked)->not->toContain($raw);
    }
    // Un `code=` fuori da query string resta leggibile.
    expect($masked)->toContain('code=200');
});

it('cluster AS: invisibili nel nome chiave non aggirano il mascheramento', function (): void {
    $masked = (new MaskLogPiiAction)->execute(
        "pass\u{200B}word=segreto-zwsp api\u{2064}key=segreto-invisible-plus",
    );

    expect($masked)->not->toContain('segreto-zwsp')
        ->not->toContain('segreto-invisible-plus');
});
