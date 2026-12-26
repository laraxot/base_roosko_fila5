<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Illuminate\Support\Facades\File;
use Livewire\Livewire;
use Modules\Cms\Filament\Clusters\Appearance\Pages\Footer;
use Modules\Cms\Filament\Clusters\Appearance\Pages\Headernav;
use Modules\Cms\Filament\Pages\Themes;
use Modules\Cms\Tests\TestCase;
use Webmozart\Assert\Assert;

uses(TestCase::class);

/*
 * Le pagine «Aspetto del sito» si aprono davvero. Headernav dichiarava un campo `view`
 * (il template della testata) come proprieta' pubblica di form, ma la pagina Filament ha
 * gia' `protected string $view` (la sua blade): la voce di menu dava 500 (#114).
 */
beforeEach(function (): void {
    Filament::setCurrentPanel(Filament::getPanel('cms::admin'));
});

it('renders the appearance pages', function (string $page): void {
    Livewire::test($page)->assertOk();
})->with([Headernav::class, Footer::class]);

/*
 * La pagina «Themes» elenca i temi installati in `Themes/`. Diceva «nessun tema trovato»
 * con quattro temi presenti (#114).
 */
it('lists the installed themes', function (): void {
    $directories = File::directories(base_path('Themes'));
    Assert::allString($directories);
    $names = array_map(basename(...), $directories);
    expect($names)->not->toBeEmpty();

    Livewire::test(Themes::class)
        ->assertOk()
        ->assertDontSee(__('cms::themes_page.empty.no_themes.message'))
        ->assertSee($names);
});

/*
 * Etichette dalle lang del modulo, non stringhe inglesi nel codice (`trans_string('Background Color')`):
 * con l'utente italiano la pagina diceva «Background Color», «Save Changes» (#114).
 */
it('labels the appearance pages from the lang files', function (): void {
    app()->setLocale('it');

    Livewire::test(Headernav::class)
        ->assertSee('Colore di sfondo')
        ->assertSee('Salva modifiche')
        ->assertDontSee('Background Color')
        ->assertDontSee('Save Changes');

    expect(trans('cms::page_content_builder.fields.content_blocks.label', [], 'it'))->toBe('Blocchi di contenuto');
});
