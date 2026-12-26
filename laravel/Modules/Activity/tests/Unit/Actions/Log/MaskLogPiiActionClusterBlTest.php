<?php

declare(strict_types=1);

use Modules\Activity\Actions\Log\MaskLogPiiAction;
use Modules\Activity\Tests\TestCase;

uses(TestCase::class);

/*
 * Cluster BL, tredicesimo giro (#49): valori sintetici, nessun log reale.
 * Le chiavi puntate delle proprieta' applicative (`api.key=`,
 * `secret.key=`, `private.key=`) passavano in chiaro: `key` da solo non
 * e' una chiave segreta e il prefisso prima del punto non si leggeva.
 * Una PEM minuscola o con spazi doppi non era riconosciuta (pattern
 * case-sensitive), e i token nudi Telegram/age/Vault non hanno un nome
 * di chiave accanto da cui farsi riconoscere.
 */

it('cluster BL: maschera le chiavi puntate api.key secret.key private.key', function (): void {
    $masked = (new MaskLogPiiAction)->execute(implode("\n", [
        'api.key=segreto-api-puntata',
        'secret.key=segreto-secret-puntata',
        'private.key=segreto-private-puntata',
        'encryption.key=segreto-encryption-puntata',
        '"api.key": "segreto-api-json"',
        'security_key=segreto-security-key',
        'hash_key=segreto-hash-key',
        'sort_key=ordine-leggibile',
        'api.key_count=5',
    ]));

    foreach (['segreto-api-puntata', 'segreto-secret-puntata', 'segreto-private-puntata',
        'segreto-encryption-puntata', 'segreto-api-json', 'segreto-security-key',
        'segreto-hash-key'] as $raw) {
        expect($masked)->not->toContain($raw);
    }
    expect($masked)->toContain('ordine-leggibile')
        ->toContain('api.key_count=5');
});

it('cluster BL: maschera PEM minuscola o con spazi doppi', function (): void {
    $masked = (new MaskLogPiiAction)->execute(implode("\n", [
        'inizio',
        '-----begin private key-----',
        'CORPOMINUSCOLO0123456789abcdef',
        '-----end private key-----',
        '-----BEGIN  RSA  PRIVATE  KEY-----',
        'CORPOSPAZIDOPPI0123456789abcdef',
        '-----END  RSA  PRIVATE  KEY-----',
        'fine leggibile',
    ]));

    expect($masked)->not->toContain('CORPOMINUSCOLO0123456789abcdef')
        ->not->toContain('CORPOSPAZIDOPPI0123456789abcdef')
        ->toContain('fine leggibile');
});

it('cluster BL: maschera token nudi telegram age e vault', function (): void {
    $masked = (new MaskLogPiiAction)->execute(implode(' ', [
        'bot 123456789:AAEsegretoTelegramToken0123456789abcd ok',
        'AGE-SECRET-KEY-1QQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQSY96KRD',
        'vault hvs.CAESsegretoVaultToken0123456789abcdef',
        'orario 10:05:00 rapporto 3:2',
    ]));

    expect($masked)->not->toContain('AAEsegretoTelegramToken0123456789abcd')
        ->not->toContain('AGE-SECRET-KEY-1QQQQ')
        ->not->toContain('hvs.CAESsegretoVaultToken')
        ->toContain('10:05:00');
});
