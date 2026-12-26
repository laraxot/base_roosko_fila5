<?php

declare(strict_types=1);

use Filament\Panel;
use Modules\Xot\Actions\Panel\ApplyMultiFactorAuthenticationToPanelAction;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Enums\MultiFactorAuthenticationModeEnum;

/*
 * La modalita' MFA si sceglie per dominio in `config/local/<dominio>/xra.php` (`multi_factor_authentication`).
 * Test puro: niente database, il Panel si costruisce in memoria.
 *
 * @see Modules/Xot/docs/adr/0047-mfa-mode-per-domain.md
 * @see Modules/Xot/docs/digests/stories-log.md
 */

function panelWithMfaMode(MultiFactorAuthenticationModeEnum $mode): Panel
{
    return (new ApplyMultiFactorAuthenticationToPanelAction)->execute(new Panel, $mode);
}

test('disabled registers no MFA provider, so no set-up route and no login challenge', function (): void {
    $panel = panelWithMfaMode(MultiFactorAuthenticationModeEnum::Disabled);

    expect($panel->hasMultiFactorAuthentication())->toBeFalse()
        ->and($panel->isMultiFactorAuthenticationRequired())->toBeFalse();
})->group('XOT-MFA-MODE-INV-1');

test('optional registers the app provider without forcing the set-up', function (): void {
    $panel = panelWithMfaMode(MultiFactorAuthenticationModeEnum::Optional);

    expect($panel->hasMultiFactorAuthentication())->toBeTrue()
        ->and($panel->isMultiFactorAuthenticationRequired())->toBeFalse();
})->group('XOT-MFA-MODE-INV-1');

test('required registers the app provider and forces the set-up', function (): void {
    $panel = panelWithMfaMode(MultiFactorAuthenticationModeEnum::Required);

    expect($panel->hasMultiFactorAuthentication())->toBeTrue()
        ->and($panel->isMultiFactorAuthenticationRequired())->toBeTrue();
})->group('XOT-MFA-MODE-INV-1');

test('a domain without the key keeps the upstream default: required', function (): void {
    $default = (new ReflectionProperty(XotData::class, 'multi_factor_authentication'))->getDefaultValue();

    expect($default)->toBe(MultiFactorAuthenticationModeEnum::Required);
})->group('XOT-MFA-MODE-INV-2');

test('the xra.php strings map to the modes', function (): void {
    expect(MultiFactorAuthenticationModeEnum::from('disabled'))->toBe(MultiFactorAuthenticationModeEnum::Disabled)
        ->and(MultiFactorAuthenticationModeEnum::from('optional'))->toBe(MultiFactorAuthenticationModeEnum::Optional)
        ->and(MultiFactorAuthenticationModeEnum::from('required'))->toBe(MultiFactorAuthenticationModeEnum::Required);
})->group('XOT-MFA-MODE-INV-2');

test('an unknown value fails loudly instead of silently disabling MFA', function (): void {
    MultiFactorAuthenticationModeEnum::from('off');
})->throws(ValueError::class)->group('XOT-MFA-MODE-INV-3');
