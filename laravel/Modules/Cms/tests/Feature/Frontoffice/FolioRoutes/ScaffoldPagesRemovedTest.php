<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Http;
use Laravel\Folio\FolioManager;
use Modules\Cms\Tests\TestCase;
use Modules\User\Database\Factories\UserFactory;

use function Safe\file_get_contents;

uses(TestCase::class);

/*
 * Le pagine dello scaffold Genesis non fanno parte del prodotto (#1294): /learn scaricava un README esterno a ogni
 * richiesta e lo stampava senza escaping, /genesis/* era pubblico e in inglese. Devono restare 404, per tutti.
 */
dataset('scaffold paths', ['/learn', '/genesis/about', '/genesis/power-ups']);

it('answers 404 to a guest on scaffold pages', function (string $path): void {
    foreach (['', '/it', '/en'] as $prefix) {
        $this->get($prefix.$path)->assertNotFound();
    }
})->with('scaffold paths');

it('answers 404 to a verified user without fetching or printing remote content', function (string $path): void {
    config(['activitylog.enabled' => false]);
    Http::fake(['*' => Http::response('<script>alert("xss-1294")</script>')]);
    $this->actingAs(UserFactory::new()->createOne(['email_verified_at' => now()]));

    $this->get('/it'.$path)
        ->assertNotFound()
        ->assertDontSee('xss-1294', false);

    Http::assertNothingSent();
})->with('scaffold paths');

it('does not mount scaffold pages in any Folio directory', function (): void {
    $found = [];
    foreach (app(FolioManager::class)->mountPaths() as $mountPath) {
        foreach (['learn', 'genesis'] as $directory) {
            if (is_dir($mountPath->path.'/'.$directory)) {
                $found[] = $mountPath->path.'/'.$directory;
            }
        }
    }

    expect($found)->toBe([]);
});

it('does not link scaffold pages from the application headers', function (string $header): void {
    $source = file_get_contents(base_path($header));

    expect($source)->not->toContain("route('learn')")
        ->and($source)->not->toContain("'/learn'")
        ->and($source)->not->toContain('/genesis');
})->with([
    'UI' => ['Modules/UI/resources/views/components/ui/app/header.blade.php'],
    'User' => ['Modules/User/resources/views/components/ui/app/header.blade.php'],
]);
