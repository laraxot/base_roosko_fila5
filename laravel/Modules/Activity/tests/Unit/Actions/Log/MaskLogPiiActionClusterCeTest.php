<?php

declare(strict_types=1);

use Modules\Activity\Actions\Log\MaskLogPiiAction;
use Modules\Activity\Tests\TestCase;

uses(TestCase::class);

/*
 * Cluster CE, quattordicesimo giro (#49): valori sintetici, nessun log
 * reale. Le varianti con suffisso delle chiavi *_key puntate e non
 * (`access_key_id=`, `master_key_value=`, `api.key_id=`) passavano in
 * chiaro: le alternative *_key in SECRET_KEY non ammettevano suffissi e
 * il confine \b dopo `key` cadeva su `_`. I token nudi webhook Stripe
 * (`whsec_`) e Groq (`gsk_`) non hanno nome di chiave accanto.
 */

it('cluster CE: maschera varianti con suffisso delle chiavi key', function (): void {
    $masked = (new MaskLogPiiAction)->execute(implode("\n", [
        'access_key_id=segreto-access-key-id',
        'master_key_value=segreto-master-key-value',
        'security_key_id=segreto-security-key-id',
        'api.key_id=segreto-api-key-id',
        'encryption_key_secret=segreto-encryption-key-secret',
        'sort_key_id=42',
        'cache_key_id=home',
        'api.key_count=5',
    ]));

    foreach (['segreto-access-key-id', 'segreto-master-key-value',
        'segreto-security-key-id', 'segreto-api-key-id',
        'segreto-encryption-key-secret'] as $raw) {
        expect($masked)->not->toContain($raw);
    }
    expect($masked)->toContain('sort_key_id=42')
        ->toContain('cache_key_id=home')
        ->toContain('api.key_count=5');
});

it('cluster CE: maschera token nudi whsec e gsk', function (): void {
    $masked = (new MaskLogPiiAction)->execute(implode(' ', [
        'webhook whsec_segretowebhook0123456789abcd ok',
        'groq gsk_segretogroq0123456789abcdefghij ok',
        'parola whsec_corta resta',
    ]));

    expect($masked)->not->toContain('whsec_segretowebhook')
        ->not->toContain('gsk_segretogroq')
        ->toContain('whsec_corta');
});
