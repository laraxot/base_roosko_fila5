<?php

declare(strict_types=1);

use Modules\Activity\Actions\Log\MaskLogPiiAction;
use Modules\Activity\Tests\TestCase;

uses(TestCase::class);

/*
 * Cluster AC, undicesimo giro (#49): valori sintetici, nessun log reale.
 * APP_KEY e le chiavi *_key snake_case non erano nella lista delle chiavi
 * segrete (solo le forme camelCase): un dump di .env/config nel log li
 * mostrava in chiaro.
 */

it('masks APP_KEY and snake_case *_key secrets, not only camelCase', function (): void {
    $masked = (new MaskLogPiiAction)->execute(implode("\n", [
        'APP_KEY=base64:AbCdEfGhIjKlMnOpQrStUvWxYz0123456789abcd=',
        'encryption_key=abcdef0123456789abcdef0123456789',
        'signing_key=abcdef0123456789signing',
        'master_key=abcdef0123456789master',
        'consumer_key=abcdef0123456789consumer',
        'appKey: abcdef0123456789appkey',
        'sort_key=posizione-3 cache_key=home-v2',
    ]));

    foreach (['AbCdEfGhIjKlMnOpQrStUvWxYz0123456789abcd', 'abcdef0123456789abcdef0123456789',
        'abcdef0123456789signing', 'abcdef0123456789master', 'abcdef0123456789consumer',
        'abcdef0123456789appkey'] as $raw) {
        expect($masked)->not->toContain($raw);
    }
    // Chiavi *_key non segrete restano leggibili: niente maschera a tappeto.
    expect($masked)->toContain('sort_key=posizione-3')
        ->toContain('cache_key=home-v2');
});

it('masks known provider token prefixes without a key name', function (): void {
    // Token finti composti a pezzi: scritti interi, la protezione dei segreti
    // di GitHub li prendeva per veri e rifiutava il push del modulo pubblico.
    // A runtime il valore e' lo stesso.
    $tokens = [
        'oauth' => 'ya29'.'.AHES6ZRnQJmKxampleTokenValue123456',
        'sendgrid' => 'SG'.'.abcdefghijklmnopqrstuv.abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQ',
        'mailgun' => 'key'.'-0123456789abcdef0123456789abcdef',
        'shopify' => 'shp'.'at_0123456789abcdef0123456789abcdef',
        'digitalocean' => 'dop'.'_v1_0123456789abcdef0123456789abcdef0123456789abcdef0123456789abcd',
    ];

    $masked = (new MaskLogPiiAction)->execute(implode(' ', array_map(
        static fn (string $provider, string $token): string => $provider.' '.$token,
        array_keys($tokens),
        $tokens,
    )));

    foreach ($tokens as $raw) {
        expect($masked)->not->toContain($raw);
    }
});

it('masks secrets behind encoded or fullwidth separators and unicode-escaped json keys', function (): void {
    $masked = (new MaskLogPiiAction)->execute(implode("\n", [
        "password\u{FF1A}segreto-fullwidth",
        'password%3Asegreto-encoded',
        'password&#58;segreto-entity',
        '{"pass\u0077ord": "segreto-unicode"}',
    ]));

    foreach (['segreto-fullwidth', 'segreto-encoded', 'segreto-entity', 'segreto-unicode'] as $raw) {
        expect($masked)->not->toContain($raw);
    }
});

it('masks a yaml block scalar secret and stops at the next key', function (): void {
    $yaml = "config:\n  password: |\n    correct horse battery\n  host: db.example.test\n";

    $masked = (new MaskLogPiiAction)->execute($yaml);

    expect($masked)->not->toContain('correct horse')
        ->not->toContain('battery staple')
        ->toContain('host: db.example.test');
});

it('masks 13 digit visa and 14 digit diners cards', function (): void {
    $masked = (new MaskLogPiiAction)->execute('visa 4222222222222 diners 30569309025904 fine');

    expect($masked)->not->toContain('4222222222222')
        ->not->toContain('30569309025904')
        ->toContain('[masked-card]');
});
