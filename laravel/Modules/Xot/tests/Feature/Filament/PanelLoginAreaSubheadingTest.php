<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Modules\Xot\Filament\Pages\Auth\PanelLogin;
use Modules\Xot\Tests\TestCase;
use Webmozart\Assert\Assert;

uses(TestCase::class);

/*
 * Sotto «Accedi» il login di un pannello di modulo dice in quale area si entra, se il modulo lo traduce
 * (`<modulo>::module.panels.<tipo>`, poi `<modulo>::module.name`). Senza traduzioni nessun sottotitolo, come prima.
 */

function loginAreaModulePanel(): ?Panel
{
    foreach (Filament::getPanels() as $id => $panel) {
        if (Str::endsWith($id, '::admin') && ! $panel->hasRegistration()) {
            return $panel;
        }
    }

    return null;
}

it('names the area of the panel under the login heading', function (): void {
    $panel = loginAreaModulePanel();
    if ($panel === null) {
        $this->markTestSkipped('Nessun pannello <modulo>::admin senza registrazione.');
    }
    $module = Str::before($panel->getId(), '::');
    app()->setLocale('it');
    app('translator')->addLines(['module.panels.admin' => 'Area di prova del login'], 'it', $module);
    Filament::setCurrentPanel($panel);

    Livewire::test(PanelLogin::class)->assertOk()->assertSee('Area di prova del login');
});

it('keeps no subheading when the module does not translate its area', function (): void {
    $panel = loginAreaModulePanel();
    if ($panel === null) {
        $this->markTestSkipped('Nessun pannello <modulo>::admin senza registrazione.');
    }
    Filament::setCurrentPanel(Filament::getPanel('admin'));

    $login = Livewire::test(PanelLogin::class)->instance();
    Assert::isInstanceOf($login, PanelLogin::class);

    expect($login->getSubheading())->toBeNull();
});
