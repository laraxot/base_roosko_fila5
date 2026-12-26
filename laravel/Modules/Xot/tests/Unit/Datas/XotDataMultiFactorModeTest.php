<?php

declare(strict_types=1);

use Modules\Xot\Datas\XotData;
use Modules\Xot\Enums\MultiFactorAuthenticationModeEnum;
use Modules\Xot\Tests\TestCase;
use Spatie\LaravelData\Support\DataConfig;

uses(TestCase::class);

/*
 * `XotData::make()` gira durante la registrazione dei provider, prima che laravel-data carichi i cast globali.
 * Con la chiave scritta in `xra.php` l'avvio falliva con «Cannot assign string to property» e il sito rispondeva 500.
 *
 * @see Modules/Xot/docs/adr/0047-mfa-mode-per-domain.md
 */
test('la stringa di xra.php diventa enum anche senza i cast globali di laravel-data', function (): void {
    config([
        'data.casts' => [],
    ]);
    app()->forgetInstance(DataConfig::class);

    $xot = XotData::from([
        'multi_factor_authentication' => 'optional',
    ]);

    expect($xot->multi_factor_authentication)->toBe(MultiFactorAuthenticationModeEnum::Optional);
})->group('XOT-MFA-MODE-INV-4');
