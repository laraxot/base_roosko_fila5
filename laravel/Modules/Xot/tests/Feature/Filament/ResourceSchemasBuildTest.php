<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Feature\Filament;

use Filament\Facades\Filament;
use Filament\Schemas\Schema;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Tests\TestCase;
use Throwable;
use Webmozart\Assert\Assert;

uses(TestCase::class);

/**
 * Form e Infolist si risolvono per nome a runtime (`XotBaseResource::resolveResourcePartClass()`): se la classe manca o non
 * estende la base, PHPStan resta verde e la pagina risponde 500.
 */
test('ogni pagina di creazione, modifica e dettaglio trova il proprio schema', function (): void {
    $errors = [];

    foreach (Filament::getPanels() as $panel) {
        Filament::setCurrentPanel($panel);

        foreach ($panel->getResources() as $resource) {
            $pages = $resource::getPages();
            Assert::isArray($pages, 'Le pagine della risorsa devono essere un array');
            $pages = array_keys($pages);
            try {
                if (array_intersect(['create', 'edit'], $pages) !== []) {
                    $resource::form(Schema::make());
                }
                if (in_array('view', $pages, true)) {
                    $resource::infolist(Schema::make());
                }
            } catch (Throwable $e) {
                $errors[$resource] = $e->getMessage();
            }
        }
    }

    expect($errors)->toBe([]);
});

test('nessuna pagina dichiara $form, che nasconderebbe lo schema costruito da Filament', function (): void {
    $shadowing = [];

    foreach (Filament::getPanels() as $panel) {
        foreach ($panel->getPages() as $page) {
            if (is_subclass_of($page, XotBasePage::class) && property_exists($page, 'form')) {
                $shadowing[] = $page;
            }
        }
    }

    expect($shadowing)->toBe([]);
});
