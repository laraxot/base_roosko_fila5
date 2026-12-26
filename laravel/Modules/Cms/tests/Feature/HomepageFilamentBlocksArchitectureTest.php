<?php

declare(strict_types=1);

namespace Modules\Cms\Tests\Feature;

use Modules\Cms\Models\Page;
use Modules\Cms\Tests\TestCase;
use Modules\UI\Actions\Block\GetAllBlocksAction;
use Modules\UI\View\Components\Render\Blocks;
use Modules\Xot\Datas\ComponentFileData;

use function Pest\Laravel\get;

uses(TestCase::class);

describe('Homepage Filament Builder Blocks - CMS Module', function () {
    beforeEach(function () {
        $this->lang = app()->getLocale();
    });

    test('homepage renders through cms page component system', function () {
        // `x-page side="content" slug="home"` e' il sorgente Blade, non arriva nell'HTML: si verifica
        // che la richiesta abbia reso proprio le viste dei blocchi dichiarati nel JSON della homepage.
        $rendered = $this->viewsRenderedBy('/'.$this->lang);

        foreach (cmsHomepageBlocks($this->lang) as $block) {
            expect($rendered)->toContain($block['data']['view']);
        }
    });

    test('json content structure is properly loaded by cms', function () {
        // Il loader salta il test se il tenant non ha la homepage e fallisce se la forma non e' valida.
        $homepageData = TestCase::homepageJsonForBlocksArchitecture();

        // Verify CMS-specific JSON structure
        expect($homepageData)->toHaveKeys(['id', 'slug', 'content_blocks']);
        expect($homepageData['slug'])->toBe('home');
        expect($homepageData['content_blocks'])->toHaveKey($this->lang);

        // Verify blocks structure for CMS processing
        $blocks = cmsHomepageBlocks($this->lang);
        foreach ($blocks as $block) {
            expect($block)->toHaveKeys(['type', 'data']);
            expect($block['data'])->toHaveKey('view');
            expect($block['data']['view'])->toContain('::components.blocks.');
        }
    });

    test('cms blocks discovery system works correctly', function () {
        $allBlocks = app(GetAllBlocksAction::class)->execute();

        expect($allBlocks->count())->toBeGreaterThan(0);

        // Verify CMS blocks are discovered
        // items() mantiene i ComponentFileData tipizzati durante il filtro.
        $cmsBlocks = collect($allBlocks->items())->filter(fn (ComponentFileData $block) => $block->module === 'Cms');
        if ($cmsBlocks->count() > 0) {
            foreach ($cmsBlocks as $block) {
                expect($block->toArray())->toHaveKeys(['name', 'class', 'module', 'path']);
                expect(class_exists($block->class))->toBeTrue("CMS block class {$block->class} should exist");
            }
        }
    });

    test('ui blocks render component processes homepage blocks', function () {
        // Verify the UI Blocks render component exists and works
        expect(class_exists(Blocks::class))->toBeTrue('Blocks render component should exist');

        // Load homepage blocks
        $blocks = cmsHomepageBlocks($this->lang);

        // Test component instantiation with blocks (stessa vista usata da ThemeComposer)
        $component = new Blocks('ui::components.render.blocks.v1', $blocks);
        expect($component->blocks)->toEqual($blocks);
    });

    test('homepage content management through cms works correctly', function () {
        $response = get('/'.$this->lang);
        $response->assertOk();

        $content = $response->getContent();

        // Load expected content from JSON
        $blocks = cmsHomepageBlocks($this->lang);

        // Verify that CMS-managed content appears on page
        foreach ($blocks as $block) {
            if (isset($block['data']['title'])) {
                expect($content)->toContain($block['data']['title']);
            }
            if (isset($block['data']['subtitle'])) {
                expect($content)->toContain($block['data']['subtitle']);
            }
        }
    });

    test('cms theme integration renders blocks correctly', function () {
        $response = get('/'.$this->lang);
        $response->assertOk();

        // Prima si cercava la stringa 'pub_theme::' nell'HTML: c'e' solo per caso (snapshot Livewire),
        // non dice nulla sul rendering. Si verifica invece che ogni blocco punti a una vista di blocco
        // esistente, nel tema (pub_theme::) o nel modulo che la fornisce (es. predict::).
        $blocks = cmsHomepageBlocks($this->lang);

        foreach ($blocks as $block) {
            $view = $block['data']['view'];
            expect($view)->toContain('components.blocks');
            expect(is_string($view) && view()->exists($view))->toBeTrue();
        }
    });

    test('cms handles multilingual content correctly', function () {
        $homepageData = TestCase::homepageJsonForBlocksArchitecture();

        // Verify current locale has content
        expect($homepageData['content_blocks'])->toHaveKey($this->lang);
        expect($homepageData['title'])->toHaveKey($this->lang);

        // Il <title> della homepage lo decide il modulo Seo (titolo di marketing per lingua), non il
        // titolo CMS "Home": si verifica che la pagina sia resa nella lingua richiesta.
        get('/'.$this->lang)
            ->assertOk()
            ->assertSee('<html lang="'.$this->lang.'"', false);
    });

    test('cms page component passes correct data to blocks', function () {
        // I dati dei blocchi arrivano alle loro viste: ogni vista dichiarata nel JSON viene resa.
        // (side/slug sono attributi Blade di <x-page> e non compaiono nell'HTML.)
        $rendered = $this->viewsRenderedBy('/'.$this->lang);
        $blocks = cmsHomepageBlocks($this->lang);

        expect($blocks)->not->toBeEmpty();
        foreach ($blocks as $block) {
            expect($rendered)->toContain($block['data']['view']);
        }
    });

    test('cms json storage pattern is consistent', function () {
        // Esistenza della cartella e forma di locale, `type` (string) e `data` (object) di ogni blocco:
        // le verifica il loader (salta senza homepage, fallisce se la forma e' errata).
        $homepageData = TestCase::homepageJsonForBlocksArchitecture();

        // Verify CMS-required fields
        expect($homepageData)->toHaveKeys(['id', 'slug', 'content_blocks']);
        expect($homepageData['slug'])->toBe('home');

        // Verify blocks structure
        foreach ($homepageData['content_blocks'] as $blocks) {
            foreach ($blocks as $block) {
                expect($block['data'])->toHaveKey('view');
            }
        }
    });

    test('cms blade syntax processing works in json', function () {
        $literal = "{{ config('app.name') }}";
        $compiled = (new Page)->compile([
            'cta_link' => "{{ route('password.confirm') }}",
            'title' => $literal,
        ]);

        expect($compiled['cta_link'])->toBe(route('password.confirm'))
            ->and($compiled['title'])->toBe($literal);

        $blocks = cmsHomepageBlocks($this->lang);
        $landingBlock = collect($blocks)->firstWhere('type', 'landing-page');

        if ($landingBlock) {
            // Verify Blade syntax exists in JSON
            expect($landingBlock['data']['cta_link'])->toContain("{{ route('register') }}");

            // Verify it's processed correctly on the page
            $response = get('/'.$this->lang);
            $content = $response->getContent();

            $expectedUrl = route('register');
            expect($content)->toContain($expectedUrl);
        }
    });

    test('cms renders valid html structure', function () {
        $response = get('/'.$this->lang);
        $response->assertOk();

        $content = $response->getContent();

        // Verify HTML structure
        expect($content)->toContain('<!DOCTYPE html>');
        expect($content)->toContain('<html');
        expect($content)->toContain('<head>');
        expect($content)->toContain('<body');
        expect($content)->toContain('<title>');

        // Verify meta tags
        expect($content)->toContain('<meta name="viewport"');
        expect($content)->toContain('<meta name="description"');
    });

    test('cms performance for block rendering is acceptable', function () {
        $startTime = microtime(true);

        $response = get('/'.$this->lang);
        $response->assertOk();

        $renderTime = microtime(true) - $startTime;

        // CMS should render blocks efficiently
        expect($renderTime)->toBeLessThan(2.0, 'CMS block rendering should be fast');
    });
});
