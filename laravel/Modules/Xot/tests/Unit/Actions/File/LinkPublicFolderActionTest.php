<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Actions\File;

use Illuminate\Support\Facades\File;
use Modules\Xot\Actions\File\LinkPublicFolderAction;
use Modules\Xot\Tests\TestCase;

use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\readlink;
use function Safe\rename;
use function Safe\symlink;

/*
 * Link del docroot verso le cartelle public/ di moduli e temi (xot:module-link, xot:theme-link).
 * Regola: public_html/assets/<modulo> -> ../../laravel/Modules/<Modulo>/public, link RELATIVO,
 * elencato nel .gitignore accanto ai link.
 */
uses(TestCase::class);

beforeEach(function (): void {
    $this->root = sys_get_temp_dir().'/xot-link-'.uniqid();
    File::ensureDirectoryExists($this->root.'/laravel/Modules/Geo/public');
    File::ensureDirectoryExists($this->root.'/public_html/assets');
    $this->link = $this->root.'/public_html/assets/geo';
    $this->source = $this->root.'/laravel/Modules/Geo/public';
});

afterEach(function (): void {
    File::deleteDirectory($this->root); // solo la cartella temporanea del test
});

test('creates a relative link that survives moving the whole project', function (): void {
    [$result] = app(LinkPublicFolderAction::class)->execute($this->link, $this->source);

    expect($result)->toBe(LinkPublicFolderAction::LINKED)
        ->and(readlink($this->link))->toBe('../../laravel/Modules/Geo/public');

    $moved = $this->root.'-moved';
    rename($this->root, $moved);
    expect(is_dir($moved.'/public_html/assets/geo'))->toBeTrue();
    rename($moved, $this->root);
});

test('repairs an absolute link to the same folder without --force', function (): void {
    symlink($this->source, $this->link);

    [$result] = app(LinkPublicFolderAction::class)->execute($this->link, $this->source);

    expect($result)->toBe(LinkPublicFolderAction::LINKED)
        ->and(readlink($this->link))->toBe('../../laravel/Modules/Geo/public');
    expect(app(LinkPublicFolderAction::class)->execute($this->link, $this->source)[0])->toBe(LinkPublicFolderAction::OK);
});

test('a real folder is renamed .bak only with --force, never deleted', function (): void {
    File::ensureDirectoryExists($this->link);
    File::put($this->link.'/old.css', 'x');

    expect(app(LinkPublicFolderAction::class)->execute($this->link, $this->source)[0])->toBe(LinkPublicFolderAction::SKIPPED);

    app(LinkPublicFolderAction::class)->execute($this->link, $this->source, force: true);

    expect(is_link($this->link))->toBeTrue();
    $backups = glob($this->root.'/public_html/assets/geo.*.bak/old.css');
    expect($backups)->toHaveCount(1);
});

test('the .gitignore lists each name both as folder and as link, once', function (): void {
    $dir = $this->root.'/public_html/assets';
    $action = app(LinkPublicFolderAction::class);

    expect($action->ensureIgnored($dir, ['geo', 'xot'], 'intestazione'))->toBe(['geo/', '/geo', 'xot/', '/xot']);
    expect($action->ensureIgnored($dir, ['geo', 'predict'], 'intestazione'))->toBe(['predict/', '/predict']);

    $content = file_get_contents($dir.'/.gitignore');
    expect($content)->toStartWith('# intestazione')
        ->and(substr_count($content, "\n/geo\n"))->toBe(1);
});
