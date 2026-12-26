<?php

declare(strict_types=1);

use Modules\User\Filament\Pages\MyProfilePage;
use Modules\Xot\Providers\Filament\XotBaseMainPanelProvider;

use function Safe\file_get_contents;

/*
 * MFA facoltativa: il pannello principale applica la modalita' del dominio e il profilo la rende attivabile.
 * Test puro (lettura sorgente + reflection), nessun DB.
 *
 * @see Modules/Xot/docs/adr/0047-mfa-mode-per-domain.md
 */

test('the main panel applies the domain MFA mode like the module panels', function (): void {
    $source = file_get_contents((string) (new ReflectionClass(XotBaseMainPanelProvider::class))->getFileName());

    expect($source)
        ->toContain('ApplyMultiFactorAuthenticationToPanelAction::class')
        ->toContain('XotData::make()->multi_factor_authentication');
})->group('XOT-MFA-OPTIONAL-INV-1');

test('the root admin panel uses the MFA-aware login even when Cms is installed', function (): void {
    $source = file_get_contents((string) (new ReflectionClass(XotBaseMainPanelProvider::class))->getFileName());

    expect($source)
        ->toContain('->login(PanelLogin::class)')
        ->not->toContain('if (! $hasCms)');
})->group('XOT-MFA-CHALLENGE-INV-1');

test('the profile page exposes the MFA management schema', function (): void {
    $page = new ReflectionClass(MyProfilePage::class);
    $getForms = $page->getMethod('getForms');

    expect($page->hasMethod('multiFactorAuthenticationForm'))->toBeTrue()
        ->and($getForms->invoke($page->newInstanceWithoutConstructor()))->toContain('multiFactorAuthenticationForm');

    $view = file_get_contents(dirname(__DIR__, 4).'/User/resources/views/filament/pages/my-profile.blade.php');
    expect($view)->toContain('$this->multiFactorAuthenticationForm');
})->group('XOT-MFA-OPTIONAL-INV-2');

const PERSONALE2022_XRA = __DIR__.'/../../../../../config/local/tv/prov/personale2022/xra.php';

const TECHPLANNER_XRA = __DIR__.'/../../../../../config/local/techplanner/xra.php';

test('the personale2022 domain declares optional MFA in its xra.php', function (): void {
    /** @var array<string, mixed> $xra */
    $xra = require PERSONALE2022_XRA;

    expect($xra['multi_factor_authentication'] ?? null)->toBe('optional');
})
    // Xot e' condiviso: il dominio esiste solo nel progetto che lo serve.
    ->skip(! is_file(PERSONALE2022_XRA), 'dominio personale2022 non presente in questo progetto')
    ->group('XOT-MFA-OPTIONAL-INV-3');

test('the TechPlanner domain declares optional MFA in its xra.php', function (): void {
    /** @var array<string, mixed> $xra */
    $xra = require TECHPLANNER_XRA;

    expect($xra['multi_factor_authentication'] ?? null)->toBe('optional');
})->group('XOT-MFA-OPTIONAL-INV-4');
