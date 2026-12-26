<?php

declare(strict_types=1);

use Modules\Activity\Actions\Log\MaskLogPiiAction;
use Modules\Activity\Tests\TestCase;

uses(TestCase::class);

/*
 * Cluster DP, quindicesimo giro (#49): valori sintetici, nessun log
 * reale. Il codice fiscale omocodico (cifre sostituite dalle lettere
 * L/M/N/P/Q/R/S/T/U/V) restava in chiaro: il pattern chiedeva cifre.
 * Telefono, carta e IBAN separati da NBSP (copia da Word/foglio) e
 * email con @ fullwidth sfuggivano; `password` con NBSP attorno a `=`
 * pure. Token nudi Resend/Linear/Replicate/xAI/Supabase senza nome di
 * chiave accanto restavano in chiaro come whsec_/gsk_ prima del
 * quattordicesimo giro.
 */

it('cluster DP: maschera CF omocodico e PII con NBSP o fullwidth', function (): void {
    $masked = (new MaskLogPiiAction)->execute(implode("\n", [
        'cf RSSMRAULALMHRLMU ok',
        "tel 333\u{00A0}123\u{00A0}4567 ok",
        "carta 4111\u{00A0}1111\u{00A0}1111\u{00A0}1111 ok",
        "iban IT60\u{00A0}X054\u{00A0}2811\u{00A0}1010\u{00A0}0000\u{00A0}0123\u{00A0}456 ok",
        'mail mario.rossi＠example.com ok',
        "password\u{00A0}=\u{00A0}segreto-nbsp-49 ok",
    ]));

    foreach (['RSSMRAULALMHRLMU', "333\u{00A0}123", "4111\u{00A0}1111",
        "IT60\u{00A0}X054", 'mario.rossi＠example.com', 'segreto-nbsp-49'] as $raw) {
        expect($masked)->not->toContain($raw);
    }
});

it('cluster DP: maschera token nudi re lin_api r8 xai sbp', function (): void {
    $masked = (new MaskLogPiiAction)->execute(implode(' ', [
        'resend re_segretoresend0123456789abcd ok',
        'linear lin_api_segretolinear0123456789abcd ok',
        'replicate r8_segretoreplicate0123456789abcd ok',
        'xai xai-segretoxai0123456789abcdefghij ok',
        'supabase sbp_segretosupabase0123456789abcd ok',
        'parole re_corta lin_api_corta restano',
    ]));

    foreach (['re_segretoresend', 'lin_api_segretolinear', 'r8_segretoreplicate',
        'xai-segretoxai', 'sbp_segretosupabase'] as $raw) {
        expect($masked)->not->toContain($raw);
    }
    expect($masked)->toContain('re_corta')->toContain('lin_api_corta');
});
