<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Laravel\Folio\Folio;
use Modules\Cms\Actions\RedirectUnlocalizedPathAction;
use Modules\Cms\Tests\TestCase;

uses(TestCase::class);

/*
 * @see Modules/Cms/docs/adr/0003-folio-volt-sole-owner.md
 * Un percorso senza lingua va alla pagina localizzata, ma le pagine montate fuori dalle lingue (le API sotto /api)
 * restano dove sono, anche se una pagina pigliatutto del tema sotto /it combacerebbe.
 */

beforeEach(function (): void {
    $root = storage_path('framework/testing/redirect-unlocalized-'.uniqid());
    File::ensureDirectoryExists($root.'/api');
    File::ensureDirectoryExists($root.'/localized/[container0]');
    File::put($root.'/api/ping.blade.php', 'pong');
    File::put($root.'/localized/[container0]/[slug0].blade.php', 'catch-all');
    File::put($root.'/localized/notizie.blade.php', 'notizie');
    Folio::path($root.'/api')->uri('/probe-api');
    Folio::path($root.'/localized')->uri('/it');
    $this->probeRoot = $root;
});

afterEach(function (): void {
    File::deleteDirectory($this->probeRoot);
});

it('lascia stare le pagine montate senza lingua anche se il pigliatutto localizzato combacia', function (): void {
    expect(app(RedirectUnlocalizedPathAction::class)->execute(Request::create('/probe-api/ping')))->toBeNull()
        ->and(app(RedirectUnlocalizedPathAction::class)->execute(Request::create('/probe-api/inesistente')))->toBeNull();
})->group('CMS-REDIRECT-UNLOCALIZED-INV-1');

it('lascia stare i prefissi delle rotte vere, come quelle di Livewire', function (): void {
    Route::get('probe-panel/home', fn (): string => 'ok');

    expect(app(RedirectUnlocalizedPathAction::class)->execute(Request::create('/probe-panel/inesistente')))->toBeNull();
})->group('CMS-REDIRECT-UNLOCALIZED-INV-1');

it('porta alla lingua di default una pagina che esiste solo localizzata', function (): void {
    config(['laravellocalization.useAcceptLanguageHeader' => false, 'app.locale' => 'it']);

    $redirect = app(RedirectUnlocalizedPathAction::class)->execute(Request::create('/notizie?x=1'));

    expect($redirect?->getTargetUrl())->toEndWith('/it/notizie?x=1')
        ->and($redirect?->getStatusCode())->toBe(302);
})->group('CMS-REDIRECT-UNLOCALIZED-INV-1');
