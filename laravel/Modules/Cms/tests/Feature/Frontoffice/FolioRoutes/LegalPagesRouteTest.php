<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Modules\Cms\Tests\TestCase;
use Modules\Tenant\Actions\Config\GetTenantFilePathAction;
use PHPUnit\Framework\Assert;

use function Safe\json_decode;
use function Safe\preg_match;

// Senza questo binding le closure di `test()`/`it()` restano legate a
// PHPUnit\Framework\TestCase, cioe' a un caso di test SENZA applicazione
// Laravel: `app()`, `config()` e le facade non si risolvono. Era la causa di
// 94 fallimenti «Target class [config] does not exist» nel modulo
// (base_quaeris_fila5#228).
uses(TestCase::class);

/*
 * Le pagine legali sono pagine CMS: il testo sta nel JSON del tenant, non nella vista.
 * Prima il test cercava le frasi della privacy di LaravelPizza (date, email): qui il contenuto
 * atteso si legge dallo stesso JSON che la pagina deve mostrare, quindi vale per ogni progetto.
 */
dataset('legal pages', ['privacy', 'terms']);

it('renders the italian legal page from cms json content', function (string $slug): void {
    $file = app(GetTenantFilePathAction::class)->execute('database/content/pages/'.$slug.'.json');
    if (! File::exists($file)) {
        cmsSkipTest('The current tenant has no CMS page "'.$slug.'".');
    }

    $page = json_decode(File::get($file), true);
    $title = data_get($page, 'title.it');
    $blocks = data_get($page, 'content_blocks.it');
    Assert::assertIsString($title, 'Legal page JSON needs an Italian title.');
    Assert::assertIsArray($blocks, 'Legal page JSON needs Italian content blocks.');

    $response = cmsGet('/it/'.$slug);
    $response->assertOk()->assertSee($title);

    // Il corpo del primo blocco con testo: il suo primo sottotitolo deve arrivare nella pagina.
    foreach ($blocks as $block) {
        $text = is_array($block) && is_array($block['data'] ?? null) ? ($block['data']['text'] ?? null) : null;
        if (is_string($text) && preg_match('/<h[2-4][^>]*>(.*?)<\/h[2-4]>/s', $text, $heading) === 1 && isset($heading[1])) {
            $response->assertSee(html_entity_decode(strip_tags($heading[1]), ENT_QUOTES));

            return;
        }
    }
})->with('legal pages');
